<?php

declare(strict_types=1);

namespace App\Modules\Partners\Http\Controllers;

use App\Modules\Cases\Models\CaseReferral;
use App\Modules\Partners\Http\PartnerResponse;
use App\Modules\Partners\Http\Requests\PartnerReferralResponseRequest;
use App\Modules\Partners\Services\PartnerIdempotencyService;
use App\Modules\Partners\Services\PartnerReferralService;
use DomainException;
use Illuminate\Http\JsonResponse;

final class PartnerReferralController extends PartnerApiController
{
    public function __invoke(
        PartnerReferralResponseRequest $request,
        string $reference,
        PartnerIdempotencyService $idempotency,
        PartnerReferralService $referrals,
    ): JsonResponse {
        $client = $this->partner($request);

        $referral = $client->organization_id === null
            ? null
            : CaseReferral::query()
                ->where('reference', $reference)
                ->where('organization_id', $client->organization_id)
                ->first();

        if ($referral === null) {
            return PartnerResponse::error('not_found', 'Referral not found.', 404);
        }

        return $idempotency->run(
            $client,
            'POST /api/v1/partner/referrals/'.$reference.'/responses',
            $request,
            function () use ($client, $request, $referrals, $referral): JsonResponse {
                try {
                    $referral = $referrals->respond($client, $referral, $request->validated());
                } catch (DomainException $exception) {
                    return PartnerResponse::error('conflict', $exception->getMessage(), 409);
                }

                return response()->json([
                    'data' => [
                        'reference' => $referral->reference,
                        'status' => $referral->status,
                        'external_reference' => $referral->external_reference,
                        'responded_at' => $referral->responded_at?->toIso8601String(),
                    ],
                ]);
            },
        );
    }
}
