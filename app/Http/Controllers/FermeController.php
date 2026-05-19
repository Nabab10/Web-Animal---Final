<?php

namespace App\Http\Controllers;

use App\Exports\BovinsExport;
use App\Exports\FermesExport;
use App\Models\Bovin;
use App\Models\Ferme;
use App\Models\Race;
use App\Models\UserLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class FermeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (
            !$user ||
            (!$user->can("fermes.view") && !$user->can("fermes.view-own"))
        ) {
            abort(403, "Vous n'avez pas la permission de voir les fermes.");
        }
        $search = trim($request->input("search"));
        if (strlen($search) < 2) {
            $search = null;
        }
        $query = Ferme::with(["user", "gestionnaire", "techniciens"])
            ->withCount("bovins")
            ->accessibleBy($user)
            ->latest();
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where("nom", "ILIKE", "%$search%")
                    ->orWhere("ville", "ILIKE", "%$search%")
                    ->orWhere("commune", "ILIKE", "%$search%")
                    ->orWhere("departement", "ILIKE", "%$search%");
            });
        }
        $fermes = $query->paginate(10)->withQueryString();
        if ($request->ajax()) {
            return response()->json([
                "datapart" => view(
                    "pages.home.datapart",
                    compact("fermes"),
                )->render(),
                "pagination" => $fermes->links("pagination.custom"),
            ]);
        }

        return view("pages.home.index", compact("fermes"));
    }

    public function show(Request $request, Ferme $ferme)
    {
        $user = $request->user();
        if (
            !$user ||
            (!$user->can("fermes.view") && !$user->can("fermes.view-own"))
        ) {
            abort(403, 'Vous n\'avez pas la permission de voir les fermes.');
        }

        if (!$user->canAccessFerme($ferme)) {
            abort(
                403,
                'Vous ne pouvez acceder qu\'aux fermes qui vous sont autorisees.',
            );
        }
        $ferme->load(["user"]);
        $totalbovins = Bovin::query()->where("ferme_id", $ferme->id)->count();

        $sexeCounts = Bovin::query()
            ->where("ferme_id", $ferme->id)
            ->select("sexe", DB::raw("count(*) as total"))
            ->groupBy("sexe")
            ->pluck("total", "sexe")
            ->toArray();
        $male = (int) ($sexeCounts["M"] ?? 0);
        $female = (int) ($sexeCounts["F"] ?? 0);
        $otherSexe = max(0, $totalbovins - $male - $female);

        $pieSexeLabels = ["Mâles", "Femelles"];
        $pieSexeSeries = [$male, $female];
        if ($otherSexe > 0) {
            $pieSexeLabels[] = "Non renseigné";
            $pieSexeSeries[] = $otherSexe;
        }

        $pieSanteLabels = ["Non renseigné"];
        $pieSanteSeries = [$totalbovins];
        $malades = 0;
        $sains = 0;

        if (Schema::hasColumn("bovins", "malade")) {
            $malades = Bovin::query()
                ->where("ferme_id", $ferme->id)
                ->where("malade", 1)
                ->count();
            $sains = max(0, $totalbovins - $malades);
            $pieSanteLabels = ["Sains", "Malades"];
            $pieSanteSeries = [$sains, $malades];
        } elseif (Schema::hasColumn("bovins", "est_malade")) {
            $malades = Bovin::query()
                ->where("ferme_id", $ferme->id)
                ->where("est_malade", 1)
                ->count();
            $sains = max(0, $totalbovins - $malades);
            $pieSanteLabels = ["Sains", "Malades"];
            $pieSanteSeries = [$sains, $malades];
        } elseif (Schema::hasColumn("bovins", "etat_sante")) {
            $malades = Bovin::query()
                ->where("ferme_id", $ferme->id)
                ->whereIn("etat_sante", ["malade", "MALADE"])
                ->count();
            $sains = Bovin::query()
                ->where("ferme_id", $ferme->id)
                ->whereIn("etat_sante", ["sain", "SAIN", "ok", "OK"])
                ->count();
            $nonRenseigne = max(0, $totalbovins - $malades - $sains);
            $pieSanteLabels = ["Sains", "Malades"];
            $pieSanteSeries = [$sains, $malades];
            if ($nonRenseigne > 0) {
                $pieSanteLabels[] = "Non renseigné";
                $pieSanteSeries[] = $nonRenseigne;
            }
        }

        $today = now()->toDateString();
        $enVie = Bovin::query()
            ->where("ferme_id", $ferme->id)

            ->count();
        $finVieAtteinte = max(0, $totalbovins - $enVie);

        $pieVieLabels = ["En vie", "Fin de vie atteinte"];
        $pieVieSeries = [$enVie, $finVieAtteinte];

        $query = Bovin::with(["parent", "race", "provenance", "images"])->where(
            "ferme_id",
            $ferme->id,
        );

        if ($request->has("search") && $request->search) {
            $search = strtolower($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereRaw("LOWER(nom) LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("LOWER(numero_identification) LIKE ?", [
                        "%{$search}%",
                    ])
                    ->orWhereRaw("LOWER(sexe) LIKE ?", ["%{$search}%"]);
            });
        }

        $bovins = $query->orderByDesc("id")->paginate(10)->withQueryString();

        $bovinsAll = Bovin::query()
            ->where("ferme_id", $ferme->id)
            ->orderBy("created_at")
            ->get(["created_at"]);

        $months = collect(range(0, 11))
            ->map(
                fn($i) => now()
                    ->startOfMonth()
                    ->subMonths(11 - $i),
            )
            ->values();

        $chartLabels = $months->map(fn($d) => $d->format("M Y"))->all();
        $chartData = $months
            ->map(function ($month) use ($bovinsAll) {
                return $bovinsAll
                    ->filter(function ($b) use ($month) {
                        return $b->created_at &&
                            $b->created_at->format("Y-m") ===
                                $month->format("Y-m");
                    })
                    ->count();
            })
            ->all();

        // Stats par race
        $raceCounts = Bovin::query()
            ->where("ferme_id", $ferme->id)
            ->whereNotNull("race_id")
            ->join("races", "bovins.race_id", "=", "races.id")
            ->select(
                "races.nom as race_nom",
                DB::raw("count(bovins.id) as total"),
            )
            ->groupBy("races.nom")
            ->orderByDesc("total")
            ->pluck("total", "race_nom")
            ->toArray();

        $noRaceCount = Bovin::query()
            ->where("ferme_id", $ferme->id)
            ->whereNull("race_id")
            ->count();

        $pieRaceLabels = array_keys($raceCounts);
        $pieRaceSeries = array_map("intval", array_values($raceCounts));
        if ($noRaceCount > 0) {
            $pieRaceLabels[] = "Non renseignée";
            $pieRaceSeries[] = $noRaceCount;
        }

        $provenanceCounts = Bovin::query()
            ->where("ferme_id", $ferme->id)
            ->whereNotNull("provenance_id")
            ->join("provenances", "bovins.provenance_id", "=", "provenances.id")
            ->select(
                "provenances.nom as provenance_nom",
                DB::raw("count(bovins.id) as total"),
            )
            ->groupBy("provenances.nom")
            ->orderByDesc("total")
            ->pluck("total", "provenance_nom")
            ->toArray();

        $noProvenanceCount = Bovin::query()
            ->where("ferme_id", $ferme->id)
            ->whereNull("provenance_id")
            ->count();

        $pieProvenanceLabels = array_keys($provenanceCounts);
        $pieProvenanceSeries = array_map("intval", array_values($provenanceCounts));
        if ($noProvenanceCount > 0) {
            $pieProvenanceLabels[] = "Non renseignée";
            $pieProvenanceSeries[] = $noProvenanceCount;
        }

        if ($request->ajax()) {
            return response()->json([
                "datapart" => view("pages.fermes.datapart", [
                    "bovins" => $bovins,
                    "pieSexeLabels" => $pieSexeLabels,
                    "pieSexeSeries" => $pieSexeSeries,
                    "pieRaceLabels" => $pieRaceLabels,
                    "pieRaceSeries" => $pieRaceSeries,
                    "totalbovins" => $totalbovins,
                ])->render(),
            ]);
        }

        return view(
            "pages.fermes.show",
            compact(
                "ferme",
                "bovins",
                "chartLabels",
                "chartData",
                "totalbovins",
                "malades",
                "sains",
                "pieSexeLabels",
                "pieSexeSeries",
                "pieSanteLabels",
                "pieSanteSeries",
                "pieVieLabels",
                "pieVieSeries",
                "pieRaceLabels",
                "pieRaceSeries",
                "pieProvenanceLabels",
                "pieProvenanceSeries",
            ),
        );
    }

    public function destroy(Request $request, Ferme $ferme)
    {
        try {
            $user = $request->user();

            if (!$user || !$user->can("fermes.delete")) {
                abort(403, "Vous n'avez pas la permission.");
            }
            if (!$user->canAccessFerme($ferme)) {
                abort(
                    403,
                    "Vous ne pouvez supprimer que les fermes qui vous sont autorisees.",
                );
            }
            DB::beginTransaction();
            $ferme->update([
                "statut" => 0,
            ]);
            UserLog::create([
                "user_id" => $user->id,
                "action" => "suppression_ferme",
            ]);
            DB::commit();
            return redirect()
                ->route("fermes.index")
                ->with("alert", [
                    "type" => "success",
                    "message" => "Ferme supprimée avec succès.",
                ]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Erreur suppression ferme: " . $e->getMessage(), [
                "user_id" => $request->user()?->id,
                "ferme_id" => $ferme->id ?? null,
            ]);
            return redirect()
                ->back()
                ->with("alert", [
                    "type" => "error",
                    "message" =>
                        "Une erreur est survenue lors de la suppression de la ferme.",
                ]);
        }
    }
    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->can("fermes.create")) {
            abort(403, 'Vous n\'avez pas la permission de créer une ferme.');
        }

        $request->validate([
            "nom" => "required|string|max:255",
            "localisation" => "nullable|string|max:255",
        ]);

        try {
            $ferme = Ferme::create([
                "nom" => $request->nom,
                "localisation" => $request->localisation,
                "user_id" => $request->user()->id,
            ]);

            // --- Enregistrer dans les logs ---
            UserLog::create([
                "user_id" => $request->user()->id,
                "action" => "Ferme créée",
                "description" =>
                    "La ferme '{$ferme->nom}' a été créée le " .
                    $ferme->created_at->format("d/m/Y à H:i:s"),
            ]);

            return redirect()
                ->route("fermes.show", $ferme->id)
                ->with(
                    "success",
                    "Ferme créée avec succès le " .
                        $ferme->created_at->format("d/m/Y à H:i:s"),
                );
        } catch (Exception $e) {
            Log::error(
                "Erreur lors de l'enregistrement de la ferme : " .
                    $e->getMessage(),
            );
            return back()->with(
                "error",
                "Impossible de créer la ferme. Veuillez réessayer.",
            );
        }
    }

    // public function update(Request $request, Ferme $ferme)
    // {
    //     $user = $request->user();
    //     if (!$user) {
    //         abort(403, 'Vous devez être connecté.');
    //     }
    //     $canUpdateAll = $user->can('fermes.update');
    //     $canUpdateOwn = $user->can('fermes.update-own');

    //     if (!$canUpdateAll && !$canUpdateOwn) {
    //         abort(403, 'Vous n\'avez pas la permission de modifier une ferme.');
    //     }
    //     if (!$canUpdateAll && $canUpdateOwn) {
    //         if ((int) $ferme->user_id !== (int) $user->id) {
    //             abort(403, 'Vous ne pouvez modifier que vos propres fermes.');
    //         }
    //     }
    //     $request->validate([
    //         'nom' => 'required|string|max:255',
    //         'localisation' => 'nullable|string|max:255',
    //     ]);
    //     try {
    //         $ferme->update([
    //             'nom' => $request->nom,
    //             'localisation' => $request->localisation,
    //         ]);

    //         UserLog::create([
    //             'user_id' => $request->user()->id,
    //             'action' => 'Ferme mise à jour',
    //             'description' => "La ferme '{$ferme->nom}' a été mise à jour le " . $ferme->updated_at->format('d/m/Y à H:i:s'),
    //         ]);

    //         return redirect()->route('fermes.show', $ferme->id)
    //             ->with('success', 'Ferme mise à jour le ' . $ferme->updated_at->format('d/m/Y à H:i:s'));
    //     } catch (\Exception $e) {
    //         Log::error("Erreur lors de la mise à jour de la ferme : " . $e->getMessage());
    //         return back()->with('error', 'Impossible de mettre à jour la ferme. Veuillez réessayer.');
    //     }
    // }

    public function export(Request $request, Ferme $ferme)
    {
        $user = $request->user();
        if (!$user || !$user->can("bovins.export")) {
            abort(403, "Vous n'avez pas la permission d'exporter les bovins.");
        }
        if (!$user->canAccessFerme($ferme)) {
            abort(
                403,
                "Vous ne pouvez exporter que les bovins de vos fermes autorisees.",
            );
        }

        $request->validate([
            "format" => "required|in:excel,pdf",
        ]);

        $format = $request->input("format");
        $bovins = Bovin::where("ferme_id", $ferme->id)->get();

        if ($format === "excel") {
            return Excel::download(
                new FermesExport($bovins),
                "bovins_ferme_" . ".xlsx",
            );
        }
        if ($format === "pdf") {
            $pdf = Pdf::loadView(
                "pages.home.export_pdf",
                compact("bovins", "ferme"),
            );
            return $pdf->download("ferme_" . ".pdf");
        }
        return back()->with("error", "Format non supporté.");
    }
}
