<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Absence extends Model
{
    use ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'absences';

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
        'eleve_id',
        'cours_id',
        'date_absence',
        'periode_journee',
        'justifiee',
        'motif',
        'document_justificatif',
        'date_justification',
        'justifie_par',
        'statut_justification',
        'motif_refus',
        'valide_par',
        'date_traitement'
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
        'date_absence' => 'date',
        'justifiee' => 'boolean',
        'valide_par' => 'integer',
        'date_justification' => 'datetime',
        'date_traitement' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $dates = [
        'date_absence',
        'date_justification',
        'date_traitement',
        'created_at',
        'updated_at'
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    // Périodes de la journée
    const PERIODE_MATIN = 'matin';
    const PERIODE_APRES_MIDI = 'apres-midi';
    const PERIODE_JOURNEE = 'journee';

    const PERIODES = [
        self::PERIODE_MATIN => 'Matin',
        self::PERIODE_APRES_MIDI => 'Après-midi',
        self::PERIODE_JOURNEE => 'Journée',
    ];

    // Qui a justifié
    const JUSTIFIE_PAR_ELEVE = 'eleve';
    const JUSTIFIE_PAR_PARENT = 'parent';
    const JUSTIFIE_PAR_ADMIN = 'admin';
    const JUSTIFIE_PAR_SYSTEME = 'systeme';

    const JUSTIFIE_PAR = [
        self::JUSTIFIE_PAR_ELEVE => 'Élève',
        self::JUSTIFIE_PAR_PARENT => 'Parent',
        self::JUSTIFIE_PAR_ADMIN => 'Administrateur',
        self::JUSTIFIE_PAR_SYSTEME => 'Système',
    ];

    // Statuts de justification
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_VALIDE = 'valide';
    const STATUT_REFUSE = 'refuse';

    const STATUTS = [
        self::STATUT_EN_ATTENTE => 'En attente',
        self::STATUT_VALIDE => 'Validé',
        self::STATUT_REFUSE => 'Refusé',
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
     * Relation avec le cours (cour -> cours)
     */
    public function cours(): BelongsTo
    {
        return $this->belongsTo(Cour::class, 'cours_id');
    }

    /**
     * Relation avec l'élève
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    /**
     * Relation avec l'utilisateur qui a validé/refusé
     */
    public function validateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'valide_par');
    }

    // ============================================
    // RELATIONS INDIRECTES
    // ============================================

    /**
     * Obtenir la classe de l'élève via son inscription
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

    /**
     * Obtenir l'année scolaire via la date d'absence
     */
    public function anneeScolaire()
    {
        return AnneesScolaire::where('date_debut', '<=', $this->date_absence)
            ->where('date_fin', '>=', $this->date_absence)
            ->first();
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les absences d'un élève
     */
    public function scopePourEleve($query, $eleveId)
    {
        return $query->where('eleve_id', $eleveId);
    }

    /**
     * Scope pour les absences d'un cours
     */
    public function scopePourCours($query, $coursId)
    {
        return $query->where('cours_id', $coursId);
    }

    /**
     * Scope pour les absences d'une période de journée
     */
    public function scopePourPeriode($query, $periode)
    {
        return $query->where('periode_journee', $periode);
    }

    /**
     * Scope pour les absences non justifiées
     */
    public function scopeNonJustifiees($query)
    {
        return $query->where('justifiee', false);
    }

    /**
     * Scope pour les absences justifiées
     */
    public function scopeJustifiees($query)
    {
        return $query->where('justifiee', true);
    }

    /**
     * Scope pour les justifications en attente
     */
    public function scopeJustificationsEnAttente($query)
    {
        return $query->where('statut_justification', self::STATUT_EN_ATTENTE);
    }

    /**
     * Scope pour les justifications validées
     */
    public function scopeJustificationsValidees($query)
    {
        return $query->where('statut_justification', self::STATUT_VALIDE);
    }

    /**
     * Scope pour les justifications refusées
     */
    public function scopeJustificationsRefusees($query)
    {
        return $query->where('statut_justification', self::STATUT_REFUSE);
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
     * Scope pour les absences d'une année scolaire
     */
    public function scopePourAnneeScolaire($query, $anneeScolaireId)
    {
        return $query->whereHas('eleve.inscription', function($q) use ($anneeScolaireId) {
            $q->where('annee_scolaire_id', $anneeScolaireId);
        });
    }

    /**
     * Scope pour les absences d'une classe
     */
    public function scopePourClasse($query, $classeId)
    {
        return $query->whereHas('eleve', function($q) use ($classeId) {
            $q->where('classe_actuelle_id', $classeId);
        });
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
     * Obtenir le libellé de la période
     */
    public function getPeriodeLibelleAttribute(): string
    {
        return self::PERIODES[$this->periode_journee] ?? 'Non spécifié';
    }

    /**
     * Obtenir le libellé du statut de justification
     */
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut_justification] ?? 'Non justifiée';
    }

    /**
     * Obtenir la couleur du badge pour le statut
     */
    public function getStatutColorAttribute(): string
    {
        return match($this->statut_justification) {
            self::STATUT_EN_ATTENTE => 'warning',
            self::STATUT_VALIDE => 'success',
            self::STATUT_REFUSE => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Obtenir le libellé de qui a justifié
     */
    public function getJustifieParLibelleAttribute(): string
    {
        return self::JUSTIFIE_PAR[$this->justifie_par] ?? 'Inconnu';
    }

    /**
     * Obtenir l'URL complète du document justificatif
     */
    public function getDocumentUrlAttribute(): ?string
    {
        if ($this->document_justificatif) {
            return Storage::url($this->document_justificatif);
        }
        return null;
    }

    /**
     * Vérifier si la justification est en attente
     */
    public function isEnAttente(): bool
    {
        return $this->statut_justification === self::STATUT_EN_ATTENTE;
    }

    /**
     * Vérifier si la justification est validée
     */
    public function isValide(): bool
    {
        return $this->statut_justification === self::STATUT_VALIDE;
    }

    /**
     * Vérifier si la justification est refusée
     */
    public function isRefuse(): bool
    {
        return $this->statut_justification === self::STATUT_REFUSE;
    }

    /**
     * Vérifier si l'absence est justifiée (validée)
     */
    public function estJustifiee(): bool
    {
        return $this->justifiee == 1;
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
     * Obtenir le nom du validateur
     */
    public function getValidateurNomAttribute(): ?string
    {
        return $this->validateur?->username ?? $this->validateur?->email;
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
     * Valider la justification
     */
    public function valider(int $validateurId, ?string $notes = null): bool
    {
        if ($this->statut_justification !== self::STATUT_EN_ATTENTE) {
            return false;
        }

        $this->statut_justification = self::STATUT_VALIDE;
        $this->justifiee = true;
        $this->valide_par = $validateurId;
        $this->date_traitement = now();
        
        return $this->save();
    }

    /**
     * Refuser la justification
     */
    public function refuser(int $validateurId, string $motifRefus): bool
    {
        if ($this->statut_justification !== self::STATUT_EN_ATTENTE) {
            return false;
        }

        $this->statut_justification = self::STATUT_REFUSE;
        $this->justifiee = false;
        $this->motif_refus = $motifRefus;
        $this->valide_par = $validateurId;
        $this->date_traitement = now();
        
        return $this->save();
    }

    /**
     * Soumettre une justification
     */
    public function soumettreJustification(string $justifiePar, ?string $documentPath = null): bool
    {
        if ($this->statut_justification !== null) {
            return false;
        }

        $this->justifie_par = $justifiePar;
        $this->statut_justification = self::STATUT_EN_ATTENTE;
        $this->date_justification = now();
        
        if ($documentPath) {
            $this->document_justificatif = $documentPath;
        }
        
        return $this->save();
    }

    /**
     * Obtenir les statistiques d'absence pour un élève
     */
    public static function statsPourEleve(int $eleveId, ?int $anneeScolaireId = null): array
    {
        $query = self::where('eleve_id', $eleveId);
        
        if ($anneeScolaireId) {
            $query->whereHas('eleve.inscription', function($q) use ($anneeScolaireId) {
                $q->where('annee_scolaire_id', $anneeScolaireId);
            });
        }

        $total = $query->count();
        $justifiees = $query->clone()->where('justifiee', true)->count();
        $nonJustifiees = $total - $justifiees;
        
        $parMois = $query->clone()
            ->selectRaw('MONTH(date_absence) as mois, COUNT(*) as total')
            ->groupBy('mois')
            ->pluck('total', 'mois')
            ->toArray();

        return [
            'total' => $total,
            'justifiees' => $justifiees,
            'non_justifiees' => $nonJustifiees,
            'taux_absence' => $total > 0 ? round(($nonJustifiees / $total) * 100, 2) : 0,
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

        // Ajouter automatiquement l'établissement de l'élève
        static::creating(function ($absence) {
            /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth();
            
            if (empty($absence->etablissement_id) && $absence->eleve_id) {
                $eleve = Eleve::with('inscription')->find($absence->eleve_id);
                if ($eleve && $eleve->inscription) {
                    $absence->etablissement_id = $eleve->inscription->etablissement_id;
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
        });

        // Vérifier la cohérence avant sauvegarde
        static::saving(function ($absence) {
            // Si justifiée, vérifier qu'il y a un motif ou un document
            if ($absence->justifiee && empty($absence->motif) && empty($absence->document_justificatif)) {
                throw new \Exception('Une absence justifiée doit avoir un motif ou un document justificatif.');
            }

            // Si refusée, vérifier qu'il y a un motif de refus
            if ($absence->statut_justification === self::STATUT_REFUSE && empty($absence->motif_refus)) {
                throw new \Exception('Un refus de justification doit avoir un motif.');
            }
        });
    }
}