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
            'allKwarrans' => $allKwarrans,
            'leaderboard' => $leaderboard,
            'categories' => $categories,
            'indicators' => $indicators,
            'top3' => $top3,
            'activeKwarran' => $activeKwarran,
            'statCards' => $statCards,
            'user' => $user,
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
    {{-- TOP NAVBAR --}}
    {{-- ========================================================================= --}}
    <header class="bg-[#FAF7F2] border-b border-[#E3D7C5] sticky top-0 z-40 shadow-xs no-print">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-18 flex items-center justify-between gap-3 sm:gap-6">
                
                {{-- Brand Left --}}
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-[#9D6638] flex items-center justify-center p-1.5 shadow-xs border border-[#865127]">
                            <img src="{{ asset('images/logo_sauran.png') }}" alt="Logo" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-black text-[#361C0A] tracking-tight">SAURAN</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#E2F0D9] text-[#2D6A2E] border border-[#C5E1B5]">Kwarcab Bogor 2026</span>
                            </div>
                            <p class="text-[11px] text-[#7A6455] font-medium leading-none mt-0.5">Sistem Evaluasi Kwarran Tergiat & Akreditasi</p>
                        </div>
                    </a>
                </div>

                {{-- Center Navigation Tabs --}}
                <nav class="hidden xl:flex items-center p-1 bg-[#EDE3D3] rounded-2xl border border-[#DFCEB7] shadow-inner text-xs font-semibold gap-1">
                    <button type="button"
                            @click="setNavTab('dashboard')"
                            :class="activeNavTab === 'dashboard' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'text-[#6B4E38] hover:text-[#361C0A] hover:bg-white/40'"
                            class="px-4 py-2 rounded-xl transition cursor-pointer">
                        Dashboard Evaluasi
                    </button>
                    <button type="button"
                            @click="setNavTab('input_eviden')"
                            :class="activeNavTab === 'input_eviden' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'text-[#6B4E38] hover:text-[#361C0A] hover:bg-white/40'"
                            class="px-4 py-2 rounded-xl transition cursor-pointer">
                        Input Data Eviden
                    </button>
                    <button type="button"
                            @click="setNavTab('verifikasi')"
                            :class="activeNavTab === 'verifikasi' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'text-[#6B4E38] hover:text-[#361C0A] hover:bg-white/40'"
                            class="px-4 py-2 rounded-xl transition cursor-pointer">
                        Verifikasi Asesor
                    </button>
                    <button type="button"
                            @click="setNavTab('rekapitulasi')"
                            :class="activeNavTab === 'rekapitulasi' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'text-[#6B4E38] hover:text-[#361C0A] hover:bg-white/40'"
                            class="px-4 py-2 rounded-xl transition cursor-pointer">
                        Rekapitulasi Nilai
                    </button>
                </nav>

                {{-- Right Actions & Profile --}}
                <div class="flex items-center gap-3">
                    {{-- Search Input --}}
                    <div class="relative hidden lg:block w-56">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               placeholder="Cari Kwarran / Bidang..."
                               x-model="globalSearch"
                               class="w-full pl-9 pr-3 py-1.5 text-xs bg-white border border-[#DFCEB7] rounded-xl text-stone-800 placeholder-stone-400 focus:outline-none focus:border-[#9D6638]">
                    </div>

                    {{-- Notification Bell --}}
                    <button type="button" 
                            @click="showNotificationToast('Semua dokumen sinkron otomatis dengan Google Drive')"
                            class="w-9 h-9 rounded-xl bg-white hover:bg-stone-50 border border-[#DFCEB7] flex items-center justify-center text-stone-600 relative transition cursor-pointer"
                            aria-label="Notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="w-2 h-2 rounded-full bg-rose-500 absolute top-2 right-2 ring-2 ring-white"></span>
                    </button>

                    {{-- User Profile Pill --}}
                    <div class="flex items-center gap-2.5 pl-2 border-l border-[#DFCEB7]">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-bold text-[#361C0A]" x-text="user.name">Kak H. Supriyadi</div>
                            <div class="text-[10px] text-[#7A6455] font-medium" x-text="user.role">Admin Kwarcab / Tim Asesor</div>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-[#9D6638] text-white flex items-center justify-center font-bold text-xs border border-[#865127] shadow-xs shrink-0" x-text="user.initials ?? 'HS'">
                            HS
                        </div>
                        <a href="{{ route('desk') }}" 
                           class="hidden md:inline-flex items-center text-[11px] font-bold text-[#9D6638] hover:text-[#7A481E] bg-[#EDE3D3] hover:bg-[#E2D4BF] px-2.5 py-1.5 rounded-lg border border-[#DFCEB7] transition"
                           title="Buka Desk Evaluasi">
                            Desk &rarr;
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="hidden sm:inline-flex items-center gap-1 text-[11px] font-bold text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 px-2.5 py-1.5 rounded-lg border border-rose-200 transition cursor-pointer"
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
            <div class="xl:hidden py-2 border-t border-[#DFCEB7] flex overflow-x-auto no-scrollbar gap-1 text-xs">
                <button type="button" @click="setNavTab('dashboard')" :class="activeNavTab === 'dashboard' ? 'bg-[#9D6638] text-white' : 'bg-white text-stone-700'" class="px-3 py-1.5 rounded-lg font-bold shrink-0">Dashboard Evaluasi</button>
                <button type="button" @click="setNavTab('input_eviden')" :class="activeNavTab === 'input_eviden' ? 'bg-[#9D6638] text-white' : 'bg-white text-stone-700'" class="px-3 py-1.5 rounded-lg font-bold shrink-0">Input Data Eviden</button>
                <button type="button" @click="setNavTab('verifikasi')" :class="activeNavTab === 'verifikasi' ? 'bg-[#9D6638] text-white' : 'bg-white text-stone-700'" class="px-3 py-1.5 rounded-lg font-bold shrink-0">Verifikasi Asesor</button>
                <button type="button" @click="setNavTab('rekapitulasi')" :class="activeNavTab === 'rekapitulasi' ? 'bg-[#9D6638] text-white' : 'bg-white text-stone-700'" class="px-3 py-1.5 rounded-lg font-bold shrink-0">Rekapitulasi Nilai</button>
            </div>
        </div>
    </header>

    {{-- ========================================================================= --}}
    {{-- MAIN WRAPPER --}}
    {{-- ========================================================================= --}}
    <main class="relative z-10 max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6 grow w-full space-y-6">

        {{-- ===================================================================== --}}
        {{-- VIEW 1: INPUT DATA EVIDEN (SCREENSHOT 1 & 2) --}}
        {{-- ===================================================================== --}}
        <div x-show="activeNavTab === 'input_eviden'" x-cloak class="space-y-6">

            {{-- Sub-bar: Kwarran Selector, Status Badges & Action Buttons --}}
            <div class="bg-white rounded-2xl border border-[#DECFA6] p-4 flex flex-col xl:flex-row xl:items-center justify-between gap-4 shadow-xs">
                {{-- Left: Kwarran Dropdown & Badges --}}
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2 bg-[#F9F5EE] border border-[#DECFA6] px-3.5 py-2 rounded-xl">
                        <svg class="w-4 h-4 text-[#9D6638]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <div class="text-[10px] uppercase font-bold text-[#7A6455] leading-none">
                            KWARTIR RANTING
                        </div>
                        <select x-model="selectedKwarranCode" @change="onKwarranChange()" class="font-bold text-xs text-[#361C0A] bg-transparent focus:outline-none cursor-pointer">
                            <template x-for="k in allKwarrans" :key="k.id">
                                <option :value="k.code" x-text="(k.code ? k.code.replace('kwarran_', '').toUpperCase() : '01') + ' - ' + k.name"></option>
                            </template>
                        </select>
                    </div>

                    <div class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Progres Eviden: <span x-text="activeKwarran.progress_filled">21</span> / <span x-text="activeKwarran.progress_total">25</span> Butir (<span x-text="activeKwarran.progress_percent">84</span>%)</span>
                    </div>

                    <div class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold">
                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Batas Submit: 4 Hari Lagi</span>
                    </div>
                </div>

                {{-- Right: Actions --}}
                <div class="flex items-center gap-2.5 self-end xl:self-auto">
                    <button type="button" 
                            @click="downloadSummary()"
                            class="px-4 py-2.5 rounded-xl border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 text-xs font-bold transition flex items-center gap-2 cursor-pointer shadow-2xs">
                        <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Unduh Ringkasan</span>
                    </button>

                    <button type="button" 
                            @click="submitAllEviden()"
                            class="px-5 py-2.5 rounded-xl bg-[#9D6638] hover:bg-[#865127] text-white text-xs font-bold transition flex items-center gap-2 cursor-pointer shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span>Kirim Semua Eviden</span>
                    </button>
                </div>
            </div>

            {{-- 4 Metric Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Card 1: Total Bobot --}}
                <div class="bg-white rounded-2xl p-5 border border-[#DECFA6] shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-stone-500 mb-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider">TOTAL BOBOT TERPENUHI</span>
                            <div class="w-6 h-6 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-3xl font-extrabold font-mono text-slate-900 tracking-tight">880</span>
                            <span class="text-xs text-stone-500 font-semibold font-mono">/ 1.000 Poin</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-[11px]">
                        <span class="text-stone-500">Standar Akreditasi: 750</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold border border-emerald-200">+130 Poin Surplus</span>
                    </div>
                </div>

                {{-- Card 2: Verifikasi Asesor --}}
                <div class="bg-white rounded-2xl p-5 border border-[#DECFA6] shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-stone-500 mb-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider">VERIFIKASI ASESOR</span>
                            <div class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                            18 Disetujui
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center gap-1.5 text-[11px]">
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold">18 Sah</span>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">2 Perlu Revisi</span>
                        <span class="px-2 py-0.5 rounded-full bg-stone-100 text-stone-600 font-bold">1 Menunggu</span>
                    </div>
                </div>

                {{-- Card 3: Dokumen Terhubung --}}
                <div class="bg-white rounded-2xl p-5 border border-[#DECFA6] shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-stone-500 mb-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider">DOKUMEN TERHUBUNG</span>
                            <div class="w-6 h-6 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                            21 Folder Sync
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-[11px]">
                        <span class="inline-flex items-center gap-1 text-emerald-700 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Google Drive API Aktif
                        </span>
                        <span class="text-stone-400">Sinkron 12m lalu</span>
                    </div>
                </div>

                {{-- Card 4: Peringkat Sementara --}}
                <div class="bg-white rounded-2xl p-5 border border-[#DECFA6] shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-stone-500 mb-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider">PERINGKAT SEMENTARA</span>
                            <div class="w-6 h-6 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="text-3xl font-extrabold text-[#9D6638] tracking-tight mt-1 font-mono">
                            #2 Tergiat
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-[11px]">
                        <span class="text-stone-500">Selisih dgn Kwarran #1: 15 Pts</span>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">Zona Emas</span>
                    </div>
                </div>
            </div>

            {{-- Horizontal Category Tabs Strip --}}
            <div class="bg-[#EDE3D3] rounded-2xl p-1.5 border border-[#DFCEB7] flex overflow-x-auto no-scrollbar gap-1.5">
                <template x-for="cat in categories" :key="cat.id">
                    <button type="button"
                            @click="activeCategory = cat.id"
                            :class="activeCategory === cat.id ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'text-[#6B4E38] hover:text-[#361C0A] hover:bg-white/40 font-semibold'"
                            class="px-4 py-2.5 rounded-xl transition text-xs shrink-0 flex items-center gap-2 cursor-pointer">
                        <span x-text="cat.name + ' (' + cat.weight_label + ')'"></span>
                        <span x-show="activeCategory === cat.id" class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                    </button>
                </template>
            </div>

            {{-- Main 2-Column Workspace --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                {{-- LEFT COLUMN: Indicator Filter & List --}}
                <div class="lg:col-span-5 space-y-3.5">
                    {{-- Filters Row --}}
                    <div class="flex items-center justify-between gap-2 pb-1 text-xs">
                        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
                            <button type="button" @click="filterStatus = 'all'" :class="filterStatus === 'all' ? 'bg-[#9D6638] text-white font-bold' : 'bg-white text-stone-600 border border-stone-200'" class="px-2.5 py-1 rounded-lg transition cursor-pointer">Semua (25)</button>
                            <button type="button" @click="filterStatus = 'terisi'" :class="filterStatus === 'terisi' ? 'bg-[#9D6638] text-white font-bold' : 'bg-white text-stone-600 border border-stone-200'" class="px-2.5 py-1 rounded-lg transition cursor-pointer">Terisi (21)</button>
                            <button type="button" @click="filterStatus = 'belum'" :class="filterStatus === 'belum' ? 'bg-[#9D6638] text-white font-bold' : 'bg-white text-stone-600 border border-stone-200'" class="px-2.5 py-1 rounded-lg transition cursor-pointer">Belum (2)</button>
                            <button type="button" @click="filterStatus = 'revisi'" :class="filterStatus === 'revisi' ? 'bg-[#9D6638] text-white font-bold' : 'bg-white text-stone-600 border border-stone-200'" class="px-2.5 py-1 rounded-lg transition cursor-pointer">Revisi (2)</button>
                        </div>
                        <span class="text-[11px] text-stone-500 font-medium shrink-0">Urutkan: 1 s.d 25</span>
                    </div>

                    {{-- Scrollable List of Indicators --}}
                    <div class="space-y-2.5 max-h-[780px] overflow-y-auto pr-1">
                        <template x-for="item in filteredIndicators" :key="item.no">
                            <div @click="selectedIndicator = item"
                                 :class="selectedIndicator.no === item.no 
                                     ? 'bg-[#9D6638] text-white border-[#865127] shadow-md ring-1 ring-[#865127]' 
                                     : 'bg-white hover:bg-stone-50 text-slate-800 border-stone-200 shadow-2xs'"
                                 class="p-4 rounded-2xl border transition-all cursor-pointer">
                                
                                <div class="flex items-start justify-between gap-3 mb-1.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-mono font-black" :class="selectedIndicator.no === item.no ? 'text-[#FFD8B3]' : 'text-stone-400'" x-text="item.code"></span>
                                        <h4 class="font-bold text-sm leading-snug" :class="selectedIndicator.no === item.no ? 'text-white' : 'text-slate-900'" x-text="item.name"></h4>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider shrink-0"
                                          :class="selectedIndicator.no === item.no 
                                              ? 'bg-white/20 text-white' 
                                              : item.status_class"
                                          x-text="item.status_label"></span>
                                </div>

                                <p class="text-xs leading-relaxed line-clamp-2"
                                   :class="selectedIndicator.no === item.no ? 'text-stone-200' : 'text-stone-500'"
                                   x-text="item.eviden"></p>

                                <div class="mt-3 pt-2.5 border-t flex items-center justify-between text-[11px]"
                                     :class="selectedIndicator.no === item.no ? 'border-white/20 text-[#FFE0C2]' : 'border-stone-100 text-stone-500'">
                                    <span>Bobot: <strong class="font-bold" x-text="item.bobot + ' Poin'"></strong></span>
                                    <span class="font-mono" x-show="item.volume > 0" x-text="'Volume: ' + item.volume + ' / ' + item.target_min"></span>
                                    <span x-show="item.volume === 0" class="text-rose-500">Belum ada dokumen</span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- RIGHT COLUMN: Active Indicator Editor Form --}}
                <div class="lg:col-span-7 bg-white rounded-2xl border border-[#DECFA6] p-5 sm:p-7 shadow-xs space-y-5">
                    
                    {{-- Form Header --}}
                    <div>
                        <div class="text-[10px] uppercase font-bold tracking-widest text-[#7A6455] mb-1">
                            INSTRUMEN UTAMA EVALUASI
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <h3 class="text-xl sm:text-2xl font-black text-[#361C0A] tracking-tight" 
                                x-text="selectedIndicator.code + ' ' + selectedIndicator.full_name"></h3>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="px-3 py-1 rounded-xl bg-amber-50 text-amber-800 font-bold text-xs border border-amber-200" x-text="'Bobot: ' + selectedIndicator.bobot + ' Poin'"></span>
                                <span class="px-3 py-1 rounded-xl bg-emerald-100 text-emerald-800 font-bold text-xs border border-emerald-200" x-text="'Validasi ' + selectedIndicator.status_label"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Standard Callout Banner --}}
                    <div class="bg-[#FDF9F0] border border-[#EEDBBA] rounded-2xl p-4 sm:p-4.5 text-xs text-stone-700 space-y-1.5">
                        <div class="flex items-center gap-2 font-bold text-[#804D1B]">
                            <svg class="w-4 h-4 text-[#9D6638]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Ketentuan Eviden Standar SAURAN 2026:</span>
                        </div>
                        <p class="leading-relaxed text-[#5A3820] pl-6" x-text="selectedIndicator.standard_rule"></p>
                    </div>

                    {{-- Volume Stepper & Target Percentage Card --}}
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 bg-[#FAF7F2] p-4.5 rounded-2xl border border-[#E3D7C5]">
                        <div class="sm:col-span-7 space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <label class="font-bold text-[#361C0A]">Volume / Frekuensi Pelaksanaan</label>
                                <span class="text-stone-400 font-mono text-[11px]" x-text="'Target Min: ' + selectedIndicator.target_min"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" 
                                        @click="if(selectedIndicator.volume > 0) { selectedIndicator.volume -= 5; updatePercent(); }"
                                        class="w-10 h-10 rounded-xl bg-white hover:bg-stone-100 border border-stone-300 text-stone-700 font-bold text-lg flex items-center justify-center transition cursor-pointer shadow-2xs">
                                    &minus;
                                </button>
                                <input type="number" 
                                       x-model="selectedIndicator.volume" 
                                       @input="updatePercent()"
                                       class="w-24 h-10 text-center font-mono font-extrabold text-base bg-white border border-stone-300 rounded-xl focus:outline-none focus:border-[#9D6638]">
                                <button type="button" 
                                        @click="selectedIndicator.volume += 5; updatePercent();"
                                        class="w-10 h-10 rounded-xl bg-white hover:bg-stone-100 border border-stone-300 text-stone-700 font-bold text-lg flex items-center justify-center transition cursor-pointer shadow-2xs">
                                    +
                                </button>
                            </div>
                            <p class="text-[11px] text-stone-500 italic" x-text="'Satuan: ' + selectedIndicator.unit"></p>
                        </div>

                        <div class="sm:col-span-5 bg-white p-3.5 rounded-xl border border-[#DFCEB7] flex flex-col justify-between">
                            <span class="text-[10px] font-bold uppercase text-stone-400 tracking-wider">TINGKAT PEMENUHAN TARGET</span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span class="text-3xl font-black font-mono text-emerald-600" x-text="selectedIndicator.percent + '%'">125%</span>
                                <span class="text-[11px] text-stone-500 font-medium" x-text="selectedIndicator.volume + ' tercapai dari ' + selectedIndicator.target_min + ' target'"></span>
                            </div>
                            <div class="mt-2 text-[10px] font-semibold text-emerald-700 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span x-text="selectedIndicator.compliance_status"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Google Drive Link Field --}}
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <label class="font-bold text-[#361C0A]">Tautan Dokumen Pendukung (Google Drive / Cloud Folder)</label>
                            <span class="text-emerald-700 font-semibold text-[11px] bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200" x-text="selectedIndicator.drive_permission"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="relative grow">
                                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                                <input type="text"
                                       x-model="selectedIndicator.drive_url"
                                       placeholder="https://drive.google.com/..."
                                       class="w-full pl-9 pr-3 py-2 text-xs bg-white border border-stone-300 rounded-xl font-mono text-slate-800 focus:outline-none focus:border-[#9D6638]">
                            </div>
                            <a :href="selectedIndicator.drive_url" target="_blank" class="px-3.5 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold text-xs flex items-center gap-1.5 shrink-0 border border-stone-300 transition">
                                <span>Buka Tautan</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                        <p class="text-[11px] text-stone-400">Pastikan tautan dapat diakses tanpa login khusus oleh Tim Asesor Kwarcab Bogor.</p>
                    </div>

                    {{-- Notes Textarea --}}
                    <div class="space-y-1.5">
                        <label class="font-bold text-xs text-[#361C0A]">Keterangan & Catatan Pengantar Ranting</label>
                        <textarea rows="3" 
                                  x-model="selectedIndicator.notes"
                                  class="w-full p-3 text-xs bg-white border border-stone-300 rounded-xl text-slate-800 leading-relaxed focus:outline-none focus:border-[#9D6638] resize-none"
                                  placeholder="Tuliskan keterangan detail berkas fisik atau catatan pendukung..."></textarea>
                        <div class="flex items-center justify-between text-[11px] text-stone-400">
                            <span>Format yang didukung: PDF, JPG, Arsip Google Sheets terverifikasi</span>
                            <span class="font-mono"><span x-text="selectedIndicator.notes ? selectedIndicator.notes.length : 0"></span> / 500 Karakter</span>
                        </div>
                    </div>

                    {{-- Assessor Evaluation Feedback Card --}}
                    <template x-if="selectedIndicator.evaluator">
                        <div class="bg-[#FCF9F3] border border-[#E9DAC3] rounded-2xl p-4.5 space-y-3.5">
                            <div class="flex items-center justify-between text-xs pb-2 border-b border-[#E9DAC3]">
                                <span class="font-extrabold text-[#7A481E] flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-[#9D6638]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    HASIL EVALUASI & CATATAN TIM ASESOR KWARCAB
                                </span>
                                <span class="text-[11px] text-stone-500 font-medium" x-text="'Divalidasi oleh: ' + selectedIndicator.evaluator.validator"></span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                <div class="bg-white p-3 rounded-xl border border-[#DFCEB7]">
                                    <div class="text-[10px] text-stone-400 font-bold uppercase">Volume Diakui Asesor</div>
                                    <div class="font-bold text-slate-900 mt-0.5" x-text="selectedIndicator.evaluator.volume_diakui"></div>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-[#DFCEB7]">
                                    <div class="text-[10px] text-stone-400 font-bold uppercase">Skor Poin Final</div>
                                    <div class="font-extrabold text-[#9D6638] font-mono mt-0.5" x-text="selectedIndicator.evaluator.skor_final"></div>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-[#DFCEB7]">
                                    <div class="text-[10px] text-stone-400 font-bold uppercase">Status Pengesahan</div>
                                    <div class="font-bold text-emerald-700 flex items-center gap-1 mt-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span x-text="selectedIndicator.evaluator.status_pengesahan"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white p-3.5 rounded-xl border border-[#DFCEB7] text-xs text-stone-700 space-y-1">
                                <div class="font-bold text-[11px] text-[#7A481E]">Ulasan Resmi Asesor:</div>
                                <p class="italic text-stone-600 leading-relaxed" x-text="'“' + selectedIndicator.evaluator.review + '”'"></p>
                            </div>
                        </div>
                    </template>

                    {{-- Action Buttons --}}
                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-stone-200">
                        <div class="flex items-center gap-2.5 w-full sm:w-auto">
                            <button type="button" 
                                    @click="saveChanges()"
                                    class="px-6 py-2.5 rounded-xl bg-[#9D6638] hover:bg-[#865127] text-white text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                <span>Simpan Perubahan</span>
                            </button>

                            <button type="button" 
                                    @click="testDriveLink()"
                                    class="px-4 py-2.5 rounded-xl border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer shadow-2xs">
                                <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                <span>Uji Tautan Drive</span>
                            </button>
                        </div>

                        <button type="button" 
                                @click="nextIndicator()"
                                class="text-xs font-bold text-[#9D6638] hover:text-[#7A481E] flex items-center gap-1 cursor-pointer">
                            <span>Lanjut ke Butir Berikutnya</span>
                            <span>&rarr;</span>
                        </button>
                    </div>

                    {{-- Synced Files Cards --}}
                    <div class="pt-3 border-t border-stone-100 space-y-2.5" x-show="selectedIndicator.attachments && selectedIndicator.attachments.length > 0">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-stone-700 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                </svg>
                                Lampiran Digital Tersinkron (<span x-text="selectedIndicator.attachments.length"></span> Berkas Utama)
                            </span>
                            <span class="text-[11px] text-stone-400">Terakhir diperbarui: 14 Feb 2026, 09:30 WIB</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <template x-for="att in selectedIndicator.attachments" :key="att.name">
                                <div class="bg-stone-50 border border-stone-200 rounded-xl p-3 flex items-center gap-2.5 hover:bg-stone-100 transition cursor-pointer">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 font-bold text-[10px]"
                                         :class="att.color === 'rose' ? 'bg-rose-100 text-rose-700' : (att.color === 'emerald' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="font-bold text-xs text-slate-800 truncate" x-text="att.name"></div>
                                        <div class="text-[10px] text-stone-400" x-text="att.size + ' • ' + att.type"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- ===================================================================== --}}
        {{-- VIEW 2: REKAPITULASI NILAI (SCREENSHOT 3) --}}
        {{-- ===================================================================== --}}
        <div x-show="activeNavTab === 'rekapitulasi'" x-cloak class="space-y-6">
            
            {{-- Pleno Banner --}}
            <div class="bg-white rounded-2xl border border-[#DECFA6] p-3.5 sm:p-4 flex flex-col md:flex-row md:items-center justify-between gap-3 text-xs shadow-xs">
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <div>
                        <span class="font-bold text-[#361C0A]">Rekapitulasi Instrumen SAURAN SK Kwarcab No. 14/2026</span>
                        <span class="text-stone-500 font-medium ml-1.5 hidden sm:inline">| Periode Sidang Pleno Terbuka</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 text-stone-500 font-medium">
                    <span class="inline-flex items-center gap-1.5 font-bold text-slate-800">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> 40 Kwarran Terdata Lengkap
                    </span>
                    <span>•</span>
                    <span class="text-stone-400 text-[11px]">Pembaruan Terakhir: 24 Okt 2026, 14:30 WIB</span>
                </div>
            </div>

            {{-- Filter & Actions Toolbar --}}
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                {{-- Left filters --}}
                <div class="flex flex-wrap items-center gap-2.5">
                    {{-- Mode Toggle --}}
                    <div class="inline-flex p-1 bg-[#EDE3D3] rounded-xl border border-[#DFCEB7] text-xs font-semibold">
                        <button type="button" 
                                @click="rekapMode = 'akhir'"
                                :class="rekapMode === 'akhir' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'text-[#6B4E38] hover:text-[#361C0A]'"
                                class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Penilaian Akhir (2026)</span>
                        </button>
                        <button type="button" 
                                @click="rekapMode = 'mandiri'"
                                :class="rekapMode === 'mandiri' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'text-[#6B4E38] hover:text-[#361C0A]'"
                                class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span>Penilaian Mandiri (2026)</span>
                        </button>
                    </div>

                    {{-- Region Dropdown --}}
                    <select x-model="filterWilayah" class="px-3 py-2 bg-white border border-[#DECFA6] rounded-xl text-xs font-semibold text-stone-700 focus:outline-none cursor-pointer">
                        <option value="all">Semua Wilayah (I - V)</option>
                        <option value="Wilayah I">Wilayah I (Cibinong Raya)</option>
                        <option value="Wilayah II">Wilayah II (Ciawi & Puncak)</option>
                        <option value="Wilayah III">Wilayah III (Cileungsi & Jonggol)</option>
                        <option value="Wilayah IV">Wilayah IV (Leuwiliang & Barat)</option>
                        <option value="Wilayah V">Wilayah V (Parung & Utara)</option>
                    </select>

                    {{-- Bidang Dropdown --}}
                    <select x-model="filterBidang" class="px-3 py-2 bg-white border border-[#DECFA6] rounded-xl text-xs font-semibold text-stone-700 focus:outline-none cursor-pointer">
                        <option value="all">5 Bidang Penilaian (Lengkap)</option>
                        <option value="organisasi">Bidang Organisasi</option>
                        <option value="keuangan">Bidang Keu-Adm-Sarpras</option>
                        <option value="humas">Bidang Humas & Abdimas</option>
                        <option value="pramuka">Bidang Bina Muda & Pramuka</option>
                        <option value="diklat">Bidang Diklat & Litbang</option>
                    </select>
                </div>

                {{-- Right: Search & Export --}}
                <div class="flex items-center gap-2.5">
                    <div class="relative grow sm:w-64">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               placeholder="Ketik nama Kwarran..."
                               x-model="searchTable"
                               class="w-full pl-9 pr-3 py-2 text-xs bg-white border border-[#DECFA6] rounded-xl font-medium focus:outline-none focus:border-[#9D6638]">
                    </div>

                    <button type="button" 
                            @click="exportPdf()"
                            class="px-4 py-2 rounded-xl bg-[#9D6638] hover:bg-[#865127] text-white text-xs font-bold transition flex items-center gap-2 cursor-pointer shadow-xs shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Export PDF Rekapitulasi</span>
                    </button>
                </div>
            </div>

            {{-- Top Analytics Row: Podium Card & Radar Chart --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                
                {{-- LEFT: TOP 3 KWARRAN TERGIAT PODIUM CARD --}}
                <div class="lg:col-span-5 bg-gradient-to-br from-[#8C5528] via-[#75431D] to-[#593114] text-white rounded-3xl p-6 sm:p-7 shadow-xl border border-[#9D6638]/50 flex flex-col justify-between relative overflow-hidden">
                    {{-- Decorative circle overlay --}}
                    <div class="absolute -top-12 -right-12 w-48 h-48 rounded-full bg-white/5 pointer-events-none"></div>

                    <div>
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-[#FFE8D1] font-bold text-[10px] tracking-wider uppercase border border-white/20">
                                LENCANA KEHORMATAN SAURAN 2026
                            </span>
                            <svg class="w-5 h-5 text-amber-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-black tracking-tight text-white mt-1">Top 3 Kwarran Tergiat</h3>
                        <p class="text-xs text-[#F2DFCE] mt-1 leading-relaxed">
                            Penghargaan bergilir Kwartir Cabang Bogor berdasarkan verifikasi 25 indikator kinerja triwulan.
                        </p>

                        {{-- 3 Podium Columns --}}
                        <div class="grid grid-cols-3 gap-3 items-end pt-8 pb-4 text-center">
                            {{-- #2 MADYA --}}
                            <div class="bg-white/10 backdrop-blur-xs rounded-2xl p-3 border border-white/15 flex flex-col items-center">
                                <div class="w-7 h-7 rounded-full bg-stone-300 text-stone-800 font-extrabold text-xs flex items-center justify-center mb-2 shadow-xs">
                                    2
                                </div>
                                <div class="text-[9px] uppercase font-bold tracking-wider text-stone-200">#2 MADYA</div>
                                <div class="font-bold text-xs text-white mt-1 leading-tight" x-text="top3.rank2.name">Babakan Madang</div>
                                <div class="text-lg font-black font-mono text-amber-300 mt-1" x-text="top3.rank2.score">31.80</div>
                                <span class="mt-1 text-[9px] px-2 py-0.5 rounded-full bg-white/10 text-[#FFD8B3]">Akreditasi A</span>
                            </div>

                            {{-- #1 TERGIAT UTAMA (ELEVATED) --}}
                            <div class="bg-gradient-to-t from-white/20 to-white/10 backdrop-blur-xs rounded-2xl p-3.5 border-2 border-amber-300/80 flex flex-col items-center shadow-lg -translate-y-2">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-b from-amber-300 to-amber-500 text-stone-900 font-black text-sm flex items-center justify-center mb-2 shadow-md ring-4 ring-white/10">
                                    👑
                                </div>
                                <div class="text-[9px] uppercase font-black tracking-wider text-amber-300">TERGIAT UTAMA</div>
                                <div class="font-black text-sm text-white mt-1 leading-tight" x-text="top3.rank1.name">Kwarran Rumpin</div>
                                <div class="text-2xl font-black font-mono text-amber-200 mt-1" x-text="top3.rank1.score">34.20</div>
                                <span class="mt-1 text-[9px] px-2 py-0.5 rounded-full bg-amber-400 text-stone-900 font-extrabold">Piala Bergilir Ka Kwarcab</span>
                            </div>

                            {{-- #3 PRATAMA --}}
                            <div class="bg-white/10 backdrop-blur-xs rounded-2xl p-3 border border-white/15 flex flex-col items-center">
                                <div class="w-7 h-7 rounded-full bg-amber-600 text-white font-extrabold text-xs flex items-center justify-center mb-2 shadow-xs">
                                    3
                                </div>
                                <div class="text-[9px] uppercase font-bold tracking-wider text-stone-200">#3 PRATAMA</div>
                                <div class="font-bold text-xs text-white mt-1 leading-tight" x-text="top3.rank3.name">Kwarran Ciawi</div>
                                <div class="text-lg font-black font-mono text-amber-300 mt-1" x-text="top3.rank3.score">29.40</div>
                                <span class="mt-1 text-[9px] px-2 py-0.5 rounded-full bg-white/10 text-[#FFD8B3]">Akreditasi A</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-white/15 flex items-center justify-between text-[11px] text-[#F2DFCE]">
                        <span class="inline-flex items-center gap-1">
                            <span>ⓘ</span> Standarisasi nilai berdasarkan instrumen SAURAN Kwarcab 2026
                        </span>
                        <a href="#tabel-peringkat" class="font-bold text-amber-300 hover:text-white transition">SK Pemenang &rarr;</a>
                    </div>
                </div>

                {{-- RIGHT: RADAR CHART PROFILE ANALYTICS --}}
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-[#DECFA6] shadow-xs flex flex-col justify-between">
                    <div>
                        {{-- Header Row --}}
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-stone-100">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#9D6638] flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> KOMPOSISI 5 PILAR WILAYAH
                                </span>
                                <h3 class="text-xl font-black text-slate-900 mt-0.5">Analisis Radar Profil Kwarran</h3>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-stone-400 font-semibold">Fokus:</span>
                                <select x-model="selectedRadarKwarran" class="px-3 py-1.5 bg-[#FAF7F2] border border-[#DECFA6] rounded-xl text-xs font-bold text-slate-800 focus:outline-none cursor-pointer">
                                    <option value="Kwarran Babakan Madang">Kwarran Babakan Madang</option>
                                    <option value="Kwarran Rumpin">Kwarran Rumpin</option>
                                    <option value="Kwarran Ciawi">Kwarran Ciawi</option>
                                    <option value="Kwarran Cibinong">Kwarran Cibinong</option>
                                </select>
                            </div>
                        </div>

                        {{-- Main Radar & Pillar Breakdown Display --}}
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center pt-5">
                            {{-- Interactive Radar Polygon Representation --}}
                            <div class="md:col-span-6 flex flex-col items-center justify-center p-2">
                                <div class="relative w-64 h-64 flex items-center justify-center">
                                    {{-- Pentagonal grid backdrop --}}
                                    <svg viewBox="0 0 200 200" class="w-full h-full drop-shadow-sm">
                                        {{-- Concentric webs --}}
                                        <polygon points="100,20 176,75 147,165 53,165 24,75" fill="none" stroke="#E7E5E4" stroke-width="1.5"/>
                                        <polygon points="100,40 157,81 135,149 65,149 43,81" fill="none" stroke="#E7E5E4" stroke-width="1.5"/>
                                        <polygon points="100,60 138,88 124,132 76,132 62,88" fill="none" stroke="#E7E5E4" stroke-width="1.5"/>
                                        <polygon points="100,80 119,94 112,116 88,116 81,94" fill="none" stroke="#E7E5E4" stroke-width="1.5"/>

                                        {{-- Axes --}}
                                        <line x1="100" y1="100" x2="100" y2="20" stroke="#D6D3D1" stroke-width="1.5"/>
                                        <line x1="100" y1="100" x2="176" y2="75" stroke="#D6D3D1" stroke-width="1.5"/>
                                        <line x1="100" y1="100" x2="147" y2="165" stroke="#D6D3D1" stroke-width="1.5"/>
                                        <line x1="100" y1="100" x2="53" y2="165" stroke="#D6D3D1" stroke-width="1.5"/>
                                        <line x1="100" y1="100" x2="24" y2="75" stroke="#D6D3D1" stroke-width="1.5"/>

                                        {{-- Dynamic Data Polygon --}}
                                        <polygon points="100,30 168,78 139,152 61,155 35,78" 
                                                 fill="rgba(157, 102, 56, 0.25)" 
                                                 stroke="#9D6638" 
                                                 stroke-width="2.5"/>

                                        {{-- Corner Dots --}}
                                        <circle cx="100" cy="30" r="4" fill="#9D6638"/>
                                        <circle cx="168" cy="78" r="4" fill="#9D6638"/>
                                        <circle cx="139" cy="152" r="4" fill="#9D6638"/>
                                        <circle cx="61" cy="155" r="4" fill="#9D6638"/>
                                        <circle cx="35" cy="78" r="4" fill="#9D6638"/>
                                    </svg>

                                    {{-- Outer Labels --}}
                                    <div class="absolute top-1 text-[10px] font-bold text-stone-700">ORGANISASI (88%)</div>
                                    <div class="absolute right-0 top-16 text-[10px] font-bold text-stone-700">KEU-ADM (90%)</div>
                                    <div class="absolute right-2 bottom-1 text-[10px] font-bold text-stone-700">HUMAS (74%)</div>
                                    <div class="absolute left-2 bottom-1 text-[10px] font-bold text-stone-700">PRAMUKA (82%)</div>
                                    <div class="absolute left-0 top-16 text-[10px] font-bold text-stone-700">DIKLAT (85%)</div>
                                </div>
                                <span class="text-[10px] text-stone-400 mt-2">Rentang skala evaluasi: 0 s/d 100% target standar</span>
                            </div>

                            {{-- Scorecard Breakdown List --}}
                            <div class="md:col-span-6 space-y-2">
                                <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-200 flex items-center justify-between text-xs">
                                    <span class="font-medium text-stone-700">1. Organisasi (10%)</span>
                                    <span class="font-mono font-bold text-slate-900">8.80 / 10.0</span>
                                </div>
                                <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-200 flex items-center justify-between text-xs">
                                    <span class="font-medium text-stone-700">2. Keu & Sarpras (25%)</span>
                                    <span class="font-mono font-bold text-slate-900">22.50 / 25.0</span>
                                </div>
                                <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-200 flex items-center justify-between text-xs">
                                    <span class="font-medium text-stone-700">3. Humas & Abdimas (20%)</span>
                                    <span class="font-mono font-bold text-slate-900">14.80 / 20.0</span>
                                </div>
                                <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-200 flex items-center justify-between text-xs">
                                    <span class="font-medium text-stone-700">4. Bina Muda (20%)</span>
                                    <span class="font-mono font-bold text-slate-900">16.40 / 20.0</span>
                                </div>
                                <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-200 flex items-center justify-between text-xs">
                                    <span class="font-medium text-stone-700">5. Diklat Dewasa (15%)</span>
                                    <span class="font-mono font-bold text-slate-900">12.75 / 15.0</span>
                                </div>

                                {{-- Cumulative Score Box --}}
                                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-xs mt-3">
                                    <span class="font-bold text-emerald-900">Skor Kumulatif</span>
                                    <span class="text-xl font-black font-mono text-emerald-700">75.25</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                        <span class="text-emerald-700 font-semibold flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Status Verifikasi: Telah Divalidasi Asesor
                        </span>
                        <button type="button" @click="setNavTab('verifikasi')" class="text-[#9D6638] font-bold hover:underline cursor-pointer">
                            Buka Lembar Verifikasi Lengkap &rarr;
                        </button>
                    </div>
                </div>

            </div>

            {{-- Leaderboard Matrix Table Section --}}
            <div id="tabel-peringkat" class="bg-white rounded-3xl p-6 sm:p-7 border border-[#DECFA6] shadow-xs space-y-4">
                {{-- Sub-tabs and counter --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-stone-100 text-xs">
                    <div class="flex items-center gap-2">
                        <button type="button" class="px-3.5 py-1.5 rounded-xl bg-[#FAF7F2] border border-[#DECFA6] font-bold text-[#361C0A] flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#9D6638]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Tabel Peringkat 40 Kwarran</span>
                        </button>
                        <button type="button" class="px-3.5 py-1.5 rounded-xl hover:bg-stone-50 text-stone-500 font-semibold flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                            </svg>
                            <span>Rincian 25 Indikator per Bidang</span>
                        </button>
                    </div>

                    <span class="text-stone-400 font-medium">Menampilkan: <strong class="text-stone-700 font-bold" x-text="filteredLeaderboard.length">40</strong> dari 40 Kwarran Terdaftar</span>
                </div>

                {{-- Table Title Bar --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <h4 class="font-bold text-base text-slate-900">Matriks Perolehan Skor & Predikat Kwartir Ranting</h4>
                        <span class="px-2 py-0.5 rounded-md bg-stone-100 text-stone-600 text-[10px] font-mono font-bold">Tahun 2026</span>
                    </div>

                    <div class="flex items-center gap-2 text-xs">
                        <button type="button" @click="toggleSort()" class="px-3 py-1.5 rounded-xl border border-stone-200 text-stone-600 hover:bg-stone-50 font-semibold flex items-center gap-1 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                            </svg>
                            <span>Urutkan Nilai Tertinggi</span>
                        </button>
                        <button type="button" @click="exportCsv()" class="px-3 py-1.5 rounded-xl border border-stone-200 text-stone-600 hover:bg-stone-50 font-semibold flex items-center gap-1 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Unduh Excel (CSV)</span>
                        </button>
                    </div>
                </div>

                {{-- Full Responsive Table --}}
                <div class="overflow-x-auto rounded-2xl border border-stone-200">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-[#FAF7F2] border-b border-stone-200 text-[11px] font-bold text-stone-600 uppercase tracking-wider">
                                <th class="py-3.5 px-4 text-center w-14">RANK</th>
                                <th class="py-3.5 px-4">KWARTIR RANTING</th>
                                <th class="py-3.5 px-4">WILAYAH</th>
                                <th class="py-3.5 px-3 text-center">ORGANISASI<br><span class="font-normal text-[10px] text-stone-400">(10%)</span></th>
                                <th class="py-3.5 px-3 text-center">KEU-ADM<br><span class="font-normal text-[10px] text-stone-400">(25%)</span></th>
                                <th class="py-3.5 px-3 text-center">HUMAS<br><span class="font-normal text-[10px] text-stone-400">(20%)</span></th>
                                <th class="py-3.5 px-3 text-center">PRAMUKA<br><span class="font-normal text-[10px] text-stone-400">(20%)</span></th>
                                <th class="py-3.5 px-3 text-center">DIKLAT<br><span class="font-normal text-[10px] text-stone-400">(15%)</span></th>
                                <th class="py-3.5 px-4 text-center font-black">SKOR TOTAL</th>
                                <th class="py-3.5 px-4 text-center">PREDIKAT</th>
                                <th class="py-3.5 px-3 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 font-medium">
                            <template x-for="row in paginatedLeaderboard" :key="row.rank">
                                <tr class="hover:bg-amber-50/40 transition-colors">
                                    {{-- Rank Badge --}}
                                    <td class="py-3 px-4 text-center">
                                        <template x-if="row.rank === 1">
                                            <span class="w-7 h-7 rounded-full bg-amber-400 text-stone-900 font-black text-xs inline-flex items-center justify-center shadow-xs">1</span>
                                        </template>
                                        <template x-if="row.rank === 2">
                                            <span class="w-7 h-7 rounded-full bg-stone-300 text-stone-800 font-black text-xs inline-flex items-center justify-center shadow-xs">2</span>
                                        </template>
                                        <template x-if="row.rank === 3">
                                            <span class="w-7 h-7 rounded-full bg-amber-600 text-white font-black text-xs inline-flex items-center justify-center shadow-xs">3</span>
                                        </template>
                                        <template x-if="row.rank > 3">
                                            <span class="text-stone-500 font-mono font-bold" x-text="row.rank"></span>
                                        </template>
                                    </td>

                                    {{-- Kwarran Name --}}
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900 text-sm" x-text="row.name"></div>
                                        <div class="text-[11px] text-stone-400 font-normal" x-text="row.gudep_info"></div>
                                    </td>

                                    {{-- Wilayah --}}
                                    <td class="py-3 px-4 text-stone-500" x-text="row.wilayah"></td>

                                    {{-- 5 Category Scores --}}
                                    <td class="py-3 px-3 text-center font-mono text-stone-700" x-text="row.organisasi.toFixed(2)"></td>
                                    <td class="py-3 px-3 text-center font-mono text-stone-700" x-text="row.keuangan.toFixed(2)"></td>
                                    <td class="py-3 px-3 text-center font-mono text-stone-700" x-text="row.humas.toFixed(2)"></td>
                                    <td class="py-3 px-3 text-center font-mono text-stone-700" x-text="row.pramuka.toFixed(2)"></td>
                                    <td class="py-3 px-3 text-center font-mono text-stone-700" x-text="row.diklat.toFixed(2)"></td>

                                    {{-- Skor Total --}}
                                    <td class="py-3 px-4 text-center font-mono font-black text-base text-slate-900" x-text="row.skor_total.toFixed(2)"></td>

                                    {{-- Predikat Badge --}}
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border inline-block"
                                              :class="row.badge_class"
                                              x-text="row.predikat"></span>
                                    </td>

                                    {{-- Action --}}
                                    <td class="py-3 px-3 text-center">
                                        <button type="button"
                                                @click="viewKwarranDetail(row)"
                                                class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-[#9D6638] hover:text-white text-stone-600 inline-flex items-center justify-center transition cursor-pointer"
                                                title="Lihat Detail Nilai">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Controls --}}
                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-stone-500">
                    <div class="flex items-center gap-2">
                        <span>Baris per halaman:</span>
                        <select x-model="pageSize" class="px-2 py-1 bg-[#FAF7F2] border border-stone-200 rounded-lg font-bold text-slate-800 focus:outline-none cursor-pointer">
                            <option :value="8">8 Kwarran</option>
                            <option :value="20">20 Kwarran</option>
                            <option :value="40">40 Kwarran (Semua)</option>
                        </select>
                    </div>

                    <div>
                        Menampilkan <span class="font-bold text-slate-800" x-text="((currentPage - 1) * pageSize) + 1"></span> - 
                        <span class="font-bold text-slate-800" x-text="Math.min(currentPage * pageSize, filteredLeaderboard.length)"></span> 
                        dari <span class="font-bold text-slate-800" x-text="filteredLeaderboard.length"></span> Kwartir Ranting
                    </div>

                    <div class="inline-flex items-center gap-1">
                        <button type="button" 
                                @click="if(currentPage > 1) currentPage--"
                                :disabled="currentPage === 1"
                                class="px-2.5 py-1 rounded-lg border border-stone-200 bg-white hover:bg-stone-50 disabled:opacity-40 font-medium cursor-pointer">
                            Sebelumnya
                        </button>
                        <template x-for="p in totalPages" :key="p">
                            <button type="button" 
                                    @click="currentPage = p"
                                    :class="currentPage === p ? 'bg-[#9D6638] text-white font-bold' : 'bg-white hover:bg-stone-50 text-stone-700 border border-stone-200'"
                                    class="w-7 h-7 rounded-lg text-xs font-semibold cursor-pointer"
                                    x-text="p"></button>
                        </template>
                        <button type="button" 
                                @click="if(currentPage < totalPages) currentPage++"
                                :disabled="currentPage === totalPages"
                                class="px-2.5 py-1 rounded-lg border border-stone-200 bg-white hover:bg-stone-50 disabled:opacity-40 font-medium cursor-pointer">
                            Berikutnya
                        </button>
                    </div>
                </div>

            </div>

        </div>

        {{-- ===================================================================== --}}
        {{-- VIEW 3: DASHBOARD EVALUASI OVERVIEW --}}
        {{-- ===================================================================== --}}
        <div x-show="activeNavTab === 'dashboard'" x-cloak class="space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#DECFA6] shadow-xs">
                <div class="max-w-2xl">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#E2F0D9] text-[#2D6A2E] border border-[#C5E1B5]">
                        Sistem Penilaian Terpadu 2026
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#361C0A] tracking-tight mt-2">
                        Pusat Kendali Evaluasi & Akreditasi Kwartir Ranting
                    </h2>
                    <p class="text-stone-600 text-sm mt-2 leading-relaxed">
                        Pantau seluruh proses verifikasi bukti fisik, kalibrasi skor oleh tim penilai, dan penetapan Kwartir Ranting Tergiat se-Kabupaten Bogor secara real-time.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
                    <div @click="setNavTab('input_eviden')" class="p-6 rounded-2xl bg-[#FAF7F2] border border-[#E3D7C5] hover:border-[#9D6638] hover:shadow-md transition cursor-pointer group">
                        <div class="w-12 h-12 rounded-xl bg-[#9D6638] text-white flex items-center justify-center font-bold mb-4 shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-base text-slate-900 group-hover:text-[#9D6638] transition">Kelola Input Data Eviden</h3>
                        <p class="text-xs text-stone-500 mt-1">Isi dan tinjau kelengkapan berkas fisik 25 indikator kinerja setiap kwartir ranting.</p>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-[#9D6638] mt-4">Buka Formulir &rarr;</span>
                    </div>

                    <div @click="setNavTab('rekapitulasi')" class="p-6 rounded-2xl bg-[#FAF7F2] border border-[#E3D7C5] hover:border-[#9D6638] hover:shadow-md transition cursor-pointer group">
                        <div class="w-12 h-12 rounded-xl bg-[#9D6638] text-white flex items-center justify-center font-bold mb-4 shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-base text-slate-900 group-hover:text-[#9D6638] transition">Rekapitulasi & Peringkat</h3>
                        <p class="text-xs text-stone-500 mt-1">Lihat matriks 40 Kwarran, podium Top 3 Tergiat, dan analisis radar profil pilar.</p>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-[#9D6638] mt-4">Lihat Peringkat &rarr;</span>
                    </div>

                    <div @click="setNavTab('verifikasi')" class="p-6 rounded-2xl bg-[#FAF7F2] border border-[#E3D7C5] hover:border-[#9D6638] hover:shadow-md transition cursor-pointer group">
                        <div class="w-12 h-12 rounded-xl bg-[#9D6638] text-white flex items-center justify-center font-bold mb-4 shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-base text-slate-900 group-hover:text-[#9D6638] transition">Verifikasi & Berita Acara</h3>
                        <p class="text-xs text-stone-500 mt-1">Validasi volume riil, berikan catatan koreksi, dan sahkan skor akhir sidang pleno.</p>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-[#9D6638] mt-4">Mulai Sidang &rarr;</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===================================================================== --}}
        {{-- VIEW 4: VERIFIKASI ASESOR --}}
        {{-- ===================================================================== --}}
        <div x-show="activeNavTab === 'verifikasi'" x-cloak class="space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#DECFA6] shadow-xs">
                <div class="flex items-center justify-between pb-4 border-b border-stone-200">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Panel Sidang Verifikasi Tim Asesor Kwarcab</h3>
                        <p class="text-xs text-stone-500 mt-1">Pemeriksaan bukti faktual dan kalibrasi nilai bersama Tim Evaluasi Tergiat.</p>
                    </div>
                    <span class="px-3 py-1 bg-amber-50 text-amber-800 border border-amber-200 rounded-xl text-xs font-bold">
                        Sidang Pleno Aktif
                    </span>
                </div>

                <div class="mt-6 p-6 rounded-2xl bg-[#FAF7F2] border border-[#DECFA6] text-center space-y-3">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto text-2xl">
                        ⚖️
                    </div>
                    <h4 class="text-base font-bold text-slate-900">Instrumen Verifikasi Siap Digunakan</h4>
                    <p class="text-xs text-stone-600 max-w-md mx-auto">
                        Anda dapat memeriksa rincian dokumen pendukung melalui menu <strong class="text-[#9D6638]">Input Data Eviden</strong> atau melihat peringkat terkini di menu <strong class="text-[#9D6638]">Rekapitulasi Nilai</strong>.
                    </p>
                    <div class="pt-2">
                        <button type="button" @click="setNavTab('input_eviden')" class="px-5 py-2.5 rounded-xl bg-[#9D6638] text-white text-xs font-bold hover:bg-[#865127] transition shadow-xs">
                            Mulai Verifikasi Butir Eviden &rarr;
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </main>

    {{-- ========================================================================= --}}
    {{-- FOOTER --}}
    {{-- ========================================================================= --}}
    <footer class="bg-[#FAF7F2] border-t border-[#DECFA6] py-4 text-xs text-stone-500 no-print mt-auto">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-[#9D6638]"></div>
                <span>Kwartir Cabang Gerakan Pramuka Kabupaten Bogor</span>
                <span class="hidden sm:inline">•</span>
                <span class="text-stone-400 hidden sm:inline">&copy; {{ date('Y') }} Bidang Pembinaan Anggota Dewasa & Perencanaan Program.</span>
            </div>
            <div class="flex items-center gap-4 text-[11px]">
                <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Sistem Terakreditasi Aktif
                </span>
                <span class="text-stone-400 font-mono">v2.6.4</span>
            </div>
        </div>
    </footer>

    {{-- ========================================================================= --}}
    {{-- FLOATING NOTIFICATION TOAST --}}
    {{-- ========================================================================= --}}
    <div x-show="toastVisible" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-3"
         class="fixed bottom-5 right-5 z-50 max-w-sm bg-slate-900 text-white px-4 py-3 rounded-2xl shadow-2xl flex items-center gap-3 border border-slate-800">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shrink-0"></span>
        <span class="text-xs font-semibold leading-relaxed" x-text="toastMessage"></span>
    </div>

    {{-- Alpine Logic Script --}}
    <script>
        function adminPortalApp() {
            const cfg = window.adminPortalConfig || {};
            return {
                activeNavTab: cfg.activeNavTab || 'input_eviden',
                allKwarrans: cfg.allKwarrans || [],
                leaderboard: cfg.leaderboard || [],
                categories: cfg.categories || [],
                indicators: cfg.indicators || [],
                top3: cfg.top3 || {},
                activeKwarran: cfg.activeKwarran || {},
                statCards: cfg.statCards || {},
                user: cfg.user || {},

                selectedKwarranCode: 'kwarran_babakanmadang',
                activeCategory: 'organisasi',
                filterStatus: 'all',
                selectedIndicator: cfg.indicators && cfg.indicators.length > 0 ? cfg.indicators[0] : {},
                globalSearch: '',

                // Rekapitulasi State
                rekapMode: 'akhir',
                filterWilayah: 'all',
                filterBidang: 'all',
                searchTable: '',
                selectedRadarKwarran: 'Kwarran Babakan Madang',
                sortAsc: false,
                pageSize: 8,
                currentPage: 1,

                // Toast
                toastMessage: '',
                toastVisible: false,
                toastTimeout: null,

                init() {
                    const urlParams = new URLSearchParams(window.location.search);
                    const tabParam = urlParams.get('tab');
                    if (tabParam && ['dashboard', 'input_eviden', 'verifikasi', 'rekapitulasi'].includes(tabParam)) {
                        this.activeNavTab = tabParam;
                    }
                },

                setNavTab(tab) {
                    this.activeNavTab = tab;
                    const url = new URL(window.location);
                    url.searchParams.set('tab', tab);
                    window.history.pushState({}, '', url);
                },

                get filteredIndicators() {
                    if (this.filterStatus === 'all') return this.indicators;
                    if (this.filterStatus === 'terisi') return this.indicators.filter(i => i.volume > 0);
                    if (this.filterStatus === 'belum') return this.indicators.filter(i => i.volume === 0);
                    if (this.filterStatus === 'revisi') return this.indicators.filter(i => i.status === 'revisi');
                    return this.indicators;
                },

                get filteredLeaderboard() {
                    let list = [...this.leaderboard];
                    if (this.filterWilayah !== 'all') {
                        list = list.filter(k => k.wilayah.includes(this.filterWilayah));
                    }
                    if (this.searchTable.trim()) {
                        const q = this.searchTable.toLowerCase();
                        list = list.filter(k => k.name.toLowerCase().includes(q));
                    }
                    if (this.sortAsc) {
                        list.sort((a, b) => a.skor_total - b.skor_total);
                    } else {
                        list.sort((a, b) => b.skor_total - a.skor_total);
                    }
                    return list;
                },

                get totalPages() {
                    return Math.max(1, Math.ceil(this.filteredLeaderboard.length / this.pageSize));
                },

                get paginatedLeaderboard() {
                    const start = (this.currentPage - 1) * this.pageSize;
                    return this.filteredLeaderboard.slice(start, start + this.pageSize);
                },

                toggleSort() {
                    this.sortAsc = !this.sortAsc;
                    this.showNotificationToast(this.sortAsc ? 'Diurutkan dari nilai terendah' : 'Diurutkan dari nilai tertinggi');
                },

                updatePercent() {
                    if (this.selectedIndicator.target_min > 0) {
                        this.selectedIndicator.percent = Math.round((this.selectedIndicator.volume / this.selectedIndicator.target_min) * 100);
                        if (this.selectedIndicator.percent >= 100) {
                            this.selectedIndicator.compliance_status = 'Melampaui standar kuantitas';
                        } else if (this.selectedIndicator.percent > 0) {
                            this.selectedIndicator.compliance_status = 'Sebagian target terpenuhi';
                        } else {
                            this.selectedIndicator.compliance_status = 'Belum ada dokumen yang diunggah';
                        }
                    }
                },

                nextIndicator() {
                    const idx = this.indicators.findIndex(i => i.no === this.selectedIndicator.no);
                    if (idx !== -1 && idx < this.indicators.length - 1) {
                        this.selectedIndicator = this.indicators[idx + 1];
                    } else {
                        this.selectedIndicator = this.indicators[0];
                    }
                },

                saveChanges() {
                    this.showNotificationToast('Perubahan data butir ' + this.selectedIndicator.code + ' berhasil disimpan!');
                },

                testDriveLink() {
                    if (this.selectedIndicator.drive_url) {
                        window.open(this.selectedIndicator.drive_url, '_blank');
                        this.showNotificationToast('Membuka tautan dokumen pendukung Google Drive...');
                    } else {
                        this.showNotificationToast('Belum ada tautan Google Drive yang dicantumkan.');
                    }
                },

                downloadSummary() {
                    this.showNotificationToast('Menyiapkan berkas ringkasan evaluasi ' + this.activeKwarran.name + '...');
                },

                submitAllEviden() {
                    this.showNotificationToast('Seluruh berkas eviden berhasil dikirimkan ke Tim Asesor!');
                },

                exportPdf() {
                    this.showNotificationToast('Menghasilkan dokumen PDF Rekapitulasi Instrumen SAURAN 2026...');
                    setTimeout(() => window.print(), 800);
                },

                exportCsv() {
                    let csv = "Rank,Kwartir Ranting,Wilayah,Organisasi,Keuangan,Humas,Pramuka,Diklat,Skor Total,Predikat\n";
                    this.filteredLeaderboard.forEach(r => {
                        csv += `"${r.rank}","${r.name}","${r.wilayah}",${r.organisasi},${r.keuangan},${r.humas},${r.pramuka},${r.diklat},${r.skor_total},"${r.predikat}"\n`;
                    });
                    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                    const link = document.createElement("a");
                    link.href = URL.createObjectURL(blob);
                    link.setAttribute("download", "Rekapitulasi_SAURAN_2026.csv");
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    this.showNotificationToast('File Excel (CSV) berhasil diunduh.');
                },

                viewKwarranDetail(row) {
                    this.selectedRadarKwarran = row.name;
                    this.showNotificationToast('Menampilkan profil radar: ' + row.name);
                    window.scrollTo({ top: 300, behavior: 'smooth' });
                },

                onKwarranChange() {
                    this.showNotificationToast('Memuat data kwartir ranting terpilih...');
                },

                showNotificationToast(msg) {
                    this.toastMessage = msg;
                    this.toastVisible = true;
                    if (this.toastTimeout) clearTimeout(this.toastTimeout);
                    this.toastTimeout = setTimeout(() => {
                        this.toastVisible = false;
                    }, 3500);
                }
            };
        }
    </script>
</body>
</html>

