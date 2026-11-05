<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SAURAN Dashboard - Evaluasi Kwarran Tergiat</title>
    <link rel="shortcut icon" href="{{ asset('images/logo_sauran_transparent.png') }}">
    <script>
        window.sauranDashboardConfig = {{ Js::from([
            'currentView' => $cform === 'entry_eviden' ? 'entry_eviden' : 'dashboard',
            'cmode' => $cmode,
            'userRole' => $userRole,
            'activeKwarran' => $activeKwarran,
            'assessmentYear' => $assessmentYear,
            'categories' => $categories,
            'defaultTab' => $defaultTab,
            'initialCategoryScores' => $initialCategoryScores,
            'indicators' => $indicators,
            'modesData' => $modesData,
            'evidenData' => $evidenData,
            'evidenceUrl' => route('desk.eviden'),
        ]) }};
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-dashboard text-slate-800 font-sans antialiased min-h-dvh selection:bg-scout-primary selection:text-white flex flex-col overflow-x-clip"
      x-data="sauranDashboard">
    @include('desk.partials.header')

    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-6 print-full grow w-full">
        @include('desk.partials.dashboard-view')
        @include('desk.partials.entry-eviden')
        @include('desk.partials.print-report')
    </main>

    @include('desk.partials.toast')
</body>
</html>
