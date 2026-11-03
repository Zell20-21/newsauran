<?php

namespace App\Http\Controllers;

use App\Support\SauranData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'metadata' => SauranData::getMetadata(),
            'workflow' => SauranData::getWorkflow(),
            'categories' => SauranData::getCategories(),
            'indicators' => SauranData::getIndicators(),
            'kwarranList' => SauranData::getKwarranList(),
            'zones' => SauranData::getZones(),
            'committee' => SauranData::getCommittee(),
            'faqs' => SauranData::getFaqs(),
        ]);
    }

    public function login(Request $request)
    {
        $role = $request->input('role', 'kwarran');

        if ($role === 'asesor') {
            $validated = $request->validate([
                'username' => 'required|string|min:3',
                'password' => 'required|string|min:4',
            ], [
                'username.required' => 'Nama pengguna wajib diisi.',
                'username.min' => 'Nama pengguna minimal :min karakter.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal :min karakter.',
            ]);

            $user = null;
            try {
                // Parameterized query: zero SQL injection risk
                $user = DB::table('app_md_user')
                    ->where(function ($q) use ($validated) {
                        $q->where('login_user', $validated['username'])
                          ->orWhere('name_user', $validated['username']);
                    })
                    ->where('flag_del', 0)
                    ->whereIn('level_user', [1, 2, 3, 4])
                    ->first();
            } catch (\Throwable $e) {
                // DB error handling
            }

            $passHash = md5($validated['password']);
            $isPassValid = $user && (
                $user->pswd === $passHash 
                || $user->pswd === $validated['password']
            );

            if (!$isPassValid) {
                return back()->withInput()->with('login_feedback', [
                    'success' => false,
                    'message' => 'Nama pengguna atau kata sandi penilai tidak sesuai.',
                    'role' => 'asesor',
                ]);
            }

            $request->session()->regenerate();

            session([
                'user_role' => 'asesor',
                'asesor' => [
                    'id' => $user->id_user,
                    'username' => $user->login_user,
                    'name' => $user->name_user,
                    'level' => $user->level_user,
                ],
                'login_feedback' => [
                    'success' => true,
                    'message' => 'Berhasil masuk sebagai Tim Penilai (' . $user->name_user . ').',
                    'role' => 'asesor',
                ],
            ]);

            return redirect()->route('desk', ['cmode' => '2026_final']);
        }

        $validated = $request->validate([
            'kwarran_id' => 'required',
            'passcode' => 'required|string|min:3',
        ], [
            'kwarran_id.required' => 'Kwartir Ranting wajib dipilih.',
            'passcode.required' => 'Kode PIN/Passcode wajib diisi.',
            'passcode.min' => 'Kode PIN/Passcode minimal :min karakter.',
        ]);

        $rawKwarranId = $validated['kwarran_id'];
        $cleanedCode = str_replace(['kwarran.', 'kwarran_'], '', strtolower($rawKwarranId));

        $instansi = null;
        $userKwarran = null;
        try {
            // Parameterized query: zero SQL injection risk
            $instansi = DB::table('app_md_instansi')
                ->where(function ($q) use ($rawKwarranId, $cleanedCode) {
                    $q->where('id_instansi', $rawKwarranId)
                      ->orWhere('code_instansi', 'kwarran_' . $cleanedCode)
                      ->orWhere('code_instansi', $rawKwarranId);
                })
                ->where('cat_instansi', 'KWARRAN')
                ->where('flag_del', 0)
                ->first();

            if ($instansi) {
                $userKwarran = DB::table('app_md_user')
                    ->where('id_instansi', $instansi->id_instansi)
                    ->where('flag_del', 0)
                    ->first();
            }
        } catch (\Throwable $e) {
            // DB error handling
        }

        if (!$instansi) {
            return back()->withInput()->with('login_feedback', [
                'success' => false,
                'message' => 'Kwartir Ranting tidak ditemukan dalam sistem.',
                'role' => 'kwarran',
            ]);
        }

        $passHash = md5($validated['passcode']);
        $isValid = ($passHash === $instansi->st_pswd)
            || ($validated['passcode'] === $instansi->st_pswd)
            || ($userKwarran && ($passHash === $userKwarran->pswd || $validated['passcode'] === $userKwarran->pswd));

        if (!$isValid) {
            return back()->withInput()->with('login_feedback', [
                'success' => false,
                'message' => 'Kode PIN/Passcode Kwartir Ranting tidak sesuai.',
                'role' => 'kwarran',
            ]);
        }

        $request->session()->regenerate();

        $kwarranName = ucwords(strtolower($instansi->name_instansi));
        $kwarranKey = 'kwarran.' . str_replace('kwarran_', '', strtolower($instansi->code_instansi));

        session([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => $kwarranKey,
                'id_instansi' => (int) $instansi->id_instansi,
                'code' => (string) $instansi->code_instansi,
                'name' => $kwarranName,
                'district' => trim(str_ireplace('kwarran', '', $kwarranName)),
            ],
            'login_feedback' => [
                'success' => true,
                'message' => 'Berhasil masuk ke Dashboard SAURAN: ' . $kwarranName,
                'role' => 'kwarran',
            ],
        ]);

        return redirect()->route('desk');
    }
}
