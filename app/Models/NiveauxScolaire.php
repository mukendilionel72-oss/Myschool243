<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NiveauxScolaire extends Model
{
    use ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'niveaux_scolaires';

    /**
     * Indique si le modèle doit être timestampé.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'nom',
        'ordre',
        'categorie',
        'etablissement_id'
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'ordre' => 'integer',
        'etablissement_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    /**
     * Catégories de niveaux scolaires
     */
    const CATEGORIE_MATERNELLE = 'Maternelle';
    const CATEGORIE_PRIMAIRE = 'Primaire';
    const CATEGORIE_SECONDAIRE = 'Secondaire';
    const CATEGORIE_SUPERIEUR = 'Superieur';

    const CATEGORIES = [
        self::CATEGORIE_MATERNELLE => 'Maternelle',
        self::CATEGORIE_PRIMAIRE => 'Primaire',
        self::CATEGORIE_SECONDAIRE => 'Secondaire',
        self::CATEGORIE_SUPERIEUR => 'Supérieur',
    ];

    /**
     * Codes standards du système éducatif RDC
     */
    const CODE_1P = '1P';   // 1ère Primaire
    const CODE_2P = '2P';   // 2ème Primaire
    const CODE_3P = '3P';   // 3ème Primaire
    const CODE_4P = '4P';   // 4ème Primaire
    const CODE_5P = '5P';   // 5ème Primaire
    const CODE_6P = '6P';   // 6ème Primaire
    const CODE_1H = '1H';   // 1ère Humanités
    const CODE_2H = '2H';   // 2ème Humanités
    const CODE_3H = '3H';   // 3ème Humanités
    const CODE_4H = '4H';   // 4ème Humanités
    const CODE_5H = '5H';   // 5ème Humanités
    const CODE_6H = '6H';   // 6ème Humanités

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec l'établissement
     */
    public function etablissement(): BelongsTo
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    /**
     * Relation avec les classes de ce niveau
     */
    public function classes(): HasMany
    {
        return $this->hasMany(Classe::class, 'niveau_id');
    }

    /**
     * Relation avec les matières de ce niveau
     */
    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class, 'niveau_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour filtrer par catégorie
     */
    public function scopeDeCategorie($query, $categorie)
    {
        return $query->where('categorie', $categorie);
    }

    /**
     * Scope pour les niveaux maternelle
     */
    public function scopeMaternelle($query)
    {
        return $query->where('categorie', self::CATEGORIE_MATERNELLE);
    }

    /**
     * Scope pour les niveaux primaire
     */
    public function scopePrimaire($query)
    {
        return $query->where('categorie', self::CATEGORIE_PRIMAIRE);
    }

    /**
     * Scope pour les niveaux secondaire
     */
    public function scopeSecondaire($query)
    {
        return $query->where('categorie', self::CATEGORIE_SECONDAIRE);
    }

    /**
     * Scope pour les niveaux supérieur
     */
    public function scopeSuperieur($query)
    {
        return $query->where('categorie', self::CATEGORIE_SUPERIEUR);
    }

    /**
     * Scope pour filtrer par établissement
     */
    public function scopePourEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour filtrer par code
     */
    public function scopeAvecCode($query, $code)
    {
        return $query->where('code', 'like', "%{$code}%");
    }

    /**
     * Scope pour filtrer par nom
     */
    public function scopeAvecNom($query, $nom)
    {
        return $query->where('nom', 'like', "%{$nom}%");
    }

    /**
     * Scope pour filtrer par établissement (alias)
     */
    public function scopeDeLEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour trier par ordre d'affichage
     */
    public function scopeOrdonnes($query)
    {
        return $query->orderBy('ordre')->orderBy('nom');
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le libellé complet (code + nom)
     */
    public function getLibelleCompletAttribute(): string
    {
        return $this->code . ' - ' . $this->nom;
    }

    /**
     * Obtenir le libellé de la catégorie
     */
    public function getCategorieLibelleAttribute(): string
    {
        return self::CATEGORIES[$this->categorie] ?? $this->categorie;
    }

    /**
     * Obtenir la couleur du badge pour la catégorie
     */
    public function getCategorieColorAttribute(): string
    {
        return match($this->categorie) {
            self::CATEGORIE_MATERNELLE => 'info',
            self::CATEGORIE_PRIMAIRE => 'success',
            self::CATEGORIE_SECONDAIRE => 'primary',
            self::CATEGORIE_SUPERIEUR => 'warning',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône de la catégorie
     */
    public function getCategorieIconAttribute(): string
    {
        return match($this->categorie) {
            self::CATEGORIE_MATERNELLE => 'feather-baby',
            self::CATEGORIE_PRIMAIRE => 'feather-book',
            self::CATEGORIE_SECONDAIRE => 'feather-book-open',
            self::CATEGORIE_SUPERIEUR => 'feather-award',
            default => 'feather-layers',
        };
    }

    /**
     * Obtenir le nombre de classes de ce niveau
     */
    public function getNombreClassesAttribute(): int
    {
        return $this->classes()->count();
    }

    /**
     * Obtenir le nombre d'élèves dans ce niveau
     */
    public function getNombreElevesAttribute(): int
    {
        return Eleve::whereHas('classe_actuelle', function($q) {
            $q->where('niveau_id', $this->id);
        })->count();
    }

    /**
     * Obtenir le nombre de matières de ce niveau
     */
    public function getNombreMatieresAttribute(): int
    {
        return $this->matieres()->count();
    }

    /**
     * Vérifier si le niveau a des classes actives
     */
    public function getAClassesActivesAttribute(): bool
    {
        return $this->classes()->where('active', true)->exists();
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Obtenir les statistiques du niveau
     */
    public function getStatistiques(): array
    {
        return [
            'classes' => $this->nombre_classes,
            'eleves' => $this->nombre_eleves,
            'matieres' => $this->nombre_matieres,
            'classes_actives' => $this->classes()->where('active', true)->count(),
            'classes_inactives' => $this->classes()->where('active', false)->count(),
        ];
    }

    /**
     * Obtenir tous les niveaux pour un select
     */
    public static function getForSelect(?int $etablissementId = null): array
    {
        $query = self::ordonnes();
        
        if ($etablissementId) {
            $query->pourEtablissement($etablissementId);
        }
        
        return $query->get()->pluck('libelle_complet', 'id')->toArray();
    }

    /**
     * Obtenir les niveaux groupés par catégorie
     */
    public static function getGroupesParCategorie(?int $etablissementId = null): array
    {
        $query = self::ordonnes();
        
        if ($etablissementId) {
            $query->pourEtablissement($etablissementId);
        }
        
        $niveaux = $query->get();
        
        $resultat = [];
        foreach ($niveaux as $niveau) {
            if (!isset($resultat[$niveau->categorie])) {
                $resultat[$niveau->categorie] = [
                    'libelle' => $niveau->categorie_libelle,
                    'color' => $niveau->categorie_color,
                    'niveaux' => []
                ];
            }
            $resultat[$niveau->categorie]['niveaux'][$niveau->id] = $niveau->libelle_complet;
        }
        
        return $resultat;
    }

    /**
     * Créer les niveaux par défaut pour un établissement
     */
    public static function createDefaultNiveaux(int $etablissementId): array
    {
        $defaultNiveaux = [
            // Primaire
            ['code' => '1P', 'nom' => '1ère Primaire', 'ordre' => 10, 'categorie' => self::CATEGORIE_PRIMAIRE],
            ['code' => '2P', 'nom' => '2ème Primaire', 'ordre' => 20, 'categorie' => self::CATEGORIE_PRIMAIRE],
            ['code' => '3P', 'nom' => '3ème Primaire', 'ordre' => 30, 'categorie' => self::CATEGORIE_PRIMAIRE],
            ['code' => '4P', 'nom' => '4ème Primaire', 'ordre' => 40, 'categorie' => self::CATEGORIE_PRIMAIRE],
            ['code' => '5P', 'nom' => '5ème Primaire', 'ordre' => 50, 'categorie' => self::CATEGORIE_PRIMAIRE],
            ['code' => '6P', 'nom' => '6ème Primaire', 'ordre' => 60, 'categorie' => self::CATEGORIE_PRIMAIRE],
            
            // Secondaire (Humanités)
            ['code' => '1H', 'nom' => '1ère Humanités', 'ordre' => 70, 'categorie' => self::CATEGORIE_SECONDAIRE],
            ['code' => '2H', 'nom' => '2ème Humanités', 'ordre' => 80, 'categorie' => self::CATEGORIE_SECONDAIRE],
            ['code' => '3H', 'nom' => '3ème Humanités', 'ordre' => 90, 'categorie' => self::CATEGORIE_SECONDAIRE],
            ['code' => '4H', 'nom' => '4ème Humanités', 'ordre' => 100, 'categorie' => self::CATEGORIE_SECONDAIRE],
            ['code' => '5H', 'nom' => '5ème Humanités', 'ordre' => 110, 'categorie' => self::CATEGORIE_SECONDAIRE],
            ['code' => '6H', 'nom' => '6ème Humanités', 'ordre' => 120, 'categorie' => self::CATEGORIE_SECONDAIRE],
        ];

        $created = [];
        foreach ($defaultNiveaux as $niveauData) {
            $niveauData['etablissement_id'] = $etablissementId;
            
            $created[] = self::firstOrCreate(
                [
                    'code' => $niveauData['code'],
                    'etablissement_id' => $etablissementId,
                ],
                $niveauData
            );
        }

        return $created;
    }

    // ============================================
    // BOOT & ÉVÉNEMENTS
    // ============================================

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        // Ajouter automatiquement l'établissement de l'utilisateur connecté
        static::creating(function ($niveau) {
            /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth();
            
            if (empty($niveau->etablissement_id) && $auth->check()) {
                /** @var \App\Models\Utilisateur $user */
                $user = $auth->user();
                
                $isSuperAdmin = false;
                if (method_exists($user, 'estSuperAdmin')) {
                    $isSuperAdmin = $user->estSuperAdmin();
                } elseif ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
                    $isSuperAdmin = true;
                }
                
                if (!$isSuperAdmin) {
                    if (method_exists($user, 'personne') && $user->personne && $user->personne->etablissement_id) {
                        $niveau->etablissement_id = $user->personne->etablissement_id;
                    } elseif ($user->enseignant_id) {
                        if (method_exists($user, 'enseignant') && $user->enseignant) {
                            $niveau->etablissement_id = $user->enseignant->etablissement_id;
                        }
                    }
                }
            }
        });

        // Valider avant création
        static::creating(function ($niveau) {
            // Vérifier l'unicité du code par établissement
            if (self::where('code', $niveau->code)
                    ->where('etablissement_id', $niveau->etablissement_id)
                    ->exists()) {
                throw new \Exception("Le code niveau '{$niveau->code}' existe déjà pour cet établissement.");
            }
        });

        // Valider avant mise à jour
        static::updating(function ($niveau) {
            // Vérifier l'unicité du code par établissement (sauf pour lui-même)
            if (self::where('code', $niveau->code)
                    ->where('etablissement_id', $niveau->etablissement_id)
                    ->where('id', '!=', $niveau->id)
                    ->exists()) {
                throw new \Exception("Le code niveau '{$niveau->code}' existe déjà pour cet établissement.");
            }
        });

        // Vérifier avant suppression
        static::deleting(function ($niveau) {
            if ($niveau->classes()->exists()) {
                throw new \Exception("Impossible de supprimer ce niveau car il contient des classes.");
            }
        });
    }
}