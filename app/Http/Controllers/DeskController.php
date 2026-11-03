<?php

namespace App\Http\Controllers;

use App\Support\SauranData;
use Illuminate\Http\Request;

class DeskController extends Controller
{
    public function index(Request $request)
    {
        $cmode = $request->query('cmode');
        if (! in_array($cmode, ['2026_self', '2026_final'])) {
            $cmode = null;
        }

        $kwarran = session('kwarran', [
            'id' => 'kwarran.babakanmadang',
            'name' => 'Kwarran Babakan Madang',
        ]);

        $deskData = SauranData::getDeskData($cmode);

        return view('desk', [
            'cmode' => $cmode,
            'kwarran' => $kwarran,
            'deskData' => $deskData,
        ]);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('kwarran');

        return redirect()->route('home');
    }
}
