<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

use DomainException;

final readonly class PartnerAdapterService
{
    public function __construct(
        private PartnerAdapterRegistry $registry,
        private IntegrationAuthorizationService $authorizations,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function lookup(string $provider, array $payload, ?int $organizationId = null): array
    {
        $adapter = $this->registry->get($provider);

        if ($adapter === null) {
            throw new DomainException('Unknown integration provider.');
        }

        $realAuthorized = $this->authorizations->allows($provider, $organizationId);

        if (! $realAuthorized && ! (bool) config('partners.mock_only', true)) {
            throw new DomainException('Real integration is not authorized.');
        }

        return $adapter->lookup($payload) + [
            'real_authorized' => $realAuthorized,
        ];
    }
}
