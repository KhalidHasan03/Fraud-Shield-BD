<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

use App\Modules\Location\Services\LocationService;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Numbers\Support\PhoneNumberNormalizer;
use App\Modules\Partners\Models\PartnerClient;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Models\ReportMessage;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final readonly class PartnerReportService
{
    public function __construct(
        private PartnerAuditService $audit,
        private PhoneNumberNormalizer $normalizer,
        private LocationService $locations,
        private WebhookDispatcher $webhooks,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function submit(PartnerClient $client, array $data, string $idempotencyKey): Report
    {
        return DB::transaction(function () use ($client, $data, $idempotencyKey): Report {
            $externalReference = (string) $data['external_reference'];

            $existing = Report::query()
                ->where('partner_client_id', $client->getKey())
                ->where('external_reference', $externalReference)
                ->first();

            if ($existing !== null) {
                throw new DomainException('This external reference was already submitted.');
            }

            $normalized = $this->normalizer->normalize(
                (string) ($data['numbers'][0]['value'] ?? ''),
            );

            if ($normalized === null) {
                throw new DomainException('A valid Bangladesh mobile number is required.');
            }

            $coarse = $this->locations->coarsen(
                isset($data['division_id']) ? (int) $data['division_id'] : null,
                isset($data['district_id']) ? (int) $data['district_id'] : null,
            );

            $occurredAt = isset($data['occurred_at']) ? now()->parse((string) $data['occurred_at']) : null;
            $summary = trim((string) $data['summary']);

            $report = Report::query()->create([
                'reference' => $this->reference(),
                'reporter_id' => null,
                'partner_client_id' => $client->getKey(),
                'idempotency_key' => 'partner:'.hash('sha256', $client->getKey().'|'.$idempotencyKey),
                'external_reference' => $externalReference,
                'fingerprint' => hash('sha256', implode('|', [
                    (string) $client->getKey(),
                    $normalized,
                    (string) $data['incident_type'],
                    $occurredAt?->toDateString() ?? now()->toDateString(),
                ])),
                'status' => Report::STATUS_SUBMITTED,
                'incident_type' => (string) $data['incident_type'],
                'normalized_number' => $normalized,
                'number_profile_id' => NumberProfile::query()->where('normalized', $normalized)->value('id'),
                'occurred_at' => $occurredAt,
                'title' => Str::limit($summary, 180, ''),
                'description' => $summary,
                'location' => null,
                'division_id' => $coarse['division_id'],
                'district_id' => $coarse['district_id'],
                'channel' => $data['channel'] ?? null,
                'amount' => null,
                'currency' => 'BDT',
                'contact_name' => null,
                'contact_email' => null,
                'contact_phone' => null,
                'submitted_at' => now(),
                'metadata' => [
                    'source' => 'partner',
                    'partner_client_id' => $client->getKey(),
                    'external_reference' => $externalReference,
                    'consent_reference' => $data['consent_reference'] ?? null,
                    'amount_band' => $data['amount_band'] ?? null,
                    'number_relation' => $data['numbers'][0]['relation'] ?? 'fraudster',
                    'number_count' => count($data['numbers']),
                ],
            ]);

            ReportMessage::query()->create([
                'report_id' => $report->getKey(),
                'sender_type' => 'partner',
                'direction' => 'inbound',
                'visibility' => 'internal',
                'body' => $summary,
            ]);

            $this->audit->record($client, 'partner.report_submitted', $report, [
                'reference' => $report->reference,
                'status' => $report->status,
                'external_reference' => $externalReference,
            ]);

            $this->webhooks->dispatch($client, 'report.status_changed', [
                'reference' => $report->reference,
                'status' => $report->status,
            ]);

            return $report->refresh();
        });
    }

    private function reference(): string
    {
        do {
            $reference = 'FSB-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Report::query()->where('reference', $reference)->exists());

        return $reference;
    }
}
