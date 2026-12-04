<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

use App\Modules\Cases\Models\CaseReferral;
use App\Modules\Partners\Models\PartnerClient;
use DomainException;
use Illuminate\Support\Facades\DB;

final readonly class PartnerReferralService
{
    public function __construct(
        private PartnerAuditService $audit,
        private WebhookDispatcher $webhooks,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function respond(PartnerClient $client, CaseReferral $referral, array $data): CaseReferral
    {
        if (! in_array($referral->status, [CaseReferral::STATUS_SENT, CaseReferral::STATUS_ACKNOWLEDGED], true)) {
            throw new DomainException('This referral cannot accept a partner response.');
        }

        return DB::transaction(function () use ($client, $referral, $data): CaseReferral {
            $before = $referral->status;

            $referral->forceFill([
                'status' => (string) $data['status'],
                'summary' => (string) $data['summary'],
                'external_reference' => $data['external_reference'] ?? null,
                'responded_at' => now(),
            ])->save();

            $this->audit->record($client, 'partner.referral_responded', $referral, [
                'status' => $referral->status,
                'before_status' => $before,
                'external_reference' => $referral->external_reference,
            ]);

            $this->webhooks->dispatch($client, 'referral.updated', [
                'reference' => $referral->reference,
                'status' => $referral->status,
            ]);

            return $referral->refresh();
        });
    }
}
