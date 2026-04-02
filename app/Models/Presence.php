<?php
// app/Models/Presence.php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Presence extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'presences';

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etablissement_id',
        'classe_id',
        'cours_id',
        'eleve_id',
        'date_presence',
        'periode_journee',
        'statut',
        'est_absence',
        'heure_arrivee',
        'motif',
        'type_motif',
        'document_justificatif',
        'justification_par',
        'justification_date',
        'statut_justification',
        'motif_refus',
        'valide_par',
        'date_traitement',
        'created_by',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_presence' => 'date',
        'heure_arrivee' => 'datetime:H:i',
        'est_absence' => 'boolean',
        'justification_date' => 'datetime',
        'date_traitement' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Les valeurs par défaut des attributs.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'statut' => 'present',
        'est_absence' => false,
        'statut_justification' => 'en_attente',
    ];

    /**
     * Types de motifs valides
     */
    const MOTIFS = [
        'maladie' => 'Maladie (avec certificat médical)',
        'deuil' => 'Deuil familial',
        'force_majeure' => 'Cas de force majeure',
        'pluie' => 'Intempéries / Pluie',
        'autre' => 'Autre motif'
    ];

    /**
     * Statuts de présence
     */
    const STATUTS = [
        'present' => 'Présent',
        'absent' => 'Absent non justifié',
        'retard' => 'Retard',
        'justifie' => 'Absent justifié'
    ];

    /**
     * Périodes de la journée
     */
    const PERIODES = [
        'matin' => 'Matin',
        'apres-midi' => 'Après-midi',
        'journee' => 'Journée complète'
    ];

    // ============================================
    // BOOT
    // ============================================

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();
        
        // Événement de création
        static::creating(function ($presence) {
            $presence->est_absence = in_array($presence->statut, ['absent', 'justifie']);
        });
        
        // Événement de mise à jour
        static::updating(function ($presence) {
            $presence->est_absence = in_array($presence->statut, ['absent', 'justifie']);
        });
    }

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
     * Relation avec la classe
     */
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    /**
     * Relation avec le cours
     */
    public function cours(): BelongsTo
    {
        return $this->belongsTo(Cour::class, 'cours_id');
    }

    /**
     * Relation avec l'élève
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    /**
     * Relation avec l'utilisateur qui a validé
     */
    public function validePar(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'valide_par');
    }

    /**
     * Relation avec l'enseignant qui a fait l'appel
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'created_by');
    }

    /**
     * Relation avec les notifications SMS
     */
    public function notificationsSms(): HasMany
    {
        return $this->hasMany(NotificationSms::class, 'presence_id');
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Vérifier si c'est une absence (peu importe justifiée ou non)
     */
    public function estAbsence(): bool
    {
        return $this->est_absence;
    }

    /**
     * Vérifier si c'est une absence non justifiée
     */
    public function estAbsenceNonJustifiee(): bool
    {
        return $this->statut === 'absent';
    }

    /**
     * Vérifier si c'est une absence justifiée
     */
    public function estAbsenceJustifiee(): bool
    {
        return $this->statut === 'justifie';
    }

    /**
     * Vérifier si la présence est justifiée
     */
    public function estJustifiee(): bool
    {
        return $this->statut === 'justifie' || $this->statut_justification === 'valide';
    }

    /**
     * Vérifier si c'est un retard
     */
    public function estRetard(): bool
    {
        return $this->statut === 'retard';
    }

    /**
     * Vérifier si c'est présent
     */
    public function estPresent(): bool
    {
        return $this->statut === 'present';
    }

    /**
     * Vérifier si le justificatif est en attente
     */
    public function justificatifEnAttente(): bool
    {
        return $this->statut_justification === 'en_attente';
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Obtenir le libellé de la période
     */
    public function getPeriodeLibelleAttribute(): string
    {
        return self::PERIODES[$this->periode_journee] ?? $this->periode_journee;
    }

    /**
     * Obtenir le libellé du motif
     */
    public function getMotifLibelleAttribute(): string
    {
        return self::MOTIFS[$this->type_motif] ?? $this->type_motif;
    }

    /**
     * Obtenir la couleur CSS pour le statut
     */
    public function getStatutCouleurAttribute(): string
    {
        return match($this->statut) {
            'present' => 'success',
            'absent' => 'danger',
            'retard' => 'warning',
            'justifie' => 'info',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône pour le statut
     */
    public function getStatutIconeAttribute(): string
    {
        return match($this->statut) {
            'present' => 'check-circle',
            'absent' => 'x-circle',
            'retard' => 'clock',
            'justifie' => 'file-text',
            default => 'help-circle',
        };
    }

    /**
     * Obtenir l'heure formatée
     */
    public function getHeureArriveeFormateeAttribute(): string
    {
        return $this->heure_arrivee ? Carbon::parse($this->heure_arrivee)->format('H:i') : '--:--';
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les présences d'une date
     */
    public function scopePourDate($query, string $date): void
    {
        $query->whereDate('date_presence', $date);
    }

    /**
     * Scope pour les présences d'une période
     */
    public function scopePourPeriode($query, string $periode): void
    {
        $query->where('periode_journee', $periode);
    }

    /**
     * Scope pour les présences d'une classe
     */
    public function scopePourClasse($query, int $classeId): void
    {
        $query->where('classe_id', $classeId);
    }

    /**
     * Scope pour les présences d'un élève
     */
    public function scopePourEleve($query, int $eleveId): void
    {
        $query->where('eleve_id', $eleveId);
    }

    /**
     * Scope pour les présences du mois
     */
    public function scopeDuMois($query, int $mois, int $annee): void
    {
        $query->whereMonth('date_presence', $mois)
            ->whereYear('date_presence', $annee);
    }

    /**
     * Scope pour les présences entre deux dates
     */
    public function scopeEntreDates($query, string $dateDebut, string $dateFin): void
    {
        $query->whereBetween('date_presence', [$dateDebut, $dateFin]);
    }

    /**
     * Scope pour les absences (toutes)
     */
    public function scopeAbsences($query): void
    {
        $query->where('est_absence', true);
    }

    /**
     * Scope pour les absences non justifiées
     */
    public function scopeAbsencesNonJustifiees($query): void
    {
        $query->where('statut', 'absent');
    }

    /**
     * Scope pour les absences justifiées
     */
    public function scopeAbsencesJustifiees($query): void
    {
        $query->where('statut', 'justifie');
    }

    /**
     * Scope pour les retards
     */
    public function scopeRetards($query): void
    {
        $query->where('statut', 'retard');
    }

    /**
     * Scope pour les présences
     */
    public function scopePresents($query): void
    {
        $query->where('statut', 'present');
    }

    /**
     * Scope pour les présences en attente de justification
     */
    public function scopeEnAttente($query): void
    {
        $query->where('statut_justification', 'en_attente');
    }
}