<?php

namespace App\Services;

use App\Models\Role;
use App\Models\Eleve;
use App\Models\Personne;
use App\Models\ParentEleve;
use App\Models\Inscription;
use App\Models\Utilisateur;
use App\Models\Parents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class InscriptionEntityCreator
{
    const ROLE_PARENT = 'PARENT';
    const ROLE_ELEVE = 'ELEVE';
    const ROLE_ENSEIGNANT = 'ENSEIGNANT';
    const ROLE_ADMIN = 'ADMIN';

    protected $permissionService;

    public function __construct(ElevePermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    public function createFromInscription(Inscription $inscription): array
    {
        Log::info('🚀 Traitement inscription', ['id' => $inscription->id]);

        if ($inscription->eleve()->exists()) {
            return [
                'already_processed' => true,
                'inscription' => $inscription,
                'eleve' => $inscription->eleve,
            ];
        }

        DB::beginTransaction();
        
        try {
            // Étape 1: Créer la personne du parent
            $parentPersonne = $this->createParentPersonne($inscription);
            
            // Étape 2: Créer l'entité parent
            $parent = $this->createParent($inscription, $parentPersonne);
            
            // Étape 3: Créer la personne de l'élève
            $elevePersonne = $this->createElevePersonne($inscription);
            
            // Étape 4: Créer l'élève
            $eleve = $this->createEleve($inscription, $elevePersonne);
            
            // Étape 5: Créer la relation parent-élève
            $this->createParentEleveRelation($parent, $eleve, $inscription);
            
            // Étape 6: Créer l'utilisateur parent
            $parentUser = $this->createParentUser($parent, $parentPersonne, $inscription);
            
            // Étape 7: Créer l'utilisateur élève
            $eleveUser = $this->createEleveUser($eleve, $elevePersonne, $inscription);
            
            // ✅ Attribution automatique des permissions
            $this->permissionService->assignPermissionsToEleve($eleveUser);
            $this->permissionService->assignPermissionsToParent($parentUser);
            
            // Étape 8: Mettre à jour le statut de l'inscription
            $this->updateInscriptionStatus($inscription);

            DB::commit();

            Log::info('✅ Inscription traitée avec permissions', [
                'id' => $inscription->id,
                'eleve' => $eleveUser->username,
                'parent' => $parentUser->username,
                'eleve_permissions' => $eleveUser->permissions()->count(),
                'parent_permissions' => $parentUser->permissions()->count()
            ]);

            return [
                'success' => true,
                'inscription' => $inscription,
                'parent_personne' => $parentPersonne,
                'parent' => $parent,
                'eleve_personne' => $elevePersonne,
                'eleve' => $eleve,
                'parent_user' => $parentUser,
                'eleve_user' => $eleveUser,
                'credentials' => [
                    'eleve' => [
                        'username' => $eleveUser->username,
                        'email' => $eleveUser->email,
                        'password' => '00000',
                        'role' => $eleveUser->role->code_role ?? self::ROLE_ELEVE,
                    ],
                    'parent' => [
                        'username' => $parentUser->username,
                        'email' => $parentUser->email,
                        'password' => 'parent' . $parent->id . 'temp123',
                        'role' => $parentUser->role->code_role ?? self::ROLE_PARENT,
                    ]
                ]
            ];

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('❌ Erreur traitement', [
                'id' => $inscription->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function createFromInscriptionsBatch(array $inscriptions): array
    {
        $results = ['success' => [], 'failed' => [], 'already_processed' => []];

        foreach ($inscriptions as $inscription) {
            try {
                $result = $this->createFromInscription($inscription);
                
                if (isset($result['already_processed'])) {
                    $results['already_processed'][] = [
                        'inscription_id' => $inscription->id,
                        'eleve_id' => $result['eleve']->id ?? null
                    ];
                } else {
                    $results['success'][] = [
                        'inscription_id' => $inscription->id,
                        'eleve_id' => $result['eleve']->id,
                        'username' => $result['eleve_user']->username,
                        'role' => $result['eleve_user']->role->code_role ?? self::ROLE_ELEVE,
                    ];
                }
                
            } catch (Exception $e) {
                $results['failed'][] = [
                    'inscription_id' => $inscription->id,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }

    private function createParentPersonne(Inscription $inscription): Personne
    {
        return Personne::create([
            'type' => 'parent',
            'nom_complet' => $inscription->nom_complet_parent,
            'etablissement_id' => $inscription->etablissement_id,
            'photo_url' => $inscription->parent_photo_path ?? null,
        ]);
    }

    private function createParent(Inscription $inscription, Personne $personne): Parents
    {
        return Parents::create([
            'inscription_id' => $inscription->id,
            'personne_id' => $personne->id,
        ]);
    }

    private function createElevePersonne(Inscription $inscription): Personne
    {
        return Personne::create([
            'type' => 'eleve',
            'nom_complet' => $inscription->nom_complet_eleve,
            'etablissement_id' => $inscription->etablissement_id,
            'photo_url' => $inscription->photo_path_eleve,
        ]);
    }

    private function createEleve(Inscription $inscription, Personne $personne): Eleve
    {
        $matricule = $this->generateMatricule($inscription);

        return Eleve::create([
            'inscription_id' => $inscription->id,
            'personne_id' => $personne->id,
            'matricule' => $matricule,
            'date_entree' => now(),
            'date_inscription' => now(),
            'classe_actuelle_id' => $inscription->classe_sollicitee_id,
            'regime' => 'externe',
            'statut' => 'actif',
            'groupe_sanguin' => $inscription->groupe_sanguin ?? null,
            'allergies' => $inscription->informations_sante ?? null,
            'nom_urgence' => $inscription->nom_complet_parent,
            'tel_urgence' => $inscription->telephone_parent,
        ]);
    }

    private function generateMatricule(Inscription $inscription): string
    {
        $year = date('Y');
        $etabId = $inscription->etablissement_id;
        $inscId = str_pad($inscription->id, 4, '0', STR_PAD_LEFT);
        return "ELE-{$etabId}-{$year}-{$inscId}";
    }

    private function createParentEleveRelation(Parents $parent, Eleve $eleve, Inscription $inscription): void
    {
        ParentEleve::create([
            'parent_id' => $parent->id,
            'eleve_id' => $eleve->id,
            'lien_parental' => $inscription->lien_legal,
            'responsable_legal' => true,
            'autorise_recuperer' => true,
        ]);
    }

    private function createParentUser(Parents $parent, Personne $personne, Inscription $inscription): Utilisateur
    {
        $role = $this->getOrCreateRole(self::ROLE_PARENT, $inscription->etablissement_id);

        return Utilisateur::create([
            'parent_id' => $parent->id,
            'personne_id' => $personne->id,
            'username' => 'parent.' . $parent->id,
            'password_hash' => Hash::make('parent' . $parent->id . 'temp123'),
            'email' => $inscription->email_parent,
            'telephone' => $inscription->telephone_parent,
            'role_id' => $role->id,
            'actif' => true,
        ]);
    }

    private function createEleveUser(Eleve $eleve, Personne $personne, Inscription $inscription): Utilisateur
    {
        $role = $this->getOrCreateRole(self::ROLE_ELEVE, $inscription->etablissement_id);

        return Utilisateur::create([
            'eleve_id' => $eleve->id,
            'personne_id' => $personne->id,
            'username' => $this->generateUsername($inscription->nom_complet_eleve, $eleve->id),
            'password_hash' => Hash::make('00000'),
            'email' => $this->generateEmail($inscription->nom_complet_eleve),
            'telephone' => $inscription->telephone_parent,
            'role_id' => $role->id,
            'actif' => true,
        ]);
    }

 private function getOrCreateRole(string $codeRole, int $etablissementId): Role
{
    Log::info("🔍 Recherche rôle {$codeRole} pour établissement {$etablissementId}");
    
    // ✅ 1. Chercher le rôle EXISTANT (incluant soft deleted)
    $role = Role::where('code_role', $codeRole)
        ->where('etablissement_id', $etablissementId)
        ->withTrashed()
        ->first();

    // ✅ 2. Si trouvé, on le retourne (et on le restaure si nécessaire)
    if ($role) {
        if ($role->trashed()) {
            $role->restore();
            Log::info("✅ Rôle restauré", ['id' => $role->id, 'code' => $role->code_role]);
        } else {
            Log::info("✅ Rôle existant trouvé", ['id' => $role->id, 'code' => $role->code_role]);
        }
        return $role;
    }

    // ✅ 3. Seulement si vraiment aucun rôle n'existe, on le crée
    Log::info("⚠️ Rôle non trouvé, création...");

    $nomRole = match($codeRole) {
        self::ROLE_PARENT => 'Parent',
        self::ROLE_ELEVE => 'Élève',
        self::ROLE_ENSEIGNANT => 'Enseignant',
        self::ROLE_ADMIN => 'Administrateur',
        default => $codeRole,
    };

    $description = match($codeRole) {
        self::ROLE_PARENT => 'Rôle pour les parents',
        self::ROLE_ELEVE => 'Rôle pour les élèves',
        self::ROLE_ENSEIGNANT => 'Rôle pour les enseignants',
        self::ROLE_ADMIN => 'Rôle administrateur',
        default => "Rôle {$codeRole}",
    };

    $niveau = match($codeRole) {
        self::ROLE_ELEVE => 20,
        self::ROLE_PARENT => 30,
        self::ROLE_ENSEIGNANT => 50,
        self::ROLE_ADMIN => 90,
        default => 10,
    };

    try {
        $role = Role::create([
            'code_role' => $codeRole,
            'name' => $nomRole,
            'nom_role' => $nomRole,
            'description' => $description,
            'niveau_hierarchique' => $niveau,
            'etablissement_id' => $etablissementId,
            'guard_name' => 'web',
            'actif' => true,
        ]);

        Log::info("✅ Rôle créé", ['id' => $role->id]);
        return $role;
        
    } catch (\Exception $e) {
        // ✅ 4. Au cas où, on vérifie une dernière fois
        Log::error("❌ Erreur création, vérification finale...", ['code' => $codeRole]);
        
        $role = Role::where('code_role', $codeRole)
            ->where('etablissement_id', $etablissementId)
            ->first();
        
        if ($role) {
            Log::info("✅ Rôle récupéré après erreur", ['id' => $role->id]);
            return $role;
        }
        
        throw $e;
    }
}

    private function generateUsername($nomComplet, $eleveId = null): string
    {
        if (empty($nomComplet)) return 'eleve' . ($eleveId ?? '');
        
        $nomNettoye = Str::ascii($nomComplet);
        $nomNettoye = str_replace(' ', '', $nomNettoye);
        $nomNettoye = preg_replace('/[^a-zA-Z0-9]/', '', $nomNettoye);
        $nomNettoye = strtolower($nomNettoye);
        
        $random = rand(100, 999);
        $baseUsername = $nomNettoye . $random;
        
        if (strlen($baseUsername) > 45) {
            $baseUsername = substr($baseUsername, 0, 45);
        }
        
        $username = $baseUsername;
        $counter = 1;
        
        while (Utilisateur::where('username', $username)->exists()) {
            $username = $nomNettoye . rand(100, 999);
            $counter++;
            if ($counter > 100) {
                $username = $nomNettoye . time();
                break;
            }
        }
        
        return $username;
    }

    private function generateEmail($nomComplet): string
    {
        if (empty($nomComplet)) return 'eleve' . rand(100, 999) . '@gmail.com';
        
        $nomNettoye = Str::ascii($nomComplet);
        $nomNettoye = str_replace(' ', '', $nomNettoye);
        $nomNettoye = preg_replace('/[^a-zA-Z0-9]/', '', $nomNettoye);
        $nomNettoye = strtolower($nomNettoye);
        
        if (empty($nomNettoye)) return 'eleve' . rand(100, 999) . '@gmail.com';
        
        $nomNettoye = substr($nomNettoye, 0, 30);
        $email = $nomNettoye . rand(100, 999) . '@gmail.com';
        $counter = 1;
        
        while (Utilisateur::where('email', $email)->exists()) {
            $email = $nomNettoye . rand(100, 999) . $counter . '@gmail.com';
            $counter++;
            if ($counter > 100) {
                $email = $nomNettoye . time() . '@gmail.com';
                break;
            }
        }
        
        return $email;
    }

    private function updateInscriptionStatus(Inscription $inscription): void
    {
        $inscription->update([
            'statut_inscription' => 'inscription_validee',
            'date_changement_statut' => now(),
        ]);
    }

    public function canProcess(Inscription $inscription): bool
    {
        if ($inscription->eleve()->exists()) return false;

        $required = [
            'nom_complet_eleve', 'nom_complet_parent', 'telephone_parent',
            'classe_sollicitee_id', 'etablissement_id', 'annee_scolaire_id'
        ];

        foreach ($required as $field) {
            if (empty($inscription->$field)) return false;
        }

        return true;
    }
}