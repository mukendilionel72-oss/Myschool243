<?php
// app/Notifications/EvaluationPlanifieeNotification.php

namespace App\Notifications;

use App\Models\Evaluation;
use App\Models\Classe;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class EvaluationPlanifieeNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Evaluation $evaluation,
        public Classe $classe
    ) {}

    public function via(Utilisateur $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(Utilisateur $notifiable): array
    {
        return [
            'type' => 'evaluation_planifiee',
            'title' => '📅 Évaluation programmée',
            'message' => "{$this->evaluation->titre} - {$this->evaluation->matiere->nom} le {$this->evaluation->date_evaluation->format('d/m/Y')}",
            'matiere' => $this->evaluation->matiere->nom,
            'evaluation' => $this->evaluation->titre,
            'classe' => $this->classe->nom,
            'date' => $this->evaluation->date_evaluation->format('d/m/Y'),
            'note_max' => $this->evaluation->note_max,
            'type_eval' => $this->evaluation->typeEvaluation->nom,
            'icon' => 'calendar',
            'color' => 'primary',
            'url' => '/admin/evaluations/' . $this->evaluation->id
        ];
    }

    public function toMail(Utilisateur $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📅 Évaluation programmée - {$this->evaluation->matiere->nom}")
            ->greeting("Bonjour,")
            ->line("Une nouvelle évaluation a été programmée :")
            ->line("📚 Matière : **{$this->evaluation->matiere->nom}**")
            ->line("📝 Évaluation : **{$this->evaluation->titre}**")
            ->line("🏫 Classe : **{$this->classe->nom}**")
            ->line("📅 Date : **{$this->evaluation->date_evaluation->format('d/m/Y')}**")
            ->line("🎯 Note maximale : **{$this->evaluation->note_max}**")
            ->line("")
            ->action('Voir l\'évaluation', url('/admin/evaluations/' . $this->evaluation->id));
    }
}