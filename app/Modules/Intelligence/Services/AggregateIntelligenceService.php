<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Services;

use App\Modules\Intelligence\Models\RiskSignal;
use Illuminate\Support\Facades\DB;

final readonly class AggregateIntelligenceService
{
    /**
     * @return array<string, int|null>
     */
    public function signalCountsBySeverity(): array
    {
        $counts = [];

        foreach (DB::table('risk_signals')->select('severity')->selectRaw('COUNT(*) as aggregate')->groupBy('severity')->get() as $row) {
            if (! is_object($row) || ! isset($row->severity)) {
                continue;
            }

            $severity = (string) $row->severity;
            $aggregate = $row->aggregate ?? 0;
            $counts[$severity] = is_numeric($aggregate) ? (int) $aggregate : 0;
        }

        $result = [];

        foreach (array_keys(RiskSignal::severities()) as $severity) {
            $result[$severity] = $this->suppress($counts[$severity] ?? 0);
        }

        return $result;
    }

    public function suppress(int $count): ?int
    {
        return $count >= $this->minimumGroupSize() ? $count : null;
    }

    public function minimumGroupSize(): int
    {
        return max(1, (int) config('intelligence.minimum_group_size', 5));
    }
}
