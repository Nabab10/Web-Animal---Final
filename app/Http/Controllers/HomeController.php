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

    $query = Ferme::with('user')->withCount('boeufs')->orderByDesc('created_at');

    if ($user && $user->hasRole('fermier')) {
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
