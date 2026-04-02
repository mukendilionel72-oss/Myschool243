<?php

namespace App\Http\Controllers;

use App\Http\Requests\FrScolaireFormRequest;
use App\Models\AnneesScolaire;
use App\Models\Classe;
use App\Models\Devise;
use App\Models\Etablissement;
use App\Models\FrScolaire;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FrScolairesController extends Controller
{
    // ============================================
    // 1. MÉTHODES DE LISTE, RECHERCHE, FILTRES
    // ============================================
    
/**
 * Afficher la liste des frais avec filtres, tri et pagination
 */
public function index(Request $request): View
{
    // ✅ ScopeByEtablissement s'en charge automatiquement
    $query = FrScolaire::with([
        'classe', 
        'classe.option', 
        'classe.section', 
        'devise', 
        'etablissement', 
        'annees_scolaire'
    ]);
    
    // ============ FILTRE PAR STATUT ============
    if ($request->filled('statut')) {
        if ($request->statut === 'actif') {
            $query->where('actif', true);
        } elseif ($request->statut === 'inactif') {
            $query->where('actif', false);
        }
        // Si 'tous' ou autre valeur, on ne filtre pas sur le statut
    } else {
        // ✅ PAR DÉFAUT : Afficher les actifs
        $query->where('actif', true);
    }
    
    // ============ RECHERCHE ============
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('designation', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('type', 'like', "%{$search}%")
              ->orWhere('type_tranche', 'like', "%{$search}%")
              ->orWhereHas('classe', function($sub) use ($search) {
                  $sub->where('nom', 'like', "%{$search}%")
                      ->orWhereHas('option', function($opt) use ($search) {
                          $opt->where('nom_option', 'like', "%{$search}%");
                      })
                      ->orWhereHas('section', function($sec) use ($search) {
                          $sec->where('nom_section', 'like', "%{$search}%");
                      });
              })
              ->orWhereHas('etablissement', function($sub) use ($search) {
                  $sub->where('nom', 'like', "%{$search}%");
              });
        });
    }
    
    // ============ FILTRES EXISTANTS ============
    $filtres = [
        'type', 
        'type_tranche', 
        'obligatoire', 
        'classe_id', 
        'devise_id', 
        'annee_scolaire_id'
    ];
    
    foreach ($filtres as $filtre) {
        if ($request->filled($filtre)) {
            $query->where($filtre, $request->$filtre);
        }
    }
    
    // ✅ FILTRE ÉTABLISSEMENT (gardé pour filtres explicites - SUPER ADMIN)
    if ($request->filled('etablissement_id')) {
        $query->where('etablissement_id', $request->etablissement_id);
    }
    
    // Filtres de montant
    if ($request->filled('montant_min')) {
        $query->where('montant', '>=', $request->montant_min);
    }
    if ($request->filled('montant_max')) {
        $query->where('montant', '<=', $request->montant_max);
    }
    
    // Filtres de dates
    if ($request->filled('date_debut_tranche_min')) {
        $query->where('date_debut_tranche', '>=', $request->date_debut_tranche_min);
    }
    if ($request->filled('date_fin_tranche_max')) {
        $query->where('date_fin_tranche', '<=', $request->date_fin_tranche_max);
    }
    
    // ============ TRI ============
    $sortBy = $request->get('sort_by', 'designation');
    $sortDir = $request->get('sort_dir', 'asc');
    
    $sortableColumns = [
        'designation' => 'designation',
        'montant' => 'montant',
        'type' => 'type',
        'obligatoire' => 'obligatoire',
        'type_tranche' => 'type_tranche',
        'ordre_tranche' => 'ordre_tranche',
        'date_debut_tranche' => 'date_debut_tranche',
        'date_fin_tranche' => 'date_fin_tranche',
        'date_limite' => 'date_limite',
        'created_at' => 'created_at',
        'actif' => 'actif', // ✅ AJOUT pour trier par statut
    ];
    
    if (array_key_exists($sortBy, $sortableColumns)) {
        $query->orderBy($sortableColumns[$sortBy], $sortDir);
    } else {
        $query->orderBy('designation', 'asc');
    }
    
    // ============ PAGINATION ============
    $fraisScolaires = $query->paginate(15)->withQueryString();
    
    // ============ STATISTIQUES ============
    $stats = [
        'total' => FrScolaire::count(),
        'actifs' => FrScolaire::where('actif', true)->count(),
        'inactifs' => FrScolaire::where('actif', false)->count(),
        'montant_total' => FrScolaire::where('actif', true)->sum('montant'),
        'mensuels' => FrScolaire::where('actif', true)->where('type', 'mensuel')->count(),
        'annuels' => FrScolaire::where('actif', true)->where('type', 'annuel')->count(),
        'trimestriels' => FrScolaire::where('actif', true)->where('type', 'trimestriel')->count(),
        'ponctuels' => FrScolaire::where('actif', true)->where('type', 'ponctuel')->count(),
        'avec_tranches' => FrScolaire::where('actif', true)
            ->whereNotNull('type_tranche')
            ->where('type_tranche', '!=', 'unique')
            ->count(),
        'tranches_en_cours' => FrScolaire::where('actif', true)
            ->whereNotNull('type_tranche')
            ->where('type_tranche', '!=', 'unique')
            ->where('date_debut_tranche', '<=', now()->toDateString())
            ->where('date_fin_tranche', '>=', now()->toDateString())
            ->count(),
        'echeances_proches' => FrScolaire::where('actif', true)
            ->whereNotNull('date_fin_tranche')
            ->where('date_fin_tranche', '>=', now()->toDateString())
            ->where('date_fin_tranche', '<=', now()->addDays(30)->toDateString())
            ->count(),
        'montants_par_devise' => $this->getMontantsParDevise(),
    ];
    
    // ============ DONNÉES POUR LES FILTRES ============
    $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
    $classes = Classe::with(['option', 'section'])->where('active', true)->orderBy('nom')->get();
    $devises = Devise::where('active', true)->orderBy('code')->get();
    $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
    
    $types = [
        'mensuel' => 'Mensuel',
        'trimestriel' => 'Trimestriel',
        'annuel' => 'Annuel',
        'journalier' => 'Journalier',
        'ponctuel' => 'Ponctuel'
    ];
    
    $typeTranches = [
        'unique' => 'Unique',
        'tranche1' => '1ère Tranche',
        'tranche2' => '2ème Tranche',
        'tranche3' => '3ème Tranche',
        'tranche4' => '4ème Tranche',
        'tranche5' => '5ème Tranche',
        'tranche6' => '6ème Tranche',
        'tranche7' => '7ème Tranche',
        'tranche8' => '8ème Tranche',
        'tranche9' => '9ème Tranche',
        'tranche10' => '10ème Tranche',
    ];
    
    return view('components.frscolaires.index', compact(
        'fraisScolaires',
        'stats',
        'etablissements',
        'classes',
        'devises',
        'academicYears',
        'types',
        'typeTranches',
        'sortBy',
        'sortDir'
    ));
}

