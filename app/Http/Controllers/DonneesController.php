<?php

namespace App\Http\Controllers;

use App\Models\Ferme;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Bovin;
use App\Models\Fertilite;
use Carbon\Carbon;
use App\Services\WeatherService;
use Illuminate\Support\Facades\Http;


class DonneesController extends Controller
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

    $fermes = $query->get()->sortByDesc('created_at')->values();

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

       return view('pages.donnees.index', ['fermes' => $paginatedFermes]);
    }

     public function show(Request $request, int $id, WeatherService $weatherService)
    {
        $user = $request->user();
        if (!$user || (!$user->can('fermes.view') && !$user->can('fermes.view-own'))) {
            abort(403, "Vous n'avez pas la permission de voir les fermes.");
        }

        $ferme = Ferme::findOrFail($id);
        if (!$user->canAccessFerme($ferme)) {
            abort(403, 'Vous ne pouvez acceder qu\'aux fermes qui vous sont autorisees.');
        }

        $weather = $weatherService->getCurrentWeather(
            $ferme->latitude,
            $ferme->longitude
        );

        // 🔹 Reverse geocoding pour obtenir le nom du lieu
    $response = Http::get('http://api.openweathermap.org/geo/1.0/reverse', [
        'lat'   => $ferme->latitude,
        'lon'   => $ferme->longitude,
        'limit' => 1,
        'appid' => config('services.openweather.key'),
    ]);

    $geoData = $response->json();
    $lieu = $geoData[0]['name'] ?? 'Lieu inconnu'; // fallback si la requête échoue

    // Passer $lieu à la vue
    return view('pages.donnees.show', compact('ferme', 'weather', 'lieu'));
    }
}
