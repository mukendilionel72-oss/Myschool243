<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Personne;
use App\Models\Role;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class GestionAccesController extends Controller
{
    /**
     * Afficher la vue principale avec 3 onglets
     */
    public function index(Request $request)
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        
        $etablissementId = $this->getEtablissementId($user);
        
        $roles = $this->getFilteredRoles($user, $etablissementId);
        $perPage = $request->get('per_page', 15);
        $utilisateurs = $this->getFilteredUtilisateurs($user, $etablissementId, $perPage);
        $permissionsPerPage = $request->get('permissions_per_page', 50);
        $permissions = $this->getFilteredPermissions($user, $permissionsPerPage);
        $permissionsByModule = $this->grouperPermissionsParModule($permissions);
        $rolesList = $this->getFilteredRolesForSelect($user, $etablissementId);
        
        $categories = [
            'ADMINISTRATION & SÉCURITÉ' => [
                'icon' => 'feather-shield', 'color' => 'danger',
                'description' => 'Gestion des utilisateurs, rôles, permissions',
                'keywords' => ['agestion-acces', 'role', 'permission', 'utilisateur']
            ],
            'ÉTABLISSEMENT & CALENDRIER' => [
                'icon' => 'feather-home', 'color' => 'primary',
                'description' => 'Configuration école, années, périodes',
                'keywords' => ['etablissement', 'annee', 'trimestre', 'periode']
            ],
            'INSCRIPTIONS & ÉLÈVES' => [
                'icon' => 'feather-edit', 'color' => 'success',
                'description' => 'Inscriptions, élèves, parents',
                'keywords' => ['inscription', 'eleve', 'parent']
            ],
            'ENSEIGNEMENT & NOTES' => [
                'icon' => 'feather-book', 'color' => 'info',
                'description' => 'Classes, matières, enseignants, notes',
                'keywords' => ['classe', 'matiere', 'enseignant', 'note']
            ],
            'GESTION FINANCIÈRE' => [
                'icon' => 'feather-dollar-sign', 'color' => 'warning',
                'description' => 'Frais, paiements, factures',
                'keywords' => ['frais', 'paiement', 'finance']
            ],
            'COMMUNICATION & MESSAGERIE' => [
                'icon' => 'feather-message-square', 'color' => 'purple',
                'description' => 'Messages, annonces, communications',
                'keywords' => ['message', 'communication']
            ],
            'VIE SCOLAIRE & DISCIPLINE' => [
                'icon' => 'feather-calendar', 'color' => 'pink',
                'description' => 'Absences, événements',
                'keywords' => ['absence', 'evenement']
            ],
            'ESPACE ÉLÈVE' => [
                'icon' => 'feather-user', 'color' => 'teal',
                'description' => 'Espace personnel élèves',
                'keywords' => ['eleve-view']
            ],
            'ESPACE PARENT' => [
                'icon' => 'feather-users', 'color' => 'orange',
                'description' => 'Espace personnel parents',
                'keywords' => ['parent-view']
            ],
        ];
        
        $perPageOptions = [10, 15, 25, 50, 100];
        $permissionsPerPageOptions = [10, 15, 20, 50, 100, 200, 500];
        $activeTab = $request->get('tab', 'roles');
        
        return view('components/Roles-Utilisateur-permissions.index', compact(
            'roles', 'utilisateurs', 'permissions', 'permissionsByModule',
            'rolesList', 'activeTab', 'categories', 'perPage',
            'perPageOptions', 'permissionsPerPage', 'permissionsPerPageOptions'
        ));
    }

    /**
     * Helper pour récupérer l'ID de l'établissement
     */
    private function getEtablissementId(Utilisateur $user)
    {
        if ($user->estSuperAdmin()) return null;
        
        if ($user->personne && $user->personne->etablissement_id) {
            return $user->personne->etablissement_id;
        }
        
        if ($user->isEnseignant() && $user->enseignant) {
            return $user->enseignant->etablissement_id;
        }
        
        if ($user->isEleve() && $user->eleve && $user->eleve->inscription) {
            return $user->eleve->inscription->etablissement_id;
        }
        
        if ($user->isParent() && $user->parent && $user->parent->inscription) {
            return $user->parent->inscription->etablissement_id;
        }
        
        return null;
    }

    // ==========================================
    // MÉTHODES POUR LES RÔLES
    // ==========================================
    
    /**
     * Générer un code de rôle à partir du nom
     */
    private function genererCodeRole($nom)
    {
        $nom = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nom);
        $nom = preg_replace('/[^a-zA-Z0-9\s-]/', '', $nom);
        $code = preg_replace('/[\s-]+/', '_', $nom);
        $code = preg_replace('/_+/', '_', $code);
        $code = trim($code, '_');
        $code = strtoupper($code);
        
        if (empty($code)) $code = 'ROLE_' . uniqid();
        
        return substr($code, 0, 20);
    }

    /**
     * Déterminer le niveau hiérarchique par défaut selon le code
     */
    private function determinerNiveauRole($codeRole)
    {
        $niveaux = [
            'SUPER_ADMIN' => 100, 'ADMIN_ECOLE' => 90, 'DIRECTEUR' => 80,
            'COMPTABLE' => 70, 'CENSEUR' => 65, 'SECRETAIRE' => 60,
            'ENSEIGNANT' => 50, 'SURVEILLANT' => 40, 'PARENT' => 30, 'ELEVE' => 20,
        ];
        
        foreach ($niveaux as $key => $niveau) {
            if (strpos($codeRole, $key) !== false) return $niveau;
        }
        
        return 10;
    }

    /**
     * Store un nouveau rôle (via modal)
     */
    public function storeRole(Request $request)
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        $etablissementId = $this->getEtablissementId($user);
        
        $request->validate([
            'nom_role' => 'required|string|max:50',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array'
        ]);
        
        $codeRole = $this->genererCodeRole($request->nom_role);
        $niveau = $this->determinerNiveauRole($codeRole);
        
        $existingRole = Role::where('code_role', $codeRole)
            ->where('etablissement_id', $etablissementId)
            ->withTrashed()
            ->first();
            
        if ($existingRole) {
            if ($existingRole->trashed()) {
                // ✅ Vérifier que l'utilisateur a le droit de restaurer
                if (!$user->estSuperAdmin() && $existingRole->etablissement_id != $etablissementId) {
                    return response()->json(['success' => false, 'message' => 'Action non autorisée'], 403);
                }
                
                $existingRole->restore();
                $existingRole->update([
                    'nom_role' => $request->nom_role,
                    'description' => $request->description,
                    'actif' => true
                ]);
                
                if ($request->has('permissions')) {
                    $permissions = Permission::whereIn('id', $request->permissions)->get();
                    $existingRole->syncPermissions($permissions);
                }
                
                $roles = $this->getFilteredRoles($user, $etablissementId);
                $html = view('components.Roles-Utilisateur-permissions.partials.roles-table', compact('roles'))->render();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Rôle restauré et mis à jour avec succès',
                    'html' => $html
                ]);
            } else {
                $counter = 1;
                $baseCode = $codeRole;
                while (Role::where('code_role', $codeRole)
                    ->where('etablissement_id', $etablissementId)
                    ->exists()) {
                    $codeRole = $baseCode . '_' . $counter;
                    $counter++;
                }
            }
        }
        
        DB::transaction(function () use ($request, $codeRole, $niveau, $etablissementId) {
            $role = Role::create([
                'code_role' => $codeRole,
                'name' => $request->nom_role,
                'nom_role' => $request->nom_role,
                'description' => $request->description,
                'niveau_hierarchique' => $niveau,
                'etablissement_id' => $etablissementId,
                'guard_name' => 'web',
                'actif' => true,
            ]);
            
            if ($request->has('permissions')) {
                $permissions = Permission::whereIn('id', $request->permissions)->get();
                $role->syncPermissions($permissions);
            }
        });
        
        $roles = $this->getFilteredRoles($user, $etablissementId);
        $html = view('components.Roles-Utilisateur-permissions.partials.roles-table', compact('roles'))->render();
        
        return response()->json(['success' => true, 'message' => 'Rôle créé avec succès', 'html' => $html]);
    }

    /**
     * Récupérer les données d'un rôle pour édition
     */
    public function editRole($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $this->verifierAccesRole($role);
        return response()->json(['success' => true, 'role' => $role, 'permissions' => $role->permissions->pluck('id')]);
    }

    /**
     * Update un rôle
     */
    public function updateRole(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $this->verifierAccesRole($role);
        
        if ($this->estRoleProtege($role)) {
            return response()->json(['success' => false, 'message' => 'Rôle système non modifiable'], 403);
        }
        
        $request->validate([
            'nom_role' => 'required|string|max:50',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array'
        ]);
        
        DB::transaction(function () use ($request, $role) {
            $role->update([
                'nom_role' => $request->nom_role,
                'description' => $request->description,
            ]);
            
            if ($request->has('permissions')) {
                $permissions = Permission::whereIn('id', $request->permissions)->get();
                $role->syncPermissions($permissions);
            } else {
                $role->syncPermissions([]);
            }
        });
        
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        $etablissementId = $this->getEtablissementId($user);
        $roles = $this->getFilteredRoles($user, $etablissementId);
        $html = view('components.Roles-Utilisateur-permissions.partials.roles-table', compact('roles'))->render();
        
        return response()->json(['success' => true, 'message' => 'Rôle mis à jour avec succès', 'html' => $html]);
    }

    /**
     * Activer/désactiver un rôle (toggle switch)
     */
    public function toggleRoleStatus(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $this->verifierAccesRole($role);
        
        if ($this->estRoleProtege($role) || $role->etablissement_id === null) {
            return response()->json(['success' => false, 'message' => 'Rôle système non modifiable'], 403);
        }
        
        $request->validate(['actif' => 'required|boolean']);
        $role->update(['actif' => $request->actif]);
        
        return response()->json(['success' => true, 'message' => 'Statut mis à jour avec succès']);
    }

    public function massDeleteRoles(Request $request)
{
    $roleIds = explode(',', $request->role_ids);
    
    // Filtrer les rôles protégés
    $protectedRoles = ['SUPER_ADMIN', 'ADMIN_ECOLE'];
    $rolesToDelete = Role::whereIn('id', $roleIds)
        ->whereNotIn('code_role', $protectedRoles)
        ->whereNull('deleted_at')
        ->get();
    
    $count = 0;
    foreach ($rolesToDelete as $role) {
        // Vérifier si le rôle n'est pas utilisé
        $utilisateursCount = DB::table('utilisateurs')
            ->where('role_id', $role->id)
            ->whereNull('deleted_at')
            ->count();
        
        if ($utilisateursCount == 0) {
            DB::table('role_has_permissions')->where('role_id', $role->id)->delete();
            $role->delete();
            $count++;
        }
    }
    
    return redirect()->back()->with('success', "$count rôle(s) supprimé(s) avec succès.");
}
    /**
     * Supprimer un rôle (soft delete)
     */
    public function destroyRole($id)
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        $role = Role::findOrFail($id);
        
        $this->verifierAccesRole($role);
        
        // 🛑 INTERDIRE LA SUPPRESSION DES RÔLES GLOBAUX
        if ($role->etablissement_id === null) {
            return response()->json([
                'success' => false,
                'message' => '❌ Les rôles globaux (sans établissement) sont protégés et ne peuvent jamais être supprimés.'
            ], 403);
        }
        
        // 🛑 INTERDIRE LA SUPPRESSION DES RÔLES PROTÉGÉS
        if ($this->estRoleProtege($role)) {
            return response()->json([
                'success' => false,
                'message' => '❌ Ce rôle système ne peut pas être supprimé.'
            ], 403);
        }
        
        // ✅ Vérifier si le rôle est utilisé par des utilisateurs
        $utilisateursCount = DB::table('utilisateurs')
            ->where('role_id', $id)
            ->whereNull('deleted_at')
            ->count();
        
        if ($utilisateursCount > 0) {
            return response()->json([
                'success' => false,
                'message' => '❌ Impossible de supprimer ce rôle car il est assigné à ' . $utilisateursCount . ' utilisateur(s).'
            ], 400);
        }
        
        // ✅ Supprimer les permissions associées
        DB::table('role_has_permissions')->where('role_id', $id)->delete();
        
        // ✅ SOFT DELETE
        $role->delete();
        
        Log::warning('⚠️ Rôle soft supprimé', [
            'role_id' => $role->id,
            'code_role' => $role->code_role,
            'nom_role' => $role->nom_role,
            'etablissement_id' => $role->etablissement_id,
            'supprime_par' => $user->id,
            'date' => now()->toDateTimeString()
        ]);
        
        $etablissementId = $this->getEtablissementId($user);
        $roles = $this->getFilteredRoles($user, $etablissementId);
        $html = view('components/Roles-Utilisateur-permissions/agestion-acces/partials/roles-table', compact('roles'))->render();
        
        return response()->json(['success' => true, 'message' => 'Rôle supprimé avec succès', 'html' => $html]);
    }

    /**
     * Restaurer un rôle soft delete - CHACUN À SON NIVEAU
     */
    public function restoreRole($id)
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        $etablissementId = $this->getEtablissementId($user);
        
        $role = Role::withTrashed()->findOrFail($id);
        
        // ✅ Vérifier que le rôle est bien soft delete
        if (!$role->trashed()) {
            return response()->json([
                'success' => false,
                'message' => 'Ce rôle n\'est pas supprimé.'
            ], 400);
        }
        
        // ✅ SUPER ADMIN peut restaurer TOUS les rôles
        if ($user->estSuperAdmin()) {
            $role->restore();
            
            Log::info('✅ Rôle restauré par SUPER ADMIN', [
                'role_id' => $role->id,
                'code_role' => $role->code_role,
                'nom_role' => $role->nom_role,
                'etablissement_id' => $role->etablissement_id,
                'restaure_par' => $user->id
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Rôle restauré avec succès'
            ]);
        }
        
        // ✅ Admin École peut restaurer UNIQUEMENT les rôles de SON établissement
        if ($role->etablissement_id == $etablissementId) {
            $role->restore();
            
            Log::info('✅ Rôle restauré par Admin École', [
                'role_id' => $role->id,
                'code_role' => $role->code_role,
                'nom_role' => $role->nom_role,
                'etablissement_id' => $role->etablissement_id,
                'restaure_par' => $user->id
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Rôle restauré avec succès'
            ]);
        }
        
        // ❌ Accès refusé
        return response()->json([
            'success' => false,
            'message' => '❌ Vous n\'êtes pas autorisé à restaurer ce rôle.'
        ], 403);
    }

    /**
     * Récupérer la liste des rôles soft delete (pour restauration)
     */
    public function getDeletedRoles(Request $request)
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        $etablissementId = $this->getEtablissementId($user);
        
        if ($user->estSuperAdmin()) {
            // SUPER ADMIN voit TOUS les rôles supprimés
            $deletedRoles = Role::onlyTrashed()
                ->orderBy('deleted_at', 'desc')
                ->get();
        } else {
            // Admin École voit UNIQUEMENT les rôles supprimés de SON établissement
            $deletedRoles = Role::onlyTrashed()
                ->where('etablissement_id', $etablissementId)
                ->orderBy('deleted_at', 'desc')
                ->get();
        }
        
        $html = view('components/Roles-Utilisateur-permissions/agestion-acces/partials/deleted-roles-table', [
            'deletedRoles' => $deletedRoles
        ])->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'count' => $deletedRoles->count()
        ]);
    }

    // ==========================================
    // MÉTHODES POUR LES UTILISATEURS
    // ==========================================
    
    /**
     * Store un nouvel utilisateur
     */
    public function storeUtilisateur(Request $request)
    {
        /** @var \App\Models\Utilisateur $currentUser */
        $currentUser = Auth::user();
        $etablissementId = $this->getEtablissementId($currentUser);
        
        $request->validate([
            'nom_complet' => 'required|string|max:200',
            'email' => 'nullable|email|unique:utilisateurs,email,NULL,id,deleted_at,NULL',
            'telephone' => 'nullable|string|max:20',
            'username' => 'required|string|unique:utilisateurs,username',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
            'permissions' => 'nullable|array',
        ]);
        
        $role = Role::find($request->role_id);
        if (!$role || $role->etablissement_id != $etablissementId) {
            return response()->json(['success' => false, 'message' => 'Rôle invalide'], 403);
        }
        
        DB::transaction(function () use ($request, $etablissementId) {
            $personne = Personne::create([
                'type' => $this->determinerTypePersonne($request->role_id),
                'nom_complet' => $request->nom_complet,
                'etablissement_id' => $etablissementId,
            ]);
            
            $email = $request->filled('email') ? $request->email : null;
            
            $utilisateur = Utilisateur::create([
                'personne_id' => $personne->id,
                'username' => $request->username,
                'password_hash' => Hash::make($request->password),
                'email' => $email,
                'telephone' => $request->telephone,
                'role_id' => $request->role_id,
                'actif' => true,
            ]);
            
            if ($request->has('permissions') && !empty($request->permissions)) {
                $permissions = Permission::whereIn('id', $request->permissions)->get();
                $utilisateur->givePermissionTo($permissions);
            }
        });
        
        $perPage = $request->get('per_page', 15);
        $utilisateurs = $this->getFilteredUtilisateurs($currentUser, $etablissementId, $perPage);
        $perPageOptions = [10, 15, 25, 50, 100];
        
        $html = view('components.Roles-Utilisateur-permissions.partials.utilisateurs-table', compact(
            'utilisateurs', 'perPage', 'perPageOptions'
        ))->render();
        
        return response()->json(['success' => true, 'message' => 'Utilisateur créé avec succès', 'html' => $html]);
    }

    /**
     * Récupérer les données d'un utilisateur pour édition
     */
    public function editUtilisateur($id)
    {
        $utilisateur = Utilisateur::with(['personne', 'role'])->findOrFail($id);
        $this->verifierAccesUtilisateur($utilisateur);
        
        $directPermissions = $utilisateur->getDirectPermissions()->pluck('id');
        $permissionsArray = $directPermissions->values()->toArray();
        
        return response()->json([
            'success' => true,
            'utilisateur' => $utilisateur,
            'personne' => $utilisateur->personne,
            'permissions' => $permissionsArray
        ]);
    }

    /**
     * Récupérer les détails d'un utilisateur
     */
    public function showUtilisateur($id)
    {
        $utilisateur = Utilisateur::with(['personne', 'role'])->findOrFail($id);
        $this->verifierAccesUtilisateur($utilisateur);
        
        $permissions = $utilisateur->getDirectPermissions()->map(function($permission) {
            return [
                'id' => $permission->id,
                'name' => $permission->name,
                'description' => $permission->description ?? '',
                'module' => $permission->module ?? 'AUTRES'
            ];
        });
        
        return response()->json(['success' => true, 'utilisateur' => $utilisateur, 'permissions' => $permissions]);
    }

    /**
     * Update un utilisateur
     */
    public function updateUtilisateur(Request $request, $id)
    {
        $utilisateur = Utilisateur::with('personne')->findOrFail($id);
        $this->verifierAccesUtilisateur($utilisateur);
        
        /** @var \App\Models\Utilisateur $currentUser */
        $currentUser = Auth::user();
        $etablissementId = $this->getEtablissementId($currentUser);
        
        $request->validate([
            'nom_complet' => 'required|string|max:200',
            'email' => 'nullable|email|unique:utilisateurs,email,' . $id . ',id,deleted_at,NULL',
            'telephone' => 'nullable|string|max:20',
            'username' => 'required|string|unique:utilisateurs,username,' . $id,
            'password' => 'nullable|min:6',
            'role_id' => 'required|exists:roles,id',
            'permissions' => 'nullable|array',
            'actif' => 'sometimes|boolean',
        ]);
        
        $role = Role::find($request->role_id);
        if (!$role || $role->etablissement_id != $etablissementId) {
            return response()->json(['success' => false, 'message' => 'Rôle invalide'], 403);
        }
        
        DB::transaction(function () use ($request, $utilisateur) {
            if ($utilisateur->personne) {
                $utilisateur->personne->update(['nom_complet' => $request->nom_complet]);
            }
            
            $email = $request->filled('email') ? $request->email : null;
            
            $updateData = [
                'username' => $request->username,
                'email' => $email,
                'telephone' => $request->telephone,
                'role_id' => $request->role_id,
                'actif' => $request->has('actif') ? $request->actif : $utilisateur->actif,
            ];
            
            if ($request->filled('password')) {
                $updateData['password_hash'] = Hash::make($request->password);
            }
            
            $utilisateur->update($updateData);
            
            if ($request->has('permissions')) {
                $permissions = Permission::whereIn('id', $request->permissions)->get();
                $utilisateur->syncPermissions($permissions);
            } else {
                $utilisateur->syncPermissions([]);
            }
        });
        
        $perPage = $request->get('per_page', 15);
        $utilisateurs = $this->getFilteredUtilisateurs($currentUser, $etablissementId, $perPage);
        $perPageOptions = [10, 15, 25, 50, 100];
        
        $html = view('components.Roles-Utilisateur-permissions.partials.utilisateurs-table', compact(
            'utilisateurs', 'perPage', 'perPageOptions'
        ))->render();
        
        return response()->json(['success' => true, 'message' => 'Utilisateur mis à jour avec succès', 'html' => $html]);
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroyUtilisateur($id)
    {
        /** @var \App\Models\Utilisateur $currentUser */
        $currentUser = Auth::user();
        $utilisateur = Utilisateur::findOrFail($id);
        
        $this->verifierAccesUtilisateur($utilisateur);
        
        if ($utilisateur->id === $currentUser->id) {
            return response()->json(['success' => false, 'message' => 'Impossible de supprimer votre propre compte'], 400);
        }
        
        DB::transaction(function () use ($utilisateur) {
            $utilisateur->role_id = null;
            $utilisateur->save();
            $utilisateur->delete();
        });
        
        $etablissementId = $this->getEtablissementId($currentUser);
        $perPage = request()->get('per_page', 15);
        $utilisateurs = $this->getFilteredUtilisateurs($currentUser, $etablissementId, $perPage);
        $perPageOptions = [10, 15, 25, 50, 100];
        
        $html = view('components.Roles-Utilisateur-permissions.partials.utilisateurs-table', compact(
            'utilisateurs', 'perPage', 'perPageOptions'
        ))->render();
        
        return response()->json(['success' => true, 'message' => 'Utilisateur supprimé avec succès', 'html' => $html]);
    }

    /**
     * Charger les permissions individuelles pour un utilisateur
     */
    public function getPermissionsIndividuelles($utilisateurId)
    {
        $utilisateur = Utilisateur::with('personne', 'role')->findOrFail($utilisateurId);
        $this->verifierAccesUtilisateur($utilisateur);
        
        $permissionsIndividuelles = $utilisateur->getDirectPermissions()->map(function($permission) {
            return [
                'id' => $permission->id,
                'name' => $permission->name,
                'description' => $permission->description ?? '',
                'module' => $permission->module ?? 'AUTRES'
            ];
        });
        
        /** @var \App\Models\Utilisateur $currentUser */
        $currentUser = Auth::user();
        $permissions = $this->getFilteredPermissions($currentUser)->map(function($permission) {
            return [
                'id' => $permission->id,
                'name' => $permission->name,
                'description' => $permission->description ?? '',
                'module' => $permission->module ?? 'AUTRES'
            ];
        });
        
        $permissionsByModule = $this->grouperPermissionsParModule($permissions);
        
        $html = view('components.Roles-Utilisateur-permissions.partials.modals.permissions-individuelles-edit', compact(
            'utilisateur', 'permissionsIndividuelles', 'permissionsByModule'
        ))->render();
        
        return response()->json(['success' => true, 'html' => $html]);
    }

    /**
     * Sauvegarder les permissions individuelles
     */
    public function savePermissionsIndividuelles(Request $request, $utilisateurId)
    {
        /** @var \App\Models\Utilisateur $currentUser */
        $currentUser = Auth::user();
        $utilisateur = Utilisateur::findOrFail($utilisateurId);
        
        $this->verifierAccesUtilisateur($utilisateur);
        
        if ($utilisateur->estSuperAdmin() && !$currentUser->estSuperAdmin()) {
            return response()->json(['success' => false, 'message' => 'Permissions SUPER ADMIN non modifiables'], 403);
        }
        
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ]);
        
        DB::transaction(function () use ($request, $utilisateur) {
            $permissions = $request->has('permissions') 
                ? Permission::whereIn('id', $request->permissions)->get()
                : collect();
            
            $utilisateur->syncPermissions($permissions);
        });
        
        return response()->json(['success' => true, 'message' => 'Permissions mises à jour avec succès']);
    }

    /**
     * Rafraîchir un onglet
     */
    public function refreshTab(Request $request)
    {
        $tab = $request->get('tab', 'roles');
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        $etablissementId = $this->getEtablissementId($user);
        
        switch ($tab) {
            case 'roles':
                $roles = $this->getFilteredRoles($user, $etablissementId);
                $html = view('components.Roles-Utilisateur-permissions.partials.roles-table', compact('roles'))->render();
                break;
                
            case 'utilisateurs':
                $perPage = $request->get('per_page', 15);
                $utilisateurs = $this->getFilteredUtilisateurs($user, $etablissementId, $perPage);
                $html = view('components.Roles-Utilisateur-permissions.partials.utilisateurs-table', compact('utilisateurs'))->render();
                break;
                
            case 'permissions':
                $permissionsPerPage = $request->get('permissions_per_page', 50);
                $permissions = $this->getFilteredPermissions($user, $permissionsPerPage);
                $permissionsByModule = $this->grouperPermissionsParModule($permissions);
                $html = view('components.Roles-Utilisateur-permissions.partials.permissions-table', compact('permissions', 'permissionsByModule'))->render();
                break;
                
            default:
                $html = '';
        }
        
        return response()->json(['success' => true, 'html' => $html]);
    }

    // ==========================================
    // MÉTHODES PRIVÉES DE FILTRAGE
    // ==========================================

  private function getFilteredRoles($user, $etablissementId)
{
    if ($user->estSuperAdmin()) {
        return Role::orderBy('niveau_hierarchique', 'desc')
            ->whereNull('deleted_at')
            ->get()
            ->map(function($role) {
                $role->actif = (bool) $role->actif;
                // SUPER ADMIN voit tous les utilisateurs
                $role->utilisateurs_count = DB::table('utilisateurs')
                    ->where('role_id', $role->id)
                    ->whereNull('deleted_at')
                    ->count();
                return $role;
            });
    }
    
    // ✅ Admin École - NE VOIT QUE LES UTILISATEURS DE SON ÉTABLISSEMENT
    $roles = Role::where('etablissement_id', $etablissementId)
        ->whereNotIn('code_role', ['SUPER_ADMIN', 'ADMIN_ECOLE'])
        ->whereNull('deleted_at')
        ->orderBy('niveau_hierarchique', 'desc')
        ->get()
        ->map(function($role) use ($etablissementId) {
            $role->actif = (bool) $role->actif;
            
            // ✅ COMPTER UNIQUEMENT LES UTILISATEURS DE L'ÉTABLISSEMENT
            $role->utilisateurs_count = DB::table('utilisateurs')
                ->join('personnes', 'utilisateurs.personne_id', '=', 'personnes.id')
                ->where('utilisateurs.role_id', $role->id)
                ->where('personnes.etablissement_id', $etablissementId)
                ->whereNull('utilisateurs.deleted_at')
                ->count();
            
            return $role;
        });
    
    return $roles;
}

    /**
     * ✅ Récupérer les rôles pour les formulaires
     */
    private function getFilteredRolesForSelect(Utilisateur $user, $etablissementId)
    {
        if ($user->estSuperAdmin()) {
            return Role::whereNull('deleted_at')
                ->orderBy('nom_role')
                ->get();
        }
        
        return Role::where('etablissement_id', $etablissementId)
            ->whereNotIn('code_role', ['SUPER_ADMIN', 'ADMIN_ECOLE'])
            ->whereNull('deleted_at')
            ->orderBy('nom_role')
            ->get();
    }

    /**
     * ✅ Récupérer les utilisateurs filtrés
     */
    private function getFilteredUtilisateurs(Utilisateur $user, $etablissementId, $perPage = 15)
    {
        if ($user->estSuperAdmin()) {
            return Utilisateur::with(['personne', 'role'])
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
        }
        
        return Utilisateur::whereHas('personne', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })
            ->with(['personne', 'role'])
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * ✅ Récupérer les permissions filtrées
     */
    private function getFilteredPermissions(Utilisateur $user, $perPage = null)
    {
        $query = Permission::query();
        
        if (!$user->estSuperAdmin()) {
            $query->where('name', 'not like', 'super_admin_%');
        }
        
        $query->select(['id', 'name', 'guard_name', 'description', 'module', 'created_at', 'updated_at'])
            ->orderBy('module')->orderBy('name');
        
        if ($perPage !== null) {
            return $query->paginate($perPage);
        }
        
        return $query->get();
    }

    // ==========================================
    // MÉTHODES DE VÉRIFICATION D'ACCÈS
    // ==========================================

    /**
     * ✅ Vérifier l'accès à un rôle
     */
    private function verifierAccesRole(Role $role)
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        
        if ($user->estSuperAdmin()) return true;
        
        $etablissementId = $this->getEtablissementId($user);
        
        if ($role->etablissement_id != $etablissementId) {
            abort(403, 'Accès refusé');
        }
        
        return true;
    }

    /**
     * ✅ Vérifier l'accès à un utilisateur
     */
    private function verifierAccesUtilisateur(Utilisateur $utilisateur)
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        
        if ($user->estSuperAdmin()) return true;
        
        $etablissementId = $this->getEtablissementId($user);
        
        if (!$utilisateur->personne || $utilisateur->personne->etablissement_id != $etablissementId) {
            abort(403, 'Accès refusé');
        }
        
        return true;
    }

    /**
     * ✅ Vérifier si un rôle est protégé
     */
    private function estRoleProtege(Role $role)
    {
        $rolesProteges = [
            'SUPER_ADMIN',
            'ADMIN_ECOLE',
        ];
        
        return in_array($role->code_role, $rolesProteges);
    }

    /**
     * ✅ Déterminer le type de personne
     */
    private function determinerTypePersonne($roleId)
    {
        $role = Role::find($roleId);
        if (!$role) return 'administratif';
        
        $map = [
            'ELEVE' => 'eleve',
            'ENSEIGNANT' => 'enseignant',
            'PARENT' => 'parent',
            'DIRECTEUR' => 'direction',
        ];
        
        return $map[$role->code_role] ?? 'administratif';
    }

    /**
     * ✅ Grouper les permissions par module
     */
    private function grouperPermissionsParModule($permissions)
    {
        $grouped = [];
        
        $items = $permissions instanceof \Illuminate\Pagination\LengthAwarePaginator 
            ? $permissions->items() 
            : (is_array($permissions) ? $permissions : $permissions->all());
        
        foreach ($items as $perm) {
            if ($perm && isset($perm->name)) {
                $module = !empty($perm->module) ? $perm->module : strtoupper(explode('-', $perm->name)[0] ?? 'AUTRES');
                
                if (strpos($perm->name, 'eleve') !== false) $module = 'ESPACE ÉLÈVE';
                elseif (strpos($perm->name, 'parent') !== false) $module = 'ESPACE PARENT';
                
                if (!isset($grouped[$module])) $grouped[$module] = [];
                $grouped[$module][] = $perm;
            }
        }
        
        ksort($grouped);
        return $grouped;
    }
}