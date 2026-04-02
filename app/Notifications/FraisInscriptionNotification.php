<?php
// app/Notifications/FraisInscriptionNotification.php

namespace App\Notifications;

use App\Models\FrScolaire;
use App\Models\Inscription;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FraisInscriptionNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Inscription $inscription,
        public FrScolaire $frais
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'frais_inscription',
            'title' => '💰 Frais d\'inscription',
            'message' => "Frais d'inscription de " . number_format($this->frais->montant, 0, ',', ' ') . " {$this->frais->devise->code} pour {$this->inscription->nom_complet_eleve}",
            'eleve' => $this->inscription->nom_complet_eleve,
            'frais' => $this->frais->designation,
            'montant' => $this->frais->montant,
            'devise' => $this->frais->devise->code ?? 'CDF',
            'date_limite' => $this->frais->date_limite?->format('d/m/Y') ?? 'Non définie',
            'icon' => 'credit-card',
            'color' => 'info',
            'url' => '/admin/inscriptions/' . $this->inscription->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("💰 Frais d'inscription - {$this->inscription->nom_complet_eleve}")
            ->greeting("Bonjour {$this->inscription->nom_complet_parent},")
            ->line("Pour finaliser l'inscription de **{$this->inscription->nom_complet_eleve}**, veuillez procéder au paiement des frais suivants :")
            ->line("📝 Frais : **{$this->frais->designation}**")
            ->line("💰 Montant : **" . number_format($this->frais->montant, 0, ',', ' ') . " {$this->frais->devise->code}**")
            ->line("📅 Date limite : **{$this->frais->date_limite?->format('d/m/Y')}**")
            ->line("")
            ->line("Une fois le paiement effectué, l'inscription sera définitivement validée.")
            ->action('Effectuer le paiement', url('/admin/paiements/inscription/' . $this->inscription->id));
    }
}