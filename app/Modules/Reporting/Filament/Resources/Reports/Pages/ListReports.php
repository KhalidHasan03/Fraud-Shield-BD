<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Filament\Resources\Reports\Pages;

use App\Modules\Reporting\Filament\Resources\Reports\ReportResource;
use Filament\Resources\Pages\ListRecords;

class ListReports extends ListRecords
{
    protected static string $resource = ReportResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
