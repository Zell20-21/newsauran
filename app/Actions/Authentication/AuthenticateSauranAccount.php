<?php

namespace App\Actions\Authentication;

use App\Actions\Assessment\ResolveAsesorScope;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthenticateSauranAccount
{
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
