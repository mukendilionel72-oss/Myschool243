<?php
// app/Notifications/TrimestreClotureNotification.php

namespace App\Notifications;

use App\Models\Trimestre;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TrimestreClotureNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Trimestre $trimestre
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        $channels = ['database'];
        
        if ($notifiable->email) {
            $channels[] = 'mail';
        }
        
        return $channels;
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'trimestre_cloture',
            'title' => '📊 Trimestre clôturé',
            'message' => "Le {$this->trimestre->nom} a été clôturé",
            'trimestre' => $this->trimestre->nom,
            'statut' => 'cloture',
            'icon' => 'check-circle',
            'color' => 'info',
            'url' => '/admin/trimestres/' . $this->trimestre->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📊 Trimestre clôturé : {$this->trimestre->nom}")
            ->greeting("Bonjour,")
            ->line("Le **{$this->trimestre->nom}** a été automatiquement clôturé.")
            ->line("Les moyennes trimestrielles sont maintenant disponibles.")
            ->action('Voir le bilan', url('/admin/trimestres'));
    }
}