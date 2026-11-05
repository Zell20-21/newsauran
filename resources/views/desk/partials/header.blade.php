<header class="bg-white border-b border-stone-200/90 sticky top-0 z-40 shadow-xs no-print screen-only">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="h-16 flex items-center justify-between gap-2 sm:gap-4">
            
            <!-- Left: Logo & Dashboard Title -->
            <div class="flex items-center gap-2 sm:gap-4 min-w-0">
                <a href="{{ route('desk') }}" class="flex items-center gap-2 shrink-0">
                    <img src="{{ asset('images/logo_sauran_transparent.png') }}" 
                         alt="SAURAN Logo" 
                         class="h-8 w-8 sm:h-9 sm:w-9 object-contain"
                         onerror="this.src='{{ asset('images/logo_sauran.png') }}'">
                    <span class="text-slate-900 font-black text-sm sm:text-lg tracking-tight whitespace-nowrap">
                        SAURAN <span class="hidden sm:inline">Dashboard</span>
                    </span>
                </a>
            </div>

            <!-- Right: Desktop Actions (ENTRY EVIDEN / DASHBOARD, RELOAD DATA, LOGOUT) -->
            <div class="hidden md:flex items-center gap-4 lg:gap-5 text-xs sm:text-sm font-bold no-print shrink-0">
                <button type="button" 
                        @click="currentView = (currentView === 'entry_eviden' ? 'dashboard' : 'entry_eviden')"
                        style="color: #007A87;"
                        class="hover:underline tracking-wider uppercase transition cursor-pointer flex items-center gap-1.5 font-bold">
                    <svg x-show="currentView !== 'entry_eviden'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <svg x-show="currentView === 'entry_eviden'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span x-text="currentView === 'entry_eviden' ? 'DASHBOARD' : 'ENTRY EVIDEN'">ENTRY EVIDEN</span>
                </button>

                <button type="button" 
                        @click="reloadData()"
                        style="color: #007A87;"
                        class="hover:underline tracking-wider uppercase transition cursor-pointer flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>RELOAD DATA</span>
                </button>

                <span class="text-slate-300 font-light select-none">|</span>

                <a href="{{ route('logout') }}" 
                   style="color: #EA580C;"
                   class="hover:underline tracking-wider uppercase transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>LOGOUT</span>
                </a>
            </div>

            <!-- Right: Mobile Action Buttons & Hamburger Toggle (Screen < md) -->
            <div class="flex items-center gap-1 sm:gap-2 md:hidden no-print">
                <button type="button"
                        @click="currentView = 'entry_eviden'"
                        style="background-color: #007A87; color: #FFFFFF;"
                        class="p-2 rounded-lg text-xs font-semibold flex items-center justify-center shadow-xs transition"
                        title="Entry Eviden">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </button>

                <button type="button"
                        @click="mobileNavOpen = !mobileNavOpen"
                        class="p-2 rounded-lg text-slate-700 hover:bg-slate-100 transition focus:outline-none"
                        aria-label="Buka Menu Navigasi">
                    <svg x-show="!mobileNavOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileNavOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Slide-Down Navigation Menu -->
    <div x-show="mobileNavOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.outside="mobileNavOpen = false"
         class="md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-4 shadow-lg space-y-2 no-print">
        
        <div class="text-[11px] font-semibold tracking-wider text-slate-600 uppercase px-1">
            Kwartir Ranting Aktif: <span class="text-slate-800 font-bold" x-text="activeKwarran.name"></span>
        </div>

        <button type="button" 
                @click="currentView = (currentView === 'entry_eviden' ? 'dashboard' : 'entry_eviden'); mobileNavOpen = false"
                style="color: #007A87;"
                class="w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-slate-50 text-xs font-bold uppercase transition text-left">
            <svg x-show="currentView !== 'entry_eviden'" class="w-4 h-4 text-[#007A87]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <svg x-show="currentView === 'entry_eviden'" class="w-4 h-4 text-[#007A87]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span x-text="currentView === 'entry_eviden' ? 'Kembali ke Dashboard' : 'Entry Eviden Berkas'">Entry Eviden Berkas</span>
        </button>

        <button type="button" 
                @click="reloadData(); mobileNavOpen = false"
                style="color: #007A87;"
                class="w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-slate-50 text-xs font-bold uppercase transition text-left">
            <svg class="w-4 h-4 text-[#007A87]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>Reload Data Default</span>
        </button>

        <button type="button" 
                @click="exportPdf(); mobileNavOpen = false"
                style="color: #0284C7;"
                class="w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-slate-50 text-xs font-bold uppercase transition text-left">
            <svg class="w-4 h-4 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Cetak / Export PDF</span>
        </button>

        <div class="pt-2 border-t border-slate-100">
            <a href="{{ route('logout') }}" 
               style="color: #EA580C;"
               class="w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-orange-50 text-xs font-bold uppercase transition">
                <svg class="w-4 h-4 text-[#EA580C]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>LOGOUT</span>
            </a>
        </div>
    </div>
</header>

