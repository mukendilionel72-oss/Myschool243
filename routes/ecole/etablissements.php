<?php

use App\Http\Controllers\SuperAdmin\EtablissementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de gestion des établissements
| Tables concernées : etablissements
|--------------------------------------------------------------------------
*/

Route::prefix('etablissements')->name('etablissements.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [EtablissementController::class, 'index'])->name('index');
    
    Route::get('/search', [EtablissementController::class, 'search'])->name('search');
    
    Route::get('/stats', [EtablissementController::class, 'stats'])->name('stats');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/create', [EtablissementController::class, 'create'])->name('create');
    
    Route::post('/store', [EtablissementController::class, 'store'])->name('store');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [EtablissementController::class, 'show'])->name('show');
    
    Route::get('/details/{id}', [EtablissementController::class, 'details'])->name('details');
    
    // ==========================================
    // ÉDITION
    // ==========================================
    Route::get('/edit/{id}', [EtablissementController::class, 'edit'])->name('edit');
    
    Route::put('/update/{id}', [EtablissementController::class, 'update'])->name('update');
    
    Route::put('/update-speed/{etablissement}', [EtablissementController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ACTIONS INDIVIDUELLES
    // ==========================================
    Route::post('/activate/{id}', [EtablissementController::class, 'activate'])->name('activate');
    
    Route::post('/deactivate/{id}', [EtablissementController::class, 'deactivate'])->name('deactivate');
    
    // ==========================================
    // ACTIONS DE MASSE
    // ==========================================
    Route::post('/mass-activate', [EtablissementController::class, 'massActivate'])->name('mass.activate');
    
    Route::post('/mass-deactivate', [EtablissementController::class, 'massDeactivate'])->name('mass.deactivate');
    
    // ==========================================
    // SUPPRESSION
    // ==========================================
    Route::delete('/delete/{id}', [EtablissementController::class, 'delete'])->name('delete');
    
    // ==========================================
    // EXPORT
    // ==========================================
    Route::get('/export/pdf', [EtablissementController::class, 'exportPdf'])->name('export.pdf');
    
    Route::get('/export/csv', [EtablissementController::class, 'exportCsv'])->name('export.csv');
    
    // ==========================================
    // HISTORIQUE ET ARCHIVES
    // ==========================================
    Route::get('/historique', [EtablissementController::class, 'historique'])->name('historique');
    
    Route::get('/search-archive', [EtablissementController::class, 'searchArchive'])->name('search.archive');
    
    Route::post('/restore/{id}', [EtablissementController::class, 'restore'])->name('restore');
});