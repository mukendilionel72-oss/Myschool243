<?php
// app/Notifications/NoteSaisieNotification.php

namespace App\Notifications;

use App\Models\Note;
use App\Models\Evaluation;
use App\Models\Eleve;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NoteSaisieNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Note $note,
        public Evaluation $evaluation,
        public Eleve $eleve
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'note_saisie',
            'title' => '📝 Note saisie',
            'message' => "Note de {$this->eleve->personne->nom_complet}: {$this->note->cote_obtenue}/{$this->evaluation->note_max}",
            'eleve' => $this->eleve->personne->nom_complet,
            'matiere' => $this->evaluation->matiere->nom,
            'evaluation' => $this->evaluation->titre,
            'note' => $this->note->cote_obtenue,
            'note_max' => $this->evaluation->note_max,
            'classe' => $this->evaluation->classe->nom,
            'date' => $this->evaluation->date_evaluation->format('d/m/Y'),
            'icon' => 'edit-3',
            'color' => 'info',
            'url' => '/admin/notes/' . $this->note->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📝 Note saisie - {$this->eleve->personne->nom_complet}")
            ->greeting("Bonjour,")
            ->line("Une nouvelle note a été saisie pour **{$this->eleve->personne->nom_complet}** :")
            ->line("📚 Matière : **{$this->evaluation->matiere->nom}**")
            ->line("📝 Évaluation : **{$this->evaluation->titre}**")
            ->line("🎯 Note obtenue : **{$this->note->cote_obtenue}/{$this->evaluation->note_max}**")
            ->line("📅 Date : **{$this->evaluation->date_evaluation->format('d/m/Y')}**")
            ->line("")
            ->action('Voir le détail', url('/admin/notes/' . $this->note->id));
    }
}