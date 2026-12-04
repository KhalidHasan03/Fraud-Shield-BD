<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

final class WebhookSignature
{
    public function sign(string $payload, string $secret, int $timestamp): string
    {
        return 'sha256='.hash_hmac('sha256', $timestamp.'.'.$payload, $secret);
    }

    public function verify(string $payload, string $secret, ?string $signature, ?int $timestamp): bool
    {
        if ($signature === null || $timestamp === null) {
            return false;
        }

        $tolerance = max(1, (int) config('partners.webhook_tolerance_seconds', 300));

        if (abs(time() - $timestamp) > $tolerance) {
            return false;
        }

        return hash_equals($this->sign($payload, $secret, $timestamp), $signature);
    }
}
