<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sauran:dev-account', function () {
    $kwarran = DB::table('app_md_instansi')
        ->where('code_instansi', 'kwarran_babakanmadang')
        ->first();

    if ($kwarran) {
        DB::table('app_md_instansi')
            ->where('id_instansi', $kwarran->id_instansi)
            ->update(['st_pswd' => Hash::make('123456')]);
    }

    $asesor = DB::table('app_md_user')
        ->where('login_user', 'asesor_tergiat')
        ->first();

    if ($asesor) {
        DB::table('app_md_user')
            ->where('id_user', $asesor->id_user)
            ->update([
                'pswd' => Hash::make('asesor2026'),
                'level_user' => 2,
                'flag_del' => 0,
            ]);
    } else {
        $maxUserId = (int) DB::table('app_md_user')->max('id_user');
        DB::table('app_md_user')->insert([
            'id_user' => max(1, $maxUserId + 1),
            'login_user' => 'asesor_tergiat',
            'name_user' => 'Tim Penilai Kwarcab Tergiat',
            'gelar_dpn' => '',
            'gelar_blk' => '',
            'level_user' => 2,
            'id_company' => 1,
            'id_branch' => 1,
            'nip_user' => '-',
            'id_golongan' => 1,
            'telp_user' => '021-8750000',
            'email_user' => 'asesor_tergiat@kwarcabbogor.id',
            'id_jabatan' => 1,
            'id_instansi' => 1,
            'id_bidang' => 1,
            'id_bidangsub' => 1,
            'comt_user' => 'Akun Asesor Tergiat (Testing)',
            'pswd' => Hash::make('asesor2026'),
            'flag_del' => 0,
            'islogin' => 0,
        ]);
    }

    $admin = DB::table('app_md_user')
        ->where('login_user', 'superadmin')
        ->first();

    if ($admin) {
        DB::table('app_md_user')
            ->where('id_user', $admin->id_user)
            ->update([
                'pswd' => Hash::make('admin2026'),
                'level_user' => 1,
                'flag_del' => 0,
            ]);
    } else {
        $maxUserId = (int) DB::table('app_md_user')->max('id_user');
        DB::table('app_md_user')->insert([
            'id_user' => max(2, $maxUserId + 1),
            'login_user' => 'superadmin',
            'name_user' => 'Super Administrator',
            'gelar_dpn' => '',
            'gelar_blk' => '',
            'level_user' => 1,
            'id_company' => 1,
            'id_branch' => 1,
            'nip_user' => '-',
            'id_golongan' => 1,
            'telp_user' => '021-8750000',
            'email_user' => 'superadmin@kwarcabbogor.id',
            'id_jabatan' => 1,
            'id_instansi' => 1,
            'id_bidang' => 1,
            'id_bidangsub' => 1,
            'comt_user' => 'Akun Super Admin (Testing)',
            'pswd' => Hash::make('admin2026'),
            'flag_del' => 0,
            'islogin' => 0,
        ]);
    }

    $this->info('Akun pengujian lokal berhasil disiapkan:');
    $this->line('  • Kwarran : Kwarran Babakan Madang (Wilayah I - Cibinong Raya) | PIN: 123456');
    $this->line('  • Asesor  : asesor_tergiat | Password: asesor2026');
    $this->line('  • Admin   : superadmin     | Password: admin2026');
})->purpose('Menyiapkan kredensial akun uji coba lokal tanpa mengubah akun ranting lainnya');
