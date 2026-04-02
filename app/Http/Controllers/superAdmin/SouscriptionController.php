<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Models\HistoriqueSouscription;
use App\Models\Plan;
use App\Models\Souscription;
use App\Models\Utilisateur;
use App\Models\PaiementSouscription;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SouscriptionController extends Controller
{
    /**
     * STATUTS DISPONIBLES
     */
    const STATUTS = ['active', 'en_attente', 'suspendue', 'expiree', 'resiliee', 'periode_essai'];

    // =========================================================================
    // GESTION DES SOUSCRIPTIONS
    // =========================================================================

    /**
     * Affiche la liste des souscriptions
     */
    public function index(Request $request)
    {
        Log::info('📊 Accès à la liste des souscriptions', [
            'user' => Auth::user()->username,
            'filters' => $request->only(['statut', 'plan_id', 'search'])
        ]);

        $query = Souscription::with(['etablissement', 'plan', 'devise']);
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('numero_souscription', 'like', '%' . $request->search . '%')
                  ->orWhereHas('etablissement', function($sub) use ($request) {
                      $sub->where('nom', 'like', '%' . $request->search . '%')
                          ->orWhere('sigle', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        $souscriptions = $query->latest()->paginate(20);
        $plans = Plan::all();
        
        $stats = $this->getStats();
        
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        $sortableColumns = ['numero_souscription', 'date_debut', 'date_fin', 'statut', 'plan_id'];
        
        if (in_array($sortBy, $sortableColumns)) {
            $souscriptions = $query->orderBy($sortBy, $sortDir)->paginate(20);
        }
        
        return view('components.super-admin.souscriptions.index', compact('souscriptions', 'plans', 'stats', 'sortBy', 'sortDir'));
    }

    /**
     * Affiche les souscriptions actives
     */
    public function active()
    {
        Log::info('📊 Accès à la liste des souscriptions actives', ['user' => Auth::user()->username]);
        
        $souscriptions = Souscription::with(['etablissement', 'plan'])
            ->where('statut', 'active')
            ->where('date_fin', '>=', now())
            ->latest()
            ->paginate(20);
            
        $plans = Plan::all();
        $stats = $this->getStats();
        
        return view('components.super-admin.souscriptions.active', compact('souscriptions', 'plans', 'stats'));
    }
public function getExpiringSoon()
{
    $seuil = now()->addDays(30);
    
    $souscriptions = Souscription::with(['etablissement', 'plan'])
        ->where('statut', 'active')
        ->where('date_fin', '<=', $seuil)
        ->where('date_fin', '>=', now())
        ->orderBy('date_fin')
        ->get();
    
    $data = [];
    foreach ($souscriptions as $souscription) {
        $dateFin = \Carbon\Carbon::parse($souscription->date_fin);
        $aujourdhui = \Carbon\Carbon::today();
        
        // ✅ Calcul précis des jours restants (entier)
        $joursRestants = (int) ceil($aujourdhui->diffInDays($dateFin, false));
        
        // Si c'est aujourd'hui ou dépassé
        if ($joursRestants < 0) {
            $joursRestants = 0;
        }
        
        $data[] = [
            'id' => $souscription->id,
            'numero_souscription' => $souscription->numero_souscription,
            'etablissement' => $souscription->etablissement->nom ?? 'N/A',
            'date_fin' => $souscription->date_fin->format('d/m/Y'),
            'jours_restants' => $joursRestants,
        ];
    }
    
    return response()->json([
        'success' => true,
        'data' => $data,
        'count' => count($data)
    ]);
}

    /**
     * Affiche les souscriptions expirées
     */
    public function expired()
    {
        Log::info('📊 Accès à la liste des souscriptions expirées', ['user' => Auth::user()->username]);
        
        $souscriptions = Souscription::with(['etablissement', 'plan'])
            ->where('date_fin', '<', now())
            ->where('statut', '!=', 'resiliee')
            ->latest()
            ->paginate(20);
            
        $plans = Plan::all();
        $stats = $this->getStats();
        
        return view('components.super-admin.souscriptions.expired', compact('souscriptions', 'plans', 'stats'));
    }

    /**
     * Affiche les souscriptions suspendues
     */
    public function suspended()
    {
        Log::info('📊 Accès à la liste des souscriptions suspendues', ['user' => Auth::user()->username]);
        
        $souscriptions = Souscription::with(['etablissement', 'plan'])
            ->where('statut', 'suspendue')
            ->latest()
            ->paginate(20);
            
        $plans = Plan::all();
        $stats = $this->getStats();
        
        return view('components.super-admin.souscriptions.suspended', compact('souscriptions', 'plans', 'stats'));
    }

    /**
     * Affiche les souscriptions en période d'essai
     */
    public function trial()
    {
        Log::info('📊 Accès à la liste des souscriptions en période d\'essai', ['user' => Auth::user()->username]);
        
        $souscriptions = Souscription::with(['etablissement', 'plan'])
            ->where('statut', 'periode_essai')
            ->where('periode_essai_fin', '>=', now())
            ->latest()
            ->paginate(20);
            
        $plans = Plan::all();
        $stats = $this->getStats();
        
        return view('components.super-admin.souscriptions.trial', compact('souscriptions', 'plans', 'stats'));
    }

    /**
     * Affiche les détails d'une souscription
     */
    public function show($id)
    {
        Log::info('👁️ Consultation des détails d\'une souscription', [
            'souscription_id' => $id,
            'user' => Auth::user()->username
        ]);
        
        $souscription = Souscription::with([
            'etablissement', 
            'plan', 
            'devise',
            'factures' => function($q) {
                $q->latest()->limit(12);
            },
            'paiements' => function($q) {
                $q->latest()->limit(10);
            },
            'historique' => function($q) {
                $q->with('utilisateur')->latest()->limit(20);
            }
        ])->findOrFail($id);
        
        return view('components.super-admin.souscriptions.show', compact('souscription'));
    }

    /**
     * Affiche l'historique complet d'une souscription (AJAX)
     */
    public function history($id)
    {
        Log::info('📜 Consultation de l\'historique d\'une souscription', [
            'souscription_id' => $id,
            'user' => Auth::user()->username
        ]);
        
        $souscription = Souscription::with('etablissement', 'plan')->findOrFail($id);
        
        $historique = HistoriqueSouscription::with(['ancienPlan', 'nouveauPlan', 'utilisateur'])
            ->where('souscription_id', $id)
            ->latest()
            ->paginate(50);
        
        $html = view('components.super-admin.souscriptions.history-modal', compact('souscription', 'historique'))->render();
        
        return response()->json(['html' => $html]);
    }

    /**
     * Suspend une souscription
     */
    public function suspendre(Request $request, $id)
    {
        $request->validate([
            'motif' => 'nullable|string|max:500'
        ]);

        Log::info('⏸️ Tentative de suspension de souscription', [
            'souscription_id' => $id,
            'user' => Auth::user()->username,
            'motif' => $request->motif
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $souscription = Souscription::with(['etablissement'])->findOrFail($id);
                $etablissement = $souscription->etablissement;
                
                $souscription->update(['statut' => 'suspendue']);
                $etablissement->update(['active' => false]);
                
                Utilisateur::whereHas('personne', function($q) use ($etablissement) {
                    $q->where('etablissement_id', $etablissement->id);
                })->update(['actif' => false]);
                
                DB::table('sessions')
                    ->whereIn('user_id', function($q) use ($etablissement) {
                        $q->select('utilisateurs.id')
                            ->from('utilisateurs')
                            ->join('personnes', 'utilisateurs.personne_id', '=', 'personnes.id')
                            ->where('personnes.etablissement_id', $etablissement->id);
                    })
                    ->delete();
                
                HistoriqueSouscription::create([
                    'souscription_id' => $souscription->id,
                    'etablissement_id' => $souscription->etablissement_id,
                    'action' => 'suspension',
                    'utilisateur_id' => Auth::id(),
                    'motif' => $request->motif ?? 'Suspension par Super Admin',
                    'date_action' => now(),
                ]);

                $this->sendEmailSuspension($etablissement, $souscription, $request->motif);
                
                Log::info('✅ Souscription suspendue avec succès', [
                    'souscription_id' => $id,
                    'etablissement' => $etablissement->nom
                ]);
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'La souscription a été suspendue avec succès.',
                    'statut' => 'suspendue'
                ]);
            }

            return redirect()->route('dashboard.super-admin.souscriptions.index')
                ->with('success', 'La souscription a été suspendue avec succès.');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la suspension', [
                'souscription_id' => $id,
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la suspension.'
                ], 500);
            }

            return redirect()->route('dashboard.super-admin.souscriptions.index')
                ->with('error', 'Une erreur est survenue lors de la suspension.');
        }
    }

    /**
     * Active une souscription suspendue
     */
    public function activer(Request $request, $id)
    {
        $request->validate([
            'motif' => 'nullable|string|max:500'
        ]);

        Log::info('▶️ Tentative de réactivation de souscription', [
            'souscription_id' => $id,
            'user' => Auth::user()->username,
            'motif' => $request->motif
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $souscription = Souscription::with(['etablissement'])->findOrFail($id);
                $etablissement = $souscription->etablissement;
                
                $souscription->update(['statut' => 'active']);
                
                if (!$etablissement->active) {
                    $etablissement->update(['active' => true]);
                }
                
                Utilisateur::whereHas('personne', function($q) use ($etablissement) {
                    $q->where('etablissement_id', $etablissement->id);
                })->update(['actif' => true]);

                HistoriqueSouscription::create([
                    'souscription_id' => $souscription->id,
                    'etablissement_id' => $souscription->etablissement_id,
                    'action' => 'reprise',
                    'utilisateur_id' => Auth::id(),
                    'motif' => $request->motif ?? 'Réactivation par Super Admin',
                    'date_action' => now(),
                ]);

                $this->sendEmailReactivation($etablissement, $souscription, $request->motif);
                
                Log::info('✅ Souscription réactivée avec succès', [
                    'souscription_id' => $id,
                    'etablissement' => $etablissement->nom
                ]);
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'La souscription a été réactivée avec succès.',
                    'statut' => 'active'
                ]);
            }

            return redirect()->route('dashboard.super-admin.souscriptions.index')
                ->with('success', 'La souscription a été réactivée avec succès.');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la réactivation', [
                'souscription_id' => $id,
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la réactivation.'
                ], 500);
            }

            return redirect()->route('dashboard.super-admin.souscriptions.index')
                ->with('error', 'Une erreur est survenue lors de la réactivation.');
        }
    }

    /**
     * Résilie une souscription avec blocage complet
     */
    public function resilier(Request $request, $id)
    {
        $request->validate([
            'motif_resiliation' => 'required|string|min:10',
        ]);

        Log::info('⚠️ Tentative de résiliation de souscription', [
            'souscription_id' => $id,
            'user' => Auth::user()->username,
            'motif' => $request->motif_resiliation
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $souscription = Souscription::with(['etablissement'])->findOrFail($id);
                $etablissement = $souscription->etablissement;
                
                $souscription->update([
                    'statut' => 'resiliee',
                    'date_resiliation' => now(),
                    'motif_resiliation' => $request->motif_resiliation,
                    'auto_renouvellement' => false,
                ]);

                $etablissement->update(['active' => false]);

                $utilisateursBloques = Utilisateur::whereHas('personne', function($q) use ($etablissement) {
                    $q->where('etablissement_id', $etablissement->id);
                })->update(['actif' => false]);

                DB::table('sessions')
                    ->whereIn('user_id', function($q) use ($etablissement) {
                        $q->select('utilisateurs.id')
                            ->from('utilisateurs')
                            ->join('personnes', 'utilisateurs.personne_id', '=', 'personnes.id')
                            ->where('personnes.etablissement_id', $etablissement->id);
                    })
                    ->delete();

                HistoriqueSouscription::create([
                    'souscription_id' => $souscription->id,
                    'etablissement_id' => $etablissement->id,
                    'action' => 'resiliation',
                    'utilisateur_id' => Auth::id(),
                    'motif' => $request->motif_resiliation,
                    'details' => json_encode([
                        'utilisateurs_bloques' => $utilisateursBloques,
                        'etablissement_desactive' => true,
                    ]),
                    'date_action' => now(),
                ]);

                $this->sendEmailResiliation($etablissement, $souscription, $request->motif_resiliation, $utilisateursBloques);
                
                Log::info('✅ Souscription résiliée avec blocage automatique', [
                    'souscription_id' => $souscription->id,
                    'etablissement_nom' => $etablissement->nom,
                    'utilisateurs_bloques' => $utilisateursBloques,
                ]);
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'La souscription a été résiliée avec succès.',
                    'statut' => 'resiliee'
                ]);
            }

            return redirect()->route('dashboard.super-admin.souscriptions.index')
                ->with('success', 'La souscription a été résiliée avec succès.');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la résiliation', [
                'souscription_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la résiliation.'
                ], 500);
            }

            return redirect()->route('dashboard.super-admin.souscriptions.index')
                ->with('error', 'Une erreur est survenue lors de la résiliation : ' . $e->getMessage());
        }
    }

    /**
     * Réactive une souscription résiliée
     */
    public function reactiver(Request $request, $id)
    {
        $request->validate([
            'motif' => 'required|string|min:10',
        ]);

        Log::info('🔄 Tentative de réactivation de souscription résiliée', [
            'souscription_id' => $id,
            'user' => Auth::user()->username,
            'motif' => $request->motif
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $souscription = Souscription::with(['etablissement'])->findOrFail($id);
                $etablissement = $souscription->etablissement;
                
                $souscription->update([
                    'statut' => 'active',
                    'date_resiliation' => null,
                    'motif_resiliation' => null,
                    'auto_renouvellement' => true,
                ]);

                $etablissement->update(['active' => true]);

                $utilisateursReactives = Utilisateur::whereHas('personne', function($q) use ($etablissement) {
                    $q->where('etablissement_id', $etablissement->id);
                })->update(['actif' => true]);

                HistoriqueSouscription::create([
                    'souscription_id' => $souscription->id,
                    'etablissement_id' => $etablissement->id,
                    'action' => 'reprise',
                    'utilisateur_id' => Auth::id(),
                    'motif' => $request->motif,
                    'details' => json_encode([
                        'utilisateurs_reactives' => $utilisateursReactives,
                        'etablissement_reactivé' => true,
                    ]),
                    'date_action' => now(),
                ]);

                $this->sendEmailReactivation($etablissement, $souscription, $request->motif, $utilisateursReactives);
                
                Log::info('✅ Souscription réactivée', [
                    'souscription_id' => $souscription->id,
                    'etablissement_nom' => $etablissement->nom,
                    'utilisateurs_reactives' => $utilisateursReactives,
                ]);
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'La souscription a été réactivée avec succès.',
                    'statut' => 'active'
                ]);
            }

            return redirect()->route('dashboard.super-admin.souscriptions.index')
                ->with('success', 'La souscription a été réactivée avec succès.');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la réactivation', [
                'souscription_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la réactivation.'
                ], 500);
            }

            return redirect()->route('dashboard.super-admin.souscriptions.index')
                ->with('error', 'Une erreur est survenue lors de la réactivation : ' . $e->getMessage());
        }
    }

    /**
     * Change le plan d'une souscription
     */
    public function changerPlan(Request $request, $id)
    {
        $request->validate([
            'nouveau_plan_id' => 'required|exists:plans,id',
            'motif' => 'required|string|min:5',
            'date_effet' => 'required|date|after_or_equal:today',
        ]);

        Log::info('🔄 Tentative de changement de plan', [
            'souscription_id' => $id,
            'nouveau_plan' => $request->nouveau_plan_id,
            'user' => Auth::user()->username,
            'motif' => $request->motif
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $souscription = Souscription::with(['plan', 'etablissement'])->findOrFail($id);
                $nouveauPlan = Plan::findOrFail($request->nouveau_plan_id);
                $ancienPlanId = $souscription->plan_id;
                $etablissement = $souscription->etablissement;
                
                $souscription->update([
                    'plan_id' => $nouveauPlan->id,
                    'montant_souscrit' => $souscription->mode_paiement === 'annuel' 
                        ? $nouveauPlan->prix_annuel 
                        : $nouveauPlan->prix_mensuel,
                ]);

                HistoriqueSouscription::create([
                    'souscription_id' => $souscription->id,
                    'etablissement_id' => $souscription->etablissement_id,
                    'action' => 'changement_plan',
                    'ancien_plan_id' => $ancienPlanId,
                    'nouveau_plan_id' => $nouveauPlan->id,
                    'utilisateur_id' => Auth::id(),
                    'motif' => $request->motif,
                    'details' => json_encode(['date_effet' => $request->date_effet]),
                    'date_action' => now(),
                ]);

                $this->sendEmailChangementPlan($etablissement, $souscription, $nouveauPlan, $request->motif);
                
                Log::info('✅ Plan changé avec succès', [
                    'souscription_id' => $id,
                    'ancien_plan' => $ancienPlanId,
                    'nouveau_plan' => $nouveauPlan->id
                ]);
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Plan changé avec succès'
                ]);
            }

            return back()->with('success', 'Plan changé avec succès');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors du changement de plan', [
                'souscription_id' => $id,
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors du changement de plan.'
                ], 500);
            }

            return back()->with('error', 'Une erreur est survenue lors du changement de plan.');
        }
    }

    /**
     * Prolonge une souscription
     */
    public function prolonger(Request $request, $id)
    {
        $request->validate([
            'duree_mois' => 'required|integer|min:1|max:12',
            'motif' => 'required|string|min:5',
        ]);

        Log::info('📅 Tentative de prolongation de souscription', [
            'souscription_id' => $id,
            'duree_mois' => $request->duree_mois,
            'user' => Auth::user()->username,
            'motif' => $request->motif
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $souscription = Souscription::with(['etablissement'])->findOrFail($id);
                $etablissement = $souscription->etablissement;
                
                $nouvelleDateFin = date('Y-m-d', strtotime($souscription->date_fin . ' +' . $request->duree_mois . ' months'));
                $ancienneDateFin = $souscription->date_fin;
                
                $souscription->update(['date_fin' => $nouvelleDateFin]);

                HistoriqueSouscription::create([
                    'souscription_id' => $souscription->id,
                    'etablissement_id' => $souscription->etablissement_id,
                    'action' => 'renouvellement',
                    'utilisateur_id' => Auth::id(),
                    'motif' => $request->motif . ' - Prolongation de ' . $request->duree_mois . ' mois',
                    'details' => json_encode([
                        'ancienne_date_fin' => $ancienneDateFin,
                        'nouvelle_date_fin' => $nouvelleDateFin
                    ]),
                    'date_action' => now(),
                ]);

                $this->sendEmailProlongation($etablissement, $souscription, $request->duree_mois, $nouvelleDateFin, $request->motif);
                
                Log::info('✅ Souscription prolongée avec succès', [
                    'souscription_id' => $id,
                    'nouvelle_date_fin' => $nouvelleDateFin
                ]);
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Souscription prolongée avec succès'
                ]);
            }

            return back()->with('success', 'Souscription prolongée avec succès');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la prolongation', [
                'souscription_id' => $id,
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la prolongation.'
                ], 500);
            }

            return back()->with('error', 'Une erreur est survenue lors de la prolongation.');
        }
    }

    /**
     * Envoie un rappel de paiement
     */
    public function sendReminder(Request $request, $id)
    {
        Log::info('🔔 Tentative d\'envoi de rappel de paiement', [
            'souscription_id' => $id,
            'user' => Auth::user()->username
        ]);

        try {
            $souscription = Souscription::with(['etablissement', 'plan'])->findOrFail($id);
            $etablissement = $souscription->etablissement;
            $facture = $souscription->factures()->where('statut_paiement', 'impayee')->latest()->first();
            
            if (!$facture) {
                Log::warning('⚠️ Aucune facture impayée trouvée pour le rappel', [
                    'souscription_id' => $id,
                    'etablissement' => $etablissement->nom
                ]);
                
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Aucune facture impayée trouvée'
                    ], 404);
                }
                
                return back()->with('error', 'Aucune facture impayée trouvée');
            }

            $this->sendEmailRappelPaiement($etablissement, $souscription, $facture);
            
            $souscription->update(['derniere_notification' => now()]);

            HistoriqueSouscription::create([
                'souscription_id' => $souscription->id,
                'etablissement_id' => $souscription->etablissement_id,
                'action' => 'paiement',
                'utilisateur_id' => Auth::id(),
                'motif' => 'Envoi rappel de paiement pour facture ' . $facture->numero_facture,
                'date_action' => now(),
            ]);

            Log::info('✅ Rappel de paiement envoyé', [
                'souscription_id' => $id,
                'email' => $etablissement->email,
                'facture' => $facture->numero_facture
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Rappel envoyé avec succès'
                ]);
            }

            return back()->with('success', 'Rappel envoyé avec succès');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'envoi du rappel', [
                'souscription_id' => $id,
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de l\'envoi du rappel.'
                ], 500);
            }

            return back()->with('error', 'Une erreur est survenue lors de l\'envoi du rappel.');
        }
    }

    /**
     * Envoie une facture par email
     */
    public function sendInvoice(Request $request, $id)
    {
        Log::info('📄 Tentative d\'envoi de facture', [
            'souscription_id' => $id,
            'user' => Auth::user()->username
        ]);

        try {
            $souscription = Souscription::with(['etablissement'])->findOrFail($id);
            $etablissement = $souscription->etablissement;
            $facture = $souscription->factures()->latest()->first();
            
            if (!$facture) {
                Log::warning('⚠️ Aucune facture trouvée pour l\'envoi', [
                    'souscription_id' => $id,
                    'etablissement' => $etablissement->nom
                ]);
                
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Aucune facture trouvée'
                    ], 404);
                }
                
                return back()->with('error', 'Aucune facture trouvée');
            }

            $this->sendEmailFacture($etablissement, $souscription, $facture);

            Log::info('✅ Facture envoyée', [
                'souscription_id' => $id,
                'email' => $etablissement->email,
                'facture' => $facture->numero_facture
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Facture envoyée avec succès'
                ]);
            }

            return back()->with('success', 'Facture envoyée avec succès');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'envoi de la facture', [
                'souscription_id' => $id,
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de l\'envoi de la facture.'
                ], 500);
            }

            return back()->with('error', 'Une erreur est survenue lors de l\'envoi de la facture.');
        }
    }

    /**
     * Liste des souscriptions qui expirent bientôt
     */
    public function expiringSoon()
    {
        $seuil = now()->addDays(30);
        
        $souscriptions = Souscription::with(['etablissement', 'plan'])
            ->where('statut', 'active')
            ->where('date_fin', '<=', $seuil)
            ->where('date_fin', '>=', now())
            ->orderBy('date_fin')
            ->paginate(20);
            
        $plans = Plan::all();
        $stats = $this->getStats();
        
        Log::info('📊 Consultation des souscriptions expirant bientôt', [
            'count' => $souscriptions->count(),
            'seuil' => $seuil->format('Y-m-d')
        ]);
        
        return view('components.super-admin.souscriptions.expiring-soon', compact('souscriptions', 'plans', 'stats'));
    }

    /**
     * Génère les factures mensuelles pour toutes les souscriptions actives
     */
    public function generateMonthlyInvoices(Request $request)
    {
        Log::info('📊 Génération automatique des factures mensuelles', [
            'user' => Auth::user()->username
        ]);

        try {
            $souscriptions = Souscription::with('plan')
                ->where('statut', 'active')
                ->where('auto_renouvellement', true)
                ->where('date_prochaine_facture', '<=', now())
                ->get();

            $count = 0;
            
            foreach ($souscriptions as $souscription) {
                DB::transaction(function () use ($souscription, &$count) {
                    
                    $facture = Facture::create([
                        'souscription_id' => $souscription->id,
                        'etablissement_id' => $souscription->etablissement_id,
                        'numero_facture' => Facture::genererNumeroFacture(),
                        'date_facture' => now(),
                        'date_echeance' => now()->addDays(15),
                        'periode_debut' => $souscription->date_prochaine_facture,
                        'periode_fin' => date('Y-m-d', strtotime($souscription->date_prochaine_facture . ' +1 month')),
                        'montant_ht' => $souscription->montant_souscrit,
                        'montant_ttc' => $souscription->montant_souscrit,
                        'devise_id' => $souscription->devise_id,
                        'statut_paiement' => 'impayee',
                    ]);

                    $souscription->update([
                        'date_prochaine_facture' => date('Y-m-d', strtotime($souscription->date_prochaine_facture . ' +1 month'))
                    ]);

                    $this->sendEmailNouvelleFacture($souscription->etablissement, $souscription, $facture);

                    $count++;
                });
            }

            Log::info('✅ Factures mensuelles générées', [
                'count' => $count,
                'user' => Auth::user()->username
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $count . ' factures générées avec succès',
                    'count' => $count
                ]);
            }

            return back()->with('success', $count . ' factures générées avec succès');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la génération des factures', [
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la génération des factures.'
                ], 500);
            }

            return back()->with('error', 'Une erreur est survenue lors de la génération des factures.');
        }
    }

    /**
     * Vérifie les souscriptions expirées et met à jour leur statut
     */
    public function checkExpired(Request $request)
    {
        Log::info('🔍 Vérification des souscriptions expirées', [
            'user' => Auth::user()->username
        ]);

        try {
            $count = Souscription::where('statut', 'active')
                ->where('date_fin', '<', now())
                ->update(['statut' => 'expiree']);

            Log::info('✅ Vérification des expirations terminée', [
                'expirees' => $count
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $count . ' souscriptions marquées comme expirées',
                    'count' => $count
                ]);
            }

            return back()->with('success', $count . ' souscriptions marquées comme expirées');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la vérification des expirations', [
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la vérification.'
                ], 500);
            }

            return back()->with('error', 'Une erreur est survenue lors de la vérification.');
        }
    }

    /**
     * RECHERCHE AJAX
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        $souscriptions = Souscription::with(['etablissement', 'plan'])
            ->where('numero_souscription', 'like', "%{$query}%")
            ->orWhereHas('etablissement', function($q) use ($query) {
                $q->where('nom', 'like', "%{$query}%")
                  ->orWhere('sigle', 'like', "%{$query}%");
            })
            ->limit(20)
            ->get()
            ->map(function($s) {
                return [
                    'id' => $s->id,
                    'numero_souscription' => $s->numero_souscription,
                    'etablissement' => $s->etablissement->nom ?? 'N/A',
                    'statut' => $s->statut,
                    'date_debut' => $s->date_debut->format('d/m/Y'),
                    'date_fin' => $s->date_fin->format('d/m/Y'),
                ];
            });
        
        Log::info('🔍 Recherche AJAX souscriptions', [
            'query' => $query,
            'results' => $souscriptions->count()
        ]);
        
        return response()->json($souscriptions);
    }

    /**
     * EXPORT
     */
    public function export($type)
    {
        Log::info('📥 Export des souscriptions', [
            'type' => $type,
            'user' => Auth::user()->username
        ]);

        $souscriptions = Souscription::with(['etablissement', 'plan', 'devise'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        if ($type === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="souscriptions-' . date('Y-m-d') . '.csv"',
            ];
            
            $callback = function() use ($souscriptions) {
                $file = fopen('php://output', 'w');
                fwrite($file, "\xEF\xBB\xBF");
                
                fputcsv($file, [
                    'ID', 'N° Souscription', 'Établissement', 'Plan', 
                    'Date début', 'Date fin', 'Montant', 'Devise', 
                    'Mode paiement', 'Statut', 'Auto-renouvellement', 'Créé le'
                ]);
                
                foreach ($souscriptions as $s) {
                    fputcsv($file, [
                        $s->id,
                        $s->numero_souscription,
                        $s->etablissement->nom ?? 'N/A',
                        $s->plan->nom_plan ?? 'N/A',
                        $s->date_debut->format('d/m/Y'),
                        $s->date_fin->format('d/m/Y'),
                        number_format($s->montant_souscrit, 0, ',', ' '),
                        $s->devise->code ?? 'CDF',
                        $s->mode_paiement,
                        $s->statut,
                        $s->auto_renouvellement ? 'Oui' : 'Non',
                        $s->created_at->format('d/m/Y H:i')
                    ]);
                }
                
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        if ($type === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('components.super-admin.souscriptions.export-pdf', compact('souscriptions'));
            return $pdf->download('souscriptions-' . date('Y-m-d') . '.pdf');
        }
        
        return redirect()->back()->with('error', 'Format d\'export non supporté');
    }

    /**
     * STATISTIQUES
     */
    private function getStats()
    {
        return [
            'total' => Souscription::count(),
            'actives' => Souscription::where('statut', 'active')->count(),
            'periode_essai' => Souscription::where('statut', 'periode_essai')->count(),
            'expirees' => Souscription::where('statut', 'expiree')->count(),
            'suspendues' => Souscription::where('statut', 'suspendue')->count(),
            'resiliees' => Souscription::where('statut', 'resiliee')->count(),
        ];
    }

    // =========================================================================
    // GESTION DES PAIEMENTS
    // =========================================================================

    /**
     * Affiche la liste des paiements des souscriptions
     */
    public function paiements(Request $request)
    {
        Log::info('💰 Accès à la liste des paiements des souscriptions', [
            'user' => Auth::user()->username,
            'filters' => $request->only(['statut', 'souscription_id', 'date_debut', 'date_fin', 'search'])
        ]);

        $query = PaiementSouscription::with(['souscription.etablissement', 'souscription.plan', 'facture', 'devise'])
            ->orderBy('date_paiement', 'desc');

        // Filtre par statut du paiement
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par souscription
        if ($request->filled('souscription_id')) {
            $query->where('souscription_id', $request->souscription_id);
        }

        // Filtre par date
        if ($request->filled('date_debut')) {
            $query->whereDate('date_paiement', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_paiement', '<=', $request->date_fin);
        }

        // Recherche par établissement ou numéro de souscription
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->whereHas('souscription', function($sub) use ($request) {
                    $sub->where('numero_souscription', 'like', '%' . $request->search . '%')
                        ->orWhereHas('etablissement', function($etab) use ($request) {
                            $etab->where('nom', 'like', '%' . $request->search . '%')
                                ->orWhere('sigle', 'like', '%' . $request->search . '%');
                        });
                });
            });
        }

        $paiements = $query->paginate(20);
        
        // Statistiques des paiements
        $stats = [
            'total' => PaiementSouscription::count(),
            'reussis' => PaiementSouscription::where('statut', 'reussi')->count(),
            'en_attente' => PaiementSouscription::where('statut', 'en_attente')->count(),
            'echoues' => PaiementSouscription::where('statut', 'echoue')->count(),
            'rembourses' => PaiementSouscription::where('statut', 'rembourse')->count(),
            'montant_total' => PaiementSouscription::where('statut', 'reussi')->sum('montant'),
        ];

        // Liste des souscriptions pour le filtre
        $souscriptions = Souscription::with('etablissement')->orderBy('created_at', 'desc')->take(100)->get();

        return view('components/super-admin/souscriptions/paiement-abonne/paiements', compact('paiements', 'stats', 'souscriptions'));
    }

    /**
     * Affiche les détails d'un paiement
     */
    public function showPaiement($id)
    {
        Log::info('💰 Consultation des détails d\'un paiement', [
            'paiement_id' => $id,
            'user' => Auth::user()->username
        ]);

        $paiement = PaiementSouscription::with(['souscription.etablissement', 'souscription.plan', 'facture', 'devise'])
            ->findOrFail($id);

        return view('components.super-admin.souscriptions.paiement-details', compact('paiement'));
    }

    /**
     * Valide manuellement un paiement en attente
     */
    public function validerPaiement(Request $request, $id)
    {
        $request->validate([
            'motif' => 'nullable|string|max:500'
        ]);

        Log::info('✅ Tentative de validation manuelle d\'un paiement', [
            'paiement_id' => $id,
            'user' => Auth::user()->username
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $paiement = PaiementSouscription::with(['souscription', 'facture'])->findOrFail($id);
                
                if ($paiement->statut !== 'en_attente') {
                    throw new \Exception('Seuls les paiements en attente peuvent être validés.');
                }

                // Mettre à jour le statut du paiement
                $paiement->update([
                    'statut' => 'reussi',
                    'details' => array_merge($paiement->details ?? [], [
                        'valide_manuellement_par' => Auth::user()->username,
                        'date_validation' => now()->toDateTimeString(),
                        'motif' => $request->motif ?? 'Validation manuelle par Super Admin'
                    ])
                ]);

                // Mettre à jour le statut de la facture associée
                if ($paiement->facture) {
                    $paiement->facture->update([
                        'statut_paiement' => 'payee',
                        'date_paiement' => now(),
                        'mode_paiement' => $paiement->mode_paiement,
                        'transaction_id' => $paiement->reference_paiement
                    ]);
                }

                // Enregistrer dans l'historique
                HistoriqueSouscription::create([
                    'souscription_id' => $paiement->souscription_id,
                    'etablissement_id' => $paiement->souscription->etablissement_id,
                    'action' => 'paiement',
                    'utilisateur_id' => Auth::id(),
                    'motif' => 'Validation manuelle du paiement ' . ($paiement->reference_paiement ?? $paiement->id),
                    'details' => json_encode(['montant' => $paiement->montant, 'mode' => $paiement->mode_paiement]),
                    'date_action' => now(),
                ]);

                Log::info('✅ Paiement validé manuellement', [
                    'paiement_id' => $id,
                    'souscription_id' => $paiement->souscription_id
                ]);
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Le paiement a été validé avec succès.',
                    'statut' => 'reussi'
                ]);
            }

            return redirect()->route('dashboard.super-admin.souscriptions.paiements')
                ->with('success', 'Le paiement a été validé avec succès.');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la validation du paiement', [
                'paiement_id' => $id,
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Annule un paiement
     */
    public function annulerPaiement(Request $request, $id)
    {
        $request->validate([
            'motif' => 'required|string|min:10'
        ]);

        Log::info('❌ Tentative d\'annulation d\'un paiement', [
            'paiement_id' => $id,
            'user' => Auth::user()->username,
            'motif' => $request->motif
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $paiement = PaiementSouscription::with(['souscription', 'facture'])->findOrFail($id);
                
                if ($paiement->statut !== 'en_attente') {
                    throw new \Exception('Seuls les paiements en attente peuvent être annulés.');
                }

                // Mettre à jour le statut du paiement
                $paiement->update([
                    'statut' => 'echoue',
                    'details' => array_merge($paiement->details ?? [], [
                        'annule_par' => Auth::user()->username,
                        'date_annulation' => now()->toDateTimeString(),
                        'motif_annulation' => $request->motif
                    ])
                ]);

                Log::info('✅ Paiement annulé', [
                    'paiement_id' => $id,
                    'motif' => $request->motif
                ]);
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Le paiement a été annulé avec succès.',
                    'statut' => 'echoue'
                ]);
            }

            return redirect()->route('dashboard.super-admin.souscriptions.paiements')
                ->with('success', 'Le paiement a été annulé avec succès.');

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'annulation du paiement', [
                'paiement_id' => $id,
                'error' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Exporte la liste des paiements
     */
    public function exportPaiements($type, Request $request)
    {
        Log::info('📥 Export des paiements', [
            'type' => $type,
            'user' => Auth::user()->username
        ]);

        $query = PaiementSouscription::with(['souscription.etablissement', 'souscription.plan', 'devise'])
            ->orderBy('date_paiement', 'desc');

        // Appliquer les mêmes filtres que dans paiements()
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('souscription_id')) {
            $query->where('souscription_id', $request->souscription_id);
        }
        if ($request->filled('date_debut')) {
            $query->whereDate('date_paiement', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_paiement', '<=', $request->date_fin);
        }

        $paiements = $query->get();

        if ($type === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="paiements-' . date('Y-m-d') . '.csv"',
            ];
            
            $callback = function() use ($paiements) {
                $file = fopen('php://output', 'w');
                fwrite($file, "\xEF\xBB\xBF");
                
                fputcsv($file, [
                    'ID', 'N° Souscription', 'Établissement', 'Plan', 
                    'Montant', 'Devise', 'Mode paiement', 'Référence',
                    'Date paiement', 'Statut', 'Facture associée'
                ]);
                
                foreach ($paiements as $p) {
                    fputcsv($file, [
                        $p->id,
                        $p->souscription->numero_souscription ?? 'N/A',
                        $p->souscription->etablissement->nom ?? 'N/A',
                        $p->souscription->plan->nom_plan ?? 'N/A',
                        number_format($p->montant, 0, ',', ' '),
                        $p->devise->code ?? 'CDF',
                        $p->mode_paiement,
                        $p->reference_paiement,
                        $p->date_paiement->format('d/m/Y H:i'),
                        $p->statut,
                        $p->facture->numero_facture ?? 'N/A'
                    ]);
                }
                
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        if ($type === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('components.super-admin.souscriptions.export-paiements-pdf', compact('paiements'));
            return $pdf->download('paiements-' . date('Y-m-d') . '.pdf');
        }
        
        return redirect()->back()->with('error', 'Format d\'export non supporté');
    }

    // =========================================================================
    // MÉTHODES D'ENVOI D'EMAILS
    // =========================================================================

    private function sendEmailResiliation($etablissement, $souscription, $motif, $utilisateursBloques)
    {
        try {
            $plateforme = \App\Models\Plateforme::first();
            
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'motif' => $motif,
                'utilisateurs_bloques' => $utilisateursBloques,
                'date_resiliation' => now()->format('d/m/Y H:i'),
                'dashboard_url' => route('admin.paiement-abonnement.index', $souscription->id),
                'plateforme' => $plateforme,
            ];
            
            Mail::send('components.super-admin.emails.souscription-resiliee', $data, function($message) use ($etablissement, $plateforme) {
                $message->to($etablissement->email)
                        ->subject('[Important] Votre abonnement a été résilié - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info('✅ Email de résiliation envoyé', ['email' => $etablissement->email]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email résiliation', ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function sendEmailReactivation($etablissement, $souscription, $motif, $utilisateursReactives = 0)
    {
        try {
            $plateforme = \App\Models\Plateforme::first();
            
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'motif' => $motif,
                'utilisateurs_reactives' => $utilisateursReactives,
                'date_activation' => now()->format('d/m/Y H:i'),
                'dashboard_url' => route('admin.paiement-abonnement.index', $souscription->id),
                'plateforme' => $plateforme,
            ];
            
            Mail::send('components.super-admin.emails.souscription-reactivee', $data, function($message) use ($etablissement, $plateforme) {
                $message->to($etablissement->email)
                        ->subject('[Important] Votre abonnement a été réactivé - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info('✅ Email de réactivation envoyé', ['email' => $etablissement->email]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email réactivation', ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function sendEmailSuspension($etablissement, $souscription, $motif)
    {
        try {
            $plateforme = \App\Models\Plateforme::first();
            
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'motif' => $motif,
                'date_suspension' => now()->format('d/m/Y H:i'),
                'dashboard_url' => route('admin.paiement-abonnement.index', $souscription->id),
                'plateforme' => $plateforme,
            ];
            
            Mail::send('components.super-admin.emails.souscription-suspendue', $data, function($message) use ($etablissement, $plateforme) {
                $message->to($etablissement->email)
                        ->subject('[Important] Votre abonnement a été suspendu - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info('✅ Email de suspension envoyé', ['email' => $etablissement->email]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email suspension', ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function sendEmailChangementPlan($etablissement, $souscription, $nouveauPlan, $motif)
    {
        try {
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'nouveau_plan' => $nouveauPlan,
                'motif' => $motif,
                'date_changement' => now()->format('d/m/Y H:i'),
                'dashboard_url' => route('admin.paiement-abonnement.index', $souscription->id),
            ];
            
            Mail::send('components.super-admin.emails.souscription-plan-change', $data, function($message) use ($etablissement) {
                $message->to($etablissement->email)
                        ->subject('Changement de votre forfait - ' . config('app.name'));
            });
            
            Log::info('✅ Email de changement de plan envoyé', ['email' => $etablissement->email]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email changement plan', ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function sendEmailProlongation($etablissement, $souscription, $dureeMois, $nouvelleDateFin, $motif)
    {
        try {
            $plateforme = \App\Models\Plateforme::first();
            
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'duree_mois' => $dureeMois,
                'nouvelle_date_fin' => $nouvelleDateFin,
                'motif' => $motif,
                'date_prolongation' => now()->format('d/m/Y H:i'),
                'dashboard_url' => route('admin.paiement-abonnement.index', $souscription->id),
                'plateforme' => $plateforme,
            ];
            
            Mail::send('components.super-admin.emails.souscription-prolongee', $data, function($message) use ($etablissement, $plateforme) {
                $message->to($etablissement->email)
                        ->subject('Votre abonnement a été prolongé - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info('✅ Email de prolongation envoyé', ['email' => $etablissement->email]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email prolongation', ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function sendEmailRappelPaiement($etablissement, $souscription, $facture)
    {
        try {
            $dateEcheance = Carbon::parse($facture->date_echeance);
            $now = Carbon::now();
            
            if ($dateEcheance->isPast()) {
                $joursRetard = $dateEcheance->diffInDays($now);
            } else {
                $joursRetard = 0;
            }
            
            $plateforme = \App\Models\Plateforme::first();
            
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'facture' => $facture,
                'date_echeance' => $facture->date_echeance->format('d/m/Y'),
                'montant' => number_format($facture->montant_ttc, 0, ',', ' '),
                'devise' => $souscription->devise->code ?? 'CDF',
                'dashboard_url' => route('admin.paiement-abonnement.index', $souscription->id),
                'plateforme' => $plateforme,
                'jours_retard' => $joursRetard,
            ];
            
            $subject = $joursRetard > 0 
                ? '[RAPPEL] Facture impayée depuis ' . $joursRetard . ' jour(s)'
                : '[INFO] Facture à venir - ' . $facture->numero_facture;
            
            Mail::send('components.super-admin.emails.souscription-rappel-paiement', $data, function($message) use ($etablissement, $subject, $plateforme) {
                $message->to($etablissement->email)
                        ->subject($subject . ' - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info('✅ Email de rappel de paiement envoyé', ['email' => $etablissement->email]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email rappel paiement', ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function sendEmailNouvelleFacture($etablissement, $souscription, $facture)
    {
        try {
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'facture' => $facture,
                'montant' => number_format($facture->montant_ttc, 0, ',', ' '),
                'devise' => $souscription->devise->code ?? 'CDF',
                'periode_debut' => $facture->periode_debut->format('d/m/Y'),
                'periode_fin' => $facture->periode_fin->format('d/m/Y'),
                'dashboard_url' => route('admin.paiement-abonnement.index', $souscription->id),
            ];
            
            Mail::send('components.super-admin.emails.souscription-nouvelle-facture', $data, function($message) use ($etablissement) {
                $message->to($etablissement->email)
                        ->subject('Nouvelle facture disponible - ' . config('app.name'));
            });
            
            Log::info('✅ Email de nouvelle facture envoyé', ['email' => $etablissement->email]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email nouvelle facture', ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function sendEmailFacture($etablissement, $souscription, $facture)
    {
        try {
            Log::info('📧 Préparation email de facture', [
                'email' => $etablissement->email,
                'facture' => $facture->numero_facture
            ]);

            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'facture' => $facture,
                'montant' => number_format($facture->montant_ttc, 0, ',', ' '),
                'devise' => $souscription->devise->code ?? 'CDF',
                'dashboard_url' => route('admin.paiement-abonnement.index', $souscription->id),
            ];
            
            Mail::send('components.super-admin.emails.souscription-facture', $data, function($message) use ($etablissement) {
                $message->to($etablissement->email)
                        ->subject('Votre facture - ' . config('app.name'));
            });
            
            Log::info('✅ Email de facture envoyé', ['email' => $etablissement->email]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email facture', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'email' => $etablissement->email
            ]);
        }
    }
}