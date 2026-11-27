@php
    $currentRoute = request()->route() ? request()->route()->getName() : '';
    $trashedCount = \Illuminate\Support\Facades\Cache::remember('trashed_products_count', 600, function () {
        return \App\Models\Product::onlyTrashed()->count();
    });
@endphp

<a href="{{ route('dashboard') }}"
   wire:navigate
   class="group flex items-center gap-3 px-3.5 py-2.5 text-xs sm:text-sm rounded-xl transition-colors duration-150 {{ $currentRoute === 'dashboard' ? 'bg-pastel-purple text-plum-deep font-semibold shadow-sm' : 'text-cream/80 hover:bg-white/10 hover:text-white font-medium' }}">
    <svg class="w-5 h-5 shrink-0 {{ $currentRoute === 'dashboard' ? 'text-plum-deep' : 'text-pastel-purple group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
    </svg>
    <span>Dashboard</span>
</a>

<a href="{{ route('products.index') }}"
   wire:navigate
   class="group flex items-center gap-3 px-3.5 py-2.5 text-xs sm:text-sm rounded-xl transition-colors duration-150 {{ str_starts_with($currentRoute, 'products.index') ? 'bg-pastel-purple text-plum-deep font-semibold shadow-sm' : 'text-cream/80 hover:bg-white/10 hover:text-white font-medium' }}">
    <svg class="w-5 h-5 shrink-0 {{ str_starts_with($currentRoute, 'products.index') ? 'text-plum-deep' : 'text-pastel-purple group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
    </svg>
    <span>Data Roti &amp; Kue</span>
</a>

<a href="{{ route('categories.index') }}"
   wire:navigate
   class="group flex items-center gap-3 px-3.5 py-2.5 text-xs sm:text-sm rounded-xl transition-colors duration-150 {{ $currentRoute === 'categories.index' ? 'bg-pastel-purple text-plum-deep font-semibold shadow-sm' : 'text-cream/80 hover:bg-white/10 hover:text-white font-medium' }}">
    <svg class="w-5 h-5 shrink-0 {{ $currentRoute === 'categories.index' ? 'text-plum-deep' : 'text-pastel-purple group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
    </svg>
    <span>Kategori Produk</span>
</a>

<a href="{{ route('products.trash') }}"
   wire:navigate
   class="group flex items-center justify-between px-3.5 py-2.5 text-xs sm:text-sm rounded-xl transition-colors duration-150 {{ $currentRoute === 'products.trash' ? 'bg-pastel-purple text-plum-deep font-semibold shadow-sm' : 'text-cream/80 hover:bg-white/10 hover:text-white font-medium' }}">
    <div class="flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0 {{ $currentRoute === 'products.trash' ? 'text-plum-deep' : 'text-pastel-purple group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
        </svg>
        <span>Tong Sampah</span>
    </div>
    @if ($trashedCount > 0)
        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ $currentRoute === 'products.trash' ? 'bg-plum-deep text-cream' : 'bg-pastel-purple/25 text-pastel-purple-light' }}">
            {{ $trashedCount }}
        </span>
    @endif
</a>
