<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiSikapMulia extends Model
{
    use HasFactory;

    protected $table = 'nilai_sikaps'; 

    protected $fillable = [
        'anggota_kelas_id',
        'sikap_mulia_id',
        'nilai',
    ];

    public function sikapMulia()
    {
        return $this->belongsTo(SikapMulia::class, 'sikap_mulia_id');
    }

    public function anggotaKelas()
    {
        return $this->belongsTo(AnggotaKelas::class, 'anggota_kelas_id');
    }
}