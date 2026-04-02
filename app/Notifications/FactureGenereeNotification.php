<?php
// app/Notifications/FactureGenereeNotification.php

namespace App\Notifications;

use App\Models\Paiement;
use App\Models\Eleve;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class FactureGenereeNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Paiement $paiement,
        public Eleve $eleve,
        public string $numeroFacture
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'facture_generee',
            'title' => '🧾 Facture générée',
            'message' => "Facture n°{$this->numeroFacture} générée pour {$this->eleve->personne->nom_complet}",
            'eleve' => $this->eleve->personne->nom_complet,
            'numero_facture' => $this->numeroFacture,
            'montant' => $this->paiement->montant_paye,
            'devise' => $this->paiement->devise->code ?? 'CDF',
            'date' => $this->paiement->date_paiement->format('d/m/Y'),
            'motif' => $this->paiement->motif,
            'icon' => 'file',
            'color' => 'primary',
            'url' => '/admin/paiements/facture/' . $this->paiement->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("🧾 Facture n°{$this->numeroFacture} disponible")
            ->greeting("Bonjour,")
            ->line("Votre facture est maintenant disponible.")
            ->line("🧾 Numéro : **{$this->numeroFacture}**")
            ->line("💰 Montant : **" . number_format($this->paiement->montant_paye, 0, ',', ' ') . " {$this->paiement->devise->code}**")
            ->line("📝 Motif : **{$this->paiement->motif}**")
            ->line("📅 Date : **{$this->paiement->date_paiement->format('d/m/Y')}**")
            ->line("")
            ->line("Vous pouvez télécharger votre facture en cliquant sur le lien ci-dessous.")
            ->action('Télécharger la facture', url('/admin/paiements/facture/' . $this->paiement->id . '/download'));
    }
}