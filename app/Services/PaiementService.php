<?php
namespace App\Services;

use App\Models\Eleve;
use App\Models\FrScolaire;
use App\Models\Paiement;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaiementService
{
    /**
     * Calculer le statut d'un paiement
     */
    public function getStatutPaiement(int $eleveId, int $fraisId): string
    {
        $frais = FrScolaire::find($fraisId);
        if (!$frais) {
            return 'inconnu';
        }

        $totalPaye = $this->getTotalPaye($eleveId, $fraisId);
        return $totalPaye >= $frais->montant ? 'complet' : 'partiel';
    }

    /**
     * Calculer le reste à payer
     */
    public function getResteAPayer(int $eleveId, int $fraisId): float
    {
        $frais = FrScolaire::find($fraisId);
        if (!$frais) {
            return 0;
        }

        $totalPaye = $this->getTotalPaye($eleveId, $fraisId);
        return max(0, $frais->montant - $totalPaye);
    }

    /**
     * Calculer le total payé pour un frais
     */
    public function getTotalPaye(int $eleveId, int $fraisId): float
    {
        return (float) Paiement::where('eleve_id', $eleveId)
            ->where('frais_id', $fraisId)
            ->where('statut', '!=', 'annule')
            ->sum('montant_paye');
    }

    /**
     * Vérifier si un frais est complètement payé
     */
    public function estFraisComplet(int $eleveId, int $fraisId): bool
    {
        return $this->getStatutPaiement($eleveId, $fraisId) === 'complet';
    }

    /**
     * Obtenir le pourcentage payé
     */
    public function getPourcentagePaye(int $eleveId, int $fraisId): float
    {
        $frais = FrScolaire::find($fraisId);
        if (!$frais || $frais->montant <= 0) {
            return 0;
        }

        $totalPaye = $this->getTotalPaye($eleveId, $fraisId);
        return round(($totalPaye / $frais->montant) * 100, 2);
    }

    /**
     * Obtenir toutes les informations de paiement
     */
    public function getInfosPaiement(int $eleveId, int $fraisId): array
    {
        $frais = FrScolaire::with('devise')->find($fraisId);
        if (!$frais) {
            return [
                'total_paye' => 0,
                'reste_a_payer' => 0,
                'statut' => 'inconnu',
                'pourcentage' => 0,
                'est_complet' => false,
                'montant_frais' => 0,
                'designation_frais' => 'Frais inconnu',
                'devise' => 'FC'
            ];
        }

        $totalPaye = $this->getTotalPaye($eleveId, $fraisId);
        $resteAPayer = max(0, $frais->montant - $totalPaye);
        $statut = $totalPaye >= $frais->montant ? 'complet' : 'partiel';
        $pourcentage = $frais->montant > 0 ? round(($totalPaye / $frais->montant) * 100, 2) : 0;

        $classeNom = $frais->classe->nom ?? 'Toutes classes';
        if ($frais->classe && $frais->classe->option) {
            $classeNom .= ' - ' . $frais->classe->option->nom_option;
        }
        if ($frais->classe && $frais->classe->section) {
            $classeNom .= ' (' . ($frais->classe->section->nom_section ?? $frais->classe->section->nom) . ')';
        }

        return [
            'total_paye' => $totalPaye,
            'reste_a_payer' => $resteAPayer,
            'statut' => $statut,
            'pourcentage' => $pourcentage,
            'est_complet' => $statut === 'complet',
            'montant_frais' => $frais->montant,
            'designation_frais' => $frais->designation,
            'devise' => $frais->devise->code ?? 'FC',
            'classe' => $classeNom,
            'frais_id' => $fraisId,
        ];
    }

    /**
     * Mettre à jour le statut d'un paiement
     */
    public function mettreAJourStatut(Paiement $paiement): Paiement
    {
        if (!$paiement->frais_id) {
            return $paiement;
        }

        $totalPaye = $this->getTotalPaye($paiement->eleve_id, $paiement->frais_id);
        $frais = $paiement->frscolaire;
        
        if (!$frais) {
            return $paiement;
        }

        $montantFrais = (float) $frais->montant;
        $totalPayeFloat = (float) $totalPaye;
        
        $nouveauStatut = $totalPayeFloat >= $montantFrais ? 'complet' : 'partiel';
        $resteCalcule = round(max(0, $montantFrais - $totalPayeFloat), 2);

        $resteActuel = (float) $paiement->reste_a_payer;
        $besoinMiseAJour = $paiement->statut !== $nouveauStatut || abs($resteActuel - $resteCalcule) > 0.01;

        if ($besoinMiseAJour) {
            $paiement->statut = $nouveauStatut;
            $paiement->reste_a_payer = $resteCalcule; 
            $paiement->saveQuietly();
            
            Log::info('Statut paiement mis à jour', [
                'paiement_id' => $paiement->id,
                'nouveau_statut' => $nouveauStatut,
                'reste' => $resteCalcule
            ]);
        }

        return $paiement;
    }

    /**
     * Mettre à jour tous les paiements d'un élève pour un frais
     */
    public function mettreAJourPaiementsPourFrais(int $eleveId, int $fraisId): Collection
    {
        $paiements = Paiement::where('eleve_id', $eleveId)
            ->where('frais_id', $fraisId)
            ->where('statut', '!=', 'annule')
            ->get();

        $totalPaye = $this->getTotalPaye($eleveId, $fraisId);
        $frais = FrScolaire::with('devise')->find($fraisId);
        
        if (!$frais) {
            return $paiements;
        }

        $montantFrais = (float) $frais->montant;
        $totalPayeFloat = (float) $totalPaye;
        $nouveauStatut = $totalPayeFloat >= $montantFrais ? 'complet' : 'partiel';
        $resteCalcule = round(max(0, $montantFrais - $totalPayeFloat), 2);

        foreach ($paiements as $paiement) {
            $resteActuel = (float) $paiement->reste_a_payer;
            if ($paiement->statut !== $nouveauStatut || abs($resteActuel - $resteCalcule) > 0.01) {
                $paiement->statut = $nouveauStatut;
                $paiement->reste_a_payer = $resteCalcule;
                $paiement->saveQuietly();
            }
        }

        Log::info('Paiements mis à jour', [
            'eleve_id' => $eleveId,
            'frais_id' => $fraisId,
            'total_paye' => $totalPayeFloat,
            'statut' => $nouveauStatut,
            'nb_paiements' => $paiements->count()
        ]);

        return $paiements;
    }

    /**
     * Obtenir les statistiques globales
     */
    public function getStatistiquesGlobales(?int $etablissementId = null, ?bool $isSuperAdmin = false): array
    {
        if ($isSuperAdmin) {
            $paiementsQuery = Paiement::with('frscolaire', 'devise', 'frscolaire.classe', 'frscolaire.classe.option', 'frscolaire.classe.section');
            $fraisQuery = FrScolaire::with('classe', 'classe.option', 'classe.section', 'devise')
                ->where('actif', true);
        } elseif ($etablissementId) {
            $paiementsQuery = Paiement::with('frscolaire', 'devise', 'frscolaire.classe', 'frscolaire.classe.option', 'frscolaire.classe.section')
                ->where('etablissement_id', $etablissementId);
            $fraisQuery = FrScolaire::with('classe', 'classe.option', 'classe.section', 'devise')
                ->where('actif', true)
                ->where('etablissement_id', $etablissementId);
        } else {
            return $this->emptyGlobalStats();
        }
        
        $tousPaiements = $paiementsQuery->get();
        $tousFrais = $fraisQuery->get();
        $montantFraisTotal = $tousFrais->sum('montant');
        
        $stats = [
            'total' => $tousPaiements->count(),
            'complets' => 0,
            'partiels' => 0,
            'annules' => 0,
            'en_retard' => 0,
            'par_devise' => [],
            'montant_total' => 0,
            'total_frais' => $tousFrais->count(),
            'frais_complets' => 0,
            'frais_partiels' => 0,
            'montant_total_attendu' => $montantFraisTotal,
            'montant_total_paye' => 0,
            'frais_par_classe' => [],
        ];
        
        $fraisTraites = [];
        $montantPayeTotal = 0;
        
        foreach ($tousPaiements as $paiement) {
            if ($paiement->statut !== 'annule') {
                $stats['montant_total'] += $paiement->montant_paye;
            }
            
            if (!$paiement->frais_id) {
                if (isset($stats[$paiement->statut])) {
                    $stats[$paiement->statut]++;
                }
            } else {
                $key = $paiement->eleve_id . '-' . $paiement->frais_id;
                if (!in_array($key, $fraisTraites)) {
                    $fraisTraites[] = $key;
                    $statut = $this->getStatutPaiement($paiement->eleve_id, $paiement->frais_id);
                    if ($statut === 'complet') {
                        $stats['frais_complets']++;
                    } else {
                        $stats['frais_partiels']++;
                    }
                }
            }
            
            if ($paiement->statut !== 'annule') {
                $deviseCode = $paiement->devise->code ?? 'FC';
                if (!isset($stats['par_devise'][$deviseCode])) {
                    $stats['par_devise'][$deviseCode] = 0;
                }
                $stats['par_devise'][$deviseCode] += $paiement->montant_paye;
                $montantPayeTotal += $paiement->montant_paye;
            }
        }
        
        $fraisParClasse = [];
        foreach ($tousFrais as $frais) {
            $classeNom = $frais->classe->nom ?? 'Toutes classes';
            if ($frais->classe && $frais->classe->option) {
                $classeNom .= ' - ' . $frais->classe->option->nom_option;
            }
            if ($frais->classe && $frais->classe->section) {
                $classeNom .= ' (' . ($frais->classe->section->nom_section ?? $frais->classe->section->nom) . ')';
            }
            
            if (!isset($fraisParClasse[$classeNom])) {
                $fraisParClasse[$classeNom] = ['total' => 0, 'montant_total' => 0];
            }
            $fraisParClasse[$classeNom]['total']++;
            $fraisParClasse[$classeNom]['montant_total'] += $frais->montant;
        }
        
        $stats['frais_par_classe'] = $fraisParClasse;
        $stats['montant_total_paye'] = $montantPayeTotal;
        $stats['pourcentage_global'] = $montantFraisTotal > 0 
            ? round(($montantPayeTotal / $montantFraisTotal) * 100, 1) 
            : 0;
        
        return $stats;
    }

    /**
     * Recalculer tous les statuts
     */
    public function recalculerTousLesStatuts(): array
    {
        $stats = [
            'total_paiements' => 0,
            'paiements_modifies' => 0,
            'erreurs' => []
        ];

        try {
            DB::beginTransaction();

            $paiements = Paiement::with('frscolaire')
                ->whereNotNull('frais_id')
                ->where('statut', '!=', 'annule')
                ->get();

            $stats['total_paiements'] = $paiements->count();
            $groupes = $paiements->groupBy(fn($p) => $p->eleve_id . '-' . $p->frais_id);

            foreach ($groupes as $groupe) {
                try {
                    $premier = $groupe->first();
                    $this->mettreAJourPaiementsPourFrais($premier->eleve_id, $premier->frais_id);
                    $stats['paiements_modifies'] += $groupe->count();
                } catch (\Exception $e) {
                    $stats['erreurs'][] = "Erreur: " . $e->getMessage();
                }
            }

            DB::commit();
            Log::info('Recalcul global terminé', $stats);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur recalcul global', ['error' => $e->getMessage()]);
            $stats['erreurs'][] = "Erreur globale: " . $e->getMessage();
        }

        return $stats;
    }

    /**
     * Obtenir l'historique des paiements
     */
    public function getHistoriquePaiements(int $eleveId, int $fraisId): Collection
    {
        return Paiement::with('devise')
            ->where('eleve_id', $eleveId)
            ->where('frais_id', $fraisId)
            ->where('statut', '!=', 'annule')
            ->orderBy('date_paiement', 'desc')
            ->get();
    }

   /**
 * Obtenir les statistiques d'un frais
 */
public function getStatistiquesFrais(int $fraisId, ?array $filters = []): array
{
    $frais = FrScolaire::with(['classe', 'classe.option', 'classe.section', 'devise'])->find($fraisId);
    if (!$frais) {
        return $this->emptyStats();
    }

    $etablissementId = $filters['etablissement_id'] ?? null;
    $anneeScolaireId = $filters['annee_scolaire_id'] ?? null;

    $classeNom = $frais->classe->nom ?? 'Toutes classes';
    if ($frais->classe && $frais->classe->option) {
        $classeNom .= ' - ' . $frais->classe->option->nom_option;
    }
    if ($frais->classe && $frais->classe->section) {
        $classeNom .= ' (' . ($frais->classe->section->nom_section ?? $frais->classe->section->nom) . ')';
    }

    $elevesQuery = Eleve::where('statut', 'actif')
        ->when($frais->classe_id, fn($q) => $q->where('classe_actuelle_id', $frais->classe_id))
        ->when(!$frais->classe_id, fn($q) => $q->whereNotNull('classe_actuelle_id'));

    if ($etablissementId) {
        $elevesQuery->whereHas('inscription', fn($q) => $q->where('etablissement_id', $etablissementId));
    }
    if ($anneeScolaireId) {
        $elevesQuery->whereHas('inscription', fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId));
    }

    $elevesConcernes = $elevesQuery->count();

    $paiementsQuery = Paiement::where('frais_id', $fraisId)->where('statut', '!=', 'annule');
    if ($etablissementId) {
        $paiementsQuery->where('etablissement_id', $etablissementId);
    }
    if ($anneeScolaireId) {
        $paiementsQuery->where('annee_scolaire_id', $anneeScolaireId);
    }

    $paiements = $paiementsQuery->get();
    $elevesPayeurs = $paiementsQuery->distinct('eleve_id')->count('eleve_id');
    $nbPaiements = $paiements->count();
    $totalPaye = $paiements->sum('montant_paye');
    $totalAttendu = $elevesConcernes * $frais->montant;
    $tauxRecouvrement = $totalAttendu > 0 ? round(($totalPaye / $totalAttendu) * 100, 2) : 0;

    return [
        'frais_id' => $fraisId,
        'designation' => $frais->designation,
        'montant' => $frais->montant,
        'devise' => $frais->devise->code ?? 'CDF',
        'total_eleves' => $elevesConcernes,
        'eleves_payeurs' => $elevesPayeurs,
        'nb_paiements' => $nbPaiements,
        'total_paye' => $totalPaye,
        'total_attendu' => $totalAttendu,
        'reste' => max(0, $totalAttendu - $totalPaye),
        'taux_recouvrement' => $tauxRecouvrement,
        // ✅ AJOUT DE LA LIGNE CI-DESSOUS POUR CORRIGER LE PROBLÈME
        'taux' => $tauxRecouvrement,  // ← AJOUTEZ CETTE LIGNE
        'classe_id' => $frais->classe_id,
        'classe_nom' => $classeNom,
    ];
}

    /**
     * ============================================================
     * MÉTHODES POUR LES STATISTIQUES DES ÉLÈVES PAR CLASSE
     * ============================================================
     */

    /**
     * Déterminer le statut de paiement d'un élève
     * Retourne : 'complet', 'partiel', 'non_paye', 'aucun_frais', 'inconnu'
     */
    public function getStatutEleve(int $eleveId): string
    {
        $eleve = Eleve::with('classe')->find($eleveId);
        if (!$eleve || !$eleve->classe) {
            return 'inconnu';
        }
        
        // Récupérer tous les frais de la classe de l'élève
        $frais = FrScolaire::where('actif', true)
            ->where(function($q) use ($eleve) {
                $q->where('classe_id', $eleve->classe_actuelle_id)
                  ->orWhereNull('classe_id');
            })
            ->get();
        
        if ($frais->isEmpty()) {
            return 'aucun_frais';
        }
        
        $totalPayeGlobal = 0;
        $totalAttenduGlobal = 0;
        $tousComplets = true;
        $auMoinsUnPaye = false;
        
        foreach ($frais as $f) {
            $totalPaye = $this->getTotalPaye($eleveId, $f->id);
            $totalPayeGlobal += $totalPaye;
            $totalAttenduGlobal += $f->montant;
            
            if ($totalPaye < $f->montant) {
                $tousComplets = false;
            }
            
            if ($totalPaye > 0) {
                $auMoinsUnPaye = true;
            }
        }
        
        if (!$auMoinsUnPaye) {
            return 'non_paye';
        }
        
        if ($tousComplets) {
            return 'complet';
        }
        
        return 'partiel';
    }

    /**
     * Obtenir les statistiques des élèves par classe
     */
    public function getStatistiquesElevesParClasse(?int $classeId = null): array
    {
        $query = Eleve::where('statut', 'actif')
            ->with('classe');
        
        if ($classeId) {
            $query->where('classe_actuelle_id', $classeId);
        }
        
        $eleves = $query->get();
        
        $stats = [
            'total' => $eleves->count(),
            'complets' => 0,
            'partiels' => 0,
            'non_payes' => 0,
            'sans_frais' => 0,
            'par_classe' => []
        ];
        
        foreach ($eleves as $eleve) {
            $statut = $this->getStatutEleve($eleve->id);
            
            // Statistiques globales
            switch ($statut) {
                case 'complet':
                    $stats['complets']++;
                    break;
                case 'partiel':
                    $stats['partiels']++;
                    break;
                case 'non_paye':
                    $stats['non_payes']++;
                    break;
                case 'aucun_frais':
                    $stats['sans_frais']++;
                    break;
            }
            
            // Statistiques par classe
            $classeNom = $eleve->classe->nom ?? 'Sans classe';
            if ($eleve->classe && $eleve->classe->section) {
                $classeNom .= ' (' . $eleve->classe->section->nom_section . ')';
            }
            
            if (!isset($stats['par_classe'][$classeNom])) {
                $stats['par_classe'][$classeNom] = [
                    'total' => 0,
                    'complets' => 0,
                    'partiels' => 0,
                    'non_payes' => 0,
                    'sans_frais' => 0,
                    'classe_id' => $eleve->classe->id ?? null,
                    'pourcentage_complet' => 0
                ];
            }
            
            $stats['par_classe'][$classeNom]['total']++;
            
            switch ($statut) {
                case 'complet':
                    $stats['par_classe'][$classeNom]['complets']++;
                    break;
                case 'partiel':
                    $stats['par_classe'][$classeNom]['partiels']++;
                    break;
                case 'non_paye':
                    $stats['par_classe'][$classeNom]['non_payes']++;
                    break;
                case 'aucun_frais':
                    $stats['par_classe'][$classeNom]['sans_frais']++;
                    break;
            }
        }
        
        // Calculer les pourcentages par classe
        foreach ($stats['par_classe'] as &$classe) {
            if ($classe['total'] > 0) {
                $classe['pourcentage_complet'] = round(($classe['complets'] / $classe['total']) * 100, 1);
                $classe['pourcentage_partiel'] = round(($classe['partiels'] / $classe['total']) * 100, 1);
                $classe['pourcentage_non_paye'] = round(($classe['non_payes'] / $classe['total']) * 100, 1);
            }
        }
        
        return $stats;
    }

    /**
     * Préparer les données pour le graphique des statuts des élèves
     */
    public function prepareDonneesGraphiqueEleves(array $statsEleves): array
    {
        $config = [
            'complet' => [
                'couleur' => 'success',
                'bg' => '#28a745',
                'libelle' => 'Complet',
                'icone' => 'check-circle',
                'description' => 'Ont payé tous leurs frais'
            ],
            'partiel' => [
                'couleur' => 'warning',
                'bg' => '#ffc107',
                'libelle' => 'Partiel',
                'icone' => 'clock',
                'description' => 'Ont payé partiellement'
            ],
            'non_paye' => [
                'couleur' => 'danger',
                'bg' => '#dc3545',
                'libelle' => 'Non payé',
                'icone' => 'x-circle',
                'description' => "N'ont encore rien payé"
            ],
            'sans_frais' => [
                'couleur' => 'secondary',
                'bg' => '#6c757d',
                'libelle' => 'Sans frais',
                'icone' => 'help-circle',
                'description' => 'Aucun frais applicable'
            ],
        ];
        
        $labels = [];
        $data = [];
        $colors = [];
        $details = [];
        
        foreach ($config as $statut => $cfg) {
            $count = $statsEleves[$statut] ?? 0;
            if ($count > 0) {
                $labels[] = $cfg['libelle'];
                $data[] = $count;
                $colors[] = $cfg['bg'];
                $details[$statut] = [
                    'count' => $count,
                    'config' => $cfg,
                    'pourcentage' => $statsEleves['total'] > 0 
                        ? round(($count / $statsEleves['total']) * 100, 1) 
                        : 0
                ];
            }
        }
        
        return [
            'labels' => $labels,
            'data' => $data,
            'colors' => $colors,
            'total' => $statsEleves['total'],
            'details' => $details,
            'config' => $config,
            'par_classe' => $statsEleves['par_classe'] ?? []
        ];
    }

    /**
     * Statistiques de répartition par statut (pour les paiements)
     */
    public function getStatistiquesStatuts(Collection $paiements): array
    {
        $fraisTraites = [];
        $statutsFrais = [
            'complet' => 0,
            'partiel' => 0,
            'en_retard' => 0,
            'annule' => 0
        ];
        
        foreach($paiements as $paiement) {
            if($paiement->frais_id) {
                $key = $paiement->eleve_id . '-' . $paiement->frais_id;
                if(!in_array($key, $fraisTraites)) {
                    $fraisTraites[] = $key;
                    $statut = $this->getStatutPaiement($paiement->eleve_id, $paiement->frais_id);
                    if(isset($statutsFrais[$statut])) {
                        $statutsFrais[$statut]++;
                    }
                }
            } else {
                if(isset($statutsFrais[$paiement->statut])) {
                    $statutsFrais[$paiement->statut]++;
                }
            }
        }
        
        return $statutsFrais;
    }

    /**
     * Préparer les données pour le graphique des statuts (paiements)
     */
    public function prepareDonneesGraphiqueStatuts(array $statutsFrais): array
    {
        $statutConfig = [
            'complet' => ['couleur' => 'success', 'bg' => '#28a745', 'libelle' => 'Complet', 'icone' => 'check-circle'],
            'partiel' => ['couleur' => 'warning', 'bg' => '#ffc107', 'libelle' => 'Partiel', 'icone' => 'clock'],
            'en_retard' => ['couleur' => 'danger', 'bg' => '#dc3545', 'libelle' => 'En retard', 'icone' => 'alert-triangle'],
            'annule' => ['couleur' => 'secondary', 'bg' => '#6c757d', 'libelle' => 'Annulé', 'icone' => 'x-circle'],
        ];
        
        $chartLabels = [];
        $chartData = [];
        $chartColors = [];
        $totalStatuts = 0;
        
        foreach($statutsFrais as $statut => $count) {
            if($count > 0 && isset($statutConfig[$statut])) {
                $chartLabels[] = $statutConfig[$statut]['libelle'];
                $chartData[] = $count;
                $chartColors[] = $statutConfig[$statut]['bg'];
                $totalStatuts += $count;
            }
        }
        
        return [
            'labels' => $chartLabels,
            'data' => $chartData,
            'colors' => $chartColors,
            'total' => $totalStatuts,
            'statuts' => $statutsFrais,
            'config' => $statutConfig
        ];
    }

   /**
 * Préparer les données pour le graphique d'évolution
 * ✅ CORRIGÉ : Force la détection des devises même si les valeurs sont faibles
 */
