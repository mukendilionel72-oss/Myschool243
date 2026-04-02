<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Evaluation;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\PeriodesScolaire;
use App\Notifications\NoteSaisieNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class NotesController extends Controller
{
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
        
        // Pour les autres utilisateurs, récupérer l'établissement via la personne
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
        
        // Ajouter la section si elle existe
        if ($classe->section) {
            $nomComplet .= ' ' . $classe->section->nom_section;
        }
        
        // Ajouter l'option si elle existe
        if ($classe->option) {
            $nomComplet .= ' (' . $classe->option->nom_option . ')';
        }
        
        return $nomComplet;
    }
    
    /**
     * Vérifier si une note appartient à l'établissement de l'utilisateur
     */
    private function noteAppartientEtablissement($noteId): bool
    {
        $etablissementId = $this->getEtablissementId();
        
        if ($etablissementId === null) {
            return true;
        }
        
        $note = Note::find($noteId);
        
        return $note && $note->etablissement_id == $etablissementId;
    }
    
    /**
     * Vérifier si une évaluation appartient à l'établissement de l'utilisateur
     */
    private function evaluationAppartientEtablissement($evaluationId): bool
    {
        $etablissementId = $this->getEtablissementId();
        
        if ($etablissementId === null) {
            return true;
        }
        
        $evaluation = Evaluation::find($evaluationId);
        
        return $evaluation && $evaluation->etablissement_id == $etablissementId;
    }
    
    /**
     * Calculer la mention en fonction du pourcentage
     */
    private function calculerMention($pourcentage): string
    {
        if ($pourcentage >= 90) return 'Excellent';
        if ($pourcentage >= 80) return 'Très bien';
        if ($pourcentage >= 70) return 'Bien';
        if ($pourcentage >= 60) return 'Assez bien';
        if ($pourcentage >= 50) return 'Passable';
        if ($pourcentage >= 40) return 'Insuffisant';
        if ($pourcentage >= 30) return 'Faible';
        return 'Très faible';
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
    
    /**
     * Obtenir le libellé d'une période RDC
     */
    private function getPeriodeLibelle($periode)
    {
        $libelles = [
            'P1' => '1ère Période',
            'P2' => '2ème Période',
            'EXAM-T1' => 'Examen du 1er Semestre',
            'P3' => '3ème Période',
            'P4' => '4ème Période',
            'EXAM-T2' => 'Examen du 2ème Semestre',
            'P5' => '5ème Période',
            'P6' => '6ème Période',
            'EXAM-T3' => 'Examen du 2ème Semestre',
        ];
        
        return $libelles[$periode] ?? $periode;
    }

    // ============================================
    // 1. MÉTHODES DE LISTE ET RECHERCHE
    // ============================================

    /**
     * Afficher la liste des notes
     */
    public function index(Request $request): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Note::with(['eleve.personne', 'eleve.classeActuelle.section', 'eleve.classeActuelle.option', 'evaluation.matiere', 'evaluation.classe'])
            ->orderBy('created_at', 'desc');
        
        // Filtrer par établissement
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }

        // ============ FILTRES ============
        if ($request->filled('classe_id')) {
            $query->whereHas('eleve', function($q) use ($request) {
                $q->where('classe_actuelle_id', $request->classe_id);
            });
        }

        if ($request->filled('matiere_id')) {
            $query->whereHas('evaluation', function($q) use ($request) {
                $q->where('matiere_id', $request->matiere_id);
            });
        }

        if ($request->filled('evaluation_id')) {
            $query->where('evaluation_id', $request->evaluation_id);
        }

        if ($request->filled('eleve_id')) {
            $query->where('eleve_id', $request->eleve_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        if ($request->filled('est_absent')) {
            $query->where('est_absent', $request->est_absent);
        }

        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('eleve.personne', function($sub) use ($search) {
                    $sub->where('nom_complet', 'like', "%{$search}%");
                })
                ->orWhereHas('evaluation', function($sub) use ($search) {
                    $sub->where('titre', 'like', "%{$search}%");
                })
                ->orWhere('mention', 'like', "%{$search}%");
            });
        }

        // ============ STATISTIQUES ============
        $statsQuery = Note::query();
        if ($etablissementId !== null) {
            $statsQuery->where('etablissement_id', $etablissementId);
        }
        
        $totalNotes = (clone $statsQuery)->count();
        $notesAvecCote = (clone $statsQuery)->where('est_absent', false)->count();
        $notesAbsents = (clone $statsQuery)->where('est_absent', true)->count();
        $moyenne = (clone $statsQuery)->where('est_absent', false)->avg('cote_obtenue');
        $noteMax = (clone $statsQuery)->where('est_absent', false)->max('cote_obtenue');
        $noteMin = (clone $statsQuery)->where('est_absent', false)->min('cote_obtenue');
        $aujourdHui = (clone $statsQuery)->whereDate('created_at', today())->count();
        
        // Répartition des mentions
        $mentions = [
            'excellent' => (clone $statsQuery)->where('mention', 'Excellent')->count(),
            'tres_bien' => (clone $statsQuery)->where('mention', 'Très bien')->count(),
            'bien' => (clone $statsQuery)->where('mention', 'Bien')->count(),
            'assez_bien' => (clone $statsQuery)->where('mention', 'Assez bien')->count(),
            'passable' => (clone $statsQuery)->where('mention', 'Passable')->count(),
            'insuffisant' => (clone $statsQuery)->where('mention', 'Insuffisant')->count(),
            'faible' => (clone $statsQuery)->where('mention', 'Faible')->count(),
        ];
        
        $stats = [
            'total' => $totalNotes,
            'avec_notes' => $notesAvecCote,
            'absents' => $notesAbsents,
            'moyenne_generale' => round($moyenne ?? 0, 2),
            'note_max' => round($noteMax ?? 0, 2),
            'note_min' => round($noteMin ?? 0, 2),
            'aujourd_hui' => $aujourdHui,
            'taux_reussite' => $totalNotes > 0 ? round(($notesAvecCote / $totalNotes) * 100, 1) : 0,
            'mentions' => $mentions,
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
        
        $matieres = Matiere::where('statut', 'actif')
            ->orderBy('nom')
            ->get();
            
        $evaluations = Evaluation::with(['classe', 'matiere'])
            ->where('active', true)
            ->orderBy('date_evaluation', 'desc')
            ->limit(100)
            ->get();
        
        $periodes = PeriodesScolaire::with('anneeScolaire')
            ->whereHas('anneeScolaire', function($q) use ($etablissementId) {
                if ($etablissementId !== null) {
                    $q->where('etablissement_id', $etablissementId);
                }
                $q->where('statut', 'en_cours');
            })
            ->ordered()
            ->get();

        // ============ PAGINATION ============
        $notes = $query->paginate(15)->withQueryString();

        return view('components.notes.index', compact(
            'notes',
            'stats',
            'classes',
            'matieres',
            'evaluations',
            'periodes'
        ));
    }

    /**
     * API: Statistiques pour les cartes
     */
    public function stats(): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Note::query();
        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }
        
        $stats = [
            'total' => (clone $query)->count(),
            'moyenne_generale' => (clone $query)->where('statut', Note::STATUT_VALIDE)->avg('valeur'),
            'par_mois' => (clone $query)->select(
                DB::raw('DATE_FORMAT(date_evaluation, "%Y-%m") as mois'),
                DB::raw('count(*) as total'),
                DB::raw('avg(valeur) as moyenne')
            )
            ->where('statut', Note::STATUT_VALIDE)
            ->groupBy('mois')
            ->orderBy('mois', 'desc')
            ->limit(6)
            ->get(),
            'par_classe' => (clone $query)->with('eleve.classeActuelle')
                ->select('eleves.classe_actuelle_id', DB::raw('count(*) as total'))
                ->join('eleves', 'notes.eleve_id', '=', 'eleves.id')
                ->groupBy('eleves.classe_actuelle_id')
                ->get()
                ->mapWithKeys(function($item) {
                    $classe = Classe::with(['section', 'option'])->find($item->classe_actuelle_id);
                    $nomClasse = $classe ? $this->getClasseNomComplet($classe) : 'Inconnue';
                    return [$nomClasse => $item->total];
                }),
        ];

        return response()->json($stats);
    }

    // ============================================
    // 2. MÉTHODES DE SAISIE MULTIPLE
    // ============================================

    /**
     * Formulaire de saisie multiple des notes
     */
    public function create(Request $request): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $evaluationId = $request->get('evaluation_id');
        
        if ($evaluationId) {
            // Vérifier l'appartenance de l'évaluation
            if (!$this->evaluationAppartientEtablissement($evaluationId)) {
                abort(403, 'Accès non autorisé');
            }
            
            $evaluation = Evaluation::with(['classe', 'matiere', 'typeEvaluation'])->findOrFail($evaluationId);
            
            $eleves = Eleve::where('classe_actuelle_id', $evaluation->classe_id)
                ->where('statut', 'actif')
                ->with('personne')
                ->orderBy(
                    \App\Models\Personne::select('nom_complet')
                        ->whereColumn('personnes.id', 'eleves.personne_id')
                        ->limit(1)
                )
                ->get();

            $notesExistantes = Note::where('evaluation_id', $evaluationId)
                ->get()
                ->keyBy('eleve_id');

            return view('components.notes.saisie-multiple', compact('evaluation', 'eleves', 'notesExistantes'));
        }

        $evaluationsQuery = Evaluation::with(['classe', 'matiere', 'typeEvaluation'])
            ->where('active', true);
        if ($etablissementId !== null) {
            $evaluationsQuery->where('etablissement_id', $etablissementId);
        }
        $evaluations = $evaluationsQuery->orderBy('date_evaluation', 'desc')->get();

        return view('components.notes.select-evaluation', compact('evaluations'));
    }

    /**
     * Enregistrement multiple de notes
     */
    public function storeMultiple(Request $request): RedirectResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        // Vérifier l'appartenance de l'évaluation
        if (!$this->evaluationAppartientEtablissement($request->evaluation_id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $validator = Validator::make($request->all(), [
            'evaluation_id' => 'required|exists:evaluations,id',
            'notes' => 'required|array',
            'notes.*.eleve_id' => 'required|exists:eleves,id',
            'notes.*.valeur' => 'nullable|numeric|min:0',
            'notes.*.valeur_sur' => 'required|numeric|min:0',
            'notes.*.coefficient' => 'required|numeric|min:0',
            'notes.*.date_evaluation' => 'required|date',
            'notes.*.periode_id' => 'nullable|exists:periodes_scolaires,id',
            'notes.*.semestre_id' => 'nullable|exists:semestres,id',
            'notes.*.trimestre_id' => 'nullable|exists:trimestres,id',
            'notes.*.remarque' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $evaluation = Evaluation::findOrFail($request->evaluation_id);
            $count = 0;
            $errors = [];

            foreach ($request->notes as $eleveId => $noteData) {
                try {
                    // Vérifier que la note ne dépasse pas le maximum
                    if (isset($noteData['valeur']) && $noteData['valeur'] > $noteData['valeur_sur']) {
                        $errors[] = "Note pour l'élève $eleveId dépasse le maximum ({$noteData['valeur_sur']})";
                        continue;
                    }

                    $data = [
                        'etablissement_id' => $etablissementId,
                        'evaluation_id' => $request->evaluation_id,
                        'eleve_id' => $eleveId,
                        'cours_id' => $evaluation->cours_id,
                        'type_evaluation_id' => $evaluation->type_evaluation_id,
                        'valeur' => $noteData['valeur'] ?? 0,
                        'valeur_sur' => $noteData['valeur_sur'],
                        'coefficient' => $noteData['coefficient'],
                        'date_evaluation' => $noteData['date_evaluation'],
                        'periode_id' => $noteData['periode_id'] ?? null,
                        'semestre_id' => $noteData['semestre_id'] ?? null,
                        'trimestre_id' => $noteData['trimestre_id'] ?? null,
                        'remarque' => $noteData['remarque'] ?? null,
                        'statut' => Note::STATUT_BROUILLON,
                        'date_saisie' => now(),
                        'saisie_par' => Auth::id(),
                    ];

                    $note = Note::updateOrCreate(
                        [
                            'evaluation_id' => $request->evaluation_id,
                            'eleve_id' => $eleveId,
                        ],
                        $data
                    );

                    $count++;

                } catch (\Exception $e) {
                    $errors[] = "Erreur pour l'élève $eleveId: " . $e->getMessage();
                }
            }

            DB::commit();

            $message = "$count note(s) enregistrée(s) avec succès!";
            if (count($errors) > 0) {
                $message .= " (" . count($errors) . " erreur(s))";
            }

            return redirect()
                ->route('admin.notes.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

   /**
 * Valider les notes d'une évaluation
 */
public function validerNotesEvaluation(Request $request, $evaluationId): RedirectResponse
{
    $etablissementId = $this->getEtablissementId();
    
    // Vérifier l'appartenance de l'évaluation
    if (!$this->evaluationAppartientEtablissement($evaluationId)) {
        abort(403, 'Accès non autorisé');
    }
    
    DB::beginTransaction();

    try {
        $evaluation = Evaluation::findOrFail($evaluationId);
        
        $notes = Note::where('evaluation_id', $evaluationId)
            ->where('statut', Note::STATUT_BROUILLON)
            ->get();
        
        $count = 0;
        foreach ($notes as $note) {
            // ✅ S'assurer que $note est bien une instance de Note
            if ($note instanceof Note) {
                $note->statut = Note::STATUT_VALIDE;
                $note->save();
                $count++;
                
                // Récupérer l'élève pour la notification
                $eleve = Eleve::with('parents.user')->find($note->eleve_id);
                
                // NOTIFICATION aux parents
                if ($eleve && $eleve->parents) {
                    foreach ($eleve->parents as $parent) {
                        if ($parent->user) {
                            try {
                                $parent->user->notify(new NoteSaisieNotification($note, $evaluation, $eleve));
                            } catch (\Exception $e) {
                                // Log l'erreur mais continue
                                Log::error('Erreur notification note: ' . $e->getMessage());
                            }
                        }
                    }
                }
            }
        }
        
        DB::commit();

        return redirect()->back()
            ->with('success', "$count note(s) validée(s) avec succès!");

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Erreur validation notes: ' . $e->getMessage());
        return redirect()->back()
            ->with('error', 'Erreur: ' . $e->getMessage());
    }
}
    // ============================================
    // 3. MÉTHODES DE MODIFICATION
    // ============================================

    /**
     * Formulaire d'édition
     */
    public function edit($id): View
    {
        // Vérifier l'appartenance de la note
        if (!$this->noteAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $note = Note::with(['eleve.personne', 'evaluation.classe', 'evaluation.matiere'])
            ->findOrFail($id);

        return view('components.notes.edit', compact('note'));
    }

    /**
     * Mettre à jour une note
     */
    public function update(Request $request, $id): RedirectResponse
    {
        // Vérifier l'appartenance de la note
        if (!$this->noteAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $note = Note::findOrFail($id);
        $evaluation = $note->evaluation;

        $validator = Validator::make($request->all(), [
            'valeur' => 'required|numeric|min:0|max:' . $note->valeur_sur,
            'remarque' => 'nullable|string|max:500',
            'statut' => 'nullable|in:' . implode(',', Note::STATUTS),
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $note->update([
                'valeur' => $request->valeur,
                'remarque' => $request->remarque,
                'statut' => $request->statut ?? $note->statut,
            ]);

            DB::commit();

            return redirect()
                ->route('admin.notes.index')
                ->with('success', 'Note mise à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Mise à jour rapide (AJAX)
     */
    public function updateSpeed(Note $note, Request $request): JsonResponse
    {
        // Vérifier l'appartenance de la note
        if (!$this->noteAppartientEtablissement($note->id)) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'valeur' => 'sometimes|numeric|min:0|max:' . $note->valeur_sur,
            'statut' => 'sometimes|in:' . implode(',', Note::STATUTS),
            'remarque' => 'sometimes|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Données invalides'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $note->update($request->only(['valeur', 'statut', 'remarque']));

            DB::commit();

            return response()->json([
                'isSuccess' => true,
                'message' => 'Mise à jour effectuée'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 4. MÉTHODES D'AFFICHAGE
    // ============================================

    /**
     * Voir les détails d'une note
     */
    public function show($id): JsonResponse
    {
        // Vérifier l'appartenance de la note
        if (!$this->noteAppartientEtablissement($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        try {
            $note = Note::with([
                'eleve.personne',
                'eleve.classeActuelle.section',
                'eleve.classeActuelle.option',
                'evaluation.matiere',
                'evaluation.classe',
                'evaluation.typeEvaluation',
                'periode',
                'semestre',
                'trimestre'
            ])->findOrFail($id);

            $classeNomComplet = $this->getClasseNomComplet($note->eleve->classeActuelle);
            $pourcentage = round(($note->valeur / $note->valeur_sur) * 100, 1);

            return response()->json([
                'success' => true,
                'note' => [
                    'id' => $note->id,
                    'eleve' => $note->eleve->personne->nom_complet,
                    'matricule' => $note->eleve->matricule,
                    'classe' => $classeNomComplet,
                    'matiere' => $note->evaluation->matiere->nom,
                    'evaluation' => $note->evaluation->titre,
                    'type_evaluation' => $note->evaluation->typeEvaluation->nom,
                    'date_evaluation' => $note->date_evaluation->format('d/m/Y'),
                    'valeur' => $note->valeur,
                    'valeur_sur' => $note->valeur_sur,
                    'coefficient' => $note->coefficient,
                    'pourcentage' => $pourcentage,
                    'periode' => $note->periode ? $this->getPeriodeLibelle($note->periode->periode) : 'N/A',
                    'semestre' => $note->semestre?->nom,
                    'trimestre' => $note->trimestre?->nom,
                    'statut' => $note->statut_libelle,
                    'statut_color' => $note->statut_color,
                    'remarque' => $note->remarque,
                    'date_saisie' => $note->date_saisie?->format('d/m/Y H:i'),
                    'saisie_par' => $note->saisiePar?->username,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 5. MÉTHODES DE SUPPRESSION
    // ============================================

    /**
     * Supprimer une note
     */
    public function delete($id): RedirectResponse
    {
        // Vérifier l'appartenance de la note
        if (!$this->noteAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        DB::beginTransaction();

        try {
            $note = Note::findOrFail($id);
            $note->delete();

            DB::commit();

            return redirect()
                ->route('admin.notes.index')
                ->with('success', 'Note supprimée avec succès!');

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
            // Filtrer les IDs qui appartiennent à l'établissement
            $validIds = [];
            foreach ($ids as $id) {
                if ($this->noteAppartientEtablissement($id)) {
                    $validIds[] = $id;
                }
            }
            
            if (empty($validIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune note valide à supprimer'
                ], 400);
            }
            
            $deleted = Note::whereIn('id', $validIds)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $deleted . ' note(s) supprimée(s)'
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
    // 6. MÉTHODES POUR LE BULLETIN
    // ============================================

    /**
     * Récupérer les notes d'un élève pour une période
     */
    public function getNotesEleve(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'eleve_id' => 'required|exists:eleves,id',
            'periode_id' => 'required|exists:periodes_scolaires,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $notes = Note::with(['evaluation.matiere', 'evaluation.typeEvaluation'])
                ->where('eleve_id', $request->eleve_id)
                ->where('periode_id', $request->periode_id)
                ->where('statut', Note::STATUT_VALIDE)
                ->get()
                ->groupBy('evaluation.matiere.nom')
                ->map(function($group) {
                    return [
                        'matiere' => $group->first()->evaluation->matiere->nom,
                        'coefficient' => $group->first()->coefficient,
                        'notes' => $group->map(function($note) {
                            return [
                                'type' => $note->evaluation->typeEvaluation->nom,
                                'valeur' => $note->valeur,
                                'valeur_sur' => $note->valeur_sur,
                            ];
                        }),
                        'moyenne' => $group->avg('valeur'),
                        'moyenne_ponderee' => $group->sum(function($note) {
                            return $note->valeur * $note->coefficient;
                        }) / $group->sum('coefficient'),
                    ];
                });

            return response()->json([
                'success' => true,
                'notes' => $notes
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // 7. MÉTHODES D'EXPORT
    // ============================================

    /**
     * Exporter les notes en CSV
     */
    public function export(Request $request)
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Note::with(['eleve.personne', 'eleve.classeActuelle.section', 'eleve.classeActuelle.option', 'evaluation.matiere', 'evaluation.classe']);

        if ($etablissementId !== null) {
            $query->where('etablissement_id', $etablissementId);
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('eleve', function($q) use ($request) {
                $q->where('classe_actuelle_id', $request->classe_id);
            });
        }

        if ($request->filled('evaluation_id')) {
            $query->where('evaluation_id', $request->evaluation_id);
        }

        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        $notes = $query->orderBy('date_evaluation', 'desc')->get();

        $filename = 'notes-' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'w+');

        fputcsv($handle, [
            'ID',
            'Élève',
            'Matricule',
            'Classe',
            'Matière',
            'Évaluation',
            'Note',
            'Note max',
            'Coefficient',
            'Pourcentage',
            'Période',
            'Statut',
            'Remarque',
            'Date évaluation',
            'Date saisie',
        ]);

        foreach ($notes as $note) {
            $pourcentage = round(($note->valeur / $note->valeur_sur) * 100, 1);
            $classeNomComplet = $this->getClasseNomComplet($note->eleve->classeActuelle);
            
            fputcsv($handle, [
                $note->id,
                $note->eleve->personne->nom_complet ?? '',
                $note->eleve->matricule ?? '',
                $classeNomComplet,
                $note->evaluation->matiere->nom ?? '',
                $note->evaluation->titre ?? '',
                $note->valeur,
                $note->valeur_sur,
                $note->coefficient,
                $pourcentage . '%',
                $note->periode ? $this->getPeriodeLibelle($note->periode->periode) : '',
                $note->statut_libelle,
                $note->remarque,
                $note->date_evaluation?->format('d/m/Y'),
                $note->date_saisie?->format('d/m/Y H:i'),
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