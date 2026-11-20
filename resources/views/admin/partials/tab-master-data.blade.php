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
        <div class="inline-flex flex-wrap p-1 bg-alabaster rounded-xl border border-sand text-xs font-semibold gap-1"
             role="tablist"
             aria-label="Pilihan Master Data">
            <button type="button" 
                    @click="masterSubTab = 'bidang'"
                    role="tab"
                    :aria-selected="masterSubTab === 'bidang'"
                    :class="masterSubTab === 'bidang' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-900 hover:text-stone-900 hover:bg-sand'"
                    class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-xs min-h-[32px]">
                BIDANG
            </button>
            <button type="button" 
                    @click="masterSubTab = 'indikator'"
                    role="tab"
                    :aria-selected="masterSubTab === 'indikator'"
                    :class="masterSubTab === 'indikator' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-900 hover:text-stone-900 hover:bg-sand'"
                    class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-xs min-h-[32px]">
                INDIKATOR
            </button>
            <button type="button" 
                    @click="masterSubTab = 'asesor'"
                    role="tab"
                    :aria-selected="masterSubTab === 'asesor'"
                    :class="masterSubTab === 'asesor' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-900 hover:text-stone-900 hover:bg-sand'"
                    class="px-3 py-1.5 rounded-lg transition-colors cursor-pointer text-xs min-h-[32px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage">
                ASESOR
            </button>
            <button type="button" 
                    @click="masterSubTab = 'predikat'"
                    role="tab"
                    :aria-selected="masterSubTab === 'predikat'"
                    :class="masterSubTab === 'predikat' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-900 hover:text-stone-900 hover:bg-sand'"
                    class="px-3 py-1.5 rounded-lg transition-colors cursor-pointer text-xs min-h-[32px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage">
                PREDIKAT
            </button>
            <button type="button" 
                    @click="masterSubTab = 'config'"
                    role="tab"
                    :aria-selected="masterSubTab === 'config'"
                    :class="masterSubTab === 'config' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-900 hover:text-stone-900 hover:bg-sand'"
                    class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-xs min-h-[32px]">
                CONFIG
            </button>
            <button type="button" 
                    @click="masterSubTab = 'faq'"
                    role="tab"
                    :aria-selected="masterSubTab === 'faq'"
                    :class="masterSubTab === 'faq' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-900 hover:text-stone-900 hover:bg-sand'"
                    class="px-3 py-1.5 rounded-lg transition-colors cursor-pointer text-xs min-h-[32px]">
                FAQ
            </button>
            <button type="button" 
                    @click="masterSubTab = 'akun'"
                    role="tab"
                    :aria-selected="masterSubTab === 'akun'"
                    :class="masterSubTab === 'akun' ? 'bg-sage text-white shadow-xs font-bold' : 'text-stone-900 hover:text-stone-900 hover:bg-sand'"
                    class="px-3 py-1.5 rounded-lg transition-colors cursor-pointer text-xs min-h-[32px]">
                AKUN
            </button>
        </div>
    </div>

    {{-- 1. Sub-Tab BIDANG --}}
    <div x-show="masterSubTab === 'bidang'" class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3 text-xs px-1">
            <div class="relative w-72">
                <input type="text" 
                       x-model="masterBidangSearch"
                       placeholder="Cari nama bidang / kode / jenis..." 
                       class="w-full px-3.5 py-2 bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
            </div>
            <div class="flex items-center gap-3">
                <span class="text-stone-500">Total: <strong class="text-stone-900 font-mono font-bold" x-text="filteredMasterBidangs.length"></strong> Bidang terdaftar</span>
                <button type="button" 
                        @click="openCreateBidangModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-sage hover:bg-sage/90 text-white font-bold rounded-xl text-xs transition-colors shadow-xs cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Tambah Bidang</span>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-sage text-white font-bold sticky top-0">
                        <tr>
                            <th class="px-5 py-3 w-16 text-center font-mono">#</th>
                            <th class="px-5 py-3">NAMA BIDANG</th>
                            <th class="px-5 py-3 font-mono">KODE BIDANG</th>
                            <th class="px-5 py-3 text-center">JENIS</th>
                            <th class="px-5 py-3 text-center font-mono">BOBOT BIDANG (%)</th>
                            <th class="px-5 py-3 text-center font-mono w-32">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <template x-for="b in filteredMasterBidangs" :key="b.id">
                            <tr class="hover:bg-stone-50/80 transition-[background-color]">
                                <td class="px-5 py-3.5 text-center font-mono">
                                    <button type="button" 
                                            @click="openEditBidangModal(b)" 
                                            class="font-bold text-stone-600 hover:text-sage transition-colors underline decoration-dotted cursor-pointer" 
                                            title="Ubah nomor urutan">
                                        #<span x-text="b.order"></span>
                                    </button>
                                </td>
                                <td class="px-5 py-3.5 font-bold font-sans text-stone-900" x-text="b.name"></td>
                                <td class="px-5 py-3.5 text-sage font-bold font-mono" x-text="b.code"></td>
                                <td class="px-5 py-3.5 text-center">
                                    <template x-if="b.group === 'bidang_1' || b.jenis === '60%' || b.jenis === 'KEP. KWARNAS'">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            KEP. KWARNAS
                                        </span>
                                    </template>
                                    <template x-if="b.group === 'bidang_2' || b.jenis === '40%' || b.jenis === 'PETIK PH2530'">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-900 border border-amber-200">
                                            PETIK PH2530
                                        </span>
                                    </template>
                                </td>
                                <td class="px-5 py-3.5 text-center font-bold text-stone-900 tabular-nums font-mono">
                                    <span x-text="b.bobot"></span>%
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <button type="button" 
                                            @click="openEditBidangModal(b)" 
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-sand/60 hover:bg-sand text-stone-800 font-semibold rounded-lg transition-colors text-xs cursor-pointer" 
                                            title="Edit Bidang">
                                        <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        <span>Edit</span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredMasterBidangs.length === 0">
                            <td colspan="6" class="px-5 py-8 text-center text-stone-500 font-sans">
                                Tidak ada bidang yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 2. Sub-Tab INDIKATOR --}}
    <div x-show="masterSubTab === 'indikator'" class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2.5 text-xs px-1">
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative w-64">
                    <input type="text" 
                           x-model="masterIndikatorSearch"
                           placeholder="Cari indikator / eviden / bidang..." 
                           class="w-full px-3.5 py-2 bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                </div>
                <select x-model="masterIndikatorGroupFilter"
                        @change="masterIndikatorBidangFilter = 'all'"
                        aria-label="Filter jenis instrumen indikator"
                        class="px-3 py-2 bg-white border border-stone-300 rounded-xl text-xs font-semibold text-stone-800 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage cursor-pointer">
                    <option value="all">Semua Jenis</option>
                    <option value="bidang_1">KEP. KWARNAS (60%)</option>
                    <option value="bidang_2">PETIK PH2530 (40%)</option>
                </select>
                <select x-model="masterIndikatorBidangFilter"
                        aria-label="Filter bidang penilaian"
                        class="px-3 py-2 bg-white border border-stone-300 rounded-xl text-xs font-semibold text-stone-800 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage max-w-xs cursor-pointer">
                    <option value="all">Semua Bidang (16)</option>
                    <template x-for="b in ((masterData.bidangs || []).filter(b => masterIndikatorGroupFilter === 'all' || b.group === masterIndikatorGroupFilter))" :key="b.id">
                        <option :value="String(b.id)" x-text="'#' + b.order + ' ' + b.code + ' — ' + b.name"></option>
                    </template>
                </select>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-stone-500">Total: <strong class="text-stone-900 font-mono font-bold" x-text="filteredMasterIndikators.length"></strong> Indikator</span>
                <button type="button" 
                        @click="openCreateIndikatorModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-sage hover:bg-sage/90 text-white font-bold rounded-xl text-xs transition-colors shadow-xs cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Tambah Indikator</span>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden max-h-[640px] overflow-y-auto cursor-default">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-sage text-white font-bold sticky top-0 z-10">
                        <tr>
                            <th class="px-4 py-3 w-14 text-center font-mono">NO</th>
                            <th class="px-4 py-3 w-48">BIDANG</th>
                            <th class="px-4 py-3 w-36">JENIS</th>
                            <th class="px-4 py-3">INDIKATOR PENILAIAN</th>
                            <th class="px-4 py-3">EVIDEN BUKTI</th>
                            <th class="px-4 py-3 text-center w-28 font-mono">BOBOT INDIKATOR (%)</th>
                            <th class="px-4 py-3 text-center font-mono w-24">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <template x-for="(item, idx) in filteredMasterIndikators" :key="item.id">
                            <tr class="hover:bg-stone-50/80 transition-[background-color]">
                                <td class="px-4 py-3 text-center font-mono tabular-nums text-stone-600 font-semibold" x-text="idx + 1"></td>
                                <td class="px-4 py-3 font-semibold text-stone-800 font-sans">
                                    <div class="leading-snug" x-text="item.bidang"></div>
                                    <button type="button" 
                                            @click="openEditIndikatorModal(item)" 
                                            class="mt-0.5 text-[11px] font-mono font-bold text-sage hover:underline decoration-dotted cursor-pointer" 
                                            title="Ubah urutan indikator di bidang ini">
                                        <span x-text="item.bidang_code"></span> #<span x-text="item.order"></span>
                                    </button>
                                </td>
                                <td class="px-4 py-3">
                                    <template x-if="item.group === 'bidang_1' || item.jenis === 'KEP. KWARNAS' || item.jenis === '60%'">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            KEP. KWARNAS
                                        </span>
                                    </template>
                                    <template x-if="item.group === 'bidang_2' || item.jenis === 'PETIK PH2530' || item.jenis === '40%'">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-900 border border-amber-200">
                                            PETIK PH2530
                                        </span>
                                    </template>
                                </td>
                                <td class="px-4 py-3 font-bold text-stone-900 font-sans" x-text="item.indikator"></td>
                                <td class="px-4 py-3 text-stone-600 leading-relaxed font-sans" x-text="item.eviden"></td>
                                <td class="px-4 py-3 text-center font-bold text-stone-900 font-mono tabular-nums" x-text="item.bobot + '%'"></td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" 
                                            @click="openEditIndikatorModal(item)" 
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-sand/60 hover:bg-sand text-stone-800 font-semibold rounded-lg transition-colors text-xs cursor-pointer" 
                                            title="Edit Indikator">
                                        <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        <span>Edit</span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredMasterIndikators.length === 0">
                            <td colspan="7" class="px-5 py-8 text-center text-stone-500 font-sans">
                                Tidak ada indikator yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 3. Sub-Tab ASESOR (10 Territory & 5 Komisi Inti) --}}
    {{-- 3. Sub-Tab ASESOR (Wilayah Penugasan & Komisi Evaluasi) --}}
    <div x-show="masterSubTab === 'asesor'" class="space-y-6">
        
        {{-- 1. Tabel Wilayah Penugasan Tim Penilai / Asesor (Gambar 2) --}}
        <div class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-3 text-xs px-1">
                <div class="relative w-72">
                    <input type="text" 
                           x-model="masterAsesorSearch"
                           placeholder="Cari tim penilai / wilayah / kwarran..." 
                           class="w-full px-3.5 py-2 bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-stone-500">Total: <strong class="text-stone-900 font-mono font-bold" x-text="filteredMasterAsesors.length"></strong> Tim Penilai</span>
                    <button type="button" 
                            @click="openCreateAsesorModal()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-sage hover:bg-sage/90 text-white font-bold rounded-xl text-xs transition-colors shadow-xs cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Tambah Penugasan</span>
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
                <div class="p-4 bg-stone-50 border-b border-stone-200 text-xs font-bold text-stone-900">
                    DAFTAR WILAYAH PENUGASAN TIM PENILAI / ASESOR KWARCAB (40 KWARRAN)
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-sage text-white font-bold sticky top-0">
                            <tr>
                                <th class="px-5 py-3 w-16 text-center font-mono">#</th>
                                <th class="px-5 py-3 w-36">NAMA TIM</th>
                                <th class="px-5 py-3 w-44 font-mono">AKUN LOGIN</th>
                                <th class="px-5 py-3 w-48 font-mono">WILAYAH TUGAS</th>
                                <th class="px-5 py-3">KWARTIR RANTING BINAAN</th>
                                <th class="px-5 py-3 text-center font-mono w-28">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            <template x-for="a in filteredMasterAsesors" :key="a.id">
                                <tr class="hover:bg-stone-50/80 transition-[background-color]">
                                    <td class="px-5 py-3.5 text-center font-mono">
                                        <button type="button" 
                                                @click="openEditAsesorModal(a)" 
                                                class="font-bold text-stone-600 hover:text-sage transition-colors underline decoration-dotted cursor-pointer" 
                                                title="Ubah nomor urutan">
                                            #<span x-text="a.order || a.id"></span>
                                        </button>
                                    </td>
                                    <td class="px-5 py-3.5 font-bold font-sans text-stone-900" x-text="a.name"></td>
                                    <td class="px-5 py-3.5 font-mono text-xs">
                                        <span x-show="a.asesor_username"
                                              class="inline-flex items-center px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold"
                                              x-text="a.asesor_username"></span>
                                        <span x-show="!a.asesor_username"
                                              class="inline-flex items-center px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200 font-sans text-[11px]">
                                            Belum ditautkan
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-sage font-bold font-mono" x-text="a.wilayah"></td>
                                    <td class="px-5 py-3.5 text-stone-700 font-medium leading-relaxed font-sans" x-text="a.kwarrans"></td>
                                    <td class="px-5 py-3.5 text-center">
                                        <button type="button" 
                                                @click="openEditAsesorModal(a)" 
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-sand/60 hover:bg-sand text-stone-800 font-semibold rounded-lg transition-colors text-xs cursor-pointer" 
                                                title="Edit Penugasan Asesor">
                                            <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            <span>Edit</span>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredMasterAsesors.length === 0">
                                <td colspan="6" class="px-5 py-8 text-center text-stone-500 font-sans">
                                    Tidak ada data penugasan asesor yang sesuai pencarian.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 2. Daftar Pimpinan & Komisi Evaluasi dengan Foto (Gambar 3) --}}
        <div class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-3 text-xs px-1">
                <div class="relative w-72">
                    <input type="text" 
                           x-model="masterKomisiSearch"
                           placeholder="Cari nama / jabatan / tugas..." 
                           class="w-full px-3.5 py-2 bg-white border border-stone-300 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-stone-500">Total: <strong class="text-stone-900 font-mono font-bold" x-text="filteredMasterKomisi.length"></strong> Anggota Komisi</span>
                    <button type="button" 
                            @click="openCreateKomisiModal()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-sage hover:bg-sage/90 text-white font-bold rounded-xl text-xs transition-colors shadow-xs cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Tambah Anggota Komisi</span>
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
                <div class="p-4 bg-stone-50 border-b border-stone-200 text-xs font-bold text-stone-900">
                    PIMPINAN & KOMISI EVALUASI KWARCAB BOGOR
                </div>
                <ul class="divide-y divide-stone-200">
                    <template x-for="km in filteredMasterKomisi" :key="km.id">
                        <li class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-stone-50/60 transition-[background-color]">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <template x-if="km.foto">
                                    <img :src="resolveAssetUrl(km.foto)" :alt="km.name"
                                         onerror="this.onerror=null; this.src='{{ asset('images/asesor_0.png') }}';"
                                         class="w-11 h-11 rounded-full object-cover border border-stone-200 shadow-2xs shrink-0">
                                </template>
                                <template x-if="!km.foto">
                                    <div class="w-11 h-11 rounded-full bg-sage text-white flex items-center justify-center font-bold text-sm shrink-0 select-none shadow-2xs"
                                         x-text="(km.name || '').substring(0, 1)"></div>
                                </template>
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-stone-900 leading-tight truncate" x-text="km.name"></h4>
                                    <p class="text-[11px] text-sage font-semibold truncate mt-0.5" x-text="km.jabatan"></p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between sm:justify-end gap-3 sm:gap-4 grow sm:grow-0">
                                <p class="text-xs text-stone-600 sm:max-w-md sm:text-right leading-relaxed font-sans" x-text="km.tugas"></p>
                                <button type="button" 
                                        @click="openEditKomisiModal(km)" 
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-sand/60 hover:bg-sand text-stone-800 font-semibold rounded-lg transition-colors text-xs cursor-pointer shrink-0" 
                                        title="Edit Anggota Komisi">
                                    <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    <span>Edit</span>
                                </button>
                            </div>
                        </li>
                    </template>
                    <li x-show="filteredMasterKomisi.length === 0" class="p-6 text-center text-stone-500 font-sans text-xs">
                        Tidak ada anggota komisi evaluasi yang sesuai pencarian.
                    </li>
                </ul>
            </div>
        </div>

    </div>

    {{-- 4. Sub-Tab CONFIG --}}
    <div x-show="masterSubTab === 'config'" class="space-y-4">
        {{-- Toolbar Baris Atas --}}
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 bg-white p-3.5 sm:p-4 rounded-2xl border border-stone-200 shadow-2xs">
            <div class="flex items-center gap-2.5">
                <span class="text-xs font-bold text-stone-900 uppercase tracking-wider">Konfigurasi Sistem SAURAN</span>
                <span class="px-2 py-0.5 rounded-full font-mono text-[10px] font-bold bg-sand/60 text-sage"
                      x-text="filteredMasterConfigs.length + ' Konfig'"></span>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <div class="relative grow sm:w-64">
                    <input type="text" 
                           x-model="masterConfigSearch" 
                           placeholder="Cari konfigurasi..." 
                           class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                    <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <button type="button" 
                        @click="openCreateConfigModal()" 
                        class="px-3 py-1.5 bg-sage hover:bg-sage/90 text-white rounded-xl text-xs font-bold transition-colors shadow-xs flex items-center justify-center gap-1.5 shrink-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Konfigurasi</span>
                </button>
            </div>
        </div>

        {{-- Table Konfigurasi --}}
        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs min-w-[620px]">
                    <thead class="bg-sage text-white font-bold sticky top-0">
                        <tr>
                            <th class="px-6 py-3 w-16 text-center font-mono">#</th>
                            <th class="px-6 py-3 font-mono">KODE KONFIG</th>
                            <th class="px-6 py-3">NAMA KONFIGURASI</th>
                            <th class="px-6 py-3 text-center font-mono">NILAI</th>
                            <th class="px-6 py-3">STATUS</th>
                            <th class="px-6 py-3 text-center w-28">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <template x-for="(cfg, index) in filteredMasterConfigs" :key="cfg.id">
                            <tr class="hover:bg-stone-50/80 transition-[background-color]">
                                <td class="px-6 py-3.5 text-center font-bold text-stone-500 font-mono" x-text="index + 1"></td>
                                <td class="px-6 py-3.5 font-mono text-sage font-bold" x-text="cfg.code"></td>
                                <td class="px-6 py-3.5 font-bold text-stone-900" x-text="cfg.name"></td>
                                <td class="px-6 py-3.5 text-center font-mono tabular-nums">
                                    <template x-if="cfg.code === 'ENTRY_MODE' || cfg.code === 'VERIFIKASI_MODE'">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full font-black text-xs"
                                              :class="cfg.value === '1' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'"
                                              x-text="cfg.value"></span>
                                    </template>
                                    <template x-if="cfg.code !== 'ENTRY_MODE' && cfg.code !== 'VERIFIKASI_MODE'">
                                        <span class="font-black text-stone-900" x-text="cfg.value"></span>
                                    </template>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full font-bold text-[10px]"
                                          :class="cfg.value === '1' || cfg.code === 'TH_PERIODE' 
                                              ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' 
                                              : 'bg-rose-50 text-rose-700 border border-rose-200'"
                                          x-text="cfg.status"></span>
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    <button type="button" 
                                            @click="openEditConfigModal(cfg)"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-stone-100 hover:bg-sage hover:text-white text-stone-700 rounded-lg text-xs font-semibold transition-colors cursor-pointer shadow-2xs border border-stone-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        <span>Edit</span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredMasterConfigs.length === 0">
                            <td colspan="6" class="px-6 py-8 text-center text-stone-400 font-sans">
                                Tidak ada konfigurasi sistem yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div x-show="masterSubTab === 'predikat'" class="space-y-4">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 bg-white p-3.5 sm:p-4 rounded-2xl border border-stone-200">
            <div class="space-y-0.5">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="text-xs font-bold text-stone-900 uppercase tracking-wider">Aturan Predikat &amp; Rentang Nilai</span>
                    <span class="px-2 py-0.5 rounded-full font-mono text-[10px] font-bold bg-sand/60 text-sage"
                          x-text="(masterData && masterData.predikats ? masterData.predikats.length : 0) + ' Aturan Aktif'"></span>
                </div>
                <p class="text-[11px] text-stone-500">Predikat Kwarran ditentukan otomatis berdasarkan rentang nilai akhir mulai dari 0,00.</p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <div class="relative grow sm:w-64">
                    <label for="master-predikat-search" class="sr-only">Cari aturan predikat</label>
                    <input id="master-predikat-search"
                           type="text"
                           x-model="masterPredikatSearch"
                           placeholder="Cari predikat atau rentang..."
                           class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus-visible:ring-2 focus-visible:ring-sage font-sans">
                    <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <button type="button"
                        @click="openCreatePredikatModal()"
                        class="px-3.5 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl text-xs font-bold transition-colors flex items-center justify-center gap-1.5 shrink-0 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage focus-visible:ring-offset-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Aturan</span>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden cursor-default">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs min-w-[640px]">
                    <thead class="bg-sage text-white font-bold sticky top-0">
                        <tr>
                            <th scope="col" class="px-5 py-3 w-14 text-center font-mono">#</th>
                            <th scope="col" class="px-5 py-3">NAMA PREDIKAT</th>
                            <th scope="col" class="px-5 py-3 text-right font-mono">NILAI MINIMUM</th>
                            <th scope="col" class="px-5 py-3 text-right font-mono">NILAI MAKSIMUM</th>
                            <th scope="col" class="px-5 py-3 text-right font-mono">RENTANG BERLAKU</th>
                            <th scope="col" class="px-5 py-3">KETERANGAN</th>
                            <th scope="col" class="px-5 py-3 text-center w-28">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <template x-for="(p, idx) in filteredMasterPredikats" :key="p.id">
                            <tr class="hover:bg-stone-50/70 transition-colors">
                                <td class="px-5 py-3 text-center font-mono font-bold text-stone-600 tabular-nums" x-text="idx + 1"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border"
                                          :class="p.badge_class || 'bg-stone-100 text-stone-700 border-stone-200'"
                                          x-text="p.name"></span>
                                </td>
                                <td class="px-5 py-3 text-right font-mono font-semibold text-stone-800 tabular-nums" x-text="p.min_formatted"></td>
                                <td class="px-5 py-3 text-right font-mono font-semibold text-stone-800 tabular-nums" x-text="p.max_formatted !== null ? p.max_formatted : 'Tanpa Batas'"></td>
                                <td class="px-5 py-3 text-right font-mono font-bold text-sage tabular-nums" x-text="p.range_label"></td>
                                <td class="px-5 py-3 text-stone-600 font-sans" x-text="p.keterangan || '—'"></td>
                                <td class="px-5 py-3 text-center">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <button type="button"
                                                @click="openEditPredikatModal(p)"
                                                :aria-label="'Edit aturan ' + p.name"
                                                class="p-1.5 min-h-8 min-w-8 inline-flex items-center justify-center rounded-lg bg-sand/70 hover:bg-sand text-stone-800 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage"
                                                title="Edit Aturan Predikat">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </button>
                                        <button type="button"
                                                @click="confirmDeletePredikat(p)"
                                                :aria-label="'Hapus aturan ' + p.name"
                                                class="p-1.5 min-h-8 min-w-8 inline-flex items-center justify-center rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-600"
                                                title="Hapus Aturan Predikat">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredMasterPredikats.length === 0">
                            <td colspan="7" class="px-6 py-8 text-center text-stone-500 font-sans text-xs">
                                <span x-text="masterPredikatSearch ? 'Tidak ada aturan predikat yang cocok dengan pencarian.' : 'Belum ada aturan predikat yang terdaftar.'"></span>
                                <button type="button"
                                        x-show="masterPredikatSearch"
                                        @click="masterPredikatSearch = ''"
                                        class="ml-2 font-bold text-sage hover:underline cursor-pointer">
                                    Reset Pencarian
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 5. Sub-Tab FAQ --}}
    <div x-show="masterSubTab === 'faq'" class="space-y-4">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 bg-white p-3.5 sm:p-4 rounded-2xl border border-stone-200 shadow-2xs">
            <div class="flex items-center gap-2.5 flex-wrap">
                <span class="text-xs font-bold text-stone-900 uppercase tracking-wider">Daftar Pertanyaan Umum (FAQ)</span>
                <span class="px-2 py-0.5 rounded-full font-mono text-[10px] font-bold"
                      :class="(masterData && masterData.faqs ? masterData.faqs.length : 0) >= 10 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-sand/60 text-sage'"
                      x-text="(masterData && masterData.faqs ? masterData.faqs.length : 0) + ' / 10 Pertanyaan'"></span>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <div class="relative grow sm:w-64">
                    <input type="text" 
                           x-model="masterFaqSearch" 
                           placeholder="Cari pertanyaan..." 
                           class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                    <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <button type="button" 
                        @click="openCreateFaqModal()" 
                        :disabled="(masterData && masterData.faqs ? masterData.faqs.length : 0) >= 10"
                        :title="(masterData && masterData.faqs ? masterData.faqs.length : 0) >= 10 ? 'Batas maksimal 10 FAQ tercapai' : 'Tambah pertanyaan FAQ baru'"
                        class="px-3 py-1.5 bg-sage hover:bg-sage/90 text-white rounded-xl text-xs font-bold transition-colors shadow-xs flex items-center justify-center gap-1.5 shrink-0 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Pertanyaan</span>
                </button>
            </div>
        </div>

        <div x-show="(masterData && masterData.faqs ? masterData.faqs.length : 0) >= 10" x-cloak
             class="px-4 py-2.5 rounded-xl border border-amber-200 bg-amber-50 text-amber-900 text-xs font-medium">
            Kapasitas maksimal 10 pertanyaan FAQ aktif telah tercapai. Hapus atau ubah pertanyaan yang ada untuk memperbarui tampilan halaman utama.
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs min-w-[560px]">
                    <thead class="bg-sage text-white font-bold sticky top-0">
                        <tr>
                            <th class="px-6 py-3 w-16 text-center font-mono">URUT</th>
                            <th class="px-6 py-3">PERTANYAAN</th>
                            <th class="px-6 py-3">JAWABAN</th>
                            <th class="px-6 py-3 text-center w-28">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <template x-for="faq in filteredMasterFaqs" :key="faq.id">
                            <tr class="hover:bg-stone-50/60 transition-[background-color]">
                                <td class="px-6 py-3.5 text-center font-mono font-bold text-stone-700" x-text="faq.order"></td>
                                <td class="px-6 py-3.5 font-semibold text-stone-900 align-top max-w-xs">
                                    <p class="leading-relaxed" x-text="faq.q"></p>
                                </td>
                                <td class="px-6 py-3.5 text-stone-600 font-sans align-top max-w-md">
                                    <p class="leading-relaxed line-clamp-3" x-text="faq.a"></p>
                                </td>
                                <td class="px-6 py-3.5 text-center align-top">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <button type="button" 
                                                @click="openEditFaqModal(faq)" 
                                                class="p-1.5 rounded-lg bg-sand/70 hover:bg-sand text-stone-800 transition-colors cursor-pointer" 
                                                title="Edit Pertanyaan">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </button>
                                        <button type="button" 
                                                @click="confirmDeleteFaq(faq)" 
                                                class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 transition-colors cursor-pointer" 
                                                title="Hapus Pertanyaan">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredMasterFaqs.length === 0">
                            <td colspan="4" class="px-6 py-8 text-center text-stone-500 font-sans text-xs">
                                <span x-text="masterFaqSearch ? 'Tidak ada pertanyaan FAQ yang cocok dengan pencarian.' : 'Belum ada pertanyaan FAQ yang terdaftar.'"></span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 6. Sub-Tab AKUN PENGGUNA --}}
    <div x-show="masterSubTab === 'akun'" class="space-y-4">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 bg-white p-3.5 sm:p-4 rounded-2xl border border-stone-200 shadow-2xs">
            <div class="flex items-center gap-1.5 flex-wrap text-xs">
                <button type="button"
                        @click="masterUserRoleFilter = 'all'"
                        :class="masterUserRoleFilter === 'all' ? 'bg-sage text-white font-bold' : 'bg-stone-100 text-stone-700 hover:bg-stone-200 font-medium'"
                        class="px-3 py-1.5 rounded-lg transition-colors cursor-pointer">
                    Semua
                </button>
                <button type="button"
                        @click="masterUserRoleFilter = 'admin'"
                        :class="masterUserRoleFilter === 'admin' ? 'bg-sage text-white font-bold' : 'bg-stone-100 text-stone-700 hover:bg-stone-200 font-medium'"
                        class="px-3 py-1.5 rounded-lg transition-colors cursor-pointer">
                    Admin
                </button>
                <button type="button"
                        @click="masterUserRoleFilter = 'asesor'"
                        :class="masterUserRoleFilter === 'asesor' ? 'bg-sage text-white font-bold' : 'bg-stone-100 text-stone-700 hover:bg-stone-200 font-medium'"
                        class="px-3 py-1.5 rounded-lg transition-colors cursor-pointer">
                    Asesor
                </button>
                <button type="button"
                        @click="masterUserRoleFilter = 'kwarran'"
                        :class="masterUserRoleFilter === 'kwarran' ? 'bg-sage text-white font-bold' : 'bg-stone-100 text-stone-700 hover:bg-stone-200 font-medium'"
                        class="px-3 py-1.5 rounded-lg transition-colors cursor-pointer">
                    Kwarran
                </button>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <div class="relative grow sm:w-64">
                    <input type="text"
                           x-model="masterUserSearch"
                           placeholder="Cari nama atau username..."
                           class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                    <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <button type="button"
                        @click="openCreateUserModal()"
                        class="px-3 py-1.5 bg-sage hover:bg-sage/90 text-white rounded-xl text-xs font-bold transition-colors shadow-xs flex items-center justify-center gap-1.5 shrink-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Akun</span>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden cursor-default">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs min-w-[680px]">
                    <thead class="bg-sage text-white font-bold sticky top-0">
                        <tr>
                            <th class="px-5 py-3 w-16 text-center font-mono">#</th>
                            <th class="px-5 py-3">NAMA PENGGUNA</th>
                            <th class="px-5 py-3 font-mono">USERNAME</th>
                            <th class="px-5 py-3">PERAN</th>
                            <th class="px-5 py-3">CAKUPAN / UNIT</th>
                            <th class="px-5 py-3 text-center w-28">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <template x-for="u in filteredMasterUsers" :key="u.id">
                            <tr class="hover:bg-stone-50/60 transition-[background-color]">
                                <td class="px-5 py-3.5 text-center font-mono font-bold text-stone-600 tabular-nums" x-text="'#' + u.id"></td>
                                <td class="px-5 py-3.5 font-semibold text-stone-900">
                                    <span x-text="u.name"></span>
                                    <span x-show="u.is_self" class="ml-1.5 px-1.5 py-0.5 rounded bg-sand text-stone-800 text-[10px] font-bold">Anda</span>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-stone-800" x-text="u.username"></td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold"
                                          :class="u.role_key === 'admin' ? 'bg-stone-900 text-white' : (u.role_key === 'asesor' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-sand/70 text-stone-800')"
                                          x-text="u.role_label"></span>
                                </td>
                                <td class="px-5 py-3.5 text-stone-600 font-sans">
                                    <span x-show="u.role_key === 'admin'">Seluruh Kwarran & Panel Admin</span>
                                    <span x-show="u.role_key === 'kwarran'" x-text="u.instansi_name"></span>
                                    <span x-show="u.role_key === 'asesor'"
                                          x-text="u.assigned_count > 0 ? (u.assigned_count + ' Kwarran binaan') : 'Semua Kwarran (40)'"></span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <button type="button"
                                                @click="openEditUserModal(u)"
                                                class="p-1.5 rounded-lg bg-sand/70 hover:bg-sand text-stone-800 transition-colors cursor-pointer"
                                                title="Edit Akun & Reset Sandi">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </button>
                                        <button type="button"
                                                x-show="!u.is_self && u.role_key !== 'kwarran'"
                                                @click="confirmDeleteUser(u)"
                                                class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 transition-colors cursor-pointer"
                                                title="Nonaktifkan Akun">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredMasterUsers.length === 0">
                            <td colspan="6" class="px-5 py-8 text-center text-stone-500 font-sans">
                                Tidak ada akun pengguna yang sesuai pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT AKUN PENGGUNA --}}
    <div x-show="modalUserOpen"
         x-cloak
         x-init="$watch('modalUserOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalUserOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalUserOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-lg max-h-[90dvh] overflow-hidden flex flex-col">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm sm:text-base font-bold text-white"
                    x-text="modalUserMode === 'create' ? 'Tambah Akun Baru' : 'Edit Akun & Reset Kata Sandi'"></h3>
                <button type="button" @click="modalUserOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form @submit.prevent="saveUser()" class="flex flex-col flex-1 min-h-0 text-xs">
                <div class="p-5 space-y-4 overflow-y-auto flex-1 min-h-0">
                    <div>
                        <label class="block text-stone-700 font-bold mb-1">Nama Tampilan <span class="text-rose-500">*</span></label>
                        <input type="text" x-model="modalUserForm.name_user" required placeholder="Contoh: Asesor #11"
                               class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-stone-700 font-bold mb-1">Username Login <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="modalUserForm.login_user" required placeholder="contoh: sauran.asesor11"
                                   class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                        </div>
                        <div>
                            <label class="block text-stone-700 font-bold mb-1">Peran Akun <span class="text-rose-500">*</span></label>
                            <select x-model="modalUserForm.role_type"
                                    :disabled="modalUserMode === 'edit' && modalUserForm.role_type === 'kwarran'"
                                    class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 bg-white focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage disabled:bg-stone-100">
                                <option value="asesor">Tim Penilai (Asesor)</option>
                                <option value="admin">Administrator</option>
                                <option value="kwarran" x-show="modalUserForm.role_type === 'kwarran'">Operator Kwarran</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <label class="block text-stone-700 font-bold">
                                <span x-text="modalUserForm.role_type === 'kwarran' ? 'PIN / Passcode Baru' : 'Kata Sandi'"></span>
                                <span x-show="modalUserMode === 'create'" class="text-rose-500">*</span>
                            </label>
                            <button type="button"
                                    @click="generateRandomSecretForUserModal()"
                                    class="text-[11px] font-semibold text-sage hover:underline cursor-pointer">
                                Buat Acak
                            </button>
                        </div>
                        <div class="flex items-center gap-2">
                            <input :type="modalUserForm.show_password ? 'text' : 'password'"
                                   x-model="modalUserForm.password"
                                   :required="modalUserMode === 'create'"
                                   :placeholder="modalUserMode === 'create' ? 'Minimal 6 karakter' : 'Kosongkan jika tidak ingin mengubah kata sandi'"
                                   class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                            <button type="button"
                                    @click="modalUserForm.show_password = !modalUserForm.show_password"
                                    class="px-2.5 py-2 border border-stone-300 rounded-xl text-stone-600 hover:bg-stone-50 font-semibold shrink-0 cursor-pointer"
                                    x-text="modalUserForm.show_password ? 'Tutup' : 'Lihat'"></button>
                        </div>
                    </div>

                    <div x-show="modalUserForm.role_type === 'asesor'">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="block text-stone-700 font-bold">Filter Kwarran Binaan (Opsional)</label>
                            <span class="text-[11px] font-mono px-2 py-0.5 rounded-full font-bold bg-stone-100 text-stone-700"
                                  x-text="(modalUserForm.assigned_instansi_ids?.length || 0) > 0 ? modalUserForm.assigned_instansi_ids.length + ' dipilih' : 'Semua (tanpa batas)'"></span>
                        </div>
                        <input type="text" x-model="userKwarranSearchQuery" placeholder="Cari kwarran..."
                               class="w-full px-3 py-1.5 mb-2 text-xs border border-stone-300 rounded-lg text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                        <div class="max-h-40 overflow-y-auto divide-y divide-stone-200 border-y border-stone-200 grid grid-cols-1 sm:grid-cols-2">
                            <template x-for="kw in filteredUserKwarranOptions" :key="kw.id">
                                <label class="flex items-center gap-2 px-2.5 py-2 cursor-pointer text-xs hover:bg-stone-50">
                                    <input type="checkbox"
                                           :checked="isUserKwarranSelected(kw.id)"
                                           @change="toggleUserKwarranSelection(kw.id)"
                                           class="w-4 h-4 rounded text-sage focus:ring-sage border-stone-300">
                                    <span class="truncate" x-text="kw.name"></span>
                                </label>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3.5 border-t border-stone-200 bg-white flex items-center justify-end gap-2 shrink-0">
                    <button type="button" @click="modalUserOpen = false"
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" :disabled="isSavingUser"
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingUser ? 'Menyimpan...' : 'Simpan Akun'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL KONFIRMASI NONAKTIFKAN AKUN --}}
    <div x-show="modalDeleteUserOpen"
         x-cloak
         x-init="$watch('modalDeleteUserOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalDeleteUserOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalDeleteUserOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-rose-600 text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Nonaktifkan Akun</h3>
                <button type="button" @click="modalDeleteUserOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-4 text-xs">
                <p class="text-stone-700 leading-relaxed">
                    Akun <strong class="text-stone-900" x-text="userToDelete ? userToDelete.username : ''"></strong> akan dinonaktifkan dan tidak dapat masuk ke sistem.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalDeleteUserOpen = false"
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="deleteUser()" :disabled="isSavingUser"
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold transition-colors shadow-xs disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingUser ? 'Memproses...' : 'Ya, Nonaktifkan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT BIDANG --}}
    <div x-show="modalBidangOpen" 
         x-cloak
         x-init="$watch('modalBidangOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalBidangOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalBidangOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-lg overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-white/20 font-mono font-bold text-sm flex items-center justify-center text-white shrink-0"
                          x-text="modalBidangMode === 'create' ? '+' : '#' + modalBidangForm.order"></span>
                    <h3 class="text-sm sm:text-base font-bold text-white leading-tight"
                        x-text="modalBidangMode === 'create' ? 'Tambah Bidang Baru' : 'Edit Bidang & Urutan'"></h3>
                </div>
                <button type="button" @click="modalBidangOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form @submit.prevent="promptSaveBidang()" class="p-5 space-y-4 text-xs">
                <div>
                    <label class="block text-stone-700 font-bold mb-1">Nama Bidang <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="modalBidangForm.name" required placeholder="Contoh: Bidang Organisasi" 
                           class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-stone-700 font-bold mb-1">Kode Bidang <span class="text-rose-500">*</span></label>
                        <input type="text" x-model="modalBidangForm.code" required placeholder="ORGANISASI" 
                               class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono uppercase focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                    </div>
                    <div>
                        <label class="block text-stone-700 font-bold mb-1">Jenis Instrumen <span class="text-rose-500">*</span></label>
                        <select x-model="modalBidangForm.group" required
                                class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 bg-white focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                            <option value="bidang_1">KEP. KWARNAS 179/2013</option>
                            <option value="bidang_2">PETIK PH2530</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-stone-700 font-bold mb-1">Bobot Bidang (%) <span class="text-rose-500">*</span></label>
                        <input type="number" step="0.01" min="0" max="100" x-model.number="modalBidangForm.bobot" required 
                               class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                    </div>
                    <div>
                        <label class="block text-stone-700 font-bold mb-1">Nomor Urutan <span class="text-rose-500">*</span></label>
                        <input type="number" min="1" max="255" x-model.number="modalBidangForm.order" required 
                               class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                    </div>
                </div>

                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalBidangOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" 
                            x-show="modalBidangMode === 'edit'"
                            @click="confirmDeleteBidangFromModal()" 
                            class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl font-semibold transition-colors cursor-pointer border border-rose-200 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        <span>Hapus</span>
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 cursor-pointer">
                        <span x-text="modalBidangMode === 'create' ? 'Simpan Bidang' : 'Simpan Perubahan'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL KONFIRMASI SIMPAN BIDANG (Verifikasi 2 Langkah) --}}
    <div x-show="modalConfirmSaveBidangOpen" 
         x-cloak
         x-init="$watch('modalConfirmSaveBidangOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalConfirmSaveBidangOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalConfirmSaveBidangOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Konfirmasi Simpan Bidang</h3>
                <button type="button" @click="modalConfirmSaveBidangOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Apakah Anda yakin ingin menyimpan <span x-text="modalBidangMode === 'create' ? 'data bidang baru' : 'perubahan pada bidang'"></span> <strong class="text-stone-900" x-text="modalBidangForm.name"></strong>?
                </p>
                <p class="text-stone-500 text-[11px] font-sans">
                    Pastikan informasi nama bidang, kode, jenis, bobot bidang, dan urutan telah sesuai.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalConfirmSaveBidangOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="saveBidang()" :disabled="isSavingBidang" 
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingBidang ? 'Menyimpan...' : 'Ya, Simpan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS BIDANG (Verifikasi 2 Langkah) --}}
    <div x-show="modalDeleteBidangOpen" 
         x-cloak
         x-init="$watch('modalDeleteBidangOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalDeleteBidangOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalDeleteBidangOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-rose-600 text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Konfirmasi Hapus Bidang</h3>
                <button type="button" @click="modalDeleteBidangOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-stone-700 leading-relaxed">
                    Apakah Anda yakin ingin menghapus bidang <strong class="text-stone-900" x-text="bidangToDelete?.name"></strong>?
                </p>
                <p class="text-stone-500 text-[11px]">
                    Bidang ini akan diarsipkan dari daftar master data aplikasi SAURAN.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalDeleteBidangOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="deleteBidang()" :disabled="isSavingBidang" 
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingBidang ? 'Menghapus...' : 'Ya, Hapus Bidang'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT INDIKATOR --}}
    <div x-show="modalIndikatorOpen" 
         x-cloak
         x-init="$watch('modalIndikatorOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalIndikatorOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalIndikatorOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-lg max-h-[90dvh] overflow-hidden flex flex-col">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-white/20 font-mono font-bold text-sm flex items-center justify-center text-white shrink-0"
                          x-text="modalIndikatorMode === 'create' ? '+' : '#' + modalIndikatorForm.order"></span>
                    <h3 class="text-sm sm:text-base font-bold text-white leading-tight"
                        x-text="modalIndikatorMode === 'create' ? 'Tambah Indikator Baru' : 'Edit Indikator Penilaian'"></h3>
                </div>
                <button type="button" @click="modalIndikatorOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form @submit.prevent="promptSaveIndikator()" class="flex flex-col flex-1 min-h-0 text-xs">
                <div class="p-5 space-y-4 overflow-y-auto flex-1 min-h-0">
                    <div>
                        <label class="block text-stone-700 font-bold mb-1">Bidang Penilaian <span class="text-rose-500">*</span></label>
                        <select x-model.number="modalIndikatorForm.id_bidang"
                                @change="onCreateIndikatorBidangChange()"
                                required
                                class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 bg-white focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                            <template x-for="b in (masterData.bidangs || [])" :key="b.id">
                                <option :value="b.id" x-text="b.name + ' (' + (b.jenis === 'KEP. KWARNAS' || b.group === 'bidang_1' ? 'KEP. KWARNAS' : 'PETIK PH2530') + ')'"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block text-stone-700 font-bold mb-1">Nama Indikator Penilaian <span class="text-rose-500">*</span></label>
                        <input type="text" x-model="modalIndikatorForm.name" required placeholder="Contoh: Kelengkapan Surat Keputusan Kepengurusan" 
                               class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                    </div>

                    <div>
                        <label class="block text-stone-700 font-bold mb-1">Eviden / Bukti Dukung</label>
                        <textarea x-model="modalIndikatorForm.eviden" rows="2" placeholder="Contoh: Berkas SK, Dokumen Foto, Laporan Kegiatan" 
                                  class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans resize-none"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-stone-700 font-bold mb-1">Bobot Indikator (%) <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.01" min="0" x-model.number="modalIndikatorForm.bobot" required 
                                   class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                        </div>
                        <div>
                            <label class="block text-stone-700 font-bold mb-1">Nomor Urutan <span class="text-rose-500">*</span></label>
                            <input type="number" min="1" max="255" x-model.number="modalIndikatorForm.order" required 
                                   class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3.5 border-t border-stone-200 bg-white flex items-center justify-end gap-2 shrink-0">
                    <button type="button" @click="modalIndikatorOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" 
                            x-show="modalIndikatorMode === 'edit'"
                            @click="confirmDeleteIndikatorFromModal()" 
                            class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl font-semibold transition-colors cursor-pointer border border-rose-200 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        <span>Hapus</span>
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 cursor-pointer">
                        <span x-text="modalIndikatorMode === 'create' ? 'Simpan Indikator' : 'Simpan Perubahan'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL KONFIRMASI SIMPAN INDIKATOR (Verifikasi 2 Langkah) --}}
    <div x-show="modalConfirmSaveIndikatorOpen" 
         x-cloak
         x-init="$watch('modalConfirmSaveIndikatorOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalConfirmSaveIndikatorOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalConfirmSaveIndikatorOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Konfirmasi Simpan Indikator</h3>
                <button type="button" @click="modalConfirmSaveIndikatorOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Apakah Anda yakin ingin menyimpan <span x-text="modalIndikatorMode === 'create' ? 'indikator baru' : 'perubahan pada indikator'"></span> <strong class="text-stone-900" x-text="modalIndikatorForm.name"></strong>?
                </p>
                <p class="text-stone-500 text-[11px] font-sans">
                    Pastikan informasi bidang, nama indikator, eviden, bobot indikator, dan urutan telah sesuai.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalConfirmSaveIndikatorOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="saveIndikator()" :disabled="isSavingIndikator" 
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingIndikator ? 'Menyimpan...' : 'Ya, Simpan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS INDIKATOR (Verifikasi 2 Langkah) --}}
    <div x-show="modalDeleteIndikatorOpen" 
         x-cloak
         x-init="$watch('modalDeleteIndikatorOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalDeleteIndikatorOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalDeleteIndikatorOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-rose-600 text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Konfirmasi Hapus Indikator</h3>
                <button type="button" @click="modalDeleteIndikatorOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Apakah Anda yakin ingin menghapus indikator <strong class="text-stone-900" x-text="indikatorToDelete?.indikator"></strong>?
                </p>
                <p class="text-stone-500 text-[11px] font-sans">
                    Indikator ini akan diarsipkan dari daftar master data aplikasi SAURAN.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalDeleteIndikatorOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="deleteIndikator()" :disabled="isSavingIndikator" 
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingIndikator ? 'Menghapus...' : 'Ya, Hapus Indikator'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT PENUGASAN ASESOR --}}
    <div x-show="modalAsesorOpen" 
         x-cloak
         x-init="$watch('modalAsesorOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalAsesorOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalAsesorOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-lg max-h-[90dvh] overflow-hidden flex flex-col">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-white/20 font-mono font-bold text-sm flex items-center justify-center text-white shrink-0"
                          x-text="modalAsesorMode === 'create' ? '+' : '#' + (modalAsesorForm.order || modalAsesorForm.id)"></span>
                    <h3 class="text-sm sm:text-base font-bold text-white leading-tight"
                        x-text="modalAsesorMode === 'create' ? 'Tambah Penugasan Asesor' : 'Edit Penugasan Asesor'"></h3>
                </div>
                <button type="button" @click="modalAsesorOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form @submit.prevent="promptSaveAsesor()" class="flex flex-col flex-1 min-h-0 text-xs">
                <div class="p-5 space-y-4 overflow-y-auto flex-1 min-h-0">
                    <div>
                        <label class="block text-stone-700 font-bold mb-1">Nama Tim Penilai <span class="text-rose-500">*</span></label>
                        <input type="text" x-model="modalAsesorForm.name" required placeholder="Contoh: Asesor #1" 
                               class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                    </div>

                    <div>
                        <label class="block text-stone-700 font-bold mb-1">Akun Login Asesor</label>
                        <select x-model="modalAsesorForm.id_asesor_user"
                                class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 bg-white focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                            <option value="">-- Belum ditautkan (tanpa sinkronisasi akun) --</option>
                            <template x-for="u in (masterData.asesor_users || [])" :key="u.id">
                                <option :value="String(u.id)" x-text="u.username + ' — ' + u.name"></option>
                            </template>
                        </select>
                        <p class="text-[11px] text-stone-500 mt-1">Daftar Kwarran binaan otomatis disinkronkan ke hak akses login akun asesor terpilih.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-stone-700 font-bold mb-1">Wilayah Tugas <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="modalAsesorForm.wilayah" required placeholder="Contoh: Wilayah Penugasan I" 
                                   class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-sans focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                        </div>
                        <div>
                            <label class="block text-stone-700 font-bold mb-1">Nomor Urutan <span class="text-rose-500">*</span></label>
                            <input type="number" min="1" max="255" x-model.number="modalAsesorForm.order" required 
                                   class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="block text-stone-700 font-bold">Kwartir Ranting Binaan <span class="text-rose-500">*</span></label>
                            <span class="text-[11px] font-mono px-2 py-0.5 rounded-full font-bold"
                                  :class="(modalAsesorForm.selectedKwarrans?.length || 0) > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-stone-100 text-stone-500'"
                                  x-text="'Dipilih: ' + (modalAsesorForm.selectedKwarrans?.length || 0) + ' Kwarran'"></span>
                        </div>

                        <!-- Filter & Selection Controls -->
                        <div class="flex items-center gap-2 mb-2">
                            <div class="relative grow">
                                <input type="text" 
                                       x-model="kwarranSearchQuery" 
                                       placeholder="Cari nama kwarran..." 
                                       class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-300 rounded-lg text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                                <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <button type="button" 
                                    @click="selectAllKwarrans()" 
                                    class="px-2.5 py-1.5 text-[11px] font-semibold text-stone-700 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 rounded-lg transition-colors cursor-pointer shrink-0">
                                Pilih Semua
                            </button>
                            <button type="button" 
                                    @click="clearAllKwarrans()" 
                                    class="px-2.5 py-1.5 text-[11px] font-semibold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors cursor-pointer shrink-0">
                                Reset
                            </button>
                        </div>

                        <!-- Checkbox Grid -->
                        <div class="max-h-44 overflow-y-auto divide-y divide-stone-200 border-y border-stone-200">
                            <div class="grid grid-cols-1 sm:grid-cols-2">
                                <template x-for="kw in filteredKwarransList" :key="kw">
                                    <label class="flex items-center gap-2 px-2.5 py-2 cursor-pointer transition-colors select-none text-xs hover:bg-stone-50"
                                           :class="isKwarranSelected(kw) ? 'bg-sage/10 text-stone-900 font-bold' : 'text-stone-700 font-medium'">
                                        <input type="checkbox" 
                                               :value="kw"
                                               :checked="isKwarranSelected(kw)"
                                               @change="toggleKwarranSelection(kw)"
                                               class="w-4 h-4 rounded text-sage focus:ring-sage border-stone-300 cursor-pointer shrink-0">
                                        <span class="truncate" x-text="kw"></span>
                                    </label>
                                </template>
                            </div>
                            <div x-show="filteredKwarransList.length === 0" class="py-3 text-center text-xs text-stone-400 font-sans">
                                Tidak ada kwarran yang sesuai kata kunci.
                            </div>
                        </div>

                        <!-- Selected Kwarrans Preview -->
                        <div x-show="(modalAsesorForm.selectedKwarrans?.length || 0) > 0" class="mt-2 text-[11px] text-stone-600 leading-relaxed">
                            <span class="font-bold text-stone-800">Daftar Terpilih:</span>
                            <span class="font-sans" x-text="modalAsesorForm.selectedKwarrans.join(', ')"></span>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3.5 border-t border-stone-200 bg-white flex items-center justify-end gap-2 shrink-0">
                    <button type="button" @click="modalAsesorOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" 
                            x-show="modalAsesorMode === 'edit'"
                            @click="confirmDeleteAsesorFromModal()" 
                            class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl font-semibold transition-colors cursor-pointer border border-rose-200 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        <span>Hapus</span>
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 cursor-pointer">
                        <span x-text="modalAsesorMode === 'create' ? 'Simpan Penugasan' : 'Simpan Perubahan'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL KONFIRMASI SIMPAN PENUGASAN ASESOR (Verifikasi 2 Langkah) --}}
    <div x-show="modalConfirmSaveAsesorOpen" 
         x-cloak
         x-init="$watch('modalConfirmSaveAsesorOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalConfirmSaveAsesorOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalConfirmSaveAsesorOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Konfirmasi Simpan Penugasan</h3>
                <button type="button" @click="modalConfirmSaveAsesorOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Apakah Anda yakin ingin menyimpan <span x-text="modalAsesorMode === 'create' ? 'penugasan baru' : 'perubahan pada penugasan'"></span> <strong class="text-stone-900" x-text="modalAsesorForm.name"></strong>?
                </p>
                <p class="text-stone-500 text-[11px] font-sans">
                    Pastikan wilayah penugasan dan daftar kwarran binaan telah sesuai.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalConfirmSaveAsesorOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="saveAsesor()" :disabled="isSavingAsesor" 
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingAsesor ? 'Menyimpan...' : 'Ya, Simpan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS PENUGASAN ASESOR (Verifikasi 2 Langkah) --}}
    <div x-show="modalDeleteAsesorOpen" 
         x-cloak
         x-init="$watch('modalDeleteAsesorOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalDeleteAsesorOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalDeleteAsesorOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-rose-600 text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Konfirmasi Hapus Penugasan</h3>
                <button type="button" @click="modalDeleteAsesorOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Apakah Anda yakin ingin menghapus data penugasan <strong class="text-stone-900" x-text="asesorToDelete?.name"></strong>?
                </p>
                <p class="text-stone-500 text-[11px] font-sans">
                    Data penugasan wilayah ini akan diarsipkan dari daftar master data aplikasi SAURAN.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalDeleteAsesorOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="deleteAsesor()" :disabled="isSavingAsesor" 
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingAsesor ? 'Menghapus...' : 'Ya, Hapus Penugasan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT ANGGOTA KOMISI EVALUASI DENGAN FOTO --}}
    <div x-show="modalKomisiOpen" 
         x-cloak
         x-init="$watch('modalKomisiOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalKomisiOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalKomisiOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-lg overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-white/20 font-bold text-sm flex items-center justify-center text-white shrink-0"
                          x-text="modalKomisiMode === 'create' ? '+' : '✎'"></span>
                    <h3 class="text-sm sm:text-base font-bold text-white leading-tight"
                        x-text="modalKomisiMode === 'create' ? 'Tambah Anggota Komisi' : 'Edit Anggota Komisi Evaluasi'"></h3>
                </div>
                <button type="button" @click="modalKomisiOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form @submit.prevent="promptSaveKomisi()" class="p-5 space-y-4 text-xs">
                {{-- Foto Profil Section --}}
                <div class="flex items-center gap-4 p-3 bg-stone-50 rounded-xl border border-stone-200">
                    <div class="relative shrink-0">
                        <template x-if="modalKomisiForm.foto_preview">
                            <img :src="resolveAssetUrl(modalKomisiForm.foto_preview)" alt="Preview Foto"
                                 onerror="this.onerror=null; this.src='{{ asset('images/asesor_0.png') }}';"
                                 class="w-16 h-16 rounded-full object-cover border-2 border-sage shadow-xs">
                        </template>
                        <template x-if="!modalKomisiForm.foto_preview">
                            <div class="w-16 h-16 rounded-full bg-sage/20 border-2 border-dashed border-sage/40 flex items-center justify-center text-sage font-bold text-lg select-none"
                                 x-text="(modalKomisiForm.name || '?').substring(0, 1)"></div>
                        </template>
                    </div>
                    <div class="space-y-1.5 min-w-0">
                        <label class="block text-stone-700 font-bold">Foto Profil Asesor</label>
                        <div class="flex items-center gap-2">
                            <input type="file" id="komisi-foto-input" accept="image/png,image/jpeg,image/webp" 
                                   @change="handleKomisiFotoUpload($event)" class="hidden">
                            <button type="button" @click="document.getElementById('komisi-foto-input').click()"
                                    class="px-3 py-1.5 bg-white border border-stone-300 hover:border-sage text-stone-800 font-semibold rounded-lg text-[11px] transition-colors cursor-pointer shadow-2xs">
                                <span x-text="modalKomisiForm.foto_preview ? 'Ganti Foto' : 'Pilih Foto'"></span>
                            </button>
                            <button type="button" x-show="modalKomisiForm.foto_preview" @click="removeKomisiFoto()"
                                    class="px-2.5 py-1.5 bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 font-semibold rounded-lg text-[11px] transition-colors cursor-pointer">
                                Hapus Foto
                            </button>
                        </div>
                        <p class="text-[10px] text-stone-500">Ukuran terbaik 400 x 400 px. Maks. 5MB. Format: JPG, PNG, WEBP.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-stone-700 font-bold mb-1">Nama Lengkap & Gelar <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="modalKomisiForm.name" required placeholder="Contoh: Dr. Agus Sarifudin, S.Pd, MM" 
                           class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                </div>

                <div>
                    <label class="block text-stone-700 font-bold mb-1">Jabatan Komisi <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="modalKomisiForm.jabatan" required placeholder="Contoh: Ketua Komisi / Sekretaris Komisi" 
                           class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                </div>

                <div>
                    <label class="block text-stone-700 font-bold mb-1">Tugas / Bidang Fokus</label>
                    <textarea x-model="modalKomisiForm.tugas" rows="2" placeholder="Contoh: Andalan Ex. Offico, Ketua Komisi Evaluasi Tergiat" 
                              class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans resize-none"></textarea>
                </div>

                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalKomisiOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" 
                            x-show="modalKomisiMode === 'edit'"
                            @click="confirmDeleteKomisiFromModal()" 
                            class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl font-semibold transition-colors cursor-pointer border border-rose-200 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        <span>Hapus</span>
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 cursor-pointer">
                        <span x-text="modalKomisiMode === 'create' ? 'Simpan Anggota' : 'Simpan Perubahan'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL KONFIRMASI SIMPAN KOMISI (Verifikasi 2 Langkah) --}}
    <div x-show="modalConfirmSaveKomisiOpen" 
         x-cloak
         x-init="$watch('modalConfirmSaveKomisiOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalConfirmSaveKomisiOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalConfirmSaveKomisiOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Konfirmasi Simpan Anggota Komisi</h3>
                <button type="button" @click="modalConfirmSaveKomisiOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Apakah Anda yakin ingin menyimpan <span x-text="modalKomisiMode === 'create' ? 'anggota komisi baru' : 'perubahan pada anggota komisi'"></span> <strong class="text-stone-900" x-text="modalKomisiForm.name"></strong>?
                </p>
                <p class="text-stone-500 text-[11px] font-sans">
                    Pastikan informasi nama, jabatan, tugas, dan foto telah sesuai.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalConfirmSaveKomisiOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="saveKomisi()" :disabled="isSavingKomisi" 
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingKomisi ? 'Menyimpan...' : 'Ya, Simpan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS KOMISI (Verifikasi 2 Langkah) --}}
    <div x-show="modalDeleteKomisiOpen" 
         x-cloak
         x-init="$watch('modalDeleteKomisiOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalDeleteKomisiOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalDeleteKomisiOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-rose-600 text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Konfirmasi Hapus Anggota Komisi</h3>
                <button type="button" @click="modalDeleteKomisiOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Apakah Anda yakin ingin menghapus anggota komisi <strong class="text-stone-900" x-text="komisiToDelete?.name"></strong>?
                </p>
                <p class="text-stone-500 text-[11px] font-sans">
                    Data ini akan diarsipkan dari daftar pimpinan & komisi evaluasi master data aplikasi SAURAN.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalDeleteKomisiOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="deleteKomisi()" :disabled="isSavingKomisi" 
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingKomisi ? 'Menghapus...' : 'Ya, Hapus Anggota'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT KONFIGURASI SISTEM --}}
    <div x-show="modalConfigOpen" 
         x-cloak
         x-init="$watch('modalConfigOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalConfigOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalConfigOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-lg overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-white/20 font-mono font-bold text-sm flex items-center justify-center text-white shrink-0"
                          x-text="modalConfigMode === 'create' ? '+' : '#' + (modalConfigForm.id || '1')"></span>
                    <h3 class="text-sm sm:text-base font-bold text-white leading-tight"
                        x-text="modalConfigMode === 'create' ? 'Tambah Konfigurasi Baru' : 'Edit Konfigurasi Sistem'"></h3>
                </div>
                <button type="button" @click="modalConfigOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form @submit.prevent="promptSaveConfig()" class="p-5 space-y-4 text-xs">
                <div>
                    <label for="config-code-input" class="block text-stone-700 font-bold mb-1">Kode Konfigurasi <span class="text-rose-500">*</span></label>
                    <input id="config-code-input" type="text" x-model="modalConfigForm.code" required 
                           :disabled="modalConfigMode === 'edit' && ['ENTRY_MODE', 'VERIFIKASI_MODE', 'TH_PERIODE'].includes(modalConfigForm.code)"
                           placeholder="Contoh: ENTRY_MODE / VERIFIKASI_MODE" 
                           class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 uppercase font-mono focus:outline-none focus-visible:ring-2 focus-visible:ring-sage focus:border-sage disabled:bg-stone-100 disabled:text-stone-500">
                    <p class="text-[10px] text-stone-500 mt-1" x-show="['ENTRY_MODE', 'VERIFIKASI_MODE'].includes(modalConfigForm.code)">
                        Kode konfigurasi sistem inti tidak dapat diubah namanya.
                    </p>
                </div>

                <div>
                    <label for="config-name-input" class="block text-stone-700 font-bold mb-1">Nama / Keterangan Konfigurasi <span class="text-rose-500">*</span></label>
                    <input id="config-name-input" type="text" x-model="modalConfigForm.name" required placeholder="Contoh: Mode Entry Eviden" 
                           class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-sage focus:border-sage font-sans">
                </div>

                <div>
                    <label :for="['ENTRY_MODE', 'VERIFIKASI_MODE'].includes(modalConfigForm.code) ? 'config-mode-select' : (modalConfigForm.code === 'TH_PERIODE' ? 'config-value-period' : 'config-value-text')"
                           class="block text-stone-700 font-bold mb-1">Nilai Konfigurasi <span class="text-rose-500">*</span></label>
                    <template x-if="modalConfigForm.code === 'ENTRY_MODE' || modalConfigForm.code === 'VERIFIKASI_MODE'">
                        <div>
                            <select id="config-mode-select" x-model="modalConfigForm.value" required
                                    class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-sage focus:border-sage font-sans cursor-pointer bg-white">
                                <option value="1">1 - Buka (Aktif / Akses Terbuka)</option>
                                <option value="0">0 - Tutup (Nonaktif / Akses Terkunci)</option>
                            </select>
                            <p class="text-[11px] text-stone-500 mt-1.5 leading-relaxed bg-stone-50 p-2.5 rounded-lg border border-stone-200">
                                <span class="font-bold text-stone-700">Aturan Mode:</span> 
                                Nilai <strong>1</strong> membuka akses pengisian/verifikasi data eviden. Nilai <strong>0</strong> menutup dan mengunci mode menjadi hanya baca (read-only).
                            </p>
                        </div>
                    </template>
                    <template x-if="modalConfigForm.code === 'TH_PERIODE'">
                        <div>
                            <input id="config-value-period" type="number" min="2000" max="9999" inputmode="numeric" x-model="modalConfigForm.value" required
                                   placeholder="{{ now()->year }}"
                                   :placeholder="String(new Date().getFullYear())"
                                   class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono focus:outline-none focus-visible:ring-2 focus-visible:ring-sage focus:border-sage">
                            <p class="text-[10px] text-stone-500 mt-1">Mengubah tahun akan mengaktifkan periode tahun tersebut secara terpisah tanpa menghapus data tahun sebelumnya.</p>
                        </div>
                    </template>
                    <template x-if="modalConfigForm.code !== 'ENTRY_MODE' && modalConfigForm.code !== 'VERIFIKASI_MODE' && modalConfigForm.code !== 'TH_PERIODE'">
                        <input id="config-value-text" type="text" x-model="modalConfigForm.value" required placeholder="Nilai konfigurasi..." 
                               class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-sage focus:border-sage font-sans">
                    </template>
                </div>

                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalConfigOpen = false" 
                            class="min-h-10 px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                        Batal
                    </button>
                    <button type="button" 
                            x-show="modalConfigMode === 'edit' && !['ENTRY_MODE', 'VERIFIKASI_MODE', 'TH_PERIODE'].includes(modalConfigForm.code)"
                            @click="confirmDeleteConfigFromModal()" 
                            class="min-h-10 px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl font-semibold transition-colors cursor-pointer border border-rose-200 flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        <span>Hapus</span>
                    </button>
                    <button type="submit" 
                            class="min-h-10 px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage">
                        <span x-text="modalConfigMode === 'create' ? 'Simpan Konfigurasi' : 'Simpan Perubahan'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL KONFIRMASI SIMPAN KONFIGURASI (Verifikasi 2 Langkah) --}}
    <div x-show="modalConfirmSaveConfigOpen" 
         x-cloak
         x-init="$watch('modalConfirmSaveConfigOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalConfirmSaveConfigOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalConfirmSaveConfigOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Konfirmasi Simpan Konfigurasi</h3>
                <button type="button" @click="modalConfirmSaveConfigOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Apakah Anda yakin ingin menyimpan perubahan konfigurasi <strong class="text-stone-900" x-text="modalConfigForm.name"></strong> (<span class="font-mono text-sage" x-text="modalConfigForm.code"></span>)?
                </p>
                <div class="p-3 bg-stone-50 rounded-xl border border-stone-200 space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-stone-500">Nilai Baru:</span>
                        <span class="font-mono font-bold text-stone-900" x-text="modalConfigForm.value"></span>
                    </div>
                    <template x-if="modalConfigForm.code === 'ENTRY_MODE'">
                        <p class="text-[11px] font-semibold" :class="modalConfigForm.value === '1' ? 'text-emerald-700' : 'text-rose-700'"
                           x-text="modalConfigForm.value === '1' ? 'Akses pengisian eviden Kwarran akan DIBUKA.' : 'Akses pengisian eviden Kwarran akan DITUTUP (Read-only).'"></p>
                    </template>
                    <template x-if="modalConfigForm.code === 'VERIFIKASI_MODE'">
                        <p class="text-[11px] font-semibold" :class="modalConfigForm.value === '1' ? 'text-emerald-700' : 'text-rose-700'"
                           x-text="modalConfigForm.value === '1' ? 'Akses verifikasi nilai Asesor akan DIBUKA.' : 'Akses verifikasi nilai Asesor akan DITUTUP (Terkunci).'"></p>
                    </template>
                </div>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalConfirmSaveConfigOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="saveConfig()" :disabled="isSavingConfig" 
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingConfig ? 'Menyimpan...' : 'Ya, Simpan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS KONFIGURASI (Verifikasi 2 Langkah) --}}
    <div x-show="modalDeleteConfigOpen" 
         x-cloak
         x-init="$watch('modalDeleteConfigOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalDeleteConfigOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalDeleteConfigOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-rose-600 text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Konfirmasi Hapus Konfigurasi</h3>
                <button type="button" @click="modalDeleteConfigOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Apakah Anda yakin ingin menghapus konfigurasi <strong class="text-stone-900" x-text="configToDelete?.name"></strong> (<span class="font-mono" x-text="configToDelete?.code"></span>)?
                </p>
                <p class="text-stone-500 text-[11px] font-sans">
                    Konfigurasi ini akan diarsipkan dari daftar master data aplikasi SAURAN.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalDeleteConfigOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="deleteConfig()" :disabled="isSavingConfig" 
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingConfig ? 'Menghapus...' : 'Ya, Hapus'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT FAQ --}}
    <div x-show="modalFaqOpen" 
         x-cloak
         x-init="$watch('modalFaqOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalFaqOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-stone-900/50 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalFaqOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-lg overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white" x-text="modalFaqMode === 'create' ? 'Tambah Pertanyaan FAQ' : 'Edit Pertanyaan FAQ'"></h3>
                <button type="button" @click="modalFaqOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form @submit.prevent="saveFaq()" class="p-5 space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-stone-700 mb-1.5">Urutan Tampil (1 - 10)</label>
                    <input type="number" min="1" max="10" x-model="modalFaqForm.order" required
                           class="w-28 px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block font-bold text-stone-700">Pertanyaan <span class="text-rose-600">*</span></label>
                        <span class="font-mono text-[10px] text-stone-500" x-text="(modalFaqForm.q || '').length + '/255'"></span>
                    </div>
                    <input type="text" x-model="modalFaqForm.q" required maxlength="255" placeholder="Tulis pertanyaan yang sering diajukan..."
                           class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block font-bold text-stone-700">Jawaban <span class="text-rose-600">*</span></label>
                        <span class="font-mono text-[10px] text-stone-500" x-text="(modalFaqForm.a || '').length + '/3000'"></span>
                    </div>
                    <textarea x-model="modalFaqForm.a" required rows="5" maxlength="3000" placeholder="Tulis jawaban yang jelas dan ringkas..."
                              class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus:ring-1 focus:ring-sage font-sans"></textarea>
                </div>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalFaqOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" :disabled="isSavingFaq"
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingFaq ? 'Menyimpan...' : (modalFaqMode === 'create' ? 'Simpan Pertanyaan' : 'Simpan Perubahan')"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS FAQ --}}
    <div x-show="modalDeleteFaqOpen" 
         x-cloak
         x-init="$watch('modalDeleteFaqOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalDeleteFaqOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true">
        <div @click.outside="modalDeleteFaqOpen = false"
             class="bg-white rounded-2xl border border-stone-200 shadow-md w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-rose-600 text-white flex items-center justify-between gap-3 shrink-0">
                <h3 class="text-sm font-bold text-white">Hapus Pertanyaan FAQ</h3>
                <button type="button" @click="modalDeleteFaqOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-4 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Pertanyaan <strong class="text-stone-900" x-text="faqToDelete ? faqToDelete.q : ''"></strong> akan dihapus dari halaman utama.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button" @click="modalDeleteFaqOpen = false" 
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="deleteFaq()" :disabled="isSavingFaq" 
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold transition-colors shadow-xs flex items-center gap-1.5 disabled:opacity-60 cursor-pointer">
                        <span x-text="isSavingFaq ? 'Menghapus...' : 'Ya, Hapus'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="modalPredikatOpen"
         x-cloak
         x-init="$watch('modalPredikatOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalPredikatOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-stone-900/50 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-predikat-title">
        <div @click.outside="modalPredikatOpen = false"
             class="bg-white rounded-2xl border border-stone-200 w-full max-w-lg overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-sage text-white flex items-center justify-between gap-3 shrink-0">
                <h3 id="modal-predikat-title" class="text-sm font-bold text-white"
                    x-text="modalPredikatMode === 'create' ? 'Tambah Aturan Predikat' : 'Edit Aturan Predikat'"></h3>
                <button type="button"
                        @click="modalPredikatOpen = false"
                        aria-label="Tutup dialog aturan predikat"
                        class="text-white/80 hover:text-white p-1 rounded-lg cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form @submit.prevent="savePredikat()" class="p-5 space-y-4 text-xs">
                <div x-show="predikatFormError"
                     x-cloak
                     role="alert"
                     class="px-3.5 py-2.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 text-xs font-medium"
                     x-text="predikatFormError"></div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="predikat-name-input" class="block font-bold text-stone-700">Nama Predikat <span class="text-rose-600">*</span></label>
                        <span class="font-mono text-[10px] text-stone-500 tabular-nums" x-text="(modalPredikatForm.name || '').length + '/100'"></span>
                    </div>
                    <input id="predikat-name-input"
                           type="text"
                           x-model="modalPredikatForm.name"
                           required
                           maxlength="100"
                           placeholder="Contoh: Tergiat Utama"
                           class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus-visible:ring-2 focus-visible:ring-sage font-sans">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="predikat-min-input" class="block font-bold text-stone-700 mb-1.5">Nilai Minimum <span class="text-rose-600">*</span></label>
                        <input id="predikat-min-input"
                               type="number"
                               step="0.01"
                               min="0"
                               inputmode="decimal"
                               x-model="modalPredikatForm.min_nilai"
                               required
                               placeholder="85.00"
                               class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono tabular-nums focus:outline-none focus:border-sage focus-visible:ring-2 focus-visible:ring-sage">
                    </div>
                    <div>
                        <label for="predikat-max-input" class="block font-bold text-stone-700 mb-1.5">Nilai Maksimum</label>
                        <input id="predikat-max-input"
                               type="number"
                               step="0.01"
                               min="0"
                               inputmode="decimal"
                               x-model="modalPredikatForm.max_nilai"
                               placeholder="100.00 (kosong = tanpa batas)"
                               class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 font-mono tabular-nums focus:outline-none focus:border-sage focus-visible:ring-2 focus-visible:ring-sage">
                    </div>
                </div>
                <p class="text-[11px] text-stone-500 -mt-1">Gunakan desimal 2 angka (contoh: 70.00 sampai 84.99 dan 85.00 sampai 100.00) agar batas antarranting tidak saling beririsan.</p>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="predikat-ket-input" class="block font-bold text-stone-700">Keterangan (Opsional)</label>
                        <span class="font-mono text-[10px] text-stone-500 tabular-nums" x-text="(modalPredikatForm.keterangan || '').length + '/255'"></span>
                    </div>
                    <input id="predikat-ket-input"
                           type="text"
                           x-model="modalPredikatForm.keterangan"
                           maxlength="255"
                           placeholder="Contoh: Kualifikasi Sangat Baik"
                           class="w-full px-3.5 py-2 border border-stone-300 rounded-xl text-stone-900 focus:outline-none focus:border-sage focus-visible:ring-2 focus-visible:ring-sage font-sans">
                </div>

                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button"
                            @click="modalPredikatOpen = false"
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage">
                        Batal
                    </button>
                    <button type="submit"
                            :disabled="isSavingPredikat"
                            :aria-busy="isSavingPredikat"
                            class="px-4 py-2 bg-sage hover:bg-sage/90 text-white rounded-xl font-bold transition-colors flex items-center gap-1.5 disabled:opacity-60 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage focus-visible:ring-offset-1">
                        <span x-text="isSavingPredikat ? 'Menyimpan...' : (modalPredikatMode === 'create' ? 'Simpan Aturan' : 'Simpan Perubahan')"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="modalDeletePredikatOpen"
         x-cloak
         x-init="$watch('modalDeletePredikatOpen', value => document.body.classList.toggle('overflow-hidden', value))"
         @keydown.escape.window="modalDeletePredikatOpen = false"
         class="fixed inset-0 z-[60] overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 min-h-dvh"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-delete-predikat-title">
        <div @click.outside="modalDeletePredikatOpen = false"
             class="bg-white rounded-2xl border border-stone-200 w-full max-w-md overflow-hidden flex flex-col my-auto">
            <div class="px-5 py-4 bg-rose-600 text-white flex items-center justify-between gap-3 shrink-0">
                <h3 id="modal-delete-predikat-title" class="text-sm font-bold text-white">Hapus Aturan Predikat</h3>
                <button type="button"
                        @click="modalDeletePredikatOpen = false"
                        aria-label="Tutup konfirmasi hapus predikat"
                        class="text-white/80 hover:text-white p-1 rounded-lg cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 space-y-4 text-xs">
                <p class="text-stone-700 leading-relaxed font-sans">
                    Aturan predikat <strong class="text-stone-900" x-text="predikatToDelete ? predikatToDelete.name : ''"></strong> (<span class="font-mono" x-text="predikatToDelete ? predikatToDelete.range_label : ''"></span>) akan dihapus dari acuan evaluasi.
                </p>
                <div class="pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                    <button type="button"
                            @click="modalDeletePredikatOpen = false"
                            class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl hover:bg-stone-50 font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sage">
                        Batal
                    </button>
                    <button type="button"
                            @click="deletePredikat()"
                            :disabled="isSavingPredikat"
                            :aria-busy="isSavingPredikat"
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold transition-colors flex items-center gap-1.5 disabled:opacity-60 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 focus-visible:ring-offset-1">
                        <span x-text="isSavingPredikat ? 'Menghapus...' : 'Ya, Hapus'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
