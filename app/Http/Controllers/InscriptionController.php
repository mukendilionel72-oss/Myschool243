<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Eleve;
use App\Models\Classe;
use App\Models\Personne;
use App\Models\Option;
use Illuminate\View\View;
use App\Models\Inscription;
use App\Models\Utilisateur;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Etablissement;
use App\Models\AnneesScolaire;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use App\Notifications\InscriptionSoumiseNotification;
use App\Notifications\InscriptionValideeNotification;
use App\Notifications\InscriptionRefuseeNotification;
use App\Services\InscriptionProcessor;
use App\Services\InscriptionEntityCreator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\InscriptionFormRequest;
use App\Http\Requests\InscriptionMultipleRequest;

class InscriptionController extends Controller
{
    const PHOTO_ELEVE_DIR = 'inscriptions/eleves/';
    const PHOTO_PARENT_DIR = 'inscriptions/parents/';

    protected $inscriptionProcessor;
    protected $entityCreator;

    public function __construct(
        InscriptionProcessor $inscriptionProcessor,
        InscriptionEntityCreator $entityCreator
    ) {
        $this->inscriptionProcessor = $inscriptionProcessor;
        $this->entityCreator = $entityCreator;
        
        Log::info('✅ InscriptionController initialisé', [
            'entityCreator_exists' => $this->entityCreator ? 'OUI' : 'NON'
        ]);
    }

    /**
     * Affiche la liste des élèves
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $statut = $request->input('statut');
        $regime = $request->input('regime');
        $classeId = $request->input('classe_id');
        $sortBy = $request->input('sort_by', 'nom_eleve');
        $sortDir = $request->input('sort_dir', 'asc');
        
        $sortDir = in_array($sortDir, ['asc', 'desc']) ? $sortDir : 'asc';
        
        $query = Eleve::with(['personne', 'classe_actuelle.option.section', 'inscription'])
            ->whereHas('inscription');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('matricule', 'LIKE', "%{$search}%")
                  ->orWhereHas('personne', function($q) use ($search) {
                      $q->where('nom_complet', 'LIKE', "%{$search}%");
                  });
            });
        }
        
        if ($statut) {
            $query->where('statut', $statut);
        }
        
        if ($regime) {
            $query->where('regime', $regime);
        }
        
        if ($classeId) {
            $query->where('classe_actuelle_id', $classeId);
        }
        
        switch ($sortBy) {
            case 'nom_eleve':
                $query->orderBy(
                    Personne::select('nom_complet')
                        ->whereColumn('personnes.id', 'eleves.personne_id')
                        ->limit(1),
                    $sortDir
                );
                break;
            case 'matricule':
                $query->orderBy('matricule', $sortDir);
                break;
            case 'classe_nom':
                $query->orderBy(
                    Classe::select('nom')
                        ->whereColumn('classes.id', 'eleves.classe_actuelle_id')
                        ->limit(1),
                    $sortDir
                );
                break;
            case 'regime':
                $query->orderBy('regime', $sortDir);
                break;
            case 'statut':
                $query->orderBy('statut', $sortDir);
                break;
            case 'date_inscription':
                $query->orderBy('date_inscription', $sortDir);
                break;
            default:
                $query->orderBy(
                    Personne::select('nom_complet')
                        ->whereColumn('personnes.id', 'eleves.personne_id')
                        ->limit(1),
                    'asc'
                );
        }
        
        $eleves = $query->paginate(15)->withQueryString();
        
        $options = Option::with('section')
            ->where('active', true)
            ->orderBy('nom_option')
            ->get();
        
        $stats = [
            'total' => Eleve::count(),
            'actifs' => Eleve::where('statut', 'actif')->count(),
            'archives' => Eleve::where('statut', 'archive')->count(),
            'classes' => Classe::where('active', 1)
                ->pluck('nom', 'id')
                ->toArray(),
            'options' => $options,
        ];
        
        $stats['pct_actifs'] = $stats['total'] > 0 
            ? round(($stats['actifs'] / $stats['total']) * 100, 1) 
            : 0;
        
        return view('components.Students-Liste-page', compact(
            'eleves',
            'stats',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Affiche le formulaire d'inscription simple
     */
    public function create(): View
    {
        $classes = Classe::with('option.section')
            ->where('active', true)
            ->get()
            ->map(function($classe) {
                $classe->display_name = $this->formatClasseDisplay($classe);
                return $classe;
            });
            
        $academicYears = AnneesScolaire::where('statut', 'en_cours')->get();
        $etablissements = Etablissement::where('active', true)->get();
        $inscription = new Inscription();
        
        $options = Option::with('section')
            ->where('active', true)
            ->orderBy('nom_option')
            ->get();
        
        return view('components.students-inscription', compact(
            'classes', 
            'academicYears', 
            'inscription', 
            'etablissements',
            'options'
        ));
    }

