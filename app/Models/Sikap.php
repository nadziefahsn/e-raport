<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sikap extends Model
{
    protected $table = 'sikaps';

    protected $fillable = [
        'nama_sikap',
    ];

    public function sikapMulias()
    {
        return $this->hasMany(SikapMulia::class, 'sikap_mulia_id');
    }
}
