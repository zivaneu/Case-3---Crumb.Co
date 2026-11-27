<x-guest-layout>
    <x-slot:title>Daftar Pengelola Baru - Crumb &amp; Co.</x-slot:title>
    <x-slot:heading>Pendaftaran Akun Baru</x-slot:heading>
    <x-slot:subheading>Buat akun pengelola untuk mengakses inventaris Crumb &amp; Co.</x-slot:subheading>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-ash-text">
                Nama Lengkap
            </label>
            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   placeholder="Contoh: Nadia Kusuma"
                   class="mt-1.5 block w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-plum-ink placeholder:text-ash-text/50 shadow-sm focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 sm:text-sm bg-cream-light transition">
            @error('name')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-ash-text">
                Alamat Email
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   placeholder="nadia@crumb.co"
                   class="mt-1.5 block w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-plum-ink placeholder:text-ash-text/50 shadow-sm focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 sm:text-sm bg-cream-light transition">
            @error('email')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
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
                   autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="mt-1.5 block w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-plum-ink placeholder:text-ash-text/50 shadow-sm focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 sm:text-sm bg-cream-light transition">
            @error('password')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-ash-text">
                Konfirmasi Kata Sandi
            </label>
            <input id="password_confirmation"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="Ulangi kata sandi"
                   class="mt-1.5 block w-full rounded-xl border border-ash-border px-3.5 py-2.5 text-plum-ink placeholder:text-ash-text/50 shadow-sm focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40 sm:text-sm bg-cream-light transition">
            @error('password_confirmation')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="w-full flex justify-center items-center py-3 px-4 rounded-xl shadow-md shadow-plum-accent/20 text-sm font-semibold text-white bg-plum-accent hover:bg-plum-accent-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pastel-purple transition cursor-pointer">
                Daftar &amp; Masuk
            </button>
        </div>
    </form>

    <div class="mt-6 text-center pt-4 border-t border-ash">
        <p class="text-xs text-ash-text">
            Sudah memiliki akun pengelola?
            <a href="{{ route('login') }}" class="font-semibold text-plum-accent hover:underline ml-1">
                Masuk di sini
            </a>
        </p>
    </div>
</x-guest-layout>
