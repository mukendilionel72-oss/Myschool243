<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClasseHistorique extends Model
{
    use ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'classe_historique';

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
        'classe_id',
        'nom',
        'code_classe',
        'niveau_id',
        'section_id',
        'section_lettre',
        'etablissement_id',
        'annee_scolaire_id',
        'effectif_max',
        'salle',
        'date_fermeture',
        'motif',
        'created_at',
        'updated_at'
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'classe_id' => 'integer',
        'niveau_id' => 'integer',
        'section_id' => 'integer',
        'etablissement_id' => 'integer',
        'annee_scolaire_id' => 'integer',
        'effectif_max' => 'integer',
        'date_fermeture' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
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
     * Relation avec le niveau scolaire
     */
    public function niveau(): BelongsTo
    {
        return $this->belongsTo(NiveauxScolaire::class, 'niveau_id');
    }

    /**
     * Relation avec la section
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    /**
     * Relation avec l'année scolaire
     */
    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    /**
     * Relation avec la classe originale
     */
    public function classeOriginale(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    // ============================================
    // SCOPES
    // ============================================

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
     * Scope pour filtrer par motif de fermeture
     */
    public function scopeAvecMotif($query, $motif)
    {
        return $query->where('motif', 'like', "%{$motif}%");
    }

    /**
     * Scope pour les classes fermées entre deux dates
     */
    public function scopeFermeesEntre($query, $debut, $fin)
    {
        return $query->whereBetween('date_fermeture', [$debut, $fin]);
    }

    /**
     * Scope pour les classes fermées depuis une date
     */
    public function scopeFermeesDepuis($query, $date)
    {
        return $query->where('date_fermeture', '>=', $date);
    }

    /**
     * Scope pour les classes fermées avant une date
     */
    public function scopeFermeesAvant($query, $date)
    {
        return $query->where('date_fermeture', '<=', $date);
    }

    /**
     * Scope pour les classes avec un effectif maximum
     */
    public function scopeAvecEffectifMax($query, $effectif)
    {
        return $query->where('effectif_max', $effectif);
    }

    /**
     * Scope pour les classes avec une salle spécifique
     */
    public function scopeAvecSalle($query, $salle)
    {
        return $query->where('salle', 'like', "%{$salle}%");
    }

    /**
     * Scope pour filtrer par niveau
     */
    public function scopePourNiveau($query, $niveauId)
    {
        return $query->where('niveau_id', $niveauId);
    }

    /**
     * Scope pour filtrer par section
     */
    public function scopePourSection($query, $sectionId)
    {
        return $query->where('section_id', $sectionId);
    }

    /**
     * Scope pour les classes avec lettre de section
     */
    public function scopeAvecLettre($query, $lettre)
    {
        return $query->where('section_lettre', $lettre);
    }

    /**
     * Scope pour filtrer par établissement (alias)
     */
    public function scopeDeLEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour trier par date de fermeture (récent d'abord)
     */
    public function scopeRecentes($query)
    {
        return $query->orderBy('date_fermeture', 'desc');
    }

    /**
     * Scope pour trier par date de fermeture (ancien d'abord)
     */
    public function scopeAnciennes($query)
    {
        return $query->orderBy('date_fermeture', 'asc');
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le nom complet de la classe (avec lettre)
     */
    public function getNomCompletAttribute(): string
    {
        if ($this->section_lettre) {
            return $this->nom . ' - ' . $this->section_lettre;
        }
        return $this->nom;
    }

    public function option()
{
    return $this->belongsTo(Option::class, 'section_id', 'section_id');
    //                  clé étrangère ↑    clé locale ↑
}
    /**
     * Obtenir le libellé du niveau
     */
    public function getNiveauLibelleAttribute(): ?string
    {
        return $this->niveau?->nom;
    }

    /**
     * Obtenir le libellé de la section
     */
    public function getSectionLibelleAttribute(): ?string
    {
        return $this->section?->nom_section;
    }

    /**
     * Obtenir le libellé de l'année scolaire
     */
    public function getAnneeScolaireLibelleAttribute(): ?string
    {
        return $this->anneeScolaire?->annee;
    }

    /**
     * Obtenir le nom de l'établissement
     */
    public function getEtablissementNomAttribute(): ?string
    {
        return $this->etablissement?->nom;
    }

    /**
     * Obtenir la date de fermeture formatée
     */
    public function getDateFermetureFormateeAttribute(): string
    {
        return $this->date_fermeture ? $this->date_fermeture->format('d/m/Y H:i') : '-';
    }

    /**
     * Obtenir le motif formaté
     */
    public function getMotifFormateAttribute(): string
    {
        return $this->motif ?? '-';
    }

    /**
     * Obtenir le nombre de jours depuis la fermeture
     */
    public function getJoursDepuisFermetureAttribute(): ?int
    {
        if (!$this->date_fermeture) {
            return null;
        }
        
        return $this->date_fermeture->diffInDays(now());
    }

    /**
     * Obtenir le statut de l'archive
     */
    public function getStatutArchiveAttribute(): array
    {
        $jours = $this->jours_depuis_fermeture;
        
        if ($jours === null) {
            return [
                'code' => 'inconnu',
                'libelle' => 'Inconnu',
                'color' => 'secondary'
            ];
        }
        
        if ($jours <= 30) {
            return [
                'code' => 'recent',
                'libelle' => 'Récent (moins d\'1 mois)',
                'color' => 'warning'
            ];
        }
        
        if ($jours <= 365) {
            return [
                'code' => 'moyen',
                'libelle' => 'Moyen (1 mois à 1 an)',
                'color' => 'info'
            ];
        }
        
        return [
            'code' => 'ancien',
            'libelle' => 'Ancien (plus d\'1 an)',
            'color' => 'secondary'
        ];
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Vérifier si la classe peut être restaurée
     */
    public function peutEtreRestauvee(): bool
    {
        // Vérifier si une classe avec le même nom n'existe pas déjà dans l'établissement
        return !Classe::where('nom', $this->nom)
            ->where('etablissement_id', $this->etablissement_id)
            ->exists();
    }

    /**
     * Restaurer la classe
     */
    public function restaurer(): ?Classe
    {
        if (!$this->peutEtreRestauvee()) {
            throw new \Exception("Une classe avec le nom '{$this->nom}' existe déjà dans cet établissement.");
        }

        $classe = Classe::create([
            'nom' => $this->nom,
            'code_classe' => $this->code_classe ?? $this->genererCode(),
            'niveau_id' => $this->niveau_id,
            'section_id' => $this->section_id,
            'section_lettre' => $this->section_lettre,
            'etablissement_id' => $this->etablissement_id,
            'annee_scolaire_id' => $this->annee_scolaire_id,
            'effectif_max' => $this->effectif_max,
            'salle' => $this->salle,
            'active' => true,
        ]);

        return $classe;
    }

    /**
     * Générer un code unique pour la classe restaurée
     */
    private function genererCode(): string
    {
        $base = 'REST-' . strtoupper(substr($this->nom, 0, 3)) . '-' . date('y');
        $code = $base;
        $counter = 1;
        
        while (Classe::where('code_classe', $code)->exists()) {
            $code = $base . '-' . $counter;
            $counter++;
        }
        
        return $code;
    }

    /**
     * Obtenir les statistiques des archives
     */
    public static function getStatistiques(?int $etablissementId = null): array
    {
        $query = self::query();
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }

        $total = $query->count();
        
        $parAnnee = $query->clone()
            ->selectRaw('YEAR(date_fermeture) as annee, COUNT(*) as total')
            ->groupBy('annee')
            ->orderBy('annee', 'desc')
            ->get()
            ->pluck('total', 'annee')
            ->toArray();

        $parMotif = $query->clone()
            ->selectRaw('motif, COUNT(*) as total')
            ->groupBy('motif')
            ->get()
            ->pluck('total', 'motif')
            ->toArray();

        $parNiveau = $query->clone()
            ->with('niveau')
            ->get()
            ->groupBy('niveau.nom')
            ->map->count()
            ->toArray();

        return [
            'total' => $total,
            'par_annee' => $parAnnee,
            'par_motif' => $parMotif,
            'par_niveau' => $parNiveau,
            'moyenne_effectif' => $query->clone()->avg('effectif_max') ?? 0,
        ];
    }

    /**
     * Obtenir les motifs de fermeture distincts
     */
    public static function getMotifsDistincts(?int $etablissementId = null): array
    {
        $query = self::select('motif')
            ->distinct()
            ->whereNotNull('motif')
            ->orderBy('motif');
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        return $query->pluck('motif')->toArray();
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
        static::creating(function ($historique) {
            /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth();
            
            if (empty($historique->etablissement_id) && $auth->check()) {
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
                        $historique->etablissement_id = $user->personne->etablissement_id;
                    } elseif ($user->enseignant_id) {
                        if (method_exists($user, 'enseignant') && $user->enseignant) {
                            $historique->etablissement_id = $user->enseignant->etablissement_id;
                        }
                    }
                }
            }

            // Si toujours pas d'établissement mais qu'on a une classe_id
            if (empty($historique->etablissement_id) && $historique->classe_id) {
                $classe = Classe::find($historique->classe_id);
                if ($classe) {
                    $historique->etablissement_id = $classe->etablissement_id;
                }
            }
        });

        // Valider avant création
        static::creating(function ($historique) {
            // Si pas de date de fermeture, mettre la date actuelle
            if (empty($historique->date_fermeture)) {
                $historique->date_fermeture = now();
            }
        });
    }
}