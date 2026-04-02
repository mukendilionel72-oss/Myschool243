<?php
// app/Notifications/ResultatTrimestreNotification.php

namespace App\Notifications;

use App\Models\Eleve;
use App\Models\PourcentagesGeneral;
use App\Models\Trimestre;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResultatTrimestreNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Eleve $eleve,
        public Trimestre $trimestre,
        public PourcentagesGeneral $resultat
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'resultat_trimestre',
            'title' => '📊 Résultat trimestriel',
            'message' => "Résultat du {$this->trimestre->nom} pour {$this->eleve->personne->nom_complet}: {$this->resultat->pourcentage_general}%",
            'eleve' => $this->eleve->personne->nom_complet,
            'trimestre' => $this->trimestre->nom,
            'pourcentage' => $this->resultat->pourcentage_general . '%',
            'rang' => $this->resultat->rang_classe,
            'decision' => $this->resultat->decision,
            'mention' => $this->resultat->mention,
            'icon' => 'bar-chart-2',
            'color' => 'success',
            'url' => '/admin/resultats/' . $this->resultat->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📊 Résultat trimestriel - {$this->eleve->personne->nom_complet}")
            ->greeting("Bonjour,")
            ->line("Les résultats du **{$this->trimestre->nom}** pour **{$this->eleve->personne->nom_complet}** sont disponibles :")
            ->line("📈 Pourcentage : **{$this->resultat->pourcentage_general}%**")
            ->line("🏆 Rang : **{$this->resultat->rang_classe}**")
            ->line("📌 Décision : **{$this->resultat->decision}**")
            ->line("🎖️ Mention : **{$this->resultat->mention}**")
            ->line("")
            ->action('Voir le bulletin', url('/admin/bulletins/trimestre/' . $this->trimestre->id . '/eleve/' . $this->eleve->id));
    }
}