<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Direction
 * 
 * @property int $id
 * @property int $etablissement_id
 * @property string $nom_direction
 * @property string $code_direction
 * @property string $type
 * @property int|null $responsable_id
 * @property string|null $responsable_type
 * @property string|null $telephone
 * @property string|null $email
 * @property string|null $localisation
 * @property string|null $description
 * @property string|null $couleur_code
 * @property bool $active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property Etablissement $etablissement
 * @property Enseignant|Utilisateur|null $responsable
 * @property \Illuminate\Database\Eloquent\Collection|MessageDirection[] $messagesRecus
 * @property \Illuminate\Database\Eloquent\Collection|MessageDirection[] $messagesEnvoyes
 *
 * @package App\Models
 */
class Direction extends Model
{
    use ScopeByEtablissement;
    use SoftDeletes;

    protected $table = 'directions';
    
    protected $primaryKey = 'id';
    
    public $timestamps = true;

    /**
     * Les types de directions disponibles
     */
    const TYPES = [
        'pedagogique' => 'Pédagogique',
        'administrative' => 'Administrative',
        'financiere' => 'Financière',
        'discipline' => 'Discipline',
        'scolarite' => 'Scolarité',
        'cantine' => 'Cantine',
        'sante' => 'Santé',
        'communication' => 'Communication'
    ];

    /**
     * Les couleurs par défaut selon le type
     */
    const COULEURS_PAR_DEFAUT = [
        'pedagogique' => '#3498db',
        'administrative' => '#2ecc71',
        'financiere' => '#f39c12',
        'discipline' => '#e74c3c',
        'scolarite' => '#9b59b6',
        'cantine' => '#1abc9c',
        'sante' => '#e67e22',
        'communication' => '#3498db'
    ];

    protected $casts = [
        'id' => 'int',
        'etablissement_id' => 'int',
        'responsable_id' => 'int',
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $fillable = [
        'etablissement_id',
        'nom_direction',
        'code_direction',
        'type',
        'responsable_id',
        'responsable_type',
        'telephone',
        'email',
        'localisation',
        'description',
        'couleur_code',
        'active'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $attributes = [
        'couleur_code' => '#3498db',
        'active' => true
    ];

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        // Générer un code unique si non fourni
        static::creating(function ($direction) {
            if (empty($direction->code_direction)) {
                $prefix = strtoupper(substr($direction->type, 0, 3));
                $count = Direction::where('etablissement_id', $direction->etablissement_id)
                    ->where('type', $direction->type)
                    ->count();
                $direction->code_direction = $prefix . '-' . str_pad($count + 1, 3, '0', STR_PAD_LEFT);
            }
            
            // Définir une couleur par défaut selon le type
            if (empty($direction->couleur_code)) {
                $direction->couleur_code = self::COULEURS_PAR_DEFAUT[$direction->type] ?? '#3498db';
            }
        });
    }

    // ============================================================
    // RELATIONS
    // ============================================================

    /**
     * Établissement auquel appartient la direction
     */
    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    /**
     * Responsable de la direction (polymorphe)
     */
    public function responsable()
    {
        return $this->morphTo('responsable', 'responsable_type', 'responsable_id');
    }

    /**
     * Messages reçus par cette direction
     */
    public function messagesRecus()
    {
        return $this->hasMany(MessageDirection::class, 'direction_id');
    }

    /**
     * Messages envoyés par cette direction (via utilisateurs)
     */
    public function messagesEnvoyes()
    {
        return $this->morphMany(MessageDirection::class, 'expediteur', 'expediteur_type', 'expediteur_id');
    }

    /**
     * Utilisateurs associés à cette direction
     */
    public function utilisateurs()
    {
        return $this->belongsToMany(Utilisateur::class, 'direction_utilisateur', 'direction_id', 'utilisateur_id');
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Obtenir le libellé du type
     */
    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    /**
     * Obtenir la couleur du badge pour le type
     */
    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'pedagogique' => 'primary',
            'administrative' => 'success',
            'financiere' => 'warning',
            'discipline' => 'danger',
            'scolarite' => 'info',
            'cantine' => 'secondary',
            'sante' => 'dark',
            'communication' => 'primary',
            default => 'secondary'
        };
    }

/**
 * Obtenir le nom du responsable
 */
public function getNomResponsableAttribute(): ?string
{
    if (!$this->responsable) {
        return null;
    }

    if ($this->responsable_type === 'enseignant') {
        return $this->responsable->nom_complet ?? $this->responsable->matricule ?? 'Enseignant';
    }

    if ($this->responsable_type === 'utilisateur') {
        // Charger la relation personne si elle n'est pas déjà chargée
        if (!$this->responsable->relationLoaded('personne')) {
            $this->responsable->load('personne');
        }
        
        if ($this->responsable->personne && $this->responsable->personne->nom_complet) {
            return $this->responsable->personne->nom_complet;
        }
        
        return $this->responsable->username ?? 'Utilisateur';
    }

    return null;
}

