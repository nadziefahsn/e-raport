<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SikapMulia extends Model
{
    use HasFactory;

    protected $table = 'sikap_mulias';

    protected $fillable = [
        'kode',
        'nama_sikap',
        'indikator_sikap',
        'tahun_ajaran_id',
    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function nilaiSikapMulias()
    {
        return $this->hasMany(NilaiSikapMulia::class, 'sikap_mulia_id');
    }
}