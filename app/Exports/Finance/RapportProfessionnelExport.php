<?php

namespace App\Exports\Finance;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\Finance\Sheets\RapportPrincipalSheet;
use App\Services\PaiementService; // ✅ Importer le service
use Illuminate\Support\Facades\Log;

class RapportProfessionnelExport implements WithMultipleSheets
{
    protected $paiements;
    protected $stats;
    protected $filters;
    protected $etablissement;
    protected $anneeScolaire;
    protected $paiementService;

    public function __construct($paiements, $stats, $filters, $etablissement, $anneeScolaire)
    {
        $this->paiements = $paiements;
        $this->stats = $stats;
        $this->filters = $filters;
        $this->etablissement = $etablissement;
        $this->anneeScolaire = $anneeScolaire;
        
        // ✅ Instancier le service
        $this->paiementService = app(PaiementService::class);
        
        // ✅ Log pour déboguer
        Log::info('📊 Export - Paiements reçus (bruts): ' . $paiements->count());
        if ($paiements->isNotEmpty()) {
            Log::info('Premier paiement:', [
                'id' => $paiements->first()->id,
                'eleve_id' => $paiements->first()->eleve_id,
                'frais_id' => $paiements->first()->frais_id,
                'montant' => $paiements->first()->montant_paye
            ]);
        }
    }

    public function sheets(): array
    {
        $sheets = [];
        
        // ✅ REGROUPER LES PAIEMENTS AVANT DE LES PASSER À LA FEUILLE
        $paiementsGroupes = $this->paiementService->grouperPaiementsPourRapport($this->paiements);
        
        Log::info('📊 Export - Paiements après regroupement: ' . $paiementsGroupes->count());
        
        // ✅ Afficher les détails des paiements groupés
        foreach ($paiementsGroupes as $index => $p) {
            if ($index < 3) { // Limiter à 3 pour le log
                Log::info('Paiement groupé:', [
                    'eleve' => $p->eleve->nom_complet ?? 'N/A',
                    'frais' => $p->frscolaire->designation ?? 'Libre',
                    'total_paye' => $p->montant_paye,
                    'nb_paiements' => $p->nombre_paiements ?? 1,
                    'statut' => $p->statut
                ]);
            }
        }
        
        // ✅ Recalculer les stats après regroupement
        $statsRecalculees = [
            'total' => $paiementsGroupes->count(),
            'montant_total' => $paiementsGroupes->sum('montant_paye'),
            'par_devise' => $paiementsGroupes->groupBy('devise.code')
                ->map(fn($items) => [
                    'nombre' => $items->count(),
                    'montant' => $items->sum('montant_paye')
                ])
                ->toArray()
        ];
        
        // FEUILLE 1 : Rapport principal avec les paiements groupés
        $sheets[] = new RapportPrincipalSheet(
            $paiementsGroupes, // ✅ Passer les paiements groupés
            $statsRecalculees,  // ✅ Passer les stats recalculées
            $this->filters, 
            $this->etablissement, 
            $this->anneeScolaire
        );
        
        return $sheets;
    }
}