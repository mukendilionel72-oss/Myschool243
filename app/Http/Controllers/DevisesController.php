<?php

namespace App\Http\Controllers;

use App\Models\Devise;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class DevisesController extends Controller
{
    // ============================================
    // MÉTHODE UTILITAIRE POUR RÉCUPÉRER L'ÉTABLISSEMENT
    // ============================================
    
    /**
     * Obtenir l'ID de l'établissement de l'utilisateur connecté
     */
    private function getEtablissementIdFromUser()
    {
        $user = Auth::user();
        
        if (!$user) {
            return null;
        }

        // Super admin voit tout (ou établissement sélectionné en session)
        if ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
            return session('etablissement_id');
        }
        
        // Via personne (admin, direction, etc.)
        if ($user->personne && $user->personne->etablissement_id) {
            return $user->personne->etablissement_id;
        }
        
        // Via enseignant
        if ($user->enseignant && $user->enseignant->etablissement_id) {
            return $user->enseignant->etablissement_id;
        }
        
        // Via élève
        if ($user->eleve && $user->eleve->inscription) {
            return $user->eleve->inscription->etablissement_id;
        }
        
        // Via parent
        if ($user->parent && $user->parent->inscription) {
            return $user->parent->inscription->etablissement_id;
        }
        
        return null;
    }

    // ============================================
    // 1. MÉTHODES DE LISTE, RECHERCHE, FILTRES
    // ============================================
    
    /**
     * Afficher la liste des devises avec filtres, tri et pagination
     */
    public function index(Request $request): View
    {
        // ✅ UNIQUEMENT LE SCOPE - PAS DE WHERE MANUEL
        $query = Devise::query();
        
        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('nom', 'like', "%{$search}%")
                  ->orWhere('symbole', 'like', "%{$search}%");
            });
        }
        
        // ============ FILTRES ============
        if ($request->filled('active')) {
            $query->where('active', $request->boolean('active'));
        }
        
        if ($request->filled('est_devise_base')) {
            $query->where('est_devise_base', $request->boolean('est_devise_base'));
        }
        
        if ($request->filled('taux_min')) {
            $query->where('taux_change', '>=', $request->taux_min);
        }
        
        if ($request->filled('taux_max')) {
            $query->where('taux_change', '<=', $request->taux_max);
        }
        
        // ============ TRI ============
        $sortBy = $request->get('sort_by', 'code');
        $sortDir = $request->get('sort_dir', 'asc');
        
        $sortableColumns = [
            'code' => 'code',
            'nom' => 'nom',
            'symbole' => 'symbole',
            'taux_change' => 'taux_change',
            'est_devise_base' => 'est_devise_base',
            'active' => 'active',
            'date_maj_taux' => 'date_maj_taux',
            'created_at' => 'created_at',
        ];
        
        if (array_key_exists($sortBy, $sortableColumns)) {
            $query->orderBy($sortableColumns[$sortBy], $sortDir);
        } else {
            $query->orderBy('code', 'asc');
        }
        
        $devises = $query->paginate(15)->withQueryString();
        
        // ============ STATISTIQUES ============
        // ✅ GARDÉ : statistiques globales (scope appliqué)
        $stats = [
            'total' => Devise::count(),
            'actives' => Devise::where('active', true)->count(),
            'inactives' => Devise::where('active', false)->count(),
            'devises_base' => Devise::where('est_devise_base', true)->count(),
            'moyenne_taux' => Devise::where('active', true)->avg('taux_change'),
            'taux_min' => Devise::where('active', true)->min('taux_change'),
            'taux_max' => Devise::where('active', true)->max('taux_change'),
            'taux_par_devise' => Devise::where('active', true)->pluck('taux_change', 'code')->toArray(),
            'derniere_maj' => Devise::max('date_maj_taux'),
            'par_statut' => [
                'actives' => Devise::where('active', true)->count(),
                'inactives' => Devise::where('active', false)->count(),
            ],
            'devise_principale' => Devise::where('est_devise_base', true)->first(['code', 'nom']),
        ];
        
        return view('components.devises.index', compact(
            'devises',
            'stats',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Recherche de devises pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $activeOnly = $request->boolean('active_only', true);
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // ✅ Scope appliqué automatiquement
        $devises = Devise::where(function($q) use ($query) {
                $q->where('code', 'like', "%{$query}%")
                  ->orWhere('nom', 'like', "%{$query}%")
                  ->orWhere('symbole', 'like', "%{$query}%");
            })
            ->when($activeOnly, function($q) {
                return $q->where('active', true);
            })
            ->orderBy('code', 'asc')
            ->limit(20)
            ->get()
            ->map(function($devise) {
                return [
                    'id' => $devise->id,
                    'text' => $devise->code . ' - ' . $devise->nom,
                    'code' => $devise->code,
                    'nom' => $devise->nom,
                    'symbole' => $devise->symbole,
                    'taux_change' => $devise->taux_change,
                    'taux_formate' => number_format($devise->taux_change, 4, ',', ' '),
                    'est_devise_base' => $devise->est_devise_base,
                    'est_devise_base_label' => $devise->est_devise_base ? 'Oui' : 'Non',
                    'active' => $devise->active,
                    'active_label' => $devise->active ? 'Active' : 'Inactive',
                    'active_color' => $devise->active ? 'success' : 'danger',
                    'date_maj' => $devise->date_maj_taux ? $devise->date_maj_taux->format('d/m/Y H:i') : null,
                ];
            });
        
        return response()->json($devises);
    }

    /**
     * Filtres rapides
     */
    public function quickFilter(Request $request): JsonResponse
    {
        $query = Devise::query();
        
        if ($request->filled('active')) {
            $query->where('active', $request->boolean('active'));
        }
        
        if ($request->filled('est_devise_base')) {
            $query->where('est_devise_base', $request->boolean('est_devise_base'));
        }
        
        $devises = $query->orderBy('code', 'asc')
            ->limit(10)
            ->get()
            ->map(function($devise) {
                return [
                    'id' => $devise->id,
                    'code' => $devise->code,
                    'nom' => $devise->nom,
                    'taux_change' => $devise->taux_change,
                    'taux_formate' => number_format($devise->taux_change, 4, ',', ' '),
                    'active' => $devise->active,
                    'active_label' => $devise->active ? 'Active' : 'Inactive',
                    'est_devise_base' => $devise->est_devise_base,
                ];
            });
        
        return response()->json([
            'total' => $query->count(),
            'devises' => $devises
        ]);
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        // ✅ GARDÉ : statistiques globales (scope appliqué)
        $stats = [
            'total' => Devise::count(),
            'actives' => Devise::where('active', true)->count(),
            'inactives' => Devise::where('active', false)->count(),
            'devises_base' => Devise::where('est_devise_base', true)->count(),
            'par_statut' => [
                ['statut' => 'active', 'label' => 'Actives', 'count' => Devise::where('active', true)->count()],
                ['statut' => 'inactive', 'label' => 'Inactives', 'count' => Devise::where('active', false)->count()],
            ],
            'par_devise_base' => [
                ['type' => 'base', 'label' => 'Devises de base', 'count' => Devise::where('est_devise_base', true)->count()],
                ['type' => 'non_base', 'label' => 'Devises secondaires', 'count' => Devise::where('est_devise_base', false)->count()],
            ],
            'taux_moyen' => Devise::where('active', true)->avg('taux_change'),
            'taux_min' => Devise::where('active', true)->min('taux_change'),
            'taux_max' => Devise::where('active', true)->max('taux_change'),
            'taux_par_devise' => Devise::where('active', true)->pluck('taux_change', 'code')->toArray(),
            'devise_principale' => Devise::where('est_devise_base', true)->first(['code', 'nom']),
            'derniere_maj' => Devise::whereNotNull('date_maj_taux')
                ->orderBy('date_maj_taux', 'desc')
                ->first(['code', 'date_maj_taux']),
        ];
        
        return response()->json($stats);
    }

    /**
     * Récupérer la devise de base de l'établissement connecté
     */
    public function getBaseDevise(): JsonResponse
    {
        // ✅ UNIQUEMENT LE SCOPE - PAS DE WHERE MANUEL
        $baseDevise = Devise::where('est_devise_base', true)->first();

        if (!$baseDevise) {
            return response()->json(['error' => 'Aucune devise de base trouvée pour votre établissement'], 404);
        }

        return response()->json([
            'id' => $baseDevise->id,
            'code' => $baseDevise->code,
            'nom' => $baseDevise->nom,
            'symbole' => $baseDevise->symbole,
            'taux_change' => $baseDevise->taux_change,
            'taux_formate' => number_format($baseDevise->taux_change, 4, ',', ' '),
        ]);
    }

    /**
     * Récupérer les devises actives pour un établissement spécifique (API PUBLIQUE)
     * ✅ GARDÉ : méthode séparée pour les appels publics sans authentification
     */
    public function getActiveDevisesPublic(Request $request): JsonResponse
    {
        $etablissementId = $request->get('etablissement_id');
        
        if (!$etablissementId) {
            return response()->json(['error' => 'Établissement non spécifié'], 400);
        }

        // ✅ FILTRE EXPLICITE POUR API PUBLIQUE (pas de scope)
        $devises = Devise::withoutGlobalScopes()
            ->where('etablissement_id', $etablissementId)
            ->where('active', true)
            ->orderBy('est_devise_base', 'desc')
            ->orderBy('code', 'asc')
            ->get(['id', 'code', 'nom', 'symbole', 'taux_change', 'est_devise_base']);

        return response()->json($devises);
    }

    // ============================================
    // 2. MÉTHODES DE CRÉATION
    // ============================================

    /**
     * Formulaire de création d'une devise
     */
    public function create(): View
    {
        return view('components.devises.create');
    }

    /**
     * Enregistrer une nouvelle devise
     */
    public function store(Request $request): RedirectResponse
    {
        // ✅ Récupérer l'ID de l'établissement de l'utilisateur connecté
        $etablissementId = $this->getEtablissementIdFromUser();
        
        if (!$etablissementId) {
            return redirect()->back()
                ->with('error', 'Impossible de déterminer votre établissement')
                ->withInput();
        }

        // ✅ GARDÉ : validation
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:3',
            'nom' => 'required|string|max:50',
            'symbole' => 'nullable|string|max:5',
            'taux_change' => 'required|numeric|min:0.0001',
            'est_devise_base' => 'sometimes|boolean',
            'active' => 'sometimes|boolean',
        ], [
            'code.required' => 'Le code de la devise est obligatoire',
            'nom.required' => 'Le nom de la devise est obligatoire',
            'taux_change.required' => 'Le taux de change est obligatoire',
            'taux_change.min' => 'Le taux de change doit être supérieur à 0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ Vérification d'unicité avec l'établissement
        $exists = Devise::where('code', strtoupper($request->code))
            ->where('etablissement_id', $etablissementId)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['code' => 'Ce code de devise existe déjà pour votre établissement']);
        }

        DB::beginTransaction();

        try {
            // ✅ Si cette devise est marquée comme devise de base, retirer le statut aux autres du MÊME établissement
            if ($request->boolean('est_devise_base')) {
                Devise::where('est_devise_base', true)
                    ->where('etablissement_id', $etablissementId)
                    ->update(['est_devise_base' => false]);
            }

            $devise = Devise::create([
                'etablissement_id' => $etablissementId,
                'code' => strtoupper($request->code),
                'nom' => $request->nom,
                'symbole' => $request->symbole,
                'taux_change' => $request->taux_change,
                'est_devise_base' => $request->boolean('est_devise_base', false),
                'date_maj_taux' => now(),
                'active' => $request->boolean('active', true),
            ]);

            DB::commit();

            Log::info('Devise créée', [
                'devise_id' => $devise->id,
                'code' => $devise->code,
                'etablissement_id' => $etablissementId,
                'est_devise_base' => $devise->est_devise_base
            ]);

            return redirect()
                ->route('admin.devises.index')
                ->with('success', 'Devise créée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création devise', [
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
     * Afficher les détails d'une devise
     */
    public function show($id): View
    {
        $devise = Devise::withCount([
                'paiements',
                'frais_scolaires',
                'souscriptions',
                'factures',
                'paiements_souscriptions',
                'enseignants',
                'coupons',
                'etablissements_devise_base'
            ])
            ->findOrFail($id);

        // Statistiques supplémentaires
        $stats = [
            'total_paiements' => $devise->paiements()->sum('montant_paye'),
            'total_frais' => $devise->frais_scolaires()->sum('montant'),
            'total_souscriptions' => $devise->souscriptions()->sum('montant_souscrit'),
            'total_factures' => $devise->factures()->sum('montant_ttc'),
            'utilisations' => [
                'paiements' => $devise->paiements_count,
                'frais' => $devise->frais_scolaires_count,
                'souscriptions' => $devise->souscriptions_count,
                'factures' => $devise->factures_count,
                'enseignants' => $devise->enseignants_count,
                'coupons' => $devise->coupons_count,
                'etablissements' => $devise->etablissements_devise_base_count,
            ]
        ];

        return view('components.devises.show', compact('devise', 'stats'));
    }

    /**
     * Récupérer les détails d'une devise pour le modal AJAX
     */
    public function details($id): JsonResponse
    {
        try {
            $devise = Devise::with([
                'etablissement',
                'etablissements_devise_base'
            ])->findOrFail($id);
            
            $statutColors = [
                'active' => ['class' => 'success', 'label' => 'Active', 'icon' => 'check-circle'],
                'inactive' => ['class' => 'danger', 'label' => 'Inactive', 'icon' => 'x-circle'],
            ];
            $statut = $devise->active ? $statutColors['active'] : $statutColors['inactive'];
            
            $data = [
                'id' => $devise->id,
                'code' => $devise->code,
                'nom' => $devise->nom,
                'symbole' => $devise->symbole ?? 'N/A',
                'taux_change' => $devise->taux_change,
                'taux_change_formate' => number_format($devise->taux_change, 4, ',', ' '),
                'est_devise_base' => $devise->est_devise_base,
                'est_devise_base_label' => $devise->est_devise_base ? 'Oui' : 'Non',
                'date_maj_taux' => $devise->date_maj_taux ? $devise->date_maj_taux->format('d/m/Y H:i') : 'Jamais',
                'active' => $devise->active,
                'active_label' => $statut['label'],
                'active_class' => $statut['class'],
                'active_icon' => $statut['icon'],
                'etablissement' => $devise->etablissement->nom ?? 'Système',
                'etablissement_sigle' => $devise->etablissement->sigle ?? '',
                'created_at' => $devise->created_at->format('d/m/Y H:i'),
                'updated_at' => $devise->updated_at->format('d/m/Y H:i'),
                'utilisations' => [
                    'paiements' => $devise->paiements()->count(),
                    'frais_scolaires' => $devise->frais_scolaires()->count(),
                    'souscriptions' => $devise->souscriptions()->count(),
                    'factures' => $devise->factures()->count(),
                    'enseignants' => $devise->enseignants()->count(),
                    'etablissements' => $devise->etablissements_devise_base()->count(),
                ]
            ];
            
            return response()->json([
                'success' => true,
                'devise' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement détails devise', [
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
     * Formulaire d'édition d'une devise
     */
    public function edit($id): View
    {
        $devise = Devise::findOrFail($id);
        
        return view('components.devises.edit', compact('devise'));
    }

    /**
     * Mettre à jour une devise
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $devise = Devise::findOrFail($id);
        $etablissementId = $this->getEtablissementIdFromUser();

        // ✅ Vérification de sécurité
        if ($devise->etablissement_id != $etablissementId) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cette devise');
        }

        // ✅ GARDÉ : validation
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:3',
            'nom' => 'required|string|max:50',
            'symbole' => 'nullable|string|max:5',
            'taux_change' => 'required|numeric|min:0.0001',
            'est_devise_base' => 'sometimes|boolean',
            'active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ Vérification d'unicité avec l'établissement
        $exists = Devise::where('code', strtoupper($request->code))
            ->where('etablissement_id', $etablissementId)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['code' => 'Ce code de devise existe déjà pour votre établissement']);
        }

        DB::beginTransaction();

        try {
            // ✅ Si cette devise devient devise de base, retirer le statut aux autres du MÊME établissement
            if ($request->boolean('est_devise_base') && !$devise->est_devise_base) {
                Devise::where('est_devise_base', true)
                    ->where('etablissement_id', $etablissementId)
                    ->where('id', '!=', $id)
                    ->update(['est_devise_base' => false]);
            }

            $updateData = [
                'code' => strtoupper($request->code),
                'nom' => $request->nom,
                'symbole' => $request->symbole,
                'taux_change' => $request->taux_change,
                'est_devise_base' => $request->boolean('est_devise_base', false),
                'active' => $request->boolean('active', true),
            ];

            // ✅ Mettre à jour la date si le taux change
            if ($request->taux_change != $devise->taux_change) {
                $updateData['date_maj_taux'] = now();
            }

            $devise->update($updateData);

            DB::commit();

            Log::info('Devise mise à jour', [
                'devise_id' => $devise->id,
                'code' => $devise->code,
                'est_devise_base' => $devise->est_devise_base
            ]);

            return redirect()
                ->route('admin.devises.index')
                ->with('success', 'Devise mise à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour devise', [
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
    public function updateSpeed(Devise $devise, Request $request): JsonResponse
    {
        $etablissementId = $this->getEtablissementIdFromUser();

        // ✅ Vérification de sécurité
        if ($devise->etablissement_id != $etablissementId) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Vous n\'êtes pas autorisé à modifier cette devise'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'taux_change' => 'sometimes|numeric|min:0.0001',
            'active' => 'sometimes|boolean',
            'est_devise_base' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Données invalides'
            ], 422);
        }

        DB::beginTransaction();

        try {
            // ✅ Si cette devise devient devise de base, retirer le statut aux autres du MÊME établissement
            if ($request->has('est_devise_base') && $request->boolean('est_devise_base') && !$devise->est_devise_base) {
                Devise::where('est_devise_base', true)
                    ->where('etablissement_id', $etablissementId)
                    ->where('id', '!=', $devise->id)
                    ->update(['est_devise_base' => false]);
            }

            $updateData = [];
            foreach ($request->all() as $key => $value) {
                if (in_array($key, ['taux_change', 'active', 'est_devise_base'])) {
                    $updateData[$key] = $value;
                }
            }

            // ✅ Mettre à jour la date si le taux change
            if ($request->has('taux_change') && $request->taux_change != $devise->taux_change) {
                $updateData['date_maj_taux'] = now();
            }

            if (!empty($updateData)) {
                $devise->update($updateData);
            }

            DB::commit();

            Log::info('Mise à jour rapide devise', [
                'devise_id' => $devise->id,
                'updates' => $updateData
            ]);

            return response()->json([
                'isSuccess' => true,
                'data' => $updateData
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
     * Mettre à jour le taux de change
     */
    public function updateTaux(Request $request, $id)
    {
        $devise = Devise::findOrFail($id);
        $etablissementId = $this->getEtablissementIdFromUser();

        // ✅ Vérification de sécurité
        if ($devise->etablissement_id != $etablissementId) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à modifier cette devise'
                ], 403);
            }
            return redirect()->back()
                ->with('error', 'Vous n\'êtes pas autorisé à modifier cette devise');
        }

        $validator = Validator::make($request->all(), [
            'taux_change' => 'required|numeric|min:0.0001',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $ancienTaux = $devise->taux_change;
            $devise->taux_change = $request->taux_change;
            $devise->date_maj_taux = now();
            $devise->save();

            Log::info('Taux de change mis à jour', [
                'devise_id' => $devise->id,
                'code' => $devise->code,
                'ancien_taux' => $ancienTaux,
                'nouveau_taux' => $request->taux_change,
                'etablissement_id' => $etablissementId,
                'user_id' => Auth::id()
            ]);

            // ✅ SI C'EST UNE REQUÊTE AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Taux de change mis à jour avec succès',
                    'redirect_url' => route('admin.devises.index'),
                    'data' => [
                        'ancien_taux' => $ancienTaux,
                        'nouveau_taux' => $request->taux_change,
                        'date_maj' => $devise->date_maj_taux->format('d/m/Y H:i')
                    ]
                ]);
            }

            // ✅ SI C'EST UNE REQUÊTE NORMALE (POST de formulaire)
            return redirect()
                ->route('admin.devises.index')
                ->with('success', 'Taux de change mis à jour avec succès pour la devise ' . $devise->code);

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour taux', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la mise à jour du taux'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du taux: ' . $e->getMessage());
        }
    }

    // ============================================
    // 5. MÉTHODES D'ACTIVATION/DÉSACTIVATION
    // ============================================

    /**
     * Activer une devise
     */
    public function activate($id): RedirectResponse
    {
        $devise = Devise::findOrFail($id);
        $etablissementId = $this->getEtablissementIdFromUser();

        // ✅ Vérification de sécurité
        if ($devise->etablissement_id != $etablissementId) {
            return redirect()->back()
                ->with('error', 'Vous n\'êtes pas autorisé à modifier cette devise');
        }
        
        if ($devise->active) {
            return redirect()->back()
                ->with('info', 'Cette devise est déjà active.');
        }

        $devise->update(['active' => true]);

        Log::info('Devise activée', [
            'devise_id' => $devise->id,
            'code' => $devise->code,
            'etablissement_id' => $etablissementId
        ]);

        return redirect()
            ->route('admin.devises.index')
            ->with('success', "La devise '{$devise->code}' a été activée.");
    }

    /**
     * Désactiver une devise
     */
    public function deactivate($id): RedirectResponse
    {
        $devise = Devise::findOrFail($id);
        $etablissementId = $this->getEtablissementIdFromUser();

        // ✅ Vérification de sécurité
        if ($devise->etablissement_id != $etablissementId) {
            return redirect()->back()
                ->with('error', 'Vous n\'êtes pas autorisé à modifier cette devise');
        }
        
        if (!$devise->active) {
            return redirect()->back()
                ->with('info', 'Cette devise est déjà inactive.');
        }

        // ✅ Vérifier si c'est la devise de base
        if ($devise->est_devise_base) {
            return redirect()->back()
                ->with('error', 'Impossible de désactiver la devise de base.');
        }

        $devise->update(['active' => false]);

        Log::info('Devise désactivée', [
            'devise_id' => $devise->id,
            'code' => $devise->code,
            'etablissement_id' => $etablissementId
        ]);

        return redirect()
            ->route('admin.devises.index')
            ->with('success', "La devise '{$devise->code}' a été désactivée.");
    }

    /**
     * Activer plusieurs devises
     */
    public function massActivate(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'devise_ids' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'ID des devises invalides');
        }

        $ids = explode(',', $request->devise_ids);
        $etablissementId = $this->getEtablissementIdFromUser();
        
        DB::beginTransaction();
        
        try {
            // ✅ Scope appliqué + vérification établissement
            $count = Devise::whereIn('id', $ids)
                ->where('etablissement_id', $etablissementId)
                ->where('active', false)
                ->update(['active' => true]);
            
            DB::commit();
            
            Log::info('Activation multiple devises', [
                'count' => $count,
                'ids' => $ids,
                'etablissement_id' => $etablissementId
            ]);
            
            return redirect()->route('admin.devises.index')
                ->with('success', "$count devise(s) activée(s) avec succès!");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur activation multiple', [
                'ids' => $ids,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'activation multiple: ' . $e->getMessage());
        }
    }

    /**
     * Désactiver plusieurs devises
     */
    public function massDeactivate(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'devise_ids' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'ID des devises invalides');
        }

        $ids = explode(',', $request->devise_ids);
        $etablissementId = $this->getEtablissementIdFromUser();
        
        // ✅ Vérifier si une devise de base est dans la sélection
        $hasBaseDevise = Devise::whereIn('id', $ids)
            ->where('est_devise_base', true)
            ->exists();
        
        if ($hasBaseDevise) {
            return redirect()->back()
                ->with('error', 'Impossible de désactiver la devise de base.');
        }
        
        DB::beginTransaction();
        
        try {
            // ✅ Scope appliqué + vérification établissement
            $count = Devise::whereIn('id', $ids)
                ->where('etablissement_id', $etablissementId)
                ->where('active', true)
                ->update(['active' => false]);
            
            DB::commit();
            
            Log::info('Désactivation multiple devises', [
                'count' => $count,
                'ids' => $ids,
                'etablissement_id' => $etablissementId
            ]);
            
            return redirect()->route('admin.devises.index')
                ->with('success', "$count devise(s) désactivée(s) avec succès!");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur désactivation multiple', [
                'ids' => $ids,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la désactivation multiple: ' . $e->getMessage());
        }
    }

    // ============================================
    // 6. MÉTHODES DE SUPPRESSION
    // ============================================

    /**
     * Supprimer une devise
     */
    public function delete($id): RedirectResponse
    {
        $devise = Devise::findOrFail($id);
        $etablissementId = $this->getEtablissementIdFromUser();

        // ✅ Vérification de sécurité
        if ($devise->etablissement_id != $etablissementId) {
            return redirect()->back()
                ->with('error', 'Vous n\'êtes pas autorisé à supprimer cette devise');
        }

        // ✅ Vérifier les dépendances
        $hasPaiements = $devise->paiements()->exists();
        $hasFrais = $devise->frais_scolaires()->exists();
        $hasSouscriptions = $devise->souscriptions()->exists();
        $hasFactures = $devise->factures()->exists();
        $hasPaiementsSouscriptions = $devise->paiements_souscriptions()->exists();
        $hasEnseignants = $devise->enseignants()->exists();
        $hasCoupons = $devise->coupons()->exists();
        $hasEtablissements = $devise->etablissements_devise_base()->exists();

        if ($hasPaiements || $hasFrais || $hasSouscriptions || $hasFactures || 
            $hasPaiementsSouscriptions || $hasEnseignants || $hasCoupons || $hasEtablissements) {
            
            $message = 'Impossible de supprimer cette devise car elle est liée à:';
            if ($hasPaiements) $message .= ' des paiements,';
            if ($hasFrais) $message .= ' des frais scolaires,';
            if ($hasSouscriptions) $message .= ' des souscriptions,';
            if ($hasFactures) $message .= ' des factures,';
            if ($hasPaiementsSouscriptions) $message .= ' des paiements de souscription,';
            if ($hasEnseignants) $message .= ' des enseignants,';
            if ($hasCoupons) $message .= ' des coupons,';
            if ($hasEtablissements) $message .= ' des établissements,';
            
            $message = rtrim($message, ',') . '.';

            return redirect()->back()
                ->with('error', $message);
        }

        // ✅ Empêcher la suppression de la devise de base s'il y a d'autres devises
        if ($devise->est_devise_base && Devise::where('etablissement_id', $etablissementId)->count() > 1) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer la devise de base. Veuillez d\'abord définir une autre devise comme devise de base.');
        }

        DB::beginTransaction();

        try {
            $devise->delete();

            DB::commit();

            Log::info('Devise supprimée', [
                'devise_id' => $id,
                'code' => $devise->code,
                'etablissement_id' => $etablissementId
            ]);

            return redirect()
                ->route('admin.devises.index')
                ->with('success', 'Devise supprimée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erreur suppression devise', [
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
     * Exporter les devises en PDF
     */
    public function exportPdf(Request $request)
    {
        $type = $request->get('type', 'all');
        
        $query = Devise::orderBy('code', 'asc');
        
        if ($type === 'filtered' && $request->has('ids')) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }
        
        $devises = $query->get();
        
        $pdf = Pdf::loadView('pdf.devises', [
            'devises' => $devises,
            'date' => now()->format('d/m/Y'),
            'type' => $type
        ]);
        
        return $pdf->download('devises-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Exporter les devises en CSV
     */
    public function exportCsv(Request $request)
    {
        $type = $request->get('type', 'all');
        $filename = 'devises-' . date('Y-m-d') . '.csv';
        
        $query = Devise::orderBy('code', 'asc');
        
        if ($type === 'filtered' && $request->has('ids')) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }
        
        $devises = $query->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($devises) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, [
                'ID', 'Code', 'Nom', 'Symbole', 'Taux de change',
                'Devise de base', 'Statut', 'Dernière mise à jour', 'Créé le'
            ]);
            
            foreach ($devises as $devise) {
                fputcsv($file, [
                    $devise->id,
                    $devise->code,
                    $devise->nom,
                    $devise->symbole ?? '',
                    number_format($devise->taux_change, 4, ',', ''),
                    $devise->est_devise_base ? 'Oui' : 'Non',
                    $devise->active ? 'Active' : 'Inactive',
                    $devise->date_maj_taux ? $devise->date_maj_taux->format('d/m/Y H:i') : '',
                    $devise->created_at->format('d/m/Y')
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
     * Afficher l'historique des modifications de taux
     */
    public function historiqueTaux(Request $request): View
    {
        $query = Devise::whereNotNull('date_maj_taux')
            ->orderBy('date_maj_taux', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('nom', 'like', "%{$search}%");
            });
        }
        
        $devises = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total_maj' => Devise::whereNotNull('date_maj_taux')->count(),
            'derniere_maj' => Devise::whereNotNull('date_maj_taux')
                ->orderBy('date_maj_taux', 'desc')
                ->first(),
        ];
        
        return view('components.devises.historique-taux', compact('devises', 'stats'));
    }

    /**
     * Historique des modifications d'une devise
     */
    public function historique($id): JsonResponse
    {
        try {
            $devise = Devise::findOrFail($id);
            
            // Simuler un historique (à remplacer par une vraie table d'historique)
            $historique = [
                [
                    'date' => $devise->created_at->format('d/m/Y H:i'),
                    'action' => 'Création',
                    'details' => 'Création de la devise'
                ],
                [
                    'date' => $devise->updated_at->format('d/m/Y H:i'),
                    'action' => 'Modification',
                    'details' => 'Dernière modification'
                ]
            ];
            
            if ($devise->date_maj_taux && $devise->date_maj_taux->ne($devise->updated_at)) {
                $historique[] = [
                    'date' => $devise->date_maj_taux->format('d/m/Y H:i'),
                    'action' => 'Mise à jour taux',
                    'details' => 'Taux mis à jour à ' . number_format($devise->taux_change, 4, ',', ' ')
                ];
            }
            
            return response()->json([
                'success' => true,
                'historique' => $historique
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement historique devise', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement de l\'historique'
            ], 500);
        }
    }

    // ============================================
    // 9. MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Générer les devises par défaut pour un établissement
     */
    public function generateDefaultDevises(Request $request): RedirectResponse
    {
        // ✅ Récupérer l'ID de l'établissement de l'utilisateur connecté
        $etablissementId = $this->getEtablissementIdFromUser();
        
        if (!$etablissementId) {
            return redirect()->back()
                ->with('error', 'Impossible de déterminer votre établissement');
        }

        DB::beginTransaction();
        
        try {
            $devisesParDefaut = [
                [
                    'code' => 'CDF',
                    'nom' => 'Franc Congolais',
                    'symbole' => 'FC',
                    'taux_change' => 1.0000,
                    'est_devise_base' => true,
                    'active' => true,
                ],
                [
                    'code' => 'USD',
                    'nom' => 'Dollar Américain',
                    'symbole' => '$',
                    'taux_change' => 2850.0000,
                    'est_devise_base' => false,
                    'active' => true,
                ],
                [
                    'code' => 'EUR',
                    'nom' => 'Euro',
                    'symbole' => '€',
                    'taux_change' => 3100.0000,
                    'est_devise_base' => false,
                    'active' => true,
                ],
            ];
            
            $count = 0;
            
            foreach ($devisesParDefaut as $deviseData) {
                // ✅ Vérifier si la devise existe déjà pour CET établissement
                $exists = Devise::where('code', $deviseData['code'])
                    ->where('etablissement_id', $etablissementId)
                    ->exists();
                
                if (!$exists) {
                    Devise::create(array_merge($deviseData, [
                        'etablissement_id' => $etablissementId,
                        'date_maj_taux' => now(),
                    ]));
                    $count++;
                }
            }
            
            DB::commit();
            
            $message = $count > 0 
                ? "$count devise(s) par défaut générée(s) avec succès pour votre établissement!"
                : "Toutes les devises par défaut existent déjà dans votre établissement.";
            
            return redirect()
                ->route('admin.devises.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur génération devises', [
                'error' => $e->getMessage(),
                'etablissement_id' => $etablissementId
            ]);
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la génération: ' . $e->getMessage());
        }
    }

    /**
     * Vérifier la cohérence des devises
     */
    public function checkConsistency(): JsonResponse
    {
        $etablissementId = $this->getEtablissementIdFromUser();
        $inconsistances = [];
        
        // ✅ Vérifier qu'il n'y a qu'une seule devise de base par établissement
        $devisesBase = Devise::where('est_devise_base', true)
            ->where('etablissement_id', $etablissementId)
            ->get();
        
        if ($devisesBase->count() > 1) {
            $inconsistances[] = "Il y a {$devisesBase->count()} devises de base. Une seule est autorisée.";
        }
        
        if ($devisesBase->isEmpty()) {
            $inconsistances[] = "Aucune devise de base définie pour votre établissement.";
        }
        
        // ✅ Vérifier que la devise de base a un taux de 1
        $deviseBase = Devise::where('est_devise_base', true)
            ->where('etablissement_id', $etablissementId)
            ->first();
        if ($deviseBase && $deviseBase->taux_change != 1) {
            $inconsistances[] = "La devise de base '{$deviseBase->code}' devrait avoir un taux de 1.";
        }
        
        // ✅ Vérifier qu'il n'y a pas de taux négatifs ou nuls
        $tauxInvalides = Devise::where('taux_change', '<=', 0)
            ->where('etablissement_id', $etablissementId)
            ->count();
        if ($tauxInvalides > 0) {
            $inconsistances[] = "$tauxInvalides devise(s) ont un taux de change invalide (≤ 0).";
        }
        
        return response()->json([
            'success' => true,
            'inconsistances' => $inconsistances,
            'count' => count($inconsistances)
        ]);
    }

    /**
     * Obtenir les devises actives pour les formulaires
     */
    public function getActiveDevises(): JsonResponse
    {
        $devises = Devise::where('active', true)
            ->orderBy('est_devise_base', 'desc')
            ->orderBy('code', 'asc')
            ->get(['id', 'code', 'nom', 'symbole', 'taux_change', 'est_devise_base']);
        
        return response()->json($devises);
    }

    /**
     * Convertir un montant entre devises
     */
    public function convert(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'montant' => 'required|numeric|min:0',
            'devise_source_id' => 'required|exists:devises,id',
            'devise_cible_id' => 'required|exists:devises,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $deviseSource = Devise::findOrFail($request->devise_source_id);
            $deviseCible = Devise::findOrFail($request->devise_cible_id);
            
            // ✅ Conversion via la devise de base
            $montantEnBase = $request->montant / $deviseSource->taux_change;
            $montantConverti = $montantEnBase * $deviseCible->taux_change;
            
            return response()->json([
                'success' => true,
                'montant_original' => $request->montant,
                'montant_converti' => round($montantConverti, 2),
                'montant_converti_formate' => number_format($montantConverti, 2, ',', ' ') . ' ' . $deviseCible->code,
                'taux_source' => $deviseSource->taux_change,
                'taux_cible' => $deviseCible->taux_change,
                'devise_source' => $deviseSource->code,
                'devise_cible' => $deviseCible->code,
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur conversion devise', [
                'error' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la conversion'
            ], 500);
        }
    }

    // ============================================
    // 10. MÉTHODES PRIVÉES
    // ============================================

    /**
     * Obtenir le libellé du statut
     */
    private function getStatutLabel(bool $active): string
    {
        return $active ? 'Active' : 'Inactive';
    }

    /**
     * Obtenir la couleur du statut
     */
    private function getStatutColor(bool $active): string
    {
        return $active ? 'success' : 'danger';
    }
}