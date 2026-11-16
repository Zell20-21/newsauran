        <div x-show="currentView === 'entry_eviden'" x-cloak x-transition:enter="transition duration-150" class="space-y-5 sm:space-y-6 no-print screen-only">
            <h2 class="sr-only">INPUT DATA EVALUASI</h2>

            {{-- Status Banner jika Mode Entry / Verifikasi Sedang Ditutup --}}
            <div x-show="userRole !== 'asesor' && !isEntryModeOpen" x-cloak class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center gap-3 shadow-2xs">
                <div class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <p class="font-bold text-stone-900">Mode Entry Eviden Sedang Ditutup</p>
                    <p class="text-stone-600 text-[11px] mt-0.5">Administrator Kwarcab sedang menutup mode pengisian eviden. Dokumen eviden saat ini bersifat hanya baca (read-only).</p>
                </div>
            </div>

            <div x-show="userRole === 'asesor' && !isVerifikasiModeOpen" x-cloak class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center gap-3 shadow-2xs">
                <div class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <p class="font-bold text-stone-900">Mode Verifikasi Asesor Sedang Ditutup</p>
                    <p class="text-stone-600 text-[11px] mt-0.5">Administrator Kwarcab sedang menutup mode verifikasi asesor. Pengubahan nilai dan verifikasi eviden saat ini dikunci.</p>
                </div>
            </div>
            <section class="screen-only bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 lg:p-6 mb-5 sm:mb-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <span class="sr-only">EVALUASI KWARRAN TERGIAT</span>
                        <div class="text-xs text-stone-500 font-semibold mb-1">Kwartir Cabang Kabupaten Bogor</div>
                        <h2 class="text-xl sm:text-2xl font-black text-sauran-green tracking-tight uppercase" x-text="activeKwarran.name">
                            {{ $activeKwarran['name'] ?? 'KWARRAN BABAKAN MADANG' }}
                        </h2>
                        <p class="text-xs text-stone-500 mt-0.5">
                            Sistem Terpadu Penilaian Mandiri & Verifikasi Asesor Lapangan
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 self-stretch md:self-auto justify-end">
                        <div x-show="periods.length > 0" class="flex items-center gap-2">
                            <label for="eviden-periode-select" class="text-xs font-bold text-stone-500 uppercase tracking-wider">Periode:</label>
                            <select id="eviden-periode-select"
                                    :value="assessmentYear"
                                    :disabled="isPeriodLoading"
                                    @change="setAssessmentYear($event.target.value)"
                                    aria-label="Pilih Tahun Periode Pengisian Eviden"
                                    class="text-xs font-bold bg-stone-50 text-stone-900 border border-stone-200 rounded-xl px-3 py-2 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-sage cursor-pointer disabled:opacity-60">
                                <template x-for="p in periods" :key="p.id_periode">
                                    <option :value="p.th_periode"
                                            :selected="Number(p.th_periode) === Number(assessmentYear)"
                                            x-text="p.th_periode + (p.is_active ? ' (Aktif)' : '')">
                                    </option>
                                </template>
                            </select>
                        </div>

                        <div class="sr-only">
                            <span>Peran Akun:</span>
                            <span>{{ ($userRole ?? 'kwarran') === 'asesor' ? 'Tim Penilai (Asesor)' : 'Pengurus Ranting (Mandiri)' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Scope Switcher: 100% KESELURUHAN / 60% KWARNAS / 40% PETIK (Dipindah ke tengah di bawah judul) -->
                <div x-show="hasBidang2" class="mt-4 pt-4 border-t border-stone-100 flex items-center justify-center">
                    <div class="inline-flex flex-wrap items-center justify-center bg-stone-100 p-1 rounded-xl border border-stone-200 text-xs font-semibold gap-1"
                         role="tablist"
                         aria-label="Pilihan Lingkup Eviden">
                        <button type="button"
                                @click="setBidangScope('all')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'all'"
                                class="min-h-11 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition-colors duration-200 cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                :class="activeBidangScope === 'all' 
                                    ? 'bg-sauran-green text-white' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'all' ? 'bg-emerald-400' : 'bg-transparent'"></span>
                            <span>KESELURUHAN (100%)</span>
                        </button>
                        <button type="button"
                                @click="setBidangScope('bidang_1')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'bidang_1'"
                                class="min-h-11 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition-colors duration-200 cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                :class="activeBidangScope === 'bidang_1' 
                                    ? 'bg-sauran-green text-white' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'bidang_1' ? 'bg-sand' : 'bg-transparent'"></span>
                            <span>KEP. KWARNAS 179/2013 (60%)</span>
                        </button>
                        <button type="button"
                                @click="setBidangScope('bidang_2')"
                                role="tab"
                                :aria-selected="activeBidangScope === 'bidang_2'"
                                class="min-h-11 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg transition-colors duration-200 cursor-pointer flex items-center gap-1.5 font-bold select-none text-xs focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                :class="activeBidangScope === 'bidang_2' 
                                    ? 'bg-sauran-green text-white' 
                                    : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/50'">
                            <span class="w-2 h-2 rounded-full" :class="activeBidangScope === 'bidang_2' ? 'bg-sand' : 'bg-transparent'"></span>
                            <span>PETIK PH2530 (40%)</span>
                        </button>
                    </div>
                </div>
            </section>

            <div class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-6">
                <!-- Navigasi Tab Bidang Eviden dengan Smooth Horizontal Slider & Chevron -->
                <div class="relative mb-6"
                     x-data="horizontalTabSlider({
                         refName: 'tabScrollEviden',
                         watchKeys: ['activeBidangScope', 'activeTab'],
                         visibleWatch: { key: 'currentView', value: 'entry_eviden' }
                     })"
                     @resize.window.debounce.100ms="checkScroll()">

                    <!-- Tombol Geser Kiri -->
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
                            class="absolute -left-2.5 sm:-left-3.5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white shadow-md border border-stone-200 text-stone-700 hover:text-stone-900 hover:bg-stone-50 flex items-center justify-center cursor-pointer transition-colors focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                            title="Geser bidang ke kiri"
                            aria-label="Geser bidang ke kiri">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <div x-ref="tabScrollEviden"
                         class="flex overflow-x-auto no-scrollbar rounded-xl p-1.5 gap-1.5 bg-sage scroll-smooth"
                         id="tabContainerEviden">
                        <template x-for="cat in currentCategories" :key="cat.id">
                            <button type="button"
                                    @click="setActiveTab(cat.id)"
                                    :data-active="activeTab === cat.id ? 'true' : 'false'"
                                    class="shrink-0 min-w-max py-2.5 px-3.5 text-xs font-bold rounded-lg transition-colors duration-200 cursor-pointer text-center min-h-11 flex items-center justify-center gap-1.5 select-none whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white"
                                    :class="activeTab === cat.id 
                                        ? 'bg-white text-stone-900 font-extrabold' 
                                        : 'text-white hover:bg-white/15 font-bold'">
                                <span x-text="cat.tab_name"></span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded font-mono font-semibold"
                                      :class="activeTab === cat.id ? 'bg-sand text-stone-900 font-bold' : 'bg-black/20 text-white'"
                                      x-text="cat.weight + '%'"></span>
                            </button>
                        </template>
                    </div>

                    <!-- Tombol Geser Kanan -->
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
                            class="absolute -right-2.5 sm:-right-3.5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white shadow-md border border-stone-200 text-stone-700 hover:text-stone-900 hover:bg-stone-50 flex items-center justify-center cursor-pointer transition-colors focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                            title="Geser bidang ke kanan"
                            aria-label="Geser bidang ke kanan">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-stone-200">
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-stone-900" x-text="currentCategoryTitle"></h3>
                        <p class="text-xs text-stone-500 mt-0.5" x-text="currentCategorySubtitle"></p>
                    </div>
