<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\NiveauxScolaire;
use App\Models\Etablissement;
use App\Models\AnneesScolaire;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Requests\MatieresFormRequest;

class MatieresController extends Controller
{
    // ============================================
    // 1. MÉTHODES DE LISTE, RECHERCHE, FILTRES
    // ============================================
    
    /**
     * Afficher la liste des matières avec filtres, tri et pagination
     */
    public function index(Request $request): View
    {
        // ✅ ScopeByEtablissement s'en charge automatiquement
        $query = Matiere::with(['niveau', 'etablissement', 'annees_scolaire']);
        
        if (!$request->filled('statut')) {
            $query->where('statut', '!=', 'archive');
        }
        
        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhere('sigle', 'like', "%{$search}%");
                  })
                  ->orWhereHas('niveau', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhere('code', 'like', "%{$search}%");
                  });
            });
        }
        
        // ============ FILTRES ============
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('niveau_id')) {
            $query->where('niveau_id', $request->niveau_id);
        }
        
        // ✅ PLUS DE FILTRE MANUEL SUR etablissement_id - Le scope s'en charge
        
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        if ($request->filled('coefficient_min')) {
            $query->where('coefficient', '>=', $request->coefficient_min);
        }
        
        if ($request->filled('coefficient_max')) {
            $query->where('coefficient', '<=', $request->coefficient_max);
        }
        
        // ============ TRI ============
        $sortBy = $request->get('sort_by', 'nom');
        $sortDir = $request->get('sort_dir', 'asc');
        
        $sortableColumns = [
            'code' => 'code',
            'nom' => 'nom',
            'coefficient' => 'coefficient',
            'volume_horaire' => 'volume_horaire_semaine',
            'type' => 'type',
            'statut' => 'statut',
            'created_at' => 'created_at',
        ];
        
        if (array_key_exists($sortBy, $sortableColumns)) {
            $query->orderBy($sortableColumns[$sortBy], $sortDir);
        } else {
            $query->orderBy('nom', 'asc');
        }
        
        $matieres = $query->paginate(15)->withQueryString();
        
        // ============ STATISTIQUES ============
        $stats = [
            'total' => Matiere::where('statut', '!=', 'archive')->count(),
            'actives' => Matiere::where('statut', 'actif')->count(),
            'archives' => Matiere::where('statut', 'archive')->count(),
            'par_type' => Matiere::where('statut', '!=', 'archive')
                ->select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->pluck('total', 'type'),
            'coefficient_moyen' => round(Matiere::where('statut', 'actif')->avg('coefficient') ?? 0, 2),
        ];
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $types = Matiere::select('type')->distinct()->whereNotNull('type')->orderBy('type')->pluck('type');
        
        return view('components.matieres.index', compact(
            'matieres',
            'stats',
            'etablissements',
            'niveaux',
            'academicYears',
            'types',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Recherche de matières pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // ✅ Scope s'en charge - PLUS DE FILTRE MANUEL
        $matieres = Matiere::with(['niveau', 'etablissement'])
            ->where('statut', '!=', 'archive')
            ->where(function($q) use ($query) {
                $q->where('nom', 'like', "%{$query}%")
                  ->orWhere('code', 'like', "%{$query}%")
                  ->orWhere('type', 'like', "%{$query}%")
                  ->orWhereHas('etablissement', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%")
                          ->orWhere('sigle', 'like', "%{$query}%");
                  })
                  ->orWhereHas('niveau', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%");
                  });
            })
            ->limit(20)
            ->get()
            ->map(function($matiere) {
                return [
                    'id' => $matiere->id,
                    'text' => $matiere->nom . ' (' . $matiere->code . ')',
                    'nom' => $matiere->nom,
                    'code' => $matiere->code,
                    'coefficient' => $matiere->coefficient,
                    'volume_horaire' => $matiere->volume_horaire_semaine,
                    'type' => $matiere->type,
                    'type_libelle' => $matiere->type_libelle,
                    'type_couleur' => $matiere->type_color,
                    'niveau' => $matiere->niveau->nom ?? '',
                    'etablissement' => $matiere->etablissement->nom ?? '',
                    'statut' => $matiere->statut,
                    'statut_libelle' => $matiere->statut_libelle,
                    'statut_couleur' => $matiere->statut_couleur,
                ];
            });
        
        return response()->json($matieres);
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $stats = [
            'total' => Matiere::where('statut', '!=', 'archive')->count(),
            'actives' => Matiere::where('statut', 'actif')->count(),
            'archives' => Matiere::where('statut', 'archive')->count(),
            'par_type' => Matiere::where('statut', '!=', 'archive')
                ->select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->get(),
            'coefficient_moyen' => round(Matiere::where('statut', 'actif')->avg('coefficient') ?? 0, 2),
            'volume_horaire_total' => Matiere::where('statut', 'actif')->sum('volume_horaire_semaine') ?? 0,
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
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        $etablissements = Etablissement::where('active', true)->get();
        $academicYears = AnneesScolaire::where('statut', 'en_cours')->get();
        
        return view('components.matieres.create', compact(
            'niveaux', 
            'etablissements', 
            'academicYears'
        ));
    }

    /**
     * Formulaire de création multiple
     */
    public function createMultiple(): View
    {
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        return view('components.matieres.matiere-create-multiple', compact(
            'niveaux',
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
            return redirect()->route('admin.matieres.index')
                ->with('error', 'Aucune matière sélectionnée pour la modification.');
        }
        
        $matiereIds = explode(',', $ids);
        
        if (empty($matiereIds)) {
            Log::warning('editMultiple: IDs invalides', ['ids' => $ids]);
            return redirect()->route('admin.matieres.index')
                ->with('error', 'IDs de matières invalides.');
        }
        
        Log::info('editMultiple: IDs reçus', ['matiereIds' => $matiereIds]);
        
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $matieres = Matiere::whereIn('id', $matiereIds)
            ->with(['niveau', 'etablissement', 'annees_scolaire'])
            ->get();
        
        Log::info('editMultiple: Matières trouvées', [
            'count' => $matieres->count(),
            'ids_trouves' => $matieres->pluck('id')->toArray()
        ]);
        
        if ($matieres->count() !== count($matiereIds)) {
            $idsTrouves = $matieres->pluck('id')->toArray();
            $idsManquants = array_diff($matiereIds, $idsTrouves);
            
            Log::warning('editMultiple: Matières manquantes', ['ids_manquants' => $idsManquants]);
            
            return redirect()->route('admin.matieres.index')
                ->with('error', 'Certaines matières sélectionnées n\'existent pas (IDs: ' . implode(', ', $idsManquants) . ').');
        }
        
        $archivedMatieres = $matieres->where('statut', 'archive');
        if ($archivedMatieres->isNotEmpty()) {
            $noms = $archivedMatieres->pluck('nom')->implode(', ');
            
            Log::warning('editMultiple: Matières archivées détectées', ['noms' => $noms]);
            
            return redirect()->route('admin.matieres.index')
                ->with('error', "Impossible de modifier les matières archivées : {$noms}");
        }
        
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        $etablissements = Etablissement::where('active', true)->get();
        
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        $firstMatiere = $matieres->first();
        
        Log::info('editMultiple: Préparation du rendu', [
            'vue' => 'components.matieres.matiere-create-multiple',
            'nbre_matieres' => $matieres->count(),
            'premiere_matiere' => $firstMatiere ? $firstMatiere->nom : null
        ]);
        
        try {
            $view = view('components.matieres.matiere-create-multiple', [
                'niveaux' => $niveaux,
                'etablissements' => $etablissements,
                'academicYears' => $academicYears,
                'currentAcademicYear' => $currentAcademicYear,
                'matieres' => $matieres,
                'firstMatiere' => $firstMatiere,
                'isEditMode' => true,
                'isMassEdit' => true,
                'disable_etablissement' => true,
                'disable_annee_scolaire' => true,
                'form_action' => route('admin.matieres.update.multiple'),
                'form_method' => 'PUT',
                'batch_id' => 'EDIT-MATIERES-' . strtoupper(Str::random(10)) . '-' . $matiereIds[0],
            ]);
            
            Log::info('editMultiple: Rendu effectué avec succès');
            return $view;
            
        } catch (\Exception $e) {
            Log::error('editMultiple: Erreur lors du rendu', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.matieres.index')
                ->with('error', 'Erreur lors du chargement du formulaire: ' . $e->getMessage());
        }
    }

    /**
     * Création simple
     */
    public function store(MatieresFormRequest $req): RedirectResponse
    {
        $data = $req->validated();
        
        if (empty($data['code'])) {
            $data['code'] = $this->generateMatiereCode($data);
        }

        $matiere = Matiere::create($data);
        
        return redirect()
            ->route('admin.matieres.index')
            ->with('success', 'Matière créée avec succès!');
    }

    /**
     * Création multiple de matières
     */
    public function storeMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'etablissement_id' => 'required|exists:etablissements,id',
                'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
                'matieres' => 'required|array|min:1',
                'matieres.*.nom' => 'required|string|max:255',
                'matieres.*.coefficient' => 'nullable|numeric|min:0|max:10',
                'matieres.*.volume_horaire' => 'nullable|integer|min:0|max:40',
                'matieres.*.type' => 'nullable|string|in:obligatoire,optionnelle,activite',
                'matieres.*.niveau_id' => 'nullable|exists:niveaux_scolaires,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'MATIERES-BATCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            
            $matieres = [];
            $matieresData = $request->matieres;
            $errors = [];

            foreach ($matieresData as $index => $matiereData) {
                try {
                    $matiereCreateData = [
                        'batch_id' => $batchId,
                        'etablissement_id' => $request->etablissement_id,
                        'annee_scolaire_id' => $request->annee_scolaire_id,
                        'code' => $this->generateMatiereCode($matiereData, ['etablissement_id' => $request->etablissement_id]),
                        'nom' => $matiereData['nom'],
                        'coefficient' => $matiereData['coefficient'] ?? 1,
                        'volume_horaire_semaine' => $matiereData['volume_horaire'] ?? null,
                        'type' => $matiereData['type'] ?? null,
                        'niveau_id' => $matiereData['niveau_id'] ?? null,
                        'statut' => 'actif',
                    ];

                    $matiere = Matiere::create($matiereCreateData);
                    $matieres[] = $matiere;

                    Log::info('Matière créée', [
                        'matiere_id' => $matiere->id,
                        'nom' => $matiere->nom,
                        'code' => $matiere->code,
                        'batch_id' => $matiere->batch_id
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour la matière à l'index $index ({$matiereData['nom']}): " . $e->getMessage();
                    Log::error('Erreur création matière', [
                        'index' => $index,
                        'nom_matiere' => $matiereData['nom'] ?? 'Inconnu',
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if (count($matieres) === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune matière n\'a pu être créée',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $successCount = count($matieres);
            $message = "$successCount matière(s) créée(s) avec succès!";

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.matieres.multiple.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'count' => $successCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique création multiple matières', [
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
        $matiere = Matiere::findOrFail($id);
        
        if ($matiere->statut === 'archive') {
            return redirect()->route('admin.matieres.index')
                ->with('error', 'Impossible de modifier une matière archivée.');
        }
        
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        $etablissements = Etablissement::where('active', true)->get();
        $academicYears = AnneesScolaire::all();
        
        return view('components.matieres.edit', compact(
            'matiere',
            'niveaux',
            'etablissements',
            'academicYears'
        ));
    }

    /**
     * Mise à jour simple
     */
    public function update(Matiere $matiere, MatieresFormRequest $req): RedirectResponse
    {
        if ($matiere->statut !== 'actif') {
            return redirect()->route('admin.matieres.index')
                ->with('error', 'Impossible de modifier une matière archivée.');
        }
        
        $data = $req->validated();

        if (empty($data['code']) || $data['nom'] !== $matiere->nom) {
            $data['code'] = $this->generateMatiereCode($data);
        }

        $matiere->update($data);

        return redirect()
            ->route('admin.matieres.index')
            ->with('success', 'Matière mise à jour avec succès!');
    }

    /**
     * Mise à jour multiple des matières
     */
    public function updateMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'etablissement_id' => 'sometimes|required|exists:etablissements,id',
                'annee_scolaire_id' => 'sometimes|required|exists:annees_scolaires,id',
                'matieres' => 'required|array|min:1',
                'matieres.*.id' => 'required|exists:matieres,id',
                'matieres.*.nom' => 'sometimes|required|string|max:255',
                'matieres.*.coefficient' => 'nullable|numeric|min:0|max:10',
                'matieres.*.volume_horaire' => 'nullable|integer|min:0|max:40',
                'matieres.*.type' => 'nullable|string|in:obligatoire,optionnelle,activite',
                'matieres.*.niveau_id' => 'nullable|exists:niveaux_scolaires,id',
            ]);

            if ($validator->fails()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'MATIERES-UPDATE-' . strtoupper(Str::random(10));
            $matieresData = $request->matieres;
            $updatedCount = 0;
            $errors = [];

            foreach ($matieresData as $index => $matiereData) {
                try {
                    if (!isset($matiereData['id'])) {
                        $errors[] = "La matière à l'index $index n'a pas d'ID fourni";
                        continue;
                    }
                    
                    // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
                    $matiere = Matiere::find($matiereData['id']);
                    
                    if (!$matiere) {
                        $errors[] = "Matière ID {$matiereData['id']} non trouvée";
                        continue;
                    }
                    
                    if ($matiere->statut !== 'actif') {
                        $errors[] = "Impossible de modifier la matière '{$matiere->nom}' car elle est archivée";
                        continue;
                    }
                    
                    $updateData = [];

                    if (isset($matiereData['nom']) && !empty($matiereData['nom'])) {
                        $updateData['nom'] = $matiereData['nom'];
                    }
                    
                    if (isset($matiereData['coefficient'])) {
                        $updateData['coefficient'] = $matiereData['coefficient'];
                    }
                    
                    if (isset($matiereData['volume_horaire'])) {
                        $updateData['volume_horaire_semaine'] = $matiereData['volume_horaire'];
                    }
                    
                    if (isset($matiereData['type'])) {
                        $updateData['type'] = $matiereData['type'];
                    }
                    
                    if (array_key_exists('niveau_id', $matiereData)) {
                        $updateData['niveau_id'] = !empty($matiereData['niveau_id']) ? $matiereData['niveau_id'] : null;
                    }

                    if ($request->has('etablissement_id') && !empty($request->etablissement_id)) {
                        $updateData['etablissement_id'] = $request->etablissement_id;
                    }
                    
                    if ($request->has('annee_scolaire_id') && !empty($request->annee_scolaire_id)) {
                        $updateData['annee_scolaire_id'] = $request->annee_scolaire_id;
                    }

                    $needsCodeRegeneration = isset($updateData['nom']) || isset($updateData['etablissement_id']);
                    
                    if ($needsCodeRegeneration) {
                        $codeData = [
                            'nom' => $updateData['nom'] ?? $matiere->nom,
                            'etablissement_id' => $updateData['etablissement_id'] ?? $matiere->etablissement_id,
                        ];
                        $updateData['code'] = $this->generateMatiereCode($codeData);
                    }

                    if (!empty($updateData)) {
                        $matiere->update($updateData);
                    }
                    
                    $matiere->batch_id = $batchId;
                    $matiere->save();
                    
                    $updatedCount++;

                    Log::info('Matière mise à jour', [
                        'matiere_id' => $matiere->id,
                        'nom' => $matiere->nom,
                        'code' => $matiere->code,
                        'batch_id' => $matiere->batch_id,
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour la matière ID {$matiereData['id']}: " . $e->getMessage();
                    Log::error('Erreur mise à jour matière', [
                        'matiere_id' => $matiereData['id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($updatedCount === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune matière n\'a pu être mise à jour',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $message = "$updatedCount matière(s) mise(s) à jour avec succès!";
            if (count($errors) > 0) {
                $message .= " (" . count($errors) . " erreur(s))";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.matieres.multiple.update.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'updated' => $updatedCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique mise à jour multiple matières', [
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
    public function updateSpeed(Matiere $matiere, Request $req): JsonResponse
    {
        if ($matiere->statut !== 'actif') {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Impossible de modifier une matière archivée'
            ], 403);
        }
        
        foreach ($req->all() as $key => $value) {
            $matiere->update([
                $key => $value
            ]);
        }

        return response()->json([
            'isSuccess' => true,
            'data' => $req->all()
        ]);
    }

    /**
     * Afficher une matière
     */
    public function show($id): RedirectResponse
    {
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $matiere = Matiere::with(['niveau', 'etablissement', 'annees_scolaire', 'cours'])
                    ->findOrFail($id);
        
        return redirect()->route('admin.matieres.index')
            ->with('info', "Détails de la matière '{$matiere->nom}' - Les informations sont disponibles dans le tableau");
    }

    // ============================================
    // 4. MÉTHODES D'ARCHIVAGE
    // ============================================

    /**
     * ✅ ARCHIVER une matière (individuel)
     */
    public function archiver(Matiere $matiere): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if ($matiere->cours()->exists()) {
                return redirect()->back()
                    ->with('error', 'Impossible d\'archiver cette matière car elle est utilisée dans des cours.');
            }
            
            $matiere->statut = 'archive';
            $matiere->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.matieres.index')
                ->with('success', "La matière '{$matiere->nom}' a été archivée avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur archivage matière', [
                'matiere_id' => $matiere->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'archivage: ' . $e->getMessage());
        }
    }

    /**
     * ✅ RÉACTIVER une matière archivée
     */
    public function reactiver(Matiere $matiere): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $matiere->statut = 'actif';
            $matiere->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.matieres.index')
                ->with('success', "La matière '{$matiere->nom}' a été réactivée avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réactivation matière', [
                'matiere_id' => $matiere->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la réactivation: ' . $e->getMessage());
        }
    }

    /**
     * ✅ ARCHIVAGE MULTIPLE de matières
     */
    public function massArchive(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $matiereIds = explode(',', $request->matiere_ids);
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $matieres = Matiere::whereIn('id', $matiereIds)
                ->where('statut', 'actif')
                ->get();
            
            $count = 0;
            $errors = [];
            
            foreach ($matieres as $matiere) {
                if ($matiere->cours()->exists()) {
                    $errors[] = "'{$matiere->nom}' (utilisée dans des cours)";
                    continue;
                }
                
                $matiere->statut = 'archive';
                $matiere->save();
                $count++;
            }
            
            DB::commit();
            
            $message = "{$count} matière(s) archivée(s) avec succès.";
            if (count($errors) > 0) {
                $message .= " Non archivées: " . implode(', ', $errors);
            }
            
            return redirect()
                ->route('admin.matieres.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur archivage multiple', [
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'archivage multiple: ' . $e->getMessage());
        }
    }

    /**
     * ✅ RÉACTIVATION MULTIPLE de matières
     */
    public function massReactivate(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $matiereIds = explode(',', $request->matiere_ids);
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $matieres = Matiere::whereIn('id', $matiereIds)
                ->where('statut', 'archive')
                ->get();
            $count = 0;
            
            foreach ($matieres as $matiere) {
                $matiere->statut = 'actif';
                $matiere->save();
                $count++;
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.matieres.index')
                ->with('success', "{$count} matière(s) réactivée(s) avec succès.");
                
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
     * ✅ SUPPRESSION (désactivée - utiliser archivage)
     */
    public function delete(Matiere $matiere): RedirectResponse
    {
        return redirect()
            ->route('admin.matieres.index')
            ->with('error', 'La suppression directe n\'est pas autorisée. Veuillez utiliser l\'archivage.');
    }

    // ============================================
    // 5. MÉTHODES D'HISTORIQUE
    // ============================================

    /**
     * Afficher la liste des matières archivées (historique)
     */
    public function historique(Request $request): View
    {
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $query = Matiere::with(['niveau', 'etablissement', 'annees_scolaire'])
            ->where('statut', 'archive')
            ->orderBy('updated_at', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  });
            });
        }
        
        // ✅ FILTRE ÉTABLISSEMENT UNIQUEMENT SI FOURNI (optionnel)
        // C'est un filtre supplémentaire parmi SES matières archivées
        if ($request->filled('etablissement_id')) {
            $query->where('etablissement_id', $request->etablissement_id);
        }
        
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('niveau_id')) {
            $query->where('niveau_id', $request->niveau_id);
        }
        
        $matieresArchivees = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total' => Matiere::where('statut', 'archive')->count(),
            'par_type' => Matiere::where('statut', 'archive')
                ->select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->pluck('total', 'type'),
            'par_etablissement' => Matiere::where('statut', 'archive')
                ->with('etablissement')
                ->select('etablissement_id', DB::raw('count(*) as total'))
                ->groupBy('etablissement_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $nom = $item->etablissement->nom ?? 'Inconnu';
                    return [$nom => $item->total];
                }),
            'par_mois' => Matiere::where('statut', 'archive')
                ->select(DB::raw('DATE_FORMAT(updated_at, "%Y-%m") as mois'), DB::raw('count(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(6)
                ->pluck('total', 'mois'),
        ];
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        $types = Matiere::select('type')->distinct()->whereNotNull('type')->orderBy('type')->pluck('type');
        
        return view('components.matieres.historique', compact(
            'matieresArchivees',
            'stats',
            'etablissements',
            'academicYears',
            'niveaux',
            'types'
        ));
    }

    // ============================================
    // 6. MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Dupliquer une matière
     */
    public function duplicate($id): RedirectResponse
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $matiere = Matiere::findOrFail($id);
            
            if ($matiere->statut !== 'actif') {
                return redirect()->back()
                    ->with('error', 'Impossible de dupliquer une matière archivée.');
            }
            
            $newMatiere = $matiere->replicate();
            $newMatiere->nom = $matiere->nom . ' (Copie)';
            $newMatiere->code = $this->generateMatiereCode([
                'nom' => $newMatiere->nom,
                'etablissement_id' => $matiere->etablissement_id
            ]);
            $newMatiere->save();
            
            return redirect()
                ->route('admin.matieres.index')
                ->with('success', 'Matière dupliquée avec succès!');
                
        } catch (\Exception $e) {
            Log::error('Erreur duplication', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la duplication: ' . $e->getMessage());
        }
    }

    /**
     * Exporter les matières en CSV
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $query = Matiere::with(['niveau', 'etablissement', 'annees_scolaire'])
            ->where('statut', '!=', 'archive')
            ->orderBy('nom');
        
        $matieres = $query->get();
        
        if ($format === 'csv') {
            $filename = 'matieres-' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];
            
            $callback = function() use ($matieres) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                
                fputcsv($file, [
                    'ID', 'Code', 'Nom', 'Coefficient', 'Volume Horaire', 
                    'Type', 'Niveau', 'Établissement', 'Année scolaire', 'Statut', 'Date création'
                ]);
                
                foreach ($matieres as $matiere) {
                    fputcsv($file, [
                        $matiere->id,
                        $matiere->code,
                        $matiere->nom,
                        $matiere->coefficient,
                        $matiere->volume_horaire_semaine,
                        $matiere->type_libelle,
                        $matiere->niveau->nom ?? '',
                        $matiere->etablissement->nom ?? '',
                        $matiere->annees_scolaire->annee ?? $matiere->annees_scolaire->code ?? '',
                        $matiere->statut_libelle,
                        $matiere->created_at->format('d/m/Y')
                    ]);
                }
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        $pdf = Pdf::loadView('pdf.matieres-export', [
            'matieres' => $matieres,
            'date' => now()->format('d/m/Y')
        ]);
        
        return $pdf->download('matieres-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Page de succès pour création multiple
     */
    public function multipleSuccess($batchId): RedirectResponse
    {
        $count = Matiere::where('batch_id', $batchId)->count();
        return redirect()
            ->route('admin.matieres.index')
            ->with('success', "$count matière(s) créée(s) avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    /**
     * Page de succès pour mise à jour multiple
     */
    public function multipleUpdateSuccess($batchId): RedirectResponse
    {
        $count = Matiere::where('batch_id', $batchId)->count();
        return redirect()
            ->route('admin.matieres.index')
            ->with('success', "$count matière(s) mise(s) à jour avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    /**
     * Générer un code unique pour une matière
     */
    private function generateMatiereCode(array $data, array $context = []): string
    {
        $prefix = 'MAT';
        
        $etablissementId = $data['etablissement_id'] ?? $context['etablissement_id'] ?? 1;
        $etablissement = Etablissement::find($etablissementId);
        $etabCode = $etablissement ? substr(strtoupper(preg_replace('/[^A-Za-z]/', '', $etablissement->nom)), 0, 3) : 'ETB';
        if (strlen($etabCode) < 2) $etabCode = 'ETB';
        
        $nomCode = substr(strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $data['nom'] ?? 'MAT')), 0, 4);
        
        $year = date('y');
        
        $baseCode = "{$prefix}-{$etabCode}-{$nomCode}-{$year}";
        $baseCode = strtoupper($baseCode);
        
        $code = $baseCode;
        $counter = 1;
        
        while (Matiere::where('code', $code)->exists()) {
            $code = $baseCode . '-' . $counter;
            $counter++;
        }
        
        return $code;
    }
}