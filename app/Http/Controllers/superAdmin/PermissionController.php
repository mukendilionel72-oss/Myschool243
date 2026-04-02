<?php
// app/Http/Controllers/SuperAdmin/PermissionController.php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class PermissionController extends Controller
{
    /**
     * Afficher la liste des permissions
     */
    public function index(Request $request)
    {
        // Pagination pour les permissions
        $permissions = Permission::orderBy('name')
            ->paginate(8)
            ->withQueryString();
        
        // Pagination pour les admins école
        $admins = Utilisateur::whereHas('role', function($q) {
                $q->where('code_role', 'ADMIN_ECOLE');
            })
            ->with('personne.etablissement')
            ->orderBy('id')
            ->paginate(5, ['*'], 'admins_page')
            ->withQueryString();
        
        return view('components/super-admin.permissions', compact('permissions', 'admins'));
    }

    /**
     * Exécuter le seeder des permissions
     */
    public function seed(Request $request)
    {
        try {
            Artisan::call('db:seed', [
                '--class' => 'PermissionsFromControllersSeeder',
                '--force' => true
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Permissions créées avec succès !'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les données pour le modal d'assignation
     */
    public function getAssignData($userId)
    {
        $user = Utilisateur::with('personne.etablissement')->findOrFail($userId);
        
        // Vérifier que c'est bien un admin école
        if ($user->role->code_role !== 'ADMIN_ECOLE') {
            return response()->json([
                'success' => false,
                'message' => 'Cet utilisateur n\'est pas un admin école'
            ], 403);
        }
        
        // Toutes les permissions disponibles
        $allPermissions = Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get();
        
        // Permissions déjà assignées à l'utilisateur
        $userPermissions = $user->getAllPermissions()->pluck('id')->toArray();
        
        // Regrouper par module
        $permissionsByModule = [];
        foreach ($allPermissions as $perm) {
            $module = explode('_', $perm->name)[0] ?? 'autres';
            $permissionsByModule[strtoupper($module)][] = [
                'id' => $perm->id,
                'name' => $perm->name,
                'checked' => in_array($perm->id, $userPermissions)
            ];
        }
        
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->full_name,
                'email' => $user->email,
                'etablissement' => $user->personne->etablissement->nom ?? 'N/A'
            ],
            'permissionsByModule' => $permissionsByModule,
            'total' => count($userPermissions)
        ]);
    }

    /**
     * Assigner les permissions à un admin (via AJAX)
     */
    public function assign(Request $request, $userId)
    {
        $user = Utilisateur::findOrFail($userId);
        
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ]);
        
        // Récupérer les permissions sélectionnées
        $permissions = Permission::whereIn('id', $request->permissions ?? [])->get();
        
        // Assigner les permissions
        $user->syncPermissions($permissions);
        
        // Vider le cache
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        
        return response()->json([
            'success' => true,
            'message' => "Permissions mises à jour pour {$user->full_name}",
            'total' => $permissions->count()
        ]);
    }

    /**
     * Voir les permissions d'un admin (pour le modal)
     */
    public function userPermissions($userId)
    {
        $user = Utilisateur::with('personne.etablissement')->findOrFail($userId);
        
        $permissions = $user->getAllPermissions()->map(function($perm) {
            return [
                'id' => $perm->id,
                'name' => $perm->name,
                'guard' => $perm->guard_name
            ];
        });
        
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->full_name,
                'email' => $user->email,
                'etablissement' => $user->personne->etablissement->nom ?? 'N/A'
            ],
            'permissions' => $permissions,
            'count' => $permissions->count()
        ]);
    }

    /**
     * Rafraîchir la liste des admins (pour AJAX)
     */
    public function refreshAdmins(Request $request)
    {
        $admins = Utilisateur::whereHas('role', function($q) {
                $q->where('code_role', 'ADMIN_ECOLE');
            })
            ->with('personne.etablissement')
            ->orderBy('id')
            ->paginate(10, ['*'], 'admins_page')
            ->withQueryString();
        
        $html = view('super-admin.permissions.partials.admins-list', compact('admins'))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'pagination' => (string) $admins->links()
        ]);
    }

    /**
     * Rafraîchir la liste des permissions (pour AJAX)
     */
    public function refreshPermissions(Request $request)
    {
        $permissions = Permission::orderBy('name')
            ->paginate(20)
            ->withQueryString();
        
        $html = view('super-admin.permissions.partials.permissions-list', compact('permissions'))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'pagination' => (string) $permissions->links()
        ]);
    }
}