<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;
use App\Models\Kelas; 
use App\Models\NilaiKarakter;

class AnggotaKelas extends Model
{
    use HasFactory;

    protected $table = 'anggota_kelas';

    protected $fillable = [
        'nis_id',
        'kelas_id',
    ];

    public function kehadiran()
    {
        return $this->hasOne(Kehadiran::class, 'anggota_kelas_id');
    }

    public function kesehatanMata()
    {
        return $this->hasOne(KesehatanMata::class, 'anggota_kelas_id');
    }


    public function kesehatanGigi()
    {
        return $this->hasOne(KesehatanGigi::class, 'anggota_kelas_id');
    }

    public function kesehatanMulut()
    {
        return $this->hasOne(KesehatanMulut::class, 'anggota_kelas_id');
    }

    public function kebersihanSiswa()
    {
        return $this->hasOne(KebersihanSiswa::class, 'anggota_kelas_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis_id', 'nis');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function kondisiTubuh()
    {
        return $this->hasOne(KondisiTubuh::class, 'anggota_kelas_id');
    }

    public function kesehatanTelinga()
    {
        return $this->hasOne(KesehatanTelinga::class, 'anggota_kelas_id');
    }

    public function hasilCapaian()
    {
        return $this->hasMany(HasilCapaian::class, 'anggota_kelas_id');
    }

    public function nilaiKarakter()
    {
        return $this->hasMany(NilaiKarakter::class, 'anggota_kelas_id');
    }

    public function catatan()
    {
        return $this->hasOne(Catatan::class, 'anggota_kelas_id');
    }

    public function nilaiHafalan()
    {
        return $this->hasMany(NilaiHafalan::class, 'anggota_kelas_id');
    }

    public function nilaiSikapMulia()
    {
        return $this->hasMany(NilaiSikapMulia::class, 'anggota_kelas_id');
    }

    public function narasiRaport()
    {
        return $this->hasOne(NarasiRaport::class, 'anggota_kelas_id');
    }


    public function catatanSikap()
    {
        return $this->hasOne(CatatanSikap::class, 'anggota_kelas_id');

    }
}