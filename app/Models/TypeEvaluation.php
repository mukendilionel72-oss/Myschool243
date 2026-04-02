<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TypeEvaluation extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'type_evaluations';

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
        'etablissement_id', // 👈 NOUVEAU CHAMP
        'code',
        'nom',
        'description',
        'valeur_sur_defaut',
        'coefficient_defaut',
        'est_tj',
        'est_examen',
        'est_epreuve_nationale',
        'ordre_affichage',
        'active',
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'valeur_sur_defaut' => 'decimal:2',
        'coefficient_defaut' => 'decimal:2',
        'est_tj' => 'boolean',
        'est_examen' => 'boolean',
        'est_epreuve_nationale' => 'boolean',
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // CONSTANTES - ADAPTÉES AU SYSTÈME RDC
    // ============================================
    
    // Codes des types d'évaluation standards en RDC
    const CODE_TJ = 'TJ';                // Travail Journalier
    const CODE_EXAM_S1 = 'EXAM_S1';      // Examen Semestre 1
    const CODE_EXAM_S2 = 'EXAM_S2';      // Examen Semestre 2
    const CODE_ENAFEP = 'ENAFEP';        // Examen National de Fin d'Etudes Primaires
    const CODE_TENASOSP = 'TENASOSP';    // Test National de Sélection et d'Orientation
    const CODE_EXETAT = 'EXETAT';        // Examen d'Etat
    const CODE_INTERRO = 'INTERRO';      // Interrogation
    const CODE_RATTRAPAGE = 'RATTRAPAGE';
    const CODE_COMPOSITION = 'COMPOSITION';
    const CODE_DEVOIR = 'DEVOIR';
    const CODE_TP = 'TP';                // Travaux Pratiques

    // Valeurs maximales par défaut selon le système RDC
    const MAX_TJ_DEFAULT = 10.00;                // Travaux Journaliers souvent sur 10
    const MAX_EXAM_DEFAULT = 20.00;              // Examens sur 20 en période
    const MAX_ENAFEP_DEFAULT = 100.00;           // ENAFEP sur 100
    const MAX_TENASOSP_DEFAULT = 100.00;         // TENASOSP sur 100
    const MAX_EXETAT_DEFAULT = 100.00;           // EXETAT sur 100
    const MAX_INTERRO_DEFAULT = 5.00;
    const MAX_COMPOSITION_DEFAULT = 20.00;
    const MAX_DEVOIR_DEFAULT = 10.00;
    const MAX_TP_DEFAULT = 10.00;
    const MAX_RATTRAPAGE_DEFAULT = 20.00;

    // Coefficients par défaut
    const COEFF_TJ_DEFAULT = 1.00;
    const COEFF_EXAM_DEFAULT = 2.00;
    const COEFF_ENAFEP_DEFAULT = 3.00;           // Coefficient plus élevé pour ENAFEP
    const COEFF_TENASOSP_DEFAULT = 2.00;
    const COEFF_EXETAT_DEFAULT = 4.00;           // Coefficient très élevé pour EXETAT
    const COEFF_INTERRO_DEFAULT = 0.50;
    const COEFF_COMPOSITION_DEFAULT = 1.00;
    const COEFF_DEVOIR_DEFAULT = 1.00;
    const COEFF_TP_DEFAULT = 1.00;
    const COEFF_RATTRAPAGE_DEFAULT = 1.00;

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
     * Relation avec les évaluations
     */
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'type_evaluation_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les types d'évaluation actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope pour les types d'évaluation inactifs
     */
    public function scopeInactifs($query)
    {
        return $query->where('active', false);
    }

    /**
     * Scope pour les Travaux Journaliers (TJ)
     */
    public function scopeTj($query)
    {
        return $query->where('est_tj', true);
    }

    /**
     * Scope pour les examens
     */
    public function scopeExamens($query)
    {
        return $query->where('est_examen', true);
    }

    /**
     * Scope pour les épreuves nationales (ENAFEP, TENASOSP, EXETAT)
     */
    public function scopeEpreuvesNationales($query)
    {
        return $query->where('est_epreuve_nationale', true);
    }

    /**
     * Scope pour les types d'interrogation
     */
    public function scopeInterros($query)
    {
        return $query->where('code', self::CODE_INTERRO);
    }

    /**
     * Scope pour les types de rattrapage
     */
    public function scopeRattrapages($query)
    {
        return $query->where('code', self::CODE_RATTRAPAGE);
    }

    /**
     * Scope pour les travaux pratiques
     */
    public function scopeTravauxPratiques($query)
    {
        return $query->where('code', self::CODE_TP);
    }

    /**
     * Scope pour trier par ordre d'affichage
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('ordre_affichage', 'asc');
    }

    /**
     * Scope pour filtrer par établissement (manuel si nécessaire)
     */
    public function scopeDeLEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le libellé complet
     */
    public function getLibelleCompletAttribute(): string
    {
        return $this->nom . ' (' . $this->code . ')';
    }

    /**
     * Obtenir la catégorie
     */
    public function getCategorieAttribute(): string
    {
        if ($this->est_epreuve_nationale) {
            return 'Épreuve Nationale';
        }
        if ($this->est_examen) {
            return 'Examen';
        }
        if ($this->est_tj) {
            return 'Travail Journalier';
        }
        return match($this->code) {
            self::CODE_INTERRO => 'Interrogation',
            self::CODE_RATTRAPAGE => 'Rattrapage',
            self::CODE_COMPOSITION => 'Composition',
            self::CODE_DEVOIR => 'Devoir',
            self::CODE_TP => 'Travaux Pratiques',
            default => 'Autre',
        };
    }

    /**
     * Obtenir la couleur associée
     */
    public function getCouleurAttribute(): string
    {
        if ($this->est_epreuve_nationale) {
            return 'danger';
        }
        if ($this->est_examen) {
            return 'success';
        }
        if ($this->est_tj) {
            return 'info';
        }
        return match($this->code) {
            self::CODE_INTERRO => 'warning',
            self::CODE_RATTRAPAGE => 'warning',
            self::CODE_COMPOSITION => 'primary',
            self::CODE_DEVOIR => 'secondary',
            self::CODE_TP => 'dark',
            default => 'light',
        };
    }

    /**
     * Obtenir l'icône associée
     */
    public function getIconeAttribute(): string
    {
        if ($this->est_epreuve_nationale) {
            return 'feather-award';
        }
        if ($this->est_examen) {
            return 'feather-award';
        }
        if ($this->est_tj) {
            return 'feather-clock';
        }
        return match($this->code) {
            self::CODE_INTERRO => 'feather-help-circle',
            self::CODE_RATTRAPAGE => 'feather-refresh-cw',
            self::CODE_COMPOSITION => 'feather-edit-3',
            self::CODE_DEVOIR => 'feather-file-text',
            self::CODE_TP => 'feather-cpu',
            default => 'feather-check-circle',
        };
    }

    /**
     * Vérifier si c'est un type d'évaluation standard
     */
    public function getEstStandardAttribute(): bool
    {
        return in_array($this->code, [
            self::CODE_TJ,
            self::CODE_EXAM_S1,
            self::CODE_EXAM_S2,
            self::CODE_ENAFEP,
            self::CODE_TENASOSP,
            self::CODE_EXETAT,
            self::CODE_INTERRO,
            self::CODE_RATTRAPAGE,
        ]);
    }

    /**
     * Obtenir le libellé court pour le bulletin
     */
    public function getLibelleBulletinAttribute(): string
    {
        return match($this->code) {
            self::CODE_TJ => 'TJ',
            self::CODE_EXAM_S1 => 'EXAM S1',
            self::CODE_EXAM_S2 => 'EXAM S2',
            self::CODE_ENAFEP => 'ENAFEP',
            self::CODE_TENASOSP => 'TENASOSP',
            self::CODE_EXETAT => 'EXETAT',
            self::CODE_INTERRO => 'Int.',
            self::CODE_RATTRAPAGE => 'Ratt.',
            self::CODE_COMPOSITION => 'Comp.',
            self::CODE_DEVOIR => 'Dev.',
            self::CODE_TP => 'TP',
            default => $this->code,
        };
    }

    /**
     * Obtenir la pondération dans le calcul de la moyenne
     */
    public function getPonderationAttribute(): string
    {
        if ($this->est_epreuve_nationale) {
            return 'Épreuve Nationale (coefficient ' . $this->coefficient_defaut . ')';
        }
        if ($this->est_examen) {
            return 'Examen (coefficient ' . $this->coefficient_defaut . ')';
        }
        if ($this->est_tj) {
            return 'Travail Journalier (coefficient ' . $this->coefficient_defaut . ')';
        }
        return 'Autre (coefficient ' . $this->coefficient_defaut . ')';
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Vérifier si le type est valide
     */
    public function isValid(): bool
    {
        return !empty($this->code) && !empty($this->nom);
    }

    /**
     * Vérifier la cohérence des flags (TJ/Examen/Épreuve nationale)
     */
    public function hasConsistentFlags(): bool
    {
        $count = 0;
        if ($this->est_tj) $count++;
        if ($this->est_examen) $count++;
        if ($this->est_epreuve_nationale) $count++;
        
        return $count === 1; // Un seul flag doit être à true
    }

    /**
     * Obtenir tous les types d'évaluation pour les selects
     */
    public static function getForSelect(): array
    {
        return self::actifs()
            ->ordered()
            ->get()
            ->pluck('libelle_complet', 'id')
            ->toArray();
    }

    /**
     * Obtenir les types d'évaluation par catégorie
     */
    public static function getGroupedByCategory(): array
    {
        $types = self::actifs()->ordered()->get();
        
        return [
            'tj' => $types->filter->est_tj->values(),
            'examens' => $types->filter->est_examen->values(),
            'nationales' => $types->filter->est_epreuve_nationale->values(),
            'interros' => $types->filter(function($t) {
                return $t->code === self::CODE_INTERRO;
            })->values(),
            'autres' => $types->filter(function($t) {
                return !$t->est_tj && !$t->est_examen && !$t->est_epreuve_nationale && $t->code !== self::CODE_INTERRO;
            })->values(),
        ];
    }

    /**
     * Obtenir la valeur par défaut selon le type
     */
    public function getDefaultMaxValue(): float
    {
        return match($this->code) {
            self::CODE_TJ => self::MAX_TJ_DEFAULT,
            self::CODE_EXAM_S1, self::CODE_EXAM_S2 => self::MAX_EXAM_DEFAULT,
            self::CODE_ENAFEP => self::MAX_ENAFEP_DEFAULT,
            self::CODE_TENASOSP => self::MAX_TENASOSP_DEFAULT,
            self::CODE_EXETAT => self::MAX_EXETAT_DEFAULT,
            self::CODE_INTERRO => self::MAX_INTERRO_DEFAULT,
            self::CODE_COMPOSITION => self::MAX_COMPOSITION_DEFAULT,
            self::CODE_DEVOIR => self::MAX_DEVOIR_DEFAULT,
            self::CODE_TP => self::MAX_TP_DEFAULT,
            self::CODE_RATTRAPAGE => self::MAX_RATTRAPAGE_DEFAULT,
            default => 20.00,
        };
    }

    /**
     * Obtenir le coefficient par défaut
     */
    public function getDefaultCoefficient(): float
    {
        return match($this->code) {
            self::CODE_TJ => self::COEFF_TJ_DEFAULT,
            self::CODE_EXAM_S1, self::CODE_EXAM_S2 => self::COEFF_EXAM_DEFAULT,
            self::CODE_ENAFEP => self::COEFF_ENAFEP_DEFAULT,
            self::CODE_TENASOSP => self::COEFF_TENASOSP_DEFAULT,
            self::CODE_EXETAT => self::COEFF_EXETAT_DEFAULT,
            self::CODE_INTERRO => self::COEFF_INTERRO_DEFAULT,
            self::CODE_COMPOSITION => self::COEFF_COMPOSITION_DEFAULT,
            self::CODE_DEVOIR => self::COEFF_DEVOIR_DEFAULT,
            self::CODE_TP => self::COEFF_TP_DEFAULT,
            self::CODE_RATTRAPAGE => self::COEFF_RATTRAPAGE_DEFAULT,
            default => 1.00,
        };
    }

    /**
     * Obtenir les statistiques d'utilisation
     */
    public function getUtilisationStats(): array
    {
        $totalEvaluations = $this->evaluations()->count();
        
        return [
            'total_evaluations' => $totalEvaluations,
            'valeur_moyenne' => null,
            'derniere_utilisation' => null,
        ];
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
    static::creating(function ($typeEvaluation) {
        /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
        $auth = auth();
        
        if ($auth->check()) {
            /** @var \App\Models\Utilisateur $user */
            $user = $auth->user();
            
            // Vérifier si c'est un SUPER ADMIN
            $isSuperAdmin = false;
            if (method_exists($user, 'estSuperAdmin')) {
                $isSuperAdmin = $user->estSuperAdmin();
            } elseif ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
                $isSuperAdmin = true;
            }
            
            if (!$isSuperAdmin && empty($typeEvaluation->etablissement_id)) {
                // Récupérer l'établissement selon le type d'utilisateur
                if (method_exists($user, 'personne') && $user->personne && $user->personne->etablissement_id) {
                    $typeEvaluation->etablissement_id = $user->personne->etablissement_id;
                } elseif ($user->enseignant_id) {
                    if (method_exists($user, 'enseignant') && $user->enseignant) {
                        $typeEvaluation->etablissement_id = $user->enseignant->etablissement_id;
                    }
                } elseif ($user->eleve_id) {
                    if (method_exists($user, 'eleve') && $user->eleve && $user->eleve->inscription) {
                        $typeEvaluation->etablissement_id = $user->eleve->inscription->etablissement_id;
                    }
                } elseif ($user->parent_id) {
                    if (method_exists($user, 'parent') && $user->parent && $user->parent->inscription) {
                        $typeEvaluation->etablissement_id = $user->parent->inscription->etablissement_id;
                    }
                }
            }
        }
    });

    // Vérifier la cohérence avant sauvegarde
    static::saving(function ($typeEvaluation) {
        if (!$typeEvaluation->hasConsistentFlags()) {
            throw new \Exception('Un type d\'évaluation doit avoir exactement un type (TJ, Examen ou Épreuve nationale)');
        }
    });
}

    // ============================================
    // CRÉATION DES TYPES PAR DÉFAUT
    // ============================================

  /**
 * Créer les types d'évaluation par défaut adaptés à la RDC
 * 
 * @param int|null $etablissementId
 * @return array
 */
