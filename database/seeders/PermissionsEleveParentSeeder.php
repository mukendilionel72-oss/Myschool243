<?php

namespace Database\Seeders;

use App\Services\ElevePermissionService;
use Illuminate\Database\Seeder;

class PermissionsEleveParentSeeder extends Seeder
{
    protected $permissionService;

    public function __construct(ElevePermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    public function run(): void
    {
        $this->command->info('🚀 Création des permissions élève/parent...');
        
        $created = $this->permissionService->ensurePermissionsExist();
        
        $this->command->info('✅ Permissions créées: ' . count($created));
        
        if (!empty($created)) {
            $this->command->table(
                ['Permissions créées'],
                array_map(fn($p) => [$p], $created)
            );
        }
    }
}