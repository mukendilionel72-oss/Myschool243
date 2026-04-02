<?php
// app/Services/ResultService.php

declare(strict_types=1);

namespace App\Services;

use App\Models\Classe;
use App\Models\Classement;
use App\Models\Eleve;
use App\Models\Note;
use App\Models\PeriodesScolaire;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ResultService
{
    /**
     * Paliers des mentions selon les normes EPST RDC
     */
    private const MENTIONS = [
        90 => 'Elite',
        80 => 'Tres Grande Distinction',   // Très Grande Distinction
        70 => 'Grande Distinction',
        60 => 'Distinction',
        50 => 'Satisfaction',
        0 => 'Echec'
    ];

    /**
     * Seuil de repêchage (49.5% - 49.9%)
     */
    private const SEUIL_REPECHAGE_MIN = 49.5;
    private const SEUIL_REPECHAGE_MAX = 49.9;
    private const SEUIL_ADMISSION = 50;

    /**
     * Type de classement disponibles
     */
    private const TYPES_CLASSEMENT = [
        'periode' => 'periode',
        'semestre' => 'semestre',
        'annuel' => 'annuel'
    ];

    // ============================================
    // MÉTHODES PRINCIPALES
    // ============================================

    /**
     * Calculer les résultats pour une classe entière
     * Cette méthode est appelée automatiquement après chaque sauvegarde de note
     */
    public function calculateClassResults(int $classeId, ?int $periodeId = null, ?int $trimestreId = null, ?int $anneeScolaireId = null): array
    {
        Log::info('📊 Début calcul résultats classe', [
            'classe_id' => $classeId,
            'periode_id' => $periodeId,
            'trimestre_id' => $trimestreId,
            'annee_scolaire_id' => $anneeScolaireId
        ]);

        try {
            // Récupérer la classe avec son établissement, section et option
            $classe = Classe::with([
                'etablissement', 
                'section', 
                'option', 
                'niveau'
            ])->findOrFail($classeId);
            
            // Récupérer tous les élèves actifs de la classe
            $eleves = Eleve::where('classe_actuelle_id', $classeId)
                ->where('statut', 'actif')
                ->with(['personne', 'inscription'])
                ->get();

            if ($eleves->isEmpty()) {
                Log::warning('⚠️ Aucun élève trouvé dans la classe', ['classe_id' => $classeId]);
                return ['total_eleves' => 0, 'updated' => 0];
            }

            // Calculer les résultats pour chaque élève
            $resultatsEleves = $this->calculerResultatsEleves($eleves, $periodeId, $trimestreId, $anneeScolaireId);
            
            // Calculer les rangs avec gestion des ex-æquo
            $resultatsAvecRangs = $this->calculerRangs($resultatsEleves);
            
            // Mettre à jour la base de données en bulk
            $updated = $this->bulkUpdateClassements($resultatsAvecRangs, $classe, $periodeId, $trimestreId, $anneeScolaireId);
            
            Log::info('✅ Calcul résultats classe terminé', [
                'classe_id' => $classeId,
                'total_eleves' => count($resultatsEleves),
                'updated' => $updated
            ]);

            return [
                'total_eleves' => count($resultatsEleves),
                'updated' => $updated,
                'resultats' => $resultatsAvecRangs
            ];

        } catch (\Exception $e) {
            Log::error('❌ Erreur calcul résultats classe', [
                'classe_id' => $classeId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Calculer les résultats pour un élève spécifique
     */
    public function calculateStudentResults(int $eleveId, ?int $periodeId = null, ?int $trimestreId = null, ?int $anneeScolaireId = null): array
    {
        $eleve = Eleve::with([
            'classeActuelle.section', 
            'classeActuelle.option', 
            'classeActuelle.niveau',
            'classeActuelle.etablissement',
            'personne',
            'inscription'
        ])->findOrFail($eleveId);
        
        if (!$eleve->classe_actuelle_id) {
            throw new \Exception("L'élève n'est pas affecté à une classe");
        }
        
        // Récupérer les notes de l'élève
        $notes = Note::where('eleve_id', $eleveId)
            ->where('statut', 'valide')
            ->when($periodeId, fn($q) => $q->where('periode_id', $periodeId))
            ->when($trimestreId, fn($q) => $q->where('trimestre_id', $trimestreId))
            ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
            ->with(['evaluation.matiere', 'evaluation.typeEvaluation'])
            ->get();
        
        // Calculer les totaux
        $totaux = $this->calculerTotauxNotes($notes);
        
        // Déterminer la mention et la décision
        $mention = $this->determinerMention($totaux['pourcentage']);
        $decision = $this->determinerDecision($totaux['pourcentage']);
        $eligibleRepechage = $this->verifierEligibleRepechage($totaux['pourcentage']);
        
        // Construire le nom complet de la classe (classe + section + option)
        $classeNomComplet = $this->getClasseNomComplet($eleve->classeActuelle);
        
        return [
            'eleve_id' => $eleveId,
            'eleve_nom' => $eleve->personne->nom_complet ?? 'N/A',
            'matricule' => $eleve->matricule,
            'classe' => $classeNomComplet,
            'classe_id' => $eleve->classe_actuelle_id,
            'etablissement_id' => $eleve->classeActuelle->etablissement_id,
            'total_points_obtenus' => $totaux['points_obtenus'],
            'total_points_maximum' => $totaux['points_maximum'],
            'pourcentage' => $totaux['pourcentage'],
            'mention' => $mention,
            'decision' => $decision,
            'eligible_repechage' => $eligibleRepechage,
            'notes_count' => $notes->count()
        ];
    }

    // ============================================
    // MÉTHODES DE CALCUL INTERNES
    // ============================================

    /**
     * Calculer les résultats pour tous les élèves
     */
    private function calculerResultatsEleves(Collection $eleves, ?int $periodeId, ?int $trimestreId, ?int $anneeScolaireId): array
    {
        $resultats = [];
        
        foreach ($eleves as $eleve) {
            try {
                // Récupérer les notes de l'élève
                $notes = Note::where('eleve_id', $eleve->id)
                    ->where('statut', 'valide')
                    ->when($periodeId, fn($q) => $q->where('periode_id', $periodeId))
                    ->when($trimestreId, fn($q) => $q->where('trimestre_id', $trimestreId))
                    ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
                    ->with(['evaluation.matiere', 'evaluation.typeEvaluation'])
                    ->get();
                
                // Calculer les totaux
                $totaux = $this->calculerTotauxNotes($notes);
                
                // Déterminer la mention
                $mention = $this->determinerMention($totaux['pourcentage']);
                $decision = $this->determinerDecision($totaux['pourcentage']);
                $eligibleRepechage = $this->verifierEligibleRepechage($totaux['pourcentage']);
                
                // Construire le nom complet de la classe
                $classeNomComplet = $this->getClasseNomComplet($eleve->classeActuelle);
                
                $resultats[] = [
                    'eleve_id' => $eleve->id,
                    'eleve_nom' => $eleve->personne->nom_complet ?? 'N/A',
                    'matricule' => $eleve->matricule,
                    'classe' => $classeNomComplet,
                    'classe_id' => $eleve->classe_actuelle_id,
                    'etablissement_id' => $eleve->classeActuelle->etablissement_id,
                    'total_points_obtenus' => $totaux['points_obtenus'],
                    'total_points_maximum' => $totaux['points_maximum'],
                    'pourcentage' => $totaux['pourcentage'],
                    'mention' => $mention,
                    'decision' => $decision,
                    'eligible_repechage' => $eligibleRepechage
                ];
                
            } catch (\Exception $e) {
                Log::error('Erreur calcul résultats élève', [
                    'eleve_id' => $eleve->id,
                    'error' => $e->getMessage()
                ]);
                continue;
            }
        }
        
        return $resultats;
    }

    /**
     * Calculer les totaux des notes
     */
    private function calculerTotauxNotes(Collection $notes): array
    {
        $pointsObtenus = 0;
        $pointsMaximum = 0;
        
        foreach ($notes as $note) {
            $evaluation = $note->evaluation;
            if (!$evaluation) continue;
            
            // Récupérer la note sur 20
            $noteSur20 = $note->est_absent ? 0 : ($note->cote_obtenue / $evaluation->note_max) * 20;
            
            // Appliquer le coefficient de la matière
            $coefficient = $evaluation->matiere->coefficient ?? 1;
            
            $pointsObtenus += $noteSur20 * $coefficient;
            $pointsMaximum += 20 * $coefficient;
        }
        
        $pourcentage = $pointsMaximum > 0 ? ($pointsObtenus / $pointsMaximum) * 100 : 0;
        
        return [
            'points_obtenus' => round($pointsObtenus, 2),
            'points_maximum' => round($pointsMaximum, 2),
            'pourcentage' => round($pourcentage, 2)
        ];
    }

    /**
     * Calculer les rangs avec gestion des ex-æquo
     */
    private function calculerRangs(array $resultats): array
    {
        if (empty($resultats)) {
            return [];
        }
        
        // Trier par pourcentage décroissant
        usort($resultats, function($a, $b) {
            return $b['pourcentage'] <=> $a['pourcentage'];
        });
        
        $rang = 1;
        $rangReel = 1;
        $pourcentagePrecedent = null;
        
        foreach ($resultats as $index => &$resultat) {
            if ($pourcentagePrecedent !== null && $resultat['pourcentage'] == $pourcentagePrecedent) {
                // Ex-æquo : même rang que le précédent
                $resultat['rang'] = $rang;
            } else {
                // Nouveau rang
                $rang = $rangReel;
                $resultat['rang'] = $rang;
            }
            
            $pourcentagePrecedent = $resultat['pourcentage'];
            $rangReel++;
        }
        
        return $resultats;
    }

    /**
     * Mettre à jour les classements en bulk
     */
    private function bulkUpdateClassements(array $resultats, $classe, ?int $periodeId, ?int $trimestreId, ?int $anneeScolaireId): int
    {
        if (empty($resultats)) {
            return 0;
        }
        
        $now = now();
        $etablissementId = $classe->etablissement_id;
        
        // Déterminer l'année scolaire si non fournie
        if (!$anneeScolaireId) {
            $anneeScolaire = \App\Models\AnneesScolaire::where('etablissement_id', $etablissementId)
                ->where('statut', 'en_cours')
                ->first();
            $anneeScolaireId = $anneeScolaire?->id;
        }
        
        // Déterminer le type de classement
        $typeClassement = 'periode';
        $periodeType = null;
        $semestre = null;
        
        if ($periodeId) {
            $periode = PeriodesScolaire::find($periodeId);
            if ($periode) {
                $periodeType = $periode->periode;
            }
            $typeClassement = 'periode';
        } elseif ($trimestreId) {
            $typeClassement = 'semestre';
        }
        
        $updated = 0;
        
        foreach ($resultats as $resultat) {
            try {
                $classement = Classement::updateOrCreate(
                    [
                        'eleve_id' => $resultat['eleve_id'],
                        'annee_scolaire_id' => $anneeScolaireId,
                        'type_classement' => $typeClassement,
                        'periode_type' => $periodeType,
                        'semestre' => $semestre,
                        'trimestre_id' => $trimestreId
                    ],
                    [
                        'etablissement_id' => $etablissementId,
                        'classe_id' => $resultat['classe_id'],
                        'periode_id' => $periodeId,
                        'total_points_obtenus' => $resultat['total_points_obtenus'],
                        'total_points_maximum' => $resultat['total_points_maximum'],
                        'pourcentage' => $resultat['pourcentage'],
                        'rang' => $resultat['rang'],
                        'place_classe' => $resultat['rang'],
                        'mention' => $resultat['mention'],
                        'decision' => $resultat['decision'],
                        'eligible_repechage' => $resultat['eligible_repechage'],
                        'date_calcul' => $now,
                        'statut' => 'brouillon'
                    ]
                );
                
                $updated++;
                
            } catch (\Exception $e) {
                Log::error('Erreur mise à jour classement', [
                    'eleve_id' => $resultat['eleve_id'],
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        return $updated;
    }

    // ============================================
    // MÉTHODES DE MENTIONS ET DÉCISIONS
    // ============================================

    /**
     * Déterminer la mention selon le pourcentage (normes EPST RDC)
     */
    private function determinerMention(float $pourcentage): string
    {
        foreach (self::MENTIONS as $seuil => $mention) {
            if ($pourcentage >= $seuil) {
                return $mention;
            }
        }
        return 'Echec';
    }

    /**
     * Déterminer la décision de passage
     */
    private function determinerDecision(float $pourcentage): string
    {
        if ($pourcentage >= self::SEUIL_ADMISSION) {
            return 'Admis';
        }
        
        if ($pourcentage >= self::SEUIL_REPECHAGE_MIN && $pourcentage <= self::SEUIL_REPECHAGE_MAX) {
            return 'Repêchage';
        }
        
        return 'Ajourne';
    }

    /**
     * Vérifier si l'élève est éligible au repêchage
     */
    private function verifierEligibleRepechage(float $pourcentage): bool
    {
        return $pourcentage >= self::SEUIL_REPECHAGE_MIN && $pourcentage <= self::SEUIL_REPECHAGE_MAX;
    }

    /**
     * Obtenir le nom complet de la classe (classe + section + option)
     * Exemple: "6ème Scientifique (Bio-Chimie)" ou "3ème Littéraire"
     */
    private function getClasseNomComplet($classe): string
    {
        if (!$classe) {
            return 'N/A';
        }
        
        $nomComplet = $classe->nom;
        
        // Ajouter la section si elle existe
        if ($classe->section && $classe->section->nom_section) {
            $nomComplet .= ' ' . $classe->section->nom_section;
        }
        
        // Ajouter l'option si elle existe
        if ($classe->option && $classe->option->nom_option) {
            $nomComplet .= ' (' . $classe->option->nom_option . ')';
        }
        
        return $nomComplet;
    }

    // ============================================
    // MÉTHODES POUR LE TABLEAU DE BORD (TOP 3)
    // ============================================

    /**
     * Obtenir le Top 3 des élèves d'un établissement
     * Requête SQL optimisée
     */
    public function getTop3ByEtablissement(int $etablissementId, ?int $anneeScolaireId = null): Collection
    {
        $query = Classement::with(['eleve.personne', 'classe.section', 'classe.option'])
            ->where('etablissement_id', $etablissementId)
            ->where('type_classement', 'annuel')
            ->where('statut', 'valide')
            ->orderBy('pourcentage', 'desc')
            ->limit(3);
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }
        
        $top3 = $query->get();
        
        // Ajouter le nom complet de la classe à chaque résultat
        foreach ($top3 as $classement) {
            $classement->classe_nom_complet = $this->getClasseNomComplet($classement->classe);
        }
        
        return $top3;
    }

    /**
     * Obtenir le classement complet d'une classe
     */
    public function getClassementClasse(int $classeId, ?int $periodeId = null, ?int $anneeScolaireId = null): Collection
    {
        $query = Classement::with(['eleve.personne'])
            ->where('classe_id', $classeId)
            ->where('type_classement', 'periode')
            ->orderBy('rang', 'asc');
        
        if ($periodeId) {
            $query->where('periode_id', $periodeId);
        }
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }
        
        return $query->get();
    }

    /**
     * Obtenir les statistiques d'une classe
     */
    public function getStatistiquesClasse(int $classeId, ?int $periodeId = null): array
    {
        $query = Classement::where('classe_id', $classeId)
            ->where('type_classement', 'periode');
        
        if ($periodeId) {
            $query->where('periode_id', $periodeId);
        }
        
        $classements = $query->get();
        
        if ($classements->isEmpty()) {
            return [
                'moyenne_classe' => 0,
                'meilleur_pourcentage' => 0,
                'plus_faible_pourcentage' => 0,
                'total_eleves' => 0,
                'taux_reussite' => 0,
                'par_mention' => []
            ];
        }
        
        $moyenne = $classements->avg('pourcentage');
        $meilleur = $classements->max('pourcentage');
        $plusFaible = $classements->min('pourcentage');
        $totalEleves = $classements->count();
        $reussite = $classements->where('pourcentage', '>=', 50)->count();
        $tauxReussite = $totalEleves > 0 ? ($reussite / $totalEleves) * 100 : 0;
        
        $parMention = [];
        foreach (self::MENTIONS as $seuil => $mention) {
            $parMention[$mention] = $classements->where('pourcentage', '>=', $seuil)->count();
        }
        
        return [
            'moyenne_classe' => round($moyenne, 2),
            'meilleur_pourcentage' => round($meilleur, 2),
            'plus_faible_pourcentage' => round($plusFaible, 2),
            'total_eleves' => $totalEleves,
            'reussite' => $reussite,
            'taux_reussite' => round($tauxReussite, 2),
            'par_mention' => $parMention
        ];
    }
}