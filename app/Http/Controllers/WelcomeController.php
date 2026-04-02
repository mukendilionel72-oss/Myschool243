<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Bulletin;
use App\Models\Classe;
use App\Models\Cour;
use App\Models\Eleve;
use App\Models\Enseignant;
use App\Models\Etablissement;
use App\Models\Evenement;
use App\Models\Note;
use App\Models\Paiement;
use App\Models\Parents;
use App\Models\Plan;
use App\Models\Plateforme;
use App\Models\Presence;
use App\Models\Role;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class WelcomeController extends Controller
{
    // ============================================
    // CONSTANTES
    // ============================================
    const ROLE_SUPER_ADMIN = 'SUPER_ADMIN';
    
    // ============================================
    // ACCUEIL PUBLIC (CODE ORIGINAL CONSERVÉ)
    // ============================================
    public function index()
    {
        $plateforme = Plateforme::first();
        $plans = Plan::where('actif', true)
                     ->orderBy('ordre_affichage')
                     ->limit(3)
                     ->get();
        
        $roleCode = null;
        
        /** @var \Illuminate\Auth\SessionGuard $auth */
        $auth = auth();
        
        if ($auth->check()) {
            /** @var \App\Models\Utilisateur $user */
            $user = $auth->user();
            
            if ($user) {
                if (method_exists($user, 'role') && $user->role) {
                    $roleCode = $user->role->code_role;
                } elseif (isset($user->role_id) && $user->role_id) {
                    $roleCode = Role::where('id', $user->role_id)
                                                ->value('code_role');
                }
            }
        }
        
        // Récupérer les indicateurs selon le rôle
        $indicateurs = $this->getIndicateurs($roleCode);
        
        return view('base-educ', [
            'plateforme' => $plateforme,
            'plans' => $plans,
            'roleCode' => $roleCode,
            'indicateurs' => $indicateurs
        ]);
    }

    // ============================================
    // PLANS - GESTION COMPLÈTE (CODE ORIGINAL CONSERVÉ)
    // ============================================
    
    /**
     * Liste des plans (public)
     */
    public function plans()
    {
        $plans = Plan::where('actif', true)
                     ->orderBy('ordre_affichage')
                     ->get();
        
        $plateforme = Plateforme::first();
        
        return view('components._Site-pages.abonnement', [
            'plans' => $plans,
            'plateforme' => $plateforme
        ]);
    }

    /**
     * Détail d'un plan (public)
     */
    public function planDetail($id)
    {
        $plan = Plan::with('devise')->findOrFail($id);
        $plateforme = Plateforme::first();
        
        return view('components._Site-pages.plan-detail', [
            'plan' => $plan,
            'plateforme' => $plateforme
        ]);
    }

    // ============================================
    // API - CHARGER DÉTAILS PLAN POUR MODAL (AJAX) (CODE ORIGINAL CONSERVÉ)
    // ============================================

   /**
 * Charger les détails d'un plan pour le modal (AJAX)
 */
public function getPlanDetails($id)
{
    try {
        $plan = Plan::with('devise')->findOrFail($id);
        
        // ✅ Gestion des modules (déjà array grâce au casting)
        $modules = $plan->modules_inclus;
        if (is_string($modules)) {
            $modules = json_decode($modules, true);
        }
        $modules = $modules ?? [];
        
        // ✅ Gestion des modes de paiement (déjà array grâce au casting)
        $modePaiementAcceptes = $plan->mode_paiement_acceptes;
        if (is_string($modePaiementAcceptes)) {
            $modePaiementAcceptes = json_decode($modePaiementAcceptes, true);
        }
        $modePaiementAcceptes = $modePaiementAcceptes ?? [];
        
        return response()->json([
            'success' => true,
            'plan' => [
                'id' => $plan->id,
                'code_plan' => $plan->code_plan,
                'nom_plan' => $plan->nom_plan,
                'description' => $plan->description,
                'couleur_hex' => $plan->couleur_hex ?? '#007bff',
                'icone' => $plan->icone ?? 'fas-crown',
                'prix_mensuel' => $plan->prix_mensuel,
                'prix_annuel' => $plan->prix_annuel,
                'prix_trimestriel' => $plan->prix_trimestriel,
                'prix_semestriel' => $plan->prix_semestriel,
                'devise' => $plan->devise?->code ?? 'CDF',
                'max_eleves' => $plan->max_eleves,
                'max_enseignants' => $plan->max_enseignants,
                'max_classes' => $plan->max_classes,
                'max_etablissements' => $plan->max_etablissements ?? 1,
                'nb_etablissements' => $plan->nb_etablissements ?? 1,
                'stockage_max_mb' => $plan->stockage_max_mb,
                'modules_inclus' => $modules,
                'mode_paiement_acceptes' => $modePaiementAcceptes,
                'support_niveau' => $plan->support_niveau ?? 'standard',
                'support_niveau_label' => $this->getSupportLabel($plan->support_niveau),
                'est_populaire' => $plan->est_populaire ?? false,
                'badge_texte' => $plan->badge_texte,
                'periode_essai_jours' => $plan->periode_essai_jours ?? 0,
                'actif' => $plan->actif,
                'visible_public' => $plan->visible_public,
                'ordre_affichage' => $plan->ordre_affichage,
                'support_description' => $plan->support_description, // Utilise l'accesseur
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur chargement plan: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Impossible de charger les détails du plan'
        ], 404);
    }
}

/**
 * Retourne le libellé du niveau de support
 */
private function getSupportLabel($niveau)
{
    $labels = [
        'standard' => 'Standard',
        'prioritaire' => 'Prioritaire',
        'dedie' => 'Dédié'
    ];
    return $labels[$niveau] ?? 'Standard';
}

    // ============================================
    // GÉNÉRER LE FORMULAIRE PDF À TÉLÉCHARGER (CODE ORIGINAL CONSERVÉ)
    // ============================================

    /**
     * Génère le formulaire d'inscription PDF à télécharger
     */
    public function genererFormulairePDF(Request $request)
    {
        // Récupérer le plan_id depuis la requête (passé en paramètre)
        $planId = $request->query('plan_id');
        
        if ($planId) {
            // Si un plan spécifique est demandé, ne charger que celui-là
            $plans = Plan::where('id', $planId)
                         ->where('actif', true)
                         ->get();
        } else {
            // Sinon, charger tous les plans actifs
            $plans = Plan::where('actif', true)
                         ->orderBy('ordre_affichage')
                         ->get();
        }
        
        $plateforme = Plateforme::first();
        
        $pdf = Pdf::loadView('components._Site-pages.pdf.formulaire-inscription', [
            'plans' => $plans,
            'plateforme' => $plateforme,
            'selectedPlanId' => $planId // Passer l'ID pour pré-sélectionner
        ]);
        
        // Configuration du PDF (format A4)
        $pdf->setPaper('A4', 'portrait');
        
        // Téléchargement du fichier
        return $pdf->download('formulaire-inscription-' . date('Y-m-d') . '.pdf');
    }

    // ============================================
    // PAGES STATIQUES PUBLIQUES (CODE ORIGINAL CONSERVÉ)
    // ============================================
    
    public function contact()
    {
        $plateforme = Plateforme::first();
        return view('components._Site-pages.contact', compact('plateforme'));
    }
    
    public function ecole()
    {
        $plateforme = Plateforme::first();
        return view('components._Site-pages.ecole', compact('plateforme'));
    }
    
    public function admission()
    {
        $plateforme = Plateforme::first();
        return view('components._Site-pages.admission', compact('plateforme'));
    }
    
    public function pedagogie()
    {
        $plateforme = Plateforme::first();
        return view('components._Site-pages.pedagogie', compact('plateforme'));
    }
    
    public function actu()
    {
        $plateforme = Plateforme::first();
        return view('components._Site-pages.actu', compact('plateforme'));
    }
    
    public function communication()
    {
        $plateforme = Plateforme::first();
        return view('components._Site-pages.communication', compact('plateforme'));
    }
    
    public function calendrier()
    {
        $plateforme = Plateforme::first();
        return view('components._Site-pages.calendrier', compact('plateforme'));
    }
    
    public function programme()
    {
        $plateforme = Plateforme::first();
        return view('components._Site-pages.programme', compact('plateforme'));
    }
    
    public function annuaire()
    {
        $plateforme = Plateforme::first();
        return view('components._Site-pages.annuaire', compact('plateforme'));
    }

    // ============================================
    // INDICATEURS PAR RÔLE
    // ============================================
/**
 * Récupérer les indicateurs selon le rôle de l'utilisateur
 * Respecte le ScopeByEtablissement pour l'isolation des données
 * 
 * @param string|null $roleCode
 * @return array
 */
private function getIndicateurs($roleCode): array
{
    $user = Auth::user();
    $indicateurs = [];

    if (!$user || !$roleCode) {
        return $indicateurs;
    }

    switch ($roleCode) {
        case self::ROLE_SUPER_ADMIN:
            // SUPER ADMIN : Vue globale sur tous les établissements
            $indicateurs = [
                'etablissements' => Etablissement::count(),
                'eleves' => Eleve::count(),
                'enseignants' => Enseignant::count(),
                'parents' => Parents::count(),
                'classes' => Classe::count(),
            ];
            break;

        case 'ADMIN_ECOLE':
        case 'DIRECTION':
            // ADMIN ÉCOLE : Vue sur son établissement uniquement (scope automatique)
            $indicateurs = [
                'eleves' => Eleve::count(),
                'enseignants' => Enseignant::count(),
                'parents' => Parents::count(),
                'classes' => Classe::count(),
            ];
            
            // Ajouter le nombre total de paiements si la table existe
            if (class_exists(Paiement::class)) {
                $indicateurs['paiements'] = Paiement::count();
            }
            break;

        case 'ENSEIGNANT':
            // ENSEIGNANT : Ses classes, ses élèves
            if ($user->enseignant_id) {
                $enseignantId = $user->enseignant_id;
                
                // Nombre de classes où cet enseignant intervient
                $indicateurs['mes_classes'] = Cour::where('enseignant_id', $enseignantId)
                    ->distinct('classe_id')
                    ->count('classe_id');
                
                // Nombre d'élèves dans ses classes
                $classesIds = Cour::where('enseignant_id', $enseignantId)
                    ->pluck('classe_id')
                    ->unique()
                    ->toArray();
                
                if (!empty($classesIds)) {
                    $indicateurs['mes_eleves'] = Eleve::whereIn('classe_actuelle_id', $classesIds)->count();
                    
                    // Moyenne des notes pour les cours de cet enseignant
                    $moyenne = Note::whereHas('cours', function($q) use ($enseignantId) {
                            $q->where('enseignant_id', $enseignantId);
                        })
                        ->avg('cote_obtenue');
                    
                    $indicateurs['moyenne_classe'] = $moyenne ? round($moyenne, 1) : 0;
                } else {
                    $indicateurs['mes_eleves'] = 0;
                    $indicateurs['moyenne_classe'] = 0;
                }
            }
            break;

        case 'ELEVE':
            // ÉLÈVE : Ses notes, ses absences
            if ($user->eleve_id) {
                $eleveId = $user->eleve_id;
                
                // Moyenne générale de l'élève
                $moyenne = Note::where('eleve_id', $eleveId)
                    ->avg('cote_obtenue');
                $indicateurs['moyenne_generale'] = $moyenne ? round($moyenne, 1) : 0;
                
                // Nombre de notes
                $indicateurs['mes_notes'] = Note::where('eleve_id', $eleveId)->count();
                
                // Nombre d'absences
                $indicateurs['mes_absences'] = Absence::where('eleve_id', $eleveId)->count();
                
                // Taux d'assiduité
                $totalPresences = Presence::where('eleve_id', $eleveId)->count();
                $absences = Absence::where('eleve_id', $eleveId)->count();
                $tauxAssiduite = $totalPresences > 0 
                    ? round((($totalPresences - $absences) / $totalPresences) * 100, 1)
                    : 100;
                $indicateurs['taux_assiduite'] = $tauxAssiduite;
            }
            break;

        case 'PARENT':
            // PARENT : Ses enfants et leurs données
            if ($user->parent_id) {
                $parentId = $user->parent_id;
                
                // Récupérer les IDs des enfants du parent
                $eleveIds = DB::table('parent_eleve')
                    ->where('parent_id', $parentId)
                    ->pluck('eleve_id')
                    ->toArray();
                
                // Nombre d'enfants
                $indicateurs['mes_enfants'] = count($eleveIds);
                
                if (!empty($eleveIds)) {
                    // ============================================
                    // NOTES
                    // ============================================
                    $notes = Note::whereIn('eleve_id', $eleveIds);
                    $indicateurs['total_notes'] = (clone $notes)->count();
                    $moyenneGenerale = (clone $notes)->avg('cote_obtenue');
                    $indicateurs['moyenne_generale'] = $moyenneGenerale ? round($moyenneGenerale, 1) : 0;
                    
                    // ============================================
                    // ABSENCES
                    // ============================================
                    $absences = Absence::whereIn('eleve_id', $eleveIds);
                    $indicateurs['total_absences'] = (clone $absences)->count();
                    $absencesNonJustifiees = (clone $absences)->where('justifiee', false)->count();
                    $indicateurs['absences_non_justifiees'] = $absencesNonJustifiees;
                    
                    // ============================================
                    // PAIEMENTS (CORRECTION - sans date_echeance)
                    // ============================================
                    if (class_exists(Paiement::class)) {
                        // Compter les paiements des enfants
                        $paiements = Paiement::whereIn('eleve_id', $eleveIds);
                        $indicateurs['paiements_effectues'] = (clone $paiements)->count();
                        
                        // Montant total payé
                        $montantTotalPaye = (clone $paiements)->sum('montant_paye');
                        $indicateurs['montant_total_paye'] = number_format($montantTotalPaye, 0, ',', ' ');
                        
                        // Restes à payer (si la colonne existe)
                        if (Schema::hasColumn('paiements', 'reste_a_payer')) {
                            $resteAPayer = (clone $paiements)->sum('reste_a_payer');
                            $indicateurs['reste_a_payer'] = number_format($resteAPayer, 0, ',', ' ');
                        }
                        
                        // Paiements en retard (selon statut)
                        $paiementsEnRetard = (clone $paiements)->where('statut', 'en_retard')->count();
                        $indicateurs['paiements_en_retard'] = $paiementsEnRetard;
                        
                        // Paiements partiels
                        $paiementsPartiels = (clone $paiements)->where('statut', 'partiel')->count();
                        $indicateurs['paiements_partiels'] = $paiementsPartiels;
                        
                        // Paiements complets
                        $paiementsComplets = (clone $paiements)->where('statut', 'complet')->count();
                        $indicateurs['paiements_complets'] = $paiementsComplets;
                    }
                    
                    // ============================================
                    // BULLETINS
                    // ============================================
                    $bulletins = Bulletin::whereIn('eleve_id', $eleveIds);
                    $indicateurs['total_bulletins'] = (clone $bulletins)->count();
                    
                    // Dernier bulletin publié
                    $dernierBulletin = (clone $bulletins)
                        ->with('eleve.personne')
                        ->orderBy('date_edition', 'desc')
                        ->first();
                    
                    if ($dernierBulletin) {
                        $indicateurs['dernier_bulletin'] = [
                            'eleve_nom' => $dernierBulletin->eleve->personne->nom_complet ?? 'N/A',
                            'periode' => $dernierBulletin->periode->periode ?? 'N/A',
                            'pourcentage' => $dernierBulletin->pourcentage,
                            'mention' => $dernierBulletin->mention,
                            'date' => $dernierBulletin->date_edition->format('d/m/Y'),
                        ];
                    }
                    
                    // ============================================
                    // ÉVÉNEMENTS À VENIR
                    // ============================================
                    // Récupérer l'établissement des enfants (tous du même établissement normalement)
                    $etablissementId = Eleve::whereIn('id', $eleveIds)
                        ->whereHas('inscription', function($q) {
                            $q->whereNotNull('etablissement_id');
                        })
                        ->first()?->inscription?->etablissement_id;
                    
                    if ($etablissementId) {
                        $evenements = Evenement::where('etablissement_id', $etablissementId)
                            ->where('date_debut', '>=', now())
                            ->where(function($q) {
                                $q->where('concerne_qui', 'tous')
                                  ->orWhere('concerne_qui', 'parents');
                            })
                            ->count();
                        $indicateurs['evenements_a_venir'] = $evenements;
                    } else {
                        $indicateurs['evenements_a_venir'] = 0;
                    }
                    
                    // ============================================
                    // NOTIFICATIONS NON LUES
                    // ============================================
                    $indicateurs['notifications_non_lues'] = DB::table('notifications')
                        ->where('notifiable_id', $user->id)
                        ->where('notifiable_type', 'App\Models\Utilisateur')
                        ->whereNull('read_at')
                        ->count();
                } else {
                    // Aucun enfant
                    $indicateurs['total_notes'] = 0;
                    $indicateurs['moyenne_generale'] = 0;
                    $indicateurs['total_absences'] = 0;
                    $indicateurs['absences_non_justifiees'] = 0;
                    $indicateurs['paiements_effectues'] = 0;
                    $indicateurs['montant_total_paye'] = '0';
                    $indicateurs['paiements_en_retard'] = 0;
                    $indicateurs['paiements_partiels'] = 0;
                    $indicateurs['paiements_complets'] = 0;
                    $indicateurs['total_bulletins'] = 0;
                    $indicateurs['evenements_a_venir'] = 0;
                    $indicateurs['notifications_non_lues'] = 0;
                }
            }
            break;

        default:
            $indicateurs = [];
    }

    return $indicateurs;
}
}