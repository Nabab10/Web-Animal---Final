<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\BovinsExport;

use App\Models\Bovin;
use App\Models\Ferme;
use App\Models\UserLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FermeController extends Controller
{
   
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


        $totalbovins = Bovin::query()->where('ferme_id', $ferme->id)->count();

        // Répartition par sexe (M/F/Autre)
        $sexeCounts = Bovin::query()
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
            $malades = Bovin::query()->where('ferme_id', $ferme->id)->where('malade', 1)->count();
            $sains = max(0, $totalbovins - $malades);
            $pieSanteLabels = ['Sains', 'Malades'];
            $pieSanteSeries = [$sains, $malades];
        } elseif (Schema::hasColumn('bovins', 'est_malade')) {
            $malades = Bovin::query()->where('ferme_id', $ferme->id)->where('est_malade', 1)->count();
            $sains = max(0, $totalbovins - $malades);
            $pieSanteLabels = ['Sains', 'Malades'];
            $pieSanteSeries = [$sains, $malades];
        } elseif (Schema::hasColumn('bovins', 'etat_sante')) {
            $malades = Bovin::query()->where('ferme_id', $ferme->id)->whereIn('etat_sante', ['malade', 'MALADE'])->count();
            $sains = Bovin::query()->where('ferme_id', $ferme->id)->whereIn('etat_sante', ['sain', 'SAIN', 'ok', 'OK'])->count();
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
        $enVie = Bovin::query()
            ->where('ferme_id', $ferme->id)
            
            ->count();
        $finVieAtteinte = max(0, $totalbovins - $enVie);

        $pieVieLabels = ['En vie', 'Fin de vie atteinte'];
        $pieVieSeries = [$enVie, $finVieAtteinte];

        // Recherche des bovins
        $query = Bovin::with('parent')
    ->where('ferme_id', $ferme->id);

        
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

        $bovinsAll = Bovin::query()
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

    public function exportBovins(Request $request, Ferme $ferme)
{
    $request->validate([
        'format' => 'required|in:excel,pdf'
    ]);

    $format = $request->input('format');
    $bovins = Bovin::where('ferme_id', $ferme->id)->get();

    if ($format === 'excel') {
        return Excel::download(new BovinsExport($bovins), 'bovins_ferme_'.$ferme->id.'.xlsx');
    }

    if ($format === 'pdf') {
        $pdf = Pdf::loadView('pages.fermes.export_pdf', compact('bovins', 'ferme'));
        return $pdf->download('bovins_ferme_'.$ferme->id.'.pdf');
    }

    return back()->with('error', 'Format non supporté.');
}

}
