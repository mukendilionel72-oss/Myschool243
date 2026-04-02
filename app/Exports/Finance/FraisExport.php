<?php
// App/Exports/Finance/FraisExport.php

namespace App\Exports\Finance;

use App\Exports\Finance\Sheets\FraisListeSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FraisExport implements WithMultipleSheets
{
    protected $frais;
    protected $stats;
    protected $filters;
    protected $etablissement;
    protected $anneeScolaire;

    public function __construct($frais, $stats, $filters, $etablissement, $anneeScolaire)
    {
        $this->frais = $frais;
        $this->stats = $stats;
        $this->filters = $filters;
        $this->etablissement = $etablissement;
        $this->anneeScolaire = $anneeScolaire;
    }

    public function sheets(): array
    {
        $sheets = [];
        
        // Feuille 1 : Liste des frais
        $sheets[] = new FraisListeSheet(
            $this->frais, 
            $this->stats, 
            $this->filters, 
            $this->etablissement, 
            $this->anneeScolaire
        );
        
        return $sheets;
    }
}