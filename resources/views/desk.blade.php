<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SAURAN Dashboard - Evaluasi Kwarran Tergiat</title>
    
    <link rel="shortcut icon" href="{{ asset('images/logo_sauran_transparent.png') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom scrollbar styling */
        .scrollbar-custom::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .scrollbar-custom::-webkit-scrollbar-track {
            background: #F1F5F9;
            border-radius: 4px;
        }
        .scrollbar-custom::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        .scrollbar-custom::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        /* Hide horizontal scrollbar while keeping touch scrolling functional */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .custom-select-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .custom-select {
            width: 100%;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        .custom-select:focus {
            outline: none;
            border-color: #056da5;
            box-shadow: 0 0 0 3px rgba(5, 109, 165, 0.2);
        }
        .select-arrow {
            position: absolute;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            pointer-events: none;
            color: #6b7280;
        }

        .print-only {
            display: none !important;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm 14mm 12mm 14mm;
            }
            body {
                background: #FFFFFF !important;
                color: #0F172A !important;
                font-size: 11px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            header, .no-print, .screen-only, button, input, select, textarea, .dropdown-menu {
                display: none !important;
            }
            .print-only {
                display: block !important;
                width: 100% !important;
            }
            .print-full {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
            }
            .page-break {
                page-break-before: always !important;
                break-before: page !important;
            }
            .avoid-break {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid !important;
                page-break-after: auto;
            }
            thead {
                display: table-header-group;
            }
        }
    </style>
</head>
<body style="background-color: #E0ECE1;"
      class="text-slate-800 font-sans antialiased min-h-screen selection:bg-[#1E5631] selection:text-white flex flex-col"
      x-data="sauranDashboard()"
      x-init="initDashboard()">

    <!-- ========================================================================= -->
    <!-- TOP NAVIGATION BAR (SAURAN Dashboard, Kwarran Selector, Entry Eviden, etc) -->
    <!-- ========================================================================= -->
    <header class="bg-white border-b border-stone-200/90 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-2 sm:gap-4">
                
                <!-- Left: Logo, Dashboard Title & Kwarran Active Badge -->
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

                    <!-- Kwarran Active Badge (Menunjukkan Kwarran Aktif Login, bukan pilihan) -->
                    <div class="min-w-0">
                        <div style="background-color: #10B981; color: #FFFFFF;"
                             class="px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-full text-xs sm:text-sm font-semibold flex items-center shadow-xs select-none max-w-[145px] xs:max-w-[190px] sm:max-w-[280px]"
                             title="Kwartir Ranting Aktif Login">
                            <span class="truncate text-left" x-text="activeKwarran.name">{{ $activeKwarran['name'] ?? 'Kwarran Babakan Madang' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Desktop Actions (ENTRY EVIDEN / DASHBOARD, RELOAD DATA, LOGOUT) -->
                <div class="hidden md:flex items-center gap-4 lg:gap-5 text-xs sm:text-sm font-bold no-print shrink-0">
                    <button type="button" 
                            @click="currentView = (currentView === 'entry_eviden' ? 'dashboard' : 'entry_eviden')"
                            style="color: #007A87;"
                            class="hover:underline tracking-wider uppercase transition cursor-pointer flex items-center gap-1.5 font-bold">
                        <svg x-show="currentView !== 'entry_eviden'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <svg x-show="currentView === 'entry_eviden'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span x-text="currentView === 'entry_eviden' ? 'DASHBOARD' : 'ENTRY EVIDEN'">ENTRY EVIDEN</span>
                    </button>

                    <button type="button" 
                            @click="reloadData()"
                            style="color: #007A87;"
                            class="hover:underline tracking-wider uppercase transition cursor-pointer flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>RELOAD DATA</span>
                    </button>

                    <span class="text-slate-300 font-light select-none">|</span>

                    <a href="{{ route('logout') }}" 
                       style="color: #EA580C;"
                       class="hover:underline tracking-wider uppercase transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>LOGOUT</span>
                    </a>
                </div>

                <!-- Right: Mobile Action Buttons & Hamburger Toggle (Screen < md) -->
                <div class="flex items-center gap-1 sm:gap-2 md:hidden no-print">
                    <!-- Quick Mobile Entry Eviden Button -->
                    <button type="button"
                            @click="currentView = 'entry_eviden'"
                            style="background-color: #007A87; color: #FFFFFF;"
                            class="p-2 rounded-lg text-xs font-semibold flex items-center justify-center shadow-xs transition"
                            title="Entry Eviden">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </button>

                    <!-- Mobile Menu Hamburger Button -->
                    <button type="button"
                            @click="mobileNavOpen = !mobileNavOpen"
                            class="p-2 rounded-lg text-slate-700 hover:bg-slate-100 transition focus:outline-none"
                            aria-label="Buka Menu Navigasi">
                        <svg x-show="!mobileNavOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileNavOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                <svg x-show="currentView !== 'entry_eviden'" class="w-4 h-4 text-[#007A87]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <svg x-show="currentView === 'entry_eviden'" class="w-4 h-4 text-[#007A87]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span x-text="currentView === 'entry_eviden' ? 'Kembali ke Dashboard' : 'Entry Eviden Berkas'">Entry Eviden Berkas</span>
            </button>

            <button type="button" 
                    @click="reloadData(); mobileNavOpen = false"
                    style="color: #007A87;"
                    class="w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-slate-50 text-xs font-bold uppercase transition text-left">
                <svg class="w-4 h-4 text-[#007A87]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span>Reload Data Default</span>
            </button>

            <button type="button" 
                    @click="exportPdf(); mobileNavOpen = false"
                    style="color: #0284C7;"
                    class="w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-slate-50 text-xs font-bold uppercase transition text-left">
                <svg class="w-4 h-4 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Cetak / Export PDF</span>
            </button>

            <div class="pt-2 border-t border-slate-100">
                <a href="{{ route('logout') }}" 
                   style="color: #EA580C;"
                   class="w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-orange-50 text-xs font-bold uppercase transition">
                    <svg class="w-4 h-4 text-[#EA580C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>LOGOUT</span>
                </a>
            </div>
        </div>
    </header>

    <!-- ========================================================================= -->
    <!-- MAIN CONTENT CONTAINER -->
    <!-- ========================================================================= -->
    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-6 print-full grow w-full">
        
        <!-- ===================================================================== -->
        <!-- VIEW 1: DASHBOARD (GRAFIK, TABEL INDIKATOR & REKAPITULASI RESMI)      -->
        <!-- ===================================================================== -->
        <div x-show="currentView === 'dashboard'" x-cloak class="space-y-6">
            
            <!-- Executive Hero Card -->
            <section class="screen-only bg-white rounded-2xl border border-stone-200 shadow-xs p-4 sm:p-6 mb-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                    <!-- Left: Identity, Title & Context -->
                    <div>
                        <span class="sr-only">EVALUASI KWARRAN TERGIAT</span>
                        <div class="text-xs text-stone-500 font-semibold mb-1">Kwartir Cabang Kabupaten Bogor</div>
                        <h2 class="text-xl sm:text-2xl font-black text-[#1E5631] tracking-tight uppercase" x-text="activeKwarran.name">
                            {{ $activeKwarran['name'] ?? 'KWARRAN BABAKAN MADANG' }}
                        </h2>
                        <p class="text-xs text-stone-500 mt-1">
                            Sistem Terpadu Penilaian Mandiri & Verifikasi Asesor Lapangan
                        </p>
                    </div>

                    <!-- Right: Assessment Mode Switcher -->
                    <div class="flex items-center gap-3 self-stretch lg:self-auto justify-end">
                        <!-- Mode Segmented Switcher -->
                        <div class="inline-flex items-center bg-stone-100 p-1 rounded-xl border border-stone-200 text-xs font-semibold">
                            <!-- Penilaian Mandiri Button -->
                            <button type="button"
                                    @click="setAssessmentType('mandiri')"
                                    class="px-4 py-2 rounded-lg transition cursor-pointer flex items-center gap-2 font-bold select-none"
                                    :class="assessmentType === 'mandiri' 
                                        ? 'bg-[#1E5631] text-white shadow-xs' 
                                        : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                                <span class="w-2 h-2 rounded-full" :class="assessmentType === 'mandiri' ? 'bg-emerald-400' : 'bg-transparent'"></span>
                                <span>Penilaian Mandiri</span>
                            </button>

                            <!-- Penilaian Akhir Button -->
                            <button type="button"
                                    @click="setAssessmentType('akhir')"
                                    class="px-4 py-2 rounded-lg transition cursor-pointer flex items-center gap-2 font-bold select-none"
                                    :class="assessmentType === 'akhir' 
                                        ? 'bg-[#382214] text-white shadow-xs' 
                                        : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                                <span class="w-2 h-2 rounded-full" :class="assessmentType === 'akhir' ? 'bg-amber-400' : 'bg-transparent'"></span>
                                <span>Penilaian Akhir</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 1: Executive KPI Scoreboard (4-Card Grid) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 screen-only">
                
                <!-- KPI Card 1: Total Skor Aktif -->
                <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">TOTAL SKOR SAAT INI</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border"
                                  :class="assessmentType === 'mandiri' 
                                      ? 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]' 
                                      : 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]'"
                                  x-text="assessmentType === 'mandiri' ? 'Mandiri' : 'Asesor Akhir'">
                            </span>
                        </div>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-3xl sm:text-4xl font-extrabold font-mono text-stone-900 tracking-tight tabular-nums"
                                  x-text="formatScore(totalScore)">
                                {{ number_format($initialCategoryScores['organisasi'] ?? 0, 2) }}
                            </span>
                            <span class="text-xs text-stone-500 font-semibold font-mono">/ 100 Poin</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100">
                        <div class="w-full bg-stone-100 h-2 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500"
                                 :class="assessmentType === 'mandiri' ? 'bg-[#1E5631]' : 'bg-[#61381E]'"
                                 :style="'width: ' + Math.min(100, Math.max(2, totalScore)) + '%'"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-stone-500 mt-2">
                            <span>Akumulasi 5 Bidang</span>
                            <span class="font-mono font-semibold" x-text="formatScore(totalScore) + '%'"></span>
                        </div>
                    </div>
                </div>

                <!-- KPI Card 2: Kelengkapan Eviden Keseluruhan -->
                <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">KELENGKAPAN EVIDEN</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold font-mono bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC]"
                                  x-text="allEvidenProgress.percent + '% Lengkap'">
                            </span>
                        </div>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-3xl sm:text-4xl font-extrabold font-mono text-stone-900 tracking-tight tabular-nums"
                                  x-text="allEvidenProgress.filled">
                                0
                            </span>
                            <span class="text-xs text-stone-500 font-semibold">
                                dari <span class="font-mono font-bold" x-text="allEvidenProgress.total">0</span> indikator
                            </span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100">
                        <div class="w-full bg-stone-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-[#1E5631] h-full rounded-full transition-all duration-500"
                                 :style="'width: ' + allEvidenProgress.percent + '%'"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-stone-500 mt-2">
                            <span>Status Pengisian</span>
                            <span class="font-medium text-stone-600" x-text="allEvidenProgress.unfilled + ' belum diisi'"></span>
                        </div>
                    </div>
                </div>

                <!-- KPI Card 3: Komparasi Mandiri vs Asesor -->
                <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">KOMPARASI PENILAIAN</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-stone-100 text-stone-600 border border-stone-200">
                                2 Mode
                            </span>
                        </div>
                        <div class="space-y-1.5 mt-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-stone-600 font-medium flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-[#1E5631]"></span> Mandiri:
                                </span>
                                <span class="font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(totalScoreMandiri)">0.00</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-stone-600 font-medium flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-[#61381E]"></span> Asesor:
                                </span>
                                <span class="font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(totalScoreAkhir)">0.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                        <span class="text-stone-500 text-[11px]">Selisih (Gap):</span>
                        <span class="font-mono font-bold px-2 py-0.5 rounded-md text-[11px]"
                              :class="(totalScoreAkhir - totalScoreMandiri) >= 0 
                                  ? 'bg-[#EAF3ED] text-[#1E5631]' 
                                  : 'bg-amber-50 text-amber-800'"
                              x-text="((totalScoreAkhir - totalScoreMandiri) >= 0 ? '+' : '') + formatScore(totalScoreAkhir - totalScoreMandiri) + ' Poin'">
                        </span>
                    </div>
                </div>

                <!-- KPI Card 4: Bidang Unggulan -->
                <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">BIDANG UNGGULAN</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                Tertinggi
                            </span>
                        </div>
                        <div class="mt-1">
                            <div class="text-lg font-black text-stone-900 tracking-tight truncate uppercase" x-text="topBidang.name">
                                ORGANISASI
                            </div>
                            <div class="flex items-baseline gap-1 text-xs text-stone-500 mt-0.5">
                                <span>Capaian:</span>
                                <span class="font-mono font-extrabold text-[#1E5631] text-sm tabular-nums" x-text="formatScore(topBidang.score) + ' Poin'">
                                    5.00 Poin
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between">
                        <button type="button"
                                @click="setActiveTab(topBidang.id); scrollToAspek()"
                                class="text-xs font-bold text-[#1E5631] hover:text-[#164225] hover:underline cursor-pointer inline-flex items-center gap-1">
                            <span>Lihat Rincian</span>
                            <span>&rarr;</span>
                        </button>
                        <span class="text-[11px] text-stone-400 font-mono">Top Performer</span>
                    </div>
                </div>

            </div>

            <!-- Section 2: Charts & Comparative Matrix Side by Side -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 mb-8 screen-only">
                
                <!-- Left: Nilai Kwartir Ranting (Horizontal Bar Chart) -->
                <div class="lg:col-span-7 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-stone-100">
                            <div>
                                <h3 class="text-base sm:text-lg font-extrabold text-stone-900 tracking-tight uppercase">
                                    NILAI KWARTIR RANTING
                                </h3>
                                <p class="text-xs text-stone-500">
                                    Grafik Akumulasi Capaian Nilai Kwartir Ranting
                                </p>
                            </div>
                            <div class="flex items-center gap-2 text-xs">
                                <span class="w-3.5 h-3 bg-[#1E5631] rounded-xs inline-block"></span>
                                <span class="font-semibold text-stone-700 text-xs">Nilai</span>
                            </div>
                        </div>

                        <div style="height: 280px;" class="relative w-full flex items-center justify-center">
                            <canvas id="barChartCanvas"></canvas>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                        <span>Skor Terhitung: <strong class="text-stone-800 font-mono font-bold" x-text="formatScore(totalScore)">5.00</strong> Poin</span>
                        <span class="font-mono text-[11px] font-semibold text-stone-600 uppercase" x-text="activeKwarran.name">KWARRAN BABAKAN MADANG</span>
                    </div>
                </div>

                <!-- Right: Radar Chart & Comparative Matrix Table (5 Cols) -->
                <div class="lg:col-span-5 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3 pb-3 border-b border-stone-100">
                            <h3 class="text-base font-extrabold text-stone-900 tracking-tight uppercase"
                                x-text="assessmentType === 'mandiri' ? 'HASIL PENILAIAN MANDIRI' : 'HASIL NILAI AKHIR'">
                                HASIL NILAI AKHIR
                            </h3>
                            <span class="text-[11px] font-bold uppercase tracking-wider font-mono px-2 py-0.5 rounded-full border transition-colors"
                                  :class="assessmentType === 'mandiri' 
                                      ? 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]' 
                                      : 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]'"
                                  x-text="assessmentType === 'mandiri' ? 'Mandiri (Kwartir Ranting)' : 'Verifikasi Tim Asesor'">
                                {{ $cmode === '2026_final' ? 'Verifikasi Tim Asesor' : 'Mandiri (Kwartir Ranting)' }}
                            </span>
                        </div>

                        <div class="w-full mx-auto" style="height: 200px;">
                            <canvas id="radarChartCanvas"></canvas>
                        </div>

                        <!-- 5-Bidang Matrix Table -->
                        <div class="overflow-x-auto mt-3">
                            <table class="w-full border-collapse text-xs">
                                <thead>
                                    <tr class="bg-[#382214] text-white">
                                        <th class="p-2.5 text-left font-bold uppercase tracking-wider rounded-l-lg">BIDANG PENILAIAN</th>
                                        <th class="p-2.5 text-center font-bold uppercase tracking-wider w-16">BOBOT</th>
                                        <th class="p-2.5 text-center font-bold uppercase tracking-wider w-20 rounded-r-lg">NILAI</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-100">
                                    @foreach ($categories as $cat)
                                    <tr class="hover:bg-stone-50/60 transition-colors">
                                        <td class="p-2.5 text-stone-800 font-semibold uppercase">{{ $cat['tab_name'] }}</td>
                                        <td class="p-2.5 text-center font-mono text-stone-500 font-medium">
                                            {{ $cat['weight_label'] ?? (number_format($cat['weight'], 2) . ' %') }}
                                        </td>
                                        <td class="p-2.5 text-center font-mono font-bold text-stone-900 tabular-nums"
                                            x-text="formatScore(categoryScores['{{ $cat['id'] }}'])">
                                            {{ number_format($initialCategoryScores[$cat['id']] ?? 0, 2) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="font-bold bg-stone-100 border-t-2 border-stone-200">
                                        <td class="p-2.5 text-stone-900 uppercase">TOTAL</td>
                                        <td class="p-2.5 text-center font-mono text-stone-600">
                                            {{ number_format(array_sum(array_column($categories, 'weight')), 2) }}%
                                        </td>
                                        <td class="p-2.5 text-center font-mono font-extrabold text-sm tabular-nums"
                                            :class="assessmentType === 'mandiri' ? 'text-[#1E5631]' : 'text-[#61381E]'"
                                            x-text="formatScore(totalScore)">
                                            {{ number_format(array_sum($initialCategoryScores), 2) }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Section 3: Nilai Indikator Per Bidang (Tabs & Modern Table) -->
            <section class="bg-white p-5 sm:p-6 rounded-2xl border border-stone-200 shadow-xs mb-8 screen-only" id="aspekSection">
                <div class="mb-6 pb-4 border-b border-stone-100">
                    <h2 class="text-lg sm:text-xl font-extrabold text-stone-900 tracking-tight uppercase">
                        NILAI INDIKATOR PER BIDANG
                    </h2>
                    <p class="font-mono text-stone-500 italic text-xs sm:text-sm mt-0.5" x-text="currentCategorySubtitle"></p>
                </div>

                <!-- Tab Buttons (ORGANISASI, KEU-ADM-SAR, HUMAS-ABDIMAS, PRAMUKA, DIKLAT) -->
                <div class="bg-stone-100 p-1.5 rounded-xl border border-stone-200 mb-6 flex flex-wrap gap-1.5 overflow-x-auto no-scrollbar" id="tabContainer">
                    <template x-for="cat in categories" :key="cat.id">
                        <button type="button" 
                                @click="setActiveTab(cat.id)"
                                class="flex-1 py-2.5 px-3 text-xs font-bold rounded-lg transition cursor-pointer text-center min-h-[38px] shrink-0 min-w-[120px] flex items-center justify-center gap-2 select-none"
                                :class="activeTab === cat.id 
                                    ? 'bg-[#1E5631] text-white shadow-xs' 
                                    : 'bg-white/70 text-stone-700 hover:text-stone-900 hover:bg-white border border-stone-200/50'">
                            <span x-text="cat.tab_name"></span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded font-mono font-normal"
                                  :class="activeTab === cat.id ? 'bg-white/20 text-white' : 'bg-stone-200 text-stone-600'"
                                  x-text="cat.weight + '%'">
                            </span>
                        </button>
                    </template>
                </div>

                <!-- Tab Table Container -->
                <div class="overflow-x-auto rounded-xl border border-stone-200">
                    <table class="min-w-full text-sm text-left border-collapse">
                        <thead class="text-xs uppercase bg-[#382214] text-white">
                            <tr>
                                <th class="px-4 py-3.5 w-14 text-center font-bold">#</th>
                                <th class="px-4 py-3.5 font-bold">Indikator Penilaian</th>
                                <th class="px-4 py-3.5 text-center w-24 font-bold">Bobot</th>
                                <th class="px-4 py-3.5 text-center w-36 font-bold">Volume / Frekuensi</th>
                                <th class="px-4 py-3.5 text-right w-28 font-bold">Nilai Bobot</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-stone-700">
                            <template x-for="(ind, idx) in currentIndicators" :key="ind.no">
                                <tr class="hover:bg-stone-50 transition-colors"
                                    :class="idx % 2 === 0 ? 'bg-white' : 'bg-stone-50/40'">
                                    <td class="px-4 py-3.5 text-center font-mono text-xs text-stone-500" x-text="ind.no"></td>
                                    <td class="px-4 py-3.5 font-medium text-stone-900 text-xs sm:text-sm" x-text="cleanIndicatorName(ind.name)"></td>
                                    <td class="px-4 py-3.5 text-center font-mono text-xs text-stone-600" x-text="ind.bobot + '%'"></td>
                                    <td class="px-4 py-3.5 text-center font-mono font-bold text-xs sm:text-sm text-stone-800"
                                        x-text="ind.volume">
                                        0
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono font-bold text-xs sm:text-sm tabular-nums"
                                        :class="ind.nilai > 0 ? 'text-[#1E5631]' : 'text-stone-400'"
                                        x-text="formatScore(ind.nilai)">
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot class="border-t-2 border-stone-200 bg-stone-50 text-stone-800 text-xs sm:text-sm">
                            <tr class="font-semibold border-b border-stone-200">
                                <td class="px-4 py-3" colspan="4">Subtotal Nilai Mentah Indikator</td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(currentCategoryRawTotal)">0.00</td>
                            </tr>
                            <tr class="font-extrabold bg-[#FAF8F5]">
                                <td class="px-4 py-3.5 text-stone-900" colspan="4">
                                    <span>Nilai Akhir Berbobot Bidang Ini</span>
                                    <span class="font-normal text-xs text-stone-500 ml-1.5">(Subtotal x Bobot Bidang)</span>
                                </td>
                                <td class="px-4 py-3.5 text-right font-mono font-black text-[#1E5631] text-base tabular-nums" x-text="formatScore(currentCategoryFinalScore)">0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <!-- Bottom Action Hub (Export PDF & Kembali ke Atas / Dashboard) -->
            <div class="max-w-7xl mx-auto w-full px-4 mb-8 flex flex-col items-center justify-center gap-3 no-print screen-only">
                <button type="button" @click="exportPdf()"
                        class="w-full sm:w-auto px-8 py-3 bg-[#1E5631] hover:bg-[#164225] text-white rounded-xl shadow-xs hover:shadow-md font-bold cursor-pointer transition text-sm inline-flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Export To PDF</span>
                </button>

                <button type="button" @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        class="w-full sm:w-auto px-6 py-2.5 bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 hover:text-stone-900 rounded-xl text-xs font-bold cursor-pointer transition inline-flex items-center justify-center gap-2 shadow-2xs">
                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                    <span>Kembali ke Atas Dashboard</span>
                </button>
            </div>

            <!-- Footer -->
            <footer class="py-6 text-center text-xs text-stone-500 no-print screen-only border-t border-stone-200/60 mt-12">
                <div class="font-medium text-stone-600">Bidang Komunikasi, Media dan Teknologi Informasi.</div>
                <div>Kwartir Cabang Gerakan Pramuka Kabupaten Bogor &copy; {{ date('Y') }}</div>
            </footer>

        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 2: ENTRY EVIDEN (INPUT DATA EVALUASI PER BIDANG & INDIKATOR)     -->
        <!-- ===================================================================== -->
        <div x-show="currentView === 'entry_eviden'" x-cloak x-transition:enter="transition duration-150" class="space-y-6">
            
            <!-- Accessible Semantic Header for Screen Readers & Tests -->
            <h2 class="sr-only">INPUT DATA EVALUASI</h2>

            <!-- Info Banner Mode Aktif -->
            <div class="bg-white rounded-2xl shadow-2xs border border-stone-200 p-3.5 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Kwartir Ranting:</span>
                    <span class="px-3 py-1 bg-stone-100 text-stone-700 border border-stone-200 rounded-lg font-bold text-xs uppercase"
                          x-text="activeKwarran.name">
                        KWARRAN BABAKAN MADANG
                    </span>
                </div>
                <div class="sr-only">
                    <span>Peran Akun:</span>
                    <span>{{ ($userRole ?? 'kwarran') === 'asesor' ? 'Tim Penilai (Asesor)' : 'Pengurus Ranting (Mandiri)' }}</span>
                </div>
            </div>

            <!-- Segmented Control Tabs & Progress Tracker -->
            <div class="bg-white rounded-2xl shadow-2xs border border-stone-200 p-4 sm:p-6">
                
                <!-- Modern Segmented Tabs: Swipeable di mobile, 5-kolom grid di tablet/desktop -->
                <div class="overflow-x-auto no-scrollbar flex sm:grid sm:grid-cols-5 rounded-xl p-1.5 mb-6 gap-1 bg-[#382214] shadow-inner" id="tabContainerEviden">
                    <template x-for="cat in categories" :key="cat.id">
                        <button type="button"
                                @click="setActiveTab(cat.id)"
                                class="shrink-0 sm:shrink min-w-[125px] sm:min-w-0 py-2.5 px-3 text-xs font-bold rounded-lg transition-all duration-200 cursor-pointer text-center min-h-[40px] flex items-center justify-center gap-1.5"
                                :class="activeTab === cat.id 
                                    ? 'bg-white text-[#1E5631] shadow-sm font-extrabold' 
                                    : 'text-stone-300 hover:text-white hover:bg-white/10 font-bold'">
                            <span x-text="cat.tab_name"></span>
                        </button>
                    </template>
                </div>

                <!-- Subtitle & Dynamic 100% Reactive Progress Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-stone-200">
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900" x-text="currentCategoryTitle"></h3>
                        <p class="text-xs text-stone-500 mt-0.5" x-text="currentCategorySubtitle"></p>
                    </div>

                    <!-- Dynamic Progress Tracker (100% Reactive dari array indikator aktif) -->
                    <div class="flex items-center gap-3 shrink-0 bg-[#FAF8F5] border border-stone-200 px-3.5 py-2 rounded-xl">
                        <div class="text-right">
                            <span class="block text-[11px] font-bold text-slate-800">
                                <span x-text="currentProgress.filled"></span> dari <span x-text="currentProgress.total"></span> Terisi
                            </span>
                            <span class="block text-[10px] text-stone-500 font-medium" x-text="currentProgress.percent + '% Selesai'"></span>
                        </div>
                        <div class="w-24 sm:w-28 h-2.5 bg-stone-200 rounded-full overflow-hidden">
                            <div class="h-full bg-[#1E5631] transition-all duration-500 rounded-full"
                                 :style="'width: ' + currentProgress.percent + '%'"></div>
                        </div>
                    </div>
                </div>

                <!-- Triage Filter Chips Bar -->
                <div class="flex flex-wrap items-center justify-between gap-2.5 mb-5">
                    <div class="inline-flex p-1 rounded-xl bg-stone-100 border border-stone-200 text-xs gap-1">
                        <button type="button"
                                @click="activeFilter = 'all'"
                                class="px-3 py-1.5 rounded-lg font-bold transition flex items-center gap-1.5 cursor-pointer"
                                :class="activeFilter === 'all' 
                                    ? 'bg-white text-slate-900 shadow-2xs font-extrabold' 
                                    : 'text-stone-600 hover:text-slate-900'">
                            <span>Semua</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-stone-200 font-mono font-bold"
                                  x-text="currentProgress.total"></span>
                        </button>

                        <button type="button"
                                @click="activeFilter = 'unfilled'"
                                class="px-3 py-1.5 rounded-lg font-bold transition flex items-center gap-1.5 cursor-pointer"
                                :class="activeFilter === 'unfilled' 
                                    ? 'bg-white text-[#61381E] shadow-2xs font-extrabold' 
                                    : 'text-stone-600 hover:text-slate-900'">
                            <span>Belum Diisi</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono font-bold"
                                  :class="activeFilter === 'unfilled' ? 'bg-[#F5EDE4] text-[#61381E]' : 'bg-stone-200 text-stone-600'"
                                  x-text="currentProgress.unfilled"></span>
                        </button>

                        <button type="button"
                                @click="activeFilter = 'filled'"
                                class="px-3 py-1.5 rounded-lg font-bold transition flex items-center gap-1.5 cursor-pointer"
                                :class="activeFilter === 'filled' 
                                    ? 'bg-white text-[#1E5631] shadow-2xs font-extrabold' 
                                    : 'text-stone-600 hover:text-slate-900'">
                            <span>Sudah Diisi</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono font-bold"
                                  :class="activeFilter === 'filled' ? 'bg-[#EAF3ED] text-[#1E5631]' : 'bg-stone-200 text-stone-600'"
                                  x-text="currentProgress.filled"></span>
                        </button>
                    </div>

                    <span class="text-xs text-stone-500 font-medium" x-show="activeFilter !== 'all'">
                        Menampilkan <span class="font-bold text-slate-800" x-text="filteredEvidenList.length"></span> dari <span x-text="currentProgress.total"></span> indikator
                    </span>
                </div>

                <!-- Indicator Rows List (Streamlined Unified Card, No Nested Boxes) -->
                <div class="space-y-3.5">
                    <template x-for="(item, idx) in filteredEvidenList" :key="item.id || item.no">
                        <div :id="'item-card-' + item.id"
                             class="rounded-xl border transition-all duration-200 overflow-hidden bg-white"
                             :class="isAccordionOpen(item.id) 
                                 ? 'border-[#1E5631]/60 shadow-md ring-1 ring-[#1E5631]/20' 
                                 : 'border-stone-200 hover:border-stone-300 hover:shadow-2xs'">
                            
                            <!-- Card Header Row -->
                            <button type="button"
                                    @click="toggleAccordion(item.id)"
                                    class="w-full p-4 text-sm font-semibold text-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-left cursor-pointer transition select-none"
                                    :class="isAccordionOpen(item.id) ? 'bg-[#FAF8F5]/60 border-b border-stone-200' : 'bg-white'">
                                
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-7 h-7 rounded-lg text-xs font-mono font-bold flex items-center justify-center shrink-0 border"
                                          :class="item.no % 2 === 1 
                                              ? 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]' 
                                              : 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]'"
                                          x-text="item.no < 10 ? '0' + item.no : item.no"></span>
                                    <span class="font-bold text-slate-900 truncate text-sm" x-text="cleanIndicatorName(item.indikator)"></span>
                                </div>

                                <div class="flex items-center gap-2 shrink-0" @click.stop>
                                    <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full border"
                                          :class="getItemStatusBadgeClass(item)"
                                          x-text="getItemStatusLabel(item)"></span>

                                    <span class="px-2.5 py-0.5 text-[10px] font-mono font-bold rounded-md bg-stone-50 text-slate-700 border border-stone-200"
                                          x-text="'Bobot: ' + item.bobot + '%'"></span>

                                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 ml-1"
                                         :class="isAccordionOpen(item.id) ? 'rotate-180 text-[#1E5631]' : ''"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </button>

                            <!-- Expanded Body: 2-Kolom Berdampingan Rapi & Responsif -->
                            <div x-show="isAccordionOpen(item.id)" 
                                 x-cloak
                                 class="space-y-0 border-t border-stone-200">
                                
                                <!-- Requirement Strip -->
                                <div class="mx-4 sm:mx-6 mt-4 p-3.5 rounded-xl bg-[#FAF8F5] border border-[#DECFC2]/70 text-xs flex items-start gap-2.5">
                                    <svg class="w-4 h-4 text-[#61381E] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <div class="text-xs leading-relaxed">
                                        <span class="font-bold text-[#61381E] uppercase tracking-wider text-[10px] mr-1">Dokumen Eviden Fisik:</span>
                                        <span class="text-slate-700 font-normal" x-text="item.eviden_desc || 'Dokumen fisik / laporan pendukung'"></span>
                                    </div>
                                </div>

                                <!-- 2-Kolom Komparasi Berdampingan (Tanpa Garis Bug/Nabrak) -->
                                <div class="p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6">
                                    
                                    <!-- PANEL KIRI: PENILAIAN MANDIRI (KWARTIR RANTING) -->
                                    <div class="rounded-xl border p-4 sm:p-5 flex flex-col justify-between space-y-4 transition"
                                         :class="userRole !== 'asesor' 
                                             ? 'bg-white border-[#C4DFCC] shadow-2xs ring-1 ring-[#1E5631]/10' 
                                             : 'bg-stone-50/70 border-stone-200'">
                                        
                                        <div>
                                            <div class="flex items-center justify-between pb-2.5 mb-3.5 border-b"
                                                 :class="userRole !== 'asesor' ? 'border-stone-100' : 'border-stone-200/80'">
                                                <span class="text-xs font-bold uppercase tracking-wider text-[#1E5631] flex items-center gap-1.5">
                                                    <span class="w-2 h-2 rounded-full bg-[#1E5631]"></span>
                                                    <span>Penilaian Mandiri (Kwartir Ranting)</span>
                                                </span>
                                            </div>

                                            <div class="space-y-3.5 text-xs">
                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Volume / Frekuensi</label>
                                                    <input type="number"
                                                           x-model.number="item.vol_mandiri"
                                                           @input="recalculateScores()"
                                                           :disabled="userRole === 'asesor'"
                                                           :class="userRole !== 'asesor' 
                                                               ? 'bg-white border-stone-300 focus:border-[#1E5631] focus:ring-2 focus:ring-[#1E5631]/20 text-slate-900 cursor-text' 
                                                               : 'bg-stone-100 border-stone-200 text-stone-600 cursor-not-allowed select-none font-semibold'"
                                                           class="w-full p-2.5 border rounded-lg outline-none transition font-mono font-medium"
                                                           placeholder="Volume angka...">
                                                </div>

                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Eviden (Link Google Drive)</label>
                                                    <div class="relative flex items-center">
                                                        <input type="text"
                                                               x-model="item.url_mandiri"
                                                               :disabled="userRole === 'asesor'"
                                                               :class="userRole !== 'asesor' 
                                                                   ? 'bg-white border-stone-300 focus:border-[#1E5631] focus:ring-2 focus:ring-[#1E5631]/20 text-slate-900 cursor-text' 
                                                                   : 'bg-stone-100 border-stone-200 text-stone-600 cursor-not-allowed select-all pr-24'"
                                                               class="w-full p-2.5 border rounded-lg outline-none transition text-xs font-sans"
                                                               placeholder="https://drive.google.com/...">
                                                        
                                                        <button type="button"
                                                                x-show="userRole === 'asesor'"
                                                                @click="copyUrl(item.url_mandiri, item.id)"
                                                                :disabled="!item.url_mandiri"
                                                                title="Salin link Google Drive"
                                                                class="absolute right-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold transition flex items-center gap-1.5 cursor-pointer shadow-2xs border"
                                                                :class="copiedItemId === item.id 
                                                                    ? 'bg-emerald-600 text-white border-emerald-600' 
                                                                    : 'bg-white hover:bg-stone-50 text-slate-700 border-stone-300 disabled:opacity-40 disabled:cursor-not-allowed'">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path x-show="copiedItemId !== item.id" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                                                <path x-show="copiedItemId === item.id" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            <span x-text="copiedItemId === item.id ? 'Tersalin!' : 'Copy'"></span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Keterangan Mandiri</label>
                                                    <textarea x-model="item.note_mandiri"
                                                              :disabled="userRole === 'asesor'"
                                                              :class="userRole !== 'asesor' 
                                                                  ? 'bg-white border-stone-300 focus:border-[#1E5631] focus:ring-2 focus:ring-[#1E5631]/20 text-slate-900 cursor-text' 
                                                                  : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none'"
                                                              class="w-full p-2.5 border rounded-lg outline-none transition"
                                                              rows="2"
                                                              placeholder="Keterangan dokumen eviden..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="userRole !== 'asesor'" class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-stone-100">
                                            <button type="button"
                                                    @click="saveEvidenItem(item, 'mandiri')"
                                                    :disabled="savingItemId === (item.id + '-mandiri')"
                                                    class="px-5 py-2.5 bg-[#1E5631] hover:bg-[#164326] disabled:opacity-60 text-white text-xs font-bold uppercase rounded-lg shadow-xs transition cursor-pointer flex items-center gap-1.5">
                                                <svg x-show="savingItemId === (item.id + '-mandiri')" class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                                </svg>
                                                <span x-text="savingItemId === (item.id + '-mandiri') ? 'Menyimpan...' : 'SIMPAN'"></span>
                                            </button>

                                            <button type="button"
                                                    @click="saveAndNext(item, 'mandiri')"
                                                    :disabled="savingItemId === (item.id + '-mandiri')"
                                                    class="px-5 py-2.5 bg-[#FAF8F5] hover:bg-[#F5EDE4] text-[#1E5631] border border-[#C4DFCC] disabled:opacity-60 text-xs font-bold uppercase rounded-lg shadow-xs transition cursor-pointer flex items-center gap-1">
                                                <span>Simpan & Lanjut</span>
                                                <span>&rarr;</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- PANEL KANAN: HASIL EVALUASI ASESOR -->
                                    <div class="rounded-xl border p-4 sm:p-5 flex flex-col justify-between space-y-4 transition"
                                         :class="userRole === 'asesor' 
                                             ? 'bg-white border-[#DECFC2] shadow-2xs ring-1 ring-[#61381E]/10' 
                                             : 'bg-stone-50/70 border-stone-200'">
                                        
                                        <div>
                                            <div class="flex items-center justify-between pb-2.5 mb-3.5 border-b"
                                                 :class="userRole === 'asesor' ? 'border-stone-100' : 'border-stone-200/80'">
                                                <span class="text-xs font-bold uppercase tracking-wider text-[#61381E] flex items-center gap-1.5">
                                                    <span class="w-2 h-2 rounded-full bg-[#61381E]"></span>
                                                    <span>Hasil Evaluasi Asesor</span>
                                                </span>
                                            </div>

                                            <div class="space-y-3.5 text-xs">
                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Volume / Frekuensi Terverifikasi</label>
                                                    <input type="number"
                                                           x-model.number="item.vol_asesor"
                                                           @input="recalculateScores()"
                                                           :disabled="userRole !== 'asesor'"
                                                           :class="userRole === 'asesor' 
                                                               ? 'bg-white border-stone-300 focus:border-[#61381E] focus:ring-2 focus:ring-[#61381E]/20 text-slate-900 cursor-text' 
                                                               : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none font-semibold'"
                                                           class="w-full p-2.5 border rounded-lg outline-none transition font-mono font-medium"
                                                           placeholder="Volume hasil verifikasi...">
                                                </div>

                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Catatan Asesor</label>
                                                    <textarea x-model="item.note_asesor"
                                                              :disabled="userRole !== 'asesor'"
                                                              :class="userRole === 'asesor' 
                                                                  ? 'bg-white border-stone-300 focus:border-[#61381E] focus:ring-2 focus:ring-[#61381E]/20 text-slate-900 cursor-text' 
                                                                  : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none'"
                                                              class="w-full p-2.5 border rounded-lg outline-none transition"
                                                              rows="2"
                                                              placeholder="Catatan hasil verifikasi berkas..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="userRole === 'asesor'" class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-stone-100">
                                            <button type="button"
                                                    @click="saveEvidenItem(item, 'akhir')"
                                                    :disabled="savingItemId === (item.id + '-akhir')"
                                                    class="px-5 py-2.5 bg-[#61381E] hover:bg-[#4D2C17] disabled:opacity-60 text-white text-xs font-bold uppercase rounded-lg shadow-xs transition cursor-pointer flex items-center gap-1.5">
                                                <svg x-show="savingItemId === (item.id + '-akhir')" class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                                </svg>
                                                <span x-text="savingItemId === (item.id + '-akhir') ? 'Menyimpan...' : 'SIMPAN HASIL EVALUASI ASESOR'"></span>
                                            </button>

                                            <button type="button"
                                                    @click="saveAndNext(item, 'akhir')"
                                                    :disabled="savingItemId === (item.id + '-akhir')"
                                                    class="px-5 py-2.5 bg-[#FAF8F5] hover:bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2] disabled:opacity-60 text-xs font-bold uppercase rounded-lg shadow-xs transition cursor-pointer flex items-center gap-1">
                                                <span>Simpan & Lanjut</span>
                                                <span>&rarr;</span>
                                            </button>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </template>

                    <!-- Empty State saat filter tidak menemukan hasil -->
                    <div x-show="filteredEvidenList.length === 0" 
                         x-cloak
                         class="p-8 text-center bg-stone-50 rounded-xl border border-dashed border-stone-300">
                        <p class="text-xs font-semibold text-stone-600">Tidak ada indikator pada filter ini.</p>
                        <button type="button" 
                                @click="activeFilter = 'all'" 
                                class="mt-2 text-xs font-bold text-[#1E5631] hover:underline cursor-pointer">
                            Tampilkan Semua Indikator
                        </button>
                    </div>

                </div>

            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- PRINT / PDF VIEW: LENGKAP SEMUA 5 BIDANG PENILAIAN & REKAPITULASI RESMI   -->
        <!-- Hanya muncul saat dicetak atau diekspor ke PDF (window.print())           -->
        <!-- ========================================================================= -->
        <div class="print-only w-full">
            
            <!-- ========================================== -->
            <!-- HALAMAN 1: KOP RESMI & REKAPITULASI 5 BIDANG -->
            <!-- ========================================== -->
            <div class="print-page pb-6">
                <!-- Kop Surat Resmi -->
                <div class="pb-3 border-b-2 border-slate-900 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/logo_sauran_transparent.png') }}" 
                             alt="Logo SAURAN" 
                             class="h-16 w-16 object-contain shrink-0"
                             onerror="this.src='{{ asset('images/logo_sauran.png') }}'">
                        <div>
                            <h1 class="text-sm font-black uppercase text-slate-900 leading-tight tracking-wide">
                                GERAKAN PRAMUKA KWARTIR CABANG KABUPATEN BOGOR
                            </h1>
                            <h2 class="text-xs font-bold uppercase text-slate-700 mt-0.5">
                                SISTEM APLIKASI UNGGAH REKAPITULASI AKREDITASI PENILAIAN (SAURAN)
                            </h2>
                            <p class="text-[10px] text-slate-500 mt-0.5">
                                Sekretariat: Jl. Raya Tegar Beriman, Cibinong, Kabupaten Bogor - Jawa Barat
                            </p>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="inline-block text-[10px] font-mono font-bold px-2 py-0.5 bg-slate-100 border border-slate-300 rounded text-slate-800">
                            LEMBAR REKAPITULASI
                        </span>
                        <p class="text-[9px] text-slate-500 mt-1" x-text="'Tahun ' + assessmentYear"></p>
                    </div>
                </div>

                <!-- Judul Dokumen Hasil Penilaian -->
                <div class="my-4 text-center">
                    <h2 class="text-sm font-black uppercase text-slate-900 tracking-wider">
                        HASIL EVALUASI PENILAIAN KWARTIR RANTING TERGIAT
                    </h2>
                    <p class="text-xs font-bold text-[#005E6A] mt-0.5 uppercase" x-text="'KWARTIR RANTING ' + activeKwarran.name.toUpperCase()"></p>
                    <p class="text-[10px] text-slate-500 mt-0.5" x-text="'Mode: ' + (assessmentType === 'mandiri' ? 'Penilaian Mandiri (Self-Assessment)' : 'Penilaian Akhir Terverifikasi Asesor')"></p>
                </div>

                <!-- Tabel Rekapitulasi 5 Bidang (Sesuai Format Resmi) -->
                <div class="border border-slate-300 rounded overflow-hidden mt-3">
                    <table class="w-full text-[11px] border-collapse">
                        <thead>
                            <tr style="background-color: #005E6A; color: #FFFFFF;" class="font-bold uppercase text-[10px] tracking-wider">
                                <th class="w-10 text-center py-2 px-1 border border-slate-300" style="background-color: #005E6A;">NO</th>
                                <th class="text-left py-2 px-3 border border-slate-300" style="background-color: #005E6A;">BIDANG PENILAIAN</th>
                                <th class="w-24 text-center py-2 px-1 border border-slate-300" style="background-color: #005E6A;">BOBOT BIDANG</th>
                                <th class="w-28 text-right py-2 px-3 border border-slate-300" style="background-color: #005E6A;">SKOR MENTAH</th>
                                <th class="w-28 text-right py-2 px-3 border border-slate-300" style="background-color: #005E6A;">NILAI AKHIR</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-slate-800">
                            @foreach ($categories as $idx => $c)
                            <tr class="{{ $idx % 2 === 0 ? 'bg-slate-50/70' : 'bg-white' }}">
                                <td class="py-2 px-1 text-center font-mono font-bold text-slate-600 border border-slate-300">{{ $idx + 1 }}</td>
                                <td class="py-2 px-3 font-semibold border border-slate-300">{{ $c['full_name'] }}</td>
                                <td class="py-2 px-1 text-center font-mono font-medium border border-slate-300">{{ $c['weight_label'] }}</td>
                                <td class="py-2 px-3 text-right font-mono border border-slate-300" x-text="formatScore(getCategoryRawTotal('{{ $c['id'] }}'))">0.00</td>
                                <td class="py-2 px-3 text-right font-mono font-bold text-slate-900 border border-slate-300" x-text="formatScore(getCategoryFinalScore('{{ $c['id'] }}'))">0.00</td>
                            </tr>
                            @endforeach
                            <tr class="bg-slate-100 font-black border-t-2 border-slate-400">
                                <td colspan="4" class="py-2.5 px-3 text-right text-xs uppercase tracking-wider text-slate-900 border border-slate-300">
                                    TOTAL CAPAIAN NILAI AKHIR KWARTIR RANTING
                                </td>
                                <td class="py-2.5 px-3 text-right text-sm font-black text-[#0284C7] border border-slate-300" x-text="formatScore(totalScore)">
                                    5.00
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Info Kotak Ringkasan -->
                <div class="mt-5 p-3.5 bg-slate-50 border border-slate-300 rounded text-[11px] space-y-1.5 text-slate-700 leading-relaxed">
                    <p class="font-bold text-slate-900">Catatan & Keterangan Hasil Evaluasi:</p>
                    <p>1. Rekapitulasi di atas merangkum <strong>seluruh hasil penilaian 5 (lima) Bidang</strong> Kwartir Cabang Kabupaten Bogor.</p>
                    <p>2. Rincian seluruh indikator per bidang (Nomor, Indikator, Bobot %, Volume/Frekuensi, dan Nilai) termuat lengkap pada lembar-lembar Lampiran berikut.</p>
                    <p>3. Nilai Akhir Bidang dihitung dengan rumus resmi: <code class="bg-white px-1 py-0.5 border border-slate-200 rounded font-semibold text-slate-800">Total Skor Mentah Bidang &times; (Bobot Bidang / 100)</code>.</p>
                </div>
            </div>

            <!-- ========================================================================= -->
            <!-- HALAMAN 2 - 6: LAMPIRAN RINCIAN LENGKAP SEMUA INDIKATOR DARI 5 BIDANG     -->
            <!-- ========================================================================= -->
            @foreach ($categories as $catIdx => $c)
            <div class="page-break pt-4 pb-6">
                <!-- Header Lampiran Tiap Bidang -->
                <div class="pb-2 mb-3 border-b-2 border-slate-800 flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-black uppercase text-slate-900 tracking-wider">
                            LAMPIRAN {{ $catIdx + 1 }} : RINCIAN {{ strtoupper($c['full_name']) }}
                        </h3>
                        <p class="text-[10px] text-slate-600 mt-0.5">
                            Kwartir Ranting: <span class="font-bold text-slate-900 uppercase" x-text="activeKwarran.name"></span> &bull; Bobot Bidang: <span class="font-bold text-slate-900">{{ $c['weight_label'] }}</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="text-[9px] font-bold px-2 py-0.5 bg-slate-100 border border-slate-300 rounded text-slate-700 uppercase">
                            Bidang {{ $catIdx + 1 }} dari 5
                        </span>
                    </div>
                </div>

                <!-- Tabel Rincian Indikator Bidang Ini -->
                <div class="border border-slate-300 rounded overflow-hidden">
                    <table class="w-full text-[11px] border-collapse">
                        <thead>
                            <tr style="background-color: #C6A482; color: #1E293B;" class="font-bold uppercase text-[10px] tracking-wider">
                                <th class="w-10 text-center py-2 px-1 border border-slate-300" style="background-color: #C6A482;">#</th>
                                <th class="text-left py-2 px-3 border border-slate-300" style="background-color: #C6A482;">INDIKATOR</th>
                                <th class="w-20 text-center py-2 px-1 border border-slate-300" style="background-color: #C6A482;">BOBOT</th>
                                <th class="w-28 text-center py-2 px-1 border border-slate-300" style="background-color: #C6A482;">VOLUME/FREKUENSI</th>
                                <th class="w-20 text-center py-2 px-1 border border-slate-300" style="background-color: #C6A482;">NILAI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-slate-800">
                            @foreach ($indicators[$c['id']] ?? [] as $indIdx => $ind)
                            <tr class="{{ $indIdx % 2 === 0 ? 'bg-slate-50/70' : 'bg-white' }}">
                                <td class="py-1.5 px-1 text-center font-mono font-medium text-slate-600 border border-slate-300">{{ $ind['no'] }}</td>
                                <td class="py-1.5 px-3 font-normal border border-slate-300">{{ preg_replace('/^\d+\s*[-.]\s*/', '', $ind['name']) }}</td>
                                <td class="py-1.5 px-1 text-center font-mono text-slate-700 border border-slate-300">{{ $ind['bobot'] }}%</td>
                                <td class="py-1.5 px-1 text-center font-mono font-semibold text-slate-800 border border-slate-300">
                                    <span x-text="indicators['{{ $c['id'] }}'] && indicators['{{ $c['id'] }}'][{{ $indIdx }}] ? indicators['{{ $c['id'] }}'][{{ $indIdx }}].volume : {{ $ind['volume'] }}">
                                        {{ $ind['volume'] }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-1 text-right font-mono font-bold text-slate-900 border border-slate-300 pr-2">
                                    <span x-text="indicators['{{ $c['id'] }}'] && indicators['{{ $c['id'] }}'][{{ $indIdx }}] ? formatScore(indicators['{{ $c['id'] }}'][{{ $indIdx }}].nilai) : '{{ number_format($ind['nilai'], 2) }}'">
                                        {{ number_format($ind['nilai'], 2) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                            <!-- Subtotal Jumlah Baris -->
                            <tr class="bg-slate-100 font-bold border-t-2 border-slate-400">
                                <td colspan="4" class="py-2 px-3 text-right text-[10px] uppercase tracking-wider text-slate-800 border border-slate-300">
                                    Jumlah Nilai Skor Mentah Bidang
                                </td>
                                <td class="py-2 px-2 text-right font-mono font-bold text-slate-900 border border-slate-300 pr-2" x-text="formatScore(getCategoryRawTotal('{{ $c['id'] }}'))">
                                    0.00
                                </td>
                            </tr>
                            <!-- Nilai Akhir Bidang Terbobot -->
                            <tr class="bg-slate-200/80 font-black">
                                <td colspan="4" class="py-2 px-3 text-right text-[10px] uppercase tracking-wider text-slate-900 border border-slate-300">
                                    Nilai Akhir Terbobot (Jumlah &times; {{ $c['weight_label'] }})
                                </td>
                                <td class="py-2 px-2 text-right font-mono font-black text-[#005E6A] border border-slate-300 text-xs pr-2" x-text="formatScore(getCategoryFinalScore('{{ $c['id'] }}'))">
                                    0.00
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Kolom Tanda Tangan Khusus di Akhir Bidang Terakhir (Bidang 5 - DIKLAT) -->
                @if ($loop->last)
                <div class="avoid-break mt-8 pt-4 border-t-2 border-slate-800">
                    <div class="text-right text-xs text-slate-700 mb-4 font-medium">
                        Kabupaten Bogor, <span x-text="currentDateFormatted"></span>
                    </div>
                    <div class="grid grid-cols-2 gap-8 text-center text-xs">
                        <div>
                            <p class="font-bold text-slate-800">Mengetahui / Mengajukan,</p>
                            <p class="text-slate-600">Ketua Kwartir Ranting</p>
                            <div class="h-16"></div>
                            <p class="font-bold text-slate-900 underline uppercase" x-text="'( ' + activeKwarran.name + ' )'"></p>
                            <p class="text-[10px] text-slate-500">Kwartir Ranting Gerakan Pramuka</p>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800">Mengetahui / Menilai,</p>
                            <p class="text-slate-600">Tim Asesor Evaluasi Kwarcab</p>
                            <div class="h-16"></div>
                            <p class="font-bold text-slate-900 underline uppercase">( ..................................................... )</p>
                            <p class="text-[10px] text-slate-500">Kwartir Cabang Kabupaten Bogor</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endforeach

        </div>

    </main>

    <!-- ========================================================================= -->
    <!-- TOAST NOTIFICATION (Responsive placement) -->
    <!-- ========================================================================= -->
    <div x-show="toastVisible" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-3 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-3 sm:translate-y-0 sm:scale-95"
         class="fixed bottom-4 right-4 z-50 max-w-sm w-full bg-slate-900 text-white px-4 py-3 rounded-xl shadow-xl border border-slate-800 flex items-center gap-3">
        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="text-xs font-semibold leading-relaxed" x-text="toastMessage"></div>
    </div>

    <!-- ========================================================================= -->
    <!-- ALPINE COMPONENT CONTROLLER SCRIPT -->
    <!-- ========================================================================= -->
    <script>
        function sauranDashboard() {
            return {
                currentView: '{{ $cform === "entry_eviden" ? "entry_eviden" : "dashboard" }}',
                cmode: '{{ $cmode ?? "2026_self" }}',
                userRole: '{{ $userRole ?? "kwarran" }}',
                copiedItemId: null,
                savingItemId: null,
                activeFilter: 'all',
                activeKwarran: @js($activeKwarran),
                mobileNavOpen: false,
                assessmentType: '{{ $cmode === "2026_final" ? "akhir" : "mandiri" }}',
                assessmentYear: {{ $assessmentYear }},
                categories: @js($categories),
                activeTab: '{{ $defaultTab }}',
                selectedRowNo: 4,
                categoryScores: @js($initialCategoryScores),
                indicators: @js($indicators),
                modesData: @js($modesData ?? []),
                evidenData: @js($evidenData),
                openAccordions: {},
                
                barChart: null,
                radarChart: null,

                toastMessage: '',
                toastVisible: false,
                toastTimeout: null,

                init() {
                    this.initDashboard();
                },

                initDashboard() {
                    this.recalcCategoryScores();

                    // Open first accordion item by default in active tab if in entry eviden view
                    if (this.currentEvidenList && this.currentEvidenList[0]) {
                        this.openAccordions[this.currentEvidenList[0].id] = true;
                    }

                    this.$nextTick(() => {
                        this.initCharts();
                    });

                    // Auto resize charts on window resize
                    window.addEventListener('resize', () => {
                        if (this.barChart) this.barChart.resize();
                        if (this.radarChart) this.radarChart.resize();
                    });
                },

                cleanIndicatorName(name) {
                    if (!name) return '';
                    return String(name).replace(/^\d+\s*[-.]\s*/, '');
                },

                get currentCategoryTitle() {
                    const cat = this.categories.find(c => c.id === this.activeTab);
                    return cat ? cat.full_name : '';
                },
                get currentCategorySubtitle() {
                    const cat = this.categories.find(c => c.id === this.activeTab);
                    return cat ? cat.subtitle : '';
                },

                get currentIndicators() {
                    return this.indicators[this.activeTab] || [];
                },

                get currentEvidenList() {
                    const cat = this.categories.find(c => c.id === this.activeTab);
                    const tabName = cat ? cat.tab_name : this.activeTab;
                    return this.evidenData[this.activeTab] || this.evidenData[tabName] || [];
                },

                get currentProgress() {
                    const list = this.currentEvidenList;
                    const total = list.length;
                    if (total === 0) return { filled: 0, unfilled: 0, total: 0, percent: 0 };
                    const isAsesor = (this.userRole === 'asesor');
                    const filled = list.filter(item => {
                        if (isAsesor) {
                            return (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                        } else {
                            return (parseInt(item.vol_mandiri) > 0) || (item.url_mandiri && item.url_mandiri.trim().length > 0);
                        }
                    }).length;
                    const unfilled = total - filled;
                    const percent = Math.round((filled / total) * 100);
                    return { filled, unfilled, total, percent };
                },

                get filteredEvidenList() {
                    const list = this.currentEvidenList;
                    const isAsesor = (this.userRole === 'asesor');
                    if (this.activeFilter === 'unfilled') {
                        return list.filter(item => {
                            if (isAsesor) {
                                return !(parseInt(item.vol_asesor) > 0) && !(item.note_asesor && item.note_asesor.trim().length > 0);
                            } else {
                                return !(parseInt(item.vol_mandiri) > 0) && !(item.url_mandiri && item.url_mandiri.trim().length > 0);
                            }
                        });
                    }
                    if (this.activeFilter === 'filled') {
                        return list.filter(item => {
                            if (isAsesor) {
                                return (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                            } else {
                                return (parseInt(item.vol_mandiri) > 0) || (item.url_mandiri && item.url_mandiri.trim().length > 0);
                            }
                        });
                    }
                    return list;
                },

                getCategoryRawTotal(catId) {
                    const list = this.indicators[catId] || [];
                    const sum = list.reduce((acc, ind) => acc + (parseFloat(ind.nilai) || 0), 0);
                    return parseFloat(sum.toFixed(2));
                },

                getCategoryFinalScore(catId) {
                    const cat = this.categories.find(c => c.id === catId);
                    const weight = cat ? (cat.weight / 100) : 0.10;
                    return parseFloat((this.getCategoryRawTotal(catId) * weight).toFixed(2));
                },

                get currentCategoryRawTotal() {
                    return this.getCategoryRawTotal(this.activeTab);
                },

                get currentCategoryFinalScore() {
                    return this.getCategoryFinalScore(this.activeTab);
                },

                get currentDateFormatted() {
                    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    const now = new Date();
                    return `${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
                },

                get totalScore() {
                    const vals = Object.values(this.categoryScores);
                    const sum = vals.reduce((acc, curr) => acc + (parseFloat(curr) || 0), 0);
                    return parseFloat(sum.toFixed(2));
                },

                get totalScoreMandiri() {
                    if (!this.modesData || !this.modesData.mandiri || !this.modesData.mandiri.categoryScores) {
                        return parseFloat(Object.values(this.categoryScores).reduce((a, b) => a + (parseFloat(b) || 0), 0).toFixed(2));
                    }
                    const vals = Object.values(this.modesData.mandiri.categoryScores);
                    return parseFloat(vals.reduce((a, b) => a + (parseFloat(b) || 0), 0).toFixed(2));
                },

                get totalScoreAkhir() {
                    if (!this.modesData || !this.modesData.akhir || !this.modesData.akhir.categoryScores) {
                        return 0.00;
                    }
                    const vals = Object.values(this.modesData.akhir.categoryScores);
                    return parseFloat(vals.reduce((a, b) => a + (parseFloat(b) || 0), 0).toFixed(2));
                },

                get allEvidenProgress() {
                    let total = 0;
                    let filled = 0;
                    const isAsesor = (this.userRole === 'asesor');
                    if (this.evidenData) {
                        Object.values(this.evidenData).forEach(list => {
                            if (Array.isArray(list)) {
                                total += list.length;
                                list.forEach(item => {
                                    if (isAsesor) {
                                        if ((parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0)) {
                                            filled++;
                                        }
                                    } else {
                                        if ((parseInt(item.vol_mandiri) > 0) || (item.url_mandiri && item.url_mandiri.trim().length > 0)) {
                                            filled++;
                                        }
                                    }
                                });
                            }
                        });
                    }
                    const unfilled = Math.max(0, total - filled);
                    const percent = total > 0 ? Math.round((filled / total) * 100) : 0;
                    return { filled, unfilled, total, percent };
                },

                get topBidang() {
                    let bestCat = { id: 'organisasi', name: 'ORGANISASI', score: 0 };
                    if (!this.categories || !this.categoryScores) return bestCat;
                    this.categories.forEach(cat => {
                        const score = parseFloat(this.categoryScores[cat.id]) || 0;
                        if (score >= bestCat.score) {
                            bestCat = { id: cat.id, name: cat.tab_name, score: score };
                        }
                    });
                    return bestCat;
                },

                scrollToAspek() {
                    const el = document.getElementById('aspekSection');
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth' });
                    }
                },

                openEntryEvidenForIndicator(catId, indNo) {
                    if (catId) {
                        this.activeTab = catId;
                    }
                    this.currentView = 'entry_eviden';
                    this.$nextTick(() => {
                        if (indNo && this.evidenData && this.evidenData[this.activeTab]) {
                            const item = this.evidenData[this.activeTab].find(it => String(it.no) === String(indNo) || String(it.id) === String(indNo));
                            if (item) {
                                this.openAccordions[item.id] = true;
                                this.openAccordions = { ...this.openAccordions };
                            }
                        }
                    });
                },

                formatScore(val) {
                    return (parseFloat(val) || 0).toFixed(2);
                },

                setActiveTab(tabId) {
                    this.activeTab = tabId;
                    if (this.currentEvidenList && this.currentEvidenList[0]) {
                        this.openAccordions[this.currentEvidenList[0].id] = true;
                        this.openAccordions = { ...this.openAccordions };
                    }
                },

                setAssessmentType(type) {
                    this.assessmentType = type;
                    this.cmode = (type === 'mandiri') ? '2026_self' : '2026_final';
                    
                    if (this.modesData && this.modesData[type]) {
                        this.indicators = JSON.parse(JSON.stringify(this.modesData[type].indicators));
                        this.categoryScores = JSON.parse(JSON.stringify(this.modesData[type].categoryScores));
                    }

                    this.showToast('Mode beralih ke ' + (type === 'mandiri' ? 'Penilaian Mandiri (2026)' : 'Penilaian Akhir (2026)'));
                    this.recalcCategoryScores();
                    this.updateCharts();
                },

                toggleAccordion(id) {
                    this.openAccordions[id] = !this.openAccordions[id];
                    this.openAccordions = { ...this.openAccordions };
                },

                isAccordionOpen(id) {
                    return !!this.openAccordions[id];
                },

                getItemStatusLabel(item) {
                    const hasAsesor = (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                    const hasMandiri = (parseInt(item.vol_mandiri) > 0) || (item.url_mandiri && item.url_mandiri.trim().length > 0);
                    if (hasAsesor) return 'Terverifikasi';
                    if (hasMandiri) return 'Sudah Diisi';
                    return 'Belum Diisi';
                },

                getItemStatusBadgeClass(item) {
                    const hasAsesor = (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                    const hasMandiri = (parseInt(item.vol_mandiri) > 0) || (item.url_mandiri && item.url_mandiri.trim().length > 0);
                    if (hasAsesor) return 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]';
                    if (hasMandiri) return 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]';
                    return 'bg-stone-100 text-stone-600 border-stone-200';
                },

                copyUrl(url, itemId) {
                    if (!url) return;
                    const onSuccess = () => {
                        this.copiedItemId = itemId;
                        this.showToast('Link Google Drive berhasil disalin');
                        setTimeout(() => {
                            if (this.copiedItemId === itemId) {
                                this.copiedItemId = null;
                            }
                        }, 2000);
                    };

                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(url).then(onSuccess).catch(() => {
                            this.fallbackCopy(url, onSuccess);
                        });
                    } else {
                        this.fallbackCopy(url, onSuccess);
                    }
                },

                fallbackCopy(text, cb) {
                    const el = document.createElement('textarea');
                    el.value = text;
                    el.setAttribute('readonly', '');
                    el.style.position = 'fixed';
                    el.style.left = '-9999px';
                    document.body.appendChild(el);
                    el.select();
                    try {
                        document.execCommand('copy');
                        cb();
                    } catch (err) {
                        this.showToast('Gagal menyalin link');
                    }
                    document.body.removeChild(el);
                },

                recalculateScores() {
                    this.$nextTick(() => {
                        this.updateCharts();
                    });
                },

                saveEvidenItem(item, mode, callback = null) {
                    const saveKey = item.id + '-' + mode;
                    this.savingItemId = saveKey;
                    const tokenEl = document.querySelector('meta[name="csrf-token"]');
                    const csrfToken = tokenEl ? tokenEl.getAttribute('content') : '';

                    fetch('{{ route("desk.eviden") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            tab: this.activeTab,
                            indicator_id: item.no,
                            val_jum: item.vol_mandiri,
                            val_url: item.url_mandiri,
                            val_note: item.note_mandiri,
                            val_jum1: item.vol_asesor,
                            val_note1: item.note_asesor,
                            mode: mode
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (mode === 'mandiri') {
                            item.status = (item.vol_mandiri > 0 && item.url_mandiri) ? 'Lengkap' : (item.vol_mandiri > 0 ? 'Sebagian' : 'Belum Input');
                        }

                        // Synchronize updated volume to dashboard indicators
                        const targetMode = (mode === 'mandiri') ? 'mandiri' : 'akhir';
                        const volVal = (mode === 'mandiri') ? parseInt(item.vol_mandiri || 0) : parseInt(item.vol_asesor || 0);
                        const calcNilai = parseFloat(((item.bobot * volVal) / 100).toFixed(2));

                        if (this.modesData && this.modesData[targetMode] && this.modesData[targetMode].indicators[this.activeTab]) {
                            const dInd = this.modesData[targetMode].indicators[this.activeTab].find(i => i.no === item.no);
                            if (dInd) {
                                dInd.volume = volVal;
                                dInd.nilai = calcNilai;
                            }
                        }

                        if (this.assessmentType === targetMode && this.indicators[this.activeTab]) {
                            const curInd = this.indicators[this.activeTab].find(i => i.no === item.no);
                            if (curInd) {
                                curInd.volume = volVal;
                                curInd.nilai = calcNilai;
                            }
                            this.recalcCategoryScores();
                        }

                        this.recalculateScores();
                        this.showToast('Data eviden berhasil disimpan!');
                        if (typeof callback === 'function') {
                            callback();
                        }
                    })
                    .catch(() => {
                        this.recalculateScores();
                        this.showToast('Data tersimpan secara lokal.');
                        if (typeof callback === 'function') {
                            callback();
                        }
                    })
                    .finally(() => {
                        if (this.savingItemId === saveKey) {
                            this.savingItemId = null;
                        }
                    });
                },

                saveAndNext(item, mode) {
                    this.saveEvidenItem(item, mode, () => {
                        const list = this.filteredEvidenList;
                        const currentIndex = list.findIndex(i => i.id === item.id);
                        if (currentIndex !== -1 && currentIndex + 1 < list.length) {
                            const nextItem = list[currentIndex + 1];
                            this.openAccordions = { [nextItem.id]: true };
                            this.$nextTick(() => {
                                const el = document.getElementById('item-card-' + nextItem.id);
                                if (el) {
                                    el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                                }
                            });
                        } else {
                            this.showToast('Seluruh indikator pada filter ini telah selesai!');
                        }
                    });
                },

                openEntryEvidenModal() {
                    this.currentView = 'entry_eviden';
                },

                stepVolume(idx, step) {
                    const list = this.indicators[this.activeTab];
                    if (!list || !list[idx]) return;
                    
                    const newVol = Math.max(0, (list[idx].volume || 0) + step);
                    list[idx].volume = newVol;
                    this.calculateIndicatorScore(idx);
                },

                calculateIndicatorScore(idx) {
                    const list = this.indicators[this.activeTab];
                    if (!list || !list[idx]) return;

                    const ind = list[idx];
                    const vol = Math.max(0, parseInt(ind.volume) || 0);
                    
                    if (vol > 0) {
                        ind.nilai = parseFloat(((ind.bobot * vol) / 100).toFixed(2));
                    } else {
                        ind.nilai = 0.00;
                    }

                    this.recalcCategoryScores();
                    this.updateCharts();
                },

                recalcCategoryScores() {
                    this.categories.forEach(cat => {
                        const list = this.indicators[cat.id];
                        if (list && list.length) {
                            const rawSum = list.reduce((acc, item) => acc + (parseFloat(item.nilai) || 0), 0);
                            this.categoryScores[cat.id] = parseFloat((rawSum * (cat.weight / 100)).toFixed(2));
                        }
                    });
                },

                initCharts() {
                    const barCanvas = document.getElementById('barChartCanvas');
                    const radarCanvas = document.getElementById('radarChartCanvas');

                    if (!barCanvas || !radarCanvas || typeof Chart === 'undefined') {
                        return;
                    }

                    // 1. Horizontal Bar Chart (NILAI KWARTIR RANTING)
                    this.barChart = new Chart(barCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: [this.activeKwarran.name.toUpperCase()],
                            datasets: [{
                                label: 'Nilai',
                                data: [this.totalScore],
                                backgroundColor: this.assessmentType === 'mandiri' ? '#1E5631' : '#61381E',
                                borderWidth: 1,
                                borderColor: '#ffffff',
                                borderRadius: 4,
                                barThickness: 44
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    suggestedMax: Math.max(5.0, Math.ceil(this.totalScore)),
                                    grid: { color: '#E7E5E4' },
                                    ticks: {
                                        stepSize: 1,
                                        color: '#78716C',
                                        font: { size: 11, family: 'Inter' }
                                    }
                                },
                                y: {
                                    grid: { display: false },
                                    ticks: {
                                        color: '#1C1917',
                                        font: { weight: 'bold', size: 11, family: 'Inter' }
                                    }
                                }
                            },
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => ' Nilai: ' + (parseFloat(ctx.raw) || 0).toFixed(2) + ' Poin'
                                    }
                                }
                            }
                        }
                    });

                    // 2. Spider / Radar Chart (Dynamic Theme Color & Database Sync)
                    const initialRadarScores = [
                        parseFloat(this.categoryScores.organisasi) || 0,
                        parseFloat(this.categoryScores.keuangan) || 0,
                        parseFloat(this.categoryScores.humas) || 0,
                        parseFloat(this.categoryScores.kepramukaan) || 0,
                        parseFloat(this.categoryScores.diklat) || 0
                    ];
                    const isMandiri = (this.assessmentType === 'mandiri');
                    const radarThemeColor = isMandiri ? '#1E5631' : '#61381E';
                    const radarThemeBg = isMandiri ? 'rgba(30, 86, 49, 0.20)' : 'rgba(97, 56, 30, 0.20)';

                    this.radarChart = new Chart(radarCanvas.getContext('2d'), {
                        type: 'radar',
                        data: {
                            labels: ['ORGANISASI', 'KEU-ADM-SAR', 'HUMAS-ABDIMAS', 'PRAMUKA', 'DIKLAT'],
                            datasets: [{
                                label: this.activeKwarran.name.toUpperCase(),
                                data: initialRadarScores,
                                backgroundColor: radarThemeBg,
                                borderColor: radarThemeColor,
                                pointBackgroundColor: radarThemeColor,
                                pointBorderColor: '#ffffff',
                                pointHoverBackgroundColor: '#ffffff',
                                pointHoverBorderColor: radarThemeColor,
                                pointRadius: 4,
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                r: {
                                    min: 0,
                                    max: Math.max(5.0, ...initialRadarScores),
                                    ticks: { display: false, stepSize: 5 },
                                    grid: { color: '#E7E5E4' },
                                    angleLines: { color: '#E7E5E4' },
                                    pointLabels: {
                                        font: { size: 9, weight: 'bold', family: 'Inter' },
                                        color: '#44403C'
                                    }
                                }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                },

                updateCharts() {
                    if (this.barChart) {
                        this.barChart.data.labels = [this.activeKwarran.name.toUpperCase()];
                        this.barChart.data.datasets[0].data = [this.totalScore];
                        this.barChart.data.datasets[0].backgroundColor = this.assessmentType === 'mandiri' ? '#1E5631' : '#61381E';
                        this.barChart.options.scales.x.suggestedMax = Math.max(5.0, Math.ceil(this.totalScore));
                        this.barChart.update();
                    }

                    if (this.radarChart) {
                        const rScores = [
                            parseFloat(this.categoryScores.organisasi) || 0,
                            parseFloat(this.categoryScores.keuangan) || 0,
                            parseFloat(this.categoryScores.humas) || 0,
                            parseFloat(this.categoryScores.kepramukaan) || 0,
                            parseFloat(this.categoryScores.diklat) || 0
                        ];
                        const isMandiri = (this.assessmentType === 'mandiri');
                        const radarThemeColor = isMandiri ? '#1E5631' : '#61381E';
                        const radarThemeBg = isMandiri ? 'rgba(30, 86, 49, 0.20)' : 'rgba(97, 56, 30, 0.20)';

                        this.radarChart.data.datasets[0].label = this.activeKwarran.name.toUpperCase();
                        this.radarChart.data.datasets[0].data = rScores;
                        this.radarChart.data.datasets[0].backgroundColor = radarThemeBg;
                        this.radarChart.data.datasets[0].borderColor = radarThemeColor;
                        this.radarChart.data.datasets[0].pointBackgroundColor = radarThemeColor;
                        this.radarChart.data.datasets[0].pointHoverBorderColor = radarThemeColor;

                        if (this.radarChart.options.scales && this.radarChart.options.scales.r) {
                            this.radarChart.options.scales.r.max = Math.max(5.0, ...rScores);
                        }
                        this.radarChart.update();
                    }
                },

                reloadData() {
                    window.location.reload();
                },

                exportPdf() {
                    window.print();
                },

                showToast(msg) {
                    this.toastMessage = msg;
                    this.toastVisible = true;
                    clearTimeout(this.toastTimeout);
                    this.toastTimeout = setTimeout(() => {
                        this.toastVisible = false;
                    }, 3500);
                }
            };
        }

        if (window.Alpine) {
            Alpine.data('sauranDashboard', sauranDashboard);
        } else {
            document.addEventListener('alpine:init', () => {
                Alpine.data('sauranDashboard', sauranDashboard);
            });
        }
    </script>
</body>
</html>
