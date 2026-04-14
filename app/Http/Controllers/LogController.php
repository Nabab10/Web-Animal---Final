<?php

namespace App\Http\Controllers;
use App\Models\UserLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;



class LogController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user || !$user->can('logs.view')) {
                abort(403, 'Vous n\'avez pas la permission de voir les logs.');
            }
    
            $query = UserLog::with('user');
            if ($request->filled('search')) {
                $query->where('action', 'like', '%' . $request->search . '%');
            }

           
            if ($request->filled('filter')) {
                $query->where('action', 'like', '%' . $request->filter . '%');
            }
    
            $logs = $query->latest('created_at')->paginate(10);
          
            if ($request->ajax()) {
                return view('pages.logs.datapart', compact('logs'))->render();
            }
            return view('pages.logs.index', compact('logs'));
    
        } catch (Exception $e) {
    
            Log::error('Erreur logs', [
                'message' => $e->getMessage()
            ]);
            return response()->json([
                'error' => 'Une erreur est survenue'
            ], 500);
        }
    }
}
