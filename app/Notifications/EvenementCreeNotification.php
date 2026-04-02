<?php
// app/Notifications/EvenementCreeNotification.php

namespace App\Notifications;

use App\Models\Evenement;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class EvenementCreeNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Evenement $evenement
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'evenement_cree',
            'title' => '🎉 Nouvel événement',
            'message' => $this->evenement->titre,
            'description' => substr($this->evenement->description, 0, 150) . '...',
            'date_debut' => $this->evenement->date_debut->format('d/m/Y H:i'),
            'date_fin' => $this->evenement->date_fin->format('d/m/Y H:i'),
            'lieu' => $this->evenement->lieu,
            'type_evenement' => $this->evenement->type_evenement,
            'obligatoire' => $this->evenement->est_obligatoire ? 'Oui' : 'Non',
            'concerne' => $this->evenement->concerne_qui,
            'icon' => 'calendar',
            'color' => 'success',
            'url' => '/admin/evenements/' . $this->evenement->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("🎉 Nouvel événement - {$this->evenement->titre}")
            ->greeting("Bonjour,")
            ->line("Un nouvel événement a été programmé :")
            ->line("📌 **{$this->evenement->titre}**")
            ->line("")
            ->line($this->evenement->description)
            ->line("")
            ->line("📅 Du : **{$this->evenement->date_debut->format('d/m/Y H:i')}**")
            ->line("📅 Au : **{$this->evenement->date_fin->format('d/m/Y H:i')}**")
            ->line("📍 Lieu : **{$this->evenement->lieu}**")
            ->line("👥 Concerne : **{$this->evenement->concerne_qui}**")
            ->line("✅ Obligatoire : **{$this->evenement->est_obligatoire}**")
            ->line("")
            ->action('Voir l\'événement', url('/admin/evenements/' . $this->evenement->id));
    }
}