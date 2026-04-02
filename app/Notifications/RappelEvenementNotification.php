<?php
// app/Notifications/RappelEvenementNotification.php

namespace App\Notifications;

use App\Models\Evenement;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RappelEvenementNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Evenement $evenement,
        public int $joursRestant
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'rappel_evenement',
            'title' => '⏰ Rappel : ' . $this->evenement->titre,
            'message' => "Événement dans {$this->joursRestant} jour(s)",
            'evenement' => $this->evenement->titre,
            'date_debut' => $this->evenement->date_debut->format('d/m/Y H:i'),
            'lieu' => $this->evenement->lieu,
            'jours_restant' => $this->joursRestant,
            'obligatoire' => $this->evenement->est_obligatoire ? 'Oui' : 'Non',
            'icon' => 'bell',
            'color' => 'warning',
            'url' => '/admin/evenements/' . $this->evenement->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("⏰ RAPPEL - {$this->evenement->titre}")
            ->greeting("Bonjour,")
            ->line("Ceci est un rappel pour l'événement suivant :")
            ->line("📌 **{$this->evenement->titre}**")
            ->line("")
            ->line("📅 Date : **{$this->evenement->date_debut->format('d/m/Y H:i')}**")
            ->line("📍 Lieu : **{$this->evenement->lieu}**")
            ->line("⏰ Dans : **{$this->joursRestant} jour(s)**")
            ->line("")
            ->line("Merci de vous organiser en conséquence.")
            ->action('Voir l\'événement', url('/admin/evenements/' . $this->evenement->id));
    }
}