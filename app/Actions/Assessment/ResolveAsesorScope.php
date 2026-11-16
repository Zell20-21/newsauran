<?php

namespace App\Actions\Assessment;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ResolveAsesorScope
{
    /**
     * Classify a non-Kwarran staff user into 'admin' or 'asesor'.
     * Supports both seeded levels (1=admin, 2=asesor_tergiat, 4=sauran.asesor*)
     * and legacy kwarcab_dbsauran levels (1/2/3=admin, 4=asesor).
     */
    public static function classifyStaffRole(int $levelUser, string $loginUser): string
    {
        $loginLower = Str::lower(trim($loginUser));
        $isAdmin = $levelUser === 1
            || $levelUser === 3
            || ($levelUser === 2 && ! str_contains($loginLower, 'asesor'));

        return $isAdmin ? 'admin' : 'asesor';
    }

    /**
     * Parse comma-separated instansi IDs stored in app_md_user.filter3.
     * Returns null when empty/unrestricted; returns [] when explicitly non-empty but contains no valid IDs (fail closed).
     *
     * @return list<int>|null
     */
    public static function parseFilterIds(?string $filter3): ?array
    {
        $trimmed = trim((string) ($filter3 ?? ''));
        if ($trimmed === '') {
            return null;
        }

        $ids = [];
        foreach (explode(',', $trimmed) as $token) {
            $val = trim($token);
            if ($val !== '' && ctype_digit($val) && (int) $val > 0) {
                $ids[] = (int) $val;
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * Format instansi IDs into canonical sorted CSV for app_md_user.filter3.
     *
     * @param  list<int>  $ids
     */
    public static function formatFilterIds(array $ids): string
    {
        $clean = array_values(array_unique(array_filter(array_map('intval', $ids), fn (int $id): bool => $id > 0)));
        sort($clean);

        return implode(',', $clean);
    }

    /**
     * Resolve allowed Kwartir Ranting instansi IDs live from app_md_user (fallback to principal session).
     *
     * @param  array<string, mixed>  $principal
     * @return list<int>|null
     */
    public function allowedInstansiIdsForPrincipal(array $principal): ?array
    {
        $userId = isset($principal['id']) && is_numeric($principal['id']) ? (int) $principal['id'] : null;
        $username = trim((string) ($principal['username'] ?? ''));

        if ($userId !== null || $username !== '') {
            $query = DB::table('app_md_user');
            if ($userId !== null) {
                $query->where('id_user', $userId);
            } else {
                $query->where('login_user', $username);
            }

            $user = $query->first(['id_user', 'filter3', 'flag_del']);
            if ($user !== null) {
                if ((int) ($user->flag_del ?? 0) === 1) {
                    return [];
                }

                return self::parseFilterIds($user->filter3 ?? null);
            }
        }

        if (array_key_exists('assigned_instansi_ids', $principal) && is_array($principal['assigned_instansi_ids'])) {
            return array_values(array_unique(array_filter(
                array_map('intval', $principal['assigned_instansi_ids']),
                fn (int $id): bool => $id > 0,
            )));
        }

        return null;
    }

    /**
     * Resolve active Kwarran instansi IDs matching comma-separated Kwarran names from penugasan text.
     *
     * @return list<int>
     */
    public function resolveKwarranIdsByNames(string $kwarransText): array
    {
        $tokens = array_values(array_filter(array_map('trim', explode(',', $kwarransText))));
        if ($tokens === []) {
            return [];
        }

        $instansis = DB::table('app_md_instansi')
            ->where('cat_instansi', 'KWARRAN')
            ->where('status_aktif', 'AKTIF')
            ->where('flag_del', 0)
            ->get(['id_instansi', 'name_instansi', 'code_instansi']);

        $lookup = [];
        foreach ($instansis as $instansi) {
            $normalized = $this->normalizeKwarranKey((string) $instansi->name_instansi);
            $lookup[$normalized] = (int) $instansi->id_instansi;
        }

        $ids = [];
        foreach ($tokens as $token) {
            $key = $this->normalizeKwarranKey($token);
            if ($key !== '' && isset($lookup[$key])) {
                $ids[] = $lookup[$key];
            }
        }

        $unique = array_values(array_unique($ids));
        sort($unique);

        return $unique;
    }

    /**
     * Format instansi IDs into canonical uppercase comma-separated names for app_md_penugasan_asesor.
     *
     * @param  list<int>  $instansiIds
     */
    public function formatKwarranNamesByIds(array $instansiIds): string
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $instansiIds), fn (int $id): bool => $id > 0)));
        if ($cleanIds === []) {
            return '';
        }

        $names = DB::table('app_md_instansi')
            ->where('cat_instansi', 'KWARRAN')
            ->where('flag_del', 0)
            ->whereIn('id_instansi', $cleanIds)
            ->orderBy('name_instansi')
            ->pluck('name_instansi')
            ->all();

        $districts = [];
        foreach ($names as $index => $name) {
            $upper = Str::upper(trim((string) $name));
            $short = trim((string) preg_replace('/^KWARRAN\s+/i', '', $upper));
            if ($index === 0) {
                $districts[] = 'KWARRAN '.$short;
            } else {
                $districts[] = $short;
            }
        }

        return implode(', ', $districts);
    }

    /**
     * Recompute and persist app_md_user.filter3 from all active penugasan linked to this user.
     */
    public function syncUserFilterFromAssignments(int $userId): string
    {
        if (! Schema::hasTable('app_md_penugasan_asesor') || ! Schema::hasColumn('app_md_penugasan_asesor', 'id_asesor_user')) {
            return '';
        }

        $rows = DB::table('app_md_penugasan_asesor')
            ->where('id_asesor_user', $userId)
            ->where('flag_del', 0)
            ->get(['kwarrans']);

        $allIds = [];
        foreach ($rows as $row) {
            foreach ($this->resolveKwarranIdsByNames((string) $row->kwarrans) as $id) {
                $allIds[] = $id;
            }
        }

        $filterValue = self::formatFilterIds($allIds);
        DB::table('app_md_user')
            ->where('id_user', $userId)
            ->update(['filter3' => $filterValue]);

        return $filterValue;
    }

    private function normalizeKwarranKey(string $rawName): string
    {
        $clean = Str::upper(trim($rawName));
        $clean = (string) preg_replace('/^KWARRAN[\s._-]+/i', '', $clean);

        return (string) preg_replace('/\s+/', ' ', trim($clean));
    }
}
