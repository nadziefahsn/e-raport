<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NarasiRaport extends Model
{
    protected $fillable = [
        'anggota_kelas_id',
        'nilai_agama',
        'jati_diri',
        'literasi_steam',
        'sikap_mulia',
    ];

    public function anggotaKelas()
    {
        return $this->belongsTo(AnggotaKelas::class, 'anggota_kelas_id');
    }
}