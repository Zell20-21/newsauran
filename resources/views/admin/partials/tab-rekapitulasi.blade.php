{{-- ========================================================================= --}}
{{-- TAB 5: REKAPITULASI NILAI & PERINGKAT 40 KWARRAN --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'rekapitulasi'" x-cloak class="space-y-4">

    {{-- Section Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-stone-700">Top 3 Kwarran Tergiat & Analisis Radar Profil Kwarran</h3>
            <p class="text-xs text-stone-500">Peringkat teratas akumulasi nilai evaluasi mandiri & verifikasi asesor se-Kabupaten Bogor</p>
        </div>
    </div>

    {{-- Top 3 Kwarran Tergiat (Podium Cards Interaktif yang Bisa Diklik) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 sm:gap-4 items-stretch">
        
        {{-- #2 Tergiat Madya (Card Interaktif) --}}
        <div class="bg-[#FFFDF9] p-4 sm:p-5 rounded-2xl border border-[#DFCEB7] hover:border-[#9D6638] hover:bg-[#F5ECE1] shadow-2xs hover:shadow-xs flex flex-col justify-between order-2 md:order-1 cursor-pointer hover:-translate-y-0.5 transition-all duration-200 group"
             @click="switchKwarran('{{ addslashes($top3['rank2']['name'] ?? 'Kwarran Babakan Madang') }}')"
             title="Klik untuk memilih ranting ini">
            <div>
                <div class="flex items-center justify-between text-xs font-bold text-stone-500 mb-2">
                    <span class="px-2.5 py-0.5 rounded-md bg-[#EFE5D6] text-[#5A3820] font-mono text-[11px]">{{ $top3['rank2']['title'] ?? '#2 MADYA' }}</span>
                    <span class="text-xs text-stone-500">{{ $top3['rank2']['wilayah'] ?? 'Wilayah V' }}</span>
                </div>
                <h4 class="text-base sm:text-lg font-black text-stone-900 tracking-tight group-hover:text-[#844F24] transition-colors">{{ $top3['rank2']['name'] ?? 'Kwarran Babakan Madang' }}</h4>
                <p class="text-xs text-stone-500 mt-1">{{ $top3['rank2']['gudep_info'] ?? 'Gudep Terakreditasi: 38 Sekolah' }}</p>
            </div>
            <div class="mt-4 pt-3 border-t border-[#EAE0D2] flex items-baseline justify-between">
                <span class="text-2xl font-black font-mono tabular-nums text-stone-900">{{ $top3['rank2']['score'] ?? '75.25' }} <span class="text-xs font-normal text-stone-500">Poin</span></span>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-full font-bold bg-[#E2F0D9] text-[#2D6A2E] text-xs">{{ $top3['rank2']['predikat'] ?? 'Tergiat Madya (A)' }}</span>
                    <span class="text-xs text-[#844F24] font-bold group-hover:translate-x-0.5 transition-transform" aria-hidden="true">&rarr;</span>
                </div>
            </div>
        </div>

        {{-- #1 Tergiat Utama (Featured Podium Card Interaktif) --}}
        <div class="bg-[#9D6638] text-white p-4 sm:p-5 rounded-2xl border-2 border-amber-300 shadow-xs hover:shadow flex flex-col justify-between order-1 md:order-2 cursor-pointer hover:bg-[#865127] hover:-translate-y-0.5 transition-all duration-200 group"
             @click="switchKwarran('{{ addslashes($top3['rank1']['name'] ?? 'Kwarran Rumpin') }}')"
             title="Klik untuk memilih ranting ini">
            <div>
                <div class="flex items-center justify-between text-xs font-black text-amber-200 mb-2">
                    <span class="flex items-center gap-1.5 text-xs">
                        <svg class="w-4 h-4 text-amber-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span>{{ $top3['rank1']['title'] ?? 'TERGIAT UTAMA' }}</span>
                    </span>
                    <span class="px-2 py-0.5 rounded-full bg-white/20 text-white text-[10px] font-bold">{{ $top3['rank1']['wilayah'] ?? 'Wilayah I' }}</span>
                </div>
                <h4 class="text-lg sm:text-xl font-black text-white tracking-tight">{{ $top3['rank1']['name'] ?? 'Kwarran Rumpin' }}</h4>
                <p class="text-xs text-[#FFD8B3] mt-1">{{ $top3['rank1']['gudep_info'] ?? 'Piala Bergilir Ka Kwarcab • 42 Gudep' }}</p>
            </div>
            <div class="mt-4 pt-3 border-t border-white/20 flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-black font-mono tabular-nums text-white">{{ $top3['rank1']['score'] ?? '84.70' }} <span class="text-xs font-normal text-[#FFD8B3]">Poin</span></span>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-full font-black bg-emerald-400 text-stone-900 text-xs">{{ $top3['rank1']['predikat'] ?? 'Tergiat Utama (A)' }}</span>
                    <span class="text-xs text-amber-200 font-bold group-hover:translate-x-0.5 transition-transform" aria-hidden="true">&rarr;</span>
                </div>
            </div>
        </div>

        {{-- #3 Tergiat Pratama (Card Interaktif) --}}
        <div class="bg-[#FFFDF9] p-4 sm:p-5 rounded-2xl border border-[#DFCEB7] hover:border-[#9D6638] hover:bg-[#F5ECE1] shadow-2xs hover:shadow-xs flex flex-col justify-between order-3 cursor-pointer hover:-translate-y-0.5 transition-all duration-200 group"
             @click="switchKwarran('{{ addslashes($top3['rank3']['name'] ?? 'Kwarran Ciawi') }}')"
             title="Klik untuk memilih ranting ini">
            <div>
                <div class="flex items-center justify-between text-xs font-bold text-stone-500 mb-2">
                    <span class="px-2.5 py-0.5 rounded-md bg-[#EFE5D6] text-[#5A3820] font-mono text-[11px]">{{ $top3['rank3']['title'] ?? '#3 PRATAMA' }}</span>
                    <span class="text-xs text-stone-500">{{ $top3['rank3']['wilayah'] ?? 'Wilayah III' }}</span>
                </div>
                <h4 class="text-base sm:text-lg font-black text-stone-900 tracking-tight group-hover:text-[#844F24] transition-colors">{{ $top3['rank3']['name'] ?? 'Kwarran Ciawi' }}</h4>
                <p class="text-xs text-stone-500 mt-1">{{ $top3['rank3']['gudep_info'] ?? 'Gudep Terakreditasi: 35 Sekolah' }}</p>
            </div>
            <div class="mt-4 pt-3 border-t border-[#EAE0D2] flex items-baseline justify-between">
                <span class="text-2xl font-black font-mono tabular-nums text-stone-900">{{ $top3['rank3']['score'] ?? '71.70' }} <span class="text-xs font-normal text-stone-500">Poin</span></span>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-full font-bold bg-[#E2F0D9] text-[#2D6A2E] text-xs">{{ $top3['rank3']['predikat'] ?? 'Tergiat Pratama (A)' }}</span>
                    <span class="text-xs text-[#844F24] font-bold group-hover:translate-x-0.5 transition-transform" aria-hidden="true">&rarr;</span>
                </div>
            </div>
        </div>

    </div>

    {{-- Rekapitulasi Leaderboard Table (Card Statis Gabisa Diklik) --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
        <div class="p-4 bg-stone-50 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2">
                <span class="font-black text-stone-900 uppercase tracking-tight">Matriks Perolehan Skor & Predikat Kwartir Ranting</span>
                <span class="px-2 py-0.5 rounded-md bg-[#844F24] text-white font-bold text-[10px] font-mono">Tahun {{ $assessmentYear }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative w-48 sm:w-60">
                    <input type="text" 
                           x-model="rekapSearch"
                           placeholder="Cari nama Kwarran..." 
                           class="w-full pl-3 pr-8 py-1.5 bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:border-[#9D6638] focus:ring-1 focus:ring-[#9D6638]">
                </div>
                <button type="button" 
                        @click="exportCsv()" 
                        class="min-h-11 px-3.5 py-1.5 rounded-xl bg-[#EDE3D3] hover:bg-[#E2D5C3] text-[#4A2F1A] font-bold text-xs transition-all border border-[#D5C2AA] flex items-center gap-1.5 cursor-pointer shadow-2xs active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-[#844F24]"
                        title="Unduh seluruh data 40 Kwarran dalam format CSV">
                    <svg class="w-4 h-4 text-[#5A3820]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Unduh CSV</span>
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#7D491F] text-white font-bold sticky top-0 z-10">
                    <tr>
                        <th class="px-4 py-3 w-14 text-center font-mono">RANK</th>
                        <th class="px-4 py-3">KWARTIR RANTING</th>
                        <th class="px-4 py-3">WILAYAH</th>
                        <th class="px-4 py-3 text-right font-mono">ORGANISASI (10%)</th>
                        <th class="px-4 py-3 text-right font-mono">KEU-ADM (10%)</th>
                        <th class="px-4 py-3 text-right font-mono">HUMAS (10%)</th>
                        <th class="px-4 py-3 text-right font-mono">PRAMUKA (15%)</th>
                        <th class="px-4 py-3 text-right font-mono">DIKLAT (15%)</th>
                        <th class="px-4 py-3 text-right font-mono">PETIK (40%)</th>
                        <th class="px-4 py-3 text-right font-mono">SKOR TOTAL</th>
                        <th class="px-4 py-3 text-center">PREDIKAT</th>
                        <th class="px-4 py-3 text-center w-20">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    <template x-for="item in filteredLeaderboard" :key="item.name">
                        <tr class="hover:bg-stone-50/80 transition-[background-color]"
                            :class="String(activeKwarran.name) === String(item.name) ? 'bg-[#E2F0D9]/30' : ''">
                            <td class="px-4 py-3 text-center">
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
                            <td class="px-4 py-3">
                                <div class="font-bold text-stone-900" x-text="item.name"></div>
                                <div class="text-[11px] text-stone-500" x-text="item.gudep_info"></div>
                            </td>
                            <td class="px-4 py-3 text-stone-600" x-text="item.wilayah"></td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums text-stone-800" x-text="Number(item.scores?.organisasi ?? item.organisasi ?? 0).toFixed(2)"></td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums text-stone-800" x-text="Number(item.scores?.keuangan ?? item.keuangan ?? 0).toFixed(2)"></td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums text-stone-800" x-text="Number(item.scores?.humas ?? item.humas ?? 0).toFixed(2)"></td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums text-stone-800" x-text="Number(item.scores?.pramuka ?? item.pramuka ?? 0).toFixed(2)"></td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums text-stone-800" x-text="Number(item.scores?.diklat ?? item.diklat ?? 0).toFixed(2)"></td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums text-[#065F46]" x-text="Number(item.scores?.subtotal_bidang_2 ?? item.subtotal_bidang_2 ?? 0).toFixed(2)"></td>
                            <td class="px-4 py-3 text-right font-black font-mono tabular-nums text-[#065F46] text-sm" x-text="Number(item.scores?.total ?? item.skor_total ?? 0).toFixed(2)"></td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border" :class="item.badge_class" x-text="item.predikat"></span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button type="button" 
                                        @click="switchKwarran(item.name, 'input_eviden')"
                                        class="p-2 rounded-xl bg-[#EDE3D3] hover:bg-[#844F24] hover:text-white text-[#4A2F1A] border border-[#D5C2AA] transition-all cursor-pointer min-h-11 min-w-11 inline-flex items-center justify-center shadow-2xs active:scale-95 focus-visible:outline-2 focus-visible:outline-[#844F24]"
                                        title="Buka Lembar Eviden Ranting Ini">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

</section>
