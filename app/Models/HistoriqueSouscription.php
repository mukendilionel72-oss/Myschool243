<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueSouscription extends Model
{

    use HasFactory;

    protected $table = 'historique_souscriptions';

    public $timestamps = false;

    protected $fillable = [
        'souscription_id',
        'etablissement_id',
        'action',
        'ancien_plan_id',
        'nouveau_plan_id',
        'date_action',
        'utilisateur_id',
        'motif',
        'details'
    ];

    protected $casts = [
        'date_action' => 'datetime',
        'details' => 'array'
    ];

    const ACTIONS = [
        'creation' => 'Création',
        'changement_plan' => 'Changement de plan',
        'renouvellement' => 'Renouvellement',
        'suspension' => 'Suspension',
        'reprise' => 'Reprise',
        'resiliation' => 'Résiliation',
        'paiement' => 'Paiement'
    ];

    /**
     * Relation avec la souscription
     */
    public function souscription()
    {
        return $this->belongsTo(Souscription::class, 'souscription_id');
    }

    /**
     * Relation avec l'établissement
     */
    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    /**
     * Relation avec l'ancien plan
     */
    public function ancienPlan()
    {
        return $this->belongsTo(Plan::class, 'ancien_plan_id');
    }

    /**
     * Relation avec le nouveau plan
     */
    public function nouveauPlan()
    {
        return $this->belongsTo(Plan::class, 'nouveau_plan_id');
    }

    /**
     * Relation avec l'utilisateur qui a effectué l'action
     */
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    /**
     * Récupère le libellé de l'action
     */
    public function getActionLibelleAttribute()
    {
        return self::ACTIONS[$this->action] ?? $this->action;
    }

    /**
     * Récupère la couleur de l'action
     */
    public function getActionColorAttribute()
    {
        return match($this->action) {
            'creation', 'reprise', 'renouvellement', 'paiement' => 'success',
            'changement_plan' => 'info',
            'suspension' => 'warning',
            'resiliation' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Scope pour les actions d'un type spécifique
     */
    public function scopeOfAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope pour la période
     */
    public function scopeEntreDates($query, $debut, $fin)
    {
        return $query->whereBetween('date_action', [$debut, $fin]);
    }
}