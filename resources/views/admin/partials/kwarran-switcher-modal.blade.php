{{-- ========================================================================= --}}
{{-- 40-KWARRAN SEARCHABLE SWITCHER MODAL (Khusus Administrator Kwarcab) --}}
{{-- ========================================================================= --}}
<div x-show="kwarranModalOpen" 
     x-cloak 
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto no-print"
     role="dialog"
     aria-modal="true"
     aria-labelledby="adminKwarranModalTitle"
     @keydown.escape.window="closeKwarranModal()">
    
    {{-- Backdrop --}}
    <div x-show="kwarranModalOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="closeKwarranModal()"
         class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs"></div>

    {{-- Modal Dialog Panel --}}
    <div class="min-h-full flex items-center justify-center p-3 sm:p-4 text-center">
        <div x-show="kwarranModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
             @click.outside="closeKwarranModal()"
             class="w-full max-w-3xl transform overflow-hidden rounded-2xl bg-white text-left align-middle shadow-2xl border border-stone-200 transition-all flex flex-col max-h-[85vh]">
            
            {{-- Modal Header --}}
            <div class="px-5 py-4 bg-[#9D6638] text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-amber-200 border border-white/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 id="adminKwarranModalTitle" class="text-sm sm:text-base font-black tracking-tight text-white">
                            Pilih Kwartir Ranting Evaluasi
                        </h3>
                        <p class="text-[11px] text-[#FFD8B3] leading-none mt-0.5">
                            40 Kwartir Ranting se-Kabupaten Bogor
                        </p>
                    </div>
                </div>
                <button type="button" 
                        @click="closeKwarranModal()"
                        class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer min-h-11 min-w-11 focus-visible:outline-2 focus-visible:outline-white"
                        aria-label="Tutup jendela">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Filter & Search Controls --}}
            <div class="p-4 bg-stone-50 border-b border-stone-200 space-y-3 shrink-0">
                <div class="relative">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text"
                           x-model="kwarranSearch"
                           placeholder="Ketik nama ranting (misal: Babakan Madang, Cibinong, Ciawi)..."
                           class="w-full pl-10 pr-9 py-2.5 bg-white border border-stone-300 rounded-xl text-xs sm:text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:border-[#9D6638] focus:ring-1 focus:ring-[#9D6638]">
                    <button type="button" 
                            x-show="kwarranSearch"
                            @click="kwarranSearch = ''"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 p-1"
                            aria-label="Hapus kata kunci">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Wilayah Filter Pills --}}
                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-0.5 text-xs">
                    <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider shrink-0 mr-1">Zona:</span>
                    <button type="button" 
                            @click="kwarranZoneFilter = 'all'"
                            :class="kwarranZoneFilter === 'all' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200'"
                            class="px-2.5 py-1 rounded-lg transition whitespace-nowrap text-xs cursor-pointer min-h-[30px]">
                        Semua Wilayah
                    </button>
                    <button type="button" 
                            @click="kwarranZoneFilter = 'wilayah_1'"
                            :class="kwarranZoneFilter === 'wilayah_1' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200'"
                            class="px-2.5 py-1 rounded-lg transition whitespace-nowrap text-xs cursor-pointer min-h-[30px]">
                        Wilayah I (Cibinong)
                    </button>
                    <button type="button" 
                            @click="kwarranZoneFilter = 'wilayah_2'"
                            :class="kwarranZoneFilter === 'wilayah_2' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200'"
                            class="px-2.5 py-1 rounded-lg transition whitespace-nowrap text-xs cursor-pointer min-h-[30px]">
                        Wilayah II (Ciawi)
                    </button>
                    <button type="button" 
                            @click="kwarranZoneFilter = 'wilayah_3'"
                            :class="kwarranZoneFilter === 'wilayah_3' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200'"
                            class="px-2.5 py-1 rounded-lg transition whitespace-nowrap text-xs cursor-pointer min-h-[30px]">
                        Wilayah III (Cileungsi)
                    </button>
                    <button type="button" 
                            @click="kwarranZoneFilter = 'wilayah_4'"
                            :class="kwarranZoneFilter === 'wilayah_4' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200'"
                            class="px-2.5 py-1 rounded-lg transition whitespace-nowrap text-xs cursor-pointer min-h-[30px]">
                        Wilayah IV (Leuwiliang)
                    </button>
                    <button type="button" 
                            @click="kwarranZoneFilter = 'wilayah_5'"
                            :class="kwarranZoneFilter === 'wilayah_5' ? 'bg-[#9D6638] text-white shadow-xs font-bold' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200'"
                            class="px-2.5 py-1 rounded-lg transition whitespace-nowrap text-xs cursor-pointer min-h-[30px]">
                        Wilayah V (Parung)
                    </button>
                </div>
            </div>

            {{-- 40 Kwarran List Body --}}
            <div class="p-4 overflow-y-auto flex-grow space-y-2">
                <div class="flex items-center justify-between text-xs text-stone-500 mb-1 px-1">
                    <span>Menampilkan <strong class="text-stone-900 font-bold font-mono tabular-nums" x-text="filteredKwarrans.length"></strong> ranting</span>
                    <span class="text-stone-400">Pilih ranting untuk memuat data evaluasi</span>
                </div>

                {{-- Empty State --}}
                <div x-show="filteredKwarrans.length === 0" 
                     class="py-12 px-4 text-center space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-full bg-stone-100 text-stone-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-stone-700">Kwartir Ranting tidak ditemukan</p>
                    <p class="text-[11px] text-stone-500 max-w-xs mx-auto">
                        Tidak ada ranting yang cocok dengan kata kunci "<span class="font-bold text-stone-800" x-text="kwarranSearch"></span>".
                    </p>
                    <button type="button"
                            @click="kwarranSearch = ''; kwarranZoneFilter = 'all'"
                            class="mt-2 text-xs font-bold text-[#9D6638] hover:underline cursor-pointer min-h-11 inline-flex items-center">
                        Reset Pencarian
                    </button>
                </div>

                {{-- Kwarran Grid --}}
                <div x-show="filteredKwarrans.length > 0" 
                     class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <template x-for="item in filteredKwarrans" :key="item.id || item.id_instansi">
                        <button type="button"
                                @click="switchKwarran(item)"
                                :class="String(activeKwarran.id_instansi) === String(item.id_instansi) || String(activeKwarran.name) === String(item.name)
                                    ? 'bg-[#E2F0D9]/70 border-[#2D6A2E] text-[#1C4E20] ring-1 ring-[#2D6A2E]/30 font-bold' 
                                    : 'bg-white hover:bg-[#FAF7F2] border-stone-200 text-stone-800 hover:border-[#9D6638]/40'"
                                class="w-full p-3 rounded-xl border text-left transition flex items-center justify-between gap-3 min-h-11 cursor-pointer group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#9D6638]">
                            
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg text-[11px] font-mono font-bold flex items-center justify-center shrink-0 border"
                                      :class="String(activeKwarran.id_instansi) === String(item.id_instansi) || String(activeKwarran.name) === String(item.name)
                                          ? 'bg-[#2D6A2E] text-white border-[#2D6A2E]' 
                                          : 'bg-stone-100 text-stone-600 border-stone-200 group-hover:bg-[#9D6638] group-hover:text-white group-hover:border-[#9D6638]'">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <div class="text-xs font-bold truncate group-hover:text-[#9D6638]" x-text="item.name"></div>
                                    <div class="text-[10px] text-stone-400 truncate" x-text="item.zone_label || item.wilayah || ('Wilayah ' + (item.id_panduwil || ''))"></div>
                                </div>
                            </div>

                            <div class="shrink-0 flex items-center gap-1.5">
                                <span x-show="String(activeKwarran.id_instansi) === String(item.id_instansi) || String(activeKwarran.name) === String(item.name)" 
                                      class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#2D6A2E] text-white flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Aktif</span>
                                </span>
                                <svg x-show="String(activeKwarran.id_instansi) !== String(item.id_instansi) && String(activeKwarran.name) !== String(item.name)" 
                                     class="w-4 h-4 text-stone-300 group-hover:text-[#9D6638] group-hover:translate-x-0.5 transition-transform" 
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>

                        </button>
                    </template>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="px-5 py-3 border-t border-stone-200 bg-stone-50 flex items-center justify-between text-xs text-stone-500 shrink-0">
                <span>Ranting saat ini: <strong class="text-stone-900 font-bold" x-text="activeKwarran.name"></strong></span>
                <button type="button"
                        @click="closeKwarranModal()"
                        class="px-4 py-2 rounded-xl bg-stone-200 hover:bg-stone-300 text-stone-800 font-bold transition cursor-pointer min-h-11 focus-visible:outline-2 focus-visible:outline-[#9D6638]">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

