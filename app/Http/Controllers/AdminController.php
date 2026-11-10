<?php

namespace App\Http\Controllers;

use App\Support\SauranData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __invoke(Request $request, ?string $tab = null): View|RedirectResponse
    {
        $role = $request->session()->get('user_role');

        if ($role !== 'admin') {
            if ($role === 'asesor' || $role === 'kwarran') {
                return redirect()->route('desk')->with('toast', 'Akses ke Panel Admin hanya untuk Administrator Kwarcab.');
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        // Authenticated user session
        $sessionUser = $request->session()->get('admin');
        $userName = ! empty($sessionUser['name']) ? (string) $sessionUser['name'] : 'Admin Kwarcab';
        $userRole = 'Admin Kwarcab';

        $initials = 'AK';
        if (! empty($sessionUser['name'])) {
            $words = preg_split('/\s+/', trim($sessionUser['name']));
            if ($words && count($words) >= 2) {
                $initials = strtoupper(mb_substr($words[0], 0, 1).mb_substr($words[1], 0, 1));
            } elseif ($words && count($words) === 1) {
                $initials = strtoupper(mb_substr($words[0], 0, 2));
            }
        }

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
        $indicatorsByCategory = $this->getIndicatorsGroupedByCategory($activeKwarran['id_instansi'] ?? null);
        $indicators = $indicatorsByCategory['organisasi'] ?? [];

        // Top 3 Kwarran Tergiat derived dynamically from unified Leaderboard
        $r1 = $leaderboard[0] ?? null;
        $r2 = $leaderboard[1] ?? null;
        $r3 = $leaderboard[2] ?? null;

        $top3 = [
            'rank1' => [
                'rank' => 1,
                'title' => 'TERGIAT UTAMA',
                'name' => $r1['name'] ?? 'Kwarran Rumpin',
                'score' => number_format((float) ($r1['skor_total'] ?? 84.70), 2),
                'badge' => 'Piala Bergilir Ka Kwarcab',
                'predikat' => $r1['predikat'] ?? 'Tergiat Utama (A)',
                'gudep_info' => $r1['gudep_info'] ?? 'Piala Bergilir Ka Kwarcab • 42 Gudep',
                'wilayah' => $r1['wilayah'] ?? 'Wilayah I',
            ],
            'rank2' => [
                'rank' => 2,
                'title' => '#2 MADYA',
                'name' => $r2['name'] ?? 'Kwarran Babakan Madang',
                'score' => number_format((float) ($r2['skor_total'] ?? 75.25), 2),
                'badge' => $r2['predikat'] ?? 'Akreditasi A',
                'predikat' => $r2['predikat'] ?? 'Tergiat Madya (A)',
                'gudep_info' => $r2['gudep_info'] ?? 'Gudep Terakreditasi: 38 Sekolah',
                'wilayah' => $r2['wilayah'] ?? 'Wilayah V',
            ],
            'rank3' => [
                'rank' => 3,
                'title' => '#3 PRATAMA',
                'name' => $r3['name'] ?? 'Kwarran Ciawi',
                'score' => number_format((float) ($r3['skor_total'] ?? 71.70), 2),
                'badge' => $r3['predikat'] ?? 'Akreditasi A',
                'predikat' => $r3['predikat'] ?? 'Tergiat Pratama (A)',
                'gudep_info' => $r3['gudep_info'] ?? 'Gudep Terakreditasi: 35 Sekolah',
                'wilayah' => $r3['wilayah'] ?? 'Wilayah III',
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
                    ? '+'.(($activeKwarran['total_bobot'] ?? 880) - 750).' Poin Surplus'
                    : '-'.(750 - ($activeKwarran['total_bobot'] ?? 880)).' Poin Defisit',
            ],
            'verifikasi' => [
                'approved' => $activeKwarran['verifikasi']['approved'] ?? 18,
                'label' => 'VERIFIKASI ASESOR',
                'sah' => $activeKwarran['verifikasi']['sah'] ?? 18,
                'revisi' => $activeKwarran['verifikasi']['revisi'] ?? 2,
                'menunggu' => $activeKwarran['verifikasi']['menunggu'] ?? 1,
            ],
            'sync' => [
                'folders' => ($activeKwarran['documents']['folders'] ?? 21).' Berkas Tersinkron',
                'label' => 'DOKUMEN TERHUBUNG',
                'api_status' => 'Google Drive API Aktif',
                'last_sync' => $activeKwarran['documents']['last_sync'] ?? 'Sinkron 12m lalu',
            ],
            'rank' => [
                'current' => '#'.($activeKwarran['rank'] ?? 2).' '.($activeKwarran['predikat_short'] ?? 'Tergiat'),
                'label' => 'PERINGKAT SEMENTARA',
                'gap' => 'Selisih dgn Kwarran #1: '.($activeKwarran['gap_to_first'] ?? 15).' Poin',
                'zone' => $activeKwarran['zone_badge'] ?? 'Zona Emas',
            ],
        ];

        // Master Data
        $masterData = $this->getMasterData();

        // Active indicator detail
        $activeIndicator = $indicators[0] ?? [];

        $user = [
            'name' => $userName,
            'role' => $userRole,
            'avatar' => asset('images/logo_sauran.png'),
            'initials' => $initials,
        ];

        // Chart data for 40 Kwarrans (Bar chart) & Radar
        $chartData = $this->buildChartData($leaderboard);

        // Total Kwarrans count
        $total_kwarran = count($allKwarrans);

        // Assessment Year dynamically from database
        $assessmentYear = (string) (DB::table('app_md_periode')->where('flag_del', 0)->value('th_periode') ?? date('Y'));

        return view('admin', compact(
            'activeTab',
            'allKwarrans',
            'total_kwarran',
            'assessmentYear',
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
     * The official assessment categories loaded directly from app_md_bidang and app_md_indikator
     *
     * @return array<int, array<string, mixed>>
     */
    private function getCategories(): array
    {
        $bidangs = DB::table('app_md_bidang')
            ->where('flag_del', 0)
            ->orderBy('order_bidang')
            ->get();

        if ($bidangs->isEmpty()) {
            return [];
        }

        $indicatorCounts = DB::table('app_md_indikator')
            ->where('flag_del', 0)
            ->groupBy('id_bidang')
            ->select('id_bidang', DB::raw('count(*) as total'))
            ->pluck('total', 'id_bidang');

        $slugs = [
            1 => 'organisasi',
            2 => 'keuangan',
            3 => 'humas',
            4 => 'pramuka',
            5 => 'diklat',
        ];

        $icons = [
            1 => 'folder',
            2 => 'building',
            3 => 'megaphone',
            4 => 'users',
            5 => 'compass',
        ];

        return $bidangs->map(function ($b) use ($indicatorCounts, $slugs, $icons): array {
            $id = (int) $b->id_bidang;
            $slug = $slugs[$id] ?? strtolower(str_replace([' ', '-', '_'], '', (string) $b->code_bidang));
            $weight = (float) $b->bobot_bidang;

            return [
                'id' => $slug,
                'id_bidang' => $id,
                'name' => (string) $b->name_bidang,
                'code' => (string) $b->code_bidang,
                'weight' => $weight,
                'weight_label' => (fmod($weight, 1.0) === 0.0 ? (int) $weight : number_format($weight, 1)).'%',
                'icon' => $icons[$id] ?? 'folder',
                'count' => (int) ($indicatorCounts[$id] ?? 0),
            ];
        })->all();
    }

    /**
     * Resolve active Kwarran data from the unified leaderboard
     *
     * @param  array<int, array<string, mixed>>  $leaderboard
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
     * @param  array<int, array<string, mixed>>  $kwarrans
     * @return array<int, array<string, mixed>>
     */
    private function buildLeaderboard(array $kwarrans): array
    {
        // Live DB aggregation for verification and filled progress per Kwarran
        $dbStats = DB::table('app_md_penilaian')
            ->where('flag_del', 0)
            ->groupBy('id_instansi')
            ->select([
                'id_instansi',
                DB::raw('count(case when (jum_nilai0 > 0 or (url_eviden is not null and url_eviden != "")) then 1 end) as db_filled'),
                DB::raw('count(case when (val_nilai1 > 0 or jum_nilai1 > 0) then 1 end) as db_sah'),
                DB::raw('count(case when ((note_asesor is not null and note_asesor != "") and val_nilai1 = 0 and jum_nilai1 = 0) then 1 end) as db_revisi'),
            ])
            ->get()
            ->keyBy('id_instansi');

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

            $matchKwarran = collect($kwarrans)->first(function ($k) use ($item): bool {
                $kName = $k['name'] ?? '';
                $kDist = $k['district'] ?? '';
                $cleanItemName = trim(str_replace('Kwarran', '', $item['name']));

                return strcasecmp(trim($kName), trim($item['name'])) === 0
                    || strcasecmp(trim($kDist), $cleanItemName) === 0;
            });

            $instId = $matchKwarran['id_instansi'] ?? null;
            $filled = $item['filled'];
            $sah = $item['sah'];
            $revisi = $item['revisi'];
            $menunggu = $item['menunggu'];
            $folders = $item['folders'];

            if ($instId && $dbStats->has($instId)) {
                $stat = $dbStats->get($instId);
                if ($stat && ($stat->db_filled > 0 || $stat->db_sah > 0)) {
                    $filled = (int) $stat->db_filled;
                    $sah = (int) $stat->db_sah;
                    $revisi = (int) $stat->db_revisi;
                    $menunggu = max(0, $filled - $sah - $revisi);
                    $folders = max(1, $filled);
                }
            }

            $leaderboard[] = [
                'rank' => $rank,
                'id' => str_pad((string) $rank, 2, '0', STR_PAD_LEFT).'.'.str_pad((string) $rank, 2, '0', STR_PAD_LEFT),
                'id_instansi' => $instId,
                'name' => $item['name'],
                'district' => trim(str_replace('Kwarran', '', $item['name'])),
                'wilayah' => $item['wilayah'],
                'gudep_info' => 'Gudep Terakreditasi: '.$item['gudep_count'].' Sekolah',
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

            $instId = $k['id_instansi'] ?? null;
            if ($instId && $dbStats->has($instId)) {
                $stat = $dbStats->get($instId);
                if ($stat && ($stat->db_filled > 0 || $stat->db_sah > 0)) {
                    $filled = (int) $stat->db_filled;
                    $sah = (int) $stat->db_sah;
                    $revisi = (int) $stat->db_revisi;
                    $menunggu = max(0, $filled - $sah - $revisi);
                    $folders = max(1, $filled);
                }
            }

            $leaderboard[] = [
                'rank' => $rank,
                'id' => str_pad((string) $rank, 2, '0', STR_PAD_LEFT).'.'.str_pad((string) $rank, 2, '0', STR_PAD_LEFT),
                'id_instansi' => $instId,
                'name' => $name,
                'district' => $k['district'] ?? trim(str_replace('Kwarran', '', $name)),
                'wilayah' => $k['zone_label'] ?? 'Wilayah IV',
                'gudep_info' => 'Gudep Terakreditasi: '.(20 + ($rank % 16)).' Sekolah',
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
                    'last_sync' => 'Sinkron '.(15 + $rank).'m lalu',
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
        // 1. Bidang from app_md_bidang
        $bidangs = DB::table('app_md_bidang')
            ->where('flag_del', 0)
            ->orderBy('order_bidang')
            ->get()
            ->map(fn ($b): array => [
                'id' => (int) $b->id_bidang,
                'code' => (string) $b->code_bidang,
                'name' => (string) $b->name_bidang,
                'bobot' => number_format((float) $b->bobot_bidang, 2),
                'order' => (int) $b->order_bidang,
            ])
            ->all();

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

        // 5 Komisi Inti from app_md_asesor
        $komisiInti = DB::table('app_md_asesor')
            ->where('flag_del', 0)
            ->orderBy('id_asesor')
            ->get()
            ->map(fn ($a): array => [
                'id' => (int) $a->id_asesor,
                'name' => (string) $a->name_asesor,
                'jabatan' => (string) $a->jab_asesor,
                'tugas' => (string) $a->note_asesor,
            ])
            ->all();

        // 3. Configs from app_md_periode
        $periode = DB::table('app_md_periode')->where('flag_del', 0)->first();
        $thPeriode = $periode?->th_periode ?? '2026';

        $configs = [
            ['id' => 1, 'code' => 'ENTRY_MODE', 'name' => 'Mode Entry Eviden', 'value' => '1', 'status' => 'Aktif (Terbuka)'],
            ['id' => 2, 'code' => 'VERIFIKASI_MODE', 'name' => 'Mode Verifikasi Asesor', 'value' => '1', 'status' => 'Aktif (Terbuka)'],
            ['id' => 3, 'code' => 'TH_PERIODE', 'name' => 'Tahun Periode Evaluasi', 'value' => (string) $thPeriode, 'status' => 'Periode Aktif'],
        ];

        // 4. Indikators for master table view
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
     * @param  array<int, array<string, mixed>>  $leaderboard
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
     * Indicators dynamically loaded from app_md_indikator and app_md_penilaian
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function getIndicatorsGroupedByCategory(?int $kwarranId = null): array
    {
        $periode = DB::table('app_md_periode')->where('flag_del', 0)->first();
        $periodeId = $periode?->id_periode ?? 1;

        $catBidangMap = [
            'organisasi' => 1,
            'keuangan' => 2,
            'humas' => 3,
            'pramuka' => 4,
            'diklat' => 5,
        ];

        $query = DB::table('app_md_indikator as ind')
            ->where('ind.flag_del', 0)
            ->orderBy('ind.id_bidang')
            ->orderBy('ind.order_indikator');

        if ($kwarranId !== null) {
            $query->leftJoin('app_md_penilaian as pen', function ($join) use ($kwarranId, $periodeId): void {
                $join->on('pen.id_indikator', '=', 'ind.id_indikator')
                    ->where('pen.id_instansi', $kwarranId)
                    ->where('pen.id_periode', $periodeId)
                    ->where('pen.flag_del', 0);
            })->select([
                'ind.id_indikator',
                'ind.id_bidang',
                'ind.order_indikator',
                'ind.name_indikator',
                'ind.note_indikator',
                'ind.bobot_indikator',
                'pen.jum_nilai0',
                'pen.val_nilai0',
                'pen.jum_nilai1',
                'pen.val_nilai1',
                'pen.url_eviden',
                'pen.note_eviden',
                'pen.note_asesor',
            ]);
        } else {
            $query->select([
                'ind.id_indikator',
                'ind.id_bidang',
                'ind.order_indikator',
                'ind.name_indikator',
                'ind.note_indikator',
                'ind.bobot_indikator',
                DB::raw('0 as jum_nilai0'),
                DB::raw('0 as val_nilai0'),
                DB::raw('0 as jum_nilai1'),
                DB::raw('0 as val_nilai1'),
                DB::raw("'' as url_eviden"),
                DB::raw("'' as note_eviden"),
                DB::raw("'' as note_asesor"),
            ]);
        }

        $grouped = $query->get()->groupBy('id_bidang');
        $indicatorsByCategory = [];

        foreach ($catBidangMap as $catKey => $bidangId) {
            $rows = $grouped->get($bidangId, collect());
            $indicatorsByCategory[$catKey] = $rows->map(function ($row): array {
                $vol = (int) ($row->jum_nilai0 ?? 0);
                $driveUrl = (string) ($row->url_eviden ?? '');
                $hasUrl = $driveUrl !== '';
                $status = ($vol > 0 && $hasUrl) ? 'lengkap' : ($vol > 0 ? 'sebagian' : 'belum');
                $statusLabel = ($vol > 0 && $hasUrl) ? 'Lengkap' : ($vol > 0 ? 'Sebagian' : 'Belum Input');
                $statusClass = match ($status) {
                    'lengkap' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                    'sebagian' => 'bg-amber-100 text-amber-800 border border-amber-200',
                    default => 'bg-rose-50 text-rose-700 border border-rose-200',
                };

                $targetMin = 100;
                $volAsesor = (int) ($row->jum_nilai1 ?? 0);
                $valAsesor = (float) ($row->val_nilai1 ?? 0);
                $bobot = (float) $row->bobot_indikator;
                $notes = (string) ($row->note_eviden ?? '');

                return [
                    'no' => (int) $row->order_indikator,
                    'id_indikator' => (int) $row->id_indikator,
                    'code' => str_pad((string) $row->order_indikator, 2, '0', STR_PAD_LEFT),
                    'name' => (string) $row->name_indikator,
                    'full_name' => (string) $row->name_indikator,
                    'status' => $status,
                    'status_label' => $statusLabel,
                    'status_class' => $statusClass,
                    'eviden' => (string) ($row->note_indikator ?: 'Dokumen eviden dan berkas pendukung kegiatan'),
                    'bobot' => $bobot,
                    'volume' => $vol,
                    'target_min' => $targetMin,
                    'unit' => 'Dokumen / Kegiatan',
                    'percent' => $targetMin > 0 ? round(($vol / $targetMin) * 100) : 0,
                    'compliance_status' => $vol >= $targetMin ? 'Melampaui standar kuantitas' : ($vol > 0 ? 'Sebagian standar terpenuhi' : 'Belum ada dokumen yang diunggah'),
                    'drive_url' => $driveUrl,
                    'drive_permission' => $hasUrl ? 'Izin: Tautan Tersedia' : 'Belum Diatur',
                    'notes' => $notes,
                    'char_count' => mb_strlen($notes),
                    'standard_rule' => 'Meliputi berkas fisik terverifikasi, dokumen PDF sah bertanda tangan, dan tautan Google Drive resmi.',
                    'evaluator' => [
                        'validator' => 'Tim Asesor Kwarcab',
                        'volume_diakui' => $volAsesor.' dari '.$vol.' diajukan',
                        'vol_asesor' => $volAsesor,
                        'skor_final' => number_format($valAsesor, 1).' / '.number_format($bobot, 0).' Poin',
                        'status_pengesahan' => $volAsesor > 0 ? 'Sah Berita Acara' : ($vol > 0 ? 'Menunggu Verifikasi' : 'Belum Ada Eviden'),
                        'review' => (string) (($row->note_asesor ?? '') ?: ($vol > 0 ? 'Berkas sedang dalam antrean verifikasi tim penilai.' : 'Belum ada berkas pendukung yang dapat dinilai.')),
                    ],
                ];
            })->values()->all();
        }

        return $indicatorsByCategory;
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
                    'bobot' => $item['bobot'].'.00',
                    'order' => $id,
                ];
                $id++;
            }
        }

        return $flat;
    }
}
