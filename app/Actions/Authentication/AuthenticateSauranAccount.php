<?php

namespace App\Actions\Authentication;

use App\Actions\Assessment\ResolveAsesorScope;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthenticateSauranAccount
{
    /**
     * Re-verify that the current session principal has not been deactivated or demoted in the database.
     */
    public static function verifyActiveSession(Request $request): bool
    {
        $session = $request->session();
        $role = (string) $session->get('user_role', '');

        if ($role === '' && $session->has('admin')) {
            $role = 'admin';
        } elseif ($role === '' && $session->has('asesor')) {
            $role = 'asesor';
        } elseif ($role === '' && $session->has('kwarran')) {
            $role = 'kwarran';
        }

        if (! in_array($role, ['admin', 'asesor', 'kwarran'], true) || ! $session->has($role)) {
            return false;
        }

        $principal = (array) $session->get($role, []);

        if ($role === 'kwarran') {
            $instansiId = isset($principal['id_instansi']) && is_numeric($principal['id_instansi'])
                ? (int) $principal['id_instansi']
                : null;
            if ($instansiId !== null) {
                $instansi = DB::table('app_md_instansi')
                    ->where('id_instansi', $instansiId)
                    ->where('cat_instansi', 'KWARRAN')
                    ->first(['status_aktif', 'flag_del']);

                if ($instansi !== null && ((int) $instansi->flag_del !== 0 || strtoupper((string) $instansi->status_aktif) !== 'AKTIF')) {
                    $session->invalidate();
                    $session->regenerateToken();

                    return false;
                }
            }

            $userId = isset($principal['id_user']) && is_numeric($principal['id_user']) ? (int) $principal['id_user'] : null;
            if ($userId !== null) {
                $user = DB::table('app_md_user')->where('id_user', $userId)->first(['flag_del']);
                if ($user !== null && (int) $user->flag_del !== 0) {
                    $session->invalidate();
                    $session->regenerateToken();

                    return false;
                }
            }

            return true;
        }

        $username = trim((string) ($principal['username'] ?? ''));
        $rawId = $principal['id_user'] ?? $principal['id'] ?? null;
        $userId = is_numeric($rawId) ? (int) $rawId : null;

        $user = null;
        if ($username !== '') {
            $user = DB::table('app_md_user')
                ->where('login_user', $username)
                ->first(['id_user', 'login_user', 'name_user', 'level_user', 'flag_del', 'filter3']);
        } elseif ($userId !== null && $userId > 0) {
            $user = DB::table('app_md_user')
                ->where('id_user', $userId)
                ->first(['id_user', 'login_user', 'name_user', 'level_user', 'flag_del', 'filter3']);
        }

        if ($user === null) {
            return true;
        }

        if ((int) $user->flag_del !== 0) {
            $session->invalidate();
            $session->regenerateToken();

            return false;
        }

        $liveRole = ResolveAsesorScope::classifyStaffRole((int) $user->level_user, (string) $user->login_user);
        if ($role === 'admin' && $liveRole !== 'admin') {
            $session->forget('admin');
            $session->put('user_role', 'asesor');
            $session->put('asesor', [
                'id' => (int) $user->id_user,
                'username' => (string) $user->login_user,
                'name' => (string) $user->name_user,
                'level' => (int) $user->level_user,
                'assigned_instansi_ids' => ResolveAsesorScope::parseFilterIds($user->filter3 ?? null),
            ]);

            return true;
        }

        return true;
    }

    public static function hasActiveAdminSession(Request $request): bool
    {
        if (! self::verifyActiveSession($request)) {
            return false;
        }

        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        return $role === 'admin' && is_array($sessionUser) && $sessionUser !== [];
    }

    /**
     * @param  array<string, mixed>  $credentials
     * @return array{role: string, principal: array<string, mixed>}|null
     */
    public function handle(array $credentials): ?array
    {
        return in_array($credentials['role'] ?? '', ['asesor', 'admin', 'staff'], true)
            ? $this->authenticateStaff($credentials)
            : $this->authenticateKwarran($credentials);
    }

    /**
     * @param  array<string, mixed>  $credentials
     * @return array{role: string, principal: array<string, mixed>}|null
     */
    private function authenticateStaff(array $credentials): ?array
    {
        $rawUsername = trim($credentials['username']);
        $normalized = Str::lower(str_replace([' ', '_', '-'], '', $rawUsername));

        $user = DB::table('app_md_user')
            ->where(function ($query) use ($rawUsername, $normalized): void {
                $query->where('login_user', $rawUsername)
                    ->orWhereRaw('LOWER(REPLACE(REPLACE(login_user, "_", ""), "-", "")) = ?', [$normalized])
                    ->orWhere('name_user', $rawUsername);
            })
            ->where('flag_del', 0)
            ->whereIn('level_user', [1, 2, 3, 4])
            ->first();

        if ($user === null || ! $this->verifyPassword(
            $credentials['password'],
            (string) $user->pswd,
            fn (string $hash) => DB::table('app_md_user')
                ->where('id_user', $user->id_user)
                ->update(['pswd' => $hash]),
        )) {
            return null;
        }

        // Resolve Kwarran operator whenever id_instansi points to an active KWARRAN unit
        if ((int) $user->id_instansi > 0) {
            $instansi = DB::table('app_md_instansi')
                ->where('id_instansi', $user->id_instansi)
                ->where('cat_instansi', 'KWARRAN')
                ->where('status_aktif', 'AKTIF')
                ->where('flag_del', 0)
                ->first();

            if ($instansi !== null) {
                $name = Str::of((string) $instansi->name_instansi)->lower()->title()->toString();

                return [
                    'role' => 'kwarran',
                    'principal' => [
                        'id' => 'kwarran.'.Str::of((string) $instansi->code_instansi)
                            ->lower()
                            ->replace('kwarran_', '')
                            ->toString(),
                        'id_instansi' => (int) $instansi->id_instansi,
                        'id_user' => (int) $user->id_user,
                        'code' => (string) $instansi->code_instansi,
                        'name' => $name,
                        'district' => trim(Str::replaceFirst('Kwarran', '', $name)),
                    ],
                ];
            }
        }

        $level = (int) $user->level_user;
        $role = ResolveAsesorScope::classifyStaffRole($level, (string) $user->login_user);

        $principal = [
            'id' => (int) $user->id_user,
            'username' => (string) $user->login_user,
            'name' => (string) $user->name_user,
            'level' => $level,
        ];

        if ($role === 'asesor') {
            $principal['assigned_instansi_ids'] = ResolveAsesorScope::parseFilterIds($user->filter3 ?? null);
        }

        return [
            'role' => $role,
            'principal' => $principal,
        ];
    }

    /**
     * @param  array<string, mixed>  $credentials
     * @return array{role: string, principal: array<string, mixed>}|null
     */
    private function authenticateKwarran(array $credentials): ?array
    {
        $rawId = trim((string) $credentials['kwarran_id']);
        $cleanedCode = Str::of($rawId)
            ->lower()
            ->replace(['kwarran.', 'kwarran_'], '')
            ->toString();

        // 1. Resolve instansi directly from app_md_instansi table
        $instansi = DB::table('app_md_instansi')
            ->where(function ($query) use ($rawId, $cleanedCode): void {
                $query->where('id_instansi', $rawId)
                    ->orWhere('code_instansi', 'kwarran_'.$cleanedCode)
                    ->orWhere('code_instansi', $rawId)
                    ->orWhere('code_instansi', $cleanedCode)
                    ->orWhere('name_instansi', $rawId)
                    ->orWhereRaw('LOWER(name_instansi) = ?', [Str::lower($rawId)])
                    ->orWhereRaw('LOWER(name_instansi) = ?', ['kwarran '.Str::lower($cleanedCode)])
                    ->orWhereRaw("LOWER(REPLACE(name_instansi, ' ', '')) = ?", [Str::lower(str_replace(' ', '', $rawId))]);
            })
            ->where('cat_instansi', 'KWARRAN')
            ->where('status_aktif', 'AKTIF')
            ->where('flag_del', 0)
            ->first();

        // 2. Resolve via app_md_user if username was passed
        $user = null;
        if ($instansi === null) {
            $userByLogin = DB::table('app_md_user')
                ->where(function ($query) use ($rawId, $cleanedCode): void {
                    $query->where('login_user', $rawId)
                        ->orWhere('login_user', 'kwarran_'.$cleanedCode)
                        ->orWhere('login_user', $cleanedCode);
                })
                ->where('flag_del', 0)
                ->first();

            if ($userByLogin && $userByLogin->id_instansi > 0) {
                $instansi = DB::table('app_md_instansi')
                    ->where('id_instansi', $userByLogin->id_instansi)
                    ->where('cat_instansi', 'KWARRAN')
                    ->where('status_aktif', 'AKTIF')
                    ->where('flag_del', 0)
                    ->first();
                $user = $userByLogin;
            }
        }

        if ($instansi === null) {
            return null;
        }

        if ($user === null) {
            $user = DB::table('app_md_user')
                ->where('id_instansi', $instansi->id_instansi)
                ->where('flag_del', 0)
                ->first();
        }

        $passcode = (string) $credentials['passcode'];

        // 3. Verify against app_md_instansi.st_pswd from database
        $valid = false;
        if (! empty($instansi->st_pswd)) {
            $valid = $this->verifyPassword(
                $passcode,
                (string) $instansi->st_pswd,
                function (string $hash) use ($instansi, $user): void {
                    DB::table('app_md_instansi')
                        ->where('id_instansi', $instansi->id_instansi)
                        ->update(['st_pswd' => $hash]);

                    if ($user !== null) {
                        DB::table('app_md_user')
                            ->where('id_user', $user->id_user)
                            ->update(['pswd' => $hash]);
                    }
                },
            );
        }

        // 4. Verify against app_md_user.pswd from database
        if (! $valid && $user !== null && ! empty($user->pswd)) {
            $valid = $this->verifyPassword(
                $passcode,
                (string) $user->pswd,
                function (string $hash) use ($instansi, $user): void {
                    DB::table('app_md_user')
                        ->where('id_user', $user->id_user)
                        ->update(['pswd' => $hash]);

                    DB::table('app_md_instansi')
                        ->where('id_instansi', $instansi->id_instansi)
                        ->update(['st_pswd' => $hash]);
                },
            );
        }

        if (! $valid) {
            return null;
        }

        $name = Str::of((string) $instansi->name_instansi)->lower()->title()->toString();

        return [
            'role' => 'kwarran',
            'principal' => [
                'id' => 'kwarran.'.Str::of((string) $instansi->code_instansi)
                    ->lower()
                    ->replace('kwarran_', '')
                    ->toString(),
                'id_instansi' => (int) $instansi->id_instansi,
                'id_user' => $user?->id_user !== null ? (int) $user->id_user : null,
                'code' => (string) $instansi->code_instansi,
                'name' => $name,
                'district' => trim(Str::replaceFirst('Kwarran', '', $name)),
            ],
        ];
    }

    private function verifyPassword(string $plain, string $stored, Closure $upgrade): bool
    {
        $plain = trim((string) $plain);
        $stored = trim((string) $stored);

        if ($stored === '' || $plain === '') {
            return false;
        }

        // 1. Bcrypt / Argon2 hash from database
        $passwordInfo = password_get_info($stored);
        if (($passwordInfo['algoName'] ?? 'unknown') !== 'unknown') {
            if (Hash::check($plain, $stored)) {
                if (Hash::needsRehash($stored)) {
                    $upgrade(Hash::make($plain));
                }

                return true;
            }
        }

        // 2. Legacy MD5 hash from database (32-character hex)
        if (preg_match('/\A[a-f0-9]{32}\z/i', $stored) === 1
            && hash_equals(Str::lower($stored), md5($plain))) {
            $upgrade(Hash::make($plain));

            return true;
        }

        return false;
    }
}
