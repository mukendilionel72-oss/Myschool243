<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    use ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'paiements';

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
        'eleve_id',
        'frais_id',
        'montant_paye',
        'reste_a_payer',
        'devise_id',
        'date_paiement',
        'mode_paiement', // 👈 NOUVEAU CHAMP
        'numero_transaction', // 👈 NOUVEAU CHAMP
        'statut',
        'motif',
        'annee_scolaire_id',
        'etablissement_id',
        'batch_id', // 👈 NOUVEAU CHAMP (pour paiements multiples)
        'mois_concerne', // 👈 NOUVEAU CHAMP
        'created_at',
        'updated_at'
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
  protected $casts = [
    'eleve_id' => 'integer',
    'frais_id' => 'integer',
    'montant_paye' => 'float', 
    'reste_a_payer' => 'float',
    'devise_id' => 'integer',
    'date_paiement' => 'datetime',
    'annee_scolaire_id' => 'integer',
    'etablissement_id' => 'integer',
    'created_at' => 'datetime',
    'updated_at' => 'datetime'
];

    protected $dates = [
        'date_paiement',
        'created_at',
        'updated_at'
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    // Statuts de paiement
    const STATUT_COMPLET = 'complet';
    const STATUT_PARTIEL = 'partiel';
    const STATUT_ANNULE = 'annule';
    const STATUT_EN_RETARD = 'en_retard';
    const STATUT_EN_ATTENTE = 'en_attente'; // 👈 NOUVEAU

    const STATUTS = [
        self::STATUT_COMPLET => 'Complet',
        self::STATUT_PARTIEL => 'Partiel',
        self::STATUT_ANNULE => 'Annulé',
        self::STATUT_EN_RETARD => 'En retard',
        self::STATUT_EN_ATTENTE => 'En attente',
    ];

    // Modes de paiement
    const MODE_CASH = 'cash';
    const MODE_MOBILE_MONEY = 'mobile_money';
    const MODE_VIREMENT = 'virement';
    const MODE_CHEQUE = 'cheque';
    const MODE_CARTE = 'carte'; // 👈 NOUVEAU

    const MODES_PAIEMENT = [
        self::MODE_CASH => 'Espèces',
        self::MODE_MOBILE_MONEY => 'Mobile Money',
        self::MODE_VIREMENT => 'Virement bancaire',
        self::MODE_CHEQUE => 'Chèque',
        self::MODE_CARTE => 'Carte bancaire',
    ];

    // Mois (pour paiements mensuels)
    const MOIS = [
        '01' => 'Janvier',
        '02' => 'Février',
        '03' => 'Mars',
        '04' => 'Avril',
        '05' => 'Mai',
        '06' => 'Juin',
        '07' => 'Juillet',
        '08' => 'Août',
        '09' => 'Septembre',
        '10' => 'Octobre',
        '11' => 'Novembre',
        '12' => 'Décembre',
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
     * Relation avec la devise
     */
    public function devise(): BelongsTo
    {
        return $this->belongsTo(Devise::class, 'devise_id');
    }

    /**
     * Relation avec l'élève
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    /**
     * Relation avec l'établissement
     */
    public function etablissement(): BelongsTo
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    /**
     * Relation avec le frais scolaire
     */
    public function frscolaire(): BelongsTo
    {
        return $this->belongsTo(FrScolaire::class, 'frais_id');
    }

    /**
     * Alias pour la relation frscolaire
     */
    public function frais(): BelongsTo
    {
        return $this->belongsTo(FrScolaire::class, 'frais_id');
    }

    // ============================================
    // RELATIONS INDIRECTES
    // ============================================

    /**
     * Obtenir l'inscription de l'élève
     */
    public function inscription()
    {
        return $this->eleve?->inscription;
    }

    /**
     * Obtenir la classe de l'élève
     */
    public function classe()
    {
        return $this->eleve?->classe_actuelle;
    }

    /**
     * Obtenir la personne de l'élève
     */
    public function personne()
    {
        return $this->eleve?->personne;
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour filtrer par élève
     */
    public function scopePourEleve($query, $eleveId)
    {
        return $query->where('eleve_id', $eleveId);
    }

    /**
     * Scope pour filtrer par établissement
     */
    public function scopePourEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour filtrer par année scolaire
     */
    public function scopePourAnneeScolaire($query, $anneeScolaireId)
    {
        return $query->where('annee_scolaire_id', $anneeScolaireId);
    }

    /**
     * Scope pour filtrer par frais
     */
    public function scopePourFrais($query, $fraisId)
    {
        return $query->where('frais_id', $fraisId);
    }

    /**
     * Scope pour filtrer par statut
     */
    public function scopeAvecStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour les paiements complets
     */
    public function scopeComplets($query)
    {
        return $query->where('statut', self::STATUT_COMPLET);
    }

    /**
     * Scope pour les paiements partiels
     */
    public function scopePartiels($query)
    {
        return $query->where('statut', self::STATUT_PARTIEL);
    }

    /**
     * Scope pour les paiements en retard
     */
    public function scopeEnRetard($query)
    {
        return $query->where('statut', self::STATUT_EN_RETARD);
    }

    /**
     * Scope pour les paiements en attente
     */
    public function scopeEnAttente($query)
    {
        return $query->where('statut', self::STATUT_EN_ATTENTE);
    }

    /**
     * Scope pour les paiements annulés
     */
    public function scopeAnnules($query)
    {
        return $query->where('statut', self::STATUT_ANNULE);
    }

    /**
     * Scope pour filtrer par mode de paiement
     */
    public function scopeAvecMode($query, $mode)
    {
        return $query->where('mode_paiement', $mode);
    }

    /**
     * Scope pour les paiements en espèces
     */
    public function scopeEnEspeces($query)
    {
        return $query->where('mode_paiement', self::MODE_CASH);
    }

    /**
     * Scope pour les paiements Mobile Money
     */
    public function scopeMobileMoney($query)
    {
        return $query->where('mode_paiement', self::MODE_MOBILE_MONEY);
    }

    /**
     * Scope pour les paiements par virement
     */
    public function scopeVirements($query)
    {
        return $query->where('mode_paiement', self::MODE_VIREMENT);
    }

    /**
     * Scope pour filtrer par mois concerné
     */
    public function scopePourMois($query, $mois)
    {
        return $query->where('mois_concerne', $mois);
    }

    /**
     * Scope pour filtrer par batch (paiements multiples)
     */
    public function scopePourBatch($query, $batchId)
    {
        return $query->where('batch_id', $batchId);
    }

    /**
     * Scope pour les paiements entre deux dates
     */
    public function scopeEntreDates($query, $debut, $fin)
    {
        return $query->whereBetween('date_paiement', [$debut, $fin]);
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
     * Obtenir le libellé du statut
     */
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Obtenir la couleur du badge pour le statut
     */
    public function getStatutColorAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_COMPLET => 'success',
            self::STATUT_PARTIEL => 'warning',
            self::STATUT_ANNULE => 'danger',
            self::STATUT_EN_RETARD => 'danger',
            self::STATUT_EN_ATTENTE => 'info',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône du statut
     */
    public function getStatutIconAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_COMPLET => 'feather-check-circle',
            self::STATUT_PARTIEL => 'feather-clock',
            self::STATUT_ANNULE => 'feather-x-circle',
            self::STATUT_EN_RETARD => 'feather-alert-triangle',
            self::STATUT_EN_ATTENTE => 'feather-hourglass',
            default => 'feather-help-circle',
        };
    }

    /**
     * Obtenir le libellé du mode de paiement
     */
    public function getModeLibelleAttribute(): string
    {
        return self::MODES_PAIEMENT[$this->mode_paiement] ?? $this->mode_paiement;
    }

    /**
     * Obtenir le libellé du mois concerné
     */
    public function getMoisLibelleAttribute(): ?string
    {
        if (!$this->mois_concerne) {
            return null;
        }
        
        $mois = str_pad($this->mois_concerne, 2, '0', STR_PAD_LEFT);
        return self::MOIS[$mois] ?? $this->mois_concerne;
    }

    /**
     * Vérifie si le paiement est complet
     */
    public function estComplet(): bool
    {
        return $this->statut === self::STATUT_COMPLET;
    }

    /**
     * Vérifie si le paiement est partiel
     */
    public function estPartiel(): bool
    {
        return $this->statut === self::STATUT_PARTIEL;
    }

    /**
     * Vérifie si le paiement est annulé
     */
    public function estAnnule(): bool
    {
        return $this->statut === self::STATUT_ANNULE;
    }

    /**
     * Vérifie si le paiement est en retard
     */
    public function estEnRetard(): bool
    {
        return $this->statut === self::STATUT_EN_RETARD;
    }

    /**
     * Vérifie si le paiement est en attente
     */
    public function estEnAttente(): bool
    {
        return $this->statut === self::STATUT_EN_ATTENTE;
    }

    /**
     * Formate le montant payé avec la devise
     */
    public function getMontantPayeFormateAttribute(): string
    {
        $symbole = $this->devise ? $this->devise->symbole : ($this->devise?->code ?? 'FC');
        return number_format($this->montant_paye, 0, ',', ' ') . ' ' . $symbole;
    }

    /**
     * Alias pour compatibilité
     */
    public function montantPayeFormate(): string
    {
        return $this->montant_paye_formate;
    }

    /**
     * Formate le reste à payer avec la devise
     */
    public function getResteAPayerFormateAttribute(): string
    {
        if ($this->reste_a_payer === null) {
            return '-';
        }
        $symbole = $this->devise ? $this->devise->symbole : ($this->devise?->code ?? 'FC');
        return number_format($this->reste_a_payer, 0, ',', ' ') . ' ' . $symbole;
    }

    /**
     * Alias pour compatibilité
     */
    public function resteAPayerFormate(): string
    {
        return $this->reste_a_payer_formate;
    }

    /**
     * Obtenir le nom complet de l'élève
     */
    public function getEleveNomAttribute(): ?string
    {
        return $this->eleve?->personne?->nom_complet;
    }

    /**
     * Obtenir le matricule de l'élève
     */
    public function getEleveMatriculeAttribute(): ?string
    {
        return $this->eleve?->matricule;
    }

    /**
     * Obtenir le nom du frais
     */
    public function getFraisNomAttribute(): ?string
    {
        return $this->frscolaire?->designation;
    }

    /**
     * Obtenir le montant total du frais
     */
    public function getFraisMontantAttribute(): ?float
    {
        return $this->frscolaire?->montant;
    }

    /**
     * Obtenir le pourcentage payé
     */
    public function getPourcentagePayeAttribute(): ?float
    {
        if (!$this->frais_montant || $this->frais_montant <= 0) {
            return null;
        }
        
        return round(($this->montant_paye / $this->frais_montant) * 100, 2);
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Calcule le montant restant à payer
     */
    public function calculerResteAPayer(): ?float
    {
        if ($this->frais_id && $this->frscolaire) {
            return max(0, $this->frscolaire->montant - $this->montant_paye);
        }
        return $this->reste_a_payer;
    }

    /**
     * Met à jour le statut en fonction du montant payé
     */
    public function mettreAJourStatut(): void
    {
        if ($this->frais_id && $this->frscolaire) {
            if ($this->montant_paye >= $this->frscolaire->montant) {
                $this->statut = self::STATUT_COMPLET;
                $this->reste_a_payer = 0;
            } else {
                $this->statut = self::STATUT_PARTIEL;
                $this->reste_a_payer = $this->frscolaire->montant - $this->montant_paye;
            }
            $this->saveQuietly();
        }
    }

    /**
     * Annuler le paiement
     */
    public function annuler(?string $motif = null): bool
    {
        if ($this->statut === self::STATUT_ANNULE) {
            return false;
        }

        $this->statut = self::STATUT_ANNULE;
        if ($motif) {
            $this->motif = $motif;
        }
        
        return $this->save();
    }

    /**
     * Valider le paiement (passer de en_attente à complet/partiel)
     */
    public function valider(): bool
    {
        if ($this->statut !== self::STATUT_EN_ATTENTE) {
            return false;
        }

        if ($this->frais_id && $this->frscolaire) {
            if ($this->montant_paye >= $this->frscolaire->montant) {
                $this->statut = self::STATUT_COMPLET;
                $this->reste_a_payer = 0;
            } else {
                $this->statut = self::STATUT_PARTIEL;
                $this->reste_a_payer = $this->frscolaire->montant - $this->montant_paye;
            }
        } else {
            $this->statut = self::STATUT_COMPLET;
        }
        
        return $this->save();
    }

    /**
     * Obtenir les statistiques de paiement pour un élève
     */
    public static function statsPourEleve(int $eleveId, ?int $anneeScolaireId = null): array
    {
        $query = self::where('eleve_id', $eleveId);
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        $totalPaye = $query->sum('montant_paye');
        $totalDu = FrScolaire::whereHas('classe', function($q) use ($eleveId) {
            $q->whereHas('eleves', function($sub) use ($eleveId) {
                $sub->where('id', $eleveId);
            });
        })->sum('montant');

        $paiements = $query->get();
        
        return [
            'total_paye' => $totalPaye,
            'total_du' => $totalDu,
            'solde' => $totalDu - $totalPaye,
            'taux_paiement' => $totalDu > 0 ? round(($totalPaye / $totalDu) * 100, 2) : 0,
            'nombre_paiements' => $paiements->count(),
            'paiements_complets' => $paiements->where('statut', self::STATUT_COMPLET)->count(),
            'paiements_partiels' => $paiements->where('statut', self::STATUT_PARTIEL)->count(),
        ];
    }

    /**
     * Obtenir les statistiques globales pour un établissement
     */
    public static function statsGlobales(int $etablissementId, ?int $anneeScolaireId = null): array
    {
        $query = self::where('etablissement_id', $etablissementId);
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        $totalPaye = $query->sum('montant_paye');
        $nombrePaiements = $query->count();
        
        $parMois = $query->clone()
            ->selectRaw('MONTH(date_paiement) as mois, COUNT(*) as total, SUM(montant_paye) as total_montant')
            ->groupBy('mois')
            ->get()
            ->keyBy('mois')
            ->toArray();

        $parMode = $query->clone()
            ->selectRaw('mode_paiement, COUNT(*) as total, SUM(montant_paye) as total_montant')
            ->groupBy('mode_paiement')
            ->get()
            ->keyBy('mode_paiement')
            ->toArray();

        return [
            'total_paye' => $totalPaye,
            'nombre_paiements' => $nombrePaiements,
            'moyenne_paiement' => $nombrePaiements > 0 ? round($totalPaye / $nombrePaiements, 2) : 0,
            'par_mois' => $parMois,
            'par_mode' => $parMode,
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

        // Avant création, définir l'établissement depuis l'élève si non fourni
        static::creating(function ($paiement) {
            /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth();
            
            if (!$paiement->etablissement_id && $paiement->eleve_id) {
                $eleve = Eleve::with('inscription')->find($paiement->eleve_id);
                if ($eleve && $eleve->inscription) {
                    $paiement->etablissement_id = $eleve->inscription->etablissement_id;
                }
            }

            // Si toujours pas d'établissement, essayer via l'utilisateur connecté
            if (empty($paiement->etablissement_id) && $auth->check()) {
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
                        $paiement->etablissement_id = $user->personne->etablissement_id;
                    } elseif ($user->enseignant_id) {
                        if (method_exists($user, 'enseignant') && $user->enseignant) {
                            $paiement->etablissement_id = $user->enseignant->etablissement_id;
                        }
                    }
                }
            }

            // Définir la date de paiement si non fournie
            if (!$paiement->date_paiement) {
                $paiement->date_paiement = now();
            }

            // Calcul automatique du reste à payer
            if ($paiement->frais_id && !$paiement->reste_a_payer) {
                $frais = FrScolaire::find($paiement->frais_id);
                if ($frais) {
                    $paiement->reste_a_payer = max(0, $frais->montant - $paiement->montant_paye);
                    
                    // Définir le statut automatiquement si non défini
                    if (!$paiement->statut) {
                        if ($paiement->montant_paye >= $frais->montant) {
                            $paiement->statut = self::STATUT_COMPLET;
                        } else {
                            $paiement->statut = self::STATUT_PARTIEL;
                        }
                    }
                }
            }

            // Si pas de frais, statut complet par défaut
            if (!$paiement->frais_id && !$paiement->statut) {
                $paiement->statut = self::STATUT_COMPLET;
            }
        });

        // Après création, mettre à jour le statut si nécessaire
        static::created(function ($paiement) {
            if ($paiement->frais_id && !$paiement->reste_a_payer) {
                $paiement->mettreAJourStatut();
            }
        });

        // Avant mise à jour, vérifier la cohérence
        static::updating(function ($paiement) {
            // Empêcher de modifier un paiement annulé
            if ($paiement->getOriginal('statut') === self::STATUT_ANNULE) {
                throw new \Exception('Impossible de modifier un paiement annulé.');
            }
        });
    }
}