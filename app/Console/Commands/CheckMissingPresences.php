<?php
// app/Console/Commands/CheckMissingPresences.php

namespace App\Console\Commands;

use App\Models\Classe;
use App\Models\Presence;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CheckMissingPresences extends Command
{
    protected $signature = 'presences:check-missing
                            {--etablissement= : ID de l\'établissement}';
    
    protected $description = 'Vérifie les classes qui n\'ont pas fait l\'appel';

    public function handle()
    {
        $etablissementId = $this->option('etablissement');
        $date = now()->format('Y-m-d');

        $this->info("🔍 Vérification des appels manquants");
        $this->info("📅 Date: " . Carbon::parse($date)->format('d/m/Y'));

        $query = Classe::with('etablissement')->where('active', true);
        
        if ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        }

        $classes = $query->get();
        $classesSansAppel = [];

        foreach ($classes as $classe) {
            $hasPresences = Presence::where('classe_id', $classe->id)
                ->whereDate('date_presence', $date)
                ->exists();

            if (!$hasPresences) {
                $classesSansAppel[] = $classe;
            }
        }

        if (empty($classesSansAppel)) {
            $this->info("✅ Tous les appels ont été effectués");
            return 0;
        }

        $this->warn("⚠️  Classes sans appel: " . count($classesSansAppel));
        
        $this->table(
            ['ID', 'Établissement', 'Classe', 'Responsable'],
            array_map(function($classe) {
                return [
                    $classe->id,
                    $classe->etablissement->nom ?? 'N/A',
                    $classe->nom,
                    $classe->etablissement->directeur_id ?? 'Non défini'
                ];
            }, $classesSansAppel)
        );

        // Envoyer un email d'alerte
        if (!empty($classesSansAppel)) {
            $this->sendAlertEmail($classesSansAppel);
        }

        Log::warning('Classes sans appel détectées', [
            'date' => $date,
            'count' => count($classesSansAppel),
            'classes' => array_map(function($c) { return $c->id; }, $classesSansAppel)
        ]);

        return 0;
    }

    private function sendAlertEmail(array $classes)
    {
        $adminEmail = config('mail.admin_email', 'admin@schoolapp.com');
        
        Mail::send('emails.missing-presences', [
            'date' => now()->format('d/m/Y'),
            'classes' => $classes
        ], function($message) use ($adminEmail) {
            $message->to($adminEmail)
                    ->subject('⚠️ ALERTE: Appels manquants - ' . now()->format('d/m/Y'));
        });
    }
}