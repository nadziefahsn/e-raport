<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajarans';

    protected $fillable=[
        'tahun_ajaran',
        'semester',
        'kepala_sekolah',
        'nipy',
        'nuptk',
        'titimangsa',
    ];
}
