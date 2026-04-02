<?php
// app/Http/Controllers/PaiementAbonnementController.php

namespace App\Http\Controllers;

use App\Models\Souscription;
use App\Models\Facture;
use App\Models\PaiementSouscription;
use App\Models\HistoriqueSouscription;
use App\Models\Utilisateur;
use App\Models\Plan;
use App\Models\PawaPayTransaction;
use App\Services\PawaPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PaiementAbonnementController extends Controller
{
    protected $pawaPay;

    public function __construct(PawaPayService $pawaPay)
    {
        $this->pawaPay = $pawaPay;
    }

    /**
     * Affiche la page de paiement pour l'admin école
     */
    public function index($souscriptionId = null)
    {
        $user = Auth::user();
        $etablissementId = $user->personne->etablissement_id ?? null;
        
        if (!$etablissementId) {
            return redirect()->route('accueil.index')
                ->with('error', 'Aucun établissement associé à votre compte.');
        }
        
        if ($souscriptionId) {
            $souscription = Souscription::with(['etablissement', 'plan'])
                ->where('id', $souscriptionId)
                ->where('etablissement_id', $etablissementId)
                ->firstOrFail();
        } else {
            $souscription = Souscription::with(['etablissement', 'plan'])
                ->where('etablissement_id', $etablissementId)
                ->whereIn('statut', ['active', 'expiree', 'suspendue'])
                ->latest()
                ->first();
            
            if (!$souscription) {
                return redirect()->route('accueil.index')
                    ->with('error', 'Aucune souscription trouvée pour votre établissement.');
            }
        }
        
        $devise = \App\Models\Devise::withoutGlobalScopes()
            ->where('id', $souscription->devise_id)
            ->first();
        
        $souscription->setRelation('devise', $devise);
        
        $plans = Plan::withoutGlobalScopes()
            ->where('actif', 1)
            ->where('visible_public', 1)
            ->orderBy('prix_mensuel', 'asc')
            ->get();
        
        $facture = $souscription->factures()
            ->where('statut_paiement', 'impayee')
            ->latest()
            ->first();
        
        $montantMensuel = (float) $souscription->montant_souscrit;
        $montantTrimestriel = $montantMensuel * 3;
        $montantSemestriel = $montantMensuel * 6;
        $montantAnnuel = $montantMensuel * 12;
        
        $operateurs = $this->pawaPay->getAvailableOperators('CD');
        
        $optionsPaiement = [
            'mensuel' => [
                'label' => '1 mois',
                'montant' => $montantMensuel,
                'mois' => 1,
                'badge' => 'Flexible',
                'economie' => 0
            ],
            'trimestriel' => [
                'label' => '3 mois',
                'montant' => $montantTrimestriel,
                'mois' => 3,
                'badge' => 'Populaire',
                'economie' => 0
            ],
            'semestriel' => [
                'label' => '6 mois',
                'montant' => $montantSemestriel,
                'mois' => 6,
                'badge' => 'Économie 5%',
                'economie' => 5
            ],
            'annuel' => [
                'label' => '12 mois',
                'montant' => $montantAnnuel,
                'mois' => 12,
                'badge' => 'Économie 10%',
                'economie' => 10
            ]
        ];
        
        return view('components.paiements-souscriptions.index', compact(
            'souscription', 
            'facture', 
            'optionsPaiement', 
            'montantMensuel', 
            'plans',
            'operateurs'
        ));
    }

    /**
     * Initie un paiement via PawaPay
     */
    public function initier(Request $request)
    {
        // Log pour déboguer
        Log::info('🔵 [PAIEMENT] initier appelé', [
            'all_data' => $request->all(),
            'changer_plan' => $request->changer_plan,
            'nouveau_plan_id' => $request->nouveau_plan_id
        ]);
        
        // Règles de validation
        // Règles de validation
$rules = [
    'souscription_id' => 'required|exists:souscriptions,id',
    'montant' => 'required|numeric|min:0',
    'mode_paiement' => 'required|in:mobile_money,carte_bancaire,transfert',
    'telephone' => 'required_if:mode_paiement,mobile_money|nullable|regex:/^[\+]?[0-9]{9,13}$/',
    'operateur' => 'required_if:mode_paiement,mobile_money|nullable|string',
    'duree' => 'required|in:mensuel,trimestriel,semestriel,annuel',
    'changer_plan' => 'nullable|boolean',
];
        
        // Ajouter la règle pour nouveau_plan_id seulement si changer_plan est activé
        if ($request->changer_plan == 1) {
            $rules['nouveau_plan_id'] = 'required|exists:plans,id';
        }
        
        $validator = Validator::make($request->all(), $rules);
        
        if ($validator->fails()) {
            Log::warning('⚠️ [PAIEMENT] Validation échouée', [
                'errors' => $validator->errors()->toArray()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $souscription = Souscription::with(['etablissement', 'plan', 'devise'])
            ->where('id', $request->souscription_id)
            ->firstOrFail();
        
        $this->authorizeAccess($souscription);
        
        // Traitement du changement de plan
        $nouveauPlan = null;
        $prixMensuelUtilise = (float) $souscription->montant_souscrit;
        
        if ($request->changer_plan == 1 && $request->nouveau_plan_id) {
            $nouveauPlan = Plan::withoutGlobalScopes()
                ->where('id', $request->nouveau_plan_id)
                ->where('actif', 1)
                ->first();
            
            if (!$nouveauPlan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le plan sélectionné n\'est pas disponible.'
                ], 400);
            }
            
            $prixMensuelUtilise = (float) $nouveauPlan->prix_mensuel;
            
            Log::info('🔄 [PAIEMENT] Changement de plan', [
                'ancien_plan' => $souscription->plan_id,
                'nouveau_plan' => $nouveauPlan->id,
                'nouveau_prix' => $prixMensuelUtilise
            ]);
        }
        
        // Générer une référence unique
        $reference = $this->pawaPay->generateReference();
        
        // Données de la transaction
        $transactionData = [
            'souscription_id' => $souscription->id,
            'montant' => $request->montant,
            'duree' => $request->duree,
            'mode_paiement' => $request->mode_paiement,
            'telephone' => $request->telephone,
            'operateur' => $request->operateur,
            'devise_id' => $souscription->devise_id,
            'etablissement_id' => $souscription->etablissement_id,
            'changer_plan' => $request->changer_plan ?? 0,
            'nouveau_plan_id' => $nouveauPlan ? $nouveauPlan->id : null,
            'nouveau_plan_prix' => $prixMensuelUtilise,
            'ancien_plan_id' => $souscription->plan_id,
            'date_initiation' => now()
        ];
        
        // Sauvegarder en session
        session(['paiement_en_cours' => array_merge($transactionData, ['reference' => $reference])]);
        
        // Si mode Mobile Money, appeler PawaPay
        if ($request->mode_paiement === 'mobile_money') {
            return $this->initierMobileMoney($request, $souscription, $reference, $transactionData);
        }
        
        // Pour les autres modes
        return response()->json([
            'success' => false,
            'message' => 'Ce mode de paiement sera bientôt disponible'
        ], 400);
    }

    /**
     * Initialiser un paiement Mobile Money via PawaPay
     */
    private function initierMobileMoney($request, $souscription, $reference, $transactionData)
    {
        Log::info('🔵 [PAIEMENT] initierMobileMoney appelé', [
            'reference' => $reference,
            'montant' => $request->montant,
            'telephone' => $request->telephone,
            'operateur' => $request->operateur
        ]);
        
        // Appeler l'API PawaPay
        $deposit = $this->pawaPay->createDeposit([
            'reference' => $reference,
            'amount' => $request->montant,
            'currency' => $souscription->devise->code ?? 'CDF',
            'operator_id' => $request->operateur,
            'payer_id' => $request->telephone,
            'description' => "Paiement abonnement SchoolApp - {$souscription->etablissement->nom}",
            'callback_url' => route('pawapay.callback'),
            'metadata' => [
                'paiement_reference' => $reference,
                'souscription_id' => $souscription->id,
                'etablissement_id' => $souscription->etablissement_id,
                'user_id' => Auth::id(),
                'transaction_data' => $transactionData
            ]
        ]);
        
        Log::info('🔵 [PAIEMENT] Réponse PawaPay', [
            'success' => $deposit['success'],
            'message' => $deposit['message'] ?? null
        ]);
        
        if (!$deposit['success']) {
            // Nettoyer la session
            session()->forget('paiement_en_cours');
            
            return response()->json([
                'success' => false,
                'message' => $deposit['message']
            ], 400);
        }
        
        // Rediriger vers la page de confirmation
        $redirectUrl = route('admin.paiement-abonnement.mobile-money', [
            'reference' => $reference,
            'montant' => $request->montant,
            'telephone' => $request->telephone,
            'operateur' => $request->operateur
        ]);
        
        return response()->json([
            'success' => true,
            'redirect' => $redirectUrl,
            'reference' => $reference,
            'message' => 'Paiement initialisé'
        ]);
    }

    /**
     * Affiche la page de paiement Mobile Money (GET)
     */
    public function mobileMoney($reference, $montant, $telephone, $operateur)
    {
        Log::info('🔵 [PAIEMENT] mobileMoney appelé', [
            'reference' => $reference,
            'montant' => $montant,
            'telephone' => $telephone,
            'operateur' => $operateur
        ]);
        
        $paiementData = session('paiement_en_cours');
        
        if (!$paiementData || $paiementData['reference'] !== $reference) {
            return redirect()->route('admin.paiement-abonnement.index')
                ->with('error', 'Session de paiement expirée. Veuillez recommencer.');
        }
        
        $transaction = PawaPayTransaction::where('reference', $reference)->first();
        
        return view('components.paiements-souscriptions.mobile-money', [
            'reference' => $reference,
            'montant' => $montant,
            'telephone' => $telephone,
            'operateur' => $operateur,
            'transaction' => $transaction
        ]);
    }

    /**
     * Webhook de confirmation de paiement PawaPay
     */
    public function webhookPawaPay(Request $request)
    {
        Log::info('📞 [PAIEMENT] Webhook PawaPay reçu', [
            'payload' => $request->all()
        ]);
        
        $reference = $request->input('reference');
        $status = $request->input('status');
        $transactionId = $request->input('transactionId');
        $amount = $request->input('amount', 0);
        
        if (!$reference) {
            return response()->json(['error' => 'Missing reference'], 400);
        }
        
        $pawaPayTransaction = $this->pawaPay->updateTransactionStatus($reference, $status, $request->all());
        
        if (!$pawaPayTransaction) {
            Log::warning('⚠️ [PAIEMENT] Transaction PawaPay non trouvée', ['reference' => $reference]);
            return response()->json(['error' => 'Transaction not found'], 404);
        }
        
        $paiementData = session('paiement_en_cours');
        
        if (!$paiementData || $paiementData['reference'] !== $reference) {
            Log::warning('⚠️ [PAIEMENT] Paiement non trouvé en session', ['reference' => $reference]);
            return response()->json(['error' => 'Payment session not found'], 404);
        }
        
        if (in_array($status, ['SUCCESS', 'COMPLETED'])) {
            $this->traiterPaiementReussi($paiementData, $transactionId, $amount, $pawaPayTransaction);
        } else {
            $this->traiterPaiementEchoue($paiementData, $reference);
        }
        
        return response()->json(['success' => true]);
    }

    /**
     * Traiter un paiement réussi
     */
    private function traiterPaiementReussi($paiementData, $transactionId, $amountRecu, $pawaPayTransaction)
    {
        DB::transaction(function () use ($paiementData, $transactionId, $amountRecu, $pawaPayTransaction) {
            
            $souscription = Souscription::with(['etablissement', 'devise'])
                ->where('id', $paiementData['souscription_id'])
                ->first();
            
            if (!$souscription) {
                throw new \Exception('Souscription non trouvée');
            }
            
            if ($paiementData['changer_plan'] == 1 && $paiementData['nouveau_plan_id']) {
                $souscription->update([
                    'plan_id' => $paiementData['nouveau_plan_id'],
                    'montant_souscrit' => $paiementData['nouveau_plan_prix']
                ]);
                
                Log::info('🔄 [PAIEMENT] Plan modifié', [
                    'souscription_id' => $souscription->id,
                    'nouveau_plan' => $paiementData['nouveau_plan_id']
                ]);
            }
            
            $facture = Facture::create([
                'souscription_id' => $souscription->id,
                'etablissement_id' => $souscription->etablissement_id,
                'numero_facture' => Facture::genererNumeroFacture(),
                'date_facture' => now(),
                'date_echeance' => now()->addDays(15),
                'periode_debut' => now(),
                'periode_fin' => now()->addMonth(),
                'montant_ht' => $paiementData['montant'],
                'montant_ttc' => $paiementData['montant'],
                'devise_id' => $paiementData['devise_id'],
                'statut_paiement' => 'payee',
                'date_paiement' => now(),
                'transaction_id' => $transactionId,
                'mode_paiement' => $paiementData['mode_paiement']
            ]);
            
            $paiement = PaiementSouscription::create([
                'facture_id' => $facture->id,
                'souscription_id' => $souscription->id,
                'etablissement_id' => $paiementData['etablissement_id'],
                'montant' => $paiementData['montant'],
                'devise_id' => $paiementData['devise_id'],
                'mode_paiement' => $paiementData['mode_paiement'],
                'reference_paiement' => $paiementData['reference'],
                'statut' => 'reussi',
                'date_paiement' => now(),
                'details' => json_encode([
                    'telephone' => $paiementData['telephone'],
                    'operateur' => $paiementData['operateur'],
                    'duree' => $paiementData['duree'],
                    'numero_transaction' => $transactionId,
                    'montant_recu' => $amountRecu,
                    'changer_plan' => $paiementData['changer_plan'] ?? 0,
                    'nouveau_plan_id' => $paiementData['nouveau_plan_id'] ?? null,
                    'pawapay_transaction_id' => $pawaPayTransaction->id
                ])
            ]);
            
            $pawaPayTransaction->update([
                'paiement_souscription_id' => $paiement->id,
                'facture_id' => $facture->id,
                'status' => 'success'
            ]);
            
            $montantPaye = (float) $paiementData['montant'];
            $prixMensuel = (float) ($paiementData['changer_plan'] == 1 
                ? $paiementData['nouveau_plan_prix'] 
                : $souscription->montant_souscrit);
            
            $nombreMois = floor($montantPaye / $prixMensuel);
            $reste = $montantPaye % $prixMensuel;
            
            if ($souscription->estActive() && $souscription->date_fin->isFuture()) {
                $dateDebut = $souscription->date_fin;
            } else {
                $dateDebut = Carbon::today();
            }
            
            $nouvelleDateFin = $dateDebut->copy()->addMonths($nombreMois);
            if ($reste > 0) {
                $joursSupp = floor(($reste / $prixMensuel) * 30);
                $nouvelleDateFin = $nouvelleDateFin->addDays($joursSupp);
            }
            
            $souscription->update([
                'statut' => 'active',
                'date_fin' => $nouvelleDateFin,
                'auto_renouvellement' => true,
                'date_resiliation' => null,
                'motif_resiliation' => null
            ]);
            
            $etablissement = $souscription->etablissement;
            if (!$etablissement->active) {
                $etablissement->update(['active' => true]);
            }
            
            Utilisateur::whereHas('personne', function($q) use ($etablissement) {
                $q->where('etablissement_id', $etablissement->id);
            })->update(['actif' => true]);
            
            $motif = "Paiement de {$montantPaye} {$souscription->devise->code} - +{$nombreMois} mois (PawaPay)";
            if ($paiementData['changer_plan'] == 1 && $paiementData['nouveau_plan_id']) {
                $motif .= " + Changement de plan";
            }
            
            HistoriqueSouscription::create([
                'souscription_id' => $souscription->id,
                'etablissement_id' => $etablissement->id,
                'action' => $paiementData['changer_plan'] == 1 ? 'changement_plan_paiement' : 'paiement',
                'utilisateur_id' => null,
                'motif' => $motif,
                'details' => json_encode([
                    'reference' => $paiementData['reference'],
                    'transaction_id' => $transactionId,
                    'nouvelle_date_fin' => $nouvelleDateFin->format('Y-m-d'),
                    'changer_plan' => $paiementData['changer_plan'] ?? 0,
                    'nouveau_plan_id' => $paiementData['nouveau_plan_id'] ?? null
                ]),
                'date_action' => now()
            ]);
            
            session()->forget('paiement_en_cours');
            
            Log::info('✅ [PAIEMENT] Paiement confirmé', [
                'reference' => $paiementData['reference'],
                'etablissement' => $etablissement->nom,
                'montant' => $montantPaye,
                'mois' => $nombreMois
            ]);
        });
    }

    /**
     * Traiter un paiement échoué
     */
    private function traiterPaiementEchoue($paiementData, $reference)
    {
        session()->forget('paiement_en_cours');
        
        Log::warning('⚠️ [PAIEMENT] Paiement échoué', [
            'reference' => $reference,
            'etablissement_id' => $paiementData['etablissement_id'] ?? null
        ]);
    }

    /**
     * Vérifie le statut d'un paiement (AJAX)
     */
    public function verifierStatut($reference)
    {
        $paiementData = session('paiement_en_cours');
        
        if (!$paiementData || $paiementData['reference'] !== $reference) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Session de paiement expirée'
            ], 404);
        }
        
        $paiement = PaiementSouscription::with(['souscription', 'devise'])
            ->where('reference_paiement', $reference)
            ->first();
        
        if ($paiement && $paiement->statut === 'reussi') {
            $details = json_decode($paiement->details, true);
            return response()->json([
                'status' => 'reussi',
                'reference' => $reference,
                'montant' => number_format($paiement->montant, 0, ',', ' '),
                'devise' => $paiement->devise->code ?? 'CDF',
                'nouvelle_date_fin' => $details['nouvelle_date_fin'] ?? null,
                'message' => 'Paiement confirmé avec succès !'
            ]);
        }
        
        $pawaPayTransaction = PawaPayTransaction::where('reference', $reference)->first();
        
        if ($pawaPayTransaction) {
            return response()->json([
                'status' => $pawaPayTransaction->status,
                'reference' => $reference,
                'message' => $this->getStatusMessage($pawaPayTransaction->status)
            ]);
        }
        
        return response()->json([
            'status' => 'en_attente',
            'reference' => $reference,
            'message' => 'Paiement en attente de confirmation...'
        ]);
    }

