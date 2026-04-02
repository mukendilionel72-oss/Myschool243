<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodesScolaire extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'periodes_scolaires';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'annee_scolaire_id',
        'trimestre_id',
        'semestre_id',
        'periode',
        'date_debut',
        'date_fin',
        'date_limit_notes',
        'date_limit_bulletin',
        'statut',
        // 👈 PAS BESOIN de etablissement_id car il vient via annee_scolaire
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'date_limit_notes' => 'date',
        'date_limit_bulletin' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    const PERIODE_P1 = 'P1';
    const PERIODE_P2 = 'P2';
    const PERIODE_EXAM_T1 = 'EXAM-T1';
    const PERIODE_P3 = 'P3';
    const PERIODE_P4 = 'P4';
    const PERIODE_EXAM_T2 = 'EXAM-T2';
    const PERIODE_P5 = 'P5';
    const PERIODE_P6 = 'P6';
    const PERIODE_EXAM_T3 = 'EXAM-T3';

    const PERIODES = [
        self::PERIODE_P1,
        self::PERIODE_P2,
        self::PERIODE_EXAM_T1,
        self::PERIODE_P3,
        self::PERIODE_P4,
        self::PERIODE_EXAM_T2,
        self::PERIODE_P5,
        self::PERIODE_P6,
        self::PERIODE_EXAM_T3,
    ];

    const STATUT_PLANIFIE = 'planifie';
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_CLOTURE = 'cloture';
    const STATUT_ARCHIVED = 'archived';

    const STATUTS = [
        self::STATUT_PLANIFIE => 'Planifié',
        self::STATUT_EN_COURS => 'En cours',
        self::STATUT_CLOTURE => 'Clôturé',
        self::STATUT_ARCHIVED => 'Archivé',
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
     * Relation avec le trimestre
     */
    public function trimestre(): BelongsTo
    {
        return $this->belongsTo(Trimestre::class, 'trimestre_id');
    }

    /**
     * Relation avec le semestre
     */
    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class, 'semestre_id');
    }

    /**
     * Relation avec les notes
     */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'periode_id');
    }

    /**
     * Relation avec les bulletins
     */
    public function bulletins(): HasMany
    {
        return $this->hasMany(Bulletin::class, 'periode_id');
    }

    /**
     * Relation avec les pourcentages généraux
     */
    public function pourcentagesGeneraux(): HasMany
    {
        return $this->hasMany(PourcentagesGeneral::class, 'periode_id');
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
     * Scope pour les périodes d'une année scolaire
     */
    public function scopeForAnneeScolaire($query, $anneeScolaireId)
    {
        return $query->where('annee_scolaire_id', $anneeScolaireId);
    }

    /**
     * Scope pour les périodes d'un semestre
     */
    public function scopeForSemestre($query, $semestreId)
    {
        return $query->where('semestre_id', $semestreId);
    }

    /**
     * Scope pour les périodes d'un trimestre
     */
    public function scopeForTrimestre($query, $trimestreId)
    {
        return $query->where('trimestre_id', $trimestreId);
    }

    /**
     * Scope pour les périodes planifiées
     */
    public function scopePlanifiees($query)
    {
        return $query->where('statut', self::STATUT_PLANIFIE);
    }

    /**
     * Scope pour les périodes en cours
     */
    public function scopeEnCours($query)
    {
        return $query->where('statut', self::STATUT_EN_COURS);
    }

    /**
     * Scope pour les périodes clôturées
     */
    public function scopeCloturees($query)
    {
        return $query->where('statut', self::STATUT_CLOTURE);
    }

    /**
     * Scope pour les périodes archivées
     */
    public function scopeArchivees($query)
    {
        return $query->where('statut', self::STATUT_ARCHIVED);
    }

    /**
     * Scope pour les périodes d'enseignement (P1-P6)
     */
    public function scopeEnseignement($query)
    {
        return $query->whereIn('periode', ['P1', 'P2', 'P3', 'P4', 'P5', 'P6']);
    }

    /**
     * Scope pour les périodes d'examen
     */
    public function scopeExamens($query)
    {
        return $query->whereIn('periode', ['EXAM-T1', 'EXAM-T2', 'EXAM-T3']);
    }

    /**
     * Scope pour trier par ordre chronologique
     */
    public function scopeOrdered($query)
    {
        return $query->orderByRaw("FIELD(periode, 'P1', 'P2', 'EXAM-T1', 'P3', 'P4', 'EXAM-T2', 'P5', 'P6', 'EXAM-T3')");
    }

    /**
     * Scope pour les périodes à activer (date début <= aujourd'hui)
     */
    public function scopeAActiver($query)
    {
        return $query->where('statut', self::STATUT_PLANIFIE)
            ->whereDate('date_debut', '<=', now())
            ->whereDate('date_fin', '>=', now());
    }

    /**
     * Scope pour les périodes à clôturer (date fin < aujourd'hui)
     */
    public function scopeACloturer($query)
    {
        return $query->where('statut', self::STATUT_EN_COURS)
            ->whereDate('date_fin', '<', now());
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
            self::STATUT_ARCHIVED => 'warning',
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
            self::STATUT_ARCHIVED => 'feather-archive',
            default => 'feather-help-circle',
        };
    }

    /**
     * Obtenir le semestre (1 ou 2) à partir de la période
     */
    public function getSemestreNumeroAttribute(): int
    {
        return in_array($this->periode, ['P1', 'P2', 'EXAM-T1']) ? 1 : 2;
    }

    /**
     * Vérifier si c'est une période d'enseignement (P1-P6)
     */
    public function getEstEnseignementAttribute(): bool
    {
        return in_array($this->periode, ['P1', 'P2', 'P3', 'P4', 'P5', 'P6']);
    }

    /**
     * Vérifier si c'est une période d'examen
     */
    public function getEstExamenAttribute(): bool
    {
        return in_array($this->periode, ['EXAM-T1', 'EXAM-T2', 'EXAM-T3']);
    }

    /**
     * Vérifier si la période est en cours
     */
    public function getEstEnCoursAttribute(): bool
    {
        return $this->statut === self::STATUT_EN_COURS;
    }

    /**
     * Vérifier si la période est clôturée
     */
    public function getEstClotureeAttribute(): bool
    {
        return $this->statut === self::STATUT_CLOTURE;
    }

    /**
     * Obtenir le nom du trimestre associé
     */
    public function getTrimestreNomAttribute(): ?string
    {
        return $this->trimestre?->nom;
    }

    /**
     * Obtenir le nom du semestre associé
     */
    public function getSemestreNomAttribute(): ?string
    {
        return $this->semestre?->nom;
    }

    /**
     * Obtenir l'année scolaire
     */
    public function getAnneeScolaireLibelleAttribute(): ?string
    {
        return $this->anneeScolaire?->annee;
    }

    /**
     * Vérifier si la période est en cours actuellement
     */
    public function getEstActiveAttribute(): bool
    {
        $today = now()->startOfDay();
        
        if (!$this->date_debut || !$this->date_fin) {
            return false;
        }
        
        return $today->between($this->date_debut, $this->date_fin);
    }

    /**
     * Obtenir le nombre de jours restants
     */
    public function getJoursRestantsAttribute(): ?int
    {
        if (!$this->date_fin || $this->date_fin->isPast()) {
            return 0;
        }
        
        return now()->startOfDay()->diffInDays($this->date_fin, false);
    }

    /**
     * Obtenir le pourcentage d'avancement
     */
    public function getAvancementAttribute(): ?int
    {
        if (!$this->date_debut || !$this->date_fin) {
            return 0;
        }
        
        $total = $this->date_debut->diffInDays($this->date_fin);
        if ($total <= 0) return 0;
        
        $ecoule = $this->date_debut->diffInDays(now());
        return min(100, max(0, round(($ecoule / $total) * 100)));
    }

    // ============================================
    // MÉTHODES STATIQUES
    // ============================================

    /**
     * Vérifier si une période existe déjà pour une année scolaire
     *
     * @param int $anneeScolaireId
     * @param string $periode
     * @return bool
     */
    public static function exists(int $anneeScolaireId, string $periode): bool
    {
        return self::where('annee_scolaire_id', $anneeScolaireId)
                    ->where('periode', $periode)
                    ->exists();
    }

    /**
     * Obtenir les périodes par semestre
     */
    public static function getPeriodesBySemestre(): array
    {
        return [
            1 => ['P1', 'P2', 'EXAM-T1'],
            2 => ['P3', 'P4', 'EXAM-T2', 'P5', 'P6', 'EXAM-T3'],
        ];
    }

    /**
     * Obtenir toutes les périodes pour un semestre donné
     */
    public static function getPeriodesForSemestre(int $semestreId): array
    {
        $semestre = Semestre::find($semestreId);
        
        if (!$semestre) {
            return [];
        }
        
        return $semestre->numero === 1 
            ? ['P1', 'P2', 'EXAM-T1']
            : ['P3', 'P4', 'EXAM-T2', 'P5', 'P6', 'EXAM-T3'];
    }

    /**
     * Générer les périodes pour une année scolaire
     *
     * @param int $anneeScolaireId
     * @param int $trimestreIdS1
     * @param int $trimestreIdS2
     * @return array
     */
    public static function genererPourAnneeScolaire(int $anneeScolaireId, int $trimestreIdS1, int $trimestreIdS2): array
    {
        $semestre1 = Semestre::where('nom', Semestre::NOM_1ER_SEMESTRE)->first();
        $semestre2 = Semestre::where('nom', Semestre::NOM_2EME_SEMESTRE)->first();
        
        if (!$semestre1 || !$semestre2) {
            return [];
        }

        $periodesACreer = [
            // Semestre 1
            ['periode' => 'P1', 'semestre_id' => $semestre1->id, 'trimestre_id' => $trimestreIdS1],
            ['periode' => 'P2', 'semestre_id' => $semestre1->id, 'trimestre_id' => $trimestreIdS1],
            ['periode' => 'EXAM-T1', 'semestre_id' => $semestre1->id, 'trimestre_id' => $trimestreIdS1],
            
            // Semestre 2
            ['periode' => 'P3', 'semestre_id' => $semestre2->id, 'trimestre_id' => $trimestreIdS2],
            ['periode' => 'P4', 'semestre_id' => $semestre2->id, 'trimestre_id' => $trimestreIdS2],
            ['periode' => 'EXAM-T2', 'semestre_id' => $semestre2->id, 'trimestre_id' => $trimestreIdS2],
            ['periode' => 'P5', 'semestre_id' => $semestre2->id, 'trimestre_id' => $trimestreIdS2],
            ['periode' => 'P6', 'semestre_id' => $semestre2->id, 'trimestre_id' => $trimestreIdS2],
            ['periode' => 'EXAM-T3', 'semestre_id' => $semestre2->id, 'trimestre_id' => $trimestreIdS2],
        ];

        $created = [];

        foreach ($periodesACreer as $periodeData) {
            if (!self::exists($anneeScolaireId, $periodeData['periode'])) {
                $created[] = self::create([
                    'annee_scolaire_id' => $anneeScolaireId,
                    'trimestre_id' => $periodeData['trimestre_id'],
                    'semestre_id' => $periodeData['semestre_id'],
                    'periode' => $periodeData['periode'],
                    'statut' => self::STATUT_PLANIFIE,
                ]);
            }
        }

        return $created;
    }

    // ============================================
    // MÉTHODES D'INSTANCE
    // ============================================

    /**
     * Vérifier si la période peut être activée
     */
    public function canActivate(): bool
    {
        return $this->statut === self::STATUT_PLANIFIE && 
               $this->date_debut && 
               $this->date_fin;
    }

    /**
     * Vérifier si la période peut être clôturée
     */
    public function canCloturer(): bool
    {
        return $this->statut === self::STATUT_EN_COURS;
    }

    /**
     * Vérifier si la période peut être archivée
     */
    public function canArchiver(): bool
    {
        return $this->statut !== self::STATUT_EN_COURS;
    }

    /**
     * Activer la période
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
     * Clôturer la période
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
     * Archiver la période
     */
    public function archiver(): bool
    {
        if (!$this->canArchiver()) {
            return false;
        }
        
        $this->statut = self::STATUT_ARCHIVED;
        return $this->save();
    }

    /**
     * Restaurer la période (remettre en planifié)
     */
    public function restaurer(): bool
    {
        if ($this->statut !== self::STATUT_ARCHIVED) {
            return false;
        }
        
        $this->statut = self::STATUT_PLANIFIE;
        return $this->save();
    }

    /**
     * Obtenir les statistiques d'utilisation
     */
    public function getUtilisationStats(): array
    {
        return [
            'total_notes' => $this->notes()->count(),
            'total_bulletins' => $this->bulletins()->count(),
        ];
    }
}