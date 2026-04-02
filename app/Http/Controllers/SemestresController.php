<?php

namespace App\Http\Controllers;

use App\Models\AnneesScolaire;
use App\Models\PeriodesScolaire;
use App\Models\Semestre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use App\Models\Trimestre;

class SemestresController extends Controller
{
    /**
     * Afficher la liste des semestres, trimestres et périodes
     */
    public function index(Request $request): View
    {
        // ============================================
        // 1. SEMESTRES
        // ============================================
        $semestresQuery = Semestre::with('periodesScolaires.anneeScolaire');
        
        if ($request->filled('search_semestre')) {
            $search = $request->search_semestre;
            $semestresQuery->where('nom', 'like', "%{$search}%");
        }
        
        if ($request->filled('annee_scolaire_id_semestre')) {
            $semestresQuery->whereHas('periodesScolaires', fn($q) => 
                $q->where('annee_scolaire_id', $request->annee_scolaire_id_semestre)
            );
        }
        
        if ($request->filled('semestre_numero')) {
            $request->semestre_numero == 1 ? $semestresQuery->premier() : $semestresQuery->deuxieme();
        }
        
        $sortBySemestres = $request->get('sort_by_semestres', 'id');
        $sortDirSemestres = $request->get('sort_dir_semestres', 'asc');
        $semestresQuery->orderBy($sortBySemestres, $sortDirSemestres);
        
        // ✅ Utiliser $semestresPaginated pour la pagination
        $semestresPaginated = $semestresQuery->paginate(15)->withQueryString();
        
        $statsSemestres = [
            'total' => Semestre::count(),
            'premier' => Semestre::premier()->count(),
            'deuxieme' => Semestre::deuxieme()->count(),
            'avec_periodes' => Semestre::has('periodesScolaires')->count(),
            'sans_periodes' => Semestre::doesntHave('periodesScolaires')->count(),
        ];
        
        // ============================================
        // 2. TRIMESTRES
        // ============================================
        $trimestresQuery = Trimestre::with('anneeScolaire');
        
        if ($request->filled('search_trimestre')) {
            $search = $request->search_trimestre;
            $trimestresQuery->where('nom', 'like', "%{$search}%");
        }
        
        if ($request->filled('annee_scolaire_id_trimestre')) {
            $trimestresQuery->where('annee_scolaire_id', $request->annee_scolaire_id_trimestre);
        }
        
        if ($request->filled('statut_trimestre')) {
            $trimestresQuery->where('statut', $request->statut_trimestre);
        }
        
        $sortByTrimestres = $request->get('sort_by_trimestres', 'id');
        $sortDirTrimestres = $request->get('sort_dir_trimestres', 'asc');
        $trimestresQuery->orderBy($sortByTrimestres, $sortDirTrimestres);
        
        // ✅ Utiliser $trimestresPaginated pour la pagination
        $trimestresPaginated = $trimestresQuery->paginate(15)->withQueryString();
        
        $statsTrimestres = [
            'total' => Trimestre::count(),
            'premier' => Trimestre::where('nom', '1er Trimestre')->count(),
            'deuxieme' => Trimestre::where('nom', '2ème Trimestre')->count(),
            'troisieme' => Trimestre::where('nom', '3ème Trimestre')->count(),
            'planifies' => Trimestre::where('statut', 'planifie')->count(),
            'en_cours' => Trimestre::where('statut', 'en_cours')->count(),
            'clotures' => Trimestre::where('statut', 'cloture')->count(),
        ];
        
        // ============================================
        // 3. PÉRIODES
        // ============================================
        $periodesQuery = PeriodesScolaire::with(['anneeScolaire', 'semestre', 'trimestre']);
        
        if ($request->filled('search_periode')) {
            $search = $request->search_periode;
            $periodesQuery->where('periode', 'like', "%{$search}%");
        }
        
        if ($request->filled('annee_scolaire_id_periode')) {
            $periodesQuery->whereHas('anneeScolaire', fn($q) => 
                $q->where('id', $request->annee_scolaire_id_periode)
            );
        }
        
        if ($request->filled('semestre_id_periode')) {
            $periodesQuery->where('semestre_id', $request->semestre_id_periode);
        }
        
        if ($request->filled('trimestre_id_periode')) {
            $periodesQuery->where('trimestre_id', $request->trimestre_id_periode);
        }
        
        if ($request->filled('statut_periode')) {
            $periodesQuery->where('statut', $request->statut_periode);
        }
        
        $sortByPeriodes = $request->get('sort_by_periodes', 'id');
        $sortDirPeriodes = $request->get('sort_dir_periodes', 'asc');
        $periodesQuery->orderBy($sortByPeriodes, $sortDirPeriodes);
        
        // ✅ Utiliser $periodesPaginated pour la pagination
        $periodesPaginated = $periodesQuery->paginate(15)->withQueryString();
        
        $statsPeriodes = [
            'total' => PeriodesScolaire::count(),
            'p1' => PeriodesScolaire::where('periode', 'P1')->count(),
            'p2' => PeriodesScolaire::where('periode', 'P2')->count(),
            'exam_t1' => PeriodesScolaire::where('periode', 'EXAM-T1')->count(),
            'p3' => PeriodesScolaire::where('periode', 'P3')->count(),
            'p4' => PeriodesScolaire::where('periode', 'P4')->count(),
            'exam_t2' => PeriodesScolaire::where('periode', 'EXAM-T2')->count(),
            'p5' => PeriodesScolaire::where('periode', 'P5')->count(),
            'p6' => PeriodesScolaire::where('periode', 'P6')->count(),
            'exam_t3' => PeriodesScolaire::where('periode', 'EXAM-T3')->count(),
            'planifies' => PeriodesScolaire::where('statut', 'planifie')->count(),
            'en_cours' => PeriodesScolaire::where('statut', 'en_cours')->count(),
            'clotures' => PeriodesScolaire::where('statut', 'cloture')->count(),
            'archives' => PeriodesScolaire::where('statut', 'archived')->count(),
        ];
        
        // ============================================
        // 4. DONNÉES POUR LES FILTRES
        // ============================================
        $anneesScolaires = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        $semestresListe = Semestre::all();
        $trimestresListe = Trimestre::all();
        
        // ============================================
        // 5. RETOUR DE LA VUE
        // ============================================
        return view('components.trimestres-semestres.index', compact(
            // Semestres
            'semestresPaginated',      // ✅ Variable paginée
            'statsSemestres',
            'sortBySemestres',
            'sortDirSemestres',
            
            // Trimestres
            'trimestresPaginated',     // ✅ Variable paginée
            'statsTrimestres',
            'sortByTrimestres',
            'sortDirTrimestres',
            
            // Périodes
            'periodesPaginated',       // ✅ Variable paginée
            'statsPeriodes',
            'sortByPeriodes',
            'sortDirPeriodes',
            
            // Données communes
            'anneesScolaires',
            'semestresListe',
            'trimestresListe'
        ));
    }

