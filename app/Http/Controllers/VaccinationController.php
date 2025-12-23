<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Boeuf;
use App\Models\Vaccination;

class VaccinationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'boeuf_id' => 'required|exists:boeufs,id',
            'date_vaccination' => 'required|date',
        ]);

        Vaccination::create([
            'boeuf_id' => $request->boeuf_id,
            'date_vaccination' => $request->date_vaccination,
        ]);

        return redirect()->back()->with('alert', ['type' => 'success', 'message' => 'Vaccination ajoutée avec succès.']);
    }
}
