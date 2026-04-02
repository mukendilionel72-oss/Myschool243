<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParentController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des parents
| Tables concernées : parents, parent_eleve, personnes
|--------------------------------------------------------------------------
*/

Route::prefix('parents')->name('parents.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [ParentController::class, 'index'])->name('index');
    
    Route::get('/autocomplete', [ParentController::class, 'autocomplete'])->name('autocomplete');
    
    Route::get('/autocomplete-archives', [ParentController::class, 'autocompleteArchives'])->name('autocomplete.archives');
    
    Route::get('/export', [ParentController::class, 'export'])->name('export');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/{id}', [ParentController::class, 'show'])->name('show');
    
    Route::get('/{id}/enfants', [ParentController::class, 'getEnfants'])->name('enfants');
    
    Route::get('/{id}/enfants-archives', [ParentController::class, 'getEnfantsArchives'])->name('enfants.archives');
    
    // ==========================================
    // ARCHIVES
    // ==========================================
    Route::get('/archives/liste', [ParentController::class, 'archives'])->name('archives');
});