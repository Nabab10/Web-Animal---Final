<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\Bovin;
use Illuminate\Http\Request;
use App\Models\UserLog;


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
    $bovin = Bovin::findOrFail($id);

    $user = $request->user();

    // Vérification permission
    // if (!$user || (!$user->can('bovins.edit') && !$user->can('bovins.edit-own'))) {
    //     abort(403, 'Vous n\'avez pas la permission de modifier ce bovin.');
    // }

    // // Vérifier "own"
    // if ($user->can('bovins.edit-own') && !$user->can('bovins.edit')) {
    //     if ((int) ($bovin->ferme?->user_id) !== (int) $user->id) {
    //         abort(403, 'Vous ne pouvez modifier que vos bovins.');
    //     }
    // }

    // Validation
    $data = $request->validate([
        'nom' => [
            'nullable',
            'string',
            'max:255',
            Rule::unique('bovins')
                ->where(function ($query) use ($bovin) {
                    return $query->where('ferme_id', $bovin->ferme_id);
                })
                ->ignore($bovin->id),
        ],
        'parent_id' => 'nullable|exists:bovins,id',
        'sexe' => 'required|in:M,F',
        'race' => 'required|string|max:255',
        'age' => 'required|integer|min:0',
        'numero_identification' => 'required|string|max:20|unique:bovins,numero_identification,' . $bovin->id,
        'date_naissance' => 'nullable|date',
    ], [
        'nom.unique' => 'Ce bovin existe déjà dans cette ferme.',
    ]);

    // Log modification bovin
    UserLog::create([
        'user_id' => $user->id,
        'action' => 'modification_bovin',
    ]);

    $bovin->update($data);

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Bovin mis à jour avec succès'
        ]);
    }

    return redirect()->back()->with('success', 'Bovin mis à jour avec succès.');
}
}
