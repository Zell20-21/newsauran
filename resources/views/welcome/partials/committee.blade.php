<section id="komisi" class="py-10 sm:py-16 bg-stone-50 border-b border-stone-200 overflow-hidden"
         x-data="{
             viewMode: 'marquee',
             members: @js($committee ?? []),
             selectedPerson: null,
             openDetail(index) { this.selectedPerson = this.members[index] || null },
             closeDetail() { this.selectedPerson = null }
         }"
         @keydown.escape.window="closeDetail()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-sauran-brown">Penyelenggara penilaian</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Tim Penilai</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                    Tim Kwarcab Kabupaten Bogor yang memeriksa dan memverifikasi dokumen setiap kwartir ranting.
                </p>
            </div>

            <div class="inline-flex p-0.5 bg-stone-200/70 rounded-lg text-xs font-semibold shrink-0 self-start sm:self-auto">
                <button type="button"
                        @click="viewMode = 'marquee'"
                        :class="viewMode === 'marquee' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-stone-600 hover:text-stone-900'"
                        class="px-3 py-1.5 rounded-md transition-colors cursor-pointer min-h-11 flex items-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green">
                    Berjalan
                </button>
                <button type="button"
                        @click="viewMode = 'grid'"
                        :class="viewMode === 'grid' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-stone-600 hover:text-stone-900'"
                        class="px-3 py-1.5 rounded-md transition-colors cursor-pointer min-h-11 flex items-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green">
                    Kisi
                </button>
            </div>
        </div>

        <div x-show="viewMode === 'marquee'" class="relative w-full overflow-hidden group">
            <div class="pointer-events-none absolute inset-y-0 left-0 w-8 sm:w-24 bg-gradient-to-r from-stone-50 via-stone-50/80 to-transparent z-10"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-8 sm:w-24 bg-gradient-to-l from-stone-50 via-stone-50/80 to-transparent z-10"></div>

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

        <div x-show="viewMode === 'grid'" x-cloak class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-2">
            @foreach($committee as $index => $person)
                <x-committee-card :person="$person" :index="$index" class="w-full" />
            @endforeach
        </div>
    </div>

    <div x-show="selectedPerson" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" aria-modal="true" aria-labelledby="modal-asesor-title">
        <div x-show="selectedPerson" x-transition.opacity @click="closeDetail()"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

        <div class="min-h-full flex items-center justify-center p-3 sm:p-4">
            <div x-show="selectedPerson"
                 x-transition:enter="transition-[transform,opacity] ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition-[transform,opacity] ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-3"
                 class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl max-w-lg w-full z-10 p-5 sm:p-7 space-y-4 sm:space-y-5 max-h-[92dvh] overflow-y-auto">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-stone-200">
                    <div class="flex items-center gap-3.5">
                        <template x-if="selectedPerson && selectedPerson.avatar">
                            <img :src="'{{ asset('') }}' + selectedPerson.avatar"
                                 :alt="selectedPerson ? selectedPerson.name : ''"
                                 class="w-14 h-14 rounded-xl object-cover border-2 border-emerald-100 shrink-0">
                        </template>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-emerald-50 text-sauran-green border border-emerald-200"
                                  x-text="selectedPerson ? (selectedPerson.badge || selectedPerson.role) : ''"></span>
                            <h3 id="modal-asesor-title" class="text-base sm:text-lg font-bold text-slate-900 mt-1 leading-snug"
                                x-text="selectedPerson ? selectedPerson.name : ''"></h3>
                            <p class="text-xs text-stone-600 font-medium"
                               x-text="selectedPerson ? selectedPerson.position : ''"></p>
                        </div>
                    </div>

                    <button type="button" @click="closeDetail()"
                            class="w-11 h-11 rounded-full bg-stone-100 hover:bg-stone-200 text-slate-800 flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green shrink-0"
                            aria-label="Tutup jendela">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-4 text-xs">
                    <div>
                        <h4 class="font-bold text-slate-800 mb-1">Tugas dan tanggung jawab</h4>
                        <p class="bg-stone-50 p-3.5 rounded-xl border border-stone-200 text-slate-700 leading-relaxed"
                           x-text="selectedPerson ? selectedPerson.duty : ''"></p>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 mb-1">Profil dan peran verifikasi</h4>
                        <p class="text-slate-600 leading-relaxed" x-text="selectedPerson ? selectedPerson.bio : ''"></p>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 mb-1.5">Fokus penilaian</h4>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="scope in (selectedPerson?.scopes || [])" :key="scope">
                                <span class="px-2.5 py-1 rounded-md bg-stone-100 text-slate-800 font-semibold border border-stone-200 text-[11px]" x-text="scope"></span>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-stone-200">
                    <button type="button" @click="closeDetail(); $dispatch('open-asesor-login')"
                            class="w-full sm:w-auto min-h-11 px-4 py-2.5 rounded-lg bg-sauran-green hover:bg-sauran-green-dark text-white text-xs font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green">
                        Lihat Selengkapnya
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
