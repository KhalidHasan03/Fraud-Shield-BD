<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

use App\Modules\Partners\Contracts\WebhookTransport;
use App\Modules\Partners\Models\PartnerClient;
use App\Modules\Partners\Models\WebhookDelivery;

final readonly class WebhookDispatcher
{
    public function __construct(
        private WebhookSignature $signature,
        private WebhookTransport $transport,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function dispatch(PartnerClient $client, string $event, array $data = []): ?WebhookDelivery
    {
        if ($client->webhook_url === null || $client->webhook_url === '') {
            return null;
        }

        $delivery = WebhookDelivery::query()->create([
            'partner_client_id' => $client->getKey(),
            'event' => $event,
            'url' => $client->webhook_url,
            'status' => WebhookDelivery::STATUS_PENDING,
        ]);

        $body = json_encode([
            'id' => $delivery->delivery_id,
            'event' => $event,
            'created_at' => now()->toIso8601String(),
            'data' => $data,
        ], JSON_THROW_ON_ERROR);

        $timestamp = time();
        $secret = $client->webhook_secret ?? '';

        $headers = [
            'Content-Type' => 'application/json',
            'X-FraudShield-Event' => $event,
            'X-FraudShield-Delivery' => $delivery->delivery_id,
            'X-FraudShield-Timestamp' => (string) $timestamp,
            'X-FraudShield-Signature' => $this->signature->sign($body, $secret, $timestamp),
        ];

        $delivered = $this->transport->deliver($delivery->url, $headers, $body);

        $delivery->forceFill([
            'attempts' => $delivery->attempts + 1,
            'status' => $delivered ? WebhookDelivery::STATUS_DELIVERED : WebhookDelivery::STATUS_FAILED,
            'delivered_at' => $delivered ? now() : null,
            'next_attempt_at' => $delivered ? null : now()->addMinutes(5),
            'last_error' => $delivered ? null : 'Mock webhook delivery failed.',
        ])->save();

        return $delivery->refresh();
    }
}
