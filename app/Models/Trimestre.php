<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trimestre extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'trimestres';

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
        'annee_scolaire_id',
        'nom',
        'statut',
        // 👈 PAS BESOIN de etablissement_id car il vient via annee_scolaire
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    const NOM_1ER_TRIMESTRE = '1er Trimestre';
    const NOM_2EME_TRIMESTRE = '2ème Trimestre';
    const NOM_3EME_TRIMESTRE = '3ème Trimestre';
    
    const TRIMESTRES = [
        self::NOM_1ER_TRIMESTRE,
        self::NOM_2EME_TRIMESTRE,
        self::NOM_3EME_TRIMESTRE,
    ];

    const STATUT_PLANIFIE = 'planifie';
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_CLOTURE = 'cloture';

    const STATUTS = [
        self::STATUT_PLANIFIE => 'Planifié',
        self::STATUT_EN_COURS => 'En cours',
        self::STATUT_CLOTURE => 'Clôturé',
    ];

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec l'année scolaire
     */
    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    /**
     * Relation avec les périodes scolaires
     */
    public function periodesScolaires(): HasMany
    {
        return $this->hasMany(PeriodesScolaire::class, 'trimestre_id');
    }

    /**
     * Relation avec les évaluations (si nécessaire)
     */
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'trimestre_id');
    }

    // ============================================
    // ACCESSEURS D'ÉTABLISSEMENT (via relations)
    // ============================================

    /**
     * Obtenir l'ID de l'établissement via l'année scolaire
     */
    public function getEtablissementIdAttribute(): ?int
    {
        return $this->anneeScolaire?->etablissement_id;
    }

    /**
     * Obtenir l'établissement via l'année scolaire
     */
    public function getEtablissementAttribute()
    {
        return $this->anneeScolaire?->etablissement;
    }

    /**
     * Obtenir le nom de l'établissement
     */
    public function getEtablissementNomAttribute(): ?string
    {
        return $this->anneeScolaire?->etablissement?->nom;
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les trimestres d'une année scolaire
     */
    public function scopeForAnneeScolaire($query, $anneeScolaireId)
    {
        return $query->where('annee_scolaire_id', $anneeScolaireId);
    }

    /**
     * Scope pour les trimestres actifs
     */
    public function scopeEnCours($query)
    {
        return $query->where('statut', self::STATUT_EN_COURS);
    }

    /**
     * Scope pour les trimestres planifiés
     */
    public function scopePlanifies($query)
    {
        return $query->where('statut', self::STATUT_PLANIFIE);
    }

    /**
     * Scope pour les trimestres clôturés
     */
    public function scopeClotures($query)
    {
        return $query->where('statut', self::STATUT_CLOTURE);
    }

    /**
     * Scope pour trier par ordre chronologique
     */
    public function scopeOrdered($query)
    {
        return $query->orderByRaw("FIELD(nom, '1er Trimestre', '2ème Trimestre', '3ème Trimestre')");
    }

    /**
     * Scope pour filtrer par établissement (via année scolaire)
     */
    public function scopeDeLEtablissement($query, $etablissementId)
    {
        return $query->whereHas('anneeScolaire', function($q) use ($etablissementId) {
            $q->where('etablissement_id', $etablissementId);
        });
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le numéro du trimestre
     */
    public function getNumeroAttribute(): int
    {
        return match($this->nom) {
            self::NOM_1ER_TRIMESTRE => 1,
            self::NOM_2EME_TRIMESTRE => 2,
            self::NOM_3EME_TRIMESTRE => 3,
            default => 0,
        };
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Obtenir la couleur du statut
     */
    public function getStatutColorAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_PLANIFIE => 'info',
            self::STATUT_EN_COURS => 'success',
            self::STATUT_CLOTURE => 'secondary',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône du statut
     */
    public function getStatutIconAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_PLANIFIE => 'feather-calendar',
            self::STATUT_EN_COURS => 'feather-play-circle',
            self::STATUT_CLOTURE => 'feather-check-circle',
            default => 'feather-help-circle',
        };
    }

    /**
     * Obtenir le trimestre suivant
     */
    public function getSuivantAttribute(): ?self
    {
        return self::where('annee_scolaire_id', $this->annee_scolaire_id)
            ->whereRaw("FIELD(nom, '1er Trimestre', '2ème Trimestre', '3ème Trimestre') > FIELD(?, '1er Trimestre', '2ème Trimestre', '3ème Trimestre')", [$this->nom])
            ->orderByRaw("FIELD(nom, '1er Trimestre', '2ème Trimestre', '3ème Trimestre')")
            ->first();
    }

    /**
     * Obtenir le trimestre précédent
     */
    public function getPrecedentAttribute(): ?self
    {
        return self::where('annee_scolaire_id', $this->annee_scolaire_id)
            ->whereRaw("FIELD(nom, '1er Trimestre', '2ème Trimestre', '3ème Trimestre') < FIELD(?, '1er Trimestre', '2ème Trimestre', '3ème Trimestre')", [$this->nom])
            ->orderByRaw("FIELD(nom, '1er Trimestre', '2ème Trimestre', '3ème Trimestre') DESC")
            ->first();
    }

    /**
     * Obtenir l'année scolaire
     */
    public function getAnneeScolaireLibelleAttribute(): ?string
    {
        return $this->anneeScolaire?->annee;
    }

    /**
     * Vérifier si le trimestre est en cours
     */
    public function getEstEnCoursAttribute(): bool
    {
        return $this->statut === self::STATUT_EN_COURS;
    }

    /**
     * Vérifier si le trimestre est clôturé
     */
    public function getEstClotureAttribute(): bool
    {
        return $this->statut === self::STATUT_CLOTURE;
    }

    /**
     * Vérifier si le trimestre est planifié
     */
    public function getEstPlanifieAttribute(): bool
    {
        return $this->statut === self::STATUT_PLANIFIE;
    }

    // ============================================
    // MÉTHODES STATIQUES
    // ============================================

    /**
     * Vérifier si un trimestre existe déjà pour une année scolaire
     *
     * @param int $anneeScolaireId
     * @param string $nom
     * @return bool
     */
    public static function exists(int $anneeScolaireId, string $nom): bool
    {
        return self::where('annee_scolaire_id', $anneeScolaireId)
                    ->where('nom', $nom)
                    ->exists();
    }

    /**
     * Obtenir tous les trimestres pour une année scolaire
     *
     * @param int $anneeScolaireId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getForAnneeScolaire(int $anneeScolaireId)
    {
        return self::where('annee_scolaire_id', $anneeScolaireId)
                    ->ordered()
                    ->get();
    }

    /**
     * Générer les trimestres pour une année scolaire
     *
     * @param int $anneeScolaireId
     * @return array
     */
    public static function genererPourAnneeScolaire(int $anneeScolaireId): array
    {
        $created = [];
        
        foreach (self::TRIMESTRES as $nom) {
            if (!self::exists($anneeScolaireId, $nom)) {
                $created[] = self::create([
                    'annee_scolaire_id' => $anneeScolaireId,
                    'nom' => $nom,
                    'statut' => self::STATUT_PLANIFIE,
                ]);
            }
        }

        return $created;
    }

    /**
     * Obtenir les trimestres pour un établissement donné
     *
     * @param int $etablissementId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getForEtablissement(int $etablissementId)
    {
        return self::whereHas('anneeScolaire', function($q) use ($etablissementId) {
            $q->where('etablissement_id', $etablissementId);
        })->ordered()->get();
    }

    // ============================================
    // MÉTHODES D'INSTANCE
    // ============================================

    /**
     * Vérifier si le trimestre peut être activé
     */
    public function canActivate(): bool
    {
        return $this->statut === self::STATUT_PLANIFIE;
    }

    /**
     * Vérifier si le trimestre peut être clôturé
     */
    public function canCloturer(): bool
    {
        return $this->statut === self::STATUT_EN_COURS;
    }

    /**
     * Activer le trimestre
     */
    public function activate(): bool
    {
        if (!$this->canActivate()) {
            return false;
        }
        
        $this->statut = self::STATUT_EN_COURS;
        return $this->save();
    }

    /**
     * Clôturer le trimestre
     */
    public function cloturer(): bool
    {
        if (!$this->canCloturer()) {
            return false;
        }
        
        $this->statut = self::STATUT_CLOTURE;
        return $this->save();
    }

    /**
     * Obtenir les statistiques d'utilisation
     *
     * @return array
     */
    public function getUtilisationStats(): array
    {
        return [
            'total_periodes' => $this->periodesScolaires()->count(),
            'periodes_enseignement' => $this->periodesScolaires()
                ->whereIn('periode', ['P1', 'P2', 'P3', 'P4', 'P5', 'P6'])
                ->count(),
            'periodes_examen' => $this->periodesScolaires()
                ->whereIn('periode', ['EXAM-T1', 'EXAM-T2', 'EXAM-T3'])
                ->count(),
            'total_evaluations' => $this->evaluations()->count(),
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

        // Vérifier que le nom est valide
        static::saving(function ($trimestre) {
            if (!in_array($trimestre->nom, self::TRIMESTRES)) {
                throw new \Exception('Nom de trimestre invalide. Les valeurs acceptées sont : ' . implode(', ', self::TRIMESTRES));
            }
        });

        // Vérifier la cohérence avec l'année scolaire
        static::creating(function ($trimestre) {
            // S'assurer que l'année scolaire existe
            if (!$trimestre->annee_scolaire_id) {
                throw new \Exception('Un trimestre doit être associé à une année scolaire.');
            }
        });
    }
}