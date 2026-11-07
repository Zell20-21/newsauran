<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminPageTest extends TestCase
{
    public function test_admin_page_renders_successfully(): void
    {
        $response = $this->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('SAURAN');
        $response->assertSee('Kwarcab Bogor 2026');
        $response->assertSee('Input Data Eviden');
        $response->assertSee('Rekapitulasi Nilai');
        $response->assertSee('Kak H. Supriyadi');
        $response->assertSee('TOTAL BOBOT TERPENUHI');
        $response->assertSee('VERIFIKASI ASESOR');
        $response->assertSee('DOKUMEN TERHUBUNG');
        $response->assertSee('PERINGKAT SEMENTARA');
    }

    public function test_admin_rekapitulasi_tab_renders_successfully(): void
    {
        $response = $this->get('/admin/rekapitulasi');

        $response->assertStatus(200);
        $response->assertSee('Top 3 Kwarran Tergiat');
        $response->assertSee('Kwarran Rumpin');
        $response->assertSee('Kwarran Babakan Madang');
        $response->assertSee('Kwarran Ciawi');
        $response->assertSee('Analisis Radar Profil Kwarran');
        $response->assertSee('Matriks Perolehan Skor');
    }

    public function test_admin_master_data_tab_renders_successfully(): void
    {
        $response = $this->get('/admin/master_data');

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
        $response = $this->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI EVALUASI');
        $response->assertSee('Penilaian Mandiri (2026)');
        $response->assertSee('Penilaian Akhir (2026)');
    }

    public function test_admin_verifikasi_tab_renders_successfully(): void
    {
        $response = $this->get('/admin/verifikasi');

        $response->assertStatus(200);
        $response->assertSee('LEMBAR VERIFIKASI TIM ASESOR');
        $response->assertSee('Mode Verifikasi Aktif');
        $response->assertSee('Simpan Semua Nilai Asesor');
    }

    public function test_adminkwarcab_session_renders_in_admin_page(): void
    {
        $response = $this->withSession([
            'user_role' => 'asesor',
            'asesor' => [
                'username' => 'adminkwarcab',
                'name' => 'Admin Kwarcab',
                'level' => 3,
            ],
        ])->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Admin Kwarcab');
        $response->assertSee('Admin Kwarcab / Tim Asesor');
    }
}
