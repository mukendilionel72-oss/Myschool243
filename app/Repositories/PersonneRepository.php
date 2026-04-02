<?php

namespace App\Repositories;

use App\Models\Personne;
use App\Models\Parente;
use App\DTOs\InscriptionData;

class PersonneRepository
{
    /**
     * Créer ou trouver un parent
     */
    public function findOrCreateParent(InscriptionData $data): Personne
    {
        // Chercher par téléphone (unique pour les parents)
        $personne = Personne::where('telephone1', $data->demandeur_telephone)
            ->where('type', 'parent')
            ->where('etablissement_id', $data->etablissement_id)
            ->first();
        
        if ($personne) {
            return $personne;
        }
        
        // Extraire nom et prénom
        $parentNames = $data->extractParentNames();
        
        // Créer la personne parent
        $personne = Personne::create([
            'type' => 'parent',
            'nom' => $parentNames['nom'],
            'prenom' => $parentNames['prenom'],
            'sexe' => $data->getParentSexe(),
            'telephone1' => $data->demandeur_telephone,
            'email' => $data->demandeur_email,
            'adresse' => $data->adresse,
            'etablissement_id' => $data->etablissement_id,
            'created_at' => now(),
        ]);
        
        // Créer l'enregistrement Parente
        Parente::create([
            'id' => $personne->id,
            'profession' => $data->demandeur_profession,
            'type_parent' => $data->demandeur_lien_legal,
            'created_at' => now(),
        ]);
        
        return $personne;
    }
    
    /**
     * Créer un élève
     */
    public function createEleve(InscriptionData $data, ?int $parentId = null): Personne
    {
        $eleveNames = $data->extractEleveNames();
        
        $personne = Personne::create([
            'type' => 'eleve',
            'nom' => $eleveNames['nom'],
            'prenom' => $eleveNames['prenom'],
            'sexe' => $data->sexe,
            'date_naissance' => $data->date_naissance,
            'lieu_naissance' => $data->lieu_naissance,
            'telephone1' => $data->telephone_urgence ?? $data->demandeur_telephone,
            'email' => $this->generateStudentEmail($eleveNames),
            'adresse' => $data->adresse,
            'etablissement_id' => $data->etablissement_id,
            'created_at' => now(),
        ]);
        
        return $personne;
    }
    
    /**
     * Générer email élève
     */
    private function generateStudentEmail(array $names): string
    {
        $nom = strtolower(preg_replace('/[^a-zA-Z]/', '', $names['nom']));
        $prenom = strtolower(preg_replace('/[^a-zA-Z]/', '', substr($names['prenom'], 0, 1)));
        $year = date('Y');
        
        return $nom . '.' . $prenom . $year . '@ecole.local';
    }
}