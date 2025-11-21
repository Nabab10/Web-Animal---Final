<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/', [AuthController::class, 'login'])->name('login.submit');
});


Route::middleware('auth')->group(function () {
    Route::get('/acceuil', [HomeController::class, 'index'])->name('home');
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');
});