<div class="flex items-center gap-3 shrink-0 bg-stone-50 border border-stone-200 px-3.5 py-2 rounded-xl">
                        <div class="text-right">
                            <span class="block text-[11px] font-bold text-stone-800">
                                <span x-text="currentProgress.filled"></span> dari <span x-text="currentProgress.total"></span> Terisi
                            </span>
                            <span class="block text-[10px] text-stone-500 font-medium" x-text="currentProgress.percent + '% Selesai'"></span>
                        </div>
                        <div class="w-24 sm:w-28 h-2.5 bg-stone-200 rounded-full overflow-hidden">
                            <div class="h-full w-full origin-left bg-sauran-green transition-transform duration-500 motion-reduce:transition-none rounded-full"
                                  :style="'transform: scaleX(' + (currentProgress.percent / 100) + ')' "></div>
                        </div>
                    </div>
                </div>
<div class="flex flex-wrap items-center justify-between gap-2.5 mb-5">
                    <div class="inline-flex p-1 rounded-xl bg-stone-100 border border-stone-200 text-xs gap-1">
                        <button type="button"
                                @click="activeFilter = 'all'"
                                class="min-h-11 px-3 py-1.5 rounded-lg font-bold transition-colors flex items-center gap-1.5 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                :class="activeFilter === 'all' 
                                    ? 'bg-white text-stone-900 font-extrabold' 
                                    : 'text-stone-600 hover:text-stone-900'">
                            <span>Semua</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-stone-200 font-mono font-bold"
                                  x-text="currentProgress.total"></span>
                        </button>

                        <button type="button"
                                @click="activeFilter = 'unfilled'"
                                class="min-h-11 px-3 py-1.5 rounded-lg font-bold transition-colors flex items-center gap-1.5 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                :class="activeFilter === 'unfilled' 
                                    ? 'bg-white text-sauran-brown font-extrabold' 
                                    : 'text-stone-600 hover:text-stone-900'">
                            <span>Belum Diisi</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono font-bold"
                                  :class="activeFilter === 'unfilled' ? 'bg-amber-50 text-sauran-brown' : 'bg-stone-200 text-stone-600'"
                                  x-text="currentProgress.unfilled"></span>
                        </button>

                        <button type="button"
                                @click="activeFilter = 'filled'"
                                class="min-h-11 px-3 py-1.5 rounded-lg font-bold transition-colors flex items-center gap-1.5 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                :class="activeFilter === 'filled' 
                                    ? 'bg-white text-sauran-green font-extrabold' 
                                    : 'text-stone-600 hover:text-stone-900'">
                            <span>Sudah Diisi</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono font-bold"
                                  :class="activeFilter === 'filled' ? 'bg-emerald-50 text-sauran-green' : 'bg-stone-200 text-stone-600'"
                                  x-text="currentProgress.filled"></span>
                        </button>
                    </div>

                    <span class="text-xs text-stone-500 font-medium" x-show="activeFilter !== 'all'">
                        Menampilkan <span class="font-bold text-stone-800" x-text="filteredEvidenList.length"></span> dari <span x-text="currentProgress.total"></span> indikator
                    </span>
                </div>
