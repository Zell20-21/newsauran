<section id="tentang" class="relative bg-alabaster border-b border-sand py-10 sm:py-16 md:py-20 lg:py-24 overflow-hidden">
    {{-- Background Gambar Ilustrasi Kwarcab Bogor --}}
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="{{ asset('images/hero-bg.jpg') }}" 
             alt="Latar Belakang Pramuka Kabupaten Bogor" 
             class="w-full h-full object-cover object-center" 
             onerror="this.style.display='none'" />
        <div class="absolute inset-0 bg-alabaster/40 sm:bg-alabaster/30 md:bg-gradient-to-r md:from-alabaster/75 md:via-alabaster/45 md:to-alabaster/30 backdrop-blur-[0.5px]"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            {{-- Sisi Kiri: Narasi Institusional & CTA --}}
            <div class="lg:col-span-5 min-w-0 space-y-6 sm:space-y-7">
                <div class="space-y-3">
                    <span class="inline-flex items-center text-xs font-semibold text-stone-900 bg-sand/90 backdrop-blur-xs px-3 py-1 rounded-md border border-taupe">
                        <span>Kwarcab Kabupaten Bogor</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[2.5rem] xl:text-[2.75rem] font-extrabold text-stone-900 tracking-tight leading-[1.15]">
                        Evaluasi dan Peningkatan Kualitas Kwartir Ranting
                    </h1>
                </div>

                <p class="text-stone-800 text-sm sm:text-base leading-relaxed font-medium">
                    <strong class="font-bold text-stone-900">SAURAN</strong> (Sistem Analisis Unggulan Ranting) adalah instrumen evaluasi kwartir tergiat secara online dan sistematis melalui mekanisme self-assessment digital berbasis evidence. SAURAN dikembangkan dalam rangka mewujudkan tata kelola kwartir yang akuntabel, terukur, dan berorientasi kinerja serta untuk mendukung percepatan pencapaian Program Hebat 2030.
                </p>

                @if(session()->has('kwarran') || session()->has('asesor') || session()->has('admin'))
                    <div class="pt-1">
                        <a href="{{ session()->has('admin') ? route('admin') : route('desk') }}"
                           class="w-full sm:w-auto px-7 py-3.5 rounded-xl text-sm font-bold text-white bg-sage hover:opacity-95 transition-opacity text-center justify-center min-h-11 inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage shadow-md hover:shadow-lg">
                            <span>Buka {{ session()->has('admin') ? 'Panel Admin' : (session()->has('asesor') ? 'Dashboard Asesor' : 'Dashboard Ranting') }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                @endif
            </div>

            {{-- Sisi Kanan: Panel Rekapitulasi Indikator Penilaian --}}
            <div class="lg:col-span-7 min-w-0" x-data="{ activeHeroTab: 'bidang_1' }" x-on:switch-bidang-tab.window="activeHeroTab = $event.detail">
                {{-- Kotak Rekapitulasi: Semi-Transparan / Glassmorphic --}}
                <div class="border border-taupe/60 rounded-2xl bg-white/30 sm:bg-alabaster/35 backdrop-blur-md text-stone-900 overflow-hidden shadow-2xl">
                    <div class="bg-taupe/90 px-4 sm:px-5 py-3 border-b border-taupe/40 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 text-white backdrop-blur-sm">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-white shrink-0 drop-shadow-2xs">Indikator Penilaian</h2>
                        <div class="grid grid-cols-2 gap-1 sm:inline-flex sm:gap-0 w-full sm:w-auto items-center p-1 rounded-xl sm:rounded-full bg-white/80 backdrop-blur-xs border border-taupe/60 shadow-xs"
                             role="tablist"
                             aria-label="Pilihan Indikator Penilaian">
                            <button type="button"
                                    @click="activeHeroTab = 'bidang_1'; $dispatch('switch-bidang-tab', 'bidang_1')"
                                    role="tab"
                                    :aria-selected="activeHeroTab === 'bidang_1'"
                                    :class="activeHeroTab === 'bidang_1' 
                                        ? 'bg-sage text-white shadow-xs font-bold' 
                                        : 'text-stone-900 hover:text-stone-900 font-semibold'"
                                    class="inline-flex items-center justify-center text-center gap-1.5 px-2 sm:px-3.5 py-2 sm:py-1.5 rounded-lg sm:rounded-full text-[11px] sm:text-xs leading-tight sm:whitespace-nowrap transition-colors duration-200 cursor-pointer select-none">
                                <span x-show="activeHeroTab === 'bidang_1'" class="w-1.5 h-1.5 rounded-full bg-white inline-block shrink-0 shadow-2xs"></span>
                                <span>KEP. KWARNAS 179/2013 (60%)</span>
                            </button>
                            <button type="button"
                                    @click="activeHeroTab = 'bidang_2'; $dispatch('switch-bidang-tab', 'bidang_2')"
                                    role="tab"
                                    :aria-selected="activeHeroTab === 'bidang_2'"
                                    :class="activeHeroTab === 'bidang_2' 
                                        ? 'bg-sage text-white shadow-xs font-bold' 
                                        : 'text-stone-900 hover:text-stone-900 font-semibold'"
                                    class="inline-flex items-center justify-center text-center gap-1.5 px-2 sm:px-3.5 py-2 sm:py-1.5 rounded-lg sm:rounded-full text-[11px] sm:text-xs leading-tight sm:whitespace-nowrap transition-colors duration-200 cursor-pointer select-none">
                                <span x-show="activeHeroTab === 'bidang_2'" class="w-1.5 h-1.5 rounded-full bg-white inline-block shrink-0 shadow-2xs"></span>
                                <span>PETIK PH2530 (40%)</span>
                            </button>
                        </div>
                    </div>

                    {{-- Isi Tab 1: KEP. KWARNAS 179/2013 (60%) --}}
                    <div x-show="activeHeroTab === 'bidang_1'" 
                         class="divide-y divide-taupe/40 bg-transparent">
                        @foreach($categories as $cat)
                            <div class="w-full px-5 py-3.5 flex items-center justify-between gap-3 text-left hover:bg-white/25 transition-colors">
                                <div class="flex items-baseline gap-2.5 min-w-0">
                                    <span class="text-xs font-mono font-bold text-sage drop-shadow-2xs">
                                        0{{ $cat['number'] ?? $loop->iteration }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-semibold text-stone-900 truncate" title="{{ $cat['name'] }}">
                                        {{ $cat['name'] }}
                                    </span>
                                </div>
                                <div class="shrink-0 text-xs font-mono font-bold text-stone-900">
                                    <span>{{ \App\Support\SauranData::formatWeight((float) $cat['weight']) }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Isi Tab 2: PETIK PH2530 (40%) dengan 11 Bidang Penilaian --}}
                    <div x-show="activeHeroTab === 'bidang_2'"
                         class="bg-transparent">
                        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-taupe/40">
                            {{-- Sub-Kolom 1: Bidang 01 s.d. 06 --}}
                            <div class="divide-y divide-taupe/40">
                                @foreach(array_slice($categoriesBidang2, 0, 6) as $cat2)
                                    <div class="w-full px-4 sm:px-5 py-3 flex items-center justify-between gap-3 text-left hover:bg-white/25 transition-colors">
                                        <div class="flex items-baseline gap-2 min-w-0">
                                            <span class="text-xs font-mono font-bold text-sage shrink-0 drop-shadow-2xs">
                                                {{ sprintf('%02d', $cat2['number'] ?? $loop->iteration) }}
                                            </span>
                                            <span class="text-xs sm:text-sm font-semibold text-stone-900 truncate" title="{{ $cat2['name'] }}">
                                                {{ $cat2['name'] }}
                                            </span>
                                        </div>
                                        <div class="shrink-0 text-xs font-mono font-bold text-stone-900">
                                            <span>{{ \App\Support\SauranData::formatWeight((float) $cat2['weight']) }}%</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Sub-Kolom 2: Bidang 07 s.d. 11 --}}
                            <div class="divide-y divide-taupe/40">
                                @foreach(array_slice($categoriesBidang2, 6) as $cat2)
                                    <div class="w-full px-4 sm:px-5 py-3 flex items-center justify-between gap-3 text-left hover:bg-white/25 transition-colors">
                                        <div class="flex items-baseline gap-2 min-w-0">
                                            <span class="text-xs font-mono font-bold text-sage shrink-0 drop-shadow-2xs">
                                                {{ sprintf('%02d', $cat2['number'] ?? ($loop->iteration + 6)) }}
                                            </span>
                                            <span class="text-xs sm:text-sm font-semibold text-stone-900 truncate" title="{{ $cat2['name'] }}">
                                                {{ $cat2['name'] }}
                                            </span>
                                        </div>
                                        <div class="shrink-0 text-xs font-mono font-bold text-stone-900">
                                            <span>{{ \App\Support\SauranData::formatWeight((float) $cat2['weight']) }}%</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Footer Kartu --}}
                    <div class="px-5 py-2.5 sm:py-3 bg-transparent border-t border-taupe/40 flex items-center justify-end text-xs">
                        <a href="#instrumen"
                           @click="$dispatch('switch-bidang-tab', activeHeroTab)"
                           class="font-bold text-stone-900 hover:text-sage hover:underline inline-flex items-center gap-1.5 min-h-11 -my-1.5 transition-colors">
                            <span>Lihat Selengkapnya</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>