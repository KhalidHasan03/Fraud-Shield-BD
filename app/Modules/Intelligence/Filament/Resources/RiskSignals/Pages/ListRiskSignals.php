<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Filament\Resources\RiskSignals\Pages;

use App\Modules\Intelligence\Filament\Resources\RiskSignals\RiskSignalResource;
use Filament\Resources\Pages\ListRecords;

class ListRiskSignals extends ListRecords
{
    protected static string $resource = RiskSignalResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
