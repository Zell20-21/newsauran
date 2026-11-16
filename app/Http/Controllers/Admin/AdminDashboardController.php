<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\BuildAdminDashboardData;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /** @var array<string, string> */
    private const NO_STORE_HEADERS = [
        'Cache-Control' => 'no-cache, private, no-store, must-revalidate',
        'Pragma' => 'no-cache',
    ];

    public function __construct(
        protected BuildAdminDashboardData $buildAdminDashboardData,
    ) {}

    /**
     * JSON Endpoint for reactive Admin Dashboard interactions:
     * - Period switching (e.g. 2026 vs 2025)
     * - Kwartir switching (Kwarcab county average vs specific Kwarran)
     * - Score type toggle (Nilai Akhir Verifikasi vs Nilai Mandiri)
     */
    public function data(Request $request): JsonResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses terbatas untuk Administrator Kwarcab.',
            ], 401, self::NO_STORE_HEADERS);
        }

        $periode = $request->filled('periode')
            ? (int) $request->query('periode')
            : $request->session()->get('admin_dashboard_periode');

        $kwartir = (string) $request->query(
            'kwartir',
            $request->session()->get('admin_dashboard_kwartir', 'kwarcab')
        );

        $rawScoreType = (string) $request->query(
            'score_type',
            $request->session()->get('admin_dashboard_score_type', 'verifikasi')
        );
        $scoreType = in_array($rawScoreType, ['mandiri', 'verifikasi'], true) ? $rawScoreType : 'verifikasi';

        // Persist user selection into session so state survives page refresh
        if ($request->filled('periode')) {
            $request->session()->put('admin_dashboard_periode', $periode);
        }
        if ($request->filled('kwartir')) {
            $request->session()->put('admin_dashboard_kwartir', $kwartir);
            if (strtolower($kwartir) !== 'kwarcab' && strtolower($kwartir) !== 'all') {
                $request->session()->put('admin_verification_kwarran', $kwartir);
            }
        }
        if ($request->filled('score_type')) {
            $request->session()->put('admin_dashboard_score_type', $scoreType);
        }

        $data = $this->buildAdminDashboardData->handle($periode, $kwartir, $scoreType);

        $verifikasiKwarranQuery = trim((string) $request->query(
            'verifikasi_kwarran',
            (string) $request->session()->get('admin_verification_kwarran', '')
        ));
        $leaderboard = collect($data['leaderboard'] ?? []);
        $activeVerifKwarran = null;
        if ($verifikasiKwarranQuery !== '') {
            $activeVerifKwarran = $leaderboard->first(function (array $row) use ($verifikasiKwarranQuery): bool {
                return strcasecmp((string) ($row['name'] ?? ''), $verifikasiKwarranQuery) === 0
                    || (string) ($row['id_instansi'] ?? '') === $verifikasiKwarranQuery;
            });
        }
        $activeVerifKwarran ??= $leaderboard->first();
        if (is_array($activeVerifKwarran) && isset($activeVerifKwarran['id_instansi'])) {
            $selectedYear = (int) ($data['selectedYear'] ?? 0) ?: null;
            $data['activeKwarran'] = $activeVerifKwarran;
            $data['indicatorsByCategory'] = app(AdminController::class)
                ->getIndicatorsGroupedByCategory((int) $activeVerifKwarran['id_instansi'], $selectedYear);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200, self::NO_STORE_HEADERS);
    }

    /**
     * Provide dashboard dataset for server-side view composition.
     *
     * @return array<string, mixed>
     */
    public function getDashboardViewData(Request $request): array
    {
        $periode = $request->filled('periode')
            ? (int) $request->query('periode')
            : $request->session()->get('admin_dashboard_periode');

        $kwartir = (string) $request->query(
            'kwartir',
            $request->session()->get('admin_dashboard_kwartir', 'kwarcab')
        );

        $rawScoreType = (string) $request->query(
            'score_type',
            $request->session()->get('admin_dashboard_score_type', 'verifikasi')
        );
        $scoreType = in_array($rawScoreType, ['mandiri', 'verifikasi'], true) ? $rawScoreType : 'verifikasi';

        // Persist when explicitly provided
        if ($request->filled('periode')) {
            $request->session()->put('admin_dashboard_periode', $periode);
        }
        if ($request->filled('kwartir')) {
            $request->session()->put('admin_dashboard_kwartir', $kwartir);
            if (strtolower($kwartir) !== 'kwarcab' && strtolower($kwartir) !== 'all') {
                $request->session()->put('admin_verification_kwarran', $kwartir);
            }
        }
        if ($request->filled('score_type')) {
            $request->session()->put('admin_dashboard_score_type', $scoreType);
        }

        return $this->buildAdminDashboardData->handle($periode, $kwartir, $scoreType);
    }
}
