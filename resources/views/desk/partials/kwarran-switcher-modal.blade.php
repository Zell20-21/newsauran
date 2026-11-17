{{-- Modal Switcher Kwartir Ranting untuk Tim Penilai / Asesor --}}
<div x-show="kwarranModalOpen" 
     x-cloak
     style="display: none;"
     @keydown.escape.window="closeKwarranModal()"
     class="fixed inset-0 z-50 overflow-y-auto no-print screen-only"
     role="dialog" 
     aria-modal="true"
     aria-labelledby="modal-kwarran-switcher-title">

    {{-- Backdrop --}}
    <div x-show="kwarranModalOpen"
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="closeKwarranModal()"
         class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs"></div>

    <div class="min-h-full flex items-center justify-center p-3 sm:p-4">
        <div x-show="kwarranModalOpen"
             x-transition:enter="transition-[transform,opacity] ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition-[transform,opacity] ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
             class="relative bg-white rounded-2xl text-left overflow-hidden border border-stone-200 max-w-2xl w-full z-10 max-h-[88dvh] flex flex-col">

            {{-- Modal Header --}}
            <div class="px-5 py-4 border-b border-stone-200 bg-alabaster flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-sage/10 text-sage flex items-center justify-center shrink-0 border border-sage/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 id="modal-kwarran-switcher-title" class="text-base sm:text-lg font-bold text-slate-900 tracking-tight leading-snug">
                            Pilih Kwartir Ranting Penilaian
                        </h2>
                        <p class="text-xs text-stone-500 mt-0.5">
                            Pilih dari <span x-text="kwarrans.length"></span> Kwartir Ranting <span x-text="isScopedAsesor ? 'dalam wilayah penugasan Anda' : 'se-Kabupaten Bogor'"></span>
                        </p>
                    </div>
                </div>

                <button type="button" 
                        @click="closeKwarranModal()"
                        class="w-11 h-11 rounded-full text-stone-500 hover:text-stone-800 hover:bg-stone-200/60 flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage cursor-pointer shrink-0"
                        aria-label="Tutup jendela pemilih ranting">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Search & Wilayah Filter Bar --}}
            <div class="p-4 border-b border-stone-200 bg-white space-y-3 shrink-0">
                {{-- Search Input --}}
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input id="kwarran-modal-search"
                           type="text" 
                           x-model="kwarranSearch"
                           placeholder="Ketik nama ranting atau kecamatan (contoh: Cibinong, Ciawi, Jonggol)..." 
                           class="w-full pl-10 pr-9 py-2.5 rounded-xl border border-stone-300 bg-stone-50/70 text-slate-900 placeholder:text-stone-400 text-xs sm:text-sm focus:bg-white focus:border-sage focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage min-h-11 transition-[color,background-color,border-color,box-shadow]">
                    <button type="button" 
                            x-show="kwarranSearch"
                            @click="kwarranSearch = ''; $nextTick(() => $el.previousElementSibling.focus())"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-7 h-7 text-stone-400 hover:text-stone-600 rounded-full flex items-center justify-center cursor-pointer"
                            aria-label="Hapus kata kunci pencarian">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Wilayah Filter Chips (Hanya untuk cakupan penuh, bukan asesor berfilter DB) --}}
                <div x-show="!isScopedAsesor" class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-0.5 text-xs">
                    <span class="text-[11px] font-semibold text-stone-500 uppercase tracking-wider shrink-0 mr-1 hidden sm:inline">Wilayah:</span>
                    <button type="button"
                            @click="kwarranZoneFilter = 'all'"
                            :class="kwarranZoneFilter === 'all' 
                                ? 'bg-sage text-white font-bold shadow-2xs' 
                                : 'bg-stone-100 text-stone-600 hover:bg-stone-200 font-medium'"
                            class="px-3 py-1 rounded-lg transition-colors cursor-pointer shrink-0 min-h-[32px] flex items-center">
                        Semua (<span x-text="kwarrans.length"></span>)
                    </button>
                    <button type="button"
                            @click="kwarranZoneFilter = 'wilayah_1'"
                            :class="kwarranZoneFilter === 'wilayah_1' 
                                ? 'bg-sage text-white font-bold shadow-2xs' 
                                : 'bg-stone-100 text-stone-600 hover:bg-stone-200 font-medium'"
                            class="px-2.5 py-1 rounded-lg transition-colors cursor-pointer shrink-0 min-h-[32px] flex items-center">
                        Wilayah I
                    </button>
                    <button type="button"
                            @click="kwarranZoneFilter = 'wilayah_2'"
                            :class="kwarranZoneFilter === 'wilayah_2' 
                                ? 'bg-sage text-white font-bold shadow-2xs' 
                                : 'bg-stone-100 text-stone-600 hover:bg-stone-200 font-medium'"
                            class="px-2.5 py-1 rounded-lg transition-colors cursor-pointer shrink-0 min-h-[32px] flex items-center">
                        Wilayah II
                    </button>
                    <button type="button"
                            @click="kwarranZoneFilter = 'wilayah_3'"
                            :class="kwarranZoneFilter === 'wilayah_3' 
                                ? 'bg-sage text-white font-bold shadow-2xs' 
                                : 'bg-stone-100 text-stone-600 hover:bg-stone-200 font-medium'"
                            class="px-2.5 py-1 rounded-lg transition-colors cursor-pointer shrink-0 min-h-[32px] flex items-center">
                        Wilayah III
                    </button>
                    <button type="button"
                            @click="kwarranZoneFilter = 'wilayah_4'"
                            :class="kwarranZoneFilter === 'wilayah_4' 
                                ? 'bg-sage text-white font-bold shadow-2xs' 
                                : 'bg-stone-100 text-stone-600 hover:bg-stone-200 font-medium'"
                            class="px-2.5 py-1 rounded-lg transition-colors cursor-pointer shrink-0 min-h-[32px] flex items-center">
                        Wilayah IV
                    </button>
                    <button type="button"
                            @click="kwarranZoneFilter = 'wilayah_5'"
                            :class="kwarranZoneFilter === 'wilayah_5' 
                                ? 'bg-sage text-white font-bold shadow-2xs' 
                                : 'bg-stone-100 text-stone-600 hover:bg-stone-200 font-medium'"
                            class="px-2.5 py-1 rounded-lg transition-colors cursor-pointer shrink-0 min-h-[32px] flex items-center">
                        Wilayah V
                    </button>
                </div>
            </div>

            {{-- Kwarran List Content --}}
            <div class="overflow-y-auto p-3 sm:p-4 flex-1">
                {{-- Status Bar --}}
                <div class="px-2 pb-2 text-[11px] font-medium text-stone-500 flex items-center justify-between">
                    <span>Menampilkan <strong class="text-slate-900 font-bold" x-text="filteredKwarrans.length"></strong> ranting</span>
                    <span class="text-stone-400">Klik nama ranting untuk memuat data</span>
                </div>

                {{-- Empty State --}}
                <div x-show="filteredKwarrans.length === 0" 
                     class="py-12 px-4 text-center space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-full bg-stone-100 text-stone-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-slate-700">Kwartir Ranting tidak ditemukan</p>
                    <p class="text-[11px] text-stone-500 max-w-xs mx-auto">
                        Tidak ada ranting yang cocok dengan kata kunci "<span class="font-bold text-slate-800" x-text="kwarranSearch"></span>".
                    </p>
                    <button type="button"
                            @click="kwarranSearch = ''; kwarranZoneFilter = 'all'"
                            class="mt-2 text-xs font-bold text-sage hover:underline cursor-pointer">
                        Reset Pencarian
                    </button>
                </div>

                {{-- 2-Column Responsive Grid --}}
                <div x-show="filteredKwarrans.length > 0" 
                     class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <template x-for="item in filteredKwarrans" :key="item.id || item.id_instansi">
                        <button type="button"
                                @click="switchKwarran(item)"
                                :class="String(activeKwarran.id_instansi) === String(item.id_instansi) 
                                    ? 'bg-sand/50/60 border-sage text-sage ring-1 ring-sage/30 font-bold' 
                                    : 'bg-white hover:bg-alabaster border-stone-200 text-slate-800 hover:-sage/40'"
                                class="w-full p-3 rounded-xl border text-left transition-[color,background-color,border-color,box-shadow,transform] flex items-center justify-between gap-3 min-h-11 cursor-pointer group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                            
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg text-[11px] font-mono font-bold flex items-center justify-center shrink-0 border"
                                      :class="String(activeKwarran.id_instansi) === String(item.id_instansi) 
                                          ? 'bg-sage text-white border-sage' 
                                          : 'bg-stone-100 text-stone-600 border-stone-200 group-hover:bg-sage/90 group-hover:text-white group-hover:-sage'">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <div class="text-xs font-bold truncate group-hover:text-sage" x-text="item.name"></div>
                                    <div class="text-[10px] text-stone-400 truncate" x-text="item.zone_label || ('Wilayah ' + (item.id_panduwil || ''))"></div>
                                </div>
                            </div>

                            {{-- Active Badge / Arrow indicator --}}
                            <div class="shrink-0 flex items-center gap-1.5">
                                <span x-show="String(activeKwarran.id_instansi) === String(item.id_instansi)" 
                                      class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sage text-white flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Aktif</span>
                                </span>
                                <svg x-show="String(activeKwarran.id_instansi) !== String(item.id_instansi)" 
                                     class="w-4 h-4 text-stone-300 group-hover:text-sage group-hover:translate-x-0.5 transition-transform" 
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="px-5 py-3 border-t border-stone-200 bg-alabaster flex items-center justify-between text-xs text-stone-500 shrink-0">
                <span>Ranting aktif: <strong class="text-slate-800 font-bold" x-text="activeKwarran.name"></strong></span>
                <button type="button"
                        @click="closeKwarranModal()"
                        class="px-4 py-2 rounded-lg bg-stone-200 hover:bg-stone-300 text-slate-800 font-semibold transition-colors cursor-pointer min-h-[36px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
