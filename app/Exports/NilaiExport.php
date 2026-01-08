<?php
namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class NilaiExport implements FromView
{
    protected $nilais;
    public function __construct($nilais)
    {
        $this->nilais = $nilais;
    }
    public function view(): View
    {
        return view('nilai.export_excel', [
            'nilais' => $this->nilais
        ]);
    }
}
