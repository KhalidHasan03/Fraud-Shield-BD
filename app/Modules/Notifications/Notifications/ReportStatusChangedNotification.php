<?php

declare(strict_types=1);

namespace App\Modules\Notifications\Notifications;

use App\Modules\Identity\Models\User;
use App\Modules\Notifications\Models\NotificationPreference;
use App\Modules\Notifications\Services\NotificationPreferenceService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $reference,
        public string $status,
        public string $message,
        public string $url,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        if ($notifiable instanceof User) {
            return app(NotificationPreferenceService::class)->channelsFor($notifiable, NotificationPreference::EVENT_REPORT_UPDATES);
        }

        return ['mail'];
    }

    /**
     * @return array<string, string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'reference' => $this->reference,
            'status' => $this->status,
            'message' => $this->message,
            'url' => $this->url,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('notifications::messages.report.subject', ['reference' => $this->reference]))
            ->greeting(__('notifications::messages.greeting'))
            ->line(__('notifications::messages.report.intro', ['reference' => $this->reference]))
            ->line($this->message)
            ->action(__('notifications::messages.report.action'), $this->url)
            ->line(__('notifications::messages.report.privacy'));
    }
}
