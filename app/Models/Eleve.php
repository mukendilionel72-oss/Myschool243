<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * Class Eleve
 * 
 * @property int $id
 * @property int $inscription_id
 * @property int|null $personne_id
 * @property string $matricule
 * @property Carbon $date_entree
 * @property Carbon $date_inscription
 * @property int|null $classe_actuelle_id
 * @property Carbon|null $date_entree_classe
 * @property string|null $regime
 * @property string|null $statut
 * @property string|null $groupe_sanguin
 * @property string|null $allergies
 * @property string|null $certificatMedicalUrl
 * @property string|null $acteNaissanceUrl
 * @property string|null $dernier_bulletin_url
 * @property array|null $imageUrls
 * @property string|null $nom_urgence
 * @property string|null $tel_urgence
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property Classe|null $classe
 * @property Inscription $inscription
 * @property Personne|null $personne
 * @property Collection|Absence[] $absences
 * @property Collection|Bulletin[] $bulletins
 * @property Collection|Note[] $notes
 * @property Collection|Paiement[] $paiements
 * @property Collection|ParentEleve[] $parent_eleves
 * @property Collection|Parents[] $parents
 * @property Collection|PourcentagesGeneral[] $pourcentages_generals
 * @property Utilisateur|null $utilisateur
 *
 * @package App\Models
 */
class Eleve extends Model
{
    use ScopeByEtablissement;
    use SoftDeletes;
    
    protected $table = 'eleves';

    protected $casts = [
        'inscription_id' => 'int',
        'personne_id' => 'int',
        'date_entree' => 'datetime',
        'date_inscription' => 'datetime',
        'classe_actuelle_id' => 'int',
        'date_entree_classe' => 'datetime',
        'imageUrls' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $fillable = [
        'inscription_id',
        'personne_id',
        'matricule',
        'date_entree',
        'date_inscription',
        'classe_actuelle_id',
        'date_entree_classe',
        'regime',
        'statut',
        'groupe_sanguin',
        'allergies',
        'certificatMedicalUrl',
        'acteNaissanceUrl',
        'dernier_bulletin_url',
        'imageUrls',
        'nom_urgence',
        'tel_urgence'
    ];

    protected $dates = [
        'date_entree',
        'date_inscription',
        'date_entree_classe',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * Constantes pour les statuts et régimes
     */
    const STATUTS = [
        'actif' => 'Actif',
        'archive' => 'Archivé',
        'abandon' => 'Abandon',
        'transfere' => 'Transféré',
        'exclu' => 'Exclu',
        'diplome' => 'Diplômé',
        'redouble' => 'Redouble',
        'passe' => 'Passé'
    ];

    const REGIMES = [
        'interne' => 'Interne',
        'demi_pension' => 'Demi-pension',
        'externe' => 'Externe'
    ];

    const COULEURS_STATUT = [
        'actif' => 'success',
        'archive' => 'secondary',
        'abandon' => 'danger',
        'transfere' => 'warning',
        'exclu' => 'danger',
        'diplome' => 'primary',
        'redouble' => 'warning',
        'passe' => 'info'
    ];

    const COULEURS_REGIME = [
        'interne' => 'success',
        'demi_pension' => 'warning',
        'externe' => 'info'
    ];

    // ============ RELATIONS ============

    /**
     * Relation avec la classe actuelle
     */
    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_actuelle_id');
    }

    /**
     * Alias pour classe() - pour compatibilité
     */
    public function classe_actuelle()
    {
        return $this->belongsTo(Classe::class, 'classe_actuelle_id');
    }

    /**
     * Relation avec l'inscription
     */
    public function inscription()
    {
        return $this->belongsTo(Inscription::class);
    }

    /**
     * Relation avec la personne
     */
    public function personne()
    {
        return $this->belongsTo(Personne::class);
    }

    /**
     * Relation avec les absences
     */
    public function absences()
    {
        return $this->hasMany(Absence::class, 'eleve_id');
    }

    /**
     * Relation avec les bulletins
     */
    public function bulletins()
    {
        return $this->hasMany(Bulletin::class, 'eleve_id');
    }

    /**
     * Relation avec les notes
     */
    public function notes()
    {
        return $this->hasMany(Note::class, 'eleve_id');
    }
    /**
     * Relation avec les présences
     */
    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class, 'eleve_id');
    }
    
    /**
     * Relation avec les paiements
     */
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'eleve_id');
    }

    /**
     * Relation avec la table pivot parent_eleve
     */
    public function parent_eleves()
    {
        return $this->hasMany(ParentEleve::class, 'eleve_id');
    }

    /**
     * Relation avec les parents (many-to-many)
     */
    public function parents()
    {
        return $this->belongsToMany(
            Parents::class,
            'parent_eleve',
            'eleve_id',
            'parent_id'
        )->withPivot('lien_parental', 'responsable_legal', 'autorise_recuperer')
         ->withTimestamps();
    }

    /**
     * Relation avec les pourcentages généraux
     */
    public function pourcentages_generals()
    {
        return $this->hasMany(PourcentagesGeneral::class, 'eleve_id');
    }

    /**
     * Relation avec l'utilisateur (compte de connexion)
     * IMPORTANT: C'est cette relation qui est utilisée dans le contrôleur !
     */
    public function utilisateur()
    {
        return $this->hasOne(Utilisateur::class, 'eleve_id');
    }

    /**
     * ALIAS: user() pour compatibilité avec le code existant
     * Certains contrôleurs utilisent $eleve->user au lieu de $eleve->utilisateur
     */
    public function user()
    {
        return $this->hasOne(Utilisateur::class, 'eleve_id');
    }

    /**
     * Relation avec l'historique des classes
     */
    public function classeHistorique()
    {
        return $this->belongsTo(ClasseHistorique::class, 'classe_historique_id');
    }

    // ============ SCOPES ============

    /**
     * Scope pour les élèves actifs uniquement
     */
    public function scopeActifs(Builder $query): Builder
    {
        return $query->where('statut', 'actif');
    }

    /**
     * Scope pour les élèves non archivés
     */
    public function scopeNonArchives(Builder $query): Builder
    {
        return $query->where('statut', '!=', 'archive');
    }

    /**
     * Scope pour les élèves archivés uniquement
     */
    public function scopeArchives(Builder $query): Builder
    {
        return $query->where('statut', 'archive');
    }

    /**
 * Relation avec la classe actuelle de l'élève
 */
