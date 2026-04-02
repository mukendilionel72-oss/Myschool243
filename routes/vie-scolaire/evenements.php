<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EvenementsController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des événements
| Tables concernées : evenements
|--------------------------------------------------------------------------
*/

Route::prefix('evenements')->name('evenements.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [EvenementsController::class, 'index'])->name('index');
    Route::get('/search', [EvenementsController::class, 'search'])->name('search');
    Route::get('/quick-filter', [EvenementsController::class, 'quickFilter'])->name('quick-filter');
    Route::get('/stats', [EvenementsController::class, 'stats'])->name('stats');
    Route::get('/get-for-periode', [EvenementsController::class, 'getForPeriode'])->name('get-for-periode');
    
    // ==========================================
    // CRÉATION SIMPLE
    // ==========================================
    Route::get('/create', [EvenementsController::class, 'create'])->name('create');
    Route::post('/', [EvenementsController::class, 'store'])->name('store');
    
    // ==========================================
    // CRÉATION MULTIPLE
    // ==========================================
    Route::get('/create-multiple', [EvenementsController::class, 'createMultiple'])->name('create-multiple');
    Route::post('/store-multiple', [EvenementsController::class, 'storeMultiple'])->name('store.multiple');
    Route::get('/multiple-success/{batchId}', [EvenementsController::class, 'multipleSuccess'])->name('multiple.success');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/{id}', [EvenementsController::class, 'show'])->name('show');
    
    // ==========================================
    // ÉDITION SIMPLE
    // ==========================================
    Route::get('/{id}/edit', [EvenementsController::class, 'edit'])->name('edit');
    Route::put('/{id}', [EvenementsController::class, 'update'])->name('update');
    Route::post('/update-speed/{evenement}', [EvenementsController::class, 'updateSpeed'])->name('update-speed');
    
    // ==========================================
    // ÉDITION MULTIPLE
    // ==========================================
    Route::get('/edit-multiple', [EvenementsController::class, 'editMultiple'])->name('edit-multiple');
    Route::put('/update-multiple', [EvenementsController::class, 'updateMultiple'])->name('update.multiple');
    Route::get('/multiple-update-success/{batchId}', [EvenementsController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::delete('/{id}', [EvenementsController::class, 'delete'])->name('delete');
    Route::delete('/mass-delete', [EvenementsController::class, 'massDelete'])->name('mass-delete');
    
    // ==========================================
    // HISTORIQUE ET RESTAURATION
    // ==========================================
    Route::get('/historique', [EvenementsController::class, 'historique'])->name('historique');
    Route::post('/{id}/restaurer', [EvenementsController::class, 'restaurer'])->name('restaurer');
    Route::delete('/{id}/force-delete', [EvenementsController::class, 'forceDelete'])->name('force-delete');
});