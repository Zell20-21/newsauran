<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAURAN PH-2530 - Dashboard</title>
    <link rel="shortcut icon" href="{{ asset('images/logo_sauran.png') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .custom-select-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .custom-select {
            width: 100%;
            padding: 14px 20px;
            font-size: 15px;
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
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#E0ECE1] text-gray-700 min-h-screen flex flex-col font-sans">

    <!-- Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('desk') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo_sauran.png') }}" class="h-8 w-8 object-contain" alt="Logo">
                </a>
                <h1 class="text-lg font-bold text-[#2A3F35] tracking-tight">
                    SAURAN <span class="text-[#40795A]">Dashboard</span>
                </h1>
                <span class="px-2.5 py-0.5 text-[10px] font-semibold rounded-full bg-emerald-500 text-white shadow-2xs">
                    {{ $kwarran['name'] ?? 'Kwarran Babakan Madang' }}
                </span>
            </div>
            <!-- Navigation Menu -->
            <nav class="flex items-center gap-2 sm:gap-3">
                <a href="#aspekSection">
                    <button type="button" class="px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#40795A] hover:bg-[#40795A]/10 rounded-md transition cursor-pointer">
                        Entry Eviden
                    </button>
                </a>
                <a href="{{ route('desk', array_filter(['cmode' => $cmode])) }}" class="text-xs font-semibold uppercase tracking-wider text-[#056da5] hover:text-[#2A3F35] transition">
                    Reload Data!
                </a>
                <div class="h-4 w-px bg-gray-300 mx-1 sm:mx-2"></div>
                <a href="{{ route('logout') }}" class="text-xs font-semibold uppercase tracking-wider text-[#B87A54] hover:text-[#2A3F35] transition">
                    Logout
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 py-8">
        <!-- Big Caption -->
        <section class="mb-10 text-center">
            <h2 class="text-3xl md:text-4xl font-extrabold text-[#2A3F35] uppercase tracking-widest">
                <small>EVALUASI KWARRAN TERGIAT</small>
            </h2>
            <div class="w-20 h-1 bg-[#B87A54] mx-auto mt-4 rounded-full"></div>
        </section>

        <!-- Mode Selector Form -->
        <form id="modeForm" method="GET" action="{{ route('desk') }}" class="mb-8 max-w-4xl mx-auto">
            <div class="custom-select-wrapper">
                <select class="custom-select cursor-pointer" name="cmode" id="cmbModeKET" onchange="this.form.submit();">
                    <option value="" {{ empty($cmode) ? 'selected' : '' }} disabled>--- PILIH MODE ---</option>
                    <option value="2026_self" {{ $cmode === '2026_self' ? 'selected' : '' }}>Penilaian Mandiri (2026)</option>
                    <option value="2026_final" {{ $cmode === '2026_final' ? 'selected' : '' }}>Penilaian Akhir (2026)</option>
                </select>
                <div class="select-arrow">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>
        </form>

        @if(!empty($deskData))
            <!-- Section 2: Charts Side by Side -->
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Left: Nilai Kwartir Ranting (Horizontal Bar Chart) -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-[#2A3F35] mb-6">NILAI KWARTIR RANTING</h2>
                        <div style="height: 380px;" class="relative">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Right: Radar Chart & Detail Table -->
                <div id="detailSection" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center sticky top-24 h-fit">
                    <h3 id="chartTitle" class="text-lg font-bold text-[#2A3F35] mb-4">HASIL NILAI AKHIR</h3>
                    <div class="w-full max-w-xs mb-4">
                        <canvas id="radarChart"></canvas>
                    </div>
                    <table class="w-full mt-4 border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#B87A54] text-white">
                                <th class="p-2.5 border border-[#B87A54] text-left text-xs font-bold uppercase tracking-wider">BIDANG PENILAIAN</th>
                                <th class="p-2.5 border border-[#B87A54] text-center w-28 text-xs font-bold uppercase tracking-wider">NILAI</th>
                            </tr>
                        </thead>
                        <tbody id="detailTable">
                            @foreach($deskData['radar_labels'] as $lbl)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-2.5 border border-gray-200 text-gray-700 font-medium">{{ $lbl }}</td>
                                    <td class="p-2.5 border border-gray-200 text-center font-mono font-semibold text-gray-800">
                                        {{ $deskData['radar_data'][$lbl] ?? '0.00' }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="font-bold bg-gray-50/80">
                                <td class="p-2.5 border border-gray-200 text-[#2A3F35]">TOTAL</td>
                                <td class="p-2.5 border border-gray-200 text-center font-mono font-extrabold text-[#40795A]">
                                    {{ $deskData['total_score'] }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Section 3: Nilai Indikator Per Bidang (Tabs & Table) -->
            <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8" id="aspekSection"
                     x-data="{ activeTab: 'ORGANISASI' }">
                <h2 class="text-xl font-bold text-[#2A3F35] mb-6 text-center">NILAI INDIKATOR PER BIDANG</h2>

                <!-- Blue Tab Buttons (Pindah-pindah Card Tab) -->
                <div class="flex flex-wrap sm:flex-nowrap bg-[#056da5] rounded-xl p-1 mb-6 gap-1" id="tabContainer">
                    <button type="button" @click="activeTab = 'ORGANISASI'"
                            :class="activeTab === 'ORGANISASI' ? 'bg-white text-[#40795A] shadow-sm' : 'text-gray-100 hover:text-white'"
                            class="flex-1 py-2.5 px-2 text-xs font-bold rounded-lg transition cursor-pointer text-center min-h-[38px]">
                        ORGANISASI
                    </button>
                    <button type="button" @click="activeTab = 'KEU-ADM-SAR'"
                            :class="activeTab === 'KEU-ADM-SAR' ? 'bg-white text-[#40795A] shadow-sm' : 'text-gray-100 hover:text-white'"
                            class="flex-1 py-2.5 px-2 text-xs font-bold rounded-lg transition cursor-pointer text-center min-h-[38px]">
                        KEU-ADM-SAR
                    </button>
                    <button type="button" @click="activeTab = 'HUMAS-ABDIMAS'"
                            :class="activeTab === 'HUMAS-ABDIMAS' ? 'bg-white text-[#40795A] shadow-sm' : 'text-gray-100 hover:text-white'"
                            class="flex-1 py-2.5 px-2 text-xs font-bold rounded-lg transition cursor-pointer text-center min-h-[38px]">
                        HUMAS-ABDIMAS
                    </button>
                    <button type="button" @click="activeTab = 'PRAMUKA'"
                            :class="activeTab === 'PRAMUKA' ? 'bg-white text-[#40795A] shadow-sm' : 'text-gray-100 hover:text-white'"
                            class="flex-1 py-2.5 px-2 text-xs font-bold rounded-lg transition cursor-pointer text-center min-h-[38px]">
                        PRAMUKA
                    </button>
                    <button type="button" @click="activeTab = 'DIKLAT'"
                            :class="activeTab === 'DIKLAT' ? 'bg-white text-[#40795A] shadow-sm' : 'text-gray-100 hover:text-white'"
                            class="flex-1 py-2.5 px-2 text-xs font-bold rounded-lg transition cursor-pointer text-center min-h-[38px]">
                        DIKLAT
                    </button>
                </div>

                <!-- Tab Tables Container -->
                <div id="contentContainer">
                    @foreach($deskData['tabs'] as $key => $tab)
                        <div id="{{ $tab['id'] }}" x-show="activeTab === '{{ $key }}'" x-cloak class="space-y-4">
                            <div class="px-2 overflow-x-auto">
                                <p class="font-mono text-gray-500 italic mb-4 text-xs sm:text-sm">
                                    {{ $tab['title'] }}
                                </p>
                                <table class="min-w-full text-sm text-left text-gray-600 rounded-lg overflow-hidden border-collapse">
                                    <thead class="text-xs text-gray-800 uppercase">
                                        <tr class="bg-[#d1b498]">
                                            <th class="px-5 py-3 w-14 text-center">#</th>
                                            <th class="px-5 py-3">Indikator</th>
                                            <th class="px-5 py-3 text-center w-28">Bobot (%)</th>
                                            <th class="px-5 py-3 text-center w-36">Volume/Frekuensi</th>
                                            <th class="px-5 py-3 text-right w-28">Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($tab['rows'] as $idx => $row)
                                            <tr class="{{ $idx % 2 === 0 ? 'bg-gray-50/50' : 'bg-white' }} border-b border-gray-100 hover:bg-[#edecea] transition-colors">
                                                <td class="px-5 py-3 text-center font-mono text-xs">{{ $row['no'] }}</td>
                                                <td class="px-5 py-3 font-medium text-gray-800 text-xs sm:text-sm">{{ $row['indikator'] }}</td>
                                                <td class="px-5 py-3 text-center font-mono text-xs sm:text-sm">{{ $row['bobot'] }}</td>
                                                <td class="px-5 py-3 text-center font-mono font-semibold text-xs sm:text-sm {{ $row['vol'] > 0 ? 'text-[#056da5]' : 'text-gray-500' }}">
                                                    {{ $row['vol'] }}
                                                </td>
                                                <td class="px-5 py-3 text-right font-mono font-bold text-xs sm:text-sm {{ (float)$row['nilai'] > 0 ? 'text-[#40795A]' : 'text-gray-600' }}">
                                                    {{ $row['nilai'] }}
                                                </td>
                                            </tr>
                                        @endforeach
                                        <tr class="border-b border-gray-400 font-bold bg-white">
                                            <td class="px-5 py-3" colspan="4">Jumlah</td>
                                            <td class="px-5 py-3 text-right font-mono font-bold text-gray-900">{{ $tab['sum'] }}</td>
                                        </tr>
                                        <tr class="border-b border-gray-400 font-bold bg-white">
                                            <td class="px-5 py-3" colspan="4">
                                                Nilai Akhir <span class="font-normal text-xs text-gray-500">(Jumlah x Bobot Bidang)</span>
                                            </td>
                                            <td class="px-5 py-3 text-right font-mono font-extrabold text-[#40795A] text-base">{{ $tab['final'] }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Export To PDF Button -->
            <div class="max-w-7xl mx-auto w-full px-4 mb-6 text-center">
                <button id="btnExportPdf" onclick="window.print();"
                        class="px-8 py-3 bg-[#056da5] hover:bg-[#045582] text-white rounded-xl shadow-md hover:shadow-lg font-bold cursor-pointer transition">
                    Export To PDF
                </button>
            </div>

            <!-- Chart.js Scripts -->
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const kwarranLabel = @js(strtoupper($kwarran['name'] ?? 'KWARRAN BABAKAN MADANG'));
                    const totalScore = @js((float)$deskData['total_score']);
                    const radarLabels = @js($deskData['radar_labels']);
                    const radarValues = @js($deskData['radar_values']);

                    // Bar Chart (Horizontal)
                    const barCanvas = document.getElementById('barChart');
                    if (barCanvas) {
                        new Chart(barCanvas.getContext('2d'), {
                            type: 'bar',
                            data: {
                                labels: [kwarranLabel],
                                datasets: [{
                                    label: 'Nilai',
                                    data: [totalScore],
                                    backgroundColor: '#40795A',
                                    borderWidth: 2,
                                    borderColor: '#ffffff',
                                    borderRadius: 4,
                                    barThickness: 60
                                }]
                            },
                            options: {
                                indexAxis: 'y',
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    x: {
                                        beginAtZero: true,
                                        suggestedMax: 5,
                                        grid: { color: '#e5e7eb' },
                                        ticks: { stepSize: 1, color: '#6b7280' }
                                    },
                                    y: {
                                        grid: { display: false },
                                        ticks: { color: '#374151', font: { weight: 'bold' } }
                                    }
                                },
                                plugins: {
                                    legend: {
                                        display: true,
                                        position: 'top',
                                        labels: { boxWidth: 16, color: '#374151' }
                                    }
                                }
                            }
                        });
                    }

                    // Radar Chart
                    const radarCanvas = document.getElementById('radarChart');
                    if (radarCanvas) {
                        new Chart(radarCanvas.getContext('2d'), {
                            type: 'radar',
                            data: {
                                labels: radarLabels,
                                datasets: [{
                                    label: kwarranLabel,
                                    data: radarValues,
                                    backgroundColor: 'rgba(64, 121, 90, 0.25)',
                                    borderColor: '#40795A',
                                    pointBackgroundColor: '#40795A',
                                    pointBorderColor: '#ffffff',
                                    pointHoverBackgroundColor: '#ffffff',
                                    pointHoverBorderColor: '#40795A',
                                    borderWidth: 2
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                scales: {
                                    r: {
                                        beginAtZero: true,
                                        suggestedMax: 5,
                                        ticks: { stepSize: 1, display: false },
                                        grid: { color: '#e5e7eb' },
                                        angleLines: { color: '#e5e7eb' },
                                        pointLabels: {
                                            font: { size: 10, weight: 'bold' },
                                            color: '#2A3F35'
                                        }
                                    }
                                },
                                plugins: {
                                    legend: { display: false }
                                }
                            }
                        });
                    }
                });
            </script>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-6 text-center text-sm text-gray-500 mt-auto">
        <p>Bidang Komunikasi, Media dan Teknologi Informasi.</p>
        <p>Kwartir Cabang Kabupaten Bogor &copy; 2026</p>
    </footer>

</body>
</html>
