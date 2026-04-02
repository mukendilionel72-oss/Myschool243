<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Routes de connexion personnalisées
|--------------------------------------------------------------------------
*/

// Page de login - accessible à tous (le contrôleur gère la redirection)
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

// Traitement du formulaire de connexion
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.attempt');

// Page d'oubli de mot de passe
Route::get('/mot-de-passe-oublie', [LoginController::class, 'showForgotForm'])
    ->name('password.request');

// Traitement de la demande de réinitialisation
Route::post('/mot-de-passe-oublie', [LoginController::class, 'sendResetLink'])
    ->name('password.email');

// Page de réinitialisation du mot de passe
Route::get('/reinitialiser-mot-de-passe/{token}', [LoginController::class, 'showResetForm'])
    ->name('password.reset');

// Traitement de la réinitialisation
Route::post('/reinitialiser-mot-de-passe', [LoginController::class, 'reset'])
    ->name('password.update');