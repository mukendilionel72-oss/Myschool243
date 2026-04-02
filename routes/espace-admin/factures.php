<?php

use App\Http\Controllers\SuperAdmin\FactureController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes SUPER ADMIN - Gestion des factures
|--------------------------------------------------------------------------
| URL: /dashboard/super-admin/factures
| Middleware: auth, role:SUPER_ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('factures')->name('factures.')->group(function () {
    
    // ==========================================
    // LISTE DES FACTURES
    // ==========================================
    Route::get('/', [FactureController::class, 'index'])->name('index');
    
    // ==========================================
    // DÉTAILS D'UNE FACTURE (AJAX)
    // ==========================================
    Route::get('/show/{id}', [FactureController::class, 'show'])->name('show');
    
    // ==========================================
    // APERÇU DE LA FACTURE (AJAX)
    // ==========================================
    Route::get('/preview/{id}', [FactureController::class, 'preview'])->name('preview');
    
    // ==========================================
    // TÉLÉCHARGER LA FACTURE EN PDF
    // ==========================================
    Route::get('/download/{id}', [FactureController::class, 'download'])->name('download');
    
    // ==========================================
    // IMPRIMER LA FACTURE
    // ==========================================
    Route::get('/print/{id}', [FactureController::class, 'print'])->name('print');
    
    // ==========================================
    // MARQUER UNE FACTURE COMME PAYÉE (AJAX)
    // ==========================================
    Route::post('/{id}/marquer-payee', [FactureController::class, 'marquerPayee'])->name('marquer-payee');
    
    // ==========================================
    // MARQUER UNE FACTURE COMME IMPAYÉE (AJAX)
    // ==========================================
    Route::put('/{id}/marquer-impayee', [FactureController::class, 'marquerImpayee'])->name('marquer-impayee');
    
    // ==========================================
    // ANNULER UNE FACTURE (AJAX)
    // ==========================================
    Route::post('/{id}/annuler', [FactureController::class, 'annuler'])->name('annuler');
    
    // ==========================================
    // RELANCER UNE FACTURE IMPAYÉE (AJAX)
    // ==========================================
    Route::post('/{id}/relancer', [FactureController::class, 'relancer'])->name('relancer');
    
    // ==========================================
    // EXPORTER LES FACTURES (CSV/PDF)
    // ==========================================
    Route::get('/export/{type}', [FactureController::class, 'export'])->name('export');
    
    // ==========================================
    // GÉNÉRER LES FACTURES MENSUELLES (CRON)
    // ==========================================
    Route::post('/generate-monthly', [FactureController::class, 'generateMonthly'])->name('generate-monthly');
    
    // ==========================================
    // STATISTIQUES GLOBALES (AJAX)
    // ==========================================
    Route::get('/global-stats', [FactureController::class, 'globalStats'])->name('global-stats');
    
    // ==========================================
    // STATISTIQUES MENSUELLES (AJAX)
    // ==========================================
    Route::get('/monthly-stats', [FactureController::class, 'monthlyStats'])->name('monthly-stats');
    
    // ==========================================
    // VÉRIFICATION PUBLIQUE D'UNE FACTURE (QR CODE)
    // ==========================================
    Route::get('/verifier/{id}', [FactureController::class, 'verifier'])->name('verifier');
    
    // ==========================================
    // FACTURES IMPAYÉES
    // ==========================================
    Route::get('/impayees', [FactureController::class, 'impayees'])->name('impayees');
    
    // ==========================================
    // FACTURES PAYÉES
    // ==========================================
    Route::get('/payees', [FactureController::class, 'payees'])->name('payees');
    
    // ==========================================
    // FACTURES EN RETARD
    // ==========================================
    Route::get('/en-retard', [FactureController::class, 'enRetard'])->name('en-retard');
    
    // ==========================================
    // FACTURES D'UN MOIS SPÉCIFIQUE
    // ==========================================
    Route::get('/par-mois/{mois}/{annee}', [FactureController::class, 'parMois'])->name('par-mois');
});

/*
|--------------------------------------------------------------------------
| Routes ADMIN ÉCOLE - Gestion des factures de souscription
|--------------------------------------------------------------------------
| URL: /admin/factures-souscription
| Middleware: auth, role:ADMIN_ECOLE
|--------------------------------------------------------------------------
*/

Route::prefix('factures-souscription')->name('factures-souscription.')->group(function () {
    
    // ==========================================
    // LISTE DES FACTURES DE L'ÉTABLISSEMENT
    // ==========================================
    Route::get('/', [FactureController::class, 'indexEcole'])->name('index');
    
    // ==========================================
    // DÉTAILS D'UNE FACTURE (AJAX)
    // ==========================================
    Route::get('/{id}', [FactureController::class, 'showEcole'])->name('show');
    
    // ==========================================
    // APERÇU DE LA FACTURE (AJAX)
    // ==========================================
    Route::get('/preview/{id}', [FactureController::class, 'previewEcole'])->name('preview');
    
    // ==========================================
    // TÉLÉCHARGER LA FACTURE EN PDF
    // ==========================================
    Route::get('/download/{id}', [FactureController::class, 'downloadEcole'])->name('download');
    
    // ==========================================
    // IMPRIMER LA FACTURE
    // ==========================================
    Route::get('/print/{id}', [FactureController::class, 'printEcole'])->name('print');
    
    // ==========================================
    // STATISTIQUES DES FACTURES (AJAX)
    // ==========================================
    Route::get('/stats', [FactureController::class, 'statsEcole'])->name('stats');
    
    // ==========================================
    // VÉRIFICATION PUBLIQUE D'UNE FACTURE (QR CODE)
    // ==========================================
    Route::get('/verifier/{id}', [FactureController::class, 'verifierEcole'])->name('verifier');
});