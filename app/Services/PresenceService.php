<?php
// app/Services/PresenceService.php

namespace App\Services;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Presence;
use App\Models\StatistiquesAssiduite;
use App\Models\NotificationSms;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PresenceService
{
    /**
     * Types de motifs valides pour la RDC
     */
    const MOTIFS = [
        'maladie' => 'Maladie (avec certificat médical)',
        'deuil' => 'Deuil familial',
        'force_majeure' => 'Cas de force majeure',
        'pluie' => 'Intempéries / Pluie',
        'autre' => 'Autre motif'
    ];

    /**
     * Faire l'appel pour une classe
     */
    public function faireAppel(int $classeId, int $enseignantId, array $presences, string $date = null): array
    {
        $date = $date ?? now()->format('Y-m-d');
        $created = [];
        $errors = [];

        DB::beginTransaction();

        try {
            // Récupérer la classe avec son établissement
            $classe = Classe::with('etablissement')->findOrFail($classeId);
            
            foreach ($presences as $presenceData) {
                try {
                    // Vérifier si présence déjà enregistrée
                    $existing = Presence::where('eleve_id', $presenceData['eleve_id'])
                        ->where('date_presence', $date)
                        ->where('periode_journee', $presenceData['periode_journee'])
                        ->first();

                    $data = [
                        'etablissement_id' => $classe->etablissement_id,
                        'classe_id' => $classeId,
                        'eleve_id' => $presenceData['eleve_id'],
                        'date_presence' => $date,
                        'periode_journee' => $presenceData['periode_journee'],
                        'statut' => $presenceData['statut'],
                        'created_by' => $enseignantId,
                    ];

                    // Ajouter les champs optionnels
                    if (isset($presenceData['heure_arrivee'])) {
                        $data['heure_arrivee'] = $presenceData['heure_arrivee'];
                    }
                    
                    if (isset($presenceData['motif'])) {
                        $data['motif'] = $presenceData['motif'];
                    }
                    
                    if (isset($presenceData['type_motif'])) {
                        $data['type_motif'] = $presenceData['type_motif'];
                    }

                    // Le champ est_absence sera automatiquement défini par l'événement du modèle
                    if ($existing) {
                        $existing->update($data);
                        $presence = $existing;
                    } else {
                        $presence = Presence::create($data);
                    }

                    $created[] = $presence;

                    // Si absence non justifiée et non liée à la pluie, déclencher notification SMS
                    if ($presence->statut === 'absent' && $presence->type_motif !== 'pluie') {
                        $this->envoyerNotificationAbsence($presence);
                    }

                } catch (\Exception $e) {
                    $errors[] = [
                        'eleve_id' => $presenceData['eleve_id'],
                        'error' => $e->getMessage()
                    ];
                }
            }

            // Mettre à jour les statistiques mensuelles
            $this->mettreAJourStatistiquesMensuelles($classeId, $date);

            DB::commit();

            return [
                'success' => true,
                'created' => count($created),
                'errors' => $errors,
                'presences' => $created
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur appel', [
                'classe_id' => $classeId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Envoyer notification SMS pour absence non justifiée
     */
    public function envoyerNotificationAbsence(Presence $presence): void
    {
        try {
            $eleve = Eleve::with(['personne', 'inscription.etablissement', 'parents.personne'])
                ->find($presence->eleve_id);

            if (!$eleve || !$eleve->parents || $eleve->parents->isEmpty()) {
                return;
            }

            $periode = $this->getPeriodeLibelle($presence->periode_journee);
            $motif = $presence->motif ?: 'Non spécifié';

            $contenu = sprintf(
                "📚 %s - Absence de %s %s le %s (%s)\nMotif: %s\nVeuillez justifier cette absence.",
                $eleve->inscription->etablissement->sigle ?? 'École',
                $eleve->personne->nom_complet,
                $eleve->matricule,
                Carbon::parse($presence->date_presence)->format('d/m/Y'),
                $periode,
                $motif
            );

            foreach ($eleve->parents as $parent) {
                if ($parent->personne && $parent->personne->telephone) {
                    // Enregistrer la notification
                    NotificationSms::creerPourAbsence($presence, $parent->personne->telephone, $contenu)
                        ->marquerEnvoye();

                    // TODO: Intégrer avec un service SMS réel (Twilio, etc.)
                    // $this->sendSms($parent->personne->telephone, $contenu);
                }
            }

        } catch (\Exception $e) {
            Log::error('Erreur envoi SMS', [
                'presence_id' => $presence->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Mettre à jour les statistiques mensuelles d'assiduité
     * Optimisé avec le champ est_absence
     */
    public function mettreAJourStatistiquesMensuelles(int $classeId, string $date): void
    {
        $mois = Carbon::parse($date)->month;
        $annee = Carbon::parse($date)->year;
        
        // Récupérer la période scolaire en cours
        $periode = $this->getPeriodeEnCours($classeId, $date);
        
        // Récupérer tous les élèves de la classe
        $eleves = Eleve::where('classe_actuelle_id', $classeId)
            ->where('statut', 'actif')
            ->get();

        foreach ($eleves as $eleve) {
            // Calculer les statistiques du mois (optimisé avec est_absence)
            $stats = $this->calculerStatistiquesMensuellesOptimise($eleve->id, $mois, $annee);
            
            // Mettre à jour ou créer les statistiques
            StatistiquesAssiduite::updateOrCreate(
                [
                    'eleve_id' => $eleve->id,
                    'annee_scolaire_id' => $periode['annee_scolaire_id'] ?? null,
                    'mois' => $mois,
                ],
                [
                    'etablissement_id' => $eleve->inscription->etablissement_id ?? null,
                    'classe_id' => $classeId,
                    'periode_id' => $periode['periode_id'] ?? null,
                    'total_jours' => $stats['total_jours'],
                    'jours_presents' => $stats['presents'],
                    'jours_absents' => $stats['absents'],
                    'jours_absents_justifies' => $stats['absents_justifies'],
                    'jours_retards' => $stats['retards'],
                    'taux_assiduite' => $stats['taux_assiduite'],
                ]
            );
        }
    }

    /**
     * Calculer les statistiques mensuelles d'un élève (version optimisée)
     * Utilise le champ est_absence pour un calcul plus rapide
     */
    public function calculerStatistiquesMensuellesOptimise(int $eleveId, int $mois, int $annee): array
    {
        $presences = Presence::where('eleve_id', $eleveId)
            ->whereMonth('date_presence', $mois)
            ->whereYear('date_presence', $annee)
            ->get();

        $totalJours = $presences->count();
        
        // Utilisation du champ est_absence pour compter rapidement les absences
        $absences = $presences->where('est_absence', true)->count();
        $presents = $totalJours - $absences;
        
        // Détail des absences justifiées vs non justifiées
        $absentsJustifies = $presences->where('statut', 'justifie')->count();
        $absentsNonJustifies = $presences->where('statut', 'absent')->count();
        $retards = $presences->where('statut', 'retard')->count();

        $taux = $totalJours > 0 ? ($presents / $totalJours) * 100 : 0;

        return [
            'total_jours' => $totalJours,
            'presents' => $presents,
            'absents' => $absences,
            'absents_justifies' => $absentsJustifies,
            'absents_non_justifies' => $absentsNonJustifies,
            'retards' => $retards,
            'taux_assiduite' => round($taux, 2),
        ];
    }

    /**
     * Calculer les statistiques mensuelles d'un élève (méthode originale conservée pour compatibilité)
     */
    public function calculerStatistiquesMensuelles(int $eleveId, int $mois, int $annee): array
    {
        return $this->calculerStatistiquesMensuellesOptimise($eleveId, $mois, $annee);
    }

    /**
     * Calculer le pourcentage d'assiduité pour un bulletin
     */
    public function calculerAssiduiteBulletin(int $eleveId, int $periodeId): array
    {
        $periode = \App\Models\PeriodesScolaire::find($periodeId);
        
        if (!$periode) {
            return ['taux' => 0, 'total_jours' => 0, 'jours_presents' => 0];
        }

        $presences = Presence::where('eleve_id', $eleveId)
            ->whereBetween('date_presence', [$periode->date_debut, $periode->date_fin])
            ->get();

        $totalJours = $presences->count();
        $presents = $presences->where('statut', 'present')->count();
        $absences = $presences->where('est_absence', true)->count();
        $retards = $presences->where('statut', 'retard')->count();

        $taux = $totalJours > 0 ? ($presents / $totalJours) * 100 : 0;

        return [
            'taux' => round($taux, 2),
            'total_jours' => $totalJours,
            'jours_presents' => $presents,
            'jours_absents' => $absences,
            'jours_retards' => $retards,
            'appreciation' => $this->getAppreciationAssiduite($taux),
        ];
    }

    /**
     * Obtenir l'appréciation de l'assiduité
     */
    public function getAppreciationAssiduite(float $taux): string
    {
        if ($taux >= 95) return 'Excellent';
        if ($taux >= 85) return 'Très bien';
        if ($taux >= 75) return 'Bien';
        if ($taux >= 65) return 'Satisfaisant';
        if ($taux >= 50) return 'Passable';
        return 'Insuffisant';
    }

    /**
     * Générer le rapport de fréquentation pour la direction
     */
    public function genererRapportFrequentation(int $etablissementId, string $dateDebut, string $dateFin): array
    {
        $presences = Presence::with(['eleve.personne', 'eleve.classeActuelle'])
            ->where('etablissement_id', $etablissementId)
            ->whereBetween('date_presence', [$dateDebut, $dateFin])
            ->get();

        $total = $presences->count();
        $presents = $presences->where('statut', 'present')->count();
        $absents = $presences->where('est_absence', true)->count();
        $retards = $presences->where('statut', 'retard')->count();

        // Par classe
        $parClasse = [];
        foreach ($presences->groupBy('classe_id') as $classeId => $presencesClasse) {
            $classe = $presencesClasse->first()->classe;
            $totalClasse = $presencesClasse->count();
            
            $parClasse[] = [
                'classe_nom' => $classe->nom,
                'classe_nom_complet' => $this->getClasseNomComplet($classe),
                'total' => $totalClasse,
                'presents' => $presencesClasse->where('statut', 'present')->count(),
                'absents' => $presencesClasse->where('est_absence', true)->count(),
                'retards' => $presencesClasse->where('statut', 'retard')->count(),
                'taux_presence' => $totalClasse > 0 ? round(($presencesClasse->where('statut', 'present')->count() / $totalClasse) * 100, 2) : 0,
            ];
        }

        return [
            'periode' => [
                'debut' => Carbon::parse($dateDebut)->format('d/m/Y'),
                'fin' => Carbon::parse($dateFin)->format('d/m/Y'),
            ],
            'total_general' => [
                'total' => $total,
                'presents' => $presents,
                'absents' => $absents,
                'retards' => $retards,
                'taux_presence' => $total > 0 ? round(($presents / $total) * 100, 2) : 0,
            ],
            'par_classe' => $parClasse,
        ];
    }

    /**
     * Obtenir le nom complet de la classe (classe + section + option)
     */
    private function getClasseNomComplet($classe): string
    {
        if (!$classe) {
            return 'N/A';
        }
        
        $nomComplet = $classe->nom;
        
        if ($classe->section && $classe->section->nom_section) {
            $nomComplet .= ' ' . $classe->section->nom_section;
        }
        
        if ($classe->option && $classe->option->nom_option) {
            $nomComplet .= ' (' . $classe->option->nom_option . ')';
        }
        
        return $nomComplet;
    }

    /**
     * Obtenir le libellé de la période
     */
    private function getPeriodeLibelle(string $periode): string
    {
        return match($periode) {
            'matin' => 'Matin',
            'apres-midi' => 'Après-midi',
            'journee' => 'Journée complète',
            default => $periode,
        };
    }

    /**
     * Obtenir la période scolaire en cours
     */
    private function getPeriodeEnCours(int $classeId, string $date): array
    {
        $classe = Classe::with('etablissement')->find($classeId);
        
        if (!$classe) {
            return ['periode_id' => null, 'annee_scolaire_id' => null];
        }

        $anneeScolaire = \App\Models\AnneesScolaire::where('etablissement_id', $classe->etablissement_id)
            ->where('date_debut', '<=', $date)
            ->where('date_fin', '>=', $date)
            ->first();

        $periode = \App\Models\PeriodesScolaire::where('annee_scolaire_id', $anneeScolaire->id ?? null)
            ->where('date_debut', '<=', $date)
            ->where('date_fin', '>=', $date)
            ->first();

        return [
            'periode_id' => $periode->id ?? null,
            'annee_scolaire_id' => $anneeScolaire->id ?? null,
        ];
    }

    /**
     * Récupérer le résumé des absences pour un élève
     */
    public function getResumeAbsences(int $eleveId, ?int $anneeScolaireId = null): array
    {
        $query = Presence::where('eleve_id', $eleveId)
            ->where('est_absence', true);

        if ($anneeScolaireId) {
            $query->whereHas('anneeScolaire', function($q) use ($anneeScolaireId) {
                $q->where('id', $anneeScolaireId);
            });
        }

        $absences = $query->get();

        return [
            'total_absences' => $absences->count(),
            'absences_justifiees' => $absences->where('statut', 'justifie')->count(),
            'absences_non_justifiees' => $absences->where('statut', 'absent')->count(),
            'par_mois' => $absences->groupBy(function($item) {
                return Carbon::parse($item->date_presence)->format('F Y');
            })->map(function($item) {
                return [
                    'total' => $item->count(),
                    'justifiees' => $item->where('statut', 'justifie')->count(),
                    'non_justifiees' => $item->where('statut', 'absent')->count(),
                ];
            }),
            'par_motif' => [
                'maladie' => $absences->where('type_motif', 'maladie')->count(),
                'deuil' => $absences->where('type_motif', 'deuil')->count(),
                'force_majeure' => $absences->where('type_motif', 'force_majeure')->count(),
                'pluie' => $absences->where('type_motif', 'pluie')->count(),
                'autre' => $absences->where('type_motif', 'autre')->count(),
            ],
        ];
    }
}