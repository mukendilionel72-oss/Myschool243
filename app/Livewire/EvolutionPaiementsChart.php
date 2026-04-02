<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Paiement;
use App\Models\Devise;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Collection;

class EvolutionPaiementsChart extends Component
{
    public string $periode = '30d';
    public string $typeGraphique = 'barres';
    public string $modeAffichage = 'par_devise';
    public Collection $devises;
    public array $totauxParDevise = [];
    public array $labels = [];
    public array $donnees = [];
    public array $couleurs = [];
    public float $totalGeneral = 0;
    
    public array $periodes = [];
    public array $seriesParDevise = [];
    public array $couleursDevises = [];
    
    public array $radarLabels = [];
    public array $radarDatasets = [];
    
    public array $doughnutLabels = [];
    public array $doughnutData = [];
    public array $doughnutColors = [];

    // Pour la gestion de l'axe Y
    public float $yMin = 0;

    public function mount(): void
    {
        $this->devises = Devise::where('active', true)->get();
        $this->couleursDevises = [
            'USD' => '#4361ee',
            'CDF' => '#4cc9f0',
            'EUR' => '#f72585',
            'GBP' => '#f8961e',
            'CAD' => '#90be6d',
        ];
        $this->loadData();
    }

    public function updatedPeriode(): void
    {
        $this->loadData();
    }
    
    public function updatedTypeGraphique(): void
    {
        $this->loadData();
    }
    
    public function toggleMode(): void
    {
        $this->modeAffichage = $this->modeAffichage === 'par_devise' ? 'par_periode' : 'par_devise';
        
        if ($this->modeAffichage === 'par_periode') {
            $this->typeGraphique = 'lignes';
        } else {
            $this->typeGraphique = 'barres';
        }
        
        $this->loadData();
        $this->dispatch('mode-changed', ['mode' => $this->modeAffichage]);
    }

