<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Personne;
use App\Models\Inscription;
use App\Models\Parents;
use App\Models\ParentEleve;
use App\Models\Classe;
use App\Models\AnneesScolaire;
use App\Models\Etablissement;
use App\Models\Role;
use App\Models\Utilisateur;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\EleveFormRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class EleveController extends Controller
{
    const PHOTO_ELEVE_DIR = 'inscriptions/eleves/';

    /**
     * Afficher la liste des élèves
     */
    public function index(Request $request): View
    {
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $query = Eleve::with(['personne', 'class', 'inscription']);
        
        if (!$request->filled('statut')) {
            $query->where('statut', '!=', 'archive');
        }
        
        if ($request->filled('search')) {
            $query->recherche($request->search);
        }
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('regime')) {
            $query->where('regime', $request->regime);
        }
        
        if ($request->filled('classe_id')) {
            $query->where('classe_actuelle_id', $request->classe_id);
        }
        
        if ($request->filled('sort_by') && $request->filled('sort_dir')) {
            $query->trierPar($request->sort_by, $request->sort_dir);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        
        $eleves = $query->paginate(5)->withQueryString();
        
        $stats = [
            'total' => Eleve::where('statut', '!=', 'archive')->count(),
            'actifs' => Eleve::where('statut', 'actif')->count(),
            'archives' => Eleve::where('statut', 'archive')->count(),
            'classes' => Eleve::where('statut', '!=', 'archive')
                ->select('classe_actuelle_id')
                ->with('class')
                ->distinct()
                ->get()
                ->pluck('class.nom', 'classe_actuelle_id')
                ->filter()
        ];
        
        return view('components.Students-Liste-page', [
            'eleves' => $eleves,
            'stats' => $stats,
            'searchTerm' => $request->search,
            'sortBy' => $request->sort_by ?? 'created_at',
            'sortDir' => $request->sort_dir ?? 'desc'
        ]);
    }

    /**
     * Autocomplétion pour la recherche d'élèves
     */
    public function autocomplete(Request $request): JsonResponse
    {
        $term = $request->get('q', '');
        
        if (strlen($term) < 2) {
            return response()->json([]);
        }
        
        // ✅ PLUS DE FILTRE MANUEL
        $eleves = Eleve::with(['personne', 'class', 'inscription'])
            ->recherche($term)
            ->where('statut', '!=', 'archive')
            ->limit(10)
            ->get()
            ->map(function ($eleve) {
                return [
                    'id' => $eleve->id,
                    'matricule' => $eleve->matricule,
                    'nom' => $eleve->nom_complet,
                    'classe' => $eleve->classe_formatee,
                    'statut' => $eleve->statut,
                    'statut_libelle' => $eleve->statut_libelle,
                    'statut_couleur' => $eleve->statut_couleur,
                    'photo' => $eleve->photo,
                    'initiale' => $eleve->initiale,
                ];
            });
        
        return response()->json($eleves);
    }

    /**
     * Filtres rapides
     */
    public function quickFilter(Request $request): JsonResponse
    {
        $query = Eleve::with(['personne', 'class', 'inscription']);
        
        if (!$request->filled('statut') || $request->statut !== 'archive') {
            $query->where('statut', '!=', 'archive');
        }
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('regime')) {
            $query->where('regime', $request->regime);
        }
        
        if ($request->filled('classe_id')) {
            $query->where('classe_actuelle_id', $request->classe_id);
        }
        
        $eleves = $query->limit(50)->get()->map(function ($eleve) {
            return [
                'id' => $eleve->id,
                'nom' => $eleve->nom_complet,
                'matricule' => $eleve->matricule,
                'classe' => $eleve->classe_formatee
            ];
        });
        
        return response()->json([
            'total' => $query->count(),
            'eleves' => $eleves
        ]);
    }

    /**
     * Afficher les détails d'un élève
     */
    public function show($id)
    {
        // ✅ PLUS DE FILTRE MANUEL
        $eleve = Eleve::with([
            'inscription',
            'class',
            'class.niveau',
            'class.section',
            'inscription.annees_scolaire',
            'inscription.etablissement',
            'parents'
        ])->findOrFail($id);
        
        if (!$eleve->inscription) {
            return redirect()->route('admin.eleves.index')
                ->with('error', 'Cet élève n\'a pas d\'inscription associée.');
        }
        
        $photoPath = $eleve->inscription->photo_path_eleve;
        
        $inscriptionData = [
            'id' => $eleve->inscription->id,
            'nom_complet_eleve' => $eleve->inscription->nom_complet_eleve,
            'date_naissance_eleve' => $eleve->inscription->date_naissance_eleve,
            'lieu_naissance_eleve' => $eleve->inscription->lieu_naissance_eleve,
            'sexe_eleve' => $eleve->inscription->sexe_eleve,
            'nationalite_eleve' => $eleve->inscription->nationalite_eleve,
            'photo_path_eleve' => $photoPath,
            'classe_sollicitee_id' => $eleve->inscription->classe_sollicitee_id,
            'ecole_provenance' => $eleve->inscription->ecole_provenance,
            'pourcentage_provenance' => $eleve->inscription->pourcentage_provenance,
            'adresse_eleve' => $eleve->inscription->adresse_eleve,
            'telephone_urgence' => $eleve->inscription->telephone_urgence,
            'informations_sante' => $eleve->inscription->informations_sante,
            'informations_alimentation' => $eleve->inscription->informations_alimentation,
            'langue_parlee' => $eleve->inscription->langue_parlee,
            'religion' => $eleve->inscription->religion,
            'transport' => $eleve->inscription->transport,
            'contact_provenance' => $eleve->inscription->contact_provenance,
            'informations_specifiques' => $eleve->inscription->informations_specifiques,
            'classe_provenance' => $eleve->inscription->classe_provenance,
            'statut_inscription' => $eleve->inscription->statut_inscription,
            'annees_scolaire' => $eleve->inscription->annees_scolaire,
            'etablissement' => $eleve->inscription->etablissement,
            'classe' => $eleve->class ?: null
        ];
        
        $inscription = new \stdClass();
        foreach ($inscriptionData as $key => $value) {
            $inscription->{$key} = $value;
        }
        
        $inscriptions = collect([$inscription]);
        
        $parent = Parents::where('inscription_id', $eleve->inscription->id)->first();
        
        $parentData = [
            'nom' => $parent->nom_complet_parent ?? $eleve->inscription->nom_complet_parent ?? 'Non spécifié',
            'telephone' => $parent->telephone_parent ?? $eleve->inscription->telephone_parent ?? 'Non spécifié',
            'email' => $parent->email_parent ?? $eleve->inscription->email_parent ?? 'Non spécifié'
        ];
        
        $batchId = 'ELEVE-' . $eleve->id . '-' . ($eleve->inscription->batch_id ?? strtoupper(substr(md5($eleve->id . time()), 0, 7)));
        
        return view('components.inscriptions-multiple-success', compact('inscriptions', 'parentData', 'batchId'));
    }

    /**
     * Détails complets pour le modal AJAX
     */
    public function details($id)
    {
        // ✅ PLUS DE FILTRE MANUEL
        $eleve = Eleve::with([
            'personne',
            'class',
            'class.section',
            'inscription',
            'inscription.class',
            'inscription.annees_scolaire',
            'inscription.etablissement',
            'parents'
        ])->findOrFail($id);
        
        return view('components.student-details-modal', compact('eleve'));
    }

    /**
     * ✅ FORMULAIRE DE MODIFICATION D'ÉLÈVE
     */
    public function massEditForm($id): View|RedirectResponse
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL
            $eleve = Eleve::with([
                'inscription',
                'class',
                'inscription.class',
                'inscription.annees_scolaire',
                'inscription.etablissement',
                'parents.personne'
            ])->findOrFail($id);
            
            /* if ($eleve->statut !== 'actif') {
                return redirect()->route('admin.eleves.index')
                    ->with('error', 'Seuls les élèves actifs peuvent être modifiés.');
            } */
            
            $inscription = $eleve->inscription;
            if (!$inscription) {
                return redirect()->route('admin.eleves.index')
                    ->with('error', 'Cet élève n\'a pas d\'inscription associée.');
            }
            
            $parent = Parents::where('inscription_id', $inscription->id)->first();
            
            $viewData = $this->buildMassEditViewData($eleve, $inscription, $parent);
            
            return view('components.students-inscription', $viewData);
            
        } catch (\Exception $e) {
            Log::error('Erreur massEditForm', [
                'eleve_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.eleves.index')
                ->with('error', 'Erreur lors du chargement du formulaire: ' . $e->getMessage());
        }
    }

    /**
     * ✅ MÉTHODE SIMPLE ET DIRECTE POUR MODIFIER UN ÉLÈVE
     */
    public function editDirect($id)
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL
            $eleve = Eleve::with(['inscription', 'class'])->findOrFail($id);
            
            if (!$eleve->inscription) {
                return redirect()->route('admin.eleves.index')
                    ->with('error', 'Aucune inscription trouvée');
            }
            
            $data = [
                'eleve' => $eleve,
                'inscription' => $eleve->inscription,
                'classes' => Classe::where('active', true)->get(),
                'isEditMode' => true,
                'isMassEdit' => true,
                'eleve_id' => $eleve->id,
                'inscription_id' => $eleve->inscription->id,
                'nom_complet_eleve' => $eleve->inscription->nom_complet_eleve,
                'date_naissance_eleve' => $eleve->inscription->date_naissance_eleve,
                'lieu_naissance_eleve' => $eleve->inscription->lieu_naissance_eleve,
                'sexe_eleve' => $eleve->inscription->sexe_eleve,
                'classe_sollicitee_id' => $eleve->inscription->classe_sollicitee_id,
                'matricule' => $eleve->matricule,
                'disable_nom_eleve' => true,
                'disable_matricule' => true,
            ];
            
            return view('components.students-inscription', $data);
            
        } catch (\Exception $e) {
            return redirect()->route('admin.eleves.index')
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * ✅ CONSTRUCTION DES DONNÉES POUR LE FORMULAIRE D'ÉDITION
     */
    private function buildMassEditViewData(Eleve $eleve, Inscription $inscription, ?Parents $parent): array
    {
        $referenceData = $this->getReferenceData();
        $eleveData = $this->prepareEleveData($eleve, $inscription);
        $parentData = $this->prepareParentData($inscription, $parent);
        $extraInfoData = $this->prepareExtraInfoData($inscription);
        $configData = $this->prepareFormConfig($eleve, $inscription);
        
        return array_merge($referenceData, $eleveData, $parentData, $extraInfoData, $configData);
    }

    /**
     * ✅ RÉCUPÉRER LES DONNÉES DE RÉFÉRENCE
     */
    private function getReferenceData(): array
    {
        return [
            'classes' => Classe::where('active', true)->orderBy('nom')->get(),
            'academicYears' => AnneesScolaire::orderBy('date_debut', 'desc')->get(),
            'currentAcademicYear' => AnneesScolaire::where('statut', 'en_cours')->first(),
            'etablissements' => Etablissement::where('active', true)->orderBy('nom')->get(),
        ];
    }

    /**
     * ✅ PRÉPARER LES DONNÉES DE L'ÉLÈVE
     */
    private function prepareEleveData(Eleve $eleve, Inscription $inscription): array
    {
        return [
            'nom_complet_eleve' => $inscription->nom_complet_eleve,
            'date_naissance_eleve' => $inscription->date_naissance_eleve,
            'lieu_naissance_eleve' => $inscription->lieu_naissance_eleve,
            'sexe_eleve' => $inscription->sexe_eleve,
            'nationalite_eleve' => $inscription->nationalite_eleve ?? 'Congolaise',
            'adresse_eleve' => $inscription->adresse_eleve,
            'telephone_urgence' => $inscription->telephone_urgence,
            'classe_sollicitee_id' => $inscription->classe_sollicitee_id,
            'ecole_provenance' => $inscription->ecole_provenance,
            'classe_provenance' => $inscription->classe_provenance,
            'pourcentage_provenance' => $inscription->pourcentage_provenance,
            'contact_provenance' => $inscription->contact_provenance,
            'informations_sante' => $inscription->informations_sante,
            'informations_alimentation' => $inscription->informations_alimentation,
            'langue_parlee' => $inscription->langue_parlee,
            'religion' => $inscription->religion,
            'transport' => $inscription->transport,
            'informations_specifiques' => $inscription->informations_specifiques,
            'photo_path_eleve' => $inscription->photo_path_eleve,
            'matricule' => $eleve->matricule,
            'eleve_id' => $eleve->id,
            'inscription_id' => $inscription->id,
        ];
    }

    /**
     * ✅ PRÉPARER LES DONNÉES DU PARENT
     */
    private function prepareParentData(Inscription $inscription, ?Parents $parent): array
    {
        $parentData = [
            'parent_nom_complet' => '',
            'parent_telephone' => '',
            'parent_email' => '',
            'parent_type' => 'tuteur',
            'parent_lien_legal' => 'tuteur',
            'parent_profession' => '',
            'parent_adresse' => '',
            'parent_sexe' => 'M',
            'demandeur_nom_complet' => '',
            'demandeur_telephone' => '',
            'demandeur_email' => '',
            'demandeur_lien_legal' => 'tuteur',
            'demandeur_profession' => '',
        ];

        if ($parent) {
            $parentData['parent_nom_complet'] = $parent->nom_complet_parent ?? '';
            $parentData['parent_telephone'] = $parent->telephone_parent ?? '';
            $parentData['parent_email'] = $parent->email_parent ?? '';
            $parentData['parent_type'] = $parent->lien_legal ?? 'tuteur';
            $parentData['parent_lien_legal'] = $parent->lien_legal ?? 'tuteur';
            $parentData['parent_profession'] = $parent->profession_parent ?? '';
            $parentData['parent_adresse'] = $parent->adresse_parent ?? '';
            $parentData['parent_sexe'] = $parent->sexe_parent ?? 'M';
            
            $parentData['demandeur_nom_complet'] = $parent->nom_complet_parent ?? '';
            $parentData['demandeur_telephone'] = $parent->telephone_parent ?? '';
            $parentData['demandeur_email'] = $parent->email_parent ?? '';
            $parentData['demandeur_lien_legal'] = $parent->lien_legal ?? 'tuteur';
            $parentData['demandeur_profession'] = $parent->profession_parent ?? '';
        } else {
            $parentData['parent_nom_complet'] = $inscription->nom_complet_parent ?? '';
            $parentData['parent_telephone'] = $inscription->telephone_parent ?? '';
            $parentData['parent_email'] = $inscription->email_parent ?? '';
            $parentData['parent_type'] = $inscription->lien_legal ?? 'tuteur';
            $parentData['parent_lien_legal'] = $inscription->lien_legal ?? 'tuteur';
            $parentData['parent_profession'] = $inscription->profession_parent ?? '';
            
            $parentData['demandeur_nom_complet'] = $inscription->nom_complet_parent ?? '';
            $parentData['demandeur_telephone'] = $inscription->telephone_parent ?? '';
            $parentData['demandeur_email'] = $inscription->email_parent ?? '';
            $parentData['demandeur_lien_legal'] = $inscription->lien_legal ?? 'tuteur';
            $parentData['demandeur_profession'] = $inscription->profession_parent ?? '';
        }

        return $parentData;
    }

    /**
     * ✅ PRÉPARER LES DONNÉES EXTRA
     */
    private function prepareExtraInfoData(Inscription $inscription): array
    {
        return [
            'extraInfoData' => [
                'informations_sante' => $inscription->informations_sante ?? '',
                'informations_alimentation' => $inscription->informations_alimentation ?? '',
                'telephone_urgence' => $inscription->telephone_urgence ?? '',
                'adresse_eleve' => $inscription->adresse_eleve ?? '',
                'langue_parlee' => $inscription->langue_parlee ?? '',
                'religion' => $inscription->religion ?? '',
                'transport' => $inscription->transport ?? '',
                'contact_provenance' => $inscription->contact_provenance ?? '',
                'informations_specifiques' => $inscription->informations_specifiques ?? '',
                'ecole_provenance' => $inscription->ecole_provenance ?? '',
                'classe_provenance' => $inscription->classe_provenance ?? '',
                'pourcentage_provenance' => $inscription->pourcentage_provenance ?? ''
            ]
        ];
    }

    /**
     * ✅ PRÉPARER LA CONFIGURATION DU FORMULAIRE
     */
    private function prepareFormConfig(Eleve $eleve, Inscription $inscription): array
    {
        return [
            'isMassEdit' => true,
            'isEditMode' => true,
            'eleve_id' => $eleve->id,
            'inscription_id' => $inscription->id,
            'studentIds' => [$eleve->id],
            'inscription' => $inscription,
            'inscriptions' => collect([$inscription]),
            'eleve' => $eleve,
            'batchId' => 'EDIT-' . strtoupper(Str::random(10)) . '-' . $eleve->id,
            'selected_annee_scolaire_id' => $inscription->annee_scolaire_id,
            'selected_etablissement_id' => $inscription->etablissement_id,
            'selected_classe_id' => $inscription->classe_sollicitee_id,
            'disable_nom_eleve' => true,
            'disable_classe' => false,
            'disable_annee_scolaire' => true,
            'disable_etablissement' => true,
            'disable_matricule' => true,
            'redirect_url' => route('admin.eleves.index'),
            'success_url' => route('admin.eleves.show', $eleve->id),
        ];
    }

    /**
     * ✅ MISE À JOUR DE L'ÉLÈVE ET DU PARENT
     */
    public function massUpdate(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            // ✅ PLUS DE FILTRE MANUEL
            $eleve = Eleve::with(['inscription'])->findOrFail($request->eleve_id);
            
            if ($eleve->statut !== 'actif') {
                return redirect()->route('admin.eleves.index')
                    ->with('error', 'Impossible de modifier un élève archivé.');
            }
            
            $inscription = $eleve->inscription;
            
            $this->updateEleveData($inscription, $request);
            $this->handleElevePhoto($inscription, $request);
            
            if ($request->classe_sollicitee_id) {
                $eleve->classe_actuelle_id = $request->classe_sollicitee_id;
                $eleve->save();
            }
            
            $this->updateOrCreateParent($inscription, $eleve, $request);
            
            DB::commit();
            
            return redirect()
                ->route('admin.eleves.show', $eleve->id)
                ->with('success', "L'élève {$inscription->nom_complet_eleve} a été modifié avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erreur massUpdate', [
                'eleve_id' => $request->eleve_id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()
                ->route('admin.eleves.index')
                ->with('error', 'Erreur lors de la modification: ' . $e->getMessage());
        }
    }

    /**
     * ✅ METTRE À JOUR LES DONNÉES DE L'ÉLÈVE DANS INSCRIPTIONS
     */
    private function updateEleveData(Inscription $inscription, Request $request): void
    {
        $inscription->date_naissance_eleve = $request->date_naissance_eleve ?? $inscription->date_naissance_eleve;
        $inscription->lieu_naissance_eleve = $request->lieu_naissance_eleve ?? $inscription->lieu_naissance_eleve;
        $inscription->sexe_eleve = $request->sexe_eleve ?? $inscription->sexe_eleve;
        $inscription->nationalite_eleve = $request->nationalite_eleve ?? $inscription->nationalite_eleve;
        $inscription->adresse_eleve = $request->adresse_eleve ?? $inscription->adresse_eleve;
        $inscription->telephone_urgence = $request->telephone_urgence ?? $inscription->telephone_urgence;
        $inscription->classe_sollicitee_id = $request->classe_sollicitee_id ?? $inscription->classe_sollicitee_id;
        $inscription->ecole_provenance = $request->ecole_provenance ?? $inscription->ecole_provenance;
        $inscription->classe_provenance = $request->classe_provenance ?? $inscription->classe_provenance;
        $inscription->pourcentage_provenance = $request->pourcentage_provenance ?? $inscription->pourcentage_provenance;
        $inscription->contact_provenance = $request->contact_provenance ?? $inscription->contact_provenance;
        $inscription->informations_sante = $request->informations_sante ?? $inscription->informations_sante;
        $inscription->informations_alimentation = $request->informations_alimentation ?? $inscription->informations_alimentation;
        $inscription->langue_parlee = $request->langue_parlee ?? $inscription->langue_parlee;
        $inscription->religion = $request->religion ?? $inscription->religion;
        $inscription->transport = $request->transport ?? $inscription->transport;
        $inscription->informations_specifiques = $request->informations_specifiques ?? $inscription->informations_specifiques;
        $inscription->nom_complet_parent = $request->parent_nom_complet ?? $request->demandeur_nom_complet ?? $inscription->nom_complet_parent;
        $inscription->telephone_parent = $request->parent_telephone ?? $request->demandeur_telephone ?? $inscription->telephone_parent;
        $inscription->email_parent = $request->parent_email ?? $request->demandeur_email ?? $inscription->email_parent;
        $inscription->lien_legal = $request->parent_type ?? $request->demandeur_lien_legal ?? $inscription->lien_legal;
        $inscription->profession_parent = $request->parent_profession ?? $request->demandeur_profession ?? $inscription->profession_parent;
        
        $inscription->save();
    }

    /**
     * ✅ GÉRER LA PHOTO DE L'ÉLÈVE
     */
    private function handleElevePhoto(Inscription $inscription, Request $request): void
    {
        if ($request->hasFile('photo_eleve')) {
            if ($inscription->photo_path_eleve && Storage::disk('public')->exists($inscription->photo_path_eleve)) {
                Storage::disk('public')->delete($inscription->photo_path_eleve);
            }
            
            $inscription->photo_path_eleve = $this->uploadPhotoEleve($request->file('photo_eleve'));
            $inscription->save();
        }
    }

    /**
     * ✅ METTRE À JOUR OU CRÉER LE PARENT
     */
    private function updateOrCreateParent(Inscription $inscription, Eleve $eleve, Request $request): void
    {
        $parent = Parents::where('inscription_id', $inscription->id)->first();
        
        $parentNom = $request->parent_nom_complet ?? $request->demandeur_nom_complet;
        $parentTelephone = $request->parent_telephone ?? $request->demandeur_telephone;
        $parentEmail = $request->parent_email ?? $request->demandeur_email;
        $parentLienLegal = $request->parent_type ?? $request->demandeur_lien_legal ?? 'tuteur';
        $parentProfession = $request->parent_profession ?? $request->demandeur_profession;
        $parentAdresse = $request->parent_adresse ?? '';
        $parentSexe = $request->parent_sexe ?? 'M';
        
        if ($parent) {
            $parent->nom_complet_parent = $parentNom ?? $parent->nom_complet_parent;
            $parent->telephone_parent = $parentTelephone ?? $parent->telephone_parent;
            $parent->email_parent = $parentEmail ?? $parent->email_parent;
            $parent->lien_legal = $parentLienLegal ?? $parent->lien_legal;
            $parent->profession_parent = $parentProfession ?? $parent->profession_parent;
            $parent->adresse_parent = $parentAdresse ?? $parent->adresse_parent;
            $parent->sexe_parent = $parentSexe ?? $parent->sexe_parent;
            $parent->save();
            
            if ($parent->personne) {
                $parent->personne->nom_complet = $parentNom ?? $parent->personne->nom_complet;
                $parent->personne->telephone1 = $parentTelephone ?? $parent->personne->telephone1;
                $parent->personne->email = $parentEmail ?? $parent->personne->email;
                $parent->personne->sexe = $parentSexe ?? $parent->personne->sexe;
                $parent->personne->save();
            }
            
        } else if ($parentNom) {
            $parentPersonne = Personne::create([
                'type' => 'parent',
                'nom_complet' => $parentNom,
                'sexe' => $parentSexe,
                'telephone1' => $parentTelephone ?? '',
                'email' => $parentEmail ?? '',
                'adresse' => $parentAdresse,
                'etablissement_id' => $inscription->etablissement_id ?? 1
            ]);
            
            $newParent = Parents::create([
                'inscription_id' => $inscription->id,
                'personne_id' => $parentPersonne->id,
                'nom_complet_parent' => $parentNom,
                'telephone_parent' => $parentTelephone ?? '',
                'email_parent' => $parentEmail ?? '',
                'lien_legal' => $parentLienLegal,
                'profession_parent' => $parentProfession ?? '',
                'adresse_parent' => $parentAdresse,
                'sexe_parent' => $parentSexe
            ]);
            
            ParentEleve::create([
                'parent_id' => $newParent->id,
                'eleve_id' => $eleve->id,
                'lien_parental' => $parentLienLegal,
                'responsable_legal' => 1,
                'autorise_recuperer' => 1
            ]);
            
            $roleParent = Role::where('code_role', 'PARENT')
                ->where('etablissement_id', $inscription->etablissement_id ?? 1)
                ->first();
            
            if ($roleParent) {
                Utilisateur::create([
                    'parent_id' => $newParent->id,
                    'personne_id' => $parentPersonne->id,
                    'username' => 'parent.' . $newParent->id,
                    'password_hash' => Hash::make('parent' . $newParent->id . 'temp123'),
                    'email' => $parentEmail,
                    'telephone' => $parentTelephone,
                    'role_id' => $roleParent->id,
                    'actif' => true,
                ]);
            }
        }
    }

    /**
     * ✅ Upload de photo d'élève
     */
    private function uploadPhotoEleve($photo): string
    {
        try {
            $directory = self::PHOTO_ELEVE_DIR;
            
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            
            $filename = 'eleve_' . Str::uuid() . '.' . $photo->getClientOriginalExtension();
            $path = $photo->storeAs($directory, $filename, 'public');
            
            Log::info('Photo élève uploadée', ['path' => $path]);
            
            return $path;
            
        } catch (\Exception $e) {
            Log::error('Erreur upload photo', [
                'error' => $e->getMessage()
            ]);
            throw new \Exception('Erreur lors de l\'upload de la photo: ' . $e->getMessage());
        }
    }

    /**
     * Archiver plusieurs élèves en masse
     */
    public function massArchive(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $studentIds = explode(',', $request->student_ids);
            // ✅ PLUS DE FILTRE MANUEL
            $eleves = Eleve::whereIn('id', $studentIds)->where('statut', 'actif')->get();
            $count = 0;
            
            foreach ($eleves as $eleve) {
                $eleve->statut = 'archive';
                $eleve->save();
                
                if ($eleve->utilisateur) {
                    $eleve->utilisateur->update(['actif' => false]);
                }
                $count++;
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.eleves.index')
                ->with('success', "{$count} élève(s) archivé(s) avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur archivage multiple', ['error' => $e->getMessage()]);
            return back()->with('error', 'Erreur lors de l\'archivage multiple: ' . $e->getMessage());
        }
    }

    /**
     * Réactiver plusieurs élèves en masse
     */
    public function massReactivate(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $studentIds = explode(',', $request->student_ids);
            // ✅ PLUS DE FILTRE MANUEL
            $eleves = Eleve::whereIn('id', $studentIds)->where('statut', 'archive')->get();
            $count = 0;
            
            foreach ($eleves as $eleve) {
                $eleve->statut = 'actif';
                $eleve->save();
                
                if ($eleve->utilisateur) {
                    $eleve->utilisateur->update(['actif' => true]);
                }
                $count++;
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.eleves.index')
                ->with('success', "{$count} élève(s) réactivé(s) avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réactivation multiple', ['error' => $e->getMessage()]);
            return back()->with('error', 'Erreur lors de la réactivation multiple: ' . $e->getMessage());
        }
    }

    /**
     * ✅ ARCHIVER un élève
     */
    public function archiver(Eleve $eleve): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $eleve->statut = 'archive';
            $eleve->save();
            
            if ($eleve->utilisateur) {
                $eleve->utilisateur->update(['actif' => false]);
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.eleves.index')
                ->with('success', "L'élève {$eleve->nom_complet} a été archivé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur archivage élève', [
                'eleve_id' => $eleve->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Erreur lors de l\'archivage: ' . $e->getMessage());
        }
    }

    /**
     * ✅ RÉACTIVER un élève archivé
     */
    public function reactiver(Eleve $eleve): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $eleve->statut = 'actif';
            $eleve->save();
            
            if ($eleve->utilisateur) {
                $eleve->utilisateur->update(['actif' => true]);
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.eleves.index')
                ->with('success', "L'élève {$eleve->nom_complet} a été réactivé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réactivation élève', [
                'eleve_id' => $eleve->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Erreur lors de la réactivation: ' . $e->getMessage());
        }
    }

    /**
     * Formulaire d'édition (ancienne méthode - conservée pour compatibilité)
     */
    public function edit($id): View
    {
        // ✅ PLUS DE FILTRE MANUEL
        $eleve = Eleve::findOrFail($id);
        return view('eleves.edit', ['eleve' => $eleve]);
    }

    /**
     * Enregistrer un nouvel élève (ancienne méthode - conservée pour compatibilité)
     */
    public function store(EleveFormRequest $req): RedirectResponse
    {
        $data = $req->validated();

        if ($req->hasFile('imageUrls')) {
            $data['imageUrls'] = json_encode($this->handleImageUpload($req->file('imageUrls')));
        }

        $eleve = Eleve::create($data);
        
        return redirect()->route('admin.students.show', ['id' => $eleve->id])
            ->with('success', 'Élève créé avec succès !');
    }

    /**
     * Mettre à jour un élève (ancienne méthode - conservée pour compatibilité)
     */
    public function update(Request $req, Eleve $eleve): RedirectResponse
    {
        $data = $req->all();

        if ($req->hasFile('imageUrls')) {
            $uploadedImages = $this->handleImageUpload($req->file('imageUrls'));
            if ($eleve->imageUrls && is_array($eleve->imageUrls)) {
                foreach ($eleve->imageUrls as $imageUrl) {
                    Storage::disk('public')->delete($imageUrl);
                }
            }
            $data['imageUrls'] = json_encode($uploadedImages);
        }

        $eleve->update($data);

        return redirect()->route('admin.students.show', ['id' => $eleve->id])
            ->with('success', 'Élève modifié avec succès !');
    }

    /**
     * Mise à jour rapide (ancienne méthode - conservée pour compatibilité)
     */
    public function updateSpeed(Eleve $eleve, Request $req): array
    {
        foreach ($req->all() as $key => $value) {
            $eleve->update([
                $key => $value
            ]);
        }

        return [
            'isSuccess' => true,
            'data' => $req->all()
        ];
    }

    /**
     * ❌ ANCIENNE MÉTHODE destroy - DÉSACTIVÉE
     */
    public function destroy(Eleve $eleve): RedirectResponse
    {
        return redirect()
            ->route('admin.eleves.index')
            ->with('error', 'La suppression directe n\'est pas autorisée. Veuillez utiliser l\'archivage.');
    }

    /**
     * Gestion de l'upload d'images (ancienne méthode - conservée pour compatibilité)
     */
    private function handleImageUpload(\Illuminate\Http\UploadedFile|array $images): string|array
    {
        if (is_array($images)) {
            $uploadedImages = [];
            foreach ($images as $image) {
                $imageName = uniqid() . '_' . $image->getClientOriginalName();
                $image->storeAs('images', $imageName, 'public');
                $uploadedImages[] = 'images/' . $imageName;
            }
            return $uploadedImages;
        } else {
            $imageName = uniqid() . '_' . $images->getClientOriginalName();
            $images->storeAs('images', $imageName, 'public');
            return 'images/' . $imageName;
        }
    }

    /**
     * Charger l'élève avec ses relations (méthode utilitaire)
     */
    private function loadEleveWithRelations(int $id): Eleve
    {
        return Eleve::with([
            'inscription',
            'personne',
            'class',
            'inscription.class',
            'inscription.annees_scolaire',
            'inscription.etablissement'
        ])->findOrFail($id);
    }

    /**
     * Rediriger avec un message d'erreur (méthode utilitaire)
     */
    private function redirectWithError(string $message): RedirectResponse
    {
        return redirect()->route('admin.eleves.index')
            ->with('error', $message);
    }
}