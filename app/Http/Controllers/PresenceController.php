<?php
// app/Http/Controllers/PresenceController.php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Presence;
use App\Models\NotificationSms;
use App\Models\Eleve;
use App\Models\Utilisateur;
use App\Services\PresenceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PresenceController extends Controller
{
    protected PresenceService $presenceService;

    public function __construct(PresenceService $presenceService)
    {
        $this->presenceService = $presenceService;
    }

    /**
     * Récupérer l'établissement de l'utilisateur connecté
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
 * Obtenir le nom complet de la classe (classe + section + option)
 */
private function getClasseNomComplet($classe): string
{
    if (!$classe) {
        return 'N/A';
    }
    
    $nomComplet = $classe->nom;
    
    // Ajouter la lettre de section (A, B, C, etc.)
    if ($classe->section_lettre) {
        $nomComplet .= ' ' . $classe->section_lettre;
    }
    
    // Ajouter le nom de la section si elle existe
    if ($classe->section && $classe->section->nom_section) {
        $nomComplet .= ' ' . $classe->section->nom_section;
    }
    
    // Ajouter l'option si elle existe
    if ($classe->option && $classe->option->nom_option) {
        $nomComplet .= ' (' . $classe->option->nom_option . ')';
    }
    
    // Ajouter la salle si elle existe
    if ($classe->salle) {
        $nomComplet .= ' - Salle ' . $classe->salle;
    }
    
    return $nomComplet;
}

    /**
     * Appliquer les filtres à la requête
     */
    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('date_debut')) {
            $query->whereDate('date_presence', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_presence', '<=', $request->date_fin);
        }

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('periode_journee')) {
            $query->where('periode_journee', $request->periode_journee);
        }

        if ($request->filled('type_motif')) {
            $query->where('type_motif', $request->type_motif);
        }

        if ($request->filled('statut_justification')) {
            $query->where('statut_justification', $request->statut_justification);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('eleve.personne', function($sub) use ($search) {
                    $sub->where('nom_complet', 'like', "%{$search}%");
                })->orWhereHas('eleve', function($sub) use ($search) {
                    $sub->where('matricule', 'like', "%{$search}%");
                });
            });
        }
    }

    /**
     * Récupérer les classes de l'établissement
     */
    private function getClasses($etablissementId): \Illuminate\Database\Eloquent\Collection
    {
        $query = Classe::where('active', true);
        
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        return $query->orderBy('nom')->get()->map(function($classe) {
            $classe->nom_complet = $this->getClasseNomComplet($classe);
            return $classe;
        });
    }

    /**
     * Récupérer les élèves de l'établissement
     */
    private function getEleves($etablissementId): \Illuminate\Database\Eloquent\Collection
    {
        $query = Eleve::with('personne')->where('statut', 'actif');
        
        if ($etablissementId !== null) {
            $query->whereHas('inscription', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        
        return $query->orderBy('created_at', 'desc')->limit(100)->get();
    }

    /**
     * Statistiques globales
     */
    private function getGlobalStats($etablissementId): array
    {
        $query = Presence::query();
        
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $total = (clone $query)->count();
        $presents = (clone $query)->where('statut', 'present')->count();
        $absents = (clone $query)->where('est_absence', true)->count();
        $absentsNonJustifies = (clone $query)->where('statut', 'absent')->count();
        $absentsJustifies = (clone $query)->where('statut', 'justifie')->count();
        $retards = (clone $query)->where('statut', 'retard')->count();
        
        $tauxPresence = $total > 0 ? round(($presents / $total) * 100, 2) : 0;
        $tauxAbsentisme = $total > 0 ? round(($absents / $total) * 100, 2) : 0;
        $tauxRetard = $total > 0 ? round(($retards / $total) * 100, 2) : 0;
        $tauxJustification = $absents > 0 ? round(($absentsJustifies / $absents) * 100, 2) : 0;
        
        return [
            'total' => $total,
            'presents' => $presents,
            'absents' => $absents,
            'absents_non_justifies' => $absentsNonJustifies,
            'absents_justifies' => $absentsJustifies,
            'retards' => $retards,
            'taux_presence' => $tauxPresence,
            'taux_absentisme' => $tauxAbsentisme,
            'taux_retard' => $tauxRetard,
            'taux_justification' => $tauxJustification,
        ];
    }

    /**
     * Statistiques par classe
     */
    private function getStatsParClasse($etablissementId, Request $request): array
    {
        $classes = $this->getClasses($etablissementId);
        $stats = [];
        
        foreach ($classes as $classe) {
            $query = Presence::where('classe_id', $classe->id);
            
            if ($request->filled('date_debut')) {
                $query->whereDate('date_presence', '>=', $request->date_debut);
            }
            if ($request->filled('date_fin')) {
                $query->whereDate('date_presence', '<=', $request->date_fin);
            }
            
            $total = (clone $query)->count();
            $presents = (clone $query)->where('statut', 'present')->count();
            $absents = (clone $query)->where('est_absence', true)->count();
            $retards = (clone $query)->where('statut', 'retard')->count();
            
            $stats[] = [
                'classe_id' => $classe->id,
                'classe_nom' => $classe->nom_complet,
                'total_eleves' => Eleve::where('classe_actuelle_id', $classe->id)
                    ->where('statut', 'actif')->count(),
                'total_presences' => $total,
                'presents' => $presents,
                'absents' => $absents,
                'retards' => $retards,
                'taux_presence' => $total > 0 ? round(($presents / $total) * 100, 2) : 0,
            ];
        }
        
        // Trier par taux de présence décroissant
        usort($stats, function($a, $b) {
            return $b['taux_presence'] <=> $a['taux_presence'];
        });
        
        return $stats;
    }

    /**
     * Évolution mensuelle
     */
    private function getEvolutionMensuelle($etablissementId): array
    {
        $evolution = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $mois = $date->month;
            $annee = $date->year;
            
            $query = Presence::whereMonth('date_presence', $mois)
                ->whereYear('date_presence', $annee);
            
            if ($etablissementId !== null) {
                $query->where('etablissement_id', $etablissementId);
            }
            
            $evolution[] = [
                'mois' => $date->format('M'),
                'mois_num' => $mois,
                'annee' => $annee,
                'absences' => (clone $query)->where('est_absence', true)->count(),
                'retards' => (clone $query)->where('statut', 'retard')->count(),
                'justifiees' => (clone $query)->where('statut', 'justifie')->count(),
            ];
        }
        
        return $evolution;
    }

    /**
     * Alertes pour l'administration
     */
    private function getAlertes($etablissementId): array
    {
        $queryJustificatifs = Presence::where('statut_justification', 'en_attente');
        if ($etablissementId !== null) {
            $queryJustificatifs->where('etablissement_id', $etablissementId);
        }
        
        // Élèves avec plus de 5 absences non justifiées ce mois
        $elevesAbsents = Eleve::whereHas('presences', function($q) use ($etablissementId) {
            $q->where('statut', 'absent')
              ->whereMonth('date_presence', now()->month)
              ->whereYear('date_presence', now()->year);
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
        })->withCount(['presences as absences_count' => function($q) {
            $q->where('statut', 'absent')
              ->whereMonth('date_presence', now()->month)
              ->whereYear('date_presence', now()->year);
        }])->having('absences_count', '>', 5)->get();
        
        // Classes sans appel aujourd'hui
        $classesSansAppel = Classe::whereDoesntHave('presences', function($q) {
            $q->whereDate('date_presence', today());
        })->where('active', true);
        
        if ($etablissementId !== null) {
            $classesSansAppel->where('etablissement_id', $etablissementId);
        }
        
        return [
            'justificatifs_en_attente' => [
                'count' => (clone $queryJustificatifs)->count(),
                'urgence' => 'high',
                'message' => 'justificatifs en attente de validation',
                'action' => 'Voir tous les justificatifs',
                'route' => route('admin.presences.index', ['statut_justification' => 'en_attente']),
            ],
            'eleves_absents_recurrents' => [
                'count' => $elevesAbsents->count(),
                'urgence' => 'medium',
                'message' => 'élèves avec plus de 5 absences non justifiées ce mois',
                'action' => 'Voir la liste',
                'route' => '#',
                'data' => $elevesAbsents,
            ],
            'appels_manquants' => [
                'count' => (clone $classesSansAppel)->count(),
                'urgence' => 'low',
                'message' => 'classes n\'ont pas fait l\'appel aujourd\'hui',
                'action' => 'Notifier les enseignants',
                'route' => '#',
            ],
        ];
    }

    // ============================================
    // 1. ESPACE ADMINISTRATION
    // ============================================

    /**
     * Afficher la vue administration des présences
     * Accès: ADMIN, DIRECTION, SECRETAIRE, CENSEUR
     */
    public function index(Request $request): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Presence::with(['eleve.personne', 'eleve.classeActuelle', 'classe'])
            ->orderBy('date_presence', 'desc');
        
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $this->applyFilters($query, $request);
        
        $presences = $query->paginate(20)->withQueryString();
        
        $stats = $this->getGlobalStats($etablissementId);
        $statsParClasse = $this->getStatsParClasse($etablissementId, $request);
        $evolutionMensuelle = $this->getEvolutionMensuelle($etablissementId);
        $alertes = $this->getAlertes($etablissementId);
        $classes = $this->getClasses($etablissementId);
        $eleves = $this->getEleves($etablissementId);
        
        return view('components/presences-eleves/admin-presences/index', compact(
            'presences', 'stats', 'statsParClasse', 'evolutionMensuelle',
            'alertes', 'classes', 'eleves'
        ));
    }

    // ============================================
    // 2. ESPACE ENSEIGNANT
    // ============================================

    /**
     * Afficher la vue enseignant des présences
     * Accès: ENSEIGNANT
     */
    public function enseignantIndex(Request $request): View
    {
        $user = Auth::user();
        $enseignant = $user->enseignant;
        
        if (!$enseignant) {
            abort(403, 'Accès non autorisé');
        }
        
        // Récupérer les classes de l'enseignant
        $classesIds = \App\Models\Cour::where('enseignant_id', $enseignant->id)
            ->pluck('classe_id')
            ->unique();
        
        $query = Presence::with(['eleve.personne', 'eleve.classeActuelle', 'classe'])
            ->whereIn('classe_id', $classesIds)
            ->orderBy('date_presence', 'desc');
        
        $this->applyFilters($query, $request);
        
        $presences = $query->paginate(20)->withQueryString();
        
        // Statistiques pour l'enseignant
        $stats = [
            'total' => (clone $query)->count(),
            'presents' => (clone $query)->where('statut', 'present')->count(),
            'absents' => (clone $query)->where('est_absence', true)->count(),
            'retards' => (clone $query)->where('statut', 'retard')->count(),
            'aujourd_hui' => (clone $query)->whereDate('date_presence', today())->count(),
        ];
        
        // Classes de l'enseignant pour les filtres
        $classes = Classe::whereIn('id', $classesIds)
            ->get()
            ->map(function($classe) {
                $classe->nom_complet = $this->getClasseNomComplet($classe);
                return $classe;
            });
        
        return view('enseignant.presences.index', compact('presences', 'stats', 'classes'));
    }

    // ============================================
    // 3. ESPACE PARENT
    // ============================================

    /**
     * Afficher la vue parent des présences
     * Accès: PARENT
     */
    public function parentIndex(Request $request): View
    {
        $user = Auth::user();
        $parent = $user->parent;
        
        if (!$parent) {
            abort(403, 'Accès non autorisé');
        }
        
        $eleveIds = $parent->eleves->pluck('id');
        
        $query = Presence::with(['eleve.personne', 'eleve.classeActuelle'])
            ->whereIn('eleve_id', $eleveIds)
            ->orderBy('date_presence', 'desc');
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('date_debut')) {
            $query->whereDate('date_presence', '>=', $request->date_debut);
        }
        
        if ($request->filled('date_fin')) {
            $query->whereDate('date_presence', '<=', $request->date_fin);
        }
        
        $presences = $query->paginate(15)->withQueryString();
        
        // Statistiques par enfant
        $statsParEnfant = [];
        foreach ($parent->eleves as $eleve) {
            $statsParEnfant[] = [
                'eleve_id' => $eleve->id,
                'eleve_nom' => $eleve->personne->nom_complet,
                'total' => $eleve->presences()->count(),
                'absences' => $eleve->presences()->where('est_absence', true)->count(),
                'absences_non_justifiees' => $eleve->presences()->where('statut', 'absent')->count(),
                'absences_justifiees' => $eleve->presences()->where('statut', 'justifie')->count(),
                'retards' => $eleve->presences()->where('statut', 'retard')->count(),
                'taux_assiduite' => $this->presenceService->calculerAssiduiteBulletin($eleve->id, 0)['taux'],
            ];
        }
        
        return view('parent.presences.index', compact('presences', 'statsParEnfant'));
    }

    // ============================================
    // 4. ESPACE ÉLÈVE
    // ============================================

    /**
     * Afficher la vue élève des présences
     * Accès: ÉLÈVE
     */
    public function eleveIndex(Request $request): View
    {
        $user = Auth::user();
        $eleve = $user->eleve;
        
        if (!$eleve) {
            abort(403, 'Accès non autorisé');
        }
        
        $query = Presence::with(['eleve.personne', 'eleve.classeActuelle'])
            ->where('eleve_id', $eleve->id)
            ->orderBy('date_presence', 'desc');
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('date_debut')) {
            $query->whereDate('date_presence', '>=', $request->date_debut);
        }
        
        if ($request->filled('date_fin')) {
            $query->whereDate('date_presence', '<=', $request->date_fin);
        }
        
        $presences = $query->paginate(15)->withQueryString();
        
        // Statistiques personnelles
        $statsPersonnelles = [
            'total' => $eleve->presences()->count(),
            'presents' => $eleve->presences()->where('statut', 'present')->count(),
            'absences' => $eleve->presences()->where('est_absence', true)->count(),
            'absences_non_justifiees' => $eleve->presences()->where('statut', 'absent')->count(),
            'absences_justifiees' => $eleve->presences()->where('statut', 'justifie')->count(),
            'retards' => $eleve->presences()->where('statut', 'retard')->count(),
            'taux_assiduite' => $this->presenceService->calculerAssiduiteBulletin($eleve->id, 0)['taux'],
            'appreciation' => $this->presenceService->getAppreciationAssiduite(
                $this->presenceService->calculerAssiduiteBulletin($eleve->id, 0)['taux']
            ),
        ];
        
        return view('Home/Home-page/eleve/eleve-absences', compact('presences', 'statsPersonnelles'));
    }

    // ============================================
    // 5. AUTRES MÉTHODES (API, FORMULAIRES, ETC.)
    // ============================================

    /**
     * Formulaire d'appel pour enseignant
     */
    public function appelForm(Request $request): View
    {
        $user = Auth::user();
        $date = $request->get('date', now()->format('Y-m-d'));
        
        if ($user->enseignant) {
            $classesIds = \App\Models\Cour::where('enseignant_id', $user->enseignant->id)
                ->pluck('classe_id')
                ->unique();
            $classes = Classe::whereIn('id', $classesIds)
                ->get()
                ->map(function($classe) {
                    $classe->nom_complet = $this->getClasseNomComplet($classe);
                    return $classe;
                });
        } else {
            $etablissementId = $this->getEtablissementId();
            $classes = $this->getClasses($etablissementId);
        }
        
        return view('enseignant.presences.appel', compact('classes', 'date'));
    }

