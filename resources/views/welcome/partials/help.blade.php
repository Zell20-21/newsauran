    <section id="bantuan" class="scroll-mt-20 py-10 sm:py-16 bg-[#EFE8D8] border-b border-[#DECFA6]"
             x-data="{
                 activeFaq: 0
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                
                <div class="lg:col-span-5 space-y-4">
                    <div class="border-l-4 border-[#9D6638] pl-3.5 mb-2.5">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#6B3E1F]">Bantuan & Panduan</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#361C0A]">
                        Pertanyaan yang Sering Diajukan
                    </h2>
                    <p class="text-xs sm:text-sm text-[#5A3820] leading-relaxed">
                        Panduan teknis pengisian evaluasi mandiri, berkas bukti, dan jadwal penilaian.
                    </p>

                    <div class="bg-[#9D6638] text-white p-6 rounded-2xl border border-[#B67A47]/60 shadow-md space-y-3.5 text-xs">
                        <div class="flex items-center gap-2 mb-1">
                            <div class="w-8 h-8 rounded-lg bg-[#7C481E] flex items-center justify-center border border-[#B67A47]/60 text-[#FFE5CE]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <h3 class="font-extrabold text-white text-base">Butuh Bantuan Langsung?</h3>
                        </div>
                        <p class="text-[#FBEEDF] leading-relaxed">
                            Bagi pengurus kwartir ranting yang memerlukan bantuan aktivasi akun atau asistensi kelengkapan berkas bukti, silakan hubungi tim sekretariat:
                        </p>
                        <dl class="space-y-2.5 pt-3 border-t border-[#B67A47]/50 text-xs">
                            <div class="flex gap-2">
                                <dt class="font-bold text-[#FFD8B3] w-18 shrink-0">Alamat</dt>
                                <dd class="text-white font-medium">Graha Pandu Kwarcab Kabupaten Bogor</dd>
                            </div>
                            <div class="flex gap-2">
                                <dt class="font-bold text-[#FFD8B3] w-18 shrink-0">Layanan</dt>
                                <dd class="text-white font-medium">Bidang Kominfo Kwarcab Bogor</dd>
                            </div>
                            <div class="flex gap-2">
                                <dt class="font-bold text-[#FFD8B3] w-18 shrink-0">Waktu</dt>
                                <dd class="text-white font-medium">Senin – Jumat (08.00 – 16.00 WIB)</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-3.5">
                    @foreach($faqs as $i => $faq)
                        <div class="bg-[#9D6638] rounded-2xl border border-[#B67A47]/60 overflow-hidden shadow-md transition-all">
                            <button type="button" 
                                    @click="activeFaq = (activeFaq === {{ $i }} ? null : {{ $i }})"
                                    class="min-h-12 w-full p-4.5 text-left font-bold text-sm sm:text-base text-white flex justify-between items-center hover:bg-[#8D572B] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white cursor-pointer">
                                <span class="pr-3">{{ $faq['q'] }}</span>
                                <div class="w-8 h-8 rounded-lg bg-[#7C481E] border border-[#B67A47]/60 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-[#FFDFC0] transition-transform duration-200" 
                                         :class="activeFaq === {{ $i }} ? 'rotate-180 text-white' : ''" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </button>
                            <div x-show="activeFaq === {{ $i }}" 
                                 x-cloak 
                                 class="p-4.5 pt-3.5 text-xs sm:text-sm text-[#FBEEDF] border-t border-[#B67A47]/50 leading-relaxed bg-[#844E24]">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>
