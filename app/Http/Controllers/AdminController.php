<?php

namespace App\Http\Controllers;

use App\Support\SauranData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __invoke(Request $request, ?string $tab = null): View
    {
        $activeTab = $tab ?? $request->query('tab', 'input_eviden');
        if (! in_array($activeTab, ['dashboard', 'input_eviden', 'verifikasi', 'master_data', 'rekapitulasi'], true)) {
            $activeTab = 'input_eviden';
        }

        // 40 Kwartir Ranting raw list
        $allKwarrans = SauranData::getKwarranList();
        if (empty($allKwarrans)) {
            $allKwarrans = SauranData::getFallbackKwarranList();
        }

        // 5 Official Assessment Categories
        $categories = $this->getCategories();

        // 40 Kwarran complete leaderboard dataset (Single Source of Truth)
        $leaderboard = $this->buildLeaderboard($allKwarrans);

        // Active Kwarran (default: Babakan Madang, or from query/selection)
        $selectedKwarranQuery = $request->query('kwarran', 'Kwarran Babakan Madang');
        $activeKwarran = $this->resolveActiveKwarran($leaderboard, $selectedKwarranQuery);

        // Indicators for all 5 categories (117 total)
        $indicatorsByCategory = $this->getIndicatorsGroupedByCategory();
        $indicators = $indicatorsByCategory['organisasi'] ?? [];

        // Top 3 Kwarran Tergiat
        $top3 = [
            'rank1' => [
                'rank' => 1,
                'title' => 'TERGIAT UTAMA',
                'name' => 'Kwarran Rumpin',
                'score' => '84.70',
                'badge' => 'Piala Bergilir Ka Kwarcab',
                'gudep' => 42,
                'wilayah' => 'Wilayah I',
            ],
            'rank2' => [
                'rank' => 2,
                'title' => '#2 MADYA',
                'name' => 'Kwarran Babakan Madang',
                'score' => '75.25',
                'badge' => 'Akreditasi A',
                'gudep' => 38,
                'wilayah' => 'Wilayah V',
            ],
            'rank3' => [
                'rank' => 3,
                'title' => '#3 PRATAMA',
                'name' => 'Kwarran Ciawi',
                'score' => '71.70',
                'badge' => 'Akreditasi A',
                'gudep' => 35,
                'wilayah' => 'Wilayah III',
            ],
        ];

        // Summary Stat Cards mapped to Active Kwarran
        $statCards = [
            'bobot' => [
                'current' => $activeKwarran['total_bobot'] ?? 880,
                'max' => 1000,
                'label' => 'TOTAL BOBOT TERPENUHI',
                'standard' => 750,
                'surplus' => (($activeKwarran['total_bobot'] ?? 880) >= 750) 
                    ? '+' . (($activeKwarran['total_bobot'] ?? 880) - 750) . ' Poin Surplus' 
                    : '-' . (750 - ($activeKwarran['total_bobot'] ?? 880)) . ' Poin Defisit',
            ],
            'verifikasi' => [
                'approved' => $activeKwarran['verifikasi']['approved'] ?? 18,
                'label' => 'VERIFIKASI ASESOR',
                'sah' => $activeKwarran['verifikasi']['sah'] ?? 18,
                'revisi' => $activeKwarran['verifikasi']['revisi'] ?? 2,
                'menunggu' => $activeKwarran['verifikasi']['menunggu'] ?? 1,
            ],
            'sync' => [
                'folders' => ($activeKwarran['documents']['folders'] ?? 21) . ' Folder Sync',
                'label' => 'DOKUMEN TERHUBUNG',
                'api_status' => 'Google Drive API Aktif',
                'last_sync' => $activeKwarran['documents']['last_sync'] ?? 'Sinkron 12m lalu',
            ],
            'rank' => [
                'current' => '#' . ($activeKwarran['rank'] ?? 2) . ' ' . ($activeKwarran['predikat_short'] ?? 'Tergiat'),
                'label' => 'PERINGKAT SEMENTARA',
                'gap' => 'Selisih dgn Kwarran #1: ' . ($activeKwarran['gap_to_first'] ?? 15) . ' Pts',
                'zone' => $activeKwarran['zone_badge'] ?? 'Zona Emas',
            ],
        ];

        // Master Data
        $masterData = $this->getMasterData();

        // Active indicator detail
        $activeIndicator = $indicators[0] ?? [];

        // Authenticated user session
        $sessionAsesor = $request->session()->get('asesor');
        $userName = !empty($sessionAsesor['name']) ? (string) $sessionAsesor['name'] : 'Kak H. Supriyadi';
        $userRole = 'Admin Kwarcab / Tim Asesor';

        $initials = 'HS';
        if (!empty($sessionAsesor['name'])) {
            $words = preg_split('/\s+/', trim($sessionAsesor['name']));
            if ($words && count($words) >= 2) {
                $initials = strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
            } elseif ($words && count($words) === 1) {
                $initials = strtoupper(mb_substr($words[0], 0, 2));
            }
        } elseif ($sessionAsesor && ($sessionAsesor['username'] ?? '') === 'adminkwarcab') {
            $userName = 'Admin Kwarcab';
            $initials = 'AK';
        }

        $user = [
            'name' => $userName,
            'role' => $userRole,
            'avatar' => asset('images/logo_sauran.png'),
            'initials' => $initials,
        ];

        // Chart data for 40 Kwarrans (Bar chart) & Radar
        $chartData = $this->buildChartData($leaderboard);

        return view('admin', compact(
            'activeTab',
            'allKwarrans',
            'leaderboard',
            'categories',
            'indicators',
            'indicatorsByCategory',
            'masterData',
            'top3',
            'activeKwarran',
            'statCards',
            'activeIndicator',
            'user',
            'chartData'
        ));
    }

    /**
     * The 5 official assessment categories matching live system and DB
     *
     * @return array<int, array<string, mixed>>
     */
    private function getCategories(): array
    {
        return [
            [
                'id' => 'organisasi',
                'name' => 'Organisasi & Hukum',
                'code' => 'ORGANISASI',
                'weight' => 10,
                'weight_label' => '10%',
                'icon' => 'folder',
                'count' => 25,
            ],
            [
                'id' => 'keuangan',
                'name' => 'Keu-Adm-Sarpras',
                'code' => 'KEU-ADM',
                'weight' => 25,
                'weight_label' => '25%',
                'icon' => 'building',
                'count' => 25,
            ],
            [
                'id' => 'humas',
                'name' => 'Humas & Abdimas',
                'code' => 'HUMAS',
                'weight' => 20,
                'weight_label' => '20%',
                'icon' => 'megaphone',
                'count' => 21,
            ],
            [
                'id' => 'pramuka',
                'name' => 'Bina Muda & Pramuka',
                'code' => 'PRAMUKA',
                'weight' => 20,
                'weight_label' => '20%',
                'icon' => 'users',
                'count' => 22,
            ],
            [
                'id' => 'diklat',
                'name' => 'Diklat & Litbang',
                'code' => 'DIKLAT',
                'weight' => 15,
                'weight_label' => '15%',
                'icon' => 'compass',
                'count' => 24,
            ],
        ];
    }

    /**
     * Resolve active Kwarran data from the unified leaderboard
     *
     * @param array<int, array<string, mixed>> $leaderboard
     * @param string $query
     * @return array<string, mixed>
     */
    private function resolveActiveKwarran(array $leaderboard, string $query): array
    {
        foreach ($leaderboard as $k) {
            if (stripos($k['name'], $query) !== false || stripos($query, $k['name']) !== false) {
                return $k;
            }
        }

        // Default to Babakan Madang (Rank 2) or first
        foreach ($leaderboard as $k) {
            if (stripos($k['name'], 'Babakan Madang') !== false) {
                return $k;
            }
        }

        return $leaderboard[0] ?? [];
    }

    /**
     * Build 40 Kwarran unified dataset with mathematically consistent scores,
     * verification statuses, and ranking.
     *
     * @param array<int, array<string, mixed>> $kwarrans
     * @return array<int, array<string, mixed>>
     */
    private function buildLeaderboard(array $kwarrans): array
    {
        // Benchmarks for Top Kwarrans
        $topBenchmarks = [
            1 => [
                'name' => 'Kwarran Rumpin',
                'wilayah' => 'Wilayah I',
                'gudep_count' => 42,
                'org' => 9.20,
                'keu' => 24.10,
                'hum' => 18.50,
                'pram' => 18.80,
                'dik' => 14.10,
                'total_bobot' => 880,
                'predikat' => 'Tergiat Utama (A)',
                'predikat_short' => 'Tergiat Utama',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'zone_badge' => 'Zona Emas',
                'gap' => 0,
                'filled' => 24,
                'sah' => 23,
                'revisi' => 1,
                'menunggu' => 1,
                'folders' => 24,
                'last_sync' => 'Sinkron 5m lalu',
            ],
            2 => [
                'name' => 'Kwarran Babakan Madang',
                'wilayah' => 'Wilayah V',
                'gudep_count' => 38,
                'org' => 8.80,
                'keu' => 22.50,
                'hum' => 14.80,
                'pram' => 16.40,
                'dik' => 12.75,
                'total_bobot' => 880,
                'predikat' => 'Tergiat Madya (A)',
                'predikat_short' => 'Tergiat Madya',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'zone_badge' => 'Zona Emas',
                'gap' => 15,
                'filled' => 21,
                'sah' => 18,
                'revisi' => 2,
                'menunggu' => 1,
                'folders' => 21,
                'last_sync' => 'Sinkron 12m lalu',
            ],
            3 => [
                'name' => 'Kwarran Ciawi',
                'wilayah' => 'Wilayah III',
                'gudep_count' => 35,
                'org' => 8.40,
                'keu' => 21.80,
                'hum' => 14.20,
                'pram' => 15.50,
                'dik' => 11.80,
                'total_bobot' => 815,
                'predikat' => 'Tergiat Pratama (A)',
                'predikat_short' => 'Tergiat Pratama',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'zone_badge' => 'Zona Emas',
                'gap' => 25,
                'filled' => 20,
                'sah' => 17,
                'revisi' => 3,
                'menunggu' => 2,
                'folders' => 19,
                'last_sync' => 'Sinkron 15m lalu',
            ],
            4 => [
                'name' => 'Kwarran Cibinong',
                'wilayah' => 'Wilayah I',
                'gudep_count' => 51,
                'org' => 8.10,
                'keu' => 21.00,
                'hum' => 13.80,
                'pram' => 14.90,
                'dik' => 11.20,
                'total_bobot' => 785,
                'predikat' => 'Akreditasi A',
                'predikat_short' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'zone_badge' => 'Zona Emas',
                'gap' => 35,
                'filled' => 19,
                'sah' => 16,
                'revisi' => 4,
                'menunggu' => 1,
                'folders' => 18,
                'last_sync' => 'Sinkron 20m lalu',
            ],
            5 => [
                'name' => 'Kwarran Citeureup',
                'wilayah' => 'Wilayah I',
                'gudep_count' => 33,
                'org' => 8.00,
                'keu' => 20.50,
                'hum' => 13.50,
                'pram' => 14.50,
                'dik' => 11.00,
                'total_bobot' => 765,
                'predikat' => 'Akreditasi A',
                'predikat_short' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'zone_badge' => 'Zona Perak',
                'gap' => 40,
                'filled' => 19,
                'sah' => 16,
                'revisi' => 3,
                'menunggu' => 2,
                'folders' => 17,
                'last_sync' => 'Sinkron 25m lalu',
            ],
            6 => [
                'name' => 'Kwarran Cileungsi',
                'wilayah' => 'Wilayah II',
                'gudep_count' => 47,
                'org' => 7.90,
                'keu' => 19.80,
                'hum' => 13.20,
                'pram' => 14.20,
                'dik' => 10.80,
                'total_bobot' => 745,
                'predikat' => 'Akreditasi A',
                'predikat_short' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'zone_badge' => 'Zona Perak',
                'gap' => 45,
                'filled' => 18,
                'sah' => 15,
                'revisi' => 4,
                'menunggu' => 2,
                'folders' => 16,
                'last_sync' => 'Sinkron 30m lalu',
            ],
            7 => [
                'name' => 'Kwarran Bojong Gede',
                'wilayah' => 'Wilayah I',
                'gudep_count' => 29,
                'org' => 7.50,
                'keu' => 19.20,
                'hum' => 12.80,
                'pram' => 13.80,
                'dik' => 10.50,
                'total_bobot' => 725,
                'predikat' => 'Akreditasi A',
                'predikat_short' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'zone_badge' => 'Zona Perak',
                'gap' => 50,
                'filled' => 17,
                'sah' => 14,
                'revisi' => 4,
                'menunggu' => 3,
                'folders' => 15,
                'last_sync' => 'Sinkron 35m lalu',
            ],
            8 => [
                'name' => 'Kwarran Gunung Putri',
                'wilayah' => 'Wilayah II',
                'gudep_count' => 39,
                'org' => 7.40,
                'keu' => 18.90,
                'hum' => 12.50,
                'pram' => 13.50,
                'dik' => 10.20,
                'total_bobot' => 705,
                'predikat' => 'Akreditasi B',
                'predikat_short' => 'Akreditasi B',
                'badge_class' => 'bg-amber-50 text-amber-800 border-amber-200',
                'zone_badge' => 'Zona Perak',
                'gap' => 55,
                'filled' => 17,
                'sah' => 13,
                'revisi' => 5,
                'menunggu' => 2,
                'folders' => 14,
                'last_sync' => 'Sinkron 40m lalu',
            ],
        ];

        $leaderboard = [];
        $usedNames = [];

        // Build top 8
        foreach ($topBenchmarks as $rank => $item) {
            $total = round($item['org'] + $item['keu'] + $item['hum'] + $item['pram'] + $item['dik'], 2);
            $usedNames[] = $item['name'];

            $leaderboard[] = [
                'rank' => $rank,
                'id' => str_pad((string)$rank, 2, '0', STR_PAD_LEFT) . '.' . str_pad((string)$rank, 2, '0', STR_PAD_LEFT),
                'name' => $item['name'],
                'district' => trim(str_replace('Kwarran', '', $item['name'])),
                'wilayah' => $item['wilayah'],
                'gudep_info' => 'Gudep Terakreditasi: ' . $item['gudep_count'] . ' Sekolah',
                'total_bobot' => $item['total_bobot'],
                'scores' => [
                    'organisasi' => $item['org'],
                    'keuangan' => $item['keu'],
                    'humas' => $item['hum'],
                    'pramuka' => $item['pram'],
                    'diklat' => $item['dik'],
                    'total' => $total,
                ],
                'skor_total' => $total,
                'predikat' => $item['predikat'],
                'predikat_short' => $item['predikat_short'],
                'badge_class' => $item['badge_class'],
                'zone_badge' => $item['zone_badge'],
                'gap_to_first' => $item['gap'],
                'progress' => [
                    'filled' => $item['filled'],
                    'total' => 25,
                    'percent' => round(($item['filled'] / 25) * 100),
                ],
                'progress_filled' => $item['filled'],
                'progress_total' => 25,
                'progress_percent' => round(($item['filled'] / 25) * 100),
                'deadline' => '4 Hari Lagi',
                'verifikasi' => [
                    'approved' => $item['sah'],
                    'sah' => $item['sah'],
                    'revisi' => $item['revisi'],
                    'menunggu' => $item['menunggu'],
                ],
                'documents' => [
                    'folders' => $item['folders'],
                    'status' => 'Google Drive API Aktif',
                    'last_sync' => $item['last_sync'],
                ],
                'radar_percents' => [
                    'organisasi' => round(($item['org'] / 10.0) * 100),
                    'keuangan' => round(($item['keu'] / 25.0) * 100),
                    'humas' => round(($item['hum'] / 20.0) * 100),
                    'pramuka' => round(($item['pram'] / 20.0) * 100),
                    'diklat' => round(($item['dik'] / 15.0) * 100),
                ],
            ];
        }

        // Fill remaining Kwarrans (9 to 40)
        $rank = 9;
        foreach ($kwarrans as $k) {
            $name = $k['name'];
            if (in_array($name, $usedNames, true)) {
                continue;
            }

            $factor = max(0.48, 1 - ($rank * 0.014));
            $org = round(7.2 * $factor, 2);
            $keu = round(18.5 * $factor, 2);
            $hum = round(12.0 * $factor, 2);
            $pram = round(13.2 * $factor, 2);
            $dik = round(9.8 * $factor, 2);
            $total = round($org + $keu + $hum + $pram + $dik, 2);
            $totalBobot = round($total * 10);

            $predikat = $total >= 60.0 ? 'Akreditasi A' : ($total >= 50.0 ? 'Akreditasi B' : 'Akreditasi C');
            $predikatShort = $predikat;
            $badgeClass = $total >= 60.0 
                ? 'bg-emerald-50 text-emerald-700 border-emerald-200' 
                : ($total >= 50.0 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-stone-100 text-stone-700 border-stone-200');

            $zoneBadge = $rank <= 15 ? 'Zona Perak' : 'Zona Perunggu';
            $gap = round(84.70 - $total, 1);
            $filled = max(10, round(21 * $factor));
            $sah = max(8, round(16 * $factor));
            $revisi = max(1, round(5 * (1 - $factor)));
            $menunggu = max(0, round(3 * (1 - $factor)));
            $folders = max(8, round(18 * $factor));

            $leaderboard[] = [
                'rank' => $rank,
                'id' => str_pad((string)$rank, 2, '0', STR_PAD_LEFT) . '.' . str_pad((string)$rank, 2, '0', STR_PAD_LEFT),
                'name' => $name,
                'district' => $k['district'] ?? trim(str_replace('Kwarran', '', $name)),
                'wilayah' => $k['zone_label'] ?? 'Wilayah IV',
                'gudep_info' => 'Gudep Terakreditasi: ' . (20 + ($rank % 16)) . ' Sekolah',
                'total_bobot' => $totalBobot,
                'scores' => [
                    'organisasi' => $org,
                    'keuangan' => $keu,
                    'humas' => $hum,
                    'pramuka' => $pram,
                    'diklat' => $dik,
                    'total' => $total,
                ],
                'skor_total' => $total,
                'predikat' => $predikat,
                'predikat_short' => $predikatShort,
                'badge_class' => $badgeClass,
                'zone_badge' => $zoneBadge,
                'gap_to_first' => $gap,
                'progress' => [
                    'filled' => $filled,
                    'total' => 25,
                    'percent' => round(($filled / 25) * 100),
                ],
                'progress_filled' => $filled,
                'progress_total' => 25,
                'progress_percent' => round(($filled / 25) * 100),
                'deadline' => '4 Hari Lagi',
                'verifikasi' => [
                    'approved' => $sah,
                    'sah' => $sah,
                    'revisi' => $revisi,
                    'menunggu' => $menunggu,
                ],
                'documents' => [
                    'folders' => $folders,
                    'status' => 'Google Drive API Aktif',
                    'last_sync' => 'Sinkron ' . (15 + $rank) . 'm lalu',
                ],
                'radar_percents' => [
                    'organisasi' => round(($org / 10.0) * 100),
                    'keuangan' => round(($keu / 25.0) * 100),
                    'humas' => round(($hum / 20.0) * 100),
                    'pramuka' => round(($pram / 20.0) * 100),
                    'diklat' => round(($dik / 15.0) * 100),
                ],
            ];

            $rank++;
            if ($rank > 40) {
                break;
            }
        }

        return $leaderboard;
    }

    /**
     * Get Master Data matching the live database tables:
     * BIDANG, INDIKATOR, ASESOR (10 Territory & 5 Komisi), CONFIG
     *
     * @return array<string, mixed>
     */
    private function getMasterData(): array
    {
        // 1. Bidang
        $bidangs = [
            ['id' => 1, 'code' => 'ORGANISASI', 'name' => 'Bidang Organisasi', 'bobot' => '10.00', 'order' => 1],
            ['id' => 2, 'code' => 'KEU-ADM-SAR', 'name' => 'Bidang Keuangan, Administrasi, dan Sarana', 'bobot' => '10.00', 'order' => 2],
            ['id' => 3, 'code' => 'HUMAS-ABDIMAS', 'name' => 'Bidang Humas dan Abdi Masyarakat', 'bobot' => '10.00', 'order' => 3],
            ['id' => 4, 'code' => 'PRAMUKA', 'name' => 'Bidang Kegiatan Kepramukaan dan SAKA', 'bobot' => '15.00', 'order' => 4],
            ['id' => 5, 'code' => 'DIKLAT', 'name' => 'Bidang Pendidikan, Pelatihan dan Penelitian', 'bobot' => '15.00', 'order' => 5],
        ];

        // 2. Asesors (10 Territory Penugasan + 5 Komisi Inti)
        $asesorTerritories = [
            ['id' => 1, 'name' => 'Asesor #1', 'wilayah' => 'Wilayah Penugasan I', 'kwarrans' => 'KWARRAN BABAKAN MADANG, BOJONG GEDE, CARINGIN, CARIU'],
            ['id' => 2, 'name' => 'Asesor #2', 'wilayah' => 'Wilayah Penugasan II', 'kwarrans' => 'KWARRAN CIAMPEA, CIAWI, CIBINONG, CIBUNGBULANG'],
            ['id' => 3, 'name' => 'Asesor #3', 'wilayah' => 'Wilayah Penugasan III', 'kwarrans' => 'KWARRAN CIGOMBONG, CIGUDEG, CIJERUK, CILEUNGSI'],
            ['id' => 4, 'name' => 'Asesor #4', 'wilayah' => 'Wilayah Penugasan IV', 'kwarrans' => 'KWARRAN CIOMAS, CISARUA, CISEENG, CITEUREUP'],
            ['id' => 5, 'name' => 'Asesor #5', 'wilayah' => 'Wilayah Penugasan V', 'kwarrans' => 'KWARRAN DRAMAGA, GUNUNG PUTRI, GUNUNG SINDUR, JASINGA'],
            ['id' => 6, 'name' => 'Asesor #6', 'wilayah' => 'Wilayah Penugasan VI', 'kwarrans' => 'KWARRAN JONGGOL, KEMANG, KLAPANUNGGAL, LEUWILIANG'],
            ['id' => 7, 'name' => 'Asesor #7', 'wilayah' => 'Wilayah Penugasan VII', 'kwarrans' => 'KWARRAN LEUWISADENG, MEGAMENDUNG, NANGGUNG, PAMIJAHAN'],
            ['id' => 8, 'name' => 'Asesor #8', 'wilayah' => 'Wilayah Penugasan VIII', 'kwarrans' => 'KWARRAN PARUNG, PARUNG PANJANG, RANCABUNGUR, RUMPIN'],
            ['id' => 9, 'name' => 'Asesor #9', 'wilayah' => 'Wilayah Penugasan IX', 'kwarrans' => 'KWARRAN SUKAJAYA, SUKAMAKMUR, SUKARAJA, TAJURHALANG'],
            ['id' => 10, 'name' => 'Asesor #10', 'wilayah' => 'Wilayah Penugasan X', 'kwarrans' => 'KWARRAN TAMANSARI, TANJUNGSARI, TENJO, TENJOLAYA'],
        ];

        $komisiInti = [
            ['id' => 1, 'name' => 'Dr. Agus Sarifudin, S.Pd, MM', 'jabatan' => 'Andalan Ex. Officio', 'tugas' => 'Bertanggung jawab atas objektivitas, legitimasi sidang pleno verifikator, serta pengesahan peringkat kwartir ranting tergiat se-Kabupaten Bogor.'],
            ['id' => 2, 'name' => 'Andriansyah, S.Pd', 'jabatan' => 'Sekretaris Komisi Evaluasi Tergiat', 'tugas' => 'Mengkoordinasikan registrasi 40 kwartir ranting, pemantauan batas waktu berkas, dan penyusunan lembar rekapitulasi nilai akhir.'],
            ['id' => 3, 'name' => 'Zaenuddin, S.Pd.I', 'jabatan' => 'Instrumen, Standarisasi dan Data Tergiat', 'tugas' => 'Bertanggung jawab dalam standarisasi instrumen evaluasi, ketepatan pembobotan butir, serta integrasi data Kwartir Tergiat.'],
            ['id' => 4, 'name' => 'Astuti Adawiyah, S.Pd', 'jabatan' => 'Evaluasi Kinerja Kwartir dan Cabang', 'tugas' => 'Fokus pada validasi tata kelola organisasi, persuratan administrasi kantor, transparansi kas keuangan, dan kelaikan kantor sekretariat.'],
            ['id' => 5, 'name' => 'Hj. Neni Masithoh Nurbaeti, M.Pd', 'jabatan' => 'Evaluasi Kinerja dan Akselerasi Kwartir Tergiat', 'tugas' => 'Fokus pada evaluasi program akselerasi kegiatan kepramukaan, pembinaan bakti abdi masyarakat, dan jenjang kursus pelatihan pembina.'],
        ];

        // 3. Configs
        $configs = [
            ['id' => 1, 'code' => 'ENTRY_MODE', 'name' => 'Mode Entry Eviden', 'value' => '1', 'status' => 'Aktif (Terbuka)'],
            ['id' => 2, 'code' => 'VERIFIKASI_MODE', 'name' => 'Mode Verifikasi Asesor', 'value' => '1', 'status' => 'Aktif (Terbuka)'],
            ['id' => 3, 'code' => 'TH_PERIODE', 'name' => 'Tahun Periode Evaluasi', 'value' => '2026', 'status' => 'Periode Aktif'],
        ];

        // 4. Sample indikators for master table view
        $allIndikatorsTable = $this->getAllIndikatorsFlat();

        return [
            'bidangs' => $bidangs,
            'asesors' => $asesorTerritories,
            'komisi' => $komisiInti,
            'configs' => $configs,
            'indikators' => $allIndikatorsTable,
        ];
    }

    /**
     * Build chart datasets for bar chart and radar chart
     *
     * @param array<int, array<string, mixed>> $leaderboard
     * @return array<string, mixed>
     */
    private function buildChartData(array $leaderboard): array
    {
        $barLabels = [];
        $barValues = [];

        foreach ($leaderboard as $item) {
            $barLabels[] = $item['name'];
            $barValues[] = (float) $item['skor_total'];
        }

        $radarLabels = ['ORGANISASI', 'KEU-ADM-SAR', 'HUMAS-ABDIMAS', 'PRAMUKA', 'DIKLAT'];
        $radarValues = [8.80, 22.50, 14.80, 16.40, 12.75];

        return [
            'barLabels' => $barLabels,
            'barValues' => $barValues,
            'radarLabels' => $radarLabels,
            'radarValues' => $radarValues,
        ];
    }

    /**
     * Get indicators grouped by the 5 categories
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function getIndicatorsGroupedByCategory(): array
    {
        $orgItems = [
            [
                'no' => 1,
                'code' => '01',
                'name' => 'Penyebaran Informasi',
                'full_name' => 'Penyebaran Informasi & Komunikasi Ranting',
                'status' => 'sebagian',
                'status_label' => 'Sebagian',
                'status_class' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                'eviden' => 'Edaran, Juklak, dan Ekspedisi Surat Resmi Ranting',
                'bobot' => 50,
                'volume' => 100,
                'target_min' => 80,
                'unit' => 'Surat Edaran / Ekspedisi',
                'percent' => 125,
                'compliance_status' => 'Melampaui standar kuantitas',
                'drive_url' => 'https://drive.google.com/drive/folders/1HBC6eQtM3ns1lxPJAhdMu3bm1iHJPqV-?usp=drive_link',
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Berkas ekspedisi surat fisik telah dipindai (scan) dalam format PDF berkode ED-01 s/d ED-100. Ditandatangani Ketua Kwarran dan Sekretaris Kwarran Babakan Madang, lengkap dengan bukti tanda terima dari masing-masing Pangkalan Gugus Depan.',
                'char_count' => 284,
                'standard_rule' => 'Meliputi buku ekspedisi surat edaran keluar ke seluruh Gugus Depan, surat juklak kegiatan tingkat ranting, tanda terima basah/elektronik, dan arsip publikasi digital resmi Kwarran. Target minimal: 80 frekuensi/edaran dalam satu tahun masa bakti.',
                'evaluator' => [
                    'validator' => 'Kak Supriyadi (Asesor I)',
                    'volume_diakui' => '95 dari 100 diajukan',
                    'skor_final' => '47.5 / 50 Poin',
                    'status_pengesahan' => 'Sah Berita Acara',
                    'review' => 'Format lembar ekspedisi nomor urut 01 hingga 95 sangat tertib dan tanda terima stempel gugus depan jelas terbaca. Terdapat 5 edaran akhir yang belum menyertakan tanda terima stempel pangkalan khusus. Nilai telah dikalibrasi sesuai bukti riil.',
                ],
            ],
            [
                'no' => 2,
                'code' => '02',
                'name' => 'TPOD (Tertib Petunjuk Operasional Dasar)',
                'full_name' => 'Tertib Petunjuk Operasional Dasar Organisasi',
                'status' => 'belum',
                'status_label' => 'Belum Input',
                'status_class' => 'bg-rose-50 text-rose-700 border border-rose-200',
                'eviden' => 'BA, SK, Piagam & Daftar Hadir DK, SK DK',
                'bobot' => 100,
                'volume' => 0,
                'target_min' => 100,
                'unit' => 'Dokumen SOP / Juklak',
                'percent' => 0,
                'compliance_status' => 'Belum ada dokumen yang diunggah',
                'drive_url' => '',
                'drive_permission' => 'Belum Diatur',
                'notes' => '',
                'char_count' => 0,
                'standard_rule' => 'Dokumen tertulis tata laksana organisasi, arsip keputusan rapat kerja kwartir ranting, dan buku panduan teknis yang telah disahkan pimpinan kwartir.',
                'evaluator' => [
                    'validator' => 'Kak Supriyadi (Asesor I)',
                    'volume_diakui' => '0 dari 0 diajukan',
                    'skor_final' => '0 / 100 Poin',
                    'status_pengesahan' => 'Belum Ada Eviden',
                    'review' => 'Belum ada berkas pendukung yang dapat dinilai.',
                ],
            ],
            [
                'no' => 3,
                'code' => '03',
                'name' => 'Kepengurusan Kwarran dan Mabiran',
                'full_name' => 'Legalitas Kepengurusan Kwarran dan Mabiran',
                'status' => 'lengkap',
                'status_label' => 'Lengkap',
                'status_class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'eviden' => 'Naskah Program dan SK Pelantikan Kwarcab',
                'bobot' => 100,
                'volume' => 100,
                'target_min' => 100,
                'unit' => 'SK Penetapan Resmi',
                'percent' => 100,
                'compliance_status' => 'Disetujui Asesor Kwarcab',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_SK_Kepengurusan',
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Surat Keputusan Kwartir Cabang tentang Susunan Pengurus Kwarran Babakan Madang masa bakti aktif telah lengkap ditandatangani Ketua Kwarcab Bogor.',
                'char_count' => 165,
                'standard_rule' => 'SK penetapan kepengurusan Kwarran dan Mabiran dari Kwarcab yang masih berlaku pada periode evaluasi.',
                'evaluator' => [
                    'validator' => 'Kak Supriyadi (Asesor I)',
                    'volume_diakui' => '100 dari 100 diajukan',
                    'skor_final' => '100 / 100 Poin',
                    'status_pengesahan' => 'Sah Berita Acara',
                    'review' => 'Dokumen SK lengkap dan masa berlaku kepengurusan sah.',
                ],
            ],
            [
                'no' => 4,
                'code' => '04',
                'name' => 'Program Kerja Tahunan (Proker)',
                'full_name' => 'Program Kerja Tahunan & Kalender Kegiatan',
                'status' => 'revisi',
                'status_label' => 'Perlu Revisi',
                'status_class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'eviden' => 'Matriks Kerja Ranting Tahun 2026, Timeline Kegiatan, Rencana Anggaran Biaya',
                'bobot' => 100,
                'volume' => 70,
                'target_min' => 100,
                'unit' => 'Dokumen Matriks Kerja',
                'percent' => 70,
                'compliance_status' => 'Catatan Asesor: Update Matriks Triwulan IV',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_Proker2026',
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Matriks kegiatan tahunan telah disusun berdasarkan hasil Rakeran, melampirkan jadwal per triwulan dan alokasi anggaran.',
                'char_count' => 140,
                'standard_rule' => 'Matriks program kerja terintegrasi dengan kalender kerja Kwarcab Bogor dan disahkan melalui musyawarah ranting.',
                'evaluator' => [
                    'validator' => 'Kak Supriyadi (Asesor I)',
                    'volume_diakui' => '70 dari 100 diajukan',
                    'skor_final' => '70 / 100 Poin',
                    'status_pengesahan' => 'Perlu Perbaikan',
                    'review' => 'Jadwal triwulan IV belum terperinci secara jelas mengenai lokasi perkemahan.',
                ],
            ],
            [
                'no' => 5,
                'code' => '05',
                'name' => 'Laporan Tahunan & LPJ',
                'full_name' => 'Laporan Pertanggungjawaban Tahunan',
                'status' => 'lengkap',
                'status_label' => 'Lengkap',
                'status_class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'eviden' => 'Buku Laporan Pertanggungjawaban Musran / Rapat Kerja Ranting',
                'bobot' => 100,
                'volume' => 100,
                'target_min' => 100,
                'unit' => 'Buku LPJ Terjilid',
                'percent' => 100,
                'compliance_status' => 'Validasi 100%',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_LPJ2026',
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Buku LPJ tahunan telah dicetak dan dipindai secara utuh lengkap dengan tanda tangan pengesahan pimpinan.',
                'char_count' => 110,
                'standard_rule' => 'LPJ kegiatan dan keuangan tahun berjalan yang telah dilaporkan dalam forum resmi ranting.',
                'evaluator' => [
                    'validator' => 'Kak Supriyadi (Asesor I)',
                    'volume_diakui' => '100 dari 100 diajukan',
                    'skor_final' => '100 / 100 Poin',
                    'status_pengesahan' => 'Sah Berita Acara',
                    'review' => 'LPJ sangat komprehensif dan tertata rapi.',
                ],
            ],
            [
                'no' => 6,
                'code' => '06',
                'name' => 'Supervisi Gugus Depan',
                'full_name' => 'Instrumen & Berita Acara Supervisi Gudep',
                'status' => 'lengkap',
                'status_label' => 'Lengkap',
                'status_class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'eviden' => 'Proposal, SK, Laporan, Data Panitia',
                'bobot' => 100,
                'volume' => 32,
                'target_min' => 32,
                'unit' => 'Gudep Terakreditasi',
                'percent' => 100,
                'compliance_status' => '32 Gudep Terpantau',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_Supervisi_Gudep',
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Seluruh 32 pangkalan gugus depan di wilayah ranting telah disupervisi langsung oleh andalan ranting.',
                'char_count' => 115,
                'standard_rule' => 'Bukti berita acara dan instrumen monev visitasi ke gugus depan di bawah koordinasi ranting.',
                'evaluator' => null,
            ],
            [
                'no' => 7,
                'code' => '07',
                'name' => 'Pembinaan Personil & Andalan',
                'full_name' => 'Pengembangan Kapasitas Pembina & Andalan Ranting',
                'status' => 'lengkap',
                'status_label' => 'Lengkap',
                'status_class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'eviden' => 'Proposal, SK, Laporan, Data Panitia',
                'bobot' => 100,
                'volume' => 8,
                'target_min' => 8,
                'unit' => 'Sesi Pembinaan',
                'percent' => 100,
                'compliance_status' => '8 Sesi Terlaksana',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_Pembinaan_Andalan',
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Rapat kerja andalan dan pembinaan berkala telah dilaksanakan secara konsisten per triwulan.',
                'char_count' => 105,
                'standard_rule' => 'Daftar hadir, notula, materi, dan foto dokumentasi kegiatan pembinaan internal andalan ranting.',
                'evaluator' => null,
            ],
        ];

        // Fill remaining indicators up to 25 items
        for ($i = 8; $i <= 25; $i++) {
            $names = [
                8 => 'Singkronisasi Program Kwarcab',
                9 => 'Pendataan Anggota',
                10 => 'Sekretariat Kwarran',
                11 => 'Papan Nama & Identitas Ranting',
                12 => 'Sarana & Perlengkapan Kantor',
                13 => 'Data Potensi Ranting Terpadu',
                14 => 'Struktur Dewan Kerja Ranting (DKR)',
                15 => 'SK Mabiran Lengkap',
                16 => 'Kerjasama dengan Dunia Usaha (MoU)',
                17 => 'Akreditasi Gugus Depan',
                18 => 'Registrasi Ulang Gudep',
                19 => 'Rakor Rutin dengan Pembina Gudep',
                20 => 'Rapat Pleno Andalan Ranting',
                21 => 'Rapat Bidang Kepanitiaan',
                22 => 'Rapat Pleno Dewan Kerja Ranting',
                23 => 'Rakor DKR dan Dewan Ambalan',
                24 => 'Rakor dengan Majelis Pembimbing',
                25 => 'SK Pengurus Gugus Depan Sekecamatan',
            ];

            $name = $names[$i] ?? "Indikator Organisasi #{$i}";
            $orgItems[] = [
                'no' => $i,
                'code' => str_pad((string)$i, 2, '0', STR_PAD_LEFT),
                'name' => $name,
                'full_name' => $name,
                'status' => $i % 3 === 0 ? 'lengkap' : ($i % 3 === 1 ? 'sebagian' : 'belum'),
                'status_label' => $i % 3 === 0 ? 'Lengkap' : ($i % 3 === 1 ? 'Sebagian' : 'Belum Input'),
                'status_class' => $i % 3 === 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($i % 3 === 1 ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200'),
                'eviden' => 'Surat Pengesahan, Laporan Pelaksanaan, dan Dokumentasi',
                'bobot' => 100,
                'volume' => $i % 3 === 0 ? 100 : ($i % 3 === 1 ? 50 : 0),
                'target_min' => 100,
                'unit' => 'Dokumen / Kegiatan',
                'percent' => $i % 3 === 0 ? 100 : ($i % 3 === 1 ? 50 : 0),
                'compliance_status' => $i % 3 === 0 ? 'Terpenuhi 100%' : 'Dalam Proses',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_Eviden_' . $i,
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Berkas dan dokumentasi telah diarsipkan sesuai ketentuan instrumen.',
                'char_count' => 85,
                'standard_rule' => 'Bukti pelaksanaan kegiatan dan pengesahan resmi pimpinan kwartir ranting.',
                'evaluator' => null,
            ];
        }

        // Keuangan items (25)
        $keuItems = [];
        for ($i = 1; $i <= 25; $i++) {
            $keuItems[] = [
                'no' => $i,
                'code' => 'K-' . str_pad((string)$i, 2, '0', STR_PAD_LEFT),
                'name' => 'Tata Kelola Keuangan & Sarana #' . $i,
                'full_name' => 'Tata Kelola Keuangan, Administrasi & Sarana Ranting #' . $i,
                'status' => $i % 2 === 0 ? 'lengkap' : 'sebagian',
                'status_label' => $i % 2 === 0 ? 'Lengkap' : 'Sebagian',
                'status_class' => $i % 2 === 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200',
                'eviden' => 'Buku Kas, Rekening Koran, Bukti Pengeluaran & Inventaris',
                'bobot' => 100,
                'volume' => $i % 2 === 0 ? 100 : 75,
                'target_min' => 100,
                'unit' => 'Dokumen Kas / Berita Acara',
                'percent' => $i % 2 === 0 ? 100 : 75,
                'compliance_status' => 'Validasi Administrasi',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_Keu_' . $i,
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Laporan pembukuan kas kwarran telah diaudit dan ditandatangani bendahara.',
                'char_count' => 90,
                'standard_rule' => 'Ketertiban pembukuan keuangan dan ketersediaan sarana prasarana penunjang kegiatan.',
                'evaluator' => null,
            ];
        }

        // Humas items (21)
        $humasItems = [];
        for ($i = 1; $i <= 21; $i++) {
            $humasItems[] = [
                'no' => $i,
                'code' => 'H-' . str_pad((string)$i, 2, '0', STR_PAD_LEFT),
                'name' => 'Publikasi & Bakti Masyarakat #' . $i,
                'full_name' => 'Publikasi Media, Humas & Aksi Pengabdian Masyarakat #' . $i,
                'status' => 'lengkap',
                'status_label' => 'Lengkap',
                'status_class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'eviden' => 'Tautan Berita Media, Foto Aksi Sosial, dan Laporan Karya Bakti',
                'bobot' => 100,
                'volume' => 100,
                'target_min' => 100,
                'unit' => 'Publikasi / Aksi Bakti',
                'percent' => 100,
                'compliance_status' => 'Melampaui Target',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_Humas_' . $i,
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Publikasi kegiatan terbit aktif di media sosial resmi dan media mitra.',
                'char_count' => 95,
                'standard_rule' => 'Aktivitas kehumasan serta program pengabdian masyarakat gerakan pramuka.',
                'evaluator' => null,
            ];
        }

        // Pramuka items (22)
        $pramukaItems = [];
        for ($i = 1; $i <= 22; $i++) {
            $pramukaItems[] = [
                'no' => $i,
                'code' => 'P-' . str_pad((string)$i, 2, '0', STR_PAD_LEFT),
                'name' => 'Giat Prestasi & Satuan Karya #' . $i,
                'full_name' => 'Kegiatan Kepramukaan, Pesta Siaga, LT, dan Rintisan SAKA #' . $i,
                'status' => 'lengkap',
                'status_label' => 'Lengkap',
                'status_class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'eviden' => 'Petunjuk Teknis, Daftar Peserta, Piagam, dan Dokumentasi',
                'bobot' => 100,
                'volume' => 100,
                'target_min' => 100,
                'unit' => 'Kegiatan Terlaksana',
                'percent' => 100,
                'compliance_status' => 'Tervalidasi Sempurna',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_Pramuka_' . $i,
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Kegiatan kepramukaan tingkat siaga, penggalang, penegak terlaksana tertib.',
                'char_count' => 105,
                'standard_rule' => 'Penyelenggaraan kegiatan kepramukaan berjenjang dan pembinaan satuan karya.',
                'evaluator' => null,
            ];
        }

        // Diklat items (24)
        $diklatItems = [];
        for ($i = 1; $i <= 24; $i++) {
            $diklatItems[] = [
                'no' => $i,
                'code' => 'D-' . str_pad((string)$i, 2, '0', STR_PAD_LEFT),
                'name' => 'Kursus Pembina & Litbang #' . $i,
                'full_name' => 'Kursus Pembina Mahir (KMD/KML), Karang Pamitran, dan Penelitian #' . $i,
                'status' => $i % 2 === 0 ? 'lengkap' : 'sebagian',
                'status_label' => $i % 2 === 0 ? 'Lengkap' : 'Sebagian',
                'status_class' => $i % 2 === 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200',
                'eviden' => 'Ijazah KMD/KML, Surat Hak Bina (SHB), Daftar Pelatih & Riset',
                'bobot' => 100,
                'volume' => $i % 2 === 0 ? 100 : 60,
                'target_min' => 100,
                'unit' => 'Pembina Berkualifikasi',
                'percent' => $i % 2 === 0 ? 100 : 60,
                'compliance_status' => 'Kualifikasi Pelatih',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_Diklat_' . $i,
                'drive_permission' => 'Izin: Terbuka (Viewer)',
                'notes' => 'Data pembina mahir terverifikasi dengan sertifikasi resmi Pusdiklatcab.',
                'char_count' => 95,
                'standard_rule' => 'Peningkatan kuantitas dan kualitas pembina pramuka berkualifikasi mahir.',
                'evaluator' => null,
            ];
        }

        return [
            'organisasi' => $orgItems,
            'keuangan' => $keuItems,
            'humas' => $humasItems,
            'pramuka' => $pramukaItems,
            'diklat' => $diklatItems,
        ];
    }

    /**
     * Get all 117 indicators for master table
     *
     * @return array<int, array<string, mixed>>
     */
    private function getAllIndikatorsFlat(): array
    {
        $grouped = $this->getIndicatorsGroupedByCategory();
        $flat = [];
        $id = 1;

        $categoryNames = [
            'organisasi' => 'Bidang Organisasi',
            'keuangan' => 'Bidang Keuangan, Administrasi, dan Sarana',
            'humas' => 'Bidang Humas dan Abdi Masyarakat',
            'pramuka' => 'Bidang Kegiatan Kepramukaan dan SAKA',
            'diklat' => 'Bidang Pendidikan, Pelatihan dan Penelitian',
        ];

        foreach ($grouped as $catKey => $items) {
            foreach ($items as $item) {
                $flat[] = [
                    'id' => $id,
                    'bidang' => $categoryNames[$catKey] ?? 'Bidang Penilaian',
                    'indikator' => $item['name'],
                    'eviden' => $item['eviden'],
                    'bobot' => $item['bobot'] . '.00',
                    'order' => $id,
                ];
                $id++;
            }
        }

        return $flat;
    }
}
