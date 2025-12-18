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
        $userRole = null;
        $userRoles = [];
        if ($user && method_exists($user, 'getRoleNames')) {
            $roleNames = $user->getRoleNames();
            $userRole = $roleNames->first();
            $userRoles = $roleNames->values()->all();
        }

        Log::info('HomeController@index user role', [
            'user_id' => $user?->id,
            'email' => $user?->email,
            'role' => $userRole,
            'roles' => $userRoles,
        ]);

        $query = Ferme::query()
            ->with('user')
            ->withCount('boeufs')
            ->orderByDesc('id');

        // Si c'est un fermier: uniquement ses fermes
        if ($user && method_exists($user, 'hasRole') && $user->hasRole('fermier')) {
            $query->where('user_id', $user->id);
        }

        $fermes = $query->paginate(10)->withQueryString();

        Log::info($fermes);
        return view('pages.home.index', compact('fermes', 'userRole', 'userRoles'));
    }
}
