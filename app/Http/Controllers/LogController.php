<?php

namespace App\Http\Controllers;

use App\Models\UserLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search'); // Recherche nom / prénom
        $filter = $request->input('filter'); // Filtre action

        $userLogs  = collect([]);
        $fermeLogs = collect([]);
        $boeufLogs = collect([]);

        /* ===========================
           CONNEXION / DECONNEXION
        ============================ */
        if ($filter === 'Connecté' || $filter === 'Déconnecté') {

            $userLogsQuery = UserLog::with('user')
                ->where('action', $filter)
                ->latest();

            if ($search) {
                $userLogsQuery->whereHas('user', function ($q) use ($search) {
                    $q->where('nom', 'like', "%$search%")
                      ->orWhere('prenom', 'like', "%$search%");
                });
            }

            $userLogs = $userLogsQuery->get();
        }

        /* ===========================
           AJOUT FERME
        ============================ */
        elseif ($filter === 'Ajouter une ferme') {

            $fermeLogsQuery = DB::table('users as u')
                ->join('fermes as f', 'u.id', '=', 'f.user_id')
                ->select('u.nom', 'u.prenom', 'f.created_at')
                ->latest('f.created_at');

            if ($search) {
                $fermeLogsQuery->where(function ($q) use ($search) {
                    $q->where('u.nom', 'like', "%$search%")
                      ->orWhere('u.prenom', 'like', "%$search%");
                });
            }

            $fermeLogs = $fermeLogsQuery->get();
        }

        /* ===========================
           AJOUT BOEUF ✅
        ============================ */
        elseif ($filter === 'Ajouter un boeuf') {

            $boeufLogsQuery = DB::table('boeufs as b')
                ->join('fermes as f', 'f.id', '=', 'b.ferme_id')
                ->join('users as u', 'u.id', '=', 'f.user_id')
                ->select('u.nom', 'u.prenom', 'b.created_at')
                ->latest('b.created_at');

            if ($search) {
                $boeufLogsQuery->where(function ($q) use ($search) {
                    $q->where('u.nom', 'like', "%$search%")
                      ->orWhere('u.prenom', 'like', "%$search%");
                });
            }

            $boeufLogs = $boeufLogsQuery->get();
        }

        /* ===========================
           TOUS LES LOGS
        ============================ */
        else {

            // Connexion / Déconnexion
            $userLogsQuery = UserLog::with('user')->latest();
            if ($search) {
                $userLogsQuery->whereHas('user', function ($q) use ($search) {
                    $q->where('nom', 'like', "%$search%")
                      ->orWhere('prenom', 'like', "%$search%");
                });
            }
            $userLogs = $userLogsQuery->get();

            // Ajout ferme
            $fermeLogsQuery = DB::table('users as u')
                ->join('fermes as f', 'u.id', '=', 'f.user_id')
                ->select('u.nom', 'u.prenom', 'f.created_at')
                ->latest('f.created_at');

            if ($search) {
                $fermeLogsQuery->where(function ($q) use ($search) {
                    $q->where('u.nom', 'like', "%$search%")
                      ->orWhere('u.prenom', 'like', "%$search%");
                });
            }
            $fermeLogs = $fermeLogsQuery->get();

            // Ajout boeuf
            $boeufLogsQuery = DB::table('boeufs as b')
                ->join('fermes as f', 'f.id', '=', 'b.ferme_id')
                ->join('users as u', 'u.id', '=', 'f.user_id')
                ->select('u.nom', 'u.prenom', 'b.created_at')
                ->latest('b.created_at');

            if ($search) {
                $boeufLogsQuery->where(function ($q) use ($search) {
                    $q->where('u.nom', 'like', "%$search%")
                      ->orWhere('u.prenom', 'like', "%$search%");
                });
            }
            $boeufLogs = $boeufLogsQuery->get();
        }

        return view('pages.logs.index', compact(
            'userLogs',
            'fermeLogs',
            'boeufLogs'
        ));
    }
}
