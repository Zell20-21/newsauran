<?php

namespace App\Http\Controllers;

use App\Support\SauranData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DeskController extends Controller
{
    /**
     * Display the SAURAN evaluation dashboard.
     */
    public function index(Request $request): View
    {
        $kwarrans = SauranData::getKwarranList();
        $sessionKwarran = session('kwarran');

        // Strictly derive role from session to prevent ?role= tampering
        $userRole = session('user_role')
            ?? (session()->has('asesor') ? 'asesor' : (session()->has('kwarran') ? 'kwarran' : 'guest'));

        // Prevent IDOR: Kwarran users are strictly bound to their own kwarran ID
        if ($userRole === 'kwarran' && !empty($sessionKwarran['id'])) {
            $selectedKwarranId = $sessionKwarran['id'];
        } else {
            $selectedKwarranId = $request->query('kwarran', $sessionKwarran['id'] ?? $sessionKwarran['id_instansi'] ?? 'kwarran.babakanmadang');
        }

        $activeKwarran = collect($kwarrans)->first(function ($k) use ($selectedKwarranId) {
            return ($k['id'] === $selectedKwarranId)
                || ($k['code'] === $selectedKwarranId)
                || (isset($k['id_instansi']) && (string) $k['id_instansi'] === (string) $selectedKwarranId);
        }) ?? collect($kwarrans)->firstWhere('id', 'kwarran.babakanmadang') ?? $kwarrans[0];

        $cform = $request->query('cform', 'dashboard');
        $defaultMode = ($userRole === 'asesor') ? '2026_final' : '2026_self';
        $cmode = ($cform === 'entry_eviden') ? $defaultMode : $request->query('cmode', $defaultMode);

        // Categories structure with master weights from app_md_bidang
        $categories = [
            [
                'id' => 'organisasi',
                'tab_name' => 'ORGANISASI',
                'full_name' => 'Bidang Organisasi',
                'subtitle' => 'Penilaian Bidang Organisasi (Bobot = 10.00 %)',
                'weight' => 10.00,
                'weight_label' => '10.00 %',
            ],
            [
                'id' => 'keuangan',
                'tab_name' => 'KEU-ADM-SAR',
                'full_name' => 'Bidang Keuangan, Administrasi & Sarana',
                'subtitle' => 'Penilaian Bidang Keuangan, Administrasi, dan Sarana (Bobot = 10.00 %)',
                'weight' => 10.00,
                'weight_label' => '10.00 %',
            ],
            [
                'id' => 'humas',
                'tab_name' => 'HUMAS-ABDIMAS',
                'full_name' => 'Bidang Humas & Pengabdian Masyarakat',
                'subtitle' => 'Penilaian Bidang Humas dan Abdi Masyarakat (Bobot = 10.00 %)',
                'weight' => 10.00,
                'weight_label' => '10.00 %',
            ],
            [
                'id' => 'kepramukaan',
                'tab_name' => 'PRAMUKA',
                'full_name' => 'Bidang Kegiatan Kepramukaan & Satuan Karya',
                'subtitle' => 'Penilaian Bidang Kegiatan Kepramukaan dan Satuan Karya (Bobot = 15.00 %)',
                'weight' => 15.00,
                'weight_label' => '15.00 %',
            ],
            [
                'id' => 'diklat',
                'tab_name' => 'DIKLAT',
                'full_name' => 'Bidang Pendidikan, Pelatihan & Penelitian',
                'subtitle' => 'Penilaian Bidang Pendidikan, Pelatihan dan Penelitian (Bobot = 15.00 %)',
                'weight' => 15.00,
                'weight_label' => '15.00 %',
            ],
        ];

        try {
            $dbBidangs = DB::table('app_md_bidang')
                ->where('flag_del', 0)
                ->orderBy('order_bidang', 'asc')
                ->get()
                ->keyBy('code_bidang');

            foreach ($categories as &$cat) {
                if ($dbBidangs->has($cat['tab_name'])) {
                    $b = $dbBidangs->get($cat['tab_name']);
                    $cat['weight'] = (float) $b->bobot_bidang;
                    $cat['weight_label'] = number_format($b->bobot_bidang, 2) . ' %';
                    $cat['full_name'] = $b->name_bidang;
                    $cat['subtitle'] = 'Penilaian ' . $b->name_bidang . ' (Bobot = ' . number_format($b->bobot_bidang, 2) . ' %)';
                }
            }
            unset($cat);
        } catch (\Throwable $e) {
            // Keep default definitions if DB fails
        }

        // Fetch indicators data directly from sauran2 data provider using active kwarran identifier
        $kwarranIdentifier = $activeKwarran['id_instansi'] ?? $activeKwarran['id'];
        $deskDataSelf = SauranData::getDeskData('2026_self', $kwarranIdentifier);
        $deskDataFinal = SauranData::getDeskData('2026_final', $kwarranIdentifier);

        $deskTabsSelf = $deskDataSelf['tabs'] ?? [];
        $deskTabsFinal = $deskDataFinal['tabs'] ?? [];

        $mapRows = function (array $rows) {
            return array_map(function ($row) {
                return [
                    'id' => (int) ($row['id'] ?? 0),
                    'no' => (int) ($row['no'] ?? 1),
                    'name' => (string) ($row['indikator'] ?? ''),
                    'bobot' => (float) ($row['bobot'] ?? 0),
                    'volume' => (int) ($row['vol'] ?? 0),
                    'nilai' => (float) ($row['nilai'] ?? 0),
                ];
            }, $rows);
        };

        $indicatorsSelf = [
            'organisasi' => $mapRows($deskTabsSelf['ORGANISASI']['rows'] ?? []),
            'keuangan' => $mapRows($deskTabsSelf['KEU-ADM-SAR']['rows'] ?? []),
            'humas' => $mapRows($deskTabsSelf['HUMAS-ABDIMAS']['rows'] ?? []),
            'kepramukaan' => $mapRows($deskTabsSelf['PRAMUKA']['rows'] ?? []),
            'diklat' => $mapRows($deskTabsSelf['DIKLAT']['rows'] ?? []),
        ];

        $indicatorsFinal = [
            'organisasi' => $mapRows($deskTabsFinal['ORGANISASI']['rows'] ?? []),
            'keuangan' => $mapRows($deskTabsFinal['KEU-ADM-SAR']['rows'] ?? []),
            'humas' => $mapRows($deskTabsFinal['HUMAS-ABDIMAS']['rows'] ?? []),
            'kepramukaan' => $mapRows($deskTabsFinal['PRAMUKA']['rows'] ?? []),
            'diklat' => $mapRows($deskTabsFinal['DIKLAT']['rows'] ?? []),
        ];

        $categoryScoresSelf = [
            'organisasi' => (float) ($deskTabsSelf['ORGANISASI']['final'] ?? 0.00),
            'keuangan' => (float) ($deskTabsSelf['KEU-ADM-SAR']['final'] ?? 0.00),
            'humas' => (float) ($deskTabsSelf['HUMAS-ABDIMAS']['final'] ?? 0.00),
            'kepramukaan' => (float) ($deskTabsSelf['PRAMUKA']['final'] ?? 0.00),
            'diklat' => (float) ($deskTabsSelf['DIKLAT']['final'] ?? 0.00),
        ];

        $categoryScoresFinal = [
            'organisasi' => (float) ($deskTabsFinal['ORGANISASI']['final'] ?? 0.00),
            'keuangan' => (float) ($deskTabsFinal['KEU-ADM-SAR']['final'] ?? 0.00),
            'humas' => (float) ($deskTabsFinal['HUMAS-ABDIMAS']['final'] ?? 0.00),
            'kepramukaan' => (float) ($deskTabsFinal['PRAMUKA']['final'] ?? 0.00),
            'diklat' => (float) ($deskTabsFinal['DIKLAT']['final'] ?? 0.00),
        ];

        $isFinal = ($cmode === '2026_final');
        $indicators = $isFinal ? $indicatorsFinal : $indicatorsSelf;
        $initialCategoryScores = $isFinal ? $categoryScoresFinal : $categoryScoresSelf;

        $radarScoresSelf = [
            (float) ($categoryScoresSelf['organisasi'] ?? 0),
            (float) ($categoryScoresSelf['keuangan'] ?? 0),
            (float) ($categoryScoresSelf['humas'] ?? 0),
            (float) ($categoryScoresSelf['kepramukaan'] ?? 0),
            (float) ($categoryScoresSelf['diklat'] ?? 0),
        ];

        $radarScoresFinal = [
            (float) ($categoryScoresFinal['organisasi'] ?? 0),
            (float) ($categoryScoresFinal['keuangan'] ?? 0),
            (float) ($categoryScoresFinal['humas'] ?? 0),
            (float) ($categoryScoresFinal['kepramukaan'] ?? 0),
            (float) ($categoryScoresFinal['diklat'] ?? 0),
        ];

        $modesData = [
            'mandiri' => [
                'indicators' => $indicatorsSelf,
                'categoryScores' => $categoryScoresSelf,
                'radarScores' => $radarScoresSelf,
            ],
            'akhir' => [
                'indicators' => $indicatorsFinal,
                'categoryScores' => $categoryScoresFinal,
                'radarScores' => $radarScoresFinal,
            ],
        ];

        $rawEviden = SauranData::getEvidenData($kwarranIdentifier);
        $evidenData = [
            'organisasi' => $rawEviden['ORGANISASI'] ?? [],
            'keuangan' => $rawEviden['KEU-ADM-SAR'] ?? [],
            'humas' => $rawEviden['HUMAS-ABDIMAS'] ?? [],
            'kepramukaan' => $rawEviden['PRAMUKA'] ?? [],
            'diklat' => $rawEviden['DIKLAT'] ?? [],
            'ORGANISASI' => $rawEviden['ORGANISASI'] ?? [],
            'KEU-ADM-SAR' => $rawEviden['KEU-ADM-SAR'] ?? [],
            'HUMAS-ABDIMAS' => $rawEviden['HUMAS-ABDIMAS'] ?? [],
            'PRAMUKA' => $rawEviden['PRAMUKA'] ?? [],
            'DIKLAT' => $rawEviden['DIKLAT'] ?? [],
        ];

        return view('desk', [
            'kwarrans' => $kwarrans,
            'activeKwarran' => $activeKwarran,
            'categories' => $categories,
            'indicators' => $indicators,
            'initialCategoryScores' => $initialCategoryScores,
            'modesData' => $modesData,
            'defaultTab' => 'keuangan',
            'assessmentYear' => 2026,
            'kwarran' => $activeKwarran,
            'cmode' => $cmode,
            'cform' => $cform,
            'userRole' => $userRole,
            'evidenData' => $evidenData,
        ]);
    }

    /**
     * Handle submission of supporting evidence from the Entry Eviden modal.
     */
    public function storeEviden(Request $request): JsonResponse
    {
        // Enforce Authentication: reject unauthenticated mutations
        if (!session()->has('kwarran') && !session()->has('asesor')) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi Anda telah berakhir atau belum terautentikasi. Silakan masuk terlebih dahulu.',
            ], 401);
        }

        $validated = $request->validate([
            'category_id' => 'nullable|string',
            'indicator_id' => 'required',
            'volume' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'file_link' => 'nullable|string|max:500',
            'tab' => 'nullable|string',
            'val_jum' => 'nullable',
            'val_url' => 'nullable|string|max:500',
            'val_note' => 'nullable|string|max:1000',
            'val_jum1' => 'nullable',
            'val_note1' => 'nullable|string|max:1000',
            'mode' => 'nullable|string',
        ]);

        $mode = $validated['mode'] ?? 'mandiri';
        $isAsesor = ($mode === 'asesor' || $mode === 'akhir');

        // Enforce Authorization: prevent Kwarran from self-approving as Asesor
        if ($isAsesor && session('user_role') !== 'asesor') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Tim Penilai (Asesor) yang berhak memverifikasi nilai indikator.',
            ], 403);
        }

        try {
            $sessionKwarran = session('kwarran');
            $instansiId = $sessionKwarran['id_instansi'] ?? null;

            // If assessor is evaluating, allow targeted kwarran from session/request
            if ($isAsesor && !$instansiId) {
                $targetId = $request->input('kwarran_id') ?? $request->query('kwarran');
                if ($targetId) {
                    $instansiRecord = DB::table('app_md_instansi')
                        ->where('code_instansi', $targetId)
                        ->orWhere('id_instansi', $targetId)
                        ->first();
                    $instansiId = $instansiRecord ? (int) $instansiRecord->id_instansi : null;
                } else {
                    $instansiId = 4;
                }
            }

            if (!$instansiId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Instansi Kwartir Ranting tidak valid.',
                ], 422);
            }

            $periode = DB::table('app_md_periode')
                ->where('flag_del', 0)
                ->orderBy('th_periode', 'desc')
                ->first();
            $periodeId = $periode ? (int) $periode->id_periode : 1;

            $rawIndicatorId = $validated['indicator_id'];
            $tab = $validated['tab'] ?? $validated['category_id'] ?? null;

            // Map frontend category slugs to database code_bidang
            $tabAliases = [
                'organisasi' => 'ORGANISASI',
                'keuangan' => 'KEU-ADM-SAR',
                'humas' => 'HUMAS-ABDIMAS',
                'kepramukaan' => 'PRAMUKA',
                'diklat' => 'DIKLAT',
            ];
            $normalizedTab = $tabAliases[strtolower($tab ?? '')] ?? strtoupper($tab ?? '');

            // Parameterized query: zero SQL injection risk
            $indicatorQuery = DB::table('app_md_indikator');
            if ($tab) {
                $bidangId = DB::table('app_md_bidang')
                    ->where('code_bidang', $normalizedTab)
                    ->orWhere('id_bidang', $tab)
                    ->value('id_bidang');
                if ($bidangId) {
                    $indicatorQuery->where('id_bidang', $bidangId);
                }
            }

            $indicator = $indicatorQuery->where(function ($sub) use ($rawIndicatorId) {
                $sub->where('id_indikator', $rawIndicatorId)
                    ->orWhere('order_indikator', $rawIndicatorId);
            })->first();

            if (!$indicator) {
                return response()->json([
                    'success' => false,
                    'message' => 'Indikator penilaian tidak ditemukan.',
                ], 404);
            }

            $bobot = (float) $indicator->bobot_indikator;

            $updateData = [
                'tgl_data' => now(),
            ];

            if ($isAsesor) {
                $volAsesor = isset($validated['val_jum1']) ? (int) $validated['val_jum1'] : (int) ($validated['volume'] ?? 0);
                $updateData['jum_nilai1'] = $volAsesor;
                $updateData['val_nilai1'] = ($volAsesor > 0) ? round(($bobot * $volAsesor) / 100, 2) : 0.00;
                if (isset($validated['val_note1'])) {
                    $rawNote1 = (string) $validated['val_note1'];
                    $updateData['note_asesor'] = (string) preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $rawNote1);
                }
            } else {
                $volMandiri = isset($validated['val_jum']) ? (int) $validated['val_jum'] : (int) ($validated['volume'] ?? 0);
                $updateData['jum_nilai0'] = $volMandiri;
                $updateData['val_nilai0'] = ($volMandiri > 0) ? round(($bobot * $volMandiri) / 100, 2) : 0.00;
                if (isset($validated['val_url']) || isset($validated['file_link'])) {
                    $updateData['url_eviden'] = (string) ($validated['val_url'] ?? $validated['file_link'] ?? '');
                }
                if (isset($validated['val_note']) || isset($validated['description'])) {
                    $rawNote0 = (string) ($validated['val_note'] ?? $validated['description'] ?? '');
                    $updateData['note_eviden'] = (string) preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $rawNote0);
                }
            }

            // 100% Parameterized query bindings
            DB::table('app_md_penilaian')->updateOrInsert(
                [
                    'id_instansi' => $instansiId,
                    'id_indikator' => $indicator->id_indikator,
                    'id_periode' => $periodeId,
                ],
                array_merge([
                    'id_bidang' => $indicator->id_bidang,
                    'id_user' => session('asesor.id') ?? session('kwarran.id_user') ?? 1,
                    'flag_del' => 0,
                ], $updateData)
            );

            return response()->json([
                'success' => true,
                'message' => 'Dokumen eviden dan volume indikator berhasil disimpan ke database.',
                'data' => array_merge($validated, [
                    'resolved_indicator_id' => $indicator->id_indikator,
                    'id_bidang' => $indicator->id_bidang,
                ]),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menyimpan data penilaian: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Clear session and redirect to home.
     */
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('toast', 'Berhasil keluar dari sistem.');
    }
}
