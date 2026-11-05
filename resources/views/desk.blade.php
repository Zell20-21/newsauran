<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SAURAN Dashboard - Evaluasi Kwarran Tergiat</title>
    
    <link rel="shortcut icon" href="{{ asset('images/logo_sauran_transparent.png') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        [x-cloak] { display: none !important; }
        
        .scrollbar-custom::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .scrollbar-custom::-webkit-scrollbar-track {
            background: #F1F5F9;
            border-radius: 4px;
        }
        .scrollbar-custom::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        .scrollbar-custom::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .custom-select-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .custom-select {
            width: 100%;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        .custom-select:focus {
            outline: none;
            border-color: #056da5;
            box-shadow: 0 0 0 3px rgba(5, 109, 165, 0.2);
        }
        .select-arrow {
            position: absolute;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            pointer-events: none;
            color: #6b7280;
        }

        .print-only {
            display: none !important;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm 12mm 10mm 12mm;
            }
            html, body {
                background: #FFFFFF !important;
                background-color: #FFFFFF !important;
                color: #0F172A !important;
                font-size: 10px !important;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            header, nav, footer, .no-print, .screen-only, button, input, select, textarea, .dropdown-menu, [role="alert"] {
                display: none !important;
            }
            .print-only {
                display: block !important;
                width: 100% !important;
            }
            .print-full {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
            }
            .page-break {
                page-break-before: always !important;
                break-before: page !important;
                clear: both !important;
            }
            .avoid-break {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            table {
                page-break-inside: auto;
                width: 100% !important;
                border-collapse: collapse !important;
            }
            tr {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            thead {
                display: table-header-group;
            }
            tfoot {
                display: table-footer-group;
            }
        }
    </style>
</head>
<body style="background-color: #E0ECE1;"
      class="text-slate-800 font-sans antialiased min-h-screen selection:bg-[#1E5631] selection:text-white flex flex-col"
      x-data="sauranDashboard()"
      x-init="initDashboard()">

    @include('desk.partials.header')

    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-6 print-full grow w-full">
        @include('desk.partials.dashboard-view')
        @include('desk.partials.entry-eviden')
        @include('desk.partials.print-report')
    </main>

    @include('desk.partials.toast')
    @include('desk.partials.scripts')

</body>
</html>
