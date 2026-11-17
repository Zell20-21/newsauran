{{-- MODAL EDIT VERIFIKASI ASESOR --}}
<div x-show="verificationModalOpen" 
     x-cloak
     x-init="$watch('verificationModalOpen', value => document.body.classList.toggle('overflow-hidden', value))"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @keydown.escape.window="closeVerificationModal()"
     class="fixed inset-0 z-50 overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-screen"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-verification-title">
    
    <div @click.outside="closeVerificationModal()"
         x-show="verificationModalOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="bg-white rounded-2xl border border-stone-200 shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col my-auto max-h-[92vh]">
        
        {{-- Modal Header --}}
        <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-white/20 font-mono font-bold text-sm flex items-center justify-center text-white shrink-0"
                      x-text="'#' + (activeVerificationItem?.code || activeVerificationItem?.no || '00')"></span>
                <div>
                    <h3 id="modal-verification-title" class="text-sm sm:text-base font-bold text-white leading-tight">
                        Verifikasi Nilai Asesor
                    </h3>
                    <p class="text-[11px] text-amber-100/90 truncate max-w-[320px] sm:max-w-md"
                       x-text="(activeKwarran?.name || 'Kwartir Ranting') + ' — ' + ((categories.find(c => c.id === activeCategory)?.name || activeCategory).toUpperCase())"></p>
                </div>
            </div>
            <button type="button" 
                    @click="closeVerificationModal()"
                    class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
                    aria-label="Tutup jendela">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Modal Body (Scrollable) --}}
        <div class="p-5 sm:p-6 space-y-4 flex-1 overflow-y-auto">
            {{-- Indikator Info Header --}}
            <div class="p-3.5 bg-stone-50 rounded-xl border border-stone-200 space-y-1.5">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs sm:text-sm font-bold text-stone-900" x-text="activeVerificationItem?.name"></span>
                    <span class="px-2 py-0.5 rounded bg-amber-100 text-sage font-mono font-bold text-[11px] shrink-0"
                          x-text="'Bobot Indikator: ' + formatVolume(activeVerificationItem?.bobot || 0)"></span>
                </div>
                <p class="text-xs text-stone-600 leading-relaxed" x-text="activeVerificationItem?.eviden"></p>
                <p class="text-[11px] text-stone-500"
                   x-text="activeVerificationItem?.standard_rule || 'Meliputi berkas fisik terverifikasi, dokumen PDF sah bertanda tangan, dan tautan Google Drive resmi.'"></p>
            </div>

            {{-- Blok 1: Ajuan Mandiri Kwartir Ranting (Read-Only Default + Koreksi Darurat Opsional) --}}
            <div class="p-4 bg-stone-50 rounded-xl border border-stone-200 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-stone-200">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-stone-800">Ajuan Mandiri Kwartir Ranting</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold whitespace-nowrap"
                              :class="activeVerificationItem?.status_class || 'bg-stone-100 text-stone-700 border border-stone-200'"
                              x-text="activeVerificationItem?.status_label || 'Belum Lengkap'"></span>
                    </div>
                    <button type="button"
                            @click="modalEditMandiriOpen = !modalEditMandiriOpen"
                            class="px-2.5 py-1 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 font-semibold text-[11px] transition-colors cursor-pointer">
                        <span x-text="modalEditMandiriOpen ? 'Tutup Koreksi' : 'Koreksi Data Ranting'">Koreksi Data Ranting</span>
                    </button>
                </div>

                {{-- Tampilan Monitoring Default (Flat sections without nested cards) --}}
                <div x-show="!modalEditMandiriOpen" class="space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs font-semibold text-stone-500">Nilai Pengajuan Mandiri</div>
                            <div class="mt-0.5 flex items-baseline gap-1.5">
                                <span class="text-xl font-black font-mono text-stone-900" x-text="Number(activeVerificationItem?.nilai_mandiri ?? 0).toFixed(2)">0.00</span>
                            </div>
                            <div class="text-xs text-stone-600 mt-0.5 font-mono">
                                Bobot Indikator: <strong class="text-stone-800" x-text="formatVolume(activeVerificationItem?.bobot || 0)">0</strong>
                                <span aria-hidden="true">&middot;</span>
                                Volume: <strong class="text-stone-800" x-text="formatVolume(activeVerificationItem?.volume ?? 0)">0</strong>
                            </div>
                        </div>

                        <div>
                            <div class="text-xs font-semibold text-stone-500">Tautan Dokumen Pendukung</div>
                            <div class="mt-1">
                                <a :href="safeUrl(activeVerificationItem?.drive_url)"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   x-show="safeUrl(activeVerificationItem?.drive_url) !== '#'"
                                   class="inline-flex items-center gap-1.5 text-xs text-sage hover:text-stone-900 font-bold hover:underline">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>Buka Berkas Eviden di Google Drive</span>
                                </a>
                                <span x-show="safeUrl(activeVerificationItem?.drive_url) === '#'" class="text-xs text-stone-500">
                                    Belum melampirkan tautan Google Drive.
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2.5 border-t border-stone-200">
                        <div class="text-xs font-semibold text-stone-500 mb-1">Catatan Pengantar Ranting</div>
                        <p class="text-xs text-stone-800 leading-relaxed"
                           x-text="activeVerificationItem?.notes || 'Tidak ada catatan pengantar dari ranting.'"></p>
                    </div>
                </div>

                {{-- Form Koreksi Darurat Data Ranting --}}
                <div x-show="modalEditMandiriOpen" x-cloak class="space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="modal-input-vol-mandiri" class="block text-xs font-bold text-stone-800 mb-1">
                                Volume / Frekuensi Mandiri
                            </label>
                            <input id="modal-input-vol-mandiri"
                                   type="number"
                                   min="0"
                                   max="100"
                                   step="any"
                                   x-model.number="modalVolMandiri"
                                   @input="if (modalVolMandiri < 0) modalVolMandiri = 0; if (modalVolMandiri > 100) modalVolMandiri = 100"
                                   class="w-full text-center text-sm font-bold font-mono p-2 border border-stone-300 rounded-lg bg-white focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage tabular-nums">
                            <p class="mt-1 text-[11px] font-mono text-stone-500"
                               x-text="'Perhitungan Nilai: (' + formatVolume(modalVolMandiri) + ' / 100) × Bobot Indikator ' + formatVolume(activeVerificationItem?.bobot || 0) + ' = ' + ((Math.max(0, parseFloat(modalVolMandiri) || 0)) * ((activeVerificationItem?.bobot || 0) / 100)).toFixed(2)"></p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="modal-input-drive-url" class="block text-xs font-bold text-stone-800 mb-1">Tautan Google Drive</label>
                            <input id="modal-input-drive-url"
                                   type="url"
                                   x-model="modalDriveUrl"
                                   placeholder="https://drive.google.com/..."
                                   class="w-full text-xs p-2.5 border border-stone-300 rounded-lg bg-white focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                        </div>
                    </div>
                    <div>
                        <label for="modal-input-note-mandiri" class="block text-xs font-bold text-stone-800 mb-1">Catatan Pengantar Ranting</label>
                        <textarea id="modal-input-note-mandiri"
                                  rows="2"
                                  x-model="modalNoteMandiri"
                                  placeholder="Catatan pengantar berkas ranting..."
                                  class="w-full text-xs p-2.5 border border-stone-300 rounded-lg bg-white focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage resize-none"></textarea>
                    </div>
                    <p class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-2.5 py-1.5">
                        Mode koreksi aktif: perubahan ajuan ranting ikut tersimpan saat Anda menekan Simpan Verifikasi.
                    </p>
                </div>
            </div>

            {{-- Blok 2: Verifikasi & Catatan Tim Asesor --}}
            <div class="p-3.5 bg-alabaster rounded-xl border border-sand space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-sand">
                    <span class="text-[11px] font-bold text-sage uppercase tracking-wider">Verifikasi &amp; Catatan Tim Asesor</span>
                    <div class="text-xs font-mono font-bold text-sage">
                        <span x-text="'Perhitungan Nilai: (' + formatVolume(modalVolAsesor) + ' / 100) × Bobot Indikator ' + formatVolume(activeVerificationItem?.bobot || 0) + ' = ' + ((Math.max(0, parseFloat(modalVolAsesor) || 0)) * ((activeVerificationItem?.bobot || 0) / 100)).toFixed(2)">0.00</span>
                    </div>
                </div>

                {{-- Input Volume Terverifikasi Asesor & Tombol Cepat --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="modal-input-vol-asesor" class="block text-xs font-bold text-stone-900">
                            Volume / Frekuensi Terverifikasi
                        </label>
                        <span class="text-[11px] font-mono font-semibold text-stone-500" x-text="'Bobot Indikator: ' + formatVolume(activeVerificationItem?.bobot || 0)"></span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <input id="modal-input-vol-asesor"
                               type="number"
                               min="0"
                               max="100"
                               step="any"
                               x-model.number="modalVolAsesor"
                               @input="if (modalVolAsesor < 0) modalVolAsesor = 0; if (modalVolAsesor > 100) modalVolAsesor = 100"
                               class="w-28 text-center text-sm font-bold font-mono p-2.5 border border-stone-300 rounded-xl bg-white focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage tabular-nums">
                        
                        {{-- Preset Volume Cepat --}}
                        <div class="flex flex-wrap items-center gap-1.5 text-xs">
                            <button type="button" 
                                    @click="modalVolAsesor = 0"
                                    class="min-h-9 px-3 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 font-mono text-stone-700 cursor-pointer">
                                0
                            </button>
                            <button type="button" 
                                    @click="modalVolAsesor = 50"
                                    class="min-h-9 px-3 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 font-mono text-stone-700 cursor-pointer">
                                50
                            </button>
                            <button type="button" 
                                    @click="modalVolAsesor = 100"
                                    class="min-h-9 px-3 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 font-mono text-stone-700 cursor-pointer">
                                100
                            </button>
                            <button type="button" 
                                    @click="modalVolAsesor = 200"
                                    class="min-h-9 px-3 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 font-mono text-stone-700 cursor-pointer">
                                200
                            </button>
                            <button type="button" 
                                    @click="modalVolAsesor = modalEditMandiriOpen ? (Number(modalVolMandiri) || 0) : Number(activeVerificationItem?.volume ?? 0)"
                                    class="min-h-9 px-3 py-1.5 rounded-lg border border-taupe bg-alabaster hover:bg-alabaster text-sage font-bold text-xs cursor-pointer">
                                Samakan Mandiri
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Catatan Asesor --}}
                <div class="space-y-1.5">
                    <label for="modal-input-note-asesor" class="block text-xs font-bold text-stone-900">
                        Catatan / Rekomendasi Asesor
                    </label>
                    <textarea id="modal-input-note-asesor"
                              rows="3"
                              x-model="modalNoteAsesor"
                              placeholder="Tuliskan catatan hasil verifikasi fisik dan digital..."
                              class="w-full text-xs p-3 border border-stone-300 rounded-xl bg-white focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage resize-none"></textarea>
                </div>
            </div>
        </div>

        {{-- Modal Footer --}}
        <div class="px-5 py-3.5 bg-stone-50 border-t border-stone-200 flex items-center justify-end gap-2.5 shrink-0">
            <button type="button"
                    @click="closeVerificationModal()"
                    :disabled="isSaving"
                    class="px-4 py-2 rounded-xl border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 font-bold text-xs transition cursor-pointer min-h-[38px]">
                Batal
            </button>
            <button type="button"
                    @click="saveModalVerification()"
                    :disabled="isSaving"
                    :class="isSaving ? 'opacity-70 cursor-not-allowed' : 'hover:bg-sage/90 cursor-pointer active:scale-98 shadow-xs'"
                    class="px-4 py-2 rounded-xl bg-sage text-white font-bold text-xs transition flex items-center gap-1.5 min-h-[38px] focus-visible:outline-2 focus-visible:outline-sage">
                <svg x-show="!isSaving" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <svg x-show="isSaving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                <span>Simpan Verifikasi</span>
            </button>
        </div>
    </div>
</div>

