<?php

use App\Http\Controllers\DirectionController;
use App\Http\Controllers\MessagesDirectionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de gestion des directions et des messages pour la direction
|--------------------------------------------------------------------------
*/

// =============================================================================
// ROUTES DE GESTION DES DIRECTIONS
// =============================================================================
Route::prefix('directions')->name('directions.')->group(function () {

    // Liste et recherche
    Route::get('/', [DirectionController::class, 'index'])->name('index');
    Route::get('/search', [DirectionController::class, 'search'])->name('search');
    Route::get('/liste', [DirectionController::class, 'getListe'])->name('liste');

    // Statistiques
    Route::get('/statistiques', [DirectionController::class, 'statistiques'])->name('statistiques');

    // Création
    Route::get('/create', [DirectionController::class, 'create'])->name('create');
    Route::post('/store', [DirectionController::class, 'store'])->name('store');

    // Consultation
    Route::get('/show/{id}', [DirectionController::class, 'show'])->name('show');

    // Édition
    Route::get('/edit/{id}', [DirectionController::class, 'edit'])->name('edit');
    Route::put('/update/{direction}', [DirectionController::class, 'update'])->name('update');
    Route::put('/speed/{direction}', [DirectionController::class, 'updateSpeed'])->name('update.speed');

    // Actions
    Route::put('/activer/{direction}', [DirectionController::class, 'activer'])->name('activer');
    Route::put('/desactiver/{direction}', [DirectionController::class, 'desactiver'])->name('desactiver');
    Route::delete('/delete/{direction}', [DirectionController::class, 'destroy'])->name('delete');

    // Gestion du responsable
    Route::post('/{direction}/assigner-responsable', [DirectionController::class, 'assignerResponsable'])->name('assigner-responsable');
    Route::delete('/{direction}/retirer-responsable', [DirectionController::class, 'retirerResponsable'])->name('retirer-responsable');
});

// =============================================================================
// ROUTES DE GESTION DES MESSAGES POUR LA DIRECTION
// =============================================================================
Route::prefix('messages')->name('messages.')->group(function () {

    // Liste des messages reçus
    Route::get('/', [MessagesDirectionController::class, 'directionIndex'])->name('index');

    // Détails d'un message
    Route::get('/{id}', [MessagesDirectionController::class, 'directionShow'])->name('show');

    // Conversation complète avec formulaire de réponse
    Route::get('/{id}/conversation', [MessagesDirectionController::class, 'getConversation'])->name('conversation');

    // Récupérer les pièces jointes pour le modal
    Route::get('/{id}/pieces', [MessagesDirectionController::class, 'getPieces'])->name('pieces');

    // Répondre à un message
    Route::post('/{id}/reply', [MessagesDirectionController::class, 'directionReply'])->name('reply');

    // Marquer un message comme lu
    Route::post('/{id}/marquer-lu', [MessagesDirectionController::class, 'markAsRead'])->name('marquer-lu');

    // Marquer plusieurs messages comme lus
    Route::post('/mark-all-read', [MessagesDirectionController::class, 'markAllRead'])->name('mark-all-read');

    // Fermer une conversation
    Route::post('/{id}/fermer', [MessagesDirectionController::class, 'fermerConversation'])->name('fermer');

    // Exporter les messages
    Route::get('/export', [MessagesDirectionController::class, 'export'])->name('export');

    // Télécharger une pièce jointe
    Route::get('/download/{messageId}/{index}', [MessagesDirectionController::class, 'downloadPieceJointe'])->name('download');

    // ✅ NOUVELLE ROUTE : Récupérer les nouveaux messages pour le polling
    Route::get('/{id}/echanges', [MessagesDirectionController::class, 'getNewMessages'])->name('echanges');
});