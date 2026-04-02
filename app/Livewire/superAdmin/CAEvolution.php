<?php

namespace App\Livewire\SuperAdmin;

use App\Models\PaiementSouscription;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Carbon\Carbon;

class CAEvolution extends Component
{
    public $periode = '12m';
    public $typeGraphique = 'line';
    public $labels = [];
    public $data = [];
    public $total = 0;
    public $deviseCode = 'CDF';

    public function mount()
    {
        $this->loadData();
    }

    public function updatedPeriode()
    {
        $this->loadData();
    }

    public function updatedTypeGraphique()
    {
        $this->loadData();
    }

    public function loadData()
    {
        // Déterminer la date de début
        $dateDebut = match($this->periode) {
            '6m' => now()->subMonths(6),
            '12m' => now()->subMonths(12),
            '24m' => now()->subMonths(24),
            'all' => now()->subYears(10),
            default => now()->subMonths(12),
        };

        // Récupérer la devise
        $devise = DB::table('devises')->where('est_devise_base', true)->first();
        if ($devise) {
            $this->deviseCode = $devise->code;
        }

        // Récupérer les paiements par mois
        $paiements = PaiementSouscription::select(
            DB::raw('YEAR(date_paiement) as annee'),
            DB::raw('MONTH(date_paiement) as mois'),
            DB::raw('SUM(montant) as total')
        )
            ->where('statut', 'reussi')
            ->where('date_paiement', '>=', $dateDebut)
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();

        // Créer un tableau associatif
        $paiementsParMois = [];
        foreach ($paiements as $p) {
            $key = $p->annee . '-' . str_pad((string)$p->mois, 2, '0', STR_PAD_LEFT);
            $paiementsParMois[$key] = $p->total;
        }

        // Générer tous les mois de la période
        $this->labels = [];
        $this->data = [];

        $currentDate = $dateDebut->copy()->startOfMonth();
        $endDate = now()->endOfMonth();

        while ($currentDate <= $endDate) {
            $key = $currentDate->format('Y-m');
            $this->labels[] = $currentDate->locale('fr')->isoFormat('MMM YYYY');
            $this->data[] = $paiementsParMois[$key] ?? 0;
            $currentDate->addMonth();
        }

        $this->total = array_sum($this->data);

        // Émettre un événement pour mettre à jour le graphique
        $this->dispatch('chart-updated', [
            'labels' => $this->labels,
            'data' => $this->data,
            'type' => $this->typeGraphique,
            'devise' => $this->deviseCode,
            'total' => $this->total
        ]);
    }

    public function render()
    {
        return view('livewire.super-admin.c-a-evolution', [
            'labels' => $this->labels,
            'data' => $this->data,
            'total' => $this->total,
            'deviseCode' => $this->deviseCode,
            'hasData' => $this->total > 0
        ]);
    }
}