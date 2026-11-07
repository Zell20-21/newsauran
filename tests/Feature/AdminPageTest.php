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
}
