<?php
// routes/vie-scolaire/presences.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PresenceController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des présences et absences
| Table concernée : presences (unique)
| Conforme aux spécificités RDC (pluie, motifs, etc.)
|--------------------------------------------------------------------------
*/

// ==========================================
// ROUTES ADMINISTRATION
// ==========================================
Route::prefix('presences')->name('presences.')->group(function () {
    
    // ==========================================
    // ROUTES DE LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [PresenceController::class, 'index'])->name('index');
    Route::get('/stats', [PresenceController::class, 'apiStatistiques'])->name('stats');
    
    // ==========================================
    // ROUTES D'APPEL (POINTAGE)
    // ==========================================
    Route::get('/appel', [PresenceController::class, 'appelForm'])->name('appel');
    Route::get('/eleves/{classeId}', [PresenceController::class, 'getElevesClasse'])->name('eleves');
    Route::post('/enregistrer', [PresenceController::class, 'enregistrerAppel'])->name('enregistrer');
    
    // ==========================================
    // ROUTES DE GESTION DES JUSTIFICATIFS
    // ==========================================
    Route::get('/justifier/{id}', [PresenceController::class, 'justifierForm'])->name('justifier');
    Route::post('/justifier/{id}', [PresenceController::class, 'soumettreJustificatif'])->name('soumettre-justificatif');
    Route::post('/valider/{id}', [PresenceController::class, 'validerJustificatif'])->name('valider');
    Route::post('/refuser/{id}', [PresenceController::class, 'refuserJustificatif'])->name('refuser');
    Route::get('/telecharger/{id}', [PresenceController::class, 'telechargerJustificatif'])->name('telecharger');
    
    // ==========================================
    // ROUTES D'ÉDITION
    // ==========================================
    Route::get('/edit/{id}', [PresenceController::class, 'edit'])->name('edit');
    Route::put('/{id}', [PresenceController::class, 'update'])->name('update');
    
    // ==========================================
    // ROUTES DE CONSULTATION
    // ==========================================
    Route::get('/{id}', [PresenceController::class, 'show'])->name('show');
    
    // ==========================================
    // ROUTES DE SUPPRESSION ET ACTIONS MULTIPLES
    // ==========================================
    Route::delete('/{id}', [PresenceController::class, 'delete'])->name('delete');
    Route::delete('/multiple/delete', [PresenceController::class, 'deleteMultiple'])->name('delete.multiple');
    Route::post('/multiple/valider', [PresenceController::class, 'validerMultiple'])->name('valider.multiple');
    
    // ==========================================
    // ROUTES STATISTIQUES ET RAPPORTS
    // ==========================================
    Route::get('/statistiques', [PresenceController::class, 'statistiques'])->name('statistiques');
    Route::get('/rapport', [PresenceController::class, 'genererRapport'])->name('rapport');
    
    // ==========================================
    // ROUTES NOTIFICATIONS SMS
    // ==========================================
    Route::get('/sms/historique', [PresenceController::class, 'smsHistorique'])->name('sms.historique');
    Route::post('/sms/{id}/reessayer', [PresenceController::class, 'reessayerSms'])->name('sms.reessayer');
    
    // ==========================================
    // ROUTES D'EXPORT
    // ==========================================
    Route::get('/export/csv', [PresenceController::class, 'export'])->name('export');
});

// ==========================================
// ROUTES POUR LES ENSEIGNANTS
// ==========================================
Route::prefix('enseignant')->name('enseignant.')->group(function () {
    
    // Liste des présences de ses classes
    Route::get('/presences', [PresenceController::class, 'enseignantIndex'])->name('presences');
    
    // Appel quotidien
    Route::get('/appel', [PresenceController::class, 'appelForm'])->name('appel');
    Route::post('/appel/enregistrer', [PresenceController::class, 'enregistrerAppel'])->name('appel.enregistrer');
    
    // Récupérer les élèves d'une classe pour l'appel
    Route::get('/eleves/{classeId}', [PresenceController::class, 'getElevesClasse'])->name('eleves');
    
    // Voir les détails d'une présence
    Route::get('/presences/{id}', [PresenceController::class, 'show'])->name('presences.show');
});

// ==========================================
// ROUTES POUR LES PARENTS
// ==========================================
Route::prefix('parent')->name('parent.')->group(function () {
    
    // Liste des présences des enfants
    Route::get('/presences', [PresenceController::class, 'parentIndex'])->name('presences');
    
    // Formulaire de justification
    Route::get('/presences/justifier/{id}', [PresenceController::class, 'justifierForm'])->name('presences.justifier');
    Route::post('/presences/justifier/{id}', [PresenceController::class, 'soumettreJustificatif'])->name('presences.soumettre');
    
    // Télécharger un justificatif
    Route::get('/presences/telecharger/{id}', [PresenceController::class, 'telechargerJustificatif'])->name('presences.telecharger');
    
    // Voir les détails d'une présence
    Route::get('/presences/{id}', [PresenceController::class, 'show'])->name('presences.show');
});

// ==========================================
// ROUTES POUR LES ÉLÈVES
// ==========================================
Route::prefix('eleve')->name('eleve.')->group(function () {
    
    // Liste de ses propres présences
    Route::get('/presences', [PresenceController::class, 'eleveIndex'])->name('presences');
    
    // Voir les détails d'une présence
    Route::get('/presences/{id}', [PresenceController::class, 'show'])->name('presences.show');
    
    // Télécharger un justificatif
    Route::get('/presences/telecharger/{id}', [PresenceController::class, 'telechargerJustificatif'])->name('presences.telecharger');
});

// ==========================================
// ROUTES API (pour l'application mobile)
// ==========================================
Route::prefix('api')->name('api.')->group(function () {
    
    // Appel mobile (enseignant)
    Route::post('/presences/appel', [PresenceController::class, 'apiAppel'])->name('presences.appel');
    
    // Présences d'un élève (parent)
    Route::get('/presences/eleve/{eleveId}', [PresenceController::class, 'apiPresencesEleve'])->name('presences.eleve');
    
    // Statistiques en temps réel
    Route::get('/presences/statistiques', [PresenceController::class, 'apiStatistiques'])->name('presences.statistiques');
    
    // Liste des classes pour l'appel (enseignant)
    Route::get('/presences/classes', [PresenceController::class, 'apiClasses'])->name('presences.classes');
    
    // Soumettre un justificatif (parent)
    Route::post('/presences/justifier/{id}', [PresenceController::class, 'apiSoumettreJustificatif'])->name('presences.justifier');
});

// ==========================================
// ROUTES PUBLIQUES (vérification de justificatif)
// ==========================================
Route::get('/verifier-justificatif/{token}', [PresenceController::class, 'verifierJustificatif'])->name('verifier.justificatif');