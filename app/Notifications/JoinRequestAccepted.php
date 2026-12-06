<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JoinRequestAccepted extends Notification
{
    use Queueable;

    public function __construct(
        public string $projectTitle,
        public string $ownerName
    ) {
        //
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Join Request Was Accepted!')
            ->greeting('Congratulations!')
            ->line('Your request to join "' . $this->projectTitle . '" has been accepted by ' . $this->ownerName . '.')
            ->action('View Project', route('projects.index'))
            ->line('Welcome to the team!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Join Request Accepted',
            'message' => 'Your request to join "' . $this->projectTitle . '" was accepted by ' . $this->ownerName . '.',
            'url' => route('projects.index'),
        ];
    }
}