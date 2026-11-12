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
         class="bg-white rounded-2xl border border-stone-200 shadow-2xl w-full max-w-xl overflow-hidden flex flex-col my-auto max-h-[92vh]">
        
        {{-- Modal Header --}}
        <div class="px-5 py-4 bg-[#7D491F] text-white flex items-center justify-between gap-3 shrink-0">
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
            {{-- Indikator Info Card --}}
            <div class="p-3.5 bg-stone-50 rounded-xl border border-stone-200 space-y-1.5">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-stone-900" x-text="activeVerificationItem?.name"></span>
                    <span class="px-2 py-0.5 rounded bg-amber-100 text-[#844F24] font-mono font-bold text-[11px] shrink-0"
                          x-text="'Maks: ' + (activeVerificationItem?.bobot || 0) + ' Poin'"></span>
                </div>
                <p class="text-xs text-stone-600 leading-relaxed" x-text="activeVerificationItem?.eviden"></p>
                
                {{-- Google Drive Link --}}
                <div x-show="safeUrl(activeVerificationItem?.drive_url) !== '#'" class="pt-1.5">
                    <a :href="safeUrl(activeVerificationItem?.drive_url)" 
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 text-xs text-[#844F24] hover:text-[#5A3314] font-bold hover:underline">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>Buka Berkas Eviden di Google Drive</span>
                    </a>
                </div>
            </div>

            {{-- Volume Mandiri vs Asesor --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                {{-- Nilai Pengajuan Mandiri --}}
                <div class="p-3 bg-stone-50 rounded-xl border border-stone-200">
                    <div class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">Volume Pengajuan Mandiri</div>
                    <div class="mt-1 flex items-baseline gap-2">
                        <span class="text-2xl font-black font-mono text-stone-900" x-text="activeVerificationItem?.volume || 0"></span>
                        <span class="text-xs text-stone-500">/ 100</span>
                    </div>
                    <div class="text-[11px] text-stone-500 mt-0.5">
                        Skor: <span class="font-mono font-bold text-stone-700" x-text="(((activeVerificationItem?.volume || 0) / 100) * (activeVerificationItem?.bobot || 0)).toFixed(2) + ' Poin'"></span>
                    </div>
                </div>

                {{-- Live Score Preview --}}
                <div class="p-3 bg-[#F4EFE6] rounded-xl border border-[#DFCEB7]">
                    <div class="text-[11px] font-bold text-[#844F24] uppercase tracking-wider">Capaian Skor Terverifikasi</div>
                    <div class="mt-1 flex items-baseline gap-2">
                        <span class="text-2xl font-black font-mono text-[#844F24]" 
                              x-text="((Math.max(0, Math.min(100, parseInt(modalVolAsesor, 10) || 0)) / 100) * (activeVerificationItem?.bobot || 0)).toFixed(2)"></span>
                        <span class="text-xs text-stone-600">/ <span x-text="activeVerificationItem?.bobot || 0"></span> Poin</span>
                    </div>
                    <div class="text-[11px] text-stone-600 mt-0.5">
                        Penetapan akhir sidang verifikasi
                    </div>
                </div>
            </div>

            {{-- Input Volume Asesor & Presets --}}
            <div class="space-y-2">
                <label for="modal-input-vol-asesor" class="block text-xs font-bold text-stone-900">
                    Volume Asesor (0 - 100)
                </label>
                <div class="flex items-center gap-2">
                    <input id="modal-input-vol-asesor"
                           type="number"
                           min="0"
                           max="100"
                           x-model.number="modalVolAsesor"
                           class="w-28 text-center text-sm font-bold font-mono p-2.5 border border-stone-300 rounded-xl bg-white focus:outline-none focus:border-[#844F24] focus:ring-1 focus:ring-[#844F24] tabular-nums">
                    
                    {{-- Preset Buttons --}}
                    <div class="flex flex-wrap items-center gap-1.5 text-xs">
                        <button type="button" 
                                @click="modalVolAsesor = 0"
                                class="px-2.5 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 font-mono text-stone-700 cursor-pointer">
                            0
                        </button>
                        <button type="button" 
                                @click="modalVolAsesor = 50"
                                class="px-2.5 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 font-mono text-stone-700 cursor-pointer">
                            50
                        </button>
                        <button type="button" 
                                @click="modalVolAsesor = 75"
                                class="px-2.5 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 font-mono text-stone-700 cursor-pointer">
                            75
                        </button>
                        <button type="button" 
                                @click="modalVolAsesor = 100"
                                class="px-2.5 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 font-mono text-stone-700 cursor-pointer">
                            100
                        </button>
                        <button type="button" 
                                @click="modalVolAsesor = activeVerificationItem?.volume || 0"
                                class="px-2.5 py-1.5 rounded-lg border border-[#D5C2AA] bg-[#FFFDF9] hover:bg-[#F3E8D8] text-[#844F24] font-bold text-xs cursor-pointer">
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
                          class="w-full text-xs p-3 border border-stone-300 rounded-xl bg-white focus:outline-none focus:border-[#844F24] focus:ring-1 focus:ring-[#844F24] resize-none"></textarea>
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
                    :class="isSaving ? 'opacity-70 cursor-not-allowed' : 'hover:bg-[#6E3F1A] cursor-pointer active:scale-98 shadow-xs'"
                    class="px-4 py-2 rounded-xl bg-[#844F24] text-white font-bold text-xs transition flex items-center gap-1.5 min-h-[38px] focus-visible:outline-2 focus-visible:outline-[#844F24]">
                <svg x-show="!isSaving" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <svg x-show="isSaving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                <span>Simpan Verifikasi</span>
            </button>
        </div>
    </div>
</div>

