<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends SpatieRole
{
    use SoftDeletes;  // ← AJOUTER CETTE LIGNE

    protected $table = 'roles';

    protected $casts = [
        'niveau_hierarchique' => 'int',
        'etablissement_id' => 'int',
        'actif' => 'bool'
    ];

    protected $fillable = [
        'code_role',
        'name',                
        'nom_role',
        'description',
        'niveau_hierarchique',
        'etablissement_id',
        'actif',
        'guard_name'
    ];

    protected $dates = ['deleted_at'];  // ← AJOUTER POUR CARBON

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }

    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class);
    }

    public function scopeByEtablissement($query, $etablissementId = null)
    {
        if ($etablissementId) {
            return $query->where(function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId)
                  ->orWhereNull('etablissement_id');
            });
        }
        return $query;
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function estSuperAdmin(): bool
    {
        return $this->code_role === 'SUPER_ADMIN';
    }

    public function estGlobal(): bool
    {
        return is_null($this->etablissement_id);
    }

    public function aPermission(string $permissionName): bool
    {
        return $this->hasPermissionTo($permissionName);
    }

    public function aToutesPermissions(array $permissionNames): bool
    {
        foreach ($permissionNames as $permission) {
            if (!$this->hasPermissionTo($permission)) {
                return false;
            }
        }
        return true;
    }
    
    protected static function booted()
    {
        static::creating(function ($role) {
            if (empty($role->name) && !empty($role->nom_role)) {
                $role->name = $role->nom_role;
            }
        });
        
        static::updating(function ($role) {
            if ($role->isDirty('nom_role') && empty($role->name)) {
                $role->name = $role->nom_role;
            }
        });
    }
}