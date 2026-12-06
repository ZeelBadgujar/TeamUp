<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JoinRequestReceived extends Notification
{
    use Queueable;

    public function __construct(
        public string $projectTitle,
        public string $studentName,
        public int $requestId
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
            ->subject('New Join Request on TeamUp')
            ->greeting('Hello!')
            ->line($this->studentName . ' has requested to join your project "' . $this->projectTitle . '".')
            ->action('View Join Request', route('requests.received'))
            ->line('Thank you for using TeamUp!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New Join Request',
            'message' => $this->studentName . ' has requested to join your project "' . $this->projectTitle . '".',
            'request_id' => $this->requestId,
            'url' => route('requests.received'),
        ];
    }
}