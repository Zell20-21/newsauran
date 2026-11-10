<?php

namespace Tests\Feature;

use App\Services\CaptchaService;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CaptchaLoginTest extends TestCase
{
    public function test_captcha_refresh_endpoint_returns_json_svg(): void
    {
        $response = $this->get(route('captcha.refresh'));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonStructure(['success', 'svg']);
        $this->assertStringContainsString('<svg', $response->json('svg'));
        $response->assertSessionHas('sauran_captcha');
    }

    public function test_login_fails_when_captcha_is_missing(): void
    {
        $response = $this->withSession([
            'sauran_captcha' => [
                'phrase' => 'CORRECT',
                'expires_at' => now()->addMinutes(5)->timestamp,
            ],
        ])->post(route('login'), [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran.babakanmadang',
            'passcode' => $this->kwarranPasscode(),
        ]);

        $response->assertSessionHasErrors(['captcha']);
    }

    public function test_login_fails_when_captcha_is_incorrect(): void
    {
        $response = $this->withSession([
            'sauran_captcha' => [
                'phrase' => 'CORRECT',
                'expires_at' => now()->addMinutes(5)->timestamp,
            ],
        ])->post(route('login'), [
            'role' => 'kwarran',
            'kwarran_id' => 'kwarran.babakanmadang',
            'passcode' => $this->kwarranPasscode(),
            'captcha' => 'WRONG1',
        ]);

        $response->assertSessionHasErrors(['captcha']);
    }

    public function test_login_succeeds_with_valid_captcha_and_kwarran_credentials(): void
    {
        $instansi = DB::table('app_md_instansi')
            ->where('code_instansi', 'kwarran_babakanmadang')
            ->first();

        $response = $this->withSession([
            'sauran_captcha' => [
                'phrase' => 'KODE7',
                'expires_at' => now()->addMinutes(5)->timestamp,
            ],
        ])->post(route('login'), [
            'role' => 'kwarran',
            'kwarran_id' => (string) $instansi->id_instansi,
            'passcode' => $this->kwarranPasscode(),
            'captcha' => 'kode7', // Case-insensitive
        ]);

        $response->assertRedirect(route('desk'));
        $response->assertSessionHas('user_role', 'kwarran');

        // Captcha token should be consumed / cleared from session
        $response->assertSessionMissing('sauran_captcha');
    }

    public function test_captcha_is_single_use_and_cannot_be_reused(): void
    {
        $captchaService = app(CaptchaService::class);
        $data = $captchaService->generate();
        $phrase = $data['phrase'];

        // First verification should pass
        $this->assertTrue($captchaService->verify($phrase));

        // Immediate replay should fail
        $this->assertFalse($captchaService->verify($phrase));
    }
}
