@props([
    'containerClass' => 'max-w-7xl 2xl:max-w-[1440px]',
])

<footer class="bg-sage border-t border-taupe py-5 sm:py-6 text-white text-xs mt-10 sm:mt-12 relative z-10 w-full no-print screen-only">
    <div class="{{ $containerClass }} mx-auto px-3 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded-full bg-white p-0.5 flex items-center justify-center shrink-0 shadow-2xs">
                <img src="{{ asset('images/logo_sauran.png') }}" class="h-full w-full object-contain" alt="Logo SAURAN">
            </div>
            <span class="font-bold">Kwartir Cabang Gerakan Pramuka Kabupaten Bogor</span>
        </div>
        <p class="text-white/95 text-center sm:text-right">&copy; {{ date('Y') }} Bidang Komunikasi, Media dan Teknologi Informasi | Sistem SAURAN</p>
    </div>
</footer>

