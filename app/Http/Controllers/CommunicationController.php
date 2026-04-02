<?php
// app/Http/Controllers/CommunicationController.php

namespace App\Http\Controllers;

use App\Models\Communication;
use App\Models\Classe;
use App\Models\Utilisateur;
use App\Models\Eleve;

use App\Notifications\AnnonceGeneraleNotification;
use App\Notifications\AnnonceClasseNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class CommunicationController extends Controller
{
    
    // ============================================
    // 1. MÉTHODES DE LISTE ET RECHERCHE
    // ============================================

    /**
     * Afficher la liste des communications
     */
    public function index(Request $request): View
    {
        $query = Communication::orderBy('date_envoi', 'desc');

        // ============ FILTRES ============
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('destinataire_type')) {
            $query->where('destinataire_type', $request->destinataire_type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_envoi', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_envoi', '<=', $request->date_fin);
        }

        // ============ RECHERCHE ============
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('contenu', 'like', "%{$search}%");
            });
        }

        // ============ STATISTIQUES ============
        $stats = [
            'total' => Communication::count(),
            'brouillons' => Communication::where('statut', 'brouillon')->count(),
            'envoyes' => Communication::where('statut', 'envoye')->count(),
            'annules' => Communication::where('statut', 'annule')->count(),
            'information' => Communication::where('type', 'information')->count(),
            'urgence' => Communication::where('type', 'urgence')->count(),
            'rappel' => Communication::where('type', 'rappel')->count(),
            'annonce' => Communication::where('type', 'annonce')->count(),
            'ce_mois' => Communication::whereMonth('date_envoi', now()->month)
                ->whereYear('date_envoi', now()->year)
                ->count(),
        ];

        // ============ DONNÉES POUR FILTRES ============
        $classes = Classe::where('active', true)->orderBy('nom')->get();
        $types = [
            'information' => 'Information',
            'urgence' => 'Urgence',
            'rappel' => 'Rappel',
            'annonce' => 'Annonce',
        ];
        $destinataires = [
            'tous' => 'Tous',
            'eleves' => 'Élèves',
            'parents' => 'Parents',
            'enseignants' => 'Enseignants',
            'classe' => 'Classe spécifique',
            'individuel' => 'Individuel',
        ];

        // ============ PAGINATION ============
        $communications = $query->paginate(15)->withQueryString();

        return view('components.communications.index', compact(
            'communications',
            'stats',
            'classes',
            'types',
            'destinataires'
        ));
    }

    /**
     * API: Statistiques pour les cartes
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total' => Communication::count(),
            'par_type' => [
                'information' => Communication::where('type', 'information')->count(),
                'urgence' => Communication::where('type', 'urgence')->count(),
                'rappel' => Communication::where('type', 'rappel')->count(),
                'annonce' => Communication::where('type', 'annonce')->count(),
            ],
            'par_statut' => [
                'brouillon' => Communication::where('statut', 'brouillon')->count(),
                'envoye' => Communication::where('statut', 'envoye')->count(),
                'annule' => Communication::where('statut', 'annule')->count(),
            ],
            'par_mois' => Communication::select(
                DB::raw('DATE_FORMAT(date_envoi, "%Y-%m") as mois'),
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
     * Recherche de communications pour autocomplétion
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $communications = Communication::where('titre', 'like', "%{$query}%")
            ->orWhere('contenu', 'like', "%{$query}%")
            ->limit(20)
            ->orderBy('date_envoi', 'desc')
            ->get()
            ->map(function($com) {
                return [
                    'id' => $com->id,
                    'text' => $com->titre . ' (' . $com->date_envoi->format('d/m/Y') . ')',
                    'titre' => $com->titre,
                    'type' => $com->type,
                    'destinataire' => $com->destinataire_type,
                    'date' => $com->date_envoi->format('d/m/Y'),
                    'statut' => $com->statut,
                ];
            });

        return response()->json($communications);
    }

    // ============================================
    // 2. MÉTHODES DE CRÉATION
    // ============================================

    /**
     * Formulaire de création
     */
    public function create(): View
    {
        $classes = Classe::where('active', true)->orderBy('nom')->get();
        $types = [
            'information' => 'Information',
            'urgence' => 'Urgence',
            'rappel' => 'Rappel',
            'annonce' => 'Annonce',
        ];
        $destinataires = [
            'tous' => 'Tous (parents, élèves, enseignants)',
            'eleves' => 'Tous les élèves',
            'parents' => 'Tous les parents',
            'enseignants' => 'Tous les enseignants',
            'classe' => 'Une classe spécifique',
            'individuel' => 'Une personne spécifique',
        ];

        return view('components.communications.create', compact('classes', 'types', 'destinataires'));
    }

    /**
     * Récupérer les destinataires pour les notifications
     */
    private function getDestinataires(string $type, ?int $classeId = null, ?int $personneId = null)
    {
        $destinataires = collect();

        switch ($type) {
            case 'tous':
                // Tous les utilisateurs
                $destinataires = Utilisateur::where('actif', true)->get();
                break;

            case 'eleves':
                // Tous les élèves (via leurs comptes)
                $destinataires = Utilisateur::whereHas('eleve')
                    ->where('actif', true)
                    ->get();
                break;

            case 'parents':
                // Tous les parents
                $destinataires = Utilisateur::whereHas('parent')
                    ->where('actif', true)
                    ->get();
                break;

            case 'enseignants':
                // Tous les enseignants
                $destinataires = Utilisateur::whereHas('enseignant')
                    ->where('actif', true)
                    ->get();
                break;

            case 'classe':
                // Élèves d'une classe spécifique + leurs parents
                if ($classeId) {
                    $eleves = Eleve::where('classe_actuelle_id', $classeId)
                        ->where('statut', 'actif')
                        ->with('parents.user')
                        ->get();

                    foreach ($eleves as $eleve) {
                        if ($eleve->user) {
                            $destinataires->push($eleve->user);
                        }
                        foreach ($eleve->parents as $parent) {
                            if ($parent->user) {
                                $destinataires->push($parent->user);
                            }
                        }
                    }
                }
                break;

            case 'individuel':
                // Personne spécifique
                if ($personneId) {
                    $destinataires = Utilisateur::where('personne_id', $personneId)
                        ->where('actif', true)
                        ->get();
                }
                break;
        }

        return $destinataires->unique('id');
    }

    /**
     * Enregistrer et envoyer une communication
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:200',
            'contenu' => 'required|string',
            'type' => 'required|in:information,urgence,rappel,annonce',
            'destinataire_type' => 'required|in:tous,eleves,parents,enseignants,classe,individuel',
            'classe_id' => 'required_if:destinataire_type,classe|nullable|exists:classes,id',
            'personne_id' => 'required_if:destinataire_type,individuel|nullable|exists:personnes,id',
            'date_envoi' => 'nullable|date',
            'date_expiration' => 'nullable|date|after_or_equal:date_envoi',
            'statut' => 'required|in:brouillon,envoye,annule',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $data = $request->all();
            $data['date_envoi'] = $request->date_envoi ?? now();

            $communication = Communication::create($data);

            // Si le statut est "envoyé", notifier les destinataires
            if ($communication->statut === 'envoye') {
                $destinataires = $this->getDestinataires(
                    $communication->destinataire_type,
                    $communication->classe_id,
                    $communication->personne_id
                );

                foreach ($destinataires as $destinataire) {
                    if ($communication->destinataire_type === 'classe' && $communication->classe_id) {
                        $classe = Classe::find($communication->classe_id);
                        $destinataire->notify(new AnnonceClasseNotification($communication, $classe));
                    } else {
                        $destinataire->notify(new AnnonceGeneraleNotification($communication));
                    }
                }

                Log::info('Communication envoyée', [
                    'communication_id' => $communication->id,
                    'destinataires' => $destinataires->count()
                ]);
            }

            DB::commit();

            return redirect()
                ->route('admin.communications.index')
                ->with('success', 'Communication créée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création communication', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Envoyer une communication immédiatement
     */
    public function envoyerImmediat(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:200',
            'contenu' => 'required|string',
            'type' => 'required|in:information,urgence,rappel,annonce',
            'destinataire_type' => 'required|in:tous,eleves,parents,enseignants,classe,individuel',
            'classe_id' => 'required_if:destinataire_type,classe|nullable|exists:classes,id',
            'personne_id' => 'required_if:destinataire_type,individuel|nullable|exists:personnes,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $communication = Communication::create([
                'titre' => $request->titre,
                'contenu' => $request->contenu,
                'type' => $request->type,
                'destinataire_type' => $request->destinataire_type,
                'classe_id' => $request->classe_id,
                'personne_id' => $request->personne_id,
                'date_envoi' => now(),
                'statut' => 'envoye',
            ]);

            $destinataires = $this->getDestinataires(
                $communication->destinataire_type,
                $communication->classe_id,
                $communication->personne_id
            );

            $count = 0;
            foreach ($destinataires as $destinataire) {
                if ($communication->destinataire_type === 'classe' && $communication->classe_id) {
                    $classe = Classe::find($communication->classe_id);
                    $destinataire->notify(new AnnonceClasseNotification($communication, $classe));
                } else {
                    $destinataire->notify(new AnnonceGeneraleNotification($communication));
                }
                $count++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Communication envoyée à $count destinataire(s)",
                'data' => [
                    'communication_id' => $communication->id,
                    'destinataires' => $count
                ]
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
    // 3. MÉTHODES DE MODIFICATION
    // ============================================

    /**
     * Formulaire d'édition
     */
    public function edit($id): View
    {
        $communication = Communication::findOrFail($id);
        $classes = Classe::where('active', true)->orderBy('nom')->get();
        $types = [
            'information' => 'Information',
            'urgence' => 'Urgence',
            'rappel' => 'Rappel',
            'annonce' => 'Annonce',
        ];
        $destinataires = [
            'tous' => 'Tous',
            'eleves' => 'Élèves',
            'parents' => 'Parents',
            'enseignants' => 'Enseignants',
            'classe' => 'Classe spécifique',
            'individuel' => 'Individuel',
        ];

        return view('components.communications.edit', compact(
            'communication',
            'classes',
            'types',
            'destinataires'
        ));
    }

    /**
     * Mettre à jour une communication
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $communication = Communication::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'titre' => 'sometimes|string|max:200',
            'contenu' => 'sometimes|string',
            'type' => 'sometimes|in:information,urgence,rappel,annonce',
            'destinataire_type' => 'sometimes|in:tous,eleves,parents,enseignants,classe,individuel',
            'classe_id' => 'nullable|exists:classes,id',
            'personne_id' => 'nullable|exists:personnes,id',
            'date_envoi' => 'nullable|date',
            'date_expiration' => 'nullable|date|after_or_equal:date_envoi',
            'statut' => 'sometimes|in:brouillon,envoye,annule',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $oldStatut = $communication->statut;
            $communication->update($request->all());

            // Si le statut passe de brouillon à envoyé
            if ($oldStatut === 'brouillon' && $communication->statut === 'envoye') {
                $destinataires = $this->getDestinataires(
                    $communication->destinataire_type,
                    $communication->classe_id,
                    $communication->personne_id
                );

                foreach ($destinataires as $destinataire) {
                    if ($communication->destinataire_type === 'classe' && $communication->classe_id) {
                        $classe = Classe::find($communication->classe_id);
                        $destinataire->notify(new AnnonceClasseNotification($communication, $classe));
                    } else {
                        $destinataire->notify(new AnnonceGeneraleNotification($communication));
                    }
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.communications.index')
                ->with('success', 'Communication mise à jour avec succès!');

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
    public function updateSpeed(Communication $communication, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'statut' => 'sometimes|in:brouillon,envoye,annule',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Données invalides'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $oldStatut = $communication->statut;
            
            foreach ($request->all() as $key => $value) {
                if ($key === 'statut') {
                    $communication->update([$key => $value]);
                }
            }

            // Si le statut passe à "envoyé"
            if ($oldStatut !== 'envoye' && $communication->statut === 'envoye') {
                $destinataires = $this->getDestinataires(
                    $communication->destinataire_type,
                    $communication->classe_id,
                    $communication->personne_id
                );

                foreach ($destinataires as $destinataire) {
                    if ($communication->destinataire_type === 'classe' && $communication->classe_id) {
                        $classe = Classe::find($communication->classe_id);
                        $destinataire->notify(new AnnonceClasseNotification($communication, $classe));
                    } else {
                        $destinataire->notify(new AnnonceGeneraleNotification($communication));
                    }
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
     * Voir les détails d'une communication
     */
    public function show($id): JsonResponse
    {
        try {
            $communication = Communication::with(['classe'])->findOrFail($id);

            $destinataires = $this->getDestinataires(
                $communication->destinataire_type,
                $communication->classe_id,
                $communication->personne_id
            );

            return response()->json([
                'success' => true,
                'communication' => [
                    'id' => $communication->id,
                    'titre' => $communication->titre,
                    'contenu' => $communication->contenu,
                    'type' => $communication->type,
                    'destinataire_type' => $communication->destinataire_type,
                    'destinataire_libelle' => $this->getDestinataireLibelle($communication->destinataire_type),
                    'classe' => $communication->classe->nom ?? null,
                    'date_envoi' => $communication->date_envoi->format('d/m/Y H:i'),
                    'date_expiration' => $communication->date_expiration?->format('d/m/Y'),
                    'statut' => $communication->statut,
                    'nb_destinataires' => $destinataires->count(),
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
     * Obtenir le libellé du type de destinataire
     */
    private function getDestinataireLibelle($type): string
    {
        return match($type) {
            'tous' => 'Tous',
            'eleves' => 'Élèves',
            'parents' => 'Parents',
            'enseignants' => 'Enseignants',
            'classe' => 'Classe spécifique',
            'individuel' => 'Individuel',
            default => 'Inconnu',
        };
    }

    // ============================================
    // 5. MÉTHODES DE SUPPRESSION
    // ============================================

    /**
     * Supprimer une communication
     */
    public function delete($id): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $communication = Communication::findOrFail($id);
            $communication->delete();

            DB::commit();

            return redirect()
                ->route('admin.communications.index')
                ->with('success', 'Communication supprimée avec succès!');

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
            $deleted = Communication::whereIn('id', $ids)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $deleted . ' communication(s) supprimée(s)'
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
    // 6. MÉTHODES POUR LES ACCUSÉS DE RÉCEPTION
    // ============================================

    /**
     * Afficher les accusés de réception
     */
    public function accuses($id): View
    {
        $communication = Communication::findOrFail($id);
        
        // Note: Cette fonctionnalité dépend de la table accuses_reception
        // À implémenter selon votre structure

        return view('components.communications.accuses', compact('communication'));
    }

    // ============================================
    // 7. MÉTHODES D'EXPORT
    // ============================================

    /**
     * Exporter la liste des communications en CSV
     */
    public function export(Request $request)
    {
        $query = Communication::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $communications = $query->orderBy('date_envoi', 'desc')->get();

        $filename = 'communications-' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'w+');

        // En-têtes CSV
        fputcsv($handle, [
            'ID',
            'Titre',
            'Type',
            'Destinataire',
            'Date envoi',
            'Date expiration',
            'Statut',
        ]);

        foreach ($communications as $com) {
            fputcsv($handle, [
                $com->id,
                $com->titre,
                $com->type,
                $this->getDestinataireLibelle($com->destinataire_type),
                $com->date_envoi->format('d/m/Y H:i'),
                $com->date_expiration?->format('d/m/Y'),
                $com->statut,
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