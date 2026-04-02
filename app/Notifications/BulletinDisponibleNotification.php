<?php
// app/Notifications/BulletinDisponibleNotification.php

namespace App\Notifications;

use App\Models\Bulletin;
use App\Models\Eleve;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BulletinDisponibleNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Bulletin $bulletin,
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
            'type' => 'bulletin_disponible',
            'title' => '📄 Bulletin disponible',
            'message' => "Le bulletin de {$this->eleve->personne->nom_complet} est disponible",
            'eleve' => $this->eleve->personne->nom_complet,
            'classe' => $this->eleve->classeActuelle?->nom ?? 'N/A',
            'periode' => $this->bulletin->periode->periode ?? 'N/A',
            'pourcentage' => $this->bulletin->pourcentage . '%',
            'rang' => $this->bulletin->place_classe ?? 'N/A',
            'icon' => 'file-text',
            'color' => 'info',
            'url' => '/admin/bulletins/' . $this->bulletin->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📄 Bulletin disponible - {$this->eleve->personne->nom_complet}")
            ->greeting("Bonjour,")
            ->line("Le bulletin de **{$this->eleve->personne->nom_complet}** est maintenant disponible.")
            ->line("📊 Période : **{$this->bulletin->periode->periode}**")
            ->line("📈 Pourcentage : **{$this->bulletin->pourcentage}%**")
            ->line("🏆 Rang : **{$this->bulletin->place_classe}**")
            ->action('Voir le bulletin', url('/admin/bulletins/' . $this->bulletin->id));
    }
}