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
 * Class AnneesScolaire
 * 
 * @property int $id
 * @property string $annee
 * @property string|null $description
 * @property Carbon $date_debut
 * @property Carbon $date_fin
 * @property Carbon|null $date_limite_inscription
 * @property Carbon|null $date_limite_desistement
 * @property string|null $statut
 * @property int $etablissement_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Etablissement $etablissement
 * @property Collection|Classe[] $classes
 * @property Collection|FrScolaire[] $frais_scolaires
 * @property Collection|Inscription[] $inscriptions
 * @property Collection|Matiere[] $matieres
 * @property Collection|Paiement[] $paiements
 * @property Collection|PeriodesScolaire[] $periodes_scolaires
 *
 * @package App\Models
 */
class AnneesScolaire extends Model
{
	use ScopeByEtablissement;
	protected $table = 'annees_scolaires';

	protected $casts = [
		'date_debut' => 'datetime',
		'date_fin' => 'datetime',
		'date_limite_inscription' => 'datetime',
		'date_limite_desistement' => 'datetime',
		'etablissement_id' => 'int'
	];

	protected $fillable = [
		'annee',
		'description',
		'date_debut',
		'date_fin',
		'date_limite_inscription',
		'date_limite_desistement',
		'statut',
		'etablissement_id'
	];

	public function etablissement()
	{
		return $this->belongsTo(Etablissement::class);
	}

	public function classes()
	{
		return $this->hasMany(Classe::class, 'annee_scolaire_id');
	}

	public function frais_scolaires()
	{
		return $this->hasMany(FrScolaire::class, 'annee_scolaire_id');
	}

	public function inscriptions()
	{
		return $this->hasMany(Inscription::class, 'annee_scolaire_id');
	}

	public function matieres()
	{
		return $this->hasMany(Matiere::class, 'annee_scolaire_id');
	}

	public function paiements()
	{
		return $this->hasMany(Paiement::class, 'annee_scolaire_id');
	}

	public function periodes_scolaires()
	{
		return $this->hasMany(PeriodesScolaire::class, 'annee_scolaire_id');
	}
}
