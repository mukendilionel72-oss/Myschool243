<?php

namespace App\Services;

use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\Parents;
use App\Models\Personne;
use App\Traits\ManageUserRoles;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class InscriptionService
{
    use ManageUserRoles;

    /**
     * Traite une inscription complète
     */
    public function processInscription(Inscription $inscription)
    {
        DB::beginTransaction();

        try {
            // 1. Créer la personne pour l'élève
            $personneEleve = Personne::create([
                'type' => 'eleve',
                'nom_complet' => $inscription->nom_complet_eleve,
                'photo_url' => $inscription->photo_path_eleve,
                'etablissement_id' => $inscription->etablissement_id
            ]);

            // 2. Créer l'élève
            $eleve = Eleve::create([
                'inscription_id' => $inscription->id,
                'personne_id' => $personneEleve->id,
                'matricule' => $this->generateMatricule($inscription),
                'date_entree' => now(),
                'date_inscription' => now(),
                'classe_actuelle_id' => $inscription->classe_sollicitee_id,
                'statut' => 'actif',
                'nom_urgence' => $inscription->nom_complet_parent,
                'tel_urgence' => $inscription->telephone_parent,
            ]);

            // 3. Créer l'utilisateur pour l'élève AVEC SON RÔLE
            $userEleve = $this->createUserWithRole(
                [
                    'username' => $this->generateUsernameFromEleve($eleve),
                    'etablissement_id' => $inscription->etablissement_id,
                    'nom' => $inscription->nom_complet_eleve
                ],
                'ELEVE',           // Code du rôle
                $eleve->id,         // ID de l'élève
                'eleve'             // Type de relation
            );

            // 4. Créer la personne pour le parent
            $personneParent = Personne::create([
                'type' => 'parent',
                'nom_complet' => $inscription->nom_complet_parent,
                'photo_url' => $inscription->parent_photo ?? null,
                'etablissement_id' => $inscription->etablissement_id
            ]);

            // 5. Créer le parent
            $parent = Parents::create([
                'inscription_id' => $inscription->id,
                'personne_id' => $personneParent->id,
            ]);

            // 6. Créer l'utilisateur pour le parent AVEC SON RÔLE
            $userParent = $this->createUserWithRole(
                [
                    'username' => $this->generateUsernameFromParent($parent),
                    'email' => $inscription->email_parent,
                    'telephone' => $inscription->telephone_parent,
                    'etablissement_id' => $inscription->etablissement_id,
                    'nom' => $inscription->nom_complet_parent
                ],
                'PARENT',           // Code du rôle
                $parent->id,         // ID du parent
                'parent'             // Type de relation
            );

            // 7. Mettre à jour le statut de l'inscription
            $inscription->statut_inscription = 'inscription_validee';
            $inscription->date_changement_statut = now();
            $inscription->save();

            DB::commit();

            return [
                'success' => true,
                'inscription' => $inscription,
                'eleve' => $eleve,
                'parent' => $parent,
                'user_eleve' => $userEleve,
                'user_parent' => $userParent
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur inscription: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Génère un matricule unique pour l'élève
     */
    private function generateMatricule($inscription)
    {
        $annee = date('Y');
        $etabId = str_pad($inscription->etablissement_id, 2, '0', STR_PAD_LEFT);
        $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        return "MAT-{$annee}-{$etabId}-{$random}";
    }

    /**
     * Génère un username pour l'élève
     */
    private function generateUsernameFromEleve($eleve)
    {
        $base = 'eleve_' . strtolower(Str::slug($eleve->personne->nom_complet));
        return $base;
    }

    /**
     * Génère un username pour le parent
     */
    private function generateUsernameFromParent($parent)
    {
        $base = 'parent_' . strtolower(Str::slug($parent->personne->nom_complet));
        return $base;
    }
}