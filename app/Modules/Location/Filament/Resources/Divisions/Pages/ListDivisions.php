<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Divisions\Pages;

use App\Modules\Location\Filament\Resources\Divisions\DivisionResource;
use Filament\Resources\Pages\ListRecords;

class ListDivisions extends ListRecords
{
    protected static string $resource = DivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
