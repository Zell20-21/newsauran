<x-layouts.app :kwarranList="$kwarranList">

    <!-- ========================================================================= -->
    <!-- BAGIAN 1: HERO PORTAL EVALUASI (EDITORIAL & TASK-ORIENTED, ZERO SLOP) -->
    <!-- ========================================================================= -->
    <section id="tentang" class="bg-white border-b border-stone-200 py-10 md:py-16"
             x-data="{
                 heroKwarranQuery: '',
                 heroKwarrans: @js($kwarranList ?? []),
                 heroCategories: @js($categories ?? []),
                 get matchingHeroKwarrans() {
                     const q = this.heroKwarranQuery.trim().toLowerCase();
                     if (!q) return [];
                     return this.heroKwarrans.filter(k =>
                         k.name.toLowerCase().includes(q) ||
                         k.district.toLowerCase().includes(q)
                     ).slice(0, 5);
                 },
                 jumpToCategory(catId) {
                     const el = document.getElementById('instrumen');
                     if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                     $dispatch('open-category', catId);
                 }
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                
                <!-- Kolom Kiri: Pernyataan Fungsi, Aksi Utama & Angka Dasar -->
                <div class="lg:col-span-7 space-y-6 pt-1">
                    <div class="border-l-2 border-[#1E5631] pl-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#61381E]">
                            Kwartir Cabang Gerakan Pramuka Kabupaten Bogor · PH-2530
                        </p>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[2.6rem] font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                        Evaluasi mandiri dan verifikasi bukti kegiatan Kwartir Ranting.
                    </h1>

                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl">
                        Sistem Analisis Unggulan Ranting (<strong class="font-semibold text-slate-800">SAURAN</strong>) mendukung penilaian Kwartir Ranting Tergiat se-Kabupaten Bogor dengan semangat <em class="italic font-medium text-[#61381E]">Ngukur Prestasi, Nguatkeun Kolaborasi</em>. Pengurus dapat meninjau syarat berkas pada 116 indikator dan mengunggah dokumen bukti kegiatan secara terstruktur.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="px-5 py-3 rounded-md text-sm font-semibold text-white bg-[#1E5631] hover:bg-[#164326] transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#1E5631] focus:ring-offset-2">
                            Masuk Akun Ranting
                        </button>
                        <a href="#instrumen" 
                           class="px-5 py-3 rounded-md text-sm font-semibold text-slate-800 bg-white hover:bg-stone-50 border border-stone-300 transition focus:outline-none focus:ring-2 focus:ring-stone-400">
                            Periksa 116 Indikator
                        </a>
                    </div>

                    <!-- Metadata Institusional Ringkas (Non-Duplikatif) -->
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-8 pt-6 border-t border-stone-200 max-w-xl text-xs">
                        <div>
                            <dt class="text-stone-500 font-medium">Cakupan Evaluasi</dt>
                            <dd class="text-sm font-bold text-slate-900 mt-0.5">40 Kwartir Ranting Kecamatan</dd>
                        </div>
                        <div class="sm:border-l sm:border-stone-200 sm:pl-8">
                            <dt class="text-stone-500 font-medium">Tim Verifikator</dt>
                            <dd class="text-sm font-bold text-slate-900 mt-0.5">Komisi Evaluasi Tergiat (KET) Kwarcab</dd>
                        </div>
                    </dl>
                </div>

                <!-- Kolom Kanan: Panel Fungsional Pencari Ranting & Daftar Bobot 5 Bidang -->
                <div class="lg:col-span-5">
                    <div class="border border-stone-300 rounded-lg bg-white overflow-hidden">
                        
                        <!-- Header Panel -->
                        <div class="bg-[#382214] px-5 py-3.5 flex items-center justify-between">
                            <h2 class="text-sm font-bold text-white tracking-tight">Akses Cepat &amp; Komposisi Bidang</h2>
                            <span class="text-xs font-mono text-[#D8B48D]">Periode {{ date('Y') }}</span>
                        </div>

                        <!-- Pencari Langsung Kwartir Ranting -->
                        <div class="p-4 sm:p-5 bg-[#FAF8F5] border-b border-stone-200">
                            <label for="hero-kwarran-search" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Masuk cepat berdasarkan kecamatan ranting
                            </label>
                            <div class="relative">
                                <input id="hero-kwarran-search"
                                       type="text"
                                       x-model="heroKwarranQuery"
                                       placeholder="Ketik kecamatan, misal: Cibinong, Ciawi, Parung..."
                                       class="w-full px-3.5 py-2 text-xs sm:text-sm rounded-md border border-stone-300 bg-white text-slate-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-[#1E5631] focus:border-[#1E5631]">
                                <button type="button"
                                        x-show="heroKwarranQuery.trim()"
                                        x-cloak
                                        @click="heroKwarranQuery = ''"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs text-stone-400 hover:text-stone-700 cursor-pointer"
                                        aria-label="Bersihkan pencarian">
                                    Reset
                                </button>
                            </div>

                            <!-- Hasil Pencarian Langsung -->
                            <div x-show="heroKwarranQuery.trim()" x-cloak class="mt-2 border border-stone-200 rounded-md bg-white divide-y divide-stone-100">
                                <template x-for="item in matchingHeroKwarrans" :key="item.id">
                                    <button type="button"
                                            @click="$dispatch('open-login', item); heroKwarranQuery = ''"
                                            class="w-full px-3.5 py-2 text-left hover:bg-[#F2F8F4] flex items-center justify-between text-xs transition cursor-pointer">
                                        <div>
                                            <span class="font-semibold text-slate-900" x-text="item.name"></span>
                                            <span class="text-stone-500 ml-1" x-text="'· ' + item.zone_label"></span>
                                        </div>
                                        <span class="font-semibold text-[#1E5631]">Pilih →</span>
                                    </button>
                                </template>
                                <div x-show="matchingHeroKwarrans.length === 0" class="px-3.5 py-2.5 text-xs text-stone-500">
                                    Kecamatan tidak ditemukan. Periksa ejaan nama ranting.
                                </div>
                            </div>
                        </div>

                        <!-- Daftar Ringkas 5 Bidang Evaluasi (Ledger) -->
                        <div class="divide-y divide-stone-200">
                            <template x-for="cat in heroCategories" :key="cat.id">
                                <button type="button"
                                        @click="jumpToCategory(cat.id)"
                                        class="w-full px-5 py-3 text-left hover:bg-stone-50 flex items-center justify-between gap-3 transition cursor-pointer group">
                                    <div class="flex items-baseline gap-2.5 min-w-0">
                                        <span class="text-xs font-mono font-bold text-stone-400 group-hover:text-[#61381E]"
                                              x-text="'0' + cat.number"></span>
                                        <span class="text-xs sm:text-sm font-semibold text-slate-800 group-hover:text-[#61381E] truncate"
                                              x-text="cat.name"></span>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0 text-xs font-mono">
                                        <span class="text-stone-500" x-text="cat.total_indicators + ' butir'"></span>
                                        <span class="font-bold text-[#1E5631] w-9 text-right" x-text="cat.weight + '%'"></span>
                                    </div>
                                </button>
                            </template>
                        </div>

                        <!-- Baris Bawah Panel: Akses Asesor -->
                        <div class="px-5 py-3 bg-[#FAF8F5] border-t border-stone-200 flex items-center justify-between text-xs">
                            <span class="text-stone-600">Komisi Evaluasi Tergiat (KET)</span>
                            <button type="button"
                                    @click="$dispatch('open-asesor-login')"
                                    class="font-semibold text-[#61381E] hover:text-[#382214] hover:underline cursor-pointer">
                                Masuk Tim Penilai →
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
    <!-- BAGIAN 3: INSTRUMEN 116 INDIKATOR (KARTU RINGKAS & DRAWER SHEET INTERAKTIF) -->
    <!-- ========================================================================= -->
    <section id="instrumen" class="py-16 bg-white border-b border-stone-200"
             x-data="{
                 drawerOpen: false,
                 activeCategory: 'organisasi',
                 activeSubgroup: 'all',
                 searchQuery: '',
                 collapsedGroups: {},
                 indicators: @js($indicators ?? []),
                 categories: @js($categories ?? []),

                 openCategory(catId) {
                     this.activeCategory = catId;
                     this.activeSubgroup = 'all';
                     this.searchQuery = '';
                     this.drawerOpen = true;
                 },

                 closeDrawer() {
                     this.drawerOpen = false;
                 },

                 get currentCategory() {
                     return this.categories.find(c => c.id === this.activeCategory) || this.categories[0];
                 },

                 get currentCategoryIndex() {
                     return this.categories.findIndex(c => c.id === this.activeCategory);
                 },

                 goToNextCategory() {
                     const idx = this.currentCategoryIndex;
                     const nextIdx = (idx + 1) % this.categories.length;
                     this.activeCategory = this.categories[nextIdx].id;
                     this.activeSubgroup = 'all';
                     this.searchQuery = '';
                 },

                 goToPrevCategory() {
                     const idx = this.currentCategoryIndex;
                     const prevIdx = (idx - 1 + this.categories.length) % this.categories.length;
                     this.activeCategory = this.categories[prevIdx].id;
                     this.activeSubgroup = 'all';
                     this.searchQuery = '';
                 },

                 get categorySubgroups() {
                     return this.currentCategory?.subgroups || [];
                 },

                 getCategoryPoints(catId) {
                     return this.indicators.filter(i => i.cat === catId).reduce((acc, i) => acc + i.points, 0);
                 },

                 get currentCategoryIndicators() {
                     if (this.searchQuery.trim()) {
                         const q = this.searchQuery.toLowerCase();
                         return this.indicators.filter(i => 
                             (i.cat === this.activeCategory) &&
                             (i.name.toLowerCase().includes(q) || 
                             i.eviden.toLowerCase().includes(q) || 
                             i.no.toString().includes(q) ||
                             (i.subgroup && i.subgroup.toLowerCase().includes(q)))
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
             }"
             x-effect="document.body.style.overflow = drawerOpen ? 'hidden' : ''"
             @open-category.window="openCategory($event.detail)"
             @keydown.escape.window="closeDrawer()">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Bagian Instrumen -->
            <div class="max-w-3xl mb-10">
                <span class="text-xs font-bold uppercase tracking-wider text-[#61381E]">Standar Bukti &amp; Evaluasi</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Instrumen 116 Indikator Penilaian
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                    Instrumen terbagi ke dalam 5 bidang kerja resmi. Klik kartu bidang di bawah untuk membuka lembar periksa dokumen bukti fisik dan klaster kegiatan.
                </p>
            </div>

            <!-- Grid 5 Kartu Bidang Penilaian (Ringkas & Estetik) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <template x-for="cat in categories" :key="cat.id">
                    <div @click="openCategory(cat.id)"
                         tabindex="0"
                         @keydown.enter="openCategory(cat.id)"
                         class="bg-white rounded-2xl border border-stone-200 hover:border-[#61381E] p-6 shadow-2xs hover:shadow-md transition-all duration-200 cursor-pointer flex flex-col justify-between group focus:outline-none focus:ring-2 focus:ring-[#61381E]">
                        
                        <div>
                            <!-- Baris Atas Kartu: Nomor & Bobot -->
                            <div class="flex items-center justify-between mb-4">
                                <span class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-mono font-bold transition-colors"
                                      :class="cat.number % 2 === 1 
                                          ? 'bg-[#F5EDE4] text-[#61381E] group-hover:bg-[#61381E] group-hover:text-white' 
                                          : 'bg-[#EAF3ED] text-[#1E5631] group-hover:bg-[#1E5631] group-hover:text-white'"
                                      x-text="'0' + cat.number"></span>
                                
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-stone-100 text-slate-700 border border-stone-200"
                                          x-text="'Bobot ' + cat.weight + '%'"></span>
                                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded"
                                          :class="cat.number % 2 === 1 
                                              ? 'bg-[#FDF9F5] text-[#61381E] border border-[#EAD7C5]' 
                                              : 'bg-[#F2F8F4] text-[#1E5631] border border-[#CCE5D4]'"
                                          x-text="cat.total_indicators + ' Butir'"></span>
                                </div>
                            </div>

                            <!-- Judul & Deskripsi Bidang -->
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-[#61381E] transition-colors leading-snug"
                                x-text="cat.name"></h3>
                            <p class="text-xs text-slate-600 mt-2 leading-relaxed line-clamp-3"
                               x-text="cat.desc"></p>

                            <!-- Klaster / Subgrup Tags Preview -->
                            <div class="mt-4 pt-4 border-t border-stone-100">
                                <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Klaster Cakupan:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="sg in (cat.subgroups || [])" :key="sg">
                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded-md bg-stone-100/80 text-slate-700"
                                              x-text="sg"></span>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Bagian Bawah Kartu: Total Skor & CTA Klik -->
                        <div class="mt-6 pt-4 border-t border-stone-100 flex items-center justify-between text-xs">
                            <span class="font-mono font-bold text-slate-700"
                                  x-text="'Maks. ' + getCategoryPoints(cat.id).toLocaleString('id-ID') + ' Poin'"></span>
                            
                            <span class="inline-flex items-center gap-1 font-bold group-hover:translate-x-0.5 transition-transform"
                                  :class="cat.number % 2 === 1 ? 'text-[#61381E]' : 'text-[#1E5631]'">
                                <span>Buka Rincian</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- BOTTOM SHEET DRAWER (MOBILE) / SLIDE-OVER INSPECTION DIALOG (DESKTOP) -->
        <!-- ========================================================================= -->
        <div x-show="drawerOpen"
             x-cloak
             class="fixed inset-0 z-50 overflow-hidden"
             role="dialog"
             aria-modal="true"
             :aria-labelledby="'drawer-title-' + activeCategory">
            
            <!-- Backdrop Overlay Gelap -->
            <div x-show="drawerOpen"
                 x-transition:enter="transition-opacity ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeDrawer()"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

            <!-- Posisi Kontainer Sheet: Di Mobile Bottom-0, Di Desktop Center/Modal -->
            <div class="fixed inset-x-0 bottom-0 z-50 flex justify-center sm:inset-0 sm:items-center sm:p-4 pointer-events-none">
                
                <div x-show="drawerOpen"
                     x-transition:enter="transition-transform ease-out duration-300 transform"
                     x-transition:enter-start="translate-y-full sm:translate-y-4 sm:scale-95 sm:opacity-0"
                     x-transition:enter-end="translate-y-0 sm:translate-y-0 sm:scale-100 sm:opacity-100"
                     x-transition:leave="transition-transform ease-in duration-200 transform"
                     x-transition:leave-start="translate-y-0 sm:translate-y-0 sm:scale-100 sm:opacity-100"
                     x-transition:leave-end="translate-y-full sm:translate-y-4 sm:scale-95 sm:opacity-0"
                     class="w-full sm:max-w-4xl bg-white rounded-t-3xl sm:rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[92vh] sm:max-h-[85vh] border border-stone-200 pointer-events-auto">
                    
                    <!-- Mobile Drag Handle Bar -->
                    <div class="sm:hidden pt-3 pb-1 flex justify-center cursor-pointer" @click="closeDrawer()">
                        <div class="w-12 h-1.5 bg-stone-300 rounded-full"></div>
                    </div>

                    <!-- Header Sheet (Sticky) -->
                    <div class="px-5 sm:px-7 py-4 bg-white border-b border-stone-200 flex flex-col gap-2 shrink-0">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2]"
                                          x-text="'Bidang ' + currentCategory.number"></span>
                                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC]"
                                          x-text="'Bobot ' + currentCategory.weight + '%'"></span>
                                    <span class="text-xs font-mono text-slate-500 font-semibold hidden sm:inline"
                                          x-text="currentCategory.total_indicators + ' Butir Pertanyaan'"></span>
                                </div>
                                <h3 :id="'drawer-title-' + activeCategory"
                                    class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight"
                                    x-text="currentCategory.name"></h3>
                            </div>

                            <button type="button" 
                                    @click="closeDrawer()"
                                    class="p-2 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition focus:outline-none focus:ring-2 focus:ring-[#61381E] cursor-pointer"
                                    aria-label="Tutup jendela">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed" x-text="currentCategory.desc"></p>
                    </div>

                    <!-- Filter Klaster & Search Bar (Sticky Sub-header) -->
                    <div class="px-5 sm:px-7 py-3 bg-[#FAF8F5] border-b border-stone-200 space-y-2.5 shrink-0">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                            
                            <!-- Pill Selector Klaster -->
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-xs font-bold text-slate-500 mr-1 hidden sm:inline">Klaster:</span>
                                
                                <button type="button"
                                        @click="activeSubgroup = 'all'"
                                        :class="activeSubgroup === 'all' 
                                            ? 'bg-[#1E5631] text-white font-bold shadow-2xs' 
                                            : 'bg-white hover:bg-stone-100 text-slate-700 border border-stone-200 font-medium'"
                                        class="px-2.5 py-1 rounded-md text-xs transition cursor-pointer flex items-center gap-1.5">
                                    <span>Semua Klaster</span>
                                    <span :class="activeSubgroup === 'all' ? 'bg-white/20 text-white' : 'bg-stone-100 text-slate-600'"
                                          class="text-[10px] px-1.5 rounded font-mono font-bold"
                                          x-text="currentCategory.total_indicators"></span>
                                </button>

                                <template x-for="sg in categorySubgroups" :key="sg">
                                    <button type="button"
                                            @click="activeSubgroup = sg"
                                            :class="activeSubgroup === sg 
                                                ? 'bg-[#1E5631] text-white font-bold shadow-2xs' 
                                                : 'bg-white hover:bg-stone-100 text-slate-700 border border-stone-200 font-medium'"
                                            class="px-2.5 py-1 rounded-md text-xs transition cursor-pointer flex items-center gap-1.5">
                                        <span x-text="sg"></span>
                                        <span :class="activeSubgroup === sg ? 'bg-white/20 text-white' : 'bg-stone-100 text-slate-600'"
                                              class="text-[10px] px-1.5 rounded font-mono font-bold"
                                              x-text="getSubgroupCount(sg)"></span>
                                    </button>
                                </template>
                            </div>

                            <!-- Input Pencarian Cepat -->
                            <div class="relative w-full sm:w-64 shrink-0">
                                <input type="text" 
                                       x-model="searchQuery" 
                                       placeholder="Cari butir / dokumen..." 
                                       class="w-full pl-8 pr-7 py-1.5 text-xs rounded-lg border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#61381E]">
                                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <button type="button" 
                                        x-show="searchQuery.trim()" 
                                        @click="searchQuery = ''"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs cursor-pointer">
                                    ✕
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1">
                            <span>Syarat bukti fisik harus discan/difoto jelas saat diunggah ranting.</span>
                            <span class="font-medium shrink-0">
                                Menampilkan <strong class="text-slate-900 font-mono" x-text="totalMatchingCount"></strong> butir
                            </span>
                        </div>
                    </div>

                    <!-- Scrollable Body: Daftar Butir Indikator (Inertial Scrolling) -->
                    <div class="p-5 sm:p-6 overflow-y-auto space-y-4 text-slate-700">
                        <template x-for="group in groupedList" :key="group.title">
                            <div class="bg-white rounded-xl border border-stone-200 overflow-hidden shadow-2xs">
                                
                                <!-- Header Klaster (Collapsible) -->
                                <button type="button"
                                        @click="toggleGroup(group.title)"
                                        class="w-full bg-[#FAF8F5] hover:bg-[#F5EDE4]/60 px-4 sm:px-5 py-3 border-b border-stone-200 flex items-center justify-between gap-3 text-left transition cursor-pointer focus:outline-none">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-stone-500 transition-transform duration-200"
                                             :class="isGroupCollapsed(group.title) ? '-rotate-90' : 'rotate-0'"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                        <span class="font-bold text-xs sm:text-sm text-slate-900" x-text="group.title"></span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-stone-200/70 text-slate-700 font-mono"
                                              x-text="group.items.length + ' Butir'"></span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] font-mono font-bold text-[#1E5631] bg-[#EAF3ED] border border-[#C4DFCC] px-2 py-0.5 rounded"
                                              x-text="'Subtotal: ' + group.totalPoints + ' Poin'"></span>
                                    </div>
                                </button>

                                <!-- Baris Daftar Butir di dalam Klaster -->
                                <div x-show="!isGroupCollapsed(group.title)" class="divide-y divide-stone-100">
                                    <template x-for="item in group.items" :key="item.cat + '-' + item.no">
                                        <div class="p-4 hover:bg-[#FAF8F5] transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                            <!-- Kolom Kiri: Nomor, Nama & Syarat Bukti -->
                                            <div class="space-y-1 sm:max-w-2xl">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="w-6 h-6 rounded bg-[#FAF8F5] border border-stone-200 text-slate-700 text-xs font-bold flex items-center justify-center font-mono shrink-0" 
                                                          x-text="item.no < 10 ? '0' + item.no : item.no"></span>
                                                    <h4 class="text-xs sm:text-sm font-bold text-slate-900" x-text="item.name"></h4>
                                                </div>
                                                <div class="pl-8 text-xs text-slate-600 leading-relaxed">
                                                    <span class="font-semibold text-slate-500">Bukti Fisik:</span> 
                                                    <span class="text-slate-800" x-text="item.eviden"></span>
                                                </div>
                                            </div>

                                            <!-- Kolom Kanan: Poin & Tombol Salin -->
                                            <div class="pl-8 sm:pl-0 flex items-center gap-2 shrink-0 self-start sm:self-center">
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

                        <div x-show="groupedList.length === 0" class="bg-stone-50 rounded-xl border border-stone-200 p-8 text-center text-xs text-slate-500">
                            Tidak ditemukan butir indikator yang cocok dengan kata kunci pencarian.
                        </div>
                    </div>

                    <!-- Footer Sheet (Sticky) -->
                    <div class="px-5 sm:px-7 py-3.5 bg-stone-50 border-t border-stone-200 flex items-center justify-between gap-3 shrink-0 text-xs">
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    @click="goToPrevCategory()"
                                    class="px-2.5 py-1.5 rounded-lg border border-stone-200 bg-white hover:bg-stone-100 text-slate-700 font-medium transition cursor-pointer">
                                ← Bidang Sebelumnya
                            </button>
                            <button type="button"
                                    @click="goToNextCategory()"
                                    class="px-2.5 py-1.5 rounded-lg border border-stone-200 bg-white hover:bg-stone-100 text-slate-700 font-medium transition cursor-pointer">
                                Bidang Berikutnya →
                            </button>
                        </div>

                        <button type="button"
                                @click="closeDrawer()"
                                class="px-4 py-1.5 rounded-lg bg-[#382214] hover:bg-[#25150C] text-white font-bold transition cursor-pointer">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- BAGIAN 4: TIM PENILAI / KOMISI EVALUASI TERGIAT (KET) -->
    <!-- Card Modern dengan Animasi Otomatis Halus (Gaya Infinite Moving Cards) -->
    <!-- ========================================================================= -->
    <section id="komisi" class="py-16 bg-[#FAF8F5] border-b border-stone-200 overflow-hidden"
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
            
            <!-- Header Seksi & Switcher Mode Tampilan -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#61381E]">Penyelenggara Penilaian</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                        Tim Penilai (Komisi Evaluasi Tergiat)
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                        Susunan tim penilai resmi Kwarcab Gerakan Pramuka Kabupaten Bogor yang bertugas menguji dan memverifikasi dokumen fisik setiap kwartir ranting.
                    </p>
                </div>

                <!-- Switcher Mode Tampilan: Marquee vs Grid -->
                <div class="inline-flex p-0.5 bg-stone-200/70 rounded-lg text-xs font-semibold shrink-0 self-start sm:self-auto">
                    <button type="button"
                            @click="viewMode = 'marquee'"
                            :class="viewMode === 'marquee' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-stone-600 hover:text-slate-900'"
                            class="px-3 py-1.5 rounded-md transition cursor-pointer">
                        Otomatis
                    </button>
                    <button type="button"
                            @click="viewMode = 'grid'"
                            :class="viewMode === 'grid' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-stone-600 hover:text-slate-900'"
                            class="px-3 py-1.5 rounded-md transition cursor-pointer">
                        Grid (5)
                    </button>
                </div>
            </div>

            <!-- TAMPILAN 1: INFINITE MOVING CARDS (SMOOTH MARQUEE DENGAN GRADIENT MASKS) -->
            <div x-show="viewMode === 'marquee'" class="relative w-full overflow-hidden group">
                <!-- Fade Mask Gradient Kiri & Kanan (Ciri Khas Komponen Modern) -->
                <div class="pointer-events-none absolute inset-y-0 left-0 w-12 sm:w-28 bg-gradient-to-r from-[#FAF8F5] via-[#FAF8F5]/80 to-transparent z-10"></div>
                <div class="pointer-events-none absolute inset-y-0 right-0 w-12 sm:w-28 bg-gradient-to-l from-[#FAF8F5] via-[#FAF8F5]/80 to-transparent z-10"></div>

                <!-- Kontainer Dua Track untuk Animasi Mulus Tanpa Jeda -->
                <div class="flex overflow-hidden py-3 [--marquee-gap:1.5rem] [gap:var(--marquee-gap)]">
                    
                    <!-- Track 1 -->
                    <div class="animate-marquee-smooth shrink-0 py-2"
                         style="--marquee-duration: 36s">
                        @foreach($committee as $index => $person)
                            <div @click="openDetail({{ $index }})"
                                 tabindex="0"
                                 @keydown.enter="openDetail({{ $index }})"
                                 class="w-[310px] sm:w-[360px] shrink-0 bg-white rounded-2xl border border-stone-200/90 p-5 sm:p-6 shadow-xs hover:shadow-xl hover:border-[#1E5631]/60 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group/card relative overflow-hidden cursor-pointer text-left focus:outline-none focus:ring-2 focus:ring-[#1E5631]">
                                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-[#1E5631]/50 to-transparent opacity-0 group-hover/card:opacity-100 transition-opacity duration-300"></div>
                                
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
                                            <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 rounded-full border-2 border-white ring-1 ring-emerald-200"></span>
                                        </div>

                                        <div class="text-right">
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2]' }}">
                                                {{ $person['badge'] ?? $person['role'] }}
                                            </span>
                                            <span class="block text-[11px] text-stone-500 mt-1 font-medium">
                                                {{ $person['position'] }}
                                            </span>
                                        </div>
                                    </div>

                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#61381E]">
                                        {{ $person['role'] }}
                                    </p>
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
                                    <span class="text-[11px] font-mono text-stone-400">Komisi Penilai · PH-2530</span>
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

                    <!-- Track 2 (Duplikasi untuk Looping Matematik Seamless) -->
                    <div class="animate-marquee-smooth shrink-0 py-2"
                         style="--marquee-duration: 36s"
                         aria-hidden="true">
                        @foreach($committee as $index => $person)
                            <div @click="openDetail({{ $index }})"
                                 tabindex="-1"
                                 class="w-[310px] sm:w-[360px] shrink-0 bg-white rounded-2xl border border-stone-200/90 p-5 sm:p-6 shadow-xs hover:shadow-xl hover:border-[#1E5631]/60 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group/card relative overflow-hidden cursor-pointer text-left">
                                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-[#1E5631]/50 to-transparent opacity-0 group-hover/card:opacity-100 transition-opacity duration-300"></div>
                                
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
                                            <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 rounded-full border-2 border-white ring-1 ring-emerald-200"></span>
                                        </div>

                                        <div class="text-right">
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2]' }}">
                                                {{ $person['badge'] ?? $person['role'] }}
                                            </span>
                                            <span class="block text-[11px] text-stone-500 mt-1 font-medium">
                                                {{ $person['position'] }}
                                            </span>
                                        </div>
                                    </div>

                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#61381E]">
                                        {{ $person['role'] }}
                                    </p>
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
                                    <span class="text-[11px] font-mono text-stone-400">Komisi Penilai · PH-2530</span>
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

            <!-- TAMPILAN 2: GRID STATIS (SEMUA 5 ANGGOTA TAMPIL SEKETIKA) -->
            <div x-show="viewMode === 'grid'" x-cloak class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-2">
                @foreach($committee as $index => $person)
                    <div @click="openDetail({{ $index }})"
                         tabindex="0"
                         @keydown.enter="openDetail({{ $index }})"
                         class="w-full bg-white rounded-2xl border border-stone-200/90 p-5 sm:p-6 shadow-xs hover:shadow-xl hover:border-[#1E5631]/60 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group/card relative overflow-hidden cursor-pointer text-left focus:outline-none focus:ring-2 focus:ring-[#1E5631]">
                        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-[#1E5631]/50 to-transparent opacity-0 group-hover/card:opacity-100 transition-opacity duration-300"></div>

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
                                    <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 rounded-full border-2 border-white ring-1 ring-emerald-200"></span>
                                </div>

                                <div class="text-right">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-[#EAF3ED] text-[#1E5631] border border-[#C4DFCC]' : 'bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2]' }}">
                                        {{ $person['badge'] ?? $person['role'] }}
                                    </span>
                                    <span class="block text-[11px] text-stone-500 mt-1 font-medium">
                                        {{ $person['position'] }}
                                    </span>
                                </div>
                            </div>

                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#61381E]">
                                {{ $person['role'] }}
                            </p>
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
                            <span class="text-[11px] font-mono text-stone-400">Komisi Penilai · PH-2530</span>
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

        <!-- ========================================================================= -->
        <!-- MODAL DIALOG DETAIL ASESOR (INTERAKTIF & EDUKATIF) -->
        <!-- ========================================================================= -->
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

            <div class="min-h-full flex items-center justify-center p-4">
                <div x-show="selectedPerson"
                     x-transition:enter="transition-all ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition-all ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-3"
                     class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl border border-stone-200 max-w-lg w-full z-10 p-6 sm:p-7 space-y-5">
                    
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
                                <p class="text-xs text-stone-500 font-medium"
                                   x-text="selectedPerson ? selectedPerson.position : ''"></p>
                            </div>
                        </div>

                        <button type="button"
                                @click="closeDetail()"
                                class="p-1.5 rounded-md text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition cursor-pointer"
                                aria-label="Tutup jendela">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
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

                    <div class="pt-3 border-t border-stone-200 flex items-center justify-between gap-3">
                        <button type="button"
                                @click="closeDetail(); $dispatch('open-asesor-login')"
                                class="px-4 py-2 rounded-lg bg-[#1E5631] hover:bg-[#153e23] text-white text-xs font-bold transition flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <span>Masuk Tim Penilai →</span>
                        </button>

                        <button type="button"
                                @click="closeDetail()"
                                class="px-4 py-2 rounded-lg bg-stone-100 hover:bg-stone-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </section>

    <!-- ========================================================================= -->
    <!-- BAGIAN 5: TANYA JAWAB (FAQ) & BANTUAN -->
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

                    <div class="bg-[#FAF8F5] p-5 rounded-xl border border-stone-200 space-y-3 text-xs text-slate-700">
                        <h3 class="font-bold text-slate-900 text-sm">Butuh Bantuan Langsung?</h3>
                        <p class="leading-relaxed">
                            Bagi pengurus kwartir ranting yang memerlukan bantuan aktivasi akun atau asistensi kelengkapan berkas bukti, silakan hubungi tim sekretariat:
                        </p>
                        <dl class="space-y-2 pt-2 border-t border-stone-200 text-slate-600">
                            <div class="flex gap-2">
                                <dt class="font-bold text-slate-800 w-16 shrink-0">Alamat</dt>
                                <dd>Graha Pandu Kwarcab Kabupaten Bogor</dd>
                            </div>
                            <div class="flex gap-2">
                                <dt class="font-bold text-slate-800 w-16 shrink-0">Layanan</dt>
                                <dd>Bidang Kominfo Kwarcab Bogor</dd>
                            </div>
                            <div class="flex gap-2">
                                <dt class="font-bold text-slate-800 w-16 shrink-0">Waktu</dt>
                                <dd>Senin – Jumat (08.00 – 16.00 WIB)</dd>
                            </div>
                        </dl>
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