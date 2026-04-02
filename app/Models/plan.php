<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'plans';

    protected $fillable = [
        'code_plan',
        'nom_plan',
        'description',
        'couleur_hex',
        'icone',
        'prix_mensuel',
        'prix_annuel',
        'prix_trimestriel',
        'prix_semestriel',
        'devise_id',
        'nb_etablissements',
        'max_eleves',
        'max_enseignants',
        'max_classes',
        'max_etablissements',
        'stockage_max_mb',
        'modules_inclus',
        'mode_paiement_acceptes',
        'support_niveau',
        'periode_essai_jours',
        'est_populaire',
        'badge_texte',
        'ordre_affichage',
        'actif',
        'visible_public',
        'batch_id'
    ];

    protected $casts = [
        'prix_mensuel' => 'decimal:2',
        'prix_annuel' => 'decimal:2',
        'prix_trimestriel' => 'decimal:2',
        'prix_semestriel' => 'decimal:2',
        'modules_inclus' => 'array',
        'mode_paiement_acceptes' => 'array',
        'est_populaire' => 'boolean',
        'actif' => 'boolean',
        'visible_public' => 'boolean',
        'nb_etablissements' => 'integer',
        'max_eleves' => 'integer',
        'max_enseignants' => 'integer',
        'max_classes' => 'integer',
        'max_etablissements' => 'integer',
        'stockage_max_mb' => 'integer',
        'periode_essai_jours' => 'integer',
        'ordre_affichage' => 'integer'
    ];

    protected $attributes = [
        'couleur_hex' => '#007bff',
        'icone' => 'fas-crown',
        'devise_id' => 1,
        'nb_etablissements' => 1,
        'max_etablissements' => 1,
        'support_niveau' => 'standard',
        'periode_essai_jours' => 0,
        'est_populaire' => false,
        'ordre_affichage' => 0,
        'actif' => true,
        'visible_public' => true
    ];

    // ============================================
    // RELATIONS
    // ============================================

    public function devise()
    {
        return $this->belongsTo(Devise::class, 'devise_id');
    }

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class, 'plan_id');
    }

    // ============================================
    // ACCESSORS & MUTATORS
    // ============================================

    public function getPrixMensuelFormateAttribute(): string
    {
        $prix = (float) ($this->prix_mensuel ?? 0);
        $devise = $this->devise?->code ?? 'FC';
        return $prix > 0 ? number_format($prix, 0, ',', ' ') . ' ' . $devise : 'Gratuit';
    }

    public function getModulesListAttribute(): array
    {
        return is_array($this->modules_inclus) ? $this->modules_inclus : [];
    }

    public function getModesPaiementListAttribute(): array
    {
        return is_array($this->mode_paiement_acceptes) ? $this->mode_paiement_acceptes : [];
    }

    public function aModule(string $module): bool
    {
        return in_array($module, $this->modules_list);
    }

    public function acceptePaiement(string $mode): bool
    {
        return in_array($mode, $this->modes_paiement_list);
    }

    public function getSupportLibelleAttribute(): string
    {
        return match($this->support_niveau) {
            'standard' => 'Standard',
            'prioritaire' => 'Prioritaire',
            'dedie' => 'Dédié',
            default => 'Standard'
        };
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopeActifs($query)
    {
        return $query->where('actif', true);
    }

    public function scopeVisibles($query)
    {
        return $query->where('visible_public', true);
    }

    public function scopePopulaires($query)
    {
        return $query->where('est_populaire', true);
    }

    public function scopeOrdonne($query)
    {
        return $query->orderBy('ordre_affichage');
    }
    /**
 * Retourne la description du support
 */
    public function getSupportDescriptionAttribute(): string
    {
        return match($this->support_niveau) {
            'standard' => 'Support inclus : Standard (assistance par email, réponse sous 48h ouvrées)',
            'prioritaire' => 'Support inclus : Prioritaire (assistance email et téléphone, réponse sous 24h ouvrées)',
            'dedie' => 'Support inclus : Dédié (assistance 24h/24, gestionnaire dédié, réponse immédiate)',
            default => 'Support inclus : Standard'
        };
    }
}