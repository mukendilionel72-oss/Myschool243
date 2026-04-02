<?php
// app/Console/Commands/CheckPeriodesStatuts.php

namespace App\Console\Commands;

use App\Models\PeriodesScolaire;
use App\Models\Trimestre;
use App\Models\Utilisateur;
use App\Notifications\PeriodeActiveeNotification;
use App\Notifications\PeriodeClotureeNotification;
use App\Notifications\TrimestreActiveNotification;
use App\Notifications\TrimestreClotureNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckPeriodesStatuts extends Command
{
    protected $signature = 'scolarite:check-periodes {--force} {--notify}';
    protected $description = 'Vérifie et met à jour les statuts des périodes et trimestres';

    public function handle()
    {
        $this->info('🔍 Vérification des périodes...');
        
        // Récupérer les admins
        $admins = Utilisateur::whereHas('role', function($q) {
            $q->whereIn('code_role', ['admin', 'direction', 'secretaire']);
        })->get();
        
        if ($admins->isEmpty()) {
            $this->warn('⚠️ Aucun admin trouvé');
        }
        
        // ===== 1. ACTIVER LES PÉRIODES =====
        $periodesAActiver = PeriodesScolaire::where('statut', 'planifie')
            ->whereDate('date_debut', '<=', now())
            ->whereDate('date_fin', '>=', now())
            ->get();
        
        foreach ($periodesAActiver as $periode) {
            $periode->update(['statut' => 'en_cours']);
            $this->info("✅ Période activée : {$periode->periode}");
            
            // 🔔 NOTIFICATION - DÉJÀ PRÉSENTE ✅
            foreach ($admins as $admin) {
                $admin->notify(new PeriodeActiveeNotification($periode));
            }
            
            Log::info("Période activée", ['periode' => $periode->id]);
        }
        
        // ===== 2. CLÔTURER LES PÉRIODES =====
        $periodesACloturer = PeriodesScolaire::where('statut', 'en_cours')
            ->whereDate('date_fin', '<', now())
            ->get();
        
        foreach ($periodesACloturer as $periode) {
            $periode->update(['statut' => 'cloture']);
            $this->info("✅ Période clôturée : {$periode->periode}");
            
            // 🔔 NOTIFICATION - NOUVELLE ✅
            foreach ($admins as $admin) {
                $admin->notify(new PeriodeClotureeNotification($periode));
            }
            
            Log::info("Période clôturée", ['periode' => $periode->id]);
        }
        
        // ===== 3. VÉRIFIER LES TRIMESTRES =====
        $trimestres = Trimestre::all();
        
        foreach ($trimestres as $trimestre) {
            $periodesNonCloturees = $trimestre->periodesScolaires()
                ->where('statut', '!=', 'cloture')
                ->count();
            
            // Si toutes les périodes sont clôturées, clôturer le trimestre
            if ($periodesNonCloturees === 0 && $trimestre->statut !== 'cloture') {
                $trimestre->update(['statut' => 'cloture']);
                $this->info("✅ Trimestre clôturé : {$trimestre->nom}");
                
                // 🔔 NOTIFICATION - NOUVELLE ✅
                foreach ($admins as $admin) {
                    $admin->notify(new TrimestreClotureNotification($trimestre));
                }
                
                Log::info("Trimestre clôturé", ['trimestre' => $trimestre->id]);
            }
            
            // Vérifier si le trimestre doit être activé
            $aPeriodeEnCours = $trimestre->periodesScolaires()
                ->where('statut', 'en_cours')
                ->exists();
                
            if ($aPeriodeEnCours && $trimestre->statut !== 'en_cours') {
                $trimestre->update(['statut' => 'en_cours']);
                $this->info("✅ Trimestre activé : {$trimestre->nom}");
                
                // 🔔 NOTIFICATION - NOUVELLE ✅
                foreach ($admins as $admin) {
                    $admin->notify(new TrimestreActiveNotification($trimestre));
                }
            }
        }
        
        $this->info('🎉 Vérification terminée !');
    }
}