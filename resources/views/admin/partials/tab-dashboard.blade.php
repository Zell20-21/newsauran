{{-- ========================================================================= --}}
{{-- TAB 1: DASHBOARD EVALUASI (Interactive Bar & Radar Chart) --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'dashboard'" x-cloak class="space-y-4">

    {{-- 2-Column Visuals Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        
        {{-- Left: Bar List of 40 Kwarrans (Card Statis Pembungkus) --}}
        <div class="lg:col-span-7 bg-white p-4 sm:p-5 rounded-2xl border border-stone-200 shadow-2xs cursor-default flex flex-col">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3 pb-3 border-b border-stone-200">
                <div>
                    <h3 class="text-sm font-black text-stone-900 uppercase tracking-tight">NILAI KWARTIR RANTING</h3>
                    <p class="text-xs text-stone-500 mt-0.5">Akumulasi Capaian 40 Kwartir Ranting se-Kabupaten Bogor</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    {{-- Filter Scope Komponen Nilai --}}
                    <div class="inline-flex p-0.5 bg-[#F2ECE1] rounded-lg border border-[#DFCEB7] text-[11px] font-semibold">
                        <button type="button" 
                                @click="kwarranScope = 'all'"
                                :class="kwarranScope === 'all' ? 'bg-stone-800 text-white shadow-xs font-bold' : 'text-[#5A3820] hover:text-stone-900'"
                                class="px-2 py-1 rounded-md transition-all cursor-pointer">
                            Semua (100%)
                        </button>
                        <button type="button" 
                                @click="kwarranScope = 'bidang_1'"
                                :class="kwarranScope === 'bidang_1' ? 'bg-[#844F24] text-white shadow-xs font-bold' : 'text-[#5A3820] hover:text-stone-900'"
                                class="px-2 py-1 rounded-md transition-all cursor-pointer">
                            60% Kwarnas
                        </button>
                        <button type="button" 
                                @click="kwarranScope = 'bidang_2'"
                                :class="kwarranScope === 'bidang_2' ? 'bg-[#065F46] text-white shadow-xs font-bold' : 'text-[#5A3820] hover:text-stone-900'"
                                class="px-2 py-1 rounded-md transition-all cursor-pointer">
                            40% Petik
                        </button>
                    </div>

                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold"
                          :class="dashboardMode === '2026_self' ? 'bg-amber-100 text-[#844F24] border border-amber-200' : 'bg-[#E2F0D9] text-[#2D6A2E] border border-[#C5E1B5]'"
                          x-text="dashboardMode === '2026_final' ? 'Hasil Tim Asesor' : 'Mandiri Ranting'">Hasil Tim Asesor</span>
                </div>
            </div>

            {{-- Legend Info --}}
            <div class="flex items-center justify-between text-[11px] text-stone-500 font-medium mb-2.5 px-1">
                <div class="flex items-center gap-3">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2 rounded-xs bg-[#844F24] inline-block"></span>
                        <span>60%: KEP. KWARNAS</span>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2 rounded-xs bg-[#065F46] inline-block"></span>
                        <span>40%: PETIK PH2530</span>
                    </span>
                </div>
                <span class="text-[10px] text-stone-400 font-mono" x-text="kwarranScope === 'all' ? 'Bobot Total: 100%' : (kwarranScope === 'bidang_1' ? 'Bobot Maks: 60 Poin' : 'Bobot Maks: 40 Poin')">Bobot Total: 100%</span>
            </div>

            {{-- Scrollable List with 40 Kwarran bars (Cards Interaktif yang Bisa Diklik) --}}
            <div class="space-y-2 max-h-[520px] overflow-y-auto pr-1">
                @foreach($leaderboard as $k)
                    <div class="p-2.5 rounded-xl transition-all duration-150 border cursor-pointer"
                         :class="String(activeKwarran.name) === '{{ addslashes($k['name']) }}'
                             ? 'bg-[#EAF3E7] border-[#2D6A2E] text-[#2D6A2E] shadow-xs'
                             : 'border-[#EAE1D3] bg-[#FFFDF9] hover:bg-[#F3E8D8] hover:border-[#DFCEB7] text-stone-800 shadow-2xs hover:-translate-y-0.5'"
                         @click="switchKwarran('{{ addslashes($k['name']) }}')">
                        <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                            <span class="text-stone-800 flex items-center gap-2">
                                <span class="w-5 h-5 rounded-md font-mono text-[10px] inline-flex items-center justify-center border font-bold"
                                      :class="'{{ $k['rank'] }}' <= 3 ? 'bg-[#844F24] text-white border-[#6D3F1B]' : 'bg-stone-100 text-stone-600 border-stone-200'">
                                    {{ $k['rank'] }}
                                </span>
                                <span class="text-xs sm:text-sm font-bold text-stone-900">{{ $k['name'] }}</span>
                                <span class="text-[10px] text-stone-400 font-normal hidden sm:inline">({{ $k['wilayah'] ?? 'Wilayah' }})</span>
                            </span>

                            <div class="flex items-center gap-2">
                                <template x-if="kwarranScope === 'all'">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-amber-50 text-[#844F24] border border-amber-200 font-bold hidden sm:inline" title="Nilai 60% KEP. KWARNAS">
                                            60%: {{ number_format($k['subtotal_bidang_1'], 2) }}
                                        </span>
                                        <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-emerald-50 text-[#065F46] border border-emerald-200 font-bold" title="Nilai 40% PETIK PH2530">
                                            40%: {{ number_format($k['subtotal_bidang_2'], 2) }}
                                        </span>
                                        <span class="text-[#844F24] font-black text-xs sm:text-sm font-mono tabular-nums">
                                            {{ number_format($k['skor_total'], 2) }} Poin
                                        </span>
                                    </div>
                                </template>
                                <template x-if="kwarranScope === 'bidang_1'">
                                    <span class="text-[#844F24] font-black text-xs sm:text-sm font-mono tabular-nums">
                                        {{ number_format($k['subtotal_bidang_1'], 2) }} / 60.00 Poin
                                    </span>
                                </template>
                                <template x-if="kwarranScope === 'bidang_2'">
                                    <span class="text-[#065F46] font-black text-xs sm:text-sm font-mono tabular-nums">
                                        {{ number_format($k['subtotal_bidang_2'], 2) }} / 40.00 Poin
                                    </span>
                                </template>
                            </div>
                        </div>

                        {{-- Stacked Segmented Progress Bar --}}
                        <div class="w-full bg-stone-100 h-2.5 rounded-full overflow-hidden flex">
                            <template x-if="kwarranScope === 'all'">
                                <div class="w-full flex h-full">
                                    <div class="bg-[#844F24] h-full transition-[width] duration-300" 
                                         style="width: {{ min(60, (float)$k['subtotal_bidang_1']) }}%"
                                         title="60%: {{ number_format($k['subtotal_bidang_1'], 2) }}"></div>
                                    <div class="bg-[#065F46] h-full transition-[width] duration-300" 
                                         style="width: {{ min(40, (float)$k['subtotal_bidang_2']) }}%"
                                         title="40%: {{ number_format($k['subtotal_bidang_2'], 2) }}"></div>
                                </div>
                            </template>
                            <template x-if="kwarranScope === 'bidang_1'">
                                <div class="bg-[#844F24] h-full rounded-full transition-[width] duration-300" 
                                     style="width: {{ min(100, ((float)$k['subtotal_bidang_1'] / 60) * 100) }}%"></div>
                            </template>
                            <template x-if="kwarranScope === 'bidang_2'">
                                <div class="bg-[#065F46] h-full rounded-full transition-[width] duration-300" 
                                     style="width: {{ min(100, ((float)$k['subtotal_bidang_2'] / 40) * 100) }}%"></div>
                            </template>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Right: Radar Profile & Bidang Breakdown (Card Statis Gabisa Diklik) --}}
        <div class="lg:col-span-5 space-y-4">
            
            {{-- Radar Chart Card --}}
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-stone-200 shadow-2xs cursor-default">
                <div class="flex items-center justify-between mb-3 pb-3 border-b border-stone-200">
                    <div>
                        <h3 class="text-sm font-black text-stone-900 uppercase tracking-tight">HASIL NILAI EVALUASI</h3>
                        <p class="text-xs text-stone-500 mt-0.5 truncate max-w-[220px]" x-text="'Profil: ' + activeKwarran.name">Profil Capaian Ranting</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#E2F0D9] text-[#2D6A2E] border border-[#C5E1B5]" x-text="activeKwarran.wilayah ?? 'Wilayah V'">Wilayah V</span>
                </div>

                {{-- Visual Legend for 60% Coklat vs 40% Hijau --}}
                <div class="flex items-center justify-center gap-4 text-[11px] font-bold pb-1">
                    <span class="flex items-center gap-1.5 text-[#844F24]" x-show="kwarranScope === 'all' || kwarranScope === 'bidang_1'">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#844F24] inline-block shadow-2xs"></span>
                        <span>60%: KEP. KWARNAS (Coklat)</span>
                    </span>
                    <span class="flex items-center gap-1.5 text-[#065F46]" x-show="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#065F46] inline-block shadow-2xs"></span>
                        <span>40%: PETIK PH2530 (Hijau)</span>
                    </span>
                </div>

                {{-- Interactive Radar Chart (Chart.js) - Menyesuaikan Kwarran Dashboard --}}
                <div class="py-2 flex items-center justify-center">
                    <div class="relative w-full h-[260px] sm:h-[280px] mx-auto">
                        <canvas id="adminRadarChartCanvas" class="w-full h-full block"></canvas>
                    </div>
                </div>

                {{-- Bidang Score Table (Dual Scope 60% KEP. KWARNAS & 40% PETIK PH2530) --}}
                <div class="mt-4 border-t border-stone-200 pt-3">
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="text-xs font-black text-stone-900 uppercase tracking-tight">Rincian Komponen Nilai</span>
                        <span class="text-[11px] font-bold text-stone-500 font-mono" x-text="kwarranScope === 'all' ? '100% (Semua Komponen)' : (kwarranScope === 'bidang_1' ? '60%: KEP. KWARNAS' : '40%: PETIK PH2530')">100% (Semua Komponen)</span>
                    </div>

                    <div class="max-h-[380px] overflow-y-auto pr-1">
                        <table class="w-full text-xs">
                            <thead class="sticky top-0 bg-white z-10">
                                <tr class="text-stone-500 font-bold border-b border-stone-200">
                                    <th class="text-left pb-2">BIDANG PENILAIAN</th>
                                    <th class="text-center pb-2 w-14">BOBOT</th>
                                    <th class="text-right pb-2 w-16">NILAI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 font-mono tabular-nums">
                                {{-- 1. Bagian 60%: KEP. KWARNAS 179/2013 --}}
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_1'">
                                    <tr class="bg-[#F4EFE6] font-bold text-stone-800 text-[11px]">
                                        <td colspan="3" class="py-1 px-2 text-[#844F24] font-sans">
                                            KEP. KWARNAS 179/2013 (BOBOT 60%)
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_1'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">1. Bidang Organisasi</td>
                                        <td class="py-1.5 text-center text-stone-500">10%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#844F24]" x-text="Number(activeKwarran.scores ? activeKwarran.scores.organisasi : 8.80).toFixed(2)">8.80</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_1'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">2. Keu, Adm & Sarpras</td>
                                        <td class="py-1.5 text-center text-stone-500">10%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#844F24]" x-text="Number(activeKwarran.scores ? activeKwarran.scores.keuangan : 8.90).toFixed(2)">8.90</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_1'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">3. Humas & Abdi Masyarakat</td>
                                        <td class="py-1.5 text-center text-stone-500">10%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#844F24]" x-text="Number(activeKwarran.scores ? activeKwarran.scores.humas : 8.60).toFixed(2)">8.60</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_1'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">4. Bina Muda & Pramuka</td>
                                        <td class="py-1.5 text-center text-stone-500">15%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#844F24]" x-text="Number(activeKwarran.scores ? activeKwarran.scores.pramuka : 12.80).toFixed(2)">12.80</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_1'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">5. Diklat & Litbang</td>
                                        <td class="py-1.5 text-center text-stone-500">15%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#844F24]" x-text="Number(activeKwarran.scores ? activeKwarran.scores.diklat : 12.50).toFixed(2)">12.50</td>
                                    </tr>
                                </template>

                                {{-- 2. Bagian 40%: PETIK PH2530 (11 Kategori) --}}
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr class="bg-[#F4EFE6] font-bold text-stone-800 text-[11px]">
                                        <td colspan="3" class="py-1 px-2 text-[#065F46] font-sans">
                                            PETIK PH2530 (BOBOT 40%)
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">1. Capaian Pramuka Garuda</td>
                                        <td class="py-1.5 text-center text-stone-500">4.0%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_garuda ?? 3.40).toFixed(2)">3.40</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">2. Capaian Pramuka Teladan</td>
                                        <td class="py-1.5 text-center text-stone-500">4.0%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_teladan ?? 3.30).toFixed(2)">3.30</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">3. Pembina & Pelatih</td>
                                        <td class="py-1.5 text-center text-stone-500">2.5%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_pembina ?? 2.10).toFixed(2)">2.10</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">4. Akreditasi Gugus Depan</td>
                                        <td class="py-1.5 text-center text-stone-500">4.0%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_akreditasi ?? 3.50).toFixed(2)">3.50</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">5. Pengabdian Masyarakat</td>
                                        <td class="py-1.5 text-center text-stone-500">4.0%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_abdimas ?? 3.60).toFixed(2)">3.60</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">6. Kampung Pramuka</td>
                                        <td class="py-1.5 text-center text-stone-500">4.0%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_kampung ?? 3.20).toFixed(2)">3.20</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">7. Sinergitas & Kemitraan</td>
                                        <td class="py-1.5 text-center text-stone-500">2.5%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_sinergitas ?? 2.10).toFixed(2)">2.10</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">8. Info & Dokumen Digital</td>
                                        <td class="py-1.5 text-center text-stone-500">3.5%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_digital ?? 3.00).toFixed(2)">3.00</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">9. Forum Pembina & Pelatih</td>
                                        <td class="py-1.5 text-center text-stone-500">3.5%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_forum ?? 2.90).toFixed(2)">2.90</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">10. Dewan Kerja Ranting (DKR)</td>
                                        <td class="py-1.5 text-center text-stone-500">4.0%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_dkr ?? 3.40).toFixed(2)">3.40</td>
                                    </tr>
                                </template>
                                <template x-if="kwarranScope === 'all' || kwarranScope === 'bidang_2'">
                                    <tr>
                                        <td class="py-1.5 pl-2 text-stone-700 font-sans font-medium">11. Tata Kelola & Lembaga</td>
                                        <td class="py-1.5 text-center text-stone-500">4.0%</td>
                                        <td class="py-1.5 pr-2 text-right font-bold text-[#065F46]" x-text="Number(activeKwarran.scores?.petik_kelola ?? 3.30).toFixed(2)">3.30</td>
                                    </tr>
                                </template>

                                {{-- Total Akumulasi --}}
                                <tr class="bg-stone-100 font-black border-t-2 border-stone-300 text-stone-900">
                                    <td class="py-2 pl-2 font-sans" x-text="kwarranScope === 'all' ? 'SKOR KUMULATIF AKHIR (100%)' : (kwarranScope === 'bidang_1' ? 'TOTAL 60%: KEP. KWARNAS' : 'TOTAL 40%: PETIK PH2530')">SKOR KUMULATIF AKHIR</td>
                                    <td class="py-2 text-center text-stone-700" x-text="kwarranScope === 'all' ? '100%' : (kwarranScope === 'bidang_1' ? '60%' : '40%')">100%</td>
                                    <td class="py-2 pr-2 text-right text-sm"
                                        :class="kwarranScope === 'bidang_1' ? 'text-[#844F24]' : (kwarranScope === 'bidang_2' ? 'text-[#065F46]' : 'text-stone-900')"
                                        x-text="Number(kwarranScope === 'bidang_1' ? (activeKwarran.subtotal_bidang_1 ?? 51.60) : (kwarranScope === 'bidang_2' ? (activeKwarran.subtotal_bidang_2 ?? 33.80) : (activeKwarran.skor_total ?? 85.40))).toFixed(2)">85.40</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>
