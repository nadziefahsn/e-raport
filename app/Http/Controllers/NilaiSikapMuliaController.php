<?php

namespace App\Http\Controllers;

use App\Models\NilaiSikapMulia;
use App\Models\Kelas;
use App\Models\AnggotaKelas;
use App\Models\SikapMulia;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class NilaiSikapMuliaController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::latest()->first();
        if (!$tahunAjaranAktif) {
            return redirect()->route('dashboard');
        }
        
        $user = auth()->user();
        $kelas = null;
        $anggotaKelas = collect();
        $sikapMulias = collect();
        $guruId = null;

        if ($user->hasRole('guru')) {
            $guruId = $user->guru?->id;

            $kelas = Kelas::whereTahunAjaranId($tahunAjaranAktif->id)
                    ->where(function ($query) use ($guruId) {
                        $query->where('wali_kelas_id', $guruId)
                              ->orWhere('pendamping_id', $guruId);    
                    })
                    ->first();
        } else {
            $kelas = Kelas::whereTahunAjaranId($tahunAjaranAktif->id)
                ->orderBy('rombel', 'asc')
                ->first();
        }

        if ($kelas) {
            $rombelUpper = strtoupper($kelas->rombel);
            $jenjangTujuan = str_contains($rombelUpper, 'B') ? 'TK B' : 
                            (str_contains($rombelUpper, 'A') ? 'TK A' : 'PG');

            $sikapMulias = SikapMulia::where('jenjang', $jenjangTujuan)
                ->where('tahun_ajaran_id', $tahunAjaranAktif->id)
                ->get();
                
            $anggotaKelas = AnggotaKelas::where('kelas_id', $kelas->id)
                ->with(['siswa', 'kelas', 'nilaiSikapMulia'])
                ->get();
        }

        return view('nilai_sikaps.index', compact('anggotaKelas', 'kelas', 'guruId', 'sikapMulias'));
    }

    public function store(Request $request)
    {
        $guruId = $request->input('guru_id');
        $nilaiData = $request->input('nilai');
        
        if ($nilaiData) {
            foreach ($nilaiData as $anggotaKelasId => $sikapArray) {
                foreach ($sikapArray as $sikapMuliaId => $nilaiValue) {
                    NilaiSikapMulia::updateOrCreate(
                        [
                            'anggota_kelas_id' => $anggotaKelasId,
                            'sikap_mulia_id'   => $sikapMuliaId,
                        ],
                        [
                            'nilai'            => $nilaiValue ? 1 : 0,
                        ]
                    );
                }
            }
        }

        return redirect()
            ->route('nilai-sikap.index', ['guru_id' => $guruId])
            ->with('success', 'Data nilai sikap berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(NilaiSikapMulia $nilaiSikapMulia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NilaiSikapMulia $nilaiSikapMulia)
    {
        //
    }

    public function update(Request $request, $id = null)
    {
        return $this->store($request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NilaiSikapMulia $nilaiSikapMulia)
    {
        //
    }
}
