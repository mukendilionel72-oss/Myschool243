<?php
// app/Observers/NoteObserver.php

namespace App\Observers;

use App\Models\Note;
use App\Services\ResultService;
use Illuminate\Support\Facades\Log;

class NoteObserver
{
    protected ResultService $resultService;

    public function __construct(ResultService $resultService)
    {
        $this->resultService = $resultService;
    }

    /**
     * Handle the Note "created" event.
     */
    public function created(Note $note): void
    {
        $this->recalculateResults($note);
    }

    /**
     * Handle the Note "updated" event.
     */
    public function updated(Note $note): void
    {
        $this->recalculateResults($note);
    }

    /**
     * Handle the Note "deleted" event.
     */
    public function deleted(Note $note): void
    {
        $this->recalculateResults($note);
    }

    /**
     * Recalculer les résultats après modification d'une note
     */
    private function recalculateResults(Note $note): void
    {
        try {
            // Récupérer l'élève et sa classe
            $eleve = $note->eleve;
            
            if (!$eleve || !$eleve->classe_actuelle_id) {
                Log::warning('Impossible de recalculer: élève sans classe', [
                    'note_id' => $note->id,
                    'eleve_id' => $note->eleve_id
                ]);
                return;
            }
            
            $classeId = $eleve->classe_actuelle_id;
            $periodeId = $note->periode_id;
            
            Log::info('🔄 Recalcul automatique après modification note', [
                'note_id' => $note->id,
                'eleve_id' => $note->eleve_id,
                'classe_id' => $classeId,
                'periode_id' => $periodeId
            ]);
            
            // Recalculer les résultats de toute la classe
            $this->resultService->calculateClassResults($classeId, $periodeId);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors du recalcul automatique', [
                'note_id' => $note->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}