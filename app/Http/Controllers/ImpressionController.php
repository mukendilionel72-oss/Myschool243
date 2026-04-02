<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Etablissement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ImpressionController extends Controller
{
    /**
     * Imprimer un seul reçu
     */
    public function imprimerRecu($id)
    {
        try {
            // ✅ Récupérer le paiement
            $paiement = Paiement::with([
                'eleve.inscription',
                'eleve.classe.option',
                'eleve.classe.section',
                'frscolaire',
                'devise',
                'etablissement',
                'annees_scolaire'
            ])->findOrFail($id);
            
            // ✅ Calculer le reste à payer
            if ($paiement->frais_id && $paiement->frscolaire) {
                $totalPayeAvant = Paiement::where('eleve_id', $paiement->eleve_id)
                    ->where('frais_id', $paiement->frais_id)
                    ->where('statut', '!=', 'annule')
                    ->where('id', '<', $paiement->id)
                    ->sum('montant_paye');
                
                $totalPayeApres = $totalPayeAvant + $paiement->montant_paye;
                $reste = max(0, $paiement->frscolaire->montant - $totalPayeApres);
                
                $paiement->reste_calcule = $reste;
                $paiement->statut_reel = ($reste <= 0) ? 'complet' : 'partiel';
            }
            
            // ✅ Générer le numéro de reçu
            $numeroRecu = 'R' . date('Ymd') . '-' . str_pad($paiement->id, 6, '0', STR_PAD_LEFT);
            
            // ✅ Récupérer le percepteur
            $user = Auth::user();
            $percepteurNom = $this->getPercepteurNom($user);
            
            // ✅ Récupérer l'établissement
            $etablissement = $paiement->etablissement;
            if (!$etablissement) {
                $etablissement = Etablissement::find(session('etablissement_id'));
            }
            
            // ✅ Générer le PDF
            $pdf = Pdf::loadView('components/paiements/pdf/recu-simple', [
                'paiement' => $paiement,
                'numeroRecu' => $numeroRecu,
                'etablissement' => $etablissement,
                'date' => now(),
                'percepteurNom' => $percepteurNom,
            ]);
            
            $pdf->setPaper([0, 0, 226.77, 600], 'portrait');
            $pdf->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'dpi' => 150,
                'defaultMediaType' => 'print',
                'isFontSubsettingEnabled' => true,
            ]);
            
            // ✅ Afficher dans le navigateur (pas de téléchargement)
            return $pdf->stream('recu-' . $numeroRecu . '.pdf');
            
        } catch (\Exception $e) {
            Log::error('Erreur impression reçu: ' . $e->getMessage());
            return redirect()->route('admin.paiements.index')
                ->with('error', 'Erreur lors de l\'impression: ' . $e->getMessage());
        }
    }
    
    /**
     * Imprimer plusieurs reçus
     */
    public function imprimerRecusMultiple(Request $request)
    {
        try {
            $ids = explode(',', $request->get('ids', ''));
            
            if (empty($ids)) {
                return response()->json(['error' => 'Aucun paiement sélectionné'], 400);
            }
            
            // ✅ Récupérer les paiements
            $paiements = Paiement::with([
                'eleve.inscription',
                'eleve.classe.option',
                'eleve.classe.section',
                'frscolaire',
                'devise',
                'etablissement'
            ])->whereIn('id', $ids)
              ->where('statut', '!=', 'annule')
              ->orderBy('date_paiement', 'asc')
              ->orderBy('id', 'asc')
              ->get();
            
            if ($paiements->isEmpty()) {
                return response()->json(['error' => 'Paiements non trouvés'], 404);
            }
            
            // ✅ Calculer les cumuls par élève et frais
            $groupes = $paiements->groupBy(function($p) {
                return $p->eleve_id . '-' . $p->frais_id;
            });
            
            foreach ($groupes as $groupe) {
                $cumul = 0;
                $premier = $groupe->first();
                
                if (!$premier->frais_id || !$premier->frscolaire) {
                    continue;
                }
                
                $montantFrais = $premier->frscolaire->montant;
                
                foreach ($groupe->sortBy('date_paiement') as $paiement) {
                    $cumul += $paiement->montant_paye;
                    $paiement->reste_calcule = max(0, $montantFrais - $cumul);
                    $paiement->cumul_paye = $cumul;
                    $paiement->statut_reel = ($paiement->reste_calcule <= 0) ? 'complet' : 'partiel';
                }
            }
            
            // ✅ Générer les numéros de reçu
            foreach ($paiements as $paiement) {
                $paiement->numero_recu = 'R' . date('Ymd') . '-' . str_pad($paiement->id, 6, '0', STR_PAD_LEFT);
            }
            
            // ✅ Récupérer le percepteur
            $user = Auth::user();
            $percepteurNom = $this->getPercepteurNom($user);
            
            // ✅ Récupérer l'établissement
            $etablissement = $paiements->first()->etablissement ?? 
                            Etablissement::find(session('etablissement_id'));
            
            // ✅ Si c'est une demande de prévisualisation
            if ($request->has('preview') && $request->preview == 'true') {
                return view('impression.recus-multiple-preview', [
                    'paiements' => $paiements,
                    'etablissement' => $etablissement,
                    'date' => now(),
                    'percepteurNom' => $percepteurNom,
                ])->render();
            }
            
            // ✅ Sinon, générer le PDF
            $pdf = Pdf::loadView('impression.recus-multiple', [
                'paiements' => $paiements,
                'etablissement' => $etablissement,
                'date' => now(),
                'percepteurNom' => $percepteurNom,
            ]);
            
            $pdf->setPaper([0, 0, 226.77, 800], 'portrait');
            $pdf->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'dpi' => 150,
                'defaultMediaType' => 'print',
            ]);
            
            // ✅ Afficher dans le navigateur (pas de téléchargement)
            return $pdf->stream('recus-' . date('Ymd-His') . '.pdf');
            
        } catch (\Exception $e) {
            Log::error('Erreur impression multiples: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Aperçu des reçus pour le modal
     */
    public function apercuRecus(Request $request)
    {
        $request->merge(['preview' => 'true']);
        return $this->imprimerRecusMultiple($request);
    }
    
    /**
     * Récupérer le nom du percepteur
     */
    private function getPercepteurNom($user)
    {
        if (!$user) return 'Administrateur';
        
        if ($user->personne && $user->personne->nom_complet) {
            return $user->personne->nom_complet;
        }
        
        if ($user->name) return $user->name;
        if ($user->nom && $user->prenom) return $user->prenom . ' ' . $user->nom;
        if ($user->nom) return $user->nom;
        if ($user->username) return $user->username;
        
        return 'Administrateur';
    }
}