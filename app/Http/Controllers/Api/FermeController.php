<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ferme;
use App\Models\UserLog;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FermeController extends Controller
{
    public function store(Request $request)
    {
       
        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'nom' => 'required|string|max:255',
            'commune' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'departement' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'gestionnaire_id' => 'nullable|exists:users,id',
        ]);
        try {
            DB::beginTransaction();
            $imagePath = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $imagePath = $file->store('fermes', 'public');
            }
            $ferme = Ferme::create([
                'nom' => $request->input('nom'),
                'commune' => $request->input('commune'),
                'ville' => $request->input('ville'),
                'departement' => $request->input('departement'),
                'latitude' => (float) $request->input('latitude'),
                'longitude' => (float) $request->input('longitude'),
                'image' => $imagePath,
                'user_id' => $request->user()->id,
                'gestionnaire_id' => $request->input('gestionnaire_id'),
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

            $query = Ferme::query()
                ->withCount('bovins')
                ->with([
                    'bovins:id,ferme_id,sexe,race_id',
                    'bovins.race:id,nom',
                ])
                ->orderByDesc('created_at');

            if ($canViewAll) {
                $query->with(['user:id,nom,prenom,email,telephone', 'gestionnaire:id,nom,prenom,email,telephone']);
            } else {
              
                $query->where(function($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('gestionnaire_id', $user->id);
                });
                $query->with(['user:id,nom,prenom,email,telephone', 'gestionnaire:id,nom,prenom,email,telephone']);
            }
            $fermes = $query->get()->map(function ($ferme) {

                $bovins = $ferme->bovins;

                $male = $bovins->where('sexe', 'M')->count();
                $femelle = $bovins->where('sexe', 'F')->count();
                $parRace = $bovins
                    ->groupBy(fn($bovin) => optional($bovin->race)->nom ?? 'Non renseignée')
                    ->map(fn($items) => $items->count());
                $data = $ferme->toArray();
                $data['stats'] = [
                    'total' => $ferme->bovins_count,
                    'male' => $male,
                    'femelle' => $femelle,
                    'par_race' => $parRace,
                ];
                unset($data['bovins']);

                return $data;
            });
            return response()->json([
                'success' => true,
                'data' => $fermes,
                'count' => $fermes->count(),
            ], 200);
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
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'nom' => 'required|string|max:255',
            'commune' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'departement' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'gestionnaire_id' => 'nullable|exists:users,id',
        ], [
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',

            'commune.string' => 'La commune doit être une chaîne de caractères.',
            'commune.max' => 'La commune ne doit pas dépasser 255 caractères.',

            'ville.string' => 'La ville doit être une chaîne de caractères.',
            'ville.max' => 'La ville ne doit pas dépasser 255 caractères.',

            'departement.string' => 'Le département doit être une chaîne de caractères.',
            'departement.max' => 'Le département ne doit pas dépasser 255 caractères.',

            'latitude.numeric' => 'La latitude doit être un nombre.',
            'latitude.between' => 'La latitude doit être comprise entre -90 et 90.',

            'longitude.numeric' => 'La longitude doit être un nombre.',
            'longitude.between' => 'La longitude doit être comprise entre -180 et 180.',

            'image.image' => 'Le fichier doit être une image valide.',
            'image.mimes' => 'L’image doit être au format JPG, JPEG ou PNG.',
            'image.max' => 'L’image ne doit pas dépasser 5 Mo.',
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
            $ferme->fill($request->only(['nom', 'commune', 'ville', 'departement', 'gestionnaire_id']));
            if ($request->has('latitude') && $request->has('longitude')) {
                $ferme->latitude = (float) $request->input('latitude');
                $ferme->longitude = (float) $request->input('longitude');
            }
            if ($request->hasFile('image')) {
                if ($ferme->image && Storage::disk('public')->exists($ferme->image)) {
                    Storage::disk('public')->delete($ferme->image);
                }
                $file = $request->file('image');
                $path = $file->store('fermes', 'public');
                $ferme->image = $path;
            }
            if ($request->boolean('remove_image')) {
                Log::info("bool");
                if ($ferme->image && Storage::disk('public')->exists($ferme->image)) {
                    Storage::disk('public')->delete($ferme->image);
                }
                $ferme->image = null;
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
        } catch (ValidationException $e) {
            Log::error('Erreur validation modification ferme API', [
                'user_id' => optional($request->user())->id,
                'ferme_id' => $id,
                'errors' => $e->errors(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation.',
                'errors' => $e->errors()
            ], 422);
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
