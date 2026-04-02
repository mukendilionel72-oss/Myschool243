<?php

namespace App\Notifications;

use App\Models\PeriodesScolaire;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PeriodeActiveeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $periode;

    public function __construct(PeriodesScolaire $periode)
    {
        $this->periode = $periode;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // Envoyer par email et enregistrer en BDD
    }

    public function toMail($notifiable)
    {
        $annee = $this->periode->anneeScolaire->annee ?? 'N/A';
        
        return (new MailMessage)
            ->subject("🔔 Période activée : {$this->periode->periode}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("La période **{$this->periode->periode}** vient d'être activée automatiquement.")
            ->line("📅 **Année scolaire :** {$annee}")
            ->line("📆 **Dates :** " . ($this->periode->date_debut ? $this->periode->date_debut->format('d/m/Y') : 'N/A') . " → " . ($this->periode->date_fin ? $this->periode->date_fin->format('d/m/Y') : 'N/A'))
            ->line("📚 **Trimestre :** " . ($this->periode->trimestre->nom ?? 'N/A'))
            ->action('Voir les périodes', url('/admin/periodes-scolaires'))
            ->line("Bonne continuation !");
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'periode_activee',
            'periode_id' => $this->periode->id,
            'periode' => $this->periode->periode,
            'message' => "La période {$this->periode->periode} a été activée",
            'date_debut' => $this->periode->date_debut?->format('d/m/Y'),
            'date_fin' => $this->periode->date_fin?->format('d/m/Y'),
            'icon' => 'play-circle',
            'color' => 'success',
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'periode_id' => $this->periode->id,
            'periode' => $this->periode->periode,
            'message' => "Période activée : {$this->periode->periode}",
            'date' => now()->format('d/m/Y H:i'),
        ];
    }
}