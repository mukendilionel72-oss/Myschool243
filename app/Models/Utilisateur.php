<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class Utilisateur extends Authenticatable
{
    use Notifiable, SoftDeletes, HasRoles;

    protected $table = 'utilisateurs';
    
    protected $primaryKey = 'id';
    
    public $timestamps = true;

    protected $casts = [
        'id' => 'int',
        'personne_id' => 'int',
        'parent_id' => 'int',
        'eleve_id' => 'int',
        'enseignant_id' => 'int',
        'role_id' => 'int',
        'actif' => 'boolean',
        'date_creation' => 'datetime',
        'derniere_connexion' => 'datetime',
        'last_login_at' => 'datetime',
        'expiry_reset_password' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $hidden = [
        'password_hash',
        'api_token',
        'remember_token',
        'token_reset_password',
        'expiry_reset_password'
    ];

    protected $fillable = [
        'personne_id',
        'parent_id',
        'eleve_id',
        'enseignant_id',
        'username',
        'photo_utilisateur',
        'password_hash',
        'api_token',
        'remember_token',
        'last_login_at',
        'last_login_device',
        'email',
        'telephone',
        'role_id',
        'actif',
        'date_creation',
        'derniere_connexion',
        'token_reset_password',
        'expiry_reset_password'
    ];

    protected $dates = [
        'last_login_at',
        'date_creation',
        'derniere_connexion',
        'expiry_reset_password',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $appends = [
        'photo_url',
        'initiales',
        'type',
        'full_name'
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getAuthIdentifierName()
    {
        return 'id';
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function eleve()
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class, 'enseignant_id');
    }

    public function parent()
    {
        return $this->belongsTo(Parents::class, 'parent_id');
    }

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'personne_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    public function routeNotificationForDatabase()
    {
        return $this->notifications();
    }

    public function notifications()
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable')
                    ->orderBy('created_at', 'desc');
    }

    public function unreadNotifications()
    {
        return $this->notifications()->whereNull('read_at');
    }

    public function markAllNotificationsAsRead()
    {
        return $this->unreadNotifications()->update(['read_at' => now()]);
    }

    public function getUnreadNotificationsCountAttribute()
    {
        return $this->unreadNotifications()->count();
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeWithUnreadNotifications($query)
    {
        return $query->whereHas('notifications', function($q) {
            $q->whereNull('read_at');
        });
    }

    public function scopeActifs($query)
    {
        return $query->where('actif', true);
    }

    public function scopeOfType($query, $type)
    {
        switch ($type) {
            case 'eleve':
                return $query->whereNotNull('eleve_id');
            case 'enseignant':
                return $query->whereNotNull('enseignant_id');
            case 'parent':
                return $query->whereNotNull('parent_id');
            case 'personnel':
                return $query->whereNotNull('personne_id');
            default:
                return $query;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getPhotoUrlAttribute()
    {
        if ($this->photo_utilisateur && Storage::disk('public')->exists($this->photo_utilisateur)) {
            return Storage::url($this->photo_utilisateur);
        }
        
        if ($this->isEleve() && $this->eleve && $this->eleve->personne && $this->eleve->personne->photo_url) {
            return Storage::url($this->eleve->personne->photo_url);
        }
        
        if ($this->isEnseignant() && $this->enseignant && $this->enseignant->photo_url) {
            return Storage::url($this->enseignant->photo_url);
        }
        
        if ($this->isParent() && $this->parent && $this->parent->personne && $this->parent->personne->photo_url) {
            return Storage::url($this->parent->personne->photo_url);
        }
        
        if ($this->isPersonnel() && $this->personne && $this->personne->photo_url) {
            return Storage::url($this->personne->photo_url);
        }
        
        return null;
    }

    public function getInitialesAttribute()
    {
        $name = $this->full_name ?? $this->username ?? 'Utilisateur';
        $words = explode(' ', $name);
        $initials = '';
        foreach ($words as $w) {
            if (!empty($w)) {
                $initials .= strtoupper(substr($w, 0, 1));
            }
        }
        return substr($initials, 0, 2) ?: 'U';
    }

    public function getTypeAttribute()
    {
        if ($this->isEleve()) return 'eleve';
        if ($this->isEnseignant()) return 'enseignant';
        if ($this->isParent()) return 'parent';
        if ($this->isPersonnel()) return 'personnel';
        return 'utilisateur';
    }

    public function getFullNameAttribute()
    {
        if ($this->isEleve() && $this->eleve && $this->eleve->personne) {
            return $this->eleve->personne->nom_complet;
        }
        
        if ($this->isEnseignant() && $this->enseignant) {
            return $this->enseignant->nom_complet;
        }
        
        if ($this->isParent() && $this->parent && $this->parent->personne) {
            return $this->parent->personne->nom_complet;
        }
        
        if ($this->isPersonnel() && $this->personne) {
            return $this->personne->nom_complet;
        }
        
        return $this->username;
    }

    public function getEntityAttribute()
    {
        if ($this->isEleve()) return $this->eleve;
        if ($this->isEnseignant()) return $this->enseignant;
        if ($this->isParent()) return $this->parent;
        if ($this->isPersonnel()) return $this->personne;
        return null;
    }

    public function getDisplayNameAttribute()
    {
        return $this->full_name;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS - MÉTHODES DE VÉRIFICATION DE RÔLE
    |--------------------------------------------------------------------------
    */

    public function hasRole($roleCode): bool
    {
        return $this->role && $this->role->code_role === $roleCode;
    }

    public function hasAnyRole(array $roleCodes): bool
    {
        return $this->role && in_array($this->role->code_role, $roleCodes);
    }

    public function isActive(): bool
    {
        return $this->actif == true;
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES DE VÉRIFICATION DE TYPE D'UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function isEleve(): bool
    {
        return !is_null($this->eleve_id) && $this->eleve()->exists();
    }

    public function isEnseignant(): bool
    {
        return !is_null($this->enseignant_id) && $this->enseignant()->exists();
    }

    public function isParent(): bool
    {
        return !is_null($this->parent_id) && $this->parent()->exists();
    }

    public function isPersonnel(): bool
    {
        return !is_null($this->personne_id) && $this->personne()->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES DE VÉRIFICATION DE RÔLES SPÉCIFIQUES
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isDirecteur(): bool
    {
        return $this->hasRole('directeur');
    }

    public function isDirection(): bool
    {
        return $this->hasRole('direction');
    }

    public function isSecretaire(): bool
    {
        return $this->hasRole('secretaire');
    }

    public function isComptable(): bool
    {
        return $this->hasRole('comptable');
    }

    public function isCenseur(): bool
    {
        return $this->hasRole('censeur');
    }

    public function isPrefet(): bool
    {
        return $this->hasRole('prefet');
    }

    public function isBibliothecaire(): bool
    {
        return $this->hasRole('bibliothecaire');
    }

    /*
    |--------------------------------------------------------------------------
    | AUTRES MÉTHODES UTILES
    |--------------------------------------------------------------------------
    */

    public function updateLastLogin($device = null): void
    {
        $this->update([
            'last_login_at' => now(),
            'last_login_device' => $device,
            'derniere_connexion' => now()
        ]);
    }

    public function getProfileRouteAttribute(): string
    {
        if ($this->isEleve()) {
            return route('dashboard.eleve.profil');
        }
        if ($this->isEnseignant()) {
            return route('dashboard.enseignant.profil');
        }
        if ($this->isParent()) {
            return route('dashboard.parent.profil');
        }
        return route('dashboard.profil.edit');
    }

    public function getAvatarClassAttribute(): string
    {
        switch ($this->type) {
            case 'eleve':
                return 'bg-info';
            case 'enseignant':
                return 'bg-success';
            case 'parent':
                return 'bg-warning';
            case 'personnel':
                return 'bg-primary';
            default:
                return 'bg-secondary';
        }
    }
    
    /*
    |--------------------------------------------------------------------------
    | MÉTHODES D'ISOLATION MULTI-ÉTABLISSEMENTS (AJOUTÉES)
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie si l'utilisateur est un SUPER ADMIN
     * 
     * @return bool
     */
    public function estSuperAdmin(): bool
    {
        return $this->role && $this->role->code_role === 'SUPER_ADMIN';
    }

    /**
     * Récupère l'ID de l'établissement de l'utilisateur
     * Pour SUPER ADMIN, retourne null (accès à tous les établissements)
     * 
     * @return int|null
     */
    public function getEtablissementIdAttribute()
    {
        // ✅ SUPER ADMIN n'a pas d'établissement
        if ($this->estSuperAdmin()) {
            return null;
        }
        
        // ✅ Via personne (pour la plupart des utilisateurs)
        if ($this->personne && $this->personne->etablissement_id) {
            return $this->personne->etablissement_id;
        }
        
        // ✅ Via enseignant (si l'utilisateur est un enseignant)
        if ($this->isEnseignant() && $this->enseignant && $this->enseignant->etablissement_id) {
            return $this->enseignant->etablissement_id;
        }
        
        // ✅ Via élève (si l'utilisateur est un élève)
        if ($this->isEleve() && $this->eleve && $this->eleve->inscription && $this->eleve->inscription->etablissement_id) {
            return $this->eleve->inscription->etablissement_id;
        }
        
        // ✅ Via parent (si l'utilisateur est un parent)
        if ($this->isParent() && $this->parent && $this->parent->inscription && $this->parent->inscription->etablissement_id) {
            return $this->parent->inscription->etablissement_id;
        }
        
        // ✅ Si rien trouvé, retourner null
        return null;
    }

    /**
     * Vérifie si l'utilisateur appartient à un établissement spécifique
     * 
     * @param int $etablissementId
     * @return bool
     */
    public function appartientAEtablissement(int $etablissementId): bool
    {
        // ✅ SUPER ADMIN a accès à tous les établissements
        if ($this->estSuperAdmin()) {
            return true;
        }
        
        // ✅ Vérifier l'appartenance
        return $this->getEtablissementIdAttribute() === $etablissementId;
    }
 /**
 * Scope pour filtrer les utilisateurs par établissement
 */
public function scopeDeLEtablissement($query)
{
    $user = Auth::user();
    
    if (!$user || ($user->role && $user->role->code_role === 'SUPER_ADMIN')) {
        return $query;
    }
    
    $etablissementId = optional($user->personne)->etablissement_id;
    
    if ($etablissementId) {
        return $query->whereHas('personne', function($q) use ($etablissementId) {
            $q->where('etablissement_id', $etablissementId);
        });
    }
    
    return $query;
}
/**
 * Relation avec la direction (un utilisateur peut être responsable d'une direction)
 */
public function direction()
{
    return $this->hasOne(Direction::class, 'responsable_id', 'id')
        ->where('responsable_type', 'utilisateur');
}
}