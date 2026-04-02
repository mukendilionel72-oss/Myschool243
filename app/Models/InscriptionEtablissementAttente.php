<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InscriptionEtablissementAttente extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'inscriptions_etablissements_attente';

    /**
     * Les attributs qui sont mass assignable.
     * MIS À JOUR avec les 3 nouveaux champs documents
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'token',
        'statut',
        'nom_soumetteur',
        'fonction_soumetteur',
        'email_soumetteur',
        'telephone_soumetteur',
        'lien_avec_ecole',
        'nom_etablissement',
        'plan_id',
        'code_promo',
        'documents',
        'logo_path',
        'agrement_path',
        'statuts_path',
        'ip_address',
        'user_agent',
        'date_soumission',
        'date_traitement',
        'traite_par',
        'notes_internes',
        'motif_refus'
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'documents' => 'array',
        'date_soumission' => 'datetime',
        'date_traitement' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    /**
     * Les attributs par défaut.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'statut' => 'en_attente'
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_VALIDE = 'valide';
    const STATUT_REFUSE = 'refuse';
    const STATUT_EXPIRE = 'expire';

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec le plan choisi
     */
    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    /**
     * Relation avec l'utilisateur qui a traité la demande
     */
    public function traitePar()
    {
        return $this->belongsTo(Utilisateur::class, 'traite_par');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les inscriptions en attente
     */
    public function scopeEnAttente($query)
    {
        return $query->where('statut', self::STATUT_EN_ATTENTE);
    }

    /**
     * Scope pour les inscriptions validées
     */
    public function scopeValidees($query)
    {
        return $query->where('statut', self::STATUT_VALIDE);
    }

    /**
     * Scope pour les inscriptions refusées
     */
    public function scopeRefusees($query)
    {
        return $query->where('statut', self::STATUT_REFUSE);
    }

    /**
     * Scope pour les inscriptions expirées
     */
    public function scopeExpirees($query)
    {
        return $query->where('statut', self::STATUT_EXPIRE);
    }

    /**
     * Scope pour les inscriptions non traitées
     */
    public function scopeNonTraitees($query)
    {
        return $query->whereNull('date_traitement')
                     ->where('statut', self::STATUT_EN_ATTENTE);
    }

    /**
     * Scope pour les inscriptions avec documents
     */
    public function scopeAvecDocuments($query)
    {
        return $query->where(function($q) {
            $q->whereNotNull('logo_path')
              ->orWhereNotNull('agrement_path')
              ->orWhereNotNull('statuts_path');
        });
    }

    // ============================================
    // MÉTHODES
    // ============================================

    /**
     * Générer un token unique
     */
    public static function generateUniqueToken()
    {
        do {
            $token = Str::random(60);
        } while (static::where('token', $token)->exists());

        return $token;
    }

    /**
     * Vérifier si l'inscription est en attente
     */
    public function estEnAttente(): bool
    {
        return $this->statut === self::STATUT_EN_ATTENTE;
    }

    /**
     * Vérifier si l'inscription est validée
     */
    public function estValidee(): bool
    {
        return $this->statut === self::STATUT_VALIDE;
    }

    /**
     * Vérifier si l'inscription est refusée
     */
    public function estRefusee(): bool
    {
        return $this->statut === self::STATUT_REFUSE;
    }

    /**
     * Vérifier si l'inscription est expirée
     */
    public function estExpiree(): bool
    {
        return $this->statut === self::STATUT_EXPIRE;
    }

    /**
     * Valider l'inscription
     */
    public function valider(Utilisateur $utilisateur, ?string $notes = null): bool
    {
        $this->statut = self::STATUT_VALIDE;
        $this->date_traitement = now();
        $this->traite_par = $utilisateur->id;
        $this->notes_internes = $notes;
        
        return $this->save();
    }

    /**
     * Refuser l'inscription
     */
    public function refuser(Utilisateur $utilisateur, string $motif, ?string $notes = null): bool
    {
        $this->statut = self::STATUT_REFUSE;
        $this->motif_refus = $motif;
        $this->date_traitement = now();
        $this->traite_par = $utilisateur->id;
        $this->notes_internes = $notes;
        
        return $this->save();
    }

    /**
     * Marquer comme expirée
     */
    public function marquerExpiree(): bool
    {
        $this->statut = self::STATUT_EXPIRE;
        return $this->save();
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLibelle(): string
    {
        return match($this->statut) {
            self::STATUT_EN_ATTENTE => 'En attente',
            self::STATUT_VALIDE     => 'Validée',
            self::STATUT_REFUSE     => 'Refusée',
            self::STATUT_EXPIRE     => 'Expirée',
            default                  => 'Inconnu'
        };
    }

    /**
     * Obtenir la couleur Bootstrap pour le statut
     */
    public function getStatutColor(): string
    {
        return match($this->statut) {
            self::STATUT_EN_ATTENTE => 'warning',
            self::STATUT_VALIDE     => 'success',
            self::STATUT_REFUSE     => 'danger',
            self::STATUT_EXPIRE     => 'secondary',
            default                  => 'light'
        };
    }

    /**
     * Obtenir le nom complet du soumetteur
     */
    public function getSoumetteurCompletAttribute(): string
    {
        return $this->nom_soumetteur . ($this->fonction_soumetteur ? ' (' . $this->fonction_soumetteur . ')' : '');
    }

    /**
     * Vérifier si le token est valide (non expiré)
     */
    public function tokenEstValide(int $joursExpiration = 7): bool
    {
        if ($this->statut !== self::STATUT_EN_ATTENTE) {
            return false;
        }
        
        return $this->created_at->diffInDays(now()) <= $joursExpiration;
    }

    /**
     * Récupérer les documents sous forme de tableau
     */
    public function getDocumentsArray(): array
    {
        return is_string($this->documents) 
            ? json_decode($this->documents, true) 
            : ($this->documents ?? []);
    }

    /**
     * Récupérer le nombre de documents (établissements)
     */
    public function getDocumentsCount(): int
    {
        $documents = $this->getDocumentsArray();
        return $documents['etablissements'] ?? 0;
    }

    // ============================================
    // NOUVELLES MÉTHODES POUR LES DOCUMENTS
    // ============================================

    /**
     * Vérifier si un logo a été uploadé
     */
    public function hasLogo(): bool
    {
        return !is_null($this->logo_path);
    }

    /**
     * Vérifier si un agrément a été uploadé
     */
    public function hasAgrement(): bool
    {
        return !is_null($this->agrement_path);
    }

    /**
     * Vérifier si des statuts ont été uploadés
     */
    public function hasStatuts(): bool
    {
        return !is_null($this->statuts_path);
    }

    /**
     * Vérifier si au moins un document a été uploadé
     */
    public function hasAnyDocument(): bool
    {
        return $this->hasLogo() || $this->hasAgrement() || $this->hasStatuts();
    }

    /**
     * Récupérer tous les chemins de documents
     */
    public function getAllDocumentsPaths(): array
    {
        $paths = [];
        
        if ($this->hasLogo()) {
            $paths['logo'] = $this->logo_path;
        }
        
        if ($this->hasAgrement()) {
            $paths['agrement'] = $this->agrement_path;
        }
        
        if ($this->hasStatuts()) {
            $paths['statuts'] = $this->statuts_path;
        }
        
        return $paths;
    }

    /**
     * Récupérer l'URL complète du logo
     */
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path ? asset('storage/' . $this->logo_path) : null;
    }

    /**
     * Récupérer l'URL complète de l'agrément
     */
    public function getAgrementUrlAttribute(): ?string
    {
        return $this->agrement_path ? asset('storage/' . $this->agrement_path) : null;
    }

    /**
     * Récupérer l'URL complète des statuts
     */
    public function getStatutsUrlAttribute(): ?string
    {
        return $this->statuts_path ? asset('storage/' . $this->statuts_path) : null;
    }

    /**
     * Supprimer les fichiers physiques
     */
    public function deleteDocumentFiles(): bool
    {
        $deleted = true;
        
        if ($this->hasLogo()) {
            $deleted = $deleted && Storage::disk('public')->delete($this->logo_path);
        }
        
        if ($this->hasAgrement()) {
            $deleted = $deleted && Storage::disk('public')->delete($this->agrement_path);
        }
        
        if ($this->hasStatuts()) {
            $deleted = $deleted && Storage::disk('public')->delete($this->statuts_path);
        }
        
        return $deleted;
    }

    /**
     * Récupérer le compte rendu des documents
     */
    public function getDocumentsResumeAttribute(): string
    {
        $parts = [];
        
        if ($this->hasLogo()) $parts[] = 'Logo';
        if ($this->hasAgrement()) $parts[] = 'Agrément';
        if ($this->hasStatuts()) $parts[] = 'Statuts';
        
        return empty($parts) ? 'Aucun document' : implode(', ', $parts);
    }

    // ============================================
    // BOOT
    // ============================================

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        // Générer automatiquement un token à la création
        static::creating(function ($model) {
            if (empty($model->token)) {
                $model->token = self::generateUniqueToken();
            }
            if (empty($model->date_soumission)) {
                $model->date_soumission = now();
            }
        });

        // Nettoyer les fichiers à la suppression
        static::deleting(function ($model) {
            $model->deleteDocumentFiles();
        });
    }
}