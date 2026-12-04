<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class KesehatanTelingaUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'anggota_kelas_id'       => 'required|array',
            'anggota_kelas_id.*'     => 'required|exists:anggota_kelas,id',
            'kesehatan_telinga'   => 'nullable|array',
            'kesehatan_telinga.*' => 'nullable|string',
        ];
    }
}
