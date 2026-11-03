<?php

namespace Tests\Feature;

use Tests\TestCase;

class DeskTest extends TestCase
{
    public function test_desk_page_renders_mode_selector_when_no_cmode_provided(): void
    {
        $response = $this->get('/desk');

        $response->assertStatus(200);
        $response->assertSee('EVALUASI KWARRAN TERGIAT');
        $response->assertSee('--- PILIH MODE ---');
        $response->assertSee('Penilaian Mandiri (2026)');
        $response->assertSee('Penilaian Akhir (2026)');
        $response->assertDontSee('NILAI KWARTIR RANTING');
        $response->assertDontSee('NILAI INDIKATOR PER BIDANG');
    }

    public function test_desk_page_renders_penilaian_mandiri_data_accurately(): void
    {
        $response = $this->get('/desk?cmode=2026_self');

        $response->assertStatus(200);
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

    public function test_desk_page_renders_penilaian_akhir_data_accurately(): void
    {
        $response = $this->get('/desk?cmode=2026_final');

        $response->assertStatus(200);
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI AKHIR');
        $response->assertSee('NILAI INDIKATOR PER BIDANG');
        $response->assertSee('ORGANISASI');
        $response->assertSee('KEU-ADM-SAR');
        $response->assertSee('HUMAS-ABDIMAS');
        $response->assertSee('PRAMUKA');
        $response->assertSee('DIKLAT');
        $response->assertSee('Export To PDF');
        // Final score has 0.00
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
        $deskPhp = $this->get('/desk.php?cmode=2026_self');
        $deskPhp->assertStatus(200);
        $deskPhp->assertSee('NILAI KWARTIR RANTING');

        $outPhp = $this->get('/out.php');
        $outPhp->assertRedirect(route('home'));
    }
}
