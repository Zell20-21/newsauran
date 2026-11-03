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
        $response->assertSee('Penilaian Mandiri (2026)');
        $response->assertSee('Penilaian Akhir (2026)');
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

    public function test_desk_page_renders_penilaian_mandiri_data_accurately(): void
    {
        $response = $this->get('/desk?cmode=2026_self');

        $response->assertStatus(200);
        $response->assertSee('EVALUASI KWARRAN TERGIAT');
        $response->assertSee('Penilaian Mandiri (2026)');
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
        $response->assertSee('5.00');
    }

    public function test_desk_page_renders_penilaian_akhir_data_accurately(): void
    {
        $response = $this->get('/desk?cmode=2026_final');

        $response->assertStatus(200);
        $response->assertSee('EVALUASI KWARRAN TERGIAT');
        $response->assertSee('Penilaian Akhir (2026)');
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('HASIL NILAI AKHIR');
        $response->assertSee('NILAI INDIKATOR PER BIDANG');
        $response->assertSee('ORGANISASI');
        $response->assertSee('KEU-ADM-SAR');
        $response->assertSee('HUMAS-ABDIMAS');
        $response->assertSee('PRAMUKA');
        $response->assertSee('DIKLAT');
        $response->assertSee('Export To PDF');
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
