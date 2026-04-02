<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class MessageDirection
 * 
 * @property int $id
 * @property int $etablissement_id
 * @property string $reference
 * @property int $expediteur_id
 * @property string $expediteur_type
 * @property int|null $direction_id
 * @property string $objet
 * @property string $contenu
 * @property array|null $pieces_jointes
 * @property string|null $statut
 * @property string|null $priorite
 * @property bool $lu_par_direction
 * @property Carbon|null $date_lecture
 * @property int|null $lu_par
 * @property bool $reponse_apportee
 * @property Carbon|null $date_reponse
 * @property int|null $repondu_par
 * @property int|null $cloture_par
 * @property Carbon|null $date_cloture
 * @property string|null $motif_cloture
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property Etablissement $etablissement
 * @property Direction|null $direction
 * @property Eleve|Parents|Enseignant|Utilisateur $expediteur
 * @property \Illuminate\Database\Eloquent\Collection|EchangeDirection[] $echanges
 *
 * @package App\Models
 */
class MessageDirection extends Model
{
    use SoftDeletes, ScopeByEtablissement;

    protected $table = 'messages_direction';
    
    protected $primaryKey = 'id';
    
    public $timestamps = true;

    protected $casts = [
        'id' => 'int',
        'etablissement_id' => 'int',
        'expediteur_id' => 'int',
        'direction_id' => 'int',
        'pieces_jointes' => 'array',
        'lu_par_direction' => 'boolean',
        'reponse_apportee' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'date_lecture' => 'datetime',
        'date_reponse' => 'datetime',
        'date_cloture' => 'datetime'
    ];

    protected $fillable = [
        'etablissement_id',
        'reference',
        'expediteur_id',
        'expediteur_type',
        'direction_id',
        'objet',
        'contenu',
        'pieces_jointes',
        'statut',
        'priorite',
        'lu_par_direction',
        'date_lecture',
        'lu_par',
        'reponse_apportee',
        'date_reponse',
        'repondu_par',
        'cloture_par',
        'date_cloture',
        'motif_cloture'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
        'date_lecture',
        'date_reponse',
        'date_cloture'
    ];

    // ============================================================
    // CONSTANTES DE CONFIGURATION
    // ============================================================
    
    /**
     * Durée de conservation en mois (configurable)
     */
    const CONSERVATION_MOIS = 6;
    
    /**
     * Statuts des messages
     */
    const STATUTS = [
        'nouveau' => 'Nouveau',
        'en_cours' => 'En cours',
        'traite' => 'Traité',
        'ferme' => 'Fermé',
        'archive' => 'Archivé'
    ];
    
    /**
     * Priorités des messages
     */
    const PRIORITES = [
        'basse' => 'Basse',
        'normale' => 'Normale',
        'haute' => 'Haute',
        'urgente' => 'Urgente'
    ];

    /**
     * Générer une référence unique
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($message) {
            if (empty($message->reference)) {
                $message->reference = 'MSG-' . date('Ymd') . '-' . strtoupper(uniqid());
            }
            if (empty($message->statut)) {
                $message->statut = 'nouveau';
            }
            if (empty($message->priorite)) {
                $message->priorite = 'normale';
            }
        });
        
        // ✅ Ajouter un observer pour nettoyer les pièces jointes à la suppression
        static::deleting(function ($message) {
            if ($message->isForceDeleting()) {
                $message->cleanAttachments();
            }
        });
    }

    // ============================================================
    // RELATIONS
    // ============================================================

    /**
     * Établissement concerné
     */
    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    /**
     * Direction destinataire
     */
    public function direction()
    {
        return $this->belongsTo(Direction::class, 'direction_id');
    }

    /**
     * Expéditeur (polymorphe)
     */
    public function expediteur()
    {
        return $this->morphTo('expediteur', 'expediteur_type', 'expediteur_id');
    }

    /**
     * Échanges (réponses)
     */
    public function echanges()
    {
        return $this->hasMany(EchangeDirection::class, 'message_direction_id');
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? ucfirst($this->statut);
    }

    /**
     * Obtenir la couleur du badge pour le statut
     */
    public function getStatutColorAttribute(): string
    {
        return match($this->statut) {
            'nouveau'   => 'warning',
            'en_cours'  => 'info',
            'traite'    => 'success',
            'ferme'     => 'secondary',
            'archive'   => 'dark',
            default     => 'secondary'
        };
    }

    /**
     * Obtenir le libellé de la priorité
     */
    public function getPrioriteLibelleAttribute(): string
    {
        return self::PRIORITES[$this->priorite] ?? ucfirst($this->priorite);
    }

    /**
     * Obtenir la couleur du badge pour la priorité
     */
    public function getPrioriteColorAttribute(): string
    {
        return match($this->priorite) {
            'basse'     => 'secondary',
            'normale'   => 'info',
            'haute'     => 'warning',
            'urgente'   => 'danger',
            default     => 'secondary'
        };
    }

    /**
     * Vérifier si le message a des pièces jointes
     */
    public function hasPiecesJointes(): bool
    {
        return !empty($this->pieces_jointes);
    }

