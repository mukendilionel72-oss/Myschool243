<?php
// app/Notifications/ReponseMessageNotification.php

namespace App\Notifications;

use App\Models\MessageDirection;
use App\Models\EchangeDirection;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ReponseMessageNotification extends Notification
{
    use Queueable;

    public function __construct(
        public MessageDirection $message,      // ✅ 2 arguments
        public EchangeDirection $reponse       // ✅ 
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'reponse_message',
            'title' => '💬 Réponse à votre message',
            'message' => "La direction a répondu à votre message: {$this->message->objet}",
            'objet' => $this->message->objet,
            'reponse' => substr($this->reponse->contenu, 0, 100) . '...',
            'icon' => 'message-circle',
            'color' => 'success',
            'url' => '/messages/' . $this->message->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("💬 Réponse à votre message - {$this->message->objet}")
            ->greeting("Bonjour,")
            ->line("La direction a répondu à votre message :")
            ->line("📝 Objet : **{$this->message->objet}**")
            ->line("")
            ->line("Réponse :")
            ->line($this->reponse->contenu)
            ->action('Voir la conversation', url('/messages/' . $this->message->id));
    }
}