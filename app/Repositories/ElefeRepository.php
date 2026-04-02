<?php

namespace App\Repositories;

use App\Models\Elefe;
use App\Models\Personne;
use App\Models\Inscription;
use App\Models\ParentEleve;

class ElefeRepository
{
    /**
     * Créer un élève à partir d'une inscription
     */
    public function createFromInscription(Personne $personne, Inscription $inscription, int $parentId): Elefe
    {
        // Générer matricule si besoin
        $matricule = $inscription->matricule ?? $this->generateMatricule();
        
        // Trouver classe (si possible)
        $classeId = $this->findClasseId($inscription);
        
        return Elefe::create([
            'id' => $personne->id, // Même ID que la personne
            'matricule' => $matricule,
            'inscription_id' => $inscription->id,
            'date_entree' => now(),
            'date_inscription' => $inscription->created_at,
            'annee_inscription_id' => $inscription->annee_scolaire_id,
            'classe_actuelle_id' => $classeId,
            'date_entree_classe' => $classeId ? now() : null,
            'statut' => 'actif',
            'created_at' => now(),
        ]);
    }
    
    /**
     * Lier parent à élève
     */
    public function linkParentToEleve(int $parentId, int $eleveId, string $lienLegal): ParentEleve
    {
        return ParentEleve::create([
            'parent_id' => $parentId,
            'eleve_id' => $eleveId,
            'lien_parental' => $lienLegal,
            'responsable_legal' => true,
            'autorise_recuperer' => true,
            'created_at' => now(),
        ]);
    }
    
    /**
     * Générer matricule
     */
    private function generateMatricule(): string
    {
        $prefix = 'ELE';
        $year = date('Y');
        $sequence = Elefe::whereYear('created_at', $year)->count() + 1;
        
        return sprintf('%s-%s-%04d', $prefix, $year, $sequence);
    }
    
    /**
     * Trouver classe ID
     */
    private function findClasseId(Inscription $inscription): ?int
    {
        // À adapter selon votre logique
        $classe = \App\Models\Classe::where('sous_niveau', $inscription->classe_sollicitee)
            ->where('etablissement_id', $inscription->etablissement_id)
            ->where('annee_scolaire_id', $inscription->annee_scolaire_id)
            ->first();
            
        return $classe->id ?? null;
    }
}