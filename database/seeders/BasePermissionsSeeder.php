<?php
// database/seeders/BasePermissionsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class BasePermissionsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🚀 Début du seeder des permissions de base...');
        $this->command->newLine();

        // ==========================================
        // 1. CRÉER LES PERMISSIONS DE BASE
        // ==========================================
        $this->command->line('📋 Création des permissions...');

        $basePermissions = [
            // Permissions pour les rôles
            ['name' => 'view_roles', 'guard_name' => 'web'],
            ['name' => 'create_roles', 'guard_name' => 'web'],
            ['name' => 'edit_roles', 'guard_name' => 'web'],
            ['name' => 'delete_roles', 'guard_name' => 'web'],
            
            // Permissions pour les utilisateurs
            ['name' => 'view_utilisateurs', 'guard_name' => 'web'],
            ['name' => 'create_utilisateurs', 'guard_name' => 'web'],
            ['name' => 'edit_utilisateurs', 'guard_name' => 'web'],
            ['name' => 'delete_utilisateurs', 'guard_name' => 'web'],
            
            // Permissions pour les permissions
            ['name' => 'view_permissions', 'guard_name' => 'web'],
            ['name' => 'create_permissions', 'guard_name' => 'web'],
            ['name' => 'edit_permissions', 'guard_name' => 'web'],
            ['name' => 'delete_permissions', 'guard_name' => 'web'],
        ];

        $createdCount = 0;
        foreach ($basePermissions as $perm) {
            $existing = Permission::where('name', $perm['name'])
                ->where('guard_name', $perm['guard_name'])
                ->first();

            if (!$existing) {
                Permission::create($perm);
                $this->command->line("   ✅ Créée : {$perm['name']}");
                $createdCount++;
            } else {
                $this->command->line("   ⏩ Existe déjà : {$perm['name']}");
            }
        }

        $this->command->newLine();
        $this->command->info("   ✅ {$createdCount} nouvelles permissions créées");

        // ==========================================
        // 2. ASSIGNER AU RÔLE ADMIN_ECOLE
        // ==========================================
        $this->command->newLine();
        $this->command->line('📋 Assignment des permissions au rôle ADMIN_ECOLE...');

        $roleAdmin = Role::where('code_role', 'ADMIN_ECOLE')->first();

        if ($roleAdmin) {
            $permissionIds = Permission::whereIn('name', array_column($basePermissions, 'name'))->pluck('id');
            $roleAdmin->permissions()->syncWithoutDetaching($permissionIds);
            $this->command->info("   ✅ Permissions assignées au rôle ADMIN_ECOLE (ID: {$roleAdmin->id})");
        } else {
            $this->command->warn("   ⚠️ Rôle ADMIN_ECOLE non trouvé");
        }

        // ==========================================
        // 3. VIDER LE CACHE
        // ==========================================
        $this->command->newLine();
        $this->command->line('🧹 Nettoyage du cache...');
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        $this->command->info('✅ Cache vidé !');

        $this->command->newLine();
        $this->command->info('🎉 Seeder terminé avec succès !');
    }
}