<nav class="sticky top-0 z-40 bg-gradient-to-r from-[#6b967a] via-sage to-[#4a6d56] border-b border-taupe/40 shadow-md"
     x-data="{
         activeSection: '',
         clickLockUntil: 0,
         sectionIds: ['instrumen', 'tutorial', 'komisi', 'bantuan'],
         init() {
             const hash = window.location.hash.replace('#', '');
             if (this.sectionIds.includes(hash)) {
                 this.activeSection = hash;
             }
             this.syncActiveSection();
             window.addEventListener('scroll', () => this.onScroll(), { passive: true });
             window.addEventListener('hashchange', () => {
                 const next = window.location.hash.replace('#', '');
                 if (this.sectionIds.includes(next)) {
                     this.selectSection(next);
                 }
             });
         },
         selectSection(id) {
             this.activeSection = id;
             this.clickLockUntil = Date.now() + 700;
         },
         navigateTo(id) {
             this.selectSection(id);
             this.mobileMenuOpen = false;
             this.$nextTick(() => {
                 const el = document.getElementById(id);
                 if (el) {
                     el.scrollIntoView({ behavior: 'smooth' });
                     try {
                         history.pushState(null, '', '#' + id);
                     } catch (e) {}
                 }
             });
         },
         onScroll() {
             if (Date.now() < this.clickLockUntil) return;
             this.syncActiveSection();
         },
         syncActiveSection() {
             const probeY = window.scrollY + 140;
             const heroEl = document.getElementById('tentang');
             if (heroEl && probeY < heroEl.offsetTop + heroEl.offsetHeight - 80) {
                 this.activeSection = '';
                 return;
             }
             let matched = '';
             for (const id of this.sectionIds) {
                 const el = document.getElementById(id);
                 if (!el) continue;
                 if (probeY >= el.offsetTop - 40) {
                     matched = id;
                 }
             }
             if (matched) {
                 this.activeSection = matched;
             }
         }
     }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-18">
                <a href="{{ route('home') }}" @click="activeSection = ''" class="flex items-center gap-3 group min-w-0">
                    <div class="h-10 w-10 sm:h-11 sm:w-11 rounded-full bg-white p-1 flex items-center justify-center shrink-0 shadow-xs">
                        <img src="{{ asset('images/logo_sauran.png') }}" 
                             alt="Logo Resmi SAURAN Kwarcab Bogor" 
                             class="h-full w-full object-contain">
                    </div>
                    <div class="min-w-0">
                        <span class="block text-lg sm:text-xl font-extrabold tracking-tight text-white leading-none group-hover:text-sand transition-colors">SAURAN</span>
                        <span class="block text-xs text-alabaster font-medium mt-1 truncate">Kwarcab Kabupaten Bogor</span>
                    </div>
                </a>

                <div class="hidden lg:flex items-center space-x-8 text-sm font-semibold">
                    <a href="#instrumen"
                       @click="selectSection('instrumen')"
                       :aria-current="activeSection === 'instrumen' ? 'page' : false"
                       :class="activeSection === 'instrumen'
                           ? 'text-mint-active font-extrabold underline decoration-2 underline-offset-8'
                           : 'text-sand hover:text-mint-active'"
                       class="transition-colors py-1.5">Indikator</a>
                    <a href="#tutorial"
                       @click="selectSection('tutorial')"
                       :aria-current="activeSection === 'tutorial' ? 'page' : false"
                       :class="activeSection === 'tutorial'
                           ? 'text-mint-active font-extrabold underline decoration-2 underline-offset-8'
                           : 'text-sand hover:text-mint-active'"
                       class="transition-colors py-1.5">Tutorial</a>
                    <a href="#komisi"
                       @click="selectSection('komisi')"
                       :aria-current="activeSection === 'komisi' ? 'page' : false"
                       :class="activeSection === 'komisi'
                           ? 'text-mint-active font-extrabold underline decoration-2 underline-offset-8'
                           : 'text-sand hover:text-mint-active'"
                       class="transition-colors py-1.5">Tim Penilai</a>
                    <a href="#bantuan"
                       @click="selectSection('bantuan')"
                       :aria-current="activeSection === 'bantuan' ? 'page' : false"
                       :class="activeSection === 'bantuan'
                           ? 'text-mint-active font-extrabold underline decoration-2 underline-offset-8'
                           : 'text-sand hover:text-mint-active'"
                       class="transition-colors py-1.5">Bantuan</a>
                </div>

                <div class="hidden lg:flex items-center">
                    @if(session()->has('kwarran') || session()->has('asesor') || session()->has('admin'))
                        <div class="flex items-center gap-2.5">
                            <a href="{{ session()->has('admin') ? route('admin') : route('desk') }}" 
                               class="min-h-11 px-4 py-2 rounded-xl text-sm font-bold text-stone-900 bg-sand hover:bg-alabaster border border-taupe transition-colors flex items-center gap-1.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white shadow-xs">
                                <span>{{ session()->has('admin') ? 'Panel Admin' : 'Dashboard' }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        title="Keluar dari akun"
                                        class="min-h-11 text-xs font-bold text-alabaster hover:text-white uppercase tracking-wider py-1.5 px-2.5 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="min-h-11 px-5 py-2 rounded-xl text-sm font-bold text-stone-900 bg-sand hover:bg-alabaster border border-taupe shadow-xs hover:shadow transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            Masuk
                        </button>
                    @endif
                </div>

                <div class="flex items-center gap-2 lg:hidden">
                    @if(session()->has('kwarran') || session()->has('asesor') || session()->has('admin'))
                        <a href="{{ session()->has('admin') ? route('admin') : route('desk') }}" 
                           class="px-3.5 py-2 rounded-lg text-xs font-bold text-stone-900 bg-sand hover:bg-alabaster transition min-h-[44px] flex items-center cursor-pointer shadow-xs">
                            {{ session()->has('admin') ? 'Admin' : 'Dashboard' }}
                        </a>
                    @else
                        <button type="button" 
                                @click="loginModalOpen = true"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold text-stone-900 bg-sand hover:bg-alabaster border border-taupe transition min-h-[44px] flex items-center cursor-pointer shadow-xs">
                            Masuk
                        </button>
                    @endif
                    <button type="button" 
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="w-11 h-11 rounded-xl text-alabaster hover:bg-black/15 flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white cursor-pointer"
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
             class="lg:hidden border-t border-white/20 bg-sage px-4 py-4 space-y-1.5 text-sm font-semibold text-sand">
            <a href="#instrumen"
               @click.prevent="navigateTo('instrumen')"
               :class="activeSection === 'instrumen' ? 'bg-white/15 text-mint-active font-extrabold border-l-4 border-mint-active' : 'text-sand hover:bg-white/15 hover:text-mint-active border-l-4 border-transparent'"
               class="px-3.5 py-2.5 rounded-lg transition-colors min-h-[44px] flex items-center">Indikator Penilaian</a>
            <a href="#tutorial"
               @click.prevent="navigateTo('tutorial')"
               :class="activeSection === 'tutorial' ? 'bg-white/15 text-mint-active font-extrabold border-l-4 border-mint-active' : 'text-sand hover:bg-white/15 hover:text-mint-active border-l-4 border-transparent'"
               class="px-3.5 py-2.5 rounded-lg transition-colors min-h-[44px] flex items-center">Tutorial Penggunaan</a>
            <a href="#komisi"
               @click.prevent="navigateTo('komisi')"
               :class="activeSection === 'komisi' ? 'bg-white/15 text-mint-active font-extrabold border-l-4 border-mint-active' : 'text-sand hover:bg-white/15 hover:text-mint-active border-l-4 border-transparent'"
               class="px-3.5 py-2.5 rounded-lg transition-colors min-h-[44px] flex items-center">Tim Penilai (Komisi)</a>
            <a href="#bantuan"
               @click.prevent="navigateTo('bantuan')"
               :class="activeSection === 'bantuan' ? 'bg-white/15 text-mint-active font-extrabold border-l-4 border-mint-active' : 'text-sand hover:bg-white/15 hover:text-mint-active border-l-4 border-transparent'"
               class="px-3.5 py-2.5 rounded-lg transition-colors min-h-[44px] flex items-center">Bantuan & Narahubung</a>
            <div class="pt-2">
                @if(session()->has('kwarran') || session()->has('asesor') || session()->has('admin'))
                    <div class="space-y-2">
                        <div class="px-3.5 py-2 bg-black/15 rounded-lg text-xs border border-white/20">
                            <span class="text-sand font-medium">Masuk sebagai:</span>
                            <span class="font-bold text-white block truncate">
                                {{ session('kwarran.name') ?? session('asesor.name') ?? session('admin.name') ?? 'Akun Terautentikasi' }}
                            </span>
                        </div>
                        <a href="{{ session()->has('admin') ? route('admin') : route('desk') }}" 
                           class="w-full py-3 px-4 text-center rounded-xl text-sm font-bold text-stone-900 bg-sand hover:bg-alabaster transition min-h-[44px] flex items-center justify-center shadow-xs">
                            {{ session()->has('admin') ? 'Buka Panel Admin' : 'Buka Dashboard Penilaian' }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2.5 px-4 text-center rounded-xl text-xs font-bold text-alabaster hover:bg-white/10 border border-white/25 transition-colors min-h-11 flex items-center justify-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <button type="button" 
                            @click="mobileMenuOpen = false; loginModalOpen = true"
                            class="w-full py-3 px-4 text-center rounded-xl text-sm font-bold text-stone-900 bg-sand hover:bg-alabaster border border-taupe transition min-h-[44px] flex items-center justify-center cursor-pointer shadow-xs">
                        Masuk ke Sistem Penilaian
                    </button>
                @endif
            </div>
        </div>
    </nav>
