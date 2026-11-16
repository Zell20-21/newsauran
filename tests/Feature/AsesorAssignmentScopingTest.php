<?php

namespace Tests\Feature;

use Database\Seeders\SauranDatabaseSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AsesorAssignmentScopingTest extends TestCase
{
    public function test_adminkwarcab_can_login_with_updated_credentials(): void
    {
        $response = $this->post(route('login'), [
            'role' => 'admin',
            'username' => 'adminkwarcab',
            'password' => $this->adminPasscode(),
        ]);

        $response->assertRedirect(route('admin'));
        $response->assertSessionHas('user_role', 'admin');
        $response->assertSessionHas('admin', fn (array $admin): bool => ($admin['username'] ?? null) === 'adminkwarcab');
    }

    public function test_legacy_staff_level_2_and_3_non_kwarran_accounts_authenticate_as_admin(): void
    {
        DB::table('app_md_user')->insert([
            'id_user' => 991,
            'name_user' => 'Legacy Admin Dua',
            'gelar_dpn' => '',
            'gelar_blk' => '',
            'login_user' => 'legacy.admin2',
            'pswd' => md5('secret123'),
            'level_user' => 2,
            'id_company' => 1,
            'id_branch' => 1,
            'nip_user' => '-',
            'id_golongan' => 1,
            'telp_user' => '-',
            'email_user' => 'legacy2@example.test',
            'id_jabatan' => 1,
            'id_instansi' => 1,
            'id_bidang' => 1,
            'id_bidangsub' => 1,
            'comt_user' => 'Legacy level 2 admin',
            'flag_del' => 0,
            'islogin' => 0,
        ]);

        $res = $this->post(route('login'), [
            'role' => 'asesor',
            'username' => 'legacy.admin2',
            'password' => 'secret123',
        ]);
        $res->assertRedirect(route('admin'));
        $res->assertSessionHas('user_role', 'admin');

        DB::table('app_md_user')->insert([
            'id_user' => 992,
            'name_user' => 'Legacy Admin Tiga',
            'gelar_dpn' => '',
            'gelar_blk' => '',
            'login_user' => 'legacy.admin3',
            'pswd' => Hash::make('secret321'),
            'level_user' => 3,
            'id_company' => 1,
            'id_branch' => 1,
            'nip_user' => '-',
            'id_golongan' => 1,
            'telp_user' => '-',
            'email_user' => 'legacy3@example.test',
            'id_jabatan' => 1,
            'id_instansi' => 1,
            'id_bidang' => 1,
            'id_bidangsub' => 1,
            'comt_user' => 'Legacy level 3 admin',
            'flag_del' => 0,
            'islogin' => 0,
        ]);

        $res3 = $this->post(route('login'), [
            'role' => 'asesor',
            'username' => 'legacy.admin3',
            'password' => 'secret321',
        ]);
        $res3->assertRedirect(route('admin'));
        $res3->assertSessionHas('user_role', 'admin');
    }

    public function test_scoped_asesor_sees_only_assigned_kwarrans_on_desk_and_no_wilayah_filter(): void
    {
        $loginRes = $this->post(route('login'), [
            'role' => 'asesor',
            'username' => 'sauran.asesor1',
            'password' => $this->asesorPasscode(),
        ]);

        $loginRes->assertRedirect(route('desk'));
        $loginRes->assertSessionHas('user_role', 'asesor');

        $deskRes = $this->get('/desk');
        $deskRes->assertStatus(200);
        $html = $deskRes->getContent();
        $this->assertIsString($html);

        $matched = preg_match("/window\.sauranDashboardConfig\s*=\s*JSON\.parse\('([^']+)'\)/", $html, $captures);
        $this->assertSame(1, $matched);
        $configJson = json_decode('"'.$captures[1].'"', true);
        $config = json_decode((string) $configJson, true);
        $this->assertIsArray($config);
        $this->assertTrue($config['isScopedAsesor'] ?? false);

        $kwarranNames = array_column($config['kwarrans'] ?? [], 'name');
        $this->assertCount(4, $kwarranNames);
        $this->assertContains('Kwarran Babakan Madang', $kwarranNames);
        $this->assertNotContains('Kwarran Cibinong', $kwarranNames);

        $deskRes->assertDontSee('Ganti Ranting Penilaian (40)');
        $deskRes->assertDontSee('Beralih ke salah satu dari 40 Kwartir Ranting');
    }

    public function test_scoped_asesor_cannot_view_or_score_out_of_scope_kwarran(): void
    {
        $asesor1 = DB::table('app_md_user')->where('login_user', 'sauran.asesor1')->firstOrFail();
        $inScopeId = $this->kwarranId('kwarran_babakanmadang');
        $outOfScopeId = $this->kwarranId('kwarran_cibinong');

        $session = [
            'user_role' => 'asesor',
            'asesor' => [
                'id' => (int) $asesor1->id_user,
                'username' => (string) $asesor1->login_user,
                'name' => (string) $asesor1->name_user,
                'level' => (int) $asesor1->level_user,
            ],
        ];

        $this->withSession($session)
            ->get('/desk?kwarran=kwarran_cibinong')
            ->assertStatus(403);

        $forbiddenSave = $this->withSession($session)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'kwarran_id' => $outOfScopeId,
            'mode' => 'asesor',
            'val_jum1' => 44,
            'val_note1' => 'Percobaan lintas wilayah',
        ]);

        $forbiddenSave->assertStatus(403);
        $this->assertDatabaseMissing('app_md_penilaian', [
            'id_instansi' => $outOfScopeId,
            'note_asesor' => 'Percobaan lintas wilayah',
        ]);

        $allowedSave = $this->withSession($session)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'kwarran_id' => $inScopeId,
            'mode' => 'asesor',
            'val_jum1' => 46,
            'val_note1' => 'Terverifikasi sesuai wilayah tugas',
        ]);

        $allowedSave->assertOk()->assertJson(['success' => true]);
    }

    public function test_admin_updating_penugasan_asesor_syncs_user_filter3(): void
    {
        $session = $this->adminSession();
        $asesor1 = DB::table('app_md_user')->where('login_user', 'sauran.asesor1')->firstOrFail();
        $cibinongId = $this->kwarranId('kwarran_cibinong');
        $ciawiId = $this->kwarranId('kwarran_ciawi');

        $res = $this->withSession($session)->putJson('/admin/master-data/penugasan-asesor/1', [
            'name_tim' => 'Asesor #1',
            'wilayah_tugas' => 'Wilayah Penugasan I',
            'kwarrans' => 'KWARRAN CIBINONG, CIAWI',
            'order_penugasan' => 1,
            'id_asesor_user' => (int) $asesor1->id_user,
        ]);

        $res->assertOk()->assertJson(['success' => true]);

        $expectedIds = [$ciawiId, $cibinongId];
        sort($expectedIds);

        $updatedFilter3 = DB::table('app_md_user')
            ->where('id_user', $asesor1->id_user)
            ->value('filter3');

        $this->assertSame(implode(',', $expectedIds), $updatedFilter3);
    }

    public function test_admin_can_manage_accounts_and_sync_kwarran_pin(): void
    {
        $session = $this->adminSession();
        $babakanId = $this->kwarranId('kwarran_babakanmadang');
        $bojongId = $this->kwarranId('kwarran_bojonggede');

        $createRes = $this->withSession($session)->postJson('/admin/master-data/users', [
            'name_user' => 'Asesor Baru XI',
            'login_user' => 'sauran.asesor11',
            'role_type' => 'asesor',
            'password' => 'Rahasia!2026',
            'assigned_instansi_ids' => [$babakanId, $bojongId],
        ]);

        $createRes->assertStatus(201)->assertJson(['success' => true]);
        $createdId = $createRes->json('data.id');
        $this->assertArrayNotHasKey('pswd', $createRes->json('data'));

        $this->withSession([])->post(route('login'), [
            'role' => 'asesor',
            'username' => 'sauran.asesor11',
            'password' => 'Rahasia!2026',
        ])->assertRedirect(route('desk'));

        $kwarranUser = DB::table('app_md_user')->where('id_instansi', $babakanId)->firstOrFail();
        $resetPinRes = $this->withSession($session)->putJson("/admin/master-data/users/{$kwarranUser->id_user}", [
            'name_user' => $kwarranUser->name_user,
            'login_user' => $kwarranUser->login_user,
            'role_type' => 'kwarran',
            'password' => '654321',
        ]);
        $resetPinRes->assertOk()->assertJson(['success' => true]);

        $this->withSession([])->post(route('login'), [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran_babakanmadang',
            'passcode' => '654321',
        ])->assertRedirect(route('desk'));

        $selfDelete = $this->withSession($session)->deleteJson('/admin/master-data/users/'.$session['admin']['id']);
        $selfDelete->assertStatus(422);

        $this->withSession($session)->deleteJson("/admin/master-data/users/{$createdId}")->assertOk();
    }

    public function test_admin_master_data_renders_asesor_link_and_akun_tab(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/master_data');

        $response->assertStatus(200);
        $response->assertSee('AKUN');
        $response->assertSee('Akun Login Asesor');
        $response->assertSee('sauran.asesor1');
        $response->assertSee('adminkwarcab');
        $response->assertDontSee('<main class="flex-grow max-w-[1520px] mx-auto w-full px-3 sm:px-6 lg:px-8 py-4 sm:py-5 relative z-10 space-y-4">', false);

        $html = $response->getContent();
        $this->assertIsString($html);
        $matched = preg_match("/window\.adminPortalConfig\s*=\s*JSON\.parse\('([^']+)'\)/", $html, $captures);
        $this->assertSame(1, $matched);
        $configJson = json_decode('"'.$captures[1].'"', true);
        $config = json_decode((string) $configJson, true);
        $indikators = $config['masterData']['indikators'] ?? [];
        $ids = array_column($indikators, 'id');
        $this->assertCount(165, $indikators);
        $this->assertCount(165, array_unique($ids));
    }

    public function test_production_seeder_secret_resolver_never_uses_weak_defaults(): void
    {
        $prodPin = SauranDatabaseSeeder::resolveInitialSecret(null, true, true);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $prodPin);

        $prodAsesor = SauranDatabaseSeeder::resolveInitialSecret(null, true, false);
        $this->assertNotSame('asesor2026', $prodAsesor);
        $this->assertGreaterThanOrEqual(12, strlen($prodAsesor));

        $explicit = SauranDatabaseSeeder::resolveInitialSecret('Custom!2026', true, false);
        $this->assertSame('Custom!2026', $explicit);
    }

    public function test_seeder_preserves_legacy_kwarcab_and_dot_kwarran_accounts_without_duplication(): void
    {
        DB::table('app_md_instansi')->where('id_instansi', 1)->update([
            'name_instansi' => 'MABICAB KABUPATEN BOGOR',
            'code_instansi' => 'mabicab_bogor',
            'cat_instansi' => 'KWARCAB',
        ]);

        $babakanInstId = $this->kwarranId('kwarran_babakanmadang');
        DB::table('app_md_user')->where('login_user', 'kwarran_babakanmadang')->update([
            'login_user' => 'kwarran.babakanmadang',
        ]);

        $this->seed(SauranDatabaseSeeder::class);

        $this->assertDatabaseHas('app_md_instansi', [
            'id_instansi' => 1,
            'code_instansi' => 'mabicab_bogor',
        ]);
        $this->assertSame(
            1,
            DB::table('app_md_user')->where('id_instansi', $babakanInstId)->where('flag_del', 0)->count(),
        );
    }
}
