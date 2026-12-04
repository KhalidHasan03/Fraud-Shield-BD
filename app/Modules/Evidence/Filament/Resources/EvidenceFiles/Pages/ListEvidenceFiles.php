<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Filament\Resources\EvidenceFiles\Pages;

use App\Modules\Evidence\Filament\Resources\EvidenceFiles\EvidenceFileResource;
use Filament\Resources\Pages\ListRecords;

class ListEvidenceFiles extends ListRecords
{
    protected static string $resource = EvidenceFileResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
