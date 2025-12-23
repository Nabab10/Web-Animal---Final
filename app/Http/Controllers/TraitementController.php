<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Boeuf;
use App\Models\Traitement;

class TraitementController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'boeuf_id' => 'required|exists:boeufs,id',
            'date_traitement' => 'required|date',
        ]);

        Traitement::create([
            'boeuf_id' => $request->boeuf_id,
            'date_traitement' => $request->date_traitement,
        ]);

        return redirect()->back()->with('alert', ['type' => 'success', 'message' => 'Traitement ajouté avec succès.']);
    }
}
