<?php

use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\EtablissementController;
use App\Http\Controllers\SuperAdmin\FactureController;
use App\Http\Controllers\SuperAdmin\PermissionController;
use App\Http\Controllers\SuperAdmin\PlanController;
use App\Http\Controllers\SuperAdmin\PlateformeController;
use App\Http\Controllers\SuperAdmin\SouscriptionController;
use App\Http\Controllers\SuperAdmin\StatistiqueController;
use App\Http\Controllers\SuperAdmin\UtilisateurController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTES SUPER ADMIN - GESTION DE LA PLATEFORME SAAS
|--------------------------------------------------------------------------
| Tables concernées : etablissements, plans, souscriptions, factures, 
|                     paiements_souscriptions, coupons, utilisateurs, plateforme
|--------------------------------------------------------------------------
*/

Route::prefix('super-admin')->name('super-admin.')->middleware(['auth', CheckRole::class . ':super_admin'])
    ->group(function () {

    // ==========================================
    // 1. DASHBOARD
    // ==========================================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');

    // ==========================================
    // 2. PLATEFORME
    // ==========================================
    Route::prefix('plateforme')->name('plateforme.')->group(function () {
        Route::get('/', [PlateformeController::class, 'index'])->name('index');
        Route::get('/create', [PlateformeController::class, 'create'])->name('create');
        Route::post('/store', [PlateformeController::class, 'store'])->name('store');
        Route::get('/show/{id}', [PlateformeController::class, 'show'])->name('show');
        Route::get('/edit/{id}', [PlateformeController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PlateformeController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [PlateformeController::class, 'destroy'])->name('destroy');
    });

    // ==========================================
    // 3. ÉTABLISSEMENTS
    // ==========================================
    Route::prefix('etablissements')->name('etablissements.')->group(function () {
        
        // --- LISTE ET RECHERCHE ---
        Route::get('/', [EtablissementController::class, 'index'])->name('index');
        Route::get('/search', [EtablissementController::class, 'search'])->name('search');
        Route::get('/stats', [EtablissementController::class, 'stats'])->name('stats');
        
        // --- CRÉATION MANUELLE ---
        Route::get('/create', [EtablissementController::class, 'create'])->name('create');
        Route::post('/store', [EtablissementController::class, 'store'])->name('store');
        
        // --- CONSULTATION ---
        Route::get('/show/{id}', [EtablissementController::class, 'show'])->name('show');
        
        // --- ACTIONS DE GESTION ---
        Route::put('/suspendre/{id}', [EtablissementController::class, 'suspendre'])->name('suspendre');
        Route::put('/activer/{id}', [EtablissementController::class, 'activer'])->name('activer');
        
        // --- GESTION DES DEMANDES D'INSCRIPTION ---
        Route::prefix('demandes')->name('demandes.')->group(function () {
            
            // Statistiques
            Route::get('/stats', [EtablissementController::class, 'demandesStats'])->name('stats');
            
            // Consultation
            Route::get('/{id}', [EtablissementController::class, 'showDemande'])->name('show');
            Route::get('/{id}/show-documents', [EtablissementController::class, 'showDocuments'])->name('show-documents');
            Route::get('/{id}/documents-urls', [EtablissementController::class, 'getDocumentsUrls'])->name('documents-urls');
            
            // Téléchargement
            Route::get('/{id}/documents', [EtablissementController::class, 'downloadDocuments'])->name('documents');
            Route::get('/{id}/document/{index}', [EtablissementController::class, 'downloadDocument'])->name('document');
            Route::get('/{id}/logo', [EtablissementController::class, 'downloadLogo'])->name('download-logo');
            Route::get('/{id}/agrement', [EtablissementController::class, 'downloadAgrement'])->name('download-agrement');
            Route::get('/{id}/statuts', [EtablissementController::class, 'downloadStatuts'])->name('download-statuts');
            
            // Actions
            Route::put('/{id}/valider', [EtablissementController::class, 'validerDemande'])->name('valider');
            Route::put('/{id}/refuser', [EtablissementController::class, 'refuserDemande'])->name('refuser');
            Route::delete('/{id}', [EtablissementController::class, 'destroyDemand'])->name('destroy');
            
            // Création d'établissement depuis demande
            Route::get('/{id}/creer-etablissement', [EtablissementController::class, 'createFromDemand'])->name('create-from-demand');
            Route::post('/store-from-demand', [EtablissementController::class, 'storeFromDemand'])->name('store-from-demand');
        });
    });

    // ==========================================
    // 4. PLANS D'ABONNEMENT
    // ==========================================
    Route::prefix('plans')->name('plans.')->group(function () {
        
        // --- LISTE ET RECHERCHE ---
        Route::get('/', [PlanController::class, 'index'])->name('index');
        Route::get('/search', [PlanController::class, 'search'])->name('search');
        Route::get('/stats', [PlanController::class, 'stats'])->name('stats');
        Route::get('/export', [PlanController::class, 'export'])->name('export');
        
        // --- CRÉATION (simple et multiple) ---
        Route::get('/create', [PlanController::class, 'create'])->name('create');
        Route::post('/store', [PlanController::class, 'store'])->name('store');
        Route::get('/create-multiple', [PlanController::class, 'createMultiple'])->name('create.multiple');
        Route::post('/store-multiple', [PlanController::class, 'storeMultiple'])->name('store.multiple');
        Route::get('/multiple-success/{batchId}', [PlanController::class, 'multipleSuccess'])->name('multiple.success');
        
        // --- CONSULTATION ---
        Route::get('/show/{id}', [PlanController::class, 'show'])->name('show');
        
        // --- ÉDITION (simple et multiple) ---
        Route::get('/edit/{id}', [PlanController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PlanController::class, 'update'])->name('update');
        Route::get('/edit-multiple', [PlanController::class, 'editMultiple'])->name('edit.multiple');
        Route::put('/update-multiple', [PlanController::class, 'updateMultiple'])->name('update.multiple');
        Route::get('/multiple-update-success/{batchId}', [PlanController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
        
        // --- ACTIONS DE MASSE ---
        Route::put('/mass-activate', [PlanController::class, 'massActivate'])->name('mass.activate');
        Route::put('/mass-deactivate', [PlanController::class, 'massDeactivate'])->name('mass.deactivate');
        
        // --- ACTIONS RAPIDES (AJAX) ---
        Route::put('/toggle-actif/{id}', [PlanController::class, 'toggleActif'])->name('toggle-actif');
        Route::put('/toggle-populaire/{id}', [PlanController::class, 'togglePopulaire'])->name('toggle-populaire');
        Route::put('/toggle-visible/{id}', [PlanController::class, 'toggleVisible'])->name('toggle-visible');
        Route::post('/update-speed/{id}', [PlanController::class, 'updateSpeed'])->name('update-speed');
        
        // --- DUPLICATION ---
        Route::post('/duplicate/{id}', [PlanController::class, 'duplicate'])->name('duplicate');
        
        // --- API ---
        Route::get('/get-options', [PlanController::class, 'getOptions'])->name('get-options');
        
        // --- SUPPRESSION (SOFT DELETE) ---
        Route::delete('/delete/{id}', [PlanController::class, 'delete'])->name('delete');
        Route::post('/restore/{id}', [PlanController::class, 'restore'])->name('restore');
        Route::delete('/force-delete/{id}', [PlanController::class, 'forceDelete'])->name('force-delete');
    });

    // ==========================================
    // 5. SOUSCRIPTIONS
    // ==========================================
    Route::prefix('souscriptions')->name('paiements-souscriptions.')->group(function () {
        
        // --- LISTE ET RECHERCHE ---
        Route::get('/', [SouscriptionController::class, 'index'])->name('index');
        Route::get('/active', [SouscriptionController::class, 'active'])->name('active');
        Route::get('/expired', [SouscriptionController::class, 'expired'])->name('expired');
        Route::get('/suspended', [SouscriptionController::class, 'suspended'])->name('suspended');
        Route::get('/trial', [SouscriptionController::class, 'trial'])->name('trial');
        Route::get('/search', [SouscriptionController::class, 'search'])->name('search');
        
        // --- EXPORT ---
        Route::get('/export/{type}', [SouscriptionController::class, 'export'])->name('export');
        
        // --- CONSULTATION ---
        Route::get('/show/{id}', [SouscriptionController::class, 'show'])->name('show');
        Route::get('/history/{id}', [SouscriptionController::class, 'history'])->name('history');
        
        // --- ACTIONS SUR LA SOUSCRIPTION ---
        Route::put('/suspendre/{id}', [SouscriptionController::class, 'suspendre'])->name('suspendre');
        Route::put('/activer/{id}', [SouscriptionController::class, 'activer'])->name('activer');
        Route::put('/resilier/{id}', [SouscriptionController::class, 'resilier'])->name('resilier');
        Route::put('/reactiver/{id}', [SouscriptionController::class, 'reactiver'])->name('reactiver');
        Route::put('/changer-plan/{id}', [SouscriptionController::class, 'changerPlan'])->name('changer-plan');
        Route::post('/prolonger/{id}', [SouscriptionController::class, 'prolonger'])->name('prolonger');
        
        // --- NOTIFICATIONS ---
        Route::post('/send-reminder/{id}', [SouscriptionController::class, 'sendReminder'])->name('send-reminder');
        Route::post('/send-invoice/{id}', [SouscriptionController::class, 'sendInvoice'])->name('send-invoice');
        
        // --- STATISTIQUES ---
        Route::get('/expiring-soon', [SouscriptionController::class, 'expiringSoon'])->name('expiring-soon');
          Route::get('/get-expiring-soon', [SouscriptionController::class, 'getExpiringSoon'])->name('get-expiring-soon');
        // --- ACTIONS MASSIVES ---
        Route::post('/generate-monthly-invoices', [SouscriptionController::class, 'generateMonthlyInvoices'])->name('generate-monthly-invoices');
        Route::post('/check-expired', [SouscriptionController::class, 'checkExpired'])->name('check-expired');
    });

// ==========================================
// 6. FACTURES
// ==========================================
Route::prefix('factures')->name('factures.')->group(function () {
    
    // --- LISTE ET RECHERCHE ---
    Route::get('/', [FactureController::class, 'index'])->name('index');
    Route::get('/impayees', [FactureController::class, 'impayees'])->name('impayees');
    Route::get('/payees', [FactureController::class, 'payees'])->name('payees');
    Route::get('/en-retard', [FactureController::class, 'enRetard'])->name('en-retard');
    Route::get('/par-mois/{mois}/{annee}', [FactureController::class, 'parMois'])->name('par-mois');
    
    // --- EXPORT ---
    Route::get('/export/{type}', [FactureController::class, 'export'])->name('export');
    
    // --- CRÉATION ---
    Route::get('/create', [FactureController::class, 'create'])->name('create');
    Route::post('/store', [FactureController::class, 'store'])->name('store');
    Route::post('/generate-monthly', [FactureController::class, 'generateMonthly'])->name('generate-monthly');
    
    // --- CONSULTATION ---
    Route::get('/show/{id}', [FactureController::class, 'show'])->name('show');
     Route::get('/verifier/{id}', [FactureController::class, 'verifier'])->name('verifier');
    Route::get('/preview/{id}', [FactureController::class, 'preview'])->name('preview'); // ✅ AJOUTER CETTE ROUTE
    Route::get('/pdf/{id}', [FactureController::class, 'generatePdf'])->name('pdf');
    Route::get('/download/{id}', [FactureController::class, 'download'])->name('download');
    
    // --- ACTIONS ---
    Route::put('/marquer-payee/{id}', [FactureController::class, 'marquerPayee'])->name('marquer-payee');
    Route::put('/marquer-impayee/{id}', [FactureController::class, 'marquerImpayee'])->name('marquer-impayee');
    Route::put('/annuler/{id}', [FactureController::class, 'annuler'])->name('annuler');
    Route::post('/envoyer/{id}', [FactureController::class, 'envoyer'])->name('envoyer');
    Route::post('/relancer/{id}', [FactureController::class, 'relancer'])->name('relancer');
    
    // --- STATISTIQUES ---
    Route::get('/stats/global', [FactureController::class, 'globalStats'])->name('stats.global');
    Route::get('/stats/monthly', [FactureController::class, 'monthlyStats'])->name('stats.monthly');
});
    // ==========================================
    // 7. PAIEMENTS SOUSCRIPTIONS
    // ==========================================
    Route::prefix('paiements')->name('paiements.')->group(function () {
        
        // --- LISTE ET RECHERCHE ---
        Route::get('/', [SouscriptionController::class, 'paiements'])->name('index');
        Route::get('/search', [SouscriptionController::class, 'paiements'])->name('search');
        
        // --- CONSULTATION ---
        Route::get('/show/{id}', [SouscriptionController::class, 'showPaiement'])->name('show');
        
        // --- ACTIONS ---
        Route::put('/valider/{id}', [SouscriptionController::class, 'validerPaiement'])->name('valider');
        Route::put('/annuler/{id}', [SouscriptionController::class, 'annulerPaiement'])->name('annuler');
        
        // --- EXPORT ---
        Route::get('/export/{type}', [SouscriptionController::class, 'exportPaiements'])->name('export');
        
        // --- STATISTIQUES ---
        Route::get('/stats', [SouscriptionController::class, 'paiements'])->name('stats');
    });

    // ==========================================
    // 8. STATISTIQUES GLOBALES
    // ==========================================
    Route::prefix('statistiques')->name('statistiques.')->group(function () {
        Route::get('/', [StatistiqueController::class, 'index'])->name('index');
        Route::get('/croissance', [StatistiqueController::class, 'croissance'])->name('croissance');
        Route::get('/financier', [StatistiqueController::class, 'financier'])->name('financier');
        Route::get('/retention', [StatistiqueController::class, 'retention'])->name('retention');
        Route::get('/export', [StatistiqueController::class, 'export'])->name('export');
        Route::get('/export/pdf', [StatistiqueController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export/excel', [StatistiqueController::class, 'exportExcel'])->name('export.excel');
    });

    // ==========================================
    // 9. UTILISATEURS
    // ==========================================
    Route::prefix('utilisateurs')->name('utilisateurs.')->group(function () {
        
        // --- LISTE ET RECHERCHE ---
        Route::get('/', [UtilisateurController::class, 'index'])->name('index');
        Route::get('/search', [UtilisateurController::class, 'search'])->name('search');
        Route::get('/admins', [UtilisateurController::class, 'admins'])->name('admins');
        Route::get('/profile', [UtilisateurController::class, 'profile'])->name('profile');
        
        // --- CRÉATION ---
        Route::get('/create', [UtilisateurController::class, 'create'])->name('create');
        Route::post('/store', [UtilisateurController::class, 'store'])->name('store');
        
        // --- ÉDITION ---
        Route::get('/edit/{id}', [UtilisateurController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UtilisateurController::class, 'update'])->name('update');
        Route::patch('/update-password/{id}', [UtilisateurController::class, 'updatePassword'])->name('update-password');
        Route::patch('/update-profile', [UtilisateurController::class, 'updateProfile'])->name('update-profile');
        
        // --- ACTIONS INDIVIDUELLES ---
        Route::put('/activer/{id}', [UtilisateurController::class, 'activer'])->name('activer');
        Route::put('/desactiver/{id}', [UtilisateurController::class, 'desactiver'])->name('desactiver');
        
        // --- ACTIONS DE MASSE ---
        Route::put('/mass-activate', [UtilisateurController::class, 'massActivate'])->name('mass-activate');
        Route::put('/mass-deactivate', [UtilisateurController::class, 'massDeactivate'])->name('mass-deactivate');
        
        // --- ROUTES AJAX POUR MODALS ---
        Route::get('/get-user/{id}', [UtilisateurController::class, 'show'])->name('get-user');
        Route::get('/edit-user/{id}', [UtilisateurController::class, 'edit'])->name('edit-user');
        Route::put('/update-user/{id}', [UtilisateurController::class, 'update'])->name('update-user');
        Route::patch('/update-password-ajax/{id}', [UtilisateurController::class, 'updatePassword'])->name('update-password-ajax');
        Route::put('/activer-ajax/{id}', [UtilisateurController::class, 'activer'])->name('activer-ajax');
        Route::put('/desactiver-ajax/{id}', [UtilisateurController::class, 'desactiver'])->name('desactiver-ajax');
        Route::get('/refresh-table', [UtilisateurController::class, 'refreshTable'])->name('refresh-table');
    });

    // ==========================================
    // 10. PERMISSIONS
    // ==========================================
    Route::prefix('permissions')->name('permissions-utilisateurs.')->group(function () {
        
        // --- LISTE ---
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        
        // --- ROUTES AJAX ---
        Route::get('/get-assign-data/{userId}', [PermissionController::class, 'getAssignData'])->name('get-assign-data');
        Route::get('/refresh-admins', [PermissionController::class, 'refreshAdmins'])->name('refresh-admins');
        Route::get('/refresh-permissions', [PermissionController::class, 'refreshPermissions'])->name('refresh-permissions');
        
        // --- CRÉATION DES PERMISSIONS ---
        Route::post('/seed', [PermissionController::class, 'seed'])->name('seed');
        
        // --- ASSIGNATION DES PERMISSIONS ---
        Route::get('/assign/{userId}', [PermissionController::class, 'assignForm'])->name('assign.form');
        Route::post('/assign/{userId}', [PermissionController::class, 'assign'])->name('assign');
        
        // --- CONSULTATION ---
        Route::get('/user/{userId}', [PermissionController::class, 'userPermissions'])->name('user');
    });

    // ==========================================
    // 11. ACTIONS MASSIVES GLOBALES
    // ==========================================
    Route::prefix('mass-actions')->name('mass-actions.')->group(function () {
        Route::post('/generate-monthly-invoices', [SouscriptionController::class, 'generateMonthlyInvoices'])->name('generate-monthly-invoices');
        Route::post('/send-payment-reminders', [FactureController::class, 'sendPaymentReminders'])->name('send-payment-reminders');
        Route::post('/check-expired-subscriptions', [SouscriptionController::class, 'checkExpired'])->name('check-expired');
    });



    // ==========================================
    // 12. ADMINISTRATEURS D'ÉCOLE
    // ==========================================
    Route::prefix('admins-ecole')->name('admins-ecole.')->group(function () {
        Route::get('/', [UtilisateurController::class, 'schoolAdminsIndex'])->name('index');
        Route::get('/get-all', [UtilisateurController::class, 'getAllSchoolAdmins'])->name('get-all');
        Route::get('/by-etablissement/{id}', [UtilisateurController::class, 'getSchoolAdminsByEtablissement'])->name('by-etablissement');
    });

});