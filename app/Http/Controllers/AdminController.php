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
            'skor' => [
                'current' => number_format((float) ($activeKwarran['skor_total'] ?? 85.40), 2),
                'max' => '100.00',
                'label' => 'AKUMULASI SKOR AKHIR',
                'subtotal_1' => number_format((float) ($activeKwarran['subtotal_bidang_1'] ?? 50.0), 2),
                'subtotal_2' => number_format((float) ($activeKwarran['subtotal_bidang_2'] ?? 35.4), 2),
            ],
            'verifikasi' => [
                'approved' => $activeKwarran['verifikasi']['approved'] ?? 18,
                'total' => $activeKwarran['progress_total'] ?? 165,
                'label' => 'PROGRES VERIFIKASI',
                'sah' => $activeKwarran['verifikasi']['sah'] ?? 18,
                'revisi' => $activeKwarran['verifikasi']['revisi'] ?? 2,
                'menunggu' => $activeKwarran['verifikasi']['menunggu'] ?? 1,
            ],
            'eviden' => [
                'filled' => $activeKwarran['progress_filled'] ?? 156,
                'total' => $activeKwarran['progress_total'] ?? 165,
                'label' => 'KELENGKAPAN EVIDEN',
                'percent' => $activeKwarran['progress_percent'] ?? 95,
                'missing' => max(0, ($activeKwarran['progress_total'] ?? 165) - ($activeKwarran['progress_filled'] ?? 156)),
            ],
            'rank' => [
                'current' => '#'.($activeKwarran['rank'] ?? 2),
                'predikat' => $activeKwarran['predikat_short'] ?? ($activeKwarran['predikat'] ?? 'Tergiat Madya'),
                'label' => 'PERINGKAT SEMENTARA',
                'gap' => ($activeKwarran['gap_to_first'] ?? 15),
                'wilayah' => $activeKwarran['wilayah'] ?? 'Wilayah V',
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

        $idMap = config('sauran.category_id_map', []);
        $definitions = collect(config('sauran.categories', []));

        return $bidangs->map(function ($b) use ($indicatorCounts, $idMap, $definitions): array {
            $id = (int) $b->id_bidang;
            $slug = $idMap[$id] ?? strtolower(str_replace([' ', '-', '_'], '', (string) $b->code_bidang));
            if ($slug === 'kepramukaan') {
                $slug = 'pramuka';
            }
            $weight = (float) $b->bobot_bidang;
            $def = $definitions->get($slug) ?? $definitions->first(fn ($c) => ($c['database_id'] ?? null) === $id);
            $group = $def['bidang_group'] ?? ($id <= 5 ? 'bidang_1' : 'bidang_2');

            return [
                'id' => $slug,
                'id_bidang' => $id,
                'name' => (string) $b->name_bidang,
                'code' => (string) $b->code_bidang,
                'weight' => $weight,
                'weight_label' => (fmod($weight, 1.0) === 0.0 ? (int) $weight : number_format($weight, 1)).'%',
                'bidang_group' => $group,
                'icon' => 'folder',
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

        $totalIndicatorsCount = (int) (DB::table('app_md_indikator')->where('flag_del', 0)->count() ?: 165);

        // Benchmarks for Top Kwarrans with Dual-Scope Evaluation (60% KEP. KWARNAS 179/2013 & 40% PETIK PH2530)
        $topBenchmarks = [
            1 => [
                'name' => 'Kwarran Rumpin',
                'wilayah' => 'Wilayah I',
                'gudep_count' => 42,
                // Bidang 1 (60%):
                'org' => 9.20,
                'keu' => 9.40,
                'hum' => 9.10,
                'pram' => 13.90,
                'dik' => 13.80,
                // Bidang 2: PETIK PH2530 (40%):
                'petik_garuda' => 3.80,
                'petik_teladan' => 3.70,
                'petik_pembina' => 2.40,
                'petik_akreditasi' => 3.80,
                'petik_abdimas' => 3.90,
                'petik_kampung' => 3.60,
                'petik_sinergitas' => 2.30,
                'petik_digital' => 3.40,
                'petik_forum' => 3.30,
                'petik_dkr' => 3.80,
                'petik_kelola' => 3.70,
                'total_bobot' => 940,
                'predikat' => 'Tergiat Utama (A)',
                'predikat_short' => 'Tergiat Utama',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'zone_badge' => 'Zona Emas',
                'gap' => 0,
                'filled' => 48,
                'sah' => 45,
                'revisi' => 2,
                'menunggu' => 1,
                'folders' => 48,
                'last_sync' => 'Sinkron 5m lalu',
            ],
            2 => [
                'name' => 'Kwarran Babakan Madang',
                'wilayah' => 'Wilayah V',
                'gudep_count' => 38,
                // Bidang 1 (60%):
                'org' => 8.80,
                'keu' => 8.90,
                'hum' => 8.60,
                'pram' => 12.80,
                'dik' => 12.50,
                // Bidang 2: PETIK PH2530 (40%):
                'petik_garuda' => 3.40,
                'petik_teladan' => 3.30,
                'petik_pembina' => 2.10,
                'petik_akreditasi' => 3.50,
                'petik_abdimas' => 3.60,
                'petik_kampung' => 3.20,
                'petik_sinergitas' => 2.10,
                'petik_digital' => 3.00,
                'petik_forum' => 2.90,
                'petik_dkr' => 3.40,
                'petik_kelola' => 3.30,
                'total_bobot' => 880,
                'predikat' => 'Tergiat Madya (A)',
                'predikat_short' => 'Tergiat Madya',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'zone_badge' => 'Zona Emas',
                'gap' => 7.7,
                'filled' => 45,
                'sah' => 41,
                'revisi' => 3,
                'menunggu' => 1,
                'folders' => 45,
                'last_sync' => 'Sinkron 12m lalu',
            ],
            3 => [
                'name' => 'Kwarran Ciawi',
                'wilayah' => 'Wilayah III',
                'gudep_count' => 35,
                // Bidang 1 (60%):
                'org' => 8.40,
                'keu' => 8.50,
                'hum' => 8.20,
                'pram' => 12.00,
                'dik' => 11.80,
                // Bidang 2: PETIK PH2530 (40%):
                'petik_garuda' => 3.10,
                'petik_teladan' => 3.00,
                'petik_pembina' => 1.90,
                'petik_akreditasi' => 3.20,
                'petik_abdimas' => 3.20,
                'petik_kampung' => 2.90,
                'petik_sinergitas' => 1.90,
                'petik_digital' => 2.70,
                'petik_forum' => 2.60,
                'petik_dkr' => 3.10,
                'petik_kelola' => 3.00,
                'total_bobot' => 815,
                'predikat' => 'Tergiat Pratama (A)',
                'predikat_short' => 'Tergiat Pratama',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'zone_badge' => 'Zona Emas',
                'gap' => 13.6,
                'filled' => 42,
                'sah' => 38,
                'revisi' => 2,
                'menunggu' => 2,
                'folders' => 42,
                'last_sync' => 'Sinkron 15m lalu',
            ],
            4 => [
                'name' => 'Kwarran Cibinong',
                'wilayah' => 'Wilayah I',
                'gudep_count' => 51,
                // Bidang 1 (60%):
                'org' => 8.10,
                'keu' => 8.20,
                'hum' => 7.90,
                'pram' => 11.60,
                'dik' => 11.30,
                // Bidang 2: PETIK PH2530 (40%):
                'petik_garuda' => 2.90,
                'petik_teladan' => 2.90,
                'petik_pembina' => 1.80,
                'petik_akreditasi' => 3.00,
                'petik_abdimas' => 3.00,
                'petik_kampung' => 2.80,
                'petik_sinergitas' => 1.80,
                'petik_digital' => 2.50,
                'petik_forum' => 2.50,
                'petik_dkr' => 2.90,
                'petik_kelola' => 2.90,
                'total_bobot' => 785,
                'predikat' => 'Akreditasi A',
                'predikat_short' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'zone_badge' => 'Zona Emas',
                'gap' => 17.0,
                'filled' => 39,
                'sah' => 35,
                'revisi' => 3,
                'menunggu' => 1,
                'folders' => 39,
                'last_sync' => 'Sinkron 20m lalu',
            ],
            5 => [
                'name' => 'Kwarran Citeureup',
                'wilayah' => 'Wilayah I',
                'gudep_count' => 33,
                // Bidang 1 (60%):
                'org' => 8.00,
                'keu' => 8.00,
                'hum' => 7.80,
                'pram' => 11.20,
                'dik' => 11.00,
                // Bidang 2: PETIK PH2530 (40%):
                'petik_garuda' => 2.80,
                'petik_teladan' => 2.80,
                'petik_pembina' => 1.70,
                'petik_akreditasi' => 2.90,
                'petik_abdimas' => 2.90,
                'petik_kampung' => 2.70,
                'petik_sinergitas' => 1.70,
                'petik_digital' => 2.40,
                'petik_forum' => 2.40,
                'petik_dkr' => 2.80,
                'petik_kelola' => 2.80,
                'total_bobot' => 765,
                'predikat' => 'Akreditasi A',
                'predikat_short' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'zone_badge' => 'Zona Perak',
                'gap' => 19.2,
                'filled' => 38,
                'sah' => 34,
                'revisi' => 3,
                'menunggu' => 1,
                'folders' => 38,
                'last_sync' => 'Sinkron 25m lalu',
            ],
            6 => [
                'name' => 'Kwarran Cileungsi',
                'wilayah' => 'Wilayah II',
                'gudep_count' => 47,
                // Bidang 1 (60%):
                'org' => 7.90,
                'keu' => 7.90,
                'hum' => 7.60,
                'pram' => 11.00,
                'dik' => 10.80,
                // Bidang 2: PETIK PH2530 (40%):
                'petik_garuda' => 2.70,
                'petik_teladan' => 2.70,
                'petik_pembina' => 1.60,
                'petik_akreditasi' => 2.80,
                'petik_abdimas' => 2.80,
                'petik_kampung' => 2.60,
                'petik_sinergitas' => 1.60,
                'petik_digital' => 2.30,
                'petik_forum' => 2.30,
                'petik_dkr' => 2.70,
                'petik_kelola' => 2.70,
                'total_bobot' => 745,
                'predikat' => 'Akreditasi A',
                'predikat_short' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'zone_badge' => 'Zona Perak',
                'gap' => 21.1,
                'filled' => 37,
                'sah' => 33,
                'revisi' => 3,
                'menunggu' => 1,
                'folders' => 37,
                'last_sync' => 'Sinkron 30m lalu',
            ],
            7 => [
                'name' => 'Kwarran Bojong Gede',
                'wilayah' => 'Wilayah I',
                'gudep_count' => 29,
                // Bidang 1 (60%):
                'org' => 7.50,
                'keu' => 7.60,
                'hum' => 7.40,
                'pram' => 10.60,
                'dik' => 10.50,
                // Bidang 2: PETIK PH2530 (40%):
                'petik_garuda' => 2.60,
                'petik_teladan' => 2.60,
                'petik_pembina' => 1.50,
                'petik_akreditasi' => 2.70,
                'petik_abdimas' => 2.70,
                'petik_kampung' => 2.50,
                'petik_sinergitas' => 1.50,
                'petik_digital' => 2.20,
                'petik_forum' => 2.20,
                'petik_dkr' => 2.60,
                'petik_kelola' => 2.60,
                'total_bobot' => 725,
                'predikat' => 'Akreditasi A',
                'predikat_short' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'zone_badge' => 'Zona Perak',
                'gap' => 23.8,
                'filled' => 35,
                'sah' => 31,
                'revisi' => 3,
                'menunggu' => 1,
                'folders' => 35,
                'last_sync' => 'Sinkron 35m lalu',
            ],
            8 => [
                'name' => 'Kwarran Gunung Putri',
                'wilayah' => 'Wilayah II',
                'gudep_count' => 39,
                // Bidang 1 (60%):
                'org' => 7.40,
                'keu' => 7.50,
                'hum' => 7.20,
                'pram' => 10.40,
                'dik' => 10.20,
                // Bidang 2: PETIK PH2530 (40%):
                'petik_garuda' => 2.50,
                'petik_teladan' => 2.50,
                'petik_pembina' => 1.50,
                'petik_akreditasi' => 2.60,
                'petik_abdimas' => 2.60,
                'petik_kampung' => 2.40,
                'petik_sinergitas' => 1.50,
                'petik_digital' => 2.10,
                'petik_forum' => 2.10,
                'petik_dkr' => 2.50,
                'petik_kelola' => 2.50,
                'total_bobot' => 705,
                'predikat' => 'Akreditasi B',
                'predikat_short' => 'Akreditasi B',
                'badge_class' => 'bg-amber-50 text-amber-800 border-amber-200',
                'zone_badge' => 'Zona Perak',
                'gap' => 25.6,
                'filled' => 34,
                'sah' => 30,
                'revisi' => 3,
                'menunggu' => 1,
                'folders' => 34,
                'last_sync' => 'Sinkron 40m lalu',
            ],
        ];

        $leaderboard = [];
        $usedNames = [];

        // Build top 8
        foreach ($topBenchmarks as $rank => $item) {
            $subtotal1 = round($item['org'] + $item['keu'] + $item['hum'] + $item['pram'] + $item['dik'], 2);
            $subtotal2 = round(
                ($item['petik_garuda'] ?? 0) +
                ($item['petik_teladan'] ?? 0) +
                ($item['petik_pembina'] ?? 0) +
                ($item['petik_akreditasi'] ?? 0) +
                ($item['petik_abdimas'] ?? 0) +
                ($item['petik_kampung'] ?? 0) +
                ($item['petik_sinergitas'] ?? 0) +
                ($item['petik_digital'] ?? 0) +
                ($item['petik_forum'] ?? 0) +
                ($item['petik_dkr'] ?? 0) +
                ($item['petik_kelola'] ?? 0),
                2
            );
            $total = round($subtotal1 + $subtotal2, 2);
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
                'subtotal_bidang_1' => $subtotal1,
                'subtotal_bidang_2' => $subtotal2,
                'scores' => [
                    'organisasi' => $item['org'],
                    'keuangan' => $item['keu'],
                    'humas' => $item['hum'],
                    'pramuka' => $item['pram'],
                    'diklat' => $item['dik'],
                    'subtotal_bidang_1' => $subtotal1,

                    'petik_garuda' => $item['petik_garuda'] ?? 0,
                    'petik_teladan' => $item['petik_teladan'] ?? 0,
                    'petik_pembina' => $item['petik_pembina'] ?? 0,
                    'petik_akreditasi' => $item['petik_akreditasi'] ?? 0,
                    'petik_abdimas' => $item['petik_abdimas'] ?? 0,
                    'petik_kampung' => $item['petik_kampung'] ?? 0,
                    'petik_sinergitas' => $item['petik_sinergitas'] ?? 0,
                    'petik_digital' => $item['petik_digital'] ?? 0,
                    'petik_forum' => $item['petik_forum'] ?? 0,
                    'petik_dkr' => $item['petik_dkr'] ?? 0,
                    'petik_kelola' => $item['petik_kelola'] ?? 0,
                    'subtotal_bidang_2' => $subtotal2,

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
                    'total' => $totalIndicatorsCount,
                    'percent' => min(100, round(($filled / $totalIndicatorsCount) * 100)),
                ],
                'progress_filled' => $filled,
                'progress_total' => $totalIndicatorsCount,
                'progress_percent' => min(100, round(($filled / $totalIndicatorsCount) * 100)),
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
                    'keuangan' => round(($item['keu'] / 10.0) * 100),
                    'humas' => round(($item['hum'] / 10.0) * 100),
                    'pramuka' => round(($item['pram'] / 15.0) * 100),
                    'diklat' => round(($item['dik'] / 15.0) * 100),
                ],
                'radar_percents_petik' => [
                    'garuda' => round((($item['petik_garuda'] ?? 0) / 4.0) * 100),
                    'teladan' => round((($item['petik_teladan'] ?? 0) / 4.0) * 100),
                    'pembina' => round((($item['petik_pembina'] ?? 0) / 2.5) * 100),
                    'akreditasi' => round((($item['petik_akreditasi'] ?? 0) / 4.0) * 100),
                    'abdimas' => round((($item['petik_abdimas'] ?? 0) / 4.0) * 100),
                    'kampung' => round((($item['petik_kampung'] ?? 0) / 4.0) * 100),
                    'sinergitas' => round((($item['petik_sinergitas'] ?? 0) / 2.5) * 100),
                    'digital' => round((($item['petik_digital'] ?? 0) / 3.5) * 100),
                    'forum' => round((($item['petik_forum'] ?? 0) / 3.5) * 100),
                    'dkr' => round((($item['petik_dkr'] ?? 0) / 4.0) * 100),
                    'kelola' => round((($item['petik_kelola'] ?? 0) / 4.0) * 100),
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
            $org = round(7.0 * $factor, 2);
            $keu = round(7.2 * $factor, 2);
            $hum = round(6.9 * $factor, 2);
            $pram = round(9.8 * $factor, 2);
            $dik = round(9.5 * $factor, 2);
            $subtotal1 = round($org + $keu + $hum + $pram + $dik, 2);

            $petik_garuda = round(2.4 * $factor, 2);
            $petik_teladan = round(2.4 * $factor, 2);
            $petik_pembina = round(1.5 * $factor, 2);
            $petik_akreditasi = round(2.5 * $factor, 2);
            $petik_abdimas = round(2.5 * $factor, 2);
            $petik_kampung = round(2.3 * $factor, 2);
            $petik_sinergitas = round(1.5 * $factor, 2);
            $petik_digital = round(2.0 * $factor, 2);
            $petik_forum = round(2.0 * $factor, 2);
            $petik_dkr = round(2.4 * $factor, 2);
            $petik_kelola = round(2.4 * $factor, 2);
            $subtotal2 = round($petik_garuda + $petik_teladan + $petik_pembina + $petik_akreditasi + $petik_abdimas + $petik_kampung + $petik_sinergitas + $petik_digital + $petik_forum + $petik_dkr + $petik_kelola, 2);
            $total = round($subtotal1 + $subtotal2, 2);
            $totalBobot = round($total * 10);

            $predikat = $total >= 70.0 ? 'Akreditasi A' : ($total >= 55.0 ? 'Akreditasi B' : 'Akreditasi C');
            $predikatShort = $predikat;
            $badgeClass = $total >= 70.0
                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                : ($total >= 55.0 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-stone-100 text-stone-700 border-stone-200');

            $zoneBadge = $rank <= 15 ? 'Zona Perak' : 'Zona Perunggu';
            $gap = round(93.10 - $total, 1);
            $filled = max(18, round(36 * $factor));
            $sah = max(15, round(32 * $factor));
            $revisi = max(1, round(5 * (1 - $factor)));
            $menunggu = max(0, round(3 * (1 - $factor)));
            $folders = max(18, round(36 * $factor));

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
                'subtotal_bidang_1' => $subtotal1,
                'subtotal_bidang_2' => $subtotal2,
                'scores' => [
                    'organisasi' => $org,
                    'keuangan' => $keu,
                    'humas' => $hum,
                    'pramuka' => $pram,
                    'diklat' => $dik,
                    'subtotal_bidang_1' => $subtotal1,

                    'petik_garuda' => $petik_garuda,
                    'petik_teladan' => $petik_teladan,
                    'petik_pembina' => $petik_pembina,
                    'petik_akreditasi' => $petik_akreditasi,
                    'petik_abdimas' => $petik_abdimas,
                    'petik_kampung' => $petik_kampung,
                    'petik_sinergitas' => $petik_sinergitas,
                    'petik_digital' => $petik_digital,
                    'petik_forum' => $petik_forum,
                    'petik_dkr' => $petik_dkr,
                    'petik_kelola' => $petik_kelola,
                    'subtotal_bidang_2' => $subtotal2,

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
                    'total' => $totalIndicatorsCount,
                    'percent' => min(100, round(($filled / $totalIndicatorsCount) * 100)),
                ],
                'progress_filled' => $filled,
                'progress_total' => $totalIndicatorsCount,
                'progress_percent' => min(100, round(($filled / $totalIndicatorsCount) * 100)),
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
                    'keuangan' => round(($keu / 10.0) * 100),
                    'humas' => round(($hum / 10.0) * 100),
                    'pramuka' => round(($pram / 15.0) * 100),
                    'diklat' => round(($dik / 15.0) * 100),
                ],
                'radar_percents_petik' => [
                    'garuda' => round(($petik_garuda / 4.0) * 100),
                    'teladan' => round(($petik_teladan / 4.0) * 100),
                    'pembina' => round(($petik_pembina / 2.5) * 100),
                    'akreditasi' => round(($petik_akreditasi / 4.0) * 100),
                    'abdimas' => round(($petik_abdimas / 4.0) * 100),
                    'kampung' => round(($petik_kampung / 4.0) * 100),
                    'sinergitas' => round(($petik_sinergitas / 2.5) * 100),
                    'digital' => round(($petik_digital / 3.5) * 100),
                    'forum' => round(($petik_forum / 3.5) * 100),
                    'dkr' => round(($petik_dkr / 4.0) * 100),
                    'kelola' => round(($petik_kelola / 4.0) * 100),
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

        $idMap = config('sauran.category_id_map', [
            1 => 'organisasi',
            2 => 'keuangan',
            3 => 'humas',
            4 => 'pramuka',
            5 => 'diklat',
        ]);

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

        foreach ($idMap as $bidangId => $catKey) {
            $slug = $catKey === 'kepramukaan' ? 'pramuka' : $catKey;
            $rows = $grouped->get($bidangId, collect());
            $indicatorsByCategory[$slug] = $rows->map(function ($row): array {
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
