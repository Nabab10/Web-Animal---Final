<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sanitaire;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SanitaireController extends Controller
{
    public function index($bovinId)
    {
        try {
            $sanitaires = Sanitaire::where('bovin_id', $bovinId)->orderByDesc('date')->get();
            return response()->json(['success' => true, 'data' => $sanitaires]);
        } catch (Exception $e) {
            Log::error('Erreur sanitaires API: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'bovin_id' => 'required|exists:bovins,id',
            'date' => 'required|date',
            'details' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            $sanitaire = Sanitaire::create($request->only(['bovin_id', 'date', 'details']));
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Maladie enregistrée.', 'data' => $sanitaire], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur sanitaire API: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }
}

