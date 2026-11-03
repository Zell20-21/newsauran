<?php

namespace Tests\Feature;

use Tests\TestCase;

class DeskTest extends TestCase
{
    public function test_desk_page_renders_successfully(): void
    {
        $response = $this->get('/desk');

        $response->assertStatus(200);
        $response->assertSee('SAURAN Dashboard');
        $response->assertSee('EVALUASI KWARRAN TERGIAT');
        $response->assertSee('Penilaian Mandiri');
        $response->assertSee('Penilaian Akhir');
        $response->assertDontSee('Penilaian Mandiri (2026)');
        $response->assertDontSee('Penilaian Akhir (2026)');
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI AKHIR');
        $response->assertSee('NILAI INDIKATOR PER BIDANG');
        $response->assertSee('ORGANISASI');
        $response->assertSee('KEU-ADM-SAR');
        $response->assertSee('HUMAS-ABDIMAS');
        $response->assertSee('PRAMUKA');
        $response->assertSee('DIKLAT');
        $response->assertSee('Entry Eviden');
        $response->assertSee('Reload Data!');
        $response->assertSee('Logout');
        $response->assertSee('Export To PDF');
    }

    public function test_desk_page_with_cmode_final(): void
    {
        $response = $this->get('/desk?cmode=2026_final');

        $response->assertStatus(200);
        $response->assertSee('EVALUASI KWARRAN TERGIAT');
        $response->assertSee('Penilaian Akhir');
        $response->assertDontSee('Penilaian Akhir (2026)');
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI AKHIR');
    }

    public function test_desk_page_with_entry_eviden_view(): void
    {
        $response = $this->get('/desk?cform=entry_eviden');

        $response->assertStatus(200);
        $response->assertSee('INPUT DATA EVALUASI');
        $response->assertSee('HASIL EVALUASI ASESOR');
        $response->assertSee('Penyebaran Informasi');
        $response->assertSee('Edaran dan Ekpedisi');
    }

    public function test_desk_page_with_specific_kwarran_query(): void
    {
        $response = $this->get('/desk?kwarran=kwarran.cibinong');

        $response->assertStatus(200);
        $response->assertSee('Kwarran Cibinong');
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
        $deskPhp = $this->get('/desk.php?cmode=2026_final');
        $deskPhp->assertStatus(200);
        $deskPhp->assertSee('EVALUASI KWARRAN TERGIAT');

        $outPhp = $this->get('/out.php');
        $outPhp->assertRedirect(route('home'));
    }

    public function test_store_eviden_endpoint_saves_data(): void
    {
        $response = $this->postJson('/desk/eviden', [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'val_jum' => 100,
            'val_url' => 'https://drive.google.com/test',
            'val_note' => 'eviden terlampir',
            'val_jum1' => 50,
            'val_note1' => 'Sudah Sesuai',
            'mode' => 'mandiri',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
    }
}
