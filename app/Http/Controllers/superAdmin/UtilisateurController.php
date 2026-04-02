<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Etablissement;
use App\Models\Personne;
use App\Models\Role;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UtilisateurController extends Controller
{
    /**
     * Affiche la liste des super administrateurs
     */
    public function index(Request $request)
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        
        Log::info('🚀 [INDEX] Début - Utilisateur connecté', [
            'user_id' => $user->id,
            'username' => $user->username,
            'role' => $user->role->code_role ?? 'inconnu'
        ]);
        
        // Récupérer le rôle SUPER_ADMIN
        $superAdminRole = Role::where('code_role', 'SUPER_ADMIN')->first();
        $superAdminRoleId = $superAdminRole?->id;
        
        Log::info('🔍 [INDEX] Rôle SUPER_ADMIN', [
            'trouve' => $superAdminRole ? 'OUI' : 'NON',
            'id' => $superAdminRoleId
        ]);
        
        // ==========================================
        // REQUÊTE SUPER ADMINS
        // ==========================================
        $superAdminsQuery = Utilisateur::with(['personne', 'role'])
            ->where('role_id', $superAdminRoleId)
            ->whereNull('deleted_at');
        
        $totalSuperAdmins = $superAdminsQuery->count();
        
        Log::info('👑 [INDEX] Super admins', [
            'total' => $totalSuperAdmins
        ]);
        
        // ==========================================
        // APPLIQUER LES FILTRES
        // ==========================================
        
        // Filtre de recherche
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            
            Log::info('🔎 [INDEX] Recherche appliquée', ['term' => $searchTerm]);
            
            $superAdminsQuery->where(function($q) use ($searchTerm) {
                $q->where('username', 'like', '%' . $searchTerm . '%')
                  ->orWhere('email', 'like', '%' . $searchTerm . '%')
                  ->orWhere('telephone', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('personne', function($p) use ($searchTerm) {
                      $p->where('nom_complet', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        // Filtre de statut
        if ($request->has('actif') && $request->actif !== '') {
            $actif = $request->actif;
            Log::info('🔘 [INDEX] Filtre statut', ['actif' => $actif]);
            $superAdminsQuery->where('actif', $actif);
        }
        
        // ==========================================
        // PAGINATION
        // ==========================================
        $superAdmins = $superAdminsQuery->latest()->paginate(15);
        
        Log::info('📄 [INDEX] Pagination', [
            'total' => $superAdmins->total(),
            'current_page' => $superAdmins->currentPage(),
            'last_page' => $superAdmins->lastPage()
        ]);
        
        // ==========================================
        // STATISTIQUES
        // ==========================================
        $stats = [
            'total' => $totalSuperAdmins,
            'super_admins' => $totalSuperAdmins,
            'actifs' => Utilisateur::where('role_id', $superAdminRoleId)
                ->where('actif', 1)
                ->whereNull('deleted_at')
                ->count(),
            'inactifs' => Utilisateur::where('role_id', $superAdminRoleId)
                ->where('actif', 0)
                ->whereNull('deleted_at')
                ->count(),
            'nouveaux_mois' => Utilisateur::where('role_id', $superAdminRoleId)
                ->whereMonth('created_at', now()->month)
                ->whereNull('deleted_at')
                ->count(),
        ];
        
        Log::info('📈 [INDEX] Statistiques finales', $stats);
        
        return view('components.super-admin.utilisateurs.index', compact(
            'superAdmins',
            'stats',
            'superAdminRoleId'
        ));
    }

    /**
     * Affiche la liste des administrateurs d'école
     */
    public function schoolAdminsIndex()
    {
        $etablissements = Etablissement::where('active', true)
            ->orderBy('nom')
            ->get();
        
        return view('components.super-admin.utilisateurs.admins-ecole.index', compact('etablissements'));
    }

    /**
     * Récupère tous les administrateurs d'école (ADMIN_ECOLE uniquement)
     */
    public function getAllSchoolAdmins()
    {
        Log::info('🏫 [getAllSchoolAdmins] Début');
        
        // ✅ Récupérer TOUS les rôles ADMIN_ECOLE (un par établissement)
        $adminEcoleRoles = Role::where('code_role', 'ADMIN_ECOLE')
            ->whereNotNull('etablissement_id')
            ->pluck('id');
        
        Log::info('🔍 [getAllSchoolAdmins] Rôles ADMIN_ECOLE', [
            'ids' => $adminEcoleRoles->toArray(),
            'count' => $adminEcoleRoles->count()
        ]);
        
        if ($adminEcoleRoles->isEmpty()) {
            Log::warning('⚠️ [getAllSchoolAdmins] Aucun rôle ADMIN_ECOLE trouvé');
            return response()->json([
                'success' => false,
                'message' => 'Aucun rôle ADMIN_ECOLE trouvé',
                'data' => [],
                'count' => 0
            ]);
        }
        
        // ✅ Récupérer TOUS les utilisateurs ayant un de ces rôles
        $admins = Utilisateur::with(['personne', 'personne.etablissement'])
            ->whereIn('role_id', $adminEcoleRoles)
            ->whereNull('deleted_at')
            ->get();
        
        Log::info('📊 [getAllSchoolAdmins] Résultat brut', [
            'total_trouves' => $admins->count(),
            'ids' => $admins->pluck('id')->toArray(),
            'usernames' => $admins->pluck('username')->toArray()
        ]);
        
        $adminsData = $admins->map(function($user) {
            return [
                'id' => $user->id,
                'nom' => $user->personne?->nom_complet ?? $user->username,
                'username' => $user->username,
                'email' => $user->email,
                'telephone' => $user->telephone,
                'role_code' => $user->role?->code_role,
                'etablissement' => $user->personne?->etablissement?->nom ?? 'N/A',
                'etablissement_id' => $user->personne?->etablissement_id,
                'etablissement_sigle' => $user->personne?->etablissement?->sigle ?? null,
                'actif' => (bool) $user->actif,
                'created_at' => $user->created_at?->format('d/m/Y H:i'),
                'last_login' => $user->derniere_connexion?->format('d/m/Y H:i'),
            ];
        });
        
        Log::info('✅ [getAllSchoolAdmins] Récupérés', [
            'count' => $adminsData->count()
        ]);
        
        return response()->json([
            'success' => true,
            'data' => $adminsData,
            'count' => $adminsData->count()
        ]);
    }

    /**
     * Récupère les administrateurs d'un établissement spécifique
     */
    public function getSchoolAdminsByEtablissement($etablissementId)
    {
        Log::info('🏫 [getSchoolAdminsByEtablissement] Récupération des admins', [
            'etablissement_id' => $etablissementId
        ]);
        
        // ✅ Récupérer le rôle ADMIN_ECOLE pour cet établissement
        $adminEcoleRole = Role::where('code_role', 'ADMIN_ECOLE')
            ->where('etablissement_id', $etablissementId)
            ->first();
        
        if (!$adminEcoleRole) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun rôle ADMIN_ECOLE trouvé pour cet établissement',
                'data' => [],
                'count' => 0
            ]);
        }
        
        $admins = Utilisateur::with(['personne', 'role', 'personne.etablissement'])
            ->where('role_id', $adminEcoleRole->id)
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($user) {
                return [
                    'id' => $user->id,
                    'nom' => $user->personne?->nom_complet ?? $user->username,
                    'username' => $user->username,
                    'email' => $user->email,
                    'telephone' => $user->telephone,
                    'role' => $user->role?->nom_role ?? $user->role?->code_role,
                    'role_code' => $user->role?->code_role,
                    'etablissement' => $user->personne?->etablissement?->nom ?? 'N/A',
                    'etablissement_id' => $user->personne?->etablissement_id,
                    'actif' => (bool) $user->actif,
                    'created_at' => $user->created_at?->format('d/m/Y H:i'),
                    'last_login' => $user->derniere_connexion?->format('d/m/Y H:i'),
                ];
            });
        
        Log::info('✅ [getSchoolAdminsByEtablissement] Récupérés', [
            'etablissement_id' => $etablissementId,
            'count' => $admins->count()
        ]);
        
        return response()->json([
            'success' => true,
            'data' => $admins,
            'count' => $admins->count()
        ]);
    }

    // ==========================================
    // ACTIONS POUR ADMINISTRATEURS D'ÉCOLE
    // ==========================================

    /**
     * Active un administrateur d'école (AJAX)
     */
    public function activerSchoolAdmin($id)
    {
        Log::info('▶️ Tentative d\'activation d\'un admin école', [
            'user_id' => $id,
            'admin' => Auth::user()->username
        ]);

        try {
            // ✅ Récupérer TOUS les rôles ADMIN_ECOLE
            $adminEcoleRoles = Role::where('code_role', 'ADMIN_ECOLE')
                ->whereNotNull('etablissement_id')
                ->pluck('id');
            
            // ✅ Vérifier que l'utilisateur a bien un rôle ADMIN_ECOLE
            $utilisateur = Utilisateur::whereIn('role_id', $adminEcoleRoles)
                ->where('id', $id)
                ->whereNull('deleted_at')
                ->first();
            
            if (!$utilisateur) {
                Log::warning('⚠️ Admin école non trouvé', ['id' => $id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Administrateur non trouvé.'
                ], 404);
            }
            
            if ($utilisateur->id === Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez pas modifier votre propre compte.'
                ], 403);
            }
            
            $utilisateur->update(['actif' => 1]);
            
            Log::info('✅ Admin école activé', [
                'user_id' => $utilisateur->id,
                'username' => $utilisateur->username
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Administrateur activé avec succès.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'activation', [
                'user_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }

   /**
 * Désactive un administrateur d'école (AJAX)
 */
public function desactiverSchoolAdmin($id)
{
    Log::info('⏸️ Tentative de désactivation d\'un admin école', [
        'user_id' => $id,
        'admin' => Auth::user()->username
    ]);

    try {
        // ✅ Récupérer TOUS les rôles ADMIN_ECOLE
        $adminEcoleRoles = Role::where('code_role', 'ADMIN_ECOLE')
            ->whereNotNull('etablissement_id')
            ->pluck('id');
        
        Log::info('🔍 [desactiverSchoolAdmin] Rôles ADMIN_ECOLE', [
            'ids' => $adminEcoleRoles->toArray()
        ]);
        
        // ✅ Vérifier que l'utilisateur a bien un rôle ADMIN_ECOLE
        $utilisateur = Utilisateur::whereIn('role_id', $adminEcoleRoles)
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();
        
        if (!$utilisateur) {
            Log::warning('⚠️ Admin école non trouvé', [
                'id' => $id,
                'admin_ecole_roles' => $adminEcoleRoles->toArray()
            ]);
            
            // ✅ Vérifier si l'utilisateur existe mais n'a pas le bon rôle
            $userExists = Utilisateur::find($id);
            if ($userExists) {
                Log::warning('⚠️ Utilisateur existe mais n\'est pas ADMIN_ECOLE', [
                    'id' => $id,
                    'username' => $userExists->username,
                    'role_id' => $userExists->role_id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Cet utilisateur n\'est pas un administrateur d\'école.'
                ], 404);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Administrateur non trouvé.'
            ], 404);
        }
        
        if ($utilisateur->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez pas modifier votre propre compte.'
            ], 403);
        }
        
        $utilisateur->update(['actif' => 0]);
        
        Log::info('✅ Admin école désactivé', [
            'user_id' => $utilisateur->id,
            'username' => $utilisateur->username
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Administrateur désactivé avec succès.'
        ]);
        
    } catch (\Exception $e) {
        Log::error('❌ Erreur lors de la désactivation', [
            'user_id' => $id,
            'error' => $e->getMessage()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Une erreur est survenue: ' . $e->getMessage()
        ], 500);
    }
}

    // ==========================================
    // MÉTHODES POUR SUPER ADMINS
    // ==========================================

    /**
     * Recherche AJAX pour l'autocomplétion
     */
    public function search(Request $request)
    {
        $term = $request->get('q');
        
        if (strlen($term) < 2) {
            return response()->json([]);
        }
        
        $superAdminRole = Role::where('code_role', 'SUPER_ADMIN')->first();
        
        $utilisateurs = Utilisateur::with(['personne', 'role'])
            ->where('role_id', $superAdminRole?->id)
            ->where(function($query) use ($term) {
                $query->where('username', 'like', '%' . $term . '%')
                      ->orWhere('email', 'like', '%' . $term . '%')
                      ->orWhereHas('personne', function($p) use ($term) {
                          $p->where('nom_complet', 'like', '%' . $term . '%');
                      });
            })
            ->limit(10)
            ->get();
        
        $results = $utilisateurs->map(function($user) {
            $nomComplet = $user->personne->nom_complet ?? $user->username;
            $initials = collect(explode(' ', $nomComplet))
                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                ->take(2)
                ->join('');
            
            return [
                'id' => $user->id,
                'nom' => $nomComplet,
                'email' => $user->email,
                'username' => $user->username,
                'role' => 'Super Admin',
                'role_code' => 'SUPER_ADMIN',
                'initials' => $initials,
            ];
        });
        
        return response()->json($results);
    }

    /**
     * Activer plusieurs super administrateurs en masse
     */
    public function massActivate(Request $request)
    {
        $userIds = explode(',', $request->user_ids);
        
        $count = Utilisateur::whereIn('id', $userIds)
            ->where('id', '!=', Auth::id())
            ->update(['actif' => 1]);
        
        Log::info('✅ Activation massive', [
            'user_ids' => $userIds,
            'count' => $count,
            'updated_by' => Auth::id()
        ]);
        
        return redirect()->route('dashboard.super-admin.utilisateurs.index')
            ->with('success', $count . ' super administrateur(s) activé(s) avec succès');
    }

    /**
     * Désactiver plusieurs super administrateurs en masse
     */
    public function massDeactivate(Request $request)
    {
        $userIds = explode(',', $request->user_ids);
        
        $count = Utilisateur::whereIn('id', $userIds)
            ->where('id', '!=', Auth::id())
            ->update(['actif' => 0]);
        
        Log::info('⏸️ Désactivation massive', [
            'user_ids' => $userIds,
            'count' => $count,
            'updated_by' => Auth::id()
        ]);
        
        return redirect()->route('dashboard.super-admin.utilisateurs.index')
            ->with('success', $count . ' super administrateur(s) désactivé(s) avec succès');
    }

    /**
     * Affiche le profil de l'utilisateur connecté
     */
    public function profile()
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Utilisateur::with(['personne', 'role'])
            ->findOrFail(Auth::id());
        
        return view('components.super-admin.utilisateurs.profile', compact('user'));
    }

    /**
     * Enregistre un nouveau super administrateur
     */
    public function store(Request $request)
    {
        $superAdminRole = Role::where('code_role', 'SUPER_ADMIN')->first();
        
        if (!$superAdminRole) {
            return response()->json([
                'success' => false,
                'message' => 'Le rôle SUPER_ADMIN n\'existe pas.'
            ], 422);
        }
        
        $request->validate([
            'nom_complet' => 'required|string|max:200',
            'email' => 'required|email|unique:utilisateurs,email',
            'telephone' => 'required|string|max:20',
            'username' => 'required|string|unique:utilisateurs,username',
            'password' => 'required|string|min:6|confirmed',
        ]);

        DB::transaction(function () use ($request, $superAdminRole) {
            $personne = Personne::create([
                'type' => 'administratif',
                'nom_complet' => $request->nom_complet,
                'etablissement_id' => null,
                'plateforme_id' => 1,
            ]);

            Utilisateur::create([
                'personne_id' => $personne->id,
                'username' => $request->username,
                'password_hash' => Hash::make($request->password),
                'email' => $request->email,
                'telephone' => $request->telephone,
                'role_id' => $superAdminRole->id,
                'actif' => $request->has('actif') ? 1 : 0,
                'date_creation' => now(),
            ]);
            
            Log::info('✅ Nouveau SUPER ADMIN créé', [
                'username' => $request->username,
                'created_by' => Auth::id()
            ]);
        });

        // Recharger les données pour la vue
        $superAdmins = Utilisateur::with(['personne', 'role'])
            ->where('role_id', $superAdminRole->id)
            ->whereNull('deleted_at')
            ->latest()
            ->paginate(15);
        
        $html = view('components.super-admin.utilisateurs.partials.super-admins-table', [
            'superAdmins' => $superAdmins
        ])->render();

        return response()->json([
            'success' => true,
            'message' => 'Super administrateur créé avec succès',
            'html' => $html
        ]);
    }

    /**
     * Récupérer les données d'un super administrateur pour édition (AJAX)
     */
    public function edit($id)
    {
        $superAdminRole = Role::where('code_role', 'SUPER_ADMIN')->first();
        
        $utilisateur = Utilisateur::with(['personne', 'role'])
            ->where('role_id', $superAdminRole?->id)
            ->findOrFail($id);
        
        $html = view('components.super-admin.utilisateurs.partials.edit-modal-content', [
            'utilisateur' => $utilisateur,
            'roles' => collect([$superAdminRole]),
            'etablissements' => collect([])
        ])->render();

        return response()->json([
            'success' => true,
            'html' => $html,
            'utilisateur' => $utilisateur
        ]);
    }

    /**
     * Récupérer les détails d'un super administrateur pour visualisation (AJAX)
     */
    public function show($id)
    {
        $superAdminRole = Role::where('code_role', 'SUPER_ADMIN')->first();
        
        $utilisateur = Utilisateur::with(['personne', 'role'])
            ->where('role_id', $superAdminRole?->id)
            ->findOrFail($id);
        
        $nomComplet = $utilisateur->personne->nom_complet ?? $utilisateur->username;
        $initiales = collect(explode(' ', $nomComplet))
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('');
        
        $data = [
            'id' => $utilisateur->id,
            'nom' => $nomComplet,
            'username' => $utilisateur->username,
            'email' => $utilisateur->email,
            'telephone' => $utilisateur->telephone,
            'role' => 'Super Administrateur',
            'role_code' => 'SUPER_ADMIN',
            'role_color' => 'danger',
            'role_icon' => 'shield',
            'etablissement' => 'Plateforme',
            'actif' => $utilisateur->actif,
            'date_creation' => $utilisateur->date_creation ? $utilisateur->date_creation->format('d/m/Y H:i') : 'N/A',
            'derniere_connexion' => $utilisateur->derniere_connexion ? $utilisateur->derniere_connexion->format('d/m/Y H:i') : 'Jamais',
            'photo' => $utilisateur->photo_utilisateur ?? '',
            'initiales' => $initiales,
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Met à jour un super administrateur (AJAX)
     */
    public function update(Request $request, $id)
    {
        $superAdminRole = Role::where('code_role', 'SUPER_ADMIN')->first();
        
        $utilisateur = Utilisateur::with('personne')
            ->where('role_id', $superAdminRole?->id)
            ->findOrFail($id);
        
        $request->validate([
            'nom_complet' => 'required|string|max:200',
            'email' => 'required|email|unique:utilisateurs,email,' . $id,
            'telephone' => 'required|string|max:20',
            'username' => 'required|string|unique:utilisateurs,username,' . $id,
        ]);

        DB::transaction(function () use ($request, $utilisateur) {
            if ($utilisateur->personne) {
                $utilisateur->personne->update([
                    'nom_complet' => $request->nom_complet,
                    'etablissement_id' => null,
                ]);
            }

            $utilisateur->update([
                'username' => $request->username,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'actif' => $request->has('actif') ? 1 : 0,
            ]);
            
            Log::info('✅ Super admin mis à jour', [
                'user_id' => $utilisateur->id,
                'username' => $utilisateur->username,
                'updated_by' => Auth::id()
            ]);
        });

        // Recharger les données pour la vue
        $superAdmins = Utilisateur::with(['personne', 'role'])
            ->where('role_id', $superAdminRole->id)
            ->whereNull('deleted_at')
            ->latest()
            ->paginate(15);
        
        $html = view('components.super-admin.utilisateurs.partials.super-admins-table', [
            'superAdmins' => $superAdmins
        ])->render();

        return response()->json([
            'success' => true,
            'message' => 'Super administrateur mis à jour avec succès',
            'html' => $html
        ]);
    }

    /**
     * Met à jour le mot de passe d'un super administrateur (AJAX)
     */
    public function updatePassword(Request $request, $id)
    {
        $superAdminRole = Role::where('code_role', 'SUPER_ADMIN')->first();
        
        $utilisateur = Utilisateur::where('role_id', $superAdminRole?->id)
            ->findOrFail($id);
        
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $utilisateur->update([
            'password_hash' => Hash::make($request->password),
        ]);
        
        Log::info('🔑 Mot de passe mis à jour', [
            'user_id' => $utilisateur->id,
            'username' => $utilisateur->username,
            'updated_by' => Auth::id()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mot de passe mis à jour avec succès'
        ]);
    }

/**
 * Met à jour le profil de l'utilisateur connecté
 */
public function updateProfile(Request $request)
{
    $userId = Auth::id();
    
    /** @var \App\Models\Utilisateur $user */
    $user = Utilisateur::with('personne')->findOrFail($userId);
    
    // ✅ Validation - Ajout du nom_complet
    $request->validate([
        'nom_complet' => 'required|string|max:200',
        'username' => 'required|string|unique:utilisateurs,username,' . $user->id,
        'email' => 'required|email|unique:utilisateurs,email,' . $user->id,
        'telephone' => 'required|string|max:20',
        'current_password' => 'nullable|required_with:password|string',
        'password' => 'nullable|string|min:6|confirmed',
        'photo_utilisateur' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    DB::transaction(function () use ($request, $user) {
        // Vérification du mot de passe actuel si changement
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password_hash)) {
                throw new \Exception('Le mot de passe actuel est incorrect.');
            }
        }
        
        // ==========================================
        // MISE À JOUR DE LA PHOTO (si fournie)
        // ==========================================
        if ($request->hasFile('photo_utilisateur')) {
            // Supprimer l'ancienne photo si elle existe
            if ($user->photo_utilisateur && Storage::disk('public')->exists($user->photo_utilisateur)) {
                Storage::disk('public')->delete($user->photo_utilisateur);
            }
            
            $photo = $request->file('photo_utilisateur');
            $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
            $path = $photo->storeAs('utilisateurs/photos/' . date('Y/m'), $filename, 'public');
            $user->photo_utilisateur = $path;
            $user->save(); // Sauvegarde immédiate de la photo
        }

        // ==========================================
        // MISE À JOUR DE LA TABLE `personnes`
        // ==========================================
        // ✅ Le nom complet est stocké dans la table `personnes`
        if ($user->personne) {
            $user->personne->update([
                'nom_complet' => $request->nom_complet,
                // ✅ Le type 'administratif' reste inchangé pour les super admins
                // ✅ etablissement_id = NULL pour SUPER ADMIN
                // ✅ plateforme_id = 1 reste inchangé
            ]);
        } else {
            // ✅ Sécurité : Si la personne n'existe pas (cas anormal), on la crée
            $personne = Personne::create([
                'type' => 'administratif',
                'nom_complet' => $request->nom_complet,
                'etablissement_id' => null,
                'plateforme_id' => 1,
            ]);
            $user->personne_id = $personne->id;
            $user->save();
        }

        // ==========================================
        // MISE À JOUR DE LA TABLE `utilisateurs`
        // ==========================================
        $updateData = [
            'username' => $request->username,
            'email' => $request->email,
            'telephone' => $request->telephone,
        ];
        
        if ($request->filled('password')) {
            $updateData['password_hash'] = Hash::make($request->password);
        }
        
        $user->update($updateData);
        
        Log::info('✅ Profil Super Admin mis à jour', [
            'user_id' => $user->id,
            'username' => $user->username,
            'nom_complet' => $request->nom_complet,
            'email' => $user->email
        ]);
    });

    return redirect()->route('dashboard.super-admin.utilisateurs.profile')
        ->with('success', 'Profil mis à jour avec succès');
}

    /**
     * Active un super administrateur (AJAX)
     */
    public function activer($id)
    {
        $superAdminRole = Role::where('code_role', 'SUPER_ADMIN')->first();
        
        $utilisateur = Utilisateur::where('role_id', $superAdminRole?->id)
            ->findOrFail($id);
        
        if ($utilisateur->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez pas modifier votre propre compte'
            ], 403);
        }
        
        $utilisateur->update(['actif' => 1]);
        
        Log::info('✅ Super admin activé', [
            'user_id' => $utilisateur->id,
            'username' => $utilisateur->username,
            'activated_by' => Auth::id()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Super administrateur activé avec succès'
        ]);
    }

    /**
     * Désactive un super administrateur (AJAX)
     */
    public function desactiver($id)
    {
        $superAdminRole = Role::where('code_role', 'SUPER_ADMIN')->first();
        
        $utilisateur = Utilisateur::where('role_id', $superAdminRole?->id)
            ->findOrFail($id);
        
        if ($utilisateur->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez pas modifier votre propre compte'
            ], 403);
        }
        
        $utilisateur->update(['actif' => 0]);
        
        Log::info('⏸️ Super admin désactivé', [
            'user_id' => $utilisateur->id,
            'username' => $utilisateur->username,
            'deactivated_by' => Auth::id()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Super administrateur désactivé avec succès'
        ]);
    }

    /**
     * Rafraîchir le tableau des super administrateurs (AJAX)
     */
    public function refreshTable(Request $request)
    {
        $superAdminRole = Role::where('code_role', 'SUPER_ADMIN')->first();
        
        $superAdmins = Utilisateur::with(['personne', 'role'])
            ->where('role_id', $superAdminRole?->id)
            ->whereNull('deleted_at')
            ->latest()
            ->paginate(15);
        
        $html = view('components.super-admin.utilisateurs.partials.super-admins-table', [
            'superAdmins' => $superAdmins
        ])->render();

        return response()->json([
            'success' => true,
            'html' => $html
        ]);
    }

