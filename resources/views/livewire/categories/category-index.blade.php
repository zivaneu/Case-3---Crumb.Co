<div class="space-y-6"
     x-data="{
         deleteModalOpen: false,
         deleteTargetId: null,
         deleteTargetName: '',
         confirmDelete(id, name) {
             this.deleteTargetId = id;
             this.deleteTargetName = name;
             this.deleteModalOpen = true;
         },
         executeDelete() {
             if (this.deleteTargetId) {
                 $wire.deleteCategory(this.deleteTargetId);
             }
             this.deleteModalOpen = false;
             this.deleteTargetId = null;
             this.deleteTargetName = '';
         }
     }">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-plum-ink font-serif">Kategori Produk</h1>
            <p class="text-sm text-ash-text">Kelola pengelompokan jenis roti, pastry, donat, dan kue artisan.</p>
        </div>

        <button wire:click="openCreateModal"
                type="button"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-plum-accent hover:bg-plum-accent-hover text-white font-semibold text-sm shadow-sm shadow-plum-accent/20 transition cursor-pointer self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Kategori</span>
        </button>
    </div>

    <!-- Search Bar -->
    <div class="rounded-3xl bg-card-white p-4 border border-ash-border shadow-xs">
        <div class="relative max-w-md">
            <span class="absolute inset-y-0 left-3.5 flex items-center text-ash-text pointer-events-none">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Cari nama kategori..."
                   class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-ash-border bg-cream-light text-sm text-plum-ink placeholder:text-ash-text/60 focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 transition">
        </div>
    </div>

    <!-- Categories Table -->
    <div class="rounded-3xl bg-card-white border border-ash-border shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ash-border text-sm">
                <thead class="bg-ash/70">
                    <tr class="text-left text-xs font-bold uppercase tracking-wider text-ash-text">
                        <th class="px-5 py-3.5">Nama Kategori</th>
                        <th class="px-5 py-3.5">Slug</th>
                        <th class="px-5 py-3.5">Deskripsi</th>
                        <th class="px-5 py-3.5">Jumlah Produk</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ash">
                    @forelse ($categories as $category)
                        <tr wire:key="cat-{{ $category->id }}" class="hover:bg-cream-light/70 transition">
                            <td class="px-5 py-4 font-semibold text-plum-ink">{{ $category->name }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-ash-text">{{ $category->slug }}</td>
                            <td class="px-5 py-4 text-xs text-ash-text max-w-md">{{ $category->description ?? '-' }}</td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-pastel-purple-light text-plum-deep">
                                    {{ $category->products_count }} produk
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button wire:click="openEditModal({{ $category->id }})"
                                            type="button"
                                            class="px-3 py-1.5 rounded-xl bg-ash hover:bg-pastel-purple-light text-plum-ink text-xs font-semibold transition cursor-pointer">
                                        Edit
                                    </button>
                                    <button @click="confirmDelete({{ $category->id }}, @js($category->name))"
                                            type="button"
                                            class="px-3 py-1.5 rounded-xl bg-pastel-purple-light hover:bg-plum-accent text-plum-accent hover:text-white text-xs font-semibold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-ash-text">
                                Belum ada kategori yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="px-5 py-4 border-t border-ash-border bg-cream-light/60">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah / Edit Kategori -->
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-modal="true" role="dialog">
            <div class="flex min-h-full items-center justify-center p-4">
                <div wire:click="closeFormModal" class="fixed inset-0 bg-plum-deep/50 backdrop-blur-sm transition-opacity"></div>

                <div class="relative w-full max-w-lg rounded-3xl bg-card-white p-6 shadow-2xl border border-ash-border z-10">
                    <div class="flex items-center justify-between pb-4 border-b border-ash">
                        <h3 class="text-lg font-bold text-plum-ink font-serif">
                            {{ $editingId ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                        </h3>
                        <button wire:click="closeFormModal" type="button" class="p-1.5 rounded-xl text-ash-text hover:bg-ash transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="saveCategory" class="mt-5 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ash-text mb-1">
                                Nama Kategori <span class="text-plum-accent">*</span>
                            </label>
                            <input type="text"
                                   wire:model="name"
                                   placeholder="Contoh: Cake & Tart"
                                   class="w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-sm text-plum-ink bg-cream-light focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40">
                            @error('name') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ash-text mb-1">
                                Deskripsi
                            </label>
                            <textarea wire:model="description"
                                      rows="3"
                                      placeholder="Deskripsi singkat kategori produk..."
                                      class="w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-sm text-plum-ink bg-cream-light focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40"></textarea>
                            @error('description') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-ash">
                            <button wire:click="closeFormModal"
                                    type="button"
                                    class="px-4 py-2.5 rounded-xl border border-ash-border text-plum-ink hover:bg-ash text-sm font-semibold transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl bg-plum-accent hover:bg-plum-accent-hover text-white text-sm font-semibold shadow-md transition cursor-pointer">
                                {{ $editingId ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Konfirmasi Hapus Kategori (Alpine.js) -->
    <div x-show="deleteModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-modal="true"
         role="dialog">
        <div class="flex min-h-full items-center justify-center p-4">
            <div @click="deleteModalOpen = false" class="fixed inset-0 bg-plum-deep/50 backdrop-blur-sm transition-opacity"></div>

            <div class="relative w-full max-w-md rounded-3xl bg-card-white p-6 shadow-2xl border border-ash-border z-10">
                <h3 class="text-base font-bold text-plum-ink">Hapus Kategori?</h3>
                <p class="mt-2 text-sm text-ash-text">
                    Apakah Anda yakin ingin menghapus kategori <strong class="text-plum-ink" x-text="deleteTargetName"></strong>? Kategori yang masih memiliki produk tidak dapat dihapus.
                </p>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button @click="deleteModalOpen = false"
                            type="button"
                            class="px-4 py-2 rounded-xl border border-ash-border text-plum-ink hover:bg-ash text-sm font-semibold transition cursor-pointer">
                        Batal
                    </button>
                    <button @click="executeDelete()"
                            type="button"
                            class="px-4 py-2 rounded-xl bg-plum-accent hover:bg-plum-accent-hover text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
