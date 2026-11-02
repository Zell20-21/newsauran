<x-layouts.app :kwarranList="$kwarranList">

    <!-- ========================================================================= -->
    <!-- BAGIAN 1: PENGENALAN UTAMA (HERO SECTION - 50:50 COKLAT PRAMUKA & HIJAU) -->
    <!-- ========================================================================= -->
    <section id="tentang" class="bg-white border-b border-stone-200 pt-10 pb-16 md:pt-14 md:pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Kolom Kiri: Penjelasan & Aksi Utama -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Badge Identitas 50:50 -->
                    <div class="inline-flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-md bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2] text-xs font-bold">
                            Gerakan Pramuka
                        </span>
                        <span class="px-3 py-1 rounded-md bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC] text-xs font-bold">
                            Kwarcab Kabupaten Bogor · PH-2530
                        </span>
                    </div>

                    <!-- Logo Utama & Judul -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 sm:gap-5">
                            <img src="{{ asset('images/logo_sauran.png') }}" 
                                 alt="Logo Resmi SAURAN" 
                                 class="h-16 sm:h-20 w-auto object-contain shrink-0">
                            <div>
                                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-none">
                                    SAURAN
                                </h1>
                                <p class="text-sm sm:text-base font-semibold text-slate-600 mt-1">
                                    Sistem Analisis Unggulan Ranting
                                </p>
                            </div>
                        </div>

                        <p class="text-lg sm:text-xl font-bold text-[#784421] italic">
                            "Ngukur Prestasi, Nguatkeun Kolaborasi"
                        </p>
                    </div>

                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Portal resmi penilaian dan evaluasi Kwartir Ranting Tergiat se-Kabupaten Bogor. Pengurus kwartir ranting di 40 kecamatan dapat meninjau 116 butir indikator, melakukan simulasi perkiraan skor secara mandiri, dan menyiapkan dokumen eviden fisik secara terstruktur.
                    </p>

                    <!-- Tombol Aksi 50:50 -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                        <!-- Tombol Coklat Pramuka -->
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg text-sm font-bold text-white bg-[#61381E] hover:bg-[#4D2C17] border border-[#422513] shadow-xs transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#61381E] focus:ring-offset-2">
                            <svg class="w-4 h-4 text-[#D8B48D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            <span>Masuk ke Sistem SAURAN</span>
                        </button>
                        
                        <!-- Tombol Hijau Kwarcab -->
                        <a href="#simulasi" 
                           class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-lg text-sm font-bold text-white bg-[#1E5631] hover:bg-[#164326] border border-[#143D22] shadow-xs transition focus:outline-none focus:ring-2 focus:ring-[#1E5631]">
                            <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <span>Simulasi Skor Mandiri</span>
                        </a>

                        <!-- Tombol Netral -->
                        <a href="#instrumen" 
                           class="inline-flex items-center justify-center gap-1.5 px-4 py-3.5 rounded-lg text-sm font-semibold text-slate-700 bg-white hover:bg-stone-50 border border-stone-300 transition">
                            <span>116 Indikator</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Ringkasan Metrik Faktual (50:50 Coklat & Hijau) -->
                <div class="lg:col-span-5">
                    <div class="bg-[#FAF8F5] rounded-2xl border border-stone-200 p-6 sm:p-7 space-y-5">
                        <div class="border-b border-stone-200 pb-3.5 flex justify-between items-center">
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Ringkasan Penilaian {{ date('Y') }}</h2>
                                <p class="text-xs text-slate-500">Kwartir Ranting Tergiat Kwarcab Bogor</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded bg-[#1E5631] text-white">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                                Dibuka
                            </span>
                        </div>

                        <!-- 4 Kartu Metrik Seimbang (2 Coklat, 2 Hijau) -->
                        <div class="grid grid-cols-2 gap-3 text-center">
                            <!-- Metrik 1: Coklat Pramuka -->
                            <div class="bg-white p-3.5 rounded-xl border border-[#E8DCD0] shadow-2xs">
                                <span class="block text-3xl font-black text-[#61381E] font-mono">40</span>
                                <span class="text-xs font-semibold text-stone-700">Kwartir Ranting</span>
                            </div>
                            <!-- Metrik 2: Hijau Kwarcab -->
                            <div class="bg-white p-3.5 rounded-xl border border-[#CFE5D6] shadow-2xs">
                                <span class="block text-3xl font-black text-[#1E5631] font-mono">5</span>
                                <span class="text-xs font-semibold text-emerald-900">Bidang Evaluasi</span>
                            </div>
                            <!-- Metrik 3: Hijau Kwarcab -->
                            <div class="bg-white p-3.5 rounded-xl border border-[#CFE5D6] shadow-2xs">
                                <span class="block text-3xl font-black text-[#1E5631] font-mono">116</span>
                                <span class="text-xs font-semibold text-emerald-900">Total Indikator</span>
                            </div>
                            <!-- Metrik 4: Coklat Pramuka -->
                            <div class="bg-white p-3.5 rounded-xl border border-[#E8DCD0] shadow-2xs">
                                <span class="block text-3xl font-black text-[#61381E] font-mono">100%</span>
                                <span class="text-xs font-semibold text-stone-700">Bukti Faktual</span>
                            </div>
                        </div>

                        <!-- Pengumuman Singkat -->
                        <div class="bg-white p-3.5 rounded-xl border border-stone-200 text-xs text-slate-700 leading-relaxed">
                            <span class="font-bold text-[#61381E]">Penting untuk Pengurus Ranting:</span> Seluruh berkas SK, laporan pertanggungjawaban, dan foto kegiatan wajib dipersiapkan sebelum batas waktu pengunggahan berakhir.
                        </div>

                        <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                            <span>Target: 40 Kecamatan</span>
                            <button type="button" @click="loginModalOpen = true" class="text-[#61381E] font-bold hover:underline cursor-pointer">
                                Pilih Ranting untuk Masuk →
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- BAGIAN 2: TAHAPAN PENILAIAN PH-2530 (STEPPER INTERAKTIF SEIMBANG) -->
    <!-- ========================================================================= -->
    <section id="alur" class="py-16 bg-[#FAF8F5] border-b border-stone-200"
             x-data="{
                 activeStep: 1,
                 steps: [
                     {
                         num: 1,
                         title: 'Aktivasi Akun & PIN Ranting',
                         short: 'Aktivasi Akun',
                         theme: 'brown',
                         pic: 'Sekretariat Kwarcab Bogor & Ketua/Sekretaris Kwarran',
                         deadline: 'Awal Periode Penilaian',
                         docs: 'Surat Keputusan (SK) Pengurus Kwarran & KTA SIPA Pramuka',
                         notes: 'Kwarran menerima kode PIN resmi 6 digit untuk login. Jaga kerahasiaan PIN ranting Anda.'
                     },
                     {
                         num: 2,
                         title: 'Pengisian Evaluasi Mandiri (116 Poin)',
                         short: 'Evaluasi Mandiri',
                         theme: 'green',
                         pic: 'Tim Penilai Internal Kwarran',
                         deadline: 'Tahap 1 Pengisian Online',
                         docs: 'Notulen Musran/Raker, Program Kerja Ranting, Inventaris Kantor',
                         notes: 'Isi formulir secara objektif sesuai kegiatan nyata. Skor mandiri menjadi acuan awal asesor.'
                     },
                     {
                         num: 3,
                         title: 'Unggah Berkas Bukti & Eviden Faktual',
                         short: 'Unggah Berkas',
                         theme: 'brown',
                         pic: 'Admin & Operator Kwarran',
                         deadline: 'Batas Akhir Upload Berkas',
                         docs: 'Scan SK asli bertandatangan, laporan kas keuangan, foto dokumentasi kegiatan',
                         notes: 'Format dokumen diutamakan PDF atau foto beresolusi jelas agar mudah diperiksa tim asesor.'
                     },
                     {
                         num: 4,
                         title: 'Verifikasi Asesor & Sidang Pleno Tergiat',
                         short: 'Verifikasi Asesor',
                         theme: 'green',
                         pic: 'Komisi Evaluasi Tergiat (KET) Kwarcab Bogor',
                         deadline: 'Sidang Akhir Kwarcab',
                         docs: 'Berita Acara Verifikasi, Lembar Scoring Asesor, SK Penetapan Kwarcab',
                         notes: 'Penetapan predikat Tergiat I, II, dan III diumumkan secara resmi pada peringatan Hari Pramuka.'
                     }
                 ]
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-8">
                <span class="text-xs font-bold uppercase tracking-wider text-[#61381E]">Alur Pelaksanaan</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                    Tahapan Penilaian Kwartir Tergiat
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2">
                    Klik setiap tahapan di bawah untuk melihat rincian dokumen yang harus disiapkan dan penanggung jawabnya.
                </p>
            </div>

            <!-- Tab Stepper: 4 Langkah Bergantian Coklat & Hijau -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
                <template x-for="step in steps" :key="step.num">
                    <button type="button" 
                            @click="activeStep = step.num"
                            :class="activeStep === step.num 
                                ? (step.theme === 'brown' ? 'bg-white border-[#61381E] text-[#61381E] ring-2 ring-[#61381E]/20 shadow-xs' : 'bg-white border-[#1E5631] text-[#1E5631] ring-2 ring-[#1E5631]/20 shadow-xs')
                                : 'bg-white/80 border-stone-200 text-slate-600 hover:bg-white hover:border-stone-300'"
                            class="p-4 rounded-xl border text-left transition cursor-pointer flex flex-col justify-between focus:outline-none">
                        <div class="flex items-center justify-between mb-2">
                            <span :class="step.theme === 'brown' ? 'bg-[#61381E] text-white' : 'bg-[#1E5631] text-white'"
                                  class="w-7 h-7 rounded-lg text-xs font-bold flex items-center justify-center font-mono"
                                  x-text="step.num"></span>
                            <span x-show="activeStep === step.num" class="text-[11px] font-bold"
                                  :class="step.theme === 'brown' ? 'text-[#61381E]' : 'text-[#1E5631]'">Dipilih</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-400 font-medium" x-text="'Tahap ' + step.num"></span>
                            <h3 class="text-sm font-bold" x-text="step.short"></h3>
                        </div>
                    </button>
                </template>
            </div>

            <!-- Detail Tahap Terpilih -->
            <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-7 shadow-2xs">
                <template x-for="step in steps" :key="step.num">
                    <div x-show="activeStep === step.num" class="space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-stone-200 gap-3">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-[#784421]" x-text="'Rincian Tahap ' + step.num"></span>
                                <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mt-0.5" x-text="step.title"></h3>
                            </div>
                            <div class="inline-flex items-center gap-2 bg-[#FAF8F5] px-3.5 py-1.5 rounded-lg border border-stone-200 text-xs font-semibold text-slate-700 self-start sm:self-auto">
                                <span>Target Waktu:</span>
                                <span class="text-slate-900 font-bold" x-text="step.deadline"></span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                            <div class="bg-[#FAF8F5] p-4 rounded-xl border border-stone-200">
                                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Penanggung Jawab (PIC)</span>
                                <p class="text-sm font-semibold text-slate-900" x-text="step.pic"></p>
                            </div>

                            <div class="bg-[#FAF8F5] p-4 rounded-xl border border-stone-200">
                                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Dokumen yang Disiapkan</span>
                                <p class="text-sm font-semibold text-slate-900" x-text="step.docs"></p>
                            </div>

                            <div class="p-4 rounded-xl border"
                                 :class="step.theme === 'brown' ? 'bg-[#FDF9F5] border-[#EAD7C5] text-[#5C3720]' : 'bg-[#F2F8F4] border-[#CCE5D4] text-[#143D22]'">
                                <span class="block text-xs font-bold uppercase tracking-wide mb-1">Petunjuk Khusus</span>
                                <p class="text-xs sm:text-sm font-medium" x-text="step.notes"></p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <button type="button" 
                                    @click="activeStep = activeStep > 1 ? activeStep - 1 : 4"
                                    class="text-xs font-bold text-slate-600 hover:text-slate-900 px-3 py-1.5 rounded-md hover:bg-stone-100 transition">
                                ← Tahap Sebelumnya
                            </button>
                            <button type="button" 
                                    @click="activeStep = activeStep < 4 ? activeStep + 1 : 1"
                                    class="text-xs font-bold text-[#61381E] hover:text-[#422513] px-3 py-1.5 rounded-md hover:bg-[#F5EDE4] transition">
                                Tahap Berikutnya →
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- BAGIAN 3: SIMULASI & KALKULATOR SKOR MANDIRI (50:50 COKLAT & HIJAU) -->
    <!-- ========================================================================= -->
    <section id="simulasi" class="py-16 bg-white border-b border-stone-200"
             x-data="{
                 scores: {
                     organisasi: 85,
                     keuangan: 80,
                     humas: 75,
                     kepramukaan: 90,
                     diklat: 80
                 },
                 weights: {
                     organisasi: 10,
                     keuangan: 10,
                     humas: 10,
                     kepramukaan: 15,
                     diklat: 15
                 },
                 get calculatedWeightedTotal() {
                     let total = 0;
                     total += (this.scores.organisasi / 100) * this.weights.organisasi;
                     total += (this.scores.keuangan / 100) * this.weights.keuangan;
                     total += (this.scores.humas / 100) * this.weights.humas;
                     total += (this.scores.kepramukaan / 100) * this.weights.kepramukaan;
                     total += (this.scores.diklat / 100) * this.weights.diklat;
                     return Math.round(total * 10) / 10;
                 },
                 get maxPossibleScore() {
                     return 60;
                 },
                 get normalizedPercent() {
                     return Math.round((this.calculatedWeightedTotal / this.maxPossibleScore) * 100);
                 },
                 get tierInfo() {
                     const p = this.normalizedPercent;
                     if (p >= 85) {
                         return {
                             title: 'Potensi Tergiat I (Pita Emas)',
                             badge: 'Predikat Sangat Unggul',
                             color: 'text-amber-900 bg-amber-50 border-amber-300',
                             desc: 'Dokumen bukti dan kelengkapan ranting Anda sangat kuat. Berpeluang memperebutkan peringkat pertama di Kwarcab Bogor.'
                         };
                     } else if (p >= 70) {
                         return {
                             title: 'Potensi Tergiat II (Pita Perak)',
                             badge: 'Predikat Unggul',
                             color: 'text-slate-900 bg-slate-100 border-slate-300',
                             desc: 'Kinerja ranting Anda mantap. Tambah berkas kegiatan pelatihan dan pengabdian masyarakat untuk mengejar Pita Emas.'
                         };
                     } else if (p >= 55) {
                         return {
                             title: 'Potensi Tergiat III (Pita Perunggu)',
                             badge: 'Predikat Baik',
                             color: 'text-[#61381E] bg-[#F5EDE4] border-[#DECFC2]',
                             desc: 'Syarat dasar ranting telah terpenuhi. Tingkatkan penataan pembukuan kas dan kelengkapan KTA SIPA.'
                         };
                     } else {
                         return {
                             title: 'Perlu Penguatan Berkas Ranting',
                             badge: 'Tahap Pembinaan',
                             color: 'text-rose-900 bg-rose-50 border-rose-200',
                             desc: 'Skor masih di bawah standar tergiat. Pengurus disarankan berkoordinasi dengan andalan cabang untuk pendampingan.'
                         };
                     }
                 },
                 setPreset(val) {
                     this.scores.organisasi = val;
                     this.scores.keuangan = val;
                     this.scores.humas = val;
                     this.scores.kepramukaan = val;
                     this.scores.diklat = val;
                     $dispatch('notify', 'Preset kesiapan ' + val + '% diterapkan ke kalkulator');
                 },
                 copySimulationSummary() {
                     const summary = 'Estimasi SAURAN: Total Nilai ' + this.calculatedWeightedTotal + ' / ' + this.maxPossibleScore + ' (' + this.normalizedPercent + '%) - ' + this.tierInfo.title;
                     navigator.clipboard.writeText(summary);
                     $dispatch('notify', 'Ringkasan estimasi berhasil disalin ke clipboard');
                 }
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC] text-xs font-bold mb-2">
                    <span>Fitur Interaktif Pengurus Ranting</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Kalkulator dan Simulasi Skor Mandiri
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2">
                    Uji perkiraan nilai kwartir ranting Anda secara mandiri sebelum dinilai langsung oleh tim asesor Kwarcab. Geser persentase kesiapan berkas pada 5 bidang di bawah ini.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Kolom Kiri: 5 Slider Bidang -->
                <div class="lg:col-span-7 bg-[#FAF8F5] rounded-2xl border border-stone-200 p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between pb-3 border-b border-stone-200 gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Persentase Kesiapan Berkas</span>
                        
                        <div class="flex items-center gap-1.5 text-xs">
                            <span class="text-slate-500 font-medium hidden sm:inline">Preset:</span>
                            <button type="button" @click="setPreset(100)" class="px-2 py-1 rounded bg-white hover:bg-stone-100 border border-stone-200 font-semibold text-slate-700">100%</button>
                            <button type="button" @click="setPreset(75)" class="px-2 py-1 rounded bg-white hover:bg-stone-100 border border-stone-200 font-semibold text-slate-700">75%</button>
                            <button type="button" @click="setPreset(50)" class="px-2 py-1 rounded bg-white hover:bg-stone-100 border border-stone-200 font-semibold text-slate-700">50%</button>
                            <button type="button" @click="setPreset(0)" class="px-2 py-1 rounded bg-white hover:bg-stone-100 border border-stone-200 font-semibold text-slate-700">Reset</button>
                        </div>
                    </div>

                    <!-- Slider 1: Organisasi (Hijau) -->
                    <div class="space-y-1.5 bg-white p-4 rounded-xl border border-stone-200">
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-bold text-slate-900">1. Bidang Organisasi <span class="text-slate-400 font-normal">(Bobot 10%)</span></span>
                            <span class="font-mono font-bold text-[#1E5631] text-sm" x-text="scores.organisasi + '%'"></span>
                        </div>
                        <input type="range" min="0" max="100" step="5" x-model="scores.organisasi" class="w-full accent-[#1E5631] cursor-pointer">
                        <div class="flex justify-between text-[11px] text-slate-400">
                            <span>0%</span>
                            <span>Kontribusi: <strong class="text-slate-700 font-mono" x-text="((scores.organisasi/100) * weights.organisasi).toFixed(1) + ' poin'"></strong></span>
                            <span>100%</span>
                        </div>
                    </div>

                    <!-- Slider 2: Keuangan & Sarana (Coklat) -->
                    <div class="space-y-1.5 bg-white p-4 rounded-xl border border-stone-200">
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-bold text-slate-900">2. Bidang Keuangan & Sarana <span class="text-slate-400 font-normal">(Bobot 10%)</span></span>
                            <span class="font-mono font-bold text-[#61381E] text-sm" x-text="scores.keuangan + '%'"></span>
                        </div>
                        <input type="range" min="0" max="100" step="5" x-model="scores.keuangan" class="w-full accent-[#61381E] cursor-pointer">
                        <div class="flex justify-between text-[11px] text-slate-400">
                            <span>0%</span>
                            <span>Kontribusi: <strong class="text-slate-700 font-mono" x-text="((scores.keuangan/100) * weights.keuangan).toFixed(1) + ' poin'"></strong></span>
                            <span>100%</span>
                        </div>
                    </div>

                    <!-- Slider 3: Humas & Abdimas (Hijau) -->
                    <div class="space-y-1.5 bg-white p-4 rounded-xl border border-stone-200">
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-bold text-slate-900">3. Bidang Humas & Abdimas <span class="text-slate-400 font-normal">(Bobot 10%)</span></span>
                            <span class="font-mono font-bold text-[#1E5631] text-sm" x-text="scores.humas + '%'"></span>
                        </div>
                        <input type="range" min="0" max="100" step="5" x-model="scores.humas" class="w-full accent-[#1E5631] cursor-pointer">
                        <div class="flex justify-between text-[11px] text-slate-400">
                            <span>0%</span>
                            <span>Kontribusi: <strong class="text-slate-700 font-mono" x-text="((scores.humas/100) * weights.humas).toFixed(1) + ' poin'"></strong></span>
                            <span>100%</span>
                        </div>
                    </div>

                    <!-- Slider 4: Bina Muda & Saka (Coklat) -->
                    <div class="space-y-1.5 bg-white p-4 rounded-xl border border-stone-200">
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-bold text-slate-900">4. Bidang Kepramukaan & Saka <span class="text-slate-400 font-normal">(Bobot 15%)</span></span>
                            <span class="font-mono font-bold text-[#61381E] text-sm" x-text="scores.kepramukaan + '%'"></span>
                        </div>
                        <input type="range" min="0" max="100" step="5" x-model="scores.kepramukaan" class="w-full accent-[#61381E] cursor-pointer">
                        <div class="flex justify-between text-[11px] text-slate-400">
                            <span>0%</span>
                            <span>Kontribusi: <strong class="text-slate-700 font-mono" x-text="((scores.kepramukaan/100) * weights.kepramukaan).toFixed(1) + ' poin'"></strong></span>
                            <span>100%</span>
                        </div>
                    </div>

                    <!-- Slider 5: Diklat & Litbang (Hijau) -->
                    <div class="space-y-1.5 bg-white p-4 rounded-xl border border-stone-200">
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-bold text-slate-900">5. Bidang Diklat & Litbang <span class="text-slate-400 font-normal">(Bobot 15%)</span></span>
                            <span class="font-mono font-bold text-[#1E5631] text-sm" x-text="scores.diklat + '%'"></span>
                        </div>
                        <input type="range" min="0" max="100" step="5" x-model="scores.diklat" class="w-full accent-[#1E5631] cursor-pointer">
                        <div class="flex justify-between text-[11px] text-slate-400">
                            <span>0%</span>
                            <span>Kontribusi: <strong class="text-slate-700 font-mono" x-text="((scores.diklat/100) * weights.diklat).toFixed(1) + ' poin'"></strong></span>
                            <span>100%</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Kotak Hasil Prediksi (Coklat Pramuka Tua) -->
                <div class="lg:col-span-5 space-y-4 sticky top-28">
                    <div class="bg-[#382214] text-white rounded-2xl p-6 sm:p-7 shadow-md border border-[#2D1B0F] space-y-6">
                        <div class="flex justify-between items-center pb-4 border-b border-stone-700">
                            <div>
                                <span class="text-xs text-[#D8B48D] font-bold uppercase tracking-wider">Hasil Prediksi Ranting</span>
                                <h3 class="text-base font-bold text-white">Kalkulasi Mandiri SAURAN</h3>
                            </div>
                            <span class="text-xs px-2.5 py-1 rounded bg-white/10 text-stone-200 font-mono" x-text="normalizedPercent + '% Kesiapan'"></span>
                        </div>

                        <!-- Angka Besar Bersih -->
                        <div class="text-center py-2 space-y-1">
                            <span class="text-xs text-stone-300 font-medium">Total Skor Bobot Terkumpul</span>
                            <div class="flex items-baseline justify-center gap-2">
                                <span class="text-5xl sm:text-6xl font-black font-mono tracking-tight text-white" x-text="calculatedWeightedTotal"></span>
                                <span class="text-xl text-stone-400 font-mono">/ 60.0</span>
                            </div>
                            <p class="text-xs text-stone-300">
                                Skala persentase: <strong class="text-emerald-300 font-mono" x-text="normalizedPercent + ' / 100'"></strong>
                            </p>
                        </div>

                        <!-- Bar Kemajuan -->
                        <div class="space-y-1.5">
                            <div class="w-full h-3 bg-stone-800 rounded-full overflow-hidden p-0.5 border border-stone-700">
                                <div class="h-full rounded-full transition-all duration-300"
                                     :class="normalizedPercent >= 85 ? 'bg-amber-400' : (normalizedPercent >= 70 ? 'bg-emerald-400' : 'bg-stone-300')"
                                     :style="'width: ' + normalizedPercent + '%'"></div>
                            </div>
                            <div class="flex justify-between text-[10px] text-stone-400 font-mono">
                                <span>0</span>
                                <span>55 (Cukup)</span>
                                <span>70 (Baik)</span>
                                <span>85 (Tergiat I)</span>
                            </div>
                        </div>

                        <!-- Kotak Status Predikat -->
                        <div class="p-4 rounded-xl border text-xs" :class="tierInfo.color">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold uppercase tracking-wide text-[11px]" x-text="tierInfo.badge"></span>
                                <span class="font-bold">Status</span>
                            </div>
                            <h4 class="text-base font-bold mb-1" x-text="tierInfo.title"></h4>
                            <p class="text-[12px] opacity-90 leading-relaxed" x-text="tierInfo.desc"></p>
                        </div>

                        <!-- Tombol Interaktif -->
                        <div class="pt-2 space-y-2">
                            <button type="button" 
                                    @click="copySimulationSummary()"
                                    class="w-full py-2.5 px-4 rounded-lg text-xs font-bold bg-white/10 hover:bg-white/20 text-white transition flex items-center justify-center gap-2 cursor-pointer border border-white/20">
                                <span>Salin Ringkasan Estimasi</span>
                            </button>
                            <button type="button" 
                                    @click="loginModalOpen = true"
                                    class="w-full py-3 px-4 rounded-lg text-xs font-bold bg-[#1E5631] hover:bg-[#153e23] text-white transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                                <span>Masuk ke Akun untuk Penilaian Asli →</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- BAGIAN 4: INSTRUMEN 116 INDIKATOR (PENGELOMPOKAN SUBGRUP INTERAKTIF & BERSIH) -->
    <!-- ========================================================================= -->
    <section id="instrumen" class="py-16 bg-[#FAF8F5] border-b border-stone-200"
             x-data="{
                 activeCategory: 'organisasi',
                 activeSubgroup: 'all',
                 searchQuery: '',
                 collapsedGroups: {},
                 indicators: @js($indicators ?? []),
                 categories: @js($categories ?? []),

                 get currentCategory() {
                     return this.categories.find(c => c.id === this.activeCategory) || this.categories[0];
                 },

                 get categorySubgroups() {
                     return this.currentCategory?.subgroups || [];
                 },

                 get currentCategoryIndicators() {
                     if (this.searchQuery.trim()) {
                         const q = this.searchQuery.toLowerCase();
                         return this.indicators.filter(i => 
                             i.name.toLowerCase().includes(q) || 
                             i.eviden.toLowerCase().includes(q) || 
                             i.no.toString().includes(q) ||
                             (i.subgroup && i.subgroup.toLowerCase().includes(q))
                         );
                     }
                     return this.indicators.filter(i => i.cat === this.activeCategory);
                 },

                 get groupedList() {
                     const list = this.currentCategoryIndicators;
                     const groups = {};
                     
                     list.forEach(item => {
                         const groupName = item.subgroup || 'Lainnya';
                         if (!groups[groupName]) {
                             groups[groupName] = {
                                 title: groupName,
                                 items: [],
                                 totalPoints: 0
                             };
                         }
                         groups[groupName].items.push(item);
                         groups[groupName].totalPoints += item.points;
                     });

                     let result = Object.values(groups);
                     if (this.activeSubgroup !== 'all' && !this.searchQuery.trim()) {
                         result = result.filter(g => g.title === this.activeSubgroup);
                     }
                     return result;
                 },

                 get totalMatchingCount() {
                     return this.groupedList.reduce((acc, g) => acc + g.items.length, 0);
                 },

                 toggleGroup(groupTitle) {
                     this.collapsedGroups[groupTitle] = !this.collapsedGroups[groupTitle];
                 },

                 isGroupCollapsed(groupTitle) {
                     if (this.searchQuery.trim()) return false;
                     return !!this.collapsedGroups[groupTitle];
                 },

                 getSubgroupCount(subgroupName) {
                     return this.indicators.filter(i => i.cat === this.activeCategory && i.subgroup === subgroupName).length;
                 },

                 copyRequirement(item) {
                     const text = item.name + ' (' + item.points + ' Poin). Dokumen Bukti: ' + item.eviden;
                     navigator.clipboard.writeText(text);
                     $dispatch('notify', 'Syarat bukti butir #' + item.no + ' disalin');
                 }
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8">
                <span class="text-xs font-bold uppercase tracking-wider text-[#61381E]">Daftar Standar Bukti</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                    Instrumen 116 Indikator Penilaian
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2">
                    Pilih bidang dan klaster di bawah untuk memeriksa rincian butir penilaian. Dokumen bukti fisik diunggah pengurus ranting saat sesi evaluasi dibuka.
                </p>
            </div>

            <!-- Tab Pemilih 5 Bidang (Coklat Pramuka & Hijau) -->
            <div class="flex flex-wrap items-center gap-2 mb-4 border-b border-stone-200 pb-3">
                <template x-for="cat in categories" :key="cat.id">
                    <button type="button" 
                            @click="activeCategory = cat.id; activeSubgroup = 'all'; searchQuery = ''"
                            :class="activeCategory === cat.id 
                                ? 'bg-[#61381E] text-white shadow-xs font-bold' 
                                : 'bg-white text-slate-700 hover:bg-stone-100 border border-stone-200 font-semibold'"
                            class="px-4 py-2.5 rounded-lg text-xs sm:text-sm transition cursor-pointer flex items-center gap-2 focus:outline-none">
                        <span x-text="cat.name"></span>
                        <span :class="activeCategory === cat.id ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-600'"
                              class="text-[11px] px-1.5 py-0.5 rounded font-mono font-bold" 
                              x-text="cat.weight + '%'"></span>
                    </button>
                </template>
            </div>

            <!-- Filter Subgrup (Pill Klaster) & Bilah Pencarian -->
            <div class="bg-white p-4 rounded-xl border border-stone-200 shadow-2xs mb-6 space-y-3">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    
                    <!-- Pill Filter Subgrup -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-xs font-bold text-slate-500 mr-1 hidden sm:inline">Klaster:</span>
                        
                        <!-- Pilihan: Semua Subgrup -->
                        <button type="button"
                                @click="activeSubgroup = 'all'"
                                :class="activeSubgroup === 'all' 
                                    ? 'bg-[#1E5631] text-white font-bold shadow-2xs' 
                                    : 'bg-stone-100 hover:bg-stone-200 text-slate-700 font-medium'"
                                class="px-3 py-1.5 rounded-md text-xs transition cursor-pointer flex items-center gap-1.5">
                            <span>Semua Klaster</span>
                            <span :class="activeSubgroup === 'all' ? 'bg-white/20 text-white' : 'bg-white text-slate-600'"
                                  class="text-[10px] px-1.5 py-0.2 rounded font-mono font-bold"
                                  x-text="currentCategory.total_indicators"></span>
                        </button>

                        <!-- Pilihan Masing-masing Subgrup -->
                        <template x-for="sg in categorySubgroups" :key="sg">
                            <button type="button"
                                    @click="activeSubgroup = sg"
                                    :class="activeSubgroup === sg 
                                        ? 'bg-[#1E5631] text-white font-bold shadow-2xs' 
                                        : 'bg-stone-100 hover:bg-stone-200 text-slate-700 font-medium'"
                                    class="px-3 py-1.5 rounded-md text-xs transition cursor-pointer flex items-center gap-1.5">
                                <span x-text="sg"></span>
                                <span :class="activeSubgroup === sg ? 'bg-white/20 text-white' : 'bg-white text-slate-600'"
                                      class="text-[10px] px-1.5 py-0.2 rounded font-mono font-bold"
                                      x-text="getSubgroupCount(sg)"></span>
                            </button>
                        </template>
                    </div>

                    <!-- Input Pencarian -->
                    <div class="relative w-full lg:w-80 shrink-0">
                        <input type="text" 
                               x-model="searchQuery" 
                               placeholder="Cari butir atau dokumen bukti..." 
                               class="w-full pl-9 pr-8 py-2 text-xs rounded-lg border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#61381E]">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <button type="button" 
                                x-show="searchQuery.trim()" 
                                @click="searchQuery = ''"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs cursor-pointer">
                            ✕
                        </button>
                    </div>
                </div>

                <!-- Info Status Baris -->
                <div class="flex items-center justify-between text-xs text-slate-500 pt-2 border-t border-stone-100">
                    <span x-text="currentCategory.desc"></span>
                    <span class="shrink-0 font-medium ml-2">
                        Menampilkan <strong class="text-slate-900 font-mono" x-text="totalMatchingCount"></strong> butir
                    </span>
                </div>
            </div>

            <!-- Daftar Indikator Berdasarkan Klaster / Subgrup -->
            <div class="space-y-4">
                <template x-for="group in groupedList" :key="group.title">
                    <div class="bg-white rounded-xl border border-stone-200 overflow-hidden shadow-2xs">
                        
                        <!-- Header Klaster / Subgrup (Collapsible) -->
                        <button type="button"
                                @click="toggleGroup(group.title)"
                                class="w-full bg-[#FAF8F5] hover:bg-[#F5EDE4]/60 px-5 py-3.5 border-b border-stone-200 flex items-center justify-between gap-3 text-left transition cursor-pointer focus:outline-none">
                            <div class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-stone-500 transition-transform duration-200"
                                     :class="isGroupCollapsed(group.title) ? '-rotate-90' : 'rotate-0'"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                                <span class="font-bold text-sm text-slate-900" x-text="group.title"></span>
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-stone-200/70 text-slate-700 font-mono"
                                      x-text="group.items.length + ' Butir'"></span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="text-xs font-mono font-bold text-[#1E5631] bg-[#EAF3ED] border border-[#C4DFCC] px-2 py-0.5 rounded"
                                      x-text="'Subtotal: ' + group.totalPoints + ' Poin'"></span>
                                <span class="text-[11px] text-slate-400 hidden sm:inline"
                                      x-text="isGroupCollapsed(group.title) ? 'Buka' : 'Tutup'"></span>
                            </div>
                        </button>

                        <!-- Baris Daftar Indikator di dalam Klaster -->
                        <div x-show="!isGroupCollapsed(group.title)" class="divide-y divide-stone-200">
                            <template x-for="item in group.items" :key="item.cat + '-' + item.no">
                                <div class="p-4 sm:p-5 hover:bg-[#FAF8F5] transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <!-- Kolom Kiri: Nomor & Nama Butir + Syarat Dokumen Fisik -->
                                    <div class="space-y-1 sm:max-w-3xl">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-7 h-7 rounded-md bg-[#FAF8F5] border border-stone-200 text-slate-700 text-xs font-bold flex items-center justify-center font-mono shrink-0" 
                                                  x-text="item.no < 10 ? '0' + item.no : item.no"></span>
                                            <h4 class="text-sm font-bold text-slate-900" x-text="item.name"></h4>
                                        </div>
                                        <div class="pl-9 text-xs text-slate-600 leading-relaxed">
                                            <span class="font-semibold text-slate-500">Dokumen Bukti Wajib:</span> 
                                            <span class="text-slate-700" x-text="item.eviden"></span>
                                        </div>
                                    </div>

                                    <!-- Kolom Kanan: Poin Nilai & Tombol Salin -->
                                    <div class="pl-9 sm:pl-0 flex items-center gap-2.5 shrink-0 self-start sm:self-center">
                                        <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC]" 
                                              x-text="item.points + ' Poin'"></span>
                                        <button type="button" 
                                                @click="copyRequirement(item)"
                                                title="Salin rincian syarat bukti"
                                                class="p-1.5 rounded text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <div x-show="groupedList.length === 0" class="bg-white rounded-xl border border-stone-200 p-12 text-center text-xs text-slate-400">
                    Tidak ditemukan indikator yang cocok dengan kata kunci pencarian.
                </div>
            </div>
        </div>
    </section>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- BAGIAN 5: TIM PENILAI / KOMISI EVALUASI TERGIAT (KET) -->
    <!-- ========================================================================= -->
    <section id="komisi" class="py-16 bg-[#FAF8F5] border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <span class="text-xs font-bold uppercase tracking-wider text-[#61381E]">Penyelenggara Penilaian</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                    Tim Penilai (Komisi Evaluasi Tergiat)
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2">
                    Susunan tim penilai resmi Kwarcab Gerakan Pramuka Kabupaten Bogor yang bertugas menguji dan memverifikasi dokumen fisik setiap kwartir ranting.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($committee as $index => $person)
                    <div class="bg-white p-5 rounded-xl border border-stone-200 shadow-2xs space-y-3">
                        <div class="flex items-center gap-3">
                            @if($index === 0)
                                <img src="{{ asset('images/asesor_0.png') }}" 
                                     alt="{{ $person['name'] }}" 
                                     class="w-12 h-12 rounded-xl object-cover border border-stone-200 shrink-0">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-[#FAF8F5] text-[#61381E] font-black text-sm flex items-center justify-center font-mono border border-stone-200 shrink-0">
                                    {{ $person['initials'] }}
                                </div>
                            @endif
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 leading-tight">{{ $person['name'] }}</h3>
                                <p class="text-xs font-semibold text-[#1E5631] mt-0.5">{{ $person['role'] }}</p>
                                <p class="text-[11px] text-slate-500">{{ $person['position'] }}</p>
                            </div>
                        </div>
                        <div class="pt-2 border-t border-stone-100 text-xs text-slate-600 leading-relaxed">
                            {{ $person['duty'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- BAGIAN 6: TANYA JAWAB (FAQ) & BANTUAN -->
    <!-- ========================================================================= -->
    <section id="bantuan" class="py-16 bg-white"
             x-data="{
                 activeFaq: 0
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                
                <div class="lg:col-span-5 space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#61381E]">Bantuan & Panduan</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        Pertanyaan yang Sering Diajukan
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Temukan jawaban seputar teknis pengisian evaluasi mandiri, syarat dokumen bukti, dan jadwal penilaian SAURAN.
                    </p>

                    <div class="bg-[#FAF8F5] p-5 rounded-2xl border border-stone-200 space-y-3 text-xs text-slate-700">
                        <h3 class="font-bold text-slate-900 text-sm">Butuh Bantuan Langsung?</h3>
                        <p class="leading-relaxed">
                            Bagi pengurus kwartir ranting yang memerlukan bantuan aktivasi akun atau asistensi kelengkapan berkas bukti, silakan hubungi tim sekretariat:
                        </p>
                        <div class="space-y-1.5 pt-1 text-slate-600">
                            <p>📍 <strong>Alamat:</strong> Graha Pandu Kwarcab Kabupaten Bogor</p>
                            <p>📞 <strong>Layanan:</strong> Bidang Kominfo Kwarcab Bogor</p>
                            <p>⏰ <strong>Waktu:</strong> Senin – Jumat (08.00 – 16.00 WIB)</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-3">
                    @foreach($faqs as $i => $faq)
                        <div class="bg-[#FAF8F5] rounded-xl border border-stone-200 overflow-hidden">
                            <button type="button" 
                                    @click="activeFaq = (activeFaq === {{ $i }} ? null : {{ $i }})"
                                    class="w-full p-4 text-left font-bold text-sm text-slate-900 flex justify-between items-center hover:bg-stone-100 transition focus:outline-none">
                                <span>{{ $faq['q'] }}</span>
                                <svg class="w-4 h-4 text-slate-400 transition-transform" 
                                     :class="activeFaq === {{ $i }} ? 'rotate-180 text-[#61381E]' : ''" 
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="activeFaq === {{ $i }}" 
                                 x-cloak 
                                 class="p-4 pt-1 text-xs sm:text-sm text-slate-600 border-t border-stone-200 leading-relaxed bg-white">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>

</x-layouts.app>