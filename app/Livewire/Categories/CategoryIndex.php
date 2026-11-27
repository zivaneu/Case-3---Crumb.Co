<?php

namespace App\Livewire\Categories;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Kategori Produk')]
class CategoryIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public bool $showFormModal = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $description = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $category = Category::findOrFail($id);

        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description ?? '';

        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function saveCategory(): void
    {
        $uniqueRule = $this->editingId
            ? 'unique:categories,name,'.$this->editingId
            : 'unique:categories,name';

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120', $uniqueRule],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 120 karakter.',
            'name.unique' => 'Nama kategori ini sudah terdaftar.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
        ]);

        if ($this->editingId) {
            $category = Category::findOrFail($this->editingId);
            $category->update($validated);
            $message = "Kategori \"{$category->name}\" berhasil diperbarui.";
        } else {
            $category = Category::create($validated);
            $message = "Kategori \"{$category->name}\" berhasil ditambahkan.";
        }

        $this->closeFormModal();
        $this->dispatch('toast', message: $message, type: 'success');
    }

    public function deleteCategory(int $id): void
    {
        $category = Category::withCount('products')->findOrFail($id);
        $name = $category->name;

        if ($category->products_count > 0) {
            $this->dispatch(
                'toast',
                message: "Kategori \"{$name}\" masih digunakan oleh {$category->products_count} produk.",
                type: 'error'
            );

            return;
        }

        $category->delete();
        Product::clearDashboardCache();

        $this->dispatch('toast', message: "Kategori \"{$name}\" berhasil dihapus.", type: 'info');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->description = '';
        $this->resetValidation();
    }

    public function render()
    {
        $categories = Category::withCount('products')
            ->when($this->search !== '', function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
            })
            ->orderBy('name')
            ->paginate(8);

        return view('livewire.categories.category-index', [
            'categories' => $categories,
        ])->layoutData(['header' => 'Kategori Produk']);
    }
}
