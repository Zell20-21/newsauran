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
                : 'Kwartir Ranting atau kata sandi tidak sesuai.';

            return back()->withInput()->with('login_feedback', [
                'success' => false,
                'message' => $message,
                'role' => $role,
            ]);
        }

        $request->session()->regenerate();
        $request->session()->forget([
            'kwarran',
            'asesor',
            'admin',
            'admin_dashboard_periode',
            'admin_dashboard_kwartir',
            'admin_dashboard_score_type',
            'admin_verification_kwarran',
        ]);
        $role = $authenticated['role'];
        $principal = $authenticated['principal'];
        $username = strtolower((string) ($principal['username'] ?? ''));
        $name = trim((string) ($principal['name'] ?? ''));

        $isSuperAdmin = ($role === 'admin' && ($username === 'superadmin' || str_contains(strtolower($name), 'super')));

        if ($isSuperAdmin) {
            $welcomeMessage = 'Berhasil masuk sebagai Super Administrator.';
        } elseif ($role === 'admin') {
            $welcomeMessage = $name !== '' ? 'Berhasil masuk sebagai Administrator ('.$name.').' : 'Berhasil masuk sebagai Administrator.';
        } elseif ($role === 'asesor') {
            $welcomeMessage = $name !== '' ? 'Berhasil masuk sebagai Tim Penilai ('.$name.').' : 'Berhasil masuk sebagai Tim Penilai.';
        } else {
            $welcomeMessage = str_starts_with($name, 'Kwarran')
                ? 'Berhasil masuk sebagai '.$name.'.'
                : 'Berhasil masuk sebagai Kwarran '.$name.'.';
        }

        $request->session()->put([
            'user_role' => $role,
            $role => $principal,
            'login_feedback' => [
                'success' => true,
                'message' => $welcomeMessage,
                'role' => $role,
            ],
        ]);

        return ($role === 'admin' ? redirect()->route('admin') : redirect()->route('desk'))
            ->with('toast', $welcomeMessage);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('toast', 'Berhasil keluar dari sistem.');
    }
}
