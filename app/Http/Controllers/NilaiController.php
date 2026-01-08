<?php
namespace App\Http\Controllers;

use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class NilaiController extends Controller
{
    public function index()
    {
        $nilais = Nilai::all();
        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        return view('nilai.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'ekskul_id' => 'required|exists:ekskul,id',
            'nilai' => 'required|numeric',
            'catatan' => 'nullable|string',
        ]);
        Nilai::create($validated);
        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil ditambahkan');
    }

    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        return view('nilai.edit', compact('nilai'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'ekskul_id' => 'required|exists:ekskul,id',
            'nilai' => 'required|numeric',
            'catatan' => 'nullable|string',
        ]);
        $nilai = Nilai::findOrFail($id);
        $nilai->update($validated);
        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil diupdate');
    }

    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->delete();
        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil dihapus');
    }
    
     public function exportExcel()
    {
if (!in_array(Auth::user()->role, ['admin', 'instruktur', 'guru'])) {
abort(403);
}

$nilais = Nilai::with(['siswa', 'ekskul'])->get();

$filename = 'nilai_ekskul.csv';

$headers = [
    'Content-Type' => 'text/csv',
    'Content-Disposition' => "attachment; filename=\"$filename\"",
];

$callback = function () use ($nilais) {
    $file = fopen('php://output', 'w');

    fputcsv($file, [
        'ID',
        'Nama Siswa',
        'Ekskul',
        'Nilai',
        'Catatan'
    ]);

    foreach ($nilais as $nilai) {
        fputcsv($file, [
            $nilai->id,
            $nilai->siswa->nama ?? '-',
            $nilai->ekskul->nama ?? '-',
            $nilai->nilai,
            $nilai->catatan
        ]);
    }

    fclose($file);
};

return response()->stream($callback, 200, $headers);

}


    public function exportPdf()
    {
        if (!in_array(Auth::user()->role, ['admin', 'instruktur', 'guru'])) {
            abort(403, 'Unauthorized');
        }
        $nilais = Nilai::with(['siswa', 'ekskul'])->get();
        $pdf = PDF::loadView('nilai.export_pdf', compact('nilais'));
        return $pdf->download('nilai_ekskul.pdf');
    }
}
