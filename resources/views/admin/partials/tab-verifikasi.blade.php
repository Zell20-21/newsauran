{{-- ========================================================================= --}}
{{-- TAB 3: VERIFIKASI ASESOR (Lembar Verifikasi Sidang Lapangan) --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'verifikasi'" x-cloak class="space-y-4">
    
    {{-- Header Banner & Action (Statis dengan Tombol Aksi Jelas) --}}
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-stone-200 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3 cursor-default">
        <div>
            <h3 class="text-sm font-black text-stone-900 uppercase tracking-tight">LEMBAR VERIFIKASI TIM ASESOR</h3>
            <p class="text-xs text-stone-500 mt-0.5">Validasi bukti eviden fisik & digital Kwartir Ranting untuk penetapan skor akhir sidang pleno.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <span class="px-2.5 py-1 rounded-lg bg-[#E2F0D9] text-[#2D6A2E] text-xs font-bold border border-[#C5E1B5]">
                Mode Verifikasi Aktif
            </span>
            <button type="button" 
                    @click="saveAsesorVerification()" 
                    :disabled="isSaving"
                    :class="isSaving ? 'opacity-70 cursor-not-allowed' : 'hover:bg-[#6E3F1A] cursor-pointer active:scale-[0.98] shadow-xs hover:shadow'"
                    class="px-4 py-2 bg-[#844F24] text-white rounded-xl text-xs font-bold transition-all min-h-11 flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-[#844F24]">
                <svg x-show="!isSaving" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <svg x-show="isSaving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span>Simpan Semua Nilai Asesor</span>
            </button>
        </div>
    </div>

    {{-- Bidang Selector Pills (Cards Interaktif yang Bisa Diklik) --}}
    <div class="flex overflow-x-auto gap-2 pb-1 no-scrollbar text-xs"
         role="tablist"
         aria-label="Pilihan Kategori Verifikasi">
        <template x-for="cat in categories" :key="cat.id">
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

    {{-- Verification Matrix Table (Statis - Gabisa Diklik) --}}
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
                        <th class="px-4 py-3 w-28 text-center">STATUS</th>
                        <th class="px-4 py-3 w-24 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    <template x-for="item in currentIndicators" :key="item.id_indikator || item.no">
                        <tr class="hover:bg-stone-50/80 transition-[background-color]">
                            <td class="px-4 py-3 text-center font-bold text-stone-600 font-mono" x-text="item.no"></td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-stone-900 leading-snug" x-text="item.name"></div>
                                <div class="text-[11px] text-stone-500 font-mono mt-0.5" x-text="'Bobot: ' + item.bobot + ' Poin'"></div>
                            </td>
                            <td class="px-4 py-3 max-w-xs">
                                <div class="line-clamp-2 text-stone-700 leading-relaxed" x-text="item.eviden"></div>
                                <a :href="item.drive_url || '#'" 
                                   :target="item.drive_url ? '_blank' : '_self'" 
                                   x-show="item.drive_url"
                                   class="text-[11px] text-[#844F24] font-bold hover:text-[#5A3314] hover:underline inline-flex items-center gap-1 mt-1">
                                    <span>Buka Drive</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </a>
                            </td>
                            <td class="px-4 py-3 text-center font-black text-stone-900 font-mono tabular-nums" x-text="item.volume"></td>
                            <td class="px-4 py-3 text-center">
                                <input type="number" 
                                       min="0"
                                       max="100"
                                       x-model.number="item.evaluator ? item.evaluator.vol_asesor : item.volume"
                                       class="w-20 text-center text-xs font-bold p-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:border-[#9D6638] focus:ring-1 focus:ring-[#9D6638] font-mono tabular-nums">
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" 
                                       placeholder="Catatan verifikasi..."
                                       x-model="item.evaluator ? item.evaluator.review : item.notes"
                                       class="w-full text-xs p-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:border-[#9D6638] focus:ring-1 focus:ring-[#9D6638]">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold" :class="item.status_class" x-text="item.status_label"></span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button type="button" 
                                        @click="saveAsesorVerification(item)"
                                        :disabled="isSaving"
                                        class="px-3 py-1.5 rounded-lg bg-[#065F46] hover:bg-[#044734] text-white font-bold text-xs transition-all cursor-pointer shadow-2xs active:scale-95 min-h-[30px] focus-visible:outline-2 focus-visible:outline-[#065F46]">
                                    Sah
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

</section>

