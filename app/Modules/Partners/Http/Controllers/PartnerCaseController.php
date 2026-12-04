<?php

declare(strict_types=1);

namespace App\Modules\Partners\Http\Controllers;

use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Cases\Models\CaseReferral;
use App\Modules\Partners\Http\PartnerResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PartnerCaseController extends PartnerApiController
{
    public function __invoke(Request $request, string $reference): JsonResponse
    {
        $client = $this->partner($request);

        $case = CaseRecord::query()
            ->where('reference', $reference)
            ->where(function (Builder $query) use ($client): void {
                $query->whereHas('reports', function (Builder $reports) use ($client): void {
                    $reports->where('partner_client_id', $client->getKey());
                });

                if ($client->organization_id !== null) {
                    $query->orWhereHas('referrals', function (Builder $referrals) use ($client): void {
                        $referrals->where('organization_id', $client->organization_id);
                    });
                }
            })
            ->first();

        if ($case === null) {
            return PartnerResponse::error('not_found', 'Case not found.', 404);
        }

        $referralState = $client->organization_id === null
            ? null
            : CaseReferral::query()
                ->where('case_id', $case->getKey())
                ->where('organization_id', $client->organization_id)
                ->latest('id')
                ->value('status');

        return response()->json([
            'data' => [
                'reference' => $case->reference,
                'status' => $case->status,
                'priority' => $case->priority,
                'report_count' => $case->reports()->count(),
                'referral_state' => $referralState,
                'updated_at' => $case->updated_at?->toIso8601String(),
            ],
        ]);
    }
}
