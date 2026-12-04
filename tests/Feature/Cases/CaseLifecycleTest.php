<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Audit\Models\AuditEvent;
use App\Modules\Cases\Models\CaseNote;
use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Cases\Models\CaseTask;
use App\Modules\Cases\Services\CaseService;
use App\Modules\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(AccessSeeder::class);
});

it('opens, links, investigates, resolves, closes and archives a case', function (): void {
    Notification::fake();

    $lead = User::factory()->create();
    $lead->assignRole('lead_investigator');
    $investigator = User::factory()->create();
    $investigator->assignRole('investigator');
    $report = makeReportRecord();

    $service = app(CaseService::class);
    $case = $service->open($lead, [
        'title' => 'Coordinated mobile money fraud',
        'summary' => 'Multiple reports share a number.',
        'priority' => CaseRecord::PRIORITY_HIGH,
        'lead_investigator_id' => $lead->getKey(),
    ]);

    expect($case->reference)->toStartWith('FS-C-'.now()->format('Y').'-')
        ->and($case->status)->toBe(CaseRecord::STATUS_OPEN)
        ->and($case->members()->where('user_id', $lead->getKey())->exists())->toBeTrue();

    $service->linkReport($case, $report, $lead);
    $service->triage($case, $lead, CaseRecord::PRIORITY_CRITICAL);
    $service->startInvestigation($case, $lead);
    $service->assign($case, $investigator, $lead);
    $task = $service->addTask($case, $lead, 'Collect transaction records', null, $investigator->getKey());
    $service->completeTask($case, $task, $lead);
    $service->resolve($case, $lead, 'substantiated', 'Evidence supports the reports.');
    $service->close($case, $lead, 'Findings reviewed by the lead.');
    $service->archive($case, $lead);

    $case->refresh();

    expect($case->status)->toBe(CaseRecord::STATUS_ARCHIVED)
        ->and($case->reports()->whereKey($report->getKey())->exists())->toBeTrue()
        ->and($case->closed_at)->not->toBeNull()
        ->and($case->archived_at)->not->toBeNull()
        ->and($case->timeline()->where('type', 'case_opened')->exists())->toBeTrue()
        ->and($case->timeline()->where('type', 'report_linked')->exists())->toBeTrue()
        ->and($case->timeline()->where('type', 'task_completed')->exists())->toBeTrue()
        ->and($case->tasks()->where('status', CaseTask::STATUS_COMPLETED)->exists())->toBeTrue()
        ->and(AuditEvent::query()->where('action', 'case.closed')->exists())->toBeTrue();
});

it('rejects invalid transitions and closed case mutations', function (): void {
    $lead = User::factory()->create();
    $lead->assignRole('lead_investigator');
    $report = makeReportRecord();

    $service = app(CaseService::class);
    $case = $service->open($lead, [
        'title' => 'Case transitions',
        'lead_investigator_id' => $lead->getKey(),
    ]);

    expect(fn () => $service->startInvestigation($case, $lead))
        ->toThrow(InvalidArgumentException::class);

    $service->triage($case, $lead);
    $service->startInvestigation($case, $lead);
    $service->resolve($case, $lead, 'insufficient_evidence');
    $service->close($case, $lead, 'No further action.');

    expect(fn () => $service->linkReport($case, $report, $lead))
        ->toThrow(InvalidArgumentException::class)
        ->and(fn () => $service->addNote($case, $lead, 'Late note'))
        ->toThrow(InvalidArgumentException::class)
        ->and(Gate::forUser($lead)->denies('delete', $case))->toBeTrue();
});

it('requires a reason before closing a case', function (): void {
    $lead = User::factory()->create();
    $lead->assignRole('lead_investigator');
    $service = app(CaseService::class);
    $case = $service->open($lead, ['title' => 'Closure reason', 'lead_investigator_id' => $lead->getKey()]);

    $service->triage($case, $lead);
    $service->startInvestigation($case, $lead);

    expect(fn () => $service->close($case, $lead, '   '))
        ->toThrow(InvalidArgumentException::class);
});

