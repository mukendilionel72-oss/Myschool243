<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Devise;
use App\Models\Eleve;
use App\Models\Enseignant;
use App\Models\Etablissement;
use App\Models\PaiementSouscription;
use App\Models\Parents;
use App\Models\Plan;
use App\Models\Plateforme;
use App\Models\Souscription;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord du Super Admin
     */
    public function index()
    {
        // Récupérer la plateforme
        $plateforme = Plateforme::first();

        // ✅ Récupérer la devise de base dynamique
        $deviseDefaut = Devise::where('est_devise_base', true)->first();

        // Si aucune devise de base n'est définie, prendre la première devise active
        if (!$deviseDefaut) {
            $deviseDefaut = Devise::where('active', true)->first();
        }

        // Si toujours aucune devise, en créer une par défaut
        if (!$deviseDefaut) {
            $deviseDefaut = new Devise();
            $deviseDefaut->code = 'CDF';
            $deviseDefaut->nom = 'Franc Congolais';
            $deviseDefaut->symbole = 'FC';
            $deviseDefaut->est_devise_base = true;
            $deviseDefaut->active = true;
            $deviseDefaut->taux_change = 1;
        }

        // Log pour débogage
        Log::info('Devise utilisée pour le dashboard', [
            'code' => $deviseDefaut->code,
            'nom' => $deviseDefaut->nom,
            'symbole' => $deviseDefaut->symbole,
            'est_base' => $deviseDefaut->est_devise_base
        ]);

        // ==========================================
        // 1. STATISTIQUES DE BASE
        // ==========================================
        $statsBase = $this->getStatsBase($deviseDefaut);

        // ==========================================
        // 2. STATISTIQUES DES SOUSCRIPTIONS
        // ==========================================
        $statsSouscriptions = $this->getStatsSouscriptions();

        // ==========================================
        // 3. STATISTIQUES FINANCIÈRES
        // ==========================================
        $statsFinancieres = $this->getStatsFinancieres($deviseDefaut);

        // ==========================================
        // 4. DONNÉES POUR GRAPHIQUES
        // ==========================================
        $graphiques = $this->getGraphiquesData($deviseDefaut);

        // ==========================================
        // 5. LISTES ET TABLEAUX
        // ==========================================
        $listes = $this->getListesData($deviseDefaut);

        // ==========================================
        // 6. STATISTIQUES GLOBALES
        // ==========================================
        $statsGlobales = array_merge(
            $statsBase,
            $statsSouscriptions,
            $statsFinancieres,
            $graphiques,
            $listes,
            [
                'devise' => $deviseDefaut,
                'devise_code' => $deviseDefaut->code,
                'devise_symbole' => $deviseDefaut->symbole,
                'plateforme' => $plateforme
            ]
        );

        return view('Home.home-page.Super-admin.dasboard', compact('statsGlobales'));
    }

    /**
     * Récupère les statistiques de base avec devise dynamique
     */
    private function getStatsBase($devise)
    {
        $totalEleves = Eleve::count();
        $totalEnseignants = Enseignant::where('statut', 'actif')->count();
        $totalParents = Parents::count();
        $totalEtablissementsActifs = Etablissement::where('active', true)->count();
        $totalUtilisateurs = Utilisateur::count();

        $caTotal = PaiementSouscription::where('statut', 'reussi')->sum('montant') ?? 0;

        // Calcul des objectifs dynamiques
        $objectifs = $this->calculateObjectives([
            'eleves' => $totalEleves,
            'enseignants' => $totalEnseignants,
            'parents' => $totalParents,
            'etablissements' => $totalEtablissementsActifs,
            'ca' => $caTotal,
            'utilisateurs' => $totalUtilisateurs
        ]);

        return [
            'total_eleves' => $totalEleves,
            'total_enseignants' => $totalEnseignants,
            'total_parents' => $totalParents,
            'total_etablissements_actifs' => $totalEtablissementsActifs,
            'ca_total' => $caTotal,
            'ca_total_format' => number_format($caTotal, 0, ',', ' ') . ' ' . $devise->code,
            'ca_total_millions' => round($caTotal / 1000000, 1),
            'total_utilisateurs' => $totalUtilisateurs,
            'devise_code' => $devise->code,
            'devise_symbole' => $devise->symbole,
            'objectif_eleves' => $objectifs['eleves'],
            'objectif_enseignants' => $objectifs['enseignants'],
            'objectif_parents' => $objectifs['parents'],
            'objectif_etablissements' => $objectifs['etablissements'],
            'objectif_ca' => $objectifs['ca'],
            'objectif_ca_format' => number_format($objectifs['ca'], 0, ',', ' ') . ' ' . $devise->code,
            'objectif_utilisateurs' => $objectifs['utilisateurs'],
            'pourcentage_eleves' => $objectifs['eleves'] > 0 ? round(($totalEleves / $objectifs['eleves']) * 100) : 0,
            'pourcentage_enseignants' => $objectifs['enseignants'] > 0 ? round(($totalEnseignants / $objectifs['enseignants']) * 100) : 0,
            'pourcentage_parents' => $objectifs['parents'] > 0 ? round(($totalParents / $objectifs['parents']) * 100) : 0,
            'pourcentage_etablissements' => $objectifs['etablissements'] > 0 ? round(($totalEtablissementsActifs / $objectifs['etablissements']) * 100) : 0,
            'pourcentage_ca' => $objectifs['ca'] > 0 ? round(($caTotal / $objectifs['ca']) * 100) : 0,
            'repartition_roles' => [
                'eleves' => $totalEleves,
                'parents' => $totalParents,
                'enseignants' => $totalEnseignants,
                'admins' => Utilisateur::whereHas('role', fn($q) => $q->whereIn(
                    'code_role',
                    ['ADMIN_ECOLE', 'DIRECTION', 'SECRETAIRE', 'COMPTABLE', 'CENSEUR', 'PREFET', 'BIBLIOTHECAIRE']
                ))->count(),
                'super_admins' => Utilisateur::whereHas('role', fn($q) => $q->where('code_role', 'SUPER_ADMIN'))->count(),
            ]
        ];
    }

    /**
     * Récupère les statistiques des souscriptions
     */
    private function getStatsSouscriptions()
    {
        $souscriptionsParStatut = [
            'actives' => Souscription::where('statut', 'active')->count(),
            'en_attente' => Souscription::where('statut', 'en_attente')->count(),
            'expirees' => Souscription::where('statut', 'expiree')->count(),
            'suspendues' => Souscription::where('statut', 'suspendue')->count(),
            'periode_essai' => Souscription::where('statut', 'periode_essai')->count(),
        ];

        $souscriptionsParPlan = Plan::withCount('souscriptions')
            ->orderBy('souscriptions_count', 'desc')
            ->get()
            ->map(fn($plan) => [
                'nom' => $plan->nom_plan,
                'total' => $plan->souscriptions_count,
                'couleur' => $plan->couleur_hex ?? '#3454d1'
            ]);

        return [
            'souscriptions' => $souscriptionsParStatut,
            'total_souscriptions' => array_sum($souscriptionsParStatut),
            'souscriptions_par_plan' => $souscriptionsParPlan,
        ];
    }

    /**
     * Récupère les statistiques financières avec devise dynamique
     */
    private function getStatsFinancieres($devise)
    {
        $statuts = ['en_attente', 'reussi', 'echoue', 'rembourse'];
        $paiements = [];

        foreach ($statuts as $statut) {
            $paiements[$statut] = PaiementSouscription::where('statut', $statut)->sum('montant') ?? 0;
        }

        $totalPaiements = array_sum($paiements);

        return [
            'paiements_en_attente' => $paiements['en_attente'],
            'paiements_reussis' => $paiements['reussi'],
            'paiements_echoues' => $paiements['echoue'],
            'paiements_rembourses' => $paiements['rembourse'],
            'total_paiements' => $totalPaiements,
            'pourcentage_en_attente' => $totalPaiements > 0 ? round(($paiements['en_attente'] / $totalPaiements) * 100) : 0,
            'pourcentage_reussis' => $totalPaiements > 0 ? round(($paiements['reussi'] / $totalPaiements) * 100) : 0,
            'pourcentage_echoues' => $totalPaiements > 0 ? round(($paiements['echoue'] / $totalPaiements) * 100) : 0,
            'pourcentage_rembourses' => $totalPaiements > 0 ? round(($paiements['rembourse'] / $totalPaiements) * 100) : 0,
            'paiements_en_attente_format' => number_format($paiements['en_attente'], 0, ',', ' ') . ' ' . $devise->code,
            'paiements_reussis_format' => number_format($paiements['reussi'], 0, ',', ' ') . ' ' . $devise->code,
            'paiements_echoues_format' => number_format($paiements['echoue'], 0, ',', ' ') . ' ' . $devise->code,
            'total_paiements_format' => number_format($totalPaiements, 0, ',', ' ') . ' ' . $devise->code,
        ];
    }

    /**
     * Récupère les données pour les graphiques avec devise dynamique
     */
    private function getGraphiquesData($devise)
    {
        // ==========================================
        // GRAPHIQUE 1: Évolution du chiffre d'affaires
        // ==========================================
        $caParMois = PaiementSouscription::select(
            DB::raw('YEAR(created_at) as annee'),
            DB::raw('MONTH(created_at) as mois'),
            DB::raw('SUM(montant) as total')
        )
            ->where('statut', 'reussi')
            ->groupBy('annee', 'mois')
            ->orderBy('annee', 'asc')
            ->orderBy('mois', 'asc')
            ->get();

        $moisLabels = [];
        $moisData = [];

        foreach ($caParMois as $data) {
            $date = Carbon::createFromDate($data->annee, $data->mois, 1);
            $moisLabels[] = $date->locale('fr')->isoFormat('MMM YYYY');
            $moisData[] = round($data->total, 0);
        }

        // Log pour débogage
        Log::info('=== GRAPHIQUE CA ===', [
            'labels' => $moisLabels,
            'data' => $moisData,
            'devise_code' => $devise->code,
            'total_paiements' => PaiementSouscription::where('statut', 'reussi')->count(),
            'ca_total' => PaiementSouscription::where('statut', 'reussi')->sum('montant')
        ]);

        // ==========================================
        // GRAPHIQUE 2: Répartition des paiements
        // ==========================================
        $repartitionPaiements = [
            'reussis' => PaiementSouscription::where('statut', 'reussi')->sum('montant') ?? 0,
            'en_attente' => PaiementSouscription::where('statut', 'en_attente')->sum('montant') ?? 0,
            'echoues' => PaiementSouscription::where('statut', 'echoue')->sum('montant') ?? 0,
            'rembourses' => PaiementSouscription::where('statut', 'rembourse')->sum('montant') ?? 0,
        ];

        // ==========================================
        // GRAPHIQUE 3: Top plans d'abonnement
        // ==========================================
        $topPlans = Plan::withCount('souscriptions')
            ->orderBy('souscriptions_count', 'desc')
            ->take(5)
            ->get()
            ->map(fn($plan) => [
                'nom' => $plan->nom_plan,
                'total' => $plan->souscriptions_count,
                'couleur' => $plan->couleur_hex ?? '#3454d1'
            ]);

        // ==========================================
        // GRAPHIQUE 4: Types d'établissements
        // ==========================================
        $typesEtablissements = Etablissement::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get()
            ->map(fn($item) => [
                'type' => $item->type,
                'total' => $item->total,
                'libelle' => $this->getTypeLibelle($item->type)
            ]);

        // ==========================================
        // GRAPHIQUE 5: Statuts des souscriptions
        // ==========================================
        $statutsSouscriptions = [
            'actives' => Souscription::where('statut', 'active')->count(),
            'en_attente' => Souscription::where('statut', 'en_attente')->count(),
            'expirees' => Souscription::where('statut', 'expiree')->count(),
            'suspendues' => Souscription::where('statut', 'suspendue')->count(),
            'periode_essai' => Souscription::where('statut', 'periode_essai')->count(),
        ];

        return [
            'graphique_ca_mois' => [
                'labels' => $moisLabels,
                'data' => $moisData,
                'devise_code' => $devise->code,
                'devise_symbole' => $devise->symbole,
                'a_donnees' => count($moisData) > 0
            ],
            'graphique_repartition_paiements' => $repartitionPaiements,
            'graphique_top_plans' => $topPlans,
            'graphique_types_etablissements' => $typesEtablissements,
            'graphique_statuts_souscriptions' => $statutsSouscriptions,
        ];
    }

    /**
     * Récupère les listes et tableaux avec devise dynamique
     */
    private function getListesData($devise)
    {
        // Derniers établissements
        $derniersEtablissements = Etablissement::with('souscription.plan')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($e) => [
                'id' => $e->id,
                'nom' => $e->nom,
                'sigle' => $e->sigle ?? substr($e->nom, 0, 2),
                'ville' => $e->ville ?? 'N/A',
                'plan' => $e->souscription?->plan?->nom_plan ?? 'Aucun plan',
                'date' => $e->created_at?->format('d/m/Y') ?? 'N/A',
                'statut' => $e->souscription?->statut ?? 'actif',
                'logo' => $e->logo_url
            ]);

        // Derniers paiements avec devise dynamique
        $derniersPaiements = PaiementSouscription::with(['facture.souscription.etablissement'])
            ->latest('date_paiement')
            ->take(5)
            ->get()
            ->map(function ($paiement) use ($devise) {
                $config = [
                    'reussi' => ['class' => 'bg-soft-success text-success', 'texte' => 'Réussi'],
                    'en_attente' => ['class' => 'bg-soft-warning text-warning', 'texte' => 'En attente'],
                    'echoue' => ['class' => 'bg-soft-danger text-danger', 'texte' => 'Échoué'],
                    'rembourse' => ['class' => 'bg-soft-info text-info', 'texte' => 'Remboursé'],
                ];

                $statut = $paiement->statut;
                $etablissement = $paiement->facture?->souscription?->etablissement;

                $modes = [
                    'carte_bancaire' => 'Carte bancaire',
                    'virement' => 'Virement',
                    'mobile_money' => 'Mobile Money',
                    'cash' => 'Espèces',
                    'prelevement' => 'Prélèvement'
                ];

                return [
                    'etablissement' => $etablissement?->nom ?? 'N/A',
                    'montant' => number_format($paiement->montant, 0, ',', ' ') . ' ' . $devise->code,
                    'date' => $paiement->date_paiement ? Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i') : ($paiement->created_at?->format('d/m/Y H:i') ?? 'N/A'),
                    'statut' => $config[$statut]['texte'] ?? $statut,
                    'badge_class' => $config[$statut]['class'] ?? 'bg-soft-secondary text-secondary',
                    'reference' => $paiement->reference_paiement ?? 'PAY-' . str_pad($paiement->id, 6, '0', STR_PAD_LEFT),
                    'mode' => $modes[$paiement->mode_paiement] ?? $paiement->mode_paiement ?? 'N/A'
                ];
            });

        // Top établissements par CA avec devise dynamique
        $topEtablissements = Etablissement::with('souscription.plan')
            ->withSum(['factures as ca_total' => fn($q) => $q->where('statut_paiement', 'payee')], 'montant_ttc')
            ->having('ca_total', '>', 0)
            ->orderBy('ca_total', 'desc')
            ->take(3)
            ->get()
            ->map(fn($e, $index) => [
                'nom' => $e->nom,
                'ca' => number_format($e->ca_total, 0, ',', ' ') . ' ' . $devise->code,
                'plan' => $e->souscription?->plan?->nom_plan ?? 'Aucun plan',
                'couleur' => ['#3454d1', '#0d519e', '#1976d2'][$index] ?? '#3454d1'
            ]);

        // Statistiques par type d'établissement
        $statsParType = Etablissement::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get()
            ->map(fn($item) => [
                'type' => $item->type,
                'total' => $item->total,
                'libelle' => $this->getTypeLibelle($item->type)
            ]);

        // Log pour débogage
        Log::info('=== Derniers établissements ===', [
            'data' => $derniersEtablissements->toArray()
        ]);

        Log::info('=== Derniers paiements ===', [
            'data' => $derniersPaiements->toArray(),
            'devise' => $devise->code
        ]);

        return [
            'derniers_etablissements' => $derniersEtablissements,
            'derniers_paiements' => $derniersPaiements,
            'top_etablissements' => $topEtablissements,
            'stats_par_type' => $statsParType,
        ];
    }

    /**
     * Calcule les objectifs dynamiques
     */
    private function calculateObjectives(array $currentValues)
    {
        $objectifs = [];

        foreach ($currentValues as $key => $currentValue) {
            if ($key === 'ca') {
                $max = PaiementSouscription::where('statut', 'reussi')
                    ->select(DB::raw('YEAR(created_at) as annee'), DB::raw('SUM(montant) as total'))
                    ->groupBy('annee')
                    ->orderBy('total', 'desc')
                    ->value('total') ?? $currentValue;
            } else {
                $tables = [
                    'eleves' => 'eleves',
                    'enseignants' => 'enseignants',
                    'parents' => 'parents',
                    'etablissements' => 'etablissements',
                    'utilisateurs' => 'utilisateurs',
                ];

                $table = $tables[$key] ?? null;

                if ($table) {
                    $hasSoftDelete = $this->tableHasColumn($table, 'deleted_at');

                    $query = DB::table($table)
                        ->select(DB::raw('YEAR(created_at) as annee'), DB::raw('count(*) as total'))
                        ->groupBy('annee')
                        ->orderBy('total', 'desc');

                    if ($hasSoftDelete) {
                        $query->whereNull('deleted_at');
                    }

                    $counts = $query->get();
                    $max = $counts->isNotEmpty() ? $counts->first()->total : $currentValue;
                } else {
                    $max = $currentValue;
                }
            }

            $objectifs[$key] = round(max($max, $currentValue) * 1.2);
            if ($objectifs[$key] < 1 && $currentValue > 0) {
                $objectifs[$key] = $currentValue + 1;
            }
        }

        return $objectifs;
    }

    /**
     * Vérifie si une table a une colonne spécifique
     */
    private function tableHasColumn($table, $column)
    {
        try {
            $columns = DB::select("SHOW COLUMNS FROM `{$table}`");
            foreach ($columns as $col) {
                if ($col->Field === $column) {
                    return true;
                }
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Obtenir le libellé du type d'établissement
     */
    private function getTypeLibelle($type)
    {
        return match ($type) {
            'prive' => 'Privé',
            'etatique' => 'Étatique',
            'conventionne' => 'Conventionné',
            'confessionnel' => 'Confessionnel',
            default => $type
        };
    }
}