public function prepareDonneesGraphiqueEvolution(Collection $evolutionData, Collection $devises): array
{
    Log::info('prepareDonneesGraphiqueEvolution - Début', [
        'evolutionData_count' => $evolutionData->count(),
        'devises_count' => $devises->count(),
        'devises_codes' => $devises->pluck('code')->toArray()
    ]);
    
    if ($evolutionData->isEmpty()) {
        Log::warning('prepareDonneesGraphiqueEvolution - Aucune donnée');
        return ['hasData' => false, 'labels' => [], 'datasets' => [], 'totaux' => []];
    }
    
    // Afficher les données reçues pour debug
    Log::info('prepareDonneesGraphiqueEvolution - Données reçues', [
        'premier_item' => $evolutionData->first(),
        'tous_items' => $evolutionData->toArray()
    ]);
    
    $chartLabels = $evolutionData->pluck('mois')->toArray();
    sort($chartLabels);
    
    Log::info('prepareDonneesGraphiqueEvolution - Labels', ['labels' => $chartLabels]);
    
    // ✅ FORCER la détection des devises - prendre TOUTES les devises
    $devisesDansDonnees = [];
    
    // Ajouter logique pour détecter les devises dans les clés
    foreach ($evolutionData as $item) {
        foreach ($devises as $devise) {
            $key = 'total_' . strtolower($devise->code);
            // Vérifier si la clé existe dans l'item
            if (array_key_exists($key, $item)) {
                $value = (float) ($item[$key] ?? 0);
                if ($value > 0 && !in_array($devise->code, $devisesDansDonnees)) {
                    $devisesDansDonnees[] = $devise->code;
                    Log::info("Devise {$devise->code} détectée avec valeur {$value}");
                }
            }
        }
    }
    
    // ✅ Si aucune devise détectée mais qu'il y a des devises, prendre la première
    if (empty($devisesDansDonnees) && $devises->isNotEmpty()) {
        Log::warning('Aucune devise détectée avec valeur > 0, utilisation de la première devise');
        $devisesDansDonnees[] = $devises->first()->code;
    }
    
    Log::info('Devises avec données', ['devises' => $devisesDansDonnees]);
    
    $colors = [
        'USD' => ['border' => '#0d6efd', 'bg' => 'rgba(13, 110, 253, 0.1)'],
        'CDF' => ['border' => '#198754', 'bg' => 'rgba(25, 135, 84, 0.1)'],
        'EUR' => ['border' => '#0dcaf0', 'bg' => 'rgba(13, 202, 240, 0.1)'],
        'GBP' => ['border' => '#ffc107', 'bg' => 'rgba(255, 193, 7, 0.1)'],
        'JPY' => ['border' => '#dc3545', 'bg' => 'rgba(220, 53, 69, 0.1)'],
        'CNY' => ['border' => '#6c757d', 'bg' => 'rgba(108, 117, 125, 0.1)'],
        'CAD' => ['border' => '#212529', 'bg' => 'rgba(33, 37, 41, 0.1)'],
        'default' => ['border' => '#6c757d', 'bg' => 'rgba(108, 117, 125, 0.1)']
    ];
    
    $deviseDatasets = [];
    $deviseTotals = [];
    
    foreach ($devisesDansDonnees as $index => $deviseCode) {
        $color = $colors[$deviseCode] ?? $colors['default'];
        $data = [];
        $total = 0;
        
        foreach ($chartLabels as $mois) {
            $item = $evolutionData->firstWhere('mois', $mois);
            $key = 'total_' . strtolower($deviseCode);
            
            // Récupérer la valeur
            $value = 0;
            if ($item && array_key_exists($key, $item)) {
                $value = (float) $item[$key];
            }
            
            $data[] = $value;
            $total += $value;
        }
        
        $deviseDatasets[] = [
            'label' => $deviseCode,
            'data' => $data,
            'borderColor' => $color['border'],
            'backgroundColor' => $color['bg'],
            'borderWidth' => 2,
            'tension' => 0.4,
            'fill' => true,
            'pointBackgroundColor' => $color['border'],
            'pointBorderColor' => '#fff',
            'pointBorderWidth' => 2,
            'pointRadius' => 4,
            'pointHoverRadius' => 6,
            'yAxisID' => 'y-' . strtolower($deviseCode)
        ];
        
        $deviseTotals[$deviseCode] = $total;
    }
    
    Log::info('prepareDonneesGraphiqueEvolution - Résultat', [
        'hasData' => !empty($deviseDatasets),
        'labels_count' => count($chartLabels),
        'datasets_count' => count($deviseDatasets),
        'totaux' => $deviseTotals
    ]);
    
    return [
        'hasData' => !empty($deviseDatasets),
        'labels' => $chartLabels,
        'datasets' => $deviseDatasets,
        'totaux' => $deviseTotals
    ];
}
    /**
     * Regrouper les paiements par élève + frais
     */
    public function grouperPaiementsParFrais(Collection $paiements): Collection
    {
        $paiementsGroupes = collect([]);
        $paiementsVus = [];
        
        foreach($paiements as $paiement) {
            if($paiement->frais_id) {
                $key = $paiement->eleve_id . '-' . $paiement->frais_id;
                if(!in_array($key, $paiementsVus)) {
                    $paiementsVus[] = $key;
                    
                    $paiementsFrais = Paiement::where('eleve_id', $paiement->eleve_id)
                        ->where('frais_id', $paiement->frais_id)
                        ->where('statut', '!=', 'annule')
                        ->get();
                    
                    $paiementGroupe = clone $paiement;
                    $paiementGroupe->montant_paye = $paiementsFrais->sum('montant_paye');
                    $paiementGroupe->nombre_paiements = $paiementsFrais->count();
                    $paiementGroupe->date_paiement = $paiementsFrais->max('date_paiement');
                    $paiementGroupe->statut = $this->getStatutPaiement($paiement->eleve_id, $paiement->frais_id);
                    
                    $paiementsGroupes->push($paiementGroupe);
                }
            } else {
                $paiement->nombre_paiements = 1;
                $paiementsGroupes->push($paiement);
            }
        }
        
        return $paiementsGroupes->sortByDesc('date_paiement');
    }

    /**
     * Couleur Bootstrap pour devise
     */
    public function getCouleurDevise(string $codeDevise): string
    {
        $colorMap = [
            'USD' => 'primary',
            'CDF' => 'success',
            'EUR' => 'info',
            'GBP' => 'warning',
            'JPY' => 'danger',
            'CNY' => 'secondary',
            'CAD' => 'dark',
        ];
        return $colorMap[$codeDevise] ?? 'secondary';
    }

    /**
     * Couleur Bootstrap pour statut
     */
    public function getCouleurStatut(string $statut): string
    {
        $colorMap = [
            'complet' => 'success',
            'partiel' => 'warning',
            'annule' => 'danger',
            'en_retard' => 'secondary',
        ];
        return $colorMap[$statut] ?? 'info';
    }

    private function emptyGlobalStats(): array
    {
        return [
            'total' => 0, 'complets' => 0, 'partiels' => 0, 'annules' => 0, 'en_retard' => 0,
            'par_devise' => [], 'montant_total' => 0, 'total_frais' => 0,
            'frais_complets' => 0, 'frais_partiels' => 0, 'montant_total_attendu' => 0,
            'montant_total_paye' => 0, 'pourcentage_global' => 0, 'frais_par_classe' => [],
        ];
    }

    private function emptyStats(): array
    {
        return [
            'total_eleves' => 0, 'eleves_payeurs' => 0, 'nb_paiements' => 0,
            'total_paye' => 0, 'total_attendu' => 0, 'reste' => 0,
            'taux_recouvrement' => 0, 'designation' => '', 'montant' => 0,
            'devise' => 'CDF', 'classe_id' => null, 'classe_nom' => 'Inconnue',
        ];
    }
  /**
 * Grouper les paiements par (élève + frais) pour les rapports
 */
public function grouperPaiementsPourRapport(Collection $paiements): Collection
{
    if ($paiements->isEmpty()) {
        return collect([]);
    }
    
    return $paiements
        ->groupBy(fn($p) => $p->eleve_id . '_' . ($p->frais_id ?? 'libre'))
        ->map(function($groupe) {
            $premier = $groupe->first();
            $totalPaye = $groupe->sum('montant_paye');
            $montantFrais = $premier->frscolaire->montant ?? 0;
            $reste = max(0, $montantFrais - $totalPaye);
            
            // Créer un objet virtuel
            $p = clone $premier;
            $p->montant_paye = $totalPaye;
            $p->reste_a_payer = $reste;
            $p->nombre_paiements = $groupe->count();
            $p->date_paiement = $groupe->max('date_paiement');
            
            // Déterminer le statut
            if ($reste <= 0) {
                $p->statut = 'Complet';
            } elseif ($totalPaye > 0) {
                $p->statut = 'Partiel';
            } else {
                $p->statut = $premier->statut;
            }
            
            return $p;
        })
        ->sortByDesc('date_paiement')
        ->values();
}
}