<?php

namespace App\Actions\Authentication;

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
        return $credentials['role'] === 'asesor'
            ? $this->authenticateAsesor($credentials)
            : $this->authenticateKwarran($credentials);
    }

    /**
     * @param  array<string, mixed>  $credentials
     * @return array{role: string, principal: array<string, mixed>}|null
     */
    private function authenticateAsesor(array $credentials): ?array
    {
        $user = DB::table('app_md_user')
            ->where(function ($query) use ($credentials): void {
                $query->where('login_user', $credentials['username'])
                    ->orWhere('name_user', $credentials['username']);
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

        return [
            'role' => 'asesor',
            'principal' => [
                'id' => (int) $user->id_user,
                'username' => (string) $user->login_user,
                'name' => (string) $user->name_user,
                'level' => (int) $user->level_user,
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $credentials
     * @return array{role: string, principal: array<string, mixed>}|null
     */
    private function authenticateKwarran(array $credentials): ?array
    {
        $rawId = (string) $credentials['kwarran_id'];
        $cleanedCode = Str::of($rawId)
            ->lower()
            ->replace(['kwarran.', 'kwarran_'], '')
            ->toString();

        $instansi = DB::table('app_md_instansi')
            ->where(function ($query) use ($rawId, $cleanedCode): void {
                $query->where('id_instansi', $rawId)
                    ->orWhere('code_instansi', 'kwarran_'.$cleanedCode)
                    ->orWhere('code_instansi', $rawId);
            })
            ->where('cat_instansi', 'KWARRAN')
            ->where('status_aktif', 'AKTIF')
            ->where('flag_del', 0)
            ->first();

        if ($instansi === null) {
            return null;
        }

        $user = DB::table('app_md_user')
            ->where('id_instansi', $instansi->id_instansi)
            ->where('flag_del', 0)
            ->first();

        $passcode = (string) $credentials['passcode'];
        $valid = $this->verifyPassword(
            $passcode,
            (string) $instansi->st_pswd,
            fn (string $hash) => DB::table('app_md_instansi')
                ->where('id_instansi', $instansi->id_instansi)
                ->update(['st_pswd' => $hash]),
        );

        if (! $valid && $user !== null) {
            $valid = $this->verifyPassword(
                $passcode,
                (string) $user->pswd,
                fn (string $hash) => DB::table('app_md_user')
                    ->where('id_user', $user->id_user)
                    ->update(['pswd' => $hash]),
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
        $passwordInfo = password_get_info($stored);

        if (($passwordInfo['algoName'] ?? 'unknown') !== 'unknown') {
            if (! Hash::check($plain, $stored)) {
                return false;
            }

            if (Hash::needsRehash($stored)) {
                $upgrade(Hash::make($plain));
            }

            return true;
        }

        // Legacy MD5 remains only for one-login migration; remove after every account has been rehashed.
        if (preg_match('/\A[a-f0-9]{32}\z/i', $stored) !== 1
            || ! hash_equals(Str::lower($stored), md5($plain))) {
            return false;
        }

        $upgrade(Hash::make($plain));

        return true;
    }
}