    /**
     * Recherche de semestres pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->get('q');
            $anneeScolaireId = $request->get('annee_scolaire_id');
            
            Log::info('Recherche semestres', [
                'query' => $query,
                'annee_scolaire_id' => $anneeScolaireId
            ]);
            
            if (strlen($query) < 2 && !$anneeScolaireId) {
                return response()->json([]);
            }
            
            $semestresQuery = Semestre::query();
            $semestresQuery->with(['periodesScolaires.anneeScolaire']);
            
            if (strlen($query) >= 2) {
                $semestresQuery->where('nom', 'like', "%{$query}%");
            }
            
            if ($anneeScolaireId) {
                $semestresQuery->whereHas('periodesScolaires', function($q) use ($anneeScolaireId) {
                    $q->where('annee_scolaire_id', $anneeScolaireId);
                });
            }
            
            $semestres = $semestresQuery
                ->orderBy('id')
                ->limit(20)
                ->get();
            
            $results = $semestres->map(function($semestre) {
                $periodes = $semestre->periodesScolaires ?? collect();
                $periodesCount = $periodes->count();
                $anneesList = $periodes
                    ->pluck('anneeScolaire.annee')
                    ->filter()
                    ->unique()
                    ->values()
                    ->toArray();
                
                return [
                    'id' => $semestre->id,
                    'nom' => $semestre->nom,
                    'numero' => $semestre->numero,
                    'libelle_court' => $semestre->libelle_court,
                    'couleur' => $semestre->couleur,
                    'icone' => $semestre->icone,
                    'est_premier' => $semestre->est_premier,
                    'est_deuxieme' => $semestre->est_deuxieme,
                    'periodes_count' => $periodesCount,
                    'annees_list' => $anneesList,
                ];
            });
            
            return response()->json($results);
            
        } catch (\Exception $e) {
            Log::error('Erreur dans search semestres', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Une erreur est survenue lors de la recherche',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Récupérer tous les semestres pour un select (API)
     */
    public function getAllForSelect(Request $request): JsonResponse
    {
        $anneeScolaireId = $request->get('annee_scolaire_id');
        
        $semestres = Semestre::query()
            ->when($anneeScolaireId, function($q) use ($anneeScolaireId) {
                return $q->whereHas('periodesScolaires', function($sub) use ($anneeScolaireId) {
                    $sub->where('annee_scolaire_id', $anneeScolaireId);
                });
            })
            ->orderBy('id')
            ->get()
            ->map(function($semestre) {
                return [
                    'id' => $semestre->id,
                    'text' => $semestre->nom . ' (' . $semestre->libelle_court . ')',
                    'nom' => $semestre->nom,
                    'numero' => $semestre->numero,
                    'libelle_court' => $semestre->libelle_court,
                ];
            });
        
        return response()->json($semestres);
    }
    
    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total' => Semestre::count(),
            'premier' => Semestre::premier()->count(),
            'deuxieme' => Semestre::deuxieme()->count(),
            'avec_periodes' => Semestre::has('periodesScolaires')->count(),
            'sans_periodes' => Semestre::doesntHave('periodesScolaires')->count(),
            'par_annee' => Semestre::with('periodesScolaires.anneeScolaire')
                ->get()
                ->flatMap(function($semestre) {
                    return $semestre->periodesScolaires->pluck('anneeScolaire.annee');
                })
                ->filter()
                ->countBy()
                ->toArray(),
        ];
        
        return response()->json($stats);
    }
    
    /**
     * Filtres rapides (API)
     */
    public function quickFilter(Request $request): JsonResponse
    {
        $query = Semestre::with(['periodesScolaires.anneeScolaire']);
        
        if ($request->filled('annee_scolaire_id')) {
            $query->whereHas('periodesScolaires', function($q) use ($request) {
                $q->where('annee_scolaire_id', $request->annee_scolaire_id);
            });
        }
        
        if ($request->filled('semestre_numero')) {
            if ($request->semestre_numero == 1) {
                $query->premier();
            } elseif ($request->semestre_numero == 2) {
                $query->deuxieme();
            }
        }
        
        $semestres = $query->limit(20)->get()->map(function($semestre) {
            return [
                'id' => $semestre->id,
                'nom' => $semestre->nom,
                'numero' => $semestre->numero,
                'libelle_court' => $semestre->libelle_court,
                'periodes_count' => $semestre->periodesScolaires->count(),
            ];
        });
        
        return response()->json([
            'total' => $query->count(),
            'semestres' => $semestres
        ]);
    }
    
    /**
     * Enregistrer un nouveau semestre
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|in:' . implode(',', Semestre::SEMESTRES),
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        if (Semestre::exists($request->nom)) {
            return redirect()->back()
                ->withInput()
                ->with('error_semestre', 'Ce semestre existe déjà dans le système.');
        }
        
        DB::beginTransaction();
        
        try {
            Semestre::create($request->all());
            DB::commit();
            
            return redirect()
                ->route('admin.semestres.index')
                ->with('success_semestre', 'Semestre créé avec succès!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création semestre', ['error' => $e->getMessage(), 'data' => $request->all()]);
            
            return redirect()->back()
                ->withInput()
                ->with('error_semestre', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }
    
    /**
     * Mettre à jour un semestre
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $semestre = Semestre::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'nom' => 'required|in:' . implode(',', Semestre::SEMESTRES),
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        if ($semestre->nom !== $request->nom && Semestre::exists($request->nom)) {
            return redirect()->back()
                ->withInput()
                ->with('error_semestre', 'Ce semestre existe déjà dans le système.');
        }
        
        DB::beginTransaction();
        
        try {
            $semestre->update($request->all());
            DB::commit();
            
            return redirect()
                ->route('admin.semestres.index')
                ->with('success_semestre', 'Semestre mis à jour avec succès!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour semestre', ['id' => $id, 'error' => $e->getMessage()]);
            
            return redirect()->back()
                ->withInput()
                ->with('error_semestre', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }
    
    /**
     * Afficher les détails d'un semestre
     */
    public function show($id): JsonResponse
    {
        try {
            $semestre = Semestre::with(['periodesScolaires.anneeScolaire'])->findOrFail($id);
            
            $stats = $semestre->periodesScolaires()
                ->select('annee_scolaire_id', DB::raw('count(*) as total'))
                ->groupBy('annee_scolaire_id')
                ->with('anneeScolaire')
                ->get()
                ->mapWithKeys(fn($item) => [$item->anneeScolaire->annee ?? 'Inconnue' => $item->total]);
            
            return response()->json([
                'success' => true,
                'semestre' => [
                    'id' => $semestre->id,
                    'nom' => $semestre->nom,
                    'numero' => $semestre->numero,
                    'libelle_court' => $semestre->libelle_court,
                    'couleur' => $semestre->couleur,
                    'icone' => $semestre->icone,
                    'est_premier' => $semestre->est_premier,
                    'est_deuxieme' => $semestre->est_deuxieme,
                    'suivant' => $semestre->suivant?->nom,
                    'precedent' => $semestre->precedent?->nom,
                    'periodes_list' => $semestre->periodes_list,
                    'total_periodes' => $semestre->total_periodes,
                    'periodes_par_annee' => $stats,
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement détails semestre', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Erreur de chargement'], 500);
        }
    }
    
    /**
     * Supprimer un semestre
     */
    public function delete($id): RedirectResponse
    {
        $semestre = Semestre::findOrFail($id);
        
        if ($semestre->periodesScolaires()->exists()) {
            return redirect()->back()
                ->with('error_semestre', 'Impossible de supprimer ce semestre car il est lié à des périodes scolaires.');
        }
        
        $hasInscriptions = $semestre->periodesScolaires()
            ->whereHas('bulletins')
            ->exists();
            
        if ($hasInscriptions) {
            return redirect()->back()
                ->with('error_semestre', 'Impossible de supprimer ce semestre car il est lié à des bulletins.');
        }
        
        DB::beginTransaction();
        
        try {
            $semestre->delete();
            DB::commit();
            
            return redirect()
                ->route('admin.semestres.index')
                ->with('success_semestre', 'Semestre supprimé avec succès!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression semestre', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error_semestre', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
}