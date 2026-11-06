    <section id="instrumen" class="scroll-mt-20 py-10 sm:py-16 bg-white border-b border-stone-200"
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
                    Bidang penilaian Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-5">
                <template x-for="(cat, idx) in categories" :key="cat.id">
                    <div @click="openCategory(cat.id)"
                         tabindex="0"
                         @keydown.enter="openCategory(cat.id)"
                         :class="idx < 3 ? 'lg:col-span-2' : (idx === 4 ? 'md:col-span-2 lg:col-span-3' : 'md:col-span-1 lg:col-span-3')"
                         class="bg-amber-50 rounded-2xl border border-amber-200 hover:border-sauran-brown hover:bg-amber-100 hover:-translate-y-0.5 p-6 transition-[color,background-color,border-color,transform,opacity] duration-200 cursor-pointer flex flex-col justify-between group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-brown">
                        
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-mono font-bold border transition-colors"
                                      :class="cat.number % 2 === 1 
                                          ? 'bg-amber-100 text-sauran-brown border-amber-200 group-hover:bg-sauran-brown group-hover:text-white group-hover:border-sauran-brown' 
                                          : 'bg-emerald-50 text-sauran-green border-emerald-200 group-hover:bg-sauran-green group-hover:text-white group-hover:border-sauran-green'"
                                      x-text="'0' + cat.number"></span>
                                
                                <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-md bg-amber-50 text-sauran-brown border border-amber-200 shadow-2xs"
                                      x-text="'Bobot ' + cat.weight + '%'"></span>
                            </div>

                            <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-sauran-brown transition-colors leading-snug"
                                x-text="cat.name"></h3>
                            <p class="text-xs text-slate-600 mt-2.5 leading-relaxed line-clamp-3"
                               x-text="cat.desc"></p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-amber-200/80 flex items-center justify-between text-xs">
                            <span class="text-stone-600 group-hover:text-sauran-brown font-medium transition-colors">Lembar Periksa</span>
                            <span class="inline-flex items-center gap-1 font-bold text-sauran-brown group-hover:text-sauran-brown-dark group-hover:translate-x-0.5 transition-transform">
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
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

            <div class="fixed inset-x-0 bottom-0 z-50 flex justify-center sm:inset-0 sm:items-center sm:p-4 pointer-events-none">
                
                <div x-show="drawerOpen"
                     x-transition:enter="transition-transform ease-out duration-300 transform"
                     x-transition:enter-start="translate-y-full sm:translate-y-4 sm:scale-95 sm:opacity-0"
                     x-transition:enter-end="translate-y-0 sm:translate-y-0 sm:scale-100 sm:opacity-100"
                     x-transition:leave="transition-transform ease-in duration-200 transform"
                     x-transition:leave-start="translate-y-0 sm:translate-y-0 sm:scale-100 sm:opacity-100"
                     x-transition:leave-end="translate-y-full sm:translate-y-4 sm:scale-95 sm:opacity-0"
                     class="w-full sm:max-w-4xl bg-amber-50 rounded-t-3xl sm:rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[92dvh] sm:max-h-[85vh] border border-amber-200 pointer-events-auto">
                    
                    <div class="sm:hidden pt-3 pb-1 flex justify-center cursor-pointer" @click="closeDrawer()">
                        <div class="w-12 h-1.5 bg-amber-200 rounded-full"></div>
                    </div>

                    <div class="px-4 sm:px-7 py-3.5 sm:py-4 bg-amber-50 border-b border-amber-200 flex flex-col gap-2 shrink-0">
                        <div class="flex items-start justify-between gap-3 sm:gap-4">
                            <div>
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-amber-100 text-sauran-brown border border-amber-200"
                                          x-text="'Bidang 0' + currentCategory.number"></span>
                                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-emerald-50 text-sauran-green border border-emerald-200"
                                          x-text="'Bobot ' + currentCategory.weight + '%'"></span>
                                </div>
                                <h3 :id="'drawer-title-' + activeCategory"
                                    class="text-base sm:text-xl font-bold text-slate-900 tracking-tight leading-snug"
                                    x-text="currentCategory.name"></h3>
                            </div>

                            <button type="button" 
                                    @click="closeDrawer()"
                                    class="w-11 h-11 rounded-full bg-amber-50 hover:bg-amber-200 text-sauran-brown hover:text-sauran-brown-dark border border-amber-200 flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-brown cursor-pointer shrink-0"
                                    aria-label="Tutup jendela"
                                    title="Tutup (Esc)">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed" x-text="currentCategory.desc"></p>
                    </div>

                    <div class="px-4 sm:px-7 py-2.5 bg-amber-100 border-b border-amber-200 flex items-center justify-between gap-3 shrink-0">
                        <div class="relative w-full sm:w-72">
                            <input type="text"
                                   x-model="searchQuery"
                                   placeholder="Cari indikator atau eviden..."
                                   class="w-full pl-9 pr-9 py-2.5 text-base sm:text-sm rounded-lg border border-amber-200 bg-amber-50 text-slate-900 placeholder:text-stone-500 focus:border-sauran-brown min-h-11 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-brown">
                            <svg class="w-4 h-4 text-stone-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <button type="button"
                                    x-show="searchQuery.trim()"
                                    x-cloak
                                    @click="searchQuery = ''"
                                    class="absolute right-0 top-0 bottom-0 px-3 text-stone-400 hover:text-stone-700 cursor-pointer min-h-[44px] min-w-[44px] flex items-center justify-center text-xs"
                                    aria-label="Bersihkan pencarian">
                                âœ•
                            </button>
                        </div>

                        <span class="text-xs text-stone-600 font-semibold hidden sm:inline">Indikator</span>
                    </div>