    public function loadData(): void
    {
        $etablissementId = Auth::user()->personne?->etablissement_id ?? 1;
        
        $dateDebut = match($this->periode) {
            '7d' => now()->subDays(7),
            '30d' => now()->subDays(30),
            '90d' => now()->subDays(90),
            '180d' => now()->subDays(180),
            '1y' => now()->subYear(),
            '2y' => now()->subYears(2),
            'all' => now()->subYears(100),
            default => now()->subDays(30),
        };
        
        $paiements = Paiement::with('devise')
            ->where('etablissement_id', $etablissementId)
            ->where('statut', '!=', 'annule')
            ->where('date_paiement', '>=', $dateDebut)
            ->get();
        
        // DONNÉES PAR DEVISE
        $totaux = [];
        foreach ($this->devises as $devise) {
            $total = $paiements->filter(function($p) use ($devise) {
                return ($p->devise->code ?? 'CDF') === $devise->code;
            })->sum('montant_paye');
            $totaux[$devise->code] = $total;
        }
        
        $this->totauxParDevise = $totaux;
        $this->totalGeneral = array_sum($totaux);
        
        arsort($totaux);
        
        $this->labels = [];
        $this->donnees = [];
        $this->couleurs = [];
        
        foreach ($totaux as $code => $total) {
            if ($total > 0) {
                $this->labels[] = $code;
                $this->donnees[] = $total;
                $this->couleurs[] = $this->couleursDevises[$code] ?? '#6c757d';
            }
        }
        
        // CALCUL DU MINIMUM POUR L'AXE Y (comme dans c-a-evolution)
        if (count($this->donnees) > 0) {
            $maxValue = max($this->donnees);
            $filteredValues = array_filter($this->donnees, fn($v) => $v > 0);
            $minValue = !empty($filteredValues) ? min($filteredValues) : 0;
            $hasSmallValues = $maxValue > 0 && $minValue > 0 && ($maxValue / $minValue) > 10;
            
            if ($hasSmallValues && $minValue > 0) {
                $this->yMin = max(0, $minValue * 0.8);
            } else {
                $this->yMin = 0;
            }
        } else {
            $this->yMin = 0;
        }
        
        // DONNÉES RADIAL ET DOUGHNUT
        $this->radarLabels = $this->labels;
        $this->radarDatasets = [];
        
        foreach ($this->devises as $devise) {
            $total = $this->totauxParDevise[$devise->code] ?? 0;
            if ($total > 0) {
                $color = $this->couleursDevises[$devise->code] ?? '#6c757d';
                $this->radarDatasets[] = [
                    'label' => $devise->code,
                    'data' => array_map(function($label) use ($devise) {
                        return $this->totauxParDevise[$label] ?? 0;
                    }, $this->radarLabels),
                    'borderColor' => $color,
                    'backgroundColor' => $color . '20',
                    'pointBackgroundColor' => $color,
                ];
            }
        }
        
        $this->doughnutLabels = $this->labels;
        $this->doughnutData = $this->donnees;
        $this->doughnutColors = $this->couleurs;
        
        // DONNÉES PAR PÉRIODE
        $paiementsAvecDate = $paiements->filter(fn($p) => $p->date_paiement !== null);
        
        if ($paiementsAvecDate->isNotEmpty()) {
            $grouped = $paiementsAvecDate->groupBy(fn($p) => $p->date_paiement->format('M Y'));
            $this->periodes = $grouped->keys()->toArray();
            
            $this->seriesParDevise = [];
            foreach ($this->devises as $devise) {
                $data = [];
                foreach ($this->periodes as $mois) {
                    $montant = isset($grouped[$mois]) ? $grouped[$mois]
                        ->filter(fn($p) => ($p->devise->code ?? 'CDF') === $devise->code)
                        ->sum('montant_paye') : 0;
                    $data[] = $montant;
                }
                
                if (array_sum($data) > 0) {
                    $color = $this->couleursDevises[$devise->code] ?? '#6c757d';
                    $this->seriesParDevise[] = [
                        'label' => $devise->code,
                        'data' => $data,
                        'borderColor' => $color,
                        'backgroundColor' => $color . '20',
                        'tension' => 0.3,
                        'fill' => $this->typeGraphique === 'courbes',
                        'pointRadius' => 3,
                        'pointHoverRadius' => 5,
                    ];
                }
            }
        } else {
            $this->periodes = ['Aucune donnée'];
            $this->seriesParDevise = [];
        }
        
        $this->dispatch('update-chart', [
            'mode' => $this->modeAffichage,
            'type' => $this->typeGraphique,
            'labels' => $this->labels,
            'donnees' => $this->donnees,
            'couleurs' => $this->couleurs,
            'total' => $this->totalGeneral,
            'yMin' => $this->yMin,
            'periodes' => $this->periodes,
            'series' => $this->seriesParDevise,
            'radarLabels' => $this->radarLabels,
            'radarDatasets' => $this->radarDatasets,
            'doughnutLabels' => $this->doughnutLabels,
            'doughnutData' => $this->doughnutData,
            'doughnutColors' => $this->doughnutColors,
            'hasPeriodes' => count($this->periodes) > 0 && count($this->periodes) > 1 && count($this->seriesParDevise) > 0,
        ]);
    }

    public function getCouleurDevise(string $codeDevise): string
    {
        return $this->couleursDevises[$codeDevise] ?? '#6c757d';
    }

    public function getDeviseColorClass(string $codeDevise): string
    {
        $classMap = [
            'USD' => 'primary',
            'CDF' => 'info',
            'EUR' => 'danger',
            'GBP' => 'warning',
            'CAD' => 'success',
        ];
        return $classMap[$codeDevise] ?? 'secondary';
    }

    public function render()
    {
        return view('livewire.evolution-paiements-chart', [
            'devises' => $this->devises,
            'totauxParDevise' => $this->totauxParDevise,
            'labels' => $this->labels,
            'donnees' => $this->donnees,
            'couleurs' => $this->couleurs,
            'totalGeneral' => $this->totalGeneral,
            'yMin' => $this->yMin,
            'periodes' => $this->periodes,
            'seriesParDevise' => $this->seriesParDevise,
            'radarLabels' => $this->radarLabels,
            'radarDatasets' => $this->radarDatasets,
            'doughnutLabels' => $this->doughnutLabels,
            'doughnutData' => $this->doughnutData,
            'doughnutColors' => $this->doughnutColors,
        ]);
    }
}