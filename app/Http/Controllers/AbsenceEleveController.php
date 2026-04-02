<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Classe;
use App\Models\Cour;
use App\Models\Eleve;
use App\Models\Utilisateur;
use App\Notifications\AbsenceEleveNotification;
use App\Notifications\JustificatifSoumisNotification;
use App\Notifications\JustificatifTraiteNotification;
use App\Notifications\RetardEleveNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AbsenceEleveController extends Controller
{
    /**
 * Récupérer l'établissement de l'utilisateur connecté
 */
    private function getEtablissementId()
    {
        $user = Auth::user();
        
        // SUPER ADMIN voit tout
        if ($user && $user->role && $user->role->code_role === 'SUPER_ADMIN') {
            return null;
        }
        
        // Pour les autres utilisateurs, récupérer l'établissement via la personne
        return $user?->personne?->etablissement_id;
    }
    
    /**
     * Vérifier si un élève appartient à l'établissement de l'utilisateur
     */
    private function eleveAppartientEtablissement($eleveId): bool
    {
        $etablissementId = $this->getEtablissementId();
        
        // SUPER ADMIN: tout est permis
        if ($etablissementId === null) {
            return true;
        }
        
        $eleve = Eleve::with('inscription')->find($eleveId);
        
        return $eleve && $eleve->inscription && $eleve->inscription->etablissement_id == $etablissementId;
    }
    
    /**
     * Vérifier si une absence appartient à l'établissement de l'utilisateur
     */
    private function absenceAppartientEtablissement($absenceId): bool
    {
        $etablissementId = $this->getEtablissementId();
        
        // SUPER ADMIN: tout est permis
        if ($etablissementId === null) {
            return true;
        }
        
        $absence = Absence::with('eleve.inscription')->find($absenceId);
        
        return $absence && $absence->eleve && $absence->eleve->inscription && 
               $absence->eleve->inscription->etablissement_id == $etablissementId;
    }
    
    // ============================================
    // 1. MÉTHODES DE LISTE ET RECHERCHE
    // ============================================

    /**
     * Afficher la liste des absences avec filtres
     */
    public function index(Request $request): View
    {
        $etablissementId = $this->getEtablissementId();
        
        // ✅ Requête de base avec filtrage par établissement
        $query = Absence::with(['eleve.personne', 'eleve.classeActuelle', 'cours', 'validePar'])
            ->orderBy('date_absence', 'desc');
        
        // Filtrer par établissement (sauf SUPER ADMIN)
        if ($etablissementId !== null) {
            $query->whereHas('eleve.inscription', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }

        // ============ FILTRES ============
        if ($request->filled('date_debut')) {
            $query->whereDate('date_absence', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_absence', '<=', $request->date_fin);
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('eleve', function($q) use ($request) {
                $q->where('classe_actuelle_id', $request->classe_id);
            });
        }

        if ($request->filled('eleve_id')) {
            $query->where('eleve_id', $request->eleve_id);
        }

        if ($request->filled('statut_justification')) {
            $query->where('statut_justification', $request->statut_justification);
        }

        if ($request->filled('justifiee')) {
            $query->where('justifiee', $request->justifiee);
        }

        if ($request->filled('periode')) {
            $query->where('periode_journee', $request->periode);
        }

        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('eleve.personne', function($sub) use ($search) {
                    $sub->where('nom_complet', 'like', "%{$search}%");
                })
                ->orWhereHas('eleve', function($sub) use ($search) {
                    $sub->where('matricule', 'like', "%{$search}%");
                })
                ->orWhere('motif', 'like', "%{$search}%");
            });
        }

        // ============ STATISTIQUES (filtrées par établissement) ============
        $statsQuery = Absence::query();
        if ($etablissementId !== null) {
            $statsQuery->whereHas('eleve.inscription', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        
        $stats = [
            'total' => (clone $statsQuery)->count(),
            'non_justifiees' => (clone $statsQuery)->where('justifiee', false)->count(),
            'justifiees' => (clone $statsQuery)->where('justifiee', true)->count(),
            'en_attente' => (clone $statsQuery)->where('statut_justification', 'en_attente')->count(),
            'aujourd_hui' => (clone $statsQuery)->whereDate('date_absence', today())->count(),
            'cette_semaine' => (clone $statsQuery)->whereBetween('date_absence', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'ce_mois' => (clone $statsQuery)->whereMonth('date_absence', now()->month)->count(),
        ];

        // ============ DONNÉES POUR FILTRES (filtrées par établissement) ============
        $classesQuery = Classe::where('active', true);
        if ($etablissementId !== null) {
            $classesQuery->where('etablissement_id', $etablissementId);
        }
        $classes = $classesQuery->orderBy('nom')->get();
        
        $elevesQuery = Eleve::with('personne')->where('statut', 'actif');
        if ($etablissementId !== null) {
            $elevesQuery->whereHas('inscription', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        $eleves = $elevesQuery->orderBy('created_at', 'desc')->get();

        // ============ PAGINATION ============
        $absences = $query->paginate(20)->withQueryString();

        return view('components.absences-eleves.index', compact(
            'absences',
            'stats',
            'classes',
            'eleves'
        ));
    }

    /**
     * API: Statistiques pour les cartes
     */
    public function stats(): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Absence::query();
        if ($etablissementId !== null) {
            $query->whereHas('eleve.inscription', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        
        $stats = [
            'total' => (clone $query)->count(),
            'non_justifiees' => (clone $query)->where('justifiee', false)->count(),
            'justifiees' => (clone $query)->where('justifiee', true)->count(),
            'en_attente' => (clone $query)->where('statut_justification', 'en_attente')->count(),
            'aujourd_hui' => (clone $query)->whereDate('date_absence', today())->count(),
            'par_mois' => (clone $query)->select(
                DB::raw('DATE_FORMAT(date_absence, "%Y-%m") as mois'),
                DB::raw('count(*) as total')
            )
            ->groupBy('mois')
            ->orderBy('mois', 'desc')
            ->limit(6)
            ->get(),
        ];

        return response()->json($stats);
    }

    /**
     * Recherche d'absences pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = $request->get('q');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $absencesQuery = Absence::with(['eleve.personne', 'eleve.classeActuelle']);
        
        // Filtrer par établissement
        if ($etablissementId !== null) {
            $absencesQuery->whereHas('eleve.inscription', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        
        $absences = $absencesQuery
            ->whereHas('eleve.personne', function($q) use ($query) {
                $q->where('nom_complet', 'like', "%{$query}%");
            })
            ->orWhereHas('eleve', function($q) use ($query) {
                $q->where('matricule', 'like', "%{$query}%");
            })
            ->orWhere('motif', 'like', "%{$query}%")
            ->limit(20)
            ->get()
            ->map(function($absence) {
                return [
                    'id' => $absence->id,
                    'eleve' => $absence->eleve->personne->nom_complet ?? 'Inconnu',
                    'matricule' => $absence->eleve->matricule,
                    'classe' => $absence->eleve->classeActuelle->nom ?? 'N/A',
                    'date' => $absence->date_absence->format('d/m/Y'),
                    'periode' => $absence->periode_journee,
                    'statut' => $absence->justifiee ? 'Justifiée' : 'Non justifiée',
                ];
            });

        return response()->json($absences);
    }

    // ============================================
    // 2. MÉTHODES DE CRÉATION
    // ============================================

    /**
     * Formulaire de création
     */
    public function create(): View
    {
        $etablissementId = $this->getEtablissementId();
        
        $elevesQuery = Eleve::with('personne', 'classeActuelle')->where('statut', 'actif');
        if ($etablissementId !== null) {
            $elevesQuery->whereHas('inscription', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        $eleves = $elevesQuery->orderBy('created_at', 'desc')->get();

        $coursQuery = Cour::with(['classe', 'matiere', 'enseignant'])->where('statut', 'actif');
        if ($etablissementId !== null) {
            $coursQuery->whereHas('classe', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        $cours = $coursQuery->get();

        return view('components.absences-eleves.create', compact('eleves', 'cours'));
    }

    /**
     * Enregistrer une absence
     */
    public function store(Request $request): RedirectResponse
    {
        // ✅ Vérifier que l'élève appartient à l'établissement
        if (!$this->eleveAppartientEtablissement($request->eleve_id)) {
            return redirect()->back()
                ->with('error', 'Accès non autorisé à cet élève.')
                ->withInput();
        }
        
        $validator = Validator::make($request->all(), [
            'eleve_id' => 'required|exists:eleves,id',
            'cours_id' => 'nullable|exists:cours,id',
            'date_absence' => 'required|date',
            'periode_journee' => 'required|in:matin,apres-midi,journee',
            'motif' => 'nullable|string|max:500',
            'document_justificatif' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $data = $request->except('document_justificatif');
            $data['justifiee'] = false;
            $data['statut_justification'] = 'en_attente';
            $data['etablissement_id'] = $this->getEtablissementId();

            // Gestion du document justificatif
            if ($request->hasFile('document_justificatif')) {
                $path = $request->file('document_justificatif')
                    ->store('justificatifs/' . date('Y/m'), 'public');
                $data['document_justificatif'] = $path;
                $data['date_justification'] = now();
                $data['justifie_par'] = 'parent';
            }

            $absence = Absence::create($data);

            $eleve = Eleve::with('personne', 'parents.personne')->find($request->eleve_id);

            // 🔔 NOTIFICATION 1 : Aux parents
            if ($eleve->parents) {
                foreach ($eleve->parents as $parent) {
                    if ($parent->user) {
                        if ($request->periode_journee === 'journee') {
                            $parent->user->notify(new AbsenceEleveNotification($eleve, $absence));
                        } else {
                            $parent->user->notify(new RetardEleveNotification($eleve, $absence));
                        }
                    }
                }
            }

            // 🔔 NOTIFICATION 2 : Aux admins
            $admins = $this->getAdmins();
            foreach ($admins as $admin) {
                if ($request->periode_journee === 'journee') {
                    $admin->notify(new AbsenceEleveNotification($eleve, $absence));
                } else {
                    $admin->notify(new RetardEleveNotification($eleve, $absence));
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.absences-eleves.index')
                ->with('success', 'Absence enregistrée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur enregistrement absence', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Création multiple (pour les enseignants)
     */
    public function storeMultiple(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'absences' => 'required|array|min:1',
            'absences.*.eleve_id' => 'required|exists:eleves,id',
            'absences.*.cours_id' => 'nullable|exists:cours,id',
            'absences.*.date_absence' => 'required|date',
            'absences.*.periode_journee' => 'required|in:matin,apres-midi,journee',
            'absences.*.motif' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $created = [];
            $errors = [];

            foreach ($request->absences as $index => $data) {
                // ✅ Vérifier l'appartenance de chaque élève
                if (!$this->eleveAppartientEtablissement($data['eleve_id'])) {
                    $errors[] = "Ligne $index: Élève non autorisé";
                    continue;
                }
                
                try {
                    $data['justifiee'] = false;
                    $data['statut_justification'] = 'en_attente';
                    $data['etablissement_id'] = $this->getEtablissementId();

                    $absence = Absence::create($data);
                    $created[] = $absence;

                    $eleve = Eleve::with('personne', 'parents.personne')->find($data['eleve_id']);

                    // 🔔 NOTIFICATION aux parents
                    if ($eleve->parents) {
                        foreach ($eleve->parents as $parent) {
                            if ($parent->user) {
                                $parent->user->notify(new AbsenceEleveNotification($eleve, $absence));
                            }
                        }
                    }

                } catch (\Exception $e) {
                    $errors[] = "Ligne $index: " . $e->getMessage();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($created) . ' absence(s) enregistrée(s)',
                'created' => count($created),
                'errors' => $errors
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
    // 3. MÉTHODES DE GESTION DES JUSTIFICATIFS
    // ============================================

    /**
     * Formulaire de justification (pour les parents)
     */
    public function justifierForm($id): View
    {
        // ✅ Vérifier l'appartenance de l'absence
        if (!$this->absenceAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $absence = Absence::with('eleve.personne')->findOrFail($id);

        // Vérifier que le parent est bien lié à l'élève
        $user = Auth::user();
        
        $estParent = false;
        if ($user->parent) {
            $estParent = $user->parent->eleves->contains('id', $absence->eleve_id);
        }
        
        $estAdmin = $user->role && in_array($user->role->code_role, [
            'admin', 
            'direction', 
            'secretaire', 
            'censeur'
        ]);

        if (!$estParent && !$estAdmin) {
            abort(403, 'Accès non autorisé');
        }

        return view('components.absences-eleves.justifier', compact('absence'));
    }

    /**
     * Soumettre un justificatif (parent)
     */
    public function soumettreJustificatif(Request $request, $id): RedirectResponse
    {
        // ✅ Vérifier l'appartenance de l'absence
        if (!$this->absenceAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $absence = Absence::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'motif' => 'required|string|max:1000',
            'document_justificatif' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $path = $request->file('document_justificatif')
                ->store('justificatifs/' . date('Y/m'), 'public');

            $absence->update([
                'motif' => $request->motif,
                'document_justificatif' => $path,
                'date_justification' => now(),
                'justifie_par' => 'parent',
                'statut_justification' => 'en_attente',
            ]);

            $eleve = Eleve::with('personne')->find($absence->eleve_id);

            // 🔔 NOTIFICATION aux admins
            $admins = $this->getAdmins();
            foreach ($admins as $admin) {
                $admin->notify(new JustificatifSoumisNotification($absence, $eleve));
            }

            DB::commit();

            return redirect()
                ->route('parent.absences')
                ->with('success', 'Justificatif soumis avec succès. En attente de validation.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur soumission justificatif', [
                'absence_id' => $id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Valider un justificatif (admin)
     */
    public function validerJustificatif($id): RedirectResponse
    {
        // ✅ Vérifier l'appartenance de l'absence
        if (!$this->absenceAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        DB::beginTransaction();

        try {
            $absence = Absence::findOrFail($id);

            if ($absence->statut_justification !== 'en_attente') {
                return redirect()->back()
                    ->with('error', 'Ce justificatif a déjà été traité.');
            }

            $absence->update([
                'justifiee' => true,
                'statut_justification' => 'valide',
                'valide_par' => Auth::id(),
                'date_traitement' => now(),
            ]);

            $eleve = Eleve::with('personne', 'parents.personne')->find($absence->eleve_id);

            // 🔔 NOTIFICATION aux parents
            if ($eleve->parents) {
                foreach ($eleve->parents as $parent) {
                    if ($parent->user) {
                        $parent->user->notify(new JustificatifTraiteNotification($absence, $eleve, 'valide'));
                    }
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.absences-eleves.index')
                ->with('success', 'Justificatif validé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Refuser un justificatif (admin)
     */
    public function refuserJustificatif(Request $request, $id): RedirectResponse
    {
        // ✅ Vérifier l'appartenance de l'absence
        if (!$this->absenceAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $validator = Validator::make($request->all(), [
            'motif_refus' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $absence = Absence::findOrFail($id);

            if ($absence->statut_justification !== 'en_attente') {
                return redirect()->back()
                    ->with('error', 'Ce justificatif a déjà été traité.');
            }

            $absence->update([
                'justifiee' => false,
                'statut_justification' => 'refuse',
                'motif_refus' => $request->motif_refus,
                'valide_par' => Auth::id(),
                'date_traitement' => now(),
            ]);

            $eleve = Eleve::with('personne', 'parents.personne')->find($absence->eleve_id);

            // 🔔 NOTIFICATION aux parents
            if ($eleve->parents) {
                foreach ($eleve->parents as $parent) {
                    if ($parent->user) {
                        $parent->user->notify(new JustificatifTraiteNotification($absence, $eleve, 'refuse'));
                    }
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.absences-eleves.index')
                ->with('success', 'Justificatif refusé.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    // ============================================
    // 4. MÉTHODES DE MODIFICATION
    // ============================================

    /**
     * Formulaire d'édition
     */
    public function edit($id): View
    {
        // ✅ Vérifier l'appartenance de l'absence
        if (!$this->absenceAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $etablissementId = $this->getEtablissementId();
        
        $absence = Absence::with('eleve.personne')->findOrFail($id);
        
        $elevesQuery = Eleve::with('personne')->where('statut', 'actif');
        if ($etablissementId !== null) {
            $elevesQuery->whereHas('inscription', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        $eleves = $elevesQuery->get();
        
        $coursQuery = Cour::with(['classe', 'matiere'])->where('statut', 'actif');
        if ($etablissementId !== null) {
            $coursQuery->whereHas('classe', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        $cours = $coursQuery->get();

        return view('components.absences-eleves.edit', compact('absence', 'eleves', 'cours'));
    }

    /**
     * Mettre à jour une absence
     */
    public function update(Request $request, $id): RedirectResponse
    {
        // ✅ Vérifier l'appartenance de l'absence
        if (!$this->absenceAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $absence = Absence::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'eleve_id' => 'required|exists:eleves,id',
            'cours_id' => 'nullable|exists:cours,id',
            'date_absence' => 'required|date',
            'periode_journee' => 'required|in:matin,apres-midi,journee',
            'motif' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $absence->update($request->all());

            DB::commit();

            return redirect()
                ->route('admin.absences-eleves.index')
                ->with('success', 'Absence mise à jour.');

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
    public function updateSpeed(Absence $absence, Request $request): JsonResponse
    {
        // ✅ Vérifier l'appartenance de l'absence
        if (!$this->absenceAppartientEtablissement($absence->id)) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'justifiee' => 'sometimes|boolean',
            'statut_justification' => 'sometimes|in:en_attente,valide,refuse',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Données invalides'
            ], 422);
        }

        DB::beginTransaction();

        try {
            foreach ($request->all() as $key => $value) {
                if (in_array($key, ['justifiee', 'statut_justification'])) {
                    $absence->update([$key => $value]);
                }
            }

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
    // 5. MÉTHODES D'AFFICHAGE
    // ============================================

    /**
     * Voir les détails d'une absence
     */
    public function show($id): JsonResponse
    {
        // ✅ Vérifier l'appartenance de l'absence
        if (!$this->absenceAppartientEtablissement($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        try {
            $absence = Absence::with([
                'eleve.personne',
                'eleve.classeActuelle',
                'cours.matiere',
                'cours.enseignant',
                'validePar.personne'
            ])->findOrFail($id);

            return response()->json([
                'success' => true,
                'absence' => [
                    'id' => $absence->id,
                    'eleve' => $absence->eleve->personne->nom_complet ?? 'Inconnu',
                    'matricule' => $absence->eleve->matricule,
                    'classe' => $absence->eleve->classeActuelle->nom ?? 'N/A',
                    'date' => $absence->date_absence->format('d/m/Y'),
                    'periode' => $absence->periode_journee,
                    'cours' => $absence->cours ? $absence->cours->matiere->nom : 'Non spécifié',
                    'motif' => $absence->motif,
                    'justifiee' => $absence->justifiee ? 'Oui' : 'Non',
                    'statut_justification' => $absence->statut_justification,
                    'document' => $absence->document_justificatif ? Storage::url($absence->document_justificatif) : null,
                    'date_justification' => $absence->date_justification?->format('d/m/Y H:i'),
                    'justifie_par' => $absence->justifie_par,
                    'motif_refus' => $absence->motif_refus,
                    'valide_par' => $absence->validePar?->personne?->nom_complet,
                    'date_traitement' => $absence->date_traitement?->format('d/m/Y H:i'),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Télécharger un justificatif
     */
    public function telechargerJustificatif($id)
    {
        // ✅ Vérifier l'appartenance de l'absence
        if (!$this->absenceAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $absence = Absence::findOrFail($id);

        if (!$absence->document_justificatif) {
            abort(404, 'Aucun document trouvé');
        }

        $path = storage_path('app/public/' . $absence->document_justificatif);

        if (!file_exists($path)) {
            abort(404, 'Fichier non trouvé');
        }

        return response()->download($path, 'justificatif_' . $absence->eleve_id . '_' . $absence->date_absence->format('Ymd') . '.pdf');
    }

    // ============================================
    // 6. MÉTHODES DE SUPPRESSION
    // ============================================

    /**
     * Supprimer une absence
     */
    public function delete($id): RedirectResponse
    {
        // ✅ Vérifier l'appartenance de l'absence
        if (!$this->absenceAppartientEtablissement($id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $absence = Absence::findOrFail($id);

        DB::beginTransaction();

        try {
            if ($absence->document_justificatif) {
                Storage::disk('public')->delete($absence->document_justificatif);
            }

            $absence->delete();

            DB::commit();

            return redirect()
                ->route('admin.absences-eleves.index')
                ->with('success', 'Absence supprimée.');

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

        DB::beginTransaction();

        try {
            $deleted = 0;
            foreach ($ids as $id) {
                // ✅ Vérifier l'appartenance de chaque absence
                if (!$this->absenceAppartientEtablissement($id)) {
                    continue;
                }
                
                $absence = Absence::find($id);
                if ($absence) {
                    if ($absence->document_justificatif) {
                        Storage::disk('public')->delete($absence->document_justificatif);
                    }
                    $absence->delete();
                    $deleted++;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $deleted . ' absence(s) supprimée(s)'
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
    // 7. MÉTHODES POUR LES PARENTS
    // ============================================

    /**
     * Afficher les absences pour un parent connecté
     */
    public function parentIndex(): View
    {
        $user = Auth::user();

        if (!$user->parent) {
            abort(403, 'Accès non autorisé');
        }

        $eleveIds = $user->parent->eleves->pluck('id');

        $absences = Absence::with(['eleve.personne', 'eleve.classeActuelle'])
            ->whereIn('eleve_id', $eleveIds)
            ->orderBy('date_absence', 'desc')
            ->paginate(20);

        return view('components.parent.absences', compact('absences'));
    }

    // ============================================
    // 8. MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Récupérer les admins pour les notifications (filtrés par établissement)
     */
    private function getAdmins()
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Utilisateur::whereHas('role', function($q) {
            $q->whereIn('code_role', ['admin', 'direction', 'secretaire', 'censeur']);
        });
        
        // Filtrer par établissement sauf SUPER ADMIN
        if ($etablissementId !== null) {
            $query->whereHas('personne', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }
        
        return $query->get();
    }

    /**
     * Récupérer les absences pour un élève (API)
     */
    public function getForEleve($eleveId): JsonResponse
    {
        // ✅ Vérifier l'appartenance de l'élève
        if (!$this->eleveAppartientEtablissement($eleveId)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        $absences = Absence::where('eleve_id', $eleveId)
            ->orderBy('date_absence', 'desc')
            ->limit(10)
            ->get()
            ->map(function($absence) {
                return [
                    'id' => $absence->id,
                    'date' => $absence->date_absence->format('d/m/Y'),
                    'periode' => $absence->periode_journee,
                    'justifiee' => $absence->justifiee,
                    'statut' => $absence->statut_justification,
                ];
            });

        return response()->json($absences);
    }

    /**
     * Exporter les absences (CSV)
     */
    public function export(Request $request)
    {
        $etablissementId = $this->getEtablissementId();
        
        $query = Absence::with(['eleve.personne', 'eleve.classeActuelle']);
        
        // Filtrer par établissement
        if ($etablissementId !== null) {
            $query->whereHas('eleve.inscription', function($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_absence', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_absence', '<=', $request->date_fin);
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('eleve', function($q) use ($request) {
                $q->where('classe_actuelle_id', $request->classe_id);
            });
        }

        $absences = $query->orderBy('date_absence', 'desc')->get();

        $filename = 'absences_' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'w+');

        fputcsv($handle, [
            'Date',
            'Élève',
            'Matricule',
            'Classe',
            'Période',
            'Justifiée',
            'Statut',
            'Motif'
        ]);

        foreach ($absences as $absence) {
            fputcsv($handle, [
                $absence->date_absence->format('d/m/Y'),
                $absence->eleve->personne->nom_complet ?? '',
                $absence->eleve->matricule ?? '',
                $absence->eleve->classeActuelle->nom ?? '',
                $absence->periode_journee,
                $absence->justifiee ? 'Oui' : 'Non',
                $absence->statut_justification,
                $absence->motif ?? '',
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