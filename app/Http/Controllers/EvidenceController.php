<?php

namespace App\Http\Controllers;

use App\Actions\Assessment\SaveEvidence;
use App\Http\Requests\StoreEvidenRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Throwable;

class EvidenceController extends Controller
{
    public function store(StoreEvidenRequest $request, SaveEvidence $saveEvidence): JsonResponse
    {
        $role = (string) $request->session()->get('user_role');
        $principal = (array) $request->session()->get($role, []);

        try {
            $result = $saveEvidence->handle($request->validated(), $role, $principal);
        } catch (AuthorizationException $exception) {
            return $this->problem(
                $request,
                403,
                'Akses wilayah ditolak',
                $exception->getMessage(),
            );
        } catch (ModelNotFoundException) {
            return $this->problem(
                $request,
                404,
                'Indikator tidak ditemukan',
                'Indikator penilaian tidak tersedia pada bidang yang dipilih.',
            );
        } catch (ValidationException $exception) {
            return $this->problem(
                $request,
                422,
                'Validasi gagal',
                'Data eviden tidak dapat disimpan.',
                ['errors' => $exception->errors()],
            );
        } catch (Throwable $exception) {
            report($exception);

            return $this->problem(
                $request,
                500,
                'Penyimpanan gagal',
                'Terjadi gangguan saat menyimpan data penilaian. Coba kembali.',
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Dokumen eviden dan capaian indikator berhasil disimpan.',
            'data' => $result,
        ]);
    }

    /** @param array<string, mixed> $extra */
    private function problem(
        StoreEvidenRequest $request,
        int $status,
        string $title,
        string $detail,
        array $extra = [],
    ): JsonResponse {
        return response()->json(array_merge([
            'success' => false,
            'type' => "https://sauran.local/problems/{$status}",
            'title' => $title,
            'status' => $status,
            'detail' => $detail,
            'instance' => $request->getRequestUri(),
        ], $extra), $status, ['Content-Type' => 'application/problem+json']);
    }
}
