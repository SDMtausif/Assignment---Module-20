<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResearchOtpNotification extends Notification
{
    use Queueable;

    public function __construct(private string $code, private string $purpose = 'login') {}

    public function via(object $notifiable): array { return ['mail']; }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your research workflow verification code')
            ->line("Your {$this->purpose} verification code is: {$this->code}")
            ->line('This code expires in five minutes.')
            ->line('If you did not request this code, you can ignore this email.');
    }
}
