<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_renders_successfully_with_sauran_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SAURAN');
        $response->assertSee('Ngukur Prestasi, Nguatkeun Kolaborasi');
        $response->assertSee('Tim Penilai (Komisi Evaluasi Tergiat)');
        $response->assertSee('Kwarran Babakan Madang');
        $response->assertSee('Kwarran Tenjolaya');
        $response->assertSee('Masuk ke Sistem SAURAN');
        $response->assertSee('Bidang Organisasi');
    }

    public function test_landing_page_renders_interactive_features_and_assets(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('images/logo_sauran.png');
        $response->assertSee('images/asesor_0.png');
        $response->assertSee('Tahapan Penilaian Kwartir Tergiat');
        $response->assertSee('Evaluasi mandiri dan verifikasi bukti kegiatan Kwartir Ranting.');
        $response->assertSee('Masuk cepat berdasarkan kecamatan ranting');
        $response->assertSee('Instrumen 116 Indikator Penilaian');
        $response->assertSee('Semua Klaster');
        $response->assertSee('animate-marquee-smooth');
        $response->assertSee('Dr. Agus Sarifudin, S.Pd, MM');
        $response->assertSee('Hj. Neni Masithoh Nurbaeti, M.Pd');
        $response->assertDontSee('Animasi Berjalan Otomatis');
        $response->assertDontSee('Kalkulator dan Simulasi Skor Mandiri');
        $response->assertDontSee('#simulasi');
        $response->assertDontSee('Direktori 40 Kwartir Ranting se-Kabupaten Bogor');
        $response->assertDontSee('Sesi Penilaian 2026: Aktif');
        $response->assertDontSee('Ringkasan Penilaian 2026');
    }

    public function test_kwarran_login_submission_returns_actionable_feedback(): void
    {
        $response = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran.cibinong',
            'passcode' => '123456',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('login_feedback');
    }

    public function test_asesor_login_submission_returns_actionable_feedback(): void
    {
        $response = $this->post('/login', [
            'role' => 'asesor',
            'username' => 'asesor.kwarcab',
            'password' => 'secret123',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('login_feedback');
    }

    public function test_kwarran_login_fails_validation_when_passcode_is_missing(): void
    {
        $response = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran.cibinong',
            'passcode' => '',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['passcode']);
    }
}
