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
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'guru_id'       => 'nullable|exists:gurus,id',
            'kategori'      => 'required|string',
            'jilid'         => 'nullable|array',
            'halaman'       => 'nullable|array',
            'nilai.*'       => 'nullable|array',
            'nilai.*.*'     => 'nullable|in:BB,MB,BSH,BSB',
        ];
    }
}
