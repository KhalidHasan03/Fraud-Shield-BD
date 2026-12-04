<?php

declare(strict_types=1);

namespace App\Modules\Notifications\Services;

use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Identity\Models\User;
use App\Modules\Notifications\Notifications\CaseStatusChangedNotification;
use App\Modules\Notifications\Notifications\ReportStatusChangedNotification;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Reporting\Models\Report;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Notification as NotificationFacade;

final class NotificationService
{
    public function reportStatusChanged(Report $report, string $status, ?string $message = null): void
    {
        $label = Report::statuses()[$status] ?? $status;
        $notification = new ReportStatusChangedNotification(
            reference: $report->reference,
            status: $label,
            message: $message ?? __('notifications::messages.report.status', ['status' => $label]),
            url: route('reports.track'),
        );

        $reporter = $report->reporter;

        if ($reporter instanceof User) {
            $reporter->notify($notification);

            return;
        }

        if ($report->contact_email !== null && $report->contact_verified_at !== null) {
            NotificationFacade::route('mail', $report->contact_email)->notify($notification);
        }
    }

    public function caseStatusChanged(CaseRecord $case, ?string $message = null): void
    {
        $label = CaseRecord::statuses()[$case->status] ?? $case->status;
        $notification = new CaseStatusChangedNotification(
            reference: $case->reference,
            status: $label,
            message: $message ?? __('notifications::messages.case.status', ['status' => $label]),
            url: route('filament.staff.resources.cases.view', ['record' => $case->getRouteKey()]),
        );

        foreach ($this->caseRecipients($case) as $recipient) {
            $recipient->notify($notification);
        }
    }

    public function caseAssigned(CaseRecord $case, User $assignee): void
    {
        $notification = new CaseStatusChangedNotification(
            reference: $case->reference,
            status: CaseRecord::statuses()[$case->status] ?? $case->status,
            message: __('notifications::messages.case.assigned'),
            url: route('filament.staff.resources.cases.view', ['record' => $case->getRouteKey()]),
        );

        $assignee->notify($notification);
    }

    public function numberStatusChanged(NumberProfile $number, string $status): void
    {
        $label = NumberProfile::statuses()[$status] ?? $status;

        Report::query()
            ->where('number_profile_id', $number->getKey())
            ->whereNotNull('reporter_id')
            ->with('reporter')
            ->chunkById(100, function (Collection $reports) use ($label): void {
                foreach ($reports as $report) {
                    $reporter = $report->reporter;

                    if ($reporter instanceof User) {
                        $reporter->notify(new ReportStatusChangedNotification(
                            reference: $report->reference,
                            status: $label,
                            message: __('notifications::messages.report.status', ['status' => $label]),
                            url: route('reports.track'),
                        ));
                    }
                }
            });
    }

    /**
     * @return Collection<int, User>
     */
    private function caseRecipients(CaseRecord $case): Collection
    {
        $ids = $case->members()->pluck('user_id')
            ->push($case->lead_investigator_id)
            ->filter()
            ->unique()
            ->values();

        return User::query()->whereIn('id', $ids)->get();
    }
}
