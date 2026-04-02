<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Eleve;
use App\Models\Enseignant;
use App\Models\Parents;
use App\Models\PaiementSouscription;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class StatsCards extends Component
{
    public $totalEleves = 0;
    public $objectifEleves = 0;
    public $pourcentageEleves = 0;
    
    public $totalEnseignants = 0;
    public $objectifEnseignants = 0;
    public $pourcentageEnseignants = 0;
    
    public $caTotal = 0;
    public $objectifCa = 0;
    public $pourcentageCa = 0;
    public $deviseCode = 'CDF';
    
    public $totalParents = 0;
    public $objectifParents = 0;
    public $pourcentageParents = 0;
    
    public function mount()
    {
        $this->loadData();
    }
    
    public function loadData()
    {
        // Récupérer la devise
        $devise = DB::table('devises')->where('est_devise_base', true)->first();
        if ($devise) {
            $this->deviseCode = $devise->code;
        }
        
        // Élèves
        $this->totalEleves = Eleve::count();
        $this->objectifEleves = $this->calculateObjective($this->totalEleves, 'eleves');
        $this->pourcentageEleves = $this->objectifEleves > 0 ? round(($this->totalEleves / $this->objectifEleves) * 100) : 0;
        
        // Enseignants
        $this->totalEnseignants = Enseignant::where('statut', 'actif')->count();
        $this->objectifEnseignants = $this->calculateObjective($this->totalEnseignants, 'enseignants');
        $this->pourcentageEnseignants = $this->objectifEnseignants > 0 ? round(($this->totalEnseignants / $this->objectifEnseignants) * 100) : 0;
        
        // Chiffre d'affaires
        $this->caTotal = PaiementSouscription::where('statut', 'reussi')->sum('montant') ?? 0;
        $this->objectifCa = $this->calculateObjective($this->caTotal, 'ca');
        $this->pourcentageCa = $this->objectifCa > 0 ? round(($this->caTotal / $this->objectifCa) * 100) : 0;
        
        // Parents
        $this->totalParents = Parents::count();
        $this->objectifParents = $this->calculateObjective($this->totalParents, 'parents');
        $this->pourcentageParents = $this->objectifParents > 0 ? round(($this->totalParents / $this->objectifParents) * 100) : 0;
        
        $this->dispatch('stats-updated');
    }
    
    private function calculateObjective($currentValue, $type)
    {
        $max = $currentValue;
        
        if ($type === 'ca') {
            $max = PaiementSouscription::where('statut', 'reussi')
                ->select(DB::raw('YEAR(created_at) as annee'), DB::raw('SUM(montant) as total'))
                ->groupBy('annee')
                ->orderBy('total', 'desc')
                ->value('total') ?? $currentValue;
        } else {
            $tables = [
                'eleves' => 'eleves',
                'enseignants' => 'enseignants',
                'parents' => 'parents',
            ];
            
            $table = $tables[$type] ?? null;
            
            if ($table) {
                $hasSoftDelete = $this->tableHasColumn($table, 'deleted_at');
                $query = DB::table($table)
                    ->select(DB::raw('YEAR(created_at) as annee'), DB::raw('count(*) as total'))
                    ->groupBy('annee')
                    ->orderBy('total', 'desc');
                
                if ($hasSoftDelete) {
                    $query->whereNull('deleted_at');
                }
                
                $counts = $query->get();
                $max = $counts->isNotEmpty() ? $counts->first()->total : $currentValue;
            }
        }
        
        $objectif = round(max($max, $currentValue) * 1.2);
        return $objectif < 1 && $currentValue > 0 ? $currentValue + 1 : $objectif;
    }
    
    private function tableHasColumn($table, $column)
    {
        try {
            $columns = DB::select("SHOW COLUMNS FROM `{$table}`");
            foreach ($columns as $col) {
                if ($col->Field === $column) {
                    return true;
                }
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }
    
    public function render()
    {
        return view('livewire.super-admin.stats-cards');
    }
}