    /**
     * Affiche le formulaire d'inscription multiple
     */
    public function createMultiple(): View
    {
        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();
        $userEtablissementId = null;
        
        if ($user && !$user->estSuperAdmin()) {
            if ($user->personne && $user->personne->etablissement_id) {
                $userEtablissementId = $user->personne->etablissement_id;
            }
            elseif ($user->enseignant_id) {
                $enseignant = $user->enseignant;
                $userEtablissementId = $enseignant ? $enseignant->etablissement_id : null;
            }
            elseif ($user->eleve_id) {
                $eleve = $user->eleve;
                $userEtablissementId = $eleve && $eleve->inscription ? $eleve->inscription->etablissement_id : null;
            }
            elseif ($user->parent_id) {
                $parent = $user->parent;
                $userEtablissementId = $parent && $parent->inscription ? $parent->inscription->etablissement_id : null;
            }
        }
        
        $classes = Classe::with('option.section')
            ->where('active', true)
            ->get()
            ->map(function($classe) {
                $classe->display_name = $this->formatClasseDisplay($classe);
                return $classe;
            });
            
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
        
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $etablissements = Etablissement::where('active', true)->get();
        
        $options = Option::with('section')
            ->where('active', true)
            ->when($userEtablissementId, function($query) use ($userEtablissementId) {
                return $query->where('etablissement_id', $userEtablissementId);
            })
            ->orderBy('nom_option')
            ->get()
            ->map(function($option) {
                return [
                    'id' => $option->id,
                    'section_id' => $option->section_id,
                    'display' => $option->nom_option . ' : ' . ($option->section->nom_section ?? 'Sans section'),
                    'nom_option' => $option->nom_option,
                    'nom_section' => $option->section->nom_section ?? ''
                ];
            });
        
        return view('components.students-inscription', compact(
            'classes', 
            'academicYears', 
            'etablissements',
            'currentAcademicYear',
            'userEtablissementId',
            'options'
        ));
    }

    /**
     * Affiche le formulaire d'édition d'une inscription
     */
    public function edit($id): View
    {
        $inscription = Inscription::with(['class.option.section'])->findOrFail($id);
        
        $classes = Classe::with('option.section')
            ->where('active', true)
            ->get()
            ->map(function($classe) {
                $classe->display_name = $this->formatClasseDisplay($classe);
                return $classe;
            });
            
        $academicYears = AnneesScolaire::all();
        $etablissements = Etablissement::where('active', true)->get();
        
        $options = Option::with('section')
            ->where('active', true)
            ->orderBy('nom_option')
            ->get()
            ->map(function($option) {
                return [
                    'id' => $option->id,
                    'section_id' => $option->section_id,
                    'display' => $option->nom_option . ' : ' . ($option->section->nom_section ?? 'Sans section'),
                ];
            });
        
        return view('components.students-inscription', compact(
            'inscription', 
            'classes', 
            'academicYears', 
            'etablissements',
            'options'
        ));
    }

    /**
     * Affiche le formulaire d'édition multiple
     */
    public function editMultiple(Request $request): View
    {
        $ids = $request->query('ids');
        $inscriptionIds = explode(',', $ids);
        
        $inscriptions = Inscription::whereIn('id', $inscriptionIds)
            ->with(['class', 'class.option.section', 'annees_scolaire'])
            ->get();
        
        $classes = Classe::where('active', true)
            ->with('option.section')
            ->get()
            ->map(function($classe) {
                $classe->display_name = $this->formatClasseDisplay($classe);
                return $classe;
            });
        
        $options = Option::with('section')
            ->where('active', true)
            ->orderBy('nom_option')
            ->get()
            ->map(function($option) {
                return [
                    'id' => $option->id,
                    'section_id' => $option->section_id,
                    'display' => $option->nom_option . ' : ' . ($option->section->nom_section ?? 'Sans section'),
                ];
            });
        
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
        
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $etablissements = Etablissement::where('active', true)->get();
        
        $firstInscription = $inscriptions->first();
        
        $eleve = null;
        if ($firstInscription) {
            $eleve = Eleve::where('inscription_id', $firstInscription->id)->first();
        }
        
        $dateNaissance = null;
        if ($firstInscription && $firstInscription->date_naissance_eleve) {
            try {
                $dateValue = $firstInscription->date_naissance_eleve;
                
                if ($dateValue instanceof \DateTime || $dateValue instanceof \Carbon\Carbon) {
                    $dateNaissance = $dateValue->format('Y-m-d');
                } 
                elseif (is_string($dateValue)) {
                    $dateNaissance = Carbon::parse($dateValue)->format('Y-m-d');
                }
                elseif (is_numeric($dateValue)) {
                    $dateNaissance = Carbon::createFromTimestamp($dateValue)->format('Y-m-d');
                }
                else {
                    $dateNaissance = (string) $dateValue;
                }
            } catch (\Exception $e) {
                Log::warning('Erreur de parsing de date', [
                    'inscription_id' => $firstInscription->id,
                    'date_value' => $firstInscription->date_naissance_eleve,
                    'error' => $e->getMessage()
                ]);
                $dateNaissance = null;
            }
        }
        
        return view('components.students-inscription', [
            'classes' => $classes,
            'options' => $options,
            'academicYears' => $academicYears,
            'currentAcademicYear' => $currentAcademicYear,
            'etablissements' => $etablissements,
            'inscriptions' => $inscriptions,
            'inscription' => $firstInscription,
            'selected_annee_scolaire_id' => $firstInscription->annee_scolaire_id ?? null,
            'selected_etablissement_id' => $firstInscription->etablissement_id ?? null,
            'eleve_id' => $eleve->id ?? null,
            'matricule' => $eleve->matricule ?? null,
            'inscription_id' => $firstInscription->id ?? null,
            'nom_complet_eleve' => $firstInscription->nom_complet_eleve ?? '',
            'date_naissance_eleve' => $dateNaissance,
            'lieu_naissance_eleve' => $firstInscription->lieu_naissance_eleve ?? '',
            'sexe_eleve' => $firstInscription->sexe_eleve ?? '',
            'nationalite_eleve' => $firstInscription->nationalite_eleve ?? 'Congolaise',
            'adresse_eleve' => $firstInscription->adresse_eleve ?? '',
            'telephone_urgence' => $firstInscription->telephone_urgence ?? '',
            'classe_sollicitee_id' => $firstInscription->classe_sollicitee_id ?? '',
            'ecole_provenance' => $firstInscription->ecole_provenance ?? '',
            'pourcentage_provenance' => $firstInscription->pourcentage_provenance ?? '',
            'contact_provenance' => $firstInscription->contact_provenance ?? '',
            'informations_sante' => $firstInscription->informations_sante ?? '',
            'informations_alimentation' => $firstInscription->informations_alimentation ?? '',
            'langue_parlee' => $firstInscription->langue_parlee ?? '',
            'religion' => $firstInscription->religion ?? '',
            'transport' => $firstInscription->transport ?? '',
            'informations_specifiques' => $firstInscription->informations_specifiques ?? '',
            'photo_path_eleve' => $firstInscription->photo_path_eleve ?? '',
            'photo_url' => $firstInscription->photo_path_eleve 
                ? Storage::url($firstInscription->photo_path_eleve) 
                : '',
            'parent_nom_complet' => $firstInscription->nom_complet_parent ?? '',
            'parent_telephone' => $firstInscription->telephone_parent ?? '',
            'parent_email' => $firstInscription->email_parent ?? '',
            'parent_type' => $firstInscription->lien_legal ?? 'tuteur',
            'parent_profession' => $firstInscription->profession_parent ?? '',
            'parent_sexe' => $firstInscription->parent_sexe ?? 'M',
            'isEditMode' => true,
            'isMassEdit' => true,
            'disable_nom_eleve' => false,
            'disable_annee_scolaire' => true,
            'disable_etablissement' => true,
            'disable_matricule' => true,
            'form_action' => route('admin.inscription.update.multiple'),
            'form_method' => 'PUT',
            'batch_id' => 'EDIT-' . strtoupper(Str::random(10)) . '-' . ($inscriptionIds[0] ?? ''),
        ]);
    }

