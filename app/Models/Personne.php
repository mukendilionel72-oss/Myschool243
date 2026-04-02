<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Models\Eleve;
use App\Models\Plateforme;
use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Personne
 * 
 * @property int $id
 * @property string $type
 * @property string $nom_complet
 * @property string|null $photo_url
 * @property int $etablissement_id
 * @property int|null $plateforme_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property Etablissement $etablissement
 * @property Collection|Eleve[] $eleves
 * @property Enseignant|null $enseignant
 * @property Collection|Parents[] $parents
 * @property Utilisateur|null $utilisateur
 *
 * @package App\Models
 */
class Personne extends Model
{
    use ScopeByEtablissement;
    use SoftDeletes;
    
    protected $table = 'personnes';

    protected $casts = [
        'etablissement_id' => 'int',
        'plateforme_id' => 'int',
        'deleted_at' => 'datetime'
    ];

    protected $dates = [
        'deleted_at'
    ];

    protected $fillable = [
        'type',
        'nom_complet',
        'photo_url',
        'etablissement_id',
        'plateforme_id'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }

    public function plateforme()
    {
        return $this->belongsTo(Plateforme::class);
    }
   

    public function eleves()
    {
        return $this->hasMany(Eleve::class);
    }

    public function enseignant()
    {
        return $this->hasOne(Enseignant::class);
    }

    public function parents()
    {
        return $this->hasMany(Parents::class);
    }

    public function utilisateur()
    {
        return $this->hasOne(Utilisateur::class);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifier si la personne est rattachée à la plateforme (Super Admin)
     */
    public function estDeLaPlateforme(): bool
    {
        return !is_null($this->plateforme_id);
    }

    /**
     * Vérifier si la personne est rattachée à un établissement
     */
    public function estDunEtablissement(): bool
    {
        return !is_null($this->etablissement_id);
    }
}