<div class="divide-y divide-stone-200 border border-stone-200 rounded-xl overflow-hidden">
                    <template x-for="(item, idx) in filteredEvidenList" :key="item.id || item.no">
                        <div :id="'item-card-' + item.id"
                             class="transition-colors duration-200"
                             :class="isAccordionOpen(item.id) ? 'bg-white' : 'bg-alabaster/70 hover:bg-alabaster'">
                            <button type="button"
                                    @click="toggleAccordion(item.id)"
                                    :aria-expanded="isAccordionOpen(item.id)"
                                    class="w-full min-h-11 p-4 text-sm font-semibold text-stone-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-left cursor-pointer transition-colors select-none focus-visible:outline-2 focus-visible:outline-inset focus-visible:outline-sage"
                                    :class="isAccordionOpen(item.id) ? 'bg-stone-100/80 border-b border-stone-200' : 'bg-transparent'">
                                
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-7 h-7 rounded-lg text-xs font-mono font-bold flex items-center justify-center shrink-0 border"
                                          :class="item.no % 2 === 1 
                                              ? 'bg-amber-50 text-sauran-brown border-amber-200' 
                                              : 'bg-emerald-50 text-sauran-green border-emerald-200'"
                                          x-text="item.no < 10 ? '0' + item.no : item.no"></span>
                                    <span class="font-bold text-stone-900 truncate text-sm" x-text="cleanIndicatorName(item.indikator)"></span>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 shrink-0" @click.stop>
                                    <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full border"
                                          :class="getItemStatusBadgeClass(item)"
                                          x-text="getItemStatusLabel(item)"></span>

                                    <span class="px-2.5 py-0.5 text-[10px] font-mono font-semibold rounded-md bg-stone-50 text-stone-700 border border-stone-200 tabular-nums"
                                          x-text="'Bobot: ' + formatVolume(item.bobot) + '%'"></span>

                                    <svg class="w-4 h-4 text-stone-400 transition-transform duration-200 motion-reduce:transition-none ml-1"
                                         :class="isAccordionOpen(item.id) ? 'rotate-180 text-sauran-green' : ''"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </button>
<div x-show="isAccordionOpen(item.id)" 
                                 x-cloak
                                 class="space-y-0">
