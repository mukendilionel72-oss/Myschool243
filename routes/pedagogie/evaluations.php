<?php
// routes/pedagogie/evaluations.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EvaluationsController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des évaluations
| Tables concernées : evaluations, notes
|--------------------------------------------------------------------------
*/

Route::prefix('evaluations')->name('evaluations.')->group(function () {
    
    // ==========================================
    // ROUTES DE LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [EvaluationsController::class, 'index'])->name('index');
    Route::get('/search', [EvaluationsController::class, 'search'])->name('search');
    Route::get('/stats', [EvaluationsController::class, 'stats'])->name('stats');
    
    // ==========================================
    // ROUTES DE CRÉATION
    // ==========================================
    Route::get('/create', [EvaluationsController::class, 'create'])->name('create');
    Route::get('/create-multiple', [EvaluationsController::class, 'createMultiple'])->name('create.multiple'); // 👈 AJOUTER CETTE LIGNE
    Route::post('/', [EvaluationsController::class, 'store'])->name('store');
    Route::post('/multiple', [EvaluationsController::class, 'storeMultiple'])->name('store.multiple');
    
    // ==========================================
    // ROUTES DE MODIFICATION
    // ==========================================
    Route::get('/edit-multiple', [EvaluationsController::class, 'editMultiple'])->name('edit.multiple');
    Route::put('/update-multiple', [EvaluationsController::class, 'updateMultiple'])->name('update.multiple');
    Route::get('/{id}/edit', [EvaluationsController::class, 'edit'])->name('edit');
    Route::put('/{id}', [EvaluationsController::class, 'update'])->name('update');
    Route::post('/{id}/speed', [EvaluationsController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ROUTES DE CONSULTATION
    // ==========================================
    Route::get('/{id}', [EvaluationsController::class, 'show'])->name('show');
    
    // ==========================================
    // ROUTES DE SUPPRESSION
    // ==========================================
    Route::delete('/{id}', [EvaluationsController::class, 'delete'])->name('delete');
    Route::delete('/multiple/delete', [EvaluationsController::class, 'deleteMultiple'])->name('delete.multiple');
    
    // ==========================================
    // ROUTES DE GESTION DES NOTES
    // ==========================================
    Route::get('/{id}/notes', [EvaluationsController::class, 'saisieNotes'])->name('notes');
    Route::post('/{id}/notes', [EvaluationsController::class, 'storeNotes'])->name('notes.store');
    
    // ==========================================
    // ROUTES D'EXPORT
    // ==========================================
    Route::get('/export/csv', [EvaluationsController::class, 'export'])->name('export');
});