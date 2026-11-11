        <div x-show="currentView === 'dashboard'" x-cloak class="space-y-5 sm:space-y-6 no-print screen-only">
<section class="screen-only bg-white rounded-2xl border border-stone-200 shadow-xs p-4 sm:p-5 lg:p-6 mb-5 sm:mb-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
<div>
                        <span class="sr-only">EVALUASI KWARRAN TERGIAT</span>
                        <div class="text-xs text-stone-500 font-semibold mb-1">Kwartir Cabang Kabupaten Bogor</div>
                        <h2 class="text-xl sm:text-2xl font-black text-sauran-green tracking-tight uppercase" x-text="activeKwarran.name">
                            {{ $activeKwarran['name'] ?? 'KWARRAN BABAKAN MADANG' }}
                        </h2>
                        <p class="text-xs text-stone-500 mt-0.5">
                            Sistem Terpadu Penilaian Mandiri & Verifikasi Asesor Lapangan
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 self-stretch md:self-auto justify-end">
                        <!-- Mode Penilaian (Mandiri vs Akhir) -->
                        <div class="inline-flex items-center bg-stone-100 p-1 rounded-xl border border-stone-200 text-xs font-semibold">
                            <button type="button"
                                    @click="setAssessmentType('mandiri')"
                                    class="px-3 sm:px-4 py-2 rounded-lg transition cursor-pointer flex items-center gap-2 font-bold select-none text-xs"
                                    :class="assessmentType === 'mandiri' 
                                        ? 'bg-sauran-green text-white shadow-xs' 
                                        : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                                <span class="w-2 h-2 rounded-full" :class="assessmentType === 'mandiri' ? 'bg-emerald-400' : 'bg-transparent'"></span>
                                <span>Penilaian Mandiri</span>
                            </button>
                            <button type="button"
                                    @click="setAssessmentType('akhir')"
                                    class="px-3 sm:px-4 py-2 rounded-lg transition cursor-pointer flex items-center gap-2 font-bold select-none text-xs"
                                    :class="assessmentType === 'akhir' 
                                        ? 'bg-sauran-brown-dark text-white shadow-xs' 
                                        : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                                <span class="w-2 h-2 rounded-full" :class="assessmentType === 'akhir' ? 'bg-amber-400' : 'bg-transparent'"></span>
                                <span>Penilaian Akhir</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Scope Switcher: 100% KESELURUHAN / 60% KWARNAS / 40% PETIK (Dipindah ke tengah di bawah judul) -->
                <div x-show="hasBidang2" class="mt-4 pt-4 border-t border-stone-100 flex items-center justify-center">
                    <div class="inline-flex flex-wrap items-center justify-center bg-stone-100 p-1 rounded-xl border border-stone-200 text-xs font-semibold gap-1 shadow-2xs"
                         role="tablist"
                         aria-label="Pilihan Lingkup Penilaian">
                        <button type="button"
                                @click="setBidangScope('all')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'all'"
                                class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs"
                                :class="activeBidangScope === 'all' 
                                    ? 'bg-sauran-green text-white shadow-xs' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'all' ? 'bg-[#00DF89]' : 'bg-transparent'"></span>
                            <span>KESELURUHAN (100%)</span>
                        </button>
                        <button type="button"
                                @click="setBidangScope('bidang_1')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'bidang_1'"
                                class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs"
                                :class="activeBidangScope === 'bidang_1' 
                                    ? 'bg-[#844F24] text-white shadow-xs' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'bidang_1' ? 'bg-[#DFCEB7]' : 'bg-transparent'"></span>
                            <span>KEP. KWARNAS 179/2013 (60%)</span>
                        </button>
                        <button type="button"
                                @click="setBidangScope('bidang_2')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'bidang_2'"
                                class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs"
                                :class="activeBidangScope === 'bidang_2' 
                                    ? 'bg-[#065F46] text-white shadow-xs' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'bidang_2' ? 'bg-[#00DF89]' : 'bg-transparent'"></span>
                            <span>PETIK PH2530 (40%)</span>
                        </button>
                    </div>
                </div>
            </section>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5 sm:mb-6 screen-only">
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">TOTAL SKOR SAAT INI</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border"
                                  :class="assessmentType === 'mandiri' 
                                      ? 'bg-emerald-50 text-sauran-green border-emerald-200' 
                                      : 'bg-amber-50 text-sauran-brown border-amber-200'"
                                  x-text="assessmentType === 'mandiri' ? 'Mandiri' : 'Asesor Akhir'">
                            </span>
                        </div>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl sm:text-3xl xl:text-4xl font-extrabold font-mono text-stone-900 tracking-tight tabular-nums"
                                  x-text="formatScore(scopedTotalScore)">
                                {{ number_format($initialCategoryScores['organisasi'] ?? 0, 2) }}
                            </span>
                            <span class="text-xs text-stone-500 font-semibold font-mono" x-text="'/ ' + scopedMaxWeight + ' Poin'">/ 100 Poin</span>
                        </div>
                        <div x-show="hasBidang2" class="flex items-center gap-1.5 mt-2 text-[11px] font-mono">
                            <span class="px-1.5 py-0.5 rounded border font-semibold transition"
                                  :class="activeBidangScope === 'bidang_1' ? 'bg-[#844F24] text-white border-[#844F24] shadow-xs' : 'bg-amber-50 text-[#844F24] border-amber-200'"
                                  title="Capaian KEP. KWARNAS 179/2013 dari maksimal 60%">
                                B1: <strong x-text="formatScore(totalScoreBidang1)">0.00</strong>/60
                            </span>
                            <span class="px-1.5 py-0.5 rounded border font-semibold transition"
                                  :class="activeBidangScope === 'bidang_2' ? 'bg-[#065F46] text-white border-[#065F46] shadow-xs' : 'bg-emerald-50 text-[#065F46] border-emerald-200'"
                                  title="Capaian PETIK PH2530 dari maksimal 40%">
                                B2: <strong x-text="formatScore(totalScoreBidang2)">0.00</strong>/40
                            </span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-stone-100">
                        <div class="w-full bg-stone-100 h-2.5 rounded-full overflow-hidden flex">
                            <template x-if="activeBidangScope === 'all'">
                                <div class="h-full flex w-full">
                                    <div class="h-full bg-[#844F24] transition-all duration-500 motion-reduce:transition-none"
                                         :style="'width: ' + Math.min(60, totalScoreBidang1) + '%'"></div>
                                    <div class="h-full bg-[#065F46] transition-all duration-500 motion-reduce:transition-none"
                                         :style="'width: ' + Math.min(40, totalScoreBidang2) + '%'"></div>
                                </div>
                            </template>
                            <template x-if="activeBidangScope === 'bidang_1'">
                                <div class="h-full bg-[#844F24] transition-all duration-500 motion-reduce:transition-none"
                                     :style="'width: ' + Math.min(100, (scopedTotalScore / 60) * 100) + '%'"></div>
                            </template>
                            <template x-if="activeBidangScope === 'bidang_2'">
                                <div class="h-full bg-[#065F46] transition-all duration-500 motion-reduce:transition-none"
                                     :style="'width: ' + Math.min(100, (scopedTotalScore / 40) * 100) + '%'"></div>
                            </template>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-stone-500 mt-2">
                            <span x-text="activeBidangScope === 'bidang_1' ? ('Akumulasi ' + currentCategories.length + ' Bidang') : (activeBidangScope === 'bidang_2' ? ('Akumulasi ' + currentCategories.length + ' Bidang') : ('Akumulasi ' + categories.length + ' Bidang Penilaian'))"></span>
                            <span class="font-mono font-semibold" x-text="formatScore(scopedTotalScore) + ' Poin'"></span>
                        </div>
                    </div>
                </div>
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">KELENGKAPAN EVIDEN</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold font-mono bg-emerald-50 text-sauran-green border border-emerald-200"
                                  x-text="scopedEvidenProgress.percent + '% Lengkap'">
                            </span>
                        </div>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl sm:text-3xl xl:text-4xl font-extrabold font-mono text-stone-900 tracking-tight tabular-nums"
                                  x-text="scopedEvidenProgress.filled">
                                0
                            </span>
                            <span class="text-xs text-stone-500 font-semibold">
                                dari <span class="font-mono font-bold" x-text="scopedEvidenProgress.total">0</span> indikator
                            </span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100">
                        <div class="w-full bg-stone-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-sauran-green h-full w-full origin-left rounded-full transition-transform duration-500 motion-reduce:transition-none"
                                  :style="'transform: scaleX(' + (scopedEvidenProgress.percent / 100) + ')' "></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-stone-500 mt-2">
                            <span>Status Pengisian</span>
                            <span class="font-medium text-stone-600" x-text="scopedEvidenProgress.unfilled + ' belum diisi'"></span>
                        </div>
                    </div>
                </div>
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">KOMPARASI PENILAIAN</span>
                        </div>
                        <div class="space-y-1.5 mt-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-stone-600 font-medium flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-sauran-green"></span> Mandiri:
                                </span>
                                <span class="font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(scopedScoreMandiri)">0.00</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-stone-600 font-medium flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-sauran-brown"></span> Asesor:
                                </span>
                                <span class="font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(scopedScoreAkhir)">0.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                        <span class="text-stone-500 text-[11px]">Selisih (Gap):</span>
                        <span class="font-mono font-bold px-2 py-0.5 rounded-md text-[11px]"
                              :class="scopedScoreGap >= 0 
                                  ? 'bg-emerald-50 text-sauran-green' 
                                  : 'bg-amber-50 text-amber-800'"
                              x-text="(scopedScoreGap >= 0 ? '+' : '') + formatScore(scopedScoreGap) + ' Poin'">
                        </span>
                    </div>
                </div>
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">BIDANG UNGGULAN</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                Tertinggi
                            </span>
                        </div>
                        <div class="mt-1">
                            <div class="text-base sm:text-lg font-black text-stone-900 tracking-tight truncate uppercase" x-text="scopedTopBidang.name">
                                ORGANISASI
                            </div>
                            <div class="flex items-baseline gap-1 text-xs text-stone-500 mt-0.5">
                                <span>Capaian:</span>
                                <span class="font-mono font-extrabold text-sauran-green text-sm tabular-nums" x-text="formatScore(scopedTopBidang.score) + ' Poin'">
                                    0.00 Poin
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between">
                        <button type="button"
                                @click="setActiveTab(scopedTopBidang.id); scrollToAspek()"
                                class="text-xs font-bold text-sauran-green hover:text-sauran-green-dark hover:underline cursor-pointer inline-flex items-center gap-1">
                            <span>Lihat Rincian</span>
                            <span>&rarr;</span>
                        </button>
                        <span class="text-[11px] text-stone-400 font-mono">Top Performer</span>
                    </div>
                </div>

            </div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6 mb-5 sm:mb-6 screen-only">
                <!-- Visual Chart Kiri: Bar Chart Nilai Kwarran -->
                <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3 pb-3 border-b border-stone-100">
                            <div>
                                <h3 class="text-sm sm:text-base lg:text-lg font-extrabold text-stone-900 tracking-tight uppercase">
                                    NILAI KWARTIR RANTING
                                </h3>
                                <p class="text-xs text-stone-500">
                                    Grafik Akumulasi Capaian Nilai Kwartir Ranting
                                </p>
                            </div>
                            <div class="flex items-center gap-2 text-xs">
                                <span class="w-3.5 h-3 rounded-xs inline-block transition-colors"
                                      :class="assessmentType === 'mandiri' ? 'bg-sauran-green' : 'bg-sauran-brown'"></span>
                                <span class="font-semibold text-stone-700 text-xs">Nilai</span>
                            </div>
                        </div>

                        <div class="relative w-full h-[260px] sm:h-[280px]">
                            <canvas id="barChartCanvas" class="w-full h-full block"></canvas>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                        <span>Skor Terhitung: <strong class="text-stone-800 font-mono font-bold" x-text="formatScore(scopedTotalScore)">5.00</strong> / <span class="font-mono" x-text="scopedMaxWeight">100</span> Poin</span>
                        <span class="font-mono text-[11px] font-semibold text-stone-600 uppercase truncate max-w-[200px]" x-text="activeKwarran.name">KWARRAN BABAKAN MADANG</span>
                    </div>
                </div>

                <!-- Visual Chart Kanan: Radar Chart Capaian Aspek -->
                <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3 pb-3 border-b border-stone-100">
                            <h3 class="text-sm sm:text-base lg:text-lg font-extrabold text-stone-900 tracking-tight uppercase"
                                x-text="assessmentType === 'mandiri' ? 'HASIL PENILAIAN MANDIRI' : 'HASIL NILAI AKHIR'">
                                HASIL NILAI AKHIR
                            </h3>
                            <span class="text-[11px] font-bold uppercase tracking-wider font-mono px-2 py-0.5 rounded-full border transition-colors shrink-0"
                                  :class="assessmentType === 'mandiri' 
                                      ? 'bg-emerald-50 text-sauran-green border-emerald-200' 
                                      : 'bg-amber-50 text-sauran-brown border-amber-200'"
                                  x-text="assessmentType === 'mandiri' ? 'Mandiri' : 'Tim Asesor'">
                                {{ $cmode === '2026_final' ? 'Tim Asesor' : 'Mandiri' }}
                            </span>
                        </div>

                        <div class="relative w-full h-[260px] sm:h-[280px] mx-auto">
                            <canvas id="radarChartCanvas" class="w-full h-full block"></canvas>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                        <span>Capaian Unggulan: <strong class="text-stone-800 font-bold" x-text="scopedTopBidang.name">ORGANISASI</strong> (<span class="font-mono text-sauran-green font-bold" x-text="formatScore(scopedTopBidang.score) + ' Poin'"></span>)</span>
                        <span class="font-mono text-[11px] font-semibold text-stone-600" x-text="currentCategories.length + ' Bidang Penilaian'"></span>
                    </div>
                </div>
            </div>

            <!-- Row 2: Tabel Rekapitulasi Capaian Bidang Penilaian -->
            <section class="bg-white p-4 sm:p-5 lg:p-6 rounded-2xl border border-stone-200 shadow-xs mb-6 sm:mb-8 screen-only">
                <div class="mb-4 pb-3 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-stone-900 tracking-tight uppercase">
                            REKAPITULASI NILAI BIDANG PENILAIAN
                        </h3>
                        <p class="text-xs text-stone-500">
                            Rincian perolehan bobot dan capaian nilai seluruh aspek penilaian Kwartir Ranting
                        </p>
                    </div>
                    <span class="self-start sm:self-auto px-2.5 py-1 rounded-lg text-xs font-bold font-mono text-white"
                          :class="activeBidangScope === 'bidang_1' ? 'bg-[#844F24]' : (activeBidangScope === 'bidang_2' ? 'bg-[#065F46]' : 'bg-sauran-green')"
                          x-text="activeBidangScopeName"></span>
                </div>

                <!-- Tampilan 2 Kolom Saat Scope Keseluruhan (100%) -->
                <template x-if="hasBidang2 && activeBidangScope === 'all'">
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6">
                            <!-- Kolom Kiri: 5 Bidang Kep. Kwarnas (60%) -->
                            <div class="rounded-xl border border-amber-200/90 overflow-hidden bg-white flex flex-col justify-between">
                                <div>
                                    <div class="bg-[#844F24] text-white px-3.5 py-2 flex items-center justify-between text-xs font-bold">
                                        <span class="uppercase tracking-wider">KEP. KWARNAS 179/2013 (60%)</span>
                                        <span class="font-mono text-[10px] bg-white/20 px-2 py-0.5 rounded" x-text="categories.filter(c => (c.bidang_group || 'bidang_1') === 'bidang_1').length + ' Bidang'"></span>
                                    </div>
                                    <table class="w-full border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold text-[11px]">
                                                <th class="p-2 text-left">BIDANG</th>
                                                <th class="p-2 text-center w-16">BOBOT</th>
                                                <th class="p-2 text-center w-20">NILAI</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stone-100">
                                            <template x-for="cat in categories.filter(c => (c.bidang_group || 'bidang_1') === 'bidang_1')" :key="cat.id">
                                                <tr class="hover:bg-stone-50/70 transition-colors">
                                                    <td class="p-2 text-stone-800 font-semibold uppercase" x-text="cat.tab_name"></td>
                                                    <td class="p-2 text-center font-mono text-stone-500" x-text="cat.weight + '%'"></td>
                                                    <td class="p-2 text-center font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(categoryScores[cat.id])"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-2.5 bg-amber-50/80 border-t-2 border-amber-200 flex items-center justify-between text-xs font-bold text-[#844F24]">
                                    <span class="uppercase">SUBTOTAL KEP. KWARNAS</span>
                                    <div class="flex items-center gap-3 font-mono">
                                        <span class="text-stone-500 font-normal">60.00%</span>
                                        <span class="text-sm font-extrabold tabular-nums" x-text="formatScore(totalScoreBidang1)"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Kolom Kanan: 11 Bidang PETIK PH2530 (40%) -->
                            <div class="rounded-xl border border-emerald-200/90 overflow-hidden bg-white flex flex-col justify-between">
                                <div>
                                    <div class="bg-[#065F46] text-white px-3.5 py-2 flex items-center justify-between text-xs font-bold">
                                        <span class="uppercase tracking-wider">PETIK PH2530 (40%)</span>
                                        <span class="font-mono text-[10px] bg-white/20 px-2 py-0.5 rounded" x-text="categories.filter(c => (c.bidang_group || 'bidang_1') === 'bidang_2').length + ' Bidang'"></span>
                                    </div>
                                    <table class="w-full border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold text-[11px]">
                                                <th class="p-2 text-left">BIDANG</th>
                                                <th class="p-2 text-center w-16">BOBOT</th>
                                                <th class="p-2 text-center w-20">NILAI</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stone-100">
                                            <template x-for="cat in categories.filter(c => (c.bidang_group || 'bidang_1') === 'bidang_2')" :key="cat.id">
                                                <tr class="hover:bg-stone-50/70 transition-colors">
                                                    <td class="p-2 text-stone-800 font-semibold uppercase" x-text="cat.tab_name"></td>
                                                    <td class="p-2 text-center font-mono text-stone-500" x-text="cat.weight + '%'"></td>
                                                    <td class="p-2 text-center font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(categoryScores[cat.id])"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-2.5 bg-emerald-50/80 border-t-2 border-emerald-200 flex items-center justify-between text-xs font-bold text-[#065F46]">
                                    <span class="uppercase">SUBTOTAL PETIK PH2530</span>
                                    <div class="flex items-center gap-3 font-mono">
                                        <span class="text-stone-500 font-normal">40.00%</span>
                                        <span class="text-sm font-extrabold tabular-nums" x-text="formatScore(totalScoreBidang2)"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Baris Total Akumulasi (100%) -->
                        <div class="p-3 sm:p-3.5 rounded-xl bg-stone-100 border border-stone-300 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs font-bold text-stone-800">
                            <span class="uppercase tracking-wide flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-sauran-green"></span>
                                <span>TOTAL AKUMULASI NILAI KWARTIR RANTING (100%)</span>
                            </span>
                            <div class="flex items-center gap-4 text-xs font-mono">
                                <span class="text-stone-500">BOBOT: <strong class="text-stone-800">100.00%</strong></span>
                                <span class="text-stone-500">NILAI: <strong class="text-sauran-green text-sm sm:text-base font-black tabular-nums" x-text="formatScore(totalScore)">0.00</strong> Poin</span>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Tampilan 1 Kolom Saat Scope Bidang 1 atau Bidang 2 -->
                <template x-if="!hasBidang2 || activeBidangScope !== 'all'">
                    <div class="rounded-xl border border-stone-200 overflow-hidden bg-white">
                        <div class="px-3.5 py-2.5 flex items-center justify-between text-xs font-bold text-white"
                             :class="activeBidangScope === 'bidang_1' ? 'bg-[#844F24]' : 'bg-[#065F46]'">
                            <span class="uppercase tracking-wider" x-text="activeBidangScopeName"></span>
                            <span class="font-mono text-[11px] bg-white/20 px-2 py-0.5 rounded" x-text="currentCategories.length + ' Bidang'"></span>
                        </div>
                        <table class="w-full border-collapse text-xs">
                            <thead>
                                <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-semibold">
                                    <th class="p-2.5 text-left">BIDANG PENILAIAN</th>
                                    <th class="p-2.5 text-center w-24">BOBOT</th>
                                    <th class="p-2.5 text-center w-28">NILAI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                <template x-for="cat in currentCategories" :key="cat.id">
                                    <tr class="hover:bg-stone-50/60 transition-colors">
                                        <td class="p-2.5 text-stone-800 font-semibold uppercase" x-text="cat.tab_name"></td>
                                        <td class="p-2.5 text-center font-mono text-stone-500" x-text="cat.weight + '%'"></td>
                                        <td class="p-2.5 text-center font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(categoryScores[cat.id])"></td>
                                    </tr>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr class="font-extrabold bg-stone-100 border-t-2 border-stone-300 text-xs text-stone-900">
                                    <td class="p-2.5 uppercase" x-text="'TOTAL ' + activeBidangScopeName"></td>
                                    <td class="p-2.5 text-center font-mono" x-text="formatScore(scopedMaxWeight) + '%'"></td>
                                    <td class="p-2.5 text-center font-mono font-black text-sm tabular-nums text-sauran-green" x-text="formatScore(scopedTotalScore)"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </template>
            </section>
            <section class="bg-white p-4 sm:p-5 lg:p-6 rounded-2xl border border-stone-200 shadow-xs mb-6 sm:mb-8 screen-only" id="aspekSection">
                <div class="mb-4 sm:mb-5 pb-3 sm:pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider font-mono text-white"
                                  :class="activeBidangScope === 'bidang_1' ? 'bg-[#844F24]' : (activeBidangScope === 'bidang_2' ? 'bg-[#065F46]' : 'bg-sauran-green')"
                                  x-text="activeBidangScopeName"></span>
                        </div>
                        <h2 class="text-base sm:text-lg lg:text-xl font-extrabold text-stone-900 tracking-tight uppercase">
                            NILAI INDIKATOR PER BIDANG
                        </h2>
                        <p class="font-mono text-stone-500 italic text-xs sm:text-sm mt-0.5" x-text="currentCategorySubtitle"></p>
                    </div>
                </div>
                <div class="relative mb-4 sm:mb-6" x-data="{
                    canScrollLeft: false,
                    canScrollRight: false,
                    checkScroll() {
                        const el = this.$refs.tabScroll;
                        if (!el || el.clientWidth === 0) return;
                        this.canScrollLeft = el.scrollLeft > 6;
                        this.canScrollRight = el.scrollLeft < (el.scrollWidth - el.clientWidth - 6);
                    },
                    scrollTabs(direction) {
                        const el = this.$refs.tabScroll;
                        if (!el) return;
                        const amount = direction === 'left' ? -260 : 260;
                        el.scrollBy({ left: amount, behavior: 'smooth' });
                        setTimeout(() => this.checkScroll(), 280);
                    },
                    centerActiveTab() {
                        const el = this.$refs.tabScroll;
                        if (!el || el.clientWidth === 0) return;
                        const activeEl = el.querySelector('[data-active=\'true\']');
                        if (activeEl) {
                            const elLeft = activeEl.offsetLeft;
                            const elWidth = activeEl.offsetWidth;
                            const containerWidth = el.clientWidth;
                            el.scrollTo({ left: elLeft - (containerWidth / 2) + (elWidth / 2), behavior: 'smooth' });
                            setTimeout(() => this.checkScroll(), 280);
                        }
                    }
                }" x-init="
                    const sync = () => {
                        $nextTick(() => {
                            setTimeout(() => {
                                checkScroll();
                                centerActiveTab();
                            }, 50);
                        });
                    };

                    sync();
                    if (window.ResizeObserver && $refs.tabScroll) {
                        new ResizeObserver(() => checkScroll()).observe($refs.tabScroll);
                    }
                    window.addEventListener('resize', () => checkScroll());
                    $watch('currentView', (view) => {
                        if (view === 'dashboard') {
                            sync();
                        }
                    });
                    $watch('activeBidangScope', () => {
                        sync();
                    });
                    $watch('activeTab', () => {
                        sync();
                    });
                ">
                    <!-- Tombol Geser Kiri -->
                    <button type="button"
                            x-show="canScrollLeft"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            @click="scrollTabs('left')"
                            class="absolute -left-2.5 sm:-left-3.5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-white shadow-md border border-stone-200 text-stone-700 hover:text-stone-900 hover:bg-stone-50 flex items-center justify-center cursor-pointer transition-colors"
                            title="Geser bidang ke kiri"
                            aria-label="Geser bidang ke kiri">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <!-- Kontainer Tab Geser / Responsif -->
                    <div x-ref="tabScroll"
                         @scroll.passive="checkScroll()"
                         class="bg-stone-100 p-1.5 rounded-xl border border-stone-200 overflow-x-auto no-scrollbar scroll-smooth flex items-center gap-1.5"
                         :class="(activeBidangScope === 'all' || currentCategories.length > 5)
                             ? 'flex' 
                             : (currentCategories.length === 5 ? 'grid grid-cols-2 sm:grid-cols-5' : 'grid grid-cols-1 sm:grid-cols-3')"
                         id="tabContainer">
                        <template x-for="cat in currentCategories" :key="cat.id">
                            <button type="button" 
                                    @click="setActiveTab(cat.id); $nextTick(() => centerActiveTab())"
                                    :data-active="activeTab === cat.id ? 'true' : 'false'"
                                    class="py-2 sm:py-2.5 px-3.5 sm:px-4 text-xs font-bold rounded-lg transition-colors cursor-pointer text-center min-h-[38px] flex items-center justify-center gap-1.5 select-none whitespace-nowrap"
                                    :class="[
                                        (activeBidangScope === 'all' || currentCategories.length > 5) ? 'shrink-0 min-w-max' : 'w-full',
                                        activeTab === cat.id 
                                            ? 'bg-sauran-green text-white shadow-xs' 
                                            : 'bg-white/80 text-stone-700 hover:text-stone-900 hover:bg-white border border-stone-200/50'
                                    ]">
                                <span x-text="cat.tab_name"></span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded font-mono font-normal"
                                      :class="activeTab === cat.id ? 'bg-white/20 text-white' : 'bg-stone-200 text-stone-600'"
                                      x-text="cat.weight + '%'">
                                </span>
                            </button>
                        </template>
                    </div>

                    <!-- Tombol Geser Kanan -->
                    <button type="button"
                            x-show="canScrollRight"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            @click="scrollTabs('right')"
                            class="absolute -right-2.5 sm:-right-3.5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-white shadow-md border border-stone-200 text-stone-700 hover:text-stone-900 hover:bg-stone-50 flex items-center justify-center cursor-pointer transition-colors"
                            title="Geser bidang ke kanan"
                            aria-label="Geser bidang ke kanan">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
