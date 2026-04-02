<?php
// routes/admin/gestion-acces.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\GestionAccesController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des accès (Rôles, Utilisateurs, Permissions)
| Tables concernées : roles, utilisateurs, permissions, utilisateur_permissions
|--------------------------------------------------------------------------
*/

Route::prefix('gestion-acces')->name('gestion-acces.')->group(function () {
    
    // ==========================================
    // PAGE PRINCIPALE (3 onglets)
    // ==========================================
    Route::get('/', [GestionAccesController::class, 'index'])->name('index');
    
    // ==========================================
    // ROUTES POUR LES RÔLES
    // ==========================================
    Route::prefix('roles')->name('roles.')->group(function () {
        
        // Récupérer la liste (AJAX)
        Route::get('/', [GestionAccesController::class, 'getFilteredRoles'])->name('index');
        
        // Créer un rôle
        Route::post('/', [GestionAccesController::class, 'storeRole'])->name('store');
        
        // Récupérer les données pour édition
        Route::get('/{id}/edit', [GestionAccesController::class, 'editRole'])->name('edit');
        
        // Mettre à jour un rôle
        Route::put('/{id}', [GestionAccesController::class, 'updateRole'])->name('update');
        
        // Supprimer un rôle (soft delete)
        Route::delete('/{id}', [GestionAccesController::class, 'destroyRole'])->name('destroy');
        
        // Suppression en masse
        Route::delete('/mass-delete', [GestionAccesController::class, 'massDeleteRoles'])->name('mass-delete');
        
        // Activer/Désactiver un rôle (toggle)
        Route::post('/{id}/toggle-status', [GestionAccesController::class, 'toggleRoleStatus'])->name('toggle-status');
        
        // Restaurer un rôle supprimé
        Route::post('/{id}/restore', [GestionAccesController::class, 'restoreRole'])->name('restore');
        
        // Voir les rôles supprimés
        Route::get('/deleted', [GestionAccesController::class, 'getDeletedRoles'])->name('deleted');
    });
    
    // ==========================================
    // ROUTES POUR LES UTILISATEURS
    // ==========================================
    Route::prefix('utilisateurs')->name('utilisateurs.')->group(function () {
        
        // Récupérer la liste (AJAX)
        Route::get('/', [GestionAccesController::class, 'getFilteredUtilisateurs'])->name('index');
        
        // Créer un utilisateur
        Route::post('/', [GestionAccesController::class, 'storeUtilisateur'])->name('store');
        
        // Voir les détails d'un utilisateur
        Route::get('/{id}', [GestionAccesController::class, 'showUtilisateur'])->name('show');
        
        // Récupérer les données pour édition
        Route::get('/{id}/edit', [GestionAccesController::class, 'editUtilisateur'])->name('edit');
        
        // Mettre à jour un utilisateur
        Route::put('/{id}', [GestionAccesController::class, 'updateUtilisateur'])->name('update');
        
        // Supprimer un utilisateur
        Route::delete('/{id}', [GestionAccesController::class, 'destroyUtilisateur'])->name('destroy');
        
        // Permissions individuelles - voir
        Route::get('/{id}/permissions', [GestionAccesController::class, 'getPermissionsIndividuelles'])->name('permissions');
        
        // Permissions individuelles - sauvegarder
        Route::post('/{id}/permissions', [GestionAccesController::class, 'savePermissionsIndividuelles'])->name('save-permissions');
    });
    
    // ==========================================
    // ROUTES POUR LES PERMISSIONS
    // ==========================================
    Route::prefix('permissions')->name('permissions.')->group(function () {
        
        // Récupérer la liste des permissions
        Route::get('/', [GestionAccesController::class, 'getFilteredPermissions'])->name('index');
        
        // Regroupement par module
        Route::get('/modules', [GestionAccesController::class, 'getPermissionsByModule'])->name('modules');
    });
    
    // ==========================================
    // ROUTES UTILITAIRES
    // ==========================================
    
    // Rafraîchir un onglet
    Route::post('/refresh-tab', [GestionAccesController::class, 'refreshTab'])->name('refresh-tab');
    
    // Vérifier l'accès à un rôle
    Route::get('/check-role-access/{roleId}', [GestionAccesController::class, 'checkRoleAccess'])->name('check-role-access');
    
    // Vérifier l'accès à un utilisateur
    Route::get('/check-user-access/{userId}', [GestionAccesController::class, 'checkUserAccess'])->name('check-user-access');
    
    // Obtenir l'ID de l'établissement courant
    Route::get('/current-etablissement', [GestionAccesController::class, 'getCurrentEtablissementId'])->name('current-etablissement');
});