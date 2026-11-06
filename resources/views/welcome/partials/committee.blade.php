<section id="komisi" class="scroll-mt-20 py-10 sm:py-16 bg-[#EFE8D8] border-b border-[#DECFA6] overflow-hidden"
         x-data="{
             members: @js($committee ?? []),
             selectedPerson: null,
             openDetail(index) { this.selectedPerson = this.members[index] || null },
             closeDetail() { this.selectedPerson = null }
         }"
         @keydown.escape.window="closeDetail()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-8">
            <div class="border-l-4 border-[#9D6638] pl-3.5 mb-2.5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#6B3E1F]">Penyelenggara penilaian</p>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#361C0A] mt-1">Tim Penilai</h2>
            <p class="text-xs sm:text-sm text-[#5A3820] mt-2 leading-relaxed">
                Tim Kwarcab Kabupaten Bogor yang memeriksa dan memverifikasi dokumen setiap kwartir ranting.
            </p>
        </div>

        <div class="relative w-full overflow-hidden group">
            <div class="pointer-events-none absolute inset-y-0 left-0 w-8 sm:w-24 bg-gradient-to-r from-[#EFE8D8] via-[#EFE8D8]/80 to-transparent z-10"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-8 sm:w-24 bg-gradient-to-l from-[#EFE8D8] via-[#EFE8D8]/80 to-transparent z-10"></div>

            <div class="flex overflow-hidden py-3 [--marquee-gap:1.5rem] [gap:var(--marquee-gap)]">
                <div class="animate-marquee-smooth shrink-0 py-2" style="--marquee-duration: 36s">
                    @foreach($committee as $index => $person)
                        <x-committee-card :person="$person" :index="$index" compact class="w-[285px] sm:w-[360px] shrink-0" />
                    @endforeach
                </div>
                <div class="animate-marquee-smooth shrink-0 py-2" style="--marquee-duration: 36s" aria-hidden="true">
                    @foreach($committee as $index => $person)
                        <x-committee-card :person="$person" :index="$index" compact :interactive="false" class="w-[285px] sm:w-[360px] shrink-0" />
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div x-show="selectedPerson" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" aria-modal="true" aria-labelledby="modal-asesor-title">
        <div x-show="selectedPerson" x-transition.opacity @click="closeDetail()"
             class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs"></div>

        <div class="min-h-full flex items-center justify-center p-3 sm:p-4">
            <div x-show="selectedPerson"
                 x-transition:enter="transition-[transform,opacity] ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition-[transform,opacity] ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-3"
                 class="relative bg-[#FAF7F0] rounded-2xl text-left overflow-hidden shadow-2xl max-w-lg w-full z-10 p-5 sm:p-7 space-y-4 sm:space-y-5 max-h-[92dvh] overflow-y-auto border border-[#CBB596]">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-[#DECFA6]">
                    <div class="flex items-center gap-3.5">
                        <template x-if="selectedPerson && selectedPerson.avatar">
                            <img :src="'{{ asset('') }}' + selectedPerson.avatar"
                                 :alt="selectedPerson ? selectedPerson.name : ''"
                                 class="w-14 h-14 rounded-xl object-cover border-2 border-[#D9A373] bg-[#7C481E] shrink-0">
                        </template>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#9D6638] text-white border border-[#B67A47]"
                                  x-text="selectedPerson ? (selectedPerson.badge || selectedPerson.role) : ''"></span>
                            <h3 id="modal-asesor-title" class="text-base sm:text-lg font-bold text-slate-900 mt-1 leading-snug"
                                x-text="selectedPerson ? selectedPerson.name : ''"></h3>
                            <p class="text-xs text-[#6B3E1F] font-medium"
                               x-text="selectedPerson ? selectedPerson.position : ''"></p>
                        </div>
                    </div>

                    <button type="button" @click="closeDetail()"
                            class="w-11 h-11 rounded-full bg-[#EFE8D8] hover:bg-[#DECFA6] text-[#361C0A] flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#9D6638] shrink-0"
                            aria-label="Tutup jendela">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-4 text-xs">
                    <div>
                        <h4 class="font-bold text-[#361C0A] mb-1">Tugas dan tanggung jawab</h4>
                        <p class="bg-white p-3.5 rounded-xl border border-[#DECFA6] text-slate-800 leading-relaxed"
                           x-text="selectedPerson ? selectedPerson.duty : ''"></p>
                    </div>
                    <div>
                        <h4 class="font-bold text-[#361C0A] mb-1">Profil dan peran verifikasi</h4>
                        <p class="text-[#5A3820] leading-relaxed" x-text="selectedPerson ? selectedPerson.bio : ''"></p>
                    </div>
                    <div>
                        <h4 class="font-bold text-[#361C0A] mb-1.5">Fokus penilaian</h4>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="scope in (selectedPerson?.scopes || [])" :key="scope">
                                <span class="px-2.5 py-1 rounded-md bg-[#EFE8D8] text-[#5A3820] font-semibold border border-[#DECFA6] text-[11px]" x-text="scope"></span>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-[#DECFA6]">
                    <button type="button" @click="closeDetail(); $dispatch('open-asesor-login')"
                            class="w-full sm:w-auto min-h-11 px-5 py-2.5 rounded-xl bg-[#9D6638] hover:bg-[#8D572B] text-white text-xs font-bold transition-all shadow-xs hover:shadow focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#9D6638]">
                        Lihat Selengkapnya
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