public static function createDefaultTypes($etablissementId = null): array
{
    /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
    $auth = auth();
    
    if (!$etablissementId && $auth->check()) {
        /** @var \App\Models\Utilisateur $user */
        $user = $auth->user();
        
        // Vérifier si l'utilisateur a une personne avec établissement
        if (method_exists($user, 'personne') && $user->personne && $user->personne->etablissement_id) {
            $etablissementId = $user->personne->etablissement_id;
        }
        // Pour un enseignant
        elseif (method_exists($user, 'enseignant') && $user->enseignant && $user->enseignant->etablissement_id) {
            $etablissementId = $user->enseignant->etablissement_id;
        }
        // Pour un élève (via inscription)
        elseif (method_exists($user, 'eleve') && $user->eleve && $user->eleve->inscription) {
            $etablissementId = $user->eleve->inscription->etablissement_id;
        }
        // Pour un parent (via inscription)
        elseif (method_exists($user, 'parent') && $user->parent && $user->parent->inscription) {
            $etablissementId = $user->parent->inscription->etablissement_id;
        }
    }

    $defaultTypes = [
        // Travaux Journaliers
        [
            'code' => self::CODE_TJ,
            'nom' => 'Travail Journalier',
            'description' => 'Évaluation quotidienne ou périodique (P1, P2, P3, P4, P5, P6)',
            'valeur_sur_defaut' => self::MAX_TJ_DEFAULT,
            'coefficient_defaut' => self::COEFF_TJ_DEFAULT,
            'est_tj' => true,
            'est_examen' => false,
            'est_epreuve_nationale' => false,
            'ordre_affichage' => 10,
            'active' => true,
        ],
        // Examens
        [
            'code' => self::CODE_EXAM_S1,
            'nom' => 'Examen Semestre 1',
            'description' => 'Examen de fin de premier semestre',
            'valeur_sur_defaut' => self::MAX_EXAM_DEFAULT,
            'coefficient_defaut' => self::COEFF_EXAM_DEFAULT,
            'est_tj' => false,
            'est_examen' => true,
            'est_epreuve_nationale' => false,
            'ordre_affichage' => 20,
            'active' => true,
        ],
        [
            'code' => self::CODE_EXAM_S2,
            'nom' => 'Examen Semestre 2',
            'description' => 'Examen de fin de deuxième semestre',
            'valeur_sur_defaut' => self::MAX_EXAM_DEFAULT,
            'coefficient_defaut' => self::COEFF_EXAM_DEFAULT,
            'est_tj' => false,
            'est_examen' => true,
            'est_epreuve_nationale' => false,
            'ordre_affichage' => 30,
            'active' => true,
        ],
        // Épreuves Nationales
        [
            'code' => self::CODE_ENAFEP,
            'nom' => 'ENAFEP',
            'description' => 'Examen National de Fin d\'Études Primaires',
            'valeur_sur_defaut' => self::MAX_ENAFEP_DEFAULT,
            'coefficient_defaut' => self::COEFF_ENAFEP_DEFAULT,
            'est_tj' => false,
            'est_examen' => false,
            'est_epreuve_nationale' => true,
            'ordre_affichage' => 40,
            'active' => true,
        ],
        [
            'code' => self::CODE_TENASOSP,
            'nom' => 'TENASOSP',
            'description' => 'Test National de Sélection et d\'Orientation Scolaire et Professionnelle',
            'valeur_sur_defaut' => self::MAX_TENASOSP_DEFAULT,
            'coefficient_defaut' => self::COEFF_TENASOSP_DEFAULT,
            'est_tj' => false,
            'est_examen' => false,
            'est_epreuve_nationale' => true,
            'ordre_affichage' => 50,
            'active' => true,
        ],
        [
            'code' => self::CODE_EXETAT,
            'nom' => 'EXETAT',
            'description' => 'Examen d\'État - Fin du cycle secondaire',
            'valeur_sur_defaut' => self::MAX_EXETAT_DEFAULT,
            'coefficient_defaut' => self::COEFF_EXETAT_DEFAULT,
            'est_tj' => false,
            'est_examen' => false,
            'est_epreuve_nationale' => true,
            'ordre_affichage' => 60,
            'active' => true,
        ],
        // Autres types
        [
            'code' => self::CODE_INTERRO,
            'nom' => 'Interrogation',
            'description' => 'Interrogation inopinée ou programmée',
            'valeur_sur_defaut' => self::MAX_INTERRO_DEFAULT,
            'coefficient_defaut' => self::COEFF_INTERRO_DEFAULT,
            'est_tj' => false,
            'est_examen' => false,
            'est_epreuve_nationale' => false,
            'ordre_affichage' => 70,
            'active' => true,
        ],
        [
            'code' => self::CODE_DEVOIR,
            'nom' => 'Devoir',
            'description' => 'Devoir surveillé en classe',
            'valeur_sur_defaut' => self::MAX_DEVOIR_DEFAULT,
            'coefficient_defaut' => self::COEFF_DEVOIR_DEFAULT,
            'est_tj' => false,
            'est_examen' => false,
            'est_epreuve_nationale' => false,
            'ordre_affichage' => 80,
            'active' => true,
        ],
        [
            'code' => self::CODE_TP,
            'nom' => 'Travaux Pratiques',
            'description' => 'Évaluation des travaux pratiques',
            'valeur_sur_defaut' => self::MAX_TP_DEFAULT,
            'coefficient_defaut' => self::COEFF_TP_DEFAULT,
            'est_tj' => false,
            'est_examen' => false,
            'est_epreuve_nationale' => false,
            'ordre_affichage' => 90,
            'active' => true,
        ],
        [
            'code' => self::CODE_COMPOSITION,
            'nom' => 'Composition',
            'description' => 'Composition trimestrielle',
            'valeur_sur_defaut' => self::MAX_COMPOSITION_DEFAULT,
            'coefficient_defaut' => self::COEFF_COMPOSITION_DEFAULT,
            'est_tj' => false,
            'est_examen' => false,
            'est_epreuve_nationale' => false,
            'ordre_affichage' => 100,
            'active' => true,
        ],
        [
            'code' => self::CODE_RATTRAPAGE,
            'nom' => 'Rattrapage',
            'description' => 'Examen de rattrapage',
            'valeur_sur_defaut' => self::MAX_RATTRAPAGE_DEFAULT,
            'coefficient_defaut' => self::COEFF_RATTRAPAGE_DEFAULT,
            'est_tj' => false,
            'est_examen' => false,
            'est_epreuve_nationale' => false,
            'ordre_affichage' => 110,
            'active' => true,
        ],
    ];

    $created = [];
    foreach ($defaultTypes as $type) {
        $data = $type;
        if ($etablissementId) {
            $data['etablissement_id'] = $etablissementId;
        }
        
        $created[] = self::firstOrCreate(
            [
                'code' => $type['code'],
                'etablissement_id' => $etablissementId,
            ],
            $data
        );
    }

    return $created;
}
}