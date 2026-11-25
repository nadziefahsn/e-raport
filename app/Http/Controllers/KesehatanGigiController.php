<?php

namespace App\Http\Controllers;

use App\Http\Requests\KesehatanGigiUpdateRequest;
use App\Models\KesehatanGigi;
use Illuminate\Http\Request;
use App\Models\AnggotaKelas;
use App\Models\Kelas;
use App\Models\TahunAjaran;

class KesehatanGigiController extends Controller
{
    
    public function index(Request $request)
    {
        $user = auth()->user();
        $kesehatanGigis = collect();
        $kelas = null;
        $tahunAjaranAktif = TahunAjaran::latest()->first();
        if (!$tahunAjaranAktif) {
            return redirect()->route('dashboard');
        }

        if ($user->hasRole('guru')) {
            $guruId = $user->guru?->id;

            $kelas = Kelas::whereTahunAjaranId($tahunAjaranAktif->id)
                ->where(function ($query) use ($guruId) {
                    $query->where('wali_kelas_id', $guruId)
                        ->orWhere('pendamping_id', $guruId);
                })
                ->get();
        } else {
            $kelas = Kelas::whereTahunAjaranId($tahunAjaranAktif->id)
                ->orderBy('rombel', 'asc')
                ->get();
            }

            $kelasIds = $kelas->pluck('id');

            $kesehatanGigis= AnggotaKelas::whereIn('kelas_id', $kelasIds)
                ->with(['siswa', 'kelas', 'kesehatanGigi'])
                ->get();

        return view('gigis.index', compact('kesehatanGigis', 'kelas'));
    }
    
    public function create()
    {
        
    }

   
    public function store(Request $request)
    {
        
    }

   
    public function show(KesehatanGigi $kesehatanGigi)
    {
        
    }

    public function edit(KesehatanGigi $kesehatanGigi)
    {
        
    }

   
    public function update(KesehatanGigiUpdateRequest $request)
    {
        $validated = $request->validated();
        $guruId = $request->input('guru_id');

        foreach ($validated['anggota_kelas_id'] as $index => $anggotaId) {
            $kondisiGigi = $validated['kesehatan_gigi'][$index] ?? null;
            $keterangan  = $validated['keterangan'][$index] ?? null;

            if (!$kondisiGigi && !$keterangan) {
                continue;
            }

            KesehatanGigi::updateOrCreate(
                ['anggota_kelas_id' => $anggotaId],
                [
                    'kesehatan_gigi' => $kondisiGigi,
                    'keterangan' => $keterangan,
                ]
            );
        }

        return redirect()
            ->route('gigi.index', ['guru_id' => $guruId])
            ->with('success', 'Data kesehatan gigi berhasil disimpan');
    }
    
    public function destroy(KesehatanGigi $kesehatanGigi)
    {
        
    }
}
