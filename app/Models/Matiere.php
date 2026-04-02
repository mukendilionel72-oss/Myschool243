<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Matiere extends Model
{
	 use ScopeByEtablissement;

    protected $table = 'matieres';

    // ✅ STATUTS POSSIBLES POUR LES MATIÈRES
    const STATUTS = [
        'actif' => 'Active',
        'archive' => 'Archivée',
        'inactif' => 'Inactive'
    ];

    // ✅ TYPES POSSIBLES POUR LES MATIÈRES
    const TYPES = [
        'obligatoire' => 'Obligatoire',
        'optionnelle' => 'Optionnelle',
        'activite' => 'Activité'
    ];

    protected $fillable = [
        'code',
        'batch_id',
        'nom',
        'coefficient',
        'volume_horaire_semaine',
        'type',
        'niveau_id',
        'etablissement_id',
        'annee_scolaire_id',
        'description',
        'observations',
        'programme',
        'langue',
        'statut' // ✅ AJOUT DU STATUT
    ];

    protected $casts = [
        'coefficient' => 'decimal:2',
        'volume_horaire_semaine' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * ✅ CONSTRUCTEUR - Valeurs par défaut
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        
        if (!isset($this->statut)) {
            $this->statut = 'actif';
        }
    }

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec le niveau scolaire
     */
    public function niveau(): BelongsTo
    {
        return $this->belongsTo(NiveauxScolaire::class, 'niveau_id');
    }

    /**
     * Relation avec l'établissement
     */
    public function etablissement(): BelongsTo
    {
        return $this->belongsTo(Etablissement::class);
    }

    /**
     * Relation avec l'année scolaire
     */
    public function annees_scolaire(): BelongsTo
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    /**
     * Alias pour annees_scolaire
     */
    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    /**
     * Relation avec les cours
     */
    public function cours(): HasMany
    {
        return $this->hasMany(Cour::class, 'matiere_id');
    }

   

    // ============================================
    // SCOPES - FILTRES
    // ============================================

    /**
     * ✅ Scope pour exclure les archivés par défaut
     */
    public function scopeActif($query)
    {
        return $query->where('statut', '!=', 'archive');
    }

    /**
     * Scope pour filtrer par statut
     */
    public function scopeOfStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour filtrer par établissement
     */
    public function scopeOfEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour filtrer par année scolaire
     */
    public function scopeOfAnneeScolaire($query, $anneeScolaireId)
    {
        return $query->where('annee_scolaire_id', $anneeScolaireId);
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour filtrer par niveau
     */
    public function scopeOfNiveau($query, $niveauId)
    {
        return $query->where('niveau_id', $niveauId);
    }

    /**
     * Scope pour les matières avec coefficient minimum
     */
    public function scopeCoefficientMin($query, $coefficient)
    {
        return $query->where('coefficient', '>=', $coefficient);
    }

    /**
     * ✅ Scope de recherche
     */
    public function scopeRecherche($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nom', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('type', 'like', "%{$search}%")
              ->orWhereHas('etablissement', function($sub) use ($search) {
                  $sub->where('nom', 'like', "%{$search}%")
                       ->orWhere('sigle', 'like', "%{$search}%");
              })
              ->orWhereHas('niveau', function($sub) use ($search) {
                  $sub->where('nom', 'like', "%{$search}%");
              });
        });
    }

    /**
     * ✅ Scope de tri
     */
    public function scopeTrierPar($query, $sortBy, $sortDir = 'asc')
    {
        $sortableColumns = [
            'code' => 'code',
            'nom' => 'nom',
            'coefficient' => 'coefficient',
            'volume_horaire' => 'volume_horaire_semaine',
            'type' => 'type',
            'statut' => 'statut',
            'created_at' => 'created_at',
        ];

        if (array_key_exists($sortBy, $sortableColumns)) {
            return $query->orderBy($sortableColumns[$sortBy], $sortDir);
        }

        return $query->orderBy('nom', 'asc');
    }

    // ============================================
    // ACCESSORS - ATTRIBUTS CALCULÉS
    // ============================================

    /**
     * ✅ Accesseur pour le libellé du statut
     */
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut ?? 'Inconnu';
    }

    /**
     * ✅ Accesseur pour la couleur du badge de statut
     */
    public function getStatutCouleurAttribute(): string
    {
        return match($this->statut) {
            'actif' => 'success',
            'archive' => 'secondary',
            'inactif' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Accesseur pour le libellé du type
     */
    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type ?? 'Non spécifié';
    }

    /**
     * Accesseur pour la couleur du badge de type
     */
    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'obligatoire' => 'success',
            'optionnelle' => 'warning',
            'activite'    => 'info',
            default       => 'secondary'
        };
    }

    /**
     * ✅ Accesseur pour le nom complet formaté
     */
    public function getNomFormateAttribute(): string
    {
        return $this->nom . ($this->coefficient ? ' (Coef: ' . $this->coefficient . ')' : '');
    }

    /**
     * ✅ Accesseur pour l'initiale
     */
    public function getInitialeAttribute(): string
    {
        return strtoupper(substr($this->nom, 0, 1));
    }

    /**
     * ✅ Vérifier si la matière est archivée
     */
    public function isArchive(): bool
    {
        return $this->statut === 'archive';
    }

    /**
     * ✅ Vérifier si la matière est active
     */
    public function isActif(): bool
    {
        return $this->statut === 'actif';
    }

    // ============================================
    // MÉTHODES D'ARCHIVAGE
    // ============================================

    /**
     * ✅ Archiver une matière
     */
    public function archiver(?string $motif = 'Archivage manuel'): bool
    {
        if ($this->cours()->exists()) {
            throw new \Exception('Impossible d\'archiver une matière utilisée dans des cours.');
        }

        DB::beginTransaction();
        try {
            // Sauvegarder dans l'historique
            Matiere::create([
                'matiere_id' => $this->id,
                'code' => $this->code,
                'nom' => $this->nom,
                'coefficient' => $this->coefficient,
                'volume_horaire_semaine' => $this->volume_horaire_semaine,
                'type' => $this->type,
                'niveau_id' => $this->niveau_id,
                'etablissement_id' => $this->etablissement_id,
                'annee_scolaire_id' => $this->annee_scolaire_id,
                'description' => $this->description,
                'observations' => $this->observations,
                'programme' => $this->programme,
                'langue' => $this->langue,
                'date_archivage' => now(),
                'motif' => $motif
            ]);

            // Archiver la matière
            $this->statut = 'archive';
            $this->save();

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * ✅ Réactiver une matière archivée
     */
    public function reactiver(): bool
    {
        if (!$this->isArchive()) {
            throw new \Exception('Seules les matières archivées peuvent être réactivées.');
        }

        $this->statut = 'actif';
        return $this->save();
    }

    // ============================================
    // BOOT ET GÉNÉRATION DE CODE
    // ============================================

    /**
     * Boot method pour générer le code automatiquement
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($matiere) {
            if (empty($matiere->statut)) {
                $matiere->statut = 'actif';
            }
            if (empty($matiere->code)) {
                $matiere->code = self::generateCode($matiere);
            }
        });

        static::updating(function ($matiere) {
            // Empêcher la modification des matières archivées
            if ($matiere->getOriginal('statut') === 'archive' && $matiere->statut === 'archive') {
                throw new \Exception('Impossible de modifier une matière archivée.');
            }
        });
    }

    /**
     * Générer un code unique pour la matière
     */
    private static function generateCode($matiere): string
    {
        $prefix = 'MAT';
        
        $etablissement = Etablissement::find($matiere->etablissement_id);
        $etabCode = $etablissement ? substr(strtoupper(preg_replace('/[^A-Za-z]/', '', $etablissement->nom)), 0, 3) : 'ETB';
        
        $nomCode = substr(strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $matiere->nom)), 0, 4);
        
        $year = date('y');
        
        $baseCode = "{$prefix}-{$etabCode}-{$nomCode}-{$year}";
        $baseCode = strtoupper($baseCode);
        
        $code = $baseCode;
        $counter = 1;
        
        while (self::where('code', $code)->exists()) {
            $code = $baseCode . '-' . $counter;
            $counter++;
        }
        
        return $code;
    }
}