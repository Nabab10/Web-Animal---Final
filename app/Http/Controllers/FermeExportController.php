<?php

namespace App\Http\Controllers;

use App\Models\Bovin;
use App\Models\Ferme;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel; // Pour Excel
use Barryvdh\DomPDF\Facade\Pdf;       // Pour PDF
use App\Exports\FermesExport;

class FermeExportController extends Controller
{
    public function export(Request $request)
{
    $request->validate([
        'format' => 'required|in:excel,pdf',
    ]);

    // Récupérer les fermes avec relations
    $fermes = Ferme::with('user')
        ->withCount('bovins')
        ->get();

    if ($request->format === 'excel') {
        return Excel::download(new FermesExport($fermes), 'fermes.xlsx');
    }

    if ($request->format === 'pdf') {
        $pdf = Pdf::loadView('exports.fermes_pdf', [
            'fermes' => $fermes
        ]);

        return $pdf->download('fermes.pdf');
    }

    return back()->with('error', 'Format non supporté.');
}

}
