<?php
// app/Console/Commands/RepairUserPermissions.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Utilisateur;
use App\Models\Permission;

class RepairUserPermissions extends Command
{
    protected $signature = 'permissions:repair {user? : ID ou email de l\'utilisateur}';
    protected $description = 'Réparer les permissions manquantes pour un utilisateur';

    public function handle()
    {
        $this->info('🔧 Réparation des permissions');
        $this->newLine();

        // 1. Trouver l'utilisateur
        $user = $this->findUser();
        
        if (!$user) {
            $this->error('❌ Utilisateur non trouvé');
            return 1;
        }

        $this->line("📋 Utilisateur : {$user->email} ({$user->full_name})");
        $this->line("📋 Rôle : {$user->role->nom_role}");

        // 2. Vérifier les permissions de base
        $basePermissions = [
            'view_roles', 'create_roles', 'edit_roles', 'delete_roles',
            'view_utilisateurs', 'create_utilisateurs', 'edit_utilisateurs', 'delete_utilisateurs',
            'view_permissions', 'create_permissions', 'edit_permissions', 'delete_permissions',
        ];

        $this->newLine();
        $this->line('🔍 Vérification des permissions...');

        $missingPermissions = [];
        foreach ($basePermissions as $permName) {
            if (!$user->hasPermissionTo($permName)) {
                $missingPermissions[] = $permName;
            }
        }

        if (empty($missingPermissions)) {
            $this->info('✅ Toutes les permissions sont déjà présentes !');
        } else {
            $this->warn('⚠️ Permissions manquantes : ' . count($missingPermissions));
            
            if ($this->confirm('Voulez-vous ajouter ces permissions ?')) {
                $user->givePermissionTo($missingPermissions);
                $this->info('✅ Permissions ajoutées avec succès !');
                
                // Afficher les permissions ajoutées
                foreach ($missingPermissions as $perm) {
                    $this->line("   + {$perm}");
                }
            }
        }

        // 3. Vider le cache des permissions
        $this->newLine();
        $this->line('🧹 Nettoyage du cache...');
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        $this->info('✅ Cache vidé !');

        $this->newLine();
        $this->info('🎉 Réparation terminée !');
        
        return 0;
    }

    private function findUser()
    {
        $argument = $this->argument('user');

        if (!$argument) {
            // Si aucun argument, prendre l'utilisateur courant
            return null;
        }

        // Chercher par ID
        if (is_numeric($argument)) {
            $user = Utilisateur::find($argument);
            if ($user) return $user;
        }

        // Chercher par email
        $user = Utilisateur::where('email', $argument)->first();
        if ($user) return $user;

        return null;
    }
}