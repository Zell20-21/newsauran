<?php

namespace Database\Seeders;

use App\Models\Asesor;
use App\Models\Bidang;
use App\Models\Indikator;
use App\Models\Instansi;
use App\Models\Periode;
use App\Support\SauranData;
use App\Support\SauranFallbackData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SauranDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kwarranPassword = config('sauran.seed_credentials.kwarran_password') ?: Str::password(40);
        $asesorPassword = config('sauran.seed_credentials.asesor_password') ?: Str::password(40);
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
        $bidangDefinitions = collect(config('sauran.categories', []))
            ->mapWithKeys(fn (array $category): array => [
                $category['database_id'] => [
                    'code' => $category['code'],
                    'name' => $category['name'],
                    'weight' => $category['weight'],
                    'order' => $category['database_id'],
                ],
            ]);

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
                'st_pswd' => Hash::make($kwarranPassword),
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
                $payload = [
                    'name_instansi' => $k['name'],
                    'code_instansi' => $code,
                    'comt_instansi' => 'Kwartir Ranting '.$k['district'],
                    'cat_instansi' => 'KWARRAN',
                    'id_panduwil' => $panduwil,
                    'flag_del' => 0,
                ];
                if (! empty($kwarranPassword)) {
                    $payload['st_pswd'] = Hash::make($kwarranPassword);
                }
                $existing->update($payload);
            } else {
                $maxId = (int) Instansi::withoutGlobalScopes()->max('id_instansi');
                Instansi::withoutGlobalScopes()->create([
                    'id_instansi' => $maxId + 1,
                    'name_instansi' => $k['name'],
                    'code_instansi' => $code,
                    'comt_instansi' => 'Kwartir Ranting '.$k['district'],
                    'cat_instansi' => 'KWARRAN',
                    'id_panduwil' => $panduwil,
                    'addr_instansi' => 'Kantor Kwartir Ranting '.$k['district'].', Kabupaten Bogor',
                    'st_pswd' => Hash::make($kwarranPassword),
                    'status_aktif' => 'AKTIF',
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
            }
        }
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

        $asesorExists = DB::table('app_md_user')
            ->where('login_user', 'asesor_tergiat')
            ->exists();
        $asesorData = [
            'name_user' => 'Tim Penilai Kwarcab Tergiat',
            'gelar_dpn' => '',
            'gelar_blk' => '',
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
        ];

        if (! $asesorExists) {
            $asesorData['id_user'] = (int) DB::table('app_md_user')->max('id_user') + 1;
            $asesorData['pswd'] = Hash::make($asesorPassword);
        }

        DB::table('app_md_user')->updateOrInsert(
            ['login_user' => 'asesor_tergiat'],
            $asesorData,
        );

        SauranData::clearLandingCache();
    }
}
