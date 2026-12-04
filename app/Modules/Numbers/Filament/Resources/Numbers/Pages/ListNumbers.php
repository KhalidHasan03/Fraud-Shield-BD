<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Filament\Resources\Numbers\Pages;

use App\Modules\Numbers\Filament\Resources\Numbers\NumberResource;
use Filament\Resources\Pages\ListRecords;

class ListNumbers extends ListRecords
{
    protected static string $resource = NumberResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
