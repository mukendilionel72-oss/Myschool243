<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EchangesDirectionController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des échanges
| Tables concernées : echanges_direction
|--------------------------------------------------------------------------
*/

Route::prefix('echanges')->name('echanges.')->middleware(['auth'])->group(function () {
    
    // ==========================================
    // ROUTES PAR MESSAGE (accessibles à tous les utilisateurs connectés)
    // ==========================================
    Route::get('/message/{messageId}', [EchangesDirectionController::class, 'parMessage'])
        ->name('par-message');
    
    Route::post('/message/{messageId}/repondre', [EchangesDirectionController::class, 'repondre'])
        ->name('repondre');
    
    // ==========================================
    // ROUTES PAR ÉCHANGE (accessibles à tous les utilisateurs connectés)
    // ==========================================
    Route::get('/{id}', [EchangesDirectionController::class, 'show'])
        ->name('show');
    
    Route::put('/{id}/marquer-lu', [EchangesDirectionController::class, 'marquerLu'])
        ->name('marquer-lu');
    
    Route::delete('/{id}', [EchangesDirectionController::class, 'delete'])
        ->name('delete');
    
    // ==========================================
    // TÉLÉCHARGEMENT DE PIÈCES JOINTES
    // ==========================================
    Route::get('/{echangeId}/piece-jointe/{index}', [EchangesDirectionController::class, 'downloadPieceJointe'])
        ->name('download-piece');
});