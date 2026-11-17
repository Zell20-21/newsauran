{{-- ========================================================================= --}}
{{-- BAGIAN TUTORIAL / VIDEO PENGGUNAAN APLIKASI SAURAN --}}
{{-- ========================================================================= --}}
<section id="tutorial" class="scroll-mt-20 py-10 sm:py-16 bg-alabaster border-b border-sand">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Card Container Putih (Persis seperti tampilan Panduan Bangga Online) --}}
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200/90 shadow-sm p-6 sm:p-8 md:p-10">
            
            {{-- Header Card --}}
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Video Panduan Pengguna</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Tutorial Penggunaan Aplikasi SAURAN</h2>
                <p class="text-xs sm:text-sm text-stone-600 mt-2 leading-relaxed max-w-3xl">
                    Panduan langkah demi langkah bagi pengurus Kwartir Ranting dalam mengisi formulir evaluasi, melengkapi berkas eviden, hingga verifikasi penilaian oleh tim asesor.
                </p>
            </div>

            {{-- Pemutar Video YouTube Tersemat Langsung (Bisa langsung diputar & tombol Fullscreen bawaan YouTube) --}}
            <div class="relative w-full rounded-xl sm:rounded-2xl overflow-hidden bg-black shadow-md border border-stone-200/60" style="aspect-ratio: 16 / 9;">
                <iframe src="https://www.youtube-nocookie.com/embed/2kw8Ii4QaLQ?rel=0"
                        title="Video Panduan Aplikasi SAURAN Kwarcab Kabupaten Bogor"
                        class="absolute inset-0 w-full h-full border-0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen>
                </iframe>
            </div>

            {{-- Tombol Aksi di Bawah Video: Bagikan Tautan & Buka di YouTube --}}
            <div class="mt-4 flex flex-wrap items-center justify-end gap-2.5">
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
