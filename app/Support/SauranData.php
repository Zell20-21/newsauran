<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SauranData
{
    public static function getMetadata(): array
    {
        return config('sauran.metadata');
    }

    public static function getWorkflow(): array
    {
        return config('sauran.workflow');
    }

    public static function getCategoryIdMap(): array
    {
        return config('sauran.category_id_map');
    }

    public static function getZones(): array
    {
        return config('sauran.zones');
    }

    public static function getFaqs(): array
    {
        return config('sauran.faqs');
    }

    public static function getFallbackCategories(): array
    {
        return SauranFallbackData::getCategories();
    }

    public static function getFallbackIndicators(): array
    {
        return SauranFallbackData::getIndicators();
    }

    public static function getFallbackKwarranList(): array
    {
        return SauranFallbackData::getKwarranList();
    }

    public static function clearLandingCache(): void
    {
        Cache::forget('sauran.landing_categories');
        Cache::forget('sauran.landing_indicators');
        Cache::forget('sauran.landing_kwarrans');
    }

    public static function getCategories(): array
    {
        try {
            return Cache::rememberForever('sauran.landing_categories', function () {
                $bidangRows = DB::table('app_md_bidang')
                    ->where('flag_del', 0)
                    ->orderBy('order_bidang', 'asc')
                    ->get();

                if ($bidangRows->isNotEmpty()) {
                    $indicatorCounts = DB::table('app_md_indikator')
                        ->where('flag_del', 0)
                        ->groupBy('id_bidang')
                        ->select('id_bidang', DB::raw('count(*) as total'))
                        ->pluck('total', 'id_bidang');

                    $idMap = self::getCategoryIdMap();
                    $categories = [];

                    foreach ($bidangRows as $b) {
                        $count = (int) ($indicatorCounts[$b->id_bidang] ?? 0);

                        $categories[] = [
                            'id' => $idMap[$b->id_bidang] ?? ('bidang_'.$b->id_bidang),
                            'tab_name' => $b->code_bidang,
                            'number' => (int) $b->order_bidang,
                            'name' => $b->name_bidang,
                            'weight' => (float) $b->bobot_bidang,
                            'total_indicators' => $count ?: 25,
                            'desc' => 'Daftar indikator evaluasi Kwartir Tergiat '.$b->name_bidang.'.',
                        ];
                    }

                    return $categories;
                }

                return self::getFallbackCategories();
            });
        } catch (\Throwable $e) {
            return self::getFallbackCategories();
        }
    }

    public static function getIndicators(): array
    {
        try {
            return Cache::rememberForever('sauran.landing_indicators', function () {
                $rows = DB::table('app_md_indikator as i')
                    ->join('app_md_bidang as b', 'i.id_bidang', '=', 'b.id_bidang')
                    ->where('i.flag_del', 0)
                    ->where('b.flag_del', 0)
                    ->orderBy('b.order_bidang', 'asc')
                    ->orderBy('i.order_indikator', 'asc')
                    ->select([
                        'b.id_bidang',
                        'b.code_bidang',
                        'i.id_indikator',
                        'i.order_indikator',
                        'i.name_indikator',
                        'i.note_indikator',
                        'i.bobot_indikator',
                    ])
                    ->get();

                if ($rows->isNotEmpty()) {
                    $idMap = self::getCategoryIdMap();
                    $indicators = [];

                    foreach ($rows as $row) {
                        $indicators[] = [
                            'cat' => $idMap[$row->id_bidang] ?? ('bidang_'.$row->id_bidang),
                            'no' => (int) $row->order_indikator,
                            'name' => (string) $row->name_indikator,
                            'points' => (int) round((float) $row->bobot_indikator),
                            'eviden' => (string) ($row->note_indikator ?: '-'),
                        ];
                    }

                    return $indicators;
                }

                return self::getFallbackIndicators();
            });
        } catch (\Throwable $e) {
            return self::getFallbackIndicators();
        }
    }

    public static function getKwarranList(): array
    {
        try {
            return Cache::rememberForever('sauran.landing_kwarrans', function () {
                $instansiRows = DB::table('app_md_instansi')
                    ->where('cat_instansi', 'KWARRAN')
                    ->where('flag_del', 0)
                    ->orderBy('name_instansi', 'asc')
                    ->get();

                if ($instansiRows->isNotEmpty()) {
                    $zoneMap = [
                        1 => ['zone' => 'wilayah_1', 'label' => 'Wilayah I (Cibinong Raya)'],
                        2 => ['zone' => 'wilayah_2', 'label' => 'Wilayah II (Ciawi & Puncak)'],
                        3 => ['zone' => 'wilayah_3', 'label' => 'Wilayah III (Cileungsi & Jonggol)'],
                        4 => ['zone' => 'wilayah_4', 'label' => 'Wilayah IV (Leuwiliang & Barat)'],
                        5 => ['zone' => 'wilayah_5', 'label' => 'Wilayah V (Parung & Utara)'],
                    ];

                    $list = [];
                    foreach ($instansiRows as $row) {
                        $cleanedCode = str_replace(['kwarran_', 'kwarran.'], '', strtolower($row->code_instansi ?: ''));
                        $formattedName = ucwords(strtolower($row->name_instansi));
                        $districtName = trim(str_ireplace('kwarran', '', $formattedName));
                        $zoneInfo = $zoneMap[$row->id_panduwil] ?? ['zone' => 'wilayah_1', 'label' => 'Wilayah I (Cibinong Raya)'];

                        $list[] = [
                            'id' => 'kwarran.'.($cleanedCode ?: strtolower(str_replace(' ', '', $districtName))),
                            'id_instansi' => (int) $row->id_instansi,
                            'code' => (string) $row->code_instansi,
                            'name' => $formattedName,
                            'district' => $districtName,
                            'zone' => $zoneInfo['zone'],
                            'zone_label' => $zoneInfo['label'],
                            'address' => (string) ($row->addr_instansi ?? ''),
                        ];
                    }

                    return $list;
                }

                return self::getFallbackKwarranList();
            });
        } catch (\Throwable $e) {
            return self::getFallbackKwarranList();
        }
    }

    public static function getCommittee(): array
    {
        try {
            $asesors = DB::table('app_md_asesor')
                ->where('flag_del', 0)
                ->orderBy('id_asesor', 'asc')
                ->get();

            if ($asesors->isNotEmpty()) {
                $list = [];
                $themes = ['green', 'brown', 'green', 'brown', 'green'];
                foreach ($asesors as $idx => $a) {
                    $parts = explode(' ', trim($a->name_asesor));
                    $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1).substr($parts[1] ?? 'S', 0, 1));
                    $list[] = [
                        'id' => 'asesor_'.$a->id_asesor,
                        'name' => $a->name_asesor,
                        'role' => $a->jab_asesor,
                        'position' => $a->jab_asesor,
                        'duty' => $a->note_asesor,
                        'initials' => $initials,
                        'theme' => $themes[$idx % count($themes)],
                        'badge' => $a->jab_asesor,
                        'avatar' => 'images/asesor_0.png',
                        'scopes' => ['Evaluasi Kinerja', 'Verifikasi Berkas', 'Validasi Lapangan'],
                        'bio' => $a->note_asesor,
                    ];
                }

                return $list;
            }
        } catch (\Throwable $e) {
            // Graceful fallback
        }

        return config('sauran.fallback_committee', []);
    }

    public static function getDeskData(?string $cmode = null, $kwarranIdentifier = null): ?array
    {
        if (empty($cmode) || ! in_array($cmode, ['2026_self', '2026_final'])) {
            return null;
        }

        $isSelf = ($cmode === '2026_self');

        try {
            $instansiId = 4; // Default Babakan Madang
            if ($kwarranIdentifier) {
                if (is_numeric($kwarranIdentifier)) {
                    $instansiId = (int) $kwarranIdentifier;
                } else {
                    $cleanedCode = str_replace(['kwarran.', 'kwarran_'], '', strtolower($kwarranIdentifier));
                    $found = DB::table('app_md_instansi')
                        ->where('code_instansi', 'kwarran_'.$cleanedCode)
                        ->orWhere('id_instansi', $kwarranIdentifier)
                        ->value('id_instansi');
                    if ($found) {
                        $instansiId = (int) $found;
                    }
                }
            }

            $periode = DB::table('app_md_periode')
                ->where('flag_del', 0)
                ->orderBy('th_periode', 'desc')
                ->first();
            $periodeId = $periode ? $periode->id_periode : 1;

            $bidangRows = DB::table('app_md_bidang')
                ->where('flag_del', 0)
                ->orderBy('order_bidang', 'asc')
                ->get();

            if ($bidangRows->isNotEmpty()) {
                $tabs = [];
                $radarData = [];
                $radarLabels = [];
                $radarValues = [];
                $totalFinalScore = 0.0;

                foreach ($bidangRows as $b) {
                    $indicators = DB::table('app_md_indikator as i')
                        ->leftJoin('app_md_penilaian as p', function ($join) use ($instansiId, $periodeId) {
                            $join->on('p.id_indikator', '=', 'i.id_indikator')
                                ->where('p.id_instansi', '=', $instansiId)
                                ->where('p.id_periode', '=', $periodeId);
                        })
                        ->where('i.id_bidang', $b->id_bidang)
                        ->where('i.flag_del', 0)
                        ->orderBy('i.order_indikator', 'asc')
                        ->select([
                            'i.id_indikator',
                            'i.order_indikator',
                            'i.name_indikator',
                            'i.bobot_indikator',
                            'p.jum_nilai0',
                            'p.val_nilai0',
                            'p.jum_nilai1',
                            'p.val_nilai1',
                        ])
                        ->get();

                    $rows = [];
                    $sumNilai = 0.0;

                    foreach ($indicators as $ind) {
                        $vol = $isSelf ? (int) ($ind->jum_nilai0 ?? 0) : (int) ($ind->jum_nilai1 ?? 0);
                        $nilai = $isSelf ? (float) ($ind->val_nilai0 ?? 0) : (float) ($ind->val_nilai1 ?? 0);
                        $sumNilai += $nilai;

                        $rows[] = [
                            'no' => (int) $ind->order_indikator,
                            'indikator' => (string) $ind->name_indikator,
                            'bobot' => (float) $ind->bobot_indikator,
                            'vol' => $vol,
                            'nilai' => number_format($nilai, 2, '.', ''),
                        ];
                    }

                    $weight = (float) $b->bobot_bidang;
                    $finalBidangScore = ($sumNilai * $weight) / 100.0;
                    $totalFinalScore += $finalBidangScore;

                    $tabs[$b->code_bidang] = [
                        'id' => 'tab-'.$b->code_bidang,
                        'name' => $b->code_bidang,
                        'title' => 'Penilaian '.$b->name_bidang.' (Bobot = '.number_format($weight, 2).' %)',
                        'weight' => $weight,
                        'sum' => number_format($sumNilai, 2, '.', ''),
                        'final' => number_format($finalBidangScore, 2, '.', ''),
                        'rows' => $rows,
                    ];

                    $radarLabels[] = $b->code_bidang;
                    $radarData[$b->code_bidang] = number_format($finalBidangScore, 2, '.', '');
                    $radarValues[] = round($finalBidangScore, 2);
                }

                return [
                    'cmode' => $cmode,
                    'cmode_label' => $isSelf ? 'Penilaian Mandiri' : 'Penilaian Akhir',
                    'total_score' => number_format($totalFinalScore, 2, '.', ''),
                    'radar_labels' => $radarLabels,
                    'radar_data' => $radarData,
                    'radar_values' => $radarValues,
                    'tabs' => $tabs,
                ];
            }
        } catch (\Throwable $e) {
            // Graceful fallback to static array below
        }

        return SauranFallbackData::getFallbackDeskData($cmode, $isSelf);
    }

    public static function getEvidenData($kwarranIdentifier = null): array
    {
        try {
            $instansiId = 4;
            if ($kwarranIdentifier) {
                if (is_numeric($kwarranIdentifier)) {
                    $instansiId = (int) $kwarranIdentifier;
                } else {
                    $cleanedCode = str_replace(['kwarran.', 'kwarran_'], '', strtolower($kwarranIdentifier));
                    $found = DB::table('app_md_instansi')
                        ->where('code_instansi', 'kwarran_'.$cleanedCode)
                        ->orWhere('id_instansi', $kwarranIdentifier)
                        ->value('id_instansi');
                    if ($found) {
                        $instansiId = (int) $found;
                    }
                }
            }

            $periode = DB::table('app_md_periode')
                ->where('flag_del', 0)
                ->orderBy('th_periode', 'desc')
                ->first();
            $periodeId = $periode ? $periode->id_periode : 1;

            $bidangs = DB::table('app_md_bidang')
                ->where('flag_del', 0)
                ->orderBy('order_bidang', 'asc')
                ->get();

            if ($bidangs->isNotEmpty()) {
                $evidenData = [];
                foreach ($bidangs as $b) {
                    $items = DB::table('app_md_indikator as i')
                        ->leftJoin('app_md_penilaian as p', function ($join) use ($instansiId, $periodeId) {
                            $join->on('p.id_indikator', '=', 'i.id_indikator')
                                ->where('p.id_instansi', '=', $instansiId)
                                ->where('p.id_periode', '=', $periodeId);
                        })
                        ->where('i.id_bidang', $b->id_bidang)
                        ->where('i.flag_del', 0)
                        ->orderBy('i.order_indikator', 'asc')
                        ->select([
                            'i.id_indikator',
                            'i.order_indikator',
                            'i.name_indikator',
                            'i.note_indikator',
                            'i.bobot_indikator',
                            'p.jum_nilai0',
                            'p.val_nilai0',
                            'p.jum_nilai1',
                            'p.val_nilai1',
                            'p.url_eviden',
                            'p.note_eviden',
                            'p.note_asesor',
                        ])
                        ->get();

                    $mapped = [];
                    foreach ($items as $item) {
                        $volMandiri = (int) ($item->jum_nilai0 ?? 0);
                        $urlMandiri = (string) ($item->url_eviden ?? '');
                        $status = ($volMandiri > 0 && ! empty($urlMandiri)) ? 'Lengkap' : ($volMandiri > 0 ? 'Sebagian' : 'Belum Input');

                        $mapped[] = [
                            'id' => 'sub-'.$b->code_bidang.'.'.$item->order_indikator,
                            'id_indikator' => (int) $item->id_indikator,
                            'no' => (int) $item->order_indikator,
                            'indikator' => (string) $item->name_indikator,
                            'bobot' => (float) $item->bobot_indikator,
                            'status' => $status,
                            'eviden_desc' => (string) ($item->note_indikator ?: 'Dokumen Eviden Kegiatan'),
                            'vol_mandiri' => $volMandiri,
                            'url_mandiri' => $urlMandiri,
                            'note_mandiri' => (string) ($item->note_eviden ?? ''),
                            'vol_asesor' => (int) ($item->jum_nilai1 ?? 0),
                            'note_asesor' => (string) ($item->note_asesor ?? ''),
                        ];
                    }

                    $evidenData[$b->code_bidang] = $mapped;
                }

                return $evidenData;
            }
        } catch (\Throwable $e) {
            // Graceful fallback
        }

        return SauranFallbackData::getFallbackEvidenData();
    }
}
