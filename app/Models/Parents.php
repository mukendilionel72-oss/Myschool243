<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Parents extends Model
{
     use ScopeByEtablissement;
    use SoftDeletes;

    protected $table = 'parents';

    protected $fillable = [
        'inscription_id',
        'personne_id'
    ];

    protected $casts = [
        'inscription_id' => 'integer',
        'personne_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    /**
     * Relation avec l'inscription
     */
    public function inscription(): BelongsTo
    {
        return $this->belongsTo(Inscription::class, 'inscription_id');
    }

    /**
     * Relation avec la personne
     */
    public function personne(): BelongsTo
    {
        return $this->belongsTo(Personne::class, 'personne_id');
    }

    /**
     * Relation avec les élèves via la table pivot parent_eleve
     */
    public function eleves(): BelongsToMany
    {
        return $this->belongsToMany(
            Eleve::class, 
            'parent_eleve', 
            'parent_id', 
            'eleve_id'
        )->withPivot('lien_parental', 'responsable_legal', 'autorise_recuperer')
         ->withTimestamps();
    }

    /**
     * Relation avec les liens parent-élève
     */
    public function parentEleves(): HasMany
    {
        return $this->hasMany(ParentEleve::class, 'parent_id');
    }

    /**
     * Relation avec l'utilisateur (compte de connexion)
     * UTILISER CETTE MÉTHODE DANS LE CONTROLLER !
     */
    public function utilisateur()
    {
        return $this->hasOne(Utilisateur::class, 'parent_id');
    }

    /**
     * Récupérer le nom complet du parent via la personne associée
     */
    public function getNomCompletAttribute(): ?string
    {
        return $this->personne?->nom_complet;
    }

    /**
     * Récupérer le téléphone du parent via l'inscription
     */
    public function getTelephoneAttribute(): ?string
    {
        return $this->inscription?->telephone_parent;
    }

    /**
     * Récupérer l'email du parent via l'inscription
     */
    public function getEmailAttribute(): ?string
    {
        return $this->inscription?->email_parent;
    }

    /**
     * Scope pour filtrer les parents actifs
     */
    public function scopeActifs($query)
    {
        return $query->whereHas('eleves', function($q) {
            $q->where('statut', 'actif');
        });
    }

    /**
     * Scope pour rechercher un parent
     */
    public function scopeSearch($query, $search)
    {
        if (!$search) return $query;

        return $query->whereHas('personne', function($q) use ($search) {
            $q->where('nom_complet', 'like', "%{$search}%");
        })->orWhereHas('inscription', function($q) use ($search) {
            $q->where('telephone_parent', 'like', "%{$search}%")
              ->orWhere('email_parent', 'like', "%{$search}%");
        });
    }
}