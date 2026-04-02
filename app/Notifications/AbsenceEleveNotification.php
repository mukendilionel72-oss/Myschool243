<?php
// app/Notifications/AbsenceEleveNotification.php

namespace App\Notifications;

use App\Models\Absence;
use App\Models\Eleve;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AbsenceEleveNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Eleve $eleve,
        public Absence $absence
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        $channels = ['database', 'mail'];
        
        // Pour les absences, on peut aussi envoyer un SMS
        // if ($notifiable->telephone) {
        //     $channels[] = 'nexmo';
        // }
        
        return $channels;
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        $periode = $this->absence->periode_journee == 'matin' ? 'matin' : 
                  ($this->absence->periode_journee == 'apres-midi' ? 'après-midi' : 'journée');
        
        return [
            'type' => 'absence_eleve',
            'title' => '⚠️ Absence signalée',
            'message' => "{$this->eleve->personne->nom_complet} est absent(e) ce {$periode}",
            'eleve' => $this->eleve->personne->nom_complet,
            'classe' => $this->eleve->classeActuelle?->nom ?? 'Non affecté',
            'date' => $this->absence->date_absence->format('d/m/Y'),
            'periode' => $periode,
            'justifiee' => $this->absence->justifiee ? 'Oui' : 'Non',
            'icon' => 'user-x',
            'color' => 'danger',
            'url' => '/admin/absences-eleves/' . $this->absence->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        $periode = $this->absence->periode_journee == 'matin' ? 'ce matin' : 
                  ($this->absence->periode_journee == 'apres-midi' ? 'cet après-midi' : 'aujourd\'hui');
        
        return (new MailMessage)
            ->subject("⚠️ Absence de votre enfant - {$this->eleve->personne->nom_complet}")
            ->greeting("Bonjour,")
            ->line("Nous vous informons que **{$this->eleve->personne->nom_complet}** est absent(e) **{$periode}**.")
            ->line("📅 Date : **{$this->absence->date_absence->format('d/m/Y')}**")
            ->line("🏫 Classe : **{$this->eleve->classeActuelle?->nom}**")
            ->line("")
            ->line("Si cette absence est justifiée, veuillez fournir un justificatif.")
            ->action('Justifier l\'absence', url('/parent/justifier/' . $this->absence->id));
    }
}