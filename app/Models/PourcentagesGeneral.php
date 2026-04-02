<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PourcentagesGeneral
 * 
 * @property int $id
 * @property int $eleve_id
 * @property int $periode_id
 * @property float $pourcentage_general
 * @property int|null $rang_classe
 * @property string|null $decision
 * @property string|null $mention
 * @property string|null $appreciation
 * @property float|null $note_conduite
 * @property Carbon|null $date_calcul
 * 
 * @property Eleve $elefe
 * @property PeriodesScolaire $periodes_scolaire
 *
 * @package App\Models
 */
class PourcentagesGeneral extends Model
{
	 use ScopeByEtablissement;

	protected $table = 'pourcentages_general';
	public $timestamps = false;

	protected $casts = [
		'eleve_id' => 'int',
		'periode_id' => 'int',
		'pourcentage_general' => 'float',
		'rang_classe' => 'int',
		'note_conduite' => 'float',
		'date_calcul' => 'datetime'
	];

	protected $fillable = [
		'eleve_id',
		'periode_id',
		'pourcentage_general',
		'rang_classe',
		'decision',
		'mention',
		'appreciation',
		'note_conduite',
		'date_calcul'
	];

	public function elefe()
	{
		return $this->belongsTo(Eleve::class, 'eleve_id');
	}

	public function periodes_scolaire()
	{
		return $this->belongsTo(PeriodesScolaire::class, 'periode_id');
	}
}
