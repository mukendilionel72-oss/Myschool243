<?php
// app/Notifications/AnnonceClasseNotification.php

namespace App\Notifications;

use App\Models\Communication;
use App\Models\Classe;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AnnonceClasseNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Communication $annonce,
        public Classe $classe
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'annonce_classe',
            'title' => '📢 Annonce pour votre classe',
            'message' => $this->annonce->titre,
            'classe' => $this->classe->nom,
            'contenu' => substr($this->annonce->contenu, 0, 150) . '...',
            'type_annonce' => $this->annonce->type,
            'date' => $this->annonce->date_envoi->format('d/m/Y'),
            'icon' => 'message-square',
            'color' => 'info',
            'url' => '/annonces/classe/' . $this->annonce->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📢 Annonce pour la classe {$this->classe->nom} - {$this->annonce->titre}")
            ->greeting("Bonjour,")
            ->line("Une nouvelle annonce concernant votre classe a été publiée :")
            ->line("🏫 Classe : **{$this->classe->nom}**")
            ->line("📌 **{$this->annonce->titre}**")
            ->line("")
            ->line($this->annonce->contenu)
            ->line("")
            ->action('Voir l\'annonce', url('/annonces/classe/' . $this->annonce->id));
    }
}