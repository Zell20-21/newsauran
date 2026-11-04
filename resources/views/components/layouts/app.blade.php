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
          loginModalOpen: {{ (session('login_feedback') && !session('login_feedback')['success']) || $errors->any() ? 'true' : 'false' }},
          activeRole: '{{ session('login_feedback')['role'] ?? 'kwarran' }}',
          kwarranSearch: '',
          selectedKwarran: '{{ old('kwarran_id', '') }}',
          selectedKwarranName: '',
          kwarranDropdownOpen: false,
          mobileMenuOpen: false,
          showPassword: false,
          isSubmitting: false,
          kwarrans: @js($kwarranList ?? []),
          toastMessage: '{{ session('toast') ?? '' }}',
          showToast: {{ session('toast') ? 'true' : 'false' }},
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
      @open-asesor-login.window="activeRole = 'asesor'; loginModalOpen = true"
      @notify.window="notify($event.detail)"
      @keydown.escape.window="loginModalOpen = false; mobileMenuOpen = false; kwarranDropdownOpen = false">

    <nav class="sticky top-0 z-40 bg-white border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-18">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo_sauran.png') }}" 
                         alt="Logo Resmi SAURAN Kwarcab Bogor" 
                         class="h-10 sm:h-11 w-auto object-contain">
                    <div>
                        <span class="block text-xl font-extrabold tracking-tight text-slate-900 leading-none">SAURAN</span>
                        <span class="block text-xs text-stone-500 font-medium mt-1">Kwarcab Kabupaten Bogor</span>
                    </div>
                </a>

                <div class="hidden lg:flex items-center space-x-8 text-sm font-medium text-slate-700">
                    <a href="#instrumen" class="hover:text-[#61381E] transition">Indikator</a>
                    <a href="#komisi" class="hover:text-[#61381E] transition">Tim Penilai</a>
                    <a href="#bantuan" class="hover:text-[#61381E] transition">Bantuan</a>
                </div>

                <div class="hidden md:flex items-center">
                    @if(session()->has('kwarran') || session()->has('asesor'))
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('desk') }}" 
                               class="px-4 py-2 rounded-lg text-sm font-bold text-white bg-[#1E5631] hover:bg-[#164326] transition shadow-xs flex items-center gap-1.5 focus:outline-none focus:ring-2 focus:ring-[#1E5631] focus:ring-offset-2">
                                <span>Dashboard</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                            <a href="{{ route('logout') }}" 
                               title="Keluar dari akun"
                               class="text-xs font-bold text-[#EA580C] hover:text-[#C2410C] hover:underline uppercase tracking-wider py-1.5 px-2">
                                Logout
                            </a>
                        </div>
                    @else
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="px-4 py-2 rounded-md text-sm font-semibold text-white bg-[#382214] hover:bg-[#4D2C17] transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#61381E] focus:ring-offset-2">
                            Masuk
                        </button>
                    @endif
                </div>

                <div class="flex items-center gap-2 lg:hidden">
                    @if(session()->has('kwarran') || session()->has('asesor'))
                        <a href="{{ route('desk') }}" 
                           class="px-3.5 py-2 rounded-lg text-xs font-bold text-white bg-[#1E5631] hover:bg-[#164326] transition min-h-[44px] flex items-center cursor-pointer shadow-xs">
                            Dashboard
                        </a>
                    @else
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="px-4 py-2.5 rounded-lg text-xs font-bold text-white bg-[#61381E] hover:bg-[#4D2C17] transition min-h-[44px] flex items-center cursor-pointer">
                            Masuk
                        </button>
                    @endif
                    <button type="button" 
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="w-11 h-11 rounded-lg text-slate-700 hover:bg-stone-100 flex items-center justify-center transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#61381E] cursor-pointer min-h-[44px] min-w-[44px]"
                            aria-label="Buka menu navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="mobileMenuOpen" 
             x-cloak 
             class="lg:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-1.5 text-sm font-semibold">
            <a href="#instrumen" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 rounded-lg text-slate-700 hover:bg-stone-50 transition min-h-[44px] flex items-center">Indikator Penilaian</a>
            <a href="#komisi" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 rounded-lg text-slate-700 hover:bg-stone-50 transition min-h-[44px] flex items-center">Tim Penilai (Komisi)</a>
            <a href="#bantuan" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 rounded-lg text-slate-700 hover:bg-stone-50 transition min-h-[44px] flex items-center">Bantuan & Narahubung</a>
            <div class="pt-2">
                @if(session()->has('kwarran') || session()->has('asesor'))
                    <div class="space-y-2">
                        <div class="px-3.5 py-2 bg-stone-50 rounded-lg text-xs border border-stone-200">
                            <span class="text-stone-500 font-medium">Masuk sebagai:</span>
                            <span class="font-bold text-slate-800 block truncate">
                                {{ session('kwarran.name') ?? session('asesor.name') ?? 'Akun Terautentikasi' }}
                            </span>
                        </div>
                        <a href="{{ route('desk') }}" 
                           class="w-full py-3 px-4 text-center rounded-lg text-sm font-bold text-white bg-[#1E5631] hover:bg-[#164326] transition min-h-[44px] flex items-center justify-center shadow-xs">
                            Buka Dashboard Penilaian
                        </a>
                        <a href="{{ route('logout') }}" 
                           class="w-full py-2.5 px-4 text-center rounded-lg text-xs font-bold text-[#EA580C] hover:bg-orange-50 border border-orange-200 transition min-h-[44px] flex items-center justify-center">
                            Keluar (Logout)
                        </a>
                    </div>
                @else
                    <button type="button" 
                            @click="mobileMenuOpen = false; loginModalOpen = true"
                            class="w-full py-3 px-4 text-center rounded-lg text-sm font-bold text-white bg-[#61381E] hover:bg-[#4D2C17] transition min-h-[44px] flex items-center justify-center cursor-pointer">
                        Masuk ke Sistem Penilaian
                    </button>
                @endif
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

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
                        Sistem Analisis Unggulan Ranting adalah platform resmi Kwartir Cabang Gerakan Pramuka Kabupaten Bogor untuk mengevaluasi keaktifan dan capaian Kwartir Ranting secara objektif berdasarkan dokumen bukti kegiatan faktual.
                    </p>
                    <p class="text-xs text-emerald-300 font-medium">
                        Dikelola oleh Bidang Komunikasi, Media dan Teknologi Informasi (Kominfo) bersama Komisi Evaluasi Tergiat.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider">Navigasi Halaman</h4>
                    <ul class="space-y-1 text-xs text-stone-300">
                        <li><a href="#instrumen" class="inline-block py-1.5 hover:text-white transition">Indikator Penilaian</a></li>
                        <li><a href="#komisi" class="inline-block py-1.5 hover:text-white transition">Tim Penilai (Komisi)</a></li>
                        <li><a href="#bantuan" class="inline-block py-1.5 hover:text-white transition">Bantuan & Narahubung</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider">Alamat Sekretariat</h4>
                    <p class="text-xs text-stone-300 leading-relaxed">
                        Gedung Graha Pandu Kwarcab Kabupaten Bogor<br>
                        Jl. Bersih No. 1, Komplek Perkantoran Pemda, Cibinong, Kabupaten Bogor, Jawa Barat.
                    </p>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-stone-400 gap-2">
                <p>&copy; {{ date('Y') }} Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.</p>
                <p>Website Resmi Penilaian Ranting Tergiat (PH-2530)</p>
            </div>
        </div>
    </footer>

    {{-- Notifikasi Toast --}}
    <div x-show="showToast" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-3"
         class="fixed bottom-4 inset-x-4 sm:inset-x-auto sm:right-5 sm:bottom-5 z-50 sm:max-w-sm bg-slate-900 text-white text-xs font-semibold px-4 py-3 rounded-lg shadow-xl border border-slate-700 flex items-center gap-3">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span x-text="toastMessage"></span>
        <button type="button" @click="showToast = false" class="ml-auto text-slate-400 hover:text-white min-h-[44px] min-w-[44px] flex items-center justify-center -mr-2" aria-label="Tutup notifikasi">✕</button>
    </div>

    {{-- Modal Masuk Sistem --}}
    <div x-show="loginModalOpen" 
         x-cloak
         @keydown.escape.window="loginModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" 
         aria-modal="true"
         aria-labelledby="modal-title">
        
        <div x-show="loginModalOpen"
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="loginModalOpen = false"
             class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs transition-opacity"></div>

        <div class="min-h-full flex items-center justify-center p-3 sm:p-4">
            <div x-show="loginModalOpen"
                 x-transition:enter="transition-all ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition-all ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl border border-stone-200/90 max-w-md w-full z-10 max-h-[92dvh] flex flex-col ring-1 ring-black/5">
                
                <div class="p-5 sm:p-6 pb-0 flex items-start justify-between gap-3 shrink-0">
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight leading-snug" id="modal-title">Masuk ke Sistem SAURAN</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Pilih peran Anda untuk masuk ke sistem penilaian</p>
                    </div>
                    <button type="button" 
                            @click="loginModalOpen = false"
                            class="w-9 h-9 rounded-full text-stone-400 hover:text-stone-700 hover:bg-stone-100 flex items-center justify-center transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1E5631] cursor-pointer shrink-0 min-h-[36px] min-w-[36px]"
                            aria-label="Tutup jendela">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="px-5 sm:px-6 pt-4 pb-1 shrink-0">
                    <div class="grid grid-cols-2 gap-1.5 bg-stone-100/90 p-1.5 rounded-xl border border-stone-200/70">
                        <button type="button"
                                @click="activeRole = 'kwarran'"
                                :class="activeRole === 'kwarran' 
                                    ? 'bg-white text-[#1E5631] shadow-xs font-bold border border-stone-200/80' 
                                    : 'text-stone-600 hover:text-stone-900 font-medium'"
                                class="py-2.5 px-3 rounded-lg text-xs sm:text-sm text-center transition-all cursor-pointer min-h-[44px] flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1E5631]">
                            Pengurus Ranting
                        </button>
                        <button type="button"
                                @click="activeRole = 'asesor'"
                                :class="activeRole === 'asesor' 
                                    ? 'bg-white text-[#784421] shadow-xs font-bold border border-stone-200/80' 
                                    : 'text-stone-600 hover:text-stone-900 font-medium'"
                                class="py-2.5 px-3 rounded-lg text-xs sm:text-sm text-center transition-all cursor-pointer min-h-[44px] flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#784421]">
                            Tim Penilai (Asesor)
                        </button>
                    </div>
                </div>

                <div class="p-5 sm:p-6 pt-3 overflow-y-auto flex-1">
                    @if(session('login_feedback'))
                        <div class="mb-4 p-3.5 rounded-xl text-xs sm:text-sm {{ session('login_feedback')['success'] ? 'bg-emerald-50 border border-emerald-200 text-emerald-900' : 'bg-red-50 border border-red-200 text-red-900' }} flex items-start gap-2.5">
                            <svg class="w-4 h-4 {{ session('login_feedback')['success'] ? 'text-emerald-600' : 'text-red-600' }} shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div>
                                <strong class="font-bold">{{ session('login_feedback')['success'] ? 'Berhasil:' : 'Gagal Masuk:' }}</strong> {{ session('login_feedback')['message'] }}
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 p-3.5 rounded-xl text-xs sm:text-sm bg-red-50 border border-red-200 text-red-900 flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div>
                                <strong class="font-bold">Periksa input Anda:</strong>
                                <ul class="list-disc pl-4 mt-1 space-y-0.5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" @submit="isSubmitting = true" class="space-y-4">
                        @csrf
                        <input type="hidden" name="role" :value="activeRole">

                        {{-- Form Pengurus Ranting --}}
                        <div x-show="activeRole === 'kwarran'" class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Kwartir Ranting
                                </label>
                                
                                <div class="relative">
                                    <input type="hidden" name="kwarran_id" :value="selectedKwarran" required>
                                    <button type="button" 
                                            @click="kwarranDropdownOpen = !kwarranDropdownOpen"
                                            class="w-full flex items-center justify-between pl-3 pr-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/50 text-left text-sm text-slate-800 hover:border-stone-300 hover:bg-white focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1E5631]/20 focus:border-[#1E5631] transition-all min-h-[44px]">
                                        <div class="flex items-center gap-2.5 truncate">
                                            <svg class="w-4 h-4 text-stone-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <span x-text="selectedKwarranName || 'Pilih Kwartir Ranting...'" 
                                                  :class="!selectedKwarran ? 'text-stone-400' : 'text-slate-900 font-semibold'"
                                                  class="truncate">Pilih Kwartir Ranting...</span>
                                        </div>
                                        <svg class="w-4 h-4 text-stone-400 shrink-0 transition-transform duration-200"
                                             :class="kwarranDropdownOpen ? 'rotate-180 text-[#1E5631]' : ''"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>

                                    <div x-show="kwarranDropdownOpen" 
                                         x-cloak
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="opacity-0 scale-95"
                                         x-transition:enter-end="opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="opacity-100 scale-100"
                                         x-transition:leave-end="opacity-0 scale-95"
                                         @click.away="kwarranDropdownOpen = false"
                                         class="absolute left-0 right-0 top-full mt-1.5 bg-white rounded-xl shadow-xl border border-stone-200 z-50 p-2">
                                        <div class="relative mb-2">
                                            <input type="text" 
                                                   x-model="kwarranSearch"
                                                   placeholder="Cari nama ranting atau kecamatan..." 
                                                   class="w-full pl-8 pr-3 py-2 text-xs rounded-lg border border-stone-200 bg-stone-50/50 focus:bg-white focus:outline-none focus:border-[#1E5631] focus:ring-1 focus:ring-[#1E5631] min-h-[40px]">
                                            <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                        </div>
                                        <ul class="max-h-48 overflow-y-auto divide-y divide-stone-50 text-xs">
                                            <template x-for="item in filteredKwarrans" :key="item.id">
                                                <li>
                                                    <button type="button" 
                                                            @click="selectKwarran(item)"
                                                            class="w-full text-left px-3 py-2.5 hover:bg-emerald-50/70 hover:text-[#1E5631] rounded-lg transition flex items-center justify-between focus:outline-none focus:bg-emerald-100 min-h-[40px] group">
                                                        <div>
                                                            <span class="font-medium text-slate-800 group-hover:text-[#1E5631]" x-text="item.name"></span>
                                                            <span class="text-[10px] text-stone-400 block sm:inline sm:ml-1.5" x-text="item.zone_label || ''"></span>
                                                        </div>
                                                        <svg x-show="selectedKwarran === item.id" class="w-4 h-4 text-[#1E5631] shrink-0 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </button>
                                                </li>
                                            </template>
                                            <li x-show="filteredKwarrans.length === 0" class="px-3 py-3 text-center text-stone-400">
                                                Ranting tidak ditemukan
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <p class="text-[11px] text-stone-500 mt-1">Pilih kwartir ranting tempat Anda bertugas.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Kode PIN Ranting
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                        </svg>
                                    </div>
                                    <input :type="showPassword ? 'text' : 'password'" 
                                           name="passcode" 
                                           required
                                           placeholder="Masukkan kode PIN yang diberikan Kwarcab" 
                                           class="w-full pl-10 pr-11 py-2.5 rounded-xl border border-stone-200 bg-stone-50/50 text-slate-900 placeholder:text-stone-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1E5631]/20 focus:border-[#1E5631] transition-all min-h-[44px] font-mono tracking-wider placeholder:font-sans placeholder:tracking-normal">
                                    <button type="button" 
                                            @click="showPassword = !showPassword"
                                            class="absolute right-0 top-0 bottom-0 px-3 text-stone-400 hover:text-stone-700 focus:outline-none min-h-[44px] min-w-[44px] flex items-center justify-center transition"
                                            :aria-label="showPassword ? 'Sembunyikan kode PIN' : 'Tampilkan kode PIN'">
                                        <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Form Tim Penilai / Asesor --}}
                        <div x-show="activeRole === 'asesor'" x-cloak class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Nama Pengguna (Username) Asesor
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           name="username" 
                                           placeholder="Masukkan nama pengguna resmi" 
                                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/50 text-slate-900 placeholder:text-stone-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#784421]/20 focus:border-[#784421] transition-all min-h-[44px]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Kata Sandi (Password)
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </div>
                                    <input :type="showPassword ? 'text' : 'password'" 
                                           name="password" 
                                           placeholder="Masukkan kata sandi akun asesor" 
                                           class="w-full pl-10 pr-11 py-2.5 rounded-xl border border-stone-200 bg-stone-50/50 text-slate-900 placeholder:text-stone-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#784421]/20 focus:border-[#784421] transition-all min-h-[44px]">
                                    <button type="button" 
                                            @click="showPassword = !showPassword"
                                            class="absolute right-0 top-0 bottom-0 px-3 text-stone-400 hover:text-stone-700 focus:outline-none min-h-[44px] min-w-[44px] flex items-center justify-center transition"
                                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                                        <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" 
                                    :disabled="isSubmitting"
                                    :class="activeRole === 'kwarran' 
                                        ? 'bg-[#1E5631] hover:bg-[#164326] active:scale-[0.99] focus:ring-[#1E5631]/25' 
                                        : 'bg-[#784421] hover:bg-[#61381E] active:scale-[0.99] focus:ring-[#784421]/25'"
                                    class="w-full py-3 px-4 rounded-xl text-white font-bold text-sm shadow-sm hover:shadow transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed focus:outline-none focus:ring-4 min-h-[44px]">
                                <svg x-show="isSubmitting" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span x-text="isSubmitting ? 'Sedang Memeriksa...' : 'Masuk Sekarang'"></span>
                                <svg x-show="!isSubmitting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>