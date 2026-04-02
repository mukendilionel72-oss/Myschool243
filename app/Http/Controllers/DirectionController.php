<?php

namespace App\Http\Controllers;

use App\Models\Direction;
use App\Models\Etablissement;
use App\Models\Enseignant;
use App\Models\Utilisateur;
use App\Models\MessageDirection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DirectionController extends Controller
{
    // ==========================================
    // GESTION DES DIRECTIONS (CRUD)
    // ==========================================

    /**
     * Afficher la liste des directions
     */
   public function index(Request $request)
{
    // ✅ ScopeByEtablissement s'en charge automatiquement
    $query = Direction::with('etablissement')
        ->withCount('messagesRecus as messages_count');

    // Filtres
    if ($request->has('type') && !empty($request->type)) {
        $query->where('type', $request->type);
    }

    // ✅ FILTRE ÉTABLISSEMENT GARDÉ POUR SUPER ADMIN (optionnel)
    if ($request->has('etablissement_id') && !empty($request->etablissement_id)) {
        $query->where('etablissement_id', $request->etablissement_id);
    }

    if ($request->has('active')) {
        $query->where('active', $request->active === 'true');
    }

    // Recherche
    if ($request->has('search') && !empty($request->search)) {
        $query->recherche($request->search);
    }

    // Tri
    $sortBy = $request->get('sort_by', 'nom_direction');
    $sortDir = $request->get('sort_dir', 'asc');
    $query->orderBy($sortBy, $sortDir);

    $directions = $query->paginate(15);

    // ✅ Récupérer l'établissement de l'utilisateur connecté
    $etablissementId = $this->getEtablissementId();
    
    // ✅ Filtrer les messages par établissement
    $messageQuery = MessageDirection::query();
    if ($etablissementId !== null) {
        $messageQuery->where('etablissement_id', $etablissementId);
    }
    
    // Statistiques des messages filtrées par établissement
    $stats = [
        'total' => Direction::count(),
        'actives' => Direction::where('active', true)->count(),
        'inactives' => Direction::where('active', false)->count(),
        'par_type' => Direction::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->pluck('total', 'type')
            ->toArray(),
        'messages' => [
            'total' => $messageQuery->count(),
            'en_attente' => (clone $messageQuery)->whereIn('statut', ['nouveau', 'en_cours'])->count(),
            'traites' => (clone $messageQuery)->whereIn('statut', ['traite', 'ferme'])->count()
        ]
    ];

    $types = Direction::getTypesListe();
    $etablissements = Etablissement::where('active', true)->get();

    return view('components/directions/index', compact('directions', 'stats', 'types', 'etablissements'));
}
/**
 * Récupérer l'ID de l'établissement de l'utilisateur connecté
 */
private function getEtablissementId()
{
    $user = Auth::user();
    
    if (!$user) {
        return null;
    }
    
    if ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
        return null;
    }
    
    return $user->personne?->etablissement_id;
}
    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $types = Direction::getTypesListe();
        $etablissements = Etablissement::where('active', true)->get();
        
        $enseignants = Enseignant::where('statut', 'actif')->get();
        $utilisateurs = Utilisateur::where('actif', true)->get();

        return view('directions.create', compact('types', 'etablissements', 'enseignants', 'utilisateurs'));
    }

    /**
     * Enregistrer une nouvelle direction
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'etablissement_id' => 'required|exists:etablissements,id',
            'nom_direction' => 'required|string|max:100',
            'type' => 'required|in:' . implode(',', array_keys(Direction::TYPES)),
            'responsable_type' => 'nullable|in:enseignant,utilisateur',
            'responsable_id' => 'nullable|required_with:responsable_type',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'localisation' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'couleur_code' => 'nullable|string|max:7'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ VÉRIFICATION D'UNICITÉ : une seule direction par type et par établissement
        $directionExistante = Direction::where('etablissement_id', $request->etablissement_id)
            ->where('type', $request->type)
            ->first();

        if ($directionExistante) {
            $typeLibelle = Direction::TYPES[$request->type] ?? $request->type;
            return redirect()->back()
                ->with('error', 'Une direction de type "' . $typeLibelle . '" existe déjà pour cet établissement.')
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $data = $request->all();
            
            // Générer le code unique pour la direction
            $data['code_direction'] = $this->genererCodeDirection($request->type, $request->etablissement_id);
            
            // Définir la couleur par défaut si non spécifiée
            if (empty($data['couleur_code'])) {
                $data['couleur_code'] = Direction::COULEURS_PAR_DEFAUT[$request->type] ?? '#3498db';
            }

            $direction = Direction::create($data);

            Log::info('Direction créée', [
                'direction_id' => $direction->id,
                'nom' => $direction->nom_direction,
                'code' => $direction->code_direction,
                'type' => $direction->type,
                'etablissement_id' => $direction->etablissement_id,
                'user_id' => Auth::id()
            ]);

            DB::commit();

            return redirect()->route('directions.show', $direction->id)
                ->with('success', 'Direction "' . $direction->nom_direction . '" créée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erreur création direction', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la création de la direction.')
                ->withInput();
        }
    }

    /**
     * Afficher les détails d'une direction
     */
    public function show($id)
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $direction = Direction::with(['etablissement', 'responsable'])
            ->withCount('messagesRecus as messages_count')
            ->findOrFail($id);

        // Statistiques des messages
        $statsMessages = $direction->getStatsMessages();
        
        // Messages récents
        $messagesRecents = $direction->messagesRecus()
            ->with('expediteur')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Messages urgents
        $messagesUrgents = $direction->getMessagesUrgents();

        return view('directions.show', compact('direction', 'statsMessages', 'messagesRecents', 'messagesUrgents'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit($id)
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $direction = Direction::findOrFail($id);
        $types = Direction::getTypesListe();
        $etablissements = Etablissement::where('active', true)->get();
        
        $enseignants = Enseignant::where('statut', 'actif')->get();
        $utilisateurs = Utilisateur::where('actif', true)->get();

        return view('directions.edit', compact('direction', 'types', 'etablissements', 'enseignants', 'utilisateurs'));
    }

    /**
     * Mettre à jour une direction
     */
    public function update(Request $request, $id)
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $direction = Direction::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nom_direction' => 'required|string|max:100',
            'type' => 'required|in:' . implode(',', array_keys(Direction::TYPES)),
            'responsable_type' => 'nullable|in:enseignant,utilisateur',
            'responsable_id' => 'nullable|required_with:responsable_type',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'localisation' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'couleur_code' => 'nullable|string|max:7',
            'active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ Vérification si on change le type et qu'il existe déjà
        if ($direction->type != $request->type) {
            $directionExistante = Direction::where('etablissement_id', $direction->etablissement_id)
                ->where('type', $request->type)
                ->where('id', '!=', $id)
                ->first();

            if ($directionExistante) {
                $typeLibelle = Direction::TYPES[$request->type] ?? $request->type;
                return redirect()->back()
                    ->with('error', 'Une direction de type "' . $typeLibelle . '" existe déjà pour cet établissement.')
                    ->withInput();
            }
        }

        DB::beginTransaction();

        try {
            $direction->update($request->all());

            Log::info('Direction mise à jour', [
                'direction_id' => $direction->id,
                'nom' => $direction->nom_direction,
                'user_id' => Auth::id()
            ]);

            DB::commit();

            return redirect()->route('directions.show', $direction->id)
                ->with('success', 'Direction mise à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erreur mise à jour direction', [
                'error' => $e->getMessage(),
                'direction_id' => $id
            ]);

            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la mise à jour.')
                ->withInput();
        }
    }

    /**
     * Mise à jour rapide (statut, etc.)
     */
    public function updateSpeed(Request $request, $id)
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $direction = Direction::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'active' => 'sometimes|boolean',
            'couleur_code' => 'nullable|string|max:7'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $direction->update($request->only(['active', 'couleur_code']));

            return response()->json([
                'success' => true,
                'message' => 'Direction mise à jour avec succès.',
                'direction' => $direction
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour rapide direction', [
                'error' => $e->getMessage(),
                'direction_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }

    /**
     * Supprimer une direction
     */
    public function destroy($id)
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $direction = Direction::findOrFail($id);

        // Vérifier si la direction a des messages
        if ($direction->messagesRecus()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer une direction qui a des messages.');
        }

        DB::beginTransaction();

        try {
            $direction->delete();

            Log::info('Direction supprimée', [
                'direction_id' => $id,
                'nom' => $direction->nom_direction,
                'user_id' => Auth::id()
            ]);

            DB::commit();

            return redirect()->route('directions.index')
                ->with('success', 'Direction supprimée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erreur suppression direction', [
                'error' => $e->getMessage(),
                'direction_id' => $id
            ]);

            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la suppression.');
        }
    }

    // ==========================================
    // ACTIONS SUR LES DIRECTIONS
    // ==========================================

    /**
     * Activer une direction
     */
    public function activer($id)
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $direction = Direction::findOrFail($id);
        
        try {
            $direction->activer();

            return response()->json([
                'success' => true,
                'message' => 'Direction activée avec succès.'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur activation direction', [
                'error' => $e->getMessage(),
                'direction_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }

    /**
     * Désactiver une direction
     */
    public function desactiver($id)
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $direction = Direction::findOrFail($id);
        
        try {
            $direction->desactiver();

            return response()->json([
                'success' => true,
                'message' => 'Direction désactivée avec succès.'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur désactivation direction', [
                'error' => $e->getMessage(),
                'direction_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }

/**
 * Assigner un responsable à une direction
 */
public function assignerResponsable(Request $request, $id)
{
    $direction = Direction::findOrFail($id);

    $validator = Validator::make($request->all(), [
        'responsable_type' => 'required|in:enseignant,utilisateur',
        'responsable_id' => 'required|integer'
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->with('error', 'Veuillez sélectionner un responsable valide.')
            ->withInput();
    }

    try {
        $direction->assignerResponsable($request->responsable_id, $request->responsable_type);

        return redirect()->route('admin.directions.index')
            ->with('success', 'Responsable assigné avec succès à la direction "' . $direction->nom_direction . '".');

    } catch (\Exception $e) {
        Log::error('Erreur assignation responsable', [
            'error' => $e->getMessage(),
            'direction_id' => $id
        ]);

        return redirect()->back()
            ->with('error', 'Une erreur est survenue lors de l\'assignation du responsable.');
    }
}

    /**
     * Retirer le responsable
     */
    public function retirerResponsable($id)
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $direction = Direction::findOrFail($id);

        try {
            $direction->retirerResponsable();

            return response()->json([
                'success' => true,
                'message' => 'Responsable retiré avec succès.'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur retrait responsable', [
                'error' => $e->getMessage(),
                'direction_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }

    // ==========================================
    // STATISTIQUES ET RECHERCHE
    // ==========================================

    /**
     * Obtenir les statistiques des directions
     */
    public function statistiques()
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $stats = [
            'total' => Direction::count(),
            'actives' => Direction::where('active', true)->count(),
            'inactives' => Direction::where('active', false)->count(),
            'par_type' => Direction::select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->get()
                ->mapWithKeys(function($item) {
                    $libelle = Direction::TYPES[$item->type] ?? $item->type;
                    return [$libelle => $item->total];
                }),
            'messages' => [
                'total' => MessageDirection::count(),
                'en_attente' => MessageDirection::whereIn('statut', ['nouveau', 'en_cours'])->count(),
                'traites' => MessageDirection::whereIn('statut', ['traite', 'ferme'])->count()
            ]
        ];

        return response()->json([
            'success' => true,
            'statistiques' => $stats
        ]);
    }

    /**
     * Recherche de directions (API)
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $directions = Direction::where('active', true)
            ->where(function($q) use ($query) {
                $q->where('nom_direction', 'LIKE', "%{$query}%")
                  ->orWhere('code_direction', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'nom_direction as nom', 'code_direction as code', 'type']);

        return response()->json($directions);
    }

    /**
     * Obtenir la liste des directions pour un select
     */
    public function getListe()
    {
        $directions = Direction::where('active', true)
            ->orderBy('nom_direction')
            ->get(['id', 'nom_direction as nom', 'type', 'couleur_code']);

        return response()->json($directions);
    }

    // ==========================================
    // FONCTIONS PRIVÉES
    // ==========================================

    /**
     * Générer un code unique pour la direction
     * Format: {sigle_etablissement}-{type_prefix}-{numéro}
     * Exemple: ECO-PED-001, ESB-ADM-002
     */
    private function genererCodeDirection($type, $etablissementId)
    {
        $prefix = strtoupper(substr($type, 0, 3));
        
        $etab = Etablissement::find($etablissementId);
        $etabPrefix = $etab ? strtoupper(substr($etab->sigle ?? $etab->nom ?? 'ETAB', 0, 3)) : 'ETAB';
        
        $count = Direction::where('etablissement_id', $etablissementId)
            ->where('type', $type)
            ->count() + 1;

        return $etabPrefix . '-' . $prefix . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
    }
}