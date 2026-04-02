<?php
// app/Console/Commands/UpdateAssiduiteStats.php

namespace App\Console\Commands;

use App\Models\Classe;
use App\Models\StatistiquesAssiduite;
use App\Services\PresenceService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateAssiduiteStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assiduite:update 
                            {--date= : Date spécifique (format Y-m-d)}
                            {--etablissement= : ID de l\'établissement spécifique}
                            {--classe= : ID de la classe spécifique}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Met à jour les statistiques d\'assiduité pour toutes les classes';

    protected PresenceService $presenceService;

    public function __construct(PresenceService $presenceService)
    {
        parent::__construct();
        $this->presenceService = $presenceService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $date = $this->option('date') ?? now()->format('Y-m-d');
        $etablissementId = $this->option('etablissement');
        $classeId = $this->option('classe');

        $this->info("📊 Début mise à jour des statistiques d'assiduité");
        $this->info("📅 Date: " . Carbon::parse($date)->format('d/m/Y'));

        try {
            DB::beginTransaction();

            // Construire la requête des classes
            $query = Classe::where('active', true);
            
            if ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
                $this->info("🏫 Établissement: ID {$etablissementId}");
            }
            
            if ($classeId) {
                $query->where('id', $classeId);
                $this->info("📚 Classe: ID {$classeId}");
            }

            $classes = $query->get();
            $totalClasses = $classes->count();
            $this->info("🎯 Classes à traiter: {$totalClasses}");

            $progressBar = $this->output->createProgressBar($totalClasses);
            $progressBar->start();

            $stats = [
                'total_classes' => 0,
                'total_eleves' => 0,
                'updated' => 0,
                'errors' => []
            ];

            foreach ($classes as $classe) {
                try {
                    // Mettre à jour les statistiques pour cette classe
                    $this->presenceService->mettreAJourStatistiquesMensuelles($classe->id, $date);
                    
                    $stats['total_classes']++;
                    $stats['updated'] += $this->countUpdatedRecords($classe->id, $date);
                    
                } catch (\Exception $e) {
                    $stats['errors'][] = [
                        'classe_id' => $classe->id,
                        'error' => $e->getMessage()
                    ];
                    $this->error("\nErreur classe {$classe->id}: " . $e->getMessage());
                }
                
                $progressBar->advance();
            }

            $progressBar->finish();
            DB::commit();

            $this->newLine(2);
            $this->info("✅ Mise à jour terminée !");
            $this->table(
                ['Statistique', 'Valeur'],
                [
                    ['Classes traitées', $stats['total_classes']],
                    ['Enregistrements mis à jour', $stats['updated']],
                    ['Erreurs', count($stats['errors'])],
                ]
            );

            if (!empty($stats['errors'])) {
                $this->warn("\n⚠️  Détails des erreurs:");
                foreach ($stats['errors'] as $error) {
                    $this->line("  - Classe {$error['classe_id']}: {$error['error']}");
                }
            }

            Log::info('Statistiques assiduité mises à jour', $stats);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("❌ Erreur générale: " . $e->getMessage());
            Log::error('Erreur mise à jour statistiques assiduité', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }

        return 0;
    }

    private function countUpdatedRecords(int $classeId, string $date): int
    {
        $mois = Carbon::parse($date)->month;
        $annee = Carbon::parse($date)->year;
        
        return StatistiquesAssiduite::where('classe_id', $classeId)
            ->whereMonth('created_at', $mois)
            ->whereYear('created_at', $annee)
            ->count();
    }
}