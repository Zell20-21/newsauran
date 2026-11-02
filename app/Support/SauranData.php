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
                'desc' => 'Menilai kelengkapan surat keputusan pengurus, rapat kerja, musyawarah ranting, kerja sama dengan pihak luar, dan pendataan anggota.',
                'subgroups' => [
                    'Tata Kelola & Legalitas',
                    'Musyawarah & Rapat',
                    'Gugus Depan & Kemitraan',
                ],
            ],
            [
                'id' => 'keuangan',
                'number' => 2,
                'name' => 'Bidang Keuangan, Administrasi & Sarana',
                'weight' => 10,
                'total_indicators' => 25,
                'desc' => 'Menilai pembukuan keuangan ranting, buku agenda surat masuk dan keluar, iuran anggota, serta kepemilikan kantor sekretariat dan perlengkapan.',
                'subgroups' => [
                    'Pelaporan Kas & Usaha',
                    'Tata Naskah & Registrasi',
                    'SK Kelembagaan & Sarana',
                ],
            ],
            [
                'id' => 'humas',
                'number' => 3,
                'name' => 'Bidang Humas & Pengabdian Masyarakat',
                'weight' => 10,
                'total_indicators' => 21,
                'desc' => 'Menilai keaktifan relawan Pramuka Peduli, bantuan saat bencana atau hari raya, kegiatan bakti sosial, dan pemberitaan di media sosial maupun media massa.',
                'subgroups' => [
                    'Pramuka Peduli & Tanggap Bencana',
                    'Aksi Bakti & Lingkungan',
                    'Publikasi Media & Publik',
                ],
            ],
            [
                'id' => 'kepramukaan',
                'number' => 4,
                'name' => 'Bidang Kegiatan Kepramukaan & Satuan Karya',
                'weight' => 15,
                'total_indicators' => 22,
                'desc' => 'Menilai pelaksanaan kegiatan perkemahan, Pesta Siaga, Jambore Ranting, Raimuna, keaktifan Saka, latihan gabungan, dan pencapaian Pramuka Garuda.',
                'subgroups' => [
                    'Perkemahan & Prestasi Golongan',
                    'Latihan Gabungan & Penjelajahan',
                    'Satuan Karya (Saka) & Garuda',
                ],
            ],
            [
                'id' => 'diklat',
                'number' => 5,
                'name' => 'Bidang Pendidikan, Pelatihan & Penelitian',
                'weight' => 15,
                'total_indicators' => 23,
                'desc' => 'Menilai kursus pembina (KMD/KML), pelatihan pemimpin regu/barung, pertemuan pembina (Karang Pamitran), dan bimbingan teknis kepramukaan.',
                'subgroups' => [
                    'Kursus Pembina & Instruktur',
                    'Pelatihan Pemimpin Satuan (Dianpin)',
                    'Pertemuan Pembina & Jenjang Lanjutan',
                ],
            ],
        ];
    }

    public static function getIndicators(): array
    {
        return [
            // Bidang 1: Organisasi (25)
            ['cat' => 'organisasi', 'no' => 1, 'subgroup' => 'Tata Kelola & Legalitas', 'name' => 'Penyebaran Informasi', 'points' => 50, 'eviden' => 'Surat edaran dan buku ekspedisi pengiriman'],
            ['cat' => 'organisasi', 'no' => 2, 'subgroup' => 'Tata Kelola & Legalitas', 'name' => 'Tertib Profil Organisasi & Data (TPOD)', 'points' => 100, 'eviden' => 'Berita acara, SK pengesahan, dan piagam'],
            ['cat' => 'organisasi', 'no' => 3, 'subgroup' => 'Tata Kelola & Legalitas', 'name' => 'Kepengurusan Kwarran dan Mabiran', 'points' => 100, 'eviden' => 'Naskah susunan pengurus dan SK Kwarcab'],
            ['cat' => 'organisasi', 'no' => 4, 'subgroup' => 'Tata Kelola & Legalitas', 'name' => 'Program Kerja Tahunan', 'points' => 100, 'eviden' => 'Buku naskah program kerja yang sudah disahkan'],
            ['cat' => 'organisasi', 'no' => 5, 'subgroup' => 'Tata Kelola & Legalitas', 'name' => 'Laporan Tahunan Kwartir', 'points' => 100, 'eviden' => 'Buku laporan pertanggungjawaban tahunan'],
            ['cat' => 'organisasi', 'no' => 6, 'subgroup' => 'Tata Kelola & Legalitas', 'name' => 'Supervisi Gugus Depan', 'points' => 100, 'eviden' => 'Surat tugas, daftar hadir, dan laporan kunjungan'],
            ['cat' => 'organisasi', 'no' => 7, 'subgroup' => 'Tata Kelola & Legalitas', 'name' => 'Pembinaan Pengurus Ranting', 'points' => 100, 'eviden' => 'Laporan kegiatan pembinaan dan daftar hadir'],
            ['cat' => 'organisasi', 'no' => 8, 'subgroup' => 'Tata Kelola & Legalitas', 'name' => 'Penyelarasan Program dengan Kwarcab', 'points' => 100, 'eviden' => 'Notulen rapat koordinasi dan surat edaran'],
            ['cat' => 'organisasi', 'no' => 9, 'subgroup' => 'Tata Kelola & Legalitas', 'name' => 'Pendataan Anggota Pramuka', 'points' => 100, 'eviden' => 'Data rekap jumlah anggota dan gugus depan'],
            ['cat' => 'organisasi', 'no' => 10, 'subgroup' => 'Gugus Depan & Kemitraan', 'name' => 'Kantor Sekretariat Ranting', 'points' => 500, 'eviden' => 'Foto gedung kantor, plang nama, dan ruang kerja'],
            ['cat' => 'organisasi', 'no' => 11, 'subgroup' => 'Musyawarah & Rapat', 'name' => 'Rapat Kerja Ranting (Rakerran)', 'points' => 100, 'eviden' => 'Surat undangan, daftar hadir, notulen, dan foto'],
            ['cat' => 'organisasi', 'no' => 12, 'subgroup' => 'Musyawarah & Rapat', 'name' => 'Musyawarah Ranting (Musran: 2x periode)', 'points' => 100, 'eviden' => 'Berita acara pemilihan, daftar hadir, dan foto sidang'],
            ['cat' => 'organisasi', 'no' => 13, 'subgroup' => 'Musyawarah & Rapat', 'name' => 'Musppanitera Ranting (DKR: 2x periode)', 'points' => 100, 'eviden' => 'Berita acara sidang DKR, daftar hadir, dan foto'],
            ['cat' => 'organisasi', 'no' => 14, 'subgroup' => 'Gugus Depan & Kemitraan', 'name' => 'Kerja Sama dengan Kantor Kecamatan / Instansi (Min. 3x)', 'points' => 100, 'eviden' => 'Surat perjanjian kerja sama (MoU) dan foto kegiatan'],
            ['cat' => 'organisasi', 'no' => 15, 'subgroup' => 'Gugus Depan & Kemitraan', 'name' => 'Kerja Sama dengan Organisasi Lain (Min. 1x)', 'points' => 100, 'eviden' => 'Surat perjanjian kerja sama (MoU) dan foto kegiatan'],
            ['cat' => 'organisasi', 'no' => 16, 'subgroup' => 'Gugus Depan & Kemitraan', 'name' => 'Kerja Sama dengan Dunia Usaha / Swasta (Min. 2x)', 'points' => 100, 'eviden' => 'Surat bukti bantuan sponsor/CSR dan foto serah terima'],
            ['cat' => 'organisasi', 'no' => 17, 'subgroup' => 'Gugus Depan & Kemitraan', 'name' => 'Akreditasi Gugus Depan (Minimal 25-30%)', 'points' => 500, 'eviden' => 'Salinan sertifikat akreditasi gugus depan'],
            ['cat' => 'organisasi', 'no' => 18, 'subgroup' => 'Gugus Depan & Kemitraan', 'name' => 'Pendaftaran / Registrasi Gudep', 'points' => 100, 'eviden' => 'Surat permohonan dan surat keputusan nomor gudep'],
            ['cat' => 'organisasi', 'no' => 19, 'subgroup' => 'Musyawarah & Rapat', 'name' => 'Rapat Bersama Pengurus Gugus Depan', 'points' => 100, 'eviden' => 'Surat undangan rapat, daftar hadir, dan notulen'],
            ['cat' => 'organisasi', 'no' => 20, 'subgroup' => 'Musyawarah & Rapat', 'name' => 'Rapat Pleno Pengurus Ranting', 'points' => 100, 'eviden' => 'Surat undangan, daftar hadir pengurus, dan notulen'],
            ['cat' => 'organisasi', 'no' => 21, 'subgroup' => 'Musyawarah & Rapat', 'name' => 'Rapat Bidang atau Panitia Kegiatan', 'points' => 100, 'eviden' => 'Surat tugas kepanitiaan, notulen rapat, dan foto'],
            ['cat' => 'organisasi', 'no' => 22, 'subgroup' => 'Musyawarah & Rapat', 'name' => 'Rapat Pleno Dewan Kerja Ranting (DKR)', 'points' => 100, 'eviden' => 'Daftar hadir anggota DKR, notulen, dan foto kegiatan'],
            ['cat' => 'organisasi', 'no' => 23, 'subgroup' => 'Musyawarah & Rapat', 'name' => 'Rapat Koordinasi DKR dengan Pengurus Ambalan', 'points' => 100, 'eviden' => 'Surat undangan, daftar hadir, notulen rapat, dan foto'],
            ['cat' => 'organisasi', 'no' => 24, 'subgroup' => 'Musyawarah & Rapat', 'name' => 'Rapat Koordinasi Bersama Kepala Sekolah (Mabigus)', 'points' => 100, 'eviden' => 'Surat undangan, notulen rapat koordinasi, dan foto'],
            ['cat' => 'organisasi', 'no' => 25, 'subgroup' => 'Gugus Depan & Kemitraan', 'name' => 'Penerbitan SK Pengurus Gugus Depan', 'points' => 100, 'eviden' => 'Salinan berkas SK pengurus gudep yang sudah disahkan'],

            // Bidang 2: Keuangan, Administrasi & Sarana (25)
            ['cat' => 'keuangan', 'no' => 1, 'subgroup' => 'Pelaporan Kas & Usaha', 'name' => 'Laporan Formulir 01 Kursus / Diklat', 'points' => 50, 'eviden' => 'Naskah formulir 01 dan lampiran daftar peserta'],
            ['cat' => 'keuangan', 'no' => 2, 'subgroup' => 'Pelaporan Kas & Usaha', 'name' => 'Laporan Formulir 02 Gerakan Pramuka', 'points' => 25, 'eviden' => 'Naskah formulir 02 laporan rekapitulasi tahunan'],
            ['cat' => 'keuangan', 'no' => 3, 'subgroup' => 'Pelaporan Kas & Usaha', 'name' => 'Laporan Keuangan Kas Ranting', 'points' => 100, 'eviden' => 'Buku kas umum, bukti kuitansi, dan laporan berkala'],
            ['cat' => 'keuangan', 'no' => 4, 'subgroup' => 'Pelaporan Kas & Usaha', 'name' => 'Buku Data Potensi Anggota', 'points' => 100, 'eviden' => 'Buku rekap jumlah anggota siaga, penggalang, penegak'],
            ['cat' => 'keuangan', 'no' => 5, 'subgroup' => 'Pelaporan Kas & Usaha', 'name' => 'Penerimaan Iuran Anggota / Gudep', 'points' => 100, 'eviden' => 'Buku catatan setoran iuran dan tanda terima'],
            ['cat' => 'keuangan', 'no' => 6, 'subgroup' => 'Pelaporan Kas & Usaha', 'name' => 'Bantuan Dana dari Kecamatan / Dinas', 'points' => 100, 'eviden' => 'Surat permohonan bantuan dan bukti penerimaan dana'],
            ['cat' => 'keuangan', 'no' => 7, 'subgroup' => 'Pelaporan Kas & Usaha', 'name' => 'Usaha Mandiri Dana Kwartir', 'points' => 100, 'eviden' => 'Laporan penjualan kedai pramuka atau usaha resmi'],
            ['cat' => 'keuangan', 'no' => 8, 'subgroup' => 'Tata Naskah & Registrasi', 'name' => 'Buku Agenda Surat Keluar', 'points' => 50, 'eviden' => 'Buku register penomoran surat keluar dan tanda terima'],
            ['cat' => 'keuangan', 'no' => 9, 'subgroup' => 'Tata Naskah & Registrasi', 'name' => 'Buku Agenda Surat Masuk', 'points' => 50, 'eviden' => 'Buku pencatatan surat masuk dan lembar disposisi'],
            ['cat' => 'keuangan', 'no' => 10, 'subgroup' => 'Tata Naskah & Registrasi', 'name' => 'Buku Catatan Surat Tugas', 'points' => 50, 'eviden' => 'Buku nomor surat tugas dan arsip berkas surat tugas'],
            ['cat' => 'keuangan', 'no' => 11, 'subgroup' => 'Tata Naskah & Registrasi', 'name' => 'Buku Kumpulan Surat Keputusan (SK)', 'points' => 50, 'eviden' => 'Map arsip seluruh SK yang diterbitkan kwarran'],
            ['cat' => 'keuangan', 'no' => 12, 'subgroup' => 'Tata Naskah & Registrasi', 'name' => 'Buku Ekspedisi Piagam dan Sertifikat', 'points' => 50, 'eviden' => 'Buku catatan penyerahan piagam penghargaan kegiatan'],
            ['cat' => 'keuangan', 'no' => 13, 'subgroup' => 'Tata Naskah & Registrasi', 'name' => 'Data Pendaftaran Gugus Depan', 'points' => 100, 'eviden' => 'Buku induk pangkalan gugus depan se-kecamatan'],
            ['cat' => 'keuangan', 'no' => 14, 'subgroup' => 'Tata Naskah & Registrasi', 'name' => 'Data Kepemilikan KTA Pramuka', 'points' => 100, 'eviden' => 'Rekap data anggota yang sudah ber-KTA Pramuka'],
            ['cat' => 'keuangan', 'no' => 15, 'subgroup' => 'Tata Naskah & Registrasi', 'name' => 'Berkas Kerja Sama (MoU) Instansi Pemerintah', 'points' => 100, 'eviden' => 'Salinan surat perjanjian kerja sama yang masih berlaku'],
            ['cat' => 'keuangan', 'no' => 16, 'subgroup' => 'Tata Naskah & Registrasi', 'name' => 'Berkas Kerja Sama (MoU) Organisasi Masyarakat', 'points' => 100, 'eviden' => 'Salinan surat kerja sama kegiatan bersama'],
            ['cat' => 'keuangan', 'no' => 17, 'subgroup' => 'SK Kelembagaan & Sarana', 'name' => 'SK Majelis Pembimbing Ranting (Mabiran)', 'points' => 50, 'eviden' => 'Salinan naskah SK Mabiran dari Kwarcab Bogor'],
            ['cat' => 'keuangan', 'no' => 18, 'subgroup' => 'SK Kelembagaan & Sarana', 'name' => 'SK Pengurus Kwartir Ranting', 'points' => 50, 'eviden' => 'Salinan naskah SK Pengurus Ranting dari Kwarcab'],
            ['cat' => 'keuangan', 'no' => 19, 'subgroup' => 'SK Kelembagaan & Sarana', 'name' => 'SK Lembaga Pemeriksa Keuangan (LPK)', 'points' => 50, 'eviden' => 'Salinan SK LPK dan laporan hasil pemeriksaan kas'],
            ['cat' => 'keuangan', 'no' => 20, 'subgroup' => 'SK Kelembagaan & Sarana', 'name' => 'SK Dewan Kerja Ranting (DKR)', 'points' => 50, 'eviden' => 'Salinan SK pengurus DKR masa bakti aktif'],
            ['cat' => 'keuangan', 'no' => 21, 'subgroup' => 'SK Kelembagaan & Sarana', 'name' => 'SK Dewan Kehormatan Ranting', 'points' => 50, 'eviden' => 'Salinan SK penetapan dewan kehormatan kwarran'],
            ['cat' => 'keuangan', 'no' => 22, 'subgroup' => 'SK Kelembagaan & Sarana', 'name' => 'SK Pimpinan Satuan Karya (Saka)', 'points' => 50, 'eviden' => 'Salinan SK pembentukan pimpinan Saka di ranting'],
            ['cat' => 'keuangan', 'no' => 23, 'subgroup' => 'SK Kelembagaan & Sarana', 'name' => 'Gedung Sekretariat Kantor Ranting', 'points' => 500, 'eviden' => 'Surat bukti kepemilikan/pinjam pakai, plang nama, dan foto gedung'],
            ['cat' => 'keuangan', 'no' => 24, 'subgroup' => 'SK Kelembagaan & Sarana', 'name' => 'Kendaraan Operasional Ranting', 'points' => 100, 'eviden' => 'Salinan STNK atau surat pinjam pakai kendaraan'],
            ['cat' => 'keuangan', 'no' => 25, 'subgroup' => 'SK Kelembagaan & Sarana', 'name' => 'Peralatan & Perlengkapan Kwartir', 'points' => 300, 'eviden' => 'Buku daftar inventaris barang (tenda, komputer, sound, bendera)'],

            // Bidang 3: Humas & Pengabdian Masyarakat (21)
            ['cat' => 'humas', 'no' => 1, 'subgroup' => 'Pramuka Peduli & Tanggap Bencana', 'name' => 'Pembentukan Satuan Pramuka Peduli', 'points' => 100, 'eviden' => 'SK pembentukan pengurus Pramuka Peduli di ranting'],
            ['cat' => 'humas', 'no' => 2, 'subgroup' => 'Pramuka Peduli & Tanggap Bencana', 'name' => 'Data Relawan Pramuka Peduli', 'points' => 100, 'eviden' => 'Daftar nama relawan, nomor kontak, dan biodata'],
            ['cat' => 'humas', 'no' => 3, 'subgroup' => 'Pramuka Peduli & Tanggap Bencana', 'name' => 'Unit Tanggap Siaga Bencana', 'points' => 100, 'eviden' => 'SK tim reaksi cepat bencana ranting dan daftar perlengkapan'],
            ['cat' => 'humas', 'no' => 4, 'subgroup' => 'Pramuka Peduli & Tanggap Bencana', 'name' => 'Karya Bakti Lebaran atau Hari Libur Nasional', 'points' => 50, 'eviden' => 'Surat tugas posko, laporan kegiatan pengamanan, dan foto'],
            ['cat' => 'humas', 'no' => 5, 'subgroup' => 'Pramuka Peduli & Tanggap Bencana', 'name' => 'Aksi Bantuan Korban Bencana', 'points' => 50, 'eviden' => 'Laporan penyaluran bantuan sosial dan dokumentasi foto'],
            ['cat' => 'humas', 'no' => 6, 'subgroup' => 'Pramuka Peduli & Tanggap Bencana', 'name' => 'Bakti Sosial & Santunan Masyarakat', 'points' => 50, 'eviden' => 'Laporan pembagian santunan/sembako dan daftar penerima'],
            ['cat' => 'humas', 'no' => 7, 'subgroup' => 'Pramuka Peduli & Tanggap Bencana', 'name' => 'Penggalangan Bumbung Kemanusiaan', 'points' => 100, 'eviden' => 'Catatan hasil pengumpulan donasi dan bukti serah terima'],
            ['cat' => 'humas', 'no' => 8, 'subgroup' => 'Aksi Bakti & Lingkungan', 'name' => 'Pelatihan untuk Relawan Pramuka', 'points' => 50, 'eviden' => 'Daftar hadir latihan relawan dan materi pertolongan pertama'],
            ['cat' => 'humas', 'no' => 9, 'subgroup' => 'Aksi Bakti & Lingkungan', 'name' => 'Perekrutan Anggota Relawan Baru', 'points' => 50, 'eviden' => 'Formulir pendaftaran relawan dan surat tugas'],
            ['cat' => 'humas', 'no' => 10, 'subgroup' => 'Aksi Bakti & Lingkungan', 'name' => 'Aksi Kebersihan Lingkungan & Tanam Pohon', 'points' => 100, 'eviden' => 'Proposal kerja bakti lingkungan, daftar hadir, dan foto'],
            ['cat' => 'humas', 'no' => 11, 'subgroup' => 'Aksi Bakti & Lingkungan', 'name' => 'Penyuluhan Bahaya Narkoba (P4GN)', 'points' => 100, 'eviden' => 'Laporan penyuluhan narkoba di sekolah dan materi sosialisasi'],
            ['cat' => 'humas', 'no' => 12, 'subgroup' => 'Publikasi Media & Publik', 'name' => 'Publikasi di Facebook atau TikTok', 'points' => 200, 'eviden' => 'Tautan akun media sosial resmi dan rekaman postingan'],
            ['cat' => 'humas', 'no' => 13, 'subgroup' => 'Publikasi Media & Publik', 'name' => 'Publikasi di Instagram Resmi Ranting', 'points' => 100, 'eviden' => 'Tautan profil Instagram dan bukti unggahan kegiatan berkala'],
            ['cat' => 'humas', 'no' => 14, 'subgroup' => 'Publikasi Media & Publik', 'name' => 'Kirim Berita ke Website Kwarcab Bogor', 'points' => 100, 'eviden' => 'Tautan tulisan berita ranting yang tayang di web Kwarcab'],
            ['cat' => 'humas', 'no' => 15, 'subgroup' => 'Publikasi Media & Publik', 'name' => 'Dokumentasi Foto & Video Kegiatan', 'points' => 100, 'eviden' => 'Koleksi album foto dan video kegiatan pramuka ranting'],
            ['cat' => 'humas', 'no' => 16, 'subgroup' => 'Publikasi Media & Publik', 'name' => 'Penyimpanan Berkas Digital (Google Drive)', 'points' => 100, 'eviden' => 'Tautan folder Google Drive arsip dokumentasi resmi'],
            ['cat' => 'humas', 'no' => 17, 'subgroup' => 'Publikasi Media & Publik', 'name' => 'Pemberitaan di Koran / Media Cetak', 'points' => 50, 'eviden' => 'Foto potongan koran yang memuat berita kegiatan ranting'],
            ['cat' => 'humas', 'no' => 18, 'subgroup' => 'Publikasi Media & Publik', 'name' => 'Pemberitaan di Media Berita Online', 'points' => 50, 'eviden' => 'Tautan berita kegiatan yang diterbitkan portal berita online'],
            ['cat' => 'humas', 'no' => 19, 'subgroup' => 'Publikasi Media & Publik', 'name' => 'Siaran di Radio atau TV Lokal', 'points' => 50, 'eviden' => 'Rekaman siaran atau surat keterangan liputan radio'],
            ['cat' => 'humas', 'no' => 20, 'subgroup' => 'Publikasi Media & Publik', 'name' => 'Pelatihan Menulis Berita & Dokumentasi', 'points' => 100, 'eviden' => 'Laporan bimbingan jurnalistik untuk anggota pramuka'],
            ['cat' => 'humas', 'no' => 21, 'subgroup' => 'Publikasi Media & Publik', 'name' => 'Tim Pengelola Media & Publikasi Ranting', 'points' => 100, 'eviden' => 'SK tim publikasi media ranting dan pembagian tugasnya'],

            // Bidang 4: Kegiatan Kepramukaan & Satuan Karya (22)
            ['cat' => 'kepramukaan', 'no' => 1, 'subgroup' => 'Perkemahan & Prestasi Golongan', 'name' => 'Penyelenggaraan Pesta Siaga Ranting', 'points' => 100, 'eviden' => 'Proposal, petunjuk teknis, foto anak-anak siaga, dan laporan'],
            ['cat' => 'kepramukaan', 'no' => 2, 'subgroup' => 'Perkemahan & Prestasi Golongan', 'name' => 'Penyelenggaraan Jambore Ranting (Penggalang)', 'points' => 100, 'eviden' => 'Proposal perkemahan, daftar sekolah peserta, dan foto kegiatan'],
            ['cat' => 'kepramukaan', 'no' => 3, 'subgroup' => 'Perkemahan & Prestasi Golongan', 'name' => 'Penyelenggaraan Raimuna Ranting (Penegak)', 'points' => 100, 'eviden' => 'Petunjuk pelaksanaan, daftar peserta sangga, dan foto'],
            ['cat' => 'kepramukaan', 'no' => 4, 'subgroup' => 'Perkemahan & Prestasi Golongan', 'name' => 'Perkemahan Bakti (Wirakarya Ranting)', 'points' => 100, 'eviden' => 'Laporan hasil bakti fisik di desa dan foto bersama warga'],
            ['cat' => 'kepramukaan', 'no' => 5, 'subgroup' => 'Perkemahan & Prestasi Golongan', 'name' => 'Lomba Tingkat Dua (LT II Penggalang)', 'points' => 100, 'eviden' => 'Daftar regu peserta, rekapitulasi juara, dan piagam'],
            ['cat' => 'kepramukaan', 'no' => 6, 'subgroup' => 'Perkemahan & Prestasi Golongan', 'name' => 'Pameran Karya Siaga (Bazar Siaga)', 'points' => 100, 'eviden' => 'Laporan pameran karya kerajinan tangan siaga dan foto stand'],
            ['cat' => 'kepramukaan', 'no' => 7, 'subgroup' => 'Perkemahan & Prestasi Golongan', 'name' => 'Kegiatan Gladi Tangguh Penegak', 'points' => 50, 'eviden' => 'Surat izin rute, materi ketahanan fisik, dan dokumentasi'],
            ['cat' => 'kepramukaan', 'no' => 8, 'subgroup' => 'Satuan Karya (Saka) & Garuda', 'name' => 'Kegiatan Satuan Karya Pramuka (Saka)', 'points' => 50, 'eviden' => 'Laporan latihan Saka Bhayangkara, Bakti Husada, atau Saka lain'],
            ['cat' => 'kepramukaan', 'no' => 9, 'subgroup' => 'Satuan Karya (Saka) & Garuda', 'name' => 'Kegiatan Inovasi Pramuka', 'points' => 50, 'eviden' => 'Laporan proyek pemanfaatan sampah atau karya digital pramuka'],
            ['cat' => 'kepramukaan', 'no' => 10, 'subgroup' => 'Satuan Karya (Saka) & Garuda', 'name' => 'Latihan Keterampilan Khas Budaya Bogor', 'points' => 50, 'eviden' => 'Laporan praktik kesenian lokal Sunda atau kerajinan khas'],
            ['cat' => 'kepramukaan', 'no' => 11, 'subgroup' => 'Perkemahan & Prestasi Golongan', 'name' => 'Lomba Ketangkasan Regu Pramuka', 'points' => 50, 'eviden' => 'Lembar penilaian lomba baris-berbaris atau pionering'],
            ['cat' => 'kepramukaan', 'no' => 12, 'subgroup' => 'Latihan Gabungan & Penjelajahan', 'name' => 'Latihan Gabungan Pramuka Siaga (Latgab S)', 'points' => 50, 'eviden' => 'Daftar gugus depan yang hadir dan foto bersama'],
            ['cat' => 'kepramukaan', 'no' => 13, 'subgroup' => 'Latihan Gabungan & Penjelajahan', 'name' => 'Latihan Gabungan Penggalang (Latgab G)', 'points' => 50, 'eviden' => 'Materi teknik kepramukaan yang dilatih dan foto latihan'],
            ['cat' => 'kepramukaan', 'no' => 14, 'subgroup' => 'Latihan Gabungan & Penjelajahan', 'name' => 'Latihan Gabungan Penegak (Latgab T)', 'points' => 50, 'eviden' => 'Presensi ambalan penegak yang hadir dan dokumentasi'],
            ['cat' => 'kepramukaan', 'no' => 15, 'subgroup' => 'Latihan Gabungan & Penjelajahan', 'name' => 'Kegiatan Pramuka Masuk Dusun (Saba Desa)', 'points' => 50, 'eviden' => 'Laporan kunjungan dan bakti anggota pramuka di kampung'],
            ['cat' => 'kepramukaan', 'no' => 16, 'subgroup' => 'Latihan Gabungan & Penjelajahan', 'name' => 'Kegiatan Latihan Penjelajahan Alam', 'points' => 50, 'eviden' => 'Peta pita perjalanan, lembar tugas pos, dan dokumentasi'],
            ['cat' => 'kepramukaan', 'no' => 17, 'subgroup' => 'Latihan Gabungan & Penjelajahan', 'name' => 'Kegiatan Pengembaraan Penegak / Pandega', 'points' => 50, 'eviden' => 'Surat izin perjalanan dari aparat setempat dan foto rute'],
            ['cat' => 'kepramukaan', 'no' => 18, 'subgroup' => 'Satuan Karya (Saka) & Garuda', 'name' => 'Ikut Kegiatan Tingkat Kwarcab Bogor', 'points' => 100, 'eviden' => 'Surat tugas kwarran dan sertifikat keikutsertaan kontingen'],
            ['cat' => 'kepramukaan', 'no' => 19, 'subgroup' => 'Satuan Karya (Saka) & Garuda', 'name' => 'Ikut Kegiatan Tingkat Daerah (Jawa Barat)', 'points' => 100, 'eviden' => 'Surat rekomendasi Kwarcab dan sertifikat kontingen'],
            ['cat' => 'kepramukaan', 'no' => 20, 'subgroup' => 'Satuan Karya (Saka) & Garuda', 'name' => 'Ikut Kegiatan Tingkat Nasional (Kwarnas)', 'points' => 100, 'eviden' => 'Piagam peserta Jambore Nasional atau Raimuna Nasional'],
            ['cat' => 'kepramukaan', 'no' => 21, 'subgroup' => 'Satuan Karya (Saka) & Garuda', 'name' => 'Ikut Kegiatan Bersama Instansi Pemerintah/TNI/Polri', 'points' => 50, 'eviden' => 'Surat undangan resmi dari instansi dan dokumentasi apel/kegiatan'],
            ['cat' => 'kepramukaan', 'no' => 22, 'subgroup' => 'Satuan Karya (Saka) & Garuda', 'name' => 'Pencapaian Anggota Pramuka Garuda', 'points' => 100, 'eviden' => 'SK pelantikan dan piagam Pramuka Garuda (Siaga/G/T/D)'],

            // Bidang 5: Pendidikan, Pelatihan & Penelitian (23)
            ['cat' => 'diklat', 'no' => 1, 'subgroup' => 'Kursus Pembina & Instruktur', 'name' => 'Kursus Pembina Mahir Tingkat Dasar (KMD)', 'points' => 100, 'eviden' => 'Laporan pelaksanaan KMD, daftar nama lulusan, dan fotokopi ijazah'],
            ['cat' => 'diklat', 'no' => 2, 'subgroup' => 'Kursus Pembina & Instruktur', 'name' => 'Kursus Pembina Mahir Tingkat Lanjutan (KML)', 'points' => 100, 'eviden' => 'Daftar pembina yang lulus KML dan salinan ijazah resmi'],
            ['cat' => 'diklat', 'no' => 3, 'subgroup' => 'Kursus Pembina & Instruktur', 'name' => 'Kursus Pamong Satuan Karya (Saka)', 'points' => 100, 'eviden' => 'Laporan kursus pamong saka dan piagam tanda lulus'],
            ['cat' => 'diklat', 'no' => 4, 'subgroup' => 'Kursus Pembina & Instruktur', 'name' => 'Kursus Instruktur Muda Pramuka', 'points' => 100, 'eviden' => 'Laporan diklat instruktur muda dan daftar peserta'],
            ['cat' => 'diklat', 'no' => 5, 'subgroup' => 'Kursus Pembina & Instruktur', 'name' => 'Kursus Keterampilan Praktis Kepramukaan', 'points' => 100, 'eviden' => 'Pelatihan tali-temali, pionering, kompas, dan sertifikat'],
            ['cat' => 'diklat', 'no' => 6, 'subgroup' => 'Kursus Pembina & Instruktur', 'name' => 'Pelatihan Administrasi Gugus Depan (Sisminsat)', 'points' => 100, 'eviden' => 'Laporan pelatihan pembina tentang pencatatan buku gudep'],
            ['cat' => 'diklat', 'no' => 7, 'subgroup' => 'Pelatihan Pemimpin Satuan (Dianpin)', 'name' => 'Pelatihan Pemimpin Barung Siaga (Dianpinbar)', 'points' => 100, 'eviden' => 'Jadwal acara, daftar anak-anak siaga, piagam, dan foto'],
            ['cat' => 'diklat', 'no' => 8, 'subgroup' => 'Pelatihan Pemimpin Satuan (Dianpin)', 'name' => 'Pelatihan Pemimpin Regu Penggalang (Dianpinru)', 'points' => 100, 'eviden' => 'Petunjuk acara, daftar pinru/wapinru, piagam, dan foto'],
            ['cat' => 'diklat', 'no' => 9, 'subgroup' => 'Pelatihan Pemimpin Satuan (Dianpin)', 'name' => 'Pelatihan Pemimpin Satuan Penegak (Dianpinsat)', 'points' => 100, 'eviden' => 'Laporan musyawarah sangga, daftar penegak, dan foto'],
            ['cat' => 'diklat', 'no' => 10, 'subgroup' => 'Pelatihan Pemimpin Satuan (Dianpin)', 'name' => 'Bimbingan Teknis Uji SKU dan Tanda Kecakapan Khusus', 'points' => 25, 'eviden' => 'Daftar hadir pembina yang ikut penjelasan uji kecakapan'],
            ['cat' => 'diklat', 'no' => 11, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Pertemuan Pembina Kepala Sekolah (Mabigus)', 'points' => 100, 'eviden' => 'Surat undangan kepala sekolah, materi pengenalan, dan foto'],
            ['cat' => 'diklat', 'no' => 12, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Pertemuan Pembina Pramuka (Karang Pamitran)', 'points' => 100, 'eviden' => 'Laporan pertemuan silaturahmi pembina gugus depan'],
            ['cat' => 'diklat', 'no' => 13, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Praktik Mengajar Pembina (Gelang Ajar)', 'points' => 100, 'eviden' => 'Catatan sesi praktik membina di lapangan dan dokumentasi'],
            ['cat' => 'diklat', 'no' => 14, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Penyegaran Tugas Pengurus Kwartir Ranting', 'points' => 100, 'eviden' => 'Rapat penjelasan pembagian tugas pengurus ranting'],
            ['cat' => 'diklat', 'no' => 15, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Seminar Pendidikan Kepramukaan', 'points' => 50, 'eviden' => 'Materi seminar, narasumber yang hadir, dan sertifikat'],
            ['cat' => 'diklat', 'no' => 16, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Kunjungan Bimbingan Syarat Kecakapan ke Gudep', 'points' => 100, 'eviden' => 'Lembar catatan pendampingan pembina di pangkalan sekolah'],
            ['cat' => 'diklat', 'no' => 17, 'subgroup' => 'Kursus Pembina & Instruktur', 'name' => 'Latihan Instruktur Satuan Karya (Saka)', 'points' => 50, 'eviden' => 'Laporan latihan instruktur bersama pamong saka'],
            ['cat' => 'diklat', 'no' => 18, 'subgroup' => 'Kursus Pembina & Instruktur', 'name' => 'Pendampingan Masa Praktik Pembina (Narakarya)', 'points' => 50, 'eviden' => 'Berkas laporan masa pengembangan narakarya pembina'],
            ['cat' => 'diklat', 'no' => 19, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Kegiatan Pendidikan Bela Negara Bersama TNI/Polri', 'points' => 50, 'eviden' => 'Laporan latihan baris-berbaris bersama Koramil atau Polsek'],
            ['cat' => 'diklat', 'no' => 20, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Ikut Pelatihan Tingkat Kwarcab Bogor', 'points' => 100, 'eviden' => 'Surat tugas kwarran dan piagam pelatihan cabang'],
            ['cat' => 'diklat', 'no' => 21, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Ikut Pelatihan Tingkat Kwarda Jawa Barat', 'points' => 100, 'eviden' => 'Surat rekomendasi cabang dan ijazah pelatihan daerah'],
            ['cat' => 'diklat', 'no' => 22, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Ikut Pelatihan Tingkat Kwarnas / Nasional', 'points' => 100, 'eviden' => 'Piagam atau ijazah kursus tingkat nasional'],
            ['cat' => 'diklat', 'no' => 23, 'subgroup' => 'Pertemuan Pembina & Jenjang Lanjutan', 'name' => 'Ikut Pelatihan Resmi dari Instansi Pemerintah', 'points' => 50, 'eviden' => 'Sertifikat pelatihan kebencanaan atau lingkungan dari dinas'],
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
            ['id' => 'kwarran.babakanmadang', 'name' => 'Kwarran Babakan Madang', 'district' => 'Babakan Madang', 'zone' => 'wilayah_1', 'zone_label' => 'Wilayah I (Cibinong Raya)'],
            ['id' => 'kwarran.bojonggede', 'name' => 'Kwarran Bojong Gede', 'district' => 'Bojong Gede', 'zone' => 'wilayah_1', 'zone_label' => 'Wilayah I (Cibinong Raya)'],
            ['id' => 'kwarran.caringin', 'name' => 'Kwarran Caringin', 'district' => 'Caringin', 'zone' => 'wilayah_2', 'zone_label' => 'Wilayah II (Ciawi & Puncak)'],
            ['id' => 'kwarran.cariu', 'name' => 'Kwarran Cariu', 'district' => 'Cariu', 'zone' => 'wilayah_3', 'zone_label' => 'Wilayah III (Cileungsi & Jonggol)'],
            ['id' => 'kwarran.ciampea', 'name' => 'Kwarran Ciampea', 'district' => 'Ciampea', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
            ['id' => 'kwarran.ciawi', 'name' => 'Kwarran Ciawi', 'district' => 'Ciawi', 'zone' => 'wilayah_2', 'zone_label' => 'Wilayah II (Ciawi & Puncak)'],
            ['id' => 'kwarran.cibinong', 'name' => 'Kwarran Cibinong', 'district' => 'Cibinong', 'zone' => 'wilayah_1', 'zone_label' => 'Wilayah I (Cibinong Raya)'],
            ['id' => 'kwarran.cibungbulang', 'name' => 'Kwarran Cibungbulang', 'district' => 'Cibungbulang', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
            ['id' => 'kwarran.cigombong', 'name' => 'Kwarran Cigombong', 'district' => 'Cigombong', 'zone' => 'wilayah_2', 'zone_label' => 'Wilayah II (Ciawi & Puncak)'],
            ['id' => 'kwarran.cigudeg', 'name' => 'Kwarran Cigudeg', 'district' => 'Cigudeg', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
            ['id' => 'kwarran.cijeruk', 'name' => 'Kwarran Cijeruk', 'district' => 'Cijeruk', 'zone' => 'wilayah_2', 'zone_label' => 'Wilayah II (Ciawi & Puncak)'],
            ['id' => 'kwarran.cileungsi', 'name' => 'Kwarran Cileungsi', 'district' => 'Cileungsi', 'zone' => 'wilayah_3', 'zone_label' => 'Wilayah III (Cileungsi & Jonggol)'],
            ['id' => 'kwarran.ciomas', 'name' => 'Kwarran Ciomas', 'district' => 'Ciomas', 'zone' => 'wilayah_5', 'zone_label' => 'Wilayah V (Parung & Utara)'],
            ['id' => 'kwarran.cisarua', 'name' => 'Kwarran Cisarua', 'district' => 'Cisarua', 'zone' => 'wilayah_2', 'zone_label' => 'Wilayah II (Ciawi & Puncak)'],
            ['id' => 'kwarran.ciseeng', 'name' => 'Kwarran Ciseeng', 'district' => 'Ciseeng', 'zone' => 'wilayah_5', 'zone_label' => 'Wilayah V (Parung & Utara)'],
            ['id' => 'kwarran.citeureup', 'name' => 'Kwarran Citeureup', 'district' => 'Citeureup', 'zone' => 'wilayah_1', 'zone_label' => 'Wilayah I (Cibinong Raya)'],
            ['id' => 'kwarran.dramaga', 'name' => 'Kwarran Dramaga', 'district' => 'Dramaga', 'zone' => 'wilayah_5', 'zone_label' => 'Wilayah V (Parung & Utara)'],
            ['id' => 'kwarran.gunungputri', 'name' => 'Kwarran Gunung Putri', 'district' => 'Gunung Putri', 'zone' => 'wilayah_3', 'zone_label' => 'Wilayah III (Cileungsi & Jonggol)'],
            ['id' => 'kwarran.gunungsindur', 'name' => 'Kwarran Gunung Sindur', 'district' => 'Gunung Sindur', 'zone' => 'wilayah_5', 'zone_label' => 'Wilayah V (Parung & Utara)'],
            ['id' => 'kwarran.jasinga', 'name' => 'Kwarran Jasinga', 'district' => 'Jasinga', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
            ['id' => 'kwarran.jonggol', 'name' => 'Kwarran Jonggol', 'district' => 'Jonggol', 'zone' => 'wilayah_3', 'zone_label' => 'Wilayah III (Cileungsi & Jonggol)'],
            ['id' => 'kwarran.kemang', 'name' => 'Kwarran Kemang', 'district' => 'Kemang', 'zone' => 'wilayah_5', 'zone_label' => 'Wilayah V (Parung & Utara)'],
            ['id' => 'kwarran.klapanunggal', 'name' => 'Kwarran Klapanunggal', 'district' => 'Klapanunggal', 'zone' => 'wilayah_3', 'zone_label' => 'Wilayah III (Cileungsi & Jonggol)'],
            ['id' => 'kwarran.leuwiliang', 'name' => 'Kwarran Leuwiliang', 'district' => 'Leuwiliang', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
            ['id' => 'kwarran.leuwisadeng', 'name' => 'Kwarran Leuwisadeng', 'district' => 'Leuwisadeng', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
            ['id' => 'kwarran.megamendung', 'name' => 'Kwarran Megamendung', 'district' => 'Megamendung', 'zone' => 'wilayah_2', 'zone_label' => 'Wilayah II (Ciawi & Puncak)'],
            ['id' => 'kwarran.nanggung', 'name' => 'Kwarran Nanggung', 'district' => 'Nanggung', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
            ['id' => 'kwarran.pamijahan', 'name' => 'Kwarran Pamijahan', 'district' => 'Pamijahan', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
            ['id' => 'kwarran.parung', 'name' => 'Kwarran Parung', 'district' => 'Parung', 'zone' => 'wilayah_5', 'zone_label' => 'Wilayah V (Parung & Utara)'],
            ['id' => 'kwarran.parungpanjang', 'name' => 'Kwarran Parung Panjang', 'district' => 'Parung Panjang', 'zone' => 'wilayah_5', 'zone_label' => 'Wilayah V (Parung & Utara)'],
            ['id' => 'kwarran.rancabungur', 'name' => 'Kwarran Rancabungur', 'district' => 'Rancabungur', 'zone' => 'wilayah_5', 'zone_label' => 'Wilayah V (Parung & Utara)'],
            ['id' => 'kwarran.rumpin', 'name' => 'Kwarran Rumpin', 'district' => 'Rumpin', 'zone' => 'wilayah_5', 'zone_label' => 'Wilayah V (Parung & Utara)'],
            ['id' => 'kwarran.sukajaya', 'name' => 'Kwarran Sukajaya', 'district' => 'Sukajaya', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
            ['id' => 'kwarran.sukamakmur', 'name' => 'Kwarran Sukamakmur', 'district' => 'Sukamakmur', 'zone' => 'wilayah_3', 'zone_label' => 'Wilayah III (Cileungsi & Jonggol)'],
            ['id' => 'kwarran.sukaraja', 'name' => 'Kwarran Sukaraja', 'district' => 'Sukaraja', 'zone' => 'wilayah_1', 'zone_label' => 'Wilayah I (Cibinong Raya)'],
            ['id' => 'kwarran.tajurhalang', 'name' => 'Kwarran Tajurhalang', 'district' => 'Tajurhalang', 'zone' => 'wilayah_5', 'zone_label' => 'Wilayah V (Parung & Utara)'],
            ['id' => 'kwarran.tamansari', 'name' => 'Kwarran Tamansari', 'district' => 'Tamansari', 'zone' => 'wilayah_2', 'zone_label' => 'Wilayah II (Ciawi & Puncak)'],
            ['id' => 'kwarran.tanjungsari', 'name' => 'Kwarran Tanjungsari', 'district' => 'Tanjungsari', 'zone' => 'wilayah_3', 'zone_label' => 'Wilayah III (Cileungsi & Jonggol)'],
            ['id' => 'kwarran.tenjo', 'name' => 'Kwarran Tenjo', 'district' => 'Tenjo', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
            ['id' => 'kwarran.tenjolaya', 'name' => 'Kwarran Tenjolaya', 'district' => 'Tenjolaya', 'zone' => 'wilayah_4', 'zone_label' => 'Wilayah IV (Leuwiliang & Barat)'],
        ];
    }

    public static function getCommittee(): array
    {
        return [
            [
                'id' => 'ketua',
                'name' => 'Dr. Agus Sarifudin, S.Pd, MM',
                'role' => 'Ketua Tim Penilai',
                'position' => 'Andalan Ex. Officio Kwarcab',
                'duty' => 'Memimpin jalannya penilaian, menyetujui standar pengujian, dan menetapkan hasil akhir Kwartir Ranting Tergiat.',
                'initials' => 'AS',
                'theme' => 'green',
                'badge' => 'Pimpinan Komisi',
                'avatar' => 'images/asesor_0.png',
                'scopes' => ['Validasi Akhir', 'Sidang Pleno Tergiat', 'Penetapan Nilai'],
                'bio' => 'Bertanggung jawab atas objektivitas, legitimasi sidang pleno verifikator, serta pengesahan peringkat kwartir ranting tergiat se-Kabupaten Bogor.',
            ],
            [
                'id' => 'sekretaris',
                'name' => 'Andriansyah, S.Pd',
                'role' => 'Sekretaris Tim Penilai',
                'position' => 'Sekretaris Komisi',
                'duty' => 'Mengelola berkas masuk, mengecek kelengkapan data ranting, dan menyusun rekapitulasi nilai.',
                'initials' => 'AN',
                'theme' => 'brown',
                'badge' => 'Tata Kelola Berkas',
                'avatar' => null,
                'scopes' => ['Registrasi Kwarran', 'Rekapitulasi Skor', 'Verifikasi Berkas'],
                'bio' => 'Mengkoordinasikan registrasi 40 kwartir ranting, pemantauan batas waktu berkas, dan penyusunan lembar rekapitulasi nilai akhir.',
            ],
            [
                'id' => 'instrumen',
                'name' => 'Zaenuddin, S.Pd.I',
                'role' => 'Anggota Tim Penilai',
                'position' => 'Bidang Instrumen & Data',
                'duty' => 'Memeriksa kejelasan indikator, menyelaraskan bobot penilaian, dan mengawasi data di sistem.',
                'initials' => 'ZN',
                'theme' => 'green',
                'badge' => 'Standar & Bobot',
                'avatar' => null,
                'scopes' => ['116 Indikator', 'Standar Bukti Fisik', 'Integritas Skor'],
                'bio' => 'Menelaah kesesuaian instrumen 116 butir indikator dengan bukti fisik dan memastikan konsistensi pembobotan pada sistem SAURAN.',
            ],
            [
                'id' => 'kinerja',
                'name' => 'Astuti Adawiyah, S.Pd',
                'role' => 'Anggota Tim Penilai',
                'position' => 'Bidang Kinerja Kwartir',
                'duty' => 'Menilai berkas bidang organisasi, administrasi kantor, sarana prasarana, dan laporan ranting.',
                'initials' => 'AA',
                'theme' => 'brown',
                'badge' => 'Bidang I & II',
                'avatar' => null,
                'scopes' => ['Bidang Organisasi (10%)', 'Keuangan & Sarana (10%)', 'Inventaris Ranting'],
                'bio' => 'Fokus pada validasi tata kelola SK kepengurusan, legalitas gudep, transparansi kas keuangan ranting, dan kelaikan kantor sekretariat.',
            ],
            [
                'id' => 'program',
                'name' => 'Hj. Neni Masithoh Nurbaeti, M.Pd',
                'role' => 'Anggota Tim Penilai',
                'position' => 'Bidang Akselerasi Program',
                'duty' => 'Menilai keaktifan kegiatan kepramukaan, kursus pembina, dan kerja sama kemasyarakatan.',
                'initials' => 'NM',
                'theme' => 'green',
                'badge' => 'Bidang III, IV & V',
                'avatar' => null,
                'scopes' => ['Humas & Abdimas (10%)', 'Kegiatan & Saka (15%)', 'Diklat & Litbang (15%)'],
                'bio' => 'Fokus pada penilaian kegiatan bakti Pramuka Peduli, capaian Pramuka Garuda, keaktifan Satuan Karya, dan jenjang kursus pembina mahir.',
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
                'a' => 'Cukup klik tombol "Masuk ke Sistem" yang ada di bagian atas halaman. Pilih peran "Pengurus Kwartir Ranting", pilih nama kecamatan Anda dari daftar 40 ranting, lalu masukkan PIN yang sudah diberikan oleh Kwarcab Bogor.',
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
