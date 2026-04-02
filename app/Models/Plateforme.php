<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Plateforme
 */
class Plateforme extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'plateforme';

    protected $fillable = [
        'nom',
        'sigle',
        'description',
        'slogan', // ✅ AJOUTÉ
        'logo_url',
        'banner_url', // ✅ AJOUTÉ
        'favicon_url', // ✅ AJOUTÉ
        'email_contact',
        'email_support', // ✅ AJOUTÉ
        'telephone',
        'telephone_whatsapp', // ✅ AJOUTÉ
        'adresse',
        'ville', // ✅ AJOUTÉ
        'pays', // ✅ AJOUTÉ
        'facebook_url', // ✅ AJOUTÉ
        'twitter_url', // ✅ AJOUTÉ
        'linkedin_url', // ✅ AJOUTÉ
        'whatsapp_url', // ✅ AJOUTÉ
        'site_web',
        'numero_rc', // ✅ AJOUTÉ
        'numero_id_national', // ✅ AJOUTÉ
        'annee_creation', // ✅ AJOUTÉ
        'nb_ecoles_public', // ✅ AJOUTÉ (le fameux champ !)
        'nb_eleves_public', // ✅ AJOUTÉ (le fameux champ !)
    ];

    protected $casts = [
        'nb_ecoles_public' => 'integer',
        'nb_eleves_public' => 'integer',
        'annee_creation' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function personnes()
    {
        return $this->hasMany(Personne::class, 'plateforme_id');
    }

    public function utilisateurs()
    {
        return $this->hasManyThrough(
            Utilisateur::class, 
            Personne::class, 
            'plateforme_id',
            'personne_id',
            'id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getLogoUrlAttribute($value)
    {
        if ($value && \Illuminate\Support\Facades\Storage::disk('public')->exists($value)) {
            return \Illuminate\Support\Facades\Storage::url($value);
        }
        return $value;
    }

    public function getBannerUrlAttribute($value)
    {
        if ($value && \Illuminate\Support\Facades\Storage::disk('public')->exists($value)) {
            return \Illuminate\Support\Facades\Storage::url($value);
        }
        return $value;
    }

    public function getFaviconUrlAttribute($value)
    {
        if ($value && \Illuminate\Support\Facades\Storage::disk('public')->exists($value)) {
            return \Illuminate\Support\Facades\Storage::url($value);
        }
        return $value;
    }

    public function getTotalEtablissementsAttribute(): int
    {
        return Etablissement::count();
    }

    public function getTotalElevesAttribute(): int
    {
        return Eleve::count();
    }

    public function getTotalEnseignantsAttribute(): int
    {
        return Enseignant::count();
    }

    public function getTotalParentsAttribute(): int
    {
        return Parents::count();
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('id', 1);
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES
    |--------------------------------------------------------------------------
    */

    public static function getInfos(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            ['nom' => 'SchoolApp RDC']
        );
    }

    public function estSuperAdmin(Utilisateur $utilisateur): bool
    {
        return $utilisateur->estSuperAdmin() && 
               $utilisateur->personne && 
               $utilisateur->personne->plateforme_id === $this->id;
    }
}