<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanSikap extends Model
{
    protected $table = 'catatan_sikap';

    protected $fillable = [
        'anggota_kelas_id',
        'catatan_sikap'
    ];

    public function anggotaKelas()
    {
        return $this->belongsTo(AnggotaKelas::class, 'anggota_kelas_id');
    }
}
