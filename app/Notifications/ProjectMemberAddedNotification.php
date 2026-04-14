<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectMemberAddedNotification extends Notification
{
    use Queueable;

    public function __construct(public Project $project)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Você foi registrado em um projeto na plataforma CollabDesk!')
            ->line("Olá {$notifiable->name}, ")
            ->line("Você foi adicionado ao projeto **{$this->project->project_title}**.")
            ->line('Agora você pode acessar e colaborar no projeto.')
            ->action('Abrir projeto', url('/projects/' . $this->project->id))
            ->line('Obrigado!');
    }
}
