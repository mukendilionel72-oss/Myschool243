<?php

namespace App\Http\Controllers;

use App\Models\TypeEvaluation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TypeEvaluationsController extends Controller
{
    // ============================================
    // 1. MÉTHODES DE LISTE, RECHERCHE, FILTRES
    // ============================================
    
    public function index(Request $request): View
    {
        $query = TypeEvaluation::query();
        
        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('nom', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // ============ FILTRES ============
        if ($request->filled('active')) {
            $query->where('active', $request->boolean('active'));
        }
        
        if ($request->filled('est_tj')) {
            $query->where('est_tj', $request->boolean('est_tj'));
        }
        
        if ($request->filled('est_examen')) {
            $query->where('est_examen', $request->boolean('est_examen'));
        }
        
        if ($request->filled('est_epreuve_nationale')) {
            $query->where('est_epreuve_nationale', $request->boolean('est_epreuve_nationale'));
        }
        
        // ============ TRI ============
        $sortByType = $request->get('sort_by_type', 'ordre_affichage');
        $sortDirType = $request->get('sort_dir_type', 'asc');
        
        if (!in_array($sortByType, ['code', 'nom', 'valeur_sur_defaut', 'coefficient_defaut', 'ordre_affichage', 'created_at'])) {
            $sortByType = 'ordre_affichage';
        }
        
        if (!in_array($sortDirType, ['asc', 'desc'])) {
            $sortDirType = 'asc';
        }
        
        $query->orderBy($sortByType, $sortDirType);
        
        // ============ PAGINATION ============
        $typeEvaluations = $query->paginate(8)->withQueryString();
        
        // ============ STATISTIQUES ============
        $stats = [
            'total' => TypeEvaluation::count(),
            'actifs' => TypeEvaluation::where('active', true)->count(),
            'inactifs' => TypeEvaluation::where('active', false)->count(),
            'tj' => TypeEvaluation::where('est_tj', true)->count(),
            'examens' => TypeEvaluation::where('est_examen', true)->count(),
            'epreuves_nationales' => TypeEvaluation::where('est_epreuve_nationale', true)->count(),
            'autres' => TypeEvaluation::where('est_tj', false)
                ->where('est_examen', false)
                ->where('est_epreuve_nationale', false)
                ->count(),
        ];
        
        // ============ RETOUR DE LA VUE ============
        return view('components.type-evaluations.index', [
            'typesEvaluation' => $typeEvaluations,
            'stats' => $stats,
            'sortByType' => $sortByType,
            'sortDirType' => $sortDirType,
        ]);
    }

    /**
     * Recherche de types d'évaluation pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        $typeEvaluations = TypeEvaluation::where('active', true)
            ->where(function($q) use ($query) {
                $q->where('code', 'like', "%{$query}%")
                  ->orWhere('nom', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->orderBy('ordre_affichage')
            ->limit(20)
            ->get()
            ->map(function($type) {
                return [
                    'id' => $type->id,
                    'code' => $type->code,
                    'nom' => $type->nom,
                    'description' => $type->description,
                    'valeur_sur_defaut' => $type->valeur_sur_defaut,
                    'coefficient_defaut' => $type->coefficient_defaut,
                    'categorie' => $type->categorie,
                    'couleur' => $type->couleur,
                    'icone' => $type->icone,
                    'est_tj' => $type->est_tj,
                    'est_examen' => $type->est_examen,
                    'est_epreuve_nationale' => $type->est_epreuve_nationale,
                    'active' => $type->active,
                    'ordre_affichage' => $type->ordre_affichage,
                ];
            });
        
        return response()->json($typeEvaluations);
    }

    /**
     * Filtres rapides
     */
    public function quickFilter(Request $request): JsonResponse
    {
        $query = TypeEvaluation::query();
        
        if ($request->filled('active')) {
            $query->where('active', $request->boolean('active'));
        }
        
        if ($request->filled('est_tj')) {
            $query->where('est_tj', $request->boolean('est_tj'));
        }
        
        if ($request->filled('est_examen')) {
            $query->where('est_examen', $request->boolean('est_examen'));
        }
        
        if ($request->filled('est_epreuve_nationale')) {
            $query->where('est_epreuve_nationale', $request->boolean('est_epreuve_nationale'));
        }
        
        $typeEvaluations = $query->limit(50)->get()->map(function ($type) {
            return [
                'id' => $type->id,
                'code' => $type->code,
                'nom' => $type->nom,
                'categorie' => $type->categorie,
                'valeur_sur_defaut' => $type->valeur_sur_defaut,
                'coefficient_defaut' => $type->coefficient_defaut,
                'est_tj' => $type->est_tj,
                'est_examen' => $type->est_examen,
                'est_epreuve_nationale' => $type->est_epreuve_nationale,
                'active' => $type->active,
            ];
        });
        
        return response()->json([
            'total' => $query->count(),
            'type_evaluations' => $typeEvaluations
        ]);
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total' => TypeEvaluation::count(),
            'actifs' => TypeEvaluation::where('active', true)->count(),
            'inactifs' => TypeEvaluation::where('active', false)->count(),
            'tj' => TypeEvaluation::where('est_tj', true)->count(),
            'examens' => TypeEvaluation::where('est_examen', true)->count(),
            'epreuves_nationales' => TypeEvaluation::where('est_epreuve_nationale', true)->count(),
            'par_categorie' => [
                'tj' => TypeEvaluation::where('est_tj', true)->count(),
                'examens' => TypeEvaluation::where('est_examen', true)->count(),
                'nationales' => TypeEvaluation::where('est_epreuve_nationale', true)->count(),
                'interros' => TypeEvaluation::where('code', 'INTERRO')->count(),
                'devoirs' => TypeEvaluation::where('code', 'DEVOIR')->count(),
                'tp' => TypeEvaluation::where('code', 'TP')->count(),
                'compositions' => TypeEvaluation::where('code', 'COMPOSITION')->count(),
                'rattrapages' => TypeEvaluation::where('code', 'RATTRAPAGE')->count(),
            ],
        ];
        
        return response()->json($stats);
    }

    /**
 * Gère à la fois l'affichage des détails et la redirection vers l'édition multiple
 * 
 * @param Request $request
 * @param mixed $id
 * @return View|RedirectResponse
 */
public function show(Request $request, $id = null)
{
    // CAS 1: Édition multiple - rediriger vers editMultiple
    if ($request->has('ids')) {
        Log::info('Redirection vers editMultiple depuis show', [
            'ids' => $request->ids
        ]);
        return $this->editMultiple($request);
    }
    
    // CAS 2: Affichage des détails d'un type spécifique
    if ($id) {
        $typeEvaluation = TypeEvaluation::findOrFail($id);
        return view('components.type-evaluations.show', compact('typeEvaluation'));
    }
    
    // CAS 3: Ni IDs ni ID - rediriger vers la liste
    return redirect()->route('admin.types-evaluation.index')
        ->with('error', 'Paramètres invalides.');
}
    // ============================================
    // 2. MÉTHODES DE CRÉATION
    // ============================================

    /**
     * Formulaire de création simple
     */
    public function create(): View
    {
        return view('components.type-evaluations.create');
    }

    /**
     * Formulaire de création multiple
     */
    public function createMultiple(): View
    {
        return view('components.type-evaluations.type-evaluations-form');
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
            return redirect()->route('admin.types-evaluation.index')
                ->with('error', 'Aucun type d\'évaluation sélectionné pour la modification.');
        }
        
        $typeEvaluationIds = explode(',', $ids);
        
        if (empty($typeEvaluationIds)) {
            Log::warning('editMultiple: IDs invalides', ['ids' => $ids]);
            return redirect()->route('admin.types-evaluation.index')
                ->with('error', 'IDs de types d\'évaluation invalides.');
        }
        
        Log::info('editMultiple: IDs reçus', ['typeEvaluationIds' => $typeEvaluationIds]);
        
        $typeEvaluations = TypeEvaluation::whereIn('id', $typeEvaluationIds)
            ->get();
        
        Log::info('editMultiple: Types trouvés', [
            'count' => $typeEvaluations->count(),
            'ids_trouves' => $typeEvaluations->pluck('id')->toArray()
        ]);
        
        if ($typeEvaluations->count() !== count($typeEvaluationIds)) {
            $idsTrouves = $typeEvaluations->pluck('id')->toArray();
            $idsManquants = array_diff($typeEvaluationIds, $idsTrouves);
            
            Log::warning('editMultiple: Types manquants', ['ids_manquants' => $idsManquants]);
            
            return redirect()->route('admin.types-evaluation.index')
                ->with('error', 'Certains types d\'évaluation sélectionnés n\'existent pas (IDs: ' . implode(', ', $idsManquants) . ').');
        }
        
        $inactifs = $typeEvaluations->where('active', false);
        if ($inactifs->isNotEmpty()) {
            $noms = $inactifs->pluck('nom')->implode(', ');
            
            Log::warning('editMultiple: Types inactifs détectés', ['noms' => $noms]);
            
            return redirect()->route('admin.types-evaluation.index')
                ->with('error', "Impossible de modifier les types inactifs : {$noms}");
        }
        
        $firstType = $typeEvaluations->first();
        
        Log::info('editMultiple: Préparation du rendu', [
            'vue' => 'components.type-evaluations.type-evaluations-form',
            'nbre_types' => $typeEvaluations->count(),
            'premier_type' => $firstType ? $firstType->nom : null
        ]);
        
        try {
            $view = view('components.type-evaluations.type-evaluations-form', [
                'typeEvaluations' => $typeEvaluations,
                'firstType' => $firstType,
                'isEditMode' => true,
                'isMassEdit' => true,
                'disable_code' => true,
                'form_action' => route('admin.types-evaluation.update.multiple'),
                'form_method' => 'PUT',
                'batch_id' => 'EDIT-TYPES-' . strtoupper(Str::random(10)) . '-' . $typeEvaluationIds[0],
            ]);
            
            Log::info('editMultiple: Rendu effectué avec succès');
            return $view;
            
        } catch (\Exception $e) {
            Log::error('editMultiple: Erreur lors du rendu', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.types-evaluation.index')
                ->with('error', 'Erreur lors du chargement du formulaire: ' . $e->getMessage());
        }
    }


    /**
     * ✅ GÉNÉRER UN CODE UNIQUE À PARTIR DU NOM
     */
    private function generateCodeFromNom(string $nom): string
    {
        // Convertir en majuscules
        $code = strtoupper($nom);
        
        // Remplacer les caractères accentués
        $code = str_replace(
            ['À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'Ÿ', 'Ç', 'Ñ'],
            ['A', 'A', 'A', 'A', 'A', 'A', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 'Y', 'C', 'N'],
            $code
        );
        
        // Remplacer les espaces et tirets par des underscores
        $code = preg_replace('/[\s\-]+/', '_', $code);
        
        // Supprimer les caractères non alphanumériques (sauf underscore)
        $code = preg_replace('/[^A-Z0-9_]/', '', $code);
        
        // Limiter à 50 caractères (max de la colonne)
        $code = substr($code, 0, 50);
        
        // Supprimer les underscores en début et fin
        $code = trim($code, '_');
        
        // Si le code est vide, générer un code par défaut
        if (empty($code)) {
            $code = 'TYPE_' . strtoupper(Str::random(5));
        }
        
        // Vérifier l'unicité
        $originalCode = $code;
        $counter = 1;
        
        while (TypeEvaluation::where('code', $code)->exists()) {
            $suffix = '_' . $counter;
            $code = substr($originalCode, 0, 50 - strlen($suffix)) . $suffix;
            $counter++;
        }
        
        return $code;
    }

    /**
     * Création simple d'un type d'évaluation
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:100',
            'description' => 'nullable|string',
            'valeur_sur_defaut' => 'required|numeric|min:0.5|max:999.99',
            'coefficient_defaut' => 'required|numeric|min:0.1|max:10',
            'est_tj' => 'nullable|boolean',
            'est_examen' => 'nullable|boolean',
            'est_epreuve_nationale' => 'nullable|boolean',
            'ordre_affichage' => 'nullable|integer|min:0',
            'active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $data = $request->all();
            $data['est_tj'] = $request->boolean('est_tj');
            $data['est_examen'] = $request->boolean('est_examen');
            $data['est_epreuve_nationale'] = $request->boolean('est_epreuve_nationale');
            $data['active'] = $request->boolean('active', true);
            
            // Vérifier qu'un seul flag est actif
            $flagsCount = ($data['est_tj'] ? 1 : 0) + ($data['est_examen'] ? 1 : 0) + ($data['est_epreuve_nationale'] ? 1 : 0);
            
            if ($flagsCount > 1) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['est_examen' => 'Un type ne peut avoir qu\'une seule catégorie (TJ, Examen ou Épreuve nationale).']);
            }
            
            // ✅ GÉNÉRATION AUTOMATIQUE DU CODE
            if (empty($request->code)) {
                $data['code'] = $this->generateCodeFromNom($data['nom']);
            } else {
                // Vérifier l'unicité du code fourni
                $data['code'] = strtoupper($request->code);
                if (TypeEvaluation::where('code', $data['code'])->exists()) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['code' => 'Ce code existe déjà. Veuillez en choisir un autre.']);
                }
            }

            $typeEvaluation = TypeEvaluation::create($data);

            DB::commit();

            return redirect()
                ->route('admin.types-evaluation.index')
                ->with('success', 'Type d\'évaluation créé avec succès! Code généré: ' . $typeEvaluation->code);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création type évaluation', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Création multiple de types d'évaluation
     */
    public function storeMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'type_evaluations' => 'required|array|min:1',
                'type_evaluations.*.nom' => 'required|string|max:100',
                'type_evaluations.*.description' => 'nullable|string',
                'type_evaluations.*.valeur_sur_defaut' => 'required|numeric|min:0.5|max:999.99',
                'type_evaluations.*.coefficient_defaut' => 'required|numeric|min:0.1|max:10',
                'type_evaluations.*.est_tj' => 'nullable|boolean',
                'type_evaluations.*.est_examen' => 'nullable|boolean',
                'type_evaluations.*.est_epreuve_nationale' => 'nullable|boolean',
                'type_evaluations.*.ordre_affichage' => 'nullable|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'TYPE-EVALUATIONS-BATCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            
            $typeEvaluations = [];
            $typeEvaluationsData = $request->type_evaluations;
            $errors = [];
            $created = [];
            $alreadyExists = [];

            foreach ($typeEvaluationsData as $index => $typeData) {
                try {
                    // Vérifier si un type avec le même nom existe déjà
                    $existingType = TypeEvaluation::where('nom', $typeData['nom'])
                        ->orWhere('code', $this->generateCodeFromNom($typeData['nom']))
                        ->first();
                    
                    if ($existingType) {
                        $alreadyExists[] = "Le type '{$typeData['nom']}' (code: {$existingType->code}) existe déjà.";
                        continue;
                    }
                    
                    // Vérifier la cohérence des flags
                    $estTj = filter_var($typeData['est_tj'] ?? false, FILTER_VALIDATE_BOOLEAN);
                    $estExamen = filter_var($typeData['est_examen'] ?? false, FILTER_VALIDATE_BOOLEAN);
                    $estEpreuveNationale = filter_var($typeData['est_epreuve_nationale'] ?? false, FILTER_VALIDATE_BOOLEAN);
                    
                    $flagsCount = ($estTj ? 1 : 0) + ($estExamen ? 1 : 0) + ($estEpreuveNationale ? 1 : 0);
                    
                    if ($flagsCount > 1) {
                        $errors[] = "Le type '{$typeData['nom']}' ne peut avoir qu'une seule catégorie.";
                        continue;
                    }
                    
                    // ✅ GÉNÉRATION AUTOMATIQUE DU CODE
                    $code = $this->generateCodeFromNom($typeData['nom']);

                    $typeCreateData = [
                        'code' => $code,
                        'nom' => $typeData['nom'],
                        'description' => $typeData['description'] ?? null,
                        'valeur_sur_defaut' => $typeData['valeur_sur_defaut'],
                        'coefficient_defaut' => $typeData['coefficient_defaut'],
                        'est_tj' => $estTj,
                        'est_examen' => $estExamen,
                        'est_epreuve_nationale' => $estEpreuveNationale,
                        'ordre_affichage' => $typeData['ordre_affichage'] ?? 0,
                        'active' => true,
                    ];

                    Log::info('Données type à créer', [
                        'index' => $index,
                        'data' => $typeCreateData
                    ]);

                    $typeEvaluation = TypeEvaluation::create($typeCreateData);
                    $typeEvaluations[] = $typeEvaluation;
                    $created[] = $typeEvaluation->code;

                    Log::info('Type d\'évaluation créé', [
                        'type_id' => $typeEvaluation->id,
                        'code' => $typeEvaluation->code,
                        'nom' => $typeEvaluation->nom,
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour le type à l'index $index ({$typeData['nom']}): " . $e->getMessage();
                    Log::error('Erreur création type', [
                        'index' => $index,
                        'nom' => $typeData['nom'] ?? 'Inconnu',
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if (count($typeEvaluations) === 0 && count($alreadyExists) > 0) {
                DB::rollBack();
                
                $message = "Aucun nouveau type créé. ";
                if (count($alreadyExists) > 0) {
                    $message .= implode(' ', $alreadyExists);
                }
                
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'data' => [
                        'already_exists' => $alreadyExists,
                        'errors' => $errors
                    ]
                ], 422);
            }

            DB::commit();

            $successCount = count($typeEvaluations);
            $codesList = implode(', ', array_map(function($t) { return $t->code; }, $typeEvaluations));
            
            $message = "$successCount type(s) d'évaluation créé(s) avec succès! Codes: $codesList";
            
            if (count($alreadyExists) > 0) {
                $message .= " Types déjà existants: " . implode(', ', $alreadyExists);
            }
            
            if (count($errors) > 0) {
                $message .= " Erreurs: " . implode(', ', $errors);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
               'redirect_url' => route('admin.types-evaluation.multiple.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'count' => $successCount,
                    'codes' => array_map(function($t) { return $t->code; }, $typeEvaluations),
                    'already_exists' => $alreadyExists,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique création multiple types', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création multiple: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Créer les types d'évaluation par défaut
     */
    public function createDefault(): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $defaultTypes = [
                ['code' => 'INTERRO', 'nom' => 'Interrogation', 'valeur_sur_defaut' => 10, 'coefficient_defaut' => 1, 'est_tj' => true],
                ['code' => 'DEVOIR', 'nom' => 'Devoir', 'valeur_sur_defaut' => 20, 'coefficient_defaut' => 2, 'est_examen' => true],
                ['code' => 'EXAMEN', 'nom' => 'Examen', 'valeur_sur_defaut' => 50, 'coefficient_defaut' => 3, 'est_examen' => true],
                ['code' => 'TP', 'nom' => 'Travaux Pratiques', 'valeur_sur_defaut' => 20, 'coefficient_defaut' => 1.5, 'est_tj' => true],
                ['code' => 'COMPOSITION', 'nom' => 'Composition', 'valeur_sur_defaut' => 30, 'coefficient_defaut' => 2, 'est_examen' => true],
                ['code' => 'RATTRAPAGE', 'nom' => 'Examen de Rattrapage', 'valeur_sur_defaut' => 50, 'coefficient_defaut' => 3, 'est_examen' => true],
                ['code' => 'ENAFEP', 'nom' => 'ENAFEP', 'valeur_sur_defaut' => 50, 'coefficient_defaut' => 4, 'est_epreuve_nationale' => true],
                ['code' => 'EXETAT', 'nom' => 'EXETAT', 'valeur_sur_defaut' => 50, 'coefficient_defaut' => 4, 'est_epreuve_nationale' => true],
                ['code' => 'PROJET', 'nom' => 'Projet', 'valeur_sur_defaut' => 20, 'coefficient_defaut' => 2, 'est_tj' => false],
                ['code' => 'PARTICIP', 'nom' => 'Participation', 'valeur_sur_defaut' => 5, 'coefficient_defaut' => 0.5, 'est_tj' => false],
            ];
            
            $created = [];
            $alreadyExists = [];
            
            foreach ($defaultTypes as $typeData) {
                // Vérifier si le type existe déjà
                $existingType = TypeEvaluation::where('code', $typeData['code'])
                    ->orWhere('nom', $typeData['nom'])
                    ->first();
                
                if ($existingType) {
                    $alreadyExists[] = $typeData['code'] . ' (' . $typeData['nom'] . ')';
                    continue;
                }
                
                $typeData['active'] = true;
                $typeData['ordre_affichage'] = TypeEvaluation::max('ordre_affichage') + 10;
                
                $type = TypeEvaluation::create($typeData);
                $created[] = $type;
            }
            
            DB::commit();

            $message = count($created) . ' types d\'évaluation par défaut créés avec succès!';
            
            if (count($created) > 0) {
                $codes = implode(', ', array_map(function($t) { return $t->code; }, $created));
                $message .= ' Codes: ' . $codes;
            }
            
            if (count($alreadyExists) > 0) {
                $message .= ' Types déjà existants: ' . implode(', ', $alreadyExists);
            }
            
            if (count($created) === 0) {
                return redirect()
                    ->route('admin.types-evaluation.index')
                    ->with('info', $message);
            }

            return redirect()
                ->route('admin.types-evaluation.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création types par défaut', [
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    // ============================================
    // 3. MÉTHODES DE MODIFICATION
    // ============================================

    /**
     * Formulaire d'édition simple
     */
    public function edit($id): View|RedirectResponse
    {
        $typeEvaluation = TypeEvaluation::findOrFail($id);
        
        if (!$typeEvaluation->active) {
            return redirect()->route('admin.types-evaluation.index')
                ->with('error', 'Impossible de modifier un type d\'évaluation inactif.');
        }
        
        return view('components.type-evaluations.edit', compact('typeEvaluation'));
    }

    /**
     * Mise à jour simple
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $typeEvaluation = TypeEvaluation::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'code' => 'sometimes|string|max:50|unique:type_evaluations,code,' . $id,
            'nom' => 'sometimes|required|string|max:100',
            'description' => 'nullable|string',
            'valeur_sur_defaut' => 'sometimes|required|numeric|min:0.5|max:999.99',
            'coefficient_defaut' => 'sometimes|required|numeric|min:0.1|max:10',
            'est_tj' => 'nullable|boolean',
            'est_examen' => 'nullable|boolean',
            'est_epreuve_nationale' => 'nullable|boolean',
            'ordre_affichage' => 'nullable|integer|min:0',
            'active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $data = $request->all();
            $data['est_tj'] = $request->boolean('est_tj');
            $data['est_examen'] = $request->boolean('est_examen');
            $data['est_epreuve_nationale'] = $request->boolean('est_epreuve_nationale');
            $data['active'] = $request->boolean('active', $typeEvaluation->active);
            
            // Vérifier qu'un seul flag est actif
            $flagsCount = ($data['est_tj'] ? 1 : 0) + ($data['est_examen'] ? 1 : 0) + ($data['est_epreuve_nationale'] ? 1 : 0);
            
            if ($flagsCount > 1) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['est_examen' => 'Un type ne peut avoir qu\'une seule catégorie (TJ, Examen ou Épreuve nationale).']);
            }

            $typeEvaluation->update($data);

            DB::commit();

            return redirect()
                ->route('admin.types-evaluation.index')
                ->with('success', 'Type d\'évaluation mis à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour type évaluation', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    // ============================================
    // 4. MÉTHODES D'ACTIVATION/DÉSACTIVATION
    // ============================================

    /**
     * Désactiver un type d'évaluation
     */
    public function desactiver(TypeEvaluation $typeEvaluation): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if ($typeEvaluation->evaluations()->exists()) {
                return redirect()->back()
                    ->with('error', 'Impossible de désactiver ce type car il est déjà utilisé dans des évaluations.');
            }
            
            $typeEvaluation->active = false;
            $typeEvaluation->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.types-evaluation.index')
                ->with('success', "Le type '{$typeEvaluation->nom}' a été désactivé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur désactivation type évaluation', [
                'type_id' => $typeEvaluation->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la désactivation: ' . $e->getMessage());
        }
    }

    /**
     * Réactiver un type d'évaluation
     */
    public function reactiver(TypeEvaluation $typeEvaluation): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $typeEvaluation->active = true;
            $typeEvaluation->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.types-evaluation.index')
                ->with('success', "Le type '{$typeEvaluation->nom}' a été réactivé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réactivation type évaluation', [
                'type_id' => $typeEvaluation->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la réactivation: ' . $e->getMessage());
        }
    }

    /**
     * Mise à jour multiple des types d'évaluation
     */
    public function updateMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'type_evaluations' => 'required|array|min:1',
                'type_evaluations.*.id' => 'required|exists:type_evaluations,id',
                'type_evaluations.*.nom' => 'sometimes|required|string|max:100',
                'type_evaluations.*.valeur_sur_defaut' => 'sometimes|required|numeric|min:0.5|max:999.99',
                'type_evaluations.*.coefficient_defaut' => 'sometimes|required|numeric|min:0.1|max:10',
                'type_evaluations.*.est_tj' => 'nullable|boolean',
                'type_evaluations.*.est_examen' => 'nullable|boolean',
                'type_evaluations.*.est_epreuve_nationale' => 'nullable|boolean',
                'type_evaluations.*.ordre_affichage' => 'nullable|integer|min:0',
                'type_evaluations.*.active' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'TYPE-EVALUATIONS-UPDATE-' . strtoupper(Str::random(10));
            $typeEvaluationsData = $request->type_evaluations;
            $updatedCount = 0;
            $errors = [];

            foreach ($typeEvaluationsData as $index => $typeData) {
                try {
                    if (!isset($typeData['id'])) {
                        $errors[] = "Le type à l'index $index n'a pas d'ID fourni";
                        continue;
                    }
                    
                    $typeEvaluation = TypeEvaluation::find($typeData['id']);
                    
                    if (!$typeEvaluation) {
                        $errors[] = "Type ID {$typeData['id']} non trouvé";
                        continue;
                    }
                    
                    if (!$typeEvaluation->active) {
                        $errors[] = "Impossible de modifier le type '{$typeEvaluation->nom}' car il est inactif";
                        continue;
                    }
                    
                    $updateData = [];

                    $allowedFields = [
                        'nom', 'valeur_sur_defaut', 'coefficient_defaut',
                        'est_tj', 'est_examen', 'est_epreuve_nationale', 
                        'ordre_affichage', 'active'
                    ];
                    
                    foreach ($allowedFields as $field) {
                        if (isset($typeData[$field])) {
                            if (in_array($field, ['est_tj', 'est_examen', 'est_epreuve_nationale', 'active'])) {
                                $updateData[$field] = filter_var($typeData[$field], FILTER_VALIDATE_BOOLEAN);
                            } else {
                                $updateData[$field] = $typeData[$field];
                            }
                        }
                    }

                    // Vérifier la cohérence des flags (un seul maximum)
                    $estTj = $updateData['est_tj'] ?? $typeEvaluation->est_tj;
                    $estExamen = $updateData['est_examen'] ?? $typeEvaluation->est_examen;
                    $estNational = $updateData['est_epreuve_nationale'] ?? $typeEvaluation->est_epreuve_nationale;
                    
                    $flagsCount = ($estTj ? 1 : 0) + ($estExamen ? 1 : 0) + ($estNational ? 1 : 0);
                    
                    if ($flagsCount > 1) {
                        $errors[] = "Le type '{$typeEvaluation->nom}' ne peut avoir qu'une seule catégorie (TJ, Examen ou Épreuve nationale).";
                        continue;
                    }

                    if (!empty($updateData)) {
                        $typeEvaluation->update($updateData);
                    }
                    
                    $updatedCount++;

                    Log::info('Type d\'évaluation mis à jour', [
                        'type_id' => $typeEvaluation->id,
                        'nom' => $typeEvaluation->nom,
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour le type ID {$typeData['id']}: " . $e->getMessage();
                    Log::error('Erreur mise à jour type', [
                        'type_id' => $typeData['id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($updatedCount === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun type d\'évaluation n\'a pu être mis à jour',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $message = "$updatedCount type(s) d'évaluation mis à jour avec succès!";
            if (count($errors) > 0) {
                $message .= " (" . count($errors) . " erreur(s))";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
               'redirect_url' => route('admin.types-evaluation.multiple.update.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'updated' => $updatedCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique mise à jour multiple types', [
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
     * Récupérer les détails d'un type d'évaluation pour le modal AJAX
     */
    public function getDetails($id): JsonResponse
    {
        try {
            $typeEvaluation = TypeEvaluation::with('evaluations')->findOrFail($id);
            
            $stats = $typeEvaluation->getUtilisationStats();
            
            $data = [
                'id' => $typeEvaluation->id,
                'code' => $typeEvaluation->code,
                'nom' => $typeEvaluation->nom,
                'description' => $typeEvaluation->description,
                'valeur_sur_defaut' => $typeEvaluation->valeur_sur_defaut,
                'coefficient_defaut' => $typeEvaluation->coefficient_defaut,
                'est_tj' => $typeEvaluation->est_tj,
                'est_examen' => $typeEvaluation->est_examen,
                'est_epreuve_nationale' => $typeEvaluation->est_epreuve_nationale,
                'categorie' => $typeEvaluation->categorie,
                'couleur' => $typeEvaluation->couleur,
                'icone' => $typeEvaluation->icone,
                'ordre_affichage' => $typeEvaluation->ordre_affichage,
                'active' => $typeEvaluation->active,
                'total_evaluations' => $stats['total_evaluations'] ?? 0,
                'valeur_moyenne' => $stats['valeur_moyenne'] ?? null,
                'derniere_utilisation' => $stats['derniere_utilisation'] ? 
                    (is_string($stats['derniere_utilisation']) ? $stats['derniere_utilisation'] : 
                    $stats['derniere_utilisation']->format('d/m/Y')) : 'Jamais',
                'created_at' => $typeEvaluation->created_at ? $typeEvaluation->created_at->format('d/m/Y H:i') : null,
                'updated_at' => $typeEvaluation->updated_at ? $typeEvaluation->updated_at->format('d/m/Y H:i') : null,
            ];
            
            return response()->json([
                'success' => true,
                'type' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement détails type', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des détails: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Désactivation multiple de types d'évaluation
     */
    public function massDesactiver(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $typeIds = explode(',', $request->type_ids);
            $types = TypeEvaluation::whereIn('id', $typeIds)
                ->where('active', true)
                ->get();
            
            $count = 0;
            $errors = [];
            
            foreach ($types as $type) {
                if ($type->evaluations()->exists()) {
                    $errors[] = "'{$type->nom}' (utilisé dans des évaluations)";
                    continue;
                }
                
                $type->active = false;
                $type->save();
                $count++;
            }
            
            DB::commit();
            
            $message = "{$count} type(s) d'évaluation désactivé(s) avec succès.";
            if (count($errors) > 0) {
                $message .= " Non désactivés: " . implode(', ', $errors);
            }
            
            return redirect()
                ->route('admin.types-evaluation.index')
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
     * Réactivation multiple de types d'évaluation
     */
    public function massReactiver(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $typeIds = explode(',', $request->type_ids);
            $types = TypeEvaluation::whereIn('id', $typeIds)
                ->where('active', false)
                ->get();
            $count = 0;
            
            foreach ($types as $type) {
                // Vérifier si le type existe déjà
                if ($type->evaluations()->exists()) {
                    // Peut être réactivé même s'il a des évaluations
                }
                
                $type->active = true;
                $type->save();
                $count++;
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.types-evaluation.index')
                ->with('success', "{$count} type(s) d'évaluation réactivé(s) avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réactivation multiple', [
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la réactivation multiple: ' . $e->getMessage());
        }
    }

    // ============================================
    // 5. MÉTHODES DE SUPPRESSION
    // ============================================

    /**
     * Supprimer un type d'évaluation
     */
    public function delete(TypeEvaluation $typeEvaluation): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if ($typeEvaluation->evaluations()->exists()) {
                return redirect()->back()
                    ->with('error', 'Impossible de supprimer ce type car il est déjà utilisé dans des évaluations.');
            }
            
            $typeEvaluation->delete();
            
            DB::commit();
            
            return redirect()
                ->route('admin.types-evaluation.index')
                ->with('success', 'Type d\'évaluation supprimé avec succès!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression type évaluation', [
                'type_id' => $typeEvaluation->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    // ============================================
    // 6. MÉTHODES D'HISTORIQUE
    // ============================================

    /**
     * Afficher la liste des types inactifs (historique)
     */
    public function historique(Request $request): View
    {
        $query = TypeEvaluation::where('active', false)
            ->orderBy('updated_at', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('nom', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('est_tj')) {
            $query->where('est_tj', $request->boolean('est_tj'));
        }
        
        if ($request->filled('est_examen')) {
            $query->where('est_examen', $request->boolean('est_examen'));
        }
        
        if ($request->filled('est_epreuve_nationale')) {
            $query->where('est_epreuve_nationale', $request->boolean('est_epreuve_nationale'));
        }
        
        $typeEvaluationsInactifs = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total' => TypeEvaluation::where('active', false)->count(),
            'par_mois' => TypeEvaluation::where('active', false)
                ->select(DB::raw('DATE_FORMAT(updated_at, "%Y-%m") as mois'), DB::raw('count(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(6)
                ->pluck('total', 'mois'),
        ];
        
        return view('components.type-evaluations.historique', compact(
            'typeEvaluationsInactifs',
            'stats'
        ));
    }

    // ============================================
    // 7. MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Dupliquer un type d'évaluation
     */
    public function duplicate($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $typeEvaluation = TypeEvaluation::findOrFail($id);
            
            if (!$typeEvaluation->active) {
                return redirect()->back()
                    ->with('error', 'Impossible de dupliquer un type inactif.');
            }
            
            // Vérifier si un type avec un nom similaire existe déjà
            $existingType = TypeEvaluation::where('nom', $typeEvaluation->nom . ' (Copie)')
                ->orWhere('code', $typeEvaluation->code . '_COPY')
                ->first();
                
            if ($existingType) {
                return redirect()->back()
                    ->with('info', 'Un type similaire existe déjà. Utilisez un nom différent.');
            }
            
            $newType = $typeEvaluation->replicate();
            $newType->code = $this->generateCodeFromNom($typeEvaluation->nom . '_COPY');
            $newType->nom = $typeEvaluation->nom . ' (Copie)';
            $newType->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.types-evaluation.index')
                ->with('success', 'Type d\'évaluation dupliqué avec succès! Code: ' . $newType->code);
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur duplication', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la duplication: ' . $e->getMessage());
        }
    }

    /**
     * Page de succès pour création multiple
     */
    public function multipleSuccess($batchId): RedirectResponse
    {
        return redirect()
            ->route('admin.types-evaluation.index')
            ->with('success', "Types d'évaluation créés avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    /**
     * Page de succès pour mise à jour multiple
     */
    public function multipleUpdateSuccess($batchId): RedirectResponse
    {
        return redirect()
            ->route('admin.types-evaluation.index')
            ->with('success', "Types d'évaluation mis à jour avec succès! (Lot: " . substr($batchId, -6) . ")");
    }
    /**
 * Suppression multiple de types d'évaluation
 */
public function massDelete(Request $request): RedirectResponse
{
    try {
        DB::beginTransaction();
        
        $typeIds = explode(',', $request->type_ids);
        
        // Vérifier si certains types sont utilisés dans des évaluations
        $typesAvecEvaluations = TypeEvaluation::whereIn('id', $typeIds)
            ->whereHas('evaluations')
            ->pluck('nom')
            ->toArray();
        
        if (!empty($typesAvecEvaluations)) {
            $noms = implode(', ', $typesAvecEvaluations);
            return redirect()->back()
                ->with('error', "Impossible de supprimer les types suivants car ils sont utilisés dans des évaluations: {$noms}");
        }
        
        $count = TypeEvaluation::whereIn('id', $typeIds)->delete();
        
        DB::commit();
        
        return redirect()
            ->route('admin.types-evaluation.index')
            ->with('success', "{$count} type(s) d'évaluation supprimé(s) avec succès.");
            
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Erreur suppression multiple', [
            'error' => $e->getMessage()
        ]);
        return redirect()->back()
            ->with('error', 'Erreur lors de la suppression multiple: ' . $e->getMessage());
    }
}
}