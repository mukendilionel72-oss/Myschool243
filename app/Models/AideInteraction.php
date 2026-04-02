<?php
// app/Models/Aide/AideInteraction.php

namespace App\Models\Aide;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class AideInteraction extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'aide_interactions';

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'utilisateur_id',
        'connaissance_id',
        'question',
        'reponse',
        'module',
        'confidence',
        'provider',
        'evaluation',
        'temps_reponse_ms',
        'session_id',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'confidence' => 'decimal:2',
        'temps_reponse_ms' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * Évaluations possibles
     */
    const EVALUATIONS = [
        'utile' => 'Utile',
        'inutile' => 'Inutile',
    ];

    /**
     * Fournisseurs possibles
     */
    const PROVIDERS = [
        'openai' => 'OpenAI',
        'mistral' => 'Mistral AI',
        'fallback' => 'Fallback',
    ];

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec l'utilisateur
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Utilisateur::class, 'utilisateur_id');
    }

    /**
     * Relation avec la connaissance utilisée
     */
    public function connaissance(): BelongsTo
    {
        return $this->belongsTo(AideConnaissanceMetier::class, 'connaissance_id');
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le libellé de l'évaluation
     */
    public function getEvaluationLibelleAttribute(): string
    {
        return self::EVALUATIONS[$this->evaluation] ?? 'Non évaluée';
    }

    /**
     * Obtenir le libellé du fournisseur
     */
    public function getProviderLibelleAttribute(): string
    {
        return self::PROVIDERS[$this->provider] ?? $this->provider;
    }

    /**
     * Obtenir la couleur pour l'évaluation
     */
    public function getEvaluationCouleurAttribute(): string
    {
        return match($this->evaluation) {
            'utile' => 'success',
            'inutile' => 'danger',
            default => 'secondary',
        };
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les interactions d'un module
     */
    public function scopePourModule($query, string $module)
    {
        return $query->where('module', $module);
    }

    /**
     * Scope pour les interactions évaluées
     */
    public function scopeEvaluees($query)
    {
        return $query->whereNotNull('evaluation');
    }

    /**
     * Scope pour les interactions utiles
     */
    public function scopeUtiles($query)
    {
        return $query->where('evaluation', 'utile');
    }

    /**
     * Scope pour les interactions inutiles
     */
    public function scopeInutiles($query)
    {
        return $query->where('evaluation', 'inutile');
    }

    /**
     * Scope pour les interactions d'une période
     */
    public function scopeEntreDates($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('created_at', [$dateDebut, $dateFin]);
    }

    // ============================================
    // MÉTHODES STATIQUES
    // ============================================

    /**
     * Obtenir les statistiques des interactions
     */
    public static function getStatistiques(): array
    {
        $total = self::count();
        $utiles = self::utiles()->count();
        $inutiles = self::inutiles()->count();
        
        return [
            'total' => $total,
            'utiles' => $utiles,
            'inutiles' => $inutiles,
            'taux_satisfaction' => $total > 0 ? round(($utiles / $total) * 100, 2) : 0,
            'par_module' => self::select('module', DB::raw('count(*) as total'))
                ->groupBy('module')
                ->get(),
            'par_provider' => self::select('provider', DB::raw('count(*) as total'))
                ->groupBy('provider')
                ->get(),
            'tendance_mensuelle' => self::select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as mois'), DB::raw('count(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(12)
                ->get(),
        ];
    }

    /**
     * Obtenir le temps de réponse moyen
     */
    public static function getTempsReponseMoyen(): float
    {
        return self::avg('temps_reponse_ms') ?? 0;
    }

    /**
     * Obtenir les questions les plus fréquentes
     */
    public static function getQuestionsFrequentes(int $limit = 10): array
    {
        return self::select('question', DB::raw('count(*) as occurrences'))
            ->groupBy('question')
            ->orderBy('occurrences', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }
}