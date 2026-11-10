<?php

namespace Tests;

use Database\Seeders\SauranDatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected $seeder = SauranDatabaseSeeder::class;

    /** @return array<string, mixed> */
    protected function kwarranSession(string $code = 'kwarran_babakanmadang'): array
    {
        $query = DB::table('app_md_instansi')
            ->where('code_instansi', $code)
            ->first();

        if ($query === null) {
            throw new \RuntimeException('Kode instansi tersedia: '.DB::table('app_md_instansi')->pluck('code_instansi')->implode(', '));
        }

        $kwarran = $query;

        return [
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => str_replace('kwarran_', 'kwarran.', $kwarran->code_instansi),
                'id_instansi' => (int) $kwarran->id_instansi,
                'code' => $kwarran->code_instansi,
                'name' => $kwarran->name_instansi,
            ],
        ];
    }

    protected function kwarranPasscode(): string
    {
        return (string) (config('sauran.seed_credentials.kwarran_password') ?: 'kwarran_test_pass');
    }

    protected function asesorPasscode(): string
    {
        return (string) (config('sauran.seed_credentials.asesor_password') ?: 'asesor_test_pass');
    }

    protected function adminPasscode(): string
    {
        return (string) (config('sauran.seed_credentials.admin_password') ?: 'admin_test_pass');
    }

    /** @return array<string, mixed> */
    protected function asesorSession(): array
    {
        $asesor = DB::table('app_md_user')
            ->where('login_user', 'asesor_tergiat')
            ->firstOrFail();

        return [
            'user_role' => 'asesor',
            'asesor' => [
                'id' => (int) $asesor->id_user,
                'username' => $asesor->login_user,
                'name' => $asesor->name_user,
                'level' => (int) $asesor->level_user,
            ],
        ];
    }

    /** @return array<string, mixed> */
    protected function adminSession(): array
    {
        $admin = DB::table('app_md_user')
            ->where('level_user', 1)
            ->first();

        if ($admin === null) {
            return [
                'user_role' => 'admin',
                'admin' => [
                    'id' => 1,
                    'username' => 'superadmin',
                    'name' => 'Kak H. Supriyadi',
                    'level' => 1,
                ],
            ];
        }

        return [
            'user_role' => 'admin',
            'admin' => [
                'id' => (int) $admin->id_user,
                'username' => (string) $admin->login_user,
                'name' => (string) $admin->name_user,
                'level' => (int) $admin->level_user,
            ],
        ];
    }

    protected function kwarranId(string $code = 'kwarran_babakanmadang'): int
    {
        $id = DB::table('app_md_instansi')
            ->where('code_instansi', $code)
            ->value('id_instansi');

        if ($id === null) {
            throw new \RuntimeException("Instansi {$code} tidak tersedia.");
        }

        return (int) $id;
    }
}
