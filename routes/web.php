<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\BovinController;
use App\Http\Controllers\BovinExportController;
use App\Http\Controllers\FermeController;
use App\Http\Controllers\FermeExportController;
use App\Http\Controllers\UserControlleur;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SanitaireController;
use App\Http\Controllers\TraitementController;
use App\Http\Controllers\VaccinationController;
use App\Http\Controllers\PerformancesController;
use App\Http\Controllers\DonneesController;
use App\Http\Controllers\PrivacyController;
/*
|--------------------------------------------------------------------------
| Routes NON AUTHENTIFIÉES
|--------------------------------------------------------------------------
*/



Route::middleware('guest')->group(function () {


    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/mot-de-passe-oublie', [AuthController::class, 'showForgotPasswordForm'])
        ->name('forgot.password');

    Route::post('/mot-de-passe-oublie', [AuthController::class, 'sendResetLinkEmail'])
        ->name('forgot.submit');

    Route::get('/verification-otp', function (Request $request) {

        if ($request->has('email')) {
            session(['verification_email' => $request->query('email')]);
        }

        if (!session('verification_token')) {
            return redirect()->route('login');
        }

        if (now()->gt(session('verification_expires_at'))) {
            return redirect()->route('login')
                ->with('error', 'La session de vérification a expiré.');
        }

        return view('auth.verify-otp', [
            'maskedEmail' => AuthController::maskEmail(session('verification_email'))
        ]);
    })->name('verify.otp.form');

    Route::post('/verification-otp', [AuthController::class, 'verifyOtp'])
        ->name('verify.otp');

    Route::post('/renvoyer-otp', [AuthController::class, 'resendOtp'])
        ->name('resend.otp');
});


/*
|--------------------------------------------------------------------------
| Routes AUTHENTIFIÉES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Routes de confidentialité (accessibles sans authentification)
    Route::get('/privacy', [PrivacyController::class, 'index'])->name('privacy.index');
    Route::get('/privacy/children', [PrivacyController::class, 'children'])->name('privacy.children');
    // Fermes
    Route::get('/accueil', [FermeController::class, 'index'])->name('home');
    Route::get('/fermes', [FermeController::class, 'index'])->name('fermes.index');
    Route::get('/fermes/{ferme}', [FermeController::class, 'show'])->name('fermes.show');
    Route::post('/fermes/export', [FermeController::class, 'export'])->name('fermes.export');
    Route::delete('/fermes/{ferme}', [FermeController::class, 'destroy'])->name('fermes.destroy');

    // Bovins
    Route::get('/bovins/{bovin}', [BovinController::class, 'show'])->name('bovins.show');
    Route::get('/logs', [LogController::class, 'index'])->name('pages.logs.index');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    Route::get('/users', [UserControlleur::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [UserControlleur::class, 'show'])->name('users.show');
    Route::delete('/users/{id}', [UserControlleur::class, 'destroy'])->name('users.destroy');

    //Gestion des roles et permissions
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.update-permissions');
    Route::get('/roles/{roles}', [RoleController::class, 'show'])->name('roles.show');
    Route::get('/roles/{roles}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{roles}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{roles}', [RoleController::class, 'destroy'])->name('roles.destroy');
    Route::post('/roles/export', [RoleController::class, 'export'])->name('roles.export');


    Route::post('/users', [UserControlleur::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserControlleur::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserControlleur::class, 'update'])->name('users.update');
    Route::post('/users/{id}/reset-password', [UserControlleur::class, 'resetPassword'])->name('users.reset-password');
    Route::post('/users/export', [UserControlleur::class, 'export'])
        ->name('users.export');

    // Déconnexion
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');
    Route::get('/sanitaires', [SanitaireController::class, 'index'])
        ->name('pages.sanitaires.index');

    Route::post('/sanitaires', [SanitaireController::class, 'store'])->name('sanitaires.store');
    Route::post('/vaccinations', [VaccinationController::class, 'store'])->name('vaccinations.store');
    Route::post('/traitements', [TraitementController::class, 'store'])->name('traitements.store');

    Route::get('/bovins/{id}/details', [BovinController::class, 'details'])->name('pages.bovins.details');
    Route::put('/bovins/{id}', [BovinController::class, 'update'])->name('bovins.update');
    Route::get('/bovins/{id}/download', [BovinController::class, 'download'])->name('bovins.download');

    // Vaccinations
    Route::get('/bovins/{id}/vaccinations', [SanitaireController::class, 'vaccinations'])->name('pages.sanitaires.vaccinations');
    Route::get('/bovins/{id}/traitements', [SanitaireController::class, 'traitements'])->name('pages.sanitaires.traitements');
    Route::get('/bovins/{id}/maladies', [SanitaireController::class, 'maladies'])->name('pages.sanitaires.maladies');

    // Performances zootechniques
    Route::get('/performances-zootechniques', [PerformancesController::class, 'index'])
        ->name('pages.performances.index');

    Route::get('/performances/fermes/{ferme}/bovins', [PerformancesController::class, 'showbovins'])
        ->name('pages.performances.bovin');

    Route::get('/performances/bovins/{bovin}', [PerformancesController::class, 'showPerformances'])
        ->name('performances.show');

    Route::post('/fermes/export', [FermeExportController::class, 'export'])
        ->name('fermes.export')
        ->middleware('auth');


    Route::post('/bovins/export', [BovinExportController::class, 'export'])
        ->name('bovins.export')
        ->middleware('auth');

    Route::get('/donnees', [DonneesController::class, 'index'])
        ->name('donnees.index');


    Route::get('/donnees/{id}', [DonneesController::class, 'show'])
        ->name('donnees.show');


    Route::fallback(function () {
        return response()->view('errors.404', [], 404);
    });
});
