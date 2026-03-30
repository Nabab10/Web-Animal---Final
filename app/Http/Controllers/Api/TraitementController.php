<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Traitement;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TraitementController extends Controller
{
    public function index($bovinId)
    {
        try {
            $traitements = Traitement::where('bovin_id', $bovinId)->orderByDesc('date_traitement')->get();
            return response()->json(['success' => true, 'data' => $traitements]);
        } catch (Exception $e) {
            Log::error('Erreur traitements API: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'bovin_id' => 'required|exists:bovins,id',
            'date_traitement' => 'required|date',
            'details' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            $traitement = Traitement::create($request->only(['bovin_id', 'date_traitement', 'details']));
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Traitement ajouté.', 'data' => $traitement], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur traitement API: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }
}

