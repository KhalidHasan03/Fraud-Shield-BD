<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentCategories\Pages;

use App\Modules\Content\Filament\Resources\ContentCategories\ContentCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContentCategories extends ListRecords
{
    protected static string $resource = ContentCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
