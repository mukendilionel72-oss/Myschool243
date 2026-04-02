<?php
// routes/pedagogie/notes.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotesController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des notes
| Tables concernées : notes
|--------------------------------------------------------------------------
*/

Route::prefix('notes')->name('notes.')->group(function () {
    
    // ==========================================
    // ROUTES DE LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [NotesController::class, 'index'])->name('index');
    Route::get('/search', [NotesController::class, 'search'])->name('search');
    Route::get('/stats', [NotesController::class, 'stats'])->name('stats');
    
    // ==========================================
    // ROUTES DE CRÉATION
    // ==========================================
    Route::get('/create', [NotesController::class, 'create'])->name('create');
    Route::post('/', [NotesController::class, 'store'])->name('store');
    Route::post('/multiple', [NotesController::class, 'storeMultiple'])->name('store.multiple');
    
    // ==========================================
    // ROUTES DE MODIFICATION
    // ==========================================
    Route::get('/{id}/edit', [NotesController::class, 'edit'])->name('edit');
    Route::put('/{id}', [NotesController::class, 'update'])->name('update');
    Route::post('/{id}/speed', [NotesController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ROUTES DE CONSULTATION
    // ==========================================
    Route::get('/{id}', [NotesController::class, 'show'])->name('show');
    
    // ==========================================
    // ROUTES DE SUPPRESSION
    // ==========================================
    Route::delete('/{id}', [NotesController::class, 'delete'])->name('delete');
    Route::delete('/multiple/delete', [NotesController::class, 'deleteMultiple'])->name('delete.multiple');
    
    // ==========================================
    // ROUTES API POUR LE BULLETIN
    // ==========================================
    Route::get('/eleve/notes', [NotesController::class, 'getNotesEleve'])->name('eleve.notes');
    
    // ==========================================
    // ROUTES D'EXPORT
    // ==========================================
    Route::get('/export/csv', [NotesController::class, 'export'])->name('export');
});