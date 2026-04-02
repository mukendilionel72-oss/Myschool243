<?php

namespace App\Http\Controllers;

use App\Models\AnneesScolaire;
use App\Models\PeriodesScolaire;
use App\Models\Semestre;
use App\Models\Trimestre;
use App\Models\Utilisateur;
use App\Notifications\TrimestreActiveNotification;
use App\Notifications\TrimestreClotureNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class TrimestresController extends Controller
{
 /**
 * Afficher la vue parent avec les trois onglets (trimestres, semestres et periodes)
 */
public function index(Request $request): View
{
    // ============ DONNÉES POUR LES TRIMESTRES ============
    $trimestresQuery = Trimestre::with('anneeScolaire');
    
    // Filtres pour trimestres
    if ($request->filled('search_trimestre')) {
        $search = $request->search_trimestre;
        $trimestresQuery->where(function($q) use ($search) {
            $q->where('nom', 'like', "%{$search}%")
              ->orWhereHas('anneeScolaire', function($sub) use ($search) {
                  $sub->where('annee', 'like', "%{$search}%");
              });
        });
    }
    
    if ($request->filled('annee_scolaire_id_trimestre')) {
        $trimestresQuery->where('annee_scolaire_id', $request->annee_scolaire_id_trimestre);
    }
    
    if ($request->filled('statut_trimestre')) {
        $trimestresQuery->where('statut', $request->statut_trimestre);
    }
    
    // Tri pour trimestres
    $sortByTrimestres = $request->get('sort_by_trimestres', 'created_at');
    $sortDirTrimestres = $request->get('sort_dir_trimestres', 'desc');
    
    if ($sortByTrimestres === 'nom') {
        $trimestresQuery->orderByRaw("FIELD(nom, '1er Trimestre', '2ème Trimestre', '3ème Trimestre')", $sortDirTrimestres);
    } else {
        $trimestresQuery->orderBy($sortByTrimestres, $sortDirTrimestres);
    }
    
    // ============ DONNÉES POUR LES SEMESTRES ============
    $semestresQuery = Semestre::with('periodesScolaires.anneeScolaire');
    
    // Filtres pour semestres
    if ($request->filled('search_semestre')) {
        $search = $request->search_semestre;
        $semestresQuery->where('nom', 'like', "%{$search}%");
    }
    
    if ($request->filled('annee_scolaire_id_semestre')) {
        $semestresQuery->whereHas('periodesScolaires', function($q) use ($request) {
            $q->where('annee_scolaire_id', $request->annee_scolaire_id_semestre);
        });
    }
    
    if ($request->filled('semestre_numero')) {
        if ($request->semestre_numero == 1) {
            $semestresQuery->premier();
        } elseif ($request->semestre_numero == 2) {
            $semestresQuery->deuxieme();
        }
    }
    
    // Tri pour semestres
    $sortBySemestres = $request->get('sort_by_semestres', 'id');
    $sortDirSemestres = $request->get('sort_dir_semestres', 'asc');
    $semestresQuery->orderBy($sortBySemestres, $sortDirSemestres);
    
    // ============ DONNÉES POUR LES PÉRIODES ============
    $periodesQuery = PeriodesScolaire::with('anneeScolaire', 'trimestre');
    
    // Filtres pour périodes
    if ($request->filled('search_periode')) {
        $search = $request->search_periode;
        $periodesQuery->where(function($q) use ($search) {
            $q->where('periode', 'like', "%{$search}%")
              ->orWhereHas('anneeScolaire', function($sub) use ($search) {
                  $sub->where('annee', 'like', "%{$search}%");
              });
        });
    }
    
    if ($request->filled('annee_scolaire_id_periode')) {
        $periodesQuery->where('annee_scolaire_id', $request->annee_scolaire_id_periode);
    }
    
    if ($request->filled('trimestre_id')) {
        $periodesQuery->where('trimestre_id', $request->trimestre_id);
    }
    
    if ($request->filled('statut_periode')) {
        $periodesQuery->where('statut', $request->statut_periode);
    }
    
    // Tri pour périodes
    $sortByPeriodes = $request->get('sort_by_periodes', 'date_debut');
    $sortDirPeriodes = $request->get('sort_dir_periodes', 'asc');
    $periodesQuery->orderBy($sortByPeriodes, $sortDirPeriodes);
    
    // ============ STATISTIQUES ============
    $statsTrimestres = [
        'total' => Trimestre::count(),
        'planifies' => Trimestre::where('statut', Trimestre::STATUT_PLANIFIE)->count(),
        'en_cours' => Trimestre::where('statut', Trimestre::STATUT_EN_COURS)->count(),
        'clotures' => Trimestre::where('statut', Trimestre::STATUT_CLOTURE)->count(),
    ];
    
    $statsSemestres = [
        'total' => Semestre::count(),
        'premier' => Semestre::premier()->count(),
        'deuxieme' => Semestre::deuxieme()->count(),
        'avec_periodes' => Semestre::has('periodesScolaires')->count(),
        'sans_periodes' => Semestre::doesntHave('periodesScolaires')->count(),
    ];
    
    // ============ STATISTIQUES POUR LES PÉRIODES ============
    $statsPeriodes = [
        'total' => PeriodesScolaire::count(),
        'periodes_trimestre' => PeriodesScolaire::where('periode', 'LIKE', '%T%')->count(),
        'periodes_semestre' => PeriodesScolaire::where('periode', 'NOT LIKE', '%T%')->count(),
        'avec_semestre' => PeriodesScolaire::where('semestre_id', '>', 0)->count(),
        'sans_semestre' => PeriodesScolaire::where('semestre_id', '=', 0)->count(),
        'planifiees' => PeriodesScolaire::where('statut', 'planifie')->count(),
        'en_cours' => PeriodesScolaire::where('statut', 'en_cours')->count(),
        'cloturees' => PeriodesScolaire::where('statut', 'cloture')->count(),
        'archivees' => PeriodesScolaire::where('statut', 'archived')->count(),
    ];
    
    // ============ DONNÉES COMMUNES ============
    $anneesScolaires = AnneesScolaire::orderBy('date_debut', 'desc')->get();
    
    // === LISTES COMPLÈTES POUR LES FILTRES ET MODALS ===
    $trimestresListe = Trimestre::all(); // Pour le filtre des périodes
    $semestresListe = Semestre::all();   // Pour le filtre des périodes et modals
    
    // ============ PAGINATION ============
    // ✅ CORRECTION : Renommer les variables pour correspondre à la vue
    $trimestresPaginated = $trimestresQuery->paginate(15)->withQueryString();
    $semestresPaginated = $semestresQuery->paginate(15)->withQueryString();
    $periodesPaginated = $periodesQuery->paginate(15)->withQueryString();
    
    return view('components.trimestres-semestres.index', compact(
        'trimestresPaginated',     // ✅ Changé de $trimestres à $trimestresPaginated
        'semestresPaginated',
        'periodesPaginated',       // ✅ Changé de $periodes à $periodesPaginated
        'statsTrimestres',
        'statsSemestres',
        'statsPeriodes',
        'anneesScolaires',
        'trimestresListe',
        'semestresListe',
        'sortByTrimestres',
        'sortDirTrimestres',
        'sortBySemestres',
        'sortDirSemestres',
        'sortByPeriodes',
        'sortDirPeriodes'
    ));
}
    /**
     * Enregistrer un nouveau trimestre (avec vérification d'unicité)
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
            'nom' => 'required|in:' . implode(',', Trimestre::TRIMESTRES),
            'statut' => 'required|in:' . implode(',', array_keys(Trimestre::STATUTS)),
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // ✅ Vérification d'unicité
        if (Trimestre::exists($request->annee_scolaire_id, $request->nom)) {
            $annee = AnneesScolaire::find($request->annee_scolaire_id);
            return redirect()->back()
                ->withInput()
                ->with('error_trimestre', "Le trimestre '{$request->nom}' existe déjà pour l'année {$annee->annee}.");
        }

        DB::beginTransaction();

        try {
            $trimestre = Trimestre::create($request->all());
            DB::commit();

            // 🔔 NOTIFICATION : Si le trimestre est créé avec statut "en_cours"
            if ($trimestre->statut === Trimestre::STATUT_EN_COURS) {
                $admins = $this->getAdmins();
                foreach ($admins as $admin) {
                    $admin->notify(new TrimestreActiveNotification($trimestre));
                }
            }

            return redirect()
                ->route('admin.trimestres.index')
                ->with('success_trimestre', 'Trimestre créé avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création trimestre', ['error' => $e->getMessage(), 'data' => $request->all()]);

            return redirect()->back()
                ->withInput()
                ->with('error_trimestre', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Mettre à jour un trimestre (avec vérification d'unicité)
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $trimestre = Trimestre::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
            'nom' => 'required|in:' . implode(',', Trimestre::TRIMESTRES),
            'statut' => 'required|in:' . implode(',', array_keys(Trimestre::STATUTS)),
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // ✅ Vérification d'unicité (sauf si on ne change ni l'année ni le nom)
        if ($trimestre->annee_scolaire_id != $request->annee_scolaire_id || $trimestre->nom != $request->nom) {
            if (Trimestre::exists($request->annee_scolaire_id, $request->nom)) {
                $annee = AnneesScolaire::find($request->annee_scolaire_id);
                return redirect()->back()
                    ->withInput()
                    ->with('error_trimestre', "Le trimestre '{$request->nom}' existe déjà pour l'année {$annee->annee}.");
            }
        }

        DB::beginTransaction();

        try {
            $ancienStatut = $trimestre->statut;
            $trimestre->update($request->all());
            
            // 🔔 NOTIFICATION : Si le statut change
            if ($ancienStatut !== $trimestre->statut) {
                $admins = $this->getAdmins();
                
                if ($trimestre->statut === Trimestre::STATUT_EN_COURS) {
                    foreach ($admins as $admin) {
                        $admin->notify(new TrimestreActiveNotification($trimestre));
                    }
                } elseif ($trimestre->statut === Trimestre::STATUT_CLOTURE) {
                    foreach ($admins as $admin) {
                        $admin->notify(new TrimestreClotureNotification($trimestre));
                    }
                }
            }
            
            DB::commit();

            return redirect()
                ->route('admin.trimestres.index')
                ->with('success_trimestre', 'Trimestre mis à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour trimestre', ['id' => $id, 'error' => $e->getMessage()]);

            return redirect()->back()
                ->withInput()
                ->with('error_trimestre', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Recherche de trimestres pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->get('q');
            $anneeScolaireId = $request->get('annee_scolaire_id');
            
            // Log pour déboguer
            Log::info('Recherche trimestres', [
                'query' => $query,
                'annee_scolaire_id' => $anneeScolaireId
            ]);
            
            // Si la requête est trop courte et pas de filtre, retourner tableau vide
            if (strlen($query) < 2 && !$anneeScolaireId) {
                return response()->json([]);
            }
            
            $trimestresQuery = Trimestre::with(['anneeScolaire', 'periodesScolaires']);
            
            // Appliquer la recherche textuelle si présente
            if (strlen($query) >= 2) {
                $trimestresQuery->where(function($q) use ($query) {
                    $q->where('nom', 'like', "%{$query}%")
                      ->orWhereHas('anneeScolaire', function($sub) use ($query) {
                          $sub->where('annee', 'like', "%{$query}%");
                      });
                });
            }
            
            // Filtrer par année scolaire si spécifié
            if ($anneeScolaireId) {
                $trimestresQuery->where('annee_scolaire_id', $anneeScolaireId);
            }
            
            // Trier et limiter
            $trimestres = $trimestresQuery
                ->orderBy('annee_scolaire_id')
                ->orderByRaw("FIELD(nom, '1er Trimestre', '2ème Trimestre', '3ème Trimestre')")
                ->limit(20)
                ->get();
            
            // Formater les résultats
            $results = $trimestres->map(function($trimestre) {
                $stats = $trimestre->getUtilisationStats();
                
                return [
                    'id' => $trimestre->id,
                    'nom' => $trimestre->nom,
                    'numero' => $trimestre->numero,
                    'annee_scolaire' => $trimestre->anneeScolaire?->annee,
                    'annee_scolaire_id' => $trimestre->annee_scolaire_id,
                    'statut' => $trimestre->statut,
                    'statut_libelle' => $trimestre->statut_libelle,
                    'statut_color' => $trimestre->statut_color,
                    'statut_icon' => $trimestre->statut_icon,
                    'total_periodes' => $stats['total_periodes'],
                    'periodes_enseignement' => $stats['periodes_enseignement'],
                    'periodes_examen' => $stats['periodes_examen'],
                    'created_at' => $trimestre->created_at?->format('d/m/Y'),
                ];
            });
            
            return response()->json($results);
            
        } catch (\Exception $e) {
            Log::error('Erreur dans search trimestres', [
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
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        try {
            $stats = [
                'total' => Trimestre::count(),
                'planifies' => Trimestre::where('statut', Trimestre::STATUT_PLANIFIE)->count(),
                'en_cours' => Trimestre::where('statut', Trimestre::STATUT_EN_COURS)->count(),
                'clotures' => Trimestre::where('statut', Trimestre::STATUT_CLOTURE)->count(),
                'par_annee' => Trimestre::with('anneeScolaire')
                    ->select('annee_scolaire_id', DB::raw('count(*) as total'))
                    ->groupBy('annee_scolaire_id')
                    ->get()
                    ->mapWithKeys(function($item) {
                        $annee = $item->anneeScolaire?->annee ?? 'Inconnue';
                        return [$annee => $item->total];
                    }),
            ];
            
            return response()->json($stats);
            
        } catch (\Exception $e) {
            Log::error('Erreur dans stats trimestres', [
                'message' => $e->getMessage()
            ]);
            
            return response()->json(['error' => 'Erreur lors du calcul des statistiques'], 500);
        }
    }

    /**
     * Filtres rapides (API)
     */
    public function quickFilter(Request $request): JsonResponse
    {
        try {
            $query = Trimestre::with(['anneeScolaire']);
            
            if ($request->filled('annee_scolaire_id')) {
                $query->where('annee_scolaire_id', $request->annee_scolaire_id);
            }
            
            if ($request->filled('statut')) {
                $query->where('statut', $request->statut);
            }
            
            $total = $query->count();
            
            $trimestres = $query->limit(20)->get()->map(function($trimestre) {
                return [
                    'id' => $trimestre->id,
                    'nom' => $trimestre->nom,
                    'numero' => $trimestre->numero,
                    'annee_scolaire' => $trimestre->anneeScolaire?->annee,
                    'statut' => $trimestre->statut,
                    'statut_libelle' => $trimestre->statut_libelle,
                ];
            });
            
            return response()->json([
                'total' => $total,
                'trimestres' => $trimestres
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur dans quickFilter trimestres', [
                'message' => $e->getMessage()
            ]);
            
            return response()->json(['error' => 'Erreur lors du filtrage'], 500);
        }
    }

    /**
     * Générer les trimestres pour une année scolaire (sans doublons)
     */
    public function generer(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $annee = AnneesScolaire::find($request->annee_scolaire_id);
            $created = Trimestre::genererPourAnneeScolaire($request->annee_scolaire_id);
            
            DB::commit();

            $message = count($created) . " trimestre(s) créé(s) avec succès";
            $message .= " pour l'année {$annee->annee}.";

            return redirect()
                ->route('admin.trimestres.index')
                ->with('success_trimestre', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur génération trimestres', ['error' => $e->getMessage()]);

            return redirect()->back()
                ->with('error_trimestre', 'Erreur lors de la génération: ' . $e->getMessage());
        }
    }

    /**
     * Afficher les détails d'un trimestre
     */
    public function show($id): JsonResponse
    {
        try {
            $trimestre = Trimestre::with(['anneeScolaire', 'periodesScolaires'])->findOrFail($id);
            $stats = $trimestre->getUtilisationStats();
            
            return response()->json([
                'success' => true,
                'trimestre' => [
                    'id' => $trimestre->id,
                    'nom' => $trimestre->nom,
                    'numero' => $trimestre->numero,
                    'annee_scolaire' => $trimestre->anneeScolaire?->annee,
                    'statut' => $trimestre->statut,
                    'statut_libelle' => $trimestre->statut_libelle,
                    'statut_color' => $trimestre->statut_color,
                    'statut_icon' => $trimestre->statut_icon,
                    'suivant' => $trimestre->suivant?->nom,
                    'precedent' => $trimestre->precedent?->nom,
                    'total_periodes' => $stats['total_periodes'],
                    'periodes_enseignement' => $stats['periodes_enseignement'],
                    'periodes_examen' => $stats['periodes_examen'],
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement détails trimestre', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Erreur de chargement'], 500);
        }
    }

    /**
     * Supprimer un trimestre
     */
    public function delete($id): RedirectResponse
    {
        $trimestre = Trimestre::findOrFail($id);

        if ($trimestre->periodesScolaires()->exists()) {
            return redirect()->back()->with('error_trimestre', 'Impossible de supprimer ce trimestre car il est lié à des périodes.');
        }

        DB::beginTransaction();

        try {
            $trimestre->delete();
            DB::commit();

            return redirect()
                ->route('admin.trimestres.index')
                ->with('success_trimestre', 'Trimestre supprimé avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression trimestre', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error_trimestre', 'Erreur lors de la suppression');
        }
    }

    /**
     * Clôturer un trimestre
     */
    public function cloturer(Trimestre $trimestre): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            // Vérifier si le trimestre peut être clôturé
            if ($trimestre->statut === Trimestre::STATUT_CLOTURE) {
                return redirect()->back()
                    ->with('error_trimestre', 'Ce trimestre est déjà clôturé.');
            }
            
            // Vérifier que toutes les périodes sont clôturées
            $periodesNonCloturees = $trimestre->periodesScolaires()
                ->where('statut', '!=', PeriodesScolaire::STATUT_CLOTURE)
                ->count();
                
            if ($periodesNonCloturees > 0) {
                return redirect()->back()
                    ->with('error_trimestre', "Impossible de clôturer ce trimestre car $periodesNonCloturees période(s) ne sont pas encore clôturées.");
            }
            
            $ancienStatut = $trimestre->statut;
            $trimestre->update(['statut' => Trimestre::STATUT_CLOTURE]);
            
            // 🔔 NOTIFICATION : Envoyer aux admins
            $admins = $this->getAdmins();
            foreach ($admins as $admin) {
                $admin->notify(new TrimestreClotureNotification($trimestre));
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.trimestres.index')
                ->with('success_trimestre', "Le trimestre '{$trimestre->nom}' a été clôturé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur clôture trimestre', [
                'trimestre_id' => $trimestre->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->with('error_trimestre', 'Erreur lors de la clôture: ' . $e->getMessage());
        }
    }

    /**
     * Activer un trimestre
     */
    public function activer(Trimestre $trimestre): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if ($trimestre->statut === Trimestre::STATUT_EN_COURS) {
                return redirect()->back()
                    ->with('error_trimestre', 'Ce trimestre est déjà actif.');
            }
            
            $trimestre->update(['statut' => Trimestre::STATUT_EN_COURS]);
            
            // 🔔 NOTIFICATION : Envoyer aux admins
            $admins = $this->getAdmins();
            foreach ($admins as $admin) {
                $admin->notify(new TrimestreActiveNotification($trimestre));
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.trimestres.index')
                ->with('success_trimestre', "Le trimestre '{$trimestre->nom}' a été activé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur activation trimestre', [
                'trimestre_id' => $trimestre->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->with('error_trimestre', 'Erreur lors de l\'activation: ' . $e->getMessage());
        }
    }

    /**
     * Récupérer les administrateurs pour les notifications
     */
    private function getAdmins()
    {
        return Utilisateur::whereHas('role', function($q) {
            $q->whereIn('code_role', ['admin', 'direction', 'secretaire']);
        })->get();
    }

    /**
     * Récupérer les prochaines périodes
     */
    public function prochainesPeriodes(): View
    {
        $prochaines = PeriodesScolaire::with(['anneeScolaire', 'trimestre', 'semestre'])
            ->where('statut', PeriodesScolaire::STATUT_PLANIFIE)
            ->whereDate('date_debut', '>=', now())
            ->orderBy('date_debut')
            ->limit(5)
            ->get();
        
        return view('components.periodes.prochaines-periodes', compact('prochaines'));
    }

    /**
     * Récupérer les périodes en cours
     */
    public function periodesEnCours(): View
    {
        $enCours = PeriodesScolaire::with(['anneeScolaire', 'trimestre', 'semestre'])
            ->where('statut', PeriodesScolaire::STATUT_EN_COURS)
            ->orderBy('date_debut')
            ->limit(5)
            ->get();
        
        return view('components.periodes.periodes-en-cours', compact('enCours'));
    }
}