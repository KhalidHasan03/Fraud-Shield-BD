<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Districts\Pages;

use App\Modules\Location\Filament\Resources\Districts\DistrictResource;
use Filament\Resources\Pages\ListRecords;

class ListDistricts extends ListRecords
{
    protected static string $resource = DistrictResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
