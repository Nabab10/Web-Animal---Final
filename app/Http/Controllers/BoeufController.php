<?php

namespace App\Http\Controllers;

use App\Models\Boeuf;
use Illuminate\Http\Request;

class BoeufController extends Controller
{
    public function show(Request $request, Boeuf $boeuf)
    {
        $user = $request->user();

        // Vérifier les permissions
        if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
            abort(403, 'Vous n\'avez pas la permission de voir les bovins.');
        }

        // Charger la ferme + propriétaire
        $boeuf->load(['ferme.user']);

        // Fermier : uniquement les bovins de ses fermes
        if ($user->can('bovins.view-own') && !$user->can('bovins.view')) {
            if ((int) ($boeuf->ferme?->user_id) !== (int) $user->id) {
                abort(403, 'Vous ne pouvez voir que les bovins de vos fermes.');
            }
        }

        return view('pages.boeufs.show', compact('boeuf'));
    }
   public function details($id)
{
    $boeuf = Boeuf::with(['sanitaires', 'vaccinations', 'traitements'])->findOrFail($id);
    return view('pages.boeufs.details', compact('boeuf'));
}


    
}
