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
                    <a href="#instrumen" class="hover:text-sauran-brown transition">Indikator</a>
                    <a href="#komisi" class="hover:text-sauran-brown transition">Tim Penilai</a>
                    <a href="#bantuan" class="hover:text-sauran-brown transition">Bantuan</a>
                </div>

                <div class="hidden md:flex items-center">
                    @if(session()->has('kwarran') || session()->has('asesor'))
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('desk') }}" 
                               class="min-h-11 px-4 py-2 rounded-lg text-sm font-bold text-white bg-sauran-green hover:bg-sauran-green-dark transition-colors flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green">
                                <span>Dashboard</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        title="Keluar dari akun"
                                        class="min-h-11 text-xs font-bold text-sauran-orange hover:underline uppercase tracking-wider py-1.5 px-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-orange">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="min-h-11 px-4 py-2 rounded-md text-sm font-semibold text-white bg-sauran-brown-dark hover:bg-sauran-brown-hover transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-brown">
                            Masuk
                        </button>
                    @endif
                </div>

                <div class="flex items-center gap-2 lg:hidden">
                    @if(session()->has('kwarran') || session()->has('asesor'))
                        <a href="{{ route('desk') }}" 
                           class="px-3.5 py-2 rounded-lg text-xs font-bold text-white bg-sauran-green hover:bg-sauran-green-dark transition min-h-[44px] flex items-center cursor-pointer shadow-xs">
                            Dashboard
                        </a>
                    @else
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="px-4 py-2.5 rounded-lg text-xs font-bold text-white bg-sauran-brown hover:bg-sauran-brown-hover transition min-h-[44px] flex items-center cursor-pointer">
                            Masuk
                        </button>
                    @endif
                    <button type="button" 
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="w-11 h-11 rounded-lg text-slate-700 hover:bg-stone-100 flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-brown cursor-pointer"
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
                           class="w-full py-3 px-4 text-center rounded-lg text-sm font-bold text-white bg-sauran-green hover:bg-sauran-green-dark transition min-h-[44px] flex items-center justify-center shadow-xs">
                            Buka Dashboard Penilaian
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2.5 px-4 text-center rounded-lg text-xs font-bold text-sauran-orange hover:bg-orange-50 border border-orange-200 transition-colors min-h-11 flex items-center justify-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-orange">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <button type="button" 
                            @click="mobileMenuOpen = false; loginModalOpen = true"
                            class="w-full py-3 px-4 text-center rounded-lg text-sm font-bold text-white bg-sauran-brown hover:bg-sauran-brown-hover transition min-h-[44px] flex items-center justify-center cursor-pointer">
                        Masuk ke Sistem Penilaian
                    </button>
                @endif
            </div>
        </div>
    </nav>
