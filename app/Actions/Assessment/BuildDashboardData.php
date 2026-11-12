<?php

namespace App\Actions\Assessment;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class BuildDashboardData
{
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
    ): array {
        $kwarrans = $this->kwarrans();

        if ($kwarrans->isEmpty()) {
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
            throw new RuntimeException('Instansi Kwartir Ranting yang dipilih tidak ditemukan.');
        }

        $periode = DB::table('app_md_periode')
            ->where('flag_del', 0)
            ->orderByDesc('th_periode')
            ->orderByDesc('id_periode')
            ->first();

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

        [$categories, $indicatorsSelf, $indicatorsFinal, $scoresSelf, $scoresFinal, $evidence] =
            $this->mapAssessmentData($bidangs, $indicatorRows);

        $form = $requestedForm === 'entry_eviden' ? 'entry_eviden' : 'dashboard';
        $defaultMode = $role === 'asesor' ? '2026_final' : '2026_self';
        $mode = in_array($requestedMode, ['2026_self', '2026_final'], true)
            ? $requestedMode
            : $defaultMode;
        $isFinal = $mode === '2026_final';

        return [
            'kwarrans' => $kwarrans->values()->all(),
            'activeKwarran' => $activeKwarran,
            'categories' => $categories,
            'bidangGroups' => [
                'bidang_1' => [
                    'id' => 'bidang_1',
                    'name' => 'KEP. KWARNAS 179/2013 (60%)',
                    'label' => 'KEP. KWARNAS 179/2013',
                    'full_name' => 'KEP. KWARNAS 179/2013: Portofolio & Administrasi Kwartir Ranting',
                    'weight' => 60.0,
                ],
                'bidang_2' => [
                    'id' => 'bidang_2',
                    'name' => 'PETIK PH2530 (40%)',
                    'label' => 'PETIK PH2530',
                    'full_name' => 'PETIK PH2530: Visitasi Lapangan & Faktual',
                    'weight' => 40.0,
                ],
            ],
            'indicators' => $isFinal ? $indicatorsFinal : $indicatorsSelf,
            'initialCategoryScores' => $isFinal ? $scoresFinal : $scoresSelf,
            'modesData' => [
                'mandiri' => [
                    'indicators' => $indicatorsSelf,
                    'categoryScores' => $scoresSelf,
                    'radarScores' => array_values($scoresSelf),
                ],
                'akhir' => [
                    'indicators' => $indicatorsFinal,
                    'categoryScores' => $scoresFinal,
                    'radarScores' => array_values($scoresFinal),
                ],
            ],
            'defaultTab' => $categories[0]['id'] ?? array_key_first($indicatorsSelf) ?? 'organisasi',
            'assessmentYear' => (int) $periode->th_periode,
            'kwarran' => $activeKwarran,
            'cmode' => $mode,
            'cform' => $form,
            'userRole' => $role,
            'evidenData' => $evidence,
        ];
    }

    /** @return Collection<int, array<string, mixed>> */
    private function kwarrans(): Collection
    {
        $zones = config('sauran.zone_by_panduwil', []);

        return DB::table('app_md_instansi')
            ->where('cat_instansi', 'KWARRAN')
            ->where('status_aktif', 'AKTIF')
            ->where('flag_del', 0)
            ->orderBy('name_instansi')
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
     * @return array{0: array<int, array<string, mixed>>, 1: array<string, array<int, array<string, mixed>>>, 2: array<string, array<int, array<string, mixed>>>, 3: array<string, float>, 4: array<string, float>, 5: array<string, array<int, array<string, mixed>>>}
     */
    private function mapAssessmentData(Collection $bidangs, Collection $indicatorRows): array
    {
        $definitions = collect(config('sauran.categories', []))->keyBy('code');
        $categories = [];
        $self = [];
        $final = [];
        $selfScores = [];
        $finalScores = [];
        $evidence = [];

        foreach ($bidangs as $bidang) {
            $definition = $definitions->get($bidang->code_bidang);

            if ($definition === null) {
                continue;
            }

            $slug = (string) collect(config('sauran.categories'))->search(
                fn (array $category): bool => $category['code'] === $bidang->code_bidang,
            );
            $weight = (float) $bidang->bobot_bidang;
            $rows = $indicatorRows->get($bidang->id_bidang, collect());
            $self[$slug] = [];
            $final[$slug] = [];
            $evidence[$slug] = [];
            $selfRaw = 0.0;
            $finalRaw = 0.0;
            $totalMaxPoints = 0.0;

            foreach ($rows as $row) {
                $bobotIndikator = (float) $row->bobot_indikator;
                $totalMaxPoints += $bobotIndikator;
                $selfValue = (float) ($row->val_nilai0 ?? 0);
                $finalValue = (float) ($row->val_nilai1 ?? 0);
                $selfRaw += $selfValue;
                $finalRaw += $finalValue;

                $base = [
                    'id' => (int) $row->id_indikator,
                    'no' => (int) $row->order_indikator,
                    'name' => (string) $row->name_indikator,
                    'bobot' => (float) $row->bobot_indikator,
                ];
                $self[$slug][] = $base + [
                    'volume' => (int) ($row->jum_nilai0 ?? 0),
                    'nilai' => $selfValue,
                ];
                $final[$slug][] = $base + [
                    'volume' => (int) ($row->jum_nilai1 ?? 0),
                    'nilai' => $finalValue,
                ];

                $volume = (int) ($row->jum_nilai0 ?? 0);
                $url = (string) ($row->url_eviden ?? '');
                $evidence[$slug][] = [
                    'id' => 'sub-'.$bidang->code_bidang.'.'.$row->order_indikator,
                    'id_indikator' => (int) $row->id_indikator,
                    'no' => (int) $row->order_indikator,
                    'indikator' => (string) $row->name_indikator,
                    'bobot' => (float) $row->bobot_indikator,
                    'status' => $volume > 0 && $url !== '' ? 'Lengkap' : ($volume > 0 ? 'Sebagian' : 'Belum Lengkap'),
                    'eviden_desc' => (string) ($row->note_indikator ?: 'Dokumen eviden kegiatan'),
                    'vol_mandiri' => $volume,
                    'url_mandiri' => $url,
                    'note_mandiri' => (string) ($row->note_eviden ?? ''),
                    'vol_asesor' => (int) ($row->jum_nilai1 ?? 0),
                    'note_asesor' => (string) ($row->note_asesor ?? ''),
                ];
            }

            $categories[] = [
                'id' => $slug,
                'tab_name' => (string) $bidang->code_bidang,
                'full_name' => (string) $bidang->name_bidang,
                'subtitle' => 'Penilaian '.$bidang->name_bidang.' (Bobot = '.number_format($weight, 2).' %)',
                'weight' => $weight,
                'weight_label' => number_format($weight, 2).' %',
                'bidang_group' => (string) ($definition['bidang_group'] ?? 'bidang_1'),
            ];
            $selfPercentage = $totalMaxPoints > 0 ? ($selfRaw / $totalMaxPoints) : 0.0;
            $finalPercentage = $totalMaxPoints > 0 ? ($finalRaw / $totalMaxPoints) : 0.0;
            $selfScores[$slug] = round($selfPercentage * $weight, 2);
            $finalScores[$slug] = round($finalPercentage * $weight, 2);
        }

        if ($categories === []) {
            throw new RuntimeException('Konfigurasi bidang penilaian tidak sesuai dengan basis data.');
        }

        return [$categories, $self, $final, $selfScores, $finalScores, $evidence];
    }
}