<div class="p-3 sm:p-6 flex-1 min-h-0 flex flex-col bg-amber-50">
                        <div class="overflow-auto flex-1 min-h-0 border border-amber-200 rounded-xl shadow-xs bg-amber-50">
                            <table class="w-full text-left border-separate border-spacing-0 min-w-[580px] sm:min-w-full">
                                <thead>
                                    <tr class="bg-sauran-brown-dark text-white text-xs uppercase tracking-wider font-bold">
                                        <th scope="col" class="sticky top-0 z-20 bg-sauran-brown-dark py-3.5 px-3 text-center w-12 sm:w-14 border-b border-sauran-brown-deep shadow-xs">No</th>
                                        <th scope="col" class="sticky top-0 z-20 bg-sauran-brown-dark py-3.5 px-4 min-w-[180px] sm:min-w-[200px] border-b border-sauran-brown-deep shadow-xs">Indikator Penilaian</th>
                                        <th scope="col" class="sticky top-0 z-20 bg-sauran-brown-dark py-3.5 px-3 text-center w-20 sm:w-24 border-b border-sauran-brown-deep shadow-xs">Bobot (%)</th>
                                        <th scope="col" class="sticky top-0 z-20 bg-sauran-brown-dark py-3.5 px-4 min-w-[220px] sm:min-w-[260px] border-b border-sauran-brown-deep shadow-xs">Eviden / Bukti Fisik yang Diperlukan</th>
                                    </tr>
                                </thead>
                                <tbody class="text-xs sm:text-sm text-slate-700">
                                    <template x-for="(item, itemIdx) in currentCategoryIndicators" :key="item.cat + '-' + item.no">
                                        <tr :class="itemIdx % 2 === 0 ? 'bg-amber-50' : 'bg-amber-100'"
                                            class="hover:bg-amber-200 transition-colors">
                                            <td class="py-3.5 px-3 text-center font-mono font-bold text-sauran-brown align-top border-b border-amber-200/70"
                                                x-text="item.no < 10 ? '0' + item.no : item.no"></td>
                                            <td class="py-3.5 px-4 font-semibold text-slate-900 align-top border-b border-amber-200/70"
                                                x-text="item.name"></td>
                                            <td class="py-3.5 px-3 text-center align-top border-b border-amber-200/70">
                                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded text-xs font-mono font-bold bg-emerald-50 text-sauran-green border border-emerald-200"
                                                      x-text="item.points + '%'"></span>
                                            </td>
                                            <td class="py-3.5 px-4 text-xs text-slate-600 leading-relaxed align-top border-b border-amber-200/70"
                                                x-text="item.eviden"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="currentCategoryIndicators.length === 0" x-cloak>
                                        <td colspan="4" class="py-10 text-center text-xs text-stone-600 bg-amber-50">
                                            Tidak ditemukan indikator yang sesuai dengan kata kunci pencarian.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="px-4 sm:px-7 py-3 sm:py-3.5 bg-amber-50 border-t border-amber-200 flex items-center justify-between gap-2 sm:gap-3 shrink-0 text-xs">
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    @click="goToPrevCategory()"
                                    class="px-3.5 py-2.5 rounded-lg border border-amber-200 bg-amber-50 hover:bg-amber-200 text-sauran-brown font-medium transition cursor-pointer min-h-[44px] flex items-center shadow-2xs">
                                <span class="hidden sm:inline">&larr; Bidang Sebelumnya</span>
                                <span class="sm:hidden">&larr; Sebelumnya</span>
                            </button>
                            <button type="button"
                                    @click="goToNextCategory()"
                                    class="px-3.5 py-2.5 rounded-lg border border-amber-200 bg-amber-50 hover:bg-amber-200 text-sauran-brown font-medium transition cursor-pointer min-h-[44px] flex items-center shadow-2xs">
                                <span class="hidden sm:inline">Bidang Berikutnya &rarr;</span>
                                <span class="sm:hidden">Berikutnya &rarr;</span>
                            </button>
                        </div>

                        <span class="text-[11px] text-stone-600 font-medium hidden sm:inline">
                            Tekan <kbd class="px-1.5 py-0.5 rounded bg-white border border-amber-200 font-mono text-[10px] text-sauran-brown shadow-2xs">Esc</kbd> untuk menutup
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </section>
