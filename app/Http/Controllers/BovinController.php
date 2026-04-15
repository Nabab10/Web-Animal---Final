<?php

namespace App\Http\Controllers;

use App\Models\Bovin;
use App\Models\UserLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;


class BovinController extends Controller
{
    public function show(Request $request, bovin $bovin)
    {
        $user = $request->user();
        if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
            abort(403, 'Vous n\'avez pas la permission de voir les bovins.');
        }
        $bovin->load(['ferme.user']);

        if ($user->can('bovins.view-own') && !$user->can('bovins.view')) {
            if ((int) ($bovin->ferme?->user_id) !== (int) $user->id) {
                abort(403, 'Vous ne pouvez voir que les bovins de vos fermes.');
            }
        }
        return view('pages.bovins.show', compact('bovin'));
    }
    public function details($id)
    {
        $bovin = bovin::with(['sanitaires', 'vaccinations', 'traitements'])->findOrFail($id);
        return view('pages.bovins.details', compact('bovin'));
    }


    public function update(Request $request, $id)
    {
        try {
            $bovin = Bovin::findOrFail($id);
            $user = $request->user();

            $validated = $request->validate([
                'nom' => [
                    'nullable',
                    'string',
                    'max:255',
                    Rule::unique('bovins')
                        ->where(fn($query) => $query->where('ferme_id', $bovin->ferme_id))
                        ->ignore($bovin->id),
                ],
                'parent_id' => 'nullable|exists:bovins,id',
                'sexe' => 'required|in:M,F',
                'race' => 'required|string|max:255',
                'age' => 'required|integer|min:0',
                'numero_identification' => 'required|string|max:20|unique:bovins,numero_identification,' . $bovin->id,
                'date_naissance' => 'nullable|date',
            ], [
                'nom.string' => 'Le nom doit être une chaîne de caractères.',
                'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
                'nom.unique' => 'Ce bovin existe déjà dans cette ferme.',

                'parent_id.exists' => 'Le parent sélectionné est invalide.',

                'sexe.required' => 'Le sexe est requis.',
                'sexe.in' => 'Le sexe doit être M ou F.',

                'race.required' => 'La race est requise.',
                'race.string' => 'La race doit être une chaîne de caractères.',
                'race.max' => 'La race ne doit pas dépasser 255 caractères.',

                'age.required' => "L'âge est requis.",
                'age.integer' => "L'âge doit être un nombre.",
                'age.min' => "L'âge ne peut pas être négatif.",

                'numero_identification.required' => "Le numéro d'identification est requis.",
                'numero_identification.string' => 'Le numéro doit être une chaîne.',
                'numero_identification.max' => 'Le numéro ne doit pas dépasser 20 caractères.',
                'numero_identification.unique' => "Ce numéro d'identification est déjà utilisé.",

                'date_naissance.date' => 'La date de naissance est invalide.',
            ]);

            $bovin->update($validated);

            UserLog::create([
                'user_id' => $user->id,
                'action' => 'modification_bovin',
                'created_at' => now()
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Bovin mis à jour avec succès'
                ]);
            }

            return redirect()->back()->with('success', 'Bovin mis à jour avec succès.');
        } catch (ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => collect($e->errors())
                        ->flatten()
                        ->first(),
                    'errors' => $e->errors()
                ], 422);
            }

            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (Exception $e) {

            Log::error('Erreur update bovin', [
                'user_id' => $request->user()?->id,
                'bovin_id' => $id,
                'message' => $e->getMessage(),
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la mise à jour'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Une erreur est survenue.');
        }
    }
}
