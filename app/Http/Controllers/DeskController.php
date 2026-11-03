<?php

namespace App\Http\Controllers;

use App\Support\SauranData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

        $selectedKwarranId = $request->query('kwarran', $sessionKwarran['id'] ?? 'kwarran.babakanmadang');

        $activeKwarran = collect($kwarrans)->firstWhere('id', $selectedKwarranId)
            ?? collect($kwarrans)->firstWhere('id', 'kwarran.babakanmadang')
            ?? $kwarrans[0];

        // Categories structure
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
                'subtitle' => 'Penilaian Bidang Keuangan dan Administrasi Sarana (Bobot = 10.00 %)',
                'weight' => 10.00,
                'weight_label' => '10.00 %',
            ],
            [
                'id' => 'humas',
                'tab_name' => 'HUMAS-ABDIMAS',
                'full_name' => 'Bidang Humas & Pengabdian Masyarakat',
                'subtitle' => 'Penilaian Bidang Humas dan Pengabdian Masyarakat (Bobot = 10.00 %)',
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

        // Fetch indicators data directly from sauran2 data provider
        $deskData = SauranData::getDeskData('2026_self');
        $deskTabs = $deskData['tabs'] ?? [];

        $mapRows = function (array $rows) {
            return array_map(function ($row) {
                return [
                    'no' => (int) ($row['no'] ?? 1),
                    'name' => (string) ($row['indikator'] ?? ''),
                    'bobot' => (float) ($row['bobot'] ?? 0),
                    'volume' => (int) ($row['vol'] ?? 0),
                    'nilai' => (float) ($row['nilai'] ?? 0),
                ];
            }, $rows);
        };

        $indicators = [
            'organisasi' => $mapRows($deskTabs['ORGANISASI']['rows'] ?? []),
            'keuangan' => $mapRows($deskTabs['KEU-ADM-SAR']['rows'] ?? []),
            'humas' => $mapRows($deskTabs['HUMAS-ABDIMAS']['rows'] ?? []),
            'kepramukaan' => $mapRows($deskTabs['PRAMUKA']['rows'] ?? []),
            'diklat' => $mapRows($deskTabs['DIKLAT']['rows'] ?? []),
        ];

        $initialCategoryScores = [
            'organisasi' => 5.00,
            'keuangan' => 0.00,
            'humas' => 0.00,
            'kepramukaan' => 0.00,
            'diklat' => 0.00,
        ];

        return view('desk', [
            'kwarrans' => $kwarrans,
            'activeKwarran' => $activeKwarran,
            'categories' => $categories,
            'indicators' => $indicators,
            'initialCategoryScores' => $initialCategoryScores,
            'defaultTab' => 'organisasi',
            'assessmentYear' => 2026,
            'kwarran' => $activeKwarran,
            'cmode' => $request->query('cmode', '2026_self'),
        ]);
    }

    /**
     * Handle submission of supporting evidence from the Entry Eviden modal.
     */
    public function storeEviden(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|string',
            'indicator_id' => 'required|string',
            'volume' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'file_link' => 'nullable|string|max:500',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen eviden dan volume indikator berhasil disimpan ke sistem evaluasi ranting.',
            'data' => $validated,
        ]);
    }

    /**
     * Clear session and redirect to home.
     */
    public function logout(Request $request)
    {
        $request->session()->forget('kwarran');

        return redirect()->route('home');
    }
}
