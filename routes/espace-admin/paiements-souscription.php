<?php
// routes/admin/paiement-abonnement.php

use App\Http\Controllers\PaiementAbonnementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTES ADMIN ÉCOLE - PAIEMENT D'ABONNEMENT
|--------------------------------------------------------------------------
| Tables concernées : souscriptions, factures, paiements_souscriptions
|--------------------------------------------------------------------------
*/

Route::prefix('paiement-abonnement')->name('paiement-abonnement.')->group(function () {
    
    // ==========================================
    // 1. PAGE PRINCIPALE DE PAIEMENT
    // ==========================================
    // Affiche la page avec les options (1, 3, 6, 12 mois)
    // GET /admin/paiement-abonnement/{souscriptionId?}
    Route::get('/{souscriptionId?}', [PaiementAbonnementController::class, 'index'])->name('index');
    
    // ==========================================
    // 2. INITIATION DU PAIEMENT
    // ==========================================
    // Crée la référence et redirige vers le mode de paiement choisi
    // POST /admin/paiement-abonnement/initier
    Route::post('/initier', [PaiementAbonnementController::class, 'initier'])->name('initier');
    
    // ==========================================
    // 3. PAGES DE PAIEMENT (GET)
    // ==========================================
    // Mobile Money (PawaPay)
    // GET /admin/paiement-abonnement/mobile-money/{reference}/{montant}/{telephone}/{operateur}
    Route::get('/mobile-money/{reference}/{montant}/{telephone}/{operateur}', 
        [PaiementAbonnementController::class, 'mobileMoney'])->name('mobile-money');
    
    // Carte Bancaire
    // GET /admin/paiement-abonnement/carte-bancaire/{reference}/{montant}
    Route::get('/carte-bancaire/{reference}/{montant}', 
        [PaiementAbonnementController::class, 'carteBancaire'])->name('carte-bancaire');
    
    // Virement Bancaire
    // GET /admin/paiement-abonnement/transfert/{reference}/{montant}
    Route::get('/transfert/{reference}/{montant}', 
        [PaiementAbonnementController::class, 'transfert'])->name('transfert');
    
    // ==========================================
    // 4. VÉRIFICATION DE PAIEMENT (AJAX)
    // ==========================================
    // Vérifie le statut d'un paiement en attente
    // GET /admin/paiement-abonnement/verifier/{reference}
    Route::get('/verifier/{reference}', [PaiementAbonnementController::class, 'verifierStatut'])->name('verifier');
    
    // ==========================================
    // 5. WEBHOOK DE CONFIRMATION (AUTRES PROVIDERS)
    // ==========================================
    // Reçoit la confirmation du fournisseur de paiement (M-Pesa, Airtel, etc.)
    // POST /admin/paiement-abonnement/webhook/{provider}
    Route::post('/webhook/{provider}', [PaiementAbonnementController::class, 'webhook'])->name('webhook');
    
    // ==========================================
    // 6. HISTORIQUE DES PAIEMENTS
    // ==========================================
    // Affiche tous les paiements effectués par l'école
    // GET /admin/paiement-abonnement/historique
    Route::get('/historique', [PaiementAbonnementController::class, 'historique'])->name('historique');
    
    // ==========================================
    // 7. TÉLÉCHARGEMENT DU REÇU
    // ==========================================
    // Télécharge le reçu d'un paiement au format PDF
    // GET /admin/paiement-abonnement/recu/{paiementId}
    Route::get('/recu/{paiementId}', [PaiementAbonnementController::class, 'downloadReceipt'])->name('recu');
});