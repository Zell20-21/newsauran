    <section id="bantuan" class="py-10 sm:py-16 bg-white"
             x-data="{
                 activeFaq: 0
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                
                <div class="lg:col-span-5 space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-sauran-brown">Bantuan & Panduan</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        Pertanyaan yang Sering Diajukan
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Panduan teknis pengisian evaluasi mandiri, berkas bukti, dan jadwal penilaian.
                    </p>

                    <div class="bg-stone-50 p-5 rounded-xl border border-stone-200 space-y-3 text-xs text-slate-700">
                        <h3 class="font-bold text-slate-900 text-sm">Butuh Bantuan Langsung?</h3>
                        <p class="leading-relaxed">
                            Bagi pengurus kwartir ranting yang memerlukan bantuan aktivasi akun atau asistensi kelengkapan berkas bukti, silakan hubungi tim sekretariat:
                        </p>
                        <dl class="space-y-2 pt-2 border-t border-stone-200 text-slate-600">
                            <div class="flex gap-2">
                                <dt class="font-bold text-slate-800 w-16 shrink-0">Alamat</dt>
                                <dd>Graha Pandu Kwarcab Kabupaten Bogor</dd>
                            </div>
                            <div class="flex gap-2">
                                <dt class="font-bold text-slate-800 w-16 shrink-0">Layanan</dt>
                                <dd>Bidang Kominfo Kwarcab Bogor</dd>
                            </div>
                            <div class="flex gap-2">
                                <dt class="font-bold text-slate-800 w-16 shrink-0">Waktu</dt>
                                <dd>Senin â€“ Jumat (08.00 â€“ 16.00 WIB)</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-3">
                    @foreach($faqs as $i => $faq)
                        <div class="bg-stone-50 rounded-xl border border-stone-200 overflow-hidden">
                            <button type="button" 
                                    @click="activeFaq = (activeFaq === {{ $i }} ? null : {{ $i }})"
                                    class="min-h-11 w-full p-4 text-left font-bold text-sm text-slate-900 flex justify-between items-center hover:bg-stone-100 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-brown cursor-pointer">
                                <span>{{ $faq['q'] }}</span>
                                <svg class="w-4 h-4 text-slate-400 transition-transform" 
                                     :class="activeFaq === {{ $i }} ? 'rotate-180 text-sauran-brown' : ''" 
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="activeFaq === {{ $i }}" 
                                 x-cloak 
                                 class="p-4 pt-1 text-xs sm:text-sm text-slate-600 border-t border-stone-200 leading-relaxed bg-white">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>
