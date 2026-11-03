<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSauranAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $hasKwarranSession = $request->session()->has('kwarran');
        $hasAsesorSession = $request->session()->has('asesor');

        if (!$hasKwarranSession && !$hasAsesorSession) {
            if ($request->expectsJson() || $request->is('*/eviden')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi Anda telah berakhir atau belum masuk. Silakan masuk terlebih dahulu.',
                ], 401);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Sesi Anda telah berakhir atau belum masuk. Silakan masuk terlebih dahulu.',
                'role' => 'kwarran',
            ]);
        }

        /** @var \Symfony\Component\HttpFoundation\Response $response */
        $response = $next($request);

        // Prevent BFCache / sensitive page caching in browser
        $response->headers->set('Cache-Control', 'no-cache, private, no-store, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}

