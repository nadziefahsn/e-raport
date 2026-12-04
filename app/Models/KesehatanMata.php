<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KesehatanMata extends Model
{
    protected $table = 'matas';

    protected $fillable = [
        'anggota_kelas_id',
        'kesehatan_mata'
    ];

    public function anggota_kelas_id()
    {
        return $this->belongsTo(AnggotaKelas::class, 'anggota_kelas_id');
    }

}
