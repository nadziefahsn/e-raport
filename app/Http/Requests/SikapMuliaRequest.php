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
        $id = $this->route('sikap_mulia');
        $sikapMuliaId = is_object($id) ? $id->id : $id;

        return [
            'sikap_id' => 'required|exists:sikaps,id',
            'kode' => 'required|string|max:50|unique:sikap_mulias,kode,' . $sikapMuliaId,
            'indikator_sikap' => 'required|string',
            'jenjang' => 'required|string',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ];
    }

    public function messages(): array
    {
        return [
            'sikap_id.required' => 'Nama sikap wajib dipilih.',
            'sikap_id.exists' => 'Pilihan nama sikap tidak valid.',
            'kode.required' => 'Kode sikap wajib diisi.',
            'kode.unique' => 'Kode sikap ini sudah digunakan.',
            'indikator_sikap.required' => 'Indikator perilaku wajib diisi.',
            'jenjang.required' => 'Jenjang wajib dipilih.',
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib diisi.',
        ];
    }
}