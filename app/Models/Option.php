<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Option extends Model
{
    use ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'options';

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
        'code_option',
        'nom_option',
        'description',
        'section_id',
        'etablissement_id',
        'active'
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'section_id' => 'integer',
        'etablissement_id' => 'integer',
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    const ACTIVE = true;
    const INACTIVE = false;

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec la section parente
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    /**
     * Relation avec l'établissement
     */
    public function etablissement(): BelongsTo
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    /**
     * Relation avec les classes qui ont cette option
     */
    public function classes(): HasMany
    {
        return $this->hasMany(Classe::class, 'option_id');
    }

    /**
     * Relation avec les matières spécifiques à cette option
     */
    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class, 'option_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les options actives
     */
    public function scopeActives($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope pour les options inactives
     */
    public function scopeInactives($query)
    {
        return $query->where('active', false);
    }

    /**
     * Scope pour filtrer par section
     */
    public function scopePourSection($query, $sectionId)
    {
        return $query->where('section_id', $sectionId);
    }

    /**
     * Scope pour filtrer par établissement
     */
    public function scopePourEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour filtrer par code
     */
    public function scopeAvecCode($query, $code)
    {
        return $query->where('code_option', 'like', "%{$code}%");
    }

    /**
     * Scope pour filtrer par nom
     */
    public function scopeAvecNom($query, $nom)
    {
        return $query->where('nom_option', 'like', "%{$nom}%");
    }

    /**
     * Scope pour filtrer par établissement (alias)
     */
    public function scopeDeLEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour trier par ordre alphabétique
     */
    public function scopeOrdonnees($query)
    {
        return $query->orderBy('nom_option');
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le libellé complet (code + nom)
     */
    public function getLibelleCompletAttribute(): string
    {
        return $this->code_option . ' - ' . $this->nom_option;
    }

    /**
     * Obtenir la couleur du badge pour le statut
     */
    public function getStatutColorAttribute(): string
    {
        return $this->active ? 'success' : 'secondary';
    }

    /**
     * Obtenir l'icône du statut
     */
    public function getStatutIconAttribute(): string
    {
        return $this->active ? 'feather-check-circle' : 'feather-x-circle';
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLibelleAttribute(): string
    {
        return $this->active ? 'Active' : 'Inactive';
    }

    /**
     * Obtenir le nombre de classes utilisant cette option
     */
    public function getNombreClassesAttribute(): int
    {
        return $this->classes()->count();
    }

    /**
     * Obtenir le nombre de matières associées
     */
    public function getNombreMatieresAttribute(): int
    {
        return $this->matieres()->count();
    }

    /**
     * Obtenir le nom de la section parente
     */
    public function getSectionNomAttribute(): ?string
    {
        return $this->section?->nom_section;
    }

    /**
     * Obtenir le code de la section parente
     */
    public function getSectionCodeAttribute(): ?string
    {
        return $this->section?->code_section;
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Activer l'option
     */
    public function activer(): bool
    {
        $this->active = true;
        return $this->save();
    }

    /**
     * Désactiver l'option
     */
    public function desactiver(): bool
    {
        $this->active = false;
        return $this->save();
    }

    /**
     * Vérifier si l'option peut être supprimée
     */
    public function peutEtreSupprimee(): bool
    {
        return $this->classes()->count() === 0 && $this->matieres()->count() === 0;
    }

    /**
     * Obtenir les statistiques d'utilisation
     */
    public function getStatistiquesUtilisation(): array
    {
        return [
            'classes' => $this->nombre_classes,
            'matieres' => $this->nombre_matieres,
        ];
    }

    /**
     * Obtenir toutes les options pour un select
     */
    public static function getForSelect(?int $etablissementId = null): array
    {
        $query = self::actives()->ordonnees();
        
        if ($etablissementId) {
            $query->pourEtablissement($etablissementId);
        }
        
        return $query->get()->pluck('libelle_complet', 'id')->toArray();
    }

    /**
     * Obtenir les options groupées par section
     */
    public static function getGroupeesParSection(?int $etablissementId = null): array
    {
        $query = self::with('section')->actives()->ordonnees();
        
        if ($etablissementId) {
            $query->pourEtablissement($etablissementId);
        }
        
        $options = $query->get();
        
        $resultat = [];
        foreach ($options as $option) {
            $sectionNom = $option->section?->nom_section ?? 'Sans section';
            if (!isset($resultat[$sectionNom])) {
                $resultat[$sectionNom] = [];
            }
            $resultat[$sectionNom][$option->id] = $option->libelle_complet;
        }
        
        return $resultat;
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

        // Valider avant création
        static::creating(function ($option) {
            // Vérifier l'unicité du code par établissement
            if (self::where('code_option', $option->code_option)
                    ->where('etablissement_id', $option->etablissement_id)
                    ->exists()) {
                throw new \Exception("Le code option '{$option->code_option}' existe déjà pour cet établissement.");
            }
        });

        // Valider avant mise à jour
        static::updating(function ($option) {
            // Vérifier l'unicité du code par établissement (sauf pour lui-même)
            if (self::where('code_option', $option->code_option)
                    ->where('etablissement_id', $option->etablissement_id)
                    ->where('id', '!=', $option->id)
                    ->exists()) {
                throw new \Exception("Le code option '{$option->code_option}' existe déjà pour cet établissement.");
            }
        });

        // Vérifier avant suppression
        static::deleting(function ($option) {
            if (!$option->peutEtreSupprimee()) {
                throw new \Exception("Impossible de supprimer cette option car elle est utilisée par des classes ou des matières.");
            }
        });
    }
}