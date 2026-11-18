<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SAURAN Admin Portal - Evaluasi Kwarran Tergiat & Akreditasi</title>
    <link rel="shortcut icon" href="{{ asset('images/logo_sauran.png') }}">
    <script @if (Vite::cspNonce()) nonce="{{ Vite::cspNonce() }}" @endif>
        window.adminPortalConfig = {{ Js::from([
            'activeNavTab' => $activeTab ?? 'verifikasi',
            'assessmentYear' => (int) $assessmentYear,
            'adminBaseUrl' => rtrim(route('admin'), '/'),
            'assetBaseUrl' => rtrim(asset(''), '/'),
            'evidenceUrl' => route('desk.eviden'),
            'rekapitulasiDataUrl' => route('admin.rekapitulasi.data'),
            'dashboardDataUrl' => route('admin.dashboard.data'),
            'dashboardData' => $dashboardData ?? null,
            'allKwarrans' => $allKwarrans,
            'leaderboard' => $leaderboard,
            'categories' => $categories,
            'indicators' => $indicators,
            'indicatorsByCategory' => $indicatorsByCategory,
            'masterData' => $masterData,
            'top3' => $top3,
            'activeKwarran' => $activeKwarran,
            'statCards' => $statCards,
            'user' => $user,
            'chartData' => $chartData,
            'initialToast' => session('toast'),
        ]) }};
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-alabaster text-stone-900 font-sans antialiased min-h-dvh flex flex-col overflow-x-clip"
      data-evidence-url="{{ route('desk.eviden') }}"
      x-data="adminPortalApp()"
      x-cloak>

    {{-- Watermark Silhouette --}}
    <div class="fixed bottom-0 left-0 pointer-events-none select-none z-0 overflow-hidden leading-none print:hidden no-print" aria-hidden="true">
        <svg class="h-48 sm:h-64 md:h-80 w-auto text-taupe opacity-15" viewBox="0 0 2035 4351" fill="currentColor">
            <path d="M1771 3584c248,-221 217,-508 116,-867 -145,-517 42,-580 90,-1125 87,-981 -237,-819 -281,-1593 -355,451 23,1056 -119,1399 -84,-229 -47,-540 -247,-769 70,383 -215,633 9,1110 248,527 518,1079 365,1534 -127,-358 -389,-671 -780,-618 -536,72 -659,473 -924,693 222,267 171,664 625,838 418,160 898,39 1069,-437 56,118 59,322 124,457 66,136 177,204 218,73 -192,-194 -145,-457 -264,-696z"/>
        </svg>
    </div>

    {{-- Top Navbar --}}
    @include('admin.partials.header')

    {{-- Main Workspace --}}
    <main class="flex-grow max-w-[1520px] mx-auto w-full px-3 sm:px-6 lg:px-8 py-4 sm:py-5 relative space-y-4">
        
        {{-- Typographic Stat Strip (disembunyikan sementara) --}}
        <div class="hidden" aria-hidden="true">
            @include('admin.partials.stat-strip')
        </div>

        {{-- Kwarran Context Bar & Modal Switcher Trigger (Hanya untuk Tab Verifikasi agar tidak duplikat dengan Kwartir selector pada Tab Dashboard) --}}
        <div x-show="activeNavTab === 'verifikasi'" x-cloak>
            @include('admin.partials.kwarran-bar')
        </div>

        {{-- Workspace Tabs --}}
        @include('admin.partials.tab-dashboard')
        @include('admin.partials.tab-verifikasi')
        @include('admin.partials.tab-master-data')
        @include('admin.partials.tab-rekapitulasi')

    </main>

    {{-- Modals & Toasts --}}
    @include('admin.partials.modal-verifikasi')
    @include('admin.partials.toast')

    {{-- Footer --}}
    <x-workspace-footer container-class="max-w-[1520px]" />

</body>
</html>
