<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inscription extends Model
{
     use ScopeByEtablissement;
    use HasFactory, SoftDeletes;

    protected $table = 'inscriptions';

    protected $fillable = [
        'nom_complet_eleve',
        'lieu_naissance_eleve',
        'date_naissance_eleve',
        'sexe_eleve',
        'nationalite_eleve',
        'adresse_eleve',
        'telephone_urgence',
        'classe_sollicitee_id',
        'ecole_provenance',
        'classe_provenance',
        'pourcentage_provenance',
        'photo_path_eleve',
        'informations_sante',
        'informations_alimentation',
        'langue_parlee',
        'religion',
        'transport',
        'contact_provenance',
        'informations_specifiques',
        'nom_complet_parent',
        'telephone_parent',
        'email_parent',
        'lien_legal',
        'profession_parent',
        'parent_sexe',
        'parent_adresse',
        'parent_photo',
        'statut_inscription',
        'raison_statut',
        'date_changement_statut',
        'note_test',
        'resultat_test',
        'date_test',
        'heure_test',
        'batch_id',
        'annee_scolaire_id',
        'etablissement_id',
        'processed_by'
    ];

    protected $casts = [
        'date_naissance_eleve' => 'date',
        'date_changement_statut' => 'datetime',
        'date_test' => 'date',
        'heure_test' => 'datetime:H:i',
    ];

    /**
     * Relation avec l'année scolaire
     */
    public function annee_scolaire()
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    /**
     * Alias pour annee_scolaire (pour compatibilité)
     */
    public function annees_scolaire()
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    /**
     * Relation avec l'établissement
     */
    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }

    /**
     * Relation avec la classe sollicitée
     */
    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_sollicitee_id');
    }

    /**
     * Alias pour classe (pour compatibilité)
     */
    public function class()
    {
        return $this->belongsTo(Classe::class, 'classe_sollicitee_id');
    }

    /**
     * Relation avec l'élève
     * Une inscription peut avoir un élève associé
     */
    public function eleve()
    {
        return $this->hasOne(Eleve::class, 'inscription_id');
    }

    /**
     * Relation avec le parent
     * Une inscription peut avoir un parent associé
     */
    public function parent()
    {
        return $this->hasOne(Parents::class, 'inscription_id');
    }

    /**
     * Accesseur pour l'URL de la photo
     */
    public function getPhotoUrlAttribute()
    {
        return $this->photo_path_eleve 
            ? asset('storage/' . $this->photo_path_eleve) 
            : null;
    }

    /**
     * Scope pour filtrer par statut
     */
    public function scopeStatut($query, $statut)
    {
        return $query->where('statut_inscription', $statut);
    }

    /**
     * Scope pour les inscriptions en attente
     */
    public function scopeEnAttente($query)
    {
        return $query->whereIn('statut_inscription', ['nouvelle', 'en_traitement']);
    }

    /**
     * Scope pour les inscriptions validées
     */
    public function scopeValidees($query)
    {
        return $query->where('statut_inscription', 'inscription_validee');
    }

    /**
     * Scope pour les inscriptions avec test programmé
     */
    public function scopeTestProgramme($query)
    {
        return $query->where('statut_inscription', 'test_programme');
    }

    /**
     * Vérifie si l'inscription a un élève associé
     */
    public function hasEleve()
    {
        return $this->eleve()->exists();
    }

    /**
     * Vérifie si l'inscription a un parent associé
     */
    public function hasParent()
    {
        return $this->parent()->exists();
    }

    /**
     * Récupère le nom complet du demandeur (parent)
     */
    public function getDemandeurNomCompletAttribute()
    {
        return $this->nom_complet_parent;
    }

    /**
     * Récupère le téléphone du demandeur
     */
    public function getDemandeurTelephoneAttribute()
    {
        return $this->telephone_parent;
    }

    /**
     * Récupère l'email du demandeur
     */
    public function getDemandeurEmailAttribute()
    {
        return $this->email_parent;
    }

    /**
     * Récupère le lien légal du demandeur
     */
    public function getDemandeurLienLegalAttribute()
    {
        return $this->lien_legal;
    }

    /**
     * Récupère la profession du demandeur
     */
    public function getDemandeurProfessionAttribute()
    {
        return $this->profession_parent;
    }
}