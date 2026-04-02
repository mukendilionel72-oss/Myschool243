<?php
// app/Notifications/AbsenceEnseignantNotification.php

namespace App\Notifications;

use App\Models\Enseignant;
use App\Models\EnseignantAbsence;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AbsenceEnseignantNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Enseignant $enseignant,
        public EnseignantAbsence $absence
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'absence_enseignant',
            'title' => '👨‍🏫 Absence enseignant',
            'message' => "{$this->enseignant->nom_complet} est absent le {$this->absence->date_absence->format('d/m/Y')}",
            'enseignant' => $this->enseignant->nom_complet,
            'matricule' => $this->enseignant->matricule,
            'date' => $this->absence->date_absence->format('d/m/Y'),
            'type_absence' => $this->absence->type_absence,
            'justifiee' => $this->absence->justifiee ? 'Oui' : 'Non',
            'icon' => 'user-minus',
            'color' => 'warning',
            'url' => '/admin/absences-enseignants/' . $this->absence->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("👨‍🏫 Absence enseignant - {$this->enseignant->nom_complet}")
            ->greeting("Bonjour,")
            ->line("Une absence a été signalée :")
            ->line("👤 Enseignant : **{$this->enseignant->nom_complet}**")
            ->line("📅 Date : **{$this->absence->date_absence->format('d/m/Y')}**")
            ->line("📌 Type : **{$this->absence->type_absence}**")
            ->line("✅ Justifiée : **{$this->absence->justifiee}**")
            ->line("")
            ->line("Veuillez prendre les dispositions nécessaires.")
            ->action('Voir l\'absence', url('/admin/absences-enseignants/' . $this->absence->id));
    }
}