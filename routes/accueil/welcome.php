<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Public\DemandeInscriptionController;

/*
|--------------------------------------------------------------------------
| Routes des offres et inscription (PUBLIQUES - sans authentification)
| Tables concernées : plans, inscriptions_etablissements_attente
|--------------------------------------------------------------------------
*/

Route::prefix('offres')->name('offres.')->group(function () {
    
    // ==========================================
    // LISTE DES PLANS
    // ==========================================
    Route::get('/plans', [WelcomeController::class, 'plans'])->name('plans');
    
    // ==========================================
    // DÉTAIL D'UN PLAN
    // ==========================================
    Route::get('/plan/{id}', [WelcomeController::class, 'planDetail'])->name('plan.detail');
    
    // ==========================================
    // FORMULAIRE DE SOUMISSION PRINCIPAL
    // ==========================================
    Route::get('/inscription', [DemandeInscriptionController::class, 'index'])->name('inscription');
    
    // ==========================================
    // TRAITEMENT AVEC DOCUMENTS (LOGO, AGRÉMENT, STATUTS)
    // ==========================================
    Route::post('/soumettre', [DemandeInscriptionController::class, 'soumettre'])->name('soumettre');
    
    // ==========================================
    // TÉLÉCHARGEMENT DU FORMULAIRE PDF
    // ==========================================
    Route::get('/formulaire/telecharger', [WelcomeController::class, 'genererFormulairePDF'])->name('formulaire.pdf');
    
    // ==========================================
    // PAGE DE REMERCIEMENT
    // ==========================================
    Route::get('/merci', [DemandeInscriptionController::class, 'merci'])->name('merci');
});

/*
|--------------------------------------------------------------------------
| Routes API (PUBLIQUES - sans authentification)
|--------------------------------------------------------------------------
*/

// API pour charger les détails d'un plan (AJAX pour les modals)
Route::get('/api/plan/{id}', [WelcomeController::class, 'getPlanDetails'])->name('api.plan.details');

/*
|--------------------------------------------------------------------------
| Routes de l'accueil ( avec authentification)
| 
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::prefix('accueil')->name('accueil.')->group(function () {
        // ==========================================
        // PAGE D'ACCUEIL PRINCIPALE
        // ==========================================
        Route::get('/', [WelcomeController::class, 'index'])->name('home');
        Route::get('/accueil', [WelcomeController::class, 'index'])->name('index');

        // ==========================================
        // PAGES STATIQUES PUBLIQUES
        // ==========================================
        Route::get('/contact', [WelcomeController::class, 'contact'])->name('contact');
        Route::get('/ecole', [WelcomeController::class, 'ecole'])->name('ecole');
        Route::get('/admission', [WelcomeController::class, 'admission'])->name('admission');
        Route::get('/pedagogie', [WelcomeController::class, 'pedagogie'])->name('pedagogie');
        Route::get('/actualites', [WelcomeController::class, 'actu'])->name('actu');
        Route::get('/communication', [WelcomeController::class, 'communication'])->name('communication');
        Route::get('/calendrier-scolaire', [WelcomeController::class, 'calendrier'])->name('calendrier');
        Route::get('/programmes-scolaires', [WelcomeController::class, 'programme'])->name('programme');
        Route::get('/annuaire-scolaire', [WelcomeController::class, 'annuaire'])->name('annuaire');

    });

});
/*
|--------------------------------------------------------------------------
| Routes protégées par authentification
| Tables concernées : utilisateurs, etc.
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    
    // ==========================================
    // DASHBOARD APRÈS CONNEXION
    // ==========================================
    Route::get('/dashboard', [WelcomeController::class, 'dashboard'])->name('dashboard');
    
    // ==========================================
    // STATISTIQUES ET TABLEAUX DE BORD
    // ==========================================
    Route::get('/statistiques', [WelcomeController::class, 'statistiques'])->name('statistiques');
    Route::get('/recherche', [WelcomeController::class, 'recherche'])->name('recherche');
    Route::post('/action-rapide', [WelcomeController::class, 'actionRapide'])->name('action-rapide');
    
    // ==========================================
    // WIDGETS POUR LE DASHBOARD
    // ==========================================
    Route::get('/widget/calendrier', [WelcomeController::class, 'widgetCalendrier'])->name('widget.calendrier');
    Route::get('/widget/derniers-eleves', [WelcomeController::class, 'widgetDerniersEleves'])->name('widget.derniers-eleves');
    Route::get('/widget/statistiques-rapides', [WelcomeController::class, 'widgetStatistiquesRapides'])->name('widget.statistiques-rapides');
});

/*
|--------------------------------------------------------------------------
| Routes de redirection et fallback
|--------------------------------------------------------------------------
*/

// Redirection des anciennes routes vers les nouvelles
Route::redirect('/offres/inscription/soumettre', '/offres/soumettre', 301);
Route::redirect('/offres/inscription-multiple', '/offres/inscription', 301);

// Route de fallback pour les pages non trouvées
Route::fallback(function () {
    return redirect()->route('home');
});