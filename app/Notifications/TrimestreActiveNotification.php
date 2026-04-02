<?php
// app/Notifications/TrimestreActiveNotification.php

namespace App\Notifications;

use App\Models\Trimestre;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TrimestreActiveNotification extends Notification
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
            'type' => 'trimestre_actif',
            'title' => '▶️ Trimestre actif',
            'message' => "Le {$this->trimestre->nom} est maintenant actif",
            'trimestre' => $this->trimestre->nom,
            'statut' => 'en_cours',
            'icon' => 'layers',
            'color' => 'success',
            'url' => '/admin/trimestres/' . $this->trimestre->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("▶️ Trimestre actif : {$this->trimestre->nom}")
            ->greeting("Bonjour,")
            ->line("Le **{$this->trimestre->nom}** est maintenant actif.")
            ->line("Les enseignants peuvent commencer à saisir les notes.")
            ->action('Voir le trimestre', url('/admin/trimestres'));
    }
}