<?php

namespace App\Http\Controllers;
use App\Models\BovinImage;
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
        $bovin->load(['ferme.user', 'race', 'provenance', 'morphologie', 'parent', 'images']);

        if (!$user->canAccessBovin($bovin)) {
            abort(403, 'Vous ne pouvez voir que les bovins de vos fermes autorisees.');
        }
        $races = Race::all();
        return view('pages.bovins.show', compact('bovin', 'races'));
    }
    public function details(Request $request, $id)
    {
        $bovin = Bovin::with(['sanitaires', 'vaccinations', 'traitements'])->findOrFail($id);
        $user = $request->user();
        if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
            abort(403, 'Vous n\'avez pas la permission de voir les bovins.');
        }
        if (!$user->canAccessBovin($bovin)) {
            abort(403, 'Vous ne pouvez voir que les bovins de vos fermes autorisees.');
        }
        return view('pages.bovins.details', compact('bovin'));
    }


   public function update(Request $request, $id)
{
    try {
        $bovin = Bovin::findOrFail($id);
        $user = $request->user();

        if (!$user || (!$user->can('bovins.update') && !$user->can('bovins.update-own'))) {
            return response()->json([
                'success' => false,
                'message' => "Vous n'avez pas la permission de modifier ce bovin.",
            ], 403);
        }
        if (!$user->canAccessBovin($bovin)) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez modifier que les bovins de vos fermes autorisees.',
            ], 403);
        }

        $maxImages = BovinImage::MAX_PAR_BOVIN;
        $maxKo = BovinImage::MAX_TAILLE_KO;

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
            'images' => 'nullable|array|max:' . $maxImages,
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:' . $maxKo,
            'remove_image_ids' => 'nullable|array',
            'remove_image_ids.*' => 'integer|exists:bovin_images,id',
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
            'images.array' => 'Les images doivent être transmises sous forme de liste.',
            'images.max' => 'Vous ne pouvez pas envoyer plus de ' . $maxImages . ' fichiers à la fois.',
            'images.*.image' => 'Chaque fichier doit être une image.',
            'images.*.mimes' => 'Les images doivent être au format jpg, jpeg, png ou webp.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 5 Mo.',
            'remove_image_ids.*.exists' => 'Une image à supprimer est invalide.',
        ]);

        $removeIds = collect($request->input('remove_image_ids', []))
            ->filter(fn($id) => $id !== null && $id !== '')
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values();

        if ($removeIds->isNotEmpty()) {
            $foreign = BovinImage::whereIn('id', $removeIds)
                ->where('bovin_id', '!=', $bovin->id)
                ->exists();
            if ($foreign) {
                throw ValidationException::withMessages([
                    'remove_image_ids' => ['Certaines images ne correspondent pas à ce bovin.'],
                ]);
            }
        }

        $uploadFiles = array_values(array_filter($request->file('images', []) ?: []));
        $currentCount = $bovin->images()->count();
        $afterRemove = max(0, $currentCount - $removeIds->count());
        if ($afterRemove + count($uploadFiles) > $maxImages) {
            throw ValidationException::withMessages([
                'images' => ['Un bovin ne peut avoir que ' . $maxImages . ' images au maximum (5 Mo chacune).'],
            ]);
        }

        foreach ($removeIds as $imgId) {
            $img = BovinImage::where('bovin_id', $bovin->id)->where('id', $imgId)->first();
            if (!$img) {
                continue;
            }
            if ($img->chemin && Storage::disk('public')->exists($img->chemin)) {
                Storage::disk('public')->delete($img->chemin);
            }
            $img->delete();
        }

        $nextOrder = (int) $bovin->images()->max('sort_order');
        foreach ($uploadFiles as $file) {
            $path = $file->store('bovins', 'public');
            $nextOrder++;
            BovinImage::create([
                'bovin_id' => $bovin->id,
                'chemin' => $path,
                'sort_order' => $nextOrder,
            ]);
        }

        unset($validated['images'], $validated['remove_image_ids']);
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

    public function download(Request $request, $id)
{
    $bovin = Bovin::with(['ferme.user', 'race', 'provenance', 'morphologie', 'parent', 'images'])->findOrFail($id);
    $user = $request->user();
    if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
        abort(403, 'Vous n\'avez pas la permission de voir les bovins.');
    }
    if (!$user->canAccessBovin($bovin)) {
        abort(403, 'Vous ne pouvez voir que les bovins de vos fermes autorisees.');
    }

    $pdf = Pdf::loadView('pages.bovins.fiches', compact('bovin'));

    return $pdf->download('fiche-bovin-'.$bovin->nom.'.pdf');
}
}
