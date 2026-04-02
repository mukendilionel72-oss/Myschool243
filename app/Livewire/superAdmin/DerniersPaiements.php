<?php

namespace App\Livewire\SuperAdmin;

use App\Models\PaiementSouscription;
use App\Models\Devise;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class DerniersPaiements extends Component
{
    use WithPagination;
    
    public $perPage = 5;
    public $deviseCode = 'CDF';
    
    public function mount()
    {
        $devise = Devise::where('est_devise_base', true)->first();
        if ($devise) {
            $this->deviseCode = $devise->code;
        }
    }
    
    public function render()
    {
        $paiements = PaiementSouscription::with(['facture.souscription.etablissement'])
            ->latest('date_paiement')
            ->paginate($this->perPage);
        
        $modes = [
            'carte_bancaire' => 'Carte bancaire',
            'virement' => 'Virement',
            'mobile_money' => 'Mobile Money',
            'cash' => 'Espèces',
            'prelevement' => 'Prélèvement'
        ];
        
        $configStatut = [
            'reussi' => ['class' => 'bg-soft-success text-success', 'texte' => 'Réussi'],
            'en_attente' => ['class' => 'bg-soft-warning text-warning', 'texte' => 'En attente'],
            'echoue' => ['class' => 'bg-soft-danger text-danger', 'texte' => 'Échoué'],
            'rembourse' => ['class' => 'bg-soft-info text-info', 'texte' => 'Remboursé'],
        ];
        
        $paiementsData = $paiements->map(function($paiement) use ($modes, $configStatut) {
            $etablissement = $paiement->facture?->souscription?->etablissement;
            $statut = $paiement->statut;
            
            return [
                'etablissement' => $etablissement?->nom ?? 'N/A',
                'montant' => number_format($paiement->montant, 0, ',', ' ') . ' ' . $this->deviseCode,
                'date' => $paiement->date_paiement ? Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i') : ($paiement->created_at?->format('d/m/Y H:i') ?? 'N/A'),
                'statut' => $configStatut[$statut]['texte'] ?? $statut,
                'badge_class' => $configStatut[$statut]['class'] ?? 'bg-soft-secondary text-secondary',
                'reference' => $paiement->reference_paiement ?? 'PAY-' . str_pad($paiement->id, 6, '0', STR_PAD_LEFT),
                'mode' => $modes[$paiement->mode_paiement] ?? $paiement->mode_paiement ?? 'N/A'
            ];
        });
        
        return view('livewire.super-admin.derniers-paiements', [
            'paiements' => $paiementsData,
            'pagination' => $paiements
        ]);
    }
}