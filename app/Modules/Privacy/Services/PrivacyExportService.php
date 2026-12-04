<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Services;

use App\Modules\Audit\Models\AuditEvent;
use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Identity\Models\User;
use App\Modules\Privacy\Models\PrivacyRequest;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Models\ReportMessage;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class PrivacyExportService
{
    /**
     * @return array<string, mixed>
     */
    public function payload(User $user): array
    {
        $reports = Report::query()
            ->where('reporter_id', $user->getKey())
            ->with([
                'messages' => fn ($query) => $query->where('visibility', 'public')->orderBy('created_at'),
                'evidence',
                'cases',
            ])
            ->orderBy('created_at')
            ->get();

        return [
            'generated_at' => Carbon::now()->toIso8601String(),
            'account' => [
                'public_id' => $user->public_id,
                'name' => $user->name,
                'email' => $user->email,
                'locale' => $user->locale,
                'timezone' => $user->timezone,
                'status' => $user->status,
                'email_verified_at' => $user->email_verified_at?->toIso8601String(),
                'notification_preferences' => $user->notification_preferences,
                'privacy_settings' => $user->privacy_settings,
                'created_at' => $user->created_at?->toIso8601String(),
                'last_login_at' => $user->last_login_at?->toIso8601String(),
            ],
            'reports' => $reports->map(fn (Report $report): array => [
                'reference' => $report->reference,
                'status' => $report->status,
                'incident_type' => $report->incident_type,
                'title' => $report->title,
                'description' => $report->description,
                'occurred_at' => $report->occurred_at?->toIso8601String(),
                'location' => $report->location,
                'channel' => $report->channel,
                'amount' => $report->amount,
                'currency' => $report->currency,
                'contact_name' => $report->contact_name,
                'contact_email' => $report->contact_email,
                'contact_phone' => $report->contact_phone,
                'submitted_at' => $report->submitted_at?->toIso8601String(),
                'messages' => $report->messages->map(fn (ReportMessage $message): array => [
                    'body' => $message->body,
                    'created_at' => $message->created_at?->toIso8601String(),
                ])->all(),
                'evidence' => $report->evidence->map(fn (EvidenceFile $file): array => [
                    'public_id' => $file->public_id,
                    'original_name' => $file->original_name,
                    'mime_type' => $file->mime_type,
                    'size_bytes' => $file->size_bytes,
                    'sha256' => $file->sha256,
                    'created_at' => $file->created_at?->toIso8601String(),
                ])->all(),
                'cases' => $report->cases->map(fn (CaseRecord $case): array => [
                    'reference' => $case->reference,
                    'title' => $case->title,
                    'status' => $case->status,
                ])->all(),
            ])->all(),
            'privacy_requests' => PrivacyRequest::query()
                ->where('user_id', $user->getKey())
                ->orderBy('created_at')
                ->get()
                ->map(fn (PrivacyRequest $request): array => [
                    'public_id' => $request->public_id,
                    'type' => $request->type,
                    'status' => $request->status,
                    'details' => $request->details,
                    'response_notes' => $request->response_notes,
                    'due_at' => $request->due_at?->toIso8601String(),
                    'completed_at' => $request->completed_at?->toIso8601String(),
                    'created_at' => $request->created_at?->toIso8601String(),
                ])->all(),
            'account_audit_events' => AuditEvent::query()
                ->where('actor_type', 'user')
                ->where('actor_id', $user->getKey())
                ->orderBy('created_at')
                ->get()
                ->map(fn (AuditEvent $event): array => [
                    'action' => $event->action,
                    'target_type' => $event->target_type,
                    'target_id' => $event->target_id,
                    'created_at' => $event->created_at?->toIso8601String(),
                ])->all(),
        ];
    }

    public function download(User $user): StreamedResponse
    {
        $payload = $this->payload($user);
        $filename = 'fraudshield-bd-data-export-'.Carbon::now()->format('Ymd-His').'.json';

        return response()->streamDownload(function () use ($payload): void {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        }, $filename, [
            'Content-Type' => 'application/json',
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