    /**
     * Obtenir les informations de contact formatées
     */
    public function getContactInfoAttribute(): array
    {
        $contacts = [];
        
        if ($this->telephone) {
            $contacts[] = [
                'type' => 'telephone',
                'valeur' => $this->telephone,
                'icone' => 'feather-phone'
            ];
        }
        
        if ($this->email) {
            $contacts[] = [
                'type' => 'email',
                'valeur' => $this->email,
                'icone' => 'feather-mail'
            ];
        }
        
        if ($this->localisation) {
            $contacts[] = [
                'type' => 'localisation',
                'valeur' => $this->localisation,
                'icone' => 'feather-map-pin'
            ];
        }
        
        return $contacts;
    }

    /**
     * Vérifier si la direction a un responsable
     */
    public function hasResponsable(): bool
    {
        return !is_null($this->responsable_id);
    }

    /**
     * Obtenir le nombre de messages non lus
     */
    public function getMessagesNonLusCountAttribute(): int
    {
        return $this->messagesRecus()
            ->where('statut', 'nouveau')
            ->count();
    }

    /**
     * Obtenir le nombre total de messages
     */
    public function getMessagesCountAttribute(): int
    {
        return $this->messagesRecus()->count();
    }

    /**
     * Obtenir le dernier message reçu
     */
    public function getDernierMessageAttribute()
    {
        return $this->messagesRecus()->latest()->first();
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope pour les directions actives
     */
    public function scopeActives($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope pour les directions inactives
     */
    public function scopeInactives($query)
    {
        return $query->where('active', false);
    }

    /**
     * Scope par type
     */
    public function scopeParType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope par établissement
     */
    public function scopePourEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour les directions avec responsable
     */
    public function scopeAvecResponsable($query)
    {
        return $query->whereNotNull('responsable_id');
    }

    /**
     * Scope pour les directions sans responsable
     */
    public function scopeSansResponsable($query)
    {
        return $query->whereNull('responsable_id');
    }

    /**
     * Scope pour la recherche
     */
    public function scopeRecherche($query, $search)
    {
        if (!empty($search)) {
            return $query->where(function($q) use ($search) {
                $q->where('nom_direction', 'LIKE', "%{$search}%")
                  ->orWhere('code_direction', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('telephone', 'LIKE', "%{$search}%");
            });
        }
        return $query;
    }

    // ============================================================
    // MÉTHODES
    // ============================================================

    /**
     * Assigner un responsable à la direction
     */
    public function assignerResponsable($responsableId, $responsableType): bool
    {
        $this->responsable_id = $responsableId;
        $this->responsable_type = $responsableType;
        return $this->save();
    }

    /**
     * Retirer le responsable
     */
    public function retirerResponsable(): bool
    {
        $this->responsable_id = null;
        $this->responsable_type = null;
        return $this->save();
    }

    /**
     * Activer la direction
     */
    public function activer(): bool
    {
        $this->active = true;
        return $this->save();
    }

    /**
     * Désactiver la direction
     */
    public function desactiver(): bool
    {
        $this->active = false;
        return $this->save();
    }

    /**
     * Vérifier si la direction peut recevoir des messages
     */
    public function peutRecevoirMessages(): bool
    {
        return $this->active;
    }

    /**
     * Obtenir les statistiques des messages
     */
    public function getStatsMessages(): array
    {
        $messages = $this->messagesRecus();

        return [
            'total' => $messages->count(),
            'nouveaux' => (clone $messages)->where('statut', 'nouveau')->count(),
            'en_cours' => (clone $messages)->where('statut', 'en_cours')->count(),
            'traites' => (clone $messages)->whereIn('statut', ['traite', 'ferme'])->count(),
            'par_priorite' => [
                'urgente' => (clone $messages)->where('priorite', 'urgente')->count(),
                'haute' => (clone $messages)->where('priorite', 'haute')->count(),
                'normale' => (clone $messages)->where('priorite', 'normale')->count(),
                'basse' => (clone $messages)->where('priorite', 'basse')->count(),
            ],
            'par_expediteur' => [
                'parent' => (clone $messages)->where('expediteur_type', 'parent')->count(),
                'eleve' => (clone $messages)->where('expediteur_type', 'eleve')->count(),
                'enseignant' => (clone $messages)->where('expediteur_type', 'enseignant')->count(),
            ]
        ];
    }

    /**
     * Obtenir les messages urgents
     */
    public function getMessagesUrgents()
    {
        return $this->messagesRecus()
            ->where('priorite', 'urgente')
            ->whereIn('statut', ['nouveau', 'en_cours'])
            ->get();
    }

    /**
     * Obtenir les types de directions disponibles
     */
    public static function getTypesListe(): array
    {
        return self::TYPES;
    }

    /**
     * Créer une direction avec les valeurs par défaut
     */
    public static function creerParDefaut(array $data): self
    {
        $data['couleur_code'] = self::COULEURS_PAR_DEFAUT[$data['type']] ?? '#3498db';
        return self::create($data);
    }
}