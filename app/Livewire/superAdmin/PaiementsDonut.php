<?php

namespace App\Livewire\SuperAdmin;

use App\Models\PaiementSouscription;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PaiementsDonut extends Component
{
    public $repartition = [
        'reussis' => 0,
        'en_attente' => 0,
        'echoues' => 0,
        'rembourses' => 0
    ];
    
    public $total = 0;
    public $deviseCode = 'CDF';
    
    public function mount()
    {
        $this->loadData();
    }
    
    public function loadData()
    {
        // Récupérer la devise de base
        $devise = DB::table('devises')->where('est_devise_base', true)->first();
        if ($devise) {
            $this->deviseCode = $devise->code;
        }
        
        // Calculer les totaux par statut
        $this->repartition['reussis'] = PaiementSouscription::where('statut', 'reussi')->sum('montant') ?? 0;
        $this->repartition['en_attente'] = PaiementSouscription::where('statut', 'en_attente')->sum('montant') ?? 0;
        $this->repartition['echoues'] = PaiementSouscription::where('statut', 'echoue')->sum('montant') ?? 0;
        $this->repartition['rembourses'] = PaiementSouscription::where('statut', 'rembourse')->sum('montant') ?? 0;
        
        $this->total = array_sum($this->repartition);
        
        $this->dispatch('donut-updated', [
            'repartition' => $this->repartition,
            'total' => $this->total,
            'deviseCode' => $this->deviseCode,
            'hasData' => $this->total > 0
        ]);
    }
    
    public function render()
    {
        return view('livewire.super-admin.paiements-donut', [
            'repartition' => $this->repartition,
            'total' => $this->total,
            'deviseCode' => $this->deviseCode,
            'hasData' => $this->total > 0
        ]);
    }
}