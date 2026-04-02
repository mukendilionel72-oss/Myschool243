<?php
// app/Models/NotificationSms.php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class NotificationSms extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'notifications_sms';

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etablissement_id',
        'presence_id',
        'eleve_id',
        'parent_telephone',
        'type',
        'contenu',
        'statut',
        'reponse_api',
        'date_envoi',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_envoi' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Les valeurs par défaut des attributs.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'statut' => 'en_attente',
    ];

    /**
     * Types de notifications SMS
     */
    const TYPES = [
        'absence' => 'Absence non justifiée',
        'retard' => 'Retard',
        'rappel' => 'Rappel de justification',
    ];

    /**
     * Statuts d'envoi
     */
    const STATUTS = [
        'envoye' => 'Envoyé',
        'echoue' => 'Échoué',
        'en_attente' => 'En attente',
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
     * Relation avec la présence
     */
    public function presence(): BelongsTo
    {
        return $this->belongsTo(Presence::class, 'presence_id');
    }

    /**
     * Relation avec l'élève
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Vérifier si le SMS a été envoyé avec succès
     */
    public function estEnvoye(): bool
    {
        return $this->statut === 'envoye';
    }

    /**
     * Vérifier si l'envoi a échoué
     */
    public function estEchoue(): bool
    {
        return $this->statut === 'echoue';
    }

    /**
     * Vérifier si le SMS est en attente
     */
    public function estEnAttente(): bool
    {
        return $this->statut === 'en_attente';
    }

    /**
     * Obtenir le libellé du type
     */
    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Obtenir la couleur CSS pour le statut
     */
    public function getStatutCouleurAttribute(): string
    {
        return match($this->statut) {
            'envoye' => 'success',
            'echoue' => 'danger',
            'en_attente' => 'warning',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône pour le type
     */
    public function getTypeIconeAttribute(): string
    {
        return match($this->type) {
            'absence' => 'x-circle',
            'retard' => 'clock',
            'rappel' => 'bell',
            default => 'message-square',
        };
    }

    /**
     * Obtenir la date d'envoi formatée
     */
    public function getDateEnvoiFormateeAttribute(): string
    {
        return $this->date_envoi ? Carbon::parse($this->date_envoi)->format('d/m/Y H:i') : '--/--/---- --:--';
    }

    /**
     * Obtenir le numéro de téléphone masqué (pour sécurité)
     */
    public function getTelephoneMasqueAttribute(): string
    {
        $tel = $this->parent_telephone;
        if (strlen($tel) >= 8) {
            return substr($tel, 0, 4) . '****' . substr($tel, -2);
        }
        return $tel;
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les SMS d'un type spécifique
     */
    public function scopeDeType($query, string $type): void
    {
        $query->where('type', $type);
    }

    /**
     * Scope pour les SMS envoyés
     */
    public function scopeEnvoyes($query): void
    {
        $query->where('statut', 'envoye');
    }

    /**
     * Scope pour les SMS échoués
     */
    public function scopeEchoues($query): void
    {
        $query->where('statut', 'echoue');
    }

    /**
     * Scope pour les SMS en attente
     */
    public function scopeEnAttente($query): void
    {
        $query->where('statut', 'en_attente');
    }

    /**
     * Scope pour les SMS d'un élève spécifique
     */
    public function scopePourEleve($query, int $eleveId): void
    {
        $query->where('eleve_id', $eleveId);
    }

    /**
     * Scope pour les SMS d'une période
     */
    public function scopeEntreDates($query, string $dateDebut, string $dateFin): void
    {
        $query->whereBetween('created_at', [$dateDebut, $dateFin]);
    }

    /**
     * Scope pour les SMS du jour
     */
    public function scopeDuJour($query): void
    {
        $query->whereDate('created_at', today());
    }

    /**
     * Scope pour les SMS de la semaine
     */
    public function scopeDeLaSemaine($query): void
    {
        $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    // ============================================
    // MÉTHODES STATIQUES
    // ============================================

    /**
     * Créer une notification d'absence
     */
    public static function creerPourAbsence(Presence $presence, string $telephoneParent, string $contenu): self
    {
        return self::create([
            'etablissement_id' => $presence->etablissement_id,
            'presence_id' => $presence->id,
            'eleve_id' => $presence->eleve_id,
            'parent_telephone' => $telephoneParent,
            'type' => 'absence',
            'contenu' => $contenu,
            'statut' => 'en_attente',
        ]);
    }

    /**
     * Créer une notification de retard
     */
    public static function creerPourRetard(Presence $presence, string $telephoneParent, string $contenu): self
    {
        return self::create([
            'etablissement_id' => $presence->etablissement_id,
            'presence_id' => $presence->id,
            'eleve_id' => $presence->eleve_id,
            'parent_telephone' => $telephoneParent,
            'type' => 'retard',
            'contenu' => $contenu,
            'statut' => 'en_attente',
        ]);
    }

    /**
     * Créer un rappel de justification
     */
    public static function creerRappel(Presence $presence, string $telephoneParent, string $contenu): self
    {
        return self::create([
            'etablissement_id' => $presence->etablissement_id,
            'presence_id' => $presence->id,
            'eleve_id' => $presence->eleve_id,
            'parent_telephone' => $telephoneParent,
            'type' => 'rappel',
            'contenu' => $contenu,
            'statut' => 'en_attente',
        ]);
    }

    /**
     * Marquer comme envoyé
     */
    public function marquerEnvoye(string $reponseApi = null): bool
    {
        return $this->update([
            'statut' => 'envoye',
            'reponse_api' => $reponseApi,
            'date_envoi' => now(),
        ]);
    }

    /**
     * Marquer comme échoué
     */
    public function marquerEchoue(string $reponseApi = null): bool
    {
        return $this->update([
            'statut' => 'echoue',
            'reponse_api' => $reponseApi,
        ]);
    }

    /**
     * Réessayer l'envoi
     */
    public function reessayer(): bool
    {
        return $this->update([
            'statut' => 'en_attente',
            'reponse_api' => null,
        ]);
    }

    /**
     * Obtenir les statistiques des SMS
     */
    public static function getStatistiques(int $etablissementId, ?string $dateDebut = null, ?string $dateFin = null): array
    {
        $query = self::where('etablissement_id', $etablissementId);
        
        if ($dateDebut && $dateFin) {
            $query->whereBetween('created_at', [$dateDebut, $dateFin]);
        }
        
        $total = (clone $query)->count();
        $envoyes = (clone $query)->where('statut', 'envoye')->count();
        $echoues = (clone $query)->where('statut', 'echoue')->count();
        $enAttente = (clone $query)->where('statut', 'en_attente')->count();
        
        $parType = [];
        foreach (self::TYPES as $key => $libelle) {
            $parType[$key] = [
                'libelle' => $libelle,
                'total' => (clone $query)->where('type', $key)->count(),
                'envoyes' => (clone $query)->where('type', $key)->where('statut', 'envoye')->count(),
            ];
        }
        
        return [
            'total' => $total,
            'envoyes' => $envoyes,
            'echoues' => $echoues,
            'en_attente' => $enAttente,
            'taux_reussite' => $total > 0 ? round(($envoyes / $total) * 100, 2) : 0,
            'par_type' => $parType,
        ];
    }

    /**
     * Obtenir les SMS échoués à réessayer
     */
    public static function getEchouesARessayer(int $limit = 50): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('statut', 'echoue')
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->get();
    }
}