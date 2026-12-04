<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Data;

final readonly class RiskSubject
{
    /**
     * @param  array<string, scalar|null>  $attributes
     */
    public function __construct(
        public string $type,
        public int $id,
        public array $attributes = [],
    ) {}

    public function count(string $key): int
    {
        $value = $this->attributes[$key] ?? 0;

        return is_numeric($value) ? max(0, (int) $value) : 0;
    }
}
