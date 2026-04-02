<?php

namespace App\Http\Controllers;

use App\Exports\Finance\FraisExport;
use App\Models\AnneesScolaire;
use App\Models\Classe;
use App\Models\Devise;
use App\Models\Eleve;
use App\Models\Etablissement;
use App\Models\FrScolaire;
use App\Models\Paiement;
use App\Services\PaiementService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class RapportFinanceController extends Controller
{
    protected $paiementService;

    public function __construct(PaiementService $paiementService)
    {
        Log::info('🏁 CONSTRUCTEUR RapportFinanceController EXÉCUTÉ');
        $this->paiementService = $paiementService;
    }

    // ============================================
    // NOUVELLES MÉTHODES AJOUTÉES (SANS ÉCRASER)
    // ============================================

    /**
     * Obtenir l'ID de l'établissement de l'utilisateur connecté
     */
    private function getEtablissementIdFromUser()
    {
        $user = Auth::user();
        
        if (!$user) {
            return null;
        }

        // Super admin voit tout (ou établissement sélectionné en session)
        if ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
            return session('etablissement_id');
        }
        
        // Via personne (admin, direction, etc.)
        if ($user->personne && $user->personne->etablissement_id) {
            return $user->personne->etablissement_id;
        }
        
        // Via enseignant
        if ($user->enseignant && $user->enseignant->etablissement_id) {
            return $user->enseignant->etablissement_id;
        }
        
        // Via élève
        if ($user->eleve && $user->eleve->inscription) {
            return $user->eleve->inscription->etablissement_id;
        }
        
        // Via parent
        if ($user->parent && $user->parent->inscription) {
            return $user->parent->inscription->etablissement_id;
        }
        
        return null;
    }

    /**
     * Obtenir les devises filtrées par établissement
     */
    private function getDevisesDeLEtablissement()
    {
        $etablissementId = $this->getEtablissementIdFromUser();
        
        $query = Devise::where('active', true);
        
        // Si on a un établissement (pas super admin ou super admin avec session)
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        return $query->orderBy('code')->get();
    }

    /**
     * Remplacer toutes les occurrences de Devise::where('active', true)... par cette méthode
     * Note: Cette méthode est un helper, pas un remplacement automatique
     */
    
    public function index(Request $request): View
    {
        Log::info('=== DÉBUT INDEX RAPPORT FINANCE ===');
        Log::info('Utilisateur connecté:', [
            'id' => Auth::id(),
            'email' => Auth::user()?->email,
            'role' => Auth::user()?->role?->code_role
        ]);
        
        $filters = $this->getFilters($request);
        Log::info('Filtres reçus:', $filters);
        
        $activeTab = $request->get('tab', 'dashboard');
        
        // ✅ MODIFIÉ : Utiliser la nouvelle méthode au lieu de Devise::where('active', true)
        $devises = $this->getDevisesDeLEtablissement();
        Log::info('Devises trouvées:', ['count' => $devises->count(), 'codes' => $devises->pluck('code')]);
        
        $commonData = $this->getCommonData();
        $globalData = $this->getGlobalData($filters, $devises);
        
        // Statistiques des élèves par classe
        $statsElevesParClasse = $this->getStatsElevesParClasse();
        Log::info('Stats élèves par classe calculées', ['total' => $statsElevesParClasse['total'] ?? 0]);
        
        // Évolution des paiements par classe
        $evolutionClasses = $this->getEvolutionPaiementsParClasse($filters, $devises);
        
        // Données pour l'histogramme des classes
        $histogrammeClasses = $this->prepareDonneesHistogrammeClasses($statsElevesParClasse);
        
        $globalData['statsElevesParClasse'] = $statsElevesParClasse;
        $globalData['evolutionClasses'] = $evolutionClasses;
        $globalData['histogrammeClasses'] = $histogrammeClasses;
        
        $tabData = $this->getDefaultTabData($filters, $devises);
        $tabData = $this->loadTabData($activeTab, $filters, $devises, $tabData, $request);
        
        Log::info('=== FIN INDEX RAPPORT FINANCE ===');
        
        return view('components.rapports.finance.index', array_merge(
            $commonData,
            $globalData,
            $tabData,
            [
                'activeTab' => $activeTab,
                'etablissementId' => $filters['etablissement_id'],
                'anneeScolaireId' => $filters['annee_scolaire_id'],
                'deviseId' => $filters['devise_id'],
                'devises' => $devises,
                'paiementService' => $this->paiementService,
                'statsElevesParClasse' => $statsElevesParClasse,
                'evolutionClasses' => $evolutionClasses,
                'histogrammeClasses' => $histogrammeClasses,
            ]
        ));
    }

    /**
     * ✅ Préparer les données pour l'histogramme des classes
     */
    private function prepareDonneesHistogrammeClasses(array $statsElevesParClasse): array
    {
        $classesLabels = [];
        $completsData = [];
        $partielsData = [];
        $nonPayesData = [];
        $totalParClasse = [];
        $classesTooltips = [];
        
        $classesData = $statsElevesParClasse['par_classe'] ?? [];
        
        // Trier par taux de complétude décroissant
        $tauxComplet = [];
        foreach ($classesData as $classeNom => $classeStats) {
            $tauxComplet[$classeNom] = $classeStats['total'] > 0 ? ($classeStats['complets'] / $classeStats['total']) * 100 : 0;
        }
        arsort($tauxComplet);
        
        foreach ($tauxComplet as $classeNom => $taux) {
            $classeStats = $classesData[$classeNom];
            $classesLabels[] = Str::limit($classeNom, 25);
            $completsData[] = $classeStats['complets'];
            $partielsData[] = $classeStats['partiels'];
            $nonPayesData[] = $classeStats['non_payes'];
            $totalParClasse[] = $classeStats['total'];
            
            $classesTooltips[] = [
                'nom' => $classeNom,
                'total' => $classeStats['total'],
                'complets' => $classeStats['complets'],
                'partiels' => $classeStats['partiels'],
                'non_payes' => $classeStats['non_payes'],
                'taux_complet' => round(($classeStats['complets'] / $classeStats['total']) * 100, 1),
                'taux_partiel' => round(($classeStats['partiels'] / $classeStats['total']) * 100, 1)
            ];
        }
        
        return [
            'labels' => $classesLabels,
            'complets' => $completsData,
            'partiels' => $partielsData,
            'non_payes' => $nonPayesData,
            'totaux' => $totalParClasse,
            'tooltips' => $classesTooltips
        ];
    }

    /**
     * ✅ Statistiques des élèves par classe
     */
    private function getStatsElevesParClasse(): array
    {
        // FORCER L'ÉCRITURE DANS UN FICHIER SÉPARÉ
        file_put_contents(storage_path('logs/debug_getStats.txt'), 
            date('Y-m-d H:i:s') . " - getStatsElevesParClasse APPELÉE !\n", 
            FILE_APPEND
        );
        
        Log::info('🚨🚨🚨 getStatsElevesParClasse EST APPELÉE ! 🚨🚨🚨');
        Log::info('📊 ===== DÉBUT getStatsElevesParClasse =====');
        
        $eleves = Eleve::with(['classe', 'classe.section', 'classe.option'])
            ->where('statut', 'actif')
            ->get();
        
        $stats = [
            'total' => $eleves->count(),
            'complets' => 0,
            'partiels' => 0,
            'non_payes' => 0,
            'sans_frais' => 0,
            'par_classe' => []
        ];
        
        foreach ($eleves as $eleve) {
            $statut = $this->paiementService->getStatutEleve($eleve->id);
            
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
            
            $classeNom = $eleve->classe->nom ?? 'Sans classe';
            if ($eleve->classe && $eleve->classe->section) {
                $classeNom .= ' (' . $eleve->classe->section->nom_section . ')';
            }
            if ($eleve->classe && $eleve->classe->option) {
                $classeNom .= ' - ' . $eleve->classe->option->nom_option;
            }
            
            if (!isset($stats['par_classe'][$classeNom])) {
                $stats['par_classe'][$classeNom] = [
                    'total' => 0,
                    'complets' => 0,
                    'partiels' => 0,
                    'non_payes' => 0,
                    'sans_frais' => 0,
                    'classe_id' => $eleve->classe->id ?? null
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
        
        Log::info('📊 RÉSULTATS FINAUX', [
            'total_eleves' => $stats['total'],
            'complets' => $stats['complets'],
            'partiels' => $stats['partiels'],
            'non_payes' => $stats['non_payes'],
            'nombre_classes' => count($stats['par_classe']),
        ]);
        
        return $stats;
    }

    /**
     * ✅ Récupérer l'évolution des paiements par classe
     */
    private function getEvolutionPaiementsParClasse(array $filters, $devises)
    {
        Log::info('📊 Récupération évolution paiements par classe');
        
        $periode = (int)($filters['periode'] ?? 30);
        $dateFin = now()->endOfDay();
        $dateDebut = now()->subDays($periode)->startOfDay();
        
        if (!empty($filters['date_debut'])) {
            $dateDebut = \Carbon\Carbon::parse($filters['date_debut'])->startOfDay();
        }
        if (!empty($filters['date_fin'])) {
            $dateFin = \Carbon\Carbon::parse($filters['date_fin'])->endOfDay();
            $periode = $dateDebut->diffInDays($dateFin) + 1;
        }
        
        $classes = Classe::with([
            'eleves' => fn($q) => $q->where('statut', 'actif'),
            'eleves.paiements' => fn($q) => $q->where('statut', '!=', 'annule')
                ->whereBetween('date_paiement', [$dateDebut, $dateFin])
                ->with('devise'),
            'section', 'option'
        ])
        ->whereHas('eleves.paiements', fn($q) => $q->where('statut', '!=', 'annule')
            ->whereBetween('date_paiement', [$dateDebut, $dateFin]))
        ->get();
        
        $labels = [];
        for ($i = 0; $i < $periode; $i++) {
            $labels[] = $dateDebut->copy()->addDays($i)->format('d/m');
        }
        
        $datasets = [];
        $colors = ['#4361ee', '#f72585', '#4cc9f0', '#f8961e', '#90be6d', '#577590', '#d00000', '#ffb703', '#00bbf9', '#9b5de5'];
        
        foreach ($classes as $index => $classe) {
            $nomClasse = $classe->nom;
            if ($classe->section) $nomClasse .= ' (' . $classe->section->nom_section . ')';
            if ($classe->option) $nomClasse .= ' - ' . $classe->option->nom_option;
            
            $data = array_fill(0, $periode, 0);
            $totalPeriode = 0;
            
            foreach ($classe->eleves as $eleve) {
                foreach ($eleve->paiements as $paiement) {
                    $jourIndex = $this->getJourIndex($paiement->date_paiement, $dateDebut);
                    if ($jourIndex !== null && $jourIndex < $periode) {
                        $montant = (float) $paiement->montant_paye;
                        $data[$jourIndex] += $montant;
                        $totalPeriode += $montant;
                    }
                }
            }
            
            if ($totalPeriode > 0) {
                $couleur = $colors[$index % count($colors)];
                $datasets[] = [
                    'label' => $nomClasse,
                    'data' => $data,
                    'borderColor' => $couleur,
                    'backgroundColor' => 'transparent',
                    'borderWidth' => 2,
                    'tension' => 0.3,
                    'pointRadius' => 3,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => $couleur,
                    'fill' => false
                ];
            }
        }
        
        return [
            'labels' => $labels,
            'datasets' => $datasets,
            'hasData' => !empty($datasets)
        ];
    }

    /**
     * ✅ Calculer l'index du jour
     */
    private function getJourIndex($date, $dateDebut)
    {
        if (!$date) return null;
        $dateCarbon = $date instanceof \Carbon\Carbon ? $date : \Carbon\Carbon::parse($date);
        return $dateDebut->diffInDays($dateCarbon);
    }

    private function getGlobalData(array $filters, $devises): array
    {
        Log::info('--- DÉBUT getGlobalData ---');
        
        $paiements = $this->getPaiementsForGraphiques($filters);
        $evolutionData = $this->buildEvolutionMensuelle($paiements, $devises);
        $evolutionPreparee = $this->paiementService->prepareDonneesGraphiqueEvolution($evolutionData, $devises);
        $statistiquesStatuts = $this->paiementService->prepareDonneesGraphiqueStatuts(
            $this->paiementService->getStatistiquesStatuts($paiements)
        );
        
        $derniersPaiements = $this->getDerniersPaiements($filters);
        $paiementsGroupes = $this->paiementService->grouperPaiementsParFrais($derniersPaiements);
        
        return [
            'stats' => $this->getStatistiquesGlobales($filters),
            'graphiques' => [
                'evolution_mensuelle' => $evolutionData,
                'evolution_preparee' => $evolutionPreparee,
                'par_statut' => $statistiquesStatuts,
            ],
            'topEleves' => $this->getTopEleves($filters, $devises),
            'topFrais' => $this->getTopFrais($filters),
            'derniersPaiements' => $derniersPaiements,
            'paiementsGroupes' => $paiementsGroupes,
        ];
    }

    private function getPaiementsForGraphiques(array $filters)
    {
        return Paiement::with('devise')->where('statut', '!=', 'annule')->get();
    }

   private function buildEvolutionMensuelle($paiements, $devises)
{
    if ($paiements->isEmpty()) return collect([]);
    
    return $paiements->filter(fn($p) => $p->date_paiement !== null)
        ->groupBy(fn($p) => $p->date_paiement->format('Y-m'))
        ->map(function($groupe, $mois) use ($devises) {
            return [
                'mois' => $mois,
                'nombre' => $groupe->count(),
                ...collect($devises)->mapWithKeys(fn($d) => [
                    'total_' . strtolower($d->code) => $groupe->where('devise.code', $d->code)->sum('montant_paye')
                ])
            ];
        })
        ->sortBy('mois')
        ->values();
}

    private function getDefaultTabData(array $filters, $devises): array
    {
        return [
            'elevesListe' => $this->getElevesListe($filters),
            'statsEleves' => $this->getStatsEleves($filters, $devises),
            'paiements' => $this->getPaiementsListe($filters),
            'paiementsStats' => $this->getPaiementsStatsForTab($filters),
            'fraisListe' => $this->getFraisListe($filters),
            'statsFrais' => $this->getFraisStatsForTab($filters, $devises),
            'encaissements' => collect([]),
            'tresorerieTotaux' => ['montant' => 0, 'nombre' => 0, 'par_devise' => []],
            'derniersMouvements' => collect([]),
            'periode' => $filters['periode'] ?? 'mois',
            'statsRecouvrement' => $this->getStatsRecouvrement($filters),
            'totalGeneral' => $this->getTotalGeneralRecouvrement($this->getStatsRecouvrement($filters)),
            'totauxParDevise' => ['attendu' => [], 'paye' => [], 'reste' => []],
        ];
    }

    private function getTotalGeneralRecouvrement(array $statsRecouvrement): array
    {
        return $this->calculateTotalGeneralRecouvrement($statsRecouvrement);
    }

    private function loadTabData(string $activeTab, array $filters, $devises, array $tabData, Request $request): array
    {
        return match($activeTab) {
            'eleves' => $this->loadElevesData($filters, $devises, $tabData),
            'paiements' => $this->loadPaiementsData($filters, $tabData),
            'frais' => $this->loadFraisData($filters, $devises, $tabData),
            'tresorerie' => $this->loadTresorerieData($filters, $tabData),
            'recouvrement' => $this->loadRecouvrementData($filters, $tabData),
            'eleve-detail' => $this->loadEleveDetailData($request, $tabData),
            default => $tabData,
        };
    }

    private function loadElevesData(array $filters, $devises, array $tabData): array
    {
        $tabData['elevesListe'] = $this->getElevesListe($filters);
        $tabData['statsEleves'] = $this->getStatsEleves($filters, $devises);
        return $tabData;
    }

    private function loadPaiementsData(array $filters, array $tabData): array
    {
        $tabData['paiements'] = $this->getPaiementsListe($filters);
        $tabData['paiementsStats'] = $this->getPaiementsStatsForTab($filters);
        return $tabData;
    }

    private function loadFraisData(array $filters, $devises, array $tabData): array
    {
        $tabData['fraisListe'] = $this->getFraisListe($filters);
        $tabData['statsFrais'] = $this->getFraisStatsForTab($filters, $devises);
        return $tabData;
    }

    private function loadTresorerieData(array $filters, array $tabData): array
    {
        $encaissements = $this->getEncaissements($filters);
        $tabData['encaissements'] = $encaissements;
        $tabData['periode'] = $filters['periode'] ?? 'mois';
        $tabData['tresorerieTotaux'] = $this->calculateTresorerieTotaux($encaissements);
        $tabData['derniersMouvements'] = $this->getDerniersMouvementsTresorerie($filters);
        return $tabData;
    }

    private function calculateTresorerieTotaux($encaissements): array
    {
        $totaux = ['montant' => 0, 'nombre' => 0, 'par_devise' => []];
        foreach ($encaissements as $groupe) {
            foreach ($groupe as $item) {
                $totaux['montant'] += $item->total;
                $totaux['nombre'] += $item->nombre;
                $code = $item->devise->code ?? 'FC';
                $totaux['par_devise'][$code] = ($totaux['par_devise'][$code] ?? 0) + $item->total;
            }
        }
        return $totaux;
    }

    private function loadRecouvrementData(array $filters, array $tabData): array
    {
        $statsRecouvrement = $this->getStatsRecouvrement($filters);
        $tabData['statsRecouvrement'] = $statsRecouvrement;
        $tabData['totalGeneral'] = $this->calculateTotalGeneralRecouvrement($statsRecouvrement);
        $tabData['totauxParDevise'] = $this->calculateTotauxParDeviseRecouvrement($statsRecouvrement);
        return $tabData;
    }

    /**
     * Calculer les totaux par devise pour le recouvrement
     */
    private function calculateTotauxParDeviseRecouvrement(array $statsRecouvrement): array
    {
        $totaux = ['attendu' => [], 'paye' => [], 'reste' => []];
        foreach ($statsRecouvrement as $stat) {
            if (!isset($stat['frais'])) continue;
            $devise = $stat['frais']->devise->code ?? 'CDF';
            $totaux['attendu'][$devise] = ($totaux['attendu'][$devise] ?? 0) + ($stat['total_attendu'] ?? 0);
            $totaux['paye'][$devise] = ($totaux['paye'][$devise] ?? 0) + ($stat['total_paye'] ?? 0);
            $totaux['reste'][$devise] = ($totaux['reste'][$devise] ?? 0) + ($stat['reste'] ?? 0);
        }
        return $totaux;
    }

    private function calculateTotalGeneralRecouvrement(array $statsRecouvrement): array
    {
        $attendu = $paye = 0;
        foreach ($statsRecouvrement as $stat) {
            $attendu += $stat['total_attendu'] ?? 0;
            $paye += $stat['total_paye'] ?? 0;
        }
        return [
            'attendu' => $attendu,
            'paye' => $paye,
            'reste' => $attendu - $paye,
            'taux' => $attendu > 0 ? round(($paye / $attendu) * 100, 2) : 0
        ];
    }

    private function loadEleveDetailData(Request $request, array $tabData): array
    {
        if ($request->has('eleve_id')) {
            $detail = $this->getEleveDetail($request->get('eleve_id'));
            return array_merge($tabData, $detail);
        }
        return $tabData;
    }

    private function getFilters(Request $request): array
    {
        return [
            'etablissement_id' => $request->get('etablissement_id'),
            'annee_scolaire_id' => $request->get('annee_scolaire_id'),
            'devise_id' => $request->get('devise_id'),
            'classe_id' => $request->get('classe_id'),
            'statut' => $request->get('statut'),
            'frais_id' => $request->get('frais_id'),
            'date_debut' => $request->get('date_debut'),
            'date_fin' => $request->get('date_fin'),
            'search_eleve' => $request->get('search_eleve'),
            'periode' => $request->get('periode', 'mois'),
            'type' => $request->get('type'),
            'type_tranche' => $request->get('type_tranche'),
            'obligatoire' => $request->get('obligatoire'),
            'search' => $request->get('search'),
        ];
    }

    private function getCommonData(): array
    {
        return [
            'etablissements' => Etablissement::where('active', true)->orderBy('nom')->get(),
            'anneesScolaires' => AnneesScolaire::orderBy('date_debut', 'desc')->get(),
            'classes' => Classe::with('niveau', 'section', 'option')->orderBy('nom')->get(),
            'frais' => FrScolaire::where('actif', true)->orderBy('designation')->get(),
        ];
    }

    private function getStatistiquesGlobales(array $filters)
    {
        $paiements = Paiement::with('devise')->where('statut', '!=', 'annule')->get();
        $parDevise = [];
        foreach ($paiements as $p) {
            $code = $p->devise->code ?? 'CDF';
            if (!isset($parDevise[$code])) $parDevise[$code] = ['montant' => 0, 'nombre' => 0];
            $parDevise[$code]['montant'] += $p->montant_paye;
            $parDevise[$code]['nombre']++;
        }
        return [
            'paiements' => ['total' => $paiements->count(), 'par_devise' => $parDevise],
            'eleves' => ['total' => Eleve::where('statut', 'actif')->count()],
        ];
    }

    private function getTopEleves(array $filters, $devises, $limit = 10)
    {
        return Eleve::with(['inscription', 'classe.section', 'classe.option'])
            ->where('statut', 'actif')
            ->get()
            ->map(function($eleve) use ($devises) {
                $totaux = [];
                $frais = FrScolaire::where('actif', true)
                    ->where(fn($q) => $q->where('classe_id', $eleve->classe_actuelle_id)->orWhereNull('classe_id'))
                    ->get();
                
                foreach ($devises as $devise) {
                    $totaux[$devise->code] = 0;
                    foreach ($frais as $f) {
                        $totaux[$devise->code] += Paiement::where('eleve_id', $eleve->id)
                            ->where('frais_id', $f->id)
                            ->whereHas('devise', fn($q) => $q->where('code', $devise->code))
                            ->where('statut', '!=', 'annule')
                            ->sum('montant_paye');
                    }
                }
                
                $eleve->totaux_par_devise = $totaux;
                $eleve->total_general = $this->calculerTotalGeneral($totaux);
                $eleve->paiements_count = Paiement::where('eleve_id', $eleve->id)
                    ->where('statut', '!=', 'annule')->count();
                $eleve->nom_complet = $eleve->inscription->nom_complet_eleve ?? 'N/A';
                $eleve->classe_complete = trim(($eleve->classe->nom ?? '') . ' ' . 
                    ($eleve->classe->section->nom_section ?? '') . ' ' . 
                    ($eleve->classe->option->nom_option ?? '')) ?: 'N/A';
                $eleve->photo_url = $this->getPhotoUrl($eleve);
                $eleve->initiale = strtoupper(substr($eleve->nom_complet, 0, 1));
                return $eleve;
            })
            ->sortByDesc('total_general')
            ->take($limit)
            ->values();
    }

  private function calculerTotalGeneral($totauxParDevise)
{
    $tauxConversion = [
        'USD' => 2850,
        'EUR' => 3100,
        'CDF' => 1,
    ];
    
    $total = 0;
    foreach ($totauxParDevise as $devise => $montant) {
        $taux = $tauxConversion[$devise] ?? 1;
        $total += $montant * $taux;
    }
    
    return $total;
}

    private function getTopFrais(array $filters, $limit = 10)
    {
        return FrScolaire::with(['devise', 'classe', 'classe.section', 'classe.option'])
            ->where('actif', true)
            ->withSum(['paiements' => fn($q) => $q->where('statut', '!=', 'annule')], 'montant_paye')
            ->withCount(['paiements' => fn($q) => $q->where('statut', '!=', 'annule')])
            ->having('paiements_sum_montant_paye', '>', 0)
            ->orderBy('paiements_sum_montant_paye', 'desc')
            ->limit($limit)
            ->get();
    }

    private function getDerniersPaiements(array $filters)
    {
        return Paiement::with(['eleve.inscription', 'eleve.classe.section', 'eleve.classe.option', 'devise', 'frscolaire'])
            ->where('statut', '!=', 'annule')
            ->orderBy('date_paiement', 'desc')
            ->limit(10)
            ->get()
            ->map(fn($p) => $this->enrichirPaiement($p));
    }

    private function getFraisListe(array $filters)
    {
        $query = FrScolaire::with(['classe', 'devise', 'etablissement', 'annees_scolaire', 'classe.section', 'classe.option'])
            ->where('actif', true);
        
        collect(['devise_id', 'classe_id', 'type', 'type_tranche'])->each(fn($f) => 
            $query->when(!empty($filters[$f]), fn($q) => $q->where($f, $filters[$f]))
        );
        
        if (isset($filters['obligatoire']) && $filters['obligatoire'] !== '') {
            $query->where('obligatoire', $filters['obligatoire']);
        }
        
        return $query->orderBy('designation')->paginate(15)
            ->through(fn($f) => tap($f, fn($f) => $f->stats_recouvrement = 
                $this->paiementService->getStatistiquesFrais($f->id, $filters)));
    }

    private function getFraisStatsForTab(array $filters, $devises)
    {
        $frais = FrScolaire::where('actif', true)
            ->when(!empty($filters['devise_id']), fn($q) => $q->where('devise_id', $filters['devise_id']))
            ->get();
        
        return [
            'total_frais' => $frais->count(),
            'montant_total' => $frais->sum('montant'),
            'par_type' => $frais->groupBy('type')->map(fn($i) => ['count' => $i->count(), 'montant' => $i->sum('montant')]),
            'par_tranche' => $frais->groupBy('type_tranche')->filter(fn($v, $k) => !empty($k))
                ->map(fn($i) => ['count' => $i->count(), 'montant' => $i->sum('montant')]),
            'par_devise' => collect($devises)->mapWithKeys(fn($d) => [
                $d->code => $frais->filter(fn($i) => ($i->devise_id == $d->id) || ($i->devise->code ?? null) == $d->code)
                    ->sum('montant')
            ])->filter()->toArray()
        ];
    }

   /**
 * Récupérer la liste des paiements avec filtres et regroupement
 */
private function getPaiementsListe(array $filters)
{
    // Construction de la requête de base
    $query = $this->buildPaiementsBaseQuery($filters);
    
    // Récupération et regroupement des paiements
    $allPaiements = $this->getPaiementsGroupes($query);
    
    // Pagination
    return $this->paginatePaiements($allPaiements);
}

/**
 * Construire la requête de base avec les filtres
 */
private function buildPaiementsBaseQuery(array $filters)
{
    $query = Paiement::with([
            'eleve.inscription', 
            'eleve.classe.section', 
            'eleve.classe.option', 
            'frscolaire', 
            'devise', 
            'etablissement', 
            'annees_scolaire'
        ])
        ->where('statut', '!=', 'annule');
    
    // Filtres simples (champs directs)
    $simpleFilters = ['devise_id', 'statut', 'frais_id'];
    collect($simpleFilters)->each(fn($f) => 
        $query->when(!empty($filters[$f]), fn($q) => $q->where($f, $filters[$f]))
    );
    
    // Filtre par classe (via relation)
    $query->when(!empty($filters['classe_id']), 
        fn($q) => $q->whereHas('eleve', 
            fn($sq) => $sq->where('classe_actuelle_id', $filters['classe_id'])
        )
    );
    
    // Filtres de dates
    $this->applyDateFilters($query, $filters);
    
    return $query;
}

/**
 * Appliquer les filtres de date
 */
private function applyDateFilters($query, array $filters)
{
    $dateFilters = ['date_debut', 'date_fin'];
    collect($dateFilters)->each(fn($d) => 
        $query->when(!empty($filters[$d]), 
            fn($q) => $q->whereDate('date_paiement', 
                $d === 'date_debut' ? '>=' : '<=', 
                $filters[$d]
            )
        )
    );
}

/**
 * Regrouper les paiements par élève + frais
 */
private function getPaiementsGroupes($query)
{
    return $query->get()
        ->groupBy(fn($p) => $this->getGroupeKey($p))
        ->map(fn($groupe) => $this->fusionnerGroupePaiements($groupe))
        ->sortByDesc('date_paiement');
}

/**
 * Générer la clé de groupe pour un paiement
 */
private function getGroupeKey($paiement)
{
    return $paiement->eleve_id . '_' . ($paiement->frais_id ?? 'libre');
}

/**
 * Fusionner un groupe de paiements en un seul
 */
private function fusionnerGroupePaiements($groupe)
{
    $premier = $groupe->first();
    $totalPaye = $groupe->sum('montant_paye');
    $montantFrais = $premier->frscolaire->montant ?? 0;
    $reste = max(0, $montantFrais - $totalPaye);
    
    $p = clone $premier;
    $p->montant_paye = $totalPaye;
    $p->reste_a_payer = $reste;
    $p->statut = $this->determinerStatut($reste, $totalPaye, $premier->statut);
    $p->nombre_paiements = $groupe->count();
    $p->date_paiement = $groupe->max('date_paiement');
    
    return $p;
}

/**
 * Déterminer le statut en fonction du reste et du total payé
 */
private function determinerStatut($reste, $totalPaye, $statutInitial)
{
    if ($reste <= 0) {
        return 'complet';
    }
    if ($totalPaye > 0) {
        return 'partiel';
    }
    return $statutInitial;
}

/**
 * Paginer la collection de paiements
 */
private function paginatePaiements($paiements)
{
    $page = request()->get('page', 1);
    $perPage = 15;
    
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
        $paiements->slice(($page - 1) * $perPage, $perPage)->values(),
        $paiements->count(),
        $perPage,
        $page,
        [
            'path' => request()->url(), 
            'query' => request()->query()
        ]
    );
    
    return $paginator->through(fn($p) => $this->enrichirPaiement($p));
}
    private function enrichirPaiement($paiement)
    {
        if ($paiement->eleve) {
            $paiement->eleve->nom_complet = $paiement->eleve->inscription->nom_complet_eleve ?? 'N/A';
            $classe = $paiement->eleve->classe;
            $paiement->eleve->classe_complete = trim(($classe->nom ?? '') . ' ' . 
                ($classe->section->nom_section ?? '') . ' ' . 
                ($classe->option->nom_option ?? '')) ?: 'N/A';
            $paiement->eleve->photo_url = $this->getPhotoUrl($paiement->eleve);
            $paiement->eleve->initiale = strtoupper(substr($paiement->eleve->nom_complet, 0, 1));
        }
        $paiement->nombre_paiements_affiche = $paiement->nombre_paiements ?? 1;
        return $paiement;
    }

    private function getPaiementsStatsForTab(array $filters)
    {
        $paiements = Paiement::with('devise')->where('statut', '!=', 'annule')
            ->when(!empty($filters['devise_id']), fn($q) => $q->where('devise_id', $filters['devise_id']))
            ->when(!empty($filters['frais_id']), fn($q) => $q->where('frais_id', $filters['frais_id']))
            ->when(!empty($filters['date_debut']), fn($q) => $q->whereDate('date_paiement', '>=', $filters['date_debut']))
            ->when(!empty($filters['date_fin']), fn($q) => $q->whereDate('date_paiement', '<=', $filters['date_fin']))
            ->get();
        
        $parDevise = [];
        $montantTotal = 0;
        foreach ($paiements as $p) {
            $code = $p->devise->code ?? 'CDF';
            if (!isset($parDevise[$code])) $parDevise[$code] = ['nombre' => 0, 'montant' => 0];
            $parDevise[$code]['nombre']++;
            $parDevise[$code]['montant'] += $p->montant_paye;
            $montantTotal += $p->montant_paye;
        }
        
        return [
            'total' => $paiements->count(),
            'montant_total' => $montantTotal,
            'complets' => $paiements->where('statut', 'complet')->count(),
            'partiels' => $paiements->where('statut', 'partiel')->count(),
            'en_retard' => $paiements->where('statut', 'en_retard')->count(),
            'par_devise' => $parDevise,
        ];
    }

    private function getElevesListe(array $filters)
    {
        $query = Eleve::with(['inscription', 'classe.section', 'classe.option'])
            ->where('statut', 'actif')
            ->when(!empty($filters['classe_id']), fn($q) => $q->where('classe_actuelle_id', $filters['classe_id']));
        
        if (!empty($filters['search_eleve'])) {
            $s = $filters['search_eleve'];
            $query->where(fn($q) => $q->where('matricule', 'like', "%$s%")
                ->orWhereHas('inscription', fn($sq) => $sq->where('nom_complet_eleve', 'like', "%$s%")));
        }
        
        return $query->orderBy('id', 'desc')->paginate(15)
            ->through(fn($eleve) => $this->enrichirEleve($eleve, $filters));
    }

    private function enrichirEleve($eleve, $filters)
    {
        $eleve->nom_complet = $eleve->inscription->nom_complet_eleve ?? 'N/A';
        $eleve->nom = $eleve->inscription->nom ?? explode(' ', $eleve->nom_complet)[0] ?? 'N/A';
        $eleve->prenom = $eleve->inscription->prenom ?? 'N/A';
        $eleve->genre = $eleve->inscription->sexe_eleve ?? 'M';
        $eleve->matricule = $eleve->matricule ?? 'N/A';
        $eleve->photo_url = $this->getPhotoUrl($eleve);
        $eleve->initiale = strtoupper(substr($eleve->nom_complet, 0, 1));
        
        $classe = $eleve->classe;
        $eleve->classe_complete = trim(($classe->nom ?? '') . ' ' . 
            ($classe->section->nom_section ?? '') . ' ' . 
            ($classe->option->nom_option ?? '')) ?: 'N/A';
        
        $frais = FrScolaire::where('actif', true)
            ->where(fn($q) => $q->where('classe_id', $eleve->classe_actuelle_id)->orWhereNull('classe_id'))
            ->get();
        
        $totalPaye = 0;
        $paiementsParDevise = [];
        foreach ($frais as $f) {
            $totalPaye += $this->paiementService->getTotalPaye($eleve->id, $f->id);
            $paiements = Paiement::where('eleve_id', $eleve->id)->where('frais_id', $f->id)
                ->where('statut', '!=', 'annule')->with('devise')->get();
            foreach ($paiements as $p) {
                $code = $p->devise->code ?? 'FC';
                $paiementsParDevise[$code] = ($paiementsParDevise[$code] ?? 0) + $p->montant_paye;
            }
        }
        
        $eleve->total_paye = $totalPaye;
        $eleve->paiements_par_devise = $paiementsParDevise;
        $eleve->nb_paiements = Paiement::where('eleve_id', $eleve->id)->where('statut', '!=', 'annule')->count();
        $eleve->dernier_paiement = Paiement::where('eleve_id', $eleve->id)->where('statut', '!=', 'annule')
            ->with('devise')->latest('date_paiement')->first();
        $eleve->devise_principale = !empty($paiementsParDevise) ? array_key_first($paiementsParDevise) : 'FC';
        $eleve->total_attendu = $frais->sum('montant');
        
        return $eleve;
    }

    private function getStatsEleves(array $filters, $devises)
    {
        $paiements = Paiement::with('devise')->where('statut', '!=', 'annule')->get();
        return [
            'total' => Eleve::where('statut', 'actif')->count(),
            'avec_paiements' => Eleve::whereHas('paiements', fn($q) => $q->where('statut', '!=', 'annule'))->count(),
            'en_retard' => Eleve::whereHas('paiements', fn($q) => $q->where('statut', 'en_retard'))->count(),
            'total_paye_par_devise' => collect($devises)->mapWithKeys(fn($d) => [
                $d->code => $paiements->where('devise.code', $d->code)->sum('montant_paye')
            ])->toArray()
        ];
    }

    private function getEncaissements(array $filters)
    {
        return Paiement::with(['devise', 'etablissement'])->where('statut', '!=', 'annule')
            ->when(!empty($filters['date_debut']), fn($q) => $q->whereDate('date_paiement', '>=', $filters['date_debut']))
            ->when(!empty($filters['date_fin']), fn($q) => $q->whereDate('date_paiement', '<=', $filters['date_fin']))
            ->select($this->getGroupByForPeriode($filters['periode'] ?? 'mois'), 'devise_id',
                DB::raw('SUM(montant_paye) as total'), DB::raw('COUNT(*) as nombre'))
            ->groupBy('periode', 'devise_id')
            ->orderBy('periode', 'desc')
            ->get()
            ->groupBy('periode');
    }

    private function getDerniersMouvementsTresorerie(array $filters)
    {
        return Paiement::with(['devise', 'eleve' => fn($q) => $q->with(['inscription', 'classe.section', 'classe.option'])])
            ->where('statut', '!=', 'annule')
            ->orderBy('date_paiement', 'desc')
            ->limit(10)
            ->get()
            ->each(function($m) {
                if ($m->eleve) {
                    $e = $m->eleve;
                    $e->nom_complet = $e->inscription->nom_complet_eleve ?? 'N/A';
                    $e->genre = $e->inscription->sexe_eleve ?? 'M';
                    $e->matricule = $e->matricule ?? 'N/A';
                    $e->photo_url = $this->getPhotoUrl($e);
                    $e->initiale = strtoupper(substr($e->nom_complet, 0, 1));
                    $cl = $e->classe;
                    $e->classe_complete = trim(($cl->nom ?? '') . ' ' . 
                        ($cl->section->nom_section ?? '') . ' ' . 
                        ($cl->option->nom_option ?? '')) ?: 'N/A';
                }
            });
    }

    private function getStatsRecouvrement(array $filters)
    {
        $frais = FrScolaire::with(['classe', 'devise', 'etablissement', 'classe.section', 'classe.option'])
            ->where('actif', true)
            ->when(!empty($filters['classe_id']), fn($q) => $q->where('classe_id', $filters['classe_id']))
            ->orderBy('designation')
            ->get();
        
        return $frais->map(fn($f) => [
            'frais' => $f,
            ...$this->paiementService->getStatistiquesFrais($f->id, $filters)
        ])->toArray();
    }

    private function getPhotoUrl($eleve)
    {
        return $eleve->inscription && $eleve->inscription->photo_path_eleve 
            ? Storage::url($eleve->inscription->photo_path_eleve) 
            : null;
    }

    private function getGroupByForPeriode(string $periode)
    {
        return match($periode) {
            'jour' => DB::raw('DATE(date_paiement) as periode'),
            'semaine' => DB::raw('YEARWEEK(date_paiement) as periode'),
            'mois' => DB::raw('DATE_FORMAT(date_paiement, "%Y-%m") as periode'),
            'trimestre' => DB::raw('CONCAT(YEAR(date_paiement), "-T", QUARTER(date_paiement)) as periode'),
            'annee' => DB::raw('YEAR(date_paiement) as periode'),
            default => DB::raw('DATE_FORMAT(date_paiement, "%Y-%m") as periode'),
        };
    }

    private function getStatutLibelle($statut): string
    {
        return match($statut) {
            'complet' => 'Complet',
            'partiel' => 'Partiel',
            'annule' => 'Annulé',
            'en_retard' => 'En retard',
            default => 'Inconnu',
        };
    }

    private function getEleveDetail($eleveId)
    {
        $eleve = Eleve::with(['inscription', 'classe.section', 'classe.option',
            'paiements' => fn($q) => $q->with(['frscolaire', 'devise', 'etablissement'])->orderBy('date_paiement', 'desc')
        ])->findOrFail($eleveId);
        
        $eleve->nom_complet = $eleve->inscription->nom_complet_eleve ?? 'N/A';
        $cl = $eleve->classe;
        $eleve->classe_complete = trim(($cl->nom ?? '') . ' ' . ($cl->section->nom_section ?? '') . ' ' . ($cl->option->nom_option ?? '')) ?: 'N/A';
        $eleve->photo_url = $this->getPhotoUrl($eleve);
        $eleve->initiale = strtoupper(substr($eleve->nom_complet, 0, 1));
        
        $frais = FrScolaire::where('actif', true)
            ->where(fn($q) => $q->where('classe_id', $eleve->classe_actuelle_id)->orWhereNull('classe_id'))
            ->get();
        
        // ✅ MODIFIÉ : Utiliser la nouvelle méthode au lieu de Devise::where('active', true)
        return [
            'eleveDetail' => $eleve,
            'detailsFrais' => $frais->map(fn($f) => $this->paiementService->getInfosPaiement($eleveId, $f->id))->toArray(),
            'devises' => $this->getDevisesDeLEtablissement()
        ];
    }
    
    // ========== MÉTHODES D'EXPORT ==========
    
    public function exportPdf(Request $request, $type)
    {
        return match($type) {
            'eleves' => $this->exportElevesPdf($request),
            'paiements' => $this->exportPaiementsPdf($request),
            'frais' => $this->exportFraisPdf($request),
            default => abort(404),
        };
    }

    public function exportCsv(Request $request, $type)
    {
        return match($type) {
            'eleves' => $this->exportElevesCsv($request),
            'paiements' => $this->exportPaiementsCsv($request),
            'frais' => $this->exportFraisCsv($request),
            default => abort(404),
        };
    }

    private function exportElevesPdf(Request $request)
    {
        $eleves = $request->has('ids') 
            ? Eleve::whereIn('id', explode(',', $request->ids))->get()
            : $this->getElevesListe($this->getFilters($request));
        
        // ✅ MODIFIÉ : Utiliser la nouvelle méthode au lieu de Devise::where('active', true)
        return Pdf::loadView('pdf.rapports.eleves', [
            'eleves' => $eleves,
            'devises' => $this->getDevisesDeLEtablissement(),
            'filters' => $this->getFilters($request),
            'date' => now()->format('d/m/Y H:i:s')
        ])->setPaper('A4', 'landscape')->download('rapport-eleves-' . date('Ymd-His') . '.pdf');
    }

    private function exportElevesCsv(Request $request)
    {
        $eleves = $request->has('ids')
            ? Eleve::whereIn('id', explode(',', $request->ids))->get()
            : $this->getElevesListe($this->getFilters($request));
        
        $callback = function() use ($eleves) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['Matricule', 'Nom complet', 'Genre', 'Classe', 'Section', 'Option', 'Total payé', 'Devise', 'Nombre paiements', 'Dernier paiement', 'Statut']);
            
            foreach ($eleves as $e) {
                fputcsv($file, [
                    $e->matricule ?? 'N/A',
                    $e->nom_complet ?? 'N/A',
                    $e->genre == 'F' ? 'Fille' : 'Garçon',
                    $e->classe->nom ?? 'N/A',
                    $e->classe->section->nom_section ?? 'N/A',
                    $e->classe->option->nom_option ?? 'N/A',
                    number_format($e->total_paye ?? 0, 0, ',', ' '),
                    $e->devise_principale ?? 'FC',
                    $e->nb_paiements ?? 0,
                    $e->dernier_paiement ? $e->dernier_paiement->date_paiement->format('d/m/Y') . ' ' . 
                        number_format($e->dernier_paiement->montant_paye, 0, ',', ' ') . ' ' . 
                        ($e->dernier_paiement->devise->code ?? 'FC') : '-',
                    $this->getStatutEleveExport($e)
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="eleves-' . date('Y-m-d') . '.csv"',
        ]);
    }

    private function getStatutEleveExport($eleve)
    {
        $att = $eleve->total_attendu ?? 0;
        $paye = $eleve->total_paye ?? 0;
        if ($att == 0) return 'N/A';
        if ($paye >= $att) return 'Complet';
        if ($paye > 0) return 'Partiel';
        return 'Aucun';
    }

    private function getPaiementsFilters(Request $request)
    {
        return [
            'etablissement_id' => $request->get('etablissement_id'),
            'annee_scolaire_id' => $request->get('annee_scolaire_id'),
            'devise_id' => $request->get('devise_id'),
            'statut' => $request->get('statut'),
            'classe_id' => $request->get('classe_id'),
            'frais_id' => $request->get('frais_id'),
            'date_debut' => $request->get('date_debut'),
            'date_fin' => $request->get('date_fin'),
            'montant_min' => $request->get('montant_min'),
            'montant_max' => $request->get('montant_max'),
            'sort_by' => $request->get('sort_by', 'date_paiement'),
            'sort_dir' => $request->get('sort_dir', 'desc'),
        ];
    }

    private function getFraisFilters(Request $request)
    {
        return [
            'etablissement_id' => $request->get('etablissement_id'),
            'annee_scolaire_id' => $request->get('annee_scolaire_id'),
            'devise_id' => $request->get('devise_id'),
            'classe_id' => $request->get('classe_id'),
            'type' => $request->get('type'),
            'type_tranche' => $request->get('type_tranche'),
            'obligatoire' => $request->get('obligatoire'),
            'search' => $request->get('search'),
        ];
    }

    private function buildPaiementsQuery(array $filters)
    {
        $query = Paiement::with(['eleve.inscription', 'eleve.classe.section', 'eleve.classe.option', 'frscolaire', 'devise', 'etablissement', 'annees_scolaire'])
            ->where('statut', '!=', 'annule');
        
        collect(['devise_id', 'statut', 'frais_id'])->each(fn($f) => 
            $query->when(!empty($filters[$f]), fn($q) => $q->where($f, $filters[$f]))
        );
        
        $query->when(!empty($filters['classe_id']), fn($q) => $q->whereHas('eleve', fn($sq) => $sq->where('classe_actuelle_id', $filters['classe_id'])));
        collect(['montant_min', 'montant_max', 'date_debut', 'date_fin'])->each(fn($f) => 
            $query->when(!empty($filters[$f]), fn($q) => $q->where('montant_paye', $f === 'montant_min' ? '>=' : '<=', $filters[$f]))
        );
        collect(['date_debut', 'date_fin'])->each(fn($d) => 
            $query->when(!empty($filters[$d]), fn($q) => $q->whereDate('date_paiement', $d === 'date_debut' ? '>=' : '<=', $filters[$d]))
        );
        
        return $query->orderBy($filters['sort_by'] ?? 'date_paiement', $filters['sort_dir'] ?? 'desc');
    }

    private function buildFraisQuery(array $filters)
    {
        $query = FrScolaire::with(['classe', 'devise', 'etablissement', 'annees_scolaire', 'classe.section', 'classe.option'])
            ->where('actif', true);
        
        collect(['devise_id', 'classe_id', 'type', 'type_tranche'])->each(fn($f) => 
            $query->when(!empty($filters[$f]), fn($q) => $q->where($f, $filters[$f]))
        );
        
        if (isset($filters['obligatoire']) && $filters['obligatoire'] !== '') {
            $query->where('obligatoire', $filters['obligatoire']);
        }
        
        return $query->orderBy('designation');
    }

    private function exportPaiementsPdf(Request $request)
    {
        $paiements = $this->buildPaiementsQuery($this->getPaiementsFilters($request))->get();
        
        // ✅ MODIFIÉ : Utiliser la nouvelle méthode au lieu de Devise::where('active', true)
        return Pdf::loadView('components/rapports/pdf/rapport-financier-preview', [
            'paiements' => $paiements,
            'stats' => ['total' => $paiements->count(), 'montant_total' => $paiements->sum('montant_paye')],
            'devises' => $this->getDevisesDeLEtablissement(),
            'filters' => $request->all(),
            'date' => now()->format('d/m/Y H:i:s')
        ])->setPaper('A4', 'landscape')->download('rapport-paiements-' . date('Ymd-His') . '.pdf');
    }

    private function exportPaiementsCsv(Request $request)
    {
        $paiements = $this->buildPaiementsQuery($this->getPaiementsFilters($request))->get();
        $callback = function() use ($paiements) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['ID', 'Date', 'Élève', 'Matricule', 'Classe', 'Section', 'Option', 'Frais', 'Montant', 'Devise', 'Reste', 'Statut', 'Motif', 'Établissement', 'Année scolaire']);
            
            foreach ($paiements as $p) {
                fputcsv($file, [
                    $p->id,
                    $p->date_paiement->format('d/m/Y H:i'),
                    $p->eleve->inscription->nom_complet_eleve ?? 'N/A',
                    $p->eleve->matricule ?? 'N/A',
                    $p->eleve->classe->nom ?? '',
                    $p->eleve->classe->section->nom_section ?? '',
                    $p->eleve->classe->option->nom_option ?? '',
                    $p->frscolaire->designation ?? 'Paiement libre',
                    $p->montant_paye,
                    $p->devise->code ?? 'CDF',
                    $p->reste_a_payer ?? 0,
                    $this->getStatutLibelle($p->statut),
                    $p->motif ?? '',
                    $p->etablissement->nom ?? '',
                    $p->annees_scolaire->annee ?? '',
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="paiements-' . date('Y-m-d') . '.csv"',
        ]);
    }

    private function exportFraisPdf(Request $request)
    {
        $frais = $this->buildFraisQuery($this->getFraisFilters($request))->get()
            ->each(fn($f) => $f->stats_recouvrement = $this->paiementService->getStatistiquesFrais($f->id, $request->all()));
        
        // ✅ MODIFIÉ : Utiliser la nouvelle méthode au lieu de Devise::where('active', true)
        return Pdf::loadView('pdf.rapports.frais', [
            'frais' => $frais,
            'devises' => $this->getDevisesDeLEtablissement(),
            'filters' => $request->all(),
            'date' => now()->format('d/m/Y H:i:s')
        ])->setPaper('A4', 'portrait')->download('rapport-frais-' . date('Ymd-His') . '.pdf');
    }

    private function exportFraisCsv(Request $request)
    {
        $frais = $this->buildFraisQuery($this->getFraisFilters($request))->get();
        $callback = function() use ($frais) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['ID', 'Désignation', 'Montant', 'Devise', 'Type', 'Obligatoire', 'Classe', 'Section', 'Option', 'Tranche', 'Date début', 'Date fin', 'Établissement', 'Année scolaire']);
            
            foreach ($frais as $f) {
                $cl = $f->classe;
                $classeComplete = trim(($cl->nom ?? 'Toutes') . ' ' . ($cl->section->nom_section ?? '') . ' ' . ($cl->option->nom_option ?? '')) ?: 'Toutes';
                fputcsv($file, [
                    $f->id,
                    $f->designation,
                    $f->montant,
                    $f->devise->code ?? 'CDF',
                    $f->type_libelle ?? $f->type,
                    $f->obligatoire ? 'Oui' : 'Non',
                    $classeComplete,
                    $f->type_tranche_libelle ?? $f->type_tranche,
                    $f->date_debut_tranche ? $f->date_debut_tranche->format('d/m/Y') : '',
                    $f->date_fin_tranche ? $f->date_fin_tranche->format('d/m/Y') : '',
                    $f->etablissement->nom ?? '',
                    $f->annees_scolaire->annee ?? '',
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="frais-' . date('Y-m-d') . '.csv"',
        ]);
    }

    public function printSelectedPaiements(Request $request)
    {
        $ids = $request->get('ids');
        if (empty($ids)) return redirect()->back()->with('error', 'Aucun paiement sélectionné');
        
        $paiements = Paiement::with(['eleve.inscription', 'eleve.classe.section', 'eleve.classe.option', 'frscolaire', 'devise', 'etablissement', 'annees_scolaire'])
            ->whereIn('id', explode(',', $ids))->orderBy('date_paiement', 'desc')->get();
        
        return Pdf::loadView('components.rapports.pdf.paiements-selectionnes-pdf', [
            'paiements' => $paiements,
            'stats' => ['total' => $paiements->count(), 'montant_total' => $paiements->sum('montant_paye')],
            'date' => now()->format('d/m/Y H:i:s')
        ])->setPaper('A4', 'landscape')->download('paiements-selectionnes-' . date('Ymd-His') . '.pdf');
    }

    public function genererRapportAjax(Request $request)
    {
        $ids = $request->get('ids');
        if (empty($ids)) return response()->json(['error' => 'Aucun paiement sélectionné'], 400);
        
        $paiements = Paiement::with(['eleve.inscription', 'eleve.classe.section', 'eleve.classe.option', 'frscolaire', 'devise', 'etablissement', 'annees_scolaire'])
            ->whereIn('id', explode(',', $ids))->orderBy('date_paiement', 'desc')->get();
        
        return view('components.rapports.pdf.rapport-financier-preview', compact('paiements') + [
            'stats' => ['total' => $paiements->count(), 'montant_total' => $paiements->sum('montant_paye')],
            'etablissement' => $paiements->first()->etablissement ?? null,
            'anneeScolaire' => $paiements->first()->annees_scolaire ?? null,
            'filters' => $request->all(),
            'user' => Auth::id()
        ]);
    }

    /**
     * Prévisualiser les paiements sélectionnés dans un modal
     */
    public function previewRapportPdf(Request $request)
    {
        $ids = $request->get('ids');
        if (empty($ids)) {
            return response()->json([
                'success' => false,
                'error' => 'Aucun paiement sélectionné'
            ], 400);
        }
        
        // Récupérer tous les paiements sélectionnés
        $paiements = Paiement::with([
            'eleve.inscription', 
            'eleve.classe.section', 
            'eleve.classe.option', 
            'frscolaire', 
            'devise', 
            'etablissement', 
            'annees_scolaire'
        ])
        ->whereIn('id', explode(',', $ids))
        ->orderBy('date_paiement', 'desc')
        ->get();
        
        // Regrouper les paiements par élève + frais (comme dans l'interface)
        $paiementsGroupes = $this->grouperPaiementsPourPdf($paiements);
        
        // Calculer les stats par devise
        $parDevise = [];
        foreach ($paiementsGroupes as $p) {
            $code = $p->devise->code ?? 'CDF';
            if (!isset($parDevise[$code])) {
                $parDevise[$code] = ['nombre' => 0, 'montant' => 0];
            }
            $parDevise[$code]['nombre']++;
            $parDevise[$code]['montant'] += $p->montant_paye;
        }
        
        // Retourner la vue du modal
        return view('components.rapports.finance.modal-preview', [
            'paiements' => $paiementsGroupes,
            'stats' => [
                'total' => $paiementsGroupes->count(), 
                'montant_total' => $paiementsGroupes->sum('montant_paye'),
                'par_devise' => $parDevise
            ],
            'etablissement' => $paiements->first()->etablissement ?? null,
            'anneeScolaire' => $paiements->first()->annees_scolaire ?? null,
            'filters' => $request->all(),
            'user' => Auth::user(),
            'date' => now()->format('d/m/Y H:i:s'),
            'numeroRapport' => 'RPT-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
            'responsable' => Auth::user()->name ?? Auth::user()->username ?? 'Système'
        ]);
    }

   
/**
 * Télécharger le PDF après prévisualisation
 */
public function telechargerRapportPdf(Request $request)
{
    $ids = $request->get('ids');
    if (empty($ids)) {
        return redirect()->back()->with('error', 'Aucun paiement sélectionné');
    }
    
    // Récupérer tous les paiements sélectionnés
    $paiements = Paiement::with([
        'eleve.inscription', 
        'eleve.classe.section', 
        'eleve.classe.option', 
        'frscolaire', 
        'devise', 
        'etablissement', 
        'annees_scolaire'
    ])
    ->whereIn('id', explode(',', $ids))
    ->orderBy('date_paiement', 'desc')
    ->get();
    
    // ✅ REGROUPER LES PAIEMENTS PAR ÉLÈVE + FRAIS
    $paiementsGroupes = $this->grouperPaiementsPourPdf($paiements);
    
    // Calculer les stats par devise
    $parDevise = [];
    foreach ($paiementsGroupes as $p) {
        $code = $p->devise->code ?? 'CDF';
        if (!isset($parDevise[$code])) {
            $parDevise[$code] = ['nombre' => 0, 'montant' => 0];
        }
        $parDevise[$code]['nombre']++;
        $parDevise[$code]['montant'] += $p->montant_paye;
    }
    
    return Pdf::loadView('components.rapports.pdf.rapport-financier-pdf', [
        'paiements' => $paiementsGroupes, // ✅ Utiliser les paiements groupés
        'stats' => [
            'total' => $paiementsGroupes->count(), 
            'montant_total' => $paiementsGroupes->sum('montant_paye'),
            'par_devise' => $parDevise
        ],
        'etablissement' => $paiements->first()->etablissement ?? null,
        'anneeScolaire' => $paiements->first()->annees_scolaire ?? null,
        'filters' => $request->all(),
        'user' => Auth::user(),
        'date' => now()->format('d/m/Y H:i:s'),
        'numeroRapport' => 'RPT-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
        'responsable' => Auth::user()->name ?? Auth::user()->username ?? 'Système'
    ])
    ->setPaper('A4', 'portrait')
    ->download('rapport-financier-' . date('Ymd-His') . '.pdf');
}

/**
 * Grouper les paiements par élève + frais
 */
private function grouperPaiementsPourPdf($paiements)
{
    // Grouper par élève_id + frais_id
    $groupes = $paiements->groupBy(function($item) {
        return $item->eleve_id . '_' . ($item->frais_id ?? 'libre');
    });
    
    $resultats = collect();
    
    foreach ($groupes as $groupe) {
        $premier = $groupe->first();
        $totalPaye = $groupe->sum('montant_paye');
        $montantFrais = $premier->frscolaire->montant ?? 0;
        $reste = max(0, $montantFrais - $totalPaye);
        
        // Prendre la date du dernier paiement
        $derniereDate = $groupe->max('date_paiement');
        
        // Créer un objet avec les propriétés nécessaires
        $paiementGroupe = (object) [
            'id' => $premier->id,
            'date_paiement' => $derniereDate,
            'eleve' => $premier->eleve,
            'frscolaire' => $premier->frscolaire,
            'devise' => $premier->devise,
            'etablissement' => $premier->etablissement,
            'annees_scolaire' => $premier->annees_scolaire,
            'montant_paye' => $totalPaye,
            'reste_a_payer' => $reste,
            'statut' => $reste <= 0 ? 'complet' : ($totalPaye > 0 ? 'partiel' : $premier->statut),
            'nombre_paiements' => $groupe->count()
        ];
        
        $resultats->push($paiementGroupe);
    }
    
    return $resultats->sortByDesc('date_paiement');
}

   
    public function exporterFraisExcel(Request $request)
    {
        $filters = $this->getFraisFilters($request);
        $frais = $this->buildFraisQuery($filters)->get()
            ->each(fn($f) => $f->stats_recouvrement = $this->paiementService->getStatistiquesFrais($f->id, $filters));
        
        // ✅ MODIFIÉ : Utiliser la nouvelle méthode au lieu de Devise::where('active', true)
        return Excel::download(
            new FraisExport(
                $frais,
                $this->getFraisStatsForTab($filters, $this->getDevisesDeLEtablissement()),
                $filters,
                Etablissement::find($filters['etablissement_id'] ?? 1),
                AnneesScolaire::find($filters['annee_scolaire_id'] ?? 1)
            ),
            'liste_frais_' . date('Y-m-d_His') . '.xlsx'
        );
    }

    public function autocompleteEleves(Request $request)
    {
        $term = $request->get('q', '');
        if (strlen($term) < 2) return response()->json([]);
        
        return Eleve::with(['inscription', 'classe.section', 'classe.option'])
            ->where('statut', 'actif')
            ->where(fn($q) => $q->where('matricule', 'LIKE', "%$term%")
                ->orWhereHas('inscription', fn($sq) => $sq->where('nom_complet_eleve', 'LIKE', "%$term%")))
            ->when($request->filled('etablissement_id'), fn($q) => $q->whereHas('inscription', fn($sq) => $sq->where('etablissement_id', $request->etablissement_id)))
            ->limit(10)
            ->get()
            ->map(fn($e) => [
                'id' => $e->id,
                'matricule' => $e->matricule,
                'nom_complet' => $e->inscription->nom_complet_eleve ?? 'N/A',
                'classe' => trim(($e->classe->nom ?? '') . ' ' . ($e->classe->section->nom_section ?? '') . ' ' . ($e->classe->option->nom_option ?? '')) ?: 'N/A',
                'genre' => $e->inscription->sexe_eleve ?? 'M',
                'avatar_color' => ($e->inscription->sexe_eleve ?? 'M') == 'F' ? 'danger' : 'info',
                'initiale' => strtoupper(substr($e->inscription->nom_complet_eleve ?? '?', 0, 1)),
                'photo_url' => $e->inscription && $e->inscription->photo_path_eleve ? Storage::url($e->inscription->photo_path_eleve) : null,
                'total_paye' => $e->paiements->sum('montant_paye') ?? 0,
                'url_detail' => route('rapports.finance.index', ['tab' => 'eleve-detail', 'eleve_id' => $e->id])
            ]);
    }
}