<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnseignantsController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des enseignants
| Tables concernées : enseignants
|--------------------------------------------------------------------------
*/

Route::prefix('enseignants')->name('enseignants.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [EnseignantsController::class, 'index'])->name('index');
    Route::get('/search', [EnseignantsController::class, 'search'])->name('search');
    Route::get('/search-archive', [EnseignantsController::class, 'searchArchive'])->name('search.archive');
    Route::get('/quick-filter', [EnseignantsController::class, 'quickFilter'])->name('quick-filter');
    Route::get('/stats', [EnseignantsController::class, 'stats'])->name('stats');
    Route::get('/export', [EnseignantsController::class, 'export'])->name('export');
    
    // ==========================================
    // CRÉATION SIMPLE
    // ==========================================
    Route::get('/create', [EnseignantsController::class, 'create'])->name('create');
    Route::post('/store', [EnseignantsController::class, 'store'])->name('store');
    
    // ==========================================
    // CRÉATION MULTIPLE
    // ==========================================
    Route::get('/create-multiple', [EnseignantsController::class, 'createMultiple'])->name('create.multiple');
    Route::post('/store-multiple', [EnseignantsController::class, 'storeMultiple'])->name('store.multiple');
    Route::get('/multiple-success/{batchId}', [EnseignantsController::class, 'multipleSuccess'])->name('multiple.success');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [EnseignantsController::class, 'show'])->name('show');
    Route::get('/details/{id}', [EnseignantsController::class, 'details'])->name('details');
    
    // ==========================================
    // ÉDITION SIMPLE
    // ==========================================
    Route::get('/edit/{id}', [EnseignantsController::class, 'edit'])->name('edit');
    Route::get('/edit-direct/{id}', [EnseignantsController::class, 'editDirect'])->name('edit.direct');
    Route::put('/update/{enseignant}', [EnseignantsController::class, 'update'])->name('update');
    Route::put('/speed/{enseignant}', [EnseignantsController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ÉDITION MULTIPLE
    // ==========================================
    Route::get('/edit-multiple', [EnseignantsController::class, 'editMultiple'])->name('edit.multiple');
    Route::put('/update-multiple', [EnseignantsController::class, 'updateMultiple'])->name('update.multiple');
    Route::get('/multiple-update-success/{batchId}', [EnseignantsController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
    Route::get('/mass-edit-form/{id}', [EnseignantsController::class, 'massEditForm'])->name('mass.edit.form');
    Route::post('/mass-update', [EnseignantsController::class, 'massUpdate'])->name('mass.update');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::put('/archiver/{enseignant}', [EnseignantsController::class, 'archiver'])->name('archiver');
    Route::put('/reactiver/{enseignant}', [EnseignantsController::class, 'reactiver'])->name('reactiver');
    Route::put('/mass-archive', [EnseignantsController::class, 'massArchive'])->name('mass.archive');
    Route::put('/mass-reactivate', [EnseignantsController::class, 'massReactivate'])->name('mass.reactivate');
    Route::put('/reset-password/{id}', [EnseignantsController::class, 'resetPassword'])->name('reset.password');
    Route::post('/duplicate/{id}', [EnseignantsController::class, 'duplicate'])->name('duplicate');
    Route::delete('/delete/{enseignant}', [EnseignantsController::class, 'destroy'])->name('destroy');
    
    // ==========================================
    // HISTORIQUE
    // ==========================================
    Route::get('/historique', [EnseignantsController::class, 'historique'])->name('historique');
});