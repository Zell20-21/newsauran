<?php

namespace App\Rules;

use App\Services\CaptchaService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class ValidCaptchaRule implements ValidationRule
{
    public function __construct(private ?CaptchaService $captchaService = null)
    {
        $this->captchaService ??= app(CaptchaService::class);
    }

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! $this->captchaService->verify($value)) {
            $fail('Kode keamanan (captcha) tidak sesuai atau sudah kedaluwarsa.');
        }
    }
}
