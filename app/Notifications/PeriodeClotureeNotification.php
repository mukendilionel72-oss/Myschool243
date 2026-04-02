<?php
// app/Notifications/PeriodeClotureeNotification.php

namespace App\Notifications;

use App\Models\PeriodesScolaire;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PeriodeClotureeNotification extends Notification
{
    use Queueable;

    /**
     * Constructeur avec la période concernée
     */
    public function __construct(
        public PeriodesScolaire $periode
    ) {}

    /**
     * Définit les canaux de notification
     */
    public function via(Utilisateur $notifiable): array
    {
        $channels = ['database'];
        
        if ($notifiable->email) {
            $channels[] = 'mail';
        }
        
        return $channels;
    }

    /**
     * Notification pour la base de données
     */
    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'periode_cloturee',
            'title' => '🔒 Période clôturée',
            'message' => "La période {$this->periode->periode} est maintenant clôturée",
            'periode' => $this->periode->periode,
            'date_debut' => $this->periode->date_debut->format('d/m/Y'),
            'date_fin' => $this->periode->date_fin->format('d/m/Y'),
            'trimestre' => $this->periode->trimestre->nom ?? 'N/A',
            'icon' => 'calendar',
            'color' => 'warning',
            'url' => '/admin/periodes/' . $this->periode->id,
            'action_text' => 'Voir la période'
        ];
    }

    /**
     * Notification par email
     */
    public function toMail(Utilisateur $notifiable): MailMessage
    {
        $nom = $notifiable->display_name ?? $notifiable->username;
        
        return (new MailMessage)
            ->subject("🔒 [ÉCOLE] Période clôturée : {$this->periode->periode}")
            ->greeting("Bonjour {$nom},")
            ->line("La période **{$this->periode->periode}** a été automatiquement clôturée.")
            ->line("📆 Du : **{$this->periode->date_debut->format('d/m/Y')}**")
            ->line("📆 Au : **{$this->periode->date_fin->format('d/m/Y')}**")
            ->line("📊 Trimestre : **{$this->periode->trimestre->nom}**")
            ->line("📌 Nouveau statut : **Clôturée**")
            ->action('Voir les résultats', url('/admin/periodes'))
            ->line('Les bulletins peuvent maintenant être générés pour cette période.');
    }
}