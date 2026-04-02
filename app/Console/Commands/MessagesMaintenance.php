<?php
// app/Console/Commands/MessagesMaintenance.php

namespace App\Console\Commands;

use App\Models\AccuseReception;
use App\Models\EchangeDirection;
use App\Models\MessageDirection;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MessagesMaintenance extends Command
{
    protected $signature = 'messages:maintenance 
                            {--check : Vérifier l\'état des tables}
                            {--repair : Réparer les incohérences}
                            {--stats : Afficher les statistiques}';
    
    protected $description = 'Maintenance des tables de messagerie';

    public function handle()
    {
        $this->info('🔧 MAINTENANCE DES TABLES DE MESSAGERIE');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('📅 Date : ' . Carbon::now()->format('d/m/Y H:i:s'));
        
        if ($this->option('check')) {
            $this->checkIntegrity();
        }
        
        if ($this->option('repair')) {
            $this->repairInconsistencies();
        }
        
        if ($this->option('stats')) {
            $this->showStats();
        }
        
        if (!$this->option('check') && !$this->option('repair') && !$this->option('stats')) {
            $this->info('Aucune action spécifiée. Utilisez --check, --repair ou --stats');
            $this->info('Exemple: php artisan messages:maintenance --check --repair --stats');
        }
        
        return Command::SUCCESS;
    }
    
    /**
     * Vérifier l'intégrité des données
     */
    private function checkIntegrity()
    {
        $this->info('');
        $this->info('🔍 VÉRIFICATION DE L\'INTÉGRITÉ');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        // Vérifier les échanges sans message parent
        $orphanEchanges = EchangeDirection::whereDoesntHave('message')->count();
        $this->line("💬 Échanges sans message parent : " . ($orphanEchanges > 0 ? "⚠️ {$orphanEchanges}" : "✅ 0"));
        
        // Vérifier les accusés sans échange
        $orphanAccuses = AccuseReception::whereDoesntHave('echange')->count();
        $this->line("📋 Accusés sans échange : " . ($orphanAccuses > 0 ? "⚠️ {$orphanAccuses}" : "✅ 0"));
        
        // Vérifier les messages avec direction_id inexistante
        $invalidDirections = MessageDirection::whereNotNull('direction_id')
            ->whereDoesntHave('direction')
            ->count();
        $this->line("🏢 Messages avec direction inexistante : " . ($invalidDirections > 0 ? "⚠️ {$invalidDirections}" : "✅ 0"));
        
        // Vérifier les messages sans établissement
        $noEtablissement = MessageDirection::whereNull('etablissement_id')->count();
        $this->line("🏫 Messages sans établissement : " . ($noEtablissement > 0 ? "⚠️ {$noEtablissement}" : "✅ 0"));
        
        // Vérifier les messages sans référence
        $noReference = MessageDirection::whereNull('reference')->count();
        $this->line("🔖 Messages sans référence : " . ($noReference > 0 ? "⚠️ {$noReference}" : "✅ 0"));
        
        return $orphanEchanges + $orphanAccuses + $invalidDirections;
    }
    
    /**
     * Réparer les incohérences
     */
    private function repairInconsistencies()
    {
        $this->info('');
        $this->info('🔧 RÉPARATION DES INCOHÉRENCES');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        // Réparer les échanges sans message parent
        $orphanEchanges = EchangeDirection::whereDoesntHave('message')->get();
        if ($orphanEchanges->count() > 0) {
            $this->warn("💬 Suppression de {$orphanEchanges->count()} échange(s) orphelin(s)");
            foreach ($orphanEchanges as $echange) {
                $echange->forceDelete();
            }
            $this->info("   ✅ Échanges orphelins supprimés");
        } else {
            $this->info("💬 Aucun échange orphelin à réparer");
        }
        
        // Réparer les accusés sans échange
        $orphanAccuses = AccuseReception::whereDoesntHave('echange')->get();
        if ($orphanAccuses->count() > 0) {
            $this->warn("📋 Suppression de {$orphanAccuses->count()} accusé(s) orphelin(s)");
            foreach ($orphanAccuses as $accuse) {
                $accuse->forceDelete();
            }
            $this->info("   ✅ Accusés orphelins supprimés");
        } else {
            $this->info("📋 Aucun accusé orphelin à réparer");
        }
        
        // Réparer les messages sans référence
        $noReference = MessageDirection::whereNull('reference')->get();
        if ($noReference->count() > 0) {
            $this->warn("🔖 Génération de références pour {$noReference->count()} message(s)");
            foreach ($noReference as $message) {
                $message->reference = 'MSG-' . $message->created_at->format('Ymd') . '-' . strtoupper(uniqid());
                $message->save();
            }
            $this->info("   ✅ Références générées");
        } else {
            $this->info("🔖 Aucun message sans référence à réparer");
        }
    }
    
    /**
     * Afficher les statistiques
     */
    private function showStats()
    {
        $this->info('');
        $this->info('📊 STATISTIQUES DE MESSAGERIE');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        // Messages par statut
        $this->info('');
        $this->info('📨 MESSAGES');
        $this->line("   Nouveaux : " . MessageDirection::where('statut', 'nouveau')->count());
        $this->line("   En cours : " . MessageDirection::where('statut', 'en_cours')->count());
        $this->line("   Traités : " . MessageDirection::where('statut', 'traite')->count());
        $this->line("   Fermés : " . MessageDirection::where('statut', 'ferme')->count());
        $this->line("   Archivés : " . MessageDirection::where('statut', 'archive')->count());
        $this->line("   Total actifs : " . MessageDirection::whereNull('deleted_at')->count());
        $this->line("   Supprimés : " . MessageDirection::onlyTrashed()->count());
        
        // Échanges
        $this->info('');
        $this->info('💬 ÉCHANGES');
        $this->line("   Total : " . EchangeDirection::whereNull('deleted_at')->count());
        $this->line("   Non lus : " . EchangeDirection::where('lu', false)->whereNull('deleted_at')->count());
        $this->line("   De la direction : " . EchangeDirection::where('expediteur_type', 'direction')->whereNull('deleted_at')->count());
        $this->line("   Des parents : " . EchangeDirection::where('expediteur_type', 'parent')->whereNull('deleted_at')->count());
        $this->line("   Des élèves : " . EchangeDirection::where('expediteur_type', 'eleve')->whereNull('deleted_at')->count());
        $this->line("   Des enseignants : " . EchangeDirection::where('expediteur_type', 'enseignant')->whereNull('deleted_at')->count());
        
        // Accusés
        $this->info('');
        $this->info('📋 ACCUSÉS DE RÉCEPTION');
        $this->line("   Total : " . AccuseReception::whereNull('deleted_at')->count());
        $this->line("   Lus : " . AccuseReception::where('lu', true)->whereNull('deleted_at')->count());
        $this->line("   Non lus : " . AccuseReception::where('lu', false)->whereNull('deleted_at')->count());
        
        // Évolution mensuelle (12 derniers mois)
        $this->info('');
        $this->info('📈 ÉVOLUTION MENSUELLE (12 derniers mois)');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $months = collect();
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months->push([
                'mois' => $date->format('M Y'),
                'messages' => MessageDirection::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'echanges' => EchangeDirection::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
            ]);
        }
        
        $this->table(['Mois', 'Messages', 'Échanges'], $months);
        
        // Top établissements
        $this->info('');
        $this->info('🏫 TOP 5 ÉTABLISSEMENTS (messages envoyés)');
        $topEtablissements = MessageDirection::select('etablissement_id', DB::raw('count(*) as total'))
            ->whereNotNull('etablissement_id')
            ->groupBy('etablissement_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->with('etablissement')
            ->get();
        
        $topData = [];
        foreach ($topEtablissements as $item) {
            $topData[] = [
                $item->etablissement?->nom ?? 'Inconnu',
                $item->total,
            ];
        }
        $this->table(['Établissement', 'Messages'], $topData);
    }
}