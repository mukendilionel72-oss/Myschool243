<?php
// app/Notifications/InscriptionSoumiseNotification.php

namespace App\Notifications;

use App\Models\Inscription;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class InscriptionSoumiseNotification extends Notification
{
    use Queueable;

    /**
     * @var Inscription
     */
    public Inscription $inscription;

    /**
     * Create a new notification instance.
     */
    public function __construct(Inscription $inscription)
    {
        $this->inscription = $inscription;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the array representation of the notification for database channel.
     */
    public function toDatabase(Utilisateur $notifiable): array
    {
        // Récupérer le nom de la classe de manière sécurisée (compatible PHP 7.4)
        $classeNom = 'Classe non spécifiée';
        if ($this->inscription->classeSollicitee && isset($this->inscription->classeSollicitee->nom)) {
            $classeNom = $this->inscription->classeSollicitee->nom;
        }
        
        // Date d'inscription
        $dateInscription = now()->format('d/m/Y');
        if ($this->inscription->created_at) {
            $dateInscription = $this->inscription->created_at->format('d/m/Y');
        }
        
        // Noms et téléphone avec valeurs par défaut
        $nomEleve = $this->inscription->nom_complet_eleve ?? 'Élève non spécifié';
        $nomParent = $this->inscription->nom_complet_parent ?? 'Parent non spécifié';
        $telephoneParent = $this->inscription->telephone_parent ?? 'Téléphone non renseigné';

        // Journalisation pour debug (optionnel)
        if (!$this->inscription->classeSollicitee) {
            Log::warning('Notification inscription - classeSollicitee manquante', [
                'inscription_id' => $this->inscription->id,
                'classe_id' => $this->inscription->classe_sollicitee_id
            ]);
        }

        return [
            'type' => 'inscription_soumise',
            'title' => '📝 Nouvelle inscription',
            'message' => "Inscription de {$nomEleve} en {$classeNom}",
            'eleve' => $nomEleve,
            'classe' => $classeNom,
            'parent' => $nomParent,
            'telephone' => $telephoneParent,
            'date' => $dateInscription,
            'icon' => 'user-plus',
            'color' => 'info',
            'url' => '/admin/inscriptions/' . $this->inscription->id,
            
            // Données supplémentaires pour faciliter le filtrage
            'inscription_id' => $this->inscription->id,
            'classe_id' => $this->inscription->classe_sollicitee_id,
            'est_traitee' => isset($this->inscription->est_traitee) ? $this->inscription->est_traitee : false,
            'est_acceptee' => isset($this->inscription->est_acceptee) ? $this->inscription->est_acceptee : false
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(Utilisateur $notifiable): MailMessage
    {
        // Récupérer le nom de la classe de manière sécurisée
        $classeNom = 'Classe non spécifiée';
        if ($this->inscription->classeSollicitee && isset($this->inscription->classeSollicitee->nom)) {
            $classeNom = $this->inscription->classeSollicitee->nom;
        }
        
        // Noms et téléphone avec valeurs par défaut
        $nomEleve = $this->inscription->nom_complet_eleve ?? 'Élève non spécifié';
        $nomParent = $this->inscription->nom_complet_parent ?? 'Parent non spécifié';
        $telephoneParent = $this->inscription->telephone_parent ?? 'Téléphone non renseigné';
        
        // Date formatée
        $dateInscription = now()->format('d/m/Y H:i');
        if ($this->inscription->created_at) {
            $dateInscription = $this->inscription->created_at->format('d/m/Y H:i');
        }
        
        return (new MailMessage)
            ->subject("📝 Nouvelle inscription - {$nomEleve}")
            ->greeting("Bonjour,")
            ->line("Une nouvelle inscription a été soumise :")
            ->line("👤 Élève : **{$nomEleve}**")
            ->line("🏫 Classe sollicitée : **{$classeNom}**")
            ->line("👨‍👩‍👧 Parent : **{$nomParent}**")
            ->line("📞 Téléphone : **{$telephoneParent}**")
            ->line("📅 Date d'inscription : **{$dateInscription}**")
            ->line("")
            ->line("Veuillez traiter cette inscription.")
            ->action('Traiter l\'inscription', url('/admin/inscriptions/' . $this->inscription->id))
            ->line("Merci d'utiliser notre application !");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(Utilisateur $notifiable): array
    {
        $classeNom = 'N/A';
        if ($this->inscription->classeSollicitee && isset($this->inscription->classeSollicitee->nom)) {
            $classeNom = $this->inscription->classeSollicitee->nom;
        }
        
        return [
            'inscription_id' => $this->inscription->id,
            'eleve_nom' => $this->inscription->nom_complet_eleve ?? 'N/A',
            'classe' => $classeNom
        ];
    }
}