<div class="mx-4 sm:mx-6 mt-4 p-3.5 rounded-lg bg-stone-50 border-l-2 border-sauran-brown text-xs flex items-start gap-2.5">
                                    <svg class="w-4 h-4 text-sauran-brown shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <div class="text-xs leading-relaxed">
                                        <span class="font-bold text-sauran-brown uppercase tracking-wider text-[10px] mr-1">Dokumen Eviden Fisik:</span>
                                        <span class="text-stone-700 font-normal" x-text="item.eviden_desc || 'Dokumen fisik / laporan pendukung'"></span>
                                    </div>
                                </div>
<div class="p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6">
<div class="rounded-lg border-t-2 border-sauran-green p-4 sm:p-5 flex flex-col justify-between space-y-4 transition-colors"
                                         :class="userRole !== 'asesor' 
                                             ? 'bg-stone-50/70' 
                                             : 'bg-stone-50/40'">
                                        
                                        <div>
                                            <div class="flex items-center justify-between pb-2.5 mb-3.5 border-b border-stone-200/80">
                                                <span class="text-xs font-bold uppercase tracking-wider text-sauran-green flex items-center gap-1.5">
                                                    <span class="w-2 h-2 rounded-full bg-sauran-green"></span>
                                                    <span>Penilaian Mandiri (Kwartir Ranting)</span>
                                                </span>
                                                <span x-show="!isEntryModeOpen" class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                    Mode Ditutup (Hanya Baca)
                                                </span>
                                            </div>

                                            <div class="space-y-3.5 text-xs">
                                                <div>
                                                    <label :for="'nilai-mandiri-' + item.id" class="block font-semibold text-stone-700 mb-1">Volume / Frekuensi</label>
                                                     <input :id="'nilai-mandiri-' + item.id"
                                                           type="number"
                                                           min="0"
                                                           step="any"
                                                           x-model.number="item.vol_mandiri"
                                                           @input="if (item.vol_mandiri < 0) item.vol_mandiri = 0; recalculateScores()"
                                                           @change="if (item.vol_mandiri < 0) item.vol_mandiri = 0; recalculateScores()"
                                                           @blur="if (item.vol_mandiri < 0) item.vol_mandiri = 0; recalculateScores()"
                                                           :disabled="userRole === 'asesor' || !isEntryModeOpen"
                                                           :class="userRole !== 'asesor' 
                                                               ? 'bg-white border-stone-300 focus-visible:border-sauran-green focus-visible:ring-2 focus-visible:ring-sauran-green/25 text-stone-900 cursor-text' 
                                                               : 'bg-stone-100 border-stone-200 text-stone-600 cursor-not-allowed select-none font-semibold'"
                                                           class="w-full p-2.5 border rounded-lg focus:outline-hidden transition-colors font-mono font-medium tabular-nums"
                                                           placeholder="Masukkan jumlah volume atau frekuensi kegiatan, minimal 0">
                                                    <div class="mt-1 text-[11px] font-mono text-stone-500 flex flex-wrap items-center gap-x-1.5 gap-y-0.5">
                                                        <span>Perhitungan Nilai:</span>
                                                        <strong class="text-stone-700" x-text="formatVolume(item.vol_mandiri)">0</strong>
                                                        <span aria-hidden="true">&times;</span>
                                                        <span>Bobot <strong class="text-stone-700" x-text="formatVolume(item.bobot) + '%'">0%</strong></span>
                                                        <span aria-hidden="true">=</span>
                                                        <strong class="text-sauran-green font-bold" x-text="formatScore((Math.max(0, parseFloat(item.vol_mandiri) || 0)) * ((parseFloat(item.bobot) || 0) / 100))">0.00</strong>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label :for="'url-mandiri-' + item.id" class="block font-semibold text-stone-700 mb-1">Tautan Google Drive Eviden</label>
                                                    <div class="relative flex items-center">
                                                        <input :id="'url-mandiri-' + item.id"
                                                               type="url"
                                                               maxlength="300"
                                                               x-model="item.url_mandiri"
                                                               :disabled="userRole === 'asesor' || !isEntryModeOpen"
                                                               :class="userRole !== 'asesor' 
                                                                   ? 'bg-white border-stone-300 focus-visible:border-sauran-green focus-visible:ring-2 focus-visible:ring-sauran-green/25 text-stone-900 cursor-text' 
                                                                   : 'bg-stone-100 border-stone-200 text-stone-600 cursor-not-allowed select-all pr-24'"
                                                               class="w-full p-2.5 border rounded-lg focus:outline-hidden transition-colors text-xs font-sans"
                                                               placeholder="https://drive.google.com/...">
                                                        
                                                        <button type="button"
                                                                x-show="userRole === 'asesor'"
                                                                @click="copyUrl(item.url_mandiri, item.id)"
                                                                :disabled="!item.url_mandiri"
                                                                title="Salin tautan Google Drive"
                                                                class="absolute right-1.5 min-h-9 px-2.5 py-1 rounded-md text-[11px] font-bold transition-colors flex items-center gap-1.5 cursor-pointer border focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage"
                                                                :class="copiedItemId === item.id 
                                                                    ? 'bg-emerald-600 text-white border-emerald-600' 
                                                                    : 'bg-white hover:bg-stone-50 text-stone-700 border-stone-300 disabled:opacity-40 disabled:cursor-not-allowed'">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path x-show="copiedItemId !== item.id" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                                                <path x-show="copiedItemId === item.id" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            <span x-text="copiedItemId === item.id ? 'Tersalin!' : 'Salin'"></span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label :for="'note-mandiri-' + item.id" class="block font-semibold text-stone-700 mb-1">Keterangan Mandiri</label>
                                                     <textarea :id="'note-mandiri-' + item.id"
                                                               x-model="item.note_mandiri"
                                                               maxlength="300"
                                                              :disabled="userRole === 'asesor' || !isEntryModeOpen"
                                                              :class="userRole !== 'asesor' 
                                                                  ? 'bg-white border-stone-300 focus-visible:border-sauran-green focus-visible:ring-2 focus-visible:ring-sauran-green/25 text-stone-900 cursor-text' 
                                                                  : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none'"
                                                              class="w-full p-2.5 border rounded-lg focus:outline-hidden transition-colors"
                                                              rows="2"
                                                              placeholder="Keterangan dokumen eviden..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="userRole !== 'asesor'" class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-stone-200/70">
                                            <button type="button"
                                                    @click="saveEvidenItem(item, 'mandiri')"
                                                    :disabled="savingItemId === (item.id + '-mandiri') || !isEntryModeOpen"
                                                    class="min-h-11 px-5 py-2.5 bg-sauran-green hover:bg-sauran-green-dark disabled:opacity-60 text-white text-xs font-bold uppercase rounded-lg transition-colors cursor-pointer flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                                                <svg x-show="savingItemId === (item.id + '-mandiri')" class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                                </svg>
                                                <span x-text="savingItemId === (item.id + '-mandiri') ? 'Menyimpan...' : 'SIMPAN'"></span>
                                            </button>

                                            <button type="button"
                                                    @click="saveAndNext(item, 'mandiri')"
                                                    :disabled="savingItemId === (item.id + '-mandiri') || !isEntryModeOpen"
                                                    class="min-h-11 px-5 py-2.5 bg-white hover:bg-amber-50 text-sauran-green border border-emerald-200 disabled:opacity-60 text-xs font-bold uppercase rounded-lg transition-colors cursor-pointer flex items-center gap-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                                                <span>Simpan & Lanjut</span>
                                                <span>&rarr;</span>
                                            </button>
                                        </div>
                                    </div>
