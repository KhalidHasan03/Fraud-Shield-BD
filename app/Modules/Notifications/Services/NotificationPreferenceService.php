<?php

declare(strict_types=1);

namespace App\Modules\Notifications\Services;

use App\Modules\Identity\Models\User;
use App\Modules\Notifications\Models\NotificationPreference;

final class NotificationPreferenceService
{
    /**
     * @return list<string>
     */
    public function channelsFor(User $user, string $event): array
    {
        $configuration = config('module_notifications.events.'.$event, []);

        if (($configuration['mandatory'] ?? false) === true) {
            return ['database', 'mail'];
        }

        $stored = NotificationPreference::query()
            ->where('user_id', $user->getKey())
            ->where('event', $event)
            ->pluck('enabled', 'channel');

        $defaults = $configuration['default'] ?? [
            NotificationPreference::CHANNEL_IN_APP => true,
            NotificationPreference::CHANNEL_MAIL => true,
        ];

        $enabled = static function (string $channel) use ($stored, $defaults): bool {
            return (bool) ($stored[$channel] ?? $defaults[$channel] ?? false);
        };

        $channels = [];

        if ($enabled(NotificationPreference::CHANNEL_IN_APP)) {
            $channels[] = 'database';
        }

        if ($enabled(NotificationPreference::CHANNEL_MAIL)) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * @return array<string, array<string, bool>>
     */
    public function preferencesFor(User $user): array
    {
        $preferences = [];

        foreach ((array) config('module_notifications.events', []) as $event => $configuration) {
            $preferences[$event] = [];

            foreach (array_keys((array) config('module_notifications.channels', [])) as $channel) {
                $preferences[$event][$channel] = (bool) data_get($configuration, 'default.'.$channel, false);
            }
        }

        $stored = NotificationPreference::query()
            ->where('user_id', $user->getKey())
            ->get();

        foreach ($stored as $preference) {
            $preferences[$preference->event][$preference->channel] = $preference->enabled;
        }

        foreach ((array) config('module_notifications.events', []) as $event => $configuration) {
            if (($configuration['mandatory'] ?? false) === true) {
                foreach (array_keys((array) config('module_notifications.channels', [])) as $channel) {
                    $preferences[$event][$channel] = true;
                }
            }
        }

        return $preferences;
    }

    public function set(User $user, string $event, string $channel, bool $enabled): NotificationPreference
    {
        return NotificationPreference::query()->updateOrCreate(
            [
                'user_id' => $user->getKey(),
                'event' => $event,
                'channel' => $channel,
            ],
            ['enabled' => $enabled],
        );
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function updateFromProfile(User $user, array $input): void
    {
        foreach ((array) config('module_notifications.events', []) as $event => $configuration) {
            if (($configuration['mandatory'] ?? false) === true) {
                continue;
            }

            foreach (array_keys((array) config('module_notifications.channels', [])) as $channel) {
                $key = 'notify_'.$event.'_'.$channel;

                if (array_key_exists($key, $input)) {
                    $this->set($user, $event, $channel, (bool) $input[$key]);
                }
            }
        }
    }
}
