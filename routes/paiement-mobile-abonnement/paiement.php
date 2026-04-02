<?php

use App\Http\Controllers\PaiementAbonnementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes PawaPay - Intégration Mobile Money
| Services concernés : PawaPay.io
|--------------------------------------------------------------------------
| Table de paiement : paiements_souscriptions
| Callback : /pawapay/callback
|--------------------------------------------------------------------------
*/

// =============================================================================
// ROUTES PAWAPAY - INTÉGRATION MOBILE MONEY (PUBLIC - SANS AUTH)
// =============================================================================
Route::prefix('pawapay')->name('pawapay.')->group(function () {
    
    // ==========================================
    // OPÉRATEURS MOBILE MONEY
    // ==========================================
    // Récupère la liste des opérateurs disponibles (M-Pesa, Airtel Money, etc.)
    // GET /pawapay/operators
    Route::get('/operators', [PaiementAbonnementController::class, 'getOperators'])->name('operators');
    
    // ==========================================
    // WEBHOOK PAWAPAY (PUBLIC - SANS AUTH)
    // ==========================================
    // Reçoit les notifications asynchrones de PawaPay (confirmation/échec)
    // POST /pawapay/callback
    Route::post('/callback', [PaiementAbonnementController::class, 'webhookPawaPay'])->name('callback');
    
    // ==========================================
    // STATUT DES TRANSACTIONS PAWAPAY
    // ==========================================
    // Vérifie le statut d'une transaction via sa référence
    // GET /pawapay/status/{reference}
    Route::get('/status/{reference}', [PaiementAbonnementController::class, 'checkPawaPayStatus'])->name('status');
    
    // ==========================================
    // HEALTH CHECK
    // ==========================================
    // Vérifie si l'API PawaPay est accessible
    // GET /pawapay/health
    Route::get('/health', [PaiementAbonnementController::class, 'pawaPayHealth'])->name('health');
});