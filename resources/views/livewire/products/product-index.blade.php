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
                 $wire.deleteProduct(this.deleteTargetId);
             }
             this.deleteModalOpen = false;
             this.deleteTargetId = null;
             this.deleteTargetName = '';
         }
     }">

    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-plum-ink font-serif">Daftar Roti &amp; Kue</h1>
            <p class="text-sm text-ash-text">Kelola harga, stok harian, kategori, serta tanggal produksi &amp; kedaluwarsa.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('products.trash') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl border border-ash-border bg-card-white text-plum-ink hover:bg-ash text-sm font-semibold transition">
                <svg class="w-4 h-4 text-plum-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                <span>Tong Sampah</span>
            </a>

            <button wire:click="openCreateModal"
                    type="button"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-plum-accent hover:bg-plum-accent-hover text-white font-semibold text-sm shadow-sm shadow-plum-accent/20 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Produk</span>
            </button>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="rounded-3xl bg-card-white p-4 sm:p-5 border border-ash-border shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2 relative">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-ash-text pointer-events-none">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text"
                       wire:model.live.debounce.300ms="search"
                       placeholder="Cari nama roti atau kue..."
                       class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-ash-border bg-cream-light text-sm text-plum-ink placeholder:text-ash-text/60 focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 transition">
            </div>

            <div>
                <select wire:model.live="categoryFilter"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-ash-border bg-cream-light text-sm text-plum-ink focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 transition">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select wire:model.live="statusFilter"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-ash-border bg-cream-light text-sm text-plum-ink focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 transition">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <select wire:model.live="stockFilter"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-ash-border bg-cream-light text-sm text-plum-ink focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 transition">
                    <option value="">Semua Stok</option>
                    <option value="low">Stok Menipis (&le; 10)</option>
                    <option value="available">Stok Aman (&gt; 10)</option>
                </select>

                @if ($search !== '' || $categoryFilter !== '' || $statusFilter !== '' || $stockFilter !== '')
                    <button wire:click="resetFilters"
                            type="button"
                            title="Reset Filter"
                            class="p-2.5 rounded-xl bg-ash hover:bg-pastel-purple-light text-plum-ink transition shrink-0 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="rounded-3xl bg-card-white border border-ash-border shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ash-border text-sm">
                <thead class="bg-ash/70">
                    <tr class="text-left text-xs font-bold uppercase tracking-wider text-ash-text">
                        <th class="px-5 py-3.5">Produk</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Harga</th>
                        <th class="px-5 py-3.5">Stok Harian</th>
                        <th class="px-5 py-3.5">Produksi &amp; Kedaluwarsa</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ash">
                    @forelse ($products as $product)
                        <tr wire:key="product-{{ $product->id }}" class="hover:bg-cream-light/70 transition">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-plum-ink">{{ $product->name }}</div>
                                @if ($product->description)
                                    <p class="text-xs text-ash-text line-clamp-1 max-w-xs mt-0.5">{{ $product->description }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl bg-cream-dark/70 text-plum-ink text-xs font-medium">
                                    {{ $product->category?->name ?? 'Tanpa Kategori' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-semibold text-plum-ink whitespace-nowrap">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button wire:click="adjustStock({{ $product->id }}, -1)"
                                            type="button"
                                            title="Kurangi stok 1"
                                            class="w-6 h-6 rounded-lg bg-ash hover:bg-pastel-purple-light text-plum-ink font-bold text-xs flex items-center justify-center transition cursor-pointer">-</button>
                                    @if ($product->isLowStock())
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-pastel-purple-light text-plum-accent">
                                            <span class="w-1.5 h-1.5 rounded-full bg-plum-accent"></span>
                                            {{ $product->stock }} pcs
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                            {{ $product->stock }} pcs
                                        </span>
                                    @endif
                                    <button wire:click="adjustStock({{ $product->id }}, 1)"
                                            type="button"
                                            title="Tambah stok 1"
                                            class="w-6 h-6 rounded-lg bg-ash hover:bg-pastel-purple-light text-plum-ink font-bold text-xs flex items-center justify-center transition cursor-pointer">+</button>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs whitespace-nowrap">
                                <div class="text-ash-text">
                                    Prod: <span class="font-medium text-plum-ink">{{ $product->production_date?->format('d M Y') ?? '-' }}</span>
                                </div>
                                <div class="mt-0.5 text-ash-text">
                                    Exp:
                                    @if ($product->expiration_date)
                                        <span class="{{ $product->isExpired() ? 'text-rose-600 font-bold' : ($product->isExpiringSoon() ? 'text-plum-accent font-semibold' : 'text-plum-ink font-medium') }}">
                                            {{ $product->expiration_date->format('d M Y') }}
                                            @if ($product->isExpired()) (Kedaluwarsa) @endif
                                        </span>
                                    @else
                                        <span class="text-ash-text/60">-</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($product->status === 'active')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-ash-dark text-ash-text">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button wire:click="openEditModal({{ $product->id }})"
                                            type="button"
                                            class="px-3 py-1.5 rounded-xl bg-ash hover:bg-pastel-purple-light text-plum-ink text-xs font-semibold transition cursor-pointer">
                                        Edit
                                    </button>
                                    <button @click="confirmDelete({{ $product->id }}, @js($product->name))"
                                            type="button"
                                            class="px-3 py-1.5 rounded-xl bg-pastel-purple-light hover:bg-plum-accent text-plum-accent hover:text-white text-xs font-semibold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div class="max-w-sm mx-auto">
                                    <p class="text-sm font-semibold text-plum-ink">Tidak ada produk yang cocok.</p>
                                    <p class="text-xs text-ash-text mt-1">Coba ubah kata kunci pencarian atau reset filter yang aktif.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-5 py-4 border-t border-ash-border bg-cream-light/60">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah / Edit Produk -->
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-modal="true" role="dialog">
            <div class="flex min-h-full items-center justify-center p-4">
                <div wire:click="closeFormModal" class="fixed inset-0 bg-plum-deep/50 backdrop-blur-sm transition-opacity"></div>

                <div class="relative w-full max-w-2xl rounded-3xl bg-card-white p-6 shadow-2xl border border-ash-border z-10">
                    <div class="flex items-center justify-between pb-4 border-b border-ash">
                        <div>
                            <h3 class="text-lg font-bold text-plum-ink font-serif">
                                {{ $editingId ? 'Edit Data Roti & Kue' : 'Tambah Produk Baru' }}
                            </h3>
                            <p class="text-xs text-ash-text">Lengkapi informasi produk, harga, stok, dan tanggal produksi.</p>
                        </div>
                        <button wire:click="closeFormModal" type="button" class="p-1.5 rounded-xl text-ash-text hover:bg-ash transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="saveProduct" class="mt-5 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ash-text mb-1">
                                    Nama Produk <span class="text-plum-accent">*</span>
                                </label>
                                <input type="text"
                                       wire:model="name"
                                       placeholder="Contoh: Croissant Almond"
                                       class="w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-sm text-plum-ink bg-cream-light focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40">
                                @error('name') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ash-text mb-1">
                                    Kategori <span class="text-plum-accent">*</span>
                                </label>
                                <select wire:model="category_id"
                                        class="w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-sm text-plum-ink bg-cream-light focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ash-text mb-1">
                                    Status <span class="text-plum-accent">*</span>
                                </label>
                                <select wire:model="status"
                                        class="w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-sm text-plum-ink bg-cream-light focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40">
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Nonaktif</option>
                                </select>
                                @error('status') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ash-text mb-1">
                                    Harga (Rp) <span class="text-plum-accent">*</span>
                                </label>
                                <input type="number"
                                       wire:model="price"
                                       min="0"
                                       step="500"
                                       placeholder="15000"
                                       class="w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-sm text-plum-ink bg-cream-light focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40">
                                @error('price') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ash-text mb-1">
                                    Stok Harian <span class="text-plum-accent">*</span>
                                </label>
                                <input type="number"
                                       wire:model="stock"
                                       min="0"
                                       placeholder="20"
                                       class="w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-sm text-plum-ink bg-cream-light focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40">
                                @error('stock') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ash-text mb-1">
                                    Tanggal Produksi
                                </label>
                                <input type="date"
                                       wire:model="production_date"
                                       class="w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-sm text-plum-ink bg-cream-light focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40">
                                @error('production_date') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ash-text mb-1">
                                    Tanggal Kedaluwarsa
                                </label>
                                <input type="date"
                                       wire:model="expiration_date"
                                       class="w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-sm text-plum-ink bg-cream-light focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40">
                                @error('expiration_date') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ash-text mb-1">
                                    Deskripsi Produk
                                </label>
                                <textarea wire:model="description"
                                          rows="3"
                                          placeholder="Deskripsi singkat bahan, tekstur, dan rasa..."
                                          class="w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-sm text-plum-ink bg-cream-light focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40"></textarea>
                                @error('description') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-ash">
                            <button wire:click="closeFormModal"
                                    type="button"
                                    class="px-4 py-2.5 rounded-xl border border-ash-border text-plum-ink hover:bg-ash text-sm font-semibold transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl bg-plum-accent hover:bg-plum-accent-hover text-white text-sm font-semibold shadow-md transition cursor-pointer">
                                <span wire:loading.remove wire:target="saveProduct">
                                    {{ $editingId ? 'Simpan Perubahan' : 'Simpan Produk' }}
                                </span>
                                <span wire:loading wire:target="saveProduct">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Konfirmasi Soft Delete (Alpine.js) -->
    <div x-show="deleteModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-modal="true"
         role="dialog">
        <div class="flex min-h-full items-center justify-center p-4">
            <div @click="deleteModalOpen = false" class="fixed inset-0 bg-plum-deep/50 backdrop-blur-sm transition-opacity"></div>

            <div class="relative w-full max-w-md rounded-3xl bg-card-white p-6 shadow-2xl border border-ash-border z-10">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-2xl bg-pastel-purple-light text-plum-accent flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-plum-ink">Pindahkan ke Tong Sampah?</h3>
                        <p class="mt-1 text-sm text-ash-text">
                            Produk <strong class="text-plum-ink" x-text="deleteTargetName"></strong> akan dihapus sementara (Soft Delete) dan masih dapat dipulihkan dari Tong Sampah.
                        </p>
                    </div>
                </div>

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
