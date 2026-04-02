<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RapportFinanceController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des rapports financiers
| Tables concernées : paiements, frais, devises
|--------------------------------------------------------------------------
*/

Route::prefix('rapports-finance')->name('rapports-finance.')->group(function () {
    
    // ==========================================
    // ACCUEIL
    // ==========================================
    Route::get('/', [RapportFinanceController::class, 'index'])->name('index');
    
    // ==========================================
    // EXPORTS
    // ==========================================
    Route::get('/export/{type}/pdf', [RapportFinanceController::class, 'exportPdf'])->name('export.pdf');
    
    Route::get('/export/{type}/csv', [RapportFinanceController::class, 'exportCsv'])->name('export.csv');
    
    // EXPORT EXCEL PROFESSIONNEL
    Route::post('/excel-professionnel', [RapportFinanceController::class, 'exporterRapportProfessionnel'])->name('excel-professionnel');
    
    // PRÉVISUALISATION DANS UN MODAL
    Route::post('/preview-pdf', [RapportFinanceController::class, 'previewRapportPdf'])->name('preview-pdf');
    
    // TÉLÉCHARGEMENT PDF
    Route::post('/telecharger-pdf', [RapportFinanceController::class, 'telechargerRapportPdf'])->name('telecharger-pdf');
    
    // EXPORT FRAIS EXCEL
    Route::post('/frais/exporter-excel', [RapportFinanceController::class, 'exporterFraisExcel'])->name('frais.exporter-excel');
    
    // ==========================================
    // IMPRESSION
    // ==========================================
    Route::get('/paiements/print-selected', [RapportFinanceController::class, 'printSelectedPaiements'])->name('paiements.print-selected');
    
    // ==========================================
    // GÉNÉRATION DE RAPPORTS
    // ==========================================
    Route::post('/generer-rapport-ajax', [RapportFinanceController::class, 'genererRapportAjax'])->name('generer-rapport-ajax');
    
    Route::get('/exporter-rapport-pdf', [RapportFinanceController::class, 'exporterRapportPdf'])->name('exporter-rapport-pdf');
    
    Route::get('/apercu-rapport', [RapportFinanceController::class, 'apercuRapport'])->name('apercu-rapport');
    
    // ==========================================
    // AUTOCOMPLETE
    // ==========================================
    Route::get('/autocomplete-eleves', [RapportFinanceController::class, 'autocompleteEleves'])->name('autocomplete-eleves');
    
});