<?php

namespace Tests\Feature;

use Tests\TestCase;

class DeskTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!\Illuminate\Support\Facades\Schema::hasTable('app_md_instansi')) {
            \Illuminate\Support\Facades\Schema::create('app_md_instansi', function ($table) {
                $table->increments('id_instansi');
                $table->string('code_instansi')->nullable();
                $table->string('name_instansi')->nullable();
                $table->string('cat_instansi')->default('KWARRAN');
                $table->integer('id_panduwil')->default(1);
                $table->string('st_pswd')->nullable();
                $table->integer('flag_del')->default(0);
            });
        }

        if (!\Illuminate\Support\Facades\Schema::hasTable('app_md_user')) {
            \Illuminate\Support\Facades\Schema::create('app_md_user', function ($table) {
                $table->increments('id_user');
                $table->string('login_user')->nullable();
                $table->string('name_user')->nullable();
                $table->integer('level_user')->default(1);
                $table->integer('id_instansi')->nullable();
                $table->string('pswd')->nullable();
                $table->integer('flag_del')->default(0);
            });
        }

        if (\Illuminate\Support\Facades\DB::table('app_md_instansi')->count() < 40) {
            $rawKwarrans = [
                ['id' => 1, 'code' => 'kwarran_babakanmadang', 'name' => 'Kwarran Babakan Madang', 'pswd' => md5('tergiat!004')],
                ['id' => 2, 'code' => 'kwarran_bojonggede', 'name' => 'Kwarran Bojong Gede'],
                ['id' => 3, 'code' => 'kwarran_caringin', 'name' => 'Kwarran Caringin'],
                ['id' => 4, 'code' => 'kwarran_cariu', 'name' => 'Kwarran Cariu'],
                ['id' => 5, 'code' => 'kwarran_ciampea', 'name' => 'Kwarran Ciampea'],
                ['id' => 6, 'code' => 'kwarran_ciawi', 'name' => 'Kwarran Ciawi'],
                ['id' => 7, 'code' => 'kwarran_cibinong', 'name' => 'Kwarran Cibinong'],
                ['id' => 8, 'code' => 'kwarran_cibungbulang', 'name' => 'Kwarran Cibungbulang'],
                ['id' => 9, 'code' => 'kwarran_cigombong', 'name' => 'Kwarran Cigombong'],
                ['id' => 10, 'code' => 'kwarran_cigudeg', 'name' => 'Kwarran Cigudeg'],
                ['id' => 11, 'code' => 'kwarran_cijeruk', 'name' => 'Kwarran Cijeruk'],
                ['id' => 12, 'code' => 'kwarran_cileungsi', 'name' => 'Kwarran Cileungsi'],
                ['id' => 13, 'code' => 'kwarran_ciomas', 'name' => 'Kwarran Ciomas'],
                ['id' => 14, 'code' => 'kwarran_cisarua', 'name' => 'Kwarran Cisarua'],
                ['id' => 15, 'code' => 'kwarran_ciseeng', 'name' => 'Kwarran Ciseeng'],
                ['id' => 16, 'code' => 'kwarran_citeureup', 'name' => 'Kwarran Citeureup'],
                ['id' => 17, 'code' => 'kwarran_dramaga', 'name' => 'Kwarran Dramaga'],
                ['id' => 18, 'code' => 'kwarran_gunungputri', 'name' => 'Kwarran Gunung Putri'],
                ['id' => 19, 'code' => 'kwarran_gunungsindur', 'name' => 'Kwarran Gunung Sindur'],
                ['id' => 20, 'code' => 'kwarran_jasinga', 'name' => 'Kwarran Jasinga'],
                ['id' => 21, 'code' => 'kwarran_jonggol', 'name' => 'Kwarran Jonggol'],
                ['id' => 22, 'code' => 'kwarran_kemang', 'name' => 'Kwarran Kemang'],
                ['id' => 23, 'code' => 'kwarran_klapanunggal', 'name' => 'Kwarran Klapanunggal'],
                ['id' => 24, 'code' => 'kwarran_leuwiliang', 'name' => 'Kwarran Leuwiliang'],
                ['id' => 25, 'code' => 'kwarran_leuwisadeng', 'name' => 'Kwarran Leuwisadeng'],
                ['id' => 26, 'code' => 'kwarran_megamendung', 'name' => 'Kwarran Megamendung'],
                ['id' => 27, 'code' => 'kwarran_nanggung', 'name' => 'Kwarran Nanggung'],
                ['id' => 28, 'code' => 'kwarran_pamijahan', 'name' => 'Kwarran Pamijahan'],
                ['id' => 29, 'code' => 'kwarran_parung', 'name' => 'Kwarran Parung'],
                ['id' => 30, 'code' => 'kwarran_parungpanjang', 'name' => 'Kwarran Parung Panjang'],
                ['id' => 31, 'code' => 'kwarran_rancabungur', 'name' => 'Kwarran Ranca Bungur'],
                ['id' => 32, 'code' => 'kwarran_rumpin', 'name' => 'Kwarran Rumpin'],
                ['id' => 33, 'code' => 'kwarran_sukajaya', 'name' => 'Kwarran Sukajaya'],
                ['id' => 34, 'code' => 'kwarran_sukamakmur', 'name' => 'Kwarran Sukamakmur'],
                ['id' => 35, 'code' => 'kwarran_sukaraja', 'name' => 'Kwarran Sukaraja'],
                ['id' => 36, 'code' => 'kwarran_tajurhalang', 'name' => 'Kwarran Tajurhalang'],
                ['id' => 37, 'code' => 'kwarran_tamansari', 'name' => 'Kwarran Tamansari'],
                ['id' => 38, 'code' => 'kwarran_tanjungsari', 'name' => 'Kwarran Tanjungsari'],
                ['id' => 39, 'code' => 'kwarran_tenjo', 'name' => 'Kwarran Tenjo'],
                ['id' => 40, 'code' => 'kwarran_tenjolaya', 'name' => 'Kwarran Tenjolaya'],
            ];

            foreach ($rawKwarrans as $k) {
                \Illuminate\Support\Facades\DB::table('app_md_instansi')->updateOrInsert(
                    ['code_instansi' => $k['code']],
                    [
                        'id_instansi' => $k['id'],
                        'name_instansi' => $k['name'],
                        'cat_instansi' => 'KWARRAN',
                        'id_panduwil' => 1,
                        'st_pswd' => $k['pswd'] ?? md5('pramuka2026'),
                        'flag_del' => 0,
                    ]
                );
            }
        }

        $asesorUserId = \Illuminate\Support\Facades\DB::table('app_md_user')->where('login_user', 'asesor.kwarcab')->value('id_user')
            ?? ((\Illuminate\Support\Facades\DB::table('app_md_user')->max('id_user') ?? 100) + 1);

        $userData = [
            'id_user' => $asesorUserId,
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
            if (\Illuminate\Support\Facades\Schema::hasColumn('app_md_user', $col)) {
                $userData[$col] = $val;
            }
        }

        \Illuminate\Support\Facades\DB::table('app_md_user')->updateOrInsert(
            ['login_user' => 'asesor.kwarcab'],
            $userData
        );
    }

    public function test_desk_page_renders_mode_selector_when_no_cmode_provided(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk');

        $response->assertStatus(200);
        $response->assertSee('EVALUASI KWARRAN TERGIAT');
        $response->assertSee('Penilaian Mandiri');
        $response->assertSee('Penilaian Akhir');
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI AKHIR');
        $response->assertSee('NILAI INDIKATOR PER BIDANG');
        $response->assertSee('ORGANISASI');
        $response->assertSee('KEU-ADM-SAR');
        $response->assertSee('HUMAS-ABDIMAS');
        $response->assertSee('PRAMUKA');
        $response->assertSee('DIKLAT');
        $response->assertSee('Penyebaran Informasi');
        $response->assertSee('Export To PDF');
        // Total score for self is 5.00
        $response->assertSee('5.00');
    }

    public function test_desk_page_renders_penilaian_mandiri_data_accurately(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk?cmode=2026_self');

        $response->assertStatus(200);
        $response->assertSee('EVALUASI KWARRAN TERGIAT');
        $response->assertSee('Penilaian Mandiri');
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI AKHIR');
        $response->assertSee('NILAI INDIKATOR PER BIDANG');
        $response->assertSee('ORGANISASI');
        $response->assertSee('KEU-ADM-SAR');
        $response->assertSee('HUMAS-ABDIMAS');
        $response->assertSee('PRAMUKA');
        $response->assertSee('DIKLAT');
        $response->assertSee('Penyebaran Informasi');
        $response->assertSee('Export To PDF');
        $response->assertSee('5.00');
    }

    public function test_desk_page_renders_penilaian_akhir_data_accurately(): void
    {
        $response = $this->withSession([
            'user_role' => 'asesor',
            'asesor' => [
                'id' => 1,
                'name' => 'Tim Penilai Kwarcab',
            ],
        ])->get('/desk?cmode=2026_final');

        $response->assertStatus(200);
        $response->assertSee('EVALUASI KWARRAN TERGIAT');
        $response->assertSee('Penilaian Akhir');
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI AKHIR');
        $response->assertSee('NILAI INDIKATOR PER BIDANG');
        $response->assertSee('ORGANISASI');
        $response->assertSee('KEU-ADM-SAR');
        $response->assertSee('HUMAS-ABDIMAS');
        $response->assertSee('PRAMUKA');
        $response->assertSee('DIKLAT');
        $response->assertSee('Export To PDF');
        $response->assertSee('0.00');
    }

    public function test_kwarran_login_redirects_to_desk(): void
    {
        $response = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran.babakanmadang',
            'passcode' => 'tergiat!004',
        ]);

        $response->assertRedirect(route('desk'));
        $response->assertSessionHas('kwarran');
        $response->assertSessionHas('login_feedback');
    }

    public function test_asesor_login_redirects_to_desk(): void
    {
        $response = $this->post('/login', [
            'role' => 'asesor',
            'username' => 'asesor.kwarcab',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('desk', ['cmode' => '2026_final']));
        $response->assertSessionHas('asesor');
        $response->assertSessionHas('user_role', 'asesor');
    }

    public function test_desk_page_entry_eviden_for_asesor_renders_copy_button(): void
    {
        $response = $this->withSession([
            'user_role' => 'asesor',
            'asesor' => ['username' => 'asesor.kwarcab'],
        ])->get('/desk?cform=entry_eviden');

        $response->assertStatus(200);
        $response->assertSee('INPUT DATA EVALUASI');
        $response->assertSee('Peran Akun:');
        $response->assertSee('Tim Penilai (Asesor)');
        $response->assertSee('Copy');
        $response->assertSee('HASIL EVALUASI ASESOR');
        $response->assertSee('SIMPAN HASIL EVALUASI ASESOR');
        $response->assertDontSee('Terkunci');
    }

    public function test_desk_page_entry_eviden_for_kwarran_renders_kwarran_role(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk?cform=entry_eviden');

        $response->assertStatus(200);
        $response->assertSee('INPUT DATA EVALUASI');
        $response->assertSee('Peran Akun:');
        $response->assertSee('Pengurus Ranting (Mandiri)');
        $response->assertSee('Penilaian Mandiri (Kwartir Ranting)');
        $response->assertSee('Belum Diisi');
        $response->assertSee('Sudah Diisi');
        $response->assertSee('Simpan & Lanjut', false);
        $response->assertSee('Dokumen Eviden Fisik:');
        $response->assertSee('currentProgress.filled', false);
        $response->assertSee('currentProgress.total', false);
        $response->assertDontSee('Buka Semua');
    }

    public function test_desk_logout_redirects_to_home(): void
    {
        $response = $this->withSession([
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/logout');

        $response->assertRedirect(route('home'));
        $response->assertSessionMissing('kwarran');
    }

    public function test_legacy_desk_and_out_aliases_work(): void
    {
        $deskPhp = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => ['id' => 'kwarran.babakanmadang', 'name' => 'Kwarran Babakan Madang'],
        ])->get('/desk.php?cmode=2026_self');
        $deskPhp->assertStatus(200);
        $deskPhp->assertSee('NILAI KWARTIR RANTING');

        $outPhp = $this->get('/out.php');
        $outPhp->assertRedirect(route('home'));
    }

    public function test_failed_asesor_login_retains_input_and_flashes_error_feedback(): void
    {
        $response = $this->post('/login', [
            'role' => 'asesor',
            'username' => 'asesor.kwarcab',
            'password' => 'wrong_password_999',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('login_feedback');
        $feedback = session('login_feedback');
        $this->assertFalse($feedback['success']);
        $this->assertEquals('asesor', $feedback['role']);
        $this->assertEquals('asesor.kwarcab', old('username'));
    }

    public function test_failed_kwarran_login_retains_input_and_flashes_error_feedback(): void
    {
        $response = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran.babakanmadang',
            'passcode' => 'wrong_passcode_999',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('login_feedback');
        $feedback = session('login_feedback');
        $this->assertFalse($feedback['success']);
        $this->assertEquals('kwarran', $feedback['role']);
        $this->assertEquals('kwarran.babakanmadang', old('kwarran_id'));
    }

    public function test_unauthenticated_store_eviden_request_is_rejected_with_401(): void
    {
        $response = $this->postJson(route('desk.eviden'), [
            'indicator_id' => 1,
            'volume' => 10,
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'success' => false,
        ]);
    }

    public function test_kwarran_cannot_submit_eviden_in_asesor_mode_forbidden_403(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->postJson(route('desk.eviden'), [
            'indicator_id' => 1,
            'mode' => 'asesor',
            'volume' => 100,
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
        ]);
    }

    public function test_kwarran_user_cannot_access_other_kwarran_via_query_idor_protection(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk?kwarran=kwarran.sukaraja');

        $response->assertStatus(200);
        // Should enforce Babakan Madang, not Sukaraja
        $response->assertSee('Kwarran Babakan Madang');
    }

    public function test_home_page_shows_dashboard_button_when_session_active(): void
    {
        $guestResponse = $this->get('/');
        $guestResponse->assertSee('Masuk Akun Ranting');

        $authResponse = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/');

        $authResponse->assertSee('Buka Dashboard Ranting');
        $authResponse->assertSee('Dashboard');
    }

    public function test_unauthenticated_guest_accessing_desk_is_redirected_to_home_with_login_feedback(): void
    {
        $response = $this->get('/desk');

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('login_feedback');
        $feedback = session('login_feedback');
        $this->assertFalse($feedback['success']);
        $this->assertEquals('kwarran', $feedback['role']);
    }

    public function test_unauthenticated_guest_accessing_dashboard_alias_is_redirected_to_home(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('login_feedback');
    }

    public function test_authenticated_desk_response_contains_no_cache_headers(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk');

        $response->assertStatus(200);
        $response->assertHeader('Cache-Control');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_kwarran_can_submit_eviden_across_all_five_bidang_slugs_resolving_correct_indicators(): void
    {
        $bidangMap = [
            'organisasi' => 1,
            'keuangan' => 2,
            'humas' => 3,
            'kepramukaan' => 4,
            'diklat' => 5,
        ];

        foreach ($bidangMap as $slug => $expectedBidangId) {
            $driveUrl = "https://drive.google.com/test-{$slug}-evidence";
            $note = "Catatan eviden pengujian bidang {$slug}";

            $response = $this->withSession([
                'user_role' => 'kwarran',
                'kwarran' => [
                    'id' => 'kwarran.babakanmadang',
                    'id_instansi' => 4,
                    'name' => 'Kwarran Babakan Madang',
                ],
            ])->postJson(route('desk.eviden'), [
                'tab' => $slug,
                'indicator_id' => 1, // Order #1 in each category
                'val_jum' => 100,
                'val_url' => $driveUrl,
                'val_note' => $note,
                'mode' => 'mandiri',
            ]);

            $response->assertStatus(200);
            $response->assertJson([
                'success' => true,
            ]);

            $this->assertDatabaseHas('app_md_penilaian', [
                'id_instansi' => 4,
                'id_bidang' => $expectedBidangId,
                'jum_nilai0' => 100,
                'url_eviden' => $driveUrl,
                'note_eviden' => $note,
            ]);
        }
    }

    public function test_store_eviden_returns_404_for_non_existent_indicator(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->postJson(route('desk.eviden'), [
            'tab' => 'organisasi',
            'indicator_id' => 999999,
            'val_jum' => 100,
        ]);

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
        ]);
    }

    public function test_asesor_can_verify_and_save_scores_for_any_bidang(): void
    {
        $asesorNote = 'Verifikasi berkas keuangan lengkap dan valid';

        $response = $this->withSession([
            'user_role' => 'asesor',
            'asesor' => [
                'id' => 1,
                'username' => 'asesor.kwarcab',
                'name' => 'Tim Penilai Kwarcab',
            ],
        ])->postJson(route('desk.eviden'), [
            'mode' => 'asesor',
            'kwarran_id' => 4,
            'tab' => 'keuangan',
            'indicator_id' => 1,
            'val_jum1' => 85,
            'val_note1' => $asesorNote,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => 4,
            'id_bidang' => 2,
            'jum_nilai1' => 85,
            'note_asesor' => $asesorNote,
        ]);
    }
}
