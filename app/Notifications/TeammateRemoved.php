<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TeammateRemoved extends Notification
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
            ->subject('You Were Removed from a Team - TeamUp')
            ->greeting('Hello!')
            ->line($this->ownerName . ' has removed you from the project "' . $this->projectTitle . '".')
            ->action('Browse Other Projects', route('projects.index'))
            ->line('You can explore other projects on TeamUp.')
            ->line('Thank you for using TeamUp!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Removed from Project',
            'message' => $this->ownerName . ' has removed you from the project "' . $this->projectTitle . '".',
            'url' => route('projects.index'),
        ];
    }
}
