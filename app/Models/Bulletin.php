<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bulletin extends Model
{
    use ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'bulletins';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etablissement_id', // 👈 NOUVEAU CHAMP
        'eleve_id',
        'periode_id',
        'semestre_id', // 👈 NOUVEAU CHAMP
        'trimestre_id', // 👈 NOUVEAU CHAMP
        'annee_scolaire_id', // 👈 NOUVEAU CHAMP
        'numero_bulletin',
        'date_edition',
        'statut',
        'chemin_fichier',
        'total_points',
        'total_maxima',
        'pourcentage',
        'moyenne_generale', // 👈 NOUVEAU CHAMP
        'rang', // 👈 NOUVEAU CHAMP
        'effectif_classe', // 👈 NOUVEAU CHAMP
        'decision',
        'mention',
        'appreciation',
        'donnees_json', // 👈 NOUVEAU CHAMP (pour stocker les notes détaillées)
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
        'semestre_id' => 'integer',
        'trimestre_id' => 'integer',
        'annee_scolaire_id' => 'integer',
        'date_edition' => 'date',
        'total_points' => 'decimal:2',
        'total_maxima' => 'decimal:2',
        'pourcentage' => 'decimal:2',
        'moyenne_generale' => 'decimal:2',
        'rang' => 'integer',
        'effectif_classe' => 'integer',
        'donnees_json' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    const STATUT_BROUILLON = 'brouillon';
    const STATUT_EDITE = 'edite';
    const STATUT_VALIDE = 'valide';
    const STATUT_IMPRIME = 'imprime';
    const STATUT_REMIS = 'remis';
    const STATUT_ARCHIVE = 'archive';

    const STATUTS = [
        self::STATUT_BROUILLON => 'Brouillon',
        self::STATUT_EDITE => 'Édité',
        self::STATUT_VALIDE => 'Validé',
        self::STATUT_IMPRIME => 'Imprimé',
        self::STATUT_REMIS => 'Remis',
        self::STATUT_ARCHIVE => 'Archivé',
    ];

    const DECISION_ADMIS = 'Admis';
    const DECISION_AJOURNE = 'Ajourné';
    const DECISION_REDOUBLE = 'Redouble';
    const DECISION_CONGE = 'Congé';
    const DECISION_DELIBERATION = 'En délibération';

    const DECISIONS = [
        self::DECISION_ADMIS,
        self::DECISION_AJOURNE,
        self::DECISION_REDOUBLE,
        self::DECISION_CONGE,
        self::DECISION_DELIBERATION,
    ];

    const MENTION_DISTINCTION = 'Distinction';
    const MENTION_GRANDE_SATISFACTION = 'Grande Satisfaction';
    const MENTION_SATISFACTION = 'Satisfaction';
    const MENTION_PASSABLE = 'Passable';
    const MENTION_INSUFFISANT = 'Insuffisant';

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
     * Relation avec l'élève (corrigé: elefe -> eleve)
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    /**
     * Relation avec la période scolaire (corrigé: periodes_scolaire -> periode)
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
     * Relation avec l'année scolaire
     */
    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    // ============================================
    // RELATIONS INDIRECTES (via élève)
    // ============================================

    /**
     * Obtenir la classe de l'élève
     */
    public function classe()
    {
        return $this->eleve?->classe_actuelle;
    }

    /**
     * Obtenir l'inscription de l'élève
     */
    public function inscription()
    {
        return $this->eleve?->inscription;
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les bulletins d'un élève spécifique
     */
    public function scopeForEleve($query, $eleveId)
    {
        return $query->where('eleve_id', $eleveId);
    }

    /**
     * Scope pour les bulletins d'une période spécifique
     */
    public function scopeForPeriode($query, $periodeId)
    {
        return $query->where('periode_id', $periodeId);
    }

    /**
     * Scope pour les bulletins d'un semestre spécifique
     */
    public function scopeForSemestre($query, $semestreId)
    {
        return $query->where('semestre_id', $semestreId);
    }

    /**
     * Scope pour les bulletins d'un trimestre spécifique
     */
    public function scopeForTrimestre($query, $trimestreId)
    {
        return $query->where('trimestre_id', $trimestreId);
    }

    /**
     * Scope pour les bulletins d'une année scolaire
     */
    public function scopeForAnneeScolaire($query, $anneeScolaireId)
    {
        return $query->where('annee_scolaire_id', $anneeScolaireId);
    }

    /**
     * Scope pour les bulletins d'une classe
     */
    public function scopeForClasse($query, $classeId)
    {
        return $query->whereHas('eleve', function($q) use ($classeId) {
            $q->where('classe_actuelle_id', $classeId);
        });
    }

    /**
     * Scope pour les bulletins d'un établissement
     */
    public function scopeForEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour les bulletins avec un statut spécifique
     */
    public function scopeWithStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour les bulletins validés
     */
    public function scopeValides($query)
    {
        return $query->where('statut', self::STATUT_VALIDE);
    }

    /**
     * Scope pour les bulletins édités
     */
    public function scopeEdites($query)
    {
        return $query->where('statut', self::STATUT_EDITE);
    }

    /**
     * Scope pour les bulletins remis
     */
    public function scopeRemis($query)
    {
        return $query->where('statut', self::STATUT_REMIS);
    }

    /**
     * Scope pour les bulletins d'une date d'édition spécifique
     */
    public function scopeForDateEdition($query, $date)
    {
        return $query->whereDate('date_edition', $date);
    }

    /**
     * Scope pour les bulletins avec une mention spécifique
     */
    public function scopeWithMention($query, $mention)
    {
        return $query->where('mention', $mention);
    }

    /**
     * Scope pour les bulletins avec une décision spécifique
     */
    public function scopeWithDecision($query, $decision)
    {
        return $query->where('decision', $decision);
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
            self::STATUT_EDITE => 'info',
            self::STATUT_VALIDE => 'success',
            self::STATUT_IMPRIME => 'primary',
            self::STATUT_REMIS => 'warning',
            self::STATUT_ARCHIVE => 'dark',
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
            self::STATUT_EDITE => 'feather-file-text',
            self::STATUT_VALIDE => 'feather-check-circle',
            self::STATUT_IMPRIME => 'feather-printer',
            self::STATUT_REMIS => 'feather-user-check',
            self::STATUT_ARCHIVE => 'feather-archive',
            default => 'feather-help-circle',
        };
    }

    /**
     * Obtenir le pourcentage de réussite
     */
    public function getPourcentageReussiteAttribute(): float
    {
        if ($this->total_maxima <= 0) {
            return 0;
        }
        return round(($this->total_points / $this->total_maxima) * 100, 2);
    }

    /**
     * Vérifier si l'élève est admis
     */
    public function getEstAdmisAttribute(): bool
    {
        return $this->decision === self::DECISION_ADMIS;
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
     * Obtenir le nom de la classe
     */
    public function getClasseNomAttribute(): ?string
    {
        return $this->classe()?->nom;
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
     * Générer un numéro de bulletin unique
     */
    public static function genererNumeroBulletin(int $eleveId, int $periodeId): string
    {
        $annee = date('Y');
        $mois = date('m');
        $random = strtoupper(substr(uniqid(), -4));
        
        return "BUL-{$annee}{$mois}-{$eleveId}-{$periodeId}-{$random}";
    }

    /**
     * Calculer la mention à partir du pourcentage
     */
    public static function getMentionFromPourcentage(float $pourcentage): string
    {
        return match(true) {
            $pourcentage >= 80 => self::MENTION_DISTINCTION,
            $pourcentage >= 70 => self::MENTION_GRANDE_SATISFACTION,
            $pourcentage >= 60 => self::MENTION_SATISFACTION,
            $pourcentage >= 50 => self::MENTION_PASSABLE,
            default => self::MENTION_INSUFFISANT,
        };
    }

    /**
     * Calculer la décision à partir du pourcentage
     */
    public static function getDecisionFromPourcentage(float $pourcentage): string
    {
        return match(true) {
            $pourcentage >= 50 => self::DECISION_ADMIS,
            $pourcentage >= 40 => self::DECISION_AJOURNE,
            $pourcentage < 40 => self::DECISION_REDOUBLE,
            default => self::DECISION_DELIBERATION,
        };
    }

    /**
     * Générer un bulletin à partir des notes d'un élève sur une période
     */
    public static function genererDepuisNotes(int $eleveId, int $periodeId): ?self
    {
        $notes = Note::where('eleve_id', $eleveId)
            ->where('periode_id', $periodeId)
            ->validees()
            ->with(['cours.matiere'])
            ->get();

        if ($notes->isEmpty()) {
            return null;
        }

        $totalPoints = 0;
        $totalMaxima = 0;
        $totalCoeff = 0;
        $donnees = [];

        foreach ($notes->groupBy('cours_id') as $coursId => $notesCours) {
            $cours = $notesCours->first()->cours;
            $matiere = $cours->matiere;
            $moyenne = $notesCours->avg('valeur');
            $coeff = $matiere->coefficient ?? 1;
            
            $notePonderee = $moyenne * $coeff;
            $maxPondere = ($notesCours->first()->valeur_sur ?? 20) * $coeff;
            
            $totalPoints += $notePonderee;
            $totalMaxima += $maxPondere;
            $totalCoeff += $coeff;

            $donnees['matieres'][] = [
                'matiere_id' => $matiere->id,
                'matiere_nom' => $matiere->nom,
                'coefficient' => $coeff,
                'moyenne' => round($moyenne, 2),
                'notes' => $notesCours->map(function($n) {
                    return [
                        'type' => $n->typeEvaluation?->nom,
                        'valeur' => $n->valeur,
                        'sur' => $n->valeur_sur,
                        'pourcentage' => $n->pourcentage,
                    ];
                }),
            ];
        }

        $moyenneGenerale = $totalCoeff > 0 ? round($totalPoints / $totalCoeff, 2) : 0;
        $pourcentage = $totalMaxima > 0 ? round(($totalPoints / $totalMaxima) * 100, 2) : 0;

        // Récupérer le rang
        $classement = Note::classementElevePeriode($eleveId, $periodeId);
        $classe = Eleve::find($eleveId)?->classe_actuelle;
        $effectif = $classe?->eleves()->count() ?? 0;

        $donnees['total'] = [
            'points' => round($totalPoints, 2),
            'maxima' => round($totalMaxima, 2),
            'coefficients' => $totalCoeff,
            'moyenne_generale' => $moyenneGenerale,
            'pourcentage' => $pourcentage,
            'rang' => $classement,
            'effectif' => $effectif,
        ];

        $bulletin = self::updateOrCreate(
            [
                'eleve_id' => $eleveId,
                'periode_id' => $periodeId,
            ],
            [
                'etablissement_id' => Eleve::find($eleveId)?->inscription?->etablissement_id,
                'semestre_id' => PeriodesScolaire::find($periodeId)?->semestre_id,
                'trimestre_id' => PeriodesScolaire::find($periodeId)?->trimestre_id,
                'annee_scolaire_id' => PeriodesScolaire::find($periodeId)?->annee_scolaire_id,
                'numero_bulletin' => self::genererNumeroBulletin($eleveId, $periodeId),
                'date_edition' => now(),
                'statut' => self::STATUT_BROUILLON,
                'total_points' => $totalPoints,
                'total_maxima' => $totalMaxima,
                'pourcentage' => $pourcentage,
                'moyenne_generale' => $moyenneGenerale,
                'rang' => $classement,
                'effectif_classe' => $effectif,
                'decision' => self::getDecisionFromPourcentage($pourcentage),
                'mention' => self::getMentionFromPourcentage($pourcentage),
                'appreciation' => "Moyenne générale: {$moyenneGenerale}/20",
                'donnees_json' => $donnees,
            ]
        );

        return $bulletin;
    }

    /**
     * Valider le bulletin
     */
    public function valider(): bool
    {
        if ($this->statut !== self::STATUT_BROUILLON && $this->statut !== self::STATUT_EDITE) {
            return false;
        }

        $this->statut = self::STATUT_VALIDE;
        return $this->save();
    }

    /**
     * Éditer le bulletin
     */
    public function editer(): bool
    {
        if ($this->statut !== self::STATUT_BROUILLON) {
            return false;
        }

        $this->statut = self::STATUT_EDITE;
        return $this->save();
    }

    /**
     * Marquer comme imprimé
     */
    public function imprimer(): bool
    {
        if ($this->statut !== self::STATUT_EDITE && $this->statut !== self::STATUT_VALIDE) {
            return false;
        }

        $this->statut = self::STATUT_IMPRIME;
        return $this->save();
    }

    /**
     * Marquer comme remis
     */
    public function remettre(): bool
    {
        if ($this->statut !== self::STATUT_IMPRIME) {
            return false;
        }

        $this->statut = self::STATUT_REMIS;
        return $this->save();
    }

    /**
     * Archiver le bulletin
     */
    public function archiver(): bool
    {
        if ($this->statut === self::STATUT_ARCHIVE) {
            return false;
        }

        $this->statut = self::STATUT_ARCHIVE;
        return $this->save();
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
        static::creating(function ($bulletin) {
            /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth();
            
            if ($auth->check() && empty($bulletin->etablissement_id)) {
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
                        $bulletin->etablissement_id = $user->personne->etablissement_id;
                    } elseif ($user->enseignant_id) {
                        if (method_exists($user, 'enseignant') && $user->enseignant) {
                            $bulletin->etablissement_id = $user->enseignant->etablissement_id;
                        }
                    }
                }
            }

            // Si toujours pas d'établissement, essayer via l'élève
            if (empty($bulletin->etablissement_id) && $bulletin->eleve_id) {
                $eleve = Eleve::with('inscription')->find($bulletin->eleve_id);
                if ($eleve && $eleve->inscription) {
                    $bulletin->etablissement_id = $eleve->inscription->etablissement_id;
                }
            }

            // Générer un numéro de bulletin si non fourni
            if (empty($bulletin->numero_bulletin) && $bulletin->eleve_id && $bulletin->periode_id) {
                $bulletin->numero_bulletin = self::genererNumeroBulletin($bulletin->eleve_id, $bulletin->periode_id);
            }
        });
    }
}