<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatatanSikapRequest;
use App\Models\CatatanSikap;
use App\Models\Kelas;
use App\Models\AnggotaKelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class CatatanSikapController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $tahunAjaranAktif = TahunAjaran::latest()->first();
        if (!$tahunAjaranAktif) {
            return redirect()->route('dashboard');
        }

        $catatanSikap = collect();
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

            $catatanSikap = AnggotaKelas::whereIn('kelas_id', $kelasIds)
                ->with(['siswa', 'kelas', 'catatanSikap'])
                ->get();
        } else {
            $kelas = Kelas::orderBy('rombel', 'asc')->get();
            $catatanSikap = AnggotaKelas::with(['siswa', 'kelas', 'catatanSikap'])->get();
        }

        return view('catatan-sikap.index', compact('catatanSikap', 'kelas'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(CatatanSikap $catatanSikap)
    {
        //
    }

    public function edit(CatatanSikap $catatanSikap)
    {
        //
    }

    public function update(CatatanSikapRequest $request)
    {
        $validated = $request->validated();
        $guruId = $request->input('guru_id');

        foreach ($validated['catatan'] as $anggotaKelasId => $isiCatatan) {
            CatatanSikap::updateOrCreate(
                ['anggota_kelas_id' => $anggotaKelasId],
                ['catatan_sikap' => $isiCatatan]
            );
        }

        return redirect()
            ->back()
            ->with('success', 'Catatan berhasil disimpan');
    }

    public function destroy(CatatanSikap $catatanSikap)
    {
        //
    }
}
