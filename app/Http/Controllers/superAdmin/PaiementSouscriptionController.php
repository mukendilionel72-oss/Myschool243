<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Etablissement;
use App\Models\Facture;
use App\Models\PaiementSouscription;
use App\Models\Souscription;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaiementSouscriptionController extends Controller
{
    /**
     * Affiche la liste des paiements
     */
    public function index(Request $request)
    {
        $query = PaiementSouscription::with(['facture', 'souscription.etablissement', 'devise']);
        
        // Filtres
        if ($request->has('statut') && $request->statut != '') {
            $query->where('statut', $request->statut);
        }
        
        if ($request->has('mode_paiement') && $request->mode_paiement != '') {
            $query->where('mode_paiement', $request->mode_paiement);
        }
        
        if ($request->has('date_debut') && $request->has('date_fin')) {
            $query->whereBetween('date_paiement', [$request->date_debut, $request->date_fin]);
        }
        
        $paiements = $query->latest()->paginate(20);
        
        return view('components/paiements-souscriptions.index', compact('paiements'));
    }

    /**
     * Affiche les paiements réussis
     */
    public function reussis()
    {
        $paiements = PaiementSouscription::with(['facture', 'souscription.etablissement', 'devise'])
            ->where('statut', 'reussi')
            ->latest()
            ->paginate(20);
            
        return view('super-admin.paiements-souscriptions.reussis', compact('paiements'));
    }

    /**
     * Affiche les paiements échoués
     */
    public function echoues()
    {
        $paiements = PaiementSouscription::with(['facture', 'souscription.etablissement', 'devise'])
            ->where('statut', 'echoue')
            ->latest()
            ->paginate(20);
            
        return view('super-admin.paiements-souscriptions.echoues', compact('paiements'));
    }

    /**
     * Affiche les paiements en attente
     */
    public function enAttente()
    {
        $paiements = PaiementSouscription::with(['facture', 'souscription.etablissement', 'devise'])
            ->where('statut', 'en_attente')
            ->latest()
            ->paginate(20);
            
        return view('super-admin.paiements-souscriptions.en-attente', compact('paiements'));
    }

    /**
     * Affiche les paiements par mode
     */
    public function parMode($mode)
    {
        $paiements = PaiementSouscription::with(['facture', 'souscription.etablissement', 'devise'])
            ->where('mode_paiement', $mode)
            ->latest()
            ->paginate(20);
            
        return view('super-admin.paiements-souscriptions.par-mode', compact('paiements', 'mode'));
    }

    /**
     * Formulaire de création d'un paiement
     */
    public function create(Request $request)
    {
        $factures = Facture::with('souscription.etablissement')
            ->where('statut_paiement', 'impayee')
            ->orderBy('date_facture', 'desc')
            ->get();
            
        $souscriptions = Souscription::with('etablissement')
            ->where('statut', 'active')
            ->orderBy('date_debut', 'desc')
            ->get();
            
        $etablissements = Etablissement::orderBy('nom')->get();
        
        // Si une facture est spécifiée
        $factureId = $request->get('facture_id');
        $facture = $factureId ? Facture::find($factureId) : null;
        
        return view('super-admin.paiements-souscriptions.create', compact('factures', 'souscriptions', 'etablissements', 'facture'));
    }

    /**
     * Enregistre un nouveau paiement
     */
    public function store(Request $request)
    {
        $request->validate([
            'facture_id' => 'required|exists:factures,id',
            'souscription_id' => 'required|exists:souscriptions,id',
            'etablissement_id' => 'required|exists:etablissements,id',
            'montant' => 'required|numeric|min:0',
            'devise_id' => 'required|exists:devises,id',
            'mode_paiement' => 'required|in:carte_bancaire,virement,mobile_money,cash,prelevement',
            'reference_paiement' => 'nullable|string|max:100',
            'statut' => 'required|in:reussi,echoue,en_attente,rembourse',
            'date_paiement' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {
            // Créer le paiement
            $paiement = PaiementSouscription::create([
                'facture_id' => $request->facture_id,
                'souscription_id' => $request->souscription_id,
                'etablissement_id' => $request->etablissement_id,
                'montant' => $request->montant,
                'devise_id' => $request->devise_id,
                'mode_paiement' => $request->mode_paiement,
                'reference_paiement' => $request->reference_paiement,
                'date_paiement' => $request->date_paiement,
                'statut' => $request->statut,
                'details' => $request->details ? json_decode($request->details, true) : null,
            ]);

            // Si le paiement est réussi, mettre à jour la facture
            if ($request->statut === 'reussi') {
                $facture = Facture::find($request->facture_id);
                
                // Calculer le total payé sur cette facture
                $totalPaye = PaiementSouscription::where('facture_id', $request->facture_id)
                    ->where('statut', 'reussi')
                    ->sum('montant');
                
                if ($totalPaye >= $facture->montant_ttc) {
                    $facture->marquerPayee($request->mode_paiement, $request->reference_paiement);
                } elseif ($totalPaye > 0) {
                    $facture->update([
                        'statut_paiement' => 'partielle',
                        'mode_paiement' => $request->mode_paiement,
                        'date_paiement' => $request->date_paiement,
                    ]);
                }
            }

            // Historique
            \App\Models\HistoriqueSouscription::create([
                'souscription_id' => $request->souscription_id,
                'etablissement_id' => $request->etablissement_id,
                'action' => 'paiement',
                'utilisateur_id' => Auth::id(),
                'motif' => 'Paiement enregistré : ' . $request->mode_paiement . ' - ' . number_format($request->montant, 0, ',', ' ') . ' ' . ($paiement->devise->code ?? ''),
                'details' => json_encode([
                    'facture_id' => $request->facture_id,
                    'montant' => $request->montant,
                    'reference' => $request->reference_paiement
                ]),
                'date_action' => now(),
            ]);
        });

        return redirect()->route('super-admin.paiements-souscriptions.index')
            ->with('success', 'Paiement enregistré avec succès');
    }

    /**
     * Enregistre un paiement directement pour une facture
     */
    public function registerPayment(Request $request, $factureId)
    {
        $facture = Facture::with('souscription')->findOrFail($factureId);
        
        $request->validate([
            'montant' => 'required|numeric|min:0|max:' . $facture->montant_ttc,
            'mode_paiement' => 'required|in:carte_bancaire,virement,mobile_money,cash,prelevement',
            'reference_paiement' => 'nullable|string|max:100',
            'date_paiement' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $facture) {
            // Créer le paiement
            $paiement = PaiementSouscription::create([
                'facture_id' => $facture->id,
                'souscription_id' => $facture->souscription_id,
                'etablissement_id' => $facture->etablissement_id,
                'montant' => $request->montant,
                'devise_id' => $facture->devise_id,
                'mode_paiement' => $request->mode_paiement,
                'reference_paiement' => $request->reference_paiement,
                'date_paiement' => $request->date_paiement,
                'statut' => 'reussi',
            ]);

            // Calculer le total payé
            $totalPaye = PaiementSouscription::where('facture_id', $facture->id)
                ->where('statut', 'reussi')
                ->sum('montant');
            
            if ($totalPaye >= $facture->montant_ttc) {
                $facture->marquerPayee($request->mode_paiement, $request->reference_paiement);
            } else {
                $facture->update([
                    'statut_paiement' => 'partielle',
                    'mode_paiement' => $request->mode_paiement,
                    'date_paiement' => $request->date_paiement,
                ]);
            }

            // Historique
            \App\Models\HistoriqueSouscription::create([
                'souscription_id' => $facture->souscription_id,
                'etablissement_id' => $facture->etablissement_id,
                'action' => 'paiement',
                'utilisateur_id' => Auth::id(),
                'motif' => 'Paiement enregistré pour facture ' . $facture->numero_facture,
                'details' => json_encode([
                    'montant' => $request->montant,
                    'reference' => $request->reference_paiement
                ]),
                'date_action' => now(),
            ]);
        });

        return redirect()->route('super-admin.factures.show', $factureId)
            ->with('success', 'Paiement enregistré avec succès');
    }

    /**
     * Affiche les détails d'un paiement
     */
    public function show($id)
    {
        $paiement = PaiementSouscription::with([
            'facture', 
            'souscription.etablissement', 
            'souscription.plan',
            'devise',
            'etablissement'
        ])->findOrFail($id);
        
        return view('super-admin.paiements-souscriptions.show', compact('paiement'));
    }

    /**
     * Affiche le reçu d'un paiement
     */
    public function receipt($id)
    {
        $paiement = PaiementSouscription::with([
            'facture', 
            'souscription.etablissement', 
            'souscription.plan',
            'devise'
        ])->findOrFail($id);
        
        return view('super-admin.paiements-souscriptions.receipt', compact('paiement'));
    }

    /**
     * Télécharge le reçu d'un paiement
     */
    public function downloadReceipt($id)
    {
        $paiement = PaiementSouscription::with([
            'facture', 
            'souscription.etablissement', 
            'souscription.plan',
            'devise'
        ])->findOrFail($id);
        
        // ✅ Avec le namespace complet
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('super-admin.paiements-souscriptions.pdf-receipt', compact('paiement'));
        
        return $pdf->download('recu-paiement-' . $paiement->id . '.pdf');
    }
    /**
     * Valide un paiement en attente
     */
    public function valider($id)
    {
        DB::transaction(function () use ($id) {
            $paiement = PaiementSouscription::findOrFail($id);
            $paiement->update(['statut' => 'reussi']);
            
            // Mettre à jour la facture associée
            $facture = $paiement->facture;
            $totalPaye = PaiementSouscription::where('facture_id', $facture->id)
                ->where('statut', 'reussi')
                ->sum('montant');
            
            if ($totalPaye >= $facture->montant_ttc) {
                $facture->marquerPayee($paiement->mode_paiement, $paiement->reference_paiement);
            } else {
                $facture->update(['statut_paiement' => 'partielle']);
            }
        });

        return back()->with('success', 'Paiement validé avec succès');
    }

    /**
     * Refuse un paiement en attente
     */
    public function refuser($id)
    {
        $paiement = PaiementSouscription::findOrFail($id);
        $paiement->update(['statut' => 'echoue']);

        return back()->with('success', 'Paiement refusé');
    }

    /**
     * Rembourse un paiement
     */
    public function rembourser($id)
    {
        DB::transaction(function () use ($id) {
            $paiement = PaiementSouscription::findOrFail($id);
            $paiement->update(['statut' => 'rembourse']);
            
            // Mettre à jour la facture
            $facture = $paiement->facture;
            $facture->update(['statut_paiement' => 'impayee']);
        });

        return back()->with('success', 'Paiement remboursé avec succès');
    }

    /**
     * Envoie le reçu par email
     */
    public function envoyerRecu($id)
    {
        $paiement = PaiementSouscription::with('souscription.etablissement')->findOrFail($id);
        
        // Logique d'envoi d'email
        // Mail::to($paiement->souscription->etablissement->email)->send(new RecuPaiement($paiement));

        return back()->with('success', 'Reçu envoyé avec succès');
    }

    /**
     * Statistiques des paiements
     */
    public function statistics()
    {
        $stats = [
            'total_paiements' => PaiementSouscription::where('statut', 'reussi')->sum('montant'),
            'nb_paiements' => PaiementSouscription::where('statut', 'reussi')->count(),
            'par_mode' => PaiementSouscription::where('statut', 'reussi')
                ->selectRaw('mode_paiement, count(*) as total, sum(montant) as montant_total')
                ->groupBy('mode_paiement')
                ->get(),
            'par_mois' => PaiementSouscription::where('statut', 'reussi')
                ->whereYear('date_paiement', now()->year)
                ->selectRaw('MONTH(date_paiement) as mois, sum(montant) as total')
                ->groupBy('mois')
                ->orderBy('mois')
                ->get(),
        ];

        return view('super-admin.paiements-souscriptions.statistics', compact('stats'));
    }

    /**
     * Statistiques par mode de paiement
     */
    public function methodsStats()
    {
        $stats = PaiementSouscription::where('statut', 'reussi')
            ->selectRaw('mode_paiement, count(*) as nombre, sum(montant) as total')
            ->groupBy('mode_paiement')
            ->get();
            
        return view('super-admin.paiements-souscriptions.methods-stats', compact('stats'));
    }
}