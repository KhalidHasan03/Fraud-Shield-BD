<?php

declare(strict_types=1);

namespace App\Modules\Location\Filament\Resources\Divisions\Pages;

use App\Modules\Location\Filament\Resources\Divisions\DivisionResource;
use Filament\Resources\Pages\ViewRecord;

class ViewDivision extends ViewRecord
{
    protected static string $resource = DivisionResource::class;
}
