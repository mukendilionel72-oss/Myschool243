<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonnesController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des personnes
| Tables concernées : personnes
|--------------------------------------------------------------------------
*/

Route::prefix('personnes')->name('personnes.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [PersonnesController::class, 'index'])->name('index');
    Route::get('/search', [PersonnesController::class, 'search'])->name('search');
    Route::get('/type/{type}', [PersonnesController::class, 'parType'])->name('par-type');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/{id}', [PersonnesController::class, 'show'])->name('show');
    
    // ==========================================
    // PHOTOS
    // ==========================================
    Route::put('/{id}/update-photo', [PersonnesController::class, 'updatePhoto'])->name('update-photo');
    Route::delete('/{id}/delete-photo', [PersonnesController::class, 'deletePhoto'])->name('delete-photo');
});