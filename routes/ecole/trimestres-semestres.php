<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrimestresController;
use App\Http\Controllers\SemestresController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des trimestres et semestres
| Tables concernées : trimestres, semestres
|--------------------------------------------------------------------------
*/

// ==========================================
// ROUTES DES TRIMESTRES
// ==========================================
Route::prefix('trimestres')->name('trimestres.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [TrimestresController::class, 'index'])->name('index');
    
    Route::get('/search', [TrimestresController::class, 'search'])->name('search');
    
    Route::get('/quick-filter', [TrimestresController::class, 'quickFilter'])->name('quick-filter');
    
    Route::get('/stats', [TrimestresController::class, 'stats'])->name('stats');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/create', [TrimestresController::class, 'create'])->name('create');
    
    Route::post('/', [TrimestresController::class, 'store'])->name('store');
    
    Route::post('/generer', [TrimestresController::class, 'generer'])->name('generer');
    
    // ==========================================
    // CONSULTATION ET ÉDITION
    // ==========================================
    Route::get('/{id}', [TrimestresController::class, 'show'])->name('show');
    
    Route::get('/{id}/edit', [TrimestresController::class, 'edit'])->name('edit');
    
    Route::put('/{id}', [TrimestresController::class, 'update'])->name('update');
    
    Route::post('/update-speed/{trimestre}', [TrimestresController::class, 'updateSpeed'])->name('update-speed');
    
    Route::delete('/{id}', [TrimestresController::class, 'delete'])->name('delete');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::post('/{trimestre}/activer', [TrimestresController::class, 'activer'])->name('activer');
    
    Route::post('/{trimestre}/cloturer', [TrimestresController::class, 'cloturer'])->name('cloturer');
});

// ==========================================
// ROUTES DES SEMESTRES
// ==========================================
Route::prefix('semestres')->name('semestres.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [SemestresController::class, 'index'])->name('index');
    
    Route::get('/search', [SemestresController::class, 'search'])->name('search');
    
    Route::get('/quick-filter', [SemestresController::class, 'quickFilter'])->name('quick-filter');
    
    Route::get('/stats', [SemestresController::class, 'stats'])->name('stats');
    
    Route::get('/get-all', [SemestresController::class, 'getAllForSelect'])->name('get-all');
    
    Route::get('/periodes', [SemestresController::class, 'getPeriodes'])->name('periodes');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/create', [SemestresController::class, 'create'])->name('create');
    
    Route::post('/', [SemestresController::class, 'store'])->name('store');
    
    // ==========================================
    // CONSULTATION ET ÉDITION
    // ==========================================
    Route::get('/{id}', [SemestresController::class, 'show'])->name('show');
    
    Route::get('/{id}/edit', [SemestresController::class, 'edit'])->name('edit');
    
    Route::put('/{id}', [SemestresController::class, 'update'])->name('update');
    
    Route::post('/update-speed/{semestre}', [SemestresController::class, 'updateSpeed'])->name('update-speed');
    
    Route::delete('/{id}', [SemestresController::class, 'delete'])->name('delete');
});