public function class()
{
    return $this->belongsTo(Classe::class, 'classe_actuelle_id');
}
    /**
     * Scope pour inclure les élèves archivés
     */
    public function scopeAvecArchives(Builder $query): Builder
    {
        return $query->whereIn('statut', ['actif', 'archive', 'abandon', 'transfere', 'exclu', 'diplome', 'redouble', 'passe']);
    }

    /**
     * Scope pour les élèves par statut
     */
    public function scopeParStatut(Builder $query, string $statut): Builder
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour les élèves par régime
     */
    public function scopeParRegime(Builder $query, string $regime): Builder
    {
        return $query->where('regime', $regime);
    }

    /**
     * Scope pour les élèves par classe
     */
    public function scopeParClasse(Builder $query, int $classeId): Builder
    {
        return $query->where('classe_actuelle_id', $classeId);
    }

    /**
     * Scope pour la recherche d'élèves
     */
    public function scopeRecherche(Builder $query, ?string $searchTerm): Builder
    {
        if (empty($searchTerm) || strlen($searchTerm) < 2) {
            return $query;
        }

        return $query->where(function($q) use ($searchTerm) {
            $q->where('matricule', 'LIKE', "%{$searchTerm}%")
              ->orWhereHas('inscription', function($subq) use ($searchTerm) {
                  $subq->where('nom_complet_eleve', 'LIKE', "%{$searchTerm}%");
              })
              ->orWhereHas('personne', function($subq) use ($searchTerm) {
                  $subq->where('nom_complet', 'LIKE', "%{$searchTerm}%");
              })
              ->orWhereHas('classe', function($subq) use ($searchTerm) {
                  $subq->where('nom', 'LIKE', "%{$searchTerm}%");
              })
              ->orWhere('tel_urgence', 'LIKE', "%{$searchTerm}%")
              ->orWhere('nom_urgence', 'LIKE', "%{$searchTerm}%");
        });
    }

    /**
     * Scope pour trier les élèves
     */
    public function scopeTrierPar(Builder $query, string $champ, string $direction = 'asc'): Builder
    {
        if ($champ === 'nom_eleve') {
            return $query->orderByRaw(
                '(SELECT nom_complet_eleve FROM inscriptions WHERE inscriptions.id = eleves.inscription_id) ' . $direction
            );
        }

        if ($champ === 'classe_nom') {
            return $query->orderByRaw(
                '(SELECT nom FROM classes WHERE classes.id = eleves.classe_actuelle_id) ' . $direction
            );
        }

        if (in_array($champ, ['matricule', 'regime', 'statut', 'date_inscription', 'created_at'])) {
            return $query->orderBy($champ, $direction);
        }

        return $query->orderBy('created_at', 'desc');
    }

    // ============ ATTRIBUTS PERSONNALISÉS ============

    /**
     * Récupère le nom complet de l'élève
     */
    public function getNomCompletAttribute(): string
    {
        if ($this->inscription && $this->inscription->nom_complet_eleve) {
            return $this->inscription->nom_complet_eleve;
        }

        if ($this->personne && $this->personne->nom_complet) {
            return $this->personne->nom_complet;
        }

        return 'Élève sans nom';
    }

    /**
     * Récupère la photo de l'élève
     */
    public function getPhotoAttribute(): ?string
    {
        if ($this->inscription && $this->inscription->photo_path_eleve) {
            return $this->inscription->photo_path_eleve;
        }

        if ($this->personne && $this->personne->photo_url) {
            return $this->personne->photo_url;
        }

        if ($this->imageUrls && is_array($this->imageUrls) && count($this->imageUrls) > 0) {
            return $this->imageUrls[0];
        }

        return null;
    }

    /**
     * Récupère l'URL de la photo
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->inscription && $this->inscription->photo_path_eleve) {
            return Storage::url($this->inscription->photo_path_eleve);
        }
        return null;
    }

    /**
     * Récupère l'initiale pour l'avatar
     */
    public function getInitialeAttribute(): string
    {
        $nom = $this->nom_complet;
        return strtoupper(substr($nom, 0, 1));
    }

    /**
     * Récupère le libellé du statut
     */
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? ucfirst($this->statut ?? 'actif');
    }

    /**
     * Récupère la couleur du statut
     */
    public function getStatutCouleurAttribute(): string
    {
        return self::COULEURS_STATUT[$this->statut] ?? 'secondary';
    }

    /**
     * Récupère le libellé du régime
     */
    public function getRegimeLibelleAttribute(): string
    {
        return self::REGIMES[$this->regime] ?? ucfirst($this->regime ?? 'externe');
    }

    /**
     * Récupère la couleur du régime
     */
    public function getRegimeCouleurAttribute(): string
    {
        return self::COULEURS_REGIME[$this->regime] ?? 'secondary';
    }

    /**
     * Récupère le nom de la classe formaté
     */
    public function getClasseFormateeAttribute(): string
    {
        if (!$this->classe) {
            return 'Non assigné';
        }

        $parts = [];

        if ($this->classe->nom) {
            $parts[] = $this->classe->nom;
        }

        if ($this->classe->section_lettre) {
            $parts[] = $this->classe->section_lettre;
        }

        if ($this->classe->section && $this->classe->section->nom_section) {
            $nomSection = $this->classe->section->nom_section;
            if (!str_contains(strtolower($this->classe->nom), strtolower($nomSection))) {
                $parts[] = $nomSection;
            }
        }

        $classeText = implode(' ', $parts);

        if ($this->classe->salle) {
            $classeText .= ' (Salle ' . $this->classe->salle . ')';
        }

        return $classeText ?: $this->classe->nom;
    }

    /**
     * Récupère le nombre d'absences non justifiées
     */
    public function getAbsencesNonJustifieesCountAttribute(): int
    {
        return $this->absences()
                    ->where('justifiee', false)
                    ->count();
    }

    /**
     * Vérifie si l'élève est archivé
     */
    public function getEstArchiveAttribute(): bool
    {
        return $this->statut === 'archive';
    }

    // ============ MÉTHODES ============

    /**
     * Génère un matricule unique
     */
    public static function genererMatricule(int $etablissementId, int $inscriptionId): string
    {
        return 'ELE-' . $etablissementId . '-' . date('Y') . '-' . str_pad($inscriptionId, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Vérifie si l'élève est actif
     */
    public function estActif(): bool
    {
        return $this->statut === 'actif';
    }

    /**
     * Vérifie si l'élève est archivé
     */
    public function estArchive(): bool
    {
        return $this->statut === 'archive';
    }

    /**
     * Vérifie si l'élève a des parents
     */
    public function aDesParents(): bool
    {
        return $this->parents()->exists();
    }

    /**
     * Récupère le responsable légal principal
     */
    public function getResponsableLegalPrincipal()
    {
        return $this->parents()
                    ->wherePivot('responsable_legal', true)
                    ->first();
    }

    /**
     * Récupère l'historique des paiements pour une année scolaire
     */
    public function paiementsPourAnnee(int $anneeScolaireId)
    {
        return $this->paiements()
                    ->where('annee_scolaire_id', $anneeScolaireId)
                    ->orderBy('date_paiement', 'desc')
                    ->get();
    }

    /**
     * Récupère les notes pour une période donnée
     */
    public function notesPourPeriode(int $periodeId)
    {
        return $this->notes()
                    ->where('periode_id', $periodeId)
                    ->where('statut', 'valide')
                    ->with('cours.matiere')
                    ->get();
    }

    /**
     * Récupère le rang de l'élève dans sa classe pour une période
     */
    public function getRangPourPeriode(int $periodeId): ?int
    {
        $pourcentage = $this->pourcentages_generals()
                           ->where('periode_id', $periodeId)
                           ->first();

        return $pourcentage ? $pourcentage->rang_classe : null;
    }

    /**
     * Archive l'élève (désactive sans supprimer)
     */
    public function archiver(): bool
    {
        $this->statut = 'archive';
        
        // Désactiver l'utilisateur associé
        if ($this->utilisateur) {
            $this->utilisateur->update(['actif' => false]);
        }
        
        return $this->save();
    }

    /**
     * Réactive un élève archivé
     */
    public function reactiver(): bool
    {
        $this->statut = 'actif';
        
        // Réactiver l'utilisateur associé
        if ($this->utilisateur) {
            $this->utilisateur->update(['actif' => true]);
        }
        
        return $this->save();
    }

    // ============ BOOT ============

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        // Événement lors de la création
        static::creating(function ($eleve) {
            if (empty($eleve->date_inscription)) {
                $eleve->date_inscription = now();
            }
            if (empty($eleve->date_entree)) {
                $eleve->date_entree = now();
            }
            if (empty($eleve->statut)) {
                $eleve->statut = 'actif';
            }
            if (empty($eleve->regime)) {
                $eleve->regime = 'externe';
            }
        });

        // Événement lors de la mise à jour du statut
        static::updating(function ($eleve) {
            // Si le statut change, on peut ajouter des logs ou des actions
            if ($eleve->isDirty('statut')) {
                // Logique à exécuter quand le statut change
                // Par exemple, envoyer une notification, créer un historique, etc.
            }
        });
        
        // Remplacer le soft delete par l'archivage
        static::deleting(function ($eleve) {
            // Empêcher la suppression réelle si on utilise soft delete
            if (!$eleve->forceDeleting) {
                $eleve->statut = 'archive';
                $eleve->saveQuietly();
                
                // Désactiver l'utilisateur
                if ($eleve->utilisateur) {
                    $eleve->utilisateur->update(['actif' => false]);
                }
                
                return false; // Empêche la suppression
            }
        });
    }
}