it('requires a reason when a report is linked to multiple cases', function (): void {
    $lead = User::factory()->create();
    $lead->assignRole('lead_investigator');
    $report = makeReportRecord();
    $service = app(CaseService::class);

    $first = $service->open($lead, ['title' => 'First case', 'lead_investigator_id' => $lead->getKey()]);
    $second = $service->open($lead, ['title' => 'Second case', 'lead_investigator_id' => $lead->getKey()]);

    $service->linkReport($first, $report, $lead);

    expect(fn () => $service->linkReport($second, $report, $lead))
        ->toThrow(InvalidArgumentException::class);

    $service->linkReport($second, $report, $lead, 'Cross-case pattern review.');

    expect($report->cases()->count())->toBe(2);
});

it('filters case lists to assigned members unless the user can manage cases', function (): void {
    $lead = User::factory()->create();
    $lead->assignRole('lead_investigator');
    $member = User::factory()->create();
    $member->assignRole('investigator');
    $other = User::factory()->create();
    $other->assignRole('investigator');

    $service = app(CaseService::class);
    $case = $service->open($lead, ['title' => 'Visible case', 'lead_investigator_id' => $lead->getKey()]);
    $service->assign($case, $member, $lead);

    expect(CaseRecord::query()->visibleTo($member)->whereKey($case->getKey())->exists())->toBeTrue()
        ->and(CaseRecord::query()->visibleTo($other)->whereKey($case->getKey())->exists())->toBeFalse()
        ->and(CaseRecord::query()->visibleTo($lead)->whereKey($case->getKey())->exists())->toBeTrue();
});

it('limits case notes to their configured visibility', function (): void {
    $lead = User::factory()->create();
    $lead->assignRole('lead_investigator');
    $member = User::factory()->create();
    $member->assignRole('investigator');
    $admin = User::factory()->create();
    $admin->assignRole('administrator');

    $service = app(CaseService::class);
    $case = $service->open($lead, ['title' => 'Visible notes', 'lead_investigator_id' => $lead->getKey()]);
    $service->assign($case, $member, $lead);

    $shared = $service->addNote($case, $lead, 'Shared with case members.');
    $leadOnly = $service->addNote($case, $lead, 'Lead only.', CaseNote::VISIBILITY_LEAD);
    $adminOnly = $service->addNote($case, $admin, 'Administrators only.', CaseNote::VISIBILITY_ADMIN);

    expect(CaseNote::query()->visibleTo($member, $case)->pluck('id')->all())
        ->toBe([$shared->getKey()])
        ->and(CaseNote::query()->visibleTo($lead, $case)->pluck('id')->all())
        ->toEqualCanonicalizing([$shared->getKey(), $leadOnly->getKey()])
        ->and(CaseNote::query()->visibleTo($admin, $case)->pluck('id')->all())
        ->toEqualCanonicalizing([$shared->getKey(), $leadOnly->getKey(), $adminOnly->getKey()]);
});

it('shows cases in the staff panel and denies unassigned investigators', function (): void {
    $lead = User::factory()->create();
    $lead->assignRole('lead_investigator');
    $other = User::factory()->create();
    $other->assignRole('investigator');

    $case = app(CaseService::class)->open($lead, [
        'title' => 'Panel case',
        'lead_investigator_id' => $lead->getKey(),
    ]);

    $this->actingAs($lead)
        ->get(route('filament.staff.resources.cases.index'))
        ->assertOk();

    $this->actingAs($lead)
        ->get(route('filament.staff.resources.cases.view', ['record' => $case->getRouteKey()]))
        ->assertOk()
        ->assertSee($case->reference);

    $this->actingAs($other)
        ->get(route('filament.staff.resources.cases.view', ['record' => $case->getRouteKey()]))
        ->assertNotFound();
});
