<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VUtilisateursComplet
 * 
 * @property int $utilisateur_id
 * @property string $username
 * @property string|null $email
 * @property string|null $telephone
 * @property bool|null $actif
 * @property Carbon|null $date_creation
 * @property string $nom_role
 * @property string $code_role
 * @property string $type_utilisateur
 * @property int|null $type_id
 * @property string|null $nom_complet
 * @property string|null $matricule
 * @property string|null $specialite
 * @property string|null $statut_enseignant
 * @property string|null $devise
 * @property string|null $contact_urgence_tel
 *
 * @package App\Models
 */
class VUtilisateursComplet extends Model
{

	protected $table = 'v_utilisateurs_complets';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'utilisateur_id' => 'int',
		'actif' => 'bool',
		'date_creation' => 'datetime',
		'type_id' => 'int'
	];

	protected $fillable = [
		'utilisateur_id',
		'username',
		'email',
		'telephone',
		'actif',
		'date_creation',
		'nom_role',
		'code_role',
		'type_utilisateur',
		'type_id',
		'nom_complet',
		'matricule',
		'specialite',
		'statut_enseignant',
		'devise',
		'contact_urgence_tel'
	];
}
