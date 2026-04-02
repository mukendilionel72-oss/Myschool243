<?php
// app/Notifications/AnnonceGeneraleNotification.php

namespace App\Notifications;

use App\Models\Communication;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AnnonceGeneraleNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Communication $annonce
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'annonce_generale',
            'title' => '📢 Annonce importante',
            'message' => $this->annonce->titre,
            'contenu' => substr($this->annonce->contenu, 0, 150) . '...',
            'type_annonce' => $this->annonce->type,
            'date' => $this->annonce->date_envoi->format('d/m/Y'),
            'icon' => 'megaphone',
            'color' => 'danger',
            'url' => '/annonces/' . $this->annonce->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📢 ANNONCE IMPORTANTE - {$this->annonce->titre}")
            ->greeting("Bonjour,")
            ->line("Une nouvelle annonce a été publiée :")
            ->line("📌 **{$this->annonce->titre}**")
            ->line("")
            ->line($this->annonce->contenu)
            ->line("")
            ->line("📅 Date : {$this->annonce->date_envoi->format('d/m/Y')}")
            ->action('Voir l\'annonce', url('/annonces/' . $this->annonce->id));
    }
}