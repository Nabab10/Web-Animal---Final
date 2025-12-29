<?php

namespace App\Http\Controllers;

use App\Models\Ferme;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user || (!$user->can('fermes.view') && !$user->can('fermes.view-own'))) {
            abort(403, "Vous n'avez pas la permission de voir les fermes.");
        }

        $search = trim($request->input('search'));
        if (strlen($search) < 2) {
            $search = null; // on ne filtre pas si moins de 2 caractères
        }

        $query = Ferme::with('user')->withCount('bovins')->orderByDesc('created_at');

        if ($user->can('fermes.view-own') && !$user->can('fermes.view')) {
            $query->where('user_id', $user->id);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%".strtolower($search)."%"])
                  ->orWhereRaw('LOWER(ville) LIKE ?', ["%".strtolower($search)."%"])
                  ->orWhereRaw('LOWER(commune) LIKE ?', ["%".strtolower($search)."%"])
                  ->orWhereRaw('LOWER(departement) LIKE ?', ["%".strtolower($search)."%"]);
            });
        }

        $fermes = $query->get();

        // Tri et pagination manuelle
        $fermes = $fermes->sortByDesc('created_at')->values();
        $perPage = 10;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $paginatedFermes = new LengthAwarePaginator(
            $fermes->slice(($page - 1) * $perPage, $perPage),
            $fermes->count(),
            $perPage,
            $page,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        if ($request->ajax()) {
            return response()->json([
                'datapart'   => view('pages.home.datapart', ['fermes' => $paginatedFermes])->render(),
                'pagination' => $paginatedFermes->links('pagination.custom')->render(),
            ]);
        }

        return view('pages.home.index', ['fermes' => $paginatedFermes]);
    }
}
