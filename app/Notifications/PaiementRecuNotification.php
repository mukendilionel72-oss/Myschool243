<?php
// app/Notifications/PaiementRecuNotification.php

namespace App\Notifications;

use App\Models\Paiement;
use App\Models\Eleve;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PaiementRecuNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Paiement $paiement,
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
            'type' => 'paiement_recu',
            'title' => '💰 Paiement confirmé',
            'message' => "Paiement de " . number_format($this->paiement->montant_paye, 0, ',', ' ') . " {$this->paiement->devise->code} reçu",
            'eleve' => $this->eleve->personne->nom_complet,
            'montant' => $this->paiement->montant_paye,
            'devise' => $this->paiement->devise->code ?? 'CDF',
            'motif' => $this->paiement->motif ?? 'Frais scolaire',
            'date' => $this->paiement->date_paiement->format('d/m/Y'),
            'mode' => $this->paiement->mode_paiement,
            'icon' => 'dollar-sign',
            'color' => 'success',
            'url' => '/admin/paiements/' . $this->paiement->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("💰 Paiement confirmé - {$this->eleve->personne->nom_complet}")
            ->greeting("Bonjour,")
            ->line("Nous confirmons la réception de votre paiement.")
            ->line("💰 Montant : **" . number_format($this->paiement->montant_paye, 0, ',', ' ') . " {$this->paiement->devise->code}**")
            ->line("📝 Motif : **{$this->paiement->motif}**")
            ->line("📅 Date : **{$this->paiement->date_paiement->format('d/m/Y')}**")
            ->line("💳 Mode : **{$this->paiement->mode_paiement}**")
            ->action('Voir le reçu', url('/admin/paiements/' . $this->paiement->id));
    }
}