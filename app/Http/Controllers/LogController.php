<?php

namespace App\Http\Controllers;

use App\Models\UserLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filter = $request->input('filter');

        $logs = collect();

        // ============================
        // Connexion / Déconnexion
        // ============================
        if (!$filter || in_array($filter, ['Connecté', 'Déconnecté'])) {
            $userLogsQuery = UserLog::with('user')->latest();
            if ($search) {
                $userLogsQuery->whereHas('user', function ($q) use ($search) {
                    $q->where('nom', 'like', "%$search%")
                      ->orWhere('prenom', 'like', "%$search%");
                });
            }
            if (in_array($filter, ['Connecté', 'Déconnecté'])) {
                $userLogsQuery->where('action', $filter);
            }
            $userLogs = $userLogsQuery->get()->map(function($log) {
                return (object)[
                    'user' => $log->user,
                    'action' => $log->action,
                    'created_at' => $log->created_at,
                ];
            });
            $logs = $logs->concat($userLogs);
        }

        // ============================
        // Ajout ferme
        // ============================
        if (!$filter || $filter === 'Ajouter une ferme') {
            $fermeLogsRaw = DB::table('fermes as f')
                ->join('users as u', 'u.id', '=', 'f.user_id')
                ->select('u.nom', 'u.prenom', 'f.created_at')
                ->latest('f.created_at')
                ->when($search, function($q) use ($search) {
                    $q->where('u.nom', 'like', "%$search%")
                      ->orWhere('u.prenom', 'like', "%$search%");
                })
                ->get();

            $fermeLogs = $fermeLogsRaw->map(function($log) {
                return (object)[
                    'user' => (object)['nom' => $log->nom, 'prenom' => $log->prenom],
                    'action' => 'Ajouter une ferme',
                    'created_at' => $log->created_at,
                ];
            });
            $logs = $logs->concat($fermeLogs);
        }

        // ============================
        // Ajout boeuf
        // ============================
        if (!$filter || $filter === 'Ajouter un boeuf') {
            $boeufLogsRaw = DB::table('boeufs as b')
                ->join('fermes as f', 'f.id', '=', 'b.ferme_id')
                ->join('users as u', 'u.id', '=', 'f.user_id')
                ->select('u.nom', 'u.prenom', 'b.created_at')
                ->latest('b.created_at')
                ->when($search, function($q) use ($search) {
                    $q->where('u.nom', 'like', "%$search%")
                      ->orWhere('u.prenom', 'like', "%$search%");
                })
                ->get();

            $boeufLogs = $boeufLogsRaw->map(function($log) {
                return (object)[
                    'user' => (object)['nom' => $log->nom, 'prenom' => $log->prenom],
                    'action' => 'Ajouter un boeuf',
                    'created_at' => $log->created_at,
                ];
            });
            $logs = $logs->concat($boeufLogs);
        }

        // Trier par date décroissante
        $logs = $logs->sortByDesc('created_at');

        // Pagination manuelle (10 logs par page)
        $perPage = 10;
        $page = $request->input('page', 1);
        $paginatedLogs = new \Illuminate\Pagination\LengthAwarePaginator(
            $logs->forPage($page, $perPage),
            $logs->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // AJAX response
        if ($request->ajax()) {
            $datapart = view('pages.logs.datapart', ['logs' => $paginatedLogs])->render();
            $pagination = view('pagination.custom', ['paginator' => $paginatedLogs])->render();

            return response()->json([
                'datapart' => $datapart,
                'pagination' => $pagination,
            ]);
        }

        return view('pages.logs.index', ['logs' => $paginatedLogs]);
    }
}
