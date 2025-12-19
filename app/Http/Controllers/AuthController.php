<?php

namespace App\Http\Controllers;

use App\Models\UserLog;
use Exception;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_type' => 'required|in:email,phone',
            'email' => 'required_if:login_type,email|email|nullable',
            'phone' => 'required_if:login_type,phone|string|nullable',
            'password' => 'required|string',
        ], [
            'login_type.required' => 'Le type de connexion est requis.',
            'login_type.in' => 'Le type de connexion doit être email ou téléphone.',
            'email.required_if' => "L'adresse email est obligatoire.",
            'email.email' => "L'adresse email n'est pas valide.",
            'phone.required_if' => "Le numéro de téléphone est obligatoire.",
            'password.required' => "Le mot de passe est obligatoire.",
        ]);

        try {
            DB::beginTransaction();

            $loginType = $request->login_type;

            if ($loginType === 'email') {
                $user = User::where('email', $request->email)->first();
            } else {
                $phone = preg_replace('/[^0-9]/', '', $request->phone);
                if (strlen($phone) !== 10 || !preg_match('/^01\d{8}$/', $phone)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Le numéro de téléphone n\'est pas valide.',
                        'errors' => [
                            'phone' => ['Le numéro de téléphone doit être un numéro béninois valide commençant par 01 (ex: 0100000000)']
                        ]
                    ], 422);
                }
                $user = User::where('telephone', $phone)->first();
            }

            if (!$user || !Hash::check($request->password, $user->password)) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Identifiants incorrects',
                    'errors' => [
                        $loginType === 'email' ? 'email' : 'phone' => ['Les identifiants fournis sont incorrects.']
                    ]
                ], 401);
            }

            // Générer le code OTP
            $verificationCode = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $verificationToken = Str::random(60);
            $cacheKey = 'verification_' . hash('sha256', $verificationToken);

            Cache::put($cacheKey, [
                'user_id' => $user->id,
                'code' => $verificationCode,
                'attempts' => 0,
                'created_at' => now()->timestamp,
            ], now()->addMinutes(10));

            if ($loginType === 'email') {
                // Envoyer OTP par email
                try {
                    $userName = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? ''));
                    Mail::to($user->email)->send(new VerificationCodeMail($verificationCode, $userName));
                } catch (Exception $e) {
                    DB::rollBack();
                    Log::error('Erreur lors de l\'envoi de l\'email : ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Erreur lors de l\'envoi du code de vérification. Veuillez réessayer plus tard.',
                    ], 500);
                }

                session([
                    'verification_token' => $verificationToken,
                    'verification_email' => $user->email,
                    'verification_expires_at' => now()->addMinutes(10)
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'requires_verification' => true,
                    'email' => $this->maskEmail($user->email),
                    'message' => 'Un code de vérification a été envoyé à votre adresse email.',
                ]);
            } else {
                // Pour téléphone, OTP généré mais non envoyé (selon votre logique)
                session([
                    'verification_token' => $verificationToken,
                    'verification_phone' => $user->telephone,
                    'verification_expires_at' => now()->addMinutes(10)
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'requires_verification' => true,
                    'message' => 'Un code de vérification a été généré pour votre téléphone.',
                ]);
            }

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la connexion : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->except('password')
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue, veuillez réessayer plus tard.',
            ], 500);
        }
    }

    /**
     * Vérifier le code OTP et connecter l'utilisateur
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:5',
        ], [
            'code.required' => 'Le code de vérification est requis.',
            'code.size' => 'Le code doit contenir exactement 5 chiffres.',
        ]);

        try {
            $verificationToken = session('verification_token');

            if (!$verificationToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session de vérification invalide ou expirée. Veuillez réessayer de vous connecter.',
                ], 400);
            }

            $cacheKey = 'verification_' . hash('sha256', $verificationToken);
            $verificationData = Cache::get($cacheKey);

            if (!$verificationData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le code a expiré ou est invalide. Veuillez redémarrer le processus de connexion.',
                ], 400);
            }

            if (($verificationData['attempts'] ?? 0) >= 5) {
                Cache::forget($cacheKey);
                return response()->json([
                    'success' => false,
                    'message' => 'Trop de tentatives échouées. Veuillez redémarrer le processus de connexion.',
                ], 429);
            }

            if ($verificationData['code'] !== $request->code) {
                $verificationData['attempts'] = ($verificationData['attempts'] ?? 0) + 1;
                $remainingAttempts = 5 - $verificationData['attempts'];

                Cache::put($cacheKey, $verificationData, now()->addMinutes(10));

                return response()->json([
                    'success' => false,
                    'message' => $remainingAttempts > 0
                        ? "Code incorrect. Il vous reste {$remainingAttempts} tentative(s)."
                        : 'Trop de tentatives échouées. Veuillez redémarrer le processus de connexion.',
                ], 400);
            }

            $user = User::find($verificationData['user_id']);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non trouvé.',
                ], 404);
            }

            Auth::login($user);

            // Enregistrer le log de connexion
            UserLog::create([
                'user_id' => $user->id,
                'action' => 'Connecté',
            ]);

            Cache::forget($cacheKey);

            return response()->json([
                'success' => true,
                'message' => 'Connexion réussie',
                'user' => $user,
            ]);

        } catch (Exception $e) {
            Log::error('Erreur lors de la vérification du code OTP : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la vérification du code. Veuillez réessayer.',
            ], 500);
        }
    }

    /**
     * Renvoyer le code OTP
     */
    public function resendOtp(Request $request)
    {
        try {
            $verificationToken = session('verification_token');

            if (!$verificationToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session de vérification invalide ou expirée. Veuillez réessayer de vous connecter.',
                ], 400);
            }

            $cacheKey = 'verification_' . hash('sha256', $verificationToken);
            $verificationData = Cache::get($cacheKey);

            if (!$verificationData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session de vérification expirée. Veuillez redémarrer le processus de connexion.',
                ], 400);
            }

            $user = User::find($verificationData['user_id']);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non trouvé.',
                ], 404);
            }

            $newCode = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);

            $verificationData['code'] = $newCode;
            $verificationData['attempts'] = 0;
            $verificationData['created_at'] = now()->timestamp;

            Cache::put($cacheKey, $verificationData, now()->addMinutes(10));

            try {
                $userName = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? ''));
                Mail::to($user->email)->send(new VerificationCodeMail($newCode, $userName));

                return response()->json([
                    'success' => true,
                    'message' => 'Un nouveau code de vérification a été envoyé à votre adresse email.',
                    'verification_token' => $verificationToken,
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi du nouvel email : ' . $e->getMessage());

                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de l\'envoi du nouveau code. Veuillez réessayer plus tard.',
                ], 500);
            }

        } catch (Exception $e) {
            Log::error('Erreur lors du renvoi du code OTP : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du renvoi du code. Veuillez réessayer.',
            ], 500);
        }
    }

    /**
     * Masquer une partie de l'email pour l'affichage
     */
    public static function maskEmail($email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $email;
        }

        list($username, $domain) = explode('@', $email);
        $length = strlen($username);
        $masked = $username[0] . str_repeat('*', max(2, $length - 2)) . substr($username, -1);

        return $masked . '@' . $domain;
    }

    public function logout(Request $request)
    {
        try {
            $user = Auth::user();
            if ($user) {
                UserLog::create([
                    'user_id' => $user->id,
                    'action' => 'Déconnecté',
                ]);
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'success' => true,
                'message' => 'Déconnexion réussie.'
            ]);
        } catch (Exception $e) {
            Log::error("Erreur lors de la déconnexion : " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur, impossible de se déconnecter.'
            ], 500);
        }
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot');
    }

    public function sendResetLinkEmail(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'login_type' => 'required|in:email,phone',
                'email' => 'required_if:login_type,email|email|exists:users,email',
                'phone' => 'required_if:login_type,phone|exists:users,telephone'
            ], [
                'email.required_if' => 'L\'adresse email est requise',
                'email.email' => 'Veuillez entrer une adresse email valide',
                'email.exists' => 'Aucun utilisateur trouvé avec cette adresse email',
                'phone.required_if' => 'Le numéro de téléphone est requis',
                'phone.exists' => 'Aucun utilisateur trouvé avec ce numéro de téléphone',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs du formulaire',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = null;
            if ($request->login_type === 'email') {
                $user = User::where('email', $request->email)->first();
                $token = Str::random(60);
                DB::table('password_resets')->updateOrInsert(
                    ['email' => $user->email],
                    ['token' => Hash::make($token), 'created_at' => now()]
                );
                $user->sendPasswordResetNotification($token);
                return response()->json([
                    'success' => true,
                    'message' => 'Un lien de réinitialisation a été envoyé à votre adresse email.'
                ]);
            } else {
                $user = User::where('telephone', $request->phone)->first();
                $otp = rand(100000, 999999);
                DB::table('password_resets')->updateOrInsert(
                    ['email' => $user->email],
                    ['token' => $otp, 'created_at' => now()]
                );
                return response()->json([
                    'success' => true,
                    'redirect' => route('verify.otp.form'),
                    'message' => 'Un code de vérification a été envoyé à votre numéro de téléphone.'
                ]);
            }

        } catch (Exception $e) {
            Log::error('Erreur lors de l\'envoi du lien de réinitialisation: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue. Veuillez réessayer plus tard.'
            ], 500);
        }
    }
}
