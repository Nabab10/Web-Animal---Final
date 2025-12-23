<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Boeuf;
use App\Models\Sanitaire;

class SanitaireController extends Controller
{
    public function index()
    {
        // Récupère tous les bœufs avec leur dernière maladie
        $boeufs = Boeuf::with(['sanitaires' => function($query){
            $query->latest()->limit(1);
        }])->get();

        return view('pages.sanitaires.index', compact('boeufs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'boeuf_id' => 'required|exists:boeufs,id',
            'maladie' => 'required|string|max:255',
        ]);

        // Crée la nouvelle maladie
        Sanitaire::create([
            'boeuf_id' => $request->boeuf_id,
            'maladie' => $request->maladie,
        ]);

        return redirect()
    ->route('pages.sanitaires.index')
    ->with('alert', [
        'type' => 'success',
        'message' => 'Maladie declarée avec succès'
    ]);
    }
}
