<?php
// app/Models/Conduite.php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Conduite extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'conduites';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etablissement_id',
        'eleve_id',
        'periode_id',
        'note_conduite',
        'appreciation_conduite',
        'remarques_conduite',
        'saisie_par',
        'date_saisie',
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'etablissement_id' => 'integer',
        'eleve_id' => 'integer',
        'periode_id' => 'integer',
        'note_conduite' => 'decimal:2',
        'saisie_par' => 'integer',
        'date_saisie' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // CONSTANTES
    // ============================================

    /**
     * Appréciations de conduite
     */
    const APPRECIATION_A = 'A';
    const APPRECIATION_B = 'B';
    const APPRECIATION_C = 'C';
    const APPRECIATION_D = 'D';

    const APPRECIATIONS = [
        self::APPRECIATION_A => 'Excellent',
        self::APPRECIATION_B => 'Bien',
        self::APPRECIATION_C => 'Passable',
        self::APPRECIATION_D => 'Insuffisant',
    ];

    /**
     * Seuils pour les notes de conduite
     */
    const SEUILS_CONDUITE = [
        self::APPRECIATION_A => ['min' => 18, 'max' => 20],
        self::APPRECIATION_B => ['min' => 14, 'max' => 17.99],
        self::APPRECIATION_C => ['min' => 10, 'max' => 13.99],
        self::APPRECIATION_D => ['min' => 0, 'max' => 9.99],
    ];

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec l'établissement
     */
    public function etablissement(): BelongsTo
    {
        return $this->belongsTo(Etablissement::class);
    }

    /**
     * Relation avec l'élève
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    /**
     * Relation avec la période scolaire
     */
    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodesScolaire::class, 'periode_id');
    }

    /**
     * Relation avec l'utilisateur qui a saisi
     */
    public function saisiePar(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'saisie_par');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les conduites d'un élève
     */
    public function scopePourEleve($query, $eleveId)
    {
        return $query->where('eleve_id', $eleveId);
    }

    /**
     * Scope pour les conduites d'une période
     */
    public function scopePourPeriode($query, $periodeId)
    {
        return $query->where('periode_id', $periodeId);
    }

    /**
     * Scope pour les conduites d'une classe
     */
    public function scopePourClasse($query, $classeId)
    {
        return $query->whereHas('eleve', function($q) use ($classeId) {
            $q->where('classe_actuelle_id', $classeId);
        });
    }

    /**
     * Scope pour les conduites par appréciation
     */
    public function scopeAvecAppreciation($query, $appreciation)
    {
        return $query->where('appreciation_conduite', $appreciation);
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le libellé de l'appréciation
     */
    public function getAppreciationLibelleAttribute(): string
    {
        return self::APPRECIATIONS[$this->appreciation_conduite] ?? 'Non défini';
    }

    /**
     * Obtenir la couleur de l'appréciation
     */
    public function getAppreciationColorAttribute(): string
    {
        return match($this->appreciation_conduite) {
            self::APPRECIATION_A => 'success',
            self::APPRECIATION_B => 'primary',
            self::APPRECIATION_C => 'warning',
            self::APPRECIATION_D => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône de l'appréciation
     */
    public function getAppreciationIconAttribute(): string
    {
        return match($this->appreciation_conduite) {
            self::APPRECIATION_A => 'feather-star',
            self::APPRECIATION_B => 'feather-thumbs-up',
            self::APPRECIATION_C => 'feather-meh',
            self::APPRECIATION_D => 'feather-thumbs-down',
            default => 'feather-help-circle',
        };
    }

    /**
     * Obtenir le statut de la conduite
     */
    public function getStatutAttribute(): string
    {
        if ($this->note_conduite >= 18) return 'Très bonne conduite';
        if ($this->note_conduite >= 14) return 'Bonne conduite';
        if ($this->note_conduite >= 10) return 'Conduite acceptable';
        return 'Conduite à améliorer';
    }

    // ============================================
    // MÉTHODES STATIQUES
    // ============================================

    /**
     * Déterminer l'appréciation en fonction de la note
     */
    public static function determinerAppreciation(float $note): string
    {
        if ($note >= self::SEUILS_CONDUITE[self::APPRECIATION_A]['min']) {
            return self::APPRECIATION_A;
        }
        if ($note >= self::SEUILS_CONDUITE[self::APPRECIATION_B]['min']) {
            return self::APPRECIATION_B;
        }
        if ($note >= self::SEUILS_CONDUITE[self::APPRECIATION_C]['min']) {
            return self::APPRECIATION_C;
        }
        return self::APPRECIATION_D;
    }

    /**
     * Obtenir la note par défaut pour une appréciation
     */
    public static function getNoteParDefaut(string $appreciation): float
    {
        return match($appreciation) {
            self::APPRECIATION_A => 20,
            self::APPRECIATION_B => 16,
            self::APPRECIATION_C => 12,
            self::APPRECIATION_D => 8,
            default => 16,
        };
    }

    /**
     * Récupérer les statistiques de conduite pour une classe
     */
    public static function getStatistiquesClasse(int $classeId, int $periodeId): array
    {
        $conduites = self::where('periode_id', $periodeId)
            ->whereHas('eleve', function($q) use ($classeId) {
                $q->where('classe_actuelle_id', $classeId);
            })
            ->get();

        $stats = [
            'total' => $conduites->count(),
            'moyenne' => $conduites->avg('note_conduite'),
            'par_appreciation' => [
                'A' => $conduites->where('appreciation_conduite', self::APPRECIATION_A)->count(),
                'B' => $conduites->where('appreciation_conduite', self::APPRECIATION_B)->count(),
                'C' => $conduites->where('appreciation_conduite', self::APPRECIATION_C)->count(),
                'D' => $conduites->where('appreciation_conduite', self::APPRECIATION_D)->count(),
            ],
            'meilleure_note' => $conduites->max('note_conduite'),
            'moins_bonne_note' => $conduites->min('note_conduite'),
        ];

        return $stats;
    }

    // ============================================
    // MÉTHODES D'INSTANCE
    // ============================================

    /**
     * Mettre à jour l'appréciation en fonction de la note
     */
    public function miseAJourAppreciation(): void
    {
        $this->appreciation_conduite = self::determinerAppreciation($this->note_conduite);
        $this->save();
    }

    /**
     * Vérifier si la conduite est excellente
     */
    public function estExcellente(): bool
    {
        return $this->appreciation_conduite === self::APPRECIATION_A;
    }

    /**
     * Vérifier si la conduite est bonne
     */
    public function estBonne(): bool
    {
        return $this->appreciation_conduite === self::APPRECIATION_B;
    }

    /**
     * Vérifier si la conduite est passable
     */
    public function estPassable(): bool
    {
        return $this->appreciation_conduite === self::APPRECIATION_C;
    }

    /**
     * Vérifier si la conduite est insuffisante
     */
    public function estInsuffisante(): bool
    {
        return $this->appreciation_conduite === self::APPRECIATION_D;
    }

    /**
     * Obtenir le conseil personnalisé
     */
    public function getConseilAttribute(): string
    {
        return match($this->appreciation_conduite) {
            self::APPRECIATION_A => 'Félicitations ! Continuez à être un modèle pour vos camarades.',
            self::APPRECIATION_B => 'Bon comportement. Restez attentif et respectueux.',
            self::APPRECIATION_C => 'Des efforts sont nécessaires pour améliorer votre comportement.',
            self::APPRECIATION_D => 'Votre comportement doit changer. Respectez le règlement intérieur.',
            default => 'Continuez vos efforts.',
        };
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

        // Calcul automatique de l'appréciation avant sauvegarde
        static::saving(function ($conduite) {
            if ($conduite->isDirty('note_conduite')) {
                $conduite->appreciation_conduite = self::determinerAppreciation($conduite->note_conduite);
            }
        });

        // Ajouter l'établissement automatiquement
        static::creating(function ($conduite) {
            if (empty($conduite->etablissement_id) && $conduite->eleve) {
                $conduite->etablissement_id = $conduite->eleve->etablissement_id;
            }
            
            if (empty($conduite->date_saisie)) {
                $conduite->date_saisie = now();
            }
        });
    }
}