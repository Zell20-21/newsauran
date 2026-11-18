<?php

namespace App\Http\Middleware;

use App\Actions\Authentication\AuthenticateSauranAccount;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SetSecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($blocked = $this->guardFetchMetadataAndDirectEndpoints($request)) {
            return $this->attachSecurityHeaders($request, $blocked, Vite::useCspNonce());
        }

        $nonce = Vite::useCspNonce();

        /** @var Response $response */
        $response = $next($request);

        return $this->attachSecurityHeaders($request, $response, $nonce);
    }

    private function guardFetchMetadataAndDirectEndpoints(Request $request): ?Response
    {
        $fetchSite = strtolower(trim((string) $request->header('Sec-Fetch-Site', '')));
        if ($fetchSite === 'cross-site' && (! $request->isMethodSafe() || $request->is('admin*', 'desk*', 'dashboard*', 'captcha/*'))) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permintaan lintas situs (cross-site) tidak diizinkan.',
                ], 403);
            }

            abort(403, 'Permintaan lintas situs tidak diizinkan.');
        }

        $fetchMode = strtolower(trim((string) $request->header('Sec-Fetch-Mode', '')));
        if (
            $fetchMode === 'navigate'
            && $request->isMethod('GET')
            && $request->is('admin/dashboard/data', 'admin/rekapitulasi/data', 'admin/master-data/*', 'captcha/refresh')
        ) {
            if ($request->is('admin/*') && AuthenticateSauranAccount::hasActiveAdminSession($request)) {
                return redirect()->route('admin');
            }

            return redirect()->route('home');
        }

        return null;
    }

    private function attachSecurityHeaders(Request $request, Response $response, string $nonce): Response
    {
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('Content-Security-Policy', $this->buildCspPolicy($nonce));

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    private function buildCspPolicy(string $nonce): string
    {
        // Standard Alpine.js build evaluates directives via new Function(), which requires 'unsafe-eval'.
        $scriptSources = ["'self'", "'nonce-{$nonce}'", "'unsafe-eval'"];
        $styleSources = ["'self'", "'unsafe-inline'"];
        $connectSources = ["'self'"];

        $hotOrigin = $this->resolveViteHotOrigin();
        if ($hotOrigin !== null) {
            $scriptSources[] = $hotOrigin['http'];
            $styleSources[] = $hotOrigin['http'];
            $connectSources[] = $hotOrigin['http'];
            $connectSources[] = $hotOrigin['ws'];
        }

        return implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
            "frame-src 'self' https://www.youtube.com https://www.youtube-nocookie.com",
            "object-src 'none'",
            'script-src '.implode(' ', $scriptSources),
            "script-src-attr 'none'",
            'style-src '.implode(' ', $styleSources),
            "img-src 'self' data: blob: https://img.youtube.com https://i.ytimg.com",
            "font-src 'self' data:",
            'connect-src '.implode(' ', $connectSources),
        ]);
    }

    /** @return array{http: string, ws: string}|null */
    private function resolveViteHotOrigin(): ?array
    {
        if (! app()->isLocal() || ! Vite::isRunningHot()) {
            return null;
        }

        $hotUrl = trim((string) @file_get_contents(Vite::hotFile()));
        $parts = parse_url($hotUrl);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $port = isset($parts['port']) ? ':'.$parts['port'] : '';
        $wsScheme = $parts['scheme'] === 'https' ? 'wss' : 'ws';

        return [
            'http' => $parts['scheme'].'://'.$parts['host'].$port,
            'ws' => $wsScheme.'://'.$parts['host'].$port,
        ];
    }
}
