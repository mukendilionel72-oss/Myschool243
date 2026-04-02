<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InscriptionController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des inscriptions
| Tables concernées : inscriptions
|--------------------------------------------------------------------------
*/

Route::prefix('inscriptions')->name('inscription.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [InscriptionController::class, 'index'])->name('index');
    
    Route::get('/search', [InscriptionController::class, 'search'])->name('search');
    
    Route::get('/stats', [InscriptionController::class, 'getStats'])->name('stats');
    
    Route::get('/export', [InscriptionController::class, 'exportInscriptions'])->name('export');
    
    // ==========================================
    // CRÉATION SIMPLE
    // ==========================================
    Route::get('/create', [InscriptionController::class, 'create'])->name('create');
    
    Route::post('/store', [InscriptionController::class, 'store'])->name('store');
    
    // ==========================================
    // CRÉATION MULTIPLE
    // ==========================================
    Route::get('/create-multiple', [InscriptionController::class, 'createMultiple'])->name('multiple');
    
    Route::post('/store-multiple', [InscriptionController::class, 'storeMultiple'])->name('storeMultiple');
    
    Route::get('/multiple-success/{batchId}', [InscriptionController::class, 'multipleSuccess'])->name('multiple.success');
    
    Route::get('/generate-pdf/{batchId}', [InscriptionController::class, 'generatePDF'])->name('generate.pdf');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [InscriptionController::class, 'show'])->name('show');
    
    Route::get('/{id}/status', [InscriptionController::class, 'checkProcessingStatus'])->name('status');
    
    // ==========================================
    // ÉDITION SIMPLE
    // ==========================================
    Route::get('/edit/{id}', [InscriptionController::class, 'edit'])->name('edit');
    
    Route::put('/update/{inscription}', [InscriptionController::class, 'update'])->name('update');
    
    Route::put('/speed/{inscription}', [InscriptionController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ÉDITION MULTIPLE
    // ==========================================
    Route::get('/edit-multiple', [InscriptionController::class, 'editMultiple'])->name('edit.multiple');
    
    Route::put('/update-multiple', [InscriptionController::class, 'updateMultiple'])->name('update.multiple');
    
    Route::get('/multiple-update-success/{batchId}', [InscriptionController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
    
    // ==========================================
    // TRAITEMENT DES INSCRIPTIONS
    // ==========================================
    Route::post('/{id}/process', [InscriptionController::class, 'processManually'])->name('process');
    
    Route::delete('/delete/{inscription}', [InscriptionController::class, 'delete'])->name('delete');
    
    // ==========================================
    // GESTION DES IDENTIFIANTS
    // ==========================================
    Route::get('/{id}/credentials', [InscriptionController::class, 'showCredentials'])->name('credentials');
    
    Route::post('/{id}/send-credentials', [InscriptionController::class, 'sendCredentialsEmail'])->name('send.credentials');
    
    Route::get('/{id}/download-credentials', [InscriptionController::class, 'downloadCredentialsPDF'])->name('download.credentials');
    
    Route::get('/{id}/users', [InscriptionController::class, 'showCreatedUsers'])->name('users');
    
    Route::post('/{id}/reset-password', [InscriptionController::class, 'resetUserPassword'])->name('reset.password');
});