<?php
// routes/dashboards/administration.php

use App\Http\Controllers\AdministrationDashboardController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// =============================================================================
// DASHBOARD ADMINISTRATION
// =============================================================================

/**
 * Dashboard principal pour l'administration
 * 
 * Rôles autorisés :
 * - admin : Administrateur de l'établissement
 * - direction : Direction de l'école
 * - secretaire : Secrétariat
 * - comptable : Gestion financière
 * - censeur : Discipline
 * - prefet : Gestion des études
 * - bibliothecaire : Bibliothèque
 * - administration : Autres rôles administratifs
 */
Route::get('/administration', [AdministrationDashboardController::class, 'index'])
    ->name('administration')
    ->middleware(CheckRole::class . ':admin,direction,secretaire,comptable,censeur,prefet,bibliothecaire,administration');

// =============================================================================
// API ET ROUTES AJAX POUR LE DASHBOARD
// =============================================================================

/**
 * Récupérer les statistiques en temps réel (AJAX)
 */
Route::get('/administration/stats', [AdministrationDashboardController::class, 'stats'])
    ->name('administration.stats')
    ->middleware(CheckRole::class . ':admin,direction,secretaire,comptable,censeur,prefet,bibliothecaire,administration');

/**
 * Récupérer les activités récentes (AJAX)
 */
Route::get('/administration/activites', [AdministrationDashboardController::class, 'activitesRecentes'])
    ->name('administration.activites')
    ->middleware(CheckRole::class . ':admin,direction,secretaire,comptable,censeur,prefet,bibliothecaire,administration');

/**
 * Récupérer les alertes (AJAX)
 */
Route::get('/administration/alertes', [AdministrationDashboardController::class, 'alertes'])
    ->name('administration.alertes')
    ->middleware(CheckRole::class . ':admin,direction,secretaire,comptable,censeur,prefet,bibliothecaire,administration');

/**
 * Exporter le rapport du tableau de bord (PDF/CSV)
 */
Route::get('/administration/export', [AdministrationDashboardController::class, 'export'])
    ->name('administration.export')
    ->middleware(CheckRole::class . ':admin,direction,comptable');