<?php
// app/Console/Commands/CalculateClassAverage.php

namespace App\Console\Commands;

use App\Models\Classe;
use App\Models\StatistiquesAssiduite;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CalculateClassAverage extends Command
{
    protected $signature = 'assiduite:class-average
                            {--mois= : Mois spécifique (1-12)}
                            {--annee= : Année spécifique}';
    
    protected $description = 'Calcule les moyennes d\'assiduité par classe';

    public function handle()
    {
        $mois = $this->option('mois') ?? now()->month;
        $annee = $this->option('annee') ?? now()->year;

        $this->info("📊 Calcul des moyennes d'assiduité");
        $this->info("📅 Période: " . Carbon::create($annee, $mois)->format('F Y'));

        $classes = Classe::where('active', true)->get();
        $resultats = [];

        foreach ($classes as $classe) {
            $stats = StatistiquesAssiduite::where('classe_id', $classe->id)
                ->where('mois', $mois)
                ->whereYear('created_at', $annee)
                ->get();

            if ($stats->isEmpty()) {
                $resultats[] = [
                    'classe' => $classe->nom,
                    'total_eleves' => 0,
                    'moyenne_assiduite' => 0,
                    'appreciation' => 'Aucune donnée'
                ];
                continue;
            }

            $moyenne = $stats->avg('taux_assiduite');
            $totalEleves = $stats->count();

            $resultats[] = [
                'classe' => $classe->nom,
                'total_eleves' => $totalEleves,
                'moyenne_assiduite' => round($moyenne, 2),
                'appreciation' => $this->getAppreciation($moyenne)
            ];
        }

        // Trier par moyenne décroissante
        usort($resultats, function($a, $b) {
            return $b['moyenne_assiduite'] <=> $a['moyenne_assiduite'];
        });

        $this->newLine();
        $this->info("🏆 CLASSEMENT DES CLASSES PAR ASSIDUITÉ");
        $this->table(
            ['Rang', 'Classe', 'Total Élèves', 'Moyenne', 'Appréciation'],
            array_map(function($item, $index) {
                return [
                    $index + 1,
                    $item['classe'],
                    $item['total_eleves'],
                    $item['moyenne_assiduite'] . '%',
                    $item['appreciation']
                ];
            }, $resultats, array_keys($resultats))
        );

        Log::info('Moyennes assiduité calculées', [
            'mois' => $mois,
            'annee' => $annee,
            'total_classes' => count($resultats)
        ]);

        return 0;
    }

    private function getAppreciation(float $moyenne): string
    {
        if ($moyenne >= 90) return '🏆 Excellente';
        if ($moyenne >= 80) return '⭐ Très bonne';
        if ($moyenne >= 70) return '✅ Bonne';
        if ($moyenne >= 60) return '📈 Satisfaisante';
        if ($moyenne >= 50) return '⚠️ Passable';
        return '🔴 Insuffisante';
    }
}