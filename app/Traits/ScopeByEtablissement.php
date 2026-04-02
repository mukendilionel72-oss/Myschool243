<?php
// app/Traits/ScopeByEtablissement.php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

trait ScopeByEtablissement
{
    /**
     * Boot du trait - Ajoute automatiquement le filtre d'établissement
     */
    protected static function bootScopeByEtablissement()
    {
        static::addGlobalScope('etablissement', function ($builder) {
            Log::info('🔴 [SCOPE] Début', [
                'table' => $builder->getModel()->getTable(),
                'time' => now()->toDateTimeString()
            ]);

            if (!Auth::check()) {
                Log::info('🔴 [SCOPE] Utilisateur non connecté');
                return;
            }
            
            $user = Auth::user();
            
            Log::info('🔴 [SCOPE] Utilisateur', [
                'user_id' => $user->id,
                'username' => $user->username,
                'role_code' => $user->role ? $user->role->code_role : 'Aucun'
            ]);

            if ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
                Log::info('🔴 [SCOPE] SUPER ADMIN - pas de filtre');
                return;
            }

            Log::info('🔴 [SCOPE] Appel de getEtablissementIdForUserStatic');
            
            try {
                $etablissementId = self::getEtablissementIdForUserStatic($user);
                
                Log::info('🔴 [SCOPE] Résultat getEtablissementIdForUserStatic', [
                    'etablissementId' => $etablissementId ?? 'NULL'
                ]);
                
                if (!$etablissementId) {
                    Log::warning('🔴 [SCOPE] Aucun ID établissement trouvé');
                    return;
                }
                
                Log::info('🔴 [SCOPE] Application du filtre avec ID: ' . $etablissementId);
                $builder->deLEtablissement($etablissementId);
                
                Log::info('🔴 [SCOPE] Filtre appliqué avec succès');
                
            } catch (\Exception $e) {
                Log::error('🔴 [SCOPE] EXCEPTION', [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        });
    }

    /**
     * Récupérer l'ID de l'établissement pour l'utilisateur (statique)
     */
    public static function getEtablissementIdForUserStatic($user)
    {
        Log::info('🔵 [getEtablissementId] Début', [
            'user_id' => $user->id,
            'user_class' => get_class($user)
        ]);

        if (!$user) {
            Log::warning('🔵 [getEtablissementId] Utilisateur null');
            return null;
        }

        try {
            if ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
                Log::info('🔵 [getEtablissementId] SUPER ADMIN');
                return null;
            }

            Log::info('🔵 [getEtablissementId] Recherche des relations...');

            // 1. Personnel (admin, direction, etc.) - via personne
            if (method_exists($user, 'personne')) {
                Log::info('🔵 [getEtablissementId] Relation personne existe');
                
                $personne = $user->personne()->withoutGlobalScopes()->first();
                
                if ($personne && $personne->etablissement_id) {
                    Log::info('🔵 [getEtablissementId] Personnel trouvé', [
                        'personne_id' => $personne->id,
                        'etablissement_id' => $personne->etablissement_id
                    ]);
                    return $personne->etablissement_id;
                }
            }

            // 2. Enseignant
            if (method_exists($user, 'enseignant')) {
                Log::info('🔵 [getEtablissementId] Relation enseignant existe');
                
                $enseignant = $user->enseignant()->withoutGlobalScopes()->first();
                
                if ($enseignant && $enseignant->etablissement_id) {
                    Log::info('🔵 [getEtablissementId] Enseignant trouvé', [
                        'enseignant_id' => $enseignant->id,
                        'etablissement_id' => $enseignant->etablissement_id
                    ]);
                    return $enseignant->etablissement_id;
                }
            }

            // 3. Élève
            if (method_exists($user, 'eleve')) {
                Log::info('🔵 [getEtablissementId] Relation eleve existe');
                
                $eleve = $user->eleve()->withoutGlobalScopes()->with(['inscription' => function($q) {
                    $q->withoutGlobalScopes();
                }])->first();
                
                if ($eleve && $eleve->inscription && $eleve->inscription->etablissement_id) {
                    Log::info('🔵 [getEtablissementId] Élève trouvé', [
                        'eleve_id' => $eleve->id,
                        'etablissement_id' => $eleve->inscription->etablissement_id
                    ]);
                    return $eleve->inscription->etablissement_id;
                }
            }

            // 4. Parent
            if (method_exists($user, 'parent')) {
                Log::info('🔵 [getEtablissementId] Relation parent existe');
                
                $parent = $user->parent()->withoutGlobalScopes()->with(['inscription' => function($q) {
                    $q->withoutGlobalScopes();
                }])->first();
                
                if ($parent && $parent->inscription && $parent->inscription->etablissement_id) {
                    Log::info('🔵 [getEtablissementId] Parent trouvé', [
                        'parent_id' => $parent->id,
                        'etablissement_id' => $parent->inscription->etablissement_id
                    ]);
                    return $parent->inscription->etablissement_id;
                }
            }

            Log::warning('🔵 [getEtablissementId] Aucune relation trouvée');
            return null;

        } catch (\Exception $e) {
            Log::error('🔵 [getEtablissementId] EXCEPTION', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return null;
        }
    }

    /**
     * Scope pour filtrer par établissement
     */
    public function scopeDeLEtablissement($query, $etablissementId = null)
    {
        Log::info('🟢 [deLEtablissement] Début', [
            'etablissementId' => $etablissementId ?? 'NULL',
            'table' => $query->getModel()->getTable()
        ]);

        try {
            $etablissementId = $etablissementId ?? session('etablissement_id');
            
            if (!$etablissementId) {
                Log::warning('🟢 [deLEtablissement] Aucun ID');
                return $query;
            }
            
            $model = $query->getModel();
            $table = $model->getTable();

            Log::info('🟢 [deLEtablissement] Application du filtre', [
                'table' => $table,
                'etablissementId' => $etablissementId
            ]);

            // ✅ TRAITEMENT SPÉCIAL POUR LA TABLE DEVISES
            if ($table === 'devises') {
                Log::info('🟢 [deLEtablissement] Filtre devises : globales OU établissement');
                return $query->where(function($q) use ($etablissementId) {
                    $q->where('etablissement_id', $etablissementId)
                      ->orWhereNull('etablissement_id');
                });
            }

            switch ($table) {
                // Tables avec filtre direct
                case 'etablissements':
                    Log::info('🟢 [deLEtablissement] Filtre sur table etablissements');
                    return $query->where('id', $etablissementId);
                
                case 'paiements':
                case 'inscriptions':
                case 'frscolaire':
                case 'enseignants':
                case 'classes':
                case 'matieres':
                case 'annees_scolaires':
                case 'personnes':
                case 'sections':
                case 'options':
                case 'niveaux_scolaires':
                case 'trimestres':
                case 'semestres':
                case 'periodes_scolaires':
                case 'evaluations':
                case 'type_evaluations':
                case 'bulletins':
                case 'communications':
                case 'directions':
                case 'evenements':
                    Log::info('🟢 [deLEtablissement] Filtre direct sur ' . $table);
                    return $query->where($table . '.etablissement_id', $etablissementId);
                
                // Tables avec filtre via inscription
                case 'eleves':
                    Log::info('🟢 [deLEtablissement] Filtre sur table eleves via inscription');
                    return $query->whereHas('inscription', function($q) use ($etablissementId) {
                        $q->withoutGlobalScopes()->where('etablissement_id', $etablissementId);
                    });
                
                case 'parents':
                    Log::info('🟢 [deLEtablissement] Filtre sur table parents via inscription');
                    return $query->whereHas('inscription', function($q) use ($etablissementId) {
                        $q->withoutGlobalScopes()->where('etablissement_id', $etablissementId);
                    });
                
                // Tables avec filtre via matiere
                case 'cours':
                    Log::info('🟢 [deLEtablissement] Filtre sur table cours via matiere');
                    return $query->whereHas('matiere', function($q) use ($etablissementId) {
                        $q->withoutGlobalScopes()->where('etablissement_id', $etablissementId);
                    });
                
                // Tables avec filtre via eleve.inscription
                case 'absences':
                case 'notes':
                    Log::info('🟢 [deLEtablissement] Filtre sur ' . $table . ' via eleve.inscription');
                    return $query->whereHas('eleve.inscription', function($q) use ($etablissementId) {
                        $q->withoutGlobalScopes()->where('etablissement_id', $etablissementId);
                    });
                
                default:
                    // Vérifier si la table a une colonne etablissement_id
                    if ($model->getConnection()->getSchemaBuilder()->hasColumn($table, 'etablissement_id')) {
                        Log::info('🟢 [deLEtablissement] Filtre direct (détection auto) sur ' . $table);
                        return $query->where($table . '.etablissement_id', $etablissementId);
                    }
                    
                    Log::warning('🟢 [deLEtablissement] Table non gérée: ' . $table);
                    return $query;
            }

        } catch (\Exception $e) {
            Log::error('🟢 [deLEtablissement] EXCEPTION', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return $query;
        }
    }

    /**
     * Scope pour filtrer par établissement (alias)
     */
    public function scopeForEtablissement($query, $etablissementId = null)
    {
        return $this->scopeDeLEtablissement($query, $etablissementId);
    }
}