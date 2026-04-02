<?php

use App\Http\Controllers\CoursController;
use App\Http\Controllers\StructurePedagogiqueController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de gestion des cours
| Tables concernées : cours
|--------------------------------------------------------------------------
*/

Route::prefix('cours')->name('cours.')->group(function () {
    
    // ==========================================
    // LISTE ET RECHERCHE
    // ==========================================
    Route::get('/', [CoursController::class, 'index'])->name('index');
    Route::get('/search', [CoursController::class, 'search'])->name('search');
    Route::get('/stats', [CoursController::class, 'stats'])->name('stats');
    Route::get('/export', [CoursController::class, 'export'])->name('export');
    
    // ==========================================
    // EMPLOI DU TEMPS
    // ==========================================
    Route::get('/calendrier', [CoursController::class, 'calendrier'])->name('calendrier');
    Route::get('/emploi-du-temps/enseignant/{enseignantId}', [CoursController::class, 'emploiDuTempsEnseignant'])->name('emploi.enseignant');
    Route::get('/emploi-du-temps/classe/{classeId}', [CoursController::class, 'emploiDuTempsClasse'])->name('emploi.classe');
    Route::get('/emploi-du-temps/salle/{classeId}', [CoursController::class, 'emploiDuTempsSalle'])->name('emploi.salle');
    Route::get('/generer-pdf-horaire', [CoursController::class, 'genererPdfHoraire'])->name('pdf.horaire');
    Route::get('/previsualiser-horaire', [CoursController::class, 'previsualiserHoraire'])->name('preview.horaire');
    
    // ==========================================
    // VÉRIFICATION
    // ==========================================
    Route::post('/check-conflits', [CoursController::class, 'checkConflits'])->name('check.conflits');
    
    // ==========================================
    // CRÉATION SIMPLE
    // ==========================================
    Route::get('/create', [CoursController::class, 'create'])->name('create');
    Route::post('/store', [CoursController::class, 'store'])->name('store');
    
    // ==========================================
    // CRÉATION MULTIPLE
    // ==========================================
    Route::get('/create-multiple', [CoursController::class, 'createMultiple'])->name('create.multiple');
    Route::post('/store-multiple', [CoursController::class, 'storeMultiple'])->name('store.multiple');
    Route::get('/multiple-success/{batchId}', [CoursController::class, 'multipleSuccess'])->name('multiple.success');
    
    // ==========================================
    // CONSULTATION
    // ==========================================
    Route::get('/show/{id}', [CoursController::class, 'show'])->name('show');
    
    // ==========================================
    // ÉDITION SIMPLE
    // ==========================================
    Route::get('/edit/{id}', [CoursController::class, 'edit'])->name('edit');
    Route::put('/update/{cours}', [CoursController::class, 'update'])->name('update');
    Route::put('/speed/{cours}', [CoursController::class, 'updateSpeed'])->name('update.speed');
    
    // ==========================================
    // ÉDITION MULTIPLE
    // ==========================================
    Route::get('/edit-multiple', [CoursController::class, 'editMultiple'])->name('edit.multiple');
    Route::put('/update-multiple', [CoursController::class, 'updateMultiple'])->name('update.multiple');
    Route::get('/multiple-update-success/{batchId}', [CoursController::class, 'multipleUpdateSuccess'])->name('multiple.update.success');
    
    // ==========================================
    // ACTIONS SUR LES COURS
    // ==========================================
    Route::put('/{cours}/archiver', [CoursController::class, 'archiver'])->name('archiver');
    Route::put('/{cours}/reactiver', [CoursController::class, 'reactiver'])->name('reactiver');
    Route::put('/{cours}/annuler', [CoursController::class, 'annuler'])->name('annuler');
    Route::put('/{cours}/assigner-remplacant', [CoursController::class, 'assignerRemplacant'])->name('assigner.remplacant');
    Route::post('/mass-archive', [CoursController::class, 'massArchive'])->name('mass.archive');
    Route::post('/mass-reactivate', [CoursController::class, 'massReactivate'])->name('mass.reactivate');
    Route::post('/{id}/duplicate', [CoursController::class, 'duplicate'])->name('duplicate');
    Route::delete('/delete/{cours}', [CoursController::class, 'delete'])->name('delete');
    
    // ==========================================
    // COURS À REMPLACER
    // ==========================================
    Route::get('/a-remplacer', [CoursController::class, 'coursARemplacer'])->name('a.remplacer');
    
    // ==========================================
    // HISTORIQUE
    // ==========================================
    Route::get('/historique', [CoursController::class, 'historique'])->name('historique');
});

/*
|--------------------------------------------------------------------------
| Routes de gestion de la structure pédagogique
| Tables concernées : niveaux_scolaires, sections, options
|--------------------------------------------------------------------------
*/

Route::prefix('structure-pedagogique')->name('structure-pedagogique.')->group(function () {
    
    // ==========================================
    // PAGE PRINCIPALE AVEC 3 ONGLETS
    // ==========================================
    Route::get('/', [StructurePedagogiqueController::class, 'index'])->name('index');
    
    // ==========================================
    // CRUD POUR LES NIVEAUX SCOLAIRES
    // ==========================================
    Route::post('/niveaux', [StructurePedagogiqueController::class, 'storeNiveau'])->name('niveaux.store');
    Route::put('/niveaux/{id}', [StructurePedagogiqueController::class, 'updateNiveau'])->name('niveaux.update');
    Route::delete('/niveaux/{id}', [StructurePedagogiqueController::class, 'destroyNiveau'])->name('niveaux.destroy');
   
    Route::get('/structure-pedagogique/prochain-ordre', [StructurePedagogiqueController::class, 'getProchainOrdre'])
    ->name('prochain-ordre');
    // ==========================================
    // CRUD POUR LES SECTIONS
    // ==========================================
    Route::post('/sections', [StructurePedagogiqueController::class, 'storeSection'])->name('sections.store');
    Route::put('/sections/{id}', [StructurePedagogiqueController::class, 'updateSection'])->name('sections.update');
    Route::delete('/sections/{id}', [StructurePedagogiqueController::class, 'destroySection'])->name('sections.destroy');
    
    // ==========================================
    // CRUD POUR LES OPTIONS
    // ==========================================
    Route::post('/options', [StructurePedagogiqueController::class, 'storeOption'])->name('options.store');
    Route::put('/options/{id}', [StructurePedagogiqueController::class, 'updateOption'])->name('options.update');
    Route::delete('/options/{id}', [StructurePedagogiqueController::class, 'destroyOption'])->name('options.destroy');
    
    // ==========================================
    // API POUR LES SÉLECTS DYNAMIQUES
    // ==========================================
    Route::get('/options-by-section/{sectionId}', [StructurePedagogiqueController::class, 'getOptionsBySection'])->name('api.options-by-section');
    Route::get('/sections-list', [StructurePedagogiqueController::class, 'getSections'])->name('api.sections');
    Route::get('/niveaux-list', [StructurePedagogiqueController::class, 'getNiveaux'])->name('api.niveaux');
    Route::get('/stats', [StructurePedagogiqueController::class, 'getStats'])->name('api.stats');
});