<?php

use App\Http\Controllers\Aide\AgentController;
use App\Http\Controllers\EnseignantDashboardController;
use App\Http\Middleware\ChargementPages;
use App\Http\Middleware\CheckActiveUser;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\PaiementAbonnementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Gestion Scolaire
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Routes PawaPay - Intégration Mobile Money
| Services concernés : PawaPay.io
|--------------------------------------------------------------------------
| Table de paiement : paiements_souscriptions
| Callback : /pawapay/callback
|--------------------------------------------------------------------------
*/
require __DIR__.'/paiement-mobile-abonnement/paiement.php';

// =============================================================================
// REDIRECTION DE LA RACINE
// =============================================================================
Route::get('/', function () {
    /** @var \Illuminate\Contracts\Auth\Guard $auth */
    $auth = auth();
    
    if ($auth->check()) {
        return redirect()->route('accueil.index');
    }
    return redirect()->route('login');
})->name('home');

// =============================================================================
// ROUTES D'AUTHENTIFICATION
// =============================================================================
require __DIR__.'/auth/login.php';
require __DIR__.'/auth/logout.php';

// =============================================================================
// ROUTES DES DASHBOARDS PAR RÔLE
// =============================================================================
Route::middleware(['auth', CheckActiveUser::class])->prefix('dashboard')->name('dashboard.')->group(function () {
   
    // =========================================================================
    // DASHBOARD SUPER ADMIN
    // =========================================================================
    require __DIR__ . '/super-admin/superviseur.php';

    // =========================================================================
    // DASHBOARD ADMINISTRATION
    // =========================================================================
    require __DIR__.'/espace-admin/dashboard.php';

    // =========================================================================
    // DASHBOARD PARENT
    // =========================================================================
    require __DIR__ . '/espace-parent/parents.php';

    // =========================================================================
    // DASHBOARD ÉLÈVE
    // =========================================================================
    require __DIR__ . '/espace-eleve/eleves.php';

    // =========================================================================
    // ROUTES DU PROFIL (TOUS LES UTILISATEURS CONNECTÉS)
    // =========================================================================
    require __DIR__.'/espace-admin/profil.php';
    
    // =========================================================================
    // DASHBOARD ENSEIGNANT
    // =========================================================================
    Route::get('/enseignant', [EnseignantDashboardController::class, 'index'])
        ->name('enseignant')
        ->middleware(CheckRole::class . ':enseignant');
});

// =============================================================================
// Notification
// =============================================================================
Route::prefix('accueil')->name('accueil.')->middleware([
    'auth',
    CheckActiveUser::class,
])->group(function () {
    require __DIR__.'/notifications/notif-notifications.php';
});

// =============================================================================
// Notification
// =============================================================================
require __DIR__.'/accueil/welcome.php';

// =============================================================================
// ROUTES D'administration protétégées et réservées à l'administration
// =============================================================================
Route::middleware(['auth', CheckActiveUser::class, ChargementPages::class, CheckRole::class . ':admin,direction,secretaire,comptable,censeur,prefet,bibliothecaire,administration'])->prefix('admin')->name('admin.')->group(function () {
    
    // ÉCOLE - Structure de base
    require __DIR__.'/ecole/etablissements.php';
    require __DIR__.'/ecole/annees-scolaires.php';
    require __DIR__.'/ecole/trimestres-semestres.php';
    require __DIR__.'/ecole/periodes.php';
    require __DIR__.'/ecole/niveaux-sections-options.php';
    
    // INSCRIPTIONS
    require __DIR__.'/inscriptions/inscriptions.php';
    require __DIR__.'/inscriptions/eleves.php';
    require __DIR__.'/inscriptions/parents.php';
    
    // PÉDAGOGIE
    require __DIR__.'/pedagogie/classes.php';
    require __DIR__.'/pedagogie/matieres.php';
    require __DIR__.'/pedagogie/enseignants.php';
    require __DIR__.'/pedagogie/cours.php';
    require __DIR__.'/pedagogie/evaluations-types.php';
    require __DIR__.'/pedagogie/evaluations.php';
    require __DIR__.'/pedagogie/notes.php';
    require __DIR__.'/pedagogie/pourcentages.php';
    require __DIR__.'/pedagogie/bulletins.php';
    
    // FINANCE
    require __DIR__.'/finance/devises.php';
    require __DIR__.'/finance/frais-scolaires.php';
    require __DIR__.'/finance/paiements.php';
    require __DIR__.'/finance/rapports-finance.php';
    
    // COMMUNICATION
    require __DIR__.'/communication/direction-et-messagerie.php';
    require __DIR__.'/communication/messages.php';
    require __DIR__.'/communication/echanges.php';
    require __DIR__.'/communication/accuses-reception.php';
    require __DIR__.'/communication/annonces.php';
    
    // VIE SCOLAIRE
    require __DIR__.'/vie-scolaire/presences-eleves.php';
    require __DIR__.'/vie-scolaire/absences-enseignants.php';
    require __DIR__.'/vie-scolaire/evenements.php';
    
    // PARAMÈTRES
    require __DIR__.'/parametres/roles.php';
    require __DIR__.'/parametres/utilisateurs.php';
    require __DIR__.'/parametres/personnes.php';

    // AUTRES ROUTES ADMIN
    require __DIR__.'/espace-admin/gestion-acces.php';
    require __DIR__.'/espace-admin/factures.php';
    require __DIR__.'/espace-admin/etablissements.php';
    require __DIR__.'/espace-admin/paiements-souscription.php';
    
    // =========================================================================
    // Centre d'aide
    // =========================================================================
    require __DIR__.'/aide.php';
});

// =============================================================================
// API MOBILE
// =============================================================================
require __DIR__.'/mobile/api.php';

// =============================================================================
// ROUTES D'EXPORT
// =============================================================================
require __DIR__.'/exports.php';

// =============================================================================
// ROUTES D'ERREUR
// =============================================================================
require __DIR__.'/errors.php';

// =============================================================================
// ROUTES AIDE - AGENT IA
// =============================================================================
Route::prefix('aide/agent')->name('aide.agent.')->group(function () {
    Route::get('/', [AgentController::class, 'index'])->name('index');
    Route::post('/ask', [AgentController::class, 'ask'])->name('ask');
    Route::post('/evaluate', [AgentController::class, 'evaluate'])->name('evaluate');
    Route::get('/suggestions', [AgentController::class, 'suggestions'])->name('suggestions');
});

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