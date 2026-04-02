<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Devise;
use App\Models\Etablissement;
use App\Models\Facture;
use App\Models\InscriptionEtablissementAttente;
use App\Models\Permission;
use App\Models\Personne;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Souscription;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EtablissementController extends Controller
{
    /**
     * AFFICHAGE PRINCIPAL - Liste des établissements et demandes (2 onglets)
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Récupération de tous les plans pour les filtres
        $plans = Plan::all();
        
        // Liste des statuts de souscription pour les filtres
        $statutsSouscription = ['active', 'en_attente', 'expiree', 'suspendue', 'periode_essai'];
        
        // Types d'établissement possibles
        $typesEtablissement = ['prive', 'etatique', 'conventionne', 'confessionnel'];
        
        // Statistiques globales pour les cartes
        $stats = $this->getGlobalStats();
        
        // Détermination de l'onglet actif (établissements ou demandes)
        $activeTab = $request->get('tab', 'etablissements');
        
        // Récupération des données des établissements avec filtres
        $etablissementsData = $this->getEtablissementsData($request);
        $etablissements = $etablissementsData['etablissements'];
        $sortBy = $etablissementsData['sortBy'];
        $sortDir = $etablissementsData['sortDir'];
        
        // Récupération des données des demandes avec filtres
        $demandes = $this->getDemandesData($request);
        
        return view('Home/Home-page/Super-admin/Etablissements/index', compact(
            'etablissements',
            'demandes',
            'plans',
            'statutsSouscription',
            'typesEtablissement',
            'stats',
            'activeTab',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * CALCUL DES STATISTIQUES GLOBALES - Pour les cartes du tableau de bord
     * 
     * @return array
     */
    private function getGlobalStats()
    {
        $totalEtablissements = Etablissement::count();
        $etablissementsActifs = Etablissement::where('active', true)->count();
        $demandesAttente = InscriptionEtablissementAttente::where('statut', 'en_attente')->count();
        $croissance = $this->calculerCroissance();
        
        return [
            'total_etablissements' => $totalEtablissements,
            'etablissements_actifs' => $etablissementsActifs,
            'etablissements_inactifs' => $totalEtablissements - $etablissementsActifs,
            'demandes_attente' => $demandesAttente,
            'croissance' => $croissance,
        ];
    }

    /**
     * CALCUL DU TAUX DE CROISSANCE - Comparaison mois courant / mois précédent
     * 
     * @return float
     */
    private function calculerCroissance()
    {
        $moisDernier = Etablissement::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
            
        $moisCourant = Etablissement::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
            
        if ($moisDernier == 0) return 0;
        
        return round((($moisCourant - $moisDernier) / $moisDernier) * 100);
    }

    /**
     * RÉCUPÉRATION DES ÉTABLISSEMENTS - Avec filtres, recherche et pagination
     * 
     * @param Request $request
     * @return array
     */
    private function getEtablissementsData(Request $request)
    {
        $query = Etablissement::with('souscription.plan');
        
        // Filtre de recherche textuelle
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('sigle', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%")
                  ->orWhere('adresse', 'like', "%{$search}%")
                  ->orWhere('commune', 'like', "%{$search}%")
                  ->orWhere('ville', 'like', "%{$search}%")
                  ->orWhere('numero_agrement', 'like', "%{$search}%")
                  ->orWhereHas('souscription.plan', function($sub) use ($search) {
                      $sub->where('nom_plan', 'like', "%{$search}%")
                          ->orWhere('code_plan', 'like', "%{$search}%");
                  });
            });
        }
        
        // Filtre par type d'établissement
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        // Filtre par statut (actif/inactif)
        if ($request->filled('active')) {
            $query->where('active', $request->active);
        }
        
        // Filtre par statut de souscription
        if ($request->filled('statut_souscription')) {
            $query->whereHas('souscription', function($q) use ($request) {
                $q->where('statut', $request->statut_souscription);
            });
        }
        
        // Filtre par plan
        if ($request->filled('plan_id')) {
            $query->whereHas('souscription', function($q) use ($request) {
                $q->where('plan_id', $request->plan_id);
            });
        }
        
        // Filtre par ville
        if ($request->filled('ville')) {
            $query->where('ville', 'like', "%{$request->ville}%");
        }
        
        // Filtre par date de création
        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }
        
        // Gestion du tri
        $sortBy = $request->get('sort_by', 'nom');
        $sortDir = $request->get('sort_dir', 'asc');
        
        $sortableColumns = [
            'id' => 'id',
            'nom' => 'nom',
            'sigle' => 'sigle',
            'type' => 'type',
            'ville' => 'ville',
            'active' => 'active',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
        ];
        
        // Cas particuliers de tri (sur des relations)
        if ($sortBy === 'statut_souscription') {
            $query->orderBy(
                Souscription::select('statut')
                    ->whereColumn('souscriptions.etablissement_id', 'etablissements.id')
                    ->latest()
                    ->limit(1),
                $sortDir
            );
        } elseif ($sortBy === 'plan_nom') {
            $query->orderBy(
                Souscription::select('plan_id')
                    ->whereColumn('souscriptions.etablissement_id', 'etablissements.id')
                    ->latest()
                    ->limit(1),
                $sortDir
            );
        } elseif (array_key_exists($sortBy, $sortableColumns)) {
            $query->orderBy($sortableColumns[$sortBy], $sortDir);
        } else {
            $query->orderBy('nom', 'asc');
        }
        
        $etablissements = $query->paginate(20)->withQueryString();
        
        return [
            'etablissements' => $etablissements,
            'sortBy' => $sortBy,
            'sortDir' => $sortDir,
        ];
    }

    /**
     * RÉCUPÉRATION DES DEMANDES - Avec filtres, recherche et pagination
     * 
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    private function getDemandesData(Request $request)
    {
        $query = InscriptionEtablissementAttente::with('plan')
            ->orderBy('created_at', 'desc');
        
        // Recherche textuelle
        if ($request->filled('search_demandes')) {
            $search = $request->search_demandes;
            $query->where(function($q) use ($search) {
                $q->where('nom_soumetteur', 'like', "%{$search}%")
                  ->orWhere('email_soumetteur', 'like', "%{$search}%")
                  ->orWhere('telephone_soumetteur', 'like', "%{$search}%");
            });
        }
        
        // Filtre par statut
        if ($request->filled('statut_demande')) {
            $query->where('statut', $request->statut_demande);
        }
        
        // Filtre par plan
        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }
        
        return $query->paginate(15)->withQueryString();
    }

    /**
     * RECHERCHE AJAX - Pour l'autocomplétion
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        $etablissements = Etablissement::with('souscription.plan')
            ->where(function($q) use ($query) {
                $q->where('nom', 'like', "%{$query}%")
                  ->orWhere('sigle', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('telephone', 'like', "%{$query}%")
                  ->orWhere('ville', 'like', "%{$query}%")
                  ->orWhere('numero_agrement', 'like', "%{$query}%");
            })
            ->limit(20)
            ->get()
            ->map(function($etablissement) {
                $statutBadge = $etablissement->active ? 
                    '<span class="badge bg-soft-success text-success">Actif</span>' : 
                    '<span class="badge bg-soft-secondary text-secondary">Inactif</span>';
                
                $souscriptionStatut = $etablissement->souscription ? 
                    $etablissement->souscription->statut : 'aucune';
                
                return [
                    'id' => $etablissement->id,
                    'text' => $etablissement->nom . ' (' . ($etablissement->sigle ?? 'N/A') . ')',
                    'nom' => $etablissement->nom,
                    'sigle' => $etablissement->sigle,
                    'email' => $etablissement->email,
                    'telephone' => $etablissement->telephone,
                    'ville' => $etablissement->ville,
                    'type' => $etablissement->type,
                    'plan' => $etablissement->souscription->plan->nom_plan ?? 'Aucun',
                    'statut_souscription' => $souscriptionStatut,
                    'statut' => $etablissement->active ? 'actif' : 'inactif',
                    'statut_badge' => $statutBadge,
                    'logo' => $etablissement->logo_url,
                ];
            });
        
        return response()->json($etablissements);
    }

    /**
     * STATISTIQUES DÉTAILLÉES - Pour les graphiques
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function stats()
    {
        $stats = [
            'total' => Etablissement::count(),
            'actifs' => Etablissement::where('active', true)->count(),
            'inactifs' => Etablissement::where('active', false)->count(),
            'par_type' => Etablissement::select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->get(),
            'souscriptions' => [
                'actives' => Souscription::where('statut', 'active')->count(),
                'en_attente' => Souscription::where('statut', 'en_attente')->count(),
                'expirees' => Souscription::where('statut', 'expiree')->count(),
                'suspendues' => Souscription::where('statut', 'suspendue')->count(),
                'periode_essai' => Souscription::where('statut', 'periode_essai')->count(),
            ]
        ];
        
        return response()->json($stats);
    }

    /**
     * AFFICHAGE DÉTAILLÉ D'UN ÉTABLISSEMENT
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $etablissement = Etablissement::with([
            'souscription.plan',
            'souscription.factures' => function($q) {
                $q->latest()->limit(12);
            },
            'personnes',
            'anneesScolaires'
        ])->findOrFail($id);
        
        $stats = [
            'nb_eleves' => $etablissement->personnes()->where('type', 'eleve')->count(),
            'nb_enseignants' => $etablissement->personnes()->where('type', 'enseignant')->count(),
            'nb_classes' => $etablissement->classes()->count(),
            'total_paiements' => DB::table('paiements')
                ->where('etablissement_id', $id)
                ->sum('montant_paye'),
        ];
        
        return view('super-admin.etablissements.show', compact('etablissement', 'stats'));
    }

    /**
     * FORMULAIRE DE CRÉATION D'ÉTABLISSEMENT
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $plans = Plan::where('actif', 1)->get();
        return view('super-admin.etablissements.create', compact('plans'));
    }

    /**
     * CRÉATION D'UN NOUVEL ÉTABLISSEMENT
     * ✅ CORRIGÉ : Met à jour le statut de la demande si un demande_id est fourni
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:200',
            'email' => 'required|email|unique:etablissements,email',
            'telephone' => 'required|string|max:20',
            'nom_admin' => 'required|string|max:200',
            'email_admin' => 'required|email|unique:utilisateurs,email',
            'password' => 'required|min:6',
            'plan_id' => 'required|exists:plans,id',
            'demande_id' => 'nullable|exists:inscriptions_etablissements_attente,id', // ✅ AJOUT : validation de l'ID de demande
        ]);

        DB::transaction(function () use ($request) {
            // 1. Création de l'établissement
            $etablissement = Etablissement::create([
                'nom' => $request->nom,
                'sigle' => $request->sigle,
                'type' => $request->type ?? 'prive',
                'email' => $request->email,
                'telephone' => $request->telephone,
                'adresse' => $request->adresse,
                'commune' => $request->commune,
                'ville' => $request->ville,
                'numero_agrement' => $request->numero_agrement,
                'devise_base_id' => 1,
                'active' => 1,
            ]);

            // 2. Création des 8 rôles de base pour cet établissement
            $this->creerRolesPourEtablissement($etablissement);

            // 3. Création de la personne (admin)
            $personne = Personne::create([
                'type' => 'administratif',
                'nom_complet' => $request->nom_admin,
                'etablissement_id' => $etablissement->id,
            ]);

            // 4. Récupération du rôle ADMIN_ECOLE pour cet établissement
            $roleAdmin = Role::where('code_role', 'ADMIN_ECOLE')
                ->where('etablissement_id', $etablissement->id)
                ->first();
            
            // 5. Création de l'utilisateur admin
            $utilisateur = Utilisateur::create([
                'personne_id' => $personne->id,
                'username' => $request->username ?? $request->email,
                'password_hash' => Hash::make($request->password),
                'email' => $request->email_admin,
                'telephone' => $request->telephone,
                'role_id' => $roleAdmin->id,
                'actif' => 1,
            ]);

            // 6. Attribution de toutes les permissions (hors super admin)
            $toutesLesPermissions = Permission::where('name', 'not like', 'super_admin_%')
                ->where('guard_name', 'web')
                ->get();
                
            $utilisateur->givePermissionTo($toutesLesPermissions);

            // 7. Récupération du plan sélectionné
            $plan = Plan::find($request->plan_id);
            
            // 8. Création de la souscription
            $souscription = Souscription::create([
                'etablissement_id' => $etablissement->id,
                'plan_id' => $plan->id,
                'numero_souscription' => 'SUB-' . date('Ymd') . '-' . str_pad($etablissement->id, 4, '0', STR_PAD_LEFT),
                'date_debut' => now(),
                'date_fin' => now()->addYear(),
                'date_prochaine_facture' => now()->addMonth(),
                'statut' => $plan->periode_essai_jours > 0 ? 'periode_essai' : 'active',
                'mode_paiement' => $request->mode_paiement ?? 'mensuel',
                'montant_souscrit' => $plan->prix_mensuel,
                'devise_id' => $plan->devise_id,
                'periode_essai_fin' => $plan->periode_essai_jours > 0 ? now()->addDays($plan->periode_essai_jours) : null,
                'auto_renouvellement' => 1,
            ]);

            // 9. Création de la première facture si nécessaire
            if ($souscription->statut == 'active') {
                Facture::create([
                    'souscription_id' => $souscription->id,
                    'etablissement_id' => $etablissement->id,
                    'numero_facture' => 'FAC-' . date('Ymd') . '-' . str_pad($souscription->id, 4, '0', STR_PAD_LEFT),
                    'date_facture' => now(),
                    'date_echeance' => now()->addDays(15),
                    'periode_debut' => now(),
                    'periode_fin' => now()->addMonth(),
                    'montant_ht' => $plan->prix_mensuel,
                    'montant_ttc' => $plan->prix_mensuel,
                    'devise_id' => $plan->devise_id,
                    'statut_paiement' => 'impayee',
                ]);
            }

            // 10. Enregistrement dans l'historique
            \App\Models\HistoriqueSouscription::create([
                'souscription_id' => $souscription->id,
                'etablissement_id' => $etablissement->id,
                'action' => 'creation',
                'nouveau_plan_id' => $plan->id,
                'utilisateur_id' => Auth::id(),
                'motif' => 'Création manuelle par Super Admin',
            ]);

            // ✅ 11. MISE À JOUR DE LA DEMANDE SI ELLE EXISTE
            // Si un ID de demande a été fourni, on met à jour son statut
            if ($request->filled('demande_id')) {
                $demande = InscriptionEtablissementAttente::find($request->demande_id);
                
                if ($demande && $demande->statut === 'en_attente') {
                    $demande->update([
                        'statut' => 'valide',          // Changement du statut
                        'date_traitement' => now(),    // Date de traitement
                        'traite_par' => Auth::id(),    // Super Admin qui a traité
                        'notes_internes' => 'Établissement créé manuellement via le formulaire'
                    ]);
                    
                    Log::info('Demande mise à jour après création établissement', [
                        'demande_id' => $demande->id,
                        'etablissement_id' => $etablissement->id,
                        'traite_par' => Auth::id()
                    ]);
                }
            }
        });

        return redirect()->route('dashboard.super-admin.etablissements.index')
            ->with('success', 'Établissement créé avec succès');
    }

    /**
     * SUSPENSION D'UN ÉTABLISSEMENT
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function suspendre($id)
    {
        $etablissement = Etablissement::findOrFail($id);
        $souscription = $etablissement->souscriptionActive();
        
        if ($souscription) {
            $souscription->update(['statut' => 'suspendue']);
            
            \App\Models\HistoriqueSouscription::create([
                'souscription_id' => $souscription->id,
                'etablissement_id' => $etablissement->id,
                'action' => 'suspension',
                'utilisateur_id' => Auth::id(),
                'motif' => 'Suspension par Super Admin',
            ]);
        }
        
        return back()->with('success', 'Établissement suspendu');
    }

    /**
     * RÉACTIVATION D'UN ÉTABLISSEMENT SUSPENDU
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function activer($id)
    {
        $etablissement = Etablissement::findOrFail($id);
        $souscription = $etablissement->souscriptionActive();
        
        if ($souscription) {
            $souscription->update(['statut' => 'active']);
            
            \App\Models\HistoriqueSouscription::create([
                'souscription_id' => $souscription->id,
                'etablissement_id' => $etablissement->id,
                'action' => 'reprise',
                'utilisateur_id' => Auth::id(),
                'motif' => 'Réactivation par Super Admin',
            ]);
        }
        
        return back()->with('success', 'Établissement réactivé');
    }

    /**
     * AFFICHAGE DÉTAILLÉ D'UNE DEMANDE (AJAX)
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function showDemande($id)
    {
        $demande = InscriptionEtablissementAttente::with('plan')->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $demande
        ]);
    }

    /**
     * TÉLÉCHARGEMENT DE TOUS LES DOCUMENTS D'UNE DEMANDE (ZIP)
     * 
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\JsonResponse
     */
    public function downloadDocuments($id)
    {
        $demande = InscriptionEtablissementAttente::findOrFail($id);
        
        $zip = new \ZipArchive();
        $zipName = 'documents_demande_' . $id . '_' . time() . '.zip';
        $zipPath = storage_path('app/temp/' . $zipName);
        
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        if ($zip->open($zipPath, \ZipArchive::CREATE) !== TRUE) {
            return response()->json(['error' => 'Impossible de créer l\'archive'], 500);
        }

        $filesAdded = 0;

        // Ajout du logo
        if ($demande->logo_path && Storage::disk('public')->exists($demande->logo_path)) {
            $fullPath = storage_path('app/public/' . $demande->logo_path);
            if (file_exists($fullPath)) {
                $zip->addFile($fullPath, 'logo/' . basename($demande->logo_path));
                $filesAdded++;
            }
        }

        // Ajout de l'agrément
        if ($demande->agrement_path && Storage::disk('public')->exists($demande->agrement_path)) {
            $fullPath = storage_path('app/public/' . $demande->agrement_path);
            if (file_exists($fullPath)) {
                $zip->addFile($fullPath, 'agrement/' . basename($demande->agrement_path));
                $filesAdded++;
            }
        }

        // Ajout des statuts
        if ($demande->statuts_path && Storage::disk('public')->exists($demande->statuts_path)) {
            $fullPath = storage_path('app/public/' . $demande->statuts_path);
            if (file_exists($fullPath)) {
                $zip->addFile($fullPath, 'statuts/' . basename($demande->statuts_path));
                $filesAdded++;
            }
        }

        // Ajout des documents supplémentaires (multi-établissements)
        if ($demande->documents) {
            $documentsData = is_string($demande->documents) 
                ? json_decode($demande->documents, true) 
                : $demande->documents;
            
            $etablissements = $documentsData['etablissements'] ?? [];
            
            foreach ($etablissements as $index => $document) {
                $path = $document['fichier'] ?? null;
                
                if ($path && Storage::disk('public')->exists($path)) {
                    $nomEtablissement = isset($document['etablissement']) 
                        ? preg_replace('/[^a-zA-Z0-9]/', '_', $document['etablissement']) 
                        : 'document';
                    
                    $type = $document['type'] ?? 'document';
                    $fileName = $nomEtablissement . '_' . $type . '_' . ($index+1) . '.pdf';
                    
                    $fullPath = storage_path('app/public/' . $path);
                    if (file_exists($fullPath)) {
                        $zip->addFile($fullPath, 'documents_supplementaires/' . $fileName);
                        $filesAdded++;
                    }
                }
            }
        }

        $zip->close();

        if ($filesAdded === 0) {
            unlink($zipPath);
            return response()->json(['error' => 'Aucun fichier trouvé'], 404);
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    /**
     * CRÉATION DES 8 RÔLES DE BASE POUR UN ÉTABLISSEMENT
     * 
     * @param Etablissement $etablissement
     * @return void
     */
    private function creerRolesPourEtablissement($etablissement)
    {
        $roles = [
            [
                'code_role' => 'ADMIN_ECOLE',
                'nom_role' => 'Admin École',
                'description' => 'Administration complète de l\'établissement',
                'niveau' => 90
            ],
            [
                'code_role' => 'DIRECTEUR',
                'nom_role' => 'Directeur',
                'description' => 'Direction pédagogique',
                'niveau' => 80
            ],
            [
                'code_role' => 'COMPTABLE',
                'nom_role' => 'Comptable',
                'description' => 'Gestion financière',
                'niveau' => 70
            ],
            [
                'code_role' => 'SECRETAIRE',
                'nom_role' => 'Secrétaire',
                'description' => 'Gestion administrative et inscriptions',
                'niveau' => 60
            ],
            [
                'code_role' => 'CENSEUR',
                'nom_role' => 'Censeur',
                'description' => 'Discipline et suivi pédagogique',
                'niveau' => 65
            ],
            [
                'code_role' => 'ENSEIGNANT',
                'nom_role' => 'Enseignant',
                'description' => 'Corps enseignant',
                'niveau' => 50
            ],
            [
                'code_role' => 'PARENT',
                'nom_role' => 'Parent',
                'description' => 'Parent d\'élève',
                'niveau' => 30
            ],
            [
                'code_role' => 'ELEVE',
                'nom_role' => 'Élève',
                'description' => 'Élève',
                'niveau' => 20
            ],
        ];

        foreach ($roles as $roleData) {
            $exists = DB::table('roles')
                ->where('code_role', $roleData['code_role'])
                ->where('etablissement_id', $etablissement->id)
                ->exists();

            if (!$exists) {
                DB::table('roles')->insert([
                    'name' => $roleData['nom_role'],
                    'code_role' => $roleData['code_role'],
                    'guard_name' => 'web',
                    'nom_role' => $roleData['nom_role'],
                    'description' => $roleData['description'],
                    'niveau_hierarchique' => $roleData['niveau'],
                    'etablissement_id' => $etablissement->id,
                    'actif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        Log::info('Rôles créés pour le nouvel établissement', [
            'etablissement_id' => $etablissement->id,
            'etablissement_nom' => $etablissement->nom
        ]);
    }

    /**
     * VALIDATION D'UNE DEMANDE (via bouton dans la liste)
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function validerDemande($id)
    {
        DB::beginTransaction();
        
        try {
            $demande = InscriptionEtablissementAttente::with('plan')->findOrFail($id);
            
            if ($demande->statut !== 'en_attente') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cette demande a déjà été traitée'
                ], 400);
            }

            // 1. Création de l'établissement
            $etablissement = Etablissement::create([
                'nom' => $demande->nom_etablissement ?? 'Établissement ' . $demande->nom_soumetteur,
                'sigle' => $demande->sigle ?? null,
                'type' => $demande->type_ecole ?? 'prive',
                'email' => $demande->email_contact ?? $demande->email_soumetteur,
                'telephone' => $demande->telephone_contact ?? $demande->telephone_soumetteur,
                'adresse' => $demande->adresse ?? null,
                'commune' => $demande->commune ?? null,
                'ville' => $demande->ville ?? 'Kinshasa',
                'numero_agrement' => $demande->numero_agrement ?? null,
                'devise_base_id' => 1,
                'active' => true,
            ]);

            // 2. Création des 8 rôles
            $this->creerRolesPourEtablissement($etablissement);

            // 3. Création de la personne admin
            $personne = Personne::create([
                'type' => 'administratif',
                'nom_complet' => $demande->nom_admin ?? $demande->nom_soumetteur,
                'etablissement_id' => $etablissement->id,
            ]);

            // 4. Récupération du rôle ADMIN_ECOLE
            $roleAdmin = Role::where('code_role', 'ADMIN_ECOLE')
                ->where('etablissement_id', $etablissement->id)
                ->first();
            
            $password = Str::random(10);
            
            // 5. Création de l'utilisateur admin
            $utilisateur = Utilisateur::create([
                'personne_id' => $personne->id,
                'username' => strtolower(str_replace(' ', '.', $personne->nom_complet)) . '.' . $etablissement->id,
                'password_hash' => Hash::make($password),
                'email' => $demande->email_admin ?? $demande->email_soumetteur,
                'telephone' => $demande->telephone_admin ?? $demande->telephone_soumetteur,
                'role_id' => $roleAdmin->id,
                'actif' => true,
            ]);

            // 6. Attribution des permissions
            $toutesLesPermissions = Permission::where('name', 'not like', 'super_admin_%')
                ->where('guard_name', 'web')
                ->get();
                
            $utilisateur->givePermissionTo($toutesLesPermissions);

            // 7. Récupération du plan
            $plan = $demande->plan;
            $modePaiement = $demande->mode_paiement ?? 'mensuel';
            $dateDebut = now();
            $dateFin = $modePaiement === 'annuel' ? now()->addYear() : now()->addMonth();
            
            // 8. Création de la souscription
            $souscription = Souscription::create([
                'etablissement_id' => $etablissement->id,
                'plan_id' => $plan->id,
                'numero_souscription' => 'SUB-' . date('Ymd') . '-' . str_pad($etablissement->id, 4, '0', STR_PAD_LEFT),
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'date_prochaine_facture' => now()->addMonth(),
                'statut' => $plan->periode_essai_jours > 0 ? 'periode_essai' : 'active',
                'mode_paiement' => $modePaiement,
                'montant_souscrit' => $modePaiement === 'annuel' ? ($plan->prix_annuel ?? $plan->prix_mensuel * 12) : $plan->prix_mensuel,
                'devise_id' => $plan->devise_id,
                'periode_essai_fin' => $plan->periode_essai_jours > 0 ? now()->addDays($plan->periode_essai_jours) : null,
                'auto_renouvellement' => true,
            ]);

            // 9. Création de la première facture
            Facture::create([
                'souscription_id' => $souscription->id,
                'etablissement_id' => $etablissement->id,
                'numero_facture' => 'FAC-' . date('Ymd') . '-' . str_pad($souscription->id, 4, '0', STR_PAD_LEFT),
                'date_facture' => now(),
                'date_echeance' => now()->addDays(15),
                'periode_debut' => $dateDebut,
                'periode_fin' => $dateFin,
                'montant_ht' => $souscription->montant_souscrit,
                'montant_ttc' => $souscription->montant_souscrit,
                'devise_id' => $plan->devise_id,
                'statut_paiement' => 'impayee',
            ]);

            // 10. Mise à jour de la demande
            $demande->update([
                'statut' => 'valide',
                'date_traitement' => now(),
                'traite_par' => Auth::id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Demande validée avec succès. Établissement créé.',
                'redirect' => route('dashboard.super-admin.etablissements.show', $etablissement->id)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur validation demande', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la validation : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * REFUS D'UNE DEMANDE
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function refuserDemande(Request $request, $id)
    {
        $request->validate([
            'motif_refus' => 'required|string|min:5'
        ]);

        $demande = InscriptionEtablissementAttente::findOrFail($id);
        
        if ($demande->statut !== 'en_attente') {
            return response()->json([
                'success' => false,
                'message' => 'Cette demande a déjà été traitée'
            ], 400);
        }

        $demande->update([
            'statut' => 'refuse',
            'date_traitement' => now(),
            'traite_par' => Auth::id(),
            'motif_refus' => $request->motif_refus,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Demande refusée avec succès',
            'redirect' => route('dashboard.super-admin.etablissements.index', ['tab' => 'demandes'])
        ]);
    }

    /**
     * STATISTIQUES DES DEMANDES
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function demandesStats()
    {
        $stats = [
            'total' => InscriptionEtablissementAttente::count(),
            'en_attente' => InscriptionEtablissementAttente::where('statut', 'en_attente')->count(),
            'validees' => InscriptionEtablissementAttente::where('statut', 'valide')->count(),
            'refusees' => InscriptionEtablissementAttente::where('statut', 'refuse')->count(),
            'expirees' => InscriptionEtablissementAttente::where('statut', 'expire')->count(),
        ];

        return response()->json($stats);
    }

    /**
     * AFFICHAGE DES DOCUMENTS D'UNE DEMANDE (MODAL)
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function showDocuments($id)
    {
        try {
            $demande = InscriptionEtablissementAttente::findOrFail($id);
            
            $html = '<div class="list-group">';
            $hasDocuments = false;

            // Logo
            if ($demande->logo_path && Storage::disk('public')->exists($demande->logo_path)) {
                $hasDocuments = true;
                $url = Storage::url($demande->logo_path);
                $html .= '
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-image text-primary me-2"></i>
                        <strong>Logo</strong>
                        <br>
                        <small class="text-muted">' . basename($demande->logo_path) . '</small>
                    </div>
                    <div>
                        <a href="' . $url . '" target="_blank" class="btn btn-sm btn-outline-info me-1" title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . $url . '" download class="btn btn-sm btn-outline-primary" title="Télécharger">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                </div>';
            }

            // Agrément
            if ($demande->agrement_path && Storage::disk('public')->exists($demande->agrement_path)) {
                $hasDocuments = true;
                $url = Storage::url($demande->agrement_path);
                $html .= '
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-file-pdf text-danger me-2"></i>
                        <strong>Agrément</strong>
                        <br>
                        <small class="text-muted">' . basename($demande->agrement_path) . '</small>
                    </div>
                    <div>
                        <a href="' . $url . '" target="_blank" class="btn btn-sm btn-outline-info me-1" title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . $url . '" download class="btn btn-sm btn-outline-primary" title="Télécharger">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                </div>';
            }

            // Statuts
            if ($demande->statuts_path && Storage::disk('public')->exists($demande->statuts_path)) {
                $hasDocuments = true;
                $url = Storage::url($demande->statuts_path);
                $html .= '
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-file-pdf text-success me-2"></i>
                        <strong>Statuts</strong>
                        <br>
                        <small class="text-muted">' . basename($demande->statuts_path) . '</small>
                    </div>
                    <div>
                        <a href="' . $url . '" target="_blank" class="btn btn-sm btn-outline-info me-1" title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . $url . '" download class="btn btn-sm btn-outline-primary" title="Télécharger">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                </div>';
            }

            // Documents supplémentaires (multi-établissements)
            if ($demande->documents) {
                $documentsData = is_string($demande->documents) 
                    ? json_decode($demande->documents, true) 
                    : $demande->documents;
                
                $etablissements = $documentsData['etablissements'] ?? [];
                
                foreach ($etablissements as $index => $doc) {
                    $path = $doc['fichier'] ?? '';
                    if ($path && Storage::disk('public')->exists($path)) {
                        $hasDocuments = true;
                        $url = Storage::url($path);
                        $etablissementNom = $doc['etablissement'] ?? 'Document ' . ($index + 1);
                        $type = $doc['type'] ?? 'document';
                        $dateUpload = isset($doc['date_upload']) ? date('d/m/Y H:i', strtotime($doc['date_upload'])) : 'Date inconnue';
                        
                        $html .= '
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-file-pdf text-warning me-2"></i>
                                <strong>' . htmlspecialchars($etablissementNom) . '</strong>
                                <span class="text-muted ms-2">(' . htmlspecialchars($type) . ')</span>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>' . $dateUpload . '
                                </small>
                            </div>
                            <div>
                                <a href="' . $url . '" target="_blank" class="btn btn-sm btn-outline-info me-1" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="' . $url . '" download class="btn btn-sm btn-outline-primary" title="Télécharger">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        </div>';
                    }
                }
            }
            
            $html .= '</div>';
            
            if (!$hasDocuments) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun document trouvé'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'html' => $html
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement documents', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des documents: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * FORMULAIRE DE CRÉATION D'ÉTABLISSEMENT À PARTIR D'UNE DEMANDE
     * 
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function createFromDemand($id)
    {
        $demande = InscriptionEtablissementAttente::with('plan')->findOrFail($id);
        
        if ($demande->statut !== 'en_attente') {
            return redirect()->route('dashboard.super-admin.etablissements.index', ['tab' => 'demandes'])
                ->with('error', 'Cette demande a déjà été traitée.');
        }
        
        $plans = Plan::where('actif', true)->get();
        $devises = Devise::all();
        $typesEtablissement = ['prive', 'etatique', 'conventionne', 'confessionnel'];
        
        $premierEtablissement = null;
        if ($demande->documents) {
            $documentsData = is_string($demande->documents) 
                ? json_decode($demande->documents, true) 
                : $demande->documents;
            
            $etablissements = $documentsData['etablissements'] ?? [];
            $premierEtablissement = $etablissements[0] ?? null;
        }
        
        $demandeData = [
            'nom' => $premierEtablissement['etablissement'] ?? $demande->nom_etablissement ?? '',
            'sigle' => $demande->sigle ?? '',
            'type' => $demande->type_ecole ?? 'prive',
            'email' => $demande->email_contact ?? $demande->email_soumetteur ?? '',
            'telephone' => $demande->telephone_contact ?? $demande->telephone_soumetteur ?? '',
            'adresse' => $demande->adresse ?? '',
            'commune' => $demande->commune ?? '',
            'ville' => $demande->ville ?? 'Kinshasa',
            'numero_agrement' => $demande->numero_agrement ?? '',
            'plan_id' => $demande->plan_id,
            'nom_admin' => $demande->nom_admin ?? $demande->nom_soumetteur ?? '',
            'email_admin' => $demande->email_admin ?? $demande->email_soumetteur ?? '',
            'telephone_admin' => $demande->telephone_admin ?? $demande->telephone_soumetteur ?? '',
        ];
        
        return view('Home/Home-page/Super-admin/Etablissements/form-etablissement', compact(
            'demande',
            'demandeData',
            'plans',
            'devises',
            'typesEtablissement',
            'premierEtablissement'
        ));
    }

    /**
     * SUPPRESSION DÉFINITIVE D'UNE DEMANDE
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyDemand($id)
    {
        try {
            $demande = InscriptionEtablissementAttente::findOrFail($id);
            
            // Suppression des fichiers associés
            if ($demande->logo_path && Storage::disk('public')->exists($demande->logo_path)) {
                Storage::disk('public')->delete($demande->logo_path);
            }
            
            if ($demande->agrement_path && Storage::disk('public')->exists($demande->agrement_path)) {
                Storage::disk('public')->delete($demande->agrement_path);
            }
            
            if ($demande->statuts_path && Storage::disk('public')->exists($demande->statuts_path)) {
                Storage::disk('public')->delete($demande->statuts_path);
            }
            
            // Suppression des documents supplémentaires
            if ($demande->documents) {
                $documentsData = is_string($demande->documents) 
                    ? json_decode($demande->documents, true) 
                    : $demande->documents;
                
                $etablissements = $documentsData['etablissements'] ?? [];
                
                foreach ($etablissements as $doc) {
                    if (isset($doc['fichier']) && Storage::disk('public')->exists($doc['fichier'])) {
                        Storage::disk('public')->delete($doc['fichier']);
                    }
                }
            }
            
            $demande->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Demande supprimée définitivement',
                'redirect' => route('dashboard.super-admin.etablissements.index', ['tab' => 'demandes'])
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur suppression demande', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression'
            ], 500);
        }
    }

    /**
     * CRÉATION D'ÉTABLISSEMENT À PARTIR DU FORMULAIRE PRÉ-REMPLI
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeFromDemand(Request $request)
    {
        $request->validate([
            'demande_id' => 'required|exists:inscriptions_etablissements_attente,id',
            'nom' => 'required|string|max:200',
            'email' => 'required|email|unique:etablissements,email',
            'telephone' => 'required|string|max:20',
            'type' => 'required|in:prive,etatique,conventionne,confessionnel',
            'adresse' => 'nullable|string',
            'commune' => 'nullable|string',
            'ville' => 'nullable|string',
            'numero_agrement' => 'nullable|string',
            'nom_admin' => 'required|string|max:200',
            'email_admin' => 'required|email|unique:utilisateurs,email',
            'telephone_admin' => 'required|string|max:20',
            'plan_id' => 'required|exists:plans,id',
            'mode_paiement' => 'required|in:mensuel,annuel',
            'password' => 'required|min:6',
        ]);

        DB::beginTransaction();
        
        try {
            $demande = InscriptionEtablissementAttente::findOrFail($request->demande_id);
            
            // 1. Création de l'établissement
            $etablissement = Etablissement::create([
                'nom' => $request->nom,
                'sigle' => $request->sigle,
                'type' => $request->type,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'adresse' => $request->adresse,
                'commune' => $request->commune,
                'ville' => $request->ville,
                'numero_agrement' => $request->numero_agrement,
                'devise_base_id' => 1,
                'active' => true,
            ]);

            // 2. Création des rôles
            $this->creerRolesPourEtablissement($etablissement);

            // 3. Création de la personne admin
            $personne = Personne::create([
                'type' => 'administratif',
                'nom_complet' => $request->nom_admin,
                'etablissement_id' => $etablissement->id,
            ]);

            // 4. Récupération du rôle ADMIN_ECOLE
            $roleAdmin = Role::where('code_role', 'ADMIN_ECOLE')
                ->where('etablissement_id', $etablissement->id)
                ->first();
            
            // 5. Création de l'utilisateur admin
            $utilisateur = Utilisateur::create([
                'personne_id' => $personne->id,
                'username' => $request->username ?? $request->email,
                'password_hash' => Hash::make($request->password),
                'email' => $request->email_admin,
                'telephone' => $request->telephone_admin,
                'role_id' => $roleAdmin->id,
                'actif' => true,
            ]);

            // 6. Attribution des permissions
            $toutesLesPermissions = Permission::where('name', 'not like', 'super_admin_%')
                ->where('guard_name', 'web')
                ->get();
                
            $utilisateur->givePermissionTo($toutesLesPermissions);

            // 7. Récupération du plan
            $plan = Plan::find($request->plan_id);
            $dateDebut = now();
            $dateFin = $request->mode_paiement === 'annuel' ? now()->addYear() : now()->addMonth();
            
            // 8. Création de la souscription
            $souscription = Souscription::create([
                'etablissement_id' => $etablissement->id,
                'plan_id' => $plan->id,
                'numero_souscription' => 'SUB-' . date('Ymd') . '-' . str_pad($etablissement->id, 4, '0', STR_PAD_LEFT),
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'date_prochaine_facture' => now()->addMonth(),
                'statut' => $plan->periode_essai_jours > 0 ? 'periode_essai' : 'active',
                'mode_paiement' => $request->mode_paiement,
                'montant_souscrit' => $request->mode_paiement === 'annuel' ? ($plan->prix_annuel ?? $plan->prix_mensuel * 12) : $plan->prix_mensuel,
                'devise_id' => $plan->devise_id,
                'periode_essai_fin' => $plan->periode_essai_jours > 0 ? now()->addDays($plan->periode_essai_jours) : null,
                'auto_renouvellement' => true,
            ]);

            // 9. Création de la première facture
            Facture::create([
                'souscription_id' => $souscription->id,
                'etablissement_id' => $etablissement->id,
                'numero_facture' => 'FAC-' . date('Ymd') . '-' . str_pad($souscription->id, 4, '0', STR_PAD_LEFT),
                'date_facture' => now(),
                'date_echeance' => now()->addDays(15),
                'periode_debut' => $dateDebut,
                'periode_fin' => $dateFin,
                'montant_ht' => $souscription->montant_souscrit,
                'montant_ttc' => $souscription->montant_souscrit,
                'devise_id' => $plan->devise_id,
                'statut_paiement' => 'impayee',
            ]);

            // 10. Mise à jour de la demande
            $demande->update([
                'statut' => 'valide',
                'date_traitement' => now(),
                'traite_par' => Auth::id(),
            ]);

            DB::commit();

            return redirect()->route('dashboard.super-admin.etablissements.show', $etablissement->id)
                ->with('success', 'Établissement créé avec succès à partir de la demande.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création établissement depuis demande', [
                'demande_id' => $request->demande_id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la création : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * TÉLÉCHARGEMENT DU LOGO D'UNE DEMANDE
     * 
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadLogo($id)
    {
        $demande = InscriptionEtablissementAttente::findOrFail($id);
        
        if (!$demande->logo_path || !Storage::disk('public')->exists($demande->logo_path)) {
            abort(404, 'Logo non trouvé');
        }
        
        $fullPath = Storage::disk('public')->path($demande->logo_path);
        $nomFichier = 'logo_' . Str::slug($demande->nom_soumetteur) . '.' . pathinfo($demande->logo_path, PATHINFO_EXTENSION);
        
        return response()->download($fullPath, $nomFichier);
    }

    /**
     * TÉLÉCHARGEMENT DE L'AGRÉMENT D'UNE DEMANDE
     * 
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadAgrement($id)
    {
        $demande = InscriptionEtablissementAttente::findOrFail($id);
        
        if (!$demande->agrement_path || !Storage::disk('public')->exists($demande->agrement_path)) {
            abort(404, 'Agrément non trouvé');
        }
        
        $fullPath = Storage::disk('public')->path($demande->agrement_path);
        $nomFichier = 'agrement_' . Str::slug($demande->nom_soumetteur) . '.pdf';
        
        return response()->download($fullPath, $nomFichier);
    }

    /**
     * TÉLÉCHARGEMENT DES STATUTS D'UNE DEMANDE
     * 
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadStatuts($id)
    {
        $demande = InscriptionEtablissementAttente::findOrFail($id);
        
        if (!$demande->statuts_path || !Storage::disk('public')->exists($demande->statuts_path)) {
            abort(404, 'Statuts non trouvés');
        }
        
        $fullPath = Storage::disk('public')->path($demande->statuts_path);
        $nomFichier = 'statuts_' . Str::slug($demande->nom_soumetteur) . '.pdf';
        
        return response()->download($fullPath, $nomFichier);
    }

    /**
     * RÉCUPÉRATION DES URLS DES DOCUMENTS D'UNE DEMANDE (AJAX)
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDocumentsUrls($id)
    {
        $demande = InscriptionEtablissementAttente::findOrFail($id);
        
        $documents = [
            'logo' => $demande->logo_path ? Storage::url($demande->logo_path) : null,
            'agrement' => $demande->agrement_path ? Storage::url($demande->agrement_path) : null,
            'statuts' => $demande->statuts_path ? Storage::url($demande->statuts_path) : null,
            'has_logo' => !is_null($demande->logo_path),
            'has_agrement' => !is_null($demande->agrement_path),
            'has_statuts' => !is_null($demande->statuts_path),
        ];
        
        if ($demande->documents) {
            $documentsData = is_string($demande->documents) 
                ? json_decode($demande->documents, true) 
                : $demande->documents;
            
            $documents['documents_supplementaires'] = $documentsData['etablissements'] ?? [];
        }
        
        return response()->json($documents);
    }
}