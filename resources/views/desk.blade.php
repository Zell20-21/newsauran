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
        
        /* Custom scrollbar styling for indicator table */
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
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body style="background-color: #E5ECE9;"
      class="text-slate-800 font-sans antialiased min-h-screen selection:bg-[#1E5631] selection:text-white"
      x-data="sauranDashboard()"
      x-init="initDashboard()">

    <!-- ========================================================================= -->
    <!-- TOP NAVIGATION BAR (SAURAN Dashboard, Kwarran Selector, Entry Eviden, etc) -->
    <!-- ========================================================================= -->
    <header class="bg-white border-b border-stone-200/80 sticky top-0 z-30 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <!-- Left: Logo, Dashboard Title & Kwarran Dropdown Pill -->
            <div class="flex items-center gap-3 sm:gap-4">
                <a href="{{ route('desk') }}" class="flex items-center gap-2">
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

            <!-- Right: Actions (ENTRY EVIDEN, RELOAD DATA, LOGOUT) -->
            <div class="flex items-center gap-3 sm:gap-5 text-xs sm:text-sm font-bold no-print">
                <button type="button" 
                        @click="openEntryEvidenModal()"
                        style="color: #007A87;"
                        class="hover:underline tracking-wider uppercase transition cursor-pointer">
                    ENTRY EVIDEN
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
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 print-full">
        
        <!-- Page Title & Orange Accent Bar -->
        <div class="text-center mb-6">
            <h1 class="font-black text-xl sm:text-2xl text-slate-800 tracking-wider uppercase">
                EVALUASI KWARRAN TERGIAT
            </h1>
            <div class="w-14 h-1 rounded-full mx-auto mt-1.5" style="background-color: #EA580C;"></div>
        </div>

        <!-- Filter / Assessment Type Card -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200/80 p-3 mb-6 no-print">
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
        </div>

        <!-- Top Grid: 2 Cards (Bar Chart on Left, Radar Chart & Summary on Right) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            
            <!-- Left Card: Kwarran Total Score Bar Chart -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200/80 p-5 sm:p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs sm:text-sm font-bold tracking-wider uppercase text-slate-700" 
                            x-text="activeKwarran.name.toUpperCase()">
                            KWARRAN BABAKAN MADANG
                        </h2>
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
                                <td class="py-1.5 px-3 text-right font-bold" style="color: #0284C7;" x-text="formatScore(categoryScores.organisasi)">5.00</td>
                            </tr>
                            <tr>
                                <td class="py-1.5 px-3 uppercase">KEU-ADM-SAR</td>
                                <td class="py-1.5 px-3 text-right font-bold" style="color: #0284C7;" x-text="formatScore(categoryScores.keuangan)">0.00</td>
                            </tr>
                            <tr>
                                <td class="py-1.5 px-3 uppercase">HUMAS-ABDIMAS</td>
                                <td class="py-1.5 px-3 text-right font-bold" style="color: #0284C7;" x-text="formatScore(categoryScores.humas)">0.00</td>
                            </tr>
                            <tr>
                                <td class="py-1.5 px-3 uppercase">PRAMUKA</td>
                                <td class="py-1.5 px-3 text-right font-bold" style="color: #0284C7;" x-text="formatScore(categoryScores.kepramukaan)">0.00</td>
                            </tr>
                            <tr>
                                <td class="py-1.5 px-3 uppercase">DIKLAT</td>
                                <td class="py-1.5 px-3 text-right font-bold" style="color: #0284C7;" x-text="formatScore(categoryScores.diklat)">0.00</td>
                            </tr>
                            <tr class="bg-slate-50 border-t-2 border-slate-200 font-extrabold">
                                <td class="py-2 px-3 uppercase text-slate-800">TOTAL</td>
                                <td class="py-2 px-3 text-right text-sm font-extrabold" style="color: #0284C7;" x-text="formatScore(totalScore)">5.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>

        <!-- Bottom Card: "NILAI INDIKATOR PER BIDANG" -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200/80 p-5 sm:p-6 mb-8 print-full">
            
            <h2 class="text-center font-black text-base sm:text-lg text-slate-800 tracking-wide uppercase mb-5">
                NILAI INDIKATOR PER BIDANG
            </h2>

            <!-- Bidang Bar (Single continuous blue bar matching image) -->
            <div style="background-color: #0074A6;" class="rounded-md p-1.5 flex items-center justify-between gap-1.5 shadow-xs mb-4 no-print overflow-x-auto">
                <template x-for="cat in categories" :key="cat.id">
                    <button type="button"
                            @click="setActiveTab(cat.id)"
                            class="flex-1 min-w-[130px] py-2 px-3 text-xs sm:text-sm font-bold tracking-wider uppercase text-center transition cursor-pointer rounded"
                            :style="activeTab === cat.id 
                                ? 'background-color: #FFFFFF; color: #156643; border: 2px solid #0F172A; box-shadow: 0 1px 2px rgba(0,0,0,0.1);' 
                                : 'color: #FFFFFF; background-color: transparent;'">
                        <span x-text="cat.tab_name"></span>
                    </button>
                </template>
            </div>

            <!-- Subtitle based on active tab -->
            <p class="italic text-slate-700 text-xs sm:text-sm mb-4 font-normal" x-text="currentCategorySubtitle">
                Penilaian Bidang Organisasi (Bobot = 10.00 %)
            </p>

            <!-- Indicators Table (Scrollable) -->
            <div class="overflow-x-auto overflow-y-auto max-h-[360px] rounded-md border border-slate-200 scrollbar-custom relative">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="sticky top-0 z-10 shadow-xs">
                        <tr style="background-color: #C6A482; color: #0F172A;" class="font-bold uppercase text-xs">
                            <th class="w-12 text-center py-2.5 px-2" style="background-color: #C6A482;">#</th>
                            <th class="text-left py-2.5 px-3" style="background-color: #C6A482;">INDIKATOR</th>
                            <th class="w-28 text-center py-2.5 px-2" style="background-color: #C6A482;">BOBOT (%)</th>
                            <th class="w-36 text-center py-2.5 px-2" style="background-color: #C6A482;">VOLUME/FREKUENSI</th>
                            <th class="w-28 text-center py-2.5 px-2" style="background-color: #C6A482;">NILAI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800 text-xs sm:text-sm">
                        <template x-for="(ind, idx) in currentIndicators" :key="ind.no">
                            <tr class="transition cursor-pointer"
                                :class="selectedRowNo === ind.no ? 'bg-[#ECEAE4]' : 'hover:bg-slate-50'"
                                @click="selectedRowNo = ind.no">
                                
                                <!-- No -->
                                <td class="text-center py-2 px-2 text-slate-700 font-normal" x-text="ind.no"></td>
                                
                                <!-- Indicator Name -->
                                <td class="py-2 px-3 text-slate-800 font-normal" x-text="ind.name"></td>

                                <!-- Bobot (%) -->
                                <td class="text-center py-2 px-2 text-slate-700 font-normal" x-text="ind.bobot"></td>

                                <!-- Volume / Frekuensi -->
                                <td class="text-center py-2 px-2 text-slate-800 font-normal">
                                    <input type="number" 
                                           min="0" 
                                           x-model.number="ind.volume"
                                           @input="calculateIndicatorScore(idx)"
                                           class="w-20 text-center text-xs py-1 px-2 bg-white border border-slate-300 rounded focus:border-[#0074A6] focus:ring-1 focus:ring-[#0074A6] font-semibold text-slate-800 focus:outline-none shadow-2xs">
                                </td>

                                <!-- Nilai -->
                                <td class="text-center py-2 px-2 text-slate-800 font-normal"
                                    x-text="ind.nilai.toFixed(2)">
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Summary Bidang Footer (Jumlah & Nilai Akhir) -->
            <div class="mt-2 text-xs sm:text-sm">
                <!-- Row 1: Jumlah -->
                <div class="py-2.5 px-3 flex items-center justify-between border-b border-slate-300">
                    <span class="font-bold text-slate-800">Jumlah</span>
                    <span class="font-bold text-slate-800 text-right" x-text="formatScore(currentCategoryRawTotal)">50.00</span>
                </div>
                <!-- Row 2: Nilai Akhir -->
                <div class="py-2.5 px-3 flex items-center justify-between border-b border-slate-300">
                    <span class="text-slate-800 font-bold">
                        Nilai Akhir <span class="font-normal text-slate-500">(Jumlah x Bobot Bidang)</span>
                    </span>
                    <span class="font-bold text-slate-800 text-right" x-text="formatScore(currentCategoryFinalScore)">5.00</span>
                </div>
            </div>

            <!-- Export To PDF Button -->
            <div class="mt-6 flex justify-center no-print">
                <button type="button"
                        @click="exportPdf()"
                        style="background-color: #0284C7; color: #FFFFFF;"
                        class="hover:opacity-90 font-bold py-2.5 px-7 rounded-md text-xs sm:text-sm shadow-xs transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export To PDF</span>
                </button>
            </div>

        </div>

    </main>

    <!-- ========================================================================= -->
    <!-- MODAL: ENTRY EVIDEN & PENGISIAN VOLUME -->
    <!-- ========================================================================= -->
    <div x-show="entryEvidenModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto no-print"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
             @click="entryEvidenModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl border border-slate-200 overflow-hidden transform transition-all p-6"
                 @click.stop>
                
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-800 uppercase tracking-wide">
                            Entri Berkas Eviden Ranting
                        </h3>
                        <p class="text-xs text-slate-500" x-text="activeKwarran.name"></p>
                    </div>
                    <button type="button" 
                            @click="entryEvidenModalOpen = false"
                            class="text-slate-400 hover:text-slate-600 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="saveEviden()" class="mt-4 space-y-4 text-xs sm:text-sm">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Bidang Penilaian</label>
                        <select x-model="modalForm.categoryId" 
                                @change="onModalCategoryChange()"
                                class="w-full border border-slate-300 rounded-md px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#00749C]">
                            <template x-for="cat in categories" :key="cat.id">
                                <option :value="cat.id" x-text="cat.full_name"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Indikator Penilaian</label>
                        <select x-model="modalForm.indicatorIndex"
                                class="w-full border border-slate-300 rounded-md px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#00749C]">
                            <template x-for="(item, idx) in modalIndicators" :key="item.no">
                                <option :value="idx" x-text="item.no + '. ' + item.name + ' (Bobot: ' + item.bobot + '%)'"></option>
                            </template>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Volume / Frekuensi</label>
                            <input type="number" 
                                   min="0" 
                                   x-model.number="modalForm.volume"
                                   required
                                   class="w-full border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00749C]">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Status Berkas</label>
                            <input type="text" 
                                   value="Siap Diverifikasi Asesor"
                                   readonly
                                   class="w-full bg-slate-50 border border-slate-200 rounded-md px-3 py-2 text-slate-500">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tautan Berkas Digital (Google Drive / Cloud)</label>
                        <input type="url" 
                               x-model="modalForm.fileLink"
                               placeholder="https://drive.google.com/..."
                               class="w-full border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00749C]">
                        <p class="text-[11px] text-slate-400 mt-1">Pastikan hak akses berkas disetel agar tim asesor dapat memeriksa dokumen bukti.</p>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea x-model="modalForm.notes" 
                                  rows="2"
                                  placeholder="Contoh: Lampiran SK No. 12 Tahun 2026 dan Berita Acara Rapat..."
                                  class="w-full border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00749C]"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button"
                                @click="entryEvidenModalOpen = false"
                                class="px-4 py-2 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-md cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                                style="background-color: #00749C; color: #FFFFFF;"
                                class="hover:opacity-90 px-5 py-2 text-xs sm:text-sm font-bold rounded-md shadow-xs cursor-pointer">
                            Simpan & Hitung Nilai
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- TOAST NOTIFICATION -->
    <!-- ========================================================================= -->
    <div x-show="toastVisible" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed bottom-5 right-5 z-50 bg-slate-900 text-white px-4 py-3 rounded-lg shadow-xl flex items-center gap-2.5 text-xs sm:text-sm no-print">
        <span class="w-2 h-2 rounded-full inline-block" style="background-color: #22C55E;"></span>
        <span x-text="toastMessage"></span>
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
                assessmentType: 'mandiri',
                categories: @js($categories),
                activeTab: '{{ $defaultTab }}',
                selectedRowNo: 8,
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

                    // Plugin to render exact score badge on the horizontal bar
                    const scoreLabelPlugin = {
                        id: 'scoreLabelPlugin',
                        afterDatasetsDraw: (chart) => {
                            const { ctx } = chart;
                            const meta = chart.getDatasetMeta(0);
                            if (!meta.data || !meta.data[0]) return;

                            const bar = meta.data[0];
                            const score = chart.data.datasets[0].data[0];
                            const text = (score || 0).toFixed(1);

                            ctx.save();
                            ctx.font = 'bold 13px Inter, sans-serif';
                            ctx.fillStyle = '#FFFFFF';
                            ctx.textAlign = 'right';
                            ctx.textBaseline = 'middle';

                            // Position text inside the end of the green bar
                            const xPos = Math.max(bar.x - 12, 35);
                            ctx.fillText(text, xPos, bar.y);
                            ctx.restore();
                        }
                    };

                    // 1. Horizontal Bar Chart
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
                                    max: Math.max(5.0, Math.ceil(this.totalScore)),
                                    grid: { color: '#E2E8F0', drawBorder: false },
                                    ticks: {
                                        stepSize: 1.0,
                                        callback: (v) => v.toFixed(1),
                                        font: { size: 11, family: 'Inter' },
                                        color: '#64748B'
                                    }
                                },
                                y: {
                                    display: false,
                                    grid: { display: false }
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
                        },
                        plugins: [scoreLabelPlugin]
                    });

                    // 2. Spider / Radar Chart
                    this.radarChart = new Chart(radarCanvas.getContext('2d'), {
                        type: 'radar',
                        data: {
                            labels: [
                                `ORGANISASI (${this.categoryScores.organisasi.toFixed(1)})`,
                                'HUMAS-ABDIMAS',
                                'DIKLAT',
                                'PRAMUKA',
                                'KEU-ADM-SAR'
                            ],
                            datasets: [{
                                data: [
                                    this.categoryScores.organisasi,
                                    this.categoryScores.humas,
                                    this.categoryScores.diklat,
                                    this.categoryScores.kepramukaan,
                                    this.categoryScores.keuangan
                                ],
                                backgroundColor: 'rgba(34, 197, 94, 0.18)',
                                borderColor: '#22C55E',
                                borderWidth: 1.5,
                                pointBackgroundColor: '#22C55E',
                                pointBorderColor: '#FFFFFF',
                                pointBorderWidth: 1.5,
                                pointRadius: 3,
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
                        this.barChart.data.datasets[0].data = [this.totalScore];
                        this.barChart.options.scales.x.max = Math.max(5.0, Math.ceil(this.totalScore));
                        this.barChart.update();
                    }

                    if (this.radarChart) {
                        this.radarChart.data.labels = [
                            `ORGANISASI (${this.categoryScores.organisasi.toFixed(1)})`,
                            'HUMAS-ABDIMAS',
                            'DIKLAT',
                            'PRAMUKA',
                            'KEU-ADM-SAR'
                        ];
                        this.radarChart.data.datasets[0].data = [
                            this.categoryScores.organisasi,
                            this.categoryScores.humas,
                            this.categoryScores.diklat,
                            this.categoryScores.kepramukaan,
                            this.categoryScores.keuangan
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
                    this.selectedRowNo = 8;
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
