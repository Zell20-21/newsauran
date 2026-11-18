<?php

namespace App\Actions\Assessment;

use App\Models\Periode;
use App\Models\Predikat;
use App\Models\SysConfig;
use App\Support\SauranData;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BuildDashboardData
{
    public function __construct(
        private readonly ResolveAsesorScope $scopeResolver = new ResolveAsesorScope,
    ) {}

    /**
     * @param  array<string, mixed>  $principal
     * @return array<string, mixed>
     */
    public function handle(
        string $role,
        array $principal,
        ?string $requestedKwarran,
        string $requestedForm,
        ?string $requestedMode,
        ?int $requestedYear = null,
    ): array {
        $allowedInstansiIds = $role === 'asesor'
            ? $this->scopeResolver->allowedInstansiIdsForPrincipal($principal)
            : null;
        $isScopedAsesor = $role === 'asesor' && $allowedInstansiIds !== null;

        $kwarrans = $this->kwarrans($allowedInstansiIds);

        if ($kwarrans->isEmpty()) {
            if ($isScopedAsesor) {
                throw new AuthorizationException('Akun asesor ini belum memiliki wilayah penugasan Kwartir Ranting aktif.');
            }

            throw new RuntimeException('Tidak ada instansi Kwartir Ranting aktif.');
        }

        $selected = $role === 'kwarran'
            ? (string) ($principal['id_instansi'] ?? $principal['id'] ?? '')
            : ($requestedKwarran ?: (string) $kwarrans->first()['id_instansi']);
        $activeKwarran = $kwarrans->first(fn (array $kwarran): bool => in_array($selected, [
            (string) $kwarran['id'],
            (string) $kwarran['id_instansi'],
            (string) $kwarran['code'],
        ], true));

        if ($activeKwarran === null) {
            if ($isScopedAsesor) {
                throw new AuthorizationException('Kwartir Ranting yang diminta berada di luar wilayah penugasan Anda.');
            }

            throw new NotFoundHttpException('Instansi Kwartir Ranting yang dipilih tidak ditemukan.');
        }

        $resolvedPeriod = Periode::resolveWithAvailable($requestedYear);
        $periode = $resolvedPeriod['selected'];

        if ($periode === null) {
            throw new RuntimeException('Periode penilaian aktif tidak tersedia.');
        }

        $bidangs = DB::table('app_md_bidang')
            ->where('flag_del', 0)
            ->orderBy('order_bidang')
            ->orderBy('id_bidang')
            ->get();

        if ($bidangs->isEmpty()) {
            throw new RuntimeException('Bidang penilaian aktif tidak tersedia.');
        }

        $indicatorRows = DB::table('app_md_indikator as indikator')
            ->leftJoin('app_md_penilaian as penilaian', function ($join) use ($activeKwarran, $periode): void {
                $join->on('penilaian.id_indikator', '=', 'indikator.id_indikator')
                    ->where('penilaian.id_instansi', $activeKwarran['id_instansi'])
                    ->where('penilaian.id_periode', $periode->id_periode)
                    ->where('penilaian.flag_del', 0);
            })
            ->where('indikator.flag_del', 0)
            ->orderBy('indikator.id_bidang')
            ->orderBy('indikator.order_indikator')
            ->select([
                'indikator.id_indikator',
                'indikator.id_bidang',
                'indikator.order_indikator',
                'indikator.name_indikator',
                'indikator.note_indikator',
                'indikator.bobot_indikator',
                'penilaian.jum_nilai0',
                'penilaian.val_nilai0',
                'penilaian.jum_nilai1',
                'penilaian.val_nilai1',
                'penilaian.url_eviden',
                'penilaian.note_eviden',
                'penilaian.note_asesor',
            ])
            ->get()
            ->groupBy('id_bidang');

        $peakByBidang = SauranData::peakPointsByBidang((int) $periode->id_periode);

        [$categories, $indicatorsSelf, $indicatorsFinal, $scoresSelf, $scoresFinal, $pointsSelf, $pointsFinal, $evidence] =
            $this->mapAssessmentData($bidangs, $indicatorRows, $peakByBidang);

        $form = $requestedForm === 'entry_eviden' ? 'entry_eviden' : 'dashboard';
        $defaultMode = $role === 'asesor' ? '2026_final' : '2026_self';
        $mode = in_array($requestedMode, ['2026_self', '2026_final'], true)
            ? $requestedMode
            : $defaultMode;
        $isFinal = $mode === '2026_final';

        $weight1 = 0.0;
        $weight2 = 0.0;
        foreach ($categories as $cat) {
            if (($cat['bidang_group'] ?? 'bidang_1') === 'bidang_2') {
                $weight2 += (float) ($cat['weight'] ?? 0);
            } else {
                $weight1 += (float) ($cat['weight'] ?? 0);
            }
        }

        [$asesorLeaderboard, $predikatRules] = $role === 'asesor'
            ? $this->buildAsesorLeaderboard($kwarrans, $bidangs, (int) $periode->id_periode)
            : [[], []];

        return [
            'kwarrans' => $kwarrans->values()->all(),
            'asesorLeaderboard' => $asesorLeaderboard,
            'predikatRules' => $predikatRules,
            'activeKwarran' => $activeKwarran,
            'categories' => $categories,
            'bidangGroups' => [
                'bidang_1' => [
                    'id' => 'bidang_1',
                    'name' => 'KEP. KWARNAS 179/2013 ('.SauranData::formatWeight($weight1).'%)',
                    'label' => 'KEP. KWARNAS 179/2013',
                    'full_name' => 'KEP. KWARNAS 179/2013: Portofolio & Administrasi Kwartir Ranting',
                    'weight' => $weight1 ?: 60.0,
                ],
                'bidang_2' => [
                    'id' => 'bidang_2',
                    'name' => 'PETIK PH2530 ('.SauranData::formatWeight($weight2).'%)',
                    'label' => 'PETIK PH2530',
                    'full_name' => 'PETIK PH2530: Visitasi Lapangan & Faktual',
                    'weight' => $weight2 ?: 40.0,
                ],
            ],
            'indicators' => $isFinal ? $indicatorsFinal : $indicatorsSelf,
            'initialCategoryScores' => $isFinal ? $scoresFinal : $scoresSelf,
            'initialCategoryPoints' => $isFinal ? $pointsFinal : $pointsSelf,
            'modesData' => [
                'mandiri' => [
                    'indicators' => $indicatorsSelf,
                    'categoryScores' => $scoresSelf,
                    'categoryPoints' => $pointsSelf,
                    'radarScores' => array_values($scoresSelf),
                ],
                'akhir' => [
                    'indicators' => $indicatorsFinal,
                    'categoryScores' => $scoresFinal,
                    'categoryPoints' => $pointsFinal,
                    'radarScores' => array_values($scoresFinal),
                ],
            ],
            'defaultTab' => $categories[0]['id'] ?? array_key_first($indicatorsSelf) ?? 'organisasi',
            'assessmentYear' => (int) $periode->th_periode,
            'activeAssessmentYear' => $resolvedPeriod['activeYear'],
            'periods' => $resolvedPeriod['options'],
            'kwarran' => $activeKwarran,
            'cmode' => $mode,
            'cform' => $form,
            'userRole' => $role,
            'isScopedAsesor' => $isScopedAsesor,
            'isEntryModeOpen' => SysConfig::isEntryModeOpen(),
            'isVerifikasiModeOpen' => SysConfig::isVerifikasiModeOpen(),
            'evidenData' => $evidence,
        ];
    }

    /**
     * @param  list<int>|null  $allowedInstansiIds
     * @return Collection<int, array<string, mixed>>
     */
    private function kwarrans(?array $allowedInstansiIds = null): Collection
    {
        if ($allowedInstansiIds !== null && $allowedInstansiIds === []) {
            return collect();
        }

        $zones = config('sauran.zone_by_panduwil', []);

        $query = DB::table('app_md_instansi')
            ->where('cat_instansi', 'KWARRAN')
            ->where('status_aktif', 'AKTIF')
            ->where('flag_del', 0)
            ->orderBy('name_instansi');

        if ($allowedInstansiIds !== null) {
            $query->whereIn('id_instansi', $allowedInstansiIds);
        }

        return $query
            ->get()
            ->map(function (object $row) use ($zones): array {
                $code = Str::of((string) $row->code_instansi)
                    ->lower()
                    ->replace(['kwarran_', 'kwarran.'], '')
                    ->toString();
                $name = Str::of((string) $row->name_instansi)->lower()->title()->toString();
                $zone = $zones[$row->id_panduwil] ?? $zones[1] ?? ['id' => 'wilayah_1', 'label' => 'Wilayah I'];

                return [
                    'id' => 'kwarran.'.$code,
                    'id_instansi' => (int) $row->id_instansi,
                    'code' => (string) $row->code_instansi,
                    'name' => $name,
                    'district' => trim(Str::replaceFirst('Kwarran', '', $name)),
                    'zone' => $zone['id'],
                    'zone_label' => $zone['label'],
                    'address' => (string) ($row->addr_instansi ?? ''),
                ];
            });
    }

    /**
     * @param  Collection<int, object>  $bidangs
     * @param  Collection<int|string, Collection<int, object>>  $indicatorRows
     * @param  array{mandiri: array<int, float>, akhir: array<int, float>}  $peakByBidang
     * @return array{0: array<int, array<string, mixed>>, 1: array<string, array<int, array<string, mixed>>>, 2: array<string, array<int, array<string, mixed>>>, 3: array<string, float>, 4: array<string, float>, 5: array<string, float>, 6: array<string, float>, 7: array<string, array<int, array<string, mixed>>>}
     */
    private function mapAssessmentData(Collection $bidangs, Collection $indicatorRows, array $peakByBidang = ['mandiri' => [], 'akhir' => []]): array
    {
        $definitions = collect(config('sauran.categories', []))->keyBy('code');
        $idMap = config('sauran.category_id_map', []);
        $categories = [];
        $self = [];
        $final = [];
        $selfScores = [];
        $finalScores = [];
        $selfPoints = [];
        $finalPoints = [];
        $evidence = [];

        foreach ($bidangs as $bidang) {
            $definition = $definitions->get($bidang->code_bidang);

            $slug = (string) collect(config('sauran.categories'))->search(
                fn (array $category): bool => $category['code'] === $bidang->code_bidang,
            );

            if ($slug === '' && isset($idMap[$bidang->id_bidang])) {
                $slug = (string) $idMap[$bidang->id_bidang];
            }

            if ($slug === '') {
                $slug = Str::slug($bidang->code_bidang ?: ('bidang_'.$bidang->id_bidang), '_');
            }

            $weight = (float) $bidang->bobot_bidang;
            $rows = $indicatorRows->get($bidang->id_bidang, collect());
            $self[$slug] = [];
            $final[$slug] = [];
            $evidence[$slug] = [];
            $selfRaw = 0.0;
            $finalRaw = 0.0;
            $totalMaxPoints = 0.0;

            foreach ($rows as $row) {
                $bobotIndikator = max(0.0, round((float) $row->bobot_indikator, 2));
                $totalMaxPoints += $bobotIndikator;
                $selfVol = round(max(0.0, (float) ($row->jum_nilai0 ?? 0)), 2);
                $finalVol = round(max(0.0, (float) ($row->jum_nilai1 ?? 0)), 2);
                $selfValue = round(max(0.0, (float) ($row->val_nilai0 ?? 0)), 2);
                $finalValue = round(max(0.0, (float) ($row->val_nilai1 ?? 0)), 2);
                $selfRaw += $selfValue;
                $finalRaw += $finalValue;

                $base = [
                    'id' => (int) $row->id_indikator,
                    'no' => (int) $row->order_indikator,
                    'name' => (string) $row->name_indikator,
                    'bobot' => $bobotIndikator,
                ];
                $self[$slug][] = $base + [
                    'volume' => $selfVol,
                    'nilai' => $selfValue,
                ];
                $final[$slug][] = $base + [
                    'volume' => $finalVol,
                    'nilai' => $finalValue,
                ];

                $rawUrl = trim((string) ($row->url_eviden ?? ''));
                $url = preg_match('#\Ahttps?://#i', $rawUrl) === 1 ? $rawUrl : '';
                $hasSelfEntry = $selfValue > 0.0 || $selfVol > 0.0;
                $evidence[$slug][] = [
                    'id' => 'sub-'.$bidang->code_bidang.'.'.$row->order_indikator,
                    'id_indikator' => (int) $row->id_indikator,
                    'no' => (int) $row->order_indikator,
                    'indikator' => (string) $row->name_indikator,
                    'bobot' => $bobotIndikator,
                    'status' => $hasSelfEntry && $url !== '' ? 'Lengkap' : ($hasSelfEntry ? 'Sebagian' : 'Belum Lengkap'),
                    'eviden_desc' => (string) ($row->note_indikator ?: 'Dokumen eviden kegiatan'),
                    'vol_mandiri' => $selfVol,
                    'nilai_mandiri' => $selfValue,
                    'url_mandiri' => $url,
                    'note_mandiri' => (string) ($row->note_eviden ?? ''),
                    'vol_asesor' => $finalVol,
                    'nilai_asesor' => $finalValue,
                    'note_asesor' => (string) ($row->note_asesor ?? ''),
                ];
            }

            $groupVal = (string) ($bidang->group_bidang ?? '');
            if (in_array($groupVal, ['bidang_2', '2', '40%'], true)) {
                $bidangGroup = 'bidang_2';
            } elseif (in_array($groupVal, ['bidang_1', '1', '60%'], true)) {
                $bidangGroup = 'bidang_1';
            } else {
                $bidangGroup = (string) ($definition['bidang_group'] ?? ((int) $bidang->id_bidang <= 5 ? 'bidang_1' : 'bidang_2'));
            }

            $bidangId = (int) $bidang->id_bidang;
            $peakSelf = max(round($selfRaw, 2), (float) ($peakByBidang['mandiri'][$bidangId] ?? 0.0));
            $peakAkhir = max(round($finalRaw, 2), (float) ($peakByBidang['akhir'][$bidangId] ?? 0.0));

            $categories[] = [
                'id' => $slug,
                'tab_name' => (string) $bidang->code_bidang,
                'full_name' => (string) $bidang->name_bidang,
                'subtitle' => 'Penilaian '.$bidang->name_bidang.' (Bobot = '.SauranData::formatWeight($weight).'%)',
                'weight' => $weight,
                'weight_label' => SauranData::formatWeight($weight).'%',
                'max_points' => round($totalMaxPoints, 2),
                'peak_points_mandiri' => $peakSelf,
                'peak_points_akhir' => $peakAkhir,
                'bidang_group' => $bidangGroup,
            ];
            $selfScores[$slug] = SauranData::weightedCategoryScore($selfRaw, $totalMaxPoints, $weight);
            $finalScores[$slug] = SauranData::weightedCategoryScore($finalRaw, $totalMaxPoints, $weight);
            $selfPoints[$slug] = round($selfRaw, 2);
            $finalPoints[$slug] = round($finalRaw, 2);
        }

        if ($categories === []) {
            throw new RuntimeException('Konfigurasi bidang penilaian tidak sesuai dengan basis data.');
        }

        return [$categories, $self, $final, $selfScores, $finalScores, $selfPoints, $finalPoints, $evidence];
    }

    /**
     * Build territory-scoped Kwarran leaderboard exclusively for Asesor role.
     *
     * @param  Collection<int, array<string, mixed>>  $kwarrans
     * @param  Collection<int, object>  $bidangs
     * @return array{0: list<array<string, mixed>>, 1: list<array<string, mixed>>}
     */
    private function buildAsesorLeaderboard(Collection $kwarrans, Collection $bidangs, int $periodeId): array
    {
        $rules = Predikat::activeRules();
        $instansiIds = $kwarrans->pluck('id_instansi')->map(fn (mixed $id): int => (int) $id)->values()->all();
        if ($instansiIds === []) {
            return [[], $rules];
        }

        $penilaianSums = DB::table('app_md_penilaian')
            ->where('id_periode', $periodeId)
            ->whereIn('id_instansi', $instansiIds)
            ->where('flag_del', 0)
            ->selectRaw('id_instansi, id_bidang, SUM(COALESCE(val_nilai0, 0)) as sum_self, SUM(COALESCE(val_nilai1, 0)) as sum_asesor')
            ->groupBy('id_instansi', 'id_bidang')
            ->get()
            ->groupBy('id_instansi');

        $filledCounts = DB::table('app_md_penilaian')
            ->where('id_periode', $periodeId)
            ->whereIn('id_instansi', $instansiIds)
            ->where('flag_del', 0)
            ->selectRaw("id_instansi, SUM(CASE WHEN COALESCE(val_nilai0, 0) > 0 OR COALESCE(jum_nilai0, 0) > 0 OR COALESCE(url_eviden, '') != '' THEN 1 ELSE 0 END) as filled_cnt")
            ->groupBy('id_instansi')
            ->pluck('filled_cnt', 'id_instansi');

        $rows = [];
        foreach ($kwarrans as $kwarran) {
            $instId = (int) $kwarran['id_instansi'];
            $byBidang = $penilaianSums->get($instId, collect())->keyBy('id_bidang');
            $sub1Mandiri = 0.0;
            $sub2Mandiri = 0.0;
            $sub1Akhir = 0.0;
            $sub2Akhir = 0.0;

            foreach ($bidangs as $bidang) {
                $bidangId = (int) $bidang->id_bidang;
                $weight = (float) $bidang->bobot_bidang;
                $rawSelf = round(max(0.0, (float) ($byBidang->get($bidangId)?->sum_self ?? 0)), 2);
                $rawAkhir = round(max(0.0, (float) ($byBidang->get($bidangId)?->sum_asesor ?? 0)), 2);

                $scoreM = SauranData::weightedCategoryScore($rawSelf, 100.0, $weight);
                $scoreA = SauranData::weightedCategoryScore($rawAkhir, 100.0, $weight);

                $groupVal = (string) ($bidang->group_bidang ?? '');
                $isGroup1 = $bidangId <= 5 || in_array($groupVal, ['bidang_1', '1', '60%'], true);
                if ($isGroup1) {
                    $sub1Mandiri += $scoreM;
                    $sub1Akhir += $scoreA;
                } else {
                    $sub2Mandiri += $scoreM;
                    $sub2Akhir += $scoreA;
                }
            }

            $sub1Mandiri = round($sub1Mandiri, 2);
            $sub2Mandiri = round($sub2Mandiri, 2);
            $skorMandiri = round($sub1Mandiri + $sub2Mandiri, 2);

            $sub1Akhir = round($sub1Akhir, 2);
            $sub2Akhir = round($sub2Akhir, 2);
            $skorAkhir = round($sub1Akhir + $sub2Akhir, 2);

            $metaMandiri = Predikat::resolveForScore($skorMandiri, $rules);
            $metaAkhir = Predikat::resolveForScore($skorAkhir, $rules);

            $rows[] = [
                'rank' => 0,
                'id' => (string) $kwarran['id'],
                'id_instansi' => $instId,
                'code' => (string) $kwarran['code'],
                'name' => (string) $kwarran['name'],
                'district' => (string) ($kwarran['district'] ?? ''),
                'zone' => (string) ($kwarran['zone'] ?? 'wilayah_1'),
                'zone_label' => (string) ($kwarran['zone_label'] ?? 'Wilayah I'),
                'wilayah' => (string) ($kwarran['zone_label'] ?? 'Wilayah I'),
                'subtotal_bidang_1_mandiri' => $sub1Mandiri,
                'subtotal_bidang_2_mandiri' => $sub2Mandiri,
                'skor_mandiri' => $skorMandiri,
                'predikat_mandiri' => $metaMandiri['predikat'],
                'has_predikat_mandiri' => $metaMandiri['has_predikat'],
                'subtotal_bidang_1_akhir' => $sub1Akhir,
                'subtotal_bidang_2_akhir' => $sub2Akhir,
                'skor_akhir' => $skorAkhir,
                'predikat_akhir' => $metaAkhir['predikat'],
                'has_predikat_akhir' => $metaAkhir['has_predikat'],
                'progress_filled' => (int) ($filledCounts->get($instId) ?? 0),
            ];
        }

        usort($rows, function (array $a, array $b): int {
            $cmpAkhir = $b['skor_akhir'] <=> $a['skor_akhir'];
            if ($cmpAkhir !== 0) {
                return $cmpAkhir;
            }
            $cmpFilled = $b['progress_filled'] <=> $a['progress_filled'];

            return $cmpFilled !== 0 ? $cmpFilled : strcmp($a['name'], $b['name']);
        });

        foreach ($rows as $idx => &$row) {
            $row['rank'] = $idx + 1;
        }
        unset($row);

        return [$rows, $rules];
    }
}
