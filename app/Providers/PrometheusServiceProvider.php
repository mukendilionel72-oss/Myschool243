<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Spatie\Prometheus\Facades\Prometheus;
use App\Models\Etablissement;
use App\Models\Eleve;
use App\Models\Enseignant;
use App\Models\Paiement;
use Illuminate\Support\Facades\DB;

class PrometheusServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // 1. Métrique simple : nombre d'élèves
        Prometheus::addGauge('eleves_total')
            ->value(function () {
                return Eleve::count();
            });

        // 2. Métrique simple : nombre d'enseignants
        Prometheus::addGauge('enseignants_total')
            ->value(function () {
                return Enseignant::count();
            });

        // 3. Métrique simple : nombre d'établissements actifs
        Prometheus::addGauge('etablissements_actifs')
            ->value(function () {
                return Etablissement::where('active', true)->count();
            });

        // 4. Paiements du jour - CORRECTION ICI
        Prometheus::addGauge('paiements_aujourdhui')
            ->value(function () {
                return Paiement::whereDate('created_at', today())
                    ->sum('montant_paye') ?? 0; // 👈 montant_paye au lieu de montant
            });

        // 5. Nombre de classes (si vous avez le modèle)
        if (class_exists('App\Models\Classe')) {
            Prometheus::addGauge('classes_total')
                ->value(function () {
                    return \App\Models\Classe::count();
                });
        }
    }
}