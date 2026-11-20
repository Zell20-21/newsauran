    <section id="instrumen" class="scroll-mt-20 py-10 sm:py-16 bg-alabaster border-b border-sand overflow-x-clip"
             x-data="{
                 activeBidangTab: 'bidang_1',
                 drawerOpen: false,
                 activeCategory: 'organisasi',
                 searchQuery: '',
                 indicatorsBidang1: @js($indicators ?? []),
                 categoriesBidang1: @js($categories ?? []),
                 indicatorsBidang2: @js($indicatorsBidang2 ?? []),
                 categoriesBidang2: @js($categoriesBidang2 ?? []),

                 get categories() {
                     return this.activeBidangTab === 'bidang_1' ? this.categoriesBidang1 : this.categoriesBidang2;
                 },

                 get indicators() {
                     return this.activeBidangTab === 'bidang_1' ? this.indicatorsBidang1 : this.indicatorsBidang2;
                 },

                 formatWeight(val) {
                     return String(Math.round((parseFloat(val) || 0) * 100) / 100);
                 },

                 switchBidangTab(tab, sync = true) {
                     if (this.activeBidangTab === tab) return;
                     this.activeBidangTab = tab;
                     if (this.categories.length > 0) {
                         this.activeCategory = this.categories[0].id;
                     }
                     this.searchQuery = '';
                     if (sync) {
                         window.dispatchEvent(new CustomEvent('switch-bidang-tab', { detail: tab }));
                     }
                 },

                 openCategory(catId) {
                     if (this.categoriesBidang2.some(c => c.id === catId)) {
                         this.activeBidangTab = 'bidang_2';
                     } else if (this.categoriesBidang1.some(c => c.id === catId)) {
                         this.activeBidangTab = 'bidang_1';
                     }
                     this.activeCategory = catId;
                     this.searchQuery = '';
                     this.drawerOpen = true;
                 },

                 closeDrawer() {
                     this.drawerOpen = false;
                 },

                 get currentCategory() {
                     return this.categories.find(c => c.id === this.activeCategory) || this.categories[0] || {};
                 },

                 get currentCategoryIndex() {
                     return this.categories.findIndex(c => c.id === this.activeCategory);
                 },

                 goToNextCategory() {
                     const idx = this.currentCategoryIndex;
                     if (idx === -1 || this.categories.length === 0) return;
                     const nextIdx = (idx + 1) % this.categories.length;
                     this.activeCategory = this.categories[nextIdx].id;
                     this.searchQuery = '';
                 },

                 goToPrevCategory() {
                     const idx = this.currentCategoryIndex;
                     if (idx === -1 || this.categories.length === 0) return;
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
             x-on:switch-bidang-tab.window="switchBidangTab($event.detail, false)"
             @keydown.escape.window="closeDrawer()">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 sm:mb-10">
                <div class="max-w-2xl">
                    <div class="border-l-4 border-sage pl-3.5 mb-2.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-stone-900">Instrumen</p>
                    </div>
                    <h2 class="tracking-tight">
                        <span class="block text-2xl sm:text-3xl lg:text-4xl font-extrabold text-stone-900">Indikator Penilaian</span>
                        <span class="block text-lg sm:text-xl lg:text-2xl font-normal text-stone-900 mt-0.5">Bidang Penilaian</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-900 mt-2.5 leading-relaxed">
                        Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.
                    </p>
                </div>

                <div class="w-full md:w-auto md:shrink-0 max-w-full">
                    <div class="grid grid-cols-2 gap-1 sm:inline-flex sm:gap-0 w-full sm:w-auto items-center p-1 sm:p-1.5 rounded-2xl sm:rounded-full bg-white border border-taupe shadow-xs"
                         role="tablist"
                         aria-label="Pilihan Bidang Instrumen">
                        <button type="button"
                                @click="switchBidangTab('bidang_1')"
                                role="tab"
                                :aria-selected="activeBidangTab === 'bidang_1'"
                                :class="activeBidangTab === 'bidang_1' 
                                    ? 'bg-sage text-white shadow-xs font-bold' 
                                    : 'text-stone-900 hover:text-stone-900 font-semibold'"
                                class="inline-flex items-center justify-center text-center gap-1.5 sm:gap-2 px-2 sm:px-5 py-2 rounded-xl sm:rounded-full text-[11px] sm:text-sm min-h-11 leading-tight sm:whitespace-nowrap transition-colors duration-200 cursor-pointer">
                            <span x-show="activeBidangTab === 'bidang_1'" class="w-2 h-2 rounded-full bg-white inline-block shrink-0 shadow-2xs"></span>
                            <span>KEP. KWARNAS 179/2013 (60%)</span>
                        </button>
                        <button type="button"
                                @click="switchBidangTab('bidang_2')"
                                role="tab"
                                :aria-selected="activeBidangTab === 'bidang_2'"
                                :class="activeBidangTab === 'bidang_2' 
                                    ? 'bg-sage text-white shadow-xs font-bold' 
                                    : 'text-stone-900 hover:text-stone-900 font-semibold'"
                                class="inline-flex items-center justify-center text-center gap-1.5 sm:gap-2 px-2 sm:px-5 py-2 rounded-xl sm:rounded-full text-[11px] sm:text-sm min-h-11 leading-tight sm:whitespace-nowrap transition-colors duration-200 cursor-pointer">
                            <span x-show="activeBidangTab === 'bidang_2'" class="w-2 h-2 rounded-full bg-white inline-block shrink-0 shadow-2xs"></span>
                            <span>PETIK PH2530 (40%)</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="md:hidden rounded-2xl border border-taupe bg-white divide-y divide-sand shadow-sm overflow-hidden">
                <template x-for="cat in categories" :key="'mobile-' + cat.id">
                    <button type="button"
                            @click="openCategory(cat.id)"
                            class="w-full px-4 py-3.5 flex items-center gap-3 text-left hover:bg-sand/40 active:bg-sand/70 transition-colors focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-sage">
                        <span class="w-8 h-8 rounded-lg shrink-0 flex items-center justify-center text-xs font-mono font-bold bg-sage text-white"
                              x-text="cat.number < 10 ? '0' + cat.number : cat.number"></span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-bold text-stone-900 leading-snug line-clamp-2"
                                  x-text="cat.name"></span>
                            <span class="mt-1 flex items-center gap-2 text-[11px] font-medium text-stone-600">
                                <span class="font-mono font-semibold text-sage" x-text="'Bobot Bidang ' + formatWeight(cat.weight) + '%'"></span>
                                <span aria-hidden="true">&middot;</span>
                                <span x-text="cat.total_indicators + ' indikator'"></span>
                            </span>
                        </span>
                        <svg class="w-4 h-4 shrink-0 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                </template>
            </div>

            <div class="hidden md:grid md:grid-cols-2 lg:grid-cols-6 gap-5">
                <template x-for="(cat, idx) in categories" :key="cat.id">
                    <div @click="openCategory(cat.id)"
                         role="button"
                         tabindex="0"
                         @keydown.enter.prevent="openCategory(cat.id)"
                         @keydown.space.prevent="openCategory(cat.id)"
                         :class="activeBidangTab === 'bidang_2' 
                             ? 'md:col-span-1 lg:col-span-2' 
                             : (idx < 3 ? (idx === 2 ? 'md:col-span-2 lg:col-span-2' : 'md:col-span-1 lg:col-span-2') : 'md:col-span-1 lg:col-span-3')"
                         class="bg-sand text-stone-900 rounded-2xl border border-taupe hover:bg-white hover:-translate-y-1 p-6 transition-[transform,background-color,box-shadow] duration-200 cursor-pointer flex flex-col justify-between group shadow-md hover:shadow-xl focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                        
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="w-10 h-10 rounded-xl flex items-center justify-center text-xs font-mono font-bold bg-sage text-white border border-alabaster/40 group-hover:bg-white group-hover:text-stone-900 group-hover:border-taupe transition-colors"
                                      x-text="cat.number < 10 ? '0' + cat.number : cat.number"></span>
                                
                                <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-lg bg-white text-stone-900 border border-taupe shadow-2xs"
                                      x-text="'Bobot Bidang ' + formatWeight(cat.weight) + '%'"></span>
                            </div>

                            <h3 class="text-base sm:text-lg font-extrabold text-stone-900 transition-colors leading-snug"
                                x-text="cat.name"></h3>
                            <p class="text-xs sm:text-[13px] text-stone-800 mt-2.5 leading-relaxed line-clamp-3 font-normal"
                               x-text="cat.desc"></p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-stone-900/15 flex items-center justify-between text-xs">
                            <span class="inline-flex items-center gap-1 font-bold text-stone-900 group-hover:translate-x-1 transition-transform">
                                <span>Lihat Selengkapnya</span> &rarr;
                            </span>
                        </div>
                    </div>
                </template>
            </div>

        </div>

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
                 class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs"></div>

            <div class="fixed inset-x-0 bottom-0 z-50 flex justify-center sm:inset-0 sm:items-center sm:p-4 pointer-events-none">
                
                <div x-show="drawerOpen"
                     x-transition:enter="transition-transform ease-out duration-300 transform"
                     x-transition:enter-start="translate-y-full sm:translate-y-4 sm:scale-95 sm:opacity-0"
                     x-transition:enter-end="translate-y-0 sm:translate-y-0 sm:scale-100 sm:opacity-100"
                     x-transition:leave="transition-transform ease-in duration-200 transform"
                     x-transition:leave-start="translate-y-0 sm:translate-y-0 sm:scale-100 sm:opacity-100"
                     x-transition:leave-end="translate-y-full sm:translate-y-4 sm:scale-95 sm:opacity-0"
                     class="w-full sm:max-w-4xl bg-alabaster rounded-t-3xl sm:rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[92dvh] sm:max-h-[85vh] border border-taupe pointer-events-auto">
                    
                    <div class="sm:hidden pt-3 pb-1 flex justify-center cursor-pointer" @click="closeDrawer()">
                        <div class="w-12 h-1.5 bg-sand rounded-full"></div>
                    </div>

                    <div class="px-4 sm:px-7 py-4 bg-sage border-b border-taupe flex flex-col gap-2 shrink-0 text-white">
                        <div class="flex items-start justify-between gap-3 sm:gap-4">
                            <div>
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-sand text-stone-900 border border-taupe"
                                          x-text="activeBidangTab === 'bidang_1' ? 'KEP. KWARNAS 179/2013' : 'PETIK PH2530'"></span>
                                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-sand text-stone-900 border border-taupe"
                                          x-text="'Bobot Bidang ' + formatWeight(currentCategory.weight) + '%'"></span>
                                </div>
                                <h3 :id="'drawer-title-' + activeCategory"
                                    class="text-base sm:text-xl font-extrabold text-white tracking-tight leading-snug"
                                    x-text="'#' + (currentCategory.number < 10 ? '0' + currentCategory.number : currentCategory.number) + ' ' + currentCategory.name"></h3>
                            </div>

                            <button type="button" 
                                    @click="closeDrawer()"
                                    class="w-11 h-11 rounded-full bg-sage hover:bg-sage/90 text-white border border-taupe/60 flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white cursor-pointer shrink-0"
                                    aria-label="Tutup jendela"
                                    title="Tutup (Esc)">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <p class="text-xs text-alabaster leading-relaxed" x-text="currentCategory.desc"></p>
                    </div>

                    <div class="px-4 sm:px-7 py-2.5 bg-alabaster border-b border-sand flex items-center justify-between gap-3 shrink-0">
                        <div class="relative w-full sm:w-72">
                            <input type="text"
                                   x-model="searchQuery"
                                   placeholder="Cari indikator atau eviden..."
                                   class="w-full pl-9 pr-9 py-2.5 text-base sm:text-sm rounded-lg border border-taupe bg-white text-slate-900 placeholder:text-stone-500 focus:border-sage focus:ring-1 focus:ring-sage min-h-11 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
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
                    </div>

                    <div class="p-3 sm:p-6 flex-1 min-h-0 flex flex-col bg-alabaster">
                        <p class="sm:hidden text-xs text-stone-700 mb-2 flex items-center justify-between px-1">
                            <span>Geser tabel ke samping untuk melihat detail eviden</span>
                            <span aria-hidden="true">&harr;</span>
                        </p>
                        <div class="overflow-auto flex-1 min-h-0 border border-taupe rounded-xl shadow-xs bg-white">
                            <table class="w-full text-left border-separate border-spacing-0 min-w-[580px] sm:min-w-full">
                                <thead>
                                    <tr class="bg-sage text-white text-xs uppercase tracking-wider font-bold">
                                        <th scope="col" class="sticky top-0 z-20 bg-sage py-3.5 px-3 text-center w-12 sm:w-14 border-b border-taupe shadow-xs">No</th>
                                        <th scope="col" class="sticky top-0 z-20 bg-sage py-3.5 px-4 min-w-[180px] sm:min-w-[200px] border-b border-taupe shadow-xs">Indikator Penilaian</th>
                                        <th scope="col" class="sticky top-0 z-20 bg-sage py-3.5 px-3 text-center w-28 sm:w-36 border-b border-taupe shadow-xs">Bobot Indikator (%)</th>
                                        <th scope="col" class="sticky top-0 z-20 bg-sage py-3.5 px-4 min-w-[220px] sm:min-w-[260px] border-b border-taupe shadow-xs">Eviden / Bukti Fisik yang Diperlukan</th>
                                    </tr>
                                </thead>
                                <tbody class="text-xs sm:text-sm text-slate-700">
                                    <template x-for="(item, itemIdx) in currentCategoryIndicators" :key="item.cat + '-' + item.no">
                                        <tr :class="itemIdx % 2 === 0 ? 'bg-white' : 'bg-alabaster'"
                                            class="hover:bg-alabaster transition-colors">
                                            <td class="py-3.5 px-3 text-center font-mono font-bold text-sage align-top border-b border-sand"
                                                x-text="item.no < 10 ? '0' + item.no : item.no"></td>
                                            <td class="py-3.5 px-4 font-semibold text-slate-900 align-top border-b border-sand"
                                                x-text="item.name"></td>
                                            <td class="py-3.5 px-3 text-center align-top border-b border-sand">
                                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded text-xs font-mono font-bold bg-alabaster text-stone-900 border border-sand whitespace-nowrap"
                                                      x-text="formatWeight(item.points)"></span>
                                            </td>
                                            <td class="py-3.5 px-4 text-xs text-slate-600 leading-relaxed align-top border-b border-sand"
                                                x-text="item.eviden"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="currentCategoryIndicators.length === 0" x-cloak>
                                        <td colspan="4" class="py-10 text-center text-xs text-stone-600 bg-white">
                                            Tidak ditemukan indikator yang sesuai dengan kata kunci pencarian.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="px-4 sm:px-7 py-3 sm:py-3.5 bg-alabaster border-t border-sand flex items-center justify-between gap-2 sm:gap-3 shrink-0 text-xs">
                        <div class="flex items-center gap-2 w-full sm:w-auto justify-between sm:justify-start">
                            <button type="button"
                                    @click="goToPrevCategory()"
                                    class="px-3.5 py-2.5 rounded-lg border border-taupe/60 bg-sage hover:bg-sage/90 text-white font-medium transition cursor-pointer min-h-[44px] flex items-center shadow-2xs">
                                <span class="hidden sm:inline">&larr; Bidang Sebelumnya</span>
                                <span class="sm:hidden">&larr; Sebelumnya</span>
                            </button>
                            <button type="button"
                                    @click="goToNextCategory()"
                                    class="px-3.5 py-2.5 rounded-lg border border-taupe/60 bg-sage hover:bg-sage/90 text-white font-medium transition cursor-pointer min-h-[44px] flex items-center shadow-2xs">
                                <span class="hidden sm:inline">Bidang Berikutnya &rarr;</span>
                                <span class="sm:hidden">Berikutnya &rarr;</span>
                            </button>
                        </div>

                        <span class="text-[11px] text-stone-900 font-medium hidden sm:inline">
                            Tekan <kbd class="px-1.5 py-0.5 rounded bg-white border border-sand font-mono text-[10px] text-stone-900 shadow-2xs">Esc</kbd> untuk menutup
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </section>