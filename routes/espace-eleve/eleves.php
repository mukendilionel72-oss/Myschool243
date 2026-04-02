<?php
// routes/dash-eleve/eleves.php

use App\Http\Controllers\EleveDashboardController;
use App\Http\Controllers\MessagesDirectionController;
use App\Http\Controllers\PresenceController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de l'espace élève
| Dashboard : Tableau de bord élève
| Controller : EleveDashboardController
| Tables concernées : eleves, notes, absences, bulletins, paiements, etc.
|--------------------------------------------------------------------------
*/

Route::prefix('eleve')->name('eleve.')->middleware(['auth', CheckRole::class . ':eleve'])->group(function () { 
    
    // =====================================================================
    // TABLEAU DE BORD (ACCUEIL)
    // =====================================================================
    Route::get('/', [EleveDashboardController::class, 'index'])->name('index');
    
    Route::get('/dashboard', [EleveDashboardController::class, 'index'])->name('accueil');
    
    // =====================================================================
    // NOTES
    // =====================================================================
    Route::get('/notes', [EleveDashboardController::class, 'notes'])->name('notes');
    
    Route::get('/notes/search', [EleveDashboardController::class, 'searchNotes'])->name('notes.search');
    
    Route::get('/notes/filter', [EleveDashboardController::class, 'filterNotes'])->name('notes.filter');
    
    Route::get('/notes/stats', [EleveDashboardController::class, 'notesStats'])->name('notes.stats');
    
    Route::get('/notes/export', [EleveDashboardController::class, 'exportNotes'])->name('notes.export');
    
    Route::get('/notes/export/pdf', [EleveDashboardController::class, 'exportNotesPDF'])->name('notes.export.pdf');
    
    Route::get('/notes/{id}', [EleveDashboardController::class, 'noteDetails'])->name('notes.details');
    
    Route::prefix('notes/matiere')->name('notes.matiere.')->group(function () {
        Route::get('/', [EleveDashboardController::class, 'notesMatieres'])->name('index');
        
        Route::get('/{matiereId}', [EleveDashboardController::class, 'notesParMatiere'])->name('show');
        
        Route::get('/{matiereId}/stats', [EleveDashboardController::class, 'notesMatiereStats'])->name('stats');
        
        Route::get('/{matiereId}/export', [EleveDashboardController::class, 'exportNotesMatiere'])->name('export');
    });
    
    Route::prefix('notes/periode')->name('notes.periode.')->group(function () {
        Route::get('/', [EleveDashboardController::class, 'notesPeriodes'])->name('index');
        
        Route::get('/{periode}', [EleveDashboardController::class, 'notesParPeriode'])->name('show');
        
        Route::get('/{periode}/stats', [EleveDashboardController::class, 'notesPeriodeStats'])->name('stats');
    });
    
    // =====================================================================
    // PRÉSENCES / ABSENCES (ESPACE ÉLÈVE)
    // Utilisation du PresenceController
    // =====================================================================
    
    // Liste des présences/absences de l'élève
    Route::get('/presences', [PresenceController::class, 'eleveIndex'])->name('presences');
    
    // Alias pour compatibilité
    Route::get('/absences', [PresenceController::class, 'eleveIndex'])->name('absences');
    
    // Détails d'une présence/absence
    Route::get('/presences/{id}', [PresenceController::class, 'getDetails'])->name('presences.details');
    
    // Soumettre un justificatif (AJAX)
    Route::post('/presences/{id}/justifier', [PresenceController::class, 'soumettreJustificatif'])->name('presences.justifier');
    
    // Export des présences/absences
    Route::get('/presences/export', [PresenceController::class, 'exportPresences'])->name('presences.export');
    
    // Statistiques AJAX
    Route::get('/presences/stats', [PresenceController::class, 'eleveStats'])->name('presences.stats');
    
    // =====================================================================
    // BULLETINS
    // =====================================================================
    Route::get('/bulletins', [EleveDashboardController::class, 'bulletins'])->name('bulletins');
    
    Route::get('/bulletins/search', [EleveDashboardController::class, 'searchBulletins'])->name('bulletins.search');
    
    Route::get('/bulletins/export', [EleveDashboardController::class, 'exportBulletins'])->name('bulletins.export');
    
    Route::get('/bulletins/{id}', [EleveDashboardController::class, 'bulletinDetails'])->name('bulletins.details');
    
    Route::get('/bulletins/{id}/pdf', [EleveDashboardController::class, 'bulletinPDF'])->name('bulletins.pdf');
    
    Route::get('/bulletins/export/all', [EleveDashboardController::class, 'exportAllBulletins'])->name('bulletins.export.all');
    
    Route::get('/bulletins/evolution/data', [EleveDashboardController::class, 'bulletinsEvolutionData'])->name('bulletins.evolution.data');
    
    // =====================================================================
    // PAIEMENTS
    // =====================================================================
    Route::get('/paiements', [EleveDashboardController::class, 'paiements'])->name('paiements');
    
    Route::get('/paiements/search', [EleveDashboardController::class, 'searchPaiements'])->name('paiements.search');
    
    Route::get('/paiements/stats', [EleveDashboardController::class, 'paiementsStats'])->name('paiements.stats');
    
    Route::get('/paiements/export', [EleveDashboardController::class, 'exportPaiements'])->name('paiements.export');
    
    Route::get('/paiements/{id}', [EleveDashboardController::class, 'paiementDetails'])->name('paiements.details');
    
    // =====================================================================
    // EMPLOI DU TEMPS
    // =====================================================================
    Route::get('/mon-horaire-de-cours', [EleveDashboardController::class, 'emploiDuTemps'])->name('emploi-du-temps');
    
    Route::get('/emploi-du-temps/semaine/{date}', [EleveDashboardController::class, 'emploiDuTempsSemaine'])->name('emploi-du-temps.semaine');
    
    Route::get('/emploi-du-temps/export', [EleveDashboardController::class, 'exportEmploiDuTemps'])->name('emploi-du-temps.export');
    
    Route::get('/emploi-du-temps/pdf', [EleveDashboardController::class, 'emploiDuTempsPDF'])->name('emploi-du-temps.pdf');
    
    // =====================================================================
    // PROFIL
    // =====================================================================
    Route::get('/profil', [EleveDashboardController::class, 'profil'])->name('profil');
    
    Route::get('/profil/carte', [EleveDashboardController::class, 'profilCarte'])->name('profil.carte');
    
    Route::get('/profil/edit', [EleveDashboardController::class, 'editProfil'])->name('profil.edit');
    
    Route::put('/profil/update', [EleveDashboardController::class, 'updateProfil'])->name('profil.update');
    
    Route::post('/profil/photo', [EleveDashboardController::class, 'uploadPhoto'])->name('profil.photo');
    
    Route::delete('/profil/photo', [EleveDashboardController::class, 'deletePhoto'])->name('profil.photo.delete');
    
    // =====================================================================
    // COMMUNICATIONS
    // =====================================================================
    Route::get('/communications', [EleveDashboardController::class, 'communications'])->name('communications');
    
    Route::get('/communications/{id}', [EleveDashboardController::class, 'communicationDetails'])->name('communications.details');
    
    Route::post('/communications/{id}/lu', [EleveDashboardController::class, 'marquerCommeLu'])->name('communications.lu');
    
    // =====================================================================
    // STATISTIQUES GÉNÉRALES
    // =====================================================================
    Route::get('/statistiques', [EleveDashboardController::class, 'statistiques'])->name('statistiques');
    
    Route::get('/statistiques/export', [EleveDashboardController::class, 'exportStatistiques'])->name('statistiques.export');
    
    // =====================================================================
    // ACTIONS RAPIDES (AJAX)
    // =====================================================================
    Route::post('/changer-mot-de-passe', [EleveDashboardController::class, 'changerMotDePasse'])->name('changer-mot-de-passe');
    
    Route::get('/notifications', [EleveDashboardController::class, 'notifications'])->name('notifications');
    
    Route::post('/notifications/{id}/lu', [EleveDashboardController::class, 'notificationLu'])->name('notification.lu');

    // =====================================================================
    // RELEVÉ DE NOTES
    // =====================================================================
    Route::get('/releve-notes', [EleveDashboardController::class, 'releveNotes'])->name('releve.notes');
    
    Route::get('/releve-notes/pdf', [EleveDashboardController::class, 'releveNotesPDF'])->name('releve-notes.pdf');
    
    Route::get('/releve-notes/export', [EleveDashboardController::class, 'exportReleveNotes'])->name('releve-notes.export');

    // =====================================================================
    // MESSAGES (STYLE WHATSAPP)
    // =====================================================================
    Route::get('/messages', [MessagesDirectionController::class, 'index'])->name('messages');
    
    Route::get('/messages/conversations', [MessagesDirectionController::class, 'getConversations'])->name('messages.conversations');
    
    Route::get('/messages/{id}', [MessagesDirectionController::class, 'getConversation'])->name('messages.conversation');
    
    Route::post('/messages/{id}/repondre', [MessagesDirectionController::class, 'reply'])->name('messages.reply');
});