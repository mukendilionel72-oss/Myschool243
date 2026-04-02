<?php
// routes/profil.php

use App\Http\Controllers\Admin\ProfilController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes du Profil Utilisateur
|--------------------------------------------------------------------------
*/

Route::prefix('profil')->name('profil.')->group(function () {
    
    /**
     * Page d'édition du profil
     * GET /profil
     */
    Route::get('/', [ProfilController::class, 'edit'])
        ->name('edit')
        ->middleware('auth');
    
    /**
     * Mise à jour du profil
     * PUT /profil/update
     */
    Route::put('/update', [ProfilController::class, 'update'])
        ->name('update')
        ->middleware('auth');
    
    /**
     * Suppression de la photo (AJAX)
     * DELETE /profil/photo
     */
    Route::delete('/photo', [ProfilController::class, 'deletePhoto'])
        ->name('photo.delete')
        ->middleware('auth');
});