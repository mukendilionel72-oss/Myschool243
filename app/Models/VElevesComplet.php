<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VElevesComplet
 * 
 * @property int $eleve_id
 * @property int|null $personne_id
 * @property int $inscription_id
 * @property string $matricule
 * @property int|null $classe_actuelle_id
 * @property string|null $statut_scolaire
 * @property Carbon $date_entree
 * @property string $nom_complet_eleve
 * @property Carbon $date_naissance_eleve
 * @property string $sexe_eleve
 * @property string $lieu_naissance_eleve
 * @property string|null $nationalite_eleve
 * @property string|null $adresse_eleve
 * @property string|null $telephone_urgence
 * @property int $classe_sollicitee_id
 * @property string|null $photo_path_eleve
 * @property string|null $personne_nom
 * @property string|null $photo_url
 * @property string|null $classe_nom
 * @property Carbon|null $created_at
 *
 * @package App\Models
 */
class VElevesComplet extends Model
{

	protected $table = 'v_eleves_complets';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'eleve_id' => 'int',
		'personne_id' => 'int',
		'inscription_id' => 'int',
		'classe_actuelle_id' => 'int',
		'date_entree' => 'datetime',
		'date_naissance_eleve' => 'datetime',
		'classe_sollicitee_id' => 'int'
	];

	protected $fillable = [
		'eleve_id',
		'personne_id',
		'inscription_id',
		'matricule',
		'classe_actuelle_id',
		'statut_scolaire',
		'date_entree',
		'nom_complet_eleve',
		'date_naissance_eleve',
		'sexe_eleve',
		'lieu_naissance_eleve',
		'nationalite_eleve',
		'adresse_eleve',
		'telephone_urgence',
		'classe_sollicitee_id',
		'photo_path_eleve',
		'personne_nom',
		'photo_url',
		'classe_nom'
	];
}
