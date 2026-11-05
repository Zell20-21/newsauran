    <section id="tentang" class="bg-white border-b border-stone-200 py-10 sm:py-16 md:py-20 lg:py-24"
             x-data="{
                 heroCategories: @js($categories ?? [])
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <div class="lg:col-span-7 space-y-6 sm:space-y-7 pt-1">
                    <div class="border-l-2 border-sauran-green pl-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-sauran-brown">
                            Kwartir Cabang Gerakan Pramuka Kabupaten Bogor Â· PH-2530
                        </p>
                    </div>

                    <h1 class="text-2xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-slate-900 tracking-tight leading-[1.2] sm:leading-[1.18]">
                        Evaluasi mandiri dan verifikasi bukti kegiatan Kwartir Ranting.
                    </h1>

                    <p class="text-slate-600 text-sm sm:text-base lg:text-lg leading-relaxed max-w-2xl">
                        Sistem Analisis Unggulan Ranting (<strong class="font-semibold text-slate-800">SAURAN</strong>) mendukung penilaian Kwartir Ranting Tergiat se-Kabupaten Bogor dengan semangat <em class="italic font-medium text-sauran-brown">Ngukur Prestasi, Nguatkeun Kolaborasi</em>. Pengurus dapat meninjau syarat berkas pada indikator dan mengunggah dokumen bukti kegiatan secara terstruktur.
                    </p>

                    <div class="pt-2">
                        @if(session()->has('kwarran') || session()->has('asesor'))
                            <a href="{{ route('desk') }}"
                               class="w-full sm:w-auto px-6 py-3.5 rounded-lg text-sm font-bold text-white bg-sauran-green hover:bg-sauran-green-dark transition-colors text-center justify-center min-h-11 inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green">
                                <span>Buka Dashboard {{ session()->has('asesor') ? 'Asesor' : 'Ranting' }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                <div class="lg:col-span-5">
                    <div class="border border-stone-300 rounded-lg bg-white overflow-hidden shadow-2xs">
                        
                        <div class="bg-sauran-brown-dark px-5 py-3.5">
                            <h2 class="text-sm font-bold text-white tracking-tight">Bidang Penilaian</h2>
                        </div>

                        <div class="divide-y divide-stone-200">
                            <template x-for="cat in heroCategories" :key="cat.id">
                                <div class="w-full px-5 py-3.5 flex items-center justify-between gap-3 text-left">
                                    <div class="flex items-baseline gap-2.5 min-w-0">
                                        <span class="text-xs font-mono font-bold text-stone-400"
                                              x-text="'0' + cat.number"></span>
                                        <span class="text-xs sm:text-sm font-semibold text-slate-800 truncate"
                                              x-text="cat.name"></span>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0 text-xs font-mono">
                                        <span class="font-bold text-sauran-green text-right" x-text="cat.weight + '%'"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="px-5 py-3 bg-stone-50 border-t border-stone-200 flex items-center justify-end text-xs">
                            <a href="#instrumen"
                               class="font-semibold text-sauran-brown hover:text-sauran-brown-dark hover:underline cursor-pointer">
                                Lihat Selengkapnya &rarr;
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