    /**
     * Obtenir le nombre de réponses
     */
    public function getNombreReponsesAttribute(): int
    {
        return $this->echanges()->count();
    }

    /**
     * Obtenir le dernier échange
     */
    public function getDernierEchangeAttribute()
    {
        return $this->echanges()->latest()->first();
    }

    /**
     * Vérifier si le message a des réponses non lues
     */
    public function hasNonLusAttribute(): bool
    {
        return $this->echanges()
            ->where('lu', false)
            ->where('expediteur_type', '!=', 'eleve')
            ->exists();
    }
    
    /**
     * Vérifier si le message est supprimé
     */
    public function getEstSupprimeAttribute(): bool
    {
        return !is_null($this->deleted_at);
    }
    
    /**
     * Vérifier si le message est ancien (à nettoyer)
     */
    public function getEstAncienAttribute(): bool
    {
        if ($this->statut === 'ferme' && $this->date_cloture) {
            return $this->date_cloture->lt(now()->subMonths(self::CONSERVATION_MOIS));
        }
        return false;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope pour les messages d'un élève
     */
    public function scopePourEleve($query, $eleveId)
    {
        return $query->where('expediteur_id', $eleveId)
                     ->where('expediteur_type', 'eleve');
    }

    /**
     * Scope pour les messages par statut
     */
    public function scopeParStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour les messages non lus
     */
    public function scopeNonLus($query)
    {
        return $query->whereHas('echanges', function($q) {
            $q->where('lu', false)
              ->where('expediteur_type', '!=', 'eleve');
        });
    }

    /**
     * Scope pour les messages par direction
     */
    public function scopeParDirection($query, $directionId)
    {
        return $query->where('direction_id', $directionId);
    }

    /**
     * Scope pour les messages urgents
     */
    public function scopeUrgents($query)
    {
        return $query->where('priorite', 'urgente');
    }

    /**
     * Scope pour la recherche
     */
    public function scopeRecherche($query, $search)
    {
        if (!empty($search)) {
            return $query->where(function($q) use ($search) {
                $q->where('objet', 'LIKE', "%{$search}%")
                  ->orWhere('contenu', 'LIKE', "%{$search}%")
                  ->orWhere('reference', 'LIKE', "%{$search}%");
            });
        }
        return $query;
    }
    
    // ============================================================
    // SCOPES DE NETTOYAGE AUTOMATIQUE
    // ============================================================
    
    /**
     * Scope pour les messages à nettoyer (à supprimer automatiquement)
     */
    public function scopeANettoyer($query, $mois = null)
    {
        $mois = $mois ?? self::CONSERVATION_MOIS;
        $dateLimit = now()->subMonths($mois);
        
        return $query->where('statut', 'ferme')
            ->where('date_cloture', '<', $dateLimit)
            ->whereNull('deleted_at');
    }
    
    /**
     * Scope pour les messages traités sans activité depuis X mois
     */
    public function scopeSansActiviteDepuis($query, $mois = null)
    {
        $mois = $mois ?? self::CONSERVATION_MOIS;
        $dateLimit = now()->subMonths($mois);
        
        return $query->where('statut', 'traite')
            ->where('updated_at', '<', $dateLimit)
            ->whereDoesntHave('echanges', function($q) use ($dateLimit) {
                $q->where('created_at', '>', $dateLimit);
            })
            ->whereNull('deleted_at');
    }
    
    /**
     * Scope pour les messages actifs (non supprimés)
     */
    public function scopeActifs($query)
    {
        return $query->whereNull('deleted_at');
    }
    
    /**
     * Scope pour les messages supprimés (soft delete)
     */
    public function scopeSupprimes($query)
    {
        return $query->onlyTrashed();
    }

    // ============================================================
    // MÉTHODES DE NETTOYAGE
    // ============================================================
    
    /**
     * Nettoyer les pièces jointes du message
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
     * Supprimer définitivement les messages anciens (hard delete)
     */
    public static function nettoyerAnciensMessages($mois = null, $etablissementId = null): int
    {
        $mois = $mois ?? self::CONSERVATION_MOIS;
        
        $query = self::ANettoyer($mois);
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $messages = $query->get();
        $count = $messages->count();
        
        foreach ($messages as $message) {
            // Supprimer d'abord les échanges liés
            $message->echanges()->forceDelete();
            // Puis supprimer le message
            $message->forceDelete();
        }
        
        return $count;
    }
    
    /**
     * Archiver les messages avant suppression (soft delete)
     */
    public static function archiverAnciensMessages($mois = null, $etablissementId = null): int
    {
        $mois = $mois ?? self::CONSERVATION_MOIS;
        
        $query = self::ANettoyer($mois);
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $count = $query->count();
        
        // Soft delete - marquer comme supprimé sans effacer
        $query->delete();
        
        return $count;
    }
    
    /**
     * Restaurer les messages archivés
     */
    public static function restaurerMessagesArchives($mois = null, $etablissementId = null): int
    {
        $query = self::onlyTrashed();
        
        if ($mois) {
            $dateLimit = now()->subMonths($mois);
            $query->where('deleted_at', '>', $dateLimit);
        }
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $count = $query->count();
        $query->restore();
        
        return $count;
    }
}