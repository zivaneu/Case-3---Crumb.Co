@props([
    'size' => 'w-9 h-9',
    'textColor' => 'text-plum-ink',
    'subColor' => 'text-plum-accent',
])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <!-- SVG Logo: Palet & Kuas Artisan Ungu Pastel & Krem -->
    <div class="relative flex items-center justify-center p-2 rounded-2xl bg-pastel-purple-light shadow-sm ring-1 ring-pastel-purple/60">
        <svg class="{{ $size }} transition-transform duration-300 group-hover:scale-105" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14 8C8 12 6 22 10 32C13 40 23 44 32 41C39 38 43 31 41 23C39.5 16 35 12 30 14C27 15.5 25 13 26 10C27 6 22 4 14 8Z"
                  fill="#C7B5E8" fill-opacity="0.35" stroke="#8267B0" stroke-width="2.4" stroke-linejoin="round"/>
            <circle cx="34" cy="32" r="3.2" fill="#FAF7F2" stroke="#8267B0" stroke-width="2"/>
            <path d="M12 36L28 20" stroke="#35294A" stroke-width="2.8" stroke-linecap="round"/>
            <path d="M28 20L34 14C35.5 12.5 37 13 38 14C39 15 39.5 16.5 38 18L32 24"
                  fill="#8267B0" stroke="#8267B0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M12 36L9 40C8.5 40.5 7.5 40.5 7.2 39.8C7 39.2 7.2 38.5 7.8 38L12 36Z" fill="#C7B5E8"/>
            <circle cx="16" cy="18" r="2.4" fill="#8267B0"/>
            <circle cx="23" cy="14" r="2.2" fill="#FAF7F2" stroke="#8267B0" stroke-width="1.2"/>
            <circle cx="18" cy="27" r="2.2" fill="#9B96A3"/>
        </svg>
    </div>
    <div class="flex flex-col text-left">
        <span class="font-serif font-bold text-xl tracking-tight leading-none {{ $textColor }}">Crumb &amp; Co.</span>
        <span class="text-[10px] tracking-[0.18em] uppercase font-semibold {{ $subColor }} mt-1">Bakery Atelier</span>
    </div>
</div>