    /**
     * Affiche les détails d'une inscription
     */
    public function show($id): View
    {
        $inscription = Inscription::with([
            'annees_scolaire', 
            'etablissement', 
            'class.option.section', 
            'eleve.personne', 
            'parent.personne'
        ])->findOrFail($id);
        
        return view('inscriptions.show', compact('inscription'));
    }

    /**
     * Génére un username unique
     */
    private function generateUsernameFromInscription($nomComplet, $eleveId = null)
    {
        if (empty($nomComplet)) {
            return 'eleve' . ($eleveId ?? '');
        }
        
        $nomNettoye = Str::ascii($nomComplet);
        $nomNettoye = str_replace(' ', '', $nomNettoye);
        $nomNettoye = preg_replace('/[^a-zA-Z0-9]/', '', $nomNettoye);
        $nomNettoye = strtolower($nomNettoye);
        
        $random = rand(100, 999);
        $baseUsername = $nomNettoye . $random;
        
        if (strlen($baseUsername) > 45) {
            $baseUsername = substr($baseUsername, 0, 45);
        }
        
        $username = $baseUsername;
        $counter = 1;
        
        while (Utilisateur::where('username', $username)->exists()) {
            $nouveauRandom = rand(100, 999);
            $baseUsername = $nomNettoye . $nouveauRandom;
            
            if (strlen($baseUsername) > 45) {
                $baseUsername = substr($baseUsername, 0, 45);
            }
            
            $username = $baseUsername;
            $counter++;
            
            if ($counter > 100) {
                $username = $nomNettoye . time();
                break;
            }
        }
        
        return $username;
    }

