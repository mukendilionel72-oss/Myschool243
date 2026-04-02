<?php
// routes/communication/annonces.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommunicationController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des communications et annonces
| Tables concernées : communications
|--------------------------------------------------------------------------
*/

Route::prefix('communications')->name('communications.')->group(function () {
    
    // ==========================================
    // ROUTES DE LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [CommunicationController::class, 'index'])->name('index');
    Route::get('/search', [CommunicationController::class, 'search'])->name('search');
    Route::get('/stats', [CommunicationController::class, 'stats'])->name('stats');
    
    // ==========================================
    // ROUTES DE CRÉATION
    // ==========================================
    Route::get('/create', [CommunicationController::class, 'create'])->name('create');
    Route::post('/', [CommunicationController::class, 'store'])->name('store');
    Route::post('/envoyer-immediat', [CommunicationController::class, 'envoyerImmediat'])->name('envoyer.immediat');
    
    // ==========================================
    // ROUTES DE MODIFICATION
    // ==========================================
    Route::get('/{id}/edit', [CommunicationController::class, 'edit'])->name('edit');
    Route::put('/{id}', [CommunicationController::class, 'update'])->name('update');
    Route::post('/{id}/speed', [CommunicationController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ROUTES DE CONSULTATION
    // ==========================================
    Route::get('/{id}', [CommunicationController::class, 'show'])->name('show');
    
    // ==========================================
    // ROUTES DES ACCUSÉS DE RÉCEPTION
    // ==========================================
    Route::get('/{id}/accuses', [CommunicationController::class, 'accuses'])->name('accuses');
    
    // ==========================================
    // ROUTES DE SUPPRESSION
    // ==========================================
    Route::delete('/{id}', [CommunicationController::class, 'delete'])->name('delete');
    Route::delete('/multiple/delete', [CommunicationController::class, 'deleteMultiple'])->name('delete.multiple');
    
    // ==========================================
    // ROUTES D'EXPORT
    // ==========================================
    Route::get('/export/csv', [CommunicationController::class, 'export'])->name('export');
});