<?php

namespace App\Http\Controllers;

use App\Services\CaptchaService;
use Illuminate\Http\JsonResponse;

class CaptchaController extends Controller
{
    /**
     * Generate and return a fresh captcha challenge.
     */
    public function refresh(CaptchaService $captchaService): JsonResponse
    {
        $data = $captchaService->generate();

        return response()->json([
            'success' => true,
            'svg' => $data['svg'],
        ]);
    }
}
