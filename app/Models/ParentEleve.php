<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ParentEleve
 * 
 * @property int $id
 * @property int $parent_id
 * @property int $eleve_id
 * @property string $lien_parental
 * @property bool|null $responsable_legal
 * @property bool|null $autorise_recuperer
 * @property Carbon|null $created_at
 * 
 * @property Eleve $eleve
 * @property Parents $parent  // CHANGÉ: Parent -> Parents
 *
 * @package App\Models
 */
class ParentEleve extends Model
{
	 use ScopeByEtablissement;

    protected $table = 'parent_eleve';
    
    /**
     * IMPORTANT: Activer les timestamps car la table a 'created_at'
     */
    public $timestamps = false; // ou true selon votre structure
    
    /**
     * Si votre table a 'created_at' mais pas 'updated_at', configurez ainsi:
     */
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $casts = [
        'parent_id' => 'int',
        'eleve_id' => 'int',
        'responsable_legal' => 'boolean',  // CHANGÉ: 'bool' -> 'boolean'
        'autorise_recuperer' => 'boolean', // CHANGÉ: 'bool' -> 'boolean'
        'created_at' => 'datetime'
    ];

    protected $fillable = [
        'parent_id',
        'eleve_id',
        'lien_parental',
        'responsable_legal',
        'autorise_recuperer'
    ];

    /**
     * Relation avec l'élève
     * 
     * @return BelongsTo
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    /**
     * Relation avec le parent
     * CORRECTION: Utiliser Parents::class au lieu de Parent::class
     * 
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Parents::class, 'parent_id');
    }

    /**
     * Relation avec l'inscription via le parent
     * Méthode utilitaire pour accéder directement à l'inscription du parent
     */
    public function inscriptionParent()
    {
        return $this->hasOneThrough(
            Inscription::class,
            Parents::class,
            'id',           // Clé étrangère sur parents
            'id',           // Clé étrangère sur inscriptions
            'parent_id',    // Clé locale sur parent_eleve
            'inscription_id' // Clé locale sur parents
        );
    }

    /**
     * Vérifie si c'est le responsable légal
     */
    public function estResponsableLegal(): bool
    {
        return (bool) $this->responsable_legal;
    }

    /**
     * Vérifie si autorisé à récupérer l'élève
     */
    public function estAutoriseARecuperer(): bool
    {
        return (bool) $this->autorise_recuperer;
    }

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        // Événement lors de la création
        static::creating(function ($model) {
            if (!$model->created_at) {
                $model->created_at = now();
            }
        });
    }
}