/**
 * Récupérer les élèves d'une classe pour l'appel
 */
public function getElevesClasse(Request $request): JsonResponse
{
    try {
        $classeId = $request->classe_id ?? $request->route('classeId');
        $date = $request->date ?? now()->format('Y-m-d');
        $periode = $request->periode ?? 'matin';

        // Vérifier que la classe existe
        $classe = Classe::with(['section', 'option'])->find($classeId);
        
        if (!$classe) {
            return response()->json([
                'success' => false,
                'message' => 'Classe non trouvée'
            ], 404);
        }
        
        // ✅ CORRECTION : Faire la jointure avec la table personnes pour trier
        $eleves = Eleve::where('classe_actuelle_id', $classeId)
            ->where('statut', 'actif')
            ->join('personnes', 'eleves.personne_id', '=', 'personnes.id')
            ->select('eleves.*', 'personnes.nom_complet as eleve_nom')
            ->orderBy('personnes.nom_complet', 'asc')
            ->get();

        // Gérer le cas où la classe n'a pas d'élèves
        if ($eleves->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cette classe ne contient aucun élève actif',
                'total' => 0,
                'eleves' => []
            ], 200);
        }

        // Récupérer les présences existantes
        $presencesExistantes = Presence::where('classe_id', $classeId)
            ->whereDate('date_presence', $date)
            ->where('periode_journee', $periode)
            ->get()
            ->keyBy('eleve_id');

        $elevesData = [];
        foreach ($eleves as $eleve) {
            $presence = $presencesExistantes->get($eleve->id);
            
            $elevesData[] = [
                'id' => $eleve->id,
                'matricule' => $eleve->matricule,
                'nom_complet' => $eleve->eleve_nom ?? 'N/A',
                'statut' => $presence ? $presence->statut : 'present',
                'motif' => $presence ? $presence->motif : null,
                'type_motif' => $presence ? $presence->type_motif : null,
                'heure_arrivee' => $presence ? $presence->heure_arrivee : null,
            ];
        }

        return response()->json([
            'success' => true,
            'classe_nom' => $classe->nom_complet,
            'eleves' => $elevesData,
            'total' => count($elevesData)
        ]);

    } catch (\Exception $e) {
        Log::error('Erreur getElevesClasse: ' . $e->getMessage(), [
            'classe_id' => $request->classe_id ?? $request->route('classeId'),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Enregistrer l'appel
     */
    public function enregistrerAppel(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'classe_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'periode' => 'required|in:matin,apres-midi,journee',
            'presences' => 'required|array|min:1',
            'presences.*.eleve_id' => 'required|exists:eleves,id',
            'presences.*.statut' => 'required|in:present,absent,retard,justifie',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        $resultat = $this->presenceService->faireAppel(
            $request->classe_id,
            Auth::id(),
            $request->presences,
            $request->date
        );

        return response()->json($resultat);
    }

    /**
     * Formulaire de justification (parent)
     */
    public function justifierForm(int $id): View
    {
        $presence = Presence::with(['eleve.personne', 'eleve.classeActuelle'])
            ->findOrFail($id);

        $user = Auth::user();
        $estParent = $user->parent && $user->parent->eleves->contains('id', $presence->eleve_id);
        $estAdmin = $user->role && in_array($user->role->code_role, ['admin', 'direction', 'secretaire']);

        if (!$estParent && !$estAdmin) {
            abort(403, 'Accès non autorisé');
        }

        return view('presences.justifier', compact('presence'));
    }

    /**
     * Soumettre un justificatif
     */
    public function soumettreJustificatif(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'motif' => 'required|string|max:1000',
            'type_motif' => 'required|in:maladie,deuil,force_majeure,pluie,autre',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        $presence = Presence::findOrFail($id);

        DB::beginTransaction();

        try {
            $data = [
                'motif' => $request->motif,
                'type_motif' => $request->type_motif,
                'justification_par' => 'parent',
                'justification_date' => now(),
                'statut_justification' => 'en_attente',
            ];

            if ($request->hasFile('document')) {
                $path = $request->file('document')->store('justificatifs/' . date('Y/m'), 'public');
                $data['document_justificatif'] = $path;
            }

            $presence->update($data);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Justificatif soumis avec succès'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur soumission justificatif', [
                'presence_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Valider un justificatif (admin)
     */
    public function validerJustificatif(int $id): JsonResponse
    {
        $presence = Presence::findOrFail($id);

        if ($presence->statut_justification !== 'en_attente') {
            return response()->json([
                'success' => false,
                'message' => 'Ce justificatif a déjà été traité'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $presence->update([
                'statut' => 'justifie',
                'est_absence' => true,
                'statut_justification' => 'valide',
                'valide_par' => Auth::id(),
                'date_traitement' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Justificatif validé avec succès'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Refuser un justificatif (admin)
     */
    public function refuserJustificatif(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'motif_refus' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Motif de refus requis',
                'errors' => $validator->errors()
            ], 422);
        }

        $presence = Presence::findOrFail($id);

        if ($presence->statut_justification !== 'en_attente') {
            return response()->json([
                'success' => false,
                'message' => 'Ce justificatif a déjà été traité'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $presence->update([
                'statut_justification' => 'refuse',
                'motif_refus' => $request->motif_refus,
                'valide_par' => Auth::id(),
                'date_traitement' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Justificatif refusé'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Télécharger un justificatif
     */
    public function telechargerJustificatif(int $id)
    {
        $presence = Presence::findOrFail($id);

        if (!$presence->document_justificatif) {
            abort(404, 'Aucun document trouvé');
        }

        $path = storage_path('app/public/' . $presence->document_justificatif);

        if (!file_exists($path)) {
            abort(404, 'Fichier non trouvé');
        }

        return response()->download($path);
    }

    /**
     * Afficher les statistiques
     */
    public function statistiques(Request $request): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->format('Y-m-d'));
        $dateFin = $request->get('date_fin', now()->format('Y-m-d'));
        
        $classes = $this->getClasses($etablissementId);
        $stats = $this->getGlobalStats($etablissementId);
        $statsParClasse = $this->getStatsParClasse($etablissementId, $request);
        $evolutionMensuelle = $this->getEvolutionMensuelle($etablissementId);

        return view('admin.presences.statistiques', compact(
            'stats', 'statsParClasse', 'evolutionMensuelle', 'classes', 'dateDebut', 'dateFin'
        ));
    }

    /**
     * Générer un rapport (PDF/CSV)
     */
    public function genererRapport(Request $request)
    {
        $etablissementId = $this->getEtablissementId();
        $format = $request->get('format', 'pdf');
        
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->format('Y-m-d'));
        $dateFin = $request->get('date_fin', now()->format('Y-m-d'));

        $rapport = $this->presenceService->genererRapportFrequentation(
            $etablissementId ?? 0,
            $dateDebut,
            $dateFin
        );

        if ($format === 'csv') {
            return $this->exportCSV($rapport);
        }

        $pdf = Pdf::loadView('pdf.presence-report', [
            'rapport' => $rapport,
            'date_generation' => now(),
            'etablissement' => $etablissementId ? \App\Models\Etablissement::find($etablissementId) : null
        ]);
        
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('rapport_presences_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Exporter en CSV
     */
    private function exportCSV(array $rapport)
    {
        $filename = 'rapport_presences_' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'w+');
        fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

        fputcsv($handle, ['RAPPORT DE PRÉSENCES']);
        fputcsv($handle, ['Période', $rapport['periode']['debut'] . ' - ' . $rapport['periode']['fin']]);
        fputcsv($handle, []);
        fputcsv($handle, ['STATISTIQUES GÉNÉRALES']);
        fputcsv($handle, ['Total présences', $rapport['total_general']['total']]);
        fputcsv($handle, ['Présents', $rapport['total_general']['presents']]);
        fputcsv($handle, ['Absents', $rapport['total_general']['absents']]);
        fputcsv($handle, ['Retards', $rapport['total_general']['retards']]);
        fputcsv($handle, ['Taux de présence', $rapport['total_general']['taux_presence'] . '%']);
        fputcsv($handle, []);
        fputcsv($handle, ['DÉTAIL PAR CLASSE']);
        fputcsv($handle, ['Classe', 'Total', 'Présents', 'Absents', 'Retards', 'Taux']);

        foreach ($rapport['par_classe'] as $classe) {
            fputcsv($handle, [
                $classe['classe_nom'],
                $classe['total'],
                $classe['presents'],
                $classe['absents'],
                $classe['retards'],
                $classe['taux_presence'] . '%'
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Afficher l'historique des SMS
     */
    public function smsHistorique(Request $request): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = NotificationSms::with(['eleve.personne', 'presence'])
            ->orderBy('created_at', 'desc');
        
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $notifications = $query->paginate(20)->withQueryString();

        $stats = NotificationSms::getStatistiques($etablissementId ?? 0);

        return view('admin.presences.sms-historique', compact('notifications', 'stats'));
    }

    /**
     * Réessayer d'envoyer un SMS échoué
     */
    public function reessayerSms(int $id): JsonResponse
    {
        $notification = NotificationSms::findOrFail($id);
        
        try {
            $notification->reessayer();
            $notification->marquerEnvoye();
            
            return response()->json([
                'success' => true,
                'message' => 'SMS réessayé avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // API POUR L'APPLICATION MOBILE
    // ============================================

    /**
     * API: Faire l'appel depuis mobile
     */
    public function apiAppel(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'classe_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'periode' => 'required|in:matin,apres-midi,journee',
            'presences' => 'required|array',
            'api_token' => 'required|exists:utilisateurs,api_token'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Utilisateur::where('api_token', $request->api_token)->first();
        
        if (!$user || !$user->enseignant) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non autorisé'
            ], 403);
        }

        $resultat = $this->presenceService->faireAppel(
            $request->classe_id,
            $user->id,
            $request->presences,
            $request->date
        );

        return response()->json($resultat);
    }

    /**
     * API: Récupérer les présences d'un élève
     */
    public function apiPresencesEleve(int $eleveId, Request $request): JsonResponse
    {
        $query = Presence::where('eleve_id', $eleveId);
        
        if ($request->filled('date_debut')) {
            $query->whereDate('date_presence', '>=', $request->date_debut);
        }
        
        if ($request->filled('date_fin')) {
            $query->whereDate('date_presence', '<=', $request->date_fin);
        }

        $presences = $query->orderBy('date_presence', 'desc')
            ->limit(30)
            ->get()
            ->map(function($presence) {
                return [
                    'id' => $presence->id,
                    'date' => $presence->date_presence->format('d/m/Y'),
                    'periode' => $presence->getPeriodeLibelleAttribute(),
                    'statut' => $presence->statut,
                    'statut_libelle' => $presence->getStatutLibelleAttribute(),
                    'motif' => $presence->motif,
                    'type_motif' => $presence->type_motif,
                    'justifie' => $presence->estJustifiee(),
                    'document' => $presence->document_justificatif ? Storage::url($presence->document_justificatif) : null,
                ];
            });

        return response()->json([
            'success' => true,
            'presences' => $presences,
            'total' => $presences->count()
        ]);
    }

    /**
     * API: Statistiques en temps réel
     */
    public function apiStatistiques(Request $request): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Presence::query();
        
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_presence', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_presence', '<=', $request->date_fin);
        }

        $stats = [
            'total' => (clone $query)->count(),
            'presents' => (clone $query)->where('statut', 'present')->count(),
            'absents' => (clone $query)->where('est_absence', true)->count(),
            'absents_non_justifies' => (clone $query)->where('statut', 'absent')->count(),
            'absents_justifies' => (clone $query)->where('statut', 'justifie')->count(),
            'retards' => (clone $query)->where('statut', 'retard')->count(),
            'taux_presence' => 0,
            'par_motif' => [
                'maladie' => (clone $query)->where('type_motif', 'maladie')->count(),
                'deuil' => (clone $query)->where('type_motif', 'deuil')->count(),
                'force_majeure' => (clone $query)->where('type_motif', 'force_majeure')->count(),
                'pluie' => (clone $query)->where('type_motif', 'pluie')->count(),
                'autre' => (clone $query)->where('type_motif', 'autre')->count(),
            ]
        ];

        $total = $stats['total'];
        if ($total > 0) {
            $stats['taux_presence'] = round(($stats['presents'] / $total) * 100, 2);
        }

        return response()->json($stats);
    }

    /**
     * API: Liste des classes pour l'appel mobile
     */
    public function apiClasses(Request $request): JsonResponse
    {
        $user = Utilisateur::where('api_token', $request->api_token)->first();
        
        if (!$user || !$user->enseignant) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non autorisé'
            ], 403);
        }
        
        $classesIds = \App\Models\Cour::where('enseignant_id', $user->enseignant->id)
            ->pluck('classe_id')
            ->unique();
        
        $classes = Classe::whereIn('id', $classesIds)
            ->get()
            ->map(function($classe) {
                return [
                    'id' => $classe->id,
                    'nom' => $classe->nom,
                    'nom_complet' => $this->getClasseNomComplet($classe),
                ];
            });
        
        return response()->json([
            'success' => true,
            'classes' => $classes
        ]);
    }

    /**
     * API: Soumettre un justificatif depuis mobile
     */
    public function apiSoumettreJustificatif(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'motif' => 'required|string|max:1000',
            'type_motif' => 'required|in:maladie,deuil,force_majeure,pluie,autre',
            'api_token' => 'required|exists:utilisateurs,api_token'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Utilisateur::where('api_token', $request->api_token)->first();
        $presence = Presence::findOrFail($id);
        
        $estParent = $user->parent && $user->parent->eleves->contains('id', $presence->eleve_id);
        
        if (!$estParent) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé'
            ], 403);
        }

        DB::beginTransaction();

        try {
            $data = [
                'motif' => $request->motif,
                'type_motif' => $request->type_motif,
                'justification_par' => 'parent',
                'justification_date' => now(),
                'statut_justification' => 'en_attente',
            ];

            if ($request->hasFile('document')) {
                $path = $request->file('document')->store('justificatifs/' . date('Y/m'), 'public');
                $data['document_justificatif'] = $path;
            }

            $presence->update($data);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Justificatif soumis avec succès'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
 * Valider plusieurs justificatifs en une fois
 */
public function validerMultiple(Request $request): JsonResponse
{
    $ids = explode(',', $request->ids);
    $etablissementId = $this->getEtablissementId();
    
    DB::beginTransaction();
    
    try {
        $updated = 0;
        foreach ($ids as $id) {
            $presence = Presence::find($id);
            
            // Vérifier l'appartenance
            if ($etablissementId !== null && $presence->etablissement_id != $etablissementId) {
                continue;
            }
            
            if ($presence && $presence->statut_justification === 'en_attente') {
                $presence->update([
                    'statut' => 'justifie',
                    'est_absence' => true,
                    'statut_justification' => 'valide',
                    'valide_par' => Auth::id(),
                    'date_traitement' => now(),
                ]);
                $updated++;
            }
        }
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => "{$updated} justificatif(s) validé(s) avec succès"
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
}
}