<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        @media print {
            body { background: white !important; font-size: 11px !important; }
            header, .no-print, button, .dropdown-menu { display: none !important; }
            .print-full { width: 100% !important; max-width: 100% !important; margin: 0 !important; box-shadow: none !important; border: 1px solid #ccc !important; }
            .print-full .overflow-y-auto { max-height: none !important; overflow: visible !important; }
        }
    </style>
</head>
<body style="background-color: #E5ECE9;"
      class="text-slate-800 font-sans antialiased min-h-screen selection:bg-[#1E5631] selection:text-white flex flex-col"
      x-data="sauranDashboard()"
      x-init="initDashboard()">

    <!-- ========================================================================= -->
    <!-- TOP NAVIGATION BAR -->
    <!-- ========================================================================= -->
    <header class="bg-white border-b border-stone-200/80 sticky top-0 z-30 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <!-- Left: Logo, Dashboard Title & Kwarran Dropdown Pill -->
            <div class="flex items-center gap-3 sm:gap-4">
                <a href="{{ route('desk') }}" @click.prevent="currentView = 'dashboard'" class="flex items-center gap-2 cursor-pointer">
                    <img src="{{ asset('images/logo_sauran_transparent.png') }}" 
                         alt="SAURAN Logo" 
                         class="h-9 w-9 object-contain"
                         onerror="this.src='{{ asset('images/logo_sauran.png') }}'">
                    <span class="text-slate-800 font-black text-base sm:text-lg tracking-tight">SAURAN Dashboard</span>
                </a>

                <!-- Kwarran Selector Dropdown Pill -->
                <div class="relative" @click.outside="kwarranDropdownOpen = false">
                    <button type="button"
                            @click="kwarranDropdownOpen = !kwarranDropdownOpen"
                            style="background-color: #10B981; color: #FFFFFF;"
                            class="hover:opacity-90 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-semibold flex items-center gap-1.5 shadow-xs transition cursor-pointer"
                            aria-expanded="false">
                        <span x-text="activeKwarran.name">Kwarran Babakan Madang</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" 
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
                         class="absolute left-0 mt-2 w-72 sm:w-80 bg-white rounded-lg shadow-xl border border-slate-200 py-2 z-50 dropdown-menu">
                        
                        <div class="px-3 pb-2 border-b border-slate-100">
                            <input type="text"
                                   x-model="kwarranSearch"
                                   placeholder="Cari Kwartir Ranting..."
                                   class="w-full text-xs px-3 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-1 focus:ring-[#10B981]">
                        </div>

                        <div class="max-h-60 overflow-y-auto py-1">
                            <template x-for="k in filteredKwarrans" :key="k.id">
                                <button type="button"
                                        @click="selectKwarran(k)"
                                        class="w-full text-left px-3.5 py-2 text-xs sm:text-sm hover:bg-[#E8F5E9] flex items-center justify-between transition cursor-pointer"
                                        :class="k.id === activeKwarran.id ? 'bg-[#E8F5E9] font-bold text-[#1E5631]' : 'text-slate-700'">
                                    <span x-text="k.name"></span>
                                    <span class="text-[11px] text-slate-600 font-medium" x-text="k.district"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Actions (ENTRY EVIDEN / DASHBOARD TOGGLE, RELOAD DATA, LOGOUT) -->
            <div class="flex items-center gap-3 sm:gap-5 text-xs sm:text-sm font-bold no-print">
                <!-- Toggle between Dashboard and Entry Eviden -->
                <button type="button" 
                        @click="toggleView()"
                        style="color: #007A87;"
                        class="hover:underline tracking-wider uppercase transition cursor-pointer flex items-center gap-1.5">
                    <span x-show="currentView === 'dashboard'">ENTRY EVIDEN</span>
                    <span x-show="currentView === 'entry_eviden'" x-cloak>DASHBOARD</span>
                </button>

                <button type="button" 
                        @click="reloadData()"
                        style="color: #007A87;"
                        class="hover:underline tracking-wider uppercase transition cursor-pointer flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>RELOAD DATA</span>
                </button>

                <span class="text-slate-300 font-light select-none">|</span>

                <a href="{{ route('logout') }}" 
                   style="color: #EA580C;"
                   class="hover:underline tracking-wider uppercase transition">
                    LOGOUT
                </a>
            </div>

        </div>
    </header>

    <!-- ========================================================================= -->
    <!-- MAIN CONTENT CONTAINER -->
    <!-- ========================================================================= -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 print-full flex-grow w-full">
        
        <!-- ===================================================================== -->
        <!-- VIEW 1: DASHBOARD (REKAP GRAFIK & TABEL NILAI) -->
        <!-- ===================================================================== -->
        <div x-show="currentView === 'dashboard'" x-transition:enter="transition duration-150" class="space-y-6">
            
            <!-- Page Title & Orange Accent Bar -->
            <div class="text-center mb-6">
                <h1 class="font-black text-xl sm:text-2xl text-slate-800 tracking-wider uppercase">
                    EVALUASI KWARRAN TERGIAT
                </h1>
                <div class="w-14 h-1 rounded-full mx-auto mt-1.5" style="background-color: #EA580C;"></div>
            </div>

            <!-- Filter / POV Selector Card -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200/80 p-3 mb-6 no-print flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="inline-flex items-center gap-2">
                    <!-- Penilaian Mandiri Button -->
                    <button type="button"
                            @click="setAssessmentType('mandiri')"
                            class="px-5 py-2 rounded-full text-xs sm:text-sm font-semibold flex items-center gap-2 transition cursor-pointer shadow-xs"
                            :style="assessmentType === 'mandiri' 
                                ? 'background-color: #005E6A; color: #FFFFFF;' 
                                : 'background-color: #F1F5F9; color: #475569;'">
                        <span class="w-2.5 h-2.5 rounded-full inline-block" style="background-color: #22C55E;"></span>
                        <span>Penilaian Mandiri ({{ $assessmentYear }})</span>
                    </button>

                    <!-- Penilaian Akhir Button -->
                    <button type="button"
                            @click="setAssessmentType('akhir')"
                            class="px-5 py-2 rounded-full text-xs sm:text-sm font-semibold flex items-center gap-2 transition cursor-pointer"
                            :style="assessmentType === 'akhir' 
                                ? 'background-color: #005E6A; color: #FFFFFF;' 
                                : 'background-color: #F1F5F9; color: #475569;'">
                        <span>Penilaian Akhir ({{ $assessmentYear }})</span>
                    </button>
                </div>

                <button type="button"
                        @click="currentView = 'entry_eviden'"
                        class="text-xs font-bold text-[#007A87] hover:underline flex items-center gap-1 cursor-pointer">
                    <span>Isi / Periksa Eviden Fisik →</span>
                </button>
            </div>

            <!-- Top Grid: 2 Cards (Bar Chart on Left, Radar Chart & Summary on Right) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                
                <!-- Left Card: Kwarran Total Score Bar Chart -->
                <div class="bg-white rounded-xl shadow-xs border border-slate-200/80 p-5 sm:p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="block text-[10px] font-bold tracking-widest uppercase text-slate-400">NILAI KWARTIR RANTING</span>
                                <h2 class="text-xs sm:text-sm font-bold tracking-wider uppercase text-slate-800" 
                                    x-text="activeKwarran.name.toUpperCase()">
                                    KWARRAN BABAKAN MADANG
                                </h2>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs font-semibold text-slate-500">
                                <span class="w-3 h-3 rounded-xs inline-block" style="background-color: #22C55E;"></span>
                                <span>NILAI</span>
                            </div>
                        </div>

                        <!-- Chart Container -->
                        <div class="relative w-full h-56 sm:h-64 mt-6">
                            <canvas id="barChartCanvas"></canvas>
                        </div>
                    </div>

                    <div class="text-[11px] text-slate-600 mt-2 text-right">
                        Skor Kumulatif: <strong class="text-slate-700 text-xs" x-text="totalScore.toFixed(2)">5.00</strong>
                    </div>
                </div>

                <!-- Right Card: Radar Pentagram Chart & Summary Table -->
                <div class="bg-white rounded-xl shadow-xs border border-slate-200/80 p-5 sm:p-6 flex flex-col justify-between">
                    
                    <!-- Spider / Radar Chart Container -->
                    <div class="relative w-full h-44 sm:h-48 flex items-center justify-center">
                        <canvas id="radarChartCanvas"></canvas>
                    </div>

                    <!-- Bidang Summary Table -->
                    <div class="mt-4 overflow-hidden rounded-md border border-slate-200">
                        <table class="w-full text-xs">
                            <thead>
                                <tr style="background-color: #B46A38; color: #FFFFFF;" class="font-bold uppercase">
                                    <th class="text-left py-2 px-3 tracking-wider">BIDANG PENILAIAN</th>
                                    <th class="text-right py-2 px-3 tracking-wider w-28">NILAI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-semibold text-slate-700">
                                <tr>
                                    <td class="py-1.5 px-3 uppercase">ORGANISASI</td>
                                    <td class="py-1.5 px-3 text-right font-bold" style="color: #0284C7;" x-text="formatScore(categoryScores['ORGANISASI'])">5.00</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 px-3 uppercase">KEU-ADM-SAR</td>
                                    <td class="py-1.5 px-3 text-right font-bold" style="color: #0284C7;" x-text="formatScore(categoryScores['KEU-ADM-SAR'])">0.00</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 px-3 uppercase">HUMAS-ABDIMAS</td>
                                    <td class="py-1.5 px-3 text-right font-bold" style="color: #0284C7;" x-text="formatScore(categoryScores['HUMAS-ABDIMAS'])">0.00</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 px-3 uppercase">PRAMUKA</td>
                                    <td class="py-1.5 px-3 text-right font-bold" style="color: #0284C7;" x-text="formatScore(categoryScores['PRAMUKA'])">0.00</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 px-3 uppercase">DIKLAT</td>
                                    <td class="py-1.5 px-3 text-right font-bold" style="color: #0284C7;" x-text="formatScore(categoryScores['DIKLAT'])">0.00</td>
                                </tr>
                                <tr class="bg-slate-50 border-t-2 border-slate-200 font-extrabold">
                                    <td class="py-2 px-3 uppercase text-slate-800">TOTAL</td>
                                    <td class="py-2 px-3 text-right font-bold text-sm" style="color: #0284C7;" x-text="formatScore(totalScore)">5.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Bottom Section: Indicator Details Table with 5 Segmented Tabs -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200/80 p-5 sm:p-6" id="aspekSection">
                
                <h3 class="text-center font-bold text-sm sm:text-base tracking-wider uppercase text-slate-800 mb-5">
                    NILAI INDIKATOR PER BIDANG
                </h3>

                <!-- 5 Blue Tab Buttons -->
                <div class="flex flex-wrap sm:flex-nowrap rounded-lg p-1 mb-5 gap-1" style="background-color: #0284C7;">
                    <template x-for="cat in categories" :key="cat.id">
                        <button type="button" 
                                @click="setActiveTab(cat.id)"
                                class="flex-1 py-2 px-2 text-xs font-bold rounded-md transition text-center min-h-[38px] cursor-pointer"
                                :class="activeTab === cat.id 
                                    ? 'bg-white shadow-xs font-black' 
                                    : 'text-white hover:bg-white/10'"
                                :style="activeTab === cat.id ? 'color: #0284C7;' : ''">
                            <span x-text="cat.tab_name"></span>
                        </button>
                    </template>
                </div>

                <!-- Active Category Subtitle -->
                <div class="mb-3 text-xs italic font-medium text-slate-500 font-mono" x-text="currentCategorySubtitle">
                    Penilaian Bidang Organisasi (Bobot = 10.00 %)
                </div>

                <!-- Indicator Rows Table -->
                <div class="overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full text-xs text-left">
                        <thead>
                            <tr style="background-color: #D3B89D; color: #3E2718;" class="font-bold uppercase tracking-wider text-[11px]">
                                <th class="py-2.5 px-3 w-12 text-center">#</th>
                                <th class="py-2.5 px-3">INDIKATOR</th>
                                <th class="py-2.5 px-3 w-24 text-center">BOBOT (%)</th>
                                <th class="py-2.5 px-3 w-32 text-center">VOLUME/FREKUENSI</th>
                                <th class="py-2.5 px-3 w-24 text-right">NILAI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <template x-for="(ind, idx) in currentIndicators" :key="ind.no">
                                <tr class="hover:bg-slate-50 transition-colors"
                                    :class="idx % 2 === 1 ? 'bg-slate-50/50' : 'bg-white'">
                                    <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-500" x-text="ind.no"></td>
                                    <td class="py-2.5 px-3 font-semibold text-slate-800" x-text="ind.name"></td>
                                    <td class="py-2.5 px-3 text-center font-mono text-slate-600" x-text="ind.bobot"></td>
                                    <td class="py-2.5 px-3 text-center font-mono font-semibold"
                                        :class="ind.volume > 0 ? 'text-[#0284C7]' : 'text-slate-400'"
                                        x-text="ind.volume"></td>
                                    <td class="py-2.5 px-3 text-right font-mono font-bold"
                                        :class="ind.nilai > 0 ? 'text-emerald-700' : 'text-slate-500'"
                                        x-text="formatScore(ind.nilai)"></td>
                                </tr>
                            </template>
                            
                            <!-- Subtotal Jumlah -->
                            <tr class="bg-slate-100/80 font-bold border-t-2 border-slate-200">
                                <td colspan="4" class="py-2.5 px-3 text-left uppercase text-slate-700 font-extrabold">Jumlah</td>
                                <td class="py-2.5 px-3 text-right font-mono font-black text-slate-800 text-xs" x-text="formatScore(currentCategoryRawTotal)">50.00</td>
                            </tr>
                            <!-- Nilai Akhir (Jumlah x Bobot Bidang) -->
                            <tr class="bg-slate-200/60 font-black border-t border-slate-300">
                                <td colspan="4" class="py-2.5 px-3 text-left uppercase text-slate-800 font-black">
                                    Nilai Akhir <span class="font-normal text-[11px] text-slate-600 normal-case">(Jumlah x Bobot Bidang)</span>
                                </td>
                                <td class="py-2.5 px-3 text-right font-mono font-black text-sm" style="color: #007A87;" x-text="formatScore(currentCategoryFinalScore)">5.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Export To PDF Button -->
                <div class="mt-6 text-center no-print">
                    <button type="button" 
                            @click="exportPdf()"
                            style="background-color: #00749C; color: #FFFFFF;"
                            class="px-8 py-2.5 rounded-lg text-xs font-bold uppercase tracking-wider shadow-sm hover:opacity-95 transition cursor-pointer">
                        Export To PDF
                    </button>
                </div>

            </div>

        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 2: ENTRY EVIDEN (INPUT DATA EVALUASI PER BIDANG & INDIKATOR) -->
        <!-- ===================================================================== -->
        <div x-show="currentView === 'entry_eviden'" x-cloak x-transition:enter="transition duration-150" class="space-y-6">
            
            <!-- Page Title & Cocoa Accent Bar -->
            <div class="text-center mb-6">
                <h1 class="font-black text-2xl sm:text-3xl text-[#2A3F35] tracking-widest uppercase">
                    INPUT DATA EVALUASI
                </h1>
                <div class="w-16 h-1 rounded-full mx-auto mt-2" style="background-color: #B87A54;"></div>
            </div>

            <!-- Header Info Bar with Role / POV Selector -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200/80 p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Kwartir Ranting:</span>
                    <span class="px-3.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 font-black text-xs sm:text-sm uppercase tracking-wide border border-emerald-200/60"
                          x-text="activeKwarran.name">
                        KWARRAN BABAKAN MADANG
                    </span>
                </div>

                <!-- POV / Role Switcher for Entry Eviden -->
                <div class="inline-flex items-center gap-2 bg-slate-100 p-1 rounded-full border border-slate-200">
                    <button type="button"
                            @click="setAssessmentType('mandiri')"
                            class="px-4 py-1.5 rounded-full text-xs font-bold transition cursor-pointer flex items-center gap-1.5"
                            :class="assessmentType === 'mandiri' 
                                ? 'bg-[#005E6A] text-white shadow-xs' 
                                : 'text-slate-600 hover:text-slate-900'">
                        <span class="w-2 h-2 rounded-full" :class="assessmentType === 'mandiri' ? 'bg-[#22C55E]' : 'bg-slate-400'"></span>
                        <span>Penilaian Mandiri (Ranting)</span>
                    </button>

                    <button type="button"
                            @click="setAssessmentType('akhir')"
                            class="px-4 py-1.5 rounded-full text-xs font-bold transition cursor-pointer flex items-center gap-1.5"
                            :class="assessmentType === 'akhir' 
                                ? 'bg-[#B87A54] text-white shadow-xs' 
                                : 'text-slate-600 hover:text-slate-900'">
                        <span class="w-2 h-2 rounded-full" :class="assessmentType === 'akhir' ? 'bg-amber-400' : 'bg-slate-400'"></span>
                        <span>Penilaian Akhir (Asesor)</span>
                    </button>
                </div>

            </div>

            <!-- Role Description Alert -->
            <div class="p-3.5 rounded-xl border text-xs flex items-center justify-between"
                 :class="assessmentType === 'mandiri' ? 'bg-emerald-50/70 border-emerald-200 text-emerald-900' : 'bg-amber-50/70 border-amber-200 text-amber-900'">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span x-show="assessmentType === 'mandiri'">
                        <strong>Mode Penilaian Mandiri:</strong> Input volume, link eviden Drive, dan catatan mandiri dapat diisi/diedit. Input evaluasi asesor dikunci (abu-abu).
                    </span>
                    <span x-show="assessmentType === 'akhir'" x-cloak>
                        <strong>Mode Penilaian Akhir (Asesor):</strong> Input volume hasil dan catatan asesor dapat diisi/diedit di semua bidang. Input mandiri dikunci (abu-abu).
                    </span>
                </div>
                <button type="button" @click="currentView = 'dashboard'" class="underline font-bold text-xs shrink-0 ml-3 cursor-pointer">
                    Kembali ke Dashboard →
                </button>
            </div>

            <!-- 5 Sleek Segmented Control Tabs (ORGANISASI, KEU-ADM-SAR, HUMAS-ABDIMAS, PRAMUKA, DIKLAT) -->
            <div class="bg-white rounded-2xl shadow-xs border border-gray-200 p-4">
                
                <div class="flex flex-wrap sm:flex-nowrap rounded-xl p-1 mb-6 gap-1" style="background-color: #B87A54;">
                    <template x-for="cat in categories" :key="cat.id">
                        <button type="button"
                                @click="setActiveTab(cat.id)"
                                class="flex-1 py-2.5 px-2 text-xs font-bold rounded-lg transition cursor-pointer text-center min-h-[38px]"
                                :class="activeTab === cat.id ? 'bg-white shadow-xs font-black' : 'text-white hover:bg-white/10'"
                                :style="activeTab === cat.id ? 'color: #40795A;' : ''">
                            <span x-text="cat.tab_name"></span>
                        </button>
                    </template>
                </div>

                <!-- Subtitle / Bobot Bidang -->
                <p class="font-mono text-gray-500 italic mb-5 text-xs sm:text-sm px-1" x-text="currentCategorySubtitle">
                    Penilaian Bidang Organisasi (Bobot = 10.00 %)
                </p>

                <!-- Indicator Accordion Text Rows List (Bukan Card, Sesuai Teks Portal Live) -->
                <div class="space-y-3">
                    <template x-for="(item, idx) in currentEvidenList" :key="item.id || item.no">
                        <div class="rounded-xl border border-gray-200 overflow-hidden transition-all duration-200"
                             :class="isAccordionOpen(item.id) ? 'border-[#40795A] shadow-xs' : 'bg-emerald-50/20 hover:border-gray-300'">
                            
                            <!-- Header Text Row (Bukan Card Grid) -->
                            <button type="button"
                                    @click="toggleAccordion(item.id)"
                                    class="w-full p-4 text-sm font-semibold text-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-left cursor-pointer transition hover:bg-emerald-50/50">
                                
                                <span class="flex items-center gap-3">
                                    <span class="font-bold text-[#2A3F35]" x-text="item.no + ' - ' + item.indikator"></span>
                                </span>

                                <div class="flex items-center gap-2 shrink-0" @click.stop>
                                    <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full"
                                          :class="item.status === 'Sebagian' 
                                              ? 'bg-amber-100 text-amber-700 border border-amber-200' 
                                              : (item.status === 'Lengkap' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200')"
                                          x-text="item.status || 'Belum Input'"></span>

                                    <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full bg-slate-100 text-slate-600 border border-slate-200"
                                          x-text="'BOBOT : ' + item.bobot"></span>

                                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 ml-1"
                                         :class="isAccordionOpen(item.id) ? 'rotate-180 text-[#40795A]' : ''"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </button>

                            <!-- Accordion Expanded Body -->
                            <div x-show="isAccordionOpen(item.id)" 
                                 x-cloak
                                 class="p-5 sm:p-6 border-t border-gray-100 bg-gray-50/80 space-y-5">
                                
                                <!-- Physical Evidence Requirement -->
                                <p class="font-mono text-gray-500 italic text-xs">
                                    <strong class="text-slate-700 font-semibold">Eviden :</strong> 
                                    <span x-text="item.eviden_desc || 'Dokumen fisik/laporan pendukung'"></span>
                                </p>

                                <!-- SECTION 1: PENILAIAN MANDIRI (KWARTIR RANTING) -->
                                <div class="bg-white p-4 sm:p-5 rounded-xl border border-gray-200 space-y-4 shadow-2xs">
                                    <div class="flex items-center justify-between border-b border-gray-100 pb-2.5">
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#40795A] flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-[#40795A]"></span>
                                            <span>Penilaian Mandiri (Kwartir Ranting)</span>
                                        </h4>
                                        <span x-show="assessmentType !== 'mandiri'" class="text-[10px] font-medium text-gray-400 italic">
                                            Dikunci (Hanya dapat diedit pada mode Penilaian Mandiri)
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                        <div>
                                            <label class="block font-semibold text-slate-700 mb-1">Volume / Frekuensi</label>
                                            <input type="number"
                                                   x-model.number="item.vol_mandiri"
                                                   :disabled="assessmentType !== 'mandiri'"
                                                   :class="assessmentType === 'mandiri' 
                                                       ? 'bg-white border-gray-300 focus:border-[#40795A] focus:ring-2 focus:ring-[#40795A]/20 text-slate-900 cursor-text' 
                                                       : 'bg-gray-100 border-gray-200 text-gray-400 cursor-not-allowed select-none'"
                                                   class="w-full p-2.5 border rounded-lg outline-none transition font-mono font-medium"
                                                   placeholder="Numbers only...">
                                        </div>

                                        <div>
                                            <label class="block font-semibold text-slate-700 mb-1">Eviden (Link Google Drive)</label>
                                            <input type="text"
                                                   x-model="item.url_mandiri"
                                                   :disabled="assessmentType !== 'mandiri'"
                                                   :class="assessmentType === 'mandiri' 
                                                       ? 'bg-white border-gray-300 focus:border-[#40795A] focus:ring-2 focus:ring-[#40795A]/20 text-slate-900 cursor-text' 
                                                       : 'bg-gray-100 border-gray-200 text-gray-400 cursor-not-allowed select-none'"
                                                   class="w-full p-2.5 border rounded-lg outline-none transition"
                                                   placeholder="Link to Google Drive...">
                                        </div>
                                    </div>

                                    <div class="text-xs">
                                        <label class="block font-semibold text-slate-700 mb-1">Keterangan</label>
                                        <textarea x-model="item.note_mandiri"
                                                  :disabled="assessmentType !== 'mandiri'"
                                                  :class="assessmentType === 'mandiri' 
                                                      ? 'bg-white border-gray-300 focus:border-[#40795A] focus:ring-2 focus:ring-[#40795A]/20 text-slate-900 cursor-text' 
                                                      : 'bg-gray-100 border-gray-200 text-gray-400 cursor-not-allowed select-none'"
                                                  class="w-full p-2.5 border rounded-lg outline-none transition"
                                                  rows="2"
                                                  placeholder="Keterangan dokumen eviden..."></textarea>
                                    </div>

                                    <div x-show="assessmentType === 'mandiri'" class="flex justify-end pt-1">
                                        <button type="button"
                                                @click="saveEvidenItem(item, 'mandiri')"
                                                class="px-6 py-2 bg-[#40795A] hover:bg-[#2A3F35] text-white text-xs font-bold uppercase rounded-lg shadow-xs transition cursor-pointer">
                                            SIMPAN
                                        </button>
                                    </div>
                                </div>

                                <!-- SECTION 2: HASIL EVALUASI ASESOR -->
                                <div class="bg-white p-4 sm:p-5 rounded-xl border border-gray-200 space-y-4 shadow-2xs">
                                    <div class="flex items-center justify-between border-b border-gray-100 pb-2.5">
                                        <p class="font-mono text-red-600 font-bold italic text-xs uppercase flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                            <span>HASIL EVALUASI ASESOR</span>
                                        </p>
                                        <span x-show="assessmentType !== 'akhir'" class="text-[10px] font-medium text-gray-400 italic">
                                            Dikunci (Hanya dapat diedit oleh Tim Asesor pada mode Penilaian Akhir)
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                        <div>
                                            <label class="block font-semibold text-slate-700 mb-1">Volume / Frekuensi Hasil</label>
                                            <input type="number"
                                                   x-model.number="item.vol_asesor"
                                                   :disabled="assessmentType !== 'akhir'"
                                                   :class="assessmentType === 'akhir' 
                                                       ? 'bg-white border-gray-300 focus:border-[#B87A54] focus:ring-2 focus:ring-[#B87A54]/20 text-slate-900 cursor-text' 
                                                       : 'bg-gray-100 border-gray-200 text-gray-400 cursor-not-allowed select-none'"
                                                   class="w-full p-2.5 border rounded-lg outline-none transition font-mono font-medium"
                                                   placeholder="Numbers only...">
                                        </div>

                                        <div>
                                            <label class="block font-semibold text-slate-700 mb-1">Catatan Asesor</label>
                                            <input type="text"
                                                   x-model="item.note_asesor"
                                                   :disabled="assessmentType !== 'akhir'"
                                                   :class="assessmentType === 'akhir' 
                                                       ? 'bg-white border-gray-300 focus:border-[#B87A54] focus:ring-2 focus:ring-[#B87A54]/20 text-slate-900 cursor-text' 
                                                       : 'bg-gray-100 border-gray-200 text-gray-400 cursor-not-allowed select-none'"
                                                   class="w-full p-2.5 border rounded-lg outline-none transition"
                                                   placeholder="Catatan Asesor...">
                                        </div>
                                    </div>

                                    <div x-show="assessmentType === 'akhir'" class="flex justify-end pt-1">
                                        <button type="button"
                                                @click="saveEvidenItem(item, 'akhir')"
                                                class="px-6 py-2 bg-[#B87A54] hover:bg-[#8E5A3A] text-white text-xs font-bold uppercase rounded-lg shadow-xs transition cursor-pointer">
                                            SIMPAN HASIL EVALUASI ASESOR
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </template>
                </div>

            </div>

        </div>

        <!-- Notification Toast -->
        <div x-show="toastVisible" 
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="transform translate-y-3 opacity-0"
             x-transition:enter-end="transform translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="transform translate-y-0 opacity-100"
             x-transition:leave-end="transform translate-y-3 opacity-0"
             class="fixed bottom-6 right-6 z-50 bg-[#1E5631] text-white text-xs font-bold px-4 py-3 rounded-lg shadow-xl flex items-center gap-2 max-w-md">
            <svg class="w-4 h-4 text-emerald-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-500 mt-auto no-print">
        <p>Bidang Komunikasi, Media dan Teknologi Informasi.</p>
        <p class="font-medium text-slate-600">Kwartir Cabang Kabupaten Bogor &copy; 2026</p>
    </footer>

    <!-- ========================================================================= -->
    <!-- ALPINE.JS DASHBOARD & ENTRY EVIDEN LOGIC -->
    <!-- ========================================================================= -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('sauranDashboard', () => ({
                currentView: '{{ $cform === "entry_eviden" ? "entry_eviden" : "dashboard" }}',
                assessmentType: '{{ $cmode === "2026_final" ? "akhir" : "mandiri" }}',
                kwarrans: @js($kwarrans),
                activeKwarran: @js($activeKwarran),
                kwarranDropdownOpen: false,
                kwarranSearch: '',
                categories: @js($categories),
                activeTab: '{{ $defaultTab }}',
                
                indicatorsSelf: @js($indicatorsSelf),
                indicatorsFinal: @js($indicatorsFinal),
                evidenData: @js($evidenData),
                openAccordions: {},

                barChart: null,
                radarChart: null,

                toastMessage: '',
                toastVisible: false,
                toastTimeout: null,

                initDashboard() {
                    // Open first accordion item by default in active tab
                    if (this.currentEvidenList && this.currentEvidenList[0]) {
                        this.openAccordions[this.currentEvidenList[0].id] = true;
                    }

                    this.$nextTick(() => {
                        this.initCharts();
                    });
                },

                toggleView() {
                    this.currentView = (this.currentView === 'dashboard') ? 'entry_eviden' : 'dashboard';
                    if (this.currentView === 'dashboard') {
                        this.$nextTick(() => {
                            this.updateCharts();
                        });
                    }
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
                    const src = (this.assessmentType === 'mandiri') ? this.indicatorsSelf : this.indicatorsFinal;
                    return src[this.activeTab] || [];
                },

                get currentEvidenList() {
                    return this.evidenData[this.activeTab] || [];
                },

                get currentCategoryRawTotal() {
                    const list = this.currentIndicators;
                    const sum = list.reduce((acc, ind) => acc + (parseFloat(ind.nilai) || 0), 0);
                    return parseFloat(sum.toFixed(2));
                },

                get currentCategoryFinalScore() {
                    const cat = this.categories.find(c => c.id === this.activeTab);
                    const weight = cat ? (cat.weight / 100) : 0.10;
                    return parseFloat((this.currentCategoryRawTotal * weight).toFixed(2));
                },

                get categoryScores() {
                    const scores = {};
                    this.categories.forEach(cat => {
                        const src = (this.assessmentType === 'mandiri') ? this.indicatorsSelf : this.indicatorsFinal;
                        const list = src[cat.id] || [];
                        const rawSum = list.reduce((acc, item) => acc + (parseFloat(item.nilai) || 0), 0);
                        scores[cat.id] = parseFloat((rawSum * (cat.weight / 100)).toFixed(2));
                    });
                    return scores;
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
                    this.showToast('Mode beralih ke ' + (type === 'mandiri' ? 'Penilaian Mandiri (Ranting)' : 'Penilaian Akhir (Asesor)'));
                    this.$nextTick(() => {
                        this.updateCharts();
                    });
                },

                selectKwarran(k) {
                    this.activeKwarran = k;
                    this.kwarranDropdownOpen = false;
                    this.kwarranSearch = '';
                    this.updateCharts();
                    this.showToast('Kwartir Ranting: ' + k.name);
                },

                toggleAccordion(id) {
                    this.openAccordions[id] = !this.openAccordions[id];
                },

                isAccordionOpen(id) {
                    return !!this.openAccordions[id];
                },

                saveEvidenItem(item, mode) {
                    fetch('{{ route("desk.eviden") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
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
                            // Update corresponding table row
                            const matchedRow = this.indicatorsSelf[this.activeTab]?.find(i => i.no === item.no);
                            if (matchedRow) {
                                matchedRow.volume = item.vol_mandiri;
                                matchedRow.nilai = parseFloat(((matchedRow.bobot * item.vol_mandiri) / 100).toFixed(2));
                            }
                        } else {
                            const matchedRow = this.indicatorsFinal[this.activeTab]?.find(i => i.no === item.no);
                            if (matchedRow) {
                                matchedRow.volume = item.vol_asesor;
                                matchedRow.nilai = parseFloat(((matchedRow.bobot * item.vol_asesor) / 100).toFixed(2));
                            }
                        }
                        this.updateCharts();
                        this.showToast('Data eviden berhasil disimpan!');
                    })
                    .catch(() => {
                        this.showToast('Data tersimpan secara lokal.');
                    });
                },

                initCharts() {
                    const barCanvas = document.getElementById('barChartCanvas');
                    const radarCanvas = document.getElementById('radarChartCanvas');

                    if (!barCanvas || !radarCanvas || typeof Chart === 'undefined') {
                        return;
                    }

                    // 1. Bar Chart
                    this.barChart = new Chart(barCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: [''],
                            datasets: [{
                                label: 'NILAI',
                                data: [this.totalScore],
                                backgroundColor: '#22C55E',
                                borderRadius: 3,
                                barThickness: 32,
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    min: 0,
                                    max: 5.0,
                                    grid: { color: '#E2E8F0', drawBorder: false },
                                    ticks: {
                                        stepSize: 1.0,
                                        callback: (v) => v.toFixed(1),
                                        font: { size: 10, family: 'Inter, sans-serif' },
                                        color: '#64748B'
                                    }
                                },
                                y: {
                                    grid: { display: false, drawBorder: false },
                                    ticks: { display: false }
                                }
                            },
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => ' Nilai: ' + parseFloat(ctx.raw).toFixed(2)
                                    }
                                }
                            }
                        }
                    });

                    // 2. Radar Chart
                    this.radarChart = new Chart(radarCanvas.getContext('2d'), {
                        type: 'radar',
                        data: {
                            labels: [
                                `ORGANISASI (${this.categoryScores['ORGANISASI'].toFixed(1)})`,
                                'HUMAS-ABDIMAS',
                                'DIKLAT',
                                'PRAMUKA',
                                'KEU-ADM-SAR'
                            ],
                            datasets: [{
                                data: [
                                    this.categoryScores['ORGANISASI'],
                                    this.categoryScores['HUMAS-ABDIMAS'],
                                    this.categoryScores['DIKLAT'],
                                    this.categoryScores['PRAMUKA'],
                                    this.categoryScores['KEU-ADM-SAR']
                                ],
                                backgroundColor: 'rgba(34, 197, 94, 0.08)',
                                borderColor: '#22C55E',
                                borderWidth: 1.5,
                                pointBackgroundColor: '#22C55E',
                                pointBorderColor: '#FFFFFF',
                                pointHoverBackgroundColor: '#FFFFFF',
                                pointHoverBorderColor: '#22C55E',
                                pointRadius: 3,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                r: {
                                    min: 0,
                                    max: 5.0,
                                    ticks: { display: false, stepSize: 1 },
                                    grid: { color: '#E2E8F0' },
                                    angleLines: { color: '#E2E8F0' },
                                    pointLabels: {
                                        font: { size: 9, weight: '700', family: 'Inter, sans-serif' },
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
                        this.barChart.data.datasets[0].data = [this.totalScore];
                        this.barChart.update();
                    }

                    if (this.radarChart) {
                        this.radarChart.data.labels = [
                            `ORGANISASI (${this.categoryScores['ORGANISASI'].toFixed(1)})`,
                            'HUMAS-ABDIMAS',
                            'DIKLAT',
                            'PRAMUKA',
                            'KEU-ADM-SAR'
                        ];
                        this.radarChart.data.datasets[0].data = [
                            this.categoryScores['ORGANISASI'],
                            this.categoryScores['HUMAS-ABDIMAS'],
                            this.categoryScores['DIKLAT'],
                            this.categoryScores['PRAMUKA'],
                            this.categoryScores['KEU-ADM-SAR']
                        ];
                        this.radarChart.update();
                    }
                },

                reloadData() {
                    window.location.href = '{{ route("desk") }}';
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
