<?php
// app/Http/Controllers/ClassementController.php

namespace App\Http\Controllers;

use App\Models\AnneesScolaire;
use App\Models\Classe;
use App\Models\Classement;
use App\Models\Eleve;
use App\Models\PeriodesScolaire;
use App\Services\ResultService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ClassementController extends Controller
{
    protected ResultService $resultService;

    public function __construct(ResultService $resultService)
    {
        $this->resultService = $resultService;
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
        
        // SUPER ADMIN voit tout
        if ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
            return null;
        }
        
        return $user->personne?->etablissement_id;
    }
/**
 * Afficher la vue principale des classements avec tous les onglets
 */
public function index(Request $request): View
{
    $etablissementId = $this->getEtablissementId();
    
    // Récupérer les classes de l'établissement (ou toutes si SUPER ADMIN)
    $classes = Classe::with(['section', 'option', 'niveau'])
        ->where('active', true)
        ->when($etablissementId !== null, function($query) use ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        })
        ->orderBy('nom')
        ->get()
        ->map(function($classe) {
            $classe->nom_complet = $this->getClasseNomComplet($classe);
            return $classe;
        });
    
    // Récupérer les périodes scolaires
    $periodes = PeriodesScolaire::with(['anneeScolaire'])
        ->when($etablissementId !== null, function($query) use ($etablissementId) {
            $query->whereHas('anneeScolaire', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        })
        ->orderBy('date_debut', 'desc')
        ->get();
    
    // Récupérer les années scolaires
    $anneesScolaires = AnneesScolaire::when($etablissementId !== null, function($query) use ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        })
        ->orderBy('date_debut', 'desc')
        ->get();
    
    // ✅ CORRECTION : Statistiques générales sans utiliser classeActuelle()
    $statsGenerales = [
        'total_classes' => $classes->count(),
        'total_periodes' => $periodes->count(),
        'total_eleves' => Eleve::when($etablissementId !== null, function($query) use ($etablissementId) {
            // Récupérer les élèves via la relation inscription qui contient etablissement_id
            $query->whereHas('inscription', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        })->count(),
        'classements_valides' => Classement::when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->where('statut', 'valide')
            ->count(),
    ];
    
    // Récupérer les types de classement disponibles
    $typesClassement = [
        'periode' => 'Période',
        'semestre' => 'Semestre',
        'annuel' => 'Annuel',
    ];
    
    // Récupérer les statuts de classement
    $statutsClassement = [
        'brouillon' => 'Brouillon',
        'valide' => 'Validé',
        'archive' => 'Archivé',
    ];
    
    // Récupérer les mentions
    $mentions = [
        'Elite' => 'Élite (≥90%)',
        'Tres Grande Distinction' => 'Très Grande Distinction (80-89%)',
        'Grande Distinction' => 'Grande Distinction (70-79%)',
        'Distinction' => 'Distinction (60-69%)',
        'Satisfaction' => 'Satisfaction (50-59%)',
        'Echec' => 'Échec (<50%)',
    ];
    
    return view('components.classement.index', compact(
        'classes',
        'periodes',
        'anneesScolaires',
        'statsGenerales',
        'typesClassement',
        'statutsClassement',
        'mentions'
    ));
}
/**
 * Exporter le classement général en CSV
 */
