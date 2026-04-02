<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Etablissement;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class TypesEtablissements extends Component
{
    public $types = [];
    public $hasData = false;
    
    public function mount()
    {
        $this->loadData();
    }
    
    public function loadData()
    {
        // Récupérer les types d'établissements
        $typesStats = Etablissement::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get();
        
        $this->types = [];
        
        $libelles = [
            'prive' => 'Privé',
            'etatique' => 'Étatique',
            'conventionne' => 'Conventionné',
            'confessionnel' => 'Confessionnel'
        ];
        
        $couleurs = [
            'prive' => '#3454d1',
            'etatique' => '#28a745',
            'conventionne' => '#ffc107',
            'confessionnel' => '#dc3545'
        ];
        
        foreach ($typesStats as $stat) {
            if ($stat->total > 0) {
                $this->types[] = [
                    'type' => $stat->type,
                    'libelle' => $libelles[$stat->type] ?? $stat->type,
                    'total' => $stat->total,
                    'couleur' => $couleurs[$stat->type] ?? '#6c757d'
                ];
            }
        }
        
        $this->hasData = count($this->types) > 0;
        
        $this->dispatch('types-updated', [
            'types' => $this->types,
            'hasData' => $this->hasData
        ]);
    }
    
    public function render()
    {
        return view('livewire.super-admin.types-etablissements', [
            'types' => $this->types,
            'hasData' => $this->hasData
        ]);
    }
}