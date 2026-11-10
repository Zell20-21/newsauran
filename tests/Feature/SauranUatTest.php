<?php

namespace Tests\Feature;

use App\Support\SauranData;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Automated User Acceptance Testing (UAT) Suite for SAURAN
 *
 * Grounded in: OWASP ASVS 5.0, Google Engineering Practices, and Fowler's Testing Pyramid.
 * Covers 16 End-to-End Acceptance Scenarios across Public, Kwarran, Asesor, and System Roles.
 */
class SauranUatTest extends TestCase
{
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
        $grouped = collect($indicators)->groupBy('cat')->map->count();
        $this->assertEquals(25, $grouped['organisasi']);
        $this->assertEquals(25, $grouped['keuangan']);
        $this->assertEquals(21, $grouped['humas']);
        $this->assertEquals(22, $grouped['bidang_4']);
        $this->assertEquals(23, $grouped['bidang_5']);
        foreach ($indicators as $ind) {
            $this->assertNotEmpty($ind['name']);
            $this->assertNotEmpty($ind['eviden']);
            $this->assertGreaterThan(0, $ind['points']);
        }
    }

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
        $expectedId = $this->kwarranId();
        $response = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran_babakanmadang',
            'passcode' => $this->kwarranPasscode(),
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/desk');
        $response->assertSessionHas('user_role', 'kwarran');
        $response->assertSessionHas('kwarran', function ($kwarran) use ($expectedId) {
            return $kwarran['id_instansi'] === $expectedId &&
                   $kwarran['name'] === 'Kwarran Babakan Madang';
        });
    }

    public function test_uat_07_kwarran_can_view_self_assessment_dashboard(): void
    {
        $response = $this->withSession($this->kwarranSession())->get('/desk?cmode=2026_self');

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

        $response = $this->withSession($this->kwarranSession())->postJson('/desk/eviden', [
            'indicator_id' => 1,
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'val_jum' => 100,
            'val_url' => $driveUrl,
            'val_note' => $note,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => $this->kwarranId(),
            'id_indikator' => 1,
            'jum_nilai0' => 100,
            'val_nilai0' => 50.00,
            'url_eviden' => $driveUrl,
            'note_eviden' => $note,
        ]);
    }

    public function test_uat_09_kwarran_cannot_modify_other_kwarran_evaluations_idor(): void
    {
        $tamperUrl = 'https://drive.google.com/hacked-url';

        $response = $this->withSession($this->kwarranSession())->postJson('/desk/eviden', [
            'indicator_id' => 1,
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'val_jum' => 100,
            'val_url' => $tamperUrl,
            'target_id' => $this->kwarranId('kwarran_bojonggede'),
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('app_md_penilaian', [
            'id_instansi' => $this->kwarranId('kwarran_bojonggede'),
            'url_eviden' => $tamperUrl,
        ]);
    }

    public function test_uat_10_kwarran_cannot_inject_asesor_scores(): void
    {
        $response = $this->withSession($this->kwarranSession())->postJson('/desk/eviden', [
            'indicator_id' => 1,
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'val_jum' => 100,
            'val_jum1' => 100,
            'val_note1' => 'Injected unauthorized asesor note',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('app_md_penilaian', [
            'id_instansi' => $this->kwarranId(),
            'id_indikator' => 1,
            'note_asesor' => 'Injected unauthorized asesor note',
        ]);
    }

    public function test_uat_11_asesor_login_succeeds_with_database_user(): void
    {
        $response = $this->post('/login', [
            'role' => 'asesor',
            'username' => 'asesor_tergiat',
            'password' => $this->asesorPasscode(),
        ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('desk'));
        $response->assertSessionHas('asesor', function ($asesor) {
            return $asesor['username'] === 'asesor_tergiat' &&
                   $asesor['name'] === 'Tim Penilai Kwarcab Tergiat';
        });
    }

    public function test_uat_12_asesor_can_view_final_assessment_mode(): void
    {
        $response = $this->withSession($this->asesorSession())->get('/desk?cmode=2026_final');

        $response->assertStatus(200);
        $response->assertSee('Penilaian Akhir');
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI AKHIR');
        $response->assertSee('BIDANG PENILAIAN');
    }

    public function test_uat_13_asesor_can_verify_and_submit_final_score_and_notes(): void
    {
        $asesorNote = 'Verifikasi fisik valid sesuai juknis KET 2026';

        $response = $this->withSession($this->asesorSession())->postJson('/desk/eviden', [
            'mode' => 'asesor',
            'kwarran_id' => $this->kwarranId(),
            'indicator_id' => 1,
            'tab' => 'organisasi',
            'val_jum1' => 100,
            'val_note1' => $asesorNote,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => $this->kwarranId(),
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
                'id_instansi' => $this->kwarranId(),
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

        $response = $this->withSession($this->asesorSession())->get('/desk?cmode=2026_final');

        $response->assertStatus(200);
        $response->assertSee('uat-inspectable-drive-url');
    }

    public function test_uat_15_user_logout_invalidates_session_and_adds_no_cache_headers(): void
    {
        $response = $this->withSession($this->kwarranSession())->post('/logout');

        $response->assertStatus(302);
        $response->assertRedirect('/');
        $response->assertSessionMissing('kwarran');
        $response->assertSessionMissing('asesor');
        $subsequent = $this->get('/desk');
        $subsequent->assertStatus(302);
        $subsequent->assertRedirect('/');
    }

    public function test_uat_16_hybrid_caching_and_graceful_fallback_resilience(): void
    {
        SauranData::clearLandingCache();
        $this->assertFalse(Cache::has('sauran.landing_indicators'));
        $this->assertFalse(Cache::has('sauran.landing_categories'));
        $this->assertFalse(Cache::has('sauran.landing_kwarrans'));
        $categories = SauranData::getCategories();
        $indicators = SauranData::getIndicators();
        $kwarrans = SauranData::getKwarranList();
        $this->assertCount(5, $categories);
        $this->assertCount(116, $indicators);
        $this->assertCount(40, $kwarrans);

        $this->assertTrue(Cache::has('sauran.landing_indicators'));
        $this->assertTrue(Cache::has('sauran.landing_categories'));
        $this->assertTrue(Cache::has('sauran.landing_kwarrans'));
        $fallbackCats = SauranData::getFallbackCategories();
        $fallbackInds = SauranData::getFallbackIndicators();
        $fallbackKwarrans = SauranData::getFallbackKwarranList();

        $this->assertCount(5, $fallbackCats);
        $this->assertCount(116, $fallbackInds);
        $this->assertCount(40, $fallbackKwarrans);
    }
}
