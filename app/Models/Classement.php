<?php
// app/Models/Classement.php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Classement extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'classements';

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etablissement_id',
        'classe_id',
        'eleve_id',
        'periode_id',
        'annee_scolaire_id',
        'type_classement',
        'periode_type',
        'semestre',
        'trimestre_id',
        'total_points_obtenus',
        'total_points_maximum',
        'pourcentage',
        'rang',
        'place_classe',
        'mention',
        'decision',
        'eligible_repechage',
        'date_calcul',
        'date_validation',
        'valide_par',
        'statut',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_points_obtenus' => 'decimal:2',
        'total_points_maximum' => 'decimal:2',
        'pourcentage' => 'decimal:2',
        'rang' => 'integer',
        'place_classe' => 'integer',
        'eligible_repechage' => 'boolean',
        'date_calcul' => 'datetime',
        'date_validation' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Les attributs qui doivent être protégés contre l'assignation massive.
     *
     * @var array<int, string>
     */
    protected $guarded = ['id'];

    /**
     * Les valeurs par défaut des attributs.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'type_classement' => 'periode',
        'statut' => 'brouillon',
        'eligible_repechage' => false,
        'total_points_obtenus' => 0,
        'total_points_maximum' => 0,
        'pourcentage' => 0,
        'rang' => 0,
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
     * Relation avec la classe
     */
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    /**
     * Relation avec l'élève
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    /**
     * Relation avec la période scolaire
     */
    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodesScolaire::class, 'periode_id');
    }

    /**
     * Relation avec l'année scolaire
     */
    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    /**
     * Relation avec le trimestre
     */
    public function trimestre(): BelongsTo
    {
        return $this->belongsTo(Trimestre::class, 'trimestre_id');
    }

    /**
     * Relation avec l'utilisateur qui a validé
     */
    public function validePar(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'valide_par');
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Vérifier si le classement est validé
     */
    public function estValide(): bool
    {
        return $this->statut === 'valide';
    }

    /**
     * Vérifier si le classement est un brouillon
     */
    public function estBrouillon(): bool
    {
        return $this->statut === 'brouillon';
    }

    /**
     * Vérifier si le classement est archivé
     */
    public function estArchive(): bool
    {
        return $this->statut === 'archive';
    }

    /**
     * Vérifier si l'élève est admis
     */
    public function estAdmis(): bool
    {
        return $this->decision === 'Admis';
    }

    /**
     * Vérifier si l'élève est ajourné
     */
    public function estAjourne(): bool
    {
        return $this->decision === 'Ajourne';
    }

    /**
     * Vérifier si l'élève redouble
     */
    public function estRedouble(): bool
    {
        return $this->decision === 'Redouble';
    }

    /**
     * Vérifier si l'élève est éligible au repêchage
     */
    public function estEligibleRepechage(): bool
    {
        return $this->eligible_repechage;
    }

    /**
     * Obtenir le libellé de la mention
     */
    public function getMentionLibelleAttribute(): string
    {
        $mentions = [
            'Elite' => 'Élite',
            'Tres Grande Distinction' => 'Très Grande Distinction',
            'Grande Distinction' => 'Grande Distinction',
            'Distinction' => 'Distinction',
            'Satisfaction' => 'Satisfaction',
            'Echec' => 'Échec',
        ];

        return $mentions[$this->mention] ?? $this->mention;
    }

    /**
     * Obtenir le libellé de la décision
     */
    public function getDecisionLibelleAttribute(): string
    {
        $decisions = [
            'Admis' => 'Admis',
            'Ajourne' => 'Ajourné',
            'Redouble' => 'Redouble',
            'Repechage' => 'Repêchage',
        ];

        return $decisions[$this->decision] ?? $this->decision;
    }

    /**
     * Obtenir la couleur CSS pour la mention
     */
    public function getMentionCouleurAttribute(): string
    {
        return match($this->mention) {
            'Elite' => 'success',
            'Tres Grande Distinction' => 'success',
            'Grande Distinction' => 'primary',
            'Distinction' => 'info',
            'Satisfaction' => 'warning',
            'Echec' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Obtenir la couleur CSS pour la décision
     */
    public function getDecisionCouleurAttribute(): string
    {
        return match($this->decision) {
            'Admis' => 'success',
            'Repechage' => 'warning',
            'Redouble' => 'info',
            'Ajourne' => 'danger',
            default => 'secondary',
        };
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour filtrer par type de classement
     */
    public function scopeDeType($query, string $type): void
    {
        $query->where('type_classement', $type);
    }

    /**
     * Scope pour les classements de période
     */
    public function scopePeriode($query): void
    {
        $query->where('type_classement', 'periode');
    }

    /**
     * Scope pour les classements de semestre
     */
    public function scopeSemestre($query): void
    {
        $query->where('type_classement', 'semestre');
    }

    /**
     * Scope pour les classements annuels
     */
    public function scopeAnnuel($query): void
    {
        $query->where('type_classement', 'annuel');
    }

    /**
     * Scope pour les classements validés
     */
    public function scopeValide($query): void
    {
        $query->where('statut', 'valide');
    }

    /**
     * Scope pour les brouillons
     */
    public function scopeBrouillon($query): void
    {
        $query->where('statut', 'brouillon');
    }

    /**
     * Scope pour les classements d'une classe spécifique
     */
    public function scopePourClasse($query, int $classeId): void
    {
        $query->where('classe_id', $classeId);
    }

    /**
     * Scope pour les classements d'une période spécifique
     */
    public function scopePourPeriode($query, int $periodeId): void
    {
        $query->where('periode_id', $periodeId);
    }

    /**
     * Scope pour les classements d'une année scolaire spécifique
     */
    public function scopePourAnneeScolaire($query, int $anneeScolaireId): void
    {
        $query->where('annee_scolaire_id', $anneeScolaireId);
    }

    /**
     * Scope pour obtenir le Top N d'un établissement
     */
    public function scopeTopN($query, int $limit = 3): void
    {
        $query->orderBy('pourcentage', 'desc')
            ->limit($limit);
    }

    /**
     * Scope pour les élèves admis
     */
    public function scopeAdmis($query): void
    {
        $query->where('decision', 'Admis');
    }

    /**
     * Scope pour les élèves ajournés
     */
    public function scopeAjournes($query): void
    {
        $query->where('decision', 'Ajourne');
    }

    /**
     * Scope pour les élèves éligibles au repêchage
     */
    public function scopeEligibleRepechage($query): void
    {
        $query->where('eligible_repechage', true);
    }

    // ============================================
    // MÉTHODES STATIQUES
    // ============================================

    /**
     * Obtenir le classement complet d'une classe
     */
    public static function getClassementClasse(int $classeId, ?int $periodeId = null, ?int $anneeScolaireId = null): \Illuminate\Database\Eloquent\Collection
    {
        $query = self::with(['eleve.personne'])
            ->where('classe_id', $classeId)
            ->where('type_classement', 'periode')
            ->orderBy('rang', 'asc');

        if ($periodeId) {
            $query->where('periode_id', $periodeId);
        }

        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        return $query->get();
    }

    /**
     * Obtenir le Top 3 d'un établissement
     */
    public static function getTop3Etablissement(int $etablissementId, ?int $anneeScolaireId = null): \Illuminate\Database\Eloquent\Collection
    {
        $query = self::with(['eleve.personne', 'classe.section', 'classe.option'])
            ->where('etablissement_id', $etablissementId)
            ->where('type_classement', 'annuel')
            ->where('statut', 'valide')
            ->orderBy('pourcentage', 'desc')
            ->limit(3);

        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        return $query->get();
    }

    /**
     * Obtenir les statistiques d'une classe
     */
    public static function getStatistiquesClasse(int $classeId, ?int $periodeId = null): array
    {
        $query = self::where('classe_id', $classeId)
            ->where('type_classement', 'periode');

        if ($periodeId) {
            $query->where('periode_id', $periodeId);
        }

        $classements = $query->get();

        if ($classements->isEmpty()) {
            return [
                'total_eleves' => 0,
                'moyenne_classe' => 0,
                'meilleur_pourcentage' => 0,
                'plus_faible_pourcentage' => 0,
                'taux_reussite' => 0,
                'eleves_admis' => 0,
                'eleves_ajournes' => 0,
                'par_mention' => [
                    'Elite' => 0,
                    'Tres Grande Distinction' => 0,
                    'Grande Distinction' => 0,
                    'Distinction' => 0,
                    'Satisfaction' => 0,
                    'Echec' => 0,
                ],
            ];
        }

        $totalEleves = $classements->count();
        $admis = $classements->where('decision', 'Admis')->count();
        $ajournes = $classements->where('decision', 'Ajourne')->count();

        $parMention = [];
        foreach (['Elite', 'Tres Grande Distinction', 'Grande Distinction', 'Distinction', 'Satisfaction', 'Echec'] as $mention) {
            $parMention[$mention] = $classements->where('mention', $mention)->count();
        }

        return [
            'total_eleves' => $totalEleves,
            'moyenne_classe' => round($classements->avg('pourcentage'), 2),
            'meilleur_pourcentage' => round($classements->max('pourcentage'), 2),
            'plus_faible_pourcentage' => round($classements->min('pourcentage'), 2),
            'taux_reussite' => $totalEleves > 0 ? round(($admis / $totalEleves) * 100, 2) : 0,
            'eleves_admis' => $admis,
            'eleves_ajournes' => $ajournes,
            'par_mention' => $parMention,
        ];
    }
}