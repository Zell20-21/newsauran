<?php

namespace App\Http\Controllers;

use App\Actions\Authentication\AuthenticateSauranAccount;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class AuthSessionController extends Controller
{
    public function store(LoginRequest $request, AuthenticateSauranAccount $authenticate): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $authenticated = $authenticate->handle($validated);
        } catch (Throwable $exception) {
            report($exception);

            abort(503, 'Layanan autentikasi sedang tidak tersedia. Coba kembali beberapa saat lagi.');
        }

        if ($authenticated === null) {
            $role = $validated['role'];
            $message = $role === 'asesor'
                ? 'Nama pengguna atau kata sandi penilai tidak sesuai.'
                : 'Kwartir Ranting atau kode PIN tidak sesuai.';

            return back()->withInput()->with('login_feedback', [
                'success' => false,
                'message' => $message,
                'role' => $role,
            ]);
        }

        $request->session()->regenerate();
        $role = $authenticated['role'];
        $principal = $authenticated['principal'];
        $request->session()->put([
            'user_role' => $role,
            $role => $principal,
            'login_feedback' => [
                'success' => true,
                'message' => $role === 'asesor'
                    ? 'Berhasil masuk sebagai Tim Penilai ('.$principal['name'].').'
                    : 'Berhasil masuk ke Dashboard SAURAN: '.$principal['name'],
                'role' => $role,
            ],
        ]);

        return $role === 'asesor'
            ? redirect()->route('desk', ['cmode' => '2026_final'])
            : redirect()->route('desk');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('toast', 'Berhasil keluar dari sistem.');
    }
}
