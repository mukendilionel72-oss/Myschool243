<?php

namespace App\Providers;

use App\Models\Note;
use App\Observers\NoteObserver;
use App\Services\ElevePermissionService;
use App\Services\InscriptionEntityCreator;
use App\Services\ResultService;
use App\Services\Aide\AgentIAService;
use App\Services\Aide\ParentAgentIAService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Services existants
        $this->app->singleton(ElevePermissionService::class, function ($app) {
            return new ElevePermissionService();
        });

        $this->app->singleton(InscriptionEntityCreator::class, function ($app) {
            return new InscriptionEntityCreator(
                $app->make(ElevePermissionService::class)
            );
        });

        // ✅ Enregistrer ResultService en singleton (pour performance)
        $this->app->singleton(ResultService::class, function ($app) {
            return new ResultService();
        });

        // ✅ Enregistrer AgentIAService en singleton (pour l'assistant IA admin/enseignant)
        $this->app->singleton(AgentIAService::class, function ($app) {
            return new AgentIAService();
        });

        // ✅ Enregistrer ParentAgentIAService en singleton (pour l'assistant IA parent)
        $this->app->singleton(ParentAgentIAService::class, function ($app) {
            return new ParentAgentIAService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ✅ Enregistrer l'observer pour les notes
        // Le recalcul des classements se fera automatiquement
        Note::observe(NoteObserver::class);

        // ✅ Map des types polymorphes pour les relations
        Relation::morphMap([
            'enseignant' => \App\Models\Enseignant::class,
            'utilisateur' => \App\Models\Utilisateur::class,
            'parent' => \App\Models\Parents::class,
            'eleve' => \App\Models\Eleve::class,
            'direction' => \App\Models\Direction::class,
            'systeme' => \App\Models\Utilisateur::class,
        ]);

        // Vérifier/créer les permissions au démarrage (optionnel)
        if ($this->app->runningInConsole()) {
            $permissionService = $this->app->make(ElevePermissionService::class);
            $permissionService->ensurePermissionsExist();
        }
    }
}