<?php

namespace App\Http\Controllers;

use App\Models\NilaiSikapMulia;
use Illuminate\Http\Request;
use App\Models\AnggotaKelas;
use App\Models\Kelas;
use App\Models\SikapMulia;
use App\Models\TahunAjaran;

class NilaiSikapMuliaController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $kelas = null;
        $anggotaKelas = collect();
        $tahunAjaranAktif = TahunAjaran::latest()->first();
        
        if (!$tahunAjaranAktif) {
            return redirect()->route('dashboard');
        }

        // Mengambil data master Sikap Mulia sesuai tahun ajaran aktif yang diinput admin
        $sikapMulias = SikapMulia::where('tahun_ajaran_id', $tahunAjaranAktif?->id)->get(); 

        if ($user->hasRole('guru')) {
            $guruId = $user->guru?->id;

            $kelas = Kelas::where('tahun_ajaran_id', $tahunAjaranAktif->id)
                    ->where(function ($query) use ($guruId) {
                        $query->where('wali_kelas_id', $guruId)
                            ->orWhere('pendamping_id', $guruId);    
                    })
                    ->get();

            $kelasIds = $kelas->pluck('id');

            $anggotaKelas = AnggotaKelas::whereIn('kelas_id', $kelasIds)
                ->with(['siswa', 'kelas', 'nilaiSikapMulia'])
                ->get();
        } else {
            // Jika diakses oleh admin
            $kelas = Kelas::orderBy('rombel', 'asc')->get();
            $anggotaKelas = AnggotaKelas::with(['siswa', 'kelas', 'nilaiSikapMulia'])->get();
        }
        
        return view('guru.nilai_sikap_mulias.index', compact('anggotaKelas', 'kelas', 'sikapMulias'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $nilaiData = $request->input('nilai');

        if ($nilaiData) {
            foreach ($nilaiData as $anggotaKelasId => $sikapArray) {
                foreach ($sikapArray as $sikapMuliaId => $nilaiValue) {
                    // Menyimpan atau memperbarui status berdasarkan input checkbox (1 atau 0)
                    NilaiSikapMulia::updateOrCreate(
                        [
                            'anggota_kelas_id' => $anggotaKelasId,
                            'sikap_mulia_id'   => $sikapMuliaId,
                        ],
                        [
                            'status_tercapai'  => $nilaiValue, 
                        ]
                    );
                }
            }
        }

        return redirect()
            ->route('nilai-sikap-mulia.index')
            ->with('success', 'Data nilai sikap mulia berhasil disimpan');
    }

    public function show(NilaiSikapMulia $nilaiSikapMulia)
    {
        //
    }

    public function edit(NilaiSikapMulia $nilaiSikapMulia)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy(NilaiSikapMulia $nilaiSikapMulia)
    {
        //
    }
}