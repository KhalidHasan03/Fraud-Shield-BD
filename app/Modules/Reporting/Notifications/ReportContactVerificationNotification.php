<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportContactVerificationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $url,
        public string $reference,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('report.mail.subject', ['reference' => $this->reference]))
            ->greeting(__('report.mail.greeting'))
            ->line(__('report.mail.intro', ['reference' => $this->reference]))
            ->action(__('report.mail.action'), $this->url)
            ->line(__('report.mail.expiry'))
            ->line(__('report.mail.ignore'));
    }
}
