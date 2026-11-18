        <div x-show="currentView === 'dashboard'" x-cloak class="space-y-5 sm:space-y-6 no-print screen-only">
<section class="screen-only bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 lg:p-6 mb-5 sm:mb-6">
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
                        <!-- Pilihan Periode / Tahun Penilaian (DB: app_md_periode) -->
                        <div x-show="periods.length > 0" class="flex items-center gap-2">
                            <label for="desk-periode-select" class="text-xs font-bold text-stone-500 uppercase tracking-wider">Periode:</label>
                            <select id="desk-periode-select"
                                    :value="assessmentYear"
                                    :disabled="isPeriodLoading"
                                    @change="setAssessmentYear($event.target.value)"
                                    aria-label="Pilih Tahun Periode Penilaian"
                                    class="text-xs font-bold bg-stone-50 text-stone-900 border border-stone-200 rounded-xl px-3 py-2 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-sage cursor-pointer disabled:opacity-60">
                                <template x-for="p in periods" :key="p.id_periode">
                                    <option :value="p.th_periode"
                                            :selected="Number(p.th_periode) === Number(assessmentYear)"
                                            x-text="p.th_periode + (p.is_active ? ' (Aktif)' : '')">
                                    </option>
                                </template>
                            </select>
                        </div>

                        <!-- Mode Penilaian (Mandiri vs Akhir) -->
                        <div class="inline-flex items-center bg-stone-100 p-1 rounded-xl border border-stone-200 text-xs font-semibold">
                            <button type="button"
                                    @click="setAssessmentType('mandiri')"
                                    class="px-3 sm:px-4 py-2 rounded-lg transition-colors cursor-pointer flex items-center gap-2 font-bold select-none text-xs"
                                    :class="assessmentType === 'mandiri' 
                                        ? 'bg-taupe text-white shadow-xs' 
                                        : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                                <span class="w-2 h-2 rounded-full" :class="assessmentType === 'mandiri' ? 'bg-white' : 'bg-transparent'"></span>
                                <span>Penilaian Mandiri</span>
                            </button>
                            <button type="button"
                                    @click="setAssessmentType('akhir')"
                                    class="px-3 sm:px-4 py-2 rounded-lg transition-colors cursor-pointer flex items-center gap-2 font-bold select-none text-xs"
                                    :class="assessmentType === 'akhir' 
                                        ? 'bg-taupe text-white shadow-xs' 
                                        : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                                <span class="w-2 h-2 rounded-full" :class="assessmentType === 'akhir' ? 'bg-white' : 'bg-transparent'"></span>
                                <span>Penilaian Akhir</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Scope Switcher: 100% KESELURUHAN / 60% KWARNAS / 40% PETIK (Dipindah ke tengah di bawah judul) -->
                <div x-show="hasBidang2" class="mt-4 pt-4 border-t border-stone-100 flex items-center justify-center">
                    <div class="inline-flex flex-wrap items-center justify-center bg-stone-100 p-1 rounded-xl border border-stone-200 text-xs font-semibold gap-1"
                         role="tablist"
                         aria-label="Pilihan Lingkup Penilaian">
                        <button type="button"
                                @click="setBidangScope('all')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'all'"
                                class="min-h-11 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition-colors duration-200 cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                :class="activeBidangScope === 'all' 
                                    ? 'bg-sauran-green text-white' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'all' ? 'bg-sand' : 'bg-transparent'"></span>
                            <span>KESELURUHAN (100%)</span>
                        </button>
                        <button type="button"
                                @click="setBidangScope('bidang_1')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'bidang_1'"
                                class="min-h-11 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition-colors duration-200 cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                :class="activeBidangScope === 'bidang_1' 
                                    ? 'bg-sauran-green text-white' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'bidang_1' ? 'bg-sand' : 'bg-transparent'"></span>
                            <span>KEP. KWARNAS 179/2013 (60%)</span>
                        </button>
                        <button type="button"
                                @click="setBidangScope('bidang_2')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'bidang_2'"
                                class="min-h-11 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition-colors duration-200 cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                :class="activeBidangScope === 'bidang_2' 
                                    ? 'bg-sauran-green text-white' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'bidang_2' ? 'bg-sand' : 'bg-transparent'"></span>
                            <span>PETIK PH2530 (40%)</span>
                        </button>
                    </div>
                </div>
            </section>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5 sm:mb-6 screen-only">
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">NILAI AKHIR</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border"
                                  :class="assessmentType === 'mandiri' 
                                      ? 'bg-emerald-50 text-sauran-green border-emerald-200' 
                                      : 'bg-amber-50 text-sauran-brown border-amber-200'"
                                  x-text="assessmentType === 'mandiri' ? 'Penilaian Mandiri' : 'Penilaian Akhir'">
                            </span>
                        </div>
                        <div class="flex items-baseline gap-1.5 mt-1">
                            <span class="text-2xl sm:text-3xl xl:text-4xl font-extrabold font-mono text-stone-900 tracking-tight tabular-nums"
                                  x-text="formatScore(scopedTotalScore)">
                                0.00
                            </span>
                        </div>
                        <div x-show="hasBidang2" class="flex flex-wrap items-center gap-1.5 mt-2 text-[11px] font-mono">
                            <span class="px-1.5 py-0.5 rounded border font-semibold transition-colors"
                                  :class="activeBidangScope === 'bidang_1' ? 'bg-sage text-white border-sage' : 'bg-emerald-50 text-stone-800 border-emerald-200'"
                                  title="Nilai Akhir KEP. KWARNAS 179/2013">
                                <span x-text="'#1: '"></span><strong x-text="formatScore(totalScoreBidang1)">0.00</strong>
                            </span>
                            <span class="px-1.5 py-0.5 rounded border font-semibold transition-colors"
                                  :class="activeBidangScope === 'bidang_2' ? 'bg-taupe text-white border-taupe' : 'bg-amber-50 text-stone-800 border-amber-200'"
                                  title="Nilai Akhir PETIK PH2530">
                                <span x-text="'#2: '"></span><strong x-text="formatScore(totalScoreBidang2)">0.00</strong>
                            </span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-stone-100">
                        <div class="w-full bg-stone-100 h-2.5 rounded-full overflow-hidden flex">
                            <template x-if="activeBidangScope === 'all' && totalScore > 0">
                                <div class="w-full h-full flex">
                                    <div class="h-full bg-sage"
                                         :style="'width: ' + scoreShareBidang1 + '%'"></div>
                                    <div class="h-full bg-taupe"
                                         :style="'width: ' + scoreShareBidang2 + '%'"></div>
                                </div>
                            </template>
                            <template x-if="activeBidangScope === 'bidang_1'">
                                <div class="h-full bg-sage w-full origin-left rounded-full transition-transform duration-500 motion-reduce:transition-none"
                                     :style="'transform: scaleX(' + (totalScoreBidang1 > 0 ? 1 : 0) + ')'"></div>
                            </template>
                            <template x-if="activeBidangScope === 'bidang_2'">
                                <div class="h-full bg-taupe w-full origin-left rounded-full transition-transform duration-500 motion-reduce:transition-none"
                                     :style="'transform: scaleX(' + (totalScoreBidang2 > 0 ? 1 : 0) + ')'"></div>
                            </template>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-stone-500 mt-2 gap-2">
                            <span>Jumlah Nilai (sebelum bobot bidang)</span>
                            <span class="font-mono font-semibold text-stone-700 tabular-nums" x-text="formatScore(scopedTotalPoints)"></span>
                        </div>
                    </div>
                </div>
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200 flex flex-col justify-between">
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
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">KOMPARASI PENILAIAN</span>
                        </div>
                        <div class="space-y-2 mt-2">
                            <div class="flex items-baseline justify-between text-xs gap-2">
                                <span class="text-stone-600 font-medium flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-sauran-green shrink-0"></span> Penilaian Mandiri:
                                </span>
                                <div class="text-right font-mono tabular-nums">
                                    <span class="font-bold text-stone-900" x-text="formatScore(scopedScoreMandiri)">0.00</span>
                                    <span class="block text-[10px] text-stone-500" x-text="'Jumlah Nilai: ' + formatScore(scopedPointsMandiri)"></span>
                                </div>
                            </div>
                            <div class="flex items-baseline justify-between text-xs gap-2">
                                <span class="text-stone-600 font-medium flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-sauran-brown shrink-0"></span> Penilaian Akhir:
                                </span>
                                <div class="text-right font-mono tabular-nums">
                                    <span class="font-bold text-stone-900" x-text="formatScore(scopedScoreAkhir)">0.00</span>
                                    <span class="block text-[10px] text-stone-500" x-text="'Jumlah Nilai: ' + formatScore(scopedPointsAkhir)"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs gap-2">
                        <span class="text-stone-500 text-[11px]">Selisih:</span>
                        <span class="font-mono font-bold px-2 py-0.5 rounded-md text-[11px] tabular-nums"
                              :class="scopedScoreGap >= 0 
                                  ? 'bg-emerald-50 text-sauran-green' 
                                  : 'bg-amber-50 text-amber-800'"
                              x-text="(scopedScoreGap >= 0 ? '+' : '') + formatScore(scopedScoreGap) + ' (Jumlah Nilai: ' + (scopedPointsGap >= 0 ? '+' : '') + formatScore(scopedPointsGap) + ')'">
                        </span>
                    </div>
                </div>
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200 flex flex-col justify-between">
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
                            <div class="flex items-baseline gap-1.5 text-xs text-stone-500 mt-1">
                                <span>Nilai Akhir:</span>
                                <span class="font-mono font-extrabold text-sauran-green text-sm tabular-nums" x-text="formatScore(scopedTopBidang.score)">
                                    0.00
                                </span>
                            </div>
                            <div class="text-[11px] font-mono text-stone-500 mt-0.5">
                                <span>Jumlah Nilai:</span>
                                <span class="font-semibold text-stone-700 tabular-nums" x-text="formatScore(scopedTopBidang.points)">0.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-stone-100 flex items-center justify-between">
                        <button type="button"
                                @click="setActiveTab(scopedTopBidang.id); scrollToAspek()"
                                class="text-xs font-bold text-sauran-green hover:text-sauran-green-dark hover:underline cursor-pointer inline-flex items-center gap-1">
                            <span>Lihat Rincian</span>
                            <span>&rarr;</span>
                        </button>
                        <span class="text-[11px] text-stone-400 font-mono" x-text="'Bobot Bidang ' + scopedTopBidang.weight + '%'"></span>
                    </div>
                </div>

            </div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6 mb-5 sm:mb-6 screen-only">
                @if ($userRole === 'asesor')
                <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-2xl border border-stone-200 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3 pb-3 border-b border-stone-200">
                            <div>
                                <h3 class="text-sm sm:text-base font-extrabold text-stone-900 tracking-tight uppercase">
                                    NILAI KWARTIR RANTING
                                </h3>
                                <p class="text-xs text-stone-500 mt-0.5"
                                   x-text="'Capaian ' + sortedAsesorLeaderboard.length + ' Kwartir Ranting Wilayah Penugasan'">
                                    Capaian {{ count($asesorLeaderboard ?? []) }} Kwartir Ranting Wilayah Penugasan
                                </p>
                            </div>
                            <div x-show="hasBidang2" class="inline-flex flex-wrap p-0.5 bg-alabaster rounded-lg border border-sand text-[11px] font-semibold gap-0.5">
                                <button type="button"
                                        @click="setBidangScope('all')"
                                        :class="activeBidangScope === 'all' ? 'bg-sage text-white font-bold' : 'text-stone-700 hover:text-stone-900'"
                                        class="px-2.5 py-1 rounded-md transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage">
                                    KESELURUHAN (100%)
                                </button>
                                <button type="button"
                                        @click="setBidangScope('bidang_1')"
                                        :class="activeBidangScope === 'bidang_1' ? 'bg-taupe text-stone-900 font-bold' : 'text-stone-700 hover:text-stone-900'"
                                        class="px-2.5 py-1 rounded-md transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage">
                                    KEP. KWARNAS 179/2013 (60%)
                                </button>
                                <button type="button"
                                        @click="setBidangScope('bidang_2')"
                                        :class="activeBidangScope === 'bidang_2' ? 'bg-sage text-white font-bold' : 'text-stone-700 hover:text-stone-900'"
                                        class="px-2.5 py-1 rounded-md transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage">
                                    PETIK PH2530 (40%)
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2 mb-2.5 px-0.5 text-[11px] text-stone-500">
                            <span class="text-stone-400">Daftar ranting terurut berdasarkan akumulasi capaian nilai</span>
                            <span class="text-[10px] text-stone-400 font-mono shrink-0"
                                  x-text="activeBidangScope === 'all' ? 'Kelompok: 60% Kwarnas + 40% Petik' : (activeBidangScope === 'bidang_1' ? 'Kelompok: 60% Kwarnas' : 'Kelompok: 40% Petik')"></span>
                        </div>

                        <div class="max-h-[300px] overflow-y-auto divide-y divide-stone-200 border-y border-stone-200">
                            <template x-for="k in sortedAsesorLeaderboard" :key="k.id_instansi">
                                <button type="button"
                                        @click="switchKwarran(k)"
                                        class="w-full text-left p-2.5 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-sage"
                                        :class="Number(activeKwarran?.id_instansi) === Number(k.id_instansi)
                                            ? 'bg-sand/50 text-sage'
                                            : 'bg-alabaster/60 hover:bg-stone-50 text-stone-800'"
                                        :title="'Buka penilaian ' + k.name">
                                    <div class="flex items-start justify-between gap-2 text-xs font-bold mb-1.5">
                                        <span class="text-stone-800 flex items-center gap-2 min-w-0 pt-0.5">
                                            <span class="w-5 h-5 rounded-md font-mono text-[10px] inline-flex items-center justify-center border font-bold shrink-0"
                                                  :class="k.rank <= 3 ? 'bg-sage text-white border-sage' : 'bg-stone-100 text-stone-600 border-stone-200'"
                                                  x-text="k.rank"></span>
                                            <span class="text-xs sm:text-sm font-bold text-stone-900 truncate" x-text="k.name"></span>
                                            <span class="text-[10px] text-stone-400 font-normal hidden sm:inline shrink-0" x-text="'(' + (k.wilayah || 'Wilayah') + ')'"></span>
                                        </span>

                                        <div class="flex flex-col items-end font-mono shrink-0">
                                            <span x-show="activeBidangScope === 'all'"
                                                  class="text-stone-900 font-black text-xs sm:text-sm tabular-nums leading-tight"
                                                  x-text="Number(k.skor_total || 0).toFixed(2)"></span>
                                            <span x-show="activeBidangScope === 'bidang_1'"
                                                  class="text-taupe font-black text-xs sm:text-sm tabular-nums leading-tight"
                                                  x-text="Number(k.subtotal_bidang_1 || 0).toFixed(2)"></span>
                                            <span x-show="activeBidangScope === 'bidang_2'"
                                                  class="text-sage font-black text-xs sm:text-sm tabular-nums leading-tight"
                                                  x-text="Number(k.subtotal_bidang_2 || 0).toFixed(2)"></span>
                                            <span x-show="k.has_predikat"
                                                  class="font-sans text-[10px] font-semibold text-sage leading-tight mt-0.5"
                                                  x-text="k.predikat"></span>
                                        </div>
                                    </div>

                                    <div class="w-full bg-stone-100 h-2.5 rounded-full overflow-hidden flex">
                                        <template x-if="activeBidangScope === 'all'">
                                            <div class="w-full flex h-full">
                                                <div class="bg-taupe h-full"
                                                     :style="'width: ' + Math.min(60, Number(k.subtotal_bidang_1 || 0)) + '%'"
                                                     :title="'60% KEP. KWARNAS: ' + Number(k.subtotal_bidang_1 || 0).toFixed(2)"></div>
                                                <div class="bg-sage h-full"
                                                     :style="'width: ' + Math.min(40, Number(k.subtotal_bidang_2 || 0)) + '%'"
                                                     :title="'40% PETIK PH2530: ' + Number(k.subtotal_bidang_2 || 0).toFixed(2)"></div>
                                            </div>
                                        </template>
                                        <template x-if="activeBidangScope === 'bidang_1'">
                                            <div class="bg-taupe h-full rounded-full"
                                                 :style="'width: ' + Math.min(100, ((Number(k.subtotal_bidang_1 || 0) / 60) * 100)) + '%'"
                                                 :title="'60%: ' + Number(k.subtotal_bidang_1 || 0).toFixed(2)"></div>
                                        </template>
                                        <template x-if="activeBidangScope === 'bidang_2'">
                                            <div class="bg-sage h-full rounded-full"
                                                 :style="'width: ' + Math.min(100, ((Number(k.subtotal_bidang_2 || 0) / 40) * 100)) + '%'"
                                                 :title="'40%: ' + Number(k.subtotal_bidang_2 || 0).toFixed(2)"></div>
                                        </template>
                                    </div>
                                </button>
                            </template>
                            <div x-show="sortedAsesorLeaderboard.length === 0" class="p-6 text-center text-xs text-stone-500">
                                Belum ada Kwartir Ranting dalam cakupan penugasan ini.
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                        <span class="font-mono text-[11px] font-semibold text-stone-600 uppercase truncate max-w-[260px]" x-text="activeKwarran.name">{{ $activeKwarran['name'] ?? 'KWARRAN' }}</span>
                        <span class="text-[11px] text-stone-500" x-text="assessmentType === 'mandiri' ? 'Basis: Penilaian Mandiri' : 'Basis: Penilaian Akhir'"></span>
                    </div>
                </div>
                @else
                <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-2xl border border-stone-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3 pb-3 border-b border-stone-100">
                            <div>
                                <h3 class="text-sm sm:text-base lg:text-lg font-extrabold text-stone-900 tracking-tight uppercase">
                                    NILAI KWARTIR RANTING
                                </h3>
                                <p class="text-xs text-stone-500">
                                    Kontribusi nilai akhir per kelompok instrumen
                                </p>
                            </div>
                            <div class="flex items-center gap-2 text-xs">
                                <span class="w-3.5 h-3 rounded-xs inline-block transition-colors"
                                      :class="assessmentType === 'mandiri' ? 'bg-sauran-green' : 'bg-sauran-brown'"></span>
                                <span class="font-semibold text-stone-700 text-xs">Nilai Akhir</span>
                            </div>
                        </div>

                        <div class="relative w-full h-[260px] sm:h-[280px]">
                            <canvas id="barChartCanvas" class="w-full h-full block"></canvas>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                        <span class="font-mono text-[11px] font-semibold text-stone-600 uppercase truncate max-w-[200px]" x-text="activeKwarran.name">KWARRAN BABAKAN MADANG</span>
                    </div>
                </div>
                @endif

                <!-- Visual Chart Kanan: Radar Chart Capaian Aspek -->
                <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-2xl border border-stone-200 flex flex-col justify-between">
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
                                  x-text="assessmentType === 'mandiri' ? 'Penilaian Mandiri' : 'Penilaian Akhir'">
                                {{ $cmode === '2026_final' ? 'Penilaian Akhir' : 'Penilaian Mandiri' }}
                            </span>
                        </div>

                        <div class="relative w-full h-[260px] sm:h-[280px] mx-auto">
                            <canvas id="radarChartCanvas" class="w-full h-full block"></canvas>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                        <span class="font-mono text-[11px] font-semibold text-stone-600" x-text="currentCategories.length + ' Bidang Penilaian'"></span>
                    </div>
                </div>
            </div>

            <!-- Row 2: Tabel Rekapitulasi Capaian Bidang Penilaian -->
            <section class="bg-white p-4 sm:p-5 lg:p-6 rounded-2xl border border-stone-200 mb-6 sm:mb-8 screen-only">
                <div class="mb-4 pb-3 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-stone-900 tracking-tight uppercase">
                            REKAPITULASI NILAI BIDANG PENILAIAN
                        </h3>
                        <p class="text-xs text-stone-500">
                            Nilai Indikator = Volume/Frekuensi &times; Bobot Indikator (%). Jumlah Nilai = Total Nilai Indikator per Bidang. Nilai Akhir = Jumlah Nilai &times; Bobot Bidang (%).
                        </p>
                    </div>
                </div>

                <!-- Tampilan 2 Kolom Seimbang Saat Scope Keseluruhan (100%) -->
                <template x-if="hasBidang2 && activeBidangScope === 'all'">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-5 items-stretch">
                        <!-- Kolom Kiri: Bidang Kep. Kwarnas (60%) + Ringkasan Total Skor -->
                        <div class="flex flex-col gap-4 h-full">
                            <div class="rounded-xl border border-stone-200 overflow-hidden bg-white">
                                <div class="bg-sage text-white px-4 py-2.5 flex items-center justify-between text-xs font-bold">
                                    <span class="uppercase tracking-wider" x-text="'KEP. KWARNAS 179/2013 (' + weightBidang1 + '%)'">KEP. KWARNAS 179/2013 (60%)</span>
                                    <span class="font-mono text-[10px] bg-white/20 px-2 py-0.5 rounded" x-text="categories.filter(c => (c.bidang_group || 'bidang_1') === 'bidang_1').length + ' Bidang'"></span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full table-fixed border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold text-[11px]">
                                                <th class="py-2 px-3 text-left">BIDANG</th>
                                                <th class="py-2 px-2 text-center w-28 whitespace-nowrap">JUMLAH NILAI</th>
                                                <th class="py-2 px-2 text-center w-32 whitespace-nowrap">BOBOT BIDANG (%)</th>
                                                <th class="py-2 px-3 text-center w-24 whitespace-nowrap">NILAI AKHIR</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stone-100">
                                            <template x-for="cat in categories.filter(c => (c.bidang_group || 'bidang_1') === 'bidang_1')" :key="cat.id">
                                                <tr class="hover:bg-stone-50/70 transition-colors">
                                                    <td class="py-2 px-3 text-stone-800 font-semibold uppercase truncate" x-text="cat.tab_name"></td>
                                                    <td class="py-2 px-2 text-center font-mono text-stone-600 tabular-nums whitespace-nowrap" x-text="formatScore(getCategoryRawTotal(cat.id))"></td>
                                                    <td class="py-2 px-2 text-center font-mono text-stone-500 tabular-nums whitespace-nowrap" x-text="cat.weight"></td>
                                                    <td class="py-2 px-3 text-center font-mono font-bold text-stone-900 tabular-nums whitespace-nowrap" x-text="formatScore(categoryScores[cat.id] ?? getCategoryFinalScore(cat.id))"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-stone-50 border-t border-stone-200 font-bold text-xs text-stone-900">
                                                <td class="py-2.5 px-3 uppercase">SUBTOTAL KWARNAS</td>
                                                <td class="py-2.5 px-2 text-center font-mono font-semibold text-stone-600 tabular-nums whitespace-nowrap" x-text="formatScore(totalPointsBidang1)"></td>
                                                <td class="py-2.5 px-2 text-center font-mono font-semibold text-stone-600 tabular-nums whitespace-nowrap" x-text="weightBidang1"></td>
                                                <td class="py-2.5 px-3 text-center font-mono font-extrabold text-sauran-green tabular-nums whitespace-nowrap" x-text="formatScore(totalScoreBidang1)"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <!-- Ringkasan Skor Keseluruhan -->
                            <div class="rounded-xl border border-stone-200 overflow-hidden bg-white flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="bg-stone-100 border-b border-stone-200 px-4 py-2.5 flex items-center justify-between text-xs font-bold text-stone-900">
                                        <span class="uppercase tracking-wider flex items-center gap-2">
                                            <span>RINGKASAN SKOR KESELURUHAN</span>
                                        </span>
                                        <span class="font-mono text-[11px] font-semibold text-stone-600" x-text="'Total Bobot ' + weightBidang1 + '% + ' + weightBidang2 + '%'">Total Bobot 60% + 40%</span>
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table class="w-full table-fixed border-collapse text-xs">
                                            <thead>
                                                <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold text-[11px]">
                                                    <th class="py-2 px-3 text-left">KELOMPOK INSTRUMEN</th>
                                                    <th class="py-2 px-2 text-center w-28 whitespace-nowrap">JUMLAH NILAI</th>
                                                    <th class="py-2 px-2 text-center w-32 whitespace-nowrap">TOTAL BOBOT (%)</th>
                                                    <th class="py-2 px-3 text-center w-24 whitespace-nowrap">NILAI AKHIR</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-stone-100">
                                                <tr class="hover:bg-stone-50/70 transition-colors">
                                                    <td class="py-3 px-3 text-stone-800 font-semibold uppercase truncate">KEP. KWARNAS 179/2013</td>
                                                    <td class="py-3 px-2 text-center font-mono text-stone-700 tabular-nums whitespace-nowrap" x-text="formatScore(totalPointsBidang1)">0.00</td>
                                                    <td class="py-3 px-2 text-center font-mono text-stone-500 tabular-nums whitespace-nowrap" x-text="weightBidang1">60</td>
                                                    <td class="py-3 px-3 text-center font-mono font-bold text-stone-900 tabular-nums whitespace-nowrap" x-text="formatScore(totalScoreBidang1)">0.00</td>
                                                </tr>
                                                <tr class="hover:bg-stone-50/70 transition-colors border-b border-stone-100">
                                                    <td class="py-3 px-3 text-stone-800 font-semibold uppercase truncate">PETIK PH2530</td>
                                                    <td class="py-3 px-2 text-center font-mono text-stone-700 tabular-nums whitespace-nowrap" x-text="formatScore(totalPointsBidang2)">0.00</td>
                                                    <td class="py-3 px-2 text-center font-mono text-stone-500 tabular-nums whitespace-nowrap" x-text="weightBidang2">40</td>
                                                    <td class="py-3 px-3 text-center font-mono font-bold text-stone-900 tabular-nums whitespace-nowrap" x-text="formatScore(totalScoreBidang2)">0.00</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="overflow-x-auto border-t-2 border-stone-200 bg-alabaster">
                                    <table class="w-full table-fixed border-collapse text-xs">
                                        <tbody>
                                            <tr class="font-extrabold text-xs text-stone-900">
                                                <td class="py-3 px-3 uppercase">TOTAL NILAI AKHIR</td>
                                                <td class="py-3 px-2 text-center w-28 font-mono font-bold text-stone-900 tabular-nums whitespace-nowrap" x-text="formatScore(totalPoints)">0.00</td>
                                                <td class="py-3 px-2 text-center w-32 font-mono font-bold text-stone-600 tabular-nums whitespace-nowrap" x-text="totalMaxWeight">100</td>
                                                <td class="py-3 px-3 text-center w-24 font-mono font-black text-sauran-green text-sm tabular-nums whitespace-nowrap" x-text="formatScore(totalScore)">0.00</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Bidang PETIK PH2530 (40%) -->
                        <div class="rounded-xl border border-stone-200 overflow-hidden bg-white flex flex-col justify-between h-full">
                            <div>
                                <div class="bg-sage text-white px-4 py-2.5 flex items-center justify-between text-xs font-bold">
                                    <span class="uppercase tracking-wider" x-text="'PETIK PH2530 (' + weightBidang2 + '%)'">PETIK PH2530 (40%)</span>
                                    <span class="font-mono text-[10px] bg-white/20 px-2 py-0.5 rounded" x-text="categories.filter(c => (c.bidang_group || 'bidang_1') === 'bidang_2').length + ' Bidang'"></span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full table-fixed border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold text-[11px]">
                                                <th class="py-2 px-3 text-left">BIDANG</th>
                                                <th class="py-2 px-2 text-center w-28 whitespace-nowrap">JUMLAH NILAI</th>
                                                <th class="py-2 px-2 text-center w-32 whitespace-nowrap">BOBOT BIDANG (%)</th>
                                                <th class="py-2 px-3 text-center w-24 whitespace-nowrap">NILAI AKHIR</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stone-100">
                                            <template x-for="cat in categories.filter(c => (c.bidang_group || 'bidang_1') === 'bidang_2')" :key="cat.id">
                                                <tr class="hover:bg-stone-50/70 transition-colors">
                                                    <td class="py-2 px-3 text-stone-800 font-semibold uppercase truncate" x-text="cat.tab_name"></td>
                                                    <td class="py-2 px-2 text-center font-mono text-stone-600 tabular-nums whitespace-nowrap" x-text="formatScore(getCategoryRawTotal(cat.id))"></td>
                                                    <td class="py-2 px-2 text-center font-mono text-stone-500 tabular-nums whitespace-nowrap" x-text="cat.weight"></td>
                                                    <td class="py-2 px-3 text-center font-mono font-bold text-stone-900 tabular-nums whitespace-nowrap" x-text="formatScore(categoryScores[cat.id] ?? getCategoryFinalScore(cat.id))"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="overflow-x-auto border-t border-stone-200 bg-stone-50">
                                <table class="w-full table-fixed border-collapse text-xs">
                                    <tbody>
                                        <tr class="font-bold text-xs text-stone-900">
                                            <td class="py-2.5 px-3 uppercase">SUBTOTAL PETIK PH2530</td>
                                            <td class="py-2.5 px-2 text-center w-28 font-mono font-semibold text-stone-600 tabular-nums whitespace-nowrap" x-text="formatScore(totalPointsBidang2)"></td>
                                            <td class="py-2.5 px-2 text-center w-32 font-mono font-semibold text-stone-600 tabular-nums whitespace-nowrap" x-text="weightBidang2"></td>
                                            <td class="py-2.5 px-3 text-center w-24 font-mono font-extrabold text-sauran-green tabular-nums whitespace-nowrap" x-text="formatScore(totalScoreBidang2)"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Tampilan 1 Kolom Saat Scope Bidang 1 atau Bidang 2 -->
                <template x-if="!hasBidang2 || activeBidangScope !== 'all'">
                    <div class="rounded-xl border border-stone-200 overflow-hidden bg-white">
                        <div class="px-3.5 py-2.5 flex items-center justify-between text-xs font-bold text-white bg-sage">
                            <span class="uppercase tracking-wider" x-text="activeBidangScopeName"></span>
                            <span class="font-mono text-[11px] bg-white/20 px-2 py-0.5 rounded" x-text="currentCategories.length + ' Bidang'"></span>
                        </div>
                        <table class="w-full border-collapse text-xs">
                            <thead>
                                <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-semibold">
                                    <th class="p-2.5 text-left">BIDANG PENILAIAN</th>
                                    <th class="p-2.5 text-center w-32 whitespace-nowrap">JUMLAH NILAI</th>
                                    <th class="p-2.5 text-center w-32 whitespace-nowrap">BOBOT BIDANG (%)</th>
                                    <th class="p-2.5 text-center w-28 whitespace-nowrap">NILAI AKHIR</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                <template x-for="cat in currentCategories" :key="cat.id">
                                    <tr class="hover:bg-stone-50/60 transition-colors">
                                        <td class="p-2.5 text-stone-800 font-semibold uppercase" x-text="cat.tab_name"></td>
                                        <td class="p-2.5 text-center font-mono text-stone-600 tabular-nums whitespace-nowrap" x-text="formatScore(getCategoryRawTotal(cat.id))"></td>
                                        <td class="p-2.5 text-center font-mono text-stone-500 tabular-nums whitespace-nowrap" x-text="cat.weight"></td>
                                        <td class="p-2.5 text-center font-mono font-bold text-stone-900 tabular-nums whitespace-nowrap" x-text="formatScore(categoryScores[cat.id] ?? getCategoryFinalScore(cat.id))"></td>
                                    </tr>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr class="font-extrabold bg-stone-100 border-t-2 border-stone-300 text-xs text-stone-900">
                                    <td class="p-2.5 uppercase" x-text="'TOTAL ' + activeBidangScopeName"></td>
                                    <td class="p-2.5 text-center font-mono tabular-nums whitespace-nowrap" x-text="formatScore(scopedTotalPoints)"></td>
                                    <td class="p-2.5 text-center font-mono tabular-nums whitespace-nowrap" x-text="formatScore(scopedMaxWeight)"></td>
                                    <td class="p-2.5 text-center font-mono font-black text-sm tabular-nums text-sauran-green whitespace-nowrap" x-text="formatScore(scopedTotalScore)"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </template>
            </section>
            <section class="bg-white p-4 sm:p-5 lg:p-6 rounded-2xl border border-stone-200 mb-6 sm:mb-8 screen-only" id="aspekSection">
                <div class="mb-4 sm:mb-5 pb-3 sm:pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider font-mono"
                                  :class="activeBidangScope === 'bidang_1' ? 'bg-taupe text-stone-900' : 'bg-sage text-white'"
                                  x-text="activeBidangScopeName"></span>
                        </div>
                        <h2 class="text-base sm:text-lg lg:text-xl font-extrabold text-stone-900 tracking-tight uppercase">
                            NILAI INDIKATOR PER BIDANG
                        </h2>
                        <p class="font-mono text-stone-500 italic text-xs sm:text-sm mt-0.5" x-text="currentCategorySubtitle"></p>
                    </div>
                </div>
                <div class="relative mb-4 sm:mb-6"
                     x-data="horizontalTabSlider({
                         refName: 'tabScroll',
                         watchKeys: ['activeBidangScope', 'activeTab'],
                         visibleWatch: { key: 'currentView', value: 'dashboard' }
                     })"
                     @resize.window.debounce.100ms="checkScroll()">
                    <!-- Tombol Geser Kiri -->
                    <button type="button"
                            x-show="canScrollLeft"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            @click="scrollTabs('left')"
                            class="absolute -left-2.5 sm:-left-3.5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white shadow-md border border-stone-200 text-stone-700 hover:text-stone-900 hover:bg-stone-50 flex items-center justify-center cursor-pointer transition-colors focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                            title="Geser bidang ke kiri"
                            aria-label="Geser bidang ke kiri">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <!-- Kontainer Tab Geser / Responsif -->
                    <div x-ref="tabScroll"
                         class="bg-stone-100 p-1.5 rounded-xl border border-stone-200 overflow-x-auto no-scrollbar scroll-smooth flex items-center gap-1.5"
                         id="tabContainer">
                        <template x-for="cat in currentCategories" :key="cat.id">
                            <button type="button"
                                    @click="setActiveTab(cat.id)"
                                    :data-active="activeTab === cat.id ? 'true' : 'false'"
                                    class="shrink-0 min-w-max py-2 sm:py-2.5 px-3.5 sm:px-4 text-xs font-bold rounded-lg transition-colors duration-200 cursor-pointer text-center min-h-11 flex items-center justify-center gap-1.5 select-none whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                    :class="activeTab === cat.id
                                        ? 'bg-sauran-green text-white'
                                        : 'bg-white/80 text-stone-700 hover:text-stone-900 hover:bg-white border border-stone-200/50'">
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
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            @click="scrollTabs('right')"
                            class="absolute -right-2.5 sm:-right-3.5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white shadow-md border border-stone-200 text-stone-700 hover:text-stone-900 hover:bg-stone-50 flex items-center justify-center cursor-pointer transition-colors focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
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
                                <th class="px-3 sm:px-4 py-3 sm:py-3.5 text-center w-32 sm:w-40 font-bold whitespace-nowrap">Bobot Indikator (%)</th>
                                <th class="px-3 sm:px-4 py-3 sm:py-3.5 text-center w-28 sm:w-32 font-bold whitespace-nowrap">Volume/Frekuensi</th>
                                <th class="px-3 sm:px-4 py-3 sm:py-3.5 text-center w-24 sm:w-28 font-bold whitespace-nowrap">Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-stone-700">
                            <template x-for="(ind, idx) in currentIndicators" :key="ind.no">
                                <tr class="hover:bg-stone-50 transition-colors"
                                    :class="idx % 2 === 0 ? 'bg-white' : 'bg-stone-50/40'">
                                    <td class="px-3 sm:px-4 py-2.5 sm:py-3.5 text-center font-mono text-xs text-stone-500" x-text="ind.no"></td>
                                    <td class="px-3 sm:px-4 py-2.5 sm:py-3.5 font-medium text-stone-900 text-xs sm:text-sm" x-text="cleanIndicatorName(ind.name)"></td>
                                    <td class="px-3 sm:px-4 py-2.5 sm:py-3.5 text-center font-mono text-xs text-stone-600 tabular-nums whitespace-nowrap" x-text="formatVolume(ind.bobot)"></td>
                                    <td class="px-3 sm:px-4 py-2.5 sm:py-3.5 text-center font-mono font-bold text-xs sm:text-sm tabular-nums whitespace-nowrap"
                                        :class="Number(ind.volume || 0) > 0 ? 'text-sauran-green' : 'text-stone-400'"
                                        x-text="formatVolume(ind.volume)">
                                    </td>
                                    <td class="px-3 sm:px-4 py-2.5 sm:py-3.5 text-center font-mono font-semibold text-xs sm:text-sm text-stone-800 tabular-nums whitespace-nowrap"
                                        x-text="formatScore(ind.nilai)">
                                        0.00
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot class="border-t-2 border-stone-200 bg-stone-50 text-stone-800 text-xs sm:text-sm">
                            <tr class="font-extrabold border-b border-stone-200">
                                <td class="px-3 sm:px-4 py-3 sm:py-3.5 text-stone-900" colspan="3">
                                    <span>Jumlah Nilai (Total Nilai Indikator)</span>
                                </td>
                                <td class="px-3 sm:px-4 py-3 sm:py-3.5 text-right font-mono font-black text-sauran-green text-sm sm:text-base tabular-nums whitespace-nowrap" colspan="2"
                                    x-text="formatScore(currentCategoryRawTotal)">
                                    0.00
                                </td>
                            </tr>
                            <tr class="font-bold bg-stone-100/70 text-xs">
                                <td class="px-3 sm:px-4 py-2.5 text-stone-700" colspan="3">
                                    <span>Nilai Akhir (Jumlah Nilai &times; Bobot Bidang)</span>
                                    <span class="font-normal text-stone-500 ml-1.5" x-text="'Bobot Bidang ' + formatScore(currentCategoryWeight) + '%'"></span>
                                </td>
                                <td class="px-3 sm:px-4 py-2.5 text-right font-mono font-black text-stone-900 tabular-nums whitespace-nowrap" colspan="2"
                                    x-text="formatScore(currentCategoryFinalScore)">
                                    0.00
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
<div class="max-w-7xl 2xl:max-w-[1440px] mx-auto w-full px-4 mb-6 sm:mb-8 flex flex-col items-center justify-center gap-3 no-print screen-only">
                <button type="button" @click="exportPdf()"
                        class="w-full sm:w-auto min-h-11 px-8 py-3 bg-sauran-green hover:bg-sauran-green-dark text-white rounded-xl font-bold cursor-pointer transition-colors text-sm inline-flex items-center justify-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Ekspor PDF</span>
                </button>

                <button type="button" @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        class="w-full sm:w-auto min-h-11 px-6 py-2.5 bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 hover:text-stone-900 rounded-xl text-xs font-bold cursor-pointer transition-colors inline-flex items-center justify-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                    <span>Kembali ke Atas Dasbor</span>
                </button>
            </div>
        </div>
