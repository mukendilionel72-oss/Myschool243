<?php

namespace App\Http\Controllers;

use App\Models\AnneesScolaire;
use App\Models\PeriodesScolaire;
use App\Models\Semestre;
use App\Models\Trimestre;
use App\Models\Utilisateur;
use App\Notifications\PeriodeActiveeNotification;
use App\Notifications\PeriodeClotureeNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PeriodesScolairesController extends Controller
{
    // ============================================
    // 1. MÉTHODES DE LISTE, RECHERCHE, FILTRES
    // ============================================
    
    /**
     * Afficher la liste des périodes scolaires avec filtres, tri et pagination
     */
    public function index(Request $request): View
    {
        $query = PeriodesScolaire::with(['anneeScolaire', 'semestre', 'trimestre']);
        
        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('periode', 'like', "%{$search}%")
                  ->orWhereHas('anneeScolaire', function($sub) use ($search) {
                      $sub->where('annee', 'like', "%{$search}%");
                  })
                  ->orWhereHas('semestre', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  });
            });
        }
        
        // ============ FILTRES ============
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        if ($request->filled('semestre_id')) {
            $query->where('semestre_id', $request->semestre_id);
        }
        
        if ($request->filled('trimestre_id')) {
            $query->where('trimestre_id', $request->trimestre_id);
        }
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('type_periode')) {
            if ($request->type_periode === 'enseignement') {
                $query->whereIn('periode', ['P1', 'P2', 'P3', 'P4', 'P5', 'P6']);
            } elseif ($request->type_periode === 'examen') {
                $query->whereIn('periode', ['EXAM-T1', 'EXAM-T2', 'EXAM-T3']);
            }
        }
        
        // Filtres de dates
        if ($request->filled('date_debut_min')) {
            $query->where('date_debut', '>=', $request->date_debut_min);
        }
        
        if ($request->filled('date_debut_max')) {
            $query->where('date_debut', '<=', $request->date_debut_max);
        }
        
        // ============ TRI ============
        $sortBy = in_array($request->sort_by, ['periode', 'date_debut', 'date_fin', 'statut', 'created_at']) 
            ? $request->sort_by 
            : 'date_debut';
        $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';
        
        $query->orderBy($sortBy, $sortDir);
        
        // ============ PAGINATION ============
        $periodes = $query->paginate(15)->withQueryString();
        
        // ============ STATISTIQUES POUR LES CARTES ============
        $stats = [
            'total' => PeriodesScolaire::count(),
            'planifiees' => PeriodesScolaire::where('statut', PeriodesScolaire::STATUT_PLANIFIE)->count(),
            'en_cours' => PeriodesScolaire::where('statut', PeriodesScolaire::STATUT_EN_COURS)->count(),
            'cloturees' => PeriodesScolaire::where('statut', PeriodesScolaire::STATUT_CLOTURE)->count(),
            'archivees' => PeriodesScolaire::where('statut', PeriodesScolaire::STATUT_ARCHIVED)->count(),
            'enseignement' => PeriodesScolaire::whereIn('periode', ['P1', 'P2', 'P3', 'P4', 'P5', 'P6'])->count(),
            'examens' => PeriodesScolaire::whereIn('periode', ['EXAM-T1', 'EXAM-T2', 'EXAM-T3'])->count(),
        ];
        
        // ============ DONNÉES POUR LES FILTRES ============
        $anneesScolaires = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $semestres = Semestre::all();
        $trimestres = Trimestre::all();
        $statuts = [
            PeriodesScolaire::STATUT_PLANIFIE => 'Planifié',
            PeriodesScolaire::STATUT_EN_COURS => 'En cours',
            PeriodesScolaire::STATUT_CLOTURE => 'Clôturé',
            PeriodesScolaire::STATUT_ARCHIVED => 'Archivé',
        ];
        
        return view('components.periodes-scolaires.index', compact(
            'periodes',
            'stats',
            'anneesScolaires',
            'semestres',
            'trimestres',
            'statuts',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total' => PeriodesScolaire::count(),
            'planifiees' => PeriodesScolaire::where('statut', PeriodesScolaire::STATUT_PLANIFIE)->count(),
            'en_cours' => PeriodesScolaire::where('statut', PeriodesScolaire::STATUT_EN_COURS)->count(),
            'cloturees' => PeriodesScolaire::where('statut', PeriodesScolaire::STATUT_CLOTURE)->count(),
            'archivees' => PeriodesScolaire::where('statut', PeriodesScolaire::STATUT_ARCHIVED)->count(),
            'par_annee' => PeriodesScolaire::with('anneeScolaire')
                ->select('annee_scolaire_id', DB::raw('count(*) as total'))
                ->groupBy('annee_scolaire_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $annee = $item->anneeScolaire->annee ?? 'Inconnue';
                    return [$annee => $item->total];
                }),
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
        $anneesScolaires = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $semestres = Semestre::all();
        $trimestres = Trimestre::all();
        
        return view('components.periodes-scolaires.create', compact(
            'anneesScolaires',
            'semestres',
            'trimestres'
        ));
    }

    /**
     * Formulaire de création multiple
     */
    public function createMultiple(): View
    {
        $anneesScolaires = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $semestres = Semestre::all();
        $trimestres = Trimestre::all();
        
        $currentAnneeScolaire = AnneesScolaire::where('statut', 'en_cours')->first();
        
        return view('components.periodes-scolaires.periodes-form', compact(
            'anneesScolaires',
            'semestres',
            'trimestres',
            'currentAnneeScolaire'
        ));
    }

   /**
 * Formulaire d'édition (simple ou multiple)
 * Accepte un seul ID ou plusieurs IDs séparés par des virgules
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
        return redirect()->route('admin.periodes-scolaires.index')
            ->with('error', 'Aucune période sélectionnée pour la modification.');
    }
    
    $periodeIds = explode(',', $ids);
    
    if (empty($periodeIds)) {
        Log::warning('editMultiple: IDs invalides', ['ids' => $ids]);
        return redirect()->route('admin.periodes-scolaires.index')
            ->with('error', 'IDs de périodes invalides.');
    }
    
    Log::info('editMultiple: IDs reçus', ['periodeIds' => $periodeIds]);
    
    $periodes = PeriodesScolaire::whereIn('id', $periodeIds)
        ->with(['anneeScolaire', 'semestre', 'trimestre'])
        ->get();
    
    Log::info('editMultiple: Périodes trouvées', [
        'count' => $periodes->count(),
        'ids_trouves' => $periodes->pluck('id')->toArray()
    ]);
    
    if ($periodes->isEmpty()) {
        return redirect()->route('admin.periodes-scolaires.index')
            ->with('error', 'Aucune période trouvée pour les IDs fournis.');
    }
    
    // ✅ Vérifier les périodes archivées
    $archivees = $periodes->where('statut', PeriodesScolaire::STATUT_ARCHIVED);
    if ($archivees->isNotEmpty()) {
        $noms = $archivees->pluck('periode')->implode(', ');
        return redirect()->route('admin.periodes-scolaires.index')
            ->with('error', "Impossible de modifier les périodes archivées : {$noms}");
    }
    
    // ✅ Vérifier les périodes en cours
    $enCours = $periodes->where('statut', PeriodesScolaire::STATUT_EN_COURS);
    if ($enCours->isNotEmpty()) {
        $noms = $enCours->pluck('periode')->implode(', ');
        return redirect()->route('admin.periodes-scolaires.index')
            ->with('error', "Impossible de modifier les périodes en cours : {$noms}");
    }
    
    // ✅ Déterminer si c'est une édition simple ou multiple
    $isSingleEdit = count($periodeIds) === 1;
    
    // ✅ Si c'est une édition simple, on peut modifier plus de champs
    $disableAnneeScolaire = !$isSingleEdit && $periodes->pluck('annee_scolaire_id')->unique()->count() === 1;
    $disableSemestre = !$isSingleEdit && $periodes->pluck('semestre_id')->unique()->count() === 1;
    $disableTrimestre = !$isSingleEdit && $periodes->pluck('trimestre_id')->unique()->count() === 1;
    $disablePeriode = !$isSingleEdit && $periodes->pluck('periode')->unique()->count() === 1;
    
    $firstPeriode = $periodes->first();
    
    $anneesScolaires = AnneesScolaire::orderBy('date_debut', 'desc')->get();
    $semestres = Semestre::all();
    $trimestres = Trimestre::all();
    $statuts = PeriodesScolaire::STATUTS;
    
    $batchId = 'EDIT-PERIODES-' . strtoupper(Str::random(10)) . '-' . $periodeIds[0];
    
    return view('components.periodes-scolaires.periodes-form', [
        'periodes' => $periodes,
        'firstPeriode' => $firstPeriode,
        'isEditMode' => true,
        'isMassEdit' => !$isSingleEdit,  // true pour multiple, false pour simple
        'isSingleEdit' => $isSingleEdit,
        'disable_annee_scolaire' => $disableAnneeScolaire,
        'disable_semestre' => $disableSemestre,
        'disable_trimestre' => $disableTrimestre,
        'disable_periode' => $disablePeriode,
        'form_action' => route('admin.periodes-scolaires.update.multiple'),
        'form_method' => 'PUT',
        'batch_id' => $batchId,
        'anneesScolaires' => $anneesScolaires,
        'semestres' => $semestres,
        'trimestres' => $trimestres,
        'statuts' => $statuts,
    ]);
}

    /**
     * Création simple d'une période
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
            'trimestre_id' => 'required|exists:trimestres,id',
            'semestre_id' => 'required|exists:semestres,id',
            'periode' => 'required|in:' . implode(',', PeriodesScolaire::PERIODES),
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'date_limit_notes' => 'nullable|date',
            'date_limit_bulletin' => 'nullable|date',
            'statut' => 'required|in:' . implode(',', array_keys(PeriodesScolaire::STATUTS)),
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Vérifier l'unicité de la période pour l'année scolaire
            $exists = PeriodesScolaire::where('annee_scolaire_id', $request->annee_scolaire_id)
                ->where('periode', $request->periode)
                ->exists();

            if ($exists) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['periode' => 'Cette période existe déjà pour cette année scolaire.']);
            }

            $periode = PeriodesScolaire::create($request->all());

            DB::commit();

            return redirect()
                ->route('admin.periodes-scolaires.index')
                ->with('success', 'Période scolaire créée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création période', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Création multiple de périodes
     */
    public function storeMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'periodes' => 'required|array|min:1',
                'periodes.*.annee_scolaire_id' => 'required|exists:annees_scolaires,id',
                'periodes.*.trimestre_id' => 'required|exists:trimestres,id',
                'periodes.*.semestre_id' => 'required|exists:semestres,id',
                'periodes.*.periode' => 'required|in:' . implode(',', PeriodesScolaire::PERIODES),
                'periodes.*.date_debut' => 'nullable|date',
                'periodes.*.date_fin' => 'nullable|date|after_or_equal:periodes.*.date_debut',
                'periodes.*.date_limit_notes' => 'nullable|date',
                'periodes.*.date_limit_bulletin' => 'nullable|date',
                'periodes.*.statut' => 'required|in:' . implode(',', array_keys(PeriodesScolaire::STATUTS)),
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'PERIODES-BATCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            
            $periodes = [];
            $periodesData = $request->periodes;
            $errors = [];

            foreach ($periodesData as $index => $periodeData) {
                try {
                    // Vérifier l'unicité
                    $exists = PeriodesScolaire::where('annee_scolaire_id', $periodeData['annee_scolaire_id'])
                        ->where('periode', $periodeData['periode'])
                        ->exists();

                    if ($exists) {
                        $errors[] = "La période '{$periodeData['periode']}' existe déjà pour cette année scolaire.";
                        continue;
                    }

                    $periodeCreateData = [
                        'annee_scolaire_id' => $periodeData['annee_scolaire_id'],
                        'trimestre_id' => $periodeData['trimestre_id'],
                        'semestre_id' => $periodeData['semestre_id'],
                        'periode' => $periodeData['periode'],
                        'date_debut' => $periodeData['date_debut'] ?? null,
                        'date_fin' => $periodeData['date_fin'] ?? null,
                        'date_limit_notes' => $periodeData['date_limit_notes'] ?? null,
                        'date_limit_bulletin' => $periodeData['date_limit_bulletin'] ?? null,
                        'statut' => $periodeData['statut'],
                    ];

                    $periode = PeriodesScolaire::create($periodeCreateData);
                    $periodes[] = $periode;

                    Log::info('Période créée', [
                        'periode_id' => $periode->id,
                        'periode' => $periode->periode,
                        'batch_id' => $batchId
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour la période à l'index $index ({$periodeData['periode']}): " . $e->getMessage();
                    Log::error('Erreur création période', [
                        'index' => $index,
                        'periode' => $periodeData['periode'] ?? 'Inconnue',
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if (count($periodes) === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune période n\'a pu être créée',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $successCount = count($periodes);
            $message = "$successCount période(s) créée(s) avec succès!";

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.trimestres.index'),
                'data' => [
                    'batch_id' => $batchId,
                    'count' => $successCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique création multiple périodes', [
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
     * Générer automatiquement les périodes pour une année scolaire
     */
    public function genererPeriodes(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
            'trimestre_semestre_1' => 'required|exists:trimestres,id',
            'trimestre_semestre_2' => 'required|exists:trimestres,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $anneeScolaire = AnneesScolaire::findOrFail($request->annee_scolaire_id);
            
            // Récupérer les semestres
            $semestre1 = Semestre::where('nom', '1er Semestre')->first();
            $semestre2 = Semestre::where('nom', '2ème Semestre')->first();
            
            if (!$semestre1 || !$semestre2) {
                return redirect()->back()
                    ->with('error', 'Les semestres ne sont pas configurés.');
            }

            $periodesACreer = [
                // Semestre 1
                ['periode' => 'P1', 'semestre_id' => $semestre1->id, 'trimestre_id' => $request->trimestre_semestre_1],
                ['periode' => 'P2', 'semestre_id' => $semestre1->id, 'trimestre_id' => $request->trimestre_semestre_1],
                ['periode' => 'EXAM-T1', 'semestre_id' => $semestre1->id, 'trimestre_id' => $request->trimestre_semestre_1],
                
                // Semestre 2
                ['periode' => 'P3', 'semestre_id' => $semestre2->id, 'trimestre_id' => $request->trimestre_semestre_2],
                ['periode' => 'P4', 'semestre_id' => $semestre2->id, 'trimestre_id' => $request->trimestre_semestre_2],
                ['periode' => 'EXAM-T2', 'semestre_id' => $semestre2->id, 'trimestre_id' => $request->trimestre_semestre_2],
                ['periode' => 'P5', 'semestre_id' => $semestre2->id, 'trimestre_id' => $request->trimestre_semestre_2],
                ['periode' => 'P6', 'semestre_id' => $semestre2->id, 'trimestre_id' => $request->trimestre_semestre_2],
                ['periode' => 'EXAM-T3', 'semestre_id' => $semestre2->id, 'trimestre_id' => $request->trimestre_semestre_2],
            ];

            $count = 0;
            $errors = [];

            foreach ($periodesACreer as $periodeData) {
                $exists = PeriodesScolaire::where('annee_scolaire_id', $anneeScolaire->id)
                    ->where('periode', $periodeData['periode'])
                    ->exists();

                if (!$exists) {
                    PeriodesScolaire::create([
                        'annee_scolaire_id' => $anneeScolaire->id,
                        'trimestre_id' => $periodeData['trimestre_id'],
                        'semestre_id' => $periodeData['semestre_id'],
                        'periode' => $periodeData['periode'],
                        'statut' => PeriodesScolaire::STATUT_PLANIFIE,
                    ]);
                    $count++;
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.periodes-scolaires.index')
                ->with('success', "$count période(s) générée(s) avec succès pour l'année scolaire {$anneeScolaire->annee}!");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur génération périodes', [
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors de la génération: ' . $e->getMessage());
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
        $periode = PeriodesScolaire::findOrFail($id);
        
        if ($periode->statut === PeriodesScolaire::STATUT_ARCHIVED) {
            return redirect()->route('admin.periodes-scolaires.index')
                ->with('error', 'Impossible de modifier une période archivée.');
        }
        
        $anneesScolaires = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $semestres = Semestre::all();
        $trimestres = Trimestre::all();
        
        return view('components.periodes-scolaires.edit', compact(
            'periode',
            'anneesScolaires',
            'semestres',
            'trimestres'
        ));
    }

    /**
     * Mise à jour simple
     */
    public function update(Request $request, $id)
    {
        $periode = PeriodesScolaire::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'date_limit_notes' => 'nullable|date',
            'date_limit_bulletin' => 'nullable|date',
            'statut' => 'required|in:' . implode(',', array_keys(PeriodesScolaire::STATUTS)),
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $ancienStatut = $periode->statut;
            $periode->update($request->only(['date_debut', 'date_fin', 'date_limit_notes', 'date_limit_bulletin', 'statut']));

            // 🔔 NOTIFICATION : Si le statut change
            if ($ancienStatut !== $periode->statut) {
                $admins = Utilisateur::whereHas('role', function($q) {
                    $q->whereIn('code_role', ['admin', 'direction', 'secretaire']);
                })->get();

                if ($periode->statut === PeriodesScolaire::STATUT_EN_COURS) {
                    foreach ($admins as $admin) {
                        $admin->notify(new PeriodeActiveeNotification($periode));
                    }
                } elseif ($periode->statut === PeriodesScolaire::STATUT_CLOTURE) {
                    foreach ($admins as $admin) {
                        $admin->notify(new PeriodeClotureeNotification($periode));
                    }
                }
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Période mise à jour avec succès!',
                    'data' => $periode
                ]);
            }

            return redirect()
                ->route('admin.trimestres.index')
                ->with('success', 'Période mise à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour période', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Mise à jour multiple
     */
    public function updateMultiple(Request $request): JsonResponse
    {
        Log::info('Données reçues dans updateMultiple', [
            'all' => $request->all(),
            'periodes' => $request->input('periodes')
        ]);
        
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'periodes' => 'required|array|min:1',
                'periodes.*.id' => 'required|exists:periodes_scolaires,id',
                'periodes.*.date_debut' => 'nullable|date',
                'periodes.*.date_fin' => 'nullable|date|after_or_equal:periodes.*.date_debut',
                'periodes.*.date_limit_notes' => 'nullable|date',
                'periodes.*.date_limit_bulletin' => 'nullable|date',
                'periodes.*.statut' => 'sometimes|in:' . implode(',', array_keys(PeriodesScolaire::STATUTS)),
            ]);

            if ($validator->fails()) {
                DB::rollBack();
                Log::warning('Validation échouée', ['errors' => $validator->errors()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'PERIODES-UPDATE-' . strtoupper(Str::random(10));
            $periodesData = $request->periodes;
            $updatedCount = 0;
            $errors = [];

            Log::info('Tentative de mise à jour', ['count' => count($periodesData)]);

            foreach ($periodesData as $index => $periodeData) {
                try {
                    if (!isset($periodeData['id'])) {
                        $errors[] = "La période à l'index $index n'a pas d'ID fourni";
                        continue;
                    }
                    
                    $periode = PeriodesScolaire::find($periodeData['id']);
                    
                    if (!$periode) {
                        $errors[] = "Période ID {$periodeData['id']} non trouvée";
                        continue;
                    }
                    
                    if ($periode->statut === PeriodesScolaire::STATUT_ARCHIVED) {
                        $errors[] = "Impossible de modifier la période '{$periode->periode}' car elle est archivée";
                        continue;
                    }
                    
                    $ancienStatut = $periode->statut;
                    $updateData = [];

                    $allowedFields = [
                        'date_debut', 'date_fin', 'date_limit_notes', 'date_limit_bulletin', 'statut'
                    ];
                    
                    foreach ($allowedFields as $field) {
                        if (array_key_exists($field, $periodeData)) {
                            $updateData[$field] = $periodeData[$field];
                        }
                    }

                    Log::info('Mise à jour période', [
                        'id' => $periode->id,
                        'updateData' => $updateData
                    ]);

                    if (!empty($updateData)) {
                        $periode->update($updateData);
                        
                        // 🔔 NOTIFICATION : Si le statut change
                        if (isset($updateData['statut']) && $ancienStatut !== $updateData['statut']) {
                            $admins = Utilisateur::whereHas('role', function($q) {
                                $q->whereIn('code_role', ['admin', 'direction', 'secretaire']);
                            })->get();

                            if ($updateData['statut'] === PeriodesScolaire::STATUT_EN_COURS) {
                                foreach ($admins as $admin) {
                                    $admin->notify(new PeriodeActiveeNotification($periode));
                                }
                            } elseif ($updateData['statut'] === PeriodesScolaire::STATUT_CLOTURE) {
                                foreach ($admins as $admin) {
                                    $admin->notify(new PeriodeClotureeNotification($periode));
                                }
                            }
                        }
                    }
                    
                    $updatedCount++;

                    Log::info('Période mise à jour avec succès', [
                        'periode_id' => $periode->id,
                        'periode' => $periode->periode,
                        'batch_id' => $batchId
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour la période ID {$periodeData['id']}: " . $e->getMessage();
                    Log::error('Erreur mise à jour période', [
                        'periode_id' => $periodeData['id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($updatedCount === 0) {
                DB::rollBack();
                Log::warning('Aucune mise à jour effectuée', ['errors' => $errors]);
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune période n\'a pu être mise à jour',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $message = "$updatedCount période(s) mise(s) à jour avec succès!";
            if (count($errors) > 0) {
                $message .= " (" . count($errors) . " erreur(s))";
            }

            Log::info('Mise à jour multiple terminée', [
                'updated' => $updatedCount,
                'errors' => count($errors)
            ]);

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.periodes-scolaires.multiple.update.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'updated' => $updatedCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique mise à jour multiple périodes', [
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
    public function updateSpeed(PeriodesScolaire $periode, Request $request): JsonResponse
    {
        if ($periode->statut === PeriodesScolaire::STATUT_ARCHIVED) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Impossible de modifier une période archivée'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'statut' => 'sometimes|in:' . implode(',', array_keys(PeriodesScolaire::STATUTS)),
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $ancienStatut = $periode->statut;
            
            foreach ($request->all() as $key => $value) {
                $periode->update([
                    $key => $value
                ]);
            }

            // 🔔 NOTIFICATION : Si le statut change
            if ($request->has('statut') && $ancienStatut !== $request->statut) {
                $admins = Utilisateur::whereHas('role', function($q) {
                    $q->whereIn('code_role', ['admin', 'direction', 'secretaire']);
                })->get();

                if ($request->statut === PeriodesScolaire::STATUT_EN_COURS) {
                    foreach ($admins as $admin) {
                        $admin->notify(new PeriodeActiveeNotification($periode));
                    }
                } elseif ($request->statut === PeriodesScolaire::STATUT_CLOTURE) {
                    foreach ($admins as $admin) {
                        $admin->notify(new PeriodeClotureeNotification($periode));
                    }
                }
            }

            DB::commit();

            return response()->json([
                'isSuccess' => true,
                'data' => $request->all(),
                'message' => 'Mise à jour effectuée avec succès'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les détails d'une période pour le modal AJAX
     */
    public function show($id): JsonResponse
    {
        try {
            $periode = PeriodesScolaire::with(['anneeScolaire', 'semestre', 'trimestre'])
                ->findOrFail($id);
            
            $data = [
                'id' => $periode->id,
                'periode' => $periode->periode,
                'annee_scolaire' => $periode->anneeScolaire->annee ?? null,
                'annee_scolaire_id' => $periode->annee_scolaire_id,
                'semestre' => $periode->semestre->nom ?? null,
                'semestre_id' => $periode->semestre_id,
                'trimestre' => $periode->trimestre->nom ?? null,
                'trimestre_id' => $periode->trimestre_id,
                'date_debut' => $periode->date_debut?->format('d/m/Y'),
                'date_fin' => $periode->date_fin?->format('d/m/Y'),
                'date_limit_notes' => $periode->date_limit_notes?->format('d/m/Y'),
                'date_limit_bulletin' => $periode->date_limit_bulletin?->format('d/m/Y'),
                'statut' => $periode->statut,
                'statut_libelle' => $periode->statut_libelle,
                'statut_color' => $periode->statut_color,
                'statut_icon' => $periode->statut_icon,
                'est_enseignement' => $periode->est_periode_enseignement,
                'est_examen' => $periode->est_examen,
                'avancement' => $periode->avancement,
                'jours_restants' => $periode->jours_restants,
                'created_at' => $periode->created_at?->format('d/m/Y H:i'),
                'updated_at' => $periode->updated_at?->format('d/m/Y H:i'),
            ];
            
            return response()->json([
                'success' => true,
                'periode' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement détails période', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des détails: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Recherche de périodes pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $anneeScolaireId = $request->get('annee_scolaire_id');
        $semestreId = $request->get('semestre_id');
        $trimestreId = $request->get('trimestre_id');
        $statut = $request->get('statut');
        
        if (strlen($query) < 2 && !$anneeScolaireId && !$semestreId && !$trimestreId && !$statut) {
            return response()->json([]);
        }
        
        $periodes = PeriodesScolaire::with(['anneeScolaire', 'semestre', 'trimestre'])
            ->where(function($q) use ($query) {
                if (strlen($query) >= 2) {
                    $q->where('periode', 'like', "%{$query}%")
                      ->orWhereHas('anneeScolaire', function($sub) use ($query) {
                          $sub->where('annee', 'like', "%{$query}%");
                      })
                      ->orWhereHas('semestre', function($sub) use ($query) {
                          $sub->where('nom', 'like', "%{$query}%");
                      })
                      ->orWhereHas('trimestre', function($sub) use ($query) {
                          $sub->where('nom', 'like', "%{$query}%");
                      });
                }
            })
            ->when($anneeScolaireId, function($q) use ($anneeScolaireId) {
                return $q->where('annee_scolaire_id', $anneeScolaireId);
            })
            ->when($semestreId, function($q) use ($semestreId) {
                return $q->where('semestre_id', $semestreId);
            })
            ->when($trimestreId, function($q) use ($trimestreId) {
                return $q->where('trimestre_id', $trimestreId);
            })
            ->when($statut, function($q) use ($statut) {
                return $q->where('statut', $statut);
            })
            ->orderBy('date_debut')
            ->limit(20)
            ->get()
            ->map(function($periode) {
                // Calculer l'avancement si les dates sont disponibles
                $avancement = null;
                $joursRestants = null;
                
                if ($periode->date_debut && $periode->date_fin) {
                    $now = now();
                    $debut = \Carbon\Carbon::parse($periode->date_debut);
                    $fin = \Carbon\Carbon::parse($periode->date_fin);
                    
                    if ($now->lt($debut)) {
                        $avancement = 0;
                        $joursRestants = $now->diffInDays($debut);
                    } elseif ($now->gt($fin)) {
                        $avancement = 100;
                        $joursRestants = 0;
                    } else {
                        $totalJours = $debut->diffInDays($fin) ?: 1;
                        $joursPasses = $debut->diffInDays($now);
                        $avancement = round(($joursPasses / $totalJours) * 100);
                        $joursRestants = $now->diffInDays($fin);
                    }
                }
                
                return [
                    'id' => $periode->id,
                    'text' => $periode->periode . ' - ' . ($periode->anneeScolaire->annee ?? 'N/A') . ' (' . $periode->statut_libelle . ')',
                    'periode' => $periode->periode,
                    'annee_scolaire_id' => $periode->annee_scolaire_id,
                    'annee_scolaire' => $periode->anneeScolaire->annee ?? null,
                    'semestre_id' => $periode->semestre_id,
                    'semestre' => $periode->semestre ? [
                        'id' => $periode->semestre->id,
                        'nom' => $periode->semestre->nom,
                        'numero' => $periode->semestre->numero,
                        'libelle_court' => $periode->semestre->libelle_court,
                    ] : null,
                    'trimestre_id' => $periode->trimestre_id,
                    'trimestre' => $periode->trimestre ? [
                        'id' => $periode->trimestre->id,
                        'nom' => $periode->trimestre->nom,
                        'numero' => $periode->trimestre->numero,
                    ] : null,
                    'date_debut' => $periode->date_debut?->format('Y-m-d'),
                    'date_debut_formatee' => $periode->date_debut?->format('d/m/Y'),
                    'date_fin' => $periode->date_fin?->format('Y-m-d'),
                    'date_fin_formatee' => $periode->date_fin?->format('d/m/Y'),
                    'date_limit_notes' => $periode->date_limit_notes?->format('Y-m-d'),
                    'date_limit_notes_formatee' => $periode->date_limit_notes?->format('d/m/Y'),
                    'date_limit_bulletin' => $periode->date_limit_bulletin?->format('Y-m-d'),
                    'date_limit_bulletin_formatee' => $periode->date_limit_bulletin?->format('d/m/Y'),
                    'statut' => $periode->statut,
                    'statut_libelle' => $periode->statut_libelle,
                    'statut_color' => $periode->statut_color,
                    'statut_icon' => $periode->statut_icon,
                    'est_enseignement' => $periode->est_periode_enseignement,
                    'est_examen' => $periode->est_examen,
                    'avancement' => $avancement,
                    'jours_restants' => $joursRestants,
                    'created_at' => $periode->created_at?->format('Y-m-d H:i:s'),
                    'created_at_formatee' => $periode->created_at?->format('d/m/Y H:i'),
                    'updated_at' => $periode->updated_at?->format('Y-m-d H:i:s'),
                    'updated_at_formatee' => $periode->updated_at?->format('d/m/Y H:i'),
                ];
            });
        
        return response()->json($periodes);
    }

    /**
     * Récupérer les détails d'une période pour le modal AJAX
     */
    public function getDetails($id): JsonResponse
    {
        try {
            $periode = PeriodesScolaire::with(['anneeScolaire', 'semestre', 'trimestre'])
                ->findOrFail($id);
            
            $data = [
                'id' => $periode->id,
                'periode' => $periode->periode,
                'annee_scolaire' => $periode->anneeScolaire->annee ?? null,
                'annee_scolaire_id' => $periode->annee_scolaire_id,
                'semestre' => $periode->semestre->nom ?? null,
                'semestre_id' => $periode->semestre_id,
                'trimestre' => $periode->trimestre->nom ?? null,
                'trimestre_id' => $periode->trimestre_id,
                'date_debut' => $periode->date_debut?->format('d/m/Y'),
                'date_fin' => $periode->date_fin?->format('d/m/Y'),
                'date_limit_notes' => $periode->date_limit_notes?->format('d/m/Y'),
                'date_limit_bulletin' => $periode->date_limit_bulletin?->format('d/m/Y'),
                'statut' => $periode->statut,
                'statut_libelle' => $periode->statut_libelle,
                'statut_color' => $periode->statut_color,
                'statut_icon' => $periode->statut_icon,
                'est_enseignement' => $periode->est_periode_enseignement,
                'est_examen' => $periode->est_examen,
                'avancement' => $periode->avancement,
                'jours_restants' => $periode->jours_restants,
                'created_at' => $periode->created_at?->format('d/m/Y H:i'),
                'updated_at' => $periode->updated_at?->format('d/m/Y H:i'),
            ];
            
            return response()->json([
                'success' => true,
                'periode' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement détails période', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des détails'
            ], 500);
        }
    }

    // ============================================
    // 4. MÉTHODES DE GESTION DES STATUTS
    // ============================================

    /**
     * Activer une période
     */
    public function activer(PeriodesScolaire $periode): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if (!$periode->canActivate()) {
                return redirect()->back()
                    ->with('error', 'Cette période ne peut pas être activée.');
            }
            
            $ancienStatut = $periode->statut;
            $periode->activate();
            
            // 🔔 NOTIFICATION : Envoyer aux admins
            $admins = Utilisateur::whereHas('role', function($q) {
                $q->whereIn('code_role', ['admin', 'direction', 'secretaire']);
            })->get();
            
            foreach ($admins as $admin) {
                $admin->notify(new PeriodeActiveeNotification($periode));
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.periodes-scolaires.index')
                ->with('success', "La période '{$periode->periode}' a été activée avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur activation période', [
                'periode_id' => $periode->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'activation: ' . $e->getMessage());
        }
    }

    /**
     * Clôturer une période
     */
    public function cloturer(PeriodesScolaire $periode): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if (!$periode->canCloturer()) {
                return redirect()->back()
                    ->with('error', 'Cette période ne peut pas être clôturée.');
            }
            
            $ancienStatut = $periode->statut;
            $periode->cloturer();
            
            // 🔔 NOTIFICATION : Envoyer aux admins
            $admins = Utilisateur::whereHas('role', function($q) {
                $q->whereIn('code_role', ['admin', 'direction', 'secretaire']);
            })->get();
            
            foreach ($admins as $admin) {
                $admin->notify(new PeriodeClotureeNotification($periode));
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.periodes-scolaires.index')
                ->with('success', "La période '{$periode->periode}' a été clôturée avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur clôture période', [
                'periode_id' => $periode->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la clôture: ' . $e->getMessage());
        }
    }

    /**
     * Archiver une période
     */
    public function archiver(PeriodesScolaire $periode): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if ($periode->statut === PeriodesScolaire::STATUT_EN_COURS) {
                return redirect()->back()
                    ->with('error', 'Impossible d\'archiver une période en cours.');
            }
            
            $periode->archiver();
            
            DB::commit();
            
            return redirect()
                ->route('admin.periodes-scolaires.index')
                ->with('success', "La période '{$periode->periode}' a été archivée avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur archivage période', [
                'periode_id' => $periode->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'archivage: ' . $e->getMessage());
        }
    }

    /**
     * Restaurer une période archivée
     */
    public function restaurer(PeriodesScolaire $periode): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if ($periode->statut !== PeriodesScolaire::STATUT_ARCHIVED) {
                return redirect()->back()
                    ->with('error', 'Seules les périodes archivées peuvent être restaurées.');
            }
            
            $periode->statut = PeriodesScolaire::STATUT_PLANIFIE;
            $periode->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.periodes-scolaires.index')
                ->with('success', "La période '{$periode->periode}' a été restaurée avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur restauration période', [
                'periode_id' => $periode->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la restauration: ' . $e->getMessage());
        }
    }

    // ============================================
    // 5. MÉTHODES DE SUPPRESSION
    // ============================================

    /**
     * Supprimer une période
     */
    public function delete(PeriodesScolaire $periode): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if ($periode->statut === PeriodesScolaire::STATUT_EN_COURS) {
                return redirect()->back()
                    ->with('error', 'Impossible de supprimer une période en cours.');
            }
            
            $periode->delete();
            
            DB::commit();
            
            return redirect()
                ->route('admin.periodes-scolaires.index')
                ->with('success', 'Période supprimée avec succès!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression période', [
                'periode_id' => $periode->id,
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
     * Afficher la liste des périodes archivées (historique)
     */
    public function historique(Request $request): View
    {
        $query = PeriodesScolaire::with(['anneeScolaire', 'semestre', 'trimestre'])
            ->where('statut', PeriodesScolaire::STATUT_ARCHIVED)
            ->orderBy('updated_at', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('periode', 'like', "%{$search}%")
                  ->orWhereHas('anneeScolaire', function($sub) use ($search) {
                      $sub->where('annee', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        $periodesArchivees = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total' => PeriodesScolaire::where('statut', PeriodesScolaire::STATUT_ARCHIVED)->count(),
            'par_mois' => PeriodesScolaire::where('statut', PeriodesScolaire::STATUT_ARCHIVED)
                ->select(DB::raw('DATE_FORMAT(updated_at, "%Y-%m") as mois'), DB::raw('count(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(6)
                ->pluck('total', 'mois'),
        ];
        
        $anneesScolaires = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        return view('components.periodes-scolaires.historique', compact(
            'periodesArchivees',
            'stats',
            'anneesScolaires'
        ));
    }

    // ============================================
    // 7. MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Obtenir les périodes pour une année scolaire
     */
    public function getForAnneeScolaire(Request $request): JsonResponse
    {
        $anneeScolaireId = $request->get('annee_scolaire_id');
        
        if (!$anneeScolaireId) {
            return response()->json([
                'success' => false,
                'message' => 'Année scolaire non spécifiée'
            ], 400);
        }
        
        $periodes = PeriodesScolaire::where('annee_scolaire_id', $anneeScolaireId)
            ->with(['semestre', 'trimestre'])
            ->orderBy('date_debut')
            ->get()
            ->map(function($periode) {
                return [
                    'id' => $periode->id,
                    'periode' => $periode->periode,
                    'semestre' => $periode->semestre->nom ?? null,
                    'trimestre' => $periode->trimestre->nom ?? null,
                    'date_debut' => $periode->date_debut?->format('d/m/Y'),
                    'date_fin' => $periode->date_fin?->format('d/m/Y'),
                    'statut' => $periode->statut,
                    'statut_libelle' => $periode->statut_libelle,
                ];
            });
        
        return response()->json([
            'success' => true,
            'periodes' => $periodes
        ]);
    }

    /**
     * Page de succès pour création multiple
     */
    public function multipleSuccess($batchId): RedirectResponse
    {
        return redirect()
            ->route('admin.periodes-scolaires.index')
            ->with('success', "Périodes créées avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    /**
     * Page de succès pour mise à jour multiple
     */
    public function multipleUpdateSuccess($batchId): RedirectResponse
    {
        return redirect()
            ->route('admin.periodes-scolaires.index')
            ->with('success', "Périodes mises à jour avec succès! (Lot: " . substr($batchId, -6) . ")");
    }
}