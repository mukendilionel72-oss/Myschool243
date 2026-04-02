<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PourcentagesController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des pourcentages
| Tables concernées : pourcentages_general
|--------------------------------------------------------------------------
*/

Route::prefix('pourcentages')->name('pourcentages.')->group(function () {
    
    // ==========================================
    // ACCUEIL
    // ==========================================
    Route::get('/', [PourcentagesController::class, 'index'])->name('index');
    
    // ==========================================
    // POURCENTAGES GÉNÉRAUX
    // ==========================================
    Route::get('/generaux', [PourcentagesController::class, 'listeGeneraux'])->name('generaux');
    Route::get('/general/{id}', [PourcentagesController::class, 'showGeneral'])->name('show.general');
    Route::get('/generaux/filtrer', [PourcentagesController::class, 'filtrerGeneraux'])->name('generaux.filtrer');
    
    // ==========================================
    // POURCENTAGES PAR MATIÈRE
    // ==========================================
    Route::get('/matieres', [PourcentagesController::class, 'listeMatieres'])->name('matieres');
    Route::get('/matiere/{id}', [PourcentagesController::class, 'showMatiere'])->name('show.matiere');
    Route::get('/matieres/filtrer', [PourcentagesController::class, 'filtrerMatieres'])->name('matieres.filtrer');
    
    // ==========================================
    // RECALCUL
    // ==========================================
    Route::post('/recalculer/{eleve_id}/{periode_id}', [PourcentagesController::class, 'recalculer'])->name('recalculer');
    
    // ==========================================
    // EXPORT
    // ==========================================
    Route::get('/export', [PourcentagesController::class, 'export'])->name('export');
});