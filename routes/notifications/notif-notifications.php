<?php
// routes/notifications/notif-notifications.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Routes de gestion des notifications
| Tables concernées : notifications
|--------------------------------------------------------------------------
*/

// ==========================================
// PAGES PRINCIPALES
// ==========================================
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');

// ==========================================
// ACTIONS INDIVIDUELLES
// ==========================================
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

// ==========================================
// ACTIONS DE MASSE - CORRIGÉES
// ==========================================
Route::post('/notifications/mass-read', [NotificationController::class, 'massMarkAsRead'])->name('notifications.mass-read');
Route::post('/notifications/mass-delete', [NotificationController::class, 'massDestroy'])->name('notifications.mass-delete');
// Note: J'ai changé DELETE en POST pour éviter les problèmes de méthode

// ==========================================
// API ENDPOINTS (pour AJAX)
// ==========================================
Route::get('/api/notifications/dropdown', [NotificationController::class, 'getDropdownNotifications'])->name('api.notifications.dropdown');
Route::get('/api/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('api.notifications.unread-count');