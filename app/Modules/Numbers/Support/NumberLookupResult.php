<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Support;

use Carbon\CarbonInterface;

final readonly class NumberLookupResult
{
    public function __construct(
        public string $masked,
        public string $type,
        public string $status,
        public string $band,
        public ?CarbonInterface $lastReportedAt,
        public string $message,
        public ?int $reportCount = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        return [
            'masked' => $this->masked,
            'type' => $this->type,
            'status' => $this->status,
            'band' => $this->band,
            'last_reported_at' => $this->lastReportedAt?->toDateString(),
            'message' => $this->message,
        ];
    }
}
