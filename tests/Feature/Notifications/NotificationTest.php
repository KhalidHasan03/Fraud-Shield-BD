<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Identity\Models\User;
use App\Modules\Notifications\Models\NotificationPreference;
use App\Modules\Notifications\Notifications\ReportStatusChangedNotification;
use App\Modules\Notifications\Services\NotificationPreferenceService;
use App\Modules\Reporting\Services\ReportModerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

it('notifies authenticated reporters without including report narratives', function (): void {
    $this->seed(AccessSeeder::class);
    Notification::fake();

    $reporter = User::factory()->create();
    $report = makeReportRecord(['reporter_id' => $reporter->getKey()]);
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');

    app(ReportModerationService::class)->triage($report, $moderator);

    Notification::assertSentTo($reporter, ReportStatusChangedNotification::class, function (ReportStatusChangedNotification $notification) use ($reporter): bool {
        $data = $notification->toDatabase($reporter);

        return $data['reference'] === $notification->reference
            && ! array_key_exists('description', $data)
            && ! array_key_exists('contact_email', $data)
            && ! str_contains($data['message'], 'Test Reporter');
    });
});

it('respects report and case notification channel preferences', function (): void {
    $user = User::factory()->create();
    $service = app(NotificationPreferenceService::class);

    expect($service->channelsFor($user, NotificationPreference::EVENT_REPORT_UPDATES))
        ->toBe(['database', 'mail']);

    $service->set($user, NotificationPreference::EVENT_REPORT_UPDATES, NotificationPreference::CHANNEL_IN_APP, false);
    $service->set($user, NotificationPreference::EVENT_REPORT_UPDATES, NotificationPreference::CHANNEL_MAIL, false);

    expect($service->channelsFor($user, NotificationPreference::EVENT_REPORT_UPDATES))->toBe([])
        ->and($service->channelsFor($user, NotificationPreference::EVENT_CASE_UPDATES))->toBe(['database', 'mail'])
        ->and($service->channelsFor($user, NotificationPreference::EVENT_SECURITY))->toBe(['database', 'mail']);
});

it('persists notification preferences from the profile form', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'locale' => 'bn',
            'timezone' => 'Asia/Dhaka',
            'notify_report_updates_in_app' => '0',
            'notify_report_updates_mail' => '0',
            'notify_case_updates_in_app' => '1',
            'notify_case_updates_mail' => '0',
        ])
        ->assertRedirect();

    expect(NotificationPreference::query()
        ->where('user_id', $user->getKey())
        ->where('event', NotificationPreference::EVENT_REPORT_UPDATES)
        ->where('channel', NotificationPreference::CHANNEL_IN_APP)
        ->value('enabled'))->toBeFalse()
        ->and(NotificationPreference::query()
            ->where('user_id', $user->getKey())
            ->where('event', NotificationPreference::EVENT_CASE_UPDATES)
            ->where('channel', NotificationPreference::CHANNEL_IN_APP)
            ->value('enabled'))->toBeTrue()
        ->and(NotificationPreference::query()
            ->where('user_id', $user->getKey())
            ->where('event', NotificationPreference::EVENT_CASE_UPDATES)
            ->where('channel', NotificationPreference::CHANNEL_MAIL)
            ->value('enabled'))->toBeFalse();
});

it('shows in-app notifications to the signed-in user', function (): void {
    Notification::fake();

    $reporter = User::factory()->create();
    $report = makeReportRecord(['reporter_id' => $reporter->getKey()]);
    $moderator = User::factory()->create();
    $this->seed(AccessSeeder::class);
    $moderator->assignRole('moderator');

    app(ReportModerationService::class)->triage($report, $moderator);

    $this->actingAs($reporter)
        ->get(route('notifications.index'))
        ->assertOk()
        ->assertSee(__('notifications::index.title'));
});
