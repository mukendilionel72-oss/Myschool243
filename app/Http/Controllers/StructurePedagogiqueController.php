<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\NiveauxScolaire;
use App\Models\Option;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\Etablissement;

class StructurePedagogiqueController extends Controller
{
    /**
     * Génère un code à partir du nom (ex: "Première primaire" -> "Prem-pri")
     */
    private function genererCode($nom)
    {
        $nom = trim($nom);
        
        // Supprimer les accents
        $nom = strtr($nom, [
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'à' => 'a', 'â' => 'a', 'ä' => 'a',
            'î' => 'i', 'ï' => 'i',
            'ô' => 'o', 'ö' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c'
        ]);
        
        $mots = explode(' ', $nom);
        
        if (count($mots) == 1) {
            return strtolower(substr($mots[0], 0, 6));
        }
        
        $premier = substr($mots[0], 0, 4);
        $deuxieme = isset($mots[1]) ? substr($mots[1], 0, 3) : '';
        
        return strtolower($premier . '-' . $deuxieme);
    }

    /**
     * Vérifie si l'utilisateur est super admin
     */
    private function estSuperAdmin()
    {
        $user = Auth::user();
        return $user && $user->role && $user->role->code_role === 'SUPER_ADMIN';
    }

    /**
     * Calcule le prochain ordre disponible pour un établissement
     */
    private function calculerProchainOrdre($etablissementId, $categorie = null)
    {
        $query = NiveauxScolaire::where('etablissement_id', $etablissementId);
        
        if ($categorie) {
            $query->where('categorie', $categorie);
        }
        
        $maxOrdre = $query->max('ordre');
        
        return $maxOrdre ? $maxOrdre + 10 : 10;
    }

