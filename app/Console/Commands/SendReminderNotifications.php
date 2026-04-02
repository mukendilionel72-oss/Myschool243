<?php
// app/Console/Commands/SendReminderNotifications.php

namespace App\Console\Commands;

use App\Models\Presence;
use App\Models\NotificationSms;
use App\Services\PresenceService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendReminderNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:reminder
                            {--days=7 : Nombre de jours avant rappel}
                            {--etablissement= : ID de l\'établissement spécifique}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoie des rappels pour les absences non justifiées';

    protected PresenceService $presenceService;

    public function __construct(PresenceService $presenceService)
    {
        parent::__construct();
        $this->presenceService = $presenceService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) $this->option('days');
        $etablissementId = $this->option('etablissement');
        $dateLimite = Carbon::now()->subDays($days);

        $this->info("📧 Début envoi des rappels de justification");
        $this->info("⏰ Rappel pour absences > {$days} jours");

        try {
            // Récupérer les absences non justifiées en attente depuis plus de X jours
            $query = Presence::with(['eleve.personne', 'eleve.inscription.etablissement', 'eleve.parents.personne'])
                ->where('statut', 'absent')
                ->where('statut_justification', 'en_attente')
                ->where('date_presence', '<=', $dateLimite)
                ->whereDoesntHave('notificationsSms', function($q) {
                    $q->where('type', 'rappel')
                      ->where('created_at', '>=', Carbon::now()->subDays(7));
                });

            if ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
                $this->info("🏫 Établissement: ID {$etablissementId}");
            }

            $absences = $query->get();
            $total = $absences->count();

            $this->info("📋 Absences à rappeler: {$total}");

            if ($total === 0) {
                $this->info("✅ Aucun rappel à envoyer");
                return 0;
            }

            $progressBar = $this->output->createProgressBar($total);
            $progressBar->start();

            $stats = [
                'total' => $total,
                'envoyes' => 0,
                'erreurs' => 0,
                'details' => []
            ];

            foreach ($absences as $absence) {
                try {
                    $eleve = $absence->eleve;
                    
                    if (!$eleve || !$eleve->parents || $eleve->parents->isEmpty()) {
                        $stats['details'][] = [
                            'absence_id' => $absence->id,
                            'eleve_id' => $absence->eleve_id,
                            'error' => 'Aucun parent trouvé'
                        ];
                        $stats['erreurs']++;
                        $progressBar->advance();
                        continue;
                    }

                    $periode = $this->getPeriodeLibelle($absence->periode_journee);
                    $joursRetard = Carbon::parse($absence->date_presence)->diffInDays(now());

                    $contenu = sprintf(
                        "🔔 RAPPEL - Absence de %s %s du %s (%s)\n" .
                        "Date: %s\n" .
                        "Délai: %d jours sans justification\n" .
                        "Veuillez justifier cette absence dans les plus brefs délais.",
                        $eleve->personne->nom_complet,
                        $eleve->matricule,
                        $absence->date_presence->format('d/m/Y'),
                        $periode,
                        $joursRetard
                    );

                    foreach ($eleve->parents as $parent) {
                        if ($parent->personne && $parent->personne->telephone) {
                            // Vérifier si déjà un rappel envoyé récemment
                            $recentRappel = NotificationSms::where('presence_id', $absence->id)
                                ->where('type', 'rappel')
                                ->where('created_at', '>=', Carbon::now()->subDays(7))
                                ->exists();

                            if (!$recentRappel) {
                                NotificationSms::creerRappel($absence, $parent->personne->telephone, $contenu)
                                    ->marquerEnvoye();
                                $stats['envoyes']++;
                            }
                        }
                    }

                    $stats['details'][] = [
                        'absence_id' => $absence->id,
                        'eleve' => $eleve->personne->nom_complet,
                        'date' => $absence->date_presence->format('d/m/Y'),
                        'status' => 'OK'
                    ];

                } catch (\Exception $e) {
                    $stats['erreurs']++;
                    $stats['details'][] = [
                        'absence_id' => $absence->id,
                        'error' => $e->getMessage()
                    ];
                    Log::error('Erreur envoi rappel', [
                        'absence_id' => $absence->id,
                        'error' => $e->getMessage()
                    ]);
                }

                $progressBar->advance();
            }

            $progressBar->finish();
            $this->newLine(2);

            $this->info("✅ Rappels envoyés !");
            $this->table(
                ['Statistique', 'Valeur'],
                [
                    ['Total absences à rappeler', $stats['total']],
                    ['Rappels envoyés', $stats['envoyes']],
                    ['Erreurs', $stats['erreurs']],
                ]
            );

            Log::info('Rappels de justification envoyés', $stats);

        } catch (\Exception $e) {
            $this->error("❌ Erreur: " . $e->getMessage());
            Log::error('Erreur envoi rappels', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }

        return 0;
    }

    private function getPeriodeLibelle(string $periode): string
    {
        return match($periode) {
            'matin' => 'Matin',
            'apres-midi' => 'Après-midi',
            'journee' => 'Journée complète',
            default => $periode,
        };
    }
}