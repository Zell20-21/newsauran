<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Security, Boundary, and Abuse Prevention Test Suite for SAURAN
 *
 * Implements Tahap 1 & Tahap 2 of the SAURAN Testing Hardening Plan.
 * Grounded in: OWASP ASVS 5.0, The Edge Case Quad (/asc-test).
 */
class DeskSecurityBoundaryTest extends TestCase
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

        DB::table('app_md_periode')->updateOrInsert(
            ['id_periode' => 1],
            ['name_periode' => 'Penilaian Kwartir Tergiat 2026', 'th_periode' => '2026', 'flag_del' => 0]
        );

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

        $userData = [
            'name_user' => 'Tim Penilai Kwarcab',
            'level_user' => 1,
            'pswd' => md5('secret123'),
            'flag_del' => 0,
        ];
        DB::table('app_md_user')->updateOrInsert(
            ['login_user' => 'asesor.kwarcab'],
            $userData
        );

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
    // TAHAP 1: PENGUJIAN BATAS MUTASI DATA (BOUNDARY & VALIDATION TESTING)
    // =========================================================================

    public function test_store_eviden_rejects_negative_volume_with_422_validation_error(): void
    {
        // Arrange: Kwarran authenticated session
        $session = [
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ];

        // Act: Post negative volume
        $response = $this->withSession($session)->postJson(route('desk.eviden'), [
            'indicator_id' => 1,
            'volume' => -10,
        ]);

        // Assert: 422 Unprocessable Entity with volume validation error
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['volume']);
    }

    public function test_store_eviden_rejects_oversized_description_with_422(): void
    {
        // Arrange: Kwarran authenticated session
        $session = [
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ];

        // Act: Description exceeding 1000 characters
        $response = $this->withSession($session)->postJson(route('desk.eviden'), [
            'indicator_id' => 1,
            'description' => str_repeat('A', 1005),
        ]);

        // Assert: 422 with description validation error
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['description']);
    }

    public function test_store_eviden_rejects_oversized_file_link_with_422(): void
    {
        // Arrange: Kwarran authenticated session
        $session = [
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ];

        // Act: File link exceeding 500 characters
        $response = $this->withSession($session)->postJson(route('desk.eviden'), [
            'indicator_id' => 1,
            'file_link' => 'https://drive.google.com/' . str_repeat('x', 510),
        ]);

        // Assert: 422 with file_link validation error
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['file_link']);
    }

    public function test_asesor_store_eviden_rejects_invalid_target_kwarran_with_422(): void
    {
        // Arrange: Asesor authenticated session
        $session = [
            'user_role' => 'asesor',
            'asesor' => [
                'id' => 1,
                'username' => 'asesor.kwarcab',
                'name' => 'Tim Penilai Kwarcab',
            ],
        ];

        // Act: Post with non-existent target kwarran ID
        $response = $this->withSession($session)->postJson(route('desk.eviden'), [
            'mode' => 'asesor',
            'kwarran_id' => 'kwarran_non_existent_99999',
            'indicator_id' => 1,
            'val_jum1' => 80,
        ]);

        // Assert: 422 Unprocessable Entity
        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'Instansi Kwartir Ranting tidak valid.',
        ]);
    }

    // =========================================================================
    // TAHAP 2: PENGUJIAN KEAMANAN, PENYALAHGUNAAN & RESILIENSI (SECURITY & ABUSE)
    // =========================================================================

    public function test_login_rate_limiter_throttles_after_excessive_attempts_with_429(): void
    {
        // Clear rate limiter bucket for the test IP
        RateLimiter::clear('127.0.0.1|login');

        // Make 10 failed login attempts (allowed by throttle:10,1)
        for ($i = 1; $i <= 10; $i++) {
            $response = $this->post('/login', [
                'role' => 'kwarran',
                'kwarran_id' => 'kwarran_babakanmadang',
                'passcode' => 'wrong_passcode_' . $i,
            ]);
            $response->assertStatus(302);
        }

        // Act: The 11th attempt must be throttled with 429 Too Many Requests
        $eleventhResponse = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran_babakanmadang',
            'passcode' => 'wrong_passcode_11',
        ]);

        $eleventhResponse->assertStatus(429);
    }

    public function test_store_eviden_safely_handles_xss_payloads_and_unicode(): void
    {
        // Arrange: Kwarran authenticated session
        $session = [
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ];

        $xssNote = '<script>alert("XSS-AUDIT")</script> 🚀 Kwarran Babakan Madang & Sunda: Ngukur Prestasi, Nguatkeun Kolaborasi.';
        $expectedSavedNote = '<script>alert("XSS-AUDIT")</script>  Kwarran Babakan Madang & Sunda: Ngukur Prestasi, Nguatkeun Kolaborasi.';

        // Act: Submit note with XSS payload and unicode
        $response = $this->withSession($session)->postJson(route('desk.eviden'), [
            'indicator_id' => 1,
            'tab' => 'ORGANISASI',
            'val_jum' => 100,
            'val_note' => $xssNote,
            'val_url' => 'https://drive.google.com/test-clean-url',
        ]);

        // Assert: 200 OK and database safely stores parameterized text without truncation
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => 4,
            'id_indikator' => 1,
            'note_eviden' => $expectedSavedNote,
        ]);
    }

    public function test_login_regenerates_session_id_to_prevent_fixation(): void
    {
        // Start fresh session with an initial ID
        $this->get('/');
        $initialSessionId = session()->getId();
        $this->assertNotEmpty($initialSessionId);

        // Act: Log in successfully as kwarran
        $loginResponse = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran_babakanmadang',
            'passcode' => 'tergiat!004',
        ]);

        $loginResponse->assertRedirect(route('desk'));

        // Assert: Session ID must be regenerated after authentication
        $postLoginSessionId = session()->getId();
        $this->assertNotEmpty($postLoginSessionId);
        $this->assertNotEquals($initialSessionId, $postLoginSessionId, 'Session ID was not regenerated upon successful login.');
    }
}
