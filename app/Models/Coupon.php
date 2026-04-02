<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
	 use ScopeByEtablissement;

    use HasFactory, SoftDeletes;

    protected $table = 'coupons';

    protected $fillable = [
        'code_coupon',
        'description',
        'type_reduction',
        'valeur_reduction',
        'devise_id',
        'date_debut',
        'date_fin',
        'utilisations_max',
        'utilisations_actuelles',
        'plan_ids',
        'premiere_souscription_only',
        'actif'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'valeur_reduction' => 'decimal:2',
        'plan_ids' => 'array',
        'premiere_souscription_only' => 'boolean',
        'actif' => 'boolean',
        'utilisations_max' => 'integer',
        'utilisations_actuelles' => 'integer'
    ];

    const TYPES_REDUCTION = [
        'pourcentage' => 'Pourcentage',
        'montant_fixe' => 'Montant fixe'
    ];

    /**
     * Relation avec la devise
     */
    public function devise()
    {
        return $this->belongsTo(Devise::class, 'devise_id');
    }

    /**
     * Vérifie si le coupon est valide
     */
    public function estValide($planId = null, $premiereSouscription = false)
    {
        // Vérifier si actif
        if (!$this->actif) {
            return false;
        }

        // Vérifier les dates
        $now = now();
        if ($now < $this->date_debut || $now > $this->date_fin) {
            return false;
        }

        // Vérifier le nombre d'utilisations
        if ($this->utilisations_max && $this->utilisations_actuelles >= $this->utilisations_max) {
            return false;
        }

        // Vérifier si c'est pour première souscription seulement
        if ($this->premiere_souscription_only && !$premiereSouscription) {
            return false;
        }

        // Vérifier si le plan est concerné
        if ($planId && !empty($this->plan_ids) && !in_array($planId, $this->plan_ids)) {
            return false;
        }

        return true;
    }

    /**
     * Calcule le montant après réduction
     */
    public function appliquerReduction($montant)
    {
        if ($this->type_reduction === 'pourcentage') {
            return $montant * (1 - ($this->valeur_reduction / 100));
        } else {
            // Montant fixe
            $reduction = $this->valeur_reduction;
            return max(0, $montant - $reduction);
        }
    }

    /**
     * Incrémente le compteur d'utilisations
     */
    public function incrementerUtilisations()
    {
        $this->increment('utilisations_actuelles');
    }

  /**
 * Récupère la valeur de réduction formatée
 */
public function getReductionFormateeAttribute()
{
    if ($this->type_reduction === 'pourcentage') {
        return $this->valeur_reduction . '%';
    } else {
        // Conversion explicite en float pour number_format
        $montant = (float) ($this->valeur_reduction ?? 0);
        $devise = $this->devise->code ?? '';
        return number_format($montant, 0, ',', ' ') . ' ' . $devise;
    }
}

    /**
     * Scope pour les coupons valides
     */
    public function scopeValides($query)
    {
        return $query->where('actif', true)
                     ->where('date_debut', '<=', now())
                     ->where('date_fin', '>=', now())
                     ->where(function($q) {
                         $q->whereNull('utilisations_max')
                           ->orWhereColumn('utilisations_actuelles', '<', 'utilisations_max');
                     });
    }

    /**
     * Scope pour un code spécifique
     */
    public function scopeByCode($query, $code)
    {
        return $query->where('code_coupon', $code);
    }
}