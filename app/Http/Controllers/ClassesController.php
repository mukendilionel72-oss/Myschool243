<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\ClasseHistorique;
use App\Models\NiveauxScolaire;
use App\Models\Option;
use App\Models\Etablissement;
use App\Models\AnneesScolaire;
use App\Models\Eleve;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Requests\ClassesFormRequest;

class ClassesController extends Controller
{
    // ============================================
    // MÉTHODES DE LECTURE (avec option.section)
    // ============================================
    
    /**
     * Affiche la liste des classes
     */
    public function index(Request $request): View
    {
        // 👈 UTILISATION DE option.section AU LIEU DE section
        $query = Classe::with(['niveau', 'etablissement', 'annees_scolaire', 'option.section'])
            ->withCount('eleves');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code_classe', 'like', "%{$search}%")
                  ->orWhere('salle', 'like', "%{$search}%")
                  ->orWhere('section_lettre', 'like', "%{$search}%")
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhere('sigle', 'like', "%{$search}%");
                  })
                  ->orWhereHas('niveau', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhere('code', 'like', "%{$search}%");
                  })
                  // 👈 RECHERCHE PAR OPTION
                  ->orWhereHas('option', function($sub) use ($search) {
                      $sub->where('nom_option', 'like', "%{$search}%");
                  })
                  // 👈 RECHERCHE PAR SECTION DE L'OPTION
                  ->orWhereHas('option.section', function($sub) use ($search) {
                      $sub->where('nom_section', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($request->filled('active')) {
            $query->where('active', $request->active);
        }
        
        if ($request->filled('niveau_id')) {
            $query->where('niveau_id', $request->niveau_id);
        }
        // 👈 FILTRE PAR OPTION (option_id)
        if ($request->filled('option_id')) {
            $query->where('section_id', function($sub) use ($request) {
                $sub->select('section_id')->from('options')->where('id', $request->option_id);
            });
        }
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        $sortBy = $request->get('sort_by', 'nom');
        $sortDir = $request->get('sort_dir', 'asc');
        $sortableColumns = [
            'code' => 'code_classe',
            'nom' => 'nom',
            'salle' => 'salle',
            'effectif_max' => 'effectif_max',
            'active' => 'active',
            'created_at' => 'created_at',
        ];
        
        if (array_key_exists($sortBy, $sortableColumns)) {
            $query->orderBy($sortableColumns[$sortBy], $sortDir);
        } else {
            $query->orderBy('nom', 'asc');
        }
        
        $listeClasses = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total' => Classe::count(),
            'actives' => Classe::where('active', true)->count(),
            'inactives' => Classe::where('active', false)->count(),
            'effectif_total' => Classe::sum('effectif_max') ?? 0,
        ];
        
        $classesActives = $stats['actives'];
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        
        // 👈 RÉCUPÉRATION DES OPTIONS POUR LES FILTRES
        $options = Option::with('section')
            ->where('active', true)
            ->orderBy('nom_option')
            ->get();
            
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        return view('components.classes.index', compact(
            'listeClasses',
            'stats',
            'classesActives',
            'etablissements',
            'niveaux',
            'options', // 👈 AJOUTÉ
            'academicYears',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Recherche de classes (API)
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $etablissementId = $request->get('etablissement_id');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // 👈 UTILISATION DE option.section
        $classes = Classe::with(['niveau', 'option.section', 'etablissement'])
            ->where(function($q) use ($query) {
                $q->where('nom', 'like', "%{$query}%")
                  ->orWhere('code_classe', 'like', "%{$query}%")
                  ->orWhere('salle', 'like', "%{$query}%")
                  ->orWhere('section_lettre', 'like', "%{$query}%")
                  ->orWhereHas('etablissement', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%")
                          ->orWhere('sigle', 'like', "%{$query}%");
                  })
                  ->orWhereHas('niveau', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%");
                  })
                  // 👈 RECHERCHE PAR OPTION
                  ->orWhereHas('option', function($sub) use ($query) {
                      $sub->where('nom_option', 'like', "%{$query}%");
                  });
            })
            ->when($etablissementId, function($q) use ($etablissementId) {
                return $q->where('etablissement_id', $etablissementId);
            })
            ->limit(20)
            ->get()
            ->map(function($classe) {
                return [
                    'id' => $classe->id,
                    'text' => $classe->nom . ' ' . ($classe->section_lettre ? '- ' . $classe->section_lettre : ''),
                    'nom' => $classe->nom,
                    'code' => $classe->code_classe,
                    'salle' => $classe->salle,
                    'niveau' => $classe->niveau->nom ?? '',
                    // 👈 AFFICHAGE OPTION + SECTION
                    'option' => $classe->option ? ($classe->option->nom_option . ' : ' . ($classe->option->section->nom_section ?? '')) : '',
                    'section_lettre' => $classe->section_lettre,
                    'etablissement' => $classe->etablissement->nom ?? '',
                    'active' => $classe->active,
                    'capacite' => $classe->effectif_max,
                ];
            });
        
        return response()->json($classes);
    }

    /**
     * Statistiques (API)
     */
    public function stats()
    {
        $stats = [
            'total' => Classe::count(),
            'actives' => Classe::where('active', true)->count(),
            'inactives' => Classe::where('active', false)->count(),
            'effectif_total' => Classe::sum('effectif_max') ?? 0,
        ];
        
        return response()->json($stats);
    }

    /**
     * Formulaire de création simple
     */
    public function create(): View
    {
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        
        // 👈 RÉCUPÉRATION DES OPTIONS
        $options = Option::with('section')
            ->where('active', true)
            ->orderBy('nom_option')
            ->get();
            
        $etablissements = Etablissement::where('active', true)->get();
        $academicYears = AnneesScolaire::where('statut', 'en_cours')->get();
        
        return view('components.classes.create', compact(
            'niveaux', 
            'options', // 👈 AJOUTÉ
            'etablissements', 
            'academicYears'
        ));
    }

    /**
     * Affiche le formulaire de création multiple
     */
    public function createMultiple(): View
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        $userEtablissementId = null;
        
        if ($user && !$user->estSuperAdmin()) {
            if ($user->personne && $user->personne->etablissement_id) {
                $userEtablissementId = $user->personne->etablissement_id;
            }
            elseif ($user->enseignant_id) {
                $enseignant = $user->enseignant;
                $userEtablissementId = $enseignant ? $enseignant->etablissement_id : null;
            }
            elseif ($user->eleve_id) {
                $eleve = $user->eleve;
                $userEtablissementId = $eleve && $eleve->inscription ? $eleve->inscription->etablissement_id : null;
            }
            elseif ($user->parent_id) {
                $parent = $user->parent;
                $userEtablissementId = $parent && $parent->inscription ? $parent->inscription->etablissement_id : null;
            }
        }
        
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        
        // 👈 RÉCUPÉRATION ET FORMATAGE DES OPTIONS
        $optionsQuery = Option::with('section')
            ->where('active', true)
            ->orderBy('nom_option');
        
        if ($userEtablissementId) {
            $optionsQuery->where('etablissement_id', $userEtablissementId);
        }
        
        $options = $optionsQuery->get()->map(function($option) {
            return [
                'id' => $option->id,
                'section_id' => $option->section_id,
                'display' => ($option->nom_option ?? 'Option') . ' : ' . ($option->section->nom_section ?? 'Sans section'),
                'nom_option' => $option->nom_option ?? '',
                'nom_section' => $option->section->nom_section ?? ''
            ];
        })->values()->toArray();
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        return view('components.classes.classe-create-multiple', compact(
            'niveaux',
            'options',
            'etablissements',
            'academicYears',
            'currentAcademicYear',
            'userEtablissementId'
        ));
    }

    /**
     * Affiche le formulaire d'édition multiple
     */
    public function editMultiple(Request $request): View
    {
        $ids = $request->query('ids');
        $classeIds = explode(',', $ids);
        
        // 👈 CHARGEMENT AVEC option.section
        $classes = Classe::whereIn('id', $classeIds)
            ->with(['niveau', 'option.section', 'etablissement', 'annees_scolaire'])
            ->get();
        
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        
        // 👈 FORMATAGE DES OPTIONS
        $options = Option::with('section')
            ->where('active', true)
            ->orderBy('nom_option')
            ->get()
            ->map(function($option) {
                return [
                    'id' => $option->id,
                    'section_id' => $option->section_id,
                    'display' => ($option->nom_option ?? 'Option') . ' : ' . ($option->section->nom_section ?? 'Sans section'),
                    'nom_option' => $option->nom_option ?? '',
                    'nom_section' => $option->section->nom_section ?? ''
                ];
            })->values()->toArray();
        
        $etablissements = Etablissement::where('active', true)->get();
        
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        $firstClasse = $classes->first();
        
        return view('components.classes.classe-create-multiple', [
            'niveaux' => $niveaux,
            'options' => $options,
            'etablissements' => $etablissements,
            'academicYears' => $academicYears,
            'currentAcademicYear' => $currentAcademicYear,
            'classes' => $classes,
            'firstClasse' => $firstClasse,
            'isEditMode' => true,
            'isMassEdit' => true,
            'disable_etablissement' => true,
            'disable_annee_scolaire' => true,
            'form_action' => route('admin.classes.update.multiple'),
            'form_method' => 'PUT',
            'batch_id' => 'EDIT-CLASSES-' . strtoupper(Str::random(10)) . '-' . $classeIds[0],
        ]);
    }

    /**
     * Affiche les détails d'une classe
     */
    public function show($id): RedirectResponse
    {
        // 👈 UTILISATION DE option.section
        $classe = Classe::with(['niveau', 'etablissement', 'annees_scolaire', 'option.section', 'eleves.personne'])
                ->withCount('eleves')
                ->findOrFail($id);
        
        return redirect()->route('admin.classes.index')
            ->with('info', "Détails de la classe '{$classe->nom}' {$classe->section_lettre} - Les informations sont disponibles dans le tableau");
    }

    /**
     * Affiche le formulaire d'édition simple
     */
    public function edit($id): View
    {
        // 👈 CHARGEMENT DE LA CLASSE
        $classe = Classe::with('option.section')->findOrFail($id);
        $niveaux = NiveauxScolaire::orderBy('ordre')->orderBy('nom')->get();
        
        // 👈 RÉCUPÉRATION DES OPTIONS
        $options = Option::with('section')
            ->where('active', true)
            ->orderBy('nom_option')
            ->get()
            ->map(function($option) {
                return [
                    'id' => $option->id,
                    'section_id' => $option->section_id,
                    'display' => ($option->nom_option ?? 'Option') . ' : ' . ($option->section->nom_section ?? 'Sans section'),
                ];
            });
            
        $etablissements = Etablissement::where('active', true)->get();
        $academicYears = AnneesScolaire::all();
        
        return view('components.classes.edit', compact(
            'classe',
            'niveaux',
            'options', // 👈 AJOUTÉ
            'etablissements',
            'academicYears'
        ));
    }

    // ============================================
    // MÉTHODES CRUD (inchangées - fonctionnent déjà)
    // ============================================

    public function store(ClassesFormRequest $req)
    {
        $data = $req->validated();
        
        if (empty($data['code_classe'])) {
            $data['code_classe'] = $this->generateClassCode($data);
        }

        $classe = Classe::create($data);
        
        return redirect()
            ->route('admin.classes.index', ['id' => $classe->id])
            ->with('success', 'Classe créée avec succès!');
    }

    public function storeMultiple(Request $request)
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'etablissement_id' => 'required|exists:etablissements,id',
                'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
                'classes' => 'required|array|min:1',
                'classes.*.nom' => 'required|string|max:100',
                'classes.*.niveau_id' => 'required|exists:niveaux_scolaires,id',
                'classes.*.section_id' => 'nullable|exists:sections,id',
                'classes.*.section_lettre' => 'nullable|string|max:2',
                'classes.*.effectif_max' => 'nullable|integer|min:1|max:100',
                'classes.*.salle' => 'nullable|string|max:50',
                'classes.*.active' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $commonData = [
                'etablissement_id' => $request->etablissement_id,
                'annee_scolaire_id' => $request->annee_scolaire_id,
            ];

            $batchId = 'CLASSES-BATCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            
            $classes = [];
            $classesData = $request->classes;
            $errors = [];

            foreach ($classesData as $index => $classeData) {
                try {
                    $sectionLettre = null;
                    if (isset($classeData['section_lettre']) && !empty($classeData['section_lettre'])) {
                        $sectionLettre = strtoupper(trim($classeData['section_lettre']));
                        $sectionLettre = substr($sectionLettre, 0, 1);
                    }

                    $classeCreateData = [
                        'batch_id' => $batchId,
                        'etablissement_id' => $request->etablissement_id,
                        'annee_scolaire_id' => $request->annee_scolaire_id,
                        'code_classe' => $this->generateClassCode($classeData, $commonData),
                        'nom' => $classeData['nom'],
                        'niveau_id' => $classeData['niveau_id'],
                        'section_id' => $classeData['section_id'] ?? null,
                        'section_lettre' => $sectionLettre,
                        'effectif_max' => $classeData['effectif_max'] ?? 50,
                        'salle' => $classeData['salle'] ?? null,
                        'active' => isset($classeData['active']) ? filter_var($classeData['active'], FILTER_VALIDATE_BOOLEAN) : true,
                    ];

                    $classe = Classe::create($classeCreateData);
                    $classes[] = $classe;

                    Log::info('Classe créée', [
                        'classe_id' => $classe->id,
                        'nom' => $classe->nom,
                        'code_classe' => $classe->code_classe,
                        'batch_id' => $classe->batch_id
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour la classe à l'index $index ({$classeData['nom']}): " . $e->getMessage();
                    Log::error('Erreur création classe', [
                        'index' => $index,
                        'nom_classe' => $classeData['nom'] ?? 'Inconnu',
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if (count($classes) === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune classe n\'a pu être créée',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $successCount = count($classes);
            $message = "$successCount classe(s) créée(s) avec succès!";

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.classes.multiple.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'count' => $successCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique création multiple classes', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création multiple: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateMultiple(Request $request)
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'etablissement_id' => 'sometimes|required|exists:etablissements,id',
                'annee_scolaire_id' => 'sometimes|required|exists:annees_scolaires,id',
                'classes' => 'required|array|min:1',
                'classes.*.id' => 'required|exists:classes,id',
                'classes.*.nom' => 'sometimes|required|string|max:100',
                'classes.*.niveau_id' => 'sometimes|required|exists:niveaux_scolaires,id',
                'classes.*.section_id' => 'nullable|exists:sections,id',
                'classes.*.section_lettre' => 'nullable|string|max:2',
                'classes.*.effectif_max' => 'nullable|integer|min:1|max:100',
                'classes.*.salle' => 'nullable|string|max:50',
                'classes.*.active' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'CLASSES-UPDATE-' . strtoupper(Str::random(10));
            $classesData = $request->classes;
            $updatedCount = 0;
            $errors = [];

            foreach ($classesData as $index => $classeData) {
                try {
                    if (!isset($classeData['id'])) {
                        $errors[] = "La classe à l'index $index n'a pas d'ID fourni";
                        continue;
                    }
                    
                    $classe = Classe::find($classeData['id']);
                    
                    if (!$classe) {
                        $errors[] = "Classe ID {$classeData['id']} non trouvée";
                        continue;
                    }
                    
                    $updateData = [];
                    
                    if (array_key_exists('section_lettre', $classeData)) {
                        if (!empty($classeData['section_lettre'])) {
                            $lettre = strtoupper(trim($classeData['section_lettre']));
                            $lettre = substr($lettre, 0, 1);
                            $updateData['section_lettre'] = $lettre;
                        } else {
                            $updateData['section_lettre'] = null;
                        }
                    }

                    if (isset($classeData['nom']) && !empty($classeData['nom'])) {
                        $updateData['nom'] = $classeData['nom'];
                    }
                    
                    if (isset($classeData['niveau_id']) && !empty($classeData['niveau_id'])) {
                        $updateData['niveau_id'] = $classeData['niveau_id'];
                    }
                    
                    if (array_key_exists('section_id', $classeData)) {
                        $updateData['section_id'] = !empty($classeData['section_id']) ? $classeData['section_id'] : null;
                    }
                    
                    if (isset($classeData['effectif_max']) && !empty($classeData['effectif_max'])) {
                        $updateData['effectif_max'] = $classeData['effectif_max'];
                    }
                    
                    if (isset($classeData['salle']) && !empty($classeData['salle'])) {
                        $updateData['salle'] = $classeData['salle'];
                    }
                    
                    if (isset($classeData['active'])) {
                        $updateData['active'] = filter_var($classeData['active'], FILTER_VALIDATE_BOOLEAN);
                    }

                    if ($request->has('etablissement_id') && !empty($request->etablissement_id)) {
                        if ($classe->eleves()->count() > 0) {
                            $errors[] = "Impossible de changer l'établissement de la classe '{$classe->nom}' car elle contient des élèves";
                            continue;
                        }
                        $updateData['etablissement_id'] = $request->etablissement_id;
                    }
                    
                    if ($request->has('annee_scolaire_id') && !empty($request->annee_scolaire_id)) {
                        $updateData['annee_scolaire_id'] = $request->annee_scolaire_id;
                    }

                    $needsCodeRegeneration = isset($updateData['nom']) || 
                                            isset($updateData['niveau_id']) || 
                                            isset($updateData['section_lettre']) || 
                                            isset($updateData['etablissement_id']);
                    
                    if ($needsCodeRegeneration) {
                        $codeData = [
                            'nom' => $updateData['nom'] ?? $classe->nom,
                            'niveau_id' => $updateData['niveau_id'] ?? $classe->niveau_id,
                            'section_lettre' => $updateData['section_lettre'] ?? $classe->section_lettre,
                            'etablissement_id' => $updateData['etablissement_id'] ?? $classe->etablissement_id,
                        ];
                        $updateData['code_classe'] = $this->generateClassCode($codeData);
                    }

                    if (!empty($updateData)) {
                        $classe->update($updateData);
                    }
                    
                    $classe->batch_id = $batchId;
                    $classe->save();
                    
                    $updatedCount++;

                    Log::info('Classe mise à jour', [
                        'classe_id' => $classe->id,
                        'nom' => $classe->nom,
                        'code_classe' => $classe->code_classe,
                        'batch_id' => $classe->batch_id,
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour la classe ID {$classeData['id']}: " . $e->getMessage();
                    Log::error('Erreur mise à jour classe', [
                        'classe_id' => $classeData['id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($updatedCount === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune classe n\'a pu être mise à jour',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $message = "$updatedCount classe(s) mise(s) à jour avec succès!";
            if (count($errors) > 0) {
                $message .= " (" . count($errors) . " erreur(s))";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.classes.multiple.update.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'updated' => $updatedCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique mise à jour multiple classes', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour multiple: ' . $e->getMessage()
            ], 500);
        }
    }

    public function massActivate(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'class_ids' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'ID des classes invalides');
        }

        $ids = explode(',', $request->class_ids);
        $count = Classe::whereIn('id', $ids)->update(['active' => true]);

        return redirect()->route('admin.classes.index')
            ->with('success', "$count classe(s) activée(s) avec succès!");
    }

    public function massDeactivate(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'class_ids' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'ID des classes invalides');
        }

        $ids = explode(',', $request->class_ids);
        
        $classesWithStudents = Classe::whereIn('id', $ids)
            ->withCount('eleves')
            ->having('eleves_count', '>', 0)
            ->get();
        
        if ($classesWithStudents->isNotEmpty()) {
            $classNames = $classesWithStudents->pluck('nom')->implode(', ');
            return redirect()->back()
                ->with('error', "Impossible de désactiver les classes contenant des élèves: $classNames");
        }
        
        DB::beginTransaction();
        try {
            $classes = Classe::whereIn('id', $ids)->get();
            
            foreach ($classes as $classe) {
                ClasseHistorique::create([
                    'classe_id' => $classe->id,
                    'nom' => $classe->nom,
                    'code_classe' => $classe->code_classe,
                    'niveau_id' => $classe->niveau_id,
                    'section_id' => $classe->section_id,
                    'section_lettre' => $classe->section_lettre,
                    'etablissement_id' => $classe->etablissement_id,
                    'annee_scolaire_id' => $classe->annee_scolaire_id,
                    'effectif_max' => $classe->effectif_max,
                    'salle' => $classe->salle,
                    'date_fermeture' => now(),
                    'motif' => 'Désactivation massive'
                ]);
            }
            
            $count = Classe::whereIn('id', $ids)->update(['active' => false]);
            
            DB::commit();
            
            return redirect()->route('admin.classes.index')
                ->with('success', "$count classe(s) désactivée(s) et archivée(s) avec succès!");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la désactivation massive: ' . $e->getMessage());
        }
    }

    public function activate($id): RedirectResponse
    {
        $classe = Classe::findOrFail($id);
        $classe->update(['active' => true]);

        return redirect()->route('admin.classes.index')
            ->with('success', "Classe '{$classe->nom}' activée avec succès!");
    }

    public function deactivate($id): RedirectResponse
    {
        $classe = Classe::findOrFail($id);
        
        if ($classe->eleves()->count() > 0) {
            return redirect()->back()
                ->with('error', "Impossible de désactiver la classe '{$classe->nom}' car elle contient des élèves.");
        }

        DB::beginTransaction();
        try {
            ClasseHistorique::create([
                'classe_id' => $classe->id,
                'nom' => $classe->nom,
                'code_classe' => $classe->code_classe,
                'niveau_id' => $classe->niveau_id,
                'section_id' => $classe->section_id,
                'section_lettre' => $classe->section_lettre,
                'etablissement_id' => $classe->etablissement_id,
                'annee_scolaire_id' => $classe->annee_scolaire_id,
                'effectif_max' => $classe->effectif_max,
                'salle' => $classe->salle,
                'date_fermeture' => now(),
                'motif' => 'Désactivation individuelle'
            ]);

            $classe->update(['active' => false]);
            
            DB::commit();
            
            return redirect()->route('admin.classes.index')
                ->with('success', "Classe '{$classe->nom}' désactivée et archivée avec succès!");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la désactivation: ' . $e->getMessage());
        }
    }

    public function multipleSuccess($batchId): RedirectResponse
    {
        $count = Classe::where('batch_id', $batchId)->count();
        return redirect()
            ->route('admin.classes.index')
            ->with('success', "$count classe(s) créée(s) avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    public function multipleUpdateSuccess($batchId): RedirectResponse
    {
        $count = Classe::where('batch_id', $batchId)->count();
        return redirect()
            ->route('admin.classes.index')
            ->with('success', "$count classe(s) mise(s) à jour avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    public function update(Classe $classes, ClassesFormRequest $req): RedirectResponse
    {
        $data = $req->validated();

        if (empty($data['code_classe']) || 
            $data['nom'] !== $classes->nom || 
            $data['niveau_id'] !== $classes->niveau_id ||
            ($data['section_lettre'] ?? null) !== $classes->section_lettre) {
            $data['code_classe'] = $this->generateClassCode($data);
        }

        $classes->update($data);

        return redirect()
            ->route('admin.classes.index', ['id' => $classes->id])
            ->with('success', 'Classe mise à jour avec succès!');
    }

    public function updateSpeed(Classe $classes, Request $req)
    {
        foreach ($req->all() as $key => $value) {
            $classes->update([
                $key => $value
            ]);
        }

        return response()->json([
            'isSuccess' => true,
            'data' => $req->all()
        ]);
    }

    public function delete(Classe $classes): RedirectResponse
    {
        if ($classes->inscriptions()->exists()) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer cette classe car elle contient des inscriptions.');
        }

        if ($classes->eleves()->where('statut', 'actif')->exists()) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer cette classe car elle contient des élèves actifs.');
        }

        DB::beginTransaction();
        try {
            ClasseHistorique::create([
                'classe_id' => $classes->id,
                'nom' => $classes->nom,
                'code_classe' => $classes->code_classe,
                'niveau_id' => $classes->niveau_id,
                'section_id' => $classes->section_id,
                'section_lettre' => $classes->section_lettre,
                'etablissement_id' => $classes->etablissement_id,
                'annee_scolaire_id' => $classes->annee_scolaire_id,
                'effectif_max' => $classes->effectif_max,
                'salle' => $classes->salle,
                'date_fermeture' => now(),
                'motif' => 'Suppression manuelle'
            ]);

            $classes->delete();
            
            DB::commit();
            
            return redirect()->route('admin.classes.index')
                ->with('success', 'Classe supprimée et archivée avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    public function duplicate($id): RedirectResponse
    {
        $classe = Classe::findOrFail($id);
        
        $newClasse = $classe->replicate();
        $newClasse->nom = $classe->nom . ' (Copie)';
        $newClasse->code_classe = $this->generateClassCode([
            'nom' => $newClasse->nom,
            'niveau_id' => $classe->niveau_id,
            'etablissement_id' => $classe->etablissement_id,
            'section_lettre' => $classe->section_lettre
        ]);
        $newClasse->save();
        
        return redirect()
            ->route('admin.classes.index', ['id' => $newClasse->id])
            ->with('success', 'Classe dupliquée avec succès!');
    }

    public function export(Request $request)
    {
        $etablissementId = $request->get('etablissement_id');
        $format = $request->get('format', 'csv');
        
        // 👈 EXPORT AVEC option.section
        $query = Classe::with(['niveau', 'option.section', 'etablissement', 'annees_scolaire']);
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $classes = $query->orderBy('nom')->get();
        
        if ($format === 'csv') {
            $filename = 'classes-' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];
            
            $callback = function() use ($classes) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                
                fputcsv($file, [
                    'ID', 'Code', 'Nom', 'Niveau', 'Option', 'Section', 'Lettre', 
                    'Capacité max', 'Salle', 'Établissement', 'Année scolaire', 
                    'Statut', 'Date création'
                ]);
                
                foreach ($classes as $classe) {
                    fputcsv($file, [
                        $classe->id,
                        $classe->code_classe,
                        $classe->nom,
                        $classe->niveau->nom ?? '',
                        $classe->option->nom_option ?? '',
                        $classe->option->section->nom_section ?? '',
                        $classe->section_lettre ?? '',
                        $classe->effectif_max,
                        $classe->salle,
                        $classe->etablissement->nom ?? '',
                        $classe->annees_scolaire->annee ?? $classe->annees_scolaire->code ?? '',
                        $classe->active ? 'Active' : 'Inactive',
                        $classe->created_at->format('d/m/Y')
                    ]);
                }
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        $pdf = Pdf::loadView('pdf.classes-export', [
            'classes' => $classes,
            'date' => now()->format('d/m/Y')
        ]);
        
        return $pdf->download('classes-' . date('Y-m-d') . '.pdf');
    }

    // ============================================
    // MÉTHODES HISTORIQUE (avec option.section)
    // ============================================

    /**
     * Affiche la liste des classes archivées
     */
    public function historique(Request $request): View
    {
        // 👈 HISTORIQUE AVEC option.section
        $query = ClasseHistorique::with(['niveau', 'option.section', 'etablissement', 'anneeScolaire'])
            ->orderBy('date_fermeture', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code_classe', 'like', "%{$search}%")
                  ->orWhere('motif', 'like', "%{$search}%")
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  })
                  // 👈 RECHERCHE PAR OPTION DANS L'HISTORIQUE
                  ->orWhereHas('option', function($sub) use ($search) {
                      $sub->where('nom_option', 'like', "%{$search}%");
                  })
                  ->orWhereHas('niveau', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        if ($request->filled('motif')) {
            $query->where('motif', $request->motif);
        }
        
        if ($request->filled('date_debut')) {
            $query->whereDate('date_fermeture', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_fermeture', '<=', $request->date_fin);
        }
        
        if ($request->filled('effectif_min')) {
            $query->where('effectif_max', '>=', $request->effectif_min);
        }
        if ($request->filled('effectif_max')) {
            $query->where('effectif_max', '<=', $request->effectif_max);
        }
        
        $classesArchivees = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total' => ClasseHistorique::count(),
            'par_motif' => ClasseHistorique::select('motif', DB::raw('count(*) as total'))
                ->groupBy('motif')
                ->pluck('total', 'motif'),
            'par_mois' => ClasseHistorique::select(
                    DB::raw('DATE_FORMAT(date_fermeture, "%Y-%m") as mois'), 
                    DB::raw('count(*) as total')
                )
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(6)
                ->pluck('total', 'mois'),
            'par_etablissement' => ClasseHistorique::with('etablissement')
                ->select('etablissement_id', DB::raw('count(*) as total'))
                ->groupBy('etablissement_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $nom = $item->etablissement->nom ?? 'Inconnu';
                    return [$nom => $item->total];
                }),
        ];
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $motifs = ClasseHistorique::select('motif')
            ->distinct()
            ->whereNotNull('motif')
            ->orderBy('motif')
            ->pluck('motif');
        
        return view('components.classes/Hist.historique', compact(
            'classesArchivees',
            'stats',
            'etablissements',
            'academicYears',
            'motifs'
        ));
    }

    /**
     * Restaurer une classe depuis l'historique
     */
    public function restaurer($id): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $classeArchivee = ClasseHistorique::with('option')->findOrFail($id);
            
            $existingClasse = Classe::where('nom', $classeArchivee->nom)
                ->where('etablissement_id', $classeArchivee->etablissement_id)
                ->first();
            
            if ($existingClasse) {
                return redirect()->back()
                    ->with('error', "Une classe avec le nom '{$classeArchivee->nom}' existe déjà dans cet établissement.");
            }
            
            $nouvelleClasse = Classe::create([
                'nom' => $classeArchivee->nom,
                'code_classe' => $this->generateClassCode([
                    'nom' => $classeArchivee->nom,
                    'niveau_id' => $classeArchivee->niveau_id,
                    'etablissement_id' => $classeArchivee->etablissement_id,
                    'section_lettre' => $classeArchivee->section_lettre
                ]),
                'niveau_id' => $classeArchivee->niveau_id,
                'section_id' => $classeArchivee->section_id,
                'section_lettre' => $classeArchivee->section_lettre,
                'etablissement_id' => $classeArchivee->etablissement_id,
                'annee_scolaire_id' => AnneesScolaire::where('statut', 'en_cours')->first()->id ?? $classeArchivee->annee_scolaire_id,
                'effectif_max' => $classeArchivee->effectif_max,
                'salle' => $classeArchivee->salle,
                'active' => true,
                'batch_id' => 'RESTORE-' . strtoupper(Str::random(8))
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.classes.index', $nouvelleClasse->id)
                ->with('success', "Classe '{$nouvelleClasse->nom}' restaurée avec succès depuis l'archive!");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur restauration classe', [
                'archive_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la restauration: ' . $e->getMessage());
        }
    }

    /**
 * Supprimer définitivement une classe de l'historique
 */
public function deleteHistorique($id)
{
    try {
        $classeArchivee = ClasseHistorique::findOrFail($id);
        $nomClasse = $classeArchivee->nom;
        $classeArchivee->delete();
        
        // ✅ SI C'EST UNE REQUÊTE AJAX
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Classe '{$nomClasse}' supprimée définitivement."
            ]);
        }
        
        // ✅ SINON, REDIRECTION NORMALE
        return redirect()->route('admin.classes.historique')
            ->with('success', "Classe '{$nomClasse}' supprimée définitivement.");
            
    } catch (\Exception $e) {
        Log::error('Erreur suppression historique', [
            'archive_id' => $id,
            'error' => $e->getMessage()
        ]);
        
        // ✅ SI C'EST UNE REQUÊTE AJAX
        if (request()->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
        
        // ✅ SINON, REDIRECTION NORMALE
        return redirect()->back()
            ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
    }
}

    /**
     * Statistiques des classes archivées (API)
     */
    public function historiqueStats()
    {
        $stats = [
            'total' => ClasseHistorique::count(),
            'par_motif' => ClasseHistorique::select('motif', DB::raw('count(*) as total'))
                ->groupBy('motif')
                ->get(),
            'par_mois' => ClasseHistorique::select(DB::raw('DATE_FORMAT(date_fermeture, "%Y-%m") as mois'), DB::raw('count(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(12)
                ->get(),
            'par_etablissement' => ClasseHistorique::with('etablissement')
                ->select('etablissement_id', DB::raw('count(*) as total'))
                ->groupBy('etablissement_id')
                ->get()
                ->map(function($item) {
                    return [
                        'etablissement' => $item->etablissement->nom ?? 'Inconnu',
                        'total' => $item->total
                    ];
                })
        ];
        
        return response()->json($stats);
    }

    // ============================================
    // MÉTHODES DE TRANSFERT
    // ============================================

    /**
     * Formulaire de transfert des élèves
     */
    public function transferForm($id)
    {
        // 👈 TRANSFERT AVEC option.section
        $sourceClasse = Classe::with(['option.section', 'etablissement'])
            ->withCount('eleves')
            ->findOrFail($id);
        
        if ($sourceClasse->eleves_count === 0) {
            return redirect()->route('admin.classes.index')
                ->with('info', 'Cette classe ne contient aucun élève à transférer.');
        }
        
        $eleves = Eleve::where('classe_actuelle_id', $id)
            ->with(['personne', 'inscription'])
            ->get();
        
        $classesDestinations = ClasseHistorique::where('etablissement_id', $sourceClasse->etablissement_id)
            ->with(['option.section', 'etablissement', 'anneeScolaire'])
            ->orderBy('date_fermeture', 'desc')
            ->get()
            ->map(function($classe) {
                $classe->is_archive = true;
                $classe->eleves_count = 0;
                return $classe;
            });
        
        return view('components.classes/Trans/transfere', compact(
            'sourceClasse',
            'classesDestinations',
            'eleves'
        ));
    }

/**
 * Exécuter l'archivage de la classe
 */
public function transferStudents(Request $request, $id): RedirectResponse
{
    $validator = Validator::make($request->all(), [
        'confirm_transfer' => 'required|accepted',
    ], [
        'confirm_transfer.required' => 'Vous devez confirmer l\'archivage',
        'confirm_transfer.accepted' => 'Vous devez confirmer l\'archivage',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    DB::beginTransaction();
    
    try {
        $sourceClasse = Classe::withCount('eleves')->findOrFail($id);
        
        if ($sourceClasse->eleves_count === 0) {
            DB::rollBack();
            return redirect()->route('admin.classes.index')
                ->with('info', 'Cette classe ne contient aucun élève à archiver.');
        }
        
        // 1. Créer l'archive dans classe_historique
        $classeArchivee = ClasseHistorique::create([
            'classe_id' => $sourceClasse->id,
            'nom' => $sourceClasse->nom,
            'code_classe' => $sourceClasse->code_classe,
            'niveau_id' => $sourceClasse->niveau_id,
            'section_id' => $sourceClasse->section_id,
            'section_lettre' => $sourceClasse->section_lettre,
            'etablissement_id' => $sourceClasse->etablissement_id,
            'annee_scolaire_id' => $sourceClasse->annee_scolaire_id,
            'effectif_max' => $sourceClasse->effectif_max,
            'salle' => $sourceClasse->salle,
            'date_fermeture' => now(),
            'motif' => 'Archivage manuel'
        ]);
        
        // 2. ✅ DÉSACTIVER LA CLASSE SOURCE
        $sourceClasse->update(['active' => false]);
        
        DB::commit();
        
        return redirect()->route('admin.classes.index')
            ->with('success', "Classe '{$sourceClasse->nom}' archivée avec succès !");
    
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Erreur archivage classe', [
            'source_id' => $id,
            'error' => $e->getMessage()
        ]);
        return redirect()->back()
            ->with('error', 'Erreur lors de l\'archivage: ' . $e->getMessage());
    }
}

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Générer un code unique pour une classe
     */
    private function generateClassCode(array $data, array $context = []): string
    {
        $prefix = 'CLS';
        
        $etablissementId = $data['etablissement_id'] ?? $context['etablissement_id'] ?? 1;
        $etablissement = Etablissement::find($etablissementId);
        $etabCode = $etablissement ? substr(strtoupper(preg_replace('/[^A-Za-z]/', '', $etablissement->nom)), 0, 3) : 'ETB';
        if (strlen($etabCode) < 2) $etabCode = 'ETB';
        
        $niveau = NiveauxScolaire::find($data['niveau_id'] ?? 1);
        $niveauCode = $niveau ? ($niveau->code ?? substr(strtoupper($niveau->nom), 0, 2)) : 'LV';
        $niveauCode = preg_replace('/[^A-Z0-9]/', '', $niveauCode);
        
        $nomCode = substr(strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $data['nom'] ?? 'CLS')), 0, 3);
        
        $sectionLettre = strtoupper($data['section_lettre'] ?? '');
        
        $year = date('y');
        
        $baseCode = "{$prefix}-{$etabCode}-{$niveauCode}-{$nomCode}{$sectionLettre}-{$year}";
        $baseCode = strtoupper($baseCode);
        
        $code = $baseCode;
        $counter = 1;
        
        while (Classe::where('code_classe', $code)->exists()) {
            $code = $baseCode . '-' . $counter;
            $counter++;
        }
        
        return $code;
    }

    // ============================================
    // MÉTHODE API POUR LES OPTIONS
    // ============================================
    
    /**
     * Récupère toutes les options avec leur section pour les afficher dans le select
     */
    public function getOptionsWithSection()
    {
        $user = Auth::user();
        $etablissementId = null;
        
        if ($user && $user->role && $user->role->code_role !== 'SUPER_ADMIN') {
            if ($user->personne && $user->personne->etablissement_id) {
                $etablissementId = $user->personne->etablissement_id;
            }
            elseif ($user->enseignant_id) {
                $enseignant = $user->enseignant;
                $etablissementId = $enseignant ? $enseignant->etablissement_id : null;
            }
            elseif ($user->eleve_id) {
                $eleve = $user->eleve;
                $etablissementId = $eleve && $eleve->inscription ? $eleve->inscription->etablissement_id : null;
            }
            elseif ($user->parent_id) {
                $parent = $user->parent;
                $etablissementId = $parent && $parent->inscription ? $parent->inscription->etablissement_id : null;
            }
        }
        
        $options = Option::with('section')
            ->where('active', true)
            ->when($etablissementId, function($query) use ($etablissementId) {
                return $query->where('etablissement_id', $etablissementId);
            })
            ->orderBy('nom_option')
            ->get()
            ->map(function($option) {
                return [
                    'id' => $option->id,
                    'section_id' => $option->section_id,
                    'display' => $option->nom_option . ' : ' . ($option->section->nom_section ?? 'Sans section'),
                    'nom_option' => $option->nom_option,
                    'nom_section' => $option->section->nom_section ?? ''
                ];
            });
        
        return response()->json($options);
    }
}