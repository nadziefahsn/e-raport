<?php

namespace App\Http\Controllers;

use App\Models\SikapMulia;
use App\Models\TahunAjaran;
use App\Http\Requests\SikapMuliaRequest;
use Illuminate\Support\Str;

class SikapMuliaController extends Controller
{
    public function index()
    {
        $tahunAjaranAktif = TahunAjaran::latest()->first();
        if (!$tahunAjaranAktif) {
            return redirect()->route('dashboard')->with('error', 'Tahun ajaran belum diatur.');
        }  

        $sikapMulias = SikapMulia::where('tahun_ajaran_id', $tahunAjaranAktif->id)->get();

        return view('sikap_mulias.index', compact('sikapMulias', 'tahunAjaranAktif'));
    }

    public function create()
    {
        return view('sikap_mulias.index');
    }

    public function store(SikapMuliaRequest $request)
    {
        $data = $request->validated();

        $tahunAjaranAktif = TahunAjaran::latest()->first();
        if ($tahunAjaranAktif) {
            $data['tahun_ajaran_id'] = $tahunAjaranAktif->id;
        }

        SikapMulia::create($data);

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
        $data = $request->validated();

        $sikapMulia->update($data);

        return redirect()
            ->route('sikap-mulia.index')
            ->with('success', 'Data sikap mulia berhasil diperbarui.');
    }

    public function destroy(SikapMulia $sikapMulia)
    {
        $sikapMulia->delete();

        return redirect()
            ->route('sikap-mulia.index')
            ->with('success', 'Data sikap mulia berhasil dihapus.');
    }
}