<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuruUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        $guruId = $this->route('guru') ?? $this->id; 

        return [
            'nama_guru'     => 'required|string|max:255',
            'jabatan'       => 'nullable|string|max:255',
            'nip'           => [
                'required',
                'string',
                'max:255',
                Rule::unique('gurus', 'nip')->ignore($guruId),
            ],
            'nuptk'         => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('gurus', 'nuptk')->ignore($guruId),
            ],
        ];
    }
}