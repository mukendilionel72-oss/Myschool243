<?php

namespace App\Http\Controllers;

use App\Models\AnneesScolaire;
use App\Models\Etablissement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AnneesScolairesController extends Controller
{
    // ============================================
    // 1. MÉTHODES DE LISTE, RECHERCHE, FILTRES
    // ============================================
    
    /**
     * Afficher la liste des années scolaires avec filtres, tri et pagination
     */
    public function index(Request $request): View
    {
        // ✅ UNIQUEMENT LE SCOPE - PAS DE WHERE MANUEL
        $query = AnneesScolaire::with('etablissement');
        
        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('annee', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhere('sigle', 'like', "%{$search}%");
                  });
            });
        }
        
        // ============ FILTRES ============
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('date_debut_min')) {
            $query->where('date_debut', '>=', $request->date_debut_min);
        }
        
        if ($request->filled('date_debut_max')) {
            $query->where('date_debut', '<=', $request->date_debut_max);
        }
        
        if ($request->filled('date_fin_min')) {
            $query->where('date_fin', '>=', $request->date_fin_min);
        }
        
        if ($request->filled('date_fin_max')) {
            $query->where('date_fin', '<=', $request->date_fin_max);
        }
        
        if ($request->boolean('en_cours_uniquement')) {
            $query->where('statut', 'en_cours');
        }
        
        // ============ TRI ============
        $sortBy = $request->get('sort_by', 'date_debut');
        $sortDir = $request->get('sort_dir', 'desc');
        
        $sortableColumns = [
            'annee' => 'annee',
            'date_debut' => 'date_debut',
            'date_fin' => 'date_fin',
            'statut' => 'statut',
            'created_at' => 'created_at',
            'etablissement' => 'etablissement_id',
        ];
        
        if (array_key_exists($sortBy, $sortableColumns)) {
            if ($sortBy === 'etablissement') {
                // ✅ GARDÉ : jointure pour tri (ne filtre pas, juste ordonne)
                $query->join('etablissements', 'annees_scolaires.etablissement_id', '=', 'etablissements.id')
                      ->orderBy('etablissements.nom', $sortDir)
                      ->select('annees_scolaires.*');
            } else {
                $query->orderBy($sortableColumns[$sortBy], $sortDir);
            }
        } else {
            $query->orderBy('date_debut', 'desc');
        }
        
        $anneesScolaires = $query->paginate(15)->withQueryString();
        
        // ============ STATISTIQUES ============
        // ✅ GARDÉ : groupBy pour statistiques globales (scope appliqué)
        $stats = [
            'total' => AnneesScolaire::count(),
            'en_cours' => AnneesScolaire::where('statut', 'en_cours')->count(),
            'planifiees' => AnneesScolaire::where('statut', 'planifiee')->count(),
            'terminees' => AnneesScolaire::where('statut', 'terminee')->count(),
            'archivees' => AnneesScolaire::where('statut', 'archivee')->count(),
            'par_etablissement' => AnneesScolaire::with('etablissement')
                ->select('etablissement_id', DB::raw('count(*) as total'))
                ->groupBy('etablissement_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $nom = $item->etablissement->nom ?? 'Inconnu';
                    return [$nom => $item->total];
                }),
            'par_statut' => [
                'en_cours' => AnneesScolaire::where('statut', 'en_cours')->count(),
                'planifiee' => AnneesScolaire::where('statut', 'planifiee')->count(),
                'terminee' => AnneesScolaire::where('statut', 'terminee')->count(),
                'archivee' => AnneesScolaire::where('statut', 'archivee')->count(),
            ],
        ];
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $statuts = ['planifiee', 'en_cours', 'terminee', 'archivee'];
        
        return view('components.annees-scolaires.index', compact(
            'anneesScolaires',
            'stats',
            'etablissements',
            'statuts',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Recherche d'années scolaires pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $etablissementId = $request->get('etablissement_id');
        $statut = $request->get('statut');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // ✅ Scope appliqué automatiquement + filtres supplémentaires
        $annees = AnneesScolaire::with('etablissement')
            ->where(function($q) use ($query) {
                $q->where('annee', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhereHas('etablissement', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%");
                  });
            })
            ->when($statut, function($q) use ($statut) {
                return $q->where('statut', $statut);
            })
            ->orderBy('date_debut', 'desc')
            ->limit(20)
            ->get()
            ->map(function($annee) {
                return [
                    'id' => $annee->id,
                    'text' => $annee->annee . ' - ' . ($annee->description ?? 'Sans description'),
                    'annee' => $annee->annee,
                    'description' => $annee->description,
                    'statut' => $annee->statut,
                    'statut_label' => $this->getStatutLabel($annee->statut),
                    'statut_color' => $this->getStatutColor($annee->statut),
                    'etablissement' => $annee->etablissement->nom ?? '',
                    'etablissement_sigle' => $annee->etablissement->sigle ?? '',
                    'date_debut' => $annee->date_debut->format('d/m/Y'),
                    'date_fin' => $annee->date_fin->format('d/m/Y'),
                    'date_limite_inscription' => $annee->date_limite_inscription ? $annee->date_limite_inscription->format('d/m/Y') : null,
                    'date_limite_desistement' => $annee->date_limite_desistement ? $annee->date_limite_desistement->format('d/m/Y') : null,
                ];
            });
        
        return response()->json($annees);
    }

    /**
     * Filtres rapides
     */
    public function quickFilter(Request $request): JsonResponse
    {
        $query = AnneesScolaire::with('etablissement');
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('year_range')) {
            $search = $request->year_range;
            $query->where('annee', 'like', "%{$search}%");
        }
        
        $annees = $query->orderBy('date_debut', 'desc')
            ->limit(10)
            ->get()
            ->map(function($annee) {
                return [
                    'id' => $annee->id,
                    'annee' => $annee->annee,
                    'statut' => $annee->statut,
                    'statut_label' => $this->getStatutLabel($annee->statut),
                    'etablissement' => $annee->etablissement->nom ?? '',
                ];
            });
        
        return response()->json([
            'total' => $query->count(),
            'annees' => $annees
        ]);
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        // ✅ GARDÉ : groupBy pour statistiques globales (scope appliqué)
        $stats = [
            'total' => AnneesScolaire::count(),
            'en_cours' => AnneesScolaire::where('statut', 'en_cours')->count(),
            'planifiees' => AnneesScolaire::where('statut', 'planifiee')->count(),
            'terminees' => AnneesScolaire::where('statut', 'terminee')->count(),
            'archivees' => AnneesScolaire::where('statut', 'archivee')->count(),
            'par_etablissement' => AnneesScolaire::with('etablissement')
                ->select('etablissement_id', DB::raw('count(*) as total'))
                ->groupBy('etablissement_id')
                ->get()
                ->map(function($item) {
                    return [
                        'etablissement' => $item->etablissement->nom ?? 'Inconnu',
                        'total' => $item->total
                    ];
                }),
            'par_statut' => [
                ['statut' => 'en_cours', 'label' => 'En cours', 'count' => AnneesScolaire::where('statut', 'en_cours')->count()],
                ['statut' => 'planifiee', 'label' => 'Planifiée', 'count' => AnneesScolaire::where('statut', 'planifiee')->count()],
                ['statut' => 'terminee', 'label' => 'Terminée', 'count' => AnneesScolaire::where('statut', 'terminee')->count()],
                ['statut' => 'archivee', 'label' => 'Archivée', 'count' => AnneesScolaire::where('statut', 'archivee')->count()],
            ],
            'prochaine_annee' => AnneesScolaire::where('statut', 'planifiee')
                ->orderBy('date_debut', 'asc')
                ->first(['annee', 'date_debut']),
            'annee_en_cours' => AnneesScolaire::where('statut', 'en_cours')
                ->first(['annee', 'date_debut', 'date_fin']),
        ];
        
        return response()->json($stats);
    }

    /**
     * Récupérer l'année en cours pour l'utilisateur connecté
     * ⚠️ CRITIQUE : PLUS DE PARAMÈTRE etablissement_id
     */
    public function getCurrentYear(): JsonResponse
    {
        // ✅ UNIQUEMENT LE SCOPE - PAS DE WHERE MANUEL
        $currentYear = AnneesScolaire::where('statut', 'en_cours')->first();

        if (!$currentYear) {
            return response()->json(['error' => 'Aucune année en cours trouvée pour votre établissement'], 404);
        }

        return response()->json([
            'id' => $currentYear->id,
            'annee' => $currentYear->annee,
            'date_debut' => $currentYear->date_debut->format('Y-m-d'),
            'date_fin' => $currentYear->date_fin->format('Y-m-d'),
        ]);
    }

    /**
     * Récupérer l'année en cours pour un établissement spécifique (API PUBLIQUE)
     * ✅ GARDÉ : méthode séparée pour les appels publics sans authentification
     */
    public function getCurrentYearPublic(Request $request): JsonResponse
    {
        $etablissementId = $request->get('etablissement_id');
        
        if (!$etablissementId) {
            return response()->json(['error' => 'Établissement non spécifié'], 400);
        }

        // ✅ FILTRE EXPLICITE POUR API PUBLIQUE (pas de scope)
        $currentYear = AnneesScolaire::withoutGlobalScopes()
            ->where('etablissement_id', $etablissementId)
            ->where('statut', 'en_cours')
            ->first();

        if (!$currentYear) {
            return response()->json(['error' => 'Aucune année en cours trouvée'], 404);
        }

        return response()->json([
            'id' => $currentYear->id,
            'annee' => $currentYear->annee,
            'date_debut' => $currentYear->date_debut,
            'date_fin' => $currentYear->date_fin,
        ]);
    }

    // ============================================
    // 2. MÉTHODES DE CRÉATION
    // ============================================

    /**
     * Formulaire de création d'une année scolaire
     */
    public function create(): View
    {
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        
        $currentYear = date('Y');
        $nextYear = $currentYear + 1;
        $defaultAnnee = $currentYear . '-' . $nextYear;
        
        return view('components.annees-scolaires.create', compact(
            'etablissements',
            'defaultAnnee'
        ));
    }

    /**
     * Enregistrer une nouvelle année scolaire
     */
    public function store(Request $request): RedirectResponse
    {
        // ✅ GARDÉ : validation
        $validator = Validator::make($request->all(), [
            'annee' => 'required|string|max:9',
            'description' => 'nullable|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'date_limite_inscription' => 'nullable|date|before_or_equal:date_fin',
            'date_limite_desistement' => 'nullable|date|before_or_equal:date_fin',
            'statut' => 'required|in:planifiee,en_cours,terminee,archivee',
            'etablissement_id' => 'required|exists:etablissements,id',
        ], [
            'annee.required' => 'L\'année scolaire est obligatoire',
            'date_fin.after' => 'La date de fin doit être postérieure à la date de début',
            'date_limite_inscription.before_or_equal' => 'La date limite d\'inscription doit être avant ou égale à la date de fin',
            'statut.required' => 'Le statut est obligatoire',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ Vérification d'unicité avec le scope
        $exists = AnneesScolaire::where('annee', $request->annee)->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['annee' => 'Cette année scolaire existe déjà pour votre établissement']);
        }

        DB::beginTransaction();

        try {
            if ($request->statut === 'en_cours') {
                // ✅ Le scope s'applique - ne désactive que les années en cours de CET établissement
                AnneesScolaire::where('statut', 'en_cours')
                    ->update(['statut' => 'planifiee']);
            }

            $anneeScolaire = AnneesScolaire::create($request->all());

            DB::commit();

            return redirect()
                ->route('admin.annees-scolaires.index')
                ->with('success', 'Année scolaire créée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création année scolaire', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    // ============================================
    // 3. MÉTHODES D'AFFICHAGE
    // ============================================

    /**
     * Afficher les détails d'une année scolaire
     */
    public function show($id): View
    {
        $anneeScolaire = AnneesScolaire::with([
                'etablissement',
                'classes',
                'inscriptions',
                'frais_scolaires',
                'frais_scolaires.devise',
                'periodes_scolaires',
                'paiements',
                'matieres'
            ])
            ->withCount([
                'classes', 
                'inscriptions', 
                'frais_scolaires as frais_count',
                'periodes_scolaires as periodes_count',
                'paiements',
                'matieres'
            ])
            ->findOrFail($id);

        return view('components.annees-scolaires.show', compact('anneeScolaire'));
    }

    /**
     * Récupérer les détails d'une année scolaire pour le modal AJAX
     */
    public function details($id): JsonResponse
    {
        try {
            $anneeScolaire = AnneesScolaire::with([
                'etablissement',
                'classes',
                'inscriptions',
                'frais_scolaires',
                'periodes_scolaires',
                'paiements',
                'matieres'
            ])->findOrFail($id);
            
            $statutColors = [
                'en_cours' => ['class' => 'success', 'label' => 'En cours', 'icon' => 'play-circle'],
                'planifiee' => ['class' => 'info', 'label' => 'Planifiée', 'icon' => 'clock'],
                'terminee' => ['class' => 'secondary', 'label' => 'Terminée', 'icon' => 'check-circle'],
                'archivee' => ['class' => 'warning', 'label' => 'Archivée', 'icon' => 'archive'],
            ];
            $statut = $statutColors[$anneeScolaire->statut] ?? ['class' => 'secondary', 'label' => 'Inconnu', 'icon' => 'help-circle'];
            
            $data = [
                'id' => $anneeScolaire->id,
                'annee' => $anneeScolaire->annee,
                'description' => $anneeScolaire->description ?? 'Aucune description',
                'date_debut' => $anneeScolaire->date_debut->format('d/m/Y'),
                'date_fin' => $anneeScolaire->date_fin->format('d/m/Y'),
                'date_limite_inscription' => $anneeScolaire->date_limite_inscription ? $anneeScolaire->date_limite_inscription->format('d/m/Y') : 'Non définie',
                'date_limite_desistement' => $anneeScolaire->date_limite_desistement ? $anneeScolaire->date_limite_desistement->format('d/m/Y') : 'Non définie',
                'statut' => $anneeScolaire->statut,
                'statut_label' => $statut['label'],
                'statut_class' => $statut['class'],
                'statut_icon' => $statut['icon'],
                'etablissement' => $anneeScolaire->etablissement->nom ?? 'N/A',
                'etablissement_sigle' => $anneeScolaire->etablissement->sigle ?? '',
                'classes_count' => $anneeScolaire->classes->count(),
                'inscriptions_count' => $anneeScolaire->inscriptions->count(),
                'frais_count' => $anneeScolaire->frais_scolaires->count(),
                'periodes_count' => $anneeScolaire->periodes_scolaires->count(),
                'paiements_count' => $anneeScolaire->paiements->count(),
                'matieres_count' => $anneeScolaire->matieres->count(),
            ];
            
            return response()->json([
                'success' => true,
                'anneeScolaire' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement détails année scolaire', [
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
    // 4. MÉTHODES DE MODIFICATION
    // ============================================

    /**
     * Formulaire d'édition d'une année scolaire
     */
    public function edit($id): View
    {
        $anneeScolaire = AnneesScolaire::findOrFail($id);
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        
        return view('components.annees-scolaires.edit', compact(
            'anneeScolaire',
            'etablissements'
        ));
    }

    /**
     * Mettre à jour une année scolaire
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $anneeScolaire = AnneesScolaire::findOrFail($id);

        // ✅ GARDÉ : validation
        $validator = Validator::make($request->all(), [
            'annee' => 'required|string|max:9',
            'description' => 'nullable|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'date_limite_inscription' => 'nullable|date|before_or_equal:date_fin',
            'date_limite_desistement' => 'nullable|date|before_or_equal:date_fin',
            'statut' => 'required|in:planifiee,en_cours,terminee,archivee',
            'etablissement_id' => 'required|exists:etablissements,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ Vérification d'unicité avec le scope
        $exists = AnneesScolaire::where('annee', $request->annee)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['annee' => 'Cette année scolaire existe déjà pour votre établissement']);
        }

        DB::beginTransaction();

        try {
            if ($request->statut === 'en_cours' && $anneeScolaire->statut !== 'en_cours') {
                // ✅ Le scope s'applique - ne désactive que les années en cours de CET établissement
                AnneesScolaire::where('statut', 'en_cours')
                    ->where('id', '!=', $id)
                    ->update(['statut' => 'planifiee']);
            }

            $anneeScolaire->update($request->all());

            DB::commit();

            return redirect()
                ->route('admin.annees-scolaires.index')
                ->with('success', 'Année scolaire mise à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour année scolaire', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Mise à jour rapide (pour les champs individuels)
     */
    public function updateSpeed(AnneesScolaire $anneeScolaire, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'statut' => 'sometimes|in:planifiee,en_cours,terminee,archivee',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Données invalides'
            ], 422);
        }

        DB::beginTransaction();

        try {
            if ($request->has('statut') && $request->statut === 'en_cours') {
                // ✅ Le scope s'applique - ne désactive que les années en cours de CET établissement
                AnneesScolaire::where('statut', 'en_cours')
                    ->where('id', '!=', $anneeScolaire->id)
                    ->update(['statut' => 'planifiee']);
            }

            foreach ($request->all() as $key => $value) {
                $anneeScolaire->update([
                    $key => $value
                ]);
            }

            DB::commit();

            return response()->json([
                'isSuccess' => true,
                'data' => $request->all()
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
    // 5. MÉTHODES D'ACTIVATION/ARCHIVAGE
    // ============================================

    /**
     * Activer une année scolaire (mettre en cours)
     */
    public function activate($id): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $anneeScolaire = AnneesScolaire::findOrFail($id);
            
            // ✅ Le scope s'applique - vérifie seulement dans CET établissement
            $anneeEnCours = AnneesScolaire::where('statut', 'en_cours')
                ->where('id', '!=', $id)
                ->first();
                
            if ($anneeEnCours) {
                return redirect()->back()
                    ->with('error', "Une année scolaire est déjà en cours dans votre établissement: {$anneeEnCours->annee}");
            }
            
            // ✅ Le scope s'applique à ces mises à jour
            AnneesScolaire::where('date_fin', '<', $anneeScolaire->date_fin)
                ->where('id', '!=', $id)
                ->update(['statut' => 'terminee']);
            
            AnneesScolaire::where('date_fin', '>', $anneeScolaire->date_fin)
                ->where('id', '!=', $id)
                ->update(['statut' => 'planifiee']);

            $anneeScolaire->statut = 'en_cours';
            $anneeScolaire->save();

            DB::commit();

            return redirect()
                ->route('admin.annees-scolaires.index')
                ->with('success', "L'année scolaire '{$anneeScolaire->annee}' est maintenant l'année en cours de votre établissement !");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur activation année scolaire', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors de l\'activation: ' . $e->getMessage());
        }
    }

    /**
     * Archiver une année scolaire
     */
    public function archive($id): RedirectResponse
    {
        $anneeScolaire = AnneesScolaire::findOrFail($id);

        if ($anneeScolaire->statut === 'en_cours') {
            return redirect()->back()
                ->with('error', 'Impossible d\'archiver l\'année en cours. Veuillez d\'abord activer une autre année.');
        }

        $anneeScolaire->update(['statut' => 'archivee']);

        return redirect()
            ->route('admin.annees-scolaires.index')
            ->with('success', "L'année scolaire '{$anneeScolaire->annee}' a été archivée.");
    }

    /**
     * Archiver plusieurs années scolaires
     */
    public function massArchive(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'annee_ids' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'ID des années invalides');
        }

        $ids = explode(',', $request->annee_ids);
        
        // ✅ Le scope s'applique - vérifie seulement dans CET établissement
        $hasEnCours = AnneesScolaire::whereIn('id', $ids)
            ->where('statut', 'en_cours')
            ->exists();
        
        if ($hasEnCours) {
            return redirect()->back()
                ->with('error', 'Impossible d\'archiver l\'année en cours. Veuillez d\'abord activer une autre année.');
        }
        
        DB::beginTransaction();
        
        try {
            // ✅ Le scope s'applique - ne met à jour que les années de CET établissement
            $count = AnneesScolaire::whereIn('id', $ids)
                ->where('statut', '!=', 'en_cours')
                ->update(['statut' => 'archivee']);
            
            DB::commit();
            
            return redirect()->route('admin.annees-scolaires.index')
                ->with('success', "$count année(s) scolaire(s) archivée(s) avec succès!");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur archivage multiple', [
                'ids' => $ids,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'archivage multiple: ' . $e->getMessage());
        }
    }

    /**
     * Restaurer une année scolaire archivée
     */
    public function restore($id): RedirectResponse
    {
        $anneeScolaire = AnneesScolaire::findOrFail($id);

        if ($anneeScolaire->statut !== 'archivee') {
            return redirect()->back()
                ->with('error', 'Seules les années archivées peuvent être restaurées.');
        }

        $anneeScolaire->update(['statut' => 'planifiee']);

        return redirect()
            ->route('admin.annees-scolaires.index')
            ->with('success', "L'année scolaire '{$anneeScolaire->annee}' a été restaurée.");
    }

    // ============================================
    // 6. MÉTHODES DE SUPPRESSION
    // ============================================

    /**
     * Supprimer une année scolaire
     */
    public function delete($id): RedirectResponse
    {
        $anneeScolaire = AnneesScolaire::findOrFail($id);

        $hasClasses = $anneeScolaire->classes()->exists();
        $hasInscriptions = $anneeScolaire->inscriptions()->exists();
        $hasFrais = $anneeScolaire->frais_scolaires()->exists();
        $hasPeriodes = $anneeScolaire->periodes_scolaires()->exists();
        $hasPaiements = $anneeScolaire->paiements()->exists();
        $hasMatieres = $anneeScolaire->matieres()->exists();

        if ($hasClasses || $hasInscriptions || $hasFrais || $hasPeriodes || $hasPaiements || $hasMatieres) {
            $message = 'Impossible de supprimer cette année scolaire car elle est liée à:';
            if ($hasClasses) $message .= ' des classes,';
            if ($hasInscriptions) $message .= ' des inscriptions,';
            if ($hasFrais) $message .= ' des frais scolaires,';
            if ($hasPeriodes) $message .= ' des périodes,';
            if ($hasPaiements) $message .= ' des paiements,';
            if ($hasMatieres) $message .= ' des matières,';
            
            $message = rtrim($message, ',') . '.';

            return redirect()->back()
                ->with('error', $message);
        }

        DB::beginTransaction();

        try {
            $anneeScolaire->delete();

            DB::commit();

            return redirect()
                ->route('admin.annees-scolaires.index')
                ->with('success', 'Année scolaire supprimée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erreur suppression année scolaire', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    // ============================================
    // 7. MÉTHODES D'EXPORT
    // ============================================

    /**
     * Exporter les années scolaires en PDF
     */
    public function exportPdf(Request $request)
    {
        $type = $request->get('type', 'all');
        
        $query = AnneesScolaire::with('etablissement')->orderBy('date_debut', 'desc');
        
        if ($type === 'filtered' && $request->has('ids')) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }
        
        $annees = $query->get();
        
        $pdf = Pdf::loadView('pdf.annees-scolaires', [
            'annees' => $annees,
            'date' => now()->format('d/m/Y'),
            'type' => $type
        ]);
        
        return $pdf->download('annees-scolaires-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Exporter les années scolaires en CSV
     */
    public function exportCsv(Request $request)
    {
        $type = $request->get('type', 'all');
        $filename = 'annees-scolaires-' . date('Y-m-d') . '.csv';
        
        $query = AnneesScolaire::with('etablissement')->orderBy('date_debut', 'desc');
        
        if ($type === 'filtered' && $request->has('ids')) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }
        
        $annees = $query->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($annees) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, [
                'ID', 'Année', 'Description', 'Date début', 'Date fin',
                'Date limite inscription', 'Date limite désistement',
                'Statut', 'Établissement', 'Créé le'
            ]);
            
            foreach ($annees as $annee) {
                fputcsv($file, [
                    $annee->id,
                    $annee->annee,
                    $annee->description,
                    $annee->date_debut->format('d/m/Y'),
                    $annee->date_fin->format('d/m/Y'),
                    $annee->date_limite_inscription ? $annee->date_limite_inscription->format('d/m/Y') : '',
                    $annee->date_limite_desistement ? $annee->date_limite_desistement->format('d/m/Y') : '',
                    $this->getStatutLabel($annee->statut),
                    $annee->etablissement->nom ?? '',
                    $annee->created_at->format('d/m/Y')
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    // ============================================
    // 8. MÉTHODES D'HISTORIQUE
    // ============================================

    /**
     * Afficher l'historique des années scolaires archivées
     */
    public function historique(Request $request): View
    {
        $query = AnneesScolaire::with('etablissement')
            ->where('statut', 'archivee')
            ->orderBy('updated_at', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('annee', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($request->filled('date_debut_min')) {
            $query->where('date_debut', '>=', $request->date_debut_min);
        }
        
        if ($request->filled('date_debut_max')) {
            $query->where('date_debut', '<=', $request->date_debut_max);
        }
        
        $anneesArchivees = $query->paginate(15)->withQueryString();
        
        // ✅ GARDÉ : groupBy pour statistiques (scope appliqué)
        $stats = [
            'total' => AnneesScolaire::where('statut', 'archivee')->count(),
            'par_etablissement' => AnneesScolaire::where('statut', 'archivee')
                ->with('etablissement')
                ->select('etablissement_id', DB::raw('count(*) as total'))
                ->groupBy('etablissement_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $nom = $item->etablissement->nom ?? 'Inconnu';
                    return [$nom => $item->total];
                }),
            'par_mois' => AnneesScolaire::where('statut', 'archivee')
                ->select(DB::raw('DATE_FORMAT(updated_at, "%Y-%m") as mois'), DB::raw('count(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(6)
                ->pluck('total', 'mois'),
        ];
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        
        return view('components.annees-scolaires.historique', compact(
            'anneesArchivees',
            'stats',
            'etablissements'
        ));
    }

    /**
     * Recherche d'années archivées pour autocomplétion
     */
    public function searchArchive(Request $request): JsonResponse
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // ✅ Scope appliqué automatiquement
        $annees = AnneesScolaire::with('etablissement')
            ->where('statut', 'archivee')
            ->where(function($q) use ($query) {
                $q->where('annee', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhereHas('etablissement', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%");
                  });
            })
            ->orderBy('date_debut', 'desc')
            ->limit(20)
            ->get()
            ->map(function($annee) {
                return [
                    'id' => $annee->id,
                    'text' => $annee->annee . ' - ' . ($annee->description ?? 'Sans description'),
                    'annee' => $annee->annee,
                    'statut' => $annee->statut,
                    'statut_label' => $this->getStatutLabel($annee->statut),
                    'etablissement' => $annee->etablissement->nom ?? '',
                ];
            });
        
        return response()->json($annees);
    }

    // ============================================
    // 9. MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Générer les prochaines années scolaires
     */
    public function generateNextYears(Request $request): RedirectResponse
    {
        $nombreAnnees = $request->get('nombre_annees', 3);
        
        DB::beginTransaction();
        
        try {
            // ✅ Le scope s'applique - trouve la dernière année de CET établissement
            $derniereAnnee = AnneesScolaire::orderBy('date_fin', 'desc')->first();
            
            $dateDebut = $derniereAnnee ? $derniereAnnee->date_fin->copy()->addDay() : now()->startOfYear();
            $count = 0;
            
            for ($i = 0; $i < $nombreAnnees; $i++) {
                $anneeDebut = $dateDebut->year;
                $anneeFin = $anneeDebut + 1;
                $anneeFormat = $anneeDebut . '-' . $anneeFin;
                
                // ✅ Le scope s'applique - vérifie dans CET établissement
                $exists = AnneesScolaire::where('annee', $anneeFormat)->exists();
                
                if (!$exists) {
                    AnneesScolaire::create([
                        'annee' => $anneeFormat,
                        'description' => 'Année scolaire ' . $anneeFormat,
                        'date_debut' => $dateDebut->format('Y-m-d'),
                        'date_fin' => $dateDebut->copy()->addYear()->subDay()->format('Y-m-d'),
                        'statut' => 'planifiee',
                        // L'etablissement_id sera automatiquement fourni par le formulaire
                        'etablissement_id' => Auth::user()->personne->etablissement_id,
                    ]);
                    $count++;
                }
                
                $dateDebut = $dateDebut->addYear();
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.annees-scolaires.index')
                ->with('success', "$count année(s) scolaire(s) générée(s) avec succès pour votre établissement!");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur génération années', [
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la génération: ' . $e->getMessage());
        }
    }

    /**
     * Vérifier la cohérence des années scolaires (pour l'établissement connecté)
     */
    public function checkConsistency(): JsonResponse
    {
        $inconsistances = [];
        
        // ✅ Le scope s'applique - vérifie seulement dans CET établissement
        $anneesEnCours = AnneesScolaire::where('statut', 'en_cours')->get();
        
        if ($anneesEnCours->count() > 1) {
            $inconsistances[] = "Votre établissement a {$anneesEnCours->count()} années en cours";
        }
        
        $annees = AnneesScolaire::all();
        foreach ($annees as $annee) {
            // ✅ Le scope s'applique - vérifie seulement dans CET établissement
            $chevauchements = AnneesScolaire::where('id', '!=', $annee->id)
                ->where(function($q) use ($annee) {
                    $q->whereBetween('date_debut', [$annee->date_debut, $annee->date_fin])
                      ->orWhereBetween('date_fin', [$annee->date_debut, $annee->date_fin])
                      ->orWhere(function($sub) use ($annee) {
                          $sub->where('date_debut', '<=', $annee->date_debut)
                              ->where('date_fin', '>=', $annee->date_fin);
                      });
                })
                ->exists();
            
            if ($chevauchements) {
                $inconsistances[] = "L'année {$annee->annee} chevauche avec une autre année";
            }
        }
        
        return response()->json([
            'success' => true,
            'inconsistances' => $inconsistances,
            'count' => count($inconsistances)
        ]);
    }

    // ============================================
    // 10. MÉTHODES PRIVÉES
    // ============================================

    /**
     * Obtenir le libellé du statut
     */
    private function getStatutLabel(string $statut): string
    {
        return match($statut) {
            'en_cours' => 'En cours',
            'planifiee' => 'Planifiée',
            'terminee' => 'Terminée',
            'archivee' => 'Archivée',
            default => $statut,
        };
    }

    /**
     * Obtenir la couleur du statut
     */
    private function getStatutColor(string $statut): string
    {
        return match($statut) {
            'en_cours' => 'success',
            'planifiee' => 'info',
            'terminee' => 'secondary',
            'archivee' => 'warning',
            default => 'secondary',
        };
    }
}