/**
 * Calculer les montants par devise
 */
private function getMontantsParDevise(): array
{
    return FrScolaire::where('actif', true)
        ->with('devise')
        ->get()
        ->groupBy(function($frais) {
            return $frais->devise->code ?? 'FC';
        })
        ->map(function($group) {
            return $group->sum('montant');
        })
        ->toArray();
}

    /**
     * Recherche de frais pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $etablissementId = $request->get('etablissement_id');
        $classeId = $request->get('classe_id');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // ✅ ScopeByEtablissement s'en charge
        $frscolaires = FrScolaire::with(['classe', 'classe.option', 'classe.section', 'devise', 'etablissement'])
            ->where('actif', true)
            ->where(function($q) use ($query) {
                $q->where('designation', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('type', 'like', "%{$query}%")
                  ->orWhere('type_tranche', 'like', "%{$query}%")
                  ->orWhereHas('classe', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%")
                          ->orWhereHas('option', function($opt) use ($query) {
                              $opt->where('nom_option', 'like', "%{$query}%");
                          })
                          ->orWhereHas('section', function($sec) use ($query) {
                              $sec->where('nom_section', 'like', "%{$query}%");
                          });
                  })
                  ->orWhereHas('etablissement', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%");
                  });
            })
            ->when($etablissementId, function($q) use ($etablissementId) {
                return $q->where('etablissement_id', $etablissementId);
            })
            ->when($classeId, function($q) use ($classeId) {
                return $q->where('classe_id', $classeId);
            })
            ->limit(20)
            ->get()
            ->map(function($frais) {
                // ✅ Construction du nom de classe pour l'affichage
                $classeNom = $frais->classe->nom ?? 'Toutes les classes';
                if ($frais->classe && $frais->classe->option) {
                    $classeNom .= ' - ' . $frais->classe->option->nom_option;
                }
                
                return [
                    'id' => $frais->id,
                    'text' => $frais->designation . ' (' . $frais->montant_formate . ')',
                    'designation' => $frais->designation,
                    'montant' => $frais->montant,
                    'montant_formate' => $frais->montant_formate,
                    'type' => $frais->type,
                    'type_libelle' => $frais->type_libelle,
                    'type_tranche' => $frais->type_tranche,
                    'type_tranche_libelle' => $frais->type_tranche_libelle,
                    'obligatoire' => $frais->obligatoire,
                    'obligatoire_libelle' => $frais->obligatoire ? 'Oui' : 'Non',
                    'classe' => $classeNom,
                    'periode_tranche' => $frais->periode_tranche,
                    'statut_tranche' => $frais->statut_tranche,
                    'jours_restants' => $frais->joursRestants(),
                    'devise' => $frais->devise->code ?? 'FC',
                ];
            });
        
        return response()->json($frscolaires);
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        // ✅ ScopeByEtablissement s'en charge
        $stats = [
            'total' => FrScolaire::where('actif', true)->count(),
            'actifs' => FrScolaire::where('actif', true)->count(),
            'inactifs' => FrScolaire::where('actif', false)->count(),
            'montant_total' => FrScolaire::where('actif', true)->sum('montant'),
            'par_type' => FrScolaire::where('actif', true)
                ->select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->get(),
            'par_tranche' => FrScolaire::where('actif', true)
                ->select('type_tranche', DB::raw('count(*) as total'))
                ->groupBy('type_tranche')
                ->get(),
            'tranches_en_cours' => FrScolaire::where('actif', true)
                ->whereNotNull('type_tranche')
                ->where('type_tranche', '!=', 'unique')
                ->where('date_debut_tranche', '<=', now()->toDateString())
                ->where('date_fin_tranche', '>=', now()->toDateString())
                ->count(),
            'echeances_proches' => FrScolaire::where('actif', true)
                ->whereNotNull('date_fin_tranche')
                ->where('date_fin_tranche', '>=', now()->toDateString())
                ->where('date_fin_tranche', '<=', now()->addDays(30)->toDateString())
                ->count(),
        ];
        
        return response()->json($stats);
    }

    // ============================================
    // 2. MÉTHODES DE CRÉATION
    // ============================================

    /**
     * Formulaire de création simple
     */
    public function create(): View
    {
        // ✅ ScopeByEtablissement s'en charge
        $classes = Classe::with(['option', 'section'])->where('active', true)->orderBy('nom')->get();
        $devises = Devise::where('active', true)->orderBy('code')->get();
        $etablissements = Etablissement::where('active', true)->get();
        $academicYears = AnneesScolaire::where('statut', 'en_cours')->get();
        
        return view('components.frscolaires.create', compact(
            'classes', 
            'devises',
            'etablissements', 
            'academicYears'
        ));
    }

    /**
     * Formulaire de création multiple
     */
    public function createMultiple(): View
    {
        // ✅ ScopeByEtablissement s'en charge
        $classes = Classe::with(['option', 'section'])->where('active', true)->orderBy('nom')->get();
        $devises = Devise::where('active', true)->orderBy('code')->get();
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        return view('components.frscolaires.frscolaire-create-multiple', compact(
            'classes',
            'devises',
            'etablissements',
            'academicYears',
            'currentAcademicYear'
        ));
    }

   /**
 * Formulaire d'édition multiple
 */
