<?php

namespace App\Http\Controllers;

use App\Models\SikapMulia;
use App\Models\Sikap;
use App\Models\TahunAjaran;
use App\Http\Requests\SikapMuliaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SikapMuliaController extends Controller
{
    public function index()
    {
        $tahunAjaranAktif = TahunAjaran::latest()->first();
        if (!$tahunAjaranAktif) {
            return redirect()->route('dashboard')->with('error', 'Tahun ajaran belum diatur.');
        }  

        $sikaps = Sikap::all();

        $sikapMulias = $tahunAjaranAktif 
            ? SikapMulia::where('tahun_ajaran_id', $tahunAjaranAktif->id)->get() 
            : SikapMulia::all();

        return view('sikap_mulias.index', compact('sikaps', 'sikapMulias', 'tahunAjaranAktif'));
    }

    public function create()
    {
        return view('sikap_mulias.index');
    }

    public function store(SikapMuliaRequest $request)
    {
        SikapMulia::create($request->validated());

        return redirect()
            ->route('sikap-mulia.index')
            ->with('success', 'Data sikap mulia berhasil disimpan.');
    }

    public function show(string $id)
    {
        return view('sikap_mulias.index');
    }

    public function edit(string $id)
    {
        $sikapMulia = SikapMulia::findOrFail($id);
        return view('sikap_mulias.index', compact('sikapMulia'));
    }

    public function update(SikapMuliaRequest $request, SikapMulia $sikapMulia)
    {
        $sikapMulia->update($request->validated());

        return redirect()
            ->route('sikap-mulia.index')
            ->with('success', 'Data sikap mulia berhasil diperbarui.');
    }

    public function destroy(SikapMulia $sikapMulia)
    {
        $sikapMulia->delete();

        return redirect()
            ->route('sikap-mulia.index')
            ->with('success', 'Data sikap mulia berhasil dihapus!');
    }

    public function duplicateFromPreviousSemester()
    {
        $semesters = TahunAjaran::latest()->take(2)->get();

        if ($semesters->count() < 2) {
            return redirect()->route('sikap-mulia.index')
                ->with('error', 'Minimal harus ada 2 data semester (Tahun Ajaran) di sistem untuk melakukan penyalinan.');
        }

        $semesterBaru = $semesters[0];
        $semesterLama = $semesters[1];

        $sikapMuliaLama = SikapMulia::where('tahun_ajaran_id', $semesterLama->id)->get();

        if ($sikapMuliaLama->isEmpty()) {
            return redirect()->route('sikap-mulia.index')
                ->with('warning', 'Tidak ada data sikap mulia di semester sebelumnya untuk disalin.');
        }

        DB::transaction(function () use ($sikapMuliaLama, $semesterBaru) {
            $dataInsert = [];
            $now = now();

            foreach ($sikapMuliaLama as $item) {
                $dataInsert[] = [
                    'tahun_ajaran_id' => $semesterBaru->id,
                    'sikap_id'        => $item->sikap_id,
                    'kode'            => $item->kode,
                    'indikator_sikap' => $item->indikator_sikap,
                    'jenjang'         => $item->jenjang,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ];
            }

            SikapMulia::insert($dataInsert);
        });

        return redirect()->route('sikap-mulia.index')
            ->with('success', 'Data sikap mulia berhasil disalin dari semester sebelumnya.');
    }
}