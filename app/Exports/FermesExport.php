<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class FermesExport implements FromView
{
    protected $fermes;

    public function __construct($fermes)
    {
        $this->fermes = $fermes;
    }

    public function view(): View
    {
        return view('exports.fermes_excel', [
            'fermes' => $this->fermes
        ]);
    }
}
