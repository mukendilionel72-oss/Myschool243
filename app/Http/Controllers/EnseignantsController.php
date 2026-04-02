<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnseignantFormRequest;
use App\Models\AnneesScolaire;
use App\Models\Devise;
use App\Models\Enseignant;
use App\Models\Etablissement;
use App\Models\Personne;
use App\Models\Role;
use App\Models\Utilisateur;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EnseignantsController extends Controller
{
    const PHOTO_ENSEIGNANT_DIR = 'enseignants/photos/';
    const DEFAULT_PASSWORD = 'Password123!';
    const MODES_PAIEMENT = ['banque', 'mobile_money', 'cash'];
    const TYPES_CONTRAT = ['CDI', 'CDD', 'vacataire'];
    const STATUTS = ['actif', 'conge', 'ancien'];

    // ============================================
    // 1. MÉTHODES DE LISTE, RECHERCHE, FILTRES
    // ============================================
    
    /**
     * Afficher la liste des enseignants avec filtres, tri et pagination
     */
    public function index(Request $request): View
    {
        // ✅ ScopeByEtablissement s'en charge automatiquement
        $query = Enseignant::with(['etablissement', 'annee_scolaire', 'devise', 'utilisateur']);
        
        if (!$request->filled('statut')) {
            $query->where('statut', '!=', 'archive');
        }
        
        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom_complet', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%")
                  ->orWhere('specialite', 'like', "%{$search}%")
                  ->orWhere('diplome', 'like', "%{$search}%")
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhere('sigle', 'like', "%{$search}%");
                  })
                  ->orWhereHas('utilisateur', function($sub) use ($search) {
                      $sub->where('username', 'like', "%{$search}%");
                  });
            });
        }
        
        // ============ FILTRES ============
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('sexe')) {
            $query->where('sexe', $request->sexe);
        }
        
        if ($request->filled('type_contrat')) {
            $query->where('type_contrat', $request->type_contrat);
        }
        
        if ($request->filled('mode_paiement')) {
            $query->where('mode_paiement', $request->mode_paiement);
        }
        
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        if ($request->filled('devise_id')) {
            $query->where('devise_id', $request->devise_id);
        }
        
        if ($request->filled('diplome')) {
            $query->where('diplome', $request->diplome);
        }
        
        if ($request->filled('salaire_min')) {
            $query->where('salaire_base', '>=', $request->salaire_min);
        }
        
        if ($request->filled('salaire_max')) {
            $query->where('salaire_base', '<=', $request->salaire_max);
        }
        
        // ============ TRI ============
        $sortBy = $request->get('sort_by', 'nom_complet');
        $sortDir = $request->get('sort_dir', 'asc');
        
        $sortableColumns = [
            'matricule' => 'matricule',
            'nom_complet' => 'nom_complet',
            'sexe' => 'sexe',
            'date_naissance' => 'date_naissance',
            'date_embauche' => 'date_embauche',
            'type_contrat' => 'type_contrat',
            'salaire_base' => 'salaire_base',
            'statut' => 'statut',
            'created_at' => 'created_at',
        ];
        
        if (array_key_exists($sortBy, $sortableColumns)) {
            $query->orderBy($sortableColumns[$sortBy], $sortDir);
        } else {
            $query->orderBy('nom_complet', 'asc');
        }
        
        $enseignants = $query->paginate(15)->withQueryString();
        
        // ============ STATISTIQUES ============
        $stats = [
            'total' => Enseignant::where('statut', '!=', 'archive')->count(),
            'actifs' => Enseignant::where('statut', 'actif')->count(),
            'archives' => Enseignant::where('statut', 'archive')->count(),
            'avec_compte' => Enseignant::whereHas('utilisateur')->count(),
            'sans_compte' => Enseignant::whereDoesntHave('utilisateur')->count(),
            'par_contrat' => Enseignant::where('statut', '!=', 'archive')
                ->select('type_contrat', DB::raw('count(*) as total'))
                ->groupBy('type_contrat')
                ->pluck('total', 'type_contrat'),
            'salaire_moyen' => round(Enseignant::where('statut', 'actif')->avg('salaire_base') ?? 0, 2),
        ];
        
        // ============ DONNÉES POUR LES FILTRES ============
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $devises = Devise::orderBy('code')->get();
        $typesContrat = ['CDI', 'CDD', 'Vacataire', 'Stagiaire', 'Contractuel'];
        $modesPaiement = ['Virement', 'Chèque', 'Espèces', 'Mobile Money'];
        $diplomes = Enseignant::select('diplome')->distinct()->whereNotNull('diplome')->orderBy('diplome')->pluck('diplome');
        
        return view('components.enseignants.index', compact(
            'enseignants',
            'stats',
            'etablissements',
            'academicYears',
            'devises',
            'typesContrat',
            'modesPaiement',
            'diplomes',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Recherche d'enseignants pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // ✅ Scope s'en charge - PLUS DE FILTRE MANUEL
        $enseignants = Enseignant::with(['etablissement', 'annee_scolaire', 'utilisateur'])
            ->where('statut', '!=', 'archive')
            ->where(function($q) use ($query) {
                $q->where('nom_complet', 'like', "%{$query}%")
                  ->orWhere('matricule', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('telephone', 'like', "%{$query}%")
                  ->orWhereHas('etablissement', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%");
                  });
            })
            ->limit(20)
            ->get()
            ->map(function($enseignant) {
                return [
                    'id' => $enseignant->id,
                    'text' => $enseignant->nom_complet . ' (' . $enseignant->matricule . ')',
                    'nom_complet' => $enseignant->nom_complet,
                    'matricule' => $enseignant->matricule,
                    'email' => $enseignant->email,
                    'telephone' => $enseignant->telephone,
                    'specialite' => $enseignant->specialite,
                    'diplome' => $enseignant->diplome,
                    'etablissement' => $enseignant->etablissement->nom ?? '',
                    'a_compte' => $enseignant->utilisateur ? true : false,
                    'username' => $enseignant->utilisateur->username ?? null,
                    'statut' => $enseignant->statut,
                    'photo_url' => $enseignant->photo_url ? Storage::url($enseignant->photo_url) : null,
                ];
            });
        
        return response()->json($enseignants);
    }

    /**
     * Filtres rapides
     */
    public function quickFilter(Request $request): JsonResponse
    {
        $query = Enseignant::with(['etablissement', 'utilisateur']);
        
        if (!$request->filled('statut') || $request->statut !== 'archive') {
            $query->where('statut', '!=', 'archive');
        }
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('type_contrat')) {
            $query->where('type_contrat', $request->type_contrat);
        }
        
        // ✅ PLUS DE FILTRE MANUEL SUR ETABLISSEMENT
        
        $enseignants = $query->limit(50)->get()->map(function ($enseignant) {
            return [
                'id' => $enseignant->id,
                'nom_complet' => $enseignant->nom_complet,
                'matricule' => $enseignant->matricule,
                'specialite' => $enseignant->specialite,
                'email' => $enseignant->email,
                'a_compte' => $enseignant->utilisateur ? true : false
            ];
        });
        
        return response()->json([
            'total' => $query->count(),
            'enseignants' => $enseignants
        ]);
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total' => Enseignant::where('statut', '!=', 'archive')->count(),
            'actifs' => Enseignant::where('statut', 'actif')->count(),
            'archives' => Enseignant::where('statut', 'archive')->count(),
            'avec_compte' => Enseignant::whereHas('utilisateur')->count(),
            'par_contrat' => Enseignant::where('statut', '!=', 'archive')
                ->select('type_contrat', DB::raw('count(*) as total'))
                ->groupBy('type_contrat')
                ->get(),
            'salaire_moyen' => round(Enseignant::where('statut', 'actif')->avg('salaire_base') ?? 0, 2),
            'salaire_total' => Enseignant::where('statut', 'actif')->sum('salaire_base') ?? 0,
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
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $academicYears = AnneesScolaire::where('statut', 'en_cours')->get();
        $devises = Devise::orderBy('code')->get();
        
        return view('components.enseignants.create', compact(
            'etablissements', 
            'academicYears',
            'devises'
        ));
    }

    /**
     * Formulaire de création multiple
     */
    public function createMultiple(): View
    {
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $devises = Devise::orderBy('code')->get();
        
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        return view('components.enseignants.enseignants-inscription', compact(
            'etablissements',
            'academicYears',
            'currentAcademicYear',
            'devises'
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
            return redirect()->route('admin.enseignants.index')
                ->with('error', 'Aucun enseignant sélectionné pour la modification.');
        }
        
        $enseignantIds = explode(',', $ids);
        
        if (empty($enseignantIds)) {
            Log::warning('editMultiple: IDs invalides', ['ids' => $ids]);
            return redirect()->route('admin.enseignants.index')
                ->with('error', 'IDs d\'enseignants invalides.');
        }
        
        Log::info('editMultiple: IDs reçus', ['enseignantIds' => $enseignantIds]);
        
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $enseignants = Enseignant::whereIn('id', $enseignantIds)
            ->with(['etablissement', 'annee_scolaire', 'devise', 'utilisateur'])
            ->get();
        
        Log::info('editMultiple: Enseignants trouvés', [
            'count' => $enseignants->count(),
            'ids_trouves' => $enseignants->pluck('id')->toArray()
        ]);
        
        if ($enseignants->count() !== count($enseignantIds)) {
            $idsTrouves = $enseignants->pluck('id')->toArray();
            $idsManquants = array_diff($enseignantIds, $idsTrouves);
            
            Log::warning('editMultiple: Enseignants manquants', ['ids_manquants' => $idsManquants]);
            
            return redirect()->route('admin.enseignants.index')
                ->with('error', 'Certains enseignants sélectionnés n\'existent pas (IDs: ' . implode(', ', $idsManquants) . ').');
        }
        
        $archivedEnseignants = $enseignants->where('statut', 'archive');
        if ($archivedEnseignants->isNotEmpty()) {
            $noms = $archivedEnseignants->pluck('nom_complet')->implode(', ');
            
            Log::warning('editMultiple: Enseignants archivés détectés', ['noms' => $noms]);
            
            return redirect()->route('admin.enseignants.index')
                ->with('error', "Impossible de modifier les enseignants archivés : {$noms}");
        }
        
        $etablissements = Etablissement::where('active', true)->get();
        $devises = Devise::orderBy('code')->get();
        
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        $firstEnseignant = $enseignants->first();
        
        Log::info('editMultiple: Préparation du rendu', [
            'vue' => 'components.enseignants.enseignants-inscription',
            'nbre_enseignants' => $enseignants->count(),
            'premier_enseignant' => $firstEnseignant ? $firstEnseignant->nom_complet : null
        ]);
        
        try {
            $view = view('components.enseignants.enseignants-inscription', [
                'etablissements' => $etablissements,
                'academicYears' => $academicYears,
                'currentAcademicYear' => $currentAcademicYear,
                'devises' => $devises,
                'enseignants' => $enseignants,
                'firstEnseignant' => $firstEnseignant,
                'isEditMode' => true,
                'isMassEdit' => true,
                'disable_etablissement' => true,
                'disable_annee_scolaire' => true,
                'disable_devise' => false,
                'form_action' => route('admin.enseignants.update.multiple'),
                'form_method' => 'PUT',
                'batch_id' => 'EDIT-ENSEIGNANTS-' . strtoupper(Str::random(10)) . '-' . $enseignantIds[0],
            ]);
            
            Log::info('editMultiple: Rendu effectué avec succès');
            return $view;
            
        } catch (\Exception $e) {
            Log::error('editMultiple: Erreur lors du rendu', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.enseignants.index')
                ->with('error', 'Erreur lors du chargement du formulaire: ' . $e->getMessage());
        }
    }

    /**
     * ✅ FORMULAIRE DE MODIFICATION D'ENSEIGNANT
     */
    public function massEditForm($id): View|RedirectResponse
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $enseignant = Enseignant::with([
                'etablissement',
                'annee_scolaire',
                'devise',
                'utilisateur'
            ])->findOrFail($id);
            
            $viewData = $this->buildMassEditViewData($enseignant);
            
            return view('components.enseignants.enseignant.inscription', $viewData);
            
        } catch (\Exception $e) {
            Log::error('Erreur massEditForm', [
                'enseignant_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.enseignants.index')
                ->with('error', 'Erreur lors du chargement du formulaire: ' . $e->getMessage());
        }
    }

    /**
     * ✅ MÉTHODE SIMPLE POUR MODIFIER UN ENSEIGNANT
     */
    public function editDirect($id)
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $enseignant = Enseignant::with(['etablissement', 'annee_scolaire', 'devise'])->findOrFail($id);
            
            $data = [
                'enseignant' => $enseignant,
                'etablissements' => Etablissement::where('active', true)->get(),
                'academicYears' => AnneesScolaire::orderBy('date_debut', 'desc')->get(),
                'devises' => Devise::orderBy('code')->get(),
                'isEditMode' => true,
                'isMassEdit' => true,
                'enseignant_id' => $enseignant->id,
                'disable_matricule' => true,
            ];
            
            return view('components.enseignants.enseignants-inscription', $data);
            
        } catch (\Exception $e) {
            return redirect()->route('admin.enseignants.index')
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * ✅ CONSTRUCTION DES DONNÉES POUR LE FORMULAIRE D'ÉDITION
     */
    private function buildMassEditViewData(Enseignant $enseignant): array
    {
        $referenceData = $this->getReferenceData();
        $enseignantData = $this->prepareEnseignantData($enseignant);
        $configData = $this->prepareFormConfig($enseignant);
        
        return array_merge($referenceData, $enseignantData, $configData);
    }

    /**
     * ✅ RÉCUPÉRER LES DONNÉES DE RÉFÉRENCE
     */
    private function getReferenceData(): array
    {
        return [
            'etablissements' => Etablissement::where('active', true)->orderBy('nom')->get(),
            'academicYears' => AnneesScolaire::orderBy('date_debut', 'desc')->get(),
            'currentAcademicYear' => AnneesScolaire::where('statut', 'en_cours')->first(),
            'devises' => Devise::orderBy('code')->get(),
        ];
    }

    /**
     * ✅ PRÉPARER LES DONNÉES DE L'ENSEIGNANT
     */
    private function prepareEnseignantData(Enseignant $enseignant): array
    {
        return [
            'nom_complet' => $enseignant->nom_complet,
            'sexe' => $enseignant->sexe,
            'date_naissance' => $enseignant->date_naissance,
            'telephone' => $enseignant->telephone,
            'email' => $enseignant->email,
            'adresse' => $enseignant->adresse,
            'contact_urgence_nom' => $enseignant->contact_urgence_nom,
            'contact_urgence_tel' => $enseignant->contact_urgence_tel,
            'matricule' => $enseignant->matricule,
            'diplome' => $enseignant->diplome,
            'specialite' => $enseignant->specialite,
            'date_embauche' => $enseignant->date_embauche,
            'type_contrat' => $enseignant->type_contrat,
            'salaire_base' => $enseignant->salaire_base,
            'devise_id' => $enseignant->devise_id,
            'mode_paiement' => $enseignant->mode_paiement,
            'lieu_naissance' => $enseignant->lieu_naissance,
            'nationalite' => $enseignant->nationalite,
            'observations' => $enseignant->observations,
            'photo_url' => $enseignant->photo_url,
            'enseignant_id' => $enseignant->id,
            'etablissement_id' => $enseignant->etablissement_id,
            'annee_scolaire_id' => $enseignant->annee_scolaire_id,
        ];
    }

    /**
     * ✅ PRÉPARER LA CONFIGURATION DU FORMULAIRE
     */
    private function prepareFormConfig(Enseignant $enseignant): array
    {
        return [
            'isMassEdit' => true,
            'isEditMode' => true,
            'enseignant_id' => $enseignant->id,
            'enseignantIds' => [$enseignant->id],
            'enseignant' => $enseignant,
            'batchId' => 'EDIT-' . strtoupper(Str::random(10)) . '-' . $enseignant->id,
            'selected_annee_scolaire_id' => $enseignant->annee_scolaire_id,
            'selected_etablissement_id' => $enseignant->etablissement_id,
            'selected_devise_id' => $enseignant->devise_id,
            'disable_matricule' => true,
            'disable_etablissement' => true,
            'disable_annee_scolaire' => true,
            'redirect_url' => route('admin.enseignants.index'),
            'success_url' => route('admin.enseignants.show', $enseignant->id),
        ];
    }

    /**
     * ✅ CRÉATION SIMPLE D'UN ENSEIGNANT
     */
    public function store(EnseignantFormRequest $req): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $data = $req->validated();
            
            if (empty($data['matricule'])) {
                $data['matricule'] = $this->generateMatricule($data);
            }
            
            if ($req->hasFile('photo_url')) {
                $data['photo_url'] = $this->uploadPhotoEnseignant($req->file('photo_url'));
            }
            
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $enseignant = Enseignant::create($data);
            
            $this->createUserAccount($enseignant, $data['email'] ?? null);
            
            DB::commit();
            
            return redirect()
                ->route('admin.enseignants.index')
                ->with('success', 'Enseignant créé avec succès! Un compte utilisateur a été automatiquement créé.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création enseignant', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()
                ->route('admin.enseignants.index')
                ->with('error', 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

/**
 * ✅ CRÉATION MULTIPLE D'ENSEIGNANTS
 */
public function storeMultiple(Request $request): JsonResponse
{
    DB::beginTransaction();
    
    try {
        // Validation des données
        $validator = Validator::make($request->all(), [
            'etablissement_id' => 'required|exists:etablissements,id',
            'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
            'enseignants' => 'required|array|min:1',
            'enseignants.*.nom_complet' => 'required|string|max:200',
            'enseignants.*.sexe' => 'required|in:M,F',
            'enseignants.*.date_naissance' => 'required|date',
            'enseignants.*.telephone' => 'required|string|max:20',
            'enseignants.*.email' => 'required|email|max:100',
            'enseignants.*.adresse' => 'required|string',
            'enseignants.*.contact_urgence_nom' => 'required|string|max:100',
            'enseignants.*.diplome' => 'required|string|max:100',
            'enseignants.*.specialite' => 'required|string|max:100',
            'enseignants.*.date_embauche' => 'required|date',
            'enseignants.*.type_contrat' => 'required|in:CDI,CDD,vacataire',
            'enseignants.*.salaire_base' => 'required|numeric|min:0',
            'enseignants.*.devise_id' => 'required|exists:devises,id',
            'enseignants.*.mode_paiement' => 'nullable|in:banque,mobile_money,cash',
            'enseignants.*.lieu_naissance' => 'nullable|string|max:100',
            'enseignants.*.nationalite' => 'nullable|string|max:50',
            'enseignants.*.observations' => 'nullable|string',
            'enseignants.*.photo_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        $batchId = 'ENSEIGNANTS-BATCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
        
        $enseignantsData = $request->enseignants;
        $errors = [];

        foreach ($enseignantsData as $index => $enseignantData) {
            try {
                // ===== 1. GÉNÉRATION DU MATRICULE =====
                $matricule = $this->generateMatricule($enseignantData);
                
                // ===== 2. PRÉPARATION DES DONNÉES =====
                $typeContrat = $enseignantData['type_contrat'];
                $modePaiement = $enseignantData['mode_paiement'] ?? 'banque';
                
                $enseignantCreateData = [
                    'batch_id' => $batchId,
                    'etablissement_id' => $request->etablissement_id,
                    'annee_scolaire_id' => $request->annee_scolaire_id,
                    'devise_id' => $enseignantData['devise_id'],
                    'matricule' => $matricule,
                    'nom_complet' => $enseignantData['nom_complet'],
                    'sexe' => $enseignantData['sexe'],
                    'date_naissance' => $enseignantData['date_naissance'],
                    'telephone' => $enseignantData['telephone'],
                    'email' => $enseignantData['email'],
                    'adresse' => $enseignantData['adresse'],
                    'contact_urgence_nom' => $enseignantData['contact_urgence_nom'],
                    'contact_urgence_tel' => $enseignantData['contact_urgence_tel'] ?? null,
                    'diplome' => $enseignantData['diplome'],
                    'specialite' => $enseignantData['specialite'],
                    'date_embauche' => $enseignantData['date_embauche'],
                    'type_contrat' => $typeContrat,
                    'salaire_base' => $enseignantData['salaire_base'],
                    'mode_paiement' => $modePaiement,
                    'lieu_naissance' => $enseignantData['lieu_naissance'] ?? null,
                    'nationalite' => $enseignantData['nationalite'] ?? 'Congolaise',
                    'statut' => 'actif',
                    'observations' => $enseignantData['observations'] ?? null,
                ];

                // ===== 3. GESTION DE LA PHOTO =====
                if ($request->hasFile("enseignants.{$index}.photo_url")) {
                    $photo = $request->file("enseignants.{$index}.photo_url");
                    $enseignantCreateData['photo_url'] = $this->uploadPhotoEnseignant($photo);
                }

                // ===== 4. CRÉATION DE L'ENSEIGNANT =====
                $enseignant = Enseignant::create($enseignantCreateData);
                
                // ===== 5. CRÉATION DU COMPTE UTILISATEUR =====
                $this->createUserAccount($enseignant, $enseignantData['email']);

                Log::info('✅ Enseignant créé avec compte', [
                    'enseignant_id' => $enseignant->id,
                    'nom' => $enseignant->nom_complet,
                    'batch_id' => $enseignant->batch_id
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                
                Log::error('❌ Erreur création enseignant', [
                    'index' => $index,
                    'nom' => $enseignantData['nom_complet'] ?? 'Inconnu',
                    'error' => $e->getMessage()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage(),
                    'errors' => [$e->getMessage()]
                ], 500);
            }
        }

        DB::commit();

        // ✅ MESSAGE SIMPLE SANS COMPTAGE
        return response()->json([
            'success' => true,
            'message' => 'Enseignant(s) créé(s) avec succès ! Les comptes utilisateurs ont été automatiquement créés.',
            'redirect_url' => route('admin.enseignants.multiple.success', ['batchId' => $batchId]),
            'data' => [
                'batch_id' => $batchId,
                'errors' => $errors
            ]
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('❌ Erreur critique création multiple', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Erreur système: ' . $e->getMessage()
        ], 500);
    }
}

 /**
 * ✅ CRÉATION OBLIGATOIRE DU COMPTE UTILISATEUR
 */
private function createUserAccount(Enseignant $enseignant, string $email): void
{
    try {
        // Vérification préalable
        if (Utilisateur::where('enseignant_id', $enseignant->id)->exists()) {
            Log::info('Compte déjà existant', ['enseignant_id' => $enseignant->id]);
            return;
        }

        // ===== 1. CRÉATION DE LA PERSONNE =====
        $personne = Personne::create([
            'type' => 'enseignant',
            'nom_complet' => $enseignant->nom_complet,
            'photo_url' => $enseignant->photo_url,
            'etablissement_id' => $enseignant->etablissement_id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // ===== 2. RÉCUPÉRATION/CRÉATION DU RÔLE =====
        $role = Role::firstOrCreate(
            ['code_role' => 'ENSEIGNANT'],
            [
                'nom_role' => 'Enseignant',
                'description' => 'Rôle pour les enseignants',
                'etablissement_id' => null,
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        // ===== 3. GÉNÉRATION DU USERNAME UNIQUE =====
        $baseUsername = Str::slug($enseignant->nom_complet, '.');
        $username = $baseUsername;
        $counter = 1;
        
        while (Utilisateur::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        // ===== 4. CRÉATION DE L'UTILISATEUR =====
        $utilisateur = Utilisateur::create([
            'personne_id' => $personne->id,
            'enseignant_id' => $enseignant->id,
            'username' => $username,
            'password_hash' => Hash::make(self::DEFAULT_PASSWORD),
            'email' => $email,
            'telephone' => $enseignant->telephone,
            'role_id' => $role->id,
            'actif' => true,
            'date_creation' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Log::info('✅ Compte utilisateur créé', [
            'enseignant_id' => $enseignant->id,
            'utilisateur_id' => $utilisateur->id,
            'username' => $username
        ]);

    } catch (\Exception $e) {
        Log::error('❌ Échec création compte utilisateur', [
            'enseignant_id' => $enseignant->id,
            'error' => $e->getMessage()
        ]);
        
        // On RELANCE l'exception pour forcer le rollback
        throw new \Exception("Impossible de créer le compte utilisateur: " . $e->getMessage());
    }
}

    /**
     * ✅ GÉNÉRER UN NOM D'UTILISATEUR UNIQUE
     */
    private function generateUsername(Enseignant $enseignant): string
    {
        $parts = explode(' ', trim($enseignant->nom_complet));
        $prenom = $parts[0];
        $nom = end($parts);
        
        $prenom = Str::slug($prenom, '');
        $nom = Str::slug($nom, '');
        
        $baseUsername = strtolower($prenom . '.' . $nom);
        $username = $baseUsername;
        $counter = 1;
        
        while (Utilisateur::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }
        
        return $username;
    }

    /**
     * ✅ GÉNÉRER UN MATRICULE UNIQUE POUR ENSEIGNANT
     */
    private function generateMatricule(array $data): string
    {
        $prefix = 'ENS';
        $year = date('y');
        $random = strtoupper(Str::random(4));
        
        $baseMatricule = "{$prefix}-{$year}-{$random}";
        
        $matricule = $baseMatricule;
        $counter = 1;
        
        while (Enseignant::where('matricule', $matricule)->exists()) {
            $matricule = $baseMatricule . '-' . $counter;
            $counter++;
        }
        
        return $matricule;
    }

    /**
     * ✅ Upload de photo d'enseignant
     */
    private function uploadPhotoEnseignant($photo): string
    {
        try {
            $directory = self::PHOTO_ENSEIGNANT_DIR;
            
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            
            $filename = 'enseignant_' . Str::uuid() . '.' . $photo->getClientOriginalExtension();
            $path = $photo->storeAs($directory, $filename, 'public');
            
            Log::info('Photo enseignant uploadée', ['path' => $path]);
            
            return $path;
            
        } catch (\Exception $e) {
            Log::error('Erreur upload photo', [
                'error' => $e->getMessage()
            ]);
            throw new \Exception('Erreur lors de l\'upload de la photo: ' . $e->getMessage());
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
        $enseignant = Enseignant::findOrFail($id);
        
        if ($enseignant->statut === 'archive') {
            return redirect()->route('admin.enseignants.index')
                ->with('error', 'Impossible de modifier un enseignant archivé.');
        }
        
        $etablissements = Etablissement::where('active', true)->get();
        $academicYears = AnneesScolaire::all();
        $devises = Devise::orderBy('code')->get();
        
        return view('components.enseignants.edit', compact(
            'enseignant',
            'etablissements',
            'academicYears',
            'devises'
        ));
    }

    /**
     * Mise à jour simple
     */
    public function update(Enseignant $enseignant, EnseignantFormRequest $req): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            if ($enseignant->statut !== 'actif') {
                return redirect()->route('admin.enseignants.index')
                    ->with('error', 'Impossible de modifier un enseignant archivé.');
            }
            
            $data = $req->validated();
            
            if ($req->hasFile('photo_url')) {
                if ($enseignant->photo_url && Storage::disk('public')->exists($enseignant->photo_url)) {
                    Storage::disk('public')->delete($enseignant->photo_url);
                }
                $data['photo_url'] = $this->uploadPhotoEnseignant($req->file('photo_url'));
            }
            
            $enseignant->update($data);
            
            DB::commit();
            
            return redirect()
                ->route('admin.enseignants.index')
                ->with('success', 'Enseignant mis à jour avec succès!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour enseignant', [
                'enseignant_id' => $enseignant->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()
                ->route('admin.enseignants.index')
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * ✅ MISE À JOUR DE L'ENSEIGNANT
     */
    public function massUpdate(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $enseignant = Enseignant::findOrFail($request->enseignant_id);
            
            if ($enseignant->statut !== 'actif') {
                return redirect()->route('admin.enseignants.index')
                    ->with('error', 'Impossible de modifier un enseignant archivé.');
            }
            
            $this->updateEnseignantData($enseignant, $request);
            $this->handleEnseignantPhoto($enseignant, $request);
            
            DB::commit();
            
            return redirect()
                ->route('admin.enseignants.show', $enseignant->id)
                ->with('success', "L'enseignant {$enseignant->nom_complet} a été modifié avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erreur massUpdate', [
                'enseignant_id' => $request->enseignant_id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()
                ->route('admin.enseignants.index')
                ->with('error', 'Erreur lors de la modification: ' . $e->getMessage());
        }
    }

    /**
     * ✅ METTRE À JOUR LES DONNÉES DE L'ENSEIGNANT
     */
    private function updateEnseignantData(Enseignant $enseignant, Request $request): void
    {
        $updateData = [];
        
        $fields = [
            'nom_complet', 'sexe', 'date_naissance', 'telephone', 'email', 'adresse',
            'contact_urgence_nom', 'contact_urgence_tel', 'diplome', 'specialite',
            'date_embauche', 'type_contrat', 'salaire_base', 'devise_id',
            'mode_paiement', 'lieu_naissance', 'nationalite', 'observations',
            'etablissement_id', 'annee_scolaire_id'
        ];
        
        foreach ($fields as $field) {
            if ($request->has($field)) {
                $updateData[$field] = $request->$field;
            }
        }
        
        if (!empty($updateData)) {
            $enseignant->update($updateData);
        }
    }

    /**
     * ✅ GÉRER LA PHOTO DE L'ENSEIGNANT
     */
    private function handleEnseignantPhoto(Enseignant $enseignant, Request $request): void
    {
        if ($request->hasFile('photo_url')) {
            if ($enseignant->photo_url && Storage::disk('public')->exists($enseignant->photo_url)) {
                Storage::disk('public')->delete($enseignant->photo_url);
            }
            
            $enseignant->photo_url = $this->uploadPhotoEnseignant($request->file('photo_url'));
            $enseignant->save();
        }
    }

    /**
     * Mise à jour multiple des enseignants
     */
    public function updateMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'etablissement_id' => 'sometimes|required|exists:etablissements,id',
                'annee_scolaire_id' => 'sometimes|required|exists:annees_scolaires,id',
                'devise_id' => 'sometimes|required|exists:devises,id',
                'enseignants' => 'required|array|min:1',
                'enseignants.*.id' => 'required|exists:enseignants,id',
                'enseignants.*.nom_complet' => 'sometimes|required|string|max:255',
                'enseignants.*.sexe' => 'sometimes|in:M,F',
                'enseignants.*.telephone' => 'sometimes|string|max:20',
                'enseignants.*.email' => 'sometimes|email|max:100',
                'enseignants.*.type_contrat' => 'sometimes|required|in:CDI,CDD,vacataire',
                'enseignants.*.salaire_base' => 'sometimes|numeric|min:0',
                'enseignants.*.devise_id' => 'sometimes|exists:devises,id',
                'enseignants.*.mode_paiement' => 'sometimes|in:banque,mobile_money,cash',
                'enseignants.*.diplome' => 'sometimes|string|max:100',
                'enseignants.*.specialite' => 'sometimes|string|max:100',
                'enseignants.*.adresse' => 'sometimes|string',
                'enseignants.*.contact_urgence_nom' => 'sometimes|string|max:100',
                'enseignants.*.contact_urgence_tel' => 'nullable|string|max:20',
                'enseignants.*.lieu_naissance' => 'nullable|string|max:100',
                'enseignants.*.nationalite' => 'nullable|string|max:50',
                'enseignants.*.date_embauche' => 'sometimes|date',
                'enseignants.*.observations' => 'nullable|string',
                'enseignants.*.statut' => 'sometimes|in:actif,conge,ancien',
            ]);

            if ($validator->fails()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'ENSEIGNANTS-UPDATE-' . strtoupper(Str::random(10));
            $enseignantsData = $request->enseignants;
            $updatedCount = 0;
            $errors = [];

            foreach ($enseignantsData as $index => $enseignantData) {
                try {
                    if (!isset($enseignantData['id'])) {
                        $errors[] = "L'enseignant à l'index $index n'a pas d'ID fourni";
                        continue;
                    }
                    
                    // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
                    $enseignant = Enseignant::find($enseignantData['id']);
                    
                    if (!$enseignant) {
                        $errors[] = "Enseignant ID {$enseignantData['id']} non trouvé";
                        continue;
                    }
                    
                    if ($enseignant->statut !== 'actif') {
                        $errors[] = "Impossible de modifier l'enseignant '{$enseignant->nom_complet}' car il est archivé";
                        continue;
                    }
                    
                    $updateData = [];

                    $allowedFields = [
                        'nom_complet', 'sexe', 'telephone', 'email', 'adresse',
                        'contact_urgence_nom', 'contact_urgence_tel', 'diplome',
                        'specialite', 'type_contrat', 'salaire_base', 'devise_id',
                        'mode_paiement', 'lieu_naissance', 'nationalite', 
                        'date_embauche', 'observations', 'statut'
                    ];
                    
                    foreach ($allowedFields as $field) {
                        if (isset($enseignantData[$field])) {
                            $updateData[$field] = $enseignantData[$field];
                        }
                    }

                    if ($request->has('etablissement_id') && !empty($request->etablissement_id)) {
                        $updateData['etablissement_id'] = $request->etablissement_id;
                    }
                    
                    if ($request->has('annee_scolaire_id') && !empty($request->annee_scolaire_id)) {
                        $updateData['annee_scolaire_id'] = $request->annee_scolaire_id;
                    }
                    
                    if ($request->has('devise_id') && !empty($request->devise_id)) {
                        $updateData['devise_id'] = $request->devise_id;
                    }

                    if ($request->hasFile("enseignants.{$index}.photo_url")) {
                        if ($enseignant->photo_url && Storage::disk('public')->exists($enseignant->photo_url)) {
                            Storage::disk('public')->delete($enseignant->photo_url);
                        }
                        $photo = $request->file("enseignants.{$index}.photo_url");
                        $updateData['photo_url'] = $this->uploadPhotoEnseignant($photo);
                    }

                    if (!empty($updateData)) {
                        $enseignant->update($updateData);
                    }
                    
                    $enseignant->batch_id = $batchId;
                    $enseignant->save();
                    
                    $updatedCount++;

                    Log::info('Enseignant mis à jour', [
                        'enseignant_id' => $enseignant->id,
                        'nom' => $enseignant->nom_complet,
                        'batch_id' => $enseignant->batch_id,
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour l'enseignant ID {$enseignantData['id']}: " . $e->getMessage();
                    Log::error('Erreur mise à jour enseignant', [
                        'enseignant_id' => $enseignantData['id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($updatedCount === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun enseignant n\'a pu être mis à jour',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $message = "$updatedCount enseignant(s) mis à jour avec succès!";
            if (count($errors) > 0) {
                $message .= " (" . count($errors) . " erreur(s))";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.enseignants.multiple.update.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'updated' => $updatedCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique mise à jour multiple enseignants', [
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
    public function updateSpeed(Enseignant $enseignant, Request $req): JsonResponse
    {
        if ($enseignant->statut !== 'actif') {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Impossible de modifier un enseignant archivé'
            ], 403);
        }
        
        foreach ($req->all() as $key => $value) {
            $enseignant->update([
                $key => $value
            ]);
        }

        return response()->json([
            'isSuccess' => true,
            'data' => $req->all()
        ]);
    }

    /**
     * Afficher un enseignant
     */
    public function show($id)
    {
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $enseignant = Enseignant::with([
            'etablissement',
            'annee_scolaire',
            'devise',
            'utilisateur',
            'utilisateur.personne',
            'enseignant_absences'
        ])->findOrFail($id);
        
        $photoPath = $enseignant->photo_url ? Storage::url($enseignant->photo_url) : null;
        
        $enseignantData = [
            'id' => $enseignant->id,
            'nom_complet' => $enseignant->nom_complet,
            'sexe' => $enseignant->sexe,
            'date_naissance' => $enseignant->date_naissance,
            'telephone' => $enseignant->telephone,
            'email' => $enseignant->email,
            'adresse' => $enseignant->adresse,
            'contact_urgence_nom' => $enseignant->contact_urgence_nom,
            'contact_urgence_tel' => $enseignant->contact_urgence_tel,
            'matricule' => $enseignant->matricule,
            'diplome' => $enseignant->diplome,
            'specialite' => $enseignant->specialite,
            'date_embauche' => $enseignant->date_embauche,
            'type_contrat' => $enseignant->type_contrat,
            'salaire_base' => $enseignant->salaire_base,
            'devise' => $enseignant->devise->code ?? 'FC',
            'mode_paiement' => $enseignant->mode_paiement,
            'lieu_naissance' => $enseignant->lieu_naissance,
            'nationalite' => $enseignant->nationalite,
            'observations' => $enseignant->observations,
            'photo_url' => $photoPath,
            'statut' => $enseignant->statut,
            'etablissement' => $enseignant->etablissement->nom ?? '',
            'annee_scolaire' => $enseignant->annee_scolaire->annee ?? '',
            'utilisateur' => $enseignant->utilisateur ? [
                'username' => $enseignant->utilisateur->username,
                'email' => $enseignant->utilisateur->email,
                'actif' => $enseignant->utilisateur->actif,
                'date_creation' => $enseignant->utilisateur->date_creation
            ] : null,
            'absences_count' => $enseignant->enseignant_absences->count()
        ];
        
        $batchId = 'ENSEIGNANT-' . $enseignant->id . '-' . ($enseignant->batch_id ?? strtoupper(substr(md5($enseignant->id . time()), 0, 7)));
        
        return view('components.enseignants/Enseignant-infos-modal', compact('enseignantData', 'batchId'));
    }

    /**
     * Récupérer les détails d'un enseignant pour le modal AJAX
     */
    public function details($id): JsonResponse
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $enseignant = Enseignant::with([
                'etablissement',
                'annee_scolaire',
                'devise',
                'utilisateur'
            ])->findOrFail($id);
            
            $data = [
                'id' => $enseignant->id,
                'nom_complet' => $enseignant->nom_complet,
                'matricule' => $enseignant->matricule,
                'sexe' => $enseignant->sexe,
                'date_naissance' => $enseignant->date_naissance,
                'date_naissance_formatee' => $enseignant->date_naissance ? Carbon::parse($enseignant->date_naissance)->format('d/m/Y') : null,
                'lieu_naissance' => $enseignant->lieu_naissance,
                'nationalite' => $enseignant->nationalite,
                'telephone' => $enseignant->telephone,
                'email' => $enseignant->email,
                'adresse' => $enseignant->adresse,
                'contact_urgence_nom' => $enseignant->contact_urgence_nom,
                'contact_urgence_tel' => $enseignant->contact_urgence_tel,
                'diplome' => $enseignant->diplome,
                'specialite' => $enseignant->specialite,
                'date_embauche' => $enseignant->date_embauche,
                'date_embauche_formatee' => $enseignant->date_embauche ? Carbon::parse($enseignant->date_embauche)->format('d/m/Y') : null,
                'type_contrat' => $enseignant->type_contrat,
                'salaire_base' => $enseignant->salaire_base,
                'devise' => $enseignant->devise->code ?? 'FC',
                'mode_paiement' => $enseignant->mode_paiement,
                'observations' => $enseignant->observations,
                'statut' => $enseignant->statut,
                'etablissement' => $enseignant->etablissement->nom ?? null,
                'annee_scolaire' => $enseignant->annee_scolaire->annee ?? null,
                'photo_url' => $enseignant->photo_url ? Storage::url($enseignant->photo_url) : null,
                'utilisateur' => $enseignant->utilisateur ? [
                    'username' => $enseignant->utilisateur->username,
                    'email' => $enseignant->utilisateur->email,
                    'telephone' => $enseignant->utilisateur->telephone,
                    'date_creation' => $enseignant->utilisateur->date_creation,
                    'date_creation_formatee' => $enseignant->utilisateur->date_creation ? Carbon::parse($enseignant->utilisateur->date_creation)->format('d/m/Y H:i') : null,
                ] : null,
            ];
            
            return response()->json([
                'success' => true,
                'enseignant' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement détails enseignant', [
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
    // 4. MÉTHODES D'ARCHIVAGE
    // ============================================

    /**
     * ✅ ARCHIVER un enseignant
     */
    public function archiver(Enseignant $enseignant): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $enseignant->statut = 'archive';
            $enseignant->save();
            
            if ($enseignant->utilisateur) {
                $enseignant->utilisateur->update(['actif' => false]);
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.enseignants.index')
                ->with('success', "L'enseignant {$enseignant->nom_complet} a été archivé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur archivage enseignant', [
                'enseignant_id' => $enseignant->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Erreur lors de l\'archivage: ' . $e->getMessage());
        }
    }

    /**
     * ✅ RÉACTIVER un enseignant archivé
     */
    public function reactiver(Enseignant $enseignant): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $enseignant->statut = 'actif';
            $enseignant->save();
            
            if ($enseignant->utilisateur) {
                $enseignant->utilisateur->update(['actif' => true]);
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.enseignants.index')
                ->with('success', "L'enseignant {$enseignant->nom_complet} a été réactivé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réactivation enseignant', [
                'enseignant_id' => $enseignant->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Erreur lors de la réactivation: ' . $e->getMessage());
        }
    }

    /**
     * ✅ ARCHIVAGE MULTIPLE d'enseignants
     */
    public function massArchive(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $enseignantIds = explode(',', $request->enseignant_ids);
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $enseignants = Enseignant::whereIn('id', $enseignantIds)
                ->where('statut', 'actif')
                ->get();
            
            $count = 0;
            $errors = [];
            
            foreach ($enseignants as $enseignant) {
                $enseignant->statut = 'archive';
                $enseignant->save();
                
                if ($enseignant->utilisateur) {
                    $enseignant->utilisateur->update(['actif' => false]);
                }
                $count++;
            }
            
            DB::commit();
            
            $message = "{$count} enseignant(s) archivé(s) avec succès.";
            
            return redirect()
                ->route('admin.enseignants.index')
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
     * ✅ RÉACTIVATION MULTIPLE d'enseignants
     */
    public function massReactivate(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $enseignantIds = explode(',', $request->enseignant_ids);
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $enseignants = Enseignant::whereIn('id', $enseignantIds)
                ->where('statut', 'archive')
                ->get();
            $count = 0;
            
            foreach ($enseignants as $enseignant) {
                $enseignant->statut = 'actif';
                $enseignant->save();
                
                if ($enseignant->utilisateur) {
                    $enseignant->utilisateur->update(['actif' => true]);
                }
                $count++;
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.enseignants.index')
                ->with('success', "{$count} enseignant(s) réactivé(s) avec succès.");
                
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
    public function destroy(Enseignant $enseignant): RedirectResponse
    {
        return redirect()
            ->route('admin.enseignants.index')
            ->with('error', 'La suppression directe n\'est pas autorisée. Veuillez utiliser l\'archivage.');
    }

    // ============================================
    // 5. MÉTHODES D'HISTORIQUE
    // ============================================

    /**
     * Afficher la liste des enseignants archivés (historique)
     */
    public function historique(Request $request): View
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $query = Enseignant::with(['etablissement', 'annee_scolaire', 'devise'])
            ->where('statut', 'archive')
            ->orderBy('updated_at', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom_complet', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('etablissement', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        if ($request->filled('type_contrat')) {
            $query->where('type_contrat', $request->type_contrat);
        }
        
        // ✅ FILTRE ÉTABLISSEMENT UNIQUEMENT SI FOURNI (optionnel)
        if ($request->filled('etablissement_id')) {
            $query->where('etablissement_id', $request->etablissement_id);
        }
        
        $enseignantsArchivees = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total' => Enseignant::where('statut', 'archive')->count(),
            'par_contrat' => Enseignant::where('statut', 'archive')
                ->select('type_contrat', DB::raw('count(*) as total'))
                ->groupBy('type_contrat')
                ->pluck('total', 'type_contrat'),
            'par_etablissement' => Enseignant::where('statut', 'archive')
                ->with('etablissement')
                ->select('etablissement_id', DB::raw('count(*) as total'))
                ->groupBy('etablissement_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $nom = $item->etablissement->nom ?? 'Inconnu';
                    return [$nom => $item->total];
                }),
            'par_mois' => Enseignant::where('statut', 'archive')
                ->select(DB::raw('DATE_FORMAT(updated_at, "%Y-%m") as mois'), DB::raw('count(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(6)
                ->pluck('total', 'mois'),
        ];
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $typesContrat = ['CDI', 'CDD', 'Vacataire', 'Stagiaire', 'Contractuel'];
        
        return view('components.enseignants.Hist.enseignants-historique', compact(
            'enseignantsArchivees',
            'stats',
            'etablissements',
            'academicYears',
            'typesContrat'
        ));
    }

    /**
     * Recherche d'enseignants archivés pour autocomplétion (Historique)
     */
    public function searchArchive(Request $request): JsonResponse
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // ✅ Scope s'en charge - PLUS DE FILTRE MANUEL
        $enseignants = Enseignant::with(['etablissement', 'annee_scolaire', 'utilisateur'])
            ->where('statut', 'archive')
            ->where(function($q) use ($query) {
                $q->where('nom_complet', 'like', "%{$query}%")
                  ->orWhere('matricule', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('telephone', 'like', "%{$query}%")
                  ->orWhereHas('etablissement', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%");
                  });
            })
            ->limit(20)
            ->get()
            ->map(function($enseignant) {
                return [
                    'id' => $enseignant->id,
                    'text' => $enseignant->nom_complet . ' (' . $enseignant->matricule . ')',
                    'nom_complet' => $enseignant->nom_complet,
                    'matricule' => $enseignant->matricule,
                    'email' => $enseignant->email,
                    'telephone' => $enseignant->telephone,
                    'specialite' => $enseignant->specialite,
                    'diplome' => $enseignant->diplome,
                    'etablissement' => $enseignant->etablissement->nom ?? '',
                    'a_compte' => $enseignant->utilisateur ? true : false,
                    'username' => $enseignant->utilisateur->username ?? null,
                    'statut' => $enseignant->statut,
                    'photo_url' => $enseignant->photo_url ? Storage::url($enseignant->photo_url) : null,
                ];
            });
        
        return response()->json($enseignants);
    }

    // ============================================
    // 6. MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Dupliquer un enseignant
     */
    public function duplicate($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $enseignant = Enseignant::findOrFail($id);
            
            if ($enseignant->statut !== 'actif') {
                return redirect()->back()
                    ->with('error', 'Impossible de dupliquer un enseignant archivé.');
            }
            
            $newEnseignant = $enseignant->replicate();
            $newEnseignant->nom_complet = $enseignant->nom_complet . ' (Copie)';
            $newEnseignant->matricule = $this->generateMatricule([
                'nom_complet' => $newEnseignant->nom_complet
            ]);
            $newEnseignant->email = $this->generateUniqueEmail($enseignant->email);
            $newEnseignant->save();
            
            $this->createUserAccount($newEnseignant, $newEnseignant->email);
            
            DB::commit();
            
            return redirect()
                ->route('admin.enseignants.index')
                ->with('success', 'Enseignant dupliqué avec succès! Un compte utilisateur a été créé.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur duplication', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la duplication: ' . $e->getMessage());
        }
    }

    /**
     * Générer un email unique
     */
    private function generateUniqueEmail(?string $originalEmail): ?string
    {
        if (!$originalEmail) {
            return null;
        }
        
        $parts = explode('@', $originalEmail);
        $name = $parts[0];
        $domain = $parts[1];
        
        $newEmail = $name . '.copie@' . $domain;
        $counter = 1;
        
        while (Enseignant::where('email', $newEmail)->exists()) {
            $newEmail = $name . '.copie' . $counter . '@' . $domain;
            $counter++;
        }
        
        return $newEmail;
    }

    /**
     * Exporter les enseignants en CSV
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
        $query = Enseignant::with(['etablissement', 'annee_scolaire', 'devise', 'utilisateur'])
            ->where('statut', '!=', 'archive')
            ->orderBy('nom_complet');
        
        $enseignants = $query->get();
        
        if ($format === 'csv') {
            $filename = 'enseignants-' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];
            
            $callback = function() use ($enseignants) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                
                fputcsv($file, [
                    'ID', 'Matricule', 'Nom complet', 'Sexe', 'Date naissance',
                    'Téléphone', 'Email', 'Adresse', 'Diplôme', 'Spécialité',
                    'Date embauche', 'Type contrat', 'Salaire', 'Devise',
                    'Mode paiement', 'Établissement', 'Année scolaire', 
                    'Compte utilisateur', 'Username', 'Statut', 'Date création'
                ]);
                
                foreach ($enseignants as $enseignant) {
                    fputcsv($file, [
                        $enseignant->id,
                        $enseignant->matricule,
                        $enseignant->nom_complet,
                        $enseignant->sexe,
                        $enseignant->date_naissance->format('d/m/Y'),
                        $enseignant->telephone,
                        $enseignant->email,
                        $enseignant->adresse,
                        $enseignant->diplome,
                        $enseignant->specialite,
                        $enseignant->date_embauche->format('d/m/Y'),
                        $enseignant->type_contrat,
                        $enseignant->salaire_base,
                        $enseignant->devise->code ?? 'FC',
                        $enseignant->mode_paiement,
                        $enseignant->etablissement->nom ?? '',
                        $enseignant->annee_scolaire->annee ?? '',
                        $enseignant->utilisateur ? 'Oui' : 'Non',
                        $enseignant->utilisateur->username ?? '',
                        $enseignant->statut_libelle ?? $enseignant->statut,
                        $enseignant->created_at->format('d/m/Y')
                    ]);
                }
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        $pdf = Pdf::loadView('pdf.enseignants-export', [
            'enseignants' => $enseignants,
            'date' => now()->format('d/m/Y')
        ]);
        
        return $pdf->download('enseignants-' . date('Y-m-d') . '.pdf');
    }

/**
 * Page de succès pour création multiple
 */
public function multipleSuccess($batchId): RedirectResponse
{
    return redirect()
        ->route('admin.enseignants.index')
        ->with('success', 'Enseignant(s) créé(s) avec succès ! Les comptes utilisateurs ont été automatiquement créés.');
}

    /**
     * Page de succès pour mise à jour multiple
     */
    public function multipleUpdateSuccess($batchId): RedirectResponse
    {
        $count = Enseignant::where('batch_id', $batchId)->count();
        return redirect()
            ->route('admin.enseignants.index')
            ->with('success', "$count enseignant(s) mis à jour avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    /**
     * ✅ GÉNÉRER UN MOT DE PASSE PAR DÉFAUT
     */
    public static function getDefaultPassword(): string
    {
        return self::DEFAULT_PASSWORD;
    }

    /**
     * ✅ RÉINITIALISER LE MOT DE PASSE D'UN ENSEIGNANT
     */
    public function resetPassword($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge
            $enseignant = Enseignant::with('utilisateur')->findOrFail($id);
            
            if (!$enseignant->utilisateur) {
                return redirect()->back()
                    ->with('error', 'Cet enseignant n\'a pas de compte utilisateur.');
            }
            
            $enseignant->utilisateur->password_hash = Hash::make(self::DEFAULT_PASSWORD);
            $enseignant->utilisateur->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.enseignants.index', $enseignant->id)
                ->with('success', "Le mot de passe de l'enseignant {$enseignant->nom_complet} a été réinitialisé avec succès. Nouveau mot de passe: " . self::DEFAULT_PASSWORD);
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réinitialisation mot de passe', [
                'enseignant_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la réinitialisation: ' . $e->getMessage());
        }
    }
        /**
     * Obtenir la liste des enseignants pour les selects
     */
    public function getListe()
    {
        $enseignants = Enseignant::where('statut', 'actif')
            ->orderBy('nom_complet')
            ->get(['id', 'nom_complet']);
        
        return response()->json($enseignants);
    }
}