public function editMultiple(Request $request): View|RedirectResponse
{
    Log::info('editMultiple appelé', [
        'ids' => $request->query('ids'),
        'url' => $request->fullUrl()
    ]);
    
    $ids = $request->query('ids');
    
    if (!$ids) {
        Log::warning('editMultiple: Aucun ID reçu');
        return redirect()->route('admin.frais-scolaires.index')
            ->with('error', 'Aucun frais sélectionné pour la modification.');
    }
    
    $frscolaireIds = explode(',', $ids);
    
    if (empty($frscolaireIds)) {
        Log::warning('editMultiple: IDs invalides', ['ids' => $ids]);
        return redirect()->route('admin.frais-scolaires.index')
            ->with('error', 'IDs de frais invalides.');
    }
    
    Log::info('editMultiple: IDs reçus', ['frscolaireIds' => $frscolaireIds]);
    
    // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
    $frscolaires = FrScolaire::whereIn('id', $frscolaireIds)
        ->with(['classe', 'classe.option', 'classe.section', 'devise', 'etablissement', 'annees_scolaire'])
        ->get()
        ->map(function($frais) {
            // ✅ FORMATER LES DATES POUR L'AFFICHAGE DANS LES INPUTS DATE
            $frais->date_debut_tranche_formate = $frais->date_debut_tranche 
                ? \Carbon\Carbon::parse($frais->date_debut_tranche)->format('Y-m-d') 
                : null;
                
            $frais->date_fin_tranche_formate = $frais->date_fin_tranche 
                ? \Carbon\Carbon::parse($frais->date_fin_tranche)->format('Y-m-d') 
                : null;
                
            $frais->date_limite_formate = $frais->date_limite 
                ? \Carbon\Carbon::parse($frais->date_limite)->format('Y-m-d') 
                : null;
            
            return $frais;
        });
    
    Log::info('editMultiple: Frais trouvés', [
        'count' => $frscolaires->count(),
        'ids_trouves' => $frscolaires->pluck('id')->toArray()
    ]);
    
    if ($frscolaires->count() !== count($frscolaireIds)) {
        $idsTrouves = $frscolaires->pluck('id')->toArray();
        $idsManquants = array_diff($frscolaireIds, $idsTrouves);
        
        Log::warning('editMultiple: Frais manquants', ['ids_manquants' => $idsManquants]);
        
        return redirect()->route('admin.frais-scolaires.index')
            ->with('error', 'Certains frais sélectionnés n\'existent pas (IDs: ' . implode(', ', $idsManquants) . ').');
    }
    
    $inactifs = $frscolaires->where('actif', false);
    if ($inactifs->isNotEmpty()) {
        $noms = $inactifs->pluck('designation')->implode(', ');
        
        Log::warning('editMultiple: Frais inactifs détectés', ['noms' => $noms]);
        
        return redirect()->route('admin.frais-scolaires.index')
            ->with('error', "Impossible de modifier les frais inactifs : {$noms}");
    }
    
    $classes = Classe::with(['option', 'section'])->where('active', true)->orderBy('nom')->get();
    $devises = Devise::where('active', true)->orderBy('code')->get();
    $etablissements = Etablissement::where('active', true)->get();
    
    $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
    if (!$currentAcademicYear) {
        $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
    }
    
    $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
    
    $firstFrscolaire = $frscolaires->first();
    
    Log::info('editMultiple: Préparation du rendu', [
        'vue' => 'components.frscolaires.frscolaire-create-multiple',
        'nbre_frais' => $frscolaires->count(),
        'premier_frais' => $firstFrscolaire ? $firstFrscolaire->designation : null
    ]);
    
    try {
        $view = view('components.frscolaires.frscolaire-create-multiple', [
            'classes' => $classes,
            'devises' => $devises,
            'etablissements' => $etablissements,
            'academicYears' => $academicYears,
            'currentAcademicYear' => $currentAcademicYear,
            'frscolaires' => $frscolaires,
            'firstFrscolaire' => $firstFrscolaire,
            'isEditMode' => true,
            'isMassEdit' => true,
            'disable_etablissement' => true,
            'disable_annee_scolaire' => true,
            'disable_devise' => $frscolaires->pluck('devise_id')->unique()->count() === 1 ? false : true,
            'form_action' => route('admin.frais-scolaires.update.multiple'),
            'form_method' => 'PUT',
            'batch_id' => 'EDIT-FRAIS-' . strtoupper(Str::random(10)) . '-' . $frscolaireIds[0],
        ]);
        
        Log::info('editMultiple: Rendu effectué avec succès');
        return $view;
        
    } catch (\Exception $e) {
        Log::error('editMultiple: Erreur lors du rendu', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return redirect()->route('admin.frais-scolaires.index')
            ->with('error', 'Erreur lors du chargement du formulaire: ' . $e->getMessage());
    }
}

    /**
     * Création simple
     */
    public function store(FrScolaireFormRequest $req): RedirectResponse
    {
        $data = $req->validated();
        
        if (isset($data['type_tranche']) && $data['type_tranche'] !== 'unique' && empty($data['ordre_tranche'])) {
            $data['ordre_tranche'] = (int) substr($data['type_tranche'], -1);
        }

        $frscolaire = FrScolaire::create($data);
        
        return redirect()
            ->route('admin.frais-scolaires.index')
            ->with('success', 'Frais créé avec succès!');
    }

    /**
     * Création multiple de frais
     */
    public function storeMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'etablissement_id' => 'required|exists:etablissements,id',
                'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
                'devise_id' => 'required|exists:devises,id',
                'frscolaires' => 'required|array|min:1',
                'frscolaires.*.designation' => 'required|string|max:255',
                'frscolaires.*.montant' => 'required|numeric|min:0',
                'frscolaires.*.type' => 'nullable|string|in:mensuel,trimestriel,annuel,journalier,ponctuel',
                'frscolaires.*.obligatoire' => 'nullable|boolean',
                'frscolaires.*.classe_id' => 'nullable|exists:classes,id',
                'frscolaires.*.type_tranche' => 'nullable|string|in:unique,tranche1,tranche2,tranche3,tranche4,tranche5,tranche6,tranche7,tranche8,tranche9,tranche10',
                'frscolaires.*.date_debut_tranche' => 'nullable|date',
                'frscolaires.*.date_fin_tranche' => 'nullable|date|after_or_equal:frscolaires.*.date_debut_tranche',
                'frscolaires.*.ordre_tranche' => 'nullable|integer|min:1|max:10',
                'frscolaires.*.date_limite' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'FRAIS-BATCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            
            $frscolaires = [];
            $frscolairesData = $request->frscolaires;
            $errors = [];

            foreach ($frscolairesData as $index => $fraisData) {
                try {
                    $fraisCreateData = [
                        'batch_id' => $batchId,
                        'etablissement_id' => $request->etablissement_id,
                        'annee_scolaire_id' => $request->annee_scolaire_id,
                        'devise_id' => $request->devise_id,
                        'designation' => $fraisData['designation'],
                        'description' => $fraisData['description'] ?? null,
                        'montant' => $fraisData['montant'],
                        'type' => $fraisData['type'] ?? null,
                        'obligatoire' => $fraisData['obligatoire'] ?? true,
                        'classe_id' => $fraisData['classe_id'] ?? null,
                        'type_tranche' => $fraisData['type_tranche'] ?? null,
                        'date_debut_tranche' => $fraisData['date_debut_tranche'] ?? null,
                        'date_fin_tranche' => $fraisData['date_fin_tranche'] ?? null,
                        'ordre_tranche' => $fraisData['ordre_tranche'] ?? null,
                        'date_limite' => $fraisData['date_limite'] ?? null,
                        'actif' => true,
                    ];

                    if (isset($fraisCreateData['type_tranche']) && 
                        $fraisCreateData['type_tranche'] !== 'unique' && 
                        empty($fraisCreateData['ordre_tranche'])) {
                        $fraisCreateData['ordre_tranche'] = (int) substr($fraisCreateData['type_tranche'], -1);
                    }

                    $frscolaire = FrScolaire::create($fraisCreateData);
                    $frscolaires[] = $frscolaire;

                    Log::info('Frais créé', [
                        'frais_id' => $frscolaire->id,
                        'designation' => $frscolaire->designation,
                        'montant' => $frscolaire->montant,
                        'batch_id' => $frscolaire->batch_id
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour le frais à l'index $index ({$fraisData['designation']}): " . $e->getMessage();
                    Log::error('Erreur création frais', [
                        'index' => $index,
                        'designation' => $fraisData['designation'] ?? 'Inconnu',
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if (count($frscolaires) === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun frais n\'a pu être créé',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $successCount = count($frscolaires);
            $message = "$successCount frais créé(s) avec succès!";

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.frais-scolaires.index', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'count' => $successCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique création multiple frais', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création multiple: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 3. MÉTHODES DE MODIFICATION
    // ============================================

    /**
     * Édition simple
     */
    public function edit($id): View|RedirectResponse
    {
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $frscolaire = FrScolaire::with(['classe', 'classe.option', 'classe.section'])->findOrFail($id);
        
        if (!$frscolaire->actif) {
            return redirect()->route('admin.frais-scolaires.index')
                ->with('error', 'Impossible de modifier un frais inactif.');
        }
        
        $classes = Classe::with(['option', 'section'])->where('active', true)->orderBy('nom')->get();
        $devises = Devise::where('active', true)->orderBy('code')->get();
        $etablissements = Etablissement::where('active', true)->get();
        $academicYears = AnneesScolaire::all();
        
        return view('components.frscolaires.edit', compact(
            'frscolaire',
            'classes',
            'devises',
            'etablissements',
            'academicYears'
        ));
    }

    /**
     * Mise à jour simple
     */
    public function update(FrScolaire $frscolaire, FrScolaireFormRequest $req): RedirectResponse
    {
        if (!$frscolaire->actif) {
            return redirect()->route('admin.frais-scolaires.index')
                ->with('error', 'Impossible de modifier un frais inactif.');
        }
        
        $data = $req->validated();

        if (isset($data['type_tranche']) && $data['type_tranche'] !== 'unique') {
            if (empty($data['ordre_tranche'])) {
                $data['ordre_tranche'] = (int) substr($data['type_tranche'], -1);
            }
        } else {
            $data['ordre_tranche'] = null;
            $data['date_debut_tranche'] = null;
            $data['date_fin_tranche'] = null;
        }

        $frscolaire->update($data);

        return redirect()
            ->route('admin.frais-scolaires.index')
            ->with('success', 'Frais mis à jour avec succès!');
    }

    /**
     * Mise à jour multiple des frais
     */
    public function updateMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'etablissement_id' => 'sometimes|required|exists:etablissements,id',
                'annee_scolaire_id' => 'sometimes|required|exists:annees_scolaires,id',
                'devise_id' => 'sometimes|required|exists:devises,id',
                'frscolaires' => 'required|array|min:1',
                'frscolaires.*.id' => 'required|exists:frscolaire,id',
                'frscolaires.*.designation' => 'sometimes|required|string|max:255',
                'frscolaires.*.montant' => 'sometimes|required|numeric|min:0',
                'frscolaires.*.type' => 'nullable|string|in:mensuel,trimestriel,annuel,journalier,ponctuel',
                'frscolaires.*.obligatoire' => 'nullable|boolean',
                'frscolaires.*.classe_id' => 'nullable|exists:classes,id',
                'frscolaires.*.type_tranche' => 'nullable|string|in:unique,tranche1,tranche2,tranche3,tranche4,tranche5,tranche6,tranche7,tranche8,tranche9,tranche10',
                'frscolaires.*.date_debut_tranche' => 'nullable|date',
                'frscolaires.*.date_fin_tranche' => 'nullable|date|after_or_equal:frscolaires.*.date_debut_tranche',
                'frscolaires.*.ordre_tranche' => 'nullable|integer|min:1|max:10',
                'frscolaires.*.date_limite' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'FRAIS-UPDATE-' . strtoupper(Str::random(10));
            $frscolairesData = $request->frscolaires;
            $updatedCount = 0;
            $errors = [];

            foreach ($frscolairesData as $index => $fraisData) {
                try {
                    if (!isset($fraisData['id'])) {
                        $errors[] = "Le frais à l'index $index n'a pas d'ID fourni";
                        continue;
                    }
                    
                    // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
                    $frscolaire = FrScolaire::find($fraisData['id']);
                    
                    if (!$frscolaire) {
                        $errors[] = "Frais ID {$fraisData['id']} non trouvé";
                        continue;
                    }
                    
                    if (!$frscolaire->actif) {
                        $errors[] = "Impossible de modifier le frais '{$frscolaire->designation}' car il est inactif";
                        continue;
                    }
                    
                    $updateData = [];

                    if (isset($fraisData['designation']) && !empty($fraisData['designation'])) {
                        $updateData['designation'] = $fraisData['designation'];
                    }
                    
                    if (isset($fraisData['description'])) {
                        $updateData['description'] = $fraisData['description'];
                    }
                    
                    if (isset($fraisData['montant'])) {
                        $updateData['montant'] = $fraisData['montant'];
                    }
                    
                    if (array_key_exists('type', $fraisData)) {
                        $updateData['type'] = !empty($fraisData['type']) ? $fraisData['type'] : null;
                    }
                    
                    if (array_key_exists('obligatoire', $fraisData)) {
                        $updateData['obligatoire'] = filter_var($fraisData['obligatoire'], FILTER_VALIDATE_BOOLEAN);
                    }
                    
                    if (array_key_exists('classe_id', $fraisData)) {
                        $updateData['classe_id'] = !empty($fraisData['classe_id']) ? $fraisData['classe_id'] : null;
                    }
                    
                    if (array_key_exists('type_tranche', $fraisData)) {
                        $updateData['type_tranche'] = !empty($fraisData['type_tranche']) ? $fraisData['type_tranche'] : null;
                    }
                    
                    if (array_key_exists('date_debut_tranche', $fraisData)) {
                        $updateData['date_debut_tranche'] = !empty($fraisData['date_debut_tranche']) ? $fraisData['date_debut_tranche'] : null;
                    }
                    
                    if (array_key_exists('date_fin_tranche', $fraisData)) {
                        $updateData['date_fin_tranche'] = !empty($fraisData['date_fin_tranche']) ? $fraisData['date_fin_tranche'] : null;
                    }
                    
                    if (array_key_exists('ordre_tranche', $fraisData)) {
                        $updateData['ordre_tranche'] = !empty($fraisData['ordre_tranche']) ? $fraisData['ordre_tranche'] : null;
                    }
                    
                    if (array_key_exists('date_limite', $fraisData)) {
                        $updateData['date_limite'] = !empty($fraisData['date_limite']) ? $fraisData['date_limite'] : null;
                    }

                    if ($request->has('etablissement_id') && !empty($request->etablissement_id)) {
                        $updateData['etablissement_id'] = $request->etablissement_id;
                    }
                    
                    if ($request->has('annee_scolaire_id') && !empty($request->annee_scolaire_id)) {
                        $updateData['annee_scolaire_id'] = $request->annee_scolaire_id;
                    }
                    
                    if ($request->has('devise_id') && !empty($request->devise_id)) {
                        $updateData['devise_id'] = $request->devise_id;
                    }

                    if (isset($updateData['type_tranche']) && $updateData['type_tranche'] !== 'unique' && empty($updateData['ordre_tranche'])) {
                        $updateData['ordre_tranche'] = (int) substr($updateData['type_tranche'], -1);
                    } elseif (isset($updateData['type_tranche']) && $updateData['type_tranche'] === 'unique') {
                        $updateData['ordre_tranche'] = null;
                        $updateData['date_debut_tranche'] = null;
                        $updateData['date_fin_tranche'] = null;
                    }

                    if (!empty($updateData)) {
                        $frscolaire->update($updateData);
                    }
                    
                    $frscolaire->batch_id = $batchId;
                    $frscolaire->save();
                    
                    $updatedCount++;

                    Log::info('Frais mis à jour', [
                        'frais_id' => $frscolaire->id,
                        'designation' => $frscolaire->designation,
                        'batch_id' => $frscolaire->batch_id,
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour le frais ID {$fraisData['id']}: " . $e->getMessage();
                    Log::error('Erreur mise à jour frais', [
                        'frais_id' => $fraisData['id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($updatedCount === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun frais n\'a pu être mis à jour',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $message = "$updatedCount frais mis à jour avec succès!";
            if (count($errors) > 0) {
                $message .= " (" . count($errors) . " erreur(s))";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.frais-scolaires.index', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'updated' => $updatedCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique mise à jour multiple frais', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour multiple: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mise à jour rapide
     */
    public function updateSpeed(FrScolaire $frscolaire, Request $req): JsonResponse
    {
        if (!$frscolaire->actif) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Impossible de modifier un frais inactif'
            ], 403);
        }
        
        foreach ($req->all() as $key => $value) {
            if (in_array($key, ['obligatoire', 'actif'])) {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
            }
            
            $frscolaire->update([
                $key => $value
            ]);
        }

        return response()->json([
            'isSuccess' => true,
            'data' => $req->all()
        ]);
    }

    /**
     * Afficher les détails d'un frais
     */
    public function show($id)
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $frscolaire = FrScolaire::with([
                'classe', 
                'classe.option', 
                'classe.section',
                'devise', 
                'etablissement', 
                'annees_scolaire',
                'paiements.eleve.inscription'
            ])->findOrFail($id);
            
            // ✅ Construction du nom complet de la classe (Classe + Option + Section)
            $classeNomComplet = $frscolaire->classe->nom ?? 'Toutes les classes';
            if ($frscolaire->classe && $frscolaire->classe->option) {
                $classeNomComplet .= ' - ' . $frscolaire->classe->option->nom_option;
            }
            if ($frscolaire->classe && $frscolaire->classe->section) {
                $classeNomComplet .= ' (' . ($frscolaire->classe->section->nom_section ?? $frscolaire->classe->section->nom) . ')';
            }
            
            // Statistiques des paiements
            $totalPercu = $frscolaire->paiements()->sum('montant_paye');
            $nombrePayeurs = $frscolaire->paiements()->distinct('eleve_id')->count('eleve_id');
            $paiementsRecents = $frscolaire->paiements()
                ->with(['eleve.inscription'])
                ->orderBy('date_paiement', 'desc')
                ->limit(10)
                ->get();
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'frscolaire' => [
                        'id' => $frscolaire->id,
                        'designation' => $frscolaire->designation,
                        'description' => $frscolaire->description,
                        'montant' => $frscolaire->montant,
                        'montant_formate' => $frscolaire->montant_formate,
                        'type' => $frscolaire->type,
                        'type_libelle' => $frscolaire->type_libelle,
                        'obligatoire' => $frscolaire->obligatoire,
                        'classe' => $classeNomComplet,
                        'type_tranche' => $frscolaire->type_tranche,
                        'type_tranche_libelle' => $frscolaire->type_tranche_libelle,
                        'periode_tranche' => $frscolaire->periode_tranche,
                        'statut_tranche' => $frscolaire->statut_tranche,
                        'jours_restants' => $frscolaire->joursRestants(),
                        'date_limite' => $frscolaire->date_limite?->format('d/m/Y'),
                        'devise' => $frscolaire->devise->code ?? 'FC',
                        'etablissement' => $frscolaire->etablissement->nom ?? '',
                        'annee_scolaire' => $frscolaire->annees_scolaire->annee ?? '',
                        'actif' => $frscolaire->actif,
                        'total_percu' => number_format($totalPercu, 0, ',', ' ') . ' ' . ($frscolaire->devise->code ?? 'FC'),
                        'nombre_payeurs' => $nombrePayeurs,
                        'created_at' => $frscolaire->created_at->format('d/m/Y'),
                        'updated_at' => $frscolaire->updated_at->format('d/m/Y'),
                    ]
                ]);
            }
            
            return view('components.frscolaires.show', compact(
                'frscolaire', 
                'classeNomComplet',
                'totalPercu',
                'nombrePayeurs',
                'paiementsRecents'
            ));
            
        } catch (\Exception $e) {
            Log::error('Erreur affichage frais', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('admin.frais-scolaires.index')
                ->with('error', 'Erreur lors du chargement des détails: ' . $e->getMessage());
        }
    }

    // ============================================
    // 4. MÉTHODES D'ACTIVATION/DÉSACTIVATION
    // ============================================

    /**
     * ✅ DÉSACTIVER un frais (individuel)
     */
    public function desactiver(FrScolaire $frscolaire): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if ($frscolaire->paiements()->exists()) {
                return redirect()->back()
                    ->with('error', 'Impossible de désactiver ce frais car il est déjà utilisé dans des paiements.');
            }
            
            $frscolaire->actif = false;
            $frscolaire->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.frais-scolaires.index')
                ->with('success', "Le frais '{$frscolaire->designation}' a été désactivé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur désactivation frais', [
                'frais_id' => $frscolaire->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la désactivation: ' . $e->getMessage());
        }
    }

    /**
     * ✅ RÉACTIVER un frais désactivé
     */
    public function reactiver(FrScolaire $frscolaire): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $frscolaire->actif = true;
            $frscolaire->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.frais-scolaires.index')
                ->with('success', "Le frais '{$frscolaire->designation}' a été réactivé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réactivation frais', [
                'frais_id' => $frscolaire->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la réactivation: ' . $e->getMessage());
        }
    }

    /**
     * ✅ DÉSACTIVATION MULTIPLE de frais
     */
    public function massDesactiver(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $fraisIds = explode(',', $request->frais_ids);
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $frscolaires = FrScolaire::whereIn('id', $fraisIds)
                ->where('actif', true)
                ->get();
            
            $count = 0;
            $errors = [];
            
            foreach ($frscolaires as $frscolaire) {
                if ($frscolaire->paiements()->exists()) {
                    $errors[] = "'{$frscolaire->designation}' (utilisé dans des paiements)";
                    continue;
                }
                
                $frscolaire->actif = false;
                $frscolaire->save();
                $count++;
            }
            
            DB::commit();
            
            $message = "{$count} frais désactivé(s) avec succès.";
            if (count($errors) > 0) {
                $message .= " Non désactivés: " . implode(', ', $errors);
            }
            
            return redirect()
                ->route('admin.frais-scolaires.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur désactivation multiple', [
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la désactivation multiple: ' . $e->getMessage());
        }
    }

    /**
     * ✅ RÉACTIVATION MULTIPLE de frais
     */
    public function massReactiver(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $fraisIds = explode(',', $request->frais_ids);
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $frscolaires = FrScolaire::whereIn('id', $fraisIds)
                ->where('actif', false)
                ->get();
            $count = 0;
            
            foreach ($frscolaires as $frscolaire) {
                $frscolaire->actif = true;
                $frscolaire->save();
                $count++;
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.frais-scolaires.index')
                ->with('success', "{$count} frais réactivé(s) avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réactivation multiple', [
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la réactivation multiple: ' . $e->getMessage());
        }
    }

    /**
     * ✅ SUPPRESSION (désactivée - utiliser désactivation)
     */
    public function delete(FrScolaire $frscolaire): RedirectResponse
    {
        return redirect()
            ->route('admin.frais-scolaires.index')
            ->with('error', 'La suppression directe n\'est pas autorisée. Veuillez utiliser la désactivation.');
    }

    // ============================================
    // 5. MÉTHODES D'HISTORIQUE
    // ============================================

    /**
     * Afficher la liste des frais inactifs (historique)
     */
    public function historique(Request $request): View
    {
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $query = FrScolaire::with(['classe', 'classe.option', 'classe.section', 'devise', 'etablissement', 'annees_scolaire'])
            ->where('actif', false)
            ->orderBy('updated_at', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('designation', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('type_tranche', 'like', "%{$search}%")
                  ->orWhereHas('classe', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhereHas('option', function($opt) use ($search) {
                              $opt->where('nom_option', 'like', "%{$search}%");
                          })
                          ->orWhereHas('section', function($sec) use ($search) {
                              $sec->where('nom_section', 'like', "%{$search}%");
                          });
                  })
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  });
            });
        }
        
        // ✅ FILTRE ÉTABLISSEMENT UNIQUEMENT SI FOURNI (optionnel)
        if ($request->filled('etablissement_id')) {
            $query->where('etablissement_id', $request->etablissement_id);
        }
        
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }
        
        $frscolairesInactifs = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total' => FrScolaire::where('actif', false)->count(),
            'montant_total' => FrScolaire::where('actif', false)->sum('montant'),
            'par_type' => FrScolaire::where('actif', false)
                ->select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->pluck('total', 'type'),
            'par_mois' => FrScolaire::where('actif', false)
                ->select(DB::raw('DATE_FORMAT(updated_at, "%Y-%m") as mois'), DB::raw('count(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(6)
                ->pluck('total', 'mois'),
        ];
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $classes = Classe::with(['option', 'section'])->where('active', true)->orderBy('nom')->get();
        $types = FrScolaire::select('type')->distinct()->whereNotNull('type')->orderBy('type')->pluck('type');
        
        return view('components.frscolaires.historique', compact(
            'frscolairesInactifs',
            'stats',
            'etablissements',
            'academicYears',
            'classes',
            'types'
        ));
    }

    // ============================================
    // 6. MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Dupliquer un frais
     */
    public function duplicate($id): RedirectResponse
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $frscolaire = FrScolaire::findOrFail($id);
            
            if (!$frscolaire->actif) {
                return redirect()->back()
                    ->with('error', 'Impossible de dupliquer un frais inactif.');
            }
            
            $newFrscolaire = $frscolaire->replicate();
            $newFrscolaire->designation = $frscolaire->designation . ' (Copie)';
            $newFrscolaire->save();
            
            return redirect()
                ->route('admin.frais-scolaires.index')
                ->with('success', 'Frais dupliqué avec succès!');
                
        } catch (\Exception $e) {
            Log::error('Erreur duplication', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la duplication: ' . $e->getMessage());
        }
    }

    /**
     * Exporter les frais en CSV
     */
    public function export(Request $request)
    {
        $etablissementId = $request->get('etablissement_id');
        $format = $request->get('format', 'csv');
        
        $query = FrScolaire::with(['classe', 'classe.option', 'classe.section', 'devise', 'etablissement', 'annees_scolaire'])
            ->where('actif', true);
        
        // ✅ Filtre établissement si fourni (pour SUPER ADMIN)
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $frscolaires = $query->orderBy('designation')->get();
        
        if ($format === 'csv') {
            $filename = 'frais-' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];
            
            $callback = function() use ($frscolaires) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                
                fputcsv($file, [
                    'ID', 'Désignation', 'Description', 'Montant', 'Devise', 'Type', 
                    'Obligatoire', 'Classe', 'Option', 'Section', 'Type Tranche', 'Date Début', 'Date Fin',
                    'Ordre', 'Date Limite', 'Année scolaire', 'Établissement', 'Date création'
                ]);
                
                foreach ($frscolaires as $frais) {
                    $classeNom = $frais->classe->nom ?? 'Toutes classes';
                    $optionNom = $frais->classe && $frais->classe->option ? $frais->classe->option->nom_option : '';
                    $sectionNom = $frais->classe && $frais->classe->section ? ($frais->classe->section->nom_section ?? $frais->classe->section->nom) : '';
                    
                    fputcsv($file, [
                        $frais->id,
                        $frais->designation,
                        $frais->description,
                        $frais->montant,
                        $frais->devise->code ?? 'FC',
                        $frais->type_libelle ?? $frais->type,
                        $frais->obligatoire ? 'Oui' : 'Non',
                        $classeNom,
                        $optionNom,
                        $sectionNom,
                        $frais->type_tranche_libelle ?? $frais->type_tranche,
                        $frais->date_debut_tranche ? $frais->date_debut_tranche->format('d/m/Y') : '',
                        $frais->date_fin_tranche ? $frais->date_fin_tranche->format('d/m/Y') : '',
                        $frais->ordre_tranche,
                        $frais->date_limite ? $frais->date_limite->format('d/m/Y') : '',
                        $frais->annees_scolaire->annee ?? $frais->annees_scolaire->code ?? '',
                        $frais->etablissement->nom ?? '',
                        $frais->created_at->format('d/m/Y')
                    ]);
                }
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        $pdf = Pdf::loadView('pdf.frscolaires-export', [
            'frscolaires' => $frscolaires,
            'date' => now()->format('d/m/Y')
        ]);
        
        return $pdf->download('frais-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Page de succès pour création multiple
     */
    public function multipleSuccess($batchId): RedirectResponse
    {
        $count = FrScolaire::where('batch_id', $batchId)->count();
        return redirect()
            ->route('admin.frais-scolaires.index')
            ->with('success', "$count frais créé(s) avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    /**
     * Page de succès pour mise à jour multiple
     */
    public function multipleUpdateSuccess($batchId): RedirectResponse
    {
        $count = FrScolaire::where('batch_id', $batchId)->count();
        return redirect()
            ->route('admin.frais-scolaires.index')
            ->with('success', "$count frais mis à jour avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    /**
     * Obtenir la liste des tranches pour une année/classe
     */
    public function getTranches(Request $request): JsonResponse
    {
        $anneeScolaireId = $request->get('annee_scolaire_id');
        $classeId = $request->get('classe_id');
        
        // ✅ ScopeByEtablissement s'en charge
        $query = FrScolaire::where('actif', true)
            ->whereNotNull('type_tranche')
            ->where('type_tranche', '!=', 'unique')
            ->orderBy('ordre_tranche');
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }
        
        if ($classeId) {
            $query->where('classe_id', $classeId);
        }
        
        $tranches = $query->get()->map(function($frais) {
            // ✅ Construction du nom de classe
            $classeNom = $frais->classe->nom ?? 'Toutes les classes';
            if ($frais->classe && $frais->classe->option) {
                $classeNom .= ' - ' . $frais->classe->option->nom_option;
            }
            
            return [
                'id' => $frais->id,
                'designation' => $frais->designation,
                'type_tranche' => $frais->type_tranche,
                'libelle' => $frais->type_tranche_libelle,
                'montant' => $frais->montant,
                'montant_formate' => $frais->montant_formate,
                'classe' => $classeNom,
                'date_debut' => $frais->date_debut_tranche ? $frais->date_debut_tranche->format('d/m/Y') : null,
                'date_fin' => $frais->date_fin_tranche ? $frais->date_fin_tranche->format('d/m/Y') : null,
                'ordre' => $frais->ordre_tranche,
                'statut' => $frais->statut_tranche,
                'jours_restants' => $frais->joursRestants(),
            ];
        });
        
        return response()->json($tranches);
    }
}