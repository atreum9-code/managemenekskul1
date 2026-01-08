<?php
namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'siswa') {
            $absensis = Absensi::where('siswa_id', Auth::user()->siswa_id)
                ->with(['siswa', 'jadwalEkskul.ekskul'])->get();
        } else {
            $absensis = Absensi::with(['siswa', 'jadwalEkskul.ekskul'])->get();
        }
        return view('absensi.index', compact('absensis'));
    }

    public function create()
    {
        if (Auth::user()->role === 'siswa') {
            abort(403, 'Siswa tidak diizinkan menambah absensi');
        }
        return view('absensi.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role === 'siswa') {
            abort(403, 'Siswa tidak diizinkan menambah absensi');
        }
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jadwal_ekskul_id' => 'required|exists:jadwal_ekskul,id',
            'tanggal' => 'required|date',
            'status' => 'required|string',
        ]);
        Absensi::create($validated);
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil ditambahkan');
    }

    public function edit($id)
    {
        if (Auth::user()->role === 'siswa') {
            abort(403, 'Siswa tidak diizinkan mengedit absensi');
        }
        $absensi = Absensi::findOrFail($id);
        return view('absensi.edit', compact('absensi'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role === 'siswa') {
            abort(403, 'Siswa tidak diizinkan mengedit absensi');
        }
        $absensi = Absensi::findOrFail($id);
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jadwal_ekskul_id' => 'required|exists:jadwal_ekskul,id',
            'tanggal' => 'required|date',
            'status' => 'required|string',
        ]);
        $absensi->update($validated);
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil diupdate');
    }

    public function destroy($id)
    {
        if (Auth::user()->role === 'siswa') {
            abort(403, 'Siswa tidak diizinkan menghapus absensi');
        }
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dihapus');
    }
}
