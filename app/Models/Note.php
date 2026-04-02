<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    use ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'notes';

    /**
     * Activer les timestamps.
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
        'eleve_id',
        'cours_id',
        'type_evaluation_id',
        'periode_id',
        'semestre_id', // 👈 NOUVEAU CHAMP
        'trimestre_id', // 👈 NOUVEAU CHAMP
        'valeur',
        'valeur_sur',
        'coefficient',
        'date_evaluation',
        'date_saisie',
        'saisie_par',
        'statut',
        'remarque', // 👈 NOUVEAU CHAMP
        'created_at',
        'updated_at'
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'etablissement_id' => 'integer',
        'eleve_id' => 'integer',
        'cours_id' => 'integer',
        'type_evaluation_id' => 'integer',
        'periode_id' => 'integer',
        'semestre_id' => 'integer',
        'trimestre_id' => 'integer',
        'valeur' => 'decimal:2',
        'valeur_sur' => 'decimal:2',
        'coefficient' => 'decimal:2',
        'date_evaluation' => 'date',
        'date_saisie' => 'datetime',
        'saisie_par' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    const STATUT_BROUILLON = 'brouillon';
    const STATUT_VALIDE = 'valide';
    const STATUT_CORRIGE = 'corrige';
    const STATUT_ANNULE = 'annule';

    const STATUTS = [
        self::STATUT_BROUILLON => 'Brouillon',
        self::STATUT_VALIDE => 'Validée',
        self::STATUT_CORRIGE => 'Corrigée',
        self::STATUT_ANNULE => 'Annulée',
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
     * Relation avec l'élève
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    /**
     * Relation avec le cours (corrigé: cour -> cours)
     */
    public function cours(): BelongsTo
    {
        return $this->belongsTo(Cour::class, 'cours_id');
    }

    /**
     * Relation avec le type d'évaluation
     */
    public function typeEvaluation(): BelongsTo
    {
        return $this->belongsTo(TypeEvaluation::class, 'type_evaluation_id');
    }

    /**
     * Relation avec la période scolaire
     */
    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodesScolaire::class, 'periode_id');
    }

    /**
     * Relation avec le semestre
     */
    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class, 'semestre_id');
    }

    /**
     * Relation avec le trimestre
     */
    public function trimestre(): BelongsTo
    {
        return $this->belongsTo(Trimestre::class, 'trimestre_id');
    }

    /**
     * Relation avec l'utilisateur qui a saisi la note
     */
    public function saisiePar(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'saisie_par');
    }

    // ============================================
    // RELATIONS INDIRECTES (via cours)
    // ============================================

    /**
     * Obtenir la matière via le cours
     */
    public function matiere()
    {
        return $this->cours?->matiere();
    }

    /**
     * Obtenir la classe via le cours
     */
    public function classe()
    {
        return $this->cours?->classe();
    }

    /**
     * Obtenir l'enseignant via le cours
     */
    public function enseignant()
    {
        return $this->cours?->enseignant();
    }

    /**
     * Obtenir l'année scolaire via la période
     */
    public function anneeScolaire()
    {
        return $this->periode?->anneeScolaire();
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les notes d'un élève spécifique
     */
    public function scopeForEleve($query, $eleveId)
    {
        return $query->where('eleve_id', $eleveId);
    }

    /**
     * Scope pour les notes d'un cours spécifique
     */
    public function scopeForCours($query, $coursId)
    {
        return $query->where('cours_id', $coursId);
    }

    /**
     * Scope pour les notes d'une période spécifique
     */
    public function scopeForPeriode($query, $periodeId)
    {
        return $query->where('periode_id', $periodeId);
    }

    /**
     * Scope pour les notes d'un semestre spécifique
     */
    public function scopeForSemestre($query, $semestreId)
    {
        return $query->where('semestre_id', $semestreId);
    }

    /**
     * Scope pour les notes d'un trimestre spécifique
     */
    public function scopeForTrimestre($query, $trimestreId)
    {
        return $query->where('trimestre_id', $trimestreId);
    }

    /**
     * Scope pour les notes d'une année scolaire
     */
    public function scopeForAnneeScolaire($query, $anneeScolaireId)
    {
        return $query->whereHas('periode', function($q) use ($anneeScolaireId) {
            $q->where('annee_scolaire_id', $anneeScolaireId);
        });
    }

    /**
     * Scope pour les notes d'une classe
     */
    public function scopeForClasse($query, $classeId)
    {
        return $query->whereHas('cours', function($q) use ($classeId) {
            $q->where('classe_id', $classeId);
        });
    }

    /**
     * Scope pour les notes d'une matière
     */
    public function scopeForMatiere($query, $matiereId)
    {
        return $query->whereHas('cours', function($q) use ($matiereId) {
            $q->where('matiere_id', $matiereId);
        });
    }

    /**
     * Scope pour les notes d'un type d'évaluation
     */
    public function scopeOfType($query, $typeEvaluationId)
    {
        return $query->where('type_evaluation_id', $typeEvaluationId);
    }

    /**
     * Scope pour les notes d'un établissement
     */
    public function scopeForEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour les notes avec un statut spécifique
     */
    public function scopeWithStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour les notes validées
     */
    public function scopeValidees($query)
    {
        return $query->where('statut', self::STATUT_VALIDE);
    }

    /**
     * Scope pour les notes en brouillon
     */
    public function scopeBrouillons($query)
    {
        return $query->where('statut', self::STATUT_BROUILLON);
    }

    /**
     * Scope pour les notes d'une date d'évaluation spécifique
     */
    public function scopeForDateEvaluation($query, $date)
    {
        return $query->whereDate('date_evaluation', $date);
    }

    /**
     * Scope pour les notes saisies entre deux dates
     */
    public function scopeSaisiesEntre($query, $debut, $fin)
    {
        return $query->whereBetween('date_saisie', [$debut, $fin]);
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
     * Obtenir le pourcentage de la note
     */
    public function getPourcentageAttribute(): float
    {
        if ($this->valeur_sur <= 0) {
            return 0;
        }
        return round(($this->valeur / $this->valeur_sur) * 100, 2);
    }

    /**
     * Obtenir la note pondérée par le coefficient
     */
    public function getNotePondereeAttribute(): float
    {
        return round($this->valeur * $this->coefficient, 2);
    }

    /**
     * Obtenir le maximum pondéré
     */
    public function getMaxPondereAttribute(): float
    {
        return round($this->valeur_sur * $this->coefficient, 2);
    }

    /**
     * Vérifier si la note est valide
     */
    public function getEstValideAttribute(): bool
    {
        return $this->valeur >= 0 && $this->valeur <= $this->valeur_sur;
    }

    /**
     * Obtenir le libellé du statut en français
     */
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Obtenir la couleur du statut pour l'affichage
     */
    public function getStatutColorAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_BROUILLON => 'secondary',
            self::STATUT_VALIDE => 'success',
            self::STATUT_CORRIGE => 'info',
            self::STATUT_ANNULE => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône du statut
     */
    public function getStatutIconAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_BROUILLON => 'feather-edit',
            self::STATUT_VALIDE => 'feather-check-circle',
            self::STATUT_CORRIGE => 'feather-refresh-cw',
            self::STATUT_ANNULE => 'feather-x-circle',
            default => 'feather-help-circle',
        };
    }

    /**
     * Obtenir l'appréciation basée sur le pourcentage
     */
    public function getAppreciationAttribute(): string
    {
        $pourcentage = $this->pourcentage;
        
        return match(true) {
            $pourcentage >= 90 => 'Excellent',
            $pourcentage >= 80 => 'Très bien',
            $pourcentage >= 70 => 'Bien',
            $pourcentage >= 60 => 'Assez bien',
            $pourcentage >= 50 => 'Passable',
            $pourcentage >= 40 => 'Insuffisant',
            $pourcentage >= 30 => 'Faible',
            $pourcentage < 30 => 'Très faible',
            default => 'Non défini',
        };
    }

    /**
     * Obtenir l'ID de l'établissement (sécurisé)
     */
    public function getEtablissementIdSecuriseAttribute(): ?int
    {
        return $this->etablissement_id ?? $this->eleve?->inscription?->etablissement_id;
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Valider la note
     */
    public function valider(int $utilisateurId): bool
    {
        if ($this->statut !== self::STATUT_BROUILLON) {
            return false;
        }

        $this->statut = self::STATUT_VALIDE;
        $this->save();

        return true;
    }

    /**
     * Annuler la note
     */
    public function annuler(?string $motif = null): bool
    {
        if ($this->statut === self::STATUT_ANNULE) {
            return false;
        }

        $this->statut = self::STATUT_ANNULE;
        if ($motif) {
            $this->remarque = $motif;
        }
        $this->save();

        return true;
    }

    /**
     * Corriger la note
     */
    public function corriger(float $nouvelleValeur, int $utilisateurId): bool
    {
        if ($this->statut === self::STATUT_ANNULE) {
            return false;
        }

        $this->valeur = $nouvelleValeur;
        $this->statut = self::STATUT_CORRIGE;
        $this->save();

        return true;
    }

    /**
     * Vérifier si la note est dans la limite acceptable
     */
    public function estValide(): bool
    {
        return $this->valeur >= 0 && $this->valeur <= $this->valeur_sur;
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
        static::creating(function ($note) {
            /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth();
            
            if ($auth->check() && empty($note->etablissement_id)) {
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
                        $note->etablissement_id = $user->personne->etablissement_id;
                    } elseif ($user->enseignant_id) {
                        if (method_exists($user, 'enseignant') && $user->enseignant) {
                            $note->etablissement_id = $user->enseignant->etablissement_id;
                        }
                    }
                }
            }

            // Si toujours pas d'établissement, essayer via l'élève
            if (empty($note->etablissement_id) && $note->eleve_id) {
                $eleve = Eleve::with('inscription')->find($note->eleve_id);
                if ($eleve && $eleve->inscription) {
                    $note->etablissement_id = $eleve->inscription->etablissement_id;
                }
            }
        });

        // Vérifier la cohérence avant sauvegarde
        static::saving(function ($note) {
            // Vérifier que la note est dans les limites
            if (!$note->estValide()) {
                throw new \Exception("La note doit être comprise entre 0 et {$note->valeur_sur}");
            }
        });
    }
}