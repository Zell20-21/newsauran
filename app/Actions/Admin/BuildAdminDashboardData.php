<?php

namespace App\Actions\Admin;

use App\Models\Periode;
use App\Support\SauranData;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BuildAdminDashboardData
{
    /**
     * Default score keys aligned with 16 bidangs (5 Kwarnas 60% + 11 Petik 40%)
     *
     * @var array<int, string>
     */
    private const BIDANG_SCORE_KEYS = [
        1 => 'organisasi',
        2 => 'keuangan',
        3 => 'humas',
        4 => 'pramuka',
        5 => 'diklat',
        6 => 'petik_garuda',
        7 => 'petik_teladan',
        8 => 'petik_pembina',
        9 => 'petik_akreditasi',
        10 => 'petik_abdimas',
        11 => 'petik_kampung',
        12 => 'petik_sinergitas',
        13 => 'petik_digital',
        14 => 'petik_forum',
        15 => 'petik_dkr',
        16 => 'petik_kelola',
    ];

    /**
     * Build aggregated dashboard dataset for Admin Super.
     *
     * @param  int|null  $requestedYear  Year of assessment activity (e.g. 2026 even if current calendar is 2027)
     * @param  string|null  $requestedKwartir  'kwarcab' or kwarran name/id
     * @param  string  $scoreType  'verifikasi' (default) or 'mandiri'
     * @return array<string, mixed>
     */
    public function handle(
        ?int $requestedYear = null,
        ?string $requestedKwartir = 'kwarcab',
        string $scoreType = 'verifikasi',
    ): array {
        $scoreType = in_array($scoreType, ['mandiri', 'verifikasi'], true) ? $scoreType : 'verifikasi';

        // 1. Resolve Periods from Database via single Periode resolver
        $resolvedPeriod = Periode::resolveWithAvailable($requestedYear);
        $periods = $resolvedPeriod['periods'];
        $activeConfigYear = $resolvedPeriod['activeYear'];
        $selectedPeriod = $resolvedPeriod['selected'];
        $selectedPeriodId = $selectedPeriod ? (int) $selectedPeriod->id_periode : 1;
        $selectedPeriodYear = $resolvedPeriod['selectedYear'];

        // 2. Load 16 Bidangs & Indicator Max Points
        $bidangs = DB::table('app_md_bidang')
            ->where('flag_del', 0)
            ->orderBy('order_bidang')
            ->orderBy('id_bidang')
            ->get();

        $bidangMaxPoints = DB::table('app_md_indikator')
            ->where('flag_del', 0)
            ->groupBy('id_bidang')
            ->select([
                'id_bidang',
                DB::raw('COALESCE(SUM(bobot_indikator), 0) as max_pts'),
                DB::raw('COUNT(*) as cnt'),
            ])
            ->get()
            ->keyBy('id_bidang');

        $totalIndicatorsCount = (int) ($bidangMaxPoints->sum('cnt') ?: 165);

        // 3. Load 40 Kwarrans
        $rawKwarrans = SauranData::getKwarranList();
        if (empty($rawKwarrans)) {
            $rawKwarrans = SauranData::getFallbackKwarranList();
        }

        // 4. Query Assessment Data from app_md_penilaian for Selected Period
        $penilaianSums = DB::table('app_md_penilaian as pen')
            ->join('app_md_indikator as ind', function ($join): void {
                $join->on('ind.id_indikator', '=', 'pen.id_indikator')
                    ->where('ind.flag_del', 0);
            })
            ->where('pen.id_periode', $selectedPeriodId)
            ->where('pen.flag_del', 0)
            ->groupBy('pen.id_instansi', 'ind.id_bidang')
            ->select([
                'pen.id_instansi',
                'ind.id_bidang',
                DB::raw('COALESCE(SUM(pen.val_nilai0), 0) as sum_self'),
                DB::raw('COALESCE(SUM(pen.val_nilai1), 0) as sum_asesor'),
            ])
            ->get()
            ->groupBy('id_instansi');

        $dbStats = DB::table('app_md_penilaian as pen')
            ->join('app_md_indikator as ind', function ($join): void {
                $join->on('ind.id_indikator', '=', 'pen.id_indikator')
                    ->where('ind.flag_del', 0);
            })
            ->where('pen.id_periode', $selectedPeriodId)
            ->where('pen.flag_del', 0)
            ->groupBy('pen.id_instansi')
            ->select([
                'pen.id_instansi',
                DB::raw("COUNT(CASE WHEN (pen.jum_nilai0 > 0 OR pen.val_nilai0 > 0 OR (pen.url_eviden IS NOT NULL AND pen.url_eviden != '')) THEN 1 END) as db_filled"),
                DB::raw('COUNT(CASE WHEN (pen.val_nilai1 > 0 OR pen.jum_nilai1 > 0) THEN 1 END) as db_sah'),
                DB::raw("COUNT(CASE WHEN ((pen.note_asesor IS NOT NULL AND pen.note_asesor != '') AND pen.val_nilai1 = 0 AND pen.jum_nilai1 = 0) THEN 1 END) as db_revisi"),
            ])
            ->get()
            ->keyBy('id_instansi');

        // Precompute peak points per bidang across active Kwarrans for the selected period
        $activeInstansiIds = array_values(array_filter(array_map(static fn (array $k): ?int => $k['id_instansi'] ?? null, $rawKwarrans)));
        $peakSelfByBidang = [];
        $peakVerifByBidang = [];
        foreach ($activeInstansiIds as $instId) {
            foreach ($penilaianSums->get($instId, collect()) as $row) {
                $bId = (int) $row->id_bidang;
                $sSelf = round(max(0.0, (float) $row->sum_self), 2);
                $sVerif = round(max(0.0, (float) $row->sum_asesor), 2);
                if ($sSelf > ($peakSelfByBidang[$bId] ?? 0.0)) {
                    $peakSelfByBidang[$bId] = $sSelf;
                }
                if ($sVerif > ($peakVerifByBidang[$bId] ?? 0.0)) {
                    $peakVerifByBidang[$bId] = $sVerif;
                }
            }
        }

        $categories = $this->buildCategoriesMap($bidangs, $bidangMaxPoints, $peakSelfByBidang, $peakVerifByBidang);

        // 5. Build 40 Kwarran Metrics for both Verifikasi and Mandiri
        $leaderboard = [];
        $totalKwarrans = count($rawKwarrans);

        // Sum counters for Kwarcab average
        $sumBidangScores = array_fill_keys(array_values(self::BIDANG_SCORE_KEYS), 0.0);
        $totalSumB1 = 0.0;
        $totalSumB2 = 0.0;
        $totalSumAll = 0.0;
        $totalFilledCount = 0;
        $totalSahCount = 0;
        $totalRevisiCount = 0;

        foreach ($rawKwarrans as $k) {
            $instId = $k['id_instansi'] ?? null;
            $name = (string) ($k['name'] ?? '');
            $instSums = $instId !== null
                ? ($penilaianSums->get($instId, collect())->keyBy('id_bidang'))
                : collect();

            $scoresMandiri = [];
            $scoresVerifikasi = [];
            $subtotal1Mandiri = 0.0;
            $subtotal2Mandiri = 0.0;
            $subtotal1Verifikasi = 0.0;
            $subtotal2Verifikasi = 0.0;

            foreach ($bidangs as $bidang) {
                $bidangId = (int) $bidang->id_bidang;
                $scoreKey = self::BIDANG_SCORE_KEYS[$bidangId] ?? ('bidang_'.$bidangId);
                $weight = (float) $bidang->bobot_bidang;

                $rawSelf = round(max(0.0, (float) ($instSums->get($bidangId)?->sum_self ?? 0)), 2);
                $rawAsesor = round(max(0.0, (float) ($instSums->get($bidangId)?->sum_asesor ?? 0)), 2);
                $peakSelf = max($rawSelf, (float) ($peakSelfByBidang[$bidangId] ?? 0.0));
                $peakVerif = max($rawAsesor, (float) ($peakVerifByBidang[$bidangId] ?? 0.0));

                $scoreM = SauranData::weightedCategoryScore($rawSelf, $peakSelf, $weight);
                $scoreV = SauranData::weightedCategoryScore($rawAsesor, $peakVerif, $weight);

                $scoresMandiri[$scoreKey] = $scoreM;
                $scoresVerifikasi[$scoreKey] = $scoreV;

                $isGroup1 = $bidangId <= 5 || in_array((string) ($bidang->group_bidang ?? 'bidang_1'), ['bidang_1', '1', '60%'], true);
                if ($isGroup1) {
                    $subtotal1Mandiri += $scoreM;
                    $subtotal1Verifikasi += $scoreV;
                } else {
                    $subtotal2Mandiri += $scoreM;
                    $subtotal2Verifikasi += $scoreV;
                }
            }

            $subtotal1Mandiri = round($subtotal1Mandiri, 2);
            $subtotal2Mandiri = round($subtotal2Mandiri, 2);
            $totalMandiri = round($subtotal1Mandiri + $subtotal2Mandiri, 2);

            $subtotal1Verifikasi = round($subtotal1Verifikasi, 2);
            $subtotal2Verifikasi = round($subtotal2Verifikasi, 2);
            $totalVerifikasi = round($subtotal1Verifikasi + $subtotal2Verifikasi, 2);

            // Active score based on user-chosen scoreType
            $isMandiri = $scoreType === 'mandiri';
            $activeScores = $isMandiri ? $scoresMandiri : $scoresVerifikasi;
            $activeSubtotal1 = $isMandiri ? $subtotal1Mandiri : $subtotal1Verifikasi;
            $activeSubtotal2 = $isMandiri ? $subtotal2Mandiri : $subtotal2Verifikasi;
            $activeTotal = $isMandiri ? $totalMandiri : $totalVerifikasi;

            // Add to Kwarcab aggregate accumulation
            foreach ($activeScores as $key => $val) {
                if (isset($sumBidangScores[$key])) {
                    $sumBidangScores[$key] += $val;
                }
            }
            $totalSumB1 += $activeSubtotal1;
            $totalSumB2 += $activeSubtotal2;
            $totalSumAll += $activeTotal;

            $stat = $instId !== null ? $dbStats->get($instId) : null;
            $filled = $stat ? (int) $stat->db_filled : 0;
            $sah = $stat ? (int) $stat->db_sah : 0;
            $revisi = $stat ? (int) $stat->db_revisi : 0;
            $menunggu = max(0, $filled - $sah - $revisi);

            $totalFilledCount += $filled;
            $totalSahCount += $sah;
            $totalRevisiCount += $revisi;

            $activeScores['subtotal_bidang_1'] = $activeSubtotal1;
            $activeScores['subtotal_bidang_2'] = $activeSubtotal2;
            $activeScores['total'] = $activeTotal;

            $leaderboard[] = [
                'rank' => 0,
                'id' => (string) ($k['id'] ?? ('kwarran_'.$instId)),
                'id_instansi' => $instId,
                'name' => $name,
                'district' => $k['district'] ?? trim(str_replace('Kwarran', '', $name)),
                'wilayah' => $k['zone_label'] ?? ($k['wilayah'] ?? 'Wilayah I'),
                'gudep_info' => (string) ($k['address'] ?? ($k['zone_label'] ?? '')),
                'total_bobot' => (int) round($activeTotal * 10),
                'subtotal_bidang_1' => $activeSubtotal1,
                'subtotal_bidang_2' => $activeSubtotal2,
                'subtotal_bidang_1_mandiri' => $subtotal1Mandiri,
                'subtotal_bidang_2_mandiri' => $subtotal2Mandiri,
                'subtotal_bidang_1_verifikasi' => $subtotal1Verifikasi,
                'subtotal_bidang_2_verifikasi' => $subtotal2Verifikasi,
                'scores' => $activeScores,
                'scores_mandiri' => $scoresMandiri,
                'scores_verifikasi' => $scoresVerifikasi,
                'skor_total' => $activeTotal,
                'skor_mandiri' => $totalMandiri,
                'skor_verifikasi' => $totalVerifikasi,
                'predikat' => 'Belum Dinilai',
                'predikat_short' => 'Belum Dinilai',
                'badge_class' => 'bg-stone-100 text-stone-600 border-stone-200',
                'zone_badge' => 'Zona Pembinaan',
                'gap_to_first' => 0.0,
                'progress' => [
                    'filled' => $filled,
                    'total' => $totalIndicatorsCount,
                    'percent' => min(100, round(($filled / $totalIndicatorsCount) * 100)),
                ],
                'progress_filled' => $filled,
                'progress_total' => $totalIndicatorsCount,
                'progress_percent' => min(100, round(($filled / $totalIndicatorsCount) * 100)),
                'verifikasi' => [
                    'approved' => $sah,
                    'sah' => $sah,
                    'revisi' => $revisi,
                    'menunggu' => $menunggu,
                ],
                'documents' => [
                    'folders' => $filled,
                    'status' => $filled > 0 ? 'Tautan Terisi' : 'Belum Ada Berkas',
                ],
            ];
        }

        // Sort Leaderboard by Active Total Score descending
        usort($leaderboard, function (array $a, array $b): int {
            $cmpScore = ($b['skor_total'] <=> $a['skor_total']);
            if ($cmpScore !== 0) {
                return $cmpScore;
            }

            return $b['progress_filled'] <=> $a['progress_filled'];
        });

        // Assign Rank & Predikat
        $topScore = (float) ($leaderboard[0]['skor_total'] ?? 100.0);
        foreach ($leaderboard as $index => &$item) {
            $rank = $index + 1;
            $item['rank'] = $rank;
            $item['gap_to_first'] = round(max(0.0, $topScore - (float) $item['skor_total']), 2);

            if ($item['skor_total'] <= 0.0) {
                $item['predikat'] = 'Belum Dinilai';
                $item['predikat_short'] = 'Belum Dinilai';
                $item['badge_class'] = 'bg-stone-100 text-stone-600 border-stone-200';
            } elseif ($rank === 1) {
                $item['predikat'] = 'Tergiat I (Utama)';
                $item['predikat_short'] = 'Tergiat Utama';
                $item['badge_class'] = 'bg-sand/60 text-sage border-sage/40 font-black';
            } elseif ($rank === 2) {
                $item['predikat'] = 'Tergiat II (Madya)';
                $item['predikat_short'] = 'Tergiat Madya';
                $item['badge_class'] = 'bg-stone-200 text-stone-800 border-stone-300 font-bold';
            } elseif ($rank === 3) {
                $item['predikat'] = 'Tergiat III (Pratama)';
                $item['predikat_short'] = 'Tergiat Pratama';
                $item['badge_class'] = 'bg-stone-100 text-stone-700 border-stone-200 font-bold';
            } elseif ($rank <= 10) {
                $item['predikat'] = 'Harapan #'.$rank;
                $item['predikat_short'] = 'Harapan';
                $item['badge_class'] = 'bg-stone-50 text-stone-600 border-stone-200';
            } else {
                $item['predikat'] = 'Peringkat #'.$rank;
                $item['predikat_short'] = '#'.$rank;
                $item['badge_class'] = 'bg-stone-50 text-stone-500 border-stone-200';
            }
        }
        unset($item);

        // 6. Build Kwarcab Average Profile (Sekabupaten)
        $kwarcabScores = [];
        $divisor = max(1, $totalKwarrans);
        foreach ($sumBidangScores as $bKey => $sumVal) {
            $kwarcabScores[$bKey] = round($sumVal / $divisor, 2);
        }

        $kwarcabSubtotal1 = round($totalSumB1 / $divisor, 2);
        $kwarcabSubtotal2 = round($totalSumB2 / $divisor, 2);
        $kwarcabTotal = round($totalSumAll / $divisor, 2);

        $kwarcabScores['subtotal_bidang_1'] = $kwarcabSubtotal1;
        $kwarcabScores['subtotal_bidang_2'] = $kwarcabSubtotal2;
        $kwarcabScores['total'] = $kwarcabTotal;

        $kwarcabProfile = [
            'id' => 'kwarcab',
            'id_instansi' => 0,
            'name' => 'Kwarcab Kabupaten Bogor',
            'display_name' => 'Kwarcab Kabupaten Bogor (Rata-rata 40 Kwarran)',
            'district' => 'Kabupaten Bogor',
            'wilayah' => 'Rata-rata 40 Kwarran',
            'gudep_info' => 'Gedung Graha Pandu Kwarcab Kabupaten Bogor',
            'skor_total' => $kwarcabTotal,
            'subtotal_bidang_1' => $kwarcabSubtotal1,
            'subtotal_bidang_2' => $kwarcabSubtotal2,
            'scores' => $kwarcabScores,
            'is_kwarcab' => true,
            'rank' => '-',
            'predikat' => 'Rata-rata Evaluasi Kabupaten',
            'predikat_short' => 'Rata-rata Sekabupaten',
            'badge_class' => 'bg-sage/10 text-sage border-sage/30 font-bold',
            'progress_filled' => (int) round($totalFilledCount / $divisor),
            'progress_total' => $totalIndicatorsCount,
            'progress_percent' => min(100, (int) round(($totalFilledCount / ($divisor * $totalIndicatorsCount)) * 100)),
            'verifikasi' => [
                'approved' => (int) round($totalSahCount / $divisor),
                'sah' => (int) round($totalSahCount / $divisor),
                'revisi' => (int) round($totalRevisiCount / $divisor),
                'menunggu' => max(0, (int) round(($totalFilledCount - $totalSahCount - $totalRevisiCount) / $divisor)),
            ],
            'documents' => [
                'folders' => (int) round($totalFilledCount / $divisor),
                'status' => 'Data Teragregasi',
            ],
        ];

        // 7. Resolve Active Kwartir Selection (Default: Kwarcab)
        $isKwarcab = true;
        $activeProfile = $kwarcabProfile;

        $rawRequested = trim((string) $requestedKwartir);
        if ($rawRequested !== '' && strtolower($rawRequested) !== 'kwarcab' && strtolower($rawRequested) !== 'all') {
            $found = null;
            foreach ($leaderboard as $k) {
                if (
                    strcasecmp(trim($k['name']), $rawRequested) === 0
                    || strcasecmp(trim((string) ($k['district'] ?? '')), $rawRequested) === 0
                    || (string) ($k['id_instansi'] ?? '') === $rawRequested
                    || (string) ($k['id'] ?? '') === $rawRequested
                ) {
                    $found = $k;
                    break;
                }
            }
            if ($found) {
                $isKwarcab = false;
                $found['is_kwarcab'] = false;
                $activeProfile = $found;
            }
        }

        // 8. If a Kwarran is active, load its 165 indicators with verification status
        $kwarranIndicatorDetails = [];
        if (! $isKwarcab && ! empty($activeProfile['id_instansi'])) {
            $kwarranIndicatorDetails = $this->getKwarranIndicatorsGrouped(
                (int) $activeProfile['id_instansi'],
                $selectedPeriodId,
            );
        }

        // Top 3 for Dashboard Podium cards
        $top3 = [
            'rank1' => [
                'rank' => 1,
                'title' => 'TERGIAT UTAMA',
                'name' => $leaderboard[0]['name'] ?? '-',
                'score' => number_format((float) ($leaderboard[0]['skor_total'] ?? 0), 2),
                'badge' => $leaderboard[0]['predikat'] ?? 'Belum Dinilai',
                'predikat' => $leaderboard[0]['predikat'] ?? 'Tergiat Utama',
                'wilayah' => $leaderboard[0]['wilayah'] ?? '-',
            ],
            'rank2' => [
                'rank' => 2,
                'title' => '#2 MADYA',
                'name' => $leaderboard[1]['name'] ?? '-',
                'score' => number_format((float) ($leaderboard[1]['skor_total'] ?? 0), 2),
                'badge' => $leaderboard[1]['predikat'] ?? 'Belum Dinilai',
                'predikat' => $leaderboard[1]['predikat'] ?? 'Tergiat Madya',
                'wilayah' => $leaderboard[1]['wilayah'] ?? '-',
            ],
            'rank3' => [
                'rank' => 3,
                'title' => '#3 PRATAMA',
                'name' => $leaderboard[2]['name'] ?? '-',
                'score' => number_format((float) ($leaderboard[2]['skor_total'] ?? 0), 2),
                'badge' => $leaderboard[2]['predikat'] ?? 'Belum Dinilai',
                'predikat' => $leaderboard[2]['predikat'] ?? 'Tergiat Pratama',
                'wilayah' => $leaderboard[2]['wilayah'] ?? '-',
            ],
        ];

        return [
            'periods' => $periods->map(fn ($p) => [
                'id_periode' => (int) $p->id_periode,
                'th_periode' => (int) $p->th_periode,
                'name_periode' => (string) $p->name_periode,
                'is_active' => (int) $p->th_periode === $activeConfigYear,
                'is_selected' => (int) $p->th_periode === $selectedPeriodYear,
            ])->values()->all(),
            'selectedPeriod' => [
                'id_periode' => $selectedPeriodId,
                'th_periode' => $selectedPeriodYear,
                'name_periode' => (string) ($selectedPeriod->name_periode ?? 'Evaluasi '.$selectedPeriodYear),
                'is_active' => $selectedPeriodYear === $activeConfigYear,
            ],
            'activeConfigYear' => $activeConfigYear,
            'selectedYear' => $selectedPeriodYear,
            'scoreType' => $scoreType,
            'categories' => $categories,
            'leaderboard' => $leaderboard,
            'kwarcabProfile' => $kwarcabProfile,
            'activeProfile' => $activeProfile,
            'isKwarcab' => $isKwarcab,
            'kwarranIndicatorDetails' => $kwarranIndicatorDetails,
            'top3' => $top3,
            'totalKwarrans' => $totalKwarrans,
        ];
    }

    /**
     * Map categories with real database weights and indicator counts.
     *
     * @param  Collection<int, object>  $bidangs
     * @param  Collection<int|string, object>  $bidangMaxPoints
     * @param  array<int, float>  $peakSelfByBidang
     * @param  array<int, float>  $peakVerifByBidang
     * @return array<int, array<string, mixed>>
     */
    private function buildCategoriesMap(
        Collection $bidangs,
        Collection $bidangMaxPoints,
        array $peakSelfByBidang = [],
        array $peakVerifByBidang = [],
    ): array {
        $idMap = config('sauran.category_id_map', []);

        return $bidangs->map(function (object $b) use ($idMap, $bidangMaxPoints, $peakSelfByBidang, $peakVerifByBidang): array {
            $id = (int) $b->id_bidang;
            $slug = self::BIDANG_SCORE_KEYS[$id] ?? ($idMap[$id] ?? 'bidang_'.$id);
            $weight = (float) $b->bobot_bidang;
            $group = $id <= 5 || in_array((string) ($b->group_bidang ?? 'bidang_1'), ['bidang_1', '1', '60%'], true)
                ? 'bidang_1'
                : 'bidang_2';

            return [
                'id' => $slug,
                'id_bidang' => $id,
                'key' => $slug,
                'name' => (string) $b->name_bidang,
                'code' => (string) $b->code_bidang,
                'weight' => $weight,
                'weight_label' => (fmod($weight, 1.0) === 0.0 ? (int) $weight : number_format($weight, 1)).'%',
                'peak_points_mandiri' => (float) ($peakSelfByBidang[$id] ?? 0.0),
                'peak_points_akhir' => (float) ($peakVerifByBidang[$id] ?? 0.0),
                'bidang_group' => $group,
                'count' => (int) ($bidangMaxPoints->get($id)?->cnt ?? 0),
            ];
        })->all();
    }

    /**
     * Fetch detailed indicators for a specific kwarran, grouped by id_bidang.
     *
     * @return array<int, array<int, array<string, mixed>>>
     */
    private function getKwarranIndicatorsGrouped(int $kwarranId, int $periodeId): array
    {
        return DB::table('app_md_indikator as ind')
            ->leftJoin('app_md_penilaian as pen', function ($join) use ($kwarranId, $periodeId): void {
                $join->on('pen.id_indikator', '=', 'ind.id_indikator')
                    ->where('pen.id_instansi', $kwarranId)
                    ->where('pen.id_periode', $periodeId)
                    ->where('pen.flag_del', 0);
            })
            ->where('ind.flag_del', 0)
            ->orderBy('ind.id_bidang')
            ->orderBy('ind.order_indikator')
            ->select([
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
            ])
            ->get()
            ->groupBy('id_bidang')
            ->map(fn (Collection $items) => $items->map(fn ($row) => [
                'id_indikator' => (int) $row->id_indikator,
                'id_bidang' => (int) $row->id_bidang,
                'order' => (int) $row->order_indikator,
                'name' => (string) $row->name_indikator,
                'note' => (string) ($row->note_indikator ?? ''),
                'bobot' => max(0.0, round((float) $row->bobot_indikator, 2)),
                'volume_mandiri' => max(0.0, round((float) ($row->jum_nilai0 ?? 0), 2)),
                'nilai_mandiri' => max(0.0, round((float) ($row->val_nilai0 ?? 0), 2)),
                'volume_verifikasi' => max(0.0, round((float) ($row->jum_nilai1 ?? 0), 2)),
                'nilai_verifikasi' => max(0.0, round((float) ($row->val_nilai1 ?? 0), 2)),
                'url_eviden' => (string) ($row->url_eviden ?? ''),
                'note_eviden' => (string) ($row->note_eviden ?? ''),
                'note_asesor' => (string) ($row->note_asesor ?? ''),
                'status_verifikasi' => ((float) ($row->val_nilai1 ?? 0) > 0.0 || (float) ($row->jum_nilai1 ?? 0) > 0.0)
                    ? 'sah'
                    : (! empty($row->note_asesor) ? 'revisi' : 'menunggu'),
            ])->values()->all())
            ->all();
    }
}
