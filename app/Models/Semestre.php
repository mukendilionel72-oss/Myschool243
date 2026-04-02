<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Semestre extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'semestres';

    /**
     * Indique si le modèle doit être timestampé.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etablissement_id', // 👈 NOUVEAU CHAMP
        'nom'
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    const NOM_1ER_SEMESTRE = '1er Semestre';
    const NOM_2EME_SEMESTRE = '2ème Semestre';
    
    const SEMESTRES = [
        self::NOM_1ER_SEMESTRE,
        self::NOM_2EME_SEMESTRE,
    ];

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
     * Relation avec les périodes scolaires
     */
    public function periodesScolaires(): HasMany
    {
        return $this->hasMany(PeriodesScolaire::class, 'semestre_id');
    }

    /**
     * Relation avec les évaluations
     */
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'semestre_id');
    }

    /**
     * Relation avec les bulletins
     */
    public function bulletins(): HasMany
    {
        return $this->hasMany(Bulletin::class, 'semestre_id');
    }

    /**
     * Relation avec les pourcentages généraux
     */
    public function pourcentagesGeneraux(): HasMany
    {
        return $this->hasMany(PourcentagesGeneral::class, 'semestre_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour le 1er semestre
     */
    public function scopePremier($query)
    {
        return $query->where('nom', self::NOM_1ER_SEMESTRE);
    }

    /**
     * Scope pour le 2ème semestre
     */
    public function scopeDeuxieme($query)
    {
        return $query->where('nom', self::NOM_2EME_SEMESTRE);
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
     * Obtenir le numéro du semestre
     */
    public function getNumeroAttribute(): int
    {
        return match($this->nom) {
            self::NOM_1ER_SEMESTRE => 1,
            self::NOM_2EME_SEMESTRE => 2,
            default => 0,
        };
    }

    /**
     * Obtenir le semestre suivant
     */
    public function getSuivantAttribute(): ?self
    {
        return match($this->nom) {
            self::NOM_1ER_SEMESTRE => self::where('nom', self::NOM_2EME_SEMESTRE)
                ->where('etablissement_id', $this->etablissement_id)
                ->first(),
            default => null,
        };
    }

    /**
     * Obtenir le semestre précédent
     */
    public function getPrecedentAttribute(): ?self
    {
        return match($this->nom) {
            self::NOM_2EME_SEMESTRE => self::where('nom', self::NOM_1ER_SEMESTRE)
                ->where('etablissement_id', $this->etablissement_id)
                ->first(),
            default => null,
        };
    }

    /**
     * Vérifier si c'est le 1er semestre
     */
    public function getEstPremierAttribute(): bool
    {
        return $this->nom === self::NOM_1ER_SEMESTRE;
    }

    /**
     * Vérifier si c'est le 2ème semestre
     */
    public function getEstDeuxiemeAttribute(): bool
    {
        return $this->nom === self::NOM_2EME_SEMESTRE;
    }

    /**
     * Obtenir le libellé court
     */
    public function getLibelleCourtAttribute(): string
    {
        return match($this->nom) {
            self::NOM_1ER_SEMESTRE => 'S1',
            self::NOM_2EME_SEMESTRE => 'S2',
            default => $this->nom,
        };
    }

    /**
     * Obtenir les périodes du semestre
     */
    public function getPeriodesListAttribute(): array
    {
        return match($this->nom) {
            self::NOM_1ER_SEMESTRE => ['P1', 'P2', 'EXAM-T1'],
            self::NOM_2EME_SEMESTRE => ['P3', 'P4', 'EXAM-T2', 'P5', 'P6', 'EXAM-T3'],
            default => [],
        };
    }

    /**
     * Obtenir le nombre total de périodes
     */
    public function getTotalPeriodesAttribute(): int
    {
        return count($this->periodes_list);
    }

    /**
     * Obtenir la couleur associée
     */
    public function getCouleurAttribute(): string
    {
        return match($this->numero) {
            1 => 'info',
            2 => 'success',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône associée
     */
    public function getIconeAttribute(): string
    {
        return match($this->numero) {
            1 => 'feather-chevrons-left',
            2 => 'feather-chevrons-right',
            default => 'feather-layers',
        };
    }

    // ============================================
    // MÉTHODES STATIQUES
    // ============================================

    /**
     * Vérifier si un semestre existe déjà
     *
     * @param string $nom
     * @param int|null $etablissementId
     * @return bool
     */
    public static function exists(string $nom, ?int $etablissementId = null): bool
    {
        $query = self::where('nom', $nom);
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        return $query->exists();
    }

    /**
     * Obtenir tous les semestres pour les selects
     *
     * @param int|null $etablissementId
     * @return array
     */
    public static function getForSelect(?int $etablissementId = null): array
    {
        $query = self::orderBy('id');
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        return $query->pluck('nom', 'id')->toArray();
    }

    /**
     * Créer les semestres par défaut pour un établissement
     *
     * @param int $etablissementId
     * @return array
     */
    public static function createDefaultSemestres(int $etablissementId): array
    {
        $created = [];
        
        $defaultSemestres = [
            ['nom' => self::NOM_1ER_SEMESTRE],
            ['nom' => self::NOM_2EME_SEMESTRE],
        ];
        
        foreach ($defaultSemestres as $semestre) {
            $created[] = self::firstOrCreate(
                [
                    'nom' => $semestre['nom'],
                    'etablissement_id' => $etablissementId,
                ],
                [
                    'nom' => $semestre['nom'],
                    'etablissement_id' => $etablissementId,
                ]
            );
        }
        
        return $created;
    }

    // ============================================
    // MÉTHODES D'INSTANCE
    // ============================================

    /**
     * Vérifier si le semestre est valide
     */
    public function isValid(): bool
    {
        return in_array($this->nom, self::SEMESTRES);
    }

    /**
     * Obtenir les périodes pour une année scolaire
     *
     * @param int $anneeScolaireId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getPeriodesForAnnee(int $anneeScolaireId)
    {
        return $this->periodesScolaires()
            ->where('annee_scolaire_id', $anneeScolaireId)
            ->orderBy('id')
            ->get();
    }

    /**
     * Obtenir les statistiques d'utilisation
     *
     * @param int|null $anneeScolaireId
     * @return array
     */
    public function getUtilisationStats(int $anneeScolaireId = null): array
    {
        $query = $this->periodesScolaires();
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }
        
        $periodes = $query->get();
        
        return [
            'total_periodes' => $periodes->count(),
            'periodes_enseignement' => $periodes->filter(fn($p) => in_array($p->periode, ['P1', 'P2', 'P3', 'P4', 'P5', 'P6']))->count(),
            'periodes_examen' => $periodes->filter(fn($p) => in_array($p->periode, ['EXAM-T1', 'EXAM-T2', 'EXAM-T3']))->count(),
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
        static::creating(function ($semestre) {
            /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth();
            
            if ($auth->check() && empty($semestre->etablissement_id)) {
                /** @var \App\Models\Utilisateur $user */
                $user = $auth->user();
                
                // Vérifier si c'est un SUPER ADMIN
                $isSuperAdmin = false;
                if (method_exists($user, 'estSuperAdmin')) {
                    $isSuperAdmin = $user->estSuperAdmin();
                } elseif ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
                    $isSuperAdmin = true;
                }
                
                if (!$isSuperAdmin) {
                    // Récupérer l'établissement selon le type d'utilisateur
                    if (method_exists($user, 'personne') && $user->personne && $user->personne->etablissement_id) {
                        $semestre->etablissement_id = $user->personne->etablissement_id;
                    } elseif ($user->enseignant_id) {
                        if (method_exists($user, 'enseignant') && $user->enseignant) {
                            $semestre->etablissement_id = $user->enseignant->etablissement_id;
                        }
                    } elseif ($user->eleve_id) {
                        if (method_exists($user, 'eleve') && $user->eleve && $user->eleve->inscription) {
                            $semestre->etablissement_id = $user->eleve->inscription->etablissement_id;
                        }
                    } elseif ($user->parent_id) {
                        if (method_exists($user, 'parent') && $user->parent && $user->parent->inscription) {
                            $semestre->etablissement_id = $user->parent->inscription->etablissement_id;
                        }
                    }
                }
            }
        });

        // Vérifier la validité avant sauvegarde
        static::saving(function ($semestre) {
            if (!$semestre->isValid()) {
                throw new \Exception('Nom de semestre invalide. Les valeurs acceptées sont : ' . implode(', ', self::SEMESTRES));
            }
        });
    }
}