/**
 * Obtenir la liste des utilisateurs pour les selects
 * (Uniquement les utilisateurs administratifs de l'établissement connecté)
 */
public function getListe()
{
    $userId = Auth::id();
    $user = Auth::user();
    $etablissementId = null;
    
    if ($user && $user->personne) {
        $etablissementId = $user->personne->etablissement_id;
    }
    
    $utilisateurs = Utilisateur::where('actif', true)
        // ✅ Filtrer par établissement via la personne
        ->when($etablissementId && $user->role->code_role !== 'SUPER_ADMIN', function($q) use ($etablissementId) {
            $q->whereHas('personne', function($p) use ($etablissementId) {
                $p->where('etablissement_id', $etablissementId);
            });
        })
        ->whereHas('role', function($query) {
            $query->whereNotIn('code_role', ['parent', 'eleve', 'enseignant', 'SUPER_ADMIN']);
        })
        ->orderBy('username')
        ->get(['id', 'username', 'email']);
    
    $data = $utilisateurs->map(function($utilisateur) {
        return [
            'id' => $utilisateur->id,
            'username' => $utilisateur->username,
            'nom_complet' => optional($utilisateur->personne)->nom_complet ?? $utilisateur->username,
            'email' => $utilisateur->email
        ];
    });
    
    return response()->json($data);
}

