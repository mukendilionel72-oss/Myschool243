<?php
// app/Notifications/InscriptionValideeNotification.php

namespace App\Notifications;

use App\Models\Inscription;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class InscriptionValideeNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Inscription $inscription
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        $channels = ['database', 'mail'];
        return $channels;
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'inscription_validee',
            'title' => '✅ Inscription validée',
            'message' => "L'inscription de {$this->inscription->nom_complet_eleve} a été validée",
            'eleve' => $this->inscription->nom_complet_eleve,
            'classe' => $this->inscription->classeSollicitee->nom ?? 'N/A',
            'matricule' => $this->inscription->eleve->matricule ?? 'À générer',
            'icon' => 'user-check',
            'color' => 'success',
            'url' => '/admin/inscriptions/' . $this->inscription->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("✅ Inscription validée - {$this->inscription->nom_complet_eleve}")
            ->greeting("Bonjour {$this->inscription->nom_complet_parent},")
            ->line("Nous avons le plaisir de vous informer que l'inscription de **{$this->inscription->nom_complet_eleve}** a été validée.")
            ->line("🏫 Classe : **{$this->inscription->classeSollicitee->nom}**")
            ->line("📅 Année scolaire : **{$this->inscription->anneeScolaire->annee}**")
            ->line("")
            ->line("Vous pouvez maintenant procéder au paiement des frais de scolarité.")
            ->action('Voir les frais', url('/admin/frais-scolaires'));
    }
}