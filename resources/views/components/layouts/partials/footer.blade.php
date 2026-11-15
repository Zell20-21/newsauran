<footer class="bg-gradient-to-r from-[#6b967a] via-sage to-[#4a6d56] text-white pt-8 pb-7 md:pt-12 md:pb-10 border-t border-taupe">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 pb-7 md:pb-10 border-b border-taupe/40">
            <div class="md:col-span-6 space-y-3 md:space-y-4">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 md:h-12 md:w-12 rounded-full bg-white p-1 flex items-center justify-center shrink-0 shadow-xs">
                        <img src="{{ asset('images/logo_sauran.png') }}" 
                             alt="Logo SAURAN Kwarcab Bogor" 
                             class="h-full w-full object-contain">
                    </div>
                    <div>
                        <span class="text-lg md:text-xl font-bold text-white block leading-tight">SAURAN Kabupaten Bogor</span>
                        <span class="text-xs text-sand font-medium">Sistem Analisis Unggulan Ranting (PH-2530)</span>
                    </div>
                </div>
                <p class="text-xs sm:text-sm text-alabaster leading-relaxed max-w-md">
                    Sistem Analisis Unggulan Ranting adalah platform resmi Kwartir Cabang Gerakan Pramuka Kabupaten Bogor untuk mengevaluasi keaktifan dan capaian Kwartir Ranting secara objektif berdasarkan dokumen bukti kegiatan faktual.
                </p>
                <p class="text-xs text-sand font-medium">
                    Dikelola oleh Bidang Komunikasi, Media dan Teknologi Informasi (Kominfo) bersama Komisi Evaluasi Tergiat.
                </p>
            </div>

            <div class="md:col-span-3 space-y-2.5">
                <h4 class="text-white text-xs font-bold uppercase tracking-wider">Navigasi Halaman</h4>
                <ul class="flex flex-wrap gap-2 md:block md:space-y-1 text-xs text-alabaster">
                    <li><a href="#instrumen" class="inline-flex items-center min-h-10 md:min-h-0 px-3 py-1.5 md:px-0 md:py-1.5 rounded-lg md:rounded-none bg-white/10 hover:bg-white/20 md:bg-transparent md:hover:bg-transparent hover:text-sand transition-colors">Indikator Penilaian</a></li>
                    <li><a href="#komisi" class="inline-flex items-center min-h-10 md:min-h-0 px-3 py-1.5 md:px-0 md:py-1.5 rounded-lg md:rounded-none bg-white/10 hover:bg-white/20 md:bg-transparent md:hover:bg-transparent hover:text-sand transition-colors">Tim Penilai (Komisi)</a></li>
                    <li><a href="#bantuan" class="inline-flex items-center min-h-10 md:min-h-0 px-3 py-1.5 md:px-0 md:py-1.5 rounded-lg md:rounded-none bg-white/10 hover:bg-white/20 md:bg-transparent md:hover:bg-transparent hover:text-sand transition-colors">Bantuan & Narahubung</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 space-y-2">
                <h4 class="text-white text-xs font-bold uppercase tracking-wider">Alamat Sekretariat</h4>
                <p class="text-xs text-alabaster leading-relaxed">
                    Gedung Graha Pandu Kwarcab Kabupaten Bogor<br>
                    Jl. Bersih No. 1, Komplek Perkantoran Pemda, Cibinong, Kabupaten Bogor, Jawa Barat.
                </p>
            </div>
        </div>

        <div class="pt-5 md:pt-6 flex flex-col sm:flex-row justify-between items-center text-center sm:text-left text-xs text-alabaster/90 gap-1.5 sm:gap-2">
            <p>&copy; {{ date('Y') }} Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.</p>
            <p class="text-sand">Website Resmi Penilaian Ranting Tergiat (PH-2530)</p>
        </div>
    </div>
</footer>
