<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Etablissement;
use App\Models\Utilisateur;
use App\Notifications\EvenementCreeNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EvenementsController extends Controller
{
    // ============================================
    // 1. MÉTHODES DE LISTE, RECHERCHE, FILTRES
    // ============================================
    
    /**
     * Afficher la liste des événements avec filtres, tri et pagination
     */
    public function index(Request $request): View
    {
        // ✅ ScopeByEtablissement s'en charge automatiquement
        $query = Evenement::with(['etablissement']);
        
        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('lieu', 'like', "%{$search}%")
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhere('sigle', 'like', "%{$search}%");
                  });
            });
        }
        
        // ============ FILTRES ============
        // ✅ SUPPRIMÉ : Filtre manuel sur etablissement_id
        // Le scope s'en charge automatiquement
        
        if ($request->filled('type_evenement')) {
            $query->where('type_evenement', $request->type_evenement);
        }
        
        if ($request->filled('concerne_qui')) {
            $query->where('concerne_qui', $request->concerne_qui);
        }
        
        if ($request->filled('est_obligatoire')) {
            $query->where('est_obligatoire', $request->est_obligatoire);
        }
        
        // Filtres de dates
        if ($request->filled('date_debut_min')) {
            $query->where('date_debut', '>=', $request->date_debut_min);
        }
        
        if ($request->filled('date_debut_max')) {
            $query->where('date_debut', '<=', $request->date_debut_max);
        }
        
        if ($request->filled('periode')) {
            switch ($request->periode) {
                case 'a_venir':
                    $query->where('date_debut', '>=', now());
                    break;
                case 'en_cours':
                    $query->where('date_debut', '<=', now())
                          ->where('date_fin', '>=', now());
                    break;
                case 'passes':
                    $query->where('date_fin', '<', now());
                    break;
                case 'aujourd_hui':
                    $query->whereDate('date_debut', '<=', now())
                          ->whereDate('date_fin', '>=', now());
                    break;
                case 'semaine':
                    $query->whereBetween('date_debut', [now(), now()->addDays(7)]);
                    break;
                case 'mois':
                    $query->whereBetween('date_debut', [now(), now()->addMonth()]);
                    break;
            }
        }
        
        // ============ TRI ============
        $sortBy = in_array($request->sort_by, ['titre', 'date_debut', 'date_fin', 'type_evenement', 'created_at']) 
            ? $request->sort_by 
            : 'date_debut';
        $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';
        
        $query->orderBy($sortBy, $sortDir);
        
        // ============ PAGINATION ============
        $evenements = $query->paginate(15)->withQueryString();
        
        // ============ STATISTIQUES POUR LES CARTES ============
        $stats = [
            'total' => Evenement::count(),
            'a_venir' => Evenement::where('date_debut', '>=', now())->count(),
            'en_cours' => Evenement::where('date_debut', '<=', now())
                                   ->where('date_fin', '>=', now())
                                   ->count(),
            'passes' => Evenement::where('date_fin', '<', now())->count(),
            'aujourd_hui' => Evenement::whereDate('date_debut', '<=', now())
                                      ->whereDate('date_fin', '>=', now())
                                      ->count(),
            'obligatoires' => Evenement::where('est_obligatoire', true)->count(),
            'par_type' => Evenement::select('type_evenement', DB::raw('count(*) as total'))
                ->groupBy('type_evenement')
                ->get()
                ->mapWithKeys(function($item) {
                    return [Evenement::TYPES_EVENEMENT[$item->type_evenement] => $item->total];
                }),
        ];
        
        // ============ DONNÉES POUR LES FILTRES ============
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $typesEvenement = Evenement::TYPES_EVENEMENT;
        $concernes = Evenement::CONCERNE_QUI;
        
        return view('components.evenements.index', compact(
            'evenements',
            'stats',
            'etablissements',
            'typesEvenement',
            'concernes',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Récupérer les destinataires selon le type "concerne_qui"
     */
    private function getDestinatairesPourEvenement($concerneQui, $etablissementId = null)
    {
        $destinataires = collect();

        switch ($concerneQui) {
            case 'tous':
                // Tous les utilisateurs de l'établissement
                $destinataires = Utilisateur::whereHas('personne', function($q) use ($etablissementId) {
                    $q->where('etablissement_id', $etablissementId);
                })->where('actif', true)->get();
                break;

            case 'eleves':
                // Tous les élèves (via leurs comptes)
                $destinataires = Utilisateur::whereHas('eleve', function($q) use ($etablissementId) {
                    $q->whereHas('personne', function($sub) use ($etablissementId) {
                        $sub->where('etablissement_id', $etablissementId);
                    });
                })->where('actif', true)->get();
                break;

            case 'enseignants':
                // Tous les enseignants
                $destinataires = Utilisateur::whereHas('enseignant', function($q) use ($etablissementId) {
                    $q->where('etablissement_id', $etablissementId);
                })->where('actif', true)->get();
                break;

            case 'parents':
                // Tous les parents
                $destinataires = Utilisateur::whereHas('parent', function($q) use ($etablissementId) {
                    $q->whereHas('personne', function($sub) use ($etablissementId) {
                        $sub->where('etablissement_id', $etablissementId);
                    });
                })->where('actif', true)->get();
                break;

            case 'administratifs':
                // Personnel administratif
                $destinataires = Utilisateur::whereHas('role', function($q) {
                    $q->whereIn('code_role', ['admin', 'direction', 'secretaire', 'comptable']);
                })->where('actif', true)->get();
                break;
        }

        return $destinataires->unique('id');
    }

    /**
     * Recherche d'événements pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $etablissementId = $request->get('etablissement_id');
        $typeEvenement = $request->get('type_evenement');
        
        if (strlen($query) < 2 && !$etablissementId && !$typeEvenement) {
            return response()->json([]);
        }
        
        // ✅ Scope s'en charge, mais on garde le filtre explicite pour l'autocomplétion
        $evenements = Evenement::with(['etablissement'])
            ->where(function($q) use ($query) {
                if (strlen($query) >= 2) {
                    $q->where('titre', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%")
                      ->orWhere('lieu', 'like', "%{$query}%")
                      ->orWhereHas('etablissement', function($sub) use ($query) {
                          $sub->where('nom', 'like', "%{$query}%");
                      });
                }
            })
            ->when($etablissementId, function($q) use ($etablissementId) {
                return $q->where('etablissement_id', $etablissementId);
            })
            ->when($typeEvenement, function($q) use ($typeEvenement) {
                return $q->where('type_evenement', $typeEvenement);
            })
            ->orderBy('date_debut')
            ->limit(20)
            ->get()
            ->map(function($evenement) {
                return [
                    'id' => $evenement->id,
                    'text' => $evenement->titre . ' (' . $evenement->date_debut_formatee . ')',
                    'titre' => $evenement->titre,
                    'type_evenement' => $evenement->type_evenement,
                    'type_libelle' => $evenement->type_libelle,
                    'type_color' => $evenement->type_color,
                    'type_icon' => $evenement->type_icon,
                    'date_debut' => $evenement->date_debut?->format('Y-m-d H:i:s'),
                    'date_debut_formatee' => $evenement->date_debut_formatee,
                    'date_fin' => $evenement->date_fin?->format('Y-m-d H:i:s'),
                    'date_fin_formatee' => $evenement->date_fin_formatee,
                    'lieu' => $evenement->lieu,
                    'est_obligatoire' => $evenement->est_obligatoire,
                    'concerne_qui' => $evenement->concerne_qui,
                    'concerne_libelle' => $evenement->concerne_libelle,
                    'etablissement' => $evenement->etablissement?->nom,
                    'est_en_cours' => $evenement->est_en_cours,
                    'est_a_venir' => $evenement->est_a_venir,
                    'est_passe' => $evenement->est_passe,
                    'avancement' => $evenement->avancement,
                    'jours_restants' => $evenement->jours_restants,
                ];
            });
        
        return response()->json($evenements);
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        // ✅ PLUS DE FILTRE MANUEL
        $stats = [
            'total' => Evenement::count(),
            'a_venir' => Evenement::where('date_debut', '>=', now())->count(),
            'en_cours' => Evenement::where('date_debut', '<=', now())
                                   ->where('date_fin', '>=', now())
                                   ->count(),
            'passes' => Evenement::where('date_fin', '<', now())->count(),
            'aujourd_hui' => Evenement::whereDate('date_debut', '<=', now())
                                      ->whereDate('date_fin', '>=', now())
                                      ->count(),
            'obligatoires' => Evenement::where('est_obligatoire', true)->count(),
            'par_type' => Evenement::select('type_evenement', DB::raw('count(*) as total'))
                ->groupBy('type_evenement')
                ->get()
                ->mapWithKeys(function($item) {
                    return [Evenement::TYPES_EVENEMENT[$item->type_evenement] => $item->total];
                }),
            'par_etablissement' => Evenement::with('etablissement')
                ->select('etablissement_id', DB::raw('count(*) as total'))
                ->groupBy('etablissement_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $nom = $item->etablissement?->nom ?? 'Inconnu';
                    return [$nom => $item->total];
                }),
        ];
        
        return response()->json($stats);
    }

    /**
     * Filtres rapides (API)
     */
    public function quickFilter(Request $request): JsonResponse
    {
        $query = Evenement::with(['etablissement']);
        
        // ✅ FILTRE ÉTABLISSEMENT UNIQUEMENT SI FOURNI (optionnel)
        if ($request->filled('etablissement_id')) {
            $query->where('etablissement_id', $request->etablissement_id);
        }
        
        if ($request->filled('type_evenement')) {
            $query->where('type_evenement', $request->type_evenement);
        }
        
        if ($request->filled('concerne_qui')) {
            $query->where('concerne_qui', $request->concerne_qui);
        }
        
        if ($request->filled('periode')) {
            switch ($request->periode) {
                case 'a_venir':
                    $query->where('date_debut', '>=', now());
                    break;
                case 'en_cours':
                    $query->where('date_debut', '<=', now())
                          ->where('date_fin', '>=', now());
                    break;
                case 'passes':
                    $query->where('date_fin', '<', now());
                    break;
            }
        }
        
        $total = $query->count();
        
        $evenements = $query->limit(20)->get()->map(function($evenement) {
            return [
                'id' => $evenement->id,
                'titre' => $evenement->titre,
                'type_evenement' => $evenement->type_evenement,
                'type_libelle' => $evenement->type_libelle,
                'date_debut_formatee' => $evenement->date_debut_formatee,
                'date_fin_formatee' => $evenement->date_fin_formatee,
                'lieu' => $evenement->lieu,
                'est_obligatoire' => $evenement->est_obligatoire,
                'concerne_libelle' => $evenement->concerne_libelle,
                'etablissement' => $evenement->etablissement?->nom,
            ];
        });
        
        return response()->json([
            'total' => $total,
            'evenements' => $evenements
        ]);
    }

    // ============================================
    // 2. MÉTHODES DE CRÉATION
    // ============================================

    /**
     * Formulaire de création simple
     */
    public function create(): View
    {
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $typesEvenement = Evenement::TYPES_EVENEMENT;
        $concernes = Evenement::CONCERNE_QUI;
        
        return view('components.evenements.create', compact(
            'etablissements',
            'typesEvenement',
            'concernes'
        ));
    }

    /**
     * Formulaire de création multiple
     */
    public function createMultiple(): View
    {
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $typesEvenement = Evenement::TYPES_EVENEMENT;
        $concernes = Evenement::CONCERNE_QUI;
        
        return view('components.evenements.evenements-form', compact(
            'etablissements',
            'typesEvenement',
            'concernes'
        ));
    }

    /**
     * Suppression multiple d'événements
     */
    public function massDelete(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $evenementIds = explode(',', $request->evenement_ids);
            
            if (empty($evenementIds)) {
                return redirect()->back()
                    ->with('error', 'Aucun événement sélectionné.');
            }
            
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $count = Evenement::whereIn('id', $evenementIds)->delete();
            
            DB::commit();
            
            return redirect()
                ->route('admin.evenements.index')
                ->with('success', "$count événement(s) supprimé(s) avec succès!");
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression multiple', [
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression multiple: ' . $e->getMessage());
        }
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
            return redirect()->route('admin.evenements.index')
                ->with('error', 'Aucun événement sélectionné pour la modification.');
        }
        
        $evenementIds = explode(',', $ids);
        
        if (empty($evenementIds)) {
            Log::warning('editMultiple: IDs invalides', ['ids' => $ids]);
            return redirect()->route('admin.evenements.index')
                ->with('error', 'IDs d\'événements invalides.');
        }
        
        Log::info('editMultiple: IDs reçus', ['evenementIds' => $evenementIds]);
        
        // ✅ PLUS DE FILTRE MANUEL
        $evenements = Evenement::whereIn('id', $evenementIds)
            ->with(['etablissement'])
            ->get();
        
        Log::info('editMultiple: Événements trouvés', [
            'count' => $evenements->count(),
            'ids_trouves' => $evenements->pluck('id')->toArray()
        ]);
        
        if ($evenements->count() !== count($evenementIds)) {
            $idsTrouves = $evenements->pluck('id')->toArray();
            $idsManquants = array_diff($evenementIds, $idsTrouves);
            
            Log::warning('editMultiple: Événements manquants', ['ids_manquants' => $idsManquants]);
            
            return redirect()->route('admin.evenements.index')
                ->with('error', 'Certains événements sélectionnés n\'existent pas (IDs: ' . implode(', ', $idsManquants) . ').');
        }
        
        $firstEvenement = $evenements->first();
        
        Log::info('editMultiple: Préparation du rendu', [
            'vue' => 'components.evenements.evenements-form',
            'nbre_evenements' => $evenements->count(),
            'premier_evenement' => $firstEvenement ? $firstEvenement->titre : null
        ]);
        
        try {
            $view = view('components.evenements.evenements-form', [
                'evenements' => $evenements,
                'firstEvenement' => $firstEvenement,
                'isEditMode' => true,
                'isMassEdit' => true,
                'disable_etablissement' => true,
                'form_action' => route('admin.evenements.update.multiple'),
                'form_method' => 'PUT',
                'batch_id' => 'EDIT-EVENEMENTS-' . strtoupper(Str::random(10)) . '-' . $evenementIds[0],
            ]);
            
            Log::info('editMultiple: Rendu effectué avec succès');
            return $view;
            
        } catch (\Exception $e) {
            Log::error('editMultiple: Erreur lors du rendu', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.evenements.index')
                ->with('error', 'Erreur lors du chargement du formulaire: ' . $e->getMessage());
        }
    }

    /**
     * Création simple d'un événement
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'etablissement_id' => 'required|exists:etablissements,id',
            'titre' => 'required|string|max:150',
            'type_evenement' => 'required|in:' . implode(',', array_keys(Evenement::TYPES_EVENEMENT)),
            'description' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'lieu' => 'nullable|string|max:255',
            'est_obligatoire' => 'nullable|boolean',
            'concerne_qui' => 'nullable|in:' . implode(',', array_keys(Evenement::CONCERNE_QUI)),
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $evenement = Evenement::create($request->all());

            // 🔔 NOTIFICATION : Aux personnes concernées
            $destinataires = $this->getDestinatairesPourEvenement(
                $evenement->concerne_qui,
                $evenement->etablissement_id
            );

            foreach ($destinataires as $destinataire) {
                $destinataire->notify(new EvenementCreeNotification($evenement));
            }

            DB::commit();

            return redirect()
                ->route('admin.evenements.index')
                ->with('success', 'Événement créé avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création événement', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Création multiple d'événements
     */
    public function storeMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'etablissement_id' => 'required|exists:etablissements,id',
                'evenements' => 'required|array|min:1',
                'evenements.*.titre' => 'required|string|max:150',
                'evenements.*.type_evenement' => 'required|in:' . implode(',', array_keys(Evenement::TYPES_EVENEMENT)),
                'evenements.*.description' => 'nullable|string',
                'evenements.*.date_debut' => 'required|date',
                'evenements.*.date_fin' => 'required|date|after_or_equal:evenements.*.date_debut',
                'evenements.*.lieu' => 'nullable|string|max:255',
                'evenements.*.est_obligatoire' => 'nullable|boolean',
                'evenements.*.concerne_qui' => 'nullable|in:' . implode(',', array_keys(Evenement::CONCERNE_QUI)),
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'EVENEMENTS-BATCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            
            $evenements = [];
            $evenementsData = $request->evenements;
            $errors = [];

            foreach ($evenementsData as $index => $evenementData) {
                try {
                    $evenementCreateData = [
                        'etablissement_id' => $request->etablissement_id,
                        'titre' => $evenementData['titre'],
                        'type_evenement' => $evenementData['type_evenement'],
                        'description' => $evenementData['description'] ?? null,
                        'date_debut' => $evenementData['date_debut'],
                        'date_fin' => $evenementData['date_fin'],
                        'lieu' => $evenementData['lieu'] ?? 'Au sein de l\'établissement',
                        'est_obligatoire' => $evenementData['est_obligatoire'] ?? true,
                        'concerne_qui' => $evenementData['concerne_qui'] ?? 'tous',
                    ];

                    $evenement = Evenement::create($evenementCreateData);
                    $evenements[] = $evenement;

                    // 🔔 NOTIFICATION : Pour chaque événement créé
                    $destinataires = $this->getDestinatairesPourEvenement(
                        $evenement->concerne_qui,
                        $evenement->etablissement_id
                    );

                    foreach ($destinataires as $destinataire) {
                        $destinataire->notify(new EvenementCreeNotification($evenement));
                    }

                    Log::info('Événement créé', [
                        'evenement_id' => $evenement->id,
                        'titre' => $evenement->titre,
                        'batch_id' => $batchId
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour l'événement à l'index $index ({$evenementData['titre']}): " . $e->getMessage();
                    Log::error('Erreur création événement', [
                        'index' => $index,
                        'titre' => $evenementData['titre'] ?? 'Inconnu',
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if (count($evenements) === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun événement n\'a pu être créé',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $successCount = count($evenements);
            $message = "$successCount événement(s) créé(s) avec succès!";

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.evenements.multiple.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'count' => $successCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique création multiple événements', [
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
     * Formulaire d'édition simple
     */
    public function edit($id): View|RedirectResponse
    {
        // ✅ PLUS DE FILTRE MANUEL
        $evenement = Evenement::findOrFail($id);
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $typesEvenement = Evenement::TYPES_EVENEMENT;
        $concernes = Evenement::CONCERNE_QUI;
        
        return view('components.evenements.edit', compact(
            'evenement',
            'etablissements',
            'typesEvenement',
            'concernes'
        ));
    }

    /**
     * Mise à jour simple
     */
    public function update(Request $request, $id)
    {
        // ✅ PLUS DE FILTRE MANUEL
        $evenement = Evenement::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'titre' => 'sometimes|required|string|max:150',
            'type_evenement' => 'sometimes|required|in:' . implode(',', array_keys(Evenement::TYPES_EVENEMENT)),
            'description' => 'nullable|string',
            'date_debut' => 'sometimes|required|date',
            'date_fin' => 'sometimes|required|date|after_or_equal:date_debut',
            'lieu' => 'nullable|string|max:255',
            'est_obligatoire' => 'nullable|boolean',
            'concerne_qui' => 'nullable|in:' . implode(',', array_keys(Evenement::CONCERNE_QUI)),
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
            $evenement->update($request->all());

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Événement mis à jour avec succès!',
                    'data' => $evenement
                ]);
            }

            return redirect()
                ->route('admin.evenements.index')
                ->with('success', 'Événement mis à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour événement', [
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
     * Mise à jour multiple des événements
     */
    public function updateMultiple(Request $request): JsonResponse
    {
        Log::info('Données reçues dans updateMultiple', [
            'all' => $request->all(),
            'evenements' => $request->input('evenements')
        ]);
        
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'etablissement_id' => 'sometimes|required|exists:etablissements,id',
                'evenements' => 'required|array|min:1',
                'evenements.*.id' => 'required|exists:evenements,id',
                'evenements.*.titre' => 'sometimes|required|string|max:150',
                'evenements.*.type_evenement' => 'sometimes|required|in:' . implode(',', array_keys(Evenement::TYPES_EVENEMENT)),
                'evenements.*.description' => 'nullable|string',
                'evenements.*.date_debut' => 'sometimes|required|date',
                'evenements.*.date_fin' => 'sometimes|required|date|after_or_equal:evenements.*.date_debut',
                'evenements.*.lieu' => 'nullable|string|max:255',
                'evenements.*.est_obligatoire' => 'nullable|boolean',
                'evenements.*.concerne_qui' => 'nullable|in:' . implode(',', array_keys(Evenement::CONCERNE_QUI)),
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

            $batchId = 'EVENEMENTS-UPDATE-' . strtoupper(Str::random(10));
            $evenementsData = $request->evenements;
            $updatedCount = 0;
            $errors = [];

            Log::info('Tentative de mise à jour', ['count' => count($evenementsData)]);

            foreach ($evenementsData as $index => $evenementData) {
                try {
                    if (!isset($evenementData['id'])) {
                        $errors[] = "L'événement à l'index $index n'a pas d'ID fourni";
                        continue;
                    }
                    
                    // ✅ PLUS DE FILTRE MANUEL
                    $evenement = Evenement::find($evenementData['id']);
                    
                    if (!$evenement) {
                        $errors[] = "Événement ID {$evenementData['id']} non trouvé";
                        continue;
                    }
                    
                    $updateData = [];

                    $allowedFields = [
                        'titre', 'type_evenement', 'description', 'date_debut', 
                        'date_fin', 'lieu', 'est_obligatoire', 'concerne_qui'
                    ];
                    
                    foreach ($allowedFields as $field) {
                        if (array_key_exists($field, $evenementData)) {
                            $updateData[$field] = $evenementData[$field];
                        }
                    }

                    if ($request->has('etablissement_id') && !empty($request->etablissement_id)) {
                        $updateData['etablissement_id'] = $request->etablissement_id;
                    }

                    Log::info('Mise à jour événement', [
                        'id' => $evenement->id,
                        'updateData' => $updateData
                    ]);

                    if (!empty($updateData)) {
                        $evenement->update($updateData);
                    }
                    
                    $updatedCount++;

                    Log::info('Événement mis à jour avec succès', [
                        'evenement_id' => $evenement->id,
                        'titre' => $evenement->titre,
                        'batch_id' => $batchId
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour l'événement ID {$evenementData['id']}: " . $e->getMessage();
                    Log::error('Erreur mise à jour événement', [
                        'evenement_id' => $evenementData['id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($updatedCount === 0) {
                DB::rollBack();
                Log::warning('Aucune mise à jour effectuée', ['errors' => $errors]);
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun événement n\'a pu être mis à jour',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $message = "$updatedCount événement(s) mis à jour avec succès!";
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
                'redirect_url' => route('admin.evenements.multiple.update.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'updated' => $updatedCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique mise à jour multiple événements', [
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
    public function updateSpeed(Evenement $evenement, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'sometimes|string|max:150',
            'type_evenement' => 'sometimes|in:' . implode(',', array_keys(Evenement::TYPES_EVENEMENT)),
            'date_debut' => 'sometimes|date',
            'date_fin' => 'sometimes|date|after_or_equal:date_debut',
            'est_obligatoire' => 'sometimes|boolean',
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
            foreach ($request->all() as $key => $value) {
                $evenement->update([
                    $key => $value
                ]);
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
     * Afficher les détails d'un événement
     */
    public function show($id): JsonResponse
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL
            $evenement = Evenement::with(['etablissement'])
                ->findOrFail($id);
            
            $data = [
                'id' => $evenement->id,
                'titre' => $evenement->titre,
                'type_evenement' => $evenement->type_evenement,
                'type_libelle' => $evenement->type_libelle,
                'type_color' => $evenement->type_color,
                'type_icon' => $evenement->type_icon,
                'description' => $evenement->description,
                'date_debut' => $evenement->date_debut?->format('Y-m-d H:i:s'),
                'date_debut_formatee' => $evenement->date_debut_formatee,
                'date_fin' => $evenement->date_fin?->format('Y-m-d H:i:s'),
                'date_fin_formatee' => $evenement->date_fin_formatee,
                'lieu' => $evenement->lieu,
                'est_obligatoire' => $evenement->est_obligatoire,
                'concerne_qui' => $evenement->concerne_qui,
                'concerne_libelle' => $evenement->concerne_libelle,
                'etablissement' => $evenement->etablissement?->nom,
                'etablissement_id' => $evenement->etablissement_id,
                'est_en_cours' => $evenement->est_en_cours,
                'est_a_venir' => $evenement->est_a_venir,
                'est_passe' => $evenement->est_passe,
                'duree_jours' => $evenement->duree_jours,
                'est_multi_jours' => $evenement->est_multi_jours,
                'avancement' => $evenement->avancement,
                'jours_restants' => $evenement->jours_restants,
                'created_at' => $evenement->created_at?->format('d/m/Y H:i'),
                'updated_at' => $evenement->updated_at?->format('d/m/Y H:i'),
            ];
            
            return response()->json([
                'success' => true,
                'evenement' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement détails événement', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des détails: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 4. MÉTHODES DE SUPPRESSION
    // ============================================

    /**
     * Supprimer un événement
     */
    public function delete(Evenement $evenement): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $evenement->delete();
            
            DB::commit();
            
            return redirect()
                ->route('admin.evenements.index')
                ->with('success', 'Événement supprimé avec succès!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression événement', [
                'evenement_id' => $evenement->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    // ============================================
    // 5. MÉTHODES D'HISTORIQUE
    // ============================================

    /**
     * Afficher la liste des événements archivés (soft delete)
     */
    public function historique(Request $request): View
    {
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $query = Evenement::with(['etablissement'])
            ->onlyTrashed()
            ->orderBy('deleted_at', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  });
            });
        }
        
        // ✅ FILTRE ÉTABLISSEMENT UNIQUEMENT SI FOURNI (optionnel)
        if ($request->filled('etablissement_id')) {
            $query->where('etablissement_id', $request->etablissement_id);
        }
        
        if ($request->filled('type_evenement')) {
            $query->where('type_evenement', $request->type_evenement);
        }
        
        $evenementsArchives = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total' => Evenement::onlyTrashed()->count(),
            'par_type' => Evenement::onlyTrashed()
                ->select('type_evenement', DB::raw('count(*) as total'))
                ->groupBy('type_evenement')
                ->get()
                ->mapWithKeys(function($item) {
                    return [Evenement::TYPES_EVENEMENT[$item->type_evenement] => $item->total];
                }),
            'par_mois' => Evenement::onlyTrashed()
                ->select(DB::raw('DATE_FORMAT(deleted_at, "%Y-%m") as mois'), DB::raw('count(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(6)
                ->pluck('total', 'mois'),
        ];
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $typesEvenement = Evenement::TYPES_EVENEMENT;
        
        return view('components.evenements.historique', compact(
            'evenementsArchives',
            'stats',
            'etablissements',
            'typesEvenement'
        ));
    }

    /**
     * Restaurer un événement archivé
     */
    public function restaurer($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            // ✅ PLUS DE FILTRE MANUEL
            $evenement = Evenement::onlyTrashed()->findOrFail($id);
            $evenement->restore();
            
            DB::commit();
            
            return redirect()
                ->route('admin.evenements.historique')
                ->with('success', "L'événement '{$evenement->titre}' a été restauré avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur restauration événement', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la restauration: ' . $e->getMessage());
        }
    }

    /**
     * Supprimer définitivement un événement archivé
     */
    public function forceDelete($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            // ✅ PLUS DE FILTRE MANUEL
            $evenement = Evenement::onlyTrashed()->findOrFail($id);
            $titre = $evenement->titre;
            $evenement->forceDelete();
            
            DB::commit();
            
            return redirect()
                ->route('admin.evenements.historique')
                ->with('success', "L'événement '{$titre}' a été supprimé définitivement.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression définitive événement', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression définitive: ' . $e->getMessage());
        }
    }

    // ============================================
    // 6. MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Obtenir les événements pour une période donnée
     */
    public function getForPeriode(Request $request): JsonResponse
    {
        $debut = $request->get('debut');
        $fin = $request->get('fin');
        $etablissementId = $request->get('etablissement_id');
        
        $query = Evenement::with(['etablissement']);
        
        if ($debut && $fin) {
            $query->where(function($q) use ($debut, $fin) {
                $q->whereBetween('date_debut', [$debut, $fin])
                  ->orWhereBetween('date_fin', [$debut, $fin])
                  ->orWhere(function($sub) use ($debut, $fin) {
                      $sub->where('date_debut', '<=', $debut)
                           ->where('date_fin', '>=', $fin);
                  });
            });
        }
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $evenements = $query->orderBy('date_debut')->get()->map(function($evenement) {
            return [
                'id' => $evenement->id,
                'titre' => $evenement->titre,
                'type' => $evenement->type_libelle,
                'type_color' => $evenement->type_color,
                'type_icon' => $evenement->type_icon,
                'debut' => $evenement->date_debut?->format('Y-m-d H:i:s'),
                'fin' => $evenement->date_fin?->format('Y-m-d H:i:s'),
                'lieu' => $evenement->lieu,
                'est_obligatoire' => $evenement->est_obligatoire,
                'concerne' => $evenement->concerne_libelle,
                'etablissement' => $evenement->etablissement?->nom,
                'description_courte' => $evenement->description ? substr($evenement->description, 0, 100) . '...' : null,
            ];
        });
        
        return response()->json([
            'success' => true,
            'evenements' => $evenements,
            'total' => $evenements->count()
        ]);
    }

    /**
     * Page de succès pour création multiple
     */
    public function multipleSuccess($batchId): RedirectResponse
    {
        return redirect()
            ->route('admin.evenements.index')
            ->with('success', "Événements créés avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    /**
     * Page de succès pour mise à jour multiple
     */
    public function multipleUpdateSuccess($batchId): RedirectResponse
    {
        return redirect()
            ->route('admin.evenements.index')
            ->with('success', "Événements mis à jour avec succès! (Lot: " . substr($batchId, -6) . ")");
    }
}