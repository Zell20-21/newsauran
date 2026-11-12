{{-- ========================================================================= --}}
{{-- TAB 3: VERIFIKASI ASESOR (Lembar Verifikasi Sidang Lapangan) --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'verifikasi'" x-cloak class="space-y-4">
    
    {{-- Scope Switcher & Search Bar Toolbar --}}
    <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-stone-200 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3 cursor-default">
        {{-- Dual-Scope Buttons --}}
        <div class="flex flex-wrap items-center gap-1.5 p-1 bg-stone-100 rounded-xl border border-stone-200"
             role="group"
             aria-label="Filter Lingkup Bidang Penilaian">
            <button type="button"
                    @click="setVerifikasiScope('all')"
                    :class="activeVerifikasiScope === 'all'
                        ? 'bg-[#065F46] text-white font-bold shadow-xs'
                        : 'bg-transparent text-stone-700 hover:text-stone-900 hover:bg-stone-200/70 font-semibold'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-all cursor-pointer flex items-center gap-1.5 min-h-[36px] focus-visible:outline-2 focus-visible:outline-[#065F46]">
                <span class="w-2 h-2 rounded-full" :class="activeVerifikasiScope === 'all' ? 'bg-emerald-300' : 'bg-stone-400'"></span>
                <span>KESELURUHAN (100%)</span>
            </button>
            <button type="button"
                    @click="setVerifikasiScope('bidang_1')"
                    :class="activeVerifikasiScope === 'bidang_1'
                        ? 'bg-[#844F24] text-white font-bold shadow-xs'
                        : 'bg-transparent text-stone-700 hover:text-stone-900 hover:bg-stone-200/70 font-semibold'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-all cursor-pointer flex items-center gap-1.5 min-h-[36px] focus-visible:outline-2 focus-visible:outline-[#844F24]">
                <span class="w-2 h-2 rounded-full" :class="activeVerifikasiScope === 'bidang_1' ? 'bg-amber-300' : 'bg-stone-400'"></span>
                <span>KEP. KWARNAS 179/2013 (60%)</span>
            </button>
            <button type="button"
                    @click="setVerifikasiScope('bidang_2')"
                    :class="activeVerifikasiScope === 'bidang_2'
                        ? 'bg-[#065F46] text-white font-bold shadow-xs'
                        : 'bg-transparent text-stone-700 hover:text-stone-900 hover:bg-stone-200/70 font-semibold'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-all cursor-pointer flex items-center gap-1.5 min-h-[36px] focus-visible:outline-2 focus-visible:outline-[#065F46]">
                <span class="w-2 h-2 rounded-full" :class="activeVerifikasiScope === 'bidang_2' ? 'bg-emerald-300' : 'bg-stone-400'"></span>
                <span>PETIK PH2530 (40%)</span>
            </button>
        </div>

        {{-- Search Input --}}
        <div class="relative w-full md:w-80">
            <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text"
                   x-model="verifikasiSearch"
                   placeholder="Cari indikator atau eviden verifikasi..."
                   class="w-full pl-9 pr-8 py-2 bg-stone-50 hover:bg-white focus:bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:border-[#844F24] focus:ring-1 focus:ring-[#844F24] transition-colors">
            <button type="button"
                    x-show="verifikasiSearch"
                    @click="verifikasiSearch = ''"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 p-0.5 cursor-pointer"
                    aria-label="Hapus pencarian">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Bidang Selector Pills (Cards Interaktif yang Bisa Diklik) --}}
    <div id="verifikasiCategoryPills"
         class="flex overflow-x-auto gap-2 pb-1 no-scrollbar text-xs"
         role="tablist"
         aria-label="Pilihan Kategori Verifikasi">
        <template x-for="cat in currentVerifikasiCategories" :key="cat.id">
            <button type="button" 
                    @click="activeCategory = cat.id"
                    role="tab"
                    :aria-selected="activeCategory === cat.id"
                    :class="activeCategory === cat.id 
                        ? 'bg-[#9D6638] text-white shadow-xs font-bold border-[#865127]' 
                        : 'bg-[#FFFDF9] text-stone-800 hover:bg-[#F3E8D8] hover:border-[#9D6638] hover:shadow-2xs border-[#DFCEB7]'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all duration-150 cursor-pointer border min-h-[36px] flex items-center gap-1.5 shadow-2xs focus-visible:outline-2 focus-visible:outline-[#9D6638]">
                <span x-text="cat.name"></span>
                <span class="opacity-75 font-mono text-[10px]" x-text="'(' + cat.weight_label + ')'"></span>
            </button>
        </template>
    </div>

    {{-- Verification Matrix Table (Statis - Read Only dengan Tombol Aksi Edit) --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#7D491F] text-white font-bold sticky top-0 z-10">
                    <tr>
                        <th class="px-4 py-3 w-12 text-center">#</th>
                        <th class="px-4 py-3">INDIKATOR PENILAIAN</th>
                        <th class="px-4 py-3">EVIDEN RANTING</th>
                        <th class="px-4 py-3 w-28 text-center font-mono">VOL. AJUAN</th>
                        <th class="px-4 py-3 w-32 text-center font-mono">VOL. ASESOR</th>
                        <th class="px-4 py-3 w-64">CATATAN ASESOR</th>
                        <th class="px-4 py-3 w-32 text-center">STATUS</th>
                        <th class="px-4 py-3 w-24 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    <template x-for="item in currentIndicators" :key="item.id_indikator || item.no">
                        <tr class="transition-colors"
                            :class="item.status === 'belum' ? 'bg-rose-50/60 hover:bg-rose-50' : 'hover:bg-stone-50/80'">
                            <td class="px-4 py-3 text-center font-bold text-stone-600 font-mono" x-text="item.no"></td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-stone-900 leading-snug" x-text="item.name"></div>
                                <div class="text-[11px] text-stone-500 font-mono mt-0.5" x-text="'Maks: ' + item.bobot + ' Poin'"></div>
                            </td>
                            <td class="px-4 py-3 max-w-xs">
                                <div class="line-clamp-2 text-stone-700 leading-relaxed" x-text="item.eviden"></div>
                                <a :href="safeUrl(item.drive_url)" 
                                   :target="safeUrl(item.drive_url) !== '#' ? '_blank' : '_self'" 
                                   :rel="safeUrl(item.drive_url) !== '#' ? 'noopener noreferrer' : ''"
                                   x-show="safeUrl(item.drive_url) !== '#'"
                                   class="text-[11px] text-[#844F24] font-bold hover:text-[#5A3314] hover:underline inline-flex items-center gap-1 mt-1">
                                    <span>Buka Drive</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </a>
                            </td>
                            <td class="px-4 py-3 text-center font-black text-stone-900 font-mono tabular-nums" x-text="item.volume"></td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg bg-stone-100 font-mono font-bold text-stone-800 text-xs tabular-nums border border-stone-200"
                                      x-text="item.evaluator && (item.evaluator.vol_asesor !== undefined && item.evaluator.vol_asesor !== null) ? item.evaluator.vol_asesor : item.volume">
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-stone-700 text-xs line-clamp-2"
                                     x-text="item.evaluator && item.evaluator.review ? item.evaluator.review : (item.notes || 'Berkas fisik dan eviden digital terverifikasi')">
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center whitespace-nowrap px-2.5 py-1 rounded-full text-[10px] font-bold" :class="item.status_class" x-text="item.status_label"></span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button type="button" 
                                        @click="openVerificationModal(item)"
                                        class="px-3 py-1.5 rounded-lg bg-[#844F24] hover:bg-[#6E3F1A] text-white font-bold text-xs transition-all cursor-pointer shadow-2xs active:scale-95 min-h-[32px] inline-flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-[#844F24]">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                    <span>Edit</span>
                                </button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="currentIndicators.length === 0">
                        <td colspan="8" class="p-8 text-center text-stone-400 text-xs">
                            Tidak ada butir indikator yang cocok dengan kriteria pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</section>
