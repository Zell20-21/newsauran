        <div x-show="currentView === 'entry_eviden'" x-cloak x-transition:enter="transition duration-150" class="space-y-6 no-print screen-only">
            
            <!-- Accessible Semantic Header for Screen Readers & Tests -->
            <h2 class="sr-only">INPUT DATA EVALUASI</h2>

            <!-- Info Banner Mode Aktif -->
            <div class="bg-white rounded-2xl shadow-2xs border border-stone-200 p-3.5 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Kwartir Ranting:</span>
                    <span class="px-3 py-1 bg-stone-100 text-stone-700 border border-stone-200 rounded-lg font-bold text-xs uppercase"
                          x-text="activeKwarran.name">
                        KWARRAN BABAKAN MADANG
                    </span>
                </div>
                <div class="sr-only">
                    <span>Peran Akun:</span>
                    <span>{{ ($userRole ?? 'kwarran') === 'asesor' ? 'Tim Penilai (Asesor)' : 'Pengurus Ranting (Mandiri)' }}</span>
                </div>
            </div>

            <!-- Segmented Control Tabs & Progress Tracker -->
            <div class="bg-white rounded-2xl shadow-2xs border border-stone-200 p-4 sm:p-6">
                
                <!-- Modern Segmented Tabs: Swipeable di mobile, 5-kolom grid di tablet/desktop -->
                <div class="overflow-x-auto no-scrollbar flex sm:grid sm:grid-cols-5 rounded-xl p-1.5 mb-6 gap-1 bg-[#382214] shadow-inner" id="tabContainerEviden">
                    <template x-for="cat in categories" :key="cat.id">
                        <button type="button"
                                @click="setActiveTab(cat.id)"
                                class="shrink-0 sm:shrink min-w-[125px] sm:min-w-0 py-2.5 px-3 text-xs font-bold rounded-lg transition-all duration-200 cursor-pointer text-center min-h-[40px] flex items-center justify-center gap-1.5"
                                :class="activeTab === cat.id 
                                    ? 'bg-white text-[#1E5631] shadow-sm font-extrabold' 
                                    : 'text-stone-300 hover:text-white hover:bg-white/10 font-bold'">
                            <span x-text="cat.tab_name"></span>
                        </button>
                    </template>
                </div>

                <!-- Subtitle & Dynamic 100% Reactive Progress Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-stone-200">
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900" x-text="currentCategoryTitle"></h3>
                        <p class="text-xs text-stone-500 mt-0.5" x-text="currentCategorySubtitle"></p>
                    </div>

                    <!-- Dynamic Progress Tracker (100% Reactive dari array indikator aktif) -->
                    <div class="flex items-center gap-3 shrink-0 bg-[#FAF8F5] border border-stone-200 px-3.5 py-2 rounded-xl">
                        <div class="text-right">
                            <span class="block text-[11px] font-bold text-slate-800">
                                <span x-text="currentProgress.filled"></span> dari <span x-text="currentProgress.total"></span> Terisi
                            </span>
                            <span class="block text-[10px] text-stone-500 font-medium" x-text="currentProgress.percent + '% Selesai'"></span>
                        </div>
                        <div class="w-24 sm:w-28 h-2.5 bg-stone-200 rounded-full overflow-hidden">
                            <div class="h-full bg-[#1E5631] transition-all duration-500 rounded-full"
                                 :style="'width: ' + currentProgress.percent + '%'"></div>
                        </div>
                    </div>
                </div>

                <!-- Triage Filter Chips Bar -->
                <div class="flex flex-wrap items-center justify-between gap-2.5 mb-5">
                    <div class="inline-flex p-1 rounded-xl bg-stone-100 border border-stone-200 text-xs gap-1">
                        <button type="button"
                                @click="activeFilter = 'all'"
                                class="px-3 py-1.5 rounded-lg font-bold transition flex items-center gap-1.5 cursor-pointer"
                                :class="activeFilter === 'all' 
                                    ? 'bg-white text-slate-900 shadow-2xs font-extrabold' 
                                    : 'text-stone-600 hover:text-slate-900'">
                            <span>Semua</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-stone-200 font-mono font-bold"
                                  x-text="currentProgress.total"></span>
                        </button>

                        <button type="button"
                                @click="activeFilter = 'unfilled'"
                                class="px-3 py-1.5 rounded-lg font-bold transition flex items-center gap-1.5 cursor-pointer"
                                :class="activeFilter === 'unfilled' 
                                    ? 'bg-white text-[#61381E] shadow-2xs font-extrabold' 
                                    : 'text-stone-600 hover:text-slate-900'">
                            <span>Belum Diisi</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono font-bold"
                                  :class="activeFilter === 'unfilled' ? 'bg-[#F5EDE4] text-[#61381E]' : 'bg-stone-200 text-stone-600'"
                                  x-text="currentProgress.unfilled"></span>
                        </button>

                        <button type="button"
                                @click="activeFilter = 'filled'"
                                class="px-3 py-1.5 rounded-lg font-bold transition flex items-center gap-1.5 cursor-pointer"
                                :class="activeFilter === 'filled' 
                                    ? 'bg-white text-[#1E5631] shadow-2xs font-extrabold' 
                                    : 'text-stone-600 hover:text-slate-900'">
                            <span>Sudah Diisi</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono font-bold"
                                  :class="activeFilter === 'filled' ? 'bg-[#EAF3ED] text-[#1E5631]' : 'bg-stone-200 text-stone-600'"
                                  x-text="currentProgress.filled"></span>
                        </button>
                    </div>

                    <span class="text-xs text-stone-500 font-medium" x-show="activeFilter !== 'all'">
                        Menampilkan <span class="font-bold text-slate-800" x-text="filteredEvidenList.length"></span> dari <span x-text="currentProgress.total"></span> indikator
                    </span>
                </div>

                <!-- Indicator Rows List (Streamlined Unified Card, No Nested Boxes) -->
                <div class="space-y-3.5">
                    <template x-for="(item, idx) in filteredEvidenList" :key="item.id || item.no">
                        <div :id="'item-card-' + item.id"
                             class="rounded-xl border transition-all duration-200 overflow-hidden bg-white"
                             :class="isAccordionOpen(item.id) 
                                 ? 'border-[#1E5631]/60 shadow-md ring-1 ring-[#1E5631]/20' 
                                 : 'border-stone-200 hover:border-stone-300 hover:shadow-2xs'">
                            
                            <!-- Card Header Row -->
                            <button type="button"
                                    @click="toggleAccordion(item.id)"
                                    class="w-full p-4 text-sm font-semibold text-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-left cursor-pointer transition select-none"
                                    :class="isAccordionOpen(item.id) ? 'bg-[#FAF8F5]/60 border-b border-stone-200' : 'bg-white'">
                                
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-7 h-7 rounded-lg text-xs font-mono font-bold flex items-center justify-center shrink-0 border"
                                          :class="item.no % 2 === 1 
                                              ? 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]' 
                                              : 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]'"
                                          x-text="item.no < 10 ? '0' + item.no : item.no"></span>
                                    <span class="font-bold text-slate-900 truncate text-sm" x-text="cleanIndicatorName(item.indikator)"></span>
                                </div>

                                <div class="flex items-center gap-2 shrink-0" @click.stop>
                                    <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full border"
                                          :class="getItemStatusBadgeClass(item)"
                                          x-text="getItemStatusLabel(item)"></span>

                                    <span class="px-2.5 py-0.5 text-[10px] font-mono font-bold rounded-md bg-stone-50 text-slate-700 border border-stone-200"
                                          x-text="'Bobot: ' + item.bobot + '%'"></span>

                                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 ml-1"
                                         :class="isAccordionOpen(item.id) ? 'rotate-180 text-[#1E5631]' : ''"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </button>

                            <!-- Expanded Body: 2-Kolom Berdampingan Rapi & Responsif -->
                            <div x-show="isAccordionOpen(item.id)" 
                                 x-cloak
                                 class="space-y-0 border-t border-stone-200">
                                
                                <!-- Requirement Strip -->
                                <div class="mx-4 sm:mx-6 mt-4 p-3.5 rounded-xl bg-[#FAF8F5] border border-[#DECFC2]/70 text-xs flex items-start gap-2.5">
                                    <svg class="w-4 h-4 text-[#61381E] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <div class="text-xs leading-relaxed">
                                        <span class="font-bold text-[#61381E] uppercase tracking-wider text-[10px] mr-1">Dokumen Eviden Fisik:</span>
                                        <span class="text-slate-700 font-normal" x-text="item.eviden_desc || 'Dokumen fisik / laporan pendukung'"></span>
                                    </div>
                                </div>

                                <!-- 2-Kolom Komparasi Berdampingan (Tanpa Garis Bug/Nabrak) -->
                                <div class="p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6">
                                    
                                    <!-- PANEL KIRI: PENILAIAN MANDIRI (KWARTIR RANTING) -->
                                    <div class="rounded-xl border p-4 sm:p-5 flex flex-col justify-between space-y-4 transition"
                                         :class="userRole !== 'asesor' 
                                             ? 'bg-white border-[#C4DFCC] shadow-2xs ring-1 ring-[#1E5631]/10' 
                                             : 'bg-stone-50/70 border-stone-200'">
                                        
                                        <div>
                                            <div class="flex items-center justify-between pb-2.5 mb-3.5 border-b"
                                                 :class="userRole !== 'asesor' ? 'border-stone-100' : 'border-stone-200/80'">
                                                <span class="text-xs font-bold uppercase tracking-wider text-[#1E5631] flex items-center gap-1.5">
                                                    <span class="w-2 h-2 rounded-full bg-[#1E5631]"></span>
                                                    <span>Penilaian Mandiri (Kwartir Ranting)</span>
                                                </span>
                                            </div>

                                            <div class="space-y-3.5 text-xs">
                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Volume / Frekuensi</label>
                                                    <input type="number"
                                                           x-model.number="item.vol_mandiri"
                                                           @input="recalculateScores()"
                                                           :disabled="userRole === 'asesor'"
                                                           :class="userRole !== 'asesor' 
                                                               ? 'bg-white border-stone-300 focus:border-[#1E5631] focus:ring-2 focus:ring-[#1E5631]/20 text-slate-900 cursor-text' 
                                                               : 'bg-stone-100 border-stone-200 text-stone-600 cursor-not-allowed select-none font-semibold'"
                                                           class="w-full p-2.5 border rounded-lg outline-none transition font-mono font-medium"
                                                           placeholder="Volume angka...">
                                                </div>

                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Eviden (Link Google Drive)</label>
                                                    <div class="relative flex items-center">
                                                        <input type="text"
                                                               x-model="item.url_mandiri"
                                                               :disabled="userRole === 'asesor'"
                                                               :class="userRole !== 'asesor' 
                                                                   ? 'bg-white border-stone-300 focus:border-[#1E5631] focus:ring-2 focus:ring-[#1E5631]/20 text-slate-900 cursor-text' 
                                                                   : 'bg-stone-100 border-stone-200 text-stone-600 cursor-not-allowed select-all pr-24'"
                                                               class="w-full p-2.5 border rounded-lg outline-none transition text-xs font-sans"
                                                               placeholder="https://drive.google.com/...">
                                                        
                                                        <button type="button"
                                                                x-show="userRole === 'asesor'"
                                                                @click="copyUrl(item.url_mandiri, item.id)"
                                                                :disabled="!item.url_mandiri"
                                                                title="Salin link Google Drive"
                                                                class="absolute right-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold transition flex items-center gap-1.5 cursor-pointer shadow-2xs border"
                                                                :class="copiedItemId === item.id 
                                                                    ? 'bg-emerald-600 text-white border-emerald-600' 
                                                                    : 'bg-white hover:bg-stone-50 text-slate-700 border-stone-300 disabled:opacity-40 disabled:cursor-not-allowed'">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path x-show="copiedItemId !== item.id" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                                                <path x-show="copiedItemId === item.id" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            <span x-text="copiedItemId === item.id ? 'Tersalin!' : 'Copy'"></span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Keterangan Mandiri</label>
                                                    <textarea x-model="item.note_mandiri"
                                                              :disabled="userRole === 'asesor'"
                                                              :class="userRole !== 'asesor' 
                                                                  ? 'bg-white border-stone-300 focus:border-[#1E5631] focus:ring-2 focus:ring-[#1E5631]/20 text-slate-900 cursor-text' 
                                                                  : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none'"
                                                              class="w-full p-2.5 border rounded-lg outline-none transition"
                                                              rows="2"
                                                              placeholder="Keterangan dokumen eviden..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="userRole !== 'asesor'" class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-stone-100">
                                            <button type="button"
                                                    @click="saveEvidenItem(item, 'mandiri')"
                                                    :disabled="savingItemId === (item.id + '-mandiri')"
                                                    class="px-5 py-2.5 bg-[#1E5631] hover:bg-[#164326] disabled:opacity-60 text-white text-xs font-bold uppercase rounded-lg shadow-xs transition cursor-pointer flex items-center gap-1.5">
                                                <svg x-show="savingItemId === (item.id + '-mandiri')" class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                                </svg>
                                                <span x-text="savingItemId === (item.id + '-mandiri') ? 'Menyimpan...' : 'SIMPAN'"></span>
                                            </button>

                                            <button type="button"
                                                    @click="saveAndNext(item, 'mandiri')"
                                                    :disabled="savingItemId === (item.id + '-mandiri')"
                                                    class="px-5 py-2.5 bg-[#FAF8F5] hover:bg-[#F5EDE4] text-[#1E5631] border border-[#C4DFCC] disabled:opacity-60 text-xs font-bold uppercase rounded-lg shadow-xs transition cursor-pointer flex items-center gap-1">
                                                <span>Simpan & Lanjut</span>
                                                <span>&rarr;</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- PANEL KANAN: HASIL EVALUASI ASESOR -->
                                    <div class="rounded-xl border p-4 sm:p-5 flex flex-col justify-between space-y-4 transition"
                                         :class="userRole === 'asesor' 
                                             ? 'bg-white border-[#DECFC2] shadow-2xs ring-1 ring-[#61381E]/10' 
                                             : 'bg-stone-50/70 border-stone-200'">
                                        
                                        <div>
                                            <div class="flex items-center justify-between pb-2.5 mb-3.5 border-b"
                                                 :class="userRole === 'asesor' ? 'border-stone-100' : 'border-stone-200/80'">
                                                <span class="text-xs font-bold uppercase tracking-wider text-[#61381E] flex items-center gap-1.5">
                                                    <span class="w-2 h-2 rounded-full bg-[#61381E]"></span>
                                                    <span>Hasil Evaluasi Asesor</span>
                                                </span>
                                            </div>

                                            <div class="space-y-3.5 text-xs">
                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Volume / Frekuensi Terverifikasi</label>
                                                    <input type="number"
                                                           x-model.number="item.vol_asesor"
                                                           @input="recalculateScores()"
                                                           :disabled="userRole !== 'asesor'"
                                                           :class="userRole === 'asesor' 
                                                               ? 'bg-white border-stone-300 focus:border-[#61381E] focus:ring-2 focus:ring-[#61381E]/20 text-slate-900 cursor-text' 
                                                               : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none font-semibold'"
                                                           class="w-full p-2.5 border rounded-lg outline-none transition font-mono font-medium"
                                                           placeholder="Volume hasil verifikasi...">
                                                </div>

                                                <div>
                                                    <label class="block font-semibold text-slate-700 mb-1">Catatan Asesor</label>
                                                    <textarea x-model="item.note_asesor"
                                                              :disabled="userRole !== 'asesor'"
                                                              :class="userRole === 'asesor' 
                                                                  ? 'bg-white border-stone-300 focus:border-[#61381E] focus:ring-2 focus:ring-[#61381E]/20 text-slate-900 cursor-text' 
                                                                  : 'bg-stone-100 border-stone-200 text-stone-500 cursor-not-allowed select-none'"
                                                              class="w-full p-2.5 border rounded-lg outline-none transition"
                                                              rows="2"
                                                              placeholder="Catatan hasil verifikasi berkas..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="userRole === 'asesor'" class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-stone-100">
                                            <button type="button"
                                                    @click="saveEvidenItem(item, 'akhir')"
                                                    :disabled="savingItemId === (item.id + '-akhir')"
                                                    class="px-5 py-2.5 bg-[#61381E] hover:bg-[#4D2C17] disabled:opacity-60 text-white text-xs font-bold uppercase rounded-lg shadow-xs transition cursor-pointer flex items-center gap-1.5">
                                                <svg x-show="savingItemId === (item.id + '-akhir')" class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                                </svg>
                                                <span x-text="savingItemId === (item.id + '-akhir') ? 'Menyimpan...' : 'SIMPAN HASIL EVALUASI ASESOR'"></span>
                                            </button>

                                            <button type="button"
                                                    @click="saveAndNext(item, 'akhir')"
                                                    :disabled="savingItemId === (item.id + '-akhir')"
                                                    class="px-5 py-2.5 bg-[#FAF8F5] hover:bg-[#F5EDE4] text-[#61381E] border border-[#DECFC2] disabled:opacity-60 text-xs font-bold uppercase rounded-lg shadow-xs transition cursor-pointer flex items-center gap-1">
                                                <span>Simpan & Lanjut</span>
                                                <span>&rarr;</span>
                                            </button>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </template>

                    <!-- Empty State saat filter tidak menemukan hasil -->
                    <div x-show="filteredEvidenList.length === 0" 
                         x-cloak
                         class="p-8 text-center bg-stone-50 rounded-xl border border-dashed border-stone-300">
                        <p class="text-xs font-semibold text-stone-600">Tidak ada indikator pada filter ini.</p>
                        <button type="button" 
                                @click="activeFilter = 'all'" 
                                class="mt-2 text-xs font-bold text-[#1E5631] hover:underline cursor-pointer">
                            Tampilkan Semua Indikator
                        </button>
                    </div>

                </div>

            </div>

        </div>
