<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VParentsComplet
 * 
 * @property int $parent_id
 * @property int|null $personne_id
 * @property int $inscription_id
 * @property string $nom_complet_parent
 * @property string $telephone_parent
 * @property string|null $email_parent
 * @property string $lien_legal
 * @property string|null $profession_parent
 * @property string|null $personne_nom
 * @property string|null $photo_url
 * @property Carbon|null $created_at
 *
 * @package App\Models
 */
class VParentsComplet extends Model
{

	protected $table = 'v_parents_complets';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'parent_id' => 'int',
		'personne_id' => 'int',
		'inscription_id' => 'int'
	];

	protected $fillable = [
		'parent_id',
		'personne_id',
		'inscription_id',
		'nom_complet_parent',
		'telephone_parent',
		'email_parent',
		'lien_legal',
		'profession_parent',
		'personne_nom',
		'photo_url'
	];
}
