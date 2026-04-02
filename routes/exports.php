<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExportController;

/*
|--------------------------------------------------------------------------
| Routes d'export globales
| Protégées par authentification
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', \App\Http\Middleware\ChargementPages::class])->prefix('exports')->name('exports.')->group(function () {
    
    // ========================================================
    // EXPORTS ÉLÈVES
    // ========================================================
    Route::prefix('eleves')->name('eleves.')->group(function () {
        Route::get('/liste', [ExportController::class, 'exportElevesListe'])
            ->name('liste');
        Route::get('/classe/{classeId}', [ExportController::class, 'exportElevesParClasse'])
            ->name('par-classe');
        Route::get('/annuaire', [ExportController::class, 'exportAnnuaireEleves'])
            ->name('annuaire');
        Route::get('/cartes-scolaires', [ExportController::class, 'exportCartesScolaires'])
            ->name('cartes-scolaires');
        Route::get('/contacts-urgence', [ExportController::class, 'exportContactsUrgence'])
            ->name('contacts-urgence');
    });
    
    // ========================================================
    // EXPORTS ENSEIGNANTS
    // ========================================================
    Route::prefix('enseignants')->name('enseignants.')->group(function () {
        Route::get('/liste', [ExportController::class, 'exportEnseignantsListe'])
            ->name('liste');
        Route::get('/annuaire', [ExportController::class, 'exportAnnuaireEnseignants'])
            ->name('annuaire');
        Route::get('/emplois-temps', [ExportController::class, 'exportEmploisTempsEnseignants'])
            ->name('emplois-temps');
    });
    
    // ========================================================
    // EXPORTS CLASSES
    // ========================================================
    Route::prefix('classes')->name('classes.')->group(function () {
        Route::get('/liste', [ExportController::class, 'exportClassesListe'])
            ->name('liste');
        Route::get('/effectifs', [ExportController::class, 'exportEffectifsClasses'])
            ->name('effectifs');
        Route::get('/emplois-temps', [ExportController::class, 'exportEmploisTempsClasses'])
            ->name('emplois-temps');
    });
    
    // ========================================================
    // EXPORTS PÉDAGOGIQUES
    // ========================================================
    Route::prefix('pedagogie')->name('pedagogie.')->group(function () {
        Route::get('/notes', [ExportController::class, 'exportNotes'])
            ->name('notes');
        Route::get('/bulletins', [ExportController::class, 'exportBulletins'])
            ->name('bulletins');
        Route::get('/evaluations', [ExportController::class, 'exportEvaluations'])
            ->name('evaluations');
        Route::get('/releve-notes/{eleveId}', [ExportController::class, 'exportReleveNotes'])
            ->name('releve-notes');
        Route::get('/moyennes-classes', [ExportController::class, 'exportMoyennesClasses'])
            ->name('moyennes-classes');
        Route::get('/palmares', [ExportController::class, 'exportPalmares'])
            ->name('palmares');
    });
    
    // ========================================================
    // EXPORTS FINANCIERS
    // ========================================================
    Route::prefix('finance')->name('finance.')->group(function () {
        Route::get('/paiements', [ExportController::class, 'exportPaiements'])
            ->name('paiements');
        Route::get('/recus/{paiementId}', [ExportController::class, 'exportRecu'])
            ->name('recu');
        Route::get('/recus-multiple', [ExportController::class, 'exportRecusMultiple'])
            ->name('recus-multiple');
        Route::get('/factures', [ExportController::class, 'exportFactures'])
            ->name('factures');
        Route::get('/journal-caisse', [ExportController::class, 'exportJournalCaisse'])
            ->name('journal-caisse');
        Route::get('/soldes-eleves', [ExportController::class, 'exportSoldesEleves'])
            ->name('soldes-eleves');
        Route::get('/impayes', [ExportController::class, 'exportImpayes'])
            ->name('impayes');
        Route::get('/rapport-annuel', [ExportController::class, 'exportRapportAnnuelFinance'])
            ->name('rapport-annuel');
    });
    
    // ========================================================
    // EXPORTS FRAIS SCOLAIRES
    // ========================================================
    Route::prefix('frais')->name('frais.')->group(function () {
        Route::get('/liste', [ExportController::class, 'exportFraisListe'])
            ->name('liste');
        Route::get('/echeanciers', [ExportController::class, 'exportEcheanciers'])
            ->name('echeanciers');
    });
    
    // ========================================================
    // EXPORTS ABSENCES
    // ========================================================
    Route::prefix('absences')->name('absences.')->group(function () {
        Route::get('/eleves', [ExportController::class, 'exportAbsencesEleves'])
            ->name('eleves');
        Route::get('/enseignants', [ExportController::class, 'exportAbsencesEnseignants'])
            ->name('enseignants');
        Route::get('/journal', [ExportController::class, 'exportJournalAbsences'])
            ->name('journal');
        Route::get('/retards', [ExportController::class, 'exportRetards'])
            ->name('retards');
    });
    
    // ========================================================
    // EXPORTS STATISTIQUES
    // ========================================================
    Route::prefix('statistiques')->name('statistiques.')->group(function () {
        Route::get('/effectifs', [ExportController::class, 'exportStatistiquesEffectifs'])
            ->name('effectifs');
        Route::get('/reussite', [ExportController::class, 'exportStatistiquesReussite'])
            ->name('reussite');
        Route::get('/finance', [ExportController::class, 'exportStatistiquesFinance'])
            ->name('finance');
        Route::get('/presence', [ExportController::class, 'exportStatistiquesPresence'])
            ->name('presence');
    });
    
    // ========================================================
    // EXPORTS ANNUELS
    // ========================================================
    Route::prefix('annuels')->name('annuels.')->group(function () {
        Route::get('/annuaire-complet', [ExportController::class, 'exportAnnuaireComplet'])
            ->name('annuaire-complet');
        Route::get('/statistiques-annuelles', [ExportController::class, 'exportStatistiquesAnnuelles'])
            ->name('statistiques-annuelles');
        Route::get('/rapport-annuel', [ExportController::class, 'exportRapportAnnuel'])
            ->name('rapport-annuel');
    });
    
    // ========================================================
    // EXPORTS COMMUNICATION
    // ========================================================
    Route::prefix('communication')->name('communication.')->group(function () {
        Route::get('/contacts-parents', [ExportController::class, 'exportContactsParents'])
            ->name('contacts-parents');
        Route::get('/contacts-enseignants', [ExportController::class, 'exportContactsEnseignants'])
            ->name('contacts-enseignants');
        Route::get('/emails-list', [ExportController::class, 'exportEmailsList'])
            ->name('emails-list');
        Route::get('/telephones-list', [ExportController::class, 'exportTelephonesList'])
            ->name('telephones-list');
    });
    
    // ========================================================
    // EXPORTS FORMATS SPÉCIFIQUES
    // ========================================================
    Route::prefix('formats')->name('formats.')->group(function () {
        // Format Excel
        Route::get('/excel/{type}', [ExportController::class, 'exportExcel'])
            ->name('excel');
        
        // Format CSV
        Route::get('/csv/{type}', [ExportController::class, 'exportCsv'])
            ->name('csv');
        
        // Format PDF
        Route::get('/pdf/{type}', [ExportController::class, 'exportPdf'])
            ->name('pdf');
        
        // Format Word
        Route::get('/word/{type}', [ExportController::class, 'exportWord'])
            ->name('word');
        
        // Format Impression
        Route::get('/print/{type}', [ExportController::class, 'exportPrint'])
            ->name('print');
    });
    
    // ========================================================
    // EXPORTS PAR LOT (BATCH)
    // ========================================================
    Route::prefix('batch')->name('batch.')->group(function () {
        Route::post('/eleves', [ExportController::class, 'exportBatchEleves'])
            ->name('eleves');
        Route::post('/bulletins', [ExportController::class, 'exportBatchBulletins'])
            ->name('bulletins');
        Route::post('/recus', [ExportController::class, 'exportBatchRecus'])
            ->name('recus');
        Route::post('/cartes-scolaires', [ExportController::class, 'exportBatchCartesScolaires'])
            ->name('cartes-scolaires');
    });
    
    // ========================================================
    // EXPORTS PERSONNALISÉS
    // ========================================================
    Route::prefix('personnalise')->name('personnalise.')->group(function () {
        Route::post('/construire', [ExportController::class, 'construireExportPersonnalise'])
            ->name('construire');
        Route::get('/telecharger/{exportId}', [ExportController::class, 'telechargerExportPersonnalise'])
            ->name('telecharger');
    });
});

// ========================================================
// ROUTES D'EXPORT SIMPLES (SANS PRÉFIXE)
// ========================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/export/eleves', [ExportController::class, 'exportEleves'])
        ->name('export.eleves');
    Route::get('/export/enseignants', [ExportController::class, 'exportEnseignants'])
        ->name('export.enseignants');
    Route::get('/export/classes', [ExportController::class, 'exportClasses'])
        ->name('export.classes');
    Route::get('/export/paiements', [ExportController::class, 'exportPaiementsSimple'])
        ->name('export.paiements');
    Route::get('/export/absences', [ExportController::class, 'exportAbsences'])
        ->name('export.absences');
    Route::get('/export/notes/{evaluationId}', [ExportController::class, 'exportNotesEvaluation'])
        ->name('export.notes');
});

// ========================================================
// EXPORTS AVEC PARAMÈTRES DE FILTRAGE
// ========================================================
Route::middleware(['auth'])->prefix('export/filtre')->name('export.filtre.')->group(function () {
    Route::get('/eleves', [ExportController::class, 'exportElevesFiltre'])
        ->name('eleves');
    Route::get('/paiements', [ExportController::class, 'exportPaiementsFiltre'])
        ->name('paiements');
    Route::get('/absences', [ExportController::class, 'exportAbsencesFiltre'])
        ->name('absences');
    Route::get('/notes', [ExportController::class, 'exportNotesFiltre'])
        ->name('notes');
});

// ========================================================
// TÉLÉCHARGEMENT DE FICHIERS GÉNÉRÉS
// ========================================================
Route::middleware(['auth'])->prefix('telechargement')->name('telechargement.')->group(function () {
    Route::get('/{filename}', [ExportController::class, 'telechargerFichier'])
        ->name('fichier')
        ->where('filename', '.*');
});