<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Autentikasi' }} - Crumb &amp; Co. Bakery Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-full bg-cream font-sans text-plum-ink antialiased selection:bg-pastel-purple-soft selection:text-plum-deep relative overflow-x-hidden flex flex-col justify-center py-12 sm:px-6 lg:px-8">

    <!-- Dekorasi Latar Belakang Ungu Pastel & Abu Lembut -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden -z-10">
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-pastel-purple-light/50"></div>
        <div class="absolute top-1/3 -right-24 w-80 h-80 rounded-full bg-ash-dark/40"></div>
        <div class="absolute -bottom-24 left-1/3 w-96 h-96 rounded-full bg-cream-dark/50"></div>
    </div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center px-4">
        <a href="{{ url('/') }}" class="inline-block group focus:outline-none">
            <x-logo size="w-11 h-11" textColor="text-plum-ink" subColor="text-plum-accent" />
        </a>
        <h2 class="mt-6 text-center text-2xl sm:text-3xl font-bold tracking-tight text-plum-ink font-serif">
            {{ $heading ?? 'Masuk ke Portal Manajemen' }}
        </h2>
        <p class="mt-2 text-center text-sm text-ash-text">
            {{ $subheading ?? 'Sistem Manajemen Toko Roti & Kue Harian' }}
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md px-4 sm:px-0">
        <div class="bg-card-white/95 backdrop-blur-md py-8 px-6 shadow-xl shadow-plum-ink/5 rounded-3xl sm:px-10 border border-ash-border relative">
            {{ $slot }}
        </div>

        <p class="mt-6 text-center text-xs text-ash-text">
            &copy; {{ date('Y') }} Crumb &amp; Co. Bakery Atelier. Hak Cipta Dilindungi.
        </p>
    </div>

    @livewireScripts
    @fluxScripts
</body>
</html>
