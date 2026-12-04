<?php

declare(strict_types=1);

namespace App\Modules\Partners\Mocks;

use App\Modules\Partners\Contracts\WebhookTransport;

final class MockWebhookTransport implements WebhookTransport
{
    /**
     * @param  array<string, string>  $headers
     */
    public function deliver(string $url, array $headers, string $body): bool
    {
        return $url !== '' && $headers !== [] && $body !== '';
    }
}
