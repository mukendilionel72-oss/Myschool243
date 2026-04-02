<?php
// app/Notifications/RetardEleveNotification.php

namespace App\Notifications;

use App\Models\Eleve;
use App\Models\Absence;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RetardEleveNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Eleve $eleve,
        public Absence $retard
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'retard_eleve',
            'title' => '⏰ Retard signalé',
            'message' => "{$this->eleve->personne->nom_complet} est en retard",
            'eleve' => $this->eleve->personne->nom_complet,
            'classe' => $this->eleve->classeActuelle?->nom ?? 'N/A',
            'date' => $this->retard->date_absence->format('d/m/Y'),
            'periode' => $this->retard->periode_journee,
            'heure' => now()->format('H:i'),
            'icon' => 'clock',
            'color' => 'warning',
            'url' => '/admin/absences-eleves/' . $this->retard->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        $periode = $this->retard->periode_journee == 'matin' ? 'ce matin' : 'cet après-midi';
        
        return (new MailMessage)
            ->subject("⏰ Retard - {$this->eleve->personne->nom_complet}")
            ->greeting("Bonjour,")
            ->line("Nous vous informons que **{$this->eleve->personne->nom_complet}** est arrivé(e) en retard **{$periode}**.")
            ->line("📅 Date : **{$this->retard->date_absence->format('d/m/Y')}**")
            ->line("🏫 Classe : **{$this->eleve->classeActuelle?->nom}**")
            ->line("")
            ->line("Nous vous remercions de veiller à la ponctualité de votre enfant.");
    }
}