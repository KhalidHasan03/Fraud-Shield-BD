<?php

declare(strict_types=1);

namespace App\Modules\Partners\Contracts;

interface PartnerAdapter
{
    public function provider(): string;

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function lookup(array $payload): array;
}
