<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class EnseignantAbsence extends Model
{
    use ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'enseignant_absences';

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
        'enseignant_id',
        'type_absence',
        'date_absence',
        'heure_debut',
        'heure_fin',
        'duree_heures',
        'motif',
        'justifiee',
        'document_justificatif_url',
        'date_justification',
        'cours_ids',
        'retenue_salaire',
        'montant_retenu',
        'devise_id',
        'pourcentage_retenu',
        'remplacement_assure',
        'remplacant_id',
        'saisie_par',
        'valide_par',
        'date_saisie',
        'date_validation',
        'statut',
        'annee_scolaire_id',
        'periode_id',
        'remarques', // 👈 NOUVEAU CHAMP
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'etablissement_id' => 'integer',
        'enseignant_id' => 'integer',
        'date_absence' => 'date',
        'heure_debut' => 'datetime',
        'heure_fin' => 'datetime',
        'duree_heures' => 'decimal:2',
        'justifiee' => 'boolean',
        'cours_ids' => 'array',
        'retenue_salaire' => 'boolean',
        'montant_retenu' => 'decimal:2',
        'devise_id' => 'integer',
        'pourcentage_retenu' => 'decimal:2',
        'remplacement_assure' => 'boolean',
        'remplacant_id' => 'integer',
        'saisie_par' => 'integer',
        'valide_par' => 'integer',
        'date_saisie' => 'datetime',
        'date_validation' => 'datetime',
        'annee_scolaire_id' => 'integer',
        'periode_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    // Types d'absence
    const TYPE_ABSENCE = 'absence';
    const TYPE_RETARD = 'retard';
    const TYPE_SORTIE_ANTICIPEE = 'sortie_anticipee';
    const TYPE_CONGE_MALADIE = 'conge_maladie';
    const TYPE_CONGE_AUTORISE = 'conge_autorise';

    const TYPES_ABSENCE = [
        self::TYPE_ABSENCE => 'Absence',
        self::TYPE_RETARD => 'Retard',
        self::TYPE_SORTIE_ANTICIPEE => 'Sortie anticipée',
        self::TYPE_CONGE_MALADIE => 'Congé maladie',
        self::TYPE_CONGE_AUTORISE => 'Congé autorisé',
    ];

    // Statuts
    const STATUT_BROUILLON = 'brouillon';
    const STATUT_VALIDE = 'valide';
    const STATUT_ANNULE = 'annule';

    const STATUTS = [
        self::STATUT_BROUILLON => 'Brouillon',
        self::STATUT_VALIDE => 'Validé',
        self::STATUT_ANNULE => 'Annulé',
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
     * Relation avec l'enseignant
     */
    public function enseignant(): BelongsTo
    {
        return $this->belongsTo(Enseignant::class, 'enseignant_id');
    }

    /**
     * Relation avec la devise (pour les retenues)
     */
    public function devise(): BelongsTo
    {
        return $this->belongsTo(Devise::class, 'devise_id');
    }

    /**
     * Relation avec l'enseignant remplaçant
     */
    public function remplacant(): BelongsTo
    {
        return $this->belongsTo(Enseignant::class, 'remplacant_id');
    }

    /**
     * Relation avec l'utilisateur qui a saisi l'absence
     */
    public function saisiPar(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'saisie_par');
    }

    /**
     * Relation avec l'utilisateur qui a validé l'absence
     */
    public function validePar(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'valide_par');
    }

    /**
     * Relation avec l'année scolaire
     */
    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    /**
     * Relation avec la période scolaire
     */
    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodesScolaire::class, 'periode_id');
    }

    // ============================================
    // RELATIONS INDIRECTES
    // ============================================

    /**
     * Obtenir les cours concernés (décodage du JSON cours_ids)
     */
    public function cours()
    {
        if (empty($this->cours_ids)) {
            return collect();
        }
        
        return Cour::whereIn('id', $this->cours_ids)->get();
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les absences d'un enseignant
     */
    public function scopePourEnseignant($query, $enseignantId)
    {
        return $query->where('enseignant_id', $enseignantId);
    }

    /**
     * Scope pour un type d'absence spécifique
     */
    public function scopeDeType($query, $type)
    {
        return $query->where('type_absence', $type);
    }

    /**
     * Scope pour les absences
     */
    public function scopeAbsences($query)
    {
        return $query->where('type_absence', self::TYPE_ABSENCE);
    }

    /**
     * Scope pour les retards
     */
    public function scopeRetards($query)
    {
        return $query->where('type_absence', self::TYPE_RETARD);
    }

    /**
     * Scope pour les congés
     */
    public function scopeConges($query)
    {
        return $query->whereIn('type_absence', [self::TYPE_CONGE_MALADIE, self::TYPE_CONGE_AUTORISE]);
    }

    /**
     * Scope pour les absences justifiées
     */
    public function scopeJustifiees($query)
    {
        return $query->where('justifiee', true);
    }

    /**
     * Scope pour les absences non justifiées
     */
    public function scopeNonJustifiees($query)
    {
        return $query->where('justifiee', false);
    }

    /**
     * Scope pour les absences avec retenue sur salaire
     */
    public function scopeAvecRetenue($query)
    {
        return $query->where('retenue_salaire', true);
    }

    /**
     * Scope pour les absences sans retenue
     */
    public function scopeSansRetenue($query)
    {
        return $query->where('retenue_salaire', false);
    }

    /**
     * Scope pour les absences avec remplacement
     */
    public function scopeAvecRemplacement($query)
    {
        return $query->where('remplacement_assure', true);
    }

    /**
     * Scope pour les absences d'une date spécifique
     */
    public function scopePourDate($query, $date)
    {
        return $query->whereDate('date_absence', $date);
    }

    /**
     * Scope pour les absences entre deux dates
     */
    public function scopeEntreDates($query, $debut, $fin)
    {
        return $query->whereBetween('date_absence', [$debut, $fin]);
    }

    /**
     * Scope pour les absences d'un mois spécifique
     */
    public function scopePourMois($query, $mois, $annee)
    {
        return $query->whereYear('date_absence', $annee)
                     ->whereMonth('date_absence', $mois);
    }

    /**
     * Scope pour les absences avec un statut spécifique
     */
    public function scopeAvecStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour les absences validées
     */
    public function scopeValidees($query)
    {
        return $query->where('statut', self::STATUT_VALIDE);
    }

    /**
     * Scope pour les brouillons
     */
    public function scopeBrouillons($query)
    {
        return $query->where('statut', self::STATUT_BROUILLON);
    }

    /**
     * Scope pour les absences d'un établissement
     */
    public function scopePourEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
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
     * Obtenir le libellé du type d'absence
     */
    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES_ABSENCE[$this->type_absence] ?? $this->type_absence;
    }

    /**
     * Obtenir la couleur du badge pour le type
     */
    public function getTypeColorAttribute(): string
    {
        return match($this->type_absence) {
            self::TYPE_ABSENCE => 'danger',
            self::TYPE_RETARD => 'warning',
            self::TYPE_SORTIE_ANTICIPEE => 'info',
            self::TYPE_CONGE_MALADIE => 'primary',
            self::TYPE_CONGE_AUTORISE => 'success',
            default => 'secondary',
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
     * Obtenir la couleur du badge pour le statut
     */
    public function getStatutColorAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_BROUILLON => 'secondary',
            self::STATUT_VALIDE => 'success',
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
            self::STATUT_ANNULE => 'feather-x-circle',
            default => 'feather-help-circle',
        };
    }

    /**
     * Obtenir la durée formatée
     */
    public function getDureeFormateeAttribute(): string
    {
        if (!$this->duree_heures) {
            return '-';
        }
        
        $heures = floor($this->duree_heures);
        $minutes = round(($this->duree_heures - $heures) * 60);
        
        if ($minutes > 0) {
            return "{$heures}h {$minutes}min";
        }
        
        return "{$heures}h";
    }

    /**
     * Obtenir l'URL complète du document justificatif
     */
    public function getDocumentUrlAttribute(): ?string
    {
        if ($this->document_justificatif_url) {
            return Storage::url($this->document_justificatif_url);
        }
        return null;
    }

    /**
     * Obtenir le nom de l'enseignant
     */
    public function getEnseignantNomAttribute(): ?string
    {
        return $this->enseignant?->nom_complet;
    }

    /**
     * Obtenir le matricule de l'enseignant
     */
    public function getEnseignantMatriculeAttribute(): ?string
    {
        return $this->enseignant?->matricule;
    }

    /**
     * Obtenir le nom du remplaçant
     */
    public function getRemplacantNomAttribute(): ?string
    {
        return $this->remplacant?->nom_complet;
    }

    /**
     * Obtenir le montant de la retenue formaté
     */
    public function getMontantRetenuFormateAttribute(): ?string
    {
        if (!$this->montant_retenu) {
            return null;
        }
        
        $devise = $this->devise?->code ?? 'CDF';
        return number_format($this->montant_retenu, 0, ',', ' ') . ' ' . $devise;
    }

    /**
     * Vérifier si l'absence peut être modifiée
     */
    public function getEstModifiableAttribute(): bool
    {
        return $this->statut === self::STATUT_BROUILLON;
    }

    /**
     * Vérifier si l'absence peut être validée
     */
    public function getEstValidableAttribute(): bool
    {
        return $this->statut === self::STATUT_BROUILLON;
    }

    /**
     * Vérifier si l'absence peut être annulée
     */
    public function getEstAnnulableAttribute(): bool
    {
        return $this->statut !== self::STATUT_ANNULE;
    }

    /**
     * Obtenir les IDs des cours sous forme de liste
     */
    public function getCoursIdsListAttribute(): array
    {
        return $this->cours_ids ?? [];
    }

    /**
     * Obtenir les noms des cours concernés
     */
    public function getCoursNomsAttribute(): string
    {
        $cours = $this->cours();
        if ($cours->isEmpty()) {
            return '-';
        }
        
        return $cours->map(function($c) {
            return $c->matiere?->nom . ' (' . $c->classe?->nom . ')';
        })->implode(', ');
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Calculer la durée en heures à partir des heures de début et fin
     */
    public function calculerDuree(): ?float
    {
        if (!$this->heure_debut || !$this->heure_fin) {
            return null;
        }
        
        $debut = Carbon::parse($this->heure_debut);
        $fin = Carbon::parse($this->heure_fin);
        
        $duree = $fin->diffInMinutes($debut) / 60;
        
        return round($duree, 2);
    }

    /**
     * Valider l'absence
     */
    public function valider(int $validateurId): bool
    {
        if ($this->statut !== self::STATUT_BROUILLON) {
            return false;
        }

        $this->statut = self::STATUT_VALIDE;
        $this->valide_par = $validateurId;
        $this->date_validation = now();
        
        return $this->save();
    }

    /**
     * Annuler l'absence
     */
    public function annuler(int $validateurId, ?string $motif = null): bool
    {
        if ($this->statut === self::STATUT_ANNULE) {
            return false;
        }

        $this->statut = self::STATUT_ANNULE;
        $this->valide_par = $validateurId;
        $this->date_validation = now();
        
        if ($motif) {
            $this->remarques = $motif;
        }
        
        return $this->save();
    }

    /**
     * Appliquer une retenue sur salaire
     */
    public function appliquerRetenue(float $montant, int $deviseId, ?float $pourcentage = null): bool
    {
        $this->retenue_salaire = true;
        $this->montant_retenu = $montant;
        $this->devise_id = $deviseId;
        $this->pourcentage_retenu = $pourcentage;
        
        return $this->save();
    }

    /**
     * Assigner un remplaçant
     */
    public function assignerRemplacant(int $remplacantId): bool
    {
        $this->remplacement_assure = true;
        $this->remplacant_id = $remplacantId;
        
        return $this->save();
    }

    /**
     * Obtenir les statistiques d'absence pour un enseignant
     */
    public static function statsPourEnseignant(int $enseignantId, ?int $anneeScolaireId = null): array
    {
        $query = self::where('enseignant_id', $enseignantId)
                     ->where('statut', self::STATUT_VALIDE);
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        $total = $query->count();
        $justifiees = $query->clone()->where('justifiee', true)->count();
        $nonJustifiees = $total - $justifiees;
        
        $dureeTotale = $query->clone()->sum('duree_heures');
        $montantRetenues = $query->clone()->where('retenue_salaire', true)->sum('montant_retenu');

        $parType = [];
        foreach (array_keys(self::TYPES_ABSENCE) as $type) {
            $parType[$type] = $query->clone()->where('type_absence', $type)->count();
        }

        return [
            'total' => $total,
            'justifiees' => $justifiees,
            'non_justifiees' => $nonJustifiees,
            'taux_absence' => $total > 0 ? round(($nonJustifiees / $total) * 100, 2) : 0,
            'duree_totale_heures' => round($dureeTotale, 2),
            'montant_retenues' => $montantRetenues,
            'par_type' => $parType,
        ];
    }

    /**
     * Obtenir les statistiques globales pour un établissement
     */
    public static function statsGlobales(int $etablissementId, ?int $anneeScolaireId = null): array
    {
        $query = self::where('etablissement_id', $etablissementId)
                     ->where('statut', self::STATUT_VALIDE);
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        $total = $query->count();
        $totalEnseignants = Enseignant::where('etablissement_id', $etablissementId)->count();
        
        $tauxAbsenteeisme = $totalEnseignants > 0 
            ? round(($total / $totalEnseignants) * 100, 2) 
            : 0;

        $parMois = $query->clone()
            ->selectRaw('MONTH(date_absence) as mois, COUNT(*) as total')
            ->groupBy('mois')
            ->pluck('total', 'mois')
            ->toArray();

        return [
            'total_absences' => $total,
            'total_enseignants' => $totalEnseignants,
            'taux_absenteeisme' => $tauxAbsenteeisme,
            'par_mois' => $parMois,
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

        // Ajouter automatiquement l'établissement de l'enseignant
        static::creating(function ($absence) {
            /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth();
            
            if (empty($absence->etablissement_id) && $absence->enseignant_id) {
                $enseignant = Enseignant::find($absence->enseignant_id);
                if ($enseignant) {
                    $absence->etablissement_id = $enseignant->etablissement_id;
                }
            }

            // Si toujours pas d'établissement, essayer via l'utilisateur connecté
            if (empty($absence->etablissement_id) && $auth->check()) {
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
                        $absence->etablissement_id = $user->personne->etablissement_id;
                    } elseif ($user->enseignant_id) {
                        if (method_exists($user, 'enseignant') && $user->enseignant) {
                            $absence->etablissement_id = $user->enseignant->etablissement_id;
                        }
                    }
                }
            }

            // Ajouter automatiquement la date de saisie
            if (empty($absence->date_saisie)) {
                $absence->date_saisie = now();
            }

            // Ajouter automatiquement l'utilisateur qui a saisi
            if (empty($absence->saisie_par) && $auth->check()) {
                /** @var \App\Models\Utilisateur $user */
                $user = $auth->user();
                $absence->saisie_par = $user->id;
            }
        });

        // Mettre à jour la durée avant sauvegarde
        static::saving(function ($absence) {
            if ($absence->heure_debut && $absence->heure_fin && empty($absence->duree_heures)) {
                $absence->duree_heures = $absence->calculerDuree();
            }
        });

        // Vérifier la cohérence avant sauvegarde
        static::saving(function ($absence) {
            // Vérifier que la date de fin est après la date de début
            if ($absence->heure_debut && $absence->heure_fin && $absence->heure_fin <= $absence->heure_debut) {
                throw new \Exception('L\'heure de fin doit être postérieure à l\'heure de début.');
            }

            // Vérifier que le remplaçant n'est pas l'enseignant lui-même
            if ($absence->remplacant_id && $absence->remplacant_id === $absence->enseignant_id) {
                throw new \Exception('L\'enseignant ne peut pas être son propre remplaçant.');
            }

            // Vérifier que le pourcentage de retenue est valide
            if ($absence->pourcentage_retenu && ($absence->pourcentage_retenu < 0 || $absence->pourcentage_retenu > 100)) {
                throw new \Exception('Le pourcentage de retenue doit être compris entre 0 et 100.');
            }
        });
    }
}