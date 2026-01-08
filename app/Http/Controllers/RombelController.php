<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Guru;
use Illuminate\Http\Request;

class RombelController extends Controller
{
    public function index()
    {
        $rombels = Rombel::with(['kelas', 'jurusan', 'waliGuru'])->get();
        return view('rombel.index', compact('rombels'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $jurusan = Jurusan::all();
        $guru = Guru::all();
        return view('rombel.create', compact('kelas', 'jurusan', 'guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
            'jurusan_id' => 'required|exists:jurusan,id',
            'wali_guru_id' => 'nullable|exists:guru,id',
        ]);
        Rombel::create($request->all());
        return redirect()->route('rombel.index')->with('success', 'Rombel berhasil ditambahkan');
    }

    public function edit(Rombel $rombel)
    {
        $kelas = Kelas::all();
        $jurusan = Jurusan::all();
        $guru = Guru::all();
        return view('rombel.edit', compact('rombel', 'kelas', 'jurusan', 'guru'));
    }

    public function update(Request $request, Rombel $rombel)
    {
        $request->validate([
            'nama' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
            'jurusan_id' => 'required|exists:jurusan,id',
            'wali_guru_id' => 'nullable|exists:guru,id',
        ]);
        $rombel->update($request->all());
        return redirect()->route('rombel.index')->with('success', 'Rombel berhasil diupdate');
    }

    public function destroy(Rombel $rombel)
    {
        $rombel->delete();
        return redirect()->route('rombel.index')->with('success', 'Rombel berhasil dihapus');
    }
}
