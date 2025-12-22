<?php

namespace App\Http\Controllers;

use App\Models\Boeuf;
use Illuminate\Http\Request;

class BoeufController extends Controller
{
    public function show(Request $request, Boeuf $boeuf)
    {
        $user = $request->user();

        // Charger la ferme + propriétaire
        $boeuf->load(['ferme.user']);

        // Contrôle d'accès: un fermier ne peut voir que les bovins de SES fermes
        if (
            $user &&
            method_exists($user, 'hasRole') &&
            $user->hasRole('fermier') &&
            (int) ($boeuf->ferme?->user_id) !== (int) $user->id
        ) {
            abort(403);
        }

        return view('pages.boeufs.show', compact('boeuf'));
    }
    
}
