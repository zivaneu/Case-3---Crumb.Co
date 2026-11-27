<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1 Akun Admin
        User::query()->updateOrCreate(
            ['email' => 'admin@crumb.co'],
            [
                'name' => 'Admin Crumb & Co.',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // Kategori Produk
        $categoriesData = [
            ['name' => 'Viennoiserie', 'slug' => 'viennoiserie', 'description' => 'Aneka pastry dan roti berlapis khas Prancis'],
            ['name' => 'Roti Tradisional', 'slug' => 'roti-tradisional', 'description' => 'Roti klasik lokal dan roti harian keluarga'],
            ['name' => 'Artisan & Sourdough', 'slug' => 'artisan-sourdough', 'description' => 'Roti ragi alami fermentasi lambat dengan tekstur berongga'],
            ['name' => 'Donat & Pastry Manis', 'slug' => 'donat-pastry-manis', 'description' => 'Camilan manis, donat kentang, dan bomboloni'],
            ['name' => 'Flatbread', 'slug' => 'flatbread', 'description' => 'Roti pipih serbaguna untuk wrap dan hidangan internasional'],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['slug']] = Category::query()->updateOrCreate(
                ['slug' => $c['slug']],
                ['name' => $c['name'], 'description' => $c['description']]
            );
        }

        // 10 Produk sesuai ketentuan wajib
        $today = Carbon::today();

        $products = [
            [
                'name' => 'Bomboloni',
                'category_id' => $categories['donat-pastry-manis']->id,
                'price' => 15000,
                'stock' => 8, // Stok menipis <= 10
                'description' => 'Donat khas Italia tanpa lubang dengan isian krim vanila custard lembut bertabur gula halus.',
                'status' => 'active',
                'production_date' => $today->copy()->subDay(),
                'expiration_date' => $today->copy()->addDays(2),
            ],
            [
                'name' => 'Croissant',
                'category_id' => $categories['viennoiserie']->id,
                'price' => 22000,
                'stock' => 25,
                'description' => 'Pastry klasik Prancis berlapis mentega Prancis (beurre d\'Isigny) dengan tekstur renyah di luar dan lembut di dalam.',
                'status' => 'active',
                'production_date' => $today->copy(),
                'expiration_date' => $today->copy()->addDays(2),
            ],
            [
                'name' => 'Donat',
                'category_id' => $categories['donat-pastry-manis']->id,
                'price' => 12000,
                'stock' => 5, // Stok menipis <= 10
                'description' => 'Donat kentang lembut dengan glazing cokelat Belgia pekat dan taburan meses premium.',
                'status' => 'active',
                'production_date' => $today->copy(),
                'expiration_date' => $today->copy()->addDays(3),
            ],
            [
                'name' => 'Roti Tawar',
                'category_id' => $categories['roti-tradisional']->id,
                'price' => 18000,
                'stock' => 40,
                'description' => 'Roti tawar susu lembut tanpa bahan pengawet buatan, cocok untuk sarapan keluarga setiap hari.',
                'status' => 'active',
                'production_date' => $today->copy(),
                'expiration_date' => $today->copy()->addDays(4),
            ],
            [
                'name' => 'Brioche',
                'category_id' => $categories['viennoiserie']->id,
                'price' => 28000,
                'stock' => 4, // Stok menipis <= 10 & inactive
                'description' => 'Roti brioche kaya telur dan butter dengan remah emas yang sangat lembut dan aroma wangi khas.',
                'status' => 'inactive',
                'production_date' => $today->copy()->subDays(2),
                'expiration_date' => $today->copy()->addDay(),
            ],
            [
                'name' => 'Sourdough',
                'category_id' => $categories['artisan-sourdough']->id,
                'price' => 45000,
                'stock' => 15,
                'description' => 'Roti sourdough fermentasi lambat alami 36 jam dengan kerak tebal renyah dan rongga elastis beraroma asam segar.',
                'status' => 'active',
                'production_date' => $today->copy()->subDay(),
                'expiration_date' => $today->copy()->addDays(5),
            ],
            [
                'name' => 'Ciabatta',
                'category_id' => $categories['artisan-sourdough']->id,
                'price' => 25000,
                'stock' => 18,
                'description' => 'Roti klasik Italia berbahan minyak zaitun extra virgin dengan tekstur berongga besar dan renyah.',
                'status' => 'active',
                'production_date' => $today->copy(),
                'expiration_date' => $today->copy()->addDays(4),
            ],
            [
                'name' => 'Tortilla',
                'category_id' => $categories['flatbread']->id,
                'price' => 20000,
                'stock' => 9, // Stok menipis <= 10
                'description' => 'Roti pipih gandum fleksibel dan gurih, serbaguna untuk wraps, quesadilla, atau burrito.',
                'status' => 'active',
                'production_date' => $today->copy()->subDay(),
                'expiration_date' => $today->copy()->addDays(8),
            ],
            [
                'name' => 'Roti Gambang',
                'category_id' => $categories['roti-tradisional']->id,
                'price' => 14000,
                'stock' => 7, // Stok menipis <= 10 & inactive
                'description' => 'Roti rempah legendaris Betawi dengan aroma kayu manis, gula merah aren, dan taburan biji wijen.',
                'status' => 'inactive',
                'production_date' => $today->copy()->subDays(3),
                'expiration_date' => $today->copy()->addDays(3),
            ],
            [
                'name' => 'Roti Manis',
                'category_id' => $categories['donat-pastry-manis']->id,
                'price' => 10000,
                'stock' => 50,
                'description' => 'Roti manis lembut isi keju parut gurih dan susu kental manis favorit semua usia.',
                'status' => 'active',
                'production_date' => $today->copy(),
                'expiration_date' => $today->copy()->addDays(3),
            ],
        ];

        foreach ($products as $prod) {
            Product::query()->updateOrCreate(
                ['name' => $prod['name']],
                $prod
            );
        }
    }
}
