<?php

declare(strict_types=1);

namespace App\Modules\Location\Services;

use App\Modules\Location\Models\District;
use App\Modules\Location\Models\Division;
use InvalidArgumentException;

final readonly class LocationService
{
    /**
     * Coarsen a user selection. A district is the finest location we store;
     * the division is derived from it so public aggregates never need a
     * precise address or GPS coordinate.
     *
     * @return array{division_id: int|null, district_id: int|null}
     */
    public function coarsen(?int $divisionId, ?int $districtId): array
    {
        if ($districtId === null) {
            if ($divisionId !== null && ! Division::query()->whereKey($divisionId)->exists()) {
                throw new InvalidArgumentException('Unknown division.');
            }

            return ['division_id' => $divisionId, 'district_id' => null];
        }

        $district = District::query()->find($districtId);

        if ($district === null) {
            throw new InvalidArgumentException('Unknown district.');
        }

        if ($divisionId !== null && $divisionId !== $district->division_id) {
            throw new InvalidArgumentException('The district does not belong to the selected division.');
        }

        return ['division_id' => $district->division_id, 'district_id' => $district->id];
    }
}
