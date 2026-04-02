<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Devise;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    // ============================================
    // MÉTHODES DE LECTURE
    // ============================================
    
    public function index(Request $request): View
    {
        $query = Plan::with('devise')->withCount('souscriptions');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom_plan', 'like', "%{$search}%")
                  ->orWhere('code_plan', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('badge_texte', 'like', "%{$search}%")
                  ->orWhereHas('devise', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($request->filled('actif')) $query->where('actif', $request->actif);
        if ($request->filled('visible_public')) $query->where('visible_public', $request->visible_public);
        if ($request->filled('est_populaire')) $query->where('est_populaire', $request->est_populaire);
        if ($request->filled('prix_min')) $query->where('prix_mensuel', '>=', $request->prix_min);
        if ($request->filled('prix_max')) $query->where('prix_mensuel', '<=', $request->prix_max);
        if ($request->filled('devise_id')) $query->where('devise_id', $request->devise_id);
        if ($request->filled('support_niveau')) $query->where('support_niveau', $request->support_niveau);
        
        $sortBy = $request->get('sort_by', 'ordre_affichage');
        $sortDir = $request->get('sort_dir', 'asc');
        $sortableColumns = ['id', 'code_plan', 'nom_plan', 'prix_mensuel', 'prix_annuel', 'ordre_affichage', 'actif', 'est_populaire', 'created_at'];
        
        if (in_array($sortBy, $sortableColumns)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('ordre_affichage', 'asc');
        }
        
        $plans = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total' => Plan::count(),
            'actifs' => Plan::where('actif', true)->count(),
            'inactifs' => Plan::where('actif', false)->count(),
            'populaires' => Plan::where('est_populaire', true)->count(),
            'prix_moyen' => Plan::avg('prix_mensuel'),
            'prix_min' => Plan::min('prix_mensuel'),
            'prix_max' => Plan::max('prix_mensuel'),
            'total_souscriptions' => \App\Models\Souscription::count(),
            'revenu_mensuel' => \App\Models\Souscription::where('statut', 'active')->sum('montant_souscrit'),
        ];
        
        $devises = Devise::all();
        $niveauxSupport = ['standard' => 'Standard', 'prioritaire' => 'Prioritaire', 'dedie' => 'Dédié'];
        
        return view('components/plans/index', compact('plans', 'stats', 'devises', 'niveauxSupport', 'sortBy', 'sortDir'));
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        if (strlen($query) < 2) return response()->json([]);
        
        $plans = Plan::with('devise')
            ->where(function($q) use ($query) {
                $q->where('nom_plan', 'like', "%{$query}%")
                  ->orWhere('code_plan', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->limit(20)
            ->get()
            ->map(function($plan) {
                return [
                    'id' => $plan->id,
                    'text' => $plan->nom_plan . ' - ' . number_format($plan->prix_mensuel, 0, ',', ' ') . ' ' . ($plan->devise->code ?? 'CDF') . '/mois',
                    'nom_plan' => $plan->nom_plan,
                    'code_plan' => $plan->code_plan,
                    'prix_mensuel' => $plan->prix_mensuel,
                    'devise' => $plan->devise->code ?? 'CDF',
                    'actif' => $plan->actif,
                    'est_populaire' => $plan->est_populaire,
                ];
            });
        
        return response()->json($plans);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'total' => Plan::count(),
            'actifs' => Plan::where('actif', true)->count(),
            'inactifs' => Plan::where('actif', false)->count(),
            'populaires' => Plan::where('est_populaire', true)->count(),
            'prix_moyen' => Plan::avg('prix_mensuel'),
        ]);
    }

    /**
     * Récupère les détails d'un plan au format JSON
     * SANS HTML - uniquement les données
     */
    public function show($id): JsonResponse
    {
        $plan = Plan::with(['devise', 'souscriptions.etablissement'])->withCount('souscriptions')->findOrFail($id);
        
        // ✅ Décoder les modules
        $modules = $this->decodeModules($plan->modules_inclus);
        $modesPaiement = $this->decodeModesPaiement($plan->mode_paiement_acceptes);
        
        $souscriptionsActives = $plan->souscriptions()->where('statut', 'active')->count();
        $revenuMensuel = $plan->souscriptions()->where('statut', 'active')->where('mode_paiement', 'mensuel')->sum('montant_souscrit');
        
        $dernieresSouscriptions = $plan->souscriptions()->with('etablissement')->latest()->limit(5)->get()->map(function($s) {
            // ✅ CORRECTION : Convertir le montant en float, gérer null
            $montant = $s->montant_souscrit ?? 0;
            
            return [
                'id' => $s->id,
                'etablissement' => $s->etablissement->nom ?? 'N/A',
                'numero' => $s->numero_souscription,
                'date_debut' => $s->date_debut->format('d/m/Y'),
                'date_fin' => $s->date_fin->format('d/m/Y'),
                'statut' => $s->statut,
                'mode_paiement' => $s->mode_paiement,
                'montant' => number_format((float) $montant, 0, ',', ' '),
                'devise' => $s->devise->code ?? 'CDF',
            ];
        });
        
        // ✅ CORRECTION : S'assurer que le revenu mensuel est un float
        $revenuMensuelFormate = (float) $revenuMensuel;
        
        // ✅ Retourner uniquement les données JSON
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $plan->id,
                'nom_plan' => $plan->nom_plan,
                'code_plan' => $plan->code_plan,
                'description' => $plan->description,
                'prix_mensuel' => $plan->prix_mensuel,
                'prix_annuel' => $plan->prix_annuel,
                'devise' => [
                    'id' => $plan->devise->id,
                    'code' => $plan->devise->code,
                    'nom' => $plan->devise->nom,
                ],
                'couleur_hex' => $plan->couleur_hex ?? '#3454d1',
                'icone' => $plan->icone,
                'badge_texte' => $plan->badge_texte,
                'support_niveau' => $plan->support_niveau,
                'support_niveau_label' => $this->getSupportLabel($plan->support_niveau),
                'actif' => (bool) $plan->actif,
                'est_populaire' => (bool) $plan->est_populaire,
                'visible_public' => (bool) $plan->visible_public,
                'ordre_affichage' => $plan->ordre_affichage,
                'max_eleves' => $plan->max_eleves,
                'max_enseignants' => $plan->max_enseignants,
                'max_classes' => $plan->max_classes,
                'stockage_max_mb' => $plan->stockage_max_mb,
                'periode_essai_jours' => $plan->periode_essai_jours,
                'modules_inclus' => $modules,
                'modes_paiement_acceptes' => $modesPaiement,
                'statistiques' => [
                    'souscriptions_count' => $plan->souscriptions_count,
                    'souscriptions_actives' => $souscriptionsActives,
                    'revenu_mensuel' => $revenuMensuelFormate,
                ],
                'dernieres_souscriptions' => $dernieresSouscriptions,
                'dates' => [
                    'created_at' => $plan->created_at->format('d/m/Y H:i'),
                    'updated_at' => $plan->updated_at->format('d/m/Y H:i'),
                ],
            ]
        ]);
    }

    /**
     * Décode les modules depuis le format stocké en base
     */
    private function decodeModules($modulesData): array
    {
        if (empty($modulesData)) {
            return [];
        }
        
        $modules = [];
        
        if (is_string($modulesData)) {
            $decoded = json_decode($modulesData, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $modules = $decoded;
            } else {
                $modules = [$modulesData];
            }
        } elseif (is_array($modulesData)) {
            $modules = $modulesData;
        }
        
        // Si c'est un tableau associatif avec des catégories, le transformer en liste plate
        if (!empty($modules) && $this->isAssociativeArray($modules)) {
            $flatList = [];
            foreach ($modules as $category => $features) {
                if (is_array($features)) {
                    $flatList = array_merge($flatList, $features);
                } else {
                    $flatList[] = $features;
                }
            }
            return $flatList;
        }
        
        return $modules;
    }
    
    /**
     * Décode les modes de paiement
     */
    private function decodeModesPaiement($modesData): array
    {
        if (empty($modesData)) {
            return [];
        }
        
        if (is_string($modesData)) {
            $decoded = json_decode($modesData, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
            return [$modesData];
        }
        
        return is_array($modesData) ? $modesData : [];
    }
    
    /**
     * Vérifie si un tableau est associatif
     */
    private function isAssociativeArray(array $array): bool
    {
        if (empty($array)) return false;
        return array_keys($array) !== range(0, count($array) - 1);
    }
    
    /**
     * Retourne le libellé du niveau de support
     */
    private function getSupportLabel($niveau): string
    {
        $labels = [
            'standard' => 'Standard',
            'prioritaire' => 'Prioritaire',
            'dedie' => 'Dédié'
        ];
        return $labels[$niveau] ?? 'Standard';
    }

    // ============================================
    // FORMULAIRES
    // ============================================

    public function create(): View
    {
        return view('components/plans/create-plan', [
            'devises' => Devise::all(),
            'niveauxSupport' => ['standard' => 'Standard', 'prioritaire' => 'Prioritaire', 'dedie' => 'Dédié'],
            'modulesDisponibles' => $this->getModulesDisponibles(),
            'modesPaiementDisponibles' => ['carte_bancaire' => 'Carte bancaire', 'mobile_money' => 'Mobile Money', 'virement' => 'Virement', 'cash' => 'Espèces']
        ]);
    }

    public function createMultiple(Request $request): View
    {
        $isEditMode = $request->has('ids');
        $plans = null;
        $firstPlan = null;
        
        if ($isEditMode) {
            $planIds = explode(',', $request->query('ids'));
            $plans = Plan::whereIn('id', $planIds)->with('devise')->get();
            $firstPlan = $plans->first();
        }
        
        return view('components/plans/plan-create-multiple', [
            'devises' => Devise::all(),
            'niveauxSupport' => ['standard' => 'Standard', 'prioritaire' => 'Prioritaire', 'dedie' => 'Dédié'],
            'modulesDisponibles' => $this->getModulesDisponibles(),
            'modesPaiementDisponibles' => ['carte_bancaire' => 'Carte bancaire', 'mobile_money' => 'Mobile Money', 'virement' => 'Virement', 'cash' => 'Espèces'],
            'isEditMode' => $isEditMode,
            'plans' => $plans,
            'firstPlan' => $firstPlan,
            'form_action' => $isEditMode ? route('dashboard.super-admin.plans.update.multiple') : route('dashboard.super-admin.plans.store.multiple'),
            'form_method' => $isEditMode ? 'PUT' : 'POST',
        ]);
    }

    public function edit($id): View
    {
        $plan = Plan::findOrFail($id);
        
        return view('components/plans/edit-plan', [
            'plan' => $plan,
            'devises' => Devise::all(),
            'niveauxSupport' => ['standard' => 'Standard', 'prioritaire' => 'Prioritaire', 'dedie' => 'Dédié'],
            'modulesInclus' => $this->decodeModules($plan->modules_inclus),
            'modesPaiementAcceptes' => $this->decodeModesPaiement($plan->mode_paiement_acceptes),
            'modulesDisponibles' => $this->getModulesDisponibles(),
            'modesPaiementDisponibles' => ['carte_bancaire' => 'Carte bancaire', 'mobile_money' => 'Mobile Money', 'virement' => 'Virement', 'cash' => 'Espèces']
        ]);
    }

    public function editMultiple(Request $request): View
    {
        $ids = $request->query('ids');
        $planIds = explode(',', $ids);
        
        $plans = Plan::whereIn('id', $planIds)->with('devise')->get();
        $devises = Devise::all();
        $niveauxSupport = [
            'standard' => 'Standard',
            'prioritaire' => 'Prioritaire',
            'dedie' => 'Dédié'
        ];
        
        $modulesDisponibles = $this->getModulesDisponibles();
        $modesPaiementDisponibles = [
            'carte_bancaire' => 'Carte bancaire',
            'mobile_money' => 'Mobile Money',
            'virement' => 'Virement bancaire',
            'cash' => 'Espèces'
        ];
        
        return view('components/plans/plan-create-multiple', [
            'devises' => $devises,
            'niveauxSupport' => $niveauxSupport,
            'modulesDisponibles' => $modulesDisponibles,
            'modesPaiementDisponibles' => $modesPaiementDisponibles,
            'isEditMode' => true,
            'isMassEdit' => true,
            'plans' => $plans,
            'firstPlan' => $plans->first(),
            'form_action' => route('dashboard.super-admin.plans.update.multiple'),
            'form_method' => 'PUT',
        ]);
    }

    /**
     * Récupère tous les modules disponibles
     */
    private function getModulesDisponibles(): array
    {
        return [
            'etablissements' => [
                'nom' => '🏛️ Établissements',
                'fonctionnalites' => [
                    'creation' => 'Création d\'établissements',
                    'modification' => 'Modification des informations',
                    'gestion_active' => 'Activation/Désactivation',
                    'documents' => 'Gestion des documents (logo, agrément)',
                    'statistiques' => 'Statistiques par établissement'
                ]
            ],
            'annees_scolaires' => [
                'nom' => '📅 Années scolaires',
                'fonctionnalites' => [
                    'creation' => 'Création d\'années scolaires',
                    'gestion_statut' => 'Gestion du statut (planifiée, en cours, terminée)',
                    'dates' => 'Gestion des dates (début, fin, limites)',
                    'cloture' => 'Clôture et archivage'
                ]
            ],
            'periodes' => [
                'nom' => '📆 Périodes scolaires',
                'fonctionnalites' => [
                    'trimestres' => 'Gestion des trimestres',
                    'semestres' => 'Gestion des semestres',
                    'periodes' => 'Gestion des périodes',
                    'dates_limites' => 'Gestion des dates limites'
                ]
            ],
            'structure_pedagogique' => [
                'nom' => '📐 Structure pédagogique',
                'fonctionnalites' => [
                    'niveaux' => 'Gestion des niveaux',
                    'sections' => 'Gestion des sections',
                    'options' => 'Gestion des options',
                    'classes' => 'Gestion des classes'
                ]
            ],
            'personnes' => [
                'nom' => '👥 Gestion des personnes',
                'fonctionnalites' => [
                    'eleves' => 'Gestion complète des élèves',
                    'parents' => 'Gestion des parents et tuteurs',
                    'enseignants' => 'Gestion des enseignants',
                    'administratifs' => 'Gestion du personnel administratif'
                ]
            ],
            'inscriptions' => [
                'nom' => '📝 Inscriptions',
                'fonctionnalites' => [
                    'preinscription' => 'Pré-inscription en ligne',
                    'inscription_complete' => 'Inscription complète',
                    'documents' => 'Upload des documents',
                    'validation' => 'Validation administrative',
                    'paiement_frais' => 'Paiement des frais d\'inscription',
                    'matricule' => 'Génération automatique du matricule'
                ]
            ],
            'matieres_cours' => [
                'nom' => '📖 Matières et cours',
                'fonctionnalites' => [
                    'matieres' => 'Gestion des matières',
                    'cours' => 'Affectation des cours',
                    'emploi_temps' => 'Gestion de l\'emploi du temps',
                    'salles' => 'Gestion des salles'
                ]
            ],
            'notes_evaluations' => [
                'nom' => '📊 Notes et évaluations',
                'fonctionnalites' => [
                    'types_evaluations' => 'Configuration des types d\'évaluations',
                    'saisie_notes' => 'Saisie des notes',
                    'calcul_moyennes' => 'Calcul des moyennes',
                    'import_excel' => 'Import Excel',
                    'graphiques' => 'Graphiques de progression',
                    'alertes' => 'Alertes notes insuffisantes',
                    'analyse' => 'Analyse comparative'
                ]
            ],
            'bulletins' => [
                'nom' => '📋 Bulletins',
                'fonctionnalites' => [
                    'consultation' => 'Consultation des bulletins',
                    'impression_pdf' => 'Impression PDF',
                    'envoi_email' => 'Envoi par email',
                    'graphiques' => 'Graphiques d\'évolution',
                    'export_excel' => 'Export Excel',
                    'historique' => 'Historique des bulletins',
                    'personnalisation' => 'Personnalisation du modèle'
                ]
            ],
            'presences' => [
                'nom' => '⏰ Présences',
                'fonctionnalites' => [
                    'appel_manuel' => 'Appel quotidien',
                    'appel_par_cours' => 'Appel par cours',
                    'justification' => 'Justification en ligne',
                    'notifications' => 'Notifications absence',
                    'statistiques' => 'Statistiques d\'absences',
                    'export' => 'Export relevé d\'absences'
                ]
            ],
            'finance' => [
                'nom' => '💰 Finance',
                'fonctionnalites' => [
                    'devises' => 'Gestion des devises',
                    'frais' => 'Configuration des frais',
                    'paiements_especes' => 'Paiements en espèces',
                    'mobile_money' => 'Paiements Mobile Money',
                    'carte_bancaire' => 'Paiements par carte',
                    'recus_pdf' => 'Génération de reçus',
                    'relances' => 'Relances automatiques',
                    'rapports' => 'Rapports financiers',
                    'export_comptable' => 'Export comptable'
                ]
            ],
            'communication' => [
                'nom' => '📢 Communication',
                'fonctionnalites' => [
                    'directions' => 'Gestion des directions',
                    'messages' => 'Messagerie interne',
                    'echanges' => 'Historique des échanges',
                    'accuses' => 'Accusés de réception',
                    'annonces' => 'Annonces générales',
                    'pieces_jointes' => 'Pièces jointes',
                    'notifications_sms' => 'Notifications SMS',
                    'notifications_email' => 'Notifications Email'
                ]
            ],
            'roles_permissions' => [
                'nom' => '🔐 Rôles et permissions',
                'fonctionnalites' => [
                    'roles' => 'Gestion des rôles',
                    'permissions' => 'Gestion des permissions',
                    'assignation' => 'Assignation des rôles',
                    'gestion_acces' => 'Gestion des accès'
                ]
            ],
            'utilisateurs' => [
                'nom' => '👤 Utilisateurs',
                'fonctionnalites' => [
                    'creation' => 'Création de comptes',
                    'gestion' => 'Gestion des utilisateurs',
                    'connexions' => 'Suivi des connexions',
                    'profil' => 'Gestion des profils',
                    'mot_de_passe' => 'Gestion des mots de passe'
                ]
            ],
            'transport' => [
                'nom' => '🚌 Transport scolaire',
                'fonctionnalites' => [
                    'lignes' => 'Gestion des lignes',
                    'inscription' => 'Inscription transport',
                    'gps' => 'Suivi GPS',
                    'alertes' => 'Alertes de retard',
                    'facturation' => 'Facturation transport'
                ]
            ],
            'cantine' => [
                'nom' => '🍽️ Cantine',
                'fonctionnalites' => [
                    'menus' => 'Menus hebdomadaires',
                    'reservations' => 'Réservation repas',
                    'credit' => 'Crédit cantine',
                    'restrictions' => 'Restrictions alimentaires',
                    'statistiques' => 'Statistiques de consommation'
                ]
            ],
            'bibliotheque' => [
                'nom' => '📚 Bibliothèque',
                'fonctionnalites' => [
                    'catalogue' => 'Catalogue de livres',
                    'emprunts' => 'Gestion des emprunts',
                    'retours' => 'Gestion des retours',
                    'alertes' => 'Alertes de retard',
                    'qr_code' => 'QR Code livres',
                    'statistiques' => 'Statistiques de lecture'
                ]
            ],
            'statistiques_avancees' => [
                'nom' => '📊 Statistiques avancées',
                'fonctionnalites' => [
                    'dashboard' => 'Tableau de bord avancé',
                    'taux_reussite' => 'Taux de réussite',
                    'evolution' => 'Évolution des effectifs',
                    'projections' => 'Projections financières',
                    'benchmark' => 'Benchmark entre classes',
                    'export' => 'Export des données'
                ]
            ],
            'saas' => [
                'nom' => '☁️ Gestion SAAS',
                'fonctionnalites' => [
                    'plans' => 'Gestion des plans',
                    'souscriptions' => 'Gestion des souscriptions',
                    'factures' => 'Facturation',
                    'paiements' => 'Paiements en ligne',
                    'coupons' => 'Gestion des coupons',
                    'statistiques_saas' => 'Statistiques SAAS'
                ]
            ]
        ];
    }

    // ============================================
    // MÉTHODES CRUD
    // ============================================

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'code_plan' => 'required|string|unique:plans,code_plan|max:50',
            'nom_plan' => 'required|string|max:100',
            'prix_mensuel' => 'required|numeric|min:0',
            'devise_id' => 'required|exists:devises,id',
            'support_niveau' => 'required|in:standard,prioritaire,dedie',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $data = $request->all();
            $data['actif'] = $request->has('actif') ? (bool)$request->actif : true;
            $data['visible_public'] = $request->has('visible_public') ? (bool)$request->visible_public : true;
            $data['est_populaire'] = $request->has('est_populaire') ? (bool)$request->est_populaire : false;
            $data['modules_inclus'] = $request->has('modules_inclus') ? json_encode($request->modules_inclus) : null;
            $data['mode_paiement_acceptes'] = $request->has('mode_paiement_acceptes') ? json_encode($request->mode_paiement_acceptes) : null;
            
            Plan::create($data);
            return redirect()->route('dashboard.super-admin.plans.index')->with('success', 'Plan créé avec succès');
        } catch (\Exception $e) {
            Log::error('Erreur création plan', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Erreur lors de la création')->withInput();
        }
    }

    public function storeMultiple(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'plans' => 'required|array|min:1',
            'plans.*.code_plan' => 'required|string|unique:plans,code_plan|max:50',
            'plans.*.nom_plan' => 'required|string|max:100',
            'plans.*.prix_mensuel' => 'required|numeric|min:0',
            'plans.*.devise_id' => 'required|exists:devises,id',
            'plans.*.support_niveau' => 'required|in:standard,prioritaire,dedie',
        ]);

        if ($validator->fails()) {
            Log::error('❌ Erreur validation storeMultiple', [
                'errors' => $validator->errors()->toArray(),
                'data' => $request->all()
            ]);
            return response()->json(['success' => false, 'message' => 'Erreur de validation', 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        
        try {
            $batchId = 'PLANS-BATCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            $plans = [];
            
            foreach ($request->plans as $index => $planData) {
                Log::info('📦 Plan data reçu - Index ' . $index, [
                    'nom_plan' => $planData['nom_plan'] ?? 'N/A',
                    'code_plan' => $planData['code_plan'] ?? 'N/A',
                    'modules_inclus_raw' => $planData['modules_inclus'] ?? 'null',
                ]);
                
                if (isset($planData['modules_inclus'])) {
                    $modulesRaw = $planData['modules_inclus'];
                    if (is_string($modulesRaw)) {
                        json_decode($modulesRaw);
                        if (json_last_error() === JSON_ERROR_NONE) {
                            $planData['modules_inclus'] = $modulesRaw;
                        } else {
                            $planData['modules_inclus'] = json_encode($modulesRaw);
                        }
                    } elseif (is_array($modulesRaw)) {
                        $planData['modules_inclus'] = json_encode($modulesRaw);
                    } else {
                        $planData['modules_inclus'] = null;
                    }
                } else {
                    $planData['modules_inclus'] = null;
                }
                
                if (isset($planData['mode_paiement_acceptes'])) {
                    $modeRaw = $planData['mode_paiement_acceptes'];
                    if (is_string($modeRaw)) {
                        json_decode($modeRaw);
                        if (json_last_error() === JSON_ERROR_NONE) {
                            $planData['mode_paiement_acceptes'] = $modeRaw;
                        } else {
                            $planData['mode_paiement_acceptes'] = json_encode($modeRaw);
                        }
                    } elseif (is_array($modeRaw)) {
                        $planData['mode_paiement_acceptes'] = json_encode($modeRaw);
                    } else {
                        $planData['mode_paiement_acceptes'] = null;
                    }
                } else {
                    $planData['mode_paiement_acceptes'] = null;
                }
                
                $planData['actif'] = isset($planData['actif']) ? (bool)$planData['actif'] : true;
                $planData['visible_public'] = isset($planData['visible_public']) ? (bool)$planData['visible_public'] : true;
                $planData['est_populaire'] = isset($planData['est_populaire']) ? (bool)$planData['est_populaire'] : false;
                $planData['batch_id'] = $batchId;
                
                $plan = Plan::create($planData);
                $plans[] = $plan;
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => count($plans) . ' plan(s) créé(s) avec succès!',
                'redirect_url' => route('dashboard.super-admin.plans.index')
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Erreur création multiple plans', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['success' => false, 'message' => 'Erreur lors de la création: ' . $e->getMessage()], 500);
        }
    }
    
    public function update(Request $request, $id): RedirectResponse
    {
        $plan = Plan::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'code_plan' => 'required|string|unique:plans,code_plan,' . $id . '|max:50',
            'nom_plan' => 'required|string|max:100',
            'prix_mensuel' => 'required|numeric|min:0',
            'devise_id' => 'required|exists:devises,id',
            'support_niveau' => 'required|in:standard,prioritaire,dedie',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $data = $request->all();
            $data['modules_inclus'] = $request->has('modules_inclus') ? json_encode($request->modules_inclus) : null;
            $data['mode_paiement_acceptes'] = $request->has('mode_paiement_acceptes') ? json_encode($request->mode_paiement_acceptes) : null;
            
            $plan->update($data);
            return redirect()->route('dashboard.super-admin.plans.index')->with('success', 'Plan mis à jour avec succès');
        } catch (\Exception $e) {
            Log::error('Erreur mise à jour plan', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour')->withInput();
        }
    }

   public function updateMultiple(Request $request): JsonResponse
{
    $validator = Validator::make($request->all(), [
        'plans' => 'required|array|min:1',
        'plans.*.id' => 'required|exists:plans,id',
    ]);

    if ($validator->fails()) {
        return response()->json(['success' => false, 'message' => 'Erreur de validation', 'errors' => $validator->errors()], 422);
    }

    DB::beginTransaction();
    
    try {
        $updatedCount = 0;
        
        foreach ($request->plans as $index => $planData) {
            $plan = Plan::find($planData['id']);
            if (!$plan) continue;
            
            $updateData = [];
            
            // ✅ CHAMPS OBLIGATOIRES
            if (isset($planData['code_plan'])) $updateData['code_plan'] = $planData['code_plan'];
            if (isset($planData['nom_plan'])) $updateData['nom_plan'] = $planData['nom_plan'];
            if (isset($planData['prix_mensuel'])) $updateData['prix_mensuel'] = $planData['prix_mensuel'];
            if (isset($planData['devise_id'])) $updateData['devise_id'] = $planData['devise_id'];
            if (isset($planData['support_niveau'])) $updateData['support_niveau'] = $planData['support_niveau'];
            
            // ✅ CHAMPS OPTIONNELS - TEXTE
            if (isset($planData['description'])) $updateData['description'] = $planData['description'];
            if (isset($planData['couleur_hex'])) $updateData['couleur_hex'] = $planData['couleur_hex'];
            if (isset($planData['icone'])) $updateData['icone'] = $planData['icone'];
            if (isset($planData['badge_texte'])) $updateData['badge_texte'] = $planData['badge_texte'] ?: null;
            
            // ✅ CHAMPS OPTIONNELS - PRIX
            if (isset($planData['prix_annuel'])) $updateData['prix_annuel'] = $planData['prix_annuel'] ?: null;
            if (isset($planData['prix_trimestriel'])) $updateData['prix_trimestriel'] = $planData['prix_trimestriel'] ?: null;
            if (isset($planData['prix_semestriel'])) $updateData['prix_semestriel'] = $planData['prix_semestriel'] ?: null;
            
            // ✅ CHAMPS OPTIONNELS - NOMBRES
            if (isset($planData['ordre_affichage'])) $updateData['ordre_affichage'] = (int)$planData['ordre_affichage'];
            if (isset($planData['periode_essai_jours'])) $updateData['periode_essai_jours'] = (int)$planData['periode_essai_jours'];
            if (isset($planData['stockage_max_mb'])) $updateData['stockage_max_mb'] = $planData['stockage_max_mb'] ?: null;
            if (isset($planData['max_eleves'])) $updateData['max_eleves'] = $planData['max_eleves'] ?: null;
            if (isset($planData['max_enseignants'])) $updateData['max_enseignants'] = $planData['max_enseignants'] ?: null;
            if (isset($planData['max_classes'])) $updateData['max_classes'] = $planData['max_classes'] ?: null;
            
            // ✅ BOOLÉENS
            if (isset($planData['actif'])) $updateData['actif'] = filter_var($planData['actif'], FILTER_VALIDATE_BOOLEAN);
            if (isset($planData['est_populaire'])) $updateData['est_populaire'] = filter_var($planData['est_populaire'], FILTER_VALIDATE_BOOLEAN);
            if (isset($planData['visible_public'])) $updateData['visible_public'] = filter_var($planData['visible_public'], FILTER_VALIDATE_BOOLEAN);
            
            // ✅ JSON FIELDS
            if (isset($planData['modules_inclus'])) {
                $modulesRaw = $planData['modules_inclus'];
                if (is_string($modulesRaw)) {
                    json_decode($modulesRaw);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $updateData['modules_inclus'] = $modulesRaw;
                    } else {
                        $updateData['modules_inclus'] = json_encode($modulesRaw);
                    }
                } elseif (is_array($modulesRaw)) {
                    $updateData['modules_inclus'] = json_encode($modulesRaw);
                } else {
                    $updateData['modules_inclus'] = null;
                }
            }
            
            if (isset($planData['mode_paiement_acceptes'])) {
                $modeRaw = $planData['mode_paiement_acceptes'];
                if (is_string($modeRaw)) {
                    json_decode($modeRaw);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $updateData['mode_paiement_acceptes'] = $modeRaw;
                    } else {
                        $updateData['mode_paiement_acceptes'] = json_encode($modeRaw);
                    }
                } elseif (is_array($modeRaw)) {
                    $updateData['mode_paiement_acceptes'] = json_encode($modeRaw);
                } else {
                    $updateData['mode_paiement_acceptes'] = null;
                }
            }
            
            if (!empty($updateData)) {
                $plan->update($updateData);
                $updatedCount++;
                
                Log::info('✅ Plan mis à jour', [
                    'id' => $plan->id,
                    'nom_plan' => $plan->nom_plan,
                    'description' => $plan->description ?? 'null',
                    'updated_fields' => array_keys($updateData)
                ]);
            }
        }
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => "$updatedCount plan(s) mis à jour avec succès!",
            'redirect_url' => route('dashboard.super-admin.plans.index')
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('❌ Erreur mise à jour multiple plans', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json(['success' => false, 'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()], 500);
    }
}

    // ============================================
    // ACTIONS
    // ============================================

    public function toggleActif($id): JsonResponse
    {
        $plan = Plan::findOrFail($id);
        $plan->update(['actif' => !$plan->actif]);
        return response()->json([
            'success' => true,
            'message' => "Plan '{$plan->nom_plan}' " . ($plan->actif ? 'activé' : 'désactivé') . " avec succès"
        ]);
    }

    public function togglePopulaire($id): JsonResponse
    {
        $plan = Plan::findOrFail($id);
        $plan->update(['est_populaire' => !$plan->est_populaire]);
        return response()->json([
            'success' => true,
            'message' => "Plan '{$plan->nom_plan}' " . ($plan->est_populaire ? 'marqué comme populaire' : 'n\'est plus populaire')
        ]);
    }

    public function toggleVisible($id): JsonResponse
    {
        $plan = Plan::findOrFail($id);
        $plan->update(['visible_public' => !$plan->visible_public]);
        return response()->json([
            'success' => true,
            'message' => "Plan '{$plan->nom_plan}' " . ($plan->visible_public ? 'visible' : 'masqué') . " sur le site public"
        ]);
    }

    public function duplicate($id): JsonResponse
    {
        $plan = Plan::findOrFail($id);
        
        $newPlan = $plan->replicate();
        $newPlan->nom_plan = $plan->nom_plan . ' (Copie)';
        $newPlan->code_plan = $plan->code_plan . '-COPY';
        $newPlan->est_populaire = false;
        $newPlan->actif = true;
        $newPlan->visible_public = false;
        $newPlan->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Plan dupliqué avec succès!',
            'redirect_url' => route('dashboard.super-admin.plans.edit', $newPlan->id)
        ]);
    }

    public function massActivate(Request $request): JsonResponse
    {
        $ids = explode(',', $request->plan_ids);
        $count = Plan::whereIn('id', $ids)->update(['actif' => true]);
        return response()->json([
            'success' => true,
            'message' => "$count plan(s) activé(s) avec succès!"
        ]);
    }

    public function massDeactivate(Request $request): JsonResponse
    {
        $ids = explode(',', $request->plan_ids);
        $count = Plan::whereIn('id', $ids)->update(['actif' => false]);
        return response()->json([
            'success' => true,
            'message' => "$count plan(s) désactivé(s) avec succès!"
        ]);
    }

    public function delete($id): JsonResponse
    {
        $plan = Plan::findOrFail($id);
        
        if ($plan->souscriptions()->where('statut', 'active')->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de supprimer ce plan car il a des souscriptions actives.'
            ], 400);
        }
        
        $plan->delete();
        return response()->json([
            'success' => true,
            'message' => "Plan '{$plan->nom_plan}' supprimé avec succès"
        ]);
    }

    public function restore($id): JsonResponse
    {
        $plan = Plan::withTrashed()->findOrFail($id);
        $plan->restore();
        return response()->json([
            'success' => true,
            'message' => "Plan '{$plan->nom_plan}' restauré avec succès"
        ]);
    }

    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        $plans = Plan::with('devise')->orderBy('ordre_affichage')->get();
        
        if ($format === 'csv') {
            $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="plans-' . date('Y-m-d') . '.csv"'];
            $callback = function() use ($plans) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['ID', 'Code', 'Nom', 'Prix mensuel', 'Devise', 'Support', 'Actif', 'Populaire']);
                foreach ($plans as $plan) {
                    fputcsv($file, [$plan->id, $plan->code_plan, $plan->nom_plan, $plan->prix_mensuel, $plan->devise->code ?? 'CDF', $plan->support_niveau, $plan->actif ? 'Oui' : 'Non', $plan->est_populaire ? 'Oui' : 'Non']);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.plans-export', compact('plans'));
        return $pdf->download('plans-' . date('Y-m-d') . '.pdf');
    }
}