<div class="overflow-x-auto rounded-xl border border-stone-200">
                    <table class="min-w-full text-sm text-left border-collapse">
                        <thead class="text-xs uppercase bg-sauran-brown-dark text-white">
                            <tr>
                                <th class="px-3 sm:px-4 py-3 sm:py-3.5 w-12 sm:w-14 text-center font-bold">#</th>
                                <th class="px-3 sm:px-4 py-3 sm:py-3.5 font-bold">Indikator Penilaian</th>
                                <th class="px-3 sm:px-4 py-3 sm:py-3.5 text-center w-20 sm:w-24 font-bold">Bobot</th>
                                <th class="px-3 sm:px-4 py-3 sm:py-3.5 text-center w-32 sm:w-36 font-bold">Volume / Frekuensi</th>
                                <th class="px-3 sm:px-4 py-3 sm:py-3.5 text-right w-24 sm:w-28 font-bold">Nilai Bobot</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-stone-700">
                            <template x-for="(ind, idx) in currentIndicators" :key="ind.no">
                                <tr class="hover:bg-stone-50 transition-colors"
                                    :class="idx % 2 === 0 ? 'bg-white' : 'bg-stone-50/40'">
                                    <td class="px-3 sm:px-4 py-2.5 sm:py-3.5 text-center font-mono text-xs text-stone-500" x-text="ind.no"></td>
                                    <td class="px-3 sm:px-4 py-2.5 sm:py-3.5 font-medium text-stone-900 text-xs sm:text-sm" x-text="cleanIndicatorName(ind.name)"></td>
                                    <td class="px-3 sm:px-4 py-2.5 sm:py-3.5 text-center font-mono text-xs text-stone-600" x-text="ind.bobot + '%'"></td>
                                    <td class="px-3 sm:px-4 py-2.5 sm:py-3.5 text-center font-mono font-bold text-xs sm:text-sm text-stone-800"
                                        x-text="ind.volume">
                                        0
                                    </td>
                                    <td class="px-3 sm:px-4 py-2.5 sm:py-3.5 text-right font-mono font-bold text-xs sm:text-sm tabular-nums"
                                        :class="ind.nilai > 0 ? 'text-sauran-green' : 'text-stone-400'"
                                        x-text="formatScore(ind.nilai)">
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot class="border-t-2 border-stone-200 bg-stone-50 text-stone-800 text-xs sm:text-sm">
                            <tr class="font-semibold border-b border-stone-200">
                                <td class="px-3 sm:px-4 py-2.5 sm:py-3" colspan="4">Subtotal Nilai Mentah Indikator</td>
                                <td class="px-3 sm:px-4 py-2.5 sm:py-3 text-right font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(currentCategoryRawTotal)">0.00</td>
                            </tr>
                            <tr class="font-extrabold bg-stone-50">
                                <td class="px-3 sm:px-4 py-3 sm:py-3.5 text-stone-900" colspan="4">
                                    <span>Nilai Akhir Berbobot Bidang Ini</span>
                                    <span class="font-normal text-xs text-stone-500 ml-1.5">(Subtotal x Bobot Bidang)</span>
                                </td>
                                <td class="px-3 sm:px-4 py-3 sm:py-3.5 text-right font-mono font-black text-sauran-green text-base tabular-nums" x-text="formatScore(currentCategoryFinalScore)">0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
<div class="max-w-7xl 2xl:max-w-[1440px] mx-auto w-full px-4 mb-6 sm:mb-8 flex flex-col items-center justify-center gap-3 no-print screen-only">
                <button type="button" @click="exportPdf()"
                        class="w-full sm:w-auto px-8 py-3 bg-sauran-green hover:bg-sauran-green-dark text-white rounded-xl shadow-xs hover:shadow-md font-bold cursor-pointer transition text-sm inline-flex items-center justify-center gap-2">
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
        </div>
