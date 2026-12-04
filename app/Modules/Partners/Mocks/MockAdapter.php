<?php

declare(strict_types=1);

namespace App\Modules\Partners\Mocks;

use App\Modules\Partners\Contracts\PartnerAdapter;

abstract class MockAdapter implements PartnerAdapter
{
    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function lookup(array $payload): array
    {
        $reference = (string) ($payload['reference'] ?? $payload['number'] ?? 'unknown');

        return [
            'provider' => $this->provider(),
            'mode' => 'mock',
            'reference' => $reference,
            'status' => $this->status(),
            'mock' => true,
            'fingerprint' => hash('sha256', $this->provider().'|'.json_encode($payload)),
        ];
    }

    abstract protected function status(): string;
}
