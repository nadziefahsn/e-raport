<?php

namespace App\Http\Controllers;

use App\Http\Requests\KebersihanSiswaUpdateRequest;
use App\Models\KebersihanSiswa;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\AnggotaKelas;
use Illuminate\Http\Request;

class KebersihanSiswaController extends Controller
{
   public function index(Request $request)
{
    $user = auth()->user();
    $tahunAjaranAktif = TahunAjaran::latest()->first();
        if (!$tahunAjaranAktif) {
            return redirect()->route('dashboard');
        }

    $kebersihanSiswa = collect();
    $kelas = null;

    if ($user->hasRole('guru')) {
        $guruId = $user->guru?->id;

        $kelas = Kelas::whereTahunAjaranId($tahunAjaranAktif->id)
                ->where(function ($query) use ($guruId) {
                    $query->where('wali_kelas_id', $guruId)
                          ->orWhere('pendamping_id', $guruId);    
                })
                ->get();

        $kelasIds = $kelas->pluck('id');

        $kebersihanSiswa = AnggotaKelas::whereIn('kelas_id', $kelasIds)
            ->with(['siswa', 'kelas', 'kebersihanSiswa'])
            ->get();
    } else {
        $kelas = Kelas::orderBy('rombel', 'asc')->get();
        $kebersihanSiswa = AnggotaKelas::with(['siswa', 'kelas', 'kebersihanSiswa'])->get();
    }

    return view('kebersihans.index', compact('kebersihanSiswa', 'kelas'));
}

    public function create()
    {
        
    }

    
    public function store(Request $request)
    {
        
    }

   
    public function show(KebersihanSiswa $kebersihanSiswa)
    {
       
    }

 
    public function edit(KebersihanSiswa $kebersihanSiswa)
    {
       
    }

    
    public function update(KebersihanSiswaUpdateRequest $request)
    {
        $validated = $request->validated();

        $guruId = $request->input('guru_id');

        foreach ($validated['anggota_kelas_id'] as $index => $anggotaId) {
            $pakaian    = $validated['hasil_pakaian'][$index] ?? null;
            $kuku       = $validated['hasil_kuku'][$index] ?? null;
            $rambut     = $validated['hasil_rambut'][$index] ?? null;
            $kulit      = $validated['hasil_kulit'][$index] ?? null;
            $keterangan = $validated['keterangan'][$index] ?? null;

            if (!$pakaian && !$kuku && !$rambut && !$kulit && !$keterangan) {
                continue;
            }

            KebersihanSiswa::updateOrCreate(
                [
                    'anggota_kelas_id' => $anggotaId,
                ],
                [
                    'hasil_pakaian'       => $pakaian,
                    'hasil_kuku'          => $kuku,
                    'hasil_rambut'        => $rambut,
                    'hasil_kulit'         => $kulit,
                    'keterangan'          => $keterangan,
                ]
            );
        }

        return redirect()
            ->route('kebersihan-siswa.index', ['guru_id' => $guruId])
            ->with('success', 'Data kebersihan siswa berhasil disimpan!');
    }

    
    public function destroy(KebersihanSiswa $kebersihanSiswa)
    {
        
    }
}
