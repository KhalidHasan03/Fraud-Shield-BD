<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentCategories\Pages;

use App\Modules\Content\Filament\Resources\ContentCategories\ContentCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateContentCategory extends CreateRecord
{
    protected static string $resource = ContentCategoryResource::class;
}
