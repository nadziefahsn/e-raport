<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class NilaiHafalanUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Expand JSON bulk payload before validation so large matrices bypass PHP max_input_vars.
     */
    protected function prepareForValidation(): void
    {
        $rawPayload = $this->input('nilai_payload');

        if (!is_string($rawPayload) || trim($rawPayload) === '') {
            return;
        }

        $decoded = json_decode($rawPayload, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return;
        }

        $merged = [];
        foreach (['nilai', 'tahsin_jilid', 'tahsin_halaman', 'tahsin_nilai'] as $key) {
            if (array_key_exists($key, $decoded) && is_array($decoded[$key])) {
                $merged[$key] = $decoded[$key];
            }
        }

        if (!empty($merged)) {
            $this->merge($merged);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'guru_id'          => 'nullable|exists:gurus,id',
            'kelas_id'         => 'nullable|exists:kelas,id',
            'kategori'         => 'required|string',
            'nilai_payload'    => 'nullable|json',
            'nilai'            => 'nullable|array',
            'nilai.*'          => 'nullable|array',
            'nilai.*.*'        => 'nullable|in:BB,MB,BSH,BSB',
            'tahsin_jilid'     => 'nullable|array',
            'tahsin_jilid.*'   => 'nullable|string|max:100',
            'tahsin_halaman'   => 'nullable|array',
            'tahsin_halaman.*' => 'nullable|string|max:255',
            'tahsin_nilai'     => 'nullable|array',
            'tahsin_nilai.*'   => 'nullable|in:BB,MB,BSH,BSB',
        ];
    }
}
