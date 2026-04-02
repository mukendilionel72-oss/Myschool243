<?php

namespace App\Http\Controllers;

use App\Models\PourcentagesGeneral;
use App\Models\Eleve;
use App\Models\PeriodesScolaire;
use App\Models\Classe;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PourcentagesController extends Controller
{
    /**
     * Tableau de bord des pourcentages
     */
    public function index(Request $request)
    {
        // Statistiques générales
        $stats = [
            'total_generaux' => PourcentagesGeneral::count(),
            'derniers_calculs' => PourcentagesGeneral::with([
                'eleve.personne',
                'periodes_scolaire'
            ])
                ->orderBy('date_calcul', 'desc')
                ->take(10)
                ->get(),
        ];

        // Filtres disponibles
        $periodes = PeriodesScolaire::with('annee_scolaire')
            ->orderBy('date_debut', 'desc')
            ->get();
            
        // Correction de la relation avec l'année scolaire
        $classes = Classe::with('niveaux_scolaire')
            ->whereHas('anneeScolaireActuelle', function($query) {
                $query->where('statut', 'en_cours');
            })
            ->get();

        return view('components.Pourcentages.index', compact('stats', 'periodes', 'classes'));
    }

    /**
     * Liste des pourcentages généraux avec filtres
     */
    public function listeGeneraux(Request $request)
    {
        // Construire la requête
        $query = PourcentagesGeneral::with([
            'eleve.personne',
            'eleve.classe_actuelle.niveaux_scolaire',
            'periodes_scolaire'
        ]);

        // Filtres
        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('eleve', function($q) use ($request) {
                $q->where('classe_actuelle_id', $request->classe_id);
            });
        }

        if ($request->filled('eleve_id')) {
            $query->where('eleve_id', $request->eleve_id);
        }

        if ($request->filled('decision')) {
            $query->where('decision', $request->decision);
        }

        if ($request->filled('mention')) {
            $query->where('mention', 'like', '%' . $request->mention . '%');
        }

        // Recherche par nom d'élève
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('eleve.personne', function($q) use ($search) {
                $q->where('nom', 'like', '%' . $search . '%')
                  ->orWhere('prenom', 'like', '%' . $search . '%')
                  ->orWhere('nom_complet', 'like', '%' . $search . '%');
            });
        }

        // Tri
        $sortField = $request->get('sort', 'rang_classe');
        $sortDirection = $request->get('direction', 'asc');
        
        if (in_array($sortField, ['rang_classe', 'pourcentage_general', 'note_conduite'])) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('rang_classe', 'asc');
        }

        // Pagination
        $pourcentages = $query->paginate(20);

        // Données pour les filtres
        $periodes = PeriodesScolaire::orderBy('date_debut', 'desc')->get();
        
        $classes = Classe::whereHas('anneeScolaireActuelle', function($q) {
            $q->where('statut', 'en_cours');
        })->get();

        // Liste des élèves pour le filtre
        $eleves = Eleve::with('personne')
            ->orderBy('matricule')
            ->get();

        // Définir les décisions possibles
        $decisions = ['Admis', 'Ajourné', 'Redouble', 'Congé', 'En délibération'];

        return view('components.Pourcentages.generaux', compact(
            'pourcentages', 'periodes', 'classes', 'decisions', 'eleves'
        ));
    }

    /**
     * Détail d'un pourcentage général
     */
    public function showGeneral($id)
    {
        $pourcentage = PourcentagesGeneral::with([
            'eleve.personne',
            'eleve.classe_actuelle.niveaux_scolaire',
            'periodes_scolaire.annee_scolaire'
        ])->findOrFail($id);

        // Statistiques de la classe pour cette période
        $statsClasse = PourcentagesGeneral::where('periode_id', $pourcentage->periode_id)
            ->whereHas('eleve', function($q) use ($pourcentage) {
                $q->where('classe_actuelle_id', $pourcentage->eleve->classe_actuelle_id);
            })
            ->select(
                DB::raw('AVG(pourcentage_general) as moyenne_classe'),
                DB::raw('MAX(pourcentage_general) as maximum'),
                DB::raw('MIN(pourcentage_general) as minimum'),
                DB::raw('COUNT(*) as effectif')
            )
            ->first();

        return view('components.Pourcentages.show-general', compact(
            'pourcentage', 'statsClasse'
        ));
    }

    /**
     * Filtrer les pourcentages généraux (AJAX)
     */
    public function filtrerGeneraux(Request $request)
    {
        $query = PourcentagesGeneral::with([
            'eleve.personne',
            'eleve.classe_actuelle.niveaux_scolaire',
            'periodes_scolaire'
        ]);

        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('eleve', function($q) use ($request) {
                $q->where('classe_actuelle_id', $request->classe_id);
            });
        }

        $pourcentages = $query->orderBy('rang_classe')->get();

        return response()->json([
            'success' => true,
            'html' => view('components.Pourcentages.partials.table-generaux', compact('pourcentages'))->render()
        ]);
    }

    /**
     * Recalculer un pourcentage (optionnel)
     */
    public function recalculer(Request $request, $eleve_id, $periode_id)
    {
        try {
            // Exemple d'appel à une procédure stockée
            // DB::statement('CALL calculer_pourcentage_general(?, ?)', [$eleve_id, $periode_id]);
            
            return response()->json([
                'success' => true,
                'message' => 'Recalcul déclenché avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du recalcul: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exporter les pourcentages généraux
     */
    public function export(Request $request)
    {
        $query = PourcentagesGeneral::with(['eleve.personne', 'periodes_scolaire']);

        // Appliquer les mêmes filtres que la liste
        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('eleve', function($q) use ($request) {
                $q->where('classe_actuelle_id', $request->classe_id);
            });
        }

        if ($request->filled('decision')) {
            $query->where('decision', $request->decision);
        }

        $data = $query->get()
            ->map(function($item) {
                // Construction du nom complet de l'élève
                $personne = $item->eleve->personne ?? null;
                $nomComplet = '';
                
                if ($personne) {
                    $nomComplet = $personne->nom;
                    if (!empty($personne->postnom)) {
                        $nomComplet .= ' ' . $personne->postnom;
                    }
                    if (!empty($personne->prenom)) {
                        $nomComplet .= ' ' . $personne->prenom;
                    }
                }
                
                return [
                    'Matricule' => $item->eleve->matricule ?? '',
                    'Élève' => $nomComplet,
                    'Classe' => $item->eleve->classe_actuelle->nom ?? '',
                    'Période' => $item->periodes_scolaire->periode ?? '',
                    'Pourcentage' => number_format($item->pourcentage_general, 2),
                    'Rang classe' => $item->rang_classe ?? '',
                    'Mention' => $item->mention ?? '',
                    'Décision' => $item->decision ?? '',
                    'Appréciation' => $item->appreciation ?? '',
                    'Note conduite' => $item->note_conduite ?? '',
                    'Date calcul' => $item->date_calcul ? $item->date_calcul->format('d/m/Y H:i') : '',
                ];
            });
            
        $filename = 'pourcentages-generaux-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Ajouter BOM pour UTF-8 (pour Excel)
            fwrite($file, "\xEF\xBB\xBF");
            
            if ($data->isNotEmpty()) {
                fputcsv($file, array_keys($data->first()));
            }
            
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Afficher le formulaire de calcul manuel
     */
    public function createCalcul()
    {
        $periodes = PeriodesScolaire::with('annee_scolaire')
            ->orderBy('date_debut', 'desc')
            ->get();
            
        $classes = Classe::whereHas('anneeScolaireActuelle', function($q) {
            $q->where('statut', 'en_cours');
        })->get();

        return view('components.Pourcentages.calcul-form', compact('periodes', 'classes'));
    }

    /**
     * Exécuter le calcul des pourcentages
     */
    public function storeCalcul(Request $request)
    {
        $request->validate([
            'periode_id' => 'required|exists:periodes_scolaire,id',
            'classe_id' => 'required|exists:classes,id',
            'methode_calcul' => 'required|in:automatique,manuel'
        ]);

        try {
            // Récupérer les élèves de la classe
            $eleves = Eleve::where('classe_actuelle_id', $request->classe_id)->get();
            
            // Logique de calcul simplifiée
            // À ADAPTER selon votre algorithme spécifique
            
            foreach ($eleves as $eleve) {
                // Calculer le pourcentage général pour cet élève
                // Cette logique dépend de votre système de notation
                
                $pourcentageGeneral = 0; // À calculer
                $rangClasse = 0; // À déterminer après calcul de tous les élèves
                $decision = ''; // À déterminer selon le pourcentage
                $mention = ''; // À déterminer selon le pourcentage
                
                // Vérifier si un enregistrement existe déjà
                $existing = PourcentagesGeneral::where('eleve_id', $eleve->id)
                    ->where('periode_id', $request->periode_id)
                    ->first();
                
                if ($existing) {
                    // Mettre à jour
                    $existing->update([
                        'pourcentage_general' => $pourcentageGeneral,
                        'rang_classe' => $rangClasse,
                        'decision' => $decision,
                        'mention' => $mention,
                        'date_calcul' => now()
                    ]);
                } else {
                    // Créer nouveau
                    PourcentagesGeneral::create([
                        'eleve_id' => $eleve->id,
                        'periode_id' => $request->periode_id,
                        'pourcentage_general' => $pourcentageGeneral,
                        'rang_classe' => $rangClasse,
                        'decision' => $decision,
                        'mention' => $mention,
                        'date_calcul' => now()
                    ]);
                }
            }
            
            // Mettre à jour les rangs après calcul de tous les pourcentages
            $this->updateRangs($request->classe_id, $request->periode_id);

            return redirect()->route('pourcentages.liste-generaux')
                ->with('success', 'Calcul des pourcentages terminé avec succès');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du calcul: ' . $e->getMessage());
        }
    }

    /**
     * Mettre à jour les rangs des élèves dans une classe
     */
    private function updateRangs($classeId, $periodeId)
    {
        // Récupérer tous les pourcentages de la classe pour cette période
        $pourcentages = PourcentagesGeneral::whereHas('eleve', function($q) use ($classeId) {
                $q->where('classe_actuelle_id', $classeId);
            })
            ->where('periode_id', $periodeId)
            ->orderBy('pourcentage_general', 'desc')
            ->get();
        
        // Attribuer les rangs
        $rang = 1;
        foreach ($pourcentages as $pourcentage) {
            $pourcentage->update(['rang_classe' => $rang]);
            $rang++;
        }
    }

    /**
     * Modifier manuellement un pourcentage
     */
    public function edit($id)
    {
        $pourcentage = PourcentagesGeneral::with([
            'eleve.personne',
            'eleve.classe_actuelle',
            'periodes_scolaire'
        ])->findOrFail($id);

        return view('components.Pourcentages.edit', compact('pourcentage'));
    }

    /**
     * Mettre à jour un pourcentage
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'pourcentage_general' => 'required|numeric|min:0|max:100',
            'note_conduite' => 'nullable|numeric|min:0|max:10',
            'decision' => 'nullable|string|max:50',
            'mention' => 'nullable|string|max:50',
            'appreciation' => 'nullable|string|max:500'
        ]);

        $pourcentage = PourcentagesGeneral::findOrFail($id);
        
        $pourcentage->update([
            'pourcentage_general' => $request->pourcentage_general,
            'note_conduite' => $request->note_conduite,
            'decision' => $request->decision,
            'mention' => $request->mention,
            'appreciation' => $request->appreciation,
            'date_calcul' => now()
        ]);

        // Mettre à jour le rang si nécessaire
        $this->updateRangs($pourcentage->eleve->classe_actuelle_id, $pourcentage->periode_id);

        return redirect()->route('pourcentages.show-general', $id)
            ->with('success', 'Pourcentage mis à jour avec succès');
    }

    /**
     * Supprimer un pourcentage
     */
    public function destroy($id)
    {
        $pourcentage = PourcentagesGeneral::findOrFail($id);
        $classeId = $pourcentage->eleve->classe_actuelle_id;
        $periodeId = $pourcentage->periode_id;
        
        $pourcentage->delete();

        // Mettre à jour les rangs après suppression
        $this->updateRangs($classeId, $periodeId);

        return redirect()->route('pourcentages.liste-generaux')
            ->with('success', 'Pourcentage supprimé avec succès');
    }
}