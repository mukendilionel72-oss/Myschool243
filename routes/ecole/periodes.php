<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeriodesScolairesController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des périodes scolaires
| Tables concernées : periodes_scolaires
|--------------------------------------------------------------------------
*/

Route::prefix('periodes-scolaires')->name('periodes-scolaires.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [PeriodesScolairesController::class, 'index'])->name('index');
    
    Route::get('/search', [PeriodesScolairesController::class, 'search'])->name('search');
    
    Route::get('/quick-filter', [PeriodesScolairesController::class, 'quickFilter'])->name('quick-filter');
    
    Route::get('/stats', [PeriodesScolairesController::class, 'stats'])->name('stats');
    
    Route::get('/for-annee-scolaire', [PeriodesScolairesController::class, 'getForAnneeScolaire'])->name('for-annee-scolaire');
    
    // ==========================================
    // CRÉATION SIMPLE
    // ==========================================
    Route::get('/create', [PeriodesScolairesController::class, 'create'])->name('create');
    
    Route::post('/', [PeriodesScolairesController::class, 'store'])->name('store');
    
    // ==========================================
    // CRÉATION MULTIPLE
    // ==========================================
    Route::get('/create-multiple', [PeriodesScolairesController::class, 'createMultiple'])->name('create-multiple');
    
    Route::post('/store-multiple', [PeriodesScolairesController::class, 'storeMultiple'])->name('store.multiple');
    
    Route::get('/multiple-success/{batchId}', [PeriodesScolairesController::class, 'multipleSuccess'])->name('multiple.success');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/{id}/details', [PeriodesScolairesController::class, 'getDetails'])->name('details');
    
    Route::get('/{id}', [PeriodesScolairesController::class, 'show'])->name('show');
    
    // ==========================================
    // ÉDITION SIMPLE
    // ==========================================
    Route::get('/{id}/edit', [PeriodesScolairesController::class, 'edit'])->name('edit');
    
    Route::put('/{id}', [PeriodesScolairesController::class, 'update'])->name('update');
    
    Route::post('/update-speed/{periodeScolaire}', [PeriodesScolairesController::class, 'updateSpeed'])->name('update-speed');
    
    // ==========================================
    // ÉDITION MULTIPLE
    // ==========================================
    Route::get('/edit-multiple', [PeriodesScolairesController::class, 'editMultiple'])->name('edit-multiple');
    
    Route::put('/update-multiple', [PeriodesScolairesController::class, 'updateMultiple'])->name('update.multiple');
    
    Route::get('/multiple-update-success/{batchId}', [PeriodesScolairesController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
    
    // ==========================================
    // ACTIONS (INDIVIDUELLES)
    // ==========================================
    Route::post('/{periodeScolaire}/activer', [PeriodesScolairesController::class, 'activer'])->name('activer');
    
    Route::post('/{periodeScolaire}/cloturer', [PeriodesScolairesController::class, 'cloturer'])->name('cloturer');
    
    Route::post('/{periodeScolaire}/archiver', [PeriodesScolairesController::class, 'archiver'])->name('archiver');
    
    Route::post('/{periodeScolaire}/restaurer', [PeriodesScolairesController::class, 'restaurer'])->name('restaurer');
    
    Route::delete('/{id}', [PeriodesScolairesController::class, 'delete'])->name('delete');
    
    // ==========================================
    // GÉNÉRATION DES PÉRIODES
    // ==========================================
    Route::post('/generer', [PeriodesScolairesController::class, 'genererPeriodes'])->name('generer');
    
    // ==========================================
    // HISTORIQUE
    // ==========================================
    Route::get('/historique', [PeriodesScolairesController::class, 'historique'])->name('historique');
    
    // ==========================================
    // EXPORT
    // ==========================================
    Route::get('/export/csv', [PeriodesScolairesController::class, 'export'])->name('export');
});