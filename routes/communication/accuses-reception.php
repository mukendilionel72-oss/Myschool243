<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccuseReceptionController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des accusés de réception
| Tables concernées : accuses_reception
|--------------------------------------------------------------------------
*/

Route::prefix('accuses')->name('accuses.')->middleware(['auth'])->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [AccuseReceptionController::class, 'index'])->name('index');
    
    // ==========================================
    // STATISTIQUES
    // ==========================================
    Route::get('/statistiques', [AccuseReceptionController::class, 'statistiques'])->name('statistiques');
    Route::get('/non-lus', [AccuseReceptionController::class, 'nonLus'])->name('non-lus');
    
    // ==========================================
    // ACTIONS SUR UN ACCUSÉ
    // ==========================================
    Route::get('/{id}', [AccuseReceptionController::class, 'show'])->name('show');
    Route::put('/{id}/marquer-lu', [AccuseReceptionController::class, 'marquerLu'])->name('marquer-lu');
    Route::delete('/{id}', [AccuseReceptionController::class, 'delete'])->name('delete');
    
    // ==========================================
    // ACTIONS DE MASSE
    // ==========================================
    Route::post('/marquer-tout-lu', [AccuseReceptionController::class, 'marquerToutLu'])->name('marquer-tout-lu');
});