<?php
// app/Console/Commands/CleanOldPresences.php

namespace App\Console\Commands;

use App\Models\Presence;
use App\Models\StatistiquesAssiduite;
use App\Models\NotificationSms;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanOldPresences extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'presences:clean
                            {--days=365 : Nombre de jours à conserver}
                            {--dry-run : Simuler sans supprimer}
                            {--etablissement= : ID de l\'établissement spécifique}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoie les anciennes données de présences';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) $this->option('days');
        $dryRun = $this->option('dry-run');
        $etablissementId = $this->option('etablissement');
        $dateLimite = Carbon::now()->subDays($days);

        $this->info("🧹 Début nettoyage des anciennes données");
        $this->info("📅 Conservation des données depuis: " . $dateLimite->format('d/m/Y'));
        
        if ($dryRun) {
            $this->warn("⚠️  Mode DRY RUN - Aucune suppression réelle");
        }

        try {
            DB::beginTransaction();

            // Compter les enregistrements à supprimer
            $queryPresences = Presence::where('date_presence', '<', $dateLimite);
            $queryStats = StatistiquesAssiduite::where('created_at', '<', $dateLimite);
            $queryNotifications = NotificationSms::where('created_at', '<', $dateLimite);

            if ($etablissementId) {
                $queryPresences->where('etablissement_id', $etablissementId);
                $queryStats->where('etablissement_id', $etablissementId);
                $queryNotifications->where('etablissement_id', $etablissementId);
            }

            $countPresences = $queryPresences->count();
            $countStats = $queryStats->count();
            $countNotifications = $queryNotifications->count();

            $this->info("\n📊 Enregistrements à supprimer:");
            $this->table(
                ['Table', 'Nombre'],
                [
                    ['Presences', $countPresences],
                    ['Statistiques assiduité', $countStats],
                    ['Notifications SMS', $countNotifications],
                    ['TOTAL', $countPresences + $countStats + $countNotifications],
                ]
            );

            if (!$dryRun && ($countPresences > 0 || $countStats > 0 || $countNotifications > 0)) {
                if ($this->confirm('Confirmez-vous la suppression de ces données ?')) {
                    // Supprimer les notifications d'abord (clés étrangères)
                    $deletedNotifications = $queryNotifications->delete();
                    $this->info("✅ {$deletedNotifications} notifications supprimées");

                    // Supprimer les présences
                    $deletedPresences = $queryPresences->delete();
                    $this->info("✅ {$deletedPresences} présences supprimées");

                    // Supprimer les statistiques
                    $deletedStats = $queryStats->delete();
                    $this->info("✅ {$deletedStats} statistiques supprimées");

                    DB::commit();

                    $this->info("\n🎉 Nettoyage terminé !");
                    
                    Log::info('Nettoyage anciennes données', [
                        'presences_supprimees' => $deletedPresences,
                        'stats_supprimees' => $deletedStats,
                        'notifications_supprimees' => $deletedNotifications,
                        'date_limite' => $dateLimite->format('Y-m-d')
                    ]);
                } else {
                    $this->info("❌ Suppression annulée");
                    DB::rollBack();
                }
            } elseif ($dryRun) {
                $this->info("✅ Simulation terminée - Aucune donnée supprimée");
            } else {
                $this->info("✅ Aucune donnée à supprimer");
            }

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("❌ Erreur: " . $e->getMessage());
            Log::error('Erreur nettoyage anciennes données', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }

        return 0;
    }
}