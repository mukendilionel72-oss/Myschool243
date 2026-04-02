<?php
// app/Notifications/JustificatifSoumisNotification.php

namespace App\Notifications;

use App\Models\Absence;
use App\Models\Eleve;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class JustificatifSoumisNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Absence $absence,
        public Eleve $eleve
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        $channels = ['database', 'mail'];
        return $channels;
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'justificatif_soumis',
            'title' => '📎 Justificatif soumis',
            'message' => "Un justificatif d'absence a été soumis pour {$this->eleve->personne->nom_complet}",
            'eleve' => $this->eleve->personne->nom_complet,
            'date_absence' => $this->absence->date_absence->format('d/m/Y'),
            'document' => $this->absence->document_justificatif ? 'Fichier joint' : 'Sans document',
            'icon' => 'file',
            'color' => 'info',
            'url' => '/admin/absences-eleves/' . $this->absence->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📎 Justificatif d'absence - {$this->eleve->personne->nom_complet}")
            ->greeting("Bonjour,")
            ->line("Un justificatif d'absence a été soumis pour **{$this->eleve->personne->nom_complet}**.")
            ->line("📅 Date de l'absence : **{$this->absence->date_absence->format('d/m/Y')}**")
            ->line("📝 Motif : **{$this->absence->motif}**")
            ->line("")
            ->line("Veuillez traiter cette justification.")
            ->action('Traiter la justification', url('/admin/absences-eleves/' . $this->absence->id));
    }
}