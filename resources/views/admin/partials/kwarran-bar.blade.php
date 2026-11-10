{{-- ========================================================================= --}}
{{-- KWARRAN CONTEXT BAR & MODAL TRIGGER --}}
{{-- ========================================================================= --}}
<section class="bg-white p-3.5 sm:p-4 rounded-2xl border border-stone-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-3"
         aria-label="Pilihan Kwartir Ranting Evaluasi">
    
    {{-- Left: Kwarran Context & Switcher Controls --}}
    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
        <span class="text-xs font-bold text-stone-500 uppercase tracking-wider">Kwartir Ranting:</span>
        
        {{-- Fast Inline Select (Tanpa Popup Mengganggu) --}}
        <div class="relative flex items-center">
            <label for="adminKwarranSelect" class="sr-only">Pilih Kwartir Ranting</label>
            <select id="adminKwarranSelect"
                    x-model="selectedKwarranName" 
                    @change="switchKwarran($event.target.value)"
                    class="min-h-11 pl-3 pr-8 py-2 rounded-xl bg-[#F6F1E8] hover:bg-stone-200/70 text-stone-900 border border-stone-300 text-xs sm:text-sm font-bold transition cursor-pointer focus:outline-none focus:border-[#9D6638] focus:ring-1 focus:ring-[#9D6638] appearance-none max-w-[220px] sm:max-w-[280px] truncate">
                @foreach($allKwarrans as $k)
                    <option value="{{ $k['name'] }}" {{ ($activeKwarran['name'] ?? '') === $k['name'] ? 'selected' : '' }}>
                        {{ $k['name'] }}
                    </option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-600" aria-hidden="true">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Optional Advanced Search Modal Button --}}
        <button type="button" 
                @click="openKwarranModal()"
                class="min-h-11 px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 border border-stone-300 text-xs font-bold flex items-center gap-1.5 transition cursor-pointer focus-visible:outline-2 focus-visible:outline-[#9D6638]"
                aria-haspopup="dialog"
                :aria-expanded="kwarranModalOpen"
                title="Buka pencarian instan 40 Kwartir Ranting se-Kabupaten Bogor">
            <svg class="w-3.5 h-3.5 text-stone-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <span class="hidden sm:inline">Cari (40)</span>
        </button>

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

    {{-- Right: Operational Actions (Real, Useful Actions) --}}
    <div class="flex items-center gap-2 shrink-0 self-stretch md:self-auto justify-end">
        <button type="button" 
                @click="exportActiveKwarranSummary()"
                class="min-h-11 px-3.5 py-1.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold text-xs transition border border-stone-200 flex items-center gap-1.5 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#9D6638]"
                title="Unduh seluruh data isian dan skor eviden Kwartir Ranting aktif sebagai berkas CSV">
            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Unduh CSV Ranting</span>
        </button>
        <button type="button" 
                @click="printReport()"
                class="min-h-11 px-3.5 py-1.5 rounded-xl bg-[#9D6638] hover:bg-[#865127] text-white font-bold text-xs transition shadow-2xs flex items-center gap-1.5 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                title="Cetak lembar rekapitulasi evaluasi ranting aktif">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            <span>Cetak / PDF</span>
        </button>
    </div>

</section>

