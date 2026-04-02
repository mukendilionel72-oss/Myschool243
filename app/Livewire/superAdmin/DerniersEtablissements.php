<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Etablissement;
use Livewire\Component;
use Livewire\WithPagination;

class DerniersEtablissements extends Component
{
    use WithPagination;
    
    public $perPage = 5;
    
    public function render()
    {
        $etablissements = Etablissement::with(['souscription.plan'])
            ->latest()
            ->paginate($this->perPage);
        
        return view('livewire.super-admin.derniers-etablissements', [
            'etablissements' => $etablissements
        ]);
    }
}