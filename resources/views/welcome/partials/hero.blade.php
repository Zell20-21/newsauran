<section id="tentang" class="bg-[#EFE8D8] border-b border-[#DECFA6] py-10 sm:py-16 md:py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            {{-- Sisi Kiri: Narasi Institusional & CTA --}}
            <div class="lg:col-span-5 space-y-6 sm:space-y-7">
                <div class="space-y-3">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold text-[#5A3820] bg-[#E5D7B7] px-3 py-1 rounded-md border border-[#DECFA6]">
                        <span class="w-2 h-2 rounded-full bg-[#9D6638]"></span>
                        <span>Kwarcab Kabupaten Bogor · Periode Penilaian {{ $assessmentYear ?? date('Y') }}</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[2.5rem] xl:text-[2.75rem] font-extrabold text-[#361C0A] tracking-tight leading-[1.15]">
                        Evaluasi mandiri dan verifikasi bukti kegiatan Kwartir Ranting.
                    </h1>
                </div>

                <p class="text-[#4D3828] text-sm sm:text-base leading-relaxed">
                    Sistem Analisis Unggulan Ranting (<strong class="font-bold text-[#2B1607]">SAURAN</strong>) mendukung penilaian Kwartir Ranting Tergiat se-Kabupaten Bogor dengan semangat <em class="italic font-semibold text-[#824D23]">Ngukur Prestasi, Nguatkeun Kolaborasi</em>. Pengurus dapat meninjau syarat berkas pada indikator dan mengunggah dokumen bukti kegiatan secara terstruktur.
                </p>

                @if(session()->has('kwarran') || session()->has('asesor') || session()->has('admin'))
                    <div class="pt-1">
                        <a href="{{ session()->has('admin') ? route('admin') : route('desk') }}"
                           class="w-full sm:w-auto px-7 py-3.5 rounded-xl text-sm font-bold text-white bg-[#065F46] hover:bg-[#044E39] transition-all text-center justify-center min-h-11 inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#065F46] shadow-md hover:shadow-lg">
                            <span>Buka {{ session()->has('admin') ? 'Panel Admin' : (session()->has('asesor') ? 'Dashboard Asesor' : 'Dashboard Ranting') }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                @endif
            </div>

            {{-- Sisi Kanan: Panel Rekapitulasi Bidang Penilaian (Diperlebar ke Kiri, Interaktif Tab & Lebih Cerah 10%) --}}
            <div class="lg:col-span-7">
                <div class="border border-[#C78D5B]/50 rounded-2xl bg-[#AD7140] text-white overflow-hidden shadow-xl"
                     x-data="{ activeHeroTab: 'bidang_1' }">
                    <div class="bg-[#8A5323] px-5 py-4 border-b border-[#C78D5B]/40 flex flex-wrap items-center justify-between gap-2 text-white">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-200">Bidang Penilaian</h2>
                        <span class="text-[11px] font-mono font-medium text-[#FFF0D4] bg-[#9D6638] px-2.5 py-0.5 rounded-lg border border-[#C78D5B]/60"
                              x-text="activeHeroTab === 'bidang_1' ? 'Total Bobot: 60%' : 'Total Bobot: 40%'">
                            Total Bobot: 60%
                        </span>
                    </div>

                    {{-- Dua Tombol Tab Pengalih (KEP. KWARNAS 179/2013 vs PETIK PH2530) --}}
                    <div class="grid grid-cols-2 border-b border-[#C78D5B]/40 bg-[#8A5323]/70 text-xs sm:text-sm font-bold">
                        <button type="button"
                                @click="activeHeroTab = 'bidang_1'"
                                role="tab"
                                :aria-selected="activeHeroTab === 'bidang_1'"
                                class="px-4 sm:px-5 py-3 flex items-center justify-between gap-2 transition-all cursor-pointer border-r border-[#C78D5B]/40 select-none"
                                :class="activeHeroTab === 'bidang_1' 
                                    ? 'bg-[#995C2B] text-white shadow-inner border-b-2 border-[#00DF89]' 
                                    : 'text-stone-200 hover:text-white hover:bg-[#995C2B]/60'">
                            <span class="tracking-wide uppercase truncate">KEP. KWARNAS 179/2013</span>
                            <span class="text-[11px] font-mono font-bold px-2 py-0.5 rounded border border-[#C78D5B]/50 shrink-0"
                                  :class="activeHeroTab === 'bidang_1' ? 'text-[#FFF0D4] bg-[#7E4519]' : 'text-stone-200 bg-black/20'">
                                60%
                            </span>
                        </button>

                        <button type="button"
                                @click="activeHeroTab = 'bidang_2'"
                                role="tab"
                                :aria-selected="activeHeroTab === 'bidang_2'"
                                class="px-4 sm:px-5 py-3 flex items-center justify-between gap-2 transition-all cursor-pointer select-none"
                                :class="activeHeroTab === 'bidang_2' 
                                    ? 'bg-[#995C2B] text-white shadow-inner border-b-2 border-[#00DF89]' 
                                    : 'text-stone-200 hover:text-white hover:bg-[#995C2B]/60'">
                            <span class="tracking-wide uppercase truncate">PETIK PH2530</span>
                            <span class="text-[11px] font-mono font-bold px-2 py-0.5 rounded border border-[#C78D5B]/50 shrink-0"
                                  :class="activeHeroTab === 'bidang_2' ? 'text-[#FFF0D4] bg-[#7E4519]' : 'text-stone-200 bg-black/20'">
                                40%
                            </span>
                        </button>
                    </div>

                    {{-- Isi Tab 1: KEP. KWARNAS 179/2013 (60%) --}}
                    <div x-show="activeHeroTab === 'bidang_1'" 
                         class="divide-y divide-[#C78D5B]/30 bg-[#AD7140]">
                        @foreach($categories as $cat)
                            <div class="w-full px-5 py-3.5 flex items-center justify-between gap-3 text-left hover:bg-[#BD804D] transition-colors">
                                <div class="flex items-baseline gap-2.5 min-w-0">
                                    <span class="text-xs font-mono font-bold text-[#FFF0D4]">
                                        0{{ $cat['number'] ?? $loop->iteration }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-semibold text-white truncate" title="{{ $cat['name'] }}">
                                        {{ $cat['name'] }}
                                    </span>
                                </div>
                                <div class="shrink-0 text-xs font-mono font-bold text-[#FFF5E6]">
                                    <span>{{ $cat['weight'] }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Isi Tab 2: PETIK PH2530 (40%) dengan 11 Bidang Penilaian --}}
                    <div x-show="activeHeroTab === 'bidang_2'"
                         class="bg-[#AD7140]">
                        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-[#C78D5B]/30">
                            {{-- Sub-Kolom 1: Bidang 01 s.d. 06 --}}
                            <div class="divide-y divide-[#C78D5B]/30">
                                @foreach(array_slice($categoriesBidang2, 0, 6) as $cat2)
                                    <div class="w-full px-4 sm:px-5 py-3 flex items-center justify-between gap-3 text-left hover:bg-[#BD804D] transition-colors">
                                        <div class="flex items-baseline gap-2 min-w-0">
                                            <span class="text-xs font-mono font-bold text-[#FFF0D4] shrink-0">
                                                {{ sprintf('%02d', $cat2['number'] ?? $loop->iteration) }}
                                            </span>
                                            <span class="text-xs sm:text-sm font-semibold text-white truncate" title="{{ $cat2['name'] }}">
                                                {{ $cat2['name'] }}
                                            </span>
                                        </div>
                                        <div class="shrink-0 text-xs font-mono font-bold text-[#FFF5E6]">
                                            <span>{{ $cat2['weight'] }}%</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Sub-Kolom 2: Bidang 07 s.d. 11 --}}
                            <div class="divide-y divide-[#C78D5B]/30">
                                @foreach(array_slice($categoriesBidang2, 6) as $cat2)
                                    <div class="w-full px-4 sm:px-5 py-3 flex items-center justify-between gap-3 text-left hover:bg-[#BD804D] transition-colors">
                                        <div class="flex items-baseline gap-2 min-w-0">
                                            <span class="text-xs font-mono font-bold text-[#FFF0D4] shrink-0">
                                                {{ sprintf('%02d', $cat2['number'] ?? ($loop->iteration + 6)) }}
                                            </span>
                                            <span class="text-xs sm:text-sm font-semibold text-white truncate" title="{{ $cat2['name'] }}">
                                                {{ $cat2['name'] }}
                                            </span>
                                        </div>
                                        <div class="shrink-0 text-xs font-mono font-bold text-[#FFF5E6]">
                                            <span>{{ $cat2['weight'] }}%</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Footer Kartu --}}
                    <div class="px-5 py-3.5 bg-[#8A5323] border-t border-[#C78D5B]/40 flex items-center justify-between text-xs">
                        <span class="text-stone-200 text-[11px] font-mono"
                              x-text="activeHeroTab === 'bidang_1' ? '5 Bidang Portofolio (Bobot 60%)' : '11 Bidang Uji Petik Lapangan (Bobot 40%)'">
                            5 Bidang Portofolio (Bobot 60%)
                        </span>
                        <a href="#instrumen" class="font-bold text-[#FFF5E6] hover:text-white hover:underline flex items-center gap-1.5 transition-colors">
                            <span>Lihat Selengkapnya</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>