<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SAURAN Dashboard - Evaluasi Kwarran Tergiat</title>
    <link rel="shortcut icon" href="{{ asset('images/logo_sauran.png') }}">
    <script @if (Vite::cspNonce()) nonce="{{ Vite::cspNonce() }}" @endif>
        window.sauranDashboardConfig = {{ Js::from([
            'currentView' => $cform === 'entry_eviden' ? 'entry_eviden' : 'dashboard',
            'cmode' => $cmode,
            'userRole' => $userRole,
            'isScopedAsesor' => (bool) ($isScopedAsesor ?? false),
            'isEntryModeOpen' => (bool) ($isEntryModeOpen ?? true),
            'isVerifikasiModeOpen' => (bool) ($isVerifikasiModeOpen ?? true),
            'activeKwarran' => $activeKwarran,
            'kwarrans' => $kwarrans ?? [],
            'asesorLeaderboard' => $asesorLeaderboard ?? [],
            'predikatRules' => $predikatRules ?? [],
            'assessmentYear' => $assessmentYear,
            'activeAssessmentYear' => $activeAssessmentYear ?? $assessmentYear,
            'periods' => $periods ?? [],
            'categories' => $categories,
            'bidangGroups' => $bidangGroups ?? [],
            'defaultTab' => $defaultTab,
            'initialCategoryScores' => $initialCategoryScores,
            'initialCategoryPoints' => $initialCategoryPoints ?? [],
            'indicators' => $indicators,
            'modesData' => $modesData,
            'evidenData' => $evidenData,
            'evidenceUrl' => route('desk.eviden'),
            'initialToast' => session('toast'),
        ]) }};
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-sauran-gradient text-stone-800 font-sans antialiased min-h-dvh selection:bg-sage selection:text-white flex flex-col overflow-x-clip relative"
      style="background: #F5F5F0;"
      data-theme-gradient="linear-gradient(180deg, #E6D8C3 0%, #F5F5F0 100%)"
      x-data="sauranDashboard">
    <!-- Gerakan Pramuka Tunas Kelapa Watermark Silhouette -->
    <div class="fixed bottom-0 left-0 pointer-events-none select-none z-0 overflow-hidden leading-none print:hidden no-print" aria-hidden="true">
        <svg class="h-44 sm:h-56 md:h-64 lg:h-72 w-auto text-taupe opacity-15" viewBox="0 0 2035 4351" fill="currentColor">
            <path d="M1771 3584c248,-221 217,-508 116,-867 -145,-517 42,-580 90,-1125 87,-981 -237,-819 -281,-1593 -355,451 23,1056 -119,1399 -84,-229 -47,-540 -247,-769 70,383 -215,633 9,1110 248,527 518,1079 365,1534 -127,-358 -389,-671 -780,-618 -536,72 -659,473 -924,693 222,267 171,664 625,838 418,160 898,39 1069,-437 56,118 59,322 124,457 66,136 177,204 218,73 -192,-194 -145,-457 -264,-696z"/>
        </svg>
    </div>

    @include('desk.partials.header')

    <main class="relative z-10 max-w-7xl 2xl:max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6 print-full grow w-full">
        @include('desk.partials.dashboard-view')
        @include('desk.partials.entry-eviden')
        @include('desk.partials.print-report')
    </main>

    <x-workspace-footer />

    @include('desk.partials.toast')
    @include('desk.partials.kwarran-switcher-modal')
</body>
</html>
