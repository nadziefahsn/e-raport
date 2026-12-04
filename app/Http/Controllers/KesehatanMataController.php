<?php

namespace App\Http\Controllers;

use App\Http\Requests\KesehatanMataUpdateRequest;
use App\Models\AnggotaKelas;
use App\Models\KesehatanMata;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KesehatanMataController extends Controller
{
    
     public function index(Request $request)
{
    $user = auth()->user();
    $kesehatanMatas = collect();
    $tahunAjaranAktif = TahunAjaran::latest()->first();
        if (!$tahunAjaranAktif) {
            return redirect()->route('dashboard');
        }
        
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

        $kesehatanMata = AnggotaKelas::whereIn('kelas_id', $kelasIds)
            ->with(['siswa', 'kelas', 'kesehatanMata'])
            ->get();
    } else {
        $kelas = Kelas::whereTahunAjaranId($tahunAjaranAktif->id)
                ->orderBy('rombel', 'asc')
                ->get();
                
        $kesehatanMata = AnggotaKelas::with(['siswa', 'kelas', 'kesehataMata'])->get();
    }

    return view('matas.index', compact('kesehatanMata', 'kelas'));
}

    
    public function create()
    {
        
    }


    public function store(Request $request)
    {
        
    }

   
    public function show(KesehatanMata $kesehatanMata)
    {
        
    }

    
    public function edit(KesehatanMata $kesehatanMata)
    {
       
    }

  
    public function update(KesehatanMataUpdateRequest $request)
    {
        $validated = $request->validated();

        $guruId = $request->input('guru_id');

        foreach ($validated['anggota_kelas_id'] as $index => $anggota_id) {
            KesehatanMata::updateOrCreate(
                [
                    'anggota_kelas_id' => $anggota_id,
                ], 
                [
                    'kesehatan_mata' => $validated['kesehatan_mata'][$index] ?? null,
                ]
            );
        }
        return redirect()
            ->route('mata.index', ['guru_id' => $guruId])
            ->with('success', 'Data kesehatan mata berhasil disimpan!');
    }


    public function destroy(KesehatanMata $kesehatanMata)
    {
       
    }
}
