<?php

namespace App\Factories;

use App\Models\Utilisateur;
use App\Models\Personne;
use App\Models\Role;
use App\Services\ElevePermissionService; // 👈 AJOUT
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserFactory
{
    private string $defaultPassword = '123456';
    
    /**
     * Créer utilisateur pour parent
     */
    public function createForParent(Personne $parent, array $context = []): Utilisateur
    {
        $role = $this->getOrCreateRole('PARENT', 'Parent', $parent->etablissement_id);
        
        $username = $this->generateUsername($parent, 'parent');
        
        $utilisateur = Utilisateur::create([
            'personne_id' => $parent->id,
            'username' => $username,
            'password_hash' => Hash::make($this->defaultPassword),
            'email' => $parent->email,
            'telephone' => $parent->telephone1,
            'role_id' => $role->id,
            'actif' => true,
            'date_creation' => now(),
            'created_at' => now(),
        ]);

        Log::info('Utilisateur parent créé', [
            'user_id' => $utilisateur->id,
            'username' => $utilisateur->username,
            'role' => $role->code_role
        ]);

        return $utilisateur;
    }
    
    /**
     * Créer utilisateur pour élève
     */
    public function createForEleve(Personne $eleve, ?int $parentId = null): Utilisateur
    {
        $role = $this->getOrCreateRole('ELEVE', 'Élève', $eleve->etablissement_id);
        
        $username = $this->generateUsername($eleve, 'eleve');
        
        $utilisateur = Utilisateur::create([
            'personne_id' => $eleve->id,
            'username' => $username,
            'password_hash' => Hash::make($this->defaultPassword),
            'email' => $eleve->email,
            'telephone' => $eleve->telephone1,
            'role_id' => $role->id,
            'actif' => true,
            'date_creation' => now(),
            'created_at' => now(),
        ]);

        Log::info('Utilisateur élève créé', [
            'user_id' => $utilisateur->id,
            'username' => $utilisateur->username,
            'role' => $role->code_role
        ]);

        return $utilisateur;
    }
    
    /**
     * Obtenir ou créer rôle
     */
    private function getOrCreateRole(string $code, string $name, int $etablissementId): Role
    {
        return Role::firstOrCreate(
            [
                'code_role' => strtoupper($code),
                'etablissement_id' => $etablissementId,
            ],
            [
                'nom_role' => $name,
                'description' => "Rôle $name",
                'niveau_hierarchique' => $this->getNiveauForRole($code),
                'guard_name' => 'web',
                'actif' => true,
            ]
        );
    }

    /**
     * Déterminer le niveau hiérarchique selon le rôle
     */
    private function getNiveauForRole(string $code): int
    {
        return match(strtoupper($code)) {
            'SUPER_ADMIN' => 100,
            'ADMIN_ECOLE' => 90,
            'DIRECTEUR' => 80,
            'COMPTABLE' => 70,
            'CENSEUR' => 65,
            'SECRETAIRE' => 60,
            'ENSEIGNANT' => 50,
            'SURVEILLANT' => 40,
            'PARENT' => 30,
            'ELEVE' => 20,
            default => 10
        };
    }
    
    /**
     * Générer username unique
     */
    private function generateUsername(Personne $personne, string $type): string
    {
        // Extraire prénom et nom
        $parts = explode(' ', trim($personne->nom_complet));
        $prenom = $parts[0] ?? '';
        $nom = end($parts) ?? '';
        
        if (empty($prenom) || empty($nom)) {
            return $type . '_' . uniqid();
        }
        
        $base = strtolower(
            substr($prenom, 0, 1) . 
            '.' . 
            preg_replace('/[^a-z]/', '', strtolower($nom))
        );
        
        $username = $base;
        $counter = 1;
        
        while (Utilisateur::where('username', $username)->exists()) {
            $username = $base . $counter;
            $counter++;
            
            if ($counter > 100) {
                $username = $type . '_' . uniqid();
                break;
            }
        }
        
        return $username;
    }

    /**
     * Version avec permissions automatiques pour l'élève
     */
    public function createForEleveWithPermissions(
        Personne $eleve, 
        ?int $parentId = null,
        ?ElevePermissionService $permissionService = null
    ): Utilisateur {
        $utilisateur = $this->createForEleve($eleve, $parentId);
        
        // Si le service de permissions est fourni, attribuer les permissions
        if ($permissionService) {
            try {
                $permissionService->assignPermissionsToEleveSafe($utilisateur);
            } catch (\Exception $e) {
                Log::error('Échec attribution permissions élève', [
                    'user_id' => $utilisateur->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        return $utilisateur;
    }
}