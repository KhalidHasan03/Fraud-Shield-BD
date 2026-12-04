<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentCategories\Pages;

use App\Modules\Content\Filament\Resources\ContentCategories\ContentCategoryResource;
use Filament\Resources\Pages\EditRecord;

class EditContentCategory extends EditRecord
{
    protected static string $resource = ContentCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
