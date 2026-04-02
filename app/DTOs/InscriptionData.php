<?php

namespace App\DTOs;

use App\Models\Inscription;

class InscriptionData
{
    public function __construct(
        // Données élève
        public readonly string $nom_complet,
        public readonly string $sexe,
        public readonly string $date_naissance,
        public readonly ?string $lieu_naissance,
        public readonly ?string $adresse,
        public readonly ?string $telephone_urgence,
        
        // Données parent
        public readonly string $demandeur_nom_complet,
        public readonly string $demandeur_telephone,
        public readonly ?string $demandeur_email,
        public readonly string $demandeur_lien_legal,
        public readonly ?string $demandeur_profession,
        
        // Contexte
        public readonly int $etablissement_id,
        public readonly int $annee_scolaire_id,
        public readonly string $classe_sollicitee,
        public readonly ?string $matricule = null,
        public readonly ?string $photo_path = null
    ) {}
    
    public static function fromModel(Inscription $inscription): self
    {
        return new self(
            // Données élève
            nom_complet: $inscription->nom_complet,
            sexe: $inscription->sexe,
            date_naissance: $inscription->date_naissance,
            lieu_naissance: $inscription->lieu_naissance,
            adresse: $inscription->adresse,
            telephone_urgence: $inscription->telephone_urgence,
            
            // Données parent
            demandeur_nom_complet: $inscription->demandeur_nom_complet,
            demandeur_telephone: $inscription->demandeur_telephone,
            demandeur_email: $inscription->demandeur_email,
            demandeur_lien_legal: $inscription->demandeur_lien_legal,
            demandeur_profession: $inscription->demandeur_profession,
            
            // Contexte
            etablissement_id: $inscription->etablissement_id,
            annee_scolaire_id: $inscription->annee_scolaire_id,
            classe_sollicitee: $inscription->classe_sollicitee,
            matricule: $inscription->matricule,
            photo_path: $inscription->photo_path
        );
    }
    
    /**
     * Extraire nom et prénom (simple version)
     */
    public function extractEleveNames(): array
    {
        $parts = explode(' ', trim($this->nom_complet));
        
        if (count($parts) >= 2) {
            return [
                'nom' => $parts[0],
                'prenom' => implode(' ', array_slice($parts, 1))
            ];
        }
        
        return [
            'nom' => $this->nom_complet,
            'prenom' => ''
        ];
    }
    
    public function extractParentNames(): array
    {
        $parts = explode(' ', trim($this->demandeur_nom_complet));
        
        if (count($parts) >= 2) {
            return [
                'nom' => $parts[0],
                'prenom' => implode(' ', array_slice($parts, 1))
            ];
        }
        
        return [
            'nom' => $this->demandeur_nom_complet,
            'prenom' => ''
        ];
    }
    
    /**
     * Déterminer sexe parent à partir du lien légal
     */
    public function getParentSexe(): string
    {
        return match($this->demandeur_lien_legal) {
            'pere' => 'M',
            'mere' => 'F',
            default => 'M' // Par défaut masculin
        };
    }
}