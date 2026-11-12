<?php

namespace App\Actions\Assessment;

use App\Http\Controllers\AdminController;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveEvidence
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $principal
     * @return array<string, mixed>
     */
    public function handle(array $data, string $role, array $principal): array
    {
        $isAsesor = in_array($role, ['asesor', 'admin'], true);
        $instansi = $this->resolveInstansi($data, $isAsesor, $principal);
        $periode = DB::table('app_md_periode')
            ->where('flag_del', 0)
            ->orderByDesc('th_periode')
            ->orderByDesc('id_periode')
            ->first();

        if ($periode === null) {
            throw ValidationException::withMessages([
                'periode' => ['Periode penilaian aktif tidak tersedia.'],
            ]);
        }

        [$bidang, $indicator] = $this->resolveIndicator($data);
        $mode = (string) ($data['mode'] ?? ($isAsesor ? 'asesor' : 'mandiri'));
        $isVerification = in_array($mode, ['asesor', 'akhir'], true);

        if ($isVerification) {
            $rawVolume = (int) ($data['val_jum1'] ?? $data['volume'] ?? 0);
            $volume = max(0, min(100, $rawVolume));
            $score = $volume > 0
                ? round(((float) $indicator->bobot_indikator * $volume) / 100, 2)
                : 0.0;
            $rolePayload = [
                'jum_nilai1' => $volume,
                'val_nilai1' => $score,
                'note_asesor' => (string) ($data['val_note1'] ?? ''),
            ];
        } else {
            $rawVolume = (int) ($data['val_jum'] ?? $data['volume'] ?? 0);
            $volume = max(0, min(100, $rawVolume));
            $score = $volume > 0
                ? round(((float) $indicator->bobot_indikator * $volume) / 100, 2)
                : 0.0;
            $rolePayload = [
                'jum_nilai0' => $volume,
                'val_nilai0' => $score,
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
                'jum_nilai0' => 0,
                'val_nilai0' => 0.0,
                'jum_nilai1' => 0,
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

        return [
            'id_instansi' => (int) $instansi->id_instansi,
            'id_bidang' => (int) $bidang->id_bidang,
            'id_indikator' => (int) $indicator->id_indikator,
            'id_periode' => (int) $periode->id_periode,
            'volume' => $volume,
            'nilai' => $score,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $principal
     */
    private function resolveInstansi(array $data, bool $isAsesor, array $principal): object
    {
        $id = $isAsesor ? ($data['kwarran_id'] ?? null) : ($principal['id_instansi'] ?? null);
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

        return $instansi;
    }

    /** @param array<string, mixed> $data */
    private function resolveIndicator(array $data): array
    {
        $definitions = collect(config('sauran.categories', []));
        $rawTab = (string) ($data['tab'] ?? $data['category_id']);
        $tab = match (strtolower($rawTab)) {
            'pramuka', 'bidang_4' => 'kepramukaan',
            'bidang_5' => 'diklat',
            default => $rawTab,
        };
        $definition = $definitions->get($tab)
            ?? $definitions->first(fn (array $category): bool => strcasecmp($category['code'], $rawTab) === 0);

        if ($definition === null) {
            throw ValidationException::withMessages([
                'tab' => ['Bidang penilaian tidak valid.'],
            ]);
        }

        $bidang = DB::table('app_md_bidang')
            ->where('code_bidang', $definition['code'])
            ->where('flag_del', 0)
            ->first();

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
