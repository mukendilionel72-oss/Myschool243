<?php
// app/Services/BulletinService.php

declare(strict_types=1);

namespace App\Services;

use App\Models\Bulletin;
use App\Models\Conduite;
use App\Models\Eleve;
use App\Models\Note;
use App\Models\PeriodesScolaire;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BulletinService
{
    /**
     * Seuils pour les mentions selon le système RDC
     */
    private const MENTIONS = [
        80 => 'Elite / Excellent',
        70 => 'Très Bien',
        60 => 'Bien',
        50 => 'Satisfaction / Assez Bien',
        40 => 'Passable',
        30 => 'Insuffisant',
        0 => 'Faible',
    ];

    /**
     * Seuil de repêchage
     */
    private const SEUIL_REPECHAGE_MIN = 48.5;
    private const SEUIL_REPECHAGE_MAX = 49.9;
    private const SEUIL_ADMISSION = 50;

    /**
     * Coefficient des examens par rapport aux périodes
     */
    private const COEFF_EXAMEN = 2;
    private const COEFF_PERIODE = 1;

    // ============================================
    // MÉTHODES PRINCIPALES
    // ============================================

    /**
     * Générer le bulletin complet pour un élève
     */
    public function genererBulletin(int $eleveId, int $periodeId, string $type = 'periode'): array
    {
        $eleve = Eleve::with(['personne', 'classeActuelle.section', 'classeActuelle.option', 'classeActuelle.niveau'])
            ->findOrFail($eleveId);
        
        $periode = PeriodesScolaire::with(['trimestre', 'anneeScolaire'])->findOrFail($periodeId);
        
        // Récupérer les notes de l'élève
        $notes = $this->getNotesEleve($eleveId, $periodeId);
        
        // Récupérer la conduite
        $conduite = $this->getConduite($eleveId, $periodeId);
        
        // Calculer les résultats par matière
        $resultatsMatieres = $this->calculerResultatsMatieres($notes);
        
        // Calculer les totaux S1, S2 et Annuel
        $totaux = $this->calculerTotaux($resultatsMatieres);
        
        // Déterminer la mention et la décision
        $mention = $this->determinerMention($totaux['pourcentage_annuel']);
        $decision = $this->determinerDecision($totaux['pourcentage_annuel']);
        
        // Vérifier l'éligibilité au repêchage
        $eligibleRepêchage = $this->verifierEligibleRepêchage($totaux['pourcentage_annuel']);
        
        // Calculer le rang dans la classe
        $rang = $this->calculerRang($eleveId, $periodeId, $totaux['total_points_annuel']);
        
        // Générer le QR Code de sécurisation
        $qrCode = $this->genererQRCode($eleve, $periode, $totaux['pourcentage_annuel']);
        
        // Construire le bulletin
        $bulletin = [
            'eleve' => [
                'id' => $eleve->id,
                'nom_complet' => $eleve->personne->nom_complet ?? 'N/A',
                'matricule' => $eleve->matricule,
                'classe' => $this->getClasseNomComplet($eleve->classeActuelle),
                'classe_id' => $eleve->classe_actuelle_id,
            ],
            'periode' => [
                'id' => $periode->id,
                'libelle' => $periode->periode,
                'type' => $type,
                'trimestre' => $periode->trimestre?->nom,
                'annee_scolaire' => $periode->anneeScolaire?->annee,
            ],
            'resultats_matieres' => $resultatsMatieres,
            'totaux' => $totaux,
            'conduite' => $conduite,
            'mention' => $mention,
            'decision' => $decision,
            'eligible_au_repechage' => $eligibleRepêchage,
            'rang' => $rang,
            'date_edition' => now()->format('d/m/Y H:i'),
            'qr_code' => $qrCode,
            'signature_directeur' => null,
            'signature_titulaire' => null,
        ];
        
        // Sauvegarder dans la base si nécessaire
        $this->sauvegarderBulletin($bulletin, $periodeId);
        
        return $bulletin;
    }

    /**
     * Générer les bulletins pour toute une classe
     */
    public function genererBulletinsClasse(int $classeId, int $periodeId, string $type = 'periode'): array
    {
        $eleves = Eleve::where('classe_actuelle_id', $classeId)
            ->where('statut', 'actif')
            ->with(['personne', 'classeActuelle.section', 'classeActuelle.option'])
            ->get();
        
        $bulletins = [];
        foreach ($eleves as $eleve) {
            try {
                $bulletins[] = $this->genererBulletin($eleve->id, $periodeId, $type);
            } catch (\Exception $e) {
                Log::error('Erreur génération bulletin', [
                    'eleve_id' => $eleve->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        // Trier par pourcentage décroissant
        usort($bulletins, function($a, $b) {
            return $b['totaux']['pourcentage_annuel'] <=> $a['totaux']['pourcentage_annuel'];
        });
        
        // Recalculer les rangs
        foreach ($bulletins as $index => &$bulletin) {
            $bulletin['rang'] = $index + 1;
        }
        
        return $bulletins;
    }

    // ============================================
    // MÉTHODES DE CALCUL
    // ============================================

    /**
     * Récupérer les notes de l'élève pour une période
     */
    private function getNotesEleve(int $eleveId, int $periodeId): Collection
    {
        return Note::with(['evaluation' => function($q) {
                $q->with(['matiere', 'typeEvaluation', 'periode']);
            }])
            ->where('eleve_id', $eleveId)
            ->where('periode_id', $periodeId)
            ->where('statut', 'valide')
            ->get();
    }

    /**
     * Calculer les résultats par matière
     */
    private function calculerResultatsMatieres(Collection $notes): array
    {
        $resultats = [];
        
        // Grouper par matière
        $notesParMatiere = $notes->groupBy(function($note) {
            return $note->evaluation->matiere_id;
        });
        
        foreach ($notesParMatiere as $matiereId => $notesMatiere) {
            $matiere = $notesMatiere->first()->evaluation->matiere;
            
            $totalPoints = 0;
            $totalMaxima = 0;
            $totalCoefficients = 0;
            $notesDetails = [];
            
            foreach ($notesMatiere as $note) {
                $type = $note->evaluation->typeEvaluation;
                $coeff = $note->coefficient;
                
                // Appliquer le coefficient selon le type (examen ou période)
                if ($type->est_examen) {
                    $coeff = $coeff * self::COEFF_EXAMEN;
                } else {
                    $coeff = $coeff * self::COEFF_PERIODE;
                }
                
                // Note sur 20
                $noteSur20 = $note->est_absent ? 0 : ($note->valeur / $note->valeur_sur) * 20;
                
                $points = $noteSur20 * $coeff;
                $maxima = 20 * $coeff;
                
                $totalPoints += $points;
                $totalMaxima += $maxima;
                $totalCoefficients += $coeff;
                
                $notesDetails[] = [
                    'type' => $type->nom,
                    'valeur' => $note->valeur,
                    'valeur_sur' => $note->valeur_sur,
                    'note_sur_20' => round($noteSur20, 2),
                    'coefficient' => $note->coefficient,
                    'coefficient_applique' => $coeff,
                    'est_absent' => $note->est_absent,
                    'date' => $note->date_evaluation->format('d/m/Y'),
                ];
            }
            
            $moyenne = $totalMaxima > 0 ? ($totalPoints / $totalMaxima) * 20 : 0;
            $pourcentage = $totalMaxima > 0 ? ($totalPoints / $totalMaxima) * 100 : 0;
            
            $resultats[] = [
                'matiere_id' => $matiereId,
                'matiere_nom' => $matiere->nom,
                'coefficient' => $matiere->coefficient,
                'moyenne' => round($moyenne, 2),
                'pourcentage' => round($pourcentage, 2),
                'points_obtenus' => round($totalPoints, 2),
                'points_maximum' => round($totalMaxima, 2),
                'notes' => $notesDetails,
                'mention' => $this->determinerMention($pourcentage),
            ];
        }
        
        return $resultats;
    }

    /**
     * Calculer les totaux S1, S2 et Annuel
     */
    private function calculerTotaux(array $resultatsMatieres): array
    {
        $totalPoints = 0;
        $totalMaxima = 0;
        
        foreach ($resultatsMatieres as $matiere) {
            $totalPoints += $matiere['points_obtenus'];
            $totalMaxima += $matiere['points_maximum'];
        }
        
        $pourcentage = $totalMaxima > 0 ? ($totalPoints / $totalMaxima) * 100 : 0;
        
        // Calcul des semestres (simplifié - à adapter selon votre structure)
        $pointsS1 = 0;
        $pointsS2 = 0;
        $maxS1 = 0;
        $maxS2 = 0;
        
        foreach ($resultatsMatieres as $matiere) {
            foreach ($matiere['notes'] as $note) {
                if (in_array($note['type'], ['Interrogation', 'Devoir', 'Période'])) {
                    $pointsS1 += $note['note_sur_20'] * 1;
                    $maxS1 += 20;
                } else {
                    $pointsS2 += $note['note_sur_20'] * 2;
                    $maxS2 += 40;
                }
            }
        }
        
        return [
            'total_points' => round($totalPoints, 2),
            'total_maxima' => round($totalMaxima, 2),
            'pourcentage_annuel' => round($pourcentage, 2),
            'points_s1' => round($pointsS1, 2),
            'max_s1' => round($maxS1, 2),
            'pourcentage_s1' => $maxS1 > 0 ? round(($pointsS1 / $maxS1) * 100, 2) : 0,
            'points_s2' => round($pointsS2, 2),
            'max_s2' => round($maxS2, 2),
            'pourcentage_s2' => $maxS2 > 0 ? round(($pointsS2 / $maxS2) * 100, 2) : 0,
        ];
    }

    /**
     * Calculer le rang de l'élève dans sa classe
     */
    private function calculerRang(int $eleveId, int $periodeId, float $points): int
    {
        $eleve = Eleve::find($eleveId);
        if (!$eleve) {
            return 0;
        }
        
        $tousEleves = Eleve::where('classe_actuelle_id', $eleve->classe_actuelle_id)
            ->where('statut', 'actif')
            ->get();
        
        $tousPoints = [];
        foreach ($tousEleves as $e) {
            $notes = $this->getNotesEleve($e->id, $periodeId);
            $resultats = $this->calculerResultatsMatieres($notes);
            $totaux = $this->calculerTotaux($resultats);
            $tousPoints[$e->id] = $totaux['total_points'];
        }
        
        arsort($tousPoints);
        
        $rang = 1;
        foreach ($tousPoints as $id => $p) {
            if ($id == $eleveId) {
                return $rang;
            }
            $rang++;
        }
        
        return 0;
    }

    // ============================================
    // MÉTHODES DE DÉCISION ET MENTIONS
    // ============================================

    /**
     * Déterminer la mention selon le pourcentage
     */
    private function determinerMention(float $pourcentage): string
    {
        foreach (self::MENTIONS as $seuil => $mention) {
            if ($pourcentage >= $seuil) {
                return $mention;
            }
        }
        return 'Non classé';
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
        
        return 'Ajourné';
    }

    /**
     * Vérifier si l'élève est éligible au repêchage
     */
    private function verifierEligibleRepêchage(float $pourcentage): bool
    {
        return $pourcentage >= self::SEUIL_REPECHAGE_MIN && $pourcentage <= self::SEUIL_REPECHAGE_MAX;
    }

    // ============================================
    // MÉTHODES DE CONDUITE
    // ============================================

    /**
     * Récupérer la conduite de l'élève
     */
    private function getConduite(int $eleveId, int $periodeId): array
    {
        $conduite = Conduite::where('eleve_id', $eleveId)
            ->where('periode_id', $periodeId)
            ->first();
        
        if ($conduite) {
            return [
                'note' => $conduite->note_conduite,
                'appreciation' => $conduite->appreciation_conduite,
                'remarques' => $conduite->remarques_conduite,
                'appreciation_libelle' => $this->getAppreciationLibelle($conduite->appreciation_conduite),
            ];
        }
        
        return [
            'note' => 20,
            'appreciation' => 'B',
            'remarques' => null,
            'appreciation_libelle' => 'Bien',
        ];
    }

    /**
     * Obtenir le libellé de l'appréciation
     */
    private function getAppreciationLibelle(string $code): string
    {
        return match($code) {
            'A' => 'Excellent',
            'B' => 'Bien',
            'C' => 'Passable',
            'D' => 'Insuffisant',
            default => 'Non défini',
        };
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Obtenir le nom complet de la classe (avec section et option)
     */
    private function getClasseNomComplet($classe): string
    {
        if (!$classe) {
            return 'N/A';
        }
        
        $nom = $classe->nom;
        
        if ($classe->section) {
            $nom .= ' ' . $classe->section->nom_section;
        }
        
        if ($classe->option) {
            $nom .= ' (' . $classe->option->nom_option . ')';
        }
        
        return $nom;
    }

    /**
     * Générer un QR Code de sécurisation
     */
    private function genererQRCode($eleve, $periode, float $pourcentage): array
    {
        // Générer un token unique
        $token = Str::random(32);
        
        // Créer un hash de vérification
        $hash = hash('sha256', $eleve->id . $periode->id . $pourcentage . $token . config('app.key'));
        
        // URL de vérification
        $urlVerification = route('bulletin.verifier', ['hash' => $hash, 'token' => $token]);
        
        // Données à encoder dans le QR Code
        $qrData = [
            'type' => 'bulletin',
            'eleve_id' => $eleve->id,
            'eleve_nom' => $eleve->personne->nom_complet ?? 'N/A',
            'matricule' => $eleve->matricule,
            'periode' => $periode->periode,
            'annee' => $periode->anneeScolaire?->annee,
            'pourcentage' => round($pourcentage, 2),
            'mention' => $this->determinerMention($pourcentage),
            'decision' => $this->determinerDecision($pourcentage),
            'url_verification' => $urlVerification,
            'hash' => $hash,
            'date_emission' => now()->format('Y-m-d H:i:s'),
        ];
        
        // Convertir en JSON pour le QR Code
        $qrTexte = json_encode($qrData, JSON_UNESCAPED_UNICODE);
        
        try {
            // Configuration du QR Code
            $options = new QROptions([
                'version' => 7,
                'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                'eccLevel' => QRCode::ECC_H,
                'scale' => 4,
                'imageBase64' => true,
                'imageTransparent' => false,
                'addQuietzone' => true,
                'quietzoneSize' => 2,
            ]);
            
            $qrcode = new QRCode($options);
            $qrImage = $qrcode->render($qrTexte);
            $qrType = 'json';
            
        } catch (\Exception $e) {
            try {
                // Fallback avec URL uniquement
                $options = new QROptions([
                    'version' => 5,
                    'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                    'eccLevel' => QRCode::ECC_M,
                    'scale' => 4,
                    'imageBase64' => true,
                ]);
                $qrcode = new QRCode($options);
                $qrImage = $qrcode->render($urlVerification);
                $qrType = 'url';
            } catch (\Exception $e) {
                $qrImage = null;
                $qrType = 'none';
                Log::error('Erreur génération QR Code bulletin: ' . $e->getMessage());
            }
        }
        
        return [
            'url' => $urlVerification,
            'hash' => $hash,
            'token' => $token,
            'base64' => $qrImage,
            'type' => $qrType,
            'data' => $qrData,
        ];
    }

    /**
     * Sauvegarder le bulletin en base de données
     */
    private function sauvegarderBulletin(array $bulletin, int $periodeId): void
    {
        try {
            Bulletin::updateOrCreate(
                [
                    'eleve_id' => $bulletin['eleve']['id'],
                    'periode_id' => $periodeId,
                ],
                [
                    'etablissement_id' => $bulletin['eleve']['classe_id'] ? 
                        \App\Models\Classe::find($bulletin['eleve']['classe_id'])?->etablissement_id : null,
                    'numero_bulletin' => 'BUL-' . date('Y') . '-' . $bulletin['eleve']['matricule'] . '-' . Str::random(4),
                    'numero_serie' => 'MINEDU-' . date('Y') . '-' . $bulletin['eleve']['id'],
                    'date_edition' => now(),
                    'statut' => 'brouillon',
                    'total_points' => $bulletin['totaux']['total_points'],
                    'total_maxima' => $bulletin['totaux']['total_maxima'],
                    'pourcentage' => $bulletin['totaux']['pourcentage_annuel'],
                    'place_classe' => $bulletin['rang'],
                    'mention' => $bulletin['mention'],
                    'decision' => $bulletin['decision'],
                    'type_bulletin' => $bulletin['periode']['type'],
                    'type_enseignement' => $this->determinerTypeEnseignement($bulletin['eleve']['classe'] ?? null),
                    'appreciation_generale' => $this->genererAppreciationGenerale($bulletin['totaux']['pourcentage_annuel']),
                    'appreciations_matieres' => json_encode($this->genererAppreciationsMatieres($bulletin['resultats_matieres'])),
                    'qr_code' => $bulletin['qr_code']['url'],
                ]
            );
        } catch (\Exception $e) {
            Log::error('Erreur sauvegarde bulletin', [
                'eleve_id' => $bulletin['eleve']['id'],
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Déterminer le type d'enseignement
     */
    private function determinerTypeEnseignement($classe): string
    {
        if (!$classe) {
            return 'secondaire';
        }
        
        $niveau = $classe->niveau ?? null;
        
        if ($niveau) {
            $categorie = $niveau->categorie ?? '';
            if (str_contains($categorie, 'Maternelle')) return 'maternel';
            if (str_contains($categorie, 'Primaire')) return 'primaire';
        }
        
        return 'secondaire';
    }

    /**
     * Générer une appréciation générale
     */
    private function genererAppreciationGenerale(float $pourcentage): string
    {
        if ($pourcentage >= 80) return 'Excellent travail, félicitations !';
        if ($pourcentage >= 70) return 'Très bon travail, continuez ainsi.';
        if ($pourcentage >= 60) return 'Bon travail, des efforts constants.';
        if ($pourcentage >= 50) return 'Travail satisfaisant, peut mieux faire.';
        if ($pourcentage >= 40) return 'Travail passable, des efforts sont nécessaires.';
        if ($pourcentage >= 30) return 'Travail insuffisant, doit fournir plus d\'efforts.';
        return 'Travail très insuffisant, une aide est nécessaire.';
    }

    /**
     * Générer les appréciations par matière
     */
    private function genererAppreciationsMatieres(array $resultatsMatieres): array
    {
        $appreciations = [];
        
        foreach ($resultatsMatieres as $matiere) {
            $pourcentage = $matiere['pourcentage'];
            
            if ($pourcentage >= 80) $appreciation = 'Excellent';
            elseif ($pourcentage >= 70) $appreciation = 'Très bien';
            elseif ($pourcentage >= 60) $appreciation = 'Bien';
            elseif ($pourcentage >= 50) $appreciation = 'Satisfaisant';
            elseif ($pourcentage >= 40) $appreciation = 'Passable';
            else $appreciation = 'Insuffisant';
            
            $appreciations[$matiere['matiere_nom']] = [
                'note' => $matiere['moyenne'],
                'pourcentage' => $pourcentage,
                'appreciation' => $appreciation,
                'conseils' => $this->genererConseilMatiere($matiere['moyenne']),
            ];
        }
        
        return $appreciations;
    }

    /**
     * Générer un conseil par matière
     */
    private function genererConseilMatiere(float $moyenne): string
    {
        if ($moyenne >= 15) return 'Excellent, continuez ainsi !';
        if ($moyenne >= 12) return 'Très bien, maintenez ce niveau.';
        if ($moyenne >= 10) return 'Bon travail, mais peut mieux faire.';
        if ($moyenne >= 8) return 'Des efforts supplémentaires sont nécessaires.';
        if ($moyenne >= 5) return 'Difficultés importantes, une aide est recommandée.';
        return 'Niveau très faible, un soutien scolaire est indispensable.';
    }
}