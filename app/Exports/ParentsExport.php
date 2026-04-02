<?php
// app/Exports/ParentsExport.php

namespace App\Exports;


use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Facades\Excel;

class ParentsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $parents;

    public function __construct($parents)
    {
        $this->parents = $parents;
    }

    public function collection()
    {
        return $this->parents;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nom du parent',
            'Téléphone',
            'Email',
            'Lien légal',
            'Profession',
            "Nombre d'enfants",
            'Établissement',
            'Année scolaire',
        ];
    }

    public function map($parent): array
    {
        $inscription = $parent->inscription;
        
        return [
            $parent->id,
            $inscription->nom_complet_parent ?? 'N/A',
            $inscription->telephone_parent ?? 'N/A',
            $inscription->email_parent ?? 'N/A',
            $inscription->lien_legal ?? 'N/A',
            $inscription->profession_parent ?? 'N/A',
            $parent->eleves->count(),
            $inscription->etablissement->nom ?? 'N/A',
            $inscription->annees_scolaire->annee ?? 'N/A',
        ];
    }

    

}