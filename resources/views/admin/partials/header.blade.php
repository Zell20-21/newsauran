{{-- ========================================================================= --}}
{{-- TOP NAVBAR (Warna Coklat #9D6638 persis halaman public/desk) --}}
{{-- ========================================================================= --}}
<header class="bg-[#9D6638] border-b border-[#865127] sticky top-0 z-40 shadow-sm no-print text-white">
    <div class="max-w-[1520px] mx-auto px-3 sm:px-6 lg:px-8">
        <div class="h-16 sm:h-18 flex items-center justify-between gap-2 sm:gap-4">
            
            {{-- Brand Left --}}
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ route('admin') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white/10 flex items-center justify-center p-1.5 border border-white/20 group-hover:bg-white/20 transition">
                        <img src="{{ asset('images/logo_sauran.png') }}" alt="Logo SAURAN Pramuka" class="w-full h-full object-contain">
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-base sm:text-lg font-black text-white tracking-tight">SAURAN</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#E2F0D9] text-[#2D6A2E] border border-[#C5E1B5] hidden sm:inline">Kwarcab Bogor 2026</span>
                        </div>
                        <p class="text-[10px] sm:text-[11px] text-[#FFD8B3] font-medium leading-none truncate mt-0.5 hidden sm:block">Panel Administrator Kwarcab</p>
                    </div>
                </a>
            </div>

            {{-- Center Navigation Tabs (Desktop xl+) --}}
            <nav class="hidden xl:flex items-center p-1 bg-[#865127] rounded-xl border border-[#703f1a] text-xs font-semibold gap-1"
                 role="tablist"
                 aria-label="Navigasi Panel Admin">
                <button type="button"
                        @click="setNavTab('dashboard')"
                        role="tab"
                        :aria-selected="activeNavTab === 'dashboard'"
                        :class="activeNavTab === 'dashboard' ? 'bg-white text-[#9D6638] shadow-xs font-bold' : 'text-[#FFD8B3] hover:text-white hover:bg-white/10'"
                        class="px-3.5 py-2 rounded-lg transition-[color,background-color] cursor-pointer min-h-[38px] flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white">
                    <span>Dashboard Evaluasi</span>
                </button>
                <button type="button"
                        @click="setNavTab('input_eviden')"
                        role="tab"
                        :aria-selected="activeNavTab === 'input_eviden'"
                        :class="activeNavTab === 'input_eviden' ? 'bg-white text-[#9D6638] shadow-xs font-bold' : 'text-[#FFD8B3] hover:text-white hover:bg-white/10'"
                        class="px-3.5 py-2 rounded-lg transition-[color,background-color] cursor-pointer min-h-[38px] flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white">
                    <span>Input Data Eviden</span>
                </button>
                <button type="button"
                        @click="setNavTab('verifikasi')"
                        role="tab"
                        :aria-selected="activeNavTab === 'verifikasi'"
                        :class="activeNavTab === 'verifikasi' ? 'bg-white text-[#9D6638] shadow-xs font-bold' : 'text-[#FFD8B3] hover:text-white hover:bg-white/10'"
                        class="px-3.5 py-2 rounded-lg transition-[color,background-color] cursor-pointer min-h-[38px] flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white">
                    <span>Verifikasi Asesor</span>
                </button>
                <button type="button"
                        @click="setNavTab('master_data')"
                        role="tab"
                        :aria-selected="activeNavTab === 'master_data'"
                        :class="activeNavTab === 'master_data' ? 'bg-white text-[#9D6638] shadow-xs font-bold' : 'text-[#FFD8B3] hover:text-white hover:bg-white/10'"
                        class="px-3.5 py-2 rounded-lg transition-[color,background-color] cursor-pointer min-h-[38px] flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white">
                    <span>Master Data</span>
                </button>
                <button type="button"
                        @click="setNavTab('rekapitulasi')"
                        role="tab"
                        :aria-selected="activeNavTab === 'rekapitulasi'"
                        :class="activeNavTab === 'rekapitulasi' ? 'bg-white text-[#9D6638] shadow-xs font-bold' : 'text-[#FFD8B3] hover:text-white hover:bg-white/10'"
                        class="px-3.5 py-2 rounded-lg transition-[color,background-color] cursor-pointer min-h-[38px] flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white">
                    <span>Rekapitulasi Nilai</span>
                </button>
            </nav>

            {{-- Right Actions & Profile --}}
            <div class="flex items-center gap-2 sm:gap-3">
                {{-- Global Search Input --}}
                <div class="relative hidden lg:block w-48 xl:w-56">
                    <label for="adminGlobalSearch" class="sr-only">Cari instrumen atau eviden</label>
                    <svg class="w-4 h-4 text-white/60 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input id="adminGlobalSearch"
                           type="text"
                           placeholder="Cari indikator..."
                           x-model="globalSearch"
                           class="w-full pl-9 pr-3 py-1.5 text-xs bg-[#865127] border border-[#703f1a] rounded-xl text-white placeholder-white/60 focus:outline-none focus:bg-[#703f1a] focus:ring-1 focus:ring-white/40">
                </div>

                {{-- User Profile Pill --}}
                <div class="flex items-center gap-2 sm:gap-2.5 pl-2 border-l border-white/20">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-bold text-white truncate max-w-[120px]" x-text="user.name">Admin Kwarcab</div>
                        <div class="text-[10px] text-[#FFD8B3] font-medium" x-text="user.role">Administrator</div>
                    </div>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white text-[#9D6638] flex items-center justify-center font-black text-xs shadow-xs shrink-0 select-none" 
                         x-text="user.initials ?? 'AK'"
                         aria-hidden="true">
                        AK
                    </div>
                    
                    {{-- Shortcut to Desk Evaluasi --}}
                    <a href="{{ route('desk') }}" 
                       class="hidden md:inline-flex items-center gap-1 text-[11px] font-bold text-amber-200 hover:text-white bg-white/10 hover:bg-white/20 px-2.5 py-1.5 rounded-lg border border-white/20 transition min-h-9"
                       title="Buka Desk Evaluasi">
                        <span>Desk</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    {{-- Logout Button --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center gap-1 text-[11px] font-bold text-white hover:text-rose-200 bg-rose-700/80 hover:bg-rose-700 px-2.5 py-1.5 rounded-lg border border-rose-600 transition cursor-pointer min-h-9"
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
        <div class="xl:hidden py-2 border-t border-[#865127] flex overflow-x-auto no-scrollbar gap-1 text-xs">
            <button type="button" @click="setNavTab('dashboard')" :class="activeNavTab === 'dashboard' ? 'bg-white text-[#9D6638] font-bold shadow-xs' : 'bg-[#865127] text-white'" class="px-3 py-1.5 rounded-lg font-semibold shrink-0 min-h-11">Dashboard</button>
            <button type="button" @click="setNavTab('input_eviden')" :class="activeNavTab === 'input_eviden' ? 'bg-white text-[#9D6638] font-bold shadow-xs' : 'bg-[#865127] text-white'" class="px-3 py-1.5 rounded-lg font-semibold shrink-0 min-h-11">Input Eviden</button>
            <button type="button" @click="setNavTab('verifikasi')" :class="activeNavTab === 'verifikasi' ? 'bg-white text-[#9D6638] font-bold shadow-xs' : 'bg-[#865127] text-white'" class="px-3 py-1.5 rounded-lg font-semibold shrink-0 min-h-11">Verifikasi Asesor</button>
            <button type="button" @click="setNavTab('master_data')" :class="activeNavTab === 'master_data' ? 'bg-white text-[#9D6638] font-bold shadow-xs' : 'bg-[#865127] text-white'" class="px-3 py-1.5 rounded-lg font-semibold shrink-0 min-h-11">Master Data</button>
            <button type="button" @click="setNavTab('rekapitulasi')" :class="activeNavTab === 'rekapitulasi' ? 'bg-white text-[#9D6638] font-bold shadow-xs' : 'bg-[#865127] text-white'" class="px-3 py-1.5 rounded-lg font-semibold shrink-0 min-h-11">Rekapitulasi</button>
        </div>
    </div>
</header>
