<?php

declare(strict_types=1);

namespace App\Modules\Partners\Contracts;

interface WebhookTransport
{
    /**
     * @param  array<string, string>  $headers
     */
    public function deliver(string $url, array $headers, string $body): bool;
}
