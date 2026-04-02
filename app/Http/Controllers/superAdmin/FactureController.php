<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Models\Souscription;
use App\Models\HistoriqueSouscription;
use App\Models\Plateforme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    /**
     * Affiche la liste des factures (vue unique avec modals)
     */
    public function index(Request $request)
    {
        Log::info('📄 Accès à la liste des factures', [
            'user' => Auth::user()->username,
            'filters' => $request->only(['statut', 'mois', 'annee', 'search'])
        ]);

        $query = Facture::with(['etablissement', 'souscription.plan', 'devise']);
        
        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut_paiement', $request->statut);
        }
        
        // Filtre par mois
        if ($request->filled('mois')) {
            $query->whereMonth('date_facture', $request->mois);
        }
        
        // Filtre par année
        if ($request->filled('annee')) {
            $query->whereYear('date_facture', $request->annee);
        }
        
        // Recherche par établissement ou numéro de facture
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('numero_facture', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('etablissement', function($sub) use ($searchTerm) {
                      $sub->where('nom', 'like', '%' . $searchTerm . '%')
                          ->orWhere('sigle', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        $factures = $query->latest()->paginate(20);
        
        // Statistiques
        $stats = [
            'total' => Facture::count(),
            'total_impayees' => Facture::where('statut_paiement', 'impayee')->sum('montant_ttc'),
            'total_payees' => Facture::where('statut_paiement', 'payee')->sum('montant_ttc'),
            'total_payees_mois' => Facture::where('statut_paiement', 'payee')
                ->whereMonth('date_paiement', now()->month)
                ->sum('montant_ttc'),
            'nb_factures_emis' => Facture::whereMonth('date_facture', now()->month)->count(),
            'nb_impayees' => Facture::where('statut_paiement', 'impayee')->count(),
            'nb_payees' => Facture::where('statut_paiement', 'payee')->count(),
            'nb_annulees' => Facture::where('statut_paiement', 'annulee')->count(),
            'taux_recouvrement' => $this->calculerTauxRecouvrement(),
        ];
        
        // Liste des souscriptions pour le filtre
        $souscriptions = Souscription::with('etablissement')
            ->where('statut', 'active')
            ->latest()
            ->take(100)
            ->get();
        
        return view('components.super-admin.factures.index', compact('factures', 'stats', 'souscriptions'));
    }

    /**
     * Affiche les détails d'une facture (AJAX pour modal)
     */
    public function show($id)
    {
        Log::info('👁️ Consultation des détails d\'une facture', [
            'facture_id' => $id,
            'user' => Auth::user()->username
        ]);

        $facture = Facture::with(['etablissement', 'souscription.plan', 'devise', 'paiements'])
            ->findOrFail($id);
        
        $html = view('components.super-admin.factures.partials.modal-details', compact('facture'))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'facture' => $facture
        ]);
    }

    /**
     * Affiche l'aperçu de la facture (version imprimable) - POUR MODAL
     */
    public function preview($id)
    {
        Log::info('🖨️ Aperçu d\'une facture', [
            'facture_id' => $id,
            'user' => Auth::user()->username  
        ]);

        $facture = Facture::with(['etablissement', 'souscription.plan', 'devise', 'paiements'])
            ->findOrFail($id);
        
        $plateforme = Plateforme::first();
        
        $html = view('components.paiements-souscriptions.facture-souscription.facture-preview', compact('facture', 'plateforme'))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'facture' => $facture
        ]);
    }
    
    /**
     * Page de vérification publique d'une facture (via QR Code)
     */
    public function verifier($id)
    {
        Log::info('🔍 Vérification publique d\'une facture', [
            'facture_id' => $id,
            'ip' => request()->ip()
        ]);

        $facture = Facture::with(['etablissement', 'souscription.plan', 'devise'])
            ->findOrFail($id);
        
        $plateforme = Plateforme::first();
        
        return view('components.paiements-souscriptions.facture-souscription.verification', compact('facture', 'plateforme'));
    }
    
    /**
     * Affiche les factures impayées
     */
    public function impayees(Request $request)
    {
        Log::info('📄 Accès aux factures impayées', ['user' => Auth::user()->username]);
        
        $query = Facture::with(['etablissement', 'souscription.plan', 'devise'])
            ->where('statut_paiement', 'impayee');
        
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('numero_facture', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('etablissement', function($sub) use ($searchTerm) {
                      $sub->where('nom', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        $factures = $query->latest()->paginate(20);
        
        $stats = [
            'total_impayees' => Facture::where('statut_paiement', 'impayee')->sum('montant_ttc'),
            'nb_impayees' => Facture::where('statut_paiement', 'impayee')->count(),
            'total_en_retard' => Facture::where('statut_paiement', 'impayee')
                ->where('date_echeance', '<', now())
                ->sum('montant_ttc'),
            'nb_en_retard' => Facture::where('statut_paiement', 'impayee')
                ->where('date_echeance', '<', now())
                ->count(),
        ];
        
        return view('components.super-admin.factures.impayees', compact('factures', 'stats'));
    }

    /**
     * Affiche les factures payées
     */
    public function payees(Request $request)
    {
        Log::info('📄 Accès aux factures payées', ['user' => Auth::user()->username]);
        
        $query = Facture::with(['etablissement', 'souscription.plan', 'devise'])
            ->where('statut_paiement', 'payee');
        
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('numero_facture', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('etablissement', function($sub) use ($searchTerm) {
                      $sub->where('nom', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        $factures = $query->latest()->paginate(20);
        
        $stats = [
            'total_payees' => Facture::where('statut_paiement', 'payee')->sum('montant_ttc'),
            'nb_payees' => Facture::where('statut_paiement', 'payee')->count(),
        ];
        
        return view('components.super-admin.factures.payees', compact('factures', 'stats'));
    }

    /**
     * Affiche les factures en retard
     */
    public function enRetard(Request $request)
    {
        Log::info('📄 Accès aux factures en retard', ['user' => Auth::user()->username]);
        
        $query = Facture::with(['etablissement', 'souscription.plan', 'devise'])
            ->where('statut_paiement', 'impayee')
            ->where('date_echeance', '<', now());
        
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('numero_facture', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('etablissement', function($sub) use ($searchTerm) {
                      $sub->where('nom', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        $factures = $query->latest()->paginate(20);
        
        $stats = [
            'total_en_retard' => Facture::where('statut_paiement', 'impayee')
                ->where('date_echeance', '<', now())
                ->sum('montant_ttc'),
            'nb_en_retard' => Facture::where('statut_paiement', 'impayee')
                ->where('date_echeance', '<', now())
                ->count(),
            'retard_moyen_jours' => $this->calculerRetardMoyen(),
        ];
        
        return view('components.super-admin.factures.en-retard', compact('factures', 'stats'));
    }

    /**
     * Affiche les factures d'un mois spécifique
     */
    public function parMois($mois, $annee)
    {
        Log::info('📄 Accès aux factures du mois', [
            'mois' => $mois,
            'annee' => $annee,
            'user' => Auth::user()->username
        ]);
        
        $factures = Facture::with(['etablissement', 'souscription.plan', 'devise'])
            ->whereMonth('date_facture', $mois)
            ->whereYear('date_facture', $annee)
            ->latest()
            ->paginate(20);
        
        $stats = [
            'total' => $factures->sum('montant_ttc'),
            'nb_factures' => $factures->total(),
            'mois' => $mois,
            'annee' => $annee,
        ];
        
        return view('components.super-admin.factures.par-mois', compact('factures', 'stats', 'mois', 'annee'));
    }

    /**
     * Affiche le formulaire de création d'une facture manuelle
     */
    public function create()
    {
        $souscriptions = Souscription::with('etablissement', 'devise')
            ->where('statut', 'active')
            ->latest()
            ->get();
        
        return view('components.super-admin.factures.create', compact('souscriptions'));
    }

    /**
     * Crée une nouvelle facture manuellement
     */
    public function store(Request $request)
    {
        $request->validate([
            'souscription_id' => 'required|exists:souscriptions,id',
            'montant' => 'required|numeric|min:0',
            'periode_debut' => 'required|date',
            'periode_fin' => 'required|date|after:periode_debut',
            'date_echeance' => 'required|date|after:today',
            'description' => 'nullable|string|max:500',
        ]);

        Log::info('📄 Création manuelle d\'une facture', [
            'user' => Auth::user()->username,
            'souscription_id' => $request->souscription_id,
            'montant' => $request->montant
        ]);

        try {
            DB::transaction(function () use ($request) {
                $souscription = Souscription::with('etablissement', 'devise')->findOrFail($request->souscription_id);
                
                $facture = Facture::create([
                    'souscription_id' => $souscription->id,
                    'etablissement_id' => $souscription->etablissement_id,
                    'numero_facture' => $this->genererNumeroFacture(),
                    'date_facture' => now(),
                    'date_echeance' => $request->date_echeance,
                    'periode_debut' => $request->periode_debut,
                    'periode_fin' => $request->periode_fin,
                    'montant_ht' => $request->montant,
                    'montant_ttc' => $request->montant,
                    'devise_id' => $souscription->devise_id,
                    'statut_paiement' => 'impayee',
                    'notes' => $request->description,
                ]);
                
                HistoriqueSouscription::create([
                    'souscription_id' => $souscription->id,
                    'etablissement_id' => $souscription->etablissement_id,
                    'action' => 'creation_facture',
                    'utilisateur_id' => Auth::id(),
                    'motif' => 'Création manuelle de la facture ' . $facture->numero_facture,
                    'date_action' => now(),
                ]);
                
                Log::info('✅ Facture créée manuellement', [
                    'facture_id' => $facture->id,
                    'numero' => $facture->numero_facture
                ]);
            });
            
            return redirect()->route('dashboard.super-admin.factures.index')
                ->with('success', 'Facture créée avec succès.');
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la création de la facture', [
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Une erreur est survenue lors de la création de la facture.');
        }
    }

    /**
     * Marquer une facture comme payée (AJAX)
     */
    public function marquerPayee(Request $request, $id)
    {
        $request->validate([
            'mode_paiement' => 'required|string|in:carte_bancaire,virement,mobile_money,cash,prelevement',
            'reference_paiement' => 'nullable|string|max:100',
            'date_paiement' => 'required|date',
        ]);

        Log::info('💰 Marquage d\'une facture comme payée', [
            'facture_id' => $id,
            'user' => Auth::user()->username,
            'mode_paiement' => $request->mode_paiement
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $facture = Facture::with(['souscription', 'etablissement', 'devise'])->findOrFail($id);
                
                if ($facture->statut_paiement === 'payee') {
                    throw new \Exception('Cette facture est déjà payée.');
                }
                
                $facture->update([
                    'statut_paiement' => 'payee',
                    'mode_paiement' => $request->mode_paiement,
                    'transaction_id' => $request->reference_paiement,
                    'date_paiement' => $request->date_paiement,
                ]);
                
                // Créer l'entrée dans l'historique
                HistoriqueSouscription::create([
                    'souscription_id' => $facture->souscription_id,
                    'etablissement_id' => $facture->etablissement_id,
                    'action' => 'paiement',
                    'utilisateur_id' => Auth::id(),
                    'motif' => 'Paiement de la facture ' . $facture->numero_facture,
                    'details' => json_encode([
                        'montant' => $facture->montant_ttc,
                        'mode' => $request->mode_paiement,
                        'reference' => $request->reference_paiement,
                        'devise' => $facture->devise?->code
                    ]),
                    'date_action' => now(),
                ]);
                
                Log::info('✅ Facture marquée comme payée', [
                    'facture_id' => $id,
                    'numero' => $facture->numero_facture
                ]);
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Facture marquée comme payée avec succès.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors du marquage de la facture', [
                'facture_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Marquer une facture comme impayée (AJAX)
     */
    public function marquerImpayee($id)
    {
        Log::info('⚠️ Marquage d\'une facture comme impayée', [
            'facture_id' => $id,
            'user' => Auth::user()->username
        ]);

        try {
            $facture = Facture::with(['devise'])->findOrFail($id);
            
            if ($facture->statut_paiement === 'impayee') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cette facture est déjà impayée.'
                ], 422);
            }
            
            $facture->update([
                'statut_paiement' => 'impayee',
                'mode_paiement' => null,
                'transaction_id' => null,
                'date_paiement' => null,
            ]);
            
            Log::info('✅ Facture marquée comme impayée', [
                'facture_id' => $id,
                'numero' => $facture->numero_facture
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Facture marquée comme impayée avec succès.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors du marquage', [
                'facture_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }

    /**
     * Annuler une facture (AJAX)
     */
    public function annuler(Request $request, $id)
    {
        $request->validate([
            'motif' => 'required|string|min:10'
        ]);

        Log::info('❌ Annulation d\'une facture', [
            'facture_id' => $id,
            'user' => Auth::user()->username,
            'motif' => $request->motif
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $facture = Facture::with(['souscription', 'etablissement', 'devise'])->findOrFail($id);
                
                if ($facture->statut_paiement === 'payee') {
                    throw new \Exception('Impossible d\'annuler une facture déjà payée.');
                }
                
                $facture->update([
                    'statut_paiement' => 'annulee',
                    'notes' => $request->motif
                ]);
                
                HistoriqueSouscription::create([
                    'souscription_id' => $facture->souscription_id,
                    'etablissement_id' => $facture->etablissement_id,
                    'action' => 'annulation_facture',
                    'utilisateur_id' => Auth::id(),
                    'motif' => 'Annulation de la facture ' . $facture->numero_facture . ' - Motif: ' . $request->motif,
                    'date_action' => now(),
                ]);
                
                Log::info('✅ Facture annulée', [
                    'facture_id' => $id,
                    'numero' => $facture->numero_facture
                ]);
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Facture annulée avec succès.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'annulation', [
                'facture_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exporte les factures en CSV ou PDF
     */
    public function export($type, Request $request)
    {
        Log::info('📥 Export des factures', [
            'type' => $type,
            'user' => Auth::user()->username,
            'filters' => $request->only(['statut', 'mois', 'annee', 'search'])
        ]);

        $query = Facture::with(['etablissement', 'souscription.plan', 'devise']);
        
        // Appliquer les mêmes filtres que dans index()
        if ($request->filled('statut')) {
            $query->where('statut_paiement', $request->statut);
        }
        
        if ($request->filled('mois')) {
            $query->whereMonth('date_facture', $request->mois);
        }
        
        if ($request->filled('annee')) {
            $query->whereYear('date_facture', $request->annee);
        }
        
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('numero_facture', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('etablissement', function($sub) use ($searchTerm) {
                      $sub->where('nom', 'like', '%' . $searchTerm . '%')
                          ->orWhere('sigle', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        $factures = $query->orderBy('date_facture', 'desc')->get();
        
        if ($type === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="factures-' . date('Y-m-d') . '.csv"',
            ];
            
            $callback = function() use ($factures) {
                $file = fopen('php://output', 'w');
                fwrite($file, "\xEF\xBB\xBF"); // UTF-8 BOM
                
                // En-têtes CSV
                fputcsv($file, [
                    'ID', 'N° Facture', 'Établissement', 'Plan', 
                    'Montant HT', 'Montant TVA', 'Montant TTC', 'Devise',
                    'Date facture', 'Date échéance', 'Période début', 'Période fin',
                    'Statut', 'Date paiement', 'Mode paiement', 'Transaction ID'
                ]);
                
                foreach ($factures as $facture) {
                    fputcsv($file, [
                        $facture->id,
                        $facture->numero_facture,
                        $facture->etablissement->nom ?? 'N/A',
                        $facture->souscription->plan->nom_plan ?? 'N/A',
                        number_format($facture->montant_ht, 2, ',', ' '),
                        number_format($facture->montant_tva ?? 0, 2, ',', ' '),
                        number_format($facture->montant_ttc, 2, ',', ' '),
                        $facture->devise?->code ?? 'N/A', // ✅ Dynamique avec fallback
                        $facture->date_facture->format('d/m/Y'),
                        $facture->date_echeance->format('d/m/Y'),
                        $facture->periode_debut->format('d/m/Y'),
                        $facture->periode_fin->format('d/m/Y'),
                        $facture->statut_paiement,
                        $facture->date_paiement ? $facture->date_paiement->format('d/m/Y H:i') : '',
                        $facture->mode_paiement ?? '',
                        $facture->transaction_id ?? ''
                    ]);
                }
                
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        if ($type === 'pdf') {
            $pdf = Pdf::loadView('components.super-admin.factures.export-pdf', compact('factures'));
            return $pdf->download('factures-' . date('Y-m-d') . '.pdf');
        }
        
        return redirect()->back()->with('error', 'Format d\'export non supporté');
    }

    /**
     * Envoyer une facture par email (AJAX)
     */
    public function envoyer($id)
    {
        Log::info('📧 Envoi d\'une facture par email', [
            'facture_id' => $id,
            'user' => Auth::user()->username
        ]);

        try {
            $facture = Facture::with(['etablissement', 'souscription.plan', 'devise'])->findOrFail($id);
            $plateforme = Plateforme::first();
            
            $data = [
                'facture' => $facture,
                'etablissement' => $facture->etablissement,
                'souscription' => $facture->souscription,
                'plateforme' => $plateforme,
                'montant' => number_format($facture->montant_ttc, 0, ',', ' '),
                'devise' => $facture->devise?->code ?? 'CDF', // ✅ Dynamique avec fallback
            ];
            
            Mail::send('components.super-admin.emails.facture', $data, function($message) use ($facture, $plateforme) {
                $message->to($facture->etablissement->email)
                        ->subject('Facture ' . $facture->numero_facture . ' - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info('✅ Facture envoyée par email', [
                'facture_id' => $id,
                'email' => $facture->etablissement->email
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Facture envoyée avec succès.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'envoi de la facture', [
                'facture_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi de la facture.'
            ], 500);
        }
    }

    /**
     * Relancer une facture impayée (AJAX)
     */
    public function relancer($id)
    {
        Log::info('🔔 Relance d\'une facture impayée', [
            'facture_id' => $id,
            'user' => Auth::user()->username
        ]);

        try {
            $facture = Facture::with(['etablissement', 'souscription.plan', 'devise'])->findOrFail($id);
            
            if ($facture->statut_paiement !== 'impayee') {
                return response()->json([
                    'success' => false,
                    'message' => 'Seules les factures impayées peuvent être relancées.'
                ], 422);
            }
            
            $plateforme = Plateforme::first();
            $joursRetard = now()->diffInDays($facture->date_echeance);
            
            $data = [
                'facture' => $facture,
                'etablissement' => $facture->etablissement,
                'souscription' => $facture->souscription,
                'plateforme' => $plateforme,
                'jours_retard' => $joursRetard,
                'montant' => number_format($facture->montant_ttc, 0, ',', ' '),
                'devise' => $facture->devise?->code ?? 'CDF', // ✅ Dynamique avec fallback
            ];
            
            Mail::send('components.super-admin.emails.relance-facture', $data, function($message) use ($facture, $plateforme, $joursRetard) {
                $subject = $joursRetard > 0 
                    ? '[URGENT] Relance de paiement - Facture ' . $facture->numero_facture
                    : '[RAPPEL] Facture à échéance - ' . $facture->numero_facture;
                $message->to($facture->etablissement->email)
                        ->subject($subject . ' - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            // Mettre à jour la date de dernière notification
            $facture->update(['updated_at' => now()]);
            
            Log::info('✅ Relance envoyée', [
                'facture_id' => $id,
                'email' => $facture->etablissement->email
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Relance envoyée avec succès.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'envoi de la relance', [
                'facture_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi de la relance.'
            ], 500);
        }
    }

    /**
     * Générer le PDF d'une facture
     */
    public function generatePdf($id)
    {
        $facture = Facture::with(['etablissement', 'souscription.plan', 'devise'])->findOrFail($id);
        $plateforme = Plateforme::first();
        
        $pdf = Pdf::loadView('components.paiements-souscriptions.facture-souscription.pdf', compact('facture', 'plateforme'));
        
        return $pdf->download('facture-' . $facture->numero_facture . '.pdf');
    }

    /**
     * Télécharger le PDF d'une facture
     */
    public function download($id)
    {
        return $this->generatePdf($id);
    }

    /**
     * Affiche les statistiques globales (AJAX)
     */
    public function globalStats()
    {
        $stats = [
            'total' => Facture::count(),
            'total_montant' => Facture::sum('montant_ttc'),
            'impayees' => Facture::where('statut_paiement', 'impayee')->count(),
            'montant_impayees' => Facture::where('statut_paiement', 'impayee')->sum('montant_ttc'),
            'payees' => Facture::where('statut_paiement', 'payee')->count(),
            'montant_payees' => Facture::where('statut_paiement', 'payee')->sum('montant_ttc'),
            'en_retard' => Facture::where('statut_paiement', 'impayee')
                ->where('date_echeance', '<', now())
                ->count(),
            'montant_en_retard' => Facture::where('statut_paiement', 'impayee')
                ->where('date_echeance', '<', now())
                ->sum('montant_ttc'),
            'taux_recouvrement' => $this->calculerTauxRecouvrement(),
        ];
        
        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Affiche les statistiques mensuelles (AJAX)
     */
    public function monthlyStats(Request $request)
    {
        $annee = $request->get('annee', now()->year);
        $stats = [];
        
        for ($mois = 1; $mois <= 12; $mois++) {
            $stats[$mois] = [
                'mois' => $mois,
                'nom_mois' => date('F', mktime(0, 0, 0, $mois, 1)),
                'total' => Facture::whereMonth('date_facture', $mois)
                    ->whereYear('date_facture', $annee)
                    ->sum('montant_ttc'),
                'payees' => Facture::whereMonth('date_facture', $mois)
                    ->whereYear('date_facture', $annee)
                    ->where('statut_paiement', 'payee')
                    ->sum('montant_ttc'),
                'impayees' => Facture::whereMonth('date_facture', $mois)
                    ->whereYear('date_facture', $annee)
                    ->where('statut_paiement', 'impayee')
                    ->sum('montant_ttc'),
                'nb_factures' => Facture::whereMonth('date_facture', $mois)
                    ->whereYear('date_facture', $annee)
                    ->count(),
            ];
        }
        
        return response()->json([
            'success' => true,
            'stats' => $stats,
            'annee' => $annee
        ]);
    }

    /**
     * Génère les factures mensuelles (cron job)
     */
    public function generateMonthly()
    {
        Log::info('📊 Génération automatique des factures mensuelles', [
            'user' => Auth::user()->username
        ]);

        try {
            $souscriptions = Souscription::with(['plan', 'etablissement', 'devise'])
                ->where('statut', 'active')
                ->where('auto_renouvellement', true)
                ->where(function($q) {
                    $q->whereNull('date_prochaine_facture')
                      ->orWhere('date_prochaine_facture', '<=', now());
                })
                ->get();

            $count = 0;
            
            foreach ($souscriptions as $souscription) {
                DB::transaction(function () use ($souscription, &$count) {
                    
                    $periodeDebut = $souscription->date_prochaine_facture ?? $souscription->date_debut;
                    $periodeFin = date('Y-m-d', strtotime($periodeDebut . ' +1 month'));
                    
                    $facture = Facture::create([
                        'souscription_id' => $souscription->id,
                        'etablissement_id' => $souscription->etablissement_id,
                        'numero_facture' => $this->genererNumeroFacture(),
                        'date_facture' => now(),
                        'date_echeance' => now()->addDays(15),
                        'periode_debut' => $periodeDebut,
                        'periode_fin' => $periodeFin,
                        'montant_ht' => $souscription->montant_souscrit,
                        'montant_ttc' => $souscription->montant_souscrit,
                        'devise_id' => $souscription->devise_id,
                        'statut_paiement' => 'impayee',
                    ]);

                    $souscription->update([
                        'date_prochaine_facture' => $periodeFin
                    ]);

                    // Envoyer un email de notification
                    $this->sendInvoiceNotification($souscription->etablissement, $souscription, $facture);
                    
                    $count++;
                });
            }

            Log::info('✅ Factures mensuelles générées', [
                'count' => $count,
                'user' => Auth::user()->username
            ]);

            return response()->json([
                'success' => true,
                'message' => $count . ' factures générées avec succès',
                'count' => $count
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la génération des factures', [
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la génération des factures.'
            ], 500);
        }
    }

    /**
     * Calcule le taux de recouvrement
     */
    private function calculerTauxRecouvrement()
    {
        $total = Facture::sum('montant_ttc');
        $paye = Facture::where('statut_paiement', 'payee')->sum('montant_ttc');
        
        if ($total == 0) {
            return 0;
        }
        
        return round(($paye / $total) * 100, 2);
    }

    /**
     * Calcule le retard moyen en jours
     */
    private function calculerRetardMoyen()
    {
        $facturesEnRetard = Facture::where('statut_paiement', 'impayee')
            ->where('date_echeance', '<', now())
            ->get();
        
        if ($facturesEnRetard->isEmpty()) {
            return 0;
        }
        
        $totalRetard = 0;
        foreach ($facturesEnRetard as $facture) {
            $totalRetard += now()->diffInDays($facture->date_echeance);
        }
        
        return round($totalRetard / $facturesEnRetard->count(), 1);
    }

    /**
     * Génère un numéro de facture unique
     */
    private function genererNumeroFacture()
    {
        $prefix = 'FACT-' . date('Ym') . '-';
        $lastFacture = Facture::where('numero_facture', 'like', $prefix . '%')
            ->orderBy('numero_facture', 'desc')
            ->first();
        
        if ($lastFacture) {
            $lastNumber = intval(substr($lastFacture->numero_facture, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        return $prefix . $newNumber;
    }

    /**
     * Envoie une notification de facture par email
     */
    private function sendInvoiceNotification($etablissement, $souscription, $facture)
    {
        try {
            $plateforme = Plateforme::first();
            
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'facture' => $facture,
                'plateforme' => $plateforme,
                'montant' => number_format($facture->montant_ttc, 0, ',', ' '),
                'devise' => $facture->devise?->code ?? 'CDF', // ✅ Dynamique avec fallback
            ];
            
            Mail::send('components.super-admin.emails.nouvelle-facture', $data, function($message) use ($etablissement, $plateforme) {
                $message->to($etablissement->email)
                        ->subject('Nouvelle facture disponible - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info('✅ Email de nouvelle facture envoyé', ['email' => $etablissement->email]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email nouvelle facture', ['error' => $e->getMessage()]);
        }
    }

    // ============================================
    // MÉTHODES POUR ADMIN ÉCOLE (AVEC ISOLATION)
    // ============================================

    /**
     * Récupérer l'établissement de l'utilisateur connecté (admin école)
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
 * Affiche la liste des factures de l'établissement connecté
 */
public function indexEcole(Request $request)
{
    $etablissementId = $this->getEtablissementId();
    
    if (!$etablissementId) {
        abort(403, 'Aucun établissement associé à votre compte');
    }
    
    Log::info('📄 Accès à la liste des factures (admin école)', [
        'user' => Auth::user()->username,
        'etablissement_id' => $etablissementId,
        'filters' => $request->only(['statut', 'mois', 'annee', 'search'])
    ]);

    $query = Facture::with(['souscription.plan', 'devise'])  // ✅ Devise bien chargée
        ->where('etablissement_id', $etablissementId);
    
    // Filtre par statut
    if ($request->filled('statut')) {
        $query->where('statut_paiement', $request->statut);
    }
    
    // Filtre par mois
    if ($request->filled('mois')) {
        $query->whereMonth('date_facture', $request->mois);
    }
    
    // Filtre par année
    if ($request->filled('annee')) {
        $query->whereYear('date_facture', $request->annee);
    }
    
    // Recherche par numéro de facture
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where('numero_facture', 'like', '%' . $searchTerm . '%');
    }
    
    $factures = $query->latest()->paginate(15);
    
    // ✅ DEBUG : Vérifier la devise de la première facture
    if ($factures->isNotEmpty()) {
        $firstFacture = $factures->first();
        Log::info('🔍 Vérification devise facture', [
            'facture_id' => $firstFacture->id,
            'devise_id' => $firstFacture->devise_id,
            'devise_code' => $firstFacture->devise?->code,
            'devise_loaded' => $firstFacture->relationLoaded('devise')
        ]);
    }
    
    // Statistiques
    $stats = [
        'total' => Facture::where('etablissement_id', $etablissementId)->count(),
        'total_impayees' => Facture::where('etablissement_id', $etablissementId)
            ->where('statut_paiement', 'impayee')
            ->sum('montant_ttc'),
        'total_payees' => Facture::where('etablissement_id', $etablissementId)
            ->where('statut_paiement', 'payee')
            ->sum('montant_ttc'),
        'total_payees_mois' => Facture::where('etablissement_id', $etablissementId)
            ->where('statut_paiement', 'payee')
            ->whereMonth('date_paiement', now()->month)
            ->sum('montant_ttc'),
        'nb_factures_emis' => Facture::where('etablissement_id', $etablissementId)
            ->whereMonth('date_facture', now()->month)
            ->count(),
        'nb_impayees' => Facture::where('etablissement_id', $etablissementId)
            ->where('statut_paiement', 'impayee')
            ->count(),
        'nb_payees' => Facture::where('etablissement_id', $etablissementId)
            ->where('statut_paiement', 'payee')
            ->count(),
        'nb_annulees' => Facture::where('etablissement_id', $etablissementId)
            ->where('statut_paiement', 'annulee')
            ->count(),
        'taux_recouvrement' => $this->calculerTauxRecouvrementEcole($etablissementId),
    ];
    
    return view('components.factures-abonnements.index', compact('factures', 'stats'));
}

/**
 * Calcule le taux de recouvrement pour un établissement spécifique
 */
private function calculerTauxRecouvrementEcole($etablissementId)
{
    $total = Facture::where('etablissement_id', $etablissementId)->sum('montant_ttc');
    $paye = Facture::where('etablissement_id', $etablissementId)
        ->where('statut_paiement', 'payee')
        ->sum('montant_ttc');
    
    if ($total == 0) {
        return 0;
    }
    
    return round(($paye / $total) * 100, 2);
}
    /**
     * Affiche les détails d'une facture pour l'établissement
     */
    public function showEcole($id)
    {
        $etablissementId = $this->getEtablissementId();
        
        if (!$etablissementId) {
            abort(403, 'Aucun établissement associé à votre compte');
        }
        
        Log::info('👁️ Consultation des détails d\'une facture (admin école)', [
            'facture_id' => $id,
            'user' => Auth::user()->username,
            'etablissement_id' => $etablissementId
        ]);

        $facture = Facture::with(['etablissement', 'souscription.plan', 'devise', 'paiements'])
            ->where('etablissement_id', $etablissementId)
            ->findOrFail($id);
        
        $html = view('components.factures-abonnements.partials.modal-details', compact('facture'))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'facture' => $facture
        ]);
    }

    /**
     * Affiche l'aperçu de la facture pour l'établissement
     */
    public function previewEcole($id)
    {
        $etablissementId = $this->getEtablissementId();
        
        if (!$etablissementId) {
            abort(403, 'Aucun établissement associé à votre compte');
        }
        
        $facture = Facture::with(['etablissement', 'souscription.plan', 'devise', 'paiements'])
            ->where('etablissement_id', $etablissementId)
            ->findOrFail($id);
        
        $plateforme = Plateforme::first();
        
        $html = view('components/factures-abonnements/preview-facture', compact('facture', 'plateforme'))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'facture' => $facture
        ]);
    }
    /**
 * Page de vérification publique d'une facture (via QR Code) pour admin école
 */
public function verifierEcole($id)
{
    $etablissementId = $this->getEtablissementId();
    
    if (!$etablissementId) {
        abort(403, 'Aucun établissement associé à votre compte');
    }
    
    Log::info('🔍 Vérification publique d\'une facture (admin école)', [
        'facture_id' => $id,
        'user' => Auth::user()->username,
        'ip' => request()->ip()
    ]);

    $facture = Facture::with(['etablissement', 'souscription.plan', 'devise'])
        ->where('etablissement_id', $etablissementId)
        ->findOrFail($id);
    
    $plateforme = Plateforme::first();
    
    return view('components/factures-abonnements/factures-verification', compact('facture', 'plateforme'));
}
    /**
 * Télécharge la facture en PDF pour l'établissement
 */
public function downloadEcole($id)
{
    $etablissementId = $this->getEtablissementId();
    
    if (!$etablissementId) {
        abort(403, 'Aucun établissement associé à votre compte');
    }
    
    $facture = Facture::with(['etablissement', 'souscription.plan', 'devise', 'paiements'])
        ->where('etablissement_id', $etablissementId)
        ->findOrFail($id);
    
    $plateforme = Plateforme::first();
    
    // ✅ Utiliser la même vue que l'aperçu (format thermique)
    $pdf = Pdf::loadView('components/factures-abonnements/preview-facture', compact('facture', 'plateforme'));
    
    // ✅ Définir le format du papier pour correspondre à l'aperçu thermique (80mm)
    $pdf->setPaper([0, 0, 226.77, 500], 'portrait'); // 80mm en points (1mm = 2.83465 points)
    
    return $pdf->download('facture-' . $facture->numero_facture . '.pdf');
}

    /**
     * Imprime la facture (version imprimable)
     */
    public function printEcole($id)
    {
        $etablissementId = $this->getEtablissementId();
        
        if (!$etablissementId) {
            abort(403, 'Aucun établissement associé à votre compte');
        }
        
        $facture = Facture::with(['etablissement', 'souscription.plan', 'devise'])
            ->where('etablissement_id', $etablissementId)
            ->findOrFail($id);
        
        $plateforme = Plateforme::first();
        
        return view('components.etablissements.factures.print', compact('facture', 'plateforme'));
    }

    /**
     * Statistiques des factures de l'établissement (AJAX)
     */
    public function statsEcole()
    {
        $etablissementId = $this->getEtablissementId();
        
        if (!$etablissementId) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun établissement associé'
            ], 403);
        }
        
        $stats = [
            'total' => Facture::where('etablissement_id', $etablissementId)->count(),
            'total_montant' => Facture::where('etablissement_id', $etablissementId)->sum('montant_ttc'),
            'impayees' => Facture::where('etablissement_id', $etablissementId)
                ->where('statut_paiement', 'impayee')
                ->count(),
            'montant_impayees' => Facture::where('etablissement_id', $etablissementId)
                ->where('statut_paiement', 'impayee')
                ->sum('montant_ttc'),
            'payees' => Facture::where('etablissement_id', $etablissementId)
                ->where('statut_paiement', 'payee')
                ->count(),
            'montant_payees' => Facture::where('etablissement_id', $etablissementId)
                ->where('statut_paiement', 'payee')
                ->sum('montant_ttc'),
            'en_retard' => Facture::where('etablissement_id', $etablissementId)
                ->where('statut_paiement', 'impayee')
                ->where('date_echeance', '<', now())
                ->count(),
            'montant_en_retard' => Facture::where('etablissement_id', $etablissementId)
                ->where('statut_paiement', 'impayee')
                ->where('date_echeance', '<', now())
                ->sum('montant_ttc'),
            'derniere_facture' => Facture::where('etablissement_id', $etablissementId)
                ->latest()
                ->first(),
            'premiere_facture' => Facture::where('etablissement_id', $etablissementId)
                ->oldest()
                ->first(),
        ];
        
        // Calcul du taux de recouvrement
        if ($stats['total_montant'] > 0) {
            $stats['taux_recouvrement'] = round(($stats['montant_payees'] / $stats['total_montant']) * 100, 2);
        } else {
            $stats['taux_recouvrement'] = 0;
        }
        
        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }
}