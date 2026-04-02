<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Log;

class ElevePermissionService
{
    /**
     * Liste des permissions de l'espace élève
     */
    const PERMISSIONS_ELEVE = [
        // Dashboard & Accueil
        'eleve-view-dashboard',
        'eleve-view-profil',
        
        // Emploi du temps
        'eleve-view-emploi-temps',
        
        // Notes & Résultats
        'eleve-view-notes',
        'eleve-view-note-details',
        'eleve-view-notes-by-matiere',
        'eleve-view-notes-by-periode',
        'eleve-view-releve-notes',
        'eleve-download-releve-notes-pdf',
        'eleve-export-releve-notes',
        
        // Absences
        'eleve-view-absences',
        
        // Bulletins
        'eleve-view-bulletins',
        'eleve-export-all-bulletins',
        
        // Paiements
        'eleve-view-paiements',
        
        // Profil
        'eleve-edit-profil',
    ];

    /**
     * Liste des permissions de l'espace parent
     */
    const PERMISSIONS_PARENT = [
        'parent-view-dashboard',
        'parent-view-enfants',
        'parent-view-notes-enfants',
        'parent-view-absences-enfants',
        'parent-view-bulletins-enfants',
        'parent-view-paiements',
        'parent-edit-profil',
    ];

    /**
     * Attribue les permissions à un élève
     */
    public function assignPermissionsToEleve(Utilisateur $eleve): void
    {
        $permissions = Permission::whereIn('name', self::PERMISSIONS_ELEVE)->get();
        
        if ($permissions->isNotEmpty()) {
            $eleve->givePermissionTo($permissions);
            
            Log::info('✅ Permissions élève attribuées', [
                'eleve_id' => $eleve->id,
                'username' => $eleve->username,
                'permissions' => $permissions->pluck('name')
            ]);
        } else {
            Log::warning('⚠️ Aucune permission élève trouvée dans la base');
        }
    }

    /**
     * Attribue les permissions à un parent
     */
    public function assignPermissionsToParent(Utilisateur $parent): void
    {
        $permissions = Permission::whereIn('name', self::PERMISSIONS_PARENT)->get();
        
        if ($permissions->isNotEmpty()) {
            $parent->givePermissionTo($permissions);
            
            Log::info('✅ Permissions parent attribuées', [
                'parent_id' => $parent->id,
                'username' => $parent->username,
                'permissions' => $permissions->pluck('name')
            ]);
        } else {
            Log::warning('⚠️ Aucune permission parent trouvée dans la base');
        }
    }

    /**
     * Vérifie et crée les permissions si elles n'existent pas
     */
    public function ensurePermissionsExist(): array
    {
        $allPermissions = array_merge(self::PERMISSIONS_ELEVE, self::PERMISSIONS_PARENT);
        $created = [];
        
        foreach ($allPermissions as $permissionName) {
            $permission = Permission::firstOrCreate(
                ['name' => $permissionName, 'guard_name' => 'web'],
                [
                    'module' => $this->getModuleForPermission($permissionName),
                    'description' => $this->getDescriptionForPermission($permissionName)
                ]
            );
            
            if ($permission->wasRecentlyCreated) {
                $created[] = $permissionName;
            }
        }
        
        if (!empty($created)) {
            Log::info('✅ Permissions créées', ['count' => count($created), 'permissions' => $created]);
        }
        
        return $created;
    }

    /**
     * Détermine le module d'une permission
     */
    private function getModuleForPermission(string $permissionName): string
    {
        return strpos($permissionName, 'eleve') !== false ? 'ESPACE ÉLÈVE' : 'ESPACE PARENT';
    }

    /**
     * Description pour chaque permission
     */
    private function getDescriptionForPermission(string $permissionName): string
    {
        $descriptions = [
            // Élève
            'eleve-view-dashboard' => 'Accéder au tableau de bord élève',
            'eleve-view-profil' => 'Voir son propre profil',
            'eleve-view-emploi-temps' => 'Consulter son emploi du temps',
            'eleve-view-notes' => 'Consulter ses notes',
            'eleve-view-note-details' => 'Voir les détails des notes',
            'eleve-view-notes-by-matiere' => 'Filtrer les notes par matière',
            'eleve-view-notes-by-periode' => 'Filtrer les notes par période',
            'eleve-view-releve-notes' => 'Voir le relevé de notes',
            'eleve-download-releve-notes-pdf' => 'Télécharger le relevé en PDF',
            'eleve-export-releve-notes' => 'Exporter le relevé de notes',
            'eleve-view-absences' => 'Voir ses absences',
            'eleve-view-bulletins' => 'Consulter ses bulletins',
            'eleve-export-all-bulletins' => 'Exporter tous ses bulletins',
            'eleve-view-paiements' => 'Voir l\'historique des paiements',
            'eleve-edit-profil' => 'Modifier son profil',
            
            // Parent
            'parent-view-dashboard' => 'Accéder au tableau de bord parent',
            'parent-view-enfants' => 'Voir la liste des enfants',
            'parent-view-notes-enfants' => 'Voir les notes des enfants',
            'parent-view-absences-enfants' => 'Voir les absences des enfants',
            'parent-view-bulletins-enfants' => 'Voir les bulletins des enfants',
            'parent-view-paiements' => 'Voir les paiements',
            'parent-edit-profil' => 'Modifier son profil',
        ];

        return $descriptions[$permissionName] ?? 'Permission pour espace personnel';
    }
}