<?php

namespace App\Mail\Transport;

use Google\Client;
use Google\Service\Gmail;
use Google\Service\Gmail\Message as GmailMessage;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mailer\Exception\TransportException;

class GmailApiTransport extends AbstractTransport
{
    protected function doSend(SentMessage $message): void
    {
        $client = new Client();

        $client->setClientId(config('services.gmail.client_id'));
        $client->setClientSecret(config('services.gmail.client_secret'));
        $client->setScopes([Gmail::GMAIL_SEND]);
        $client->setAccessType('offline');

        $refreshToken = config('services.gmail.refresh_token');

        $token = $client->fetchAccessTokenWithRefreshToken($refreshToken);

        if (isset($token['error'])) {
            throw new TransportException(
                'Gmail authentication failed: ' . ($token['error_description'] ?? $token['error'])
            );
        }

        $gmail = new Gmail($client);

        $gmailMessage = new GmailMessage();

        $rawMessage = base64_encode($message->toString());

        $gmailMessage->setRaw(
            rtrim(strtr($rawMessage, '+/', '-_'), '=')
        );

        $gmail->users_messages->send('me', $gmailMessage);
    }

    public function __toString(): string
    {
        return 'gmail-api://gmail';
    }
}