    /**
     * Affiche la liste des niveaux, options et sections
     */
    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'niveaux');
        $user = Auth::user();
        $estSuperAdmin = $this->estSuperAdmin();
        
        // Établissements pour les filtres
        if ($estSuperAdmin) {
            $etablissements = Etablissement::where('active', true)
                ->orderBy('nom')
                ->get();
        } else {
            $etablissements = Etablissement::where('active', true)
                ->where('id', $user->personne->etablissement_id)
                ->orderBy('nom')
                ->get();
        }
        
        // Données pour les niveaux
        $niveauxQuery = NiveauxScolaire::with(['etablissement', 'classes'])
            ->withCount('classes')
            ->orderBy('ordre')
            ->orderBy('nom');
        
        if ($request->filled('search_niveaux')) {
            $search = $request->search_niveaux;
            $niveauxQuery->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('categorie', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('categorie')) {
            $niveauxQuery->where('categorie', $request->categorie);
        }
        
        if ($estSuperAdmin && $request->filled('etablissement_id')) {
            $niveauxQuery->where('etablissement_id', $request->etablissement_id);
        }
        
        $niveaux = $niveauxQuery->paginate(15, ['*'], 'niveaux_page')->withQueryString();
        
        // Données pour les sections
        $sectionsQuery = Section::with(['etablissement', 'options'])
            ->withCount('options')
            ->orderBy('nom_section');
        
        if ($request->filled('search_sections')) {
            $search = $request->search_sections;
            $sectionsQuery->where(function($q) use ($search) {
                $q->where('nom_section', 'like', "%{$search}%")
                  ->orWhere('code_section', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        if ($estSuperAdmin && $request->filled('etablissement_id')) {
            $sectionsQuery->where('etablissement_id', $request->etablissement_id);
        }
        
        $sections = $sectionsQuery->paginate(15, ['*'], 'sections_page')->withQueryString();
        
        // Données pour les options
        $optionsQuery = Option::with(['etablissement', 'section'])
            ->withCount('classes')
            ->withCount('matieres')
            ->orderBy('nom_option');
        
        if ($request->filled('search_options')) {
            $search = $request->search_options;
            $optionsQuery->where(function($q) use ($search) {
                $q->where('nom_option', 'like', "%{$search}%")
                  ->orWhere('code_option', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('section_id')) {
            $optionsQuery->where('section_id', $request->section_id);
        }
        
        if ($estSuperAdmin && $request->filled('etablissement_id')) {
            $optionsQuery->where('etablissement_id', $request->etablissement_id);
        }
        
        $options = $optionsQuery->paginate(15, ['*'], 'options_page')->withQueryString();
        
        // Données pour les filtres
        $categories = [
            NiveauxScolaire::CATEGORIE_MATERNELLE => 'Maternelle',
            NiveauxScolaire::CATEGORIE_PRIMAIRE => 'Primaire',
            NiveauxScolaire::CATEGORIE_SECONDAIRE => 'Secondaire',
            NiveauxScolaire::CATEGORIE_SUPERIEUR => 'Supérieur',
        ];
        
        $sectionsList = Section::orderBy('nom_section')->get();
        
        // Statistiques
        $stats = [
            'niveaux' => NiveauxScolaire::count(),
            'sections' => Section::count(),
            'options' => Option::count(),
            'categories' => NiveauxScolaire::select('categorie', DB::raw('count(*) as total'))
                ->groupBy('categorie')
                ->get()
                ->pluck('total', 'categorie')
                ->toArray(),
        ];
        
        return view('components.Niv-Op-Sec.index', compact(
            'activeTab',
            'niveaux',
            'sections',
            'options',
            'categories',
            'sectionsList',
            'stats',
            'etablissements'
        ));
    }

    // ============================================
    // CRUD NIVEAUX SCOLAIRES
    // ============================================

    /**
     * Crée un nouveau niveau scolaire
     */
    public function storeNiveau(Request $request)
    {
        $user = Auth::user();
        $estSuperAdmin = $this->estSuperAdmin();
        
        // Déterminer l'établissement
        if ($estSuperAdmin) {
            $request->validate(['etablissement_id' => 'required|exists:etablissements,id']);
            $etablissementId = $request->etablissement_id;
        } else {
            $etablissementId = $user->personne->etablissement_id;
            
            if (!$etablissementId) {
                return redirect()
                    ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                    ->with('error', 'Votre compte n\'est pas lié à un établissement');
            }
            
            if ($request->has('etablissement_id') && $request->etablissement_id != $etablissementId) {
                Log::critical('Tentative de hack - Changement d\'établissement', [
                    'user_id' => $user->id,
                    'ip' => $request->ip()
                ]);
                
                return redirect()
                    ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                    ->with('error', 'Tentative non autorisée');
            }
        }
        
        // Validation
        $rules = [
            'code' => 'required|string|max:10|unique:niveaux_scolaires,code,NULL,id,etablissement_id,' . $etablissementId,
            'nom' => 'required|string|max:50',
            'ordre' => 'required|integer|min:1',
            'categorie' => 'required|in:' . implode(',', array_keys(NiveauxScolaire::CATEGORIES)),
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $data = $request->all();
            $data['etablissement_id'] = $etablissementId;
            
            NiveauxScolaire::create($data);

            Log::info('Niveau scolaire créé', [
                'user_id' => Auth::id(),
                'etablissement_id' => $etablissementId
            ]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                ->with('success', 'Niveau scolaire créé avec succès');

        } catch (\Exception $e) {
            Log::error('Erreur création niveau scolaire', ['error' => $e->getMessage()]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                ->with('error', 'Erreur lors de la création');
        }
    }

    /**
     * Modifie un niveau scolaire
     */
    public function updateNiveau(Request $request, $id)
    {
        $niveau = NiveauxScolaire::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:10|unique:niveaux_scolaires,code,' . $id . ',id,etablissement_id,' . $niveau->etablissement_id,
            'nom' => 'required|string|max:50',
            'ordre' => 'required|integer|min:1',
            'categorie' => 'required|in:' . implode(',', array_keys(NiveauxScolaire::CATEGORIES)),
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $niveau->update($request->all());

            Log::info('Niveau scolaire mis à jour', [
                'id' => $niveau->id,
                'user_id' => Auth::id()
            ]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                ->with('success', 'Niveau scolaire mis à jour avec succès');

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour niveau scolaire', ['error' => $e->getMessage()]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                ->with('error', 'Erreur lors de la mise à jour');
        }
    }

    /**
     * Supprime un niveau scolaire
     */
    public function destroyNiveau($id)
    {
        $niveau = NiveauxScolaire::findOrFail($id);

        if ($niveau->classes()->exists() || $niveau->matieres()->exists()) {
            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                ->with('error', 'Impossible de supprimer ce niveau car il est utilisé');
        }

        try {
            $niveau->delete();

            Log::info('Niveau scolaire supprimé', [
                'id' => $id,
                'user_id' => Auth::id()
            ]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                ->with('success', 'Niveau scolaire supprimé avec succès');

        } catch (\Exception $e) {
            Log::error('Erreur suppression niveau scolaire', ['error' => $e->getMessage()]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'niveaux'])
                ->with('error', 'Erreur lors de la suppression');
        }
    }

    // ============================================
    // CRUD SECTIONS
    // ============================================

    /**
     * Crée une nouvelle section
     */
    public function storeSection(Request $request)
    {
        $user = Auth::user();
        $estSuperAdmin = $this->estSuperAdmin();
        
        // Déterminer l'établissement
        if ($estSuperAdmin) {
            $request->validate(['etablissement_id' => 'required|exists:etablissements,id']);
            $etablissementId = $request->etablissement_id;
        } else {
            $etablissementId = $user->personne->etablissement_id;
            
            if (!$etablissementId) {
                return redirect()
                    ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                    ->with('error', 'Votre compte n\'est pas lié à un établissement');
            }
            
            if ($request->has('etablissement_id') && $request->etablissement_id != $etablissementId) {
                Log::critical('Tentative de hack', ['user_id' => $user->id]);
                
                return redirect()
                    ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                    ->with('error', 'Tentative non autorisée');
            }
        }
        
        // Validation
        $rules = [
            'code_section' => 'required|string|max:10|unique:sections,code_section,NULL,id,etablissement_id,' . $etablissementId,
            'nom_section' => 'required|string|max:100',
            'description' => 'nullable|string',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $data = $request->all();
            $data['etablissement_id'] = $etablissementId;
            
            Section::create($data);

            Log::info('Section créée', [
                'user_id' => Auth::id(),
                'etablissement_id' => $etablissementId
            ]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                ->with('success', 'Section créée avec succès');

        } catch (\Exception $e) {
            Log::error('Erreur création section', ['error' => $e->getMessage()]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                ->with('error', 'Erreur lors de la création');
        }
    }

    /**
     * Modifie une section
     */
    public function updateSection(Request $request, $id)
    {
        $section = Section::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'code_section' => 'required|string|max:10|unique:sections,code_section,' . $id . ',id,etablissement_id,' . $section->etablissement_id,
            'nom_section' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $section->update($request->all());

            Log::info('Section mise à jour', [
                'id' => $section->id,
                'user_id' => Auth::id()
            ]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                ->with('success', 'Section mise à jour avec succès');

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour section', ['error' => $e->getMessage()]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                ->with('error', 'Erreur lors de la mise à jour');
        }
    }

    /**
     * Supprime une section
     */
    public function destroySection($id)
    {
        $section = Section::findOrFail($id);

        if ($section->options()->exists() || $section->classes()->exists()) {
            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                ->with('error', 'Impossible de supprimer cette section car elle est utilisée');
        }

        try {
            $section->delete();

            Log::info('Section supprimée', [
                'id' => $id,
                'user_id' => Auth::id()
            ]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                ->with('success', 'Section supprimée avec succès');

        } catch (\Exception $e) {
            Log::error('Erreur suppression section', ['error' => $e->getMessage()]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'sections'])
                ->with('error', 'Erreur lors de la suppression');
        }
    }

    // ============================================
    // CRUD OPTIONS
    // ============================================

    /**
     * Crée une nouvelle option
     */
    public function storeOption(Request $request)
    {
        $user = Auth::user();
        $estSuperAdmin = $this->estSuperAdmin();
        
        // Déterminer l'établissement
        if ($estSuperAdmin) {
            $request->validate(['etablissement_id' => 'required|exists:etablissements,id']);
            $etablissementId = $request->etablissement_id;
        } else {
            $etablissementId = $user->personne->etablissement_id;
            
            if (!$etablissementId) {
                return redirect()
                    ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                    ->with('error', 'Votre compte n\'est pas lié à un établissement');
            }
            
            if ($request->has('etablissement_id') && $request->etablissement_id != $etablissementId) {
                Log::critical('Tentative de hack', ['user_id' => $user->id]);
                
                return redirect()
                    ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                    ->with('error', 'Tentative non autorisée');
            }
        }
        
        // Validation
        $rules = [
            'code_option' => 'required|string|max:10|unique:options,code_option,NULL,id,etablissement_id,' . $etablissementId,
            'nom_option' => 'required|string|max:100',
            'description' => 'nullable|string',
            'section_id' => 'required|exists:sections,id',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $data = $request->all();
            $data['etablissement_id'] = $etablissementId;
            
            Option::create($data);

            Log::info('Option créée', [
                'user_id' => Auth::id(),
                'etablissement_id' => $etablissementId
            ]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                ->with('success', 'Option créée avec succès');

        } catch (\Exception $e) {
            Log::error('Erreur création option', ['error' => $e->getMessage()]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                ->with('error', 'Erreur lors de la création');
        }
    }

    /**
     * Modifie une option
     */
    public function updateOption(Request $request, $id)
    {
        $option = Option::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'code_option' => 'required|string|max:10|unique:options,code_option,' . $id . ',id,etablissement_id,' . $option->etablissement_id,
            'nom_option' => 'required|string|max:100',
            'description' => 'nullable|string',
            'section_id' => 'required|exists:sections,id',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $option->update($request->all());

            Log::info('Option mise à jour', [
                'id' => $option->id,
                'user_id' => Auth::id()
            ]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                ->with('success', 'Option mise à jour avec succès');

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour option', ['error' => $e->getMessage()]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                ->with('error', 'Erreur lors de la mise à jour');
        }
    }

    /**
     * Supprime une option
     */
    public function destroyOption($id)
    {
        $option = Option::findOrFail($id);

        if ($option->classes()->exists() || $option->matieres()->exists()) {
            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                ->with('error', 'Impossible de supprimer cette option car elle est utilisée');
        }

        try {
            $option->delete();

            Log::info('Option supprimée', [
                'id' => $id,
                'user_id' => Auth::id()
            ]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                ->with('success', 'Option supprimée avec succès');

        } catch (\Exception $e) {
            Log::error('Erreur suppression option', ['error' => $e->getMessage()]);

            return redirect()
                ->route('admin.structure-pedagogique.index', ['tab' => 'options'])
                ->with('error', 'Erreur lors de la suppression');
        }
    }

    // ============================================
    // API POUR LES SÉLECTS DYNAMIQUES
    // ============================================

    /**
     * Retourne les options d'une section (pour select dynamique)
     */
    public function getOptionsBySection($sectionId)
    {
        $options = Option::where('section_id', $sectionId)
            ->where('active', true)
            ->orderBy('nom_option')
            ->get(['id', 'code_option', 'nom_option']);

        return response()->json($options);
    }

    /**
     * Retourne toutes les sections (pour select)
     */
    public function getSections()
    {
        $sections = Section::orderBy('nom_section')
            ->get(['id', 'code_section', 'nom_section']);

        return response()->json($sections);
    }

    /**
     * Retourne tous les niveaux (pour select)
     */
    public function getNiveaux()
    {
        $niveaux = NiveauxScolaire::orderBy('ordre')
            ->orderBy('nom')
            ->get(['id', 'code', 'nom', 'categorie']);

        return response()->json($niveaux);
    }

    /**
     * Génère un code à partir du nom (API)
     */
    public function genererCodeDepuisNom(Request $request)
    {
        $nom = $request->get('nom');
        
        if (!$nom) {
            return response()->json(['code' => '']);
        }
        
        $code = $this->genererCode($nom);
        
        return response()->json(['code' => $code]);
    }

    /**
     * Retourne le prochain ordre disponible
     */
    public function getProchainOrdre(Request $request)
    {
        $user = Auth::user();
        $estSuperAdmin = $this->estSuperAdmin();
        
        $etablissementId = $estSuperAdmin 
            ? $request->get('etablissement_id') 
            : $user->personne->etablissement_id;
        
        $categorie = $request->get('categorie');
        
        $ordre = $this->calculerProchainOrdre($etablissementId, $categorie);
        
        return response()->json(['ordre' => $ordre]);
    }

    /**
     * Retourne les statistiques globales
     */
    public function getStats()
    {
        $stats = [
            'niveaux' => NiveauxScolaire::count(),
            'sections' => Section::count(),
            'options' => Option::count(),
            'niveaux_par_categorie' => NiveauxScolaire::select('categorie', DB::raw('count(*) as total'))
                ->groupBy('categorie')
                ->get(),
            'options_par_section' => Option::with('section')
                ->select('section_id', DB::raw('count(*) as total'))
                ->groupBy('section_id')
                ->get()
                ->map(function($item) {
                    return [
                        'section' => $item->section->nom_section ?? 'Inconnue',
                        'total' => $item->total
                    ];
                }),
        ];

        return response()->json($stats);
    }
}