<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatieresController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des matières
| Tables concernées : matieres
|--------------------------------------------------------------------------
*/

Route::prefix('matieres')->name('matieres.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [MatieresController::class, 'index'])->name('index');
    Route::get('/search', [MatieresController::class, 'search'])->name('search');
    Route::get('/stats', [MatieresController::class, 'stats'])->name('stats');
    Route::get('/export', [MatieresController::class, 'export'])->name('export');
    
    // ==========================================
    // CRÉATION SIMPLE
    // ==========================================
    Route::get('/create', [MatieresController::class, 'create'])->name('create');
    Route::post('/store', [MatieresController::class, 'store'])->name('store');
    
    // ==========================================
    // CRÉATION MULTIPLE
    // ==========================================
    Route::get('/create-multiple', [MatieresController::class, 'createMultiple'])->name('create.multiple');
    Route::post('/store-multiple', [MatieresController::class, 'storeMultiple'])->name('store.multiple');
    Route::get('/multiple-success/{batchId}', [MatieresController::class, 'multipleSuccess'])->name('multiple.success');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [MatieresController::class, 'show'])->name('show');
    
    // ==========================================
    // ÉDITION SIMPLE
    // ==========================================
    Route::get('/edit/{id}', [MatieresController::class, 'edit'])->name('edit');
    Route::put('/update/{matiere}', [MatieresController::class, 'update'])->name('update');
    Route::put('/speed/{matiere}', [MatieresController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ÉDITION MULTIPLE
    // ==========================================
    Route::get('/edit-multiple', [MatieresController::class, 'editMultiple'])->name('edit.multiple');
    Route::put('/update-multiple', [MatieresController::class, 'updateMultiple'])->name('update.multiple');
    Route::get('/multiple-update-success/{batchId}', [MatieresController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::put('/archiver/{matiere}', [MatieresController::class, 'archiver'])->name('archiver');
    Route::put('/reactiver/{matiere}', [MatieresController::class, 'reactiver'])->name('reactiver');
    Route::put('/mass-archive', [MatieresController::class, 'massArchive'])->name('mass.archive');
    Route::put('/mass-reactivate', [MatieresController::class, 'massReactivate'])->name('mass.reactivate');
    Route::post('/duplicate/{id}', [MatieresController::class, 'duplicate'])->name('duplicate');
    Route::delete('/delete/{matiere}', [MatieresController::class, 'delete'])->name('delete');
    
    // ==========================================
    // HISTORIQUE
    // ==========================================
    Route::get('/historique', [MatieresController::class, 'historique'])->name('historique');
});