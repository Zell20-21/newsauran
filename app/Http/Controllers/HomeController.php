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

            // Simulasi feedback autentikasi asesor
            return back()->with('login_feedback', [
                'success' => false,
                'message' => 'Kombinasi username atau password Asesor belum terdaftar pada sistem pengujian lokal.',
                'role' => 'asesor',
            ]);
        }

        $validated = $request->validate([
            'kwarran_id' => 'required|string',
            'passcode' => 'required|string|min:4',
        ]);

        return back()->with('login_feedback', [
            'success' => false,
            'message' => 'PIN akses untuk kwartir ranting yang dipilih belum diaktivasi untuk sesi penilaian tahun berjalan.',
            'role' => 'kwarran',
        ]);
    }
}

