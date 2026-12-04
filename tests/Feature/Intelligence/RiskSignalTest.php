<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Audit\Models\AuditEvent;
use App\Modules\Identity\Models\User;
use App\Modules\Intelligence\Models\RiskSignal;
use App\Modules\Intelligence\Services\AggregateIntelligenceService;
use App\Modules\Intelligence\Services\RiskSignalService;
use App\Modules\Numbers\Models\NumberProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(AccessSeeder::class);
});

/**
 * @param  array<string, mixed>  $overrides
 */
function makeRiskSignal(array $overrides = []): RiskSignal
{
    return RiskSignal::query()->create(array_merge([
        'rule_key' => 'repeated_verified_reports',
        'subject_type' => 'number',
        'subject_id' => 1,
        'severity' => RiskSignal::SEVERITY_LOW,
        'score' => 10,
        'explanation' => 'Signals are based on reviewed reports.',
        'status' => RiskSignal::STATUS_NEW,
    ], $overrides));
}

it('keeps intelligence disabled by default', function (): void {
    config()->set('intelligence.enabled', false);

    $number = NumberProfile::query()->create([
        'normalized' => '01712345678',
        'masked' => '017****5678',
        'type' => NumberProfile::TYPE_MOBILE,
        'status' => NumberProfile::STATUS_REPORTED,
        'report_count' => 4,
        'verified_report_count' => 4,
    ]);

    $signals = app(RiskSignalService::class)->evaluateNumber($number);

    expect($signals)->toBe([])
        ->and(RiskSignal::query()->count())->toBe(0)
        ->and($number->refresh()->status)->toBe(NumberProfile::STATUS_REPORTED);
});

it('shows the analyst review queue when intelligence is enabled', function (): void {
    config()->set('intelligence.enabled', true);

    $signal = makeRiskSignal(['explanation' => 'Repeated reviewed reports support this signal.']);
    $analyst = User::factory()->create();
    $analyst->assignRole('analyst');

    $this->actingAs($analyst)
        ->get('/staff/risk-signals')
        ->assertOk()
        ->assertSee($signal->public_id)
        ->assertSee('Repeated reviewed reports support this signal.');
});

it('evaluates mock rules without publishing or accusing', function (): void {
    config()->set('intelligence.enabled', true);

    $number = NumberProfile::query()->create([
        'normalized' => '01812345678',
        'masked' => '018****5678',
        'type' => NumberProfile::TYPE_MOBILE,
        'status' => NumberProfile::STATUS_REPORTED,
        'report_count' => 4,
        'verified_report_count' => 4,
    ]);

    makeReportRecord(['number_profile_id' => $number->getKey(), 'channel' => 'sms']);
    makeReportRecord(['number_profile_id' => $number->getKey(), 'channel' => 'phone_call']);

    $signals = app(RiskSignalService::class)->evaluateNumber($number);

    expect($signals)->toHaveCount(2)
        ->and($number->refresh()->status)->toBe(NumberProfile::STATUS_REPORTED)
        ->and(RiskSignal::query()->where('status', RiskSignal::STATUS_NEW)->count())->toBe(2)
        ->and(RiskSignal::query()->where('rule_key', 'repeated_verified_reports')->exists())->toBeTrue()
        ->and(RiskSignal::query()->where('rule_key', 'multi_channel_reports')->exists())->toBeTrue()
        ->and(AuditEvent::query()->where('action', 'intelligence.signal_created')->count())->toBe(2);
});

it('does not duplicate pending signals on repeated evaluation', function (): void {
    config()->set('intelligence.enabled', true);

    $number = NumberProfile::query()->create([
        'normalized' => '01912345678',
        'masked' => '019****5678',
        'type' => NumberProfile::TYPE_MOBILE,
        'status' => NumberProfile::STATUS_REPORTED,
        'report_count' => 3,
        'verified_report_count' => 3,
    ]);

    $service = app(RiskSignalService::class);
    $service->evaluateNumber($number);
    $service->evaluateNumber($number);

    expect(RiskSignal::query()->count())->toBe(1);
});

it('requires an analyst and a reason to confirm or dismiss signals', function (): void {
    $signal = makeRiskSignal();
    $analyst = User::factory()->create();
    $analyst->assignRole('analyst');
    $support = User::factory()->create();
    $support->assignRole('support_agent');

    expect(Gate::forUser($analyst)->allows('viewAny', RiskSignal::class))->toBeTrue()
        ->and(Gate::forUser($analyst)->allows('review', $signal))->toBeTrue()
        ->and(Gate::forUser($support)->allows('viewAny', RiskSignal::class))->toBeFalse()
        ->and(Gate::forUser($support)->allows('review', $signal))->toBeFalse();

    $service = app(RiskSignalService::class);

    expect(fn () => $service->review($signal, $analyst, RiskSignal::STATUS_CONFIRMED, ' '))
        ->toThrow(InvalidArgumentException::class);

    $confirmed = $service->review($signal, $analyst, RiskSignal::STATUS_CONFIRMED, 'Multiple verified reports support this pattern.');

    expect($confirmed->status)->toBe(RiskSignal::STATUS_CONFIRMED)
        ->and($confirmed->reviewed_by)->toBe($analyst->getKey())
        ->and($confirmed->reviewed_at)->not->toBeNull()
        ->and($confirmed->review_reason)->toBe('Multiple verified reports support this pattern.')
        ->and(AuditEvent::query()->where('action', 'intelligence.signal_reviewed')->where('reason', 'Multiple verified reports support this pattern.')->exists())->toBeTrue()
        ->and(fn () => $service->review($confirmed, $analyst, RiskSignal::STATUS_DISMISSED, 'Second review.'))
        ->toThrow(InvalidArgumentException::class);

    $dismissed = $service->review(makeRiskSignal(['subject_id' => 2]), $analyst, RiskSignal::STATUS_DISMISSED, 'The pattern is not supported by evidence.');

    expect($dismissed->status)->toBe(RiskSignal::STATUS_DISMISSED)
        ->and($dismissed->review_reason)->toBe('The pattern is not supported by evidence.');
});

it('suppresses aggregate groups smaller than the minimum size', function (): void {
    config()->set('intelligence.minimum_group_size', 5);

    foreach (range(1, 4) as $index) {
        makeRiskSignal(['subject_id' => $index]);
    }

    $aggregate = app(AggregateIntelligenceService::class);

    expect($aggregate->signalCountsBySeverity()[RiskSignal::SEVERITY_LOW])->toBeNull()
        ->and($aggregate->suppress(4))->toBeNull()
        ->and($aggregate->suppress(5))->toBe(5);

    makeRiskSignal(['subject_id' => 5]);

    expect($aggregate->signalCountsBySeverity()[RiskSignal::SEVERITY_LOW])->toBe(5)
        ->and($aggregate->signalCountsBySeverity()[RiskSignal::SEVERITY_MEDIUM])->toBeNull();
});
