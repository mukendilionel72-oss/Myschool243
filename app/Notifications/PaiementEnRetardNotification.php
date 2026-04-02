<?php
// app/Notifications/PaiementEnRetardNotification.php

namespace App\Notifications;

use App\Models\Eleve;
use App\Models\FrScolaire;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaiementEnRetardNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Eleve $eleve,
        public FrScolaire $frais,
        public float $montantRestant
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'paiement_retard',
            'title' => '⚠️ Paiement en retard',
            'message' => "Paiement de " . number_format($this->montantRestant, 0, ',', ' ') . " {$this->frais->devise->code} en retard pour {$this->eleve->personne->nom_complet}",
            'eleve' => $this->eleve->personne->nom_complet,
            'frais' => $this->frais->designation,
            'montant' => $this->montantRestant,
            'devise' => $this->frais->devise->code ?? 'CDF',
            'date_limite' => $this->frais->date_limite?->format('d/m/Y') ?? 'Non définie',
            'icon' => 'alert-triangle',
            'color' => 'danger',
            'url' => '/admin/paiements?eleve=' . $this->eleve->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("⚠️ Paiement en retard - {$this->eleve->personne->nom_complet}")
            ->greeting("Bonjour,")
            ->line("Nous vous informons que le paiement des frais suivants est en retard :")
            ->line("📝 Frais : **{$this->frais->designation}**")
            ->line("💰 Montant restant : **" . number_format($this->montantRestant, 0, ',', ' ') . " {$this->frais->devise->code}**")
            ->line("📅 Date limite : **{$this->frais->date_limite?->format('d/m/Y')}**")
            ->line("")
            ->line("Nous vous remercions de régulariser votre situation dans les plus brefs délais.")
            ->action('Effectuer le paiement', url('/admin/paiements'));
    }
}