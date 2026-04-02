<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Note;
use App\Models\PeriodesScolaire;
use App\Models\Trimestre;
use App\Notifications\BulletinDisponibleNotification;
use App\Services\BulletinService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class BulletinsController extends Controller
{
    protected BulletinService $bulletinService;

    public function __construct(BulletinService $bulletinService)
    {
        $this->bulletinService = $bulletinService;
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
     * Obtenir le nom complet de la classe avec section et option
     */
    private function getClasseNomComplet($classe)
    {
        if (!$classe) {
            return 'N/A';
        }
        
        $nomComplet = $classe->nom;
        
        if ($classe->section) {
            $nomComplet .= ' ' . $classe->section->nom_section;
        }
        
        if ($classe->option) {
            $nomComplet .= ' (' . $classe->option->nom_option . ')';
        }
        
        return $nomComplet;
    }

    // ============================================
    // 1. MÉTHODES DE LISTE ET RECHERCHE
    // ============================================

    /**
     * Afficher la liste des bulletins
     */
    public function index(Request $request): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Bulletin::with(['eleve.personne', 'eleve.classeActuelle.section', 'eleve.classeActuelle.option', 'periode.trimestre'])
            ->orderBy('created_at', 'desc');
        
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }

        // ============ FILTRES ============
        if ($request->filled('classe_id')) {
            $query->whereHas('eleve', function($q) use ($request) {
                $q->where('classe_actuelle_id', $request->classe_id);
            });
        }

        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        if ($request->filled('type_bulletin')) {
            $query->where('type_bulletin', $request->type_bulletin);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_bulletin', 'like', "%{$search}%")
                  ->orWhere('numero_serie', 'like', "%{$search}%")
                  ->orWhereHas('eleve.personne', function($sub) use ($search) {
                      $sub->where('nom_complet', 'like', "%{$search}%");
                  })
                  ->orWhereHas('eleve', function($sub) use ($search) {
                      $sub->where('matricule', 'like', "%{$search}%");
                  });
            });
        }

        // ============ STATISTIQUES ============
        $statsQuery = Bulletin::query();
        if ($etablissementId !== null) {
            $statsQuery->where('etablissement_id', $etablissementId);
        }
        
        $stats = [
            'total' => (clone $statsQuery)->count(),
            'brouillons' => (clone $statsQuery)->where('statut', 'brouillon')->count(),
            'edites' => (clone $statsQuery)->where('statut', 'edite')->count(),
            'valides' => (clone $statsQuery)->where('statut', 'valide')->count(),
            'imprimes' => (clone $statsQuery)->where('statut', 'imprime')->count(),
            'remis' => (clone $statsQuery)->where('statut', 'remis')->count(),
            'archives' => (clone $statsQuery)->where('statut', 'archive')->count(),
            'ce_mois' => (clone $statsQuery)->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        // ============ DONNÉES POUR FILTRES ============
        $classes = Classe::where('active', true)
            ->with(['section', 'option'])
            ->orderBy('nom')
            ->get()
            ->map(function($classe) {
                $classe->nom_complet = $this->getClasseNomComplet($classe);
                return $classe;
            });
        
        $periodes = PeriodesScolaire::with('anneeScolaire')
            ->orderBy('date_debut', 'desc')
            ->get();
        
        $trimestres = Trimestre::orderBy('id')->get();

        // ============ PAGINATION ============
        $bulletins = $query->paginate(15)->withQueryString();

        return view('components.bulletins.index', compact(
            'bulletins',
            'stats',
            'classes',
            'periodes',
            'trimestres'
        ));
    }

    /**
     * API: Statistiques pour les cartes
     */
    public function stats(): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Bulletin::query();
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $stats = [
            'total' => (clone $query)->count(),
            'par_statut' => [
                'brouillon' => (clone $query)->where('statut', 'brouillon')->count(),
                'edite' => (clone $query)->where('statut', 'edite')->count(),
                'valide' => (clone $query)->where('statut', 'valide')->count(),
                'imprime' => (clone $query)->where('statut', 'imprime')->count(),
                'remis' => (clone $query)->where('statut', 'remis')->count(),
            ],
            'par_type' => [
                'periode' => (clone $query)->where('type_bulletin', 'periode')->count(),
                'semestriel' => (clone $query)->where('type_bulletin', 'semestriel')->count(),
                'annuel' => (clone $query)->where('type_bulletin', 'annuel')->count(),
            ],
            'par_mention' => [
                'excellent' => (clone $query)->where('mention', 'Excellent')->count(),
                'tres_bien' => (clone $query)->where('mention', 'Très bien')->count(),
                'bien' => (clone $query)->where('mention', 'Bien')->count(),
                'assez_bien' => (clone $query)->where('mention', 'Assez bien')->count(),
                'passable' => (clone $query)->where('mention', 'Passable')->count(),
                'insuffisant' => (clone $query)->where('mention', 'Insuffisant')->count(),
            ],
            'par_decision' => [
                'admis' => (clone $query)->where('decision', 'admis')->count(),
                'ajourne' => (clone $query)->where('decision', 'ajourne')->count(),
                'redouble' => (clone $query)->where('decision', 'redouble')->count(),
            ],
            'moyenne_generale' => (clone $query)->avg('pourcentage'),
            'meilleur' => (clone $query)->max('pourcentage'),
        ];

        return response()->json($stats);
    }

    // ============================================
    // 2. MÉTHODES DE GÉNÉRATION
    // ============================================

    /**
     * Formulaire de génération de bulletins
     */
    public function create(): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $periodes = PeriodesScolaire::where('statut', 'cloture')
            ->orderBy('date_fin', 'desc')
            ->get();
        
        $classes = Classe::where('active', true)
            ->with(['section', 'option'])
            ->orderBy('nom')
            ->get()
            ->map(function($classe) {
                $classe->nom_complet = $this->getClasseNomComplet($classe);
                return $classe;
            });

        return view('components.bulletins.create', compact('periodes', 'classes'));
    }

    /**
     * Générer les bulletins pour une classe et une période (avec le service)
     */
    public function generer(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'periode_id' => 'required|exists:periodes_scolaires,id',
            'classe_id' => 'required|exists:classes,id',
            'type_bulletin' => 'sometimes|in:periode,semestriel,annuel',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $periodeId = $request->periode_id;
            $classeId = $request->classe_id;
            $type = $request->type_bulletin ?? 'periode';
            
            // Utiliser le BulletinService pour générer les bulletins
            $bulletins = $this->bulletinService->genererBulletinsClasse($classeId, $periodeId, $type);
            
            return response()->json([
                'success' => true,
                'message' => count($bulletins) . ' bulletin(s) généré(s) avec succès!',
                'data' => [
                    'generated' => count($bulletins),
                    'bulletins' => $bulletins
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur génération bulletins', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Générer un bulletin individuel
     */
    public function genererIndividuel(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'eleve_id' => 'required|exists:eleves,id',
            'periode_id' => 'required|exists:periodes_scolaires,id',
            'type_bulletin' => 'sometimes|in:periode,semestriel,annuel',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $eleveId = $request->eleve_id;
            $periodeId = $request->periode_id;
            $type = $request->type_bulletin ?? 'periode';
            
            // Utiliser le BulletinService pour générer un bulletin individuel
            $bulletin = $this->bulletinService->genererBulletin($eleveId, $periodeId, $type);
            
            return response()->json([
                'success' => true,
                'message' => 'Bulletin généré avec succès!',
                'data' => $bulletin
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur génération bulletin individuel', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 3. MÉTHODES DE GESTION DES BULLETINS
    // ============================================

    /**
     * Afficher un bulletin
     */
    public function show($id): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $bulletin = Bulletin::with([
            'eleve.personne',
            'eleve.classeActuelle.section',
            'eleve.classeActuelle.option',
            'eleve.classeActuelle.niveau',
            'periode',
            'periode.trimestre',
            'periode.anneeScolaire'
        ])->findOrFail($id);
        
        // Vérifier l'accès
        if ($etablissementId !== null && $bulletin->etablissement_id != $etablissementId) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer les notes détaillées
        $notes = Note::with(['evaluation.matiere', 'evaluation.typeEvaluation'])
            ->where('eleve_id', $bulletin->eleve_id)
            ->where('periode_id', $bulletin->periode_id)
            ->where('statut', 'valide')
            ->get()
            ->groupBy('evaluation.matiere.nom');

        return view('components.bulletins.show', compact('bulletin', 'notes'));
    }

    /**
     * Éditer un bulletin
     */
    public function edit($id): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $bulletin = Bulletin::with(['eleve.personne', 'periode'])->findOrFail($id);
        
        if ($etablissementId !== null && $bulletin->etablissement_id != $etablissementId) {
            abort(403, 'Accès non autorisé');
        }
        
        $statuts = [
            'brouillon' => 'Brouillon',
            'edite' => 'Édité',
            'valide' => 'Validé',
            'imprime' => 'Imprimé',
            'remis' => 'Remis aux parents',
            'archive' => 'Archivé',
        ];
        
        $decisions = [
            'admis' => 'Admis',
            'ajourne' => 'Ajourné',
            'redouble' => 'Redouble',
            'exclu' => 'Exclu',
            'passe' => 'Passe',
        ];
        
        $mentions = [
            'Excellent' => 'Excellent',
            'Très bien' => 'Très bien',
            'Bien' => 'Bien',
            'Assez bien' => 'Assez bien',
            'Passable' => 'Passable',
            'Insuffisant' => 'Insuffisant',
            'Faible' => 'Faible',
        ];

        return view('components.bulletins.edit', compact('bulletin', 'statuts', 'decisions', 'mentions'));
    }

    /**
     * Mettre à jour un bulletin
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $bulletin = Bulletin::findOrFail($id);
        
        if ($etablissementId !== null && $bulletin->etablissement_id != $etablissementId) {
            abort(403, 'Accès non autorisé');
        }

        $validator = Validator::make($request->all(), [
            'statut' => 'sometimes|in:brouillon,edite,valide,imprime,remis,archive',
            'decision' => 'nullable|in:admis,ajourne,redouble,exclu,passe',
            'mention' => 'nullable|string|max:50',
            'appreciation_generale' => 'nullable|string',
            'appreciations_matieres' => 'nullable|json',
            'signature_directeur' => 'nullable|string|max:255',
            'signature_titulaire' => 'nullable|string|max:255',
            'date_signature' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $oldStatut = $bulletin->statut;
            $bulletin->update($request->only([
                'statut', 'decision', 'mention', 'appreciation_generale',
                'appreciations_matieres', 'signature_directeur', 'signature_titulaire', 'date_signature'
            ]));

            // Notification si le bulletin passe à "valide" ou "remis"
            if ($oldStatut !== $bulletin->statut && in_array($bulletin->statut, ['valide', 'remis'])) {
                $parents = $this->getParentsForNotification($bulletin->eleve_id);
                foreach ($parents as $parent) {
                    $parent->notify(new BulletinDisponibleNotification($bulletin, $bulletin->eleve));
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.bulletins.show', $id)
                ->with('success', 'Bulletin mis à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Valider un bulletin
     */
    public function valider($id): RedirectResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $bulletin = Bulletin::findOrFail($id);
        
        if ($etablissementId !== null && $bulletin->etablissement_id != $etablissementId) {
            abort(403, 'Accès non autorisé');
        }
        
        DB::beginTransaction();

        try {
            $bulletin->update(['statut' => 'valide']);

            $parents = $this->getParentsForNotification($bulletin->eleve_id);
            foreach ($parents as $parent) {
                $parent->notify(new BulletinDisponibleNotification($bulletin, $bulletin->eleve));
            }

            DB::commit();

            return redirect()
                ->route('admin.bulletins.show', $id)
                ->with('success', 'Bulletin validé avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Récupérer les parents d'un élève pour les notifications
     */
    private function getParentsForNotification($eleveId)
    {
        $eleve = Eleve::with('parents.user')->find($eleveId);
        $parents = [];
        
        if ($eleve && $eleve->parents) {
            foreach ($eleve->parents as $parent) {
                if ($parent->user) {
                    $parents[] = $parent->user;
                }
            }
        }
        
        return $parents;
    }

    // ============================================
    // 4. MÉTHODES DE TÉLÉCHARGEMENT
    // ============================================

    /**
     * Télécharger un bulletin en PDF
     */
    public function telecharger($id)
    {
        $etablissementId = $this->getEtablissementId();
        
        $bulletin = Bulletin::with([
            'eleve.personne',
            'eleve.classeActuelle.section',
            'eleve.classeActuelle.option',
            'eleve.classeActuelle.niveau',
            'periode',
            'periode.trimestre',
            'periode.anneeScolaire',
            'etablissement'
        ])->findOrFail($id);
        
        if ($etablissementId !== null && $bulletin->etablissement_id != $etablissementId) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer les notes par matière
        $notes = Note::with(['evaluation.matiere', 'evaluation.typeEvaluation'])
            ->where('eleve_id', $bulletin->eleve_id)
            ->where('periode_id', $bulletin->periode_id)
            ->where('statut', 'valide')
            ->get()
            ->groupBy('evaluation.matiere.nom');

        $matieres = [];
        foreach ($notes as $matiereNom => $notesMatiere) {
            $moyenne = $notesMatiere->where('est_absent', false)->avg('valeur');
            $noteSur20 = $moyenne ? round(($moyenne / ($notesMatiere->first()->valeur_sur ?? 20)) * 20, 2) : 0;
            
            $matieres[] = [
                'nom' => $matiereNom,
                'moyenne' => $noteSur20,
                'coefficient' => $notesMatiere->first()->evaluation->matiere->coefficient ?? 1,
                'notes' => $notesMatiere,
            ];
        }

        $pdf = Pdf::loadView('pdf.bulletin', [
            'bulletin' => $bulletin,
            'matieres' => $matieres,
            'appreciations' => json_decode($bulletin->appreciations_matieres, true) ?? [],
            'appreciation_generale' => $bulletin->appreciation_generale,
            'date' => now()->format('d/m/Y'),
            'qr_code' => $bulletin->qr_code,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('bulletin-' . $bulletin->numero_bulletin . '.pdf');
    }

    // ============================================
    // 5. MÉTHODES DE SUPPRESSION
    // ============================================

    /**
     * Supprimer un bulletin
     */
    public function delete($id): RedirectResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $bulletin = Bulletin::findOrFail($id);
        
        if ($etablissementId !== null && $bulletin->etablissement_id != $etablissementId) {
            abort(403, 'Accès non autorisé');
        }
        
        DB::beginTransaction();

        try {
            if ($bulletin->chemin_fichier && file_exists(storage_path('app/public/' . $bulletin->chemin_fichier))) {
                unlink(storage_path('app/public/' . $bulletin->chemin_fichier));
            }

            $bulletin->delete();

            DB::commit();

            return redirect()
                ->route('admin.bulletins.index')
                ->with('success', 'Bulletin supprimé avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Suppression multiple
     */
    public function deleteMultiple(Request $request): JsonResponse
    {
        $ids = explode(',', $request->ids);
        $etablissementId = $this->getEtablissementId();

        DB::beginTransaction();

        try {
            $validIds = [];
            foreach ($ids as $id) {
                $bulletin = Bulletin::find($id);
                if ($bulletin && ($etablissementId === null || $bulletin->etablissement_id == $etablissementId)) {
                    $validIds[] = $id;
                    if ($bulletin->chemin_fichier && file_exists(storage_path('app/public/' . $bulletin->chemin_fichier))) {
                        unlink(storage_path('app/public/' . $bulletin->chemin_fichier));
                    }
                }
            }
            
            if (empty($validIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun bulletin valide à supprimer'
                ], 400);
            }
            
            $deleted = Bulletin::whereIn('id', $validIds)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $deleted . ' bulletin(s) supprimé(s)'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 6. MÉTHODES POUR LES PARENTS
    // ============================================

    /**
     * Afficher les bulletins pour un parent connecté
     */
    public function parentIndex(): View
    {
        $user = Auth::user();

        if (!$user->parent) {
            abort(403, 'Accès non autorisé');
        }

        $eleveIds = $user->parent->eleves->pluck('id');

        $bulletins = Bulletin::with(['periode', 'periode.trimestre'])
            ->whereIn('eleve_id', $eleveIds)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('components.parent.bulletins', compact('bulletins'));
    }

    // ============================================
    // 7. MÉTHODES D'EXPORT
    // ============================================

    /**
     * Exporter la liste des bulletins en CSV
     */
    public function export(Request $request)
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Bulletin::with(['eleve.personne', 'eleve.classeActuelle', 'periode']);

        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }

        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('eleve', function($q) use ($request) {
                $q->where('classe_actuelle_id', $request->classe_id);
            });
        }

        $bulletins = $query->orderBy('created_at', 'desc')->get();

        $filename = 'bulletins-' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'w+');

        fputcsv($handle, [
            'ID',
            'Numéro',
            'Numéro série',
            'Élève',
            'Matricule',
            'Classe',
            'Période',
            'Type bulletin',
            'Type enseignement',
            'Date édition',
            'Total points',
            'Total maxima',
            'Pourcentage',
            'Rang',
            'Mention',
            'Décision',
            'Statut',
        ]);

        foreach ($bulletins as $bulletin) {
            $classeNomComplet = $this->getClasseNomComplet($bulletin->eleve->classeActuelle);
            
            fputcsv($handle, [
                $bulletin->id,
                $bulletin->numero_bulletin,
                $bulletin->numero_serie,
                $bulletin->eleve->personne->nom_complet ?? '',
                $bulletin->eleve->matricule ?? '',
                $classeNomComplet,
                $bulletin->periode->periode ?? '',
                $bulletin->type_bulletin,
                $bulletin->type_enseignement,
                $bulletin->date_edition->format('d/m/Y'),
                $bulletin->total_points,
                $bulletin->total_maxima,
                $bulletin->pourcentage,
                $bulletin->place_classe,
                $bulletin->mention,
                $bulletin->decision,
                $bulletin->statut,
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}