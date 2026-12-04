<?php

declare(strict_types=1);

namespace App\Modules\Location\Services;

use App\Modules\Location\Models\Division;
use Illuminate\Support\Facades\DB;

final readonly class LocationAggregateService
{
    /**
     * Report counts grouped at division level only. Precise locations are
     * never exposed; the free-text report field is ignored on purpose.
     *
     * @return list<array{division: Division, count: int|null}>
     */
    public function reportCountsByDivision(): array
    {
        $rows = DB::table('reports')
            ->select('division_id')
            ->selectRaw('COUNT(*) as aggregate')
            ->whereNotNull('division_id')
            ->whereNotIn('status', ['draft', 'rejected'])
            ->groupBy('division_id')
            ->get();

        $counts = [];

        foreach ($rows as $row) {
            if (! is_object($row) || ! isset($row->division_id)) {
                continue;
            }

            $aggregate = $row->aggregate ?? 0;
            $counts[(int) $row->division_id] = is_numeric($aggregate) ? (int) $aggregate : 0;
        }

        $result = [];

        foreach (Division::query()->orderBy('name_en')->get() as $division) {
            $result[] = [
                'division' => $division,
                'count' => $this->suppress($counts[$division->id] ?? 0),
            ];
        }

        return $result;
    }

    public function suppress(int $count): ?int
    {
        return $count >= $this->minimumGroupSize() ? $count : null;
    }

    public function minimumGroupSize(): int
    {
        return max(1, (int) config('location.aggregate_minimum_group_size', 5));
    }
}
