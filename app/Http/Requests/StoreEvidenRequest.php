<?php

namespace App\Http\Requests;

use App\Actions\Authentication\AuthenticateSauranAccount;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreEvidenRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $merges = [];

        if (! $this->has('mode')) {
            $merges['mode'] = 'mandiri';
        }

        foreach (['val_url', 'file_link'] as $field) {
            if ($this->filled($field)) {
                $normalized = $this->normalizeHttpUrl((string) $this->input($field));
                if ($normalized !== (string) $this->input($field)) {
                    $merges[$field] = $normalized;
                }
            }
        }

        if ($merges !== []) {
            $this->merge($merges);
        }
    }

    private function normalizeHttpUrl(string $rawUrl): string
    {
        $url = trim($rawUrl);
        if ($url === '' || str_starts_with($url, '//')) {
            return $url;
        }

        // Preserve explicit schemes (e.g. http:, https:, javascript:, ftp:) so validation strictly allows only http/https.
        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $url) === 1) {
            return $url;
        }

        return 'https://'.$url;
    }

    public function authorize(): bool
    {
        if (! AuthenticateSauranAccount::verifyActiveSession($this)) {
            return false;
        }

        $role = (string) session('user_role');
        $mode = (string) $this->input('mode', 'mandiri');

        if (in_array($mode, ['asesor', 'akhir'], true)) {
            return in_array($role, ['asesor', 'admin'], true);
        }

        return in_array($role, ['kwarran', 'admin'], true);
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

        try {
            $dbBidangs = DB::table('app_md_bidang')
                ->where('flag_del', 0)
                ->select(['id_bidang', 'code_bidang', 'name_bidang'])
                ->get();

            $dbCodes = [];
            foreach ($dbBidangs as $b) {
                $code = (string) $b->code_bidang;
                $dbCodes[] = $code;
                $dbCodes[] = strtolower($code);
                $dbCodes[] = Str::slug($code, '_');
                $dbCodes[] = strtolower(str_replace([' ', '-', '_'], '', $code));
                $dbCodes[] = 'bidang_'.$b->id_bidang;
                $dbCodes[] = (string) $b->name_bidang;
            }
            $tabs = array_unique(array_merge($tabs, $dbCodes));
        } catch (\Throwable) {
            // Keep fallback tabs if DB is unavailable
        }

        return [
            'category_id' => ['nullable', 'string', Rule::in($tabs)],
            'indicator_id' => ['required', 'integer', 'min:1'],
            'volume' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'description' => ['nullable', 'string', 'max:300'],
            'file_link' => ['nullable', 'url:http,https', 'max:300'],
            'tab' => ['required', 'string', Rule::in($tabs)],
            'val_jum' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'val_url' => ['nullable', 'url:http,https', 'max:300'],
            'val_note' => ['nullable', 'string', 'max:300'],
            'val_jum1' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'val_note1' => ['nullable', 'string', 'max:300'],
            'periode' => ['nullable', 'integer', 'min:2000', 'max:9999'],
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
            'volume.numeric' => 'Jumlah volume atau frekuensi indikator harus berupa angka.',
            'volume.min' => 'Jumlah volume atau frekuensi indikator minimal bernilai 0.',
            'volume.max' => 'Jumlah volume atau frekuensi indikator maksimal bernilai 100000.',
            'val_jum.numeric' => 'Jumlah volume atau frekuensi mandiri harus berupa angka.',
            'val_jum.min' => 'Jumlah volume atau frekuensi mandiri minimal bernilai 0.',
            'val_jum.max' => 'Jumlah volume atau frekuensi mandiri maksimal bernilai 100000.',
            'val_jum1.numeric' => 'Jumlah volume atau frekuensi terverifikasi asesor harus berupa angka.',
            'val_jum1.min' => 'Jumlah volume atau frekuensi terverifikasi asesor minimal bernilai 0.',
            'val_jum1.max' => 'Jumlah volume atau frekuensi terverifikasi asesor maksimal bernilai 100000.',
        ];
    }

    protected function failedAuthorization(): void
    {
        $authenticated = session()->has('kwarran') || session()->has('asesor') || session()->has('admin');
        $status = $authenticated ? 403 : 401;
        $title = $authenticated ? 'Akses ditolak' : 'Autentikasi diperlukan';
        $detail = $authenticated
            ? 'Akun ini tidak berhak mengubah mode penilaian tersebut.'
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
