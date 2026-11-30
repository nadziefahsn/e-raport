<?php

namespace App\Http\Controllers;

use App\Models\Sikap;
use Illuminate\Http\Request;
use App\Http\Requests\SikapRequest;

class SikapController extends Controller
{
    
    public function index()
    {
        $sikap = Sikap::latest()->get();

        return view('sikap.index', compact('sikap'));
    }

    
    public function create()
    {
        return view('sikap.index');
    }

    
    public function store(SikapRequest $request)
    {
        Sikap::firstOrCreate($request->validated());

        return redirect()->back()->with('success', 'Data sikap berhasil ditambahkan!');
    }

    
    public function show(string $id)
    {
        return view('sikap.index');
    }

   
    public function edit(string $id)
    {
        return view('sikap.index', compact('Sikap'));
    }

    
    public function update(SikapRequest $request, string $id)
    {
        $sikap = Sikap::findOrFail($id);
        $sikap->update($request->validated());

        return redirect()->back()->with('success', 'Data sikap berhasil diperbarui!');
    }

    
    public function destroy(string $id)
    {
        $sikap = Sikap::findOrFail($id);
        $sikap->delete();

        return redirect()->back()->with('success', 'Data sikap berhasil dihapus!');
    }
}
