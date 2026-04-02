<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UtilisateursController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des utilisateurs
| Tables concernées : utilisateurs
|--------------------------------------------------------------------------
*/

Route::prefix('utilisateurs')->name('utilisateurs.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [UtilisateursController::class, 'index'])->name('index');
    Route::get('/search', [UtilisateursController::class, 'search'])->name('search');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/create', [UtilisateursController::class, 'create'])->name('create');
    Route::post('/store', [UtilisateursController::class, 'store'])->name('store');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [UtilisateursController::class, 'show'])->name('show');
    
    // ==========================================
    // ÉDITION
    // ==========================================
    Route::get('/edit/{id}', [UtilisateursController::class, 'edit'])->name('edit');
    Route::put('/update/{utilisateur}', [UtilisateursController::class, 'update'])->name('update');
    Route::put('/speed/{utilisateur}', [UtilisateursController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::put('/activer/{utilisateur}', [UtilisateursController::class, 'activer'])->name('activer');
    Route::put('/desactiver/{utilisateur}', [UtilisateursController::class, 'desactiver'])->name('desactiver');
    Route::post('/{id}/reset-password', [UtilisateursController::class, 'resetPassword'])->name('reset-password');
    Route::delete('/delete/{utilisateur}', [UtilisateursController::class, 'delete'])->name('delete');
    
    // ==========================================
    // PROFIL
    // ==========================================
    Route::get('/profile', [UtilisateursController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [UtilisateursController::class, 'updateProfile'])->name('profile.update');
});