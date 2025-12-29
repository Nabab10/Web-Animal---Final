<?php

namespace App\Http\Controllers;

use App\Models\Bovin;
use Illuminate\Http\Request;

class BovinController extends Controller
{
    public function show(Request $request, bovin $bovin)
    {
        $user = $request->user();

        // Vérifier les permissions
        if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
            abort(403, 'Vous n\'avez pas la permission de voir les bovins.');
        }

        // Charger la ferme + propriétaire
        $bovin->load(['ferme.user']);

        // Fermier : uniquement les bovins de ses fermes
        if ($user->can('bovins.view-own') && !$user->can('bovins.view')) {
            if ((int) ($bovin->ferme?->user_id) !== (int) $user->id) {
                abort(403, 'Vous ne pouvez voir que les bovins de vos fermes.');
            }
        }

        return view('pages.bovins.show', compact('bovin'));
    }
   public function details($id)
{
    $bovin = bovin::with(['sanitaires', 'vaccinations', 'traitements'])->findOrFail($id);
    return view('pages.bovins.details', compact('bovin'));
}


    
}
