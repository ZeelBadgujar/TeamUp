<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JoinRequestRejected extends Notification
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
            ->subject('Join Request Update - TeamUp')
            ->greeting('Hello!')
            ->line('Unfortunately, your request to join "' . $this->projectTitle . '" was rejected by ' . $this->ownerName . '.')
            ->action('Browse Other Projects', route('projects.index'))
            ->line('Thank you for using TeamUp!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Join Request Rejected',
            'message' => 'Your request to join "' . $this->projectTitle . '" was rejected by ' . $this->ownerName . '.',
            'url' => route('projects.index'),
        ];
    }
}