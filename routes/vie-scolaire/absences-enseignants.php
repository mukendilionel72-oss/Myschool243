<?php
// routes/vie-scolaire/absences-enseignants.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnseignantAbsenceController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des absences des enseignants
| Tables concernées : enseignant_absences
|--------------------------------------------------------------------------
*/

Route::prefix('absences-enseignants')->name('absences-enseignants.')->group(function () {
    
    // ==========================================
    // ROUTES DE LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [EnseignantAbsenceController::class, 'index'])->name('index');
    Route::get('/search', [EnseignantAbsenceController::class, 'search'])->name('search');
    Route::get('/stats', [EnseignantAbsenceController::class, 'stats'])->name('stats');
    
    // ==========================================
    // ROUTES DE CRÉATION
    // ==========================================
    Route::get('/create', [EnseignantAbsenceController::class, 'create'])->name('create');
    Route::post('/', [EnseignantAbsenceController::class, 'store'])->name('store');
    Route::post('/multiple', [EnseignantAbsenceController::class, 'storeMultiple'])->name('store.multiple');
    
    // ==========================================
    // ROUTES DE MODIFICATION
    // ==========================================
    Route::get('/{id}/edit', [EnseignantAbsenceController::class, 'edit'])->name('edit');
    Route::put('/{id}', [EnseignantAbsenceController::class, 'update'])->name('update');
    Route::post('/{id}/speed', [EnseignantAbsenceController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ROUTES DE VALIDATION
    // ==========================================
    Route::post('/{id}/valider', [EnseignantAbsenceController::class, 'valider'])->name('valider');
    Route::post('/{id}/annuler', [EnseignantAbsenceController::class, 'annuler'])->name('annuler');
    
    // ==========================================
    // ROUTES DE CONSULTATION
    // ==========================================
    Route::get('/{id}', [EnseignantAbsenceController::class, 'show'])->name('show');
    
    // ==========================================
    // ROUTES DE SUPPRESSION
    // ==========================================
    Route::delete('/{id}', [EnseignantAbsenceController::class, 'delete'])->name('delete');
    Route::delete('/multiple/delete', [EnseignantAbsenceController::class, 'deleteMultiple'])->name('delete.multiple');
    
    // ==========================================
    // ROUTES DE RAPPORTS
    // ==========================================
    Route::get('/rapport/enseignant', [EnseignantAbsenceController::class, 'rapportParEnseignant'])->name('rapport.enseignant');
    Route::get('/rapport/global', [EnseignantAbsenceController::class, 'rapportGlobal'])->name('rapport.global');
    
    // ==========================================
    // ROUTES D'EXPORT
    // ==========================================
    Route::get('/export/csv', [EnseignantAbsenceController::class, 'export'])->name('export');
});