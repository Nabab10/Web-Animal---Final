<?php

namespace App\Http\Controllers;

use App\Models\Boeuf;
use App\Models\Ferme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FermeController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('home');
    }

    public function show(Request $request, Ferme $ferme)
    {
        $user = $request->user();
        if ($user && method_exists($user, 'hasRole') && $user->hasRole('fermier') && (int) $ferme->user_id !== (int) $user->id) {
            abort(403);
        }
        $ferme->load(['user']);

        // --- Stats ferme (cards + pie charts) ---
        $totalBoeufs = Boeuf::query()->where('ferme_id', $ferme->id)->count();

        // Répartition par sexe (M/F/Autre)
        $sexeCounts = Boeuf::query()
            ->where('ferme_id', $ferme->id)
            ->select('sexe', DB::raw('count(*) as total'))
            ->groupBy('sexe')
            ->pluck('total', 'sexe')
            ->toArray();

        $male = (int) ($sexeCounts['M'] ?? 0);
        $female = (int) ($sexeCounts['F'] ?? 0);
        $otherSexe = max(0, $totalBoeufs - $male - $female);

        $pieSexeLabels = ['Mâles', 'Femelles'];
        $pieSexeSeries = [$male, $female];
        if ($otherSexe > 0) {
            $pieSexeLabels[] = 'Non renseigné';
            $pieSexeSeries[] = $otherSexe;
        }

        // Santé (évolutif: si la colonne n'existe pas encore => "Non renseigné")
        $pieSanteLabels = ['Non renseigné'];
        $pieSanteSeries = [$totalBoeufs];
        $malades = 0;
        $sains = 0;

        if (Schema::hasColumn('boeufs', 'malade')) {
            $malades = Boeuf::query()->where('ferme_id', $ferme->id)->where('malade', 1)->count();
            $sains = max(0, $totalBoeufs - $malades);
            $pieSanteLabels = ['Sains', 'Malades'];
            $pieSanteSeries = [$sains, $malades];
        } elseif (Schema::hasColumn('boeufs', 'est_malade')) {
            $malades = Boeuf::query()->where('ferme_id', $ferme->id)->where('est_malade', 1)->count();
            $sains = max(0, $totalBoeufs - $malades);
            $pieSanteLabels = ['Sains', 'Malades'];
            $pieSanteSeries = [$sains, $malades];
        } elseif (Schema::hasColumn('boeufs', 'etat_sante')) {
            $malades = Boeuf::query()->where('ferme_id', $ferme->id)->whereIn('etat_sante', ['malade', 'MALADE'])->count();
            $sains = Boeuf::query()->where('ferme_id', $ferme->id)->whereIn('etat_sante', ['sain', 'SAIN', 'ok', 'OK'])->count();
            $nonRenseigne = max(0, $totalBoeufs - $malades - $sains);
            $pieSanteLabels = ['Sains', 'Malades'];
            $pieSanteSeries = [$sains, $malades];
            if ($nonRenseigne > 0) {
                $pieSanteLabels[] = 'Non renseigné';
                $pieSanteSeries[] = $nonRenseigne;
            }
        }

        // En vie vs fin de vie (date_fin_vie est un string YYYY-MM-DD => comparaison ok)
        $today = now()->toDateString();
        $enVie = Boeuf::query()
            ->where('ferme_id', $ferme->id)
            ->where('date_fin_vie', '>=', $today)
            ->count();
        $finVieAtteinte = max(0, $totalBoeufs - $enVie);

        $pieVieLabels = ['En vie', 'Fin de vie atteinte'];
        $pieVieSeries = [$enVie, $finVieAtteinte];

        $boeufs = Boeuf::query()
            ->where('ferme_id', $ferme->id)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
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

        return view('pages.fermes.show', compact(
            'ferme',
            'boeufs',
            'chartLabels',
            'chartData',
            'totalBoeufs',
            'malades',
            'sains',
            'pieSexeLabels',
            'pieSexeSeries',
            'pieSanteLabels',
            'pieSanteSeries',
            'pieVieLabels',
            'pieVieSeries',
        ));
    }
}
