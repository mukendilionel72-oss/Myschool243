<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\ScopeByEtablissement; // 👈 AJOUT DU TRAIT
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Cour
 * 
 * @property int $id
 * @property int $classe_id
 * @property int $matiere_id
 * @property int $enseignant_id
 * @property string|null $jour_semaine
 * @property Carbon|null $heure_debut
 * @property Carbon|null $heure_fin
 * @property string|null $salle
 * @property int $annee_scolaire_id
 * @property string|null $statut
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Classe $class
 * @property Matiere $matiere
 * @property Collection|Absence[] $absences
 * @property Collection|Note[] $notes
 *
 * @package App\Models
 */
class Cour extends Model
{
    use ScopeByEtablissement; // 👈 AJOUT ICI

    protected $table = 'cours';

    protected $casts = [
        'classe_id' => 'int',
        'matiere_id' => 'int',
        'enseignant_id' => 'int',
        'heure_debut' => 'datetime',
        'heure_fin' => 'datetime',
        'annee_scolaire_id' => 'int'
    ];

    protected $fillable = [
        'classe_id',
        'matiere_id',
        'enseignant_id',
        'jour_semaine',
        'heure_debut',
        'heure_fin',
        'salle',
        'annee_scolaire_id',
        'statut'
    ];

    public function class()
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }

    public function anneesScolaire()
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    public function absences()
    {
        return $this->hasMany(Absence::class, 'cours_id');
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'cours_id');
    }
}