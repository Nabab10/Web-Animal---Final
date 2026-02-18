<?php

namespace App\Http\Controllers;

use App\Models\Bovin;
use App\Models\Ferme;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel; // Pour Excel
use Barryvdh\DomPDF\Facade\Pdf;       // Pour PDF
use App\Exports\BovinsExport;

class FermeExportController extends Controller
{
    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:excel,pdf',
        ]);

        $format = $request->format;

        // Récupérer tous les bovins de toutes les fermes ou filtrer par ID si nécessaire
        $bovins = Bovin::with('parent', 'ferme')->get();

        if ($format === 'excel') {
            // Export Excel
            return Excel::download(new BovinsExport($bovins), 'bovins.xlsx');
        }

        if ($format === 'pdf') {
            // Export PDF
            $pdf = Pdf::loadView('exports.bovins_pdf', ['bovins' => $bovins]);
            return $pdf->download('bovins.pdf');
        }

        return back()->with('error', 'Format d\'export non supporté.');
    }
}
