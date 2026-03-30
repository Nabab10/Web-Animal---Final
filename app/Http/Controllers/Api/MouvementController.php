<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mouvement;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class MouvementController extends Controller
{
    public function index($bovinId)
    {
        try {
            $mouvements = Mouvement::where('bovin_id', $bovinId)->orderByDesc('date')->get();
            return response()->json(['data' => $mouvements]);
        } catch (Exception $e) {
            Log::error('Erreur récupération mouvements API', ['exception' => $e]);
            return response()->json(['message' => 'Une erreur est survenue.'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'bovin_id' => 'required|exists:bovins,id',
                'nom' => 'required|string|max:255',
                'date' => 'required|date',
                'description' => 'nullable|string',
            ]);

            $mouvement = Mouvement::create($validated);
            return response()->json(['message' => 'Mouvement créé', 'data' => $mouvement], 201);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Données invalides', 'errors' => $e->errors()], 422);
        } catch (Throwable $e) {
            Log::error('Erreur création mouvement API', ['exception' => $e]);
            return response()->json(['message' => 'Une erreur est survenue.'], 500);
        }
    }
}

