<?php

namespace App\Http\Controllers;

use App\Models\Bovin;
use App\Models\Sanitaire;
use Illuminate\Http\Request;

class SanitaireController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
            abort(403, "Vous n'avez pas la permission de voir les bovins.");
        }

        $search = trim($request->input('search'));
        if (strlen($search) < 2) {
            $search = null;
        }

        $query = Bovin::withCount(['sanitaires', 'vaccinations', 'traitements'])
            ->with('ferme')
            ->accessibleBy($user)
            ->orderByDesc('created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(numero_identification) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(sexe) LIKE ?', ['%' . strtolower($search) . '%']);
            });
        }

        $bovins = $query->paginate(10)->appends($request->only('search'));

        if ($request->ajax()) {
            return response()->json([
                'datapart' => view('pages.sanitaires.datapart', compact('bovins'))->render(),
                'pagination' => $bovins->links('pagination.custom')->render(),
            ]);
        }

        return view('pages.sanitaires.index', compact('bovins'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user || (!$user->can('bovins.update') && !$user->can('bovins.update-own'))) {
            abort(403, "Vous n'avez pas la permission de modifier un bovin.");
        }

        $request->validate([
            'bovin_id' => 'required|exists:bovins,id',
            'maladie' => 'required|string|max:255',
        ]);

        $bovin = Bovin::with('ferme')->findOrFail($request->bovin_id);
        if (!$user->canAccessBovin($bovin)) {
            abort(403, 'Vous ne pouvez modifier que les bovins de vos fermes autorisees.');
        }

        Sanitaire::create([
            'bovin_id' => $request->bovin_id,
            'maladie' => $request->maladie,
        ]);

        return redirect()
            ->route('pages.sanitaires.index')
            ->with('alert', [
                'type' => 'success',
                'message' => 'Maladie declaree avec succes',
            ]);
    }

    public function maladies(Request $request, $id)
    {
        $user = $request->user();
        if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
            abort(403, "Vous n'avez pas la permission de voir les bovins.");
        }

        $bovin = Bovin::with('ferme')->findOrFail($id);
        if (!$user->canAccessBovin($bovin)) {
            abort(403, 'Vous ne pouvez voir que les bovins de vos fermes autorisees.');
        }

        $maladies = $bovin->sanitaires()->orderBy('created_at', 'desc')->paginate(5);

        return view('pages.sanitaires.maladies', compact('bovin', 'maladies'));
    }

    public function vaccinations(Request $request, $id)
    {
        $user = $request->user();
        if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
            abort(403, "Vous n'avez pas la permission de voir les bovins.");
        }

        $bovin = Bovin::with('ferme')->findOrFail($id);
        if (!$user->canAccessBovin($bovin)) {
            abort(403, 'Vous ne pouvez voir que les bovins de vos fermes autorisees.');
        }

        $vaccinations = $bovin->vaccinations()
            ->orderBy('date_vaccination', 'desc')
            ->paginate(5);

        return view('pages.sanitaires.vaccinations', compact('bovin', 'vaccinations'));
    }

    public function traitements(Request $request, $id)
    {
        $user = $request->user();
        if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
            abort(403, "Vous n'avez pas la permission de voir les bovins.");
        }

        $bovin = Bovin::with('ferme')->findOrFail($id);
        if (!$user->canAccessBovin($bovin)) {
            abort(403, 'Vous ne pouvez voir que les bovins de vos fermes autorisees.');
        }

        $traitements = $bovin->traitements()
            ->orderBy('date_traitement', 'desc')
            ->paginate(5);

        return view('pages.sanitaires.traitements', compact('bovin', 'traitements'));
    }
}
