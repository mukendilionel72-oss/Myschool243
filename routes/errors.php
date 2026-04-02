<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes d'erreur
|--------------------------------------------------------------------------
*/

// Page d'erreur 404 personnalisée
Route::get('/404', function () {
    return response()->view('errors.404', [], 404);
})->name('error.404');

// Route de fallback - redirige toutes les URLs non trouvées vers la page 404
Route::fallback(function () {
    return redirect()->route('error.404');
});