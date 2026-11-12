{{-- ========================================================================= --}}
{{-- STAT STRIP (Typographic Stat Strip - Anti Card-Soup, Standard ASC-UI) --}}
{{-- ========================================================================= --}}
<section class="bg-white rounded-2xl border border-stone-200 shadow-2xs p-4 sm:p-5 lg:p-6 cursor-default" aria-label="Ringkasan Kinerja Penilaian">
    <dl class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-0 lg:divide-x divide-stone-200">
        
        {{-- Metrik 1: Akumulasi Skor Akhir --}}
        <div class="lg:px-6 first:lg:pl-0">
            <dt class="flex items-center gap-1.5 text-xs font-bold text-stone-500 uppercase tracking-wider">
                <svg class="w-3.5 h-3.5 text-[#9D6638]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Akumulasi Skor Akhir</span>
            </dt>
            <dd class="mt-2 flex items-baseline gap-1.5">
                <span class="text-2xl sm:text-3xl font-black font-mono tabular-nums text-stone-900 tracking-tight" 
                      x-text="Number(activeKwarran.skor_total ?? activeKwarran.scores?.total ?? 0).toFixed(2)">{{ $statCards['skor']['current'] ?? '0.00' }}</span>
                <span class="text-xs font-semibold text-stone-500">/ 100.00 Poin</span>
            </dd>
            <dd class="mt-1 flex items-center gap-1.5 text-xs text-stone-600">
                <span class="text-[#844F24] font-semibold font-mono" x-text="'60%: ' + Number(activeKwarran.subtotal_bidang_1 ?? 0).toFixed(2)">60%: {{ $statCards['skor']['subtotal_1'] ?? '0.00' }}</span>
                <span class="text-stone-300" aria-hidden="true">&bull;</span>
                <span class="text-[#065F46] font-semibold font-mono" x-text="'40%: ' + Number(activeKwarran.subtotal_bidang_2 ?? 0).toFixed(2)">40%: {{ $statCards['skor']['subtotal_2'] ?? '0.00' }}</span>
            </dd>
        </div>

        {{-- Metrik 2: Progres Verifikasi Asesor --}}
        <div class="lg:px-6">
            <dt class="flex items-center gap-1.5 text-xs font-bold text-stone-500 uppercase tracking-wider">
                <svg class="w-3.5 h-3.5 text-[#065F46]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span>Progres Verifikasi</span>
            </dt>
            <dd class="mt-2 flex items-baseline gap-1.5">
                <span class="text-2xl sm:text-3xl font-black font-mono tabular-nums text-stone-900 tracking-tight" 
                      x-text="activeKwarran.verifikasi ? activeKwarran.verifikasi.sah : 0">{{ $statCards['verifikasi']['sah'] ?? 0 }}</span>
                <span class="text-xs font-semibold text-stone-500" x-text="'/ ' + (activeKwarran.progress_total ?? 165) + ' Butir Terverifikasi'">/ {{ $statCards['verifikasi']['total'] ?? 165 }} Butir Terverifikasi</span>
            </dd>
            <dd class="mt-1 flex flex-wrap items-center gap-x-1.5 gap-y-0.5 text-xs text-stone-600">
                <span class="text-emerald-700 font-bold" x-text="(activeKwarran.verifikasi ? activeKwarran.verifikasi.sah : 0) + ' Terverifikasi'">{{ $statCards['verifikasi']['sah'] ?? 0 }} Terverifikasi</span>
                <span class="text-stone-300" aria-hidden="true">&bull;</span>
                <span class="text-amber-700" x-text="(activeKwarran.verifikasi ? activeKwarran.verifikasi.revisi : 0) + ' Catatan Asesor'">{{ $statCards['verifikasi']['revisi'] ?? 0 }} Catatan Asesor</span>
                <span class="text-stone-300" aria-hidden="true">&bull;</span>
                <span class="text-stone-500" x-text="(activeKwarran.verifikasi ? activeKwarran.verifikasi.menunggu : 0) + ' Belum Dinilai'">{{ $statCards['verifikasi']['menunggu'] ?? 0 }} Belum Dinilai</span>
            </dd>
        </div>

        {{-- Metrik 3: Kelengkapan Eviden --}}
        <div class="lg:px-6">
            <dt class="flex items-center gap-1.5 text-xs font-bold text-stone-500 uppercase tracking-wider">
                <svg class="w-3.5 h-3.5 text-sky-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
                <span>Kelengkapan Eviden</span>
            </dt>
            <dd class="mt-2 flex items-baseline gap-1.5">
                <span class="text-2xl sm:text-3xl font-black font-mono tabular-nums text-stone-900 tracking-tight" 
                      x-text="activeKwarran.progress_filled ?? 156">156</span>
                <span class="text-xs font-semibold text-stone-500" x-text="'/ ' + (activeKwarran.progress_total ?? 165) + ' Berkas'">/ 165 Berkas</span>
            </dd>
            <dd class="mt-1 flex items-center gap-1.5 text-xs text-stone-600">
                <span class="inline-flex items-center gap-1 text-[#2D6A2E] font-semibold"
                      x-text="(activeKwarran.progress_percent ?? 0) + '% Terunggah'">{{ $statCards['eviden']['percent'] ?? 0 }}% Terunggah</span>
                <span class="text-stone-300" aria-hidden="true">&bull;</span>
                <span class="text-stone-500 truncate" 
                      x-text="((activeKwarran.progress_total ?? 165) - (activeKwarran.progress_filled ?? 0)) > 0 
                          ? ((activeKwarran.progress_total ?? 165) - (activeKwarran.progress_filled ?? 0)) + ' Belum Terisi'
                          : 'Semua Terisi'">{{ $statCards['eviden']['missing'] ?? 0 }} Belum Terisi</span>
            </dd>
        </div>

        {{-- Metrik 4: Peringkat Sementara --}}
        <div class="lg:px-6 last:lg:pr-0">
            <dt class="flex items-center gap-1.5 text-xs font-bold text-stone-500 uppercase tracking-wider">
                <svg class="w-3.5 h-3.5 text-amber-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                <span>Peringkat Sementara</span>
            </dt>
            <dd class="mt-2 flex items-baseline gap-1.5">
                <span class="text-2xl sm:text-3xl font-black font-mono tabular-nums text-stone-900 tracking-tight" 
                      x-text="'#' + (activeKwarran.rank ?? 2)">#2</span>
                <span class="text-xs font-bold text-[#9D6638]" x-text="activeKwarran.predikat_short ?? (activeKwarran.predikat ?? 'Tergiat Madya')">Tergiat Madya</span>
            </dd>
            <dd class="mt-1 flex items-center gap-1.5 text-xs text-stone-600">
                <span x-text="activeKwarran.wilayah ?? 'Wilayah I'">{{ $statCards['rank']['wilayah'] ?? '-' }}</span>
                <span class="text-stone-300" aria-hidden="true">&bull;</span>
                <span class="text-stone-500" x-text="activeKwarran.rank === 1 ? 'Peringkat 1' : ('Selisih: ' + Number(activeKwarran.gap_to_first ?? 0).toFixed(2) + ' Poin')">Selisih: {{ number_format((float) ($statCards['rank']['gap'] ?? 0), 2) }} Poin</span>
            </dd>
        </div>

    </dl>
</section>

