<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolesController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des rôles
| Tables concernées : roles
|--------------------------------------------------------------------------
*/

Route::prefix('roles')->name('roles.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [RolesController::class, 'index'])->name('index');
    Route::get('/search', [RolesController::class, 'search'])->name('search');
    
    // ==========================================
    // CRÉATION
    // ==========================================
    Route::get('/create', [RolesController::class, 'create'])->name('create');
    Route::post('/store', [RolesController::class, 'store'])->name('store');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [RolesController::class, 'show'])->name('show');
    
    // ==========================================
    // ÉDITION
    // ==========================================
    Route::get('/edit/{id}', [RolesController::class, 'edit'])->name('edit');
    Route::put('/update/{role}', [RolesController::class, 'update'])->name('update');
    Route::put('/speed/{role}', [RolesController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ACTIONS
    // ==========================================
    Route::put('/activer/{role}', [RolesController::class, 'activer'])->name('activer');
    Route::put('/desactiver/{role}', [RolesController::class, 'desactiver'])->name('desactiver');
    Route::delete('/delete/{role}', [RolesController::class, 'delete'])->name('delete');
    
    // ==========================================
    // PERMISSIONS
    // ==========================================
    Route::get('/permissions/{role}', [RolesController::class, 'permissions'])->name('permissions');
    Route::post('/permissions/{role}/sync', [RolesController::class, 'syncPermissions'])->name('permissions.sync');
});