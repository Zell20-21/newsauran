<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SauranData
{
    public static function getMetadata(): array
    {
        return [
            'name' => 'SAURAN',
            'full_name' => 'Sistem Analisis Unggulan Ranting',
            'code' => 'PH-2530',
            'program' => 'Program Hebat 2030',
            'tagline' => 'Ngukur Prestasi, Nguatkeun Kolaborasi',
            'institution' => 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor',
            'unit' => 'Bidang Komunikasi, Media dan Teknologi Informasi',
            'committee' => 'Komisi Evaluasi Tergiat (KET)',
            'description' => 'Website resmi penilaian Kwartir Ranting Tergiat di lingkungan Pramuka Kabupaten Bogor. Di sini pengurus kwartir ranting dapat mengisi evaluasi mandiri dan melampirkan berkas bukti kegiatan secara online untuk dinilai oleh tim kwarcab.',
            'year' => date('Y'),
        ];
    }

    public static function getWorkflow(): array
    {
        return [
            [
                'step' => '1',
                'title' => 'Masuk ke Akun Ranting',
                'desc' => 'Pilih nama ranting Anda dan masukkan PIN resmi yang sudah dibagikan oleh Kwarcab Kabupaten Bogor.',
            ],
            [
                'step' => '2',
                'title' => 'Isi Penilaian Mandiri',
                'desc' => 'Buka formulir penilaian, lalu jawab setiap pertanyaan sesuai dengan kegiatan yang sudah dijalankan ranting Anda.',
            ],
            [
                'step' => '3',
                'title' => 'Unggah Bukti Kegiatan',
                'desc' => 'Lampirkan bukti pendukung seperti surat keputusan (SK), surat tugas, foto kegiatan, atau laporan pertanggungjawaban.',
            ],
            [
                'step' => '4',
                'title' => 'Pemeriksaan Tim Penilai',
                'desc' => 'Tim penilai dari Kwarcab akan memeriksa berkas bukti yang dikirim untuk menentukan nilai akhir Kwartir Tergiat.',
            ],
        ];
    }

    public static function getCategoryIdMap(): array
    {
        return [
            1 => 'organisasi',
            2 => 'keuangan',
            3 => 'humas',
            4 => 'bidang_4',
            5 => 'bidang_5',
        ];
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
                            'id' => $idMap[$b->id_bidang] ?? ('bidang_' . $b->id_bidang),
                            'tab_name' => $b->code_bidang,
                            'number' => (int) $b->order_bidang,
                            'name' => $b->name_bidang,
                            'weight' => (float) $b->bobot_bidang,
                            'total_indicators' => $count ?: 25,
                            'desc' => 'Daftar indikator evaluasi Kwartir Tergiat ' . $b->name_bidang . '.',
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

    public static function getFallbackCategories(): array
    {
        return [
            [
                'id' => 'organisasi',
                'number' => 1,
                'name' => 'Bidang Organisasi',
                'weight' => 10,
                'total_indicators' => 25,
                'desc' => 'Daftar indikator evaluasi Kwartir Tergiat Bidang Organisasi (Penyebaran informasi, TPOD, musyawarah, akreditasi, dan rapat koordinasi).',
            ],
            [
                'id' => 'keuangan',
                'number' => 2,
                'name' => 'Bidang Keuangan, Administrasi, dan Sarana',
                'weight' => 10,
                'total_indicators' => 25,
                'desc' => 'Daftar indikator evaluasi Kwartir Tergiat Bidang Keuangan, Administrasi, dan Sarana (Laporan kas, data potensi, persuratan, SK, dan sarana).',
            ],
            [
                'id' => 'humas',
                'number' => 3,
                'name' => 'Bidang Humas dan Abdi Masyarakat',
                'weight' => 10,
                'total_indicators' => 21,
                'desc' => 'Daftar indikator evaluasi Kwartir Tergiat Bidang Humas dan Abdi Masyarakat (Satlak Pramuka Peduli, penanggulangan bencana, media sosial, dan media massa).',
            ],
            [
                'id' => 'bidang_4',
                'number' => 4,
                'name' => 'Bidang Kepramukaan dan SAKA',
                'weight' => 15,
                'total_indicators' => 22,
                'desc' => 'Daftar indikator evaluasi Kwartir Tergiat Bidang Kepramukaan dan SAKA (Pesta Siaga, Jambore, Raimuna, Perkemahan Wirakarya, Satuan Karya, dan Pramuka Garuda).',
            ],
            [
                'id' => 'bidang_5',
                'number' => 5,
                'name' => 'Bidang Pendidikan, Pelatihan Dan Penelitian',
                'weight' => 15,
                'total_indicators' => 23,
                'desc' => 'Daftar indikator evaluasi Kwartir Tergiat Bidang Pendidikan, Pelatihan Dan Penelitian (Kursus KMD/KML, Pamong Saka, Geladian Pimpinan, Karang Pamitran, dan supervisi).',
            ],
        ];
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
                            'cat' => $idMap[$row->id_bidang] ?? ('bidang_' . $row->id_bidang),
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

    public static function clearLandingCache(): void
    {
        Cache::forget('sauran.landing_categories');
        Cache::forget('sauran.landing_indicators');
        Cache::forget('sauran.landing_kwarrans');
    }

    public static function getFallbackIndicators(): array
    {
        return [
            // Bidang Organisasi (25)
            ['cat' => 'organisasi', 'no' => 1, 'name' => 'Penyebaran Informasi', 'points' => 50, 'eviden' => 'Edaran dan Ekpedisi'],
            ['cat' => 'organisasi', 'no' => 2, 'name' => 'TPOD', 'points' => 100, 'eviden' => 'BA, SK, Piagam & Dafhar DK, SK DK'],
            ['cat' => 'organisasi', 'no' => 3, 'name' => 'Kepengurusan Kwarran dan Mabiran', 'points' => 100, 'eviden' => 'Naskah Program dan SK'],
            ['cat' => 'organisasi', 'no' => 4, 'name' => 'Program Kerja Tahunan', 'points' => 100, 'eviden' => 'Naskah Program dan SK'],
            ['cat' => 'organisasi', 'no' => 5, 'name' => 'Laporan Tahunan', 'points' => 100, 'eviden' => 'Naskah Program dan SK'],
            ['cat' => 'organisasi', 'no' => 6, 'name' => 'Supervisi Gudep', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Data Panitia'],
            ['cat' => 'organisasi', 'no' => 7, 'name' => 'Pembinan Personil', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Data Panitia'],
            ['cat' => 'organisasi', 'no' => 8, 'name' => 'Singkronisasi Program Kwarcab', 'points' => 100, 'eviden' => 'Edaran dan Ekpedisi'],
            ['cat' => 'organisasi', 'no' => 9, 'name' => 'Pendataan Anggota', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Data Panitia'],
            ['cat' => 'organisasi', 'no' => 10, 'name' => 'Sekretariat', 'points' => 500, 'eviden' => 'Peserta dan Dokumentasi'],
            ['cat' => 'organisasi', 'no' => 11, 'name' => 'Rapat Kerja Tahunan', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Data Panitia'],
            ['cat' => 'organisasi', 'no' => 12, 'name' => 'Musyawarah Ranting (Per Tahun: 2x)', 'points' => 100, 'eviden' => 'Peserta dan Dokumentasi'],
            ['cat' => 'organisasi', 'no' => 13, 'name' => 'Musppanitera Ranting (Per Tahun: 2x)', 'points' => 100, 'eviden' => 'Peserta dan Dokumentasi'],
            ['cat' => 'organisasi', 'no' => 14, 'name' => 'Kerjasama dengan Pemerintah & Instansi (Per Tahun: 3x)', 'points' => 100, 'eviden' => 'MoU & Dokementasi'],
            ['cat' => 'organisasi', 'no' => 15, 'name' => 'Kerjasama dengan Organisasi Lain (Per Tahun: 1x)', 'points' => 100, 'eviden' => 'MoU & Dokementasi'],
            ['cat' => 'organisasi', 'no' => 16, 'name' => 'Kerjasama dengan Dunia Usaha (Per Tahun: 2x)', 'points' => 100, 'eviden' => 'MoU & Dokementasi'],
            ['cat' => 'organisasi', 'no' => 17, 'name' => 'Akreditasi (Min 25-30%)', 'points' => 500, 'eviden' => 'Peserta dan Dokumentasi'],
            ['cat' => 'organisasi', 'no' => 18, 'name' => 'Registrasi', 'points' => 100, 'eviden' => 'Surat Ajuan dan Copy Pengesahan'],
            ['cat' => 'organisasi', 'no' => 19, 'name' => 'Rakor dengan Gudep', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'organisasi', 'no' => 20, 'name' => 'Rapat Pleno Andalan', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'organisasi', 'no' => 21, 'name' => 'Rapat Bidang/Kepanitiaan', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'organisasi', 'no' => 22, 'name' => 'Rapat Pleno DKR', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'organisasi', 'no' => 23, 'name' => 'Rakor DKR dan DA', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'organisasi', 'no' => 24, 'name' => 'Rakor dengan Mabigus', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'organisasi', 'no' => 25, 'name' => 'SK Mabigus dan Pengurus Gudep', 'points' => 100, 'eviden' => 'Dokumentasi'],

            // Bidang Keuangan, Administrasi, dan Sarana (25)
            ['cat' => 'keuangan', 'no' => 1, 'name' => 'Laporan 01 Diklat', 'points' => 50, 'eviden' => 'Naskah dan Data'],
            ['cat' => 'keuangan', 'no' => 2, 'name' => 'Laporan 02 GP', 'points' => 25, 'eviden' => 'Naskah dan Data'],
            ['cat' => 'keuangan', 'no' => 3, 'name' => 'Laporan Keuangan', 'points' => 100, 'eviden' => 'Naskah dan Data'],
            ['cat' => 'keuangan', 'no' => 4, 'name' => 'Data Potensi Anggota', 'points' => 100, 'eviden' => 'Naskah dan Data'],
            ['cat' => 'keuangan', 'no' => 5, 'name' => 'Usaha Dana: Iuran', 'points' => 100, 'eviden' => 'Naskah dan Data'],
            ['cat' => 'keuangan', 'no' => 6, 'name' => 'Usaha Dana: Bantuan Kecamatan/Instansi', 'points' => 100, 'eviden' => 'Naskah dan Data'],
            ['cat' => 'keuangan', 'no' => 7, 'name' => 'Usaha Dana: Usaha Lain', 'points' => 100, 'eviden' => 'Naskah dan Data'],
            ['cat' => 'keuangan', 'no' => 8, 'name' => 'Agenda : Surat Keluar', 'points' => 50, 'eviden' => 'Buku-buku dan Buku Induk Gudep/Anggota'],
            ['cat' => 'keuangan', 'no' => 9, 'name' => 'Agenda : Surat Masuk', 'points' => 50, 'eviden' => 'Buku-buku dan Buku Induk Gudep/Anggota'],
            ['cat' => 'keuangan', 'no' => 10, 'name' => 'Agenda : Surat Tugas', 'points' => 50, 'eviden' => 'Buku-buku dan Buku Induk Gudep/Anggota'],
            ['cat' => 'keuangan', 'no' => 11, 'name' => 'Agenda : Surat Keputusan', 'points' => 50, 'eviden' => 'Buku-buku dan Buku Induk Gudep/Anggota'],
            ['cat' => 'keuangan', 'no' => 12, 'name' => 'Agenda : Laporan 01/02 dan Piagam', 'points' => 50, 'eviden' => 'Buku-buku dan Buku Induk Gudep/Anggota'],
            ['cat' => 'keuangan', 'no' => 13, 'name' => 'Data Organisasi : Registrasi Gudep', 'points' => 100, 'eviden' => 'Buku-buku dan Buku Induk Gudep/Anggota'],
            ['cat' => 'keuangan', 'no' => 14, 'name' => 'Data Organisasi : Anggota/KTA', 'points' => 100, 'eviden' => 'Buku-buku dan Buku Induk Gudep/Anggota'],
            ['cat' => 'keuangan', 'no' => 15, 'name' => 'MoU : Instansi', 'points' => 100, 'eviden' => 'Buku-buku dan Buku Induk Gudep/Anggota'],
            ['cat' => 'keuangan', 'no' => 16, 'name' => 'MoU : Organisasi Lain', 'points' => 100, 'eviden' => 'Buku-buku dan Buku Induk Gudep/Anggota'],
            ['cat' => 'keuangan', 'no' => 17, 'name' => 'Surat Keputusan : Mabiran', 'points' => 50, 'eviden' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi'],
            ['cat' => 'keuangan', 'no' => 18, 'name' => 'Surat Keputusan : Pengurus', 'points' => 50, 'eviden' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi'],
            ['cat' => 'keuangan', 'no' => 19, 'name' => 'Surat Keputusan : LPK', 'points' => 50, 'eviden' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi'],
            ['cat' => 'keuangan', 'no' => 20, 'name' => 'Surat Keputusan : DKR', 'points' => 50, 'eviden' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi'],
            ['cat' => 'keuangan', 'no' => 21, 'name' => 'Surat Keputusan : Dewan Kehormatan', 'points' => 50, 'eviden' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi'],
            ['cat' => 'keuangan', 'no' => 22, 'name' => 'Surat Keputusan : Saka', 'points' => 50, 'eviden' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi'],
            ['cat' => 'keuangan', 'no' => 23, 'name' => 'Bukti Kepemilikan : Sekretariat', 'points' => 500, 'eviden' => 'Gedung, Plang, Data2 dan alat Kerja'],
            ['cat' => 'keuangan', 'no' => 24, 'name' => 'Bukti Kepemilikan : Kendaraan', 'points' => 100, 'eviden' => 'Bukti TMT Kepemilikan'],
            ['cat' => 'keuangan', 'no' => 25, 'name' => 'Bukti Kepemilikan : Alat Perlengkapan Kwartir', 'points' => 300, 'eviden' => 'Bukti TMT Kepemilikan'],

            // Bidang Humas dan Abdi Masyarakat (21)
            ['cat' => 'humas', 'no' => 1, 'name' => 'Satlak Pramuka Peduli', 'points' => 100, 'eviden' => 'SK dan Biodata'],
            ['cat' => 'humas', 'no' => 2, 'name' => 'Data Relawan Satlak', 'points' => 100, 'eviden' => 'SK dan Biodata'],
            ['cat' => 'humas', 'no' => 3, 'name' => 'Unit Siaga Bencana', 'points' => 100, 'eviden' => 'SK dan Biodata'],
            ['cat' => 'humas', 'no' => 4, 'name' => 'Laporan Pramuka Peduli: Bakti Lebaran/NATARU', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat'],
            ['cat' => 'humas', 'no' => 5, 'name' => 'Laporan Pramuka Peduli: Penanggulangan Bencana', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat'],
            ['cat' => 'humas', 'no' => 6, 'name' => 'Laporan Pramuka Peduli: Bakti masyarakat', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat'],
            ['cat' => 'humas', 'no' => 7, 'name' => 'Laporan Pramuka Peduli: Bumbung Kemanusiaan', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat'],
            ['cat' => 'humas', 'no' => 8, 'name' => 'Laporan Pramuka Peduli: Pelatihan', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat'],
            ['cat' => 'humas', 'no' => 9, 'name' => 'Laporan Pramuka Peduli: Rekutmen', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat'],
            ['cat' => 'humas', 'no' => 10, 'name' => 'Laporan Pramuka Peduli: Lingkungan Hidup', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat'],
            ['cat' => 'humas', 'no' => 11, 'name' => 'Laporan Pramuka Peduli: Pendidikan dan P4GN', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat'],
            ['cat' => 'humas', 'no' => 12, 'name' => 'Posting Medsos : Facebook/Tiktok', 'points' => 200, 'eviden' => 'Postingan Kegiatan dalam satu tahun'],
            ['cat' => 'humas', 'no' => 13, 'name' => 'Posting Medsos : Instagram', 'points' => 100, 'eviden' => 'Postingan Kegiatan dalam satu tahun'],
            ['cat' => 'humas', 'no' => 14, 'name' => 'Konten Media : Website Kwarcab', 'points' => 100, 'eviden' => 'Postingan Kegiatan dalam satu tahun'],
            ['cat' => 'humas', 'no' => 15, 'name' => 'Konten Media : Dokumentasi Kegiatan', 'points' => 100, 'eviden' => 'Postingan Kegiatan dalam satu tahun'],
            ['cat' => 'humas', 'no' => 16, 'name' => 'Konten Media : Link google drive berita', 'points' => 100, 'eviden' => 'Postingan Kegiatan dalam satu tahun'],
            ['cat' => 'humas', 'no' => 17, 'name' => 'Publikasi Media Massa: Surat Kabar', 'points' => 50, 'eviden' => 'Publikasi'],
            ['cat' => 'humas', 'no' => 18, 'name' => 'Publikasi Media Massa: Media Online', 'points' => 50, 'eviden' => 'Publikasi'],
            ['cat' => 'humas', 'no' => 19, 'name' => 'Publikasi Media Massa: Radio', 'points' => 50, 'eviden' => 'Publikasi'],
            ['cat' => 'humas', 'no' => 20, 'name' => 'Pelatihan Kehumasan', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat'],
            ['cat' => 'humas', 'no' => 21, 'name' => 'Satlak Kehumasan', 'points' => 100, 'eviden' => 'SK dan Biodata'],

            // Bidang Kepramukaan dan SAKA (22)
            ['cat' => 'bidang_4', 'no' => 1, 'name' => 'Pesta Siaga', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 2, 'name' => 'Jambore', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 3, 'name' => 'Raimuna', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 4, 'name' => 'Perkemahan Wirakarya', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 5, 'name' => 'Lomba Tingkat', 'points' => 100, 'eviden' => 'Izajah/Sertifikat/Piagam'],
            ['cat' => 'bidang_4', 'no' => 6, 'name' => 'Bazar Siaga', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 7, 'name' => 'Gladi Tangguh', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 8, 'name' => 'Kegiatan Satuan Karya', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 9, 'name' => 'Kegiatan Inovasi', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 10, 'name' => 'Kegiatan Khusus Life Skill / Kerarifan Lokal', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 11, 'name' => 'Regu Tangkas', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 12, 'name' => 'Latihan Gabungan S', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 13, 'name' => 'Latihan Gabungan G', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 14, 'name' => 'Latihan Gabungan T', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 15, 'name' => 'Saba Desa', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 16, 'name' => 'Penjelajahan', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 17, 'name' => 'Pengembaraan', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_4', 'no' => 18, 'name' => 'Partisipasi : Cabang PH2530', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'bidang_4', 'no' => 19, 'name' => 'Partisipasi : Daerah', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'bidang_4', 'no' => 20, 'name' => 'Partisipasi : Nasional', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'bidang_4', 'no' => 21, 'name' => 'Partisipasi : Instansi', 'points' => 50, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'bidang_4', 'no' => 22, 'name' => 'Pramuka Garuda', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],

            // Bidang Pendidikan, Pelatihan Dan Penelitian (23)
            ['cat' => 'bidang_5', 'no' => 1, 'name' => 'Kursus Pembina Mahir Dasar', 'points' => 100, 'eviden' => 'Laporan / Izajah/ Sertifikat/ Piagam'],
            ['cat' => 'bidang_5', 'no' => 2, 'name' => 'Kursus Pembina Mahir Lanjutan', 'points' => 100, 'eviden' => 'Laporan / Izajah/ Sertifikat/ Piagam'],
            ['cat' => 'bidang_5', 'no' => 3, 'name' => 'Kursus Pamong Saka', 'points' => 100, 'eviden' => 'Laporan / Izajah/ Sertifikat/ Piagam'],
            ['cat' => 'bidang_5', 'no' => 4, 'name' => 'Kursus Instruktur Muda', 'points' => 100, 'eviden' => 'Laporan / Izajah/ Sertifikat/ Piagam'],
            ['cat' => 'bidang_5', 'no' => 5, 'name' => 'Kursus Keterampilan Kepramukaan', 'points' => 100, 'eviden' => 'Laporan / Izajah/ Sertifikat/ Piagam'],
            ['cat' => 'bidang_5', 'no' => 6, 'name' => 'Diklat Sisminsat', 'points' => 100, 'eviden' => 'Laporan / Izajah/ Sertifikat/ Piagam'],
            ['cat' => 'bidang_5', 'no' => 7, 'name' => 'Geladian Pimpinan Barung', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 8, 'name' => 'Geladian Pimpinan Regu', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 9, 'name' => 'Geladian Pimpinan Satuan', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 10, 'name' => 'Kursus dan Pelatihan lain-lain (Pelatihan pengisian SKU, SKK, Menris, workshop)', 'points' => 25, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 11, 'name' => 'Orientasi Mabigus', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 12, 'name' => 'Karang Pamitran', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 13, 'name' => 'Gelang Ajar Pembina', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 14, 'name' => 'Penyegaran Andalan', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 15, 'name' => 'Seminar dan Lokakarya', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 16, 'name' => 'Supervisi gugus depan', 'points' => 100, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 17, 'name' => 'Diklat Saka', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 18, 'name' => 'Workshop Narakarya', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 19, 'name' => 'PPBN (Pembina dan Peserta didik)', 'points' => 50, 'eviden' => 'Proposal, SK, Laporan, Dokumen, Surat'],
            ['cat' => 'bidang_5', 'no' => 20, 'name' => 'Partisipasi : Cabang PH2530', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'bidang_5', 'no' => 21, 'name' => 'Partisipasi : Daerah', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'bidang_5', 'no' => 22, 'name' => 'Partisipasi : Nasional', 'points' => 100, 'eviden' => 'Surat, Notulen & Dokumentasi'],
            ['cat' => 'bidang_5', 'no' => 23, 'name' => 'Partisipasi : Instansi', 'points' => 50, 'eviden' => 'Surat, Notulen & Dokumentasi'],

        ];
    }

    public static function getZones(): array
    {
        return [
            ['id' => 'all', 'name' => 'Semua Wilayah', 'count' => 40],
            ['id' => 'wilayah_1', 'name' => 'Wilayah I (Cibinong Raya)', 'count' => 5],
            ['id' => 'wilayah_2', 'name' => 'Wilayah II (Ciawi & Puncak)', 'count' => 7],
            ['id' => 'wilayah_3', 'name' => 'Wilayah III (Cileungsi & Jonggol)', 'count' => 7],
            ['id' => 'wilayah_4', 'name' => 'Wilayah IV (Leuwiliang & Barat)', 'count' => 11],
            ['id' => 'wilayah_5', 'name' => 'Wilayah V (Parung & Utara)', 'count' => 10],
        ];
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
                            'id' => 'kwarran.' . ($cleanedCode ?: strtolower(str_replace(' ', '', $districtName))),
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

    public static function getFallbackKwarranList(): array
    {
        return [
            [
                'id' => 'kwarran.babakanmadang',
                'name' => 'Kwarran Babakan Madang',
                'district' => 'Babakan Madang',
                'zone' => 'wilayah_1',
                'zone_label' => 'Wilayah I (Cibinong Raya)',
            ],
            [
                'id' => 'kwarran.bojonggede',
                'name' => 'Kwarran Bojong Gede',
                'district' => 'Bojong Gede',
                'zone' => 'wilayah_1',
                'zone_label' => 'Wilayah I (Cibinong Raya)',
            ],
            [
                'id' => 'kwarran.caringin',
                'name' => 'Kwarran Caringin',
                'district' => 'Caringin',
                'zone' => 'wilayah_2',
                'zone_label' => 'Wilayah II (Ciawi & Puncak)',
            ],
            [
                'id' => 'kwarran.cariu',
                'name' => 'Kwarran Cariu',
                'district' => 'Cariu',
                'zone' => 'wilayah_3',
                'zone_label' => 'Wilayah III (Cileungsi & Jonggol)',
            ],
            [
                'id' => 'kwarran.ciampea',
                'name' => 'Kwarran Ciampea',
                'district' => 'Ciampea',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
            [
                'id' => 'kwarran.ciawi',
                'name' => 'Kwarran Ciawi',
                'district' => 'Ciawi',
                'zone' => 'wilayah_2',
                'zone_label' => 'Wilayah II (Ciawi & Puncak)',
            ],
            [
                'id' => 'kwarran.cibinong',
                'name' => 'Kwarran Cibinong',
                'district' => 'Cibinong',
                'zone' => 'wilayah_1',
                'zone_label' => 'Wilayah I (Cibinong Raya)',
            ],
            [
                'id' => 'kwarran.cibungbulang',
                'name' => 'Kwarran Cibungbulang',
                'district' => 'Cibungbulang',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
            [
                'id' => 'kwarran.cigombong',
                'name' => 'Kwarran Cigombong',
                'district' => 'Cigombong',
                'zone' => 'wilayah_2',
                'zone_label' => 'Wilayah II (Ciawi & Puncak)',
            ],
            [
                'id' => 'kwarran.cigudeg',
                'name' => 'Kwarran Cigudeg',
                'district' => 'Cigudeg',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
            [
                'id' => 'kwarran.cijeruk',
                'name' => 'Kwarran Cijeruk',
                'district' => 'Cijeruk',
                'zone' => 'wilayah_2',
                'zone_label' => 'Wilayah II (Ciawi & Puncak)',
            ],
            [
                'id' => 'kwarran.cileungsi',
                'name' => 'Kwarran Cileungsi',
                'district' => 'Cileungsi',
                'zone' => 'wilayah_3',
                'zone_label' => 'Wilayah III (Cileungsi & Jonggol)',
            ],
            [
                'id' => 'kwarran.ciomas',
                'name' => 'Kwarran Ciomas',
                'district' => 'Ciomas',
                'zone' => 'wilayah_5',
                'zone_label' => 'Wilayah V (Parung & Utara)',
            ],
            [
                'id' => 'kwarran.cisarua',
                'name' => 'Kwarran Cisarua',
                'district' => 'Cisarua',
                'zone' => 'wilayah_2',
                'zone_label' => 'Wilayah II (Ciawi & Puncak)',
            ],
            [
                'id' => 'kwarran.ciseeng',
                'name' => 'Kwarran Ciseeng',
                'district' => 'Ciseeng',
                'zone' => 'wilayah_5',
                'zone_label' => 'Wilayah V (Parung & Utara)',
            ],
            [
                'id' => 'kwarran.citeureup',
                'name' => 'Kwarran Citeureup',
                'district' => 'Citeureup',
                'zone' => 'wilayah_1',
                'zone_label' => 'Wilayah I (Cibinong Raya)',
            ],
            [
                'id' => 'kwarran.dramaga',
                'name' => 'Kwarran Dramaga',
                'district' => 'Dramaga',
                'zone' => 'wilayah_5',
                'zone_label' => 'Wilayah V (Parung & Utara)',
            ],
            [
                'id' => 'kwarran.gunungputri',
                'name' => 'Kwarran Gunung Putri',
                'district' => 'Gunung Putri',
                'zone' => 'wilayah_3',
                'zone_label' => 'Wilayah III (Cileungsi & Jonggol)',
            ],
            [
                'id' => 'kwarran.gunungsindur',
                'name' => 'Kwarran Gunung Sindur',
                'district' => 'Gunung Sindur',
                'zone' => 'wilayah_5',
                'zone_label' => 'Wilayah V (Parung & Utara)',
            ],
            [
                'id' => 'kwarran.jasinga',
                'name' => 'Kwarran Jasinga',
                'district' => 'Jasinga',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
            [
                'id' => 'kwarran.jonggol',
                'name' => 'Kwarran Jonggol',
                'district' => 'Jonggol',
                'zone' => 'wilayah_3',
                'zone_label' => 'Wilayah III (Cileungsi & Jonggol)',
            ],
            [
                'id' => 'kwarran.kemang',
                'name' => 'Kwarran Kemang',
                'district' => 'Kemang',
                'zone' => 'wilayah_5',
                'zone_label' => 'Wilayah V (Parung & Utara)',
            ],
            [
                'id' => 'kwarran.klapanunggal',
                'name' => 'Kwarran Klapanunggal',
                'district' => 'Klapanunggal',
                'zone' => 'wilayah_3',
                'zone_label' => 'Wilayah III (Cileungsi & Jonggol)',
            ],
            [
                'id' => 'kwarran.leuwiliang',
                'name' => 'Kwarran Leuwiliang',
                'district' => 'Leuwiliang',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
            [
                'id' => 'kwarran.leuwisadeng',
                'name' => 'Kwarran Leuwisadeng',
                'district' => 'Leuwisadeng',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
            [
                'id' => 'kwarran.megamendung',
                'name' => 'Kwarran Megamendung',
                'district' => 'Megamendung',
                'zone' => 'wilayah_2',
                'zone_label' => 'Wilayah II (Ciawi & Puncak)',
            ],
            [
                'id' => 'kwarran.nanggung',
                'name' => 'Kwarran Nanggung',
                'district' => 'Nanggung',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
            [
                'id' => 'kwarran.pamijahan',
                'name' => 'Kwarran Pamijahan',
                'district' => 'Pamijahan',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
            [
                'id' => 'kwarran.parung',
                'name' => 'Kwarran Parung',
                'district' => 'Parung',
                'zone' => 'wilayah_5',
                'zone_label' => 'Wilayah V (Parung & Utara)',
            ],
            [
                'id' => 'kwarran.parungpanjang',
                'name' => 'Kwarran Parung Panjang',
                'district' => 'Parung Panjang',
                'zone' => 'wilayah_5',
                'zone_label' => 'Wilayah V (Parung & Utara)',
            ],
            [
                'id' => 'kwarran.rancabungur',
                'name' => 'Kwarran Rancabungur',
                'district' => 'Rancabungur',
                'zone' => 'wilayah_5',
                'zone_label' => 'Wilayah V (Parung & Utara)',
            ],
            [
                'id' => 'kwarran.rumpin',
                'name' => 'Kwarran Rumpin',
                'district' => 'Rumpin',
                'zone' => 'wilayah_5',
                'zone_label' => 'Wilayah V (Parung & Utara)',
            ],
            [
                'id' => 'kwarran.sukajaya',
                'name' => 'Kwarran Sukajaya',
                'district' => 'Sukajaya',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
            [
                'id' => 'kwarran.sukamakmur',
                'name' => 'Kwarran Sukamakmur',
                'district' => 'Sukamakmur',
                'zone' => 'wilayah_3',
                'zone_label' => 'Wilayah III (Cileungsi & Jonggol)',
            ],
            [
                'id' => 'kwarran.sukaraja',
                'name' => 'Kwarran Sukaraja',
                'district' => 'Sukaraja',
                'zone' => 'wilayah_1',
                'zone_label' => 'Wilayah I (Cibinong Raya)',
            ],
            [
                'id' => 'kwarran.tajurhalang',
                'name' => 'Kwarran Tajurhalang',
                'district' => 'Tajurhalang',
                'zone' => 'wilayah_5',
                'zone_label' => 'Wilayah V (Parung & Utara)',
            ],
            [
                'id' => 'kwarran.tamansari',
                'name' => 'Kwarran Tamansari',
                'district' => 'Tamansari',
                'zone' => 'wilayah_2',
                'zone_label' => 'Wilayah II (Ciawi & Puncak)',
            ],
            [
                'id' => 'kwarran.tanjungsari',
                'name' => 'Kwarran Tanjungsari',
                'district' => 'Tanjungsari',
                'zone' => 'wilayah_3',
                'zone_label' => 'Wilayah III (Cileungsi & Jonggol)',
            ],
            [
                'id' => 'kwarran.tenjo',
                'name' => 'Kwarran Tenjo',
                'district' => 'Tenjo',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
            [
                'id' => 'kwarran.tenjolaya',
                'name' => 'Kwarran Tenjolaya',
                'district' => 'Tenjolaya',
                'zone' => 'wilayah_4',
                'zone_label' => 'Wilayah IV (Leuwiliang & Barat)',
            ],
        ];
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
                    $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? 'S', 0, 1));
                    $list[] = [
                        'id' => 'asesor_' . $a->id_asesor,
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

        return [
            [
                'id' => 'ketua',
                'name' => 'Dr. Agus Sarifudin, S.Pd, MM',
                'role' => 'Ketua Komisi',
                'position' => 'Andalan Ex. Officio',
                'duty' => 'Andalan Ex. Offico, Ketua Komisi Evaluasi Tergiat',
                'initials' => 'AS',
                'theme' => 'green',
                'badge' => 'Ketua Komisi',
                'avatar' => 'images/asesor_0.png',
                'scopes' => [
                    0 => 'Validasi Akhir',
                    1 => 'Sidang Pleno Tergiat',
                    2 => 'Penetapan Nilai',
                ],
                'bio' => 'Bertanggung jawab atas objektivitas, legitimasi sidang pleno verifikator, serta pengesahan peringkat kwartir ranting tergiat se-Kabupaten Bogor.',
            ],
            [
                'id' => 'sekretaris',
                'name' => 'Andriansyah, S.Pd',
                'role' => 'Sekretaris Komisi',
                'position' => 'Sekretaris Komisi Evaluasi Tergiat',
                'duty' => 'Sekretaris Komisi Evaluasi Tergiat',
                'initials' => 'AN',
                'theme' => 'brown',
                'badge' => 'Sekretaris Komisi',
                'avatar' => 'images/asesor_0.png',
                'scopes' => [
                    0 => 'Tata Kelola Administrasi',
                    1 => 'Verifikasi Berkas',
                    2 => 'Rekapitulasi Skor',
                ],
                'bio' => 'Mengkoordinasikan registrasi 40 kwartir ranting, pemantauan batas waktu berkas, dan penyusunan lembar rekapitulasi nilai akhir.',
            ],
            [
                'id' => 'instrumen',
                'name' => 'Zaenuddin, S.Pd.I',
                'role' => 'Bidang Komisi',
                'position' => 'Instrumen, Standarisasi dan Data Tergiat',
                'duty' => 'Instrumen, Standarisasi dan Data Tergiat',
                'initials' => 'ZN',
                'theme' => 'green',
                'badge' => 'Bidang Komisi',
                'avatar' => 'images/asesor_0.png',
                'scopes' => [
                    0 => 'Instrumen Penilaian',
                    1 => 'Standarisasi Eviden',
                    2 => 'Data Tergiat',
                ],
                'bio' => 'Bertanggung jawab dalam standarisasi instrumen evaluasi, ketepatan pembobotan butir, serta integrasi data Kwartir Tergiat.',
            ],
            [
                'id' => 'kinerja',
                'name' => 'Astuti Adawiyah, S.Pd',
                'role' => 'Bidang Komisi',
                'position' => 'Evaluasi Kinerja Kwartir dan Cabang',
                'duty' => 'Evaluasi Kinerja Kwartir dan Cabang',
                'initials' => 'AA',
                'theme' => 'brown',
                'badge' => 'Bidang Komisi',
                'avatar' => 'images/asesor_0.png',
                'scopes' => [
                    0 => 'Evaluasi Kinerja',
                    1 => 'Pemeriksaan Lapangan',
                    2 => 'Verifikasi Cabang',
                ],
                'bio' => 'Fokus pada validasi tata kelola organisasi, persuratan administrasi kantor, transparansi kas keuangan, dan kelaikan kantor sekretariat.',
            ],
            [
                'id' => 'akselerasi',
                'name' => 'Hj. Neni Masithoh Nurbaeti, M.Pd',
                'role' => 'Bidang Komisi',
                'position' => 'Evaluasi Kinerja dan Akselerasi Kwartir Tergiat',
                'duty' => 'Evaluasi Kinerja dan Akselerasi Kwartir Tergiat',
                'initials' => 'NM',
                'theme' => 'green',
                'badge' => 'Bidang Komisi',
                'avatar' => 'images/asesor_0.png',
                'scopes' => [
                    0 => 'Akselerasi Tergiat',
                    1 => 'Pembinaan Program',
                    2 => 'Validasi Kinerja',
                ],
                'bio' => 'Fokus pada evaluasi program akselerasi kegiatan kepramukaan, pembinaan bakti abdi masyarakat, dan jenjang kursus pelatihan pembina.',
            ],
        ];
    }

    public static function getFaqs(): array
    {
        return [
            [
                'q' => 'Apa itu SAURAN?',
                'a' => 'SAURAN adalah singkatan dari Sistem Analisis Unggulan Ranting. Ini adalah website resmi Kwartir Cabang Gerakan Pramuka Kabupaten Bogor untuk menilai keaktifan dan prestasi seluruh Kwartir Ranting secara online berdasarkan bukti kegiatan nyata.',
            ],
            [
                'q' => 'Bagaimana cara pengurus ranting masuk ke dalam sistem?',
                'a' => 'Buka menu Masuk di navigasi atas, pilih peran Pengurus Ranting, tentukan nama kecamatan ranting Anda, lalu masukkan 6 digit PIN resmi yang diterbitkan oleh Kwarcab Bogor.',
            ],
            [
                'q' => 'Bagaimana kalau ranting kami belum tahu atau lupa PIN?',
                'a' => 'Jika belum menerima atau lupa PIN resmi ranting, sekretaris atau ketua kwarran bisa langsung menghubungi Sekretariat Kwarcab Kabupaten Bogor di Cibinong atau menghubungi narahubung yang tertera di bagian bawah website.',
            ],
            [
                'q' => 'Berkas apa saja yang harus disiapkan untuk diunggah?',
                'a' => 'Berkas bukti dapat berupa surat keputusan (SK), surat tugas, naskah laporan pertanggungjawaban, piagam penghargaan, serta foto-foto dokumentasi kegiatan atau papan nama kantor ranting.',
            ],
            [
                'q' => 'Kapan batas waktu pengisian penilaian ini?',
                'a' => 'Pengisian dibuka selama periode tahun berjalan dan ditutup sesuai jadwal yang diumumkan resmi oleh Kwarcab Kabupaten Bogor melalui surat edaran ke seluruh kwartir ranting.',
            ],
        ];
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
                        ->where('code_instansi', 'kwarran_' . $cleanedCode)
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
                    $code = $b->code_bidang;
                    $radarLabels[] = $code;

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
                            'p.url_eviden',
                            'p.note_eviden',
                            'p.note_asesor',
                        ])
                        ->get();

                    $rows = [];
                    $rawSum = 0.0;
                    foreach ($indicators as $ind) {
                        $vol = $isSelf ? (int) ($ind->jum_nilai0 ?? 0) : (int) ($ind->jum_nilai1 ?? 0);
                        $nilai = $isSelf ? (float) ($ind->val_nilai0 ?? 0) : (float) ($ind->val_nilai1 ?? 0);
                        $rawSum += $nilai;

                        $rows[] = [
                            'id' => (int) $ind->id_indikator,
                            'no' => (int) $ind->order_indikator,
                            'indikator' => (string) $ind->name_indikator,
                            'bobot' => (float) $ind->bobot_indikator,
                            'vol' => $vol,
                            'nilai' => number_format($nilai, 2, '.', ''),
                            'url_eviden' => (string) ($ind->url_eviden ?? ''),
                            'note_eviden' => (string) ($ind->note_eviden ?? ''),
                            'note_asesor' => (string) ($ind->note_asesor ?? ''),
                        ];
                    }

                    $weight = (float) $b->bobot_bidang;
                    $finalScore = (float) number_format(($rawSum * ($weight / 100)), 2, '.', '');
                    $totalFinalScore += $finalScore;
                    $radarData[$code] = number_format($finalScore, 2, '.', '');
                    $radarValues[] = $finalScore;

                    $tabs[$code] = [
                        'id' => 'tab-' . $code,
                        'name' => $code,
                        'title' => 'Penilaian ' . $b->name_bidang . ' (Bobot = ' . number_format($weight, 2) . ' %)',
                        'weight' => $weight,
                        'sum' => number_format($rawSum, 2, '.', ''),
                        'final' => number_format($finalScore, 2, '.', ''),
                        'rows' => $rows,
                    ];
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

        return [
            'cmode' => $cmode,
            'cmode_label' => $isSelf ? 'Penilaian Mandiri' : 'Penilaian Akhir',
            'total_score' => $isSelf ? '5.00' : '0.00',
            'radar_labels' => ['ORGANISASI', 'KEU-ADM-SAR', 'HUMAS-ABDIMAS', 'PRAMUKA', 'DIKLAT'],
            'radar_data' => [
                'ORGANISASI' => $isSelf ? '5.00' : '0.00',
                'KEU-ADM-SAR' => '0.00',
                'HUMAS-ABDIMAS' => '0.00',
                'PRAMUKA' => '0.00',
                'DIKLAT' => '0.00',
            ],
            'radar_values' => $isSelf ? [5.0, 0.0, 0.0, 0.0, 0.0] : [0.0, 0.0, 0.0, 0.0, 0.0],
            'tabs' => [
                'ORGANISASI' => [
                    'id' => 'tab-ORGANISASI',
                    'name' => 'ORGANISASI',
                    'title' => 'Penilaian Bidang Organisasi (Bobot = 10.00 %)',
                    'weight' => 10,
                    'sum' => $isSelf ? '50.00' : '0.00',
                    'final' => $isSelf ? '5.00' : '0.00',
                    'rows' => [
                        ['no' => 1, 'indikator' => 'Penyebaran Informasi', 'bobot' => 50, 'vol' => ($isSelf ? 100 : 0), 'nilai' => ($isSelf ? '50.00' : '0.00')],
                        ['no' => 2, 'indikator' => 'TPOD', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 3, 'indikator' => 'Kepengurusan Kwarran dan Mabiran', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 4, 'indikator' => 'Program Kerja Tahunan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 5, 'indikator' => 'Laporan Tahunan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 6, 'indikator' => 'Supervisi Gudep', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 7, 'indikator' => 'Pembinan Personil', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 8, 'indikator' => 'Singkronisasi Program Kwarcab', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 9, 'indikator' => 'Pendataan Anggota', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 10, 'indikator' => 'Sekretariat', 'bobot' => 500, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 11, 'indikator' => 'Rapat Kerja Tahunan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 12, 'indikator' => 'Musyawarah Ranting (Per Tahun: 2x)', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 13, 'indikator' => 'Musppanitera Ranting (Per Tahun: 2x)', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 14, 'indikator' => 'Kerjasama dengan Pemerintah & Instansi (Per Tahun: 3x)', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 15, 'indikator' => 'Kerjasama dengan Organisasi Lain (Per Tahun: 1x)', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 16, 'indikator' => 'Kerjasama dengan Dunia Usaha (Per Tahun: 2x)', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 17, 'indikator' => 'Akreditasi (Min 25-30%)', 'bobot' => 500, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 18, 'indikator' => 'Registrasi', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 19, 'indikator' => 'Rakor dengan Gudep', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 20, 'indikator' => 'Rapat Pleno Andalan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 21, 'indikator' => 'Rapat Bidang/Kepanitiaan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 22, 'indikator' => 'Rapat Pleno DKR', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 23, 'indikator' => 'Rakor DKR dan DA', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 24, 'indikator' => 'Rakor dengan Mabigus', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 25, 'indikator' => 'SK Mabigus dan Pengurus Gudep', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                    ],
                ],
                'KEU-ADM-SAR' => [
                    'id' => 'tab-KEU-ADM-SAR',
                    'name' => 'KEU-ADM-SAR',
                    'title' => 'Penilaian Bidang Keuangan, Administrasi, dan Sarana (Bobot = 10.00 %)',
                    'weight' => 10,
                    'sum' => '0.00',
                    'final' => '0.00',
                    'rows' => [
                        ['no' => 1, 'indikator' => 'Laporan 01 Diklat', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 2, 'indikator' => 'Laporan 02 GP', 'bobot' => 25, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 3, 'indikator' => 'Laporan Keuangan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 4, 'indikator' => 'Data Potensi Anggota', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 5, 'indikator' => 'Usaha Dana: Iuran', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 6, 'indikator' => 'Usaha Dana: Bantuan Kecamatan/Instansi', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 7, 'indikator' => 'Usaha Dana: Usaha Lain', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 8, 'indikator' => 'Agenda : Surat Keluar', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 9, 'indikator' => 'Agenda : Surat Masuk', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 10, 'indikator' => 'Agenda : Surat Tugas', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 11, 'indikator' => 'Agenda : Surat Keputusan', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 12, 'indikator' => 'Agenda : Laporan 01/02 dan Piagam', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 13, 'indikator' => 'Data Organisasi : Registrasi Gudep', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 14, 'indikator' => 'Data Organisasi : Anggota/KTA', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 15, 'indikator' => 'MoU : Instansi', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 16, 'indikator' => 'MoU : Organisasi Lain', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 17, 'indikator' => 'Surat Keputusan : Mabiran', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 18, 'indikator' => 'Surat Keputusan : Pengurus', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 19, 'indikator' => 'Surat Keputusan : LPK', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 20, 'indikator' => 'Surat Keputusan : DKR', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 21, 'indikator' => 'Surat Keputusan : Dewan Kehormatan', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 22, 'indikator' => 'Surat Keputusan : Saka', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 23, 'indikator' => 'Bukti Kepemilikan : Sekretariat', 'bobot' => 500, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 24, 'indikator' => 'Bukti Kepemilikan : Kendaraan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 25, 'indikator' => 'Bukti Kepemilikan : Alat Perlengkapan Kwartir', 'bobot' => 300, 'vol' => 0, 'nilai' => '0.00'],
                    ],
                ],
                'HUMAS-ABDIMAS' => [
                    'id' => 'tab-HUMAS-ABDIMAS',
                    'name' => 'HUMAS-ABDIMAS',
                    'title' => 'Penilaian Bidang Humas dan Abdi Masyarakat (Bobot = 10.00 %)',
                    'weight' => 10,
                    'sum' => '0.00',
                    'final' => '0.00',
                    'rows' => [
                        ['no' => 1, 'indikator' => 'Satlak Pramuka Peduli', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 2, 'indikator' => 'Data Relawan Satlak', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 3, 'indikator' => 'Unit Siaga Bencana', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 4, 'indikator' => 'Laporan Pramuka Peduli: Bakti Lebaran/NATARU', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 5, 'indikator' => 'Laporan Pramuka Peduli: Penanggulangan Bencana', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 6, 'indikator' => 'Laporan Pramuka Peduli: Bakti masyarakat', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 7, 'indikator' => 'Laporan Pramuka Peduli: Bumbung Kemanusiaan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 8, 'indikator' => 'Laporan Pramuka Peduli: Pelatihan', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 9, 'indikator' => 'Laporan Pramuka Peduli: Rekutmen', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 10, 'indikator' => 'Laporan Pramuka Peduli: Lingkungan Hidup', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 11, 'indikator' => 'Laporan Pramuka Peduli: Pendidikan dan P4GN', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 12, 'indikator' => 'Posting Medsos : Facebook/Tiktok', 'bobot' => 200, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 13, 'indikator' => 'Posting Medsos : Instagram', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 14, 'indikator' => 'Konten Media : Website Kwarcab', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 15, 'indikator' => 'Konten Media : Dokumentasi Kegiatan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 16, 'indikator' => 'Konten Media : Link google drive berita', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 17, 'indikator' => 'Publikasi Media Massa: Surat Kabar', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 18, 'indikator' => 'Publikasi Media Massa: Media Online', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 19, 'indikator' => 'Publikasi Media Massa: Radio', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 20, 'indikator' => 'Pelatihan Kehumasan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 21, 'indikator' => 'Satlak Kehumasan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                    ],
                ],
                'PRAMUKA' => [
                    'id' => 'tab-PRAMUKA',
                    'name' => 'PRAMUKA',
                    'title' => 'Penilaian Bidang Kepramukaan dan SAKA (Bobot = 15.00 %)',
                    'weight' => 15,
                    'sum' => '0.00',
                    'final' => '0.00',
                    'rows' => [
                        ['no' => 1, 'indikator' => 'Pesta Siaga', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 2, 'indikator' => 'Jambore', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 3, 'indikator' => 'Raimuna', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 4, 'indikator' => 'Perkemahan Wirakarya', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 5, 'indikator' => 'Lomba Tingkat', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 6, 'indikator' => 'Bazar Siaga', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 7, 'indikator' => 'Gladi Tangguh', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 8, 'indikator' => 'Kegiatan Satuan Karya', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 9, 'indikator' => 'Kegiatan Inovasi', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 10, 'indikator' => 'Kegiatan Khusus Life Skill / Kerarifan Lokal', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 11, 'indikator' => 'Regu Tangkas', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 12, 'indikator' => 'Latihan Gabungan S', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 13, 'indikator' => 'Latihan Gabungan G', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 14, 'indikator' => 'Latihan Gabungan T', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 15, 'indikator' => 'Saba Desa', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 16, 'indikator' => 'Penjelajahan', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 17, 'indikator' => 'Pengembaraan', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 18, 'indikator' => 'Partisipasi : Cabang PH2530', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 19, 'indikator' => 'Partisipasi : Daerah', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 20, 'indikator' => 'Partisipasi : Nasional', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 21, 'indikator' => 'Partisipasi : Instansi', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 22, 'indikator' => 'Pramuka Garuda', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                    ],
                ],
                'DIKLAT' => [
                    'id' => 'tab-DIKLAT',
                    'name' => 'DIKLAT',
                    'title' => 'Penilaian Bidang Pendidikan, Pelatihan Dan Penelitian (Bobot = 15.00 %)',
                    'weight' => 15,
                    'sum' => '0.00',
                    'final' => '0.00',
                    'rows' => [
                        ['no' => 1, 'indikator' => 'Kursus Pembina Mahir Dasar', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 2, 'indikator' => 'Kursus Pembina Mahir Lanjutan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 3, 'indikator' => 'Kursus Pamong Saka', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 4, 'indikator' => 'Kursus Instruktur Muda', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 5, 'indikator' => 'Kursus Keterampilan Kepramukaan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 6, 'indikator' => 'Diklat Sisminsat', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 7, 'indikator' => 'Geladian Pimpinan Barung', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 8, 'indikator' => 'Geladian Pimpinan Regu', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 9, 'indikator' => 'Geladian Pimpinan Satuan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 10, 'indikator' => 'Kursus dan Pelatihan lain-lain (Pelatihan pengisian SKU, SKK, Menris, workshop)', 'bobot' => 25, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 11, 'indikator' => 'Orientasi Mabigus', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 12, 'indikator' => 'Karang Pamitran', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 13, 'indikator' => 'Gelang Ajar Pembina', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 14, 'indikator' => 'Penyegaran Andalan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 15, 'indikator' => 'Seminar dan Lokakarya', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 16, 'indikator' => 'Supervisi gugus depan', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 17, 'indikator' => 'Diklat Saka', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 18, 'indikator' => 'Workshop Narakarya', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 19, 'indikator' => 'PPBN (Pembina dan Peserta didik)', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 20, 'indikator' => 'Partisipasi : Cabang PH2530', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 21, 'indikator' => 'Partisipasi : Daerah', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 22, 'indikator' => 'Partisipasi : Nasional', 'bobot' => 100, 'vol' => 0, 'nilai' => '0.00'],
                        ['no' => 23, 'indikator' => 'Partisipasi : Instansi', 'bobot' => 50, 'vol' => 0, 'nilai' => '0.00'],
                    ],
                ],
            ],
        ];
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
                        ->where('code_instansi', 'kwarran_' . $cleanedCode)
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
                        $status = ($volMandiri > 0 && !empty($urlMandiri)) ? 'Lengkap' : ($volMandiri > 0 ? 'Sebagian' : 'Belum Input');

                        $mapped[] = [
                            'id' => 'sub-' . $b->code_bidang . '.' . $item->order_indikator,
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

        return [
            'ORGANISASI' => [
                [
                    'id' => 'sub-ORGANISASI.1',
                    'no' => 1,
                    'indikator' => 'Penyebaran Informasi',
                    'bobot' => 50,
                    'status' => 'Sebagian',
                    'eviden_desc' => 'Edaran dan Ekpedisi',
                    'vol_mandiri' => 100,
                    'url_mandiri' => 'link google drive',
                    'note_mandiri' => 'eviden terlampir',
                    'vol_asesor' => 0,
                    'note_asesor' => 'Sudah Sesuai',
                ],
                [
                    'id' => 'sub-ORGANISASI.2',
                    'no' => 2,
                    'indikator' => 'TPOD',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'BA, SK, Piagam & Dafhar DK, SK DK',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => 'eviden tidak valid',
                ],
                [
                    'id' => 'sub-ORGANISASI.3',
                    'no' => 3,
                    'indikator' => 'Kepengurusan Kwarran dan Mabiran',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah Program dan SK',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.4',
                    'no' => 4,
                    'indikator' => 'Program Kerja Tahunan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah Program dan SK',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.5',
                    'no' => 5,
                    'indikator' => 'Laporan Tahunan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah Program dan SK',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.6',
                    'no' => 6,
                    'indikator' => 'Supervisi Gudep',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Data Panitia',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.7',
                    'no' => 7,
                    'indikator' => 'Pembinan Personil',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Data Panitia',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.8',
                    'no' => 8,
                    'indikator' => 'Singkronisasi Program Kwarcab',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Edaran dan Ekpedisi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.9',
                    'no' => 9,
                    'indikator' => 'Pendataan Anggota',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Data Panitia',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.10',
                    'no' => 10,
                    'indikator' => 'Sekretariat',
                    'bobot' => 500,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Peserta dan Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.11',
                    'no' => 11,
                    'indikator' => 'Rapat Kerja Tahunan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Data Panitia',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.12',
                    'no' => 12,
                    'indikator' => 'Musyawarah Ranting (Per Tahun: 2x)',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Peserta dan Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.13',
                    'no' => 13,
                    'indikator' => 'Musppanitera Ranting (Per Tahun: 2x)',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Peserta dan Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.14',
                    'no' => 14,
                    'indikator' => 'Kerjasama dengan Pemerintah & Instansi (Per Tahun: 3x)',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'MoU & Dokementasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.15',
                    'no' => 15,
                    'indikator' => 'Kerjasama dengan Organisasi Lain (Per Tahun: 1x)',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'MoU & Dokementasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.16',
                    'no' => 16,
                    'indikator' => 'Kerjasama dengan Dunia Usaha (Per Tahun: 2x)',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'MoU & Dokementasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.17',
                    'no' => 17,
                    'indikator' => 'Akreditasi (Min 25-30%)',
                    'bobot' => 500,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Peserta dan Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.18',
                    'no' => 18,
                    'indikator' => 'Registrasi',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat Ajuan dan Copy Pengesahan',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.19',
                    'no' => 19,
                    'indikator' => 'Rakor dengan Gudep',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.20',
                    'no' => 20,
                    'indikator' => 'Rapat Pleno Andalan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.21',
                    'no' => 21,
                    'indikator' => 'Rapat Bidang/Kepanitiaan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.22',
                    'no' => 22,
                    'indikator' => 'Rapat Pleno DKR',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.23',
                    'no' => 23,
                    'indikator' => 'Rakor DKR dan DA',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.24',
                    'no' => 24,
                    'indikator' => 'Rakor dengan Mabigus',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-ORGANISASI.25',
                    'no' => 25,
                    'indikator' => 'SK Mabigus dan Pengurus Gudep',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
            ],
            'KEU-ADM-SAR' => [
                [
                    'id' => 'sub-KEU-ADM-SAR.1',
                    'no' => 1,
                    'indikator' => 'Laporan 01 Diklat',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah dan Data',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.2',
                    'no' => 2,
                    'indikator' => 'Laporan 02 GP',
                    'bobot' => 25,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah dan Data',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.3',
                    'no' => 3,
                    'indikator' => 'Laporan Keuangan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah dan Data',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.4',
                    'no' => 4,
                    'indikator' => 'Data Potensi Anggota',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah dan Data',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.5',
                    'no' => 5,
                    'indikator' => 'Usaha Dana: Iuran',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah dan Data',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.6',
                    'no' => 6,
                    'indikator' => 'Usaha Dana: Bantuan Kecamatan/Instansi',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah dan Data',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.7',
                    'no' => 7,
                    'indikator' => 'Usaha Dana: Usaha Lain',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah dan Data',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.8',
                    'no' => 8,
                    'indikator' => 'Agenda : Surat Keluar',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Buku-buku dan Buku Induk Gudep/Anggota',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.9',
                    'no' => 9,
                    'indikator' => 'Agenda : Surat Masuk',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Buku-buku dan Buku Induk Gudep/Anggota',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.10',
                    'no' => 10,
                    'indikator' => 'Agenda : Surat Tugas',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Buku-buku dan Buku Induk Gudep/Anggota',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.11',
                    'no' => 11,
                    'indikator' => 'Agenda : Surat Keputusan',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Buku-buku dan Buku Induk Gudep/Anggota',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.12',
                    'no' => 12,
                    'indikator' => 'Agenda : Laporan 01/02 dan Piagam',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Buku-buku dan Buku Induk Gudep/Anggota',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.13',
                    'no' => 13,
                    'indikator' => 'Data Organisasi : Registrasi Gudep',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Buku-buku dan Buku Induk Gudep/Anggota',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.14',
                    'no' => 14,
                    'indikator' => 'Data Organisasi : Anggota/KTA',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Buku-buku dan Buku Induk Gudep/Anggota',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.15',
                    'no' => 15,
                    'indikator' => 'MoU : Instansi',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Buku-buku dan Buku Induk Gudep/Anggota',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.16',
                    'no' => 16,
                    'indikator' => 'MoU : Organisasi Lain',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Buku-buku dan Buku Induk Gudep/Anggota',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.17',
                    'no' => 17,
                    'indikator' => 'Surat Keputusan : Mabiran',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.18',
                    'no' => 18,
                    'indikator' => 'Surat Keputusan : Pengurus',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.19',
                    'no' => 19,
                    'indikator' => 'Surat Keputusan : LPK',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.20',
                    'no' => 20,
                    'indikator' => 'Surat Keputusan : DKR',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.21',
                    'no' => 21,
                    'indikator' => 'Surat Keputusan : Dewan Kehormatan',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.22',
                    'no' => 22,
                    'indikator' => 'Surat Keputusan : Saka',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Naskah SK dari Kwarcab dan Kwarran/Mabi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.23',
                    'no' => 23,
                    'indikator' => 'Bukti Kepemilikan : Sekretariat',
                    'bobot' => 500,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Gedung, Plang, Data2 dan alat Kerja',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.24',
                    'no' => 24,
                    'indikator' => 'Bukti Kepemilikan : Kendaraan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Bukti TMT Kepemilikan',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-KEU-ADM-SAR.25',
                    'no' => 25,
                    'indikator' => 'Bukti Kepemilikan : Alat Perlengkapan Kwartir',
                    'bobot' => 300,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Bukti TMT Kepemilikan',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
            ],
            'HUMAS-ABDIMAS' => [
                [
                    'id' => 'sub-HUMAS-ABDIMAS.1',
                    'no' => 1,
                    'indikator' => 'Satlak Pramuka Peduli',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'SK dan Biodata',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.2',
                    'no' => 2,
                    'indikator' => 'Data Relawan Satlak',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'SK dan Biodata',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.3',
                    'no' => 3,
                    'indikator' => 'Unit Siaga Bencana',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'SK dan Biodata',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.4',
                    'no' => 4,
                    'indikator' => 'Laporan Pramuka Peduli: Bakti Lebaran/NATARU',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.5',
                    'no' => 5,
                    'indikator' => 'Laporan Pramuka Peduli: Penanggulangan Bencana',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.6',
                    'no' => 6,
                    'indikator' => 'Laporan Pramuka Peduli: Bakti masyarakat',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.7',
                    'no' => 7,
                    'indikator' => 'Laporan Pramuka Peduli: Bumbung Kemanusiaan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.8',
                    'no' => 8,
                    'indikator' => 'Laporan Pramuka Peduli: Pelatihan',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.9',
                    'no' => 9,
                    'indikator' => 'Laporan Pramuka Peduli: Rekutmen',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.10',
                    'no' => 10,
                    'indikator' => 'Laporan Pramuka Peduli: Lingkungan Hidup',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.11',
                    'no' => 11,
                    'indikator' => 'Laporan Pramuka Peduli: Pendidikan dan P4GN',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.12',
                    'no' => 12,
                    'indikator' => 'Posting Medsos : Facebook/Tiktok',
                    'bobot' => 200,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Postingan Kegiatan dalam satu tahun',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.13',
                    'no' => 13,
                    'indikator' => 'Posting Medsos : Instagram',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Postingan Kegiatan dalam satu tahun',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.14',
                    'no' => 14,
                    'indikator' => 'Konten Media : Website Kwarcab',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Postingan Kegiatan dalam satu tahun',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.15',
                    'no' => 15,
                    'indikator' => 'Konten Media : Dokumentasi Kegiatan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Postingan Kegiatan dalam satu tahun',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.16',
                    'no' => 16,
                    'indikator' => 'Konten Media : Link google drive berita',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Postingan Kegiatan dalam satu tahun',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.17',
                    'no' => 17,
                    'indikator' => 'Publikasi Media Massa: Surat Kabar',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Publikasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.18',
                    'no' => 18,
                    'indikator' => 'Publikasi Media Massa: Media Online',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Publikasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.19',
                    'no' => 19,
                    'indikator' => 'Publikasi Media Massa: Radio',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Publikasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.20',
                    'no' => 20,
                    'indikator' => 'Pelatihan Kehumasan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan Lengkap, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-HUMAS-ABDIMAS.21',
                    'no' => 21,
                    'indikator' => 'Satlak Kehumasan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'SK dan Biodata',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
            ],
            'PRAMUKA' => [
                [
                    'id' => 'sub-PRAMUKA.1',
                    'no' => 1,
                    'indikator' => 'Pesta Siaga',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.2',
                    'no' => 2,
                    'indikator' => 'Jambore',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.3',
                    'no' => 3,
                    'indikator' => 'Raimuna',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.4',
                    'no' => 4,
                    'indikator' => 'Perkemahan Wirakarya',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.5',
                    'no' => 5,
                    'indikator' => 'Lomba Tingkat',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Izajah/Sertifikat/Piagam',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.6',
                    'no' => 6,
                    'indikator' => 'Bazar Siaga',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.7',
                    'no' => 7,
                    'indikator' => 'Gladi Tangguh',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.8',
                    'no' => 8,
                    'indikator' => 'Kegiatan Satuan Karya',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.9',
                    'no' => 9,
                    'indikator' => 'Kegiatan Inovasi',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.10',
                    'no' => 10,
                    'indikator' => 'Kegiatan Khusus Life Skill / Kerarifan Lokal',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.11',
                    'no' => 11,
                    'indikator' => 'Regu Tangkas',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.12',
                    'no' => 12,
                    'indikator' => 'Latihan Gabungan S',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.13',
                    'no' => 13,
                    'indikator' => 'Latihan Gabungan G',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.14',
                    'no' => 14,
                    'indikator' => 'Latihan Gabungan T',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.15',
                    'no' => 15,
                    'indikator' => 'Saba Desa',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.16',
                    'no' => 16,
                    'indikator' => 'Penjelajahan',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.17',
                    'no' => 17,
                    'indikator' => 'Pengembaraan',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.18',
                    'no' => 18,
                    'indikator' => 'Partisipasi : Cabang PH2530',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.19',
                    'no' => 19,
                    'indikator' => 'Partisipasi : Daerah',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.20',
                    'no' => 20,
                    'indikator' => 'Partisipasi : Nasional',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.21',
                    'no' => 21,
                    'indikator' => 'Partisipasi : Instansi',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-PRAMUKA.22',
                    'no' => 22,
                    'indikator' => 'Pramuka Garuda',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
            ],
            'DIKLAT' => [
                [
                    'id' => 'sub-DIKLAT.1',
                    'no' => 1,
                    'indikator' => 'Kursus Pembina Mahir Dasar',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Laporan / Izajah/ Sertifikat/ Piagam',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.2',
                    'no' => 2,
                    'indikator' => 'Kursus Pembina Mahir Lanjutan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Laporan / Izajah/ Sertifikat/ Piagam',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.3',
                    'no' => 3,
                    'indikator' => 'Kursus Pamong Saka',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Laporan / Izajah/ Sertifikat/ Piagam',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.4',
                    'no' => 4,
                    'indikator' => 'Kursus Instruktur Muda',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Laporan / Izajah/ Sertifikat/ Piagam',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.5',
                    'no' => 5,
                    'indikator' => 'Kursus Keterampilan Kepramukaan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Laporan / Izajah/ Sertifikat/ Piagam',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.6',
                    'no' => 6,
                    'indikator' => 'Diklat Sisminsat',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Laporan / Izajah/ Sertifikat/ Piagam',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.7',
                    'no' => 7,
                    'indikator' => 'Geladian Pimpinan Barung',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.8',
                    'no' => 8,
                    'indikator' => 'Geladian Pimpinan Regu',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.9',
                    'no' => 9,
                    'indikator' => 'Geladian Pimpinan Satuan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.10',
                    'no' => 10,
                    'indikator' => 'Kursus dan Pelatihan lain-lain (Pelatihan pengisian SKU, SKK, Menris, workshop)',
                    'bobot' => 25,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.11',
                    'no' => 11,
                    'indikator' => 'Orientasi Mabigus',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.12',
                    'no' => 12,
                    'indikator' => 'Karang Pamitran',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.13',
                    'no' => 13,
                    'indikator' => 'Gelang Ajar Pembina',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.14',
                    'no' => 14,
                    'indikator' => 'Penyegaran Andalan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.15',
                    'no' => 15,
                    'indikator' => 'Seminar dan Lokakarya',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.16',
                    'no' => 16,
                    'indikator' => 'Supervisi gugus depan',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.17',
                    'no' => 17,
                    'indikator' => 'Diklat Saka',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.18',
                    'no' => 18,
                    'indikator' => 'Workshop Narakarya',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.19',
                    'no' => 19,
                    'indikator' => 'PPBN (Pembina dan Peserta didik)',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Proposal, SK, Laporan, Dokumen, Surat',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.20',
                    'no' => 20,
                    'indikator' => 'Partisipasi : Cabang PH2530',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.21',
                    'no' => 21,
                    'indikator' => 'Partisipasi : Daerah',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.22',
                    'no' => 22,
                    'indikator' => 'Partisipasi : Nasional',
                    'bobot' => 100,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
                [
                    'id' => 'sub-DIKLAT.23',
                    'no' => 23,
                    'indikator' => 'Partisipasi : Instansi',
                    'bobot' => 50,
                    'status' => 'Belum Input',
                    'eviden_desc' => 'Surat, Notulen & Dokumentasi',
                    'vol_mandiri' => 0,
                    'url_mandiri' => '',
                    'note_mandiri' => '',
                    'vol_asesor' => 0,
                    'note_asesor' => '',
                ],
            ],
        ];
    }
}
