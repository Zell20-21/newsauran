        <div class="print-only w-full font-sans text-slate-900">

<div class="print-page pb-2">
<div class="pb-2">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/logo_sauran.png') }}" 
                             alt="Logo Pramuka" 
                             class="h-14 w-14 object-contain shrink-0">
                        <div class="grow text-center">
                            <h1 class="text-xs font-black uppercase tracking-wider text-black leading-tight">
                                GERAKAN PRAMUKA KWARTIR CABANG KABUPATEN BOGOR
                            </h1>
                            <h2 class="text-[11px] font-bold uppercase tracking-wide text-black mt-0.5">
                                KOMISI EVALUASI KWARTIR RANTING TERGIAT
                            </h2>
                            <p class="text-[8.5px] text-stone-600 mt-0.5">
                                Sekretariat: Jl. Bersih, Kompleks Perkantoran Pemkab Bogor, Cibinong 16914
                            </p>
                            <p class="text-[8px] text-stone-500">
                                Laman: kwarcabbogor.or.id &bull; Surel: sauran@kwarcabbogor.id &bull; Telp: (021) 8750000
                            </p>
                        </div>
                        <div class="w-14 shrink-0"></div>
                    </div>
                </div>
<div class="border-b-2 border-black"></div>
                <div class="border-b border-black mt-[1.5px] mb-3.5"></div>
<div class="mb-3 text-center">
                    <h3 class="text-xs font-black uppercase text-black tracking-wider">
                        LEMBAR HASIL EVALUASI PENILAIAN KWARTIR RANTING TERGIAT
                    </h3>
                    <p class="text-[11px] font-bold text-black mt-0.5 uppercase tracking-wide" 
                       x-text="activeKwarran.name ? activeKwarran.name.toUpperCase() : '{{ strtoupper($activeKwarran['name'] ?? 'KWARRAN BABAKAN MADANG') }}'">
                        {{ strtoupper($activeKwarran['name'] ?? 'KWARRAN BABAKAN MADANG') }}
                    </p>
                    <p class="text-[8px] text-stone-500 mt-0.5">
                        Dokumen Rekapitulasi Induk &bull; Lembar 1 dari 6
                    </p>
                </div>
