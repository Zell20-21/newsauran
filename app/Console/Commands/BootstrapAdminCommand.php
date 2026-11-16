<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BootstrapAdminCommand extends Command
{
    protected $signature = 'sauran:bootstrap-admin
        {--username=adminkwarcab : Username login untuk akun Administrator}
        {--name=Admin Kwarcab Bogor : Nama tampilan akun Administrator}
        {--password= : Kata sandi baru (jika kosong akan membaca SAURAN_ADMIN_PASSWORD atau meminta input interaktif)}';

    protected $description = 'Buat atau perbarui akun Administrator Kwarcab secara aman untuk lingkungan produksi';

    public function handle(): int
    {
        $username = trim((string) $this->option('username'));
        $name = trim((string) $this->option('name'));
        $password = (string) ($this->option('password') ?: env('SAURAN_ADMIN_PASSWORD', ''));

        if ($username === '' || $name === '') {
            $this->error('Username dan nama administrator wajib diisi.');

            return self::FAILURE;
        }

        if ($password === '') {
            if (! $this->input->isInteractive()) {
                $this->error('Sertakan --password atau atur SAURAN_ADMIN_PASSWORD pada berkas .env.');

                return self::FAILURE;
            }

            $password = (string) $this->secret('Masukkan kata sandi Administrator (minimal 8 karakter)');
        }

        if (mb_strlen($password) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');

            return self::FAILURE;
        }

        $existing = DB::table('app_md_user')->where('login_user', $username)->first();
        $payload = [
            'name_user' => $name,
            'level_user' => 1,
            'id_instansi' => 1,
            'pswd' => Hash::make($password),
            'comt_user' => 'Akun Admin Kwarcab',
            'flag_del' => 0,
            'islogin' => 0,
        ];

        if ($existing !== null) {
            DB::table('app_md_user')->where('id_user', $existing->id_user)->update($payload);
            $this->info("Akun administrator '{$username}' berhasil diperbarui.");

            return self::SUCCESS;
        }

        $nextId = max(1, ((int) DB::table('app_md_user')->max('id_user')) + 1);
        DB::table('app_md_user')->insert(array_merge([
            'id_user' => $nextId,
            'login_user' => $username,
            'gelar_dpn' => '',
            'gelar_blk' => '',
            'id_company' => 1,
            'id_branch' => 1,
            'nip_user' => '-',
            'id_golongan' => 1,
            'telp_user' => '-',
            'email_user' => $username.'@kwarcabbogor.id',
            'id_jabatan' => 1,
            'id_bidang' => 1,
            'id_bidangsub' => 1,
            'filter1' => 'DB',
            'filter2' => 'SHOW',
            'filter3' => '',
        ], $payload));

        $this->info("Akun administrator '{$username}' berhasil dibuat.");

        return self::SUCCESS;
    }
}