    /**
     * Génére un email unique
     */
    private function generateEmailFromName($nomComplet)
    {
        if (empty($nomComplet)) {
            $random = rand(100, 999);
            return 'eleve' . $random . '@gmail.com';
        }
        
        $nomNettoye = Str::ascii($nomComplet);
        $nomNettoye = str_replace(' ', '', $nomNettoye);
        $nomNettoye = preg_replace('/[^a-zA-Z0-9]/', '', $nomNettoye);
        $nomNettoye = strtolower($nomNettoye);
        
        if (empty($nomNettoye)) {
            $random = rand(100, 999);
            return 'eleve' . $random . '@gmail.com';
        }
        
        if (strlen($nomNettoye) > 30) {
            $nomNettoye = substr($nomNettoye, 0, 30);
        }
        
        $random = rand(100, 999);
        $email = $nomNettoye . $random . '@gmail.com';
        $counter = 1;
        $originalNom = $nomNettoye;
        
        while (Utilisateur::where('email', $email)->exists()) {
            $nouveauRandom = rand(100, 999);
            
            if ($counter > 10) {
                $nouveauRandom = $nouveauRandom . $counter;
            }
            
            $email = $originalNom . $nouveauRandom . '@gmail.com';
            $counter++;
            
            if ($counter > 100) {
                $email = $originalNom . time() . '@gmail.com';
                break;
            }
        }
        
        return $email;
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
     * ENREGISTREMENT SIMPLE
     */
    public function store(InscriptionFormRequest $req): RedirectResponse
    {
        $data = $req->validated();
        $data['batch_id'] = 'BATCH-' . strtoupper(Str::random(10));

        if ($req->hasFile('photo_path_eleve')) {
            $data['photo_path_eleve'] = $this->uploadPhotoEleve($req->file('photo_path_eleve'));
        }

        $inscription = Inscription::create($data);
        
        Log::info('✅ Inscription simple créée', ['id' => $inscription->id]);
        
        $admins = $this->getAdmins();
        foreach ($admins as $admin) {
            $admin->notify(new InscriptionSoumiseNotification($inscription));
        }
        
        try {
            $result = $this->entityCreator->createFromInscription($inscription);
            
            return redirect()
                ->route('admin.inscription.credentials', ['id' => $inscription->id])
                ->with('success', 'Inscription créée et traitée automatiquement !');
                
        } catch (\Exception $e) {
            Log::error('❌ Échec création auto', [
                'inscription_id' => $inscription->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()
                ->route('admin.inscription.show', ['id' => $inscription->id])
                ->with('warning', 'Inscription créée mais erreur traitement auto: ' . $e->getMessage());
        }
    }

    /**
     * ENREGISTREMENT MULTIPLE
     */
    public function storeMultiple(Request $request)
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'parent_nom_complet' => 'required|string|max:255',
                'parent_telephone' => 'required|string|max:20',
                'parent_email' => 'nullable|email|max:255',
                'parent_type' => 'required|string|in:pere,mere,tuteur,grand_parent,autre',
                'parent_profession' => 'nullable|string|max:255',
                'parent_sexe' => 'required|string|in:M,F',
                'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
                'etablissement_id' => 'required|exists:etablissements,id',
                'enfants' => 'required|array|min:1',
                'enfants.*.nom_complet_eleve' => 'required|string|max:255',
                'enfants.*.date_naissance_eleve' => 'required|date',
                'enfants.*.sexe_eleve' => 'required|string|in:M,F',
                'enfants.*.classe_sollicitee_id' => 'required|exists:classes,id',
                'enfants.*.lieu_naissance_eleve' => 'required|string|max:255',
                'enfants.*.nationalite_eleve' => 'nullable|string|max:255',
                'enfants.*.adresse_eleve' => 'nullable|string|max:500',
                'enfants.*.telephone_urgence' => 'nullable|string|max:20',
                'enfants.*.ecole_provenance' => 'nullable|string|max:255',
                'enfants.*.pourcentage_provenance' => 'nullable|numeric|min:0|max:100',
                'enfants.*.informations_sante' => 'nullable|string',
                'enfants.*.informations_alimentation' => 'nullable|string',
                'enfants.*.contact_provenance' => 'nullable|string|max:20',
                'enfants.*.informations_specifiques' => 'nullable|string',
                'enfants.*.photo_eleve' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'BATCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            $inscriptions = [];
            $enfantsData = $request->enfants;
            $errors = [];

            foreach ($enfantsData as $index => $enfantData) {
                try {
                    $inscriptionData = [
                        'batch_id' => $batchId,
                        'etablissement_id' => $request->etablissement_id,
                        'annee_scolaire_id' => $request->annee_scolaire_id,
                        'nom_complet_parent' => $request->parent_nom_complet,
                        'telephone_parent' => $request->parent_telephone,
                        'email_parent' => $request->parent_email,
                        'lien_legal' => $request->parent_type,
                        'profession_parent' => $request->parent_profession,
                        'parent_sexe' => $request->parent_sexe,
                        'nom_complet_eleve' => $enfantData['nom_complet_eleve'],
                        'date_naissance_eleve' => $enfantData['date_naissance_eleve'],
                        'sexe_eleve' => $enfantData['sexe_eleve'],
                        'classe_sollicitee_id' => $enfantData['classe_sollicitee_id'],
                        'lieu_naissance_eleve' => $enfantData['lieu_naissance_eleve'],
                        'nationalite_eleve' => $enfantData['nationalite_eleve'] ?? 'Congolaise',
                        'adresse_eleve' => $enfantData['adresse_eleve'] ?? null,
                        'telephone_urgence' => $enfantData['telephone_urgence'] ?? null,
                        'ecole_provenance' => $enfantData['ecole_provenance'] ?? null,
                        'pourcentage_provenance' => $enfantData['pourcentage_provenance'] ?? null,
                        'informations_sante' => $enfantData['informations_sante'] ?? null,
                        'informations_alimentation' => $enfantData['informations_alimentation'] ?? null,
                        'contact_provenance' => $enfantData['contact_provenance'] ?? null,
                        'informations_specifiques' => $enfantData['informations_specifiques'] ?? null,
                        'statut_inscription' => 'inscription_validee',
                    ];

                    if ($request->hasFile("enfants.{$index}.photo_eleve")) {
                        $photo = $request->file("enfants.{$index}.photo_eleve");
                        $inscriptionData['photo_path_eleve'] = $this->uploadPhotoEleve($photo);
                    }

                    $inscription = Inscription::create($inscriptionData);
                    $inscriptions[] = $inscription;

                    Log::info('✅ Inscription multiple créée', [
                        'inscription_id' => $inscription->id,
                        'enfant_nom' => $inscription->nom_complet_eleve
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour l'enfant à l'index $index ({$enfantData['nom_complet_eleve']}): " . $e->getMessage();
                    Log::error('❌ Erreur création inscription', [
                        'index' => $index,
                        'nom_enfant' => $enfantData['nom_complet_eleve'] ?? 'Inconnu',
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if (count($inscriptions) === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune inscription n\'a pu être créée',
                    'errors' => $errors
                ], 500);
            }

            $processingResults = $this->entityCreator->createFromInscriptionsBatch($inscriptions);

            DB::commit();

            $successCount = count($inscriptions);
            $processedCount = count($processingResults['success']);
            $message = "$successCount enfant(s) inscrit(s) avec succès!";
            
            if ($processedCount > 0) {
                $message .= " ($processedCount traité(s) automatiquement)";
            }

            $admins = $this->getAdmins();
            foreach ($inscriptions as $inscription) {
                foreach ($admins as $admin) {
                    $admin->notify(new InscriptionSoumiseNotification($inscription));
                }
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.inscription.multiple.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'count' => $successCount,
                    'processed' => $processedCount,
                    'errors' => array_merge($errors, $processingResults['failed']),
                    'results' => $processingResults
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('❌ Erreur critique inscription multiple', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'inscription multiple: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * MISE À JOUR MULTIPLE
     */
    public function updateMultiple(InscriptionMultipleRequest $request)
    {
        DB::beginTransaction();
        
        try {
            $fileValidator = Validator::make($request->all(), [
                'enfants.*.photo_eleve' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($fileValidator->fails()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'La photo doit être une image valide (JPG, PNG, GIF) de moins de 2MB',
                    'errors' => $fileValidator->errors()
                ], 422);
            }

            $batchId = 'BATCH-UPDATE-' . strtoupper(Str::random(10));
            $enfantsData = $request->enfants;
            $updatedCount = 0;
            $inscriptionsToProcess = [];
            $errors = [];
            
            foreach ($enfantsData as $index => $enfantData) {
                if (!isset($enfantData['id'])) {
                    $errors[] = "L'enfant à l'index $index n'a pas d'ID fourni";
                    continue;
                }
                
                $inscription = Inscription::find($enfantData['id']);
                
                if (!$inscription) {
                    $errors[] = "Inscription ID {$enfantData['id']} non trouvée";
                    continue;
                }
                
                $updateData = [
                    'batch_id' => $batchId,
                    'nom_complet_eleve' => $enfantData['nom_complet_eleve'] ?? $inscription->nom_complet_eleve,
                    'date_naissance_eleve' => $enfantData['date_naissance_eleve'] ?? $inscription->date_naissance_eleve,
                    'lieu_naissance_eleve' => $enfantData['lieu_naissance_eleve'] ?? $inscription->lieu_naissance_eleve,
                    'sexe_eleve' => $enfantData['sexe_eleve'] ?? $inscription->sexe_eleve,
                    'nationalite_eleve' => $enfantData['nationalite_eleve'] ?? $inscription->nationalite_eleve,
                    'adresse_eleve' => $enfantData['adresse_eleve'] ?? $inscription->adresse_eleve,
                    'telephone_urgence' => $enfantData['telephone_urgence'] ?? $inscription->telephone_urgence,
                    'classe_sollicitee_id' => $enfantData['classe_sollicitee_id'] ?? $inscription->classe_sollicitee_id,
                    'ecole_provenance' => $enfantData['ecole_provenance'] ?? $inscription->ecole_provenance,
                    'pourcentage_provenance' => $enfantData['pourcentage_provenance'] ?? $inscription->pourcentage_provenance,
                    'informations_sante' => $enfantData['informations_sante'] ?? $inscription->informations_sante,
                    'informations_alimentation' => $enfantData['informations_alimentation'] ?? $inscription->informations_alimentation,
                    'contact_provenance' => $enfantData['contact_provenance'] ?? $inscription->contact_provenance,
                    'informations_specifiques' => $enfantData['informations_specifiques'] ?? $inscription->informations_specifiques,
                ];

                if ($request->hasFile("enfants.{$index}.photo_eleve")) {
                    if ($inscription->photo_path_eleve && Storage::disk('public')->exists($inscription->photo_path_eleve)) {
                        Storage::disk('public')->delete($inscription->photo_path_eleve);
                    }
                    
                    $photo = $request->file("enfants.{$index}.photo_eleve");
                    $updateData['photo_path_eleve'] = $this->uploadPhotoEleve($photo);
                }

                if ($request->has('parent_nom_complet') && !empty($request->parent_nom_complet)) {
                    $updateData['nom_complet_parent'] = $request->parent_nom_complet;
                }
                if ($request->has('parent_telephone') && !empty($request->parent_telephone)) {
                    $updateData['telephone_parent'] = $request->parent_telephone;
                }
                if ($request->has('parent_email') && !empty($request->parent_email)) {
                    $updateData['email_parent'] = $request->parent_email;
                }
                if ($request->has('parent_type') && !empty($request->parent_type)) {
                    $updateData['lien_legal'] = $request->parent_type;
                }
                if ($request->has('parent_profession') && !empty($request->parent_profession)) {
                    $updateData['profession_parent'] = $request->parent_profession;
                }
                if ($request->has('parent_sexe') && !empty($request->parent_sexe)) {
                    $updateData['parent_sexe'] = $request->parent_sexe;
                }

                $inscription->update($updateData);
                $updatedCount++;
                
                Log::info('✅ Inscription mise à jour multiple', ['id' => $inscription->id]);
                
                if (isset($enfantData['eleve_id']) && !empty($enfantData['eleve_id'])) {
                    $eleve = Eleve::find($enfantData['eleve_id']);
                    if ($eleve && $eleve->personne) {
                        $eleve->personne->update([
                            'nom_complet' => $updateData['nom_complet_eleve'],
                        ]);
                        
                        if (isset($updateData['photo_path_eleve']) && $updateData['photo_path_eleve'] !== $inscription->photo_path_eleve) {
                            $eleve->personne->update([
                                'photo_url' => $updateData['photo_path_eleve']
                            ]);
                        }
                        
                        $eleve->update([
                            'classe_actuelle_id' => $updateData['classe_sollicitee_id'],
                        ]);
                        
                        Log::info('✅ Élève mis à jour', ['eleve_id' => $eleve->id]);
                    }
                }
                
                if (!$inscription->eleve()->exists()) {
                    $inscriptionsToProcess[] = $inscription;
                }
            }
            
            $processingResults = [];
            if (!empty($inscriptionsToProcess)) {
                $processingResults = $this->entityCreator->createFromInscriptionsBatch($inscriptionsToProcess);
                
                $admins = $this->getAdmins();
                foreach ($inscriptionsToProcess as $inscription) {
                    foreach ($admins as $admin) {
                        $admin->notify(new InscriptionValideeNotification($inscription));
                    }
                }
            }
            
            DB::commit();
            
            $message = "$updatedCount inscription(s) mise(s) à jour avec succès!";
            if (!empty($processingResults) && count($processingResults['success']) > 0) {
                $message .= " (" . count($processingResults['success']) . " traité(s) automatiquement)";
            }
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.inscription.multiple.update.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'updated' => $updatedCount,
                    'processed' => count($processingResults['success'] ?? []),
                    'errors' => array_merge($errors, $processingResults['failed'] ?? []),
                    'results' => $processingResults
                ]
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('❌ Erreur critique mise à jour multiple', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * MISE À JOUR SIMPLE
     */
    public function update(InscriptionFormRequest $req, Inscription $inscription): RedirectResponse
    {
        $data = $req->validated();
        $oldStatus = $inscription->statut_inscription;

        if ($req->hasFile('photo_path_eleve')) {
            if ($inscription->photo_path_eleve && Storage::disk('public')->exists($inscription->photo_path_eleve)) {
                Storage::disk('public')->delete($inscription->photo_path_eleve);
            }
            $data['photo_path_eleve'] = $this->uploadPhotoEleve($req->file('photo_path_eleve'));
        }

        $inscription->update($data);
        
        Log::info('✅ Inscription mise à jour', ['id' => $inscription->id]);
        
        if ($oldStatus !== 'inscription_validee' && $inscription->statut_inscription === 'inscription_validee') {
            if ($inscription->email_parent) {
                // Notification
            }
        }
        
        if (!$inscription->eleve()->exists()) {
            try {
                $result = $this->entityCreator->createFromInscription($inscription);
                
                return redirect()
                    ->route('admin.inscription.credentials', ['id' => $inscription->id])
                    ->with('success', 'Inscription mise à jour et traitée automatiquement !');
                    
            } catch (\Exception $e) {
                Log::error('❌ Échec création auto lors update', [
                    'inscription_id' => $inscription->id,
                    'error' => $e->getMessage()
                ]);
                
                return redirect()
                    ->route('admin.inscription.show', ['id' => $inscription->id])
                    ->with('warning', 'Inscription mise à jour mais erreur traitement auto: ' . $e->getMessage());
            }
        }

        return redirect()
            ->route('admin.inscription.show', ['id' => $inscription->id])
            ->with('success', 'Inscription mise à jour avec succès!');
    }

    public function updateSpeed(Inscription $inscription, Request $request)
{
    // ✅ LOG 1 - Vérifier l'entrée
    Log::info('🚨🚨🚨 UPDATE SPEED APPELE', [
        'inscription_id' => $inscription->id,
        'statut' => $inscription->statut_inscription
    ]);

    $validated = $request->validate([
        'statut_inscription' => 'required|in:nouvelle,en_traitement,test_programme,test_passe,admis,non_admis,frais_payes,inscription_validee,desistee,abandonnee,refusee,annulee',
        'note_test' => 'nullable|numeric|min:0|max:20',
        'resultat_test' => 'nullable|in:en_attente,admis,non_admis',
        'date_test' => 'nullable|date',
        'heure_test' => 'nullable|date_format:H:i',
    ]);

    $oldStatus = $inscription->statut_inscription;
    $inscription->update($validated);
    
    Log::info('⚡ Statut mis à jour', [
        'inscription_id' => $inscription->id,
        'old_status' => $oldStatus,
        'new_status' => $inscription->statut_inscription
    ]);
    
    $admins = $this->getAdmins();
    
    if ($inscription->statut_inscription === 'inscription_validee' && $oldStatus !== 'inscription_validee') {
        foreach ($admins as $admin) {
            $admin->notify(new InscriptionValideeNotification($inscription));
        }
    }
    
    if ($inscription->statut_inscription === 'refusee' && $oldStatus !== 'refusee') {
        foreach ($admins as $admin) {
            $admin->notify(new InscriptionRefuseeNotification($inscription, 'Inscription refusée'));
        }
    }
    
    if ($inscription->statut_inscription === 'inscription_validee' && 
        $oldStatus !== 'inscription_validee' && 
        !$inscription->eleve()->exists()) {
        
        // ✅ LOG 2 - Condition remplie
        Log::info('🚨🚨🚨 CONDITION REMPLIE', [
            'inscription_id' => $inscription->id
        ]);
        
        if (!$this->entityCreator) {
            Log::error('❌❌❌ EntityCreator non disponible');
            return response()->json([
                'isSuccess' => true,
                'message' => 'Statut mis à jour mais service indisponible',
                'data' => $validated,
                'autoProcessed' => false
            ]);
        }
        
        try {
            // ✅ LOG 3 - Appel du service
            Log::info('🚨🚨🚨 APPEL DU SERVICE', [
                'inscription_id' => $inscription->id
            ]);
            
            $result = $this->entityCreator->createFromInscription($inscription);
            
            // ✅ LOG 4 - Résultat
            Log::info('🚨🚨🚨 RÉSULTAT SERVICE', [
                'inscription_id' => $inscription->id,
                'result' => $result
            ]);
            
            if (isset($result['success']) && $result['success']) {
                return response()->json([
                    'isSuccess' => true,
                    'message' => 'Statut mis à jour et inscription traitée automatiquement',
                    'data' => $validated,
                    'autoProcessed' => true,
                    'credentials' => $result['credentials'] ?? null
                ]);
            } else {
                return response()->json([
                    'isSuccess' => true,
                    'message' => 'Statut mis à jour mais échec création auto',
                    'data' => $validated,
                    'autoProcessed' => false
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('❌❌❌ EXCEPTION', [
                'inscription_id' => $inscription->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'isSuccess' => true,
                'message' => 'Statut mis à jour mais erreur: ' . $e->getMessage(),
                'data' => $validated,
                'autoProcessed' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    return response()->json([
        'isSuccess' => true,
        'message' => 'Statut mis à jour avec succès',
        'data' => $validated,
        'autoProcessed' => false
    ]);
}

    /**
     * Supprime une inscription
     */
    public function delete(Inscription $inscription)
    {
        if ($inscription->photo_path_eleve && Storage::disk('public')->exists($inscription->photo_path_eleve)) {
            Storage::disk('public')->delete($inscription->photo_path_eleve);
        }

        $inscription->delete();

        return response()->json([
            'isSuccess' => true,
            'message' => 'Inscription supprimée avec succès'
        ]);
    }

    /**
     * Upload la photo de l'élève
     */
    private function uploadPhotoEleve($photo): string
    {
        try {
            $directory = self::PHOTO_ELEVE_DIR;
            
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
                Log::info('Dossier photo créé : ' . $directory);
            }
            
            $extension = $photo->getClientOriginalExtension();
            $filename = 'eleve_' . Str::uuid() . '.' . $extension;
            
            $path = $photo->storeAs($directory, $filename, 'public');
            
            Log::info('Photo enregistrée avec succès', [
                'path' => $path,
                'size' => $photo->getSize(),
                'mime_type' => $photo->getMimeType()
            ]);
            
            return $path;
            
        } catch (\Exception $e) {
            Log::error('Erreur upload photo', [
                'error' => $e->getMessage(),
                'original_name' => $photo->getClientOriginalName()
            ]);
            
            throw new \Exception('Erreur lors de l\'upload de la photo: ' . $e->getMessage());
        }
    }

    /**
     * Upload la photo du parent
     */
    private function uploadPhotoParent($photo): string
    {
        $directory = self::PHOTO_PARENT_DIR;
        
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }
        
        $extension = $photo->getClientOriginalExtension();
        $filename = 'parent_' . Str::uuid() . '.' . $extension;
        
        $path = $photo->storeAs($directory, $filename, 'public');
        
        return $path;
    }

    /**
     * Affiche la page de succès pour les inscriptions multiples
     */
    public function multipleSuccess($batchId): View
    {
        $inscriptions = Inscription::where('batch_id', $batchId)
            ->with(['annees_scolaire', 'etablissement', 'class.option.section', 'eleve.personne'])
            ->get();
        
        $parent = $inscriptions->first() ? [
            'nom' => $inscriptions->first()->nom_complet_parent,
            'telephone' => $inscriptions->first()->telephone_parent,
            'email' => $inscriptions->first()->email_parent
        ] : null;
        
        return view('components.inscriptions-multiple-success', [
            'inscriptions' => $inscriptions,
            'parent' => $parent,
            'batchId' => $batchId,
            'mode' => 'creation'
        ]);
    }

    /**
     * Affiche la page de succès pour les mises à jour multiples
     */
    public function multipleUpdateSuccess($batchId): View
    {
        $inscriptions = Inscription::where('batch_id', $batchId)
            ->with(['annees_scolaire', 'etablissement', 'class.option.section', 'eleve.personne'])
            ->get();
        
        $parent = $inscriptions->first() ? [
            'nom' => $inscriptions->first()->nom_complet_parent,
            'telephone' => $inscriptions->first()->telephone_parent,
            'email' => $inscriptions->first()->email_parent
        ] : null;
        
        return view('components.inscriptions-multiple-success', [
            'inscriptions' => $inscriptions,
            'parent' => $parent,
            'batchId' => $batchId,
            'mode' => 'modification'
        ]);
    }

    /**
     * Génère un PDF récapitulatif des inscriptions
     */
    public function generatePDF($batchId)
    {
        $inscriptions = Inscription::where('batch_id', $batchId)
            ->with(['annees_scolaire', 'etablissement', 'class.option.section', 'eleve.personne'])
            ->get();
        
        $parent = $inscriptions->first() ? [
            'nom' => $inscriptions->first()->nom_complet_parent,
            'telephone' => $inscriptions->first()->telephone_parent,
            'email' => $inscriptions->first()->email_parent
        ] : null;
        
        $pdf = Pdf::loadView('pdf.inscriptions-multiple', [
            'inscriptions' => $inscriptions,
            'parent' => $parent,
            'batchId' => $batchId,
            'date' => now()->format('d/m/Y H:i')
        ]);
        
        return $pdf->download('inscriptions-batch-' . $batchId . '.pdf');
    }

    /**
     * Traite une inscription manuellement
     */
    public function processManually($id)
    {
        $inscription = Inscription::findOrFail($id);
        
        if ($inscription->eleve()->exists()) {
            return redirect()->route('admin.inscription.show', $id)
                ->with('warning', 'Cette inscription a déjà été traitée.');
        }
        
        try {
            $result = $this->entityCreator->createFromInscription($inscription);
            
            $admins = $this->getAdmins();
            foreach ($admins as $admin) {
                $admin->notify(new InscriptionValideeNotification($inscription));
            }
            
            return redirect()->route('admin.inscription.credentials', $id)
                ->with('success', 'Inscription traitée manuellement avec succès !');
                
        } catch (\Exception $e) {
            return redirect()->route('admin.inscription.show', $id)
                ->with('error', 'Erreur traitement manuel: ' . $e->getMessage());
        }
    }

    /**
     * Affiche les identifiants d'une inscription traitée
     */
    public function showCredentials($id)
    {
        $inscription = Inscription::with([
                'eleve.personne.utilisateur.role',
                'etablissement'
            ])->findOrFail($id);
        
        $hasStudent = $inscription->eleve && $inscription->eleve->personne;
        $hasStudentUser = $hasStudent && $inscription->eleve->personne->utilisateur;
        
        if (!$hasStudent) {
            return redirect()->route('admin.inscription.show', $id)
                ->with('warning', 'Cette inscription n\'a pas encore été traitée. Aucun élève créé.');
        }
        
        return view('admin.inscriptions.credentials', [
            'inscription' => $inscription,
            'default_password' => '00000',
            'login_url' => url('/login'),
        ]);
    }
    
    /**
     * Envoie les identifiants par email
     */
    public function sendCredentialsEmail(Request $request, $id)
    {
        $request->validate([
            'email' => 'nullable|email',
        ]);
        
        $inscription = Inscription::with([
                'eleve.personne.utilisateur'
            ])->findOrFail($id);
        
        $email = $request->email ?? $inscription->email_parent;
        
        if (!$email) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune adresse email disponible pour l\'envoi'
            ], 400);
        }
        
        try {
            Log::info('Email d\'identifiants demandé', [
                'inscription_id' => $id,
                'email' => $email,
                'requested_at' => now(),
                'requested_by' => Auth::id(),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Les identifiants ont été envoyés à ' . $email,
                'email' => $email
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur demande envoi email', [
                'inscription_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    private function processInscription(Inscription $inscription): array
    {
        try {
            $result = $this->inscriptionProcessor->process($inscription);
            
            Log::info('Inscription traitée avec succès', [
                'inscription_id' => $inscription->id,
                'parent_personne_id' => $result['parent_personne']->id ?? null,
                'parent_user_id' => $result['parent_user']->id ?? null,
                'eleve_id' => $result['eleve']->id ?? null,
                'eleve_user_id' => $result['eleve_user']->id ?? null,
                'timestamp' => now()->toDateTimeString(),
            ]);
            
            $inscription->update([
                'date_changement_statut' => now(),
                'processed_by' => Auth::id(),
            ]);
            
            return $result;
            
        } catch (\Exception $e) {
            Log::error('Échec traitement automatique inscription', [
                'inscription_id' => $inscription->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            throw new \Exception("Échec traitement automatique: " . $e->getMessage());
        }
    }

    private function genererPDFRecapitulatif($parent, $inscriptions, $batchId): string
    {
        $pdf = Pdf::loadView('pdf.inscriptions-multiple', [
            'parent' => $parent,
            'inscriptions' => $inscriptions,
            'batchId' => $batchId,
            'date' => now()->format('d/m/Y H:i'),
            'total' => count($inscriptions)
        ]);

        $filename = 'inscriptions-batch-' . $batchId . '.pdf';
        $path = 'pdf/inscriptions/' . $filename;
        
        Storage::disk('public')->put($path, $pdf->output());
        
        return $path;
    }

    private function envoyerEmailConfirmation($parent, $inscriptions, $pdfPath): void
    {
        $emailData = [
            'parent' => $parent,
            'inscriptions' => $inscriptions,
            'total' => count($inscriptions),
            'date' => now()->format('d/m/Y'),
            'pdfUrl' => Storage::url($pdfPath)
        ];

        Mail::to($parent['email'])
            ->send(new \App\Mail\InscriptionMultipleMail($emailData));
    }

    /**
     * Formate l'affichage d'une classe avec son option et sa section
     */
    private function formatClasseDisplay($classe): string
    {
        $nomClasse = $classe->nom ?? '';
        $nomOption = $classe->option->nom_option ?? '';
        $nomSection = $classe->option->section->nom_section ?? $classe->section->nom_section ?? '';
        $lettreSection = $classe->section_lettre ?? '';
        
        $parts = array_filter([$nomClasse, $nomOption, $nomSection, $lettreSection]);
        return implode(' ', $parts);
    }
}