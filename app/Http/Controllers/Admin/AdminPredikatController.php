<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Controller;
use App\Models\Predikat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AdminPredikatController extends Controller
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

        Predikat::ensureTableReady();
        $validated = $this->validatePayload($request);
        $userId = $this->resolveAdminUserId($request);

        $outcome = DB::transaction(function () use ($validated, $userId): array {
            if ($conflict = $this->findConflict($validated, null)) {
                return ['conflict' => $conflict];
            }

            $predikat = Predikat::create([
                'name_predikat' => $validated['name_predikat'],
                'min_nilai' => $validated['min_nilai'],
                'max_nilai' => $validated['max_nilai'],
                'ket_predikat' => $validated['ket_predikat'],
                'id_user' => $userId,
                'tgl_data' => now()->format('Y-m-d H:i:s'),
                'flag_del' => 0,
            ]);

            return ['model' => $predikat];
        });

        if (isset($outcome['conflict'])) {
            return response()->json([
                'success' => false,
                'message' => $outcome['conflict']['message'],
                'errors' => $outcome['conflict']['errors'],
            ], 422, self::NO_STORE_HEADERS);
        }

        /** @var Predikat $created */
        $created = $outcome['model'];
        app(AdminController::class)->clearMasterDataCaches();

        return response()->json([
            'success' => true,
            'message' => 'Aturan predikat berhasil ditambahkan.',
            'data' => Predikat::formatRecord($created),
            'predikats' => Predikat::activeRules(),
        ], 201, self::NO_STORE_HEADERS);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        if ($denied = $this->ensureAdmin($request)) {
            return $denied;
        }

        Predikat::ensureTableReady();
        $predikat = Predikat::query()->find($id);
        if (! $predikat instanceof Predikat) {
            return response()->json([
                'success' => false,
                'message' => 'Aturan predikat tidak ditemukan.',
            ], 404, self::NO_STORE_HEADERS);
        }

        $validated = $this->validatePayload($request);
        $userId = $this->resolveAdminUserId($request);

        $conflict = DB::transaction(function () use ($predikat, $validated, $userId, $id): ?array {
            if ($detected = $this->findConflict($validated, $id)) {
                return $detected;
            }

            $predikat->update([
                'name_predikat' => $validated['name_predikat'],
                'min_nilai' => $validated['min_nilai'],
                'max_nilai' => $validated['max_nilai'],
                'ket_predikat' => $validated['ket_predikat'],
                'id_user' => $userId,
                'tgl_data' => now()->format('Y-m-d H:i:s'),
            ]);

            return null;
        });

        if ($conflict !== null) {
            return response()->json([
                'success' => false,
                'message' => $conflict['message'],
                'errors' => $conflict['errors'],
            ], 422, self::NO_STORE_HEADERS);
        }

        app(AdminController::class)->clearMasterDataCaches();

        return response()->json([
            'success' => true,
            'message' => 'Aturan predikat berhasil diperbarui.',
            'data' => Predikat::formatRecord($predikat->fresh()),
            'predikats' => Predikat::activeRules(),
        ], 200, self::NO_STORE_HEADERS);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        if ($denied = $this->ensureAdmin($request)) {
            return $denied;
        }

        Predikat::ensureTableReady();
        $predikat = Predikat::query()->find($id);
        if (! $predikat instanceof Predikat) {
            return response()->json([
                'success' => false,
                'message' => 'Aturan predikat tidak ditemukan.',
            ], 404, self::NO_STORE_HEADERS);
        }

        $userId = $this->resolveAdminUserId($request);
        $predikat->update([
            'flag_del' => 1,
            'id_user' => $userId,
            'tgl_data' => now()->format('Y-m-d H:i:s'),
        ]);

        app(AdminController::class)->clearMasterDataCaches();

        return response()->json([
            'success' => true,
            'message' => 'Aturan predikat berhasil dihapus.',
            'id' => (int) $predikat->id_predikat,
            'predikats' => Predikat::activeRules(),
        ], 200, self::NO_STORE_HEADERS);
    }

    private function ensureAdmin(Request $request): ?JsonResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Admin Kwarcab yang dapat mengelola aturan predikat.',
            ], 403, self::NO_STORE_HEADERS);
        }

        return null;
    }

    private function resolveAdminUserId(Request $request): int
    {
        $sessionUser = $request->session()->get('admin');

        return max(1, (int) ($sessionUser['id_user'] ?? $sessionUser['id'] ?? 1));
    }

    /**
     * @return array{name_predikat: string, min_nilai: float, max_nilai: float|null, ket_predikat: string|null}
     */
    private function validatePayload(Request $request): array
    {
        $rawMax = $request->input('max_nilai');
        $normalizedMax = ($rawMax === '' || $rawMax === null) ? null : $rawMax;

        $input = [
            'name_predikat' => is_string($request->input('name_predikat'))
                ? trim($request->input('name_predikat'))
                : $request->input('name_predikat'),
            'min_nilai' => $request->input('min_nilai'),
            'max_nilai' => $normalizedMax,
            'ket_predikat' => is_string($request->input('ket_predikat'))
                ? trim($request->input('ket_predikat'))
                : $request->input('ket_predikat'),
        ];

        $validator = Validator::make($input, [
            'name_predikat' => ['required', 'string', 'min:2', 'max:100'],
            'min_nilai' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'max_nilai' => ['nullable', 'numeric', 'min:0', 'max:999999999.99', 'gte:min_nilai'],
            'ket_predikat' => ['nullable', 'string', 'max:255'],
        ], [
            'name_predikat.required' => 'Nama predikat wajib diisi.',
            'name_predikat.min' => 'Nama predikat minimal 2 karakter.',
            'name_predikat.max' => 'Nama predikat maksimal 100 karakter.',
            'min_nilai.required' => 'Batas nilai minimum wajib diisi.',
            'min_nilai.numeric' => 'Batas nilai minimum harus berupa angka.',
            'min_nilai.min' => 'Batas nilai minimum tidak boleh kurang dari 0.',
            'max_nilai.numeric' => 'Batas nilai maksimum harus berupa angka.',
            'max_nilai.min' => 'Batas nilai maksimum tidak boleh kurang dari 0.',
            'max_nilai.gte' => 'Batas nilai maksimum harus lebih besar atau sama dengan batas minimum.',
            'ket_predikat.max' => 'Keterangan maksimal 255 karakter.',
        ]);

        $validated = $validator->validate();

        return [
            'name_predikat' => (string) $validated['name_predikat'],
            'min_nilai' => round((float) $validated['min_nilai'], 2),
            'max_nilai' => $validated['max_nilai'] !== null ? round((float) $validated['max_nilai'], 2) : null,
            'ket_predikat' => isset($validated['ket_predikat']) && $validated['ket_predikat'] !== ''
                ? (string) $validated['ket_predikat']
                : null,
        ];
    }

    /**
     * @param  array{name_predikat: string, min_nilai: float, max_nilai: float|null, ket_predikat: string|null}  $validated
     * @return array{message: string, errors: array<string, list<string>>}|null
     */
    private function findConflict(array $validated, ?int $ignoreId): ?array
    {
        $query = DB::table('app_md_predikat')
            ->where('flag_del', 0)
            ->lockForUpdate();

        if ($ignoreId !== null) {
            $query->where('id_predikat', '!=', $ignoreId);
        }

        $existingRows = $query->get();
        $newMinBp = (int) round($validated['min_nilai'] * 100);
        $newMaxBp = $validated['max_nilai'] !== null
            ? (int) round($validated['max_nilai'] * 100)
            : PHP_INT_MAX;
        $targetNameLower = mb_strtolower($validated['name_predikat']);

        foreach ($existingRows as $row) {
            if (mb_strtolower(trim((string) $row->name_predikat)) === $targetNameLower) {
                $msg = "Nama predikat \"{$row->name_predikat}\" sudah digunakan pada aturan aktif.";

                return [
                    'message' => $msg,
                    'errors' => ['name_predikat' => [$msg]],
                ];
            }

            $rowMinBp = (int) round(((float) $row->min_nilai) * 100);
            $rowMaxBp = $row->max_nilai !== null
                ? (int) round(((float) $row->max_nilai) * 100)
                : PHP_INT_MAX;

            if ($newMinBp <= $rowMaxBp && $rowMinBp <= $newMaxBp) {
                $formatted = Predikat::formatRecord($row);
                $msg = "Rentang nilai bentrok dengan aturan \"{$formatted['name']}\" ({$formatted['range_label']}).";

                return [
                    'message' => $msg,
                    'errors' => ['min_nilai' => [$msg]],
                ];
            }
        }

        return null;
    }
}
