{{-- ========================================================================= --}}
{{-- BAGIAN TUTORIAL / VIDEO PENGGUNAAN APLIKASI SAURAN --}}
{{-- ========================================================================= --}}
<section id="tutorial" class="scroll-mt-20 py-10 sm:py-16 bg-alabaster border-b border-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Section Header --}}
        <div class="max-w-2xl mb-8 sm:mb-10">
            <div class="border-l-4 border-sage pl-3.5 mb-2.5">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-900">Panduan Video</p>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">Tutorial Penggunaan</h2>
            <p class="text-xs sm:text-sm text-stone-900 mt-2 leading-relaxed">
                Panduan visual langkah demi langkah pengisian evaluasi mandiri Kwartir Ranting hingga verifikasi berkas penilaian oleh tim asesor.
            </p>
        </div>

        {{-- Video Container Interactive Player --}}
        <div class="max-w-4xl mx-auto" x-data="{ isPlaying: false }">
            <div class="relative aspect-video w-full rounded-2xl sm:rounded-3xl bg-stone-950 border-2 border-taupe shadow-2xl overflow-hidden flex items-center justify-center text-center group">
                
                {{-- Decorative Ambient Mesh --}}
                <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-sage/20 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-sage/20 blur-3xl pointer-events-none"></div>

                {{-- Player State: When Video is Playing --}}
                <template x-if="isPlaying">
                    <div class="absolute inset-0 z-30 bg-black w-full h-full">
                        <iframe src="https://www.youtube-nocookie.com/embed/2kw8Ii4QaLQ?autoplay=1&rel=0"
                                title="Video Panduan Aplikasi SAURAN Kwarcab Kabupaten Bogor"
                                class="w-full h-full border-0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen>
                        </iframe>

                        {{-- Floating Close Video Button --}}
                        <button type="button"
                                @click="isPlaying = false"
                                class="absolute top-3 right-3 z-40 px-3 py-1.5 rounded-xl bg-stone-900/85 hover:bg-black text-white text-xs font-bold border border-white/20 backdrop-blur-xs shadow-xl flex items-center gap-1.5 transition-colors cursor-pointer select-none">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Tutup Video</span>
                        </button>
                    </div>
                </template>

                {{-- Player State: Initial Video Cover & Interactive Play Button --}}
                <div x-show="!isPlaying" class="absolute inset-0 flex flex-col justify-between p-4 sm:p-6 z-10">
                    
                    {{-- Thumbnail Background --}}
                    <img src="https://img.youtube.com/vi/2kw8Ii4QaLQ/maxresdefault.jpg" 
                         alt="Thumbnail Tutorial SAURAN Kwarcab Bogor" 
                         onerror="this.onerror=null; this.src='https://img.youtube.com/vi/2kw8Ii4QaLQ/hqdefault.jpg';"
                         class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700 ease-out pointer-events-none" />

                    {{-- Gradient Overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-950/95 via-stone-950/40 to-stone-950/70 pointer-events-none"></div>

                    {{-- Top Bar inside Video --}}
                    <div class="relative z-10 flex items-center justify-between text-white/90 text-xs font-mono">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-rose-500/90 shadow-2xs"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-500/90 shadow-2xs"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-500/90 shadow-2xs"></span>
                            <span class="ml-2 text-[11px] text-sand font-semibold hidden sm:inline">Panduan Resmi SAURAN · Kwarcab Bogor</span>
                        </div>
                        <a href="https://youtu.be/2kw8Ii4QaLQ" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1 text-[10px] sm:text-[11px] uppercase font-bold tracking-wider px-2.5 py-1 rounded-lg bg-black/50 hover:bg-black/80 text-sand border border-white/20 backdrop-blur-xs transition-colors">
                            <span>Buka di YouTube</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </div>

                    {{-- Center Action: Big Animated Play Button --}}
                    <div class="relative z-10 my-auto flex flex-col items-center">
                        <button type="button" 
                                @click="isPlaying = true"
                                aria-label="Putar Video Tutorial SAURAN"
                                class="group/btn relative flex items-center justify-center cursor-pointer select-none focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-sage">
                            
                            {{-- Pulse Wave Effect --}}
                            <span class="absolute w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-sage/40 animate-ping"></span>
                            
                            {{-- Circular Play Button --}}
                            <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-sage hover:bg-sage/90 text-white flex items-center justify-center shadow-2xl border-2 border-white/60 group-hover/btn:scale-110 active:scale-95 transition-all duration-300">
                                <svg class="w-7 h-7 sm:w-8 sm:h-8 translate-x-0.5 fill-current" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                            </div>
                        </button>

                        <div class="mt-4 sm:mt-5 space-y-1 text-center">
                            <h3 class="text-base sm:text-xl font-extrabold text-white tracking-tight drop-shadow-md">
                                Putar Video Tutorial SAURAN
                            </h3>
                            <p class="text-xs sm:text-sm text-sand max-w-md font-medium drop-shadow">
                                Klik tombol play di atas untuk langsung menonton video panduan di halaman ini.
                            </p>
                        </div>
                    </div>

                    {{-- Bottom Bar inside Video --}}
                    <div class="relative z-10 flex items-center justify-between text-[11px] text-white/80 font-mono border-t border-white/10 pt-2.5">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-2xs"></span>
                            <span class="text-stone-300">Kwarcab Gerakan Pramuka Kabupaten Bogor</span>
                        </div>
                        <span class="text-[10px] tracking-wider text-sand/80 px-2 py-0.5 rounded bg-white/10 hidden sm:inline">HD 1080p</span>
                    </div>

                </div>

            </div>

            {{-- Caption / Info Dukung di Bawah Video --}}
            <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-2 text-xs text-stone-600">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-sage shrink-0"></span>
                    <span>Video panduan resmi tata cara login, pengisian instrumen, dan verifikasi berkas.</span>
                </div>
                <a href="https://youtu.be/2kw8Ii4QaLQ" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="font-bold text-sage hover:underline inline-flex items-center gap-1 shrink-0">
                    <span>Tonton langsung di YouTube</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>

    </div>
</section>
