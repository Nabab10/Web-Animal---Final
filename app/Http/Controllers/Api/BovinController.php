<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bovin;
use App\Models\BovinImage;
use App\Models\Ferme;
use App\Models\UserLog;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BovinController extends Controller
{
    public function index(Request $request, $fermeId)
    {
        try {
            $user = $request->user();
            if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
                return response()->json([
                    'success' => false,
                    'message' => "Vous n'avez pas la permission de voir les bovins.",
                ], 403);
            }

            $ferme = Ferme::find($fermeId);
            if (!$ferme) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ferme non trouvee.',
                ], 404);
            }

            if (!$user->canAccessFerme($ferme)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez voir que les bovins de vos fermes autorisees.',
                ], 403);
            }

            $bovins = Bovin::where('ferme_id', $ferme->id)
                ->with(['parent', 'race', 'images'])
                ->orderByDesc('created_at')
                ->paginate($request->input('per_page', 10));

            $data = $bovins->getCollection()->transform(function ($bovin) {
                $urls = $bovin->images->map(fn($img) => asset('storage/' . $img->chemin))->values()->all();

                return [
                    'id' => $bovin->id,
                    'nom' => $bovin->nom,
                    'numero_identification' => $bovin->numero_identification,
                    'sexe' => $bovin->sexe,
                    'date_naissance' => $bovin->date_naissance,
                    'age' => $bovin->age,
                    'race' => $bovin->race?->nom,
                    'parent' => $bovin->parent,
                    'images' => $urls,
                    'image' => $urls[0] ?? null,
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
            Log::error('Erreur recuperation bovins API: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recuperation des bovins.',
            ], 500);
        }
    }

    public function store(Request $request)
    {

        $user = $request->user();
      ;
        if (!$user || !$user->can('bovins.create')) {
            return response()->json([
                'success' => false,
                'message' => "Vous n'avez pas la permission de creer un bovin.",
            ], 403);
        }

        $request->validate([
            'numero_identification' => 'required|string|max:255|unique:bovins,numero_identification',
            'nom' => 'nullable|string|max:255',
            'race' => 'nullable|string|max:255',
            'sexe' => 'required|in:Male,Femelle,Mâle,male,mâle,femelle,female,M,F',
            'date_naissance' => 'required|date|before_or_equal:today',
            'ferme_id' => 'required|exists:fermes,id',
            'parent_id' => 'nullable|exists:bovins,id',
            'images' => 'nullable|array|max:' . BovinImage::MAX_PAR_BOVIN,
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:' . BovinImage::MAX_TAILLE_KO,
        ], [
            'numero_identification.required' => "Le numero d'identification est obligatoire.",
            'numero_identification.string' => "Le numero d'identification doit etre une chaine de caracteres.",
            'numero_identification.max' => "Le numero d'identification ne doit pas depasser 255 caracteres.",
            'numero_identification.unique' => "Ce numero d'identification existe deja.",
            'nom.string' => 'Le nom doit etre une chaine de caracteres.',
            'nom.max' => 'Le nom ne doit pas depasser 255 caracteres.',
            'race.string' => 'La race doit etre une chaine de caracteres.',
            'race.max' => 'La race ne doit pas depasser 255 caracteres.',
            'sexe.required' => 'Le sexe est obligatoire.',
            'sexe.in' => 'Le sexe doit etre Male ou Femelle.',
            'date_naissance.required' => 'La date de naissance est obligatoire.',
            'date_naissance.date' => 'La date de naissance doit etre une date valide.',
            'date_naissance.before_or_equal' => 'La date de naissance ne peut pas etre dans le futur.',
            'ferme_id.required' => 'La ferme est obligatoire.',
            'ferme_id.exists' => 'La ferme selectionnee est invalide.',
            'parent_id.exists' => 'Le parent selectionne est invalide.',
            'images.array' => 'Les images doivent etre une liste.',
            'images.max' => 'Vous ne pouvez pas envoyer plus de ' . BovinImage::MAX_PAR_BOVIN . ' images.',
            'images.*.image' => 'Chaque fichier doit etre une image.',
            'images.*.mimes' => 'Chaque image doit etre au format JPG, JPEG, PNG ou WEBP.',
            'images.*.max' => 'Chaque image ne doit pas depasser 5 Mo.',
        ]);

        try {
            DB::beginTransaction();

            $ferme = Ferme::find($request->input('ferme_id'));
            if (!$ferme) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Ferme non trouvee.',
                ], 404);
            }

            if (!$user->canAccessFerme($ferme)) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => "Vous n'avez pas la permission d'ajouter un bovin dans ce troupeau.",
                ], 403);
            }

            $race = DB::table('races')->where('nom', $request->input('race'))->first();
            if (!$race) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Race non trouvee.',
                ], 404);
            }

            $sexe = strtolower($request->input('sexe'));
            $sexeFormatted = in_array($sexe, ['male', 'm', 'mâle'], true) ? 'M' : 'F';
            $dateNaissance = Carbon::parse($request->input('date_naissance'));

            $bovin = Bovin::create([
                'ferme_id' => $ferme->id,
                'parent_id' => $request->input('parent_id'),
                'nom' => $request->input('nom'),
                'numero_identification' => $request->input('numero_identification'),
                'race_id' => $race->id,
                'sexe' => $sexeFormatted,
                'date_naissance' => $dateNaissance,
                'age' => (int) $dateNaissance->diffInDays(Carbon::now()),
            ]);

            $uploadFiles = array_values(array_filter($request->file('images', []) ?: []));
            $order = 0;
            foreach ($uploadFiles as $file) {
                $path = $file->store('bovins', 'public');
                BovinImage::create([
                    'bovin_id' => $bovin->id,
                    'chemin' => $path,
                    'sort_order' => $order++,
                ]);
            }

            UserLog::create([
                'user_id' => $user->id,
                'action' => 'ajout_bovin',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Bovin cree avec succes.',
                'data' => ['bovin' => $bovin],
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur creation bovin API: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la creation du bovin.',
            ], 500);
        }
    }

    public function search(Request $request, $fermeId)
    {
        try {
            $user = $request->user();
            if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
                return response()->json([
                    'success' => false,
                    'message' => "Vous n'avez pas la permission de voir les bovins.",
                ], 403);
            }

            $ferme = Ferme::find($fermeId);
            if (!$ferme) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ferme non trouvee.',
                ], 404);
            }

            if (!$user->canAccessFerme($ferme)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez voir que les bovins de vos fermes autorisees.',
                ], 403);
            }

            $search = $request->input('search');

            $query = Bovin::where('ferme_id', $ferme->id)
                ->with(['parent', 'race', 'images']);

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nom', 'ILIKE', "%{$search}%")
                        ->orWhere('numero_identification', 'ILIKE', "%{$search}%")
                        ->orWhereHas('race', function ($raceQuery) use ($search) {
                            $raceQuery->where('nom', 'ILIKE', "%{$search}%");
                        });
                });
            }

            $bovins = $query
                ->orderByDesc('created_at')
                ->paginate($request->input('per_page', 10));

            $data = $bovins->getCollection()->transform(function ($bovin) {
                $urls = $bovin->images->map(fn($img) => asset('storage/' . $img->chemin))->values()->all();

                return [
                    'id' => $bovin->id,
                    'nom' => $bovin->nom,
                    'numero_identification' => $bovin->numero_identification,
                    'sexe' => $bovin->sexe,
                    'date_naissance' => $bovin->date_naissance,
                    'age' => $bovin->age,
                    'race' => $bovin->race?->nom,
                    'parent' => $bovin->parent,
                    'images' => $urls,
                    'image' => $urls[0] ?? null,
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
            Log::error('Erreur recherche bovins API: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche des bovins.',
            ], 500);
        }
    }
}