/**
 * Récupère les opérateurs PawaPay disponibles avec leurs logos
 */
public function getOperators(Request $request)
{
    $countryCode = $request->get('country', 'COD'); // ✅ CORRIGÉ : CD → COD
    $operators = $this->pawaPay->getAvailableOperators($countryCode);
    
    return response()->json([
        'success' => true,
        'operators' => $operators
    ]);
}
    /**
     * Vérifie le statut d'une transaction PawaPay
     */
    public function checkPawaPayStatus($reference)
    {
        $status = $this->pawaPay->getTransactionStatus($reference);
        
        return response()->json($status);
    }

    /**
     * Health check PawaPay
     */
    public function pawaPayHealth()
    {
        $isHealthy = $this->pawaPay->healthCheck();
        
        return response()->json([
            'success' => $isHealthy,
            'service' => 'PawaPay',
            'environment' => config('services.pawapay.env', 'sandbox')
        ]);
    }

    /**
     * Message selon le statut
     */
    private function getStatusMessage($status)
    {
        return match ($status) {
            'success' => 'Paiement confirmé !',
            'failed' => 'Le paiement a échoué',
            'expired' => 'Le paiement a expiré',
            'cancelled' => 'Le paiement a été annulé',
            default => 'Paiement en attente de confirmation...'
        };
    }

    /**
     * Affiche l'historique des paiements
     */
    public function historique()
    {
        $paiements = PaiementSouscription::with(['facture', 'souscription', 'devise'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $stats = [
            'total' => PaiementSouscription::where('statut', 'reussi')->sum('montant'),
            'nombre' => PaiementSouscription::where('statut', 'reussi')->count(),
            'dernier' => PaiementSouscription::where('statut', 'reussi')->latest()->first()
        ];
        
        return view('admin.paiement-abonnement.historique', compact('paiements', 'stats'));
    }

    /**
     * Télécharge le reçu d'un paiement
     */
    public function downloadReceipt($paiementId)
    {
        $paiement = PaiementSouscription::with(['facture', 'souscription', 'devise'])
            ->where('id', $paiementId)
            ->firstOrFail();
        
        $this->authorizeAccess($paiement->souscription);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.paiement-abonnement.receipt-pdf', compact('paiement'));
        
        return $pdf->download('recu-paiement-' . $paiement->id . '.pdf');
    }

    /**
     * Vérifie l'autorisation d'accès à la souscription
     */
    private function authorizeAccess($souscription)
    {
        $user = Auth::user();
        
        if ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
            return true;
        }
        
        if ($user->personne && $user->personne->etablissement_id != $souscription->etablissement_id) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette souscription.');
        }
        
        return true;
    }
}