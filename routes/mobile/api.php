<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MobileEleveController;

/*
|--------------------------------------------------------------------------
| API Mobile pour les élèves
| Authentification via token (Sanctum)
|--------------------------------------------------------------------------
*/

Route::prefix('mobile')->name('mobile.')->group(function () {
    // Routes publiques
    Route::post('/login', [MobileEleveController::class, 'login'])->name('login');
    
    // Routes protégées par token
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [MobileEleveController::class, 'logout'])->name('logout');
        Route::get('/profile', [MobileEleveController::class, 'profile'])->name('profile');
        Route::get('/notes', [MobileEleveController::class, 'notes'])->name('notes');
        Route::get('/emploi-du-temps', [MobileEleveController::class, 'emploiDuTemps'])->name('emploi-du-temps');
        Route::get('/paiements', [MobileEleveController::class, 'paiements'])->name('paiements');
        Route::get('/absences', [MobileEleveController::class, 'absences'])->name('absences');
        Route::get('/bulletins', [MobileEleveController::class, 'bulletins'])->name('bulletins');
        Route::get('/communications', [MobileEleveController::class, 'communications'])->name('communications');
        Route::post('/communications/{id}/lu', [MobileEleveController::class, 'marquerCommunicationLue'])->name('communications.lu');
    });
});