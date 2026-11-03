<?php

namespace App\Http\Controllers;

use App\Support\SauranData;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'metadata' => SauranData::getMetadata(),
            'workflow' => SauranData::getWorkflow(),
            'categories' => SauranData::getCategories(),
            'indicators' => SauranData::getIndicators(),
            'kwarranList' => SauranData::getKwarranList(),
            'zones' => SauranData::getZones(),
            'committee' => SauranData::getCommittee(),
            'faqs' => SauranData::getFaqs(),
        ]);
    }

    public function login(Request $request)
    {
        $role = $request->input('role', 'kwarran');

        if ($role === 'asesor') {
            $validated = $request->validate([
                'username' => 'required|string|min:3',
                'password' => 'required|string|min:4',
            ]);

            session([
                'user_role' => 'asesor',
                'asesor' => [
                    'username' => $validated['username'],
                    'name' => 'Tim Penilai Kwarcab',
                ],
                'login_feedback' => [
                    'success' => true,
                    'message' => 'Berhasil masuk sebagai Tim Penilai (Asesor).',
                    'role' => 'asesor',
                ],
            ]);

            return redirect()->route('desk', ['cmode' => '2026_final']);
        }

        $validated = $request->validate([
            'kwarran_id' => 'required|string',
            'passcode' => 'required|string|min:4',
        ]);

        $kwarranList = SauranData::getKwarranList();
        $matched = collect($kwarranList)->firstWhere('id', $validated['kwarran_id']);
        $kwarranName = $matched['name'] ?? 'Kwarran Babakan Madang';

        session([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => $validated['kwarran_id'],
                'name' => $kwarranName,
            ],
            'login_feedback' => [
                'success' => true,
                'message' => 'Berhasil masuk ke Dashboard SAURAN.',
                'role' => 'kwarran',
            ],
        ]);

        return redirect()->route('desk');
    }
}
