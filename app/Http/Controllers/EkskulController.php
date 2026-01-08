<?php

namespace App\Http\Controllers;

use App\Models\Ekskul;
use Illuminate\Http\Request;

class EkskulController extends Controller
{
    public function index()
    {
        $ekskuls = Ekskul::all();
        return view('ekskul.index', compact('ekskuls'));
    }

    public function create()
        {
            $gurus = \App\Models\Guru::all();
            return view('ekskul.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nama_instruktur' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);
        Ekskul::create($request->all());
        return redirect()->route('ekskul.index')->with('success', 'Ekskul berhasil ditambahkan');
    }

    public function edit(Ekskul $ekskul)
        {
            $gurus = \App\Models\Guru::all();
            return view('ekskul.edit', compact('ekskul', 'gurus'));
    }

    public function update(Request $request, Ekskul $ekskul)
    {
        $request->validate([
            'nama' => 'required',
            'nama_instruktur' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);
        $ekskul->update($request->all());
        return redirect()->route('ekskul.index')->with('success', 'Ekskul berhasil diupdate');
    }

    public function destroy(Ekskul $ekskul)
    {
        $ekskul->delete();
        return redirect()->route('ekskul.index')->with('success', 'Ekskul berhasil dihapus');
    }
}
