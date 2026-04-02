<?php

namespace App\Http\Controllers;

use App\Exports\ParentsExport;
use App\Models\AnneesScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Etablissement;
use App\Models\Inscription;
use App\Models\Parents;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ParentController extends Controller
{
    /**
     * Afficher la liste des parents avec leurs enfants actifs
     */
    public function index(Request $request): View
    {
        // Récupérer les filtres
        $filters = $this->getFilters($request);
        
        // Variables de tri
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        
        // ✅ PLUS DE FILTRE MANUEL - ScopeByEtablissement s'en charge
        $query = Parents::with([
            'inscription',
            'inscription.class',
            'inscription.annees_scolaire',
            'inscription.etablissement',
            'personne',
            'eleves' => function($q) {
                $q->with(['classe.section', 'inscription']);
            }
        ])
        ->whereHas('eleves', function($q) {
            $q->where('statut', 'actif');
        });
        
        // Filtres (seulement ceux qui ne sont pas gérés par le scope)
        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->whereHas('inscription', function($sub) use ($filters) {
                    $sub->where('nom_complet_parent', 'LIKE', "%{$filters['search']}%")
                         ->orWhere('telephone_parent', 'LIKE', "%{$filters['search']}%")
                         ->orWhere('email_parent', 'LIKE', "%{$filters['search']}%");
                })->orWhereHas('personne', function($sub) use ($filters) {
                    $sub->where('nom_complet', 'LIKE', "%{$filters['search']}%");
                });
            });
        }
        
        if (!empty($filters['annee_scolaire_id'])) {
            $query->whereHas('inscription', function($q) use ($filters) {
                $q->where('annee_scolaire_id', $filters['annee_scolaire_id']);
            });
        }
        
        if (!empty($filters['lien_legal'])) {
            $query->whereHas('inscription', function($q) use ($filters) {
                $q->where('lien_legal', $filters['lien_legal']);
            });
        }
        
        // Appliquer le tri
        if ($sortBy == 'nom_parent') {
            $query->orderBy(
                Inscription::select('nom_complet_parent')
                    ->whereColumn('inscriptions.id', 'parents.inscription_id')
                    ->limit(1),
                $sortDir
            );
        } else {
            $query->orderBy($sortBy, $sortDir);
        }
        
        // Pagination
        $parents = $query->paginate(15)->withQueryString();
        
        // Filtrer pour ne garder que les enfants actifs
        $parents->getCollection()->transform(function($parent) {
            $parent->eleves_actifs = $parent->eleves->filter(function($eleve) {
                return $eleve->statut === 'actif';
            })->values();
            
            $parent->enfants_actifs_count = $parent->eleves_actifs->count();
            
            $parent->eleves_archives = $parent->eleves->filter(function($eleve) {
                return $eleve->statut === 'archive';
            })->values();
            
            return $parent;
        });
        
        // Statistiques - PLUS DE FILTRE MANUEL
        $stats = $this->getStats($filters);
        
        // Données pour les filtres (sans restriction d'établissement)
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $anneesScolaires = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $lienLegalOptions = [
            'pere' => 'Père',
            'mere' => 'Mère',
            'tuteur' => 'Tuteur'
        ];
        
        return view('components.parents.index', compact(
            'parents',
            'stats',
            'filters',
            'etablissements',
            'anneesScolaires',
            'lienLegalOptions',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Afficher les parents ayant des enfants archivés
     */
    public function archives(Request $request): View
    {
        $filters = $this->getFilters($request);
        
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        
        // ✅ PLUS DE FILTRE MANUEL
        $query = Parents::with([
            'inscription',
            'inscription.class',
            'inscription.annees_scolaire',
            'inscription.etablissement',
            'personne',
            'eleves' => function($q) {
                $q->with(['classe.section', 'inscription'])
                  ->where('statut', 'archive');
            }
        ])
        ->whereHas('eleves', function($q) {
            $q->where('statut', 'archive');
        });
        
        // Filtres
        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->whereHas('inscription', function($sub) use ($filters) {
                    $sub->where('nom_complet_parent', 'LIKE', "%{$filters['search']}%")
                         ->orWhere('telephone_parent', 'LIKE', "%{$filters['search']}%")
                         ->orWhere('email_parent', 'LIKE', "%{$filters['search']}%");
                })->orWhereHas('personne', function($sub) use ($filters) {
                    $sub->where('nom_complet', 'LIKE', "%{$filters['search']}%");
                });
            });
        }
        
        // Tri
        if ($sortBy == 'nom_parent') {
            $query->orderBy(
                Inscription::select('nom_complet_parent')
                    ->whereColumn('inscriptions.id', 'parents.inscription_id')
                    ->limit(1),
                $sortDir
            );
        } else {
            $query->orderBy($sortBy, $sortDir);
        }
        
        $parents = $query->paginate(15)->withQueryString();
        
        // Statistiques - PLUS DE FILTRE MANUEL
        $stats = [
            'total_archives' => Eleve::where('statut', 'archive')->count(),
            'total_parents' => $parents->total(),
            'archives_annee_courante' => Eleve::where('statut', 'archive')
                ->whereYear('updated_at', date('Y'))
                ->count(),
            'archives_mois' => Eleve::where('statut', 'archive')
                ->whereMonth('updated_at', date('m'))
                ->whereYear('updated_at', date('Y'))
                ->count(),
            'par_classe' => Eleve::where('statut', 'archive')
                ->whereNotNull('classe_actuelle_id')
                ->distinct('classe_actuelle_id')
                ->count('classe_actuelle_id'),
            'moyenne_par_classe' => Eleve::where('statut', 'archive')->count() > 0 
                ? round(Eleve::where('statut', 'archive')->count() / 
                       max(1, Eleve::where('statut', 'archive')
                           ->whereNotNull('classe_actuelle_id')
                           ->distinct('classe_actuelle_id')
                           ->count('classe_actuelle_id')), 1)
                : 0,
        ];
        
        // Données pour les filtres
        $etablissements = Etablissement::where('active', true)->orderBy('nom')->get();
        $classes = Classe::where('active', true)->orderBy('nom')->get();
        $anneesScolaires = AnneesScolaire::orderBy('date_debut', 'desc')->get();
        $lienLegalOptions = [
            'pere' => 'Père',
            'mere' => 'Mère',
            'tuteur' => 'Tuteur'
        ];
        
        return view('components/parents/Archive/Eleves-Archive', compact(
            'parents',
            'stats',
            'filters',
            'etablissements',
            'classes',
            'anneesScolaires',
            'lienLegalOptions',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Autocomplétion pour la recherche de parents
     */
    public function autocomplete(Request $request): JsonResponse
    {
        $term = $request->get('q', '');
        
        if (strlen($term) < 2) {
            return response()->json([]);
        }
        
        // ✅ PLUS DE FILTRE MANUEL
        $query = Parents::with([
                'inscription',
                'personne',
                'eleves' => function($q) {
                    $q->with(['classe.section', 'inscription'])->limit(3);
                }
            ])
            ->whereHas('eleves', function($q) {
                $q->where('statut', 'actif');
            })
            ->where(function($q) use ($term) {
                $q->whereHas('inscription', function($sub) use ($term) {
                    $sub->where('nom_complet_parent', 'LIKE', "%{$term}%")
                         ->orWhere('telephone_parent', 'LIKE', "%{$term}%")
                         ->orWhere('email_parent', 'LIKE', "%{$term}%");
                })->orWhereHas('personne', function($sub) use ($term) {
                    $sub->where('nom_complet', 'LIKE', "%{$term}%");
                });
            });
        
        // ✅ FILTRE ÉTABLISSEMENT UNIQUEMENT SI FOURNI (optionnel)
        if ($request->has('etablissement_id') && !empty($request->etablissement_id)) {
            $query->whereHas('inscription', function($q) use ($request) {
                $q->where('etablissement_id', $request->etablissement_id);
            });
        }
        
        if ($request->has('annee_scolaire_id') && !empty($request->annee_scolaire_id)) {
            $query->whereHas('inscription', function($q) use ($request) {
                $q->where('annee_scolaire_id', $request->annee_scolaire_id);
            });
        }
        
        $parents = $query->limit(10)
            ->get()
            ->map(function ($parent) {
                $inscription = $parent->inscription;
                $enfantsCount = $parent->eleves->where('statut', 'actif')->count();
                
                $classes = $parent->eleves->where('statut', 'actif')->map(function($eleve) {
                    $classeNom = $eleve->classe->nom ?? '';
                    $sectionNom = $eleve->classe->section->nom_section ?? '';
                    return ($classeNom && $sectionNom) ? $classeNom . ' ' . $sectionNom : $classeNom;
                })->filter()->implode(', ');
                
                $photoUrl = null;
                if ($parent->personne && $parent->personne->photo_url) {
                    $photoUrl = Storage::url($parent->personne->photo_url);
                }
                
                return [
                    'id' => $parent->id,
                    'nom' => $inscription->nom_complet_parent ?? $parent->personne->nom_complet ?? 'N/A',
                    'telephone' => $inscription->telephone_parent ?? 'N/A',
                    'email' => $inscription->email_parent ?? 'N/A',
                    'lien_legal' => $inscription->lien_legal ?? 'N/A',
                    'lien_legal_libelle' => $this->getLienLegalLibelle($inscription->lien_legal ?? ''),
                    'profession' => $inscription->profession_parent ?? 'N/A',
                    'enfants_count' => $enfantsCount,
                    'enfants' => $parent->eleves->where('statut', 'actif')->map(function($eleve) {
                        $classeNom = $eleve->classe->nom ?? '';
                        $sectionNom = $eleve->classe->section->nom_section ?? '';
                        return [
                            'id' => $eleve->id,
                            'nom' => $eleve->inscription->nom_complet_eleve ?? $eleve->nom_complet ?? 'N/A',
                            'matricule' => $eleve->matricule ?? 'N/A',
                            'classe' => ($classeNom && $sectionNom) ? $classeNom . ' ' . $sectionNom : $classeNom
                        ];
                    }),
                    'classes' => $classes,
                    'photo_url' => $photoUrl,
                    'initiale' => strtoupper(substr($inscription->nom_complet_parent ?? 'P', 0, 1)),
                    'avatar_color' => $this->getAvatarColor($inscription->lien_legal ?? ''),
                    'etablissement' => $inscription->etablissement->nom ?? 'N/A',
                    'annee_scolaire' => $inscription->annees_scolaire->annee ?? 'N/A',
                    'url_detail' => route('admin.parents.show', $parent->id),
                ];
            });
        
        return response()->json($parents);
    }

    /**
     * Afficher les détails d'un parent avec tous ses enfants
     */
    public function show($id): View
    {
        // ✅ PLUS DE FILTRE MANUEL
        $parent = Parents::with([
                'inscription',
                'inscription.class',
                'inscription.annees_scolaire',
                'inscription.etablissement',
                'personne',
                'eleves' => function($q) {
                    $q->with([
                        'classe.section',
                        'inscription',
                        'paiements' => function($sub) {
                            $sub->with('devise')->orderBy('date_paiement', 'desc')->limit(5);
                        }
                    ]);
                }
            ])
            ->findOrFail($id);
        
        $inscription = $parent->inscription;
        
        $statsPaiements = [
            'total_paye' => 0,
            'total_paiements' => 0,
            'par_devise' => []
        ];
        
        foreach ($parent->eleves as $eleve) {
            foreach ($eleve->paiements as $paiement) {
                $statsPaiements['total_paye'] += $paiement->montant_paye;
                $statsPaiements['total_paiements']++;
                
                $devise = $paiement->devise->code ?? 'CDF';
                if (!isset($statsPaiements['par_devise'][$devise])) {
                    $statsPaiements['par_devise'][$devise] = 0;
                }
                $statsPaiements['par_devise'][$devise] += $paiement->montant_paye;
            }
        }
        
        return view('components.parents.show', compact('parent', 'inscription', 'statsPaiements'));
    }

    /**
     * API pour récupérer les enfants ACTIFS d'un parent
     */
    public function getEnfants($id): JsonResponse
    {
        // ✅ PLUS DE FILTRE MANUEL
        $parent = Parents::with([
                'eleves' => function($q) {
                    $q->with(['classe.section', 'inscription'])
                      ->where('statut', 'actif');
                }
            ])
            ->findOrFail($id);
        
        $enfants = $parent->eleves->map(function($eleve) {
            $classeNom = $eleve->classe->nom ?? '';
            $sectionNom = $eleve->classe->section->nom_section ?? '';
            
            return [
                'id' => $eleve->id,
                'nom' => $eleve->inscription->nom_complet_eleve ?? $eleve->nom_complet ?? 'N/A',
                'matricule' => $eleve->matricule ?? 'N/A',
                'classe' => ($classeNom && $sectionNom) ? $classeNom . ' ' . $sectionNom : $classeNom,
                'genre' => $eleve->inscription->sexe_eleve ?? 'M',
                'statut' => $eleve->statut,
                'photo_url' => $this->getPhotoUrl($eleve),
                'initiale' => strtoupper(substr($eleve->inscription->nom_complet_eleve ?? 'E', 0, 1))
            ];
        });
        
        return response()->json($enfants);
    }

    /**
     * API pour récupérer les enfants ARCHIVÉS d'un parent
     */
    public function getEnfantsArchives($id): JsonResponse
    {
        // ✅ PLUS DE FILTRE MANUEL
        $parent = Parents::with([
                'eleves' => function($q) {
                    $q->with(['classe.section', 'inscription'])
                      ->where('statut', 'archive');
                }
            ])
            ->findOrFail($id);
        
        $enfants = $parent->eleves->map(function($eleve) {
            $classeNom = $eleve->classe->nom ?? '';
            $sectionNom = $eleve->classe->section->nom_section ?? '';
            
            return [
                'id' => $eleve->id,
                'nom' => $eleve->inscription->nom_complet_eleve ?? $eleve->nom_complet ?? 'N/A',
                'matricule' => $eleve->matricule ?? 'N/A',
                'classe' => ($classeNom && $sectionNom) ? $classeNom . ' ' . $sectionNom : $classeNom,
                'genre' => $eleve->inscription->sexe_eleve ?? 'M',
                'statut' => $eleve->statut,
                'date_archivage' => $eleve->updated_at->format('d/m/Y'),
                'motif' => 'Exclusion scolaire',
                'photo_url' => $this->getPhotoUrl($eleve),
                'initiale' => strtoupper(substr($eleve->inscription->nom_complet_eleve ?? 'E', 0, 1))
            ];
        });
        
        return response()->json($enfants);
    }

    /**
     * Récupérer les statistiques globales
     */
    private function getStats(array $filters): array
    {
        // ✅ PLUS DE FILTRE MANUEL
        $query = Parents::whereHas('eleves', function($q) {
            $q->where('statut', 'actif');
        });
        
        if (!empty($filters['annee_scolaire_id'])) {
            $query->whereHas('inscription', function($q) use ($filters) {
                $q->where('annee_scolaire_id', $filters['annee_scolaire_id']);
            });
        }
        
        $totalParents = $query->count();
        
        // Statistiques par lien légal - ✅ PLUS DE FILTRE MANUEL
        $statsParLien = Inscription::select('lien_legal', DB::raw('count(*) as total'))
            ->whereIn('id', function($q) {
                $q->select('inscription_id')->from('parents')
                  ->whereIn('parents.id', function($sub) {
                      $sub->select('parent_id')->from('parent_eleve')
                          ->whereIn('eleve_id', function($s) {
                              $s->select('id')->from('eleves')->where('statut', 'actif');
                          });
                  });
            })
            ->when(!empty($filters['annee_scolaire_id']), function($q) use ($filters) {
                $q->where('annee_scolaire_id', $filters['annee_scolaire_id']);
            })
            ->groupBy('lien_legal')
            ->get()
            ->pluck('total', 'lien_legal')
            ->toArray();
        
        // Nombre total d'enfants ACTIFS - ✅ PLUS DE FILTRE MANUEL
        $totalEnfants = Eleve::where('statut', 'actif')
            ->whereHas('parents', function($q) use ($filters) {
                $q->when(!empty($filters['annee_scolaire_id']), function($sub) use ($filters) {
                    $sub->whereHas('inscription', fn($s) => $s->where('annee_scolaire_id', $filters['annee_scolaire_id']));
                });
            })
            ->count();
        
        return [
            'total_parents' => $totalParents,
            'total_enfants' => $totalEnfants,
            'par_lien' => [
                'pere' => $statsParLien['pere'] ?? 0,
                'mere' => $statsParLien['mere'] ?? 0,
                'tuteur' => $statsParLien['tuteur'] ?? 0,
            ]
        ];
    }

    /**
     * Récupérer les filtres de la requête
     */
    private function getFilters(Request $request): array
    {
        return [
            'search' => $request->get('search'),
            'etablissement_id' => $request->get('etablissement_id'),
            'annee_scolaire_id' => $request->get('annee_scolaire_id'),
            'lien_legal' => $request->get('lien_legal'),
        ];
    }

    /**
     * Obtenir le libellé du lien légal
     */
    private function getLienLegalLibelle(string $lien): string
    {
        return match($lien) {
            'pere' => 'Père',
            'mere' => 'Mère',
            'tuteur' => 'Tuteur',
            default => 'Inconnu',
        };
    }

    /**
     * Obtenir la couleur de l'avatar selon le lien légal
     */
    private function getAvatarColor(string $lien): string
    {
        return match($lien) {
            'pere' => 'primary',
            'mere' => 'danger',
            'tuteur' => 'success',
            default => 'info',
        };
    }

    /**
     * Obtenir l'URL de la photo de l'élève
     */
    private function getPhotoUrl($eleve): ?string
    {
        if ($eleve->inscription && $eleve->inscription->photo_path_eleve) {
            return Storage::url($eleve->inscription->photo_path_eleve);
        }
        return null;
    }

    /**
     * Exporter les parents en CSV/Excel
     */
    public function export(Request $request)
    {
        $ids = $request->input('ids');
        $anneeScolaireId = $request->input('annee_scolaire_id');
        
        // ✅ PLUS DE FILTRE MANUEL
        $query = Parents::with([
            'inscription',
            'inscription.class',
            'inscription.annees_scolaire',
            'inscription.etablissement',
            'personne',
            'eleves' => function($q) {
                $q->where('statut', 'actif');
            }
        ])
        ->whereHas('eleves', function($q) {
            $q->where('statut', 'actif');
        });
        
        if (!empty($ids)) {
            $idArray = explode(',', $ids);
            $query->whereIn('id', $idArray);
        }
        
        if (!empty($anneeScolaireId)) {
            $query->whereHas('inscription', function($q) use ($anneeScolaireId) {
                $q->where('annee_scolaire_id', $anneeScolaireId);
            });
        }
        
        $parents = $query->get();
        
        $filename = 'parents_' . date('Y-m-d_His') . '.csv';
        
        return Excel::download(new ParentsExport($parents), $filename);
    }

    /**
     * Autocomplétion pour la recherche de parents ayant des enfants archivés
     */
    public function autocompleteArchives(Request $request): JsonResponse
    {
        $term = $request->get('q', '');
        
        if (strlen($term) < 2) {
            return response()->json([]);
        }
        
        // ✅ PLUS DE FILTRE MANUEL
        $query = Parents::with([
                'inscription',
                'personne',
                'eleves' => function($q) {
                    $q->with(['classe.section', 'inscription'])
                      ->where('statut', 'archive');
                }
            ])
            ->whereHas('eleves', function($q) {
                $q->where('statut', 'archive');
            })
            ->where(function($q) use ($term) {
                $q->whereHas('inscription', function($sub) use ($term) {
                    $sub->where('nom_complet_parent', 'LIKE', "%{$term}%")
                         ->orWhere('telephone_parent', 'LIKE', "%{$term}%")
                         ->orWhere('email_parent', 'LIKE', "%{$term}%");
                })->orWhereHas('personne', function($sub) use ($term) {
                    $sub->where('nom_complet', 'LIKE', "%{$term}%");
                });
            });
        
        // ✅ FILTRE ÉTABLISSEMENT UNIQUEMENT SI FOURNI (optionnel)
        if ($request->has('etablissement_id') && !empty($request->etablissement_id)) {
            $query->whereHas('inscription', function($q) use ($request) {
                $q->where('etablissement_id', $request->etablissement_id);
            });
        }
        
        $parents = $query->distinct()
            ->limit(10)
            ->get()
            ->map(function ($parent) {
                $inscription = $parent->inscription;
                $enfantsArchivesCount = $parent->eleves->where('statut', 'archive')->count();
                
                $photoUrl = null;
                if ($parent->personne && $parent->personne->photo_url) {
                    $photoUrl = Storage::url($parent->personne->photo_url);
                }
                
                return [
                    'id' => $parent->id,
                    'nom' => $inscription->nom_complet_parent ?? $parent->personne->nom_complet ?? 'N/A',
                    'telephone' => $inscription->telephone_parent ?? 'N/A',
                    'email' => $inscription->email_parent ?? 'N/A',
                    'lien_legal' => $inscription->lien_legal ?? 'N/A',
                    'lien_legal_libelle' => $this->getLienLegalLibelle($inscription->lien_legal ?? ''),
                    'enfants_count' => $enfantsArchivesCount,
                    'photo_url' => $photoUrl,
                    'initiale' => strtoupper(substr($inscription->nom_complet_parent ?? 'P', 0, 1)),
                    'avatar_color' => $this->getAvatarColor($inscription->lien_legal ?? ''),
                    'etablissement' => $inscription->etablissement->nom ?? 'N/A',
                    'url_detail' => route('admin.parents.archives') . '?search=' . urlencode($inscription->nom_complet_parent ?? ''),
                ];
            })
            ->unique('id')
            ->values();
        
        return response()->json($parents);
    }
}