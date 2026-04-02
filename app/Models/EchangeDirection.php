<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * Class EchangeDirection
 * 
 * @property int $id
 * @property int $message_direction_id
 * @property int $expediteur_id
 * @property string $expediteur_type
 * @property string|null $expediteur_nom
 * @property string|null $expediteur_photo
 * @property string $contenu
 * @property array|null $pieces_jointes
 * @property bool|null $est_reponse_direction
 * @property bool $lu
 * @property Carbon|null $date_lecture
 * @property int|null $lecteur_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property MessageDirection $message
 * @property Parents|Eleve|Enseignant|Direction|Utilisateur $expediteur
 * @property \Illuminate\Database\Eloquent\Collection|AccuseReception[] $accuses
 *
 * @package App\Models
 */
class EchangeDirection extends Model
{
    use SoftDeletes, ScopeByEtablissement;

    protected $table = 'echanges_direction';
    
    protected $primaryKey = 'id';
    
    public $timestamps = true;

    protected $casts = [
        'id' => 'int',
        'message_direction_id' => 'int',
        'expediteur_id' => 'int',
        'pieces_jointes' => 'array',
        'est_reponse_direction' => 'boolean',
        'lu' => 'boolean',
        'date_lecture' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $fillable = [
        'message_direction_id',
        'expediteur_id',
        'expediteur_type',
        'expediteur_nom',
        'expediteur_photo',
        'contenu',
        'pieces_jointes',
        'est_reponse_direction',
        'lu',
        'date_lecture',
        'lecteur_id'
    ];

    protected $dates = [
        'date_lecture',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * Durée de conservation en mois (configurable)
     */
    const CONSERVATION_MOIS = 6;

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        // Mettre à jour le statut du message parent lors de la création d'un échange
        static::created(function ($echange) {
            if ($echange->message) {
                $message = $echange->message;
                
                // Si c'est la direction qui répond, le message passe en "traite"
                if ($echange->expediteur_type === 'direction') {
                    $message->statut = 'traite';
                    $message->reponse_apportee = true;
                    $message->date_reponse = now();
                    $message->repondu_par = $echange->expediteur_id;
                } 
                // Si c'est l'expéditeur original qui répond, le message repasse en "en_cours"
                elseif ($echange->expediteur_id === $message->expediteur_id && 
                        $echange->expediteur_type === $message->expediteur_type) {
                    $message->statut = 'en_cours';
                    $message->reponse_apportee = false;
                }
                
                $message->save();
            }
        });

        // Avant la suppression définitive (force delete), supprimer les fichiers physiques
        static::forceDeleting(function ($echange) {
            $echange->cleanAttachments();
        });
        
        // Lors d'un soft delete, on ne supprime pas les fichiers immédiatement
        static::deleting(function ($echange) {
            if ($echange->isForceDeleting()) {
                $echange->cleanAttachments();
            }
        });
    }

    // ============================================================
    // RELATIONS
    // ============================================================

    /**
     * Message parent
     */
    public function message()
    {
        return $this->belongsTo(MessageDirection::class, 'message_direction_id');
    }

    /**
     * Expéditeur (polymorphe)
     */
    public function expediteur()
    {
        return $this->morphTo('expediteur', 'expediteur_type', 'expediteur_id');
    }

    /**
     * Accusés de réception
     */
    public function accuses()
    {
        return $this->hasMany(AccuseReception::class, 'echange_id');
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Obtenir le libellé du type d'expéditeur
     */
    public function getExpediteurTypeLibelleAttribute(): string
    {
        return match($this->expediteur_type) {
            'parent'     => 'Parent',
            'eleve'      => 'Élève',
            'enseignant' => 'Enseignant',
            'direction'  => 'Direction',
            'systeme'    => 'Système',
            'utilisateur'=> 'Utilisateur',
            default      => ucfirst($this->expediteur_type)
        };
    }

    /**
     * Obtenir la couleur pour le type d'expéditeur
     */
    public function getExpediteurTypeColorAttribute(): string
    {
        return match($this->expediteur_type) {
            'parent'     => 'primary',
            'eleve'      => 'info',
            'enseignant' => 'success',
            'direction'  => 'warning',
            'systeme'    => 'secondary',
            'utilisateur'=> 'dark',
            default      => 'secondary'
        };
    }

    /**
     * Obtenir le nom de l'expéditeur
     */
    public function getExpediteurNomAttribute(): ?string
    {
        if ($this->expediteur_type === 'systeme') {
            return 'Système';
        }

        if (!$this->expediteur) {
            return $this->expediteur_nom ?? 'Utilisateur inconnu';
        }

        return match($this->expediteur_type) {
            'parent'     => $this->expediteur->personne->nom_complet ?? $this->expediteur_nom ?? 'Parent',
            'eleve'      => $this->expediteur->personne->nom_complet ?? $this->expediteur_nom ?? 'Élève',
            'enseignant' => $this->expediteur->nom_complet ?? $this->expediteur_nom ?? 'Enseignant',
            'direction'  => $this->expediteur->nom_direction ?? $this->expediteur_nom ?? 'Direction',
            'utilisateur'=> $this->expediteur->username ?? $this->expediteur_nom ?? 'Utilisateur',
            default      => $this->expediteur_nom ?? 'Inconnu'
        };
    }

    /**
     * Obtenir l'avatar de l'expéditeur
     */
    public function getExpediteurAvatarAttribute(): ?string
    {
        if ($this->expediteur_type === 'systeme') {
            return null;
        }

        if (!$this->expediteur) {
            return $this->expediteur_photo ?? null;
        }

        return match($this->expediteur_type) {
            'parent', 'eleve' => $this->expediteur->personne->photo_url ?? $this->expediteur_photo ?? null,
            'enseignant'      => $this->expediteur->photo_url ?? $this->expediteur_photo ?? null,
            default           => $this->expediteur_photo ?? null
        };
    }

    /**
     * Vérifier si l'échange a des pièces jointes
     */
    public function hasPiecesJointes(): bool
    {
        return !empty($this->pieces_jointes);
    }

    /**
     * Obtenir le nombre de pièces jointes
     */
    public function getNbPiecesJointesAttribute(): int
    {
        return $this->pieces_jointes ? count($this->pieces_jointes) : 0;
    }

    /**
     * Obtenir les pièces jointes groupées par type
     */
    public function getPiecesJointesGroupeesAttribute(): array
    {
        if (!$this->pieces_jointes) {
            return [];
        }

        $groupes = [
            'images'    => [],
            'videos'    => [],
            'audios'    => [],
            'documents' => []
        ];

        foreach ($this->pieces_jointes as $piece) {
            $type = $piece['type'] ?? 'document';
            $groupes[$type . 's'][] = $piece;
        }

        return array_filter($groupes);
    }

    /**
     * Vérifier si l'échange a été lu
     */
    public function estLu(): bool
    {
        return $this->lu;
    }

    /**
     * Obtenir le temps écoulé depuis l'envoi
     */
    public function getTempsEcouleAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Formater la date de création
     */
    public function getDateFormateeAttribute(): string
    {
        return $this->created_at->format('d/m/Y H:i');
    }

    /**
     * Vérifier si c'est une réponse de la direction
     */
    public function estReponseDirection(): bool
    {
        return $this->est_reponse_direction || $this->expediteur_type === 'direction';
    }
    
    /**
     * Vérifier si l'échange est supprimé
     */
    public function getEstSupprimeAttribute(): bool
    {
        return !is_null($this->deleted_at);
    }
    
    /**
     * Vérifier si l'échange est ancien (à nettoyer)
     */
    public function getEstAncienAttribute(): bool
    {
        return $this->created_at->lt(now()->subMonths(self::CONSERVATION_MOIS));
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope pour les échanges non lus
     */
    public function scopeNonLus($query)
    {
        return $query->where('lu', false);
    }

    /**
     * Scope pour les échanges lus
     */
    public function scopeLus($query)
    {
        return $query->where('lu', true);
    }

    /**
     * Scope pour les échanges d'un message
     */
    public function scopePourMessage($query, $messageId)
    {
        return $query->where('message_direction_id', $messageId);
    }

    /**
     * Scope pour les échanges d'un expéditeur
     */
    public function scopeDeExpediteur($query, $expediteurId, $expediteurType)
    {
        return $query->where('expediteur_id', $expediteurId)
                     ->where('expediteur_type', $expediteurType);
    }

    /**
     * Scope pour les échanges de la direction
     */
    public function scopeDeLaDirection($query)
    {
        return $query->where('expediteur_type', 'direction');
    }

    /**
     * Scope pour les échanges d'un type spécifique
     */
    public function scopeParTypeExpediteur($query, $type)
    {
        return $query->where('expediteur_type', $type);
    }

    /**
     * Scope pour les échanges récents
     */
    public function scopeRecents($query, $limite = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limite);
    }

    /**
     * Scope pour la recherche dans le contenu
     */
    public function scopeRecherche($query, $search)
    {
        if (!empty($search)) {
            return $query->where('contenu', 'LIKE', "%{$search}%");
        }
        return $query;
    }
    
    // ============================================================
    // SCOPES DE NETTOYAGE AUTOMATIQUE
    // ============================================================
    
    /**
     * Scope pour les échanges à nettoyer (anciens)
     */
    public function scopeANettoyer($query, $mois = null)
    {
        $mois = $mois ?? self::CONSERVATION_MOIS;
        $dateLimit = now()->subMonths($mois);
        
        return $query->where('created_at', '<', $dateLimit)
                     ->whereNull('deleted_at');
    }
    
    /**
     * Scope pour les échanges actifs (non supprimés)
     */
    public function scopeActifs($query)
    {
        return $query->whereNull('deleted_at');
    }
    
    /**
     * Scope pour les échanges supprimés (soft delete)
     */
    public function scopeSupprimes($query)
    {
        return $query->onlyTrashed();
    }

    // ============================================================
    // MÉTHODES
    // ============================================================

    /**
     * Marquer comme lu
     */
    public function marquerCommeLu(): bool
    {
        if (!$this->lu) {
            $this->lu = true;
            $this->date_lecture = now();
            
            // Créer un accusé de réception si nécessaire
            if ($this->message && $this->message->expediteur) {
                $this->accuses()->create([
                    'destinataire_id'   => $this->message->expediteur_id,
                    'destinataire_type' => $this->message->expediteur_type,
                    'lu'                => true,
                    'date_lecture'      => now(),
                ]);
            }
            
            return $this->save();
        }
        
        return true;
    }

    /**
     * Marquer comme non lu
     */
    public function marquerCommeNonLu(): bool
    {
        $this->lu = false;
        $this->date_lecture = null;
        
        // Supprimer les accusés de réception
        $this->accuses()->delete();
        
        return $this->save();
    }

    /**
     * Ajouter une pièce jointe
     */
    public function ajouterPieceJointe(array $piece): bool
    {
        $pieces = $this->pieces_jointes ?? [];
        $pieces[] = $piece;
        $this->pieces_jointes = $pieces;
        
        return $this->save();
    }

    /**
     * Supprimer une pièce jointe
     */
    public function supprimerPieceJointe(int $index): bool
    {
        if (!$this->pieces_jointes || !isset($this->pieces_jointes[$index])) {
            return false;
        }

        // Supprimer le fichier physique
        $piece = $this->pieces_jointes[$index];
        if (isset($piece['path'])) {
            Storage::disk('public')->delete($piece['path']);
        }

        $pieces = $this->pieces_jointes;
        unset($pieces[$index]);
        $this->pieces_jointes = array_values($pieces);
        
        return $this->save();
    }
    
    /**
     * Nettoyer toutes les pièces jointes de l'échange
     */
    public function cleanAttachments(): void
    {
        if (!empty($this->pieces_jointes)) {
            foreach ($this->pieces_jointes as $attachment) {
                if (isset($attachment['path'])) {
                    $fullPath = storage_path('app/public/' . $attachment['path']);
                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }
                }
            }
        }
    }

    /**
     * Vérifier si l'échange peut être supprimé
     */
    public function peutEtreSupprime(): bool
    {
        // Un échange ne peut être supprimé que par son expéditeur
        // et seulement s'il date de moins de 24h
        return $this->created_at->diffInHours(now()) < 24;
    }

    /**
     * Vérifier si l'utilisateur est l'expéditeur
     */
    public function estExpediteur($userId, $userType): bool
    {
        return $this->expediteur_id == $userId && $this->expediteur_type == $userType;
    }
    
    // ============================================================
    // MÉTHODES STATIQUES DE NETTOYAGE
    // ============================================================
    
    /**
     * Nettoyer les anciens échanges (hard delete)
     */
    public static function nettoyerAnciensEchanges($mois = null, $messageId = null): int
    {
        $mois = $mois ?? self::CONSERVATION_MOIS;
        
        $query = self::ANettoyer($mois);
        
        if ($messageId) {
            $query->where('message_direction_id', $messageId);
        }
        
        $echanges = $query->get();
        $count = $echanges->count();
        
        foreach ($echanges as $echange) {
            $echange->forceDelete();
        }
        
        return $count;
    }
    
    /**
     * Archiver les anciens échanges (soft delete)
     */
    public static function archiverAnciensEchanges($mois = null, $messageId = null): int
    {
        $mois = $mois ?? self::CONSERVATION_MOIS;
        
        $query = self::ANettoyer($mois);
        
        if ($messageId) {
            $query->where('message_direction_id', $messageId);
        }
        
        $count = $query->count();
        
        // Soft delete
        $query->delete();
        
        return $count;
    }
    
    /**
     * Restaurer les échanges archivés
     */
    public static function restaurerEchangesArchives($mois = null, $messageId = null): int
    {
        $query = self::onlyTrashed();
        
        if ($mois) {
            $dateLimit = now()->subMonths($mois);
            $query->where('deleted_at', '>', $dateLimit);
        }
        
        if ($messageId) {
            $query->where('message_direction_id', $messageId);
        }
        
        $count = $query->count();
        $query->restore();
        
        return $count;
    }
}