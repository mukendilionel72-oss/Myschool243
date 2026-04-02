<?php
// app/Models/StatistiquesAssiduite.php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class StatistiquesAssiduite extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'statistiques_assiduite';

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etablissement_id',
        'eleve_id',
        'classe_id',
        'annee_scolaire_id',
        'periode_id',
        'mois',
        'total_jours',
        'jours_presents',
        'jours_absents',
        'jours_absents_justifies',
        'jours_retards',
        'taux_assiduite',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_jours' => 'integer',
        'jours_presents' => 'integer',
        'jours_absents' => 'integer',
        'jours_absents_justifies' => 'integer',
        'jours_retards' => 'integer',
        'taux_assiduite' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
     * Relation avec l'élève
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    /**
     * Relation avec la classe
     */
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    /**
     * Relation avec l'année scolaire
     */
    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneesScolaire::class, 'annee_scolaire_id');
    }

    /**
     * Relation avec la période scolaire
     */
    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodesScolaire::class, 'periode_id');
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Obtenir le libellé du mois
     */
    public function getMoisLibelleAttribute(): string
    {
        return Carbon::create()->month($this->mois)->translatedFormat('F');
    }

    /**
     * Obtenir l'appréciation de l'assiduité
     */
    public function getAppreciationAttribute(): string
    {
        if ($this->taux_assiduite >= 95) return 'Excellent';
        if ($this->taux_assiduite >= 85) return 'Très bien';
        if ($this->taux_assiduite >= 75) return 'Bien';
        if ($this->taux_assiduite >= 65) return 'Satisfaisant';
        if ($this->taux_assiduite >= 50) return 'Passable';
        return 'Insuffisant';
    }

    /**
     * Obtenir la couleur CSS pour l'appréciation
     */
    public function getAppreciationCouleurAttribute(): string
    {
        if ($this->taux_assiduite >= 85) return 'success';
        if ($this->taux_assiduite >= 70) return 'primary';
        if ($this->taux_assiduite >= 50) return 'warning';
        return 'danger';
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour une année scolaire spécifique
     */
    public function scopePourAnneeScolaire($query, int $anneeScolaireId): void
    {
        $query->where('annee_scolaire_id', $anneeScolaireId);
    }

    /**
     * Scope pour une période spécifique
     */
    public function scopePourPeriode($query, int $periodeId): void
    {
        $query->where('periode_id', $periodeId);
    }

    /**
     * Scope pour un mois spécifique
     */
    public function scopePourMois($query, int $mois): void
    {
        $query->where('mois', $mois);
    }

    /**
     * Scope pour une classe spécifique
     */
    public function scopePourClasse($query, int $classeId): void
    {
        $query->where('classe_id', $classeId);
    }

    /**
     * Scope pour les élèves ayant un taux d'assiduité faible
     */
    public function scopeTauxFaible($query, float $seuil = 75): void
    {
        $query->where('taux_assiduite', '<', $seuil);
    }

    // ============================================
    // MÉTHODES STATIQUES
    // ============================================

    /**
     * Récupérer le résumé d'assiduité pour un élève
     */
    public static function getResumeEleve(int $eleveId, int $anneeScolaireId): array
    {
        $stats = self::where('eleve_id', $eleveId)
            ->where('annee_scolaire_id', $anneeScolaireId)
            ->orderBy('mois')
            ->get();

        $totalJours = $stats->sum('total_jours');
        $totalPresents = $stats->sum('jours_presents');
        $totalAbsents = $stats->sum('jours_absents');
        $totalRetards = $stats->sum('jours_retards');

        $tauxGeneral = $totalJours > 0 ? round(($totalPresents / $totalJours) * 100, 2) : 0;

        return [
            'par_mois' => $stats,
            'total_jours' => $totalJours,
            'jours_presents' => $totalPresents,
            'jours_absents' => $totalAbsents,
            'jours_retards' => $totalRetards,
            'taux_general' => $tauxGeneral,
            'appreciation' => $tauxGeneral >= 85 ? 'Bon élève' : ($tauxGeneral >= 70 ? 'Assidu' : 'Peu assidu'),
        ];
    }

    /**
     * Récupérer le classement des classes par assiduité
     */
    public static function getClassementClasses(int $etablissementId, int $anneeScolaireId): array
    {
        $stats = self::where('etablissement_id', $etablissementId)
            ->where('annee_scolaire_id', $anneeScolaireId)
            ->with('classe')
            ->get()
            ->groupBy('classe_id');

        $classement = [];
        foreach ($stats as $classeId => $statistiques) {
            $classe = $statistiques->first()->classe;
            $moyenne = $statistiques->avg('taux_assiduite');
            
            $classement[] = [
                'classe_id' => $classeId,
                'classe_nom' => $classe->nom,
                'classe_nom_complet' => $classe->nom . ($classe->section ? ' ' . $classe->section->nom_section : ''),
                'taux_assiduite' => round($moyenne, 2),
                'appreciation' => $moyenne >= 85 ? 'Excellent' : ($moyenne >= 70 ? 'Bon' : 'À améliorer'),
            ];
        }

        usort($classement, function($a, $b) {
            return $b['taux_assiduite'] <=> $a['taux_assiduite'];
        });

        return $classement;
    }
}