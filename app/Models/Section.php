<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
    use ScopeByEtablissement;

    protected $table = 'sections';

    protected $fillable = [
        'code_section',
        'nom_section',
        'description',
        'niveau_min',
        'niveau_max',
        'etablissement_id',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean',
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
     * Relation avec les options de cette section
     */
    public function options(): HasMany
    {
        return $this->hasMany(Option::class, 'section_id');
    }

    /**
     * Relation avec les classes de cette section
     */
    public function classes(): HasMany
    {
        return $this->hasMany(Classe::class, 'section_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les sections actives
     */
    public function scopeActives($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope pour les sections inactives
     */
    public function scopeInactives($query)
    {
        return $query->where('active', false);
    }

    /**
     * Scope pour filtrer par établissement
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

    /**
     * Scope pour trier par nom
     */
    public function scopeOrdonnees($query)
    {
        return $query->orderBy('nom_section');
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le nombre d'options
     */
    public function getOptionsCountAttribute(): int
    {
        return $this->options()->count();
    }

    /**
     * Obtenir le nombre de classes
     */
    public function getClassesCountAttribute(): int
    {
        return $this->classes()->count();
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLibelleAttribute(): string
    {
        return $this->active ? 'Active' : 'Inactive';
    }

    /**
     * Obtenir la couleur du statut
     */
    public function getStatutColorAttribute(): string
    {
        return $this->active ? 'success' : 'secondary';
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Vérifier si la section peut être supprimée
     */
    public function peutEtreSupprimee(): bool
    {
        return $this->options()->count() === 0 && $this->classes()->count() === 0;
    }

    /**
     * Obtenir toutes les sections pour un select
     */
    public static function getForSelect(?int $etablissementId = null): array
    {
        $query = self::actives()->ordonnees();
        
        if ($etablissementId) {
            $query->pourEtablissement($etablissementId);
        }
        
        return $query->get()->pluck('nom_section', 'id')->toArray();
    }
}