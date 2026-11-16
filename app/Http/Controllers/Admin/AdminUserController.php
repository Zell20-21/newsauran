<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Assessment\ResolveAsesorScope;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /** @var array<string, string> */
    private const NO_STORE_HEADERS = [
        'Cache-Control' => 'no-cache, private, no-store, must-revalidate',
        'Pragma' => 'no-cache',
    ];

    public function store(Request $request): JsonResponse
    {
        if ($denied = $this->ensureAdmin($request)) {
            return $denied;
        }

        $validated = $request->validate([
            'name_user' => ['required', 'string', 'max:150'],
            'login_user' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/\A[a-zA-Z0-9._-]+\z/',
                Rule::unique('app_md_user', 'login_user'),
            ],
            'role_type' => ['required', 'string', Rule::in(['admin', 'asesor'])],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'assigned_instansi_ids' => ['nullable', 'array'],
            'assigned_instansi_ids.*' => ['integer', 'min:1'],
        ]);

        $roleType = (string) $validated['role_type'];
        $assignedIds = $roleType === 'asesor'
            ? $this->filterValidKwarranIds($validated['assigned_instansi_ids'] ?? [])
            : [];
        $filter3 = $roleType === 'asesor' ? ResolveAsesorScope::formatFilterIds($assignedIds) : '';

        $newId = DB::transaction(function () use ($validated, $roleType, $filter3): int {
            $nextId = ((int) DB::table('app_md_user')->max('id_user')) + 1;
            $username = trim((string) $validated['login_user']);

            DB::table('app_md_user')->insert([
                'id_user' => max(1, $nextId),
                'name_user' => trim((string) $validated['name_user']),
                'gelar_dpn' => '',
                'gelar_blk' => '',
                'login_user' => $username,
                'pswd' => Hash::make((string) $validated['password']),
                'level_user' => $roleType === 'admin' ? 1 : 4,
                'id_company' => 1,
                'id_branch' => 1,
                'nip_user' => '-',
                'id_golongan' => 1,
                'telp_user' => '-',
                'email_user' => $username.'@kwarcabbogor.id',
                'id_jabatan' => 1,
                'id_instansi' => 1,
                'id_bidang' => 1,
                'id_bidangsub' => 1,
                'comt_user' => $roleType === 'admin' ? 'Akun Administrator SAURAN' : 'Akun Tim Penilai (Asesor)',
                'flag_del' => 0,
                'islogin' => 0,
                'filter1' => 'DB',
                'filter2' => 'SHOW',
                'filter3' => $filter3,
            ]);

            return max(1, $nextId);
        });

        $created = DB::table('app_md_user')->where('id_user', $newId)->first();

        return response()->json([
            'success' => true,
            'message' => 'Akun pengguna berhasil dibuat.',
            'data' => $this->formatUser($created, $this->currentAdminId($request)),
        ], 201, self::NO_STORE_HEADERS);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        if ($denied = $this->ensureAdmin($request)) {
            return $denied;
        }

        $user = DB::table('app_md_user')->where('id_user', $id)->where('flag_del', 0)->first();
        if ($user === null) {
            return response()->json([
                'success' => false,
                'message' => 'Akun pengguna tidak ditemukan.',
            ], 404, self::NO_STORE_HEADERS);
        }

        $currentRoleKey = $this->resolveRoleKey($user);
        $minPasswordLength = $currentRoleKey === 'kwarran' ? 4 : 6;

        $validated = $request->validate([
            'name_user' => ['required', 'string', 'max:150'],
            'login_user' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/\A[a-zA-Z0-9._-]+\z/',
                Rule::unique('app_md_user', 'login_user')->ignore($id, 'id_user'),
            ],
            'role_type' => ['required', 'string', Rule::in(['admin', 'asesor', 'kwarran'])],
            'password' => ['nullable', 'string', 'min:'.$minPasswordLength, 'max:255'],
            'assigned_instansi_ids' => ['nullable', 'array'],
            'assigned_instansi_ids.*' => ['integer', 'min:1'],
        ]);

        $requestedRole = (string) $validated['role_type'];
        $currentAdminId = $this->currentAdminId($request);

        if ($id === $currentAdminId && $requestedRole !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat mengubah peran akun Administrator yang sedang digunakan.',
            ], 422, self::NO_STORE_HEADERS);
        }

        if ($currentRoleKey === 'kwarran' && $requestedRole !== 'kwarran') {
            return response()->json([
                'success' => false,
                'message' => 'Peran akun operator Kwartir Ranting tidak dapat diubah menjadi akun staf.',
            ], 422, self::NO_STORE_HEADERS);
        }

        $updateData = [
            'name_user' => trim((string) $validated['name_user']),
            'login_user' => trim((string) $validated['login_user']),
        ];

        $newPasswordHash = null;
        if (! empty($validated['password'])) {
            $newPasswordHash = Hash::make((string) $validated['password']);
            $updateData['pswd'] = $newPasswordHash;
        }

        if ($currentRoleKey !== 'kwarran') {
            $updateData['level_user'] = $requestedRole === 'admin' ? 1 : 4;
            if ($requestedRole === 'asesor' && $request->has('assigned_instansi_ids')) {
                $validIds = $this->filterValidKwarranIds($validated['assigned_instansi_ids'] ?? []);
                $updateData['filter3'] = ResolveAsesorScope::formatFilterIds($validIds);
            } elseif ($requestedRole === 'admin') {
                $updateData['filter3'] = '';
            }
        }

        DB::transaction(function () use ($id, $user, $updateData, $currentRoleKey, $newPasswordHash): void {
            DB::table('app_md_user')->where('id_user', $id)->update($updateData);

            if ($currentRoleKey === 'kwarran' && $newPasswordHash !== null && (int) $user->id_instansi > 0) {
                DB::table('app_md_instansi')
                    ->where('id_instansi', (int) $user->id_instansi)
                    ->update(['st_pswd' => $newPasswordHash]);
            }
        });

        $updated = DB::table('app_md_user')->where('id_user', $id)->first();

        return response()->json([
            'success' => true,
            'message' => 'Data akun pengguna berhasil diperbarui.',
            'data' => $this->formatUser($updated, $currentAdminId),
        ], 200, self::NO_STORE_HEADERS);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        if ($denied = $this->ensureAdmin($request)) {
            return $denied;
        }

        $currentAdminId = $this->currentAdminId($request);
        if ($id === $currentAdminId) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menonaktifkan akun yang sedang aktif digunakan.',
            ], 422, self::NO_STORE_HEADERS);
        }

        $user = DB::table('app_md_user')->where('id_user', $id)->where('flag_del', 0)->first();
        if ($user === null) {
            return response()->json([
                'success' => false,
                'message' => 'Akun pengguna tidak ditemukan.',
            ], 404, self::NO_STORE_HEADERS);
        }

        if ($this->resolveRoleKey($user) === 'admin') {
            $kwarranInstansiIds = DB::table('app_md_instansi')
                ->where('cat_instansi', 'KWARRAN')
                ->where('flag_del', 0)
                ->pluck('id_instansi')
                ->map(fn ($instId): int => (int) $instId)
                ->all();

            $staffUsers = DB::table('app_md_user')
                ->where('flag_del', 0)
                ->get(['id_user', 'login_user', 'level_user', 'id_instansi']);

            $activeAdminCount = $staffUsers
                ->filter(fn (object $u): bool => ! in_array((int) $u->id_instansi, $kwarranInstansiIds, true)
                    && ResolveAsesorScope::classifyStaffRole((int) $u->level_user, (string) $u->login_user) === 'admin')
                ->count();

            if ($activeAdminCount <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Minimal harus ada satu akun Administrator aktif dalam sistem.',
                ], 422, self::NO_STORE_HEADERS);
            }
        }

        DB::transaction(function () use ($id): void {
            DB::table('app_md_user')->where('id_user', $id)->update(['flag_del' => 1]);

            if (Schema::hasTable('app_md_penugasan_asesor') && Schema::hasColumn('app_md_penugasan_asesor', 'id_asesor_user')) {
                DB::table('app_md_penugasan_asesor')
                    ->where('id_asesor_user', $id)
                    ->update(['id_asesor_user' => null, 'tgl_data' => now()]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Akun pengguna berhasil dinonaktifkan.',
            'id' => $id,
        ], 200, self::NO_STORE_HEADERS);
    }

    /** @return array<string, mixed> */
    public static function formatUserRecord(object $user, ?string $instansiName, int $currentAdminId): array
    {
        $roleKey = self::classifyRole($user, $instansiName !== null);
        $assignedIds = $roleKey === 'asesor'
            ? (ResolveAsesorScope::parseFilterIds($user->filter3 ?? null) ?? [])
            : [];

        $roleLabel = match ($roleKey) {
            'admin' => 'Administrator',
            'kwarran' => 'Operator Kwarran',
            default => 'Tim Penilai (Asesor)',
        };

        return [
            'id' => (int) $user->id_user,
            'name' => (string) $user->name_user,
            'username' => (string) $user->login_user,
            'role_key' => $roleKey,
            'role_label' => $roleLabel,
            'level' => (int) $user->level_user,
            'id_instansi' => (int) $user->id_instansi,
            'instansi_name' => $instansiName ?? 'Kwartir Cabang Bogor',
            'filter3' => (string) ($user->filter3 ?? ''),
            'assigned_ids' => $assignedIds,
            'assigned_count' => count($assignedIds),
            'is_self' => (int) $user->id_user === $currentAdminId,
        ];
    }

    private function formatUser(object $user, int $currentAdminId): array
    {
        $instansiName = null;
        if ((int) $user->id_instansi > 0) {
            $instansiName = DB::table('app_md_instansi')
                ->where('id_instansi', (int) $user->id_instansi)
                ->where('cat_instansi', 'KWARRAN')
                ->where('flag_del', 0)
                ->value('name_instansi');
        }

        return self::formatUserRecord($user, $instansiName !== null ? (string) $instansiName : null, $currentAdminId);
    }

    private function resolveRoleKey(object $user): string
    {
        $isKwarran = (int) $user->id_instansi > 0
            && DB::table('app_md_instansi')
                ->where('id_instansi', (int) $user->id_instansi)
                ->where('cat_instansi', 'KWARRAN')
                ->where('flag_del', 0)
                ->exists();

        return self::classifyRole($user, $isKwarran);
    }

    private static function classifyRole(object $user, bool $isKwarranInstansi): string
    {
        if ($isKwarranInstansi) {
            return 'kwarran';
        }

        return ResolveAsesorScope::classifyStaffRole((int) $user->level_user, (string) $user->login_user);
    }

    /**
     * @param  array<int, mixed>  $rawIds
     * @return list<int>
     */
    private function filterValidKwarranIds(array $rawIds): array
    {
        $clean = array_values(array_unique(array_filter(array_map('intval', $rawIds), fn (int $id): bool => $id > 0)));
        if ($clean === []) {
            return [];
        }

        return DB::table('app_md_instansi')
            ->where('cat_instansi', 'KWARRAN')
            ->where('flag_del', 0)
            ->whereIn('id_instansi', $clean)
            ->pluck('id_instansi')
            ->map(fn ($id): int => (int) $id)
            ->all();
    }

    private function currentAdminId(Request $request): int
    {
        $sessionUser = $request->session()->get('admin');

        return (int) ($sessionUser['id_user'] ?? $sessionUser['id'] ?? 0);
    }

    private function ensureAdmin(Request $request): ?JsonResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Sesi admin diperlukan.',
            ], 403, self::NO_STORE_HEADERS);
        }

        return null;
    }
}
