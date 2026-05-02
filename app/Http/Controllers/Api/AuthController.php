<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\UserLog;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
            'login_type' => 'required|in:email,phone',
        ]);

        try {
            DB::beginTransaction();
            $identifier = $request->input('identifier');
            $password = $request->input('password');
            $loginType = $request->input('login_type');

            if ($loginType === 'email') {
                $user = User::where('email', $identifier)->first();
                if (!$user || !Hash::check($password, $user->password)) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Identifiants incorrects'], 401);
                }

                $verificationCode = str_pad((string) rand(0, 99999), 5, '0', STR_PAD_LEFT);
                $verificationToken = bin2hex(random_bytes(32));
                $codeHash = hash('sha256', $verificationCode . $user->id . config('app.key'));
                $cacheKey = 'verification_' . hash('sha256', $verificationToken);

                Cache::put($cacheKey, [
                    'code_hash' => $codeHash,
                    'user_id' => $user->id,
                    'created_at' => now()->timestamp,
                    'attempts' => 0,
                    'login_type' => 'email',
                ], now()->addMinutes(5));

                $userName = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? ''));
                Mail::to($user->email)->send(new VerificationCodeMail($verificationCode, $userName));

                DB::commit();

                return response()->json([
                    'success' => true,
                    'requires_verification' => true,
                    'verification_token' => $verificationToken,
                    'message' => 'Un code de vérification a été envoyé à votre adresse email.',
                ], 200);
            }

            $phoneDigits = preg_replace('/[^0-9]/', '', $identifier);
            $user = User::where('telephone', $phoneDigits)->first();
            if (!$user || !Hash::check($password, $user->password)) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Identifiants incorrects'], 401);
            }

            $token = $user->createToken('Bovin API Token')->accessToken;
            $user->load('roles');
            DB::commit();

            return response()->json([
                'success' => true,
                'requires_verification' => false,
                'message' => 'Connexion réussie',
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'nom' => $user->nom,
                    'prenom' => $user->prenom,
                    'email' => $user->email,
                    'telephone' => $user->telephone,
                    'roles' => $user->roles->pluck('name')->toArray(),
                ],
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur login API: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur serveur.'], 500);
        }
    }

    public function verifyCode(Request $request)
    {
        try {
             $request->validate([
            'verification_token' => 'required|string',
            'code' => 'required|string|size:5',
        ]);

        $cacheKey = 'verification_' . hash('sha256', $request->input('verification_token'));
        $verificationData = Cache::get($cacheKey);
        if (!$verificationData) {
            return response()->json(['success' => false, 'message' => 'Code expiré.'], 400);
        }

        $userId = $verificationData['user_id'];
        $codeHash = hash('sha256', $request->input('code') . $userId . config('app.key'));
        if (!hash_equals($verificationData['code_hash'], $codeHash)) {
            return response()->json(['success' => false, 'message' => 'Code incorrect.'], 400);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Utilisateur non trouvé.'], 404);
        }
            UserLog::create([
                'user_id' => $user->id,
                'action' => 'connexion_mobile',
            ]);

        $token = $user->createToken('Bovin API Token')->accessToken;
        $user->load('roles');
        Cache::forget($cacheKey);

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'nom' => $user->nom,
                'prenom' => $user->prenom,
                'email' => $user->email,
                'telephone' => $user->telephone,
                'roles' => $user->roles->pluck('name')->toArray(),
            ],
        ], 200);
        } catch (\Throwable $th) {
            Log::error($th);
        }
       
    }

    public function resendCode(Request $request)
    {
        $request->validate(['verification_token' => 'required|string']);
        $cacheKey = 'verification_' . hash('sha256', $request->input('verification_token'));
        $verificationData = Cache::get($cacheKey);
        if (!$verificationData || !isset($verificationData['user_id'])) {
            return response()->json(['success' => false, 'message' => 'Session invalide.'], 401);
        }

        $user = User::find($verificationData['user_id']);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Utilisateur non trouvé.'], 404);
        }

        $verificationCode = str_pad((string) rand(0, 99999), 5, '0', STR_PAD_LEFT);
        $verificationData['code_hash'] = hash('sha256', $verificationCode . $user->id . config('app.key'));
        $verificationData['attempts'] = 0;
        Cache::put($cacheKey, $verificationData, now()->addMinutes(5));

        $userName = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? ''));
        Mail::to($user->email)->send(new VerificationCodeMail($verificationCode, $userName));

        return response()->json(['success' => true, 'message' => 'Nouveau code envoyé.'], 200);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            UserLog::create([
            'user_id' => $user->id,
            'action' => 'deconnexion_mobile',
        ]);

            $user->tokens->each(fn ($token) => $token->revoke());
        }
        return response()->json(['success' => true, 'message' => 'Déconnexion réussie.'], 200);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $user->load('roles');
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'nom' => $user->nom,
                'prenom' => $user->prenom,
                'email' => $user->email,
                'telephone' => $user->telephone,
                'roles' => $user->roles->pluck('name')->toArray(),
            ],
        ], 200);
    }
}

