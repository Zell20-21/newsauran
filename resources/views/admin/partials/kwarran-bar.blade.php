{{-- ========================================================================= --}}
{{-- KWARRAN CONTEXT BAR & MODAL TRIGGER --}}
{{-- ========================================================================= --}}
<section class="bg-white p-3.5 sm:p-4 rounded-2xl border border-stone-200 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3 cursor-default"
         aria-label="Pilihan Kwartir Ranting Evaluasi">
    
    {{-- Left: Kwarran Context & Searchable Combobox (Best Practice UX) --}}
    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
        <span class="text-xs font-bold text-stone-500 uppercase tracking-wider">Kwartir Ranting:</span>
        
        {{-- Searchable Combobox Popover --}}
        <div class="relative" 
             x-data="{ popoverOpen: false, search: '' }" 
             @click.outside="popoverOpen = false" 
             @keydown.escape.window="popoverOpen = false">
            
            {{-- Trigger Button (Card Interaktif yang Bisa Diklik) --}}
            <button type="button" 
                    @click="popoverOpen = !popoverOpen; if(popoverOpen) { search = ''; $nextTick(() => $refs.kwarranSearchInput?.focus()); }"
                    class="min-h-11 px-3.5 py-2 rounded-xl bg-[#FFFDF9] hover:bg-[#F3E8D8] text-stone-900 border border-[#9D6638] flex items-center justify-between gap-3 text-xs sm:text-sm font-bold transition-all cursor-pointer shadow-2xs hover:shadow-xs min-w-[210px] sm:min-w-[270px] max-w-[320px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#9D6638]"
                    aria-haspopup="listbox"
                    :aria-expanded="popoverOpen"
                    title="Pilih Kwartir Ranting Evaluasi (40 Ranting)">
                <div class="flex items-center gap-2 min-w-0">
                    <svg class="w-4 h-4 text-[#844F24] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="truncate" x-text="activeKwarran.name">{{ $activeKwarran['name'] ?? 'KWARRAN BABAKAN MADANG' }}</span>
                </div>
                <svg class="w-4 h-4 text-[#844F24] shrink-0 transition-transform duration-200" :class="popoverOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            {{-- Floating Popover (Mengambang di bawah tombol, TIDAK menggelapkan layar) --}}
            <div x-show="popoverOpen" 
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 translate-y-1.5"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-1.5"
                 style="display: none;"
                 class="absolute left-0 top-full mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-md border border-stone-200 z-50 overflow-hidden flex flex-col max-h-[380px]"
                 role="listbox"
                 aria-label="Daftar 40 Kwartir Ranting se-Kabupaten Bogor">
                
                {{-- Search Box Header --}}
                <div class="p-2.5 bg-stone-50 border-b border-stone-200 shrink-0">
                    <div class="relative">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input x-ref="kwarranSearchInput"
                               type="text" 
                               x-model="search" 
                               placeholder="Ketik nama ranting (mis: Rumpin, Ciawi)..."
                               class="w-full pl-9 pr-8 py-2 bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:border-[#9D6638] focus:ring-1 focus:ring-[#9D6638]">
                        <button type="button" 
                                x-show="search" 
                                @click="search = ''; $refs.kwarranSearchInput?.focus()" 
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 p-1"
                                aria-label="Hapus kata kunci">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Scrollable List of 40 Kwarrans --}}
                <div class="overflow-y-auto divide-y divide-stone-100 py-1 text-xs">
                    <template x-for="item in allKwarrans.filter(k => !search || k.name.toLowerCase().includes(search.toLowerCase()) || (k.district && k.district.toLowerCase().includes(search.toLowerCase())))" :key="item.id">
                        <button type="button"
                                role="option"
                                :aria-selected="String(activeKwarran.name) === String(item.name)"
                                @click="switchKwarran(item.name); popoverOpen = false"
                                class="w-full px-4 py-2.5 text-left hover:bg-[#F6F1E8] flex items-center justify-between transition cursor-pointer group"
                                :class="String(activeKwarran.name) === String(item.name) ? 'bg-[#E2F0D9]/50 font-bold text-[#2D6A2E]' : 'text-stone-800'">
                            <div class="min-w-0 pr-2">
                                <div class="font-bold text-xs group-hover:text-[#9D6638] truncate" x-text="item.name"></div>
                                <div class="text-[10px] text-stone-400 truncate" x-text="item.zone_label || item.wilayah"></div>
                            </div>
                            <span x-show="String(activeKwarran.name) === String(item.name)" 
                                  class="shrink-0 text-[10px] bg-[#2D6A2E] text-white px-2 py-0.5 rounded-full font-bold flex items-center gap-1">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                <span>Aktif</span>
                            </span>
                        </button>
                    </template>
                    
                    {{-- Empty State --}}
                    <div x-show="allKwarrans.filter(k => !search || k.name.toLowerCase().includes(search.toLowerCase()) || (k.district && k.district.toLowerCase().includes(search.toLowerCase()))).length === 0" 
                         class="p-4 text-center text-xs text-stone-400">
                        Tidak ada kwartir ranting yang cocok dengan "<span x-text="search" class="font-semibold text-stone-600"></span>".
                    </div>
                </div>

                {{-- Popover Footer --}}
                <div class="p-2 bg-stone-50 border-t border-stone-200 text-[10px] text-stone-500 text-center shrink-0">
                    <span x-text="allKwarrans.length">{{ $total_kwarran ?? count($allKwarrans) }}</span> Kwartir Ranting se-Kabupaten Bogor
                </div>
            </div>
        </div>

        {{-- Progress Badge --}}
        <div class="flex items-center gap-2 text-xs">
            <span class="px-2.5 py-1 rounded-lg bg-[#E2F0D9] text-[#2D6A2E] font-bold border border-[#C5E1B5] text-[11px] font-mono tabular-nums">
                Progres Eviden: <span x-text="(activeKwarran.progress_filled ?? 21) + '/' + (activeKwarran.progress_total ?? 25) + ' Butir (' + (activeKwarran.progress_percent ?? 84) + '%)'">21/25 Butir (84%)</span>
            </span>
            <span class="px-2 py-1 rounded-lg bg-stone-100 text-stone-600 font-semibold border border-stone-200 text-[11px] hidden sm:inline"
                  x-text="activeKwarran.wilayah ?? 'Wilayah V'">
                Wilayah V
            </span>
        </div>
    </div>

    {{-- Right: Operational Actions (Tombol Aksi Nyata & Hirarki Visual) --}}
    <div class="flex items-center gap-2 shrink-0 self-stretch md:self-auto justify-end">
        <button type="button" 
                @click="exportActiveKwarranSummary()"
                class="min-h-11 px-3.5 py-1.5 rounded-xl bg-[#EDE3D3] hover:bg-[#E2D5C3] text-[#4A2F1A] font-bold text-xs transition border border-[#D5C2AA] flex items-center gap-1.5 cursor-pointer shadow-2xs active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#844F24]"
                title="Unduh seluruh data isian dan skor eviden Kwartir Ranting aktif sebagai berkas CSV">
            <svg class="w-4 h-4 text-[#5A3820]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Unduh CSV Ranting</span>
        </button>
        <button type="button" 
                @click="printReport()"
                class="min-h-11 px-3.5 py-1.5 rounded-xl bg-[#844F24] hover:bg-[#6E3F1A] text-white font-bold text-xs transition-all shadow-xs hover:shadow flex items-center gap-1.5 cursor-pointer active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                title="Cetak lembar rekapitulasi evaluasi ranting aktif">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            <span>Cetak / PDF</span>
        </button>
    </div>

</section>

