<x-layouts.app :kwarranList="$kwarranList">

    {{-- Hero Section --}}
    <section id="tentang" class="bg-white border-b border-stone-200 py-10 sm:py-16 md:py-20 lg:py-24"
             x-data="{
                 heroCategories: @js($categories ?? [])
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <div class="lg:col-span-7 space-y-6 sm:space-y-7 pt-1">
                    <div class="border-l-2 border-[#1E5631] pl-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#61381E]">
                            Kwartir Cabang Gerakan Pramuka Kabupaten Bogor · PH-2530
                        </p>
                    </div>

                    <h1 class="text-2xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-slate-900 tracking-tight leading-[1.2] sm:leading-[1.18]">
                        Evaluasi mandiri dan verifikasi bukti kegiatan Kwartir Ranting.
                    </h1>

                    <p class="text-slate-600 text-sm sm:text-base lg:text-lg leading-relaxed max-w-2xl">
                        Sistem Analisis Unggulan Ranting (<strong class="font-semibold text-slate-800">SAURAN</strong>) mendukung penilaian Kwartir Ranting Tergiat se-Kabupaten Bogor dengan semangat <em class="italic font-medium text-[#61381E]">Ngukur Prestasi, Nguatkeun Kolaborasi</em>. Pengurus dapat meninjau syarat berkas pada indikator dan mengunggah dokumen bukti kegiatan secara terstruktur.
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="w-full sm:w-auto px-6 py-3.5 rounded-lg text-sm font-semibold text-white bg-[#1E5631] hover:bg-[#164326] transition cursor-pointer shadow-xs text-center justify-center min-h-[44px] flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1E5631] focus-visible:ring-offset-2">
                            Masuk Akun Ranting
                        </button>
                        <a href="#instrumen" 
                           class="w-full sm:w-auto px-6 py-3.5 rounded-lg text-sm font-semibold text-slate-800 bg-white hover:bg-stone-50 border border-stone-300 transition text-center justify-center min-h-[44px] flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-stone-400">
                            Periksa Indikator
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="border border-stone-300 rounded-lg bg-white overflow-hidden shadow-2xs">
                        
                        <div class="bg-[#382214] px-5 py-3.5">
                            <h2 class="text-sm font-bold text-white tracking-tight">Bidang Penilaian</h2>
                        </div>

                        <div class="divide-y divide-stone-200">
                            <template x-for="cat in heroCategories" :key="cat.id">
                                <div class="w-full px-5 py-3.5 flex items-center justify-between gap-3 text-left">
                                    <div class="flex items-baseline gap-2.5 min-w-0">
                                        <span class="text-xs font-mono font-bold text-stone-400"
                                              x-text="'0' + cat.number"></span>
                                        <span class="text-xs sm:text-sm font-semibold text-slate-800 truncate"
                                              x-text="cat.name"></span>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0 text-xs font-mono">
                                        <span class="font-bold text-[#1E5631] text-right" x-text="cat.weight + '%'"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="px-5 py-3 bg-[#FAF8F5] border-t border-stone-200 flex items-center justify-end text-xs">
                            <a href="#instrumen"
                               class="font-semibold text-[#61381E] hover:text-[#382214] hover:underline cursor-pointer">
                                Lihat Selengkapnya &rarr;
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Alur & Tahapan Penilaian --}}
    <section id="alur" class="py-10 sm:py-16 bg-[#FAF8F5] border-b border-stone-200"
             x-data="{
                 activeStep: 1,
                 steps: [
                     {
                         num: 1,
                         title: 'Aktivasi Akun & PIN Ranting',
                         short: 'Aktivasi Akun',
                         theme: 'brown',
                         pic: 'Sekretariat Kwarcab Bogor & Pimpinan Kwarran',
                         deadline: 'Awal Periode Penilaian',
                         docs: 'Surat Keputusan (SK) Pengurus Kwarran & KTA SIPA Pramuka',
                         notes: 'Kwarran menerima kode PIN resmi 6 digit dari Kwarcab. Jaga kerahasiaan PIN ranting Anda.'
                     },
                     {
                         num: 2,
                         title: 'Pengisian Evaluasi Mandiri',
                         short: 'Evaluasi Mandiri',
                         theme: 'green',
                         pic: 'Tim Penilai Internal Kwarran',
                         deadline: 'Tahap 1 Pengisian Formulir',
                         docs: 'Notulen Musran/Raker, Program Kerja Ranting, Inventaris Kantor',
                         notes: 'Isi formulir secara objektif sesuai kegiatan nyata. Skor mandiri menjadi acuan awal tim penilai.'
                     },
                     {
                         num: 3,
                         title: 'Unggah Berkas Bukti & Eviden Faktual',
                         short: 'Unggah Berkas',
                         theme: 'brown',
                         pic: 'Admin & Operator Kwarran',
                         deadline: 'Batas Akhir Unggah Dokumen',
                         docs: 'Salinan digital SK bertandatangan, laporan kas keuangan, dan dokumentasi kegiatan',
                         notes: 'Format dokumen diutamakan PDF atau foto beresolusi jelas agar mudah diverifikasi.'
                     },
                     {
                         num: 4,
                         title: 'Verifikasi Asesor & Sidang Pleno Tergiat',
                         short: 'Verifikasi Asesor',
                         theme: 'green',
                         pic: 'Komisi Evaluasi Tergiat (KET) Kwarcab Bogor',
                         deadline: 'Sidang Akhir Kwarcab',
                         docs: 'Berita Acara Verifikasi, Lembar Penilaian Asesor, SK Penetapan Kwarcab',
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
                    Empat tahap evaluasi dari aktivasi akun hingga penetapan peringkat Kwartir Tergiat.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 sm:gap-3 mb-6">
                <template x-for="step in steps" :key="step.num">
                    <button type="button" 
                            @click="activeStep = step.num"
                            :class="activeStep === step.num 
                                ? (step.theme === 'brown' ? 'bg-white border-[#61381E] text-[#61381E] ring-2 ring-[#61381E]/20 shadow-xs' : 'bg-white border-[#1E5631] text-[#1E5631] ring-2 ring-[#1E5631]/20 shadow-xs')
                                : 'bg-white/80 border-stone-200 text-slate-600 hover:bg-white hover:border-stone-300'"
                            class="p-3 sm:p-4 rounded-xl border text-left transition cursor-pointer flex flex-col justify-between focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1E5631] focus-visible:ring-offset-2 min-h-[90px] sm:min-h-[105px]">
                        <div class="flex items-center justify-between mb-2">
                            <span :class="step.theme === 'brown' ? 'bg-[#61381E] text-white' : 'bg-[#1E5631] text-white'"
                                  class="w-7 h-7 rounded-lg text-xs font-bold flex items-center justify-center font-mono shrink-0"
                                  x-text="step.num"></span>
                            <span x-show="activeStep === step.num" class="text-[10px] sm:text-[11px] font-bold"
                                  :class="step.theme === 'brown' ? 'text-[#61381E]' : 'text-[#1E5631]'">Dipilih</span>
                        </div>
                        <div>
                            <span class="block text-[11px] sm:text-xs text-slate-400 font-medium" x-text="'Tahap ' + step.num"></span>
                            <h3 class="text-xs sm:text-sm font-bold leading-snug line-clamp-2" x-text="step.short"></h3>
                        </div>
                    </button>
                </template>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 p-5 sm:p-7 shadow-2xs">
                <template x-for="step in steps" :key="step.num">
                    <div x-show="activeStep === step.num" class="space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-stone-200 gap-2.5 sm:gap-3">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-[#784421]" x-text="'Rincian Tahap ' + step.num"></span>
                                <h3 class="text-lg sm:text-2xl font-bold text-slate-900 mt-0.5 leading-snug" x-text="step.title"></h3>
                            </div>
                            <div class="inline-flex items-center gap-1.5 bg-[#FAF8F5] px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-semibold text-slate-700 self-start sm:self-auto">
                                <span>Target Waktu:</span>
                                <span class="text-slate-900 font-bold" x-text="step.deadline"></span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 sm:gap-6">
                            <div class="bg-[#FAF8F5] p-4 rounded-xl border border-stone-200">
                                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Penanggung Jawab</span>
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

                        <div class="flex items-center justify-between pt-2 gap-2">
                            <button type="button" 
                                    @click="activeStep = activeStep > 1 ? activeStep - 1 : 4"
                                    class="text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-900 px-3.5 py-2.5 min-h-[44px] flex items-center rounded-md hover:bg-stone-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-stone-400 cursor-pointer">
                                <span class="hidden sm:inline">&larr; Tahap Sebelumnya</span>
                                <span class="sm:hidden">&larr; Sebelumnya</span>
                            </button>
                            <button type="button" 
                                    @click="activeStep = activeStep < 4 ? activeStep + 1 : 1"
                                    class="text-xs sm:text-sm font-bold text-[#61381E] hover:text-[#422513] px-3.5 py-2.5 min-h-[44px] flex items-center rounded-md hover:bg-[#F5EDE4] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#61381E] cursor-pointer">
                                <span class="hidden sm:inline">Tahap Berikutnya &rarr;</span>
                                <span class="sm:hidden">Berikutnya &rarr;</span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- Instrumen Indikator Penilaian --}}
    <section id="instrumen" class="py-10 sm:py-16 bg-white border-b border-stone-200"
             x-data="{
                 drawerOpen: false,
                 activeCategory: 'organisasi',
                 searchQuery: '',
                 indicators: @js($indicators ?? []),
                 categories: @js($categories ?? []),

                 openCategory(catId) {
                     this.activeCategory = catId;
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
                     this.searchQuery = '';
                 },

                 goToPrevCategory() {
                     const idx = this.currentCategoryIndex;
                     const prevIdx = (idx - 1 + this.categories.length) % this.categories.length;
                     this.activeCategory = this.categories[prevIdx].id;
                     this.searchQuery = '';
                 },

                 get currentCategoryIndicators() {
                     const list = this.indicators.filter(i => i.cat === this.activeCategory);
                     if (!this.searchQuery.trim()) {
                         return list;
                     }
                     const q = this.searchQuery.toLowerCase();
                     return list.filter(i => 
                         i.name.toLowerCase().includes(q) ||
                         i.eviden.toLowerCase().includes(q) ||
                         i.no.toString().includes(q)
                     );
                 }
             }"
             x-effect="document.body.style.overflow = drawerOpen ? 'hidden' : ''"
             @open-category.window="openCategory($event.detail)"
             @keydown.escape.window="closeDrawer()">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="max-w-3xl mb-8 sm:mb-10">
                <h2 class="tracking-tight">
                    <span class="block text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900">Instrumen</span>
                    <span class="block text-lg sm:text-xl lg:text-2xl font-normal text-slate-600 mt-0.5">Indikator Penilaian</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                    5 bidang penilaian standar Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-5">
                <template x-for="(cat, idx) in categories" :key="cat.id">
                    <div @click="openCategory(cat.id)"
                         tabindex="0"
                         @keydown.enter="openCategory(cat.id)"
                         :class="idx < 3 ? 'lg:col-span-2' : (idx === 4 ? 'md:col-span-2 lg:col-span-3' : 'md:col-span-1 lg:col-span-3')"
                         class="bg-[#F6EFEB] rounded-2xl border border-[#DECFC2] hover:border-[#61381E] hover:bg-[#EFE5DB] shadow-xs hover:shadow-md hover:-translate-y-0.5 p-6 transition-all duration-200 cursor-pointer flex flex-col justify-between group focus:outline-none focus:ring-2 focus:ring-[#61381E]">
                        
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-mono font-bold border transition-colors"
                                      :class="cat.number % 2 === 1 
                                          ? 'bg-[#EFE3D5] text-[#61381E] border-[#DECFC2] group-hover:bg-[#61381E] group-hover:text-white group-hover:border-[#61381E]' 
                                          : 'bg-[#E3EFE7] text-[#1E5631] border-[#BFDEC7] group-hover:bg-[#1E5631] group-hover:text-white group-hover:border-[#1E5631]'"
                                      x-text="'0' + cat.number"></span>
                                
                                <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-md bg-[#FAF5EE] text-[#61381E] border border-[#DECFC2] shadow-2xs"
                                      x-text="'Bobot ' + cat.weight + '%'"></span>
                            </div>

                            <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-[#61381E] transition-colors leading-snug"
                                x-text="cat.name"></h3>
                            <p class="text-xs text-slate-600 mt-2.5 leading-relaxed line-clamp-3"
                               x-text="cat.desc"></p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-[#DECFC2]/80 flex items-center justify-between text-xs">
                            <span class="text-[#7D5A42] group-hover:text-[#61381E] font-medium transition-colors">Lembar Periksa</span>
                            <span class="inline-flex items-center gap-1 font-bold text-[#61381E] group-hover:text-[#382214] group-hover:translate-x-0.5 transition-transform">
                                <span>Lihat Selengkapnya</span> &rarr;
                            </span>
                        </div>
                    </div>
                </template>
            </div>

        </div>

        {{-- Modal Lembar Periksa Indikator --}}
        <div x-show="drawerOpen"
             x-cloak
             class="fixed inset-0 z-50 overflow-hidden"
             role="dialog"
             aria-modal="true"
             :aria-labelledby="'drawer-title-' + activeCategory">
            
            <div x-show="drawerOpen"
                 x-transition:enter="transition-opacity ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeDrawer()"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

            <div class="fixed inset-x-0 bottom-0 z-50 flex justify-center sm:inset-0 sm:items-center sm:p-4 pointer-events-none">
                
                <div x-show="drawerOpen"
                     x-transition:enter="transition-transform ease-out duration-300 transform"
                     x-transition:enter-start="translate-y-full sm:translate-y-4 sm:scale-95 sm:opacity-0"
                     x-transition:enter-end="translate-y-0 sm:translate-y-0 sm:scale-100 sm:opacity-100"
                     x-transition:leave="transition-transform ease-in duration-200 transform"
                     x-transition:leave-start="translate-y-0 sm:translate-y-0 sm:scale-100 sm:opacity-100"
                     x-transition:leave-end="translate-y-full sm:translate-y-4 sm:scale-95 sm:opacity-0"
                     class="w-full sm:max-w-4xl bg-[#FAF5EE] rounded-t-3xl sm:rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[92dvh] sm:max-h-[85vh] border border-[#DECFC2] pointer-events-auto">
                    
                    <div class="sm:hidden pt-3 pb-1 flex justify-center cursor-pointer" @click="closeDrawer()">
                        <div class="w-12 h-1.5 bg-[#DECFC2] rounded-full"></div>
                    </div>

                    <div class="px-4 sm:px-7 py-3.5 sm:py-4 bg-[#FAF5EE] border-b border-[#E8DDD1] flex flex-col gap-2 shrink-0">
                        <div class="flex items-start justify-between gap-3 sm:gap-4">
                            <div>
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-[#EFE3D5] text-[#61381E] border border-[#DECFC2]"
                                          x-text="'Bidang 0' + currentCategory.number"></span>
                                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-[#E3EFE7] text-[#1E5631] border border-[#BFDEC7]"
                                          x-text="'Bobot ' + currentCategory.weight + '%'"></span>
                                </div>
                                <h3 :id="'drawer-title-' + activeCategory"
                                    class="text-base sm:text-xl font-bold text-slate-900 tracking-tight leading-snug"
                                    x-text="currentCategory.name"></h3>
                            </div>

                            <button type="button" 
                                    @click="closeDrawer()"
                                    class="w-11 h-11 rounded-full bg-[#F5EDE4] hover:bg-[#EBE0D3] text-[#61381E] hover:text-[#382214] border border-[#DECFC2] flex items-center justify-center transition shadow-2xs focus:outline-none focus-visible:ring-2 focus-visible:ring-[#61381E] cursor-pointer shrink-0 min-h-[44px] min-w-[44px]"
                                    aria-label="Tutup jendela"
                                    title="Tutup (Esc)">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed" x-text="currentCategory.desc"></p>
                    </div>

                    <div class="px-4 sm:px-7 py-2.5 bg-[#F2EAE0] border-b border-[#DECFC2] flex items-center justify-between gap-3 shrink-0">
                        <div class="relative w-full sm:w-72">
                            <input type="text"
                                   x-model="searchQuery"
                                   placeholder="Cari indikator atau eviden..."
                                   class="w-full pl-9 pr-9 py-2.5 text-base sm:text-sm rounded-lg border border-[#DECFC2] bg-[#FAF5EE] text-slate-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-[#61381E] focus:border-[#61381E] min-h-[44px]">
                            <svg class="w-4 h-4 text-stone-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <button type="button"
                                    x-show="searchQuery.trim()"
                                    x-cloak
                                    @click="searchQuery = ''"
                                    class="absolute right-0 top-0 bottom-0 px-3 text-stone-400 hover:text-stone-700 cursor-pointer min-h-[44px] min-w-[44px] flex items-center justify-center text-xs"
                                    aria-label="Bersihkan pencarian">
                                ✕
                            </button>
                        </div>

                        <span class="text-xs text-[#7D5A42] font-semibold hidden sm:inline">Indikator</span>
                    </div>

                    {{-- Table Area with Inner Scrolling & Sticky Column Headers --}}
                    <div class="p-3 sm:p-6 flex-1 min-h-0 flex flex-col bg-[#FAF5EE]">
                        <div class="overflow-auto flex-1 min-h-0 border border-[#DECFC2] rounded-xl shadow-xs bg-[#FAF5EE]">
                            <table class="w-full text-left border-separate border-spacing-0 min-w-[580px] sm:min-w-full">
                                <thead>
                                    <tr class="bg-[#382214] text-white text-xs uppercase tracking-wider font-bold">
                                        <th scope="col" class="sticky top-0 z-20 bg-[#382214] py-3.5 px-3 text-center w-12 sm:w-14 border-b border-[#2A180D] shadow-xs">No</th>
                                        <th scope="col" class="sticky top-0 z-20 bg-[#382214] py-3.5 px-4 min-w-[180px] sm:min-w-[200px] border-b border-[#2A180D] shadow-xs">Indikator Penilaian</th>
                                        <th scope="col" class="sticky top-0 z-20 bg-[#382214] py-3.5 px-3 text-center w-20 sm:w-24 border-b border-[#2A180D] shadow-xs">Bobot (%)</th>
                                        <th scope="col" class="sticky top-0 z-20 bg-[#382214] py-3.5 px-4 min-w-[220px] sm:min-w-[260px] border-b border-[#2A180D] shadow-xs">Eviden / Bukti Fisik yang Diperlukan</th>
                                    </tr>
                                </thead>
                                <tbody class="text-xs sm:text-sm text-slate-700">
                                    <template x-for="(item, itemIdx) in currentCategoryIndicators" :key="item.cat + '-' + item.no">
                                        <tr :class="itemIdx % 2 === 0 ? 'bg-[#FAF5EE]' : 'bg-[#F3EBE1]'"
                                            class="hover:bg-[#EAE0D4] transition-colors">
                                            <td class="py-3.5 px-3 text-center font-mono font-bold text-[#61381E] align-top border-b border-[#DECFC2]/70"
                                                x-text="item.no < 10 ? '0' + item.no : item.no"></td>
                                            <td class="py-3.5 px-4 font-semibold text-slate-900 align-top border-b border-[#DECFC2]/70"
                                                x-text="item.name"></td>
                                            <td class="py-3.5 px-3 text-center align-top border-b border-[#DECFC2]/70">
                                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded text-xs font-mono font-bold bg-[#E3EFE7] text-[#1E5631] border border-[#BFDEC7]"
                                                      x-text="item.points + '%'"></span>
                                            </td>
                                            <td class="py-3.5 px-4 text-xs text-slate-600 leading-relaxed align-top border-b border-[#DECFC2]/70"
                                                x-text="item.eviden"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="currentCategoryIndicators.length === 0" x-cloak>
                                        <td colspan="4" class="py-10 text-center text-xs text-[#7D5A42] bg-[#FAF5EE]">
                                            Tidak ditemukan indikator yang sesuai dengan kata kunci pencarian.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="px-4 sm:px-7 py-3 sm:py-3.5 bg-[#FAF5EE] border-t border-[#E8DDD1] flex items-center justify-between gap-2 sm:gap-3 shrink-0 text-xs">
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    @click="goToPrevCategory()"
                                    class="px-3.5 py-2.5 rounded-lg border border-[#DECFC2] bg-[#F5EDE4] hover:bg-[#EBE0D3] text-[#61381E] font-medium transition cursor-pointer min-h-[44px] flex items-center shadow-2xs">
                                <span class="hidden sm:inline">&larr; Bidang Sebelumnya</span>
                                <span class="sm:hidden">&larr; Sebelumnya</span>
                            </button>
                            <button type="button"
                                    @click="goToNextCategory()"
                                    class="px-3.5 py-2.5 rounded-lg border border-[#DECFC2] bg-[#F5EDE4] hover:bg-[#EBE0D3] text-[#61381E] font-medium transition cursor-pointer min-h-[44px] flex items-center shadow-2xs">
                                <span class="hidden sm:inline">Bidang Berikutnya &rarr;</span>
                                <span class="sm:hidden">Berikutnya &rarr;</span>
                            </button>
                        </div>

                        <span class="text-[11px] text-[#7D5A42] font-medium hidden sm:inline">
                            Tekan <kbd class="px-1.5 py-0.5 rounded bg-white border border-[#DECFC2] font-mono text-[10px] text-[#61381E] shadow-2xs">Esc</kbd> untuk menutup
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </section>

    {{-- Tim Penilai --}}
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
                        Tim Penilai (Komisi Evaluasi Tergiat)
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
                                <p class="text-xs text-stone-500 font-medium"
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
                            <span>Lihat Selengkapnya →</span>
                        </button>

                        <span class="text-[11px] text-stone-500 font-medium hidden sm:inline text-right">
                            Tekan <kbd class="px-1.5 py-0.5 rounded bg-white border border-stone-300 font-mono text-[10px] text-stone-700 shadow-2xs">Esc</kbd> untuk menutup
                        </span>
                    </div>

                </div>
            </div>
        </div>

    </section>

    {{-- Bantuan & Tanya Jawab --}}
    <section id="bantuan" class="py-10 sm:py-16 bg-white"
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
                        Panduan teknis pengisian evaluasi mandiri, berkas bukti, dan jadwal penilaian.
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
                                    class="w-full p-4 text-left font-bold text-sm text-slate-900 flex justify-between items-center hover:bg-stone-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#61381E] cursor-pointer">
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