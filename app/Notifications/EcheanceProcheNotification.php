<?php
// app/Notifications/EcheanceProcheNotification.php

namespace App\Notifications;

use App\Models\Eleve;
use App\Models\FrScolaire;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EcheanceProcheNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Eleve $eleve,
        public FrScolaire $frais,
        public int $joursRestant
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'echeance_proche',
            'title' => '📅 Échéance proche',
            'message' => "Paiement des frais '{$this->frais->designation}' dans {$this->joursRestant} jours",
            'eleve' => $this->eleve->personne->nom_complet,
            'frais' => $this->frais->designation,
            'montant' => $this->frais->montant,
            'devise' => $this->frais->devise->code ?? 'CDF',
            'date_limite' => $this->frais->date_limite->format('d/m/Y'),
            'jours_restant' => $this->joursRestant,
            'icon' => 'clock',
            'color' => 'warning',
            'url' => '/admin/paiements'
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📅 Échéance proche - {$this->frais->designation}")
            ->greeting("Bonjour,")
            ->line("Nous vous rappelons que l'échéance de paiement suivante approche :")
            ->line("📝 Frais : **{$this->frais->designation}**")
            ->line("💰 Montant : **" . number_format($this->frais->montant, 0, ',', ' ') . " {$this->frais->devise->code}**")
            ->line("📅 Date limite : **{$this->frais->date_limite->format('d/m/Y')}**")
            ->line("⏰ Jours restant : **{$this->joursRestant}**")
            ->line("")
            ->line("Merci de prévoir le règlement dans les délais.")
            ->action('Effectuer le paiement', url('/admin/paiements'));
    }
}