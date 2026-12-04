<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Services;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Models\User;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Numbers\Support\PhoneNumberNormalizer;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Models\ReportDraft;
use App\Modules\Reporting\Models\ReportMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final readonly class ReportSubmissionService
{
    public function __construct(
        private AuditLogger $audit,
        private PhoneNumberNormalizer $normalizer,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function submit(ReportDraft $draft, array $data, ?User $reporter): Report
    {
        return DB::transaction(function () use ($draft, $data, $reporter): Report {
            $existing = Report::query()->where('idempotency_key', $draft->idempotency_key)->first();

            if ($existing !== null) {
                return $existing;
            }

            $normalized = $this->normalizer->normalize($data['normalized_number'] ?? null)
                ?? $this->normalizer->normalize($data['number'] ?? null);

            if ($normalized === null) {
                throw new \InvalidArgumentException('A valid Bangladesh mobile number is required.');
            }

            $fingerprint = $this->fingerprint($data, $normalized, $reporter);

            $duplicate = Report::query()
                ->where('fingerprint', $fingerprint)
                ->where('status', '!=', Report::STATUS_DRAFT)
                ->where('created_at', '>=', now()->subDay())
                ->first();

            if ($duplicate !== null) {
                $duplicate->increment('duplicate_hits');
                ReportMessage::query()->create([
                    'report_id' => $duplicate->getKey(),
                    'sender_type' => 'system',
                    'direction' => 'internal',
                    'visibility' => 'internal',
                    'body' => 'A duplicate submission was detected and merged into this report.',
                ]);
                $this->audit->record('report.duplicate_detected', $duplicate, after: [
                    'reference' => $duplicate->reference,
                    'duplicate_hits' => $duplicate->duplicate_hits,
                ]);

                return $duplicate;
            }

            $contactVerified = $reporter !== null && $reporter->hasVerifiedEmail();
            $status = $contactVerified ? Report::STATUS_SUBMITTED : Report::STATUS_AWAITING_CONTACT;
            $amount = $data['amount'] ?? null;

            $report = Report::query()->create([
                'reference' => $this->reference(),
                'reporter_id' => $reporter?->getKey(),
                'idempotency_key' => $draft->idempotency_key,
                'fingerprint' => $fingerprint,
                'status' => $status,
                'incident_type' => $data['incident_type'],
                'normalized_number' => $normalized,
                'number_profile_id' => NumberProfile::query()->where('normalized', $normalized)->value('id'),
                'occurred_at' => isset($data['occurred_at']) ? now()->parse($data['occurred_at']) : null,
                'title' => $data['title'],
                'description' => $data['description'],
                'location' => $data['location'] ?? null,
                'division_id' => isset($data['division_id']) ? (int) $data['division_id'] : null,
                'district_id' => isset($data['district_id']) ? (int) $data['district_id'] : null,
                'channel' => $data['channel'] ?? null,
                'amount' => $amount !== '' && $amount !== null ? $amount : null,
                'currency' => 'BDT',
                'contact_name' => $reporter !== null ? $reporter->name : ($data['contact_name'] ?? null),
                'contact_email' => $reporter !== null ? $reporter->email : ($data['contact_email'] ?? null),
                'contact_phone' => $reporter !== null ? null : ($data['contact_phone'] ?? null),
                'submitted_at' => $contactVerified ? now() : null,
                'metadata' => ['source' => $reporter === null ? 'guest' : 'authenticated'],
            ]);

            ReportMessage::query()->create([
                'report_id' => $report->getKey(),
                'sender_type' => $reporter === null ? 'reporter' : 'user',
                'sender_id' => $reporter?->getKey(),
                'direction' => 'inbound',
                'visibility' => 'public',
                'body' => $data['description'],
            ]);

            $this->audit->record('report.submitted', $report, after: [
                'reference' => $report->reference,
                'status' => $report->status,
                'incident_type' => $report->incident_type,
            ]);

            if ($contactVerified) {
                $this->applyNumberSignal($report);
            }

            return $report;
        });
    }

    public function markContactVerified(Report $report): Report
    {
        if ($report->contact_verified_at !== null) {
            return $report;
        }

        return DB::transaction(function () use ($report): Report {
            $report->forceFill([
                'contact_verified_at' => now(),
                'status' => Report::STATUS_SUBMITTED,
                'submitted_at' => now(),
            ])->save();

            ReportMessage::query()->create([
                'report_id' => $report->getKey(),
                'sender_type' => 'system',
                'direction' => 'internal',
                'visibility' => 'internal',
                'body' => 'Reporter contact details were verified by email.',
            ]);

            $this->audit->record('report.contact_verified', $report, after: [
                'reference' => $report->reference,
                'status' => $report->status,
            ]);

            $this->applyNumberSignal($report->refresh());

            return $report->refresh();
        });
    }

    public function applyNumberSignal(Report $report): void
    {
        if ($report->number_profile_id === null || $report->status === Report::STATUS_DRAFT) {
            return;
        }

        $number = NumberProfile::query()->find($report->number_profile_id);

        if ($number === null) {
            return;
        }

        $before = $number->status;
        $after = $number->status === NumberProfile::STATUS_NO_REPORTS
            ? NumberProfile::STATUS_REPORTED
            : $number->status;

        $number->forceFill([
            'status' => $after,
            'report_count' => $number->report_count + 1,
            'last_reported_at' => now(),
        ])->save();

        $number->events()->create([
            'event_type' => 'report_submitted',
            'from_status' => $before,
            'to_status' => $after,
            'summary' => 'Report '.$report->reference.' was submitted.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function fingerprint(array $data, string $normalized, ?User $reporter): string
    {
        $contact = strtolower((string) ($reporter !== null ? $reporter->email : ($data['contact_email'] ?? '')));

        return hash('sha256', implode('|', [
            $contact,
            $normalized,
            $data['incident_type'],
            isset($data['occurred_at']) ? now()->parse($data['occurred_at'])->toDateString() : now()->toDateString(),
        ]));
    }

    private function reference(): string
    {
        do {
            $reference = 'FSB-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Report::query()->where('reference', $reference)->exists());

        return $reference;
    }
}
