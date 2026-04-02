<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdministrationDashboardController extends Controller
{
    /**
     * Récupérer l'ID de l'établissement de l'utilisateur connecté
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
        
        return $user->personne?->etablissement_id;
    }
    
    /**
     * Afficher le tableau de bord de l'administration avec données dynamiques
     */
    public function index()
    {
        // Vérifier que l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $etablissementId = $this->getEtablissementId();
        
        // Récupérer les données du tableau de bord
        $stats = $this->getStats($etablissementId);
        $alertes = $this->getAlertes($etablissementId);
        $activitesRecentes = $this->getActivitesRecentes($etablissementId);
        $topClasses = $this->getTopClasses($etablissementId);
        $derniersPaiements = $this->getDerniersPaiements($etablissementId);
        $repartitionNiveaux = $this->getRepartitionNiveaux($etablissementId);
        
        return view('Home/Home-page/dasboard', compact(
            'stats', 
            'alertes', 
            'activitesRecentes', 
            'topClasses',
            'derniersPaiements',
            'repartitionNiveaux'
        ));
    }
    
    /**
     * Récupérer les statistiques générales
     */
    private function getStats($etablissementId)
    {
        // Total élèves - CORRIGÉ
        $totalEleves = DB::table('eleves')
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->whereExists(function($sub) use ($etablissementId) {
                    $sub->select(DB::raw(1))
                        ->from('inscriptions')
                        ->whereColumn('inscriptions.id', 'eleves.inscription_id')
                        ->where('inscriptions.etablissement_id', $etablissementId);
                });
            })
            ->count();
        
        // Total enseignants
        $totalEnseignants = DB::table('enseignants')
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->count();
        
        // Total classes
        $totalClasses = DB::table('classes')
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->where('active', 1)
            ->count();
        
        // Total parents - CORRIGÉ
        $totalParents = DB::table('parents')
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->whereExists(function($sub) use ($etablissementId) {
                    $sub->select(DB::raw(1))
                        ->from('inscriptions')
                        ->whereColumn('inscriptions.id', 'parents.inscription_id')
                        ->where('inscriptions.etablissement_id', $etablissementId);
                });
            })
            ->count();
        
        // Taux de présence aujourd'hui
        $aujourdhui = Carbon::today();
        $totalPresences = DB::table('presences')
            ->whereDate('date_presence', $aujourdhui)
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->count();
        
        $totalAbsences = DB::table('presences')
            ->whereDate('date_presence', $aujourdhui)
            ->where('est_absence', 1)
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->count();
        
        $tauxPresence = $totalPresences > 0 
            ? round((($totalPresences - $totalAbsences) / $totalPresences) * 100, 1)
            : 0;
        
        // Année scolaire en cours
        $anneeEnCours = DB::table('annees_scolaires')
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->where('statut', 'en_cours')
            ->first();
        
        return [
            'total_eleves' => $totalEleves,
            'total_enseignants' => $totalEnseignants,
            'total_classes' => $totalClasses,
            'total_parents' => $totalParents,
            'taux_presence' => $tauxPresence,
            'annee_scolaire' => $anneeEnCours?->annee ?? 'Non définie',
        ];
    }
    
    /**
     * Récupérer les alertes
     */
    private function getAlertes($etablissementId)
    {
        $alertes = [];
        
        // Absences non justifiées (7 derniers jours)
        $absencesNonJustifiees = DB::table('presences')
            ->where('est_absence', 1)
            ->where('statut_justification', 'en_attente')
            ->whereDate('date_presence', '>=', Carbon::now()->subDays(7))
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->count();
        
        if ($absencesNonJustifiees > 0) {
            $alertes[] = [
                'type' => 'danger',
                'icon' => 'feather-alert-triangle',
                'message' => "{$absencesNonJustifiees} absence(s) non justifiée(s) cette semaine",
                'lien' => route('admin.presences.index')
            ];
        }
        
        // Classes sans titulaire
        $classesSansTitulaire = DB::table('classes')
            ->whereNull('enseignant_titulaire_id')
            ->where('active', 1)
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->count();
        
        if ($classesSansTitulaire > 0) {
            $alertes[] = [
                'type' => 'info',
                'icon' => 'feather-users',
                'message' => "{$classesSansTitulaire} classe(s) sans titulaire",
                'lien' => route('admin.classes.index')
            ];
        }
        
        return $alertes;
    }
    
    /**
     * Récupérer les activités récentes
     */
    private function getActivitesRecentes($etablissementId)
    {
        $activites = [];
        
        // Dernières inscriptions
        $dernieresInscriptions = DB::table('inscriptions')
            ->select('id', 'nom_complet_eleve', 'statut_inscription', 'created_at')
            ->where('statut_inscription', 'inscription_validee')
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        foreach ($dernieresInscriptions as $inscription) {
            $activites[] = [
                'type' => 'inscription',
                'icon' => 'feather-user-plus',
                'title' => 'Nouvelle inscription',
                'description' => $inscription->nom_complet_eleve,
                'date' => Carbon::parse($inscription->created_at)->diffForHumans(),
            ];
        }
        
        // Trier par date
        usort($activites, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        
        return array_slice($activites, 0, 10);
    }
    
    /**
     * Récupérer le top 5 des classes avec meilleure moyenne
     */
    private function getTopClasses($etablissementId)
    {
        $topClasses = DB::table('classements')
            ->select(
                'classes.id',
                'classes.nom as classe_nom',
                DB::raw('AVG(classements.pourcentage) as moyenne_classe'),
                DB::raw('COUNT(classements.id) as total_eleves')
            )
            ->join('classes', 'classements.classe_id', '=', 'classes.id')
            ->where('classements.statut', 'valide')
            ->where('classements.type_classement', 'periode')
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('classes.etablissement_id', $etablissementId);
            })
            ->groupBy('classes.id', 'classes.nom')
            ->orderBy('moyenne_classe', 'desc')
            ->limit(5)
            ->get();
        
        return $topClasses->map(function($classe) {
            $classe->moyenne_classe = round($classe->moyenne_classe, 1);
            return $classe;
        });
    }
    
    /**
     * Récupérer les derniers paiements
     */
    private function getDerniersPaiements($etablissementId)
    {
        $paiements = DB::table('paiements')
            ->select(
                'paiements.id',
                'paiements.montant_paye',
                'paiements.statut',
                'paiements.created_at',
                'eleves.id as eleve_id',
                'eleves.matricule',
                'personnes.nom_complet as eleve_nom'
            )
            ->join('eleves', 'paiements.eleve_id', '=', 'eleves.id')
            ->join('personnes', 'eleves.personne_id', '=', 'personnes.id')
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('paiements.etablissement_id', $etablissementId);
            })
            ->orderBy('paiements.created_at', 'desc')
            ->limit(10)
            ->get();
        
        return $paiements->map(function($paiement) {
            return [
                'id' => $paiement->id,
                'eleve_id' => $paiement->eleve_id,
                'eleve_nom' => $paiement->eleve_nom,
                'matricule' => $paiement->matricule,
                'montant' => $paiement->montant_paye,
                'statut' => $paiement->statut,
                'date' => $paiement->created_at,
                'avatar' => asset('assets/images/avatar/default.png')
            ];
        });
    }
    
    /**
     * Récupérer la répartition par niveau
     */
    private function getRepartitionNiveaux($etablissementId)
    {
        $couleurs = ['#3454d1', '#0d519e', '#1976d2', '#1e88e5', '#2196f3', '#42a5f5'];
        
        $repartition = DB::table('niveaux_scolaires')
            ->select(
                'niveaux_scolaires.id',
                'niveaux_scolaires.nom',
                DB::raw('COUNT(classes.id) as total_classes'),
                DB::raw('(SELECT COUNT(*) FROM eleves WHERE classe_actuelle_id IN (SELECT id FROM classes WHERE classes.niveau_id = niveaux_scolaires.id)) as total_eleves')
            )
            ->leftJoin('classes', 'niveaux_scolaires.id', '=', 'classes.niveau_id')
            ->when($etablissementId !== null, function($query) use ($etablissementId) {
                $query->where('niveaux_scolaires.etablissement_id', $etablissementId);
            })
            ->groupBy('niveaux_scolaires.id', 'niveaux_scolaires.nom')
            ->orderBy('niveaux_scolaires.ordre')
            ->get();
        
        return $repartition->map(function($niveau, $index) use ($couleurs) {
            return [
                'id' => $niveau->id,
                'nom' => $niveau->nom,
                'total' => $niveau->total_eleves,
                'couleur' => $couleurs[$index % count($couleurs)]
            ];
        });
    }
    
    /**
     * API: Récupérer les statistiques (pour AJAX)
     */
    public function stats()
    {
        $etablissementId = $this->getEtablissementId();
        $stats = $this->getStats($etablissementId);
        
        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}