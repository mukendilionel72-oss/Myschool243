<?php
/**
 * ======================================================================
 * ROUTES POUR LA GESTION DES TYPES D'ÉVALUATION
 * ======================================================================
 * 
 * Ce fichier contient toutes les routes relatives à la gestion des
 * types d'évaluation (interrogations, devoirs, examens, etc.)
 * 
 * Tables concernées : type_evaluations
 * 
 * @package     SchoolApp RDC
 * @subpackage  Routes/Pedagogie
 * @author      Direction du développement
 * @version     1.0
 * 
 * PRÉFIXE D'URL : /admin/types-evaluation
 * NOM DES ROUTES : admin.types-evaluation.*
 * 
 * Exemples :
 * - Liste : /admin/types-evaluation
 * - Création : /admin/types-evaluation/create
 * - Édition : /admin/types-evaluation/{id}/edit
 * ======================================================================
 */

use App\Http\Controllers\TypeEvaluationsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes pour les types d'évaluation
|--------------------------------------------------------------------------
| Toutes ces routes sont préfixées par 'admin.' et 'types-evaluation.'
| grâce au groupement dans web.php
*/

Route::prefix('types-evaluation')->name('types-evaluation.')->group(function () {
    
  /**
     * Traitement de la mise à jour multiple (AJAX)
     * PUT /admin/types-evaluation/update-multiple
     */
    Route::put('/update-multiple-types', [TypeEvaluationsController::class, 'updateMultiple'])->name('update.multiple');
    // ======================================================================
    // 6. ACTIONS DE MASSE
    // ======================================================================
    
    // ======================================================================
    // 1. LISTE, RECHERCHE ET FILTRES
    // ======================================================================
    
    /**
     * Page d'accueil de la gestion des types d'évaluation
     * Affiche la liste paginée avec les filtres et les statistiques
     * GET /admin/types-evaluation
     */
    Route::get('/', [TypeEvaluationsController::class, 'index'])->name('index');
    
    /**
     * Recherche AJAX pour l'autocomplétion
     * Utilisée dans la barre de recherche
     * GET /admin/types-evaluation/search?q=...
     */
    Route::get('/search', [TypeEvaluationsController::class, 'search'])->name('search');
    
    /**
     * Historique des types d'évaluation inactifs
     * GET /admin/types-evaluation/historique
     */
    Route::get('/historique', [TypeEvaluationsController::class, 'historique'])->name('historique');
    
    // ======================================================================
    // 2. CRÉATION (SIMPLE ET MULTIPLE)
    // ======================================================================
    
    /**
     * Formulaire de création simple
     * GET /admin/types-evaluation/create
     */
    Route::get('/create', [TypeEvaluationsController::class, 'create'])->name('create');
    
    /**
     * Traitement de la création simple
     * POST /admin/types-evaluation
     */
    Route::post('/', [TypeEvaluationsController::class, 'store'])->name('store');
    
    /**
     * Formulaire de création multiple
     * GET /admin/types-evaluation/create-multiple
     */
    Route::get('/create-multiple', [TypeEvaluationsController::class, 'createMultiple'])->name('create.multiple');
    
    /**
     * Traitement de la création multiple (AJAX)
     * POST /admin/types-evaluation/store-multiple
     */
    Route::post('/store-multiple', [TypeEvaluationsController::class, 'storeMultiple'])->name('store.multiple');
    
    /**
     * Création des types d'évaluation par défaut
     * POST /admin/types-evaluation/create-default
     */
    Route::post('/create-default', [TypeEvaluationsController::class, 'createDefault'])->name('create-default');
    
    // ======================================================================
    // 3. CONSULTATION ET DÉTAILS
    // ======================================================================
    
    /**
     * Page de détail d'un type d'évaluation
     * GET /admin/types-evaluation/{id}
     */
    Route::get('/{id}', [TypeEvaluationsController::class, 'show'])->name('show');
    
    /**
     * Récupération des détails pour le modal AJAX
     * GET /admin/types-evaluation/{id}/details
     */
    Route::get('/{id}/details', [TypeEvaluationsController::class, 'getDetails'])->name('details');
    
    // ======================================================================
    // 4. ÉDITION SIMPLE
    // ======================================================================
    
    /**
     * Formulaire d'édition simple
     * GET /admin/types-evaluation/{id}/edit
     */
    Route::get('/{id}/edit', [TypeEvaluationsController::class, 'edit'])->name('edit');
    
    /**
     * Traitement de la mise à jour simple
     * PUT /admin/types-evaluation/{id}
     */
    Route::put('/{id}', [TypeEvaluationsController::class, 'update'])->name('update');
    
    // ======================================================================
    // 5. ÉDITION MULTIPLE - IMPORTANT: CES ROUTES DOIVENT VENIR AVANT LES ROUTES AVEC PARAMÈTRES
    // ======================================================================
    
    /**
     * Formulaire d'édition multiple
     * GET /admin/types-evaluation/edit-multiple?ids=1,2,3
     */
    Route::get('/edit-multiple', [TypeEvaluationsController::class, 'editMultiple'])->name('edit.multiple');
    
  
    /**
     * ✅ SUPPRESSION MULTIPLE DE TYPES D'ÉVALUATION
     * DELETE /admin/types-evaluation/mass-delete
     */
    Route::delete('/mass-delete', [TypeEvaluationsController::class, 'massDelete'])->name('mass-delete');
    
    /**
     * Désactivation multiple de types d'évaluation
     * POST /admin/types-evaluation/mass-desactiver
     */
    Route::post('/mass-desactiver', [TypeEvaluationsController::class, 'massDesactiver'])->name('mass-desactiver');
    
    /**
     * Réactivation multiple de types d'évaluation
     * POST /admin/types-evaluation/mass-reactiver
     */
    Route::post('/mass-reactiver', [TypeEvaluationsController::class, 'massReactiver'])->name('mass-reactiver');
    
    // ======================================================================
    // 7. ACTIONS INDIVIDUELLES
    // ======================================================================
    
    /**
     * Désactivation individuelle
     * POST /admin/types-evaluation/{typeEvaluation}/desactiver
     */
    Route::post('/{typeEvaluation}/desactiver', [TypeEvaluationsController::class, 'desactiver'])->name('desactiver');
    
    /**
     * Réactivation individuelle
     * POST /admin/types-evaluation/{typeEvaluation}/reactiver
     */
    Route::post('/{typeEvaluation}/reactiver', [TypeEvaluationsController::class, 'reactiver'])->name('reactiver');
    
    /**
     * Duplication d'un type d'évaluation
     * POST /admin/types-evaluation/{id}/duplicate
     */
    Route::post('/{id}/duplicate', [TypeEvaluationsController::class, 'duplicate'])->name('duplicate');
    
    // ======================================================================
    // 8. SUPPRESSION INDIVIDUELLE
    // ======================================================================
    
    /**
     * Suppression définitive (soft delete)
     * DELETE /admin/types-evaluation/{typeEvaluation}
     */
    Route::delete('/{typeEvaluation}', [TypeEvaluationsController::class, 'delete'])->name('delete');
    
    // ======================================================================
    // 9. PAGES DE SUCCÈS POUR LES ACTIONS MULTIPLES
    // ======================================================================
    
    /**
     * Page de succès après création multiple
     * GET /admin/types-evaluation/multiple-success/{batchId}
     */
    Route::get('/multiple-success/{batchId}', [TypeEvaluationsController::class, 'multipleSuccess'])->name('multiple.success');
    
    /**
     * Page de succès après mise à jour multiple
     * GET /admin/types-evaluation/multiple-update-success/{batchId}
     */
    Route::get('/multiple-update-success/{batchId}', [TypeEvaluationsController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
});

/**
 * NOTE IMPORTANTE :
 * ----------------
 * Toutes ces routes sont automatiquement préfixées par 'admin.' dans web.php
 * Le nom complet des routes est donc : admin.types-evaluation.*
 * 
 * Exemple : admin.types-evaluation.index
 * 
 * Les URLs complètes sont :
 * - /admin/types-evaluation
 * - /admin/types-evaluation/create
 * - /admin/types-evaluation/edit-multiple?ids=1,2,3
 * - /admin/types-evaluation/1/edit
 * - /admin/types-evaluation/update-multiple (PUT)
 * - etc.
 */