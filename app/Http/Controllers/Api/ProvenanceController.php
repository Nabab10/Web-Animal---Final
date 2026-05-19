<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Provenance;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProvenanceController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non authentifie.',
                ], 401);
            }

            $provenances = Provenance::query()
                ->orderBy('nom', 'asc')
                ->get(['id', 'nom']);

            return response()->json([
                'success' => true,
                'data' => $provenances,
            ], 200);
        } catch (Exception $e) {
            Log::error('Erreur recuperation provenances API: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recuperation des provenances.',
            ], 500);
        }
    }
}
