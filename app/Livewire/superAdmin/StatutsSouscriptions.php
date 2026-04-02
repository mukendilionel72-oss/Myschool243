<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Souscription;
use Livewire\Component;

class StatutsSouscriptions extends Component
{
    public $statuts = [];
    public $total = 0;
    public $hasData = false;
    
    public function mount()
    {
        $this->loadData();
    }
    
    public function loadData()
    {
        // Définition des statuts avec leurs couleurs
        $statutsList = [
            'active' => ['label' => 'Actives', 'color' => '#28a745'],
            'en_attente' => ['label' => 'En attente', 'color' => '#ffc107'],
            'expiree' => ['label' => 'Expirées', 'color' => '#dc3545'],
            'suspendue' => ['label' => 'Suspendues', 'color' => '#6c757d'],
            'periode_essai' => ['label' => 'Période essai', 'color' => '#17a2b8'],
            'resiliee' => ['label' => 'Résiliées', 'color' => '#fd7e14']
        ];
        
        $this->statuts = [];
        $this->total = 0;
        
        foreach ($statutsList as $key => $config) {
            $count = Souscription::where('statut', $key)->count();
            if ($count > 0) {
                $this->statuts[] = [
                    'key' => $key,
                    'label' => $config['label'],
                    'total' => $count,
                    'color' => $config['color']
                ];
                $this->total += $count;
            }
        }
        
        $this->hasData = count($this->statuts) > 0 && $this->total > 0;
        
        $this->dispatch('statuts-updated', [
            'statuts' => $this->statuts,
            'total' => $this->total,
            'hasData' => $this->hasData
        ]);
    }
    
    public function render()
    {
        return view('livewire.super-admin.statuts-souscriptions', [
            'statuts' => $this->statuts,
            'total' => $this->total,
            'hasData' => $this->hasData
        ]);
    }
}