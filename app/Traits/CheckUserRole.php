<?php

namespace App\Traits;

trait CheckUserRole
{
    /**
     * Vérifier si l'utilisateur a un rôle spécifique
     */
    protected function userHasRole($user, $roleCode): bool
    {
        return $user && $user->role && $user->role->code_role === $roleCode;
    }

    /**
     * Vérifier si l'utilisateur a au moins un des rôles
     */
    protected function userHasAnyRole($user, array $roleCodes): bool
    {
        if (!$user || !$user->role) {
            return false;
        }
        
        return in_array($user->role->code_role, $roleCodes);
    }

    /**
     * Vérifier si l'utilisateur est super admin
     */
    protected function isSuperAdmin($user): bool
    {
        return $this->userHasRole($user, 'super_admin');
    }

    /**
     * Vérifier si l'utilisateur est admin
     */
    protected function isAdmin($user): bool
    {
        return $this->userHasRole($user, 'admin');
    }

    /**
     * Vérifier si l'utilisateur est direction
     */
    protected function isDirection($user): bool
    {
        return $this->userHasRole($user, 'direction');
    }

    /**
     * Vérifier si l'utilisateur est comptable
     */
    protected function isComptable($user): bool
    {
        return $this->userHasRole($user, 'comptable');
    }

    /**
     * Vérifier si l'utilisateur est secrétaire
     */
    protected function isSecretaire($user): bool
    {
        return $this->userHasRole($user, 'secretaire');
    }

    /**
     * Vérifier si l'utilisateur est enseignant
     */
    protected function isEnseignant($user): bool
    {
        return $this->userHasRole($user, 'enseignant');
    }

    /**
     * Vérifier si l'utilisateur est parent
     */
    protected function isParent($user): bool
    {
        return $this->userHasRole($user, 'parent');
    }

    /**
     * Vérifier si l'utilisateur est élève
     */
    protected function isEleve($user): bool
    {
        return $this->userHasRole($user, 'eleve');
    }
}