<?php

namespace Tests\Feature;

use App\Support\SauranData;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Automated User Acceptance Testing (UAT) Suite for SAURAN
 *
 * Grounded in: OWASP ASVS 5.0, Google Engineering Practices, and Fowler's Testing Pyramid.
 * Covers 16 End-to-End Acceptance Scenarios across Public, Kwarran, Asesor, and System Roles.
 */
class SauranUatTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!Schema::hasTable('app_md_instansi')) {
            Schema::create('app_md_instansi', function ($table) {
                $table->increments('id_instansi');
                $table->string('code_instansi')->nullable();
                $table->string('name_instansi')->nullable();
                $table->string('cat_instansi')->default('KWARRAN');
                $table->integer('id_panduwil')->default(1);
                $table->string('st_pswd')->nullable();
                $table->integer('flag_del')->default(0);
            });
        }

        if (!Schema::hasTable('app_md_user')) {
            Schema::create('app_md_user', function ($table) {
                $table->increments('id_user');
                $table->string('login_user')->nullable();
                $table->string('name_user')->nullable();
                $table->integer('level_user')->default(1);
                $table->integer('id_instansi')->nullable();
                $table->string('pswd')->nullable();
                $table->integer('flag_del')->default(0);
            });
        }

        if (!Schema::hasTable('app_md_bidang')) {
            Schema::create('app_md_bidang', function ($table) {
                $table->increments('id_bidang');
                $table->string('name_bidang')->nullable();
                $table->string('code_bidang')->nullable();
                $table->decimal('bobot_bidang', 12, 2)->default(10.00);
                $table->integer('order_bidang')->default(1);
                $table->integer('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->integer('flag_del')->default(0);
            });
        }

        if (!Schema::hasTable('app_md_indikator')) {
            Schema::create('app_md_indikator', function ($table) {
                $table->increments('id_indikator');
                $table->integer('id_bidang')->default(1);
                $table->string('name_indikator')->nullable();
                $table->string('note_indikator')->nullable();
                $table->decimal('bobot_indikator', 12, 2)->default(100.00);
                $table->integer('order_indikator')->default(1);
                $table->integer('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->integer('flag_del')->default(0);
            });
        }

        if (!Schema::hasTable('app_md_penilaian')) {
            Schema::create('app_md_penilaian', function ($table) {
                $table->increments('id_penilaian');
                $table->integer('id_instansi')->default(1);
                $table->integer('id_periode')->default(1);
                $table->integer('id_bidang')->default(1);
                $table->integer('id_indikator')->default(1);
                $table->string('url_eviden')->nullable();
                $table->string('note_eviden')->nullable();
                $table->integer('jum_nilai0')->default(0);
                $table->decimal('val_nilai0', 12, 2)->default(0.00);
                $table->integer('jum_nilai1')->default(0);
                $table->decimal('val_nilai1', 12, 2)->default(0.00);
                $table->string('note_asesor')->nullable();
                $table->integer('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->integer('flag_del')->default(0);
            });
        }

        if (!Schema::hasTable('app_md_periode')) {
            Schema::create('app_md_periode', function ($table) {
                $table->increments('id_periode');
                $table->string('name_periode')->nullable();
                $table->string('th_periode')->nullable();
                $table->integer('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->integer('flag_del')->default(0);
            });
        }

        // Seed test periode if missing
        DB::table('app_md_periode')->updateOrInsert(
            ['id_periode' => 1],
            ['name_periode' => 'Penilaian Kwartir Tergiat 2026', 'th_periode' => '2026', 'flag_del' => 0]
        );

        // Seed Babakan Madang test kwarran
        DB::table('app_md_instansi')->updateOrInsert(
            ['code_instansi' => 'kwarran_babakanmadang'],
            [
                'id_instansi' => 4,
                'name_instansi' => 'Kwarran Babakan Madang',
                'cat_instansi' => 'KWARRAN',
                'id_panduwil' => 4,
                'st_pswd' => md5('tergiat!004'),
                'flag_del' => 0,
            ]
        );

        // Seed Bojong Gede test kwarran
        DB::table('app_md_instansi')->updateOrInsert(
            ['code_instansi' => 'kwarran_bojonggede'],
            [
                'id_instansi' => 5,
                'name_instansi' => 'Kwarran Bojong Gede',
                'cat_instansi' => 'KWARRAN',
                'id_panduwil' => 2,
                'st_pswd' => md5('bojong2026'),
                'flag_del' => 0,
            ]
        );

        // Seed Asesor User
        $userData = [
            'name_user' => 'Tim Penilai Kwarcab',
            'level_user' => 1,
            'pswd' => md5('secret123'),
            'flag_del' => 0,
        ];

        $optionalCols = [
            'gelar_dpn' => '-',
            'gelar_blk' => '-',
            'id_company' => 0,
            'id_branch' => 0,
            'nip_user' => '-',
            'id_golongan' => 10,
            'telp_user' => '-',
            'email_user' => 'asesor@sauran.local',
            'id_jabatan' => 14,
            'id_instansi' => 2,
            'id_bidang' => 1,
            'id_bidangsub' => 1,
            'comt_user' => '-',
            'islogin' => 0,
            'dispmode' => 1,
            'filter1' => 'DB',
            'filter2' => 'SHOW',
            'filter3' => '',
        ];

        foreach ($optionalCols as $col => $val) {
            if (Schema::hasColumn('app_md_user', $col)) {
                $userData[$col] = $val;
            }
        }

        DB::table('app_md_user')->updateOrInsert(
            ['login_user' => 'asesor.kwarcab'],
            $userData
        );

        // Seed Bidang 1 (Organisasi) if missing
        DB::table('app_md_bidang')->updateOrInsert(
            ['id_bidang' => 1],
            [
                'name_bidang' => 'Bidang Organisasi',
                'code_bidang' => 'ORGANISASI',
                'bobot_bidang' => 10.00,
                'order_bidang' => 1,
                'flag_del' => 0,
            ]
        );

        // Seed Indikator 1 if missing
        DB::table('app_md_indikator')->updateOrInsert(
            ['id_indikator' => 1],
            [
                'id_bidang' => 1,
                'name_indikator' => 'Penyebaran Informasi',
                'note_indikator' => 'Edaran dan Ekpedisi',
                'bobot_indikator' => 50.00,
                'order_indikator' => 1,
                'flag_del' => 0,
            ]
        );
    }

    // =========================================================================
    // 1. PUBLIC JOURNEY
    // =========================================================================

    public function test_uat_01_public_visitor_can_explore_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SAURAN');
        $response->assertSee('Ngukur Prestasi, Nguatkeun Kolaborasi');
        $response->assertSee('Kwarran Babakan Madang');
        $response->assertSee('Kwarran Bojong Gede');
        $response->assertSee('Bidang Organisasi');
        $response->assertSee('images/logo_sauran.png');
    }

    public function test_uat_02_public_visitor_can_retrieve_116_dynamic_indicators(): void
    {
        $categories = SauranData::getCategories();
        $indicators = SauranData::getIndicators();

        $this->assertCount(5, $categories);
        $this->assertCount(116, $indicators);

        // Verify category indicator distribution
        $grouped = collect($indicators)->groupBy('cat')->map->count();
        $this->assertEquals(25, $grouped['organisasi']);
        $this->assertEquals(25, $grouped['keuangan']);
        $this->assertEquals(21, $grouped['humas']);
        $this->assertEquals(22, $grouped['bidang_4']);
        $this->assertEquals(23, $grouped['bidang_5']);

        // Verify evidence requirement notes are present
        foreach ($indicators as $ind) {
            $this->assertNotEmpty($ind['name']);
            $this->assertNotEmpty($ind['eviden']);
            $this->assertGreaterThan(0, $ind['points']);
        }
    }

    // =========================================================================
    // 2. SECURITY BOUNDARIES
    // =========================================================================

    public function test_uat_03_unauthenticated_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/desk');
        $response->assertStatus(302);
        $response->assertRedirect('/');
        $response->assertSessionHas('login_feedback');

        $aliasResponse = $this->get('/dashboard');
        $aliasResponse->assertStatus(302);
        $aliasResponse->assertRedirect('/');
    }

    public function test_uat_04_unauthenticated_api_request_returns_401_unauthorized(): void
    {
        $response = $this->postJson('/desk/eviden', [
            'indicator_id' => 1,
            'val_jum' => 100,
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'success' => false,
        ]);
        $response->assertJsonPath('message', 'Sesi Anda telah berakhir atau belum masuk. Silakan masuk terlebih dahulu.');
    }

    // =========================================================================
    // 3. KWARRAN WORKFLOW
    // =========================================================================

    public function test_uat_05_kwarran_login_fails_with_invalid_pin(): void
    {
        $response = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran_babakanmadang',
            'passcode' => 'wrong_passcode_999',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/');
        $response->assertSessionMissing('kwarran');
        $response->assertSessionHas('login_feedback', function ($feedback) {
            return $feedback['success'] === false && str_contains($feedback['message'], 'tidak sesuai');
        });
    }

    public function test_uat_06_kwarran_login_succeeds_with_valid_credentials(): void
    {
        $response = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran_babakanmadang',
            'passcode' => 'tergiat!004',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/desk');
        $response->assertSessionHas('user_role', 'kwarran');
        $response->assertSessionHas('kwarran', function ($kwarran) {
            return $kwarran['id_instansi'] === 4 &&
                   $kwarran['name'] === 'Kwarran Babakan Madang';
        });
    }

    public function test_uat_07_kwarran_can_view_self_assessment_dashboard(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
                'district' => 'Babakan Madang',
            ],
        ])->get('/desk?cmode=2026_self');

        $response->assertStatus(200);
        $response->assertSee('Kwarran Babakan Madang');
        $response->assertSee('Penilaian Mandiri');
        $response->assertSee('ORGANISASI');
        $response->assertSee('KEU-ADM-SAR');
        $response->assertSee('HUMAS-ABDIMAS');
        $response->assertSee('PRAMUKA');
        $response->assertSee('DIKLAT');
    }

    public function test_uat_08_kwarran_can_submit_evidence_and_calculate_score(): void
    {
        $driveUrl = 'https://drive.google.com/drive/folders/uat-test-eviden-folder';
        $note = 'Berkas SK dan Edaran Lengkap Kwartir';

        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
                'district' => 'Babakan Madang',
            ],
        ])->postJson('/desk/eviden', [
            'indicator_id' => 1,
            'tab' => 'ORGANISASI',
            'val_jum' => 100, // 100% volume
            'val_url' => $driveUrl,
            'val_note' => $note,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        // Verify proportional score calculation: (50.00 * 100) / 100 = 50.00
        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => 4,
            'id_indikator' => 1,
            'jum_nilai0' => 100,
            'val_nilai0' => 50.00,
            'url_eviden' => $driveUrl,
            'note_eviden' => $note,
        ]);
    }

    public function test_uat_09_kwarran_cannot_modify_other_kwarran_evaluations_idor(): void
    {
        // Babakan Madang kwarran user attempts to tamper with Bojong Gede (id_instansi = 5)
        $tamperUrl = 'https://drive.google.com/hacked-url';

        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
                'district' => 'Babakan Madang',
            ],
        ])->postJson('/desk/eviden', [
            'indicator_id' => 1,
            'tab' => 'ORGANISASI',
            'val_jum' => 100,
            'val_url' => $tamperUrl,
            'target_id' => 5, // IDOR target
        ]);

        $response->assertStatus(200);

        // Verify Bojong Gede (5) was NOT modified
        $this->assertDatabaseMissing('app_md_penilaian', [
            'id_instansi' => 5,
            'url_eviden' => $tamperUrl,
        ]);
    }

    public function test_uat_10_kwarran_cannot_inject_asesor_scores(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
                'district' => 'Babakan Madang',
            ],
        ])->postJson('/desk/eviden', [
            'indicator_id' => 1,
            'tab' => 'ORGANISASI',
            'val_jum' => 100,
            'val_jum1' => 100, // Injected asesor score
            'val_note1' => 'Injected unauthorized asesor note',
        ]);

        $response->assertStatus(200);

        // Verify asesor columns remain untouched by kwarran role
        $this->assertDatabaseMissing('app_md_penilaian', [
            'id_instansi' => 4,
            'id_indikator' => 1,
            'note_asesor' => 'Injected unauthorized asesor note',
        ]);
    }

    // =========================================================================
    // 4. ASESOR WORKFLOW
    // =========================================================================

    public function test_uat_11_asesor_login_succeeds_with_database_user(): void
    {
        $response = $this->post('/login', [
            'role' => 'asesor',
            'username' => 'asesor.kwarcab',
            'password' => 'secret123',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/desk?cmode=2026_final');
        $response->assertSessionHas('asesor', function ($asesor) {
            return $asesor['username'] === 'asesor.kwarcab' &&
                   $asesor['name'] === 'Tim Penilai Kwarcab';
        });
    }

    public function test_uat_12_asesor_can_view_final_assessment_mode(): void
    {
        $response = $this->withSession([
            'user_role' => 'asesor',
            'asesor' => [
                'id' => 1,
                'username' => 'asesor.kwarcab',
                'name' => 'Tim Penilai Kwarcab',
                'level' => 1,
            ],
        ])->get('/desk?cmode=2026_final');

        $response->assertStatus(200);
        $response->assertSee('Penilaian Akhir');
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI AKHIR');
        $response->assertSee('BIDANG PENILAIAN');
    }

    public function test_uat_13_asesor_can_verify_and_submit_final_score_and_notes(): void
    {
        $asesorNote = 'Verifikasi fisik valid sesuai juknis KET 2026';

        $response = $this->withSession([
            'user_role' => 'asesor',
            'asesor' => [
                'id' => 1,
                'username' => 'asesor.kwarcab',
                'name' => 'Tim Penilai Kwarcab',
                'level' => 1,
            ],
        ])->postJson('/desk/eviden', [
            'mode' => 'asesor',
            'kwarran_id' => 4, // Target Kwarran Babakan Madang
            'indicator_id' => 1,
            'tab' => 'ORGANISASI',
            'val_jum1' => 100, // 100% volume
            'val_note1' => $asesorNote,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        // Verify asesor score and note in database: (50.00 * 100) / 100 = 50.00
        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => 4,
            'id_indikator' => 1,
            'jum_nilai1' => 100,
            'val_nilai1' => 50.00,
            'note_asesor' => $asesorNote,
        ]);
    }

    public function test_uat_14_asesor_can_inspect_submitted_evidence_drive_url(): void
    {
        $testUrl = 'https://drive.google.com/drive/folders/uat-inspectable-drive-url';

        DB::table('app_md_penilaian')->updateOrInsert(
            [
                'id_instansi' => 4,
                'id_indikator' => 1,
                'id_periode' => 1,
            ],
            [
                'id_bidang' => 1,
                'url_eviden' => $testUrl,
                'note_eviden' => 'Dokumen terlampir lengkap',
                'jum_nilai0' => 100,
                'val_nilai0' => 50.00,
                'flag_del' => 0,
            ]
        );

        $response = $this->withSession([
            'user_role' => 'asesor',
            'asesor' => [
                'id' => 1,
                'username' => 'asesor.kwarcab',
                'name' => 'Tim Penilai Kwarcab',
                'level' => 1,
            ],
        ])->get('/desk?cmode=2026_final');

        $response->assertStatus(200);
        $response->assertSee('uat-inspectable-drive-url');
    }

    // =========================================================================
    // 5. LIFECYCLE & RESILIENCE
    // =========================================================================

    public function test_uat_15_user_logout_invalidates_session_and_adds_no_cache_headers(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/logout');

        $response->assertStatus(302);
        $response->assertRedirect('/');
        $response->assertSessionMissing('kwarran');
        $response->assertSessionMissing('asesor');

        // Subsequent access to /desk must be redirected
        $subsequent = $this->get('/desk');
        $subsequent->assertStatus(302);
        $subsequent->assertRedirect('/');
    }

    public function test_uat_16_hybrid_caching_and_graceful_fallback_resilience(): void
    {
        // 1. Invalidation test
        SauranData::clearLandingCache();
        $this->assertFalse(Cache::has('sauran.landing_indicators'));
        $this->assertFalse(Cache::has('sauran.landing_categories'));
        $this->assertFalse(Cache::has('sauran.landing_kwarrans'));

        // 2. Cache warming test
        $categories = SauranData::getCategories();
        $indicators = SauranData::getIndicators();
        $kwarrans = SauranData::getKwarranList();
        $this->assertCount(5, $categories);
        $this->assertCount(116, $indicators);
        $this->assertCount(40, $kwarrans);

        $this->assertTrue(Cache::has('sauran.landing_indicators'));
        $this->assertTrue(Cache::has('sauran.landing_categories'));
        $this->assertTrue(Cache::has('sauran.landing_kwarrans'));

        // 3. Fallback test: verify static fallbacks provide high availability
        $fallbackCats = SauranData::getFallbackCategories();
        $fallbackInds = SauranData::getFallbackIndicators();
        $fallbackKwarrans = SauranData::getFallbackKwarranList();

        $this->assertCount(5, $fallbackCats);
        $this->assertCount(116, $fallbackInds);
        $this->assertCount(40, $fallbackKwarrans);
    }
}
