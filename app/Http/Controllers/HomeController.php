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

        // ===== RÔLES =====
        $userRole  = null;
        $userRoles = [];

        if ($user && method_exists($user, 'getRoleNames')) {
            $roleNames = $user->getRoleNames();
            $userRole  = $roleNames->first();
            $userRoles = $roleNames->values()->all();
        }

        // ===== REQUÊTE DE BASE =====
        $query = Ferme::with('user')
            ->withCount('boeufs')
            ->orderByDesc('created_at');

        // ===== SI FERMER → SEULEMENT SES FERMES =====
        if ($user && method_exists($user, 'hasRole') && $user->hasRole('fermier')) {
            $query->where('user_id', $user->id);
        }
        $search = $request->input('search');
        
     
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('ville', 'like', "%{$search}%")
                    ->orWhere('commune', 'like', "%{$search}%")
                    ->orWhere('departement', 'like', "%{$search}%");
            });
        }

        $fermes = $query->paginate(10)->withQueryString();

        // ===== TOUJOURS RETOURNER JSON EN AJAX =====
        if ($request->ajax()) {
            $datapartHtml = view('pages.home.datapart', compact('fermes'))->render();
            $paginationHtml = $fermes->hasPages() ? view('pagination.custom', ['paginator' => $fermes])->render() : '';
            
            return response()->json([
                'datapart' => $datapartHtml,
                'pagination' => $paginationHtml
            ]);
        }
     
        return view('pages.home.index', compact(
            'fermes',
            'userRole',
            'userRoles'
        ));
    }
}
