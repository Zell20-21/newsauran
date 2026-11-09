<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SAURAN Admin Portal - Evaluasi Kwarran Tergiat & Akreditasi</title>
    <link rel="shortcut icon" href="{{ asset('images/logo_sauran.png') }}">
    <script>
        window.adminPortalConfig = {{ Js::from([
            'activeNavTab' => $activeTab ?? 'input_eviden',
            'evidenceUrl' => route('desk.eviden'),
            'allKwarrans' => $allKwarrans,
            'leaderboard' => $leaderboard,
            'categories' => $categories,
            'indicators' => $indicators,
            'indicatorsByCategory' => $indicatorsByCategory,
            'masterData' => $masterData,
            'top3' => $top3,
            'activeKwarran' => $activeKwarran,
            'statCards' => $statCards,
            'user' => $user,
            'chartData' => $chartData,
        ]) }};
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F1E8] text-slate-800 font-sans antialiased min-h-dvh flex flex-col overflow-x-clip"
      x-data="adminPortalApp()"
      x-cloak>

    {{-- Watermark Silhouette --}}
    <div class="fixed bottom-0 left-0 pointer-events-none select-none z-0 overflow-hidden leading-none print:hidden no-print" aria-hidden="true">
        <svg class="h-48 sm:h-64 md:h-80 w-auto text-[#9D6638] opacity-10" viewBox="0 0 2035 4351" fill="currentColor">
            <path d="M1771 3584c248,-221 217,-508 116,-867 -145,-517 42,-580 90,-1125 87,-981 -237,-819 -281,-1593 -355,451 23,1056 -119,1399 -84,-229 -47,-540 -247,-769 70,383 -215,633 9,1110 248,527 518,1079 365,1534 -127,-358 -389,-671 -780,-618 -536,72 -659,473 -924,693 222,267 171,664 625,838 418,160 898,39 1069,-437 56,118 59,322 124,457 66,136 177,204 218,73 -192,-194 -145,-457 -264,-696z"/>
        </svg>
    </div>

    {{-- ========================================================================= --}}
    {{-- TOP NAVBAR (Warna Coklat #9D6638 persis public page) --}}
    {{-- ========================================================================= --}}
    <header class="bg-[#9D6638] border-b border-[#865127] sticky top-0 z-40 shadow-md no-print text-white">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-18 flex items-center justify-between gap-3 sm:gap-6">
                
                {{-- Brand Left --}}
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('admin') }}" class="flex items-center gap-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center p-1.5 shadow-xs border border-white/20 group-hover:bg-white/20 transition">
                            <img src="{{ asset('images/logo_sauran.png') }}" alt="Logo SAURAN Pramuka" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-black text-white tracking-tight">SAURAN</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#E2F0D9] text-[#2D6A2E] border border-[#C5E1B5]">Kwarcab Bogor 2026</span>
                            </div>
                            <p class="text-[11px] text-[#FFD8B3] font-medium leading-none mt-0.5">Sistem Evaluasi Kwarran Tergiat & Akreditasi</p>
                        </div>
                    </a>
                </div>

                {{-- Center Navigation Tabs --}}
                <nav class="hidden xl:flex items-center p-1 bg-[#865127] rounded-2xl border border-[#703f1a] shadow-inner text-xs font-semibold gap-1">
                    <button type="button"
                            @click="setNavTab('dashboard')"
                            :class="activeNavTab === 'dashboard' ? 'bg-white text-[#9D6638] shadow-xs font-bold' : 'text-[#FFD8B3] hover:text-white hover:bg-white/10'"
                            class="px-3.5 py-2 rounded-xl transition cursor-pointer">
                        Dashboard Evaluasi
                    </button>
                    <button type="button"
                            @click="setNavTab('input_eviden')"
                            :class="activeNavTab === 'input_eviden' ? 'bg-white text-[#9D6638] shadow-xs font-bold' : 'text-[#FFD8B3] hover:text-white hover:bg-white/10'"
                            class="px-3.5 py-2 rounded-xl transition cursor-pointer">
                        Input Data Eviden
                    </button>
                    <button type="button"
                            @click="setNavTab('verifikasi')"
                            :class="activeNavTab === 'verifikasi' ? 'bg-white text-[#9D6638] shadow-xs font-bold' : 'text-[#FFD8B3] hover:text-white hover:bg-white/10'"
                            class="px-3.5 py-2 rounded-xl transition cursor-pointer">
                        Verifikasi Asesor
                    </button>
                    <button type="button"
                            @click="setNavTab('master_data')"
                            :class="activeNavTab === 'master_data' ? 'bg-white text-[#9D6638] shadow-xs font-bold' : 'text-[#FFD8B3] hover:text-white hover:bg-white/10'"
                            class="px-3.5 py-2 rounded-xl transition cursor-pointer">
                        Master Data
                    </button>
                    <button type="button"
                            @click="setNavTab('rekapitulasi')"
                            :class="activeNavTab === 'rekapitulasi' ? 'bg-white text-[#9D6638] shadow-xs font-bold' : 'text-[#FFD8B3] hover:text-white hover:bg-white/10'"
                            class="px-3.5 py-2 rounded-xl transition cursor-pointer">
                        Rekapitulasi Nilai
                    </button>
                </nav>

                {{-- Right Actions & Profile --}}
                <div class="flex items-center gap-3">
                    {{-- Search Input --}}
                    <div class="relative hidden lg:block w-52">
                        <svg class="w-4 h-4 text-white/60 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               placeholder="Cari Kwarran / Bidang..."
                               x-model="globalSearch"
                               class="w-full pl-9 pr-3 py-1.5 text-xs bg-[#865127] border border-[#703f1a] rounded-xl text-white placeholder-white/60 focus:outline-none focus:bg-[#703f1a]">
                    </div>

                    {{-- Notification Bell --}}
                    <button type="button" 
                            @click="showNotificationToast('Semua dokumen sinkron otomatis dengan Google Drive')"
                            class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 flex items-center justify-center text-white relative transition cursor-pointer"
                            aria-label="Notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="w-2 h-2 rounded-full bg-amber-300 absolute top-2 right-2 ring-2 ring-[#9D6638]"></span>
                    </button>

                    {{-- User Profile Pill --}}
                    <div class="flex items-center gap-2.5 pl-2 border-l border-white/20">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-bold text-white" x-text="user.name">Kak H. Supriyadi</div>
                            <div class="text-[10px] text-[#FFD8B3] font-medium" x-text="user.role">Admin Kwarcab</div>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-white text-[#9D6638] flex items-center justify-center font-black text-xs shadow-xs shrink-0" x-text="user.initials ?? 'HS'">
                            HS
                        </div>
                        <a href="{{ route('desk') }}" 
                           class="hidden md:inline-flex items-center text-[11px] font-bold text-amber-200 hover:text-white bg-white/10 hover:bg-white/20 px-2.5 py-1.5 rounded-lg border border-white/20 transition"
                           title="Buka Desk Evaluasi">
                            Desk &rarr;
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="hidden sm:inline-flex items-center gap-1 text-[11px] font-bold text-white hover:text-rose-200 bg-rose-700/80 hover:bg-rose-700 px-2.5 py-1.5 rounded-lg border border-rose-600 transition cursor-pointer"
                                    title="Keluar dari Sistem">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>

            </div>

            {{-- Mobile Tab Navigation Bar --}}
            <div class="xl:hidden py-2 border-t border-[#865127] flex overflow-x-auto no-scrollbar gap-1 text-xs">
                <button type="button" @click="setNavTab('dashboard')" :class="activeNavTab === 'dashboard' ? 'bg-white text-[#9D6638]' : 'bg-[#865127] text-white'" class="px-3 py-1.5 rounded-lg font-bold shrink-0">Dashboard Evaluasi</button>
                <button type="button" @click="setNavTab('input_eviden')" :class="activeNavTab === 'input_eviden' ? 'bg-white text-[#9D6638]' : 'bg-[#865127] text-white'" class="px-3 py-1.5 rounded-lg font-bold shrink-0">Input Data Eviden</button>
                <button type="button" @click="setNavTab('verifikasi')" :class="activeNavTab === 'verifikasi' ? 'bg-white text-[#9D6638]' : 'bg-[#865127] text-white'" class="px-3 py-1.5 rounded-lg font-bold shrink-0">Verifikasi Asesor</button>
                <button type="button" @click="setNavTab('master_data')" :class="activeNavTab === 'master_data' ? 'bg-white text-[#9D6638]' : 'bg-[#865127] text-white'" class="px-3 py-1.5 rounded-lg font-bold shrink-0">Master Data</button>
                <button type="button" @click="setNavTab('rekapitulasi')" :class="activeNavTab === 'rekapitulasi' ? 'bg-white text-[#9D6638]' : 'bg-[#865127] text-white'" class="px-3 py-1.5 rounded-lg font-bold shrink-0">Rekapitulasi Nilai</button>
            </div>
        </div>
    </header>

    {{-- ========================================================================= --}}
    {{-- MAIN WRAPPER (Khaki Background #F6F1E8) --}}
    {{-- ========================================================================= --}}
    <main class="flex-grow max-w-[1520px] mx-auto w-full px-4 sm:px-6 lg:px-8 py-4 sm:py-5 relative z-10 space-y-4">

        {{-- Toast Feedback Notification --}}
        <div x-show="toast.visible" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-3"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-3"
             class="fixed bottom-6 right-6 z-50 bg-[#361C0A] text-white px-4 py-2.5 rounded-xl shadow-xl border border-[#9D6638] flex items-center gap-2.5"
             style="display: none;">
            <div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <p class="text-xs font-semibold" x-text="toast.message"></p>
        </div>

        {{-- ========================================================================= --}}
        {{-- TOP STATS CARDS (Simpel, Ringkas, Card Coklat #9D6638 & Logic Reaktif) --}}
        {{-- ========================================================================= --}}
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            
            {{-- Card 1: Total Bobot Terpenuhi --}}
            <div class="bg-[#9D6638] text-white p-3 sm:p-3.5 rounded-xl border border-[#865127] shadow-2xs hover:shadow-xs transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-1.5 mb-1.5">
                        <span class="text-[10px] sm:text-[11px] font-bold text-[#FFD8B3] uppercase tracking-wider truncate">TOTAL BOBOT TERPENUHI</span>
                        <span class="w-5 h-5 rounded-md bg-white/10 flex items-center justify-center text-amber-200 shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span class="text-xl sm:text-2xl font-black text-white tracking-tight" x-text="activeKwarran.total_bobot ?? statCards.bobot.current">880</span>
                        <span class="text-[10px] sm:text-[11px] text-[#FFD8B3]">/ 1.000 Poin</span>
                    </div>
                </div>
                <div class="mt-2 pt-1.5 border-t border-white/15 flex items-center justify-between text-[10px] sm:text-[11px]">
                    <span class="text-[#FFD8B3]/90">Std: 750</span>
                    <span class="font-bold text-[#E2F0D9] truncate ml-1" 
                          x-text="(activeKwarran.total_bobot ?? 880) >= 750 ? '+' + ((activeKwarran.total_bobot ?? 880) - 750) + ' Poin Surplus' : ((activeKwarran.total_bobot ?? 880) - 750) + ' Pts'">+130 Poin Surplus</span>
                </div>
            </div>

            {{-- Card 2: Verifikasi Asesor --}}
            <div class="bg-[#9D6638] text-white p-3 sm:p-3.5 rounded-xl border border-[#865127] shadow-2xs hover:shadow-xs transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-1.5 mb-1.5">
                        <span class="text-[10px] sm:text-[11px] font-bold text-[#FFD8B3] uppercase tracking-wider truncate">VERIFIKASI ASESOR</span>
                        <span class="w-5 h-5 rounded-md bg-white/10 flex items-center justify-center text-emerald-200 shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span class="text-xl sm:text-2xl font-black text-white tracking-tight" x-text="activeKwarran.verifikasi ? activeKwarran.verifikasi.approved : statCards.verifikasi.approved">18</span>
                        <span class="text-[10px] sm:text-[11px] text-[#FFD8B3]">Disetujui</span>
                    </div>
                </div>
                <div class="mt-2 pt-1.5 border-t border-white/15 flex items-center justify-between text-[10px] sm:text-[11px]">
                    <span class="text-[#FFD8B3]/90 truncate" x-text="(activeKwarran.verifikasi ? activeKwarran.verifikasi.sah : 18) + ' Sah &bull; ' + (activeKwarran.verifikasi ? activeKwarran.verifikasi.revisi : 2) + ' Rev'">18 Sah &bull; 2 Revisi</span>
                    <span class="font-bold text-amber-200 shrink-0 ml-1" x-text="(activeKwarran.verifikasi ? activeKwarran.verifikasi.menunggu : 1) + ' Menunggu'">1 Menunggu</span>
                </div>
            </div>

            {{-- Card 3: Dokumen Terhubung --}}
            <div class="bg-[#9D6638] text-white p-3 sm:p-3.5 rounded-xl border border-[#865127] shadow-2xs hover:shadow-xs transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-1.5 mb-1.5">
                        <span class="text-[10px] sm:text-[11px] font-bold text-[#FFD8B3] uppercase tracking-wider truncate">DOKUMEN TERHUBUNG</span>
                        <span class="w-5 h-5 rounded-md bg-white/10 flex items-center justify-center text-sky-200 shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </span>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span class="text-xl sm:text-2xl font-black text-white tracking-tight" x-text="activeKwarran.documents ? activeKwarran.documents.folders : '21'">21</span>
                        <span class="text-[10px] sm:text-[11px] text-[#FFD8B3]">Folder Sync</span>
                    </div>
                </div>
                <div class="mt-2 pt-1.5 border-t border-white/15 flex items-center justify-between text-[10px] sm:text-[11px]">
                    <span class="flex items-center gap-1 text-[#E2F0D9] font-medium truncate">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 shrink-0"></span> GDrive Aktif
                    </span>
                    <span class="text-[#FFD8B3]/90 text-[10px] shrink-0 ml-1" x-text="activeKwarran.documents ? activeKwarran.documents.last_sync : 'Sinkron 12m lalu'">Sinkron 12m lalu</span>
                </div>
            </div>

            {{-- Card 4: Peringkat Sementara --}}
            <div class="bg-[#9D6638] text-white p-3 sm:p-3.5 rounded-xl border border-[#865127] shadow-2xs hover:shadow-xs transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-1.5 mb-1.5">
                        <span class="text-[10px] sm:text-[11px] font-bold text-[#FFD8B3] uppercase tracking-wider truncate">PERINGKAT SEMENTARA</span>
                        <span class="w-5 h-5 rounded-md bg-white/10 flex items-center justify-center text-amber-300 shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        </span>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span class="text-xl sm:text-2xl font-black text-white tracking-tight" x-text="'#' + (activeKwarran.rank ?? 2)">#2</span>
                        <span class="text-[10px] sm:text-[11px] font-bold text-[#FFD8B3] truncate" x-text="activeKwarran.predikat_short ?? 'Tergiat Madya'">Tergiat Madya</span>
                    </div>
                </div>
                <div class="mt-2 pt-1.5 border-t border-white/15 flex items-center justify-between text-[10px] sm:text-[11px]">
                    <span class="text-[#FFD8B3]/90 truncate" x-text="(activeKwarran.zone_badge ?? 'Zona Emas') + ' &bull; ' + (activeKwarran.wilayah ?? 'Wilayah V')">Zona Emas &bull; Wilayah V</span>
                    <span class="font-bold text-amber-200 shrink-0 ml-1" x-text="activeKwarran.rank === 1 ? 'Peringkat 1' : ('Selisih: ' + (activeKwarran.gap_to_first ?? 15) + ' Pts')">Selisih dgn Kwarran #1: 15 Pts</span>
                </div>
            </div>

        </section>

        {{-- ========================================================================= --}}
        {{-- KWARRAN SELECTION BAR (Simpel & Reaktif) --}}
        {{-- ========================================================================= --}}
        <section class="bg-white p-3 sm:p-3.5 rounded-xl border border-[#DFCEB7] shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-[#7A6455] uppercase tracking-wider">Kwartir Ranting:</span>
                    <div class="relative">
                        <select x-model="selectedKwarranName" 
                                @change="onKwarranChange($event.target.value)"
                                class="appearance-none bg-[#F6F1E8] border border-[#DFCEB7] rounded-lg pl-2.5 pr-7 py-1.5 text-xs font-bold text-[#361C0A] focus:outline-none focus:border-[#9D6638] cursor-pointer">
                            @foreach($allKwarrans as $k)
                                <option value="{{ $k['name'] }}">{{ $k['id'] ?? '01' }} - {{ $k['name'] }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-[#7A6455]">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 text-xs">
                    <span class="px-2 py-0.5 rounded-md bg-[#E2F0D9] text-[#2D6A2E] font-bold border border-[#C5E1B5] text-[11px]">
                        Progres Eviden: <span x-text="(activeKwarran.progress_filled ?? 21) + '/' + (activeKwarran.progress_total ?? 25) + ' Butir (' + (activeKwarran.progress_percent ?? 84) + '%)'">21/25 Butir (84%)</span>
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 font-bold border border-rose-200 text-[11px]">
                        Batas: <span x-text="activeKwarran.deadline ?? '4 Hari Lagi'">4 Hari Lagi</span>
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="button" 
                        @click="showNotificationToast('Ringkasan berkas sedang diunduh...')"
                        class="px-3 py-1.5 rounded-lg bg-[#EDE3D3] hover:bg-[#DFCEB7] text-[#6B4E38] font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Unduh Ringkasan</span>
                </button>
                <button type="button" 
                        @click="showNotificationToast('Semua eviden ranting telah dikirim ke sidang verifikasi asesor!')"
                        class="px-3.5 py-1.5 rounded-lg bg-[#9D6638] hover:bg-[#865127] text-white font-bold text-xs transition shadow-2xs flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Kirim Semua Eviden</span>
                </button>
            </div>
        </section>

        {{-- ========================================================================= --}}
        {{-- TAB 1: DASHBOARD EVALUASI (Interactive Bar & Radar Chart) --}}
        {{-- ========================================================================= --}}
        <section x-show="activeNavTab === 'dashboard'" class="space-y-4">
            
            {{-- Mode Selector --}}
            <div class="bg-white p-3 sm:p-3.5 rounded-xl border border-[#DFCEB7] shadow-2xs flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="text-xs font-bold text-[#7A6455] uppercase tracking-wider">Mode Evaluasi:</span>
                    <div class="inline-flex p-0.5 bg-[#EDE3D3] rounded-lg border border-[#DFCEB7] text-xs font-bold gap-1">
                        <button type="button" 
                                @click="dashboardMode = '2026_self'"
                                :class="dashboardMode === '2026_self' ? 'bg-[#9D6638] text-white shadow-xs' : 'text-[#6B4E38] hover:text-[#361C0A]'"
                                class="px-2.5 py-1 rounded-md transition cursor-pointer text-xs">
                            Penilaian Mandiri (2026)
                        </button>
                        <button type="button" 
                                @click="dashboardMode = '2026_final'"
                                :class="dashboardMode === '2026_final' ? 'bg-[#9D6638] text-white shadow-xs' : 'text-[#6B4E38] hover:text-[#361C0A]'"
                                class="px-2.5 py-1 rounded-md transition cursor-pointer text-xs">
                            Penilaian Akhir (2026)
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" 
                            @click="window.print()" 
                            class="px-3 py-1.5 bg-[#9D6638] text-white rounded-lg text-xs font-bold hover:bg-[#865127] transition flex items-center gap-1.5 cursor-pointer shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak / Ekspor PDF</span>
                    </button>
                </div>
            </div>

            {{-- 2-Column Chart Layout --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                
                {{-- Left: Bar Chart 40 Kwarran --}}
                <div class="lg:col-span-7 bg-white p-4 sm:p-5 rounded-xl border border-[#DFCEB7] shadow-2xs">
                    <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-[#DFCEB7]">
                        <div>
                            <h3 class="text-xs sm:text-sm font-black text-[#361C0A] uppercase tracking-wide">NILAI KWARTIR RANTING</h3>
                            <p class="text-[11px] text-[#7A6455]">Grafik Akumulasi Capaian 40 Kwartir Ranting se-Kabupaten Bogor</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-[#E2F0D9] text-[#2D6A2E]" x-text="dashboardMode === '2026_final' ? 'Tim Asesor' : 'Mandiri'">Tim Asesor</span>
                    </div>

                    {{-- Scrollable Bar List (40 Kwarrans) --}}
                    <div class="space-y-2 max-h-[480px] overflow-y-auto pr-2">
                        @foreach($leaderboard as $k)
                            <div class="p-2 rounded-lg hover:bg-[#F6F1E8] transition border border-transparent hover:border-[#DFCEB7] cursor-pointer"
                                 @click="onKwarranChange('{{ $k['name'] }}')">
                                <div class="flex items-center justify-between text-xs font-bold mb-1">
                                    <span class="text-[#361C0A] flex items-center gap-1.5">
                                        <span class="w-4.5 h-4.5 rounded bg-[#EDE3D3] text-[#6B4E38] inline-flex items-center justify-center text-[10px]">{{ $k['rank'] }}</span>
                                        <span class="text-[11px] sm:text-xs">{{ $k['name'] }}</span>
                                    </span>
                                    <span class="text-[#9D6638] font-black text-xs">{{ number_format($k['skor_total'], 2) }} Pts</span>
                                </div>
                                <div class="w-full bg-[#EDE3D3] h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-[#9D6638] h-full rounded-full transition-all duration-500" style="width: {{ min(100, ((float)$k['skor_total'] / 85.0) * 100) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Right: Radar Profil & Detail Capaian --}}
                <div class="lg:col-span-5 space-y-4">
                    
                    {{-- Radar Chart Card (Coklat Accent) --}}
                    <div class="bg-white p-4 sm:p-5 rounded-xl border border-[#DFCEB7] shadow-2xs">
                        <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-[#DFCEB7]">
                            <div>
                                <h3 class="text-xs sm:text-sm font-black text-[#361C0A] uppercase tracking-wide">HASIL NILAI EVALUASI</h3>
                                <p class="text-[11px] text-[#7A6455]" x-text="'Profil: ' + activeKwarran.name">Profil Capaian: Kwarran Babakan Madang</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#E2F0D9] text-[#2D6A2E]" x-text="activeKwarran.wilayah">Wilayah V</span>
                        </div>

                        {{-- Radar SVG Visualizer --}}
                        <div class="py-2 flex justify-center">
                            <svg class="w-52 h-52 sm:w-56 sm:h-56" viewBox="0 0 200 200">
                                {{-- Polygon Grid Rings --}}
                                <polygon points="100,25 171,48 144,128 56,128 29,48" fill="none" stroke="#E3D7C5" stroke-width="1" />
                                <polygon points="100,50 147,65 129,119 71,119 53,65" fill="none" stroke="#E3D7C5" stroke-width="1" />
                                <polygon points="100,75 124,83 115,110 85,110 76,83" fill="none" stroke="#E3D7C5" stroke-width="1" />
                                
                                {{-- Axis Lines --}}
                                <line x1="100" y1="100" x2="100" y2="25" stroke="#DFCEB7" stroke-width="1"/>
                                <line x1="100" y1="100" x2="171" y2="48" stroke="#DFCEB7" stroke-width="1"/>
                                <line x1="100" y1="100" x2="144" y2="128" stroke="#DFCEB7" stroke-width="1"/>
                                <line x1="100" y1="100" x2="56" y2="128" stroke="#DFCEB7" stroke-width="1"/>
                                <line x1="100" y1="100" x2="29" y2="48" stroke="#DFCEB7" stroke-width="1"/>
                                
                                {{-- Filled Dynamic Data Area (Morphing Sesuai Kwarran) --}}
                                <polygon :points="radarPoints" fill="rgba(157, 102, 56, 0.25)" stroke="#9D6638" stroke-width="2.5" />
                                
                                {{-- Dynamic Points --}}
                                <circle :cx="getRadarPoint(0).x" :cy="getRadarPoint(0).y" r="3.5" fill="#9D6638" />
                                <circle :cx="getRadarPoint(1).x" :cy="getRadarPoint(1).y" r="3.5" fill="#9D6638" />
                                <circle :cx="getRadarPoint(2).x" :cy="getRadarPoint(2).y" r="3.5" fill="#9D6638" />
                                <circle :cx="getRadarPoint(3).x" :cy="getRadarPoint(3).y" r="3.5" fill="#9D6638" />
                                <circle :cx="getRadarPoint(4).x" :cy="getRadarPoint(4).y" r="3.5" fill="#9D6638" />

                                {{-- Labels --}}
                                <text x="100" y="16" font-size="8" font-weight="bold" fill="#361C0A" text-anchor="middle">ORGANISASI</text>
                                <text x="178" y="48" font-size="8" font-weight="bold" fill="#361C0A" text-anchor="start">KEU-ADM</text>
                                <text x="150" y="142" font-size="8" font-weight="bold" fill="#361C0A" text-anchor="middle">HUMAS</text>
                                <text x="50" y="142" font-size="8" font-weight="bold" fill="#361C0A" text-anchor="middle">PRAMUKA</text>
                                <text x="22" y="48" font-size="8" font-weight="bold" fill="#361C0A" text-anchor="end">DIKLAT</text>
                            </svg>
                        </div>

                        {{-- Score Breakdown Table (Sesuai 100% dengan Kwarran Terpilih) --}}
                        <div class="mt-3 border border-[#DFCEB7] rounded-lg overflow-hidden text-xs">
                            <table class="w-full text-left">
                                <thead class="bg-[#9D6638] text-white font-bold">
                                    <tr>
                                        <th class="px-3 py-1.5 text-[11px]">BIDANG PENILAIAN</th>
                                        <th class="px-3 py-1.5 text-right text-[11px]">NILAI</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#DFCEB7] bg-white text-[11px]">
                                    <tr>
                                        <td class="px-3 py-1.5 text-[#361C0A] font-medium">1. Bidang Organisasi (10%)</td>
                                        <td class="px-3 py-1.5 text-right font-bold text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.organisasi : 8.80).toFixed(2)">8.80</td>
                                    </tr>
                                    <tr class="bg-[#F6F1E8]/50">
                                        <td class="px-3 py-1.5 text-[#361C0A] font-medium">2. Keu, Adm & Sarpras (25%)</td>
                                        <td class="px-3 py-1.5 text-right font-bold text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.keuangan : 22.50).toFixed(2)">22.50</td>
                                    </tr>
                                    <tr>
                                        <td class="px-3 py-1.5 text-[#361C0A] font-medium">3. Humas & Abdimas (20%)</td>
                                        <td class="px-3 py-1.5 text-right font-bold text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.humas : 14.80).toFixed(2)">14.80</td>
                                    </tr>
                                    <tr class="bg-[#F6F1E8]/50">
                                        <td class="px-3 py-1.5 text-[#361C0A] font-medium">4. Bina Muda & Pramuka (20%)</td>
                                        <td class="px-3 py-1.5 text-right font-bold text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.pramuka : 16.40).toFixed(2)">16.40</td>
                                    </tr>
                                    <tr>
                                        <td class="px-3 py-1.5 text-[#361C0A] font-medium">5. Diklat & Litbang (15%)</td>
                                        <td class="px-3 py-1.5 text-right font-bold text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.diklat : 12.75).toFixed(2)">12.75</td>
                                    </tr>
                                    <tr class="bg-[#EDE3D3] font-bold text-[#361C0A]">
                                        <td class="px-3 py-1.5">SKOR KUMULATIF AKHIR</td>
                                        <td class="px-3 py-1.5 text-right text-xs text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.total : 75.25).toFixed(2)">75.25</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        {{-- ========================================================================= --}}
        {{-- TAB 2: INPUT DATA EVIDEN (Entry Eviden) --}}
        {{-- ========================================================================= --}}
        <section x-show="activeNavTab === 'input_eviden'" class="space-y-4">

            {{-- 5 Category Pills (Warna Coklat #9D6638) --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
                <template x-for="cat in categories" :key="cat.id">
                    <button type="button" 
                            @click="activeCategory = cat.id"
                            :class="activeCategory === cat.id ? 'bg-[#9D6638] text-white shadow-xs border-[#865127]' : 'bg-white text-[#6B4E38] hover:bg-[#F6F1E8] border-[#DFCEB7]'"
                            class="p-2.5 sm:p-3 rounded-xl border text-left transition cursor-pointer flex flex-col justify-between min-h-[58px]">
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-xs font-bold leading-tight" x-text="cat.name"></span>
                            <span class="text-[10px] font-black px-1.5 py-0.5 rounded-md" 
                                  :class="activeCategory === cat.id ? 'bg-white/20 text-white' : 'bg-[#EDE3D3] text-[#6B4E38]'" 
                                  x-text="cat.weight_label"></span>
                        </div>
                        <span class="text-[10px] opacity-80 mt-1" x-text="cat.count + ' Indikator'"></span>
                    </button>
                </template>
            </div>

            {{-- Filter & Count Bar --}}
            <div class="flex flex-wrap items-center justify-between gap-2.5 text-xs">
                <div class="flex items-center gap-1.5">
                    <span class="px-2.5 py-1 rounded-lg bg-[#9D6638] text-white font-bold text-xs">Semua (25)</span>
                    <span class="px-2.5 py-1 rounded-lg bg-white text-[#6B4E38] border border-[#DFCEB7] font-medium text-xs">Terisi (21)</span>
                    <span class="px-2.5 py-1 rounded-lg bg-white text-[#6B4E38] border border-[#DFCEB7] font-medium text-xs">Belum (2)</span>
                    <span class="px-2.5 py-1 rounded-lg bg-white text-[#6B4E38] border border-[#DFCEB7] font-medium text-xs">Revisi (2)</span>
                </div>
                <div class="text-[#7A6455] text-xs font-medium">
                    Menampilkan 25 Indikator Evaluasi Aktif
                </div>
            </div>

            {{-- Master Indicator List with Interactive Accordion & Detail Editor --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                
                {{-- Left Side: Indicators List (Accordion / Selectable) --}}
                <div class="lg:col-span-5 space-y-2.5 max-h-[700px] overflow-y-auto pr-1">
                    <template x-for="item in currentIndicators" :key="item.no">
                        <div @click="selectedIndicator = item"
                             :class="selectedIndicator.no === item.no ? 'border-[#9D6638] ring-2 ring-[#9D6638]/20 bg-white' : 'border-[#DFCEB7] bg-white hover:border-[#9D6638]/50'"
                             class="p-3 rounded-xl border transition shadow-2xs cursor-pointer">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-md bg-[#EDE3D3] text-[#6B4E38] text-[11px] font-bold flex items-center justify-center shrink-0" x-text="item.code"></span>
                                    <h4 class="text-xs font-bold text-[#361C0A]" x-text="item.name"></h4>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0" :class="item.status_class" x-text="item.status_label"></span>
                            </div>
                            <p class="text-[11px] text-[#7A6455] mt-1 line-clamp-1" x-text="item.eviden"></p>
                            <div class="mt-2 pt-1.5 border-t border-[#DFCEB7]/60 flex items-center justify-between text-[10px] text-[#7A6455]">
                                <span>Bobot: <strong class="text-[#361C0A]" x-text="item.bobot + ' Poin'"></strong></span>
                                <span class="text-emerald-700 font-bold" x-text="'Volume: ' + item.volume + '/' + item.target_min"></span>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Right Side: Active Indicator Form & Evaluator View (Card Coklat Header) --}}
                <div class="lg:col-span-7 bg-white rounded-xl border border-[#DFCEB7] shadow-2xs overflow-hidden">
                    
                    {{-- Header Card Coklat --}}
                    <div class="bg-[#9D6638] text-white p-3.5 sm:p-4 border-b border-[#865127]">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-[#FFD8B3]">INSTRUMEN UTAMA EVALUASI</span>
                                <h3 class="text-sm sm:text-base font-black tracking-tight mt-0.5" x-text="selectedIndicator.full_name ?? selectedIndicator.name"></h3>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="px-2 py-0.5 rounded-md bg-white/10 text-amber-200 border border-white/20 text-[11px] font-bold" x-text="'Bobot: ' + selectedIndicator.bobot + ' Poin'"></span>
                                <span class="px-2 py-0.5 rounded-md bg-[#E2F0D9] text-[#2D6A2E] text-[11px] font-bold" x-text="selectedIndicator.status_label"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Form Body --}}
                    <div class="p-4 sm:p-5 space-y-4">
                        
                        {{-- Rule standard alert --}}
                        <div class="p-3 rounded-lg bg-[#F6F1E8] border border-[#DFCEB7] text-xs text-[#6B4E38] space-y-1">
                            <div class="font-bold text-[#361C0A] flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#9D6638]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Ketentuan Eviden Standar SAURAN 2026:</span>
                            </div>
                            <p class="leading-relaxed text-[11px]" x-text="selectedIndicator.standard_rule ?? 'Meliputi berkas fisik terverifikasi, dokumen PDF sah bertanda tangan, dan tautan Google Drive resmi.'"></p>
                        </div>

                        {{-- Volume counter --}}
                        <div>
                            <label class="block text-xs font-bold text-[#361C0A] mb-1">Volume / Frekuensi Pelaksanaan</label>
                            <div class="flex items-center gap-3">
                                <div class="inline-flex items-center border border-[#DFCEB7] rounded-lg bg-[#F6F1E8] overflow-hidden">
                                    <button type="button" @click="if(selectedIndicator.volume > 0) selectedIndicator.volume -= 5" class="px-2.5 py-1.5 text-stone-600 hover:bg-[#DFCEB7] font-bold cursor-pointer">-</button>
                                    <input type="number" x-model.number="selectedIndicator.volume" class="w-16 text-center text-xs font-black bg-white py-1.5 focus:outline-none">
                                    <button type="button" @click="selectedIndicator.volume += 5" class="px-2.5 py-1.5 text-stone-600 hover:bg-[#DFCEB7] font-bold cursor-pointer">+</button>
                                </div>
                                <div class="text-xs">
                                    <span class="text-[#7A6455]">Target Min: <strong class="text-[#361C0A]" x-text="selectedIndicator.target_min">80</strong></span>
                                    <span class="ml-2 px-2 py-0.5 rounded-md font-bold bg-[#E2F0D9] text-[#2D6A2E] text-[10px]">Tingkat Pemenuhan: <span x-text="Math.round((selectedIndicator.volume / (selectedIndicator.target_min || 1)) * 100) + '%'"></span></span>
                                </div>
                            </div>
                        </div>

                        {{-- Google Drive URL --}}
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-xs font-bold text-[#361C0A]">Tautan Dokumen Pendukung (Google Drive / Cloud Folder)</label>
                                <span class="text-[10px] text-emerald-700 font-bold" x-text="selectedIndicator.drive_permission ?? 'Izin: Terbuka (Viewer)'"></span>
                            </div>
                            <div class="flex gap-2">
                                <input type="url" 
                                       x-model="selectedIndicator.drive_url"
                                       placeholder="https://drive.google.com/drive/folders/..." 
                                       class="flex-grow text-xs bg-[#F6F1E8] border border-[#DFCEB7] rounded-lg px-3 py-2 text-[#361C0A] placeholder-stone-400 focus:outline-none focus:bg-white focus:border-[#9D6638]">
                                <a :href="selectedIndicator.drive_url || '#'" 
                                   target="_blank"
                                   class="px-3 py-2 rounded-lg bg-[#EDE3D3] hover:bg-[#DFCEB7] text-[#6B4E38] font-bold text-xs transition flex items-center gap-1 shrink-0">
                                    <span>Buka Tautan</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                        </div>

                        {{-- Notes textarea --}}
                        <div>
                            <label class="block text-xs font-bold text-[#361C0A] mb-1">Keterangan & Catatan Pengantar Ranting</label>
                            <textarea rows="3" 
                                      x-model="selectedIndicator.notes"
                                      placeholder="Uraikan rincian nomor surat, dokumen pendukung, dan kelengkapan berkas..."
                                      class="w-full text-xs bg-[#F6F1E8] border border-[#DFCEB7] rounded-lg p-2.5 text-[#361C0A] placeholder-stone-400 focus:outline-none focus:bg-white focus:border-[#9D6638]"></textarea>
                        </div>

                        {{-- Evaluator Result Box (Matching screenshot 1 & live system) --}}
                        <div class="p-3.5 rounded-xl border border-amber-200 bg-amber-50/60 space-y-2.5">
                            <div class="flex items-center justify-between text-xs font-bold border-b border-amber-200/80 pb-1.5">
                                <span class="text-amber-900 uppercase flex items-center gap-1.5 text-[11px]">
                                    <svg class="w-3.5 h-3.5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <span>HASIL EVALUASI & CATATAN TIM ASESOR KWARCAB</span>
                                </span>
                                <span class="text-[10px] text-amber-800" x-text="selectedIndicator.evaluator ? selectedIndicator.evaluator.validator : 'Divalidasi oleh: Tim Asesor Kwarcab'"></span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                                <div class="p-2 rounded-lg bg-white border border-amber-200">
                                    <div class="text-[10px] text-stone-500 uppercase">Volume Diakui Asesor</div>
                                    <div class="font-bold text-[#361C0A] text-xs" x-text="selectedIndicator.evaluator ? selectedIndicator.evaluator.volume_diakui : '95 dari 100 diajukan'"></div>
                                </div>
                                <div class="p-2 rounded-lg bg-white border border-amber-200">
                                    <div class="text-[10px] text-stone-500 uppercase">Skor Poin Final</div>
                                    <div class="font-black text-[#9D6638] text-xs" x-text="selectedIndicator.evaluator ? selectedIndicator.evaluator.skor_final : '47.5 / 50 Poin'"></div>
                                </div>
                                <div class="p-2 rounded-lg bg-white border border-amber-200">
                                    <div class="text-[10px] text-stone-500 uppercase">Status Pengesahan</div>
                                    <div class="font-bold text-emerald-700 text-xs" x-text="selectedIndicator.evaluator ? selectedIndicator.evaluator.status_pengesahan : 'Sah Berita Acara'"></div>
                                </div>
                            </div>
                            <div class="text-[11px] text-stone-600 bg-white p-2.5 rounded-lg border border-amber-200" x-text="selectedIndicator.evaluator ? selectedIndicator.evaluator.review : 'Format berkas lengkap dan teratur. Nilai telah dikalibrasi sesuai bukti fisik riil.'"></div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="pt-1 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <button type="button" 
                                        @click="saveIndicator()" 
                                        class="px-4 py-2 rounded-lg bg-[#9D6638] hover:bg-[#865127] text-white font-bold text-xs transition shadow-2xs cursor-pointer flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                    <span>Simpan Perubahan</span>
                                </button>
                                <button type="button" 
                                        @click="showNotificationToast('Tautan Google Drive berhasil diuji & valid!')"
                                        class="px-3 py-2 rounded-lg bg-[#EDE3D3] hover:bg-[#DFCEB7] text-[#6B4E38] font-bold text-xs transition cursor-pointer">
                                    Uji Tautan Drive
                                </button>
                            </div>
                            <button type="button" 
                                    @click="selectNextIndicator()"
                                    class="text-xs font-bold text-[#9D6638] hover:text-[#7A481E] flex items-center gap-1 cursor-pointer">
                                <span>Lanjut ke Butir Berikutnya</span>
                                <span>&rarr;</span>
                            </button>
                        </div>

                    </div>
                </div>

            </div>

        </section>

        {{-- ========================================================================= --}}
        {{-- TAB 3: VERIFIKASI ASESOR --}}
        {{-- ========================================================================= --}}
        <section x-show="activeNavTab === 'verifikasi'" class="space-y-4">
            
            <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-[#DFCEB7] shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div>
                    <h3 class="text-xs sm:text-sm font-black text-[#361C0A] uppercase tracking-wide">LEMBAR VERIFIKASI TIM ASESOR</h3>
                    <p class="text-[11px] text-[#7A6455]">Validasi bukti eviden fisik & digital Kwartir Ranting untuk penetapan skor akhir sidang pleno.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-md bg-[#E2F0D9] text-[#2D6A2E] text-[11px] font-bold">Mode Verifikasi Aktif</span>
                    <button type="button" @click="saveAsesorVerification()" class="px-3.5 py-1.5 bg-[#9D6638] hover:bg-[#865127] text-white rounded-lg text-xs font-bold transition shadow-2xs cursor-pointer">
                        Simpan Semua Nilai Asesor
                    </button>
                </div>
            </div>

            {{-- Bidang Selector for Verification --}}
            <div class="flex overflow-x-auto gap-2 pb-1 no-scrollbar">
                <template x-for="cat in categories" :key="cat.id">
                    <button type="button" 
                            @click="activeCategory = cat.id"
                            :class="activeCategory === cat.id ? 'bg-[#9D6638] text-white' : 'bg-white text-[#6B4E38] border border-[#DFCEB7]'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap transition cursor-pointer">
                        <span x-text="cat.name"></span>
                        <span class="ml-1 opacity-75" x-text="'(' + cat.weight_label + ')'"></span>
                    </button>
                </template>
            </div>

            {{-- Verification Table per Indicator --}}
            <div class="bg-white rounded-xl border border-[#DFCEB7] shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#9D6638] text-white font-bold">
                            <tr>
                                <th class="px-4 py-3 w-12 text-center">#</th>
                                <th class="px-4 py-3">INDIKATOR PENILAIAN</th>
                                <th class="px-4 py-3">EVIDEN RANTING</th>
                                <th class="px-4 py-3 w-28 text-center">VOL. AJUAN</th>
                                <th class="px-4 py-3 w-32 text-center">VOL. ASESOR</th>
                                <th class="px-4 py-3 w-56">CATATAN ASESOR</th>
                                <th class="px-4 py-3 w-28 text-center">STATUS</th>
                                <th class="px-4 py-3 w-24 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DFCEB7]">
                            <template x-for="(item, idx) in currentIndicators" :key="item.no">
                                <tr class="hover:bg-[#F6F1E8]/50 transition">
                                    <td class="px-4 py-3 text-center font-bold text-[#6B4E38]" x-text="item.no"></td>
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-[#361C0A]" x-text="item.name"></div>
                                        <div class="text-[10px] text-[#7A6455]" x-text="'Bobot: ' + item.bobot + ' Poin'"></div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="line-clamp-1 text-[#361C0A]" x-text="item.eviden"></div>
                                        <a :href="item.drive_url || '#'" target="_blank" class="text-[10px] text-[#9D6638] font-bold hover:underline flex items-center gap-1 mt-0.5">
                                            <span>Lihat Drive</span>
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-[#361C0A]" x-text="item.volume"></td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="number" 
                                               x-model.number="item.evaluator ? item.evaluator.vol_asesor : item.volume"
                                               class="w-20 text-center text-xs font-bold p-1.5 border border-[#DFCEB7] rounded-lg bg-white focus:outline-none focus:border-[#9D6638]">
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text" 
                                               placeholder="Catatan validasi..."
                                               x-model="item.evaluator ? item.evaluator.review : item.notes"
                                               class="w-full text-xs p-1.5 border border-[#DFCEB7] rounded-lg bg-white focus:outline-none focus:border-[#9D6638]">
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" :class="item.status_class" x-text="item.status_label"></span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <button type="button" 
                                                @click="saveAsesorVerification(item)"
                                                class="px-2.5 py-1 rounded-lg bg-[#9D6638] text-white font-bold text-[11px] hover:bg-[#865127] transition cursor-pointer">
                                            Sah
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

        </section>

        {{-- ========================================================================= --}}
        {{-- TAB 4: MASTER DATA APLIKASI (Matching live system database) --}}
        {{-- ========================================================================= --}}
        <section x-show="activeNavTab === 'master_data'" class="space-y-4">

            <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-[#DFCEB7] shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-xs sm:text-sm font-black text-[#361C0A] uppercase tracking-wide">MASTER DATA APLIKASI SAURAN</h3>
                    <p class="text-[11px] text-[#7A6455]">Kelola data acuan instrumen, bidang penilaian, penugasan wilayah asesor, dan konfigurasi sistem.</p>
                </div>
                
                {{-- Master Sub Tabs --}}
                <div class="inline-flex p-0.5 bg-[#EDE3D3] rounded-lg border border-[#DFCEB7] text-xs font-bold gap-1">
                    <button type="button" 
                            @click="masterSubTab = 'bidang'"
                            :class="masterSubTab === 'bidang' ? 'bg-[#9D6638] text-white shadow-xs' : 'text-[#6B4E38] hover:text-[#361C0A]'"
                            class="px-2.5 py-1 rounded-md transition cursor-pointer text-xs">
                        BIDANG
                    </button>
                    <button type="button" 
                            @click="masterSubTab = 'indikator'"
                            :class="masterSubTab === 'indikator' ? 'bg-[#9D6638] text-white shadow-xs' : 'text-[#6B4E38] hover:text-[#361C0A]'"
                            class="px-2.5 py-1 rounded-md transition cursor-pointer text-xs">
                        INDIKATOR (117)
                    </button>
                    <button type="button" 
                            @click="masterSubTab = 'asesor'"
                            :class="masterSubTab === 'asesor' ? 'bg-[#9D6638] text-white shadow-xs' : 'text-[#6B4E38] hover:text-[#361C0A]'"
                            class="px-2.5 py-1 rounded-md transition cursor-pointer text-xs">
                        ASESOR (10)
                    </button>
                    <button type="button" 
                            @click="masterSubTab = 'config'"
                            :class="masterSubTab === 'config' ? 'bg-[#9D6638] text-white shadow-xs' : 'text-[#6B4E38] hover:text-[#361C0A]'"
                            class="px-2.5 py-1 rounded-md transition cursor-pointer text-xs">
                        CONFIG
                    </button>
                </div>
            </div>

            {{-- 1. Sub-Tab BIDANG --}}
            <div x-show="masterSubTab === 'bidang'" class="bg-white rounded-xl border border-[#DFCEB7] shadow-2xs overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#9D6638] text-white font-bold">
                        <tr>
                            <th class="px-6 py-3 w-16 text-center">#</th>
                            <th class="px-6 py-3">NAMA BIDANG</th>
                            <th class="px-6 py-3">KODE BIDANG</th>
                            <th class="px-6 py-3 text-center">BOBOT (%)</th>
                            <th class="px-6 py-3 text-center">URUTAN</th>
                            <th class="px-6 py-3 text-center w-28">PROSES</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#DFCEB7]">
                        @foreach($masterData['bidangs'] as $b)
                            <tr class="hover:bg-[#F6F1E8]/50 transition">
                                <td class="px-6 py-3.5 text-center font-bold text-[#6B4E38]">{{ $b['id'] }}</td>
                                <td class="px-6 py-3.5 font-bold text-[#361C0A]">{{ $b['name'] }}</td>
                                <td class="px-6 py-3.5 font-mono text-[#9D6638] font-bold">{{ $b['code'] }}</td>
                                <td class="px-6 py-3.5 text-center font-bold text-[#361C0A]">{{ $b['bobot'] }}%</td>
                                <td class="px-6 py-3.5 text-center text-[#6B4E38]">{{ $b['order'] }}</td>
                                <td class="px-6 py-3.5 text-center">
                                    <button type="button" 
                                            @click="showNotificationToast('Data bidang {{ $b['code'] }} siap diperbarui')"
                                            class="px-3.5 py-1.5 rounded-full bg-[#EDE3D3] hover:bg-[#9D6638] hover:text-white text-[#6B4E38] font-bold text-[10px] transition cursor-pointer">
                                        Update
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- 2. Sub-Tab INDIKATOR --}}
            <div x-show="masterSubTab === 'indikator'" class="space-y-4">
                <div class="flex items-center justify-between text-xs">
                    <input type="text" 
                           x-model="masterIndikatorSearch"
                           placeholder="Cari indikator / eviden..." 
                           class="w-64 px-3.5 py-2 bg-white border border-[#DFCEB7] rounded-xl text-xs focus:outline-none focus:border-[#9D6638]">
                    <span class="text-[#7A6455]">Total: <strong>117 Indikator</strong> terdaftar</span>
                </div>

                <div class="bg-white rounded-2xl border border-[#DFCEB7] shadow-xs overflow-hidden max-h-[640px] overflow-y-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#9D6638] text-white font-bold sticky top-0 z-10">
                            <tr>
                                <th class="px-5 py-3 w-16 text-center">#</th>
                                <th class="px-5 py-3 w-56">BIDANG</th>
                                <th class="px-5 py-3">INDIKATOR PENILAIAN</th>
                                <th class="px-5 py-3">EVIDEN BUKTI</th>
                                <th class="px-5 py-3 text-center w-24">BOBOT</th>
                                <th class="px-5 py-3 text-center w-24">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DFCEB7]">
                            <template x-for="item in filteredMasterIndikators" :key="item.id">
                                <tr class="hover:bg-[#F6F1E8]/50 transition">
                                    <td class="px-5 py-3 text-center font-bold text-[#6B4E38]" x-text="item.id"></td>
                                    <td class="px-5 py-3 font-semibold text-[#6B4E38]" x-text="item.bidang"></td>
                                    <td class="px-5 py-3 font-bold text-[#361C0A]" x-text="item.indikator"></td>
                                    <td class="px-5 py-3 text-[#7A6455]" x-text="item.eviden"></td>
                                    <td class="px-5 py-3 text-center font-black text-[#9D6638]" x-text="item.bobot"></td>
                                    <td class="px-5 py-3 text-center">
                                        <button type="button" 
                                                @click="showNotificationToast('Edit indikator #' + item.id)"
                                                class="px-3 py-1 rounded-full bg-[#EDE3D3] hover:bg-[#9D6638] hover:text-white text-[#6B4E38] font-bold text-[10px] transition cursor-pointer">
                                            Update
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 3. Sub-Tab ASESOR (10 Territory & 5 Komisi Inti) --}}
            <div x-show="masterSubTab === 'asesor'" class="space-y-6">
                
                {{-- 10 Territory Table --}}
                <div class="bg-white rounded-2xl border border-[#DFCEB7] shadow-xs overflow-hidden">
                    <div class="p-4 bg-[#EDE3D3] border-b border-[#DFCEB7] text-xs font-bold text-[#361C0A]">
                        DAFTAR 10 WILAYAH PENUGASAN TIM PENILAI / ASESOR KWARCAB (40 KWARRAN)
                    </div>
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#9D6638] text-white font-bold">
                            <tr>
                                <th class="px-6 py-3 w-16 text-center">#</th>
                                <th class="px-6 py-3 w-40">NAMA TIM</th>
                                <th class="px-6 py-3 w-48">WILAYAH TUGAS</th>
                                <th class="px-6 py-3">KWARTIR RANTING BINAAN</th>
                                <th class="px-6 py-3 text-center w-28">PROSES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DFCEB7]">
                            @foreach($masterData['asesors'] as $a)
                                <tr class="hover:bg-[#F6F1E8]/50 transition">
                                    <td class="px-6 py-3.5 text-center font-bold text-[#6B4E38]">{{ $a['id'] }}</td>
                                    <td class="px-6 py-3.5 font-bold text-[#361C0A]">{{ $a['name'] }}</td>
                                    <td class="px-6 py-3.5 text-[#6B4E38] font-medium">{{ $a['wilayah'] }}</td>
                                    <td class="px-6 py-3.5 text-[#361C0A] font-semibold">{{ $a['kwarrans'] }}</td>
                                    <td class="px-6 py-3.5 text-center">
                                        <button type="button" 
                                                @click="showNotificationToast('Pengaturan wilayah tugas {{ $a['name'] }}')"
                                                class="px-3.5 py-1.5 rounded-full bg-[#EDE3D3] hover:bg-[#9D6638] hover:text-white text-[#6B4E38] font-bold text-[10px] transition cursor-pointer">
                                            Update
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- 5 Komisi Inti Table --}}
                <div class="bg-white rounded-2xl border border-[#DFCEB7] shadow-xs overflow-hidden">
                    <div class="p-4 bg-[#EDE3D3] border-b border-[#DFCEB7] text-xs font-bold text-[#361C0A]">
                        PIMPINAN & KOMISI EVALUASI KWARCAB BOGOR
                    </div>
                    <div class="p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($masterData['komisi'] as $km)
                            <div class="p-4 rounded-xl border border-[#DFCEB7] bg-[#F6F1E8]/50 space-y-2">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-[#9D6638] text-white flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ substr($km['name'], 0, 1) }}
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold text-[#361C0A] leading-tight">{{ $km['name'] }}</h4>
                                        <p class="text-[10px] text-[#9D6638] font-semibold">{{ $km['jabatan'] }}</p>
                                    </div>
                                </div>
                                <p class="text-[11px] text-[#7A6455] leading-relaxed">{{ $km['tugas'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- 4. Sub-Tab CONFIG --}}
            <div x-show="masterSubTab === 'config'" class="bg-white rounded-2xl border border-[#DFCEB7] shadow-xs overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#9D6638] text-white font-bold">
                        <tr>
                            <th class="px-6 py-3 w-16 text-center">#</th>
                            <th class="px-6 py-3">KODE KONFIG</th>
                            <th class="px-6 py-3">NAMA KONFIGURASI</th>
                            <th class="px-6 py-3 text-center">NILAI</th>
                            <th class="px-6 py-3">STATUS</th>
                            <th class="px-6 py-3 text-center w-28">PROSES</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#DFCEB7]">
                        @foreach($masterData['configs'] as $cfg)
                            <tr class="hover:bg-[#F6F1E8]/50 transition">
                                <td class="px-6 py-3.5 text-center font-bold text-[#6B4E38]">{{ $cfg['id'] }}</td>
                                <td class="px-6 py-3.5 font-mono text-[#9D6638] font-bold">{{ $cfg['code'] }}</td>
                                <td class="px-6 py-3.5 font-bold text-[#361C0A]">{{ $cfg['name'] }}</td>
                                <td class="px-6 py-3.5 text-center font-black text-[#361C0A]">{{ $cfg['value'] }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full font-bold bg-[#E2F0D9] text-[#2D6A2E] text-[10px]">{{ $cfg['status'] }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    <button type="button" 
                                            @click="showNotificationToast('Konfigurasi {{ $cfg['code'] }} diperbarui')"
                                            class="px-3.5 py-1.5 rounded-full bg-[#EDE3D3] hover:bg-[#9D6638] hover:text-white text-[#6B4E38] font-bold text-[10px] transition cursor-pointer">
                                        Update
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </section>

        {{-- ========================================================================= --}}
        {{-- TAB 5: REKAPITULASI NILAI & PERINGKAT --}}
        {{-- ========================================================================= --}}
        <section x-show="activeNavTab === 'rekapitulasi'" class="space-y-4">

            {{-- Top 3 Kwarran Tergiat (Simpel, Ringkas, Card Coklat #9D6638) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                
                {{-- #2 Madya --}}
                <div class="bg-[#9D6638] text-white p-3.5 sm:p-4 rounded-xl border border-[#865127] shadow-2xs flex flex-col justify-between order-2 md:order-1 cursor-pointer hover:border-white/40 transition"
                     @click="onKwarranChange('{{ $top3['rank2']['name'] ?? 'Kwarran Babakan Madang' }}')">
                    <div>
                        <div class="flex items-center justify-between text-xs font-bold text-[#FFD8B3] mb-1.5">
                            <span class="text-[11px]">{{ $top3['rank2']['title'] ?? '#2 MADYA' }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-white/20 text-white text-[10px]">{{ $top3['rank2']['wilayah'] ?? 'Wilayah V' }}</span>
                        </div>
                        <h4 class="text-base sm:text-lg font-black text-white tracking-tight">{{ $top3['rank2']['name'] ?? 'Kwarran Babakan Madang' }}</h4>
                        <p class="text-[11px] text-[#FFD8B3] mt-0.5">{{ $top3['rank2']['gudep_info'] ?? 'Gudep Terakreditasi: 38 Sekolah' }}</p>
                    </div>
                    <div class="mt-3 pt-2 border-t border-white/20 flex items-baseline justify-between">
                        <span class="text-2xl font-black text-white">{{ $top3['rank2']['score'] ?? '75.25' }}</span>
                        <span class="px-2 py-0.5 rounded-md font-bold bg-[#E2F0D9] text-[#2D6A2E] text-xs">{{ $top3['rank2']['predikat'] ?? 'Tergiat Madya (A)' }}</span>
                    </div>
                </div>

                {{-- #1 Tergiat Utama --}}
                <div class="bg-[#865127] text-white p-3.5 sm:p-4 rounded-xl border-2 border-amber-300 shadow-xs flex flex-col justify-between order-1 md:order-2 cursor-pointer hover:border-amber-200 transition"
                     @click="onKwarranChange('{{ $top3['rank1']['name'] ?? 'Kwarran Rumpin' }}')">
                    <div>
                        <div class="flex items-center justify-between text-xs font-black text-amber-300 mb-1.5">
                            <span class="flex items-center gap-1.5 text-[11px]">
                                <svg class="w-3.5 h-3.5 text-amber-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>{{ $top3['rank1']['title'] ?? 'TERGIAT UTAMA' }}</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-amber-300/30 text-amber-200 text-[10px] font-bold">{{ $top3['rank1']['wilayah'] ?? 'Wilayah I' }}</span>
                        </div>
                        <h4 class="text-base sm:text-xl font-black text-white tracking-tight">{{ $top3['rank1']['name'] ?? 'Kwarran Rumpin' }}</h4>
                        <p class="text-[11px] text-amber-200/90 mt-0.5">{{ $top3['rank1']['gudep_info'] ?? 'Piala Bergilir Ka Kwarcab • 42 Gudep' }}</p>
                    </div>
                    <div class="mt-3 pt-2 border-t border-amber-300/30 flex items-baseline justify-between">
                        <span class="text-2xl font-black text-amber-300">{{ $top3['rank1']['score'] ?? '84.70' }}</span>
                        <span class="px-2.5 py-0.5 rounded-md font-black bg-emerald-400 text-slate-900 text-xs">{{ $top3['rank1']['predikat'] ?? 'Tergiat Utama (A)' }}</span>
                    </div>
                </div>

                {{-- #3 Pratama --}}
                <div class="bg-[#9D6638] text-white p-3.5 sm:p-4 rounded-xl border border-[#865127] shadow-2xs flex flex-col justify-between order-3 cursor-pointer hover:border-white/40 transition"
                     @click="onKwarranChange('{{ $top3['rank3']['name'] ?? 'Kwarran Ciawi' }}')">
                    <div>
                        <div class="flex items-center justify-between text-xs font-bold text-[#FFD8B3] mb-1.5">
                            <span class="text-[11px]">{{ $top3['rank3']['title'] ?? '#3 PRATAMA' }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-white/20 text-white text-[10px]">{{ $top3['rank3']['wilayah'] ?? 'Wilayah III' }}</span>
                        </div>
                        <h4 class="text-base sm:text-lg font-black text-white tracking-tight">{{ $top3['rank3']['name'] ?? 'Kwarran Ciawi' }}</h4>
                        <p class="text-[11px] text-[#FFD8B3] mt-0.5">{{ $top3['rank3']['gudep_info'] ?? 'Gudep Terakreditasi: 35 Sekolah' }}</p>
                    </div>
                    <div class="mt-3 pt-2 border-t border-white/20 flex items-baseline justify-between">
                        <span class="text-2xl font-black text-white">{{ $top3['rank3']['score'] ?? '71.70' }}</span>
                        <span class="px-2 py-0.5 rounded-md font-bold bg-[#E2F0D9] text-[#2D6A2E] text-xs">{{ $top3['rank3']['predikat'] ?? 'Tergiat Pratama (A)' }}</span>
                    </div>
                </div>

            </div>

            {{-- Rekapitulasi Header Info --}}
            <div class="bg-white p-3 sm:p-3.5 rounded-xl border border-[#DFCEB7] shadow-2xs flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="font-bold text-[#361C0A] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Top 3 Kwarran Tergiat & Analisis Radar Profil Kwarran se-Kabupaten Bogor</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" 
                            @click="exportCsv()" 
                            class="px-3 py-1.5 rounded-lg bg-[#EDE3D3] hover:bg-[#DFCEB7] text-[#6B4E38] font-bold text-xs transition cursor-pointer flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Unduh Excel (CSV)</span>
                    </button>
                    <button type="button" 
                            @click="window.print()" 
                            class="px-3.5 py-1.5 rounded-lg bg-[#9D6638] hover:bg-[#865127] text-white font-bold text-xs transition shadow-xs cursor-pointer flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Rekapitulasi</span>
                    </button>
                </div>
            </div>

            {{-- Full 40 Kwarran Leaderboard Table --}}
            <div class="bg-white rounded-2xl border border-[#DFCEB7] shadow-xs overflow-hidden">
                <div class="p-4 bg-[#EDE3D3] border-b border-[#DFCEB7] flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="font-black text-[#361C0A] uppercase tracking-wide">Matriks Perolehan Skor & Predikat Kwartir Ranting</span>
                        <span class="px-2 py-0.5 rounded-md bg-[#9D6638] text-white font-bold text-[10px]">Tahun 2026</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="text" 
                               x-model="rekapSearch"
                               placeholder="Cari Kwarran..." 
                               class="px-3 py-1 bg-white border border-[#DFCEB7] rounded-lg text-xs focus:outline-none focus:border-[#9D6638]">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#9D6638] text-white font-bold">
                            <tr>
                                <th class="px-4 py-3 w-14 text-center">RANK</th>
                                <th class="px-4 py-3">KWARTIR RANTING</th>
                                <th class="px-4 py-3">WILAYAH</th>
                                <th class="px-4 py-3 text-right">ORGANISASI (10%)</th>
                                <th class="px-4 py-3 text-right">KEU-ADM (25%)</th>
                                <th class="px-4 py-3 text-right">HUMAS (20%)</th>
                                <th class="px-4 py-3 text-right">PRAMUKA (20%)</th>
                                <th class="px-4 py-3 text-right">DIKLAT (15%)</th>
                                <th class="px-4 py-3 text-right">SKOR TOTAL</th>
                                <th class="px-4 py-3 text-center">PREDIKAT</th>
                                <th class="px-4 py-3 text-center w-20">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DFCEB7]">
                            <template x-for="item in filteredLeaderboard" :key="item.name">
                                <tr class="hover:bg-[#F6F1E8]/60 transition">
                                    <td class="px-4 py-3 text-center">
                                        <span class="w-6 h-6 rounded-md inline-flex items-center justify-center font-black text-xs"
                                              :class="item.rank === 1 ? 'bg-amber-300 text-amber-900 font-black' : (item.rank === 2 ? 'bg-stone-200 text-stone-800' : (item.rank === 3 ? 'bg-amber-100 text-amber-800' : 'bg-[#EDE3D3] text-[#6B4E38]'))"
                                              x-text="item.rank"></span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-[#361C0A]" x-text="item.name"></div>
                                        <div class="text-[10px] text-[#7A6455]" x-text="item.gudep_info"></div>
                                    </td>
                                    <td class="px-4 py-3 text-[#6B4E38]" x-text="item.wilayah"></td>
                                    <td class="px-4 py-3 text-right font-medium text-[#361C0A]" x-text="(item.scores ? item.scores.organisasi : item.organisasi).toFixed(2)"></td>
                                    <td class="px-4 py-3 text-right font-medium text-[#361C0A]" x-text="(item.scores ? item.scores.keuangan : item.keuangan).toFixed(2)"></td>
                                    <td class="px-4 py-3 text-right font-medium text-[#361C0A]" x-text="(item.scores ? item.scores.humas : item.humas).toFixed(2)"></td>
                                    <td class="px-4 py-3 text-right font-medium text-[#361C0A]" x-text="(item.scores ? item.scores.pramuka : item.pramuka).toFixed(2)"></td>
                                    <td class="px-4 py-3 text-right font-medium text-[#361C0A]" x-text="(item.scores ? item.scores.diklat : item.diklat).toFixed(2)"></td>
                                    <td class="px-4 py-3 text-right font-black text-[#9D6638] text-sm" x-text="(item.scores ? item.scores.total : item.skor_total).toFixed(2)"></td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border" :class="item.badge_class" x-text="item.predikat"></span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <button type="button" 
                                                @click="onKwarranChange(item.name); setNavTab('input_eviden')"
                                                class="p-1.5 rounded-lg bg-[#EDE3D3] hover:bg-[#9D6638] hover:text-white text-[#6B4E38] transition cursor-pointer"
                                                title="Lihat Detail Eviden">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

        </section>

    </main>

    {{-- ========================================================================= --}}
    {{-- FOOTER (Warna Coklat #9D6638 persis public page) --}}
    {{-- ========================================================================= --}}
    <footer class="bg-[#9D6638] border-t border-[#865127] py-6 text-white text-xs mt-12 no-print">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo_sauran.png') }}" class="w-6 h-6 object-contain" alt="Logo">
                <span class="font-bold">Kwartir Cabang Gerakan Pramuka Kabupaten Bogor</span>
            </div>
            <p class="text-[#FFD8B3] text-center sm:text-right">&copy; 2026 Bidang Komunikasi, Media dan Teknologi Informasi | Sistem SAURAN PH-2530</p>
        </div>
    </footer>

    {{-- ========================================================================= --}}
    {{-- ALPINE.JS APP LOGIC (100% Dynamic & Sesuai Data Kwarran) --}}
    {{-- ========================================================================= --}}
    <script>
        function adminPortalApp() {
            const cfg = window.adminPortalConfig || {};
            return {
                activeNavTab: cfg.activeNavTab || 'input_eviden',
                activeCategory: 'organisasi',
                evidenceUrl: cfg.evidenceUrl || '/desk/eviden',
                categories: cfg.categories || [],
                allKwarrans: cfg.allKwarrans || [],
                activeKwarran: cfg.activeKwarran || {},
                selectedKwarranName: (cfg.activeKwarran && cfg.activeKwarran.name) || 'Kwarran Babakan Madang',
                indicatorsByCategory: cfg.indicatorsByCategory || {},
                indicators: cfg.indicators || [],
                selectedIndicator: (cfg.indicators && cfg.indicators[0]) || {},
                leaderboard: cfg.leaderboard || [],
                statCards: cfg.statCards || {},
                user: cfg.user || {},
                masterData: cfg.masterData || {},
                masterSubTab: 'bidang',
                dashboardMode: '2026_final',
                globalSearch: '',
                rekapSearch: '',
                masterIndikatorSearch: '',
                toast: { visible: false, message: '' },

                get currentIndicators() {
                    const list = this.indicatorsByCategory[this.activeCategory] || this.indicators || [];
                    if (!this.globalSearch) return list;
                    const q = this.globalSearch.toLowerCase();
                    return list.filter(item => 
                        (item.name && item.name.toLowerCase().includes(q)) ||
                        (item.eviden && item.eviden.toLowerCase().includes(q))
                    );
                },

                get filteredLeaderboard() {
                    if (!this.rekapSearch) return this.leaderboard;
                    const q = this.rekapSearch.toLowerCase();
                    return this.leaderboard.filter(item => 
                        item.name.toLowerCase().includes(q) || 
                        item.wilayah.toLowerCase().includes(q)
                    );
                },

                get filteredMasterIndikators() {
                    const list = this.masterData.indikators || [];
                    if (!this.masterIndikatorSearch) return list;
                    const q = this.masterIndikatorSearch.toLowerCase();
                    return list.filter(item => 
                        item.indikator.toLowerCase().includes(q) || 
                        item.bidang.toLowerCase().includes(q) || 
                        item.eviden.toLowerCase().includes(q)
                    );
                },

                get radarPoints() {
                    const scores = (this.activeKwarran && this.activeKwarran.radar_percents) || { organisasi: 88, keuangan: 90, humas: 74, pramuka: 82, diklat: 85 };
                    const pOrg = (scores.organisasi || 50) / 100;
                    const pKeu = (scores.keuangan || 50) / 100;
                    const pHum = (scores.humas || 50) / 100;
                    const pPram = (scores.pramuka || 50) / 100;
                    const pDik = (scores.diklat || 50) / 100;

                    const cx = 100, cy = 100, maxR = 75;
                    const toRad = Math.PI / 180;

                    const x1 = Math.round(cx + maxR * pOrg * Math.cos(-90 * toRad));
                    const y1 = Math.round(cy + maxR * pOrg * Math.sin(-90 * toRad));

                    const x2 = Math.round(cx + maxR * pKeu * Math.cos(-18 * toRad));
                    const y2 = Math.round(cy + maxR * pKeu * Math.sin(-18 * toRad));

                    const x3 = Math.round(cx + maxR * pHum * Math.cos(54 * toRad));
                    const y3 = Math.round(cy + maxR * pHum * Math.sin(54 * toRad));

                    const x4 = Math.round(cx + maxR * pPram * Math.cos(126 * toRad));
                    const y4 = Math.round(cy + maxR * pPram * Math.sin(126 * toRad));

                    const x5 = Math.round(cx + maxR * pDik * Math.cos(198 * toRad));
                    const y5 = Math.round(cy + maxR * pDik * Math.sin(198 * toRad));

                    return `${x1},${y1} ${x2},${y2} ${x3},${y3} ${x4},${y4} ${x5},${y5}`;
                },

                getRadarPoint(idx) {
                    const scores = (this.activeKwarran && this.activeKwarran.radar_percents) || { organisasi: 88, keuangan: 90, humas: 74, pramuka: 82, diklat: 85 };
                    const percents = [scores.organisasi, scores.keuangan, scores.humas, scores.pramuka, scores.diklat];
                    const angles = [-90, -18, 54, 126, 198];
                    const p = (percents[idx] || 50) / 100;
                    const cx = 100, cy = 100, maxR = 75;
                    const toRad = Math.PI / 180;
                    return {
                        x: Math.round(cx + maxR * p * Math.cos(angles[idx] * toRad)),
                        y: Math.round(cy + maxR * p * Math.sin(angles[idx] * toRad))
                    };
                },

                setNavTab(tab) {
                    this.activeNavTab = tab;
                    window.history.replaceState({}, '', '/admin/' + tab);
                },

                onKwarranChange(kwarranName) {
                    this.selectedKwarranName = kwarranName;
                    const found = this.leaderboard.find(k => k.name === kwarranName) || this.allKwarrans.find(k => k.name === kwarranName);
                    if (found) {
                        this.activeKwarran = Object.assign({}, found);
                    }
                    window.location.href = '/admin/' + this.activeNavTab + '?kwarran=' + encodeURIComponent(kwarranName);
                },

                selectNextIndicator() {
                    const currentList = this.currentIndicators;
                    const idx = currentList.findIndex(i => i.no === this.selectedIndicator.no);
                    if (idx !== -1 && idx < currentList.length - 1) {
                        this.selectedIndicator = currentList[idx + 1];
                    } else if (currentList.length > 0) {
                        this.selectedIndicator = currentList[0];
                    }
                },

                saveIndicator() {
                    if (!this.selectedIndicator) return;

                    const tokenEl = document.querySelector('meta[name="csrf-token"]');
                    const csrfToken = tokenEl ? tokenEl.getAttribute('content') : '';

                    const categoryMap = {
                        'organisasi': 'ORGANISASI',
                        'keuangan': 'KEU-ADM-SAR',
                        'humas': 'HUMAS-ABDIMAS',
                        'pramuka': 'PRAMUKA',
                        'diklat': 'DIKLAT'
                    };

                    const tabCode = categoryMap[this.activeCategory] || this.activeCategory;
                    const kwarranId = this.activeKwarran ? (this.activeKwarran.id_instansi || this.activeKwarran.id) : null;

                    if (!kwarranId) {
                        this.showNotificationToast('Silakan pilih Kwartir Ranting terlebih dahulu.');
                        return;
                    }

                    const indicatorId = this.selectedIndicator.id_indikator || this.selectedIndicator.no;
                    const vol = Math.max(0, Math.min(100, parseInt(this.selectedIndicator.volume) || 0));
                    const driveUrl = (this.selectedIndicator.drive_url || '').trim();
                    const notes = (this.selectedIndicator.notes || '').trim();

                    this.showNotificationToast('Menyimpan data eviden butir #' + (this.selectedIndicator.code || this.selectedIndicator.no) + '...');

                    fetch(this.evidenceUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            tab: tabCode,
                            indicator_id: indicatorId,
                            val_jum: vol,
                            val_url: driveUrl,
                            val_note: notes,
                            mode: 'mandiri',
                            kwarran_id: parseInt(kwarranId)
                        })
                    })
                    .then(async res => {
                        const data = await res.json().catch(() => null);
                        if (!res.ok || !data || !data.success) {
                            const firstError = data?.errors ? Object.values(data.errors).flat()[0] : null;
                            const errorDetail = data?.detail || data?.message || firstError || 'Gagal menyimpan ke basis data.';
                            this.showNotificationToast('Gagal: ' + errorDetail);
                            return;
                        }

                        this.selectedIndicator.volume = vol;
                        this.selectedIndicator.drive_url = driveUrl;
                        this.selectedIndicator.notes = notes;
                        const hasUrl = driveUrl !== '';
                        this.selectedIndicator.status = (vol > 0 && hasUrl) ? 'lengkap' : (vol > 0 ? 'sebagian' : 'belum');
                        this.selectedIndicator.status_label = (vol > 0 && hasUrl) ? 'Lengkap' : (vol > 0 ? 'Sebagian' : 'Belum Input');
                        this.selectedIndicator.status_class = (vol > 0 && hasUrl)
                            ? 'bg-emerald-100 text-emerald-800 border border-emerald-200'
                            : (vol > 0 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200');

                        this.showNotificationToast('Data eviden butir #' + (this.selectedIndicator.code || this.selectedIndicator.no) + ' berhasil disimpan di basis data!');
                    })
                    .catch(err => {
                        this.showNotificationToast('Koneksi terputus: ' + (err.message || 'Gagal menghubungi server.'));
                    });
                },

                saveAsesorVerification(targetItem) {
                    const item = targetItem || this.selectedIndicator;
                    if (!item) return;

                    const tokenEl = document.querySelector('meta[name="csrf-token"]');
                    const csrfToken = tokenEl ? tokenEl.getAttribute('content') : '';

                    const categoryMap = {
                        'organisasi': 'ORGANISASI',
                        'keuangan': 'KEU-ADM-SAR',
                        'humas': 'HUMAS-ABDIMAS',
                        'pramuka': 'PRAMUKA',
                        'diklat': 'DIKLAT'
                    };

                    const tabCode = categoryMap[this.activeCategory] || this.activeCategory;
                    const kwarranId = this.activeKwarran ? (this.activeKwarran.id_instansi || this.activeKwarran.id) : null;

                    if (!kwarranId) {
                        this.showNotificationToast('Silakan pilih Kwartir Ranting terlebih dahulu.');
                        return;
                    }

                    const indicatorId = item.id_indikator || item.no;
                    const volAsesor = Math.max(0, Math.min(100, parseInt(item.evaluator?.vol_asesor ?? item.volume) || 0));
                    const noteAsesor = (item.evaluator?.review ?? 'Validasi asesor').trim();

                    this.showNotificationToast('Menyimpan verifikasi asesor butir #' + (item.code || item.no) + '...');

                    fetch(this.evidenceUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            tab: tabCode,
                            indicator_id: indicatorId,
                            val_jum1: volAsesor,
                            val_note1: noteAsesor,
                            mode: 'asesor',
                            kwarran_id: parseInt(kwarranId)
                        })
                    })
                    .then(async res => {
                        const data = await res.json().catch(() => null);
                        if (!res.ok || !data || !data.success) {
                            const firstError = data?.errors ? Object.values(data.errors).flat()[0] : null;
                            const errorDetail = data?.detail || data?.message || firstError || 'Gagal menyimpan penilaian asesor.';
                            this.showNotificationToast('Gagal: ' + errorDetail);
                            return;
                        }

                        this.showNotificationToast('Hasil verifikasi asesor butir #' + (item.code || item.no) + ' berhasil disimpan di basis data!');
                    })
                    .catch(err => {
                        this.showNotificationToast('Koneksi terputus: ' + (err.message || 'Gagal menghubungi server.'));
                    });
                },

                showNotificationToast(msg) {
                    this.toast.message = msg;
                    this.toast.visible = true;
                    setTimeout(() => { this.toast.visible = false; }, 3200);
                },

                exportCsv() {
                    let csv = 'Rank,Kwarran,Wilayah,Organisasi,Keuangan,Humas,Pramuka,Diklat,Skor Total,Predikat\n';
                    this.leaderboard.forEach(r => {
                        const org = r.scores ? r.scores.organisasi : r.organisasi;
                        const keu = r.scores ? r.scores.keuangan : r.keuangan;
                        const hum = r.scores ? r.scores.humas : r.humas;
                        const pram = r.scores ? r.scores.pramuka : r.pramuka;
                        const dik = r.scores ? r.scores.diklat : r.diklat;
                        const total = r.scores ? r.scores.total : r.skor_total;
                        csv += `"${r.rank}","${r.name}","${r.wilayah}","${org}","${keu}","${hum}","${pram}","${dik}","${total}","${r.predikat}"\n`;
                    });
                    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.setAttribute('href', url);
                    link.setAttribute('download', 'Rekapitulasi_Nilai_SAURAN_2026.csv');
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    this.showNotificationToast('Berkas CSV Rekapitulasi berhasil diunduh!');
                }
            };
        }
    </script>
</body>
</html>
