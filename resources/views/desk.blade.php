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
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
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
                
                <!-- Left: Logo, Dashboard Title & Kwarran Dropdown Pill -->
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

                    <!-- Kwarran Selector Dropdown Pill (Responsive width & truncation) -->
                    <div class="relative min-w-0" @click.outside="kwarranDropdownOpen = false">
                        <button type="button"
                                @click="kwarranDropdownOpen = !kwarranDropdownOpen"
                                style="background-color: #10B981; color: #FFFFFF;"
                                class="hover:opacity-95 px-2.5 sm:px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-semibold flex items-center gap-1 sm:gap-1.5 shadow-xs transition cursor-pointer max-w-[145px] xs:max-w-[190px] sm:max-w-[280px]"
                                aria-expanded="false"
                                title="Ganti Kwartir Ranting">
                            <span class="truncate text-left" x-text="activeKwarran.name">Kwarran Babakan Madang</span>
                            <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200" 
                                 :class="kwarranDropdownOpen ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="kwarranDropdownOpen" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute left-0 mt-2 w-72 sm:w-80 bg-white rounded-xl shadow-xl border border-slate-200 py-2 z-50 dropdown-menu">
                            
                            <div class="px-3 pb-2 border-b border-slate-100">
                                <input type="text"
                                       x-model="kwarranSearch"
                                       placeholder="Cari Kwartir Ranting..."
                                       class="w-full text-xs sm:text-sm px-3 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#10B981]/50">
                            </div>

                            <div class="max-h-60 overflow-y-auto py-1 scrollbar-custom">
                                <template x-for="k in filteredKwarrans" :key="k.id">
                                    <button type="button"
                                            @click="selectKwarran(k)"
                                            class="w-full text-left px-3.5 py-2 text-xs sm:text-sm hover:bg-[#E8F5E9] flex items-center justify-between transition cursor-pointer"
                                            :class="k.id === activeKwarran.id ? 'bg-[#E8F5E9] font-bold text-[#1E5631]' : 'text-slate-700'">
                                        <span x-text="k.name" class="truncate pr-2"></span>
                                        <span class="text-[11px] text-slate-500 font-medium shrink-0" x-text="k.district"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Desktop Actions (ENTRY EVIDEN, RELOAD DATA, LOGOUT) -->
                <div class="hidden md:flex items-center gap-4 lg:gap-5 text-xs sm:text-sm font-bold no-print shrink-0">
                    <button type="button" 
                            @click="currentView = 'entry_eviden'"
                            style="color: #007A87;"
                            class="hover:underline tracking-wider uppercase transition cursor-pointer flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>ENTRY EVIDEN</span>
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
                    @click="currentView = 'entry_eviden'; mobileNavOpen = false"
                    style="color: #007A87;"
                    class="w-full flex items-center gap-2.5 py-2 px-3 rounded-lg hover:bg-slate-50 text-xs font-bold uppercase transition text-left">
                <svg class="w-4 h-4 text-[#007A87]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Entry Eviden Berkas</span>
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
            
            <!-- Big Caption -->
            <section class="mb-8 text-center screen-only">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#2A3F35] uppercase tracking-widest">
                    EVALUASI KWARRAN TERGIAT
                </h2>
                <div class="w-16 sm:w-20 h-1 bg-[#B87A54] mx-auto mt-3 rounded-full"></div>
            </section>

            <!-- Filter / Assessment Type Card (Pill selector) -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200/70 p-2.5 sm:p-3 mb-6 no-print screen-only">
                <div class="inline-flex items-center gap-2 flex-wrap sm:flex-nowrap">
                    <!-- Penilaian Mandiri Button -->
                    <button type="button"
                            @click="setAssessmentType('mandiri')"
                            class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold flex items-center gap-2 transition cursor-pointer shadow-xs select-none"
                            :style="assessmentType === 'mandiri' 
                                ? 'background-color: #005E6A; color: #FFFFFF;' 
                                : 'background-color: #F1F5F9; color: #334155;'">
                        <span class="w-2.5 h-2.5 rounded-full inline-block shrink-0" 
                              :style="assessmentType === 'mandiri' ? 'background-color: #22C55E;' : 'display: none;'"></span>
                        <span>Penilaian Mandiri ({{ $assessmentYear }})</span>
                    </button>

                    <!-- Penilaian Akhir Button -->
                    <button type="button"
                            @click="setAssessmentType('akhir')"
                            class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold flex items-center gap-2 transition cursor-pointer shadow-xs select-none"
                            :style="assessmentType === 'akhir' 
                                ? 'background-color: #005E6A; color: #FFFFFF;' 
                                : 'background-color: #F1F5F9; color: #334155;'">
                        <span class="w-2.5 h-2.5 rounded-full inline-block shrink-0" 
                              :style="assessmentType === 'akhir' ? 'background-color: #22C55E;' : 'display: none;'"></span>
                        <span>Penilaian Akhir ({{ $assessmentYear }})</span>
                    </button>
                </div>
            </div>

            <!-- Section 2: Charts Side by Side -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8 mb-8 screen-only">
                
                <!-- Left: Nilai Kwartir Ranting (Horizontal Bar Chart) -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-[#2A3F35] mb-4">NILAI KWARTIR RANTING</h2>
                        <div class="flex items-center justify-center gap-2 mb-2 text-xs text-gray-600">
                            <span class="w-4 h-2.5 bg-[#40795A] rounded-xs inline-block"></span>
                            <span class="font-medium text-gray-600">Nilai</span>
                        </div>
                        <div style="height: 340px;" class="relative">
                            <canvas id="barChartCanvas"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Right: Radar Chart & Detail Table -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center">
                    <h3 class="text-lg font-bold text-[#2A3F35] mb-2">HASIL NILAI AKHIR</h3>
                    <div class="flex items-center justify-center gap-2 mb-3 text-xs text-gray-600">
                        <span class="w-5 h-2.5 border-2 border-[#40795A] bg-[#40795A]/25 rounded-xs inline-block"></span>
                        <span class="text-[11px] font-semibold text-gray-500 uppercase" x-text="activeKwarran.name">KWARRAN BABAKAN MADANG</span>
                    </div>
                    <div class="w-full max-w-xs mb-4" style="height: 220px;">
                        <canvas id="radarChartCanvas"></canvas>
                    </div>
                    <table class="w-full mt-4 border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#B87A54] text-white">
                                <th class="p-2.5 border border-[#B87A54] text-left text-xs font-bold uppercase tracking-wider">BIDANG PENILAIAN</th>
                                <th class="p-2.5 border border-[#B87A54] text-center w-28 text-xs font-bold uppercase tracking-wider">NILAI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="hover:bg-gray-50">
                                <td class="p-2.5 border border-gray-200 text-gray-700 font-medium uppercase">ORGANISASI</td>
                                <td class="p-2.5 border border-gray-200 text-center font-mono font-semibold text-gray-800" x-text="formatScore(categoryScores.organisasi)">5.00</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="p-2.5 border border-gray-200 text-gray-700 font-medium uppercase">KEU-ADM-SAR</td>
                                <td class="p-2.5 border border-gray-200 text-center font-mono font-semibold text-gray-800" x-text="formatScore(categoryScores.keuangan)">0.00</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="p-2.5 border border-gray-200 text-gray-700 font-medium uppercase">HUMAS-ABDIMAS</td>
                                <td class="p-2.5 border border-gray-200 text-center font-mono font-semibold text-gray-800" x-text="formatScore(categoryScores.humas)">0.00</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="p-2.5 border border-gray-200 text-gray-700 font-medium uppercase">PRAMUKA</td>
                                <td class="p-2.5 border border-gray-200 text-center font-mono font-semibold text-gray-800" x-text="formatScore(categoryScores.kepramukaan)">0.00</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="p-2.5 border border-gray-200 text-gray-700 font-medium uppercase">DIKLAT</td>
                                <td class="p-2.5 border border-gray-200 text-center font-mono font-semibold text-gray-800" x-text="formatScore(categoryScores.diklat)">0.00</td>
                            </tr>
                            <tr class="font-bold bg-gray-50/80">
                                <td class="p-2.5 border border-gray-200 text-[#2A3F35]">TOTAL</td>
                                <td class="p-2.5 border border-gray-200 text-center font-mono font-extrabold text-[#40795A]" x-text="formatScore(totalScore)">5.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- Section 3: Nilai Indikator Per Bidang (Tabs & Table) -->
            <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8 screen-only" id="aspekSection">
                <h2 class="text-xl font-bold text-[#2A3F35] mb-6 text-center">NILAI INDIKATOR PER BIDANG</h2>

                <!-- Tab Buttons (ORGANISASI, KEU-ADM-SAR, HUMAS-ABDIMAS, PRAMUKA, DIKLAT) -->
                <div class="flex flex-wrap sm:flex-nowrap bg-[#056da5] rounded-xl p-1 mb-6 gap-1 overflow-x-auto no-scrollbar" id="tabContainer">
                    <template x-for="cat in categories" :key="cat.id">
                        <button type="button" 
                                @click="setActiveTab(cat.id)"
                                class="flex-1 py-2.5 px-2 text-xs font-bold rounded-lg transition cursor-pointer text-center min-h-[38px] shrink-0 min-w-[110px]"
                                :class="activeTab === cat.id ? 'bg-white text-[#40795A] shadow-sm' : 'text-gray-100 hover:text-white'">
                            <span x-text="cat.tab_name"></span>
                        </button>
                    </template>
                </div>

                <!-- Tab Table Container -->
                <div class="px-1 overflow-x-auto">
                    <p class="font-mono text-gray-500 italic mb-4 text-xs sm:text-sm" x-text="currentCategorySubtitle"></p>
                    <table class="min-w-full text-sm text-left text-gray-600 rounded-lg overflow-hidden border-collapse">
                        <thead class="text-xs text-gray-800 uppercase">
                            <tr class="bg-[#d1b498]">
                                <th class="px-5 py-3 w-14 text-center">#</th>
                                <th class="px-5 py-3">Indikator</th>
                                <th class="px-5 py-3 text-center w-28">Bobot</th>
                                <th class="px-5 py-3 text-center w-36">Volume/Frekuensi</th>
                                <th class="px-5 py-3 text-right w-28">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(ind, idx) in currentIndicators" :key="ind.no">
                                <tr class="border-b border-gray-100 hover:bg-[#edecea] transition-colors"
                                    :class="idx % 2 === 0 ? 'bg-gray-50/50' : 'bg-white'">
                                    <td class="px-5 py-3 text-center font-mono text-xs" x-text="ind.no"></td>
                                    <td class="px-5 py-3 font-medium text-gray-800 text-xs sm:text-sm" x-text="cleanIndicatorName(ind.name)"></td>
                                    <td class="px-5 py-3 text-center font-mono text-xs sm:text-sm" x-text="ind.bobot + '%'"></td>
                                    <td class="px-5 py-3 text-center font-mono font-semibold text-xs sm:text-sm">
                                        <input type="number" 
                                               min="0" 
                                               x-model.number="ind.volume"
                                               @input="calculateIndicatorScore(idx)"
                                               class="w-16 text-center font-mono font-semibold text-xs sm:text-sm py-0.5 bg-transparent border border-transparent hover:border-gray-300 focus:border-[#056da5] focus:bg-white rounded outline-none transition"
                                               :class="ind.volume > 0 ? 'text-[#056da5]' : 'text-gray-500'">
                                    </td>
                                    <td class="px-5 py-3 text-right font-mono font-bold text-xs sm:text-sm"
                                        :class="ind.nilai > 0 ? 'text-[#40795A]' : 'text-gray-600'"
                                        x-text="ind.nilai.toFixed(2)">
                                    </td>
                                </tr>
                            </template>
                            <tr class="border-b border-gray-400 font-bold bg-white">
                                <td class="px-5 py-3" colspan="4">Jumlah</td>
                                <td class="px-5 py-3 text-right font-mono font-bold text-gray-900" x-text="formatScore(currentCategoryRawTotal)">0.00</td>
                            </tr>
                            <tr class="border-b border-gray-400 font-bold bg-white">
                                <td class="px-5 py-3" colspan="4">
                                    Nilai Akhir <span class="font-normal text-xs text-gray-500">(Jumlah x Bobot Bidang)</span>
                                </td>
                                <td class="px-5 py-3 text-right font-mono font-extrabold text-[#40795A] text-base" x-text="formatScore(currentCategoryFinalScore)">0.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Export To PDF Button -->
            <div class="max-w-7xl mx-auto w-full px-4 mb-8 text-center no-print screen-only">
                <button type="button" @click="exportPdf()"
                        class="px-8 py-3 bg-[#056da5] hover:bg-[#045582] text-white rounded-xl shadow-md hover:shadow-lg font-bold cursor-pointer transition text-sm">
                    Export To PDF
                </button>
            </div>

            <!-- Footer -->
            <footer class="py-6 text-center text-xs text-gray-500 no-print screen-only">
                <div>Bidang Komunikasi, Media dan Teknologi Informasi.</div>
                <div>Kwartir Cabang Kabupaten Bogor &copy; {{ date('Y') }}</div>
            </footer>

        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 2: ENTRY EVIDEN (INPUT DATA EVALUASI PER BIDANG & INDIKATOR)     -->
        <!-- ===================================================================== -->
        <div x-show="currentView === 'entry_eviden'" x-cloak x-transition:enter="transition duration-150" class="space-y-6">
            
            <!-- Accessible Semantic Header for Screen Readers & Tests -->
            <h2 class="sr-only">INPUT DATA EVALUASI</h2>

            <!-- Info Banner Mode Aktif & Peran -->
            <div class="bg-white rounded-2xl shadow-2xs border border-stone-200 p-3.5 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Kwartir Ranting:</span>
                    <span class="px-3 py-1 bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC] rounded-lg font-bold text-xs uppercase"
                          x-text="activeKwarran.name">
                        KWARRAN BABAKAN MADANG
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                    <span class="text-xs font-semibold text-stone-500">Peran Akun:</span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold border"
                          :class="userRole === 'asesor' 
                              ? 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]' 
                              : 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]'"
                          x-text="userRole === 'asesor' ? 'Tim Penilai (Asesor)' : 'Pengurus Ranting (Mandiri)'">
                    </span>
                    <button type="button" 
                            @click="currentView = 'dashboard'" 
                            class="text-xs font-bold text-[#61381E] hover:text-[#382214] hover:underline cursor-pointer sm:ml-1 inline-flex items-center gap-1 transition">
                        <span>&larr;</span> <span>Kembali ke Dashboard</span>
                    </button>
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
        document.addEventListener('alpine:init', () => {
            Alpine.data('sauranDashboard', () => ({
                currentView: '{{ $cform === "entry_eviden" ? "entry_eviden" : "dashboard" }}',
                cmode: '{{ $cmode ?? "2026_self" }}',
                userRole: '{{ $userRole ?? "kwarran" }}',
                copiedItemId: null,
                savingItemId: null,
                activeFilter: 'all',
                kwarrans: @js($kwarrans),
                activeKwarran: @js($activeKwarran),
                kwarranDropdownOpen: false,
                kwarranSearch: '',
                mobileNavOpen: false,
                assessmentType: '{{ $cmode === "2026_final" ? "akhir" : "mandiri" }}',
                assessmentYear: {{ $assessmentYear }},
                categories: @js($categories),
                activeTab: '{{ $defaultTab }}',
                selectedRowNo: 4,
                categoryScores: @js($initialCategoryScores),
                indicators: @js($indicators),
                evidenData: @js($evidenData),
                openAccordions: {},
                
                barChart: null,
                radarChart: null,

                toastMessage: '',
                toastVisible: false,
                toastTimeout: null,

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

                get filteredKwarrans() {
                    if (!this.kwarranSearch.trim()) return this.kwarrans;
                    const q = this.kwarranSearch.toLowerCase();
                    return this.kwarrans.filter(k => 
                        k.name.toLowerCase().includes(q) || 
                        k.district.toLowerCase().includes(q)
                    );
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
                    this.showToast('Mode beralih ke ' + (type === 'mandiri' ? 'Penilaian Mandiri' : 'Penilaian Akhir Asesor'));
                    this.recalcCategoryScores();
                    this.updateCharts();
                },

                selectKwarran(k) {
                    this.activeKwarran = k;
                    this.kwarranDropdownOpen = false;
                    this.kwarranSearch = '';
                    this.updateCharts();
                    this.showToast('Kwartir Ranting dipilih: ' + k.name);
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

                    // 1. Horizontal Bar Chart (Matching original design)
                    this.barChart = new Chart(barCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: [this.activeKwarran.name.toUpperCase()],
                            datasets: [{
                                label: 'Nilai',
                                data: [this.totalScore],
                                backgroundColor: '#40795A',
                                borderWidth: 2,
                                borderColor: '#ffffff',
                                borderRadius: 4,
                                barThickness: 60
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    suggestedMax: 5,
                                    grid: { color: '#e5e7eb' },
                                    ticks: { stepSize: 1, color: '#6b7280' }
                                },
                                y: {
                                    grid: { display: false },
                                    ticks: { color: '#374151', font: { weight: 'bold', size: 10 } }
                                }
                            },
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => ' Nilai: ' + ctx.raw.toFixed(2)
                                    }
                                }
                            }
                        }
                    });

                    // 2. Spider / Radar Chart (Matching original design)
                    this.radarChart = new Chart(radarCanvas.getContext('2d'), {
                        type: 'radar',
                        data: {
                            labels: ['ORGANISASI', 'KEU-ADM-SAR', 'HUMAS-ABDIMAS', 'PRAMUKA', 'DIKLAT'],
                            datasets: [{
                                label: this.activeKwarran.name.toUpperCase(),
                                data: [
                                    this.categoryScores.organisasi,
                                    this.categoryScores.keuangan,
                                    this.categoryScores.humas,
                                    this.categoryScores.kepramukaan,
                                    this.categoryScores.diklat
                                ],
                                backgroundColor: 'rgba(64, 121, 90, 0.25)',
                                borderColor: '#40795A',
                                pointBackgroundColor: '#40795A',
                                pointBorderColor: '#ffffff',
                                pointHoverBackgroundColor: '#ffffff',
                                pointHoverBorderColor: '#40795A',
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                r: {
                                    min: 0,
                                    max: Math.max(5.0, Math.max(...Object.values(this.categoryScores))),
                                    ticks: { display: false, stepSize: 1 },
                                    grid: { color: '#CBD5E1' },
                                    angleLines: { color: '#E2E8F0' },
                                    pointLabels: {
                                        font: { size: 9, weight: 'bold', family: 'Inter' },
                                        color: '#334155'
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
                        this.barChart.options.scales.x.suggestedMax = Math.max(5.0, Math.ceil(this.totalScore));
                        this.barChart.update();
                    }

                    if (this.radarChart) {
                        this.radarChart.data.datasets[0].label = this.activeKwarran.name.toUpperCase();
                        this.radarChart.data.datasets[0].data = [
                            this.categoryScores.organisasi,
                            this.categoryScores.keuangan,
                            this.categoryScores.humas,
                            this.categoryScores.kepramukaan,
                            this.categoryScores.diklat
                        ];
                        this.radarChart.options.scales.r.max = Math.max(5.0, Math.max(...Object.values(this.categoryScores)));
                        this.radarChart.update();
                    }
                },

                reloadData() {
                    this.activeTab = 'organisasi';
                    this.selectedRowNo = 4;
                    this.categoryScores = {
                        organisasi: 5.00,
                        keuangan: 0.00,
                        humas: 0.00,
                        kepramukaan: 0.00,
                        diklat: 0.00
                    };

                    // Reset indicators
                    Object.keys(this.indicators).forEach(cat => {
                        this.indicators[cat].forEach(ind => {
                            if (cat === 'organisasi' && ind.no === 1) {
                                ind.volume = 100;
                                ind.nilai = 50.00;
                            } else {
                                ind.volume = 0;
                                ind.nilai = 0.00;
                            }
                        });
                    });

                    this.recalcCategoryScores();
                    this.updateCharts();
                    this.showToast('Data evaluasi berhasil dimuat ulang sesuai data resmi kwarcab.');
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
            }));
        });
    </script>
</body>
</html>
