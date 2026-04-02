<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaiementsController;
use App\Http\Controllers\ImpressionController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des paiements
| Tables concernées : paiements
|--------------------------------------------------------------------------
*/

Route::prefix('paiements')->name('paiements.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [PaiementsController::class, 'index'])->name('index');
    
    Route::get('/search', [PaiementsController::class, 'search'])->name('search');
    
    Route::get('/stats', [PaiementsController::class, 'stats'])->name('stats');
    
    Route::get('/export', [PaiementsController::class, 'export'])->name('export');
    
    // ==========================================
    // INFORMATIONS
    // ==========================================
    Route::get('/eleve-info/{eleveId}', [PaiementsController::class, 'getEleveInfo'])->name('eleve.info');
    
    // ==========================================
    // CRÉATION SIMPLE
    // ==========================================
    Route::get('/create', [PaiementsController::class, 'create'])->name('create');
    
    Route::post('/store', [PaiementsController::class, 'store'])->name('store');
    
    // ==========================================
    // CRÉATION MULTIPLE
    // ==========================================
    Route::get('/create-multiple', [PaiementsController::class, 'createMultiple'])->name('create.multiple');
    
    Route::post('/store-multiple', [PaiementsController::class, 'storeMultiple'])->name('store.multiple');
    
    Route::get('/multiple-success/{batchId}', [PaiementsController::class, 'multipleSuccess'])->name('multiple.success');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [PaiementsController::class, 'show'])->name('show');
    
    // ==========================================
    // ÉDITION SIMPLE
    // ==========================================
    Route::get('/edit/{id}', [PaiementsController::class, 'edit'])->name('edit');
    
    Route::put('/update/{paiement}', [PaiementsController::class, 'update'])->name('update');
    
    Route::put('/speed/{paiement}', [PaiementsController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ÉDITION MULTIPLE
    // ==========================================
    Route::get('/edit-multiple', [PaiementsController::class, 'editMultiple'])->name('edit.multiple');
    
    Route::put('/update-multiple', [PaiementsController::class, 'updateMultiple'])->name('update.multiple');
    
    Route::get('/multiple-update-success/{batchId}', [PaiementsController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::post('/annuler/{paiement}', [PaiementsController::class, 'annuler'])->name('annuler');
    
    Route::post('/mass-annuler', [PaiementsController::class, 'massAnnuler'])->name('mass.annuler');
    
    Route::post('/duplicate/{id}', [PaiementsController::class, 'duplicate'])->name('duplicate');
    
    Route::delete('/delete/{paiement}', [PaiementsController::class, 'delete'])->name('delete');
    
    // Route pour vérifier un reçu par QR code
    Route::get('/paiements/verifier/{id}', [PaiementsController::class, 'verifierReçu'])->name('verifier');
    
    // ==========================================
    // REÇUS
    // ==========================================
    Route::get('/recu/{id}', [PaiementsController::class, 'imprimerRecu'])->name('recu');
    
    Route::post('/recus-multiple', [PaiementsController::class, 'imprimerRecusMultiple'])->name('recus.multiple');
    
    // ==========================================
    // VÉRIFICATIONS
    // ==========================================
    Route::get('/verifier-retards', [PaiementsController::class, 'verifierPaiementsEnRetard'])->name('verifier.retards');
});

// ==========================================
// IMPRESSION DES REÇUS - ROUTES DÉDIÉES
// ==========================================
Route::prefix('impression')->name('impression.')->group(function () {
    
    // Impression d'un seul reçu
    Route::get('/recu/{id}', [ImpressionController::class, 'imprimerRecu'])->name('recu');
    
    // Impression de plusieurs reçus
    Route::post('/recus-multiple', [ImpressionController::class, 'imprimerRecusMultiple'])->name('recus.multiple');
    
    // Aperçu des reçus (pour modal)
    Route::post('/recus-preview', [ImpressionController::class, 'apercuRecus'])->name('preview');
});