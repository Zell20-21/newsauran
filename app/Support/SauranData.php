<?php

namespace App\Support;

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

    public static function getCategories(): array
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
}
