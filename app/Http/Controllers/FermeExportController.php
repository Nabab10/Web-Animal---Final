<?php

namespace App\Http\Controllers;

use App\Exports\FermesExport;
use App\Models\Ferme;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class FermeExportController extends Controller
{
    public function export(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->can('fermes.export')) {
            abort(403, "Vous n'avez pas la permission d'exporter les fermes.");
        }

        $request->validate([
            'format' => 'required|in:excel,pdf',
        ]);

        $fermes = Ferme::with('user')
            ->withCount('bovins')
            ->accessibleBy($user)
            ->get();

        if ($request->format === 'excel') {
            return Excel::download(new FermesExport($fermes), 'fermes.xlsx');
        }

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('exports.fermes_pdf', [
                'fermes' => $fermes,
            ]);

            return $pdf->download('fermes.pdf');
        }

        return back()->with('error', 'Format non supporte.');
    }
}
