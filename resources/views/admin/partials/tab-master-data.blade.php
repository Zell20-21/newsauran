{{-- ========================================================================= --}}
{{-- TAB 4: MASTER DATA APLIKASI (Katalog Referensi Sistem) --}}
{{-- ========================================================================= --}}
<section x-show="activeNavTab === 'master_data'" x-cloak class="space-y-4">

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-stone-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 cursor-default">
        <div>
            <h3 class="text-sm font-black text-stone-900 uppercase tracking-tight">MASTER DATA APLIKASI SAURAN</h3>
            <p class="text-xs text-stone-500 mt-0.5">Katalog acuan instrumen, bidang penilaian, penugasan wilayah asesor, dan konfigurasi sistem.</p>
        </div>
        
        {{-- Master Sub Tabs (Segmen Khaki Lembut) --}}
        <div class="inline-flex p-1 bg-[#F2ECE1] rounded-xl border border-[#DFCEB7] text-xs font-semibold gap-1"
             role="tablist"
             aria-label="Pilihan Master Data">
            <button type="button" 
                    @click="masterSubTab = 'bidang'"
                    role="tab"
                    :aria-selected="masterSubTab === 'bidang'"
                    :class="masterSubTab === 'bidang' ? 'bg-[#844F24] text-white shadow-xs font-bold' : 'text-[#5A3820] hover:text-stone-900 hover:bg-[#E7DDCF]'"
                    class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-xs min-h-[32px]">
                BIDANG
            </button>
            <button type="button" 
                    @click="masterSubTab = 'indikator'"
                    role="tab"
                    :aria-selected="masterSubTab === 'indikator'"
                    :class="masterSubTab === 'indikator' ? 'bg-[#844F24] text-white shadow-xs font-bold' : 'text-[#5A3820] hover:text-stone-900 hover:bg-[#E7DDCF]'"
                    class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-xs min-h-[32px]">
                INDIKATOR
            </button>
            <button type="button" 
                    @click="masterSubTab = 'asesor'"
                    role="tab"
                    :aria-selected="masterSubTab === 'asesor'"
                    :class="masterSubTab === 'asesor' ? 'bg-[#844F24] text-white shadow-xs font-bold' : 'text-[#5A3820] hover:text-stone-900 hover:bg-[#E7DDCF]'"
                    class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-xs min-h-[32px]">
                ASESOR
            </button>
            <button type="button" 
                    @click="masterSubTab = 'config'"
                    role="tab"
                    :aria-selected="masterSubTab === 'config'"
                    :class="masterSubTab === 'config' ? 'bg-[#844F24] text-white shadow-xs font-bold' : 'text-[#5A3820] hover:text-stone-900 hover:bg-[#E7DDCF]'"
                    class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-xs min-h-[32px]">
                CONFIG
            </button>
        </div>
    </div>

    {{-- 1. Sub-Tab BIDANG (Card Statis Gabisa Diklik) --}}
    <div x-show="masterSubTab === 'bidang'" class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#7D491F] text-white font-bold sticky top-0">
                    <tr>
                        <th class="px-6 py-3 w-16 text-center font-mono">#</th>
                        <th class="px-6 py-3">NAMA BIDANG</th>
                        <th class="px-6 py-3 font-mono">KODE BIDANG</th>
                        <th class="px-6 py-3 text-center font-mono">BOBOT (%)</th>
                        <th class="px-6 py-3 text-center font-mono">URUTAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 font-mono">
                    @foreach($masterData['bidangs'] as $b)
                        <tr class="hover:bg-stone-50/80 transition-[background-color]">
                            <td class="px-6 py-3.5 text-center font-bold text-stone-500">{{ $b['id'] }}</td>
                            <td class="px-6 py-3.5 font-bold font-sans text-stone-900">{{ $b['name'] }}</td>
                            <td class="px-6 py-3.5 text-[#9D6638] font-bold">{{ $b['code'] }}</td>
                            <td class="px-6 py-3.5 text-center font-bold text-stone-900 tabular-nums">{{ $b['bobot'] }}%</td>
                            <td class="px-6 py-3.5 text-center text-stone-600 tabular-nums">{{ $b['order'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 2. Sub-Tab INDIKATOR --}}
    <div x-show="masterSubTab === 'indikator'" class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3 text-xs px-1">
            <div class="relative w-72">
                <input type="text" 
                       x-model="masterIndikatorSearch"
                       placeholder="Cari indikator / eviden..." 
                       class="w-full px-3.5 py-2 bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:border-[#9D6638] focus:ring-1 focus:ring-[#9D6638]">
            </div>
            <span class="text-stone-500">Total: <strong class="text-stone-900 font-mono font-bold" x-text="filteredMasterIndikators.length"></strong> Indikator terdaftar</span>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden max-h-[640px] overflow-y-auto cursor-default">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#7D491F] text-white font-bold sticky top-0 z-10">
                        <tr>
                            <th class="px-5 py-3 w-16 text-center font-mono">#</th>
                            <th class="px-5 py-3 w-56">BIDANG</th>
                            <th class="px-5 py-3">INDIKATOR PENILAIAN</th>
                            <th class="px-5 py-3">EVIDEN BUKTI</th>
                            <th class="px-5 py-3 text-center w-24 font-mono">BOBOT</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <template x-for="item in filteredMasterIndikators" :key="item.id">
                            <tr class="hover:bg-stone-50/80 transition-[background-color]">
                                <td class="px-5 py-3 text-center font-bold text-stone-500 font-mono" x-text="item.id"></td>
                                <td class="px-5 py-3 font-semibold text-stone-700" x-text="item.bidang"></td>
                                <td class="px-5 py-3 font-bold text-stone-900" x-text="item.indikator"></td>
                                <td class="px-5 py-3 text-stone-600 leading-relaxed" x-text="item.eviden"></td>
                                <td class="px-5 py-3 text-center font-black text-[#9D6638] font-mono tabular-nums" x-text="item.bobot"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 3. Sub-Tab ASESOR (10 Territory & 5 Komisi Inti) --}}
    <div x-show="masterSubTab === 'asesor'" class="space-y-6">
        
        {{-- 10 Territory Table --}}
        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
            <div class="p-4 bg-stone-50 border-b border-stone-200 text-xs font-bold text-stone-900">
                DAFTAR 10 WILAYAH PENUGASAN TIM PENILAI / ASESOR KWARCAB (40 KWARRAN)
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#7D491F] text-white font-bold sticky top-0">
                        <tr>
                            <th class="px-6 py-3 w-16 text-center font-mono">#</th>
                            <th class="px-6 py-3 w-40">NAMA TIM</th>
                            <th class="px-6 py-3 w-48">WILAYAH TUGAS</th>
                            <th class="px-6 py-3">KWARTIR RANTING BINAAN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach($masterData['asesors'] as $a)
                            <tr class="hover:bg-stone-50/80 transition-[background-color]">
                                <td class="px-6 py-3.5 text-center font-bold text-stone-500 font-mono">{{ $a['id'] }}</td>
                                <td class="px-6 py-3.5 font-bold text-stone-900">{{ $a['name'] }}</td>
                                <td class="px-6 py-3.5 text-stone-600 font-medium">{{ $a['wilayah'] }}</td>
                                <td class="px-6 py-3.5 text-stone-800 font-semibold leading-relaxed">{{ $a['kwarrans'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 5 Komisi Inti (Compact divide-y list as per asc-ui) --}}
        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
            <div class="p-4 bg-stone-50 border-b border-stone-200 text-xs font-bold text-stone-900">
                PIMPINAN & KOMISI EVALUASI KWARCAB BOGOR
            </div>
            <ul class="divide-y divide-stone-200">
                @foreach($masterData['komisi'] as $km)
                    <li class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-stone-50/60 transition-[background-color]">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-[#9D6638] text-white flex items-center justify-center font-bold text-xs shrink-0 select-none">
                                {{ substr($km['name'], 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-xs font-bold text-stone-900 leading-tight truncate">{{ $km['name'] }}</h4>
                                <p class="text-[11px] text-[#9D6638] font-semibold truncate">{{ $km['jabatan'] }}</p>
                            </div>
                        </div>
                        <p class="text-xs text-stone-600 sm:max-w-md sm:text-right leading-relaxed">{{ $km['tugas'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>

    </div>

    {{-- 4. Sub-Tab CONFIG --}}
    <div x-show="masterSubTab === 'config'" class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#7D491F] text-white font-bold sticky top-0">
                    <tr>
                        <th class="px-6 py-3 w-16 text-center font-mono">#</th>
                        <th class="px-6 py-3 font-mono">KODE KONFIG</th>
                        <th class="px-6 py-3">NAMA KONFIGURASI</th>
                        <th class="px-6 py-3 text-center font-mono">NILAI</th>
                        <th class="px-6 py-3">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @foreach($masterData['configs'] as $cfg)
                        <tr class="hover:bg-stone-50/80 transition-[background-color]">
                            <td class="px-6 py-3.5 text-center font-bold text-stone-500 font-mono">{{ $cfg['id'] }}</td>
                            <td class="px-6 py-3.5 font-mono text-[#9D6638] font-bold">{{ $cfg['code'] }}</td>
                            <td class="px-6 py-3.5 font-bold text-stone-900">{{ $cfg['name'] }}</td>
                            <td class="px-6 py-3.5 text-center font-black text-stone-900 font-mono tabular-nums">{{ $cfg['value'] }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-1 rounded-full font-bold bg-[#E2F0D9] text-[#2D6A2E] text-[10px]">{{ $cfg['status'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</section>
