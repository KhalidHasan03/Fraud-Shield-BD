<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

use App\Modules\Reporting\Models\Report;

final class PartnerStatsService
{
    /**
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        $minimum = max(1, (int) config('partners.minimum_group_size', 5));

        $rows = Report::query()
            ->whereNotIn('status', [Report::STATUS_DRAFT, Report::STATUS_REJECTED])
            ->selectRaw('incident_type, COUNT(*) as total')
            ->groupBy('incident_type')
            ->orderBy('incident_type')
            ->toBase()
            ->get();

        $groups = $rows
            ->map(static fn ($row): array => [
                'incident_type' => (string) $row->incident_type,
                'count' => (int) $row->total,
            ])
            ->filter(static fn (array $group): bool => $group['count'] >= $minimum)
            ->values()
            ->all();

        return [
            'generated_at' => now()->toIso8601String(),
            'minimum_group_size' => $minimum,
            'total_reports' => (int) $rows->sum('total'),
            'incident_types' => $groups,
        ];
    }
}
