<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Etablissement;
use App\Models\Souscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistiqueController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'mois');
        
        // Croissance des inscriptions
        $croissance = $this->getCroissanceInscriptions($periode);
        
        // Répartition des revenus par plan
        $revenusParPlan = Souscription::select(
                'plans.nom_plan',
                DB::raw('COUNT(souscriptions.id) as nb_souscriptions'),
                DB::raw('SUM(souscriptions.montant_souscrit) as revenu_mensuel')
            )
            ->join('plans', 'souscriptions.plan_id', '=', 'plans.id')
            ->where('souscriptions.statut', 'active')
            ->groupBy('plans.id', 'plans.nom_plan')
            ->get();
        
        // Taux de rétention
        $retenue = $this->getTauxRetention();
        
        // Géolocalisation des écoles
        $ecolesParVille = Etablissement::select('commune', DB::raw('count(*) as total'))
            ->groupBy('commune')
            ->get();
        
        return view('super-admin.statistiques.index', compact(
            'croissance', 'revenusParPlan', 'retenue', 'ecolesParVille'
        ));
    }

    private function getCroissanceInscriptions($periode)
    {
        $query = Etablissement::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as mois'),
            DB::raw('count(*) as total')
        )
        ->groupBy('mois')
        ->orderBy('mois', 'desc')
        ->limit(12);
        
        if ($periode == 'annee') {
            $query = Etablissement::select(
                DB::raw('YEAR(created_at) as annee'),
                DB::raw('count(*) as total')
            )
            ->groupBy('annee')
            ->orderBy('annee', 'desc')
            ->limit(5);
        }
        
        return $query->get();
    }

    private function getTauxRetention()
    {
        $total = Souscription::where('statut', '!=', 'resiliee')->count();
        $resiliees = Souscription::where('statut', 'resiliee')->count();
        
        $taux = $total > 0 ? (($total - $resiliees) / $total) * 100 : 0;
        
        return [
            'total' => $total,
            'resiliees' => $resiliees,
            'taux' => round($taux, 2)
        ];
    }
}