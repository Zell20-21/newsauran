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

        .custom-select-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .custom-select {
            width: 100%;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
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
            right: 18px;
            transform: translateY(-50%);
            pointer-events: none;
            color: #6b7280;
        }

        @media print {
            body { background: white !important; font-size: 11px !important; }
            header, .no-print, button, .dropdown-menu { display: none !important; }
            .print-full { width: 100% !important; max-width: 100% !important; margin: 0 !important; box-shadow: none !important; border: 1px solid #ccc !important; }
            .print-full .overflow-y-auto { max-height: none !important; overflow: visible !important; }
        }
    </style>
</head>
<body class="bg-[#E0ECE1] text-gray-700 min-h-screen flex flex-col font-sans"
      x-data="sauranDashboard()"
      x-init="initDashboard()">

    <!-- ========================================================================= -->
    <!-- TOP NAVIGATION BAR -->
    <!-- ========================================================================= -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            
            <!-- Left: Logo, Dashboard Title & Kwarran Dropdown Pill -->
            <div class="flex items-center gap-3">
                <a href="{{ route('desk') }}" @click.prevent="currentView = 'dashboard'" class="flex items-center gap-2 cursor-pointer">
                    <img src="{{ asset('images/logo_sauran_transparent.png') }}" 
                         alt="SAURAN Logo" 
                         class="h-8 w-8 object-contain"
                         onerror="this.src='{{ asset('images/logo_sauran.png') }}'">
                    <h1 class="text-lg font-bold text-[#2A3F35] tracking-tight">
                        SAURAN <span class="text-[#40795A]">Dashboard</span>
                    </h1>
                </a>

                <!-- Kwarran Selector Dropdown Pill -->
                <div class="relative" @click.outside="kwarranDropdownOpen = false">
                    <button type="button"
                            @click="kwarranDropdownOpen = !kwarranDropdownOpen"
                            class="px-2.5 py-0.5 text-[10px] font-semibold rounded-full bg-emerald-500 text-white shadow-2xs hover:opacity-95 flex items-center gap-1 cursor-pointer">
                        <span x-text="activeKwarran.name">Kwarran Babakan Madang</span>
                        <svg class="w-3 h-3 transition-transform duration-200" 
                             :class="kwarranDropdownOpen ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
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
                         class="absolute left-0 mt-2 w-72 bg-white rounded-lg shadow-xl border border-gray-200 py-2 z-50 dropdown-menu">
                        
                        <div class="px-3 pb-2 border-b border-gray-100">
                            <input type="text"
                                   x-model="kwarranSearch"
                                   placeholder="Cari Kwartir Ranting..."
                                   class="w-full text-xs px-3 py-1.5 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-[#40795A]">
                        </div>

                        <div class="max-h-60 overflow-y-auto py-1">
                            <template x-for="k in filteredKwarrans" :key="k.id">
                                <button type="button"
                                        @click="selectKwarran(k)"
                                        class="w-full text-left px-3.5 py-2 text-xs hover:bg-[#E0ECE1]/50 flex items-center justify-between transition cursor-pointer"
                                        :class="k.id === activeKwarran.id ? 'bg-[#E0ECE1] font-bold text-[#2A3F35]' : 'text-gray-700'">
                                    <span x-text="k.name"></span>
                                    <span class="text-[10px] text-gray-500 font-medium" x-text="k.district"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Actions (ENTRY EVIDEN / DASHBOARD TOGGLE, RELOAD DATA, LOGOUT) -->
            <nav class="flex items-center gap-2 sm:gap-3 no-print">
                <!-- Toggle between Dashboard and Entry Eviden -->
                <button type="button" 
                        @click="toggleView()"
                        class="px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#40795A] hover:bg-[#40795A]/10 rounded-md transition cursor-pointer">
                    <span x-show="currentView === 'dashboard'">Entry Eviden</span>
                    <span x-show="currentView === 'entry_eviden'" x-cloak>Dashboard</span>
                </button>

                <button type="button" 
                        @click="reloadData()"
                        class="text-xs font-semibold uppercase tracking-wider text-[#056da5] hover:text-[#2A3F35] transition cursor-pointer">
                    Reload Data!
                </button>

                <div class="h-4 w-px bg-gray-300 mx-1 sm:mx-2"></div>

                <a href="{{ route('logout') }}" 
                   class="text-xs font-semibold uppercase tracking-wider text-[#B87A54] hover:text-[#2A3F35] transition">
                    Logout
                </a>
            </nav>

        </div>
    </header>

    <!-- ========================================================================= -->
    <!-- MAIN CONTENT CONTAINER -->
    <!-- ========================================================================= -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 py-8 print-full">
        
        <!-- Big Caption: EVALUASI KWARRAN TERGIAT / INPUT DATA EVALUASI -->
        <section class="mb-8 text-center">
            <h2 class="text-3xl md:text-4xl font-extrabold text-[#2A3F35] uppercase tracking-widest">
                <small x-show="currentView === 'dashboard'">EVALUASI KWARRAN TERGIAT</small>
                <small x-show="currentView === 'entry_eviden'" x-cloak>INPUT DATA EVALUASI</small>
            </h2>
            <div class="w-20 h-1 bg-[#B87A54] mx-auto mt-4 rounded-full"></div>
        </section>

        <!-- Mode Selector Dropdown (Hanya Tampil di Dashboard Utama) -->
        <section x-show="currentView === 'dashboard'" x-cloak class="mb-8 max-w-4xl mx-auto no-print">
            <div class="custom-select-wrapper">
                <select class="custom-select cursor-pointer" 
                        name="cmbModeKET" 
                        id="cmbModeKET" 
                        @change="changeMode($event.target.value)">
                    <option value="" disabled :selected="!cmode">--- PILIH MODE ---</option>
                    <option value="2026_self" :selected="cmode === '2026_self'">Penilaian Mandiri</option>
                    <option value="2026_final" :selected="cmode === '2026_final'">Penilaian Akhir</option>
                </select>
                <div class="select-arrow">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- VIEW 1: DASHBOARD (GRAFIK BAR, RADAR, REKAP & TABEL INDIKATOR) -->
        <!-- ===================================================================== -->
        <div x-show="currentView === 'dashboard'" x-transition:enter="transition duration-150">
            
            <!-- Section 2: Charts Side by Side (Identik Gambar 2) -->
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                
                <!-- Left: Nilai Kwartir Ranting (Horizontal Bar Chart) -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-bold text-[#2A3F35]">NILAI KWARTIR RANTING</h2>
                        </div>
                        <div style="height: 380px;" class="relative">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Right: Radar Chart & Detail Summary Table -->
                <div id="detailSection" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center">
                    <h3 id="chartTitle" class="text-lg font-bold text-[#2A3F35] mb-2">HASIL NILAI AKHIR</h3>
                    <div class="w-full max-w-sm mb-4">
                        <canvas id="radarChart"></canvas>
                    </div>
                    <table class="w-full mt-2 border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#B87A54] text-white">
                                <th class="p-2.5 border border-[#B87A54] text-left text-xs font-bold uppercase tracking-wider">BIDANG PENILAIAN</th>
                                <th class="p-2.5 border border-[#B87A54] text-center w-28 text-xs font-bold uppercase tracking-wider">NILAI</th>
                            </tr>
                        </thead>
                        <tbody id="detailTable">
                            <template x-for="cat in categories" :key="cat.id">
                                <tr class="hover:bg-gray-50">
                                    <td class="p-2.5 border border-gray-200 text-gray-700 font-medium text-xs sm:text-sm" x-text="cat.tab_name"></td>
                                    <td class="p-2.5 border border-gray-200 text-center font-mono font-bold text-gray-800 text-xs sm:text-sm"
                                        x-text="formatScore(getCategoryFinalScore(cat.id))"></td>
                                </tr>
                            </template>
                            <tr class="font-bold bg-gray-50/80">
                                <td class="p-2.5 border border-gray-200 text-[#2A3F35] text-xs sm:text-sm">TOTAL</td>
                                <td class="p-2.5 border border-gray-200 text-center font-mono font-extrabold text-[#40795A] text-sm"
                                    x-text="formatScore(totalScore)"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </section>

            <!-- Section 3: Nilai Indikator Per Bidang (Identik Gambar 3) -->
            <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8" id="aspekSection">
                <h2 class="text-xl font-bold text-[#2A3F35] mb-6 text-center">NILAI INDIKATOR PER BIDANG</h2>

                <!-- 5 Blue Tab Buttons -->
                <div class="flex flex-wrap sm:flex-nowrap bg-[#056da5] rounded-xl p-1 mb-6 gap-1" id="tabContainer">
                    <template x-for="cat in categories" :key="cat.id">
                        <button type="button" 
                                @click="setActiveTab(cat.id)"
                                class="flex-1 py-2.5 px-2 text-xs font-bold rounded-lg transition cursor-pointer text-center min-h-[38px]"
                                :class="activeTab === cat.id ? 'bg-white text-[#40795A] shadow-sm font-black' : 'text-gray-100 hover:text-white'">
                            <span x-text="cat.tab_name"></span>
                        </button>
                    </template>
                </div>

                <!-- Active Tab Subtitle -->
                <p class="font-mono text-gray-500 italic mb-4 text-xs sm:text-sm" x-text="currentCategorySubtitle"></p>

                <!-- Indicator Table with Formula: Nilai = (Bobot * Vol) / 100 -->
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full text-sm text-left text-gray-600 rounded-lg overflow-hidden border-collapse">
                        <thead class="text-xs text-gray-800 uppercase font-bold">
                            <tr class="bg-[#d1b498]">
                                <th class="px-5 py-3 w-14 text-center">#</th>
                                <th class="px-5 py-3">Indikator</th>
                                <th class="px-5 py-3 text-center w-28">Bobot (%)</th>
                                <th class="px-5 py-3 text-center w-36">Volume/Frekuensi</th>
                                <th class="px-5 py-3 text-right w-28">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(row, idx) in currentIndicators" :key="row.no">
                                <tr class="border-b border-gray-100 hover:bg-[#edecea] transition-colors"
                                    :class="idx % 2 === 0 ? 'bg-gray-50/50' : 'bg-white'">
                                    <td class="px-5 py-3 text-center font-mono text-xs font-semibold" x-text="row.no"></td>
                                    <td class="px-5 py-3 font-medium text-gray-800 text-xs sm:text-sm" x-text="row.indikator"></td>
                                    <td class="px-5 py-3 text-center font-mono text-xs sm:text-sm" x-text="row.bobot"></td>
                                    <td class="px-5 py-3 text-center font-mono font-semibold text-xs sm:text-sm"
                                        :class="getActiveVolume(row) > 0 ? 'text-[#056da5] font-bold' : 'text-gray-500'"
                                        x-text="getActiveVolume(row)"></td>
                                    <td class="px-5 py-3 text-right font-mono font-bold text-xs sm:text-sm"
                                        :class="calculateRowNilai(row) > 0 ? 'text-[#40795A]' : 'text-gray-600'"
                                        x-text="formatScore(calculateRowNilai(row))"></td>
                                </tr>
                            </template>
                            
                            <!-- Subtotal Jumlah -->
                            <tr class="border-b border-gray-400 font-bold bg-white">
                                <td class="px-5 py-3 uppercase text-gray-800 font-bold" colspan="4">Jumlah</td>
                                <td class="px-5 py-3 text-right font-mono font-bold text-gray-900 text-sm"
                                    x-text="formatScore(currentCategoryRawTotal)"></td>
                            </tr>
                            
                            <!-- Nilai Akhir (Jumlah x Bobot Bidang) -->
                            <tr class="border-b border-gray-400 font-bold bg-white">
                                <td class="px-5 py-3 uppercase text-gray-800 font-bold" colspan="4">
                                    Nilai Akhir <span class="font-normal text-xs text-gray-500">(Jumlah x Bobot Bidang)</span>
                                </td>
                                <td class="px-5 py-3 text-right font-mono font-extrabold text-[#40795A] text-base"
                                    x-text="formatScore(currentCategoryFinalScore)"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Export To PDF Button -->
                <div class="mt-8 text-center no-print">
                    <button id="btnExportPdf" 
                            @click="exportPdf()"
                            class="px-8 py-3 bg-[#056da5] hover:bg-[#045582] text-white rounded-xl shadow-md hover:shadow-lg font-bold cursor-pointer transition">
                        Export To PDF
                    </button>
                </div>

            </section>

        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 2: ENTRY EVIDEN (INPUT DATA EVALUASI PER BIDANG & INDIKATOR) -->
        <!-- ===================================================================== -->
        <div x-show="currentView === 'entry_eviden'" x-cloak x-transition:enter="transition duration-150" class="space-y-6">
            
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
                                    <span class="font-bold text-slate-900 truncate text-sm" x-text="item.indikator"></span>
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
                                         :class="(userRole !== 'asesor' && cmode === '2026_self') 
                                             ? 'bg-white border-[#C4DFCC] shadow-2xs ring-1 ring-[#1E5631]/10' 
                                             : 'bg-stone-50/70 border-stone-200'">
                                        
                                        <div>
                                            <div class="flex items-center justify-between pb-2.5 mb-3.5 border-b"
                                                 :class="(userRole !== 'asesor' && cmode === '2026_self') ? 'border-stone-100' : 'border-stone-200/80'">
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
                                                           :disabled="userRole === 'asesor' || cmode !== '2026_self'"
                                                           :class="(userRole !== 'asesor' && cmode === '2026_self') 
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
                                                               :disabled="userRole === 'asesor' || cmode !== '2026_self'"
                                                               :class="(userRole !== 'asesor' && cmode === '2026_self') 
                                                                   ? 'bg-white border-stone-300 focus:border-[#1E5631] focus:ring-2 focus:ring-[#1E5631]/20 text-slate-900 cursor-text' 
                                                                   : 'bg-stone-100 border-stone-200 text-stone-600 cursor-not-allowed select-all pr-24'"
                                                               class="w-full p-2.5 border rounded-lg outline-none transition text-xs font-sans"
                                                               placeholder="https://drive.google.com/...">
                                                        
                                                        <button type="button"
                                                                x-show="userRole === 'asesor' || cmode !== '2026_self'"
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
                                                              :disabled="userRole === 'asesor' || cmode !== '2026_self'"
                                                              :class="(userRole !== 'asesor' && cmode === '2026_self') 
                                                                  ? 'bg-white border-stone-300 focus:border-[#1E5631] focus:ring-2 focus:ring-[#1E5631]/20 text-slate-900 cursor-text' 
                                                                  : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none'"
                                                              class="w-full p-2.5 border rounded-lg outline-none transition"
                                                              rows="2"
                                                              placeholder="Keterangan dokumen eviden..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="userRole !== 'asesor' && cmode === '2026_self'" class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-stone-100">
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
                                         :class="(userRole === 'asesor' || cmode === '2026_final') 
                                             ? 'bg-white border-[#DECFC2] shadow-2xs ring-1 ring-[#61381E]/10' 
                                             : 'bg-stone-50/70 border-stone-200'">
                                        
                                        <div>
                                            <div class="flex items-center justify-between pb-2.5 mb-3.5 border-b"
                                                 :class="(userRole === 'asesor' || cmode === '2026_final') ? 'border-stone-100' : 'border-stone-200/80'">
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
                                                           :disabled="userRole !== 'asesor' && cmode !== '2026_final'"
                                                           :class="(userRole === 'asesor' || cmode === '2026_final') 
                                                               ? 'bg-white border-stone-300 focus:border-[#61381E] focus:ring-2 focus:ring-[#61381E]/20 text-slate-900 cursor-text' 
                                                               : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none font-semibold'"
                                                           class="w-full p-2.5 border rounded-lg outline-none transition font-mono font-medium"
                                                           placeholder="Volume hasil verifikasi...">
                                                </div>

                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Catatan Asesor</label>
                                                    <textarea x-model="item.note_asesor"
                                                              :disabled="userRole !== 'asesor' && cmode !== '2026_final'"
                                                              :class="(userRole === 'asesor' || cmode === '2026_final') 
                                                                  ? 'bg-white border-stone-300 focus:border-[#61381E] focus:ring-2 focus:ring-[#61381E]/20 text-slate-900 cursor-text' 
                                                                  : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none'"
                                                              class="w-full p-2.5 border rounded-lg outline-none transition"
                                                              rows="2"
                                                              placeholder="Catatan hasil verifikasi berkas..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="userRole === 'asesor' || cmode === '2026_final'" class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-stone-100">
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

    <!-- Footer (Identik Gambar 3) -->
    <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-500 mt-auto no-print">
        <p>Bidang Komunikasi, Media dan Teknologi Informasi.</p>
        <p class="font-medium text-gray-600">Kwartir Cabang Kabupaten Bogor &copy; {{ date('Y') }}</p>
    </footer>

    <!-- ========================================================================= -->
    <!-- ALPINE.JS DASHBOARD & REALTIME CALCULATION LOGIC -->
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
                    if (this.currentView === 'entry_eviden') {
                        this.cmode = (this.userRole === 'asesor') ? '2026_final' : '2026_self';
                    }

                    // Open first accordion item by default in active tab
                    if (this.currentEvidenList && this.currentEvidenList[0]) {
                        this.openAccordions[this.currentEvidenList[0].id] = true;
                    }

                    this.$nextTick(() => {
                        this.initCharts();
                    });
                },

                changeMode(newMode) {
                    this.cmode = newMode;
                    this.showToast('Mode beralih ke ' + (newMode === '2026_self' ? 'Penilaian Mandiri' : 'Penilaian Akhir'));
                    this.recalculateScores();
                },

                toggleView() {
                    this.currentView = (this.currentView === 'dashboard') ? 'entry_eviden' : 'dashboard';
                    if (this.currentView === 'entry_eviden') {
                        this.cmode = (this.userRole === 'asesor') ? '2026_final' : '2026_self';
                    } else {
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

                get currentCategoryTitle() {
                    const cat = this.categories.find(c => c.id === this.activeTab);
                    return cat ? cat.full_name : '';
                },

                get currentCategorySubtitle() {
                    const cat = this.categories.find(c => c.id === this.activeTab);
                    return cat ? cat.subtitle : '';
                },

                get currentIndicators() {
                    return this.evidenData[this.activeTab] || [];
                },

                get currentEvidenList() {
                    return this.evidenData[this.activeTab] || [];
                },

                get currentProgress() {
                    const list = this.currentEvidenList;
                    const total = list.length;
                    if (total === 0) return { filled: 0, unfilled: 0, total: 0, percent: 0 };
                    const isAsesor = (this.userRole === 'asesor' || this.cmode === '2026_final');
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
                    const isAsesor = (this.userRole === 'asesor' || this.cmode === '2026_final');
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

                get areAllAccordionsOpen() {
                    const list = this.filteredEvidenList;
                    if (!list.length) return false;
                    return list.every(i => !!this.openAccordions[i.id]);
                },

                // Active volume based on current mode (Mandiri vs Asesor)
                getActiveVolume(row) {
                    if (this.cmode === '2026_self') {
                        return parseInt(row.vol_mandiri) || 0;
                    } else {
                        return parseInt(row.vol_asesor) || 0;
                    }
                },

                // Formula: Nilai = (Bobot * Volume) / 100
                calculateRowNilai(row) {
                    const vol = this.getActiveVolume(row);
                    const bobot = parseFloat(row.bobot) || 0;
                    if (vol > 0 && bobot > 0) {
                        return parseFloat(((bobot * vol) / 100).toFixed(2));
                    }
                    return 0.00;
                },

                // Subtotal Jumlah per category
                getCategoryRawTotal(catId) {
                    const list = this.evidenData[catId] || [];
                    const sum = list.reduce((acc, row) => acc + this.calculateRowNilai(row), 0);
                    return parseFloat(sum.toFixed(2));
                },

                get currentCategoryRawTotal() {
                    return this.getCategoryRawTotal(this.activeTab);
                },

                // Nilai Akhir = Jumlah x (Bobot Bidang / 100)
                getCategoryFinalScore(catId) {
                    const cat = this.categories.find(c => c.id === catId);
                    const weight = cat ? (cat.weight / 100) : 0.10;
                    const rawTotal = this.getCategoryRawTotal(catId);
                    return parseFloat((rawTotal * weight).toFixed(2));
                },

                get currentCategoryFinalScore() {
                    return this.getCategoryFinalScore(this.activeTab);
                },

                // Total Skor Kumulatif (Sum of Nilai Akhir 5 bidang)
                get totalScore() {
                    const sum = this.categories.reduce((acc, cat) => acc + this.getCategoryFinalScore(cat.id), 0);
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

                selectKwarran(k) {
                    this.activeKwarran = k;
                    this.kwarranDropdownOpen = false;
                    this.kwarranSearch = '';
                    this.updateCharts();
                    this.showToast('Kwartir Ranting: ' + k.name);
                },

                toggleAccordion(id) {
                    this.openAccordions[id] = !this.openAccordions[id];
                    this.openAccordions = { ...this.openAccordions };
                },

                toggleAllAccordions() {
                    const list = this.filteredEvidenList;
                    const targetState = !this.areAllAccordionsOpen;
                    const next = { ...this.openAccordions };
                    list.forEach(i => {
                        next[i.id] = targetState;
                    });
                    this.openAccordions = next;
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

                initCharts() {
                    const barCanvas = document.getElementById('barChart');
                    const radarCanvas = document.getElementById('radarChart');

                    if (!barCanvas || !radarCanvas || typeof Chart === 'undefined') {
                        return;
                    }

                    const kwarranLabel = (this.activeKwarran?.name || 'KWARRAN BABAKAN MADANG').toUpperCase();

                    // 1. Horizontal Bar Chart (Identik Gambar 2)
                    this.barChart = new Chart(barCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: [kwarranLabel],
                            datasets: [{
                                label: 'Nilai',
                                data: [this.totalScore],
                                backgroundColor: '#40795A',
                                borderWidth: 2,
                                borderColor: '#ffffff',
                                borderRadius: 4,
                                barThickness: 50,
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    min: 0,
                                    max: 5,
                                    grid: { color: '#E2E8F0', drawBorder: false },
                                    ticks: {
                                        stepSize: 1,
                                        callback: (v) => v,
                                        font: { size: 11, family: 'Inter, sans-serif' },
                                        color: '#64748B'
                                    }
                                },
                                y: {
                                    grid: { display: false, drawBorder: false },
                                    ticks: {
                                        font: { size: 10, weight: '700', family: 'Inter, sans-serif' },
                                        color: '#334155'
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top',
                                    labels: {
                                        boxWidth: 16,
                                        color: '#374151',
                                        font: { size: 11 }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => ' Nilai: ' + parseFloat(ctx.raw).toFixed(2)
                                    }
                                }
                            }
                        }
                    });

                    // 2. Radar Pentagram Chart (Identik Gambar 2)
                    const radarLabels = ['ORGANISASI', 'KEU-ADM-SAR', 'HUMAS-ABDIMAS', 'PRAMUKA', 'DIKLAT'];
                    const radarValues = radarLabels.map(l => this.getCategoryFinalScore(l));

                    this.radarChart = new Chart(radarCanvas.getContext('2d'), {
                        type: 'radar',
                        data: {
                            labels: radarLabels,
                            datasets: [{
                                label: kwarranLabel,
                                data: radarValues,
                                backgroundColor: 'rgba(64, 121, 90, 0.2)',
                                borderColor: '#40795A',
                                borderWidth: 2,
                                pointBackgroundColor: '#40795A',
                                pointBorderColor: '#FFFFFF',
                                pointRadius: 3,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            scales: {
                                r: {
                                    min: 0,
                                    max: 5,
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
                                legend: {
                                    display: true,
                                    position: 'top',
                                    labels: {
                                        boxWidth: 16,
                                        color: '#374151',
                                        font: { size: 10, weight: 'bold' }
                                    }
                                }
                            }
                        }
                    });
                },

                updateCharts() {
                    const kwarranLabel = (this.activeKwarran?.name || 'KWARRAN BABAKAN MADANG').toUpperCase();

                    if (this.barChart) {
                        this.barChart.data.labels = [kwarranLabel];
                        this.barChart.data.datasets[0].data = [this.totalScore];
                        this.barChart.update();
                    }

                    if (this.radarChart) {
                        const radarLabels = ['ORGANISASI', 'KEU-ADM-SAR', 'HUMAS-ABDIMAS', 'PRAMUKA', 'DIKLAT'];
                        this.radarChart.data.datasets[0].label = kwarranLabel;
                        this.radarChart.data.datasets[0].data = radarLabels.map(l => this.getCategoryFinalScore(l));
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
