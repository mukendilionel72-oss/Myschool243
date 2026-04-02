<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evenement extends Model
{
	 use ScopeByEtablissement;

    use HasFactory, SoftDeletes;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'evenements';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etablissement_id',
        'titre',
        'type_evenement',
        'description',
        'date_debut',
        'date_fin',
        'lieu',
        'est_obligatoire',
        'concerne_qui',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'est_obligatoire' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Les constantes pour les types d'événements
     */
    const TYPE_PEDAGOGIQUE = 'pedagogique';
    const TYPE_EVALUATION = 'evaluation';
    const TYPE_ADMINISTRATIF = 'administratif';
    const TYPE_FERIE = 'ferie';
    const TYPE_CULTUREL = 'culturel';
    const TYPE_VACANCES = 'vacances';

    const TYPES_EVENEMENT = [
        self::TYPE_PEDAGOGIQUE => 'Pédagogique',
        self::TYPE_EVALUATION => 'Évaluation',
        self::TYPE_ADMINISTRATIF => 'Administratif',
        self::TYPE_FERIE => 'Férié',
        self::TYPE_CULTUREL => 'Culturel',
        self::TYPE_VACANCES => 'Vacances',
    ];

    /**
     * Les constantes pour les destinataires
     */
    const CONCERNE_TOUS = 'tous';
    const CONCERNE_ELEVES = 'eleves';
    const CONCERNE_ENSEIGNANTS = 'enseignants';
    const CONCERNE_PARENTS = 'parents';
    const CONCERNE_ADMINISTRATIFS = 'administratifs';

    const CONCERNE_QUI = [
        self::CONCERNE_TOUS => 'Tous',
        self::CONCERNE_ELEVES => 'Élèves',
        self::CONCERNE_ENSEIGNANTS => 'Enseignants',
        self::CONCERNE_PARENTS => 'Parents',
        self::CONCERNE_ADMINISTRATIFS => 'Administratifs',
    ];

    /**
     * Obtenir l'établissement de l'événement
     */
    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type_evenement', $type);
    }

    /**
     * Scope pour filtrer par destinataire
     */
    public function scopeConcernes($query, $concerne)
    {
        return $query->where('concerne_qui', $concerne);
    }

    /**
     * Scope pour les événements à venir
     */
    public function scopeAVenir($query)
    {
        return $query->where('date_debut', '>=', now());
    }

    /**
     * Scope pour les événements en cours
     */
    public function scopeEnCours($query)
    {
        return $query->where('date_debut', '<=', now())
                     ->where('date_fin', '>=', now());
    }

    /**
     * Scope pour les événements passés
     */
    public function scopePasses($query)
    {
        return $query->where('date_fin', '<', now());
    }

    /**
     * Scope pour les événements obligatoires
     */
    public function scopeObligatoire($query)
    {
        return $query->where('est_obligatoire', true);
    }

    /**
     * Vérifier si l'événement est en cours
     */
    public function getEstEnCoursAttribute(): bool
    {
        $now = now();
        return $now >= $this->date_debut && $now <= $this->date_fin;
    }

    /**
     * Vérifier si l'événement est à venir
     */
    public function getEstAVenirAttribute(): bool
    {
        return now() < $this->date_debut;
    }

    /**
     * Vérifier si l'événement est passé
     */
    public function getEstPasseAttribute(): bool
    {
        return now() > $this->date_fin;
    }

    /**
     * Obtenir le libellé du type
     */
    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES_EVENEMENT[$this->type_evenement] ?? $this->type_evenement;
    }

    /**
     * Obtenir le libellé du destinataire
     */
    public function getConcerneLibelleAttribute(): string
    {
        return self::CONCERNE_QUI[$this->concerne_qui] ?? $this->concerne_qui;
    }

    /**
     * Obtenir la couleur associée au type
     */
    public function getTypeColorAttribute(): string
    {
        return match($this->type_evenement) {
            self::TYPE_PEDAGOGIQUE => 'primary',
            self::TYPE_EVALUATION => 'warning',
            self::TYPE_ADMINISTRATIF => 'secondary',
            self::TYPE_FERIE => 'danger',
            self::TYPE_CULTUREL => 'info',
            self::TYPE_VACANCES => 'success',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône associée au type
     */
    public function getTypeIconAttribute(): string
    {
        return match($this->type_evenement) {
            self::TYPE_PEDAGOGIQUE => 'feather-book',
            self::TYPE_EVALUATION => 'feather-check-square',
            self::TYPE_ADMINISTRATIF => 'feather-users',
            self::TYPE_FERIE => 'feather-calendar',
            self::TYPE_CULTUREL => 'feather-music',
            self::TYPE_VACANCES => 'feather-sun',
            default => 'feather-calendar',
        };
    }

    /**
     * Obtenir la durée en jours
     */
    public function getDureeJoursAttribute(): int
    {
        return $this->date_debut->diffInDays($this->date_fin) + 1;
    }

    /**
     * Obtenir l'avancement en pourcentage
     */
    public function getAvancementAttribute(): ?int
    {
        if ($this->estPasse) {
            return 100;
        }
        
        if ($this->estAVenir) {
            return 0;
        }
        
        $total = $this->date_debut->diffInSeconds($this->date_fin);
        $ecoule = $this->date_debut->diffInSeconds(now());
        
        return $total > 0 ? round(($ecoule / $total) * 100) : 0;
    }

    /**
     * Obtenir les jours restants
     */
    public function getJoursRestantsAttribute(): ?int
    {
        if ($this->estPasse) {
            return 0;
        }
        
        return now()->diffInDays($this->date_fin, false);
    }

    /**
     * Formater la date de début
     */
    public function getDateDebutFormateeAttribute(): string
    {
        return $this->date_debut ? $this->date_debut->format('d/m/Y H:i') : '-';
    }

    /**
     * Formater la date de fin
     */
    public function getDateFinFormateeAttribute(): string
    {
        return $this->date_fin ? $this->date_fin->format('d/m/Y H:i') : '-';
    }

    /**
     * Formater la date de début (courte)
     */
    public function getDateDebutCourteAttribute(): string
    {
        return $this->date_debut ? $this->date_debut->format('d/m/Y') : '-';
    }

    /**
     * Formater la date de fin (courte)
     */
    public function getDateFinCourteAttribute(): string
    {
        return $this->date_fin ? $this->date_fin->format('d/m/Y') : '-';
    }

    /**
     * Formater l'heure de début
     */
    public function getHeureDebutAttribute(): string
    {
        return $this->date_debut ? $this->date_debut->format('H:i') : '-';
    }

    /**
     * Formater l'heure de fin
     */
    public function getHeureFinAttribute(): string
    {
        return $this->date_fin ? $this->date_fin->format('H:i') : '-';
    }

    /**
     * Vérifier si l'événement est sur plusieurs jours
     */
    public function getEstMultiJoursAttribute(): bool
    {
        return $this->date_debut->format('Y-m-d') !== $this->date_fin->format('Y-m-d');
    }
}