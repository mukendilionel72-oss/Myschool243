<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
use App\Services\ElevePermissionService;
use Illuminate\Database\Seeder;

class AssignPermissionsToExistingUsersSeeder extends Seeder
{
    protected $permissionService;

    public function __construct(ElevePermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    public function run(): void
    {
        $this->command->info('🚀 Attribution des permissions aux utilisateurs existants...');
        
        // Attribuer aux élèves
        $eleves = Utilisateur::whereNotNull('eleve_id')->get();
        $eleveCount = 0;
        
        foreach ($eleves as $eleve) {
            $this->permissionService->assignPermissionsToEleve($eleve);
            $eleveCount++;
        }
        
        // Attribuer aux parents
        $parents = Utilisateur::whereNotNull('parent_id')->get();
        $parentCount = 0;
        
        foreach ($parents as $parent) {
            $this->permissionService->assignPermissionsToParent($parent);
            $parentCount++;
        }
        
        $this->command->info("✅ Permissions attribuées à {$eleveCount} élève(s) et {$parentCount} parent(s)");
    }
}