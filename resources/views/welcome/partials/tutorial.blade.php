{{-- ========================================================================= --}}
{{-- BAGIAN TUTORIAL / MOCKUP VIDEO PENGGUNAAN APLIKASI SAURAN --}}
{{-- ========================================================================= --}}
<section id="tutorial" class="scroll-mt-20 py-10 sm:py-16 bg-[#EFE8D8] border-b border-[#DECFA6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Section Header --}}
        <div class="max-w-2xl mb-8 sm:mb-10">
            <div class="border-l-4 border-[#9D6638] pl-3.5 mb-2.5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#6B3E1F]">Panduan Video</p>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#361C0A] mt-1">Tutorial Penggunaan</h2>
            <p class="text-xs sm:text-sm text-[#5A3820] mt-2 leading-relaxed">
                Panduan visual langkah demi langkah pengisian evaluasi mandiri Kwartir Ranting hingga verifikasi berkas penilaian oleh tim asesor.
            </p>
        </div>

        {{-- Video Container Mockup --}}
        <div class="max-w-4xl mx-auto">
            <div class="relative aspect-video rounded-3xl bg-gradient-to-br from-[#2B1607] via-[#361C0A] to-[#4A2810] border-2 border-[#DECFA6] shadow-2xl overflow-hidden flex flex-col items-center justify-center p-6 sm:p-10 text-center group">
                
                {{-- Decorative Ambient Mesh --}}
                <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-[#9D6638]/20 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-[#065F46]/20 blur-3xl pointer-events-none"></div>

                {{-- Player Controls Top Bar Mockup --}}
                <div class="absolute top-0 inset-x-0 h-12 bg-black/30 backdrop-blur-xs border-b border-white/10 flex items-center justify-between px-4 sm:px-6 text-white/80 text-xs font-mono">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-500/80"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-500/80"></span>
                        <span class="ml-2 text-[11px] text-[#FFD8B3] font-medium hidden sm:inline">Pemutar Video Panduan SAURAN</span>
                    </div>
                    <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded bg-white/10 text-white/90">Mockup Video</span>
                </div>

                {{-- Center Play Button & Mockup Narrative --}}
                <div class="relative z-10 flex flex-col items-center max-w-md space-y-4">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#9D6638] hover:bg-[#865127] active:scale-[0.98] text-white flex items-center justify-center shadow-xl border-2 border-white/30 backdrop-blur-xs transition-[transform,background-color] select-none"
                         aria-hidden="true">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 translate-x-0.5 fill-current" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </div>

                    <div class="space-y-1.5">
                        <h3 class="text-base sm:text-lg font-extrabold text-white tracking-tight">Area Video Tutorial SAURAN</h3>
                        <p class="text-xs sm:text-sm text-[#FFD8B3] leading-relaxed">
                            Bagian ini disiapkan untuk penempatan video resmi panduan penggunaan aplikasi dari Kwarcab Kabupaten Bogor.
                        </p>
                    </div>

                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#E2F0D9] bg-[#2D6A2E]/50 px-3 py-1 rounded-full border border-[#C5E1B5]/30">
                        <svg class="w-3.5 h-3.5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <span>Siap disematkan berkas video MP4 / YouTube Embed</span>
                    </span>
                </div>

                {{-- Player Controls Bottom Bar Mockup --}}
                <div class="absolute bottom-0 inset-x-0 h-10 bg-black/40 backdrop-blur-xs border-t border-white/10 flex items-center justify-between px-4 sm:px-6 text-[11px] text-white/70 font-mono">
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>00:00 / 00:00</span>
                    </div>
                    <span class="text-[10px] tracking-wider text-white/50 hidden sm:inline">1080p Full HD</span>
                </div>

            </div>

            {{-- 3 Step Cards Below Video --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 mt-6">
                <div class="bg-[#9D6638] text-white p-4 rounded-2xl border border-[#B67A47]/60 shadow-xs space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-[#7C481E] text-[#FFE5CE] font-mono font-bold text-xs flex items-center justify-center border border-[#B67A47]/60">1</span>
                        <h4 class="font-bold text-xs text-white">Pilih & Masuk Kwarran</h4>
                    </div>
                    <p class="text-[11px] text-[#FBEEDF] leading-relaxed">
                        Cari kwartir ranting Anda se-Kabupaten Bogor dan masuk menggunakan sandi akun resmi.
                    </p>
                </div>

                <div class="bg-[#9D6638] text-white p-4 rounded-2xl border border-[#B67A47]/60 shadow-xs space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-[#7C481E] text-[#FFE5CE] font-mono font-bold text-xs flex items-center justify-center border border-[#B67A47]/60">2</span>
                        <h4 class="font-bold text-xs text-white">Unggah Tautan Eviden</h4>
                    </div>
                    <p class="text-[11px] text-[#FBEEDF] leading-relaxed">
                        Lengkapi berkas bukti digital pada Google Drive sesuai juknis masing-masing bidang penilaian.
                    </p>
                </div>

                <div class="bg-[#9D6638] text-white p-4 rounded-2xl border border-[#B67A47]/60 shadow-xs space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-[#7C481E] text-[#FFE5CE] font-mono font-bold text-xs flex items-center justify-center border border-[#B67A47]/60">3</span>
                        <h4 class="font-bold text-xs text-white">Pantau Hasil Penilaian</h4>
                    </div>
                    <p class="text-[11px] text-[#FBEEDF] leading-relaxed">
                        Lihat langsung verifikasi lapangan tim penilai, akumulasi skor akhir, dan peringkat evaluasi.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>
