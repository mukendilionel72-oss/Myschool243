<?php

namespace App\Console;

use App\Console\Commands\MakeCrudCommand;
use App\Console\Commands\MakeEntityCommand;
use App\Console\Commands\MakeServiceCommand;
use App\Console\Commands\CheckSubscriptionsExpiry;
use App\Console\Commands\UpdateAssiduiteStats;
use App\Console\Commands\SendReminderNotifications;
use App\Console\Commands\CleanOldPresences;
use App\Console\Commands\GenerateAssiduiteReport;
use App\Console\Commands\SyncPresences;
use App\Console\Commands\CalculateClassAverage;
use App\Console\Commands\CheckMissingPresences;
use App\Console\Commands\CleanOldMessages; // ✅ AJOUT
use App\Console\Commands\MessagesMaintenance; // ✅ AJOUT
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        // Commandes EsperoSoft
        MakeEntityCommand::class,
        MakeCrudCommand::class,
        MakeServiceCommand::class,
        
        // Commande de vérification des souscriptions
        CheckSubscriptionsExpiry::class,
        
        // ==========================================
        // COMMANDES DE GESTION DES PRÉSENCES
        // ==========================================
        UpdateAssiduiteStats::class,
        SendReminderNotifications::class,
        CleanOldPresences::class,
        GenerateAssiduiteReport::class,     
        SyncPresences::class,
        CalculateClassAverage::class,
        CheckMissingPresences::class,
        
        // ==========================================
        // COMMANDES DE GESTION DES MESSAGES
        // ==========================================
        CleanOldMessages::class,        // ✅ Nettoyage des anciens messages
        MessagesMaintenance::class,     // ✅ Maintenance des tables de messagerie
    ];

    /**
     * The application's route middleware aliases.
     *
     * @var array<string, class-string|string>
     */
    protected $middlewareAliases = [
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'precognitive' => \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
    ];

    /**
     * Define the application's command schedule.
     * 
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule): void
    {
        // ==========================================
        // CRON PÉRIODES SCOLAIRES
        // ==========================================
        // Exécuter toutes les heures
        $schedule->command('scolarite:check-periodes')->hourly();
        
        // ==========================================
        // CRON SOUSCRIPTIONS - VÉRIFICATION QUOTIDIENNE
        // ==========================================
        // Vérification quotidienne des souscriptions (à 01h00 chaque jour)
        $schedule->command('subscriptions:check-expiry')
                 ->dailyAt('01:00')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/cron-subscriptions.log'));
        
        // ==========================================
        // CRON SOUSCRIPTIONS - VÉRIFICATION URGENTE (toutes les 6 heures)
        // ==========================================
        // Vérification toutes les 6 heures pour les expirations urgentes
        $schedule->command('subscriptions:check-expiry')
                 ->everySixHours()
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/cron-subscriptions-urgent.log'));
        
        // ==========================================
        // CRON GESTION DES PRÉSENCES
        // ==========================================
        
        // 📊 Mise à jour quotidienne des statistiques d'assiduité (23h30)
        $schedule->command('assiduite:update')
                 ->dailyAt('23:30')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/assiduite-update.log'))
                 ->emailOutputOnFailure(config('mail.admin_email', 'admin@schoolapp.com'));
        
        // 📧 Envoi des rappels de justification (tous les jours à 08h00)
        $schedule->command('notifications:reminder --days=7')
                 ->dailyAt('08:00')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/reminder-notifications.log'));
        
        // 📧 Envoi des rappels pour absences de plus de 3 jours (tous les jours à 14h00)
        $schedule->command('notifications:reminder --days=3')
                 ->dailyAt('14:00')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/reminder-urgent.log'));
        
        // 🧹 Nettoyage mensuel des anciennes présences (1er du mois à 02h00)
        $schedule->command('presences:clean --days=365')
                 ->monthlyOn(1, '02:00')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/clean-presences.log'));
        
        // 📈 Rapport hebdomadaire d'assiduité (Lundi à 06h00)
        $schedule->command('assiduite:report --format=pdf')
                 ->weekly()->mondays()->at('06:00')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/assiduite-report.log'));
        
        // 📊 Rapport mensuel d'assiduité (1er du mois à 07h00)
        $schedule->command('assiduite:report --format=pdf')
                 ->monthlyOn(1, '07:00')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/assiduite-monthly-report.log'));
        
        // 🔄 Synchronisation des présences manquantes (toutes les heures)
        $schedule->command('presences:sync')
                 ->hourly()
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/presences-sync.log'));
        
        // 📊 Calcul des moyennes de classe (dimanche à 23h00)
        $schedule->command('assiduite:class-average')
                 ->weekly()->sundays()->at('23:00')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/class-average.log'));
        
        // ⏰ Vérification des présences manquantes (tous les jours à 19h00)
        $schedule->command('presences:check-missing')
                 ->dailyAt('19:00')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/check-missing-presences.log'));
        
        // ==========================================
        // 🧹 CRON GESTION DES MESSAGES (NOUVEAU)
        // ==========================================
        
        // ✅ Nettoyage hebdomadaire des messages fermés (soft delete)
        // Dimanche à 02h30 - Conservation 6 mois
        $schedule->command('messages:clean --months=6 --soft-delete')
                 ->weekly()
                 ->sundays()
                 ->at('02:30')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/messages-clean-soft.log'))
                 ->emailOutputOnFailure(config('mail.admin_email', 'admin@schoolapp.com'));
        
        // ✅ Nettoyage mensuel des messages très anciens (hard delete)
        // 1er du mois à 03h30 - Conservation 12 mois
        $schedule->command('messages:clean --months=12 --force')
                 ->monthlyOn(1, '03:30')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/messages-clean-hard.log'));
        
        // ✅ Nettoyage quotidien des pièces jointes orphelines
        // Tous les jours à 04h30
        $schedule->command('messages:clean --months=0')
                 ->daily()
                 ->at('04:30')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/attachments-clean.log'));
        
        // ✅ Maintenance hebdomadaire des tables de messagerie
        // Dimanche à 05h00 - Vérification et réparation
        $schedule->command('messages:maintenance --check --repair')
                 ->weekly()
                 ->sundays()
                 ->at('05:00')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/messages-maintenance.log'));
        
        // ✅ Rapport hebdomadaire des statistiques de messagerie
        // Lundi à 08h00
        $schedule->command('messages:maintenance --stats')
                 ->weekly()
                 ->mondays()
                 ->at('08:00')
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/messages-stats.log'));
        
        // ==========================================
        // POUR LES TESTS UNIQUEMENT (décommenter si besoin)
        // ==========================================
        // $schedule->command('subscriptions:check-expiry')->everyMinute();
        // $schedule->command('assiduite:update')->everyMinute();
        // $schedule->command('assiduite:report')->everyMinute();
        // $schedule->command('messages:clean --dry-run')->everyMinute(); // Test mode dry run
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        // Enregistrement manuel des commandes EsperoSoft
        $this->getArtisan()->add(new MakeEntityCommand());
        $this->getArtisan()->add(new MakeCrudCommand());
        $this->getArtisan()->add(new MakeServiceCommand());

        // Inclusion des commandes définies dans routes/console.php
        require base_path('routes/console.php');
    }
}