<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentArticles\Pages;

use App\Modules\Content\Filament\Resources\ContentArticles\ContentArticleResource;
use Filament\Resources\Pages\EditRecord;

class EditContentArticle extends EditRecord
{
    protected static string $resource = ContentArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
