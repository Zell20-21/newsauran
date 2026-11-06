<section id="tentang" class="bg-white border-b border-stone-200 py-10 sm:py-16 md:py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            {{-- Sisi Kiri: Narasi Institusional & CTA --}}
            <div class="lg:col-span-7 space-y-6 sm:space-y-7">
                <div class="space-y-3">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold text-stone-600 bg-stone-100 px-3 py-1 rounded-md border border-stone-200">
                        <span class="w-2 h-2 rounded-full bg-sauran-green"></span>
                        <span>Kwarcab Kabupaten Bogor · Periode Penilaian {{ $assessmentYear ?? date('Y') }}</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                        Evaluasi mandiri dan verifikasi bukti kegiatan Kwartir Ranting.
                    </h1>
                </div>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl">
                    Sistem penilaian Kwartir Ranting Tergiat se-Kabupaten Bogor dengan semangat <em class="italic font-medium text-sauran-brown">Ngukur Prestasi, Nguatkeun Kolaborasi</em>. Tinjau kelengkapan berkas indikator dan kelola dokumen bukti kegiatan secara terpadu.
                </p>

                <div class="pt-1">
                    @if(session()->has('kwarran') || session()->has('asesor'))
                        <a href="{{ route('desk') }}"
                           class="w-full sm:w-auto px-6 py-3.5 rounded-lg text-sm font-bold text-white bg-sauran-green hover:bg-sauran-green-dark transition-colors text-center justify-center min-h-11 inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green">
                            <span>Buka Dashboard {{ session()->has('asesor') ? 'Asesor' : 'Ranting' }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    @else
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="w-full sm:w-auto px-6 py-3.5 rounded-lg text-sm font-semibold text-white bg-sauran-green hover:bg-sauran-green-dark transition-colors cursor-pointer text-center justify-center min-h-11 inline-flex items-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green">
                            Masuk Akun Ranting
                        </button>
                    @endif
                </div>
            </div>

            {{-- Sisi Kanan: Panel Rekapitulasi Bidang Penilaian (Interaktif ke Modal Instrumen) --}}
            <div class="lg:col-span-5">
                <div class="border border-stone-200 rounded-xl bg-white overflow-hidden shadow-2xs">
                    <div class="bg-sauran-brown-dark px-5 py-3.5 flex items-center justify-between text-white">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-200">Bidang Penilaian</h2>
                        <span class="text-[11px] font-mono font-medium text-stone-300">Total Bobot: 100%</span>
                    </div>

                    <div class="divide-y divide-stone-100">
                        @foreach($categories as $cat)
                            <button type="button"
                                    @click="$dispatch('open-category', '{{ $cat['id'] }}')"
                                    class="w-full px-5 py-3.5 flex items-center justify-between gap-3 text-left hover:bg-amber-50/60 transition-colors cursor-pointer group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-brown">
                                <div class="flex items-baseline gap-2.5 min-w-0">
                                    <span class="text-xs font-mono font-semibold text-stone-400 group-hover:text-sauran-brown">
                                        0{{ $cat['number'] ?? $loop->iteration }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-semibold text-slate-800 group-hover:text-sauran-brown truncate">
                                        {{ $cat['name'] }}
                                    </span>
                                </div>
                                <div class="shrink-0 text-xs font-mono font-bold text-sauran-green flex items-center gap-1.5">
                                    <span>{{ $cat['weight'] }}%</span>
                                    <svg class="w-3.5 h-3.5 text-stone-300 group-hover:text-sauran-brown group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <div class="px-5 py-3 bg-stone-50 border-t border-stone-100 flex items-center justify-end text-xs">
                        <a href="#instrumen" class="font-semibold text-sauran-brown hover:text-sauran-brown-dark hover:underline flex items-center gap-1">
                            <span>Lihat Selengkapnya</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
