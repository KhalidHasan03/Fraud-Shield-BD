<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

use App\Modules\Partners\Contracts\PartnerAdapter;

final readonly class PartnerAdapterRegistry
{
    /**
     * @param  array<string, PartnerAdapter>  $adapters
     */
    public function __construct(private array $adapters) {}

    public function get(string $provider): ?PartnerAdapter
    {
        return $this->adapters[$provider] ?? null;
    }

    /**
     * @return list<string>
     */
    public function providers(): array
    {
        return array_keys($this->adapters);
    }
}
