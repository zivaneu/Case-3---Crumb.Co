<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Tong Sampah Produk')]
class ProductTrash extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function restoreProduct(int $id): void
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $name = $product->name;
        $product->restore();

        $this->dispatch('toast', message: "Produk \"{$name}\" berhasil dipulihkan.", type: 'success');
    }

    public function forceDeleteProduct(int $id): void
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $name = $product->name;
        $product->forceDelete();

        $this->dispatch('toast', message: "Produk \"{$name}\" dihapus permanen.", type: 'info');
    }

    public function render()
    {
        $trashedProducts = Product::onlyTrashed()
            ->with('category')
            ->when($this->search !== '', function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
            })
            ->latest('deleted_at')
            ->paginate(8);

        return view('livewire.products.product-trash', [
            'trashedProducts' => $trashedProducts,
        ])->layoutData(['header' => 'Tong Sampah']);
    }
}
