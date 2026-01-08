<?php

namespace App\Http\Controllers;

use App\Models\JadwalEkskul;
use App\Models\Ekskul;
use Illuminate\Http\Request;

class JadwalEkskulController extends Controller
{
    public function index()
    {
        $jadwals = JadwalEkskul::with('ekskul')->get();
        return view('jadwal_ekskul.index', compact('jadwals'));
    }

    public function create()
    {
        $ekskuls = Ekskul::all();
        return view('jadwal_ekskul.create', compact('ekskuls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ekskul_id' => 'required|exists:ekskul,id',
            'hari' => 'required',
            'lokasi' => 'required|string',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);
        JadwalEkskul::create($request->all());
        return redirect()->route('jadwal-ekskul.index')->with('success', 'Jadwal ekskul berhasil ditambahkan');
    }

    public function edit(JadwalEkskul $jadwal_ekskul)
    {
        $ekskuls = Ekskul::all();
        return view('jadwal_ekskul.edit', compact('jadwal_ekskul', 'ekskuls'));
    }

    public function update(Request $request, JadwalEkskul $jadwal_ekskul)
    {
        $request->validate([
            'ekskul_id' => 'required|exists:ekskul,id',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);
        $jadwal_ekskul->update($request->all());
        return redirect()->route('jadwal-ekskul.index')->with('success', 'Jadwal ekskul berhasil diupdate');
    }

    public function destroy(JadwalEkskul $jadwal_ekskul)
    {
        $jadwal_ekskul->delete();
        return redirect()->route('jadwal-ekskul.index')->with('success', 'Jadwal ekskul berhasil dihapus');
    }
}
