<?php

namespace App\Actions\Assessment;

use App\Http\Controllers\AdminController;
use App\Models\Periode;
use App\Models\SysConfig;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveEvidence
{
    public function __construct(
        private readonly ResolveAsesorScope $scopeResolver = new ResolveAsesorScope,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $principal
     * @return array<string, mixed>
     */
    public function handle(array $data, string $role, array $principal): array
    {
        $isAsesor = in_array($role, ['asesor', 'admin'], true);
        $instansi = $this->resolveInstansi($data, $role, $principal);
        $requestedYear = isset($data['periode']) && is_numeric($data['periode']) ? (int) $data['periode'] : null;

        if ($requestedYear !== null) {
            $periode = DB::table('app_md_periode')
                ->where('flag_del', 0)
                ->where('th_periode', $requestedYear)
                ->orderByDesc('id_periode')
                ->first();
        } else {
            $periode = Periode::resolveWithAvailable()['selected'];
        }

        if ($periode === null) {
            throw ValidationException::withMessages([
                'periode' => ['Periode penilaian yang dipilih tidak tersedia.'],
            ]);
        }

        [$bidang, $indicator] = $this->resolveIndicator($data);
        $mode = (string) ($data['mode'] ?? ($isAsesor ? 'asesor' : 'mandiri'));
        $isVerification = in_array($mode, ['asesor', 'akhir'], true);

        if ($role === 'asesor' && ! $isVerification) {
            throw ValidationException::withMessages([
                'mode' => ['Tim Penilai (Asesor) hanya dapat menyimpan evaluasi verifikasi.'],
            ]);
        }

        if ($role === 'kwarran' && $isVerification) {
            throw new AuthorizationException('Akun Kwartir Ranting tidak berhak mengubah penilaian verifikasi asesor.');
        }

        $bobotIndikator = max(0.0, round((float) $indicator->bobot_indikator, 2));

        if ($isVerification) {
            if (! SysConfig::isVerifikasiModeOpen()) {
                throw ValidationException::withMessages([
                    'mode' => ['Mode Verifikasi Asesor sedang ditutup oleh Administrator Kwarcab.'],
                ]);
            }

            $volume = $this->resolveValidatedVolume($data['val_jum1'] ?? $data['volume'] ?? 0, 'val_jum1');
            $nilai = round($volume * ($bobotIndikator / 100.0), 2);
            $rolePayload = [
                'jum_nilai1' => $volume,
                'val_nilai1' => $nilai,
                'note_asesor' => (string) ($data['val_note1'] ?? ''),
            ];
        } else {
            if (! SysConfig::isEntryModeOpen()) {
                throw ValidationException::withMessages([
                    'mode' => ['Mode Entry Eviden sedang ditutup oleh Administrator Kwarcab.'],
                ]);
            }

            $volume = $this->resolveValidatedVolume($data['val_jum'] ?? $data['volume'] ?? 0, 'val_jum');
            $nilai = round($volume * ($bobotIndikator / 100.0), 2);
            $rolePayload = [
                'jum_nilai0' => $volume,
                'val_nilai0' => $nilai,
                'url_eviden' => (string) ($data['val_url'] ?? $data['file_link'] ?? ''),
                'note_eviden' => (string) ($data['val_note'] ?? $data['description'] ?? ''),
            ];
        }

        $actorId = $isAsesor ? ($principal['id'] ?? null) : ($principal['id_user'] ?? null);

        DB::transaction(function () use (
            $instansi,
            $periode,
            $bidang,
            $indicator,
            $rolePayload,
            $actorId,
        ): void {
            $key = [
                'id_instansi' => (int) $instansi->id_instansi,
                'id_indikator' => (int) $indicator->id_indikator,
                'id_periode' => (int) $periode->id_periode,
            ];
            $payload = array_merge($key, [
                'id_bidang' => (int) $bidang->id_bidang,
                'jum_nilai0' => 0.0,
                'val_nilai0' => 0.0,
                'jum_nilai1' => 0.0,
                'val_nilai1' => 0.0,
                'url_eviden' => '',
                'note_eviden' => '',
                'note_asesor' => '',
                'tgl_data' => now(),
                'flag_del' => 0,
            ], $rolePayload);

            if ($actorId !== null) {
                $payload['id_user'] = (int) $actorId;
            }

            $updates = array_values(array_unique(array_merge(
                ['id_bidang', 'tgl_data', 'flag_del'],
                array_keys($rolePayload),
                $actorId !== null ? ['id_user'] : [],
            )));

            DB::table('app_md_penilaian')->upsert(
                [$payload],
                ['id_instansi', 'id_indikator', 'id_periode'],
                $updates,
            );
        }, attempts: 3);

        Cache::forget(AdminController::LEADERBOARD_CACHE_KEY);
        Cache::forget(AdminController::leaderboardCacheKey((int) $periode->id_periode));

        return [
            'id_instansi' => (int) $instansi->id_instansi,
            'id_bidang' => (int) $bidang->id_bidang,
            'id_indikator' => (int) $indicator->id_indikator,
            'id_periode' => (int) $periode->id_periode,
            'volume' => $volume,
            'nilai' => $nilai,
            'bobot' => $bobotIndikator,
        ];
    }

    private function resolveValidatedVolume(mixed $rawValue, string $field): float
    {
        $volume = round((float) $rawValue, 2);
        if ($volume < 0.0 || $volume > 100000.0) {
            throw ValidationException::withMessages([
                $field => ['Jumlah volume atau frekuensi harus berada pada rentang 0 sampai 100000.'],
            ]);
        }

        return $volume;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $principal
     */
    private function resolveInstansi(array $data, string $role, array $principal): object
    {
        $isStaff = in_array($role, ['asesor', 'admin'], true);
        $id = $isStaff ? ($data['kwarran_id'] ?? null) : ($principal['id_instansi'] ?? null);
        $instansi = DB::table('app_md_instansi')
            ->where('id_instansi', $id)
            ->where('cat_instansi', 'KWARRAN')
            ->where('status_aktif', 'AKTIF')
            ->where('flag_del', 0)
            ->first();

        if ($instansi === null) {
            throw ValidationException::withMessages([
                'kwarran_id' => ['Instansi Kwartir Ranting tidak valid.'],
            ]);
        }

        if ($role === 'asesor') {
            $allowedIds = $this->scopeResolver->allowedInstansiIdsForPrincipal($principal);
            if ($allowedIds !== null && ! in_array((int) $instansi->id_instansi, $allowedIds, true)) {
                throw new AuthorizationException('Anda tidak memiliki penugasan untuk menilai Kwartir Ranting ini.');
            }
        }

        return $instansi;
    }

    /** @param array<string, mixed> $data */
    private function resolveIndicator(array $data): array
    {
        $rawTab = (string) ($data['tab'] ?? $data['category_id']);
        $tabLower = strtolower(trim($rawTab));
        $tab = match ($tabLower) {
            'pramuka', 'bidang_4' => 'kepramukaan',
            'bidang_5' => 'diklat',
            default => $rawTab,
        };

        // 1. Direct query in app_md_bidang by code_bidang or id_bidang
        $bidang = DB::table('app_md_bidang')
            ->where('flag_del', 0)
            ->where(function ($q) use ($rawTab, $tabLower) {
                $q->whereRaw('LOWER(code_bidang) = ?', [$tabLower])
                    ->orWhereRaw('LOWER(code_bidang) = ?', [strtolower(str_replace('_', '-', $tabLower))])
                    ->orWhere('name_bidang', $rawTab);
                if (preg_match('/^bidang_(\d+)$/', $tabLower, $matches)) {
                    $q->orWhere('id_bidang', (int) $matches[1]);
                }
            })
            ->first();

        // 2. If not found, resolve via config('sauran.categories') or category_id_map
        if ($bidang === null) {
            $definitions = collect(config('sauran.categories', []));
            $definition = $definitions->get($tab)
                ?? $definitions->first(fn (array $category): bool => strcasecmp($category['code'], $rawTab) === 0);

            if ($definition !== null) {
                $bidang = DB::table('app_md_bidang')
                    ->where('flag_del', 0)
                    ->where(function ($q) use ($definition) {
                        $q->where('code_bidang', $definition['code']);
                        if (isset($definition['database_id'])) {
                            $q->orWhere('id_bidang', $definition['database_id']);
                        }
                    })
                    ->first();
            }
        }

        // 3. Fallback to indicator's parent bidang
        if ($bidang === null && ! empty($data['indicator_id'])) {
            $indicatorId = (int) $data['indicator_id'];
            $ind = DB::table('app_md_indikator')->where('id_indikator', $indicatorId)->where('flag_del', 0)->first();
            if ($ind) {
                $bidang = DB::table('app_md_bidang')->where('id_bidang', $ind->id_bidang)->where('flag_del', 0)->first();
            }
        }

        if ($bidang === null) {
            throw ValidationException::withMessages([
                'tab' => ['Bidang penilaian tidak tersedia.'],
            ]);
        }

        $indicatorId = (int) $data['indicator_id'];
        $indicator = DB::table('app_md_indikator')
            ->where('id_bidang', $bidang->id_bidang)
            ->where('flag_del', 0)
            ->where(function ($query) use ($indicatorId): void {
                $query->where('id_indikator', $indicatorId)
                    ->orWhere('order_indikator', $indicatorId);
            })
            ->orderByRaw('CASE WHEN id_indikator = ? THEN 0 ELSE 1 END', [$indicatorId])
            ->first();

        if ($indicator === null) {
            throw (new ModelNotFoundException)->setModel('Indikator', [$indicatorId]);
        }

        return [$bidang, $indicator];
    }
}
