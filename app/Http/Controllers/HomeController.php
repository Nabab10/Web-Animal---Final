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

        // ===== RÔLES =====
        $userRole  = null;
        $userRoles = [];

        if ($user && method_exists($user, 'getRoleNames')) {
            $roleNames = $user->getRoleNames();
            $userRole  = $roleNames->first();
            $userRoles = $roleNames->values()->all();
        }

        Log::info('Accès Home', [
            'user_id' => $user?->id,
            'email'   => $user?->email,
            'role'    => $userRole,
            'roles'   => $userRoles,
        ]);

        // ===== RECHERCHE =====
        $search = $request->input('search');

        // ===== REQUÊTE =====
        $query = Ferme::with('user')
            ->withCount('boeufs')
            ->when($search, function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%");
            })
            ->orderByDesc('created_at');

        // ===== SI FERMER → SEULEMENT SES FERMES =====
        if ($user && method_exists($user, 'hasRole') && $user->hasRole('fermier')) {
            $query->where('user_id', $user->id);
        }

        $fermes = $query->paginate(10)->withQueryString();

        Log::info('Fermes chargées', [
            'total' => $fermes->total(),
        ]);

        // ===== AJAX =====
        if ($request->ajax()) {
            return view('pages.fermes.table', compact('fermes'))->render();
        }

        // ===== VUE NORMALE =====
        return view('pages.home.index', compact(
            'fermes',
            'search',
            'userRole',
            'userRoles'
        ));
    }
}
