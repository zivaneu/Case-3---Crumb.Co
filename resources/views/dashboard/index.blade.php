<x-app-layout>
    <x-slot:title>Dashboard</x-slot:title>
    <x-slot:header>Dashboard</x-slot:header>

    <div class="space-y-6">
        <!-- Creative Editorial Hero Banner (Ungu Pastel, Krem & Abu) -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-pastel-purple-light via-cream-light to-ash p-6 sm:p-8 border border-pastel-purple/50 shadow-sm">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-semibold bg-card-white/90 text-plum-accent border border-pastel-purple/60 shadow-2xs mb-3">
                        <span class="w-2 h-2 rounded-full bg-plum-accent animate-pulse"></span>
                        Atelier Bakery &bull; Ringkasan Operasional Harian
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-plum-ink font-serif">
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h1>
                    <p class="mt-2 text-sm text-ash-text max-w-2xl leading-relaxed">
                        Pantau ketersediaan roti &amp; kue artisan, stok harian, kategori produk, serta kesegaran tanggal produksi dan kedaluwarsa secara real-time.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-plum-accent hover:bg-plum-accent-hover text-white font-semibold text-sm shadow-md shadow-plum-accent/20 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Kelola Produk</span>
                    </a>
                    <a href="{{ route('products.index', ['stockFilter' => 'low']) }}"
                       class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-card-white hover:bg-ash text-plum-ink border border-ash-border font-semibold text-sm transition">
                        <span>Cek Stok Menipis</span>
                    </a>
                </div>
            </div>

            <!-- Decorative pastel shapes -->
            <div class="absolute -right-10 -top-12 w-52 h-52 rounded-full bg-pastel-purple/20 pointer-events-none"></div>
            <div class="absolute right-28 -bottom-14 w-44 h-44 rounded-full bg-cream-dark/50 pointer-events-none"></div>
        </div>

        <!-- Stat Cards (4 Kartu Harmonis: Putih, Krem, Ungu Pastel, Abu) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
            <!-- Jumlah Produk -->
            <div class="rounded-3xl bg-card-white p-5 border border-ash-border shadow-xs hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-ash-text">Jumlah Produk</p>
                        <p class="mt-2 text-3xl font-extrabold text-plum-ink">{{ number_format($stats['total_products']) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-pastel-purple-light text-plum-accent flex items-center justify-center border border-pastel-purple/40">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-ash-text">
                    Total varian roti &amp; kue terdaftar
                </p>
            </div>

            <!-- Total Stok Harian (Krem) -->
            <div class="rounded-3xl bg-cream-dark/70 p-5 border border-cream-dark shadow-xs hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-ash-text">Total Stok Harian</p>
                        <p class="mt-2 text-3xl font-extrabold text-plum-ink">{{ number_format($stats['total_stock']) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-card-white text-plum-ink flex items-center justify-center border border-ash-border shadow-2xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-ash-text">
                    Akumulasi unit siap jual hari ini
                </p>
            </div>

            <!-- Stok Menipis (Ungu Pastel) -->
            <div class="rounded-3xl bg-pastel-purple-light p-5 border border-pastel-purple/60 shadow-xs hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-plum-accent">Stok Menipis (&le; 10)</p>
                        <p class="mt-2 text-3xl font-extrabold text-plum-deep">{{ number_format($stats['low_stock_count']) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-plum-accent text-white flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-plum-accent font-medium">
                    Perlu segera diproduksi ulang
                </p>
            </div>

            <!-- Produk Tersedia (Abu Lembut) -->
            <div class="rounded-3xl bg-ash p-5 border border-ash-border shadow-xs hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-ash-text">Produk Tersedia</p>
                        <p class="mt-2 text-3xl font-extrabold text-plum-ink">{{ number_format($stats['available_products']) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100/80 text-emerald-700 flex items-center justify-center border border-emerald-200">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-ash-text">
                    Aktif &amp; siap jual ({{ $stats['inactive_products'] }} nonaktif)
                </p>
            </div>
        </div>

        <!-- Ringkasan Kategori & Peringatan Stok Menipis -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Ringkasan Stok per Kategori (Cached) + Progress Bar -->
            <div class="lg:col-span-1 rounded-3xl bg-card-white p-5 sm:p-6 border border-ash-border shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-plum-ink font-serif">Ringkasan Kategori</h2>
                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-pastel-purple-light text-plum-accent border border-pastel-purple/40">
                        Cached
                    </span>
                </div>

                @php
                    $maxCategoryStock = max(1, (int) collect($stats['categories_summary'])->max('total_stock'));
                @endphp

                <div class="space-y-3.5">
                    @forelse ($stats['categories_summary'] as $category)
                        @php
                            $percent = min(100, round(($category['total_stock'] / $maxCategoryStock) * 100));
                        @endphp
                        <div class="p-3.5 rounded-2xl bg-cream-light border border-ash-border/80">
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-plum-ink truncate">{{ $category['name'] }}</p>
                                    <p class="text-xs text-ash-text">{{ $category['products_count'] }} varian produk</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-xl bg-pastel-purple-light text-plum-deep text-xs font-bold shrink-0">
                                    {{ $category['total_stock'] }} pcs
                                </span>
                            </div>
                            <div class="mt-2.5 h-1.5 w-full rounded-full bg-ash-dark overflow-hidden">
                                <div class="h-full rounded-full bg-plum-accent transition-all duration-500" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-ash-text">Belum ada data kategori.</p>
                    @endforelse
                </div>

                <p class="mt-4 text-[11px] text-ash-text/80">
                    Diperbarui dari cache: {{ $stats['cached_at'] }}
                </p>
            </div>

            <!-- Daftar Produk Stok Menipis -->
            <div class="lg:col-span-2 rounded-3xl bg-card-white p-5 sm:p-6 border border-ash-border shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-plum-ink font-serif">Peringatan Stok Menipis (&le; 10)</h2>
                        <p class="text-xs text-ash-text">Produk yang membutuhkan restock atau pemanggangan baru</p>
                    </div>
                    <a href="{{ route('products.index', ['stockFilter' => 'low']) }}"
                       class="text-xs font-semibold text-plum-accent hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                @if (empty($stats['low_stock_items']))
                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-6 text-center">
                        <p class="text-sm font-semibold text-emerald-800">Semua stok produk dalam kondisi aman!</p>
                        <p class="text-xs text-emerald-700 mt-1">Tidak ada produk dengan stok 10 atau kurang saat ini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-ash-border text-sm">
                            <thead>
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-ash-text">
                                    <th class="pb-3 pr-4">Produk</th>
                                    <th class="pb-3 pr-4">Harga</th>
                                    <th class="pb-3 pr-4">Sisa Stok</th>
                                    <th class="pb-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-ash">
                                @foreach ($stats['low_stock_items'] as $item)
                                    <tr class="hover:bg-cream-light/80 transition">
                                        <td class="py-3.5 pr-4 font-semibold text-plum-ink">{{ $item['name'] }}</td>
                                        <td class="py-3.5 pr-4 text-ash-text">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                        <td class="py-3.5 pr-4">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-pastel-purple-light text-plum-accent">
                                                <span class="w-1.5 h-1.5 rounded-full bg-plum-accent"></span>
                                                {{ $item['stock'] }} pcs
                                            </span>
                                        </td>
                                        <td class="py-3.5">
                                            @if ($item['status'] === 'active')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-ash-dark text-ash-text">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- 5 Produk Terbaru -->
        <div class="rounded-3xl bg-card-white p-5 sm:p-6 border border-ash-border shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-plum-ink font-serif">Produk Terbaru</h2>
                    <p class="text-xs text-ash-text">Data produksi &amp; tanggal kedaluwarsa terkini</p>
                </div>
                <a href="{{ route('products.index') }}" class="text-xs font-semibold text-plum-accent hover:underline">
                    Buka Daftar Produk &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-ash-border text-sm">
                    <thead>
                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-ash-text">
                            <th class="pb-3 pr-4">Nama Produk</th>
                            <th class="pb-3 pr-4">Kategori</th>
                            <th class="pb-3 pr-4">Harga</th>
                            <th class="pb-3 pr-4">Stok</th>
                            <th class="pb-3 pr-4">Produksi</th>
                            <th class="pb-3">Kedaluwarsa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ash">
                        @forelse ($recentProducts as $product)
                            <tr class="hover:bg-cream-light/80 transition">
                                <td class="py-3.5 pr-4 font-semibold text-plum-ink">{{ $product->name }}</td>
                                <td class="py-3.5 pr-4">
                                    <span class="px-2.5 py-1 rounded-lg bg-ash text-plum-ink text-xs font-medium">
                                        {{ $product->category?->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 pr-4 font-medium text-plum-ink">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="py-3.5 pr-4">
                                    <span class="font-semibold {{ $product->isLowStock() ? 'text-plum-accent' : 'text-plum-ink' }}">
                                        {{ $product->stock }} pcs
                                    </span>
                                </td>
                                <td class="py-3.5 pr-4 text-xs text-ash-text">
                                    {{ $product->production_date?->format('d M Y') ?? '-' }}
                                </td>
                                <td class="py-3.5 text-xs">
                                    @if ($product->expiration_date)
                                        <span class="{{ $product->isExpired() ? 'text-rose-600 font-bold' : ($product->isExpiringSoon() ? 'text-plum-accent font-semibold' : 'text-ash-text') }}">
                                            {{ $product->expiration_date->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-ash-text/60">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-ash-text">Belum ada produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
