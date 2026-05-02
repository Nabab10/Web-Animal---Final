<?php

namespace App\Http\Controllers;
use App\Models\Race;
use App\Models\Bovin;
use App\Models\UserLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;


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
        $races = Race::all();
        return view('pages.bovins.show', compact('bovin', 'races'));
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
            'race_id' => 'required|exists:races,id',
            'date_naissance' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|in:0,1',
        ], [
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'nom.unique' => 'Ce bovin existe déjà dans cette ferme.',
            'parent_id.exists' => 'Le parent sélectionné est invalide.',
            'sexe.required' => 'Le sexe est requis.',
            'sexe.in' => 'Le sexe doit être M ou F.',
            'race_id.required' => 'La race est requise.',
            'race_id.exists' => 'La race sélectionnée est invalide.',
            'date_naissance.date' => 'La date de naissance est invalide.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L’image doit être au format jpg, jpeg, png ou webp.',
            'image.max' => 'L’image ne doit pas dépasser 2 Mo.',
            'remove_image.in' => 'La valeur de suppression d’image est invalide.',
        ]);

        /* =========================
        || SUPPRESSION IMAGE
        ========================= */
        if ($request->remove_image == 1) {

            if ($bovin->image && Storage::disk('public')->exists($bovin->image)) {
                Storage::disk('public')->delete($bovin->image);
            }

            $validated['image'] = null;
        }

        /* =========================
        || UPLOAD IMAGE
        ========================= */
        if ($request->hasFile('image')) {

            if ($bovin->image && Storage::disk('public')->exists($bovin->image)) {
                Storage::disk('public')->delete($bovin->image);
            }

            $path = $request->file('image')->store('bovins', 'public');
            $validated['image'] = $path;
        }

        $bovin->update($validated);

        UserLog::create([
            'user_id' => $user->id,
            'action' => 'modification_bovin',
            'created_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bovin mis à jour avec succès'
        ]);

    } catch (ValidationException $e) {

        return response()->json([
            'success' => false,
            'message' => collect($e->errors())->flatten()->first(),
            'errors' => $e->errors()
        ], 422);

    } catch (Exception $e) {

        Log::error('Erreur update bovin', [
            'user_id' => $request->user()?->id,
            'bovin_id' => $id,
            'message' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Une erreur est survenue lors de la mise à jour'
        ], 500);
    }
}

    public function download($id)
{
    $bovin = Bovin::with(['ferme.user', 'race', 'parent'])->findOrFail($id);

    $pdf = Pdf::loadView('pages.bovins.fiches', compact('bovin'));

    return $pdf->download('fiche-bovin-'.$bovin->nom.'.pdf');
}
}
