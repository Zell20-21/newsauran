<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SAURAN · Kwartir Cabang Gerakan Pramuka Kabupaten Bogor' }}</title>
    
    <meta name="description" content="SAURAN (Sistem Analisis Unggulan Ranting) - Website resmi evaluasi dan penilaian Kwartir Ranting Tergiat Gerakan Pramuka Kwarcab Kabupaten Bogor.">
    <link rel="shortcut icon" href="{{ asset('images/logo_sauran.png') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#FAF8F5] text-slate-800 font-sans antialiased selection:bg-[#1E5631] selection:text-white"
      x-data="{
          loginModalOpen: false,
          activeRole: 'kwarran',
          kwarranSearch: '',
          selectedKwarran: '',
          selectedKwarranName: '',
          kwarranDropdownOpen: false,
          mobileMenuOpen: false,
          showPassword: false,
          isSubmitting: false,
          kwarrans: @js($kwarranList ?? []),
          toastMessage: '',
          showToast: false,
          toastTimeout: null,
          notify(msg) {
              this.toastMessage = msg;
              this.showToast = true;
              clearTimeout(this.toastTimeout);
              this.toastTimeout = setTimeout(() => { this.showToast = false; }, 3200);
          },
          openLoginWithKwarran(k) {
              this.activeRole = 'kwarran';
              this.selectedKwarran = k.id;
              this.selectedKwarranName = k.name;
              this.kwarranDropdownOpen = false;
              this.loginModalOpen = true;
              this.notify('Kwarran ' + k.name.replace('Kwarran ', '') + ' dipilih');
          },
          get filteredKwarrans() {
              if (!this.kwarranSearch.trim()) return this.kwarrans;
              const q = this.kwarranSearch.toLowerCase();
              return this.kwarrans.filter(k => k.name.toLowerCase().includes(q) || k.district.toLowerCase().includes(q));
          },
          selectKwarran(k) {
              this.selectedKwarran = k.id;
              this.selectedKwarranName = k.name;
              this.kwarranDropdownOpen = false;
          }
      }"
      @open-login.window="openLoginWithKwarran($event.detail)"
      @notify.window="notify($event.detail)"
      @keydown.escape.window="loginModalOpen = false; mobileMenuOpen = false; kwarranDropdownOpen = false">

    <!-- Bar Pengenal Resmi: Coklat Pramuka & Hijau Kwarcab (50:50) -->
    <header class="bg-[#382214] text-stone-200 text-xs border-b border-[#2C190D]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-2 text-center sm:text-left">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#1E5631] border border-emerald-300"></span>
                <span class="font-semibold text-stone-100 tracking-wide">Kwartir Cabang Gerakan Pramuka Kabupaten Bogor</span>
                <span class="text-stone-400 hidden sm:inline">|</span>
                <span class="text-[#D8B48D] hidden sm:inline font-medium">Program Hebat 2030 (PH-2530)</span>
            </div>
            <div class="flex items-center gap-4 text-stone-300 text-[11px]">
                <span class="inline-flex items-center gap-1.5 font-medium text-emerald-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Sesi Penilaian {{ date('Y') }}: Aktif
                </span>
                <span class="text-stone-500">•</span>
                <a href="#bantuan" class="text-stone-300 hover:text-white hover:underline">Bantuan & Narahubung</a>
            </div>
        </div>
    </header>

    <!-- Navigasi Utama -->
    <nav class="sticky top-0 z-40 bg-white border-b border-stone-200 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Identitas Logo SAURAN -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo_sauran.png') }}" 
                         alt="Logo Resmi SAURAN Kwarcab Bogor" 
                         class="h-11 sm:h-12 w-auto object-contain transition-transform group-hover:scale-105">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-2xl font-black tracking-tight text-slate-900">SAURAN</span>
                            <span class="text-[11px] font-bold bg-[#F5EDE4] text-[#61381E] px-2 py-0.5 rounded border border-[#DECFC2]">Bogor</span>
                        </div>
                        <p class="text-xs text-slate-500 font-medium">Sistem Analisis Unggulan Ranting</p>
                    </div>
                </a>

                <!-- Menu Navigasi Desktop -->
                <div class="hidden lg:flex items-center space-x-1 text-sm font-semibold text-slate-700">
                    <a href="#tentang" class="px-3 py-2 rounded-md hover:text-[#61381E] hover:bg-stone-50 transition">Tentang</a>
                    <a href="#alur" class="px-3 py-2 rounded-md hover:text-[#61381E] hover:bg-stone-50 transition">Tahapan</a>
                    <a href="#simulasi" class="px-3 py-2 rounded-md hover:text-[#1E5631] text-[#1E5631] bg-emerald-50/70 border border-emerald-200/60 font-bold transition flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <span>Simulasi Skor</span>
                    </a>
                    <a href="#instrumen" class="px-3 py-2 rounded-md hover:text-[#61381E] hover:bg-stone-50 transition">116 Indikator</a>
                    <a href="#komisi" class="px-3 py-2 rounded-md hover:text-[#61381E] hover:bg-stone-50 transition">Tim Penilai</a>
                    <a href="#bantuan" class="px-3 py-2 rounded-md hover:text-[#61381E] hover:bg-stone-50 transition">Tanya Jawab</a>
                </div>

                <!-- Tombol Masuk Modal Desktop: Coklat Pramuka Tegas -->
                <div class="hidden md:flex items-center gap-2">
                    <button type="button" 
                            @click="loginModalOpen = true"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-bold text-white bg-[#61381E] hover:bg-[#4D2C17] border border-[#422513] shadow-xs transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#61381E] focus:ring-offset-2">
                        <svg class="w-4 h-4 text-[#D8B48D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>Masuk ke Sistem</span>
                    </button>
                </div>

                <!-- Tombol Menu Mobile -->
                <div class="flex items-center gap-2 lg:hidden">
                    <button type="button" 
                            @click="loginModalOpen = true"
                            class="px-3 py-1.5 rounded-md text-xs font-bold text-white bg-[#61381E]">
                        Masuk
                    </button>
                    <button type="button" 
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="p-2 rounded-md text-slate-700 hover:bg-stone-100 focus:outline-none focus:ring-2 focus:ring-[#61381E]"
                            aria-label="Buka menu navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Mobile Dropdown -->
        <div x-show="mobileMenuOpen" 
             x-cloak 
             class="lg:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-2 text-sm font-semibold">
            <a href="#tentang" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-slate-700 hover:bg-stone-50">Tentang SAURAN</a>
            <a href="#alur" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-slate-700 hover:bg-stone-50">Tahapan Penilaian</a>
            <a href="#simulasi" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-emerald-800 bg-emerald-50 font-bold">Simulasi Skor Mandiri</a>
            <a href="#instrumen" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-slate-700 hover:bg-stone-50">116 Indikator Penilaian</a>
            <a href="#komisi" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-slate-700 hover:bg-stone-50">Tim Penilai (Komisi)</a>
            <a href="#bantuan" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-slate-700 hover:bg-stone-50">Tanya Jawab & Bantuan</a>
            <div class="pt-2">
                <button type="button" 
                        @click="mobileMenuOpen = false; loginModalOpen = true"
                        class="w-full py-2.5 px-4 text-center rounded-lg text-sm font-bold text-white bg-[#61381E]">
                    Masuk ke Sistem Penilaian
                </button>
            </div>
        </div>
    </nav>

    <!-- Isi Halaman Utama -->
    <main>
        {{ $slot }}
    </main>

    <!-- Bagian Footer Resmi: Coklat Pramuka Hangat & Bersih -->
    <footer class="bg-[#2D1A0F] text-stone-300 pt-12 pb-10 border-t border-[#3E2415]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-stone-800">
                <div class="md:col-span-6 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo_sauran.png') }}" 
                             alt="Logo SAURAN Kwarcab Bogor" 
                             class="h-12 w-auto object-contain">
                        <div>
                            <span class="text-xl font-bold text-white block">SAURAN Kabupaten Bogor</span>
                            <span class="text-xs text-[#D8B48D] font-medium">Sistem Analisis Unggulan Ranting (PH-2530)</span>
                        </div>
                    </div>
                    <p class="text-xs sm:text-sm text-stone-300 leading-relaxed max-w-md">
                        Sistem Analisis Unggulan Ranting adalah platform resmi Kwartir Cabang Gerakan Pramuka Kabupaten Bogor untuk mengevaluasi keaktifan dan capaian 40 Kwartir Ranting secara objektif berdasarkan dokumen bukti kegiatan faktual.
                    </p>
                    <p class="text-xs text-emerald-300 font-medium">
                        Dikelola oleh Bidang Komunikasi, Media dan Teknologi Informasi (Kominfo) bersama Komisi Evaluasi Tergiat.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider">Navigasi Utama</h4>
                    <ul class="space-y-1.5 text-xs text-stone-300">
                        <li><a href="#tentang" class="hover:text-white transition">Tentang SAURAN</a></li>
                        <li><a href="#alur" class="hover:text-white transition">Tahapan & Jadwal</a></li>
                        <li><a href="#simulasi" class="hover:text-white transition">Kalkulator & Simulasi Skor</a></li>
                        <li><a href="#instrumen" class="hover:text-white transition">116 Indikator Penilaian</a></li>
                        <li><a href="#komisi" class="hover:text-white transition">Tim Penilai (Komisi)</a></li>
                        <li><a href="#bantuan" class="hover:text-white transition">Tanya Jawab & Narahubung</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider">Alamat Sekretariat</h4>
                    <p class="text-xs text-stone-300 leading-relaxed">
                        Gedung Graha Pandu Kwarcab Kabupaten Bogor<br>
                        Jl. Bersih No. 1, Komplek Perkantoran Pemda, Cibinong, Kabupaten Bogor, Jawa Barat.
                    </p>
                    <div class="pt-3">
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="px-4 py-2 rounded-lg text-xs font-bold text-slate-900 bg-[#D8B48D] hover:bg-[#c9a37a] transition shadow-xs focus:outline-none focus:ring-2 focus:ring-[#D8B48D]">
                            Masuk ke Akun Ranting
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-stone-400 gap-2">
                <p>&copy; {{ date('Y') }} Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.</p>
                <p>Website Resmi Penilaian Ranting Tergiat (PH-2530)</p>
            </div>
        </div>
    </footer>

    <!-- ========================================================================= -->
    <!-- NOTIFIKASI TOAST MELAYANG -->
    <!-- ========================================================================= -->
    <div x-show="showToast" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-3"
         class="fixed bottom-5 right-5 z-50 max-w-sm bg-slate-900 text-white text-xs font-semibold px-4 py-3 rounded-lg shadow-xl border border-slate-700 flex items-center gap-3">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span x-text="toastMessage"></span>
        <button type="button" @click="showToast = false" class="ml-auto text-slate-400 hover:text-white">✕</button>
    </div>

    <!-- ========================================================================= -->
    <!-- POP-UP MODAL MASUK KE SISTEM (ROLE SWITCH: PENGURUS RANTING / ASESOR) -->
    <!-- ========================================================================= -->
    <div x-show="loginModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" 
         aria-modal="true"
         aria-labelledby="modal-title">
        
        <!-- Latar Belakang Gelap -->
        <div x-show="loginModalOpen"
             @click="loginModalOpen = false"
             class="fixed inset-0 bg-slate-900/60 transition-opacity"></div>

        <!-- Kotak Dialog Modal -->
        <div class="min-h-full flex items-center justify-center p-4">
            <div x-show="loginModalOpen"
                 class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl border border-stone-200 max-w-lg w-full z-10">
                
                <!-- Header Modal: Coklat Pramuka & Logo Resmi -->
                <div class="bg-[#382214] px-6 py-5 text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo_sauran.png') }}" alt="Logo SAURAN" class="h-10 w-auto">
                            <div>
                                <h3 class="text-lg font-bold" id="modal-title">Masuk ke Sistem SAURAN</h3>
                                <p class="text-xs text-stone-300 mt-0.5">Pilih peran Anda untuk masuk ke sistem penilaian</p>
                            </div>
                        </div>
                        <button type="button" 
                                @click="loginModalOpen = false"
                                class="p-1.5 rounded-md text-stone-300 hover:text-white hover:bg-white/10 transition focus:outline-none focus:ring-2 focus:ring-white"
                                aria-label="Tutup jendela">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Tombol Pilihan Peran: Hijau Kwarcab vs Coklat Pramuka (50:50) -->
                    <div class="mt-4 grid grid-cols-2 gap-2 bg-[#25150C] p-1 rounded-lg">
                        <button type="button"
                                @click="activeRole = 'kwarran'"
                                :class="activeRole === 'kwarran' ? 'bg-[#1E5631] text-white font-bold shadow-sm' : 'text-stone-300 hover:text-white font-medium'"
                                class="py-2 px-3 rounded-md text-xs sm:text-sm text-center transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-400">
                            Pengurus Ranting
                        </button>
                        <button type="button"
                                @click="activeRole = 'asesor'"
                                :class="activeRole === 'asesor' ? 'bg-[#784421] text-white font-bold shadow-sm' : 'text-stone-300 hover:text-white font-medium'"
                                class="py-2 px-3 rounded-md text-xs sm:text-sm text-center transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-400">
                            Tim Penilai (Asesor)
                        </button>
                    </div>
                </div>

                <!-- Isi Formulir -->
                <div class="p-6">
                    @if(session('login_feedback'))
                        <div class="mb-5 p-3.5 rounded-lg text-xs sm:text-sm bg-amber-50 border border-amber-200 text-amber-900">
                            <strong>Perhatian:</strong> {{ session('login_feedback')['message'] }}
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" @submit="isSubmitting = true">
                        @csrf
                        <input type="hidden" name="role" :value="activeRole">

                        <!-- FORM 1: PENGURUS KWARTIR RANTING -->
                        <div x-show="activeRole === 'kwarran'" class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                    Pilih Nama Kwartir Ranting
                                </label>
                                
                                <!-- Dropdown Pemilih Ranting -->
                                <div class="relative">
                                    <input type="hidden" name="kwarran_id" :value="selectedKwarran" required>
                                    <button type="button" 
                                            @click="kwarranDropdownOpen = !kwarranDropdownOpen"
                                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white text-left text-sm text-slate-800 hover:border-stone-400 focus:outline-none focus:ring-2 focus:ring-[#1E5631]">
                                        <span x-text="selectedKwarranName || '-- Klik untuk memilih kecamatan ranting --'" 
                                              :class="!selectedKwarran ? 'text-slate-400' : 'text-slate-900 font-semibold'"></span>
                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>

                                    <!-- Daftar Pilihan Dropdown -->
                                    <div x-show="kwarranDropdownOpen" 
                                         x-cloak
                                         @click.away="kwarranDropdownOpen = false"
                                         class="absolute left-0 right-0 top-full mt-1.5 bg-white rounded-lg shadow-lg border border-stone-200 z-50 p-2">
                                        <input type="text" 
                                               x-model="kwarranSearch"
                                               placeholder="Ketik nama ranting (misal: Cibinong, Ciawi)..." 
                                               class="w-full px-3 py-2 text-xs rounded border border-stone-300 mb-2 focus:outline-none focus:border-[#1E5631]">
                                        <ul class="max-h-48 overflow-y-auto divide-y divide-stone-100 text-xs">
                                            <template x-for="item in filteredKwarrans" :key="item.id">
                                                <li>
                                                    <button type="button" 
                                                            @click="selectKwarran(item)"
                                                            class="w-full text-left px-3 py-2 hover:bg-emerald-50 hover:text-[#1E5631] rounded transition flex items-center justify-between focus:outline-none focus:bg-emerald-100">
                                                        <div>
                                                            <span class="font-medium" x-text="item.name"></span>
                                                            <span class="text-[10px] text-slate-400 ml-1.5" x-text="item.zone_label || ''"></span>
                                                        </div>
                                                        <span x-show="selectedKwarran === item.id" class="text-[#1E5631] font-bold">✓ Terpilih</span>
                                                    </button>
                                                </li>
                                            </template>
                                            <li x-show="filteredKwarrans.length === 0" class="px-3 py-3 text-center text-slate-400">
                                                Ranting tidak ditemukan
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1">Pilih kwartir ranting tempat Anda bertugas.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                    Kode PIN Ranting
                                </label>
                                <div class="relative">
                                    <input :type="showPassword ? 'text' : 'password'" 
                                           name="passcode" 
                                           required
                                           placeholder="Masukkan kode PIN yang diberikan Kwarcab" 
                                           class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#1E5631] pr-12">
                                    <button type="button" 
                                            @click="showPassword = !showPassword"
                                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-700 p-1 text-xs font-semibold focus:outline-none">
                                        <span x-text="showPassword ? 'Tutup' : 'Buka'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- FORM 2: TIM PENILAI / ASESOR -->
                        <div x-show="activeRole === 'asesor'" x-cloak class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                    Nama Pengguna (Username) Asesor
                                </label>
                                <input type="text" 
                                       name="username" 
                                       placeholder="Masukkan nama pengguna resmi" 
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#784421]">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                    Kata Sandi (Password)
                                </label>
                                <div class="relative">
                                    <input :type="showPassword ? 'text' : 'password'" 
                                           name="password" 
                                           placeholder="Masukkan kata sandi akun asesor" 
                                           class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#784421] pr-12">
                                    <button type="button" 
                                            @click="showPassword = !showPassword"
                                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-700 p-1 text-xs font-semibold focus:outline-none">
                                        <span x-text="showPassword ? 'Tutup' : 'Buka'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="pt-5">
                            <button type="submit" 
                                    :disabled="isSubmitting"
                                    :class="activeRole === 'kwarran' ? 'bg-[#1E5631] hover:bg-[#153e23]' : 'bg-[#784421] hover:bg-[#61381E]'"
                                    class="w-full py-3 px-4 rounded-lg text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60 focus:outline-none focus:ring-2 focus:ring-offset-2">
                                <span x-text="isSubmitting ? 'Sedang Memeriksa...' : 'Masuk Sekarang'"></span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Footer Modal -->
                <div class="bg-stone-50 px-6 py-3 border-t border-stone-200 text-xs text-slate-500 flex justify-between items-center">
                    <span>Lupa PIN ranting?</span>
                    <a href="#bantuan" @click="loginModalOpen = false" class="text-[#61381E] font-bold hover:underline">
                        Lihat Kontak Bantuan
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>