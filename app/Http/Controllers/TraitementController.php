<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bovin;
use App\Models\Traitement;

class TraitementController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'bovin_id' => 'required|exists:bovins,id',
            'date_traitement' => 'required|date',
        ]);

        Traitement::create([
            'bovin_id' => $request->bovin_id,
            'date_traitement' => $request->date_traitement,
        ]);

        return redirect()->back()->with('alert', ['type' => 'success', 'message' => 'Traitement ajouté avec succès.']);
    }
}
