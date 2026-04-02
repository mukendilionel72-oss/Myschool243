<?php
// app/Http/Controllers/EnseignantAbsenceController.php

namespace App\Http\Controllers;

use App\Models\AnneesScolaire;
use App\Models\Enseignant;
use App\Models\EnseignantAbsence;
use App\Models\PeriodesScolaire;
use App\Models\Utilisateur;
use App\Notifications\AbsenceEnseignantNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class EnseignantAbsenceController extends Controller
{
    
    // ============================================
    // 1. MÉTHODES DE LISTE ET RECHERCHE
    // ============================================

    /**
     * Afficher la liste des absences des enseignants
     */
    public function index(Request $request): View
    {
        $query = EnseignantAbsence::with(['enseignant', 'remplacant', 'validePar', 'periode'])
            ->orderBy('date_absence', 'desc');

        // ============ FILTRES ============
        if ($request->filled('enseignant_id')) {
            $query->where('enseignant_id', $request->enseignant_id);
        }

        if ($request->filled('type_absence')) {
            $query->where('type_absence', $request->type_absence);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_absence', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_absence', '<=', $request->date_fin);
        }

        if ($request->filled('justifiee')) {
            $query->where('justifiee', $request->justifiee);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('retenue_salaire')) {
            $query->where('retenue_salaire', $request->retenue_salaire);
        }

        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('enseignant', function($sub) use ($search) {
                    $sub->where('nom_complet', 'like', "%{$search}%")
                         ->orWhere('matricule', 'like', "%{$search}%");
                })
                ->orWhere('motif', 'like', "%{$search}%");
            });
        }

        // ============ STATISTIQUES ============
        $stats = [
            'total' => EnseignantAbsence::count(),
            'absences' => EnseignantAbsence::where('type_absence', 'absence')->count(),
            'retards' => EnseignantAbsence::where('type_absence', 'retard')->count(),
            'conges_maladie' => EnseignantAbsence::where('type_absence', 'conge_maladie')->count(),
            'conges_autorises' => EnseignantAbsence::where('type_absence', 'conge_autorise')->count(),
            'justifiees' => EnseignantAbsence::where('justifiee', true)->count(),
            'non_justifiees' => EnseignantAbsence::where('justifiee', false)->count(),
            'en_attente' => EnseignantAbsence::where('statut', 'brouillon')->count(),
            'validees' => EnseignantAbsence::where('statut', 'valide')->count(),
            'aujourd_hui' => EnseignantAbsence::whereDate('date_absence', today())->count(),
            'ce_mois' => EnseignantAbsence::whereMonth('date_absence', now()->month)
                ->whereYear('date_absence', now()->year)
                ->count(),
        ];

        // ============ PAGINATION ============
        $absences = $query->paginate(15)->withQueryString();

        // ============ DONNÉES POUR FILTRES ============
        $enseignants = Enseignant::where('statut', 'actif')
            ->orderBy('nom_complet')
            ->get();

        $typesAbsence = [
            'absence' => 'Absence',
            'retard' => 'Retard',
            'sortie_anticipee' => 'Sortie anticipée',
            'conge_maladie' => 'Congé maladie',
            'conge_autorise' => 'Congé autorisé',
        ];

        return view('components.absences-enseignants.index', compact(
            'absences',
            'stats',
            'enseignants',
            'typesAbsence'
        ));
    }

    /**
     * Statistiques pour les cartes (API)
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total' => EnseignantAbsence::count(),
            'par_type' => [
                'absence' => EnseignantAbsence::where('type_absence', 'absence')->count(),
                'retard' => EnseignantAbsence::where('type_absence', 'retard')->count(),
                'conge_maladie' => EnseignantAbsence::where('type_absence', 'conge_maladie')->count(),
                'conge_autorise' => EnseignantAbsence::where('type_absence', 'conge_autorise')->count(),
            ],
            'par_mois' => EnseignantAbsence::select(
                DB::raw('DATE_FORMAT(date_absence, "%Y-%m") as mois'),
                DB::raw('count(*) as total')
            )
            ->groupBy('mois')
            ->orderBy('mois', 'desc')
            ->limit(6)
            ->get(),
            'impact_salarial' => [
                'total_retenu' => EnseignantAbsence::where('retenue_salaire', true)->sum('montant_retenu'),
                'nb_retenues' => EnseignantAbsence::where('retenue_salaire', true)->count(),
            ],
        ];

        return response()->json($stats);
    }

    /**
     * Recherche d'absences pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $absences = EnseignantAbsence::with(['enseignant'])
            ->whereHas('enseignant', function($q) use ($query) {
                $q->where('nom_complet', 'like', "%{$query}%")
                  ->orWhere('matricule', 'like', "%{$query}%");
            })
            ->orWhere('motif', 'like', "%{$query}%")
            ->limit(20)
            ->orderBy('date_absence', 'desc')
            ->get()
            ->map(function($absence) {
                return [
                    'id' => $absence->id,
                    'text' => $absence->enseignant->nom_complet . ' - ' . $absence->date_absence->format('d/m/Y'),
                    'enseignant' => $absence->enseignant->nom_complet,
                    'matricule' => $absence->enseignant->matricule,
                    'date' => $absence->date_absence->format('d/m/Y'),
                    'type' => $absence->type_absence,
                    'type_libelle' => $this->getTypeLibelle($absence->type_absence),
                    'justifiee' => $absence->justifiee ? 'Oui' : 'Non',
                    'statut' => $absence->statut,
                ];
            });

        return response()->json($absences);
    }

    /**
     * Obtenir le libellé du type d'absence
     */
    private function getTypeLibelle($type): string
    {
        return match($type) {
            'absence' => 'Absence',
            'retard' => 'Retard',
            'sortie_anticipee' => 'Sortie anticipée',
            'conge_maladie' => 'Congé maladie',
            'conge_autorise' => 'Congé autorisé',
            default => 'Inconnu',
        };
    }

    /**
     * Obtenir la couleur du type d'absence
     */
    private function getTypeCouleur($type): string
    {
        return match($type) {
            'absence' => 'danger',
            'retard' => 'warning',
            'sortie_anticipee' => 'info',
            'conge_maladie' => 'secondary',
            'conge_autorise' => 'success',
            default => 'primary',
        };
    }

    // ============================================
    // 2. MÉTHODES DE CRÉATION
    // ============================================

    /**
     * Formulaire de création
     */
    public function create(): View
    {
        $enseignants = Enseignant::where('statut', 'actif')
            ->orderBy('nom_complet')
            ->get();

        $anneeEnCours = AnneesScolaire::where('statut', 'en_cours')->first();
        $periodes = PeriodesScolaire::where('annee_scolaire_id', $anneeEnCours->id ?? 0)
            ->orderBy('date_debut')
            ->get();

        $typesAbsence = [
            'absence' => 'Absence',
            'retard' => 'Retard',
            'sortie_anticipee' => 'Sortie anticipée',
            'conge_maladie' => 'Congé maladie',
            'conge_autorise' => 'Congé autorisé',
        ];

        return view('components.absences-enseignants.create', compact(
            'enseignants',
            'periodes',
            'typesAbsence'
        ));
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
     * Enregistrer une absence
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'enseignant_id' => 'required|exists:enseignants,id',
            'type_absence' => 'required|in:absence,retard,sortie_anticipee,conge_maladie,conge_autorise',
            'date_absence' => 'required|date',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i|after:heure_debut',
            'duree_heures' => 'nullable|numeric|min:0',
            'motif' => 'nullable|string|max:1000',
            'document_justificatif_url' => 'nullable|url',
            'cours_ids' => 'nullable|json',
            'retenue_salaire' => 'boolean',
            'montant_retenu' => 'nullable|numeric|min:0',
            'devise_id' => 'required|exists:devises,id',
            'pourcentage_retenu' => 'nullable|numeric|min:0|max:100',
            'remplacement_assure' => 'boolean',
            'remplacant_id' => 'nullable|exists:enseignants,id',
            'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
            'periode_id' => 'nullable|exists:periodes_scolaires,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $data = $request->all();
            $data['saisie_par'] = Auth::id();
            $data['statut'] = 'brouillon';

            // Calcul automatique de la durée si non fournie
            if (empty($data['duree_heures']) && !empty($data['heure_debut']) && !empty($data['heure_fin'])) {
                $debut = \Carbon\Carbon::parse($data['heure_debut']);
                $fin = \Carbon\Carbon::parse($data['heure_fin']);
                $data['duree_heures'] = $debut->diffInHours($fin) + ($debut->diffInMinutes($fin) % 60) / 60;
            }

            $absence = EnseignantAbsence::create($data);

            // 🔔 NOTIFICATION : Aux admins
            $admins = $this->getAdmins();
            foreach ($admins as $admin) {
                $admin->notify(new AbsenceEnseignantNotification($absence->enseignant, $absence));
            }

            DB::commit();

            Log::info('Absence enseignant créée', [
                'absence_id' => $absence->id,
                'enseignant_id' => $absence->enseignant_id
            ]);

            return redirect()
                ->route('admin.absences-enseignants.index')
                ->with('success', 'Absence enregistrée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création absence enseignant', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Création multiple
     */
    public function storeMultiple(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'absences' => 'required|array|min:1',
            'absences.*.enseignant_id' => 'required|exists:enseignants,id',
            'absences.*.type_absence' => 'required|in:absence,retard,sortie_anticipee,conge_maladie,conge_autorise',
            'absences.*.date_absence' => 'required|date',
            'absences.*.heure_debut' => 'nullable|date_format:H:i',
            'absences.*.heure_fin' => 'nullable|date_format:H:i|after:absences.*.heure_debut',
            'absences.*.motif' => 'nullable|string',
            'absences.*.annee_scolaire_id' => 'required|exists:annees_scolaires,id',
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
                try {
                    $data['saisie_par'] = Auth::id();
                    $data['statut'] = 'brouillon';

                    $absence = EnseignantAbsence::create($data);
                    $created[] = $absence;

                    // 🔔 NOTIFICATION : Pour chaque absence créée
                    $admins = $this->getAdmins();
                    foreach ($admins as $admin) {
                        $admin->notify(new AbsenceEnseignantNotification($absence->enseignant, $absence));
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
    // 3. MÉTHODES DE MODIFICATION ET VALIDATION
    // ============================================

    /**
     * Formulaire d'édition
     */
    public function edit($id): View
    {
        $absence = EnseignantAbsence::with(['enseignant', 'remplacant'])->findOrFail($id);
        
        $enseignants = Enseignant::where('statut', 'actif')
            ->orderBy('nom_complet')
            ->get();

        $remplacants = Enseignant::where('statut', 'actif')
            ->where('id', '!=', $absence->enseignant_id)
            ->orderBy('nom_complet')
            ->get();

        $anneeEnCours = AnneesScolaire::where('statut', 'en_cours')->first();
        $periodes = PeriodesScolaire::where('annee_scolaire_id', $anneeEnCours->id ?? 0)
            ->orderBy('date_debut')
            ->get();

        $typesAbsence = [
            'absence' => 'Absence',
            'retard' => 'Retard',
            'sortie_anticipee' => 'Sortie anticipée',
            'conge_maladie' => 'Congé maladie',
            'conge_autorise' => 'Congé autorisé',
        ];

        return view('components.absences-enseignants.edit', compact(
            'absence',
            'enseignants',
            'remplacants',
            'periodes',
            'typesAbsence'
        ));
    }

    /**
     * Mettre à jour une absence
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $absence = EnseignantAbsence::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'type_absence' => 'sometimes|in:absence,retard,sortie_anticipee,conge_maladie,conge_autorise',
            'date_absence' => 'sometimes|date',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i|after:heure_debut',
            'duree_heures' => 'nullable|numeric|min:0',
            'motif' => 'nullable|string|max:1000',
            'justifiee' => 'boolean',
            'retenue_salaire' => 'boolean',
            'montant_retenu' => 'nullable|numeric|min:0',
            'pourcentage_retenu' => 'nullable|numeric|min:0|max:100',
            'remplacement_assure' => 'boolean',
            'remplacant_id' => 'nullable|exists:enseignants,id',
            'statut' => 'sometimes|in:brouillon,valide,annule',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $oldJustifiee = $absence->justifiee;
            $absence->update($request->all());

            // 🔔 NOTIFICATION : Si la justification change
            if ($oldJustifiee != $absence->justifiee && $absence->justifiee) {
                $admins = $this->getAdmins();
                foreach ($admins as $admin) {
                    $admin->notify(new AbsenceEnseignantNotification($absence->enseignant, $absence));
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.absences-enseignants.index')
                ->with('success', 'Absence mise à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Valider une absence
     */
    public function valider($id): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $absence = EnseignantAbsence::findOrFail($id);
            $absence->update([
                'statut' => 'valide',
                'valide_par' => Auth::id(),
                'date_validation' => now(),
            ]);

            // 🔔 NOTIFICATION : Validation
            $admins = $this->getAdmins();
            foreach ($admins as $admin) {
                $admin->notify(new AbsenceEnseignantNotification($absence->enseignant, $absence));
            }

            DB::commit();

            return redirect()
                ->route('admin.absences-enseignants.index')
                ->with('success', 'Absence validée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Annuler une absence
     */
    public function annuler($id): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $absence = EnseignantAbsence::findOrFail($id);
            $absence->update(['statut' => 'annule']);

            DB::commit();

            return redirect()
                ->route('admin.absences-enseignants.index')
                ->with('success', 'Absence annulée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Mise à jour rapide (AJAX)
     */
    public function updateSpeed(EnseignantAbsence $absence, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'justifiee' => 'sometimes|boolean',
            'retenue_salaire' => 'sometimes|boolean',
            'statut' => 'sometimes|in:brouillon,valide,annule',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Données invalides'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $oldJustifiee = $absence->justifiee;
            
            foreach ($request->all() as $key => $value) {
                if (in_array($key, ['justifiee', 'retenue_salaire', 'statut'])) {
                    $absence->update([$key => $value]);
                }
            }

            // 🔔 NOTIFICATION : Si la justification change
            if ($oldJustifiee != $absence->justifiee && $absence->justifiee) {
                $admins = $this->getAdmins();
                foreach ($admins as $admin) {
                    $admin->notify(new AbsenceEnseignantNotification($absence->enseignant, $absence));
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
    // 4. MÉTHODES D'AFFICHAGE
    // ============================================

    /**
     * Voir les détails d'une absence
     */
    public function show($id): JsonResponse
    {
        try {
            $absence = EnseignantAbsence::with([
                'enseignant',
                'remplacant',
                'validePar',
                'periode',
                'devise'
            ])->findOrFail($id);

            return response()->json([
                'success' => true,
                'absence' => [
                    'id' => $absence->id,
                    'enseignant' => $absence->enseignant->nom_complet,
                    'matricule' => $absence->enseignant->matricule,
                    'type' => $absence->type_absence,
                    'type_libelle' => $this->getTypeLibelle($absence->type_absence),
                    'type_couleur' => $this->getTypeCouleur($absence->type_absence),
                    'date' => $absence->date_absence->format('d/m/Y'),
                    'heure_debut' => $absence->heure_debut,
                    'heure_fin' => $absence->heure_fin,
                    'duree' => $absence->duree_heures ? $absence->duree_heures . ' h' : null,
                    'motif' => $absence->motif,
                    'justifiee' => $absence->justifiee ? 'Oui' : 'Non',
                    'document' => $absence->document_justificatif_url,
                    'retenue_salaire' => $absence->retenue_salaire ? 'Oui' : 'Non',
                    'montant_retenu' => $absence->montant_retenu ? number_format($absence->montant_retenu, 0, ',', ' ') . ' ' . ($absence->devise->code ?? 'CDF') : null,
                    'remplacement' => $absence->remplacement_assure ? 'Assuré' : 'Non',
                    'remplacant' => $absence->remplacant->nom_complet ?? null,
                    'statut' => $absence->statut,
                    'date_saisie' => $absence->date_saisie?->format('d/m/Y H:i'),
                    'date_validation' => $absence->date_validation?->format('d/m/Y H:i'),
                    'valide_par' => $absence->validePar?->name,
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
     * Supprimer une absence
     */
    public function delete($id): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $absence = EnseignantAbsence::findOrFail($id);
            $absence->delete();

            DB::commit();

            return redirect()
                ->route('admin.absences-enseignants.index')
                ->with('success', 'Absence supprimée avec succès!');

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
            $deleted = EnseignantAbsence::whereIn('id', $ids)->delete();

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
    // 6. MÉTHODES DE RAPPORTS
    // ============================================

    /**
     * Rapport des absences par enseignant
     */
    public function rapportParEnseignant(Request $request): View
    {
        $enseignantId = $request->get('enseignant_id');
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->format('Y-m-d'));
        $dateFin = $request->get('date_fin', now()->endOfMonth()->format('Y-m-d'));

        $enseignant = Enseignant::findOrFail($enseignantId);

        $absences = EnseignantAbsence::where('enseignant_id', $enseignantId)
            ->whereBetween('date_absence', [$dateDebut, $dateFin])
            ->orderBy('date_absence')
            ->get();

        $stats = [
            'total' => $absences->count(),
            'justifiees' => $absences->where('justifiee', true)->count(),
            'non_justifiees' => $absences->where('justifiee', false)->count(),
            'total_heures' => $absences->sum('duree_heures'),
            'retenues' => $absences->where('retenue_salaire', true)->sum('montant_retenu'),
        ];

        return view('components.absences-enseignants.rapport-enseignant', compact(
            'enseignant',
            'absences',
            'stats',
            'dateDebut',
            'dateFin'
        ));
    }

    /**
     * Rapport global des absences
     */
    public function rapportGlobal(Request $request): View
    {
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->format('Y-m-d'));
        $dateFin = $request->get('date_fin', now()->endOfMonth()->format('Y-m-d'));

        $absences = EnseignantAbsence::with('enseignant')
            ->whereBetween('date_absence', [$dateDebut, $dateFin])
            ->orderBy('date_absence', 'desc')
            ->get();

        $stats = [
            'total' => $absences->count(),
            'par_type' => $absences->groupBy('type_absence')->map->count(),
            'justifiees' => $absences->where('justifiee', true)->count(),
            'non_justifiees' => $absences->where('justifiee', false)->count(),
            'total_heures' => $absences->sum('duree_heures'),
            'retenues' => $absences->where('retenue_salaire', true)->sum('montant_retenu'),
            'top_enseignants' => $absences->groupBy('enseignant_id')
                ->map(function($g) {
                    return [
                        'nom' => $g->first()->enseignant->nom_complet,
                        'total' => $g->count(),
                        'heures' => $g->sum('duree_heures')
                    ];
                })
                ->sortByDesc('total')
                ->take(5)
                ->values(),
        ];

        return view('components.absences-enseignants.rapport-global', compact(
            'absences',
            'stats',
            'dateDebut',
            'dateFin'
        ));
    }

    // ============================================
    // 7. MÉTHODES D'EXPORT
    // ============================================

    /**
     * Exporter les absences en CSV
     */
    public function export(Request $request)
    {
        $query = EnseignantAbsence::with(['enseignant', 'remplacant']);

        if ($request->filled('date_debut')) {
            $query->whereDate('date_absence', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_absence', '<=', $request->date_fin);
        }

        if ($request->filled('enseignant_id')) {
            $query->where('enseignant_id', $request->enseignant_id);
        }

        $absences = $query->orderBy('date_absence', 'desc')->get();

        $filename = 'absences-enseignants-' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'w+');

        // En-têtes CSV
        fputcsv($handle, [
            'ID',
            'Enseignant',
            'Matricule',
            'Type',
            'Date',
            'Heure début',
            'Heure fin',
            'Durée (h)',
            'Justifiée',
            'Retenue salaire',
            'Montant retenu',
            'Remplacement',
            'Remplaçant',
            'Motif',
            'Statut',
        ]);

        foreach ($absences as $absence) {
            fputcsv($handle, [
                $absence->id,
                $absence->enseignant->nom_complet,
                $absence->enseignant->matricule,
                $this->getTypeLibelle($absence->type_absence),
                $absence->date_absence->format('d/m/Y'),
                $absence->heure_debut,
                $absence->heure_fin,
                $absence->duree_heures,
                $absence->justifiee ? 'Oui' : 'Non',
                $absence->retenue_salaire ? 'Oui' : 'Non',
                $absence->montant_retenu,
                $absence->remplacement_assure ? 'Oui' : 'Non',
                $absence->remplacant->nom_complet ?? '',
                $absence->motif,
                $absence->statut,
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