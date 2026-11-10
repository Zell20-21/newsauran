{{-- ========================================================================= --}}
{{-- TAB 1: DASHBOARD EVALUASI (Interactive Bar & Radar Chart) --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'dashboard'" x-cloak class="space-y-4">
    
    {{-- Header Banner & Mode Selector (Statis dengan Selector Segmen Khaki) --}}
    <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-stone-200 shadow-2xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 cursor-default">
        <div class="flex items-center gap-2.5">
            <span class="text-xs font-bold text-stone-500 uppercase tracking-wider">Mode Evaluasi:</span>
            <div class="inline-flex p-1 bg-[#F2ECE1] rounded-xl border border-[#DFCEB7] text-xs font-semibold"
                 role="tablist"
                 aria-label="Pilihan Mode Evaluasi">
                <button type="button" 
                        @click="dashboardMode = '2026_self'"
                        role="tab"
                        :aria-selected="dashboardMode === '2026_self'"
                        :class="dashboardMode === '2026_self' ? 'bg-[#844F24] text-white shadow-xs font-bold' : 'text-[#5A3820] hover:text-stone-900 hover:bg-[#E7DDCF]'"
                        class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-xs min-h-[32px]">
                    Penilaian Mandiri
                </button>
                <button type="button" 
                        @click="dashboardMode = '2026_final'"
                        role="tab"
                        :aria-selected="dashboardMode === '2026_final'"
                        :class="dashboardMode === '2026_final' ? 'bg-[#844F24] text-white shadow-xs font-bold' : 'text-[#5A3820] hover:text-stone-900 hover:bg-[#E7DDCF]'"
                        class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-xs min-h-[32px]">
                    Penilaian Akhir
                </button>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="text-xs text-stone-500 font-medium hidden md:inline">Grafik otomatis disesuaikan dengan Kwartir Ranting terpilih</span>
        </div>
    </div>

    {{-- 2-Column Visuals Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        
        {{-- Left: Bar List of 40 Kwarrans (Card Statis Pembungkus) --}}
        <div class="lg:col-span-7 bg-white p-4 sm:p-5 rounded-2xl border border-stone-200 shadow-2xs cursor-default">
            <div class="flex items-center justify-between mb-3 pb-3 border-b border-stone-200">
                <div>
                    <h3 class="text-sm font-black text-stone-900 uppercase tracking-tight">NILAI KWARTIR RANTING</h3>
                    <p class="text-xs text-stone-500 mt-0.5">Akumulasi Capaian 40 Kwartir Ranting se-Kabupaten Bogor</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-[#E2F0D9] text-[#2D6A2E] border border-[#C5E1B5]" 
                      x-text="dashboardMode === '2026_final' ? 'Hasil Tim Asesor' : 'Mandiri Ranting'">Hasil Tim Asesor</span>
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
                                      :class="'{{ $k['rank'] }}' <= 3 ? 'bg-[#9D6638] text-white border-[#865127]' : 'bg-stone-100 text-stone-600 border-stone-200'">
                                    {{ $k['rank'] }}
                                </span>
                                <span class="text-xs sm:text-sm font-bold text-stone-900">{{ $k['name'] }}</span>
                                <span class="text-[10px] text-stone-400 font-normal hidden sm:inline">({{ $k['wilayah'] ?? 'Wilayah' }})</span>
                            </span>
                            <span class="text-[#844F24] font-black text-xs sm:text-sm font-mono tabular-nums">{{ number_format($k['skor_total'], 2) }} Poin</span>
                        </div>
                        <div class="w-full bg-stone-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-[#9D6638] h-full rounded-full transition-[width] duration-300" 
                                 style="width: {{ min(100, ((float)$k['skor_total'] / 85.0) * 100) }}%"></div>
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

                {{-- Interactive Radar Polygon (SVG) --}}
                <div class="py-2 flex items-center justify-center">
                    <svg viewBox="0 0 200 200" class="w-56 h-56 sm:w-64 sm:h-64 overflow-visible" aria-hidden="true">
                        {{-- Background Pentagon Rings --}}
                        <polygon points="100,25 171,76 144,161 56,161 29,76" fill="none" stroke="#E7E5E4" stroke-width="1"/>
                        <polygon points="100,43 154,82 133,146 67,146 46,82" fill="none" stroke="#E7E5E4" stroke-width="1"/>
                        <polygon points="100,62 136,88 122,131 78,131 64,88" fill="none" stroke="#E7E5E4" stroke-width="1"/>
                        <polygon points="100,81 118,94 111,115 89,115 82,94" fill="none" stroke="#E7E5E4" stroke-width="1"/>
                        
                        {{-- Spoke lines --}}
                        <line x1="100" y1="100" x2="100" y2="25" stroke="#E7E5E4" stroke-width="1"/>
                        <line x1="100" y1="100" x2="171" y2="76" stroke="#E7E5E4" stroke-width="1"/>
                        <line x1="100" y1="100" x2="144" y2="161" stroke="#E7E5E4" stroke-width="1"/>
                        <line x1="100" y1="100" x2="56" y2="161" stroke="#E7E5E4" stroke-width="1"/>
                        <line x1="100" y1="100" x2="29" y2="76" stroke="#E7E5E4" stroke-width="1"/>

                        {{-- Active Score Polygon --}}
                        <polygon :points="radarPoints" fill="rgba(157, 102, 56, 0.28)" stroke="#9D6638" stroke-width="2"/>

                        {{-- 5 Vertices points --}}
                        <circle :cx="getRadarPoint(0).x" :cy="getRadarPoint(0).y" r="4" fill="#9D6638"/>
                        <circle :cx="getRadarPoint(1).x" :cy="getRadarPoint(1).y" r="4" fill="#9D6638"/>
                        <circle :cx="getRadarPoint(2).x" :cy="getRadarPoint(2).y" r="4" fill="#9D6638"/>
                        <circle :cx="getRadarPoint(3).x" :cy="getRadarPoint(3).y" r="4" fill="#9D6638"/>
                        <circle :cx="getRadarPoint(4).x" :cy="getRadarPoint(4).y" r="4" fill="#9D6638"/>

                        {{-- Labels --}}
                        <text x="100" y="16" text-anchor="middle" font-size="8" font-weight="bold" fill="#44403C">ORGANISASI</text>
                        <text x="180" y="80" text-anchor="start" font-size="8" font-weight="bold" fill="#44403C">KEU-ADM</text>
                        <text x="150" y="174" text-anchor="middle" font-size="8" font-weight="bold" fill="#44403C">HUMAS</text>
                        <text x="50" y="174" text-anchor="middle" font-size="8" font-weight="bold" fill="#44403C">PRAMUKA</text>
                        <text x="20" y="80" text-anchor="end" font-size="8" font-weight="bold" fill="#44403C">DIKLAT</text>
                    </svg>
                </div>

                {{-- Bidang Score Table --}}
                <div class="mt-4 border-t border-stone-200 pt-3">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="text-stone-500 font-bold border-b border-stone-200">
                                <th class="text-left pb-2">BIDANG PENILAIAN</th>
                                <th class="text-right pb-2">NILAI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 font-mono tabular-nums">
                            <tr>
                                <td class="py-2 text-stone-700 font-sans font-medium">1. Bidang Organisasi (10%)</td>
                                <td class="py-2 text-right font-bold text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.organisasi : 8.80).toFixed(2)">8.80</td>
                            </tr>
                            <tr>
                                <td class="py-2 text-stone-700 font-sans font-medium">2. Keu, Adm & Sarpras (25%)</td>
                                <td class="py-2 text-right font-bold text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.keuangan : 22.50).toFixed(2)">22.50</td>
                            </tr>
                            <tr>
                                <td class="py-2 text-stone-700 font-sans font-medium">3. Humas & Abdimas (20%)</td>
                                <td class="py-2 text-right font-bold text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.humas : 14.80).toFixed(2)">14.80</td>
                            </tr>
                            <tr>
                                <td class="py-2 text-stone-700 font-sans font-medium">4. Bina Muda & Pramuka (20%)</td>
                                <td class="py-2 text-right font-bold text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.pramuka : 16.40).toFixed(2)">16.40</td>
                            </tr>
                            <tr>
                                <td class="py-2 text-stone-700 font-sans font-medium">5. Diklat & Litbang (15%)</td>
                                <td class="py-2 text-right font-bold text-[#9D6638]" x-text="(activeKwarran.scores ? activeKwarran.scores.diklat : 12.75).toFixed(2)">12.75</td>
                            </tr>
                            <tr class="bg-stone-50 font-bold border-t-2 border-stone-200">
                                <td class="py-2 px-2 text-stone-900 font-sans">SKOR KUMULATIF AKHIR</td>
                                <td class="py-2 px-2 text-right text-sm text-[#065F46]" x-text="(activeKwarran.scores ? activeKwarran.scores.total : 75.25).toFixed(2)">75.25</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>

    </div>

</section>
