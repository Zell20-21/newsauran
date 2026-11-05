<?php

namespace Database\Seeders;

use App\Models\Asesor;
use App\Models\Bidang;
use App\Models\Indikator;
use App\Models\Instansi;
use App\Models\Periode;
use App\Support\SauranFallbackData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SauranDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Periode
        $periode = Periode::withoutGlobalScopes()->find(1);
        if ($periode) {
            $periode->update([
                'name_periode' => 'Evaluasi Kwartir Ranting Tergiat 2026',
                'th_periode' => 2026,
                'flag_del' => 0,
            ]);
        } else {
            Periode::withoutGlobalScopes()->create([
                'id_periode' => 1,
                'name_periode' => 'Evaluasi Kwartir Ranting Tergiat 2026',
                'th_periode' => 2026,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);
        }

        // 2. Bidang (5 Bidang)
        $bidangDefinitions = [
            1 => ['code' => 'ORGANISASI', 'name' => 'Bidang Organisasi', 'weight' => 10.00, 'order' => 1],
            2 => ['code' => 'KEU-ADM-SAR', 'name' => 'Bidang Keuangan, Administrasi, dan Sarana', 'weight' => 10.00, 'order' => 2],
            3 => ['code' => 'HUMAS-ABDIMAS', 'name' => 'Bidang Humas dan Abdi Masyarakat', 'weight' => 10.00, 'order' => 3],
            4 => ['code' => 'PRAMUKA', 'name' => 'Bidang Kepramukaan dan SAKA', 'weight' => 15.00, 'order' => 4],
            5 => ['code' => 'DIKLAT', 'name' => 'Bidang Pendidikan, Pelatihan Dan Penelitian', 'weight' => 15.00, 'order' => 5],
        ];

        foreach ($bidangDefinitions as $id => $b) {
            $bidang = Bidang::withoutGlobalScopes()->find($id);
            if ($bidang) {
                $bidang->update([
                    'name_bidang' => $b['name'],
                    'code_bidang' => $b['code'],
                    'bobot_bidang' => $b['weight'],
                    'order_bidang' => $b['order'],
                    'flag_del' => 0,
                ]);
            } else {
                Bidang::withoutGlobalScopes()->create([
                    'id_bidang' => $id,
                    'name_bidang' => $b['name'],
                    'code_bidang' => $b['code'],
                    'bobot_bidang' => $b['weight'],
                    'order_bidang' => $b['order'],
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
            }
        }

        // 3. Indikator (116 Butir)
        $indicators = SauranFallbackData::getIndicators();
        $catToBidangId = [
            'organisasi' => 1,
            'keuangan' => 2,
            'humas' => 3,
            'bidang_4' => 4,
            'bidang_5' => 5,
        ];

        foreach ($indicators as $ind) {
            $bidangId = $catToBidangId[$ind['cat']] ?? 1;
            $existing = Indikator::withoutGlobalScopes()
                ->where('id_bidang', $bidangId)
                ->where('order_indikator', $ind['no'])
                ->first();

            if ($existing) {
                $existing->update([
                    'name_indikator' => $ind['name'],
                    'note_indikator' => $ind['eviden'],
                    'bobot_indikator' => $ind['points'],
                    'flag_del' => 0,
                ]);
            } else {
                $maxId = (int) Indikator::withoutGlobalScopes()->max('id_indikator');
                Indikator::withoutGlobalScopes()->create([
                    'id_indikator' => $maxId + 1,
                    'id_bidang' => $bidangId,
                    'order_indikator' => $ind['no'],
                    'name_indikator' => $ind['name'],
                    'note_indikator' => $ind['eviden'],
                    'bobot_indikator' => $ind['points'],
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
            }
        }

        // 4. Instansi (Kwarcab + 40 Kwarran)
        $kwarcab = Instansi::withoutGlobalScopes()->find(1);
        if ($kwarcab) {
            $kwarcab->update([
                'name_instansi' => 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor',
                'cat_instansi' => 'KWARCAB',
                'flag_del' => 0,
            ]);
        } else {
            Instansi::withoutGlobalScopes()->create([
                'id_instansi' => 1,
                'name_instansi' => 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor',
                'comt_instansi' => 'Sekretariat Kwarcab Bogor',
                'cat_instansi' => 'KWARCAB',
                'id_panduwil' => 1,
                'code_instansi' => 'kwarcab_bogor',
                'st_pswd' => md5('kwarcab123'),
                'status_aktif' => 'AKTIF',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);
        }

        $kwarrans = SauranFallbackData::getKwarranList();
        $zoneToPanduwil = [
            'wilayah_1' => 1,
            'wilayah_2' => 2,
            'wilayah_3' => 3,
            'wilayah_4' => 4,
            'wilayah_5' => 5,
        ];

        foreach ($kwarrans as $k) {
            $rawId = $k['id'];
            $code = str_replace('kwarran.', 'kwarran_', $rawId);
            $panduwil = $zoneToPanduwil[$k['zone']] ?? 1;

            $existing = Instansi::withoutGlobalScopes()
                ->where('code_instansi', $code)
                ->first();

            if ($existing) {
                $existing->update([
                    'name_instansi' => $k['name'],
                    'comt_instansi' => 'Kwartir Ranting '.$k['district'],
                    'cat_instansi' => 'KWARRAN',
                    'id_panduwil' => $panduwil,
                    'flag_del' => 0,
                ]);
            } else {
                $maxId = (int) Instansi::withoutGlobalScopes()->max('id_instansi');
                Instansi::withoutGlobalScopes()->create([
                    'id_instansi' => $maxId + 1,
                    'name_instansi' => $k['name'],
                    'comt_instansi' => 'Kwartir Ranting '.$k['district'],
                    'cat_instansi' => 'KWARRAN',
                    'id_panduwil' => $panduwil,
                    'addr_instansi' => 'Kantor Kwartir Ranting '.$k['district'].', Kabupaten Bogor',
                    'st_pswd' => md5('123456'),
                    'status_aktif' => 'AKTIF',
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
            }
        }

        // 5. Asesor
        $committee = config('sauran.fallback_committee', []);
        foreach ($committee as $idx => $c) {
            $asesorId = $idx + 1;
            $existing = Asesor::withoutGlobalScopes()->find($asesorId);

            if ($existing) {
                $existing->update([
                    'name_asesor' => $c['name'],
                    'jab_asesor' => $c['position'] ?? $c['role'],
                    'note_asesor' => $c['bio'] ?? $c['duty'],
                    'flag_del' => 0,
                ]);
            } else {
                Asesor::withoutGlobalScopes()->create([
                    'id_asesor' => $asesorId,
                    'name_asesor' => $c['name'],
                    'jab_asesor' => $c['position'] ?? $c['role'],
                    'note_asesor' => $c['bio'] ?? $c['duty'],
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
            }
        }

        // 6. User Akun Penilai Demo
        DB::table('app_md_user')->updateOrInsert(
            ['login_user' => 'asesor_tergiat'],
            [
                'id_user' => 101,
                'name_user' => 'Tim Penilai Kwarcab Tergiat',
                'gelar_dpn' => '',
                'gelar_blk' => '',
                'pswd' => md5('asesor2026'),
                'level_user' => 2,
                'id_company' => 1,
                'id_branch' => 1,
                'nip_user' => '-',
                'id_golongan' => 1,
                'telp_user' => '021-8750000',
                'email_user' => 'asesor@kwarcabbogor.id',
                'id_jabatan' => 1,
                'id_instansi' => 1,
                'id_bidang' => 1,
                'id_bidangsub' => 1,
                'comt_user' => 'Akun Asesor Tergiat',
                'flag_del' => 0,
                'islogin' => 0,
            ]
        );
    }
}
