<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class AccuseReception
 * 
 * @property int $id
 * @property int $echange_id
 * @property int $destinataire_id
 * @property string $destinataire_type
 * @property bool $lu
 * @property Carbon|null $date_lecture
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property EchangeDirection $echange
 * @property Parents|Eleve|Enseignant|Direction $destinataire
 *
 * @package App\Models
 */
class AccuseReception extends Model
{
    use SoftDeletes, ScopeByEtablissement;
    
    protected $table = 'accuses_reception';
    
    protected $primaryKey = 'id';
    
    public $timestamps = true;

    protected $casts = [
        'id' => 'int',
        'echange_id' => 'int',
        'destinataire_id' => 'int',
        'lu' => 'boolean',
        'date_lecture' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $fillable = [
        'echange_id',
        'destinataire_id',
        'destinataire_type',
        'lu',
        'date_lecture'
    ];

    protected $dates = [
        'date_lecture',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * Les types de destinataires possibles
     */
    const DESTINATAIRE_TYPES = [
        'parent' => Parents::class,
        'eleve' => Eleve::class,
        'enseignant' => Enseignant::class,
        'direction' => Direction::class
    ];
    
    /**
     * Durée de conservation en mois (configurable)
     */
    const CONSERVATION_MOIS = 12; // Accusés conservés plus longtemps (1 an)

    // ============================================================
    // RELATIONS
    // ============================================================

    /**
     * Échange concerné
     */
    public function echange()
    {
        return $this->belongsTo(EchangeDirection::class, 'echange_id');
    }

    /**
     * Destinataire (polymorphe)
     */
    public function destinataire()
    {
        return $this->morphTo('destinataire', 'destinataire_type', 'destinataire_id');
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Obtenir le libellé du type de destinataire
     */
    public function getDestinataireTypeLibelleAttribute(): string
    {
        return match($this->destinataire_type) {
            'parent' => 'Parent',
            'eleve' => 'Élève',
            'enseignant' => 'Enseignant',
            'direction' => 'Direction',
            default => ucfirst($this->destinataire_type)
        };
    }

    /**
     * Obtenir le nom du destinataire
     */
    public function getDestinataireNomAttribute(): ?string
    {
        if (!$this->destinataire) {
            return 'Destinataire inconnu';
        }

        return match($this->destinataire_type) {
            'parent' => $this->destinataire->personne->nom_complet ?? 'Parent',
            'eleve' => $this->destinataire->personne->nom_complet ?? 'Élève',
            'enseignant' => $this->destinataire->nom_complet ?? 'Enseignant',
            'direction' => $this->destinataire->nom_direction ?? 'Direction',
            default => 'Inconnu'
        };
    }

    /**
     * Vérifier si l'accusé est pour un destinataire spécifique
     */
    public function estPour($destinataireId, $destinataireType): bool
    {
        return $this->destinataire_id == $destinataireId && 
               $this->destinataire_type == $destinataireType;
    }

    /**
     * Formater la date de lecture
     */
    public function getDateLectureFormateeAttribute(): ?string
    {
        return $this->date_lecture ? $this->date_lecture->format('d/m/Y H:i:s') : null;
    }

    /**
     * Formater la date de création
     */
    public function getDateCreationFormateeAttribute(): string
    {
        return $this->created_at->format('d/m/Y H:i:s');
    }

    /**
     * Obtenir le délai avant lecture
     */
    public function getDelaiLectureAttribute(): ?string
    {
        if (!$this->date_lecture) {
            return null;
        }

        $delai = $this->created_at->diff($this->date_lecture);
        
        if ($delai->days > 0) {
            return $delai->days . 'j ' . $delai->h . 'h';
        } elseif ($delai->h > 0) {
            return $delai->h . 'h ' . $delai->i . 'min';
        } elseif ($delai->i > 0) {
            return $delai->i . 'min';
        } else {
            return 'Quelques secondes';
        }
    }
    
    /**
     * Vérifier si l'accusé est supprimé
     */
    public function getEstSupprimeAttribute(): bool
    {
        return !is_null($this->deleted_at);
    }
    
    /**
     * Vérifier si l'accusé est ancien (à nettoyer)
     */
    public function getEstAncienAttribute(): bool
    {
        return $this->created_at->lt(now()->subMonths(self::CONSERVATION_MOIS));
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope pour les accusés non lus
     */
    public function scopeNonLus($query)
    {
        return $query->where('lu', false);
    }

    /**
     * Scope pour les accusés lus
     */
    public function scopeLus($query)
    {
        return $query->where('lu', true);
    }

    /**
     * Scope pour un destinataire spécifique
     */
    public function scopePourDestinataire($query, $destinataireId, $destinataireType)
    {
        return $query->where('destinataire_id', $destinataireId)
                     ->where('destinataire_type', $destinataireType);
    }

    /**
     * Scope pour un échange spécifique
     */
    public function scopePourEchange($query, $echangeId)
    {
        return $query->where('echange_id', $echangeId);
    }

    /**
     * Scope pour la période
     */
    public function scopeEntreDates($query, $debut, $fin)
    {
        return $query->whereBetween('created_at', [$debut, $fin]);
    }

    /**
     * Scope pour les accusés d'aujourd'hui
     */
    public function scopeAujourdhui($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Scope pour les accusés de cette semaine
     */
    public function scopeCetteSemaine($query)
    {
        return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }
    
    // ============================================================
    // SCOPES DE NETTOYAGE AUTOMATIQUE
    // ============================================================
    
    /**
     * Scope pour les accusés à nettoyer (anciens)
     */
    public function scopeANettoyer($query, $mois = null)
    {
        $mois = $mois ?? self::CONSERVATION_MOIS;
        $dateLimit = now()->subMonths($mois);
        
        return $query->where('created_at', '<', $dateLimit)
                     ->whereNull('deleted_at');
    }
    
    /**
     * Scope pour les accusés actifs (non supprimés)
     */
    public function scopeActifs($query)
    {
        return $query->whereNull('deleted_at');
    }
    
    /**
     * Scope pour les accusés supprimés (soft delete)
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
        return $this->save();
    }

    /**
     * Vérifier si l'accusé peut être supprimé
     */
    public function peutEtreSupprime(): bool
    {
        // Un accusé ne peut être supprimé que s'il date de moins de 24h
        return $this->created_at->diffInHours(now()) < 24;
    }

    /**
     * Créer un accusé pour un échange
     */
    public static function creerPourEchange(EchangeDirection $echange, $destinataireId, $destinataireType): self
    {
        return self::create([
            'echange_id' => $echange->id,
            'destinataire_id' => $destinataireId,
            'destinataire_type' => $destinataireType,
            'lu' => false,
            'date_lecture' => null
        ]);
    }

    /**
     * Créer des accusés pour tous les destinataires d'un échange
     */
    public static function creerPourTousDestinataires(EchangeDirection $echange): array
    {
        $accuses = [];
        
        // Destinataire principal (expéditeur du message original)
        $message = $echange->message;
        if ($message) {
            $accuses[] = self::creerPourEchange(
                $echange,
                $message->expediteur_id,
                $message->expediteur_type
            );
        }
        
        // Si l'échange vient de la direction, ajouter aussi les autres destinataires ?
        // À adapter selon votre logique métier
        
        return $accuses;
    }

    /**
     * Obtenir les statistiques pour un destinataire
     */
    public static function statistiquesPourDestinataire($destinataireId, $destinataireType): array
    {
        $query = self::pourDestinataire($destinataireId, $destinataireType);

        return [
            'total' => $query->count(),
            'lus' => $query->lus()->count(),
            'non_lus' => $query->nonLus()->count(),
            'taux_lecture' => $query->count() > 0 
                ? round(($query->lus()->count() / $query->count()) * 100, 2) 
                : 0,
            'dernier' => $query->latest()->first()
        ];
    }
    
    // ============================================================
    // MÉTHODES STATIQUES DE NETTOYAGE
    // ============================================================
    
    /**
     * Nettoyer les anciens accusés (hard delete)
     */
    public static function nettoyerAnciensAccuses($mois = null): int
    {
        $mois = $mois ?? self::CONSERVATION_MOIS;
        
        $query = self::ANettoyer($mois);
        
        $accuses = $query->get();
        $count = $accuses->count();
        
        foreach ($accuses as $accuse) {
            $accuse->forceDelete();
        }
        
        return $count;
    }
    
    /**
     * Archiver les anciens accusés (soft delete)
     */
    public static function archiverAnciensAccuses($mois = null): int
    {
        $mois = $mois ?? self::CONSERVATION_MOIS;
        
        $query = self::ANettoyer($mois);
        
        $count = $query->count();
        
        // Soft delete
        $query->delete();
        
        return $count;
    }
    
    /**
     * Restaurer les accusés archivés
     */
    public static function restaurerAccusesArchives($mois = null): int
    {
        $query = self::onlyTrashed();
        
        if ($mois) {
            $dateLimit = now()->subMonths($mois);
            $query->where('deleted_at', '>', $dateLimit);
        }
        
        $count = $query->count();
        $query->restore();
        
        return $count;
    }
    
    /**
     * Nettoyer les accusés orphelins (sans échange associé)
     */
    public static function nettoyerOrphelins(): int
    {
        $orphans = self::whereDoesntHave('echange')->get();
        $count = $orphans->count();
        
        foreach ($orphans as $orphan) {
            $orphan->forceDelete();
        }
        
        return $count;
    }
}