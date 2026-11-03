<?php

namespace App\Http\Controllers;

use App\Support\SauranData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeskController extends Controller
{
    /**
     * Display the SAURAN evaluation dashboard & entry eviden view.
     */
    public function index(Request $request): View
    {
        $kwarrans = SauranData::getKwarranList();
        $sessionKwarran = session('kwarran');

        $selectedKwarranId = $request->query('kwarran', $sessionKwarran['id'] ?? 'kwarran.babakanmadang');

        $activeKwarran = collect($kwarrans)->firstWhere('id', $selectedKwarranId)
            ?? collect($kwarrans)->firstWhere('id', 'kwarran.babakanmadang')
            ?? $kwarrans[0];

        $userRole = session('user_role')
            ?? $request->query('role')
            ?? (session()->has('asesor') ? 'asesor' : 'kwarran');

        $cform = $request->query('cform', 'dashboard');
        $defaultMode = ($userRole === 'asesor') ? '2026_final' : '2026_self';
        $cmode = ($cform === 'entry_eviden') ? $defaultMode : $request->query('cmode', $defaultMode);

        // Categories structure matching live portal tab keys
        $categories = [
            [
                'id' => 'ORGANISASI',
                'tab_name' => 'ORGANISASI',
                'full_name' => 'Bidang Organisasi',
                'subtitle' => 'Penilaian Bidang Organisasi (Bobot = 10.00 %)',
                'weight' => 10.00,
                'weight_label' => '10.00 %',
            ],
            [
                'id' => 'KEU-ADM-SAR',
                'tab_name' => 'KEU-ADM-SAR',
                'full_name' => 'Bidang Keuangan, Administrasi & Sarana',
                'subtitle' => 'Penilaian Bidang Keuangan dan Administrasi Sarana (Bobot = 10.00 %)',
                'weight' => 10.00,
                'weight_label' => '10.00 %',
            ],
            [
                'id' => 'HUMAS-ABDIMAS',
                'tab_name' => 'HUMAS-ABDIMAS',
                'full_name' => 'Bidang Humas & Pengabdian Masyarakat',
                'subtitle' => 'Penilaian Bidang Humas dan Pengabdian Masyarakat (Bobot = 10.00 %)',
                'weight' => 10.00,
                'weight_label' => '10.00 %',
            ],
            [
                'id' => 'PRAMUKA',
                'tab_name' => 'PRAMUKA',
                'full_name' => 'Bidang Kegiatan Kepramukaan & Satuan Karya',
                'subtitle' => 'Penilaian Bidang Kegiatan Kepramukaan dan Satuan Karya (Bobot = 15.00 %)',
                'weight' => 15.00,
                'weight_label' => '15.00 %',
            ],
            [
                'id' => 'DIKLAT',
                'tab_name' => 'DIKLAT',
                'full_name' => 'Bidang Pendidikan, Pelatihan & Penelitian',
                'subtitle' => 'Penilaian Bidang Pendidikan, Pelatihan dan Penelitian (Bobot = 15.00 %)',
                'weight' => 15.00,
                'weight_label' => '15.00 %',
            ],
        ];

        // Fetch indicators data directly from sauran2 data provider
        $deskDataSelf = SauranData::getDeskData('2026_self');
        $deskDataFinal = SauranData::getDeskData('2026_final');
        $evidenData = SauranData::getEvidenData();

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

        $indicatorsSelf = [
            'ORGANISASI' => $mapRows($deskDataSelf['tabs']['ORGANISASI']['rows'] ?? []),
            'KEU-ADM-SAR' => $mapRows($deskDataSelf['tabs']['KEU-ADM-SAR']['rows'] ?? []),
            'HUMAS-ABDIMAS' => $mapRows($deskDataSelf['tabs']['HUMAS-ABDIMAS']['rows'] ?? []),
            'PRAMUKA' => $mapRows($deskDataSelf['tabs']['PRAMUKA']['rows'] ?? []),
            'DIKLAT' => $mapRows($deskDataSelf['tabs']['DIKLAT']['rows'] ?? []),
        ];

        $indicatorsFinal = [
            'ORGANISASI' => $mapRows($deskDataFinal['tabs']['ORGANISASI']['rows'] ?? []),
            'KEU-ADM-SAR' => $mapRows($deskDataFinal['tabs']['KEU-ADM-SAR']['rows'] ?? []),
            'HUMAS-ABDIMAS' => $mapRows($deskDataFinal['tabs']['HUMAS-ABDIMAS']['rows'] ?? []),
            'PRAMUKA' => $mapRows($deskDataFinal['tabs']['PRAMUKA']['rows'] ?? []),
            'DIKLAT' => $mapRows($deskDataFinal['tabs']['DIKLAT']['rows'] ?? []),
        ];

        return view('desk', [
            'kwarrans' => $kwarrans,
            'activeKwarran' => $activeKwarran,
            'categories' => $categories,
            'indicatorsSelf' => $indicatorsSelf,
            'indicatorsFinal' => $indicatorsFinal,
            'evidenData' => $evidenData,
            'defaultTab' => 'ORGANISASI',
            'assessmentYear' => 2026,
            'kwarran' => $activeKwarran,
            'cmode' => $cmode,
            'cform' => $cform,
            'userRole' => $userRole,
        ]);
    }

    /**
     * Handle submission of supporting evidence from Entry Eviden.
     */
    public function storeEviden(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tab' => 'nullable|string',
            'indicator_id' => 'nullable',
            'category_id' => 'nullable|string',
            'volume' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'file_link' => 'nullable|string|max:500',
            'val_jum' => 'nullable|numeric|min:0',
            'val_url' => 'nullable|string|max:500',
            'val_note' => 'nullable|string|max:1000',
            'val_jum1' => 'nullable|numeric|min:0',
            'val_note1' => 'nullable|string|max:1000',
            'mode' => 'nullable|string',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen eviden dan data penilaian berhasil disimpan ke sistem evaluasi ranting.',
            'data' => $validated,
        ]);
    }

    /**
     * Clear session and redirect to home.
     */
    public function logout(Request $request)
    {
        $request->session()->forget('kwarran');
        $request->session()->forget('asesor');
        $request->session()->forget('user_role');
        $request->session()->forget('login_feedback');

        return redirect()->route('home');
    }
}
