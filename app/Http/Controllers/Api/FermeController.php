<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ferme;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\UserLog;

class FermeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'commune' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'departement' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);
        try {
            DB::beginTransaction();
            $ferme = Ferme::create([
                'nom' => $request->input('nom'),
                'commune' => $request->input('commune'),
                'ville' => $request->input('ville'),
                'departement' => $request->input('departement'),
                'latitude' => (float) $request->input('latitude'),
                'longitude' => (float) $request->input('longitude'),
                'user_id' => $request->user()->id,
                'numero_identification' => $this->generateNumeroIdentification(),
            ]);
            $user = $request->user();
            UserLog::create([
                'user_id' => $user->id,
                'action' => 'ajout_ferme: ' . $ferme->nom,
            ]);
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Ferme créée avec succès.', 'data' => $ferme], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur création ferme API: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur lors de la création.'], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $user = $request->user();
            $canViewAll = !$user->hasRole('fermier');
            $query = Ferme::query()->withCount('bovins')->orderByDesc('created_at');
            if ($canViewAll) {
                $query->with('user:id,nom,prenom,email,telephone');
            } else {
                $query->where('user_id', $user->id);
            }
            $fermes = $query->get();
            return response()->json(['success' => true, 'data' => $fermes, 'count' => $fermes->count()], 200);
        } catch (Exception $e) {
            Log::error('Erreur récupération fermes API: ' . $e->getMessage(), [
                'user_id' => optional($request->user())->id,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des fermes.',
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'nullable|string|max:255',
            'commune' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:255',
            'departement' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        try {
            DB::beginTransaction();
            $user = $request->user();

            $ferme = Ferme::find($id);
            if (!$ferme) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ferme non trouvée.'
                ], 404);
            }
            $ferme->fill($request->only(['nom', 'commune', 'ville', 'departement']));
            if ($request->has('latitude') && $request->has('longitude')) {
                $ferme->latitude = (float) $request->input('latitude');
                $ferme->longitude = (float) $request->input('longitude');
            }

            $ferme->save();
            UserLog::create([
                'user_id' => $user->id,
                'action' => 'modification_ferme',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Ferme mise à jour avec succès.',
                'data' => $ferme
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Erreur modification ferme API: ' . $e->getMessage(), [
                'user_id' => optional($request->user())->id,
                'ferme_id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour.'
            ], 500);
        }
    }
    private function generateNumeroIdentification(): string
    {
        do {
            $value = Str::upper(Str::random(20));
        } while (Ferme::query()->where('numero_identification', $value)->exists());

        return $value;
    }
}
