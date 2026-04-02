<?php
// routes/pedagogie/bulletins.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BulletinsController;
use App\Http\Controllers\ClassementController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des bulletins scolaires
| Tables concernées : bulletins, pourcentages_general
|--------------------------------------------------------------------------
*/

Route::prefix('bulletins')->name('bulletins.')->group(function () {
    
    // ==========================================
    // ROUTES DE LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [BulletinsController::class, 'index'])->name('index');
    Route::get('/search', [BulletinsController::class, 'search'])->name('search');
    Route::get('/stats', [BulletinsController::class, 'stats'])->name('stats');
    
    // ==========================================
    // ROUTES DE GÉNÉRATION
    // ==========================================
    Route::get('/create', [BulletinsController::class, 'create'])->name('create');
    Route::post('/generer', [BulletinsController::class, 'generer'])->name('generer');
    Route::post('/generer/periode', [BulletinsController::class, 'genererPourPeriode'])->name('generer.periode');
    
    // ==========================================
    // ROUTES DE CONSULTATION
    // ==========================================
    Route::get('/{id}', [BulletinsController::class, 'show'])->name('show');
    
    // ==========================================
    // ROUTES DE MODIFICATION
    // ==========================================
    Route::get('/{id}/edit', [BulletinsController::class, 'edit'])->name('edit');
    Route::put('/{id}', [BulletinsController::class, 'update'])->name('update');
    Route::post('/{id}/valider', [BulletinsController::class, 'valider'])->name('valider');
    
    // ==========================================
    // ROUTES DE PUBLICATION DES RÉSULTATS
    // ==========================================
    Route::post('/publier/resultats', [BulletinsController::class, 'publierResultats'])->name('publier.resultats');
    
    // ==========================================
    // ROUTES DE TÉLÉCHARGEMENT
    // ==========================================
    Route::get('/{id}/telecharger', [BulletinsController::class, 'telecharger'])->name('telecharger');
    
    // ==========================================
    // ROUTES DE SUPPRESSION
    // ==========================================
    Route::delete('/{id}', [BulletinsController::class, 'delete'])->name('delete');
    Route::delete('/multiple/delete', [BulletinsController::class, 'deleteMultiple'])->name('delete.multiple');
    
    // ==========================================
    // ROUTES POUR LES PARENTS
    // ==========================================
    Route::get('/parent/liste', [BulletinsController::class, 'parentIndex'])->name('parent.index');
    
    // ==========================================
    // ROUTES D'EXPORT
    // ==========================================
    Route::get('/export/csv', [BulletinsController::class, 'export'])->name('export');
});


/*
|--------------------------------------------------------------------------
| Routes de gestion des classements scolaires
| Table concernée : classements
| Conforme aux normes EPST de la RDC
|--------------------------------------------------------------------------
*/

Route::prefix('classements')->name('classements.')->group(function () {
    
    // ==========================================
    // VUE PRINCIPALE (avec onglets)
    // ==========================================
    Route::get('/', [ClassementController::class, 'index'])->name('index');
    
    // ==========================================
    // 1. AFFICHAGE DES CLASSEMENTS
    // ==========================================
    
    /**
     * Classement d'une classe spécifique
     * URL: /admin/classements/classe/{classeId}
     */
    Route::get('/classe/{classeId}', [ClassementController::class, 'classementClasse'])->name('classe');
    
    /**
     * Classement général de l'établissement (AJAX avec pagination)
     * URL: /admin/classements/general
     */
    Route::get('/general', [ClassementController::class, 'classementGeneral'])->name('general');
    
    // ==========================================
    // 2. GÉNÉRATION ET RECALCUL
    // ==========================================
    
    /**
     * Générer/Recalculer le classement d'une classe (AJAX)
     * URL: /admin/classements/generer/classe
     */
    Route::post('/generer/classe', [ClassementController::class, 'genererClassementClasse'])->name('generer.classe');
    
    /**
     * Générer tous les classements de l'établissement (AJAX)
     * URL: /admin/classements/generer/tous
     */
    Route::post('/generer/tous', [ClassementController::class, 'genererTousClassements'])->name('generer.tous');
    
    // ==========================================
    // 3. VALIDATION DES CLASSEMENTS
    // ==========================================
    
    /**
     * Valider un classement individuel (AJAX)
     * URL: /admin/classements/valider/{id}
     */
    Route::post('/valider/{id}', [ClassementController::class, 'valider'])->name('valider');
    
    /**
     * Valider tous les classements d'une classe (AJAX)
     * URL: /admin/classements/valider/classe/{classeId}
     */
    Route::post('/valider/classe/{classeId}', [ClassementController::class, 'validerClasse'])->name('valider.classe');
    
    // ==========================================
    // 4. API ET STATISTIQUES (AJAX)
    // ==========================================
    
    /**
     * API: Obtenir le Top 3 d'un établissement
     * URL: /admin/classements/api/top3
     */
    Route::get('/api/top3', [ClassementController::class, 'apiTop3'])->name('api.top3');
    
    /**
     * API: Obtenir les statistiques d'une classe
     * URL: /admin/classements/api/statistiques/classe/{classeId}
     */
    Route::get('/api/statistiques/classe/{classeId}', [ClassementController::class, 'apiStatistiquesClasse'])->name('api.statistiques.classe');
    
    /**
     * API: Obtenir le classement d'une classe
     * URL: /admin/classements/api/classement/classe/{classeId}
     */
    Route::get('/api/classement/classe/{classeId}', [ClassementController::class, 'apiClassementClasse'])->name('api.classement.classe');
    
    // ==========================================
    // 5. EXPORT
    // ==========================================
    
    /**
     * Exporter le classement d'une classe en CSV
     * URL: /admin/classements/export/classe/{classeId}
     */
    Route::get('/export/classe/{classeId}', [ClassementController::class, 'exportClassement'])->name('export.classe');
    
    /**
     * ✅ NOUVEAU : Exporter le classement général en CSV
     * URL: /admin/classements/export/general
     */
    Route::get('/export/general', [ClassementController::class, 'exportGeneral'])->name('export.general');
});