<?php
// app/Notifications/JustificatifTraiteNotification.php

namespace App\Notifications;

use App\Models\Absence;
use App\Models\Eleve;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class JustificatifTraiteNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Absence $absence,
        public Eleve $eleve,
        public string $statut // 'valide' ou 'refuse'
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        $estValide = $this->statut === 'valide';
        
        return [
            'type' => 'justificatif_traite',
            'title' => $estValide ? '✅ Justificatif validé' : '❌ Justificatif refusé',
            'message' => "Votre justificatif d'absence du {$this->absence->date_absence->format('d/m/Y')} a été {$this->statut}",
            'eleve' => $this->eleve->personne->nom_complet,
            'date_absence' => $this->absence->date_absence->format('d/m/Y'),
            'statut' => $this->statut,
            'motif_refus' => $this->absence->motif_refus ?? null,
            'icon' => $estValide ? 'check-circle' : 'x-circle',
            'color' => $estValide ? 'success' : 'danger',
            'url' => '/absences/' . $this->absence->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        $estValide = $this->statut === 'valide';
        
        $mail = (new MailMessage)
            ->subject($estValide ? "✅ Justificatif validé" : "❌ Justificatif refusé")
            ->greeting("Bonjour,")
            ->line("Votre justificatif d'absence du **{$this->absence->date_absence->format('d/m/Y')}** pour **{$this->eleve->personne->nom_complet}** a été **{$this->statut}**.");
        
        if (!$estValide && $this->absence->motif_refus) {
            $mail->line("")
                 ->line("📝 Motif du refus :")
                 ->line("**{$this->absence->motif_refus}**");
        }
        
        return $mail;
    }
}