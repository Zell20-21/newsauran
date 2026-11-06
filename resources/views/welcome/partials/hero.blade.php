<section id="tentang" class="bg-[#EFE8D8] border-b border-[#DECFA6] py-10 sm:py-16 md:py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            {{-- Sisi Kiri: Narasi Institusional & CTA --}}
            <div class="lg:col-span-7 space-y-6 sm:space-y-7">
                <div class="space-y-3">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold text-[#5A3820] bg-[#E5D7B7] px-3 py-1 rounded-md border border-[#DECFA6]">
                        <span class="w-2 h-2 rounded-full bg-[#9D6638]"></span>
                        <span>Kwarcab Kabupaten Bogor · Periode Penilaian {{ $assessmentYear ?? date('Y') }}</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-[#361C0A] tracking-tight leading-[1.15]">
                        Evaluasi mandiri dan verifikasi bukti kegiatan Kwartir Ranting.
                    </h1>
                </div>

                <p class="text-[#4D3828] text-sm sm:text-base lg:text-lg leading-relaxed max-w-2xl">
                    Sistem Analisis Unggulan Ranting (<strong class="font-bold text-[#2B1607]">SAURAN</strong>) mendukung penilaian Kwartir Ranting Tergiat se-Kabupaten Bogor dengan semangat <em class="italic font-semibold text-[#824D23]">Ngukur Prestasi, Nguatkeun Kolaborasi</em>. Pengurus dapat meninjau syarat berkas pada indikator dan mengunggah dokumen bukti kegiatan secara terstruktur.
                </p>

                <div class="pt-1">
                    @if(session()->has('kwarran') || session()->has('asesor'))
                        <a href="{{ route('desk') }}"
                           class="w-full sm:w-auto px-7 py-3.5 rounded-xl text-sm font-bold text-white bg-sauran-green hover:bg-sauran-green-dark transition-all text-center justify-center min-h-11 inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green shadow-md hover:shadow-lg">
                            <span>Buka Dashboard {{ session()->has('asesor') ? 'Asesor' : 'Ranting' }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    @else
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="w-full sm:w-auto px-7 py-3.5 rounded-xl text-sm font-bold text-white bg-[#9D6638] hover:bg-[#865127] border border-[#B67A47]/60 transition-all cursor-pointer text-center justify-center min-h-11 inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#9D6638] shadow-md hover:shadow-lg hover:-translate-y-0.5">
                            <span>Masuk Akun Ranting</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    @endif
                </div>
            </div>

            {{-- Sisi Kanan: Panel Rekapitulasi Bidang Penilaian --}}
            <div class="lg:col-span-5">
                <div class="border border-[#B67A47]/50 rounded-2xl bg-[#9D6638] text-white overflow-hidden shadow-xl">
                    <div class="bg-[#7C481E] px-5 py-4 border-b border-[#B67A47]/40 flex items-center justify-between text-white">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-200">Bidang Penilaian</h2>
                        <span class="text-[11px] font-mono font-medium text-[#FFDFC0] bg-[#9D6638] px-2.5 py-0.5 rounded-lg border border-[#B67A47]/60">Total Bobot: 100%</span>
                    </div>

                    <div class="divide-y divide-[#B67A47]/40">
                        @foreach($categories as $cat)
                            <div class="w-full px-5 py-3.5 flex items-center justify-between gap-3 text-left hover:bg-[#8D572B] transition-colors">
                                <div class="flex items-baseline gap-2.5 min-w-0">
                                    <span class="text-xs font-mono font-bold text-[#FFD8B3]">
                                        0{{ $cat['number'] ?? $loop->iteration }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-semibold text-white truncate">
                                        {{ $cat['name'] }}
                                    </span>
                                </div>
                                <div class="shrink-0 text-xs font-mono font-bold text-[#FFE5CE]">
                                    <span>{{ $cat['weight'] }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="px-5 py-3.5 bg-[#7C481E] border-t border-[#B67A47]/40 flex items-center justify-end text-xs">
                        <a href="#instrumen" class="font-bold text-[#FFE5CE] hover:text-white hover:underline flex items-center gap-1.5 transition-colors">
                            <span>Lihat Selengkapnya</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>