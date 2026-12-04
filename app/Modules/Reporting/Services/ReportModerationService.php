<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Services;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Models\User;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Numbers\Services\NumberStatusService;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Models\ReportMessage;
use Illuminate\Support\Facades\DB;

final readonly class ReportModerationService
{
    public function __construct(
        private AuditLogger $audit,
        private NotificationService $notifications,
        private NumberStatusService $numberStatus,
    ) {}

    public function triage(Report $report, User $actor, ?string $note = null): Report
    {
        $report = DB::transaction(function () use ($report, $actor, $note): Report {
            $before = ['status' => $report->status];
            $report->forceFill([
                'status' => Report::STATUS_UNDER_REVIEW,
                'triaged_at' => $report->triaged_at ?? now(),
            ])->save();

            if ($note !== null && $note !== '') {
                ReportMessage::query()->create([
                    'report_id' => $report->getKey(),
                    'sender_type' => 'user',
                    'sender_id' => $actor->getKey(),
                    'direction' => 'internal',
                    'visibility' => 'internal',
                    'body' => $note,
                ]);
            }

            $this->audit->record('report.triaged', $report, before: $before, after: ['status' => $report->status], reason: $note);

            return $report->refresh();
        });

        $this->notifications->reportStatusChanged($report, $report->status);

        return $report;
    }

    public function requestInfo(Report $report, User $actor, string $body): Report
    {
        $report = DB::transaction(function () use ($report, $actor, $body): Report {
            $before = ['status' => $report->status];
            $report->forceFill(['status' => Report::STATUS_NEEDS_INFO])->save();

            ReportMessage::query()->create([
                'report_id' => $report->getKey(),
                'sender_type' => 'user',
                'sender_id' => $actor->getKey(),
                'direction' => 'outbound',
                'visibility' => 'public',
                'body' => $body,
            ]);

            $this->audit->record('report.info_requested', $report, before: $before, after: ['status' => $report->status]);

            return $report->refresh();
        });

        $this->notifications->reportStatusChanged($report, $report->status);

        return $report;
    }

    public function verify(Report $report, User $actor, ?string $note = null): Report
    {
        $changedNumber = null;

        $report = DB::transaction(function () use ($report, $actor, $note, &$changedNumber): Report {
            $before = ['status' => $report->status];
            $report->forceFill(['status' => Report::STATUS_VERIFIED])->save();

            if ($note !== null && $note !== '') {
                ReportMessage::query()->create([
                    'report_id' => $report->getKey(),
                    'sender_type' => 'user',
                    'sender_id' => $actor->getKey(),
                    'direction' => 'internal',
                    'visibility' => 'internal',
                    'body' => $note,
                ]);
            }

            $changedNumber = $this->applyVerifiedSignal($report, $actor);
            $this->audit->record('report.verified', $report, before: $before, after: ['status' => $report->status], reason: $note);

            return $report->refresh();
        });

        $this->notifications->reportStatusChanged($report, $report->status);

        if ($changedNumber instanceof NumberProfile) {
            $this->notifications->numberStatusChanged($changedNumber, $changedNumber->status);
        }

        return $report;
    }

    public function reject(Report $report, User $actor, string $reason): Report
    {
        $report = DB::transaction(function () use ($report, $actor, $reason): Report {
            $before = ['status' => $report->status];
            $report->forceFill(['status' => Report::STATUS_REJECTED])->save();

            ReportMessage::query()->create([
                'report_id' => $report->getKey(),
                'sender_type' => 'user',
                'sender_id' => $actor->getKey(),
                'direction' => 'internal',
                'visibility' => 'internal',
                'body' => $reason,
            ]);

            $this->audit->record('report.rejected', $report, before: $before, after: ['status' => $report->status], reason: $reason);

            return $report->refresh();
        });

        $this->notifications->reportStatusChanged($report, $report->status);

        return $report;
    }

    public function markDuplicate(Report $report, Report $original, User $actor): Report
    {
        $report = DB::transaction(function () use ($report, $original, $actor): Report {
            $before = ['status' => $report->status];
            $report->forceFill([
                'status' => Report::STATUS_DUPLICATE,
                'duplicate_of_id' => $original->getKey(),
            ])->save();

            $original->increment('duplicate_hits');

            ReportMessage::query()->create([
                'report_id' => $report->getKey(),
                'sender_type' => 'user',
                'sender_id' => $actor->getKey(),
                'direction' => 'internal',
                'visibility' => 'internal',
                'body' => 'Marked as duplicate of '.$original->reference.'.',
            ]);

            $this->audit->record('report.duplicate_marked', $report, before: $before, after: [
                'status' => $report->status,
                'duplicate_of' => $original->reference,
            ]);

            return $report->refresh();
        });

        $this->notifications->reportStatusChanged($report, $report->status);

        return $report;
    }

    private function applyVerifiedSignal(Report $report, User $actor): ?NumberProfile
    {
        if ($report->number_profile_id === null) {
            return null;
        }

        $number = NumberProfile::query()->find($report->number_profile_id);

        if ($number === null) {
            return null;
        }

        $before = $number->status;
        $number->increment('verified_report_count');

        if ($before !== NumberProfile::STATUS_VERIFIED) {
            $number = $this->numberStatus->change(
                $number,
                NumberProfile::STATUS_VERIFIED,
                $actor,
                'Report '.$report->reference.' was verified.',
                $report,
            );
        }

        $number->events()->create([
            'event_type' => 'report_verified',
            'from_status' => $before,
            'to_status' => NumberProfile::STATUS_VERIFIED,
            'actor_id' => $actor->getKey(),
            'summary' => 'Report '.$report->reference.' was verified.',
        ]);

        return $number;
    }
}
