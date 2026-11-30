<?php

namespace App\Http\Controllers;

use App\Models\SikapMulia;
use App\Models\Sikap;
use App\Models\TahunAjaran;
use App\Http\Requests\SikapMuliaRequest;
use Illuminate\Http\Request;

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
}