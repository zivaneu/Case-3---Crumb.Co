<div class="space-y-6"
     x-data="{
         forceModalOpen: false,
         forceTargetId: null,
         forceTargetName: '',
         confirmForceDelete(id, name) {
             this.forceTargetId = id;
             this.forceTargetName = name;
             this.forceModalOpen = true;
         },
         executeForceDelete() {
             if (this.forceTargetId) {
                 $wire.forceDeleteProduct(this.forceTargetId);
             }
             this.forceModalOpen = false;
             this.forceTargetId = null;
             this.forceTargetName = '';
         }
     }">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-plum-ink font-serif">Tong Sampah Produk</h1>
            <p class="text-sm text-ash-text">Daftar produk yang dihapus sementara (Soft Delete). Anda dapat memulihkan atau menghapus permanen.</p>
        </div>

        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-plum-accent hover:bg-plum-accent-hover text-white font-semibold text-sm shadow-sm transition self-start sm:self-auto">
            &larr; Kembali ke Produk
        </a>
    </div>

    <div class="rounded-3xl bg-card-white p-4 border border-ash-border shadow-xs">
        <input type="text"
               wire:model.live.debounce.300ms="search"
               placeholder="Cari produk di tong sampah..."
               class="w-full sm:max-w-sm px-3.5 py-2.5 rounded-xl border border-ash-border bg-cream-light text-sm text-plum-ink placeholder:text-ash-text/60 focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 transition">
    </div>

    <div class="rounded-3xl bg-card-white border border-ash-border shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ash-border text-sm">
                <thead class="bg-ash/70">
                    <tr class="text-left text-xs font-bold uppercase tracking-wider text-ash-text">
                        <th class="px-5 py-3.5">Produk</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Harga</th>
                        <th class="px-5 py-3.5">Stok</th>
                        <th class="px-5 py-3.5">Dihapus Pada</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ash">
                    @forelse ($trashedProducts as $product)
                        <tr wire:key="trashed-{{ $product->id }}" class="hover:bg-cream-light/70 transition">
                            <td class="px-5 py-4 font-semibold text-plum-ink">{{ $product->name }}</td>
                            <td class="px-5 py-4 text-ash-text">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-5 py-4 text-plum-ink">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-plum-ink">{{ $product->stock }} pcs</td>
                            <td class="px-5 py-4 text-xs text-ash-text">{{ $product->deleted_at?->format('d M Y, H:i') }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button wire:click="restoreProduct({{ $product->id }})"
                                            type="button"
                                            class="px-3 py-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-xs font-semibold transition cursor-pointer">
                                        Pulihkan
                                    </button>
                                    <button @click="confirmForceDelete({{ $product->id }}, @js($product->name))"
                                            type="button"
                                            class="px-3 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-600 text-rose-700 hover:text-white text-xs font-semibold transition cursor-pointer">
                                        Hapus Permanen
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-ash-text">
                                Tong sampah kosong. Tidak ada produk yang dihapus sementara.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($trashedProducts->hasPages())
            <div class="px-5 py-4 border-t border-ash-border bg-cream-light/60">
                {{ $trashedProducts->links() }}
            </div>
        @endif
    </div>

    <div x-show="forceModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-modal="true"
         role="dialog">
        <div class="flex min-h-full items-center justify-center p-4">
            <div @click="forceModalOpen = false" class="fixed inset-0 bg-plum-deep/50 backdrop-blur-sm transition-opacity"></div>

            <div class="relative w-full max-w-md rounded-3xl bg-card-white p-6 shadow-2xl border border-ash-border z-10">
                <h3 class="text-base font-bold text-rose-700">Hapus Produk Permanen?</h3>
                <p class="mt-2 text-sm text-ash-text">
                    Produk <strong class="text-plum-ink" x-text="forceTargetName"></strong> akan dihapus permanen dari database dan tidak dapat dikembalikan.
                </p>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button @click="forceModalOpen = false"
                            type="button"
                            class="px-4 py-2 rounded-xl border border-ash-border text-plum-ink hover:bg-ash text-sm font-semibold transition cursor-pointer">
                        Batal
                    </button>
                    <button @click="executeForceDelete()"
                            type="button"
                            class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                        Hapus Permanen
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