/**
 * Recherche d'utilisateurs avec filtre
 */
public function searchListe(Request $request)
{
    $query = $request->get('q', '');
    $user = Auth::user();
    $etablissementId = null;
    
    if ($user && $user->personne) {
        $etablissementId = $user->personne->etablissement_id;
    }
    
    $utilisateurs = Utilisateur::where('actif', true)
        // ✅ Filtrer par établissement via la personne
        ->when($etablissementId && $user->role->code_role !== 'SUPER_ADMIN', function($q) use ($etablissementId) {
            $q->whereHas('personne', function($p) use ($etablissementId) {
                $p->where('etablissement_id', $etablissementId);
            });
        })
        ->whereHas('role', function($q) {
            $q->whereNotIn('code_role', ['parent', 'eleve', 'enseignant', 'SUPER_ADMIN']);
        })
        ->when($query, function($q) use ($query) {
            $q->where(function($sub) use ($query) {
                $sub->where('username', 'LIKE', "%{$query}%")
                    ->orWhere('email', 'LIKE', "%{$query}%")
                    ->orWhereHas('personne', function($p) use ($query) {
                        $p->where('nom_complet', 'LIKE', "%{$query}%");
                    });
            });
        })
        ->orderBy('username')
        ->limit(20)
        ->get(['id', 'username', 'email']);
    
    $data = $utilisateurs->map(function($utilisateur) {
        return [
            'id' => $utilisateur->id,
            'username' => $utilisateur->username,
            'nom_complet' => optional($utilisateur->personne)->nom_complet ?? $utilisateur->username,
            'email' => $utilisateur->email
        ];
    });
    
    return response()->json($data);
}

}