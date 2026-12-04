<?php

declare(strict_types=1);

namespace App\Modules\Partners\Http\Controllers;

use App\Modules\Partners\Http\PartnerResponse;
use App\Modules\Partners\Services\WebhookDispatcher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PartnerWebhookController extends PartnerApiController
{
    public function __invoke(Request $request, WebhookDispatcher $webhooks): JsonResponse
    {
        $client = $this->partner($request);

        $delivery = $webhooks->dispatch($client, 'webhook.test', [
            'message' => 'Signed test delivery from FraudShield BD.',
        ]);

        if ($delivery === null) {
            return PartnerResponse::error(
                'validation_failed',
                'No webhook URL is configured for this partner client.',
                422,
                [['field' => 'webhook_url', 'issue' => 'not_configured']],
            );
        }

        return response()->json([
            'data' => [
                'delivery_id' => $delivery->delivery_id,
                'event' => $delivery->event,
                'status' => $delivery->status,
                'attempts' => $delivery->attempts,
            ],
        ], 202);
    }
}
