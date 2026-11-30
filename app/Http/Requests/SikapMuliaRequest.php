<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SikapMuliaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('sikap_mulia') ? $this->route('sikap_mulia')->id : $this->route('sikap_mulia');

        return [
            'kode' => 'required|string|max:50|unique:sikap_mulias,kode,' . $id,
            'nama_sikap' => 'required|string|max:255',
            'indikator_sikap' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode sikap wajib diisi.',
            'kode.unique' => 'Kode sikap ini sudah digunakan.',
            'nama_sikap.required' => 'Nama sikap wajib diisi.',
            'indikator_sikap.required' => 'Indikator perilaku wajib diisi.',
        ];
    }
}