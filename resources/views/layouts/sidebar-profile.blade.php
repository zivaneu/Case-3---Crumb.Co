<div class="flex items-center justify-between gap-2">
    <div class="flex items-center gap-3 min-w-0">
        <div class="w-9 h-9 rounded-xl bg-pastel-purple text-plum-deep flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
            {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
        </div>
        <div class="truncate">
            <p class="text-xs font-semibold text-cream truncate">{{ Auth::user()->name ?? 'Administrator' }}</p>
            <p class="text-[10px] text-pastel-purple-light/70 truncate">{{ Auth::user()->email ?? 'admin@crumb.co' }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
        @csrf
        <button type="submit"
                title="Keluar dari sistem"
                class="p-2 text-pastel-purple-light/75 hover:text-white hover:bg-white/10 rounded-lg transition cursor-pointer">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
        </button>
    </form>
</div>
