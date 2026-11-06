<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class SauranData
{
    public static function getMetadata(): array
    {
        $metadata = config('sauran.metadata');
        $metadata['year'] = self::getActiveYear();

        return $metadata;
    }

    public static function getActivePeriod(): ?array
    {
        try {
            $cached = Cache::get('sauran.landing_period');

            if ($cached instanceof \__PHP_Incomplete_Class || is_object($cached)) {
                Cache::forget('sauran.landing_period');
                $cached = null;
            }

            if (is_array($cached)) {
                return $cached;
            }

            return Cache::remember('sauran.landing_period', now()->addMinutes(15), function () {
                $record = DB::table('app_md_periode')
                    ->where('flag_del', 0)
                    ->orderByDesc('th_periode')
                    ->orderByDesc('id_periode')
                    ->first();

                return $record ? (array) $record : null;
            });
        } catch (Throwable $exception) {
            self::logFallback('period', $exception);

            return null;
        }
    }

    public static function getActiveYear(): int
    {
        $periode = self::getActivePeriod();

        if (is_array($periode) && isset($periode['th_periode']) && is_numeric($periode['th_periode'])) {
            return (int) $periode['th_periode'];
        }

        return (int) date('Y');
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
        Cache::forget('sauran.landing_period');
        Cache::forget('sauran.landing_categories');
        Cache::forget('sauran.landing_indicators');
        Cache::forget('sauran.landing_kwarrans');
    }

    public static function getCategories(): array
    {
        try {
            return Cache::remember('sauran.landing_categories', now()->addMinutes(15), function () {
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
        } catch (Throwable $exception) {
            self::logFallback('categories', $exception);

            return self::getFallbackCategories();
        }
    }

    public static function getIndicators(): array
    {
        try {
            return Cache::remember('sauran.landing_indicators', now()->addMinutes(15), function () {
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
        } catch (Throwable $exception) {
            self::logFallback('indicators', $exception);

            return self::getFallbackIndicators();
        }
    }

    public static function getKwarranList(): array
    {
        try {
            return Cache::remember('sauran.landing_kwarrans', now()->addMinutes(15), function () {
                $instansiRows = DB::table('app_md_instansi')
                    ->where('cat_instansi', 'KWARRAN')
                    ->where('flag_del', 0)
                    ->orderBy('name_instansi', 'asc')
                    ->get();

                if ($instansiRows->isNotEmpty()) {
                    $zoneMap = config('sauran.zone_by_panduwil', []);

                    $list = [];
                    foreach ($instansiRows as $row) {
                        $cleanedCode = str_replace(['kwarran_', 'kwarran.'], '', strtolower($row->code_instansi ?: ''));
                        $formattedName = ucwords(strtolower($row->name_instansi));
                        $districtName = trim(str_ireplace('kwarran', '', $formattedName));
                        $zoneInfo = $zoneMap[$row->id_panduwil] ?? $zoneMap[1];

                        $list[] = [
                            'id' => 'kwarran.'.($cleanedCode ?: strtolower(str_replace(' ', '', $districtName))),
                            'id_instansi' => (int) $row->id_instansi,
                            'code' => (string) $row->code_instansi,
                            'name' => $formattedName,
                            'district' => $districtName,
                            'zone' => $zoneInfo['id'],
                            'zone_label' => $zoneInfo['label'],
                            'address' => (string) ($row->addr_instansi ?? ''),
                        ];
                    }

                    return $list;
                }

                return self::getFallbackKwarranList();
            });
        } catch (Throwable $exception) {
            self::logFallback('kwarrans', $exception);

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
                    $initials = Str::upper(Str::substr($parts[0] ?? 'A', 0, 1).Str::substr($parts[1] ?? 'S', 0, 1));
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
        } catch (Throwable $exception) {
            self::logFallback('committee', $exception);
        }

        return config('sauran.fallback_committee', []);
    }

    private static function logFallback(string $dataset, Throwable $exception): void
    {
        Log::warning('sauran.public_data_fallback', [
            'dataset' => $dataset,
            'exception' => $exception,
        ]);
    }
}
