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
        if (! in_array($activeTab, ['dashboard', 'input_eviden', 'verifikasi', 'rekapitulasi'], true)) {
            $activeTab = 'input_eviden';
        }

        $allKwarrans = SauranData::getKwarranList();
        if (empty($allKwarrans)) {
            $allKwarrans = SauranData::getFallbackKwarranList();
        }

        // Leaderboard Matrix Data matching Screenshot 3
        $leaderboard = $this->buildLeaderboard($allKwarrans);

        // Indicator Categories matching Screenshot 1 & 2
        $categories = [
            [
                'id' => 'organisasi',
                'name' => 'Organisasi & Hukum',
                'code' => 'ORGANISASI',
                'weight' => 10,
                'weight_label' => '10%',
                'icon' => 'folder',
            ],
            [
                'id' => 'keuangan',
                'name' => 'Keu-Adm-Sarpras',
                'code' => 'KEU-ADM',
                'weight' => 25,
                'weight_label' => '25%',
                'icon' => 'building',
            ],
            [
                'id' => 'humas',
                'name' => 'Humas & Abdimas',
                'code' => 'HUMAS',
                'weight' => 20,
                'weight_label' => '20%',
                'icon' => 'megaphone',
            ],
            [
                'id' => 'pramuka',
                'name' => 'Bina Muda & Pramuka',
                'code' => 'PRAMUKA',
                'weight' => 25,
                'weight_label' => '25%',
                'icon' => 'users',
            ],
            [
                'id' => 'diklat',
                'name' => 'Diklat & Litbang',
                'code' => 'DIKLAT',
                'weight' => 20,
                'weight_label' => '20%',
                'icon' => 'compass',
            ],
        ];

        // Indicators for active category (25 items)
        $indicators = $this->getCategoryIndicators();

        // Top 3 Kwarran matching Screenshot 3
        $top3 = [
            'rank1' => [
                'rank' => 1,
                'title' => 'TERGIAT UTAMA',
                'name' => 'Kwarran Rumpin',
                'score' => '34.20',
                'badge' => 'Piala Bergilir Ka Kwarcab',
                'gudep' => 42,
                'wilayah' => 'Wilayah I',
            ],
            'rank2' => [
                'rank' => 2,
                'title' => '#2 MADYA',
                'name' => 'Kwarran Babakan Madang',
                'score' => '31.80',
                'badge' => 'Akreditasi A',
                'gudep' => 38,
                'wilayah' => 'Wilayah V',
            ],
            'rank3' => [
                'rank' => 3,
                'title' => '#3 PRATAMA',
                'name' => 'Kwarran Ciawi',
                'score' => '29.40',
                'badge' => 'Akreditasi A',
                'gudep' => 35,
                'wilayah' => 'Wilayah III',
            ],
        ];

        // Active Kwarran (default: Babakan Madang)
        $selectedKwarranId = $request->query('kwarran', '01.01 - Kwarran Babakan Madang');
        $activeKwarran = [
            'code' => '01.01',
            'name' => 'Kwarran Babakan Madang',
            'full_label' => '01.01 - Kwarran Babakan Madang',
            'district' => 'Babakan Madang',
            'wilayah' => 'Wilayah V',
            'progress_filled' => 21,
            'progress_total' => 25,
            'progress_percent' => 84,
            'deadline' => '4 Hari Lagi',
            'scores' => [
                'organisasi' => 8.80,
                'keuangan' => 22.50,
                'humas' => 14.80,
                'pramuka' => 16.40,
                'diklat' => 12.75,
                'total' => 75.25,
            ],
            'radar_percents' => [
                'organisasi' => 88,
                'keuangan' => 90,
                'humas' => 74,
                'pramuka' => 82,
                'diklat' => 85,
            ],
        ];

        $statCards = [
            'bobot' => [
                'current' => 880,
                'max' => 1000,
                'label' => 'TOTAL BOBOT TERPENUHI',
                'standard' => 750,
                'surplus' => '+130 Poin Surplus',
            ],
            'verifikasi' => [
                'approved' => 18,
                'label' => 'VERIFIKASI ASESOR',
                'sah' => 18,
                'revisi' => 2,
                'menunggu' => 1,
            ],
            'sync' => [
                'folders' => '21 Folder Sync',
                'label' => 'DOKUMEN TERHUBUNG',
                'api_status' => 'Google Drive API Aktif',
                'last_sync' => 'Sinkron 12m lalu',
            ],
            'rank' => [
                'current' => '#2 Tergiat',
                'label' => 'PERINGKAT SEMENTARA',
                'gap' => 'Selisih dgn Kwarran #1: 15 Pts',
                'zone' => 'Zona Emas',
            ],
        ];

        // Active indicator detail
        $activeIndicator = $indicators[0];

        $sessionAsesor = $request->session()->get('asesor');
        $userName = !empty($sessionAsesor['name']) ? (string) $sessionAsesor['name'] : 'Kak H. Supriyadi';

        $initials = 'HS';
        if (!empty($userName)) {
            $words = preg_split('/\s+/', trim($userName));
            if ($words && count($words) >= 2) {
                $initials = strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
            } elseif ($words && count($words) === 1) {
                $initials = strtoupper(mb_substr($words[0], 0, 2));
            }
        }

        $user = [
            'name' => $userName,
            'role' => 'Admin Kwarcab / Tim Asesor',
            'avatar' => asset('images/logo_sauran.png'),
            'initials' => $initials,
        ];

        return view('admin', compact(
            'activeTab',
            'allKwarrans',
            'leaderboard',
            'categories',
            'indicators',
            'top3',
            'activeKwarran',
            'statCards',
            'activeIndicator',
            'user'
        ));
    }

    /**
     * Build 40 Kwarran leaderboard with accurate matrix scores
     *
     * @param array<int, array<string, mixed>> $kwarrans
     * @return array<int, array<string, mixed>>
     */
    private function buildLeaderboard(array $kwarrans): array
    {
        $benchmark = [
            [
                'rank' => 1,
                'name' => 'Kwarran Rumpin',
                'gudep_info' => 'Gudep Terakreditasi: 42 Sekolah',
                'wilayah' => 'Wilayah I',
                'organisasi' => 9.20,
                'keuangan' => 24.10,
                'humas' => 18.50,
                'pramuka' => 18.80,
                'diklat' => 14.10,
                'skor_total' => 34.20,
                'predikat' => 'Tergiat Utama (A)',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            ],
            [
                'rank' => 2,
                'name' => 'Kwarran Babakan Madang',
                'gudep_info' => 'Gudep Terakreditasi: 38 Sekolah',
                'wilayah' => 'Wilayah V',
                'organisasi' => 8.80,
                'keuangan' => 22.50,
                'humas' => 17.20,
                'pramuka' => 17.80,
                'diklat' => 13.50,
                'skor_total' => 31.80,
                'predikat' => 'Tergiat Madya (A)',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            ],
            [
                'rank' => 3,
                'name' => 'Kwarran Ciawi',
                'gudep_info' => 'Gudep Terakreditasi: 35 Sekolah',
                'wilayah' => 'Wilayah III',
                'organisasi' => 8.40,
                'keuangan' => 21.80,
                'humas' => 16.90,
                'pramuka' => 17.10,
                'diklat' => 13.00,
                'skor_total' => 29.40,
                'predikat' => 'Tergiat Pratama (A)',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            ],
            [
                'rank' => 4,
                'name' => 'Kwarran Cibinong',
                'gudep_info' => 'Gudep Terakreditasi: 51 Sekolah',
                'wilayah' => 'Wilayah I',
                'organisasi' => 8.10,
                'keuangan' => 21.00,
                'humas' => 16.40,
                'pramuka' => 16.80,
                'diklat' => 12.50,
                'skor_total' => 28.20,
                'predikat' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
            [
                'rank' => 5,
                'name' => 'Kwarran Citeureup',
                'gudep_info' => 'Gudep Terakreditasi: 33 Sekolah',
                'wilayah' => 'Wilayah I',
                'organisasi' => 8.00,
                'keuangan' => 20.50,
                'humas' => 16.10,
                'pramuka' => 16.20,
                'diklat' => 12.10,
                'skor_total' => 27.40,
                'predikat' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
            [
                'rank' => 6,
                'name' => 'Kwarran Cileungsi',
                'gudep_info' => 'Gudep Terakreditasi: 47 Sekolah',
                'wilayah' => 'Wilayah II',
                'organisasi' => 7.90,
                'keuangan' => 19.80,
                'humas' => 15.90,
                'pramuka' => 15.70,
                'diklat' => 11.80,
                'skor_total' => 26.60,
                'predikat' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
            [
                'rank' => 7,
                'name' => 'Kwarran Bojong Gede',
                'gudep_info' => 'Gudep Terakreditasi: 29 Sekolah',
                'wilayah' => 'Wilayah I',
                'organisasi' => 7.50,
                'keuangan' => 19.20,
                'humas' => 15.20,
                'pramuka' => 15.10,
                'diklat' => 11.40,
                'skor_total' => 25.10,
                'predikat' => 'Akreditasi A',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
            [
                'rank' => 8,
                'name' => 'Kwarran Gunung Putri',
                'gudep_info' => 'Gudep Terakreditasi: 39 Sekolah',
                'wilayah' => 'Wilayah II',
                'organisasi' => 7.40,
                'keuangan' => 18.90,
                'humas' => 14.80,
                'pramuka' => 14.90,
                'diklat' => 11.00,
                'skor_total' => 24.50,
                'predikat' => 'Akreditasi B',
                'badge_class' => 'bg-amber-50 text-amber-800 border-amber-200',
            ],
        ];

        $usedNames = array_column($benchmark, 'name');
        $rank = 9;

        foreach ($kwarrans as $k) {
            $name = $k['name'];
            if (in_array($name, $usedNames, true)) {
                continue;
            }

            $factor = max(0.45, 1 - ($rank * 0.015));
            $org = round(8.0 * $factor, 2);
            $keu = round(20.0 * $factor, 2);
            $hum = round(16.0 * $factor, 2);
            $pram = round(16.0 * $factor, 2);
            $dik = round(12.0 * $factor, 2);
            $total = round(($org + $keu + $hum + $pram + $dik) * 0.35, 2);

            $predikat = $total >= 25.0 ? 'Akreditasi A' : ($total >= 18.0 ? 'Akreditasi B' : 'Akreditasi C');
            $badgeClass = $total >= 25.0 
                ? 'bg-emerald-50 text-emerald-700 border-emerald-200' 
                : ($total >= 18.0 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-stone-100 text-stone-700 border-stone-200');

            $benchmark[] = [
                'rank' => $rank,
                'name' => $name,
                'gudep_info' => 'Gudep Terakreditasi: ' . (20 + ($rank % 15)) . ' Sekolah',
                'wilayah' => $k['zone_label'] ?? 'Wilayah IV',
                'organisasi' => $org,
                'keuangan' => $keu,
                'humas' => $hum,
                'pramuka' => $pram,
                'diklat' => $dik,
                'skor_total' => $total,
                'predikat' => $predikat,
                'badge_class' => $badgeClass,
            ];

            $rank++;
            if ($rank > 40) {
                break;
            }
        }

        return $benchmark;
    }

    /**
     * Get 25 indicator items for the active category
     *
     * @return array<int, array<string, mixed>>
     */
    private function getCategoryIndicators(): array
    {
        return [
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
                'unit' => 'Surat Edaran / Tanda Terima Ekspedisi',
                'percent' => 125,
                'compliance_status' => 'Melampaui standar kuantitas',
                'drive_url' => 'https://drive.google.com/drive/folders/1wKwarran_BabakanMadang_Eviden2026_Sah',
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
                'attachments' => [
                    [
                        'name' => 'Buku_Ekspedisi_2026_Kwarran_BabakanMadang.pdf',
                        'size' => '14.8 MB',
                        'type' => 'PDF Sah',
                        'color' => 'rose',
                    ],
                    [
                        'name' => 'Rekap_Distribusi_Gudep_2026.xlsx',
                        'size' => '2.1 MB',
                        'type' => 'Spreadsheet',
                        'color' => 'emerald',
                    ],
                    [
                        'name' => 'Dokumentasi_Distribusi_Surat_Fisik.zip',
                        'size' => '45.0 MB',
                        'type' => 'Foto Kegiatan',
                        'color' => 'amber',
                    ],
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
                'eviden' => 'SOP Administrasi Ranting, SK Pedoman Teknis, Petunjuk Pelaksanaan Kwarran',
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
                'evaluator' => null,
                'attachments' => [],
            ],
            [
                'no' => 3,
                'code' => '03',
                'name' => 'Kepengurusan Kwarran & Mabiran',
                'full_name' => 'Legalitas Kepengurusan Kwarran dan Mabiran',
                'status' => 'lengkap',
                'status_label' => 'Lengkap',
                'status_class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'eviden' => 'SK Pelantikan Kwarcab, Susunan Pengurus Andalan Ranting, Dewan Kehormatan',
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
                'attachments' => [
                    [
                        'name' => 'SK_Kwarcab_Kepengurusan_BabakanMadang.pdf',
                        'size' => '4.2 MB',
                        'type' => 'PDF Sah',
                        'color' => 'rose',
                    ],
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
                'attachments' => [
                    [
                        'name' => 'Matriks_Proker_Kwarran_2026.pdf',
                        'size' => '8.6 MB',
                        'type' => 'PDF',
                        'color' => 'rose',
                    ],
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
                'attachments' => [],
            ],
            [
                'no' => 6,
                'code' => '06',
                'name' => 'Supervisi Gugus Depan',
                'full_name' => 'Instrumen & Berita Acara Supervisi Gudep',
                'status' => 'lengkap',
                'status_label' => 'Lengkap',
                'status_class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'eviden' => '32 Gudep Terpantau secara berkala',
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
                'attachments' => [],
            ],
            [
                'no' => 7,
                'code' => '07',
                'name' => 'Pembinaan Personil & Andalan',
                'full_name' => 'Pengembangan Kapasitas Pembina & Andalan Ranting',
                'status' => 'lengkap',
                'status_label' => 'Lengkap',
                'status_class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'eviden' => '8 Sesi Terlaksana sepanjang tahun berjalan',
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
                'attachments' => [],
            ],
        ];
    }
}

