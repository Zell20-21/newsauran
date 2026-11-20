<section id="komisi" class="scroll-mt-20 py-10 sm:py-16 bg-alabaster border-b border-sand overflow-hidden"
         x-data="{
             members: @js($committee ?? []),
             selectedPerson: null,
             openDetail(index) { this.selectedPerson = this.members[index] || null },
             closeDetail() { this.selectedPerson = null }
         }"
         @keydown.escape.window="closeDetail()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-8">
            <div class="border-l-4 border-sage pl-3.5 mb-2.5">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-900">Penyelenggara penilaian</p>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">Tim Penilai</h2>
            <p class="text-xs sm:text-sm text-stone-900 mt-2 leading-relaxed">
                Tim Kwarcab Kabupaten Bogor yang memeriksa dan memverifikasi dokumen setiap kwartir ranting.
            </p>
        </div>

        <div class="relative w-full md:overflow-hidden group"
             x-data="{ marqueePaused: false }">
            <div class="hidden md:block pointer-events-none absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-alabaster via-alabaster/80 to-transparent z-10"></div>
            <div class="hidden md:block pointer-events-none absolute inset-y-0 right-0 w-24 bg-gradient-to-l from-alabaster via-alabaster/80 to-transparent z-10"></div>

            <div class="md:flex md:overflow-hidden py-2 md:py-3 [--marquee-gap:1.5rem] md:[gap:var(--marquee-gap)]">
                <div class="flex gap-4 md:gap-0 overflow-x-auto md:overflow-visible snap-x snap-mandatory md:snap-none md:animate-marquee-smooth px-4 md:px-0 shrink-0 py-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden overscroll-x-contain"
                     :class="{ 'is-paused': marqueePaused || selectedPerson !== null }"
                     style="--marquee-duration: 36s">
                    @foreach($committee as $index => $person)
                        <x-committee-card :person="$person" :index="$index" compact class="w-[285px] sm:w-[320px] md:w-[360px] shrink-0 snap-center md:snap-none" />
                    @endforeach
                </div>
                <div class="animate-marquee-smooth hidden md:flex shrink-0 py-2"
                     :class="{ 'is-paused': marqueePaused || selectedPerson !== null }"
                     style="--marquee-duration: 36s" aria-hidden="true">
                    @foreach($committee as $index => $person)
                        <x-committee-card :person="$person" :index="$index" compact :interactive="false" class="w-[360px] shrink-0" />
                    @endforeach
                </div>
            </div>

            <p class="md:hidden text-[11px] font-medium text-stone-600 text-center mt-1 px-4">
                Geser ke samping · Ketuk kartu untuk melihat detail
            </p>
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
                 class="relative bg-alabaster rounded-2xl text-left overflow-hidden shadow-2xl max-w-lg w-full z-10 p-5 sm:p-7 space-y-4 sm:space-y-5 max-h-[92dvh] overflow-y-auto border border-taupe">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-sand">
                    <div class="flex items-center gap-3.5">
                        <template x-if="selectedPerson && selectedPerson.avatar">
                            <img :src="(selectedPerson.avatar.startsWith('http') || selectedPerson.avatar.startsWith('/')) ? selectedPerson.avatar : ('{{ asset('') }}' + selectedPerson.avatar)"
                                 :alt="selectedPerson ? selectedPerson.name : ''"
                                 onerror="this.onerror=null; this.src='{{ asset('images/asesor_0.png') }}';"
                                 class="w-14 h-14 rounded-xl object-cover border-2 border-taupe bg-sage shrink-0">
                        </template>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-sage text-white border border-taupe"
                                  x-text="selectedPerson ? (selectedPerson.badge || selectedPerson.role) : ''"></span>
                            <h3 id="modal-asesor-title" class="text-base sm:text-lg font-bold text-slate-900 mt-1 leading-snug"
                                x-text="selectedPerson ? selectedPerson.name : ''"></h3>
                            <p class="text-xs text-stone-900 font-medium"
                               x-show="selectedPerson && selectedPerson.position && selectedPerson.position.toLowerCase() !== String(selectedPerson.badge || selectedPerson.role || '').toLowerCase()"
                               x-text="selectedPerson ? selectedPerson.position : ''"></p>
                        </div>
                    </div>

                    <button type="button" @click="closeDetail()"
                            class="w-11 h-11 rounded-full bg-alabaster hover:bg-sand text-stone-900 flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage shrink-0 cursor-pointer"
                            aria-label="Tutup jendela">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-4 text-xs">
                    <div>
                        <h4 class="font-bold text-stone-900 mb-1">Tugas dan tanggung jawab</h4>
                        <p class="bg-white p-3.5 rounded-xl border border-sand text-slate-800 leading-relaxed"
                           x-text="selectedPerson ? selectedPerson.duty : ''"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
