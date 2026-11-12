{{-- ========================================================================= --}}
{{-- TAB 2: INPUT DATA EVIDEN (Entry & Evaluasi Instrumen) --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'input_eviden'" x-cloak class="space-y-4">

    {{-- Switch Button Toolbar (Gambar 2): KEP. KWARNAS 179/2013 (60%) vs PETIK PH2530 (40%) --}}
    <div class="bg-white p-3 sm:p-3.5 rounded-2xl border border-stone-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 cursor-default">
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="text-xs font-bold text-stone-500 uppercase tracking-wider hidden sm:inline">Lingkup Bidang:</span>
            <div class="inline-flex p-1 bg-[#F2ECE1] rounded-xl border border-[#DFCEB7] text-xs font-semibold shadow-2xs"
                 role="tablist"
                 aria-label="Pilihan Lingkup Instrumen Penilaian">
                <button type="button" 
                        @click="setInputEvidenScope('bidang_1')"
                        role="tab"
                        :aria-selected="inputEvidenScope === 'bidang_1'"
                        :class="inputEvidenScope === 'bidang_1' 
                            ? 'bg-[#844F24] text-white shadow-xs font-bold' 
                            : 'text-[#5A3820] hover:text-stone-900 font-semibold'"
                        class="px-3.5 sm:px-5 py-2 rounded-lg transition-all cursor-pointer flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full" :class="inputEvidenScope === 'bidang_1' ? 'bg-amber-200' : 'bg-transparent'"></span>
                    <span>KEP. KWARNAS 179/2013 (60%)</span>
                </button>
                <button type="button" 
                        @click="setInputEvidenScope('bidang_2')"
                        role="tab"
                        :aria-selected="inputEvidenScope === 'bidang_2'"
                        :class="inputEvidenScope === 'bidang_2' 
                            ? 'bg-[#065F46] text-white shadow-xs font-bold' 
                            : 'text-[#5A3820] hover:text-stone-900 font-semibold'"
                        class="px-3.5 sm:px-4 py-2 rounded-lg transition-all cursor-pointer flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full" :class="inputEvidenScope === 'bidang_2' ? 'bg-[#00DF89]' : 'bg-transparent'"></span>
                    <span>PETIK PH2530 (40%)</span>
                </button>
            </div>
        </div>

        <div class="flex items-center gap-2 text-xs font-mono font-bold text-stone-500">
            <span class="px-2.5 py-1 rounded-lg bg-stone-100 border border-stone-200"
                  x-text="inputEvidenScope === 'bidang_1' ? '5 Bidang Portofolio (Bobot 60%)' : '11 Aspek Penilaian Lapangan (Bobot 40%)'">
                5 Bidang Portofolio (Bobot 60%)
            </span>
        </div>
    </div>

    {{-- Category Navigation Pills (Filtered by Switch Button) --}}
    <div :class="inputEvidenScope === 'bidang_1' ? 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5' : 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-2.5'"
         role="tablist"
         aria-label="Kategori Bidang Penilaian">
        <template x-for="cat in currentInputEvidenCategories" :key="cat.id">
            <button type="button" 
                    @click="activeCategory = cat.id; if(currentIndicators.length > 0) selectedIndicator = currentIndicators[0];"
                    role="tab"
                    :aria-selected="activeCategory === cat.id"
                    :class="activeCategory === cat.id 
                        ? (inputEvidenScope === 'bidang_2' ? 'bg-[#065F46] text-white shadow-xs border-[#044432]' : 'bg-[#844F24] text-white shadow-xs border-[#663A16]') 
                        : 'bg-[#FFFDF9] text-stone-800 hover:bg-[#F3E8D8] hover:border-[#9D6638] hover:shadow-xs hover:-translate-y-0.5 border-[#DFCEB7]'"
                    class="p-3 rounded-2xl border text-left transition-all duration-150 cursor-pointer flex flex-col justify-between min-h-[64px] shadow-2xs focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-[#9D6638]">
                <div class="flex items-start justify-between gap-1.5">
                    <span class="text-xs font-bold leading-tight line-clamp-1" x-text="cat.name"></span>
                    <span class="text-[10px] font-black font-mono px-1.5 py-0.5 rounded-md shrink-0" 
                          :class="activeCategory === cat.id ? 'bg-white/20 text-white' : 'bg-[#EFE5D6] text-[#5A3820]'" 
                          x-text="cat.weight_label"></span>
                </div>
                <div class="flex items-center justify-between text-[11px] opacity-80 mt-1 font-mono">
                    <span x-text="cat.count + ' Indikator'"></span>
                    <span class="text-[10px] font-bold opacity-90" 
                          :class="inputEvidenScope === 'bidang_2' ? 'text-[#065F46]' : 'text-[#844F24]'"
                          x-show="activeCategory !== cat.id">&rarr;</span>
                </div>
            </button>
        </template>
    </div>

    {{-- Master-Detail Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        
        {{-- Left: Indicator List (Cards Interaktif yang Bisa Diklik) --}}
        <div class="lg:col-span-5 space-y-2 max-h-[720px] overflow-y-auto pr-1">
            <template x-for="item in currentIndicators" :key="item.id_indikator || item.no">
                <div @click="selectedIndicator = item"
                     :class="selectedIndicator.no === item.no 
                         ? 'border-[#9D6638] ring-2 ring-[#9D6638]/25 bg-[#F5ECE0] shadow-xs' 
                         : (item.status === 'belum'
                             ? 'border-rose-200 bg-rose-50/60 hover:bg-rose-50 hover:border-rose-300 hover:shadow-2xs hover:-translate-y-0.5'
                             : 'border-[#E3D7C5] bg-[#FFFDF9] hover:bg-[#F3E8D8] hover:border-[#9D6638] hover:shadow-2xs hover:-translate-y-0.5')"
                     class="p-3 rounded-2xl border transition-[color,background-color,border-color,box-shadow,transform] duration-150 shadow-2xs cursor-pointer">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-[#EFE5D6] text-[#5A3820] text-[10px] font-mono font-bold flex items-center justify-center shrink-0 border border-[#DFCEB7]" 
                                  x-text="item.code || item.no"></span>
                            <h4 class="text-xs font-bold text-stone-900 line-clamp-1" x-text="item.name"></h4>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0" 
                              :class="item.status_class" 
                              x-text="item.status_label"></span>
                    </div>
                    <p class="text-[11px] text-stone-500 mt-1 line-clamp-1" x-text="item.eviden"></p>
                    <div class="mt-2 pt-1.5 border-t border-[#EAE0D2] flex items-center justify-between text-[11px] text-stone-500">
                        <span>Bobot: <strong class="text-stone-800 font-mono" x-text="item.bobot + ' Poin'"></strong></span>
                        <span class="font-bold text-[#065F46] font-mono" x-text="'Volume: ' + item.volume + '/' + item.target_min"></span>
                    </div>
                </div>
            </template>
        </div>

        {{-- Right: Indicator Form Editor (Card Kontainer Statis - Gabisa Diklik) --}}
        <div class="lg:col-span-7 bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
            
            {{-- Header Panel (Banner Statis Penanda Panel, Bukan Tombol) --}}
            <div class="bg-[#F2ECE1] p-4 border-b border-[#DFCEB7]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#844F24]">INSTRUMEN PENILAIAN</div>
                        <h3 class="text-sm sm:text-base font-black tracking-tight mt-0.5 text-[#361C0A]" 
                            x-text="selectedIndicator.full_name ?? selectedIndicator.name"></h3>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2.5 py-1 rounded-lg bg-[#E5DAC8] text-[#5A3820] border border-[#D5C6B0] text-xs font-bold font-mono" 
                              x-text="'Bobot: ' + selectedIndicator.bobot + ' Poin'"></span>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold whitespace-nowrap"
                              :class="selectedIndicator.status_class || 'bg-stone-100 text-stone-700 border border-stone-200'"
                              x-text="selectedIndicator.status_label"></span>
                    </div>
                </div>
            </div>

            {{-- Form Body --}}
            <div class="p-4 sm:p-5 space-y-4">
                
                {{-- Standard Rules Info --}}
                <div class="p-3 rounded-xl bg-stone-50 border border-stone-200 text-xs text-stone-700 space-y-1">
                    <div class="font-bold text-stone-900 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-[#9D6638]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Ketentuan Eviden Standar SAURAN {{ $assessmentYear }}:</span>
                    </div>
                    <p class="leading-relaxed text-[11px] text-stone-600" 
                       x-text="selectedIndicator.standard_rule ?? 'Meliputi berkas fisik terverifikasi, dokumen PDF sah bertanda tangan, dan tautan Google Drive resmi.'"></p>
                </div>

                {{-- Volume Counter --}}
                <div>
                    <label class="block text-xs font-bold text-stone-900 mb-1.5">Volume / Kuantitas Pelaksanaan</label>
                    <div class="flex items-center gap-3">
                        <div class="inline-flex items-stretch border border-stone-300 rounded-xl bg-white shadow-2xs overflow-hidden focus-within:border-[#9D6638] focus-within:ring-2 focus-within:ring-[#9D6638]/20 transition-colors">
                            <button type="button" 
                                    @click="if(selectedIndicator.volume > 0) selectedIndicator.volume = Math.max(0, selectedIndicator.volume - 5)" 
                                    class="px-3.5 py-2 text-stone-600 hover:text-stone-900 hover:bg-stone-100 active:bg-stone-200 font-bold cursor-pointer text-sm select-none min-h-11 transition-colors border-r border-stone-200 flex items-center justify-center shrink-0 min-w-10">−</button>
                            <input type="number" 
                                   x-model.number="selectedIndicator.volume" 
                                   min="0" 
                                   max="100"
                                   class="w-16 text-center text-xs font-black text-stone-900 bg-white py-2 focus:outline-none focus-visible:ring-1 focus-visible:ring-[#9D6638] font-mono tabular-nums [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                            <button type="button" 
                                    @click="selectedIndicator.volume = Math.min(100, (selectedIndicator.volume || 0) + 5)" 
                                    class="px-3.5 py-2 text-stone-600 hover:text-stone-900 hover:bg-stone-100 active:bg-stone-200 font-bold cursor-pointer text-sm select-none min-h-11 transition-colors border-l border-stone-200 flex items-center justify-center shrink-0 min-w-10">+</button>
                        </div>
                        <div class="text-xs">
                            <span class="text-stone-500">Target Min: <strong class="text-stone-900 font-mono" x-text="selectedIndicator.target_min || 100">100</strong></span>
                            <span class="ml-2 px-2 py-0.5 rounded-md font-bold bg-[#E2F0D9] text-[#2D6A2E] text-[10px] font-mono tabular-nums">
                                <span x-text="Math.round(((selectedIndicator.volume || 0) / (selectedIndicator.target_min || 100)) * 100) + '%'"></span> Pemenuhan
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Google Drive URL --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-bold text-stone-900">Tautan Dokumen Pendukung (Google Drive / Penyimpanan Awan)</label>
                        <span class="text-[11px] text-[#2D6A2E] font-semibold" x-text="selectedIndicator.drive_permission ?? 'Tautan Tersedia'"></span>
                    </div>
                    <div class="flex gap-2">
                        <input type="url" 
                               x-model="selectedIndicator.drive_url"
                               placeholder="https://drive.google.com/..." 
                               class="flex-grow text-xs bg-white border border-stone-300 rounded-xl px-3 py-2.5 text-stone-900 placeholder-stone-400 focus:outline-none focus:border-[#9D6638] focus-visible:ring-2 focus-visible:ring-[#9D6638]/20 shadow-2xs transition-colors">
                        <a :href="safeUrl(selectedIndicator.drive_url)" 
                           :target="safeUrl(selectedIndicator.drive_url) !== '#' ? '_blank' : '_self'"
                           :rel="safeUrl(selectedIndicator.drive_url) !== '#' ? 'noopener noreferrer' : ''"
                           :class="safeUrl(selectedIndicator.drive_url) !== '#' ? 'bg-[#EDE3D3] hover:bg-[#E2D5C3] text-[#4A2F1A] border border-[#D5C2AA] cursor-pointer shadow-2xs' : 'bg-stone-100 text-stone-400 cursor-not-allowed border border-stone-200'"
                           class="px-3.5 py-2.5 rounded-xl font-bold text-xs transition-colors flex items-center gap-1.5 shrink-0 min-h-11 active:scale-[0.98]"
                           title="Buka dokumen di tab baru">
                            <span>Buka Drive</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Notes textarea --}}
                <div>
                    <label class="block text-xs font-bold text-stone-900 mb-1.5">Catatan Pengantar Dokumen</label>
                    <textarea rows="3" 
                              x-model="selectedIndicator.notes"
                              placeholder="Uraikan nomor surat, rincian fisik, atau petunjuk berkas..."
                              class="w-full text-xs bg-white border border-stone-300 rounded-xl p-3 text-stone-900 placeholder-stone-400 focus:outline-none focus:border-[#9D6638] focus-visible:ring-2 focus-visible:ring-[#9D6638]/20 shadow-2xs transition-colors"></textarea>
                </div>

                {{-- Evaluator Result Box (Statis - Gabisa Diklik) --}}
                <div class="p-3.5 rounded-xl border border-amber-200 bg-amber-50/70 space-y-2.5 cursor-default">
                    <div class="flex items-center justify-between text-xs font-bold border-b border-amber-200 pb-2">
                        <span class="text-amber-900 uppercase flex items-center gap-1.5 text-[11px]">
                            <svg class="w-3.5 h-3.5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <span>Catatan & Validasi Tim Asesor Lapangan</span>
                        </span>
                        <span class="text-[10px] text-amber-800" x-text="selectedIndicator.evaluator?.validator || 'Tim Asesor Kwarcab'"></span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                        <div class="p-2.5 rounded-lg bg-white border border-amber-200">
                            <div class="text-[10px] text-stone-500 uppercase font-semibold">Volume Asesor</div>
                            <div class="font-bold text-stone-900 text-xs mt-0.5" x-text="selectedIndicator.evaluator?.volume_diakui || 'Belum diverifikasi'"></div>
                        </div>
                        <div class="p-2.5 rounded-lg bg-white border border-amber-200">
                            <div class="text-[10px] text-stone-500 uppercase font-semibold">Skor Akhir</div>
                            <div class="font-black text-[#844F24] text-xs font-mono mt-0.5" x-text="selectedIndicator.evaluator?.skor_final || '0.00 Poin'"></div>
                        </div>
                        <div class="p-2.5 rounded-lg bg-white border border-amber-200">
                            <div class="text-[10px] text-stone-500 uppercase font-semibold">Status Pengesahan</div>
                            <div class="font-bold text-[#065F46] text-xs mt-0.5" x-text="selectedIndicator.evaluator?.status_pengesahan || 'Menunggu Sidang'"></div>
                        </div>
                    </div>
                    <div class="text-xs text-stone-700 bg-white p-2.5 rounded-lg border border-amber-200 leading-relaxed" 
                         x-text="selectedIndicator.evaluator?.review || 'Belum ada catatan khusus dari tim penilai.'"></div>
                </div>

                {{-- Action Buttons (Tombol Aksi Jelas) --}}
                <div class="pt-2 flex items-center justify-between gap-3 border-t border-stone-200">
                    <button type="button" 
                            @click="saveIndicator()" 
                            :disabled="isSaving"
                            :class="isSaving ? 'opacity-70 cursor-not-allowed' : 'cursor-pointer hover:bg-[#6E3F1A] active:scale-[0.98] shadow-xs hover:shadow'"
                            class="px-5 py-2.5 rounded-xl bg-[#844F24] text-white font-bold text-xs transition-all flex items-center gap-2 min-h-11 focus-visible:outline-2 focus-visible:outline-[#844F24]">
                        <svg x-show="!isSaving" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        <svg x-show="isSaving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span x-text="isSaving ? 'Menyimpan...' : 'Simpan Perubahan'">Simpan Perubahan</span>
                    </button>

                    <button type="button" 
                            @click="selectNextIndicator()"
                            class="text-xs font-bold text-[#844F24] hover:text-[#5A3314] flex items-center gap-1.5 cursor-pointer min-h-11 px-3">
                        <span>Butir Berikutnya</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>

            </div>
        </div>

    </div>

</section>
