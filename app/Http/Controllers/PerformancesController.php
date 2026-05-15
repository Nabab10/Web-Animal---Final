<?php

namespace App\Http\Controllers;

use App\Models\Ferme;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Bovin;
use App\Models\Fertilite;
use Carbon\Carbon;

class PerformancesController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user || (!$user->can('fermes.view') && !$user->can('fermes.view-own'))) {
            abort(403, "Vous n'avez pas la permission de voir les performances.");
        }

        $search = trim($request->input('search'));
        if (strlen($search) < 2) {
            $search = null;
        }

        $query = Ferme::with('user')
            ->withCount('bovins')
            ->accessibleBy($user)
            ->orderByDesc('created_at');

        // Recherche
        if ($search) {
        $query->where(function($q) use ($search) {
            $q->whereRaw('LOWER(nom) LIKE ?', ['%' . strtolower($search) . '%'])
              ->orWhereRaw('LOWER(ville) LIKE ?', ['%' . strtolower($search) . '%'])
              ->orWhereRaw('LOWER(commune) LIKE ?', ['%' . strtolower($search) . '%'])
              ->orWhereRaw('LOWER(departement) LIKE ?', ['%' . strtolower($search) . '%']);
        });
    }

    $fermes = $query->orderBy('created_at', 'asc')->get();



        // Pagination manuelle (identique à HomeController)
         $perPage = 10;
    $page = LengthAwarePaginator::resolveCurrentPage();
    $paginatedFermes = new LengthAwarePaginator(
        $fermes->slice(($page - 1) * $perPage, $perPage),
        $fermes->count(),
        $perPage,
        $page,
        ['path' => $request->url(), 'query' => $request->query()]
    );

    if ($request->ajax()) {
        return response()->json([
            'datapart'   => view('pages.performances.datapart', ['fermes' => $paginatedFermes])->render(),
            'pagination' => $paginatedFermes->links('pagination.custom')->render(),
        ]);
    }

       return view('pages.performances.index', ['fermes' => $paginatedFermes]);
    }

    public function showBovins(Request $request, Ferme $ferme)
{
    $user = $request->user();
    if (!$user || (!$user->can('fermes.view') && !$user->can('fermes.view-own'))) {
        abort(403, "Vous n'avez pas la permission de voir les performances.");
    }
    if (!$user->canAccessFerme($ferme)) {
        abort(403, 'Vous ne pouvez acceder qu\'aux fermes qui vous sont autorisees.');
    }

    $search = trim($request->input('search'));
    if (strlen($search) < 2) {
        $search = null;
    }

    $query = $ferme->bovins()->with('ferme.user');

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->whereRaw('LOWER(nom) LIKE ?', ['%' . strtolower($search) . '%'])
              ->orWhereRaw('LOWER(numero_identification) LIKE ?', ['%' . strtolower($search) . '%']);
        });
    }

    $bovins = $query->paginate(10)->withQueryString();

    // ✅ AJAX
    if ($request->ajax()) {
        return response()->json([
            'datapart' => view(
                'pages.performances.databovin',
                compact('bovins', 'ferme')
            )->render(),
            'pagination' => $bovins->links('pagination.custom')->render(),

        ]);
    }

    // ✅ Chargement normal
    return view('pages.performances.bovin', compact('ferme', 'bovins'));
}


public function showPerformances(Request $request, Bovin $bovin)
{
    $user = $request->user();
    if (!$user || (!$user->can('bovins.view') && !$user->can('bovins.view-own'))) {
        abort(403, "Vous n'avez pas la permission de voir les bovins.");
    }
    if (!$user->canAccessBovin($bovin)) {
        abort(403, 'Vous ne pouvez acceder qu\'aux bovins de vos fermes autorisees.');
    }

    $bovin->load([
        'ferme.user',
        'poids_animals',
        'etat_corporels',
        'production_laits',
        'reproductions',
        'gestations',
        'velages'
    ]);

    // Calcul des intervalles de fertilité à la volée
    $velages = $bovin->velages->sortBy('date_velage')->values();
    $fertilites = [];

    for ($i = 0; $i < $velages->count() - 1; $i++) {
        $date_debut = $velages[$i]->date_velage;
        $date_fin = $velages[$i+1]->date_velage;
        $intervalle = Carbon::parse($date_debut)->diffInDays(Carbon::parse($date_fin));

        $fertilites[] = [
            'intervention' => 'Vêlage',
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
            'intervalle' => $intervalle,
        ];
    }

    // On renvoie $bovin pour correspondre à la vue
    return view('pages.performances.details', compact('bovin', 'fertilites'));
}





}
