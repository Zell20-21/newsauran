<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class StoreEvidenRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $merges = [];

        if (! $this->has('mode')) {
            $merges['mode'] = 'mandiri';
        }

        if ($this->filled('val_url')) {
            $url = trim((string) $this->input('val_url'));
            if ($url !== '' && ! preg_match('#^https?://#i', $url)) {
                $merges['val_url'] = 'https://'.$url;
            }
        }

        if ($this->filled('file_link')) {
            $link = trim((string) $this->input('file_link'));
            if ($link !== '' && ! preg_match('#^https?://#i', $link)) {
                $merges['file_link'] = 'https://'.$link;
            }
        }

        if ($merges !== []) {
            $this->merge($merges);
        }
    }

    public function authorize(): bool
    {
        if (! session()->has('kwarran') && ! session()->has('asesor') && ! session()->has('admin')) {
            return false;
        }

        $mode = $this->input('mode', 'mandiri');

        return ! in_array($mode, ['asesor', 'akhir'], true)
            || in_array(session('user_role'), ['asesor', 'admin'], true);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $categories = config('sauran.categories', []);
        $tabs = array_unique(array_merge(
            array_keys($categories),
            array_column($categories, 'code'),
            ['pramuka', 'kepramukaan', 'PRAMUKA', 'bidang_4', 'bidang_5']
        ));

        return [
            'category_id' => ['nullable', 'string', Rule::in($tabs)],
            'indicator_id' => ['required', 'integer', 'min:1'],
            'volume' => ['nullable', 'integer', 'min:0', 'max:100'],
            'description' => ['nullable', 'string', 'max:300'],
            'file_link' => ['nullable', 'url:http,https', 'max:300'],
            'tab' => ['required', 'string', Rule::in($tabs)],
            'val_jum' => ['nullable', 'integer', 'min:0', 'max:100'],
            'val_url' => ['nullable', 'url:http,https', 'max:300'],
            'val_note' => ['nullable', 'string', 'max:300'],
            'val_jum1' => ['nullable', 'integer', 'min:0', 'max:100'],
            'val_note1' => ['nullable', 'string', 'max:300'],
            'mode' => ['required', 'string', Rule::in(['mandiri', 'asesor', 'akhir'])],
            'kwarran_id' => [
                Rule::requiredIf(fn (): bool => in_array($this->input('mode'), ['asesor', 'akhir'], true) || in_array(session('user_role'), ['admin', 'asesor'], true)),
                'nullable',
                'integer',
                'min:1',
            ],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'volume.max' => 'Volume / frekuensi maksimal bernilai 100.',
            'volume.min' => 'Volume / frekuensi minimal bernilai 0.',
            'val_jum.max' => 'Volume mandiri maksimal bernilai 100.',
            'val_jum.min' => 'Volume mandiri minimal bernilai 0.',
            'val_jum1.max' => 'Volume terverifikasi asesor maksimal bernilai 100.',
            'val_jum1.min' => 'Volume terverifikasi asesor minimal bernilai 0.',
        ];
    }

    protected function failedAuthorization(): void
    {
        $authenticated = session()->has('kwarran') || session()->has('asesor') || session()->has('admin');
        $status = $authenticated ? 403 : 401;
        $title = $authenticated ? 'Akses ditolak' : 'Autentikasi diperlukan';
        $detail = $authenticated
            ? 'Akun ini tidak berhak mengubah penilaian asesor.'
            : 'Sesi Anda telah berakhir. Silakan masuk kembali.';

        throw new HttpResponseException($this->problem($status, $title, $detail));
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException($this->problem(
            422,
            'Validasi gagal',
            'Periksa kembali data eviden yang dikirim.',
            ['errors' => $validator->errors()->toArray()],
        ));
    }

    /** @param array<string, mixed> $extra */
    private function problem(int $status, string $title, string $detail, array $extra = []): JsonResponse
    {
        return response()->json(array_merge([
            'success' => false,
            'type' => "https://sauran.local/problems/{$status}",
            'title' => $title,
            'status' => $status,
            'detail' => $detail,
            'instance' => $this->getRequestUri(),
        ], $extra), $status, ['Content-Type' => 'application/problem+json']);
    }
}
