<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Rombel;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('rombel')->get();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        $rombels = Rombel::all();
        return view('siswa.create', compact('rombels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswa,nis',
            'email' => 'required|email|unique:siswa,email',
            'no_hp' => 'nullable',
            'rombel_id' => 'required|exists:rombel,id',
        ]);
        Siswa::create($request->all());
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function edit(Siswa $siswa)
    {
        $rombels = Rombel::all();
        return view('siswa.edit', compact('siswa', 'rombels'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswa,nis,' . $siswa->id,
            'email' => 'required|email|unique:siswa,email,' . $siswa->id,
            'no_hp' => 'nullable',
            'rombel_id' => 'required|exists:rombel,id',
        ]);
        $siswa->update($request->all());
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diupdate');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus');
    }
}
