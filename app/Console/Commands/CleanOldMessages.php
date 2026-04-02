<?php
// app/Console/Commands/CleanOldMessages.php

namespace App\Console\Commands;

use App\Models\AccuseReception;
use App\Models\EchangeDirection;
use App\Models\MessageDirection;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanOldMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'messages:clean 
                            {--months=6 : Nombre de mois de conservation}
                            {--soft-delete : Utiliser soft delete au lieu de suppression définitive}
                            {--dry-run : Simuler sans supprimer}
                            {--etablissement= : ID de l\'établissement spécifique}
                            {--force : Forcer l\'exécution même en production}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoyer automatiquement les anciens messages (échanges parents-direction)';

    /**
     * Durées de conservation par type (en mois)
     */
    protected $conservation = [
        'messages_fermes' => 6,
        'messages_traites' => 12,
        'echanges_anciens' => 6,
        'accuses_anciens' => 12,
    ];

    /**
     * Statistiques du nettoyage
     */
    protected $stats = [
        'messages_fermes' => 0,
        'messages_traites' => 0,
        'echanges' => 0,
        'accuses' => 0,
        'pieces_jointes' => 0,
        'pieces_jointes_taille' => 0,
        'erreurs_fichiers' => 0,
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $months = (int) $this->option('months');
        $softDelete = $this->option('soft-delete');
        $dryRun = $this->option('dry-run');
        $etablissementId = $this->option('etablissement');
        $force = $this->option('force');

        // Vérifier si on est en production et si force n'est pas utilisé
        if (app()->environment('production') && !$force && !$dryRun) {
            $this->error('⚠️  EXÉCUTION EN PRODUCTION DÉTECTÉE !');
            $this->error('Utilisez --force pour confirmer l\'exécution en production');
            $this->error('Ou --dry-run pour simuler sans supprimer');
            return Command::FAILURE;
        }

        $this->info('🧹 NETTOYAGE AUTOMATIQUE DES MESSAGES');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('📅 Date d\'exécution : ' . Carbon::now()->format('d/m/Y H:i:s'));
        $this->info('🏢 Environnement : ' . app()->environment());
        
        if ($etablissementId) {
            $this->info('🏫 Établissement ciblé : ID ' . $etablissementId);
        } else {
            $this->info('🌍 Tous les établissements');
        }
        
        $this->info('⏱️  Conservation : ' . $months . ' mois');
        
        if ($dryRun) {
            $this->warn('⚠️  MODE DRY RUN : aucune suppression réelle');
        }
        
        if ($softDelete) {
            $this->info('📦 MODE SOFT DELETE : les données seront marquées deleted_at');
        } else {
            $this->warn('⚠️  MODE HARD DELETE : suppression définitive des données');
        }
        
        $this->info('');
        
        // Démarrer la transaction pour garantir l'intégrité
        DB::beginTransaction();
        
        try {
            // 1️⃣ Nettoyer les messages fermés
            $this->cleanClosedMessages($months, $softDelete, $dryRun, $etablissementId);
            
            // 2️⃣ Nettoyer les messages traités sans activité
            $this->cleanProcessedMessages($months, $softDelete, $dryRun, $etablissementId);
            
            // 3️⃣ Nettoyer les échanges anciens
            $this->cleanOldExchanges($months, $softDelete, $dryRun, $etablissementId);
            
            // 4️⃣ Nettoyer les accusés de réception anciens
            $this->cleanOldAccuses($months, $softDelete, $dryRun);
            
            // 5️⃣ Nettoyer les pièces jointes orphelines
            $this->cleanOrphanAttachments($dryRun);
            
            // 6️⃣ Nettoyer les accusés orphelins
            $this->cleanOrphanAccuses($dryRun);
            
            if (!$dryRun) {
                DB::commit();
                $this->info('');
                $this->info('✅ Transaction validée');
            } else {
                DB::rollBack();
                $this->info('');
                $this->info('🔍 Mode dry run - transaction annulée');
            }
            
            // Afficher les statistiques
            $this->showStats();
            
            // Journaliser l'exécution
            $this->logExecution();
            
            $this->info('');
            $this->info('✅ Nettoyage terminé avec succès');
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Erreur lors du nettoyage : ' . $e->getMessage());
            Log::error('CleanOldMessages error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Command::FAILURE;
        }
    }

    /**
     * Nettoyer les messages fermés
     */
    private function cleanClosedMessages($months, $softDelete, $dryRun, $etablissementId)
    {
        $dateLimit = Carbon::now()->subMonths($months);
        
        $query = MessageDirection::where('statut', 'ferme')
            ->where('date_cloture', '<', $dateLimit)
            ->whereNull('deleted_at');
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $count = $query->count();
        
        if ($count === 0) {
            $this->line("📭 Messages fermés : aucun à nettoyer (> {$months} mois)");
            return;
        }
        
        $this->warn("📨 Messages fermés à nettoyer : {$count} (clôturés avant " . $dateLimit->format('d/m/Y') . ")");
        
        if (!$dryRun) {
            if ($softDelete) {
                $query->update(['deleted_at' => now()]);
                $this->info("   ✅ {$count} message(s) marqué(s) comme supprimés");
            } else {
                $messageIds = $query->pluck('id');
                
                $echangesCount = EchangeDirection::whereIn('message_direction_id', $messageIds)->count();
                EchangeDirection::whereIn('message_direction_id', $messageIds)->delete();
                $this->info("   📝 {$echangesCount} échange(s) lié(s) supprimé(s)");
                
                $accusesCount = AccuseReception::whereIn('echange_id', function($q) use ($messageIds) {
                    $q->select('id')->from('echanges_direction')->whereIn('message_direction_id', $messageIds);
                })->count();
                AccuseReception::whereIn('echange_id', function($q) use ($messageIds) {
                    $q->select('id')->from('echanges_direction')->whereIn('message_direction_id', $messageIds);
                })->delete();
                $this->info("   📋 {$accusesCount} accusé(s) lié(s) supprimé(s)");
                
                $query->delete();
                $this->info("   ✅ {$count} message(s) supprimés définitivement");
            }
            
            $this->stats['messages_fermes'] = $count;
        }
    }

    /**
     * Nettoyer les messages traités sans activité
     */
    private function cleanProcessedMessages($months, $softDelete, $dryRun, $etablissementId)
    {
        $dateLimit = Carbon::now()->subMonths($months);
        
        $query = MessageDirection::where('statut', 'traite')
            ->where('updated_at', '<', $dateLimit)
            ->whereDoesntHave('echanges', function ($q) use ($dateLimit) {
                $q->where('created_at', '>', $dateLimit);
            })
            ->whereNull('deleted_at');
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $count = $query->count();
        
        if ($count === 0) {
            $this->line("📭 Messages traités : aucun à nettoyer (> {$months} mois sans activité)");
            return;
        }
        
        $this->warn("📨 Messages traités à nettoyer : {$count} (dernière activité avant " . $dateLimit->format('d/m/Y') . ")");
        
        if (!$dryRun) {
            if ($softDelete) {
                $query->update(['deleted_at' => now()]);
                $this->info("   ✅ {$count} message(s) marqué(s) comme supprimés");
            } else {
                $messageIds = $query->pluck('id');
                
                $echangesCount = EchangeDirection::whereIn('message_direction_id', $messageIds)->count();
                EchangeDirection::whereIn('message_direction_id', $messageIds)->delete();
                $this->info("   📝 {$echangesCount} échange(s) lié(s) supprimé(s)");
                
                $query->delete();
                $this->info("   ✅ {$count} message(s) supprimés définitivement");
            }
            
            $this->stats['messages_traites'] = $count;
        }
    }

    /**
     * Nettoyer les échanges anciens
     */
    private function cleanOldExchanges($months, $softDelete, $dryRun, $etablissementId)
    {
        $dateLimit = Carbon::now()->subMonths($months);
        
        $query = EchangeDirection::where('created_at', '<', $dateLimit)
            ->whereDoesntHave('message', function($q) {
                $q->whereNull('deleted_at');
            })
            ->whereNull('deleted_at');
        
        if ($etablissementId) {
            $query->whereHas('message', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        
        $count = $query->count();
        
        if ($count === 0) {
            $this->line("💬 Échanges orphelins : aucun à nettoyer");
            return;
        }
        
        $this->warn("💬 Échanges orphelins à nettoyer : {$count}");
        
        if (!$dryRun) {
            if ($softDelete) {
                $query->update(['deleted_at' => now()]);
                $this->info("   ✅ {$count} échange(s) marqué(s) comme supprimés");
            } else {
                $query->delete();
                $this->info("   ✅ {$count} échange(s) supprimés définitivement");
            }
            
            $this->stats['echanges'] = $count;
        }
    }

    /**
     * Nettoyer les accusés de réception anciens
     */
    private function cleanOldAccuses($months, $softDelete, $dryRun)
    {
        $dateLimit = Carbon::now()->subMonths($months);
        
        $query = AccuseReception::where('created_at', '<', $dateLimit)
            ->whereNull('deleted_at');
        
        $count = $query->count();
        
        if ($count === 0) {
            $this->line("📋 Accusés : aucun à nettoyer (> {$months} mois)");
            return;
        }
        
        $this->warn("📋 Accusés à nettoyer : {$count} (créés avant " . $dateLimit->format('d/m/Y') . ")");
        
        if (!$dryRun) {
            if ($softDelete) {
                $query->update(['deleted_at' => now()]);
                $this->info("   ✅ {$count} accusé(s) marqué(s) comme supprimés");
            } else {
                $query->delete();
                $this->info("   ✅ {$count} accusé(s) supprimés définitivement");
            }
            
            $this->stats['accuses'] = $count;
        }
    }

    /**
     * Nettoyer les pièces jointes orphelines
     */
    private function cleanOrphanAttachments($dryRun)
    {
        $storagePath = storage_path('app/public/messages');
        
        if (!is_dir($storagePath)) {
            $this->line("📁 Dossier messages inexistant");
            return;
        }
        
        // Récupérer toutes les pièces jointes référencées
        $referencedPaths = [];
        
        // Depuis les messages
        MessageDirection::whereNotNull('pieces_jointes')
            ->chunk(100, function($messages) use (&$referencedPaths) {
                foreach ($messages as $message) {
                    if (!empty($message->pieces_jointes)) {
                        foreach ($message->pieces_jointes as $piece) {
                            if (isset($piece['path'])) {
                                $referencedPaths[] = $piece['path'];
                            }
                        }
                    }
                }
            });
        
        // Depuis les échanges
        EchangeDirection::whereNotNull('pieces_jointes')
            ->chunk(100, function($echanges) use (&$referencedPaths) {
                foreach ($echanges as $echange) {
                    if (!empty($echange->pieces_jointes)) {
                        foreach ($echange->pieces_jointes as $piece) {
                            if (isset($piece['path'])) {
                                $referencedPaths[] = $piece['path'];
                            }
                        }
                    }
                }
            });
        
        $referencedPaths = array_unique($referencedPaths);
        
        // Parcourir tous les fichiers
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($storagePath, \RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        $orphanedFiles = [];
        $orphanedSize = 0;
        
        foreach ($files as $file) {
            $relativePath = str_replace(storage_path('app/public/'), '', $file->getPathname());
            $relativePath = str_replace('\\', '/', $relativePath);
            
            if (!in_array($relativePath, $referencedPaths) && $file->isFile()) {
                $orphanedFiles[] = [
                    'path' => $file->getPathname(),
                    'relative' => $relativePath,
                    'size' => @filesize($file->getPathname()) ?: 0
                ];
                $orphanedSize += $orphanedFiles[count($orphanedFiles)-1]['size'];
            }
        }
        
        $count = count($orphanedFiles);
        
        if ($count === 0) {
            $this->line("📎 Pièces jointes orphelines : aucune");
            return;
        }
        
        $this->warn("📎 Pièces jointes orphelines : {$count} fichiers (" . $this->formatSize($orphanedSize) . ")");
        
        if (!$dryRun) {
            $deleted = 0;
            $deletedSize = 0;
            $errors = 0;
            
            foreach ($orphanedFiles as $file) {
                if (file_exists($file['path'])) {
                    if (unlink($file['path'])) {
                        $deleted++;
                        $deletedSize += $file['size'];
                    } else {
                        $errors++;
                        $this->warn("   ⚠️  Impossible de supprimer : {$file['relative']}");
                    }
                } else {
                    $errors++;
                    $this->warn("   ⚠️  Fichier inexistant : {$file['relative']}");
                }
            }
            
            $this->info("   ✅ {$deleted} fichier(s) supprimés (" . $this->formatSize($deletedSize) . ")");
            if ($errors > 0) {
                $this->warn("   ⚠️  {$errors} erreur(s) (fichiers inexistants ou inaccessibles)");
            }
            
            $this->stats['pieces_jointes'] = $deleted;
            $this->stats['pieces_jointes_taille'] = $deletedSize;
            $this->stats['erreurs_fichiers'] = $errors;
        }
    }

    /**
     * Nettoyer les accusés orphelins
     */
    private function cleanOrphanAccuses($dryRun)
    {
        $orphans = AccuseReception::whereDoesntHave('echange')->get();
        $count = $orphans->count();
        
        if ($count === 0) {
            $this->line("📋 Accusés orphelins : aucun");
            return;
        }
        
        $this->warn("📋 Accusés orphelins : {$count}");
        
        if (!$dryRun) {
            foreach ($orphans as $orphan) {
                $orphan->forceDelete();
            }
            $this->info("   ✅ {$count} accusé(s) orphelin(s) supprimé(s)");
            
            $this->stats['accuses'] += $count;
        }
    }

    /**
     * Afficher les statistiques
     */
    private function showStats()
    {
        $this->info('');
        $this->info('📊 STATISTIQUES DU NETTOYAGE');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $this->info("📨 Messages fermés supprimés : {$this->stats['messages_fermes']}");
        $this->info("📨 Messages traités supprimés : {$this->stats['messages_traites']}");
        $this->info("💬 Échanges supprimés : {$this->stats['echanges']}");
        $this->info("📋 Accusés supprimés : {$this->stats['accuses']}");
        $this->info("📎 Pièces jointes supprimées : {$this->stats['pieces_jointes']} (" . $this->formatSize($this->stats['pieces_jointes_taille']) . ")");
        if ($this->stats['erreurs_fichiers'] > 0) {
            $this->warn("⚠️  Erreurs fichiers : {$this->stats['erreurs_fichiers']}");
        }
        
        // Statistiques après nettoyage
        $this->info('');
        $this->info('📈 ÉTAT APRÈS NETTOYAGE');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $messagesActifs = MessageDirection::whereNull('deleted_at')->count();
        $messagesSupprimes = MessageDirection::onlyTrashed()->count();
        $echangesActifs = EchangeDirection::whereNull('deleted_at')->count();
        $accusesActifs = AccuseReception::whereNull('deleted_at')->count();
        
        $this->info("📨 Messages actifs : {$messagesActifs}");
        $this->info("🗑️  Messages supprimés : {$messagesSupprimes}");
        $this->info("💬 Échanges actifs : {$echangesActifs}");
        $this->info("📋 Accusés actifs : {$accusesActifs}");
    }

    /**
     * Journaliser l'exécution
     */
    private function logExecution()
    {
        Log::channel('daily')->info('CleanOldMessages executed', [
            'date' => Carbon::now()->toDateTimeString(),
            'stats' => $this->stats,
            'options' => [
                'months' => $this->option('months'),
                'soft_delete' => $this->option('soft-delete'),
                'dry_run' => $this->option('dry-run'),
                'etablissement' => $this->option('etablissement'),
            ]
        ]);
    }

    /**
     * Formater la taille en octets
     */
    private function formatSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return round($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
}