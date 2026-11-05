        <div x-show="currentView === 'dashboard'" x-cloak class="space-y-6 no-print screen-only">
            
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
