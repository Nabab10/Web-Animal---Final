<?php

namespace App\Http\Controllers;

use App\Models\Ferme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index(Request $request)
{
    $user = $request->user();

    // Vérifier les permissions
    if (!$user || (!$user->can('fermes.view') && !$user->can('fermes.view-own'))) {
        abort(403, 'Vous n\'avez pas la permission de voir les fermes.');
    }

    $query = Ferme::with('user')->withCount('boeufs')->orderByDesc('created_at');

    // Fermier : uniquement ses propres fermes
    if ($user->can('fermes.view-own') && !$user->can('fermes.view')) {
        $query->where('user_id', $user->id);
    }

    if ($search = $request->input('search')) {
        $query->where(function ($q) use ($search) {
            $q->where('nom', 'like', "%{$search}%")
              ->orWhere('ville', 'like', "%{$search}%")
              ->orWhere('commune', 'like', "%{$search}%")
              ->orWhere('departement', 'like', "%{$search}%");
        });
    }

    $fermes = $query->paginate(10)->withQueryString();

    if ($request->ajax()) {
        return response()->json([
            'datapart' => view('pages.home.datapart', compact('fermes'))->render(),
            'pagination' => $fermes->hasPages() ? view('pagination.custom', ['paginator' => $fermes])->render() : ''
        ]);
    }

    return view('pages.home.index', compact('fermes'));
}

}
