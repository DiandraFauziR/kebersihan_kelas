<header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-6 md:px-8 sticky top-0 z-40">
    <div class="flex items-center md:hidden w-10"> <button @click="sidebarOpen = true" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <div class="flex-1 text-center md:text-left font-bold text-slate-800 text-lg">
        Panel Admin
    </div>

    <div class="flex items-center justify-end gap-6 w-10 md:w-auto">
        <div class="hidden sm:flex items-center gap-2 text-sm font-semibold text-emerald-600 transition">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zm12-4v4M8 3v4m-4 4h16M7 14h.013m2.997 0h.005m2.995 0h.005m3 0h.005m-3.005 3h.005m-6.01 0h.005m2.995 0h.005"/>
                </svg>
            </span> {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </div>

        <div class="h-8 w-[1px] bg-slate-200 hidden sm:block"></div>

        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <p class="text-sm font-bold text-slate-800 leading-none">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-400">
                    @if (auth()->user()->role == 'admin')
                        Administrator
                        @else (auth()->user()->role == 'penilai')
                        Tim Penilai
                    @endif
                </p>
            </div>
            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold border-2 border-white shadow-sm flex-none">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </div>
</header>
