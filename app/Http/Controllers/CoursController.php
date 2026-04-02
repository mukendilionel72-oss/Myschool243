<?php

namespace App\Http\Controllers;

use App\Models\AnneesScolaire;
use App\Models\Classe;
use App\Models\Cour;
use App\Models\Enseignant;
use App\Models\Etablissement;
use App\Models\Matiere;
use App\Models\NiveauxScolaire;
use App\Models\Section;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CoursController extends Controller
{
    // ============================================
    // 1. MÉTHODES DE LISTE, RECHERCHE, FILTRES
    // ============================================
    
    /**
     * Afficher la liste des cours avec filtres, tri et pagination
     */
    public function index(Request $request): View
    {
        // ✅ ScopeByEtablissement s'en charge automatiquement (via matiere)
        $query = Cour::with(['class', 'class.option', 'class.section', 'matiere', 'enseignant', 'anneesScolaire']);
        
        if (!$request->filled('statut')) {
            $query->where('statut', '!=', 'archive');
        }
        
        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('salle', 'like', "%{$search}%")
                  ->orWhere('jour_semaine', 'like', "%{$search}%")
                  ->orWhereHas('class', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhere('code_classe', 'like', "%{$search}%")
                          ->orWhereHas('option', function($opt) use ($search) {
                              $opt->where('nom_option', 'like', "%{$search}%");
                          })
                          ->orWhereHas('section', function($sec) use ($search) {
                              $sec->where('nom_section', 'like', "%{$search}%");
                          });
                  })
                  ->orWhereHas('matiere', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhere('code', 'like', "%{$search}%");
                  })
                  ->orWhereHas('enseignant', function($sub) use ($search) {
                      $sub->where('nom_complet', 'like', "%{$search}%")
                          ->orWhere('matricule', 'like', "%{$search}%");
                  });
            });
        }
        
        // ============ FILTRES ============
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('jour_semaine')) {
            $query->where('jour_semaine', $request->jour_semaine);
        }
        
        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }
        
        if ($request->filled('matiere_id')) {
            $query->where('matiere_id', $request->matiere_id);
        }
        
        if ($request->filled('enseignant_id')) {
            $query->where('enseignant_id', $request->enseignant_id);
        }
        
        // ✅ FILTRE ÉTABLISSEMENT VIA LA MATIERE
        if ($request->filled('etablissement_id')) {
            $query->whereHas('matiere', function($q) use ($request) {
                $q->where('etablissement_id', $request->etablissement_id);
            });
        }
        
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        if ($request->filled('heure_debut_apres')) {
            $query->where('heure_debut', '>=', $request->heure_debut_apres);
        }
        
        if ($request->filled('heure_fin_avant')) {
            $query->where('heure_fin', '<=', $request->heure_fin_avant);
        }
        
        // ============ TRI ============
        $sortBy = $request->get('sort_by', 'jour_semaine');
        $sortDir = $request->get('sort_dir', 'asc');
        
        $sortableColumns = [
            'id' => 'id',
            'jour_semaine' => 'jour_semaine',
            'heure_debut' => 'heure_debut',
            'heure_fin' => 'heure_fin',
            'salle' => 'salle',
            'statut' => 'statut',
            'classe' => Classe::select('nom')->whereColumn('classes.id', 'cours.classe_id'),
            'matiere' => Matiere::select('nom')->whereColumn('matieres.id', 'cours.matiere_id'),
            'enseignant' => Enseignant::select('nom_complet')->whereColumn('enseignants.id', 'cours.enseignant_id'),
            'created_at' => 'created_at',
        ];
        
        if (array_key_exists($sortBy, $sortableColumns)) {
            if (in_array($sortBy, ['classe', 'matiere', 'enseignant'])) {
                $query->orderBy($sortableColumns[$sortBy], $sortDir);
            } else {
                $query->orderBy($sortableColumns[$sortBy], $sortDir);
            }
        } else {
            $query->orderBy('jour_semaine', 'asc')->orderBy('heure_debut', 'asc');
        }
        
        $cours = $query->paginate(15)->withQueryString();
        
        // ============ STATISTIQUES ============
        $stats = [
            'total' => Cour::where('statut', '!=', 'archive')->count(),
            'actifs' => Cour::where('statut', 'actif')->count(),
            'suspendus' => Cour::where('statut', 'suspendu')->count(),
            'termines' => Cour::where('statut', 'termine')->count(),
            'aujourd_hui' => Cour::where('jour_semaine', strtolower(Carbon::now()->locale('fr')->dayName))
                ->where('statut', 'actif')
                ->count(),
            'par_jour' => Cour::where('statut', 'actif')
                ->select('jour_semaine', DB::raw('count(*) as total'))
                ->groupBy('jour_semaine')
                ->orderBy(DB::raw("FIELD(jour_semaine, 'lundi','mardi','mercredi','jeudi','vendredi','samedi')"))
                ->pluck('total', 'jour_semaine'),
            'total_heures_semaine' => $this->calculerHeuresTotales(),
        ];
        
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $classes = Classe::with(['option', 'section'])->where('active', true)->orderBy('nom')->get();
        $matieres = Matiere::where('statut', 'actif')->orderBy('nom')->get();
        $enseignants = Enseignant::where('statut', 'actif')->orderBy('nom_complet')->get();
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        
        return view('components.cours.index', compact(
            'cours',
            'stats',
            'etablissements',
            'classes',
            'matieres',
            'enseignants',
            'academicYears',
            'joursSemaine',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Calculer le total d'heures de cours par semaine
     */
    private function calculerHeuresTotales(): float
    {
        try {
            // ✅ ScopeByEtablissement s'en charge
            $cours = Cour::where('statut', 'actif')->get();
            $totalHeures = 0;
            $coursInvalides = 0;
            
            foreach ($cours as $cour) {
                if ($cour->heure_debut && $cour->heure_fin) {
                    $debut = Carbon::parse($cour->heure_debut);
                    $fin = Carbon::parse($cour->heure_fin);
                    
                    $diffMinutes = $debut->diffInMinutes($fin, false);
                    
                    if ($diffMinutes > 0) {
                        $totalHeures += $diffMinutes / 60;
                    } else {
                        $coursInvalides++;
                        Log::warning('Cours avec horaire inversé ignoré dans le calcul', [
                            'cours_id' => $cour->id,
                            'heure_debut' => $cour->heure_debut->format('H:i'),
                            'heure_fin' => $cour->heure_fin->format('H:i')
                        ]);
                    }
                }
            }
            
            $resultat = round($totalHeures, 2);
            
            Log::info('Calcul heures totales', [
                'total' => $resultat,
                'cours_valides' => $cours->count() - $coursInvalides,
                'cours_invalides' => $coursInvalides
            ]);
            
            return $resultat;
            
        } catch (\Exception $e) {
            Log::error('Erreur calcul heures totales', [
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Recherche de cours pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $anneeScolaireId = $request->get('annee_scolaire_id');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // ✅ ScopeByEtablissement s'en charge
        $cours = Cour::with(['class', 'class.option', 'class.section', 'matiere', 'enseignant'])
            ->where('statut', '!=', 'archive')
            ->where(function($q) use ($query) {
                $q->where('salle', 'like', "%{$query}%")
                  ->orWhereHas('class', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%")
                          ->orWhereHas('option', function($opt) use ($query) {
                              $opt->where('nom_option', 'like', "%{$query}%");
                          })
                          ->orWhereHas('section', function($sec) use ($query) {
                              $sec->where('nom_section', 'like', "%{$query}%");
                          });
                  })
                  ->orWhereHas('matiere', function($sub) use ($query) {
                      $sub->where('nom', 'like', "%{$query}%");
                  })
                  ->orWhereHas('enseignant', function($sub) use ($query) {
                      $sub->where('nom_complet', 'like', "%{$query}%");
                  });
            })
            ->when($anneeScolaireId, function($q) use ($anneeScolaireId) {
                return $q->where('annee_scolaire_id', $anneeScolaireId);
            })
            ->limit(20)
            ->get()
            ->map(function($cour) {
                // Construction du nom complet de la classe avec option et section
                $classeComplet = $cour->class->nom ?? '';
                if ($cour->class && $cour->class->option) {
                    $classeComplet .= ' - ' . $cour->class->option->nom_option;
                }
                if ($cour->class && $cour->class->section) {
                    $classeComplet .= ' (' . $cour->class->section->nom_section . ')';
                }
                
                return [
                    'id' => $cour->id,
                    'text' => $classeComplet . ' - ' . $cour->matiere?->nom . ' (' . $cour->jour_semaine . ' ' . $cour->heure_format . ')',
                    'classe' => $classeComplet,
                    'matiere' => $cour->matiere->nom ?? '',
                    'enseignant' => $cour->enseignant->nom_complet ?? '',
                    'jour_semaine' => $cour->jour_semaine,
                    'heure_debut' => $cour->heure_debut?->format('H:i'),
                    'heure_fin' => $cour->heure_fin?->format('H:i'),
                    'salle' => $cour->salle,
                    'statut' => $cour->statut,
                    'statut_libelle' => $cour->statut_libelle ?? $cour->statut,
                ];
            });
        
        return response()->json($cours);
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        // ✅ ScopeByEtablissement s'en charge
        $stats = [
            'total' => Cour::where('statut', '!=', 'archive')->count(),
            'actifs' => Cour::where('statut', 'actif')->count(),
            'aujourd_hui' => Cour::where('jour_semaine', strtolower(Carbon::now()->locale('fr')->dayName))
                ->where('statut', 'actif')
                ->count(),
            'par_jour' => Cour::where('statut', 'actif')
                ->select('jour_semaine', DB::raw('count(*) as total'))
                ->groupBy('jour_semaine')
                ->get(),
            'total_heures' => $this->calculerHeuresTotales(),
            'heures_par_classe' => Cour::where('statut', 'actif')
                ->with('class')
                ->select('classe_id', DB::raw('count(*) as total_cours'))
                ->groupBy('classe_id')
                ->get()
                ->map(function($item) {
                    $classeComplet = $item->class->nom ?? 'Inconnue';
                    if ($item->class && $item->class->option) {
                        $classeComplet .= ' - ' . $item->class->option->nom_option;
                    }
                    if ($item->class && $item->class->section) {
                        $classeComplet .= ' (' . $item->class->section->nom_section . ')';
                    }
                    return [
                        'classe' => $classeComplet,
                        'total_cours' => $item->total_cours
                    ];
                }),
        ];
        
        return response()->json($stats);
    }

    /**
     * Vérifier les conflits d'horaire
     */
    public function checkConflits(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'enseignant_id' => 'required|exists:enseignants,id',
            'jour_semaine' => 'required|in:lundi,mardi,mercredi,jeudi,vendredi,samedi',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'salle' => 'nullable|string',
            'classe_id' => 'required|exists:classes,id',
            'cours_id' => 'nullable|exists:cours,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $conflits = [];

        // Vérifier conflit enseignant
        $conflitEnseignant = Cour::where('enseignant_id', $request->enseignant_id)
            ->where('jour_semaine', $request->jour_semaine)
            ->where('statut', 'actif')
            ->where(function($q) use ($request) {
                $q->whereBetween('heure_debut', [$request->heure_debut, $request->heure_fin])
                  ->orWhereBetween('heure_fin', [$request->heure_debut, $request->heure_fin])
                  ->orWhere(function($q2) use ($request) {
                      $q2->where('heure_debut', '<=', $request->heure_debut)
                         ->where('heure_fin', '>=', $request->heure_fin);
                  });
            })
            ->when($request->cours_id, function($q) use ($request) {
                return $q->where('id', '!=', $request->cours_id);
            })
            ->first();

        if ($conflitEnseignant) {
            $conflits[] = "L'enseignant est déjà occupé de " . 
                $conflitEnseignant->heure_debut->format('H:i') . " à " . 
                $conflitEnseignant->heure_fin->format('H:i') . 
                " en " . $conflitEnseignant->salle;
        }

        // Vérifier conflit salle
        if ($request->salle) {
            $conflitSalle = Cour::where('salle', $request->salle)
                ->where('jour_semaine', $request->jour_semaine)
                ->where('statut', 'actif')
                ->where(function($q) use ($request) {
                    $q->whereBetween('heure_debut', [$request->heure_debut, $request->heure_fin])
                      ->orWhereBetween('heure_fin', [$request->heure_debut, $request->heure_fin])
                      ->orWhere(function($q2) use ($request) {
                          $q2->where('heure_debut', '<=', $request->heure_debut)
                             ->where('heure_fin', '>=', $request->heure_fin);
                      });
                })
                ->when($request->cours_id, function($q) use ($request) {
                    return $q->where('id', '!=', $request->cours_id);
                })
                ->first();

            if ($conflitSalle) {
                $conflits[] = "La salle {$request->salle} est déjà occupée de " . 
                    $conflitSalle->heure_debut->format('H:i') . " à " . 
                    $conflitSalle->heure_fin->format('H:i');
            }
        }

        // Vérifier conflit classe
        $conflitClasse = Cour::where('classe_id', $request->classe_id)
            ->where('jour_semaine', $request->jour_semaine)
            ->where('statut', 'actif')
            ->where(function($q) use ($request) {
                $q->whereBetween('heure_debut', [$request->heure_debut, $request->heure_fin])
                  ->orWhereBetween('heure_fin', [$request->heure_debut, $request->heure_fin])
                  ->orWhere(function($q2) use ($request) {
                      $q2->where('heure_debut', '<=', $request->heure_debut)
                         ->where('heure_fin', '>=', $request->heure_fin);
                  });
            })
            ->when($request->cours_id, function($q) use ($request) {
                return $q->where('id', '!=', $request->cours_id);
            })
            ->first();

        if ($conflitClasse) {
            $classeComplet = $conflitClasse->class->nom ?? '';
            if ($conflitClasse->class && $conflitClasse->class->option) {
                $classeComplet .= ' - ' . $conflitClasse->class->option->nom_option;
            }
            if ($conflitClasse->class && $conflitClasse->class->section) {
                $classeComplet .= ' (' . $conflitClasse->class->section->nom_section . ')';
            }
            $conflits[] = "La classe $classeComplet a déjà cours de " . 
                $conflitClasse->heure_debut->format('H:i') . " à " . 
                $conflitClasse->heure_fin->format('H:i') . 
                " (" . $conflitClasse->matiere->nom . ")";
        }

        return response()->json([
            'success' => true,
            'has_conflits' => count($conflits) > 0,
            'conflits' => $conflits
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
        $classes = Classe::with(['option', 'section'])->where('active', true)->orderBy('nom')->get();
        $matieres = Matiere::where('statut', 'actif')->orderBy('nom')->get();
        $enseignants = Enseignant::where('statut', 'actif')->orderBy('nom_complet')->get();
        $academicYears = AnneesScolaire::where('statut', 'en_cours')->get();
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        
        return view('components.cours.create', compact(
            'classes',
            'matieres',
            'enseignants',
            'academicYears',
            'joursSemaine'
        ));
    }

    /**
     * Formulaire de création multiple (pour un enseignant)
     */
    public function createMultiple(): View
    {
        // ✅ ScopeByEtablissement s'en charge
        $enseignants = Enseignant::where('statut', 'actif')
            ->with(['etablissement', 'devise'])
            ->orderBy('nom_complet')
            ->get();
            
        $classes = Classe::where('active', true)
            ->with(['niveau', 'option', 'section', 'etablissement'])
            ->orderBy('nom')
            ->get();
            
        $matieres = Matiere::where('statut', 'actif')
            ->orderBy('nom')
            ->get();
        
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
        if (!$currentAcademicYear) {
            $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
        }
        
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        $etablissements = Etablissement::where('active', true)
            ->orderBy('nom')
            ->get();
        
        $niveaux = NiveauxScolaire::orderBy('nom')->get();
        $sections = Section::orderBy('nom_section')->get();
        
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        
        $classesData = $classes->map(function($classe) {
            return [
                'id' => $classe->id,
                'nom' => $classe->nom,
                'code_classe' => $classe->code_classe,
                'salle' => $classe->salle,
                'niveau' => $classe->niveau ? [
                    'id' => $classe->niveau->id,
                    'nom' => $classe->niveau->nom,
                    'code' => $classe->niveau->code ?? ''
                ] : null,
                'option' => $classe->option ? [
                    'id' => $classe->option->id,
                    'nom' => $classe->option->nom_option
                ] : null,
                'section' => $classe->section ? [
                    'id' => $classe->section->id,
                    'nom' => $classe->section->nom_section ?? $classe->section->nom
                ] : null,
                'section_lettre' => $classe->section_lettre,
                'effectif_max' => $classe->effectif_max,
                'etablissement_id' => $classe->etablissement_id,
                'etablissement_nom' => $classe->etablissement->nom ?? '',
                'active' => $classe->active
            ];
        });
        
        return view('components.cours.cours-create-multiple', compact(
            'enseignants',
            'classes',
            'classesData',
            'matieres',
            'academicYears',
            'currentAcademicYear',
            'etablissements',
            'niveaux',
            'sections',
            'joursSemaine'
        ));
    }

    /**
     * Formulaire d'édition multiple
     */
    public function editMultiple(Request $request)
    {
        $ids = $request->query('ids');
        if (!$ids) {
            return redirect()->route('admin.cours.index')
                ->with('error', 'Aucun cours sélectionné pour la modification.');
        }
        
        $courIds = explode(',', $ids);
        if (empty($courIds)) {
            return redirect()->route('admin.cours.index')
                ->with('error', 'IDs de cours invalides.');
        }
        
        // ✅ PLUS DE FILTRE MANUEL
        $cours = Cour::whereIn('id', $courIds)
            ->with(['class', 'class.option', 'class.section', 'matiere', 'enseignant', 'anneesScolaire'])
            ->get()
            ->map(function($c) {
                $c->heure_debut_formate = $c->heure_debut ? $c->heure_debut->format('H:i') : '';
                $c->heure_fin_formate = $c->heure_fin ? $c->heure_fin->format('H:i') : '';
                
                $classeComplet = $c->class->nom ?? '';
                if ($c->class && $c->class->option) {
                    $classeComplet .= ' - ' . $c->class->option->nom_option;
                }
                if ($c->class && $c->class->section) {
                    $classeComplet .= ' (' . ($c->class->section->nom_section ?? $c->class->section->nom) . ')';
                }
                $c->classe_nom_complet = $classeComplet;
                
                return $c;
            });
        
        if ($cours->count() !== count($courIds)) {
            return redirect()->route('admin.cours.index')
                ->with('error', 'Certains cours sélectionnés n\'existent pas.');
        }
        
        if ($cours->where('statut', 'archive')->isNotEmpty()) {
            return redirect()->route('admin.cours.index')
                ->with('error', 'Impossible de modifier des cours archivés.');
        }
        
        $enseignants = Enseignant::where('statut', 'actif')->orderBy('nom_complet')->get();
        $classes = Classe::where('active', true)->with(['niveau', 'option', 'section'])->orderBy('nom')->get();
        $matieres = Matiere::where('statut', 'actif')->orderBy('nom')->get();
        $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first() 
            ?? AnneesScolaire::orderBy('date_debut', 'desc')->first();
        
        $classesData = $classes->map(fn($c) => [
            'id' => $c->id,
            'nom' => $c->nom,
            'option' => $c->option ? [
                'id' => $c->option->id,
                'nom' => $c->option->nom_option
            ] : null,
            'section' => $c->section ? [
                'id' => $c->section->id,
                'nom' => $c->section->nom_section ?? $c->section->nom
            ] : null
        ]);
        
        return view('components.cours.cours-create-multiple', [
            'enseignants' => $enseignants,
            'classes' => $classes,
            'classesData' => $classesData,
            'matieres' => $matieres,
            'currentAcademicYear' => $currentAcademicYear,
            'academicYears' => AnneesScolaire::orderBy('date_debut', 'desc')->get(),
            'joursSemaine' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'],
            'cours' => $cours,
            'firstCour' => $cours->first(),
            'isEditMode' => true,
            'form_action' => route('admin.cours.update.multiple'),
            'form_method' => 'PUT',
            'disable_enseignant' => $cours->pluck('enseignant_id')->unique()->count() === 1,
            'disable_annee_scolaire' => true,
            'batch_id' => 'EDIT-COURS-' . strtoupper(Str::random(10)),
        ]);
    }

    /**
     * Édition simple
     */
    public function edit($id): View|RedirectResponse
    {
        // ✅ PLUS DE FILTRE MANUEL
        $cour = Cour::with(['class', 'class.option', 'class.section', 'matiere', 'enseignant'])->findOrFail($id);
        
        if ($cour->statut === 'archive') {
            return redirect()->route('admin.cours.index')
                ->with('error', 'Impossible de modifier un cours archivé.');
        }
        
        $classes = Classe::with(['option', 'section'])->where('active', true)->orderBy('nom')->get();
        $matieres = Matiere::where('statut', 'actif')->orderBy('nom')->get();
        $enseignants = Enseignant::where('statut', 'actif')->orderBy('nom_complet')->get();
        $academicYears = AnneesScolaire::all();
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        
        return view('components.cours.edit', compact(
            'cour',
            'classes',
            'matieres',
            'enseignants',
            'academicYears',
            'joursSemaine'
        ));
    }

    /**
     * Mise à jour simple
     */
    public function update(Cour $cour, Request $request): RedirectResponse
    {
        if ($cour->statut !== 'actif') {
            return redirect()->route('admin.cours.index')
                ->with('error', 'Impossible de modifier un cours archivé.');
        }
        
        $validator = Validator::make($request->all(), [
            'classe_id' => 'sometimes|required|exists:classes,id',
            'matiere_id' => 'sometimes|required|exists:matieres,id',
            'enseignant_id' => 'sometimes|required|exists:enseignants,id',
            'jour_semaine' => 'sometimes|required|in:lundi,mardi,mercredi,jeudi,vendredi,samedi',
            'heure_debut' => 'sometimes|required|date_format:H:i',
            'heure_fin' => 'sometimes|required|date_format:H:i|after:heure_debut',
            'salle' => 'nullable|string|max:50',
            'annee_scolaire_id' => 'sometimes|required|exists:annees_scolaires,id',
            'statut' => 'sometimes|in:actif,suspendu,termine',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if ($request->hasAny(['enseignant_id', 'jour_semaine', 'heure_debut', 'heure_fin', 'salle', 'classe_id'])) {
            $conflits = $this->verifierConflitsPourUpdate($cour, $request);
            if (!empty($conflits)) {
                return redirect()->back()
                    ->with('error', 'Conflit d\'horaire détecté : ' . implode(', ', $conflits))
                    ->withInput();
            }
        }

        $data = $request->only([
            'classe_id', 'matiere_id', 'enseignant_id', 'jour_semaine',
            'heure_debut', 'heure_fin', 'salle', 'annee_scolaire_id', 'statut'
        ]);

        $cour->update($data);

        Log::info('Cours mis à jour', ['cours_id' => $cour->id]);

        return redirect()
            ->route('admin.cours.index')
            ->with('success', 'Cours mis à jour avec succès!');
    }

    /**
     * Vérifier les conflits pour la mise à jour
     */
    private function verifierConflitsPourUpdate(Cour $cour, Request $request): array
    {
        $enseignantId = $request->enseignant_id ?? $cour->enseignant_id;
        $classeId = $request->classe_id ?? $cour->classe_id;
        $jour = $request->jour_semaine ?? $cour->jour_semaine;
        $debut = $request->heure_debut ?? $cour->heure_debut?->format('H:i');
        $fin = $request->heure_fin ?? $cour->heure_fin?->format('H:i');
        $salle = $request->salle ?? $cour->salle;

        $conflits = [];

        $conflitEnseignant = Cour::where('enseignant_id', $enseignantId)
            ->where('jour_semaine', $jour)
            ->where('statut', 'actif')
            ->where('id', '!=', $cour->id)
            ->where(function($q) use ($debut, $fin) {
                $q->whereBetween('heure_debut', [$debut, $fin])
                  ->orWhereBetween('heure_fin', [$debut, $fin])
                  ->orWhere(function($q2) use ($debut, $fin) {
                      $q2->where('heure_debut', '<=', $debut)
                         ->where('heure_fin', '>=', $fin);
                  });
            })
            ->exists();

        if ($conflitEnseignant) {
            $conflits[] = "L'enseignant est déjà occupé";
        }

        if ($salle) {
            $conflitSalle = Cour::where('salle', $salle)
                ->where('jour_semaine', $jour)
                ->where('statut', 'actif')
                ->where('id', '!=', $cour->id)
                ->where(function($q) use ($debut, $fin) {
                    $q->whereBetween('heure_debut', [$debut, $fin])
                      ->orWhereBetween('heure_fin', [$debut, $fin])
                      ->orWhere(function($q2) use ($debut, $fin) {
                          $q2->where('heure_debut', '<=', $debut)
                             ->where('heure_fin', '>=', $fin);
                      });
                })
                ->exists();

            if ($conflitSalle) {
                $conflits[] = "La salle est déjà occupée";
            }
        }

        $conflitClasse = Cour::where('classe_id', $classeId)
            ->where('jour_semaine', $jour)
            ->where('statut', 'actif')
            ->where('id', '!=', $cour->id)
            ->where(function($q) use ($debut, $fin) {
                $q->whereBetween('heure_debut', [$debut, $fin])
                  ->orWhereBetween('heure_fin', [$debut, $fin])
                  ->orWhere(function($q2) use ($debut, $fin) {
                      $q2->where('heure_debut', '<=', $debut)
                         ->where('heure_fin', '>=', $fin);
                  });
            })
            ->exists();

        if ($conflitClasse) {
            $conflits[] = "La classe a déjà cours";
        }

        return $conflits;
    }

    /**
     * Mise à jour multiple des cours
     */
    public function updateMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
            if (!$currentAcademicYear) {
                $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
            }
            
            $validator = Validator::make($request->all(), [
                'enseignant_id' => 'sometimes|required|exists:enseignants,id',
                'cours' => 'required|array|min:1',
                'cours.*.id' => 'required|exists:cours,id',
                'cours.*.classe_id' => 'sometimes|required|exists:classes,id',
                'cours.*.matiere_id' => 'sometimes|required|exists:matieres,id',
                'cours.*.jour_semaine' => 'sometimes|required|in:lundi,mardi,mercredi,jeudi,vendredi,samedi',
                'cours.*.heure_debut' => 'sometimes|required|date_format:H:i',
                'cours.*.heure_fin' => 'sometimes|required|date_format:H:i|after:cours.*.heure_debut',
                'cours.*.salle' => 'nullable|string|max:50',
                'cours.*.statut' => 'sometimes|in:actif,suspendu,termine',
            ]);

            if ($validator->fails()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'COURS-UPDATE-' . strtoupper(Str::random(10));
            $coursData = $request->cours;
            $updatedCount = 0;
            $errors = [];

            foreach ($coursData as $index => $courData) {
                try {
                    if (!isset($courData['id'])) {
                        $errors[] = "Le cours à l'index $index n'a pas d'ID fourni";
                        continue;
                    }
                    
                    // ✅ PLUS DE FILTRE MANUEL
                    $cour = Cour::find($courData['id']);
                    
                    if (!$cour) {
                        $errors[] = "Cours ID {$courData['id']} non trouvé";
                        continue;
                    }
                    
                    if ($cour->statut !== 'actif') {
                        $errors[] = "Impossible de modifier le cours ID {$cour->id} car il est archivé";
                        continue;
                    }
                    
                    $updateData = [];

                    if (isset($courData['classe_id'])) {
                        $updateData['classe_id'] = $courData['classe_id'];
                    }
                    
                    if (isset($courData['matiere_id'])) {
                        $updateData['matiere_id'] = $courData['matiere_id'];
                    }
                    
                    if (isset($courData['enseignant_id'])) {
                        $updateData['enseignant_id'] = $courData['enseignant_id'];
                    } elseif ($request->has('enseignant_id') && !empty($request->enseignant_id)) {
                        $updateData['enseignant_id'] = $request->enseignant_id;
                    }
                    
                    if (isset($courData['jour_semaine'])) {
                        $updateData['jour_semaine'] = $courData['jour_semaine'];
                    }
                    
                    if (isset($courData['heure_debut'])) {
                        $updateData['heure_debut'] = $courData['heure_debut'];
                    }
                    
                    if (isset($courData['heure_fin'])) {
                        $updateData['heure_fin'] = $courData['heure_fin'];
                    }
                    
                    if (array_key_exists('salle', $courData)) {
                        $updateData['salle'] = $courData['salle'];
                    }
                    
                    if (isset($courData['statut'])) {
                        $updateData['statut'] = $courData['statut'];
                    }

                    if (!empty($updateData) && $this->aDesChangementsHoraires($updateData)) {
                        $checkRequest = new Request($updateData);
                        $conflits = $this->verifierConflitsPourUpdate($cour, $checkRequest);
                        if (!empty($conflits)) {
                            $errors[] = "Cours ID {$cour->id}: Conflit - " . implode(', ', $conflits);
                            continue;
                        }
                    }

                    if (!empty($updateData)) {
                        $cour->update($updateData);
                    }
                    
                    $updatedCount++;

                    Log::info('Cours mis à jour (multiple)', [
                        'cours_id' => $cour->id,
                        'batch_id' => $batchId,
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour le cours ID {$courData['id']}: " . $e->getMessage();
                    Log::error('Erreur mise à jour cours', [
                        'cours_id' => $courData['id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($updatedCount === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun cours n\'a pu être mis à jour',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $message = "$updatedCount cours mis à jour avec succès!";
            if (count($errors) > 0) {
                $message .= " (" . count($errors) . " erreur(s))";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.cours.multiple.update.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'updated' => $updatedCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique mise à jour multiple cours', [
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
     * Vérifier s'il y a des changements d'horaire
     */
    private function aDesChangementsHoraires(array $updateData): bool
    {
        $champsHoraires = ['enseignant_id', 'classe_id', 'jour_semaine', 'heure_debut', 'heure_fin', 'salle'];
        foreach ($champsHoraires as $champ) {
            if (isset($updateData[$champ])) {
                return true;
            }
        }
        return false;
    }

    /**
     * Mise à jour rapide
     */
    public function updateSpeed(Cour $cour, Request $req): JsonResponse
    {
        if ($cour->statut !== 'actif') {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Impossible de modifier un cours archivé'
            ], 403);
        }
        
        foreach ($req->all() as $key => $value) {
            if (in_array($key, ['salle', 'statut'])) {
                $cour->update([$key => $value]);
            }
        }

        return response()->json([
            'isSuccess' => true,
            'data' => $req->all()
        ]);
    }

    /**
     * Afficher les détails d'un cours (pour AJAX)
     */
    public function show($id)
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL
            $cour = Cour::with([
                'class', 
                'class.section', 
                'class.option',
                'matiere', 
                'enseignant', 
                'anneesScolaire'
            ])->find($id);
            
            if (!$cour) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cours non trouvé'
                ], 404);
            }
            
            // ✅ CONSTRUCTION DU NOM COMPLET DE LA CLASSE AVEC OPTION + SECTION
            $classeNomComplet = $cour->class->nom ?? '';
            
            if ($cour->class && $cour->class->option) {
                $classeNomComplet .= ' - ' . $cour->class->option->nom_option;
            }
            
            if ($cour->class && $cour->class->section) {
                $classeNomComplet .= ' (' . $cour->class->section->nom_section . ')';
            }
            
            $nbAbsences = $cour->absences()->count();
            $nbNotes = $cour->notes()->count();
            
            if (request()->ajax()) {
                $html = view('components.cours.details-content', compact(
                    'cour', 
                    'nbAbsences', 
                    'nbNotes',
                    'classeNomComplet'
                ))->render();
                
                return response()->json([
                    'success' => true,
                    'html' => $html
                ]);
            }
            
            return redirect()->route('admin.cours.index')
                ->with('info', "Détails du cours - {$classeNomComplet} - " . ($cour->matiere->nom ?? ''));
                
        } catch (\Exception $e) {
            Log::error('Erreur chargement détails cours', [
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
    // 4. MÉTHODES D'ARCHIVAGE
    // ============================================

    /**
     * ✅ ARCHIVER un cours (individuel)
     */
    public function archiver(Cour $cour): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            if ($cour->notes()->exists() || $cour->absences()->exists()) {
                return redirect()->back()
                    ->with('error', 'Impossible d\'archiver ce cours car il a déjà des notes ou des absences enregistrées.');
            }
            
            $cour->statut = 'archive';
            $cour->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.cours.index')
                ->with('success', "Le cours a été archivé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur archivage cours', [
                'cours_id' => $cour->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'archivage: ' . $e->getMessage());
        }
    }

    /**
     * ✅ RÉACTIVER un cours archivé
     */
    public function reactiver(Cour $cour): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $conflits = $this->verifierConflitsPourReactivation($cour);
            if (!empty($conflits)) {
                return redirect()->back()
                    ->with('error', 'Impossible de réactiver : ' . implode(', ', $conflits));
            }
            
            $cour->statut = 'actif';
            $cour->save();
            
            DB::commit();
            
            return redirect()
                ->route('admin.cours.index')
                ->with('success', "Le cours a été réactivé avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réactivation cours', [
                'cours_id' => $cour->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la réactivation: ' . $e->getMessage());
        }
    }

    /**
     * Vérifier les conflits pour la réactivation
     */
    private function verifierConflitsPourReactivation(Cour $cour): array
    {
        $conflits = [];

        $conflitEnseignant = Cour::where('enseignant_id', $cour->enseignant_id)
            ->where('jour_semaine', $cour->jour_semaine)
            ->where('statut', 'actif')
            ->where('id', '!=', $cour->id)
            ->where(function($q) use ($cour) {
                $q->whereBetween('heure_debut', [$cour->heure_debut, $cour->heure_fin])
                  ->orWhereBetween('heure_fin', [$cour->heure_debut, $cour->heure_fin])
                  ->orWhere(function($q2) use ($cour) {
                      $q2->where('heure_debut', '<=', $cour->heure_debut)
                         ->where('heure_fin', '>=', $cour->heure_fin);
                  });
            })
            ->exists();

        if ($conflitEnseignant) {
            $conflits[] = "L'enseignant est déjà occupé sur ce créneau";
        }

        if ($cour->salle) {
            $conflitSalle = Cour::where('salle', $cour->salle)
                ->where('jour_semaine', $cour->jour_semaine)
                ->where('statut', 'actif')
                ->where('id', '!=', $cour->id)
                ->where(function($q) use ($cour) {
                    $q->whereBetween('heure_debut', [$cour->heure_debut, $cour->heure_fin])
                      ->orWhereBetween('heure_fin', [$cour->heure_debut, $cour->heure_fin])
                      ->orWhere(function($q2) use ($cour) {
                          $q2->where('heure_debut', '<=', $cour->heure_debut)
                             ->where('heure_fin', '>=', $cour->heure_fin);
                      });
                })
                ->exists();

            if ($conflitSalle) {
                $conflits[] = "La salle {$cour->salle} est déjà occupée";
            }
        }

        $conflitClasse = Cour::where('classe_id', $cour->classe_id)
            ->where('jour_semaine', $cour->jour_semaine)
            ->where('statut', 'actif')
            ->where('id', '!=', $cour->id)
            ->where(function($q) use ($cour) {
                $q->whereBetween('heure_debut', [$cour->heure_debut, $cour->heure_fin])
                  ->orWhereBetween('heure_fin', [$cour->heure_debut, $cour->heure_fin])
                  ->orWhere(function($q2) use ($cour) {
                      $q2->where('heure_debut', '<=', $cour->heure_debut)
                         ->where('heure_fin', '>=', $cour->heure_fin);
                  });
            })
            ->exists();

        if ($conflitClasse) {
            $conflits[] = "La classe a déjà cours sur ce créneau";
        }

        return $conflits;
    }

    /**
     * ✅ ARCHIVAGE MULTIPLE de cours
     */
    public function massArchive(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $courIds = explode(',', $request->cour_ids);
            // ✅ PLUS DE FILTRE MANUEL
            $cours = Cour::whereIn('id', $courIds)
                ->where('statut', 'actif')
                ->get();
            
            $count = 0;
            $errors = [];
            
            foreach ($cours as $cour) {
                if ($cour->notes()->exists() || $cour->absences()->exists()) {
                    $errors[] = "Cours ID {$cour->id} (avec notes/absences)";
                    continue;
                }
                
                $cour->statut = 'archive';
                $cour->save();
                $count++;
            }
            
            DB::commit();
            
            $message = "{$count} cours archivé(s) avec succès.";
            if (count($errors) > 0) {
                $message .= " Non archivés: " . implode(', ', $errors);
            }
            
            return redirect()
                ->route('admin.cours.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur archivage multiple cours', [
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'archivage multiple: ' . $e->getMessage());
        }
    }

    /**
     * ✅ RÉACTIVATION MULTIPLE de cours
     */
    public function massReactivate(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $courIds = explode(',', $request->cour_ids);
            
            /** @var \Illuminate\Database\Eloquent\Collection|\App\Models\Cour[] $cours */
            $cours = Cour::whereIn('id', $courIds)
                ->where('statut', 'archive')
                ->get();
            
            $count = 0;
            $errors = [];
            
            /** @var \App\Models\Cour $cour */
            foreach ($cours as $cour) {
                $conflits = $this->verifierConflitsPourReactivation($cour);
                if (!empty($conflits)) {
                    $errors[] = "Cours ID {$cour->id}: " . implode(', ', $conflits);
                    continue;
                }
                
                $cour->statut = 'actif';
                $cour->save();
                $count++;
            }
            
            DB::commit();
            
            $message = "{$count} cours réactivé(s) avec succès.";
            if (count($errors) > 0) {
                $message .= " Non réactivés: " . implode(', ', $errors);
            }
            
            return redirect()
                ->route('admin.cours.index')
                ->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réactivation multiple cours', [
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la réactivation multiple: ' . $e->getMessage());
        }
    }

    /**
     * ✅ SUPPRESSION (désactivée - utiliser archivage)
     */
    public function delete(Cour $cour): RedirectResponse
    {
        return redirect()
            ->route('admin.cours.index')
            ->with('error', 'La suppression directe n\'est pas autorisée. Veuillez utiliser l\'archivage.');
    }

    /**
     * Création multiple de cours (pour un enseignant)
     */
    public function storeMultiple(Request $request): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $currentAcademicYear = AnneesScolaire::where('statut', 'en_cours')->first();
            if (!$currentAcademicYear) {
                $currentAcademicYear = AnneesScolaire::orderBy('date_debut', 'desc')->first();
            }
            
            if (!$currentAcademicYear) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune année scolaire trouvée dans le système.'
                ], 400);
            }
            
            $validator = Validator::make($request->all(), [
                'enseignant_id' => 'required|exists:enseignants,id',
                'cours' => 'required|array|min:1',
                'cours.*.classe_id' => 'required|exists:classes,id',
                'cours.*.matiere_id' => 'required|exists:matieres,id',
                'cours.*.jour_semaine' => 'required|in:lundi,mardi,mercredi,jeudi,vendredi,samedi',
                'cours.*.heure_debut' => 'required|date_format:H:i',
                'cours.*.heure_fin' => 'required|date_format:H:i|after:cours.*.heure_debut',
                'cours.*.salle' => 'nullable|string|max:50',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez corriger les erreurs de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $batchId = 'COURS-BATCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            
            $cours = [];
            $coursData = $request->cours;
            $errors = [];
            $tousConflits = [];

            foreach ($coursData as $index => $courData) {
                try {
                    $conflits = $this->verifierConflitsPourCreation(
                        $request->enseignant_id,
                        $courData['classe_id'],
                        $courData['jour_semaine'],
                        $courData['heure_debut'],
                        $courData['heure_fin'],
                        $courData['salle'] ?? null
                    );

                    if (!empty($conflits)) {
                        $tousConflits[] = "Cours à l'index " . ($index + 1) . " : " . implode(', ', $conflits);
                        continue;
                    }

                    $courCreateData = [
                        'classe_id' => $courData['classe_id'],
                        'matiere_id' => $courData['matiere_id'],
                        'enseignant_id' => $request->enseignant_id,
                        'jour_semaine' => $courData['jour_semaine'],
                        'heure_debut' => $courData['heure_debut'],
                        'heure_fin' => $courData['heure_fin'],
                        'salle' => $courData['salle'] ?? null,
                        'annee_scolaire_id' => $currentAcademicYear->id,
                        'statut' => 'actif',
                    ];

                    $cour = Cour::create($courCreateData);
                    
                    $cours[] = $cour;

                    Log::info('Cours créé (multiple)', [
                        'cours_id' => $cour->id,
                        'batch_id' => $batchId,
                        'enseignant_id' => $cour->enseignant_id,
                        'annee_scolaire_id' => $currentAcademicYear->id
                    ]);

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour le cours à l'index " . ($index + 1) . ": " . $e->getMessage();
                    Log::error('Erreur création cours multiple', [
                        'index' => $index,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if (!empty($tousConflits)) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Conflits d\'horaires détectés',
                    'errors' => $tousConflits
                ], 409);
            }

            if (count($cours) === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun cours n\'a pu être créé',
                    'errors' => $errors
                ], 500);
            }

            DB::commit();

            $successCount = count($cours);
            $message = "$successCount cours créé(s) avec succès pour l'enseignant!";

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('admin.cours.multiple.success', ['batchId' => $batchId]),
                'data' => [
                    'batch_id' => $batchId,
                    'count' => $successCount,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur critique création multiple cours', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création multiple: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Vérifier les conflits pour la création d'un cours
     */
    private function verifierConflitsPourCreation($enseignantId, $classeId, $jour, $debut, $fin, $salle): array
    {
        $conflits = [];

        $heureDebut = Carbon::parse($debut);
        $heureFin = Carbon::parse($fin);

        $conflitEnseignant = Cour::where('enseignant_id', $enseignantId)
            ->where('jour_semaine', $jour)
            ->whereIn('statut', ['actif', 'suspendu'])
            ->where(function($q) use ($heureDebut, $heureFin) {
                $q->whereBetween('heure_debut', [$heureDebut, $heureFin])
                  ->orWhereBetween('heure_fin', [$heureDebut, $heureFin])
                  ->orWhere(function($q2) use ($heureDebut, $heureFin) {
                      $q2->where('heure_debut', '<=', $heureDebut)
                         ->where('heure_fin', '>=', $heureFin);
                  });
            })
            ->exists();

        if ($conflitEnseignant) {
            $conflits[] = "Conflit d'horaire : L'enseignant est déjà occupé sur ce créneau";
        }

        if ($salle && !empty($salle)) {
            $conflitSalle = Cour::where('salle', $salle)
                ->where('jour_semaine', $jour)
                ->whereIn('statut', ['actif', 'suspendu'])
                ->where(function($q) use ($heureDebut, $heureFin) {
                    $q->whereBetween('heure_debut', [$heureDebut, $heureFin])
                      ->orWhereBetween('heure_fin', [$heureDebut, $heureFin])
                      ->orWhere(function($q2) use ($heureDebut, $heureFin) {
                          $q2->where('heure_debut', '<=', $heureDebut)
                             ->where('heure_fin', '>=', $heureFin);
                      });
                })
                ->exists();

            if ($conflitSalle) {
                $conflits[] = "Conflit de salle : La salle '$salle' est déjà occupée sur ce créneau";
            }
        }

        $conflitClasse = Cour::where('classe_id', $classeId)
            ->where('jour_semaine', $jour)
            ->whereIn('statut', ['actif', 'suspendu'])
            ->where(function($q) use ($heureDebut, $heureFin) {
                $q->whereBetween('heure_debut', [$heureDebut, $heureFin])
                  ->orWhereBetween('heure_fin', [$heureDebut, $heureFin])
                  ->orWhere(function($q2) use ($heureDebut, $heureFin) {
                      $q2->where('heure_debut', '<=', $heureDebut)
                         ->where('heure_fin', '>=', $heureFin);
                  });
            })
            ->exists();

        if ($conflitClasse) {
            $conflits[] = "Conflit d'emploi du temps : La classe a déjà cours sur ce créneau";
        }

        return $conflits;
    }

    // ============================================
    // 5. MÉTHODES D'HISTORIQUE
    // ============================================

    /**
     * Afficher la liste des cours archivés (historique)
     */
    public function historique(Request $request): View
    {
        // ✅ PLUS DE FILTRE MANUEL - Scope s'en charge (via matiere)
        $query = Cour::with(['class', 'class.option', 'class.section', 'matiere', 'enseignant', 'annees_scolaire'])
            ->where('statut', 'archive')
            ->orderBy('updated_at', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('salle', 'like', "%{$search}%")
                  ->orWhereHas('class', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%")
                          ->orWhereHas('option', function($opt) use ($search) {
                              $opt->where('nom_option', 'like', "%{$search}%");
                          })
                          ->orWhereHas('section', function($sec) use ($search) {
                              $sec->where('nom_section', 'like', "%{$search}%");
                          });
                  })
                  ->orWhereHas('matiere', function($sub) use ($search) {
                      $sub->where('nom', 'like', "%{$search}%");
                  })
                  ->orWhereHas('enseignant', function($sub) use ($search) {
                      $sub->where('nom_complet', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }
        
        if ($request->filled('matiere_id')) {
            $query->where('matiere_id', $request->matiere_id);
        }
        
        if ($request->filled('enseignant_id')) {
            $query->where('enseignant_id', $request->enseignant_id);
        }
        
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }
        
        $coursArchive = $query->paginate(15)->withQueryString();
        
        $stats = [
            'total' => Cour::where('statut', 'archive')->count(),
            'par_classe' => Cour::where('statut', 'archive')
                ->with('class')
                ->select('classe_id', DB::raw('count(*) as total'))
                ->groupBy('classe_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $classeComplet = $item->class->nom ?? 'Inconnue';
                    if ($item->class && $item->class->option) {
                        $classeComplet .= ' - ' . $item->class->option->nom_option;
                    }
                    if ($item->class && $item->class->section) {
                        $classeComplet .= ' (' . $item->class->section->nom_section . ')';
                    }
                    return [$classeComplet => $item->total];
                }),
            'par_mois' => Cour::where('statut', 'archive')
                ->select(DB::raw('DATE_FORMAT(updated_at, "%Y-%m") as mois'), DB::raw('count(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(6)
                ->pluck('total', 'mois'),
        ];
        
        $classes = Classe::with(['option', 'section'])->where('active', true)->orderBy('nom')->get();
        $matieres = Matiere::where('statut', 'actif')->orderBy('nom')->get();
        $enseignants = Enseignant::orderBy('nom_complet')->get();
        $academicYears = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        
        return view('components.cours.historique', compact(
            'coursArchive',
            'stats',
            'classes',
            'matieres',
            'enseignants',
            'academicYears'
        ));
    }

    // ============================================
    // 6. MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Dupliquer un cours
     */
    public function duplicate($id): RedirectResponse
    {
        try {
            // ✅ PLUS DE FILTRE MANUEL
            $cour = Cour::findOrFail($id);
            
            if ($cour->statut !== 'actif') {
                return redirect()->back()
                    ->with('error', 'Impossible de dupliquer un cours archivé.');
            }
            
            $newCour = $cour->replicate();
            $newCour->save();
            
            return redirect()
                ->route('admin.cours.index')
                ->with('success', 'Cours dupliqué avec succès!');
                
        } catch (\Exception $e) {
            Log::error('Erreur duplication cours', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la duplication: ' . $e->getMessage());
        }
    }

    /**
     * Exporter les cours en CSV
     */
    public function export(Request $request)
    {
        $anneeScolaireId = $request->get('annee_scolaire_id');
        $format = $request->get('format', 'csv');
        
        $query = Cour::with(['class', 'class.option', 'class.section', 'matiere', 'enseignant', 'annees_scolaire'])
            ->where('statut', '!=', 'archive');
        
        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }
        
        $cours = $query->orderBy('jour_semaine')->orderBy('heure_debut')->get();
        
        if ($format === 'csv') {
            $filename = 'cours-' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];
            
            $callback = function() use ($cours) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                
                fputcsv($file, [
                    'ID', 'Classe', 'Option', 'Section', 'Matière', 'Enseignant', 'Jour', 
                    'Heure début', 'Heure fin', 'Salle', 'Année scolaire', 'Statut'
                ]);
                
                foreach ($cours as $cour) {
                    $classeNom = $cour->class->nom ?? '';
                    $optionNom = $cour->class && $cour->class->option ? $cour->class->option->nom_option : '';
                    $sectionNom = $cour->class && $cour->class->section ? $cour->class->section->nom_section : '';
                    
                    fputcsv($file, [
                        $cour->id,
                        $classeNom,
                        $optionNom,
                        $sectionNom,
                        $cour->matiere->nom ?? '',
                        $cour->enseignant->nom_complet ?? '',
                        $cour->jour_semaine,
                        $cour->heure_debut?->format('H:i'),
                        $cour->heure_fin?->format('H:i'),
                        $cour->salle,
                        $cour->annees_scolaire->annee ?? '',
                        $cour->statut
                    ]);
                }
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        $pdf = Pdf::loadView('pdf.cours-export', [
            'cours' => $cours,
            'date' => now()->format('d/m/Y')
        ]);
        
        return $pdf->download('cours-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Page de succès pour création multiple
     */
    public function multipleSuccess($batchId): RedirectResponse
    {
        $count = 1;
        return redirect()
            ->route('admin.cours.index')
            ->with('success', "$count cours créé(s) avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    /**
     * Page de succès pour mise à jour multiple
     */
    public function multipleUpdateSuccess($batchId): RedirectResponse
    {
        $count = 1;
        return redirect()
            ->route('admin.cours.index')
            ->with('success', "$count cours mis à jour avec succès! (Lot: " . substr($batchId, -6) . ")");
    }

    // ============================================
    // 7. MÉTHODES SPÉCIFIQUES AUX COURS
    // ============================================

    /**
     * Emploi du temps d'un enseignant
     */
    public function emploiDuTempsEnseignant($enseignantId, Request $request)
    {
        $enseignant = Enseignant::findOrFail($enseignantId);
        $anneeScolaireId = $request->get('annee_scolaire_id', AnneesScolaire::where('statut', 'en_cours')->first()?->id);
        
        $cours = Cour::with(['class', 'class.option', 'class.section', 'matiere'])
            ->where('enseignant_id', $enseignantId)
            ->where('annee_scolaire_id', $anneeScolaireId)
            ->where('statut', 'actif')
            ->orderBy('jour_semaine')
            ->orderBy('heure_debut')
            ->get();
        
        Log::info('Emploi du temps enseignant', [
            'enseignant_id' => $enseignantId,
            'annee_scolaire_id' => $anneeScolaireId,
            'nb_cours' => $cours->count()
        ]);
        
        $coursGroupes = $cours->groupBy('jour_semaine');
        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('components.cours.emploi-du-temps-enseignant-content', compact(
                    'enseignant', 'coursGroupes', 'jours', 'anneeScolaireId'
                ))->render()
            ]);
        }
        
        return view('components/cours/emploi-du-temps-enseignant-content', compact(
            'enseignant', 
            'coursGroupes', 
            'jours', 
            'anneeScolaireId'
        ));
    }

    /**
     * Emploi du temps d'une classe
     */
    public function emploiDuTempsClasse($classeId, Request $request): View
    {
        $classe = Classe::with(['option', 'section'])->findOrFail($classeId);
        $anneeScolaireId = $request->get('annee_scolaire_id', AnneesScolaire::where('statut', 'en_cours')->first()?->id);
        
        $cours = Cour::with(['matiere', 'enseignant', 'class'])
            ->where('classe_id', $classeId)
            ->where('annee_scolaire_id', $anneeScolaireId)
            ->where('statut', 'actif')
            ->orderBy('jour_semaine')
            ->orderBy('heure_debut')
            ->get()
            ->groupBy('jour_semaine');
        
        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        
        return view('components.cours.emploi-du-temps-classe', compact(
            'classe', 
            'cours', 
            'jours', 
            'anneeScolaireId'
        ));
    }

    /**
     * Vue calendrier / planning
     */
    public function calendrier(Request $request): View|JsonResponse
    {
        $anneeScolaireId = $request->get('annee_scolaire_id', AnneesScolaire::where('statut', 'en_cours')->first()?->id);
        $classeId = $request->get('classe_id');
        $enseignantId = $request->get('enseignant_id');
        $salle = $request->get('salle');
        $offset = (int) $request->get('offset', 0);
        
        $query = Cour::with(['class', 'class.option', 'class.section', 'matiere', 'enseignant'])
            ->where('annee_scolaire_id', $anneeScolaireId)
            ->where('statut', 'actif');
        
        if ($classeId) {
            $query->where('classe_id', $classeId);
        }
        
        if ($enseignantId) {
            $query->where('enseignant_id', $enseignantId);
        }
        
        if ($salle) {
            $query->whereHas('class', function($q) use ($salle) {
                $q->where('salle', $salle);
            });
        }
        
        $cours = $query->orderBy('jour_semaine')
            ->orderBy('heure_debut')
            ->get()
            ->groupBy('jour_semaine');
        
        $classes = Classe::with(['option', 'section'])
            ->where('active', true)
            ->orderBy('nom')
            ->get();
            
        $enseignants = Enseignant::where('statut', 'actif')
            ->orderBy('nom_complet')
            ->get();
            
        $salles = Cour::where('statut', 'actif')
            ->whereHas('class', function($q) {
                $q->whereNotNull('salle');
            })
            ->get()
            ->pluck('class.salle')
            ->unique()
            ->sort()
            ->values();
        
        $filtres = [
            'classe_id' => $classeId,
            'enseignant_id' => $enseignantId,
            'salle' => $salle
        ];
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('components.cours.calendrier-content', compact(
                    'cours', 
                    'classes',
                    'enseignants', 
                    'salles', 
                    'filtres', 
                    'offset'
                ))->render()
            ]);
        }
        
        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        
        return view('components.cours.calendrier', compact(
            'cours',
            'jours',
            'anneeScolaireId',
            'classeId',
            'enseignantId',
            'salle',
            'classes',
            'enseignants', 
            'salles',
            'offset',
            'filtres'
        ));
    }

    /**
     * Annuler un cours
     */
    public function annuler(Cour $cour, Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $validator = Validator::make($request->all(), [
                'motif_annulation' => 'required|string|max:255',
                'date_annulation' => 'required|date',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }
            
            $cour->statut = 'suspendu';
            $cour->save();
            
            Log::info('Cours annulé', [
                'cours_id' => $cour->id,
                'motif' => $request->motif_annulation,
                'date' => $request->date_annulation
            ]);
            
            DB::commit();
            
            return redirect()
                ->route('admin.cours.index')
                ->with('success', 'Cours annulé avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur annulation cours', [
                'cours_id' => $cour->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'annulation: ' . $e->getMessage());
        }
    }

    /**
     * Assigner un remplaçant
     */
    public function assignerRemplacant(Cour $cour, Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $validator = Validator::make($request->all(), [
                'remplacant_id' => 'required|exists:enseignants,id',
                'date_remplacement' => 'required|date',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }
            
            $remplacant = Enseignant::find($request->remplacant_id);
            $jour = $cour->jour_semaine;
            $debut = $cour->heure_debut;
            $fin = $cour->heure_fin;
            
            $conflit = Cour::where('enseignant_id', $request->remplacant_id)
                ->where('jour_semaine', $jour)
                ->where('statut', 'actif')
                ->where(function($q) use ($debut, $fin) {
                    $q->whereBetween('heure_debut', [$debut, $fin])
                      ->orWhereBetween('heure_fin', [$debut, $fin])
                      ->orWhere(function($q2) use ($debut, $fin) {
                          $q2->where('heure_debut', '<=', $debut)
                             ->where('heure_fin', '>=', $fin);
                      });
                })
                ->exists();
            
            if ($conflit) {
                return redirect()->back()
                    ->with('error', 'Le remplaçant n\'est pas disponible sur ce créneau.')
                    ->withInput();
            }
            
            Log::info('Remplaçant assigné', [
                'cours_id' => $cour->id,
                'remplacant_id' => $request->remplacant_id,
                'date' => $request->date_remplacement
            ]);
            
            DB::commit();
            
            return redirect()
                ->route('admin.cours.index')
                ->with('success', 'Remplaçant assigné avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur assignation remplaçant', [
                'cours_id' => $cour->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'assignation: ' . $e->getMessage());
        }
    }

    /**
     * Liste des cours à remplacer
     */
    public function coursARemplacer(Request $request): View
    {
        $date = $request->get('date', Carbon::now()->format('Y-m-d'));
        $jourSemaine = strtolower(Carbon::parse($date)->locale('fr')->dayName);
        
        $cours = Cour::with(['class', 'class.option', 'class.section', 'matiere', 'enseignant'])
            ->where('jour_semaine', $jourSemaine)
            ->where('statut', 'actif')
            ->whereDoesntHave('enseignant', function($q) use ($date) {
                $q->whereHas('absences', function($sub) use ($date) {
                    $sub->where('date_absence', $date)
                        ->where('justifiee', true);
                });
            })
            ->orderBy('heure_debut')
            ->get();
        
        return view('components.cours.a-remplacer', compact('cours', 'date'));
    }

    // ============================================
    // 8. MÉTHODES DE GÉNÉRATION PDF POUR L'HORAIRE
    // ============================================

    /**
     * Générer un PDF de l'horaire (calendrier)
     */
    public function genererPdfHoraire(Request $request)
    {
        try {
            $params = $this->extraireParametresCalendrier($request);
            
            $donneesHoraire = $this->recupererDonneesHorairePourPdf($params);
            
            return $this->genererPdfDepuisDonnees($donneesHoraire, $params, $request);
            
        } catch (\Exception $e) {
            Log::error('Erreur génération PDF horaire', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return $this->gererErreurPdf($e, $request);
        }
    }

    /**
     * Récupérer les données de l'horaire pour le PDF (avec statistiques supplémentaires)
     */
    private function recupererDonneesHorairePourPdf(array $params): array
    {
        $donneesBase = $this->recupererDonneesHoraire($params);
        
        $tousCours = $donneesBase['tousCours'];
        $dates = $donneesBase['dates'];
        
        $titre = "EMPLOI DU TEMPS HEBDOMADAIRE";
        $sousTitre = $this->construireSousTitre($params, $dates);
        
        // 👇 CONSTRUIRE LE FILTRE SPÉCIFIQUE
        $filtreSpecifique = $this->construireFiltreSpecifique($params);
        
        // 👇 RÉCUPÉRER LE NOM DE L'UTILISATEUR CONNECTÉ
        $user = Auth::user();
        $userName = $user ? ($user->name ?? $user->username ?? 'Administrateur') : 'Administrateur';
        
        // 👇 RÉCUPÉRER LE NOM DE L'ÉTABLISSEMENT (DYNAMIQUE)
        $etablissementNom = 'Établissement non défini';
        if ($donneesBase['etablissement']) {
            $etablissementNom = $donneesBase['etablissement']->nom;
        } elseif (session('etablissement_id')) {
            $etablissement = Etablissement::find(session('etablissement_id'));
            $etablissementNom = $etablissement->nom ?? 'Établissement non défini';
        }
        
        $stats = $this->calculerStatistiquesCours($tousCours);
        
        $filtresActifs = $this->determinerFiltresActifs($params);
        
        return array_merge($donneesBase, [
            'titre' => $titre,
            'sousTitre' => $sousTitre,
            'filtreSpecifique' => $filtreSpecifique,
            'filtresActifs' => $filtresActifs,
            'totalCours' => $tousCours->count(),
            'enseignantsListe' => $stats['enseignantsListe'],
            'sallesListe' => $stats['sallesListe'],
            'coursParEnseignant' => $stats['coursParEnseignant'],
            'coursParSalle' => $stats['coursParSalle'],
            'dateGeneration' => now()->format('d/m/Y H:i'),
            'userName' => $userName,
            'etablissementNom' => $etablissementNom,
        ]);
    }

    /**
     * Construire le libellé du filtre spécifique (enseignant ou classe)
     */
    private function construireFiltreSpecifique(array $params): ?string
    {
        // 👉 FILTRE PAR ENSEIGNANT
        if (!empty($params['enseignant_id'])) {
            $enseignant = Enseignant::find($params['enseignant_id']);
            if ($enseignant) {
                return "Filtre : Enseignant - " . $enseignant->nom_complet;
            }
        }
        
        // 👉 FILTRE PAR CLASSE
        if (!empty($params['classe_id'])) {
            $classe = Classe::with(['option', 'section'])->find($params['classe_id']);
            if ($classe) {
                $classeComplet = $classe->nom;
                if ($classe->option) {
                    $classeComplet .= ' - ' . $classe->option->nom_option;
                }
                if ($classe->section) {
                    $classeComplet .= ' (' . ($classe->section->nom_section ?? $classe->section->nom) . ')';
                }
                return "Filtre : Classe - " . $classeComplet;
            }
        }
        
        // 👉 FILTRE PAR SALLE
        if (!empty($params['salle'])) {
            return "Filtre : Salle - " . $params['salle'];
        }
        
        return null;
    }

    /**
     * Construire le sous-titre du PDF en fonction des filtres
     */
    private function construireSousTitre(array $params, array $dates): string
    {
        $sousTitre = "";
        
        if (!empty($params['classe_id'])) {
            $classe = Classe::with(['option', 'section'])->find($params['classe_id']);
            $classeComplet = $classe->nom ?? 'N/A';
            if ($classe && $classe->option) {
                $classeComplet .= ' - ' . $classe->option->nom_option;
            }
            if ($classe && $classe->section) {
                $classeComplet .= ' (' . $classe->section->nom_section . ')';
            }
            $sousTitre .= "Classe : " . $classeComplet . " - ";
        }
        
        if (!empty($params['enseignant_id'])) {
            $enseignant = Enseignant::find($params['enseignant_id']);
            $sousTitre .= "Enseignant : " . ($enseignant->nom_complet ?? 'N/A') . " - ";
        }
        
        if (!empty($params['salle'])) {
            $sousTitre .= "Salle : " . $params['salle'] . " - ";
        }
        
        $sousTitre .= "Semaine du " . $dates['lundi'] . " au " . $dates['vendredi'];
        
        return $sousTitre;
    }

    /**
     * Calculer les statistiques des cours pour le récapitulatif
     */
    private function calculerStatistiquesCours($tousCours): array
    {
        $enseignantsListe = $tousCours->pluck('enseignant.nom_complet')->unique()->filter();
        $sallesListe = $tousCours->pluck('class.salle')->unique()->filter();
        
        $coursParEnseignant = [];
        foreach ($enseignantsListe as $enseignant) {
            $coursParEnseignant[$enseignant] = $tousCours
                ->where('enseignant.nom_complet', $enseignant)
                ->count();
        }
        
        $coursParSalle = [];
        foreach ($sallesListe as $salleItem) {
            $coursParSalle[$salleItem] = $tousCours
                ->where('class.salle', $salleItem)
                ->count();
        }
        
        return [
            'enseignantsListe' => $enseignantsListe,
            'sallesListe' => $sallesListe,
            'coursParEnseignant' => $coursParEnseignant,
            'coursParSalle' => $coursParSalle,
        ];
    }

    /**
     * Déterminer les filtres actifs pour l'affichage
     */
    private function determinerFiltresActifs(array $params): array
    {
        $filtresActifs = [];
        
        if (!empty($params['classe_id'])) {
            $filtresActifs[] = 'Classe';
        }
        
        if (!empty($params['enseignant_id'])) {
            $filtresActifs[] = 'Enseignant';
        }
        
        if (!empty($params['salle'])) {
            $filtresActifs[] = 'Salle';
        }
        
        return $filtresActifs;
    }

    /**
     * Générer le PDF à partir des données
     */
    private function genererPdfDepuisDonnees(array $donnees, array $params, Request $request)
    {
        $data = [
            'cours' => $donnees['cours'],
            'heures' => $donnees['heures'],
            'joursSemaine' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'],
            'dates' => $donnees['dates'],
            'etablissement' => $donnees['etablissement'],
            'anneeScolaire' => $donnees['anneeScolaire'],
            'user' => $donnees['user'],
            'userName' => $donnees['userName'] ?? 'Administrateur',
            'etablissementNom' => $donnees['etablissementNom'] ?? 'Établissement non défini',
            'offset' => $params['offset'],
            'titre' => $donnees['titre'],
            'sousTitre' => $donnees['sousTitre'],
            'filtreSpecifique' => $donnees['filtreSpecifique'] ?? null,
            'filtresActifs' => $donnees['filtresActifs'],
            'totalCours' => $donnees['totalCours'],
            'enseignantsListe' => $donnees['enseignantsListe'],
            'sallesListe' => $donnees['sallesListe'],
            'coursParEnseignant' => $donnees['coursParEnseignant'],
            'coursParSalle' => $donnees['coursParSalle'],
            'dateGeneration' => $donnees['dateGeneration'],
        ];
        
        $pdf = Pdf::loadView('components/cours/pdf/calendrier-horaire-pdf', $data);
        
        $pdf->setPaper('A4', 'landscape');
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'chroot' => public_path(),
        ]);
        
        $nomFichier = $this->genererNomFichierPdf($params);
        
        if ($request->has('preview')) {
            return $pdf->stream($nomFichier);
        }
        
        return $pdf->download($nomFichier);
    }

    /**
     * Générer le nom du fichier PDF
     */
    private function genererNomFichierPdf(array $params): string
    {
        $nomFichier = 'emploi-du-temps-';
        
        if (!empty($params['classe_id'])) {
            $nomFichier .= 'classe-' . $params['classe_id'] . '-';
        }
        
        if (!empty($params['enseignant_id'])) {
            $nomFichier .= 'enseignant-' . $params['enseignant_id'] . '-';
        }
        
        if (!empty($params['salle'])) {
            $nomFichier .= 'salle-' . preg_replace('/[^a-zA-Z0-9]/', '-', $params['salle']) . '-';
        }
        
        $nomFichier .= date('Y-m-d') . '.pdf';
        
        return $nomFichier;
    }

    /**
     * Gérer les erreurs de génération PDF
     */
    private function gererErreurPdf(\Exception $e, Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération du PDF: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->back()
            ->with('error', 'Erreur lors de la génération du PDF: ' . $e->getMessage());
    }

    /**
     * Prévisualiser l'horaire avant impression (pour le modal)
     */
    public function previsualiserHoraire(Request $request): JsonResponse
    {
        try {
            $params = $this->extraireParametresCalendrier($request);
            
            $donneesHoraire = $this->recupererDonneesHoraire($params);
            
            $html = $this->genererVuePrevisualisation($donneesHoraire, $params);
            
            return response()->json([
                'success' => true,
                'html' => $html
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur prévisualisation horaire', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la prévisualisation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Extraire et valider les paramètres de la requête pour le calendrier
     */
    private function extraireParametresCalendrier(Request $request): array
    {
        return [
            'annee_scolaire_id' => $request->get('annee_scolaire_id', 
                AnneesScolaire::where('statut', 'en_cours')->first()?->id),
            'classe_id' => $request->get('classe_id'),
            'enseignant_id' => $request->get('enseignant_id'),
            'salle' => $request->get('salle'),
            'offset' => (int) $request->get('offset', 0)
        ];
    }

    /**
     * Récupérer les données de l'horaire en fonction des paramètres
     */
    private function recupererDonneesHoraire(array $params): array
    {
        $query = $this->construireRequeteCours($params);
        
        $cours = $query->orderBy('jour_semaine')
            ->orderBy('heure_debut')
            ->get()
            ->groupBy('jour_semaine');
        
        $dates = $this->calculerDatesSemaine($params['offset']);
        
        $tousCours = collect($cours)->flatten();
        $heures = $this->extraireHeuresUniques($tousCours);
        
        $etablissement = Etablissement::find(session('etablissement_id') ?? 1);
        $anneeScolaire = AnneesScolaire::find($params['annee_scolaire_id']);
        $user = Auth::id();
        
        return [
            'cours' => $cours,
            'tousCours' => $tousCours,
            'heures' => $heures,
            'dates' => $dates,
            'etablissement' => $etablissement,
            'anneeScolaire' => $anneeScolaire,
            'user' => $user,
            'params' => $params
        ];
    }

    /**
     * Construire la requête de base pour les cours
     */
    private function construireRequeteCours(array $params)
    {
        $query = Cour::with(['class', 'class.option', 'class.section', 'matiere', 'enseignant', 'anneesScolaire'])
            ->where('annee_scolaire_id', $params['annee_scolaire_id'])
            ->where('statut', 'actif');
        
        if (!empty($params['classe_id'])) {
            $query->where('classe_id', $params['classe_id']);
        }
        
        if (!empty($params['enseignant_id'])) {
            $query->where('enseignant_id', $params['enseignant_id']);
        }
        
        if (!empty($params['salle'])) {
            $query->whereHas('class', function($q) use ($params) {
                $q->where('salle', $params['salle']);
            });
        }
        
        return $query;
    }

    /**
     * Calculer les dates de la semaine en fonction de l'offset
     */
    private function calculerDatesSemaine(int $offset): array
    {
        $today = Carbon::now();
        $startOfWeek = $today->copy()->startOfWeek(Carbon::MONDAY)->addWeeks($offset);
        
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $dates = [];
        
        foreach ($joursSemaine as $index => $jour) {
            $dates[$jour] = $startOfWeek->copy()->addDays($index)->format('d/m/Y');
        }
        
        return $dates;
    }

    /**
     * Extraire les heures uniques et triées des cours
     */
    private function extraireHeuresUniques($tousCours): array
    {
        return $tousCours->map(function($c) {
            return Carbon::parse($c->heure_debut)->format('H:i');
        })->unique()->sort()->values()->toArray();
    }

    /**
     * Générer la vue HTML pour la prévisualisation
     */
    private function genererVuePrevisualisation(array $donnees, array $params): string
    {
        $classes = Classe::with(['option', 'section'])
            ->where('active', true)
            ->orderBy('nom')
            ->get();
        
        return view('components/cours/preview-horaire-content', [
            'cours' => $donnees['cours'],
            'heures' => $donnees['heures'],
            'joursSemaine' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'],
            'dates' => $donnees['dates'],
            'etablissement' => $donnees['etablissement'],
            'anneeScolaire' => $donnees['anneeScolaire'],
            'user' => $donnees['user'],
            'offset' => $params['offset'],
            'classeId' => $params['classe_id'],
            'enseignantId' => $params['enseignant_id'],
            'salle' => $params['salle'],
            'tousCours' => $donnees['tousCours'],
            'classes' => $classes,
            'enseignants' => Enseignant::where('statut', 'actif')->get(),
            'salles' => $donnees['tousCours']->pluck('class.salle')->unique()->filter()->values()
        ])->render();
    }
}