<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EleveController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des élèves
| Tables concernées : eleves, inscriptions, personnes
|--------------------------------------------------------------------------
*/

Route::prefix('eleves')->name('eleves.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [EleveController::class, 'index'])->name('index');
    
    Route::get('/search', [EleveController::class, 'search'])->name('search');
    
    Route::get('/quick-filter', [EleveController::class, 'quickFilter'])->name('quick-filter');
    
    Route::get('/stats', [EleveController::class, 'stats'])->name('stats');
    
    Route::get('/autocomplete', [EleveController::class, 'autocomplete'])->name('autocomplete');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/create', [EleveController::class, 'create'])->name('create');
    
    Route::post('/store', [EleveController::class, 'store'])->name('store');
    
    // ==========================================
    // ÉDITION SIMPLE
    // ==========================================
    Route::get('/edit/{id}', [EleveController::class, 'edit'])->name('edit');
    
    Route::put('/update/{eleve}', [EleveController::class, 'update'])->name('update');
    
    Route::put('/speed/{eleve}', [EleveController::class, 'updateSpeed'])->name('update.speed');
    
    Route::get('/edit-direct/{id}', [EleveController::class, 'editDirect'])->name('edit.direct');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [EleveController::class, 'show'])->name('show');
    
    Route::get('/details/{id}', [EleveController::class, 'details'])->name('details');
    
    // ==========================================
    // ÉDITION MULTIPLE
    // ==========================================
    Route::get('/edit-multiple', [EleveController::class, 'editMultiple'])->name('edit.multiple');
    
    Route::put('/update-multiple', [EleveController::class, 'updateMultiple'])->name('update.multiple');
    
    Route::get('/mass-edit-form/{id}', [EleveController::class, 'massEditForm'])->name('mass.edit.form');
    
    Route::post('/mass-update', [EleveController::class, 'massUpdate'])->name('mass.update');
    
    Route::get('/multiple-update-success/{batchId}', [EleveController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::put('/archiver/{eleve}', [EleveController::class, 'archiver'])->name('archiver');
    
    Route::put('/reactiver/{eleve}', [EleveController::class, 'reactiver'])->name('reactiver');
    
    Route::put('/mass-archive', [EleveController::class, 'massArchive'])->name('mass.archive');
    
    Route::put('/mass-reactivate', [EleveController::class, 'massReactivate'])->name('mass.reactivate');
    
    Route::delete('/delete/{eleve}', [EleveController::class, 'destroy'])->name('destroy');
});