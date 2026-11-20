{{-- ========================================================================= --}}
{{-- TOP NAVBAR (Sage #5D866C) --}}
{{-- ========================================================================= --}}
<header class="bg-sage border-b border-taupe/40 sticky top-0 z-40 shadow-sm no-print text-white">
    <div class="max-w-[1520px] mx-auto px-3 sm:px-6 lg:px-8">
        <div class="h-16 sm:h-18 flex items-center justify-between gap-2 sm:gap-4">
            
            {{-- Brand Left --}}
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ route('admin') }}" class="flex items-center gap-2.5 group">
                    <div class="h-9 w-9 sm:h-10 sm:w-10 rounded-full bg-white p-1 flex items-center justify-center shrink-0 shadow-xs">
                        <img src="{{ asset('images/logo_sauran.png') }}" alt="Logo SAURAN Pramuka" class="h-full w-full object-contain">
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-base sm:text-lg font-black text-white tracking-tight">SAURAN</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sand text-stone-900 border border-taupe inline-flex items-center"
                                  x-text="'Kwarcab Bogor ' + dashboardPeriod">Kwarcab Bogor {{ $assessmentYear }}</span>
                        </div>
                        <p class="text-[10px] sm:text-[11px] text-alabaster font-medium leading-none truncate mt-0.5 block">Panel Administrator Kwarcab</p>
                    </div>
                </a>
            </div>

            {{-- Center Navigation Tabs (Desktop xl+) --}}
            <nav class="hidden xl:flex items-center p-1 bg-black/15 rounded-xl border border-white/20 text-xs font-semibold gap-1"
                 role="tablist"
                 aria-label="Navigasi Panel Admin">
                <button type="button"
                        @click="setNavTab('dashboard')"
                        role="tab"
                        :aria-selected="activeNavTab === 'dashboard'"
                        :class="activeNavTab === 'dashboard' ? 'bg-alabaster text-stone-900 shadow-xs font-bold' : 'text-alabaster hover:text-white hover:bg-white/10'"
                        class="px-3.5 py-2 rounded-lg transition-[color,background-color] cursor-pointer min-h-[38px] flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white">
                    <span>Dashboard Evaluasi</span>
                </button>
                <button type="button"
                        x-show="!dashboardIsKwarcab"
                        x-transition:enter="transition duration-200 ease-out"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition duration-150 ease-in"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        x-cloak
                        @click="setNavTab('verifikasi')"
                        role="tab"
                        :aria-selected="activeNavTab === 'verifikasi'"
                        :class="activeNavTab === 'verifikasi' ? 'bg-alabaster text-stone-900 shadow-xs font-bold' : 'text-alabaster hover:text-white hover:bg-white/10'"
                        class="px-3.5 py-2 rounded-lg transition-[color,background-color] cursor-pointer min-h-[38px] flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white">
                    <span>Verifikasi</span>
                </button>
                <button type="button"
                        @click="setNavTab('master_data')"
                        role="tab"
                        :aria-selected="activeNavTab === 'master_data'"
                        :class="activeNavTab === 'master_data' ? 'bg-alabaster text-stone-900 shadow-xs font-bold' : 'text-alabaster hover:text-white hover:bg-white/10'"
                        class="px-3.5 py-2 rounded-lg transition-[color,background-color] cursor-pointer min-h-[38px] flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white">
                    <span>Master Data</span>
                </button>
                <button type="button"
                        @click="setNavTab('rekapitulasi')"
                        role="tab"
                        :aria-selected="activeNavTab === 'rekapitulasi'"
                        :class="activeNavTab === 'rekapitulasi' ? 'bg-alabaster text-stone-900 shadow-xs font-bold' : 'text-alabaster hover:text-white hover:bg-white/10'"
                        class="px-3.5 py-2 rounded-lg transition-[color,background-color] cursor-pointer min-h-[38px] flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white">
                    <span>Rekapitulasi Nilai</span>
                </button>
            </nav>

            {{-- Right Actions & Profile --}}
            <div class="flex items-center gap-2 sm:gap-3">
                {{-- User Profile Pill --}}
                <div class="flex items-center gap-2 sm:gap-2.5 pl-2 border-l border-white/25">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-bold text-white truncate max-w-[120px]" x-text="user.name">Admin Kwarcab</div>
                        <div class="text-[10px] text-alabaster font-medium" x-text="user.role">Administrator</div>
                    </div>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-sand text-stone-900 flex items-center justify-center font-black text-xs shadow-xs shrink-0 select-none" 
                         x-text="user.initials ?? 'AK'"
                         aria-hidden="true">
                        AK
                    </div>
                    
                    {{-- Logout Button --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center gap-1 text-[11px] font-bold text-white hover:text-rose-100 bg-rose-700/85 hover:bg-rose-700 px-2.5 py-1.5 rounded-lg border border-rose-600 transition cursor-pointer min-h-9"
                                title="Keluar dari Sistem">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>

        {{-- Mobile & Tablet Segmented Tab Bar (xl:hidden) --}}
        <div class="xl:hidden py-2 border-t border-white/20 flex overflow-x-auto no-scrollbar gap-1.5 text-xs"
             role="tablist"
             aria-label="Navigasi Panel Admin Mobile">
            <button type="button"
                    @click="setNavTab('dashboard')"
                    role="tab"
                    :aria-selected="activeNavTab === 'dashboard'"
                    :class="activeNavTab === 'dashboard' ? 'bg-alabaster text-stone-900 font-bold shadow-xs' : 'bg-black/15 text-white hover:bg-white/10'"
                    class="px-3.5 py-2 rounded-xl font-semibold shrink-0 min-h-10 transition-colors flex items-center justify-center">
                Dashboard Evaluasi
            </button>
            <button type="button"
                    x-show="!dashboardIsKwarcab"
                    x-transition:enter="transition duration-200 ease-out"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition duration-150 ease-in"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    x-cloak
                    @click="setNavTab('verifikasi')"
                    role="tab"
                    :aria-selected="activeNavTab === 'verifikasi'"
                    :class="activeNavTab === 'verifikasi' ? 'bg-alabaster text-stone-900 font-bold shadow-xs' : 'bg-black/15 text-white hover:bg-white/10'"
                    class="px-3.5 py-2 rounded-xl font-semibold shrink-0 min-h-10 transition-colors flex items-center justify-center">
                Verifikasi
            </button>
            <button type="button"
                    @click="setNavTab('master_data')"
                    role="tab"
                    :aria-selected="activeNavTab === 'master_data'"
                    :class="activeNavTab === 'master_data' ? 'bg-alabaster text-stone-900 font-bold shadow-xs' : 'bg-black/15 text-white hover:bg-white/10'"
                    class="px-3.5 py-2 rounded-xl font-semibold shrink-0 min-h-10 transition-colors flex items-center justify-center">
                Master Data
            </button>
            <button type="button"
                    @click="setNavTab('rekapitulasi')"
                    role="tab"
                    :aria-selected="activeNavTab === 'rekapitulasi'"
                    :class="activeNavTab === 'rekapitulasi' ? 'bg-alabaster text-stone-900 font-bold shadow-xs' : 'bg-black/15 text-white hover:bg-white/10'"
                    class="px-3.5 py-2 rounded-xl font-semibold shrink-0 min-h-10 transition-colors flex items-center justify-center">
                Rekapitulasi Nilai
            </button>
        </div>
    </div>
</header>

