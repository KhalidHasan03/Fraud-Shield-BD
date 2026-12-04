<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Audit\Models\AuditEvent;
use App\Modules\Identity\Models\User;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Numbers\Services\NumberStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeNumberProfile(array $overrides = []): NumberProfile
{
    return NumberProfile::query()->create(array_merge([
        'normalized' => '01812345678',
        'masked' => '018****5678',
        'type' => NumberProfile::TYPE_MOBILE,
        'status' => NumberProfile::STATUS_REPORTED,
        'report_count' => 1,
    ], $overrides));
}

it('changes number status only with an actor and reason', function (): void {
    $this->seed(AccessSeeder::class);

    $number = makeNumberProfile();
    $actor = User::factory()->create();
    $actor->assignRole('senior_moderator');

    $number = app(NumberStatusService::class)->change(
        $number,
        NumberProfile::STATUS_UNDER_REVIEW,
        $actor,
        'New reports require review.',
    );

    expect($number->status)->toBe(NumberProfile::STATUS_UNDER_REVIEW)
        ->and($number->events()->where('event_type', 'status_changed')->where('summary', 'New reports require review.')->exists())->toBeTrue()
        ->and(AuditEvent::query()->where('action', 'number.status_changed')->exists())->toBeTrue();
});

it('rejects number status changes without a reason or with an invalid transition', function (): void {
    $this->seed(AccessSeeder::class);

    $actor = User::factory()->create();
    $actor->assignRole('senior_moderator');
    $service = app(NumberStatusService::class);

    expect(fn () => $service->change(makeNumberProfile(), NumberProfile::STATUS_UNDER_REVIEW, $actor, ' '))
        ->toThrow(InvalidArgumentException::class);

    $number = makeNumberProfile([
        'normalized' => '01912345678',
        'masked' => '019****5678',
        'status' => NumberProfile::STATUS_NO_REPORTS,
    ]);

    expect(fn () => $service->change($number, NumberProfile::STATUS_VERIFIED, $actor, 'Skipping review is not allowed.'))
        ->toThrow(InvalidArgumentException::class);
});
