<?php
// routes/aide.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Aide\AgentController;

/*
|--------------------------------------------------------------------------
| Routes du Centre d'aide - Agent IA
|--------------------------------------------------------------------------
*/

Route::prefix('aide')->name('aide.')->group(function () {
    
    // ==========================================
    // AGENT IA (Chatbot)
    // ==========================================
    Route::prefix('agent')->name('agent.')->group(function () {
        
        // Page principale
        Route::get('/', [AgentController::class, 'index'])->name('index');
        
        // API endpoints
        Route::post('/ask', [AgentController::class, 'ask'])->name('ask');
        Route::post('/evaluate', [AgentController::class, 'evaluate'])->name('evaluate');
        Route::get('/suggestions', [AgentController::class, 'suggestions'])->name('suggestions');
        Route::get('/stats', [AgentController::class, 'stats'])->name('stats');
        Route::get('/historique', [AgentController::class, 'historique'])->name('historique');
        Route::delete('/interaction/{id}', [AgentController::class, 'deleteInteraction'])->name('delete-interaction');
        Route::post('/clear-history', [AgentController::class, 'clearHistory'])->name('clear-history');
    });
    
});