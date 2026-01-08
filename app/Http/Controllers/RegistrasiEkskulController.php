<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RegistrasiEkskul;
use App\Models\Ekskul;
use App\Models\JadwalEkskul;

class RegistrasiEkskulController extends Controller
{
    public function index()
    {
        $ekskulList = Ekskul::all();
        $jadwalList = JadwalEkskul::all();

        // ADMIN lihat semua
        if (Auth::user()->role === 'admin') {
            $registrasi = RegistrasiEkskul::with(['siswa', 'ekskul', 'jadwalEkskul'])->get();
        }
        // SISWA lihat miliknya
        elseif (Auth::user()->role === 'siswa') {
            $registrasi = RegistrasiEkskul::where('siswa_id', Auth::user()->siswa_id)
                ->with(['ekskul', 'jadwalEkskul'])
                ->get();
        }
        // ROLE LAIN hanya lihat data
        else {
            $registrasi = RegistrasiEkskul::with(['siswa', 'ekskul', 'jadwalEkskul'])->get();
        }

        return view('registrasi-ekskul.index', compact(
            'ekskulList',
            'jadwalList',
            'registrasi'
        ));
    }

    public function store(Request $request)
    {
        // Hanya siswa dan admin boleh daftar
        if (!in_array(Auth::user()->role, ['siswa', 'admin'])) {
            abort(403);
        }

        $request->validate([
            'ekskul_id' => 'required|exists:ekskul,id',
            'jadwal_ekskul_id' => 'required|exists:jadwal_ekskul,id',
        ]);

        // Tentukan siswa yang didaftarkan
        $siswaId = Auth::user()->role === 'admin'
            ? $request->siswa_id
            : Auth::user()->siswa_id;

        // Validasi siswa saat admin
        if (!$siswaId) {
            return back()->withErrors([
                'siswa' => 'Siswa wajib dipilih'
            ]);
        }

        // Hitung kuota hanya untuk siswa
        $count = RegistrasiEkskul::where('siswa_id', $siswaId)
            ->whereIn('status', ['pending', 'diterima'])
            ->count();

        if ($count >= 4) {
            return back()->withErrors([
                'max' => 'Maksimal 4 ekskul per siswa'
            ]);
        }

        // Cegah ekskul ganda
        $exists = RegistrasiEkskul::where('siswa_id', $siswaId)
            ->where('ekskul_id', $request->ekskul_id)
            ->whereIn('status', ['pending', 'diterima'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'exists' => 'Ekskul sudah terdaftar'
            ]);
        }

        RegistrasiEkskul::create([
            'siswa_id' => $siswaId,
            'ekskul_id' => $request->ekskul_id,
            'jadwal_ekskul_id' => $request->jadwal_ekskul_id,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('registrasi-ekskul.index')
            ->with('success', 'Pendaftaran berhasil');
    }

    public function konfirmasi()
    {
        if (!in_array(Auth::user()->role, ['admin', 'instruktur'])) {
            abort(403);
        }

        $registrasi = RegistrasiEkskul::with(['siswa', 'ekskul', 'jadwalEkskul'])
            ->where('status', 'pending')
            ->get();

        return view('registrasi-ekskul.konfirmasi', compact('registrasi'));
    }

    public function terima($id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'instruktur'])) {
            abort(403);
        }

        RegistrasiEkskul::findOrFail($id)
            ->update(['status' => 'disetujui']);

        return back()->with('success', 'Pendaftaran diterima');
    }

    public function tolak($id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'instruktur'])) {
            abort(403);
        }

        RegistrasiEkskul::findOrFail($id)
            ->update(['status' => 'ditolak']);

        return back()->with('success', 'Pendaftaran ditolak');
    }
}
