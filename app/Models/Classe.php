<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Class
 * 
 * @property int $id
 * @property string $nom
 * @property string|null $code_classe
 * @property int $niveau_id
 * @property string|null $sous_niveau
 * @property int|null $section_id
 * @property string|null $section_lettre
 * @property int|null $enseignant_titulaire_id
 * @property string|null $salle
 * @property int|null $effectif_max
 * @property int $etablissement_id
 * @property int $annee_scolaire_id
 * @property bool|null $active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property AnneesScolaire $annees_scolaire
 * @property Etablissement $etablissement
 * @property NiveauxScolaire $niveaux_scolaire
 * @property Section|null $section
 * @property Collection|Communication[] $communications
 * @property Collection|Cour[] $cours
 * @property Collection|Eleve[] $eleves
 * @property Collection|Inscription[] $inscriptions
 *
 * @package App\Models
 */
class Classe extends Model
{
    use ScopeByEtablissement;
    
    protected $table = 'classes';

    protected $casts = [
        'niveau_id' => 'int',
        'section_id' => 'int',
        'enseignant_titulaire_id' => 'int',
        'effectif_max' => 'int',
        'etablissement_id' => 'int',
        'annee_scolaire_id' => 'int',
        'active' => 'bool'
    ];

    protected $fillable = [
        'nom',
        'code_classe',
        'niveau_id',
        'sous_niveau',
        'section_id',
        'section_lettre',
        'enseignant_titulaire_id',
        'salle',
        'effectif_max',
        'etablissement_id',
        'annee_scolaire_id',
        'active'
    ];

    public function annees_scolaire()
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }

    public function niveaux_scolaire()
    {
        return $this->belongsTo(NiveauxScolaire::class, 'niveau_id');
    }

    public function enseignant_titulaire()
    {
        return $this->belongsTo(Enseignant::class, 'enseignant_titulaire_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Relation avec l'option via section_id
     * Une option peut avoir plusieurs classes avec la même section_id
     */
    public function option()
    {
        return $this->belongsTo(Option::class, 'section_id', 'section_id');
    }

    public function niveau()
    {
        return $this->belongsTo(NiveauxScolaire::class, 'niveau_id');
    }

    public function communications()
    {
        return $this->hasMany(Communication::class, 'classe_id');
    }

    public function cours()
    {
        return $this->hasMany(Cour::class, 'classe_id');
    }

    public function eleves()
    {
        return $this->hasMany(Eleve::class, 'classe_actuelle_id');
    }

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'classe_sollicitee_id');
    }

    // ============================================
    // ACCESSEUR - NOM COMPLET DE LA CLASSE AVEC SECTION ET OPTION
    // ============================================

    /**
     * Obtenir le nom complet de la classe avec section et option
     * Exemple: "3ème Scientifique (Bio-Chimie)" ou "3ème Littéraire (Latin)"
     * ou "1ère Technique (Électricité)"
     */
    public function getNomCompletAttribute(): string
    {
        $nomComplet = $this->nom;
        
        // Ajouter la section si elle existe
        if ($this->section) {
            $nomComplet .= ' ' . $this->section->nom_section;
        }
        
        // Ajouter l'option si elle existe
        if ($this->option) {
            $nomComplet .= ' (' . $this->option->nom_option . ')';
        }
        
        return $nomComplet;
    }
    /**
     * Relation avec les présences
     */
    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class, 'classe_id');
    }
    /**
     * Alias pour getNomCompletAttribute
     */
    public function getNomComplet(): string
    {
        return $this->nom_complet;
    }
}