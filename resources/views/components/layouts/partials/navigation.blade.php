<nav class="sticky top-0 z-40 bg-[#4A2810] border-b border-[#361C0A] shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-18">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo_sauran.png') }}" 
                         alt="Logo Resmi SAURAN Kwarcab Bogor" 
                         class="h-10 sm:h-11 w-auto object-contain drop-shadow-sm">
                    <div>
                        <span class="block text-xl font-extrabold tracking-tight text-white leading-none group-hover:text-[#FFD8A8] transition-colors">SAURAN</span>
                        <span class="block text-xs text-[#E5D5BC] font-medium mt-1">Kwarcab Kabupaten Bogor</span>
                    </div>
                </a>

                <div class="hidden lg:flex items-center space-x-8 text-sm font-semibold text-[#F4EFE6]">
                    <a href="#instrumen" class="hover:text-[#FFD8A8] transition-colors py-1.5">Indikator</a>
                    <a href="#tutorial" class="hover:text-[#FFD8A8] transition-colors py-1.5">Tutorial</a>
                    <a href="#komisi" class="hover:text-[#FFD8A8] transition-colors py-1.5">Tim Penilai</a>
                    <a href="#bantuan" class="hover:text-[#FFD8A8] transition-colors py-1.5">Bantuan</a>
                </div>

                <div class="hidden md:flex items-center">
                    @if(session()->has('kwarran') || session()->has('asesor') || session()->has('admin'))
                        <div class="flex items-center gap-2.5">
                            <a href="{{ session()->has('admin') ? route('admin') : route('desk') }}" 
                               class="min-h-11 px-4 py-2 rounded-xl text-sm font-bold text-white bg-sauran-green hover:bg-sauran-green-dark transition-colors flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green shadow-xs">
                                <span>{{ session()->has('admin') ? 'Panel Admin' : 'Dashboard' }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        title="Keluar dari akun"
                                        class="min-h-11 text-xs font-bold text-[#FFB088] hover:text-white uppercase tracking-wider py-1.5 px-2.5 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-orange">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="min-h-11 px-5 py-2 rounded-xl text-sm font-bold text-white bg-[#065F46] hover:bg-[#044E39] border border-[#044E39]/40 shadow-xs hover:shadow transition-all cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#065F46]">
                            Masuk
                        </button>
                    @endif
                </div>

                <div class="flex items-center gap-2 lg:hidden">
                    @if(session()->has('kwarran') || session()->has('asesor') || session()->has('admin'))
                        <a href="{{ session()->has('admin') ? route('admin') : route('desk') }}" 
                           class="px-3.5 py-2 rounded-lg text-xs font-bold text-white bg-sauran-green hover:bg-sauran-green-dark transition min-h-[44px] flex items-center cursor-pointer shadow-xs">
                            {{ session()->has('admin') ? 'Admin' : 'Dashboard' }}
                        </a>
                    @else
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-[#065F46] hover:bg-[#044E39] border border-[#044E39]/40 transition min-h-[44px] flex items-center cursor-pointer shadow-xs">
                            Masuk
                        </button>
                    @endif
                    <button type="button" 
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="w-11 h-11 rounded-xl text-[#F4EFE6] hover:bg-[#3D210D] flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#B67A47] cursor-pointer"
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
             class="lg:hidden border-t border-[#361C0A] bg-[#3D210D] px-4 py-4 space-y-1.5 text-sm font-semibold text-[#F4EFE6]">
            <a href="#instrumen" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 rounded-lg text-[#F4EFE6] hover:bg-[#4A2810] transition min-h-[44px] flex items-center">Indikator Penilaian</a>
            <a href="#tutorial" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 rounded-lg text-[#F4EFE6] hover:bg-[#4A2810] transition min-h-[44px] flex items-center">Tutorial Penggunaan</a>
            <a href="#komisi" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 rounded-lg text-[#F4EFE6] hover:bg-[#4A2810] transition min-h-[44px] flex items-center">Tim Penilai (Komisi)</a>
            <a href="#bantuan" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 rounded-lg text-[#F4EFE6] hover:bg-[#4A2810] transition min-h-[44px] flex items-center">Bantuan & Narahubung</a>
            <div class="pt-2">
                @if(session()->has('kwarran') || session()->has('asesor') || session()->has('admin'))
                    <div class="space-y-2">
                        <div class="px-3.5 py-2 bg-[#4A2810] rounded-lg text-xs border border-[#5A3115]">
                            <span class="text-[#D8C7A5] font-medium">Masuk sebagai:</span>
                            <span class="font-bold text-white block truncate">
                                {{ session('kwarran.name') ?? session('asesor.name') ?? session('admin.name') ?? 'Akun Terautentikasi' }}
                            </span>
                        </div>
                        <a href="{{ session()->has('admin') ? route('admin') : route('desk') }}" 
                           class="w-full py-3 px-4 text-center rounded-xl text-sm font-bold text-white bg-sauran-green hover:bg-sauran-green-dark transition min-h-[44px] flex items-center justify-center shadow-xs">
                            {{ session()->has('admin') ? 'Buka Panel Admin' : 'Buka Dashboard Penilaian' }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2.5 px-4 text-center rounded-xl text-xs font-bold text-[#FFB088] hover:bg-[#4A2810] border border-[#7D381A] transition-colors min-h-11 flex items-center justify-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-orange">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <button type="button" 
                            @click="mobileMenuOpen = false; loginModalOpen = true"
                            class="w-full py-3 px-4 text-center rounded-xl text-sm font-bold text-white bg-[#065F46] hover:bg-[#044E39] border border-[#044E39]/40 transition min-h-[44px] flex items-center justify-center cursor-pointer shadow-xs">
                        Masuk ke Sistem Penilaian
                    </button>
                @endif
            </div>
        </div>
    </nav>
