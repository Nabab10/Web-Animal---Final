<?php

namespace App\Http\Controllers;

use App\Models\Boeuf;
use Illuminate\Http\Request;
use App\Models\Ferme;

class FermeController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('home');
    }

    public function show(Request $request, Ferme $ferme)
    {
        $user = $request->user();

        // Si l'utilisateur est un fermier, il ne peut voir que ses fermes
        if ($user && method_exists($user, 'hasRole') && $user->hasRole('fermier') && (int) $ferme->user_id !== (int) $user->id) {
            abort(403);
        }

        $ferme->load(['user']);

        $boeufs = Boeuf::query()
            ->where('ferme_id', $ferme->id)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Statistiques: nb de boeufs créés par mois (12 derniers mois)
        $boeufsAll = Boeuf::query()
            ->where('ferme_id', $ferme->id)
            ->orderBy('created_at')
            ->get(['created_at']);

        $months = collect(range(0, 11))
            ->map(fn ($i) => now()->startOfMonth()->subMonths(11 - $i))
            ->values();

        $chartLabels = $months->map(fn ($d) => $d->format('M Y'))->all();
        $chartData = $months->map(function ($month) use ($boeufsAll) {
            return $boeufsAll->filter(function ($b) use ($month) {
                return $b->created_at && $b->created_at->format('Y-m') === $month->format('Y-m');
            })->count();
        })->all();

        return view('pages.fermes.show', compact('ferme', 'boeufs', 'chartLabels', 'chartData'));
    }
}
