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
        <div class="max-w-4xl mx-auto" x-data="{ copied: false }">
            <div class="relative aspect-video w-full rounded-2xl border border-stone-200 overflow-hidden bg-black">
                <iframe src="https://www.youtube-nocookie.com/embed/cBZeWwX8WgM?rel=0"
                        title="Video Panduan Aplikasi SAURAN Kwarcab Kabupaten Bogor"
                        class="w-full h-full border-0"
                        loading="lazy"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                </iframe>
            </div>

            <div class="mt-3 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2 text-xs">
                <button type="button"
                        @click="navigator.clipboard.writeText('https://youtu.be/cBZeWwX8WgM'); copied = true; setTimeout(() => copied = false, 2000)"
                        class="min-h-10 sm:min-h-9 inline-flex items-center justify-center sm:justify-start gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-stone-300 text-stone-700 hover:text-stone-900 hover:border-stone-400 font-semibold transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                    <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                    <span x-text="copied ? 'Tautan Disalin' : 'Bagikan Tautan'"></span>
                </button>
                <a href="https://youtu.be/cBZeWwX8WgM"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="min-h-10 sm:min-h-9 inline-flex items-center justify-center sm:justify-start gap-1.5 px-3 py-1.5 rounded-lg bg-[#e62117] hover:bg-[#cc1810] text-white font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                    <span>Buka di YouTube</span>
                </a>
            </div>
        </div>

    </div>
</section>
