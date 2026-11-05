<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'role' => ['required', 'string', Rule::in(['kwarran', 'asesor'])],
            'username' => ['required_if:role,asesor', 'nullable', 'string', 'min:3', 'max:100'],
            'password' => ['required_if:role,asesor', 'nullable', 'string', 'min:4', 'max:255'],
            'kwarran_id' => ['required_if:role,kwarran', 'nullable', 'string', 'max:100'],
            'passcode' => ['required_if:role,kwarran', 'nullable', 'string', 'min:3', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'username.required_if' => 'Nama pengguna wajib diisi.',
            'username.min' => 'Nama pengguna minimal :min karakter.',
            'password.required_if' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal :min karakter.',
            'kwarran_id.required_if' => 'Kwartir Ranting wajib dipilih.',
            'passcode.required_if' => 'Kode PIN/Passcode wajib diisi.',
            'passcode.min' => 'Kode PIN/Passcode minimal :min karakter.',
            'role.in' => 'Peran akun tidak valid.',
        ];
    }
}
