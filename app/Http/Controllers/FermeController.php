<?php

namespace App\Http\Controllers;

use App\Models\bovin;
use App\Models\Ferme;
use App\Models\UserLog; // <--- Ajouter ce use
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FermeController extends Controller
{
    /**
     * Afficher la liste des fermes avec recherche par nom
     */
            


    public function show(Request $request, Ferme $ferme)
    {
        $user = $request->user();
        
        // Vérifier les permissions
        if (!$user || (!$user->can('fermes.view') && !$user->can('fermes.view-own'))) {
            abort(403, 'Vous n\'avez pas la permission de voir les fermes.');
        }

        // Fermier : uniquement ses propres fermes
        if ($user->can('fermes.view-own') && !$user->can('fermes.view')) {
            if ((int) $ferme->user_id !== (int) $user->id) {
                abort(403, 'Vous ne pouvez voir que vos propres fermes.');
            }
        }
        $ferme->load(['user']);


        $totalbovins = bovin::query()->where('ferme_id', $ferme->id)->count();

        // Répartition par sexe (M/F/Autre)
        $sexeCounts = bovin::query()
            ->where('ferme_id', $ferme->id)
            ->select('sexe', DB::raw('count(*) as total'))
            ->groupBy('sexe')
            ->pluck('total', 'sexe')
            ->toArray();

        $male = (int) ($sexeCounts['M'] ?? 0);
        $female = (int) ($sexeCounts['F'] ?? 0);
        $otherSexe = max(0, $totalbovins - $male - $female);

        $pieSexeLabels = ['Mâles', 'Femelles'];
        $pieSexeSeries = [$male, $female];
        if ($otherSexe > 0) {
            $pieSexeLabels[] = 'Non renseigné';
            $pieSexeSeries[] = $otherSexe;
        }

        // Santé
        $pieSanteLabels = ['Non renseigné'];
        $pieSanteSeries = [$totalbovins];
        $malades = 0;
        $sains = 0;

        if (Schema::hasColumn('bovins', 'malade')) {
            $malades = bovin::query()->where('ferme_id', $ferme->id)->where('malade', 1)->count();
            $sains = max(0, $totalbovins - $malades);
            $pieSanteLabels = ['Sains', 'Malades'];
            $pieSanteSeries = [$sains, $malades];
        } elseif (Schema::hasColumn('bovins', 'est_malade')) {
            $malades = bovin::query()->where('ferme_id', $ferme->id)->where('est_malade', 1)->count();
            $sains = max(0, $totalbovins - $malades);
            $pieSanteLabels = ['Sains', 'Malades'];
            $pieSanteSeries = [$sains, $malades];
        } elseif (Schema::hasColumn('bovins', 'etat_sante')) {
            $malades = bovin::query()->where('ferme_id', $ferme->id)->whereIn('etat_sante', ['malade', 'MALADE'])->count();
            $sains = bovin::query()->where('ferme_id', $ferme->id)->whereIn('etat_sante', ['sain', 'SAIN', 'ok', 'OK'])->count();
            $nonRenseigne = max(0, $totalbovins - $malades - $sains);
            $pieSanteLabels = ['Sains', 'Malades'];
            $pieSanteSeries = [$sains, $malades];
            if ($nonRenseigne > 0) {
                $pieSanteLabels[] = 'Non renseigné';
                $pieSanteSeries[] = $nonRenseigne;
            }
        }

        // En vie vs fin de vie
        $today = now()->toDateString();
        $enVie = bovin::query()
            ->where('ferme_id', $ferme->id)
            ->where('date_fin_vie', '>=', $today)
            ->count();
        $finVieAtteinte = max(0, $totalbovins - $enVie);

        $pieVieLabels = ['En vie', 'Fin de vie atteinte'];
        $pieVieSeries = [$enVie, $finVieAtteinte];

        // Recherche des bovins
        $query = bovin::query()->where('ferme_id', $ferme->id);
        
        // Filtre de recherche (insensible à la casse)
        if ($request->has('search') && $request->search) {
            $search = strtolower($request->search);
            $query->where(function($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(numero_identification) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(sexe) LIKE ?', ["%{$search}%"]);
            });
        }
        
        $bovins = $query->orderByDesc('id')->paginate(10)->withQueryString();

        $bovinsAll = bovin::query()
            ->where('ferme_id', $ferme->id)
            ->orderBy('created_at')
            ->get(['created_at']);

        $months = collect(range(0, 11))
            ->map(fn ($i) => now()->startOfMonth()->subMonths(11 - $i))
            ->values();

        $chartLabels = $months->map(fn ($d) => $d->format('M Y'))->all();
        $chartData = $months->map(function ($month) use ($bovinsAll) {
            return $bovinsAll->filter(function ($b) use ($month) {
                return $b->created_at && $b->created_at->format('Y-m') === $month->format('Y-m');
            })->count();
        })->all();

      
        
        if ($request->ajax()) {
            return response()->json([
                'datapart' => view('pages.fermes.datapart', compact('bovins'))->render(),
            ]);
        }

        return view('pages.fermes.show', compact(
            'ferme',
            'bovins',
            'chartLabels',
            'chartData',
            'totalbovins',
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


    public function store(Request $request)
    {
        $user = $request->user();
        
        // Vérifier les permissions
        if (!$user || (!$user->can('fermes.create'))) {
            abort(403, 'Vous n\'avez pas la permission de créer une ferme.');
        }

        $request->validate([
            'nom' => 'required|string|max:255',
            'localisation' => 'nullable|string|max:255',
        ]);

        try {
            $ferme = Ferme::create([
                'nom' => $request->nom,
                'localisation' => $request->localisation,
                'user_id' => $request->user()->id,
            ]);

            // --- Enregistrer dans les logs ---
            UserLog::create([
                'user_id' => $request->user()->id,
                'action' => 'Ferme créée',
                'description' => "La ferme '{$ferme->nom}' a été créée le " . $ferme->created_at->format('d/m/Y à H:i:s'),
            ]);

            return redirect()->route('fermes.show', $ferme->id)
                ->with('success', 'Ferme créée avec succès le ' . $ferme->created_at->format('d/m/Y à H:i:s'));
        } catch (\Exception $e) {
            Log::error("Erreur lors de l'enregistrement de la ferme : " . $e->getMessage());
            return back()->with('error', 'Impossible de créer la ferme. Veuillez réessayer.');
        }
    }

    /**
     * Mettre à jour une ferme
     */
    public function update(Request $request, Ferme $ferme)
    {
        $user = $request->user();
        
        // Vérifier les permissions
        if (!$user) {
            abort(403, 'Vous devez être connecté.');
        }

        // Vérifier si l'utilisateur peut modifier toutes les fermes ou seulement les siennes
        $canUpdateAll = $user->can('fermes.update');
        $canUpdateOwn = $user->can('fermes.update-own');
        
        if (!$canUpdateAll && !$canUpdateOwn) {
            abort(403, 'Vous n\'avez pas la permission de modifier une ferme.');
        }

        // Si seulement update-own, vérifier que c'est sa ferme
        if (!$canUpdateAll && $canUpdateOwn) {
            if ((int) $ferme->user_id !== (int) $user->id) {
                abort(403, 'Vous ne pouvez modifier que vos propres fermes.');
            }
        }

        $request->validate([
            'nom' => 'required|string|max:255',
            'localisation' => 'nullable|string|max:255',
        ]);

        try {
            $ferme->update([
                'nom' => $request->nom,
                'localisation' => $request->localisation,
            ]);

            // --- Enregistrer dans les logs ---
            UserLog::create([
                'user_id' => $request->user()->id,
                'action' => 'Ferme mise à jour',
                'description' => "La ferme '{$ferme->nom}' a été mise à jour le " . $ferme->updated_at->format('d/m/Y à H:i:s'),
            ]);

            return redirect()->route('fermes.show', $ferme->id)
                ->with('success', 'Ferme mise à jour le ' . $ferme->updated_at->format('d/m/Y à H:i:s'));
        } catch (\Exception $e) {
            Log::error("Erreur lors de la mise à jour de la ferme : " . $e->getMessage());
            return back()->with('error', 'Impossible de mettre à jour la ferme. Veuillez réessayer.');
        }
    }
}
