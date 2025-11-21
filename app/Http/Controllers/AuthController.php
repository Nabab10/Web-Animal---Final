<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => [
                'required',
                'string',
            ],
        ], [
            'email.required' => "L'adresse email est obligatoire.",
            'email.email' => "L'adresse email n'est pas valide.",
            'password.required' => "Le mot de passe est obligatoire.",
        ]);


        try {
            DB::beginTransaction();
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Connexion réussie',
                    'user' => Auth::user(),
                ]);
            } else {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Identifiants incorrects',
                ], 401);
            }
        } catch (Exception $e) {
            DB::rollBack();

            // Log l'erreur
            Log::error('Erreur lors de la connexion : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);

            // Retour JSON d'erreur
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue, veuillez réessayer plus tard.',
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            DB::beginTransaction();

            // Déconnexion
            Auth::logout();

            // Invalider la session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Déconnexion réussie.'
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors de la déconnexion : " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur, impossible de se déconnecter.'
            ], 500);
        }
    }
    public function showLoginForm()
    {
        return view("auth.login");
    }
}
