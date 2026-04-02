<?php
// routes/admin/etablissement.php

use App\Http\Controllers\Admin\EtablissementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes ADMIN - Gestion de l'établissement
|--------------------------------------------------------------------------
| URL: /admin/etablissement
| Middleware: auth, role:ADMIN_ECOLE
|--------------------------------------------------------------------------
*/

Route::prefix('etablissement')->name('etablissement.')->group(function () {
    
    // ==========================================
    // PAGE D'ACCUEIL - INFOS DE L'ÉTABLISSEMENT
    // ==========================================
    // URL: /admin/etablissement
    // Nom: admin.etablissement.index
    Route::get('/', [EtablissementController::class, 'index'])->name('index');
    
    // ==========================================
    // ÉDITION DES INFORMATIONS
    // ==========================================
    // URL: /admin/etablissement/edit
    // Nom: admin.etablissement.edit
    Route::get('/edit', [EtablissementController::class, 'edit'])->name('edit');
    
    // URL: /admin/etablissement
    // Nom: admin.etablissement.update
    Route::put('/', [EtablissementController::class, 'update'])->name('update');
    
    // ==========================================
    // GESTION DU LOGO (AJAX)
    // ==========================================
    // URL: /admin/etablissement/logo
    // Nom: admin.etablissement.logo.update
    Route::post('/logo', [EtablissementController::class, 'updateLogo'])->name('logo.update');
    
    // URL: /admin/etablissement/logo
    // Nom: admin.etablissement.logo.delete
    Route::delete('/logo', [EtablissementController::class, 'deleteLogo'])->name('logo.delete');
    
    // ==========================================
    // STATISTIQUES DÉTAILLÉES
    // ==========================================
    // URL: /admin/etablissement/stats
    // Nom: admin.etablissement.stats
    Route::get('/stats', [EtablissementController::class, 'stats'])->name('stats');
    
    // ==========================================
    // EXPORT DES INFORMATIONS
    // ==========================================
    // URL: /admin/etablissement/export
    // Nom: admin.etablissement.export
    Route::get('/export', [EtablissementController::class, 'export'])->name('export');
});
    