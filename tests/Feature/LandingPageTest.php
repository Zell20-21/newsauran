<?php

namespace Tests\Feature;

use App\Support\SauranData;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_renders_successfully_with_sauran_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SAURAN');
        $response->assertSee('Program Hebat 2030');
        $response->assertSee('Tim Penilai');
        $response->assertSee('Kwarran Babakan Madang');
        $response->assertSee('Kwarran Tenjolaya');
        $response->assertSee('Masuk ke Sistem SAURAN');
        $response->assertSee('Bidang Organisasi');
        $response->assertSee('Tutorial Penggunaan');
        $response->assertSee('id="tutorial"', false);
        $response->assertSee('cBZeWwX8WgM');
        $response->assertSee('https://www.youtube-nocookie.com/embed/cBZeWwX8WgM', false);
    }

    public function test_landing_page_renders_interactive_features_and_assets(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('images/logo_sauran.png');
        $response->assertSee('images/asesor_0.png');
        $response->assertSee('Evaluasi dan Peningkatan Kualitas Kwartir Ranting');
        $response->assertSee('text-mint-active', false);
        $response->assertSee('Masuk sebagai Tim Penilai / Admin');
        $response->assertDontSee('Portal Masuk Tim Penilai (Asesor)');
        $response->assertDontSee('Periode Penilaian');
        $response->assertDontSee('group-hover:scale-105', false);
        $response->assertSee('Tugas dan tanggung jawab');
        $response->assertDontSee('Profil dan peran verifikasi');
        $response->assertDontSee('Fokus penilaian');
        $this->assertSame(2, substr_count($response->getContent(), '@click="openDetail(0)"'));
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
        $response->assertDontSee('Standar & Lembar Periksa');
        $response->assertDontSee('(Leuwiliang & Barat)');
        $response->assertDontSee('(Cibinong Raya)');
    }

    public function test_kwarran_login_submission_returns_actionable_feedback(): void
    {
        $response = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran.cibinong',
            'passcode' => $this->kwarranPasscode(),
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('login_feedback');
        $response->assertSessionHas('toast', function ($msg) {
            return str_contains($msg, 'Berhasil masuk sebagai Kwarran');
        });
    }

    public function test_asesor_login_submission_returns_actionable_feedback(): void
    {
        $response = $this->post('/login', [
            'role' => 'asesor',
            'username' => 'asesor_tergiat',
            'password' => $this->asesorPasscode(),
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('login_feedback');
        $response->assertSessionHas('toast', function ($msg) {
            return str_contains($msg, 'Berhasil masuk sebagai Tim Penilai');
        });
    }

    public function test_admin_login_submission_returns_toast(): void
    {
        $response = $this->post('/login', [
            'role' => 'admin',
            'username' => 'adminkwarcab',
            'password' => $this->adminPasscode(),
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('login_feedback');
        $response->assertSessionHas('toast', function ($msg) {
            return str_contains($msg, 'Berhasil masuk sebagai Administrator');
        });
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
            'passcode' => 'Kata Sandi wajib diisi.',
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
        SauranData::clearLandingCache();

        $categories = SauranData::getCategories();
        $indicators = SauranData::getIndicators();
        $kwarrans = SauranData::getKwarranList();

        $this->assertCount(5, $categories);
        $this->assertCount(116, $indicators);
        $this->assertCount(40, $kwarrans);

        $this->assertTrue(Cache::has('sauran.landing_categories'));
        $this->assertTrue(Cache::has('sauran.landing_indicators'));
        $this->assertTrue(Cache::has('sauran.landing_kwarrans'));

        $first = $indicators[0];
        $this->assertArrayHasKey('cat', $first);
        $this->assertArrayHasKey('no', $first);
        $this->assertArrayHasKey('name', $first);
        $this->assertArrayHasKey('points', $first);
        $this->assertArrayHasKey('eviden', $first);
    }

    public function test_sauran_data_fallback_returns_reliable_static_data(): void
    {
        $fallbackCats = SauranData::getFallbackCategories();
        $fallbackInds = SauranData::getFallbackIndicators();
        $fallbackKwarrans = SauranData::getFallbackKwarranList();

        $this->assertCount(5, $fallbackCats);
        $this->assertCount(116, $fallbackInds);
        $this->assertCount(40, $fallbackKwarrans);
    }

    public function test_landing_page_resolves_active_assessment_period_dynamically_without_exposing_year_badge(): void
    {
        SauranData::clearLandingCache();
        DB::table('app_md_periode')->where('flag_del', 0)->update(['th_periode' => 2027]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Kwarcab Kabupaten Bogor');
        $response->assertDontSee('Periode Penilaian 2027');
        $this->assertSame(2027, $response->viewData('assessmentYear'));
    }

    public function test_active_period_cache_is_safe_under_disabled_serializable_classes(): void
    {
        SauranData::clearLandingCache();
        config(['cache.serializable_classes' => false]);

        $year = SauranData::getActiveYear();
        $this->assertIsInt($year);
        $this->assertGreaterThanOrEqual(2020, $year);

        $cachedPeriod = Cache::get('sauran.landing_period');
        $this->assertIsArray($cachedPeriod);
        $this->assertArrayHasKey('th_periode', $cachedPeriod);

        // Simulate reading again from cache
        $secondRead = SauranData::getActiveYear();
        $this->assertSame($year, $secondRead);
    }

    public function test_landing_page_renders_bidang_toggle_and_bidang_2_data(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('KEP. KWARNAS 179/2013 (60%)');
        $response->assertSee('PETIK PH2530 (40%)');
        $response->assertSee('Capaian Pramuka Garuda');
        $response->assertSee('petik_garuda');
        $response->assertSee('petik_teladan');
        $response->assertSee('petik_kampung');

        $bidang2Cats = SauranData::getBidang2Categories();
        $bidang2Inds = SauranData::getBidang2Indicators();

        $this->assertCount(11, $bidang2Cats);
        $this->assertCount(49, $bidang2Inds);

        $totalWeight = array_sum(array_column($bidang2Cats, 'weight'));
        $this->assertEquals(40.0, $totalWeight);
    }
}
