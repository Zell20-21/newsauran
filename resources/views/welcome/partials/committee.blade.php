    <section id="komisi" class="py-10 sm:py-16 bg-[#FAF8F5] border-b border-stone-200 overflow-hidden"
             x-data="{
                 viewMode: 'marquee',
                 members: @js($committee ?? []),
                 selectedPerson: null,
                 openDetail(index) {
                     this.selectedPerson = this.members[index] || null;
                 },
                 closeDetail() {
                     this.selectedPerson = null;
                 }
             }"
             @keydown.escape.window="closeDetail()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#61381E]">Penyelenggara Penilaian</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                        Tim Penilai
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                        Susunan tim penilai resmi Kwarcab Gerakan Pramuka Kabupaten Bogor yang bertugas menguji dan memverifikasi dokumen fisik setiap kwartir ranting.
                    </p>
                </div>

                <div class="inline-flex p-0.5 bg-stone-200/70 rounded-lg text-xs font-semibold shrink-0 self-start sm:self-auto">
                    <button type="button"
                            @click="viewMode = 'marquee'"
                            :class="viewMode === 'marquee' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-stone-600 hover:text-slate-900'"
                            class="px-3 py-1.5 rounded-md transition cursor-pointer min-h-[36px] flex items-center">
                        Otomatis
                    </button>
                    <button type="button"
                            @click="viewMode = 'grid'"
                            :class="viewMode === 'grid' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-stone-600 hover:text-slate-900'"
                            class="px-3 py-1.5 rounded-md transition cursor-pointer min-h-[36px] flex items-center">
                        Grid (5)
                    </button>
                </div>
            </div>

            <div x-show="viewMode === 'marquee'" class="relative w-full overflow-hidden group">
                <div class="pointer-events-none absolute inset-y-0 left-0 w-8 sm:w-24 bg-gradient-to-r from-[#FAF8F5] via-[#FAF8F5]/80 to-transparent z-10"></div>
                <div class="pointer-events-none absolute inset-y-0 right-0 w-8 sm:w-24 bg-gradient-to-l from-[#FAF8F5] via-[#FAF8F5]/80 to-transparent z-10"></div>

                <div class="flex overflow-hidden py-3 [--marquee-gap:1.5rem] [gap:var(--marquee-gap)]">
                    
                    {{-- Track 1 --}}
                    <div class="animate-marquee-smooth shrink-0 py-2"
                         style="--marquee-duration: 36s">
                        @foreach($committee as $index => $person)
                            <div @click="openDetail({{ $index }})"
                                 tabindex="0"
                                 @keydown.enter="openDetail({{ $index }})"
                                 class="w-[285px] sm:w-[360px] shrink-0 bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-2xs hover:shadow-md hover:border-[#1E5631] transition-all duration-200 flex flex-col justify-between group/card cursor-pointer text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1E5631]">
                                
                                <div>
                                    <div class="flex items-start justify-between gap-3 mb-4">
                                        <div class="relative">
                                            @if(!empty($person['avatar']))
                                                <img src="{{ asset($person['avatar']) }}"
                                                     alt="{{ $person['name'] }}"
                                                     class="w-13 h-13 rounded-xl object-cover border-2 border-emerald-100 shadow-2xs bg-[#FAF8F5] shrink-0">
                                            @else
                                                <div class="w-13 h-13 rounded-xl flex items-center justify-center font-mono font-black text-base border-2 shadow-2xs shrink-0 {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]' }}">
                                                    {{ $person['initials'] }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="text-right">
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2]' }}">
                                                {{ $person['badge'] ?? $person['role'] }}
                                            </span>
                                        </div>
                                    </div>

                                    @if(!empty($person['role']) && $person['role'] !== ($person['badge'] ?? null))
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#61381E]">
                                            {{ $person['role'] }}
                                        </p>
                                    @endif
                                    <h3 class="text-base font-extrabold text-slate-900 group-hover/card:text-[#1E5631] transition-colors leading-snug mt-0.5 line-clamp-1">
                                        {{ $person['name'] }}
                                    </h3>

                                    <div class="bg-[#FAF8F5] p-3.5 rounded-xl border border-stone-100 mt-3.5 text-xs text-slate-600 leading-relaxed">
                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">Fokus Verifikasi:</span>
                                        <p class="line-clamp-2">{{ $person['duty'] }}</p>
                                        @if(!empty($person['scopes']))
                                            <div class="flex flex-wrap gap-1 mt-2.5 pt-2 border-t border-stone-200/60">
                                                @foreach($person['scopes'] as $scope)
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-white border border-stone-200 text-slate-700">
                                                        {{ $scope }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                                    <span class="text-[11px] font-mono text-stone-400">Komisi Penilai Â· PH-2530</span>
                                    <span class="text-xs font-semibold text-[#1E5631] inline-flex items-center gap-1 group-hover/card:translate-x-1 transition-transform">
                                        <span>Detail Tugas</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Track 2: Duplicate for seamless infinite loop --}}
                    <div class="animate-marquee-smooth shrink-0 py-2"
                         style="--marquee-duration: 36s"
                         aria-hidden="true">
                        @foreach($committee as $index => $person)
                            <div @click="openDetail({{ $index }})"
                                 tabindex="-1"
                                 class="w-[285px] sm:w-[360px] shrink-0 bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-2xs hover:shadow-md hover:border-[#1E5631] transition-all duration-200 flex flex-col justify-between group/card cursor-pointer text-left">
                                
                                <div>
                                    <div class="flex items-start justify-between gap-3 mb-4">
                                        <div class="relative">
                                            @if(!empty($person['avatar']))
                                                <img src="{{ asset($person['avatar']) }}"
                                                     alt="{{ $person['name'] }}"
                                                     class="w-13 h-13 rounded-xl object-cover border-2 border-emerald-100 shadow-2xs bg-[#FAF8F5] shrink-0">
                                            @else
                                                <div class="w-13 h-13 rounded-xl flex items-center justify-center font-mono font-black text-base border-2 shadow-2xs shrink-0 {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]' }}">
                                                    {{ $person['initials'] }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="text-right">
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2]' }}">
                                                {{ $person['badge'] ?? $person['role'] }}
                                            </span>
                                        </div>
                                    </div>

                                    @if(!empty($person['role']) && $person['role'] !== ($person['badge'] ?? null))
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#61381E]">
                                            {{ $person['role'] }}
                                        </p>
                                    @endif
                                    <h3 class="text-base font-extrabold text-slate-900 group-hover/card:text-[#1E5631] transition-colors leading-snug mt-0.5 line-clamp-1">
                                        {{ $person['name'] }}
                                    </h3>

                                    <div class="bg-[#FAF8F5] p-3.5 rounded-xl border border-stone-100 mt-3.5 text-xs text-slate-600 leading-relaxed">
                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">Fokus Verifikasi:</span>
                                        <p class="line-clamp-2">{{ $person['duty'] }}</p>
                                        @if(!empty($person['scopes']))
                                            <div class="flex flex-wrap gap-1 mt-2.5 pt-2 border-t border-stone-200/60">
                                                @foreach($person['scopes'] as $scope)
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-white border border-stone-200 text-slate-700">
                                                        {{ $scope }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                                    <span class="text-[11px] font-mono text-stone-400">Komisi Penilai Â· PH-2530</span>
                                    <span class="text-xs font-semibold text-[#1E5631] inline-flex items-center gap-1 group-hover/card:translate-x-1 transition-transform">
                                        <span>Detail Tugas</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>

            {{-- Tampilan Grid Alternatif --}}
            <div x-show="viewMode === 'grid'" x-cloak class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-2">
                @foreach($committee as $index => $person)
                    <div @click="openDetail({{ $index }})"
                         tabindex="0"
                         @keydown.enter="openDetail({{ $index }})"
                         class="w-full bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-2xs hover:shadow-md hover:border-[#1E5631] transition-all duration-200 flex flex-col justify-between group/card cursor-pointer text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1E5631]">

                        <div>
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div class="relative">
                                    @if(!empty($person['avatar']))
                                        <img src="{{ asset($person['avatar']) }}"
                                             alt="{{ $person['name'] }}"
                                             class="w-13 h-13 rounded-xl object-cover border-2 border-emerald-100 shadow-2xs bg-[#FAF8F5] shrink-0">
                                    @else
                                        <div class="w-13 h-13 rounded-xl flex items-center justify-center font-mono font-black text-base border-2 shadow-2xs shrink-0 {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]' }}">
                                            {{ $person['initials'] }}
                                        </div>
                                    @endif
                                </div>

                                <div class="text-right">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2]' }}">
                                        {{ $person['badge'] ?? $person['role'] }}
                                    </span>
                                </div>
                            </div>

                            @if(!empty($person['role']) && $person['role'] !== ($person['badge'] ?? null))
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#61381E]">
                                    {{ $person['role'] }}
                                </p>
                            @endif
                            <h3 class="text-base font-extrabold text-slate-900 group-hover/card:text-[#1E5631] transition-colors leading-snug mt-0.5">
                                {{ $person['name'] }}
                            </h3>

                            <div class="bg-[#FAF8F5] p-3.5 rounded-xl border border-stone-100 mt-3.5 text-xs text-slate-600 leading-relaxed">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">Fokus Verifikasi:</span>
                                <p>{{ $person['duty'] }}</p>
                                @if(!empty($person['scopes']))
                                    <div class="flex flex-wrap gap-1.5 mt-2.5 pt-2 border-t border-stone-200/60">
                                        @foreach($person['scopes'] as $scope)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-white border border-stone-200 text-slate-700">
                                                {{ $scope }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                            <span class="text-[11px] font-mono text-stone-400">Komisi Penilai Â· PH-2530</span>
                            <span class="text-xs font-semibold text-[#1E5631] inline-flex items-center gap-1 group-hover/card:translate-x-1 transition-transform">
                                <span>Detail Tugas</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

        {{-- Modal Detail Tim Penilai --}}
        <div x-show="selectedPerson"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modal-asesor-title">
            
            <div x-show="selectedPerson"
                 x-transition:enter="transition-opacity ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeDetail()"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

            <div class="min-h-full flex items-center justify-center p-3 sm:p-4">
                <div x-show="selectedPerson"
                     x-transition:enter="transition-all ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition-all ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-3"
                     class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl border border-stone-200 max-w-lg w-full z-10 p-5 sm:p-7 space-y-4 sm:space-y-5 max-h-[92dvh] overflow-y-auto">
                    
                    <div class="flex items-start justify-between gap-4 pb-4 border-b border-stone-200">
                        <div class="flex items-center gap-3.5">
                            <template x-if="selectedPerson && selectedPerson.avatar">
                                <img :src="'{{ asset('') }}' + selectedPerson.avatar"
                                     :alt="selectedPerson ? selectedPerson.name : ''"
                                     class="w-14 h-14 rounded-xl object-cover border-2 border-emerald-100 shadow-2xs shrink-0">
                            </template>
                            <template x-if="selectedPerson && !selectedPerson.avatar">
                                <div class="w-14 h-14 rounded-xl flex items-center justify-center font-mono font-black text-lg border-2 shadow-2xs shrink-0"
                                     :class="selectedPerson && selectedPerson.theme === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]'"
                                     x-text="selectedPerson ? selectedPerson.initials : ''"></div>
                            </template>

                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full"
                                      :class="selectedPerson && selectedPerson.theme === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2]'"
                                      x-text="selectedPerson ? (selectedPerson.badge || selectedPerson.role) : ''"></span>
                                <h3 id="modal-asesor-title" class="text-base sm:text-lg font-bold text-slate-900 mt-1 leading-snug"
                                    x-text="selectedPerson ? selectedPerson.name : ''"></h3>
                                <p x-show="selectedPerson && selectedPerson.position && selectedPerson.position !== (selectedPerson.badge || selectedPerson.role)"
                                   class="text-xs text-stone-500 font-medium"
                                   x-text="selectedPerson ? selectedPerson.position : ''"></p>
                            </div>
                        </div>

                        <button type="button"
                                @click="closeDetail()"
                                class="w-11 h-11 rounded-full bg-stone-100 hover:bg-stone-200 text-slate-800 hover:text-black border border-stone-300 flex items-center justify-center transition shadow-2xs focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1E5631] cursor-pointer shrink-0 min-h-[44px] min-w-[44px]"
                                aria-label="Tutup jendela"
                                title="Tutup (Esc)">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="space-y-4 text-xs">
                        <div>
                            <span class="block font-bold text-slate-800 uppercase tracking-wide text-[10px] mb-1">Tugas & Tanggung Jawab:</span>
                            <div class="bg-[#FAF8F5] p-3.5 rounded-xl border border-stone-200 text-slate-700 leading-relaxed font-normal"
                                 x-text="selectedPerson ? selectedPerson.duty : ''"></div>
                        </div>

                        <div>
                            <span class="block font-bold text-slate-800 uppercase tracking-wide text-[10px] mb-1">Profil & Peran Verifikasi:</span>
                            <p class="text-slate-600 leading-relaxed" x-text="selectedPerson ? selectedPerson.bio : ''"></p>
                        </div>

                        <div>
                            <span class="block font-bold text-slate-800 uppercase tracking-wide text-[10px] mb-1.5">Fokus Penilaian:</span>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="sc in (selectedPerson?.scopes || [])" :key="sc">
                                    <span class="px-2.5 py-1 rounded-md bg-stone-100 text-slate-800 font-semibold border border-stone-200 text-[11px]"
                                          x-text="sc"></span>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-stone-200 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                        <button type="button"
                                @click="closeDetail(); $dispatch('open-asesor-login')"
                                class="w-full sm:w-auto px-4 py-2.5 rounded-lg bg-[#1E5631] hover:bg-[#153e23] text-white text-xs font-bold transition flex items-center justify-center gap-1.5 cursor-pointer shadow-2xs min-h-[44px]">
                            <span>Lihat Selengkapnya â†’</span>
                        </button>

                        <span class="text-[11px] text-stone-500 font-medium hidden sm:inline text-right">
                            Tekan <kbd class="px-1.5 py-0.5 rounded bg-white border border-stone-300 font-mono text-[10px] text-stone-700 shadow-2xs">Esc</kbd> untuk menutup
                        </span>
                    </div>

                </div>
            </div>
        </div>

    </section>
