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

        {{-- Video Container Player --}}
        <div class="max-w-4xl mx-auto" x-data="{ isPlaying: false }">
            <div class="relative aspect-video w-full rounded-2xl sm:rounded-3xl bg-black border-2 border-taupe shadow-2xl overflow-hidden flex items-center justify-center text-center group">
                
                {{-- YouTube Iframe (Memutar langsung saat isPlaying aktif) --}}
                <template x-if="isPlaying">
                    <div class="absolute inset-0 z-10 bg-black w-full h-full">
                        <iframe src="https://www.youtube-nocookie.com/embed/2kw8Ii4QaLQ?autoplay=1&rel=0"
                                title="Video Panduan Aplikasi SAURAN Kwarcab Kabupaten Bogor"
                                class="w-full h-full border-0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen>
                        </iframe>

                        {{-- Floating Close Video Button --}}
                        <button type="button"
                                @click="isPlaying = false"
                                class="absolute top-3 right-3 z-30 px-3 py-1.5 rounded-xl bg-stone-900/85 hover:bg-black text-white text-xs font-bold border border-white/20 backdrop-blur-xs shadow-xl flex items-center gap-1.5 transition-colors cursor-pointer select-none">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Tutup Video</span>
                        </button>
                    </div>
                </template>

                {{-- Cover Thumbnail Bersih & Hanya Tombol Play (Menghilang dengan animasi fade-out durasi 1 detik saat diklik) --}}
                <div x-show="!isPlaying"
                     x-transition:leave="transition-opacity duration-1000 ease-out"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0 pointer-events-none"
                     class="absolute inset-0 z-20 flex items-center justify-center">

                    {{-- Thumbnail Resmi YouTube (Tersimpan Lokal & Fallback Online) --}}
                    <img src="{{ asset('images/tutorial-thumbnail.jpg') }}" 
                         alt="Thumbnail Video Tutorial SAURAN" 
                         onerror="this.onerror=null; this.src='https://img.youtube.com/vi/2kw8Ii4QaLQ/hqdefault.jpg';"
                         class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out pointer-events-none" />

                    {{-- Vignette Halus untuk Kontras Tombol Play --}}
                    <div class="absolute inset-0 bg-black/25 group-hover:bg-black/15 transition-colors duration-300 pointer-events-none"></div>

                    {{-- Hanya Tombol Play di Tengah --}}
                    <button type="button" 
                            @click="isPlaying = true"
                            aria-label="Putar Video Tutorial SAURAN"
                            class="group/btn relative flex items-center justify-center cursor-pointer select-none focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-sage">
                        
                        {{-- Efek Gelombang Animasi Pulse --}}
                        <span class="absolute w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-sage/40 animate-ping"></span>
                        
                        {{-- Lingkaran Tombol Play --}}
                        <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-sage hover:bg-sage/90 text-white flex items-center justify-center shadow-2xl border-2 border-white/80 group-hover/btn:scale-110 active:scale-95 transition-all duration-300">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8 translate-x-0.5 fill-current" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </div>
                    </button>

                </div>

            </div>

            {{-- Action Buttons di Bawah Video: Bagikan Tautan & Buka di YouTube --}}
            <div class="mt-4 flex items-center justify-end gap-2.5">
                <button type="button"
                        x-data="{ copied: false }"
                        @click="navigator.clipboard.writeText('https://youtu.be/2kw8Ii4QaLQ'); copied = true; setTimeout(() => copied = false, 2000)"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-stone-300 text-stone-700 hover:text-stone-900 hover:border-stone-400 text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                    <span x-text="copied ? 'Tautan Disalin!' : 'Bagikan Tautan'"></span>
                </button>
                <a href="https://youtu.be/2kw8Ii4QaLQ" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#e62117] hover:bg-[#cc1810] text-white text-xs font-bold shadow-2xs transition-colors">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                    <span>Buka di YouTube</span>
                </a>
            </div>

        </div>

    </div>
</section>
