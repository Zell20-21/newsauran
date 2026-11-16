<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ensure columns and auto-increments are set safely
        try {
            DB::statement('ALTER TABLE app_md_indikator MODIFY note_indikator TEXT NULL');
        } catch (Throwable $e) {
            // Ignore if already text
        }

        try {
            DB::statement('ALTER TABLE app_md_penilaian MODIFY id_penilaian INT NOT NULL AUTO_INCREMENT');
        } catch (Throwable $e) {
            // Ignore if already auto-increment or driver limitation
        }

        // 2. Insert or update the 11 categories of PETIKK PH 2530 in app_md_bidang (id_bidang 6 to 16)
        $bidang2Categories = [
            [
                'id_bidang' => 6,
                'name_bidang' => 'Capaian Pramuka Garuda',
                'code_bidang' => 'PRAMUKA-GARUDA',
                'bobot_bidang' => 4.00,
                'order_bidang' => 6,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 7,
                'name_bidang' => 'Capaian Pramuka Teladan',
                'code_bidang' => 'PRAMUKA-TELADAN',
                'bobot_bidang' => 4.00,
                'order_bidang' => 7,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 8,
                'name_bidang' => 'Pemenuhan Kebutuhan Pembina dan Pelatih',
                'code_bidang' => 'PEMBINA-PELATIH',
                'bobot_bidang' => 2.50,
                'order_bidang' => 8,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 9,
                'name_bidang' => 'Akreditasi Gugus Depan',
                'code_bidang' => 'AKREDITASI-GUDEP',
                'bobot_bidang' => 4.00,
                'order_bidang' => 9,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 10,
                'name_bidang' => 'Pengabdian Masyarakat',
                'code_bidang' => 'ABDIMAS',
                'bobot_bidang' => 4.00,
                'order_bidang' => 10,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 11,
                'name_bidang' => 'Kampung Pramuka',
                'code_bidang' => 'KAMPUNG-PRAMUKA',
                'bobot_bidang' => 4.00,
                'order_bidang' => 11,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 12,
                'name_bidang' => 'Sinergitas & Kemitraan',
                'code_bidang' => 'SINERGITAS',
                'bobot_bidang' => 2.50,
                'order_bidang' => 12,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 13,
                'name_bidang' => 'Informasi & Dokumentasi Digital',
                'code_bidang' => 'INFO-DIGITAL',
                'bobot_bidang' => 3.50,
                'order_bidang' => 13,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 14,
                'name_bidang' => 'Forum Pembina dan Pelatih',
                'code_bidang' => 'FORUM-PEMBINA',
                'bobot_bidang' => 3.50,
                'order_bidang' => 14,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 15,
                'name_bidang' => 'Dewan Kerja Ranting (DKR)',
                'code_bidang' => 'DKR',
                'bobot_bidang' => 4.00,
                'order_bidang' => 15,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 16,
                'name_bidang' => 'Tata Kelola & Kelembagaan Kwaran',
                'code_bidang' => 'TATA-KELOLA',
                'bobot_bidang' => 4.00,
                'order_bidang' => 16,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
        ];

        foreach ($bidang2Categories as $b) {
            DB::table('app_md_bidang')->updateOrInsert(
                ['id_bidang' => $b['id_bidang']],
                [
                    'name_bidang' => $b['name_bidang'],
                    'code_bidang' => $b['code_bidang'],
                    'bobot_bidang' => $b['bobot_bidang'],
                    'order_bidang' => $b['order_bidang'],
                    'id_user' => $b['id_user'],
                    'tgl_data' => $b['tgl_data'],
                    'flag_del' => 0,
                ]
            );
        }

        // 3. Mark old placeholder indicators (id < 200 for bidang 6..8) as flag_del = 1
        DB::table('app_md_indikator')
            ->whereIn('id_bidang', [6, 7, 8])
            ->where('id_indikator', '<', 200)
            ->update(['flag_del' => 1]);

        // 4. Clean up old placeholder penilaian rows
        DB::table('app_md_penilaian')
            ->whereIn('id_bidang', [6, 7, 8])
            ->where('id_indikator', '<', 200)
            ->update(['flag_del' => 1]);

        // 5. 49 sub-indicators definition for PETIKK PH 2530
        $subIndicators = [
            // Kategori 6: Capaian Pramuka Garuda (5 SI)
            [
                'id_indikator' => 201,
                'id_bidang' => 6,
                'order_indikator' => 1,
                'name_indikator' => 'Meningkatnya capaian Pramuka Garuda sesuai target tahunan yang ditetapkan Kwaran',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Renja/Program Kerja, jadwal pembinaan, daftar hadir, laporan pembinaan, rekapitulasi target & realisasi, basis data/sertifikat penetapan.',
            ],
            [
                'id_indikator' => 202,
                'id_bidang' => 6,
                'order_indikator' => 2,
                'name_indikator' => 'Meningkatnya sebaran gugus depan penghasil Pramuka Garuda sesuai target tahunan yang ditetapkan Kwaran',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Renja/Program Kerja, program pembinaan, pemetaan Gudep, laporan pendampingan, rekapitulasi Gudep penghasil Garuda, basis data Gudep.',
            ],
            [
                'id_indikator' => 203,
                'id_bidang' => 6,
                'order_indikator' => 3,
                'name_indikator' => 'Meningkatnya ketersediaan Pembina pendamping yang memenuhi persyaratan untuk membina dan mendampingi peserta didik menuju Pramuka Garuda',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Pemetaan/analisis kebutuhan, data Pembina, surat tugas/penetapan, data kualifikasi, sertifikat, rekapitulasi pemenuhan kebutuhan.',
            ],
            [
                'id_indikator' => 204,
                'id_bidang' => 6,
                'order_indikator' => 4,
                'name_indikator' => 'Meningkatnya pendampingan Kwartir Ranting terhadap Gugus Depan dalam pencapaian Pramuka Garuda',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Pemetaan Gudep sasaran, daftar sasaran & penerima, catatan/laporan pendampingan, dokumentasi konsultasi, RTL.',
            ],
            [
                'id_indikator' => 205,
                'id_bidang' => 6,
                'order_indikator' => 5,
                'name_indikator' => 'Meningkatnya kapasitas Kwartir Ranting dalam menindaklanjuti hasil evaluasi tahunan Pramuka Garuda',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Laporan evaluasi tahunan, berita acara, notulen, catatan kendala, RTL/program perbaikan, data perbandingan capaian sebelum-sesudah.',
            ],

            // Kategori 7: Capaian Pramuka Teladan (5 SI)
            [
                'id_indikator' => 206,
                'id_bidang' => 7,
                'order_indikator' => 1,
                'name_indikator' => 'Meningkatnya persentase Pramuka Teladan sesuai target yang ditetapkan Kwaran',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Renja/Program Kerja, rekapitulasi target & realisasi, laporan pembinaan, data Pramuka Teladan, bukti penetapan/penghargaan.',
            ],
            [
                'id_indikator' => 207,
                'id_bidang' => 7,
                'order_indikator' => 2,
                'name_indikator' => 'Meningkatnya sebaran Gugus Depan penghasil Pramuka Teladan sesuai target tahunan yang ditetapkan Kwartir Ranting',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Renja/Program Kerja, jadwal pembinaan/pendampingan, rekap target & realisasi Gudep, daftar Gudep & berita acara.',
            ],
            [
                'id_indikator' => 208,
                'id_bidang' => 7,
                'order_indikator' => 3,
                'name_indikator' => 'Meningkatnya ketersediaan Pembina pendamping yang memenuhi persyaratan untuk membina dan mendampingi peserta didik menuju Pramuka Teladan',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Pemetaan kebutuhan, daftar Pembina pendamping & penugasan, data kualifikasi/sertifikat, rekap pemenuhan kebutuhan.',
            ],
            [
                'id_indikator' => 209,
                'id_bidang' => 7,
                'order_indikator' => 4,
                'name_indikator' => 'Meningkatnya pendampingan Kwartir Ranting terhadap Gugus Depan dalam pencapaian Pramuka Teladan',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Pemetaan Gudep sasaran, daftar pendampingan & dokumentasi, catatan proses/konsultasi, catatan RTL & laporan perkembangan.',
            ],
            [
                'id_indikator' => 210,
                'id_bidang' => 7,
                'order_indikator' => 5,
                'name_indikator' => 'Meningkatnya kapasitas Kwartir Ranting dalam menindaklanjuti hasil evaluasi tahunan pembinaan Pramuka Teladan',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Laporan evaluasi & rekap capaian, catatan kendala & analisis, RTL & laporan penugasan, perbandingan perkembangan capaian.',
            ],

            // Kategori 8: Pemenuhan Kebutuhan Pembina dan Pelatih (3 SI)
            [
                'id_indikator' => 211,
                'id_bidang' => 8,
                'order_indikator' => 1,
                'name_indikator' => 'Meningkatnya pemenuhan kebutuhan Pembina dan Pelatih oleh Kwartir Ranting',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Data/pemetaan kebutuhan, penetapan kebutuhan di Renja, program/fasilitasi kursus & penugasan, rekapitulasi kebutuhan & ketersediaan.',
            ],
            [
                'id_indikator' => 212,
                'id_bidang' => 8,
                'order_indikator' => 2,
                'name_indikator' => 'Adanya pendayagunaan Pembina dan Pelatih oleh Kwartir Ranting sesuai kebutuhan pembinaan dan pelatihan',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Pemetaan pendayagunaan, surat tugas, jadwal kegiatan, daftar hadir, laporan pelaksanaan, dokumentasi kegiatan berkala.',
            ],
            [
                'id_indikator' => 213,
                'id_bidang' => 8,
                'order_indikator' => 3,
                'name_indikator' => 'Adanya upaya Kwartir Ranting dalam memperkuat kapasitas Pembina dan Pelatih sesuai kebutuhan pembinaan dan pelatihan',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Pemetaan kebutuhan penguatan, program/jadwal bimtek/kursus, daftar hadir, sertifikat, laporan hasil & evaluasi penerapan.',
            ],

            // Kategori 9: Akreditasi Gugus Depan (5 SI)
            [
                'id_indikator' => 214,
                'id_bidang' => 9,
                'order_indikator' => 1,
                'name_indikator' => 'Adanya Gudep yang valid dan mutakhir sebagai dasar pembinaan dan akreditasi oleh Kwaran',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Data/daftar Gudep Kwaran, hasil verifikasi data & SK, pembaruan database berkala, pemetaan Gudep sasaran akreditasi.',
            ],
            [
                'id_indikator' => 215,
                'id_bidang' => 9,
                'order_indikator' => 2,
                'name_indikator' => 'Adanya komitmen Kwaran dalam mendorong dan mengawal akreditasi Gudep',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Kebijakan/Renja komitmen akreditasi, sosialisasi & surat edaran, catatan monitoring & pendampingan, rekap progres akreditasi.',
            ],
            [
                'id_indikator' => 216,
                'id_bidang' => 9,
                'order_indikator' => 3,
                'name_indikator' => 'Adanya upaya Kwaran dalam menyiapkan Pembina dan Asesor untuk mendukung akreditasi Gudep',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Pemetaan kebutuhan Asesor/Pembina, bimtek/pelatihan akreditasi, daftar hadir/sertifikat, surat tugas pendampingan akreditasi.',
            ],
            [
                'id_indikator' => 217,
                'id_bidang' => 9,
                'order_indikator' => 4,
                'name_indikator' => 'Adanya pengawalan Kwaran terhadap proses akreditasi Gudep',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Pemetaan Gudep sasaran, catatan pendampingan & komunikasi aktif, pemantauan status proses, tindak lanjut kendala, laporan pengawalan tuntas.',
            ],
            [
                'id_indikator' => 218,
                'id_bidang' => 9,
                'order_indikator' => 5,
                'name_indikator' => 'Adanya tindak lanjut Kwartir Ranting terhadap hasil akreditasi Gugus Depan',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Rekapitulasi hasil akreditasi, catatan RTL perbaikan, laporan fasilitasi/pembinaan perbaikan, pemantauan progres, evaluasi pembinaan lanjutan.',
            ],

            // Kategori 10: Pengabdian Masyarakat (5 SI)
            [
                'id_indikator' => 219,
                'id_bidang' => 10,
                'order_indikator' => 1,
                'name_indikator' => 'Adanya perencanaan pengabdian masyarakat oleh Kwartir Ranting sesuai kebutuhan dan kondisi masyarakat',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Hasil identifikasi kebutuhan masyarakat, proposal/program kerja pengabdian, data kesesuaian SDM/sarana, notulen koordinasi, jadwal pelaksanaan.',
            ],
            [
                'id_indikator' => 220,
                'id_bidang' => 10,
                'order_indikator' => 2,
                'name_indikator' => 'Adanya penggerakan potensi kepramukaan oleh Kwaran dalam pelaksanaan pengabdian masyarakat',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Pemetaan potensi Gudep/Saka/Relawan, surat tugas/undangan aksi, pembagian tugas sesuai kebutuhan, laporan optimalisasi keterlibatan, rekap program berkelanjutan.',
            ],
            [
                'id_indikator' => 221,
                'id_bidang' => 10,
                'order_indikator' => 3,
                'name_indikator' => 'Adanya respons Kwaran terhadap kebutuhan dan/atau permasalahan masyarakat melalui pengabdian kepramukaan',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Catatan identifikasi masalah masyarakat, laporan aksi tanggap/baksos, dokumentasi kesesuaian tindakan, testimoni/umpan balik masyarakat, RTL program lanjutan.',
            ],
            [
                'id_indikator' => 222,
                'id_bidang' => 10,
                'order_indikator' => 4,
                'name_indikator' => 'Adanya konsistensi Kwaran dalam melaksanakan pengabdian masyarakat sesuai kebutuhan dan kemampuan',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Rekap kegiatan berkala, laporan kesesuaian kebutuhan & sumber daya, dokumentasi keberlanjutan program, catatan evaluasi & RTL perbaikan.',
            ],
            [
                'id_indikator' => 223,
                'id_bidang' => 10,
                'order_indikator' => 5,
                'name_indikator' => 'Adanya upaya Kwaran dalam menyiapkan SDM yang siap digerakkan untuk pengabdian masyarakat',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Pemetaan SDM relawan, surat tugas peran, materi pembekalan & sertifikat orientasi, daftar SDM siap gerak, rekap pemeliharaan kapasitas lanjutan.',
            ],

            // Kategori 11: Kampung Pramuka (5 SI)
            [
                'id_indikator' => 224,
                'id_bidang' => 11,
                'order_indikator' => 1,
                'name_indikator' => 'Pembentukan dan/atau Perintisan - Adanya komitmen Kwaran dalam membentuk dan atau merintis KP sesuai pedoman yang berlaku',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'SK penetapan/komitmen KP, notulen & surat koordinasi dengan pihak desa/stakeholder, penetapan lokasi & tim pengelola, laporan pengawalan perintisan.',
            ],
            [
                'id_indikator' => 225,
                'id_bidang' => 11,
                'order_indikator' => 2,
                'name_indikator' => 'Adanya pengawalan Kwaran terhadap pelaksanaan KP sesuai pedoman dan kondisi wilayah',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Laporan kesesuaian pedoman KP, pemetaan potensi wilayah, catatan monitoring & kunjungan berkala, rekomendasi RTL perbaikan nyata.',
            ],
            [
                'id_indikator' => 226,
                'id_bidang' => 11,
                'order_indikator' => 3,
                'name_indikator' => 'Adanya aktivitas dan inovasi KP yang sesuai dengan potensi dan kebutuhan masyarakat',
                'bobot_indikator' => 50.00,
                'note_indikator' => 'Program kegiatan sesuai kebutuhan warga, dokumentasi pemanfaatan potensi unggulan, dokumentasi produk inovasi/karya warga, testimoni & data penerima manfaat.',
            ],
            [
                'id_indikator' => 227,
                'id_bidang' => 11,
                'order_indikator' => 4,
                'name_indikator' => 'Adanya kemitraan Kwaran dalam mendukung pelaksanaan dan pengembangan KP Pramuka',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'MoU/perjanjian kerja sama mitra, dokumentasi dukungan sarana/tenaga/CSR, produk hasil kemitraan, agenda tindak lanjut penguatan jejaring.',
            ],
            [
                'id_indikator' => 228,
                'id_bidang' => 11,
                'order_indikator' => 5,
                'name_indikator' => 'Adanya upaya Kwaran dalam menjaga keberlangsungan dan mengembangkan KP Pramuka',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Jadwal kegiatan konsisten, program kerja inovasi lanjutan, pendampingan kapasitas pengelola, laporan evaluasi & RTL pengembangan berkala.',
            ],

            // Kategori 12: Sinergitas & Kemitraan (3 SI)
            [
                'id_indikator' => 229,
                'id_bidang' => 12,
                'order_indikator' => 1,
                'name_indikator' => 'Adanya upaya Kwaran memperkuat jejaring dengan berbagai pihak untuk mendukung Gerakan Pramuka',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Daftar mitra jejaring, dokumentasi komunikasi/pertemuan, data keberagaman mitra strategis, laporan pemanfaatan dukungan fasilitas/sumber daya, agenda kerja sama berkala.',
            ],
            [
                'id_indikator' => 230,
                'id_bidang' => 12,
                'order_indikator' => 2,
                'name_indikator' => 'Adanya kerja bersama Kwaran dengan berbagai pihak dalam mendukung program dan kegiatan kepramukaan',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Nota kesepahaman/surat kerja sama, rencana kegiatan bersama, dokumentasi kontribusi tenaga/fasilitas, laporan agenda kolaborasi lanjutan.',
            ],
            [
                'id_indikator' => 231,
                'id_bidang' => 12,
                'order_indikator' => 3,
                'name_indikator' => 'Adanya upaya Kwaran melibatkan berbagai pihak dalam mendukung dan memperkuat Gerakan Pramuka',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Surat undangan & daftar pihak terlibat, dokumentasi partisipasi aktif mitra dalam program kepramukaan, bukti penguatan sumber daya, evaluasi perluasan jejaring.',
            ],

            // Kategori 13: Informasi & Dokumentasi Digital (4 SI)
            [
                'id_indikator' => 232,
                'id_bidang' => 13,
                'order_indikator' => 1,
                'name_indikator' => 'Adanya pengelolaan informasi dan dokumentasi digital Kwaran secara tertib, mutakhir, dan mudah ditelusuri',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Folder/arsip digital terstruktur, riwayat pembaruan berkala, indeks/tautan akses sistematis, SOP & rekap pengelolaan tertib.',
            ],
            [
                'id_indikator' => 233,
                'id_bidang' => 13,
                'order_indikator' => 2,
                'name_indikator' => 'Adanya publikasi kegiatan dan capaian Kwaran melalui media yang sesuai secara aktif dan informatif',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Tautan publikasi media/website/medsos, kesesuaian kanal informasi, kalender konten & frekuensi unggahan, infografis/berita informatif berkualitas.',
            ],
            [
                'id_indikator' => 234,
                'id_bidang' => 13,
                'order_indikator' => 3,
                'name_indikator' => 'Adanya pemanfaatan teknologi digital untuk meningkatkan efektivitas pengelolaan dan pelayanan Kwaran',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Aplikasi/sistem database digital, formulir online & kanal layanan, dokumentasi percepatan alur layanan, pembaruan berkelanjutan sistem.',
            ],
            [
                'id_indikator' => 235,
                'id_bidang' => 13,
                'order_indikator' => 4,
                'name_indikator' => 'Adanya upaya Kwaran menjaga informasi digital tetap mutakhir, relevan, dan dapat dipercaya',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Riwayat pembaruan data terkini, verifikasi sumber dokumen resmi, mekanisme koreksi data kedaluwarsa, catatan evaluasi akurasi informasi digital.',
            ],

            // Kategori 14: Forum Pembina dan Pelatih (4 SI)
            [
                'id_indikator' => 236,
                'id_bidang' => 14,
                'order_indikator' => 1,
                'name_indikator' => 'Adanya data Pembina dan Pelatih serta upaya Kwartir Ranting membentuk forum Pembina dan Pelatih sesuai kebutuhan wilayah',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Basis data lengkap & mutakhir Pembina/Pelatih, hasil pemetaan kebutuhan forum, SK pembentukan forum, agenda pertemuan merespons kebutuhan pembinaan.',
            ],
            [
                'id_indikator' => 237,
                'id_bidang' => 14,
                'order_indikator' => 2,
                'name_indikator' => 'Adanya fasilitasi Kwaran terhadap forum Pembina dan Pelatih agar dapat menjalankan fungsi dan perannya',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'SK penetapan forum & surat tugas, program kerja & notulen forum, fasilitasi tempat/narasumber/sumber daya, catatan tindak lanjut usulan forum.',
            ],
            [
                'id_indikator' => 238,
                'id_bidang' => 14,
                'order_indikator' => 3,
                'name_indikator' => 'Adanya aktivitas forum Pembina dan Pelatih yang menjalankan fungsi komunikasi, berbagi, dan penguatan pembinaan kepramukaan',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Dokumentasi pertemuan/grup komunikasi aktif, materi berbagi praktik baik kepramukaan, kegiatan penguatan kapasitas pembinaan, testimoni manfaat penerapan di gudep.',
            ],
            [
                'id_indikator' => 239,
                'id_bidang' => 14,
                'order_indikator' => 4,
                'name_indikator' => 'Adanya upaya Kwartir Ranting menjaga forum Pembina dan Pelatih tetap berjalan dan berkembang sesuai kebutuhan',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Jadwal pertemuan berkala, notulen respons aspirasi forum, program kerja pengembangan kapasitas baru, hasil evaluasi & RTL pembinaan berkelanjutan.',
            ],

            // Kategori 15: Dewan Kerja Ranting (DKR) (5 SI)
            [
                'id_indikator' => 240,
                'id_bidang' => 15,
                'order_indikator' => 1,
                'name_indikator' => 'Daya Dukung Kwaran - Adanya daya dukung Kwaran dalam pembinaan dan penguatan DKR sebagai wadah Penegak dan Pandega',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Data anggota & struktur DKR, SK penetapan & fasilitasi sanggar/sekretariat DKR, kegiatan pembinaan/pendampingan kapasitas DKR berkala, program kerja mandiri DKR aktif.',
            ],
            [
                'id_indikator' => 241,
                'id_bidang' => 15,
                'order_indikator' => 2,
                'name_indikator' => 'Adanya aktivitas DKR yang mencerminkan fungsinya sebagai wadah Penegak dan Pandega dalam pengembangan diri, komunikasi, dan kegiatan kepramukaan',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Laporan kegiatan pengembangan diri, forum komunikasi Penegak/Pandega, dokumentasi giat prestasi/latihan bersama, hasil umpan balik & manfaat nyata peserta.',
            ],
            [
                'id_indikator' => 242,
                'id_bidang' => 15,
                'order_indikator' => 3,
                'name_indikator' => 'Adanya upaya Kwaran memanfaatkan DKR sebagai wadah pengembangan kepemimpinan, kemandirian, dan aktualisasi Penegak dan Pandega',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Program latihan kepemimpinan DKR, hasil karya & kemandirian usaha DKR, kepanitiaan giat kepramukaan oleh DKR, pendampingan & ruang aktualisasi resmi.',
            ],
            [
                'id_indikator' => 243,
                'id_bidang' => 15,
                'order_indikator' => 4,
                'name_indikator' => 'Adanya kontribusi DKR dalam mendukung kegiatan dan pencapaian Kwaran serta penguatan DKC',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Surat tugas keterlibatan DKR dalam agenda kwartir, capaian program kwartir yang didukung DKR, partisipasi aktif kegiatan DKC, agenda kemitraan berkala DKR-DKC.',
            ],
            [
                'id_indikator' => 244,
                'id_bidang' => 15,
                'order_indikator' => 5,
                'name_indikator' => 'Adanya upaya Kwaran menyiapkan regenerasi DKR melalui kaderisasi Penegak dan Pandega secara berkesinambungan',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Basis data calon kader Penegak/Pandega, program/kegiatan kaderisasi terarah, penugasan kepanitiaan untuk pengalaman kader, rencana regenerasi suksesi kepengurusan DKR.',
            ],

            // Kategori 16: Tata Kelola & Kelembagaan Kwaran (5 SI)
            [
                'id_indikator' => 245,
                'id_bidang' => 16,
                'order_indikator' => 1,
                'name_indikator' => 'Kelembagaan Kwaran - Adanya kelembagaan Kwaran yang terbentuk sesuai ketentuan dan mampu menjalankan fungsi organisasi',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'SK susunan kepengurusan lengkap, kelengkapan andalan & badan kelengkapan, laporan pelaksanaan program kerja, notulen rapat evaluasi berkala.',
            ],
            [
                'id_indikator' => 246,
                'id_bidang' => 16,
                'order_indikator' => 2,
                'name_indikator' => 'Adanya perencanaan kerja Kwaran yang menjadi dasar pelaksanaan program dan kegiatan secara terarah',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Renja/program kerja tahunan disahkan, matriks prioritas target program, dokumen keterhubungan rencana & realisasi kegiatan, catatan penyesuaian evaluasi berkala.',
            ],
            [
                'id_indikator' => 247,
                'id_bidang' => 16,
                'order_indikator' => 3,
                'name_indikator' => 'Administrasi dan Data Organisasi - Adanya administrasi dan data organisasi Kwaran yang tertib, lengkap, mutakhir, dan dapat digunakan untuk mendukung pengelolaan organisasi',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Buku register surat & arsip digital tertib, database Gudep/anggota/kegiatan mutakhir, laporan pemutakhiran berkala, dokumen pemanfaatan data dalam perencanaan.',
            ],
            [
                'id_indikator' => 248,
                'id_bidang' => 16,
                'order_indikator' => 4,
                'name_indikator' => 'Pertanggungjawaban Kwaran - Adanya pertanggungjawaban Kwaran atas pelaksanaan program, kegiatan, keputusan, dan pengelolaan sumber daya organisasi',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'LPJ pelaksanaan program berkala, berita acara keputusan organisasi, laporan keuangan & inventaris barang terverifikasi, RTL perbaikan tata kelola.',
            ],
            [
                'id_indikator' => 249,
                'id_bidang' => 16,
                'order_indikator' => 5,
                'name_indikator' => 'Evaluasi dan Tindak Lanjut - Adanya evaluasi terhadap pelaksanaan organisasi serta tindak lanjut perbaikan oleh Kwaran',
                'bobot_indikator' => 40.00,
                'note_indikator' => 'Laporan musppanitera/raker ranting, catatan identifikasi kendala organisasi, program perbaikan/RTL tertulis, perbandingan capaian kinerja sebelum & sesudah evaluasi.',
            ],
        ];

        foreach ($subIndicators as $ind) {
            DB::table('app_md_indikator')->updateOrInsert(
                ['id_indikator' => $ind['id_indikator']],
                [
                    'id_bidang' => $ind['id_bidang'],
                    'order_indikator' => $ind['order_indikator'],
                    'name_indikator' => $ind['name_indikator'],
                    'note_indikator' => $ind['note_indikator'],
                    'bobot_indikator' => $ind['bobot_indikator'],
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]
            );
        }

        // 6. Seed dummy assessment data only in local/testing environments
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $periode = DB::table('app_md_periode')->where('flag_del', 0)->orderByDesc('th_periode')->first();
        $periodeId = $periode ? $periode->id_periode : 1;
        $kwarrans = DB::table('app_md_instansi')->where('cat_instansi', 'KWARRAN')->where('flag_del', 0)->get();
        $currentPenilaianId = (int) (DB::table('app_md_penilaian')->max('id_penilaian') ?? 0);

        foreach ($kwarrans as $kwarran) {
            foreach ($subIndicators as $ind) {
                // Generate realistic varied score (60% to 95%)
                $scorePct = 0.65 + (($kwarran->id_instansi + $ind['id_indikator']) % 31) / 100.0;
                $valMandiri = round(($ind['bobot_indikator'] * $scorePct), 2);
                $valAsesor = round($valMandiri * 0.90, 2);

                $existing = DB::table('app_md_penilaian')
                    ->where('id_instansi', $kwarran->id_instansi)
                    ->where('id_indikator', $ind['id_indikator'])
                    ->where('id_periode', $periodeId)
                    ->first();

                $row = [
                    'id_bidang' => $ind['id_bidang'],
                    'url_eviden' => 'https://drive.google.com/drive/folders/kwarran_petikk_2530_sample',
                    'note_eviden' => 'Berkas digital pendukung indikator terverifikasi.',
                    'jum_nilai0' => (int) round($scorePct * 100),
                    'val_nilai0' => $valMandiri,
                    'jum_nilai1' => (int) round($scorePct * 90),
                    'val_nilai1' => $valAsesor,
                    'note_asesor' => 'Tervalidasi sesuai instrumen PETIKK PH 2530.',
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ];

                if ($existing) {
                    DB::table('app_md_penilaian')
                        ->where('id_penilaian', $existing->id_penilaian)
                        ->update($row);
                } else {
                    $row['id_penilaian'] = ++$currentPenilaianId;
                    $row['id_periode'] = $periodeId;
                    $row['id_instansi'] = $kwarran->id_instansi;
                    $row['id_indikator'] = $ind['id_indikator'];
                    DB::table('app_md_penilaian')->insert($row);
                }
            }
        }
    }

    public function down(): void
    {
        DB::table('app_md_penilaian')->where('id_indikator', '>=', 201)->where('id_indikator', '<=', 249)->update(['flag_del' => 1]);
        DB::table('app_md_indikator')->where('id_indikator', '>=', 201)->where('id_indikator', '<=', 249)->update(['flag_del' => 1]);
        DB::table('app_md_bidang')->whereIn('id_bidang', range(6, 16))->update(['flag_del' => 1]);
    }
};
