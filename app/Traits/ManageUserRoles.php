<?php

namespace App\Traits;

use App\Models\Role;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

trait ManageUserRoles
{
    /**
     * Récupère ou crée un rôle
     */
    protected function getOrCreateRole($codeRole, $etablissementId = null)
    {
        // Configuration des rôles par défaut
        $rolesConfig = [
            'ELEVE' => [
                'nom' => 'Élève',
                'description' => 'Accès à l\'espace élève',
                'niveau' => 1
            ],
            'PARENT' => [
                'nom' => 'Parent',
                'description' => 'Accès à l\'espace parent',
                'niveau' => 2
            ],
        ];

        // Vérifier si le rôle existe déjà
        $role = Role::where('code_role', $codeRole)
            ->where(function($query) use ($etablissementId) {
                $query->whereNull('etablissement_id')
                    ->orWhere('etablissement_id', $etablissementId);
            })
            ->first();

        // Si le rôle n'existe pas, on le crée
        if (!$role) {
            $config = $rolesConfig[$codeRole];
            
            $role = Role::create([
                'code_role' => $codeRole,
                'nom_role' => $config['nom'],
                'description' => $config['description'],
                'niveau_hierarchique' => $config['niveau'],
                'etablissement_id' => $etablissementId,
                'actif' => 1
            ]);
        }

        return $role;
    }

    /**
     * Attribue un rôle à un utilisateur existant
     */
    protected function assignRoleToUser(Utilisateur $user, $roleCode, $etablissementId = null)
    {
        // Récupérer ou créer le rôle
        $role = $this->getOrCreateRole($roleCode, $etablissementId);
        
        // Attribuer le rôle
        $user->role_id = $role->id;
        $user->save();

        return $user;
    }

    /**
     * Crée un utilisateur avec son rôle
     */
    protected function createUserWithRole($data, $roleCode, $relationId = null, $relationType = null)
    {
        // Récupérer ou créer le rôle
        $role = $this->getOrCreateRole($roleCode, $data['etablissement_id'] ?? null);

        // Préparer les données
        $userData = [
            'username' => $data['username'] ?? $this->generateUsername($data, $roleCode),
            'password_hash' => Hash::make($data['password'] ?? '123456'),
            'email' => $data['email'] ?? null,
            'telephone' => $data['telephone'] ?? null,
            'role_id' => $role->id,
            'actif' => 1,
            'etablissement_id' => $data['etablissement_id'] ?? null
        ];

        // Ajouter la relation (eleve_id ou parent_id)
        if ($relationId && $relationType) {
            $userData[$relationType . '_id'] = $relationId;
        }

        return Utilisateur::create($userData);
    }

    /**
     * Génère un nom d'utilisateur unique
     */
    private function generateUsername($data, $roleCode)
    {
        $base = strtolower($roleCode . '_' . Str::slug($data['nom'] ?? 'user'));
        $username = $base;
        $counter = 1;

        while (Utilisateur::where('username', $username)->exists()) {
            $username = $base . '_' . $counter;
            $counter++;
        }

        return $username;
    }
}