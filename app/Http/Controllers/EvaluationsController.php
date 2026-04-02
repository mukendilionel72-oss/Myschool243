<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Trimestre;
use App\Models\Matiere;
use App\Models\Evaluation;
use App\Models\TypeEvaluation;
use App\Models\Utilisateur;
use App\Models\Eleve;
use App\Models\Note;
use App\Models\Semestre;
use App\Models\PeriodesScolaire;
use App\Notifications\EvaluationPlanifieeNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class EvaluationsController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté
     */
    private function getEtablissementId()
    {
        $user = Auth::user();
        
        if (!$user) {
            return null;
        }
        
        // SUPER ADMIN voit tout
        if ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
            return null;
        }
        
        // Pour les autres utilisateurs, récupérer l'établissement via la personne
        return $user->personne?->etablissement_id;
    }
    
    /**
     * Vérifier si une classe appartient à l'établissement de l'utilisateur
     */
    private function classeAppartientEtablissement($classeId): bool
    {
        $etablissementId = $this->getEtablissementId();
        
        if ($etablissementId === null) {
            return true;
        }
        
        $classe = Classe::find($classeId);
        
        return $classe && $classe->etablissement_id == $etablissementId;
    }
    
    /**
     * Vérifier si une matière appartient à l'établissement de l'utilisateur
     */
    private function matiereAppartientEtablissement($matiereId): bool
    {
        $etablissementId = $this->getEtablissementId();
        
        if ($etablissementId === null) {
            return true;
        }
        
        $matiere = Matiere::find($matiereId);
        
        return $matiere && $matiere->etablissement_id == $etablissementId;
    }
    
    /**
     * Vérifier si une évaluation appartient à l'établissement de l'utilisateur
     */
    private function evaluationAppartientEtablissement($evaluationId): bool
    {
        $etablissementId = $this->getEtablissementId();
        
        if ($etablissementId === null) {
            return true;
        }
        
        $evaluation = Evaluation::find($evaluationId);
        
        return $evaluation && $evaluation->etablissement_id == $etablissementId;
    }
    
    /**
     * Obtenir le libellé d'une période RDC
     */
    private function getPeriodeLibelle($periode)
    {
        $libelles = [
            'P1' => '1ère Période',
            'P2' => '2ème Période',
            'EXAM-T1' => 'Examen du 1er Semestre',
            'P3' => '3ème Période',
            'P4' => '4ème Période',
            'EXAM-T2' => 'Examen du 2ème Semestre (1ère partie)',
            'P5' => '5ème Période',
            'P6' => '6ème Période',
            'EXAM-T3' => 'Examen du 2ème Semestre (2ème partie)',
        ];
        
        return $libelles[$periode] ?? $periode;
    }
    
    /**
     * Obtenir le nom du semestre à partir de l'ID
     */
    private function getSemestreNom($semestreId)
    {
        $semestre = Semestre::find($semestreId);
        return $semestre?->nom ?? 'Non défini';
    }

    /**
     * Obtenir le nom complet de la classe avec section et option
     */
    private function getClasseNomComplet($classe)
    {
        if (!$classe) {
            return 'N/A';
        }
        
        $nomComplet = $classe->nom;
        
        // Ajouter la section si elle existe
        if ($classe->section) {
            $nomComplet .= ' ' . $classe->section->nom_section;
        }
        
        // Ajouter l'option si elle existe
        if ($classe->option) {
            $nomComplet .= ' (' . $classe->option->nom_option . ')';
        }
        
        return $nomComplet;
    }

    // ============================================
    // 1. MÉTHODES DE LISTE ET RECHERCHE
    // ============================================

    /**
     * Afficher la liste des évaluations
     */
    public function index(Request $request): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Evaluation::with(['classe', 'classe.section', 'classe.option', 'matiere', 'typeEvaluation', 'semestre', 'periode', 'trimestre'])
            ->orderBy('date_evaluation', 'desc');
        
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }

        // ============ FILTRES ============
        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('matiere_id')) {
            $query->where('matiere_id', $request->matiere_id);
        }

        if ($request->filled('type_evaluation_id')) {
            $query->where('type_evaluation_id', $request->type_evaluation_id);
        }

        if ($request->filled('semestre_id')) {
            $query->where('semestre_id', $request->semestre_id);
        }

        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        if ($request->filled('trimestre_id')) {
            $query->where('trimestre_id', $request->trimestre_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_evaluation', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_evaluation', '<=', $request->date_fin);
        }

        if ($request->filled('active')) {
            $query->where('active', $request->active);
        }

        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhereHas('matiere', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  })
                  ->orWhereHas('classe', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  });
            });
        }

        // ============ STATISTIQUES ============
        $statsQuery = Evaluation::query();
        if ($etablissementId !== null) {
            $statsQuery->where('etablissement_id', $etablissementId);
        }
        
        $stats = [
            'total' => (clone $statsQuery)->count(),
            'actives' => (clone $statsQuery)->where('active', true)->count(),
            'inactives' => (clone $statsQuery)->where('active', false)->count(),
            'par_semestre' => (clone $statsQuery)->with('semestre')
                ->select('semestre_id', DB::raw('count(*) as total'))
                ->groupBy('semestre_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $nom = $this->getSemestreNom($item->semestre_id);
                    return [$nom => $item->total];
                }),
            'aujourd_hui' => (clone $statsQuery)->whereDate('date_evaluation', today())->count(),
            'cette_semaine' => (clone $statsQuery)->whereBetween('date_evaluation', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'ce_mois' => (clone $statsQuery)->whereMonth('date_evaluation', now()->month)
                ->whereYear('date_evaluation', now()->year)
                ->count(),
        ];

        // ============ DONNÉES POUR FILTRES ============
        $classesQuery = Classe::where('active', true)->with(['section', 'option']);
        if ($etablissementId !== null) {
            $classesQuery->where('etablissement_id', $etablissementId);
        }
        $classes = $classesQuery->orderBy('nom')->get();
        
        $matieresQuery = Matiere::where('statut', 'actif');
        if ($etablissementId !== null) {
            $matieresQuery->where('etablissement_id', $etablissementId);
        }
        $matieres = $matieresQuery->orderBy('nom')->get();
        
        $typesEvaluation = TypeEvaluation::where('active', true)->orderBy('nom')->get();
        
        $semestres = Semestre::where(function($q) use ($etablissementId) {
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
        })->get();
        
        $periodes = PeriodesScolaire::with('anneeScolaire')
            ->whereHas('anneeScolaire', function($q) use ($etablissementId) {
                if ($etablissementId !== null) {
                    $q->where('etablissement_id', $etablissementId);
                }
                $q->where('statut', 'en_cours');
            })
            ->ordered()
            ->get();
        
        $trimestres = Trimestre::whereHas('anneeScolaire', function($q) use ($etablissementId) {
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
            $q->where('statut', 'en_cours');
        })->get();

        // ============ PAGINATION ============
        $evaluations = $query->paginate(15)->withQueryString();

        return view('components.evaluations.index', compact(
            'evaluations',
            'stats',
            'classes',
            'matieres',
            'typesEvaluation',
            'semestres',
            'periodes',
            'trimestres'
        ));
    }

    /**
     * API: Statistiques pour les cartes
     */
    public function stats(): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Evaluation::query();
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $stats = [
            'total' => (clone $query)->count(),
            'actives' => (clone $query)->where('active', true)->count(),
            'par_mois' => (clone $query)->select(
                DB::raw('DATE_FORMAT(date_evaluation, "%Y-%m") as mois'),
                DB::raw('count(*) as total')
            )
            ->groupBy('mois')
            ->orderBy('mois', 'desc')
            ->limit(6)
            ->get(),
            'par_type' => (clone $query)->with('typeEvaluation')
                ->select('type_evaluation_id', DB::raw('count(*) as total'))
                ->groupBy('type_evaluation_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $nom = $item->typeEvaluation->nom ?? 'Inconnu';
                    return [$nom => $item->total];
                }),
            'par_periode' => (clone $query)->with('periode')
                ->select('periode_id', DB::raw('count(*) as total'))
                ->groupBy('periode_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $libelle = $item->periode ? $this->getPeriodeLibelle($item->periode->periode) : 'Non défini';
                    return [$libelle => $item->total];
                }),
        ];

        return response()->json($stats);
    }

    /**
     * Recherche d'évaluations pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = $request->get('q');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $evaluationsQuery = Evaluation::with(['classe', 'matiere', 'typeEvaluation', 'periode']);
        
        if ($etablissementId !== null) {
            $evaluationsQuery->where('etablissement_id', $etablissementId);
        }
        
        $evaluations = $evaluationsQuery
            ->where(function($q) use ($query) {
                $q->where('titre', 'like', "%{$query}%")
                  ->orWhereHas('matiere', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%");
                  })
                  ->orWhereHas('classe', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%");
                  });
            })
            ->limit(20)
            ->orderBy('date_evaluation', 'desc')
            ->get()
            ->map(function($evaluation) {
                return [
                    'id' => $evaluation->id,
                    'text' => $evaluation->titre . ' - ' . $evaluation->classe->nom . ' (' . $evaluation->date_evaluation->format('d/m/Y') . ')',
                    'titre' => $evaluation->titre,
                    'classe' => $evaluation->classe->nom,
                    'classe_complet' => $this->getClasseNomComplet($evaluation->classe),
                    'matiere' => $evaluation->matiere->nom,
                    'type' => $evaluation->typeEvaluation->nom,
                    'periode' => $evaluation->periode ? $this->getPeriodeLibelle($evaluation->periode->periode) : 'Non défini',
                    'date' => $evaluation->date_evaluation->format('d/m/Y'),
                    'note_max' => $evaluation->note_max,
                    'active' => $evaluation->active,
                ];
            });

        return response()->json($evaluations);
    }

    // ============================================
    // 2. MÉTHODES DE CRÉATION
    // ============================================

    /**
     * Formulaire de création
     */
    public function create(): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $classesQuery = Classe::where('active', true)->with(['section', 'option']);
        if ($etablissementId !== null) {
            $classesQuery->where('etablissement_id', $etablissementId);
        }
        $classes = $classesQuery->orderBy('nom')->get();
        
        $matieresQuery = Matiere::where('statut', 'actif');
        if ($etablissementId !== null) {
            $matieresQuery->where('etablissement_id', $etablissementId);
        }
        $matieres = $matieresQuery->orderBy('nom')->get();
        
        $typesEvaluation = TypeEvaluation::where('active', true)->orderBy('nom')->get();
        
        $semestres = Semestre::where(function($q) use ($etablissementId) {
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
        })->get();
        
        $periodes = PeriodesScolaire::with('anneeScolaire')
            ->whereHas('anneeScolaire', function($q) use ($etablissementId) {
                if ($etablissementId !== null) {
                    $q->where('etablissement_id', $etablissementId);
                }
                $q->where('statut', 'en_cours');
            })
            ->ordered()
            ->get();

        return view('components/evaluations/form-evaluation/form-multiples-evalations', compact(
            'classes',
            'matieres',
            'typesEvaluation',
            'semestres',
            'periodes'
        ));
    }

    /**
     * Formulaire de création multiple
     */
    public function createMultiple(): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $classes = Classe::where('active', true)
            ->with(['section', 'option'])
            ->when($etablissementId, function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })
            ->orderBy('nom')
            ->get();
        
        $matieres = Matiere::where('statut', 'actif')
            ->when($etablissementId, function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })
            ->orderBy('nom')
            ->get();
        
        $typesEvaluation = TypeEvaluation::where('active', true)->orderBy('nom')->get();
        
        $semestres = Semestre::when($etablissementId, function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })
            ->get();
        
        $periodes = PeriodesScolaire::with('anneeScolaire')
            ->whereHas('anneeScolaire', function($q) use ($etablissementId) {
                if ($etablissementId !== null) {
                    $q->where('etablissement_id', $etablissementId);
                }
                $q->where('statut', 'en_cours');
            })
            ->ordered()
            ->get();
        
        $trimestres = Trimestre::whereHas('anneeScolaire', function($q) use ($etablissementId) {
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
            $q->where('statut', 'en_cours');
        })->get();
        
        $etablissementNom = $etablissementId 
            ? \App\Models\Etablissement::find($etablissementId)?->nom 
            : null;
        
        return view('components.evaluations.form-evaluation.form-multiples-evalations')
            ->with('classes', $classes)
            ->with('matieres', $matieres)
            ->with('typesEvaluation', $typesEvaluation)
            ->with('semestres', $semestres)
            ->with('periodes', $periodes)
            ->with('trimestres', $trimestres)
            ->with('etablissementId', $etablissementId)
            ->with('etablissementNom', $etablissementNom)
            ->with('isMassEdit', false)
            ->with('evaluations', collect());
    }
    
    // ============================================
    // 3. MÉTHODES DE MODIFICATION MULTIPLE
    // ============================================

    /**
     * Formulaire d'édition multiple
     */
    public function editMultiple(Request $request): View
    {
        Log::info('editMultiple - Début', ['ids' => $request->ids]);
        
        $ids = explode(',', $request->ids);
        $etablissementId = $this->getEtablissementId();
        
        Log::info('editMultiple - IDs', ['ids' => $ids, 'etablissementId' => $etablissementId]);
        
        // Récupérer les évaluations qui appartiennent à l'établissement
        $evaluations = Evaluation::with(['classe', 'classe.section', 'classe.option', 'matiere', 'typeEvaluation', 'semestre', 'periode', 'trimestre'])
            ->whereIn('id', $ids)
            ->where(function($q) use ($etablissementId) {
                if ($etablissementId !== null) {
                    $q->where('etablissement_id', $etablissementId);
                }
            })
            ->get();
        
        Log::info('editMultiple - Évaluations trouvées', ['count' => $evaluations->count()]);
        
        if ($evaluations->isEmpty()) {
            abort(404, 'Aucune évaluation trouvée');
        }
        
        // Données pour les filtres
        $classesQuery = Classe::where('active', true)->with(['section', 'option']);
        if ($etablissementId !== null) {
            $classesQuery->where('etablissement_id', $etablissementId);
        }
        $classes = $classesQuery->orderBy('nom')->get();
        
        $matieresQuery = Matiere::where('statut', 'actif');
        if ($etablissementId !== null) {
            $matieresQuery->where('etablissement_id', $etablissementId);
        }
        $matieres = $matieresQuery->orderBy('nom')->get();
        
        $typesEvaluation = TypeEvaluation::where('active', true)->orderBy('nom')->get();
        
        $semestres = Semestre::where(function($q) use ($etablissementId) {
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
        })->get();
        
        $periodes = PeriodesScolaire::with('anneeScolaire')
            ->whereHas('anneeScolaire', function($q) use ($etablissementId) {
                if ($etablissementId !== null) {
                    $q->where('etablissement_id', $etablissementId);
                }
                $q->where('statut', 'en_cours');
            })
            ->ordered()
            ->get();
        
        $trimestres = Trimestre::whereHas('anneeScolaire', function($q) use ($etablissementId) {
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
            $q->where('statut', 'en_cours');
        })->get();
        
        $etablissementNom = null;
        if ($etablissementId) {
            $etab = \App\Models\Etablissement::find($etablissementId);
            $etablissementNom = $etab?->nom;
        }
        
        Log::info('editMultiple - Données préparées', [
            'classes_count' => $classes->count(),
            'matieres_count' => $matieres->count(),
            'semestres_count' => $semestres->count(),
            'periodes_count' => $periodes->count(),
            'trimestres_count' => $trimestres->count(),
        ]);
        
        return view('components.evaluations.form-evaluation.form-multiples-evalations', compact(
            'evaluations',
            'classes',
            'matieres',
            'typesEvaluation',
            'semestres',
            'periodes',
            'trimestres',
            'etablissementId',
            'etablissementNom'
        ))->with('isMassEdit', true);
    }

    /**
     * Mettre à jour plusieurs évaluations (AJAX)
     */
    public function updateMultiple(Request $request): JsonResponse
    {
        Log::info('updateMultiple - Début', ['request_data' => $request->all()]);
        
        $etablissementId = $this->getEtablissementId();
        
        // Vérifier si le champ evaluations existe
        if (!$request->has('evaluations')) {
            Log::error('updateMultiple - Champ evaluations manquant');
            return response()->json([
                'success' => false,
                'message' => 'Le champ evaluations est manquant'
            ], 422);
        }
        
        $validator = Validator::make($request->all(), [
            'etablissement_id' => 'required|exists:etablissements,id',
            'evaluations' => 'required|json',
        ]);
        
        if ($validator->fails()) {
            Log::error('updateMultiple - Erreur validation:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $evaluationsData = json_decode($request->evaluations, true);
        
        Log::info('updateMultiple - EvaluationsData décodées', [
            'count' => count($evaluationsData),
            'data' => $evaluationsData
        ]);
        
        if (empty($evaluationsData) || !is_array($evaluationsData)) {
            Log::error('updateMultiple - Aucune donnée valide');
            return response()->json([
                'success' => false,
                'message' => 'Aucune évaluation valide à modifier'
            ], 422);
        }
        
        DB::beginTransaction();
        
        try {
            $updated = 0;
            $errors = [];
            
            foreach ($evaluationsData as $index => $data) {
                Log::info('updateMultiple - Traitement ligne', ['index' => $index, 'data' => $data]);
                
                // Vérifier que l'ID est présent
                if (!isset($data['id']) || empty($data['id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": ID d'évaluation manquant";
                    Log::warning('updateMultiple - ID manquant', ['index' => $index]);
                    continue;
                }
                
                // Vérifier les données obligatoires
                if (!isset($data['titre']) || empty($data['titre'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Titre manquant";
                    continue;
                }
                if (!isset($data['classe_id']) || empty($data['classe_id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Classe manquante";
                    continue;
                }
                if (!isset($data['matiere_id']) || empty($data['matiere_id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Matière manquante";
                    continue;
                }
                if (!isset($data['type_evaluation_id']) || empty($data['type_evaluation_id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Type d'évaluation manquant";
                    continue;
                }
                if (!isset($data['date_evaluation']) || empty($data['date_evaluation'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Date manquante";
                    continue;
                }
                if (!isset($data['note_max']) || empty($data['note_max'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Note maximale manquante";
                    continue;
                }
                
                // Vérifier que l'évaluation appartient à l'établissement
                if (!$this->evaluationAppartientEtablissement($data['id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Évaluation non autorisée";
                    Log::warning('updateMultiple - Évaluation non autorisée', ['id' => $data['id']]);
                    continue;
                }
                
                // Vérifier que la classe appartient à l'établissement
                if (!$this->classeAppartientEtablissement($data['classe_id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Classe non autorisée";
                    continue;
                }
                
                // Vérifier que la matière appartient à l'établissement
                if (!$this->matiereAppartientEtablissement($data['matiere_id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Matière non autorisée";
                    continue;
                }
                
                try {
                    $evaluation = Evaluation::find($data['id']);
                    if ($evaluation) {
                        $updateData = [
                            'type_evaluation_id' => (int) $data['type_evaluation_id'],
                            'classe_id' => (int) $data['classe_id'],
                            'matiere_id' => (int) $data['matiere_id'],
                            'titre' => trim($data['titre']),
                            'date_evaluation' => $data['date_evaluation'],
                            'note_max' => (float) $data['note_max'],
                            'active' => isset($data['active']) ? (bool) $data['active'] : $evaluation->active,
                        ];
                        
                        // Ajouter les champs optionnels
                        $updateData['semestre_id'] = isset($data['semestre_id']) && !empty($data['semestre_id']) ? (int) $data['semestre_id'] : null;
                        $updateData['periode_id'] = isset($data['periode_id']) && !empty($data['periode_id']) ? (int) $data['periode_id'] : null;
                        $updateData['trimestre_id'] = isset($data['trimestre_id']) && !empty($data['trimestre_id']) ? (int) $data['trimestre_id'] : null;
                        
                        Log::info('updateMultiple - Mise à jour', ['id' => $data['id'], 'updateData' => $updateData]);
                        
                        $evaluation->update($updateData);
                        $updated++;
                        
                        Log::info('Évaluation modifiée', [
                            'evaluation_id' => $evaluation->id,
                            'user_id' => Auth::id(),
                        ]);
                    } else {
                        $errors[] = "Ligne " . ($index + 1) . ": Évaluation non trouvée";
                        Log::warning('updateMultiple - Évaluation non trouvée', ['id' => $data['id']]);
                    }
                } catch (\Exception $e) {
                    $errors[] = "Ligne " . ($index + 1) . ": " . $e->getMessage();
                    Log::error('updateMultiple - Erreur modification', [
                        'index' => $index,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
            
            DB::commit();
            
            $message = $updated . ' évaluation(s) modifiée(s) avec succès';
            if (!empty($errors)) {
                $message .= '. ' . count($errors) . ' erreur(s) rencontrée(s)';
            }
            
            Log::info('updateMultiple - Terminé', ['updated' => $updated, 'errors' => count($errors)]);
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'updated' => $updated,
                'errors' => $errors
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('updateMultiple - Erreur transaction', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Création multiple via AJAX (format JSON)
     */
    public function storeMultiple(Request $request): JsonResponse
    {
        Log::info('storeMultiple - Début', ['request_data' => $request->all()]);
        
        $etablissementId = $this->getEtablissementId();
        
        // Si c'est un admin école, forcer son établissement
        if ($etablissementId !== null && !$request->has('etablissement_id')) {
            $request->merge(['etablissement_id' => $etablissementId]);
            Log::info('storeMultiple - Établissement forcé', ['etablissementId' => $etablissementId]);
        }
        
        // Vérifier si le champ evaluations existe
        if (!$request->has('evaluations')) {
            Log::error('storeMultiple - Champ evaluations manquant');
            return response()->json([
                'success' => false,
                'message' => 'Le champ evaluations est manquant'
            ], 422);
        }
        
        $validator = Validator::make($request->all(), [
            'etablissement_id' => 'required|exists:etablissements,id',
            'evaluations' => 'required|json',
        ]);
        
        if ($validator->fails()) {
            Log::error('storeMultiple - Erreur validation:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $evaluationsData = json_decode($request->evaluations, true);
        
        Log::info('storeMultiple - EvaluationsData décodées', [
            'count' => count($evaluationsData),
            'data' => $evaluationsData
        ]);
        
        if (empty($evaluationsData) || !is_array($evaluationsData)) {
            Log::error('storeMultiple - Aucune donnée valide');
            return response()->json([
                'success' => false,
                'message' => 'Aucune évaluation valide à créer'
            ], 422);
        }
        
        DB::beginTransaction();
        
        try {
            $created = 0;
            $errors = [];
            $etablissementId = $request->etablissement_id;
            
            foreach ($evaluationsData as $index => $data) {
                Log::info('storeMultiple - Traitement ligne', ['index' => $index, 'data' => $data]);
                
                // Vérifier les données obligatoires
                if (!isset($data['titre']) || empty($data['titre'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Titre manquant";
                    continue;
                }
                if (!isset($data['classe_id']) || empty($data['classe_id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Classe manquante";
                    continue;
                }
                if (!isset($data['matiere_id']) || empty($data['matiere_id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Matière manquante";
                    continue;
                }
                if (!isset($data['type_evaluation_id']) || empty($data['type_evaluation_id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Type d'évaluation manquant";
                    continue;
                }
                if (!isset($data['date_evaluation']) || empty($data['date_evaluation'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Date manquante";
                    continue;
                }
                if (!isset($data['note_max']) || empty($data['note_max'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Note maximale manquante";
                    continue;
                }
                
                // Vérifier les permissions
                if (!$this->classeAppartientEtablissement($data['classe_id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Classe non autorisée pour cet établissement";
                    Log::warning('storeMultiple - Classe non autorisée', ['classe_id' => $data['classe_id']]);
                    continue;
                }
                
                if (!$this->matiereAppartientEtablissement($data['matiere_id'])) {
                    $errors[] = "Ligne " . ($index + 1) . ": Matière non autorisée pour cet établissement";
                    Log::warning('storeMultiple - Matière non autorisée', ['matiere_id' => $data['matiere_id']]);
                    continue;
                }
                
                try {
                    $evaluationData = [
                        'etablissement_id' => $etablissementId,
                        'type_evaluation_id' => (int) $data['type_evaluation_id'],
                        'classe_id' => (int) $data['classe_id'],
                        'matiere_id' => (int) $data['matiere_id'],
                        'titre' => trim($data['titre']),
                        'date_evaluation' => $data['date_evaluation'],
                        'note_max' => (float) $data['note_max'],
                        'active' => isset($data['active']) ? (bool) $data['active'] : true,
                    ];
                    
                    // Ajouter les champs optionnels
                    if (isset($data['semestre_id']) && !empty($data['semestre_id'])) {
                        $evaluationData['semestre_id'] = (int) $data['semestre_id'];
                    }
                    
                    if (isset($data['periode_id']) && !empty($data['periode_id'])) {
                        $evaluationData['periode_id'] = (int) $data['periode_id'];
                    }
                    
                    if (isset($data['trimestre_id']) && !empty($data['trimestre_id'])) {
                        $evaluationData['trimestre_id'] = (int) $data['trimestre_id'];
                    }
                    
                    Log::info('storeMultiple - Création évaluation', $evaluationData);
                    
                    $evaluation = Evaluation::create($evaluationData);
                    $created++;
                    
                    Log::info('Évaluation créée', [
                        'evaluation_id' => $evaluation->id,
                        'etablissement_id' => $etablissementId,
                        'titre' => $evaluation->titre
                    ]);
                    
                } catch (\Exception $e) {
                    $errors[] = "Ligne " . ($index + 1) . ": " . $e->getMessage();
                    Log::error('storeMultiple - Erreur création', [
                        'index' => $index,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
            
            DB::commit();
            
            $message = $created . ' évaluation(s) créée(s) avec succès';
            if (!empty($errors)) {
                $message .= '. ' . count($errors) . ' erreur(s) rencontrée(s)';
            }
            
            Log::info('storeMultiple - Terminé', ['created' => $created, 'errors' => count($errors)]);
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'created' => $created,
                'errors' => $errors
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('storeMultiple - Erreur transaction', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les administrateurs et enseignants pour les notifications
     */
    private function getAdminsAndTeachers()
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Utilisateur::whereHas('role', function($q) {
            $q->whereIn('code_role', ['admin', 'direction', 'secretaire', 'censeur', 'enseignant']);
        });
        
        if ($etablissementId !== null) {
            $query->whereHas('personne', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        
        return $query->get();
    }

    /**
     * Récupérer les élèves d'une classe pour les notifications
     */
    private function getElevesDeLaClasse($classeId)
    {
        return Eleve::where('classe_actuelle_id', $classeId)
            ->where('statut', 'actif')
            ->with('parents.user')
            ->get();
    }

    /**
     * Enregistrer une évaluation
     */
    public function store(Request $request): RedirectResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        if (!$this->classeAppartientEtablissement($request->classe_id)) {
            return redirect()->back()
                ->with('error', 'Accès non autorisé à cette classe.')
                ->withInput();
        }
        
        if (!$this->matiereAppartientEtablissement($request->matiere_id)) {
            return redirect()->back()
                ->with('error', 'Accès non autorisé à cette matière.')
                ->withInput();
        }
        
        $validator = Validator::make($request->all(), [
            'type_evaluation_id' => 'required|exists:type_evaluations,id',
            'classe_id' => 'required|exists:classes,id',
            'matiere_id' => 'required|exists:matieres,id',
            'titre' => 'required|string|max:150',
            'date_evaluation' => 'required|date',
            'semestre_id' => 'nullable|exists:semestres,id',
            'periode_id' => 'nullable|exists:periodes_scolaires,id',
            'trimestre_id' => 'nullable|exists:trimestres,id',
            'note_max' => 'required|numeric|min:0|max:100',
            'active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $data = $request->all();
            $data['active'] = $request->has('active') ? true : false;
            $data['etablissement_id'] = $etablissementId;

            $evaluation = Evaluation::create($data);

            DB::commit();

            Log::info('Évaluation créée', [
                'evaluation_id' => $evaluation->id,
                'etablissement_id' => $etablissementId
            ]);

            return redirect()
                ->route('admin.evaluations.index')
                ->with('success', 'Évaluation créée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création évaluation', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    // ============================================
    // 3. MÉTHODES DE MODIFICATION
    // ============================================

    /**
     * Formulaire d'édition
     */
    public function edit($id): View
    {
        if (!$this->evaluationAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $etablissementId = $this->getEtablissementId();
        
        $evaluation = Evaluation::with(['classe', 'classe.section', 'classe.option', 'matiere', 'typeEvaluation', 'semestre', 'periode', 'trimestre'])->findOrFail($id);
        
        $classesQuery = Classe::where('active', true)->with(['section', 'option']);
        if ($etablissementId !== null) {
            $classesQuery->where('etablissement_id', $etablissementId);
        }
        $classes = $classesQuery->orderBy('nom')->get();
        
        $matieresQuery = Matiere::where('statut', 'actif');
        if ($etablissementId !== null) {
            $matieresQuery->where('etablissement_id', $etablissementId);
        }
        $matieres = $matieresQuery->orderBy('nom')->get();
        
        $typesEvaluation = TypeEvaluation::where('active', true)->orderBy('nom')->get();
        
        $semestres = Semestre::where(function($q) use ($etablissementId) {
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
        })->get();
        
        $periodes = PeriodesScolaire::with('anneeScolaire')
            ->whereHas('anneeScolaire', function($q) use ($etablissementId) {
                if ($etablissementId !== null) {
                    $q->where('etablissement_id', $etablissementId);
                }
                $q->where('statut', 'en_cours');
            })
            ->ordered()
            ->get();
        
        $trimestres = Trimestre::whereHas('anneeScolaire', function($q) use ($etablissementId) {
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
            $q->where('statut', 'en_cours');
        })->get();

        return view('components.evaluations.edit', compact(
            'evaluation',
            'classes',
            'matieres',
            'typesEvaluation',
            'semestres',
            'periodes',
            'trimestres'
        ));
    }

    /**
     * Mettre à jour une évaluation
     */
    public function update(Request $request, $id): RedirectResponse
    {
        if (!$this->evaluationAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $evaluation = Evaluation::findOrFail($id);
        
        if ($request->filled('classe_id') && !$this->classeAppartientEtablissement($request->classe_id)) {
            return redirect()->back()
                ->with('error', 'Accès non autorisé à cette classe.')
                ->withInput();
        }
        
        if ($request->filled('matiere_id') && !$this->matiereAppartientEtablissement($request->matiere_id)) {
            return redirect()->back()
                ->with('error', 'Accès non autorisé à cette matière.')
                ->withInput();
        }

        $validator = Validator::make($request->all(), [
            'type_evaluation_id' => 'sometimes|exists:type_evaluations,id',
            'classe_id' => 'sometimes|exists:classes,id',
            'matiere_id' => 'sometimes|exists:matieres,id',
            'titre' => 'sometimes|string|max:150',
            'date_evaluation' => 'sometimes|date',
            'semestre_id' => 'nullable|exists:semestres,id',
            'periode_id' => 'nullable|exists:periodes_scolaires,id',
            'trimestre_id' => 'nullable|exists:trimestres,id',
            'note_max' => 'sometimes|numeric|min:0|max:100',
            'active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $data = $request->all();
            if ($request->has('active')) {
                $data['active'] = $request->active;
            }

            $evaluation->update($data);

            DB::commit();

            return redirect()
                ->route('admin.evaluations.index')
                ->with('success', 'Évaluation mise à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Mise à jour rapide (AJAX)
     */
    public function updateSpeed(Evaluation $evaluation, Request $request): JsonResponse
    {
        if (!$this->evaluationAppartientEtablissement($evaluation->id)) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'active' => 'sometimes|boolean',
            'date_evaluation' => 'sometimes|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Données invalides'
            ], 422);
        }

        DB::beginTransaction();

        try {
            foreach ($request->all() as $key => $value) {
                if (in_array($key, ['active', 'date_evaluation'])) {
                    $evaluation->update([$key => $value]);
                }
            }

            DB::commit();

            return response()->json([
                'isSuccess' => true,
                'message' => 'Mise à jour effectuée'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 4. MÉTHODES D'AFFICHAGE
    // ============================================

    /**
     * Voir les détails d'une évaluation
     */
    public function show($id): JsonResponse
    {
        if (!$this->evaluationAppartientEtablissement($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        try {
            $evaluation = Evaluation::with([
                'classe',
                'classe.section',
                'classe.option',
                'matiere',
                'typeEvaluation',
                'semestre',
                'periode',
                'trimestre',
                'etablissement'
            ])->findOrFail($id);

            // Obtenir le nom complet de la classe
            $classeNomComplet = $this->getClasseNomComplet($evaluation->classe);

            $stats = [
                'total_eleves' => Eleve::where('classe_actuelle_id', $evaluation->classe_id)
                    ->where('statut', 'actif')
                    ->count(),
                'notes_saisies' => Note::where('evaluation_id', $id)->count(),
                'notes_absents' => Note::where('evaluation_id', $id)->where('est_absent', true)->count(),
                'moyenne' => Note::where('evaluation_id', $id)->avg('cote_obtenue'),
                'max' => Note::where('evaluation_id', $id)->max('cote_obtenue'),
                'min' => Note::where('evaluation_id', $id)->min('cote_obtenue'),
            ];

            return response()->json([
                'success' => true,
                'evaluation' => [
                    'id' => $evaluation->id,
                    'titre' => $evaluation->titre,
                    'classe' => $classeNomComplet,
                    'matiere' => $evaluation->matiere->nom ?? 'N/A',
                    'type' => $evaluation->typeEvaluation->nom ?? 'N/A',
                    'date' => $evaluation->date_evaluation->format('d/m/Y'),
                    'semestre' => $evaluation->semestre?->nom ?? 'Non défini',
                    'periode' => $evaluation->periode ? $this->getPeriodeLibelle($evaluation->periode->periode) : 'Non défini',
                    'trimestre' => $evaluation->trimestre?->nom ?? 'Non défini',
                    'note_max' => $evaluation->note_max,
                    'active' => $evaluation->active,
                    'stats' => $stats,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 5. MÉTHODES DE SUPPRESSION
    // ============================================

    /**
     * Supprimer une évaluation
     */
    public function delete($id): RedirectResponse
    {
        if (!$this->evaluationAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        DB::beginTransaction();

        try {
            $evaluation = Evaluation::findOrFail($id);

            if (Note::where('evaluation_id', $id)->exists()) {
                return redirect()->back()
                    ->with('error', 'Impossible de supprimer cette évaluation car des notes y sont associées.');
            }

            $evaluation->delete();

            DB::commit();

            return redirect()
                ->route('admin.evaluations.index')
                ->with('success', 'Évaluation supprimée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

 /**
 * Suppression multiple
 */
public function deleteMultiple(Request $request): JsonResponse
{
    // Récupérer les IDs depuis le champ 'ids' du formulaire
    $ids = explode(',', $request->input('ids'));
    
    Log::info('deleteMultiple - Début', [
        'all_input' => $request->all(),
        'ids_input' => $request->input('ids'),
        'ids_array' => $ids,
        'method' => $request->method(),
        'has_token' => $request->has('_token')
    ]);
    
    if (empty($ids) || empty($ids[0])) {
        return response()->json([
            'success' => false,
            'message' => 'Aucune évaluation sélectionnée'
        ], 400);
    }

    DB::beginTransaction();

    try {
        $validIds = [];
        $invalidIds = [];
        
        foreach ($ids as $id) {
            if ($this->evaluationAppartientEtablissement($id)) {
                $validIds[] = $id;
            } else {
                $invalidIds[] = $id;
            }
        }
        
        if (empty($validIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune évaluation valide à supprimer'
            ], 400);
        }
        
        // Vérifier les évaluations qui ont des notes
        $withNotes = Evaluation::whereIn('id', $validIds)
            ->whereHas('notes')
            ->count();

        if ($withNotes > 0) {
            return response()->json([
                'success' => false,
                'message' => $withNotes . ' évaluation(s) ont des notes associées et ne peuvent pas être supprimées'
            ], 400);
        }

        $deleted = Evaluation::whereIn('id', $validIds)->delete();

        DB::commit();
        
        $message = $deleted . ' évaluation(s) supprimée(s) avec succès';
        if (!empty($invalidIds)) {
            $message .= ' (' . count($invalidIds) . ' évaluation(s) non autorisée(s))';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'deleted' => $deleted
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('deleteMultiple - Erreur: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
}
    // ============================================
    // 6. MÉTHODES POUR LES NOTES
    // ============================================

    /**
     * Afficher le formulaire de saisie des notes (saisie multiple)
     */
    public function saisieNotes($id): View
    {
        if (!$this->evaluationAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $evaluation = Evaluation::with(['classe', 'classe.section', 'classe.option', 'matiere', 'typeEvaluation'])->findOrFail($id);
        
        $eleves = Eleve::where('classe_actuelle_id', $evaluation->classe_id)
            ->where('statut', 'actif')
            ->with('personne')
            ->orderBy(
                \App\Models\Personne::select('nom_complet')
                    ->whereColumn('personnes.id', 'eleves.personne_id')
                    ->limit(1)
            )
            ->get();

        $notesExistantes = Note::where('evaluation_id', $id)
            ->get()
            ->keyBy('eleve_id');

        return view('components.evaluations.saisie-notes', compact(
            'evaluation',
            'eleves',
            'notesExistantes'
        ));
    }

    /**
     * Enregistrer les notes (saisie multiple)
     */
    public function storeNotes(Request $request, $id): RedirectResponse
    {
        if (!$this->evaluationAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $evaluation = Evaluation::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'notes' => 'required|array',
            'notes.*.cote' => 'nullable|numeric|min:0|max:' . $evaluation->note_max,
            'notes.*.absent' => 'boolean',
            'notes.*.commentaire' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            foreach ($request->notes as $eleveId => $noteData) {
                if (isset($noteData['cote']) || isset($noteData['absent'])) {
                    Note::updateOrCreate(
                        [
                            'evaluation_id' => $id,
                            'eleve_id' => $eleveId,
                        ],
                        [
                            'cote_obtenue' => $noteData['cote'] ?? 0,
                            'est_absent' => $noteData['absent'] ?? false,
                            'commentaire_prof' => $noteData['commentaire'] ?? null,
                            'etablissement_id' => $evaluation->etablissement_id,
                        ]
                    );
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.evaluations.index')
                ->with('success', 'Notes enregistrées avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    // ============================================
    // 7. MÉTHODES D'EXPORT
    // ============================================

    /**
     * Exporter la liste des évaluations
     */
    public function export(Request $request)
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Evaluation::with(['classe', 'classe.section', 'classe.option', 'matiere', 'typeEvaluation', 'semestre', 'periode', 'trimestre']);
        
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('matiere_id')) {
            $query->where('matiere_id', $request->matiere_id);
        }

        if ($request->filled('semestre_id')) {
            $query->where('semestre_id', $request->semestre_id);
        }

        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        if ($request->filled('trimestre_id')) {
            $query->where('trimestre_id', $request->trimestre_id);
        }

        $evaluations = $query->orderBy('date_evaluation', 'desc')->get();

        $filename = 'evaluations-' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'w+');

        fputcsv($handle, [
            'ID',
            'Titre',
            'Classe',
            'Matière',
            'Type',
            'Date',
            'Semestre',
            'Période',
            'Trimestre',
            'Note max',
            'Active',
            'Nb notes',
        ]);

        foreach ($evaluations as $evaluation) {
            $nbNotes = Note::where('evaluation_id', $evaluation->id)->count();
            $classeNomComplet = $this->getClasseNomComplet($evaluation->classe);

            fputcsv($handle, [
                $evaluation->id,
                $evaluation->titre,
                $classeNomComplet,
                $evaluation->matiere->nom ?? 'N/A',
                $evaluation->typeEvaluation->nom ?? 'N/A',
                $evaluation->date_evaluation->format('d/m/Y'),
                $evaluation->semestre?->nom ?? 'Non défini',
                $evaluation->periode ? $this->getPeriodeLibelle($evaluation->periode->periode) : 'Non défini',
                $evaluation->trimestre?->nom ?? 'Non défini',
                $evaluation->note_max,
                $evaluation->active ? 'Oui' : 'Non',
                $nbNotes,
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}