<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TahunAjaranUpdateRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }
     
    public function rules(): array
    {
        return [
            'tahun_ajaran' => ['required', 'string'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'kepala_sekolah'=> ['required', 'string'],
            'nipy'  => ['nullable', 'string', 'max:30'],
            'nuptk'=> ['nullable', 'string'],
            'titimangsa'=> ['required', 'date'],
        ];
    }
}
