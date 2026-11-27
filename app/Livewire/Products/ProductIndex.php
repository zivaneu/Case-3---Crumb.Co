<?php

namespace App\Livewire\Products;

use App\Jobs\CheckLowStockJob;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Data Roti & Kue')]
class ProductIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $categoryFilter = '';

    #[Url(except: '')]
    public string $statusFilter = '';

    #[Url(except: '')]
    public string $stockFilter = '';

    // Form Modal State
    public bool $showFormModal = false;
    public ?int $editingId = null;

    // Form Fields
    public string $name = '';
    public string $category_id = '';
    public string $price = '';
    public string $stock = '0';
    public string $status = 'active';
    public ?string $production_date = null;
    public ?string $expiration_date = null;
    public string $description = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStockFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'categoryFilter', 'statusFilter', 'stockFilter']);
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->production_date = now()->toDateString();
        $this->expiration_date = now()->addDays(3)->toDateString();
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $product = Product::findOrFail($id);

        $this->editingId = $product->id;
        $this->name = $product->name;
        $this->category_id = (string) ($product->category_id ?? '');
        $this->price = (string) (int) $product->price;
        $this->stock = (string) $product->stock;
        $this->status = $product->status;
        $this->production_date = $product->production_date?->toDateString();
        $this->expiration_date = $product->expiration_date?->toDateString();
        $this->description = $product->description ?? '';

        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function saveProduct(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'production_date' => ['nullable', 'date'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:production_date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama produk roti/kue wajib diisi.',
            'name.max' => 'Nama produk maksimal 255 karakter.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa bilangan bulat.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',
            'status.required' => 'Status produk wajib dipilih.',
            'status.in' => 'Status hanya boleh Aktif atau Nonaktif.',
            'production_date.date' => 'Format tanggal produksi tidak valid.',
            'expiration_date.date' => 'Format tanggal kedaluwarsa tidak valid.',
            'expiration_date.after_or_equal' => 'Tanggal kedaluwarsa tidak boleh lebih awal dari tanggal produksi.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);

        if ($this->editingId) {
            $product = Product::findOrFail($this->editingId);
            $product->update($validated);
            $message = "Produk \"{$product->name}\" berhasil diperbarui.";
        } else {
            $product = Product::create($validated);
            $message = "Produk \"{$product->name}\" berhasil ditambahkan.";
        }

        if ($product->isLowStock()) {
            CheckLowStockJob::dispatch();
        }

        $this->closeFormModal();
        $this->dispatch('toast', message: $message, type: 'success');
    }

    public function deleteProduct(int $id): void
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        $this->dispatch('toast', message: "Produk \"{$name}\" dipindahkan ke Tong Sampah.", type: 'info');
    }

    public function adjustStock(int $id, int $delta): void
    {
        $product = Product::findOrFail($id);
        $newStock = max(0, $product->stock + $delta);
        $product->update(['stock' => $newStock]);

        if ($product->isLowStock()) {
            CheckLowStockJob::dispatch();
        }

        $this->dispatch('toast', message: "Stok \"{$product->name}\" diperbarui menjadi {$newStock} pcs.", type: 'success');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->category_id = '';
        $this->price = '';
        $this->stock = '0';
        $this->status = 'active';
        $this->production_date = null;
        $this->expiration_date = null;
        $this->description = '';
        $this->resetValidation();
    }

    public function render()
    {
        $categories = Cache::remember('categories_select_list', 600, function () {
            return Category::orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (Category $cat) => ['id' => $cat->id, 'name' => $cat->name])
                ->all();
        });

        $products = Product::with('category')
            ->when($this->search !== '', function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
            })
            ->when($this->categoryFilter !== '', function ($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->stockFilter === 'low', function ($query) {
                $query->where('stock', '<=', 10);
            })
            ->when($this->stockFilter === 'available', function ($query) {
                $query->where('stock', '>', 10);
            })
            ->latest()
            ->paginate(8);

        return view('livewire.products.product-index', [
            'products' => $products,
            'categories' => $categories,
        ])->layoutData(['header' => 'Data Roti & Kue']);
    }
}
