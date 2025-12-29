<?php

namespace App\Http\Controllers;

use App\Models\UserLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Vérifier les permissions
        if (!$user || !$user->can('logs.view')) {
            abort(403, 'Vous n\'avez pas la permission de voir les logs.');
        }

        $search = trim($request->input('search'));

            if (strlen($search) < 2) {
                $search = null;
            }

        $filter = $request->input('filter');

        $logs = collect();

        /*
        |--------------------------------------------------------------------------
        | Connexion / Déconnexion
        |--------------------------------------------------------------------------
        */
        if (!$filter || in_array($filter, ['Connecté', 'Déconnecté'])) {

            $userLogsQuery = UserLog::with('user')->latest();

            if ($search) {
    $search = strtolower($search); // mettre la recherche en minuscules
    $userLogsQuery->where(function ($q) use ($search) {
        $q->whereHas('user', function ($q2) use ($search) {
            $q2->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
               ->orWhereRaw('LOWER(prenom) LIKE ?', ["%{$search}%"]);
        })
        ->orWhereRaw('LOWER(action) LIKE ?', ["%{$search}%"]); // insensible à la casse également
    });
}



            if (in_array($filter, ['Connecté', 'Déconnecté'])) {
                $userLogsQuery->where('action', $filter);
            }

            $userLogs = $userLogsQuery->get()->map(function ($log) {
                return (object) [
                    'user'       => $log->user,
                    'action'     => $log->action,
                    'created_at' => $log->created_at,
                ];
            });

            $logs = $logs->concat($userLogs);
        }

        /*
        |--------------------------------------------------------------------------
        | Ajout ferme
        |--------------------------------------------------------------------------
        */
        if (!$filter || $filter === 'Ajouter une ferme') {

            $fermeLogsRaw = DB::table('fermes as f')
                ->join('users as u', 'u.id', '=', 'f.user_id')
                ->select('u.nom', 'u.prenom', 'f.created_at')
                ->when($search, function ($q) use ($search) {
                    $q->where(function ($q2) use ($search) {
                        $q2->where('u.nom', 'like', "%{$search}%")
                           ->orWhere('u.prenom', 'like', "%{$search}%");
                    });
                })
                ->latest('f.created_at')
                ->get();

            $fermeLogs = $fermeLogsRaw->map(function ($log) {
                return (object) [
                    'user'       => (object) ['nom' => $log->nom, 'prenom' => $log->prenom],
                    'action'     => 'Ajouter une ferme',
                    'created_at' => $log->created_at,
                ];
            });

            $logs = $logs->concat($fermeLogs);
        }

        /*
        |--------------------------------------------------------------------------
        | Ajout bovin
        |--------------------------------------------------------------------------
        */
        if (!$filter || $filter === 'Ajouter un bovin') {

            $bovinLogsRaw = DB::table('bovins as b')
                ->join('fermes as f', 'f.id', '=', 'b.ferme_id')
                ->join('users as u', 'u.id', '=', 'f.user_id')
                ->select('u.nom', 'u.prenom', 'b.created_at')
                ->when($search, function ($q) use ($search) {
                    $q->where(function ($q2) use ($search) {
                        $q2->where('u.nom', 'like', "%{$search}%")
                           ->orWhere('u.prenom', 'like', "%{$search}%");
                    });
                })
                ->latest('b.created_at')
                ->get();

            $bovinLogs = $bovinLogsRaw->map(function ($log) {
                return (object) [
                    'user'       => (object) ['nom' => $log->nom, 'prenom' => $log->prenom],
                    'action'     => 'Ajouter un bovin',
                    'created_at' => $log->created_at,
                ];
            });

            $logs = $logs->concat($bovinLogs);
        }

        // Modifier ferme
if (!$filter || $filter === 'Modifier une ferme') {
    $fermeLogsRaw = DB::table('fermes as f')
        ->join('users as u', 'u.id', '=', 'f.user_id')
        ->select('u.nom', 'u.prenom', 'f.updated_at as date')
        ->when($search, function ($q) use ($search) {
            $q->where(function ($q2) use ($search) {
                $q2->where('u.nom', 'like', "%{$search}%")
                   ->orWhere('u.prenom', 'like', "%{$search}%");
            });
        })
        ->latest('f.updated_at')
        ->get();

    $fermeLogs = $fermeLogsRaw->map(function ($log) {
        return (object) [
            'user'       => (object) ['nom' => $log->nom, 'prenom' => $log->prenom],
            'action'     => 'Modifier une ferme',
            'created_at' => $log->date,
        ];
    });

    $logs = $logs->concat($fermeLogs);
}

// Modifier bovin
if (!$filter || $filter === 'Modifier un bovin') {
    $bovinLogsRaw = DB::table('bovins as b')
        ->join('fermes as f', 'f.id', '=', 'b.ferme_id')
        ->join('users as u', 'u.id', '=', 'f.user_id')
        ->select('u.nom', 'u.prenom', 'b.updated_at as date')
        ->when($search, function ($q) use ($search) {
            $q->where(function ($q2) use ($search) {
                $q2->where('u.nom', 'like', "%{$search}%")
                   ->orWhere('u.prenom', 'like', "%{$search}%");
            });
        })
        ->latest('b.updated_at')
        ->get();

    $bovinLogs = $bovinLogsRaw->map(function ($log) {
        return (object) [
            'user'       => (object) ['nom' => $log->nom, 'prenom' => $log->prenom],
            'action'     => 'Modifier un bovin',
            'created_at' => $log->date,
        ];
    });

    $logs = $logs->concat($bovinLogs);

    
}

if ($search) {
    $search = strtolower($search);
    $logs = $logs->filter(function ($log) use ($search) {
        $fullName = strtolower($log->user->nom . ' ' . $log->user->prenom);
        $action   = strtolower($log->action);
        return str_contains($fullName, $search) || str_contains($action, $search);
    })->values();
}




        /*
        |--------------------------------------------------------------------------
        | Tri + Pagination manuelle
        |--------------------------------------------------------------------------
        */
        $logs = $logs->sortByDesc('created_at')->values();

        $perPage = 10;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $paginatedLogs = new LengthAwarePaginator(
            $logs->slice(($page - 1) * $perPage, $perPage),
            $logs->count(),
            $perPage,
            $page,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Réponse AJAX
        |--------------------------------------------------------------------------
        */
        if ($request->ajax()) {
            return response()->json([
                'datapart'   => view('pages.logs.datapart', ['logs' => $paginatedLogs])->render(),
                'pagination' => $paginatedLogs->links('pagination.custom')->render(),
            ]);
        }

        return view('pages.logs.index', ['logs' => $paginatedLogs]);
    }

    
}

   