<table class="w-full text-[9px] mb-3 border border-slate-300 rounded bg-slate-50/50">
                    <tbody>
                        <tr>
                            <td class="py-1 px-3 w-[18%] text-stone-500 font-medium">Kwartir Ranting</td>
                            <td class="py-1 px-0.5 w-[2%] text-stone-400 text-center">:</td>
                            <td class="py-1 px-2 w-[30%] font-bold text-black uppercase" x-text="activeKwarran.name">
                                {{ $activeKwarran['name'] ?? 'Kwarran Babakan Madang' }}
                            </td>
                            <td class="py-1 px-3 w-[18%] text-stone-500 font-medium">Tahun Evaluasi</td>
                            <td class="py-1 px-0.5 w-[2%] text-stone-400 text-center">:</td>
                            <td class="py-1 px-2 w-[30%] font-bold text-black" x-text="assessmentYear">
                                {{ $assessmentYear ?? 2026 }}
                            </td>
                        </tr>
                        <tr>
                            <td class="py-1 px-3 text-stone-500 font-medium">Wilayah Binaan</td>
                            <td class="py-1 px-0.5 text-stone-400 text-center">:</td>
                            <td class="py-1 px-2 font-bold text-black" x-text="activeKwarran.zone_label">
                                {{ $activeKwarran['zone_label'] ?? 'Wilayah I' }}
                            </td>
                            <td class="py-1 px-3 text-stone-500 font-medium">Jenis Evaluasi</td>
                            <td class="py-1 px-0.5 text-stone-400 text-center">:</td>
                            <td class="py-1 px-2 font-bold text-black" x-text="assessmentType === 'mandiri' ? 'Penilaian Mandiri (Self-Assessment)' : 'Penilaian Akhir Terverifikasi Asesor'">
                                {{ $cmode === '2026_self' ? 'Penilaian Mandiri (Self-Assessment)' : 'Penilaian Akhir Terverifikasi Asesor' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
@php
                    $grandPoints = 0;
                    $grandWeighted = 0;
                    foreach ($categories as $catItem) {
                        $catRows = $indicators[$catItem['id']] ?? [];
                        $catRaw = array_sum(array_column($catRows, 'nilai'));
                        $catWeighted = (float) ($initialCategoryScores[$catItem['id']] ?? 0);
                        $grandPoints += $catRaw;
                        $grandWeighted += $catWeighted;
                    }
                @endphp
                <div class="border border-black overflow-hidden mb-3">
                    <table class="w-full text-[10px] border-collapse">
                        <thead>
                            <tr class="font-bold uppercase text-[9px] tracking-wider bg-slate-100 text-black border-b border-black">
                                <th class="w-10 text-center py-2 px-1 border-r border-black">NO</th>
                                <th class="text-left py-2 px-3 border-r border-black">BIDANG PENILAIAN</th>
                                <th class="w-28 text-right py-2 px-2 border-r border-black">JUMLAH NILAI</th>
                                <th class="w-24 text-right py-2 px-2 border-r border-black">BOBOT BIDANG (%)</th>
                                <th class="w-24 text-right py-2 px-3">NILAI AKHIR</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-300 text-black">
                            @foreach ($categories as $idx => $c)
                            @php
                                $catRows = $indicators[$c['id']] ?? [];
                                $rawSum = array_sum(array_column($catRows, 'nilai'));
                                $weightedVal = (float) ($initialCategoryScores[$c['id']] ?? 0);
                            @endphp
                            <tr class="{{ $idx % 2 === 0 ? 'bg-white' : 'bg-slate-50/70' }}">
                                <td class="py-1.5 px-1 text-center font-mono font-bold text-slate-700 border-r border-slate-300">{{ $idx + 1 }}</td>
                                <td class="py-1.5 px-3 font-semibold border-r border-slate-300">{{ $c['full_name'] }}</td>
                                <td class="py-1.5 px-2 text-right font-mono text-black border-r border-slate-300" x-text="formatScore(getCategoryRawTotal('{{ $c['id'] }}'))">{{ number_format($rawSum, 2) }}</td>
                                <td class="py-1.5 px-2 text-right font-mono font-medium border-r border-slate-300">{{ $c['weight_label'] }}</td>
                                <td class="py-1.5 px-3 text-right font-mono font-bold text-black" x-text="formatScore(categoryScores['{{ $c['id'] }}'] ?? getCategoryFinalScore('{{ $c['id'] }}'))">{{ number_format($weightedVal, 2) }}</td>
                            </tr>
                            @endforeach
                            <tr class="bg-slate-200/90 font-black border-t-2 border-black">
                                <td colspan="2" class="py-2 px-3 text-right text-[10px] uppercase tracking-wider text-black border-r border-black">
                                    TOTAL SKOR KWARTIR RANTING
                                </td>
                                <td class="py-2 px-2 text-right font-mono text-[10px] font-bold text-black border-r border-black" x-text="formatScore(totalPoints)">
                                    {{ number_format($grandPoints, 2) }}
                                </td>
                                <td class="py-2 px-2 text-right font-mono text-[10px] font-bold text-black border-r border-black">
                                    100.00%
                                </td>
                                <td class="py-2 px-3 text-right text-xs font-black text-black" x-text="formatScore(totalScore)">
                                    {{ number_format($grandWeighted, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
<div class="p-2.5 bg-slate-50 border border-slate-300 rounded text-[9px] space-y-1 text-slate-700 leading-relaxed mb-3">
                    <p class="font-bold text-black">Catatan & Keterangan Hasil Evaluasi:</p>
                    <p>1. Rekapitulasi di atas merangkum <strong>seluruh hasil evaluasi 16 (enam belas) bidang dalam 2 kelompok instrumen utama (KEP. KWARNAS 179/2013: 60% dan PETIK PH2530: 40%)</strong> Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.</p>
                    <p>2. Rincian seluruh indikator per bidang (Nomor, Indikator, Bobot Indikator, Volume/Frekuensi, dan Nilai) termuat lengkap pada lembar-lembar Lampiran terlampir.</p>
                    <p>3. Nilai Indikator dihitung dari <code class="bg-white px-1 py-0.5 border border-slate-200 rounded font-semibold text-black">(Volume / 100) &times; Bobot Indikator</code>, dijumlahkan per bidang sebagai <code class="bg-white px-1 py-0.5 border border-slate-200 rounded font-semibold text-black">Jumlah Nilai</code>, lalu dikalikan Bobot Bidang (%) menjadi <code class="bg-white px-1 py-0.5 border border-slate-200 rounded font-semibold text-black">Nilai Akhir</code>.</p>
                </div>
<div class="avoid-break pt-2 border-t border-slate-400">
                    <div class="text-right text-[9.5px] text-black mb-2 font-medium">
                        Kabupaten Bogor, <span x-text="currentDateFormatted">{{ date('d F Y') }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-8 text-center text-[9.5px]">
                        <div>
                            <p class="font-bold text-black">Mengetahui / Mengajukan,</p>
                            <p class="text-stone-600">Ketua Kwartir Ranting</p>
                            <div class="h-16"></div>
                            <p class="font-bold text-black underline uppercase" x-text="'( ' + (activeKwarran.name || '{{ $activeKwarran['name'] ?? 'KWARRAN BABAKAN MADANG' }}') + ' )'">
                                ( {{ $activeKwarran['name'] ?? 'KWARRAN BABAKAN MADANG' }} )
                            </p>
                            <p class="text-[8.5px] text-stone-500">Kwartir Ranting Gerakan Pramuka</p>
                        </div>
                        <div>
                            <p class="font-bold text-black">Menilai dan Mengesahkan,</p>
                            <p class="text-stone-600">Ketua Komisi Evaluasi Tergiat</p>
                            <div class="h-16"></div>
                            <p class="font-bold text-black underline uppercase">
                                ( DR. AGUS SARIFUDIN, S.PD, MM )
                            </p>
                            <p class="text-[8.5px] text-stone-500">Kwarcab Gerakan Pramuka Kabupaten Bogor</p>
                        </div>
                    </div>
                </div>
<div class="mt-3 pt-1 border-t border-slate-200 flex items-center justify-between text-[7.5px] text-stone-500 font-mono">
                    <span>SAURAN &bull; Sistem Analisis Unggulan Ranting Kwarcab Kabupaten Bogor</span>
                    <span>Tercetak: <span x-text="currentDateFormatted">{{ date('d/m/Y') }}</span></span>
                </div>
            </div>

@foreach ($categories as $catIdx => $c)
            <div class="page-break pt-3 pb-3">
<div class="pb-1.5 mb-2 border-b-2 border-black flex items-center justify-between text-[9px]">
                    <div>
                        <h4 class="font-black uppercase text-black tracking-wider text-[10px]">
                            LAMPIRAN {{ $catIdx + 1 }} : RINCIAN {{ strtoupper($c['full_name']) }}
                        </h4>
                        <p class="text-[8.5px] text-stone-600 mt-0.5">
                            Kwartir Ranting: <span class="font-bold text-black uppercase" x-text="activeKwarran.name">{{ $activeKwarran['name'] ?? '' }}</span> &bull; 
                            Bobot Bidang: <span class="font-bold text-black">{{ $c['weight_label'] }}</span> &bull; 
                            Tahun: <span class="font-bold text-black" x-text="assessmentYear">{{ $assessmentYear ?? 2026 }}</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="text-[8px] font-mono font-bold px-1.5 py-0.5 bg-slate-100 border border-black rounded text-black uppercase">
                            Halaman {{ $catIdx + 2 }} dari 6
                        </span>
                    </div>
                </div>
<div class="border border-black overflow-hidden">
                    <table class="w-full text-[8.5px] leading-tight border-collapse">
                        <thead>
                            <tr class="font-bold uppercase text-[8px] tracking-wider bg-slate-100 text-black border-b border-black">
                                <th class="w-6 text-center py-1 px-0.5 border-r border-black">#</th>
                                <th class="text-left py-1 px-1.5 border-r border-black">INDIKATOR PENILAIAN</th>
                                <th class="w-24 text-right py-1 px-1 border-r border-black">BOBOT INDIKATOR</th>
                                <th class="w-20 text-right py-1 px-1 border-r border-black">VOLUME/FREKUENSI</th>
                                <th class="w-20 text-right py-1 px-1.5">NILAI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-black">
                            @foreach ($indicators[$c['id']] ?? [] as $indIdx => $ind)
                            @php
                                $indVol = (float) ($ind['volume'] ?? 0);
                            @endphp
                            <tr class="{{ $indIdx % 2 === 0 ? 'bg-white' : 'bg-slate-50/60' }}">
                                <td class="py-1 px-0.5 text-center font-mono font-semibold text-slate-700 border-r border-slate-300">{{ $ind['no'] }}</td>
                                <td class="py-1 px-1.5 font-normal border-r border-slate-300">
                                    <div class="font-semibold text-black leading-tight">{{ preg_replace('/^\d+\s*[-.]\s*/', '', $ind['name']) }}</div>
                                    @php
                                        $evDesc = $evidenData[$c['id']][$indIdx]['eviden_desc'] ?? null;
                                    @endphp
                                    @if ($evDesc)
                                    <div class="text-[7.5px] text-stone-500 italic mt-0.5">Bukti: {{ $evDesc }}</div>
                                    @endif
                                </td>
                                <td class="py-1 px-1 text-right font-mono text-slate-700 border-r border-slate-300">{{ fmod((float) $ind['bobot'], 1.0) === 0.0 ? (int) $ind['bobot'] : number_format((float) $ind['bobot'], 2) }}</td>
                                <td class="py-1 px-1 text-right font-mono font-bold text-black border-r border-slate-300">
                                    <span x-text="indicators['{{ $c['id'] }}'] && indicators['{{ $c['id'] }}'][{{ $indIdx }}] ? formatVolume(indicators['{{ $c['id'] }}'][{{ $indIdx }}].volume) : '{{ fmod($indVol, 1.0) === 0.0 ? (int) $indVol : number_format($indVol, 2) }}'">
                                        {{ fmod($indVol, 1.0) === 0.0 ? (int) $indVol : number_format($indVol, 2) }}
                                    </span>
                                </td>
                                <td class="py-1 px-1.5 text-right font-mono font-bold text-black">
                                    <span x-text="indicators['{{ $c['id'] }}'] && indicators['{{ $c['id'] }}'][{{ $indIdx }}] ? formatScore(indicators['{{ $c['id'] }}'][{{ $indIdx }}].nilai) : '{{ number_format($ind['nilai'], 2) }}'">
                                        {{ number_format($ind['nilai'], 2) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
<tr class="bg-slate-100 font-bold border-t-2 border-black">
                                <td colspan="3" class="py-1.5 px-2 text-right text-[8.5px] uppercase tracking-wider text-black border-r border-black">
                                    Jumlah Nilai {{ $c['full_name'] }}
                                </td>
                                <td colspan="2" class="py-1.5 px-1.5 text-right font-mono font-bold text-black" x-text="formatScore(getCategoryRawTotal('{{ $c['id'] }}'))">
                                    {{ number_format(array_sum(array_column($indicators[$c['id']] ?? [], 'nilai')), 2) }}
                                </td>
                            </tr>
                            <tr class="bg-slate-200/90 font-black">
                                <td colspan="3" class="py-1.5 px-2 text-right text-[8.5px] uppercase tracking-wider text-black border-r border-black">
                                    Nilai Akhir (Jumlah Nilai &times; Bobot Bidang {{ $c['weight_label'] }})
                                </td>
                                <td colspan="2" class="py-1.5 px-1.5 text-right font-mono font-black text-black text-[9px]" x-text="formatScore(categoryScores['{{ $c['id'] }}'] ?? getCategoryFinalScore('{{ $c['id'] }}'))">
                                    @php
                                        $catRowsPrint = $indicators[$c['id']] ?? [];
                                        $catRawPrint = array_sum(array_column($catRowsPrint, 'nilai'));
                                        $catMaxPrint = (float) ($c['max_points'] ?? array_sum(array_column($catRowsPrint, 'bobot')));
                                        $catWeightPrint = (float) ($c['weight'] ?? 0);
                                        $catFinalPrint = $catMaxPrint > 0 ? round(($catRawPrint / $catMaxPrint) * $catWeightPrint, 2) : 0;
                                    @endphp
                                    {{ number_format($catFinalPrint, 2) }} / {{ number_format($catWeightPrint, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
<div class="mt-1 flex items-center justify-between text-[7.5px] text-stone-500 font-mono">
                    <span>SAURAN &bull; Sistem Analisis Unggulan Ranting Kwarcab Kabupaten Bogor</span>
                    <span>Tercetak: <span x-text="currentDateFormatted">{{ date('d/m/Y') }}</span></span>
                </div>
            </div>
            @endforeach

        </div>