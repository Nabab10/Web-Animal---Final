<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bovin;
use App\Models\Vaccination;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VaccinationController extends Controller
{
    public function index($bovinId)
    {
        try {
            Bovin::findOrFail($bovinId);
            $vaccinations = Vaccination::where('bovin_id', $bovinId)->orderByDesc('date_vaccination')->get();
            return response()->json(['success' => true, 'data' => $vaccinations], 200);
        } catch (Exception $e) {
            Log::error('Erreur récupération vaccinations API : ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur lors de la récupération des vaccinations.'], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'bovin_id' => 'required|exists:bovins,id',
            'date_vaccination' => 'required|date',
            'details' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            $vaccination = Vaccination::create([
                'bovin_id' => $request->input('bovin_id'),
                'date_vaccination' => $request->input('date_vaccination'),
                'details' => $request->input('details'),
            ]);
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Vaccination ajoutée avec succès.', 'data' => $vaccination], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur ajout vaccination API : ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur lors de l’ajout de la vaccination.'], 500);
        }
    }
}

