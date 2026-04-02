<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnneesScolairesController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des années scolaires
| Tables concernées : annees_scolaires
|--------------------------------------------------------------------------
*/

Route::prefix('annees-scolaires')->name('annees-scolaires.')->group(function () {
    
    // ==========================================
    // ROUTES DE LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [AnneesScolairesController::class, 'index'])->name('index');
    
    Route::get('/search', [AnneesScolairesController::class, 'search'])->name('search');
    
    Route::get('/search-archive', [AnneesScolairesController::class, 'searchArchive'])->name('search-archive');
    
    Route::get('/quick-filter', [AnneesScolairesController::class, 'quickFilter'])->name('quick-filter');
    
    Route::get('/stats', [AnneesScolairesController::class, 'stats'])->name('stats');
    
    Route::get('/autocomplete', [AnneesScolairesController::class, 'autocomplete'])->name('autocomplete');
    
    Route::get('/current-year', [AnneesScolairesController::class, 'getCurrentYear'])->name('current-year');
    
    // ==========================================
    // ROUTES DE CRÉATION
    // ==========================================
    Route::get('/create', [AnneesScolairesController::class, 'create'])->name('create');
    
    Route::post('/', [AnneesScolairesController::class, 'store'])->name('store');
    
    // ==========================================
    // ROUTES DE CONSULTATION ET ÉDITION
    // ==========================================
    Route::get('/{id}', [AnneesScolairesController::class, 'show'])->name('show');
    
    Route::get('/{id}/edit', [AnneesScolairesController::class, 'edit'])->name('edit');
    
    Route::put('/{id}', [AnneesScolairesController::class, 'update'])->name('update');
    
    Route::post('/update-speed/{anneeScolaire}', [AnneesScolairesController::class, 'updateSpeed'])->name('update-speed');
    
    Route::delete('/{id}', [AnneesScolairesController::class, 'delete'])->name('delete');
    
    // ==========================================
    // ROUTES D'ACTIONS
    // ==========================================
    Route::post('/{id}/activate', [AnneesScolairesController::class, 'activate'])->name('activate');
    
    Route::post('/{id}/archive', [AnneesScolairesController::class, 'archive'])->name('archive');
    
    Route::post('/{id}/restore', [AnneesScolairesController::class, 'restore'])->name('restore');
    
    // ==========================================
    // ROUTES D'ACTIONS MULTIPLES
    // ==========================================
    Route::post('/mass-archive', [AnneesScolairesController::class, 'massArchive'])->name('mass-archive');
    
    Route::post('/mass-restore', [AnneesScolairesController::class, 'massRestore'])->name('mass-restore');
    
    Route::post('/mass-delete', [AnneesScolairesController::class, 'massDelete'])->name('mass-delete');
    
    Route::post('/generate-next-years', [AnneesScolairesController::class, 'generateNextYears'])->name('generate-next-years');
    
    // ==========================================
    // ROUTES D'EXPORT
    // ==========================================
    Route::get('/export/{type}/pdf', [AnneesScolairesController::class, 'exportPdf'])->name('export.pdf');
    
    Route::get('/export/{type}/csv', [AnneesScolairesController::class, 'exportCsv'])->name('export.csv');
    
    Route::get('/export/{type}/excel', [AnneesScolairesController::class, 'exportExcel'])->name('export.excel');
    
    // ==========================================
    // ROUTES D'HISTORIQUE
    // ==========================================
    Route::get('/historique', [AnneesScolairesController::class, 'historique'])->name('historique');
});