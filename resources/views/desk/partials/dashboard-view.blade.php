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
                            <span>100%: KESELURUHAN</span>
                        </button>
                        <button type="button"
                                @click="setBidangScope('bidang_1')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'bidang_1'"
                                class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs"
                                :class="activeBidangScope === 'bidang_1' 
                                    ? 'bg-[#065F46] text-white shadow-xs' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'bidang_1' ? 'bg-[#00DF89]' : 'bg-transparent'"></span>
                            <span>60%: KEP. KWARNAS 179/2013</span>
                        </button>
                        <button type="button"
                                @click="setBidangScope('bidang_2')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'bidang_2'"
                                class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs"
                                :class="activeBidangScope === 'bidang_2' 
                                    ? 'bg-[#9D6638] text-white shadow-xs' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'bidang_2' ? 'bg-amber-300' : 'bg-transparent'"></span>
                            <span>40%: PETIK PH2530</span>
                        </button>
                    </div>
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
                                  x-text="formatScore(totalScore)">
                                {{ number_format($initialCategoryScores['organisasi'] ?? 0, 2) }}
                            </span>
                            <span class="text-xs text-stone-500 font-semibold font-mono">/ 100 Poin</span>
                        </div>
                        <div x-show="hasBidang2" class="flex items-center gap-1.5 mt-2 text-[11px] font-mono">
                            <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-[#065F46] border border-emerald-200 font-semibold"
                                  title="Capaian KEP. KWARNAS 179/2013 dari maksimal 60%">
                                B1: <strong x-text="formatScore(totalScoreBidang1)">0.00</strong>/60
                            </span>
                            <span class="px-1.5 py-0.5 rounded bg-amber-50 text-[#9D6638] border border-amber-200 font-semibold"
                                  title="Capaian PETIK PH2530 dari maksimal 40%">
                                B2: <strong x-text="formatScore(totalScoreBidang2)">0.00</strong>/40
                            </span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-stone-100">
                        <div class="w-full bg-stone-100 h-2.5 rounded-full overflow-hidden flex">
                            <div class="h-full bg-[#065F46] transition-all duration-500 motion-reduce:transition-none"
                                 :style="'width: ' + (hasBidang2 ? Math.min(60, totalScoreBidang1) : Math.min(100, (totalScore / totalMaxWeight) * 100)) + '%'"></div>
                            <div x-show="hasBidang2" class="h-full bg-[#9D6638] transition-all duration-500 motion-reduce:transition-none"
                                 :style="'width: ' + Math.min(40, totalScoreBidang2) + '%'"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-stone-500 mt-2">
                            <span x-text="hasBidang2 ? 'Akumulasi 8 Bidang' : ('Akumulasi ' + categories.length + ' Bidang Penilaian')"></span>
                            <span class="font-mono font-semibold" x-text="formatScore(totalScore) + ' Poin'"></span>
                        </div>
                    </div>
                </div>
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">KELENGKAPAN EVIDEN</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold font-mono bg-emerald-50 text-sauran-green border border-emerald-200"
                                  x-text="allEvidenProgress.percent + '% Lengkap'">
                            </span>
                        </div>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl sm:text-3xl xl:text-4xl font-extrabold font-mono text-stone-900 tracking-tight tabular-nums"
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
                            <div class="bg-sauran-green h-full w-full origin-left rounded-full transition-transform duration-500 motion-reduce:transition-none"
                                  :style="'transform: scaleX(' + (allEvidenProgress.percent / 100) + ')' "></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-stone-500 mt-2">
                            <span>Status Pengisian</span>
                            <span class="font-medium text-stone-600" x-text="allEvidenProgress.unfilled + ' belum diisi'"></span>
                        </div>
                    </div>
                </div>
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">KOMPARASI PENILAIAN</span>
                            </span>
                        </div>
                        <div class="space-y-1.5 mt-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-stone-600 font-medium flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-sauran-green"></span> Mandiri:
                                </span>
                                <span class="font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(totalScoreMandiri)">0.00</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-stone-600 font-medium flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-sauran-brown"></span> Asesor:
                                </span>
                                <span class="font-mono font-bold text-stone-900 tabular-nums" x-text="formatScore(totalScoreAkhir)">0.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                        <span class="text-stone-500 text-[11px]">Selisih (Gap):</span>
                        <span class="font-mono font-bold px-2 py-0.5 rounded-md text-[11px]"
                              :class="(totalScoreAkhir - totalScoreMandiri) >= 0 
                                  ? 'bg-emerald-50 text-sauran-green' 
                                  : 'bg-amber-50 text-amber-800'"
                              x-text="((totalScoreAkhir - totalScoreMandiri) >= 0 ? '+' : '') + formatScore(totalScoreAkhir - totalScoreMandiri) + ' Poin'">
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
                            <div class="text-base sm:text-lg font-black text-stone-900 tracking-tight truncate uppercase" x-text="topBidang.name">
                                ORGANISASI
                            </div>
                            <div class="flex items-baseline gap-1 text-xs text-stone-500 mt-0.5">
                                <span>Capaian:</span>
                                <span class="font-mono font-extrabold text-sauran-green text-sm tabular-nums" x-text="formatScore(topBidang.score) + ' Poin'">
                                    5.00 Poin
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between">
                        <button type="button"
                                @click="setActiveTab(topBidang.id); scrollToAspek()"
                                class="text-xs font-bold text-sauran-green hover:text-sauran-green-dark hover:underline cursor-pointer inline-flex items-center gap-1">
                            <span>Lihat Rincian</span>
                            <span>&rarr;</span>
                        </button>
                        <span class="text-[11px] text-stone-400 font-mono">Top Performer</span>
                    </div>
                </div>

            </div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6 mb-6 sm:mb-8 screen-only">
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
                        <span>Skor Terhitung: <strong class="text-stone-800 font-mono font-bold" x-text="formatScore(totalScore)">5.00</strong> Poin</span>
                        <span class="font-mono text-[11px] font-semibold text-stone-600 uppercase truncate max-w-[200px]" x-text="activeKwarran.name">KWARRAN BABAKAN MADANG</span>
                    </div>
                </div>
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

                        <div class="relative w-full h-[190px] sm:h-[200px] mx-auto">
                            <canvas id="radarChartCanvas" class="w-full h-full block"></canvas>
                        </div>
                        <div class="overflow-x-auto mt-3">
                            <table class="w-full border-collapse text-xs">
                                <thead>
                                    <tr class="bg-sauran-brown-dark text-white">
                                        <th class="p-2 sm:p-2.5 text-left font-bold uppercase tracking-wider rounded-l-lg">BIDANG PENILAIAN</th>
                                        <th class="p-2 sm:p-2.5 text-center font-bold uppercase tracking-wider w-16">BOBOT</th>
                                        <th class="p-2 sm:p-2.5 text-center font-bold uppercase tracking-wider w-20 rounded-r-lg">NILAI</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-100">
                                    <template x-for="cat in currentCategories" :key="cat.id">
                                        <tr class="hover:bg-stone-50/60 transition-colors">
                                            <td class="p-2 sm:p-2.5 text-stone-800 font-semibold uppercase" x-text="cat.tab_name"></td>
                                            <td class="p-2 sm:p-2.5 text-center font-mono text-stone-500 font-medium" x-text="cat.weight + ' %'"></td>
                                            <td class="p-2 sm:p-2.5 text-center font-mono font-bold text-stone-900 tabular-nums"
                                                x-text="formatScore(categoryScores[cat.id])"></td>
                                        </tr>
                                    </template>
                                </tbody>
                                <tfoot>
                                    <template x-if="hasBidang2 && activeBidangScope === 'all'">
                                        <tr class="font-bold bg-stone-50 border-t-2 border-stone-200 text-stone-700 text-xs">
                                            <td class="p-2 sm:p-2.5 uppercase text-[#065F46]">SUBTOTAL 60%: KEP. KWARNAS 179/2013</td>
                                            <td class="p-2 sm:p-2.5 text-center font-mono">60.00%</td>
                                            <td class="p-2 sm:p-2.5 text-center font-mono font-bold text-[#065F46] tabular-nums"
                                                x-text="formatScore(totalScoreBidang1)"></td>
                                        </tr>
                                    </template>
                                    <template x-if="hasBidang2 && activeBidangScope === 'all'">
                                        <tr class="font-bold bg-stone-50 border-t border-stone-200 text-stone-700 text-xs">
                                            <td class="p-2 sm:p-2.5 uppercase text-[#9D6638]">SUBTOTAL 40%: PETIK PH2530</td>
                                            <td class="p-2 sm:p-2.5 text-center font-mono">40.00%</td>
                                            <td class="p-2 sm:p-2.5 text-center font-mono font-bold text-[#9D6638] tabular-nums"
                                                x-text="formatScore(totalScoreBidang2)"></td>
                                        </tr>
                                    </template>
                                    <template x-if="hasBidang2 && activeBidangScope !== 'all'">
                                        <tr class="font-bold bg-stone-100 border-t-2 border-stone-200">
                                            <td class="p-2 sm:p-2.5 text-stone-900 uppercase" x-text="'SUBTOTAL ' + (activeBidangScope === 'bidang_1' ? '60%: KEP. KWARNAS 179/2013' : '40%: PETIK PH2530')"></td>
                                            <td class="p-2 sm:p-2.5 text-center font-mono text-stone-600" x-text="activeBidangScope === 'bidang_1' ? '60.00%' : '40.00%'"></td>
                                            <td class="p-2 sm:p-2.5 text-center font-mono font-extrabold text-xs sm:text-sm tabular-nums"
                                                :class="activeBidangScope === 'bidang_1' ? 'text-[#065F46]' : 'text-[#9D6638]'"
                                                x-text="formatScore(activeBidangScope === 'bidang_1' ? totalScoreBidang1 : totalScoreBidang2)"></td>
                                        </tr>
                                    </template>
                                    <tr class="font-black bg-stone-200/70 border-t border-stone-300">
                                        <td class="p-2 sm:p-2.5 text-stone-900 uppercase" x-text="hasBidang2 ? (activeBidangScope === 'all' ? 'TOTAL AKUMULASI (100%)' : (activeBidangScope === 'bidang_1' ? 'TOTAL KEP. KWARNAS (60%)' : 'TOTAL PETIK (40%)')) : 'TOTAL AKUMULASI NILAI'"></td>
                                        <td class="p-2 sm:p-2.5 text-center font-mono text-stone-800" x-text="formatScore(activeBidangScope === 'bidang_1' ? 60 : (activeBidangScope === 'bidang_2' ? 40 : totalMaxWeight)) + '%'"></td>
                                        <td class="p-2 sm:p-2.5 text-center font-mono font-black text-sm tabular-nums text-sauran-green"
                                            x-text="formatScore(activeBidangScope === 'bidang_1' ? totalScoreBidang1 : (activeBidangScope === 'bidang_2' ? totalScoreBidang2 : totalScore))"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <section class="bg-white p-4 sm:p-5 lg:p-6 rounded-2xl border border-stone-200 shadow-xs mb-6 sm:mb-8 screen-only" id="aspekSection">
                <div class="mb-4 sm:mb-5 pb-3 sm:pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider font-mono text-white"
                                  :class="activeBidangScope === 'bidang_1' ? 'bg-[#065F46]' : (activeBidangScope === 'bidang_2' ? 'bg-[#9D6638]' : 'bg-sauran-green')"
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
                        if (!el) return;
                        this.canScrollLeft = el.scrollLeft > 6;
                        this.canScrollRight = el.scrollLeft < (el.scrollWidth - el.clientWidth - 6);
                    },
                    scrollTabs(direction) {
                        const el = this.$refs.tabScroll;
                        if (!el) return;
                        const amount = direction === 'left' ? -260 : 260;
                        el.scrollBy({ left: amount, behavior: 'smooth' });
                    }
                }" x-init="
                    $nextTick(() => checkScroll());
                    window.addEventListener('resize', () => checkScroll());
                    $watch('activeBidangScope', () => {
                        $nextTick(() => {
                            checkScroll();
                            const activeEl = $refs.tabScroll?.querySelector('[data-active=\'true\']');
                            activeEl?.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                        });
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
                            title="Geser kategori ke kiri"
                            aria-label="Geser kategori ke kiri">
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
                                    @click="setActiveTab(cat.id); $el.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' }); $nextTick(() => checkScroll())"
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
                            title="Geser kategori ke kanan"
                            aria-label="Geser kategori ke kanan">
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
            <!-- Footer -->
            <footer class="py-5 sm:py-6 text-center text-xs text-stone-500 no-print screen-only border-t border-stone-300/60 mt-8 sm:mt-12">
                <div class="font-medium text-stone-600">Bidang Komunikasi, Media dan Teknologi Informasi.</div>
                <div>Kwartir Cabang Gerakan Pramuka Kabupaten Bogor &copy; {{ date('Y') }}</div>
            </footer>

        </div>
