<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

// Routes pour les utilisateurs non authentifiés
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    //Mot de passe oublié
    Route::get('/mot-de-passe-oublie', [AuthController::class, 'showForgotPasswordForm'])->name('forgot.password');
      Route::post('/mot-de-passe-oublie', [AuthController::class, 'sendResetLinkEmail'])->name('forgot.submit');
    
    // Vérification OTP
    Route::get('/verification-otp', function (\Illuminate\Http\Request $request) {
        // Si l'email est fourni dans l'URL, on le stocke en session
        if ($request->has('email')) {
            $email = $request->query('email');
            session(['verification_email' => $email]);
        }
        
        if (!session('verification_token')) {
            return redirect()->route('login');
        }
        if (now()->gt(session('verification_expires_at'))) {
            return redirect()->route('login')->with('error', 'La session de vérification a expiré. Veuillez vous reconnecter.');
        }
        
        return view('auth.verify-otp', [
            'maskedEmail' => AuthController::maskEmail(session('verification_email'))
        ]);
    })->name('verify.otp.form');

    
    Route::post('/verification-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp');
    Route::post('/renvoyer-otp', [AuthController::class, 'resendOtp'])->name('resend.otp');
});

// Routes pour les utilisateurs authentifiés
Route::middleware('auth')->group(function () {
    Route::get('/acceuil', [HomeController::class, 'index'])->name('home');
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');
});

// Redirection par défaut
Route::redirect('/home', '/acceuil');
Route::redirect('/dashboard', '/acceuil');
