<?php

namespace Tests\Feature;

use App\Support\SauranData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DeskTest extends TestCase
{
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
        $response->assertSee('Ekspor PDF');
        $response->assertSee('0.00');
        $response->assertSee('15%');
        $response->assertDontSee('15.00 %');
        $response->assertSee('bg-sauran-gradient', false);
        $response->assertSee('linear-gradient(180deg, #E6D8C3 0%, #F5F5F0 100%)', false);
        $response->assertSee('Tunas Kelapa Watermark Silhouette', false);
        $response->assertDontSee('style="background-color: #E0ECE1;"', false);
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
        $response->assertSee('Ekspor PDF');
        $response->assertSee('0.00');
        $response->assertSee('15%');
        $response->assertDontSee('15.00 %');
        $response->assertSee('bg-sauran-gradient', false);
        $response->assertSee('linear-gradient(180deg, #E6D8C3 0%, #F5F5F0 100%)', false);
        $response->assertSee('Tunas Kelapa Watermark Silhouette', false);
        $response->assertDontSee('style="background-color: #E0ECE1;"', false);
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
        $response->assertSee('Ekspor PDF');
        $response->assertSee('0.00');
    }

    public function test_kwarran_login_redirects_to_desk(): void
    {
        $response = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran.babakanmadang',
            'passcode' => $this->kwarranPasscode(),
        ]);

        $response->assertRedirect(route('desk'));
        $response->assertSessionHas('kwarran');
        $response->assertSessionHas('login_feedback');
    }

    public function test_asesor_login_redirects_to_desk(): void
    {
        $response = $this->post('/login', [
            'role' => 'asesor',
            'username' => 'asesor_tergiat',
            'password' => $this->asesorPasscode(),
        ]);

        $response->assertRedirect(route('desk'));
        $response->assertSessionHas('asesor');
        $response->assertSessionHas('user_role', 'asesor');
    }

    public function test_admin_login_redirects_to_admin(): void
    {
        $response = $this->post('/login', [
            'role' => 'asesor',
            'username' => 'adminkwarcab',
            'password' => $this->adminPasscode(),
        ]);

        $response->assertRedirect(route('admin'));
        $response->assertSessionHas('admin');
        $response->assertSessionHas('user_role', 'admin');
    }

    public function test_desk_page_entry_eviden_for_asesor_renders_copy_button(): void
    {
        $response = $this->withSession([
            'user_role' => 'asesor',
            'asesor' => ['username' => 'asesor_tergiat'],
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
        ])->post('/logout');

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
                'id_instansi' => $this->kwarranId(),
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
                'id_instansi' => $this->kwarranId(),
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk?kwarran=kwarran.sukaraja');

        $response->assertStatus(200);
        $response->assertSee('Kwarran Babakan Madang');
    }

    public function test_home_page_shows_dashboard_button_when_session_active(): void
    {
        $guestResponse = $this->get('/');
        $guestResponse->assertSee('Masuk');

        $authResponse = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => $this->kwarranId(),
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

            $bobotIndikator = (float) DB::table('app_md_indikator')
                ->where('id_bidang', $expectedBidangId)
                ->where('order_indikator', 1)
                ->where('flag_del', 0)
                ->value('bobot_indikator');

            $response = $this->withSession([
                'user_role' => 'kwarran',
                'kwarran' => [
                    'id' => 'kwarran.babakanmadang',
                    'id_instansi' => $this->kwarranId(),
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
                'id_instansi' => $this->kwarranId(),
                'id_bidang' => $expectedBidangId,
                'jum_nilai0' => 100,
                'val_nilai0' => round($bobotIndikator * 1.0, 2),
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
                'id_instansi' => $this->kwarranId(),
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
                'username' => 'asesor_tergiat',
                'name' => 'Tim Penilai Kwarcab',
            ],
        ])->postJson(route('desk.eviden'), [
            'mode' => 'asesor',
            'kwarran_id' => $this->kwarranId(),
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
            'id_instansi' => $this->kwarranId(),
            'id_bidang' => 2,
            'jum_nilai1' => 85,
            'val_nilai1' => 42.5,
            'note_asesor' => $asesorNote,
        ]);
    }

    public function test_desk_page_defaults_to_first_category_tab_organisasi(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk?cform=entry_eviden');

        $response->assertStatus(200);
        $response->assertViewHas('defaultTab', 'organisasi');
    }

    public function test_desk_page_renders_dual_bidang_switchers_and_all_eight_categories(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk');

        $response->assertStatus(200);
        $response->assertSee('KESELURUHAN (100%)');
        $response->assertSee('KEP. KWARNAS 179/2013 (60%)');
        $response->assertSee('PETIK PH2530 (40%)');
        $response->assertSee('PRAMUKA-GARUDA');
        $response->assertSee('PRAMUKA-TELADAN');
        $response->assertSee('KAMPUNG-PRAMUKA');
        $response->assertSee('REKAPITULASI NILAI BIDANG PENILAIAN');
        $response->assertSee('barChartCanvas');
        $response->assertSee('radarChartCanvas');

        $categories = $response->viewData('categories');
        $this->assertCount(16, $categories);
        $totalWeight = array_sum(array_column($categories, 'weight'));
        $this->assertEquals(100.0, $totalWeight);

        $initialCategoryScores = $response->viewData('initialCategoryScores');
        foreach ($categories as $cat) {
            $score = $initialCategoryScores[$cat['id']] ?? 0;
            $this->assertLessThanOrEqual($cat['weight'] + 0.01, $score);
        }
        $totalScore = array_sum($initialCategoryScores);
        $this->assertLessThanOrEqual(100.0, $totalScore);
    }

    public function test_desk_allows_saving_evidence_for_bidang_2_indicator(): void
    {
        $evidenUrl = 'https://drive.google.com/drive/folders/test_bidang2_sample';
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => $this->kwarranId(),
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->postJson(route('desk.eviden'), [
            'mode' => 'mandiri',
            'tab' => 'petik_garuda',
            'indicator_id' => 1,
            'val_jum' => 100,
            'val_url' => $evidenUrl,
            'val_note' => 'Dokumen penetapan target dan sertifikat',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => $this->kwarranId(),
            'id_bidang' => 6,
            'jum_nilai0' => 100,
            'val_nilai0' => 50.0,
            'url_eviden' => $evidenUrl,
        ]);
    }

    public function test_asesor_on_desk_has_kwarrans_list_and_can_switch_kwarran_query(): void
    {
        $response = $this->withSession($this->asesorSession())
            ->get(route('desk', ['kwarran' => 'kwarran_cibinong']));

        $response->assertStatus(200);
        $response->assertSee('Kwarran Cibinong');
        $response->assertSee('Pilih Kwartir Ranting Penilaian');
        $response->assertSee('kwarran-modal-search');
    }

    public function test_kwarran_user_is_blocked_from_admin_panel_and_redirected_to_desk(): void
    {
        $response = $this->withSession($this->kwarranSession())
            ->get(route('admin'));

        $response->assertRedirect(route('desk'));
        $response->assertSessionHas('toast', 'Akses ke Panel Admin hanya untuk Administrator Kwarcab.');
    }

    public function test_desk_defaults_to_current_active_period_and_supports_switching_periods(): void
    {
        $period2027Id = (int) DB::table('app_md_periode')->insertGetId([
            'name_periode' => 'Evaluasi Kwartir Ranting Tergiat 2027',
            'th_periode' => 2027,
            'id_user' => 1,
            'tgl_data' => now(),
            'flag_del' => 0,
        ]);

        $defaultRes = $this->withSession($this->kwarranSession())->get('/desk');
        $defaultRes->assertOk();
        $defaultRes->assertSee('desk-periode-select', false);
        $this->assertSame((int) date('Y'), $defaultRes->viewData('assessmentYear'));
        $this->assertGreaterThanOrEqual(2, count($defaultRes->viewData('periods')));

        $switchedRes = $this->withSession($this->asesorSession())->get('/desk?periode=2027');
        $switchedRes->assertOk();
        $this->assertSame(2027, $switchedRes->viewData('assessmentYear'));

        $ajaxSwitched = $this->withSession($this->kwarranSession())->getJson('/desk?periode=2027&cform=dashboard');
        $ajaxSwitched->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.assessmentYear', 2027)
            ->assertJsonPath('data.cform', 'dashboard');

        $save2027 = $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'tab' => 'organisasi',
            'indicator_id' => 1,
            'mode' => 'mandiri',
            'periode' => 2027,
            'val_jum' => 40,
            'val_url' => 'https://drive.google.com/periode-2027',
        ]);
        $save2027->assertOk()->assertJsonPath('data.id_periode', $period2027Id);

        $invalidPeriode = $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'tab' => 'organisasi',
            'indicator_id' => 1,
            'mode' => 'mandiri',
            'periode' => 2099,
            'val_jum' => 25,
        ]);
        $invalidPeriode->assertStatus(422)->assertJsonValidationErrors(['periode']);
    }

    public function test_desk_dynamically_reflects_database_max_points_without_hardcoding(): void
    {
        $initialSum = (float) DB::table('app_md_indikator')
            ->where('id_bidang', 1)
            ->where('flag_del', 0)
            ->sum('bobot_indikator');

        DB::table('app_md_indikator')
            ->where('id_bidang', 1)
            ->where('order_indikator', 1)
            ->update(['bobot_indikator' => 80]);

        $res = $this->withSession($this->kwarranSession())->get('/desk');
        $res->assertOk();
        $orgCat = collect($res->viewData('categories'))->firstWhere('id', 'organisasi');
        $this->assertEqualsWithDelta($initialSum + 30.0, (float) $orgCat['max_points'], 0.01);

        $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'tab' => 'organisasi',
            'indicator_id' => 1,
            'mode' => 'mandiri',
            'val_jum' => 100,
            'val_url' => 'https://drive.google.com/dynamic-bobot-80',
        ])->assertOk()
            ->assertJsonPath('data.bobot', 80)
            ->assertJsonPath('data.volume', 100)
            ->assertJsonPath('data.nilai', 80);
    }

    public function test_subdirectory_server_var_normalization_resolves_clean_base_url_and_ignores_unrelated_paths(): void
    {
        // Happy paths: /sauran, /sauran/, /sauran?periode=2026, /sauran/desk
        foreach ([
            ['/sauran', '/sauran', '/'],
            ['/sauran/', '/sauran', '/'],
            ['/sauran?periode=2026', '/sauran', '/'],
            ['/sauran/desk?periode=2026', '/sauran', '/desk'],
        ] as [$uri, $expectedBase, $expectedPath]) {
            $server = [
                'HTTP_HOST' => 'devlop.bogorkab.go.id',
                'HTTPS' => 'on',
                'SERVER_PORT' => 443,
                'SCRIPT_FILENAME' => '/home/devlop/public_html/sauran/public/index.php',
                'SCRIPT_NAME' => '/sauran/public/index.php',
                'PHP_SELF' => '/sauran/public/index.php',
                'REQUEST_URI' => $uri,
                'REQUEST_METHOD' => 'GET',
            ];

            SauranData::normalizeSubdirectoryServerVars($server);
            $req = new Request([], [], [], [], [], $server);

            $this->assertSame($expectedBase, $req->getBaseUrl());
            $this->assertSame($expectedPath, $req->getPathInfo());
            $this->assertSame('https://devlop.bogorkab.go.id/sauran', $req->root());
        }

        // Non-rewrite / boundary modes: local /index.php, explicit /sauran/public/desk, and sibling /sauran_other/desk
        $local = ['SCRIPT_NAME' => '/index.php', 'PHP_SELF' => '/index.php', 'REQUEST_URI' => '/desk'];
        SauranData::normalizeSubdirectoryServerVars($local);
        $this->assertSame('/index.php', $local['SCRIPT_NAME']);

        $explicitPublic = ['SCRIPT_NAME' => '/sauran/public/index.php', 'PHP_SELF' => '/sauran/public/index.php', 'REQUEST_URI' => '/sauran/public/desk'];
        SauranData::normalizeSubdirectoryServerVars($explicitPublic);
        $this->assertSame('/sauran/public/index.php', $explicitPublic['SCRIPT_NAME']);

        $siblingPrefix = ['SCRIPT_NAME' => '/sauran/public/index.php', 'PHP_SELF' => '/sauran/public/index.php', 'REQUEST_URI' => '/sauran_other/desk'];
        SauranData::normalizeSubdirectoryServerVars($siblingPrefix);
        $this->assertSame('/sauran/public/index.php', $siblingPrefix['SCRIPT_NAME']);
    }

    public function test_desk_print_report_renders_instrument_group_separators_for_kwarran_and_asesor(): void
    {
        $responseKwarran = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk?cmode=2026_self');

        $responseKwarran->assertStatus(200);
        $responseKwarran->assertSee('KEP. KWARNAS 179/2013');
        $responseKwarran->assertSee('PETIK PH2530');
        $responseKwarran->assertSee('KEP. KWARNAS 179/2013 (Bobot 60%)');
        $responseKwarran->assertSee('PETIK PH2530 (Bobot 40%)');

        $responseAsesor = $this->withSession([
            'user_role' => 'asesor',
            'asesor' => ['username' => 'asesor_tergiat'],
        ])->get('/desk?cmode=2026_final');

        $responseAsesor->assertStatus(200);
        $responseAsesor->assertSee('KEP. KWARNAS 179/2013');
        $responseAsesor->assertSee('PETIK PH2530');
        $responseAsesor->assertSee('KEP. KWARNAS 179/2013 (Bobot 60%)');
        $responseAsesor->assertSee('PETIK PH2530 (Bobot 40%)');
    }
}
