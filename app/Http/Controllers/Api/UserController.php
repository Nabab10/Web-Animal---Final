<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index(Request $request)
    {
         try {
            $users = User::where('is_active', 1)
                ->select('id', 'nom', 'prenom', 'email', 'telephone')
                ->orderBy('nom')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $users,
                'count' => $users->count()
            ], 200);

        } catch (Exception $e) {
            Log::error('Erreur récupération utilisateurs: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des utilisateurs.'
            ], 500);
        }
    }
}
