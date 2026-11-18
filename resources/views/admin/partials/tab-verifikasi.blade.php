{{-- ========================================================================= --}}
{{-- TAB 2: VERIFIKASI & MONITORING EVIDEN (Unified Monitoring Matrix) --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'verifikasi'" x-cloak class="space-y-4">
    
    {{-- Scope Switcher, Status Filter & Search Bar Toolbar --}}
    <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-stone-200 shadow-2xs flex flex-col lg:flex-row lg:items-center justify-between gap-3 cursor-default">
        {{-- Dual-Scope Buttons --}}
        <div class="flex flex-wrap items-center gap-1.5 p-1 bg-stone-100 rounded-xl border border-stone-200"
             role="group"
             aria-label="Filter Lingkup Bidang Penilaian">
            <button type="button"
                    @click="setVerifikasiScope('all')"
                    :class="activeVerifikasiScope === 'all'
                        ? 'bg-sage text-white font-bold shadow-xs'
                        : 'bg-transparent text-stone-700 hover:text-stone-900 hover:bg-stone-200/70 font-semibold'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-colors cursor-pointer flex items-center gap-1.5 min-h-[36px] focus-visible:outline-2 focus-visible:outline-sage">
                <span class="w-2 h-2 rounded-full" :class="activeVerifikasiScope === 'all' ? 'bg-emerald-300' : 'bg-stone-400'"></span>
                <span>KESELURUHAN (100%)</span>
            </button>
            <button type="button"
                    @click="setVerifikasiScope('bidang_1')"
                    :class="activeVerifikasiScope === 'bidang_1'
                        ? 'bg-taupe text-stone-900 font-bold shadow-xs'
                        : 'bg-transparent text-stone-700 hover:text-stone-900 hover:bg-stone-200/70 font-semibold'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-colors cursor-pointer flex items-center gap-1.5 min-h-[36px] focus-visible:outline-2 focus-visible:outline-sage">
                <span class="w-2 h-2 rounded-full" :class="activeVerifikasiScope === 'bidang_1' ? 'bg-stone-900' : 'bg-stone-400'"></span>
                <span>KEP. KWARNAS 179/2013 (60%)</span>
            </button>
            <button type="button"
                    @click="setVerifikasiScope('bidang_2')"
                    :class="activeVerifikasiScope === 'bidang_2'
                        ? 'bg-sage text-white font-bold shadow-xs'
                        : 'bg-transparent text-stone-700 hover:text-stone-900 hover:bg-stone-200/70 font-semibold'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-colors cursor-pointer flex items-center gap-1.5 min-h-[36px] focus-visible:outline-2 focus-visible:outline-sage">
                <span class="w-2 h-2 rounded-full" :class="activeVerifikasiScope === 'bidang_2' ? 'bg-emerald-300' : 'bg-stone-400'"></span>
                <span>PETIK PH2530 (40%)</span>
            </button>
        </div>

        {{-- Period, Status Filter & Search Input --}}
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
            <select aria-label="Pilih Periode Verifikasi"
                    :value="dashboardPeriod"
                    @change="setDashboardPeriod($event.target.value)"
                    class="px-3 py-2 bg-stone-50 hover:bg-white focus:bg-white border border-stone-300 rounded-xl text-xs font-bold text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage min-h-[38px] cursor-pointer">
                <template x-for="p in dashboardPeriods" :key="p.id_periode">
                    <option :value="p.th_periode"
                            :selected="p.th_periode === dashboardPeriod"
                            x-text="p.th_periode + (p.is_active ? ' (Aktif)' : '')"></option>
                </template>
            </select>

            <select x-model="verifikasiStatusFilter"
                    aria-label="Filter status kelengkapan eviden"
                    class="px-3 py-2 bg-stone-50 hover:bg-white focus:bg-white border border-stone-300 rounded-xl text-xs font-semibold text-stone-700 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage min-h-[38px] cursor-pointer">
                <option value="all">Semua Status</option>
                <option value="belum_isi">Belum Isi</option>
                <option value="belum_lengkap">Belum Lengkap</option>
                <option value="lengkap">Lengkap</option>
            </select>

            <div class="relative w-full sm:w-72">
                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       x-model="verifikasiSearch"
                       placeholder="Cari indikator, catatan, atau eviden..."
                       class="w-full pl-9 pr-8 py-2 bg-stone-50 hover:bg-white focus:bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage transition-colors">
                <button type="button"
                        x-show="verifikasiSearch"
                        @click="verifikasiSearch = ''"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 p-0.5 cursor-pointer"
                        aria-label="Hapus pencarian">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Bidang Selector Pills dengan Slider Kiri/Kanan --}}
    <div class="relative"
         x-data="horizontalTabSlider({
             refName: 'verifikasiPillsScroll',
             watchKeys: ['activeVerifikasiScope', 'activeCategory'],
             visibleWatch: { key: 'activeNavTab', value: 'verifikasi' }
         })"
         @resize.window.debounce.100ms="checkScroll()">

        {{-- Tombol Geser Kiri --}}
        <button type="button"
                x-show="canScrollLeft"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                @click="scrollTabs('left')"
                class="absolute -left-2.5 sm:-left-3.5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white shadow-md border border-sand text-sage hover:text-stone-900 hover:bg-alabaster flex items-center justify-center cursor-pointer transition-colors focus-visible:outline-2 focus-visible:outline-sage"
                title="Geser bidang ke kiri"
                aria-label="Geser bidang ke kiri">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        <div id="verifikasiCategoryPills"
             x-ref="verifikasiPillsScroll"
             class="flex overflow-x-auto gap-2 py-0.5 px-1 no-scrollbar text-xs scroll-smooth"
             role="tablist"
             aria-label="Pilihan Kategori Verifikasi">
            <template x-for="cat in currentVerifikasiCategories" :key="cat.id">
                <button type="button" 
                        @click="activeCategory = cat.id"
                        role="tab"
                        :data-active="activeCategory === cat.id ? 'true' : 'false'"
                        :aria-selected="activeCategory === cat.id"
                        :class="activeCategory === cat.id 
                            ? 'bg-sage text-white shadow-xs font-bold border-sage' 
                            : 'bg-alabaster text-stone-800 hover:bg-alabaster hover:-sage hover:shadow-2xs border-sand'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-[color,background-color,border-color,box-shadow,transform] duration-200 cursor-pointer border min-h-[36px] flex items-center gap-1.5 shadow-2xs shrink-0 focus-visible:outline-2 focus-visible:outline-sage">
                    <span x-text="cat.name"></span>
                    <span class="opacity-75 font-mono text-[10px]" x-text="'(' + cat.weight_label + ')'"></span>
                </button>
            </template>
        </div>

        {{-- Tombol Geser Kanan --}}
        <button type="button"
                x-show="canScrollRight"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                @click="scrollTabs('right')"
                class="absolute -right-2.5 sm:-right-3.5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white shadow-md border border-sand text-sage hover:text-stone-900 hover:bg-alabaster flex items-center justify-center cursor-pointer transition-colors focus-visible:outline-2 focus-visible:outline-sage"
                title="Geser bidang ke kanan"
                aria-label="Geser bidang ke kanan">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    {{-- Unified Monitoring & Verification Matrix Table --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-sage text-white font-bold sticky top-0 z-10">
                    <tr>
                        <th class="px-4 py-3 w-12 text-center">#</th>
                        <th class="px-4 py-3">INDIKATOR PENILAIAN</th>
                        <th class="px-4 py-3">AJUAN &amp; CATATAN RANTING</th>
                        <th class="px-4 py-3 w-28 text-right font-mono">NILAI MANDIRI</th>
                        <th class="px-4 py-3 w-32 text-right font-mono">NILAI AKHIR</th>
                        <th class="px-4 py-3 w-64">CATATAN ASESOR</th>
                        <th class="px-4 py-3 w-32 text-center">STATUS</th>
                        <th class="px-4 py-3 w-24 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    <template x-for="item in currentIndicators" :key="item.id_indikator || item.no">
                        <tr class="transition-colors"
                            :class="item.status === 'belum_isi' ? 'bg-stone-50/50 hover:bg-stone-50' : (item.status === 'belum_lengkap' ? 'bg-amber-50/30 hover:bg-amber-50/60' : 'hover:bg-stone-50/80')">
                            <td class="px-4 py-3 text-center font-bold text-stone-600 font-mono" x-text="item.no"></td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-stone-900 leading-snug" x-text="item.name"></div>
                                <div class="text-[11px] text-stone-500 font-mono mt-0.5" x-text="'Bobot Indikator: ' + formatVolume(item.bobot) + '%'"></div>
                            </td>
                            <td class="px-4 py-3 max-w-xs space-y-1">
                                <div class="line-clamp-2 text-stone-700 leading-relaxed" x-text="item.eviden"></div>
                                <p x-show="item.notes"
                                   class="text-[11px] text-stone-500 line-clamp-1"
                                   x-text="'Catatan ranting: ' + item.notes"></p>
                                <a :href="safeUrl(item.drive_url)" 
                                   :target="safeUrl(item.drive_url) !== '#' ? '_blank' : '_self'" 
                                   :rel="safeUrl(item.drive_url) !== '#' ? 'noopener noreferrer' : ''"
                                   x-show="safeUrl(item.drive_url) !== '#'"
                                   class="text-[11px] text-sage font-bold hover:text-stone-900 hover:underline inline-flex items-center gap-1">
                                    <span>Buka Drive</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </a>
                            </td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums">
                                <div class="font-black text-taupe" x-text="Number(item.nilai_mandiri ?? 0).toFixed(2)"></div>
                                <div class="text-[11px] text-stone-500" x-text="'Volume: ' + formatVolume(item.volume ?? 0)"></div>
                            </td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums">
                                <span class="inline-flex items-center justify-end px-2.5 py-1 rounded-lg bg-stone-100 font-bold text-sage text-xs border border-stone-200"
                                      x-text="Number(item.nilai_akhir ?? 0).toFixed(2)">
                                </span>
                                <div class="text-[11px] text-stone-500 mt-0.5" x-text="'Volume: ' + formatVolume(item.evaluator?.vol_asesor ?? 0)"></div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-stone-700 text-xs line-clamp-2"
                                     x-text="item.evaluator && item.evaluator.review ? item.evaluator.review : 'Belum ada catatan khusus dari tim penilai.'">
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center whitespace-nowrap px-2.5 py-1 rounded-full text-[10px] font-bold" :class="item.status_class" x-text="item.status_label"></span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button type="button" 
                                        @click="openVerificationModal(item)"
                                        class="px-3 py-1.5 rounded-lg bg-sage hover:bg-sage/90 text-white font-bold text-xs transition-colors cursor-pointer shadow-2xs active:scale-95 min-h-[32px] inline-flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-sage">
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
