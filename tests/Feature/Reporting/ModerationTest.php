<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Audit\Models\AuditEvent;
use App\Modules\Identity\Models\User;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Services\ReportModerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(AccessSeeder::class);
});

it('enforces moderation permissions by role', function (): void {
    $report = makeReportRecord();
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');
    $senior = User::factory()->create();
    $senior->assignRole('senior_moderator');
    $support = User::factory()->create();
    $support->assignRole('support_agent');

    expect(Gate::forUser($moderator)->allows('triage', $report))->toBeTrue()
        ->and(Gate::forUser($moderator)->allows('requestInfo', $report))->toBeTrue()
        ->and(Gate::forUser($moderator)->allows('reject', $report))->toBeTrue()
        ->and(Gate::forUser($moderator)->allows('verify', $report))->toBeFalse()
        ->and(Gate::forUser($senior)->allows('verify', $report))->toBeTrue()
        ->and(Gate::forUser($support)->allows('viewAny', Report::class))->toBeTrue()
        ->and(Gate::forUser($support)->allows('triage', $report))->toBeFalse();
});

it('moves reports through review and records internal notes', function (): void {
    $report = makeReportRecord();
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');

    app(ReportModerationService::class)->triage($report, $moderator, 'Checking the transaction trail.');

    expect($report->refresh()->status)->toBe(Report::STATUS_UNDER_REVIEW)
        ->and($report->triaged_at)->not->toBeNull()
        ->and($report->messages()->where('visibility', 'internal')->where('body', 'Checking the transaction trail.')->exists())->toBeTrue()
        ->and(AuditEvent::query()->where('action', 'report.triaged')->exists())->toBeTrue();
});

it('sends an information request as a public message', function (): void {
    $report = makeReportRecord();
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');

    app(ReportModerationService::class)->requestInfo($report, $moderator, 'Please upload the transaction receipt.');

    expect($report->refresh()->status)->toBe(Report::STATUS_NEEDS_INFO)
        ->and($report->messages()->where('visibility', 'public')->where('body', 'Please upload the transaction receipt.')->exists())->toBeTrue()
        ->and(AuditEvent::query()->where('action', 'report.info_requested')->exists())->toBeTrue();
});

it('verifies reports and updates number intelligence', function (): void {
    $number = NumberProfile::query()->create([
        'normalized' => '01712345678',
        'masked' => '017****5678',
        'type' => NumberProfile::TYPE_MOBILE,
        'status' => NumberProfile::STATUS_REPORTED,
        'report_count' => 1,
    ]);

    $report = makeReportRecord(['number_profile_id' => $number->getKey()]);
    $senior = User::factory()->create();
    $senior->assignRole('senior_moderator');

    app(ReportModerationService::class)->verify($report, $senior, 'Evidence matched.');

    $number->refresh();

    expect($report->refresh()->status)->toBe(Report::STATUS_VERIFIED)
        ->and($number->status)->toBe(NumberProfile::STATUS_VERIFIED)
        ->and($number->verified_report_count)->toBe(1)
        ->and($number->events()->where('event_type', 'report_verified')->exists())->toBeTrue()
        ->and(AuditEvent::query()->where('action', 'report.verified')->exists())->toBeTrue();
});

it('marks duplicates and increments the original report hits', function (): void {
    $original = makeReportRecord();
    $duplicate = makeReportRecord();
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');

    app(ReportModerationService::class)->markDuplicate($duplicate, $original, $moderator);

    expect($duplicate->refresh()->status)->toBe(Report::STATUS_DUPLICATE)
        ->and($duplicate->duplicate_of_id)->toBe($original->getKey())
        ->and($original->refresh()->duplicate_hits)->toBe(1)
        ->and(AuditEvent::query()->where('action', 'report.duplicate_marked')->exists())->toBeTrue();
});

it('shows reports to staff with report access', function (): void {
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');
    $report = makeReportRecord();

    $this->actingAs($moderator)
        ->get(route('filament.staff.resources.reports.index'))
        ->assertOk();

    $this->actingAs($moderator)
        ->get(route('filament.staff.resources.reports.view', ['record' => $report->getRouteKey()]))
        ->assertOk()
        ->assertSee($report->reference);
});
