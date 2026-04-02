<?php
// routes/espace-parent/parentS.php

use App\Http\Controllers\ParentDashboardController;
use App\Http\Controllers\MessagesDirectionController;
use App\Http\Controllers\Aide\ParentAgentController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de l'espace parent
| Dashboard : Tableau de bord parent
| Controller : ParentDashboardController
| Tables concernées : parent_eleve, eleves, notes, absences, bulletins, paiements, etc.
|--------------------------------------------------------------------------
*/

Route::prefix('parent')->name('parent.')->middleware(['auth', CheckRole::class . ':parent'])->group(function () {

    // =========================================================================
    // TABLEAU DE BORD (ACCUEIL)
    // =========================================================================
    Route::get('/', [ParentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [ParentDashboardController::class, 'index'])->name('accueil');

    // =========================================================================
    // ENFANTS
    // =========================================================================
    Route::get('/enfants', [ParentDashboardController::class, 'enfants'])->name('enfants');
    Route::get('/enfant/{id}', [ParentDashboardController::class, 'enfantDetails'])->name('enfant.details');
    Route::get('/enfant/{id}/details-ajax', [ParentDashboardController::class, 'getDetailsAjax'])->name('enfant.details.ajax');

    // =========================================================================
    // NOTES
    // =========================================================================
    Route::get('/notes/{eleveId}', [ParentDashboardController::class, 'notes'])->name('notes');
    Route::get('/notes/{eleveId}/search', [ParentDashboardController::class, 'searchNotes'])->name('notes.search');
    Route::get('/notes/{eleveId}/filter', [ParentDashboardController::class, 'filterNotes'])->name('notes.filter');
    Route::get('/notes/{eleveId}/stats', [ParentDashboardController::class, 'notesStats'])->name('notes.stats');
    Route::get('/notes/{eleveId}/export', [ParentDashboardController::class, 'exportNotes'])->name('notes.export');
    Route::get('/notes/{eleveId}/export/pdf', [ParentDashboardController::class, 'exportNotesPDF'])->name('notes.export.pdf');
    Route::get('/notes/{eleveId}/{noteId}', [ParentDashboardController::class, 'noteDetails'])->name('notes.details');

    // Notes par matière
    Route::prefix('notes/{eleveId}/matiere')->name('notes.matiere.')->group(function () {
        Route::get('/', [ParentDashboardController::class, 'notesMatieres'])->name('index');
        Route::get('/{matiereId}', [ParentDashboardController::class, 'notesMatiere'])->name('show');
        Route::get('/{matiereId}/stats', [ParentDashboardController::class, 'notesMatiereStats'])->name('stats');
        Route::get('/{matiereId}/export', [ParentDashboardController::class, 'exportNotesMatiere'])->name('export');
    });

    // Notes par période
    Route::prefix('notes/{eleveId}/periode')->name('notes.periode.')->group(function () {
        Route::get('/', [ParentDashboardController::class, 'notesPeriodes'])->name('index');
        Route::get('/{periode}', [ParentDashboardController::class, 'notesParPeriode'])->name('show');
        Route::get('/{periode}/stats', [ParentDashboardController::class, 'notesPeriodeStats'])->name('stats');
    });

    // =========================================================================
    // BULLETINS
    // =========================================================================
    Route::get('/bulletins/{eleveId}', [ParentDashboardController::class, 'bulletins'])->name('bulletins');
    Route::get('/bulletins/{eleveId}/search', [ParentDashboardController::class, 'searchBulletins'])->name('bulletins.search');
    Route::get('/bulletins/{eleveId}/export', [ParentDashboardController::class, 'exportBulletins'])->name('bulletins.export');
    Route::get('/bulletins/{bulletinId}/pdf', [ParentDashboardController::class, 'bulletinPDF'])->name('bulletins.pdf');
    Route::get('/bulletins/{eleveId}/export/all', [ParentDashboardController::class, 'exportAllBulletins'])->name('bulletins.export.all');
    Route::get('/bulletins/{eleveId}/evolution/data', [ParentDashboardController::class, 'bulletinsEvolutionData'])->name('bulletins.evolution.data');

    // =========================================================================
    // ABSENCES
    // =========================================================================
    Route::get('/absences/{eleveId}', [ParentDashboardController::class, 'absences'])->name('absences');
    Route::get('/absences/{eleveId}/search', [ParentDashboardController::class, 'searchAbsences'])->name('absences.search');
    Route::get('/absences/{eleveId}/filter', [ParentDashboardController::class, 'filterAbsences'])->name('absences.filter');
    Route::get('/absences/{eleveId}/stats', [ParentDashboardController::class, 'absencesStats'])->name('absences.stats');
    Route::get('/absences/{eleveId}/export', [ParentDashboardController::class, 'exportAbsences'])->name('absences.export');
    Route::get('/absences/{absenceId}', [ParentDashboardController::class, 'absenceDetails'])->name('absences.details');
    Route::post('/absence/{id}/justifier', [ParentDashboardController::class, 'justifierAbsence'])->name('absence.justifier');

    // =========================================================================
    // PAIEMENTS
    // =========================================================================
    Route::get('/paiements/{eleveId}', [ParentDashboardController::class, 'paiements'])->name('paiements');
    Route::get('/paiements/{eleveId}/search', [ParentDashboardController::class, 'searchPaiements'])->name('paiements.search');
    Route::get('/paiements/{eleveId}/stats', [ParentDashboardController::class, 'paiementsStats'])->name('paiements.stats');
    Route::get('/paiements/{eleveId}/export', [ParentDashboardController::class, 'exportPaiements'])->name('paiements.export');
    Route::get('/paiements/{paiementId}/preview', [ParentDashboardController::class, 'previewRecu'])->name('paiements.preview');
    Route::get('/paiements/{paiementId}/recu', [ParentDashboardController::class, 'recuPDF'])->name('paiements.recu');
    Route::get('/paiements/{eleveId}/{paiementId}', [ParentDashboardController::class, 'paiementDetails'])->name('paiements.details');

    // =========================================================================
    // EMPLOI DU TEMPS
    // =========================================================================
    Route::get('/emploi-du-temps/{eleveId}', [ParentDashboardController::class, 'emploiDuTemps'])->name('emploi-du-temps');
    Route::get('/emploi-du-temps/{eleveId}/semaine/{date}', [ParentDashboardController::class, 'emploiDuTempsSemaine'])->name('emploi-du-temps.semaine');
    Route::get('/emploi-du-temps/{eleveId}/export', [ParentDashboardController::class, 'exportEmploiDuTemps'])->name('emploi-du-temps.export');
    Route::get('/emploi-du-temps/{eleveId}/pdf', [ParentDashboardController::class, 'emploiDuTempsPDF'])->name('emploi-du-temps.pdf');

    // =========================================================================
    // PROFIL PARENT
    // =========================================================================
    Route::get('/profil', [ParentDashboardController::class, 'profil'])->name('profil');
    Route::get('/profil/edit', [ParentDashboardController::class, 'editProfil'])->name('profil.edit');
    Route::put('/profil/update', [ParentDashboardController::class, 'updateProfil'])->name('profil.update');
    Route::post('/profil/photo', [ParentDashboardController::class, 'uploadPhoto'])->name('profil.photo');
    Route::delete('/profil/photo', [ParentDashboardController::class, 'deletePhoto'])->name('profil.photo.delete');
    Route::post('/profil/password', [ParentDashboardController::class, 'changePassword'])->name('profil.password');

    // =========================================================================
    // COMMUNICATIONS
    // =========================================================================
    Route::get('/communications', [ParentDashboardController::class, 'communications'])->name('communications');
    Route::get('/communications/{id}', [ParentDashboardController::class, 'communicationDetails'])->name('communications.details');
    Route::post('/communications/{id}/lu', [ParentDashboardController::class, 'marquerCommeLu'])->name('communications.lu');

    // =========================================================================
    // NOTIFICATIONS
    // =========================================================================
    Route::get('/notifications', [ParentDashboardController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/lu', [ParentDashboardController::class, 'notificationLu'])->name('notification.lu');
    Route::post('/notifications/read-all', [ParentDashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');

    // =========================================================================
    // STATISTIQUES GÉNÉRALES
    // =========================================================================
    Route::get('/statistiques', [ParentDashboardController::class, 'statistiques'])->name('statistiques');
    Route::get('/statistiques/export', [ParentDashboardController::class, 'exportStatistiques'])->name('statistiques.export');

    // =========================================================================
    // MESSAGES (STYLE WHATSAPP) - Méthodes spécifiques au parent
    // =========================================================================
    Route::prefix('messages')->name('messages.')->group(function () {

        // Liste des conversations (parent)
        Route::get('/', [MessagesDirectionController::class, 'parentIndex'])->name('index');

        // Formulaire de création de message
        Route::get('/creer', [MessagesDirectionController::class, 'parentCreate'])->name('create');

        // Détails d'une conversation (parent)
        Route::get('/{id}', [MessagesDirectionController::class, 'parentConversation'])->name('conversation');

        // Envoyer un nouveau message
        Route::post('/', [MessagesDirectionController::class, 'store'])->name('store');

        // Répondre à un message existant
        Route::post('/{id}/reply', [MessagesDirectionController::class, 'reply'])->name('reply');

        // Télécharger une pièce jointe
        Route::get('/download/{messageId}/{index}', [MessagesDirectionController::class, 'downloadPieceJointe'])->name('download');

        // Obtenir le nombre de messages non lus (AJAX)
        Route::get('/non-lus/count', [MessagesDirectionController::class, 'getNonLusCount'])->name('non-lus.count');

        // Obtenir les conversations (AJAX)
        Route::get('/conversations', [MessagesDirectionController::class, 'getConversations'])->name('conversations');

        // Marquer tout comme lu
        Route::post('/mark-all-read', [MessagesDirectionController::class, 'markAllAsRead'])->name('mark-all-read');

        // ✅ NOUVELLE ROUTE : Récupérer les nouveaux messages pour le polling (parent)
        Route::get('/{id}/echanges', [MessagesDirectionController::class, 'getParentNewMessages'])->name('echanges');
    });

    // =========================================================================
    // ACTIONS RAPIDES (AJAX)
    // =========================================================================
    Route::post('/justifier-absence', [ParentDashboardController::class, 'justifierAbsenceAjax'])->name('justifier-absence');
    Route::post('/changer-mot-de-passe', [ParentDashboardController::class, 'changerMotDePasse'])->name('changer-mot-de-passe');

    // =========================================================================
    // AGENT IA PARENT (Chatbot)
    // =========================================================================
    Route::prefix('agent')->name('agent.')->group(function () {

        // Page principale
        Route::get('/', [ParentAgentController::class, 'index'])->name('index');

        // API endpoints
        Route::post('/ask', [ParentAgentController::class, 'ask'])->name('ask');
        Route::post('/evaluate', [ParentAgentController::class, 'evaluate'])->name('evaluate');
        Route::get('/suggestions', [ParentAgentController::class, 'suggestions'])->name('suggestions');
        Route::get('/stats', [ParentAgentController::class, 'stats'])->name('stats');
        Route::get('/historique', [ParentAgentController::class, 'historique'])->name('historique');
        Route::delete('/interaction/{id}', [ParentAgentController::class, 'deleteInteraction'])->name('delete-interaction');
        Route::post('/clear-history', [ParentAgentController::class, 'clearHistory'])->name('clear-history');
    });
});