<?php
// app/Console/Commands/SyncPresences.php

namespace App\Console\Commands;

use App\Models\Classe;
use App\Models\Presence;
use App\Services\PresenceService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncPresences extends Command
{
    protected $signature = 'presences:sync
                            {--date= : Date spécifique (format Y-m-d)}
                            {--classe= : ID de la classe spécifique}';
    
    protected $description = 'Synchronise les présences manquantes pour les classes';

    protected PresenceService $presenceService;

    public function __construct(PresenceService $presenceService)
    {
        parent::__construct();
        $this->presenceService = $presenceService;
    }

    public function handle()
    {
        $date = $this->option('date') ?? now()->format('Y-m-d');
        $classeId = $this->option('classe');

        $this->info("🔄 Début synchronisation des présences");
        $this->info("📅 Date: " . Carbon::parse($date)->format('d/m/Y'));

        $query = Classe::where('active', true);
        
        if ($classeId) {
            $query->where('id', $classeId);
        }

        $classes = $query->get();
        $stats = ['traitees' => 0, 'erreurs' => 0];

        foreach ($classes as $classe) {
            try {
                // Vérifier si l'appel a été fait pour cette date
                $hasPresences = Presence::where('classe_id', $classe->id)
                    ->whereDate('date_presence', $date)
                    ->exists();

                if (!$hasPresences) {
                    $this->warn("⚠️  Appel manquant pour classe {$classe->id}");
                    $stats['traitees']++;
                }

            } catch (\Exception $e) {
                $stats['erreurs']++;
                Log::error('Erreur synchronisation', [
                    'classe_id' => $classe->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $this->info("✅ Synchronisation terminée");
        $this->table(
            ['Statistique', 'Valeur'],
            [
                ['Classes traitées', $stats['traitees']],
                ['Erreurs', $stats['erreurs']],
            ]
        );

        return 0;
    }
}