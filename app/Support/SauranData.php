<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\Periode;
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
                $record = Periode::resolveWithAvailable()['selected'];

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
        try {
            return Cache::remember('sauran.landing_faqs', now()->addMinutes(15), function (): array {
                return Faq::query()
                    ->orderBy('order_faq')
                    ->orderBy('id_faq')
                    ->limit(Faq::MAX_ACTIVE_FAQS)
                    ->get()
                    ->map(static fn (Faq $faq): array => [
                        'id' => (int) $faq->id_faq,
                        'order' => (int) $faq->order_faq,
                        'q' => (string) $faq->question_faq,
                        'a' => (string) $faq->answer_faq,
                    ])
                    ->values()
                    ->all();
            });
        } catch (Throwable $e) {
            Log::warning('Failed loading FAQs from database; using static fallback.', [
                'error' => $e->getMessage(),
            ]);

            return config('sauran.faqs', []);
        }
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

    public static function getKwarrans(): array
    {
        return self::getKwarranList();
    }

    public static function clearLandingCache(): void
    {
        Cache::forget('sauran.landing_period');
        Cache::forget('sauran.landing_categories');
        Cache::forget('sauran.landing_indicators');
        Cache::forget('sauran.landing_bidang2_categories');
        Cache::forget('sauran.landing_bidang2_indicators');
        Cache::forget('sauran.landing_kwarrans');
        Cache::forget('sauran.landing_committee');
        Cache::forget('sauran.landing_faqs');
    }

    public static function clearCache(): void
    {
        self::clearLandingCache();
    }

    public static function getCategories(): array
    {
        try {
            return Cache::remember('sauran.landing_categories', now()->addMinutes(15), function () {
                $bidangRows = DB::table('app_md_bidang')
                    ->where('flag_del', 0)
                    ->where(function ($query): void {
                        $query->where('group_bidang', 'bidang_1')
                            ->orWhere(function ($q): void {
                                $q->whereNull('group_bidang')->where('id_bidang', '<=', 5);
                            });
                    })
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
                    ->where(function ($query): void {
                        $query->where('b.group_bidang', 'bidang_1')
                            ->orWhere(function ($q): void {
                                $q->whereNull('b.group_bidang')->where('b.id_bidang', '<=', 5);
                            });
                    })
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
                            'points' => fmod((float) $row->bobot_indikator, 1.0) === 0.0 ? (int) round((float) $row->bobot_indikator) : round((float) $row->bobot_indikator, 2),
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
            return Cache::remember('sauran.landing_committee', now()->addMinutes(15), function () {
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
                            'avatar' => ! empty($a->foto_asesor) ? ltrim((string) $a->foto_asesor, '/') : 'images/asesor_0.png',
                            'scopes' => ['Evaluasi Kinerja', 'Verifikasi Berkas', 'Validasi Lapangan'],
                            'bio' => $a->note_asesor,
                        ];
                    }

                    return $list;
                }

                return config('sauran.fallback_committee', []);
            });
        } catch (Throwable $exception) {
            self::logFallback('committee', $exception);
        }

        return config('sauran.fallback_committee', []);
    }

    public static function getBidang2Categories(): array
    {
        try {
            return Cache::remember('sauran.landing_bidang2_categories', now()->addMinutes(15), function () {
                $bidangRows = DB::table('app_md_bidang')
                    ->where('flag_del', 0)
                    ->where(function ($query): void {
                        $query->where('group_bidang', 'bidang_2')
                            ->orWhere(function ($q): void {
                                $q->whereNull('group_bidang')->where('id_bidang', '>', 5);
                            });
                    })
                    ->orderBy('order_bidang', 'asc')
                    ->get();

                if ($bidangRows->isNotEmpty()) {
                    $indicatorCounts = DB::table('app_md_indikator')
                        ->where('flag_del', 0)
                        ->groupBy('id_bidang')
                        ->select('id_bidang', DB::raw('count(*) as total'))
                        ->pluck('total', 'id_bidang');

                    $idMap = self::getCategoryIdMap();
                    $fallbackList = collect(self::getFallbackBidang2Categories())->keyBy('id');
                    $categories = [];

                    foreach ($bidangRows as $idx => $b) {
                        $count = (int) ($indicatorCounts[$b->id_bidang] ?? 0);
                        $slug = $idMap[$b->id_bidang] ?? ('bidang_'.$b->id_bidang);
                        $fallback = $fallbackList->get($slug);

                        $categories[] = [
                            'id' => $slug,
                            'tab_name' => $b->code_bidang,
                            'number' => $idx + 1,
                            'name' => $b->name_bidang,
                            'weight' => (float) $b->bobot_bidang,
                            'total_indicators' => $count ?: ($fallback['total_indicators'] ?? 5),
                            'desc' => $fallback['desc'] ?? ('Daftar indikator evaluasi '.$b->name_bidang.'.'),
                        ];
                    }

                    return $categories;
                }

                return self::getFallbackBidang2Categories();
            });
        } catch (Throwable $exception) {
            self::logFallback('bidang2_categories', $exception);

            return self::getFallbackBidang2Categories();
        }
    }

    public static function getFallbackBidang2Categories(): array
    {
        return [
            [
                'id' => 'petik_garuda',
                'tab_name' => 'PRAMUKA-GARUDA',
                'number' => 1,
                'name' => 'Capaian Pramuka Garuda',
                'weight' => 4.0,
                'total_indicators' => 5,
                'desc' => 'Pengukuran capaian target tahunan Pramuka Garuda, sebaran gugus depan penghasil, pembina pendamping, dan pengawalan kwartir ranting.',
            ],
            [
                'id' => 'petik_teladan',
                'tab_name' => 'PRAMUKA-TELADAN',
                'number' => 2,
                'name' => 'Capaian Pramuka Teladan',
                'weight' => 4.0,
                'total_indicators' => 5,
                'desc' => 'Pengukuran capaian persentase Pramuka Teladan, sebaran gugus depan penghasil, ketersediaan pembina, dan pembinaan berkala.',
            ],
            [
                'id' => 'petik_pembina',
                'tab_name' => 'PEMBINA-PELATIH',
                'number' => 3,
                'name' => 'Pemenuhan Kebutuhan Pembina dan Pelatih',
                'weight' => 2.5,
                'total_indicators' => 3,
                'desc' => 'Pemetaan kebutuhan, pendayagunaan nyata, serta penguatan kapasitas pembina dan pelatih dalam mendukung pembinaan kepramukaan.',
            ],
            [
                'id' => 'petik_akreditasi',
                'tab_name' => 'AKREDITASI-GUDEP',
                'number' => 4,
                'name' => 'Akreditasi Gugus Depan',
                'weight' => 4.0,
                'total_indicators' => 5,
                'desc' => 'Pemutakhiran basis data gugus depan, komitmen kwartir ranting, penyiapan asesor, pengawalan, dan tindak lanjut hasil akreditasi.',
            ],
            [
                'id' => 'petik_abdimas',
                'tab_name' => 'ABDIMAS',
                'number' => 5,
                'name' => 'Pengabdian Masyarakat',
                'weight' => 4.0,
                'total_indicators' => 5,
                'desc' => 'Perencanaan dan aksi nyata pengabdian masyarakat, responsif terhadap kebutuhan warga, konsistensi pelaksanaan, dan kesiapan SDM pramuka.',
            ],
            [
                'id' => 'petik_kampung',
                'tab_name' => 'KAMPUNG-PRAMUKA',
                'number' => 6,
                'name' => 'Kampung Pramuka',
                'weight' => 4.0,
                'total_indicators' => 5,
                'desc' => 'Komitmen perintisan, pengawalan pedoman, aktivitas dan inovasi berbasis potensi desa, kemitraan strategis, dan keberlanjutan Kampung Pramuka.',
            ],
            [
                'id' => 'petik_sinergitas',
                'tab_name' => 'SINERGITAS',
                'number' => 7,
                'name' => 'Sinergitas & Kemitraan',
                'weight' => 2.5,
                'total_indicators' => 3,
                'desc' => 'Penguatan jejaring kolaborasi lintas sektor, kerja bersama dalam program kepramukaan, dan pelibatan aktif para pemangku kepentingan.',
            ],
            [
                'id' => 'petik_digital',
                'tab_name' => 'INFO-DIGITAL',
                'number' => 8,
                'name' => 'Informasi & Dokumentasi Digital',
                'weight' => 3.5,
                'total_indicators' => 4,
                'desc' => 'Pengelolaan arsip digital tertib, keaktifan publikasi media sosial/website, pemanfaatan teknologi layanan, dan validitas informasi.',
            ],
            [
                'id' => 'petik_forum',
                'tab_name' => 'FORUM-PEMBINA',
                'number' => 9,
                'name' => 'Forum Pembina dan Pelatih',
                'weight' => 3.5,
                'total_indicators' => 4,
                'desc' => 'Pembentukan wadah komunikasi pembina dan pelatih, fasilitasi kelembagaan, aktivitas berbagi praktik baik, dan evaluasi berkelanjutan.',
            ],
            [
                'id' => 'petik_dkr',
                'tab_name' => 'DKR',
                'number' => 10,
                'name' => 'Dewan Kerja Ranting (DKR)',
                'weight' => 4.0,
                'total_indicators' => 5,
                'desc' => 'Daya dukung kwartir terhadap DKR, aktivitas pengembangan diri penegak/pandega, kontribusi ke kwartir dan DKC, serta kaderisasi berkesinambungan.',
            ],
            [
                'id' => 'petik_kelola',
                'tab_name' => 'TATA-KELOLA',
                'number' => 11,
                'name' => 'Tata Kelola & Kelembagaan Kwaran',
                'weight' => 4.0,
                'total_indicators' => 5,
                'desc' => 'Kesesuaian struktur organisasi, perencanaan renja terarah, ketertiban administrasi data, akuntabilitas LPJ, dan evaluasi program ranting.',
            ],
        ];
    }

    public static function getBidang2Indicators(): array
    {
        try {
            return Cache::remember('sauran.landing_bidang2_indicators', now()->addMinutes(15), function () {
                $rows = DB::table('app_md_indikator as i')
                    ->join('app_md_bidang as b', 'i.id_bidang', '=', 'b.id_bidang')
                    ->where('i.flag_del', 0)
                    ->where('b.flag_del', 0)
                    ->where(function ($query): void {
                        $query->where('b.group_bidang', 'bidang_2')
                            ->orWhere(function ($q): void {
                                $q->whereNull('b.group_bidang')->where('b.id_bidang', '>', 5);
                            });
                    })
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
                            'points' => fmod((float) $row->bobot_indikator, 1.0) === 0.0 ? (int) round((float) $row->bobot_indikator) : round((float) $row->bobot_indikator, 2),
                            'eviden' => (string) ($row->note_indikator ?: '-'),
                        ];
                    }

                    return $indicators;
                }

                return self::getFallbackBidang2Indicators();
            });
        } catch (Throwable $exception) {
            self::logFallback('bidang2_indicators', $exception);

            return self::getFallbackBidang2Indicators();
        }
    }

    public static function getFallbackBidang2Indicators(): array
    {
        return [
            // Kategori 1: Capaian Pramuka Garuda (5 SI)
            [
                'cat' => 'petik_garuda',
                'no' => 1,
                'name' => 'Meningkatnya capaian Pramuka Garuda sesuai target tahunan yang ditetapkan Kwaran',
                'points' => 50,
                'eviden' => 'Renja/Program Kerja, jadwal pembinaan, daftar hadir, laporan pembinaan, rekapitulasi target & realisasi, basis data/sertifikat penetapan.',
            ],
            [
                'cat' => 'petik_garuda',
                'no' => 2,
                'name' => 'Meningkatnya sebaran gugus depan penghasil Pramuka Garuda sesuai target tahunan yang ditetapkan Kwaran',
                'points' => 50,
                'eviden' => 'Renja/Program Kerja, program pembinaan, pemetaan Gudep, laporan pendampingan, rekapitulasi Gudep penghasil Garuda, basis data Gudep.',
            ],
            [
                'cat' => 'petik_garuda',
                'no' => 3,
                'name' => 'Meningkatnya ketersediaan Pembina pendamping yang memenuhi persyaratan untuk membina dan mendampingi peserta didik menuju Pramuka Garuda',
                'points' => 50,
                'eviden' => 'Pemetaan/analisis kebutuhan, data Pembina, surat tugas/penetapan, data kualifikasi, sertifikat, rekapitulasi pemenuhan kebutuhan.',
            ],
            [
                'cat' => 'petik_garuda',
                'no' => 4,
                'name' => 'Meningkatnya pendampingan Kwartir Ranting terhadap Gugus Depan dalam pencapaian Pramuka Garuda',
                'points' => 50,
                'eviden' => 'Pemetaan Gudep sasaran, daftar sasaran & penerima, catatan/laporan pendampingan, dokumentasi konsultasi, RTL.',
            ],
            [
                'cat' => 'petik_garuda',
                'no' => 5,
                'name' => 'Meningkatnya kapasitas Kwartir Ranting dalam menindaklanjuti hasil evaluasi tahunan Pramuka Garuda',
                'points' => 40,
                'eviden' => 'Laporan evaluasi tahunan, berita acara, notulen, catatan kendala, RTL/program perbaikan, data perbandingan capaian sebelum-sesudah.',
            ],

            // Kategori 2: Capaian Pramuka Teladan (5 SI)
            [
                'cat' => 'petik_teladan',
                'no' => 1,
                'name' => 'Meningkatnya persentase Pramuka Teladan sesuai target yang ditetapkan Kwaran',
                'points' => 50,
                'eviden' => 'Renja/Program Kerja, rekapitulasi target & realisasi, laporan pembinaan, data Pramuka Teladan, bukti penetapan/penghargaan.',
            ],
            [
                'cat' => 'petik_teladan',
                'no' => 2,
                'name' => 'Meningkatnya sebaran Gugus Depan penghasil Pramuka Teladan sesuai target tahunan yang ditetapkan Kwartir Ranting',
                'points' => 50,
                'eviden' => 'Renja/Program Kerja, jadwal pembinaan/pendampingan, rekap target & realisasi Gudep, daftar Gudep & berita acara.',
            ],
            [
                'cat' => 'petik_teladan',
                'no' => 3,
                'name' => 'Meningkatnya ketersediaan Pembina pendamping yang memenuhi persyaratan untuk membina dan mendampingi peserta didik menuju Pramuka Teladan',
                'points' => 50,
                'eviden' => 'Pemetaan kebutuhan, daftar Pembina pendamping & penugasan, data kualifikasi/sertifikat, rekap pemenuhan kebutuhan.',
            ],
            [
                'cat' => 'petik_teladan',
                'no' => 4,
                'name' => 'Meningkatnya pendampingan Kwartir Ranting terhadap Gugus Depan dalam pencapaian Pramuka Teladan',
                'points' => 50,
                'eviden' => 'Pemetaan Gudep sasaran, daftar pendampingan & dokumentasi, catatan proses/konsultasi, catatan RTL & laporan perkembangan.',
            ],
            [
                'cat' => 'petik_teladan',
                'no' => 5,
                'name' => 'Meningkatnya kapasitas Kwartir Ranting dalam menindaklanjuti hasil evaluasi tahunan pembinaan Pramuka Teladan',
                'points' => 40,
                'eviden' => 'Laporan evaluasi & rekap capaian, catatan kendala & analisis, RTL & laporan penugasan, perbandingan perkembangan capaian.',
            ],

            // Kategori 3: Pemenuhan Kebutuhan Pembina dan Pelatih (3 SI)
            [
                'cat' => 'petik_pembina',
                'no' => 1,
                'name' => 'Meningkatnya pemenuhan kebutuhan Pembina dan Pelatih oleh Kwartir Ranting',
                'points' => 50,
                'eviden' => 'Data/pemetaan kebutuhan, penetapan kebutuhan di Renja, program/fasilitasi kursus & penugasan, rekapitulasi kebutuhan & ketersediaan.',
            ],
            [
                'cat' => 'petik_pembina',
                'no' => 2,
                'name' => 'Adanya pendayagunaan Pembina dan Pelatih oleh Kwartir Ranting sesuai kebutuhan pembinaan dan pelatihan',
                'points' => 40,
                'eviden' => 'Pemetaan pendayagunaan, surat tugas, jadwal kegiatan, daftar hadir, laporan pelaksanaan, dokumentasi kegiatan berkala.',
            ],
            [
                'cat' => 'petik_pembina',
                'no' => 3,
                'name' => 'Adanya upaya Kwartir Ranting dalam memperkuat kapasitas Pembina dan Pelatih sesuai kebutuhan pembinaan dan pelatihan',
                'points' => 40,
                'eviden' => 'Pemetaan kebutuhan penguatan, program/jadwal bimtek/kursus, daftar hadir, sertifikat, laporan hasil & evaluasi penerapan.',
            ],

            // Kategori 4: Akreditasi Gugus Depan (5 SI)
            [
                'cat' => 'petik_akreditasi',
                'no' => 1,
                'name' => 'Adanya Gudep yang valid dan mutakhir sebagai dasar pembinaan dan akreditasi oleh Kwaran',
                'points' => 40,
                'eviden' => 'Data/daftar Gudep Kwaran, hasil verifikasi data & SK, pembaruan database berkala, pemetaan Gudep sasaran akreditasi.',
            ],
            [
                'cat' => 'petik_akreditasi',
                'no' => 2,
                'name' => 'Adanya komitmen Kwaran dalam mendorong dan mengawal akreditasi Gudep',
                'points' => 40,
                'eviden' => 'Kebijakan/Renja komitmen akreditasi, sosialisasi & surat edaran, catatan monitoring & pendampingan, rekap progres akreditasi.',
            ],
            [
                'cat' => 'petik_akreditasi',
                'no' => 3,
                'name' => 'Adanya upaya Kwaran dalam menyiapkan Pembina dan Asesor untuk mendukung akreditasi Gudep',
                'points' => 40,
                'eviden' => 'Pemetaan kebutuhan Asesor/Pembina, bimtek/pelatihan akreditasi, daftar hadir/sertifikat, surat tugas pendampingan akreditasi.',
            ],
            [
                'cat' => 'petik_akreditasi',
                'no' => 4,
                'name' => 'Adanya pengawalan Kwaran terhadap proses akreditasi Gudep',
                'points' => 50,
                'eviden' => 'Pemetaan Gudep sasaran, catatan pendampingan & komunikasi aktif, pemantauan status proses, tindak lanjut kendala, laporan pengawalan tuntas.',
            ],
            [
                'cat' => 'petik_akreditasi',
                'no' => 5,
                'name' => 'Adanya tindak lanjut Kwartir Ranting terhadap hasil akreditasi Gugus Depan',
                'points' => 50,
                'eviden' => 'Rekapitulasi hasil akreditasi, catatan RTL perbaikan, laporan fasilitasi/pembinaan perbaikan, pemantauan progres, evaluasi pembinaan lanjutan.',
            ],

            // Kategori 5: Pengabdian Masyarakat (5 SI)
            [
                'cat' => 'petik_abdimas',
                'no' => 1,
                'name' => 'Adanya perencanaan pengabdian masyarakat oleh Kwartir Ranting sesuai kebutuhan dan kondisi masyarakat',
                'points' => 50,
                'eviden' => 'Hasil identifikasi kebutuhan masyarakat, proposal/program kerja pengabdian, data kesesuaian SDM/sarana, notulen koordinasi, jadwal pelaksanaan.',
            ],
            [
                'cat' => 'petik_abdimas',
                'no' => 2,
                'name' => 'Adanya penggerakan potensi kepramukaan oleh Kwaran dalam pelaksanaan pengabdian masyarakat',
                'points' => 50,
                'eviden' => 'Pemetaan potensi Gudep/Saka/Relawan, surat tugas/undangan aksi, pembagian tugas sesuai kebutuhan, laporan optimalisasi keterlibatan, rekap program berkelanjutan.',
            ],
            [
                'cat' => 'petik_abdimas',
                'no' => 3,
                'name' => 'Adanya respons Kwaran terhadap kebutuhan dan/atau permasalahan masyarakat melalui pengabdian kepramukaan',
                'points' => 50,
                'eviden' => 'Catatan identifikasi masalah masyarakat, laporan aksi tanggap/baksos, dokumentasi kesesuaian tindakan, testimoni/umpan balik masyarakat, RTL program lanjutan.',
            ],
            [
                'cat' => 'petik_abdimas',
                'no' => 4,
                'name' => 'Adanya konsistensi Kwaran dalam melaksanakan pengabdian masyarakat sesuai kebutuhan dan kemampuan',
                'points' => 50,
                'eviden' => 'Rekap kegiatan berkala, laporan kesesuaian kebutuhan & sumber daya, dokumentasi keberlanjutan program, catatan evaluasi & RTL perbaikan.',
            ],
            [
                'cat' => 'petik_abdimas',
                'no' => 5,
                'name' => 'Adanya upaya Kwaran dalam menyiapkan SDM yang siap digerakkan untuk pengabdian masyarakat',
                'points' => 50,
                'eviden' => 'Pemetaan SDM relawan, surat tugas peran, materi pembekalan & sertifikat orientasi, daftar SDM siap gerak, rekap pemeliharaan kapasitas lanjutan.',
            ],

            // Kategori 6: Kampung Pramuka (5 SI)
            [
                'cat' => 'petik_kampung',
                'no' => 1,
                'name' => 'Pembentukan dan/atau Perintisan - Adanya komitmen Kwaran dalam membentuk dan/atau merintis KP sesuai pedoman yang berlaku',
                'points' => 40,
                'eviden' => 'SK penetapan/komitmen KP, notulen & surat koordinasi dengan pihak desa/stakeholder, penetapan lokasi & tim pengelola, laporan pengawalan perintisan.',
            ],
            [
                'cat' => 'petik_kampung',
                'no' => 2,
                'name' => 'Adanya pengawalan Kwaran terhadap pelaksanaan KP sesuai pedoman dan kondisi wilayah',
                'points' => 40,
                'eviden' => 'Laporan kesesuaian pedoman KP, pemetaan potensi wilayah, catatan monitoring & kunjungan berkala, rekomendasi RTL perbaikan nyata.',
            ],
            [
                'cat' => 'petik_kampung',
                'no' => 3,
                'name' => 'Adanya aktivitas dan inovasi KP yang sesuai dengan potensi dan kebutuhan masyarakat',
                'points' => 40,
                'eviden' => 'Program kegiatan sesuai kebutuhan warga, dokumentasi pemanfaatan potensi unggulan, dokumentasi produk inovasi/karya warga, testimoni & data penerima manfaat.',
            ],
            [
                'cat' => 'petik_kampung',
                'no' => 4,
                'name' => 'Adanya kemitraan Kwaran dalam mendukung pelaksanaan dan pengembangan KP Pramuka',
                'points' => 40,
                'eviden' => 'MoU/perjanjian kerja sama mitra, dokumentasi dukungan sarana/tenaga/CSR, produk hasil kemitraan, agenda tindak lanjut penguatan jejaring.',
            ],
            [
                'cat' => 'petik_kampung',
                'no' => 5,
                'name' => 'Adanya upaya Kwaran dalam menjaga keberlangsungan dan mengembangkan KP Pramuka',
                'points' => 40,
                'eviden' => 'Jadwal kegiatan konsisten, program kerja inovasi lanjutan, pendampingan kapasitas pengelola, laporan evaluasi & RTL pengembangan berkala.',
            ],

            // Kategori 7: Sinergitas & Kemitraan (3 SI)
            [
                'cat' => 'petik_sinergitas',
                'no' => 1,
                'name' => 'Adanya upaya Kwaran memperkuat jejaring dengan berbagai pihak untuk mendukung Gerakan Pramuka',
                'points' => 40,
                'eviden' => 'Daftar mitra jejaring, dokumentasi komunikasi/pertemuan, data keberagaman mitra strategis, laporan pemanfaatan dukungan fasilitas/sumber daya, agenda kerja sama berkala.',
            ],
            [
                'cat' => 'petik_sinergitas',
                'no' => 2,
                'name' => 'Adanya kerja bersama Kwaran dengan berbagai pihak dalam mendukung program dan kegiatan kepramukaan',
                'points' => 40,
                'eviden' => 'Nota kesepahaman/surat kerja sama, rencana kegiatan bersama, dokumentasi kontribusi tenaga/fasilitas, laporan agenda kolaborasi lanjutan.',
            ],
            [
                'cat' => 'petik_sinergitas',
                'no' => 3,
                'name' => 'Adanya upaya Kwaran melibatkan berbagai pihak dalam mendukung dan memperkuat Gerakan Pramuka',
                'points' => 40,
                'eviden' => 'Surat undangan & daftar pihak terlibat, dokumentasi partisipasi aktif mitra dalam program kepramukaan, bukti penguatan sumber daya, evaluasi perluasan jejaring.',
            ],

            // Kategori 8: Informasi & Dokumentasi Digital (4 SI)
            [
                'cat' => 'petik_digital',
                'no' => 1,
                'name' => 'Adanya pengelolaan informasi dan dokumentasi digital Kwaran secara tertib, mutakhir, dan mudah ditelusuri',
                'points' => 40,
                'eviden' => 'Folder/arsip digital terstruktur, riwayat pembaruan berkala, indeks/tautan akses sistematis, SOP & rekap pengelolaan tertib.',
            ],
            [
                'cat' => 'petik_digital',
                'no' => 2,
                'name' => 'Adanya publikasi kegiatan dan capaian Kwaran melalui media yang sesuai secara aktif dan informatif',
                'points' => 40,
                'eviden' => 'Tautan publikasi media/website/medsos, kesesuaian kanal informasi, kalender konten & frekuensi unggahan, infografis/berita informatif berkualitas.',
            ],
            [
                'cat' => 'petik_digital',
                'no' => 3,
                'name' => 'Adanya pemanfaatan teknologi digital untuk meningkatkan efektivitas pengelolaan dan pelayanan Kwaran',
                'points' => 40,
                'eviden' => 'Aplikasi/sistem database digital, formulir online & kanal layanan, dokumentasi percepatan alur layanan, pembaruan berkelanjutan sistem.',
            ],
            [
                'cat' => 'petik_digital',
                'no' => 4,
                'name' => 'Adanya upaya Kwaran menjaga informasi digital tetap mutakhir, relevan, dan dapat dipercaya',
                'points' => 40,
                'eviden' => 'Riwayat pembaruan data terkini, verifikasi sumber dokumen resmi, mekanisme koreksi data kedaluwarsa, catatan evaluasi akurasi informasi digital.',
            ],

            // Kategori 9: Forum Pembina dan Pelatih (4 SI)
            [
                'cat' => 'petik_forum',
                'no' => 1,
                'name' => 'Adanya data Pembina dan Pelatih serta upaya Kwartir Ranting membentuk forum Pembina dan Pelatih sesuai kebutuhan wilayah',
                'points' => 40,
                'eviden' => 'Basis data lengkap & mutakhir Pembina/Pelatih, hasil pemetaan kebutuhan forum, SK pembentukan forum, agenda pertemuan merespons kebutuhan pembinaan.',
            ],
            [
                'cat' => 'petik_forum',
                'no' => 2,
                'name' => 'Adanya fasilitasi Kwaran terhadap forum Pembina dan Pelatih agar dapat menjalankan fungsi dan perannya',
                'points' => 40,
                'eviden' => 'SK penetapan forum & surat tugas, program kerja & notulen forum, fasilitasi tempat/narasumber/sumber daya, catatan tindak lanjut usulan forum.',
            ],
            [
                'cat' => 'petik_forum',
                'no' => 3,
                'name' => 'Adanya aktivitas forum Pembina dan Pelatih yang menjalankan fungsi komunikasi, berbagi, dan penguatan pembinaan kepramukaan',
                'points' => 40,
                'eviden' => 'Dokumentasi pertemuan/grup komunikasi aktif, materi berbagi praktik baik kepramukaan, kegiatan penguatan kapasitas pembinaan, testimoni manfaat penerapan di gudep.',
            ],
            [
                'cat' => 'petik_forum',
                'no' => 4,
                'name' => 'Adanya upaya Kwartir Ranting menjaga forum Pembina dan Pelatih tetap berjalan dan berkembang sesuai kebutuhan',
                'points' => 40,
                'eviden' => 'Jadwal pertemuan berkala, notulen respons aspirasi forum, program kerja pengembangan kapasitas baru, hasil evaluasi & RTL pembinaan berkelanjutan.',
            ],

            // Kategori 10: Dewan Kerja Ranting (DKR) (5 SI)
            [
                'cat' => 'petik_dkr',
                'no' => 1,
                'name' => 'Daya Dukung Kwaran - Adanya daya dukung Kwaran dalam pembinaan dan penguatan DKR sebagai wadah Penegak dan Pandega',
                'points' => 40,
                'eviden' => 'Data anggota & struktur DKR, SK penetapan & fasilitasi sanggar/sekretariat DKR, kegiatan pembinaan/pendampingan kapasitas DKR berkala, program kerja mandiri DKR aktif.',
            ],
            [
                'cat' => 'petik_dkr',
                'no' => 2,
                'name' => 'Adanya aktivitas DKR yang mencerminkan fungsinya sebagai wadah Penegak dan Pandega dalam pengembangan diri, komunikasi, dan kegiatan kepramukaan',
                'points' => 40,
                'eviden' => 'Laporan kegiatan pengembangan diri, forum komunikasi Penegak/Pandega, dokumentasi giat prestasi/latihan bersama, hasil umpan balik & manfaat nyata peserta.',
            ],
            [
                'cat' => 'petik_dkr',
                'no' => 3,
                'name' => 'Adanya upaya Kwaran memanfaatkan DKR sebagai wadah pengembangan kepemimpinan, kemandirian, dan aktualisasi Penegak dan Pandega',
                'points' => 40,
                'eviden' => 'Program latihan kepemimpinan DKR, hasil karya & kemandirian usaha DKR, kepanitiaan giat kepramukaan oleh DKR, pendampingan & ruang aktualisasi resmi.',
            ],
            [
                'cat' => 'petik_dkr',
                'no' => 4,
                'name' => 'Adanya kontribusi DKR dalam mendukung kegiatan dan pencapaian Kwaran serta penguatan DKC',
                'points' => 40,
                'eviden' => 'Surat tugas keterlibatan DKR dalam agenda kwartir, capaian program kwartir yang didukung DKR, partisipasi aktif kegiatan DKC, agenda kemitraan berkala DKR-DKC.',
            ],
            [
                'cat' => 'petik_dkr',
                'no' => 5,
                'name' => 'Adanya upaya Kwaran menyiapkan regenerasi DKR melalui kaderisasi Penegak dan Pandega secara berkesinambungan',
                'points' => 40,
                'eviden' => 'Basis data calon kader Penegak/Pandega, program/kegiatan kaderisasi terarah, penugasan kepanitiaan untuk pengalaman kader, rencana regenerasi suksesi kepengurusan DKR.',
            ],

            // Kategori 11: Tata Kelola & Kelembagaan Kwaran (5 SI)
            [
                'cat' => 'petik_kelola',
                'no' => 1,
                'name' => 'Kelembagaan Kwaran - Adanya kelembagaan Kwaran yang terbentuk sesuai ketentuan dan mampu menjalankan fungsi organisasi',
                'points' => 40,
                'eviden' => 'SK susunan kepengurusan lengkap, kelengkapan andalan & badan kelengkapan, laporan pelaksanaan program kerja, notulen rapat evaluasi berkala.',
            ],
            [
                'cat' => 'petik_kelola',
                'no' => 2,
                'name' => 'Adanya perencanaan kerja Kwaran yang menjadi dasar pelaksanaan program dan kegiatan secara terarah',
                'points' => 40,
                'eviden' => 'Renja/program kerja tahunan disahkan, matriks prioritas target program, dokumen keterhubungan rencana & realisasi kegiatan, catatan penyesuaian evaluasi berkala.',
            ],
            [
                'cat' => 'petik_kelola',
                'no' => 3,
                'name' => 'Administrasi dan Data Organisasi - Adanya administrasi dan data organisasi Kwaran yang tertib, lengkap, mutakhir, dan dapat digunakan untuk mendukung pengelolaan organisasi',
                'points' => 40,
                'eviden' => 'Buku register surat & arsip digital tertib, database Gudep/anggota/kegiatan mutakhir, laporan pemutakhiran berkala, dokumen pemanfaatan data dalam perencanaan.',
            ],
            [
                'cat' => 'petik_kelola',
                'no' => 4,
                'name' => 'Pertanggungjawaban Kwaran - Adanya pertanggungjawaban Kwaran atas pelaksanaan program, kegiatan, keputusan, dan pengelolaan sumber daya organisasi',
                'points' => 40,
                'eviden' => 'LPJ pelaksanaan program berkala, berita acara keputusan organisasi, laporan keuangan & inventaris barang terverifikasi, RTL perbaikan tata kelola.',
            ],
            [
                'cat' => 'petik_kelola',
                'no' => 5,
                'name' => 'Evaluasi dan Tindak Lanjut - Adanya evaluasi terhadap pelaksanaan organisasi serta tindak lanjut perbaikan oleh Kwaran',
                'points' => 40,
                'eviden' => 'Laporan musppanitera/raker ranting, catatan identifikasi kendala organisasi, program perbaikan/RTL tertulis, perbandingan capaian kinerja sebelum & sesudah evaluasi.',
            ],
        ];
    }

    public static function formatWeight(float $value): string
    {
        $formatted = number_format(round($value, 2), 2, '.', '');

        return rtrim(rtrim($formatted, '0'), '.');
    }

    /**
     * Normalize SCRIPT_NAME and REQUEST_URI when Apache rewrites a subdirectory root into public/index.php.
     *
     * @param  array<string, mixed>  $server
     */
    public static function normalizeSubdirectoryServerVars(array &$server): void
    {
        $scriptName = isset($server['SCRIPT_NAME']) && is_string($server['SCRIPT_NAME']) ? $server['SCRIPT_NAME'] : '';
        $requestUri = isset($server['REQUEST_URI']) && is_string($server['REQUEST_URI']) ? $server['REQUEST_URI'] : '';

        if ($scriptName === '' || $requestUri === '' || ! str_ends_with($scriptName, '/public/index.php')) {
            return;
        }

        $basePrefix = substr($scriptName, 0, -strlen('/public/index.php'));
        $publicPrefix = $basePrefix.'/public';

        if (
            $requestUri === $publicPrefix
            || str_starts_with($requestUri, $publicPrefix.'/')
            || str_starts_with($requestUri, $publicPrefix.'?')
        ) {
            return;
        }

        $matchesBase = $basePrefix === ''
            || $requestUri === $basePrefix
            || str_starts_with($requestUri, $basePrefix.'/')
            || str_starts_with($requestUri, $basePrefix.'?');

        if (! $matchesBase) {
            return;
        }

        $cleanScript = $basePrefix.'/index.php';
        $server['SCRIPT_NAME'] = $cleanScript;
        $server['PHP_SELF'] = $cleanScript;

        if ($basePrefix !== '' && $requestUri === $basePrefix) {
            $server['REQUEST_URI'] = $basePrefix.'/';
        } elseif ($basePrefix !== '' && str_starts_with($requestUri, $basePrefix.'?')) {
            $server['REQUEST_URI'] = $basePrefix.'/?'.substr($requestUri, strlen($basePrefix) + 1);
        }
    }

    public static function weightedCategoryScore(float $rawPoints, float $maxPoints, float $weight): float
    {
        if ($rawPoints <= 0.0 || $weight <= 0.0) {
            return 0.0;
        }

        return round($rawPoints * ($weight / 100.0), 2);
    }

    /**
     * Peak accumulated points per bidang across all active Kwarrans for the given period.
     *
     * @return array{mandiri: array<int, float>, akhir: array<int, float>}
     */
    public static function peakPointsByBidang(int $periodeId): array
    {
        $rows = DB::table('app_md_penilaian as pen')
            ->join('app_md_instansi as inst', function ($join): void {
                $join->on('inst.id_instansi', '=', 'pen.id_instansi')
                    ->where('inst.cat_instansi', 'KWARRAN')
                    ->where('inst.status_aktif', 'AKTIF')
                    ->where('inst.flag_del', 0);
            })
            ->join('app_md_indikator as ind', function ($join): void {
                $join->on('ind.id_indikator', '=', 'pen.id_indikator')
                    ->where('ind.flag_del', 0);
            })
            ->where('pen.id_periode', $periodeId)
            ->where('pen.flag_del', 0)
            ->groupBy('pen.id_instansi', 'ind.id_bidang')
            ->select([
                'ind.id_bidang',
                DB::raw('COALESCE(SUM(pen.val_nilai0), 0) as sum_self'),
                DB::raw('COALESCE(SUM(pen.val_nilai1), 0) as sum_asesor'),
            ])
            ->get();

        $mandiri = [];
        $akhir = [];

        foreach ($rows as $row) {
            $bidangId = (int) $row->id_bidang;
            $sumSelf = round(max(0.0, (float) $row->sum_self), 2);
            $sumAsesor = round(max(0.0, (float) $row->sum_asesor), 2);

            if ($sumSelf > ($mandiri[$bidangId] ?? 0.0)) {
                $mandiri[$bidangId] = $sumSelf;
            }
            if ($sumAsesor > ($akhir[$bidangId] ?? 0.0)) {
                $akhir[$bidangId] = $sumAsesor;
            }
        }

        return [
            'mandiri' => $mandiri,
            'akhir' => $akhir,
        ];
    }

    private static function logFallback(string $dataset, Throwable $exception): void
    {
        Log::warning('sauran.public_data_fallback', [
            'dataset' => $dataset,
            'exception' => $exception,
        ]);
    }
}
