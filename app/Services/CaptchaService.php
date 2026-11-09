<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CaptchaService
{
    private const SESSION_KEY = 'sauran_captcha';

    private const TTL_MINUTES = 5;

    /**
     * Generate a new captcha challenge and store the answer in session.
     *
     * @return array{svg: string, phrase: string}
     */
    public function generate(): array
    {
        // Use unambiguous characters (exclude 0, O, 1, I, l)
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $phrase = '';
        $length = 5;

        for ($i = 0; $i < $length; $i++) {
            $phrase .= $characters[random_int(0, strlen($characters) - 1)];
        }

        Session::put(self::SESSION_KEY, [
            'phrase' => $phrase,
            'expires_at' => now()->addMinutes(self::TTL_MINUTES)->timestamp,
        ]);

        $svg = $this->renderSvg($phrase);

        return [
            'svg' => $svg,
            'phrase' => $phrase,
        ];
    }

    /**
     * Verify the provided captcha input against the session.
     * Consumes the captcha token upon verification to prevent replay attacks.
     */
    public function verify(?string $input): bool
    {
        $sessionData = Session::get(self::SESSION_KEY);

        // Always remove token after verification attempt to prevent reuse
        Session::forget(self::SESSION_KEY);

        if (! is_array($sessionData) || empty($sessionData['phrase'])) {
            return false;
        }

        if (time() > ($sessionData['expires_at'] ?? 0)) {
            return false;
        }

        if ($input === null || trim($input) === '') {
            return false;
        }

        return hash_equals(
            Str::upper((string) $sessionData['phrase']),
            Str::upper(trim($input))
        );
    }

    /**
     * Render an inline SVG representation of the captcha phrase.
     */
    private function renderSvg(string $phrase): string
    {
        $width = 160;
        $height = 46;
        $chars = str_split($phrase);

        // Background and noise paths
        $bg = '#F6F1E8';
        $noiseLines = '';
        for ($i = 0; $i < 4; $i++) {
            $x1 = random_int(5, 30);
            $y1 = random_int(5, $height - 5);
            $x2 = random_int($width - 30, $width - 5);
            $y2 = random_int(5, $height - 5);
            $stroke = random_int(0, 1) === 0 ? '#DFCEB7' : '#C4A88E';
            $strokeWidth = random_int(1, 2);
            $noiseLines .= "<line x1=\"{$x1}\" y1=\"{$y1}\" x2=\"{$x2}\" y2=\"{$y2}\" stroke=\"{$stroke}\" stroke-width=\"{$strokeWidth}\" stroke-dasharray=\"3,3\" opacity=\"0.7\" />";
        }

        // Render characters with slight random rotation, offset, and color
        $colors = ['#361C0A', '#9D6638', '#7C481E', '#5C2D0C'];
        $charElements = '';
        $spacing = $width / (count($chars) + 1);

        foreach ($chars as $idx => $char) {
            $x = (int) round(($idx + 0.8) * $spacing) + random_int(-2, 2);
            $y = (int) round($height / 2 + 7) + random_int(-3, 3);
            $angle = random_int(-18, 18);
            $color = $colors[$idx % count($colors)];
            $fontSize = random_int(22, 25);

            $charElements .= "<text x=\"{$x}\" y=\"{$y}\" fill=\"{$color}\" font-size=\"{$fontSize}\" font-family=\"monospace, Courier, sans-serif\" font-weight=\"bold\" transform=\"rotate({$angle} {$x} {$y})\">{$char}</text>";
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$width} {$height}" width="{$width}" height="{$height}" class="w-full h-full select-none" aria-label="Gambar Kode Keamanan">
    <rect width="100%" height="100%" fill="{$bg}" rx="6" />
    {$noiseLines}
    {$charElements}
</svg>
SVG;
    }
}
