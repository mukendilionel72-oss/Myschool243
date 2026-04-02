<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FrScolaire extends Model
{
    use ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'frscolaire';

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
        'designation',
        'description',
        'montant',
        'devise_id',
        'type',
        'obligatoire',
        'classe_id',
        'type_tranche',
        'date_debut_tranche',
        'date_fin_tranche',
        'ordre_tranche',
        'annee_scolaire_id',
        'date_limite',
        'actif',
        'etablissement_id'
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'montant' => 'decimal:2',
        'devise_id' => 'integer',
        'obligatoire' => 'boolean',
        'classe_id' => 'integer',
        'date_debut_tranche' => 'date',
        'date_fin_tranche' => 'date',
        'ordre_tranche' => 'integer',
        'annee_scolaire_id' => 'integer',
        'date_limite' => 'date',
        'actif' => 'boolean',
        'etablissement_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $dates = [
        'date_debut_tranche',
        'date_fin_tranche',
        'date_limite',
        'created_at',
        'updated_at'
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    /**
     * Types de tranches
     */
    const TYPE_TRANCHE_UNIQUE = 'unique';
    const TYPE_TRANCHE_1 = 'tranche1';
    const TYPE_TRANCHE_2 = 'tranche2';
    const TYPE_TRANCHE_3 = 'tranche3';
    const TYPE_TRANCHE_4 = 'tranche4';
    const TYPE_TRANCHE_5 = 'tranche5';
    const TYPE_TRANCHE_6 = 'tranche6';
    const TYPE_TRANCHE_7 = 'tranche7';
    const TYPE_TRANCHE_8 = 'tranche8';
    const TYPE_TRANCHE_9 = 'tranche9';
    const TYPE_TRANCHE_10 = 'tranche10';

    const TYPES_TRANCHE = [
        self::TYPE_TRANCHE_UNIQUE => 'Unique',
        self::TYPE_TRANCHE_1 => 'Tranche 1',
        self::TYPE_TRANCHE_2 => 'Tranche 2',
        self::TYPE_TRANCHE_3 => 'Tranche 3',
        self::TYPE_TRANCHE_4 => 'Tranche 4',
        self::TYPE_TRANCHE_5 => 'Tranche 5',
        self::TYPE_TRANCHE_6 => 'Tranche 6',
        self::TYPE_TRANCHE_7 => 'Tranche 7',
        self::TYPE_TRANCHE_8 => 'Tranche 8',
        self::TYPE_TRANCHE_9 => 'Tranche 9',
        self::TYPE_TRANCHE_10 => 'Tranche 10',
    ];

    /**
     * Types de frais
     */
    const TYPE_MENSUEL = 'mensuel';
    const TYPE_TRIMESTRIEL = 'trimestriel';
    const TYPE_ANNUEL = 'annuel';
    const TYPE_JOURNALIER = 'journalier';
    const TYPE_PONCTUEL = 'ponctuel';

    const TYPES = [
        self::TYPE_MENSUEL => 'Mensuel',
        self::TYPE_TRIMESTRIEL => 'Trimestriel',
        self::TYPE_ANNUEL => 'Annuel',
        self::TYPE_JOURNALIER => 'Journalier',
        self::TYPE_PONCTUEL => 'Ponctuel',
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
     * Alias pour compatibilité
     */
    public function annees_scolaire(): BelongsTo
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    /**
     * Relation avec la classe
     */
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    /**
     * Relation avec la devise
     */
    public function devise(): BelongsTo
    {
        return $this->belongsTo(Devise::class, 'devise_id');
    }

    /**
     * Relation avec l'établissement
     */
    public function etablissement(): BelongsTo
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    /**
     * Relation avec les paiements
     */
    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class, 'frais_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour filtrer par classe
     */
    public function scopePourClasse($query, $classeId)
    {
        return $query->where('classe_id', $classeId);
    }

    /**
     * Scope pour filtrer par année scolaire
     */
    public function scopePourAnneeScolaire($query, $anneeScolaireId)
    {
        return $query->where('annee_scolaire_id', $anneeScolaireId);
    }

    /**
     * Scope pour filtrer par établissement
     */
    public function scopePourEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour filtrer les frais actifs
     */
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    /**
     * Scope pour filtrer les frais inactifs
     */
    public function scopeInactif($query)
    {
        return $query->where('actif', false);
    }

    /**
     * Scope pour filtrer les frais obligatoires
     */
    public function scopeObligatoire($query)
    {
        return $query->where('obligatoire', true);
    }

    /**
     * Scope pour filtrer les frais optionnels
     */
    public function scopeOptionnel($query)
    {
        return $query->where('obligatoire', false);
    }

    /**
     * Scope pour filtrer par type de frais
     */
    public function scopeDeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour les frais mensuels
     */
    public function scopeMensuels($query)
    {
        return $query->where('type', self::TYPE_MENSUEL);
    }

    /**
     * Scope pour les frais trimestriels
     */
    public function scopeTrimestriels($query)
    {
        return $query->where('type', self::TYPE_TRIMESTRIEL);
    }

    /**
     * Scope pour les frais annuels
     */
    public function scopeAnnuels($query)
    {
        return $query->where('type', self::TYPE_ANNUEL);
    }

    /**
     * Scope pour filtrer par type de tranche
     */
    public function scopeDeTypeTranche($query, $typeTranche)
    {
        return $query->where('type_tranche', $typeTranche);
    }

    /**
     * Scope pour les frais avec tranches (non uniques)
     */
    public function scopeAvecTranches($query)
    {
        return $query->where('type_tranche', '!=', self::TYPE_TRANCHE_UNIQUE)
                     ->whereNotNull('type_tranche');
    }

    /**
     * Scope pour les frais uniques (sans tranche)
     */
    public function scopeUniques($query)
    {
        return $query->where('type_tranche', self::TYPE_TRANCHE_UNIQUE);
    }

    /**
     * Scope pour les tranches en cours (date actuelle entre début et fin)
     */
    public function scopeTrancheEnCours($query)
    {
        $today = now()->toDateString();
        return $query->whereNotNull('date_debut_tranche')
                     ->whereNotNull('date_fin_tranche')
                     ->where('date_debut_tranche', '<=', $today)
                     ->where('date_fin_tranche', '>=', $today);
    }

    /**
     * Scope pour les tranches expirées (date fin dépassée)
     */
    public function scopeTrancheExpiree($query)
    {
        $today = now()->toDateString();
        return $query->whereNotNull('date_fin_tranche')
                     ->where('date_fin_tranche', '<', $today);
    }

    /**
     * Scope pour les tranches à venir
     */
    public function scopeTrancheAVenir($query)
    {
        $today = now()->toDateString();
        return $query->whereNotNull('date_debut_tranche')
                     ->where('date_debut_tranche', '>', $today);
    }

    /**
     * Scope pour les frais avec date limite proche (dans les X jours)
     */
    public function scopeDateLimiteProche($query, $jours = 7)
    {
        $today = now()->toDateString();
        $limit = now()->addDays($jours)->toDateString();
        
        return $query->whereNotNull('date_limite')
                     ->whereBetween('date_limite', [$today, $limit]);
    }

    /**
     * Scope pour les frais avec date limite dépassée
     */
    public function scopeDateLimiteDepassee($query)
    {
        $today = now()->toDateString();
        return $query->whereNotNull('date_limite')
                     ->where('date_limite', '<', $today);
    }

    /**
     * Scope pour filtrer par établissement (alias)
     */
    public function scopeDeLEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le libellé du type de frais
     */
    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /**
     * Obtenir le libellé du type de tranche
     */
    public function getTypeTrancheLibelleAttribute(): string
    {
        return self::TYPES_TRANCHE[$this->type_tranche] ?? $this->type_tranche;
    }

    /**
     * Alias pour compatibilité
     */
    public function getTypeTrancheLibelle(): string
    {
        return $this->type_tranche_libelle;
    }

    /**
     * Obtenir la période de la tranche formatée
     */
    public function getPeriodeTrancheAttribute(): string
    {
        if (!$this->estUneTranche() || !$this->date_debut_tranche || !$this->date_fin_tranche) {
            return '-';
        }
        
        return Carbon::parse($this->date_debut_tranche)->format('d/m/Y') . ' - ' . 
               Carbon::parse($this->date_fin_tranche)->format('d/m/Y');
    }

    /**
     * Obtenir le statut de la tranche
     */
    public function getStatutTrancheAttribute(): array
    {
        if (!$this->estUneTranche()) {
            return [
                'code' => 'non_applicable',
                'libelle' => 'Non applicable',
                'color' => 'secondary'
            ];
        }
        
        if ($this->trancheEstExpiree()) {
            return [
                'code' => 'expiree',
                'libelle' => 'Expirée',
                'color' => 'danger'
            ];
        }
        
        if ($this->trancheEstEnCours()) {
            return [
                'code' => 'en_cours',
                'libelle' => 'En cours',
                'color' => 'success'
            ];
        }
        
        if ($this->trancheEstAVenir()) {
            return [
                'code' => 'a_venir',
                'libelle' => 'À venir',
                'color' => 'warning'
            ];
        }
        
        return [
            'code' => 'inconnu',
            'libelle' => 'Inconnu',
            'color' => 'secondary'
        ];
    }

    /**
     * Obtenir la couleur du badge pour le type
     */
    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            self::TYPE_MENSUEL => 'info',
            self::TYPE_TRIMESTRIEL => 'primary',
            self::TYPE_ANNUEL => 'success',
            self::TYPE_JOURNALIER => 'warning',
            self::TYPE_PONCTUEL => 'secondary',
            default => 'secondary',
        };
    }

    /**
     * Vérifie si le frais est obligatoire
     */
    public function getEstObligatoireAttribute(): bool
    {
        return $this->obligatoire == true;
    }

    /**
     * Vérifie si le frais est actif
     */
    public function getEstActifAttribute(): bool
    {
        return $this->actif == true;
    }

    /**
     * Formate le montant avec la devise
     */
    public function getMontantFormateAttribute(): string
    {
        $symbole = $this->devise ? $this->devise->symbole : ($this->devise?->code ?? 'FC');
        return number_format($this->montant, 0, ',', ' ') . ' ' . $symbole;
    }

    /**
     * Alias pour compatibilité
     */
    public function montantFormate(): string
    {
        return $this->montant_formate;
    }

    /**
     * Obtenir le nombre de paiements effectués pour ce frais
     */
    public function getNombrePaiementsAttribute(): int
    {
        return $this->paiements()->count();
    }

    /**
     * Obtenir le montant total payé pour ce frais
     */
    public function getTotalPayeAttribute(): float
    {
        return $this->paiements()->sum('montant_paye');
    }

    /**
     * Obtenir le pourcentage de recouvrement
     */
    public function getPourcentageRecouvrementAttribute(): float
    {
        if ($this->montant <= 0) {
            return 0;
        }
        
        $totalPaye = $this->total_paye;
        return round(($totalPaye / $this->montant) * 100, 2);
    }

    /**
     * Vérifie si le frais a des tranches
     */
    public function getADesTranchesAttribute(): bool
    {
        return $this->estUneTranche();
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Vérifie si le frais est une tranche
     */
    public function estUneTranche(): bool
    {
        return $this->type_tranche !== null && $this->type_tranche !== self::TYPE_TRANCHE_UNIQUE;
    }

    /**
     * Vérifie si la tranche est en cours
     */
    public function trancheEstEnCours(): bool
    {
        if (!$this->estUneTranche() || !$this->date_debut_tranche || !$this->date_fin_tranche) {
            return false;
        }
        
        $today = now()->toDateString();
        return $this->date_debut_tranche <= $today && $this->date_fin_tranche >= $today;
    }

    /**
     * Vérifie si la tranche est expirée
     */
    public function trancheEstExpiree(): bool
    {
        if (!$this->estUneTranche() || !$this->date_fin_tranche) {
            return false;
        }
        
        return $this->date_fin_tranche < now()->toDateString();
    }

    /**
     * Vérifie si la tranche est à venir
     */
    public function trancheEstAVenir(): bool
    {
        if (!$this->estUneTranche() || !$this->date_debut_tranche) {
            return false;
        }
        
        return $this->date_debut_tranche > now()->toDateString();
    }

    /**
     * Calcule le nombre de jours restants pour payer la tranche
     */
    public function joursRestants(): ?int
    {
        if (!$this->estUneTranche() || $this->trancheEstExpiree() || !$this->date_fin_tranche) {
            return null;
        }
        
        $today = now()->startOfDay();
        $dateFin = Carbon::parse($this->date_fin_tranche)->startOfDay();
        
        return max(0, $today->diffInDays($dateFin, false));
    }

    /**
     * Calcule le nombre de jours de retard si la tranche est expirée
     */
    public function joursRetard(): ?int
    {
        if (!$this->estUneTranche() || !$this->trancheEstExpiree() || !$this->date_fin_tranche) {
            return null;
        }
        
        $today = now()->startOfDay();
        $dateFin = Carbon::parse($this->date_fin_tranche)->startOfDay();
        
        return $dateFin->diffInDays($today, false);
    }

    /**
     * Obtenir les statistiques de paiement pour ce frais
     */
    public function getStatistiquesPaiements(): array
    {
        $paiements = $this->paiements;
        
        return [
            'total_paiements' => $paiements->count(),
            'montant_total' => $paiements->sum('montant_paye'),
            'paiements_complets' => $paiements->where('statut', Paiement::STATUT_COMPLET)->count(),
            'paiements_partiels' => $paiements->where('statut', Paiement::STATUT_PARTIEL)->count(),
            'paiements_annules' => $paiements->where('statut', Paiement::STATUT_ANNULE)->count(),
            'taux_recouvrement' => $this->pourcentage_recouvrement,
        ];
    }

    /**
     * Activer le frais
     */
    public function activer(): bool
    {
        $this->actif = true;
        return $this->save();
    }

    /**
     * Désactiver le frais
     */
    public function desactiver(): bool
    {
        $this->actif = false;
        return $this->save();
    }

    // ============================================
    // MÉTHODES STATIQUES
    // ============================================

    /**
     * Récupère la liste des types de tranches disponibles
     */
    public static function getTypesTranche(): array
    {
        return self::TYPES_TRANCHE;
    }

    /**
     * Récupère la liste des types de frais disponibles
     */
    public static function getTypes(): array
    {
        return self::TYPES;
    }

    /**
     * Obtenir les frais pour une classe spécifique
     */
    public static function getPourClasse(int $classeId, ?int $anneeScolaireId = null)
    {
        $query = self::where('classe_id', $classeId)
                     ->orWhereNull('classe_id')
                     ->actif();
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }
        
        return $query->orderBy('ordre_tranche')->get();
    }

    /**
     * Obtenir les statistiques globales des frais
     */
    public static function statsGlobales(int $etablissementId, ?int $anneeScolaireId = null): array
    {
        $query = self::where('etablissement_id', $etablissementId);
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        $totalFrais = $query->count();
        $fraisActifs = $query->clone()->where('actif', true)->count();
        $fraisObligatoires = $query->clone()->where('obligatoire', true)->count();
        
        $montantTotal = $query->clone()->sum('montant');
        
        $parType = $query->clone()
            ->selectRaw('type, COUNT(*) as total, SUM(montant) as montant_total')
            ->groupBy('type')
            ->get()
            ->keyBy('type')
            ->toArray();

        return [
            'total_frais' => $totalFrais,
            'frais_actifs' => $fraisActifs,
            'frais_inactifs' => $totalFrais - $fraisActifs,
            'frais_obligatoires' => $fraisObligatoires,
            'frais_optionnels' => $totalFrais - $fraisObligatoires,
            'montant_total' => $montantTotal,
            'par_type' => $parType,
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

        // Validation avant sauvegarde
        static::saving(function ($frais) {
            // Si c'est une tranche, les dates sont requises
            if ($frais->estUneTranche()) {
                if (empty($frais->date_debut_tranche) || empty($frais->date_fin_tranche)) {
                    throw new \Exception('Les dates de début et fin sont requises pour une tranche.');
                }
                if ($frais->date_debut_tranche > $frais->date_fin_tranche) {
                    throw new \Exception('La date de début doit être antérieure à la date de fin.');
                }
                // Si ordre_tranche est vide, on le calcule automatiquement
                if (empty($frais->ordre_tranche) && $frais->type_tranche) {
                    $frais->ordre_tranche = (int) filter_var($frais->type_tranche, FILTER_SANITIZE_NUMBER_INT);
                }
            }
            
            // Si c'est un frais unique, pas de dates de tranche
            if ($frais->type_tranche === self::TYPE_TRANCHE_UNIQUE) {
                $frais->date_debut_tranche = null;
                $frais->date_fin_tranche = null;
                $frais->ordre_tranche = null;
            }
            
            return true;
        });

        // Générer automatiquement l'ordre_tranche après création
        static::created(function ($frais) {
            if ($frais->estUneTranche() && empty($frais->ordre_tranche) && $frais->type_tranche) {
                $ordre = (int) filter_var($frais->type_tranche, FILTER_SANITIZE_NUMBER_INT);
                $frais->ordre_tranche = $ordre;
                $frais->saveQuietly();
            }
        });
    }
}