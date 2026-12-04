<?php

declare(strict_types=1);

namespace App\Modules\Cases\Services;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Cases\Models\CaseMember;
use App\Modules\Cases\Models\CaseNote;
use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Cases\Models\CaseReferral;
use App\Modules\Cases\Models\CaseReport;
use App\Modules\Cases\Models\CaseTask;
use App\Modules\Cases\Models\CaseTimeline;
use App\Modules\Identity\Models\User;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Organizations\Models\Organization;
use App\Modules\Reporting\Models\Report;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

final readonly class CaseService
{
    public function __construct(
        private AuditLogger $audit,
        private NotificationService $notifications,
    ) {}

    /**
     * @param  array{title: string, summary?: string|null, priority?: string, lead_investigator_id?: int|null}  $data
     */
    public function open(User $actor, array $data): CaseRecord
    {
        $case = DB::transaction(function () use ($actor, $data): CaseRecord {
            $leadId = $data['lead_investigator_id'] ?? null;

            $case = CaseRecord::query()->create([
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'priority' => $data['priority'] ?? CaseRecord::PRIORITY_NORMAL,
                'status' => CaseRecord::STATUS_OPEN,
                'lead_investigator_id' => $leadId,
                'opened_by' => $actor->getKey(),
                'opened_at' => now(),
            ]);

            if ($leadId !== null) {
                CaseMember::query()->create([
                    'case_id' => $case->getKey(),
                    'user_id' => $leadId,
                    'role' => CaseMember::ROLE_LEAD,
                    'assigned_at' => now(),
                    'assigned_by' => $actor->getKey(),
                ]);
            }

            $this->timeline($case, 'case_opened', 'Case opened.', $actor);
            $this->audit->record('case.opened', $case, [], [
                'reference' => $case->reference,
                'priority' => $case->priority,
            ]);

            return $case->refresh();
        });

        if ($case->lead_investigator_id !== null) {
            $lead = User::query()->find($case->lead_investigator_id);

            if ($lead instanceof User) {
                $this->notifications->caseAssigned($case, $lead);
            }
        }

        return $case;
    }

    public function linkReport(CaseRecord $case, Report $report, User $actor, ?string $reason = null): CaseRecord
    {
        $this->assertMutable($case);

        $linkedElsewhere = CaseReport::query()
            ->where('report_id', $report->getKey())
            ->where('case_id', '!=', $case->getKey())
            ->exists();

        if ($linkedElsewhere && ($reason === null || trim($reason) === '')) {
            throw new InvalidArgumentException('A reason is required when a report is linked to multiple cases.');
        }

        if (CaseReport::query()->where('case_id', $case->getKey())->where('report_id', $report->getKey())->exists()) {
            return $case;
        }

        DB::transaction(function () use ($case, $report, $actor, $reason): void {
            CaseReport::query()->create([
                'case_id' => $case->getKey(),
                'report_id' => $report->getKey(),
                'linked_by' => $actor->getKey(),
                'linked_at' => now(),
                'reason' => $reason,
            ]);

            $description = 'Report '.$report->reference.' linked.';

            if ($reason !== null && trim($reason) !== '') {
                $description .= ' Reason: '.$reason;
            }

            $this->timeline($case, 'report_linked', $description, $actor, [
                'report_reference' => $report->reference,
            ]);
            $this->audit->record('case.report_linked', $case, [], [
                'report_reference' => $report->reference,
                'reason' => $reason,
            ], $reason);
        });

        return $case->refresh();
    }

    public function triage(CaseRecord $case, User $actor, ?string $priority = null): CaseRecord
    {
        $this->assertTransition($case, CaseRecord::STATUS_TRIAGED);

        DB::transaction(function () use ($case, $actor, $priority): void {
            $before = ['status' => $case->status, 'priority' => $case->priority];
            $case->forceFill([
                'status' => CaseRecord::STATUS_TRIAGED,
                'priority' => $priority ?? $case->priority,
                'triaged_at' => now(),
            ])->save();

            $this->timeline($case, 'case_triaged', 'Case triage completed.', $actor);
            $this->audit->record('case.triaged', $case, $before, [
                'status' => $case->status,
                'priority' => $case->priority,
            ]);
        });

        $case->refresh();
        $this->notifications->caseStatusChanged($case);

        return $case;
    }

    public function startInvestigation(CaseRecord $case, User $actor): CaseRecord
    {
        $this->assertTransition($case, CaseRecord::STATUS_INVESTIGATING);

        DB::transaction(function () use ($case, $actor): void {
            $before = $case->status;
            $case->forceFill(['status' => CaseRecord::STATUS_INVESTIGATING])->save();
            $this->timeline($case, 'case_investigating', 'Investigation started.', $actor);
            $this->audit->record('case.investigation_started', $case, ['status' => $before], ['status' => $case->status]);
        });

        $case->refresh();
        $this->notifications->caseStatusChanged($case);

        return $case;
    }

    public function assign(CaseRecord $case, User $assignee, User $actor, string $role = CaseMember::ROLE_INVESTIGATOR): CaseRecord
    {
        $this->assertMutable($case);

        if (! array_key_exists($role, CaseMember::roles())) {
            throw new InvalidArgumentException('Unknown case member role.');
        }

        $membership = DB::transaction(function () use ($case, $assignee, $actor, $role): CaseMember {
            $membership = CaseMember::query()->updateOrCreate(
                ['case_id' => $case->getKey(), 'user_id' => $assignee->getKey()],
                ['role' => $role, 'assigned_at' => now(), 'assigned_by' => $actor->getKey()],
            );

            if ($role === CaseMember::ROLE_LEAD) {
                $case->forceFill(['lead_investigator_id' => $assignee->getKey()])->save();
            }

            $this->timeline($case, 'case_assigned', $assignee->name.' assigned as '.$role.'.', $actor, [
                'user_id' => $assignee->getKey(),
                'role' => $role,
            ]);
            $this->audit->record('case.assigned', $case, [], [
                'user_id' => $assignee->getKey(),
                'role' => $role,
            ]);

            return $membership;
        });

        $case->refresh();

        if ($membership->wasRecentlyCreated || $role === CaseMember::ROLE_LEAD) {
            $this->notifications->caseAssigned($case, $assignee);
        }

        return $case;
    }

    public function sendReferral(CaseRecord $case, Organization $organization, User $actor, string $summary): CaseReferral
    {
        $this->assertMutable($case);
        $this->assertTransition($case, CaseRecord::STATUS_PENDING_PARTNER);

        return DB::transaction(function () use ($case, $organization, $actor, $summary): CaseReferral {
            $referral = CaseReferral::query()->create([
                'case_id' => $case->getKey(),
                'organization_id' => $organization->getKey(),
                'reference' => 'REF-'.strtoupper(uniqid()),
                'status' => CaseReferral::STATUS_SENT,
                'summary' => $summary,
                'sent_at' => now(),
            ]);

            $before = $case->status;
            $case->forceFill(['status' => CaseRecord::STATUS_PENDING_PARTNER])->save();
            $this->timeline($case, 'referral_sent', 'Referral sent to '.$organization->name.'.', $actor, [
                'organization_id' => $organization->getKey(),
                'referral_reference' => $referral->reference,
            ]);
            $this->audit->record('case.referral_created', $case, ['status' => $before], [
                'status' => $case->status,
                'organization_id' => $organization->getKey(),
            ]);

            return $referral->refresh();
        });
    }

    public function resolve(CaseRecord $case, User $actor, string $outcome, ?string $summary = null): CaseRecord
    {
        $this->assertMutable($case);
        $this->assertTransition($case, CaseRecord::STATUS_RESOLVED);

        if (! array_key_exists($outcome, CaseRecord::outcomes())) {
            throw new InvalidArgumentException('Unknown case outcome.');
        }

        DB::transaction(function () use ($case, $actor, $outcome, $summary): void {
            $before = ['status' => $case->status, 'outcome' => $case->outcome];
            $case->forceFill([
                'status' => CaseRecord::STATUS_RESOLVED,
                'outcome' => $outcome,
                'resolved_at' => now(),
                'summary' => $summary ?? $case->summary,
            ])->save();

            $this->timeline($case, 'case_resolved', 'Case resolved with outcome: '.$outcome.'.', $actor, [
                'outcome' => $outcome,
            ]);
            $this->audit->record('case.resolved', $case, $before, [
                'status' => $case->status,
                'outcome' => $case->outcome,
            ], $summary);
        });

        $case->refresh();
        $this->notifications->caseStatusChanged($case);

        return $case;
    }

    public function close(CaseRecord $case, User $actor, string $reason): CaseRecord
    {
        $this->assertMutable($case);
        $this->assertTransition($case, CaseRecord::STATUS_CLOSED);

        if (trim($reason) === '') {
            throw new InvalidArgumentException('Closing a case requires a reason.');
        }

        DB::transaction(function () use ($case, $actor, $reason): void {
            $before = $case->status;
            $case->forceFill([
                'status' => CaseRecord::STATUS_CLOSED,
                'closed_at' => now(),
                'closure_reason' => $reason,
            ])->save();

            $this->timeline($case, 'case_closed', 'Case closed.', $actor, ['reason' => $reason]);
            $this->audit->record('case.closed', $case, ['status' => $before], ['status' => $case->status], $reason);
        });

        $case->refresh();
        $this->notifications->caseStatusChanged($case);

        return $case;
    }

    public function archive(CaseRecord $case, User $actor): CaseRecord
    {
        $this->assertTransition($case, CaseRecord::STATUS_ARCHIVED);

        DB::transaction(function () use ($case, $actor): void {
            $before = $case->status;
            $case->forceFill([
                'status' => CaseRecord::STATUS_ARCHIVED,
                'archived_at' => now(),
            ])->save();

            $this->timeline($case, 'case_archived', 'Case archived.', $actor);
            $this->audit->record('case.archived', $case, ['status' => $before], ['status' => $case->status]);
        });

        return $case->refresh();
    }

    public function addNote(CaseRecord $case, User $actor, string $body, string $visibility = CaseNote::VISIBILITY_CASE): CaseNote
    {
        if (trim($body) === '') {
            throw new InvalidArgumentException('A case note cannot be empty.');
        }

        if (! array_key_exists($visibility, CaseNote::visibilities())) {
            throw new InvalidArgumentException('Unknown case note visibility.');
        }

        if (! $case->isMutable() && $visibility !== CaseNote::VISIBILITY_ADMIN) {
            throw new InvalidArgumentException('Closed cases only accept administrator annotations.');
        }

        if ($visibility === CaseNote::VISIBILITY_LEAD
            && $case->lead_investigator_id !== $actor->getKey()
            && ! $actor->can('cases.assign')) {
            throw new InvalidArgumentException('Only the lead or a case manager can add lead-only notes.');
        }

        return DB::transaction(function () use ($case, $actor, $body, $visibility): CaseNote {
            $note = CaseNote::query()->create([
                'case_id' => $case->getKey(),
                'author_id' => $actor->getKey(),
                'body' => $body,
                'visibility' => $visibility,
            ]);

            $this->timeline($case, 'note_added', 'Case note added.', $actor, ['visibility' => $visibility]);
            $this->audit->record('case.note_added', $case, [], ['visibility' => $visibility]);

            return $note->refresh();
        });
    }

    public function addTask(
        CaseRecord $case,
        User $actor,
        string $title,
        ?string $description = null,
        ?int $assigneeId = null,
        mixed $dueAt = null,
    ): CaseTask {
        $this->assertMutable($case);

        if (trim($title) === '') {
            throw new InvalidArgumentException('A case task requires a title.');
        }

        return DB::transaction(function () use ($case, $actor, $title, $description, $assigneeId, $dueAt): CaseTask {
            $task = CaseTask::query()->create([
                'case_id' => $case->getKey(),
                'title' => $title,
                'description' => $description,
                'assigned_to' => $assigneeId,
                'due_at' => $dueAt,
                'status' => CaseTask::STATUS_OPEN,
            ]);

            $this->timeline($case, 'task_added', 'Task added: '.$title, $actor, ['task_id' => $task->getKey()]);
            $this->audit->record('case.task_added', $case, [], ['task_id' => $task->getKey()]);

            return $task->refresh();
        });
    }

    public function completeTask(CaseRecord $case, CaseTask $task, User $actor): CaseTask
    {
        $this->assertMutable($case);

        if ($task->case_id !== $case->getKey()) {
            throw new InvalidArgumentException('Task does not belong to this case.');
        }

        return DB::transaction(function () use ($case, $task, $actor): CaseTask {
            $task->forceFill([
                'status' => CaseTask::STATUS_COMPLETED,
                'completed_at' => now(),
            ])->save();

            $this->timeline($case, 'task_completed', 'Task completed: '.$task->title, $actor, ['task_id' => $task->getKey()]);
            $this->audit->record('case.task_completed', $case, [], ['task_id' => $task->getKey()]);

            return $task->refresh();
        });
    }

    private function assertMutable(CaseRecord $case): void
    {
        if (! $case->isMutable()) {
            throw new InvalidArgumentException('Closed or archived cases are immutable.');
        }
    }

    private function assertTransition(CaseRecord $case, string $status): void
    {
        if (! $case->canTransitionTo($status)) {
            throw new InvalidArgumentException('Invalid case status transition.');
        }
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    private function timeline(CaseRecord $case, string $type, string $description, User $actor, array $metadata = []): CaseTimeline
    {
        return CaseTimeline::query()->create([
            'case_id' => $case->getKey(),
            'type' => $type,
            'description' => $description,
            'actor_id' => $actor->getKey(),
            'metadata' => $metadata === [] ? null : $metadata,
        ]);
    }
}
