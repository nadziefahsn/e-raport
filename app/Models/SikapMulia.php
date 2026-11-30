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
        'sikap_id',
        'indikator_sikap',
        'jenjang',
        'tahun_ajaran_id',
    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function sikap()
    {
        return $this->belongsTo(Sikap::class, 'sikap_id');
    }
}