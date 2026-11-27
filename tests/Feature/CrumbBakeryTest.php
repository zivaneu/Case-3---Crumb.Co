<?php

namespace Tests\Feature;

use App\Jobs\CheckLowStockJob;
use App\Livewire\Categories\CategoryIndex;
use App\Livewire\Products\ProductIndex;
use App\Livewire\Products\ProductTrash;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class CrumbBakeryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login_from_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/products')->assertRedirect('/login');
        $this->get('/products/trash')->assertRedirect('/login');
    }

    public function test_manual_register_login_and_logout_flow(): void
    {
        // Register
        $registerResponse = $this->post('/register', [
            'name' => 'Siti Baker',
            'email' => 'siti@crumb.co',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $registerResponse->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $user = User::where('email', 'siti@crumb.co')->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        // Logout
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // Login with wrong password
        $this->post('/login', [
            'email' => 'admin@crumb.co',
            'password' => 'salah123',
        ])->assertSessionHasErrors('password');
        $this->assertGuest();

        // Login with seeded admin
        $this->post('/login', [
            'email' => 'admin@crumb.co',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_dashboard_renders_stats_and_caches_with_invalidation(): void
    {
        $admin = User::where('email', 'admin@crumb.co')->firstOrFail();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Crumb & Co.')
            ->assertSee('Jumlah Produk')
            ->assertSee('Stok Menipis');

        $this->assertTrue(Cache::has('dashboard_stats_v2'));

        // Creating a product invalidates dashboard_stats_v2
        $category = Category::firstOrFail();
        Product::create([
            'category_id' => $category->id,
            'name' => 'Focaccia Rosemary',
            'price' => 32000,
            'stock' => 12,
            'status' => 'active',
        ]);

        $this->assertFalse(Cache::has('dashboard_stats_v2'));
    }

    public function test_livewire_product_crud_search_filter_validation_and_soft_delete(): void
    {
        $admin = User::where('email', 'admin@crumb.co')->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($admin);

        // Search & filter
        Livewire::test(ProductIndex::class)
            ->assertSee('Bomboloni')
            ->assertSee('Croissant')
            ->set('search', 'Sourdough')
            ->assertSee('Sourdough')
            ->assertDontSee('Bomboloni');

        // Validation error
        Livewire::test(ProductIndex::class)
            ->call('openCreateModal')
            ->set('name', '')
            ->set('price', '-5')
            ->call('saveProduct')
            ->assertHasErrors(['name', 'category_id', 'price']);

        // Create product
        Livewire::test(ProductIndex::class)
            ->call('openCreateModal')
            ->set('name', 'Kouign Amann')
            ->set('category_id', (string) $category->id)
            ->set('price', '30000')
            ->set('stock', '6')
            ->set('status', 'active')
            ->set('production_date', '2026-11-27')
            ->set('expiration_date', '2026-11-29')
            ->call('saveProduct')
            ->assertHasNoErrors();

        $created = Product::where('name', 'Kouign Amann')->firstOrFail();

        // Update product
        Livewire::test(ProductIndex::class)
            ->call('openEditModal', $created->id)
            ->set('stock', '24')
            ->call('saveProduct')
            ->assertHasNoErrors();

        $this->assertEquals(24, $created->fresh()->stock);

        // Soft delete product
        Livewire::test(ProductIndex::class)
            ->call('deleteProduct', $created->id);

        $this->assertSoftDeleted('products', ['id' => $created->id]);

        // Restore from Trash
        Livewire::test(ProductTrash::class)
            ->assertSee('Kouign Amann')
            ->call('restoreProduct', $created->id);

        $this->assertNotSoftDeleted('products', ['id' => $created->id]);

        // Soft delete again and force delete
        $created->delete();
        Livewire::test(ProductTrash::class)
            ->call('forceDeleteProduct', $created->id);

        $this->assertDatabaseMissing('products', ['id' => $created->id]);
    }

    public function test_rest_api_requires_sanctum_token_and_supports_crud(): void
    {
        $this->getJson('/api/products')->assertUnauthorized();

        $tokenResponse = $this->postJson('/api/tokens', [
            'email' => 'admin@crumb.co',
            'password' => 'password123',
        ])->assertOk()->assertJsonPath('success', true);

        $token = $tokenResponse->json('data.token');
        $category = Category::firstOrFail();

        // Index
        $this->withToken($token)
            ->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('success', true);

        // Store
        $storeResponse = $this->withToken($token)
            ->postJson('/api/products', [
                'name' => 'Pain au Chocolat',
                'category_id' => $category->id,
                'price' => 26000,
                'stock' => 14,
                'status' => 'active',
                'production_date' => '2026-11-27',
                'expiration_date' => '2026-11-29',
            ])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Pain au Chocolat');

        $productId = $storeResponse->json('data.id');

        // Show
        $this->withToken($token)
            ->getJson("/api/products/{$productId}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Pain au Chocolat');

        // Update
        $this->withToken($token)
            ->putJson("/api/products/{$productId}", [
                'stock' => 9,
            ])
            ->assertOk()
            ->assertJsonPath('data.stock', 9)
            ->assertJsonPath('data.is_low_stock', true);

        // Destroy (Soft Delete)
        $this->withToken($token)
            ->deleteJson("/api/products/{$productId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSoftDeleted('products', ['id' => $productId]);
    }

    public function test_low_stock_job_runs_cleanly(): void
    {
        CheckLowStockJob::dispatchSync();
        $this->assertTrue(true);
    }

    public function test_livewire_category_crud_and_quick_stock_adjustment(): void
    {
        $admin = User::where('email', 'admin@crumb.co')->firstOrFail();
        $this->actingAs($admin);

        // Create category
        Livewire::test(CategoryIndex::class)
            ->call('openCreateModal')
            ->set('name', 'Cake & Tart')
            ->set('description', 'Kue ulang tahun dan tart buah')
            ->call('saveCategory')
            ->assertHasNoErrors();

        $category = Category::where('name', 'Cake & Tart')->firstOrFail();

        // Update category
        Livewire::test(CategoryIndex::class)
            ->call('openEditModal', $category->id)
            ->set('name', 'Cake & Dessert')
            ->call('saveCategory')
            ->assertHasNoErrors();

        $this->assertEquals('Cake & Dessert', $category->fresh()->name);

        // Delete unused category
        Livewire::test(CategoryIndex::class)
            ->call('deleteCategory', $category->id);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);

        // Quick stock adjustment
        $product = Product::firstOrFail();
        $initialStock = $product->stock;
        Livewire::test(ProductIndex::class)
            ->call('adjustStock', $product->id, 1);

        $this->assertEquals($initialStock + 1, $product->fresh()->stock);
    }
}
