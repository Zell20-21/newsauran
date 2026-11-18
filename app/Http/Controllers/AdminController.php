<?php

namespace App\Http\Controllers;

use App\Actions\Admin\BuildAdminDashboardData;
use App\Actions\Assessment\ResolveAsesorScope;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Models\Periode;
use App\Support\SauranData;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public const LEADERBOARD_CACHE_KEY = 'sauran:admin:leaderboard';

    /** @var array<string, string> */
    private const NO_STORE_HEADERS = [
        'Cache-Control' => 'no-cache, private, no-store, must-revalidate',
        'Pragma' => 'no-cache',
    ];

    public static function leaderboardCacheKey(int $periodeId): string
    {
        return self::LEADERBOARD_CACHE_KEY.':'.$periodeId;
    }

    public function clearMasterDataCaches(): void
    {
        SauranData::clearLandingCache();
        Cache::forget(self::LEADERBOARD_CACHE_KEY);

        try {
            $periodeIds = DB::table('app_md_periode')
                ->where('flag_del', 0)
                ->pluck('id_periode');
            foreach ($periodeIds as $pid) {
                Cache::forget(self::leaderboardCacheKey((int) $pid));
            }
        } catch (\Throwable) {
            // Skip cache key scan when database is temporarily unavailable.
        }
    }

    private function safeAvatarRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if ($value === null || trim((string) $value) === '') {
                return;
            }

            $raw = trim((string) $value);
            if (str_contains($raw, '..') || str_contains($raw, '\\')) {
                $fail('Lokasi foto tidak valid.');

                return;
            }

            $isLocalAsset = preg_match('/\A\/?(?:storage|images|media)\/[A-Za-z0-9_\/\.-]+\z/', $raw) === 1;
            $isHttpUrl = filter_var($raw, FILTER_VALIDATE_URL) !== false
                && preg_match('/\Ahttps?:\/\//i', $raw) === 1;

            if (! $isLocalAsset && ! $isHttpUrl) {
                $fail('Lokasi foto harus berupa berkas lokal yang valid atau URL http(s).');
            }
        };
    }

    private function deleteStoredAsesorPhoto(?string $fotoPath): void
    {
        $raw = trim((string) ($fotoPath ?? ''));
        if ($raw === '') {
            return;
        }

        if (preg_match('/\A\/?(?:media|storage)\/asesor\/([A-Za-z0-9._-]+)\z/', $raw, $matches) === 1) {
            Storage::disk('public')->delete('asesor/'.$matches[1]);
        }
    }

    public function __invoke(Request $request, ?string $tab = null): Response|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($role === 'asesor' || $role === 'kwarran') {
                return redirect()->route('desk')->with('toast', 'Akses ke Panel Admin hanya untuk Administrator Kwarcab.');
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        // Authenticated user session
        $userName = ! empty($sessionUser['name']) ? (string) $sessionUser['name'] : 'Admin Kwarcab';
        $userRole = 'Admin Kwarcab';

        $initials = 'AK';
        if (! empty($sessionUser['name'])) {
            $words = preg_split('/\s+/', trim($sessionUser['name']));
            if ($words && count($words) >= 2) {
                $initials = strtoupper(mb_substr($words[0], 0, 1).mb_substr($words[1], 0, 1));
            } elseif ($words && count($words) === 1) {
                $initials = strtoupper(mb_substr($words[0], 0, 2));
            }
        }

        $activeTab = $tab ?? $request->query('tab', 'dashboard');
        if ($activeTab === 'input_eviden') {
            $params = ['tab' => 'verifikasi'];
            if ($request->filled('kwarran')) {
                $params['kwarran'] = (string) $request->query('kwarran');
            }

            return redirect()->route('admin.tab', $params);
        }

        if (! in_array($activeTab, ['dashboard', 'verifikasi', 'master_data', 'rekapitulasi'], true)) {
            $activeTab = 'dashboard';
        }

        // 40 Kwartir Ranting raw list
        $allKwarrans = SauranData::getKwarranList();
        if (empty($allKwarrans)) {
            $allKwarrans = SauranData::getFallbackKwarranList();
        }

        $requestedYear = $request->filled('periode')
            ? (int) $request->query('periode')
            : ($request->session()->has('admin_dashboard_periode') ? (int) $request->session()->get('admin_dashboard_periode') : null);
        if ($request->filled('periode')) {
            $request->session()->put('admin_dashboard_periode', $requestedYear);
        }

        // Official assessment categories with peak points for selected period
        $categories = $this->getCategories($requestedYear);

        // 40 Kwarran complete leaderboard dataset (Single Source of Truth per selected period)
        $leaderboard = $this->getCachedLeaderboard($allKwarrans, $requestedYear);

        // Active Kwarran (default: from query, verification session, or dashboard kwartir focus)
        $selectedKwarranQuery = (string) $request->query('kwarran', $request->session()->get('admin_verification_kwarran', ''));
        if ($selectedKwarranQuery === '') {
            $dashKwartir = (string) $request->session()->get('admin_dashboard_kwartir', '');
            if ($dashKwartir !== '' && strtolower($dashKwartir) !== 'kwarcab' && strtolower($dashKwartir) !== 'all') {
                $selectedKwarranQuery = $dashKwartir;
            }
        }
        if ($selectedKwarranQuery !== '') {
            $request->session()->put('admin_verification_kwarran', $selectedKwarranQuery);
        }
        $activeKwarran = $this->resolveActiveKwarran($leaderboard, $selectedKwarranQuery);

        // Indicators for all 16 categories in selected period
        $indicatorsByCategory = $this->getIndicatorsGroupedByCategory($activeKwarran['id_instansi'] ?? null, $requestedYear);
        $indicators = $indicatorsByCategory['organisasi'] ?? [];

        // Top 3 Kwarran Tergiat derived dynamically from unified Leaderboard
        $r1 = $leaderboard[0] ?? null;
        $r2 = $leaderboard[1] ?? null;
        $r3 = $leaderboard[2] ?? null;

        $top3 = [
            'rank1' => [
                'rank' => 1,
                'title' => 'TERGIAT UTAMA',
                'name' => $r1['name'] ?? '-',
                'score' => number_format((float) ($r1['skor_total'] ?? 0), 2),
                'badge' => $r1['predikat'] ?? 'Belum Dinilai',
                'predikat' => $r1['predikat'] ?? 'Tergiat Utama',
                'gudep_info' => $r1['gudep_info'] ?? '-',
                'wilayah' => $r1['wilayah'] ?? '-',
            ],
            'rank2' => [
                'rank' => 2,
                'title' => '#2 MADYA',
                'name' => $r2['name'] ?? '-',
                'score' => number_format((float) ($r2['skor_total'] ?? 0), 2),
                'badge' => $r2['predikat'] ?? 'Belum Dinilai',
                'predikat' => $r2['predikat'] ?? 'Tergiat Madya',
                'gudep_info' => $r2['gudep_info'] ?? '-',
                'wilayah' => $r2['wilayah'] ?? '-',
            ],
            'rank3' => [
                'rank' => 3,
                'title' => '#3 PRATAMA',
                'name' => $r3['name'] ?? '-',
                'score' => number_format((float) ($r3['skor_total'] ?? 0), 2),
                'badge' => $r3['predikat'] ?? 'Belum Dinilai',
                'predikat' => $r3['predikat'] ?? 'Tergiat Pratama',
                'gudep_info' => $r3['gudep_info'] ?? '-',
                'wilayah' => $r3['wilayah'] ?? '-',
            ],
        ];

        // Summary Stat Cards mapped to Active Kwarran
        $statCards = [
            'skor' => [
                'current' => number_format((float) ($activeKwarran['skor_total'] ?? 0), 2),
                'max' => '100.00',
                'label' => 'AKUMULASI SKOR AKHIR',
                'subtotal_1' => number_format((float) ($activeKwarran['subtotal_bidang_1'] ?? 0), 2),
                'subtotal_2' => number_format((float) ($activeKwarran['subtotal_bidang_2'] ?? 0), 2),
            ],
            'verifikasi' => [
                'approved' => $activeKwarran['verifikasi']['approved'] ?? 0,
                'total' => $activeKwarran['progress_total'] ?? 165,
                'label' => 'PROGRES VERIFIKASI',
                'sah' => $activeKwarran['verifikasi']['sah'] ?? 0,
                'revisi' => $activeKwarran['verifikasi']['revisi'] ?? 0,
                'menunggu' => $activeKwarran['verifikasi']['menunggu'] ?? 0,
            ],
            'eviden' => [
                'filled' => $activeKwarran['progress_filled'] ?? 0,
                'total' => $activeKwarran['progress_total'] ?? 165,
                'label' => 'KELENGKAPAN EVIDEN',
                'percent' => $activeKwarran['progress_percent'] ?? 0,
                'missing' => max(0, ($activeKwarran['progress_total'] ?? 165) - ($activeKwarran['progress_filled'] ?? 0)),
            ],
            'rank' => [
                'current' => '#'.($activeKwarran['rank'] ?? 1),
                'predikat' => $activeKwarran['predikat_short'] ?? ($activeKwarran['predikat'] ?? 'Belum Dinilai'),
                'label' => 'PERINGKAT SEMENTARA',
                'gap' => ($activeKwarran['gap_to_first'] ?? 0),
                'wilayah' => $activeKwarran['wilayah'] ?? '-',
            ],
        ];

        // Master Data
        $currentAdminId = (int) ($sessionUser['id_user'] ?? $sessionUser['id'] ?? 0);
        $masterData = $this->getMasterData($currentAdminId);

        // Active indicator detail
        $activeIndicator = $indicators[0] ?? [];

        $user = [
            'name' => $userName,
            'role' => $userRole,
            'avatar' => asset('images/logo_sauran.png'),
            'initials' => $initials,
        ];

        // Chart data for 40 Kwarrans (Bar chart) & Radar
        $chartData = $this->buildChartData($leaderboard);

        // Total Kwarrans count
        $total_kwarran = count($allKwarrans);

        // Assessment Year dynamically from database
        $assessmentYear = (string) Periode::resolveWithAvailable($requestedYear)['selectedYear'];

        // Dashboard Data (Aggregated dynamically via AdminDashboardController)
        $dashboardData = app(AdminDashboardController::class)->getDashboardViewData($request);

        if ($activeTab === 'verifikasi') {
            $dashboardData['isKwarcab'] = false;
            if (! empty($activeKwarran['name'])) {
                $dashboardData['activeProfile'] = [
                    'name' => $activeKwarran['name'],
                    'wilayah' => $activeKwarran['wilayah'] ?? '',
                ];
            }
        }

        return response()->view('admin', compact(
            'activeTab',
            'allKwarrans',
            'total_kwarran',
            'assessmentYear',
            'leaderboard',
            'categories',
            'indicators',
            'indicatorsByCategory',
            'masterData',
            'top3',
            'activeKwarran',
            'statCards',
            'activeIndicator',
            'user',
            'chartData',
            'dashboardData',
        ))->withHeaders(self::NO_STORE_HEADERS);
    }

    public function rekapitulasiData(Request $request): JsonResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            $authenticated = $request->session()->has('kwarran')
                || $request->session()->has('asesor')
                || $request->session()->has('admin');
            $status = $authenticated ? 403 : 401;

            return response()->json([
                'success' => false,
                'message' => $authenticated
                    ? 'Akses endpoint admin ditolak.'
                    : 'Sesi Anda telah berakhir. Silakan masuk kembali.',
            ], $status, self::NO_STORE_HEADERS);
        }

        $periode = $request->filled('periode')
            ? (int) $request->query('periode')
            : $request->session()->get('admin_dashboard_periode');

        $scoreType = (string) $request->query(
            'score_type',
            $request->session()->get('admin_dashboard_score_type', 'verifikasi')
        );
        $scoreType = in_array($scoreType, ['mandiri', 'verifikasi'], true) ? $scoreType : 'verifikasi';

        if ($request->filled('periode')) {
            $request->session()->put('admin_dashboard_periode', $periode);
        }
        if ($request->filled('score_type')) {
            $request->session()->put('admin_dashboard_score_type', $scoreType);
        }

        $kwartirSession = (string) $request->session()->get('admin_dashboard_kwartir', 'kwarcab');
        $dashboardData = app(BuildAdminDashboardData::class)->handle($periode, $kwartirSession, $scoreType);
        $leaderboard = $dashboardData['leaderboard'] ?? [];
        $selectedKwarranQuery = $request->query('kwarran', 'Kwarran Babakan Madang');
        $activeKwarran = $this->resolveActiveKwarran($leaderboard, $selectedKwarranQuery);

        return response()->json([
            'success' => true,
            'leaderboard' => $leaderboard,
            'active_kwarran' => $activeKwarran,
            'periods' => $dashboardData['periods'] ?? [],
            'selectedYear' => $dashboardData['selectedYear'] ?? null,
            'scoreType' => $dashboardData['scoreType'] ?? $scoreType,
            'kwarcabProfile' => $dashboardData['kwarcabProfile'] ?? [],
            'updated_at' => now()->format('H:i:s'),
        ], 200, self::NO_STORE_HEADERS);
    }

    public function storeBidang(Request $request): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $validated = $request->validate([
            'name_bidang' => ['required', 'string', 'max:100'],
            'code_bidang' => ['required', 'string', 'max:50'],
            'group_bidang' => ['required', 'string', 'in:bidang_1,bidang_2,60%,40%'],
            'bobot_bidang' => ['required', 'numeric', 'min:0', 'max:100'],
            'order_bidang' => ['required', 'integer', 'min:1', 'max:255'],
        ]);

        $group = in_array($validated['group_bidang'], ['bidang_1', '60%'], true) ? 'bidang_1' : 'bidang_2';
        $nextId = ((int) (DB::table('app_md_bidang')->max('id_bidang') ?? 0)) + 1;

        $newBidang = [
            'id_bidang' => $nextId,
            'name_bidang' => trim((string) $validated['name_bidang']),
            'code_bidang' => strtoupper(trim((string) $validated['code_bidang'])),
            'group_bidang' => $group,
            'bobot_bidang' => (float) $validated['bobot_bidang'],
            'order_bidang' => (int) $validated['order_bidang'],
            'id_user' => (int) ($sessionUser['id'] ?? 1),
            'tgl_data' => now(),
            'flag_del' => 0,
        ];

        DB::table('app_md_bidang')->insert($newBidang);
        $this->clearMasterDataCaches();

        $isB1 = ($group === 'bidang_1');
        $formatted = [
            'id' => $nextId,
            'code' => $newBidang['code_bidang'],
            'name' => $newBidang['name_bidang'],
            'bobot' => number_format((float) $newBidang['bobot_bidang'], 2),
            'bobot_raw' => (float) $newBidang['bobot_bidang'],
            'order' => (int) $newBidang['order_bidang'],
            'group' => $group,
            'jenis' => $isB1 ? '60%' : '40%',
            'jenis_label' => $isB1 ? '60%: KEP. KWARNAS 179/2013' : '40%: PETIK PH2530',
            'jenis_short' => $isB1 ? '60% Kwarnas' : '40% Petik',
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Bidang berhasil ditambahkan.',
                'data' => $formatted,
            ], 201, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Bidang berhasil ditambahkan.');
    }

    public function updateBidang(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $bidang = DB::table('app_md_bidang')->where('id_bidang', $id)->where('flag_del', 0)->first();
        if (! $bidang) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Bidang tidak ditemukan.'], 404, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Bidang tidak ditemukan.');
        }

        $validated = $request->validate([
            'name_bidang' => ['sometimes', 'required', 'string', 'max:100'],
            'code_bidang' => ['sometimes', 'required', 'string', 'max:50'],
            'group_bidang' => ['sometimes', 'required', 'string', 'in:bidang_1,bidang_2,60%,40%'],
            'bobot_bidang' => ['sometimes', 'required', 'numeric', 'min:0', 'max:100'],
            'order_bidang' => ['sometimes', 'required', 'integer', 'min:1', 'max:255'],
        ]);

        $updateData = ['tgl_data' => now()];
        if (isset($validated['name_bidang'])) {
            $updateData['name_bidang'] = trim((string) $validated['name_bidang']);
        }
        if (isset($validated['code_bidang'])) {
            $updateData['code_bidang'] = strtoupper(trim((string) $validated['code_bidang']));
        }
        if (isset($validated['group_bidang'])) {
            $updateData['group_bidang'] = in_array($validated['group_bidang'], ['bidang_1', '60%'], true) ? 'bidang_1' : 'bidang_2';
        }
        if (isset($validated['bobot_bidang'])) {
            $updateData['bobot_bidang'] = (float) $validated['bobot_bidang'];
        }
        if (isset($validated['order_bidang'])) {
            $updateData['order_bidang'] = (int) $validated['order_bidang'];
        }

        DB::table('app_md_bidang')->where('id_bidang', $id)->update($updateData);
        $this->clearMasterDataCaches();

        $updated = DB::table('app_md_bidang')->where('id_bidang', $id)->first();
        $group = (string) ($updated->group_bidang ?? (((int) $updated->id_bidang <= 5) ? 'bidang_1' : 'bidang_2'));
        $isB1 = ($group === 'bidang_1');

        $formatted = [
            'id' => (int) $updated->id_bidang,
            'code' => (string) $updated->code_bidang,
            'name' => (string) $updated->name_bidang,
            'bobot' => number_format((float) $updated->bobot_bidang, 2),
            'bobot_raw' => (float) $updated->bobot_bidang,
            'order' => (int) $updated->order_bidang,
            'group' => $group,
            'jenis' => $isB1 ? '60%' : '40%',
            'jenis_label' => $isB1 ? '60%: KEP. KWARNAS 179/2013' : '40%: PETIK PH2530',
            'jenis_short' => $isB1 ? '60% Kwarnas' : '40% Petik',
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Bidang berhasil diperbarui.',
                'data' => $formatted,
            ], 200, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Bidang berhasil diperbarui.');
    }

    public function destroyBidang(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $bidang = DB::table('app_md_bidang')->where('id_bidang', $id)->where('flag_del', 0)->first();
        if (! $bidang) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Bidang tidak ditemukan.'], 404, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Bidang tidak ditemukan.');
        }

        DB::table('app_md_bidang')->where('id_bidang', $id)->update([
            'flag_del' => 1,
            'tgl_data' => now(),
        ]);
        $this->clearMasterDataCaches();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Bidang berhasil dihapus.',
                'id' => $id,
            ], 200, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Bidang berhasil dihapus.');
    }

    public function storeIndikator(Request $request): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $validated = $request->validate([
            'id_bidang' => ['required', 'integer', Rule::exists('app_md_bidang', 'id_bidang')->where('flag_del', 0)],
            'name_indikator' => ['required', 'string', 'max:255'],
            'note_indikator' => ['nullable', 'string', 'max:2000'],
            'bobot_indikator' => ['required', 'numeric', 'min:0', 'max:10000'],
            'order_indikator' => ['required', 'integer', 'min:1', 'max:255'],
        ]);

        $bidang = DB::table('app_md_bidang')->where('id_bidang', $validated['id_bidang'])->first();
        $group = (string) ($bidang->group_bidang ?? (((int) $bidang->id_bidang <= 5) ? 'bidang_1' : 'bidang_2'));
        $isB1 = ($group === 'bidang_1' || $group === '60%');

        $nextId = ((int) (DB::table('app_md_indikator')->max('id_indikator') ?? 0)) + 1;

        $newIndikator = [
            'id_indikator' => $nextId,
            'id_bidang' => (int) $validated['id_bidang'],
            'name_indikator' => trim((string) $validated['name_indikator']),
            'note_indikator' => trim((string) ($validated['note_indikator'] ?? '')),
            'bobot_indikator' => (float) $validated['bobot_indikator'],
            'order_indikator' => (int) $validated['order_indikator'],
            'id_user' => (int) ($sessionUser['id'] ?? 1),
            'tgl_data' => now(),
            'flag_del' => 0,
        ];

        DB::table('app_md_indikator')->insert($newIndikator);
        $this->clearMasterDataCaches();

        $formatted = [
            'id' => $nextId,
            'id_bidang' => (int) $newIndikator['id_bidang'],
            'bidang_order' => (int) ($bidang->order_bidang ?? 1),
            'bidang' => (string) ($bidang->name_bidang ?? 'Bidang'),
            'bidang_code' => (string) ($bidang->code_bidang ?? ''),
            'indikator' => $newIndikator['name_indikator'],
            'eviden' => $newIndikator['note_indikator'],
            'bobot' => number_format((float) $newIndikator['bobot_indikator'], 2),
            'bobot_raw' => (float) $newIndikator['bobot_indikator'],
            'order' => (int) $newIndikator['order_indikator'],
            'group' => $isB1 ? 'bidang_1' : 'bidang_2',
            'jenis' => $isB1 ? 'KEP. KWARNAS' : 'PETIK PH2530',
            'jenis_short' => $isB1 ? 'Kwarnas' : 'Petik',
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Indikator berhasil ditambahkan.',
                'data' => $formatted,
            ], 201, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Indikator berhasil ditambahkan.');
    }

    public function updateIndikator(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $indikator = DB::table('app_md_indikator')->where('id_indikator', $id)->where('flag_del', 0)->first();
        if (! $indikator) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Indikator tidak ditemukan.'], 404, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Indikator tidak ditemukan.');
        }

        $validated = $request->validate([
            'id_bidang' => ['sometimes', 'required', 'integer', Rule::exists('app_md_bidang', 'id_bidang')->where('flag_del', 0)],
            'name_indikator' => ['sometimes', 'required', 'string', 'max:255'],
            'note_indikator' => ['nullable', 'string', 'max:2000'],
            'bobot_indikator' => ['sometimes', 'required', 'numeric', 'min:0', 'max:10000'],
            'order_indikator' => ['sometimes', 'required', 'integer', 'min:1', 'max:255'],
        ]);

        $updateData = ['tgl_data' => now()];
        if (isset($validated['id_bidang'])) {
            $updateData['id_bidang'] = (int) $validated['id_bidang'];
        }
        if (isset($validated['name_indikator'])) {
            $updateData['name_indikator'] = trim((string) $validated['name_indikator']);
        }
        if (array_key_exists('note_indikator', $validated)) {
            $updateData['note_indikator'] = trim((string) ($validated['note_indikator'] ?? ''));
        }
        if (isset($validated['bobot_indikator'])) {
            $updateData['bobot_indikator'] = (float) $validated['bobot_indikator'];
        }
        if (isset($validated['order_indikator'])) {
            $updateData['order_indikator'] = (int) $validated['order_indikator'];
        }

        DB::table('app_md_indikator')->where('id_indikator', $id)->update($updateData);
        $this->clearMasterDataCaches();

        $updated = DB::table('app_md_indikator')->where('id_indikator', $id)->first();
        $bidang = DB::table('app_md_bidang')->where('id_bidang', $updated->id_bidang)->first();
        $group = (string) ($bidang->group_bidang ?? (((int) $bidang->id_bidang <= 5) ? 'bidang_1' : 'bidang_2'));
        $isB1 = ($group === 'bidang_1' || $group === '60%');

        $formatted = [
            'id' => (int) $updated->id_indikator,
            'id_bidang' => (int) $updated->id_bidang,
            'bidang_order' => (int) ($bidang->order_bidang ?? 1),
            'bidang' => (string) ($bidang->name_bidang ?? 'Bidang'),
            'bidang_code' => (string) ($bidang->code_bidang ?? ''),
            'indikator' => (string) $updated->name_indikator,
            'eviden' => (string) ($updated->note_indikator ?? ''),
            'bobot' => number_format((float) $updated->bobot_indikator, 2),
            'bobot_raw' => (float) $updated->bobot_indikator,
            'order' => (int) $updated->order_indikator,
            'group' => $isB1 ? 'bidang_1' : 'bidang_2',
            'jenis' => $isB1 ? 'KEP. KWARNAS' : 'PETIK PH2530',
            'jenis_short' => $isB1 ? 'Kwarnas' : 'Petik',
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Indikator berhasil diperbarui.',
                'data' => $formatted,
            ], 200, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Indikator berhasil diperbarui.');
    }

    public function destroyIndikator(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $indikator = DB::table('app_md_indikator')->where('id_indikator', $id)->where('flag_del', 0)->first();
        if (! $indikator) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Indikator tidak ditemukan.'], 404, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Indikator tidak ditemukan.');
        }

        DB::table('app_md_indikator')->where('id_indikator', $id)->update([
            'flag_del' => 1,
            'tgl_data' => now(),
        ]);
        $this->clearMasterDataCaches();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Indikator berhasil dihapus.',
                'id' => $id,
            ], 200, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Indikator berhasil dihapus.');
    }

    public function storePenugasanAsesor(Request $request): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $validated = $request->validate([
            'name_tim' => ['required', 'string', 'max:100'],
            'wilayah_tugas' => ['required', 'string', 'max:150'],
            'kwarrans' => ['required_without:kwarran_ids', 'nullable', 'string', 'max:1000'],
            'kwarran_ids' => ['nullable', 'array'],
            'kwarran_ids.*' => ['integer', 'min:1'],
            'order_penugasan' => ['required', 'integer', 'min:1', 'max:255'],
            'id_asesor_user' => ['nullable', 'integer', 'min:1', $this->validAsesorUserRule()],
        ]);

        $scopeResolver = app(ResolveAsesorScope::class);
        $kwarransText = trim((string) ($validated['kwarrans'] ?? ''));
        if (! empty($validated['kwarran_ids'])) {
            $kwarransText = $scopeResolver->formatKwarranNamesByIds($validated['kwarran_ids']);
        }
        $asesorUserId = isset($validated['id_asesor_user']) ? (int) $validated['id_asesor_user'] : null;

        $nextId = DB::transaction(function () use ($validated, $kwarransText, $asesorUserId, $sessionUser, $scopeResolver): int {
            $nextId = ((int) (DB::table('app_md_penugasan_asesor')->max('id_penugasan') ?? 0)) + 1;

            $new = [
                'id_penugasan' => $nextId,
                'name_tim' => trim((string) $validated['name_tim']),
                'wilayah_tugas' => trim((string) $validated['wilayah_tugas']),
                'kwarrans' => $kwarransText,
                'order_penugasan' => (int) $validated['order_penugasan'],
                'id_user' => (int) ($sessionUser['id'] ?? 1),
                'tgl_data' => now(),
                'flag_del' => 0,
            ];
            if (Schema::hasColumn('app_md_penugasan_asesor', 'id_asesor_user')) {
                $new['id_asesor_user'] = $asesorUserId;
            }

            DB::table('app_md_penugasan_asesor')->insert($new);

            if ($asesorUserId !== null) {
                $scopeResolver->syncUserFilterFromAssignments($asesorUserId);
            }

            return $nextId;
        });

        $this->clearMasterDataCaches();

        $formatted = $this->formatPenugasanAsesor(
            DB::table('app_md_penugasan_asesor')->where('id_penugasan', $nextId)->first(),
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Penugasan asesor berhasil ditambahkan.',
                'data' => $formatted,
            ], 201, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Penugasan asesor berhasil ditambahkan.');
    }

    public function updatePenugasanAsesor(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $item = DB::table('app_md_penugasan_asesor')->where('id_penugasan', $id)->where('flag_del', 0)->first();
        if (! $item) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Penugasan asesor tidak ditemukan.'], 404, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Penugasan asesor tidak ditemukan.');
        }

        $validated = $request->validate([
            'name_tim' => ['sometimes', 'required', 'string', 'max:100'],
            'wilayah_tugas' => ['sometimes', 'required', 'string', 'max:150'],
            'kwarrans' => ['sometimes', 'required_without:kwarran_ids', 'nullable', 'string', 'max:1000'],
            'kwarran_ids' => ['nullable', 'array'],
            'kwarran_ids.*' => ['integer', 'min:1'],
            'order_penugasan' => ['sometimes', 'required', 'integer', 'min:1', 'max:255'],
            'id_asesor_user' => ['nullable', 'integer', 'min:1', $this->validAsesorUserRule()],
        ]);

        $scopeResolver = app(ResolveAsesorScope::class);
        $hasAsesorUserCol = Schema::hasColumn('app_md_penugasan_asesor', 'id_asesor_user');
        $previousAsesorUserId = ($hasAsesorUserCol && $item->id_asesor_user !== null)
            ? (int) $item->id_asesor_user
            : null;

        $updateData = ['tgl_data' => now()];
        if (isset($validated['name_tim'])) {
            $updateData['name_tim'] = trim((string) $validated['name_tim']);
        }
        if (isset($validated['wilayah_tugas'])) {
            $updateData['wilayah_tugas'] = trim((string) $validated['wilayah_tugas']);
        }
        if (! empty($validated['kwarran_ids'])) {
            $updateData['kwarrans'] = $scopeResolver->formatKwarranNamesByIds($validated['kwarran_ids']);
        } elseif (isset($validated['kwarrans'])) {
            $updateData['kwarrans'] = trim((string) $validated['kwarrans']);
        }
        if (isset($validated['order_penugasan'])) {
            $updateData['order_penugasan'] = (int) $validated['order_penugasan'];
        }
        if ($hasAsesorUserCol && array_key_exists('id_asesor_user', $validated)) {
            $updateData['id_asesor_user'] = $validated['id_asesor_user'] !== null
                ? (int) $validated['id_asesor_user']
                : null;
        }

        $newAsesorUserId = array_key_exists('id_asesor_user', $updateData)
            ? $updateData['id_asesor_user']
            : $previousAsesorUserId;

        DB::transaction(function () use ($id, $updateData, $previousAsesorUserId, $newAsesorUserId, $scopeResolver): void {
            DB::table('app_md_penugasan_asesor')->where('id_penugasan', $id)->update($updateData);

            if ($previousAsesorUserId !== null && $previousAsesorUserId !== $newAsesorUserId) {
                $scopeResolver->syncUserFilterFromAssignments($previousAsesorUserId);
            }
            if ($newAsesorUserId !== null) {
                $scopeResolver->syncUserFilterFromAssignments((int) $newAsesorUserId);
            }
        });

        $this->clearMasterDataCaches();

        $formatted = $this->formatPenugasanAsesor(
            DB::table('app_md_penugasan_asesor')->where('id_penugasan', $id)->first(),
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Penugasan asesor berhasil diperbarui.',
                'data' => $formatted,
            ], 200, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Penugasan asesor berhasil diperbarui.');
    }

    public function destroyPenugasanAsesor(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $item = DB::table('app_md_penugasan_asesor')->where('id_penugasan', $id)->where('flag_del', 0)->first();
        if (! $item) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Penugasan asesor tidak ditemukan.'], 404, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Penugasan asesor tidak ditemukan.');
        }

        $hasAsesorUserCol = Schema::hasColumn('app_md_penugasan_asesor', 'id_asesor_user');
        $previousAsesorUserId = ($hasAsesorUserCol && $item->id_asesor_user !== null)
            ? (int) $item->id_asesor_user
            : null;
        $scopeResolver = app(ResolveAsesorScope::class);

        DB::transaction(function () use ($id, $previousAsesorUserId, $scopeResolver): void {
            DB::table('app_md_penugasan_asesor')->where('id_penugasan', $id)->update([
                'flag_del' => 1,
                'tgl_data' => now(),
            ]);

            if ($previousAsesorUserId !== null) {
                $scopeResolver->syncUserFilterFromAssignments($previousAsesorUserId);
            }
        });
        $this->clearMasterDataCaches();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Penugasan asesor berhasil dihapus.',
                'id' => $id,
            ], 200, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Penugasan asesor berhasil dihapus.');
    }

    public function storeKomisiAsesor(Request $request): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $validated = $request->validate([
            'name_asesor' => ['required', 'string', 'max:200'],
            'jab_asesor' => ['required', 'string', 'max:150'],
            'note_asesor' => ['nullable', 'string', 'max:255'],
            'foto_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'foto_asesor' => ['nullable', 'string', 'max:500', $this->safeAvatarRule()],
        ]);

        $nextId = ((int) (DB::table('app_md_asesor')->max('id_asesor') ?? 0)) + 1;
        $fotoPath = null;

        if ($request->hasFile('foto_file')) {
            $file = $request->file('foto_file');
            $storedPath = $file->store('asesor', 'public');
            $fotoPath = 'media/asesor/'.basename($storedPath);
        } elseif (! empty($validated['foto_asesor'])) {
            $fotoPath = trim((string) $validated['foto_asesor']);
        }

        $new = [
            'id_asesor' => $nextId,
            'name_asesor' => trim((string) $validated['name_asesor']),
            'jab_asesor' => trim((string) $validated['jab_asesor']),
            'note_asesor' => trim((string) ($validated['note_asesor'] ?? '')),
            'foto_asesor' => $fotoPath,
            'id_user' => (int) ($sessionUser['id'] ?? 1),
            'tgl_data' => now(),
            'flag_del' => 0,
        ];

        DB::table('app_md_asesor')->insert($new);
        $this->clearMasterDataCaches();

        $formatted = [
            'id' => $nextId,
            'name' => $new['name_asesor'],
            'jabatan' => $new['jab_asesor'],
            'tugas' => $new['note_asesor'],
            'foto' => $new['foto_asesor'],
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Anggota komisi evaluasi berhasil ditambahkan.',
                'data' => $formatted,
            ], 201, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Anggota komisi evaluasi berhasil ditambahkan.');
    }

    public function updateKomisiAsesor(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $item = DB::table('app_md_asesor')->where('id_asesor', $id)->where('flag_del', 0)->first();
        if (! $item) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Anggota komisi tidak ditemukan.'], 404, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Anggota komisi tidak ditemukan.');
        }

        $validated = $request->validate([
            'name_asesor' => ['sometimes', 'required', 'string', 'max:200'],
            'jab_asesor' => ['sometimes', 'required', 'string', 'max:150'],
            'note_asesor' => ['nullable', 'string', 'max:255'],
            'foto_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'foto_asesor' => ['nullable', 'string', 'max:500', $this->safeAvatarRule()],
            'remove_foto' => ['nullable', 'boolean'],
        ]);

        $updateData = ['tgl_data' => now()];
        if (isset($validated['name_asesor'])) {
            $updateData['name_asesor'] = trim((string) $validated['name_asesor']);
        }
        if (isset($validated['jab_asesor'])) {
            $updateData['jab_asesor'] = trim((string) $validated['jab_asesor']);
        }
        if (array_key_exists('note_asesor', $validated)) {
            $updateData['note_asesor'] = trim((string) ($validated['note_asesor'] ?? ''));
        }

        if ($request->hasFile('foto_file')) {
            $file = $request->file('foto_file');
            $storedPath = $file->store('asesor', 'public');
            $this->deleteStoredAsesorPhoto($item->foto_asesor ?? null);
            $updateData['foto_asesor'] = 'media/asesor/'.basename($storedPath);
        } elseif (! empty($validated['remove_foto'])) {
            $this->deleteStoredAsesorPhoto($item->foto_asesor ?? null);
            $updateData['foto_asesor'] = null;
        } elseif (array_key_exists('foto_asesor', $validated)) {
            $updateData['foto_asesor'] = ! empty($validated['foto_asesor']) ? trim((string) $validated['foto_asesor']) : null;
        }

        DB::table('app_md_asesor')->where('id_asesor', $id)->update($updateData);
        $this->clearMasterDataCaches();

        $updated = DB::table('app_md_asesor')->where('id_asesor', $id)->first();
        $formatted = [
            'id' => (int) $updated->id_asesor,
            'name' => (string) $updated->name_asesor,
            'jabatan' => (string) $updated->jab_asesor,
            'tugas' => (string) $updated->note_asesor,
            'foto' => ! empty($updated->foto_asesor) ? (string) $updated->foto_asesor : null,
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Anggota komisi evaluasi berhasil diperbarui.',
                'data' => $formatted,
            ], 200, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Anggota komisi evaluasi berhasil diperbarui.');
    }

    public function destroyKomisiAsesor(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $item = DB::table('app_md_asesor')->where('id_asesor', $id)->where('flag_del', 0)->first();
        if (! $item) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Anggota komisi tidak ditemukan.'], 404, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Anggota komisi tidak ditemukan.');
        }

        DB::table('app_md_asesor')->where('id_asesor', $id)->update([
            'flag_del' => 1,
            'tgl_data' => now(),
        ]);
        $this->clearMasterDataCaches();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Anggota komisi evaluasi berhasil dihapus.',
                'id' => $id,
            ], 200, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Anggota komisi evaluasi berhasil dihapus.');
    }

    public function storeConfig(Request $request): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $validated = $request->validate([
            'name_config' => ['required', 'string', 'max:50'],
            'comt_config' => ['required', 'string', 'max:255'],
            'value_config' => ['required', 'string', 'max:255'],
        ]);

        $code = strtoupper(trim((string) $validated['name_config']));
        $comt = trim((string) $validated['comt_config']);
        $val = trim((string) $validated['value_config']);

        if ($code === 'TH_PERIODE' && ! $this->isValidPeriodeYear($val)) {
            $errorMsg = 'Tahun periode evaluasi harus berupa 4 digit angka (minimal 2000).';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 422, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', $errorMsg);
        }

        $existing = DB::table('app_sys_config')
            ->where('name_config', $code)
            ->where('flag_del', 0)
            ->first();

        if ($existing) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => "Kode konfigurasi {$code} sudah ada."], 422, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', "Kode konfigurasi {$code} sudah ada.");
        }

        $actorId = (int) ($sessionUser['id'] ?? 1);
        $nextId = DB::transaction(function () use ($code, $comt, $val, $actorId): int {
            $nextId = ((int) (DB::table('app_sys_config')->max('id_config') ?? 0)) + 1;

            DB::table('app_sys_config')->insert([
                'id_config' => $nextId,
                'name_config' => $code,
                'comt_config' => $comt,
                'value_config' => $val,
                'id_user' => $actorId,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);

            if ($code === 'TH_PERIODE') {
                Periode::ensurePeriodForYear((int) $val, $actorId);
            }

            return $nextId;
        });

        if ($code === 'TH_PERIODE') {
            $request->session()->put('admin_dashboard_periode', (int) $val);
        }
        $this->clearMasterDataCaches();

        $formatted = [
            'id' => $nextId,
            'code' => $code,
            'name' => $comt,
            'value' => $val,
            'status' => $this->resolveConfigStatus($code, $val),
        ];

        if ($request->wantsJson()) {
            return response()->json(
                $this->buildConfigResponsePayload('Konfigurasi sistem berhasil ditambahkan.', $formatted, $code, $val),
                201,
                self::NO_STORE_HEADERS,
            );
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Konfigurasi sistem berhasil ditambahkan.');
    }

    public function updateConfig(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $item = DB::table('app_sys_config')->where('id_config', $id)->where('flag_del', 0)->first();
        if (! $item) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Konfigurasi tidak ditemukan.'], 404, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Konfigurasi tidak ditemukan.');
        }

        $validated = $request->validate([
            'name_config' => ['sometimes', 'required', 'string', 'max:50'],
            'comt_config' => ['sometimes', 'required', 'string', 'max:255'],
            'value_config' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        $effectiveCode = isset($validated['name_config'])
            ? strtoupper(trim((string) $validated['name_config']))
            : strtoupper(trim((string) $item->name_config));
        $effectiveVal = isset($validated['value_config'])
            ? trim((string) $validated['value_config'])
            : trim((string) $item->value_config);

        if ($effectiveCode === 'TH_PERIODE' && ! $this->isValidPeriodeYear($effectiveVal)) {
            $errorMsg = 'Tahun periode evaluasi harus berupa 4 digit angka (minimal 2000).';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 422, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', $errorMsg);
        }

        $updateData = ['tgl_data' => now()];
        if (isset($validated['name_config'])) {
            $duplicate = DB::table('app_sys_config')
                ->where('name_config', $effectiveCode)
                ->where('id_config', '!=', $id)
                ->where('flag_del', 0)
                ->exists();

            if ($duplicate) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => "Kode konfigurasi {$effectiveCode} sudah ada."], 422, self::NO_STORE_HEADERS);
                }

                return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', "Kode konfigurasi {$effectiveCode} sudah ada.");
            }

            $updateData['name_config'] = $effectiveCode;
        }
        if (isset($validated['comt_config'])) {
            $updateData['comt_config'] = trim((string) $validated['comt_config']);
        }
        if (isset($validated['value_config'])) {
            $updateData['value_config'] = $effectiveVal;
        }

        $actorId = (int) ($sessionUser['id'] ?? 1);
        DB::transaction(function () use ($id, $updateData, $effectiveCode, $effectiveVal, $actorId): void {
            DB::table('app_sys_config')->where('id_config', $id)->update($updateData);

            if ($effectiveCode === 'TH_PERIODE') {
                Periode::ensurePeriodForYear((int) $effectiveVal, $actorId);
            }
        });

        $updated = DB::table('app_sys_config')->where('id_config', $id)->first();
        $code = (string) $updated->name_config;
        $val = (string) $updated->value_config;

        if ($code === 'TH_PERIODE') {
            $request->session()->put('admin_dashboard_periode', (int) $val);
        }
        $this->clearMasterDataCaches();

        $formatted = [
            'id' => (int) $updated->id_config,
            'code' => $code,
            'name' => (string) $updated->comt_config,
            'value' => $val,
            'status' => $this->resolveConfigStatus($code, $val),
        ];

        if ($request->wantsJson()) {
            return response()->json(
                $this->buildConfigResponsePayload('Konfigurasi sistem berhasil diperbarui.', $formatted, $code, $val),
                200,
                self::NO_STORE_HEADERS,
            );
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Konfigurasi sistem berhasil diperbarui.');
    }

    private function isValidPeriodeYear(string $value): bool
    {
        return preg_match('/\A\d{4}\z/', $value) === 1
            && (int) $value >= 2000
            && (int) $value <= 9999;
    }

    private function resolveConfigStatus(string $code, string $val): string
    {
        return match ($code) {
            'ENTRY_MODE', 'VERIFIKASI_MODE' => ($val === '1') ? 'Aktif (Terbuka)' : 'Nonaktif (Terkunci)',
            'TH_PERIODE' => 'Periode Aktif',
            default => ($val === '1') ? 'Aktif (Terbuka)' : (($val === '0') ? 'Nonaktif (Terkunci)' : 'Aktif'),
        };
    }

    /**
     * @param  array<string, mixed>  $formatted
     * @return array<string, mixed>
     */
    private function buildConfigResponsePayload(string $message, array $formatted, string $code, string $val): array
    {
        $payload = [
            'success' => true,
            'message' => $message,
            'data' => $formatted,
        ];

        if ($code === 'TH_PERIODE' && $this->isValidPeriodeYear($val)) {
            $year = (int) $val;
            $payload['active_year'] = $year;
            $payload['periods'] = Periode::resolveWithAvailable($year)['options'];
        }

        return $payload;
    }

    public function destroyConfig(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $role = $request->session()->get('user_role');
        $sessionUser = $request->session()->get('admin');

        if ($role !== 'admin' || ! is_array($sessionUser) || empty($sessionUser)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak. Sesi admin diperlukan.'], 403, self::NO_STORE_HEADERS);
            }

            return redirect()->route('home')->with('login_feedback', [
                'success' => false,
                'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
                'role' => 'asesor',
            ]);
        }

        $item = DB::table('app_sys_config')->where('id_config', $id)->where('flag_del', 0)->first();
        if (! $item) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Konfigurasi tidak ditemukan.'], 404, self::NO_STORE_HEADERS);
            }

            return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Konfigurasi tidak ditemukan.');
        }

        DB::table('app_sys_config')->where('id_config', $id)->update([
            'flag_del' => 1,
            'tgl_data' => now(),
        ]);
        $this->clearMasterDataCaches();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Konfigurasi sistem berhasil dihapus.',
                'id' => $id,
            ], 200, self::NO_STORE_HEADERS);
        }

        return redirect()->route('admin.tab', ['tab' => 'master_data'])->with('toast', 'Konfigurasi sistem berhasil dihapus.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $kwarrans
     * @return array<int, array<string, mixed>>
     */
    private function getCachedLeaderboard(array $kwarrans, ?int $requestedYear = null): array
    {
        $periode = Periode::resolveWithAvailable($requestedYear)['selected'];
        $periodeId = (int) ($periode?->id_periode ?? 1);

        // Cache brief 15s window invalidated on writes so concurrent polling avoids repeated aggregations.
        return Cache::remember(
            self::leaderboardCacheKey($periodeId),
            now()->addSeconds(15),
            fn (): array => $this->buildLeaderboard($kwarrans, $requestedYear),
        );
    }

    /**
     * The official assessment categories loaded directly from app_md_bidang and app_md_indikator
     *
     * @return array<int, array<string, mixed>>
     */
    private function getCategories(?int $requestedYear = null): array
    {
        $bidangs = DB::table('app_md_bidang')
            ->where('flag_del', 0)
            ->orderBy('order_bidang')
            ->get();

        if ($bidangs->isEmpty()) {
            return [];
        }

        $indicatorCounts = DB::table('app_md_indikator')
            ->where('flag_del', 0)
            ->groupBy('id_bidang')
            ->select('id_bidang', DB::raw('count(*) as total'))
            ->pluck('total', 'id_bidang');

        $periode = Periode::resolveWithAvailable($requestedYear)['selected'];
        $peakByBidang = SauranData::peakPointsByBidang((int) ($periode?->id_periode ?? 1));

        $idMap = config('sauran.category_id_map', []);
        $definitions = collect(config('sauran.categories', []));

        return $bidangs->map(function ($b) use ($indicatorCounts, $peakByBidang, $idMap, $definitions): array {
            $id = (int) $b->id_bidang;
            $slug = $idMap[$id] ?? strtolower(str_replace([' ', '-', '_'], '', (string) $b->code_bidang));
            if ($slug === 'kepramukaan') {
                $slug = 'pramuka';
            }
            $weight = (float) $b->bobot_bidang;
            $def = $definitions->get($slug) ?? $definitions->first(fn ($c) => ($c['database_id'] ?? null) === $id);
            $group = ! empty($b->group_bidang)
                ? (in_array((string) $b->group_bidang, ['bidang_2', '2', '40%'], true) ? 'bidang_2' : 'bidang_1')
                : ($def['bidang_group'] ?? ($id <= 5 ? 'bidang_1' : 'bidang_2'));

            return [
                'id' => $slug,
                'id_bidang' => $id,
                'name' => (string) $b->name_bidang,
                'code' => (string) $b->code_bidang,
                'weight' => $weight,
                'weight_label' => (fmod($weight, 1.0) === 0.0 ? (int) $weight : number_format($weight, 1)).'%',
                'peak_points_mandiri' => (float) ($peakByBidang['mandiri'][$id] ?? 0.0),
                'peak_points_akhir' => (float) ($peakByBidang['akhir'][$id] ?? 0.0),
                'bidang_group' => $group,
                'icon' => 'folder',
                'count' => (int) ($indicatorCounts[$id] ?? 0),
            ];
        })->all();
    }

    /**
     * Resolve active Kwarran data from the unified leaderboard
     *
     * @param  array<int, array<string, mixed>>  $leaderboard
     * @return array<string, mixed>
     */
    private function resolveActiveKwarran(array $leaderboard, string $query): array
    {
        $normalizedQuery = trim($query);

        if ($normalizedQuery !== '') {
            // Exact match first to prevent substring collisions (e.g. "Kwarran Parung" matching "Kwarran Parung Panjang")
            foreach ($leaderboard as $k) {
                if (
                    strcasecmp(trim($k['name']), $normalizedQuery) === 0
                    || strcasecmp(trim((string) ($k['district'] ?? '')), $normalizedQuery) === 0
                ) {
                    return $k;
                }
            }

            foreach ($leaderboard as $k) {
                if (stripos($k['name'], $normalizedQuery) !== false || stripos($normalizedQuery, $k['name']) !== false) {
                    return $k;
                }
            }
        }

        // Default to first ranked kwarran
        return $leaderboard[0] ?? [];
    }

    /**
     * Build 40 Kwarran unified dataset with mathematically consistent scores,
     * verification statuses, and ranking.
     *
     * @param  array<int, array<string, mixed>>  $kwarrans
     * @return array<int, array<string, mixed>>
     */
    private function buildLeaderboard(array $kwarrans, ?int $requestedYear = null): array
    {
        $periode = Periode::resolveWithAvailable($requestedYear)['selected'];
        $periodeId = $periode?->id_periode ?? 1;

        $bidangs = DB::table('app_md_bidang')
            ->where('flag_del', 0)
            ->orderBy('order_bidang')
            ->get();

        $bidangMaxPoints = DB::table('app_md_indikator')
            ->where('flag_del', 0)
            ->groupBy('id_bidang')
            ->select([
                'id_bidang',
                DB::raw('COALESCE(SUM(bobot_indikator), 0) as max_pts'),
                DB::raw('COUNT(*) as cnt'),
            ])
            ->get()
            ->keyBy('id_bidang');

        $totalIndicatorsCount = (int) ($bidangMaxPoints->sum('cnt') ?: 165);

        $defaultScoreKeys = [
            1 => 'organisasi',
            2 => 'keuangan',
            3 => 'humas',
            4 => 'pramuka',
            5 => 'diklat',
            6 => 'petik_garuda',
            7 => 'petik_teladan',
            8 => 'petik_pembina',
            9 => 'petik_akreditasi',
            10 => 'petik_abdimas',
            11 => 'petik_kampung',
            12 => 'petik_sinergitas',
            13 => 'petik_digital',
            14 => 'petik_forum',
            15 => 'petik_dkr',
            16 => 'petik_kelola',
        ];
        $idMap = config('sauran.category_id_map', []);
        $scoreKeyByBidangId = $defaultScoreKeys;
        foreach ($bidangs as $b) {
            $bId = (int) $b->id_bidang;
            if (! isset($scoreKeyByBidangId[$bId])) {
                $mapped = $idMap[$bId] ?? strtolower(str_replace([' ', '-', '_'], '', (string) $b->code_bidang));
                $scoreKeyByBidangId[$bId] = $mapped ?: ('bidang_'.$bId);
            }
        }

        // Aggregate real assessment sums from app_md_penilaian per instansi & bidang
        $penilaianSums = DB::table('app_md_penilaian as pen')
            ->join('app_md_indikator as ind', function ($join): void {
                $join->on('ind.id_indikator', '=', 'pen.id_indikator')
                    ->where('ind.flag_del', 0);
            })
            ->where('pen.id_periode', $periodeId)
            ->where('pen.flag_del', 0)
            ->groupBy('pen.id_instansi', 'ind.id_bidang')
            ->select([
                'pen.id_instansi',
                'ind.id_bidang',
                DB::raw('COALESCE(SUM(pen.val_nilai0), 0) as sum_self'),
                DB::raw('COALESCE(SUM(pen.val_nilai1), 0) as sum_asesor'),
            ])
            ->get()
            ->groupBy('id_instansi');

        // Aggregate filled & verification statuses from app_md_penilaian per instansi
        $dbStats = DB::table('app_md_penilaian as pen')
            ->join('app_md_indikator as ind', function ($join): void {
                $join->on('ind.id_indikator', '=', 'pen.id_indikator')
                    ->where('ind.flag_del', 0);
            })
            ->where('pen.id_periode', $periodeId)
            ->where('pen.flag_del', 0)
            ->groupBy('pen.id_instansi')
            ->select([
                'pen.id_instansi',
                DB::raw("COUNT(CASE WHEN (pen.jum_nilai0 > 0 OR pen.val_nilai0 > 0 OR (pen.url_eviden IS NOT NULL AND pen.url_eviden != '')) THEN 1 END) as db_filled"),
                DB::raw('COUNT(CASE WHEN (pen.val_nilai1 > 0 OR pen.jum_nilai1 > 0) THEN 1 END) as db_sah'),
                DB::raw("COUNT(CASE WHEN ((pen.note_asesor IS NOT NULL AND pen.note_asesor != '') AND pen.val_nilai1 = 0 AND pen.jum_nilai1 = 0) THEN 1 END) as db_revisi"),
            ])
            ->get()
            ->keyBy('id_instansi');

        $peakByBidang = [];
        foreach ($kwarrans as $k) {
            $instId = $k['id_instansi'] ?? null;
            if ($instId === null) {
                continue;
            }
            foreach ($penilaianSums->get($instId, collect()) as $row) {
                $bId = (int) $row->id_bidang;
                $val = round(max(0.0, (float) $row->sum_asesor), 2);
                if ($val > ($peakByBidang[$bId] ?? 0.0)) {
                    $peakByBidang[$bId] = $val;
                }
            }
        }

        $leaderboard = [];

        foreach ($kwarrans as $k) {
            $instId = $k['id_instansi'] ?? null;
            $name = (string) ($k['name'] ?? '');
            $instSums = $instId !== null
                ? ($penilaianSums->get($instId, collect())->keyBy('id_bidang'))
                : collect();

            $scores = array_fill_keys(array_values($scoreKeyByBidangId), 0.0);
            $radarKwarnas = [];
            $radarPetik = [];
            $subtotal1 = 0.0;
            $subtotal2 = 0.0;

            foreach ($bidangs as $bidang) {
                $bidangId = (int) $bidang->id_bidang;
                $scoreKey = $scoreKeyByBidangId[$bidangId] ?? null;
                if ($scoreKey === null) {
                    continue;
                }

                $weight = (float) $bidang->bobot_bidang;
                $rawAsesor = round(max(0.0, (float) ($instSums->get($bidangId)?->sum_asesor ?? 0)), 2);
                $maxPoints = (float) ($bidangMaxPoints->get($bidangId)?->max_pts ?? 0.0);
                $weightedScore = SauranData::weightedCategoryScore($rawAsesor, $maxPoints, $weight);
                $pct = $weight > 0.0 ? min(100, (int) round(($weightedScore / $weight) * 100)) : 0;

                $scores[$scoreKey] = $weightedScore;

                $isGroup1 = in_array((string) ($bidang->group_bidang ?? 'bidang_1'), ['bidang_1', '1', '60%'], true) || $bidangId <= 5;
                if ($isGroup1) {
                    $subtotal1 += $weightedScore;
                    $radarKwarnas[$scoreKey] = $pct;
                } else {
                    $subtotal2 += $weightedScore;
                    $petikShortKey = str_replace('petik_', '', $scoreKey);
                    $radarPetik[$petikShortKey] = $pct;
                }
            }

            $subtotal1 = round($subtotal1, 2);
            $subtotal2 = round($subtotal2, 2);
            $total = round($subtotal1 + $subtotal2, 2);

            $scores['subtotal_bidang_1'] = $subtotal1;
            $scores['subtotal_bidang_2'] = $subtotal2;
            $scores['total'] = $total;

            $stat = $instId !== null ? $dbStats->get($instId) : null;
            $filled = $stat ? (int) $stat->db_filled : 0;
            $sah = $stat ? (int) $stat->db_sah : 0;
            $revisi = $stat ? (int) $stat->db_revisi : 0;
            $menunggu = max(0, $filled - $sah - $revisi);

            $leaderboard[] = [
                'rank' => 0,
                'id' => '',
                'id_instansi' => $instId,
                'name' => $name,
                'district' => $k['district'] ?? trim(str_replace('Kwarran', '', $name)),
                'wilayah' => $k['zone_label'] ?? 'Wilayah I',
                'gudep_info' => (string) ($k['address'] ?? ($k['zone_label'] ?? '')),
                'total_bobot' => (int) round($total * 10),
                'subtotal_bidang_1' => $subtotal1,
                'subtotal_bidang_2' => $subtotal2,
                'scores' => $scores,
                'skor_total' => $total,
                'predikat' => 'Belum Dinilai',
                'predikat_short' => 'Belum Dinilai',
                'badge_class' => 'bg-stone-100 text-stone-600 border-stone-200',
                'zone_badge' => 'Zona Pembinaan',
                'gap_to_first' => 0.0,
                'progress' => [
                    'filled' => $filled,
                    'total' => $totalIndicatorsCount,
                    'percent' => min(100, round(($filled / $totalIndicatorsCount) * 100)),
                ],
                'progress_filled' => $filled,
                'progress_total' => $totalIndicatorsCount,
                'progress_percent' => min(100, round(($filled / $totalIndicatorsCount) * 100)),
                'verifikasi' => [
                    'approved' => $sah,
                    'sah' => $sah,
                    'revisi' => $revisi,
                    'menunggu' => $menunggu,
                ],
                'documents' => [
                    'folders' => $filled,
                    'status' => $filled > 0 ? 'Tautan Terisi' : 'Belum Ada Berkas',
                ],
                'radar_percents' => $radarKwarnas,
                'radar_percents_petik' => $radarPetik,
            ];
        }

        usort($leaderboard, function (array $a, array $b): int {
            $cmpScore = ($b['skor_total'] <=> $a['skor_total']);
            if ($cmpScore !== 0) {
                return $cmpScore;
            }

            $cmpFilled = ($b['progress_filled'] <=> $a['progress_filled']);
            if ($cmpFilled !== 0) {
                return $cmpFilled;
            }

            return strcmp($a['name'], $b['name']);
        });

        $topScore = (float) ($leaderboard[0]['skor_total'] ?? 0.0);

        foreach ($leaderboard as $idx => &$entry) {
            $rank = $idx + 1;
            $entry['rank'] = $rank;
            $padded = str_pad((string) $rank, 2, '0', STR_PAD_LEFT);
            $entry['id'] = "{$padded}.{$padded}";
            $entry['gap_to_first'] = round(max(0.0, $topScore - (float) $entry['skor_total']), 2);

            [$predikat, $predikatShort, $badgeClass, $zoneBadge] = $this->resolvePredikatMetadata(
                $rank,
                (float) $entry['skor_total'],
            );
            $entry['predikat'] = $predikat;
            $entry['predikat_short'] = $predikatShort;
            $entry['badge_class'] = $badgeClass;
            $entry['zone_badge'] = $zoneBadge;
        }
        unset($entry);

        return array_slice($leaderboard, 0, 40);
    }

    /**
     * Determine official predikat and styling badge from rank and score.
     *
     * @return array{0: string, 1: string, 2: string, 3: string}
     */
    private function resolvePredikatMetadata(int $rank, float $total): array
    {
        if ($total <= 0.0) {
            return [
                'Belum Dinilai',
                'Belum Dinilai',
                'bg-stone-100 text-stone-600 border-stone-200',
                'Zona Pembinaan',
            ];
        }

        if ($rank === 1) {
            return [
                'Tergiat Utama (A)',
                'Tergiat Utama',
                'bg-emerald-100 text-emerald-800 border-emerald-200',
                'Zona Emas',
            ];
        }

        if ($rank === 2) {
            return [
                'Tergiat Madya (A)',
                'Tergiat Madya',
                'bg-emerald-100 text-emerald-800 border-emerald-200',
                'Zona Emas',
            ];
        }

        if ($rank === 3) {
            return [
                'Tergiat Pratama (A)',
                'Tergiat Pratama',
                'bg-emerald-100 text-emerald-800 border-emerald-200',
                'Zona Emas',
            ];
        }

        if ($total >= 70.0) {
            return [
                'Akreditasi A',
                'Akreditasi A',
                'bg-emerald-50 text-emerald-700 border-emerald-200',
                'Zona Perak',
            ];
        }

        if ($total >= 55.0) {
            return [
                'Akreditasi B',
                'Akreditasi B',
                'bg-amber-50 text-amber-800 border-amber-200',
                'Zona Perak',
            ];
        }

        return [
            'Akreditasi C',
            'Akreditasi C',
            'bg-stone-100 text-stone-700 border-stone-200',
            'Zona Perunggu',
        ];
    }

    /**
     * Get Master Data matching the live database tables:
     * BIDANG, INDIKATOR, ASESOR (10 Territory & 5 Komisi), CONFIG, USERS
     *
     * @return array<string, mixed>
     */
    private function getMasterData(int $currentAdminId = 0): array
    {
        // 1. Bidang from app_md_bidang
        $bidangs = DB::table('app_md_bidang')
            ->where('flag_del', 0)
            ->orderBy('order_bidang')
            ->orderBy('id_bidang')
            ->get()
            ->map(function ($b): array {
                $group = (string) ($b->group_bidang ?? (((int) $b->id_bidang <= 5) ? 'bidang_1' : 'bidang_2'));
                $isB1 = ($group === 'bidang_1' || $group === '60%');

                return [
                    'id' => (int) $b->id_bidang,
                    'code' => (string) $b->code_bidang,
                    'name' => (string) $b->name_bidang,
                    'bobot' => number_format((float) $b->bobot_bidang, 2),
                    'bobot_raw' => (float) $b->bobot_bidang,
                    'order' => (int) $b->order_bidang,
                    'group' => $isB1 ? 'bidang_1' : 'bidang_2',
                    'jenis' => $isB1 ? '60%' : '40%',
                    'jenis_label' => $isB1 ? '60%: KEP. KWARNAS 179/2013' : '40%: PETIK PH2530',
                    'jenis_short' => $isB1 ? '60% Kwarnas' : '40% Petik',
                ];
            })
            ->all();

        // 2. Asesors (Wilayah Penugasan from app_md_penugasan_asesor + Komisi Inti from app_md_asesor)
        $asesorTerritories = [];
        $hasAsesorUserCol = Schema::hasTable('app_md_penugasan_asesor') && Schema::hasColumn('app_md_penugasan_asesor', 'id_asesor_user');
        if (Schema::hasTable('app_md_penugasan_asesor')) {
            $query = DB::table('app_md_penugasan_asesor as p')
                ->where('p.flag_del', 0)
                ->orderBy('p.order_penugasan')
                ->orderBy('p.id_penugasan');

            if ($hasAsesorUserCol) {
                $query->leftJoin('app_md_user as u', function ($join): void {
                    $join->on('u.id_user', '=', 'p.id_asesor_user')
                        ->where('u.flag_del', 0);
                })->select([
                    'p.*',
                    'u.login_user as asesor_username',
                    'u.name_user as asesor_name',
                ]);
            } else {
                $query->select('p.*');
            }

            $asesorTerritories = $query
                ->get()
                ->map(fn ($t): array => $this->formatPenugasanAsesor($t))
                ->all();
        }

        if ($asesorTerritories === []) {
            $asesorTerritories = [
                ['id' => 1, 'name' => 'Asesor #1', 'wilayah' => 'Wilayah Penugasan I', 'kwarrans' => 'KWARRAN BABAKAN MADANG, BOJONG GEDE, CARINGIN, CARIU', 'order' => 1, 'id_asesor_user' => null, 'asesor_username' => null, 'asesor_name' => null],
                ['id' => 2, 'name' => 'Asesor #2', 'wilayah' => 'Wilayah Penugasan II', 'kwarrans' => 'KWARRAN CIAMPEA, CIAWI, CIBINONG, CIBUNGBULANG', 'order' => 2, 'id_asesor_user' => null, 'asesor_username' => null, 'asesor_name' => null],
                ['id' => 3, 'name' => 'Asesor #3', 'wilayah' => 'Wilayah Penugasan III', 'kwarrans' => 'KWARRAN CIGOMBONG, CIGUDEG, CIJERUK, CILEUNGSI', 'order' => 3, 'id_asesor_user' => null, 'asesor_username' => null, 'asesor_name' => null],
                ['id' => 4, 'name' => 'Asesor #4', 'wilayah' => 'Wilayah Penugasan IV', 'kwarrans' => 'KWARRAN CIOMAS, CISARUA, CISEENG, CITEUREUP', 'order' => 4, 'id_asesor_user' => null, 'asesor_username' => null, 'asesor_name' => null],
                ['id' => 5, 'name' => 'Asesor #5', 'wilayah' => 'Wilayah Penugasan V', 'kwarrans' => 'KWARRAN DRAMAGA, GUNUNG PUTRI, GUNUNG SINDUR, JASINGA', 'order' => 5, 'id_asesor_user' => null, 'asesor_username' => null, 'asesor_name' => null],
                ['id' => 6, 'name' => 'Asesor #6', 'wilayah' => 'Wilayah Penugasan VI', 'kwarrans' => 'KWARRAN JONGGOL, KEMANG, KLAPANUNGGAL, LEUWILIANG', 'order' => 6, 'id_asesor_user' => null, 'asesor_username' => null, 'asesor_name' => null],
                ['id' => 7, 'name' => 'Asesor #7', 'wilayah' => 'Wilayah Penugasan VII', 'kwarrans' => 'KWARRAN LEUWISADENG, MEGAMENDUNG, NANGGUNG, PAMIJAHAN', 'order' => 7, 'id_asesor_user' => null, 'asesor_username' => null, 'asesor_name' => null],
                ['id' => 8, 'name' => 'Asesor #8', 'wilayah' => 'Wilayah Penugasan VIII', 'kwarrans' => 'KWARRAN PARUNG, PARUNG PANJANG, RANCABUNGUR, RUMPIN', 'order' => 8, 'id_asesor_user' => null, 'asesor_username' => null, 'asesor_name' => null],
                ['id' => 9, 'name' => 'Asesor #9', 'wilayah' => 'Wilayah Penugasan IX', 'kwarrans' => 'KWARRAN SUKAJAYA, SUKAMAKMUR, SUKARAJA, TAJURHALANG', 'order' => 9, 'id_asesor_user' => null, 'asesor_username' => null, 'asesor_name' => null],
                ['id' => 10, 'name' => 'Asesor #10', 'wilayah' => 'Wilayah Penugasan X', 'kwarrans' => 'KWARRAN TAMANSARI, TANJUNGSARI, TENJO, TENJOLAYA', 'order' => 10, 'id_asesor_user' => null, 'asesor_username' => null, 'asesor_name' => null],
            ];
        }

        // Komisi Inti from app_md_asesor
        $komisiInti = DB::table('app_md_asesor')
            ->where('flag_del', 0)
            ->orderBy('id_asesor')
            ->get()
            ->map(fn ($a): array => [
                'id' => (int) $a->id_asesor,
                'name' => (string) $a->name_asesor,
                'jabatan' => (string) $a->jab_asesor,
                'tugas' => (string) $a->note_asesor,
                'foto' => ! empty($a->foto_asesor) ? (string) $a->foto_asesor : null,
            ])
            ->all();

        // 3. Configs from app_sys_config & app_md_periode
        $thPeriode = Periode::resolveWithAvailable()['selectedYear'];

        // 3. Configs from app_sys_config
        $configs = [];
        if (Schema::hasTable('app_sys_config')) {
            $configs = DB::table('app_sys_config')
                ->where('flag_del', 0)
                ->orderBy('id_config')
                ->get()
                ->map(function ($cfg): array {
                    $code = (string) $cfg->name_config;
                    $val = (string) $cfg->value_config;
                    $status = match ($code) {
                        'ENTRY_MODE', 'VERIFIKASI_MODE' => ($val === '1') ? 'Aktif (Terbuka)' : 'Nonaktif (Terkunci)',
                        'TH_PERIODE' => 'Periode Aktif',
                        default => ($val === '1') ? 'Aktif (Terbuka)' : (($val === '0') ? 'Nonaktif (Terkunci)' : 'Aktif'),
                    };

                    return [
                        'id' => (int) $cfg->id_config,
                        'code' => $code,
                        'name' => (string) ($cfg->comt_config ?: $cfg->name_config),
                        'value' => $val,
                        'status' => $status,
                    ];
                })
                ->all();
        }

        if ($configs === []) {
            $configs = [
                ['id' => 1, 'code' => 'ENTRY_MODE', 'name' => 'Mode Entry Eviden', 'value' => '1', 'status' => 'Aktif (Terbuka)'],
                ['id' => 2, 'code' => 'VERIFIKASI_MODE', 'name' => 'Mode Verifikasi Asesor', 'value' => '1', 'status' => 'Aktif (Terbuka)'],
                ['id' => 3, 'code' => 'TH_PERIODE', 'name' => 'Tahun Periode Evaluasi', 'value' => (string) $thPeriode, 'status' => 'Periode Aktif'],
            ];
        }

        // 4. All Kwarrans list for Asesor Territory & Account scope selection
        $allKwarrans = [];
        $allKwarranOptions = [];
        if (Schema::hasTable('app_md_instansi')) {
            $kwRows = DB::table('app_md_instansi')
                ->where('cat_instansi', 'KWARRAN')
                ->where('flag_del', 0)
                ->orderBy('name_instansi')
                ->get(['id_instansi', 'name_instansi', 'code_instansi']);
            $allKwarrans = $kwRows->pluck('name_instansi')->all();
            $allKwarranOptions = $kwRows->map(fn ($k): array => [
                'id' => (int) $k->id_instansi,
                'name' => (string) $k->name_instansi,
                'code' => (string) $k->code_instansi,
            ])->all();
        }
        if (empty($allKwarrans)) {
            $allKwarrans = array_column(SauranData::getKwarrans(), 'name');
        }

        // 5. Indikators for master table view
        $allIndikatorsTable = $this->getAllIndikatorsFlat($bidangs);

        // 6. FAQs for landing page CMS management
        $faqs = SauranData::getFaqs();

        // 7. Account Directory (never exposing password hashes)
        $users = [];
        $asesorUsers = [];
        if (Schema::hasTable('app_md_user')) {
            $instansiNames = DB::table('app_md_instansi')
                ->where('cat_instansi', 'KWARRAN')
                ->where('flag_del', 0)
                ->pluck('name_instansi', 'id_instansi');

            $userRows = DB::table('app_md_user')
                ->where('flag_del', 0)
                ->orderBy('level_user')
                ->orderBy('id_user')
                ->get([
                    'id_user',
                    'name_user',
                    'login_user',
                    'level_user',
                    'id_instansi',
                    'filter3',
                ]);

            foreach ($userRows as $u) {
                $instName = isset($instansiNames[(int) $u->id_instansi])
                    ? (string) $instansiNames[(int) $u->id_instansi]
                    : null;
                $formattedUser = AdminUserController::formatUserRecord($u, $instName, $currentAdminId);
                $users[] = $formattedUser;
                if ($formattedUser['role_key'] === 'asesor') {
                    $asesorUsers[] = [
                        'id' => $formattedUser['id'],
                        'username' => $formattedUser['username'],
                        'name' => $formattedUser['name'],
                        'filter3' => $formattedUser['filter3'],
                    ];
                }
            }
        }

        return [
            'bidangs' => $bidangs,
            'asesors' => $asesorTerritories,
            'asesor_users' => $asesorUsers,
            'komisi' => $komisiInti,
            'configs' => $configs,
            'faqs' => $faqs,
            'users' => $users,
            'indikators' => $allIndikatorsTable,
            'all_kwarrans' => $allKwarrans,
            'all_kwarran_options' => $allKwarranOptions,
        ];
    }

    private function validAsesorUserRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if ($value === null || $value === '') {
                return;
            }

            $user = DB::table('app_md_user')
                ->where('id_user', (int) $value)
                ->where('flag_del', 0)
                ->first(['id_user', 'name_user', 'login_user', 'level_user', 'id_instansi', 'filter3']);

            if ($user === null) {
                $fail('Akun penilai tidak ditemukan atau sudah nonaktif.');

                return;
            }

            $isKwarran = (int) $user->id_instansi > 0
                && DB::table('app_md_instansi')
                    ->where('id_instansi', (int) $user->id_instansi)
                    ->where('cat_instansi', 'KWARRAN')
                    ->where('flag_del', 0)
                    ->exists();

            $formatted = AdminUserController::formatUserRecord($user, $isKwarran ? 'kwarran' : null, 0);
            if ($formatted['role_key'] !== 'asesor') {
                $fail('Akun yang ditautkan harus berperan sebagai Tim Penilai (Asesor).');
            }
        };
    }

    /** @return array<string, mixed> */
    private function formatPenugasanAsesor(object $row): array
    {
        $asesorUserId = property_exists($row, 'id_asesor_user') && $row->id_asesor_user !== null
            ? (int) $row->id_asesor_user
            : null;
        $asesorUsername = property_exists($row, 'asesor_username') ? $row->asesor_username : null;
        $asesorName = property_exists($row, 'asesor_name') ? $row->asesor_name : null;

        if ($asesorUserId !== null && $asesorUsername === null && Schema::hasTable('app_md_user')) {
            $linkedUser = DB::table('app_md_user')
                ->where('id_user', $asesorUserId)
                ->where('flag_del', 0)
                ->first(['login_user', 'name_user']);
            $asesorUsername = $linkedUser?->login_user;
            $asesorName = $linkedUser?->name_user;
        }

        return [
            'id' => (int) $row->id_penugasan,
            'name' => (string) $row->name_tim,
            'wilayah' => (string) $row->wilayah_tugas,
            'kwarrans' => (string) $row->kwarrans,
            'order' => (int) ($row->order_penugasan ?? 1),
            'id_asesor_user' => $asesorUserId,
            'asesor_username' => $asesorUsername !== null ? (string) $asesorUsername : null,
            'asesor_name' => $asesorName !== null ? (string) $asesorName : null,
        ];
    }

    /**
     * Build chart datasets for bar chart and radar chart
     *
     * @param  array<int, array<string, mixed>>  $leaderboard
     * @return array<string, mixed>
     */
    private function buildChartData(array $leaderboard): array
    {
        $barLabels = [];
        $barValues = [];

        foreach ($leaderboard as $item) {
            $barLabels[] = $item['name'];
            $barValues[] = (float) $item['skor_total'];
        }

        $firstScores = $leaderboard[0]['scores'] ?? [];
        $radarLabels = ['ORGANISASI', 'KEU-ADM-SAR', 'HUMAS-ABDIMAS', 'PRAMUKA', 'DIKLAT'];
        $radarValues = [
            (float) ($firstScores['organisasi'] ?? 0),
            (float) ($firstScores['keuangan'] ?? 0),
            (float) ($firstScores['humas'] ?? 0),
            (float) ($firstScores['pramuka'] ?? 0),
            (float) ($firstScores['diklat'] ?? 0),
        ];

        return [
            'barLabels' => $barLabels,
            'barValues' => $barValues,
            'radarLabels' => $radarLabels,
            'radarValues' => $radarValues,
        ];
    }

    /**
     * Indicators dynamically loaded from app_md_indikator and app_md_penilaian
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function getIndicatorsGroupedByCategory(?int $kwarranId = null, ?int $requestedYear = null): array
    {
        $periode = Periode::resolveWithAvailable($requestedYear)['selected'];
        $periodeId = $periode?->id_periode ?? 1;

        $idMap = config('sauran.category_id_map', [
            1 => 'organisasi',
            2 => 'keuangan',
            3 => 'humas',
            4 => 'bidang_4',
            5 => 'bidang_5',
        ]);

        $query = DB::table('app_md_indikator as ind')
            ->where('ind.flag_del', 0)
            ->orderBy('ind.id_bidang')
            ->orderBy('ind.order_indikator');

        if ($kwarranId !== null) {
            $query->leftJoin('app_md_penilaian as pen', function ($join) use ($kwarranId, $periodeId): void {
                $join->on('pen.id_indikator', '=', 'ind.id_indikator')
                    ->where('pen.id_instansi', $kwarranId)
                    ->where('pen.id_periode', $periodeId)
                    ->where('pen.flag_del', 0);
            })->select([
                'ind.id_indikator',
                'ind.id_bidang',
                'ind.order_indikator',
                'ind.name_indikator',
                'ind.note_indikator',
                'ind.bobot_indikator',
                'pen.jum_nilai0',
                'pen.val_nilai0',
                'pen.jum_nilai1',
                'pen.val_nilai1',
                'pen.url_eviden',
                'pen.note_eviden',
                'pen.note_asesor',
            ]);
        } else {
            $query->select([
                'ind.id_indikator',
                'ind.id_bidang',
                'ind.order_indikator',
                'ind.name_indikator',
                'ind.note_indikator',
                'ind.bobot_indikator',
                DB::raw('0 as jum_nilai0'),
                DB::raw('0 as val_nilai0'),
                DB::raw('0 as jum_nilai1'),
                DB::raw('0 as val_nilai1'),
                DB::raw("'' as url_eviden"),
                DB::raw("'' as note_eviden"),
                DB::raw("'' as note_asesor"),
            ]);
        }

        $grouped = $query->get()->groupBy('id_bidang');
        $indicatorsByCategory = [];

        $bidangs = DB::table('app_md_bidang')
            ->where('flag_del', 0)
            ->orderBy('order_bidang')
            ->get();

        foreach ($bidangs as $b) {
            $bidangId = (int) $b->id_bidang;
            $catKey = $idMap[$bidangId] ?? strtolower(str_replace([' ', '-', '_'], '', (string) $b->code_bidang));
            $slug = $catKey === 'kepramukaan' ? 'pramuka' : ($catKey ?: ('bidang_'.$bidangId));
            $rows = $grouped->get($bidangId, collect());
            $indicatorsByCategory[$slug] = $rows->map(function ($row): array {
                $vol = round(max(0.0, (float) ($row->jum_nilai0 ?? 0)), 2);
                $volAsesor = round(max(0.0, (float) ($row->jum_nilai1 ?? 0)), 2);
                $bobot = max(0.0, round((float) $row->bobot_indikator, 2));
                $valSelf = round(max(0.0, (float) ($row->val_nilai0 ?? 0)), 2);
                $valAsesor = round(max(0.0, (float) ($row->val_nilai1 ?? 0)), 2);
                $hasSelfEntry = $valSelf > 0.0 || $vol > 0.0;
                $hasAsesorEntry = $valAsesor > 0.0 || $volAsesor > 0.0;

                $rawDriveUrl = trim((string) ($row->url_eviden ?? ''));
                $driveUrl = preg_match('#^https?://#i', $rawDriveUrl) === 1 ? $rawDriveUrl : '';
                $hasUrl = $driveUrl !== '';
                $status = ($hasSelfEntry && $hasUrl) ? 'lengkap' : ($hasSelfEntry ? 'sebagian' : 'belum');
                $statusLabel = ($hasSelfEntry && $hasUrl) ? 'Lengkap' : ($hasSelfEntry ? 'Sebagian' : 'Belum Lengkap');
                $statusClass = match ($status) {
                    'lengkap' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                    'sebagian' => 'bg-amber-100 text-amber-800 border border-amber-200',
                    default => 'bg-rose-50 text-rose-700 border border-rose-200',
                };

                $targetMin = 100;
                $notes = (string) ($row->note_eviden ?? '');
                $rawNoteAsesor = (string) ($row->note_asesor ?? '');
                $statusPengesahan = $hasAsesorEntry
                    ? 'Terverifikasi'
                    : ($rawNoteAsesor !== '' ? 'Catatan Asesor' : ($hasSelfEntry ? 'Belum Dinilai' : 'Belum Ada Eviden'));

                return [
                    'no' => (int) $row->order_indikator,
                    'id_indikator' => (int) $row->id_indikator,
                    'code' => str_pad((string) $row->order_indikator, 2, '0', STR_PAD_LEFT),
                    'name' => (string) $row->name_indikator,
                    'full_name' => (string) $row->name_indikator,
                    'status' => $status,
                    'status_label' => $statusLabel,
                    'status_class' => $statusClass,
                    'eviden' => (string) ($row->note_indikator ?: 'Dokumen eviden dan berkas pendukung kegiatan'),
                    'bobot' => $bobot,
                    'volume' => $vol,
                    'nilai_mandiri' => $valSelf,
                    'nilai_akhir' => $valAsesor,
                    'target_min' => $targetMin,
                    'unit' => 'Nilai',
                    'percent' => $bobot > 0.0 ? round(($valSelf / $bobot) * 100) : 0,
                    'compliance_status' => $valSelf > 0.0 ? 'Nilai terisi sesuai bukti dukung' : 'Belum ada dokumen yang diunggah',
                    'drive_url' => $driveUrl,
                    'drive_permission' => $hasUrl ? 'Izin: Tautan Tersedia' : 'Belum Diatur',
                    'notes' => $notes,
                    'char_count' => mb_strlen($notes),
                    'standard_rule' => 'Meliputi berkas fisik terverifikasi, dokumen PDF sah bertanda tangan, dan tautan Google Drive resmi.',
                    'evaluator' => [
                        'validator' => 'Tim Asesor Kwarcab',
                        'volume_diakui' => number_format($valAsesor, 2).' dari '.number_format($valSelf, 2).' diajukan',
                        'vol_asesor' => $volAsesor,
                        'skor_final' => number_format($valAsesor, 2),
                        'status_pengesahan' => $statusPengesahan,
                        'review' => $rawNoteAsesor !== '' ? $rawNoteAsesor : ($hasSelfEntry ? 'Berkas sedang dalam antrean verifikasi tim penilai.' : 'Belum ada berkas pendukung yang dapat dinilai.'),
                    ],
                ];
            })->values()->all();
        }

        return $indicatorsByCategory;
    }

    /**
     * Get all active indicators flattened for master table view
     *
     * @param  array<int, array<string, mixed>>  $bidangs
     * @return array<int, array<string, mixed>>
     */
    private function getAllIndikatorsFlat(array $bidangs = []): array
    {
        $rows = DB::table('app_md_indikator as ind')
            ->join('app_md_bidang as b', 'ind.id_bidang', '=', 'b.id_bidang')
            ->where('ind.flag_del', 0)
            ->where('b.flag_del', 0)
            ->orderBy('b.order_bidang')
            ->orderBy('ind.order_indikator')
            ->orderBy('ind.id_indikator')
            ->select([
                'ind.id_indikator',
                'ind.id_bidang',
                'ind.name_indikator',
                'ind.note_indikator',
                'ind.bobot_indikator',
                'ind.order_indikator',
                'b.name_bidang',
                'b.code_bidang',
                'b.group_bidang',
                'b.order_bidang',
            ])
            ->get();

        return $rows->map(function ($row): array {
            $group = (string) ($row->group_bidang ?? (((int) $row->id_bidang <= 5) ? 'bidang_1' : 'bidang_2'));
            $isB1 = ($group === 'bidang_1' || $group === '60%');

            return [
                'id' => (int) $row->id_indikator,
                'id_bidang' => (int) $row->id_bidang,
                'bidang_order' => (int) ($row->order_bidang ?? 1),
                'bidang' => (string) $row->name_bidang,
                'bidang_code' => (string) $row->code_bidang,
                'indikator' => (string) $row->name_indikator,
                'eviden' => (string) ($row->note_indikator ?? ''),
                'bobot' => number_format((float) $row->bobot_indikator, 2),
                'bobot_raw' => (float) $row->bobot_indikator,
                'order' => (int) $row->order_indikator,
                'group' => $isB1 ? 'bidang_1' : 'bidang_2',
                'jenis' => $isB1 ? 'KEP. KWARNAS' : 'PETIK PH2530',
                'jenis_short' => $isB1 ? 'Kwarnas' : 'Petik',
            ];
        })->all();
    }
}
