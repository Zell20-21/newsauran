<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreEvidenRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! session()->has('kwarran') && ! session()->has('asesor')) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Sesi Anda telah berakhir atau belum terautentikasi. Silakan masuk terlebih dahulu.',
            ], 401));
        }

        $mode = $this->input('mode', 'mandiri');
        $isAsesor = ($mode === 'asesor' || $mode === 'akhir');

        if ($isAsesor && session('user_role') !== 'asesor') {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Tim Penilai (Asesor) yang berhak memverifikasi nilai indikator.',
            ], 403));
        }

        return true;
    }

    public function rules(): array
    {
        return [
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
            'kwarran_id' => 'nullable',
        ];
    }
}
