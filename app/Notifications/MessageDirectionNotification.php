<?php
// app/Notifications/MessageDirectionNotification.php

namespace App\Notifications;

use App\Models\MessageDirection;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class MessageDirectionNotification extends Notification
{
    use Queueable;

    public function __construct(
        public MessageDirection $message  // ✅ 1 argument
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'message_direction',
            'title' => '📨 Nouveau message',
            'message' => "Message de: {$this->message->objet}",
            'objet' => $this->message->objet,
            'expediteur_type' => $this->message->expediteur_type,
            'priorite' => $this->message->priorite,
            'icon' => 'message-square',
            'color' => $this->message->priorite == 'urgente' ? 'danger' : 
                      ($this->message->priorite == 'haute' ? 'warning' : 'primary'),
            'url' => '/admin/messages/' . $this->message->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📨 Nouveau message - {$this->message->objet}")
            ->greeting("Bonjour,")
            ->line("Vous avez reçu un nouveau message.")
            ->line("📝 Objet : **{$this->message->objet}**")
            ->line("📌 Priorité : **{$this->message->priorite}**")
            ->action('Voir le message', url('/admin/messages/' . $this->message->id));
    }
}