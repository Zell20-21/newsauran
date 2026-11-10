<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Insert or update the 3 categories for Bidang 2 in app_md_bidang
        $bidang2List = [
            [
                'id_bidang' => 6,
                'name_bidang' => 'Verifikasi & Validasi Lapangan (Fisik & Sarpras)',
                'code_bidang' => 'VISITASI-SARPRAS',
                'bobot_bidang' => 15.00,
                'order_bidang' => 6,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 7,
                'name_bidang' => 'Uji Petik Aktivitas Gugus Depan Terakreditasi',
                'code_bidang' => 'UJI-PETIK-GUDEP',
                'bobot_bidang' => 15.00,
                'order_bidang' => 7,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_bidang' => 8,
                'name_bidang' => 'Inovasi Program & Dampak Pengabdian Masyarakat',
                'code_bidang' => 'INOVASI-PENGABDIAN',
                'bobot_bidang' => 10.00,
                'order_bidang' => 8,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
        ];

        foreach ($bidang2List as $b) {
            $existing = DB::table('app_md_bidang')->where('id_bidang', $b['id_bidang'])->first();
            if ($existing) {
                DB::table('app_md_bidang')->where('id_bidang', $b['id_bidang'])->update([
                    'name_bidang' => $b['name_bidang'],
                    'code_bidang' => $b['code_bidang'],
                    'bobot_bidang' => $b['bobot_bidang'],
                    'order_bidang' => $b['order_bidang'],
                    'flag_del' => 0,
                ]);
            } else {
                DB::table('app_md_bidang')->insert($b);
            }
        }

        // 2. Insert or update the 14 indicators for Bidang 2 in app_md_indikator
        $indicators = [
            // Bidang 6: VISITASI-SARPRAS (5 indikator, total points 100)
            [
                'id_bidang' => 6,
                'order_indikator' => 1,
                'name_indikator' => 'Kelaikan dan fungsi kantor sekretariat Kwartir Ranting serta papan nama resmi',
                'bobot_indikator' => 30.00,
                'note_indikator' => 'Pemeriksaan fisik kantor, ketersediaan ruang kerja, plang nama standar, dan kepemilikan/sewa resmi',
            ],
            [
                'id_bidang' => 6,
                'order_indikator' => 2,
                'name_indikator' => 'Inventaris sarana pendukung kegiatan kepramukaan dan gudang perlengkapan ranting',
                'bobot_indikator' => 30.00,
                'note_indikator' => 'Buku inventaris barang fisik, kelayakan tenda, bendera, alat perkemahan, dan ruang penyimpanan',
            ],
            [
                'id_bidang' => 6,
                'order_indikator' => 3,
                'name_indikator' => 'Ketersediaan ruang rapat dan sarana koordinasi berkala pengurus kwartir',
                'bobot_indikator' => 20.00,
                'note_indikator' => 'Fasilitas meja-kursi rapat, notulensi fisik, papan struktur organisasi terpasang, dan jadwal rapat',
            ],
            [
                'id_bidang' => 6,
                'order_indikator' => 4,
                'name_indikator' => 'Tata kelola arsip fisik dokumen legalitas organisasi dan buku administrasi kantor',
                'bobot_indikator' => 10.00,
                'note_indikator' => 'Kerapian lemari arsip surat masuk/keluar, buku kas fisik, SK kepengurusan, dan dokumen perizinan',
            ],
            [
                'id_bidang' => 6,
                'order_indikator' => 5,
                'name_indikator' => 'Sarana teknologi informasi dan perangkat komputer operasional kantor ranting',
                'bobot_indikator' => 10.00,
                'note_indikator' => 'Komputer/laptop operasional ranting, printer, akses internet aktif, dan pengelolaan email resmi',
            ],

            // Bidang 7: UJI-PETIK-GUDEP (5 indikator, total points 100)
            [
                'id_bidang' => 7,
                'order_indikator' => 1,
                'name_indikator' => 'Kesesuaian jadwal dan presensi latihan mingguan pangkalan gugus depan sampel',
                'bobot_indikator' => 30.00,
                'note_indikator' => 'Kunjungan verifikator pada latihan mingguan Siaga, Penggalang, dan Penegak di gudep sampel',
            ],
            [
                'id_bidang' => 7,
                'order_indikator' => 2,
                'name_indikator' => 'Pencapaian Syarat Kecakapan Umum (SKU) dan pelantikan Pramuka Garuda di pangkalan',
                'bobot_indikator' => 30.00,
                'note_indikator' => 'Buku uji SKU peserta didik, logbook pelantikan, dan data Pramuka Garuda binaan pangkalan',
            ],
            [
                'id_bidang' => 7,
                'order_indikator' => 3,
                'name_indikator' => 'Kepemilikan Surat Hak Latih (SHL) dan KTA Pembina Satuan aktif di gudep sampel',
                'bobot_indikator' => 20.00,
                'note_indikator' => 'Ijazah KMD/KML pembina satuan yang membina langsung, sertifikat pelatihan, dan kartu anggota aktif',
            ],
            [
                'id_bidang' => 7,
                'order_indikator' => 4,
                'name_indikator' => 'Keberfungsian dan dukungan Majelis Pembimbing Gugus Depan (Mabigus) pangkalan',
                'bobot_indikator' => 10.00,
                'note_indikator' => 'SK Mabigus, keterlibatan kepala sekolah/pimpinan pangkalan dalam pembiayaan dan sarana latihan',
            ],
            [
                'id_bidang' => 7,
                'order_indikator' => 5,
                'name_indikator' => 'Pelaksanaan Musyawarah Gugus Depan (Mugus) sesuai batas periode kepengurusan',
                'bobot_indikator' => 10.00,
                'note_indikator' => 'Berita acara Mugus terakhir, laporan pertanggungjawaban gudep, dan pembentukan regu/pasukan',
            ],

            // Bidang 8: INOVASI-PENGABDIAN (4 indikator, total points 100)
            [
                'id_bidang' => 8,
                'order_indikator' => 1,
                'name_indikator' => 'Program unggulan inovatif kwartir ranting yang memiliki kebaruan dan dampak luas',
                'bobot_indikator' => 35.00,
                'note_indikator' => 'Dokumentasi program inovasi ranting (digitalisasi, kewirausahaan, atau festival kepramukaan khas)',
            ],
            [
                'id_bidang' => 8,
                'order_indikator' => 2,
                'name_indikator' => 'Aksi nyata bakti sosial masyarakat, penanggulangan bencana, atau karya peduli lingkungan',
                'bobot_indikator' => 35.00,
                'note_indikator' => 'Laporan kegiatan bakti Pramuka Peduli, aksi penghijauan, bantuan bencana, atau donor darah',
            ],
            [
                'id_bidang' => 8,
                'order_indikator' => 3,
                'name_indikator' => 'Kolaborasi kemitraan strategis dengan instansi pemerintah atau swasta di tingkat kecamatan',
                'bobot_indikator' => 15.00,
                'note_indikator' => 'Surat kesepakatan kerjasama (MoU), keterlibatan Camat/Forkopimcam, dan mitra CSR lokal',
            ],
            [
                'id_bidang' => 8,
                'order_indikator' => 4,
                'name_indikator' => 'Publikasi media massa, dokumentasi kanal resmi, dan apresiasi positif dari warga masyarakat',
                'bobot_indikator' => 15.00,
                'note_indikator' => 'Kliping berita media cetak/online, keaktifan media sosial ranting, dan testimoni tertulis tokoh masyarakat',
            ],
        ];

        $maxId = (int) (DB::table('app_md_indikator')->max('id_indikator') ?? 118);

        foreach ($indicators as $ind) {
            $existing = DB::table('app_md_indikator')
                ->where('id_bidang', $ind['id_bidang'])
                ->where('order_indikator', $ind['order_indikator'])
                ->first();

            if ($existing) {
                DB::table('app_md_indikator')->where('id_indikator', $existing->id_indikator)->update([
                    'name_indikator' => $ind['name_indikator'],
                    'note_indikator' => $ind['note_indikator'],
                    'bobot_indikator' => $ind['bobot_indikator'],
                    'flag_del' => 0,
                ]);
            } else {
                $maxId++;
                DB::table('app_md_indikator')->insert([
                    'id_indikator' => $maxId,
                    'id_bidang' => $ind['id_bidang'],
                    'order_indikator' => $ind['order_indikator'],
                    'name_indikator' => $ind['name_indikator'],
                    'note_indikator' => $ind['note_indikator'],
                    'bobot_indikator' => $ind['bobot_indikator'],
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('app_md_indikator')->whereIn('id_bidang', [6, 7, 8])->update(['flag_del' => 1]);
        DB::table('app_md_bidang')->whereIn('id_bidang', [6, 7, 8])->update(['flag_del' => 1]);
    }
};
