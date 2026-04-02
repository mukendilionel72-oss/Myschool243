<?php
// app/Notifications/InscriptionRefuseeNotification.php

namespace App\Notifications;

use App\Models\Inscription;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class InscriptionRefuseeNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Inscription $inscription,
        public string $motif
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'inscription_refusee',
            'title' => '❌ Inscription refusée',
            'message' => "L'inscription de {$this->inscription->nom_complet_eleve} a été refusée",
            'eleve' => $this->inscription->nom_complet_eleve,
            'motif' => $this->motif,
            'date' => now()->format('d/m/Y'),
            'icon' => 'x-circle',
            'color' => 'danger',
            'url' => '/inscriptions/' . $this->inscription->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("❌ Inscription refusée - {$this->inscription->nom_complet_eleve}")
            ->greeting("Bonjour {$this->inscription->nom_complet_parent},")
            ->line("Nous vous informons que l'inscription de **{$this->inscription->nom_complet_eleve}** a été refusée.")
            ->line("")
            ->line("📝 Motif du refus :")
            ->line("**{$this->motif}**")
            ->line("")
            ->line("Pour plus d'informations, veuillez contacter l'établissement.");
    }
}