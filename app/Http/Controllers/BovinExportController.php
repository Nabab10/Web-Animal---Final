<?php

namespace App\Http\Controllers;

use App\Models\Bovin;
use App\Models\Ferme;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\BovinsExport;

class BovinExportController extends Controller
{
    public function export(Request $request)
    {
        $request->validate([
            'ferme_id' => 'required|exists:fermes,id',
            'format' => 'required|in:excel,pdf',
        ]);

        $ferme = Ferme::findOrFail($request->ferme_id);
        $bovins = Bovin::where('ferme_id', $ferme->id)->orderBy('nom')->get();

        if ($request->format === 'excel') {
            return Excel::download(new BovinsExport($bovins), "bovins_ferme_{$ferme->id}.xlsx");
        }

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('exports.bovins_pdf', compact('bovins', 'ferme'));
            return $pdf->download("bovins_ferme_{$ferme->id}.pdf");
        }

        return back()->with('error', 'Format non supporté.');
    }
}
