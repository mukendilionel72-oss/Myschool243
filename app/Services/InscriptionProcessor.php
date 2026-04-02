<?php

namespace App\Services;

use App\Models\Inscription;
use App\DTOs\InscriptionData;
use App\Repositories\PersonneRepository;
use App\Repositories\ElefeRepository;
use App\Factories\UserFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InscriptionProcessor
{
    public function __construct(
        private PersonneRepository $personneRepo,
        private ElefeRepository $elefeRepo,
        private UserFactory $userFactory,
        private ElevePermissionService $elevePermissionService // 👈 AJOUT
    ) {}
    
    /**
     * Traiter une inscription (créer tous les utilisateurs)
     */
    public function process(Inscription $inscription): array
    {
        DB::beginTransaction();
        
        try {
            // 1. Convertir inscription en DTO
            $data = InscriptionData::fromModel($inscription);
            
            // 2. Créer ou trouver le parent
            $parent = $this->personneRepo->findOrCreateParent($data);
            
            // 3. Créer utilisateur parent
            $parentUser = $this->userFactory->createForParent($parent, [
                'inscription_id' => $inscription->id,
            ]);
            
            // 4. Créer personne élève
            $elevePerson = $this->personneRepo->createEleve($data, $parent->id);
            
            // 5. Créer enregistrement Elefe
            $elefe = $this->elefeRepo->createFromInscription($elevePerson, $inscription, $parent->id);
            
            // 6. Créer utilisateur élève AVEC PERMISSIONS AUTOMATIQUES
            $eleveUser = $this->userFactory->createForEleveWithPermissions(
                $elevePerson, 
                $parent->id,
                $this->elevePermissionService
            );
            
            // 7. Lier parent-élève
            $parentEleve = $this->elefeRepo->linkParentToEleve($parent->id, $elefe->id, $data->demandeur_lien_legal);
            
            DB::commit();
            
            return [
                'success' => true,
                'parent_personne' => $parent,
                'parent_user' => $parentUser,
                'elefe_personne' => $elevePerson,
                'elefe' => $elefe,
                'eleve_user' => $eleveUser,
                'parent_eleve_link' => $parentEleve,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Échec traitement inscription', [
                'inscription_id' => $inscription->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            throw new \Exception("Échec traitement inscription: " . $e->getMessage());
        }
    }
}