<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Enseignant
 * 
 * @property int $id
 * @property string $nom_complet
 * @property string $sexe
 * @property Carbon $date_naissance
 * @property string $telephone
 * @property string $email
 * @property string $adresse
 * @property string $contact_urgence_nom
 * @property string $matricule
 * @property string $diplome
 * @property string $specialite
 * @property Carbon $date_embauche
 * @property string $type_contrat
 * @property float $salaire_base
 * @property int $devise_id
 * @property int $etablissement_id
 * @property int $annee_scolaire_id
 * @property string $mode_paiement
 * @property string|null $statut
 * @property string|null $contact_urgence_tel
 * @property string|null $photo_url
 * @property string|null $lieu_naissance
 * @property string|null $nationalite
 * @property string|null $observations
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Devise $devise
 * @property Etablissement $etablissement
 * @property AnneesScolaire $annee_scolaire
 * @property Collection|EnseignantAbsence[] $enseignant_absences
 * @property Utilisateur|null $utilisateur
 *
 * @package App\Models
 */
class Enseignant extends Model
{
	 use ScopeByEtablissement;
	protected $table = 'enseignants';

	protected $casts = [
		'date_naissance' => 'datetime',
		'date_embauche' => 'datetime',
		'salaire_base' => 'float',
		'devise_id' => 'int',
		'etablissement_id' => 'int',
		'annee_scolaire_id' => 'int'
	];

	protected $fillable = [
		'nom_complet',
		'sexe',
		'date_naissance',
		'telephone',
		'email',
		'adresse',
		'contact_urgence_nom',
		'matricule',
		'diplome',
		'specialite',
		'date_embauche',
		'type_contrat',
		'salaire_base',
		'devise_id',
		'etablissement_id',
		'annee_scolaire_id',
		'mode_paiement',
		'statut',
		'contact_urgence_tel',
		'photo_url',
		'lieu_naissance',
		'nationalite',
		'observations'
	];

	public function devise()
	{
		return $this->belongsTo(Devise::class);
	}

	public function etablissement()
	{
		return $this->belongsTo(Etablissement::class);
	}

	public function annee_scolaire()
	{
		return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
	}

	public function enseignant_absences()
	{
		return $this->hasMany(EnseignantAbsence::class, 'enseignant_id');
	}

	public function utilisateur()
	{
		return $this->hasOne(Utilisateur::class);
	}
}