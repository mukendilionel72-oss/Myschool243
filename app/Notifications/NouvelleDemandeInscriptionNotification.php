<?php
// app/Notifications/NouvelleDemandeInscriptionNotification.php

namespace App\Notifications;

use App\Models\InscriptionEtablissementAttente;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NouvelleDemandeInscriptionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * La demande d'inscription
     *
     * @var \App\Models\InscriptionEtablissementAttente
     */
    public $demande;

    /**
     * Create a new notification instance.
     */
    public function __construct(InscriptionEtablissementAttente $demande)
    {
        $this->demande = $demande;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $planNom = $this->demande->plan?->nom_plan ?? 'Non spécifié';
        $url = route('dashboard.super-admin.etablissements.demandes.show', $this->demande->id);

        return (new MailMessage)
            ->subject('📋 Nouvelle demande d\'inscription d\'établissement')
            ->greeting('Bonjour ' . ($notifiable->nom ?? 'Super Admin') . ',')
            ->line('Une nouvelle demande d\'inscription a été soumise sur la plateforme.')
            ->line('**Détails de la demande :**')
            ->line("👤 **Soumetteur :** {$this->demande->nom_soumetteur}")
            ->line("📧 **Email :** {$this->demande->email_soumetteur}")
            ->line("📞 **Téléphone :** {$this->demande->telephone_soumetteur}")
            ->line("📊 **Plan choisi :** {$planNom}")
            ->line("📄 **Documents :** " . $this->getDocumentsCount() . " fichier(s) joint(s)")
            ->line("📅 **Date :** " . $this->demande->created_at->format('d/m/Y à H:i'))
            ->action('Voir la demande', $url)
            ->line('Merci de traiter cette demande dans les plus brefs délais.')
            ->line('Cordialement,')
            ->line(config('app.name'));
    }

    /**
     * Get the array representation of the notification for database.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $planNom = $this->demande->plan?->nom_plan ?? 'Non spécifié';
        $documentsCount = $this->getDocumentsCount();
        
        // Déterminer la couleur et l'icône en fonction du plan
        $color = 'info';
        $icon = 'fa-file-text';
        
        if ($this->demande->plan?->est_populaire) {
            $color = 'warning';
        }

        return [
            'type' => 'nouvelle_demande_inscription',
            'demande_id' => $this->demande->id,
            'title' => '📋 Nouvelle demande d\'inscription',
            'message' => "Demande de : {$this->demande->nom_soumetteur}",
            'subtitle' => "Plan: {$planNom} • {$documentsCount} document(s)",
            'soumetteur' => $this->demande->nom_soumetteur,
            'email' => $this->demande->email_soumetteur,
            'telephone' => $this->demande->telephone_soumetteur,
            'plan_nom' => $planNom,
            'plan_id' => $this->demande->plan_id,
            'documents_count' => $documentsCount,
            'statut' => $this->demande->statut,
            'icon' => $icon,
            'color' => $color,
            'url' => route('dashboard.super-admin.etablissements.demandes.show', $this->demande->id),
            'created_at' => now()->toDateTimeString(),
        ];
    }

    /**
     * Get the notification's database type.
     */
    public function databaseType(object $notifiable): string
    {
        return 'nouvelle_demande_inscription';
    }

    /**
     * Compter le nombre de documents
     */
    private function getDocumentsCount(): int
    {
        if (!$this->demande->documents) {
            return 0;
        }

        $documents = is_string($this->demande->documents) 
            ? json_decode($this->demande->documents, true) 
            : $this->demande->documents;

        return $documents['etablissements'] ?? count($documents) ?? 0;
    }
}