<div class="rounded-lg border-t-2 border-sauran-brown p-4 sm:p-5 flex flex-col justify-between space-y-4 transition-colors"
                                         :class="userRole === 'asesor' 
                                             ? 'bg-stone-50/70' 
                                             : 'bg-stone-50/40'">
                                        
                                        <div>
                                            <div class="flex items-center justify-between pb-2.5 mb-3.5 border-b border-stone-200/80">
                                                <span class="text-xs font-bold uppercase tracking-wider text-sauran-brown flex items-center gap-1.5">
                                                    <span class="w-2 h-2 rounded-full bg-sauran-brown"></span>
                                                    <span>Hasil Evaluasi Asesor</span>
                                                </span>
                                                <span x-show="!isVerifikasiModeOpen" class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                    Mode Ditutup (Nonaktif)
                                                </span>
                                            </div>

                                            <div class="space-y-3.5 text-xs">
                                                <div>
                                                    <label :for="'nilai-asesor-' + item.id" class="block font-semibold text-stone-700 mb-1">Volume / Frekuensi Terverifikasi</label>
                                                     <input :id="'nilai-asesor-' + item.id"
                                                           type="number"
                                                           min="0"
                                                           step="any"
                                                           x-model.number="item.vol_asesor"
                                                           @input="if (item.vol_asesor < 0) item.vol_asesor = 0; recalculateScores()"
                                                           @change="if (item.vol_asesor < 0) item.vol_asesor = 0; recalculateScores()"
                                                           @blur="if (item.vol_asesor < 0) item.vol_asesor = 0; recalculateScores()"
                                                           :disabled="userRole !== 'asesor' || !isVerifikasiModeOpen"
                                                           :class="userRole === 'asesor' 
                                                               ? 'bg-white border-stone-300 focus-visible:border-sauran-brown focus-visible:ring-2 focus-visible:ring-sauran-brown/25 text-stone-900 cursor-text' 
                                                               : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none font-semibold'"
                                                           class="w-full p-2.5 border rounded-lg focus:outline-hidden transition-colors font-mono font-medium tabular-nums"
                                                           placeholder="Masukkan jumlah volume terverifikasi, minimal 0">
                                                    <div class="mt-1 text-[11px] font-mono text-stone-500 flex flex-wrap items-center gap-x-1.5 gap-y-0.5">
                                                        <span>Perhitungan Nilai:</span>
                                                        <strong class="text-stone-700" x-text="formatVolume(item.vol_asesor)">0</strong>
                                                        <span aria-hidden="true">&times;</span>
                                                        <span>Bobot <strong class="text-stone-700" x-text="formatVolume(item.bobot) + '%'">0%</strong></span>
                                                        <span aria-hidden="true">=</span>
                                                        <strong class="text-sauran-brown font-bold" x-text="formatScore((Math.max(0, parseFloat(item.vol_asesor) || 0)) * ((parseFloat(item.bobot) || 0) / 100))">0.00</strong>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label :for="'note-asesor-' + item.id" class="block font-semibold text-stone-700 mb-1">Catatan Asesor</label>
                                                     <textarea :id="'note-asesor-' + item.id"
                                                               x-model="item.note_asesor"
                                                               maxlength="300"
                                                              :disabled="userRole !== 'asesor' || !isVerifikasiModeOpen"
                                                              :class="userRole === 'asesor' 
                                                                  ? 'bg-white border-stone-300 focus-visible:border-sauran-brown focus-visible:ring-2 focus-visible:ring-sauran-brown/25 text-stone-900 cursor-text' 
                                                                  : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none'"
                                                              class="w-full p-2.5 border rounded-lg focus:outline-hidden transition-colors"
                                                              rows="2"
                                                              placeholder="Catatan hasil verifikasi berkas..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="userRole === 'asesor'" class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-stone-200/70">
                                            <button type="button"
                                                    @click="saveEvidenItem(item, 'akhir')"
                                                    :disabled="savingItemId === (item.id + '-akhir') || !isVerifikasiModeOpen"
                                                    class="min-h-11 px-5 py-2.5 bg-sauran-brown hover:bg-sauran-brown-hover disabled:opacity-60 text-white text-xs font-bold uppercase rounded-lg transition-colors cursor-pointer flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-brown">
                                                <svg x-show="savingItemId === (item.id + '-akhir')" class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                                </svg>
                                                <span x-text="savingItemId === (item.id + '-akhir') ? 'Menyimpan...' : 'SIMPAN HASIL EVALUASI ASESOR'"></span>
                                            </button>

                                            <button type="button"
                                                    @click="saveAndNext(item, 'akhir')"
                                                    :disabled="savingItemId === (item.id + '-akhir') || !isVerifikasiModeOpen"
                                                    class="min-h-11 px-5 py-2.5 bg-white hover:bg-amber-50 text-sauran-brown border border-amber-200 disabled:opacity-60 text-xs font-bold uppercase rounded-lg transition-colors cursor-pointer flex items-center gap-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-brown">
                                                <span>Simpan & Lanjut</span>
                                                <span>&rarr;</span>
                                            </button>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </template>
<div x-show="filteredEvidenList.length === 0" 
                         x-cloak
                         class="p-8 text-center bg-stone-50">
                        <p class="text-xs font-semibold text-stone-600">Tidak ada indikator pada filter ini.</p>
                        <button type="button" 
                                @click="activeFilter = 'all'" 
                                class="mt-2 min-h-11 px-3 text-xs font-bold text-sauran-green hover:underline cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sage">
                            Tampilkan Semua Indikator
                        </button>
                    </div>

                </div>

            </div>

        </div>
