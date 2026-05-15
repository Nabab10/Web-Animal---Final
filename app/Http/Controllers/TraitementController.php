<?php

namespace App\Http\Controllers;

use App\Models\Bovin;
use App\Models\Traitement;
use Illuminate\Http\Request;

class TraitementController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user || (!$user->can('bovins.update') && !$user->can('bovins.update-own'))) {
            abort(403, "Vous n'avez pas la permission de modifier un bovin.");
        }

        $request->validate([
            'bovin_id' => 'required|exists:bovins,id',
            'date_traitement' => 'required|date',
        ]);

        $bovin = Bovin::with('ferme')->findOrFail($request->bovin_id);
        if (!$user->canAccessBovin($bovin)) {
            abort(403, 'Vous ne pouvez modifier que les bovins de vos fermes autorisees.');
        }

        Traitement::create([
            'bovin_id' => $request->bovin_id,
            'date_traitement' => $request->date_traitement,
        ]);

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Traitement ajoute avec succes.',
        ]);
    }
}
