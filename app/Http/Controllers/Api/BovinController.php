<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bovin;
use App\Models\Ferme;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\UserLog;

class BovinController extends Controller
{
    public function index(Request $request, $fermeId)
    {
        try {
            $user = $request->user();
            $canViewAll = !$user->hasRole('fermier');

            $query = Bovin::where('ferme_id', $fermeId);

            if (!$canViewAll) {
                $query->whereHas('ferme', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            }

            $bovins = $query->with(['mouvements', 'parent', 'race'])
                ->orderByDesc('created_at')
                ->paginate($request->input('per_page', 10));

            $data = $bovins->getCollection()->transform(function ($bovin) {
                return [
                    'id' => $bovin->id,
                    'nom' => $bovin->nom,
                    'numero_identification' => $bovin->numero_identification,
                    'sexe' => $bovin->sexe,
                    'date_naissance' => $bovin->date_naissance,
                    'age' => $bovin->age,
                    'race' => $bovin->race?->nom,
                    'parent' => $bovin->parent,

                ];
            });

            return response()->json([
                'success' => true,
                'data' => $data,
                'current_page' => $bovins->currentPage(),
                'last_page' => $bovins->lastPage(),
                'per_page' => $bovins->perPage(),
                'total' => $bovins->total(),
            ], 200);
        } catch (Exception $e) {
            Log::error('Erreur récupération bovins API: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des bovins.'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_identification' => 'required|string|max:255|unique:bovins,numero_identification',
            'nom' => 'nullable|string|max:255',
            'race' => 'nullable|string|max:255',
            'sexe' => 'required|in:Mâle,Femelle,male,femelle,M,F',
            'date_naissance' => 'required|date|before_or_equal:today',
            'ferme_id' => 'required|exists:fermes,id',
            'parent_id' => 'nullable|exists:bovins,id',
        ]);

        try {
            DB::beginTransaction();
            $user = $request->user();
            $ferme = Ferme::find($request->input('ferme_id'));

            if (!$ferme) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Ferme non trouvée.'], 404);
            }

            if (!$user->hasRole('technicien') && $ferme->user_id !== $user->id) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Vous n\'avez pas la permission.'], 403);
            }
            $race = DB::table('races')->where('nom', $request->input('race'))->first();
            if (!$race) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Race non trouvée.'], 404);
            }
            $sexe = strtolower($request->input('sexe'));
            $sexeFormatted = ($sexe === 'mâle' || $sexe === 'male' || $sexe === 'm') ? 'M' : 'F';
            $dateNaissance = Carbon::parse($request->input('date_naissance'));

            $bovin = Bovin::create([
                'ferme_id' => $request->input('ferme_id'),
                'parent_id' => $request->input('parent_id'),
                'nom' => $request->input('nom'),
                'numero_identification' => $request->input('numero_identification'),
                'race_id' => $race->id,
                'sexe' => $sexeFormatted,
                'date_naissance' => $dateNaissance,
                'age' => (int) $dateNaissance->diffInDays(Carbon::now()),
            ]);
            UserLog::create([
                'user_id' => $user->id,
                'action' => 'ajout_bovin',
            ]);
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Bovin créé avec succès.', 'data' => ['bovin' => $bovin]], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur création bovin API: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur lors de la création du bovin.'], 500);
        }
    }
}
