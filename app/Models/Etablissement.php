<?php

namespace App\Models;

use App\Models\Direction;
use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Etablissement extends Model
{
	 use ScopeByEtablissement;

    use HasFactory, SoftDeletes;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'etablissements';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'sigle',
        'type',
        'adresse',
        'commune',
        'quartier',
        'telephone',
        'email',
        'directeur_id',
        'date_creation_etablissement',
        'numero_agrement',
        'devise_base_id',
        'logo_url',
        'active',
        'batch_id',
        'created_at',
        'updated_at'
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'active' => 'boolean',
        'date_creation_etablissement' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Les constantes pour les types d'établissements
     */
    const TYPE_ETATIQUE = 'etatique';
    const TYPE_CONVENTIONNE = 'conventionne';
    const TYPE_PRIVE = 'prive';
    const TYPE_CONFESSIONNEL = 'confessionnel';

    const TYPES = [
        self::TYPE_ETATIQUE => 'Étatique',
        self::TYPE_CONVENTIONNE => 'Conventionné',
        self::TYPE_PRIVE => 'Privé',
        self::TYPE_CONFESSIONNEL => 'Confessionnel',
    ];

    /**
     * Obtenir le libellé du type
     */
    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    /**
     * Obtenir la couleur associée au type
     */
    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            self::TYPE_ETATIQUE => 'primary',
            self::TYPE_CONVENTIONNE => 'info',
            self::TYPE_PRIVE => 'warning',
            self::TYPE_CONFESSIONNEL => 'success',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône associée au type
     */
    public function getTypeIconAttribute(): string
    {
        return match($this->type) {
            self::TYPE_ETATIQUE => 'feather-home',
            self::TYPE_CONVENTIONNE => 'feather-home',
            self::TYPE_PRIVE => 'feather-home',
            self::TYPE_CONFESSIONNEL => 'feather-home',
            default => 'feather-home',
        };
    }

    /**
     * Relation avec la devise de base
     */
    public function devise()
    {
        return $this->belongsTo(Devise::class, 'devise_base_id');
    }

    /**
     * Alias pour la compatibilité avec le code existant
     */
    public function devise_base()
    {
        return $this->belongsTo(Devise::class, 'devise_base_id');
    }

        /**
     * Relation avec la devise de base
     */
    public function deviseBase()
    {
        return $this->belongsTo(Devise::class, 'devise_base_id');
    }

    /**
     * Relation avec le directeur (personne)
     */
    public function directeur()
    {
        return $this->belongsTo(Personne::class, 'directeur_id');
    }

    /**
     * Relation avec les années scolaires
     */
    public function anneesScolaires()
    {
        return $this->hasMany(AnneesScolaire::class, 'etablissement_id');
    }

    /**
     * Relation avec les classes
     */
    public function classes()
    {
        return $this->hasMany(Classe::class, 'etablissement_id');
    }

    /**
     * Relation avec les élèves
     */
    public function eleves()
    {
        return $this->hasMany(Eleve::class, 'etablissement_id');
    }

    /**
     * Relation avec les enseignants
     */
    public function enseignants()
    {
        return $this->hasMany(Enseignant::class, 'etablissement_id');
    }

    /**
     * Relation avec les inscriptions
     */
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'etablissement_id');
    }

    /**
     * Relation avec les parents
     */
    public function parents()
    {
        return $this->hasMany(Parents::class, 'etablissement_id');
    }

    /**
     * Relation avec les frais scolaires
     */
    public function fraisScolaires()
    {
        return $this->hasMany(FrScolaire::class, 'etablissement_id');
    }

    /**
     * Relation avec les paiements
     */
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'etablissement_id');
    }

    /**
     * Relation avec les utilisateurs
     */
    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class, 'etablissement_id');
    }

    /**
     * Relation avec les rôles
     */
    public function roles()
    {
        return $this->hasMany(Role::class, 'etablissement_id');
    }

    /**
     * Relation avec les directions
     */
    public function directions()
    {
        return $this->hasMany(Direction::class, 'etablissement_id');
    }

    /**
     * Relation avec les messages direction
     */
    public function messagesDirection()
    {
        return $this->hasMany(MessageDirection::class, 'etablissement_id');
    }

    /**
     * Relation avec les événements
     */
    public function evenements()
    {
        return $this->hasMany(Evenement::class, 'etablissement_id');
    }

    /**
     * Scope pour les établissements actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope pour les établissements inactifs
     */
    public function scopeInactifs($query)
    {
        return $query->where('active', false);
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour filtrer par commune
     */
    public function scopeInCommune($query, $commune)
    {
        return $query->where('commune', $commune);
    }

    /**
     * Vérifier si l'établissement est actif
     */
    public function estActif(): bool
    {
        return $this->active;
    }

    /**
     * Obtenir le nombre total d'élèves
     */
    public function getTotalElevesAttribute(): int
    {
        return $this->eleves()->count();
    }

    /**
     * Obtenir le nombre total d'enseignants
     */
    public function getTotalEnseignantsAttribute(): int
    {
        return $this->enseignants()->count();
    }

    /**
     * Obtenir le nombre total de classes
     */
    public function getTotalClassesAttribute(): int
    {
        return $this->classes()->count();
    }

    /**
     * Obtenir l'adresse complète
     */
    public function getAdresseCompleteAttribute(): string
    {
        $parts = [];
        if ($this->adresse) $parts[] = $this->adresse;
        if ($this->quartier) $parts[] = $this->quartier;
        if ($this->commune) $parts[] = $this->commune;
        
        return !empty($parts) ? implode(', ', $parts) : 'Adresse non renseignée';
    }

   // Dans app/Models/Etablissement.php

/**
 * Accesseur pour logo_url
 */
public function getLogoUrlAttribute($value)
{
    if (!$value) return null;
    
    // Si c'est déjà une URL complète, extraire le chemin relatif
    if (str_contains($value, 'http://') || str_contains($value, 'https://')) {
        // Extraire tout ce qui est après '/storage/'
        $pattern = '/.*\/storage\/(.+)$/';
        if (preg_match($pattern, $value, $matches)) {
            $value = $matches[1];
        }
    }
    
    // Nettoyer les doubles slashs
    $value = preg_replace('#/+#', '/', $value);
    
    return $value;
}

/**
 * Accesseur pour l'URL complète du logo
 */
public function getLogoFullUrlAttribute()
{
    if (!$this->logo_url) return null;
    return Storage::url($this->logo_url);
}
   /**
     * Relation avec les factures
     */
    public function factures()
    {
        return $this->hasMany(Facture::class, 'etablissement_id');
    }

    /**
     * Relation avec la souscription
     */
    public function souscription()
    {
        return $this->hasOne(Souscription::class, 'etablissement_id');
    }
    /**
 * Relation avec les personnes (élèves, enseignants, administratifs)
 */
public function personnes()
{
    return $this->hasMany(Personne::class, 'etablissement_id');
}
}