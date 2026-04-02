<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DevisesController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des devises
| Tables concernées : devises
|--------------------------------------------------------------------------
*/

Route::prefix('devises')->name('devises.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [DevisesController::class, 'index'])->name('index');
    
    Route::get('/search', [DevisesController::class, 'search'])->name('search');
    
    Route::get('/quick-filter', [DevisesController::class, 'quickFilter'])->name('quick.filter');
    
    Route::get('/stats', [DevisesController::class, 'stats'])->name('stats');
    
    Route::get('/base-devise', [DevisesController::class, 'getBaseDevise'])->name('base.devise');
    
    Route::get('/active-devises', [DevisesController::class, 'getActiveDevises'])->name('active.devises');
    
    // ==========================================
    // API PUBLIQUE (sans authentification)
    // ==========================================
    Route::get('/public/active', [DevisesController::class, 'getActiveDevisesPublic'])->name('public.active');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/create', [DevisesController::class, 'create'])->name('create');
    
    Route::post('/store', [DevisesController::class, 'store'])->name('store');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [DevisesController::class, 'show'])->name('show');
    
    Route::get('/details/{id}', [DevisesController::class, 'details'])->name('details');
    
    // ==========================================
    // ÉDITION
    // ==========================================
    Route::get('/edit/{id}', [DevisesController::class, 'edit'])->name('edit');
    
    Route::put('/update/{id}', [DevisesController::class, 'update'])->name('update');
    
    Route::put('/speed/{devise}', [DevisesController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // GESTION DES TAUX
    // ==========================================
    Route::post('/update-taux/{id}', [DevisesController::class, 'updateTaux'])->name('update.taux');
    
    Route::post('/convert', [DevisesController::class, 'convert'])->name('convert');
    
    // ==========================================
    // ACTIONS INDIVIDUELLES
    // ==========================================
    Route::put('/activer/{id}', [DevisesController::class, 'activate'])->name('activate');
    
    Route::put('/desactiver/{id}', [DevisesController::class, 'deactivate'])->name('deactivate');
    
    // ==========================================
    // ACTIONS DE MASSE
    // ==========================================
    Route::post('/mass-activate', [DevisesController::class, 'massActivate'])->name('mass.activate');
    
    Route::post('/mass-deactivate', [DevisesController::class, 'massDeactivate'])->name('mass.deactivate');
    
    // ==========================================
    // SUPPRESSION
    // ==========================================
    Route::delete('/delete/{id}', [DevisesController::class, 'delete'])->name('delete');
    
    // ==========================================
    // EXPORT
    // ==========================================
    Route::get('/export-pdf', [DevisesController::class, 'exportPdf'])->name('export.pdf');
    
    Route::get('/export-csv', [DevisesController::class, 'exportCsv'])->name('export.csv');
    
    // ==========================================
    // HISTORIQUE
    // ==========================================
    Route::get('/historique-taux', [DevisesController::class, 'historiqueTaux'])->name('historique.taux');
    
    Route::get('/historique/{id}', [DevisesController::class, 'historique'])->name('historique');
    
    // ==========================================
    // UTILITAIRES
    // ==========================================
    Route::post('/generate-default', [DevisesController::class, 'generateDefaultDevises'])->name('generate.default');
    
    Route::get('/check-consistency', [DevisesController::class, 'checkConsistency'])->name('check.consistency');
});