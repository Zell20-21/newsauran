<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class DeskSecurityBoundaryTest extends TestCase
{
    public function test_store_eviden_rejects_negative_volume_with_422_validation_error(): void
    {
        $response = $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'indicator_id' => 1,
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'volume' => -10,
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['volume']);
    }

    public function test_store_eviden_rejects_oversized_description_with_422(): void
    {
        $response = $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'indicator_id' => 1,
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'description' => str_repeat('A', 1005),
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['description']);
    }

    public function test_store_eviden_rejects_oversized_file_link_with_422(): void
    {
        $response = $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'indicator_id' => 1,
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'file_link' => 'https://drive.google.com/'.str_repeat('x', 510),
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['file_link']);
    }

    public function test_asesor_store_eviden_rejects_invalid_target_kwarran_with_422(): void
    {
        $response = $this->withSession($this->asesorSession())->postJson(route('desk.eviden'), [
            'mode' => 'asesor',
            'kwarran_id' => 99999,
            'indicator_id' => 1,
            'tab' => 'organisasi',
            'val_jum1' => 80,
        ]);

        $response->assertUnprocessable();
        $response->assertJson([
            'success' => false,
            'title' => 'Validasi gagal',
        ]);
        $response->assertJsonValidationErrors(['kwarran_id']);
    }

    public function test_login_rate_limiter_throttles_after_excessive_attempts_with_429(): void
    {
        RateLimiter::clear('127.0.0.1|login');
        for ($i = 1; $i <= 10; $i++) {
            $response = $this->post('/login', [
                'role' => 'kwarran',
                'kwarran_id' => 'kwarran_babakanmadang',
                'passcode' => 'wrong_passcode_'.$i,
            ]);
            $response->assertStatus(302);
        }
        $eleventhResponse = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran_babakanmadang',
            'passcode' => 'wrong_passcode_11',
        ]);

        $eleventhResponse->assertStatus(429);
    }

    public function test_store_eviden_safely_handles_xss_payloads_and_unicode(): void
    {
        $xssNote = '<script>alert("XSS-AUDIT")</script> 🚀 Kwarran Babakan Madang & Sunda: Ngukur Prestasi, Nguatkeun Kolaborasi.';

        $response = $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'indicator_id' => 1,
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'val_jum' => 100,
            'val_note' => $xssNote,
            'val_url' => 'https://drive.google.com/test-clean-url',
        ]);
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => $this->kwarranId(),
            'id_indikator' => 1,
            'note_eviden' => $xssNote,
        ]);
    }

    public function test_login_regenerates_session_id_to_prevent_fixation(): void
    {
        $this->get('/');
        $initialSessionId = session()->getId();
        $this->assertNotEmpty($initialSessionId);
        $loginResponse = $this->post('/login', [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran_babakanmadang',
            'passcode' => 'tergiat!004',
        ]);

        $loginResponse->assertRedirect(route('desk'));
        $postLoginSessionId = session()->getId();
        $this->assertNotEmpty($postLoginSessionId);
        $this->assertNotEquals($initialSessionId, $postLoginSessionId, 'Session ID was not regenerated upon successful login.');
    }
}
