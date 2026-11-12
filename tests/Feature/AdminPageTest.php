<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminPageTest extends TestCase
{
    public function test_admin_page_renders_successfully(): void
    {
        $session = $this->adminSession();
        $response = $this->withSession($session)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('SAURAN');
        $response->assertSee('Kwarcab Bogor 2026');
        $response->assertSee('Verifikasi');
        $response->assertDontSee('Input Data Eviden');
        $response->assertSee('Rekapitulasi Nilai');
        $response->assertSee($session['admin']['name']);
        $response->assertSee('AKUMULASI SKOR AKHIR');
        $response->assertSee('PROGRES VERIFIKASI');
        $response->assertSee('KELENGKAPAN EVIDEN');
        $response->assertSee('PERINGKAT SEMENTARA');
    }

    public function test_admin_rekapitulasi_tab_renders_successfully(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/rekapitulasi');

        $response->assertStatus(200);
        $response->assertSee('Peringkat Teratas Kwartir Ranting');
        $response->assertSee('Kwarran Rumpin');
        $response->assertSee('Kwarran Babakan Madang');
        $response->assertSee('Kwarran Ciawi');
        $response->assertDontSee('Analisis Radar Profil Kwarran');
        $response->assertSee('Matriks Perolehan Skor');
    }

    public function test_admin_master_data_tab_renders_successfully(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/master_data');

        $response->assertStatus(200);
        $response->assertSee('MASTER DATA APLIKASI SAURAN');
        $response->assertSee('BIDANG');
        $response->assertSee('INDIKATOR');
        $response->assertSee('ASESOR');
        $response->assertSee('CONFIG');
        $response->assertSee('Bidang Organisasi');
        $response->assertSee('Bidang Keuangan, Administrasi, dan Sarana');
        $response->assertSee('Penyebaran Informasi');
        $response->assertSee('ENTRY_MODE');
        $response->assertSee('VERIFIKASI_MODE');
    }

    public function test_admin_dashboard_tab_renders_successfully(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI EVALUASI');
        $response->assertSee('KESELURUHAN (100%)');
        $response->assertSee('KEP. KWARNAS 179/2013 (60%)');
        $response->assertSee('PETIK PH2530 (40%)');
    }

    public function test_admin_verifikasi_tab_renders_successfully(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/verifikasi');

        $response->assertStatus(200);
        $response->assertDontSee('LEMBAR VERIFIKASI TIM ASESOR');
        $response->assertDontSee('Simpan Semua Nilai Asesor');
        $response->assertSee('KESELURUHAN (100%)');
        $response->assertSee('KEP. KWARNAS 179/2013 (60%)');
        $response->assertSee('PETIK PH2530 (40%)');
        $response->assertSee('Cari indikator');
        $response->assertSee('INDIKATOR PENILAIAN');
        $response->assertSee('VOL. ASESOR');
        $response->assertSee('Verifikasi Nilai Asesor');
    }

    public function test_adminkwarcab_session_renders_in_admin_page(): void
    {
        $response = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'username' => 'adminkwarcab',
                'name' => 'Admin Kwarcab',
                'level' => 1,
            ],
        ])->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Admin Kwarcab');
        $response->assertSee('Admin Kwarcab');
    }

    public function test_admin_portal_redirects_legacy_input_eviden_and_renders_evidence_url(): void
    {
        $redirectRes = $this->withSession($this->adminSession())
            ->get('/admin/input_eviden?kwarran=Kwarran%20Babakan%20Madang');
        $redirectRes->assertRedirect('/admin/verifikasi?kwarran=Kwarran%20Babakan%20Madang');

        $response = $this->withSession($this->adminSession())
            ->get('/admin/verifikasi?kwarran=Kwarran%20Babakan%20Madang');
        $response->assertStatus(200);
        $response->assertSee('desk/eviden');
        $response->assertSee('Penyebaran Informasi');
    }

    public function test_admin_can_save_evidence_and_verification_to_database(): void
    {
        $session = $this->adminSession();

        // 1. Save evidence submission (mandiri mode from admin)
        $responseEvidence = $this->withSession($session)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'val_jum' => 95,
            'val_url' => 'https://drive.google.com/test-admin-evidence-db',
            'val_note' => 'Uji simpan eviden dari panel admin',
            'mode' => 'mandiri',
            'kwarran_id' => 4,
        ]);

        $responseEvidence->assertStatus(200);
        $responseEvidence->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => 4,
            'id_indikator' => 1,
            'url_eviden' => 'https://drive.google.com/test-admin-evidence-db',
            'note_eviden' => 'Uji simpan eviden dari panel admin',
            'jum_nilai0' => 95,
        ]);

        // 2. Save assessor verification (asesor mode)
        $responseVerification = $this->withSession($session)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'val_jum1' => 100,
            'val_note1' => 'Verifikasi fisik valid dari asesor admin',
            'mode' => 'asesor',
            'kwarran_id' => 4,
        ]);

        $responseVerification->assertStatus(200);
        $responseVerification->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => 4,
            'id_indikator' => 1,
            'jum_nilai1' => 100,
            'note_asesor' => 'Verifikasi fisik valid dari asesor admin',
        ]);
    }

    public function test_kwarran_cannot_see_panel_admin_in_desk_header(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk');

        $response->assertStatus(200);
        $response->assertDontSee('PANEL ADMIN');
    }

    public function test_kwarran_is_redirected_away_from_admin_page(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/admin');

        $response->assertRedirect(route('desk'));
        $response->assertSessionHas('toast', 'Akses ke Panel Admin hanya untuk Administrator Kwarcab.');
    }

    public function test_asesor_is_redirected_away_from_admin_page(): void
    {
        $response = $this->withSession($this->asesorSession())->get('/admin');

        $response->assertRedirect(route('desk'));
        $response->assertSessionHas('toast', 'Akses ke Panel Admin hanya untuk Administrator Kwarcab.');
    }

    public function test_unauthenticated_guest_is_redirected_away_from_admin_page(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('login_feedback', [
            'success' => false,
            'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
            'role' => 'asesor',
        ]);
    }
}
