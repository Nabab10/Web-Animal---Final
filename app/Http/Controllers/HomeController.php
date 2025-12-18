<?php

namespace App\Http\Controllers;

use App\Models\Ferme;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Ferme::query()
            ->with('user')
            ->withCount('boeufs')
            ->orderByDesc('id');

        // Si c'est un fermier: uniquement ses fermes
        if ($user && method_exists($user, 'hasRole') && $user->hasRole('fermier')) {
            $query->where('user_id', $user->id);
        }

        $fermes = $query->paginate(10)->withQueryString();
        return view('pages.home.index', compact('fermes'));
    }
}
