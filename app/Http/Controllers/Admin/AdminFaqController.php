<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Support\SauranData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminFaqController extends Controller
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

        $validated = $this->validateFaq($request);
        $sessionUser = $request->session()->get('admin');
        $userId = (int) ($sessionUser['id_user'] ?? $sessionUser['id'] ?? 1);

        $faq = DB::transaction(function () use ($validated, $userId): ?Faq {
            $activeCount = Faq::query()->lockForUpdate()->count();
            if ($activeCount >= Faq::MAX_ACTIVE_FAQS) {
                return null;
            }

            $order = (int) ($validated['order_faq'] ?? min($activeCount + 1, Faq::MAX_ACTIVE_FAQS));

            return Faq::create([
                'order_faq' => $order,
                'question_faq' => trim((string) $validated['question_faq']),
                'answer_faq' => trim((string) $validated['answer_faq']),
                'id_user' => $userId,
                'tgl_data' => now()->format('Y-m-d H:i:s'),
                'flag_del' => 0,
            ]);
        });

        if (! $faq instanceof Faq) {
            return response()->json([
                'success' => false,
                'message' => 'Maksimal 10 pertanyaan FAQ yang dapat ditampilkan.',
            ], 422, self::NO_STORE_HEADERS);
        }

        SauranData::clearLandingCache();

        return response()->json([
            'success' => true,
            'message' => 'Pertanyaan FAQ berhasil ditambahkan.',
            'data' => $this->formatFaq($faq),
        ], 201, self::NO_STORE_HEADERS);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        if ($denied = $this->ensureAdmin($request)) {
            return $denied;
        }

        $faq = Faq::query()->find($id);
        if (! $faq instanceof Faq) {
            return response()->json([
                'success' => false,
                'message' => 'Pertanyaan FAQ tidak ditemukan.',
            ], 404, self::NO_STORE_HEADERS);
        }

        $validated = $this->validateFaq($request);
        $sessionUser = $request->session()->get('admin');
        $userId = (int) ($sessionUser['id_user'] ?? $sessionUser['id'] ?? 1);

        $faq->update([
            'order_faq' => (int) ($validated['order_faq'] ?? $faq->order_faq),
            'question_faq' => trim((string) $validated['question_faq']),
            'answer_faq' => trim((string) $validated['answer_faq']),
            'id_user' => $userId,
            'tgl_data' => now()->format('Y-m-d H:i:s'),
        ]);

        SauranData::clearLandingCache();

        return response()->json([
            'success' => true,
            'message' => 'Pertanyaan FAQ berhasil diperbarui.',
            'data' => $this->formatFaq($faq->fresh()),
        ], 200, self::NO_STORE_HEADERS);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        if ($denied = $this->ensureAdmin($request)) {
            return $denied;
        }

        $faq = Faq::query()->find($id);
        if (! $faq instanceof Faq) {
            return response()->json([
                'success' => false,
                'message' => 'Pertanyaan FAQ tidak ditemukan.',
            ], 404, self::NO_STORE_HEADERS);
        }

        $sessionUser = $request->session()->get('admin');
        $userId = (int) ($sessionUser['id_user'] ?? $sessionUser['id'] ?? 1);

        $faq->update([
            'flag_del' => 1,
            'id_user' => $userId,
            'tgl_data' => now()->format('Y-m-d H:i:s'),
        ]);

        SauranData::clearLandingCache();

        return response()->json([
            'success' => true,
            'message' => 'Pertanyaan FAQ berhasil dihapus.',
            'id' => (int) $faq->id_faq,
        ], 200, self::NO_STORE_HEADERS);
    }

    private function ensureAdmin(Request $request): ?JsonResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Admin Kwarcab yang dapat mengelola FAQ.',
            ], 403, self::NO_STORE_HEADERS);
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFaq(Request $request): array
    {
        return $request->validate([
            'question_faq' => ['required', 'string', 'min:5', 'max:255'],
            'answer_faq' => ['required', 'string', 'min:5', 'max:3000'],
            'order_faq' => ['nullable', 'integer', 'min:1', 'max:'.Faq::MAX_ACTIVE_FAQS],
        ], [
            'question_faq.required' => 'Pertanyaan wajib diisi.',
            'question_faq.min' => 'Pertanyaan minimal 5 karakter.',
            'question_faq.max' => 'Pertanyaan maksimal 255 karakter.',
            'answer_faq.required' => 'Jawaban wajib diisi.',
            'answer_faq.min' => 'Jawaban minimal 5 karakter.',
            'answer_faq.max' => 'Jawaban maksimal 3000 karakter.',
            'order_faq.integer' => 'Urutan tampil harus berupa angka.',
            'order_faq.min' => 'Urutan tampil minimal 1.',
            'order_faq.max' => 'Urutan tampil maksimal '.Faq::MAX_ACTIVE_FAQS.'.',
        ]);
    }

    /**
     * @return array{id: int, order: int, q: string, a: string}
     */
    private function formatFaq(Faq $faq): array
    {
        return [
            'id' => (int) $faq->id_faq,
            'order' => (int) $faq->order_faq,
            'q' => (string) $faq->question_faq,
            'a' => (string) $faq->answer_faq,
        ];
    }
}
