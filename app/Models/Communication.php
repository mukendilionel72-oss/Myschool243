<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Communication extends Model
{
    use ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'communications';

    /**
     * Indique si le modèle doit être timestampé.
     *
     * @var bool
     */
    public $timestamps = true; // 👈 ACTIVER LES TIMESTAMPS

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etablissement_id', // 👈 NOUVEAU CHAMP
        'titre',
        'contenu',
        'type',
        'destinataire_type',
        'classe_id',
        'personne_id',
        'date_envoi',
        'date_expiration',
        'statut',
        'created_at',
        'updated_at',
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'etablissement_id' => 'integer',
        'classe_id' => 'integer',
        'personne_id' => 'integer',
        'date_envoi' => 'datetime',
        'date_expiration' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    // Types de communication
    const TYPE_INFORMATION = 'information';
    const TYPE_URGENCE = 'urgence';
    const TYPE_RAPPEL = 'rappel';
    const TYPE_ANNONCE = 'annonce';

    const TYPES = [
        self::TYPE_INFORMATION => 'Information',
        self::TYPE_URGENCE => 'Urgence',
        self::TYPE_RAPPEL => 'Rappel',
        self::TYPE_ANNONCE => 'Annonce',
    ];

    // Types de destinataires
    const DEST_TOUS = 'tous';
    const DEST_ELEVES = 'eleves';
    const DEST_PARENTS = 'parents';
    const DEST_ENSEIGNANTS = 'enseignants';
    const DEST_CLASSE = 'classe';
    const DEST_INDIVIDUEL = 'individuel';

    const DESTINATAIRES = [
        self::DEST_TOUS => 'Tous',
        self::DEST_ELEVES => 'Élèves',
        self::DEST_PARENTS => 'Parents',
        self::DEST_ENSEIGNANTS => 'Enseignants',
        self::DEST_CLASSE => 'Classe spécifique',
        self::DEST_INDIVIDUEL => 'Individuel',
    ];

    // Statuts
    const STATUT_BROUILLON = 'brouillon';
    const STATUT_ENVOYE = 'envoye';
    const STATUT_ANNULE = 'annule';

    const STATUTS = [
        self::STATUT_BROUILLON => 'Brouillon',
        self::STATUT_ENVOYE => 'Envoyé',
        self::STATUT_ANNULE => 'Annulé',
    ];

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec l'établissement
     */
    public function etablissement(): BelongsTo
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    /**
     * Relation avec la classe (si destinataire_type = 'classe')
     */
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    /**
     * Relation avec la personne (si destinataire_type = 'individuel')
     */
    public function personne(): BelongsTo
    {
        return $this->belongsTo(Personne::class, 'personne_id');
    }

    // ============================================
    // RELATIONS INDIRECTES
    // ============================================

 /**
 * Obtenir le nom de l'expéditeur
 */
public function getExpediteurNomAttribute(): ?string
{
    /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
    $auth = auth();
    
    if ($auth->check()) {
        /** @var \App\Models\Utilisateur $user */
        $user = $auth->user();
        
        // Vérifier différentes possibilités pour obtenir le nom
        if (method_exists($user, 'getNomCompletAttribute')) {
            return $user->getNomCompletAttribute();
        }
        
        if (isset($user->nom_complet) && !empty($user->nom_complet)) {
            return $user->nom_complet;
        }
        
        if (isset($user->username) && !empty($user->username)) {
            return $user->username;
        }
        
        if (isset($user->email) && !empty($user->email)) {
            return $user->email;
        }
        
        // Si l'utilisateur a une relation personne
        if (method_exists($user, 'personne') && $user->personne) {
            return $user->personne->nom_complet ?? 'Utilisateur';
        }
    }
    
    return 'Système';
}

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les communications d'un type spécifique
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour les communications destinées à un type spécifique
     */
    public function scopeForDestinataireType($query, $destinataireType)
    {
        return $query->where('destinataire_type', $destinataireType);
    }

    /**
     * Scope pour les communications d'une classe spécifique
     */
    public function scopeForClasse($query, $classeId)
    {
        return $query->where(function($q) use ($classeId) {
            $q->where('destinataire_type', self::DEST_CLASSE)
              ->where('classe_id', $classeId);
        });
    }

    /**
     * Scope pour les communications d'une personne spécifique
     */
    public function scopeForPersonne($query, $personneId)
    {
        return $query->where(function($q) use ($personneId) {
            $q->where('destinataire_type', self::DEST_INDIVIDUEL)
              ->where('personne_id', $personneId);
        });
    }

    /**
     * Scope pour les communications d'un établissement
     */
    public function scopeForEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour les communications avec un statut spécifique
     */
    public function scopeWithStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour les communications envoyées
     */
    public function scopeEnvoyees($query)
    {
        return $query->where('statut', self::STATUT_ENVOYE);
    }

    /**
     * Scope pour les brouillons
     */
    public function scopeBrouillons($query)
    {
        return $query->where('statut', self::STATUT_BROUILLON);
    }

    /**
     * Scope pour les communications à envoyer aujourd'hui
     */
    public function scopeAEnvoyerAujourdhui($query)
    {
        return $query->whereDate('date_envoi', now()->toDateString())
                     ->where('statut', self::STATUT_BROUILLON);
    }

    /**
     * Scope pour les communications expirées
     */
    public function scopeExpirees($query)
    {
        return $query->whereNotNull('date_expiration')
                     ->whereDate('date_expiration', '<', now())
                     ->where('statut', '!=', self::STATUT_ANNULE);
    }

    /**
     * Scope pour les communications non expirées
     */
    public function scopeNonExpirees($query)
    {
        return $query->where(function($q) {
            $q->whereNull('date_expiration')
              ->orWhereDate('date_expiration', '>=', now());
        });
    }

    /**
     * Scope pour filtrer par établissement (alias)
     */
    public function scopeDeLEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le libellé du type
     */
    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /**
     * Obtenir le libellé du destinataire
     */
    public function getDestinataireLibelleAttribute(): string
    {
        return self::DESTINATAIRES[$this->destinataire_type] ?? $this->destinataire_type;
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Obtenir la couleur du type
     */
    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            self::TYPE_INFORMATION => 'info',
            self::TYPE_URGENCE => 'danger',
            self::TYPE_RAPPEL => 'warning',
            self::TYPE_ANNONCE => 'success',
            default => 'secondary',
        };
    }

    /**
     * Obtenir la couleur du statut
     */
    public function getStatutColorAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_BROUILLON => 'secondary',
            self::STATUT_ENVOYE => 'success',
            self::STATUT_ANNULE => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône du type
     */
    public function getTypeIconAttribute(): string
    {
        return match($this->type) {
            self::TYPE_INFORMATION => 'feather-info',
            self::TYPE_URGENCE => 'feather-alert-triangle',
            self::TYPE_RAPPEL => 'feather-clock',
            self::TYPE_ANNONCE => 'feather-megaphone',
            default => 'feather-message-circle',
        };
    }

    /**
     * Obtenir l'icône du statut
     */
    public function getStatutIconAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_BROUILLON => 'feather-edit',
            self::STATUT_ENVOYE => 'feather-send',
            self::STATUT_ANNULE => 'feather-x-circle',
            default => 'feather-help-circle',
        };
    }

    /**
     * Vérifier si la communication est expirée
     */
    public function getEstExpireeAttribute(): bool
    {
        return $this->date_expiration && $this->date_expiration->isPast();
    }

    /**
     * Vérifier si la communication peut être envoyée
     */
    public function getEstEnovoyableAttribute(): bool
    {
        return $this->statut === self::STATUT_BROUILLON && 
               !empty($this->titre) && 
               !empty($this->contenu) &&
               !empty($this->destinataire_type);
    }

    /**
     * Obtenir le résumé du contenu
     */
    public function getResumeContenuAttribute(): string
    {
        return substr($this->contenu, 0, 100) . (strlen($this->contenu) > 100 ? '...' : '');
    }

    /**
     * Obtenir le destinataire affichable
     */
    public function getDestinataireAffichableAttribute(): string
    {
        return match($this->destinataire_type) {
            self::DEST_CLASSE => $this->classe?->nom ?? 'Classe inconnue',
            self::DEST_INDIVIDUEL => $this->personne?->nom_complet ?? 'Personne inconnue',
            default => $this->destinataire_libelle,
        };
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Envoyer la communication
     */
    public function envoyer(): bool
    {
        if (!$this->est_enovoyable) {
            return false;
        }

        $this->statut = self::STATUT_ENVOYE;
        $this->date_envoi = now();
        
        return $this->save();
    }

    /**
     * Annuler la communication
     */
    public function annuler(): bool
    {
        if ($this->statut === self::STATUT_ANNULE) {
            return false;
        }

        $this->statut = self::STATUT_ANNULE;
        return $this->save();
    }

    /**
     * Dupliquer la communication (créer un brouillon)
     */
    public function dupliquer(): ?self
    {
        $nouvelle = $this->replicate();
        $nouvelle->titre = $this->titre . ' (Copie)';
        $nouvelle->statut = self::STATUT_BROUILLON;
        $nouvelle->date_envoi = null;
        $nouvelle->save();

        return $nouvelle;
    }

    /**
     * Obtenir les statistiques par type
     */
    public static function getStatsByType(?int $etablissementId = null): array
    {
        $query = self::query();
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }

        $stats = [];
        foreach (array_keys(self::TYPES) as $type) {
            $stats[$type] = $query->clone()->where('type', $type)->count();
        }

        return $stats;
    }

    /**
     * Obtenir les communications pour un utilisateur
     */
    public static function getForUser($user): array
    {
        if (!$user) {
            return [];
        }

        $query = self::where('statut', self::STATUT_ENVOYE)
                     ->nonExpirees()
                     ->orderBy('date_envoi', 'desc');

        // Filtrer par destinataire
        if ($user->isEleve()) {
            $query->where(function($q) use ($user) {
                $q->where('destinataire_type', self::DEST_TOUS)
                  ->orWhere('destinataire_type', self::DEST_ELEVES)
                  ->orWhere(function($sub) use ($user) {
                      $sub->where('destinataire_type', self::DEST_CLASSE)
                          ->where('classe_id', $user->eleve->classe_actuelle_id);
                  });
            });
        } elseif ($user->isParent()) {
            $query->where(function($q) use ($user) {
                $q->where('destinataire_type', self::DEST_TOUS)
                  ->orWhere('destinataire_type', self::DEST_PARENTS);
            });
        } elseif ($user->isEnseignant()) {
            $query->where(function($q) use ($user) {
                $q->where('destinataire_type', self::DEST_TOUS)
                  ->orWhere('destinataire_type', self::DEST_ENSEIGNANTS);
            });
        }

        return $query->get();
    }

    // ============================================
    // BOOT & ÉVÉNEMENTS
    // ============================================

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        // Ajouter automatiquement l'établissement de l'utilisateur connecté
        static::creating(function ($communication) {
            /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth();
            
            if ($auth->check() && empty($communication->etablissement_id)) {
                /** @var \App\Models\Utilisateur $user */
                $user = $auth->user();
                
                // Vérifier si c'est un SUPER ADMIN
                $isSuperAdmin = false;
                if (method_exists($user, 'estSuperAdmin')) {
                    $isSuperAdmin = $user->estSuperAdmin();
                } elseif ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
                    $isSuperAdmin = true;
                }
                
                if (!$isSuperAdmin) {
                    // Récupérer l'établissement selon le type d'utilisateur
                    if (method_exists($user, 'personne') && $user->personne && $user->personne->etablissement_id) {
                        $communication->etablissement_id = $user->personne->etablissement_id;
                    } elseif ($user->enseignant_id) {
                        if (method_exists($user, 'enseignant') && $user->enseignant) {
                            $communication->etablissement_id = $user->enseignant->etablissement_id;
                        }
                    }
                }
            }

            // Si toujours pas d'établissement et qu'une classe est spécifiée
            if (empty($communication->etablissement_id) && $communication->classe_id) {
                $classe = Classe::find($communication->classe_id);
                if ($classe) {
                    $communication->etablissement_id = $classe->etablissement_id;
                }
            }

            // Si toujours pas d'établissement et qu'une personne est spécifiée
            if (empty($communication->etablissement_id) && $communication->personne_id) {
                $personne = Personne::find($communication->personne_id);
                if ($personne) {
                    $communication->etablissement_id = $personne->etablissement_id;
                }
            }
        });

        // Vérifier la cohérence avant sauvegarde
        static::saving(function ($communication) {
            // Vérifier que si destinataire_type = 'classe', alors classe_id est renseigné
            if ($communication->destinataire_type === self::DEST_CLASSE && empty($communication->classe_id)) {
                throw new \Exception('Une communication destinée à une classe doit spécifier la classe.');
            }

            // Vérifier que si destinataire_type = 'individuel', alors personne_id est renseigné
            if ($communication->destinataire_type === self::DEST_INDIVIDUEL && empty($communication->personne_id)) {
                throw new \Exception('Une communication individuelle doit spécifier la personne.');
            }

            // Vérifier que la date d'expiration est postérieure à la date d'envoi
            if ($communication->date_expiration && $communication->date_envoi && 
                $communication->date_expiration->lt($communication->date_envoi)) {
                throw new \Exception('La date d\'expiration doit être postérieure à la date d\'envoi.');
            }
        });
    }
}