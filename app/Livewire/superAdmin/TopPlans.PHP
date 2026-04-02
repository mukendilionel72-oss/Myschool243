<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Plan;
use Livewire\Component;

class TopPlans extends Component
{
    public $plans = [];
    public $hasData = false;
    
    public function mount()
    {
        $this->loadData();
    }
    
    public function loadData()
    {
        // Récupérer les top 5 plans avec le plus de souscriptions
        $plans = Plan::withCount('souscriptions')
            ->orderBy('souscriptions_count', 'desc')
            ->take(5)
            ->get();
        
        $this->plans = [];
        
        foreach ($plans as $plan) {
            if ($plan->souscriptions_count > 0) {
                $this->plans[] = [
                    'nom' => $plan->nom_plan,
                    'total' => $plan->souscriptions_count,
                    'couleur' => $plan->couleur_hex ?? '#3454d1'
                ];
            }
        }
        
        $this->hasData = count($this->plans) > 0;
        
        $this->dispatch('top-plans-updated', [
            'plans' => $this->plans,
            'hasData' => $this->hasData
        ]);
    }
    
    public function render()
    {
        return view('livewire.super-admin.top-plans', [
            'plans' => $this->plans,
            'hasData' => $this->hasData
        ]);
    }
}