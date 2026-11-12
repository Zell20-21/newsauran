{{-- ========================================================================= --}}
{{-- TAB 4: REKAPITULASI NILAI & PERINGKAT 40 KWARRAN --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'rekapitulasi'" x-cloak class="space-y-4">

    {{-- Peringkat Teratas 1-3 dalam Strip Datar (Anti-Card-Soup) --}}
    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
        <div class="px-4 py-3 bg-stone-50 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
            <h3 class="text-sm font-bold text-stone-900">Peringkat Teratas Kwartir Ranting</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-stone-200">
            <template x-for="entry in top3Entries" :key="entry.name">
                <button type="button"
                        @click="switchKwarran(entry.name)"
                        class="w-full text-left p-4 sm:p-5 flex flex-col justify-between gap-3 transition-colors cursor-pointer group focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-[#844F24]"
                        :class="entry.rank === 1 ? 'bg-[#FFFDF9] hover:bg-[#F5ECE1]/70' : 'bg-white hover:bg-stone-50'"
                        :title="'Pilih ' + entry.name">
                    <div class="space-y-1.5 min-w-0">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="px-2 py-0.5 rounded-md font-mono font-bold text-[11px] border"
                                  :class="entry.rank === 1
                                      ? 'bg-[#844F24] text-white border-[#6D3F1B]'
                                      : (entry.rank === 2
                                          ? 'bg-stone-200 text-stone-800 border-stone-300'
                                          : 'bg-[#EFE5D6] text-[#5A3820] border-[#DFCEB7]')"
                                  x-text="'#' + entry.rank"></span>
                            <span class="text-stone-500 font-medium whitespace-nowrap"
                                  :title="entry.wilayah"
                                  x-text="formatShortWilayah(entry.wilayah)"></span>
                        </div>
                        <h4 class="text-base font-bold text-stone-900 tracking-tight group-hover:text-[#844F24] transition-colors truncate"
                            x-text="entry.name"></h4>
                        <p class="text-xs text-stone-500 truncate" x-text="entry.gudep_info || '-'"></p>
                    </div>

                    <div class="pt-3 border-t border-stone-200/80 flex items-baseline justify-between gap-2">
                        <span class="text-xl font-black font-mono tabular-nums text-stone-900">
                            <span x-text="Number(entry.scores?.total ?? entry.skor_total ?? 0).toFixed(2)"></span>
                            <span class="text-xs font-normal text-stone-500">Poin</span>
                        </span>
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#065F46] whitespace-nowrap">
                            <span x-text="entry.predikat || 'Belum Dinilai'"></span>
                            <span class="text-[#844F24] group-hover:translate-x-0.5 transition-transform" aria-hidden="true">&rarr;</span>
                        </span>
                    </div>
                </button>
            </template>
            <div x-show="top3Entries.length === 0" class="col-span-full p-6 text-center text-xs text-stone-500">
                Data peringkat belum tersedia.
            </div>
        </div>
    </div>

    {{-- Matriks Leaderboard 40 Kwarran --}}
    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden cursor-default">
        <div class="p-4 bg-stone-50 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex flex-wrap items-center gap-2">
                <h4 class="font-bold text-stone-900 text-sm">Matriks Perolehan Skor &amp; Predikat Kwartir Ranting</h4>
                <span class="px-2 py-0.5 rounded-md bg-[#844F24] text-white font-bold text-[11px] font-mono whitespace-nowrap">Tahun {{ $assessmentYear }}</span>
                <span x-show="rekapLastUpdated"
                      x-cloak
                      class="text-[11px] text-stone-500 whitespace-nowrap"
                      x-text="'Diperbarui ' + rekapLastUpdated"></span>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative w-56 sm:w-64">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text"
                           x-model="rekapSearch"
                           aria-label="Cari nama Kwarran, wilayah, atau predikat"
                           placeholder="Cari nama Kwarran..."
                           class="w-full pl-9 pr-8 py-2 bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 min-h-11 focus:outline-none focus:border-[#9D6638] focus:ring-1 focus:ring-[#9D6638]">
                    <button type="button"
                            x-show="rekapSearch"
                            x-cloak
                            @click="rekapSearch = ''"
                            class="absolute right-2 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 p-1 cursor-pointer"
                            aria-label="Hapus pencarian Kwarran">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <button type="button"
                        @click="refreshLeaderboard(true)"
                        :disabled="isRefreshingRekap"
                        :aria-busy="isRefreshingRekap ? 'true' : 'false'"
                        class="min-h-11 px-3.5 py-2 rounded-xl bg-white hover:bg-stone-100 disabled:opacity-60 text-stone-700 font-semibold text-xs transition-colors border border-stone-300 inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#844F24]"
                        title="Ambil pembaruan skor terbaru dari server">
                    <svg class="w-4 h-4 text-[#844F24]"
                         :class="isRefreshingRekap ? 'animate-spin' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span x-text="isRefreshingRekap ? 'Menyegarkan...' : 'Segarkan'"></span>
                </button>

                <button type="button"
                        @click="exportCsv()"
                        class="min-h-11 px-3.5 py-2 rounded-xl bg-[#EDE3D3] hover:bg-[#E2D5C3] text-[#4A2F1A] font-bold text-xs transition-colors border border-[#D5C2AA] inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#844F24]"
                        title="Unduh seluruh data 40 Kwarran dalam format CSV">
                    <svg class="w-4 h-4 text-[#5A3820]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Unduh CSV</span>
                </button>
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
                <thead class="bg-[#7D491F] text-white font-bold sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-3.5 py-3 w-14 text-center font-mono whitespace-nowrap">RANK</th>
                        <th scope="col" class="px-3.5 py-3 min-w-[200px]">KWARTIR RANTING</th>
                        <th scope="col" class="px-3.5 py-3 whitespace-nowrap">WILAYAH</th>
                        <th scope="col" class="px-3.5 py-3 text-right font-mono whitespace-nowrap">KWARNAS (60%)</th>
                        <th scope="col" class="px-3.5 py-3 text-right font-mono whitespace-nowrap">PETIK (40%)</th>
                        <th scope="col" class="px-3.5 py-3 text-right font-mono whitespace-nowrap">SKOR TOTAL</th>
                        <th scope="col" class="px-3.5 py-3 text-center whitespace-nowrap">PREDIKAT</th>
                        <th scope="col" class="px-3.5 py-3 text-center w-16 whitespace-nowrap">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    <template x-for="item in filteredLeaderboard" :key="item.name">
                        <tr class="hover:bg-stone-50/90 transition-colors"
                            :class="String(activeKwarran.name) === String(item.name) ? 'bg-[#E2F0D9]/35' : ''">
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
                                <div class="font-bold text-stone-900 whitespace-nowrap" x-text="item.name"></div>
                                <div class="text-[11px] text-stone-500 truncate max-w-[240px]"
                                     :title="item.gudep_info"
                                     x-text="item.gudep_info"></div>
                            </td>
                            <td class="px-3.5 py-3 text-stone-600 whitespace-nowrap align-middle"
                                :title="item.wilayah"
                                x-text="formatShortWilayah(item.wilayah)"></td>
                            <td class="px-3.5 py-3 text-right font-mono tabular-nums text-stone-800 whitespace-nowrap align-middle" x-text="Number(item.scores?.subtotal_bidang_1 ?? item.subtotal_bidang_1 ?? 0).toFixed(2)"></td>
                            <td class="px-3.5 py-3 text-right font-mono tabular-nums text-[#065F46] whitespace-nowrap align-middle" x-text="Number(item.scores?.subtotal_bidang_2 ?? item.subtotal_bidang_2 ?? 0).toFixed(2)"></td>
                            <td class="px-3.5 py-3 text-right font-black font-mono tabular-nums text-[#065F46] text-sm whitespace-nowrap align-middle" x-text="Number(item.scores?.total ?? item.skor_total ?? 0).toFixed(2)"></td>
                            <td class="px-3.5 py-3 text-center whitespace-nowrap align-middle">
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-[11px] font-bold border"
                                      :class="item.badge_class"
                                      x-text="item.predikat"></span>
                            </td>
                            <td class="px-3.5 py-3 text-center align-middle">
                                <button type="button"
                                        @click="switchKwarran(item.name, 'verifikasi')"
                                        :aria-label="'Buka lembar verifikasi ' + item.name"
                                        class="p-2 rounded-xl bg-[#EDE3D3] hover:bg-[#844F24] hover:text-white text-[#4A2F1A] border border-[#D5C2AA] transition-colors cursor-pointer min-h-11 min-w-11 inline-flex items-center justify-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#844F24]"
                                        title="Buka Lembar Verifikasi Ranting Ini">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredLeaderboard.length === 0">
                        <td colspan="8" class="px-4 py-8 text-center text-xs text-stone-500">
                            <span>Tidak ada kwartir ranting yang cocok dengan pencarian.</span>
                            <button type="button"
                                    @click="rekapSearch = ''"
                                    class="ml-2 font-bold text-[#844F24] hover:underline cursor-pointer">
                                Tampilkan Semua
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</section>
