<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClassesController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des classes
| Tables concernées : classes, classe_historique
|--------------------------------------------------------------------------
*/

Route::prefix('classes')->name('classes.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [ClassesController::class, 'index'])->name('index');
    Route::get('/search', [ClassesController::class, 'search'])->name('search');
    Route::get('/stats', [ClassesController::class, 'stats'])->name('stats');
    Route::get('/export', [ClassesController::class, 'export'])->name('export');
    Route::get('/pdf/{batchId}', [ClassesController::class, 'generatePDF'])->name('pdf');
    
    // ==========================================
    // CRÉATION SIMPLE
    // ==========================================
    Route::get('/create', [ClassesController::class, 'create'])->name('create');
    Route::post('/store', [ClassesController::class, 'store'])->name('store');
    
    // ==========================================
    // CRÉATION MULTIPLE
    // ==========================================
    Route::get('/create-multiple', [ClassesController::class, 'createMultiple'])->name('create.multiple');
    Route::post('/store-multiple', [ClassesController::class, 'storeMultiple'])->name('store.multiple');
    Route::get('/multiple-success/{batchId}', [ClassesController::class, 'multipleSuccess'])->name('multiple.success');
    
    // ==========================================
    // ÉDITION SIMPLE
    // ==========================================
    Route::get('/edit/{id}', [ClassesController::class, 'edit'])->name('edit');
    Route::put('/update/{classes}', [ClassesController::class, 'update'])->name('update');
    Route::put('/speed/{classes}', [ClassesController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ÉDITION MULTIPLE
    // ==========================================
    Route::get('/edit-multiple', [ClassesController::class, 'editMultiple'])->name('edit.multiple');
    Route::put('/update-multiple', [ClassesController::class, 'updateMultiple'])->name('update.multiple');
    Route::get('/multiple-update-success/{batchId}', [ClassesController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
    
    // ==========================================
    // ACTIONS SUR LES CLASSES
    // ==========================================
    Route::put('/activer/{id}', [ClassesController::class, 'activate'])->name('activate');
    Route::put('/desactiver/{id}', [ClassesController::class, 'deactivate'])->name('deactivate');
    Route::put('/mass-activate', [ClassesController::class, 'massActivate'])->name('mass.activate');
    Route::put('/mass-deactivate', [ClassesController::class, 'massDeactivate'])->name('mass.deactivate');
    Route::post('/duplicate/{id}', [ClassesController::class, 'duplicate'])->name('duplicate');
    Route::delete('/delete/{classes}', [ClassesController::class, 'delete'])->name('delete');
    
    // ==========================================
    // TRANSFERT D'ÉLÈVES
    // ==========================================
    Route::get('/transfer-form/{id}', [ClassesController::class, 'transferForm'])->name('transfer.form');
    Route::post('/transfer/{id}', [ClassesController::class, 'transferStudents'])->name('transfer');
    
    // ==========================================
    // HISTORIQUE
    // ==========================================
    Route::get('/historique', [ClassesController::class, 'historique'])->name('historique');
    Route::get('/historique-stats', [ClassesController::class, 'historiqueStats'])->name('historique.stats');
    Route::post('/restaurer/{id}', [ClassesController::class, 'restaurer'])->name('restaurer');
    Route::delete('/historique/delete/{id}', [ClassesController::class, 'deleteHistorique'])->name('historique.delete');
});