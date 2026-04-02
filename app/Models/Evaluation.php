<?php

namespace App\Models;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'evaluations';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etablissement_id',
        'type_evaluation_id',
        'classe_id',
        'matiere_id',
        'titre',
        'date_evaluation',
        'semestre_id',
        'periode_id',
        'trimestre_id',  // ✅ AJOUT DU TRIMESTRE
        'note_max',
        'active',
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'etablissement_id' => 'integer',
        'type_evaluation_id' => 'integer',
        'classe_id' => 'integer',
        'matiere_id' => 'integer',
        'semestre_id' => 'integer',
        'periode_id' => 'integer',
        'trimestre_id' => 'integer',  // ✅ AJOUT DU TRIMESTRE
        'note_max' => 'decimal:2',
        'active' => 'boolean',
        'date_evaluation' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // CONSTANTES
    // ============================================
    
    const ACTIF = true;
    const INACTIF = false;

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
     * Relation avec le type d'évaluation
     */
    public function typeEvaluation(): BelongsTo
    {
        return $this->belongsTo(TypeEvaluation::class, 'type_evaluation_id');
    }

    /**
     * Relation avec la classe
     */
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    /**
     * Relation avec la matière
     */
    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'matiere_id');
    }

    /**
     * Relation avec le semestre
     */
    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class, 'semestre_id');
    }

    /**
     * Relation avec la période scolaire
     */
    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodesScolaire::class, 'periode_id');
    }

    /**
     * Relation avec le trimestre
     */
    public function trimestre(): BelongsTo
    {
        return $this->belongsTo(Trimestre::class, 'trimestre_id');
    }

    /**
     * Relation avec les notes
     */
    public function notes()
    {
        return $this->hasMany(Note::class, 'evaluation_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les évaluations actives
     */
    public function scopeActives($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope pour les évaluations inactives
     */
    public function scopeInactives($query)
    {
        return $query->where('active', false);
    }

    /**
     * Scope pour les évaluations d'une classe
     */
    public function scopeForClasse($query, $classeId)
    {
        return $query->where('classe_id', $classeId);
    }

    /**
     * Scope pour les évaluations d'une matière
     */
    public function scopeForMatiere($query, $matiereId)
    {
        return $query->where('matiere_id', $matiereId);
    }

    /**
     * Scope pour les évaluations d'un type
     */
    public function scopeOfType($query, $typeEvaluationId)
    {
        return $query->where('type_evaluation_id', $typeEvaluationId);
    }

    /**
     * Scope pour les évaluations d'un semestre
     */
    public function scopeForSemestre($query, $semestreId)
    {
        return $query->where('semestre_id', $semestreId);
    }

    /**
     * Scope pour les évaluations d'une période
     */
    public function scopeForPeriode($query, $periodeId)
    {
        return $query->where('periode_id', $periodeId);
    }

    /**
     * Scope pour les évaluations d'un trimestre
     */
    public function scopeForTrimestre($query, $trimestreId)
    {
        return $query->where('trimestre_id', $trimestreId);
    }

    /**
     * Scope pour les évaluations à une date
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date_evaluation', $date);
    }

    /**
     * Scope pour les évaluations entre deux dates
     */
    public function scopeEntreDates($query, $debut, $fin)
    {
        return $query->whereBetween('date_evaluation', [$debut, $fin]);
    }

    /**
     * Scope pour les évaluations d'un établissement
     */
    public function scopeForEtablissement($query, $etablissementId)
    {
        return $query->where('etablissement_id', $etablissementId);
    }

    /**
     * Scope pour les évaluations à venir
     */
    public function scopeAvenir($query)
    {
        return $query->whereDate('date_evaluation', '>=', today());
    }

    /**
     * Scope pour les évaluations passées
     */
    public function scopePassees($query)
    {
        return $query->whereDate('date_evaluation', '<', today());
    }

    /**
     * Scope pour les évaluations d'aujourd'hui
     */
    public function scopeAujourdhui($query)
    {
        return $query->whereDate('date_evaluation', today());
    }

    /**
     * Scope pour les évaluations de cette semaine
     */
    public function scopeCetteSemaine($query)
    {
        return $query->whereBetween('date_evaluation', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    /**
     * Scope pour les évaluations de ce mois
     */
    public function scopeCeMois($query)
    {
        return $query->whereMonth('date_evaluation', now()->month)
            ->whereYear('date_evaluation', now()->year);
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le libellé du type d'évaluation
     */
    public function getTypeLibelleAttribute(): string
    {
        return $this->typeEvaluation?->nom ?? 'Non défini';
    }

    /**
     * Obtenir le nom de la classe
     */
    public function getClasseNomAttribute(): string
    {
        return $this->classe?->nom ?? 'N/A';
    }

    /**
     * Obtenir le nom de la matière
     */
    public function getMatiereNomAttribute(): string
    {
        return $this->matiere?->nom ?? 'N/A';
    }

    /**
     * Obtenir le nom du semestre
     */
    public function getSemestreNomAttribute(): string
    {
        return $this->semestre?->nom ?? 'Non défini';
    }

    /**
     * Obtenir le nom du trimestre
     */
    public function getTrimestreNomAttribute(): string
    {
        return $this->trimestre?->nom ?? 'Non défini';
    }

    /**
     * Obtenir le libellé de la période
     */
    public function getPeriodeLibelleAttribute(): string
    {
        if (!$this->periode) {
            return 'Non défini';
        }
        
        $libelles = [
            'P1' => '1ère Période',
            'P2' => '2ème Période',
            'EXAM-T1' => 'Examen du 1er Semestre',
            'P3' => '3ème Période',
            'P4' => '4ème Période',
            'EXAM-T2' => 'Examen du 2ème Semestre (1ère partie)',
            'P5' => '5ème Période',
            'P6' => '6ème Période',
            'EXAM-T3' => 'Examen du 2ème Semestre (2ème partie)',
        ];
        
        return $libelles[$this->periode->periode] ?? $this->periode->periode;
    }

    /**
     * Vérifier si c'est une évaluation de période
     */
    public function getEstPeriodeAttribute(): bool
    {
        return $this->periode && in_array($this->periode->periode, ['P1', 'P2', 'P3', 'P4', 'P5', 'P6']);
    }

    /**
     * Vérifier si c'est une évaluation d'examen
     */
    public function getEstExamenAttribute(): bool
    {
        return $this->periode && in_array($this->periode->periode, ['EXAM-T1', 'EXAM-T2', 'EXAM-T3']);
    }

    /**
     * Obtenir le statut d'activité en libellé
     */
    public function getActiveLibelleAttribute(): string
    {
        return $this->active ? 'Actif' : 'Inactif';
    }

    /**
     * Obtenir la couleur du statut d'activité
     */
    public function getActiveColorAttribute(): string
    {
        return $this->active ? 'success' : 'danger';
    }

    /**
     * Obtenir le nombre de notes saisies
     */
    public function getNbNotesAttribute(): int
    {
        return $this->notes()->count();
    }

    /**
     * Obtenir le nombre d'élèves ayant une note
     */
    public function getNbElevesNotesAttribute(): int
    {
        return $this->notes()->distinct('eleve_id')->count('eleve_id');
    }

    /**
     * Obtenir la moyenne des notes
     */
    public function getMoyenneNotesAttribute(): ?float
    {
        return $this->notes()->where('est_absent', false)->avg('cote_obtenue');
    }

    /**
     * Obtenir la note maximale
     */
    public function getNoteMaxValueAttribute(): ?float
    {
        return $this->notes()->where('est_absent', false)->max('cote_obtenue');
    }

    /**
     * Obtenir la note minimale
     */
    public function getNoteMinValueAttribute(): ?float
    {
        return $this->notes()->where('est_absent', false)->min('cote_obtenue');
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Activer l'évaluation
     */
    public function activer(): bool
    {
        $this->active = true;
        return $this->save();
    }

    /**
     * Désactiver l'évaluation
     */
    public function desactiver(): bool
    {
        $this->active = false;
        return $this->save();
    }

    /**
     * Vérifier si l'évaluation est active
     */
    public function estActive(): bool
    {
        return $this->active;
    }

    /**
     * Vérifier si l'évaluation est passée
     */
    public function estPassee(): bool
    {
        return $this->date_evaluation < today();
    }

    /**
     * Vérifier si l'évaluation est aujourd'hui
     */
    public function estAujourdhui(): bool
    {
        return $this->date_evaluation->isToday();
    }

    /**
     * Vérifier si l'évaluation est à venir
     */
    public function estAvenir(): bool
    {
        return $this->date_evaluation > today();
    }

    /**
     * Obtenir les statistiques de l'évaluation
     */
    public function getStats(): array
    {
        return [
            'total_eleves' => $this->classe?->eleves()->where('statut', 'actif')->count() ?? 0,
            'notes_saisies' => $this->notes()->count(),
            'notes_absents' => $this->notes()->where('est_absent', true)->count(),
            'moyenne' => $this->moyenne_notes,
            'max' => $this->note_max_value,
            'min' => $this->note_min_value,
            'taux_reussite' => $this->notes()->where('est_absent', false)
                ->where('cote_obtenue', '>=', $this->note_max * 0.5)
                ->count() / max($this->notes()->where('est_absent', false)->count(), 1) * 100,
        ];
    }

    /**
     * Dupliquer l'évaluation
     */
    public function dupliquer(?string $nouveauTitre = null, ?string $nouvelleDate = null): self
    {
        $nouvelle = $this->replicate();
        $nouvelle->titre = $nouveauTitre ?? $this->titre . ' (copie)';
        $nouvelle->date_evaluation = $nouvelleDate ?? $this->date_evaluation;
        $nouvelle->active = false;
        $nouvelle->save();

        return $nouvelle;
    }

    /**
     * Obtenir la liste des élèves de la classe avec leurs notes
     */
    public function getElevesAvecNotes()
    {
        $eleves = $this->classe?->eleves()->where('statut', 'actif')->get() ?? collect();
        
        $notes = $this->notes()->get()->keyBy('eleve_id');
        
        return $eleves->map(function($eleve) use ($notes) {
            $note = $notes->get($eleve->id);
            return [
                'eleve' => $eleve,
                'note' => $note,
                'cote_obtenue' => $note?->cote_obtenue,
                'est_absent' => $note?->est_absent ?? false,
                'mention' => $note?->mention,
                'commentaire' => $note?->commentaire_prof,
            ];
        });
    }

    /**
     * Exporter les notes en CSV
     */
    public function exportNotesToCsv(): string
    {
        $data = $this->getElevesAvecNotes();
        
        $filename = 'evaluation_' . $this->id . '_' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        fputcsv($handle, [
            'Matricule',
            'Élève',
            'Note',
            'Note max',
            'Absent',
            'Mention',
            'Commentaire',
        ]);
        
        foreach ($data as $item) {
            fputcsv($handle, [
                $item['eleve']->matricule,
                $item['eleve']->personne?->nom_complet,
                $item['cote_obtenue'],
                $this->note_max,
                $item['est_absent'] ? 'Oui' : 'Non',
                $item['mention'],
                $item['commentaire'],
            ]);
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return $content;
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
        static::creating(function ($evaluation) {
            /** @var \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth();
            
            if ($auth->check() && empty($evaluation->etablissement_id)) {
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
                    // Récupérer l'établissement via la personne
                    if ($user->personne && $user->personne->etablissement_id) {
                        $evaluation->etablissement_id = $user->personne->etablissement_id;
                    }
                }
            }
        });
    }
}