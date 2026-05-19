<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FermeController;
use App\Http\Controllers\Api\BovinController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProvenanceController;


// Auth publiques
Route::post('/login', [AuthController::class, 'login'])->name('api.auth.login');
Route::post('/verify-code', [AuthController::class, 'verifyCode'])->name('api.auth.verify-code');
Route::post('/resend-code', [AuthController::class, 'resendCode'])->name('api.auth.resend-code');

// Auth protégée
Route::middleware('auth:api')->prefix('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
    Route::get('/me', [AuthController::class, 'me'])->name('api.auth.me');
});

// Utilisateurs protégés
Route::middleware('auth:api')->prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('api.users.index');
});

// Provenances protégées
Route::middleware('auth:api')->prefix('provenances')->group(function () {
    Route::get('/', [ProvenanceController::class, 'index'])->name('api.provenances.index');
});

// Fermes protégées
Route::middleware('auth:api')->prefix('fermes')->group(function () {
    Route::post('/', [FermeController::class, 'store'])->name('api.fermes.store');
    Route::get('/', [FermeController::class, 'index'])->name('api.fermes.index');
    Route::get('/{id}/bovins', [BovinController::class, 'index'])->name('api.fermes.bovins.index');
    Route::put('/{id}', [FermeController::class, 'update'])->name('api.fermes.update');
    Route::patch('/{id}', [FermeController::class, 'update'])->name('api.fermes.patch');
});

// Bovins protégés
Route::middleware('auth:api')->prefix('bovins')->group(function () {
    Route::post('/', [BovinController::class, 'store'])->name('api.bovins.store');
    Route::get('fermes/{fermeId}/bovins/search', [BovinController::class, 'search']);
    // Route::get('/{bovinId}/vaccinations', [VaccinationController::class, 'index'])->name('api.bovins.vaccinations.index');
    // Route::post('/{bovinId}/vaccinations', [VaccinationController::class, 'store'])->name('api.bovins.vaccinations.store');
    // Route::get('/{bovinId}/traitements', [TraitementController::class, 'index'])->name('api.bovins.traitements.index');
    // Route::post('/{bovinId}/traitements', [TraitementController::class, 'store'])->name('api.bovins.traitements.store');
    // Route::get('/{bovinId}/sanitaires', [SanitaireController::class, 'index'])->name('api.bovins.sanitaires.index');
    // Route::post('/{bovinId}/sanitaires', [SanitaireController::class, 'store'])->name('api.bovins.sanitaires.store');
    // Route::get('/{bovinId}/mouvements', [MouvementController::class, 'index'])->name('api.mouvements.index');
});

// Route::middleware('auth:api')->post('/mouvements', [MouvementController::class, 'store'])->name('api.mouvements.store');

Route::get('/test', function () {
    return response()->json(['message' => 'API OK']);
});

