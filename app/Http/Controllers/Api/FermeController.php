<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ferme;
use App\Models\UserLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FermeController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->can("fermes.create")) {
            return response()->json(
                [
                    "success" => false,
                    "message" =>
                        "Vous n'avez pas la permission de creer une ferme.",
                ],
                403,
            );
        }
        $request->validate([
            "image" => "nullable|image|mimes:jpg,jpeg,png|max:5120",
            "nom" => "required|string|max:255",
            "commune" => "required|string|max:255",
            "ville" => "required|string|max:255",
            "departement" => "required|string|max:255",
            "latitude" => "required|numeric|between:-90,90",
            "longitude" => "required|numeric|between:-180,180",
            "gestionnaire_id" => "nullable|exists:users,id",
        ]);

        try {
            DB::beginTransaction();

            $imagePath = null;
            if ($request->hasFile("image")) {
                $imagePath = $request->file("image")->store("fermes", "public");
            }

            $ferme = Ferme::create([
                "nom" => $request->input("nom"),
                "commune" => $request->input("commune"),
                "ville" => $request->input("ville"),
                "departement" => $request->input("departement"),
                "latitude" => (float) $request->input("latitude"),
                "longitude" => (float) $request->input("longitude"),
                "image" => $imagePath,
                "user_id" => $user->id,
                "gestionnaire_id" => $request->input("gestionnaire_id"),
                "numero_identification" => $this->generateNumeroIdentification(),
            ]);

            UserLog::create([
                "user_id" => $user->id,
                "action" => "ajout_ferme: " . $ferme->nom,
            ]);

            DB::commit();

            return response()->json(
                [
                    "success" => true,
                    "message" => "Ferme creee avec succes.",
                    "data" => $ferme,
                ],
                201,
            );
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Erreur creation ferme API: " . $e->getMessage());

            return response()->json(
                [
                    "success" => false,
                    "message" => "Erreur lors de la creation.",
                ],
                500,
            );
        }
    }

    public function index(Request $request)
    {
        try {
            $user = $request->user();
            Log::info('DEBUG USER AUTH', [
                'user_id' => $user?->id,
                'roles' => $user?->getRoleNames(),
                'permissions' => $user?->getAllPermissions()->pluck('name'),
            ]);
            Log::info('PERMISSION CHECK FINAL', [
    'can_view' => $user->can('fermes.view'),
    'can_view_own' => $user->can('fermes.view-own'),
    'has_direct' => $user->hasPermissionTo('fermes.view-own'),
]);
            
            if (!$user || !$user->canAny(["fermes.view", "fermes.view-own"])) {
                return response()->json(
                    [
                        "success" => false,
                        "message" =>
                            "Vous n'avez pas la permission de voir les troupeaux.",
                    ],
                    403,
                );
            }
            $query = Ferme::query()
                ->accessibleBy($user)
                ->withCount("bovins")
                ->with([
                    "user:id,nom,prenom,email,telephone",
                    "gestionnaire:id,nom,prenom,email,telephone",
                    "techniciens:id,nom,prenom,email,telephone",
                    "bovins:id,ferme_id,sexe,race_id",
                    "bovins.race:id,nom",
                ])
                ->orderByDesc("created_at");

            $fermes = $query->get()->map(function ($ferme) {
                $bovins = $ferme->bovins;

                $male = $bovins->where("sexe", "M")->count();
                $femelle = $bovins->where("sexe", "F")->count();
                $parRace = $bovins
                    ->groupBy(
                        fn($bovin) => optional($bovin->race)->nom ??
                            "Non renseignee",
                    )
                    ->map(fn($items) => $items->count());

                $data = $ferme->toArray();
                $data["stats"] = [
                    "total" => $ferme->bovins_count,
                    "male" => $male,
                    "femelle" => $femelle,
                    "par_race" => $parRace,
                ];
                unset($data["bovins"]);

                return $data;
            });

            return response()->json(
                [
                    "success" => true,
                    "data" => $fermes,
                    "count" => $fermes->count(),
                ],
                200,
            );
        } catch (Exception $e) {
            Log::error("Erreur recuperation fermes API: " . $e->getMessage(), [
                "user_id" => optional($request->user())->id,
                "trace" => $e->getTraceAsString(),
            ]);

            return response()->json(
                [
                    "success" => false,
                    "message" => "Erreur lors de la recuperation des fermes.",
                ],
                500,
            );
        }
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        if (
            !$user ||
            (!$user->can("fermes.update") && !$user->can("fermes.update-own"))
        ) {
            return response()->json(
                [
                    "success" => false,
                    "message" =>
                        "Vous n'avez pas la permission de modifier cette ferme.",
                ],
                403,
            );
        }

        $request->validate(
            [
                "image" => "nullable|image|mimes:jpg,jpeg,png|max:5120",
                "nom" => "required|string|max:255",
                "commune" => "required|string|max:255",
                "ville" => "required|string|max:255",
                "departement" => "required|string|max:255",
                "latitude" => "required|numeric|between:-90,90",
                "longitude" => "required|numeric|between:-180,180",
                "gestionnaire_id" => "nullable|exists:users,id",
            ],
            [
                "nom.string" => "Le nom doit etre une chaine de caracteres.",
                "nom.max" => "Le nom ne doit pas depasser 255 caracteres.",
                "commune.string" =>
                    "La commune doit etre une chaine de caracteres.",
                "commune.max" =>
                    "La commune ne doit pas depasser 255 caracteres.",
                "ville.string" =>
                    "La ville doit etre une chaine de caracteres.",
                "ville.max" => "La ville ne doit pas depasser 255 caracteres.",
                "departement.string" =>
                    "Le departement doit etre une chaine de caracteres.",
                "departement.max" =>
                    "Le departement ne doit pas depasser 255 caracteres.",
                "latitude.numeric" => "La latitude doit etre un nombre.",
                "latitude.between" =>
                    "La latitude doit etre comprise entre -90 et 90.",
                "longitude.numeric" => "La longitude doit etre un nombre.",
                "longitude.between" =>
                    "La longitude doit etre comprise entre -180 et 180.",
                "image.image" => "Le fichier doit etre une image valide.",
                "image.mimes" =>
                    "L'image doit etre au format JPG, JPEG ou PNG.",
                "image.max" => "L'image ne doit pas depasser 5 Mo.",
            ],
        );

        try {
            DB::beginTransaction();

            $ferme = Ferme::find($id);
            if (!$ferme) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Ferme non trouvee.",
                    ],
                    404,
                );
            }

            if (!$user->canAccessFerme($ferme)) {
                return response()->json(
                    [
                        "success" => false,
                        "message" =>
                            "Vous ne pouvez modifier que les fermes qui vous sont autorisees.",
                    ],
                    403,
                );
            }

            $ferme->fill(
                $request->only([
                    "nom",
                    "commune",
                    "ville",
                    "departement",
                    "gestionnaire_id",
                ]),
            );

            if ($request->has("latitude") && $request->has("longitude")) {
                $ferme->latitude = (float) $request->input("latitude");
                $ferme->longitude = (float) $request->input("longitude");
            }

            if ($request->hasFile("image")) {
                if (
                    $ferme->image &&
                    Storage::disk("public")->exists($ferme->image)
                ) {
                    Storage::disk("public")->delete($ferme->image);
                }

                $ferme->image = $request
                    ->file("image")
                    ->store("fermes", "public");
            }

            if ($request->boolean("remove_image")) {
                if (
                    $ferme->image &&
                    Storage::disk("public")->exists($ferme->image)
                ) {
                    Storage::disk("public")->delete($ferme->image);
                }

                $ferme->image = null;
            }

            $ferme->save();

            UserLog::create([
                "user_id" => $user->id,
                "action" => "modification_ferme",
            ]);

            DB::commit();

            return response()->json(
                [
                    "success" => true,
                    "message" => "Ferme mise a jour avec succes.",
                    "data" => $ferme,
                ],
                200,
            );
        } catch (ValidationException $e) {
            Log::error("Erreur validation modification ferme API", [
                "user_id" => optional($request->user())->id,
                "ferme_id" => $id,
                "errors" => $e->errors(),
            ]);

            return response()->json(
                [
                    "success" => false,
                    "message" => "Erreur de validation.",
                    "errors" => $e->errors(),
                ],
                422,
            );
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Erreur modification ferme API: " . $e->getMessage(), [
                "user_id" => optional($request->user())->id,
                "ferme_id" => $id,
                "trace" => $e->getTraceAsString(),
            ]);

            return response()->json(
                [
                    "success" => false,
                    "message" => "Erreur lors de la mise a jour.",
                ],
                500,
            );
        }
    }

    private function generateNumeroIdentification(): string
    {
        do {
            $value = Str::upper(Str::random(20));
        } while (
            Ferme::query()->where("numero_identification", $value)->exists()
        );

        return $value;
    }
}
