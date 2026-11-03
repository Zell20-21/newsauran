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
                            @click="openEntryEvidenModal()"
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
                            @click="openEntryEvidenModal()"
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
                    @click="openEntryEvidenModal(); mobileNavOpen = false"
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
        
        <!-- Big Caption -->
        <section class="mb-8 text-center screen-only">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#2A3F35] uppercase tracking-widest">
                EVALUASI KWARRAN TERGIAT
            </h2>
            <div class="w-16 sm:w-20 h-1 bg-[#B87A54] mx-auto mt-3 rounded-full"></div>
        </section>

        <!-- Filter / Assessment Type Card (Pill selector matching screenshot) -->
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

            <!-- Blue Tab Buttons (ORGANISASI, KEU-ADM-SAR, HUMAS-ABDIMAS, PRAMUKA, DIKLAT) -->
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
                                <td class="px-5 py-3 font-medium text-gray-800 text-xs sm:text-sm" x-text="ind.name"></td>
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
            <div>Kwartir Cabang Kabupaten Bogor © 2026</div>
        </footer>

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
                        <span class="inline-block px-2.5 py-1 bg-slate-100 border border-slate-300 rounded text-[10px] font-bold uppercase text-slate-800"
                              x-text="assessmentType === 'mandiri' ? 'PENILAIAN MANDIRI ({{ $assessmentYear }})' : 'PENILAIAN AKHIR ASESOR ({{ $assessmentYear }})'">
                            PENILAIAN MANDIRI ({{ $assessmentYear }})
                        </span>
                        <div class="text-[9px] text-slate-500 mt-1 font-medium" x-text="'Dicetak: ' + currentDateFormatted"></div>
                    </div>
                </div>

                <!-- Judul Dokumen -->
                <div class="text-center my-4">
                    <h2 class="text-sm sm:text-base font-black uppercase text-slate-900 tracking-wider">
                        LEMBAR REKAPITULASI EVALUASI KWARTIR RANTING TERGIAT TAHUN {{ $assessmentYear }}
                    </h2>
                    <p class="text-xs font-extrabold uppercase text-slate-800 mt-1">
                        KWARTIR RANTING: <span style="color: #0074A6;" x-text="activeKwarran.name.toUpperCase()"></span>
                    </p>
                </div>

                <!-- Tabel Rekapitulasi Nilai Akhir Semua 5 Bidang -->
                <div class="mt-4 border border-slate-300 rounded overflow-hidden">
                    <table class="w-full text-xs border-collapse">
                        <thead>
                            <tr style="background-color: #0074A6; color: #FFFFFF;" class="font-bold uppercase text-[10px] tracking-wider">
                                <th class="w-10 text-center py-2 px-2 border border-slate-300">NO</th>
                                <th class="text-left py-2 px-3 border border-slate-300">BIDANG PENILAIAN</th>
                                <th class="w-24 text-center py-2 px-2 border border-slate-300">BOBOT</th>
                                <th class="w-32 text-right py-2 px-3 border border-slate-300">TOTAL MENTAH</th>
                                <th class="w-32 text-right py-2 px-3 border border-slate-300">NILAI AKHIR</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-slate-800 font-semibold text-xs">
                            @foreach ($categories as $idx => $c)
                            <tr>
                                <td class="text-center py-2 px-2 border border-slate-200">{{ $idx + 1 }}</td>
                                <td class="py-2 px-3 border border-slate-200 uppercase font-bold text-slate-900">{{ $c['full_name'] }}</td>
                                <td class="text-center py-2 px-2 border border-slate-200 font-normal">{{ $c['weight_label'] }}</td>
                                <td class="text-right py-2 px-3 border border-slate-200 font-normal" x-text="formatScore(getCategoryRawTotal('{{ $c['id'] }}'))">0.00</td>
                                <td class="text-right py-2 px-3 border border-slate-200 font-black text-[#0284C7]" x-text="formatScore(getCategoryFinalScore('{{ $c['id'] }}'))">0.00</td>
                            </tr>
                            @endforeach
                            <tr style="background-color: #F8FAFC;" class="font-black border-t-2 border-slate-400">
                                <td colspan="4" class="py-2.5 px-3 uppercase text-slate-900 text-right font-black">
                                    TOTAL NILAI AKHIR KUMULATIF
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
                    <p>3. Nilai Akhir Bidang dihitung dengan rumus resmi: <code class="bg-white px-1 py-0.5 border border-slate-200 rounded font-semibold text-slate-800">Total Skor Mentah Bidang × (Bobot Bidang / 100)</code>.</p>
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
                            Kwartir Ranting: <span class="font-bold text-slate-900 uppercase" x-text="activeKwarran.name"></span> • Bobot Bidang: <span class="font-bold text-slate-900">{{ $c['weight_label'] }}</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="text-[9px] font-bold px-2 py-0.5 bg-slate-100 border border-slate-300 rounded text-slate-700 uppercase">
                            Bidang {{ $catIdx + 1 }} dari 5
                        </span>
                    </div>
                </div>

                <!-- Tabel Rincian Indikator Bidang Ini (Gaya Sama Persis dengan Screenshot) -->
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
                            <tr class="hover:bg-slate-50">
                                <td class="text-center py-1.5 px-1 border border-slate-200 text-slate-600 font-normal">{{ $ind['no'] }}</td>
                                <td class="py-1.5 px-3 border border-slate-200 text-slate-800 leading-snug">{{ $ind['name'] }}</td>
                                <td class="text-center py-1.5 px-1 border border-slate-200 text-slate-600 font-normal">{{ $ind['bobot'] }}%</td>
                                <td class="text-center py-1.5 px-1 border border-slate-200 text-slate-700 font-medium"
                                    x-text="(indicators['{{ $c['id'] }}'] && indicators['{{ $c['id'] }}'][{{ $indIdx }}]) ? indicators['{{ $c['id'] }}'][{{ $indIdx }}].volume : '{{ $ind['volume'] }}'">
                                    {{ $ind['volume'] }}
                                </td>
                                <td class="text-center py-1.5 px-1 border border-slate-200 text-slate-700 font-semibold"
                                    x-text="(indicators['{{ $c['id'] }}'] && indicators['{{ $c['id'] }}'][{{ $indIdx }}]) ? indicators['{{ $c['id'] }}'][{{ $indIdx }}].nilai.toFixed(2) : '{{ number_format($ind['nilai'], 2) }}'">
                                    {{ number_format($ind['nilai'], 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Subtotal Bidang Footer -->
                <div class="mt-2 text-xs border border-slate-300 rounded bg-white overflow-hidden">
                    <div class="py-1.5 px-3 flex items-center justify-between border-b border-slate-200">
                        <span class="font-bold text-slate-800">Jumlah Skor Mentah ({{ $c['tab_name'] }})</span>
                        <span class="font-bold text-slate-800" x-text="formatScore(getCategoryRawTotal('{{ $c['id'] }}'))">0.00</span>
                    </div>
                    <div class="py-1.5 px-3 flex items-center justify-between bg-slate-50 font-bold">
                        <span class="text-slate-800">
                            Nilai Akhir Bidang <span class="font-normal text-slate-500">(Jumlah × Bobot {{ $c['weight_label'] }})</span>
                        </span>
                        <span class="text-sm font-extrabold text-[#0074A6]" x-text="formatScore(getCategoryFinalScore('{{ $c['id'] }}'))">0.00</span>
                    </div>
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
    <!-- MODAL: ENTRY EVIDEN & PENGISIAN VOLUME (Fully Responsive) -->
    <!-- ========================================================================= -->
    <div x-show="entryEvidenModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto no-print"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
             @click="entryEvidenModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-3 sm:p-4">
            <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden transform transition-all p-4 sm:p-6 my-auto"
                 @click.stop>
                
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800 uppercase tracking-wide">
                            Entri Berkas Eviden Ranting
                        </h3>
                        <p class="text-[11px] sm:text-xs text-slate-500" x-text="activeKwarran.name"></p>
                    </div>
                    <button type="button" 
                            @click="entryEvidenModalOpen = false"
                            class="text-slate-400 hover:text-slate-600 p-1 rounded-md transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="saveEviden()" class="mt-4 space-y-3.5 text-xs sm:text-sm">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Bidang Penilaian</label>
                        <select x-model="modalForm.categoryId" 
                                @change="onModalCategoryChange()"
                                class="w-full text-xs sm:text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#00749C]">
                            <template x-for="cat in categories" :key="cat.id">
                                <option :value="cat.id" x-text="cat.full_name"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Indikator Penilaian</label>
                        <select x-model="modalForm.indicatorIndex"
                                class="w-full text-xs sm:text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#00749C]">
                            <template x-for="(item, idx) in modalIndicators" :key="item.no">
                                <option :value="idx" x-text="item.no + '. ' + item.name + ' (Bobot: ' + item.bobot + '%)'"></option>
                            </template>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Volume / Frekuensi</label>
                            <input type="number" 
                                   min="0" 
                                   x-model.number="modalForm.volume"
                                   required
                                   class="w-full text-xs sm:text-sm border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00749C]">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Status Berkas</label>
                            <input type="text" 
                                   value="Siap Diverifikasi Asesor"
                                   readonly
                                   class="w-full text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-500">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tautan Berkas Digital (Google Drive / Cloud)</label>
                        <input type="url" 
                               x-model="modalForm.fileLink"
                               placeholder="https://drive.google.com/..."
                               class="w-full text-xs sm:text-sm border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00749C]">
                        <p class="text-[11px] text-slate-400 mt-1">Pastikan hak akses berkas disetel agar tim asesor dapat memeriksa dokumen bukti.</p>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea x-model="modalForm.notes" 
                                  rows="2"
                                  placeholder="Contoh: Lampiran SK No. 12 Tahun 2026 dan Berita Acara Rapat..."
                                  class="w-full text-xs sm:text-sm border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00749C]"></textarea>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button"
                                @click="entryEvidenModalOpen = false"
                                class="w-full sm:w-auto px-4 py-2 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-lg text-center cursor-pointer transition">
                            Batal
                        </button>
                        <button type="submit"
                                style="background-color: #00749C; color: #FFFFFF;"
                                class="w-full sm:w-auto hover:opacity-90 px-5 py-2 text-xs sm:text-sm font-bold rounded-lg shadow-xs text-center cursor-pointer transition">
                            Simpan & Hitung Nilai
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- TOAST NOTIFICATION (Responsive placement) -->
    <!-- ========================================================================= -->
    <div x-show="toastVisible" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-5 sm:max-w-md z-50 bg-slate-900 text-white px-4 py-3 rounded-xl shadow-xl flex items-center gap-2.5 text-xs sm:text-sm no-print">
        <span class="w-2.5 h-2.5 rounded-full inline-block shrink-0" style="background-color: #22C55E;"></span>
        <span x-text="toastMessage" class="grow"></span>
    </div>

    <!-- ========================================================================= -->
    <!-- ALPINE COMPONENT CONTROLLER SCRIPT -->
    <!-- ========================================================================= -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('sauranDashboard', () => ({
                kwarrans: @js($kwarrans),
                activeKwarran: @js($activeKwarran),
                kwarranDropdownOpen: false,
                kwarranSearch: '',
                mobileNavOpen: false,
                assessmentType: 'mandiri',
                categories: @js($categories),
                activeTab: '{{ $defaultTab }}',
                selectedRowNo: 4,
                categoryScores: @js($initialCategoryScores),
                indicators: @js($indicators),
                
                barChart: null,
                radarChart: null,
                
                entryEvidenModalOpen: false,
                modalForm: {
                    categoryId: 'keuangan',
                    indicatorIndex: 0,
                    volume: 1,
                    fileLink: '',
                    notes: '',
                },

                toastMessage: '',
                toastVisible: false,
                toastTimeout: null,

                initDashboard() {
                    this.recalcCategoryScores();
                    this.$nextTick(() => {
                        this.initCharts();
                    });

                    // Auto resize charts on window resize
                    window.addEventListener('resize', () => {
                        if (this.barChart) this.barChart.resize();
                        if (this.radarChart) this.radarChart.resize();
                    });
                },

                get filteredKwarrans() {
                    if (!this.kwarranSearch.trim()) return this.kwarrans;
                    const q = this.kwarranSearch.toLowerCase();
                    return this.kwarrans.filter(k => 
                        k.name.toLowerCase().includes(q) || 
                        k.district.toLowerCase().includes(q)
                    );
                },

                get currentCategorySubtitle() {
                    const cat = this.categories.find(c => c.id === this.activeTab);
                    return cat ? cat.subtitle : '';
                },

                get currentIndicators() {
                    return this.indicators[this.activeTab] || [];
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

                get modalIndicators() {
                    return this.indicators[this.modalForm.categoryId] || [];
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
                },

                setAssessmentType(type) {
                    this.assessmentType = type;
                    this.showToast('Mode beralih ke ' + (type === 'mandiri' ? 'Penilaian Mandiri' : 'Penilaian Akhir Asesor'));
                },

                selectKwarran(k) {
                    this.activeKwarran = k;
                    this.kwarranDropdownOpen = false;
                    this.kwarranSearch = '';
                    this.updateCharts();
                    this.showToast('Kwartir Ranting dipilih: ' + k.name);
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

                openEntryEvidenModal() {
                    this.modalForm.categoryId = this.activeTab;
                    this.modalForm.indicatorIndex = 0;
                    this.modalForm.volume = 1;
                    this.modalForm.fileLink = '';
                    this.modalForm.notes = '';
                    this.entryEvidenModalOpen = true;
                },

                openEvidenForIndicator(ind) {
                    this.modalForm.categoryId = this.activeTab;
                    const idx = this.currentIndicators.findIndex(i => i.no === ind.no);
                    this.modalForm.indicatorIndex = idx >= 0 ? idx : 0;
                    this.modalForm.volume = ind.volume > 0 ? ind.volume : 1;
                    this.modalForm.fileLink = '';
                    this.modalForm.notes = '';
                    this.entryEvidenModalOpen = true;
                },

                onModalCategoryChange() {
                    this.modalForm.indicatorIndex = 0;
                },

                saveEviden() {
                    const list = this.indicators[this.modalForm.categoryId];
                    if (list && list[this.modalForm.indicatorIndex]) {
                        list[this.modalForm.indicatorIndex].volume = Math.max(1, this.modalForm.volume);
                        
                        // Switch active tab to the edited category
                        this.activeTab = this.modalForm.categoryId;
                        this.calculateIndicatorScore(this.modalForm.indicatorIndex);
                    }

                    this.entryEvidenModalOpen = false;
                    this.showToast('Bukti eviden berhasil disimpan dan nilai diperbarui!');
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
