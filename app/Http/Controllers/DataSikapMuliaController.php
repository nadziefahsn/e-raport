<?php

namespace App\Http\Controllers;

use App\Models\SikapMulia;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class DataSikapMuliaController extends Controller
{
    public function index()
    {
        $tahunAjaranAktif = TahunAjaran::latest()->first();
        if (!$tahunAjaranAktif) {
            return redirect()->route('dashboard');
        }

        $sikapMulias = $tahunAjaranAktif
            ? SikapMulia::with('sikap')
                ->where('tahun_ajaran_id', $tahunAjaranAktif->id)
                ->orderBy('kode')
                ->get()
            : collect();

        return view('data_sikap_mulia.index', compact('sikapMulias', 'tahunAjaranAktif'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(SikapMulia $sikapMulia)
    {
        //
    }

    public function edit(SikapMulia $sikapMulia)
    {
        //
    }

    public function update(Request $request, SikapMulia $sikapMulia)
    {
        //
    }

    public function destroy(SikapMulia $sikapMulia)
    {
        //
    }
}