<!DOCTYPE html>
<html lang="id" class="h-full bg-cream">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Manajemen Toko Roti' }} - Crumb &amp; Co.</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full font-sans antialiased text-plum-ink selection:bg-pastel-purple-soft selection:text-plum-deep"
      x-data="{
          sidebarOpen: false,
          toasts: [],
          addToast(message, type = 'success') {
              const id = Date.now();
              this.toasts.push({ id, message, type });
              setTimeout(() => { this.removeToast(id); }, 4000);
          },
          removeToast(id) {
              this.toasts = this.toasts.filter(t => t.id !== id);
          }
      }"
      x-init="
          @if (session('toast_success')) addToast('{{ session('toast_success') }}', 'success'); @endif
          @if (session('toast_info')) addToast('{{ session('toast_info') }}', 'info'); @endif
          @if (session('toast_error')) addToast('{{ session('toast_error') }}', 'error'); @endif
          window.addEventListener('toast', event => {
              addToast(event.detail.message || event.detail[0]?.message, event.detail.type || event.detail[0]?.type || 'success');
          });
      ">

    <!-- Toast Notification Container (Alpine.js) -->
    <div class="fixed top-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true"
                 x-transition:enter="transform ease-out duration-300 transition"
                 x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                 x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="pointer-events-auto flex items-center justify-between p-4 rounded-2xl shadow-lg border text-sm font-medium backdrop-blur-md"
                 :class="{
                     'bg-plum-ink text-cream border-pastel-purple/40 shadow-plum-ink/15': toast.type === 'success',
                     'bg-rose-600 text-white border-rose-500 shadow-rose-600/20': toast.type === 'error',
                     'bg-card-white text-plum-ink border-ash-border shadow-plum-ink/10': toast.type === 'info'
                 }">
                <div class="flex items-center gap-3">
                    <template x-if="toast.type === 'success'">
                        <span class="p-1.5 rounded-full bg-pastel-purple/25 text-pastel-purple">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                    </template>
                    <template x-if="toast.type === 'error'">
                        <span class="p-1.5 rounded-full bg-white/20 text-white">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </span>
                    </template>
                    <template x-if="toast.type === 'info'">
                        <span class="p-1.5 rounded-full bg-pastel-purple-light text-plum-accent">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </template>
                    <span x-text="toast.message" class="text-xs sm:text-sm"></span>
                </div>
                <button @click="removeToast(toast.id)" class="ml-3 text-current opacity-70 hover:opacity-100 focus:outline-none cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </template>
    </div>

    <!-- Mobile Off-Canvas Sidebar Overlay -->
    <div x-show="sidebarOpen"
         x-cloak
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-plum-deep/50 backdrop-blur-sm lg:hidden transition-opacity"></div>

    <!-- Mobile Off-Canvas Sidebar Drawer -->
    <aside x-show="sidebarOpen"
           x-cloak
           x-transition:enter="transition ease-in-out duration-300 transform"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in-out duration-300 transform"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full"
           class="fixed inset-y-0 left-0 z-50 w-72 bg-plum-ink flex flex-col lg:hidden shadow-2xl">
        <div class="p-5 flex items-center justify-between border-b border-white/10">
            <x-logo size="w-8 h-8" textColor="text-cream" subColor="text-pastel-purple" />
            <button @click="sidebarOpen = false" class="text-cream/70 hover:text-white p-1.5 rounded-lg cursor-pointer">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto">
            @include('layouts.navigation-links')
        </nav>
        <div class="p-4 border-t border-white/10 bg-plum-deep/40">
            @include('layouts.sidebar-profile')
        </div>
    </aside>

    <!-- Desktop Sidebar (Fixed) -->
    <aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 lg:w-64 lg:flex lg:flex-col bg-plum-ink border-r border-white/10 shadow-xl">
        <div class="p-5 flex items-center border-b border-white/10">
            <x-logo size="w-9 h-9" textColor="text-cream" subColor="text-pastel-purple" />
        </div>
        <div class="px-5 pt-5 pb-2">
            <span class="text-[10px] font-bold tracking-[0.16em] uppercase text-pastel-purple/75">Navigasi Utama</span>
        </div>
        <nav class="flex-1 px-3 space-y-1.5 overflow-y-auto">
            @include('layouts.navigation-links')
        </nav>
        <div class="mx-3 mb-3 p-3.5 rounded-2xl bg-white/5 border border-white/10 text-xs text-cream/80">
            <p class="font-semibold text-pastel-purple flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-pastel-purple animate-pulse"></span>
                Atelier Harian
            </p>
            <p class="mt-1 text-[11px] text-cream/65 leading-relaxed">
                Pantau kesegaran roti, batas stok &le; 10, dan tanggal kedaluwarsa.
            </p>
        </div>
        <div class="p-4 border-t border-white/10 bg-plum-deep/50">
            @include('layouts.sidebar-profile')
        </div>
    </aside>

    <!-- Main Content Shell -->
    <div class="lg:pl-64 flex flex-col min-h-screen bg-cream">
        <!-- Topbar -->
        <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-x-4 border-b border-ash-border bg-cream-light px-4 sm:gap-x-6 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" type="button" class="lg:hidden -m-2.5 p-2.5 text-plum-ink hover:text-plum-accent cursor-pointer">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <div class="flex items-center gap-2 text-sm font-medium text-ash-text">
                    <span class="font-serif font-semibold text-plum-ink">Crumb &amp; Co.</span>
                    <span class="text-pastel-purple font-bold">/</span>
                    <span class="text-plum-accent font-semibold">{{ $header ?? 'Dashboard' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-ash border border-ash-border text-xs text-plum-ink font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Toko Buka &bull; {{ now()->translatedFormat('d M Y') }}</span>
                </div>

                <!-- Dropdown Profile (Alpine.js) -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = !open" type="button" class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-ash transition focus:outline-none cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-pastel-purple text-plum-deep flex items-center justify-center font-bold text-xs shadow-sm ring-2 ring-pastel-purple-light">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                        </div>
                        <span class="hidden md:block text-xs font-semibold text-plum-ink max-w-[130px] truncate">
                            {{ Auth::user()->name ?? 'Pengelola' }}
                        </span>
                        <svg class="w-4 h-4 text-ash-text" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open"
                         x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 z-30 mt-2 w-56 origin-top-right rounded-2xl bg-card-white p-2 shadow-xl border border-ash-border focus:outline-none">
                        <div class="px-3 py-2 border-b border-ash">
                            <p class="text-xs font-semibold text-plum-ink">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-ash-text truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="py-1 space-y-0.5">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-medium text-plum-ink hover:bg-pastel-purple-light/60 transition">
                                <span>Dashboard Utama</span>
                            </a>
                            <a href="{{ route('products.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-medium text-plum-ink hover:bg-pastel-purple-light/60 transition">
                                <span>Inventaris Roti &amp; Kue</span>
                            </a>
                        </div>
                        <div class="pt-1 border-t border-ash">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition text-left cursor-pointer">
                                    <span>Keluar (Logout)</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="mt-auto border-t border-ash-border bg-cream-light/70 py-4 px-6 text-center text-xs text-ash-text">
            Crumb &amp; Co. Bakery Management &bull; Ungu Pastel, Krem &amp; Abu Edition
        </footer>
    </div>

    @livewireScripts
    @fluxScripts
</body>
</html>
