<?php
// routes/communication/messages.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessagesDirectionController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des messages direction
| Tables concernées : messages_direction, echanges_direction
|--------------------------------------------------------------------------
*/

// ==========================================
// ROUTES POUR LES EXPÉDITEURS (parents, élèves, enseignants)
// ==========================================
Route::prefix('messages')->name('messages.')->middleware(['auth'])->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [MessagesDirectionController::class, 'index'])->name('index');
    Route::get('/conversations', [MessagesDirectionController::class, 'getConversations'])->name('conversations');
    Route::get('/non-lus', [MessagesDirectionController::class, 'getNonLusCount'])->name('non-lus');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/creer', [MessagesDirectionController::class, 'create'])->name('create');
    Route::post('/', [MessagesDirectionController::class, 'store'])->name('store');
    
    // ==========================================
    // CONVERSATION SPÉCIFIQUE
    // ==========================================
    Route::get('/{id}', [MessagesDirectionController::class, 'show'])->name('show');
    Route::get('/{id}/conversation', [MessagesDirectionController::class, 'getConversation'])->name('conversation');
    Route::post('/{id}/repondre', [MessagesDirectionController::class, 'reply'])->name('reply');
    
    // ==========================================
    // PIÈCES JOINTES
    // ==========================================
    Route::get('/{messageId}/piece-jointe/{index}', [MessagesDirectionController::class, 'downloadPieceJointe'])
        ->name('piece-jointe');
});

// ==========================================
// ROUTES POUR LA DIRECTION (monopole)
// ==========================================
Route::prefix('direction')->name('direction.')->middleware(['auth'])->group(function () {
    
    // ==========================================
    // MESSAGES ENTRANTS
    // ==========================================
    Route::get('/messages', [MessagesDirectionController::class, 'entrants'])->name('messages.entrants');
    Route::get('/messages/search', [MessagesDirectionController::class, 'search'])->name('messages.search');
    
    // ==========================================
    // GESTION D'UN MESSAGE SPÉCIFIQUE
    // ==========================================
    Route::get('/messages/{id}', [MessagesDirectionController::class, 'showDirection'])->name('messages.show');
    Route::post('/messages/{id}/repondre', [MessagesDirectionController::class, 'repondreDirection'])
        ->name('messages.repondre');
    Route::put('/messages/{id}/statut', [MessagesDirectionController::class, 'changerStatut'])
        ->name('messages.statut');
    
    // ==========================================
    // PIÈCES JOINTES (direction)
    // ==========================================
    Route::get('/messages/{messageId}/piece-jointe/{index}', [MessagesDirectionController::class, 'downloadPieceJointe'])
        ->name('messages.piece-jointe');
});