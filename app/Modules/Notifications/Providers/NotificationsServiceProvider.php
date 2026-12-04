<?php

declare(strict_types=1);

namespace App\Modules\Notifications\Providers;

use App\Modules\Core\Providers\ModuleServiceProvider;
use App\Modules\Notifications\Models\NotificationDelivery;
use Illuminate\Notifications\Events\NotificationFailed;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;

final class NotificationsServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Notifications';
    }

    public function boot(): void
    {
        parent::boot();

        Event::listen(NotificationSent::class, static function (NotificationSent $event): void {
            NotificationDelivery::query()->create([
                'notification_id' => $event->notification->id,
                'channel' => $event->channel,
                'status' => NotificationDelivery::STATUS_SENT,
                'attempts' => 1,
                'sent_at' => now(),
            ]);
        });

        Event::listen(NotificationFailed::class, static function (NotificationFailed $event): void {
            $exception = $event->data['exception'] ?? null;

            NotificationDelivery::query()->create([
                'notification_id' => $event->notification->id,
                'channel' => $event->channel,
                'status' => NotificationDelivery::STATUS_FAILED,
                'attempts' => 1,
                'last_error' => $exception instanceof \Throwable
                    ? Str::limit(class_basename($exception).' while sending notification.', 255, '')
                    : 'Delivery failed.',
            ]);
        });
    }
}
