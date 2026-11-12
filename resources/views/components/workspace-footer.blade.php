@props([
    'containerClass' => 'max-w-7xl 2xl:max-w-[1440px]',
])

<footer class="bg-[#9D6638] border-t border-[#865127] py-5 sm:py-6 text-white text-xs mt-10 sm:mt-12 relative z-10 w-full no-print screen-only">
    <div class="{{ $containerClass }} mx-auto px-3 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <img src="{{ asset('images/logo_sauran.png') }}" class="w-6 h-6 object-contain shrink-0" alt="Logo SAURAN">
            <span class="font-bold">Kwartir Cabang Gerakan Pramuka Kabupaten Bogor</span>
        </div>
        <p class="text-white/95 text-center sm:text-right">&copy; {{ date('Y') }} Bidang Komunikasi, Media dan Teknologi Informasi | Sistem SAURAN</p>
    </div>
</footer>

