<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->input('role') === 'asesor') {
            return [
                'role' => 'nullable|string',
                'username' => 'required|string|min:3',
                'password' => 'required|string|min:4',
            ];
        }

        return [
            'role' => 'nullable|string',
            'kwarran_id' => 'required',
            'passcode' => 'required|string|min:3',
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Nama pengguna wajib diisi.',
            'username.min' => 'Nama pengguna minimal :min karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal :min karakter.',
            'kwarran_id.required' => 'Kwartir Ranting wajib dipilih.',
            'passcode.required' => 'Kode PIN/Passcode wajib diisi.',
            'passcode.min' => 'Kode PIN/Passcode minimal :min karakter.',
        ];
    }
}
