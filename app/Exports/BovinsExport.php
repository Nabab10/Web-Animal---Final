<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BovinsExport implements FromView
{
    protected $bovins;

    public function __construct($bovins)
    {
        $this->bovins = $bovins;
    }

    public function view(): View
    {
        return view('exports.bovins_excel', [
            'bovins' => $this->bovins
        ]);
    }
}
