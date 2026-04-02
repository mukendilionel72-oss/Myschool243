<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaiementFormRequest;
use App\Models\AnneesScolaire;
use App\Models\Devise;
use App\Models\Eleve;
use App\Models\Etablissement;
use App\Models\FrScolaire;
use App\Models\Paiement;
use App\Models\Utilisateur;
use App\Notifications\PaiementRecuNotification;
use App\Notifications\PaiementEnRetardNotification;
use App\Notifications\FactureGenereeNotification;
use App\Traits\CheckUserRole;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaiementsController extends Controller
{
    use CheckUserRole;

    // ============================================
    // 1. LISTE, RECHERCHE ET FILTRES
    // ============================================
    
    /**
     * Affiche la liste paginée des paiements
     */
   public function index(Request $request): View
{
    $user = Auth::user();
    $isSuperAdmin = $this->isSuperAdmin($user);
    
    // Requête de base avec relations
    $paiements = $this->buildPaiementsQuery($request);
    
    // Regroupement par élève/frais
    $paiementsGroupes = $this->groupPaiements($paiements);
    
    // Pagination
    $paiements = $this->paginateCollection($paiementsGroupes, 15);
    
    // Statistiques
    $service = app(\App\Services\PaiementService::class);
    $etablissementId = $this->getUserEtablissementId($user);
    $stats = $service->getStatistiquesGlobales($etablissementId, $isSuperAdmin);
    
    // Données pour les filtres
    $filterData = $this->getFilterData($user, $isSuperAdmin);
    
    // Vue
    return view('components.paiements.index', array_merge(
        [
            'paiements' => $paiements,
            'stats' => $stats,
            'sortBy' => $request->get('sort_by', 'date_paiement'),
            'sortDir' => $request->get('sort_dir', 'desc'),
            'isSuperAdmin' => $isSuperAdmin,
            'etablissementId' => $etablissementId,
        ],
        $filterData
    ));
}
    
    /**
     * Construit la requête des paiements avec filtres
     */
    private function buildPaiementsQuery(Request $request)
    {
        Log::info('═══════════════════════════════════════════');
        Log::info('📊 buildPaiementsQuery - DÉBUT');
        Log::info('📌 Request filters:', [
            'search' => $request->search,
            'statut' => $request->statut,
            'frais_id' => $request->frais_id,
            'devise_id' => $request->devise_id,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);
        
        // ✅ Scope automatique
        $query = Paiement::with([
            'eleve.inscription', 
            'eleve.classe.section',
            'eleve.classe.option',
            'frscolaire', 
            'devise', 
            'etablissement',
            'annees_scolaire'
        ]);

        Log::info('🔨 Requête initiale construite avec relations');

        // Application des filtres
        $query = $this->applySearchFilters($query, $request);

        // Tri
        $sortBy = $request->get('sort_by', 'date_paiement');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);
        
        Log::info('🔍 Tri appliqué', ['sort_by' => $sortBy, 'sort_dir' => $sortDir]);

        // Exécution
        $results = $query->get();
        $count = $results->count();
        
        Log::info('✅ Requête exécutée', ['nombre_resultats' => $count]);
        
        if ($count > 0) {
            $etablissementsIds = $results->pluck('etablissement_id')->unique()->toArray();
            Log::info('🏢 Établissements trouvés dans les résultats:', $etablissementsIds);
            
            $premier = $results->first();
            Log::info('📋 Premier résultat:', [
                'id' => $premier->id,
                'eleve_id' => $premier->eleve_id,
                'etablissement_id' => $premier->etablissement_id,
                'montant' => $premier->montant_paye,
                'statut' => $premier->statut
            ]);
        } else {
            Log::warning('⚠️ Aucun résultat trouvé pour cette requête');
        }
        
        Log::info('═══════════════════════════════════════════');

        return $results;
    }

    /**
     * Applique les filtres de recherche
     */
    private function applySearchFilters($query, Request $request)
    {
        Log::info('🔎 applySearchFilters - DÉBUT');

        $filters = [
            'statut' => 'statut',
            'frais_id' => 'frais_id',
            'devise_id' => 'devise_id',
        ];
        
        foreach ($filters as $input => $column) {
            if ($request->filled($input)) {
                $value = $request->$input;
                Log::info('   Filtre appliqué', [$column => $value]);
                $query->where($column, $value);
            }
        }
        
        if ($request->filled('date_debut')) {
            Log::info('   Filtre date_debut >= ' . $request->date_debut);
            $query->whereDate('date_paiement', '>=', $request->date_debut);
        }
        
        if ($request->filled('date_fin')) {
            Log::info('   Filtre date_fin <= ' . $request->date_fin);
            $query->whereDate('date_paiement', '<=', $request->date_fin);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            Log::info('   🔍 Recherche texte: "' . $search . '"');
            $query->where(function($q) use ($search) {
                $q->where('motif', 'like', "%{$search}%")
                  ->orWhereHas('eleve.inscription', function($sub) use ($search) {
                      $sub->where('nom_complet_eleve', 'like', "%{$search}%");
                  })
                  ->orWhereHas('frscolaire', function($sub) use ($search) {
                      $sub->where('designation', 'like', "%{$search}%");
                  });
            });
        }
        
        Log::info('✅ applySearchFilters - FIN');
        return $query;
    }
 
    /**
     * Regroupe les paiements par élève et frais
     */
    private function groupPaiements($paiements)
    {
        $groupes = $paiements->groupBy(function($paiement) {
            return $paiement->eleve_id . '-' . ($paiement->frais_id ?? 'libre-' . $paiement->id);
        });
        
        $paiementsGroupes = collect();
        $service = app(\App\Services\PaiementService::class);
        
        foreach ($groupes as $groupe) {
            $premier = $groupe->first();
            
            if ($premier->frais_id) {
                $paiementGroupe = $this->createGroupePaiement($premier, $groupe, $service);
                $paiementGroupe->all_ids = $groupe->pluck('id')->toArray();
                $paiementsGroupes->push($paiementGroupe);
            } else {
                $paiementGroupe = $premier;
                $paiementGroupe->all_ids = [$premier->id];
                $paiementsGroupes->push($paiementGroupe);
            }
        }
        
        return $paiementsGroupes->sortByDesc('date_paiement');
    }

    /**
     * Crée un objet de paiement groupé
     */
    private function createGroupePaiement($premier, $groupe, $service)
    {
        $paiementGroupe = new \stdClass();
        $paiementGroupe->id = $premier->id;
        $paiementGroupe->eleve = $premier->eleve;
        $paiementGroupe->eleve_id = $premier->eleve_id;
        $paiementGroupe->frscolaire = $premier->frscolaire;
        $paiementGroupe->frais_id = $premier->frais_id;
        $paiementGroupe->devise = $premier->devise;
        $paiementGroupe->etablissement = $premier->etablissement;
        $paiementGroupe->annees_scolaire = $premier->annees_scolaire;
        $paiementGroupe->motif = $premier->motif;
        $paiementGroupe->date_paiement = $groupe->max('date_paiement');
        $paiementGroupe->montant_paye = $groupe->sum('montant_paye');
        $paiementGroupe->nombre_paiements = $groupe->count();
        $paiementGroupe->statut = $service->getStatutPaiement($premier->eleve_id, $premier->frais_id);
        $paiementGroupe->reste_a_payer = $service->getResteAPayer($premier->eleve_id, $premier->frais_id);
        $paiementGroupe->total_paye = $service->getTotalPaye($premier->eleve_id, $premier->frais_id);
        
        return $paiementGroupe;
    }

    /**
     * Pagine une collection
     */
    private function paginateCollection($collection, $perPage)
    {
        $currentPage = request()->get('page', 1);
        $pagedItems = $collection->forPage($currentPage, $perPage);
        
        return new \Illuminate\Pagination\LengthAwarePaginator(
            $pagedItems->values(),
            $collection->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    /**
     * Récupère les données pour les filtres
     */
    private function getFilterData($user, bool $isSuperAdmin)
    {
        if ($isSuperAdmin) {
            return [
                'eleves' => Eleve::with('inscription')
                    ->where('statut', 'actif')
                    ->latest()
                    ->limit(100)
                    ->get(),
                'frais' => FrScolaire::with('devise')
                    ->where('actif', true)
                    ->orderBy('designation')
                    ->get(),
                'etablissements' => Etablissement::where('active', true)->orderBy('nom')->get(),
                'academicYears' => AnneesScolaire::orderBy('date_debut', 'desc')->get(),
                'devises' => Devise::where('active', true)->orderBy('code')->get(),
                'statuts' => ['complet' => 'Complet', 'partiel' => 'Partiel', 'annule' => 'Annulé', 'en_retard' => 'En retard'],
            ];
        }
        
        // ✅ Scope automatique
        return [
            'eleves' => Eleve::with('inscription')
                ->where('statut', 'actif')
                ->latest()
                ->limit(100)
                ->get(),
            'frais' => FrScolaire::with('devise')
                ->where('actif', true)
                ->orderBy('designation')
                ->get(),
            'etablissements' => Etablissement::where('active', true)->get(),
            'academicYears' => AnneesScolaire::orderBy('date_debut', 'desc')->get(),
            'devises' => Devise::where('active', true)->orderBy('code')->get(),
            'statuts' => ['complet' => 'Complet', 'partiel' => 'Partiel', 'annule' => 'Annulé', 'en_retard' => 'En retard'],
        ];
    }

    /**
     * Recherche de paiements pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // ✅ Scope automatique
        $paiements = Paiement::with(['eleve', 'eleve.inscription', 'frscolaire', 'devise'])
            ->where(function($q) use ($query) {
                $q->where('motif', 'like', "%{$query}%")
                  ->orWhereHas('eleve', function($sub) use ($query) {
                      $sub->where('matricule', 'like', "%{$query}%")
                          ->orWhereHas('inscription', function($ins) use ($query) {
                              $ins->where('nom_complet_eleve', 'like', "%{$query}%");
                          });
                  })
                  ->orWhereHas('frscolaire', function($sub) use ($query) {
                      $sub->where('designation', 'like', "%{$query}%");
                  });
            })
            ->limit(20)
            ->orderBy('date_paiement', 'desc')
            ->get()
            ->map(function($paiement) {
                return [
                    'id' => $paiement->id,
                    'text' => $paiement->eleve->inscription->nom_complet_eleve . ' - ' . number_format($paiement->montant_paye, 0, ',', ' ') . ' ' . ($paiement->devise->code ?? 'FC'),
                    'eleve' => $paiement->eleve->inscription->nom_complet_eleve ?? 'N/A',
                    'matricule' => $paiement->eleve->matricule ?? 'N/A',
                    'montant' => $paiement->montant_paye,
                    'montant_formate' => number_format($paiement->montant_paye, 0, ',', ' ') . ' ' . ($paiement->devise->code ?? 'FC'),
                    'devise' => $paiement->devise->code ?? 'FC',
                    'frais' => $paiement->frscolaire->designation ?? 'Paiement libre',
                    'date' => $paiement->date_paiement->format('d/m/Y H:i'),
                    'statut' => $paiement->statut,
                    'statut_libelle' => $this->getStatutLibelle($paiement->statut),
                    'statut_couleur' => $this->getStatutCouleur($paiement->statut),
                ];
            });
        
        return response()->json($paiements);
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        $user = Auth::user();
        $isSuperAdmin = $this->isSuperAdmin($user);
        
        // ✅ Scope automatique
        $paiements = Paiement::with('devise')
            ->where('statut', '!=', 'annule')
            ->get();
        
        // Calcul des statistiques
        $parDevise = [];
        $montantTotal = 0;
        $complets = 0;
        $partiels = 0;
        $annules = 0;
        $enRetard = 0;
        
        foreach ($paiements as $p) {
            $montantTotal += $p->montant_paye;
            
            switch($p->statut) {
                case 'complet': $complets++; break;
                case 'partiel': $partiels++; break;
                case 'annule': $annules++; break;
                case 'en_retard': $enRetard++; break;
            }
            
            $codeDevise = $p->devise->code ?? 'FC';
            if (!isset($parDevise[$codeDevise])) {
                $parDevise[$codeDevise] = 0;
            }
            $parDevise[$codeDevise] += $p->montant_paye;
        }
        
        // ✅ Scope automatique pour les élèves
        $eleves = Eleve::where('statut', 'actif')->get();
        $totalAttendu = 0;
        
        foreach ($eleves as $eleve) {
            if ($eleve->classe_actuelle_id) {
                $fraisClasse = FrScolaire::where('actif', true)
                    ->where(function($q) use ($eleve) {
                        $q->where('classe_id', $eleve->classe_actuelle_id)
                          ->orWhereNull('classe_id');
                    })
                    ->get();
                
                foreach ($fraisClasse as $frais) {
                    $totalAttendu += $frais->montant;
                }
            }
        }
        
        $stats = [
            'total' => $paiements->count(),
            'montant_total' => $montantTotal,
            'total_attendu' => $totalAttendu,
            'pourcentage' => $totalAttendu > 0 ? round(($montantTotal / $totalAttendu) * 100, 2) : 0,
            'aujourd_hui' => [
                'nombre' => $paiements->filter(function($p) {
                    return $p->date_paiement->toDateString() == now()->toDateString();
                })->count(),
                'montant' => $paiements->filter(function($p) {
                    return $p->date_paiement->toDateString() == now()->toDateString();
                })->sum('montant_paye'),
            ],
            'cette_semaine' => [
                'nombre' => $paiements->filter(function($p) {
                    return $p->date_paiement >= now()->startOfWeek() && $p->date_paiement <= now()->endOfWeek();
                })->count(),
                'montant' => $paiements->filter(function($p) {
                    return $p->date_paiement >= now()->startOfWeek() && $p->date_paiement <= now()->endOfWeek();
                })->sum('montant_paye'),
            ],
            'ce_mois' => [
                'nombre' => $paiements->filter(function($p) {
                    return $p->date_paiement->month == now()->month && $p->date_paiement->year == now()->year;
                })->count(),
                'montant' => $paiements->filter(function($p) {
                    return $p->date_paiement->month == now()->month && $p->date_paiement->year == now()->year;
                })->sum('montant_paye'),
            ],
            'par_statut' => [
                'complet' => $complets,
                'partiel' => $partiels,
                'annule' => $annules,
                'en_retard' => $enRetard,
            ],
            'par_devise' => $parDevise,
        ];
        
        return response()->json($stats);
    }

    private function getStatutLibelle($statut): string
    {
        return match($statut) {
            'complet' => 'Complet',
            'partiel' => 'Partiel',
            'annule' => 'Annulé',
            'en_retard' => 'En retard',
            default => 'Inconnu',
        };
    }

    private function getStatutCouleur($statut): string
    {
        return match($statut) {
            'complet' => 'success',
            'partiel' => 'warning',
            'annule' => 'danger',
            'en_retard' => 'dark',
            default => 'secondary',
        };
    }

    // ============================================
    // 2. CRÉATION DE PAIEMENTS
    // ============================================

    public function create(): View
    {
        $user = Auth::user();
        $isSuperAdmin = $this->isSuperAdmin($user);
        
        $devises = Devise::where('active', true)->orderBy('code')->get();
        
        // ✅ Scope automatique
        $eleves = Eleve::with(['inscription', 'classe', 'classe.option', 'classe.section'])
            ->where('statut', 'actif')
            ->orderBy('id', 'desc')
            ->get();
            
        $frais = FrScolaire::with('devise')
            ->where('actif', true)
            ->orderBy('designation')
            ->get();
            
        $etablissements = Etablissement::where('active', true)->get();
        
        $academicYears = AnneesScolaire::where('statut', 'en_cours')->get();
        
        $currentAcademicYear = $academicYears->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        return view('components.paiements.create', compact(
            'eleves',
            'frais',
            'devises',
            'etablissements',
            'academicYears',
            'currentAcademicYear'
        ));
    }

    public function createMultiple(): View
    {
        $devises = Devise::where('active', true)->orderBy('code')->get();
        
        // Établissement pré-sélectionné
        $etablissementId = null;
        $user = Auth::user();
        if ($user->personne && $user->personne->etablissement_id) {
            $etablissementId = $user->personne->etablissement_id;
        } elseif ($user->enseignant && $user->enseignant->etablissement_id) {
            $etablissementId = $user->enseignant->etablissement_id;
        }
        
        // ✅ Scope automatique
        $eleves = Eleve::with([
            'inscription', 
            'classe', 
            'classe.option', 
            'classe.section'
        ])
            ->where('statut', 'actif')
            ->orderBy('id', 'desc')
            ->get();
            
        $frais = FrScolaire::with('devise', 'classe')
            ->where('actif', true)
            ->orderBy('designation')
            ->get();
            
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        $currentAcademicYear = $academicYears->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        return view('components.paiements.paiement-create-multiple', compact(
            'eleves',
            'frais',
            'devises',
            'etablissements',
            'academicYears',
            'currentAcademicYear',
            'etablissementId'
        ));
    }
    
    public function getEleveInfo($eleveId): JsonResponse
    {
        // ✅ Scope automatique
        $eleve = Eleve::with([
            'inscription', 
            'classe', 
            'classe.option', 
            'classe.section', 
            'user'
        ])
            ->where('id', $eleveId)
            ->where('statut', 'actif')
            ->first();
        
        if (!$eleve) {
            return response()->json(['success' => false, 'message' => 'Élève non trouvé']);
        }
        
        // Nom complet de la classe
        $classeNom = $eleve->classe->nom ?? '';
        if ($eleve->classe && $eleve->classe->option) {
            $classeNom .= ' - ' . $eleve->classe->option->nom_option;
        }
        if ($eleve->classe && $eleve->classe->section) {
            $classeNom .= ' (' . ($eleve->classe->section->nom_section ?? $eleve->classe->section->nom) . ')';
        }
        
        $fraisDisponibles = FrScolaire::where('actif', true)
            ->where(function($q) use ($eleve) {
                $q->where('classe_id', $eleve->classe_actuelle_id)
                  ->orWhereNull('classe_id');
            })
            ->get();
        
        $fraisRestants = [];
        
        foreach ($fraisDisponibles as $frais) {
            $totalPaye = Paiement::where('eleve_id', $eleve->id)
                ->where('frais_id', $frais->id)
                ->where('statut', '!=', 'annule')
                ->sum('montant_paye');
            
            if ($totalPaye < $frais->montant) {
                $fraisRestants[] = [
                    'id' => $frais->id,
                    'designation' => $frais->designation,
                    'montant_total' => $frais->montant,
                    'montant_total_formate' => number_format($frais->montant, 0, ',', ' ') . ' ' . ($frais->devise->code ?? 'FC'),
                    'reste' => $frais->montant - $totalPaye,
                    'reste_formate' => number_format($frais->montant - $totalPaye, 0, ',', ' ') . ' ' . ($frais->devise->code ?? 'FC'),
                    'devise_id' => $frais->devise_id,
                    'devise_code' => $frais->devise->code ?? 'FC',
                ];
            }
        }
        
        return response()->json([
            'success' => true,
            'eleve' => [
                'id' => $eleve->id,
                'nom' => $eleve->inscription->nom_complet_eleve ?? '',
                'matricule' => $eleve->matricule ?? '',
                'classe' => $classeNom,
                'etablissement_id' => $eleve->inscription->etablissement_id ?? '',
                'a_compte_user' => $eleve->user ? true : false,
            ],
            'frais_restants' => $fraisRestants
        ]);
    }

    public function editMultiple(Request $request): View|RedirectResponse
    {
        Log::info('editMultiple paiements appelé', [
            'ids' => $request->query('ids'),
            'url' => $request->fullUrl()
        ]);
        
        $ids = $request->query('ids');
        
        if (!$ids) {
            Log::warning('editMultiple paiements: Aucun ID reçu');
            return redirect()->route('admin.paiements.index')
                ->with('error', 'Aucun paiement sélectionné pour la modification.');
        }
        
        $paiementIds = explode(',', $ids);
        
        if (empty($paiementIds)) {
            Log::warning('editMultiple paiements: IDs invalides', ['ids' => $ids]);
            return redirect()->route('admin.paiements.index')
                ->with('error', 'IDs de paiements invalides.');
        }
        
        Log::info('editMultiple paiements: IDs reçus', ['paiementIds' => $paiementIds]);
        
        // ✅ Scope automatique
        $paiements = Paiement::with([
            'eleve', 
            'eleve.inscription', 
            'eleve.classe.option', 
            'eleve.classe.section', 
            'frscolaire', 
            'devise', 
            'etablissement', 
            'annees_scolaire'
        ])
            ->whereIn('id', $paiementIds)
            ->get();
        
        Log::info('editMultiple paiements: Paiements trouvés', [
            'count' => $paiements->count(),
            'ids_trouves' => $paiements->pluck('id')->toArray()
        ]);
        
        if ($paiements->count() !== count($paiementIds)) {
            $idsTrouves = $paiements->pluck('id')->toArray();
            $idsManquants = array_diff($paiementIds, $idsTrouves);
            
            Log::warning('editMultiple paiements: Paiements manquants', ['ids_manquants' => $idsManquants]);
            
            return redirect()->route('admin.paiements.index')
                ->with('error', 'Certains paiements sélectionnés n\'existent pas (IDs: ' . implode(', ', $idsManquants) . ').');
        }
        
        $annules = $paiements->where('statut', 'annule');
        if ($annules->isNotEmpty()) {
            $ids = $annules->pluck('id')->implode(', ');
            
            Log::warning('editMultiple paiements: Paiements annulés détectés', ['ids' => $ids]);
            
            return redirect()->route('admin.paiements.index')
                ->with('error', "Impossible de modifier des paiements annulés (IDs: {$ids})");
        }
        
        $devises = Devise::where('active', true)->orderBy('code')->get();
        
        // ✅ Scope automatique
        $eleves = Eleve::with(['inscription', 'classe', 'classe.option', 'classe.section'])
            ->where('statut', 'actif')
            ->orderBy('id', 'desc')
            ->get();
            
        $frais = FrScolaire::with('devise')
            ->where('actif', true)
            ->orderBy('designation')
            ->get();
            
        $etablissements = Etablissement::where('active', true)->get();
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        $currentAcademicYear = $academicYears->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $firstPaiement = $paiements->first();
        
        try {
            $view = view('components.paiements.paiement-create-multiple', [
                'eleves' => $eleves,
                'frais' => $frais,
                'devises' => $devises,
                'etablissements' => $etablissements,
                'academicYears' => $academicYears,
                'currentAcademicYear' => $currentAcademicYear,
                'paiements' => $paiements,
                'firstPaiement' => $firstPaiement,
                'isEditMode' => true,
                'isMassEdit' => true,
                'form_action' => route('admin.paiements.update.multiple'),
                'form_method' => 'PUT',
                'batch_id' => 'EDIT-PAIEMENT-' . strtoupper(Str::random(10)) . '-' . $paiementIds[0],
            ]);
            
            Log::info('editMultiple paiements: Rendu effectué avec succès');
            return $view;
            
        } catch (\Exception $e) {
            Log::error('editMultiple paiements: Erreur lors du rendu', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.paiements.index')
                ->with('error', 'Erreur lors du chargement du formulaire: ' . $e->getMessage());
        }
    }

    /**
     * Création simple d'un paiement
     */
    public function store(PaiementFormRequest $req): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $data = $req->validated();
            $user = Auth::user();
            
            // ✅ Scope automatique
            $eleve = Eleve::with([
                'inscription', 
                'classe.option', 
                'classe.section', 
                'parents.utilisateur', 
                'user'
            ])
                ->where('id', $data['eleve_id'])
                ->where('statut', 'actif')
                ->first();
            
            if (!$eleve) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'L\'élève sélectionné n\'existe pas ou n\'est pas actif.');
            }
            
            // Forcer l'établissement depuis l'inscription
            $data['etablissement_id'] = $eleve->inscription->etablissement_id;
            
            if (isset($data['frais_id']) && $data['frais_id']) {
                // ✅ Scope automatique
                $frais = FrScolaire::where('id', $data['frais_id'])
                    ->where('actif', true)
                    ->first();
                
                if (!$frais) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Le frais sélectionné n\'existe pas ou n\'est pas actif.');
                }
                
                if ($frais->devise_id != $data['devise_id']) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'La devise du paiement doit correspondre à celle du frais.');
                }
                
                $totalDejaPaye = Paiement::where('eleve_id', $data['eleve_id'])
                    ->where('frais_id', $data['frais_id'])
                    ->where('statut', '!=', 'annule')
                    ->sum('montant_paye');
                
                $nouveauTotal = $totalDejaPaye + $data['montant_paye'];
                $data['reste_a_payer'] = max(0, $frais->montant - $nouveauTotal);
                
                if ($nouveauTotal >= $frais->montant) {
                    $data['statut'] = 'complet';
                } else {
                    $data['statut'] = 'partiel';
                }
                
                Log::info('Calcul statut paiement', [
                    'frais_montant' => $frais->montant,
                    'total_deja_paye' => $totalDejaPaye,
                    'montant_actuel' => $data['montant_paye'],
                    'nouveau_total' => $nouveauTotal,
                    'statut_calcule' => $data['statut']
                ]);
                
            } else {
                $data['reste_a_payer'] = 0;
            }
            
            if (!isset($data['annee_scolaire_id'])) {
                // ✅ Scope automatique
                $anneeEnCours = AnneesScolaire::where('statut', 'en_cours')
                    ->where('etablissement_id', $data['etablissement_id'])
                    ->first();
                $data['annee_scolaire_id'] = $anneeEnCours->id ?? null;
            }
            
            if (!$data['annee_scolaire_id']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Impossible de déterminer l\'année scolaire.');
            }
            
            $data['batch_id'] = 'PAIEMENT-' . strtoupper(Str::random(10));
            
            $paiement = Paiement::create($data);
            
            if ($paiement->statut === 'complet' && $paiement->frais_id) {
                $updated = Paiement::where('eleve_id', $paiement->eleve_id)
                    ->where('frais_id', $paiement->frais_id)
                    ->where('id', '!=', $paiement->id)
                    ->where('statut', 'partiel')
                    ->update(['statut' => 'complet']);
                
                Log::info('Anciens paiements partiels mis à jour vers COMPLET', [
                    'eleve_id' => $paiement->eleve_id,
                    'frais_id' => $paiement->frais_id,
                    'nombre_paiements_mis_a_jour' => $updated
                ]);
            }
            
            // Notifications
            if ($eleve->parents) {
                foreach ($eleve->parents as $parent) {
                    if ($parent->utilisateur) {
                        $parent->utilisateur->notify(new PaiementRecuNotification($paiement, $eleve));
                    }
                }
            }
            
            if ($eleve->user) {
                $eleve->user->notify(new PaiementRecuNotification($paiement, $eleve));
                Log::info('Notification envoyée à l\'élève', [
                    'eleve_id' => $eleve->id,
                    'paiement_id' => $paiement->id
                ]);
            } else {
                Log::warning('L\'élève n\'a pas de compte utilisateur', [
                    'eleve_id' => $eleve->id,
                    'nom' => $eleve->inscription->nom_complet_eleve ?? 'Inconnu'
                ]);
            }
            
            $numeroFacture = 'FACT-' . date('Ymd') . '-' . str_pad($paiement->id, 6, '0', STR_PAD_LEFT);
            
            if ($eleve->parents) {
                foreach ($eleve->parents as $parent) {
                    if ($parent->utilisateur) {
                        $parent->utilisateur->notify(new FactureGenereeNotification($paiement, $eleve, $numeroFacture));
                    }
                }
            }
            
            if ($eleve->user) {
                $eleve->user->notify(new FactureGenereeNotification($paiement, $eleve, $numeroFacture));
            }
            
            if ($paiement->frais_id) {
                $this->verifierIntegritePaiement($paiement);
            }
            
            DB::commit();
            
            Log::info('Paiement créé', [
                'paiement_id' => $paiement->id,
                'eleve_id' => $paiement->eleve_id,
                'montant' => $paiement->montant_paye,
                'statut' => $paiement->statut,
                'etablissement_id' => $paiement->etablissement_id
            ]);
            
            return redirect()
                ->route('admin.paiements.show', $paiement->id)
                ->with('success', 'Paiement enregistré avec succès!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création paiement', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $req->all()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de l\'enregistrement du paiement: ' . $e->getMessage());
        }
    }

    public function storeMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            // Validation rapide
            $validator = Validator::make($request->all(), [
                'paiements' => 'required|array|min:1',
                'paiements.*.eleve_id' => 'required|exists:eleves,id',
                'paiements.*.frais_id' => 'nullable|exists:frscolaire,id',
                'paiements.*.montant_paye' => 'required|numeric|min:1',
                'paiements.*.devise_id' => 'required|exists:devises,id',
                'paiements.*.date_paiement' => 'nullable|date',
                'paiements.*.motif' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Création des paiements
            $batchId = 'PAIEMENT-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            $results = $this->processPaiementsBatch($request->paiements, $batchId);
            
            if (empty($results['success'])) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun paiement créé',
                    'errors' => $results['errors']
                ], 500);
            }

            DB::commit();

            // Récupération des nouveaux paiements
            $paiementIds = collect($results['success'])->pluck('id')->toArray();
            
            $paiements = Paiement::with([
                'eleve.inscription',
                'eleve.classe.option',
                'eleve.classe.section',
                'frscolaire',
                'devise',
                'etablissement'
            ])->whereIn('id', $paiementIds)->get();

            // Calcul des restes
            foreach ($paiements as $paiement) {
                if (!$paiement->frais_id || !$paiement->frscolaire) continue;
                
                $totalPaye = Paiement::where('eleve_id', $paiement->eleve_id)
                    ->where('frais_id', $paiement->frais_id)
                    ->where('statut', '!=', 'annule')
                    ->where(function($q) use ($paiement) {
                        $q->where('date_paiement', '<', $paiement->date_paiement)
                          ->orWhere(function($sub) use ($paiement) {
                              $sub->where('date_paiement', '=', $paiement->date_paiement)
                                  ->where('id', '<', $paiement->id);
                          });
                    })
                    ->sum('montant_paye');
                
                $totalApres = $totalPaye + $paiement->montant_paye;
                $reste = max(0, $paiement->frscolaire->montant - $totalApres);
                
                $paiement->reste_calcule = $reste;
                $paiement->total_paye_avant = $totalPaye;
                $paiement->total_paye_apres = $totalApres;
                $paiement->montant_total_frais = $paiement->frscolaire->montant;
                $paiement->numero_recu = 'R' . date('Ymd') . '-' . str_pad($paiement->id, 6, '0', STR_PAD_LEFT);
                
                Log::info('💰 Paiement #' . $paiement->id, [
                    'montant' => $paiement->montant_paye,
                    'paye_avant' => $totalPaye,
                    'total_apres' => $totalApres,
                    'reste_calcule' => $reste,
                    'total_frais' => $paiement->frscolaire->montant
                ]);
            }
            
            Log::info('📦 DONNÉES ENVOYÉES À LA VUE', [
                'nb_paiements' => $paiements->count(),
                'details' => $paiements->map(function($p) {
                    return [
                        'id' => $p->id,
                        'montant' => $p->montant_paye,
                        'reste_calcule' => $p->reste_calcule ?? 'NON DÉFINI',
                        'reste_a_payer' => $p->reste_a_payer,
                        'total_frais' => $p->montant_total_frais ?? 'NON DÉFINI'
                    ];
                })->toArray()
            ]);

            // Réponse
            return response()->json([
                'success' => true,
                'message' => count($results['success']) . ' paiement(s) créé(s)',
                'data' => [
                    'batch_id' => $batchId,
                    'paiement_ids' => $paiementIds,
                    'paiements' => $paiements,
                    'errors' => $results['errors']
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('storeMultiple', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Traite un lot de paiements
     */
    private function processPaiementsBatch(array $paiementsData, string $batchId): array
    {
        $results = [
            'success' => [],
            'errors' => []
        ];

        foreach ($paiementsData as $index => $data) {
            try {
                $paiement = $this->processSinglePaiement($data, $batchId);
                $results['success'][] = $paiement;
                
            } catch (\Exception $e) {
                $results['errors'][] = "Erreur à l'index $index : " . $e->getMessage();
                Log::error('Erreur création paiement batch', [
                    'index' => $index,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        return $results;
    }

    /**
     * Traite un paiement individuel
     */
    private function processSinglePaiement(array $data, string $batchId): Paiement
    {
        // Récupération de l'élève
        $eleve = Eleve::with([
            'inscription', 
            'classe.option', 
            'classe.section'
        ])
            ->where('id', $data['eleve_id'])
            ->where('statut', 'actif')
            ->first();
        
        if (!$eleve) {
            throw new \Exception("Élève ID {$data['eleve_id']} non trouvé ou non actif");
        }
        
        // Forcer l'établissement
        $etablissementId = $eleve->inscription->etablissement_id;
        
        // Préparation des données
        $paiementData = [
            'batch_id' => $batchId,
            'eleve_id' => $data['eleve_id'],
            'frais_id' => $data['frais_id'] ?? null,
            'montant_paye' => $data['montant_paye'],
            'devise_id' => $data['devise_id'],
            'date_paiement' => $data['date_paiement'] ?? now(),
            'motif' => $data['motif'] ?? null,
            'etablissement_id' => $etablissementId,
            'statut' => 'complet',
        ];
        
        // Année scolaire
        $annee = AnneesScolaire::where('etablissement_id', $etablissementId)
            ->where('statut', 'en_cours')
            ->first();
        $paiementData['annee_scolaire_id'] = $annee?->id;
        
        // Traitement du frais
        if ($paiementData['frais_id']) {
            $frais = FrScolaire::where('id', $paiementData['frais_id'])
                ->where('actif', true)
                ->where('etablissement_id', $etablissementId)
                ->first();
            
            if (!$frais) {
                throw new \Exception("Le frais ID {$paiementData['frais_id']} n'existe pas dans cet établissement");
            }
            
            if ($frais->devise_id != $paiementData['devise_id']) {
                throw new \Exception("La devise du paiement ne correspond pas à celle du frais");
            }
            
            $paiementsExistants = Paiement::where('eleve_id', $eleve->id)
                ->where('frais_id', $paiementData['frais_id'])
                ->where('statut', '!=', 'annule')
                ->orderBy('date_paiement', 'asc')
                ->orderBy('id', 'asc')
                ->get();
            
            $totalDejaPaye = $paiementsExistants->sum('montant_paye');
            $nouveauTotal = $totalDejaPaye + $paiementData['montant_paye'];
            $reste = max(0, $frais->montant - $nouveauTotal);
            $statut = ($nouveauTotal >= $frais->montant) ? 'complet' : 'partiel';
            
            $paiementData['reste_a_payer'] = $reste;
            $paiementData['statut'] = $statut;
            
            if ($statut === 'complet') {
                foreach ($paiementsExistants as $oldPaiement) {
                    if ($oldPaiement->statut !== 'complet') {
                        $oldPaiement->update(['statut' => 'complet']);
                    }
                }
            }
            
            Log::info('💰 Calcul paiement', [
                'eleve_id' => $eleve->id,
                'frais_id' => $frais->id,
                'frais_montant' => $frais->montant,
                'paiements_existants' => $paiementsExistants->count(),
                'total_deja_paye' => $totalDejaPaye,
                'montant_actuel' => $paiementData['montant_paye'],
                'nouveau_total' => $nouveauTotal,
                'reste_calcule' => $reste,
                'statut_calcule' => $statut
            ]);
            
        } else {
            $paiementData['reste_a_payer'] = 0;
        }
        
        // Création
        $paiement = Paiement::create($paiementData);
        
        Log::info('✅ Paiement créé', [
            'paiement_id' => $paiement->id,
            'eleve_id' => $paiement->eleve_id,
            'montant' => $paiement->montant_paye,
            'statut' => $paiement->statut,
            'reste' => $paiement->reste_a_payer
        ]);
        
        return $paiement;
    }

    // ============================================
    // 3. MODIFICATION DE PAIEMENTS
    // ============================================

    public function show($id): View
    {
        // ✅ Scope automatique
        $paiement = Paiement::with([
            'eleve', 
            'eleve.inscription', 
            'eleve.classe',
            'eleve.classe.option',
            'eleve.classe.section',
            'eleve.user',
            'frscolaire', 
            'devise', 
            'etablissement', 
            'annees_scolaire'
        ])->findOrFail($id);
        
        $historique = collect();
        if ($paiement->frais_id) {
            $historique = Paiement::where('eleve_id', $paiement->eleve_id)
                ->where('frais_id', $paiement->frais_id)
                ->where('id', '!=', $paiement->id)
                ->where('statut', '!=', 'annule')
                ->orderBy('date_paiement', 'desc')
                ->get();
        }
        
        return view('components.paiements.show', compact('paiement', 'historique'));
    }

    public function edit($id): View|RedirectResponse
    {
        // ✅ Scope automatique
        $paiement = Paiement::with([
            'eleve.classe.option', 
            'eleve.classe.section'
        ])->findOrFail($id);
        
        if ($paiement->statut === 'annule') {
            return redirect()->route('admin.paiements.index')
                ->with('error', 'Impossible de modifier un paiement annulé.');
        }
        
        $devises = Devise::where('active', true)->orderBy('code')->get();
        
        // ✅ Scope automatique
        $eleves = Eleve::with(['inscription', 'classe', 'classe.option', 'classe.section'])
            ->where('statut', 'actif')
            ->orderBy('id', 'desc')
            ->get();
            
        $frais = FrScolaire::with('devise')
            ->where('actif', true)
            ->orderBy('designation')
            ->get();
            
        $etablissements = Etablissement::where('active', true)->get();
        
        $academicYears = AnneesScolaire::all();
        
        return view('components.paiements.edit', compact(
            'paiement',
            'eleves',
            'frais',
            'devises',
            'etablissements',
            'academicYears'
        ));
    }

    public function update(Paiement $paiement, PaiementFormRequest $req): RedirectResponse
    {
        $user = Auth::user();
        $isSuperAdmin = $this->isSuperAdmin($user);
        
        // ✅ Scope automatique
        if ($paiement->statut === 'annule') {
            return redirect()->route('admin.paiements.index')
                ->with('error', 'Impossible de modifier un paiement annulé.');
        }
        
        DB::beginTransaction();
        
        try {
            $data = $req->validated();
            
            $recalculer = false;
            if (($data['montant_paye'] ?? 0) != $paiement->montant_paye || 
                ($data['frais_id'] ?? null) != $paiement->frais_id) {
                $recalculer = true;
            }
            
            if ($recalculer && isset($data['frais_id']) && $data['frais_id']) {
                $frais = FrScolaire::find($data['frais_id']);
                if ($frais) {
                    $totalPaye = Paiement::where('eleve_id', $paiement->eleve_id)
                        ->where('frais_id', $data['frais_id'])
                        ->where('statut', '!=', 'annule')
                        ->where('id', '!=', $paiement->id)
                        ->sum('montant_paye');
                    
                    $nouveauTotal = $totalPaye + $data['montant_paye'];
                    $data['reste_a_payer'] = max(0, $frais->montant - $nouveauTotal);
                    
                    if ($nouveauTotal >= $frais->montant) {
                        $data['statut'] = 'complet';
                    } else {
                        $data['statut'] = 'partiel';
                    }
                }
            }
            
            $paiement->update($data);
            
            DB::commit();
            
            Log::info('Paiement modifié', [
                'paiement_id' => $paiement->id,
                'statut' => $paiement->statut
            ]);
            
            return redirect()
                ->route('admin.paiements.show', $paiement->id)
                ->with('success', 'Paiement mis à jour avec succès!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur modification paiement', [
                'paiement_id' => $paiement->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification: ' . $e->getMessage());
        }
    }

    /**
     * Mise à jour multiple des paiements
     */
    public function updateMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $validator = Validator::make($request->all(), [
                'paiements' => 'required|array|min:1',
                'paiements.*.id' => 'required|exists:paiements,id',
                'paiements.*.montant_paye' => 'sometimes|required|numeric|min:1',
                'paiements.*.motif' => 'nullable|string|max:255',
                'paiements.*.statut' => 'sometimes|in:complet,partiel,en_retard',
                'paiements.*.frais_id' => 'sometimes|nullable|exists:frscolaire,id',
                'paiements.*.devise_id' => 'sometimes|exists:devises,id',
            ]);

            if ($validator->fails()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'PAIEMENT-UPDATE-' . strtoupper(Str::random(10));
            $paiementsData = $request->paiements;
            $updatedCount = 0;
            $errors = [];

            foreach ($paiementsData as $index => $paiementData) {
                try {
                    if (!isset($paiementData['id'])) {
                        $errors[] = "Le paiement à l'index $index n'a pas d'ID fourni";
                        continue;
                    }
                    
                    // ✅ Scope automatique
                    $paiement = Paiement::with(['eleve.inscription'])
                        ->where('id', $paiementData['id'])
                        ->first();
                    
                    if (!$paiement) {
                        $errors[] = "Paiement ID {$paiementData['id']} non trouvé";
                        continue;
                    }
                    
                    if ($paiement->statut === 'annule') {
                        $errors[] = "Impossible de modifier le paiement ID {$paiementData['id']} car il est annulé";
                        continue;
                    }
                    
                    // Forcer l'établissement
                    $etablissementId = $paiement->eleve->inscription->etablissement_id;
                    
                    $updateData = [];
                    
                    if (isset($paiementData['montant_paye'])) {
                        $updateData['montant_paye'] = $paiementData['montant_paye'];
                    }
                    
                    if (isset($paiementData['motif'])) {
                        $updateData['motif'] = $paiementData['motif'];
                    }
                    
                    if (isset($paiementData['statut'])) {
                        $updateData['statut'] = $paiementData['statut'];
                    }
                    
                    if (isset($paiementData['frais_id'])) {
                        $updateData['frais_id'] = $paiementData['frais_id'];
                    }
                    
                    if (isset($paiementData['devise_id'])) {
                        $updateData['devise_id'] = $paiementData['devise_id'];
                    }
                    
                    $updateData['etablissement_id'] = $etablissementId;
                    
                    // Recalcul du statut si nécessaire
                    if (isset($paiementData['montant_paye']) || isset($paiementData['frais_id'])) {
                        
                        $fraisId = $updateData['frais_id'] ?? $paiement->frais_id;
                        
                        if ($fraisId) {
                            $frais = FrScolaire::where('id', $fraisId)
                                ->where('actif', true)
                                ->where('etablissement_id', $etablissementId)
                                ->first();
                            
                            if ($frais) {
                                $totalPaye = Paiement::where('eleve_id', $paiement->eleve_id)
                                    ->where('frais_id', $fraisId)
                                    ->where('statut', '!=', 'annule')
                                    ->where('id', '!=', $paiement->id)
                                    ->sum('montant_paye');
                                
                                $nouveauMontant = $updateData['montant_paye'] ?? $paiement->montant_paye;
                                $nouveauTotal = $totalPaye + $nouveauMontant;
                                
                                $updateData['reste_a_payer'] = max(0, $frais->montant - $nouveauTotal);
                                
                                if ($nouveauTotal >= $frais->montant) {
                                    $updateData['statut'] = 'complet';
                                } else {
                                    $updateData['statut'] = 'partiel';
                                }
                                
                                Log::info('Recalcul statut paiement (update multiple)', [
                                    'paiement_id' => $paiement->id,
                                    'frais_montant' => $frais->montant,
                                    'total_paye_avant' => $totalPaye,
                                    'nouveau_montant' => $nouveauMontant,
                                    'nouveau_total' => $nouveauTotal,
                                    'statut_calcule' => $updateData['statut']
                                ]);
                            }
                        }
                    }
                    
                    if (!empty($updateData)) {
                        $paiement->update($updateData);
                    }
                    
                    if (isset($updateData['statut']) && $updateData['statut'] === 'complet' && $paiement->frais_id) {
                        $updated = Paiement::where('eleve_id', $paiement->eleve_id)
                            ->where('frais_id', $paiement->frais_id)
                            ->where('id', '!=', $paiement->id)
                            ->where('statut', 'partiel')
                            ->update(['statut' => 'complet']);
                        
                        Log::info('Anciens paiements partiels mis à jour vers COMPLET (update multiple)', [
                            'eleve_id' => $paiement->eleve_id,
                            'frais_id' => $paiement->frais_id,
                            'nombre_paiements_mis_a_jour' => $updated
                        ]);
                    }
                    
                    $paiement->batch_id = $batchId;
                    $paiement->save();
                    
                    $updatedCount++;

                    Log::info('Paiement mis à jour (multiple)', [
                        'paiement_id' => $paiement->id,
                        'batch_id' => $batchId,
                        'statut' => $paiement->statut,
                        'etablissement_id' => $paiement->etablissement_id
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour le paiement ID {$paiementData['id']}: " . $e->getMessage();
                    Log::error('Erreur mise à jour paiement (multiple)', [
                        'paiement_id' => $paiementData['id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($updatedCount === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun paiement n\'a pu être mis à jour',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $message = "$updatedCount paiement(s) mis à jour avec succès!";
            if (count($errors) > 0) {
                $message .= " (" . count($errors) . " erreur(s))";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.paiements.multiple.update.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'updated' => $updatedCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique mise à jour multiple paiements', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour multiple: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateSpeed(Paiement $paiement, Request $req): JsonResponse
    {
        $user = Auth::user();
        $isSuperAdmin = $this->isSuperAdmin($user);
        
        // ✅ Scope automatique
        if ($paiement->statut === 'annule') {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Impossible de modifier un paiement annulé'
            ], 403);
        }
        
        foreach ($req->all() as $key => $value) {
            if (in_array($key, ['statut', 'motif', 'montant_paye'])) {
                $paiement->update([$key => $value]);
            }
        }

        return response()->json([
            'isSuccess' => true,
            'data' => $req->all()
        ]);
    }

    // ============================================
    // 4. ANNULATION DE PAIEMENTS
    // ============================================

    public function annuler(Paiement $paiement, Request $request): RedirectResponse
    {
        // ✅ Scope automatique
        try {
            DB::beginTransaction();
            
            if ($paiement->statut === 'annule') {
                return redirect()->back()
                    ->with('error', 'Ce paiement est déjà annulé.');
            }
            
            $motif = $request->input('motif_annulation');
            if (empty($motif)) {
                return redirect()->back()
                    ->with('error', 'Veuillez fournir un motif d\'annulation.');
            }
            
            $paiement->update([
                'statut' => 'annule',
                'motif' => $motif . ' (ANNULÉ)',
            ]);
            
            DB::commit();
            
            Log::warning('Paiement annulé', [
                'paiement_id' => $paiement->id,
                'motif' => $motif
            ]);
            
            return redirect()
                ->route('admin.paiements.show', $paiement->id)
                ->with('success', 'Paiement annulé avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur annulation paiement', [
                'paiement_id' => $paiement->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'annulation: ' . $e->getMessage());
        }
    }

    public function massAnnuler(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $paiementIds = explode(',', $request->paiement_ids);
            $motif = $request->input('motif_annulation');
            
            if (empty($motif)) {
                return redirect()->back()
                    ->with('error', 'Veuillez fournir un motif d\'annulation.');
            }
            
            // ✅ Scope automatique
            $paiements = Paiement::whereIn('id', $paiementIds)
                ->where('statut', '!=', 'annule')
                ->get();
            
            $count = 0;
            
            foreach ($paiements as $paiement) {
                $paiement->update([
                    'statut' => 'annule',
                    'motif' => $motif . ' (ANNULÉ)',
                ]);
                $count++;
            }
            
            DB::commit();
            
            Log::warning('Paiements annulés en masse', [
                'count' => $count,
                'motif' => $motif
            ]);
            
            $message = "{$count} paiement(s) annulé(s) avec succès.";
            
            return redirect()
                ->route('admin.paiements.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur annulation multiple', [
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'annulation multiple: ' . $e->getMessage());
        }
    }

    public function delete(Paiement $paiement): RedirectResponse
    {
        return redirect()
            ->route('admin.paiements.index')
            ->with('error', 'La suppression directe n\'est pas autorisée. Veuillez utiliser l\'annulation.');
    }

    // ============================================
    // 5. VÉRIFICATION ET INTÉGRITÉ
    // ============================================

    private function verifierIntegritePaiement(Paiement $paiement): bool
    {
        if (!$paiement->frais_id) {
            return true;
        }
        
        $frais = FrScolaire::find($paiement->frais_id);
        if (!$frais) {
            Log::error('Intégrité: Frais non trouvé', ['paiement_id' => $paiement->id]);
            return false;
        }
        
        if ($frais->devise_id != $paiement->devise_id) {
            Log::error('Intégrité: Incohérence de devise', [
                'paiement_id' => $paiement->id,
                'devise_frais' => $frais->devise_id,
                'devise_paiement' => $paiement->devise_id
            ]);
            return false;
        }
        
        $totalPaye = Paiement::where('eleve_id', $paiement->eleve_id)
            ->where('frais_id', $paiement->frais_id)
            ->where('statut', '!=', 'annule')
            ->sum('montant_paye');
        
        $resteCalcule = max(0, $frais->montant - $totalPaye);
        
        if ($paiement->reste_a_payer != $resteCalcule) {
            Log::warning('Intégrité: Correction du reste à payer', [
                'paiement_id' => $paiement->id,
                'ancien' => $paiement->reste_a_payer,
                'nouveau' => $resteCalcule
            ]);
            
            $paiement->reste_a_payer = $resteCalcule;
            
            if ($totalPaye >= $frais->montant) {
                $paiement->statut = 'complet';
            } else {
                $paiement->statut = 'partiel';
            }
            
            $paiement->saveQuietly();
        }
        
        return true;
    }

    /**
     * Vérifie les paiements en retard (CRON)
     */
    public function verifierPaiementsEnRetard(): JsonResponse
    {
        try {
            // ✅ Scope automatique
            $frais = FrScolaire::where('actif', true)
                ->whereNotNull('date_fin_tranche')
                ->where('date_fin_tranche', '<', now()->toDateString())
                ->get();
            
            $count = 0;
            
            foreach ($frais as $fraisItem) {
                $elevesConcerenes = Paiement::where('frais_id', $fraisItem->id)
                    ->where('statut', '!=', 'complet')
                    ->where('statut', '!=', 'annule')
                    ->distinct('eleve_id')
                    ->pluck('eleve_id');
                
                foreach ($elevesConcerenes as $eleveId) {
                    $totalPaye = Paiement::where('eleve_id', $eleveId)
                        ->where('frais_id', $fraisItem->id)
                        ->where('statut', '!=', 'annule')
                        ->sum('montant_paye');
                    
                    if ($totalPaye < $fraisItem->montant) {
                        $dernierPaiement = Paiement::where('eleve_id', $eleveId)
                            ->where('frais_id', $fraisItem->id)
                            ->latest()
                            ->first();
                        
                        if ($dernierPaiement) {
                            $dernierPaiement->update(['statut' => 'en_retard']);
                            $count++;
                            
                            $eleve = Eleve::with(['parents.utilisateur', 'user'])
                                ->find($eleveId);
                            
                            $montantRestant = $fraisItem->montant - $totalPaye;
                            
                            if ($eleve && $eleve->parents) {
                                foreach ($eleve->parents as $parent) {
                                    if ($parent->utilisateur) {
                                        $parent->utilisateur->notify(new PaiementEnRetardNotification($eleve, $fraisItem, $montantRestant));
                                    }
                                }
                            }
                            
                            if ($eleve && $eleve->user) {
                                $eleve->user->notify(new PaiementEnRetardNotification($eleve, $fraisItem, $montantRestant));
                                Log::info('Notification de retard envoyée à l\'élève', [
                                    'eleve_id' => $eleve->id
                                ]);
                            }
                        }
                    }
                }
            }
            
            Log::info('Vérification des paiements en retard effectuée', [
                'paiements_marques_retard' => $count
            ]);
            
            return response()->json([
                'success' => true,
                'message' => "$count paiement(s) marqué(s) comme en retard",
                'count' => $count
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur vérification paiements en retard', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 6. MÉTHODES UTILITAIRES
    // ============================================

    public function duplicate($id): RedirectResponse
    {
        try {
            // ✅ Scope automatique
            $paiement = Paiement::findOrFail($id);
            
            if ($paiement->statut === 'annule') {
                return redirect()->back()
                    ->with('error', 'Impossible de dupliquer un paiement annulé.');
            }
            
            $newPaiement = $paiement->replicate();
            $newPaiement->date_paiement = now();
            $newPaiement->motif = $paiement->motif . ' (Copie)';
            $newPaiement->batch_id = 'DUPLICATE-' . strtoupper(Str::random(10));
            $newPaiement->save();
            
            return redirect()
                ->route('admin.paiements.index')
                ->with('success', 'Paiement dupliqué avec succès!');
                
        } catch (\Exception $e) {
            Log::error('Erreur duplication', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la duplication: ' . $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        $etablissementId = $request->get('etablissement_id');
        $format = $request->get('format', 'csv');
        
        // ✅ Scope automatique
        $query = Paiement::with([
            'eleve', 
            'eleve.inscription', 
            'frscolaire', 
            'devise', 
            'etablissement', 
            'annees_scolaire'
        ]);
        
        // Filtre explicite pour super admin
        if ($etablissementId && $this->isSuperAdmin(Auth::user())) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $paiements = $query->orderBy('date_paiement', 'desc')->get();
        
        if ($format === 'csv') {
            $filename = 'paiements-' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];
            
            $callback = function() use ($paiements) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                
                fputcsv($file, [
                    'ID', 'Élève', 'Matricule', 'Classe', 'Frais', 'Montant', 'Devise', 
                    'Reste', 'Date paiement', 'Statut', 'Motif', 'Établissement', 'Année scolaire'
                ]);
                
                foreach ($paiements as $p) {
                    $classeNom = $p->eleve->classe->nom ?? '';
                    if ($p->eleve->classe && $p->eleve->classe->option) {
                        $classeNom .= ' - ' . $p->eleve->classe->option->nom_option;
                    }
                    
                    fputcsv($file, [
                        $p->id,
                        $p->eleve->inscription->nom_complet_eleve ?? 'N/A',
                        $p->eleve->matricule ?? 'N/A',
                        $classeNom,
                        $p->frscolaire->designation ?? 'Paiement libre',
                        $p->montant_paye,
                        $p->devise->code ?? 'FC',
                        $p->reste_a_payer ?? '0',
                        $p->date_paiement->format('d/m/Y H:i'),
                        $this->getStatutLibelle($p->statut),
                        $p->motif ?? '',
                        $p->etablissement->nom ?? '',
                        $p->annees_scolaire->annee ?? '',
                    ]);
                }
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        $pdf = Pdf::loadView('pdf.paiements-export', [
            'paiements' => $paiements,
            'date' => now()->format('d/m/Y')
        ]);
        
        return $pdf->download('paiements-' . date('Y-m-d') . '.pdf');
    }

    public function multipleUpdateSuccess($batchId): RedirectResponse
    {
        $count = Paiement::where('batch_id', $batchId)->count();
        return redirect()
            ->route('admin.paiements.index')
            ->with('success', "$count paiement(s) mis à jour avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    public function imprimerRecu($id)
    {
        // ✅ Scope automatique
        $paiement = Paiement::with([
            'eleve' => function($q) {
                $q->with([
                    'inscription', 
                    'classe', 
                    'classe.option', 
                    'classe.section', 
                    'user', 
                    'user.personne'
                ]);
            },
            'frscolaire',
            'devise',
            'etablissement',
            'annees_scolaire'
        ])->findOrFail($id);
        
        if ($paiement->frais_id && $paiement->frscolaire) {
            $totalPayeAvant = Paiement::where('eleve_id', $paiement->eleve_id)
                ->where('frais_id', $paiement->frais_id)
                ->where('statut', '!=', 'annule')
                ->where(function($q) use ($paiement) {
                    $q->where('date_paiement', '<', $paiement->date_paiement)
                      ->orWhere(function($sub) use ($paiement) {
                          $sub->where('date_paiement', '=', $paiement->date_paiement)
                              ->where('id', '<', $paiement->id);
                      });
                })
                ->sum('montant_paye');
            
            $totalPayeApres = $totalPayeAvant + $paiement->montant_paye;
            $reste = max(0, $paiement->frscolaire->montant - $totalPayeApres);
            
            $paiement->total_paye_avant = $totalPayeAvant;
            $paiement->total_paye_apres = $totalPayeApres;
            $paiement->reste_calcule = $reste;
            $paiement->montant_total_frais = $paiement->frscolaire->montant;
            $paiement->statut_reel = ($reste <= 0) ? 'complet' : 'partiel';
        }
        
        $paiements = collect([$paiement]);
        
        foreach ($paiements as $p) {
            $p->numero_recu = 'R' . date('Ymd') . '-' . str_pad($p->id, 6, '0', STR_PAD_LEFT);
        }
        
        $user = Auth::user();
        $percepteurNom = 'Administrateur';
        if ($user) {
            if ($user->personne && $user->personne->nom_complet) {
                $percepteurNom = $user->personne->nom_complet;
            } elseif ($user->name) {
                $percepteurNom = $user->name;
            }
        }
        
        $etablissement = $paiement->etablissement;
        if (!$etablissement) {
            $etablissement = Etablissement::find(session('etablissement_id'));
        }
        
        $data = [
            'paiements' => $paiements,
            'etablissement' => $etablissement,
            'date' => now(),
            'percepteurNom' => $percepteurNom,
        ];
        
        $pdf = Pdf::loadView('components/paiements/pdf/recus-paiements-multiple-preview', $data);
        $pdf->setPaper([0, 0, 226.77, 600], 'portrait');
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'dpi' => 150,
            'defaultMediaType' => 'print',
            'isFontSubsettingEnabled' => true,
        ]);
        
        return $pdf->stream('recu-' . $paiement->numero_recu . '.pdf');
    }

    /**
     * Imprime plusieurs reçus
     */
    public function imprimerRecusMultiple(Request $request)
    {
        $ids = $this->validateRecusIds($request);
        if ($ids === null) return $this->recusErrorResponse($request);

        Log::info('📄 IMPRESSION RECUS MULTIPLES', ['ids' => $ids]);

        $paiements = $this->getPaiementsForRecus($ids);
        Log::info('📊 Paiements récupérés', ['count' => $paiements->count()]);

        $paiements = $this->calculerRestesRecus($paiements);
        $this->genererNumerosRecus($paiements);

        $percepteurNom = $this->getPercepteurNom();
        $etablissement = $this->getEtablissementForRecus($paiements);

        $this->logDonneesEnvoyees($paiements, $request->preview);

        if ($request->preview == 'true') {
            return $this->renderRecusPreview($paiements, $etablissement, $percepteurNom);
        }

        return $this->generateRecusPdf($paiements, $etablissement, $percepteurNom);
    }

    /**
     * Valide et extrait les IDs
     */
    private function validateRecusIds(Request $request): ?array
    {
        $ids = explode(',', $request->get('ids', ''));
        return empty($ids) ? null : $ids;
    }

    /**
     * Retourne une erreur appropriée
     */
    private function recusErrorResponse(Request $request)
    {
        if ($request->ajax()) {
            return response()->json(['error' => 'Aucun paiement sélectionné'], 400);
        }
        return redirect()->back()->with('error', 'Aucun paiement sélectionné');
    }

    /**
     * Récupère les paiements avec relations
     */
    private function getPaiementsForRecus(array $ids)
    {
        return Paiement::with([
            'eleve' => fn($q) => $q->with([
                'inscription', 'classe', 'classe.option', 'classe.section', 'user', 'user.personne'
            ]),
            'frscolaire',
            'devise',
            'etablissement',
            'annees_scolaire'
        ])->whereIn('id', $ids)
          ->where('statut', '!=', 'annule')
          ->orderBy('date_paiement')
          ->orderBy('id')
          ->get();
    }

    /**
     * Calcule les restes pour chaque paiement
     */
    private function calculerRestesRecus($paiements)
    {
        $groupes = $paiements->groupBy(fn($p) => $p->eleve_id . '-' . $p->frais_id);

        foreach ($groupes as $groupe) {
            $premier = $groupe->first();
            
            if (!$premier->frais_id || !$premier->frscolaire) {
                continue;
            }

            $montantFrais = $premier->frscolaire->montant;

            foreach ($groupe as $paiement) {
                $totalPayeAvant = $this->getTotalPayeAvant($paiement);
                $cumul = $totalPayeAvant + $paiement->montant_paye;
                $reste = max(0, $montantFrais - $cumul);

                $paiement->total_paye_avant = $totalPayeAvant;
                $paiement->total_paye_apres = $cumul;
                $paiement->reste_calcule = $reste;
                $paiement->montant_total_frais = $montantFrais;
                $paiement->statut_reel = $reste <= 0 ? 'complet' : 'partiel';

                Log::info('🧮 Calcul reçu #' . $paiement->id, [
                    'montant' => $paiement->montant_paye,
                    'paye_avant' => $totalPayeAvant,
                    'cumul' => $cumul,
                    'reste' => $reste
                ]);
            }
        }

        return $paiements;
    }

    /**
     * Total payé avant un paiement
     */
    private function getTotalPayeAvant($paiement): float
    {
        return Paiement::where('eleve_id', $paiement->eleve_id)
            ->where('frais_id', $paiement->frais_id)
            ->where('statut', '!=', 'annule')
            ->where(function($q) use ($paiement) {
                $q->where('date_paiement', '<', $paiement->date_paiement)
                  ->orWhere(function($sub) use ($paiement) {
                      $sub->where('date_paiement', '=', $paiement->date_paiement)
                          ->where('id', '<', $paiement->id);
                  });
            })
            ->sum('montant_paye');
    }

    /**
     * Génère les numéros de reçu
     */
    private function genererNumerosRecus($paiements): void
    {
        foreach ($paiements as $paiement) {
            $paiement->numero_recu = 'R' . date('Ymd') . '-' . str_pad($paiement->id, 6, '0', STR_PAD_LEFT);
        }
    }

    /**
     * Récupère le nom du percepteur
     */
    private function getPercepteurNom(): string
    {
        $user = Auth::user();
        if (!$user) return 'Administrateur';
        
        return $user->personne?->nom_complet 
            ?? $user->name 
            ?? $user->nom 
            ?? $user->username 
            ?? 'Administrateur';
    }

    /**
     * Récupère l'établissement pour les reçus
     */
    private function getEtablissementForRecus($paiements)
    {
        return $paiements->first()?->etablissement 
            ?? Etablissement::find(session('etablissement_id'));
    }

    /**
     * Log les données envoyées
     */
    private function logDonneesEnvoyees($paiements, $preview): void
    {
        Log::info('📦 Données envoyées à la vue', [
            'preview' => $preview,
            'paiements' => $paiements->map(fn($p) => [
                'id' => $p->id,
                'reste_calcule' => $p->reste_calcule ?? 'NON DÉFINI',
                'reste_a_payer' => $p->reste_a_payer,
                'montant' => $p->montant_paye,
                'total_frais' => $p->montant_total_frais ?? 'NON DÉFINI'
            ])->toArray()
        ]);
    }

    /**
     * Rendu de l'aperçu
     */
    private function renderRecusPreview($paiements, $etablissement, $percepteurNom): string
    {
        return view('components.paiements.pdf.recus-paiements-multiple-preview', [
            'paiements' => $paiements,
            'etablissement' => $etablissement,
            'date' => now(),
            'percepteurNom' => $percepteurNom,
        ])->render();
    }

    /**
     * Génère le PDF
     */
    private function generateRecusPdf($paiements, $etablissement, $percepteurNom)
    {
        $pdf = Pdf::loadView('components.paiements.pdf.recus-paiements-multiple-preview', [
            'paiements' => $paiements,
            'etablissement' => $etablissement,
            'date' => now(),
            'percepteurNom' => $percepteurNom,
        ]);
        
        $pdf->setPaper([0, 0, 226.77, 800], 'portrait');
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'dpi' => 150,
            'defaultMediaType' => 'print',
        ]);
        
        return $pdf->stream('recus-' . date('Ymd-His') . '.pdf');
    }
    
    private function getAdmins()
    {
        // ✅ Scope automatique
        return Utilisateur::whereHas('role', function($q) {
            $q->whereIn('code_role', ['admin', 'direction', 'secretaire', 'comptable']);
        })->get();
    }

    private function getUserEtablissementId($user): ?int
    {
        Log::info('🔍 RECHERCHE ÉTABLISSEMENT', ['user_id' => $user->id]);
        
        if ($user->personne) {
            Log::info('✅ Via personne', ['etablissement_id' => $user->personne->etablissement_id]);
            return $user->personne->etablissement_id;
        }
        
        if ($user->enseignant) {
            Log::info('✅ Via enseignant', ['etablissement_id' => $user->enseignant->etablissement_id]);
            return $user->enseignant->etablissement_id;
        }
        
        if ($user->eleve && $user->eleve->inscription) {
            Log::info('✅ Via élève', ['etablissement_id' => $user->eleve->inscription->etablissement_id]);
            return $user->eleve->inscription->etablissement_id;
        }
        
        if ($user->parent && $user->parent->inscription) {
            Log::info('✅ Via parent', ['etablissement_id' => $user->parent->inscription->etablissement_id]);
            return $user->parent->inscription->etablissement_id;
        }
        
        if ($user->role && $user->role->code_role === 'admin') {
            $personne = \App\Models\Personne::where('user_id', $user->id)->first();
            if ($personne) {
                Log::info('✅ Admin via personne', ['etablissement_id' => $personne->etablissement_id]);
                return $personne->etablissement_id;
            }
        }
        
        Log::error('❌ AUCUN ÉTABLISSEMENT TROUVÉ');
        return session('etablissement_id');
    }
    
    public function verifierReçu($id)
    {
        $paiement = Paiement::with([
            'eleve.inscription',
            'eleve.classe.section',
            'eleve.classe.option',
            'frscolaire',
            'devise',
            'etablissement',
            'annees_scolaire'
        ])->findOrFail($id);
        
        return view('components/paiements/verification-recu', [
            'paiement' => $paiement,
            'date' => now()
        ]);
    }
}