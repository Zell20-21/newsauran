{{-- ========================================================================= --}}
{{-- TAB 1: DASHBOARD EVALUASI (Interactive Dynamic Radar & 40 Kwarran List) --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'dashboard'" x-cloak class="space-y-4">

    {{-- Full-Width Dashboard Control Toolbar (Bilah Kontrol Mandiri di Atas Grid) --}}
    <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-stone-200 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3 cursor-default">
        {{-- Left: Periode Kegiatan & Kwartir Evaluasi --}}
        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 w-full md:w-auto">
            {{-- 1. Periode Kegiatan (Default: Active Period from DB, e.g. 2026) --}}
            <div class="flex items-center gap-2 shrink-0">
                <span class="text-xs font-bold text-stone-500 uppercase tracking-wider">Periode:</span>
                <div class="relative">
                    <select :value="dashboardPeriod"
                            @change="setDashboardPeriod($event.target.value)"
                            class="text-xs sm:text-sm font-bold bg-alabaster text-stone-900 border border-stone-300 rounded-xl px-3 py-2 pr-8 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-sage cursor-pointer"
                            aria-label="Pilih Periode Kegiatan Evaluasi">
                        <template x-for="p in dashboardPeriods" :key="p.id_periode">
                            <option :value="p.th_periode"
                                    :selected="p.th_periode === dashboardPeriod"
                                    x-text="p.th_periode + (p.is_active ? ' (Aktif)' : '')">
                            </option>
                        </template>
                    </select>
                </div>
            </div>

            {{-- 2. Kwartir Evaluasi (Custom Searchable Combobox Popover) --}}
            <div class="flex items-center gap-2 w-full sm:w-auto sm:flex-initial"
                 x-data="{ open: false, search: '' }"
                 @click.outside="open = false"
                 @keydown.escape.window="open = false">
                <span class="text-xs font-bold text-stone-500 uppercase tracking-wider shrink-0">Kwartir:</span>
                
                <div class="relative flex-1 sm:flex-initial min-w-0">
                    {{-- Combobox Trigger Button --}}
                    <button type="button"
                            @click="open = !open; if (open) { $nextTick(() => $refs.kwartirSearchInput?.focus()); }"
                            class="min-h-9 px-3 py-1.5 rounded-xl bg-alabaster hover:bg-stone-100 text-stone-900 border border-stone-300 flex items-center justify-between gap-2.5 text-xs sm:text-sm font-bold transition-all cursor-pointer shadow-2xs hover:shadow-xs w-full sm:w-auto min-w-0 sm:min-w-[270px] max-w-full sm:max-w-[320px] focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                            aria-haspopup="listbox"
                            :aria-expanded="open"
                            aria-label="Pilih Kwartir Evaluasi">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="w-4 h-4 text-sage shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span class="truncate text-stone-900"
                                  x-text="dashboardIsKwarcab ? 'Kwarcab Kab. Bogor (Rata-rata)' : ('#' + (dashboardActiveProfile.rank || '') + ' ' + (dashboardActiveProfile.name || ''))">
                                Kwarcab Kab. Bogor (Rata-rata)
                            </span>
                        </div>
                        <svg class="w-4 h-4 text-stone-500 shrink-0 transition-transform duration-200"
                             :class="open ? 'rotate-180 text-sage' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Floating Searchable Dropdown Panel --}}
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         style="display: none;"
                         class="absolute left-0 top-full mt-1.5 w-80 sm:w-96 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-xl border border-stone-200 z-50 overflow-hidden flex flex-col max-h-[380px]"
                         role="listbox">
                        
                        {{-- Search Input Box inside Dropdown --}}
                        <div class="p-2.5 bg-stone-50 border-b border-stone-200 shrink-0">
                            <div class="relative">
                                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input x-ref="kwartirSearchInput"
                                       type="text"
                                       x-model="search"
                                       @input="dashboardSearch = search"
                                       placeholder="Cari ranting atau wilayah..."
                                       class="w-full pl-9 pr-8 py-2 bg-white border border-stone-300 rounded-xl text-xs text-stone-900 placeholder-stone-400 focus:outline-hidden focus:border-sage focus:ring-1 focus:ring-sage font-medium">
                                <button type="button"
                                        x-show="search"
                                        @click="search = ''; dashboardSearch = ''; $refs.kwartirSearchInput?.focus()"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 p-1 cursor-pointer"
                                        aria-label="Hapus pencarian">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Options List --}}
                        <div class="overflow-y-auto divide-y divide-stone-100 py-1 text-xs">
                            {{-- Kwarcab Average Row --}}
                            <button type="button"
                                    role="option"
                                    :aria-selected="dashboardIsKwarcab"
                                    @click="selectDashboardKwartir('kwarcab'); open = false; search = ''; dashboardSearch = ''"
                                    class="w-full px-3.5 py-2.5 text-left hover:bg-stone-50 flex items-center justify-between transition cursor-pointer group"
                                    :class="dashboardIsKwarcab ? 'bg-sand/30 font-bold text-sage' : 'text-stone-800'">
                                <div class="min-w-0 pr-2">
                                    <div class="font-bold text-xs group-hover:text-sage flex items-center gap-1.5">
                                        <span>Kwarcab Kab. Bogor</span>
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-sage/15 text-sage">Rata-rata</span>
                                    </div>
                                    <div class="text-[10px] text-stone-500 mt-0.5">Akumulasi 40 Kwartir Ranting se-Kabupaten Bogor</div>
                                </div>
                                <div class="shrink-0 text-right font-mono" x-show="dashboardIsKwarcab">
                                    <svg class="w-4 h-4 text-sage" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            </button>

                            {{-- 40 Kwarrans Section Label --}}
                            <div class="px-3.5 py-1.5 bg-stone-50/70 text-[10px] font-bold text-stone-500 uppercase tracking-wider flex items-center justify-between">
                                <span>40 Kwartir Ranting</span>
                                <span class="font-mono text-stone-400"
                                      x-text="(dashboardLeaderboard.filter(k => !search || k.name.toLowerCase().includes(search.toLowerCase()) || (k.district && k.district.toLowerCase().includes(search.toLowerCase())) || (k.wilayah && k.wilayah.toLowerCase().includes(search.toLowerCase()))).length) + ' ranting'"></span>
                            </div>

                            {{-- 40 Kwarrans Dynamic List --}}
                            <template x-for="k in dashboardLeaderboard.filter(k => !search || k.name.toLowerCase().includes(search.toLowerCase()) || (k.district && k.district.toLowerCase().includes(search.toLowerCase())) || (k.wilayah && k.wilayah.toLowerCase().includes(search.toLowerCase())))" :key="k.id_instansi">
                                <button type="button"
                                        role="option"
                                        :aria-selected="!dashboardIsKwarcab && dashboardActiveProfile.name === k.name"
                                        @click="selectDashboardKwartir(k.name); open = false; search = ''; dashboardSearch = ''"
                                        class="w-full px-3.5 py-2 text-left hover:bg-stone-50 flex items-center justify-between transition cursor-pointer group"
                                        :class="(!dashboardIsKwarcab && dashboardActiveProfile.name === k.name) ? 'bg-sand/30 font-bold text-sage' : 'text-stone-800'">
                                    <div class="min-w-0 pr-2">
                                        <div class="font-bold text-xs group-hover:text-sage truncate flex items-center gap-1.5">
                                            <span class="font-mono text-[11px] text-stone-400" x-text="'#' + k.rank"></span>
                                            <span x-text="k.name"></span>
                                        </div>
                                        <div class="text-[10px] text-stone-400 truncate mt-0.5" x-text="k.wilayah || k.district || '-'"></div>
                                    </div>
                                    <div class="shrink-0 text-right font-mono text-xs">
                                        <span class="font-black"
                                              :class="dashboardScoreType === 'verifikasi' ? 'text-sage' : 'text-taupe'"
                                              x-text="Number(k.skor_total || 0).toFixed(2)"></span>
                                    </div>
                                </button>
                            </template>

                            {{-- Empty State when no match --}}
                            <div x-show="dashboardLeaderboard.filter(k => !search || k.name.toLowerCase().includes(search.toLowerCase()) || (k.district && k.district.toLowerCase().includes(search.toLowerCase())) || (k.wilayah && k.wilayah.toLowerCase().includes(search.toLowerCase()))).length === 0"
                                 class="p-4 text-center text-xs text-stone-400 italic">
                                Tidak ada ranting yang sesuai dengan kata kunci pencarian.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol Cepat Kembali ke Kwarcab jika sedang memilih Kwarran --}}
                <template x-if="!dashboardIsKwarcab">
                    <button type="button"
                            @click="selectDashboardKwartir('kwarcab')"
                            class="text-xs font-bold px-2.5 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-800 border border-stone-300 transition-colors flex items-center gap-1.5 cursor-pointer shadow-2xs shrink-0 whitespace-nowrap"
                            title="Kembali ke profil rata-rata se-Kabupaten Bogor">
                        <svg class="w-3.5 h-3.5 text-stone-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span class="hidden sm:inline">Rata-rata </span><span>Kwarcab</span>
                    </button>
                </template>
            </div>

            {{-- Loading Spinner --}}
            <div x-show="isDashboardLoading" class="flex items-center gap-1.5 text-xs text-stone-400 font-semibold" style="display: none;">
                <svg class="animate-spin h-3.5 w-3.5 text-sage" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span>Memuat data...</span>
            </div>
        </div>

        {{-- Right: 3. Basis Penilaian Toggle (Verifikasi vs Mandiri) --}}
        <div class="flex items-center justify-between sm:justify-start gap-2 w-full md:w-auto pt-2.5 md:pt-0 border-t md:border-t-0 border-stone-100">
            <span class="text-xs font-bold text-stone-500 uppercase tracking-wider shrink-0">Basis Nilai:</span>
            <div class="inline-flex flex-1 sm:flex-initial p-0.5 bg-alabaster rounded-xl border border-stone-200 text-xs font-bold shadow-2xs">
                <button type="button"
                        @click="setDashboardScoreType('verifikasi')"
                        :class="dashboardScoreType === 'verifikasi' ? 'bg-sage text-white shadow-xs font-black' : 'text-stone-700 hover:text-stone-900'"
                        class="flex-1 sm:flex-initial px-3 py-1.5 rounded-lg transition-colors cursor-pointer flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="truncate">Nilai Akhir (Verifikasi)</span>
                </button>
                <button type="button"
                        @click="setDashboardScoreType('mandiri')"
                        :class="dashboardScoreType === 'mandiri' ? 'bg-taupe text-stone-900 shadow-xs font-black' : 'text-stone-700 hover:text-stone-900'"
                        class="flex-1 sm:flex-initial px-3 py-1.5 rounded-lg transition-colors cursor-pointer flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span class="truncate">Nilai Mandiri</span>
                </button>
            </div>
        </div>
    </div>

    {{-- 2-Column Visuals Grid (Preserving Original Column Positions: Left col-span-7, Right col-span-5) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        
        {{-- ================================================================= --}}
        {{-- LEFT COLUMN (lg:col-span-7): NILAI KWARTIR RANTING / FOKUS EVALUASI --}}
        {{-- ================================================================= --}}
        <div class="lg:col-span-7 bg-white p-4 sm:p-5 rounded-2xl border border-stone-200 shadow-2xs cursor-default flex flex-col">
            
            {{-- CASE A: DEFAULT KWARCAB (Menampilkan Akumulasi Capaian 40 Kwartir Ranting) --}}
            <template x-if="dashboardIsKwarcab">
                <div class="flex flex-col h-full">
                    {{-- Header Card --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3 pb-3 border-b border-stone-200">
                        <div>
                            <h3 class="text-sm font-black text-stone-900 uppercase tracking-tight">NILAI KWARTIR RANTING</h3>
                            <p class="text-xs text-stone-500 mt-0.5">Akumulasi Capaian 40 Kwartir Ranting se-Kabupaten Bogor</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            {{-- Filter Scope Komponen Nilai --}}
                            <div class="inline-flex overflow-x-auto no-scrollbar max-w-full p-0.5 bg-alabaster rounded-lg border border-sand text-[11px] font-semibold touch-pan-x">
                                <button type="button" 
                                        @click="kwarranScope = 'all'"
                                        :class="kwarranScope === 'all' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-700 hover:text-stone-900'"
                                        class="px-2.5 py-1 rounded-md transition-colors cursor-pointer whitespace-nowrap shrink-0">
                                    KESELURUHAN (100%)
                                </button>
                                <button type="button" 
                                        @click="kwarranScope = 'bidang_1'"
                                        :class="kwarranScope === 'bidang_1' ? 'bg-taupe text-stone-900 shadow-xs font-bold' : 'text-stone-700 hover:text-stone-900'"
                                        class="px-2.5 py-1 rounded-md transition-colors cursor-pointer whitespace-nowrap shrink-0">
                                    KEP. KWARNAS 179/2013 (60%)
                                </button>
                                <button type="button" 
                                        @click="kwarranScope = 'bidang_2'"
                                        :class="kwarranScope === 'bidang_2' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-700 hover:text-stone-900'"
                                        class="px-2.5 py-1 rounded-md transition-colors cursor-pointer whitespace-nowrap shrink-0">
                                    PETIK PH2530 (40%)
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Legend Info & Subtitle Bar (Tanpa Teks Duplikat) --}}
                    <div class="flex items-center justify-between gap-2 mb-2.5 px-1 text-[11px] text-stone-500 font-medium">
                        <div class="min-w-0">
                            <template x-if="!dashboardSearch">
                                <span class="text-stone-400 font-normal truncate block">
                                    Daftar 40 Ranting terurut berdasarkan akumulasi capaian nilai
                                </span>
                            </template>
                            <template x-if="dashboardSearch">
                                <span class="text-xs font-bold text-sage flex items-center gap-1.5 truncate">
                                    <span class="truncate">Hasil filter: "<span x-text="dashboardSearch" class="text-stone-900"></span>"</span>
                                    <button type="button"
                                            @click="dashboardSearch = ''"
                                            class="text-[10px] font-normal underline text-stone-400 hover:text-rose-600 cursor-pointer shrink-0">
                                        (bersihkan filter)
                                    </button>
                                </span>
                            </template>
                        </div>
                        <div class="flex items-center justify-end gap-3 shrink-0">
                            <span class="text-[10px] text-stone-400 font-mono whitespace-nowrap"
                                  x-text="kwarranScope === 'all' ? 'Kelompok: 60% Kwarnas + 40% Petik' : (kwarranScope === 'bidang_1' ? 'Kelompok: 60% Kwarnas' : 'Kelompok: 40% Petik')">
                                Kelompok: 60% Kwarnas + 40% Petik
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2 max-h-[580px] overflow-y-auto pr-1">
                        <template x-for="k in getFilteredDashboardLeaderboard()" :key="k.id_instansi">
                            <button type="button"
                                    class="w-full text-left p-2.5 rounded-xl transition-colors duration-150 border cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage"
                                    :class="(!dashboardIsKwarcab && String(dashboardActiveProfile.name) === String(k.name))
                                        ? 'bg-sand/50 border-sage text-sage ring-1 ring-sage'
                                        : 'border-sand bg-alabaster hover:bg-stone-50 text-stone-800'"
                                    @click="selectDashboardKwartir(k.name)"
                                    title="Klik untuk memfokuskan rincian pada Kwartir ini">
                                <div class="flex items-start justify-between gap-2 text-xs font-bold mb-1.5">
                                    <div class="text-stone-800 flex items-start gap-2 min-w-0">
                                        <span class="w-5 h-5 rounded-md font-mono text-[10px] inline-flex items-center justify-center border font-bold shrink-0 mt-0.5"
                                              :class="k.rank <= 3 ? 'bg-sage text-white border-sage' : 'bg-stone-100 text-stone-600 border-stone-200'"
                                              x-text="k.rank">
                                        </span>
                                        <div class="min-w-0">
                                            <div class="flex items-baseline gap-1.5 min-w-0">
                                                <span class="text-xs sm:text-sm font-bold text-stone-900 truncate" x-text="k.name"></span>
                                                <span class="text-[10px] text-stone-400 font-normal inline shrink-0" x-text="'(' + (k.wilayah || 'Wilayah') + ')'"></span>
                                            </div>
                                            <div x-show="k.has_predikat" class="text-[11px] font-normal text-stone-500 leading-tight mt-0.5">
                                                <span>Predikat : </span><span class="font-semibold text-sage" x-text="k.predikat_short || k.predikat"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex flex-col items-end font-mono shrink-0 pt-0.5">
                                        <template x-if="kwarranScope === 'all'">
                                            <span class="text-stone-900 font-black text-xs sm:text-sm tabular-nums leading-tight"
                                                  x-text="Number(k.skor_total || 0).toFixed(2)">
                                            </span>
                                        </template>
                                        <template x-if="kwarranScope === 'bidang_1'">
                                            <span class="text-taupe font-black text-xs sm:text-sm tabular-nums leading-tight"
                                                  x-text="Number(k.subtotal_bidang_1 || 0).toFixed(2)">
                                            </span>
                                        </template>
                                        <template x-if="kwarranScope === 'bidang_2'">
                                            <span class="text-sage font-black text-xs sm:text-sm tabular-nums leading-tight"
                                                  x-text="Number(k.subtotal_bidang_2 || 0).toFixed(2)">
                                            </span>
                                        </template>
                                    </div>
                                </div>

                                <div class="w-full bg-stone-100 h-2.5 rounded-full overflow-hidden flex">
                                    <template x-if="kwarranScope === 'all'">
                                        <div class="w-full flex h-full">
                                            <div class="bg-taupe h-full"
                                                 :style="'width: ' + Math.min(60, Number(k.subtotal_bidang_1 || 0)) + '%'"
                                                 :title="'60% KEP. KWARNAS: ' + Number(k.subtotal_bidang_1 || 0).toFixed(2)"></div>
                                            <div class="bg-sage h-full"
                                                 :style="'width: ' + Math.min(40, Number(k.subtotal_bidang_2 || 0)) + '%'"
                                                 :title="'40% PETIK PH2530: ' + Number(k.subtotal_bidang_2 || 0).toFixed(2)"></div>
                                        </div>
                                    </template>
                                    <template x-if="kwarranScope === 'bidang_1'">
                                        <div class="bg-taupe h-full rounded-full"
                                             :style="'width: ' + Math.min(100, ((Number(k.subtotal_bidang_1 || 0) / 60) * 100)) + '%'"
                                             :title="'60%: ' + Number(k.subtotal_bidang_1 || 0).toFixed(2)"></div>
                                    </template>
                                    <template x-if="kwarranScope === 'bidang_2'">
                                        <div class="bg-sage h-full rounded-full"
                                             :style="'width: ' + Math.min(100, ((Number(k.subtotal_bidang_2 || 0) / 40) * 100)) + '%'"
                                             :title="'40%: ' + Number(k.subtotal_bidang_2 || 0).toFixed(2)"></div>
                                    </template>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>
            </template>

            {{-- CASE B: KWARTIR RANTING TERPILIH (Menampilkan Rincian Indikator & Eviden Terfokus) --}}
            <template x-if="!dashboardIsKwarcab">
                <div class="flex flex-col h-full space-y-3">
                    {{-- Header Kwartir Terpilih --}}
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-stone-200">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-sage inline-block"></span>
                            <h3 class="text-sm font-black text-stone-900 uppercase tracking-tight"
                                x-text="dashboardActiveProfile.name || 'KWARRAN'">
                                KWARRAN
                            </h3>
                        </div>
                    </div>

                    {{-- Informasi Singkat Skor Kwarran --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 p-2.5 rounded-xl bg-alabaster border border-stone-200 font-mono text-center">
                        <div class="p-1">
                            <span class="block text-[10px] text-stone-500 uppercase font-sans font-bold">TOTAL NILAI AKHIR</span>
                            <span class="text-xs sm:text-sm font-black text-stone-900 tabular-nums"
                                  x-text="Number(dashboardActiveProfile.skor_total || 0).toFixed(2)">
                                0.00
                            </span>
                        </div>
                        <div class="p-1">
                            <span class="block text-[10px] text-stone-500 uppercase font-sans font-bold">60% KWARNAS</span>
                            <span class="text-xs sm:text-sm font-black text-taupe tabular-nums"
                                  x-text="Number(dashboardActiveProfile.subtotal_bidang_1 || 0).toFixed(2)">
                                0.00
                            </span>
                        </div>
                        <div class="p-1">
                            <span class="block text-[10px] text-stone-500 uppercase font-sans font-bold">40% PETIK</span>
                            <span class="text-xs sm:text-sm font-black text-sage tabular-nums"
                                  x-text="Number(dashboardActiveProfile.subtotal_bidang_2 || 0).toFixed(2)">
                                0.00
                            </span>
                        </div>
                        <div class="p-1">
                            <span class="block text-[10px] text-stone-500 uppercase font-sans font-bold">PREDIKAT</span>
                            <span class="text-xs sm:text-sm font-black text-stone-900 truncate px-1"
                                  :title="dashboardActiveProfile.predikat_short || dashboardActiveProfile.predikat || 'Belum Dinilai'"
                                  x-text="dashboardActiveProfile.predikat_short || dashboardActiveProfile.predikat || 'Belum Dinilai'">
                                Belum Dinilai
                            </span>
                        </div>
                    </div>

                    {{-- Filter Scope Komponen --}}
                    <div class="flex items-center justify-between gap-2 pt-1">
                        <span class="text-xs font-bold text-stone-700 uppercase tracking-wider">
                            Rincian 16 Bidang
                        </span>
                        <div class="inline-flex overflow-x-auto no-scrollbar max-w-full p-0.5 bg-alabaster rounded-lg border border-sand text-[11px] font-semibold shrink-0">
                            <button type="button" 
                                    @click="kwarranScope = 'all'"
                                    :class="kwarranScope === 'all' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-700 hover:text-stone-900'"
                                    class="px-2 py-1 rounded-md transition-colors cursor-pointer whitespace-nowrap shrink-0">
                                SEMUA (100%)
                            </button>
                            <button type="button" 
                                    @click="kwarranScope = 'bidang_1'"
                                    :class="kwarranScope === 'bidang_1' ? 'bg-taupe text-stone-900 shadow-xs font-bold' : 'text-stone-700 hover:text-stone-900'"
                                    class="px-2 py-1 rounded-md transition-colors cursor-pointer whitespace-nowrap shrink-0">
                                60% KWARNAS
                            </button>
                            <button type="button" 
                                    @click="kwarranScope = 'bidang_2'"
                                    :class="kwarranScope === 'bidang_2' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-700 hover:text-stone-900'"
                                    class="px-2 py-1 rounded-md transition-colors cursor-pointer whitespace-nowrap shrink-0">
                                40% PETIK
                            </button>
                        </div>
                    </div>

                    {{-- Daftar 16 Bidang dengan Accordion Indikator (Edge-to-edge list tanpa card-in-card) --}}
                    <div class="max-h-[500px] overflow-y-auto border border-stone-200 rounded-xl divide-y divide-stone-200 bg-white">
                        @php
                            $allBidangList = [
                                ['id' => 1, 'key' => 'organisasi', 'name' => '1. Bidang Organisasi', 'weight' => '10%', 'group' => 'bidang_1'],
                                ['id' => 2, 'key' => 'keuangan', 'name' => '2. Keu, Adm & Sarpras', 'weight' => '10%', 'group' => 'bidang_1'],
                                ['id' => 3, 'key' => 'humas', 'name' => '3. Humas & Abdi Masyarakat', 'weight' => '10%', 'group' => 'bidang_1'],
                                ['id' => 4, 'key' => 'pramuka', 'name' => '4. Bina Muda & Kepramukaan', 'weight' => '15%', 'group' => 'bidang_1'],
                                ['id' => 5, 'key' => 'diklat', 'name' => '5. Diklat & Litbang', 'weight' => '15%', 'group' => 'bidang_1'],
                                ['id' => 6, 'key' => 'petik_garuda', 'name' => '1. Capaian Pramuka Garuda', 'weight' => '4%', 'group' => 'bidang_2'],
                                ['id' => 7, 'key' => 'petik_teladan', 'name' => '2. Capaian Pramuka Teladan', 'weight' => '4%', 'group' => 'bidang_2'],
                                ['id' => 8, 'key' => 'petik_pembina', 'name' => '3. Pembina & Pelatih', 'weight' => '2.5%', 'group' => 'bidang_2'],
                                ['id' => 9, 'key' => 'petik_akreditasi', 'name' => '4. Akreditasi Gugus Depan', 'weight' => '4%', 'group' => 'bidang_2'],
                                ['id' => 10, 'key' => 'petik_abdimas', 'name' => '5. Pengabdian Masyarakat', 'weight' => '4%', 'group' => 'bidang_2'],
                                ['id' => 11, 'key' => 'petik_kampung', 'name' => '6. Kampung Pramuka', 'weight' => '4%', 'group' => 'bidang_2'],
                                ['id' => 12, 'key' => 'petik_sinergitas', 'name' => '7. Sinergitas & Kemitraan', 'weight' => '2.5%', 'group' => 'bidang_2'],
                                ['id' => 13, 'key' => 'petik_digital', 'name' => '8. Info & Dokumen Digital', 'weight' => '3.5%', 'group' => 'bidang_2'],
                                ['id' => 14, 'key' => 'petik_forum', 'name' => '9. Forum Pembina & Pelatih', 'weight' => '3.5%', 'group' => 'bidang_2'],
                                ['id' => 15, 'key' => 'petik_dkr', 'name' => '10. Dewan Kerja Ranting (DKR)', 'weight' => '4%', 'group' => 'bidang_2'],
                                ['id' => 16, 'key' => 'petik_kelola', 'name' => '11. Tata Kelola & Lembaga', 'weight' => '4%', 'group' => 'bidang_2'],
                            ];
                        @endphp

                        @foreach($allBidangList as $b)
                            <template x-if="kwarranScope === 'all' || kwarranScope === '{{ $b['group'] }}'">
                                <div class="overflow-hidden bg-white">
                                    {{-- Bidang Row Header (Clickable Accordion) --}}
                                    <div class="p-3 bg-stone-50/70 hover:bg-stone-100/90 transition-colors cursor-pointer flex items-center justify-between gap-2"
                                         @click="toggleBidangAccordion({{ $b['id'] }})"
                                         role="button"
                                         tabindex="0"
                                         @keydown.enter="toggleBidangAccordion({{ $b['id'] }})"
                                         @keydown.space.prevent="toggleBidangAccordion({{ $b['id'] }})">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="font-bold text-xs sm:text-sm text-stone-900 truncate">{{ $b['name'] }}</span>
                                            <span class="text-[10px] text-stone-500 font-normal" x-text="'(' + getBidangWeightLabel('{{ $b['key'] }}', '{{ $b['weight'] }}') + ')'">({{ $b['weight'] }})</span>
                                        </div>

                                        <div class="flex items-center gap-2 shrink-0 font-mono">
                                            <span class="text-xs sm:text-sm font-black tabular-nums"
                                                  :class="'{{ $b['group'] }}' === 'bidang_1' ? 'text-taupe' : 'text-sage'"
                                                  x-text="Number(dashboardActiveProfile.scores ? (dashboardActiveProfile.scores['{{ $b['key'] }}'] ?? 0) : 0).toFixed(2)">
                                                0.00
                                            </span>
                                            <svg class="w-4 h-4 text-stone-400 transition-transform duration-200"
                                                 :class="dashboardExpandedBidangs[{{ $b['id'] }}] ? 'rotate-180' : ''"
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>

                                    {{-- Expanded Indicator Items --}}
                                    <template x-if="dashboardExpandedBidangs[{{ $b['id'] }}]">
                                        <div class="p-2 sm:p-3 bg-stone-50/40 border-t border-stone-200">
                                            <template x-if="dashboardIndicatorDetails[{{ $b['id'] }}] && dashboardIndicatorDetails[{{ $b['id'] }}].length > 0">
                                                <div class="space-y-1.5 divide-y divide-stone-200">
                                                    <template x-for="ind in dashboardIndicatorDetails[{{ $b['id'] }}]" :key="ind.id_indikator">
                                                        <div class="pt-2 first:pt-0 pb-1.5 flex flex-col gap-1">
                                                            <div class="flex items-start justify-between gap-2">
                                                                <div class="flex items-start gap-1.5 min-w-0">
                                                                    <span class="w-4 h-4 rounded bg-stone-200 text-stone-700 text-[10px] font-mono font-bold flex items-center justify-center shrink-0 mt-0.5"
                                                                          x-text="ind.order"></span>
                                                                    <div>
                                                                        <span class="font-medium text-xs text-stone-900" x-text="ind.name"></span>
                                                                        <p class="text-[10px] text-stone-500" x-text="ind.note" x-show="ind.note"></p>
                                                                    </div>
                                                                </div>
                                                                <div class="text-right shrink-0 font-mono space-y-0.5">
                                                                    <div class="font-bold text-xs tabular-nums"
                                                                         :class="dashboardScoreType === 'verifikasi' ? 'text-sage' : 'text-taupe'"
                                                                         x-text="Number(dashboardScoreType === 'verifikasi' ? ind.nilai_verifikasi : ind.nilai_mandiri).toFixed(2)">
                                                                    </div>
                                                                    <div class="text-[10px] text-stone-500 tabular-nums"
                                                                         x-text="'Bobot Indikator: ' + formatVolume(ind.bobot) + '% · Volume: ' + formatVolume(dashboardScoreType === 'verifikasi' ? ind.volume_verifikasi : ind.volume_mandiri)">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Status & Eviden Row --}}
                                                            <div class="flex flex-wrap items-center justify-between gap-2 text-[10px] pt-1">
                                                                <div class="flex items-center gap-2">
                                                                    <template x-if="safeUrl(ind.url_eviden) !== '#'">
                                                                        <a :href="safeUrl(ind.url_eviden)" target="_blank" rel="noopener noreferrer"
                                                                           class="text-sage hover:underline flex items-center gap-1 font-semibold">
                                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                                            <span>Berkas Eviden</span>
                                                                        </a>
                                                                    </template>
                                                                    <template x-if="safeUrl(ind.url_eviden) === '#'">
                                                                        <span class="text-stone-400 italic">Belum ada berkas</span>
                                                                    </template>
                                                                </div>

                                                                <div>
                                                                    <span class="px-2 py-0.5 rounded-full font-bold uppercase text-[9px]"
                                                                          :class="ind.status_verifikasi === 'sah' ? 'bg-emerald-100 text-emerald-800' : (ind.status_verifikasi === 'revisi' ? 'bg-amber-100 text-amber-800' : 'bg-stone-100 text-stone-600')"
                                                                          x-text="ind.status_verifikasi === 'sah' ? 'Terverifikasi' : (ind.status_verifikasi === 'revisi' ? 'Catatan Asesor' : 'Belum Dinilai')">
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            {{-- Catatan Asesor if any --}}
                                                            <template x-if="ind.note_asesor">
                                                                <div class="bg-amber-50 border-l-2 border-amber-400 px-2 py-1 text-[10px] text-amber-900 rounded-r mt-0.5">
                                                                    <span class="font-bold">Catatan Asesor:</span>
                                                                    <span x-text="ind.note_asesor"></span>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>
                                            <template x-if="!dashboardIndicatorDetails[{{ $b['id'] }}] || dashboardIndicatorDetails[{{ $b['id'] }}].length === 0">
                                                <p class="text-xs text-stone-400 italic">Memuat rincian butir indikator...</p>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        @endforeach
                    </div>
                </div>
            </template>

        </div>

        {{-- ================================================================= --}}
        {{-- RIGHT COLUMN (lg:col-span-5): HASIL NILAI EVALUASI (CANVAS RADAR)  --}}
        {{-- ================================================================= --}}
        <div class="lg:col-span-5 space-y-4">
            
            {{-- Radar Chart Card (Cleaned: No Card-in-Card, Full Height for Canvas) --}}
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-stone-200 shadow-2xs cursor-default">
                
                {{-- Header Card --}}
                <div class="flex items-center justify-between mb-3 pb-3 border-b border-stone-200">
                    <div>
                        <h3 class="text-sm font-black text-stone-900 uppercase tracking-tight"
                            x-text="dashboardIsKwarcab ? 'EVALUASI KWARCAB' : 'RADAR CAPAIAN 16 BIDANG'">
                            EVALUASI KWARCAB
                        </h3>
                        <p class="text-xs text-stone-500 mt-0.5 truncate max-w-[240px]"
                           x-text="dashboardIsKwarcab ? 'Akumulasi 40 Kwartir Ranting se-Kabupaten' : 'Proporsi Capaian Antarbidang'">
                            Akumulasi 40 Kwartir Ranting se-Kabupaten
                        </p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold border"
                          :class="dashboardIsKwarcab ? 'bg-sage/10 text-sage border-sage/40' : (dashboardActiveProfile.badge_class || 'bg-sand/50 text-stone-800 border-sand')"
                          x-text="dashboardIsKwarcab ? 'Sekabupaten' : (dashboardActiveProfile.predikat_short || dashboardActiveProfile.predikat || 'Belum Dinilai')">
                        Sekabupaten
                    </span>
                </div>

                {{-- Visual Legend for 60% Coklat vs 40% Hijau --}}
                <div class="flex items-center justify-center gap-4 text-[11px] font-bold pb-1">
                    <span class="flex items-center gap-1.5 text-taupe">
                        <span class="w-2.5 h-2.5 rounded-full bg-taupe inline-block shadow-2xs"></span>
                        <span>60%: Kwarnas</span>
                    </span>
                    <span class="flex items-center gap-1.5 text-sage">
                        <span class="w-2.5 h-2.5 rounded-full bg-sage inline-block shadow-2xs"></span>
                        <span>40%: Petik</span>
                    </span>
                </div>

                {{-- Interactive Radar Chart (Chart.js) --}}
                <div class="py-3 flex items-center justify-center">
                    <div class="relative w-full mx-auto"
                         :class="dashboardIsKwarcab ? 'h-[290px] sm:h-[320px]' : 'h-[360px] sm:h-[400px]'">
                        <canvas id="adminRadarChartCanvas" class="w-full h-full block"></canvas>
                    </div>
                </div>

                {{-- Summary Bidang Scores Table (Hanya untuk Kwarcab guna melengkapi leaderboard; disembunyikan saat fokus kwarran untuk mencegah duplikasi data) --}}
                <div x-show="dashboardIsKwarcab" x-cloak class="mt-3 border-t border-stone-200 pt-3">
                    <div class="mb-2">
                        <span class="text-xs font-black text-stone-900 uppercase tracking-tight">Rincian Komponen Nilai</span>
                    </div>

                    <div class="max-h-[340px] overflow-y-auto pr-1">
                        <table class="w-full text-xs">
                            <thead class="sticky top-0 bg-white z-10 border-b border-stone-200 text-stone-500 font-bold">
                                <tr>
                                    <th class="text-left pb-1.5">BIDANG PENILAIAN</th>
                                    <th class="text-center pb-1.5 w-24">BOBOT BIDANG (%)</th>
                                    <th class="text-right pb-1.5 w-16">NILAI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 font-mono tabular-nums">
                                
                                {{-- 1. Bagian 60%: KEP. KWARNAS 179/2013 --}}
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_1'">
                                    <tr class="bg-alabaster font-bold text-[11px]">
                                        <td colspan="3" class="py-1 px-2 text-taupe font-sans">
                                            KEP. KWARNAS 179/2013 (TOTAL BOBOT 60%)
                                        </td>
                                    </tr>
                                </template>

                                @php
                                    $canvasKwarnas = [
                                        ['key' => 'organisasi', 'name' => '1. Bidang Organisasi', 'weight' => '10%'],
                                        ['key' => 'keuangan', 'name' => '2. Keu, Adm & Sarpras', 'weight' => '10%'],
                                        ['key' => 'humas', 'name' => '3. Humas & Abdi Masyarakat', 'weight' => '10%'],
                                        ['key' => 'pramuka', 'name' => '4. Bina Muda & Kepramukaan', 'weight' => '15%'],
                                        ['key' => 'diklat', 'name' => '5. Diklat & Litbang', 'weight' => '15%'],
                                    ];
                                    $canvasPetik = [
                                        ['key' => 'petik_garuda', 'name' => '1. Capaian Pramuka Garuda', 'weight' => '4%'],
                                        ['key' => 'petik_teladan', 'name' => '2. Capaian Pramuka Teladan', 'weight' => '4%'],
                                        ['key' => 'petik_pembina', 'name' => '3. Pembina & Pelatih', 'weight' => '2.5%'],
                                        ['key' => 'petik_akreditasi', 'name' => '4. Akreditasi Gugus Depan', 'weight' => '4%'],
                                        ['key' => 'petik_abdimas', 'name' => '5. Pengabdian Masyarakat', 'weight' => '4%'],
                                        ['key' => 'petik_kampung', 'name' => '6. Kampung Pramuka', 'weight' => '4%'],
                                        ['key' => 'petik_sinergitas', 'name' => '7. Sinergitas & Kemitraan', 'weight' => '2.5%'],
                                        ['key' => 'petik_digital', 'name' => '8. Info & Dokumen Digital', 'weight' => '3.5%'],
                                        ['key' => 'petik_forum', 'name' => '9. Forum Pembina & Pelatih', 'weight' => '3.5%'],
                                        ['key' => 'petik_dkr', 'name' => '10. Dewan Kerja Ranting', 'weight' => '4%'],
                                        ['key' => 'petik_kelola', 'name' => '11. Tata Kelola & Lembaga', 'weight' => '4%'],
                                    ];
                                @endphp

                                @foreach($canvasKwarnas as $kItem)
                                    <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_1'">
                                        <tr>
                                            <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">{{ $kItem['name'] }}</td>
                                            <td class="py-1.5 text-center text-stone-500" x-text="getBidangWeightLabel('{{ $kItem['key'] }}', '{{ $kItem['weight'] }}')">{{ $kItem['weight'] }}</td>
                                            <td class="py-1.5 pr-2 text-right font-bold text-taupe tabular-nums"
                                                x-text="Number(dashboardActiveProfile.scores ? (dashboardActiveProfile.scores['{{ $kItem['key'] }}'] ?? 0) : 0).toFixed(2)">
                                                0.00
                                            </td>
                                        </tr>
                                    </template>
                                @endforeach

                                {{-- 2. Bagian 40%: PETIK PH2530 --}}
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr class="bg-alabaster font-bold text-[11px]">
                                        <td colspan="3" class="py-1 px-2 text-sage font-sans">
                                            PETIK PH2530 (TOTAL BOBOT 40%)
                                        </td>
                                    </tr>
                                </template>

                                @foreach($canvasPetik as $pItem)
                                    <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                        <tr>
                                            <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">{{ $pItem['name'] }}</td>
                                            <td class="py-1.5 text-center text-stone-500" x-text="getBidangWeightLabel('{{ $pItem['key'] }}', '{{ $pItem['weight'] }}')">{{ $pItem['weight'] }}</td>
                                            <td class="py-1.5 pr-2 text-right font-bold text-sage tabular-nums"
                                                x-text="Number(dashboardActiveProfile.scores ? (dashboardActiveProfile.scores['{{ $pItem['key'] }}'] ?? 0) : 0).toFixed(2)">
                                                0.00
                                            </td>
                                        </tr>
                                    </template>
                                @endforeach

                                {{-- Total Row --}}
                                <tr class="bg-stone-100 font-black border-t-2 border-stone-300 text-stone-900">
                                    <td class="py-2 pl-2 font-sans"
                                        x-text="kwarranScope === 'all' ? 'TOTAL NILAI AKHIR' : (kwarranScope === 'bidang_1' ? 'TOTAL 60%' : 'TOTAL 40%')">
                                        TOTAL NILAI AKHIR
                                    </td>
                                    <td class="py-2 text-center text-stone-700"
                                        x-text="kwarranScope === 'all' ? '100%' : (kwarranScope === 'bidang_1' ? '60%' : '40%')">
                                        100%
                                    </td>
                                    <td class="py-2 pr-2 text-right text-sm"
                                        :class="kwarranScope === 'bidang_1' ? 'text-taupe' : (kwarranScope === 'bidang_2' ? 'text-sage' : 'text-stone-900')"
                                        x-text="Number(kwarranScope === 'bidang_1' ? (dashboardActiveProfile.subtotal_bidang_1 ?? 0) : (kwarranScope === 'bidang_2' ? (dashboardActiveProfile.subtotal_bidang_2 ?? 0) : (dashboardActiveProfile.skor_total ?? 0))).toFixed(2)">
                                        0.00
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>
