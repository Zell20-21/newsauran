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
        $response->assertSee('Tim Penilai');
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
        $response->assertSee('Evaluasi mandiri dan verifikasi bukti kegiatan Kwartir Ranting.');
        $response->assertSee('Instrumen');
        $response->assertSee('Indikator Penilaian');
        $response->assertSee('Eviden / Bukti Fisik yang Diperlukan');
        $response->assertSee('Lihat Selengkapnya');
        $response->assertSee('Pilih Kwartir Ranting...');
        $response->assertSee('animate-marquee-smooth');
        $response->assertSee('Dr. Agus Sarifudin, S.Pd, MM');
        $response->assertSee('Hj. Neni Masithoh Nurbaeti, M.Pd');
        $response->assertDontSee('Lihat Lebih Lengkapnya');
        $response->assertDontSee('Penanggung Jawab (PIC)');
        $response->assertDontSee('Klik setiap tahapan di bawah');
        $response->assertDontSee('Klik kartu bidang di bawah');
        $response->assertDontSee('-- Klik untuk memilih kecamatan ranting --');
        $response->assertDontSee('Masuk cepat berdasarkan kecamatan ranting');
        $response->assertDontSee('Semua Klaster');
        $response->assertDontSee('25 Butir');
        $response->assertDontSee('25 butir');
        $response->assertDontSee('25 Indikator');
        $response->assertDontSee('Buka Rincian');
        $response->assertDontSee('Cakupan Wilayah');
        $response->assertDontSee('Instrumen Uji');
        $response->assertDontSee('Animasi Berjalan Otomatis');
        $response->assertDontSee('Kalkulator dan Simulasi Skor Mandiri');
        $response->assertDontSee('#simulasi');
        $response->assertDontSee('Direktori 40 Kwartir Ranting se-Kabupaten Bogor');
        $response->assertDontSee('40 Kwartir Ranting');
        $response->assertDontSee('Masuk ke Akun Ranting');
        $response->assertDontSee('Periksa Indikator');
        $response->assertDontSee('Tahapan Penilaian Kwartir Tergiat');
        $response->assertDontSee('Alur Pelaksanaan');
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
        $response->assertSessionHasErrors([
            'passcode' => 'Kode PIN/Passcode wajib diisi.',
        ]);
    }

    public function test_kwarran_login_fails_validation_with_indonesian_message_when_kwarran_id_missing(): void
    {
        $response = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => '',
            'passcode' => '123456',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors([
            'kwarran_id' => 'Kwartir Ranting wajib dipilih.',
        ]);
    }

    public function test_login_modal_does_not_contain_lupa_pin_footer(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('Lupa PIN ranting?');
        $response->assertDontSee('Lihat Kontak Bantuan');
    }

    public function test_sauran_data_loads_dynamic_indicators_and_categories_with_cache(): void
    {
        \App\Support\SauranData::clearLandingCache();

        $categories = \App\Support\SauranData::getCategories();
        $indicators = \App\Support\SauranData::getIndicators();
        $kwarrans = \App\Support\SauranData::getKwarranList();

        $this->assertCount(5, $categories);
        $this->assertCount(116, $indicators);
        $this->assertCount(40, $kwarrans);

        $this->assertTrue(\Illuminate\Support\Facades\Cache::has('sauran.landing_categories'));
        $this->assertTrue(\Illuminate\Support\Facades\Cache::has('sauran.landing_indicators'));
        $this->assertTrue(\Illuminate\Support\Facades\Cache::has('sauran.landing_kwarrans'));

        $first = $indicators[0];
        $this->assertArrayHasKey('cat', $first);
        $this->assertArrayHasKey('no', $first);
        $this->assertArrayHasKey('name', $first);
        $this->assertArrayHasKey('points', $first);
        $this->assertArrayHasKey('eviden', $first);
    }

    public function test_sauran_data_fallback_returns_reliable_static_data(): void
    {
        $fallbackCats = \App\Support\SauranData::getFallbackCategories();
        $fallbackInds = \App\Support\SauranData::getFallbackIndicators();
        $fallbackKwarrans = \App\Support\SauranData::getFallbackKwarranList();

        $this->assertCount(5, $fallbackCats);
        $this->assertCount(116, $fallbackInds);
        $this->assertCount(40, $fallbackKwarrans);
    }
}
