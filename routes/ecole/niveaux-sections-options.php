<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NiveauxScolairesController;
use App\Http\Controllers\SectionsController;
use App\Http\Controllers\OptionsController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des niveaux, sections et options
| Tables concernées : niveaux_scolaires, sections, options
|--------------------------------------------------------------------------
*/

// ==========================================
// ROUTES DES NIVEAUX SCOLAIRES
// ==========================================
Route::prefix('niveaux')->name('niveaux.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [NiveauxScolairesController::class, 'index'])->name('index');
    
    Route::get('/search', [NiveauxScolairesController::class, 'search'])->name('search');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/create', [NiveauxScolairesController::class, 'create'])->name('create');
    
    Route::post('/store', [NiveauxScolairesController::class, 'store'])->name('store');
    
    // ==========================================
    // ÉDITION
    // ==========================================
    Route::get('/edit/{id}', [NiveauxScolairesController::class, 'edit'])->name('edit');
    
    Route::put('/update/{niveau}', [NiveauxScolairesController::class, 'update'])->name('update');
    
    Route::delete('/delete/{niveau}', [NiveauxScolairesController::class, 'delete'])->name('delete');
});

// ==========================================
// ROUTES DES SECTIONS
// ==========================================
Route::prefix('sections')->name('sections.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [SectionsController::class, 'index'])->name('index');
    
    Route::get('/search', [SectionsController::class, 'search'])->name('search');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/create', [SectionsController::class, 'create'])->name('create');
    
    Route::post('/store', [SectionsController::class, 'store'])->name('store');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [SectionsController::class, 'show'])->name('show');
    
    // ==========================================
    // ÉDITION
    // ==========================================
    Route::get('/edit/{id}', [SectionsController::class, 'edit'])->name('edit');
    
    Route::put('/update/{section}', [SectionsController::class, 'update'])->name('update');
    
    Route::put('/speed/{section}', [SectionsController::class, 'updateSpeed'])->name('update.speed');
    
    Route::delete('/delete/{section}', [SectionsController::class, 'delete'])->name('delete');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::put('/desactiver/{section}', [SectionsController::class, 'desactiver'])->name('desactiver');
    
    Route::put('/reactiver/{section}', [SectionsController::class, 'reactiver'])->name('reactiver');
});

// ==========================================
// ROUTES DES OPTIONS
// ==========================================
Route::prefix('options')->name('options.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [OptionsController::class, 'index'])->name('index');
    
    Route::get('/search', [OptionsController::class, 'search'])->name('search');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/create', [OptionsController::class, 'create'])->name('create');
    
    Route::post('/store', [OptionsController::class, 'store'])->name('store');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [OptionsController::class, 'show'])->name('show');
    
    // ==========================================
    // ÉDITION
    // ==========================================
    Route::get('/edit/{id}', [OptionsController::class, 'edit'])->name('edit');
    
    Route::put('/update/{option}', [OptionsController::class, 'update'])->name('update');
    
    Route::put('/speed/{option}', [OptionsController::class, 'updateSpeed'])->name('update.speed');
    
    Route::delete('/delete/{option}', [OptionsController::class, 'delete'])->name('delete');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::put('/desactiver/{option}', [OptionsController::class, 'desactiver'])->name('desactiver');
    
    Route::put('/reactiver/{option}', [OptionsController::class, 'reactiver'])->name('reactiver');
});