public function exportGeneral(Request $request)
{
    $etablissementId = $this->getEtablissementId();
    
    if ($etablissementId === null) {
        abort(403, 'Accès non autorisé');
    }
    
    $anneeScolaireId = $request->get('annee_scolaire_id');
    $type = $request->get('type', 'annuel');
    
    $classements = Classement::with(['eleve.personne', 'classe.section', 'classe.option'])
        ->where('etablissement_id', $etablissementId)
        ->where('type_classement', $type)
        ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
        ->where('statut', 'valide')
        ->orderBy('pourcentage', 'desc')
        ->orderBy('rang', 'asc')
        ->get();
    
    $filename = "classement_general_{$type}_" . date('Ymd_His') . '.csv';
    
    $handle = fopen('php://temp', 'w+');
    fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM
    
    // En-têtes CSV
    fputcsv($handle, [
        'Rang',
        'Matricule',
        'Élève',
        'Classe',
        'Pourcentage',
        'Mention',
        'Décision'
    ]);
    
    foreach ($classements as $c) {
        $classeNom = $this->getClasseNomComplet($c->classe);
        
        fputcsv($handle, [
            $c->rang,
            $c->eleve->matricule ?? '',
            $c->eleve->personne->nom_complet ?? '',
            $classeNom,
            $c->pourcentage . '%',
            $c->mention,
            $c->decision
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
     * Obtenir le nom complet de la classe (classe + section + option)
     */
    private function getClasseNomComplet($classe): string
    {
        if (!$classe) {
            return 'N/A';
        }
        
        $nomComplet = $classe->nom;
        
        if ($classe->section && $classe->section->nom_section) {
            $nomComplet .= ' ' . $classe->section->nom_section;
        }
        
        if ($classe->option && $classe->option->nom_option) {
            $nomComplet .= ' (' . $classe->option->nom_option . ')';
        }
        
        return $nomComplet;
    }

    // ============================================
    // 1. AFFICHAGE DES CLASSEMENTS
    // ============================================

    /**
     * Afficher le classement d'une classe
     */
    public function classementClasse(int $classeId, Request $request): View
    {
        $etablissementId = $this->getEtablissementId();
        
        // Vérifier que la classe appartient à l'établissement
        $classe = Classe::with(['section', 'option', 'niveau', 'etablissement'])
            ->findOrFail($classeId);
        
        if ($etablissementId !== null && $classe->etablissement_id != $etablissementId) {
            abort(403, 'Accès non autorisé');
        }
        
        // Récupérer les paramètres
        $periodeId = $request->get('periode_id');
        $anneeScolaireId = $request->get('annee_scolaire_id');
        $typeClassement = $request->get('type', 'periode');
        
        // Obtenir le classement
        $classement = Classement::with(['eleve.personne'])
            ->where('classe_id', $classeId)
            ->where('type_classement', $typeClassement)
            ->when($periodeId, fn($q) => $q->where('periode_id', $periodeId))
            ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
            ->orderBy('rang', 'asc')
            ->get();
        
        // Statistiques
        $statistiques = Classement::getStatistiquesClasse($classeId, $periodeId);
        
        // Obtenir le nom complet de la classe
        $classeNomComplet = $this->getClasseNomComplet($classe);
        
        // Périodes disponibles
        $periodes = PeriodesScolaire::where('etablissement_id', $classe->etablissement_id)
            ->orderBy('date_debut', 'desc')
            ->get();
        
        $anneesScolaires = AnneesScolaire::where('etablissement_id', $classe->etablissement_id)
            ->orderBy('date_debut', 'desc')
            ->get();
        
        return view('components.classement.classe', compact(
            'classe',
            'classeNomComplet',
            'classement',
            'statistiques',
            'periodes',
            'anneesScolaires',
            'periodeId',
            'anneeScolaireId',
            'typeClassement'
        ));
    }

    /**
     * Afficher le classement général d'un établissement
     */
    public function classementGeneral(Request $request): View
    {
        $etablissementId = $this->getEtablissementId();
        
        if ($etablissementId === null) {
            abort(403, 'Accès non autorisé');
        }
        
        $anneeScolaireId = $request->get('annee_scolaire_id');
        $typeClassement = $request->get('type', 'annuel');
        
        // Obtenir le classement général par classe
        $classements = Classement::with(['eleve.personne', 'classe.section', 'classe.option'])
            ->where('etablissement_id', $etablissementId)
            ->where('type_classement', $typeClassement)
            ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
            ->where('statut', 'valide')
            ->orderBy('pourcentage', 'desc')
            ->orderBy('rang', 'asc')
            ->paginate(50);
        
        // Top 3 de l'établissement
        $top3 = Classement::getTop3Etablissement($etablissementId, $anneeScolaireId);
        
        // Statistiques générales
        $statistiques = [
            'total_eleves' => Classement::where('etablissement_id', $etablissementId)
                ->where('type_classement', $typeClassement)
                ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
                ->count(),
            'moyenne_generale' => Classement::where('etablissement_id', $etablissementId)
                ->where('type_classement', $typeClassement)
                ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
                ->avg('pourcentage'),
            'meilleur_pourcentage' => Classement::where('etablissement_id', $etablissementId)
                ->where('type_classement', $typeClassement)
                ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
                ->max('pourcentage'),
            'taux_reussite' => $this->calculerTauxReussite($etablissementId, $anneeScolaireId, $typeClassement),
        ];
        
        $anneesScolaires = AnneesScolaire::where('etablissement_id', $etablissementId)
            ->orderBy('date_debut', 'desc')
            ->get();
        
        return view('components.classement.partials.general', compact(
            'classements',
            'top3',
            'statistiques',
            'anneesScolaires',
            'anneeScolaireId',
            'typeClassement'
        ));
    }

    // ============================================
    // 2. GÉNÉRATION ET RECALCUL
    // ============================================

    /**
     * Générer/Recalculer le classement d'une classe
     */
    public function genererClassementClasse(Request $request): JsonResponse
    {
        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'periode_id' => 'nullable|exists:periodes_scolaires,id',
            'type' => 'nullable|in:periode,semestre,annuel',
        ]);

        $etablissementId = $this->getEtablissementId();
        
        $classe = Classe::findOrFail($request->classe_id);
        
        if ($etablissementId !== null && $classe->etablissement_id != $etablissementId) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            DB::beginTransaction();
            
            $periodeId = $request->periode_id;
            $type = $request->type ?? 'periode';
            
            // Utiliser le ResultService pour calculer les résultats
            $resultats = $this->resultService->calculateClassResults(
                $request->classe_id,
                $periodeId,
                null,
                null
            );
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Classement généré avec succès',
                'data' => [
                    'total_eleves' => $resultats['total_eleves'],
                    'updated' => $resultats['updated']
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur génération classement', [
                'error' => $e->getMessage(),
                'classe_id' => $request->classe_id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Générer tous les classements d'un établissement
     */
    public function genererTousClassements(Request $request): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        if ($etablissementId === null) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        $periodeId = $request->periode_id;
        $anneeScolaireId = $request->annee_scolaire_id;
        
        // Récupérer toutes les classes actives de l'établissement
        $classes = Classe::where('etablissement_id', $etablissementId)
            ->where('active', true)
            ->get();
        
        $resultats = [];
        $totalGenere = 0;
        
        foreach ($classes as $classe) {
            try {
                $res = $this->resultService->calculateClassResults(
                    $classe->id,
                    $periodeId,
                    null,
                    $anneeScolaireId
                );
                $totalGenere += $res['updated'];
                $resultats[] = [
                    'classe_id' => $classe->id,
                    'classe_nom' => $this->getClasseNomComplet($classe),
                    'updated' => $res['updated']
                ];
            } catch (\Exception $e) {
                Log::error('Erreur génération classement classe', [
                    'classe_id' => $classe->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "{$totalGenere} classement(s) généré(s) pour " . count($classes) . " classe(s)",
            'data' => [
                'total_classes' => count($classes),
                'total_genere' => $totalGenere,
                'details' => $resultats
            ]
        ]);
    }

    // ============================================
    // 3. VALIDATION DES CLASSEMENTS
    // ============================================

    /**
     * Valider un classement
     */
    public function valider(Request $request, int $id): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $classement = Classement::findOrFail($id);
        
        if ($etablissementId !== null && $classement->etablissement_id != $etablissementId) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        try {
            $classement->update([
                'statut' => 'valide',
                'date_validation' => now(),
                'valide_par' => Auth::id()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Classement validé avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Valider tous les classements d'une classe
     */
    public function validerClasse(int $classeId, Request $request): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $classe = Classe::findOrFail($classeId);
        
        if ($etablissementId !== null && $classe->etablissement_id != $etablissementId) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        $periodeId = $request->periode_id;
        $type = $request->type ?? 'periode';
        
        try {
            $updated = Classement::where('classe_id', $classeId)
                ->where('type_classement', $type)
                ->when($periodeId, fn($q) => $q->where('periode_id', $periodeId))
                ->update([
                    'statut' => 'valide',
                    'date_validation' => now(),
                    'valide_par' => Auth::id()
                ]);
            
            return response()->json([
                'success' => true,
                'message' => "{$updated} classement(s) validé(s)"
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 4. API ET STATISTIQUES
    // ============================================

    /**
     * API: Obtenir le Top 3 d'un établissement
     */
    public function apiTop3(Request $request): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        if (!$etablissementId) {
            return response()->json([
                'success' => false,
                'message' => 'Établissement non trouvé'
            ], 403);
        }
        
        $anneeScolaireId = $request->get('annee_scolaire_id');
        
        $top3 = Classement::getTop3Etablissement($etablissementId, $anneeScolaireId);
        
        // Ajouter le nom complet de la classe
        foreach ($top3 as $classement) {
            $classement->classe_nom_complet = $this->getClasseNomComplet($classement->classe);
        }
        
        return response()->json([
            'success' => true,
            'data' => $top3
        ]);
    }

    /**
     * API: Obtenir les statistiques d'une classe
     */
    public function apiStatistiquesClasse(int $classeId, Request $request): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $classe = Classe::findOrFail($classeId);
        
        if ($etablissementId !== null && $classe->etablissement_id != $etablissementId) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        $periodeId = $request->get('periode_id');
        
        $statistiques = Classement::getStatistiquesClasse($classeId, $periodeId);
        $statistiques['classe_nom'] = $this->getClasseNomComplet($classe);
        
        return response()->json([
            'success' => true,
            'data' => $statistiques
        ]);
    }

    /**
     * API: Obtenir le classement d'une classe
     */
    public function apiClassementClasse(int $classeId, Request $request): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $classe = Classe::findOrFail($classeId);
        
        if ($etablissementId !== null && $classe->etablissement_id != $etablissementId) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        $periodeId = $request->get('periode_id');
        $type = $request->get('type', 'periode');
        
        $classement = Classement::with(['eleve.personne'])
            ->where('classe_id', $classeId)
            ->where('type_classement', $type)
            ->when($periodeId, fn($q) => $q->where('periode_id', $periodeId))
            ->orderBy('rang', 'asc')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $classement,
            'classe_nom' => $this->getClasseNomComplet($classe)
        ]);
    }

    // ============================================
    // 5. EXPORT
    // ============================================

    /**
     * Exporter le classement en CSV
     */
    public function exportClassement(int $classeId, Request $request)
    {
        $etablissementId = $this->getEtablissementId();
        
        $classe = Classe::with(['section', 'option'])->findOrFail($classeId);
        
        if ($etablissementId !== null && $classe->etablissement_id != $etablissementId) {
            abort(403, 'Accès non autorisé');
        }
        
        $periodeId = $request->get('periode_id');
        $type = $request->get('type', 'periode');
        
        $classement = Classement::with(['eleve.personne'])
            ->where('classe_id', $classeId)
            ->where('type_classement', $type)
            ->when($periodeId, fn($q) => $q->where('periode_id', $periodeId))
            ->orderBy('rang', 'asc')
            ->get();
        
        $classeNom = $this->getClasseNomComplet($classe);
        $filename = "classement_{$classeNom}_{$type}_" . date('Ymd_His') . '.csv';
        
        $handle = fopen('php://temp', 'w+');
        fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM
        
        // En-têtes
        fputcsv($handle, [
            'Rang',
            'Matricule',
            'Élève',
            'Total Points Obtenus',
            'Total Points Maximum',
            'Pourcentage',
            'Mention',
            'Décision'
        ]);
        
        foreach ($classement as $c) {
            fputcsv($handle, [
                $c->rang,
                $c->eleve->matricule ?? '',
                $c->eleve->personne->nom_complet ?? '',
                $c->total_points_obtenus,
                $c->total_points_maximum,
                $c->pourcentage . '%',
                $c->mention,
                $c->decision
            ]);
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return response($content)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    // ============================================
    // 6. MÉTHODES PRIVÉES
    // ============================================

    /**
     * Calculer le taux de réussite
     */
    private function calculerTauxReussite(int $etablissementId, ?int $anneeScolaireId, string $type): float
    {
        $total = Classement::where('etablissement_id', $etablissementId)
            ->where('type_classement', $type)
            ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
            ->count();
        
        $admis = Classement::where('etablissement_id', $etablissementId)
            ->where('type_classement', $type)
            ->where('decision', 'Admis')
            ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
            ->count();
        
        return $total > 0 ? round(($admis / $total) * 100, 2) : 0;
    }
}