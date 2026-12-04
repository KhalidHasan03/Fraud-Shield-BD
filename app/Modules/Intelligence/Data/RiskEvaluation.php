<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Data;

use Illuminate\Database\Eloquent\Model;

final readonly class RiskEvaluation
{
    /**
     * @param  list<array{type: class-string<Model>|string, id: int, weight?: float}>  $links
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public string $severity,
        public int $score,
        public string $explanation,
        public array $links = [],
        public array $metadata = [],
    ) {}
}
