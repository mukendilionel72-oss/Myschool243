<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrScolairesController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des frais scolaires
| Tables concernées : frscolaire
|--------------------------------------------------------------------------
*/

Route::prefix('frais-scolaires')->name('frais-scolaires.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [FrScolairesController::class, 'index'])->name('index');
    
    Route::get('/search', [FrScolairesController::class, 'search'])->name('search');
    
    Route::get('/stats', [FrScolairesController::class, 'stats'])->name('stats');
    
    Route::get('/export', [FrScolairesController::class, 'export'])->name('export');
    
    Route::get('/tranches', [FrScolairesController::class, 'getTranches'])->name('tranches');
    
    // ==========================================
    // CRÉATION SIMPLE
    // ==========================================
    Route::get('/create', [FrScolairesController::class, 'create'])->name('create');
    
    Route::post('/store', [FrScolairesController::class, 'store'])->name('store');
    
    // ==========================================
    // CRÉATION MULTIPLE
    // ==========================================
    Route::get('/create-multiple', [FrScolairesController::class, 'createMultiple'])->name('create.multiple');
    
    Route::post('/store-multiple', [FrScolairesController::class, 'storeMultiple'])->name('store.multiple');
    
    Route::get('/multiple-success/{batchId}', [FrScolairesController::class, 'multipleSuccess'])->name('multiple.success');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [FrScolairesController::class, 'show'])->name('show');
    
    // ==========================================
    // ÉDITION SIMPLE
    // ==========================================
    Route::get('/edit/{id}', [FrScolairesController::class, 'edit'])->name('edit');
    
    Route::put('/update/{frscolaire}', [FrScolairesController::class, 'update'])->name('update');
    
    Route::put('/speed/{frscolaire}', [FrScolairesController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ÉDITION MULTIPLE
    // ==========================================
    Route::get('/edit-multiple', [FrScolairesController::class, 'editMultiple'])->name('edit.multiple');
    
    Route::put('/update-multiple', [FrScolairesController::class, 'updateMultiple'])->name('update.multiple');
    
    Route::get('/multiple-update-success/{batchId}', [FrScolairesController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::post('/desactiver/{frscolaire}', [FrScolairesController::class, 'desactiver'])->name('desactiver');
    
    Route::post('/reactiver/{frscolaire}', [FrScolairesController::class, 'reactiver'])->name('reactiver');
    
    Route::post('/mass-desactiver', [FrScolairesController::class, 'massDesactiver'])->name('mass.desactiver');
    
    Route::post('/mass-reactivater', [FrScolairesController::class, 'massReactiver'])->name('mass.reactiver');
    
    Route::post('/duplicate/{id}', [FrScolairesController::class, 'duplicate'])->name('duplicate');
    
    Route::delete('/delete/{frscolaire}', [FrScolairesController::class, 'delete'])->name('delete');
    
    // ==========================================
    // HISTORIQUE
    // ==========================================
    Route::get('/historique', [FrScolairesController::class, 'historique'])->name('historique');
});