{{-- ========================================================================= --}}
{{-- TAB 4: REKAPITULASI NILAI & PERINGKAT 40 KWARRAN --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'rekapitulasi'" x-cloak class="space-y-4">

    {{-- Ringkasan Agregat 40 Kwarran (Ringkas, Tanpa Teks Berulang) --}}
    <dl class="bg-white rounded-2xl border border-stone-200 grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-stone-200 overflow-hidden">
        <div class="px-4 py-3.5 flex flex-col gap-0.5">
            <dt class="text-xs font-medium text-stone-500">Kwarran Bernilai</dt>
            <dd class="flex items-baseline gap-1">
                <span class="text-lg font-black font-mono tabular-nums text-stone-900" x-text="rekapSummary.assessedCount">0</span>
                <span class="text-xs text-stone-500 font-mono tabular-nums" x-text="'/ ' + rekapSummary.total"></span>
            </dd>
        </div>

        <div class="px-4 py-3.5 flex flex-col gap-0.5">
            <dt class="text-xs font-medium text-stone-500">Verifikasi Tuntas</dt>
            <dd class="flex items-baseline gap-1">
                <span class="text-lg font-black font-mono tabular-nums text-sage" x-text="rekapSummary.verifiedCompleteCount">0</span>
                <span class="text-xs text-stone-500 font-mono tabular-nums" x-text="'/ ' + rekapSummary.total"></span>
            </dd>
        </div>

        <div class="px-4 py-3.5 flex flex-col gap-0.5">
            <dt class="text-xs font-medium text-stone-500">Rata-rata Kwarcab</dt>
            <dd class="flex items-baseline gap-1">
                <span class="text-lg font-black font-mono tabular-nums text-stone-900" x-text="Number(rekapSummary.averageScore || 0).toFixed(2)">0.00</span>
                <span class="text-xs text-stone-500">Poin</span>
            </dd>
        </div>

        <div class="px-4 py-3.5 flex flex-col gap-0.5 bg-alabaster/70">
            <dt class="text-xs font-medium text-stone-500">Peringkat #1</dt>
            <template x-if="rekapSummary.topEntry">
                <button type="button"
                        @click="openKwarranProfileFromRekap(rekapSummary.topEntry.name)"
                        class="text-left group cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage rounded-md min-w-0">
                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-sm font-black text-stone-900 group-hover:text-sage transition-colors truncate"
                              x-text="rekapSummary.topEntry.name"></span>
                        <span class="text-xs font-mono tabular-nums text-sage font-bold shrink-0"
                              x-text="Number(rekapSummary.topEntry.scores?.total ?? rekapSummary.topEntry.skor_total ?? 0).toFixed(2)"></span>
                    </div>
                </button>
            </template>
            <template x-if="!rekapSummary.topEntry">
                <dd class="text-xs text-stone-500">-</dd>
            </template>
        </div>
    </dl>

    {{-- Matriks Leaderboard 40 Kwarran --}}
    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden cursor-default">
        <div class="p-4 bg-stone-50 border-b border-stone-200 flex flex-col gap-3 text-xs">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="flex flex-wrap items-baseline gap-2.5">
                    <h4 class="font-bold text-stone-900 text-sm">Matriks Perolehan Skor</h4>
                    <span x-show="rekapLastUpdated"
                          x-cloak
                          class="text-[11px] text-stone-500 whitespace-nowrap"
                          x-text="'Diperbarui ' + rekapLastUpdated"></span>
                </div>

                {{-- Sinkronisasi Periode & Basis Nilai dua arah dengan Dashboard --}}
                <div class="flex flex-wrap items-center gap-2">
                    <select id="rekapPeriodSelect"
                            aria-label="Pilih Periode"
                            :value="dashboardPeriod"
                            @change="setDashboardPeriod($event.target.value)"
                            class="text-xs font-bold bg-white text-stone-900 border border-stone-300 rounded-xl px-3 py-1.5 min-h-10 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-sage cursor-pointer">
                        <template x-for="p in dashboardPeriods" :key="p.id_periode">
                            <option :value="p.th_periode"
                                    :selected="p.th_periode === dashboardPeriod"
                                    x-text="p.th_periode + (p.is_active ? ' (Aktif)' : '')"></option>
                        </template>
                    </select>

                    <div class="inline-flex rounded-xl border border-stone-300 bg-white p-0.5 shadow-2xs" role="group" aria-label="Basis Nilai Rekapitulasi">
                        <button type="button"
                                @click="setDashboardScoreType('verifikasi')"
                                :aria-pressed="dashboardScoreType === 'verifikasi'"
                                :class="dashboardScoreType === 'verifikasi' ? 'bg-sage text-white font-bold shadow-2xs' : 'text-stone-700 hover:text-stone-900'"
                                class="px-3 py-1.5 rounded-lg text-xs transition-colors cursor-pointer min-h-9 whitespace-nowrap">
                            Nilai Akhir
                        </button>
                        <button type="button"
                                @click="setDashboardScoreType('mandiri')"
                                :aria-pressed="dashboardScoreType === 'mandiri'"
                                :class="dashboardScoreType === 'mandiri' ? 'bg-taupe text-stone-900 font-bold shadow-2xs' : 'text-stone-700 hover:text-stone-900'"
                                class="px-3 py-1.5 rounded-lg text-xs transition-colors cursor-pointer min-h-9 whitespace-nowrap">
                            Nilai Mandiri
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2.5 pt-2.5 border-t border-stone-200/80">
                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative w-56 sm:w-64">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               x-model="rekapSearch"
                               aria-label="Cari nama Kwarran, wilayah, atau predikat"
                               placeholder="Cari Kwarran..."
                               class="w-full pl-9 pr-8 py-2 bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 min-h-10 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                        <button type="button"
                                x-show="rekapSearch"
                                x-cloak
                                @click="rekapSearch = ''"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 p-1 cursor-pointer"
                                aria-label="Hapus pencarian Kwarran">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <select x-model="rekapWilayahFilter"
                            aria-label="Filter berdasarkan wilayah"
                            class="min-h-10 px-3 py-2 bg-white border border-stone-300 rounded-xl text-xs font-semibold text-stone-800 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage cursor-pointer">
                        <option value="all">Semua Wilayah</option>
                        <template x-for="w in rekapWilayahOptions" :key="w">
                            <option :value="w" x-text="formatShortWilayah(w)"></option>
                        </template>
                    </select>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button"
                            @click="refreshLeaderboard(true)"
                            :disabled="isRefreshingRekap || isDashboardLoading"
                            :aria-busy="(isRefreshingRekap || isDashboardLoading) ? 'true' : 'false'"
                            class="min-h-10 px-3.5 py-2 rounded-xl bg-white hover:bg-stone-100 disabled:opacity-60 text-stone-700 font-semibold text-xs transition-colors border border-stone-300 inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage"
                            title="Ambil pembaruan skor terbaru dari server">
                        <svg class="w-4 h-4 text-sage"
                             :class="(isRefreshingRekap || isDashboardLoading) ? 'animate-spin' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span x-text="(isRefreshingRekap || isDashboardLoading) ? 'Menyegarkan...' : 'Segarkan'"></span>
                    </button>

                    <button type="button"
                            @click="exportCsv()"
                            class="min-h-10 px-3.5 py-2 rounded-xl bg-sand hover:bg-taupe text-stone-900 font-bold text-xs transition-colors border border-taupe inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage"
                            title="Unduh data Kwarran tampil dalam format CSV">
                        <svg class="w-4 h-4 text-stone-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Unduh CSV</span>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="rekapRefreshError"
             x-cloak
             role="alert"
             class="px-4 py-2.5 bg-rose-50 border-b border-rose-200 flex items-center justify-between gap-3 text-xs text-rose-800">
            <span x-text="rekapRefreshError"></span>
            <button type="button"
                    @click="refreshLeaderboard(true)"
                    class="font-bold text-rose-900 underline hover:no-underline cursor-pointer whitespace-nowrap">
                Coba Lagi
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-sage text-white font-bold sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-3.5 py-3 w-14 text-center font-mono whitespace-nowrap">RANK</th>
                        <th scope="col" class="px-3.5 py-3 min-w-[180px]">KWARTIR RANTING</th>
                        <th scope="col" class="px-3.5 py-3 whitespace-nowrap">WILAYAH</th>
                        <th scope="col" class="px-3.5 py-3 text-right font-mono whitespace-nowrap">VERIFIKASI</th>
                        <th scope="col" class="px-3.5 py-3 text-right font-mono whitespace-nowrap">KWARNAS (60%)</th>
                        <th scope="col" class="px-3.5 py-3 text-right font-mono whitespace-nowrap">PETIK (40%)</th>
                        <th scope="col" class="px-3.5 py-3 text-right font-mono whitespace-nowrap">SKOR TOTAL</th>
                        <th scope="col" class="px-3.5 py-3 text-center whitespace-nowrap">PREDIKAT</th>
                        <th scope="col" class="px-3.5 py-3 text-center w-24 whitespace-nowrap">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    <template x-for="item in filteredLeaderboard" :key="item.name">
                        <tr class="hover:bg-stone-50/90 transition-colors"
                            :class="!dashboardIsKwarcab && String(dashboardActiveProfile.name) === String(item.name) ? 'bg-sand/50' : ''">
                            <td class="px-3.5 py-3 text-center align-middle">
                                <span class="w-6 h-6 rounded-md inline-flex items-center justify-center font-black font-mono text-xs border"
                                      :class="item.rank === 1
                                          ? 'bg-amber-300 text-amber-950 border-amber-400'
                                          : (item.rank === 2
                                              ? 'bg-stone-200 text-stone-800 border-stone-300'
                                              : (item.rank === 3
                                                  ? 'bg-amber-100 text-amber-800 border-amber-200'
                                                  : 'bg-stone-100 text-stone-600 border-stone-200'))"
                                      x-text="item.rank"></span>
                            </td>
                            <td class="px-3.5 py-3 align-middle">
                                <button type="button"
                                        @click="openKwarranProfileFromRekap(item.name)"
                                        class="font-bold text-stone-900 hover:text-sage text-left whitespace-nowrap cursor-pointer transition-colors"
                                        title="Buka profil Kwarran di Dashboard Evaluasi"
                                        x-text="item.name"></button>
                            </td>
                            <td class="px-3.5 py-3 text-stone-600 whitespace-nowrap align-middle"
                                :title="item.wilayah"
                                x-text="formatShortWilayah(item.wilayah)"></td>
                            <td class="px-3.5 py-3 text-right font-mono tabular-nums text-stone-700 whitespace-nowrap align-middle"
                                x-text="(item.verifikasi?.sah ?? 0) + '/' + (item.progress?.total ?? item.progress_total ?? 165)"></td>
                            <td class="px-3.5 py-3 text-right font-mono tabular-nums text-stone-800 whitespace-nowrap align-middle"
                                x-text="Number(item.scores?.subtotal_bidang_1 ?? item.subtotal_bidang_1 ?? 0).toFixed(2)"></td>
                            <td class="px-3.5 py-3 text-right font-mono tabular-nums text-sage whitespace-nowrap align-middle"
                                x-text="Number(item.scores?.subtotal_bidang_2 ?? item.subtotal_bidang_2 ?? 0).toFixed(2)"></td>
                            <td class="px-3.5 py-3 text-right font-black font-mono tabular-nums text-sm whitespace-nowrap align-middle"
                                :class="dashboardScoreType === 'mandiri' ? 'text-stone-900' : 'text-sage'"
                                x-text="Number(item.scores?.total ?? item.skor_total ?? 0).toFixed(2)"></td>
                            <td class="px-3.5 py-3 text-center whitespace-nowrap align-middle">
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-[11px] font-bold border"
                                      :class="item.badge_class"
                                      x-text="item.rank > 10 && Number(item.scores?.total ?? item.skor_total ?? 0) > 0 ? '—' : (item.predikat_short || item.predikat)"></span>
                            </td>
                            <td class="px-3.5 py-3 text-center align-middle">
                                <button type="button"
                                        @click="switchKwarran(item.name, 'verifikasi')"
                                        :aria-label="'Buka lembar verifikasi ' + item.name"
                                        class="px-3 py-1.5 rounded-lg bg-sand hover:bg-sage hover:text-white text-stone-900 border border-taupe text-[11px] font-bold transition-colors cursor-pointer whitespace-nowrap min-h-9 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage"
                                        title="Buka Lembar Verifikasi Ranting Ini">
                                    Verifikasi
                                </button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredLeaderboard.length === 0">
                        <td colspan="9" class="px-4 py-8 text-center text-xs text-stone-500">
                            <span>Tidak ada kwartir ranting yang cocok dengan filter pencarian.</span>
                            <button type="button"
                                    @click="rekapSearch = ''; rekapWilayahFilter = 'all'"
                                    class="ml-2 font-bold text-sage hover:underline cursor-pointer">
                                Reset Filter
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</section>
