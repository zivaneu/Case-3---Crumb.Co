<x-guest-layout>
    <x-slot:title>Masuk - Crumb &amp; Co.</x-slot:title>
    <x-slot:heading>Selamat Datang Kembali</x-slot:heading>
    <x-slot:subheading>Kelola inventaris roti, harga harian, dan kategori produk</x-slot:subheading>

    @if (session('toast_info'))
        <div class="mb-5 p-3.5 rounded-2xl bg-pastel-purple-light border border-pastel-purple/60 text-plum-ink text-xs font-medium flex items-center gap-2.5">
            <svg class="w-4 h-4 text-plum-accent shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('toast_info') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-ash-text">
                Alamat Email
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email', 'admin@crumb.co') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="nama@crumb.co"
                   class="mt-1.5 block w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-plum-ink placeholder:text-ash-text/50 shadow-sm focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 sm:text-sm bg-cream-light transition">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-ash-text">
                Kata Sandi
            </label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="mt-1.5 block w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-plum-ink placeholder:text-ash-text/50 shadow-sm focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 sm:text-sm bg-cream-light transition">
            @error('password')
                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox"
                       name="remember"
                       class="rounded border-ash-border text-plum-accent focus:ring-pastel-purple/40 h-4 w-4">
                <span class="text-xs text-ash-text font-medium">Ingat saya di perangkat ini</span>
            </label>
        </div>

        <button type="submit"
                class="w-full flex justify-center items-center py-3 px-4 rounded-xl shadow-md shadow-plum-accent/20 text-sm font-semibold text-white bg-plum-accent hover:bg-plum-accent-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pastel-purple transition cursor-pointer">
            Masuk ke Dashboard
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-ash">
        <div class="rounded-2xl p-3.5 bg-ash/80 border border-ash-border text-xs text-plum-ink space-y-1">
            <div class="font-semibold text-plum-accent flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
                <span>Akun Administrator (Seeder):</span>
            </div>
            <p class="font-mono text-[11px] text-plum-ink">Email: <strong>admin@crumb.co</strong></p>
            <p class="font-mono text-[11px] text-plum-ink">Password: <strong>password123</strong></p>
        </div>
    </div>

    <div class="mt-4 text-center">
        <p class="text-xs text-ash-text">
            Belum memiliki akun pengelola?
            <a href="{{ route('register') }}" class="font-semibold text-plum-accent hover:underline ml-1">
                Daftar akun baru
            </a>
        </p>
    </div>
</x-guest-layout>
