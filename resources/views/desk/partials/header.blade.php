<header class="bg-sage border-b border-taupe/40 sticky top-0 z-40 shadow-md no-print screen-only">
    <div class="max-w-7xl 2xl:max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8">
        <div class="h-16 flex items-center justify-between gap-2 sm:gap-4">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <a href="{{ route('desk') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="h-8 w-8 sm:h-9 sm:w-9 rounded-full bg-white p-1 flex items-center justify-center shrink-0 shadow-xs">
                        <img src="{{ asset('images/logo_sauran.png') }}" 
                             alt="Logo Gerakan Pramuka SAURAN" 
                             class="h-full w-full object-contain">
                    </div>
                    <span class="text-white font-black text-sm sm:text-lg tracking-tight whitespace-nowrap">
                        SAURAN <span class="hidden sm:inline">Dashboard</span>
                    </span>
                </a>

                {{-- Kwarran Switcher Button (Khusus Asesor & Admin) --}}
                <div x-show="userRole === 'asesor' || userRole === 'admin'" x-cloak class="relative">
                    <button type="button" 
                            @click="openKwarranModal()"
                            class="min-h-11 px-3 py-1.5 rounded-xl bg-alabaster hover:bg-sand text-stone-900 border border-taupe flex items-center gap-2 text-xs font-bold transition-[color,background-color,border-color] cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                            aria-haspopup="dialog"
                            :aria-expanded="kwarranModalOpen"
                            title="Klik untuk memilih Kwartir Ranting yang dinilai">
                        <svg class="w-3.5 h-3.5 text-sage shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span class="max-w-[120px] sm:max-w-[200px] truncate" x-text="activeKwarran.name">KWARRAN</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sand text-stone-900 hidden sm:inline shrink-0">Ganti Ranting</span>
                        <svg class="w-3.5 h-3.5 text-stone-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="hidden md:flex items-center gap-4 lg:gap-5 text-xs sm:text-sm font-bold no-print shrink-0">
                <button type="button" 
                        @click="currentView = (currentView === 'entry_eviden' ? 'dashboard' : 'entry_eviden')"
                        class="min-h-11 text-white hover:text-sand hover:underline tracking-wider uppercase transition-colors cursor-pointer flex items-center gap-1.5 font-bold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    <svg x-show="currentView !== 'entry_eviden'" class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <svg x-show="currentView === 'entry_eviden'" class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span x-text="currentView === 'entry_eviden' ? 'DASBOR' : 'ISI EVIDEN'">ISI EVIDEN</span>
                </button>

                <button type="button" 
                        @click="reloadData()"
                        class="min-h-11 text-white hover:text-sand hover:underline tracking-wider uppercase transition-colors cursor-pointer flex items-center gap-1.5 font-bold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>MUAT ULANG</span>
                </button>

                @if(session('user_role') === 'admin' || ($userRole ?? '') === 'admin')
                    <a href="{{ route('admin') }}"
                       class="min-h-11 text-alabaster hover:text-white hover:underline tracking-wider uppercase transition-colors flex items-center gap-1.5 font-bold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <svg class="w-4 h-4 text-alabaster" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>PANEL ADMIN</span>
                    </a>
                @endif

                <span class="text-white/40 font-light select-none">|</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="min-h-11 text-white hover:text-sand hover:underline tracking-wider uppercase transition-colors flex items-center gap-1.5 font-bold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <svg class="w-4 h-4 text-alabaster" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>KELUAR</span>
                    </button>
                </form>
            </div>

            <div class="flex items-center gap-1 sm:gap-2 md:hidden no-print">
                <button type="button"
                        @click="currentView = (currentView === 'entry_eviden' ? 'dashboard' : 'entry_eviden')"
                        class="min-h-11 px-2.5 sm:px-3 py-1.5 rounded-xl bg-alabaster hover:bg-sand text-stone-900 border border-taupe flex items-center gap-1.5 text-xs font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white cursor-pointer shadow-2xs"
                        :title="currentView === 'entry_eviden' ? 'Kembali ke Dasbor' : 'Isi Eviden'">
                    <svg x-show="currentView !== 'entry_eviden'" class="w-4 h-4 text-stone-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <svg x-show="currentView === 'entry_eviden'" x-cloak class="w-4 h-4 text-stone-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="tracking-wide uppercase font-bold text-[11px] sm:text-xs" x-text="currentView === 'entry_eviden' ? 'Dasbor' : 'Isi Eviden'">Isi Eviden</span>
                </button>

                <button type="button"
                        @click="mobileNavOpen = !mobileNavOpen"
                        class="min-h-11 min-w-11 p-2 rounded-lg text-white hover:bg-white/10 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                        aria-label="Buka Menu Navigasi">
                    <svg x-show="!mobileNavOpen" class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileNavOpen" x-cloak class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="mobileNavOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.outside="mobileNavOpen = false"
         class="md:hidden border-t border-white/20 bg-sage px-4 pt-3 pb-4 shadow-lg space-y-2 no-print">
        
        <div class="text-[11px] font-semibold tracking-wider text-alabaster uppercase px-1">
            Kwartir Ranting Aktif: <span class="text-white font-bold" x-text="activeKwarran.name"></span>
        </div>

        <div x-show="userRole === 'asesor' || userRole === 'admin'" x-cloak class="px-1 pt-1 pb-1">
            <button type="button" 
                    @click="openKwarranModal(); mobileNavOpen = false"
                    class="w-full py-2 px-3 rounded-lg bg-alabaster hover:bg-sand text-stone-900 text-xs font-bold border border-taupe flex items-center justify-between transition-colors min-h-11">
                <span class="flex items-center gap-2 truncate">
                    <svg class="w-4 h-4 text-sage shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="truncate">Ganti Ranting Penilaian (<span x-text="kwarrans.length"></span>)</span>
                </span>
                <span class="text-[10px] font-mono text-stone-900 bg-sand px-2 py-0.5 rounded shrink-0">Pilih &rarr;</span>
            </button>
        </div>

        <button type="button" 
                @click="currentView = (currentView === 'entry_eviden' ? 'dashboard' : 'entry_eviden'); mobileNavOpen = false"
                class="min-h-11 w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-white/10 text-white text-xs font-bold uppercase transition-colors text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
            <svg x-show="currentView !== 'entry_eviden'" class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <svg x-show="currentView === 'entry_eviden'" class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span x-text="currentView === 'entry_eviden' ? 'Kembali ke Dashboard' : 'Entry Eviden Berkas'">Entry Eviden Berkas</span>
        </button>

        <button type="button" 
                @click="reloadData(); mobileNavOpen = false"
                class="min-h-11 w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-white/10 text-white text-xs font-bold uppercase transition-colors text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>Muat Ulang Data</span>
        </button>

        <button type="button" 
                @click="exportPdf(); mobileNavOpen = false"
                class="min-h-11 w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-white/10 text-white text-xs font-bold uppercase transition-colors text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Cetak PDF</span>
        </button>

        @if(session('user_role') === 'admin' || ($userRole ?? '') === 'admin')
            <a href="{{ route('admin') }}"
               class="min-h-11 w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-white/10 text-alabaster hover:text-white text-xs font-bold uppercase transition-colors text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                <svg class="w-4 h-4 text-alabaster" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>PANEL ADMIN</span>
            </a>
        @endif

        <div class="pt-2 border-t border-white/20">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="min-h-11 w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-white/10 text-white text-xs font-bold uppercase transition-colors text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    <svg class="w-4 h-4 text-alabaster" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>KELUAR</span>
                </button>
            </form>
        </div>
    </div>
</header>
